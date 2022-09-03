<?php

namespace App\Http\Controllers\Merch\Setup;

use Validator,DB,Excel;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Http\Controllers\Controller;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Models\Merch\MrSizeMeasurement;
use App\Imports\Merch\sizeMeasurementFileImport;

class SizeMeasurementController extends Controller
{

    protected $filename;
	protected $filedir = "./assets/excel/sizeMeasurement";
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $data['sizeMeasurement'] = MrSizeMeasurement::with('supplier')->orderBy('id', 'desc')->get();
        $data['supplier'] = Supplier::get();
        return view('merch.setup.size_measurement',compact('data'));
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

        DB::beginTransaction();
        try {
            $getId = array();
               

            foreach($request->supplier_id as $x => $val) 
            {
               
                if(DB::table('mr_size_measurements')->where([['supplier_id',$val],['size',$request->size]])->exists())
                {
                    $data["message"] = "This record already used!";
                    return $data;
                }

                $SizeMeasurement = new MrSizeMeasurement();
                $SizeMeasurement->supplier_id = $val;
                $SizeMeasurement->size = $request->size;
                $SizeMeasurement->measurement = $request->measurement;
                $SizeMeasurement->created_by = auth()->user()->id;
                $SizeMeasurement->created_at = date('Y-m-d H:i:s');
                $SizeMeasurement->save();
                $getId[] = $SizeMeasurement->id;
              }
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = MrSizeMeasurement::with('supplier')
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
        "supplier_id" => 'required',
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
          if(DB::table('mr_size_measurements')->where([['supplier_id',$request->supplier_id],['size',$request->size],['id','<>',$id]])->exists())
          {
              $data["message"] = "This record already used!";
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
            $data["value"] = MrSizeMeasurement::with('supplier')->findOrFail($sizeMeasurement->id);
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

            foreach ($SM[0] as $getData) {
                if(DB::table('mr_size_measurements')->where('supplier_id',Supplier::where(DB::raw('lower(sup_name)'), strtolower((!empty($getData[0])?$getData[0]:null)))->value('sup_id'))->where('size',$getData[1])->exists())
                {
                    $data["message"] = "This record already used!";
                    continue;
                }
                else{
                    $sizeMeasurement= new MrSizeMeasurement();
                    $sizeMeasurement->supplier_id = Supplier::where(DB::raw('lower(sup_name)'), strtolower((!empty($getData[0])?$getData[0]:null)))->value('sup_id');
                    $sizeMeasurement->size = $getData[1];
                    $sizeMeasurement->measurement = $getData[2];
                    $sizeMeasurement->created_by = auth()->user()->id;
                    $sizeMeasurement->created_at = date('Y-m-d H:i:s');
                    $sizeMeasurement->save();
                    $getId[] = $sizeMeasurement->id;

                }
                } 
			}
			else
			{
                $data["message"] = "File not Found!";
                return $data;
			}
          
            $data["id"]= $getId;
            $data["value"] = MrSizeMeasurement::with('supplier')
            ->whereIn('id',$getId)
            ->get();
            $data['status'] = true;
            $data["message"] = "Excel upload successfully.";
        	
        } catch (\Exception $e) {
        	$data["message"] = $e->getMessage();
            return response($data);
        }
        return response()->json($data);

    }
}
