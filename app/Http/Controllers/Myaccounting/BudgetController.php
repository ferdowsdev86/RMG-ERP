<?php

namespace App\Http\Controllers\Myaccounting;

use DateTime;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\AccountGroup;
use App\Models\PmsModels\Accounts\CashBudgetTransfer;
use App\Models\PmsModels\Accounts\CashBudgetTransferChild;
use App\Models\PmsModels\Accounts\CashBudgetEmployee;
use App\Models\PmsModels\Accounts\ChartOfAccount;

class BudgetController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if (auth()->user()->canany(["Cash Budget", "Budget"])) {
            $data['title'] = 'Cash Budget Report';
            $data['units'] = Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name')->get();
            $data['cost_centers'] = CostCentre::get();
            return view('accounting.backend.pages.reports.cash-budget.index', $data);
        } else {
            return $this->backWithError('Unauthorized');
        }
    }

    public function generalReport(Request $e){
        $data['title'] = 'General Budget Report';
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name')->get();
        $data['cost_centers'] = CostCentre::get();
        $data['all_cost_centers'] = CostCentre::select('name', 'id', 'hr_unit_id')
            ->groupBy('name')
            ->orderBy('name', 'asc')
            ->get();

        return view('finance.budget.general-report', compact('data'));
    }

    public function budgetReport()
    {
        $data['title'] = 'Cash Budget Report';
        $data['units'] = Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name')->get();
        $data['cost_centers'] = CostCentre::get();
        $data['all_cost_centers'] = CostCentre::select('name', 'id', 'hr_unit_id')
            ->groupBy('name')
            ->orderBy('name', 'asc')
            ->get();

        return view('accounting.backend.pages.reports.cash-budget.report', compact('data'));
    }

    public function budgetReportData(Request $e){
        $cost_center_id = $e->cost_center_id > 0 ? [$e->cost_center_id] : [];
        $report_type = $e->report_type ? $e->report_type : '';
        if(!empty($e->unit_id) && in_array(-1, $e->unit_id) && $e->cost_center_id > 0){
            $ccs = CostCentre::find($e->cost_center_id);
            $cost_center_id = $ccs ? CostCentre::where('name', $ccs->name)->pluck('id') : [];
        }

        $qry = DB::table('pms.cash_budget_employee as cbe')
            ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.id', 'cbe.cash_budget_transfer_child_id')
            ->join('pms.cash_budget_transfer as cbt', 'cbtc.cash_budget_transfer_id', 'cbt.id')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'cbtc.coa_id')
            ->join('hr_unit as unit', 'unit.hr_unit_id', 'cbt.unit_id')
            ->join('pms.cost_centres as cc', 'cc.id', 'cbt.cost_center_id')
            ->where('cbt.month', ($e->budget_month ? $e->budget_month : date('Y-m')))
            ->where('cbe.status', 1)
            ->where('cbe.approved_amount', '>', 0)
            ->when($e->unit_id && !in_array(-1, $e->unit_id), function ($q) use ($e) {
                $q->whereIn('cbt.unit_id', $e->unit_id);
            })
            ->when(!empty($cost_center_id), function($q) use($cost_center_id){
                $q->whereIn('cbt.cost_center_id', $cost_center_id);
            })
            ->select(
                'coa.id as coa_id',
                'coa.code',
                'coa.name',
                'cc.name as department',
                'cc.id as cost_center_id',
                'unit.hr_unit_short_name as unit',
                'unit.hr_unit_id as unit_id',
                'cbtc.coa_id as cbtc_coa_id',
                DB::raw("sum(cbe.budget_amount) as budget_amount"),
                DB::raw("sum(cbe.approved_amount) as approved_amount")
            );
            if(!empty($e->unit_id) && in_array(-1, $e->unit_id)){
                $qry = $qry->groupBy(['cbtc.coa_id', 'cc.name'])->orderBy('cc.name', 'asc');
            } else {
                $qry = $qry->groupBy(['cbt.unit_id', 'cbt.cost_center_id', 'cbtc.coa_id'])->orderBy('cbt.cost_center_id', 'asc');
            }
            
            $qry = $qry->get()
            ->keyBy(function ($item) {
                return $item->unit_id . '-' . $item->cost_center_id . '-' . $item->coa_id;
            });

        $coa_ids = collect($qry)->pluck('coa_id');//->unique()->sort()->implode(',');
        $cost_center_ids = collect($qry)->pluck('cost_center_id');//->unique()->sort()->implode(',');
        // dd($cost_center_ids);
        $unit_ids = collect($qry)->pluck('unit_id');
        $entries = DB::table('pms.entries as e')
            ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            ->join('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->where('e.date', 'like', '%' . ($e->budget_month ? $e->budget_month : date('Y-m')) . '%')
            ->whereIn('e.unit_id', $unit_ids)
            ->whereIn('ei.chart_of_account_id', $coa_ids)
            ->whereIn('ei.cost_centre_id', $cost_center_ids)
            ->where('ei.debit_credit', 'D')
            ->select(
                'e.unit_id',
                'ei.cost_centre_id as cost_center_id',
                'ei.chart_of_account_id as coa_id',
                DB::raw("sum(ei.amount) as actual_amount")
            );
            if(!empty($e->unit_id) && in_array(-1, $e->unit_id)){
                $entries = $entries->groupBy(['ei.cost_centre_id', 'ei.chart_of_account_id']);
            } else {
                $entries = $entries->groupBy(['e.unit_id', 'ei.cost_centre_id', 'ei.chart_of_account_id']);
            }
            $entries = $entries->get()
            ->keyBy(function ($item) {
                return $item->unit_id . '-' . $item->cost_center_id . '-' . $item->coa_id;
            });

        $arr['budget_data'] = [];
        foreach ($qry as $k => $ftc) {
            // $actual = isset($entries[$k]) ? $entries[$k]->actual_amount : 0;
            $arr['budget_data'][] = [
                'unit' => $ftc->unit,
                'department' => $ftc->department,
                'code' => $ftc->code,
                'name' => $ftc->name,
                'approved_amount' => $ftc->approved_amount,
                // 'actual_amount' => $actual,
                // 'balance_amount' => isset($entries[$k]) ? $ftc->approved_amount - $entries[$k]->actual_amount : $ftc->approved_amount,
            ];
        }

        $arr['general_data'] = [];
        if($report_type){
            $entries2 = DB::table('pms.entries as e')
            ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            ->join('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->where('e.date', 'like', '%' . ($e->budget_month ? $e->budget_month : date('Y-m')) . '%')
            ->where('ei.debit_credit', 'D')
            ->select(
                'e.unit_id',
                'ei.cost_centre_id as cost_center_id',
                'ei.chart_of_account_id as coa_id',
                DB::raw("sum(ei.amount) as actual_amount")
            );
            if(!empty($e->unit_id) && in_array(-1, $e->unit_id)){
                $entries2 = $entries2->groupBy(['ei.cost_centre_id', 'ei.chart_of_account_id']);
            } else {
                $entries2 = $entries2->groupBy(['e.unit_id', 'ei.cost_centre_id', 'ei.chart_of_account_id']);
            }
            $entries2 = $entries2->get()
            ->keyBy(function ($item) {
                return $item->unit_id . '-' . $item->cost_center_id . '-' . $item->coa_id;
            });
            // dd($entries);

            $coa_ids = ChartOfAccount::get(['id','code','name'])->keyBy('id');
            $ccs = CostCentre::get()->keyBy('id');
            $units = Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name as name')->get()->keyBy('hr_unit_id');
            // dd(collect($entries)->keys()->toArray());
            $clv_entries = collect($entries)->keys()->toArray();
            foreach ($entries2 as $k => $ftc2) {
                if(!in_array($k, $clv_entries)){
                    $actual = isset($entries2[$k]) ? $entries2[$k]->actual_amount : 0;
                    $arr['general_data'][] = [
                        'unit' => $units[$ftc2->unit_id]->name,
                        'department' => $ccs[$ftc2->cost_center_id]->name,
                        'name' => $coa_ids[$ftc2->coa_id]->name,
                        'code' => $coa_ids[$ftc2->coa_id]->code,
                        'approved_amount' => 0,
                        'actual_amount' => $actual,
                        'balance_amount' => 0,
                    ];    
                }
            }
        }

        return $arr;
    }

    public function budgetReportDataPdf(){
        $unit_ids = request()->has('unit_ids') ? request()->unit_ids : [];
        $budget_month = request()->has('bm') ? request()->bm : '';
        $cost_center_id = request()->has('cc') && request()->cc > 0 ? [request()->cc] : [];
        if(!empty($unit_ids) && in_array(-1, [$unit_ids]) && request()->cc > 0){
            $ccs = CostCentre::find(request()->cc);
            $cost_center_id = $ccs ? CostCentre::where('name', $ccs->name)->pluck('id') : [];
        }

        $qry = DB::table('pms.cash_budget_employee as cbe')
            ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.id', 'cbe.cash_budget_transfer_child_id')
            ->join('pms.cash_budget_transfer as cbt', 'cbtc.cash_budget_transfer_id', 'cbt.id')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'cbtc.coa_id')
            ->join('hr_unit as unit', 'unit.hr_unit_id', 'cbt.unit_id')
            ->join('pms.cost_centres as cc', 'cc.id', 'cbt.cost_center_id')
            ->where('cbt.month', ($budget_month ?? date('Y-m')))
            ->where('cbe.status', 1)
            ->where('cbe.approved_amount', '>', 0)
            ->when($unit_ids && !in_array(-1, [$unit_ids]), function ($q) use ($unit_ids) {
                $q->whereIn('cbt.unit_id', [$unit_ids]);
            })
            ->when(!empty($cost_center_id), function($q) use($cost_center_id){
                $q->whereIn('cbt.cost_center_id', $cost_center_id);
            })
            ->select(
                'coa.id as coa_id',
                'coa.code',
                'coa.name',
                'cc.name as department',
                'cc.id as cost_center_id',
                'unit.hr_unit_short_name as unit',
                'unit.hr_unit_id as unit_id',
                DB::raw("sum(cbe.budget_amount) as budget_amount"),
                DB::raw("sum(cbe.approved_amount) as approved_amount")
            );
            if(!empty($unit_ids) && in_array(-1, [$unit_ids])){
                $qry = $qry->groupBy(['cbtc.coa_id', 'cc.name'])->orderBy('cc.name', 'asc');
            } else {
                $qry = $qry->groupBy(['cbt.unit_id', 'cbt.cost_center_id', 'cbtc.coa_id'])->orderBy('cbt.cost_center_id', 'asc');
            }
            
            $qry = $qry->get()
            ->keyBy(function ($item) {
                return $item->unit_id . '-' . $item->cost_center_id . '-' . $item->coa_id;
            });

        $coa_ids = collect($qry)->pluck('coa_id');
        $cost_center_ids = collect($qry)->pluck('cost_center_id');
        $unit_ids2 = collect($qry)->pluck('unit_id');

        $entries = DB::table('pms.entries as e')
            ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
            ->join('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->where('e.date', 'like', '%' . ($budget_month ?? date('Y-m')) . '%')
            ->whereIn('e.unit_id', $unit_ids2)
            ->whereIn('ei.chart_of_account_id', $coa_ids)
            ->whereIn('ei.cost_centre_id', $cost_center_ids)
            ->where('ei.debit_credit', 'C')
            ->select(
                DB::raw("sum(ei.amount) as actual_amount")
            );
            if(!empty($unit_ids) && in_array(-1, [$unit_ids])){
                $entries = $entries->groupBy(['ei.chart_of_account_id', 'cc.name']);
            } else {
                $entries = $entries->groupBy(['e.unit_id', 'ei.cost_centre_id', 'ei.chart_of_account_id']);
            }
            $entries = $entries->get();

        $arr = [];
        foreach ($qry as $k => $ftc) {
            $arr[] = (object) [
                'title' => 'Budget Report',
                'units' => $unit_ids,
                'month' => date('M Y', strtotime($budget_month)),
                'unit' => $ftc->unit,
                'department' => $ftc->department,
                'code' => $ftc->code,
                'name' => $ftc->name,
                'approved_amount' => $ftc->approved_amount,
                // 'actual_amount' => isset($entries[$k]) ? $entries[$k]->actual_amount : 0,
                // 'balance_amount' => isset($entries[$k]) ? $ftc->approved_amount - $entries[$k]->actual_amount : $ftc->approved_amount,
            ];
        }
        
        return downloadMPDF('accounting.backend.pages.reports.cash-budget.pdf-report', compact('arr'), 'Budget Report', 'Budget Report');
        // return downloadMPDF('accounting.backend.pages.entries.entry-pdf-print', $data, $data['title'], $data['title']);
    }

    public function deptBudgetDataStore(Request $req){
        $data = [
            'status' => 'error',
            'message' => ''
        ];
        DB::beginTransaction();        
        $hod_approve = auth()->user()->can(["Budget HOD Approve"]);
        $finance_approve = auth()->user()->can(['Budget Approve']);
        $is_admin = auth()->user()->hasRole('Super Admin');
        $status = $finance_approve && !$is_admin ? 1 : ($hod_approve ? 4 : 0);

        $budgetData = $req->all();
        $budgetData = $finance_approve && !$is_admin ? $budgetData : collect($req->all())->flatten(1);
        $cbtId = collect($budgetData)->pluck('cbt_id')->first();
        $cbtcIds = collect($budgetData)->pluck('cbtc_id')->unique()->values()->toArray();
        $cbtcIds = array_map('intval', $cbtcIds);
        
        try {
            // update employee budget
            foreach ($budgetData as $key => $ftc) {
                if(isset($ftc['cbe_id'])){
                    $app_data = [];
                    if($finance_approve && !$is_admin){
                        // dd($status, $ftc);
                        $approved_amount = 0;
                        if(isset($ftc['approved_amount'])){
                            $approved_amount = $ftc['approved_amount'];
                        }
                        $app_data['hod_approved_amount'] = $ftc['hod_approved_amount'] ?? $approved_amount;
                        $app_data['approved_amount'] = $approved_amount ?? $ftc['hod_approved_amount'];
                        $app_data['budget_approved_by'] = auth()->id();
                        $app_data['budget_approved_at'] = date('Y-d-d H:i:s');
                        $app_data['status'] = $status;
                    } else if($hod_approve){
                        $app_data['hod_approved_at'] = date('Y-d-d H:i:s');
                        $app_data['hod_approved_by'] = auth()->id();
                        $app_data['hod_approved_amount'] = $ftc['hod_approved_amount'] ?? 0;
                        $app_data['status'] = $status;
                    }
                    // dd($ftc['cbe_id']);
                    $dt = DB::table('pms.cash_budget_employee')
                        ->where('id', (int) $ftc['cbe_id'])
                        ->update($app_data);
                    
                    // if (!$dt) {
                    //     DB::rollBack();
                    //     $data['message'] = "Something wrong, please reload this page and try again.";
                    //     return response()->json($data);
                    // }
                }
            }
            
            $child = DB::table('pms.cash_budget_transfer_child')
                ->whereIn('id', $cbtcIds)
                // ->when($hod_approve, function($q){
                //     $q->where('status', 3);
                // })
                // ->when($finance_approve && !$is_admin, function($q){
                //     $q->where('status', 4);
                // })
                ->update(['status' => $status]);
            // dd($cbtcIds, $status, $child);
            // if (!$child) {
            //     DB::rollBack();
            //     $data['message'] = "Something wrong, please reload this page and try again..";
            //     return response()->json($data);
            // }
            
            $master = DB::table('pms.cash_budget_transfer')
                ->where('id', (int) $cbtId)
                ->update(['status' => $status]);
            
            // if (!$master) {
            //     DB::rollBack();
            //     $data['message'] = "Something wrong, please reload this page and try again...";
            //     return response()->json($data);
            // }

            // $cbtcData = collect();

            // if (!empty($cbtcIds)) {
            //     $cbtcData = DB::table('pms.cash_budget_employee')
            //         ->whereIn('cash_budget_transfer_child_id', $cbtcIds)
            //         ->groupBy('cash_budget_transfer_child_id');
            //     if (auth()->user()->can(['Budget HOD Approve'])) {
            //         $cbtcData = $cbtcData->pluck(DB::raw('SUM(hod_approved_amount)'), 'cash_budget_transfer_child_id');
            //     } else {
            //         $cbtcData = $cbtcData->pluck(DB::raw('SUM(approved_amount)'), 'cash_budget_transfer_child_id');
            //     }
            // }

            // Update transfer child
            // foreach ($cbtcIds as $key => $id) {
            //     $cbtcAmount = $cbtcData[$id] ?? 0;
            //     if ($cbtcAmount > 0) {
            //         $cbtc = DB::table('pms.cash_budget_transfer_child')
            //             ->where('id', $id)
            //             ->update([
            //                 'budget_amount' => $cbtcAmount ?? 0,
            //             ]);
            //     }
            // }

            // Get all related child IDs based on the transfer ID
            // $cbtcCbtIds = DB::table('pms.cash_budget_transfer_child')
            //     ->where('cash_budget_transfer_id', $cbtId)
            //     ->pluck('id')
            //     ->unique();

            // Get all unique `budget_input_by` users related to the children
            // $budgetUsers = DB::table('pms.cash_budget_employee')
            //     ->select('budget_input_by')
            //     ->whereIn('cash_budget_transfer_child_id', $cbtcCbtIds)
            //     ->distinct()
            //     ->pluck('budget_input_by');

            // Get the approval statuses for all users at once
            // $approvalStatuses = DB::table('pms.cash_budget_employee')
            //     ->whereIn('budget_input_by', $budgetUsers)
            //     ->where('budget_approved_by', '>', 0)
            //     ->pluck('budget_input_by');

            // Check if all users have at least one approval
            // $allApproved = $budgetUsers->every(function ($userId) use ($approvalStatuses) {
            //     return $approvalStatuses->contains($userId);
            // });

            // Determine the final status
            // $finalStatus = $allApproved ? 4 : 3;
            // $update_data = [];
            // $update_data['budget_amount'] = collect($cbtcData)->sum() ?? 0;
            // $update_data['status'] = $finalStatus;

            // Update the transfer record
            // $master = DB::table('pms.cash_budget_transfer')
            //     ->where('id', $cbtId)
            //     ->update($update_data);

            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'Successfully saved';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }

        return response()->json($data);
    }

    public function deptBudgetData(Request $e)
    {
        $associate_id = auth()->user()->employee->associate_id;
        $dept_head = DB::table('hr_as_basic_info as bi')
            ->join('users as u', 'u.associate_id', 'bi.associate_id')
            ->whereIn('bi.reporting_to', [$associate_id])
            ->select('u.id')
            ->pluck('u.id');//->implode(', ');
        // dd($dept_head);
        $data['employees'] = DB::table('users')->whereIn('id', $dept_head)->select('name', 'id', 'associate_id')->get()->keyBy('id');
        $is_super_admin = auth()->user()->hasRole('Super Admin');
        $data['rslt'] = [];
        $data['cbt_status'] = 0;
        if (count($dept_head) > 0 || $is_super_admin) {
            $qryData = DB::table('pms.cash_budget_transfer as cbt')
                ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.cash_budget_transfer_id', '=', 'cbt.id')
                ->join('pms.cash_budget_employee as cbe', 'cbe.cash_budget_transfer_child_id', '=', 'cbtc.id')
                ->join('pms.chart_of_accounts as coa', 'coa.id', '=', 'cbtc.coa_id')
                ->join('users as u', 'u.id', '=', 'cbe.budget_input_by')
                ->select(
                    'u.name as employee_name',
                    'u.associate_id',
                    'cbt.id as cbt_id',
                    'cbt.status as cbt_status',
                    'cbtc.id as cbtc_id',
                    'cbe.id as cbe_id',
                    'cbe.budget_input_by',
                    'cbe.budget_amount',
                    'coa.name as coa_name',
                    'coa.code as coa_code',
                    'cbe.status as cbe_status',
                    DB::raw("CASE WHEN cbt.status = 0 AND cbe.status = 1 THEN cbe.budget_amount ELSE cbe.approved_amount END as approved_amount"),
                    DB::raw("CASE WHEN cbe.hod_approved_amount > 0 THEN cbe.hod_approved_amount ELSE cbe.budget_amount END as hod_approved_amount")
                )
                ->where('cbe.budget_amount', '>', 0)
                ->where('cbt.month', $e->month)
                ->where('cbt.unit_id', $e->unit_id);
            // if (!$is_super_admin) {
                if($e->budget_input_by && filter_var($e->budget_input_by, FILTER_VALIDATE_INT) !== false){
                    $qryData = $qryData->where('cbe.budget_input_by', $e->budget_input_by);
                } else {
                    $qryData = $qryData->whereIn('cbe.budget_input_by', $dept_head);
                }
            // }
            $qry = $qryData->orderBy('u.name')->get();
            // dd($qry);

            $userIds = collect($qry)->pluck('budget_input_by')->unique();
            if (count($userIds) > 0 && $is_super_admin) {
                $data['employees'] = DB::table('users')->whereIn('id', $userIds)->select('name', 'id', 'associate_id')->get()->keyBy('id');
            }
            $data['cbt_status'] = count($qry) > 0 ? (int) $qry[0]->cbt_status : 0;
            $data['rslt'] = $qry->groupBy('budget_input_by');
            $data['summary']['total_budget_amount'] = collect($qry)->sum('budget_amount') ?? 0;
            $data['summary']['total_approve_amount'] = collect($qry)->sum('approved_amount') ?? 0;
            $data['summary']['total_hod_approved_amount'] = collect($qry)->sum('hod_approved_amount') ?? 0;
            $data['summary']['emp_wise_amount'] = collect($qry)->groupBy('budget_input_by')
                ->map(function ($q) {
                    return [
                        'budget' => collect($q)->sum('budget_amount') ?? 0,
                        'approve' => collect($q)->sum('approved_amount') ?? 0,
                    ];
                });
        }

        // dd($data);
        return $data;
    }

    public function dataInput(Request $req)
    {
        // dd($req->all());
        $auth_check = auth()->user()->canany(['Budget Approve']);
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $rows = $req->input_data;
            $month = $req->month;
            $unit_id = $req->unit_id;
            $user_id = $req->user_id;
            $master_record = DB::table('pms.cash_budget_transfer as cbt')
            ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.cash_budget_transfer_id', 'cbt.id')
            ->join('pms.cash_budget_employee as cbe', 'cbe.cash_budget_transfer_child_id', 'cbtc.id')
            ->select(
                'cbt.id'
            )
            ->where('month', $month)
            ->where('unit_id', $unit_id)
            ->where('cbe.budget_input_by', $user_id)
            ->get();
            $master_id = count($master_record) > 0 ? $master_record[0]->id : $req->master_id;
            $master = CashBudgetTransfer::find($master_id);
            if (!$master) {
                return response()->json(['message' => 'Master record not found'], 404);
            }
            // dd($master_record[0]->id);
            if ($req->view_mode == 0) {
                if ($req->action == 'approve') {
                    $cbtc_ids = CashBudgetTransferChild::where('cash_budget_transfer_id', $master_record[0]->id)->pluck('id');
                    CashBudgetEmployee::whereIn('cash_budget_transfer_child_id', $cbtc_ids)
                    ->where('budget_input_by', $user_id)
                    ->update([
                        'status' => 1,
                        'budget_approved_by' => auth()->id(),
                        'budget_approved_at' => now()
                    ]);
                }
                //update cash budget employee data
                // dd($rows);
                foreach ($rows as $ftc) {
                    $cbtc_id = isset($ftc['id']) ? $ftc['id'] : (isset($ftc['cbtc_id']) ? $ftc['cbtc_id'] : '');
                    $budget_amount = 0;
                    if ($req->action == 'input') {
                        $qry = new CashBudgetEmployee;
                        $qry->cash_budget_transfer_child_id = $cbtc_id;
                        $qry->budget_amount = $ftc['budget_amount'];
                        $qry->budget_input_by = auth()->id();
                        if ($req->view_mode == 1) {
                            $qry->status = 1;
                        }
                        if (!$qry->save()) {
                            DB::rollBack();
                            $data['message'] = 'Unable to save data';
                            return $data;
                        }
                        $budget_amount = DB::table('pms.cash_budget_employee')
                            ->where('cash_budget_transfer_child_id', $cbtc_id)
                            ->sum('budget_amount');
                    }

                    $child = CashBudgetTransferChild::find($cbtc_id);
                    if ($req->action == 'approve') {
                        $child->approved_amount = $ftc['approved_amount'];
                        $child->budget_approved_by = auth()->id();
                        $child->budget_approved_at = now();
                        $child->status = 1;
                    } else if ($req->action == 'input') {
                        $child->budget_amount = $budget_amount;
                    }

                    if (!$child->save()) {
                        DB::rollBack();
                        $data['message'] = 'Unable to save data';
                        return $data;
                    }
                }
            } elseif ($req->view_mode == 1) {
                $cemp_data = collect($req->employee_data)
                    ->filter(function ($item) {
                        return ($item['budget_amount'] > 0) || ($item['cbe_id'] > 0);
                    });
                // dd($cemp_data);
                foreach ($cemp_data as $ftc) {
                    $budget_amount = 0;
                    if($ftc['cbe_id'] > 0){
                        $qry = CashBudgetEmployee::find($ftc['cbe_id']);                        
                    } else if($ftc['cbe_id'] == "" && $ftc['budget_amount'] > 0){
                        $qry = new CashBudgetEmployee;
                        $qry->cash_budget_transfer_child_id = $ftc['cbtc_id'];
                        $qry->budget_input_by = auth()->id();                        
                    }

                    $qry->budget_amount = $ftc['budget_amount'];
                    $qry->status = 3;
                    $qry->save();
                        
                    if (!$qry) {
                        DB::rollBack();
                        $data['message'] = 'Unable to save data..';
                        return $data;
                    }
                    $budget_amount = DB::table('pms.cash_budget_employee')
                        ->where('cash_budget_transfer_child_id', $ftc['cbtc_id'])
                        ->sum('budget_amount');
                    // }

                    $master->status = 3;

                    $child = CashBudgetTransferChild::find($ftc['cbtc_id']);
                    if ($req->action == 'approve') {
                        $child->approved_amount = $ftc['approved_amount'];
                        $child->budget_approved_by = auth()->user()->id;
                        $child->budget_approved_at = now();
                        $child->status = 1;
                    } else if ($req->action == 'input') {
                        $child->budget_amount = $budget_amount;
                        $child->status = 3;
                    }

                    if (!$child->save()) {
                        DB::rollBack();
                        $data['message'] = 'Unable to save data';
                        return $data;
                    }
                }
            }

            // Update master after input
            if ($req->action === 'input') {
                $totalBudget = CashBudgetTransferChild::where('cash_budget_transfer_id', $master_id)
                    ->sum('budget_amount');

                $master->budget_amount = $totalBudget;
                $master->budget_input_by = auth()->id();
            }
            // Approve action: update master record
            if ($req->action == 'approve') {
                $master->approved_amount = collect($rows)->sum('approved_amount');
                $master->budget_approved_by = auth()->id();
                $master->budget_approved_at = now();
                $master->status = 1;
            }
            $master->save();
            // dd($master);
            DB::commit();
            $data['status'] = 'success';
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function dataTransfer(Request $req)
    {
        $cost_center = CostCentre::where('name', $req->cost_center)
            ->whereIn('hr_unit_id', $req->unit_id)
            ->select('id', 'name', 'hr_unit_id')
            ->groupBy('hr_unit_id', 'id', 'name')
            ->get()
            ->keyBy('hr_unit_id');

        $master_id = $req->master_id;
        $start = $req->budget_month;
        $end = $master_id ? $start : $req->budget_month_to;
        $startDate = new DateTime($start . '-01');
        $endDate = new DateTime($end . '-01');
        $diff = $startDate->diff($endDate);
        $total_months = $diff->y * 12 + $diff->m + 1;
        $endDate->modify('+1 month');
        $interval = new \DateInterval('P1M'); // Period of 1 month
        $period = new \DatePeriod($startDate, $interval, $endDate);

        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            if ($master_id) {
                $req['unit_id'] = [$req->single_unit_id];
                $exist = CashBudgetTransfer::find($master_id);
                if (in_array($exist->status, [1, 2])) {
                    $data['message'] = 'This budget already ' . ($exist->status == 1 ? 'approved' : 'rejected') . ' you cannot modify it.';
                    return $data;
                }
                if ($exist) {
                    $period = new \DatePeriod(
                        $startDate,
                        new \DateInterval('P1D'),
                        (clone $startDate)->modify('+1 day')
                    );
                }
            }

            $budget_month = date('Y-m', strtotime($req->budget_month));
            // $duplicate_check = CashBudgetTransfer::where('unit_id', $req->unit_id)
            //     ->where('cost_center_id', $req->cost_center_id)
            //     ->where('month', $budget_month)
            //     ->when($master_id, function($q) use ($master_id){
            //         $q->where('id', '<>', $master_id);
            //     })
            //     ->exists();
            // if($duplicate_check){
            //     $data['message'] = 'Budget already generated for selected Unit, Cost Center & Month';
            //     return $data;
            // }

            foreach ($period as $date) {
                // $date->format('Y-m');
                for ($ui = 0; $ui < count($req->unit_id); $ui++) {
                    // dd($req->unit_id[$ui], $cost_center[$req->unit_id[$ui]]['id']);
                    $master                 = $master_id ? CashBudgetTransfer::find($master_id) : new CashBudgetTransfer;
                    $master->unit_id        = $req->unit_id[$ui];
                    $master->cost_center_id = $master_id ? $req->cost_center_id : $cost_center[$req->unit_id[$ui]]['id'];
                    $master->account_group_id = $req->account_group_id;
                    $master->month          = $date->format('Y-m');
                    $master->month_range    = $req->budget_month . ' - ' . $end;
                    $master->created_by     = auth()->user()->id;
                    if ($master->save()) {
                        $rows = $req->selected_rows;
                        $old_ids = '';
                        if ($master_id) {
                            $old_ids = CashBudgetTransferChild::where('cash_budget_transfer_id', $master_id)->pluck('id');
                        }
                        for ($i = 0; $i < count($rows); $i++) {
                            $child                          = new CashBudgetTransferChild;
                            $child->coa_id                  = $rows[$i];
                            $child->account_group_id        = $req->account_group_id;
                            $child->created_by              = auth()->user()->id;
                            $child->cash_budget_transfer_id = $master->id;
                            if ($child->save()) {
                                DB::commit();
                                $data['status'] = 'success';
                            } else {
                                DB::rollBack();
                                $data['message'] = 'Unable to save data';
                                return $data;
                            }
                        }

                        if ($old_ids) {
                            CashBudgetTransferChild::whereIn('id', $old_ids)->delete();
                        }

                        DB::commit();
                        $data['status'] = 'success';
                    } else {
                        DB::rollBack();
                        $data['message'] = 'Unable to save data';
                        return $data;
                    }
                }
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return $data;
    }

    public function budgetTransfer()
    {
        if (auth()->user()->canany(["Budget Transfer", "Budget"])) {
            $cost_center = CostCentre::groupBy('name')->orderBy('name', 'asc')->pluck('name');
            $data = [
                'title' => 'Budget Transfer',
                'units' => Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name')->get(),
                'cost_centers' => CostCentre::get(),
                'cost_center_groups' => $cost_center,
                'account_groups' => AccountGroup::get(),
            ];
            return view('accounting.backend.pages.reports.cash-budget.transfer', compact('data'));
        } else {
            return $this->backWithError('Unauthorized');
        }
    }

    public function budgetTransferData(Request $req)
    {
        $budgetData = CashBudgetTransfer::with(['childs.coa', 'unit', 'cost_center', 'created_by'])
            ->when($req->unit_id, function ($q) use ($req) {
                $q->where('unit_id', $req->unit_id);
            })
            ->when($req->cost_center_id, function ($q) use ($req) {
                $q->where('cost_center_id', $req->cost_center_id);
            })
            ->when($req->budget_month, function ($q) use ($req) {
                $q->where('month', $req->budget_month);
            })
            ->orderBy('month', 'desc')
            ->get();

        $data = [
            'budget_data' => $budgetData
        ];
        return $data;
    }

    public function getIndividualBudgetInputData(Request $req){
        $qry = DB::table('pms.cash_budget_transfer as cbt')
            ->leftJoin('pms.cash_budget_transfer_child as cbtc', 'cbtc.cash_budget_transfer_id', '=', 'cbt.id')
            ->leftJoin('pms.cash_budget_employee as cbe', function ($join) use ($req) {
                $join->on('cbe.cash_budget_transfer_child_id', 'cbtc.id')
                    ->where('cbe.budget_input_by', $req->user_id);
            })
            ->leftJoin('pms.chart_of_accounts as coa', 'coa.id', 'cbtc.coa_id')
            ->select(
                'cbt.id as cbt_id',
                'cbtc.id as cbtc_id',
                'cbe.id as cbe_id',
                'cbe.budget_input_by',
                'cbe.budget_amount',
                'cbe.hod_approved_amount',
                DB::raw('CASE 
                    WHEN COALESCE(cbe.approved_amount, 0) > 0 
                    THEN cbe.approved_amount 
                    ELSE cbe.hod_approved_amount 
                END as approved_amount'),
                'coa.name as coa_name',
                'coa.code as coa_code',
                'cbe.status'
            )
            ->where('cbt.month', $req->month)
            ->where('cbt.unit_id', $req->unit_id)
            ->where('cbt.cost_center_id', $req->cost_center_id)
            ->get();
        return $qry;
    }

    public function budgetInputData(Request $req)
    {
        // dd($req->all());
        $userId = auth()->id();
        $user_auth = auth()->user();
        $info = auth()->user()->employee;
        $user_unit_id = $info->as_unit_id;
        $user_dept_id = $info->as_department_id;
        $unit_permissions = auth()->user()->unit_permissions();
        $req['budget_month'] = $req->budget_month ? $req->budget_month : date('Y-m');
        // dd($unit_permissions);
        // dd($user_unit_id, $user_dept_id);
        // $is_super_admin = auth()->user()->hasRole('Super Admin');
        $auth_check = auth()->user()->canany(['Budget', 'Budget Approve', 'Budget Input', 'Budget Transfer']);
        $cost_center = CostCentre::whereIn('hr_unit_id', $unit_permissions)->where('hr_department_id', $user_dept_id)->first();
        $budgetData = [];
        $cc_qry = CostCentre::where('hr_department_id', $user_dept_id)->first();        
        $cc_qry3 = CostCentre::whereIn('hr_unit_id', $unit_permissions)->where('name', $cc_qry->name)->pluck('id');
        
        $units = Unit::get()->keyBy('hr_unit_id');
        $cost_centers = CostCentre::get()->keyBy('id');
        if ($cost_center || $auth_check) {
            // dd($unit_permissions, $cc_qry3, $cc_qry->name);
            if (!auth()->user()->can(['Budget Approve']) && auth()->user()->canany(['Budget', 'Budget Input', 'Budget HOD Approve'])) {
                $ass_ids = auth()->user()->employee->associate_id;
                $rep_to = DB::table('hr_as_basic_info')->where('reporting_to', $ass_ids)->pluck('associate_id');
                $uids = DB::table('users')->whereIn('associate_id', $rep_to)->pluck('id')->toArray();
                array_push($uids, (string) auth()->user()->id);
                // dd($cc_qry3->implode(','));
                $budgetData = CashBudgetTransfer::with([
                    'childs.coa',
                    'childs.childs',
                    'created_by',
                    'budget_input_by',
                    'budget_approved_by'
                ])
                ->where(function ($q) use ($cc_qry3) {
                    $q->whereIn('cost_center_id', $cc_qry3);
                    if (auth()->user()->can(['Budget HOD Approve'])) {
                        $q->orWhereIn('status', [1, 4]);
                    }
                })
                ->whereIn('unit_id', $unit_permissions)
                ->when(auth()->user()->can(['Budget HOD Approve']), function($q) use ($uids){
                    $q->where('budget_amount', '>', 0)
                    ->whereHas('childs.childs', function ($q2) use ($uids) {
                        $q2->whereIn('budget_input_by', $uids);
                    });
                })
                ->when($req->unit_id, function ($q) use ($req) {
                    $q->where('unit_id', $req->unit_id);
                })
                ->when($req->cost_center_id, function ($q) use ($req) {
                    $q->where('cost_center_id', $req->cost_center_id);
                })
                ->when($req->budget_month, function ($q) use ($req) {
                    $q->where('month', $req->budget_month);
                })
                ->orderBy('status', 'asc')
                ->orderBy('month', 'desc')
                ->get();
                
                if(auth()->user()->can('Budget Input')){
                    $data = collect($budgetData)->values();
                    $budgetData = $data->map(function ($item) use ($units, $cost_centers){
                        $item->unit = $units[$item->unit_id]['hr_unit_short_name'];
                        $item->cost_center = $cost_centers[$item->cost_center_id]['name'];
                        $hasAnyMatch = false;
                        $status = $budget_amount = $hod_approved_amount = $approved_amount = 0;
                        $item->childs = collect($item['childs'])->map(function ($child) use (&$hasAnyMatch, &$status, &$budget_amount, &$hod_approved_amount, &$approved_amount) {
                            
                            if (empty($child['childs'])) {
                                return $child;
                            }

                            // check if any match exists
                            $hasMatch = collect($child['childs'])
                                ->contains(fn ($sub) => $sub['budget_input_by'] == auth()->id());
                            if ($hasMatch) {                                
                                $clc_childs = collect($child['childs'])->where('budget_input_by', auth()->id())
                                ->values();
                                // dd((int) $clc_childs[0]['status']);
                                $hasAnyMatch = true;
                                $status = count($child['childs']) > 0 ? (int) $clc_childs[0]['status'] : 0;
                                $budget_amount += $clc_childs->sum('budget_amount');
                                $hod_approved_amount += $clc_childs->sum('hod_approved_amount');
                                $approved_amount += $clc_childs->sum('approved_amount');
                            }

                            // keep if match, otherewise do empty
                            $child['childs'] = $hasMatch ? $child['childs'] : [];
                            return $child;
                        })->values();

                        $item->has_budget_input = $hasAnyMatch;
                        $item->status = $status; // == 1 ? 3 : $status;
                        $item->budget_amount = $budget_amount;
                        $item->hod_approved_amount = $hod_approved_amount;
                        $item->approved_amount = $approved_amount;
                        return $item;
                    });
                } else {
                    $budgetData = collect($budgetData)
                    ->whereIn('cost_center_id', $cc_qry3)
                    ->map(function ($item) use($units, $cost_centers) {
                        $item->unit = $units[$item->unit_id]['hr_unit_short_name'];
                        $item->cost_center = $cost_centers[$item->cost_center_id]['name'];
                        return $item;
                    });
                }
            } else {
                $budgetData = DB::table('pms.cash_budget_employee as cbe')
                ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.id', 'cbe.cash_budget_transfer_child_id')
                ->join('pms.cash_budget_transfer as cbt', 'cbt.id', 'cbtc.cash_budget_transfer_id')
                ->join('hr_unit as un', 'un.hr_unit_id', 'cbt.unit_id')
                ->join('pms.cost_centres as cc', 'cc.id', 'cbt.cost_center_id')
                ->leftJoin('users as u', 'u.id', 'cbe.budget_input_by')
                ->leftJoin('users as u1', 'u1.id', 'cbe.budget_approved_by')
                ->leftJoin('users as u2', 'u2.id', 'cbe.hod_approved_by')
                ->select(
                    DB::raw('sum(cbe.budget_amount) as budget_amount'),
                    DB::raw('COALESCE(SUM(cbe.approved_amount), 0) as approved_amount'),
                    DB::raw('COALESCE(SUM(cbe.hod_approved_amount), 0) as hod_approved_amount'),
                    'cbt.id',
                    'cbe.status',
                    'cbe.created_at',
                    'cbe.budget_input_by',
                    'u1.name as budgetApprovedBy',
                    'cbt.month',
                    'cc.name as cost_center',
                    'u2.name as hodApprovedBy',
                    'u.name as budgetInputBy',
                    'u.associate_id',
                    'un.hr_unit_short_name as unit',
                    'cbt.unit_id as unit_id'
                )
                ->where('cbe.budget_amount', '>', 0)
                ->when(auth()->user()->can(['Budget Approve']), function($q){
                    $q->where('cbe.budget_amount', '>', 0);
                })
                ->when(!$auth_check, function ($q) use ($user_unit_id) {
                    $q->where('cbt.unit_id', $user_unit_id);
                })
                ->when(!$auth_check, function ($q) use ($cost_center) {
                    $q->where('cbt.cost_center_id', $cost_center->id);
                })
                ->when($req->unit_id, function ($q) use ($req) {
                    $q->where('cbt.unit_id', $req->unit_id);
                })
                ->when($req->cost_center_id, function ($q) use ($req) {
                    $q->where('cbt.cost_center_id', $req->cost_center_id);
                })
                ->when($req->budget_month, function ($q) use ($req) {
                    $q->where('cbt.month', $req->budget_month);
                })
                ->orderBy('cbt.status', 'desc')
                ->orderBy('cbt.month', 'desc')
                ->groupBy(['cbe.budget_input_by', 'cbt.unit_id'])
                ->get();
            }
        }

        $data = [
            'budget_data' => $budgetData
        ];
        
        return $data;
    }

    public function finance_data(Request $req){
        // dd($req->all());
        $userId = auth()->id();
        $user_auth = auth()->user();
        $info = auth()->user()->employee;
        $user_unit_id = $info->as_unit_id;
        $user_dept_id = $info->as_department_id;
        $unit_permissions = auth()->user()->unit_permissions();
        $req['budget_month'] = $req->budget_month ? $req->budget_month : date('Y-m');
        $auth_check = auth()->user()->canany(['Budget', 'Budget Approve', 'Budget Input', 'Budget Transfer']);
        $cost_center = CostCentre::whereIn('hr_unit_id', $unit_permissions)->where('hr_department_id', $user_dept_id)->first();
        $cc_qry = CostCentre::where('hr_department_id', $user_dept_id)->first();        
        $cc_qry3 = CostCentre::whereIn('hr_unit_id', $unit_permissions)->where('name', $cc_qry->name)->pluck('id');
        
        $units = Unit::get()->keyBy('hr_unit_id');
        $cost_centers = CostCentre::get()->keyBy('id');        
        $ass_ids = auth()->user()->employee->associate_id;
        $rep_to = DB::table('hr_as_basic_info')->where('reporting_to', $ass_ids)->pluck('associate_id');
        $uids = DB::table('users')->whereIn('associate_id', $rep_to)->pluck('id')->toArray();
        array_push($uids, (string) auth()->user()->id);

        $budget_data = DB::table('pms.cash_budget_employee as cbe')
        ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.id', 'cbe.cash_budget_transfer_child_id')
        ->join('pms.cash_budget_transfer as cbt', 'cbt.id', 'cbtc.cash_budget_transfer_id')
        ->join('hr_unit as un', 'un.hr_unit_id', 'cbt.unit_id')
        ->join('pms.cost_centres as cc', 'cc.id', 'cbt.cost_center_id')
        ->leftJoin('users as u', 'u.id', 'cbe.budget_input_by')
        ->leftJoin('users as u1', 'u1.id', 'cbe.budget_approved_by')
        ->leftJoin('users as u2', 'u2.id', 'cbe.hod_approved_by')
        ->select(   
            DB::raw('COALESCE(SUM(cbe.budget_amount), 0) as budget_amount'),
            DB::raw('COALESCE(SUM(COALESCE(cbe.hod_approved_amount, 0)), 0) as hod_approved_amount'),
            DB::raw('COALESCE(SUM(COALESCE(cbe.approved_amount, 0)), 0) as approved_amount'),
            'cbt.id',
            'cbe.status',
            'cbe.created_at',
            'cbe.budget_input_by',
            'u1.name as budgetApprovedBy',
            'cbt.month',
            'cbt.cost_center_id',
            'cc.name as cost_center',
            'u2.name as hodApprovedBy',
            'u.name as budgetInputBy',
            'u.associate_id',
            'un.hr_unit_short_name as unit',
            'cbt.unit_id as unit_id'
        )
        ->where('cbe.budget_amount', '>', 0)
        ->when($req->unit_id, function ($q) use ($req) {
            $q->where('cbt.unit_id', $req->unit_id);
        })
        ->when($req->cost_center_id, function ($q) use ($req) {
            $q->where('cbt.cost_center_id', $req->cost_center_id);
        })
        ->when($req->budget_month, function ($q) use ($req) {
            $q->where('cbt.month', $req->budget_month);
        })
        ->orderBy('cbt.status', 'desc')
        ->orderBy('cbt.month', 'desc')
        ->orderBy('u.name', 'asc')
        ->groupBy(['cbe.budget_input_by', 'cbt.unit_id'])
        ->get();
        return $budget_data;
    }

    public function hod_data(Request $req){
        // dd($req->all());
        $userId = auth()->id();
        $user_auth = auth()->user();
        $info = auth()->user()->employee;
        $user_unit_id = $info->as_unit_id;
        $user_dept_id = $info->as_department_id;
        $unit_permissions = auth()->user()->unit_permissions();
        $req['budget_month'] = $req->budget_month ? $req->budget_month : date('Y-m');
        $auth_check = auth()->user()->canany(['Budget', 'Budget Approve', 'Budget Input', 'Budget Transfer']);
        $cost_center = CostCentre::whereIn('hr_unit_id', $unit_permissions)->where('hr_department_id', $user_dept_id)->first();
        $cc_qry = CostCentre::where('hr_department_id', $user_dept_id)->first();        
        $cc_qry3 = CostCentre::whereIn('hr_unit_id', $unit_permissions)->where('name', $cc_qry->name)->pluck('id');
        
        $units = Unit::get()->keyBy('hr_unit_id');
        $cost_centers = CostCentre::get()->keyBy('id');        
        $ass_ids = auth()->user()->employee->associate_id;
        $rep_to = DB::table('hr_as_basic_info')->where('reporting_to', $ass_ids)->pluck('associate_id');
        $uids = DB::table('users')->whereIn('associate_id', $rep_to)->pluck('id')->toArray();
        array_push($uids, (string) auth()->user()->id);

        $budget_data = DB::table('pms.cash_budget_employee as cbe')
        ->join('pms.cash_budget_transfer_child as cbtc', 'cbtc.id', 'cbe.cash_budget_transfer_child_id')
        ->join('pms.cash_budget_transfer as cbt', 'cbt.id', 'cbtc.cash_budget_transfer_id')
        ->join('hr_unit as un', 'un.hr_unit_id', 'cbt.unit_id')
        ->join('pms.cost_centres as cc', 'cc.id', 'cbt.cost_center_id')
        ->leftJoin('users as u', 'u.id', 'cbe.budget_input_by')
        ->leftJoin('users as u1', 'u1.id', 'cbe.budget_approved_by')
        ->leftJoin('users as u2', 'u2.id', 'cbe.hod_approved_by')
        ->select(   
            DB::raw('COALESCE(SUM(cbe.budget_amount), 0) as budget_amount'),
            DB::raw('COALESCE(SUM(COALESCE(cbe.hod_approved_amount, 0)), 0) as hod_approved_amount'),
            DB::raw('COALESCE(SUM(COALESCE(cbe.approved_amount, 0)), 0) as approved_amount'),
            'cbt.id',
            'cbe.status',
            'cbe.created_at',
            'cbe.budget_input_by',
            'u1.name as budgetApprovedBy',
            'cbt.month',
            'cbt.cost_center_id',
            'cc.name as cost_center',
            'u2.name as hodApprovedBy',
            'u.name as budgetInputBy',
            'u.associate_id',
            'un.hr_unit_short_name as unit',
            'cbt.unit_id as unit_id'
        )
        // ->where('cbe.budget_amount', '>', 0)
        ->whereIn('cbe.budget_input_by', $uids)
        ->when($req->unit_id, function ($q) use ($req) {
            $q->where('cbt.unit_id', $req->unit_id);
        })
        ->when($req->cost_center_id, function ($q) use ($req) {
            $q->where('cbt.cost_center_id', $req->cost_center_id);
        })
        ->when($req->budget_month, function ($q) use ($req) {
            $q->where('cbt.month', $req->budget_month);
        })
        ->orderBy('cbt.status', 'desc')
        ->orderBy('cbt.month', 'desc')
        ->orderBy('u.name', 'asc')
        ->groupBy(['cbe.budget_input_by', 'cbt.unit_id'])
        ->get();
        return $budget_data;
    }

    public function budgetApprove(){
        $associate_id = auth()->user()->employee->associate_id;
        $hod_approve = auth()->user()->can(["Budget HOD Approve"]);
        $finance_approve = auth()->user()->can(['Budget Approve']);
        $is_admin = auth()->user()->hasRole('Super Admin');
        $dept_head = DB::table('hr_as_basic_info as bi')
            ->join('users as u', 'u.associate_id', 'bi.associate_id')
            ->whereIn('bi.reporting_to', [$associate_id])
            ->select('u.id')
            ->pluck('u.id');
        $dept_dt = DB::table('hr_as_basic_info as bi')
            ->join('users as u', 'u.associate_id', '=', 'bi.associate_id')
            ->whereIn('bi.reporting_to', [$associate_id])
            ->select('u.id as user_id', 'bi.as_department_id')
            ->get();

        $dept_head = $dept_dt->pluck('user_id');
        $dept_unit = $dept_dt->pluck('as_department_id')->unique();
        $data = [
            'units' => Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name')->get(),
            'cost_centers' => CostCentre::get(),
            'account_groups' => AccountGroup::get(),
            'user_id' => auth()->user()->id,
            'dept_head' => count($dept_head) > 0 ? 1 : 0,
            'superadmin' => $is_admin,
            'dept_unit' => $dept_unit ?? [],
            'finance_approve' => $finance_approve
        ];

        if($is_admin){
            return view('accounting.backend.pages.reports.cash-budget.hod-approve', compact('data'));
        }
        
        if($finance_approve) {
            return view('accounting.backend.pages.reports.cash-budget.finance-approve', compact('data'));
        } else if($hod_approve){
            return view('accounting.backend.pages.reports.cash-budget.hod-approve', compact('data'));
        }
    }

    public function budgetInput()
    {
        $associate_id = auth()->user()->employee->associate_id;
        $dept_head = DB::table('hr_as_basic_info as bi')
            ->join('users as u', 'u.associate_id', 'bi.associate_id')
            ->whereIn('bi.reporting_to', [$associate_id])
            ->select('u.id')
            ->pluck('u.id');
        $auth_check = auth()->user()->canany(['Budget', 'Budget Approve', 'Budget Input', 'Budget Transfer']);
        $is_super_admin = auth()->user()->hasRole('Super Admin');
        $is_approve = auth()->user()->canany(['Budget Approve']);
        if (count($dept_head) > 0 || $auth_check) {
            $action = request()->segment(3);
            if (auth()->user()->canany(["Budget Input", "Budget", "Budget HOD Approve"])) {
                $data = DB::table('hr_as_basic_info as bi')
                    ->join('users as u', 'u.associate_id', '=', 'bi.associate_id')
                    ->whereIn('bi.reporting_to', [$associate_id])
                    ->select('u.id as user_id', 'bi.as_department_id')
                    ->get();

                $dept_head = $data->pluck('user_id');
                $dept_unit = $data->pluck('as_department_id')->unique();

                $data = [
                    'title' => 'Budget Transfer',
                    'units' => Unit::where('hr_unit_id', '<>', 5)->select('hr_unit_id', 'hr_unit_short_name')->get(),
                    'cost_centers' => CostCentre::get(),
                    'account_groups' => AccountGroup::get(),
                    'user_id' => auth()->user()->id,
                    'dept_head' => count($dept_head) > 0 ? 1 : 0,
                    'action' => $action,
                    'auth_check' => $auth_check,
                    'superadmin' => $is_super_admin,
                    'dept_unit' => $dept_unit ?? [],
                    'is_approve' => $is_approve
                ];

                return view('accounting.backend.pages.reports.cash-budget.input', compact('data'));
            } else {
                return $this->backWithError('Unauthorized');
            }
        }
    }

    public function getData(Request $req)
    {
        $unit_id   = $req->unit_id;
        $from_date = $req->from_date ?? '2024-11-01';
        $to_date   = $req->to_date ?? date('Y-m-t');
        // $bank_n_hand_cash   = [156,157,220,221,222];
        $coa_ids = [647, 913, 914, 915, 916, 919, 920, 921, 1011, 1012, 1016, 1115];
        // $acc_grp_ids = [156, 157];
        // if($req->cash_bank_filter && $req->cash_bank_filter == 'Cash'){
        //     $bank_n_hand_cash   = [220,221,222];
        // } else if($req->cash_bank_filter && $req->cash_bank_filter == 'Bank'){
        $bank_n_hand_cash   = [156, 157];
        // }

        $cost_centers = CostCentre::where('hr_unit_id', $unit_id)->pluck('id')->toArray();
        // Fetch all cost centers to know which columns to build
        $costCenters = CostCentre::where('hr_unit_id', $unit_id)
            ->select('id', 'name')
            ->get();

        $entry_ids = DB::table('pms.entry_items as ei')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'ei.chart_of_account_id')
            ->join('pms.entries as e', 'ei.entry_id', 'e.id')
            ->where('ei.debit_credit', 'C')
            ->where('ei.amount', '>', 0)
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->where('ei.unit_id', $unit_id);
            })
            ->whereIn('ei.cost_centre_id', $cost_centers)
            ->when($req->cash_bank_filter, function ($q) use ($req, $coa_ids, $bank_n_hand_cash) {
                if ($req->cash_bank_filter == 'Cash') {
                    $q->whereIn('ei.chart_of_account_id', $coa_ids);
                } else if ($req->cash_bank_filter == 'Bank') {
                    $q->whereIn('coa.account_group_id', $bank_n_hand_cash);
                }
            })
            // ->where('coa.code', 'like', '50%')
            ->pluck('ei.entry_id')
            ->unique();

        $qry = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e', 'ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->select(
                'cc.name as cost_center',
                'cc.id as cost_center_id',
                'coa.id',
                'coa.name as coa_name',
                'coa.code as coa_code',
                DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as credit")
            )
            ->havingRaw('credit > 0')
            ->where('ei.debit_credit', 'D')
            ->whereIn('ei.cost_centre_id', $cost_centers)
            // ->whereIn('coa.account_group_id', $bank_n_hand_cash)
            ->whereIn('ei.entry_id', $entry_ids)
            // ->where('coa.code', 'like', '50%')
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->where('ei.unit_id', $unit_id);
            })
            ->groupBy(['ei.chart_of_account_id', 'ei.cost_centre_id'])
            ->orderBy('coa.name', 'asc')
            ->get();

        $grouped = $qry->groupBy('coa_name');
        $report_data = $grouped->map(function ($items, $coa_name) use ($costCenters) {
            $row = [
                'coa_name' => $coa_name,
                'coa_code' => $items->first()->coa_code ?? '',
                'coa_id' => $items->first()->id ?? '',
                'total' => 0,
            ];

            // Initialize all cost_center columns with 0
            foreach ($costCenters as $cc) {
                $row[$cc->id] = 0;
            }

            // Fill actual values
            foreach ($items as $item) {
                $row[$item->cost_center_id] = floatval($item->credit);
                $row['total'] += floatval($item->credit);
            }

            return $row;
        })->values(); // reset keys
        return $report_data;
    }

    public function getDataDetails(Request $req, $coa_id)
    {
        $unit_id = $req->unit_id;
        $from_date = $req->from_date ?? '2024-11-01';
        $to_date = $req->to_date ?? date('Y-m-t');
        $coa_ids = [647, 913, 914, 915, 916, 919, 920, 921, 1011, 1012, 1016, 1115];
        $bank_n_hand_cash = [156, 157];

        $cost_centers = CostCentre::where('hr_unit_id', $unit_id)->pluck('id')->toArray();
        // Fetch all cost centers to know which columns to build
        $costCenters = CostCentre::where('hr_unit_id', $unit_id)
            ->select('id', 'name')
            ->get();
        $entry_ids = DB::table('pms.entry_items as ei')
            ->join('pms.chart_of_accounts as coa', 'coa.id', 'ei.chart_of_account_id')
            ->join('pms.entries as e', 'ei.entry_id', 'e.id')
            ->where('ei.debit_credit', 'C')
            ->where('ei.amount', '>', 0)
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->where('ei.unit_id', $unit_id);
            })
            ->whereIn('ei.cost_centre_id', $cost_centers)
            ->when($req->cash_bank_filter, function ($q) use ($req, $coa_ids, $bank_n_hand_cash) {
                if ($req->cash_bank_filter == 'Cash') {
                    $q->whereIn('ei.chart_of_account_id', $coa_ids);
                } else if ($req->cash_bank_filter == 'Bank') {
                    $q->whereIn('coa.account_group_id', $bank_n_hand_cash);
                }
            })
            ->pluck('ei.entry_id')
            ->unique();

        $qry = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e', 'ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'cc.id', 'ei.cost_centre_id')
            ->leftJoin('hr_unit as un', 'un.hr_unit_id', 'e.unit_id')
            ->select(
                'e.date',
                'e.code',
                'e.id',
                'cc.name as cost_center',
                'cc.id as cost_center_id',
                'ei.amount',
                'un.hr_unit_short_name as unit',
                'coa.name as coa_name'
            )
            ->havingRaw('amount > 0')
            ->where('ei.debit_credit', 'D')
            ->whereIn('ei.cost_centre_id', $cost_centers)
            ->where('ei.chart_of_account_id', $coa_id)
            ->whereIn('ei.entry_id', $entry_ids)
            ->whereBetween('e.date', [$from_date, $to_date])
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->where('ei.unit_id', $unit_id);
            })
            ->orderBy('cc.name', 'asc')
            ->orderBy('e.date', 'asc')
            ->get()
            ->groupBy('cost_center')
            ->map(function ($group) {
                return [
                    'cost_center' => $group->first()->cost_center,
                    'cost_center_id' => $group->first()->cost_center_id,
                    'total_amount' => $group->sum('amount'),
                    'entries' => $group->map(function ($row) {
                        return [
                            'date' => $row->date,
                            'code' => $row->code,
                            'id' => $row->id,
                            'amount' => $row->amount,
                            'unit' => $row->unit,
                            'coa_name' => $row->coa_name,
                        ];
                    })
                ];
            })
            ->values();
        return $qry;
    }
}
