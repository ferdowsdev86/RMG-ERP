<?php

namespace App\Http\Controllers;

use DateTime;
use DatePeriod;
use DateInterval;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\Finance\LTLService;
use App\Services\Finance\FinanceService;
use App\Models\Production\DailyProduction;
use App\Exceptions\UserDisplayableException;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LTLInstallment;
use App\Models\PmsModels\Accounts\LTLMonthlyInterest;
use App\Models\PmsModels\Accounts\LTLMonthlyPrincipal;
use Exception;

class TestABCController extends Controller
{

    private function _test()
    {
        $rolls = DB::table('mbm_store_inventory.st_inventory as inv')
        ->join('mbm_store_inventory.st_inspection_fabric as f', 'inv.item_inspection_id', 'f.id')
        ->join('mr_order_entry as o', 'inv.order_id', 'o.order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('mr_material_color as c', 'inv.clr_id', 'c.clr_id')
        ->join('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
        ->join('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->join('mbm_store_inventory.st_inspection_fabric_child as ic', 'ic.inspection_fabric_id', 'f.id')
        ->join('mr_article as a', 'gid.art_id', 'a.id')
        ->join('mbm_store_inventory.po_roll as pr', 'f.id', 'pr.st_inspection_fabric_id')
        ->join('mr_purchase_order as po', 'pr.po_id', 'po.po_id')
        ->selectRaw("b.b_shortname,s.stl_no,o.order_code,inv.roll,c.clr_name,a.art_name,po.po_no,
            AVG(ic.avg_length) as length,
            AVG(ic.avg_width) as width,
            AVG(ic.shrinkage_length) as shrinkage_length,
            AVG(ic.shrinkage_width) as shrinkage_width")
        ->whereNotNull('ic.shrinkage_length')
        ->groupBy('inv.item_inspection_id')
        ->orderBy('inv.id', 'asc')
        // ->whereBetween('inv.id',[3504,9504])
        ->take(1000)
        ->get();
        header("Content-Type: application/xls");
        header("Content-Disposition: attachment; filename=fabric-rolls.xls");
        header("Pragma: no-cache");
        header("Expires: 0");
        $table = '<table border="1">
        <thead>
        <tr>
        <th>SL</th>
        <th>Buyer</th>
        <th>Style</th>
        <th>Order</th>
        <th>Article/th>
        <th>PO/th>
        <th>Roll No/th>
        <th>Color/th>
        <th>Length/th>
        <th>Width/th>
        <th>Shrinkage Length/th>
        <th>Shrinkage Widthth>
        </tr>
        </thead>
        <tbody>';
        foreach ($rolls as $key => $value) {
           $table .= "<tr>
           <td>".(++$key)."</td>
           <td>".$value->b_shortname."</td>
           <td>".$value->stl_no."</td>
           <td>".$value->order_code."</td>
           <td>".$value->art_name."</td>
           <td>".$value->po_no."</td>
           <td>".$value->roll."</td>
           <td>".$value->clr_name."</td>
           <td>".$value->length."</td>
           <td>".$value->width."</td>
           <td>".$value->shrinkage_length."</td>
           <td>".$value->shrinkage_width."</td>
           </tr>";
        }
        $table .= ' </tbody>
        </table>';
        echo $table;
        dd($rolls);
    }

    public function index()
    {
        return $this->_ltlCurrentMonthProvisionJournal();
    }

    private function _ltlCurrentMonthProvisionJournal()
    {
        DB::beginTransaction();
        try {
            $financeService = new FinanceService;
            $today = Carbon::now()->format('Y-m-d');
            $today = '2025-12-31';
            $todays = ['2022-02-28', '2022-03-31', '2022-04-30', '2022-05-09', '2022-05-31', '2022-06-30', '2022-07-31', 
                        '2022-08-07', '2022-08-31', '2022-09-30', '2022-10-31', '2022-11-05', '2022-11-30', '2022-12-31', 
                        '2023-01-31', '2023-02-03', '2023-02-28', '2023-03-31', '2023-04-30', '2023-05-04', '2023-05-31', 
                        '2023-06-30', '2023-07-31', '2023-08-02', '2023-08-31', '2023-09-30', '2023-10-31', '2023-11-30', 
                        '2023-12-31', '2024-01-29', '2024-01-31', '2024-02-29', '2024-03-31', '2024-04-28', '2024-04-30', 
                        '2024-05-31'];

            foreach($todays as $today) {
                $intetestInstallments = LTLMonthlyInterest::where('porvision_date', $today)
                                                        ->where('amount', '>', 0)
                                                        ->where('journal_master_id', NULL)
                                                        ->with('loan')->get();

                $intetestInstallments->map(function($intetestInstallment) use ($financeService) {
                    // dump($intetestInstallment->toArray());
                    $bank = BankAccount::with('chartOfAccount')->findOrFail($intetestInstallment->loan->bank_id);
                    $bank_loan_account =  DB::table('bank_coa as b')
                                            ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                            ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                            ->select('b.*','coa.name','coa.code')
                                            ->first();

                    if (is_null($bank_loan_account)) {
                        throw new UserDisplayableException("Bank COA not set up yet.");
                    }
                    
                    foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
                        if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                            throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
                        }
                    }

                    $rate = getExchangeRates($intetestInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                    $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                    $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                    $principal = number_format((int)$intetestInstallment->loan->principal * $exchangeRate,2,'.','');

                    $cost_center = $financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

                    $json_data = (object)[
                        'source_point' => 'LONG TERM LOAN',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'LOAN CODE','value'=> $intetestInstallment->loan->code],
                            ['key'=> 'BANK','value'=> $bank->bank_name],
                            ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                            ['key'=> 'INTEREST RATE','value'=> $intetestInstallment->loan->interest_rate],
                            ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
                            ['key'=> 'PROVISION NO','value'=> $intetestInstallment->provision_no],
                            ['key'=> 'PROVISION DATE','value'=> $intetestInstallment->porvision_date],
                            ['key'=> 'NUMBER OF DAYS','value'=> $intetestInstallment->number_of_days],
                            ['key'=> 'PROVISION TYPE','value'=> 'INTEREST PROVISION'],
                            ['key'=> 'PROVISION AMOUNT','value'=> $intetestInstallment->amount],
                            ['key'=> 'TOTAL QUARTER','value'=> $intetestInstallment->loan->total_quarter],
                            ['key'=> 'ONLY INTEREST QUARTER','value'=> $intetestInstallment->loan->grace_period_quarter],
                            ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $intetestInstallment->loan->interest_amount],
                            ['key'=> 'GRACE PERIOD','value'=> $intetestInstallment->loan->grace_period],
                            ['key'=> 'LOAN PERIOD','value'=> $intetestInstallment->loan->loan_period],
                            ['key'=> 'DRAW DATE','value'=> $intetestInstallment->loan->start_date],
                            ['key'=> 'MATURITY DATE','value'=> $intetestInstallment->loan->end_date],
                            ['key'=> 'CURRENCY','value'=> $intetestInstallment->loan->currency],
                        ],
                        'subject_id' => $intetestInstallment->id,
                        'subject_type' => 'ltl monthly interest provision'
                    ];

                    $loanCode = $intetestInstallment->loan->code;

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_interest_acc_id,
                        'debit' => $intetestInstallment->amount,
                        'credit' => 0,
                        'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                        'type' => 'ltl installment',
                        'source' => $intetestInstallment->id,
                    ]);
                    
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_interest_payable_acc_id,
                        'debit' => 0,
                        'credit' => $intetestInstallment->amount,
                        'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                        'type' => 'ltl installemtn',
                        'source' => $intetestInstallment->id
                    ]);

                    $x = $financeService->saveLedgerEntries(5, 
                                                                date('Y-m-d H:i:s',strtotime($intetestInstallment->loan->start_date)), 
                                                                1, 
                                                                '', 
                                                                "LTL :: Code-$loanCode Monthly Interest Provision | Provision No. $intetestInstallment->provision_no", 
                                                                $item_data,
                                                                $exchangeRateId, 
                                                                0, 
                                                                0, 
                                                                0, 
                                                                $cost_center ? $cost_center->id : null, 
                                                                $json_data);

                    $intetestInstallment->journal_master_id = $x['entry']->id;

                    $intetestInstallment->save();

                    Log::debug(print_r($x, true));

                    return $x;
                });

                $principalInstallments = LTLMonthlyPrincipal::where('porvision_date', $today)
                                                            ->where('amount', '>', 0)
                                                            ->where('journal_master_id', NULL)
                                                            ->with('loan')->get();

                $principalInstallments->map(function($principalInstallment) use ($financeService) {
                    $bank = BankAccount::with('chartOfAccount')->findOrFail($principalInstallment->loan->bank_id);
                    $bank_loan_account =  DB::table('bank_coa as b')
                                            ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                            ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                            ->select('b.*','coa.name','coa.code')
                                            ->first();

                    if (is_null($bank_loan_account)) {
                        throw new UserDisplayableException("Bank COA not set up yet.");
                    }
                    
                    foreach (['ltl_acc_id', 'ltl_interest_acc_id', 'ltl_interest_payable_acc_id'] as $o => $key) {
                        if (is_null(collect($bank_loan_account)->toArray()[$key]) || collect($bank_loan_account)->toArray()[$key] == '') {
                            throw new UserDisplayableException("Long term loan ledger account is not set up yet.");
                        }
                    }

                    $rate = getExchangeRates($principalInstallment->loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
                    $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
                    $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

                    $principal = number_format((int)$principalInstallment->loan->principal * $exchangeRate,2,'.','');

                    $cost_center = $financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

                    $json_data = (object)[
                        'source_point' => 'LONG TERM LOAN',
                        'show_json_data' => 1,
                        'details' => [
                            ['key'=> 'LOAN CODE','value'=> $principalInstallment->loan->code],
                            ['key'=> 'BANK','value'=> $bank->bank_name],
                            ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                            ['key'=> 'INTEREST RATE','value'=> $principalInstallment->loan->interest_rate],
                            ['key'=> 'PROVISION TYPE','value'=> 'MONTHLY'],
                            ['key'=> 'PROVISION NO','value'=> $principalInstallment->provision_no],
                            ['key'=> 'PROVISION DATE','value'=> $principalInstallment->porvision_date],
                            ['key'=> 'NUMBER OF DAYS','value'=> $principalInstallment->number_of_days],
                            ['key'=> 'PROVISION TYPE','value'=> 'PRINCIPAL PROVISION'],
                            ['key'=> 'PROVISION AMOUNT','value'=> $principalInstallment->amount],
                            ['key'=> 'TOTAL QUARTER','value'=> $principalInstallment->loan->total_quarter],
                            ['key'=> 'ONLY INTEREST QUARTER','value'=> $principalInstallment->loan->grace_period_quarter],
                            ['key'=> 'INITIAL TOTAL INTEREST AMOUNT','value'=> $principalInstallment->loan->interest_amount],
                            ['key'=> 'GRACE PERIOD','value'=> $principalInstallment->loan->grace_period],
                            ['key'=> 'LOAN PERIOD','value'=> $principalInstallment->loan->loan_period],
                            ['key'=> 'DRAW DATE','value'=> $principalInstallment->loan->start_date],
                            ['key'=> 'MATURITY DATE','value'=> $principalInstallment->loan->end_date],
                            ['key'=> 'CURRENCY','value'=> $principalInstallment->loan->currency],
                        ],
                        'subject_id' => $principalInstallment->id,
                        'subject_type' => 'ltl monthly interest provision'
                    ];

                    $loanCode = $principalInstallment->loan->code;

                    $item_data = [];
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                        'debit' => $principalInstallment->amount,
                        'credit' => 0,
                        'narration' => "LTL :: Code-$loanCode  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                        'type' => 'ltl installment',
                        'source' => $principalInstallment->id,
                    ]);
                    
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $bank_loan_account->ltl_acc_id,
                        'debit' => 0,
                        'credit' => $principalInstallment->amount,
                        'narration' => "LTL :: $loanCode @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                        'type' => 'ltl installemtn',
                        'source' => $principalInstallment->id
                    ]);

                    $x = $financeService->saveLedgerEntries(5, 
                                                                date('Y-m-d H:i:s',strtotime($principalInstallment->loan->start_date)), 
                                                                1, 
                                                                '', 
                                                                "LTL :: Code-$loanCode Monthly Principal Provision | Provision No. $principalInstallment->provision_no", 
                                                                $item_data,
                                                                $exchangeRateId, 
                                                                0, 
                                                                0, 
                                                                0, 
                                                                $cost_center ? $cost_center->id : null, 
                                                                $json_data);

                    $principalInstallment->journal_master_id = $x['entry']->id;

                    $principalInstallment->save();

                    Log::debug(print_r($x, true));

                    return $x;
                });
            }
            

            DB::commit();

            return response()->json(['message' => 'Provision created please check the log'], 200);
        } catch (Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
        
    }
    
    public function ltlMonthlySchedule()
    {
        $quarterlyInstallments = DB::table("pms.ltl_installments")->where('ltl_id', 20)->get();

        $insterestProvisions = [];
        $principalProvisions = [];
        
        $ltl = DB::table("pms.ltl")->select('id', 'start_date', 'end_date')->where('id', 20)->get()->first();
        
        $startDate = $ltl->start_date;
        $startDate = date('Y-m-d', strtotime($ltl->start_date.' +1 day'));
        $ltlId = $ltl->id;
        
        $provisionNo = 1;
        $quarterlyInstallments->map(function($installment) use (&$insterestProvisions, &$principalProvisions, &$startDate, &$provisionNo, $ltlId) {
            $_startDate = $startDate;
            
            $dates = [];
            $totalDaysInQuarter = 0;
            do {
                $monthEnd = Carbon::parse($_startDate)->endOfMonth()->gte(Carbon::parse($installment->installment_date)) 
                                ? Carbon::parse($installment->installment_date) 
                                : Carbon::parse($_startDate)->endOfMonth();

                $date1 = new DateTime(date('Y-m-d',strtotime($_startDate)));
                $date2 = new DateTime(date('Y-m-d',strtotime($monthEnd.' +1 day')));
                $days  = $date2->diff($date1)->format('%a');
                $totalDaysInQuarter += $days;
                // dump([
                //     'start_date' => $_startDate,
                //     'end_date' => $monthEnd->format('Y-m-d'),
                //     'days' => $days
                // ]);

                $perDayInterest = (float)$installment->interest / 90;
                $perDayPrincipal = (float)$installment->principal / 90;

                $insterestProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'amount' => $days * $perDayInterest,
                    'journal_master_id' => NULL
                ];

                $principalProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'amount' => $days * $perDayPrincipal,
                    'journal_master_id' => NULL
                ];

                $dates[] = $monthEnd->format('Y-m-d');
                $_startDate = $monthEnd->addDay()->format('Y-m-d');
                $provisionNo++;
            } while (Carbon::parse($_startDate)->lte(Carbon::parse($installment->installment_date)));
            
            $startDate = Carbon::parse($installment->installment_date)->addDay()->format('Y-m-d');
        });

        DB::table('pms.ltl_interest_provisions')->insert($insterestProvisions);
        DB::table('pms.ltl_principal_provisions')->insert($principalProvisions);

        // dd($insterestProvisions, $principalProvisions);
    }

    // public function index()
    // {
    //     $this->_test();
    //     dd('--');
    //     $dps = DB::table('daily_productions as dp')
    //         ->select('dp.id', 's.stl_no', 'o.order_code', 'p.po_no', 'c.clr_name')
    //         ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
    //         ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
    //         ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
    //         ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
    //         ->where('prod_unit_id', 2)
    //         ->where('prod_date', '2024-05-21')
    //         ->get()->toSQL();

    //     dd($dps);
    //     $dps->map(function($dp) {
    //         // dd($dp->clr_name);
    //         $x = DailyProduction::find($dp->id);
    //         $x->stl_no = $dp->stl_no;
    //         $x->order_code = $dp->order_code;
    //         $x->po_no = $dp->po_no;
    //         $x->clr_name = $dp->clr_name;
    //         $x->save();
    //         // DB::table('daily_productions')->where('id', $dp->id)->update([
    //         //     'stl_no' => $dp->stl_no,
    //         //     'order_code' => $dp->order_code,
    //         //     'po_no' => $dp->po_no,
    //         //     'clr_name' => $dp->clr_name
    //         // ]);
    //     });
    //     // dd($dps);
    // }

    // public function index()
    // {
    //     $results = DB::table('mbm_store_inventory.st_inspection_results')
    //                     ->where('st_inspection_id', '<>', 0)
    //                     ->limit(50)
    //                     ->get();

    //     $results->map(function($result) {
    //         $clrId = $result->clr_id;
    //         $inspectionId = $result->st_inspection_id;

    //         $arts1 = DB::table("mbm_store_inventory.st_inspection_fabric as f")
    //             ->select('gd.art_id', 'gd.clr_id')
    //             ->distinct()
    //             ->leftJoin("mbm_store_inventory.gate_in_details as gd", "gd.id", "f.gi_child_id")
    //             ->where('f.inspection_id', $inspectionId)
    //             ->where('f.reference_clr_id', $clrId)
    //             ->get();

    //         if ($arts1->count() > 0) {
    //             dump("finding color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         if ($arts1->count() == 0) {
    //             dump("missing color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         dump('By ART 1');

    //         dump($arts1);

    //         dump("--------------");
    //         dump('By ART 2');

    //         $arts = DB::table("mbm_store_inventory.st_inspection_master as m")
    //                     ->select('d.art_id', 'd.clr_id')
    //                     // ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'm.gi_id')
    //                     ->leftJoin('mbm_store_inventory.gate_in_details as d', 'd.gate_in_id', 'm.gi_id')
    //                     ->where('d.clr_id', $clrId)
    //                     ->where("m.id", $inspectionId)->get();

    //         if ($arts->count() > 0) {
    //             dump("finding color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         if ($arts->count() == 0) {
    //             dump("missing color: " . $clrId . " inspection: " . $inspectionId);
    //         }
    //         dump($arts);
    //     });

    //     dd($results);

        
    // }
}