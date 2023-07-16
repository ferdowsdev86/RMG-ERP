<?php

namespace App\Services\Production;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Events\HourlyOutputUpdated;
use Illuminate\Support\Facades\Log;
use App\Events\HourlyOutputInserted;
use App\Models\Hr\Unit;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\ProductionTracking\HourlyProductionOutput;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Models\ProductionTracking\Sewing\DailyProductionSize;
use App\Services\Finance\FinanceService;

class ProductionStateFinancialService extends BaseService
{
    public $dailyProduction;

    public $start;

    public $financialData;

    public $financialDataRaw;

    public $narrations = [
        'cutting' => [
            'name' => 'Cutting',
            'narration' => 'WIP :: Cutting to Sewing'
        ],
        'sewing' => [
            'name' => 'Sewing',
            'narration' => 'WIP :: Sewing to Wash',
            'details' => [
                'nonwash' => 'WIP :: Sewing to Finishing',
                'wash' => 'WIP :: Sewing to Wash'
            ]
        ],
        'wash' => [
            'name' => 'Wash',
            'narration' => 'WIP :: Wash to Finishing'
        ],
        'finishing' => [
            'name' => 'Finishing',
            'narration' => 'WIP :: Finishing to Packing'
        ],
        'packing' => [
            'name' => 'Packing',
            'narration' => 'WIP :: Packing to FOQ'
        ],
    ];

    public $journalMap = [
        'cutting' => [
            'debit' => '102010302', // sewing
            'credit' => '102010301' // cutting
        ],
        'sewing' => [
            'debit' => '102010303', // wash
            'credit' => '102010302', // sewing
            'details' => [
                'nonwash' => [
                    'debit' => '102010304', // wash
                    'credit' => '102010302', // sewing
                ],
                'wash' => [
                    'debit' => '102010303', // wash
                    'credit' => '102010302', // sewing
                ]
            ]
        ],
        'wash' => [
            'debit' => '102010304', // finishing
            'credit' => '102010303' // wash
        ],
        'finishing' => [
            'debit' => '102010305', // packing
            'credit' => '102010304' // finishing
        ],
        'packing' => [
            'debit' => '1020104', // faq Finish goods
            'credit' => '102010305' // packing
        ],
    ];

    public function __construct(DailyProduction $dailyProduction)
    {
        $this->dailyProduction = $dailyProduction;
    }

    /**
     * Gather Financial Data function
     *
     * @param array $formData
     * @return array
     */
    public function gatherFinancialData(array $formData): array
    {
        // dd($formData);
        

        
        
        
        $allowedOperationType = get_production_operation_ids_for_journal(); // 'Cutting', 'Sewing', 'Finishing', 'Wash'
        $packaingOperationType = get_packing_operation_id(); // 'Packing'

        $unitId = intval($formData['unit_id']);
        // $operationOut = intval($formData['opr_id']);
        $date = $formData['production_date'];


        //======================================================================================================================//

        $x = DB::table('daily_productions as dp')->select('dp.po_id', 'dp.prod_qty','dp.mr_operation_type_id')
            ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
            ->leftJoin('mr_operation as opr', 'opr.opr_id', 'dp.mr_operation_type_id')
            ->where('dp.hr_unit_id', $unitId)
            ->where('dp.status', 'Out')
            ->whereIn('dp.mr_operation_type_id', $allowedOperationType)
            ->where('dp.prod_date', $date)->get();
            //->groupBy('mr_operation_type_id');

            $pos = [];
            $poQty = [];
        $xCollection = collect($x)->map(function ($z) use (&$pos, &$poQty) {
            // dd($z);
            $poQty;
            $pos[$z->mr_operation_type_id][] = $z->po_id;
        });
        dump($pos);
        dd($x);

        //======================================================================================================================//
        

        $financialData = DB::table('daily_productions as dp')->select(
            // 'st.stl_no',
            'dp.po_id',
            'mpo.po_no',
            'opr.opr_name',
            'dp.prod_qty',
            // 'bcost.order_id',
            // 'mpo.selling_fob',
            // 'mpo.country_fob',
            'bocost.agent_fob',
            'optcost.opr_type',
            // 'bcost.uom',
            // 'bcost.consumption',
            // 'bcost.extra_percent'
        )
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
        ->leftJoin('mr_operation as opr', 'opr.opr_id', 'dp.mr_operation_type_id')
        ->leftJoin('mr_order_bom_other_costing as bocost', 'bocost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
        ->leftJoin('mr_order_operation_n_cost as optcost', 'optcost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
        // ->leftJoin('mr_order_bom_costing_booking as bcost', 'bcost.order_id', 'mpo.mr_order_entry_order_id')
        // ->leftJoin('mr_style as st', 'st.stl_id', 'dp.stl_id')
        // DailyProduction::select('po_id')
        ->where('dp.hr_unit_id', $unitId)
        ->where('dp.status', 'Out')
        ->whereIn('dp.mr_operation_type_id', $allowedOperationType)
        ->where('dp.prod_date', $date)
        ->get();
            // dd($financialData);
        $data = [];
        $data['value'] = [];

        $oprName = ['cutting', 'sewing', 'finishing', 'wash', 'packing'];

        foreach($oprName as $opr) {
            $data['value'][$opr] = [];
            $data['value'][$opr]['po_info'] = '';
            $data['value'][$opr]['prod_qty']  = 0;
            $data['value'][$opr]['cost'] = 0.0;
            if ($opr == 'sewing') {
                $data['value'][$opr]['details'] = [];
                $data['value'][$opr]['details']['wash'] = [];
                $data['value'][$opr]['details']['wash']['po_info'] = '';
                $data['value'][$opr]['details']['wash']['prod_qty'] = 0;
                $data['value'][$opr]['details']['wash']['cost'] = 0.0;
                $data['value'][$opr]['details']['nonwash'] = [];
                $data['value'][$opr]['details']['nonwash']['po_info'] = '';
                $data['value'][$opr]['details']['nonwash']['prod_qty'] = 0;
                $data['value'][$opr]['details']['nonwash']['cost'] = 0.0;
            }
        }

        $this->financialData = collect($financialData)->map(function ($fdata) use (&$data) {
            $oprName = strtolower($fdata->opr_name);
            if ($oprName == 'sewing') {
                if ($fdata->opr_type == get_operation_id_by_name('wash')) { // check the po is washable or non washable
                    $data['value'][$oprName]['details']['wash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $fdata->agent_fob . ', ';
                    $data['value'][$oprName]['details']['wash']['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);
                    $fdata->agent_fob = floatval($fdata->agent_fob);
                    $data['value'][$oprName]['details']['wash']['cost'] += $fdata->agent_fob * $fdata->prod_qty;
                } else {
                    $data['value'][$oprName]['details']['nonwash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $fdata->agent_fob . ', ';
                    $fdata->prod_qty = intval($fdata->prod_qty);
                    $data['value'][$oprName]['details']['nonwash']['prod_qty'] += $fdata->prod_qty;
                    $fdata->agent_fob = floatval($fdata->agent_fob);
                    $data['value'][$oprName]['details']['nonwash']['cost'] += $fdata->agent_fob * $fdata->prod_qty;
                }
                
            }
            // if (!isset($data['value'][$oprName])) {
            //     $data['value'][$oprName] = [];
            //     $data['value'][$oprName]['prod_qty']  = 0;
            //     $data['value'][$oprName]['cost'] = 0;
            // }
            $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $fdata->agent_fob . ', ';
            // $data['value'][$oprName]['agent_fob'][] = $fdata->agent_fob;
            $fdata->prod_qty = intval($fdata->prod_qty);
            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty;

            $fdata->agent_fob = floatval($fdata->agent_fob);

            $data['value'][$oprName]['cost'] += $fdata->agent_fob * $fdata->prod_qty;

            return $data;
        });

        $packingFinancialData = DB::table('mbm_production.pr_po_packing as pk')->select(
            'pk.po_id',
            'mpo.po_no',
            'pk.packing_qty as prod_qty',
            // 'mpo.country_fob',
            'bocost.agent_fob',
        )
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'pk.po_id')
        ->leftJoin('mr_order_entry as odr', 'mpo.mr_order_entry_order_id', 'odr.order_id')
        ->leftJoin('mr_order_bom_other_costing as bocost', 'bocost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
        ->where('pk.packing_date', 'LIKE', $date.'%')
        ->where('odr.unit_id', $unitId)
        ->get();

        // $data['value']['packing'] = [];
        // $data['value']['packing']['prod_qty'] = 0;
        // $data['value']['packing']['cost'] = 0;

        collect($packingFinancialData)->map(function ($fdata) use (&$data) {
            $oprName = 'packing';

            $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $fdata->agent_fob . ', '  ;
            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);

            $fdata->agent_fob = floatval($fdata->agent_fob);

            $data['value'][$oprName]['cost'] += $fdata->agent_fob * $fdata->prod_qty;

            return $data;
        });
        // dump($data['value']);
        $data['value'] = collect($data['value'])->map(function ($d) {
            // dump(number_format($d['cost'], 2, '.', ''));
            $d['cost'] = number_format($d['cost'], 2, '.', '');

            return $d;
        });

        $data['type'] = 'success';
        
        return $data;
    }

    /**
     * Generate Journal Info
     *
     * @param float $cost
     * @param string $debitAccount
     * @param string $creditAccount
     * @param string $unitName
     * @param string $productonDate
     * @param int $productionQty
     * @param string $operationOut
     * @param string $poInfo
     * @return array
     */
    private function _generateJournalInfo(float $cost, string $debitAccount, string $creditAccount, string $unitName, string $productonDate, int $productionQty, string $operationOut, string $poInfo): array
    {
        $journalInfo = [];
        $journalInfo['narration'] = '';
        $journalInfo['price'] = $cost;
        $journalInfo['debit_account_id'] = coa_info($debitAccount)->id??'';
        $journalInfo['credit_account_id'] = coa_info($creditAccount)->id??'';
        $journalInfo['item_details'] = [
            [
                'key' => 'Unit',
                'value' => $unitName
            ],
            [
                'key' => 'Production Date',
                'value' => $productonDate
            ],
            [
                'key' => 'Production Quantity',
                'value' => $productionQty
            ],
            [
                'key' => 'Total Price',
                'value' => '$' . $cost
            ],
            [
                'key' => 'Operation',
                'value' => $operationOut
            ],
            [
                'key' => 'PO Information\'s',
                'value' => rtrim($poInfo, ', ')
            ]
        ];

        return $journalInfo;
    }

    /**
     * Generate Journal
     *
     * @param array $formData
     * @param FinanceService $financeService
     * @return array
     */
    public function generateJournal(array $formData, FinanceService $financeService): array
    {
        $unitId = intval($formData['unit_id']);
        $unitName = Unit::select('hr_unit_short_name')->where('hr_unit_id', intval($formData['unit_id']))->first()->hr_unit_short_name;
        $data = $this->gatherFinancialData($formData);
        $productionDate = $formData['production_date'];
        $operationOut = $formData['operation'];

        if ($formData['operation'] == 'sewing') {
            if ($data['value'][$formData['operation']]['details']['wash']['prod_qty'] > 0) {

                $cost = floatval($data['value'][$formData['operation']]['details']['wash']['cost']);
                $poInfo = $data['value'][$formData['operation']]['details']['wash']['po_info'];
                $productionQty = intval($data['value'][$operationOut]['details']['wash']['prod_qty']);

                $debitAccount = $this->journalMap[$formData['operation']]['details']['wash']['debit'];
                $creditAccount = $this->journalMap[$formData['operation']]['details']['wash']['credit'];
                $narration = $this->narrations[$operationOut]['details']['wash'] ? $this->narrations[$operationOut]['narration']['details']['wash'] : 'WIP :: ';

                $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo);
            }
            if ($data['value'][$formData['operation']]['details']['nonwash']['prod_qty'] > 0) {

                $cost = floatval($data['value'][$formData['operation']]['details']['nonwash']['cost']);
                $poInfo = $data['value'][$formData['operation']]['details']['nonwash']['po_info'];
                $productionQty = intval($data['value'][$operationOut]['details']['nonwash']['prod_qty']);

                $debitAccount = $this->journalMap[$formData['operation']]['details']['nonwash']['debit'];
                $creditAccount = $this->journalMap[$formData['operation']]['details']['nonwash']['credit'];
                $narration = $this->narrations[$operationOut]['details']['wash'] ? $this->narrations[$operationOut]['details']['nonwash'] : 'WIP :: ';

                $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo);
            }
        } else {
            $cost = floatval($data['value'][$formData['operation']]['cost']);
            $poInfo = $data['value'][$formData['operation']]['po_info'];
            $productionQty = intval($data['value'][$operationOut]['prod_qty']);

            $debitAccount = $this->journalMap[$formData['operation']]['debit'];
            $creditAccount = $this->journalMap[$formData['operation']]['credit'];
            $narration = $this->narrations[$operationOut] ? $this->narrations[$operationOut]['narration'] : 'WIP :: ';

            $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo);
        }

        return $this->_issueJournal($journalInfo, $financeService, $productionDate, $operationOut, $unitId, $narration);
    }

    /**
     * Issue Journal
     *
     * @param array $journalInfo
     * @param FinanceService $financeService
     * @param string $productionDate
     * @param string $operationOut
     * @param int $unitId
     * @param string $narration
     * @return array
     */
    private function _issueJournal(array $journalInfo, FinanceService $financeService, string $productionDate, string $operationOut, int $unitId, string $narration): array
    {
        DB::beginTransaction();
        try {

            $systemExchangeRates = $financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            
            $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $narration,
                'show_json_data' => 1,
                'details' => $json_details,
                'subject_id' => 'daily_productions',
                'subject_type' => 'table',
            ];
            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'type' => $operationOut,
                'narration' => '',
                'subject_id' => 'daily_productions',
                'subject_type' => 'table',
            ]);

            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'type' => $operationOut,
                'narration' => '',
                'subject_id' => 'daily_productions',
                'subject_type' => 'table',
            ]);
        
            $notes = $narration;
            // DB::connection()->enableQueryLog();

            // checking if there is any existing journal with unit id, production date, operation
            $allUnitJournalEntries = DB::table('pms.entries')->where('date', $productionDate)->where('notes', $notes)->get();
            
            // $queries = DB::getQueryLog();
            // dd($queries);
            // dd($allUnitJournalEntries);

            $unitName = Unit::select('hr_unit_short_name')->where('hr_unit_id', $unitId)->first()->hr_unit_short_name;

            $isUpdatable = false;
            $unitMatch = false;
            $productionDateMatch = false;
            $operationMatch = false;
            foreach($allUnitJournalEntries as $entries) {
                $jsonDetails = json_decode($entries->json_details);

                foreach($jsonDetails as $details) {
                    // dump($details->key);
                    // dump($details);
                    if ($details->key == 'Unit' && $details->value == $unitName) {
                        // dump('match Unit');
                        $unitMatch = $entries->id;
                    }
                    if ($details->key == 'Production Date' && $details->value == $productionDate) {
                        // dump('match Production Date');
                        $productionDateMatch = $entries->id;
                    }
                    if ($details->key == 'Operation' && $details->value == $operationOut) {
                        // dump('match Operation');
                        $operationMatch = $entries->id;
                    }
                }
            }
            // dd($unitMatch);
            if ($unitMatch != false && $productionDateMatch != false && $operationMatch != false
            && $unitMatch == $productionDateMatch && $unitMatch == $operationMatch) {
                $isUpdatable = true;
            }
            // dd($isUpdatable);
            if ($isUpdatable) {
                $unitMatch = intval($unitMatch);
                // $x = DB::table('pms.entries')->where('id', $unitMatch)->first();
                // dd($x);
                $entry = Entry::find($unitMatch);
                $entry->debit = collect($item_data)->sum('debit');
                $entry->credit = collect($item_data)->sum('credit');
                $entry->json_details = $json_details;
                $entry->updated_by = auth()->user()->id;
                $entry->save();
                
                $entry->items->each(function($item) use ($total_amount) {
                    $item->amount = $total_amount;
                    $item->updated_by = auth()->user()->id;
                    $item->save();
                });

                DB::commit();

                return [
                    'success' => true,
                    'message' => "Entry Has been saved successfully.",
                    'entry' => $entry
                ];
            } else {
                // dump('hi');die;
                $result = $financeService->saveLedgerEntries(5, $productionDate, 1, '', $operationOut, $item_data, $exchangeRateId, 0, 0, 0, 0, $json_data);
                DB::commit();
                return $result;
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
        
    }
}
