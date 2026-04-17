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
    private $opening_date = '2024-11-01';
    private $unit_id = null;
    private $from_date = null;
    private $to_date = null;
    private $retained_earning_coa_id = 1105;//Retained Earning
    private $group_id = [156, 157, 164, 167, 190, 191, 192, 193, 194, 195, 201, 202, 203, 204, 205, 206, 207, 211, 213, 214, 215, 217, 218, 219, 221];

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
        try {
            $this->unit_id   = $request->unit_id;
            $this->from_date = isset($request->dateRange[0]) && !empty($request->dateRange[0]) && $request->dateRange[0] !== 'null'
                ? date('Y-m-d', strtotime($request->dateRange[0])) 
                : null;
            $this->to_date = isset($request->dateRange[1]) && !empty($request->dateRange[1]) && $request->dateRange[1] !== 'null'
                ? date('Y-m-d', strtotime($request->dateRange[1])) 
                : null;

            // $leadgers = DB::table('pms.chart_of_accounts as coa')
            //     ->join('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            //     ->select(
            //         'coa.id', 
            //         'coa.name', 
            //         'coa.code',
            //         'coa.account_group_id',
            //         'accg.name as account_group_name',
            //         'accg.code as account_group_code',
            //         DB::raw("LEFT(coa.code,1) as ledger_group_code"),
            //         DB::raw("(CASE 
            //         WHEN LEFT(coa.code,1) = '1' THEN 'D'
            //         WHEN LEFT(coa.code,1) = '2' THEN 'C'
            //         WHEN LEFT(coa.code,1) = '3' THEN 'C'
            //         WHEN LEFT(coa.code,1) = '4' THEN 'C'
            //         WHEN LEFT(coa.code,1) = '5' THEN 'D' 
            //         END) as ledger_type")
            //     )
            //     ->when(!empty($this->unit_id) && $this->unit_id != -1, function($query){
            //         $unit_id = $this->unit_id;

            //         $query->where(function($q) use ($unit_id) {
            //             $q->whereNull('coa.unit_id')
            //             ->orWhereIn('coa.unit_id', (array) $unit_id);
            //         });
            //     })
            //     ->where('coa.account_group_id',157)
            //     ->whereNotNull('coa.code')
            //     ->whereNotIn('coa.id', [1080])
            //     ->orderBy('coa.code', 'asc')
            //     ->get()
            //     ->groupBy(function ($row) {
            //         return in_array($row->account_group_id, $this->group_id)
            //             ? 'group_' . $row->account_group_id  
            //             : 'coa_' . $row->id; 
            //         // return 'coa_' . $row->id;              
            //     })
            //     ->map(function ($items) {
            //         $first = $items->first();
            //         // $isGrouped = false;
            //         $isGrouped = in_array($first->account_group_id, $this->group_id);
            //         return (object) [
            //             'coa_id' => $isGrouped  ? $first->account_group_id  : $first->id,
            //             'coa_name' => $isGrouped ? $first->account_group_name : $first->name,
            //             'coa_code' => $isGrouped ? $first->account_group_code : $first->code,
            //             'account_group_code' => $first->account_group_code,
            //             'account_group_name' => $first->account_group_name,
            //             'account_group_id' => $first->account_group_id,
            //             'ledger_type' => $first->ledger_type,
            //             'ledger_group_code' => $first->ledger_group_code,
            //             'gkey' => ($isGrouped  ? $first->account_group_id  : $first->id).'_'.($isGrouped ? $first->account_group_code : $first->code)
            //         ];
            //     })->values();
            $coaIds = !empty($this->unit_id) && $this->unit_id != -1 ? DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->join('pms.chart_of_accounts as coa', 'ei.chart_of_account_id', '=', 'coa.id')
            ->whereIn('e.unit_id', (array) $this->unit_id)
            ->whereNotIn('coa.unit_id', (array) $this->unit_id)
            ->whereBetween('e.date', [$this->opening_date,$this->to_date])
            ->groupBy('ei.chart_of_account_id')
            ->pluck('coa.id') : [];

            $txnSub = DB::table('pms.entries as e')
                ->join('pms.entry_items as ei', 'ei.entry_id', '=', 'e.id')
                ->select(
                    'ei.chart_of_account_id',
                    DB::raw("SUM(CASE WHEN ei.debit_credit = 'D' THEN ei.amount ELSE 0 END) as debit_amount"),
                    DB::raw("SUM(CASE WHEN ei.debit_credit = 'C' THEN ei.amount ELSE 0 END) as credit_amount")
                )
                ->whereBetween('e.date', [$this->from_date, $this->to_date])
                ->when(!empty($this->unit_id) && $this->unit_id != -1, function ($query) {
                    $query->whereIn('e.unit_id', (array) $this->unit_id);
                })
                ->groupBy('ei.chart_of_account_id');

            $ledgers = DB::table('pms.chart_of_accounts as coa')
                ->join('pms.account_groups as accg', 'accg.id', '=', 'coa.account_group_id')
                ->leftJoinSub($txnSub, 'txn', function ($join) {
                    $join->on('txn.chart_of_account_id', '=', 'coa.id');
                })
                ->select(
                    'coa.id',
                    'coa.name',
                    'coa.code',
                    'coa.account_group_id',
                    'accg.name as account_group_name',
                    'accg.code as account_group_code',
                    DB::raw("LEFT(coa.code,1) as ledger_group_code"),
                    DB::raw("(CASE 
                        WHEN LEFT(coa.code,1) = '1' THEN 'D'
                        WHEN LEFT(coa.code,1) = '2' THEN 'C'
                        WHEN LEFT(coa.code,1) = '3' THEN 'C'
                        WHEN LEFT(coa.code,1) = '4' THEN 'C'
                        WHEN LEFT(coa.code,1) = '5' THEN 'D' 
                    END) as ledger_type"),
                    DB::raw("COALESCE(txn.debit_amount, 0) as debit_amount"),
                    DB::raw("COALESCE(txn.credit_amount, 0) as credit_amount")
                )
                ->when(!empty($this->unit_id) && $this->unit_id != -1, function ($query) use ($coaIds){
                    $unit_id = (array) $this->unit_id;

                    $query->where(function ($q) use ($unit_id,$coaIds) {
                        $q->whereNull('coa.unit_id')
                        ->orWhereIn('coa.unit_id', $unit_id);

                        if (!empty($coaIds) && count($coaIds)) {
                            $q->orWhereIn('coa.id', $coaIds);
                        }
                    });
                })
                ->whereNotNull('coa.code')
                ->whereNotIn('coa.id', [1080])
                ->orderBy('coa.code', 'asc')
                ->get()
                ->groupBy(function ($row) {
                    return in_array($row->account_group_id, $this->group_id)
                        ? 'group_' . $row->account_group_id
                        : 'coa_' . $row->id;
                    // return 'coa_' . $row->id;   
                })
                ->map(function ($items) {

                    $first = $items->first();
                    // $isGrouped = false;
                    $isGrouped = in_array($first->account_group_id, $this->group_id);
                    return (object) [
                        'coa_id' => $isGrouped ? $first->account_group_id : $first->id,
                        'coa_name' => $isGrouped ? $first->account_group_name : $first->name,
                        'coa_code' => $isGrouped ? $first->account_group_code : $first->code,
                        'account_group_code' => $first->account_group_code,
                        'account_group_name' => $first->account_group_name,
                        'account_group_id' => $first->account_group_id,
                        'ledger_type' => $first->ledger_type,
                        'ledger_group_code' => $first->ledger_group_code,
                        'debit_amount' => $items->sum('debit_amount'),
                        'credit_amount' => $items->sum('credit_amount'),
                        'gkey' => ($isGrouped ? $first->account_group_id : $first->id) . '_' . ($isGrouped ? $first->account_group_code : $first->code)
                    ];
                })
                ->values();
            // dd($ledgers->whereIn('coa_id',$coaIds));
            // $group_data = $leadgers->groupBy('ledger_group_code')->map(function($q){
            //     return (object)[
            //         'debit' => $q->sum('debit_amount'),
            //         'credit' => $q->sum('credit_amount'),
            //     ];
            // });
            // $table = "<table border='1'>
            // <tthead>
            // <tr>
            // <th>Group</th>
            // <th>Debit</th>
            // <th>Credit</th>
            // </tr>
            // </tthead>
            // <tbody>";
            // $key_name = [1=>'Assets',2=>'Shareholders equity',3=>'Liabilities',4=>'Income',5=>'Expense'];
            // foreach ($group_data as $key => $value) {
            //     $table .= "<tr style='text-align:right'>
            //     <td>".$key_name[$key]."</td>
            //     <td>$value->debit</td>
            //     <td>$value->credit</td>
            //     </tr>";
            // }

            // $table .="
            // <tr style='text-align:right;font-weight:bold;'>
            // <td>Total</td>
            // <td>".$group_data->sum('debit')."</td>
            // <td>".$group_data->sum('credit')."</td>
            // </tr>
            // </tbody>
            // </table>";
            // echo $table;
            // dd($group_data);

            $ret_earning_amount = $this->retain_earning_amount();
            $opening_amounts = $this->opening_amount();
            // $transactions = $this->transactions();

            
            $reportRows = $ledgers->map(function ($ledger) use ($opening_amounts, $ret_earning_amount) {
                $gkey = $ledger->gkey;
                $openingAmount = round((float) optional($opening_amounts->get($gkey))->opening_amount,2);

                $transactionDebit = round((float) $ledger->debit_amount,2);
                $transactionCredit = round((float) $ledger->credit_amount,2);

                // correct signed transaction by ledger nature
                $transactionAmount = round($this->getNetAmountByLedgerType(
                    $transactionDebit,
                    $transactionCredit,
                    $ledger->ledger_type
                ),2);

                // retained earnings add into retained earnings ledger/group only
                if ((int) $ledger->coa_id === (int) $this->retained_earning_coa_id) {
                    $openingAmount += $ret_earning_amount;
                    // $openingAmount = 0;
                }

                $closingAmount = round($openingAmount + $transactionAmount,2);

                $openingSplit = $this->splitDebitCredit($openingAmount, $ledger->ledger_type);
                $closingSplit = $this->splitDebitCredit($closingAmount, $ledger->ledger_type);

                return (object) [
                    'coa_id' => $ledger->coa_id,
                    'coa_name' => $ledger->coa_name,
                    'coa_code' => $ledger->coa_code,
                    'group_code' => $ledger->account_group_code ?? null,
                    'group_name' => $ledger->account_group_name ?? null,
                    'account_group_id' => $ledger->account_group_id,
                    'ledger_type' => $ledger->ledger_type,
                    'ledger_group_code' => $ledger->ledger_group_code,

                    'opening_amount' => $openingAmount,
                    'opening_debit' => round($openingSplit['debit'],2),
                    'opening_credit' => round($openingSplit['credit'],2),

                    'transaction_amount' => $transactionAmount,
                    'transaction_debit' => round($transactionDebit,2),
                    'transaction_credit' => round($transactionCredit,2),

                    'closing_amount' => $closingAmount,
                    'closing_debit' => round($closingSplit['debit'],2),
                    'closing_credit' => round($closingSplit['credit'],2),
                ];
            });

            // dd($reportRows->where('ledger_group_code',5)->sum('transaction_debit'),$reportRows->where('ledger_group_code',5)->sum('transaction_credit'));

            $grandTotal = [
                'opening_debit'      => round($reportRows->sum('opening_debit'), 2),
                'opening_credit'     => round($reportRows->sum('opening_credit'), 2),
                'transaction_debit'  => round($reportRows->sum('transaction_debit'), 2),
                'transaction_credit' => round($reportRows->sum('transaction_credit'), 2),
                'closing_debit'      => round($reportRows->sum('closing_debit'), 2),
                'closing_credit'     => round($reportRows->sum('closing_credit'), 2),
            ];

            return response()->json([
                'data' => $reportRows,
                'grand_total' => $grandTotal,
                'start_date' => $this->from_date,
                'end_date' => $this->to_date,
                'unit_name' => is_array($this->unit_id) && count($this->unit_id) > 0 ? implode(',',DB::table('hr_unit')->whereIn('hr_unit_id',$this->unit_id)->pluck('hr_unit_name')->toArray()) : 'All Unit',
                'genrated_at' => date('d F, Y h:i: A'),
            ]);
        } catch (\Exception $th) {
            return response()->json(['status'=>'error','message'=>$th->getMessage()]);
        }
        
    }

    private function retain_earning_amount()
    {
        return DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'e.id', '=', 'ei.entry_id')
            ->join('pms.chart_of_accounts as coa', 'coa.id', '=', 'ei.chart_of_account_id')
            ->whereRaw('e.date >= ? AND e.date < ?', [$this->opening_date, $this->from_date])
            ->whereIn(DB::raw('LEFT(coa.code,1)'), ['4','5'])
            ->when(!empty($this->unit_id) && $this->unit_id != -1, function($q){
                $q->whereIn('e.unit_id', $this->unit_id);
            })
            ->selectRaw("
                SUM(
                    CASE 
                        WHEN LEFT(coa.code,1) = '4'
                        THEN CASE 
                                WHEN ei.debit_credit = 'C' THEN ei.amount
                                ELSE -ei.amount
                            END

                        WHEN LEFT(coa.code,1) = '5'
                        THEN CASE 
                                WHEN ei.debit_credit = 'D' THEN -ei.amount
                                ELSE ei.amount
                            END
                    END
                ) as retained_amount
            ")
            ->value('retained_amount');
    }

    private function opening_amount()
    {
        $coa_opening_balances = DB::table('pms.coa_opening_balances as cob')
            ->leftJoin('pms.chart_of_accounts as coa', 'cob.coa_id', 'coa.id')
            ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
                 'coa.id','coa.name','coa.code','cob.coa_id','coa.account_group_id','accg.name as account_group_name','accg.code as account_group_code',
                 DB::raw("LEFT(coa.code,1) as ledger_group_code"),
                DB::raw("SUM(CASE 
                WHEN LEFT(coa.code,1) = '1' AND cob.balance_type = 'D' THEN cob.amount
                WHEN LEFT(coa.code,1) = '2' AND cob.balance_type = 'C' THEN cob.amount
                WHEN LEFT(coa.code,1) = '3' AND cob.balance_type = 'C' THEN cob.amount
                WHEN LEFT(coa.code,1) = '4' AND cob.balance_type = 'C' THEN cob.amount
                WHEN LEFT(coa.code,1) = '5' AND cob.balance_type = 'D' THEN cob.amount 
                ELSE -cob.amount
                END) as opening_amount"),
                DB::raw("(CASE 
                WHEN LEFT(coa.code,1) = '1' THEN 'D'
                WHEN LEFT(coa.code,1) = '2' THEN 'C'
                WHEN LEFT(coa.code,1) = '3' THEN 'C'
                WHEN LEFT(coa.code,1) = '4' THEN 'C'
                WHEN LEFT(coa.code,1) = '5' THEN 'D' 
                END) as ledger_type")
            )
            ->when(!empty($this->unit_id) && $this->unit_id != -1, function($q){
                $q->whereIn('cob.unit_id', $this->unit_id);
            })
            ->where('cob.amount', '>', 0)
            ->groupBy('cob.coa_id')
            ->get();

        $dateRangeOpeningBalance = DB::table('pms.chart_of_accounts as coa')
        ->leftJoin('pms.account_groups as accg', 'accg.id', 'coa.account_group_id')
            ->select(
               'coa.id','coa.name','coa.code','coa.account_group_id','accg.name as account_group_name',
               'accg.code as account_group_code',
                DB::raw("LEFT(coa.code,1) as ledger_group_code"),
                DB::raw("CAST(ROUND(SUM(CASE 
                        WHEN LEFT(coa.code,1) = '1' AND ei.debit_credit = 'D' THEN ei.amount
                        WHEN LEFT(coa.code,1) = '2' AND ei.debit_credit = 'C' THEN ei.amount
                        WHEN LEFT(coa.code,1) = '3' AND ei.debit_credit = 'C' THEN ei.amount
                        WHEN LEFT(coa.code,1) = '4' THEN 0
                        WHEN LEFT(coa.code,1) = '5' THEN 0
                        ELSE -ei.amount
                    END), 2) AS DECIMAL(25,2)) as opening_amount"),
                DB::raw("(CASE 
                WHEN LEFT(coa.code,1) = '1' THEN 'D'
                WHEN LEFT(coa.code,1) = '2' THEN 'C'
                WHEN LEFT(coa.code,1) = '3' THEN 'C'
                WHEN LEFT(coa.code,1) = '4' THEN 'C'
                WHEN LEFT(coa.code,1) = '5' THEN 'D' 
                END) as ledger_type")
            )
            ->leftJoin('pms.entry_items as ei', 'coa.id', 'ei.chart_of_account_id')
            ->leftJoin('pms.entries as e','ei.entry_id', 'e.id')
            ->whereRaw('e.date >= ? AND e.date < ?', [$this->opening_date, $this->from_date])
            ->when(!empty($this->unit_id) && $this->unit_id != -1, function($q){
                $q->whereIn('e.unit_id', $this->unit_id);
            })
            ->groupBy('coa.id', 'coa.name', 'coa.code','coa.account_group_id','accg.name','accg.code')
            ->get();

        $rows = $coa_opening_balances->concat($dateRangeOpeningBalance);

        $opening_amount = $rows
            ->groupBy(function ($row) {
                return in_array($row->account_group_id, $this->group_id)
                    ? 'group_' . $row->account_group_id   
                    : 'coa_' . $row->id;     
                // return 'coa_' . $row->id;  
            })
            ->map(function ($items) {
                $first = $items->first();
                $isGrouped = in_array($first->account_group_id, $this->group_id);

                return (object) [
                    'coa_id' => $isGrouped ? $first->account_group_id : $first->id, 
                    'coa_code' => $isGrouped ? $first->account_group_code : $first->code, 
                    'coa_name' => $isGrouped ? $first->account_group_name : $first->name,
                    'account_group_id' => $first->account_group_id,
                    'gkey' => ($isGrouped ? $first->account_group_id : $first->id).'_'.($isGrouped ? $first->account_group_code : $first->code),
                    'opening_amount' => number_format($items->sum(function ($r) {
                        return (float) $r->opening_amount;
                    }),2,'.',''),

                    'ledger_type' => $first->ledger_type,
                    'ledger_group_code' => $first->ledger_group_code,
                ];
            })
            ->keyBy('gkey');
        // dd($opening_amount);
        return $opening_amount;
    }

    private function transactions()
    {
        $data = DB::table('pms.chart_of_accounts as coa')
        ->join('pms.account_groups as accg', 'accg.id', '=', 'coa.account_group_id')
        ->join('pms.entry_items as ei', 'coa.id', '=', 'ei.chart_of_account_id')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->select(
            'coa.id',
            'coa.name','coa.unit_id',
            'coa.code',
            'coa.account_group_id',
            'accg.name as account_group_name',
            'accg.code as account_group_code',
            DB::raw("LEFT(coa.code,1) as ledger_group_code"),
            DB::raw("
                CASE
                    WHEN LEFT(coa.code,1) = '1' THEN 'D'
                    WHEN LEFT(coa.code,1) = '2' THEN 'C'
                    WHEN LEFT(coa.code,1) = '3' THEN 'C'
                    WHEN LEFT(coa.code,1) = '4' THEN 'C'
                    WHEN LEFT(coa.code,1) = '5' THEN 'D'
                END as ledger_type
            "),
            DB::raw("SUM(CASE WHEN ei.debit_credit = 'D' THEN ei.amount ELSE 0 END) as debit_amount"),
            DB::raw("SUM(CASE WHEN ei.debit_credit = 'C' THEN ei.amount ELSE 0 END) as credit_amount")
        )
        ->where('coa.account_group_id',157)
        ->whereBetween('e.date', [$this->from_date, $this->to_date])
        ->when(!empty($this->unit_id) && $this->unit_id != -1, function ($q) {
            $q->whereIn('e.unit_id', (array) $this->unit_id)
            ->where(function ($x) {
                $x->whereNull('coa.unit_id')
                    ->orWhereIn('coa.unit_id', (array) $this->unit_id);
            });
        })
        ->groupBy(
            'coa.id',
            'coa.name',
            'coa.code',
            'coa.account_group_id',
            'accg.name',
            'accg.code'
        )
        ->get();
dd($data);
exit;

       $data->groupBy(function ($row) {
            // return in_array($row->account_group_id, $this->group_id)
            //     ? 'group_' . $row->account_group_id
            //     : 'coa_' . $row->id;
            return 'coa_' . $row->id;
        })
        ->map(function ($items) {
            $first = $items->first();
            $isGrouped = false;
            // $isGrouped = in_array($first->account_group_id, $this->group_id);

            $totalDebit = $items->sum(function ($r) {
                return (float) $r->debit_amount;
            });

            $totalCredit = $items->sum(function ($r) {
                return (float) $r->credit_amount;
            });

            return (object) [
                'coa_id' => $isGrouped ? $first->account_group_id : $first->id,
                'coa_name' => $isGrouped ? $first->account_group_name : $first->name,
                'coa_code' => $isGrouped ? $first->account_group_code : $first->code,
                'account_group_id' => $first->account_group_id,

                'gkey' => ($isGrouped ? $first->account_group_id : $first->id).'_'.($isGrouped ? $first->account_group_code : $first->code),

                'debit_amount' => $totalDebit,
                'credit_amount' => $totalCredit,

                'amount' => $totalDebit - $totalCredit, // optional net amount
                'ledger_type' => $first->ledger_type,
                'ledger_group_code' => $first->ledger_group_code,
            ];
        })
        ->keyBy('gkey');
// dd($data->sum('debit_amount'));
return $data;
    }
    private function getNetAmountByLedgerType($debit, $credit, $ledgerType)
    {
        $debit = (float) $debit;
        $credit = (float) $credit;

        if ($ledgerType === 'D') {
            return $debit - $credit;
        }

        return $credit - $debit;
    }
    private function splitDebitCredit($amount, $ledgerType)
    {
        $amount = (float) $amount;

        if ($amount == 0) {
            return [
                'debit' => 0,
                'credit' => 0,
            ];
        }

        if ($ledgerType === 'D') {
            return [
                'debit' => $amount > 0 ? abs($amount) : 0,
                'credit' => $amount < 0 ? abs($amount) : 0,
            ];
        }

        return [
            'debit' => $amount < 0 ? abs($amount) : 0,
            'credit' => $amount > 0 ? abs($amount) : 0,
        ];
    }


    public function report_data2(Request $request){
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

        $ret_earnings = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'e.id', '=', 'ei.entry_id')
            ->join('pms.chart_of_accounts as coa', 'coa.id', '=', 'ei.chart_of_account_id')
            ->whereRaw('e.date >= ? AND e.date < ?', ['2024-11-01', $startDate])
            ->whereIn(DB::raw('LEFT(coa.code,1)'), ['4','5'])
            ->when(!empty($unit_id) && !in_array(-1, $unit_id), function($q) use ($unit_id){
                $q->whereIn('e.unit_id', $unit_id);
            })
            ->selectRaw("
                SUM(
                    CASE 
                        WHEN LEFT(coa.code,1) = '4'
                        THEN CASE 
                                WHEN ei.debit_credit = 'C' THEN ei.amount
                                ELSE -ei.amount
                            END
                        WHEN LEFT(coa.code,1) = '5'
                        THEN CASE 
                                WHEN ei.debit_credit = 'D' THEN -ei.amount
                                ELSE ei.amount
                            END
                    END
                ) as retained_amount
            ")
            ->value('retained_amount');
        dd($ret_earnings);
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
