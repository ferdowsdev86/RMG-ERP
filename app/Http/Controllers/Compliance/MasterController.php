<?php

namespace App\Http\Controllers\Compliance;

use stdClass;
use Illuminate\Http\Request;
use DB, Cache, Validator, Excel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceMasterModel;
use App\Exports\Compliance\ComplianceReportExport;
use App\Models\Compliance\ComplianceCategoryModel;
use App\Models\Compliance\ComplianceSubCategoryModel;
use App\Exports\Compliance\ComplianceDetailsReportExport;

class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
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

    public function complianceMaster()
    {
        $unit = DB::table("hr_unit")->get();
        $item = DB::table("compliance_item_models")->get();
        $master_report = ComplianceMasterModel::orderBy("id", "desc")
            ->get();
        $currentDate = date("Y-m-d");
        $past_three_date = Date('Y-m-d', strtotime('-2 days'));
        collect($master_report)->map(function ($q) use ($currentDate, $past_three_date,$item) {

            $q->name = $item->where('id',$q->item_id)->first()->name?? null;
            $q->expiry_date = date('Y-m-d', strtotime($q->expiry_date));
            $q->expiry_date_background = false;
            $q->status = (int)$q->status;
            if ($q->expiry_date >= $past_three_date && $q->expiry_date <= $currentDate) {
                $q->expiry_date_background = true;
            }
            return $q;
        });

        return view(
            "compliance.master",
            compact("unit", "item", "master_report")
        );
    }

    public function complianceItemListSearch(Request $request)
    {
        $master = ComplianceMasterModel::whereIn('unit',$request->unit)->pluck('item_id');

        $item = ComplianceItemModel::whereIn("id", $master)->orderBy("id", "desc")->distinct()->get();

        $sub_category = collect(ComplianceSubCategoryModel::get());
        collect($item)->map(function($q) use($sub_category){
            $q->category=$sub_category->where('id',$q->sub_category_id)->last()->sub_category_name ??null;
            return $q;
        });
        return $item;


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $input = json_decode($request->fields);

        $data["type"] = "error";

        $validator = Validator::make(collect($input)->all(), [
            "unit" => "required",
            "item" => "required",
            "renewal_data" => "required",
            "expiry_data" => "required",
            'status'=>"required",
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        DB::beginTransaction();
        try {
            $ComplianceMasterModel = new ComplianceMasterModel();
            $ComplianceMasterModel->unit = $input->unit;
            $ComplianceMasterModel->item_id = $input->item;
            $ComplianceMasterModel->renewal_date = $input->renewal_data;
            $ComplianceMasterModel->expiry_date = $input->expiry_data;
            $ComplianceMasterModel->status = $input->status;
            $ComplianceMasterModel->remarks = $input->remarks??'';

            if ($request->hasFile("file1")) {
                $filename = pathinfo(
                    $request->file1->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $extension = $request->file1->getClientOriginalExtension();
                $fileNameToStore = $filename . "." .$extension;

                $request->file1->storeAs(
                    "Compliance/Master",
                    $fileNameToStore,
                    "public"
                );
                $ComplianceMasterModel->file = 'storage/Compliance/Master/'.$fileNameToStore;
            }
            $ComplianceMasterModel->update_by = auth()->user()->id;
            $ComplianceMasterModel->created_by = auth()->user()->id;
            $ComplianceMasterModel->save();

            $last_id = $ComplianceMasterModel->id;

            $this->logFileWrite("Item Saved", $last_id);
            // Cache::forget("store_item_by_id");
            $data["type"] = "success";
            $data["message"] = "Successfully Created";

            $item = DB::table("compliance_item_models")->where('id',$ComplianceMasterModel->item_id)->first();
            $ComplianceMasterModel = collect($ComplianceMasterModel);
            $ComplianceMasterModel['name']=isset($item->name)?$item->name:'';
            $currentDate = date("Y-m-d");
            $past_three_date = Date('Y-m-d', strtotime('-2 days'));
            $ComplianceMasterModel['expiry_date']=date('Y-m-d', strtotime($ComplianceMasterModel['expiry_date']));
            $ComplianceMasterModel['expiry_date_background'] = false;


            if ($ComplianceMasterModel['expiry_date'] >= $past_three_date && $ComplianceMasterModel['expiry_date'] <= $currentDate) {
                $ComplianceMasterModel['expiry_date_background'] = true;
            }

            $data["value"] = $ComplianceMasterModel;

            DB::commit();
            return response($data);
        } catch (\Exception $e) {
             DB::rollback();
            $data["message"] = $e->getMessage();
            return response($data);
        }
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

    public function masterData(Request $request)
    {
        
        $master = ComplianceMasterModel::where("item_id", $request->item_id)
            ->when(!empty($request->unit), function ($query) use ($request) {
                return $query->whereIn('unit', $request->unit);
            })
            ->distinct()->get();

        $item_ids=$master->pluck('item_id');

        $item = ComplianceItemModel::whereIn('id',$item_ids)->get();

        $sub_category_ids = $item->pluck('sub_category_id');

        $sub_category = collect(ComplianceSubCategoryModel::whereIn('id',$sub_category_ids)->get());

        collect($item)->map(function($q) use($sub_category){
            $q->sub_category=$sub_category->where('id',$q->sub_category_id)->last()->sub_category_name ??null;
            return $q;
        });

        $master = collect($master)->map(function($q) use($item){
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d',strtotime('+15 days'));
            if($q->expiry_date >= $start_date && $q->expiry_date <= $end_date)
            {
                $q->bg_color = 'bg-danger';
            }else{
                $q->bg_color = '';
            }
            $q->sub_category=$item->where('id',$q->item_id)->first()->sub_category;
            $q->item_name=$item->where('id',$q->item_id)->first()->name;
            return $q;
        });
        $unit="";
        if( count($request->unit))
        {
            $unit = rtrim(implode(',',$request->unit),',');
        }else{
            if(!empty($master) && count($master) > 0)
            {

                $unit = $master[0]->unit;
            }
        }
        return response()->json(["master" => $master ?? '',"unit"=> $unit]);
    }

    public function masterData_excel_report(Request $request)
    {
        $master = ComplianceMasterModel::where("item_id", $request->item_id)
            ->when(!empty($request->unit), function ($query) use ($request) {
                return $query->whereIn('unit', $request->unit);
            })
            ->distinct()->get();

        $item_ids=$master->pluck('item_id');

        $item = ComplianceItemModel::whereIn('id',$item_ids)->get();

        $sub_category_ids = $item->pluck('sub_category_id');

        $sub_category = collect(ComplianceSubCategoryModel::whereIn('id',$sub_category_ids)->get());

        collect($item)->map(function($q) use($sub_category){
            $q->sub_category=$sub_category->where('id',$q->sub_category_id)->last()->sub_category_name ??null;
            return $q;
        });

        collect($master)->map(function($q) use($item){
            $start_date = date('Y-m-d');
            $end_date = date('Y-m-d',strtotime('+15 days'));
            if($q->expiry_date >= $start_date && $q->expiry_date <= $end_date)
            {
                $q->bg_color = 'bg-danger';
            }else{
                $q->bg_color = '';
            }
            $q->sub_category=$item->where('id',$q->item_id)->first()->sub_category;
            $q->item_name=$item->where('id',$q->item_id)->first()->name;
            return $q;
        });
        $unit="";

        if(!empty($request->unit) && count($request->unit))
        {
            $unit = rtrim(implode(',',$request->unit),',');
        }else{
            if(!empty($master) && count($master) > 0)
            {

                $unit = $master[0]->unit;
            }
        }
        $result = ["master" => $master,"unit"=> $unit];
        $filename = 'Compliance-Report.xlsx';
        return Excel::download(new ComplianceReportExport($result), $filename);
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
        $data["type"] = "error";


        $validator = Validator::make($request->all(), [
            "unit" => "required",
            "item_id" => "required",
            "renewal_data" => "required",
            "expiry_data" => "required",
            'status'=>"required",
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
            $complianceMasterModel = ComplianceMasterModel::findOrFail($id);
            $complianceMasterModel->unit = $request->unit;
            $complianceMasterModel->item_id = $request->item_id;
            $complianceMasterModel->renewal_date = $request->renewal_data;
            $complianceMasterModel->expiry_date = $request->expiry_data;
            $complianceMasterModel->status = $request->status;
            $complianceMasterModel->remarks = $request->remarks;
            $complianceMasterModel->save();

            $this->logFileWrite("Master Updated", $id);

            $data["type"] = "success";
            $data["message"] = "Successfully Updated";


            $item = DB::table("compliance_item_models")->where('id',$complianceMasterModel->item_id)->first();
            $ComplianceMasterModel = $complianceMasterModel;
            $ComplianceMasterModel['name']=isset($item->name)?$item->name:'';
            $currentDate = date("Y-m-d");
            $past_three_date = Date('Y-m-d', strtotime('-2 days'));
            $ComplianceMasterModel['expiry_date']=date('Y-m-d', strtotime($ComplianceMasterModel['expiry_date']));
            $ComplianceMasterModel['expiry_date_background'] = false;


            if ($ComplianceMasterModel['expiry_date'] >= $past_three_date && $ComplianceMasterModel['expiry_date'] <= $currentDate) {
                $ComplianceMasterModel['expiry_date_background'] = true;
            }
            $data["value"] = $ComplianceMasterModel;
            DB::commit();
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }

    public function mbmUnit(Request $request)
    {
        return $data = ComplianceMasterModel::where("item", $request->item_name)
            ->whereIn("unit", $request->unit)
            ->get();
    }

    public function fileUpload(Request $request)
    {
        if ($request->hasFile("file1")) {
            $filename = pathinfo(
                $request->file1->getClientOriginalName(),
                PATHINFO_FILENAME
            );
            $extension = $request->file1->getClientOriginalExtension();
            $fileNameToStore = $request->id . "." . $extension;
            $request->file1->storeAs(
                "fileUploadMasterReport",
                $fileNameToStore,
                "public"
            );
        }
    }

    public function complianceReport()
    {
        $item = ComplianceItemModel::with("sub_category")
            ->orderBy("id", "desc")
            ->get();
        $unit = DB::table("hr_unit")->get();

        return view("compliance.report", compact("item", "unit"));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data["type"] = "error";
        try {
            $item = ComplianceMasterModel::findOrFail($id);
            $item->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
    public function download($id){
        $master=DB::table('compliance_master_models')->where('id',$id)->get();

        $filepath = public_path($master->last()->file);
        // dd($filepath);
        if(File::exists($filepath)){
            return Response()->download($filepath);
        }
        toastr()->error('File not Found');
        return back();
    }

    public function compliance_details_report(){
        $data['units'] = DB::table("hr_unit")->get();
        $data['sub_categories'] = DB::table('compliance_sub_category_models')->select('id','sub_category_name')->get();
        $data['items'] = DB::table('compliance_item_models')->select('id','name')->get();
        return view('compliance.detail-reports', compact('data'));
        // $master_data = collect(DB::table('compliance_master_models as m')
        // ->join('hr_unit as u','m.unit','=','u.hr_unit_short_name')
        // ->join('compliance_item_models as i','m.item_id','=','i.id')
        // ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
        // ->select('m.*','i.name as item_name','s.sub_category_name')
        // ->when($request->unit,function($q) use ($request){
        //     $q->whereIn('')
        // })
        // ->orderBy('u.hr_unit_id','asc')
        // ->orderBy('m.id','asc')
        // ->get())->groupBy('unit')->map(function($u,$key){
        //     $unit = new stdClass;
        //     $unit->unit_name = $key;
        //     $unit->sub_categories = collect($u)->groupBy('sub_category_name')->map(function($s,$skey){
        //         $scat = new stdClass;
        //         $scat->name = $skey;
        //         $scat->items = collect($s)->all();
        //         return $scat;
        //     })->values()->all();
        //     return $unit;
        // })->values()->all();

// dd($master_data);
    }

    public function compliance_details_report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d',strtotime('+15 days'));
        try {
            $from_renewal_date = $to_renewal_date = $from_expiry_date = $to_expiry_date = "";
            if(isset($input['from_renewal_date']) && isset($input['to_renewal_date']))
            {
                if(!empty($input['from_renewal_date']) && !empty($input['to_renewal_date']))
                {
                    $from_renewal_date = $input['from_renewal_date'];
                    $to_renewal_date = $input['to_renewal_date'];
                }
            }
            if(isset($input['from_expiry_date']) && isset($input['to_expiry_date']))
            {
                if(!empty($input['from_expiry_date']) && !empty($input['to_expiry_date']))
                {
                    $from_expiry_date = $input['from_expiry_date'];
                    $to_expiry_date = $input['to_expiry_date'];
                }
            }
            $master_data = collect(DB::table('compliance_master_models as m')
            ->join('hr_unit as u','m.unit','=','u.hr_unit_short_name')
            ->join('compliance_item_models as i','m.item_id','=','i.id')
            ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
            ->select('m.*','i.name as item_name','s.sub_category_name')
            ->when(isset($input['units']) && !empty($input['units']),function($q) use ($input){
                $q->whereIn('u.hr_unit_id',$input['units']);
            })
            ->when(isset($input['sub_categories']) && !empty($input['sub_categories']),function($q) use ($input){
                $q->whereIn('i.sub_category_id',$input['sub_categories']);
            })
            ->when(isset($input['items']) && !empty($input['items']),function($q) use ($input){
                $q->whereIn('m.item_id',$input['items']);
            })
            ->when($from_renewal_date && $to_renewal_date,function($q) use ($from_renewal_date,$to_renewal_date){
                $q->whereBetween('m.renewal_date',[$from_renewal_date,$to_renewal_date]);
            })
            ->when($from_expiry_date && $to_expiry_date,function($q) use ($from_expiry_date,$to_expiry_date){
                $q->whereBetween('m.expiry_date',[$from_expiry_date,$to_expiry_date]);
            })
            ->when(isset($input['show_expired']) && $input['show_expired'] == "true",function($q) use ($start_date,$end_date){
                $q->whereBetween('m.expiry_date',[$start_date,$end_date]);
            })
            ->orderBy('u.hr_unit_id','asc')
            ->orderBy('m.id','asc')
            ->get())->groupBy('unit')->map(function($u,$key) use ($start_date,$end_date){
                $unit = new stdClass;
                $unit->unit_name = $key;
                $unit->sub_categories = collect($u)->groupBy('sub_category_name')->map(function($s,$skey) use ($start_date,$end_date){
                    $scat = new stdClass;
                    $scat->name = $skey;
                    $scat->rowspan = collect($s)->count();
                    $scat->items = collect($s)->map(function($i) use ($start_date,$end_date){
                        
                        if($i->expiry_date >= $start_date && $i->expiry_date <= $end_date)
                        {
                            $i->bg_color = true;
                        }else{
                            $i->bg_color = false;
                        }
                        return $i;
                    })->values()->all();
                    return $scat;
                })->values()->all();
                return $unit;
            })->values()->all();


            $urldata = http_build_query($input) . "\n";
            $result['data']     = $master_data;
            $result['input']    = $input;
            $result['url_data'] = url("/compliance/details-report/data?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = 'Compliane-Details-Report.xlsx';
                return Excel::download(new ComplianceDetailsReportExport($result), $filename);
            }

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }
}
