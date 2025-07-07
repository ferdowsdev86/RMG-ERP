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

    public function report_data(Request $request)
    {
        $unit_id   = $request->unit_id;
        $startDate = $request->from_date;
        $endDate   = $request->to_date;
        $openingDate = '2024-10-31';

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
        // dd($leadger_heads);
        // Fetch opening balances
        // $op_bal = unit_opening_balance($unit_id, '', date('Y-m-d', strtotime($startDate)), 197, 1)['opening_balance'];
        //cash in hand coa ids: 647,913,914,915,916,919,920,921,1011,1012,1016,1115
        // dd($unit_id);
        $op_bal = CoaOb::whereIn('unit_id', $unit_id)
        ->select(
            'id', 
            'coa_id', 
            'balance_type',
            DB::raw("sum(case when balance_type = 'D' then amount else -amount end) as amount")
        )
        ->groupBy('coa_id')
        ->get()
        ->keyBy('coa_id');
        // return $op_bal;
        $openingBalances = DB::table('pms.chart_of_accounts as coa')
            ->select('coa.id', 'coa.name', 'coa.code')
            ->leftJoin('pms.entry_items as ei', 'coa.id', '=', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->leftJoin('pms.coa_opening_balances as cob', 'cob.coa_id', '=', 'coa.id')
            ->where('e.date', '<', $startDate)
            ->where('e.date', '>=', $openingDate)
            ->whereNotNull('coa.code')
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function ($q) use ($unit_id) {
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->selectRaw(
                // 'COALESCE(IF(coa.type = "D", coa.opening_balance, -coa.opening_balance) + SUM(IF(ei.debit_credit = "D", ei.amount, -ei.amount)), 0) as opening_balance',
                'COALESCE(IF(cob.balance_type = "D", cob.amount, -cob.amount), 0) as op_bal',
            )
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');
        
        $openingBalances2 = DB::table('pms.chart_of_accounts as coa')
            ->select('coa.id', 'coa.name', 'coa.code')
            ->leftJoin('pms.entry_items as ei', 'coa.id', '=', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->where('e.date', '<', $startDate)
            ->where('e.date', '>', $openingDate)
            ->whereNotNull('coa.code')
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function ($q) use ($unit_id) {
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->selectRaw(
                'COALESCE(IF(ei.debit_credit = "D", ei.amount, -ei.amount), 0) as op_bal',
            )
            ->groupBy('coa.id', 'coa.name', 'coa.code')
            ->get()
            ->keyBy('id');
        $opBals = [];
        foreach($openingBalances as $op_ftc){
            $opBals[$op_ftc->id] = [
                'id' => $op_ftc->id,
                'name' => $op_ftc->name,
                'code' => $op_ftc->code,
                'opening_balance' => isset($openingBalances2[$op_ftc->id]) ? $openingBalances2[$op_ftc->id]->op_bal + $op_ftc->op_bal : $op_ftc->op_bal,
            ];
        }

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

        // $trade_payable_local = SupplierLedgers::with(['entry'])
        // ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
        //     $q->whereHas('entry', function($r) use ($unit_id){
        //         $r->whereIn('unit_id', $unit_id);
        //     });
        // })
        // ->whereDate('date', '<', $request->from_date)
        // ->whereDate('date', '>=', $openingDate)
        // ->where('coa_id', 181)
        // ->selectRaw(
        //     DB::raw("sum(debit - credit) as outstanding")
        // )->first();

        // $trade_payable_local = SupplierLedgers::with(['entry.unit'])
        //     ->when($unit_id, function($q) use ($unit_id){
        //         $q->whereHas('entry.unit', function($r) use ($unit_id){
        //             $r->whereIn('unit_id', $unit_id);
        //         });
        //     })
        //     ->whereDate('date', '<', $request->from_date)
        //     ->where('date', '>=', '2024-10-31')
        //     ->whereNotIn('supplier_type', [7, 11])
        //     ->where('supplier_id', '>', 0)
        //     ->where('entry_id', '>', 0)
        //     ->selectRaw("SUM(debit)-SUM(credit) as opening")
        //     ->first();
        
        $tpl = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 181)
            ->where('date', '<', $startDate)
            ->where('date', '>=', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();

        $tpl1 = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 181)
            ->where('date', '<', $startDate)
            ->where('date', '>', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();
        
        $tpl = collect($tpl)->sum('outstanding') + collect($tpl1)->sum('outstanding');
        // dd($tpl ?? 0);
        // dd($trade_payable_local);
        // dd(collect($trade_payable_local)->sum('opening'), collect($trade_payable_local1)->sum('opening'), collect($trade_payable_local)->sum('opening') + collect($trade_payable_local1)->sum('opening'));

        // $trade_payable_project = SupplierLedgers::with(['entry'])
        // ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
        //     $q->whereHas('entry', function($r) use ($unit_id){
        //         $r->whereIn('unit_id', $unit_id);
        //     });
        // })
        // ->whereDate('date', '<', $request->from_date)
        // ->where('coa_id', 182)
        // ->selectRaw(
        //     DB::raw("sum(debit - credit) as outstanding")
        // )->first();

        $tpp = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 182)
            ->where('date', '<', $startDate)
            ->where('date', '>=', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();

        $tpp1 = SupplierLedgers::with(['entry.unit'])
            ->when($unit_id, function($q) use ($unit_id){
                $q->whereHas('entry.unit', function($r) use ($unit_id){
                    $r->whereIn('unit_id', $unit_id);
                });
            })
            ->where('coa_id', 182)
            ->where('date', '<', $startDate)
            ->where('date', '>', $openingDate)
            ->where('entry_id', '>', 0)
            ->where('supplier_id', '>', 0)
            ->whereNotIn('supplier_type', [7, 11])
            ->selectRaw("SUM(debit - credit) as outstanding")
            ->groupBy('supplier_id')
            ->get();
        
        $tpp = collect($tpp)->sum('outstanding') + collect($tpp1)->sum('outstanding');
        
        $units = "";
        if(!in_array(-1, $unit_id)){
            $uni = Unit::whereIn('hr_unit_id', $unit_id)->pluck('hr_unit_short_name');
            for($ij = 0; $ij < count($uni); $ij++){
                $units .= $uni[$ij].', ';
            }
        }
 
        return response()->json([
            'accounts' => $leadger_heads,
            'op_bal' => $op_bal,
            'openingBalances' => $opBals,
            'transactions' => $transactions,
            'unit_id'   => rtrim($units, ', '),//$request->unit_id,
            'start_date' => $request->from_date,
            'end_date'   => $request->to_date,
            'genrated_at' => date('d F, Y h:i: A'),
            'trade_payable_local_balance' => $tpl ?? 0,
            'trade_payable_project_balance' => $tpp ?? 0
        ]);
    }
}
