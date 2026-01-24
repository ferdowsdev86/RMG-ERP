<?php

namespace App\Http\Controllers\Merch\Setup;

use App\Http\Controllers\Controller;
use App\Imports\Merch\sizeMeasurementFileImport;
use App\Models\Merch\MrSizeMeasurement;
use App\Models\Merch\Style;
use App\Models\Merch\Supplier;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;
use Validator,DB,Excel;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SizeMeasurementController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['sizeMeasurement'] = MrSizeMeasurement::with(['supplier','style'])->orderBy('id', 'desc')->get();

        $data['supplier'] = Supplier::where('status',1)->orderBy('sup_name', 'asc')->get();
        $data['style']  = DB::table('mr_style as s')
        ->select([
            "s.stl_id",
            "s.stl_no",
            DB::raw('CONCAT(s.stl_no,"-",se.se_name,"-",s.stl_year) AS full_name'),
        ])
        ->join('mr_season as se', 'mr_season_se_id', '=', 'se.se_id')
        ->orderBy('s.stl_id', 'desc')
        ->get();

        $data['style_reference']  = DB::table('mr_style as s')
        ->select([
            "s.stl_product_name"
        ])
        ->whereNotNull('s.stl_product_name')
        ->orderBy('s.stl_product_name', 'desc')
        ->groupBy('s.stl_product_name')
        ->get();

        return view('merch.setup.size_measurement',compact('data'));
    }

    public function dataTable(Request $request)
    {
     
        $query =  DB::table('mr_size_measurements as msm')
       ->leftJoin("mr_supplier as sup", "sup.sup_id", "=", "msm.supplier_id")
       ->leftJoin("mr_style as stl", "stl.stl_id", "=", "msm.style_id")
       ->select('msm.*','sup.sup_name','stl.stl_no')
       ->whereNull('msm.deleted_at')
       ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('sup.sup_name', 'like', "%{$request->search}%")
                 ->orWhere('stl.stl_no', 'like', "%{$request->search}%")
                 ->orWhere('msm.style_reference', 'like', "%{$request->search}%")
                 ->orWhere('msm.size', 'like', "%{$request->search}%")
                 ->orWhere('msm.measurement', 'like', "%{$request->search}%")
                 ->orWhere('msm.additional_measurement', 'like', "%{$request->search}%")
                 ->orWhere('msm.drawcord_measurement', 'like', "%{$request->search}%");
            });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            })
            ->get();


        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);

        return new QueryBuilderBaseDataTableCollection($query);
    } 

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "size" => 'required',
            "measurement" => 'required'
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        // dd($input);
        DB::beginTransaction();
        try {
            $getId = array();
            if(count($input['style_id']) == 0 && count($input['supplier_id']) == 0 && count($input['style_reference']) == 0){
                $data["message"] = "Style or Supplier and Style Reference entry required!";
                return $data;
            }

            if(count($input['style_id']) > 0 && count($input['supplier_id']) > 0 && count($input['style_reference']) > 0){
                $data["message"] = "Select Either Style or Supplier and Style Reference !";
                return $data;
            }

            if(count($input['style_id']) > 0 && count($input['supplier_id']) >0){
                $data["message"] = "Select Either Style or Supplier  !";
                return $data;
            }

            if(count($input['style_reference']) > 0 && count($input['supplier_id']) >0){
                $data["message"] = "Select Either Style or Supplier  !";
                return $data;
            }


            if(count($input['style_id']) > 0  && count($input['style_reference']) > 0){
                $data["message"] = "Select Either Style or Style Reference !";
                return $data;
            }

          
            if(count($input['style_id']) > 0){
                foreach ($input['style_id'] as $key => $val) {
                    if(DB::table('mr_size_measurements')->where([['style_id',$val],['size',$request->size]])->whereNull('deleted_at')->exists())
                    {
                        $data["message"] = "This record already used!";
                        return $data;
                    }

                    $sizeMeasure = new MrSizeMeasurement();
                    $sizeMeasure->style_id = $val;
                    $sizeMeasure->supplier_id = null;
                    $sizeMeasure->size = $request->size;
                    $sizeMeasure->measurement = $request->measurement;
                    $sizeMeasure->additional_measurement = $request->additional_measurement;
                    $sizeMeasure->drawcord_measurement = $request->drawcord_measurement;
                    $sizeMeasure->style_reference = null;
                    $sizeMeasure->created_by = auth()->user()->id;
                    $sizeMeasure->created_at = date('Y-m-d H:i:s');
                    $sizeMeasure->save();
                    $getId[] = $sizeMeasure->id;
                }
            }

            elseif(count($input['style_reference']) > 0){
                foreach ($input['style_reference'] as $key => $val) {
                    if(DB::table('mr_size_measurements')->where([['style_reference',$val],['size',$request->size]])->whereNull('deleted_at')->exists())
                    {
                        $data["message"] = "This record already used!";
                        return $data;
                    }

                    $sizeMeasure = new MrSizeMeasurement();
                    $sizeMeasure->style_id = null;
                    $sizeMeasure->supplier_id = null;
                    $sizeMeasure->size = $request->size;
                    $sizeMeasure->measurement = $request->measurement;
                    $sizeMeasure->additional_measurement = $request->additional_measurement;
                    $sizeMeasure->drawcord_measurement = $request->drawcord_measurement;
                    $sizeMeasure->style_reference = $val;
                    $sizeMeasure->created_by = auth()->user()->id;
                    $sizeMeasure->created_at = date('Y-m-d H:i:s');
                    $sizeMeasure->save();
                    $getId[] = $sizeMeasure->id;
                }
            }

            else{
                foreach($request->supplier_id as $x => $val) 
                {
                   
                    if(DB::table('mr_size_measurements')->where([['supplier_id',$val],['size',$request->size]])->whereNull('deleted_at')->exists())
                    {
                        $data["message"] = "This record already used!";
                        return $data;
                    }

                    $sizeMeasure = new MrSizeMeasurement();
                    $sizeMeasure->supplier_id = $val;
                    $sizeMeasure->style_id = null;
                    $sizeMeasure->style_reference= null;
                    $sizeMeasure->size = $request->size;
                    $sizeMeasure->measurement = $request->measurement;
                    $sizeMeasure->additional_measurement = $request->additional_measurement;
                    $sizeMeasure->drawcord_measurement = $request->drawcord_measurement;
                    $sizeMeasure->created_by = auth()->user()->id;
                    $sizeMeasure->created_at = date('Y-m-d H:i:s');
                    $sizeMeasure->save();
                    $getId[] = $sizeMeasure->id;
                }
            }

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = MrSizeMeasurement::with(['supplier', 'style'])
            ->whereIn('id', $getId)
            ->where('size',$request->size)
            ->get();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $input = $request->all();
        $data['status'] = false;

      $validator = Validator::make($request->all(), [
        "size" => 'required',
        "measurement" => 'required'
      ]);

      if ($validator->fails()) {
          foreach ($validator->errors()->all() as $message) {
              $data["message"][] = $message;
          }
          return $data;
      }
      else{
       
          if($request->supplier_id && DB::table('mr_size_measurements')->where([['supplier_id',$request->supplier_id],['size',$request->size],['measurement',$request->measurement],['id','<>',$id]])->whereNull('deleted_at')->exists())
          {
              $data["message"] = "This record already used!";
              return $data;
          }
          if($request->style_id && DB::table('mr_size_measurements')->where([['style_id',$request->style_id],['size',$request->size],['measurement',$request->measurement],['id','<>',$id]])->whereNull('deleted_at')->exists())
          {
              $data["message"] = "This record already used!";
              return $data;
          }
          if($request->style_id && DB::table('mr_size_measurements')->where([['style_reference',$request->style_reference],['size',$request->size],['measurement',$request->measurement],['id','<>',$id]])->whereNull('deleted_at')->exists())
          {
              $data["message"] = "This record already used!";
              return $data;
          }

          if($request->supplier_id==null && $request->style_id==null && $request->style_reference==null){
            $data["message"] = "Style or Supplier and Style Reference entry required!";
            return $data;
        }
      }
        DB::beginTransaction();
        try {
            $sizeMeasurement = MrSizeMeasurement::find($id);
            $sizeMeasurement->update(collect($request->all())->except(['id','index'])->merge([
                'updated_by'=>auth()->user()->id
            ])->all());
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $data["value"] = MrSizeMeasurement::with(['supplier','style'])->findOrFail($sizeMeasurement->id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
            $sizeMeasurement["type"] = "error";
        try {
            $sizeMeasurement = MrSizeMeasurement::findOrFail($id);
            $sizeMeasurement->delete();
            $sizeMeasurement["type"] = "success";
            $sizeMeasurement["message"] = "Successfully Deleted";
            return response($sizeMeasurement);
        } catch (\Exception $e) {
            $sizeMeasurement["message"] = $e->getMessage();
            return response($sizeMeasurement);
        }
    }

    public function excelDataUpload(Request $request)
    {

        $data['status'] = false;
        DB::beginTransaction();
        try {
            $getId = array();
            $getSupplier = array();
		    if ($request->hasFile('excelDataFile')) {
                $extension =pathinfo($request->file("excelDataFile")->getClientOriginalName(), PATHINFO_EXTENSION);
               
                if($extension!='xlsx' && $extension!='xls')
                {
                    $data["message"] = "Only .xls or .xlsx file supported!";
                    return $data;
                }
               
               }

               if ($extension=='xlsx' || $extension=='xls')
               { 

            $SM = Excel::toArray(new sizeMeasurementFileImport, request()->file('excelDataFile'));

            $collection = collect();

            foreach ($SM[0] as  $x =>$getData) {

                $supplier_id = !empty($getData[1])?Supplier::where(DB::raw('lower(sup_name)'), strtolower(($getData[1])))->value('sup_id'):null;
                $style_id = !empty($getData[0])?Style::where(DB::raw('lower(stl_no)'), strtolower(($getData[0])))->value('stl_id'):null;

                if($getData[0]==null && $getData[1]==null && $getData[2]==null)
                {
                 continue;
                }
                elseif($getData[0] && $getData[1] && $getData[2])
                {
                 continue;
                }
                elseif($getData[0] && $getData[1])
                {
                 continue;
                }
                elseif($getData[0] && $getData[2])
                {
                 continue;
                }
                elseif($getData[1] && $getData[2])
                {
                 continue;
                }
                elseif(DB::table('mr_size_measurements')
                ->where([['style_id',$style_id],['supplier_id',$supplier_id],['style_reference',trim($getData[2])],['size',trim($getData[3])],['measurement',trim($getData[4])]])
                ->whereNull('deleted_at')->exists())
                {
                    continue;
                }
                elseif($x==0)
                {
                 continue;
                }
                else{
                    $sizeMeasurement['style_id'] = $style_id;
                    $sizeMeasurement['supplier_id'] = $supplier_id;
                    $sizeMeasurement['style_reference'] =trim($getData[2]);
                    $sizeMeasurement['size'] = trim($getData[3]);
                    $sizeMeasurement['measurement'] = trim($getData[4]);
                    $sizeMeasurement['additional_measurement'] = trim($getData[5]);
                    $sizeMeasurement['drawcord_measurement'] = trim($getData[6]);
                    $sizeMeasurement['created_by'] = auth()->user()->id;
                    $sizeMeasurement['created_at'] = date('Y-m-d H:i:s');
                    $collection->push($sizeMeasurement);
                   
                }

                }
                $chunk = collect($collection)->chunk(20);
                foreach ($chunk as $key => $n) {   
                    DB::table('mr_size_measurements')->insertOrIgnore(collect($n)->toArray());
                }
			}
			else
			{
                $data["message"] = "File not Found!";
                return $data;
			}
          
            $data["id"]= $getId;
            $data["value"] = MrSizeMeasurement::with(['supplier','style'])
            ->whereIn('id',$getId)
            ->get();
           
            $data['status'] = true;
            $data["message"] = "Excel upload successfully.";
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        	$data["message"] = $e->getMessage();
            return response($data);
        }
        return response()->json($data);

    }
}
