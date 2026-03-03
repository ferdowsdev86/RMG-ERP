<?php

namespace App\Http\Controllers\Pms\Accounts;
use Carbon\Carbon;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\AccountGroup;
use Illuminate\Http\Request;
use App\Models\PmsModels\Accounts\CashFlowItem;
use App\Models\PmsModels\Accounts\CashFlowItemCoa;
use App\Models\PmsModels\Accounts\CashFlowItemGroup;
use App\Models\PmsModels\Accounts\CashFlowItemProjection;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\EntryItem;
use DB, Auth, App, DataTables;
use \App\Models\PmsModels\Accounts\Loan;

class CashFlowItemController extends Controller{
    public function index(){
        $coa_ids = DB::table('pms.chart_of_accounts')
        ->select(
            'id',
            'account_group_id',
            DB::raw("CONCAT(code, ' - ', name) as name")
        )
        ->orderBy('name', 'asc');
        $group_id_pluck = $coa_ids->pluck('account_group_id')->unique()->values();
        $group_ids = DB::table('pms.account_groups')
        ->select(
            'id',
            DB::raw("CONCAT(code, ' - ', name) as name")
        )
        ->whereIn('id', $group_id_pluck)
        ->orderBy('name', 'asc')
        ->get();
        $data['data'] = [
            'coa_ids' => $coa_ids->get(),
            'group_ids' => $group_ids
        ];
        return view('accounting.backend.pages.cash-flow-items', $data);
    }

    public function cash_flow_working_report(){
        $projections = CashFlowItemProjection::groupBy('month')
        ->get(['month'])
        ->map(function ($item) {
            return [
                'month' => Carbon::createFromFormat('Y-m', $item->month)->format('F Y'),
                'raw_month' => $item->month
            ];
        });
        
        $data['data'] = [
            'from' => date('Y-m-01'),
            'to' => date('Y-m-d'),
            'projections' => $projections
        ];
        
        return view('accounting.backend.pages.cash-flow-working-report', $data);
    }

    public function cash_flow_working_report_data(Request $e){
        $qry = DB::table('pms.cash_flow_working_report_items as cfwri')
        ->select(
            'cfwri.id',
            'cfwri.coa_ids', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'cfwri.sort'
        )
        ->where('cfwri.is_deleted', 0)
        // ->where('id', 13)
        ->orderBy('cfwri.sort', 'asc')
        ->get()
        ->groupBy('section')
        ->map(function ($items, $section) {
            return [
                'section' => $section,
                'sort' => $items[0]->sort,
                'items' => $items
            ];
        });
        // dd($qry);

        //Loan
        $prj = CashFlowItemProjection::groupBy('month')->get();
        $from = $prj->first()->month.'-01';
        $to = $prj->last()->month.'-01';
        // $loan = Loan::whereBetween('draw_date', [$from, $to])->get();
        // dd($loan);
        //account receivable
        //, vessel_sail
        
        $acc_rcv = DB::table('mbmcomm.export_master')
            ->selectRaw("
                DATE_FORMAT(vessel_sail, '%Y-%m') as month,
                SUM(total_invoice_value) as amount
            ")
            // ->whereNull('dad_status')
            ->whereBetween('vessel_sail', [$from, $to])
            ->groupByRaw("DATE_FORMAT(vessel_sail, '%Y-%m')")
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        //
        $rawmp = DB::table('mbmcomm.cm_bank_acceptance_imp')
            ->selectRaw("
                DATE_FORMAT(due_date, '%Y-%m') as month,
                SUM(value) as amount
            ")
            ->whereNull('dad_status')
            ->whereBetween('due_date', [$from, $to])
            ->groupByRaw("DATE_FORMAT(due_date, '%Y-%m')")
            ->orderBy('month')
            ->get()
            ->keyBy('month');
            
        // $upasint_qry = DB::table('mbmcomm.cm_bank_acceptance_imp')
        //     ->selectRaw(
        //         "value, interest_rate, due_date, supplier_due_date, DATE_FORMAT(due_date, '%Y-%m') as month"
        //     )
        //     ->whereNull('dad_status')
        //     ->whereBetween('due_date', [$from, $to])
        //     ->groupByRaw("DATE_FORMAT(due_date, '%Y-%m')")
        //     ->orderBy('month')
        //     ->get()
        //     ->keyBy('month');

        // $upasint = [];
        // foreach($upasint_qry as $k => $rawmp_ftc){
        //     $val = $rawmp_ftc->value;
        //     $rate = $rawmp_ftc->interest_rate;
        //     $ddt = $rawmp_ftc->due_date;
        //     $sddt = $rawmp_ftc->supplier_due_date;
        //     $amount = $val * ($rawmp_ftc->interest_rate/100);
        //     $upasint[$k] = [

        //     ];
        // }

        //get last 6 months data of 317 & 472 (Bank Charge Import & Export)
        $from1 = Carbon::now()->subMonths(5)->startOfMonth();
        $to1   = Carbon::now()->endOfMonth();
        $bank_charges = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', 'e.id')
        ->whereIn('ei.chart_of_account_id', [317, 472])
        ->whereBetween('e.date', [$from1, $to1])
        ->select(
            DB::raw("sum(case when debit_credit = 'D' then amount else -amount end) as amount")
        )
        ->groupBy('ei.chart_of_account_id')
        ->first();
        $bank_charge_avg = $bank_charges->amount / count($prj);
        $bank_charge_arr = [];
        foreach($prj->keyBy('month') as $k => $prj_ftc){
            $bank_charge_arr[$k] = [
                'amount' => (int) $bank_charge_avg
            ];
        }

        //general bank charge
        $bank_charges = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', 'e.id')
        ->whereIn('ei.chart_of_account_id', [717])
        ->whereBetween('e.date', [$from1, $to1])
        ->select(
            DB::raw("sum(case when debit_credit = 'D' then amount else -amount end) as amount")
        )
        ->groupBy('ei.chart_of_account_id')
        ->first();
        $bank_charge_avg = $bank_charges->amount / count($prj);
        $bank_charge_gen = [];
        foreach($prj->keyBy('month') as $k => $prj_ftc){
            $bank_charge_gen[$k] = [
                'amount' => (int) $bank_charge_avg
            ];
        }

        //stl drawdown
        $stl_drawdown = DB::table('pms.loans')
            ->selectRaw("
                DATE_FORMAT(satelment_date, '%Y-%m') as month,
                SUM(principal) as amount
            ")
            ->where('loan_type_id', 1)
            ->whereBetween('satelment_date', [$from, $to])
            ->groupByRaw("DATE_FORMAT(satelment_date, '%Y-%m')")
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        //STL Interest
        $stl_interest = DB::table('pms.loan_interests')
            ->selectRaw("
                DATE_FORMAT(installment_at, '%Y-%m') as month,
                SUM(interest_amount) as amount
            ")
            ->whereBetween('installment_at', [$from, $to])
            ->groupByRaw("DATE_FORMAT(installment_at, '%Y-%m')")
            ->orderBy('month')
            ->get()
            ->keyBy('month');
        
        //discounting and factoring charge
        $disc_fact = CashFlowItemCoa::where('cfwri_id', 19)->pluck('coa_id');
        $disc_fact = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', 'e.id')
        ->whereIn('ei.chart_of_account_id', $disc_fact)
        ->whereBetween('e.date', [$from1, $to1])
        ->select(
            DB::raw("sum(case when debit_credit = 'D' then amount else -amount end) as amount")
        )
        ->groupBy('ei.chart_of_account_id')
        ->first();
        $disc_fact_avg = $disc_fact->amount / count($prj);
        $disc_fact_arr = [];
        foreach($prj->keyBy('month') as $k => $prj_ftc){
            $disc_fact_arr[$k] = [
                'amount' => (int) $disc_fact_avg
            ];
        }

        //credit card & others
        //discounting and factoring charge
        $cc_others = CashFlowItemCoa::where('cfwri_id', 30)->pluck('coa_id');
        $cc_others = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', 'e.id')
        ->whereIn('ei.chart_of_account_id', $cc_others)
        ->whereBetween('e.date', [$from1, $to1])
        ->select(
            DB::raw("sum(case when debit_credit = 'D' then amount else -amount end) as amount")
        )
        ->groupBy('ei.chart_of_account_id')
        ->first();
        $cc_others_avg = $cc_others->amount / count($prj);
        $cc_others_arr = [];
        foreach($prj->keyBy('month') as $k => $prj_ftc){
            $cc_others_arr[$k] = [
                'amount' => (int) $cc_others_avg
            ];
        }

        $arr = [];
        $cash_bank_coa_ids = ChartOfAccount::whereIn('account_group_id', [156,157,221,222])->pluck('id');
        $from = $e->from ? $e->from : date('Y-m-01');
        $to = $e->to ? $e->to : date('Y-m-d');
        foreach($qry as $ftc){
            $item = [];
            $tamount = 0;
            foreach($ftc['items'] as $item_ftc){
                //projections
                $proj = CashFlowItemProjection::where('cfwri_id', $item_ftc->id)->where('amount', '>', 0)->get()->keyBy('month');

                $dr_coa_ids = CashFlowItemCoa::where('cfwri_id', $item_ftc->id)->where('dr_cr', 'Dr')->pluck('coa_id');
                // $combine_dr_coas = array_merge($cash_bank_coa_ids->toArray(), $dr_coa_ids->toArray());
                if(count($dr_coa_ids) > 0){
                    // $dr_entry_ids = EntryItem::whereIn('chart_of_account_id', $combine_dr_coas)->pluck('entry_id');
                    $dr_coa_codes = ChartOfAccount::whereIn("id", $dr_coa_ids)->pluck("code")->implode(", ");
                    $dr_amount = DB::table('pms.entry_items as ei')
                        ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                        ->when($from && $to, fn($q) =>
                            $q->whereBetween('e.date', [$from, $to])
                        )
                        ->where('e.date', '>', '2024-10-31')
                        // ->when(!empty($dr_entry_ids), fn($q) =>
                        //     $q->whereIn('ei.entry_id', $dr_entry_ids)
                        // )
                        ->whereIn('ei.chart_of_account_id', $dr_coa_ids)
                        ->where('ei.debit_credit', 'D')
                        ->whereExists(function ($q) use ($cash_bank_coa_ids) {
                            $q->select(DB::raw(1))
                            ->from('pms.entry_items as ei2')
                            ->whereColumn('ei2.entry_id', 'ei.entry_id')
                            ->whereIn('ei2.chart_of_account_id', $cash_bank_coa_ids)
                            ->where('ei2.debit_credit', 'C');
                        })
                        ->sum('ei.amount');
                    $tamount += $dr_amount;
                    $item[] = [
                        'id' => $item_ftc->id,
                        'section' => $item_ftc->section,
                        'item_head' => $item_ftc->item_head,
                        'coa_code' => $dr_coa_codes,
                        'status' => $item_ftc->status,
                        'sort' => $item_ftc->sort,
                        'amount' => $dr_amount,
                        'inp_proj' => $proj,
                        'ait_cf' => $item_ftc->id == 1 ? ($dr_amount*0.0103)/count($prj) : 0,
                        'rawmp' => $item_ftc->id == 3 ? $rawmp : [],
                        'acc_rcv' => $item_ftc->id == 1 ? $acc_rcv : [],
                        'bank_crg_exp_imp' => $item_ftc->id == 12 ? $bank_charge_arr : [],
                        'bank_charge_gen' => $item_ftc->id == 14 ? $bank_charge_gen : [],
                        'disc_fact_avg' => $item_ftc->id == 19 ? $disc_fact_arr : [],
                        'stl_interest' => $item_ftc->id == 20 ? $stl_interest : [],
                        'stl_drawdown' => in_array($item_ftc->id, [10, 31]) ? $stl_drawdown : [],
                        'cc_others_avg' => $item_ftc->id == 30 ? $cc_others_arr : []
                    ];    
                }

                $cr_coa_ids = CashFlowItemCoa::where('cfwri_id', $item_ftc->id)->where('dr_cr', 'Cr')->pluck('coa_id');
                // $combine_cr_coas = array_merge($cash_bank_coa_ids->toArray(), $cr_coa_ids->toArray());
                // $combine_cr_coas = implode(',', $combine_cr_coas);
                // dd($combine_cr_coas);
                if(count($cr_coa_ids) > 0){
                    // $cr_entry_ids = EntryItem::whereIn('chart_of_account_id', $combine_cr_coas)->pluck('entry_id');
                    $cr_coa_codes = ChartOfAccount::whereIn("id", $cr_coa_ids)->pluck("code")->implode(", ");
                    // dd($combine_cr_coas, $cr_entry_ids);
                    $cr_amount = DB::table('pms.entry_items as ei')
                        ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                        ->when($from && $to, fn($q) =>
                            $q->whereBetween('e.date', [$from, $to])
                        )
                        ->where('e.date', '>', '2024-10-31')
                        // Main row must be Credit COA
                        ->whereIn('ei.chart_of_account_id', $cr_coa_ids)
                        ->where('ei.debit_credit', 'C')
                        // Check same entry has Cash/Bank debit
                        ->whereExists(function ($q) use ($cash_bank_coa_ids) {
                            $q->select(DB::raw(1))
                            ->from('pms.entry_items as ei2')
                            ->whereColumn('ei2.entry_id', 'ei.entry_id')
                            ->whereIn('ei2.chart_of_account_id', $cash_bank_coa_ids)
                            ->where('ei2.debit_credit', 'D');
                        })
                        ->sum('ei.amount');
                    $tamount += $cr_amount;
                    $item[] = [
                        'id' => $item_ftc->id,
                        'section' => $item_ftc->section,
                        'item_head' => $item_ftc->item_head,
                        'coa_code' => $cr_coa_codes,
                        'status' => $item_ftc->status,
                        'sort' => $item_ftc->sort,
                        'amount' => $cr_amount,
                        'inp_proj' => $proj,
                        'acc_rcv' => $item_ftc->id == 1 ? $acc_rcv : [],
                        'rawmp' => $item_ftc->id == 3 ? $rawmp : [],
                        'ait_cf' => $item_ftc->id == 1 ? ($cr_amount*0.0103)/count($prj) : 0,
                        'stl_drawdown' => in_array($item_ftc->id, [10, 31]) ? $stl_drawdown : [],
                        'bank_crg_exp_imp' => $item_ftc->id == 12 ? $bank_charge_arr : [],
                        'bank_charge_gen' => $item_ftc->id == 14 ? $bank_charge_gen : [],
                        'disc_fact_avg' => $item_ftc->id == 19 ? $disc_fact_arr : [],
                        'stl_interest' => $item_ftc->id == 20 ? $stl_interest : [],
                        'cc_others_avg' => $item_ftc->id == 30 ? $cc_others_arr : []
                    ];    
                }

                $empty_coa_ids = CashFlowItemCoa::where('cfwri_id', $item_ftc->id)->whereNull('dr_cr')->pluck('coa_id');
                // $combine_emp_coas = array_merge($cash_bank_coa_ids->toArray(), $empty_coa_ids->toArray());
                if(count($empty_coa_ids) > 0){
                    // $empty_entry_ids = EntryItem::whereIn('chart_of_account_id', $combine_emp_coas)->pluck('entry_id');
                    $empty_coa_codes = ChartOfAccount::whereIn("id", $empty_coa_ids)->pluck("code")->implode(", ");
                    $empty_dr_amount = DB::table('pms.entry_items as ei')
                        ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                        ->when($from && $to, fn($q) =>
                            $q->whereBetween('e.date', [$from, $to])
                        )
                        ->where('e.date', '>', '2024-10-31')
                        // ->when(!empty($empty_entry_ids), fn($q) =>
                        //     $q->whereIn('ei.entry_id', $empty_entry_ids)
                        // )
                        ->whereIn('ei.chart_of_account_id', $empty_coa_ids)
                        ->where('ei.debit_credit', 'D')
                        ->whereExists(function ($q) use ($cash_bank_coa_ids) {
                            $q->select(DB::raw(1))
                            ->from('pms.entry_items as ei2')
                            ->whereColumn('ei2.entry_id', 'ei.entry_id')
                            ->whereIn('ei2.chart_of_account_id', $cash_bank_coa_ids)
                            ->where('ei2.debit_credit', 'C');
                        })
                        ->sum('ei.amount');
                    $empty_cr_amount = DB::table('pms.entry_items as ei')
                        ->join('pms.entries as e', 'e.id', 'ei.entry_id')
                        ->when($from && $to, fn($q) =>
                            $q->whereBetween('e.date', [$from, $to])
                        )
                        ->where('e.date', '>', '2024-10-31')
                        // ->when(!empty($empty_entry_ids), fn($q) =>
                        //     $q->whereIn('ei.entry_id', $empty_entry_ids)
                        // )
                        ->whereIn('ei.chart_of_account_id', $empty_coa_ids)
                        ->where('ei.debit_credit', 'C')
                        ->whereExists(function ($q) use ($cash_bank_coa_ids) {
                            $q->select(DB::raw(1))
                            ->from('pms.entry_items as ei2')
                            ->whereColumn('ei2.entry_id', 'ei.entry_id')
                            ->whereIn('ei2.chart_of_account_id', $cash_bank_coa_ids)
                            ->where('ei2.debit_credit', 'D');
                        })
                        ->sum('ei.amount');
                    $empty_amount = $empty_dr_amount - $empty_cr_amount;
                    $tamount += $empty_amount;
                    $item[] = [
                        'id' => $item_ftc->id,
                        'section' => $item_ftc->section,
                        'item_head' => $item_ftc->item_head,
                        'coa_code' => $empty_coa_codes,
                        'status' => $item_ftc->status,
                        'sort' => $item_ftc->sort,
                        'amount' => $empty_amount,
                        'inp_proj' => $proj,
                        'rawmp' => $item_ftc->id == 3 ? $rawmp : [],
                        'acc_rcv' => $item_ftc->id == 1 ? $acc_rcv : [],
                        'ait_cf' => $item_ftc->id == 1 ? ($empty_amount*0.0103)/count($prj) : 0,
                        'bank_crg_exp_imp' => $item_ftc->id == 12 ? $bank_charge_arr : [],
                        'bank_charge_gen' => $item_ftc->id == 14 ? $bank_charge_gen : [],
                        'disc_fact_avg' => $item_ftc->id == 19 ? $disc_fact_arr : [],
                        'stl_interest' => $item_ftc->id == 20 ? $stl_interest : [],
                        'stl_drawdown' => in_array($item_ftc->id, [10, 31]) ? $stl_drawdown : [],
                        'cc_others_avg' => $item_ftc->id == 30 ? $cc_others_arr : []
                    ];    
                }
            }
            $arr[] = [
                'section' => $ftc['section'],
                'sort' => $ftc['sort'],
                'amount' => $tamount,
                'items' => $item
            ];
        }
        return $arr;
    }

    public function data(){
        $qry = DB::table('pms.cash_flow_working_report_items as cfwri')
        ->select(
            'cfwri.id', 
            'cfwri.item_head', 
            'cfwri.status', 
            'cfwri.section',
            'cfwri.coa_ids',
            'cfwri.group_codes'
        )
        ->where('cfwri.is_deleted', 0)
        ->get()
        ->groupBy('section')
        ->map(function ($items, $section) {
            return [
                'section' => $section,
                'items' => $items
            ];
        });

        $arr = [];
        foreach($qry as $ftc){
            $item = [];
            foreach($ftc['items'] as $item_ftc){
                $coa_ids = CashFlowItemCoa::where("cfwri_id", $item_ftc->id)->whereNull('group_id')->get();
                $coa_codes = ChartOfAccount::whereIn("id", json_decode($item_ftc->coa_ids))->pluck("code")->implode(", ");
                $group_ids = CashFlowItemGroup::where("cfwri_id", $item_ftc->id)->get();
                $group_codes = $item_ftc->group_codes ? AccountGroup::whereIn("id", json_decode($item_ftc->group_codes))->pluck("code")->implode(", ") : "";
                $projections = CashFlowItemProjection::where("cfwri_id", $item_ftc->id)->get();
                $item[] = [
                    'id' => $item_ftc->id,
                    'section' => $item_ftc->section,
                    'item_head' => $item_ftc->item_head,
                    'status' => $item_ftc->status,
                    'coa_id' => $coa_ids,
                    'coa_code' => $coa_codes,
                    'group_ids' => $group_ids,
                    'group_codes' => $group_codes,
                    'projections' => $projections
                ];
            }
            $arr[] = [
                'section' => $ftc['section'],
                'items' => $item
            ];
        }
        return $arr;
    }

    public function store(Request $e){
        $data['status'] = 'error';
        DB::beginTransaction();
        // dd(count($e->coa_id));
        try{
            $coa_ids = collect($e->coa_id)->pluck('coa_id');
            $group_codes = collect($e->coa_id)->pluck('group_id');
            $qry = $e->id ? CashFlowItem::find($e->id) : new CashFlowItem;
            $qry->section = $e->section;
            $qry->item_head = $e->item_head;
            $qry->coa_ids = $coa_ids;
            $qry->group_codes = $group_codes;
            if($qry->save()){
                if(count($e->coa_id)){
                    $ex_ids = CashFlowItemCoa::where('cfwri_id', $qry->id)->pluck('id');
                    $ex_grp_id_dlt = CashFlowItemGroup::where('cfwri_id', $qry->id)->pluck('id');
                    foreach($e->coa_id as $coa_id){
                        if(isset($coa_id['group_id']) && $coa_id['group_id'] > 0){
                            //group section
                            $group_coas = ChartOfAccount::where('account_group_id', $coa_id['group_id'])->pluck('id');
                            $ex_grp_ids = CashFlowItemCoa::where('group_id', $coa_id['group_id'])->pluck('id');
                            for($gc = 0; $gc < count($group_coas); $gc++){
                                $cqry = new CashFlowItemCoa;
                                $cqry->cfwri_id = $qry->id;
                                $cqry->group_id = $coa_id['group_id'];
                                $cqry->coa_id = $group_coas[$gc];
                                $cqry->dr_cr = $coa_id['dr_cr'];
                                if(!$cqry->save()){
                                    DB::rollback();
                                    $data['message'] = 'Unable to save data';
                                    return $data;
                                }
                            }
                            CashFlowItemCoa::whereIn('id', $ex_grp_ids)->delete();
                            
                            $cqry = new CashFlowItemGroup;
                            $cqry->cfwri_id = $qry->id;
                            $cqry->group_id = $coa_id['group_id'];
                            $cqry->dr_cr = $coa_id['dr_cr'];
                            if(!$cqry->save()){
                                DB::rollback();
                                $data['message'] = 'Unable to save data';
                                return $data;
                            }
                        } else {
                            //coa section
                            $cqry = new CashFlowItemCoa;
                            $cqry->cfwri_id = $qry->id;
                            $cqry->coa_id = $coa_id['coa_id'];
                            $cqry->dr_cr = $coa_id['dr_cr'];
                            if(!$cqry->save()){
                                DB::rollback();
                                $data['message'] = 'Unable to save data';
                                return $data;
                            }    
                        }
                    }

                    CashFlowItemCoa::whereIn('id', $ex_ids)->delete();
                    CashFlowItemGroup::whereIn('id', $ex_grp_id_dlt)->delete();
                }

                if(count($e->projections)){
                    $ex_ids = CashFlowItemProjection::where('cfwri_id', $qry->id)->pluck('id');
                    foreach($e->projections as $projection){
                        $cqry = new CashFlowItemProjection;
                        $cqry->cfwri_id = $qry->id;
                        $cqry->month = $projection['month'];
                        $cqry->amount = $projection['amount'];
                        if(!$cqry->save()){
                            DB::rollback();
                            $data['message'] = 'Unable to save data';
                            return $data;
                        }
                    }

                    CashFlowItemProjection::whereIn('id', $ex_ids)->delete();
                }
                
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data Successfully Saved';
            } else {
                DB::rollback();
                $data['message'] = 'Unable to save data';
            }
        } catch (\Throwable $th){
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        
        return $data;
    }

    public function item_trash($id){
        $data['status'] = 'error';
        DB::beginTransaction();
        try{
            $qry = CashFlowItem::find($id);
            $action_log = $qry->action_log ? json_decode($qry->action_log) : [];
            $action_log[] = [
                'action' => 'Deleted',
                'time' => now(),
                'user' => '['.auth()->user()->employee->associate_id.'] '.auth()->user()->name
            ];
            $qry->is_deleted = 1;
            $qry->action_log = json_encode($action_log);
            if($qry->save()){
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data Successfully Saved';
            } else {
                DB::rollback();
                $data['message'] = 'Unable to save data';
            }
        } catch (\Throwable $th){
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        
        return $data;
    }
}