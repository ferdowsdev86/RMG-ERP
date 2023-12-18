<?php

namespace App\Http\Controllers\BillTracking\Setup;

use Validator, DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\Setup\BillType;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BillTypeController extends Controller
{

    public function index(Request $request)
    {
        $department = $data['department'] = collect(department_by_id())->values();
        $data['billType'] = BillType::with('acc_head', 'costcenter')->orderByDesc('id')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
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
        return view('bill-tracking.setup.bill_type_setup', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = BillType::with(['acc_head','many_departments.department','costcenter'])

        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('bill_type', 'like', "%{$request->search}%")
                ->orWhere(function($s) use ($request){
                    $s->whereHas('acc_head', function ($query) use ($request){
                        $query->where('name', 'like', "%{$request->search}%");
                    });
                })
                ->orWhere(function($s) use ($request){
                    $s->whereHas('costcenter', function ($query) use ($request){
                        $query->where('hr_department_name', 'like', "%{$request->search}%");
                    });
                })
                ->orWhere(function($s) use ($request){
                    $s->whereHas('many_departments.department', function ($query) use ($request){
                        $query->where('hr_department_name', 'like', "%{$request->search}%");
                    });
                });
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });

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

    public function store(Request $request)
    {
        $data['status'] = false;
        $validator = Validator::make($request->all(), [
            "bill_type" => "required",
            "department_id" => "required|array"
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
            $billType = BillType::create(collect($request->all())->except(['id', 'department_id'])->merge([
                'created_by' => auth()->user()->id
            ])->all());
            $billType = BillType::with('departments')->find($billType->id);
            if($billType)
            {
                if(count($request->department_id) > 0)
                {
                    $billType->departments()->sync($request->department_id);
                }
                $data['status'] = true;
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Failed to save';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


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
        $data['status'] = false;
        $validator = Validator::make($request->all(), [
            "bill_type" => "required",
            "department_id" => "required|array"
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
            $billType =BillType::with('departments')->find($id);
            $billType->update(collect($request->all())->except(['id', 'department_id'])->merge([
                'updated_by' => auth()->user()->id
            ])->all());
            if($billType)
            {
                if(count($request->department_id) > 0)
                {
                    $billType->departments()->sync($request->department_id);
                }
                $data['status'] = true;
                $data['message'] = 'Data updated successfully';
            }else{
                $data['message'] = 'Failed to update';
            }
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
