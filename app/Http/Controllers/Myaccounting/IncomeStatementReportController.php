<?php

namespace App\Http\Controllers\Myaccounting;

use PDF;
use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PmsModels\ProfitLossReport;
use App\Models\PmsModels\MonthlyCommonSalary;
use App\Models\PmsModels\MonthlyLockedReport;

class IncomeStatementReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 3000);
    }

    public function index()
    {
        if(auth()->user()->canany(['Income Statement Report'])) {
            $data['title'] = 'Income Statement (Variance)';
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $newUnit = (object) ["hr_unit_id" => -2, "hr_unit_name" => "CUTTING EDGE WASH", "hr_unit_short_name" => "CEW"];
            array_splice($units, count($units) - 1, 0, [$newUnit]);
            $data['units']     = $units;
            $data['exchange_rate_view'] = auth()->user()->hasRole('Super Admin') || auth()->user()->can('Profit Loss Report Exchange Rate') ? true : false;
            return view('accounting.backend.pages.reports.income-statement.index', $data);
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    // public function report_data(Request $request)
    // {
    //     $requestedUnitId = $request->unit_id;
    //     $sub_unit_id = isset($request->sub_unit_id) ? $request->sub_unit_id : null;
    //     $startDate = $request->from_date;
    //     $endDate = $request->to_date;
    //     $currency = $request->currency ?? 'BDT';
    //     $show_ledger = $request->show_ledger ?? 'false';

    //     if ($requestedUnitId == -1) {
    //         // process all main units
    //         $unitLoop = [1,2,3,8,17];
    //     } elseif ($requestedUnitId == -2) {
    //         // process wash units
    //        $unitLoop = $sub_unit_id ? [$sub_unit_id] : [-2];
    //     } else {
    //         $unitLoop = [$requestedUnitId];
    //     }

    //     $perUnitResults = [];
    //     foreach ($unitLoop as $u) {
    //         if (in_array($u, [8, 17])) {
    //             $unitToPass = -2;
    //             $subUnitToPass = $u;   // 8 or 17 -> CEW1 or CEW2

    //         } elseif ($u === -2) {
    //             // combined wash (CEW1 + CEW2)
    //             $unitToPass = -2;
    //             $subUnitToPass = null;

    //         } else {
    //             // normal units (1,2,3,...)
    //             $unitToPass = $u;
    //             $subUnitToPass = null;
    //         }
    //         $unitResult = $this->generateUnitReport([
    //             'unit_id'      => $unitToPass,
    //             'sub_unit_id'  => $subUnitToPass,
    //             'from_date'    => $startDate,
    //             'to_date'      => $endDate,
    //             'currency'     => $currency,
    //             'show_ledger'  => $show_ledger,
    //             'pdf'          => null
    //         ]);
    //         $perUnitResults[$u] = $unitResult;
    //     }

    //     if (count($perUnitResults) == 1) {
    //         dd($perUnitResults);
    //         return response()->json(reset($perUnitResults));
    //     }
    //     $merged = [
    //         'months' => [],
    //         'result' => [],
    //         'expense_ledger_data' => [],
    //         'unit_id' => $requestedUnitId,
    //         'sub_unit_id' => $sub_unit_id,
    //         'month_year' => date('M-y',strtotime($endDate)),
    //         'month' => date('M',strtotime($endDate)),
    //         'year' => date('Y',strtotime($endDate)),
    //         'generated_at' => date('d F, Y h:i: A'),
    //         'generated_by' => ucwords(strtolower(auth()->user()->name)),
    //         'currency' => $currency,
    //         'per_unit' => $perUnitResults,
    //     ];

    //     // Use the months array from the first unit as canonical months (all units ran the same start/end, so it should match)
    //     $firstUnit = reset($perUnitResults);
    //     $merged['months'] = $firstUnit['months'] ?? [];

    //     // Helper to merge two associative numeric-month maps: sum values per month.
    //     $mergeMonthMaps = function (&$target, $toAdd) {
    //         foreach ($toAdd as $month => $val) {
    //             $target[$month] = ($target[$month] ?? 0) + (float) $val;
    //         }
    //     };

    //     // Sections to merge inside 'result'
    //     $sections = ['production_data','sales_qty_data','sales_value_data','cogs_data','operating_expense_data','other_income_data','other_expense_data','depreciation_expense_data'];

    //     // initialize merged section structure based on the first unit's structure
    //     foreach ($sections as $section) {
    //         $merged['result'][$section] = [
    //             'ledgers' => [],
    //             'months' => [],
    //             'total_amount' => 0
    //         ];
    //     }

    //     // Iterate each unit and accumulate
    //     foreach ($perUnitResults as $uid => $r) {
    //         foreach ($sections as $section) {
    //             if (!isset($r['result'][$section])) {
    //                 continue;
    //             }
    //             $sec = $r['result'][$section];

    //             // Merge top-level months sums
    //             $mergeMonthMaps($merged['result'][$section]['months'], $sec['months'] ?? []);

    //             // Add totals
    //             $merged['result'][$section]['total_amount'] = ($merged['result'][$section]['total_amount'] ?? 0) + ($sec['total_amount'] ?? 0);

    //             // Merge ledgers: if ledger id exists sum months & total_amount, else copy
    //             foreach ($sec['ledgers'] as $ledgerKey => $ledgerData) {
    //                 // keep ledgers keyed by ledgerKey OR by composite "<unit>_<ledgerKey>" if you want to keep separate.
    //                 // Here we aggregate by ledgerKey (sum across units). If ledger IDs collide but represent different units,
    //                 // consider changing key to "{$uid}_{$ledgerKey}".
    //                 if (!isset($merged['result'][$section]['ledgers'][$ledgerKey])) {
    //                     $merged['result'][$section]['ledgers'][$ledgerKey] = [
    //                         'id' => $ledgerData['id'] ?? $ledgerKey,
    //                         'name' => $ledgerData['name'] ?? '',
    //                         'code' => $ledgerData['code'] ?? '',
    //                         'months' => [],
    //                         'total_amount' => 0
    //                     ];
    //                 }
    //                 // merge months into ledger
    //                 foreach ($ledgerData['months'] as $m => $v) {
    //                     $merged['result'][$section]['ledgers'][$ledgerKey]['months'][$m] = ($merged['result'][$section]['ledgers'][$ledgerKey]['months'][$m] ?? 0) + (float)$v;
    //                 }
    //                 $merged['result'][$section]['ledgers'][$ledgerKey]['total_amount'] += ($ledgerData['total_amount'] ?? 0);
    //             }
    //         }

    //         // Merge expense_ledger_data (incomeGroups) similarly by group name
    //         if (isset($r['expense_ledger_data'])) {
    //             foreach ($r['expense_ledger_data'] as $gKey => $gData) {
    //                 if (!isset($merged['expense_ledger_data'][$gKey])) {
    //                     // initialize
    //                     $merged['expense_ledger_data'][$gKey] = [
    //                         'id' => $gData['id'] ?? null,
    //                         'name' => $gData['name'] ?? '',
    //                         'key' => $gData['key'] ?? $gKey,
    //                         'ledgers' => [],
    //                         'months' => [],
    //                         'total_expense' => 0,
    //                         'expand' => $gData['expand'] ?? false,
    //                     ];
    //                 }
    //                 // merge group months
    //                 $mergeMonthMaps($merged['expense_ledger_data'][$gKey]['months'], $gData['months'] ?? []);
    //                 $merged['expense_ledger_data'][$gKey]['total_expense'] += ($gData['total_expense'] ?? 0);

    //                 // merge individual ledgers
    //                 foreach ($gData['ledgers'] as $lgId => $lg) {
    //                     if (!isset($merged['expense_ledger_data'][$gKey]['ledgers'][$lgId])) {
    //                         $merged['expense_ledger_data'][$gKey]['ledgers'][$lgId] = [
    //                             'id' => $lg['id'] ?? $lgId,
    //                             'name' => $lg['name'] ?? '',
    //                             'code' => $lg['code'] ?? '',
    //                             'account_group_id' => $lg['account_group_id'] ?? null,
    //                             'months' => [],
    //                             'total_expense' => 0
    //                         ];
    //                     }
    //                     foreach ($lg['months'] as $m => $v) {
    //                         $merged['expense_ledger_data'][$gKey]['ledgers'][$lgId]['months'][$m] = ($merged['expense_ledger_data'][$gKey]['ledgers'][$lgId]['months'][$m] ?? 0) + (float)$v;
    //                     }
    //                     $merged['expense_ledger_data'][$gKey]['ledgers'][$lgId]['total_expense'] += ($lg['total_expense'] ?? 0);
    //                 }
    //             }
    //         }
    //     }

    //     // Final formatting: convert ledgers objects to arrays (index preserved by key)
    //     // (Your front-end looks up by keys, so keep keys as-is)
    //     $merged['result'] = $merged['result'];
    //     $merged['expense_ledger_data'] = $merged['expense_ledger_data'];
    //     dd($merged);
    //     return response()->json($merged);
    // }

    public function report_data(Request $request)
    {
        $requestedUnitId = $request->unit_id;
        $sub_unit_id = isset($request->sub_unit_id) ? $request->sub_unit_id : null;
        $startDate = $request->from_date;
        $endDate = $request->to_date;
        $currency = $request->currency ?? 'BDT';
        $show_ledger = $request->show_ledger ?? 'false';
        $report_type = $request->report_type ?? 2;

        
        $report_name = '';
        // Determine which units to loop depending on report_type & requestedUnitId
        if ($report_type == 1) {
            // report_type 1: ALWAYS combined for all units (1,2,3,8,17)
            $unitLoop = [1,2,3,8,17];
            $forceReturnCombinedOnly = true;
            $report_name = 'income_statement_group_report';
        } else { // report_type == 2 (default)
            $forceReturnCombinedOnly = false;
            if ($requestedUnitId == -1) {
                // process all main units
                $unitLoop = [1,2,3,8,17];
                $report_name = 'income_statement_all_unit_report';
            } elseif ($requestedUnitId == -2) {
                // process wash units: if sub unit passed, process specific sub unit; else handle combined -2
                $unitLoop = $sub_unit_id ? [$sub_unit_id] : [-2];
                $report_name = 'income_statement_unit_month_wise_report';
            } else {
                $unitLoop = [$requestedUnitId];
                $report_name = 'income_statement_unit_month_wise_report';
            }
        }

        $report_key = $report_name."_".$requestedUnitId."_".$sub_unit_id."_".date('M-Y',strtotime($endDate))."_".$request->currency;
        // $lockedData = MonthlyLockedReport::where('report_key',$report_key)->first();
        // if($lockedData && !isset($request->net_profit))
        // {
        //     $data = $lockedData->report_data;
        //     $data['generated_at']           = date('d F, Y h:i: A');
        //     $data['generated_by']           = auth()->user()->name;
            
        //     return response()->json($data);
        // }
        $perUnitResults = [];
        foreach ($unitLoop as $u) {
            if (in_array($u, [8, 17])) {
                // when looping explicit wash sub-units, pass unit_id = -2 and sub_unit_id = 8/17
                $unitToPass = -2;
                $subUnitToPass = $u;
            } elseif ($u === -2) {
                // combined wash (CEW1 + CEW2)
                $unitToPass = -2;
                $subUnitToPass = null;
            } else {
                // normal units (1,2,3,...)
                $unitToPass = $u;
                $subUnitToPass = null;
            }

            $unitResult = $this->generateUnitReport([
                'unit_id'      => $unitToPass,
                'sub_unit_id'  => $subUnitToPass,
                'from_date'    => $startDate,
                'to_date'      => $endDate,
                'currency'     => $currency,
                'show_ledger'  => $show_ledger,
                'report_type'  => $report_type
            ]);

            $perUnitResults[$u] = $unitResult;
        }

        // If report_type == 1: build combined and return only combined (no per_unit)
        if ($report_type == 1) {
            // Build merged combined from perUnitResults (same merge logic used below)
            $merged = $this->mergePerUnitResults($perUnitResults, $requestedUnitId, $sub_unit_id, $endDate, $currency, $report_type);
            // if(!MonthlyLockedReport::where('report_key',$report_key)->exists())
            // {
            //     MonthlyLockedReport::create([
            //         'report_key' => $report_key, 
            //         'currency' => $currency ,
            //         'month_year' => date('M-Y',strtotime($endDate)), 
            //         'report_data' => $merged, 
            //         'created_by'  => auth()->user()->id, 
            //     ]);
            // }
            return response()->json($merged);
        }

        // For report_type == 2:
        // If only one unit requested (perUnitResults size == 1) return that single unit result (original behaviour)
        if (count($perUnitResults) == 1) {
            // if(!MonthlyLockedReport::where('report_key',$report_key)->exists())
            // {
            //     MonthlyLockedReport::create([
            //         'report_key' => $report_key, 
            //         'currency' => $currency ,
            //         'month_year' => date('M-Y',strtotime($endDate)), 
            //         'report_data' => reset($perUnitResults), 
            //         'created_by'  => auth()->user()->id, 
            //     ]);
            // }
            return response()->json(reset($perUnitResults));
        }

        // Otherwise (multiple unit results) produce combined + per_unit
        $merged = $this->mergePerUnitResults($perUnitResults, $requestedUnitId, $sub_unit_id, $endDate, $currency, $report_type);
        if(isset($request->net_profit))
        {
            return [
                'combined' => $merged,
                'per_unit' => $perUnitResults
            ];
        }
        $result = [
            'combined' => $merged,
            'per_unit' => $perUnitResults,
            'date_range' => date('M-Y',strtotime($startDate)).' To '.date('M-Y',strtotime($endDate)),
            'units' => ['1' => 'MBM','2'=>'CEIL','3'=>'AQL','8'=>'CEW-1','17'=>'CEW-2'],
            'currency'     => $currency,
            'report_type'     => $report_type,
            'unit_id'     => $requestedUnitId,
        ];
        
        // if(!MonthlyLockedReport::where('report_key',$report_key)->exists())
        // {
        //     MonthlyLockedReport::create([
        //         'report_key' => $report_key, 
        //         'currency' => $currency ,
        //         'month_year' => date('M-Y',strtotime($endDate)), 
        //         'report_data' => $result, 
        //         'created_by'  => auth()->user()->id, 
        //     ]);
        // }
        return response()->json($result);
    }

    private function mergePerUnitResults(array $perUnitResults, $requestedUnitId, $sub_unit_id, $endDate, $currency, $report_type)
    {
        $merged = [
            'months' => [],
            'result' => [],
            'expense_ledger_data' => [],
            'unit_id' => $requestedUnitId,
            'sub_unit_id' => $sub_unit_id,
            'month_year' => date('M-y',strtotime($endDate)),
            'month' => date('M',strtotime($endDate)),
            'year' => date('Y',strtotime($endDate)),
            'generated_at' => date('d F, Y h:i: A'),
            'generated_by' => ucwords(strtolower(auth()->user()->name)),
            'currency' => $currency,
            'per_unit' => $perUnitResults,
            'report_type' => $report_type,
        ];

        $firstUnit = reset($perUnitResults);
        $merged['months'] = $firstUnit['months'] ?? [];

        $mergeMonthMaps = function (&$target, $toAdd) {
            foreach ($toAdd as $month => $val) {
                $target[$month] = ($target[$month] ?? 0) + (float) $val;
            }
        };

        // sections and which one uses qty instead of amount
        $sections = [
            'production_data' => 'qty',
            'sales_qty_data' => 'qty',
            'sales_value_data' => 'amount',
            'cogs_data' => 'amount',
            'operating_expense_data' => 'amount',
            'other_income_data' => 'amount',
            'other_expense_data' => 'amount',
            'depreciation_expense_data' => 'amount'
        ];

        // initialize merged section structure based on section type
        foreach ($sections as $section => $type) {
            if ($type === 'qty') {
                $merged['result'][$section] = [
                    'ledgers' => [],
                    'months' => [],
                    'total_qty' => 0
                ];
            } else {
                $merged['result'][$section] = [
                    'ledgers' => [],
                    'months' => [],
                    'total_amount' => 0
                ];
            }
        }

        foreach ($perUnitResults as $uid => $r) {
            foreach ($sections as $section => $type) {
                if (!isset($r['result'][$section])) continue;
                $sec = $r['result'][$section];

                // Merge top-level months sums
                $mergeMonthMaps($merged['result'][$section]['months'], $sec['months'] ?? []);

                // Add totals (qty or amount)
                if ($type === 'qty') {
                    $merged['result'][$section]['total_qty'] = ($merged['result'][$section]['total_qty'] ?? 0) + ($sec['total_qty'] ?? 0);
                } else {
                    $merged['result'][$section]['total_amount'] = ($merged['result'][$section]['total_amount'] ?? 0) + ($sec['total_amount'] ?? 0);
                }

                // Merge ledgers: respect ledger-level total key (total_qty or total_amount)
                foreach ($sec['ledgers'] as $ledgerKey => $ledgerData) {
                    // Determine ledger-level total key for this section
                    $ledgerTotalKey = ($type === 'qty') ? 'total_qty' : 'total_amount';

                    if (!isset($merged['result'][$section]['ledgers'][$ledgerKey])) {
                        $merged['result'][$section]['ledgers'][$ledgerKey] = [
                            'id' => $ledgerData['id'] ?? $ledgerKey,
                            'name' => $ledgerData['name'] ?? '',
                            'code' => $ledgerData['code'] ?? '',
                            'months' => [],
                            $ledgerTotalKey => 0
                        ];
                    }

                    // merge months into ledger
                    foreach ($ledgerData['months'] as $m => $v) {
                        $merged['result'][$section]['ledgers'][$ledgerKey]['months'][$m] =
                            ($merged['result'][$section]['ledgers'][$ledgerKey]['months'][$m] ?? 0) + (float)$v;
                    }

                    // add ledger total (qty or amount)
                    $merged['result'][$section]['ledgers'][$ledgerKey][$ledgerTotalKey] += ($ledgerData[$ledgerTotalKey] ?? 0);
                }
            }

            // Merge expense_ledger_data (incomeGroups) similarly by group name
            if (isset($r['expense_ledger_data'])) {
                foreach ($r['expense_ledger_data'] as $gKey => $gData) {
                    if (!isset($merged['expense_ledger_data'][$gKey])) {
                        // initialize
                        $merged['expense_ledger_data'][$gKey] = [
                            'id' => $gData['id'] ?? null,
                            'name' => $gData['name'] ?? '',
                            'key' => $gData['key'] ?? $gKey,
                            'ledgers' => [],
                            'months' => [],
                            'total_expense' => 0,
                            'expand' => $gData['expand'] ?? false,
                        ];
                    }
                    // merge group months
                    $mergeMonthMaps($merged['expense_ledger_data'][$gKey]['months'], $gData['months'] ?? []);
                    $merged['expense_ledger_data'][$gKey]['total_expense'] += ($gData['total_expense'] ?? 0);

                    // merge individual ledgers
                    foreach ($gData['ledgers'] as $lgId => $lg) {
                        if (!isset($merged['expense_ledger_data'][$gKey]['ledgers'][$lgId])) {
                            $merged['expense_ledger_data'][$gKey]['ledgers'][$lgId] = [
                                'id' => $lg['id'] ?? $lgId,
                                'name' => $lg['name'] ?? '',
                                'code' => $lg['code'] ?? '',
                                'account_group_id' => $lg['account_group_id'] ?? null,
                                'months' => [],
                                'total_expense' => 0
                            ];
                        }
                        foreach ($lg['months'] as $m => $v) {
                            $merged['expense_ledger_data'][$gKey]['ledgers'][$lgId]['months'][$m] =
                                ($merged['expense_ledger_data'][$gKey]['ledgers'][$lgId]['months'][$m] ?? 0) + (float)$v;
                        }
                        $merged['expense_ledger_data'][$gKey]['ledgers'][$lgId]['total_expense'] += ($lg['total_expense'] ?? 0);
                    }
                }
            }
        }

        return $merged;
    }


    private function generateUnitReport(array $opts)
    {
        // Extract options with defaults
        $unit_id = $opts['unit_id'] ?? null;
        $sub_unit_id = $opts['sub_unit_id'] ?? null;
        $startDate = $opts['from_date'] ?? null;
        $endDate = $opts['to_date'] ?? null;
        $currency = $opts['currency'] ?? 'BDT';
        $show_ledger = $opts['show_ledger'] ?? 'false';
        $report_type = $opts['report_type'] ?? null;

        // ---------------------------
        // BEGIN: Original logic copied and parameterized
        // NOTE: I copied your original report_data body here and replaced occurrences of
        // $request->... with the local variables above where relevant (currency/show_ledger/pdf).
        // For clarity I kept comments and structure as before.
        // ---------------------------

        $default_coa = accountDefaultSettings();

        // keep variables consistent with original method naming
        $unit_id_param            = $unit_id;
        $sub_unit_id_param        = $sub_unit_id;
        $startDate_param          = $startDate;
        $endDate_param = $endDate;

        if($startDate_param >= date('Y-01-01') && $endDate_param <= date('Y-06-30'))
        {
            $endDate_param = date('Y-06-30');
        }

        #40102=Sales (Local),40103=Deemed Export,40104=Subcontract Income- (Sewing),40105=Subcontract Income- (Wash),40106=Indenting Commission (Income),40107=Lab Test (Income),40108=Printing Income,40109=Embroidery Income,40111=Revenue (Rhinestone Work),40112=Revenue (Printing),40113=Revenue Export (Ex Factory)
        $revenue_coa_code   = [40113,40102,40103,40104,40105,40106,40107,40108,40109,40111,40112,40115,40116];//40110 will show next
        #5010101=Direct materials consumed- Fabric,5010104=COGS manual charges,5010105=Direct Materials Consumed- Accessories,5010106=Direct materials consumed-Value Added Cost,5010107=Direct materials consumed- Wash Cost
        $cost_coa_code      = [5010101,5010104,5010105,5010106,5010107];
        $wash_unit_ids      = [8,17];//8=CEW1,17=CEW2

        $wash_revenue = [
            '40105' => [
                'Jan-25' => [
                    '8' => 51835,
                    '17' => 95817,
                ],
                'Feb-25' => [
                    '8' => 33293,
                    '17' => 85147,
                ]
            ],
            '40111' => [
                'Jan-25' => [
                    '8' => 103596,
                    '17' => 69024,
                ]
            ],
        ];

        $income_library_data = $this->income_data_library($startDate_param,$endDate_param);

        $production_data = [
            'ledgers' => [
                'production_in_house_own_products' => [
                    'name' => 'Production In-house - Own Products',
                    'months' => [],
                    'total_qty' => 0
                ],
                'production_in_house_sub_con_products' => [
                    'name' => 'Production In-house - Sub-Con Products',
                    'months' => [],
                    'total_qty' => 0
                ],
                'production_out_side_own_products' => [
                    'name' => 'Production Out-side - Own Products',
                    'months' => [],
                    'total_qty' => 0
                ],
            ],
            'months' => [],
            'total_qty' => 0
        ];

        $sales_qty_data = [
            'ledgers' => [
                'sales_in_unit_own_products' => [
                    'name' => 'Sales In Unit Own Products',
                    'months' => [],
                    'total_qty' => 0
                ],
                'sales_in_unit_sub_con_products' => [
                    'name' => 'SALES In Unit Sub-Con Products',
                    'months' => [],
                    'total_qty' => 0
                ]
            ],
            'months' => [],
            'total_qty' => 0
        ];
        $depreciation_expense_data = [
            'ledgers' => [
                'manufacturing_depreciation' => [
                    'name' => 'Manufacturing Depreciation',
                    'months' => [],
                    'total_amount' => 0
                ],
                'operating_depreciation' => [
                    'name' => 'Operating Depreciation',
                    'months' => [],
                    'total_amount' => 0
                ]
            ],
            'months' => [],
            'total_amount' => 0
        ];

        $export_freight_insurance_charge_unit_ratio = [
            1=> 0.6,
            2=> 0.4
        ];

        $month_year_rates = DB::table('pms.monthly_dollar_rates')
            ->whereBetween(
                DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"),
                [$startDate_param, $endDate_param]
            )
            ->orderBy(DB::raw("STR_TO_DATE(CONCAT(year, '-', month, '-01'), '%Y-%b-%d')"))
            ->pluck('rate', DB::raw("CONCAT(month, '-', year) AS month_year"))
            ->toArray();

        $months = [];
        $current_date = $startDate_param;
        while (strtotime($current_date) <= strtotime($endDate_param)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('M-y',strtotime($start_of_month));
            $month_name = date('F',strtotime($start_of_month));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $month_name,
                'rate' => $currency == 'USD' ? ($month_year_rates[date('M-Y',strtotime($start_of_month))] ?? 0)  : 1
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        #501010311=Bank Charge Import,501010321=Insurance Premium (Import),501010338=Clearing Expenses,501010349=Courier Charge (Import),501010341=Freight Charge Import,5020204=Bank Charge Export,5020214=Courier Charge (Export),5020215=Forwarding Expenses
        $other_charges_ledger_codes = [501010311,5020204,501010349,5020214,501010321,501010341,501010338,5020215];

        list($unit_pct_ratio,$unit_mkt_pct_ratio,$foreign_employee_ids,$common_mkt_employee_ids,
            $commonLocationIds,$excludeEmployeeIds,$hr_common_monthly_salary,$hr_mkt_monthly_salary,
            $common_transactions,$fcl2_transactions,$foreign_employee_salary,$bank_charge_transaction,$other_charge_transactions,
            $export_freight_insurance_charge_transactions,$other_charges_unit_ratio,$wash_salary,
            $marketing_salary_data_from_library,$foreign_cash_payment,$mgmt_salaries,$profit_loss_report_custom_data ) = [
             [],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[],[]
        ];

        $common_cost_centers = DB::table('pms.cost_centres')->whereNull('account_group_id')->pluck('id')->toArray();

        $incomeStatementGroups = DB::table('pms.income_statement_groups')->where("status",1)->select('id','name')->orderBy('serial','asc')->get();

        $exceptFinancialGroupChartOfAccounts = DB::table('pms.chart_of_accounts')
            ->whereIn('inc_st_group_id',$incomeStatementGroups->pluck('id')->all())
            ->select('id','code','name','inc_st_group_id','account_group_id')
            ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param) {
                $query->where(function($q) use ($unit_id_param) {
                    $q->whereNull('unit_id')
                    ->orWhere('unit_id', $unit_id_param);
                });
            })
            ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($wash_unit_ids) {
                $query->where(function($q) use ($wash_unit_ids) {
                    $q->whereNull('unit_id')
                    ->orWhereIn('unit_id', $wash_unit_ids);
                });
            })
            ->orderBy('code','asc')
            ->get()
            ->keyBy('id');

        $ledgerIds = $exceptFinancialGroupChartOfAccounts->pluck('id')->all();

        $financialGroups = DB::table('pms.account_groups')
            ->where('parent_id',166)//ID 166 is Financial Expense Group From Account Group Table
            ->select('id','code','name','inc_st_group_id','parent_id as account_group_id')
            ->orderBy('code','asc')
            ->get()
            ->keyBy('id');
        $financialGroupIds = $financialGroups->pluck('id')->all();
        $ledgersIncomeStatementGroupWise = collect($exceptFinancialGroupChartOfAccounts)->merge($financialGroups)->values()->groupBy('inc_st_group_id')->toArray();

        $transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
               COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $ledgerIds)
            ->whereBetween('e.date', [$startDate_param, $endDate_param])
             ->where('e.unit_id','<>',21)
            ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param,$common_cost_centers) {
                $query->where('e.unit_id', $unit_id_param)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
            })
            ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($wash_unit_ids,$common_cost_centers) {
                $query->whereIn('e.unit_id', $wash_unit_ids)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $cashIncentive = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
               COALESCE(ROUND(SUM(IF(ei.debit_credit = 'C', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->where('ei.chart_of_account_id', 936)
            ->whereBetween('e.date', [$startDate_param, $endDate_param])
            ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param,$common_cost_centers) {
                $query->where('e.unit_id', $unit_id_param)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
            })
            ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($wash_unit_ids,$common_cost_centers) {
                $query->whereIn('e.unit_id', $wash_unit_ids)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $bank_charge_transaction = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->join('pms.chart_of_accounts as c', 'ei.chart_of_account_id', '=', 'c.id')
        ->selectRaw("
            DATE_FORMAT(e.date, '%b-%y') as month,c.account_group_id,CONCAT_WS('-',c.account_group_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
            COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
        ")
        ->where('e.unit_id','<>',21)
        ->whereIn('c.account_group_id', [191,205,219,190,206])
        ->whereNotIn('c.code',$other_charges_ledger_codes)
        ->whereBetween('e.date', [$startDate_param, $endDate_param])
        ->groupByRaw("c.account_group_id,DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy('group_key');

        $interestIncome = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->join('pms.chart_of_accounts as c', 'ei.chart_of_account_id', '=', 'c.id')
        ->selectRaw("
            DATE_FORMAT(e.date, '%b-%y') as month,c.account_group_id,CONCAT_WS('-',c.account_group_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
            COALESCE(ROUND(SUM(IF(ei.debit_credit = 'C', ei.amount, -ei.amount)), 0), 0) as amount
        ")
         ->where('e.unit_id','<>',21)
        ->whereIn('c.account_group_id', [214])
        ->whereNotIn('c.code',$other_charges_ledger_codes)
        ->whereBetween('e.date', [$startDate_param, $endDate_param])
        ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param,$common_cost_centers) {
            $query->where('e.unit_id', $unit_id_param)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
        })
        ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($wash_unit_ids,$common_cost_centers) {
            $query->whereIn('e.unit_id', $wash_unit_ids)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
        })
        ->groupByRaw("c.account_group_id,DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy('group_key');

        $other_financial_expense_transaction = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->join('pms.chart_of_accounts as c', 'ei.chart_of_account_id', '=', 'c.id')
        ->selectRaw("
            DATE_FORMAT(e.date, '%b-%y') as month,c.account_group_id,CONCAT_WS('-',c.account_group_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
            COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
        ")
        ->whereIn('c.account_group_id', array_diff($financialGroupIds,[191,205,219,190,206]))
        ->whereNotIn('c.code',$other_charges_ledger_codes)
        ->whereBetween('e.date', [$startDate_param, $endDate_param])
         ->where('e.unit_id','<>',21)
        ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param,$common_cost_centers) {
            $query->where('e.unit_id', $unit_id_param)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
        })
        ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($wash_unit_ids,$common_cost_centers) {
            $query->whereIn('e.unit_id', $wash_unit_ids)->whereNotIn('ei.cost_centre_id', $common_cost_centers);
        })
        ->groupByRaw("c.account_group_id,DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy('group_key');

        $interestExpenseTransaction = [];
        if($unit_id_param == -2)
        {
            $interestExpenseTransaction = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->join('pms.chart_of_accounts as c', 'ei.chart_of_account_id', '=', 'c.id')
            ->selectRaw("
                DATE_FORMAT(e.date, '%b-%y') as month,c.account_group_id,CONCAT_WS('-',c.account_group_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('c.account_group_id', [167,193,194])
            ->whereNotIn('c.code',$other_charges_ledger_codes)
            ->whereBetween('e.date', [$startDate_param, $endDate_param])
            ->where('e.unit_id',2)
            ->groupByRaw("c.account_group_id,DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy('group_key');
        }

        $other_charge_transactions = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->join('pms.chart_of_accounts as c', 'ei.chart_of_account_id', '=', 'c.id')
        ->selectRaw("
            CASE
                WHEN ei.chart_of_account_id = 530 AND e.date >= '2025-05-01' THEN 317
                ELSE ei.chart_of_account_id
            END as id,
            DATE_FORMAT(e.date, '%b-%y') as month,
            COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
        ")
        ->whereIn('c.code',array_merge($other_charges_ledger_codes,['102010103']))//530=L/C commission & charges merge with 317=Bank Charge Import
            ->whereIn('e.unit_id', [1, 2, 3])
        ->whereBetween('e.date', [$startDate_param, $endDate_param])
        ->groupByRaw("
            CASE
                WHEN ei.chart_of_account_id = 530 AND e.date >= '2025-05-01' THEN 317
                ELSE ei.chart_of_account_id
            END,
            DATE_FORMAT(e.date, '%b-%y')
        ")
        ->get()
        ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        if(!empty($unit_id_param) && $unit_id_param != -1)
        {
            $unit_pct_ratio = DB::table('pms.unit_wise_salary_ratio')->selectRaw("ratio_pct/100 as pct, CASE WHEN unit_id IN (8,17) THEN -2 ELSE unit_id END as unit_id")->get()->pluck('pct','unit_id')->toArray();
            $unit_mkt_pct_ratio = DB::table('pms.unit_wise_mkt_team_salary_ratio')->selectRaw("ratio_pct/100 as pct, unit_id")->get()->pluck('pct','unit_id')->toArray();
            $foreign_employee_ids = DB::table('hr_as_basic_info')->where('foreign_local', 'F')->pluck('associate_id')->toArray();
            $common_mkt_employee_ids = DB::table('hr_as_basic_info')->where('mkt_team_common_group', 1)->pluck('associate_id')->toArray();
            $commonLocationIds = DB::table('hr_location')->where('common_salary_status', 1)->pluck('hr_location_id')->toArray();
            $excludeEmployeeIds = array_merge($foreign_employee_ids, $common_mkt_employee_ids);
            $hr_common_monthly_salary = $this->common_employee_salary($excludeEmployeeIds,$startDate_param, $endDate_param,$commonLocationIds);
            $hr_mkt_monthly_salary = $this->mkt_employee_salary($startDate_param, $endDate_param,$common_mkt_employee_ids);
            $marketing_salary_data_from_library = $this->marketing_salary_data_from_library($startDate_param, $endDate_param);

            $common_transactions = DB::table('pms.entry_items as ei')
                ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
                ->leftJoin('pms.cost_centres as cc', 'ei.cost_centre_id', '=', 'cc.id')
                ->selectRaw("
                    ei.chart_of_account_id as id,
                    DATE_FORMAT(e.date, '%b-%y') as month,
                    COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
                ")
                ->whereIn('ei.chart_of_account_id', $ledgerIds)
                ->whereIn('ei.cost_centre_id', $common_cost_centers)
                ->whereBetween('e.date', [$startDate_param, $endDate_param])
                ->whereNotIn('ei.unit_id', [10,21])
                ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
                ->get()
                ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

            $fcl2_transactions = DB::table('pms.entry_items as ei')
                ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
                ->selectRaw("
                    ei.chart_of_account_id as id,
                    DATE_FORMAT(e.date, '%b-%y') as month,
                    COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
                ")
                ->whereIn('ei.chart_of_account_id', $ledgerIds)
                ->whereBetween('e.date', [$startDate_param, $endDate_param])
                ->when(!empty($unit_id_param) && $unit_id_param != -1, function ($query) use ($unit_id_param) {
                    $query->where('e.unit_id', 10);
                })
                ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
                ->get()
                ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");
            if($unit_id_param == -2 && !empty($sub_unit_id_param))
            {
                $wash_salary = $this->wash_salary($excludeEmployeeIds,$startDate_param, $endDate_param,$commonLocationIds,$sub_unit_id_param);
            }

            $profit_loss_report_custom_data = ProfitLossReport::selectRaw("
                DATE_FORMAT(STR_TO_DATE(CONCAT(year, '-',
                    CASE month
                        WHEN 'Jan' THEN '01'
                        WHEN 'Feb' THEN '02'
                        WHEN 'Mar' THEN '03'
                        WHEN 'Apr' THEN '04'
                        WHEN 'May' THEN '05'
                        WHEN 'Jun' THEN '06'
                        WHEN 'Jul' THEN '07'
                        WHEN 'Aug' THEN '08'
                        WHEN 'Sep' THEN '09'
                        WHEN 'Oct' THEN '10'
                        WHEN 'Nov' THEN '11'
                        WHEN 'Dec' THEN '12'
                    END, '-01'
                ), '%Y-%m-%d'), '%b-%y') as month_year,
                unit_id,ledger_data
            ")
            ->whereRaw("
                STR_TO_DATE(CONCAT(year, '-',
                    CASE month
                        WHEN 'Jan' THEN '01'
                        WHEN 'Feb' THEN '02'
                        WHEN 'Mar' THEN '03'
                        WHEN 'Apr' THEN '04'
                        WHEN 'May' THEN '05'
                        WHEN 'Jun' THEN '06'
                        WHEN 'Jul' THEN '07'
                        WHEN 'Aug' THEN '08'
                        WHEN 'Sep' THEN '09'
                        WHEN 'Oct' THEN '10'
                        WHEN 'Nov' THEN '11'
                        WHEN 'Dec' THEN '12'
                    END, '-01'
                ), '%Y-%m-%d') BETWEEN ? AND ?", [$startDate_param, $endDate_param])
            ->when(!empty($unit_id_param) && $unit_id_param != -1, function ($query) use ($unit_id_param,$sub_unit_id_param) {
                if($unit_id_param == -2 && !empty($sub_unit_id_param))
                {
                    $query->where('unit_id',$sub_unit_id_param);
                }else{
                    $query->where('unit_id',$unit_id_param);
                }
            })
            ->get()
            ->keyBy('month_year');
        }

        $other_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
        ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
        ->leftJoin('hr_unit as u','a.production_unit_id','=','u.hr_unit_id')
        ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
        ->whereNull('a.hub_export_master_id')
        ->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?", [$startDate_param, $endDate_param])
        ->selectRaw("DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y') as month_year,a.production_unit_id as unit_id,a.value as ship_value,
        e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
        ->get()
        ->map(function($q){
             if($q->buyer_id == 51)
            {
                $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
            }elseif ($q->buyer_id == 44) {
                $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
            }elseif ($q->buyer_id == 167) {
                $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
            }elseif ($q->buyer_id == 171) {
                $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
            }else{
                $q->after_discount_ship_value = $q->ship_value;
            }
            return $q;
        })
        ->groupBy('month_year')->map(function($m,$key){
            if($key == 'Jan-25')
            {
                return [
                    'total_value' => 10350666,
                    'units' => [
                        1 => [
                            'total_qty' => 0,
                            'total_value' => 3042260,
                            'pct' => 0.2939192511863488
                        ],
                        2 => [
                            'total_qty' => 0,
                            'total_value' => 6332350,
                            'pct' => 0.6117818892040377
                        ],
                        3 => [
                            'total_qty' => 0,
                            'total_value' => 976056,
                            'pct' => 0.0942988596096135
                        ],
                    ]
                ];
            }else{
                $total_qty = $m->sum('ship_qty');
                $total_value = $m->sum('after_discount_ship_value');
                return [
                    'total_qty' => $total_qty,
                    'total_value' => $total_value,
                    'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                        $unit_qty = $u->sum('ship_qty');
                        $unit_value = $u->sum('after_discount_ship_value');
                        return [
                            'total_qty' => $unit_qty,
                            'total_value' => $unit_value,
                            'pct' => $unit_value/$total_value
                        ];
                    })->all()
                ];
            }
        })->all();

        $targetStart = '2025-04-06';
        $targetEnd = '2025-04-30';

        if ($targetStart >= $startDate_param && $targetEnd <= $endDate_param) {
            $april_month_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
                ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoin('hr_unit as u','a.production_unit_id','=','u.hr_unit_id')
                ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                ->whereNull('a.hub_export_master_id')
                ->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?", [$targetStart, $targetEnd])
                ->selectRaw("DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y') as month_year,a.production_unit_id as unit_id,SUM(a.value) as ship_value,
                e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
                ->groupByRaw("a.production_unit_id,DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y')")
                ->get()
                ->map(function($q){
                    if($q->buyer_id == 51)
                    {
                        $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                    }elseif ($q->buyer_id == 44) {
                        $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                    }elseif ($q->buyer_id == 167) {
                        // dd($q->total_discount_amount/$q->invoice_value);
                        $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                    }elseif ($q->buyer_id == 171) {
                        $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                    }else{
                        $q->after_discount_ship_value = $q->ship_value;
                    }
                    return $q;
                })
                ->groupBy('month_year')->map(function($m,$key){
                    $total_qty = $m->sum('ship_qty');
                    $total_value = $m->sum('after_discount_ship_value');
                    return [
                        'total_qty'   => $total_qty,
                        'total_value' => $total_value,
                        'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                            $unit_qty = $u->sum('ship_qty');
                            $unit_value = $u->sum('after_discount_ship_value');
                            return [
                                'total_qty' => $unit_qty,
                                'total_value' => $unit_value,
                                'pct' => $unit_value/$total_value
                            ];
                        })->all()
                    ];
                })->all();
                $replace_month = array_key_first($april_month_charges_unit_ratio);
                $other_charges_unit_ratio[$replace_month] = $april_month_charges_unit_ratio[$replace_month];
        }

        $other_charges_unit_ratio = $this->other_charge_unit_ratio($startDate_param, $endDate_param);

        $incomeGroups = [];
        foreach ($incomeStatementGroups as $key => $group) {
            $group_data = [
                'id' => $group->id,
                'name' => $group->name,
                'key' => str_replace(' ','_',strtolower($group->name)),
                'ledgers' => [],
                'months' => [],
                'total_expense' => 0,
                'expand' => $show_ledger == 'true' ? true : false
            ];
            $ledgers = $ledgersIncomeStatementGroupWise[$group->id] ?? [];

            foreach ($months as $month) {
                $month_expense = 0;
                if(count($ledgers) > 0)
                {
                    foreach ($ledgers as $lkey => $ledger) {
                        $gkey = "{$ledger->id}-{$month['month_year']}";
                        $expense_amount = 0;
                        # Start :: Check if the transaction exists for the ledger and month
                        if(!empty($unit_id_param) && $unit_id_param != -1){
                            $costomData = isset($profit_loss_report_custom_data[$month['month_year']]) ? collect($profit_loss_report_custom_data[$month['month_year']]->ledger_data['expense_ledger_data'])->keyBy('id') : [];
                            if($ledger->account_group_id == 166 && in_array($ledger->id,$financialGroupIds))
                            {
                                if(in_array($ledger->id,[191,205,219,190,206]))
                                {
                                    $lg_exp_amount = isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ? $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] : (($bank_charge_transaction[$gkey]->amount ?? 0)  * ($unit_pct_ratio[$unit_id_param] ?? 0));
                                }else{
                                    if($unit_id_param == -2 && in_array($ledger->id,[167,193,194]))
                                    {
                                        $lg_exp_amount = $interestExpenseTransaction[$gkey]->amount ?? 0;
                                    }else{
                                        $lg_exp_amount = $other_financial_expense_transaction[$gkey]->amount ?? 0;
                                    }
                                    
                                }
                                $expense_amount = $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
                            }else{
                                $dollar_rate = $month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0;
                                #501010201=Wages,501010301=Salary Production Staff,5020101=Salary & allowances (Admin),5020201=Salary & allowances (S & D)
                                if(in_array($ledger->code,['501010201','501010301','5020101','5020201'])){ 
                                    $common_mkt_salary_amount = $common_salary_amount = $foreign_salary_amount = 0;
                                    $ledger_amount = $transactions[$gkey]->amount ?? 0;
                                    $expense_amount = 0;
                                    $cew_pct = $sub_unit_id_param == 8 ? 0.55 : 0.45;
                                    if($ledger_amount > 0 || (isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0))
                                    {
                                        if($ledger->code == '501010201')//Wages
                                        {
                                            $group_common_wages_amount = $hr_common_monthly_salary[$month['month_year']]['ot_employee'] ?? 0;
                                            if($unit_id_param == -2 && !empty($sub_unit_id_param))
                                            {
                                                $ledger_amount = $wash_salary[$month['month_year']]['ot_employee'] ?? 0;
                                                $ledger_amount += ($group_common_wages_amount * ($unit_pct_ratio[$unit_id_param] ?? 0)) * $cew_pct;
                                            }else{
                                                $unit_common_wages_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_ot_employee'][$unit_id_param] ?? 0;
                                                $ledger_amount -= $unit_common_wages_amount;
                                                $ledger_amount += $group_common_wages_amount * ($unit_pct_ratio[$unit_id_param] ?? 0);
                                            }
                                            if(isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0)
                                            {
                                                $ledger_amount = $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'];
                                            }
                                            $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                        }
                                        if($ledger->code == '5020101')//Salary & allowances (Admin)
                                        {
                                            $group_common_amount = $hr_common_monthly_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                            if($unit_id_param == -2)
                                            {
                                                $ledger_amount += (($group_common_amount + ($common_transactions['407-'.$month['month_year']]->amount ?? 0)) * ($unit_pct_ratio[$unit_id_param] ?? 0));
                                                if($sub_unit_id_param)
                                                {
                                                    $ledger_amount = $ledger_amount * $cew_pct;
                                                }
                                            }else{
                                                $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id_param][$ledger->id] ?? 0;
                                                $ledger_amount -= $unit_common_amount;
                                                $ledger_amount += ($group_common_amount + ($common_transactions['407-'.$month['month_year']]->amount ?? 0)) * ($unit_pct_ratio[$unit_id_param] ?? 0);
                                            }
                                            if(isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0)
                                            {
                                                $ledger_amount = $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'];
                                            }
                                            $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                        }
                                        if($ledger->code == '5020201')//Salary & allowances (S & D)
                                        {
                                            $group_common_amount = $hr_common_monthly_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                            $mkt_team_group_salary = isset($marketing_salary_data_from_library[$month['month_year']]['group_total']) && $marketing_salary_data_from_library[$month['month_year']]['group_total'] > 0  ? $marketing_salary_data_from_library[$month['month_year']]['group_total'] : ($hr_mkt_monthly_salary[$month['month_year']]['group_total'] ?? 0);
                                            if($unit_id_param == -2)
                                            {
                                                $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id_param][$ledger->id] ?? 0;
                                                $mkt_team_unit_wise_salary = $marketing_salary_data_from_library[$month['month_year']]['unit_wise_total'][$unit_id_param] ?? ($hr_mkt_monthly_salary[$month['month_year']]['unit_wise_total'][$unit_id_param] ?? 0);
                                                $ledger_amount -= ($unit_common_amount + $mkt_team_unit_wise_salary);
                                                // if($month['month_year'] == 'Oct-25'){
                                                //     dd($ledger_amount,($group_common_amount * ($unit_pct_ratio[$unit_id] ?? 0)),($mkt_team_group_salary * ($unit_mkt_pct_ratio[$unit_id] ?? 0)));
                                                // }
                                                $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id_param] ?? 0));
                                            
                                                if(!empty($sub_unit_id_param))
                                                {
                                                    $ledger_amount = $ledger_amount * $cew_pct;
                                                }
                                            }else{
                                                $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id_param][$ledger->id] ?? 0;
                                                $mkt_team_unit_wise_salary = $marketing_salary_data_from_library[$month['month_year']]['unit_wise_total'][$unit_id_param] ?? ($hr_mkt_monthly_salary[$month['month_year']]['unit_wise_total'][$unit_id_param] ?? 0);
                                                $ledger_amount -= ($unit_common_amount + $mkt_team_unit_wise_salary);
                                                $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id_param] ?? 0)) + ($mkt_team_group_salary * ($unit_mkt_pct_ratio[$unit_id_param] ?? 0));
                                            }
                                            if(isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0)
                                            {
                                                $ledger_amount = $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'];
                                            }
                                            $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                        }
                                        if($ledger->code == '501010301')//Salary Prod Staff
                                        {
                                            $group_common_amount = $hr_common_monthly_salary[$month['month_year']]['non_ot_employee'][$ledger->id] ?? 0;
                                            if($unit_id_param == -2)
                                            {
                                                $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id_param] ?? 0));
                                            
                                                if(!empty($sub_unit_id_param))
                                                {
                                                    $ledger_amount = $ledger_amount * $cew_pct;
                                                }
                                            }else{
                                                $unit_common_amount = $hr_common_monthly_salary[$month['month_year']]['unit_wise_non_ot_employee'][$unit_id_param][$ledger->id] ?? 0;
                                                $ledger_amount -= $unit_common_amount;
                                                $ledger_amount = $ledger_amount + ($group_common_amount * ($unit_pct_ratio[$unit_id_param] ?? 0));
                                            }
                                            if(isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0)
                                            {
                                                $ledger_amount = $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'];
                                            }
                                            $expense_amount = $month['rate'] > 0 ? round($ledger_amount / $month['rate']) : 0;
                                        }
                                    }
                                }elseif (in_array($ledger->code,$other_charges_ledger_codes)  && in_array($unit_id_param,[1,2,3])) {
                                    $ledger_expense_amount = isset($other_charge_transactions[$gkey]->amount) ? $other_charge_transactions[$gkey]->amount : 0;
                                    $total_expense_amount = $ledger_expense_amount * ($other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['pct'] ?? 0);
                                    $lg_exp_amount = isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ? $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] : $total_expense_amount;
                                    $expense_amount = $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
                                }else{
                                    $common_expense           = isset($common_transactions[$gkey]->amount) ? $common_transactions[$gkey]->amount : 0;
                                    $fcl2_expense             = isset($fcl2_transactions[$gkey]->amount) ? $fcl2_transactions[$gkey]->amount : 0;
                                    $ledger_expense_amount    = isset($transactions[$gkey]->amount) ? $transactions[$gkey]->amount : 0;

                                    if($ledger->code == '501010375')//Gas Bill
                                    {
                                        $amount = 15000 * $dollar_rate;
                                        if ($unit_id_param == 2) {
                                            $ledger_expense_amount += $amount;
                                        } elseif ($unit_id_param == -2) {
                                            if(!empty($sub_unit_id_param))
                                            {
                                                $cew_pct = $sub_unit_id_param == 8 ? 0.55 : 0.45;
                                                $ledger_expense_amount -= $amount;
                                                $ledger_expense_amount = ($ledger_expense_amount * $cew_pct);
                                            }else{
                                                $ledger_expense_amount -= $amount;
                                            }
                                        }
                                    }elseif ($unit_id_param == -2 && !empty($sub_unit_id_param))
                                    {
                                        $ledger_expense_amount = $ledger_expense_amount * ($sub_unit_id_param == 8 ? 0.55 : 0.45);
                                    }
                                    $total_expense_amount = ($common_expense * ($unit_pct_ratio[$unit_id_param] ?? 0)) + ($fcl2_expense * ($unit_pct_ratio[$unit_id_param] ?? 0)) + $ledger_expense_amount;
                                    $lg_exp_amount = isset($costomData[$group_data['id']]['ledgers'][$ledger->id]) && $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] > 0 ? $costomData[$group_data['id']]['ledgers'][$ledger->id]['final_amount'] : $total_expense_amount;
                                    $expense_amount = $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
                                }
                            }
                        }else{
                            if($ledger->account_group_id == 166 && in_array($ledger->id,$financialGroupIds))
                            {
                                if(in_array($ledger->id,[191,205,219,190,206]))
                                {
                                    $amount = $bank_charge_transaction[$gkey]->amount ?? 0;
                                }else{
                                    $amount = $other_financial_expense_transaction[$gkey]->amount ?? 0;
                                }
                            }else{
                                $amount = $transactions[$gkey]->amount ?? 0;
                            }
                            $expense_amount = $month['rate'] > 0 ? round($amount / $month['rate']) : 0;
                        }

                        # End :: Check if the transaction exists for the ledger and month
                        if (!isset($group_data['ledgers'][$ledger->id])) {
                            $group_data['ledgers'][$ledger->id] = [
                                'id' => $ledger->id,
                                'name' => $ledger->name,
                                'code' => $ledger->code,
                                'account_group_id' => $ledger->account_group_id,
                                'months' => [],
                                'total_expense' => 0,
                            ];
                        }
                        $group_data['ledgers'][$ledger->id]['months'][$month['month_year']] =  ($group_data['ledgers'][$ledger->id]['months'][$month['month_year']] ?? 0) + $expense_amount;
                        $group_data['ledgers'][$ledger->id]['total_expense'] += $expense_amount;
                        $month_expense += $expense_amount;
                    }
                }
                if($group->id == 7)
                {
                    if($unit_id_param == 2)
                    {
                        $month_expense = $month_expense * 0.7;
                    }elseif ($unit_id_param == -2) {
                        $month_expense = $month_expense * 0.3;
                        if(!empty($sub_unit_id_param))
                        {
                            $month_expense = $month_expense * ($sub_unit_id_param == 8 ? 0.55 : 0.45);
                        }
                    }
                    $month_expense = round($month_expense);
                }
                $group_data['months'][$month['month_year']] = ($group_data['months'][$month['month_year']] ?? 0) + $month_expense;
                $group_data['total_expense'] += $month_expense;
            }
            $incomeGroups[] = $group_data;
        }

        $incomeGroups = collect($incomeGroups)->keyBy('key')->all();

        #Start :: Revenue & Cost Data
        $revenue_ledgers = DB::table('pms.chart_of_accounts')
        ->selectRaw("id,name,code")
        ->whereIn('code',$revenue_coa_code)
        ->get()
        ->keyBy('code');
        $cost_ledgers = DB::table('pms.chart_of_accounts')
        ->selectRaw("id,name,code")
        ->whereIn('code',$cost_coa_code)
        ->get()
        ->keyBy('code');

        $revenue_cost_ledgers = collect($revenue_ledgers)->merge($cost_ledgers)->keyBy('code');

        $revenue_transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'C', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $revenue_ledgers->pluck('id')->toArray())
            ->whereBetween('e.date', [$startDate_param, $endDate_param])
            ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param) {
                $query->where('e.unit_id', $unit_id_param);
            })
            ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($sub_unit_id_param,$wash_unit_ids){
                if(!empty($sub_unit_id_param))
                {
                    $query->where('e.unit_id', $sub_unit_id_param);
                }else{
                    $query->whereIn('e.unit_id', $wash_unit_ids);
                }
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $cost_transactions = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->whereIn('ei.chart_of_account_id', $cost_ledgers->pluck('id')->toArray())
            ->whereBetween('e.date', [$startDate_param, $endDate_param])
            ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param) {
                $query->where('e.unit_id', $unit_id_param);
            })
            ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($sub_unit_id_param,$wash_unit_ids){
                if(!empty($sub_unit_id_param))
                {
                    $query->where('e.unit_id', $sub_unit_id_param);
                }else{
                    $query->whereIn('e.unit_id', $wash_unit_ids);
                }
            })
            ->groupByRaw("ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->id}-{$transaction->month}");

        $revenue_cost_transactions = collect($revenue_transactions)->merge($cost_transactions);

        $data['shipment_ledger_data'] = [
            'name' => 'Shipment Value',
            'total_amount' => 0,
            'ledgers' => [],
            'months' => []
        ];
        $data['cost_ledger_data'] = [
            'name' => 'Cost Of Material',
            'total_amount' => 0,
            'ledgers' => [],
            'months' => []
        ];
        $month_wise_total_earning = [];
        $month_wise_total_profit_loss = [];
        $discount_transaction = [];

        $discount_transaction_data = DB::table('pms.entry_items as ei')
            ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
            ->selectRaw("
                ei.chart_of_account_id as id,
                DATE_FORMAT(e.date, '%b-%y') as month,
                COALESCE(ROUND(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount)), 0), 0) as amount
            ")
            ->where('ei.chart_of_account_id', 1120)
            ->whereBetween('e.date', [$startDate_param, $endDate_param])
            ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param) {
                $query->where('e.unit_id', $unit_id_param);
            })
            ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($sub_unit_id_param,$wash_unit_ids){
                if(!empty($sub_unit_id_param))
                {
                    $query->where('e.unit_id', $sub_unit_id_param);
                }else{
                    $query->whereIn('e.unit_id', $wash_unit_ids);
                }
            })
            ->groupByRaw("DATE_FORMAT(e.date, '%b-%y')")
            ->get()
            ->keyBy(fn ($transaction) => "{$transaction->month}")->map(function($q,$month) use ($month_year_rates,$currency){
                $month_key = date('M-Y', strtotime('01-' . $month));
                $dollar_rate = $currency == 'BDT' ? 1 : ($month_year_rates[$month_key] ?? 0);
                $q->amount = $currency == 'BDT' ? round($q->amount * $dollar_rate) : ($dollar_rate > 0 ? round($q->amount / $dollar_rate) : 0);
                return $q;
            });

        foreach ($months as $month) {
            $custom_shipment_ledger_data = isset($profit_loss_report_custom_data[$month['month_year']]) ?  $profit_loss_report_custom_data[$month['month_year']]->ledger_data['shipment_ledger_data']['ledgers'] : [];
            $custom_cost_ledger_data = isset($profit_loss_report_custom_data[$month['month_year']]) ?  $profit_loss_report_custom_data[$month['month_year']]->ledger_data['cost_ledger_data']['ledgers'] : [];
            $dollar_rate = $currency == 'BDT' ? ($month_year_rates[date('M-Y',strtotime($month['start']))] ?? 0) : 1;
            foreach ($revenue_cost_ledgers as $ledger) {
                if(in_array($ledger->code,$revenue_coa_code))
                {
                    $type = 'shipment_ledger_data';
                    $customData = $custom_shipment_ledger_data;
                }else{
                    $type = 'cost_ledger_data';
                    $customData = $custom_cost_ledger_data;
                }

                if(!isset($data[$type]['ledgers'][$ledger->id]))
                {
                    $data[$type]['ledgers'][$ledger->id] = [
                        'id' => $ledger->id,
                        'name' => $ledger->name,
                        'code' => $ledger->code,
                        'months' => [],
                        'total_amount' => 0,
                    ];
                }
                if(in_array($ledger->code,['40105','40111']))
                {
                    if($unit_id_param == -2)
                    {
                        if(isset($wash_revenue[$ledger->code][$month['month_year']]))
                        {
                            $amount = $sub_unit_id_param ? $wash_revenue[$ledger->code][$month['month_year']][$sub_unit_id_param] : collect($wash_revenue[$ledger->code][$month['month_year']])->sum();
                            $amount = round($amount * $dollar_rate);
                        }else{
                            $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                            $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                        }
                    }elseif ($unit_id_param == -1) {
                        if(isset($wash_revenue[$ledger->code][$month['month_year']]))
                        {
                            $amount = collect($wash_revenue[$ledger->code][$month['month_year']])->sum();
                            $amount = round($amount * $dollar_rate);
                        }else{
                            $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                            $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                        }
                    }else{
                        $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                        $lg_final_amount = isset($customData[$ledger->id]) && $customData[$ledger->id]['final_amount'] > 0 ? $customData[$ledger->id]['final_amount'] : $amount;
                        $amount = $month['rate'] > 0 ? round($lg_final_amount/$month['rate']) : 0;
                    }


                }elseif($ledger->code == '40113')
                {
                    if( $unit_id_param == - 1)
                    {
                        $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['total_value'] ?? 0;
                        $amount = round($lg_final_amount * $dollar_rate);
                    }else{
                        if($unit_id_param != -2)
                        {
                            if(isset($customData[$ledger->id]) && $customData[$ledger->id]['final_amount'] > 0)
                            {
                                $lg_final_amount = $customData[$ledger->id]['final_amount'];
                                $amount = $lg_final_amount;
                                $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                            }else{
                                $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_value'] ?? 0;
                                $amount = round($lg_final_amount * $dollar_rate);
                            }

                        }else{
                            if(!empty($sub_unit_id_param))
                            {
                                if(isset($customData[$ledger->id]) && $customData[$ledger->id]['final_amount'] > 0)
                                {
                                    $lg_final_amount = $customData[$ledger->id]['final_amount'];
                                    $amount = $lg_final_amount;
                                    $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                                }else{
                                    $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_value'] ?? 0;
                                    $amount = round($lg_final_amount * $dollar_rate);
                                }
                            }else{
                                $lg_final_amount = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_value'] ?? 0;
                                $amount = round($lg_final_amount * $dollar_rate);
                            }
                        }
                    }


                }else{
                    $amount = $revenue_cost_transactions[$ledger->id.'-'.$month['month_year']]->amount ?? 0;
                    if($ledger->code == '40103' && $unit_id_param == -2)
                    {
                        $amount = $amount * 0.98;//40103=Deemed Export  For Cutting Edge Wash show 98%
                    }else{
                        if($unit_id_param != -1)
                        {
                            $amount = isset($customData[$ledger->id]) && $customData[$ledger->id]['final_amount'] > 0 ? $customData[$ledger->id]['final_amount'] : $amount;
                        }
                    }
                    $amount = $month['rate'] > 0 ? round($amount/$month['rate']) : 0;
                }

                $data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']] = isset($data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']]) ?
                ($data[$type]['ledgers'][$ledger->id]['months'][$month['month_year']] +  $amount) :  $amount;

                $data[$type]['months'][$month['month_year']] = isset($data[$type]['months'][$month['month_year']])
                ? $data[$type]['months'][$month['month_year']] + $amount
                : (int) $amount;
                $data[$type]['ledgers'][$ledger->id]['total_amount']  += $amount;
                $data[$type]['total_amount'] += $amount;
            }

            $discount_transaction[$month['month_year']] = $discount_transaction_data[$month['month_year']]->amount ?? 0;
        }
        #End :: Revenue & Cost Data
        $materialSoldValue = round(array_sum(array_values($data['cost_ledger_data']['months'])));
        $cogs_data = [
            'ledgers' => [
                'materials_for_sold_products' => [
                    'name' => 'Materials'.($unit_id_param == -2 ? ' (Chemical) ' : ' ').'for sold products',
                    'months' => $data['cost_ledger_data']['months'],
                    'total_amount' =>  $materialSoldValue
                ],
                'direct_labour' => [
                    'name' => $incomeGroups['direct_labour']['name'],
                    'months' => $incomeGroups['direct_labour']['months'],
                    'total_amount' => $incomeGroups['direct_labour']['total_expense']
                ],
                'sub-contract_expenses' => [
                    'name' => $incomeGroups['sub-contract_expenses']['name'],
                    'months' => $incomeGroups['sub-contract_expenses']['months'],
                    'total_amount' => $incomeGroups['sub-contract_expenses']['total_expense']
                ],
                'factory_overhead' => [
                    'name' => $incomeGroups['factory_overhead']['name'],
                    'months' => $incomeGroups['factory_overhead']['months'],
                    'total_amount' => $incomeGroups['factory_overhead']['total_expense']
                ],
            ],
            'months' => [],
            'total_amount' =>  $materialSoldValue  + $incomeGroups['direct_labour']['total_expense'] +
             $incomeGroups['sub-contract_expenses']['total_expense'] + $incomeGroups['factory_overhead']['total_expense']
        ];
        $cogs_data['months'] = array_reduce(
            array_column($cogs_data['ledgers'], 'months'),
            function ($carry, $item) {
                foreach ($item as $month => $amount) {
                    $carry[$month] = ($carry[$month] ?? 0) + $amount;
                }
                return $carry;
            },
            []
        );

        $operating_expense_data = [
            'ledgers' => [
                'administrative_expenses' => [
                    'name' => $incomeGroups['administrative_expenses']['name'],
                    'months' => $incomeGroups['administrative_expenses']['months'],
                    'total_amount' => $incomeGroups['administrative_expenses']['total_expense']
                ],
                'marketing_&_selling_expenses' => [
                    'name' => $incomeGroups['marketing_&_selling_expenses']['name'],
                    'months' => $incomeGroups['marketing_&_selling_expenses']['months'],
                    'total_amount' => $incomeGroups['marketing_&_selling_expenses']['total_expense']
                ],
                'freight_charges' => [
                    'name' => $incomeGroups['freight_charges']['name'],
                    'months' => $incomeGroups['freight_charges']['months'],
                    'total_amount' => $incomeGroups['freight_charges']['total_expense']
                ],
                'financial_expenses' => [
                    'name' => $incomeGroups['financial_expenses']['name'],
                    'months' => $incomeGroups['financial_expenses']['months'],
                    'total_amount' => $incomeGroups['financial_expenses']['total_expense']
                ],
                'investment_in_fixed_assets' => [
                    'name' => $incomeGroups['investment_in_fixed_assets']['name'],  
                    'months' => $incomeGroups['investment_in_fixed_assets']['months'],
                    'total_amount' => $incomeGroups['investment_in_fixed_assets']['total_expense']
                ],
            ],
            'months' => [],
            'total_amount' => $incomeGroups['administrative_expenses']['total_expense'] + $incomeGroups['marketing_&_selling_expenses']['total_expense']
             + $incomeGroups['freight_charges']['total_expense'] + $incomeGroups['financial_expenses']['total_expense'] +  $incomeGroups['investment_in_fixed_assets']['total_expense']
        ];
        $operating_expense_data['months'] = array_reduce(
            array_column($operating_expense_data['ledgers'], 'months'),
            function ($carry, $item) {
                foreach ($item as $month => $amount) {
                    $carry[$month] = ($carry[$month] ?? 0) + $amount;
                }
                return $carry;
            },
            []
        );

        $other_income_data = [
            'ledgers' => [
                'cash_incentive' => [
                    'name' => 'Cash Incentive',
                    'months' => [],
                    'total_amount' => 0
                ],
                'interest_income' => [
                    'name' => 'Interest Income',
                    'months' => [],
                    'total_amount' => 0
                ],
            ],
            'months' => [],
            'total_amount' => 0
        ];

        $other_expense_data = [
            'ledgers' => [
                'interest_expenses' => [
                    'name' => $incomeGroups['interest_expenses']['name'],
                    'months' => $incomeGroups['interest_expenses']['months'],
                    'total_amount' => $incomeGroups['interest_expenses']['total_expense']
                ],
                'performance_bonus' => [
                    'name' => $incomeGroups['performance_bonus']['name'],
                    'months' => $incomeGroups['performance_bonus']['months'],
                    'total_amount' => $incomeGroups['performance_bonus']['total_expense']
                ],
                'bank_charge_and_fees' => [
                    'name' => $incomeGroups['bank_charge_and_fees']['name'],
                    'months' => $incomeGroups['bank_charge_and_fees']['months'],
                    'total_amount' => $incomeGroups['bank_charge_and_fees']['total_expense']
                ],
                'advance_income_tax_&_cf' => [
                    'name' => $incomeGroups['advance_income_tax_&_cf']['name'],
                    'months' => $incomeGroups['advance_income_tax_&_cf']['months'],
                    'total_amount' => $incomeGroups['advance_income_tax_&_cf']['total_expense']
                ],
            ],
            'months' => [],
            'total_amount' => $incomeGroups['interest_expenses']['total_expense'] + $incomeGroups['performance_bonus']['total_expense'] + $incomeGroups['bank_charge_and_fees']['total_expense'] + $incomeGroups['advance_income_tax_&_cf']['total_expense']
        ];

        $other_expense_data['months'] = array_reduce(
            array_column($other_expense_data['ledgers'], 'months'),
            function ($carry, $item) {
                foreach ($item as $month => $amount) {
                    $carry[$month] = ($carry[$month] ?? 0) + $amount;
                }
                return $carry;
            },
            []
        );

        $sales_value_data = [
            'ledgers' => [
                'sales_in_value_own_products' => [
                    'name' => 'SALES in value-Own Products',
                    'months' => $data['shipment_ledger_data']['months'],
                    'total_amount' => round(array_sum(array_values($data['shipment_ledger_data']['months'])))
                ],
                'sales_in_value_sub_con_products' => [
                    'name' => 'SALES in value-Sub-Con Products',
                    'months' => [],
                    'total_amount' => 0
                ],
                'discount_buyer_penalty' => [
                    'name' => 'Discount & Buyer Penalty',
                    'months' => $discount_transaction,
                    'total_amount' =>  round(array_sum(array_values($discount_transaction)))
                ],
            ],
            'months' => [],
            'total_amount' => round(array_sum(array_values($data['shipment_ledger_data']['months']))-array_sum(array_values($discount_transaction)))
        ];


        $productions = DB::table('daily_productions')
        ->selectRaw("mr_operation_type_id,DATE_FORMAT(prod_date, '%b-%y') as month,
        SUM(CASE WHEN mr_operation_type_id = 9 THEN prod_qty - IFNULL(rewash_qty,0) ELSE prod_qty END) as qty")
        ->where('status','Out')
        ->whereBetween('prod_date', [$startDate_param, $endDate_param])
        ->whereIn('mr_operation_type_id',[1,2,9])
        ->when(!empty($unit_id_param) && !in_array($unit_id_param,[-1,-2]), function ($query) use ($unit_id_param) {
            $query->where('prod_unit_id', $unit_id_param);
        })
        ->when(!empty($unit_id_param) && $unit_id_param == -2, function ($query) use ($wash_unit_ids,$sub_unit_id_param) {
            if(!empty($sub_unit_id_param))
            {
                $query->where('prod_unit_id', $sub_unit_id_param);
            }else{
                $query->whereIn('prod_unit_id', $wash_unit_ids);
            }
            
        })
        ->groupByRaw("mr_operation_type_id, DATE_FORMAT(prod_date, '%b-%y')")
        ->get()
        ->keyBy(fn ($transaction) => "{$transaction->mr_operation_type_id}-{$transaction->month}");

        foreach ($months as $month) {
            $month_production_qty = $month_sales_qty = $depreciation_expense_value = 0;
            foreach ($production_data['ledgers'] as $key => $value) {
                if($unit_id_param != -1)
                {
                    if(!isset($production_data['ledgers'][$key]['months'][$month['month_year']]))
                    {
                        $production_data['ledgers'][$key]['months'][$month['month_year']] = 0;
                    }
                    if(!isset($production_data['months'][$month['month_year']]))
                    {
                        $production_data['months'][$month['month_year']] = 0;
                    }
                    if($unit_id_param == -2)
                    {
                        $qty = 0;
                        if(isset($income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount']) && $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] > 0)
                        {
                            $qty = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'];
                        }elseif ((isset($income_library_data[$month['month_year']][$key]['units'][8]['amount']) && $income_library_data[$month['month_year']][$key]['units'][8]['amount'] > 0) ||
                        isset($income_library_data[$month['month_year']][$key]['units'][17]['amount']) && $income_library_data[$month['month_year']][$key]['units'][17]['amount'] > 0) {
                            $qty = ($income_library_data[$month['month_year']][$key]['units'][8]['amount'] ?? 0)+($income_library_data[$month['month_year']][$key]['units'][17]['amount'] ?? 0);
                        }else{
                            if($key == 'production_in_house_own_products')
                            {
                                
                                $qty = ($productions['9-'.$month['month_year']]->qty ?? 0);
                            }
                        }
                    }else{
                        if($key == 'production_in_house_own_products')
                        {
                            $qty = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? ($productions['2-'.$month['month_year']]->qty ?? 0);
                        }else{
                            $qty = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                        }
                    }
                    $production_data['ledgers'][$key]['months'][$month['month_year']] = $qty;
                    $production_data['ledgers'][$key]['total_qty'] += $qty;
                    $production_data['months'][$month['month_year']] += $qty;
                    $month_production_qty += $qty;
                }else{
                    //
                }
            }
            $production_data['total_qty'] += $month_production_qty;

            //Sales Qty
            foreach ($sales_qty_data['ledgers'] as $key => $value) {
                if($unit_id_param != -1)
                {
                    if(!isset($sales_qty_data['ledgers'][$key]['months'][$month['month_year']]))
                    {
                        $sales_qty_data['ledgers'][$key]['months'][$month['month_year']] = 0;
                    }
                    if(!isset($sales_qty_data['months'][$month['month_year']]))
                    {
                        $sales_qty_data['months'][$month['month_year']] = 0;
                    }
                    if($unit_id_param == -2)
                    {
                            $qty = 0;
                            if(isset($income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount']) && $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] > 0)
                            {
                                $qty = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'];
                            }elseif ((isset($income_library_data[$month['month_year']][$key]['units'][8]['amount']) && $income_library_data[$month['month_year']][$key]['units'][8]['amount'] > 0) ||
                            isset($income_library_data[$month['month_year']][$key]['units'][17]['amount']) && $income_library_data[$month['month_year']][$key]['units'][17]['amount'] > 0) {
                                $qty = ($income_library_data[$month['month_year']][$key]['units'][8]['amount'] ?? 0)+($income_library_data[$month['month_year']][$key]['units'][17]['amount'] ?? 0);
                            }else{
                               if($key == 'sales_in_unit_own_products')
                                {
                                    $qty = ($productions['9-'.$month['month_year']]->qty ?? 0);
                                }
                            }
                            $sales_qty_data['ledgers'][$key]['months'][$month['month_year']] = $qty;
                            $sales_qty_data['ledgers'][$key]['total_qty'] += $qty;
                            $sales_qty_data['months'][$month['month_year']] += $qty;
                            $month_sales_qty += $qty;

                    }else{

                        if($key == 'sales_in_unit_sub_con_products')
                        {
                            $sales_qty_data['ledgers'][$key]['months'][$month['month_year']] = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                            $sales_qty_data['ledgers'][$key]['total_qty'] += $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                            $sales_qty_data['months'][$month['month_year']] += $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                            $month_sales_qty += $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                        }else{
                            $sales_qty_data['ledgers'][$key]['months'][$month['month_year']] = $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_qty'] ?? 0;
                            $sales_qty_data['ledgers'][$key]['total_qty'] += $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_qty'] ?? 0;
                            $sales_qty_data['months'][$month['month_year']] += $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_qty'] ?? 0;
                            $month_sales_qty += $other_charges_unit_ratio[$month['month_year']]['units'][$unit_id_param]['total_qty'] ?? 0;
                        }

                    }
                }else{

                }
            }
            $sales_qty_data['total_qty'] += $month_sales_qty;

            //Sub Con Sales Value
            if(!isset($sales_value_data['ledgers']['sales_in_value_sub_con_products']['months'][$month['month_year']]))

            {
                $sales_value_data['ledgers']['sales_in_value_sub_con_products']['months'][$month['month_year']] = 0;
            }
            if(!isset($sales_value_data['months'][$month['month_year']]))
            {
                $sales_value_data['months'][$month['month_year']] = 0;
            }
            $lg_exp_amount = 0;
            if($unit_id_param != -1)
            {
                if($unit_id_param == -2)
                {
                    if(isset($income_library_data[$month['month_year']]['sales_in_value_sub_con_products']['units'][$unit_id_param]['amount']) && $income_library_data[$month['month_year']]['sales_in_value_sub_con_products']['units'][$unit_id_param]['amount'] > 0)
                    {
                        $lg_exp_amount = $income_library_data[$month['month_year']]['sales_in_value_sub_con_products']['units'][$unit_id_param]['amount'] ?? 0;
                    }else{
                        $lg_exp_amount = ($income_library_data[$month['month_year']]['sales_in_value_sub_con_products']['units'][8]['amount'] ?? 0)+($income_library_data[$month['month_year']]['sales_in_value_sub_con_products']['units'][17]['amount'] ?? 0);
                    }
                }else{
                    $lg_exp_amount = $income_library_data[$month['month_year']]['sales_in_value_sub_con_products']['units'][$unit_id_param]['amount'] ?? 0;
                }
            }else{

            }

            $expense_amount =  $month['rate'] > 0 ? round($lg_exp_amount / $month['rate']) : 0;
            $sales_value_data['ledgers']['sales_in_value_sub_con_products']['months'][$month['month_year']] =  $expense_amount;
            $sales_value_data['ledgers']['sales_in_value_sub_con_products']['total_amount'] +=  $expense_amount;
            $sales_value_data['months'][$month['month_year']] +=  $expense_amount;
            $sales_value_data['total_amount'] +=  $expense_amount;

            //Depreciation Expense
            foreach ($depreciation_expense_data['ledgers'] as $key => $value) {
                if($unit_id_param != -1)
                {
                    if(!isset($depreciation_expense_data['ledgers'][$key]['months'][$month['month_year']]))
                    {
                        $depreciation_expense_data['ledgers'][$key]['months'][$month['month_year']] = 0;
                    }
                    if(!isset($depreciation_expense_data['months'][$month['month_year']] ))
                    {
                        $depreciation_expense_data['months'][$month['month_year']] = 0;
                    }
                    if($unit_id_param == -2)
                    {
                         if(isset($income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount']) && $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] > 0)
                        {
                            $dep_exp_amount = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                        }else{
                            $dep_exp_amount = ($income_library_data[$month['month_year']][$key]['units'][8]['amount'] ?? 0)+($income_library_data[$month['month_year']][$key]['units'][17]['amount'] ?? 0);
                        }
                    }else{
                        $dep_exp_amount = $income_library_data[$month['month_year']][$key]['units'][$unit_id_param]['amount'] ?? 0;
                    }
                    $expense_amount =  $month['rate'] > 0 ? round($dep_exp_amount / $month['rate']) : 0;
                    $depreciation_expense_data['ledgers'][$key]['months'][$month['month_year']] =$expense_amount;
                    $depreciation_expense_data['ledgers'][$key]['total_amount'] +=$expense_amount;
                    $depreciation_expense_data['months'][$month['month_year']] +=$expense_amount;
                    $depreciation_expense_value +=$expense_amount;
                }else{

                }
            }
            $depreciation_expense_data['total_amount'] += $depreciation_expense_value;

            //Interest Income & Cash Incentive
            foreach ($other_income_data['ledgers'] as $key => $value) {
                if($unit_id_param != -1)
                {
                    if(!isset($other_income_data['ledgers'][$key]['months'][$month['month_year']]))
                    {
                        $other_income_data['ledgers'][$key]['months'][$month['month_year']] = 0;
                    }
                    if(!isset($other_income_data['months'][$month['month_year']]))
                    {
                        $other_income_data['months'][$month['month_year']] = 0;
                    }
                    if($key == 'interest_income'){
                        $other_income_amount = $interestIncome['214-'.$month['month_year']]->amount ?? 0;
                    }else{
                        $other_income_amount = $cashIncentive['936-'.$month['month_year']]->amount ?? 0;
                    }
                    $expense_amount =  $month['rate'] > 0 ? round($other_income_amount / $month['rate']) : 0;
                    $other_income_data['ledgers'][$key]['months'][$month['month_year']] =  $expense_amount;
                    $other_income_data['ledgers'][$key]['total_amount'] +=  $expense_amount;
                    $other_income_data['months'][$month['month_year']] +=  $expense_amount;
                    $other_income_data['total_amount'] +=  $expense_amount;
                }else{

                }
            }
        }
        
        // Safely fetch monthly arrays
        $sales_ledgers = $sales_value_data['ledgers'] ?? [];

        // prepare month arrays with sign (discount negative)
        $parts = [];
        foreach ($sales_ledgers as $key => $ledger) {
            $monthsArr = $ledger['months'] ?? [];
            $sign = ($key === 'discount_buyer_penalty') ? -1 : 1;
            // ensure numeric values and apply sign
            $parts[] = array_map(function($v) use ($sign) {
                return $sign * ((float) $v);
            }, $monthsArr);
        }

        // merge month arrays into one map (month => net amount)
        $sales_value_data['months'] = array_reduce(
            $parts,
            function ($carry, $item) {
                foreach ($item as $month => $amount) {
                    $carry[$month] = ($carry[$month] ?? 0) + $amount;
                }
                return $carry;
            },
            []
        );

        $other_income_data['months'] = array_reduce(
            array_column($other_income_data['ledgers'], 'months'),
            function ($carry, $item) {
                foreach ($item as $month => $amount) {
                    $carry[$month] = ($carry[$month] ?? 0) + $amount;
                }
                return $carry;
            },
            []
        );

        // dd($operating_expense_data);
        $data['months']                 = $months;
        $data['result']                 = compact('production_data','sales_qty_data','sales_value_data','cogs_data','operating_expense_data','other_income_data','other_expense_data','depreciation_expense_data');
        $data['expense_ledger_data']    = $incomeGroups;
        $data['unit_id']                = $unit_id_param;
        $data['sub_unit_id']            = $sub_unit_id_param;
        $data['month_year']             = date('M-y',strtotime($endDate_param));
        $data['month']                  = date('M',strtotime($endDate_param));
        $data['year']                   = date('Y',strtotime($endDate_param));
        $data['generated_at']           = date('d F, Y h:i: A');
        $data['generated_by']           = ucwords(strtolower(auth()->user()->name));
        $data['currency']               = $currency;
        $data['report_type']            = $report_type;

        return $data;
        // ---------------------------
        // END: original logic copy
        // ---------------------------
    }

     private function other_charge_unit_ratio($startDate_param, $endDate_param)
    {
        $other_charges_unit_ratio = collect([]);
        if($startDate_param < '2026-01-01' || $endDate_param < '2026-01-01')
        {
            $other_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->leftJoin('hr_unit as u','a.production_unit_id','=','u.hr_unit_id')
            ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            ->whereNull('a.hub_export_master_id')
            ->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?", [$startDate_param, $endDate_param])
            ->selectRaw("DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y') as month_year,a.production_unit_id as unit_id,a.value as ship_value,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
            ->get()
            ->map(function($q){
                if($q->buyer_id == 51)
                {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                }elseif ($q->buyer_id == 44) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                }elseif ($q->buyer_id == 167) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                }elseif ($q->buyer_id == 171) {
                    $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                }else{
                    $q->after_discount_ship_value = $q->ship_value;
                }
                return $q;
            })
            ->groupBy('month_year')->map(function($m,$key){
                if($key == 'Jan-25')
                {
                    return [
                        'total_value' => 10350666,
                        'units' => [
                            1 => [
                                'total_qty' => 0,
                                'total_value' => 3042260,
                                'pct' => 0.2939192511863488
                            ],
                            2 => [
                                'total_qty' => 0,
                                'total_value' => 6332350,
                                'pct' => 0.6117818892040377
                            ],
                            3 => [
                                'total_qty' => 0,
                                'total_value' => 976056,
                                'pct' => 0.0942988596096135
                            ],
                        ]
                    ];
                }else{
                    $total_qty = $m->sum('ship_qty');
                    $total_value = $m->sum('after_discount_ship_value');
                    return [
                        'total_qty' => $total_qty,
                        'total_value' => $total_value,
                        'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                            $unit_qty = $u->sum('ship_qty');
                            $unit_value = $u->sum('after_discount_ship_value');
                            return [
                                'total_qty' => $unit_qty,
                                'total_value' => $unit_value,
                                'pct' => $unit_value/$total_value
                            ];
                        })->all()
                    ];
                }
            })->all();

            $targetStart = '2025-04-06';
            $targetEnd = '2025-04-30';

            if ($targetStart >= $startDate_param && $targetEnd <= $endDate_param) {
                $april_month_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
                    ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
                    ->leftJoin('hr_unit as u','a.production_unit_id','=','u.hr_unit_id')
                    ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
                    ->whereNull('a.hub_export_master_id')
                    ->whereRaw("COALESCE(e.ex_factory_date,e.hub_ex_factory_date) BETWEEN ? AND ?", [$targetStart, $targetEnd])
                    ->selectRaw("DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y') as month_year,a.production_unit_id as unit_id,SUM(a.value) as ship_value,
                    e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
                    ->groupByRaw("a.production_unit_id,DATE_FORMAT(COALESCE(e.ex_factory_date,e.hub_ex_factory_date), '%b-%y')")
                    ->get()
                    ->map(function($q){
                        if($q->buyer_id == 51)
                        {
                            $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                        }elseif ($q->buyer_id == 44) {
                            $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                        }elseif ($q->buyer_id == 167) {
                            // dd($q->total_discount_amount/$q->invoice_value);
                            $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                        }elseif ($q->buyer_id == 171) {
                            $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                        }else{
                            $q->after_discount_ship_value = $q->ship_value;
                        }
                        return $q;
                    })
                    ->groupBy('month_year')->map(function($m,$key){
                        $total_qty = $m->sum('ship_qty');
                        $total_value = $m->sum('after_discount_ship_value');
                        return [
                            'total_qty'   => $total_qty,
                            'total_value' => $total_value,
                            'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                                $unit_qty = $u->sum('ship_qty');
                                $unit_value = $u->sum('after_discount_ship_value');
                                return [
                                    'total_qty' => $unit_qty,
                                    'total_value' => $unit_value,
                                    'pct' => $unit_value/$total_value
                                ];
                            })->all()
                        ];
                    })->all();
                    $replace_month = array_key_first($april_month_charges_unit_ratio);
                    $other_charges_unit_ratio[$replace_month] = $april_month_charges_unit_ratio[$replace_month];
            }
        }else{
            $removeInvoices = [
                'AQL-436-250127',
                'AQL-436-250128',
                'AQL-442-250119',
                'CEIL-562-253951',
                'CEIL-562-254008',
                'CEIL-564-253770',
                'CEIL-568-254000',
                'CEIL-568-254012',
                'CEIL-570-253783',
                'CEIL-571-253971',
                'CEIL-571-253975',
                'CEIL-571-253989',
                'CEIL-571-253990',
                'CEIL-571-253991',
                'CEIL-571-253992',
                'CEIL-571-253993',
                'CEIL-571-253994',
                'CEIL-571-254002',
                'CEIL-571-254003',
                'CEIL-571-254007',
                'CEIL-571-254050',
                'CEIL-571-254051',
                'CEIL-575-253981',
                'CEIL-575-253982',
                'MBM-1011-251892',
                'MBM-1012-251869',
                'MBM-1013-251812',
                'MBM-1013-251891',
                'AQL-429-250131',
                'AQL-445-250115',
                'AQL-445-250132',
                'CEIL-570-253967',
                'CEIL-570-253969',
                'CEIL-571-253973',
                'CEIL-571-253976',
                'CEIL-577-253968',
                'CEIL-577-253970',
                'MBM-1004-251889',
                'MBM-1004-251893',
                'MBM-1004-251908',
                'MBM-1004-251911',
                'MBM-1004-251912',
                'CEIL-570-253962',
                'CEIL-573-253934',
                'CEIL-573-253995',
                'CEIL-573-253996',
                'CEIL-573-253997',
                'CEIL-573-253998',
                'CEIL-573-253999',
                'MBM-1014-251887',
                'AQL-445-250133',
                'CEIL-568-253978',
                'CEIL-571-253974',
                'CEIL-575-254010',
                'CEIL-575-254011',
                'MBM-1013-251913',
                'CEIL-562-253980',
                'CEIL-562-254016',
                'CEIL-562-254018',
                'CEIL-562-254054',
                'CEIL-568-253886',
                'CEIL-571-254048',
                'CEIL-571-254049',
                'MBM-1011-251927',
                'MBM-1012-251928',
                'MBM-1013-251914',
                'MBM-1013-251918',
                'MBM-1013-251929',
                'MBM-1013-251931',
                'MBM-1013-260001',
                'CEIL-575-254009',
                'MBM-1004-251906',
                'MBM-1004-251907',
                'CEIL-564-254026',
                'CEIL-564-254027',
                'CEIL-566-254028',
                'CEIL-566-254042',
                'CEIL-567-254024',
                'CEIL-575-254039',
                'MBM-1013-251878',
                'MBM-1013-251923',
                'MBM-1013-251924',
                'MBM-1013-251932',
                'CEIL-564-253961',
                'CEIL-566-254022',
                'CEIL-570-253965',
                'CEIL-575-254040',
                'CEIL-575-254053',
                'CEIL-575-260007',
                'MBM-1011-251919',
                'MBM-1011-251922',
                'MBM-1012-251925',
                'MBM-1012-251934',
                'MBM-1013-251877',
                'MBM-1013-251879',
                'MBM-1013-251917',
                'MBM-1013-251926',
                'MBM-1013-251930',
                'MBM-1013-251933',
                'MBM-1011-251888',
                'MBM-1014-251852',
                'MBM-1014-251853',
                'MBM-1014-251854',
                'MBM-1014-251855',
                'MBM-1014-251856',
                'MBM-1014-251882',
                'MBM-1014-251883',
                'MBM-1014-251884',
                'MBM-1014-251885',
                'MBM-1014-251886',
                'CEIL-570-254023',
                'CEIL-571-260273',
                'CEIL-571-260274',
                'CEIL-571-260275'
            ];

            $other_charges_unit_ratio = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mbmcomm.export_master as e', 'a.export_master_id', '=', 'e.id')
            ->join('cm_file as cf', 'e.file_id', '=', 'cf.id')
            ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
            ->where('e.is_hub','<>',1)
            ->whereNotIn('e.invoice_no',$removeInvoices)
            // ->whereIn('e.invoice_no',$aql_inv)
            ->whereBetween("e.finance_vessel_sail", [$startDate_param, $endDate_param])
            ->selectRaw("DATE_FORMAT(e.finance_vessel_sail, '%b-%y') as month_year,
            o.prod_unit as unit_id,o.os_status,o.order_id,
            a.value as ship_value,po.po_no,po.po_id,
            e.file_id,cf.hr_unit as contract_unit_id,e.invoice_no,
            e.inspection_charge,e.pli_discount,e.spl_discount,e.transport_charge,e.total_discount_amount,e.buyer_id,a.inv_qty as ship_qty,e.invoice_value")
            ->get();
            $osOrdIds = collect($other_charges_unit_ratio)->where('os_status', 1)->pluck('order_id')->unique();
            $gslUnit = [];
            if(count($osOrdIds) > 0) {
                $gslUnit = DB::table('mbm_os.os_orders as oo')
                ->select(
                    'oo.mr_order_id',
                    DB::raw("
                        GROUP_CONCAT(
                            DISTINCT TRIM(ou.shortcode)
                            ORDER BY TRIM(ou.shortcode)
                            SEPARATOR ', '
                        ) as unit
                    ")
                )
                ->leftJoin('mbm_os.os_units as ou', 'oo.os_unit_id', '=', 'ou.id')
                ->whereIn('oo.mr_order_id', $osOrdIds)
                ->groupBy('oo.mr_order_id')
                ->pluck('unit', 'mr_order_id');
            }
            $units = [1=>'MBM',2 =>'CEIL',3=>'AQL', 16=>'GSL'];
            $units_by_name = ['MBM'=>1,'CEIL'=>2,'AQL'=>3, 'GSL'=>16];
            $other_charges_unit_ratio = $other_charges_unit_ratio->map(function($q) use ($units,$units_by_name,$gslUnit){
                if($q->unit_id == 16 && $q->os_status > 0) {
                     $osUnit = $gslUnit[$q->order_id]??null;
                  
                    if($osUnit)
                    {
                        if(in_array($osUnit, ['MBM', 'CEIL', 'AQL'])) {
                            $q->unit_id = $units_by_name[$osUnit] ?? null;

                        }else{
                            $q->unit_id = $q->contract_unit_id;
                        }
                    }
                    
                }elseif ($q->unit_id == 16) {
                    $q->unit_id = $q->contract_unit_id;
                }

                if($q->buyer_id == 51)
                {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->inspection_charge/100 * $q->ship_value),2,'.','');
                }elseif ($q->buyer_id == 44) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ((($q->pli_discount ?? 0)+($q->spl_discount ?? 0))/100 * $q->ship_value) + ($q->ship_qty*($q->transport_charge??0)),2,'.','');
                }elseif ($q->buyer_id == 167) {
                    $q->after_discount_ship_value = number_format($q->ship_value - ($q->ship_value * (($q->total_discount_amount??0)/$q->invoice_value)),2,'.','');
                }elseif ($q->buyer_id == 171) {
                    $q->after_discount_ship_value = number_format($q->ship_value - (($q->ship_value*0.05)+($q->ship_value*0.011)),2,'.','');
                }else{
                    $q->after_discount_ship_value = $q->ship_value;
                }
                return $q;
            })->groupBy('month_year')->map(function($m,$key){
                if($key == 'Jan-25')
                {
                    return [
                        'total_value' => 10350666,
                        'units' => [
                            1 => [
                                'total_value' => 3042260,
                                'pct' => 0.2939192511863488
                            ],
                            2 => [
                                'total_value' => 6332350,
                                'pct' => 0.6117818892040377
                            ],
                            3 => [
                                'total_value' => 976056,
                                'pct' => 0.0942988596096135
                            ],
                        ]
                    ];
                }else{
                    $total_value = $m->sum('after_discount_ship_value');
                    return [
                        'total_value' => $total_value,
                        'units' => $m->sortBy('unit_id')->groupBy('unit_id')->map(function($u) use ($total_value){
                            $unit_qty = $u->sum('ship_qty');
                            $unit_value = $u->sum('after_discount_ship_value');
                            return [
                                'total_qty' => $unit_qty,
                                'total_value' => $unit_value,
                                'pct' => $unit_value/$total_value
                            ];
                        })->all()
                    ];
                }
            })->all();
        }
        return $other_charges_unit_ratio;
    }


    private function wash_salary($excludeEmployeeIds,$startDate, $endDate,$locationIds,$sub_unit_id)
    {
        $specificAsIds = ['18C000040A','12F500059O','07H000148A','14K000168A','19A000239A',
        '12J020012C','19J000390A','15H000395A','10M000397A','10L000398A','22J025027D','23K000841A','23K503169O','24A075309L','24G090107M','24H010154B'];
        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', 'hs.hr_section_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', 'hd.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hd.coa_id', 'c.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereNotIn('s.location_id', $locationIds)
        ->whereIn('s.unit_id',[8,17])
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,s.salary_payable,s.total_payable,hd.hr_department_id,s.ot_status,s.as_id,
            hd.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hd.hr_department_name,hs.hr_section_name,".($sub_unit_id == 17 ? '1-IFNULL(hs.cew1_salary_ratio,1) as ratio' : 'COALESCE(hs.cew1_salary_ratio,1) as ratio' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.salary_payable) as new_salary_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.salary_payable as new_salary_payable' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.total_payable) as new_total_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.total_payable as new_total_payable' ).",
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', 'hs.hr_section_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', 'hd.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hd.coa_id', 'c.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereNotIn('s.location_id', $locationIds)
        ->whereIn('s.unit_id',[8,17])
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,s.salary_payable,s.total_payable,hd.hr_department_id,s.ot_status,s.as_id,
            hd.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hd.hr_department_name,hs.hr_section_name,".($sub_unit_id == 17 ? '1-IFNULL(hs.cew1_salary_ratio,1) as ratio' : 'COALESCE(hs.cew1_salary_ratio,1) as ratio' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.salary_payable) as new_salary_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.salary_payable as new_salary_payable' ).",
            ".($sub_unit_id == 17 ? '((1-IFNULL(hs.cew1_salary_ratio,1)) * s.total_payable) as new_total_payable' : 'COALESCE(hs.cew1_salary_ratio,1) * s.total_payable as new_total_payable' ).",
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();
        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());
        $salary = collect($temp_salary)->merge($month_salary);

        $salary = $salary->groupBy('month_year')->map(function($q){
            $ot_employee = $q->where('ot_status',1)->sum('new_salary_payable');
            $non_ot_employee = $q->where('ot_status','<>',1)->groupBy('coa_id')->map(function($s){
                return $s->sum('new_total_payable');
            })->all();
            return compact('ot_employee','non_ot_employee');
        })->all();

        return $salary;
    }

    private function common_employee_salary($excludeEmployeeIds,$startDate, $endDate,$locationIds)
    {
        $specificAsIds = ['18C000040A','12F500059O','07H000148A','14K000168A','19A000239A',
        '12J020012C','19J000390A','15H000395A','10M000397A','10L000398A','22J025027D','23K000841A','23K503169O','24A075309L','24G090107M','24H010154B','25B010171B'];
        // $temp_salary =  DB::table("hr_salary_temp as s")
        // ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        // ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        // ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        // ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        // ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        // ->where('s.emp_status', '<>', 5)
        // ->whereBetween(
        //     DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
        //     [$startDate, $endDate]
        // )
        // ->whereIn('s.location_id', $locationIds)
        // ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        // ->selectRaw("
        //     s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,(s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
        //     DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
        //     CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        // ")
        // ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.location_id', $locationIds)
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();
        $fcl2_temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where('s.unit_id',10)
        ->whereNotIn('s.location_id', $locationIds)
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $fcl2_month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_department as hs', 'hss.hr_subsec_department_id', '=', 'hs.hr_department_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_unit as u', 's.unit_id', '=', 'u.hr_unit_id')
        ->join('pms.chart_of_accounts as c', 'hs.coa_id', '=', 'c.id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where('s.unit_id',10)
        ->whereNotIn('s.location_id', $locationIds)
        ->whereNotIn('s.as_id', array_merge(config('base.ignore_salary'),$specificAsIds,$excludeEmployeeIds))
        ->selectRaw("
            s.unit_id,u.hr_unit_short_name,hb.as_name,(s.salary_payable+IFNULL(s.partial_amount,0)) as salary_payable,
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,hs.hr_department_id,s.ot_status,s.as_id,hs.coa_id,CONCAT(c.name,' (',c.code,')') as coa,hs.hr_department_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_',s.as_id,DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();
        // $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());
        $fcl2_month_salary = collect($fcl2_month_salary)->whereNotIn('gkey',collect($fcl2_temp_salary)->pluck('gkey')->all());
        $salary = $month_salary;
        // $salary = collect($temp_salary)->merge($month_salary);
        $fcl2_salary = collect($fcl2_temp_salary)->merge($fcl2_month_salary);

        $salary = $salary->merge($fcl2_salary);
        // $table = "<table border='1'>
        // <thead>
        // <tr>
        // <td>Unit</td>
        // <td>Department</td>
        // <td>Name</td>
        // <td>ID</td>
        // <td>OT Status</td>
        // <td>Amount</td>
        // <td>Ledger</td>

        // </tr>
        // </thead>
        // <tbody>";

        // foreach ($salary->groupBy('month_year')['Mar-25'] as $value) {
        //         $table .= "<tr>
        //         <td>{$value->hr_unit_short_name}</td>
        //         <td>{$value->hr_department_name}</td>
        //         <td>{$value->as_name}</td>
        //         <td>{$value->as_id}</td>
        //         <td>".($value->ot_status ? 'OT' : 'NON OT')."</td>
        //         <td>".($value->ot_status ? $value->salary_payable : $value->total_payable)."</td>
        //         <td>".($value->ot_status ? 'Wages (501010201)' : $value->coa)."</td>
        //         </tr>";
        // }
        // $table .= "</tbody>
        // </table>";
        // echo "<pre>";
        // echo $table;
        // exit;

        $salary = $salary->groupBy('month_year')->map(function($q){
            $ot_employee = $q->where('ot_status',1)->sum('salary_payable');
            $non_ot_employee = $q->where('ot_status','<>',1)->groupBy('coa_id')->map(function($s){
                return $s->sum('total_payable');
            })->all();
            $unit_wise_ot_employee = $q->where('ot_status',1)->groupBy('unit_id')->map(function($u){
                return $u->sum('salary_payable');
            })->all();
            $unit_wise_non_ot_employee = $q->where('ot_status','<>',1)->groupBy('unit_id')->map(function($u){
                return $u->groupBy('coa_id')->map(function($s){
                    return $s->sum('total_payable');
                })->all();
            })->all();
            return compact('ot_employee','non_ot_employee','unit_wise_ot_employee','unit_wise_non_ot_employee');
        })->all();
        return $salary;
    }

    private function mkt_employee_salary($startDate, $endDate, $ids)
    {

        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id', $ids)
        ->whereNotIn('s.location_id', [12,13,18,19])
        ->selectRaw("
        ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,s.unit_id,
            s.as_id,hb.as_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->leftJoin('hr_salary_add_deduct as d', 's.salary_add_deduct_id', '=', 'd.id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->whereIn('s.as_id',$ids)
        ->selectRaw("
            ((s.total_payable+IFNULL(s.stamp,0)+IFNULL(s.partial_amount,0)+IFNULL(d.advp_deduct,0) + IFNULL(d.cg_deduct,0) + IFNULL(d.others_deduct,0) + 
 IFNULL(d.tiffin_deduct,0) + IFNULL(d.night_deduct,0) + IFNULL(d.dinner_deduct,0) + 
 IFNULL(d.production_deduct,0)) - (IFNULL(s.tiffin_adjust,0)+IFNULL(s.iftar_adjust,0)+IFNULL(s.night_adjust,0))) as total_payable,s.unit_id,
            s.as_id,hb.as_name,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());

        $salary = collect($temp_salary)->merge($month_salary)->groupBy('month_year')->map(function($q){
            return [
                'group_total' => $q->sum('total_payable'),
                'unit_wise_total' => $q->groupBy('unit_id')->map(function($u){
                    return $u->sum('total_payable');
                })->all()
            ];
        })->all();
        return $salary;
    }

    private function foreign_employee_salary($unit_id,$startDate, $endDate)
    {
        $temp_salary =  DB::table("hr_salary_temp as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', '=', 'hd.hr_department_id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where([['s.unit_id', $unit_id],['hb.foreign_local','F']])
        ->selectRaw("
           (s.total_payable+IFNULL(s.stamp,0)) as total_payable,s.unit_id,
            s.as_id,hb.as_name,hd.coa_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary =  DB::table("hr_monthly_salary as s")
        ->join('hr_subsection as hss', 's.sub_section_id', '=', 'hss.hr_subsec_id')
        ->join('hr_section as hs', 'hss.hr_subsec_section_id', '=', 'hs.hr_section_id')
        ->join('hr_as_basic_info as hb', 's.as_id', '=', 'hb.associate_id')
        ->join('hr_department as hd', 'hss.hr_subsec_department_id', '=', 'hd.hr_department_id')
        ->where('s.emp_status', '<>', 5)
        ->whereBetween(
            DB::raw("STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d')"),
            [$startDate, $endDate]
        )
        ->where([['s.unit_id', $unit_id],['hb.foreign_local','F']])
        ->selectRaw("
            (s.total_payable+IFNULL(s.stamp,0)) as total_payable,s.unit_id,
            s.as_id,hb.as_name,hd.coa_id,
            DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y') as month_year,
            CONCAT_WS('_', s.as_id, DATE_FORMAT(STR_TO_DATE(CONCAT(s.year, '-', s.month, '-01'), '%Y-%m-%d'), '%b-%y')) as gkey
        ")
        ->get();

        $month_salary = collect($month_salary)->whereNotIn('gkey',collect($temp_salary)->pluck('gkey')->all());

        $salary = collect($temp_salary)->merge($month_salary)->groupBy('month_year')->map(function($q){
            return [
                'group_total' => $q->sum('total_payable'),
                'unit_wise_total' => $q->groupBy('unit_id')->map(function($u){
                    return $u->groupBy('coa_id')->map(function($s){
                        return $s->sum('total_payable');
                    })->all();
                })->all()
            ];
        })->all();
        return $salary;
    }


    private function marketing_salary_data_from_library($startDate, $endDate)
    {
        $data = MonthlyCommonSalary::selectRaw("
            DATE_FORMAT(STR_TO_DATE(CONCAT(year, '-',
                CASE month
                    WHEN 'Jan' THEN '01'
                    WHEN 'Feb' THEN '02'
                    WHEN 'Mar' THEN '03'
                    WHEN 'Apr' THEN '04'
                    WHEN 'May' THEN '05'
                    WHEN 'Jun' THEN '06'
                    WHEN 'Jul' THEN '07'
                    WHEN 'Aug' THEN '08'
                    WHEN 'Sep' THEN '09'
                    WHEN 'Oct' THEN '10'
                    WHEN 'Nov' THEN '11'
                    WHEN 'Dec' THEN '12'
                END, '-01'
            ), '%Y-%m-%d'), '%b-%y') as month_year,
            salary_data
        ")
        ->whereRaw("
            STR_TO_DATE(CONCAT(year, '-',
                CASE month
                    WHEN 'Jan' THEN '01'
                    WHEN 'Feb' THEN '02'
                    WHEN 'Mar' THEN '03'
                    WHEN 'Apr' THEN '04'
                    WHEN 'May' THEN '05'
                    WHEN 'Jun' THEN '06'
                    WHEN 'Jul' THEN '07'
                    WHEN 'Aug' THEN '08'
                    WHEN 'Sep' THEN '09'
                    WHEN 'Oct' THEN '10'
                    WHEN 'Nov' THEN '11'
                    WHEN 'Dec' THEN '12'
                END, '-01'
            ), '%Y-%m-%d') BETWEEN ? AND ?", [$startDate, $endDate])
        ->get()
        ->keyBy('month_year')->map(function($q){
            $marketing = $q->salary_data['marketing_team'] ?? [];
            return [
                'group_total' => $marketing['total_amount'] ?? 0,
                'unit_wise_total' => collect($marketing['employees'])->groupBy('as_unit_id')->map(function($e){
                    return $e->sum('salary');
                })->all()
            ];
        })->all();
        return $data;
    }

    private function income_data_library($startDate, $endDate)
    {
        $data = MonthlyCommonSalary::selectRaw("
            DATE_FORMAT(STR_TO_DATE(CONCAT(year, '-',
                CASE month
                    WHEN 'Jan' THEN '01'
                    WHEN 'Feb' THEN '02'
                    WHEN 'Mar' THEN '03'
                    WHEN 'Apr' THEN '04'
                    WHEN 'May' THEN '05'
                    WHEN 'Jun' THEN '06'
                    WHEN 'Jul' THEN '07'
                    WHEN 'Aug' THEN '08'
                    WHEN 'Sep' THEN '09'
                    WHEN 'Oct' THEN '10'
                    WHEN 'Nov' THEN '11'
                    WHEN 'Dec' THEN '12'
                END, '-01'
            ), '%Y-%m-%d'), '%b-%y') as month_year,
            income_data
        ")
        ->whereNotNull('income_data')
        ->whereRaw("
            STR_TO_DATE(CONCAT(year, '-',
                CASE month
                    WHEN 'Jan' THEN '01'
                    WHEN 'Feb' THEN '02'
                    WHEN 'Mar' THEN '03'
                    WHEN 'Apr' THEN '04'
                    WHEN 'May' THEN '05'
                    WHEN 'Jun' THEN '06'
                    WHEN 'Jul' THEN '07'
                    WHEN 'Aug' THEN '08'
                    WHEN 'Sep' THEN '09'
                    WHEN 'Oct' THEN '10'
                    WHEN 'Nov' THEN '11'
                    WHEN 'Dec' THEN '12'
                END, '-01'
            ), '%Y-%m-%d') BETWEEN ? AND ?", [$startDate, $endDate])
        ->get()
        ->keyBy('month_year')
        ->map(function($q){
           return collect($q->income_data)->map(function($q){
             $q['units'] = collect($q['units'])->keyBy('unit_id');
             return $q;
           })->keyBy('key')->all() ?? [];
        })->filter()->all();

        return $data;
    }

    public function group_ledgers(Request $request)
    {
        $startDate          = $request->months[0]['start'];
        $endDate            = $request->months[5]['end'];
        $unit_id            = $request->unit_id;
        $account_group_id   = $request->coa_id;
        $months             = $request->months;

        $expense_ledgers = DB::table('pms.chart_of_accounts')
            ->selectRaw("id,name,code,account_group_id")
            ->where('account_group_id', $account_group_id)
            ->where('code','<>','5020159')
            ->orderBy('code','asc')
            ->get();

        $bank_charge_transaction = DB::table('pms.entry_items as ei')
        ->join('pms.entries as e', 'ei.entry_id', '=', 'e.id')
        ->selectRaw("
           ei.chart_of_account_id, DATE_FORMAT(e.date, '%b-%y') as month,CONCAT_WS('-',ei.chart_of_account_id,DATE_FORMAT(e.date, '%b-%y')) as group_key,
            COALESCE(ROUND(ABS(SUM(IF(ei.debit_credit = 'D', ei.amount, -ei.amount))),0), 0) as amount
        ")
        ->whereIn('ei.chart_of_account_id', collect($expense_ledgers)->pluck('id')->all())
        ->whereBetween('e.date', [$startDate, $endDate])
        ->groupByRaw("ei.chart_of_account_id,DATE_FORMAT(e.date, '%b-%y')")
        ->get()
        ->keyBy('group_key');
        $ledger_data = [];
        $month_wise_total = [];
        foreach ($expense_ledgers as $key => $value) {
            foreach ($months as $month) {
                $gkey = "{$value->id}-{$month['month_year']}";
                if(!isset($ledger_data[$value->id]))
                {
                    $ledger_data[$value->id] = [
                        'id' => $value->id,
                        'code' => $value->code,
                        'name' => $value->name,
                        'account_group_id' => $value->account_group_id,
                        'months' => [],
                        'total_amount' => 0,
                    ];
                }
                $ledger_amount =  $month['rate'] > 0 ? round(($bank_charge_transaction[$gkey]->amount ?? 0) / $month['rate']) : 0;
                if(isset($ledger_data[$value->id]['months'][$month['month_year']]))
                {
                    $ledger_data[$value->id]['months'][$month['month_year']] +=  $ledger_amount;
                }else{
                    $ledger_data[$value->id]['months'][$month['month_year']] =  $ledger_amount;
                }
                if(isset($month_wise_total[$month['month_year']]))
                {
                    $month_wise_total[$month['month_year']] += $ledger_amount;
                }else{
                    $month_wise_total[$month['month_year']] = $ledger_amount;
                }
                $ledger_data[$value->id]['total_amount'] += $ledger_amount;
            }
        }
        return response()->json(compact('ledger_data','month_wise_total'));

    }


}
