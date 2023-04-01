<?php

namespace App\Http\Controllers\Compliance;

use stdClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use DB, Cache, Validator, Excel, PDF;
use Illuminate\Support\Facades\Storage;
use App\Exports\Compliance\MasterReportExport;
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
        $units = collect(unit_authorization_by_id())->pluck('hr_unit_short_name')->all();
        $item = ComplianceItemModel::where('is_transaction',2)->get();
        $master_report = DB::table('compliance_master_models as m')
        ->join('compliance_item_models as i','m.item_id','=','i.id')
        ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
        ->select('m.*','i.name','s.sub_category_name')
        
        ->orderBy('m.unit','asc')
        ->orderBy('i.name','asc')
        ->orderBy('m.renewal_date','asc')
        ->get();

        // ComplianceMasterModel::orderBy("id", "desc")
        //     ->get();
        $start_date = date("Y-m-d");
        $end_date = Date('Y-m-d', strtotime('+14 days'));
        collect($master_report)->map(function ($q) use ($start_date, $end_date,$item) {
            $q->expiry_date_background = false;
            $q->status = (int)$q->status;
            if ($q->expiry_date >= $start_date && $q->expiry_date <= $end_date) {
                $q->expiry_date_background = true;
            }
            return $q;
        });
        return view(
            "compliance.master",
            compact("units","item", "master_report")
        );
    }

    public function complianceItemListSearch(Request $request)
    {
        $master = ComplianceMasterModel::whereIn('unit',$request->unit)->get();

        $item = ComplianceItemModel::get();

        $sub_category = collect(ComplianceSubCategoryModel::get());

        collect($master)->map(function($q) use($sub_category,$item){
            $iteminfo=$item->where('id',$q->item_id)->first()??null;
            $q->name=($iteminfo)?$iteminfo->name:null;
            $q->sub_category_id=($iteminfo)?$iteminfo->sub_category_id:null;
            $q->category=$sub_category->where('id',$q->sub_category_id)->last()->sub_category_name ??null;
            return $q;
        });



        return $master;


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
            "expiry_data" => "nullable",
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
                $fileNameToStore = str_replace(' ', '-', $filename).'-'.date('ymdHis').".".$extension;
          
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
            $data["type"] = "success";
            $data["message"] = "Successfully Created";

            $masterData = DB::table('compliance_master_models as m')
                    ->join('compliance_item_models as i','m.item_id','=','i.id')
                    ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
                    ->select('m.*','i.name','s.sub_category_name')
                    ->where('m.id',$last_id)->first();

            $start_date = date("Y-m-d");
            $end_date = Date('Y-m-d', strtotime('+14 days'));
            $masterData->expiry_date_background = false;


            if ($masterData->expiry_date >= $start_date && $masterData->expiry_date <= $end_date) {
                $masterData->expiry_date_background = true;
            }

            $data["value"] = $masterData;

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
        $master = ComplianceMasterModel::where("id", $request->id)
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
            $end_date = date('Y-m-d',strtotime('+14 days'));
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
            $end_date = date('Y-m-d',strtotime('+14 days'));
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

    public function complianceMasterExcelReport()
    {
        $master = DB::table('compliance_master_models as m')
        ->join('hr_unit as u','m.unit','=','u.hr_unit_short_name')
        ->join('compliance_item_models as i','m.item_id','=','i.id')
        ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
        ->select('m.*','i.name','s.sub_category_name')->orderBy('m.id','desc')->get();
        $units = rtrim(implode(',',collect($master)->pluck('unit')->unique()->values()->all()),',');

        $result = ["master" => $master,"unit"=> $units];
        $filename = 'Master-Information-Report.xlsx';
        return Excel::download(new MasterReportExport($result), $filename);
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
        $input = json_decode($request->fields);

        $validator = Validator::make(collect($input)->all(), [
            "unit" => "required",
            "item" => "required",
            "renewal_data" => "required",
            "expiry_data" => "nullable",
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

            $complianceMasterModel->unit = $input->unit;
            $complianceMasterModel->item_id = $input->item;
            $complianceMasterModel->renewal_date = $input->renewal_data;
            $complianceMasterModel->expiry_date = $input->expiry_data;
            $complianceMasterModel->status = $input->status;
            $complianceMasterModel->remarks = $input->remarks;
            if ($request->hasFile("file1")) {
                $filename = pathinfo(
                    $request->file1->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $extension = $request->file1->getClientOriginalExtension();
                $fileNameToStore = str_replace(' ', '-', $filename).'-'.date('ymdHis').".".$extension;

                $request->file1->storeAs(
                    "Compliance/Master",
                    $fileNameToStore,
                    "public"
                );

                if($complianceMasterModel->file)
                {
                    if(Storage::exists('public'.'/'.$complianceMasterModel->file))
                    {
                        Storage::disk('public')->delete($complianceMasterModel->file);
                    }
                }
                $complianceMasterModel->file = 'storage/Compliance/Master/'.$fileNameToStore;
            }
            $complianceMasterModel->update_by = auth()->user()->id;

            $complianceMasterModel->save();

            $this->logFileWrite("Master Updated", $id);

            $data["type"] = "success";
            $data["message"] = "Successfully Updated";


            $masterData = DB::table('compliance_master_models as m')
            ->join('compliance_item_models as i','m.item_id','=','i.id')
            ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
            ->select('m.*','i.name','s.sub_category_name')->where('m.id',$id)->first();

            $start_date = date("Y-m-d");
            $end_date = Date('Y-m-d', strtotime('+14 days'));
            $masterData->expiry_date_background = false;


            if ($masterData->expiry_date >= $start_date && $masterData->expiry_date <= $end_date) {
                $masterData->expiry_date_background = true;
            }

            $data["value"] = $masterData;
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

    public function fileUploadComp(Request $request)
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
            $file = $item->file;

            if($item->delete()){
                if($file)
                {
                    if(File::exists($file)) {
                        File::deleteDirectory($file);
                    }
                }
                $data["type"] = "success";
                $data["message"] = "Successfully Deleted";
            }else{
                $data["message"] = "Failed To Delate";
            }

            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
    public function download($id){
        try {
            $master=DB::table('compliance_master_models')->where('id',$id)->get();

            $filepath = public_path($master->last()->file);
            if(File::exists($filepath)){
                return Response()->download($filepath);
            }
            toastr()->error('File not Found');
            return back();
        }catch (\Exception $e) {
            toastr()->error('File not Found');
            return back();
        }
    }

    public function compliance_details_report(){
        $data['units'] = collect(unit_authorization_by_id())->pluck('hr_unit_short_name')->all();
        $data['sub_categories'] = DB::table('compliance_sub_category_models')->select('id','sub_category_name')->get();
        $data['items'] = DB::table('compliance_item_models')->select('id','name')->get();
        return view('compliance.detail-reports', compact('data'));

    }

    public function compliance_details_report_data(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d',strtotime('+30 days'));
        try {
            if($input['report_type'] == 1)
            {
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
                ->leftJoin('compliance_item_models as i','m.item_id','=','i.id')
                ->leftJoin('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
                ->leftJoin('hr_unit as u','m.unit','=','u.hr_unit_short_name')
                ->select('m.id','m.unit','m.item_id','m.file','m.renewal_date','m.expiry_date','i.name as item_name','s.sub_category_name','i.department','i.is_approval','i.is_transaction',
                DB::raw("(SELECT COUNT(*) FROM compliance_item_dependencies WHERE item_id = m.item_id) AS total_dependencies"))
                ->where('i.is_transaction',2)
                ->when(isset($input['units']) && !empty($input['units']),function($q) use ($input){
                    $q->whereIn('m.unit',$input['units']);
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
                    $q->where('m.expiry_date','<>','')->whereBetween('m.expiry_date',[$from_expiry_date,$to_expiry_date]);
                })
                ->when(isset($input['show_expired']) && $input['show_expired'] == "true",function($q) use ($start_date,$end_date,$input){
                    $q->where('m.expiry_date','<>','')
                    ->where('m.expiry_date','<=',$end_date);
                })
                ->whereNull('i.deleted_at')
                ->where('i.is_approval',2)
                ->orderBy('u.hr_unit_id','asc')
                ->orderBy('i.id','asc')
                ->orderBy('m.id','asc')
                ->get())->groupBy('unit')->map(function($u,$key) use ($start_date,$end_date){
                    $unit = new stdClass;
                    $unit->unit_name = $key;
                    $unit->sub_categories = collect($u)->groupBy('sub_category_name')->map(function($s,$skey) use ($start_date,$end_date,$key){
                        $scat = new stdClass;
                        $scat->name = $skey;
                        $scat->rowspan = collect($s)->count();
                        $scat->items = collect($s)->groupBy('item_id')->map(function($i) use ($start_date,$end_date,$key){
                            $item  = collect($i)->last();
                            
                            $item->renewal_bg_color = '';
                            $item->expiry_bg_color = '';
                            if(!empty($item->expiry_date))
                            {
                            
                                if($item->expiry_date <= $start_date)
                                {
                                    $item->expiry_bg_color = 'red';
                                }else{
                                    if($item->expiry_date >= $start_date && $item->expiry_date <= $end_date)
                                    {
                                        $item->expiry_bg_color = '#fc9e5b';
                                    }
                                }
                                
                            }
                            if(!$item->renewal_date)
                            {
                                $item->renewal_bg_color = 'yellow';
                            }
                            $item->total_dependencies_expired = 0;
                            if($item->total_dependencies > 0)
                            {
                                $item->dependencies = $this->compliance_document_dependency($key,$item->item_id);
                                if(isset($item->dependencies[2]))
                                {
                                    $item->total_dependencies_expired = collect($item->dependencies)[2]->whereIn('bg_color',['#fc9e5b','red'])->count();
                                }
                                
                                
                            }else{
                                $item->dependencies = [];
                            }
                            $item->file_path = "";
                            if($item->file){
                                $item->file_path = url('/').'/'.$item->file;
                            }
                            
                            return $item;
                        })->values()->all();
                        return $scat;
                    })->values()->all();
                    return $unit;
                })->values()->all();
                // dd($master_data);
                $urldata = http_build_query($input) . "\n";
                $result['data']     = $master_data;
                $result['input']    = $input;

                $result['url_data'] = url("/compliance/details-report/data?$urldata");
                if (isset($input['excel']) && $input['excel'] == 'download') {
                    $filename = 'Document-Management-Report-'.date('ymd').'.xlsx';
                    return Excel::download(new ComplianceDetailsReportExport($result), $filename);
                }
                if (isset($input['pdf']) && $input['pdf'] == 'download') {
                    return PDF::loadView('compliance.report.report-pdf', $result)->download('Document-Management-Report-'.date('ymd').'.pdf');
                }

            }else{
                $dependencies = collect(DB::table('compliance_item_dependencies as d')
                ->select('i.id','i.name','d.dependency_id','i.is_transaction','i.department','d.item_id','i.is_approval')
                ->join('compliance_item_models as i','d.dependency_id','=','i.id')
                ->where('i.is_transaction',2)
                ->whereNull('i.deleted_at')
                ->orderBy('d.dependency_id','asc')
                ->get())->groupBy('item_id');
                $items = DB::table('compliance_item_models')
                ->where('is_transaction',2)
                ->where('is_approval',2)
                ->whereNull('deleted_at')
                ->orderBy('id','asc')
                ->get();

                $master_data = collect($items)->map(function($q) use ($dependencies){
                    $q->total_dependencies =  isset($dependencies[$q->id]) ? count($dependencies[$q->id]) : 0;
                    if(isset($dependencies[$q->id]))
                    {
                        $q->dependencies = collect($dependencies[$q->id])->map(function($s) use ($dependencies){
                            if ($s->is_approval == 1) {
                                $s->total_dependencies =  isset($dependencies[$s->id]) ? count($dependencies[$s->id]) : 0;
                                $s->dependencies = isset($dependencies[$s->id]) ? $dependencies[$s->id] : [];
                            }else{
                                $s->total_dependencies =  0;
                            }
                            return $s;
                        });
                    }else{
                        $q->dependencies = [];
                    }
                    
                    return $q;
                });
                // dd($input,$master_data);
                $urldata = http_build_query($input) . "\n";
                $result['data']     = $master_data;
                $result['input']    = $input;

                $result['url_data'] = url("/compliance/details-report/data?$urldata");
                if (isset($input['excel']) && $input['excel'] == 'download') {
                    $filename = 'Document-Management-Report-'.date('ymd').'.xlsx';
                    return Excel::download(new ComplianceDetailsReportExport($result), $filename);
                }
                if (isset($input['pdf']) && $input['pdf'] == 'download') {
                    return PDF::loadView('compliance.report.report-pdf', $result)->download('Document-Management-Report-'.date('ymd').'.pdf');
                }
            }
            
        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function compliance_document_dependency($unit,$item_id)
    {

        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d',strtotime('+30 days'));
        $result = collect([]);
        $dependencies = collect(DB::table('compliance_item_dependencies as d')
        ->select('i.id','i.name','d.dependency_id','i.is_transaction','i.department','d.item_id','i.is_approval')
        ->leftJoin('compliance_item_models as i','d.dependency_id','=','i.id')
        ->whereNull('i.deleted_at')
        ->orderBy('d.dependency_id','asc')
        ->get())->groupBy('item_id')->all();

        $item_dependencies = isset($dependencies[$item_id]) ? $dependencies[$item_id] : [];
 
        if(count($item_dependencies) > 0)
        {
            $documents = collect(DB::table('compliance_master_models as m')
            ->select('m.id','m.renewal_date','m.expiry_date','m.file','m.item_id')
            ->join('compliance_item_models as i','m.item_id','=','i.id')
            ->where('m.unit',$unit)
            ->whereNull('i.deleted_at')
            ->orderBy('m.id','desc')
            ->get())->groupBy('item_id')->all();

            $result = collect($item_dependencies)->map(function($q) use ($start_date,$end_date,$unit,$item_id,$dependencies,$documents){
                $item = new stdClass;
                $item->id = $q->id;
                $item->name = $q->name;
                $item->is_transaction = $q->is_transaction;
                $item->renewal_date = '';
                $item->expiry_date = '';
                $item->paid_date = '';
                $item->paid_amount = 0;
                $item->renewal_bg_color = '';
                $item->expiry_bg_color = '';
                $item->department = $q->department ?? '';
                $item->is_approval = $q->is_approval ?? '';
                $item->is_transaction = $q->is_transaction;
                $item->file_path = "";
                if($item->is_transaction == 2)
                {

                    $document = isset($documents[$q->id]) ? $documents[$q->id][0] : "";
                    $sub_item_dependencies = isset($dependencies[$q->id]) ? $dependencies[$q->id] : [];
                    $item->total_dependencies = count($sub_item_dependencies);
                    if($document)
                    {
                        $item->renewal_date = $document->renewal_date;
                        $item->expiry_date = $document->expiry_date;
                       
                        if($document->expiry_date)
                        {
                            if($document->expiry_date <= $start_date)
                            {
                                $item->expiry_bg_color = 'red';
                            }else{
                                if($document->expiry_date >= $start_date && $document->expiry_date <= $end_date)
                                {
                                    $item->expiry_bg_color = '#fc9e5b';
                                }
                            }
                        }
                        
                        if($document->file){
                            $item->file_path = url('/').'/'.$document->file;
                        }
                        
                    }else{
                        $item->renewal_bg_color = 'yellow';
                    }
                    if($item->total_dependencies > 0 && (int) $item->is_approval == 1)
                    {
                        
                        $sitem_id = $item->id;
                        $item->dependencies = collect($sub_item_dependencies)->map(function($sq) use ($start_date,$end_date,$unit,$sitem_id,$dependencies,$documents){
                            $sub_item = new stdClass;
                            $sub_item->id = $sq->id;
                            $sub_item->name = $sq->name;
                            $sub_item->is_transaction = $sq->is_transaction;
                            $sub_item->renewal_date = '';
                            $sub_item->expiry_date = '';
                            $sub_item->paid_date = '';
                            $sub_item->paid_amount = 0;
                            $sub_item->renewal_bg_color = '';
                            $sub_item->expiry_bg_color = '';
                            $sub_item->department = $sq->department ?? '';
                            $sub_item->is_approval = $sq->is_approval ?? '';
                            $sub_item->file_path = "";
                            if($sub_item->is_transaction == 2)
                            {
                                $sdocument = isset($documents[$sq->id]) ? $documents[$sq->id][0] : "";

                                if($sdocument)
                                {
                                    $sub_item->renewal_date = $sdocument->renewal_date;
                                    $sub_item->expiry_date = $sdocument->expiry_date;
                                    
                                    if($sdocument->expiry_date)
                                    {
                                        if($sdocument->expiry_date <= $start_date)
                                        {
                                            $sub_item->expiry_bg_color = 'red';
                                        }else{
                                            if($sdocument->expiry_date >= $start_date && $sdocument->expiry_date <= $end_date)
                                            {
                                                $sub_item->expiry_bg_color = '#fc9e5b';
                                            }
                                        }
                                    }
                                    if($sdocument->file){
                                        $sub_item->file_path = url('/').'/'.$sdocument->file;
                                    }
                                    
                                }else{
                                    $sub_item->renewal_bg_color = 'yellow';
                                    
                                }
                            }else{
                                $sdocument = DB::table('compliance_item_transactions')
                                ->where([['unit',$unit],['item_id',$sitem_id],['transaction_item_id',$sq->id]])
                                ->orderByDesc('id')
                                ->first();
                                if($sdocument)
                                {
                                    $sub_item->paid_date = $sdocument->paid_date;
                                    $sub_item->paid_amount = number_format($sdocument->paid_amount,2,'.','');
                                }
                            }
                            return $sub_item;
                        })->groupBy('is_transaction')->all();
                    }else{
                        
                        $item->dependencies = [];
                    }
                }else{
                   
                    $document = DB::table('compliance_item_transactions')
                    ->where([['unit',$unit],['item_id',$item_id],['transaction_item_id',$q->id]])
                    ->orderByDesc('id')
                    ->first();
                    if($document)
                    {
                        $item->paid_date = $document->paid_date;
                        $item->paid_amount = number_format($document->paid_amount,2,'.','');
                    }
                }
                
                return $item;
            })->groupBy('is_transaction')->all();
        }
        
        return $result;
    }


    public function complianceMasterDocumentData(Request $request)
    {
        $result['type'] = 'success';
        $input = $request->all();
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d',strtotime('+14 days'));
        try {
            // $from_renewal_date = $to_renewal_date = $from_expiry_date = $to_expiry_date = "";
            // if(isset($input['from_renewal_date']) && isset($input['to_renewal_date']))
            // {
            //     if(!empty($input['from_renewal_date']) && !empty($input['to_renewal_date']))
            //     {
            //         $from_renewal_date = $input['from_renewal_date'];
            //         $to_renewal_date = $input['to_renewal_date'];
            //     }
            // }
            // if(isset($input['from_expiry_date']) && isset($input['to_expiry_date']))
            // {
            //     if(!empty($input['from_expiry_date']) && !empty($input['to_expiry_date']))
            //     {
            //         $from_expiry_date = $input['from_expiry_date'];
            //         $to_expiry_date = $input['to_expiry_date'];
            //     }
            // }
            $master_data = collect(DB::table('compliance_master_models as m')
            ->join('compliance_item_models as i','m.item_id','=','i.id')
            ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
            ->select('m.*','i.name','s.sub_category_name')
            ->when(isset($input['unit']) && !empty($input['unit']),function($q) use ($input){
                $q->whereIn('m.unit',$input['unit']);
            })
            // ->when(isset($input['sub_categories']) && !empty($input['sub_categories']),function($q) use ($input){
            //     $q->whereIn('i.sub_category_id',$input['sub_categories']);
            // })
            ->when(isset($input['items']) && !empty($input['items']),function($q) use ($input){
                $q->whereIn('m.item_id',$input['items']);
            })
            // ->when($from_renewal_date && $to_renewal_date,function($q) use ($from_renewal_date,$to_renewal_date){
            //     $q->whereBetween('m.renewal_date',[$from_renewal_date,$to_renewal_date]);
            // })
            // ->when($from_expiry_date && $to_expiry_date,function($q) use ($from_expiry_date,$to_expiry_date){
            //     $q->whereBetween('m.expiry_date',[$from_expiry_date,$to_expiry_date]);
            // })
            // ->when(isset($input['show_expired']) && $input['show_expired'] == "true",function($q) use ($start_date,$end_date){
            //     $q->whereBetween('m.expiry_date',[$start_date,$end_date]);
            // })
            ->orderBy('m.unit','asc')
            ->orderBy('i.name','asc')
            ->orderBy('m.renewal_date','asc')
            ->get());

            $master_data = $master_data->map(function($q) use ($start_date,$end_date){
                $q->expiry_date_background = false;
                if ($q->expiry_date >= $start_date && $q->expiry_date <= $end_date) {
                    $q->expiry_date_background = true;
                }
                return $q;
            })->values();

            $units = rtrim(implode(',',collect($master_data)->pluck('unit')->unique()->values()->all()),',');
            $urldata = http_build_query($input) . "\n";
            $result['data']     = $master_data;
            $result['units']     = $units;
            $result['input']    = $input;
            $result['url_data'] = url("/compliance/master-document-data?$urldata&export=excel");
            if (isset($input['export']) && $input['export'] == 'excel') {
                $filename = 'Document-Report.xlsx';
                return Excel::download(new MasterReportExport($result), $filename);
            }

        } catch (\Exception $e) {
            $result['type'] = 'error';
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function document_pdf(){
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d',strtotime('+14 days'));

        $report_data = collect(DB::table('compliance_master_models as m')
        ->join('hr_unit as u','m.unit','=','u.hr_unit_short_name')
        ->join('compliance_item_models as i','m.item_id','=','i.id')
        ->join('compliance_sub_category_models as s','i.sub_category_id','=','s.id')
        ->select('m.*','i.name','s.sub_category_name')
        ->whereBetween('m.expiry_date',[$start_date,$end_date])
        ->orderBy('u.hr_unit_id','asc')
        ->orderBy('i.name','asc')
        ->orderBy('m.renewal_date','asc')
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

        return PDF::loadView('compliance.report.document-expiry-report-pdf', compact('report_data'))->download('document-report.pdf');
    }
}
