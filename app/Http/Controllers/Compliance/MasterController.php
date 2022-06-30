<?php

namespace App\Http\Controllers\Compliance;

use App\Http\Controllers\Controller;
use App\Models\Compliance\ComplianceItemModel;
use App\Models\Compliance\ComplianceMasterModel;
use Cache;
use DB;
use Illuminate\Http\Request;
use Validator;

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
        $unit = DB::table('hr_unit')->get();
        $item = ComplianceItemModel::get();

        $master_report = ComplianceMasterModel::with('item')->orderBy('id', 'desc')->get();
        $currentDate = date("Y/m/d");
        $past_three_date = Date('Y/m/d', strtotime('-3 days'));
        collect($master_report)->map(function ($q) use ($currentDate, $past_three_date) {
            $q->expiry_date = date('Y/m/d', strtotime($q->expiry_date));
            $q->expiry_date_background = false;
            if ($q->expiry_date >= $past_three_date && $q->expiry_date <= $currentDate) {
                $q->expiry_date_background = true;
            }
            return $q;
        });

        return view('compliance.master', compact('unit', 'item', 'master_report'));
    }

    public function complianceItemListSearch(Request $request)
    {

        $master = ComplianceMasterModel::where('unit', $request->unit)->pluck('item_id');


        return ComplianceItemModel::whereIn('id', $master)->get();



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


        $data['type'] = 'error';

        $validator = Validator::make(collect($input)->all(), [
            'unit' => 'required',
            'item_id' => 'required',
            'renewal_data' => 'required',

        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            return $data;
        }

        // DB::beginTransaction();
        try {
            // dd($request->all());
            $ComplianceMasterModel = new ComplianceMasterModel();
            $ComplianceMasterModel->unit = $input->unit;
            $ComplianceMasterModel->item_id = $input->item_id;
            $ComplianceMasterModel->renewal_date = $input->renewal_data;
            $ComplianceMasterModel->expiry_date = $input->expiry_data;
            $ComplianceMasterModel->status = $input->status;
            $ComplianceMasterModel->remarks = $input->remarks;

            $ComplianceMasterModel->extension = $input->remarks;

            if ($request->hasFile('file1')) {
                $filename = pathinfo($request->file1->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $request->file1->getClientOriginalExtension();
                $ComplianceMasterModel->extension = $extension;
                $fileNameToStore = $ComplianceMasterModel->unit . $ComplianceMasterModel->item_id . '.' . $extension;
                $request->file1->storeAs('fileUploadMasterReport', $fileNameToStore, 'public');
                $ComplianceMasterModel->file = $fileNameToStore;
                ///return $fileNameToStore;
            }
            $ComplianceMasterModel->update_by = auth()->user()->id;
            $ComplianceMasterModel->created_by = auth()->user()->id;
            $ComplianceMasterModel->save();

            $last_id = $ComplianceMasterModel->id;

            $this->logFileWrite("Item Saved", $last_id);
            Cache::forget('store_item_by_id');
            $data['type'] = 'success';
            $data['message'] = 'Successfully Created';

            $data['value'] = ComplianceMasterModel::with('item')->findOrFail($last_id);
            //DB::commit();
            return response($data);
        } catch (\Exception $e) {
            //  DB::rollback();
            $data['message'] = $e->getMessage();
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

        // return ComplianceMasterModel::with('item')-where('item_id',$request->item)->where('unit',$request->unit)->get();

        return $master = ComplianceMasterModel::where('item_id', $request->item)->where('unit', $request->unit)->get();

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
        $data['type'] = 'error';

        $validator = Validator::make($request->all(), [
            'unit' => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            return $data;
        } else {
            $check_sub_category_name = ComplianceMasterModel::where('id', '!=', $id)->where('unit', $request->unit)->where('item_id', $request->item_id)->first();
            if ($check_sub_category_name) {
                $data['message'][] = 'Unit Name Already exist!';
                return $data;
            }
        }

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

            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated';
            $data['value'] = ComplianceMasterModel::with('item')->findOrFail($complianceMasterModel->id);
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function mbmUnit(Request $request)
    {

        return $data = ComplianceMasterModel::where('item', $request->item_name)->whereIn('unit', $request->unit)->get();

    }

    public function fileUpload(Request $request)
    {

        if ($request->hasFile('file1')) {
            $filename = pathinfo($request->file1->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $request->file1->getClientOriginalExtension();
            $fileNameToStore = $request->id . '.' . $extension;
            $request->file1->storeAs('fileUploadMasterReport', $fileNameToStore, 'public');
        }

    }

    public function complianceReport()
    {

        $item = ComplianceItemModel::with('sub_category')->orderBy('id', 'desc')->get();
        $unit = DB::table('hr_unit')->get();

        //$item = ComplianceItemModel::get();

        //return $item;

        //dd($item);
        //foreach($item as $items){

        // return $items->sub_category->category->category_name;

        //}

        // ComplianceItemModel

        //return  $comments = ComplianceCategoryModel::get();

        // return  $comments = ComplianceCategoryModel::find(1)->sub_category;

        return view('compliance.report', compact('item', 'unit'));

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        try {
            $item = ComplianceMasterModel::findOrFail($id);
            $item->delete();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Deleted';
            return response($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
