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
    public $financeService;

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
            'narration' => 'WIP :: Packing to FG'
        ],
    ];


    public function __construct(DailyProduction $dailyProduction, FinanceService $financeService)
    {
        $this->dailyProduction = $dailyProduction;
        $this->financeService = $financeService;
    }

    protected function journalMap()
    {
        $default_coa = accountDefaultSettings();
        return [
            'cutting' => [
                'debit' => $default_coa['sewing_acc_id'], // sewing
                'credit' => $default_coa['cutting_acc_id'] // cutting
            ],
            'sewing' => [
                'debit' => $default_coa['wash_acc_id'], // wash
                'credit' => $default_coa['sewing_acc_id'], // sewing
                'details' => [
                    'nonwash' => [
                        'debit' => $default_coa['finishing_acc_id'], // finishing
                        'credit' => $default_coa['sewing_acc_id'], // sewing
                    ],
                    'wash' => [
                        'debit' => $default_coa['wash_acc_id'], // wash
                        'credit' => $default_coa['sewing_acc_id'], // sewing
                    ],
                    // 'wash_cm' => [
                    //     'debit' => $default_coa['wash_acc_id'],
                    //     'credit' => '3020103',
                    // ]
                ]
            ],
            'wash' => [
                'debit' => $default_coa['finishing_acc_id'], // finishing
                'credit' => $default_coa['wash_acc_id'] // wash
            ],
            'wash_cm' => [
                'debit' => $default_coa['wash_acc_id'],
                'credit' => $default_coa['tpl_acc_id'],
            ],
            'finishing' => [
                'debit' => $default_coa['packing_acc_id'], // packing
                'credit' => $default_coa['finishing_acc_id'] // finishing
            ],
            'packing' => [
                'debit' => '1020104', // faq Finish goods
                'credit' => $default_coa['packing_acc_id'] // packing
            ],
        ];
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
        $allowedOprWithoutCut = get_production_opr_without_ids_for_journal();
        $unitId = intval($formData['unit_id']);
        $date = $formData['production_date'];
        $data = [];
        $oprNameArr = ['cutting', 'sewing', 'finishing', 'wash', 'packing'];
        $data = ['value' => []];
        foreach ($oprNameArr as $opr) {
            $data['value'][$opr] = [
                'meta' => ['details' => []],
                'po_info' => '',
                'wash_info' => '',
                'prod_qty' => 0,
                'cost' => 0.0,
            ];
            if ($opr === 'cutting') {
                $data['value'][$opr]['fabric_quantity'] = 0.0;
            }
            if ($opr === 'wash') {
                $data['value'][$opr]['wash_cm_cost'] = 0.0;
            }
            if ($opr === 'sewing') {
                $data['value'][$opr]['details'] = [
                    'wash' => ['meta' => ['details' => []], 'po_info' => '', 'prod_qty' => 0, 'cost' => 0.0],
                    'nonwash' => ['meta' => ['details' => []], 'po_info' => '', 'prod_qty' => 0, 'cost' => 0.0],
                ];
            }
        }

        $washOprId = get_operation_id_by_name('wash');

        // Aggregate BOM: total issue price + average unit_consumption
        $bomAggregated = DB::table('mr_order_bom_costing_booking')
            ->select(
                'order_id',
                DB::raw('AVG(((consumption / 100) * extra_percent) + consumption) as unit_consumption'),
                DB::raw('SUM(issue_price) as total_issue_price')
            )
            ->where('issue_price', '>', 0)
            ->groupBy('order_id');

        // Aggregate wash cost
        $washCostAggregated = DB::table('mr_order_operation_n_cost')
            ->select('mr_order_entry_order_id', DB::raw('MAX(unit_price) as wash_price'))
            ->where('mr_operation_opr_id', $washOprId)
            ->groupBy('mr_order_entry_order_id');

        // Main query: daily productions joined with aggregates
        $dailyProductions = DB::table('daily_productions as dp')
            ->leftJoinSub($bomAggregated, 'bom', 'dp.order_id', '=', 'bom.order_id')
            ->leftJoinSub($washCostAggregated, 'wash_cost', 'dp.order_id', '=', 'wash_cost.mr_order_entry_order_id')
            ->select([
                'dp.order_id',
                'dp.mr_operation_type_id',
                'dp.po_id',
                'dp.e_po_no as po_no',
                'dp.prod_qty',
                'dp.clr_qty as po_qty',
                DB::raw("
                    CASE dp.mr_operation_type_id
                        WHEN 1 THEN 'cutting'
                        WHEN 2 THEN 'sewing'
                        WHEN 3 THEN 'finishing'
                        WHEN 9 THEN 'wash'
                        ELSE 'unknown'
                    END as opr_name
                "),
                'bom.total_issue_price',
                'bom.unit_consumption',
                'wash_cost.wash_price',
            ])
            ->where('dp.prod_unit_id', $unitId)
            ->where('dp.status', 'Out')
            ->where('dp.prod_date', $date)
            ->where('dp.prod_qty', '>', 0)
            ->get();

        $exchangeRate = $this->financeService->current_exchange_rate('USD')->rate;
        $priceCache = [];

        foreach ($dailyProductions as $row) {
            $oprName = strtolower($row->opr_name);
            if (!in_array($oprName, $oprNameArr)) continue;

            $prodQty = intval($row->prod_qty);
            $washPrice = $row->wash_price ? floatval($row->wash_price) * $exchangeRate : 0.0;
            $washPrice = number_format($washPrice, 2, '.', '');

            // Build BOM data
            $bomData = [];
            if ($row->total_issue_price) {
                $bomData[] = (object)[
                    'issue_opr' => $oprName, // "operation" matters in getOprWiseInfo
                    'issue_price' => floatval($row->total_issue_price)
                ];
            }

            // Calculate unit price, cached per (order, opr)
            $key = "{$row->order_id}_{$oprName}";
            if (!isset($priceCache[$key])) {
                $priceCache[$key] = $this->getOprWiseInfo($oprName, $washPrice, $bomData, $row);
            }
            $unitPrice = $priceCache[$key];

            // Aggregate output
            $data['value'][$oprName]['prod_qty'] += $prodQty;
            $washFlag = $washPrice > 0;

            if ($oprName === 'sewing') {
                $sub = $washFlag ? 'wash' : 'nonwash';
                $sec =& $data['value'][$oprName]['details'][$sub];
                $sec['po_info'] .= "{$row->po_no} - {$prodQty} - {$unitPrice}, ";
                $sec['prod_qty'] += $prodQty;
                $sec['cost'] += $unitPrice * $prodQty;
                $data['value'][$oprName]['cost'] += $unitPrice * $prodQty;
                $sec['meta']['details'][] = [
                    'po_id' => $row->po_id,
                    'po_no' => $row->po_no,
                    'order_id' => $row->order_id,
                    'prod_qty' => $prodQty,
                    'cost' => $unitPrice,
                ];
            } else {
                if (in_array($oprName, ['wash', 'finishing', 'packing']) && $washFlag) {
                    $data['value'][$oprName]['wash_info'] .= "{$row->po_no} - {$washPrice}, ";
                }
                $data['value'][$oprName]['po_info'] .= "{$row->po_no} - {$prodQty} - {$unitPrice}, ";
                $data['value'][$oprName]['cost'] += $unitPrice * $prodQty;

                if ($oprName === 'wash') {
                    $data['value'][$oprName]['wash_cm_cost'] += $washPrice * $prodQty;
                }
                if ($oprName === 'cutting') {
                    $uc = floatval($row->unit_consumption) ?: 0.0;
                    $data['value'][$oprName]['unit_consumption'] = $uc;
                    $fabric = $uc > 0 ? $prodQty / $uc : 0.0;
                    $data['value'][$oprName]['fabric_quantity'] += $fabric;
                }
                $meta = [
                    'po_id' => $row->po_id,
                    'po_no' => $row->po_no,
                    'order_id' => $row->order_id,
                    'prod_qty' => $prodQty,
                    'cost' => $unitPrice,
                ];
                if ($oprName === 'cutting') {
                    $meta['unit_consumption'] = floatval($row->unit_consumption);
                    $meta['fabric_quantity'] = $data['value'][$oprName]['fabric_quantity'];
                }
                $data['value'][$oprName]['meta']['details'][] = $meta;
            }
        }
        $data['value'] = collect($data['value'])->map(function ($d) {
            $d['cost'] = number_format($d['cost'], 2, '.', '');

            return $d;
        });

        $data['type'] = 'success';

        return $data;
    }

    public function gatherFinancialOldData(array $formData): array
    {
        $allowedOperationType = get_production_operation_ids_for_journal(); // 'Cutting', 'Sewing', 'Finishing', 'Wash'
        $packaingOperationType = get_packing_operation_id(); // 'Packing'
        $allowedOprWithoutCut = get_production_opr_without_ids_for_journal();
        $unitId = intval($formData['unit_id']);
        $date = $formData['production_date'];
        $data = [];
        $data['value'] = [];

        $oprName = ['cutting', 'sewing', 'finishing', 'wash', 'packing'];

        foreach($oprName as $opr) {
            $data['value'][$opr] = [];
            $data['value'][$opr]['meta'] = [];
            $data['value'][$opr]['meta']['details'] = [];
            $data['value'][$opr]['po_info'] = '';
            $data['value'][$opr]['wash_info'] = '';
            $data['value'][$opr]['prod_qty']  = 0;
            $data['value'][$opr]['cost'] = 0.0;
            if ($opr == 'cutting') {
                $data['value'][$opr]['fabric_quantity'] = 0.0;
            }
            if($opr == 'wash'){
                $data['value'][$opr]['wash_cm_cost'] = 0.0;
            }
            if ($opr == 'sewing') {
                $data['value'][$opr]['details'] = [];

                $data['value'][$opr]['details']['wash'] = [];
                $data['value'][$opr]['details']['wash']['meta'] = [];
                $data['value'][$opr]['details']['wash']['meta']['details'] = [];
                $data['value'][$opr]['details']['wash']['po_info'] = '';
                $data['value'][$opr]['details']['wash']['prod_qty'] = 0;
                $data['value'][$opr]['details']['wash']['cost'] = 0.0;
                /*$data['value'][$opr]['details']['wash']['sew_wash_cost'] = 0.0;
                $data['value'][$opr]['details']['wash']['wash_cm_info'] = '';*/

                $data['value'][$opr]['details']['nonwash'] = [];
                $data['value'][$opr]['details']['nonwash']['meta'] = [];
                $data['value'][$opr]['details']['nonwash']['meta']['details'] = [];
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
        ->where('dp.prod_unit_id', $unitId)
        ->where('dp.status', 'Out')
        ->where('dp.prod_date', $date)->get();

        $cuttingInfo = collect($dailyProductions)->where('mr_operation_type_id', $cuttingOprId);
        $cuttingOrderId = array_unique(array_column($cuttingInfo->toArray(), 'order_id'));

        $getFabric = DB::table('mr_order_bom_costing_booking as bcost')
                        ->select('bcost.order_id', 'bcost.mr_material_category_mcat_id', 'bcost.uom', 'bcost.consumption', 'bcost.extra_percent', 'bcost.precost_unit_price', 'mpo.po_id', 'mpo.po_no', 'dp.prod_qty', 'bcost.issue_price')
                        ->leftJoin('mr_purchase_order as mpo', 'mpo.mr_order_entry_order_id', 'bcost.order_id')
                        ->leftJoin('daily_productions as dp', 'dp.order_id', 'bcost.order_id')
                        ->whereIn('bcost.order_id', $cuttingOrderId)
                        ->where('bcost.mr_material_category_mcat_id', 1)
                        ->where('bcost.issue_flag', 1)
                        ->orderBy('bcost.id', 'asc')
                        ->distinct('bcost.mr_material_category_mcat_id')
                        ->get();
        $getFabric = collect($getFabric)->map(function($getF) {
            $p = (object)[];
            $p->po_no = $getF->po_no;
            $p->order_id = $getF->order_id;
            // (consumption + consumption * extra percent / 100) * per unit cost
            $p->per_unit_price = (floatval($getF->consumption) + floatval($getF->consumption) * (floatval($getF->extra_percent)/100)) * floatval($getF->precost_unit_price);
            $p->per_unit_consumption = (floatval($getF->consumption) + floatval($getF->consumption) * (floatval($getF->extra_percent)/100));
            $p->issue_price = $getF->issue_price;
            return $p;
        })->keyBy('order_id');

        $cuttingInfo = collect($cuttingInfo)->map(function($q)use($getFabric){
            $price = isset($getFabric[$q->order_id]) && isset($getFabric[$q->order_id]->per_unit_price) ? $getFabric[$q->order_id]->per_unit_price : 0;
            $issue_price = isset($getFabric[$q->order_id]) && isset($getFabric[$q->order_id]->issue_price) ? $getFabric[$q->order_id]->issue_price : 0;
            $q->per_unit_consumption = isset($getFabric[$q->order_id]) && isset($getFabric[$q->order_id]->per_unit_consumption) ? $getFabric[$q->order_id]->per_unit_consumption : 0;
            $q->cost = $q->prod_qty * $issue_price;
            $q->po_no = isset($getFabric[$q->order_id]) && isset($getFabric[$q->order_id]->po_no) ? $getFabric[$q->order_id]->po_no : '';
            return $q;
        });

        $cuttingInfo = collect($cuttingInfo)->map(function($cutting) use (&$data) {
            $fabricLength = 0;
            $oprName = 'cutting';
            // $data['value'][$oprName]['po_info'] .= $cutting->po_no . ' - ' . $cutting->prod_qty . ' - $' . $cutting->cost . ', ';
            $data['value'][$oprName]['po_info'] .= $cutting->po_no . ' - ' . $cutting->prod_qty . ' - ' . $cutting->cost . ', ';
            $data['value'][$oprName]['prod_qty'] += $cutting->prod_qty;
            $data['value'][$oprName]['cost'] += $cutting->cost;
            $data['value'][$oprName]['unit_consumption'] = $cutting->per_unit_consumption;
            $fabricLength = $cutting->per_unit_consumption > 0 ? floatval($cutting->prod_qty) / floatval($cutting->per_unit_consumption) : 0.0;
            $data['value'][$oprName]['fabric_quantity'] += $fabricLength;
            $data['value'][$oprName]['meta']['details'][] = [
                'po_id' => $cutting->po_id,
                'po_no' => $cutting->po_no,
                'order_id' => $cutting->order_id,
                'prod_qty' => $cutting->prod_qty,
                'unit_consumption' => $cutting->per_unit_consumption,
                'fabric_quantity' => $fabricLength,
                'cost' => $cutting->cost
            ];
        });

        $allowedOperationType = $allowedOperationType->toArray();
        $cuttingOrpKey = array_search($cuttingOprId, $allowedOperationType);

        if ($cuttingOrpKey!==false) {
            unset($allowedOperationType[$cuttingOrpKey]); // remove the cutting operation id from allowed operation type as cutting data already gathered above
        }

        // sewing and finishing and packing
        $financialData = DB::table('daily_productions as dp')
            ->select('dp.po_id', 'mpo.po_no', 'mpo.mr_order_entry_order_id as order_id', DB::raw('LOWER(opr.opr_name) as opr_name'), 'dp.prod_qty')
            ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'dp.po_id')
            ->leftJoin('mr_operation as opr', 'opr.opr_id', 'dp.mr_operation_type_id')
            ->where('dp.prod_unit_id', $unitId)
            ->where('dp.status', 'Out')
            ->whereIn('dp.mr_operation_type_id', $allowedOprWithoutCut)
            ->where('dp.prod_date', $date)
            ->get()
            ->toArray();
        $packingFinancialData = DB::table('mbm_production.pr_po_packing as pk')
            ->select('pk.po_id', 'mpo.po_no', 'mpo.mr_order_entry_order_id as order_id', 'pk.packing_qty as prod_qty', DB::raw("'packing' as opr_name"))
            ->leftJoin('mr_purchase_order as mpo', 'mpo.po_id', 'pk.po_id')
            ->leftJoin('mr_order_entry as odr', 'mpo.mr_order_entry_order_id', 'odr.order_id')
            ->where('pk.packing_date', 'LIKE', $date.'%')
            ->where('odr.unit_id', $unitId)
            ->get()
            ->toArray();
        if(count($packingFinancialData) > 0 && count($financialData) > 0){
            $financialData = array_merge($financialData, $packingFinancialData);
        }elseif(count($packingFinancialData) > 0){
            $financialData = $packingFinancialData;
        }
        $financialOrdIds = array_unique(array_column($financialData, 'order_id'));
        $financialBomData = DB::table('mr_order_bom_costing_booking')
            ->select('id', 'order_id', 'uom', 'consumption', 'extra_percent', 'precost_unit_price', 'issue_price', 'issue_flag', 'issue_opr', DB::raw('FORMAT((((consumption / 100) * extra_percent) + consumption) * precost_unit_price, 4) as unit_cost'), DB::raw('FORMAT(((consumption / 100) * extra_percent) + consumption, 4) as unit_consumption'))
            ->whereIn('order_id', $financialOrdIds)
            ->where('issue_flag', 1)
            ->get();
        // dd($financialBomData);
        $orderWiseWash = DB::table('mr_order_operation_n_cost')
            ->whereIn('mr_order_entry_order_id', $financialOrdIds)
            ->where('mr_operation_opr_id', get_operation_id_by_name('wash'))
            ->pluck('unit_price', 'mr_order_entry_order_id');

        $financialBomData = collect($financialBomData)->groupBy('order_id', true);
        // dd($financialData);
        foreach ($financialData as $key => $fdata) {
            $oprName = strtolower($fdata->opr_name);
            $washFlag = isset($orderWiseWash[$fdata->order_id])?1:0;
            $wash_price = 0;
            $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
            $exchangeRate = $systemExchangeRates->rate;
            if(in_array($oprName, ['wash', 'finishing', 'packing'])){
                $wash_price = $orderWiseWash[$fdata->order_id]??0;
                $wash_price = number_format($wash_price * $exchangeRate, 2, '.', '');
            }
            $bomData = $financialBomData[$fdata->order_id]??[];
            $unitPrice = 0;
            if(count($bomData) > 0){
                $unitPrice = $this->getOprWiseInfo($oprName, $wash_price, $bomData, $fdata);
            }
            $fdata->prod_qty = intval($fdata->prod_qty);
            $data['value'][$oprName]['prod_qty'] += $fdata->prod_qty;
            if($oprName == 'sewing'){
                if($washFlag == 1){
                    // $data['value'][$oprName]['details']['wash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
                    $data['value'][$oprName]['details']['wash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - ' . $unitPrice . ', ';
                    $data['value'][$oprName]['details']['wash']['prod_qty'] += $fdata->prod_qty = intval($fdata->prod_qty);
                    $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;
                    $data['value'][$oprName]['details']['wash']['cost'] += $unitPrice * $fdata->prod_qty;

                    $data['value'][$oprName]['details']['wash']['meta']['details'][] = [
                        'po_id' => $fdata->po_id,
                        'po_no' => $fdata->po_no,
                        'order_id' => $fdata->order_id,
                        'prod_qty' => $fdata->prod_qty,
                        'cost' => $unitPrice,
                    ];
                }else{
                    // $data['value'][$oprName]['details']['nonwash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
                    $data['value'][$oprName]['details']['nonwash']['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - ' . $unitPrice . ', ';
                    $fdata->prod_qty = intval($fdata->prod_qty);
                    $data['value'][$oprName]['details']['nonwash']['prod_qty'] += $fdata->prod_qty;
                    $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;
                    $data['value'][$oprName]['details']['nonwash']['cost'] += $unitPrice * $fdata->prod_qty;
                    $data['value'][$oprName]['details']['nonwash']['meta']['details'][] = [
                        'po_id' => $fdata->po_id,
                        'po_no' => $fdata->po_no,
                        'order_id' => $fdata->order_id,
                        'prod_qty' => $fdata->prod_qty,
                        'cost' => $unitPrice
                    ];
                }

            }else{
                // wash info
                if(in_array($oprName, ['wash', 'washing', 'finishing', 'packing']) && $washFlag == 1){
                    $data['value'][$oprName]['wash_info'] .= $fdata->po_no . ' - ' . $wash_price . ', ';
                }
                // $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - $' . $unitPrice . ', ';
                $data['value'][$oprName]['po_info'] .= $fdata->po_no . ' - ' . $fdata->prod_qty . ' - ' . $unitPrice . ', ';
                $data['value'][$oprName]['cost'] += $unitPrice * $fdata->prod_qty;
                if($oprName == 'wash'){
                    /*$se_wash_price = $orderWiseWash[$fdata->order_id]??0;
                    $se_wash_price = number_format($se_wash_price * $exchangeRate, 2, '.', '');*/
                    $data['value'][$oprName]['wash_cm_cost'] += $wash_price * $fdata->prod_qty;
                }
                $data['value'][$oprName]['meta']['details'][] = [
                    'po_id' => $fdata->po_id,
                    'po_no' => $fdata->po_no,
                    'order_id' => $fdata->order_id,
                    'prod_qty' => $fdata->prod_qty,
                    'cost' => $unitPrice
                ];
            }

        }
        // dd($data['value']);
        $data['value'] = collect($data['value'])->map(function ($d) {
            $d['cost'] = number_format($d['cost'], 2, '.', '');

            return $d;
        });

        $data['type'] = 'success';

        return $data;
    }

    public function getOprWiseInfo($oprName, $wash_price, $bomData, $fdata)
    {
        $incPrice = 0;
        if($oprName == 'sewing'){
            $whereData = ['cutting', 'sewing'];
        }elseif ($oprName == 'wash' || $oprName == 'washing') {
            $whereData = ['cutting', 'sewing', 'wash', 'washing'];
            $incPrice = $wash_price;
        }elseif ($oprName == 'finishing') {
            $whereData = ['cutting', 'sewing', 'wash', 'washing', 'finishing'];
            $incPrice = $wash_price;
        }elseif ($oprName == 'packing') {
            $whereData = ['cutting', 'sewing', 'wash', 'washing', 'finishing', 'packing'];
            $incPrice = $wash_price;
        }else{
            $whereData = ['cutting'];
        }
        $unit_price = collect($bomData)->whereIn('issue_opr', $whereData)->sum('issue_price')??0;
        $unit_price += $incPrice;
        return $unit_price;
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
    private function _generateJournalInfo(float $cost, string $debitAccount, string $creditAccount, string $unitName, string $productonDate, int $productionQty, string $operationOut, string $poInfo, string $washInfo = '', float $fabricLength = 0.0): array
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
                'value' => number_format($productionQty, 0, '', ',') . " Pieces"
            ],
            [
                'key' => 'Total Price',
                // 'value' => '$' . number_format($cost, 2, '.', ',')
                'value' => number_format($cost, 2, '.', ',')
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

        if (floatval($fabricLength) > 0) {
            array_splice($journalInfo['item_details'], 3, 0, [[
                'key' => 'Fabric Quantity',
                'value' => number_format($fabricLength, 2, '.', ',') . ' Yards',
            ]]);
        }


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
        $meta = [$formData['operation_data']['meta']];
        if ($formData['operation'] == 'sewing') {
            if ($formData['operation_data']['details']['wash']['prod_qty'] > 0) {

                $cost = floatval($formData['operation_data']['details']['wash']['cost']);
                $poInfo = $formData['operation_data']['details']['wash']['po_info'];
                $productionQty = intval($formData['operation_data']['details']['wash']['prod_qty']);

                $debitAccount = $this->journalMap()[$formData['operation']]['details']['wash']['debit'];
                $creditAccount = $this->journalMap()[$formData['operation']]['details']['wash']['credit'];
                $narration = $this->narrations[$operationOut]['details']['wash'] ? $this->narrations[$operationOut]['details']['wash'] : 'WIP :: ';
                /*$sew_wash_cost = $formData['operation_data']['details']['wash']['sew_wash_cost']??0;
                if($sew_wash_cost > 0){
                    $washCmInfo = $formData['operation_data']['details']['wash']['wash_cm_info'];
                    $name = 'wash cm';
                    $washDebitAccount = $this->journalMap()[$formData['operation']]['details']['wash_cm']['debit'];
                    $washCreditAccount = $this->journalMap()[$formData['operation']]['details']['wash_cm']['credit'];
                    $narrationWash = 'WIP :: Sewing to Wash CM';

                    $journalInfo = $this->_generateJournalInfo($sew_wash_cost, $washDebitAccount, $washCreditAccount, $unitName, $productionDate, $productionQty, $name, $washCmInfo, $washInfo);
                    // dd($journalInfo, $narrationWash, $meta);
                    // create journal
                    $journalStatus = $this->_issueJournal($journalInfo, $financeService, $productionDate, $name, $unitId, $narrationWash, $meta);
                    if($journalStatus['success'] == false){
                        return $journalStatus;
                    }
                }*/
                $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo, $washInfo);
                // create journal
                $journalStatus = $this->_issueJournal($journalInfo, $financeService, $productionDate, $operationOut, $unitId, $narration, $meta);
                if($journalStatus['success'] == false){
                    return $journalStatus;
                }
            }
            if ($formData['operation_data']['details']['nonwash']['prod_qty'] > 0) {

                $cost = floatval($formData['operation_data']['details']['nonwash']['cost']);
                $poInfo = $formData['operation_data']['details']['nonwash']['po_info'];
                $productionQty = intval($formData['operation_data']['details']['wash']['prod_qty']);

                $debitAccount = $this->journalMap()[$formData['operation']]['details']['nonwash']['debit'];
                $creditAccount = $this->journalMap()[$formData['operation']]['details']['nonwash']['credit'];
                // dump($operationOut);
                // dd($this->narrations[$operationOut]['details']);
                $narration = $this->narrations[$operationOut]['details']['nonwash'] ? $this->narrations[$operationOut]['details']['nonwash'] : 'WIP :: ';

                $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo, $washInfo);
                // create journal
                return $this->_issueJournal($journalInfo, $financeService, $productionDate, $operationOut, $unitId, $narration, $meta);
            }
            return $journalStatus;
        } else {
            // $cost = floatval($data['value'][$formData['operation']]['cost']);
            $cost = $formData['operation_data']["cost"];
            $poInfo = $formData['operation_data']['po_info'];
            $productionQty = intval($formData['operation_data']['prod_qty']);

            $debitAccount = $this->journalMap()[$formData['operation']]['debit'];
            $creditAccount = $this->journalMap()[$formData['operation']]['credit'];
            $narration = $this->narrations[$operationOut] ? $this->narrations[$operationOut]['narration'] : 'WIP :: ';

            if ($formData['operation'] == 'wash') {
                $washInfo = $formData['operation_data']['wash_info']??'';
                $wash_cm_cost = $formData['operation_data']['wash_cm_cost']??0;
                if($wash_cm_cost > 0){
                    $name = 'wash cm';
                    $washDebitAccount = $this->journalMap()['wash_cm']['debit'];
                    $washCreditAccount = $this->journalMap()['wash_cm']['credit'];
                    $narrationWash = 'WIP :: Sewing to Wash CM';
                    // dd($wash_cm_cost, $washDebitAccount, $washCreditAccount, $unitName, $productionDate, $productionQty, $name, $poInfo, $washInfo);
                    $journalInfo = $this->_generateJournalInfo($wash_cm_cost, $washDebitAccount, $washCreditAccount, $unitName, $productionDate, $productionQty, $name, $poInfo, $washInfo);
                    // dd($journalInfo, $narrationWash, $meta);
                    // create journal
                    $journalStatus = $this->_issueJournal($journalInfo, $financeService, $productionDate, $name, $unitId, $narrationWash, $meta);
                    if($journalStatus['success'] == false){
                        return $journalStatus;
                    }
                }
            }

            $fabricLength = 0.0;
            if ($formData['operation'] == 'cutting') {
                $fabricLength = $formData['operation_data']['fabric_quantity'];
            }
            $journalInfo = $this->_generateJournalInfo($cost, $debitAccount, $creditAccount, $unitName, $productionDate, $productionQty, $operationOut, $poInfo, $washInfo, $fabricLength);
            // create journal
            return $this->_issueJournal($journalInfo, $financeService, $productionDate, $operationOut, $unitId, $narration, $meta);
        }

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
    private function _issueJournal(array $journalInfo, FinanceService $financeService, string $productionDate, string $operationOut, int $unitId, string $narration, array $meta = []): array
    {
        // dd($operationOut);
        DB::beginTransaction();
        try {
            $unitName = Unit::select('hr_unit_short_name')->where('hr_unit_id', $unitId)->first()->hr_unit_short_name;
            $costCenter = $financeService->cost_center_by_unit_dept($unitId, 65); // 65 = production department
            if($costCenter == null){
                return [
                    'success' => false,
                    'message' => 'This Unit '.$unitName.' and Department Production cost center not found, Please contract Finance/IT team'
                ];
            }
            $costCenterId = $costCenter->id;
            $companyId = $costCenter->company_id??0;
            $systemExchangeRates = $financeService->current_exchange_rate('USD');
            $exchangeRateId = $systemExchangeRates->id;
            $exchangeRate = $systemExchangeRates->rate;

            // $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
            $total_amount = number_format($journalInfo['price'], 2, '.', '');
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
                'cost_centre_id' => $costCenterId,
                'chart_of_account_id' => $journalInfo['debit_account_id'],
                'debit' => $total_amount,
                'credit' => 0,
                'type' => $operationOut,
                'narration' => '',
                'subject_id' => 'daily_productions',
                'subject_type' => 'table',
            ]);

            array_push($item_data, [
                'cost_centre_id' => $costCenterId,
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



            $isUpdatable = false;
            $unitMatch = false; // unit wise cost center same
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
                $entry->meta = $meta;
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
                $result = $financeService->saveLedgerEntries(5, $productionDate, 1, '', $operationOut, $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data, $meta);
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
