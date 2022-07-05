<?php

namespace App\Http\Controllers\Compliance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Cache, Validator;
use App\Models\Compliance\ComplianceMasterModel;

use App\Models\Compliance\ComplianceCategoryModel;
use App\Models\Compliance\ComplianceSubCategoryModel;
use App\Models\Compliance\ComplianceItemModel;
use Illuminate\Support\Facades\File;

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
        $item = ComplianceItemModel::get();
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

        collect($master)->map(function($q) use($item){
            $q->sub_category=$item->where('id',$q->item_id)->first()->sub_category;
            $q->item_name=$item->where('id',$q->item_id)->first()->name;
            return $q;
        });

        return $master;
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
}
