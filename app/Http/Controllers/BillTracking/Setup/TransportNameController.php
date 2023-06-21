<?php

namespace App\Http\Controllers\BillTracking\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillTracking\Setup\BillType;
use App\Models\BillTracking\AccountHead;
use Validator, DB;


class TransportNameController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $department = $data['department'] = collect(department_by_id())->values();
        $data['billType'] = BillType::with('acc_head', 'costcenter')->orderByDesc('id')->get();

        collect($data['billType'])->map(function ($q) use ($department) {
            $q->department_id = json_decode($q->department_id);
            $q->hr_department_name = $department->whereIn('hr_department_id', $q->department_id)->pluck('hr_department_name')->join(', ') ?? null;
        });
        $data['bill_category'] = [
            ['key'=>'import', 'value'=>'Import'],
            ['key'=>'export', 'value'=>'Export'],
            ['key'=>'others', 'value'=>'Others']
        ];
        $data['accountHead'] = AccountHead::get();
        return view('bill-tracking.setup.transport_setup', compact('data'));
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
        $data['status'] = false;
        $validator = Validator::make($request->all(), [
            "bill_type" => "required",
            "department_id" => "required",
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        if (DB::table('bill_type')->where([['bill_type', $request->bill_type], ['department_id', $request->department_id], ['head_code', $request->head_code], ['cost_center', $request->cost_center]])->whereNull('deleted_at')->exists()) {
            $data["message"] = "This record already used!";
            return $data;
        }

        DB::beginTransaction();
        try {
            $billType = new BillType();
            $billType->bill_type = $request->bill_type;
            $billType->department_id = json_encode($request->department_id) ?? null;
            $billType->head_code = $request->head_code;
            $billType->cost_center = $request->cost_center;
            $billType->created_by = auth()->user()->id;
            $billType->save();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
           

            $billType->department = collect(department_by_id())->whereIn('hr_department_id', json_decode($billType->department_id));
            $data["value"] =  BillType::with( 'acc_head', 'costcenter')->findOrFail($billType->id);
            $data["value"]->department_id = json_decode($data["value"]->department_id);
            $data["value"]->hr_department_name = $billType->department->pluck('hr_department_name')->join(', ') ?? null;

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
        //
        $input = $request->all();
        $data['status'] = false;

        $validator = Validator::make($request->all(), [
            "bill_type" => "required",

        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {
            if (DB::table('bill_type')->where([['id', '!=', $id], ['bill_type', $request->bill_type], ['department_id', $request->department_id], ['head_code', $request->department_id], ['cost_center', $request->department_id]])->whereNull('deleted_at')->exists()) {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {

            $BillType = BillType::find($id);
            $update_data = collect($request->all())->except(['id', 'index'])->merge([
                'updated_by' => auth()->user()->id
            ])->all();
            $update_data['department_id'] = json_encode($update_data['department_id']);
            $BillType->update($update_data);

            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';
            $BillType->department = collect(department_by_id())->whereIn('hr_department_id', json_decode($BillType->department_id));
            $data["value"] =  BillType::with( 'acc_head', 'costcenter')->findOrFail($id);
            $data["value"]->department_id = json_decode($data["value"]->department_id);
            $data["value"]->hr_department_name = $BillType->department->pluck('hr_department_name')->join(', ') ?? null;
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
        $data["type"] = "error";
        try {
            $BillType = BillType::findOrFail($id);
            if (auth()->user()->hasRole('Super Admin')) {
                $BillType->forceDelete();
            } else {
                $BillType->delete();
            }
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
