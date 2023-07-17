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
        $allowedOperationType = get_production_operation_ids_for_journal(); // 'Cutting', 'Sewing', 'Finishing', 'Wash'
        $packaingOperationType = get_packing_operation_id(); // 'Packing'

        $unitId = intval($formData['unit_id']);
        $date = $formData['production_date'];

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

        /***************************************** */
        /***************** cutting *****************/
        /***************************************** */
        $cuttingOprId = get_operation_id_by_name('cutting');

        $dailyProductions = DB::table('daily_productions as dp')->select('dp.po_id', 'dp.prod_qty','dp.mr_operation_type_id', 'mpo.mr_order_entry_order_id as order_id')
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
        ->where('dp.hr_unit_id', $unitId)
        ->where('dp.status', 'Out')
        ->where('dp.prod_date', $date)->get();

        $cuttingInfo = collect($dailyProductions)->where('mr_operation_type_id', $cuttingOprId);
        $cuttingOrderId = array_unique(array_column($cuttingInfo->toArray(), 'order_id'));
       
        $getFabric = DB::table('mr_order_bom_costing_booking as bcost')
                        ->select('bcost.order_id', 'bcost.mr_material_category_mcat_id', 'bcost.uom', 'bcost.consumption', 'bcost.extra_percent', 'bcost.precost_unit_price', 'mpo.po_id', 'mpo.po_no', 'dp.prod_qty')
                        ->leftJoin('mr_purchase_order as mpo', 'mpo.mr_order_entry_order_id', 'bcost.order_id')
                        ->leftJoin('daily_productions as dp', 'dp.order_id', 'bcost.order_id')
                        ->whereIn('bcost.order_id', $cuttingOrderId)
                        ->where('bcost.mr_material_category_mcat_id', 1)
                        ->orderBy('bcost.id', 'asc')
                        ->distinct('bcost.mr_material_category_mcat_id')
                        ->get();

        $getFabric = collect($getFabric)->map(function($getF) {
            $p = (object)[];
            $p->po_no = $getF->po_no;
            $p->order_id = $getF->order_id;
            // (consumption + consumption * extra percent / 100) * per unit cost
            $p->per_unit_price = (floatval($getF->consumption) + floatval($getF->consumption) * (floatval($getF->extra_percent)/100)) * floatval($getF->precost_unit_price);

            return $p;
        })->keyBy('order_id');

        $cuttingInfo = collect($cuttingInfo)->map(function($q)use($getFabric){
            $price = $getFabric[$q->order_id]->per_unit_price??0;
            $q->cost = $q->prod_qty * $price;
            $q->po_no = $getFabric[$q->order_id]->po_no;

            return $q;
        });

        $cuttingInfo = collect($cuttingInfo)->map(function($cutting) use (&$data) {
            $oprName = 'cutting';

            $data['value'][$oprName]['po_info'] .= $cutting->po_no . ' - ' . $cutting->prod_qty . ' - ' . $cutting->cost . ', ';
            $data['value'][$oprName]['prod_qty'] += $cutting->prod_qty;
            $data['value'][$oprName]['cost'] += $cutting->cost;
        });
       
        $allowedOperationType = $allowedOperationType->toArray();
        $cuttingOrpKey = array_search($cuttingOprId, $allowedOperationType);

        if ($cuttingOrpKey!==false) {
            unset($allowedOperationType[$cuttingOrpKey]); // remove the cutting operation id from allowed operation type as cutting data already gathered above
        }

        /***************************************** */
        /****************** wash *******************/
        /***************************************** */
        $oprName = 'wash';
        $washOprId = get_operation_id_by_name($oprName);

        $washFinancialData = DB::table('daily_productions as dp')->select(
            'dp.po_id',
            'mpo.po_no',
            'mpo.mr_order_entry_order_id as order_id',
            'opr.opr_name',
            'dp.prod_qty',
            'optcost.opr_type',
            'bcost.uom',
            'bcost.consumption',
            'bcost.extra_percent',
            'bcost.precost_unit_price'
        )
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
        ->leftJoin('mr_operation as opr', 'opr.opr_id', 'dp.mr_operation_type_id')
        ->leftJoin('mr_order_bom_other_costing as bocost', 'bocost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
        ->leftJoin('mr_order_operation_n_cost as optcost', 'optcost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
        ->leftJoin('mr_order_bom_costing_booking as bcost', 'bcost.order_id', 'mpo.mr_order_entry_order_id')
        ->where('dp.hr_unit_id', $unitId)
        ->where('dp.status', 'Out')
        ->where('dp.mr_operation_type_id', $washOprId)
        ->where('dp.prod_date', $date)
        ->get();

        // $cuttingInfo = collect($washFinancialData)->where('mr_operation_type_id', $cuttingOprId);
        $washOrderId = array_unique(array_column($washFinancialData->toArray(), 'order_id'));

        $washOtherCosts = DB::table('mr_order_operation_n_cost')
                            ->select('mr_order_entry_order_id', 'unit_price')
                            ->whereIn('mr_order_entry_order_id', $washOrderId)
                            ->get()->keyBy('mr_order_entry_order_id');
        
        // dump($washOtherCosts);

        $data['value']['wash']['wash_info'] = '';
        collect($washFinancialData)->map(function ($fdata) use (&$data, $washOtherCosts, $oprName) {
            $otherCost = 0;
            if (isset($washOtherCosts[$fdata->order_id]) && $washOtherCosts[$fdata->order_id]->unit_price) {
                $otherCost = $washOtherCosts[$fdata->order_id]->unit_price;
            }
            // dd($otherCost);
            // dd($washOtherCosts[$fdata->order_id]);
            // $oprName = strtolower($oprName);
            // if ($oprName == 'sewing') {
                // if (!isset($data['value'][$oprName]['details'])) { $data['value'][$oprName]['details'] = []; }

                // if (!isset($data['value'][$oprName]['details']['wash'])) { $data['value'][$oprName]['details']['wash'] = []; }
                // if (!isset($data['value'][$oprName]['details']['wash']['wash_info'])) { $data['value'][$oprName]['details']['wash']['wash_info'] = ''; }
                // if (!isset($data['value'][$oprName]['details']['wash']['po_info'])) { $data['value'][$oprName]['details']['wash']['po_info'] = ''; }
                // if (!isset($data['value'][$oprName]['details']['wash']['prod_qty'])) { $data['value'][$oprName]['details']['wash']['prod_qty'] = 0; }
                // if (!isset($data['value'][$oprName]['details']['wash']['cost'])) { $data['value'][$oprName]['details']['wash']['cost'] = 0.0; }

                // if (!isset($data['value'][$oprName]['details']['nonwash'])) { $data['value'][$oprName]['details']['nonwash'] = []; }
                // if (!isset($data['value'][$oprName]['details']['nonwash']['po_info'])) { $data['value'][$oprName]['details']['nonwash']['po_info'] = ''; }
                // if (!isset($data['value'][$oprName]['details']['nonwash']['prod_qty'])) { $data['value'][$oprName]['details']['nonwash']['prod_qty'] = 0; }
                // if (!isset($data['value'][$oprName]['details']['nonwash']['cost'])) { $data['value'][$oprName]['details']['nonwash']['cost'] = 0.0; }
                // dd($data['value'][$oprName]);
            // if ($fdata->opr_type == get_operation_id_by_name('wash')) { // check the po is washable or non washable
            //     // (consumption + consumption * extra percent / 100) * per unit cost
            //     $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
            //     $unitPrice += $otherCost;
            //     $data['value'][$oprName]['details']['wash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
            //     $data['value'][$oprName]['details']['wash']['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);
                
            //     $data['value'][$oprName]['details']['wash']['cost'] += $unitPrice * $fdata->prod_qty;
            // } else {
            //     $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
            //     $data['value'][$oprName]['details']['nonwash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
            //     $fdata->prod_qty = intval($fdata->prod_qty);
            //     $data['value'][$oprName]['details']['nonwash']['prod_qty'] += $fdata->prod_qty;
                
            //     $data['value'][$oprName]['details']['nonwash']['cost'] += $unitPrice * $fdata->prod_qty;
            // }
            // }

            // (consumption + consumption * extra percent / 100) * per unit cost
            $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
            $unitPrice += $otherCost; 
            $data['value'][$oprName]['wash_info'] .= $fdata->order_id . ' - ' . $otherCost;
            $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
            // $data['value'][$oprName]['agent_fob'][] = $fdata->agent_fob;
            $fdata->prod_qty = intval($fdata->prod_qty);
            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty;

            // $fdata->agent_fob = floatval($fdata->agent_fob);
            $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;

            return $data;
        });

        // dd($washOtherCosts);

        $washOrpKey = array_search($washOprId, $allowedOperationType);

        if ($washOrpKey!==false) {
            unset($allowedOperationType[$washOrpKey]); // remove the wash operation id from allowed operation type as wash data already gathered above
        }

        // sewing and finishing
        $financialData = DB::table('daily_productions as dp')->select(
                                'dp.po_id',
                                'mpo.po_no',
                                'opr.opr_name',
                                'dp.prod_qty',
                                'optcost.opr_type',
                                'bcost.uom',
                                'bcost.consumption',
                                'bcost.extra_percent',
                                'bcost.precost_unit_price'
                            )
                            ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
                            ->leftJoin('mr_operation as opr', 'opr.opr_id', 'dp.mr_operation_type_id')
                            ->leftJoin('mr_order_bom_other_costing as bocost', 'bocost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
                            ->leftJoin('mr_order_operation_n_cost as optcost', 'optcost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
                            ->leftJoin('mr_order_bom_costing_booking as bcost', 'bcost.order_id', 'mpo.mr_order_entry_order_id')
                            ->where('dp.hr_unit_id', $unitId)
                            ->where('dp.status', 'Out')
                            ->whereIn('dp.mr_operation_type_id', $allowedOperationType)
                            ->where('dp.prod_date', $date)
                            ->get();

        $this->financialData = collect($financialData)->map(function ($fdata) use (&$data) {
            $oprName = strtolower($fdata->opr_name);
            if ($oprName == 'sewing') {
                if ($fdata->opr_type == get_operation_id_by_name('wash')) { // check the po is washable or non washable
                    // (consumption + consumption * extra percent / 100) * per unit cost
                    $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
                    $data['value'][$oprName]['details']['wash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
                    $data['value'][$oprName]['details']['wash']['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);
                    
                    $data['value'][$oprName]['details']['wash']['cost'] += $unitPrice * $fdata->prod_qty;
                } else {
                    $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
                    $data['value'][$oprName]['details']['nonwash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
                    $fdata->prod_qty = intval($fdata->prod_qty);
                    $data['value'][$oprName]['details']['nonwash']['prod_qty'] += $fdata->prod_qty;
                    
                    $data['value'][$oprName]['details']['nonwash']['cost'] += $unitPrice * $fdata->prod_qty;
                }
            }

            // (consumption + consumption * extra percent / 100) * per unit cost
            $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
            $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
            // $data['value'][$oprName]['agent_fob'][] = $fdata->agent_fob;
            $fdata->prod_qty = intval($fdata->prod_qty);
            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty;

            // $fdata->agent_fob = floatval($fdata->agent_fob);
            $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;

            return $data;
        });

        // $oprName = ['sewing', 'finishing', 'packing'];

        // foreach($oprName as $opr) {
        //     $data['value'][$opr] = [];
        //     $data['value'][$opr]['po_info'] = '';
        //     $data['value'][$opr]['prod_qty']  = 0;
        //     $data['value'][$opr]['cost'] = 0.0;
        //     if ($opr == 'sewing') {
        //         $data['value'][$opr]['details'] = [];
        //         $data['value'][$opr]['details']['wash'] = [];
        //         $data['value'][$opr]['details']['wash']['po_info'] = '';
        //         $data['value'][$opr]['details']['wash']['prod_qty'] = 0;
        //         $data['value'][$opr]['details']['wash']['cost'] = 0.0;
        //         $data['value'][$opr]['details']['nonwash'] = [];
        //         $data['value'][$opr]['details']['nonwash']['po_info'] = '';
        //         $data['value'][$opr]['details']['nonwash']['prod_qty'] = 0;
        //         $data['value'][$opr]['details']['nonwash']['cost'] = 0.0;
        //     }
        // }

        // $this->financialData = collect($financialData)->map(function ($fdata) use (&$data) {
        //     $oprName = strtolower($fdata->opr_name);
        //     if ($oprName == 'sewing') {
        //         if ($fdata->opr_type == get_operation_id_by_name('wash')) { // check the po is washable or non washable
        //             // (consumption + consumption * extra percent / 100) * per unit cost
        //             $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
        //             $data['value'][$oprName]['details']['wash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
        //             $data['value'][$oprName]['details']['wash']['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);
                    
        //             $data['value'][$oprName]['details']['wash']['cost'] += $unitPrice * $fdata->prod_qty;
        //         } else {
        //             $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
        //             $data['value'][$oprName]['details']['nonwash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
        //             $fdata->prod_qty = intval($fdata->prod_qty);
        //             $data['value'][$oprName]['details']['nonwash']['prod_qty'] += $fdata->prod_qty;
                    
        //             $data['value'][$oprName]['details']['nonwash']['cost'] += $unitPrice * $fdata->prod_qty;
        //         }
        //     }

        //     // (consumption + consumption * extra percent / 100) * per unit cost
        //     $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);
        //     $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
        //     // $data['value'][$oprName]['agent_fob'][] = $fdata->agent_fob;
        //     $fdata->prod_qty = intval($fdata->prod_qty);
        //     $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty;

        //     // $fdata->agent_fob = floatval($fdata->agent_fob);
        //     $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;

        //     return $data;
        // });

        /***************************************** */
        /***************** packing *****************/
        /***************************************** */
        $packingFinancialData = DB::table('mbm_production.pr_po_packing as pk')->select(
            'pk.po_id',
            'mpo.po_no',
            'pk.packing_qty as prod_qty',
            'bcost.consumption',
            'bcost.extra_percent',
            'bcost.precost_unit_price'
        )
        ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'pk.po_id')
        ->leftJoin('mr_order_entry as odr', 'mpo.mr_order_entry_order_id', 'odr.order_id')
        ->leftJoin('mr_order_bom_other_costing as bocost', 'bocost.mr_order_entry_order_id', 'mpo.mr_order_entry_order_id')
        ->leftJoin('mr_order_bom_costing_booking as bcost', 'bcost.order_id', 'mpo.mr_order_entry_order_id')
        ->where('pk.packing_date', 'LIKE', $date.'%')
        ->where('odr.unit_id', $unitId)
        ->get();

        collect($packingFinancialData)->map(function ($fdata) use (&$data) {
            $oprName = 'packing';
            // (consumption + consumption * extra percent / 100) * per unit cost 
            $unitPrice = (floatval($fdata->consumption) + (floatval($fdata->consumption) * floatval($fdata->extra_percent) / 100)) * floatval($fdata->precost_unit_price);

            $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', '  ;
            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);
           
            $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;

            return $data;
        });
        
        $data['value'] = collect($data['value'])->map(function ($d) {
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
    private function _generateJournalInfo(float $cost, string $debitAccount, string $creditAccount, string $unitName, string $productonDate, int $productionQty, string $operationOut, string $poInfo, string $washInfo = ''): array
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

        if (strlen($washInfo) > 0) {
            $journalInfo['item_details'][] = [
                'key' => 'Wash Info',
                'value' => rtrim($washInfo)
            ];
        }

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
        // $data = $this->gatherFinancialData($formData);
        $productionDate = $formData['production_date'];
        $operationOut = $formData['operation'];
        $washInfo = '';

        if ($formData['operation'] == 'sewing') {
            if ($formData['operation_data']['details']['wash']['prod_qty'] > 0) {

                $cost = floatval($formData['operation_data']['details']['wash']['cost']);
                $poInfo = $formData['operation_data']['details']['wash']['po_info'];
                $productionQty = intval($formData['operation_data']['details']['wash']['prod_qty']);

                $debitAccount = $this->journalMap[$formData['operation']]['details']['wash']['debit'];
                $creditAccount = $this->journalMap[$formData['operation']]['details']['wash']['credit'];
                $narration = $this->narrations[$operationOut]['details']['wash'] ? $this->narrations[$operationOut]['details']['wash'] : 'WIP :: ';

                $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo, $washInfo);
            }
            if ($formData['operation_data']['details']['nonwash']['prod_qty'] > 0) {

                $cost = floatval($formData['operation_data']['details']['nonwash']['cost']);
                $poInfo = $formData['operation_data']['details']['nonwash']['po_info'];
                $productionQty = intval($formData['operation_data']['details']['wash']['prod_qty']);

                $debitAccount = $this->journalMap[$formData['operation']]['details']['nonwash']['debit'];
                $creditAccount = $this->journalMap[$formData['operation']]['details']['nonwash']['credit'];
                // dump($operationOut);
                // dd($this->narrations[$operationOut]['details']);
                $narration = $this->narrations[$operationOut]['details']['nonwash'] ? $this->narrations[$operationOut]['details']['nonwash'] : 'WIP :: ';

                $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo, $washInfo);
            }
        } else {
            // $cost = floatval($data['value'][$formData['operation']]['cost']);
            $cost = $formData['operation_data']["cost"];
            $poInfo = $formData['operation_data']['po_info'];
            $productionQty = intval($formData['operation_data']['prod_qty']);

            $debitAccount = $this->journalMap[$formData['operation']]['debit'];
            $creditAccount = $this->journalMap[$formData['operation']]['credit'];
            $narration = $this->narrations[$operationOut] ? $this->narrations[$operationOut]['narration'] : 'WIP :: ';

            if ($formData['operation'] == 'wash') {
                $washInfo = $formData['operation_data']['wash_info'];
            }

            $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo, $washInfo);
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
        // dd($operationOut);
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
        
            $source_point = $narration;
            // DB::connection()->enableQueryLog();

            // checking if there is any existing journal with unit id, production date, operation
            $allUnitJournalEntries = DB::table('pms.entries')->where('date', $productionDate)->where('notes', $operationOut)->where('source_point', $source_point)->get();
            
            // $queries = DB::getQueryLog();
            // dd($queries);
            // dump($productionDate);dump($notes);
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
