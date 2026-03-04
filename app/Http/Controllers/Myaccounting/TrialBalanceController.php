<?php

namespace App\Http\Controllers\Myaccounting;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\CoaOb;
use App\Models\PmsModels\SupplierLedgers;
class TrialBalanceController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {

        if(auth()->user()->canany(['trial-balance'])) {
            $data['title'] = 'Trial Balance';
            $data['units'] = Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->get();
            $data['current_date'] = date('Y-m-d');
            return view('accounting.backend.pages.reports.trialBalance.index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function report_data(Request $request){
        $unit_id   = $request->unit_id;
        $startDate = $request->from_date;
        $endDate   = $request->to_date;
        $openingDate = '2024-10-31';

        // $op_balance = DB::table('pms.entries as e')
        // ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        // ->selectRaw(
        //     DB::raw("sum(case when ei.debit_credit = 'D' then ei.amount else -ei.amount end) as op_bal")
        // )
        // ->when($unit_id, function ($q) use ($unit_id) {
        //     $q->whereIn('e.unit_id', $unit_id);
        // })
        // ->whereDate('e.date', '<', $startDate)
        // ->whereDate('e.date', '>', $openingDate)
        // ->value('op_bal');

        // $transactions = DB::table('pms.entries as e')
        // ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        // ->select(
        //     DB::raw("sum(case when ei.debit_credit = 'D' then ei.amount else 0 end) as debit"),
        //     DB::raw("sum(case when ei.debit_credit = 'C' then ei.amount else 0 end) as credit")
        // )
        // ->when($unit_id, function ($q) use ($unit_id) {
        //     $q->whereIn('e.unit_id', $unit_id);
        // })
        // ->whereBetween('e.date', [$startDate, $endDate])
        // ->first();

        // dd($op_balance, $transactions->debit, $transactions->credit, $op_balance + $transactions->debit - $transactions->credit);
        //Retained Earnings
        $ex_rv_coas = ChartOfAccount::where(function($q){
            $q->where('code', 'like', '4%')
            ->orWhere('code', 'like', '5%');
        })->pluck('id');

        $ret_earnings = DB::table('pms.entries as e')
        ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        ->whereIn('ei.chart_of_account_id', $ex_rv_coas)
        ->whereDate('e.date', '<', $startDate)
        ->whereDate('e.date', '>', '2024-10-31')
        ->selectRaw("
            COALESCE(SUM(
                CASE 
                    WHEN ei.debit_credit = 'D' THEN ei.amount 
                    ELSE -ei.amount 
                END
            ), 0) as amount
        ")
        ->value('amount');

        $upd = [156, 157, 164, 167, 190, 191, 192, 193, 194, 195, 201, 202, 203, 204, 205, 206, 207, 211, 213, 214, 215, 217, 218, 219, 221];
        $leadger_heads = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
                'coa.id', 
                'coa.name', 
                'coa.code',
                'coa.account_group_id',
                'accg.name as group_name',
                'accg.code as group_code',
            )
            ->whereNotNull('coa.code')
            ->whereNotIn('coa.id', [1080])
            ->orderBy('coa.code', 'asc')
            ->get();

        $account_groups = collect($leadger_heads)->whereIn('account_group_id',$upd)->groupBy('account_group_id')->map(function($group,$group_id){
            $grpData = $group->first();
            return (Object)[
                'id' => $group_id,
                'name' => $grpData->group_name,
                'code' => $grpData->group_code,
                "account_group_id" => $group_id,
                "group_name" => $grpData->group_name,
                "group_code" =>  $grpData->group_code,
                'ledgers' => collect($group)->pluck('id')->all()
            ];
        })->values()->all();
        $leadger_heads = collect($leadger_heads)->whereNotIn('account_group_id',$upd)->map(function($q){
            $q->ledgers = [];
            return $q;
        })->all();
        
        $leadger_heads = array_merge($leadger_heads, $account_groups);
        usort($leadger_heads, function($a1, $b1) {
            return strcasecmp($a1->code, $b1->code);
        });
        
        $openingBalances = DB::table('pms.coa_opening_balances as cob')
            ->leftJoin('pms.chart_of_accounts as coa', 'cob.coa_id', 'coa.id')
            ->select(
                'coa.id', 'coa.name', 'coa.code', 'cob.coa_id',
                DB::raw("sum(case when cob.balance_type = 'D' then cob.amount else -cob.amount end) as op_bal")
            )
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->whereIn('cob.unit_id', $unit_id);
            })
            ->where('cob.amount', '>', 0)
            ->groupBy('cob.coa_id')
            ->get()
            ->keyBy('id');

        $openingBalances2 = DB::table('pms.chart_of_accounts as coa')
            ->select(
                'coa.id', 'coa.name', 'coa.code',
                DB::raw("sum(case when ei.debit_credit = 'D' then ei.amount else -ei.amount end) as op_bal")
            )
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->where('e.date', '<', $startDate)
            ->where('e.date', '>', $openingDate)
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function ($q) use ($unit_id) {
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');

        // Fetch transactions within the period
        $transactions = DB::table('pms.chart_of_accounts as coa')
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', 'cc.id')
            ->select(
                'coa.id', 
                'coa.name', 
                'coa.code',
                DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as debit"),
                DB::raw("SUM(case when ei.debit_credit = 'C' then ei.amount else 0 end) as credit")
            )
            ->whereNotNull('coa.code')
            ->whereBetween('e.date', [$startDate, $endDate])            
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');
        
        $units = "";
        if(!in_array(-1, $unit_id)){
            $uni = Unit::whereIn('hr_unit_id', $unit_id)->pluck('hr_unit_short_name');
            for($ij = 0; $ij < count($uni); $ij++){
                $units .= $uni[$ij].', ';
            }
        }
        
        if($request->new_req == 1){
            $arr = [];
            foreach($leadger_heads as $leadger_head){
                $ldg_ob = $tr_debit = $tr_credit = 0;
                if($leadger_head->id == 1105){
                    $ldg_ob += $ret_earnings;
                    if(isset($openingBalances[1105])){
                        // dd($openingBalances[1105]->op_bal);
                        $ldg_ob += $openingBalances[1105]->op_bal;
                    }
                }
                if(count($leadger_head->ledgers) == 0){
                    if(isset($openingBalances[$leadger_head->id]) && !in_array(substr($leadger_head->code, 0, 1), ['4', '5'])){
                        $ldg_ob += $openingBalances[$leadger_head->id]->op_bal;
                    }
                    if(isset($openingBalances2[$leadger_head->id]) && !in_array(substr($leadger_head->code, 0, 1), ['4', '5'])){
                        $ldg_ob += $openingBalances2[$leadger_head->id]->op_bal;
                    }
                    if(isset($transactions[$leadger_head->id])){
                        $tr_debit = $transactions[$leadger_head->id]->debit;
                    }
                    if(isset($transactions[$leadger_head->id])){
                        $tr_credit = $transactions[$leadger_head->id]->credit;
                    }
                }
                if(count($leadger_head->ledgers) > 0){
                    //opening balance collections
                    $ob_collection_1 = collect($openingBalances->values())->whereIn('id', $leadger_head->ledgers)
                    ->filter(function ($item) {
                        return !in_array(substr($item->code, 0, 1), ['4', '5']);
                    });
                    $ob_collection_2 = collect($openingBalances2->values())->whereIn('id', $leadger_head->ledgers)
                    ->filter(function ($item) {
                        return !in_array(substr($item->code, 0, 1), ['4', '5']);
                    });
                    $ldg_ob += $ob_collection_1->sum('op_bal') + $ob_collection_2->sum('op_bal');
                    //transaction of period collections
                    $tr_collections = collect($transactions->values())->whereIn('id', $leadger_head->ledgers);
                    $tr_debit = $tr_collections->sum('debit');
                    $tr_credit = $tr_collections->sum('credit');
                }
                $arr[] = [
                    'id' => $leadger_head->id,
                    'code' => $leadger_head->code,
                    'name' => $leadger_head->name,
                    'account_group_id' => $leadger_head->account_group_id,
                    'group_name' => $leadger_head->group_name,
                    'group_code' => $leadger_head->group_code,
                    'ob' => $ldg_ob,
                    'debit' => $tr_debit,
                    'credit' => $tr_credit,
                    'cb' => $ldg_ob + $tr_debit - $tr_credit,
                    'ledgers' => $leadger_head->ledgers,
                ];
            }

            $arr_collections = collect($arr);

            $data = [
                'data' => $arr,
                'unit_id'   => rtrim($units, ', '),
                'start_date' => $request->from_date,
                'end_date'   => $request->to_date,
                'genrated_at' => date('d F, Y h:i: A'),
                'total_odr' => $arr_collections->where('ob', '>', 0)->sum('ob'),
                'total_ocr' => $arr_collections->where('ob', '<', 0)->sum('ob'),
                'total_dr' => $arr_collections->sum('debit'),
                'total_cr' => $arr_collections->sum('credit'),
                'total_cdr' => $arr_collections->where('cb', '>', 0)->sum('cb'),
                'total_ccr' => $arr_collections->where('cb', '<', 0)->sum('cb'),
            ];
            return $data;
        }
            
        $opBals = [];
        $opBals[1105] = [
            'id' => 1105,
            'name' => 'Retained Earnings',
            'code' => 20003,
            'opening_balance' => $ret_earnings,
        ];
        foreach($openingBalances as $op_ftc){
            $op_bal = 0;
            if(isset($openingBalances2[$op_ftc->id])){
                $op_bal = $openingBalances2[$op_ftc->id]->op_bal + $op_ftc->op_bal;
            } else {
                $op_bal = $op_ftc->op_bal;
            }
            $opBals[$op_ftc->id] = [
                'id' => $op_ftc->id,
                'name' => $op_ftc->name,
                'code' => $op_ftc->code,
                'opening_balance' => $op_bal,
            ];
        }
        // dd($opBals);
        
        // $tpl = SupplierLedgers::with(['entry.unit'])
        //     ->when($unit_id, function($q) use ($unit_id){
        //         $q->whereHas('entry.unit', function($r) use ($unit_id){
        //             $r->whereIn('unit_id', $unit_id);
        //         });
        //     })
        //     ->where('coa_id', 181)
        //     ->where('date', '<', $startDate)
        //     ->where('date', '>=', $openingDate)
        //     ->where('entry_id', '>', 0)
        //     ->where('supplier_id', '>', 0)
        //     ->whereNotIn('supplier_type', [7, 11])
        //     ->selectRaw("SUM(debit - credit) as outstanding")
        //     ->groupBy('supplier_id')
        //     ->get();

        // $tpl1 = SupplierLedgers::with(['entry.unit'])
        //     ->when($unit_id, function($q) use ($unit_id){
        //         $q->whereHas('entry.unit', function($r) use ($unit_id){
        //             $r->whereIn('unit_id', $unit_id);
        //         });
        //     })
        //     ->where('coa_id', 181)
        //     ->where('date', '<', $startDate)
        //     ->where('date', '>', $openingDate)
        //     ->where('entry_id', '>', 0)
        //     ->where('supplier_id', '>', 0)
        //     ->whereNotIn('supplier_type', [7, 11])
        //     ->selectRaw("SUM(debit - credit) as outstanding")
        //     ->groupBy('supplier_id')
        //     ->get();       
        
        // $tpl = collect($tpl)->sum('outstanding') + collect($tpl1)->sum('outstanding');

        // $tpp = SupplierLedgers::with(['entry.unit'])
        //     ->when($unit_id, function($q) use ($unit_id){
        //         $q->whereHas('entry.unit', function($r) use ($unit_id){
        //             $r->whereIn('unit_id', $unit_id);
        //         });
        //     })
        //     ->where('coa_id', 182)
        //     ->where('date', '<', $startDate)
        //     ->where('date', '>=', $openingDate)
        //     ->where('entry_id', '>', 0)
        //     ->where('supplier_id', '>', 0)
        //     ->whereNotIn('supplier_type', [7, 11])
        //     ->selectRaw("SUM(debit - credit) as outstanding")
        //     ->groupBy('supplier_id')
        //     ->get();

        // $tpp1 = SupplierLedgers::with(['entry.unit'])
        //     ->when($unit_id, function($q) use ($unit_id){
        //         $q->whereHas('entry.unit', function($r) use ($unit_id){
        //             $r->whereIn('unit_id', $unit_id);
        //         });
        //     })
        //     ->where('coa_id', 182)
        //     ->where('date', '<', $startDate)
        //     ->where('date', '>', $openingDate)
        //     ->where('entry_id', '>', 0)
        //     ->where('supplier_id', '>', 0)
        //     ->whereNotIn('supplier_type', [7, 11])
        //     ->selectRaw("SUM(debit - credit) as outstanding")
        //     ->groupBy('supplier_id')
        //     ->get();
        // $tpp = collect($tpp)->sum('outstanding') + collect($tpp1)->sum('outstanding');
        
        // dd($opBals);
        return response()->json([
            'accounts' => $leadger_heads,
            'openingBalances' => $opBals,
            'transactions' => $transactions,
            'unit_id'   => rtrim($units, ', '),//$request->unit_id,
            'start_date' => $request->from_date,
            'end_date'   => $request->to_date,
            'genrated_at' => date('d F, Y h:i: A'),
            'trade_payable_local_balance' => 0, //$tpl ?? 0,
            'trade_payable_project_balance' => 0 //$tpp ?? 0
        ]);
    }
}
