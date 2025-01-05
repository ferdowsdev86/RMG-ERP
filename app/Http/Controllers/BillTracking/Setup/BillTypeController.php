<?php

namespace App\Http\Controllers\BillTracking\Setup;

use Validator, DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\Setup\BillType;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\BillTracking\Setup\ServiceSupportBillType;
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
            "supplier_type" => "required",
            "section_type" => "required",
            "department_id" => "required|array"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        if (BillType::where('bill_type', $request->bill_type)->whereNull('deleted_at')->exists()) {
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
            "supplier_type" => "required",
            "section_type" => "required",
            "department_id" => "required|array"
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        } else {

            if (BillType::where([['id', '!=', $id], ['bill_type', $request->bill_type]])->exists()) {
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

    public function serviceSupportBillType()
    {
        $data["type"] = "error";

        $offset = 0;
        $data['data'] = [];
        $serial = 1;
        ServiceSupportBillType::with([
            'acc_head',
            // 'many_departments.department',
            // 'costcenter'
            ])
        // ->limit(10)->offset($offset)
        ->get()->map(function ($billType) use (&$data, &$serial) {
            // $departments = '';
            // if ($billType->many_departments->count() > 0) {
            //     $departments = collect($billType->many_departments)
            //         ->map(function ($item) {
            //             return $item['department']->hr_department_name;
            //         })
            //         ->implode(', ');
            // }
            $data['data'][] = [
                'serial' => $serial,
                'name' => $billType->name,
                'acc_head' => $billType->acc_head->name . '[' . $billType->acc_head->code . ']',
                // 'departments' => $departments,
                // 'cost_center' => $billType->costcenter ?? '-',
            ];

            $serial++;
        });

        if (request()->has('search') && strlen(request()->search)) {
            $searchTerm = strtolower(request()->search); // Convert search term to lowercase for case-insensitive comparison
        
            $filteredData = collect($data['data'])->filter(function ($item) use ($searchTerm) {
                return (strpos(strtolower($item['name']), $searchTerm) !== false) || // Search in name
                       (strpos(strtolower($item['acc_head']), $searchTerm) !== false);
                    //    || // Search in acc_head
                    //    (strpos(strtolower($item['departments']), $searchTerm) !== false); // Search in departments
            });
        
            $data['data'] = $filteredData->values()->all(); // Reset data with filtered results
        }

        $page = request()->has('page') ? request()->page : 1;
        $rows = $data['data'];
        $perPage = 15;

        if (request()->has('per_page')) $perPage = request()->per_page;
        
        $offset = max(0, ($page - 1) * $perPage);
        $resultArray = array_slice($rows, $offset, $perPage);
        $paginator = new LengthAwarePaginator($resultArray, count($rows), $perPage, $page);
        $paginator->setPath(url()->current());
        $paginator->appends(['per_page' => $perPage]);

        // $data = [
        //     'data' => extract_paginated_response($paginator->toArray()),
        // ];

        $data['data'] = extract_paginated_response($paginator->toArray());

        $data['type'] = "success";

        if (request()->wantsJson()) {
            return $data;
        }

        return view('bill-tracking.setup.service_support_bill_type_setup', compact('data'));
    }

    public function storeSupportBillType(Request $request)
    {

    }

    public function showSupportBillType($bill)
    {

    }

    public function updateSupportBillType(Request $request, $bill)
    {

    }
}
