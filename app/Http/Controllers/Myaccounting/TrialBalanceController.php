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

        //Retained Earnings
        $ex_rv_coas = ChartOfAccount::where(function($q){
            $q->where('code', 'like', '4%')
            ->orWhere('code', 'like', '5%');
        })->pluck('id');

        // $ret_earnings = DB::table('pms.chart_of_accounts as coa')
        //     ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
        //     ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
        //     ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', 'cc.id')
        //     ->select(
        //         'coa.id', 
        //         'coa.name', 
        //         'coa.code',
        //         DB::raw("SUM(case when ei.debit_credit = 'D' then ei.amount else 0 end) as debit"),
        //         DB::raw("SUM(case when ei.debit_credit = 'C' then ei.amount else 0 end) as credit")
        //     )
        //     ->whereIn('ei.chart_of_account_id', $ex_rv_coas)
        //     ->whereNotNull('coa.code')
        //      ->whereRaw('e.date >= ? AND e.date < ?', ['2024-11-01', $startDate])
        //     ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
        //         $q->whereIn('e.unit_id', $unit_id);
        //     })
        //     ->groupBy('coa.id', 'coa.name', 'coa.code')
        //     ->get()
        //     ->keyBy('id');
        // $trCollections = collect($ret_earnings->values());
        // $trDebit = $trCollections->sum('debit');
        // $trCredit = $trCollections->sum('credit');
        // $ret_earnings = $trDebit - $trCredit;
        // dd($trDebit,$trCredit,$ret_earnings);
        $ret_earnings = 0;

        // dd($trDebit, $trCredit, $ret_earnings);

        // $ret_earnings = DB::table('pms.entry_items as ei')
        //     ->join('pms.entries as e', 'e.id', '=', 'ei.entry_id')
        //     ->join('pms.chart_of_accounts as coa', 'coa.id', '=', 'ei.chart_of_account_id')
        //     ->whereRaw('e.date >= ? AND e.date < ?', ['2024-11-01', $startDate])
        //     ->whereIn(DB::raw('LEFT(coa.code,1)'), ['4','5'])
        //     ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
        //         $q->whereIn('e.unit_id', $unit_id);
        //     })
        //     ->selectRaw("
        //         SUM(
        //             CASE 
        //                 WHEN LEFT(coa.code,1) = '4'
        //                 THEN CASE 
        //                         WHEN ei.debit_credit = 'C' THEN ei.amount
        //                         ELSE -ei.amount
        //                     END

        //                 WHEN LEFT(coa.code,1) = '5'
        //                 THEN CASE 
        //                         WHEN ei.debit_credit = 'D' THEN -ei.amount
        //                         ELSE ei.amount
        //                     END
        //             END
        //         ) as retained_amount
        //     ")
        //     ->value('retained_amount');
// dd($ret_earnings);
        // DB::table('pms.entries as e')
        // ->join('pms.entry_items as ei', 'ei.entry_id', 'e.id')
        // ->whereIn('ei.chart_of_account_id', $ex_rv_coas)
        // ->whereBetween('e.date', ['2024-11-01', $startDate])
        // ->whereDate('e.date', '>', '2024-10-31')
        // ->selectRaw("
        //     COALESCE(SUM(
        //         CASE 
        //             WHEN ei.debit_credit = 'D' THEN ei.amount 
        //             ELSE -ei.amount 
        //         END
        //     ), 0) as amount
        // ")
        // ->value('amount');
        // dd($ret_earnings);

        $upd = [156, 157, 164, 167, 190, 191, 192, 193, 194, 195, 201, 202, 203, 204, 205, 206, 207, 211, 213, 214, 215, 217, 218, 219, 221];
        $updStr = implode(',', $upd);
        $openingBalances = DB::table('pms.coa_opening_balances as cob')
            ->leftJoin('pms.chart_of_accounts as coa', 'cob.coa_id', 'coa.id')
            ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
                 'coa.id','coa.name','coa.code','cob.coa_id','coa.account_group_id',
                DB::raw("sum(case when cob.balance_type = 'D' then cob.amount else -cob.amount end) as op_bal")
            )
            ->when($unit_id, function ($q) use ($unit_id) {
                $q->whereIn('cob.unit_id', $unit_id);
            })
            ->where('cob.amount', '>', 0)
            ->groupBy('cob.coa_id')
            ->get()
            ->keyBy('coa_id');

        
      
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
// dd(collect($leadger_heads)->where('id', 1105));

        $openingBalances2 = DB::table('pms.chart_of_accounts as coa')
        ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
               'coa.id','coa.name','coa.code','coa.account_group_id',
                DB::raw("sum(
                CASE
        WHEN coa.id = 1105  AND ei.debit_credit = 'C' THEN  ei.amount
        WHEN coa.id <> 1105 AND ei.debit_credit = 'D' THEN  ei.amount
        ELSE -ei.amount
    END) as op_bal")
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
    // dd($openingBalances->where('id', 1105),$openingBalances2->where('id', 1105));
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
        
        // $trCollections = collect($transactions->values())->whereIn('id', $ex_rv_coas);
        // $trDebit = $trCollections->sum('debit');
        // $trCredit = $trCollections->sum('credit');
        // $ret_earnings = $trDebit - $trCredit;
        // dd($trDebit, $trCredit, $ret_earnings);
        
        $units = "";
        if(!in_array(-1, $unit_id)){
            $uni = Unit::whereIn('hr_unit_id', $unit_id)->pluck('hr_unit_short_name');
            for($ij = 0; $ij < count($uni); $ij++){
                $units .= $uni[$ij].', ';
            }
        }
        
        if($request->new_req == 1){
            // dd($ret_earnings);
            $arr = [];
            foreach($leadger_heads as $leadger_head){

                $ldg_ob = $tr_debit = $tr_credit = 0;
                if($leadger_head->id == 1105){
                    $ldg_ob = $ret_earnings;
                    if(isset($openingBalances[1105])){
                        $ldg_ob += $openingBalances[1105]->op_bal;
                    }
                    // dd($ldg_ob);
                }
                if(count($leadger_head->ledgers) == 0 && $leadger_head->id != 1105){
                    if(isset($openingBalances[$leadger_head->id]) && !in_array(substr($leadger_head->code, 0, 1), ['4', '5'])){
                        $ldg_ob += $openingBalances[$leadger_head->id]->op_bal;
                    }
                    if(isset($openingBalances2[$leadger_head->id]) && !in_array(substr($leadger_head->code, 0, 1), ['4', '5'])){
                        $ldg_ob += $openingBalances2[$leadger_head->id]->op_bal;
                    }
                    if(isset($transactions[$leadger_head->id])){
                        $tr_debit += $transactions[$leadger_head->id]->debit;
                    }
                    if(isset($transactions[$leadger_head->id])){
                        $tr_credit += $transactions[$leadger_head->id]->credit;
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
                    $tr_debit += $tr_collections->sum('debit');
                    $tr_credit += $tr_collections->sum('credit');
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
        // dd(collect([...$openingBalances,...$openingBalances2])->groupBy('id')->map(function($item, $key) use($ret_earnings){
        //     $op_bal = $item->sum('op_bal');
        //     if($key == 1105){
        //         $op_bal += $ret_earnings;
        //     }
        //     return [
        //         'id' => $key,
        //         'name' => $item->first()->name,
        //         'code' => $item->first()->code,
        //         'opening_balance' => $item->sum('op_bal'),
        //     ];
        // }));
        //  dd($openingBalances[1105],$openingBalances2[1105]);
        $opBals = collect([...$openingBalances,...$openingBalances2])->groupBy('id')->map(function($item, $key) use($ret_earnings,$transactions){
            $op_bal = $item->sum('op_bal');
            if($key == 1105){
               
                 $op_bal = 0;
                // $op_bal += $ret_earnings;
                // $op_bal = $op_bal > 0 ? -$op_bal : $op_bal;
            }
            return [
                'id' => $key,
                'name' => $item->first()->name,
                'code' => $item->first()->code,
                'opening_balance' => $op_bal,
            ];
        });
        // if (!$opBals->has(1105)) {
        //     $opBals->put(1105, [
        //         'id' => 1105,
        //         'name' => 'Retained Earnings',
        //         'code' => '20003',
        //         'opening_balance' => $ret_earnings > 0 ? -$ret_earnings : $ret_earnings,
        //     ]);
        // }
        // dd($opBals->where('id', 290));
        // dd($opBals->whereIn('id', ['528', '529', '530', '531', '532', '533', '534', '535', '536', '538', '537', '539', '1051', '1052', '1053', '1054', '1055', '1056', '1057', '1058', '1059', '1060', '1061', '1062', '1063', '1064', '1065', '1066', '1067', '1068', '1069', '1070', '1071', '1072', '1073', '1074', '1150', '1151', '1152', '1153', '1154', '1155', '1156', '1157', '1177']));
        // foreach($openingBalances as $op_ftc){
        //     $op_bal = 0;
        //     if(isset($openingBalances2[$op_ftc->id])){
        //         $op_bal = $openingBalances2[$op_ftc->id]->op_bal + $op_ftc->op_bal;
        //     } else {
        //         $op_bal = $op_ftc->op_bal;
        //     }
        //     $opBals[$op_ftc->id] = [
        //         'id' => $op_ftc->id,
        //         'name' => $op_ftc->name,
        //         'code' => $op_ftc->code,
        //         'opening_balance' => $op_ftc->id == 1105 ? $op_bal + $ret_earnings : $op_bal,
        //     ];
        // }
           
        // dd($leadger_heads[95]);
        return response()->json([
            'accounts' => $leadger_heads,
            'openingBalances' => $opBals,
            'transactions' => $transactions,
            'unit_id'   => rtrim($units, ', '),
            'start_date' => $request->from_date,
            'end_date'   => $request->to_date,
            'genrated_at' => date('d F, Y h:i: A')
        ]);
    }
}
