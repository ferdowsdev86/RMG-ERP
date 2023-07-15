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

class ProductionStateFinancialService extends BaseService
{
    public $dailyProduction;

    public $start;

    public $financialData;

    public $narrations = [
        'cutting' => [
            'name' => 'Cutting',
            'narration' => 'WIP :: Cutting to Sewing'
        ],
        'sewing' => [
            'name' => 'Sewing',
            'narration' => 'WIP :: Sewing to Wash'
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
            'credit' => '102010302' // sewing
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

    public function gatherFinancialData(array $formData)
    {
        // dd($formData);
        

        $allowedOperationType = get_production_operation_ids_for_journal(); // 'Cutting', 'Sewing', 'Finishing', 'Wash'
        $packaingOperationType = get_packing_operation_id(); // 'Packing'

        $unitId = intval($formData['unit_id']);
        // $operationOut = intval($formData['opr_id']);
        $date = $formData['production_date'];

        $financialData = DB::table('daily_productions as dp')->select(
            // 'st.stl_no',
            'dp.po_id',
            'opr.opr_name',
            'dp.prod_qty',
            // 'bcost.order_id',
            // 'mpo.selling_fob',
            'mpo.country_fob',
            // 'bcost.uom',
            // 'bcost.consumption',
            // 'bcost.extra_percent'
        )
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
        ->leftJoin('mr_operation as opr', 'opr.opr_id', 'dp.mr_operation_type_id')
        // ->leftJoin('mr_order_bom_costing_booking as bcost', 'bcost.order_id', 'mpo.mr_order_entry_order_id')
        // ->leftJoin('mr_style as st', 'st.stl_id', 'dp.stl_id')
        // DailyProduction::select('po_id')
        ->where('dp.hr_unit_id', $unitId)
        ->where('dp.status', 'Out')
        ->whereIn('dp.mr_operation_type_id', $allowedOperationType)
        ->where('dp.prod_date', $date)
        ->get();

        $data = [];
        $data['value'] = [];

        $oprName = ['cutting', 'sewing', 'finishing', 'wash', 'packing'];

        foreach($oprName as $opr) {
            $data['value'][$opr] = [];
            $data['value'][$opr]['prod_qty']  = 0;
            $data['value'][$opr]['cost'] = 0;
        }

        $this->financialData = collect($financialData)->map(function ($fdata) use (&$data) {
            $oprName = strtolower($fdata->opr_name);
            
            // if (!isset($data['value'][$oprName])) {
            //     $data['value'][$oprName] = [];
            //     $data['value'][$oprName]['prod_qty']  = 0;
            //     $data['value'][$oprName]['cost'] = 0;
            // }

            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);

            $fdata->country_fob = floatval($fdata->country_fob);

            $data['value'][$oprName]['cost'] += $fdata->country_fob * $fdata->prod_qty;

            return $data;
        });

        // dd($financialData);

        $packingFinancialData = DB::table('mbm_production.pr_po_packing as pk')->select(
            'pk.po_id',
            'pk.packing_qty as prod_qty',
            'mpo.country_fob',
        )
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'pk.po_id')
        ->leftJoin('mr_order_entry as odr', 'mpo.mr_order_entry_order_id', 'odr.order_id')
        ->where('pk.packing_date', 'LIKE', $date.'%')
        ->where('odr.unit_id', $unitId)
        ->get();

        // $data['value']['packing'] = [];
        // $data['value']['packing']['prod_qty'] = 0;
        // $data['value']['packing']['cost'] = 0;

        collect($packingFinancialData)->map(function ($fdata) use (&$data) {
            $oprName = 'packing';

            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);

            $fdata->country_fob = floatval($fdata->country_fob);

            $data['value'][$oprName]['cost'] += $fdata->country_fob * $fdata->prod_qty;

            return $data;
        });
        // dump($data['value']);
        $data['value'] = collect($data['value'])->map(function ($d) {
            // dump(number_format($d['cost'], 2, '.', ''));
            $d['cost'] = number_format($d['cost'], 2, '.', '');

            return $d;
        });
        // die;

        $data['type'] = 'success';
        
        return $data;
    }

    public function generateJournal(array $formData, $financeService) {
        $data = $this->gatherFinancialData($formData);
        $cost = $data['value'][$formData['operation']]['cost'];
        // dd($data['value'][$formData['operation']]);
        $operationOut = $formData['operation'];
        $debitAccount = $this->journalMap[$formData['operation']]['debit'];
        $creditAccount = $this->journalMap[$formData['operation']]['credit'];
        
        $unitName = Unit::select('hr_unit_short_name')->where('hr_unit_id', intval($formData['unit_id']))->first()->hr_unit_short_name;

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
                'value' => $formData['production_date']
            ],
            [
                'key' => 'Production Quantity',
                'value' => $data['value'][$operationOut]['prod_qty']
            ],
            [
                'key' => 'Operation',
                'value' => $operationOut
            ]
        ];

        // dd($journalInfo);
        return $this->issueJournal($formData, $journalInfo, $financeService);
    }

    public function issueJournal(array $formData, $journalInfo, $financeService)
    {
        DB::beginTransaction();
        try {
            // $operationOut = get_operation_id_by_name($formData['operation']);
            $operationOut = $formData['operation'];

            $systemExchangeRates = $financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;
            
            $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
            $json_details = $journalInfo['item_details'];
            $item_data = [];
            $json_data = (object)[
                'source_point' => $this->narrations[$operationOut] ? $this->narrations[$operationOut]['narration'] : 'WIP :: ',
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
                'narration' => '',
                'subject_id' => 'daily_productions',
                'subject_type' => 'table',
            ]);

            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $journalInfo['credit_account_id'],
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => '',
                'subject_id' => 'daily_productions',
                'subject_type' => 'table',
            ]);
        
            $notes = $this->narrations[$operationOut] ? $this->narrations[$operationOut]['narration'] : 'WIP :: ';
            // DB::connection()->enableQueryLog();

            // checking if there is any existing journal with unit id, production date, operation
            $allUnitJournalEntries = DB::table('pms.entries')->where('date', $formData['production_date'])->where('notes', $notes)->get();
            
            // $queries = DB::getQueryLog();
            // dd($queries);
            // dd($allUnitJournalEntries);

            $unitName = Unit::select('hr_unit_short_name')->where('hr_unit_id', intval($formData['unit_id']))->first()->hr_unit_short_name;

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
                    if ($details->key == 'Production Date' && $details->value == $formData['production_date']) {
                        // dump('match Production Date');
                        $productionDateMatch = $entries->id;
                    }
                    if ($details->key == 'Operation' && $details->value == $formData['operation']) {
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
                $result = $financeService->saveLedgerEntries(5, $formData['production_date'], 1, '', $notes, $item_data, $exchangeRateId, 0, 0, 0, 0, $json_data);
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
