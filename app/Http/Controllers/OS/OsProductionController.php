<?php

namespace App\Http\Controllers\OS;

use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use App\Packages\QueryExtra\QueryExtra;
use DB;
use Illuminate\Http\Request;

class OsProductionController extends Controller
{
    public function entryAttributes($value='')
    {
        $result['type'] = 'error';
        try {
            $data['unit_select_list'] = DB::table('mbm_os.os_units')->select('unit_name', 'shortcode', 'fty_code', 'id')->get();
            $data['unit_list'] = collect($data['unit_select_list'])->pluck('shortcode', 'id');
            $data['buyer_list'] = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
            $data['color_list'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $data['os_orders'] = DB::table('mbm_os.os_orders')->select('id', 'os_order_code')->get();
            $data['os_styles'] = DB::table('mbm_os.os_orders')->select('style')->distinct()->get();
            $data['clr'] = DB::table('mr_material_color')->select('clr_id','clr_name','clr_code')->get();
            $data['gsl_clr'] = DB::table('mbm_os.os_order_color')->select('clr_id as gsl_clr_name')->distinct()->get();
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3,4,5,9])->orderBy('opr_id', 'asc')->get()->toArray();
            $data['operation_types'][] = [
                'opr_id' => 8,
                'opr_name' => 'Wash Send',
            ];

            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function entryLoad(Request $request)
    {
        $data['type'] = 'error';
        try {
            $getProd = DB::table('mbm_os.os_productions as prod')
                ->where([
                    ['prod.prod_date', '=', $request->production_date],
                    ['prod.os_unit_id', '=', $request->unit_id],
                    ['prod.opr_id', '=', $request->opr_id],
                ])
                ->leftJoin('mbm_os.os_orders as ord', 'prod.os_order_id', '=', 'ord.id')
                ->leftJoin('mbm_os.os_order_color as ordClr', function($join)
                {
                    $join->on('prod.os_order_id', '=', 'ordClr.os_order_id');
                    $join->on('prod.clr_id', '=', 'ordClr.clr_id');
                })
                ->select(
                    'ord.mr_order_code', 'ord.os_order_code', 'ord.type', 'ord.style', 'ord.order_qty',
                    'prod.id', 'prod.clr_id', 'prod.clr_qty', 'prod.prod_qty', 
                    'ordClr.id as ord_clr_id', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_send', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'ordClr.os_unit_id', 'ordClr.os_order_id', 'ordClr.mr_order_id',
                    DB::raw("CONCAT_WS('-', prod.os_order_id, prod.clr_id) as ord_clr")
                )
                ->get();

            $data['values'] = $getProd;
            $data['type'] = 'success';
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ordClrLoad(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->input;
        $ordClrIds = collect($request->data)->pluck('ord_clr')->unique()->values();
        $search = $request->search;
        try {
            $queryProd = DB::table('mbm_os.os_order_color as ordClr')
                ->where([
                    ['ordClr.os_unit_id', '=', $input['unit_id']],
                ])
                ->where('ord.order_status', 'Active')
                ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
                ->select(
                    'ord.mr_order_code', 'ord.os_order_code', 'ord.style', 'ord.order_qty',
                    'ordClr.clr_id', 'ordClr.clr_qty', 
                    'ordClr.id as ord_clr_id', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.wash_send', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'ordClr.os_unit_id', 'ordClr.os_order_id', 'ordClr.mr_order_id',
                    DB::raw("CONCAT_WS('-', ordClr.os_order_id, ordClr.clr_id) as ord_clr"),
                    DB::raw("NULL as id"),DB::raw("'0' as prod_qty")
                )
                ->when(!empty($ordClrIds), function ($query) use ($ordClrIds) {
                    $query->whereNotIn(DB::raw("CONCAT_WS('-', ordClr.os_order_id, ordClr.clr_id)"), $ordClrIds);
                });
                if($search['style'] != null){
                    $queryProd->where('ord.style', 'LIKE', '%'.$search['style'].'%');
                }
                if($search['order'] != null){
                    $queryProd->where('ord.mr_order_code', 'LIKE', '%'.$search['order'].'%');
                }
                if($search['delivery_date'] != null){
                    $queryProd->where('ordClr.delivery_date', 'LIKE', '%'.$search['delivery_date'].'%');
                }
            $getProd = $queryProd->limit(50)->get();
            
            $data['values'] = $getProd;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function dailyEntry(Request $request)
    {
        try {

            $orders = DB::table('mbm_os.os_order_color as oc')
                ->join('mbm_os.os_orders as o', 'oc.os_order_id', '=', 'o.id')
                ->where('oc.os_unit_id', $request->unit_id)
                ->where('o.order_status', 'Active')
                ->where('oc.status', 1)
                ->where('oc.clr_qty', '>', 0)
                ->select([
                    'o.mr_order_code', 'o.odd', 'o.os_order_code', 'o.type', 'o.style', 'o.order_qty',
                    'o.os_unit_id', 'o.id as os_order_id', 'o.mr_order_id',
                    'oc.clr_id', 'oc.po_id', 'oc.id as ord_clr_id',
                    DB::raw("CASE WHEN o.mr_buyer_id = 157 THEN oc.po_no ELSE null END as po_no"),
                    DB::raw('COUNT(*) as total_po'),
                    DB::raw('SUM(oc.clr_qty) as clr_qty'),
                    DB::raw('SUM(oc.cutting_qty) as total_cutting'),
                    DB::raw('SUM(oc.sewing_qty) as total_sewing'),
                    DB::raw('SUM(oc.wash_qty) as total_wash_prod'),
                    DB::raw('SUM(oc.wash_send) as total_wash_send'),
                    DB::raw('SUM(oc.finish_qty) as total_finish'),
                    DB::raw('SUM(oc.packing_qty) as total_packing'),
                    DB::raw('SUM(oc.ship_qty) as total_ship'),

                    DB::raw("CASE WHEN o.mr_buyer_id = 157 THEN 'po' ELSE 'clr' END as row_type"),
                    DB::raw("
                        CASE 
                            WHEN o.mr_buyer_id = 157 
                            THEN CONCAT(oc.os_order_id, '-', oc.clr_id, '-', oc.po_id) 
                            ELSE CONCAT(oc.os_order_id, '-', oc.clr_id) 
                        END as ord_clr
                    ")
                ])
                ->groupBy(
                    DB::raw("
                        CASE 
                            WHEN o.mr_buyer_id = 157 
                            THEN CONCAT(oc.os_order_id, '-', oc.clr_id, '-', oc.po_id) 
                            ELSE CONCAT(oc.os_order_id, '-', oc.clr_id) 
                        END
                    ")
                )
                ->get();
            $poOrdIds = collect($orders)->where('row_type', 'po')->pluck('os_order_id')->unique()->values();
            $clrOrdIds = collect($orders)->where('row_type', 'clr')->pluck('os_order_id')->unique()->values();

            $poWiseProd = [];
            $clrWiseProd = [];
            if(count($poOrdIds) > 0) {
                $poWiseProd = DB::table('mbm_os.os_daily_productions')
                    ->whereDate('prod_date', $request->production_date)
                    ->where('os_unit_id', $request->unit_id)
                    ->whereIn('os_order_id', $poOrdIds)
                    ->select([
                        'id', 'cutting_qty', 'sewing_qty', 'wash_send',
                        'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty',
                        DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id) as ord_clr")
                    ])
                    ->get()
                    ->keyBy('ord_clr');
            }
            if(count($clrOrdIds) > 0) {
                $clrWiseProd = DB::table('mbm_os.os_daily_productions')
                    ->whereDate('prod_date', $request->production_date)
                    ->where('os_unit_id', $request->unit_id)
                    ->whereIn('os_order_id', $clrOrdIds)
                    ->select([
                        'id', 
                        // 'cutting_qty', 
                        // 'sewing_qty', 
                        // 'wash_send',
                        // 'wash_qty', 
                        // 'finish_qty', 
                        // 'packing_qty', 
                        // 'ship_qty',
                        DB::raw('SUM(cutting_qty) as cutting_qty'),
                        DB::raw('SUM(sewing_qty) as sewing_qty'),
                        DB::raw('SUM(wash_qty) as wash_qty'),
                        DB::raw('SUM(wash_send) as wash_send'),
                        DB::raw('SUM(finish_qty) as finish_qty'),
                        DB::raw('SUM(packing_qty) as packing_qty'),
                        DB::raw('SUM(ship_qty) as ship_qty'),
                        DB::raw("CONCAT(os_order_id, '-', clr_id) as ord_clr")
                    ])
                    ->groupBy(
                        DB::raw("CONCAT(os_order_id, '-', clr_id)")
                    )
                    ->get()
                    ->keyBy('ord_clr');
            }
            // dd($poWiseProd, $clrWiseProd);
            /*$daily = DB::table('mbm_os.os_daily_productions')
                ->whereDate('prod_date', $request->production_date)
                ->where('os_unit_id', $request->unit_id)
                ->select([
                    'id', 'cutting_qty', 'sewing_qty', 'wash_send',
                    'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty',
                    DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id) as ord_clr")
                ])
                ->get()
                ->keyBy('ord_clr');*/


            $results = $orders->map(function ($item) use ($poWiseProd, $clrWiseProd) {
                if($item->row_type == 'clr') {
                    $prod = $clrWiseProd[$item->ord_clr] ?? null;
                } else {
                    $prod = $poWiseProd[$item->ord_clr] ?? null;
                }
                // $prod = $daily[$item->ord_clr] ?? null;
                foreach (['cutting_qty', 'sewing_qty', 'wash_send', 'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty'] as $field) {
                    $item->$field = $prod->$field ?? 0;
                }
                if(empty($prod)){
                    $item->id = null;
                }else {
                    $item->id = $prod->id;
                }
                $item->dirty = false;
                return $item;
            });
            // dd($results);
            $data['values'] = $results;
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function saveProd(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->input;
        $resProdData = $request->data;
        $ordClrKeyBy = collect($resProdData)->keyBy('ord_clr');
        // dd($ordClrKeyBy);
        DB::beginTransaction();
        try {
            $insertProd = [];
            $updateProd = [];
            $updateOrdClr = [];
            $ordClrData = [];
            foreach ($resProdData as $key => $value) {
                if($value['id'] == null && $value['prod_qty'] == 0){
                    continue;
                }else{
                    $ordClrData[] = [
                        'ord_clr_id' => $value['ord_clr_id'],
                        'ord_clr' => $value['ord_clr']
                    ];
                    $prod = [
                        'prod_date' => $input['production_date'],
                        'os_unit_id' => $value['os_unit_id'],
                        'os_order_id' => $value['os_order_id'],
                        'mr_order_id' => $value['mr_order_id'],
                        'clr_id' => $value['clr_id'],
                        'clr_qty' => $value['clr_qty'],
                        'opr_id' => $input['opr_id'],
                        'prod_qty' => $value['prod_qty'],
                        'created_by' => auth()->user()->id,
                    ];
                    if($value['id'] == null){
                        $insertProd[] = $prod;
                    }else{
                        $updateProd[] = [
                            'data' => [
                                'prod_qty' => $value['prod_qty']
                            ],
                            'keyval' => $value['id']
                        ];
                    }

                }
            }
            // 
            if(count($insertProd) > 0){
                DB::table('mbm_os.os_productions')->insert($insertProd);
            }
            if(count($updateProd) > 0){
                $chunkedProd = array_chunk($updateProd, 100);
                foreach ($chunkedProd as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_os.os_productions')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            if(count($ordClrData) > 0){
                // get order clr
                $ordClrIds = collect($ordClrData)->pluck('ord_clr')->unique();
                $getOrdClr = DB::table('mbm_os.os_productions')
                    ->selectRaw('SUM(prod_qty) as total_qty, CONCAT_WS("-", os_order_id, clr_id) as ord_clr')
                    ->whereIn(DB::raw("CONCAT_WS('-', os_order_id, clr_id)"), $ordClrIds)
                    ->where('opr_id', $input['opr_id'])
                    ->groupBy('os_order_id', 'clr_id')
                    ->get()
                    ->keyBy('ord_clr');

                foreach ($ordClrData as $key => $value) {
                    if(isset($getOrdClr[$value['ord_clr']])){
                        $clumnName = $this->getOprName($input['opr_id']);
                        $totalProdQty = $getOrdClr[$value['ord_clr']]->total_qty??0;
                        if($totalProdQty > 0 && $input['opr_id'] > 1){
                            if($input['opr_id'] > 2){
                                $totalSewing = $ordClrKeyBy[$value['ord_clr']]['sewing_qty']??0;
                                if($totalProdQty > $totalSewing){
                                    $data['message'] = $clumnName.' ( '.$totalProdQty.')'.' can not be exists sewing qty('.$totalSewing.')';
                                    DB::rollback();
                                    return $data;
                                }
                            }else{
                                $totalCutting = $ordClrKeyBy[$value['ord_clr']]['cutting_qty']??0;
                                if($totalProdQty > $totalCutting){
                                    $data['message'] = $clumnName.' ( '.$totalProdQty.')'.' can not be exists cutting qty('.$totalCutting.')';
                                    DB::rollback();
                                    return $data;
                                }
                            }
                        }
                        
                        $updateOrdClr[] = [
                            'data' => [
                                $clumnName => $totalProdQty
                            ],
                            'keyval' => $value['ord_clr_id']
                        ];
                    }
                }
            }
            // dd($updateOrdClr);
            // 
            if(count($updateOrdClr) > 0){
                $chunkedOrdClr = array_chunk($updateOrdClr, 100);
                foreach ($chunkedOrdClr as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_os.os_order_color')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }
            $data['message'] = "successfully updated!";
            $data['type'] = 'success';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function saveDailyProd(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->input;
        $resProdData = $request->data;
        // dd($resProdData);
        DB::beginTransaction();

        try {
            $insertProd = [];
            $updateProd = [];
            $updateOrdClr = [];
            $ordClrData = [];

            $colorList = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $qtyKeys = ['cutting_qty', 'sewing_qty', 'wash_send', 'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty'];

            foreach ($resProdData as $value) {
                $isNew = is_null($value['id']);

                // Skip if new and all qty are zero
                if ($isNew && !array_filter(array_intersect_key($value, array_flip($qtyKeys)))) {
                    continue;
                }
                // dd($value);
                // PO-wise distribution logic
                if ($value['row_type'] === 'clr' && (int)$value['total_po'] > 1) {
                    // Get all POs for this order/color
                    $getData = DB::table('mbm_os.os_order_color as oc')
                        ->select(
                            'o.mr_order_code', 'o.odd', 'o.os_order_code', 'o.type', 'o.style', 'o.order_qty',
                            'o.os_unit_id', 'o.id as os_order_id', 'o.mr_order_id',
                            'oc.clr_id', 'oc.po_id', 'oc.clr_qty',
                            'oc.po_no', 'oc.id as ord_clr_id',
                            'oc.cutting_qty as total_cutting',
                            'oc.sewing_qty as total_sewing',
                            'oc.wash_qty as total_wash_prod',
                            'oc.wash_send as total_wash_send',
                            'oc.finish_qty as total_finish',
                            'oc.packing_qty as total_packing',
                            'oc.ship_qty as total_ship',
                            DB::raw("CONCAT(oc.os_order_id, '-', oc.clr_id, '-', oc.po_id) as ord_clr")
                        )
                        ->join('mbm_os.os_orders as o', 'oc.os_order_id', '=', 'o.id')
                        ->where('oc.os_order_id', $value['os_order_id'])
                        ->where('oc.clr_id', $value['clr_id'])
                        ->where('o.order_status', 'Active')
                        ->where('oc.status', 1)
                        ->where('oc.clr_qty', '>', 0)
                        ->orderBy('o.odd', 'asc')
                        ->get()
                        ->toArray();
                    // dd($getData);
                    // Get cumulative production excluding today
                    $prevProdGroup = DB::table('mbm_os.os_daily_productions')
                        ->where('os_order_id', $value['os_order_id'])
                        ->where('clr_id', $value['clr_id'])
                        ->whereDate('prod_date', '!=', $input['production_date']) // exclude today
                        ->select([
                            DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id) as ord_clr"),
                            DB::raw("SUM(cutting_qty) as cutting_qty"),
                            DB::raw("SUM(sewing_qty) as sewing_qty"),
                            DB::raw("SUM(wash_send) as wash_send"),
                            DB::raw("SUM(wash_qty) as wash_qty"),
                            DB::raw("SUM(finish_qty) as finish_qty"),
                            DB::raw("SUM(packing_qty) as packing_qty"),
                            DB::raw("SUM(ship_qty) as ship_qty"),
                        ])
                        ->groupBy('ord_clr')
                        ->get()
                        ->keyBy('ord_clr');

                    // Get today's existing daily production for this order/color/PO
                    $dailyProdGroup = DB::table('mbm_os.os_daily_productions')
                        ->whereDate('prod_date', $input['production_date'])
                        ->where('os_order_id', $value['os_order_id'])
                        ->select([
                            'id',
                            DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id) as ord_clr")
                        ])
                        ->get()
                        ->keyBy('ord_clr');

                    // Distribute each production step qty across POs
                    /*foreach ($qtyKeys as $step) {
                        $remainingQty = $value[$step] ?? 0;
                        // if ($remainingQty <= 0) continue;

                        foreach ($getData as &$row) {
                            $row = (array)$row;
                            $prodKey = $row['ord_clr'];
                            $prevQty = $prevProdGroup[$prodKey]->$step ?? 0;
                            $row[$step] = 0;
                            $checkQty = $row['clr_qty'];
                            // check step wise
                            
                            if($row['total_cutting'] > 0 && $step != 'cutting_qty') {
                                $checkQty = $row['total_cutting'];
                            }
                            $available = $checkQty - $prevQty;
                            if ($available <= 0) continue;

                            $toFill = min($available, $remainingQty);
                            $row[$step] = $toFill;
                            $remainingQty -= $toFill;

                            // Determine if new or existing production
                            $row['id'] = $dailyProdGroup[$prodKey]->id ?? null;
                        }
                        if ($remainingQty > 0) {
                            $getData = array_values($getData);
                            // total capacity (clr_qty or any weight base you choose)
                            $totalWeight = array_sum(array_column($getData, 'clr_qty'));

                            if ($totalWeight > 0) {
                                $allocatedTotal = 0;
                                $lastIndex = count($getData) - 1;
                                // dd($getData);
                                foreach ($getData as $i => &$row) {
                                    $row = (array)$row;

                                    // proportional share
                                    $share = ($row['clr_qty'] / $totalWeight) * $remainingQty;
                                    // round down except last row
                                    $addQty = ($i === $lastIndex)
                                        ? $remainingQty - $allocatedTotal
                                        : round($share);

                                    $row[$step] = ($row[$step] ?? 0) + $addQty;

                                    $allocatedTotal += $addQty;
                                }
                            }
                        }

                    }*/
                    // Stage dependency (capacity source)
                    $stageSource = [
                        'cutting_qty' => 'clr_qty',
                        'sewing_qty'  => 'total_cutting',
                        'wash_send'   => 'total_sewing',
                        'wash_qty'    => 'total_wash_send',
                        'finish_qty'  => 'total_wash_prod',
                        'packing_qty' => 'total_finish',
                        'ship_qty'    => 'total_packing',
                    ];

                    // Stage validation mapping
                    $stageValidation = [
                        'sewing_qty'  => ['total_cutting', 'cutting_qty'],
                        'wash_send'   => ['total_sewing', 'sewing_qty'],
                        'wash_qty'    => ['total_wash_send', 'wash_send'],
                        'finish_qty'  => ['total_wash_prod', 'wash_qty'],
                        'packing_qty' => ['total_finish', 'finish_qty'],
                        'ship_qty'    => ['total_packing', 'packing_qty'],
                    ];
                    
                    foreach ($qtyKeys as $step) {
                        $remainingQty = $value[$step] ?? 0;

                        foreach ($getData as &$row) {
                            $row = (array)$row;
                            $prodKey = $row['ord_clr'];
                            $prevQty = $prevProdGroup[$prodKey]->$step ?? 0;
                            $existingQty = $row[$step] ?? 0;

                            // Step source (previous stage) for validation
                            $sourceValue = $row[$stageSource[$step]] ?? 0;

                            // Stage-dependent available qty
                            $availableByStage = $sourceValue + $prevQty - $existingQty;

                            // Row remaining capacity (cannot exceed clr_qty)
                            if ($step === 'cutting_qty') {
                                $available = $row['clr_qty'] - ($row['cutting_qty'] ?? 0) - ($prevProdGroup[$prodKey]->cutting_qty ?? 0);
                            } else {
                                [$totalField, $todayField] = $stageValidation[$step];

                                $available = ($row[$totalField] ?? 0) + ($row[$todayField] ?? 0) - ($row[$step] ?? 0) - ($prevProdGroup[$prodKey]->$step ?? 0);
                            }

                            if ($available <= 0) continue;

                            $toFill = min($available, $remainingQty);

                            // Step validation (previous stage must have enough)
                            if (isset($stageValidation[$step])) {
                                [$totalField, $todayField] = $stageValidation[$step];
                                $availableFromPrevStage = ($row[$totalField] ?? 0) + ($row[$todayField] ?? 0);

                                if ($availableFromPrevStage < $toFill) continue;
                            }

                            // Allocate quantity
                            $row[$step] = ($row[$step] ?? 0) + $toFill;
                            $remainingQty -= $toFill;

                            // Assign today's production ID if exists
                            $row['id'] = $dailyProdGroup[$prodKey]->id ?? null;
                        }

                        // If still remaining, distribute proportionally
                        if ($remainingQty > 0) {
                            $getData = array_values($getData);
                            $totalWeight = array_sum(array_column($getData, 'clr_qty'));

                            if ($totalWeight > 0) {
                                $allocatedTotal = 0;
                                $lastIndex = count($getData) - 1;

                                foreach ($getData as $i => &$row) {
                                    $row = (array)$row;

                                    $share = ($row['clr_qty'] / $totalWeight) * $remainingQty;

                                    $addQty = ($i === $lastIndex)
                                        ? $remainingQty - $allocatedTotal
                                        : round($share);

                                    $row[$step] = ($row[$step] ?? 0) + $addQty;
                                    $allocatedTotal += $addQty;
                                }
                            }
                        }
                    }
                    $getData = array_values($getData);
                    // Now convert $getData into insert/update arrays
                    foreach ($getData as $rowPo) {
                        $ordClrData[] = [
                            'ord_clr_id' => $rowPo['ord_clr_id'],
                            // 'ord_clr' => $value['os_order_id'].'-'.$value['clr_id'].'-'.$value['po_id'], //$rowPo['ord_clr'],
                            'ord_clr' => $rowPo['ord_clr'],
                            'order_code' => $rowPo['mr_order_code'],
                            'type' => $rowPo['type'],
                            'clr_name' => $colorList[$rowPo['clr_id']] ?? null,
                            'po_no' => $rowPo['po_no']
                        ];
                        $common = [
                            'prod_date' => $input['production_date'],
                            'os_unit_id' => $rowPo['os_unit_id'],
                            'os_order_id' => $rowPo['os_order_id'],
                            'mr_order_id' => $rowPo['mr_order_id'],
                            'po_id' => $rowPo['po_id'],
                            'po_no' => $rowPo['po_no'],
                            'clr_id' => $rowPo['clr_id'],
                            'clr_qty' => $rowPo['clr_qty'],
                            'created_by' => auth()->id(),
                        ];

                        $quantities = array_intersect_key($rowPo, array_flip($qtyKeys));
                        if(!isset($rowPo['id'])) {
                            $isNew = true;
                        } else {
                            $isNew = is_null($rowPo['id']);
                        }
                        // check total quantity
                        $checkTotalQty = array_sum(array_filter($quantities, function ($v) {
                            return $v > 0;
                        }));
                        if ($isNew) {
                            if($checkTotalQty > 0) {
                                $sectionQty = [];

                                foreach ($qtyKeys as $key) {
                                    $sectionQty[$key] = $rowPo[$key] ?? 0;
                                }
                                $insertProd[] = $common + $sectionQty; // $quantities;
                            }
                        } else {
                            $updateProd[] = ['data' => $quantities, 'keyval' => $rowPo['id']];
                        }
                    }

                } else {
                    // dd($value);
                    $ordClrData[] = [
                        'ord_clr_id' => $value['ord_clr_id'],
                        'ord_clr' => $value['os_order_id'].'-'.$value['clr_id'].'-'.$value['po_id'],//$value['ord_clr'],
                        // 'ord_clr' => $value['ord_clr'],
                        'order_code' => $value['mr_order_code'],
                        'type' => $value['type'],
                        'clr_name' => $colorList[$value['clr_id']] ?? null,
                        'po_no' => $value['po_no']
                    ];
                    // Single PO or normal row
                    $common = [
                        'prod_date' => $input['production_date'],
                        'os_unit_id' => $value['os_unit_id'],
                        'os_order_id' => $value['os_order_id'],
                        'mr_order_id' => $value['mr_order_id'],
                        'po_id' => $value['po_id'],
                        'po_no' => $value['po_no'],
                        'clr_id' => $value['clr_id'],
                        'clr_qty' => $value['clr_qty'],
                        'created_by' => auth()->id(),
                    ];

                    $quantities = array_intersect_key($value, array_flip($qtyKeys));

                    if ($isNew) {
                        $insertProd[] = $common + $quantities;
                    } else {
                        $updateProd[] = ['data' => $quantities, 'keyval' => $value['id']];
                    }
                }
            }
            // dd($insertProd, $updateProd);
            // Insert & Update Daily Production
            if (count($insertProd) > 0) {
                DB::table('mbm_os.os_daily_productions')->insert($insertProd);
            }
            if (count($updateProd) > 0) {
                $chunkedProd = array_chunk($updateProd, 100);
                foreach ($chunkedProd as $update) {
                    if (count($update) > 0) {
                        (new QueryExtra)
                            ->table('mbm_os.os_daily_productions')
                            ->whereKey('id')
                            ->bulkup($update);
                    }
                }
            }

            // Update Order Color totals
            $getOrdClr = collect();
            $ordClrIds = collect($ordClrData)->pluck('ord_clr')->unique()->values();
            // dd($ordClrData);
            foreach ($ordClrIds->chunk(100) as $chunk) {
                $chunkArray = $chunk->toArray();
                $results = DB::table('mbm_os.os_daily_productions')
                    ->selectRaw('
                        SUM(cutting_qty) as total_cutting,
                        SUM(sewing_qty) as total_sewing,
                        SUM(wash_send) as total_wash_send,
                        SUM(wash_qty) as total_wash,
                        SUM(finish_qty) as total_finish,
                        SUM(packing_qty) as total_packing,
                        SUM(ship_qty) as total_ship,
                        CONCAT(os_order_id, "-", clr_id, "-", po_id) as ord_clr
                    ')
                    ->whereRaw("CONCAT(os_order_id, '-', clr_id, '-', po_id) IN (" . implode(',', array_fill(0, count($chunkArray), '?')) . ")", $chunkArray)
                    ->groupBy('os_order_id', 'clr_id', 'po_id')
                    ->get();

                $getOrdClr = $getOrdClr->merge($results);
            }
            $getOrdClr = $getOrdClr->keyBy('ord_clr');
            // dd($getOrdClr, $ordClrData);
            foreach ($ordClrData as $value) {
                $prodData = $getOrdClr[$value['ord_clr']] ?? null;
                if (!$prodData) continue;
                $validation = $this->validateProductionSteps($prodData, $value);
                if ($validation['error']) {
                    DB::rollback();
                    return ['message' => $validation['message']];
                }

                $updateOrdClr[] = [
                    'data' => [
                        'cutting_qty' => $prodData->total_cutting,
                        'sewing_qty' => $prodData->total_sewing,
                        'wash_send' => $prodData->total_wash_send,
                        'wash_qty' => $prodData->total_wash,
                        'finish_qty' => $prodData->total_finish,
                        'packing_qty' => $prodData->total_packing,
                        'ship_qty' => $prodData->total_ship,
                    ],
                    'keyval' => $value['ord_clr_id'],
                ];
            }
            // dd($updateOrdClr);
            if (count($updateOrdClr) > 0) {
                $chunkedOrdClr = array_chunk($updateOrdClr, 100);
                foreach ($chunkedOrdClr as $update) {
                    if (count($update) > 0) {
                        (new QueryExtra)
                            ->table('mbm_os.os_order_color')
                            ->whereKey('id')
                            ->bulkup($update);
                    }
                }
            }

            $data['message'] = "Successfully updated!";
            $data['type'] = 'success';
            DB::commit();

        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function saveDailyProdOld(Request $request)
    {
        $data['type'] = 'error';
        $input = $request->input;
        $resProdData = $request->data;
        $ordClrKeyBy = collect($resProdData)->keyBy('ord_clr');
        DB::beginTransaction();
        try {
            $insertProd = [];
            $updateProd = [];
            $updateOrdClr = [];
            $ordClrData = [];

            $colorList = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $qtyKeys = ['cutting_qty', 'sewing_qty', 'wash_send', 'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty'];

            foreach ($resProdData as $value) {
                $isNew = is_null($value['id']);

                // Skip if new and all qty are zero
                if ($isNew && !array_filter(array_intersect_key($value, array_flip($qtyKeys)))) {
                    continue;
                }

                // Build ordClrData only once
                $ordClrData[] = [
                    'ord_clr_id' => $value['ord_clr_id'],
                    'ord_clr' => $value['ord_clr'],
                    'order_code' => $value['mr_order_code'],
                    'type' => $value['type'],
                    'clr_name' => $colorList[$value['clr_id']] ?? null,
                    'po_no' => $value['po_no']
                ];

                $common = [
                    'prod_date' => $input['production_date'],
                    'os_unit_id' => $value['os_unit_id'],
                    'os_order_id' => $value['os_order_id'],
                    'mr_order_id' => $value['mr_order_id'],
                    'po_id' => $value['po_id'],
                    'po_no' => $value['po_no'],
                    'clr_id' => $value['clr_id'],
                    'clr_qty' => $value['clr_qty'],
                    'created_by' => auth()->id(),
                ];

                $quantities = array_intersect_key($value, array_flip($qtyKeys));

                if ($isNew) {
                    $insertProd[] = $common + $quantities;
                } else {
                    $updateProd[] = ['data' => $quantities, 'keyval' => $value['id']];
                }
            }

            // 
            if(count($insertProd) > 0){
                DB::table('mbm_os.os_daily_productions')->insert($insertProd);
            }
            if(count($updateProd) > 0){
                $chunkedProd = array_chunk($updateProd, 100);
                foreach ($chunkedProd as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_os.os_daily_productions')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            $getOrdClr = collect();
            $ordClrIds = collect($ordClrData)->pluck('ord_clr')->unique()->values();
            foreach ($ordClrIds->chunk(100) as $chunk) {
                $chunkArray = $chunk->toArray();

                $results = DB::table('mbm_os.os_daily_productions')
                    ->selectRaw('
                        SUM(cutting_qty) as total_cutting,
                        SUM(sewing_qty) as total_sewing,
                        SUM(wash_send) as total_wash_send,
                        SUM(wash_qty) as total_wash,
                        SUM(finish_qty) as total_finish,
                        SUM(packing_qty) as total_packing,
                        SUM(ship_qty) as total_ship,
                        CONCAT(os_order_id, "-", clr_id, "-", po_id) as ord_clr
                    ')
                    ->whereRaw("CONCAT(os_order_id, '-', clr_id, '-', po_id) IN (" . implode(',', array_fill(0, count($chunkArray), '?')) . ")", $chunkArray)
                    ->groupBy('os_order_id', 'clr_id', 'po_id')
                    ->get();

                $getOrdClr = $getOrdClr->merge($results);
            }
            $getOrdClr = $getOrdClr->keyBy('ord_clr');

            foreach ($ordClrData as $value) {
                $prodData = $getOrdClr[$value['ord_clr']] ?? null;
                if (!$prodData) continue;
                $validation = $this->validateProductionSteps($prodData, $value);
                if ($validation['error']) {
                    DB::rollback();
                    return ['message' => $validation['message']];
                }

                $updateOrdClr[] = [
                    'data' => [
                        'cutting_qty' => $prodData->total_cutting,
                        'sewing_qty' => $prodData->total_sewing,
                        'wash_send' => $prodData->total_wash_send,
                        'wash_qty' => $prodData->total_wash,
                        'finish_qty' => $prodData->total_finish,
                        'packing_qty' => $prodData->total_packing,
                        'ship_qty' => $prodData->total_ship,
                    ],
                    'keyval' => $value['ord_clr_id'],
                ];
            }

            // 
            if(count($updateOrdClr) > 0){
                $chunkedOrdClr = array_chunk($updateOrdClr, 100);
                foreach ($chunkedOrdClr as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_os.os_order_color')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            $data['message'] = "successfully updated!";
            $data['type'] = 'success';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    private function validateProductionSteps($prodData, $value)
    {
        $baseSteps = [
            ['wash', 'finish'],
            ['finish', 'packing'],
            ['packing', 'ship']
        ];

        $steps = ($value['type'] === 'F2P' || $value['type'] === 'F') 
            ? $baseSteps
            : array_merge([
                ['cutting', 'sewing'],
                ['sewing', 'wash_send'],
                ['wash_send', 'wash']
            ], $baseSteps);
        foreach ($steps as [$from, $to]) {
            $fromQty = (int)$prodData->{'total_' . $from};
            $toQty = (int)$prodData->{'total_' . $to};

            if (!($toQty <= $fromQty)) {
                return [
                    'error' => true,
                    'message' => "Order {$value['order_code']}, Color - {$value['clr_name']}, PO - {$value['po_no']} {$to} qty {$toQty} cannot exceed {$from} qty {$fromQty}"
                ];
            }
        }

        return ['error' => false];
    }

    public function getOprName($oprId)
    {
        $oprData = [
            1 => 'cutting_qty',
            2 => 'sewing_qty',
            8 => 'wash_send',
            9 => 'wash_qty',
            3 => 'finish_qty',
            4 => 'packing_qty',
            5 => 'ship_qty',
        ];
        return $oprData[$oprId];
    }

    public function report(Request $request)
    {
        $data['type'] = 'error';
        try {
            /*$getProd = DB::table('mbm_os.os_productions as prod')
                ->whereBetween('prod.prod_date', [$request->from_date, $request->to_date])
                ->where([
                    ['prod.os_unit_id', '=', $request->unit_id],
                    ['prod.opr_id', '=', $request->opr_id],
                ])
                ->leftJoin('mbm_os.os_orders as ord', 'prod.os_order_id', '=', 'ord.id')
                ->leftJoin('mbm_os.os_order_color as ordClr', function($join)
                {
                    $join->on('prod.os_order_id', '=', 'ordClr.os_order_id');
                    $join->on('prod.clr_id', '=', 'ordClr.clr_id');
                })
                ->select(
                    'ord.mr_order_code', 'ord.style', 'ord.order_qty',
                    'prod.id', 'prod.clr_id', 'prod.clr_qty', 'prod.prod_qty', 'prod.prod_date', 'prod.created_by',
                    'ordClr.id as ord_clr_id', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'ordClr.os_unit_id', 'ordClr.os_order_id', 'ordClr.mr_order_id',
                    DB::raw("CONCAT_WS('-', prod.os_order_id, prod.clr_id) as ord_clr")
                )
                ->orderBy('prod_date', 'asc')
                ->get();*/
            $getProd = DB::table('mbm_os.os_daily_productions as prod')
                ->whereBetween('prod.prod_date', [$request->from_date, $request->to_date])
                ->where([
                    ['prod.os_unit_id', '=', $request->unit_id]
                ])
                ->leftJoin('mbm_os.os_orders as ord', 'prod.os_order_id', '=', 'ord.id')
                ->select(
                    'ord.os_order_code as mr_order_code', 'ord.style', 'ord.order_qty', 'ord.mr_buyer_id',
                    'prod.id', 'prod.clr_id', 'prod.po_id', 'prod.clr_qty', 'prod.prod_date', 'prod.cutting_qty', 'prod.sewing_qty', 'prod.wash_send', 'prod.wash_qty', 'prod.finish_qty', 'prod.packing_qty', 'prod.ship_qty', 'prod.os_unit_id', 'prod.os_order_id', 'prod.mr_order_id','prod.po_no',
                    // DB::raw("CONCAT(prod.os_order_id, '-', prod.clr_id, '-', prod.po_id) as ord_clr")
                    DB::raw("
                        CASE 
                            WHEN ord.mr_buyer_id = 157 
                                THEN CONCAT(prod.os_order_id, '-', prod.clr_id, '-', prod.po_id)
                            ELSE CONCAT(prod.os_order_id, '-', prod.clr_id)
                        END as ord_clr
                    ")
                )
                ->where(DB::raw('
                    COALESCE(prod.cutting_qty, 0) +
                    COALESCE(prod.sewing_qty, 0) +
                    COALESCE(prod.wash_send, 0) +
                    COALESCE(prod.wash_qty, 0) +
                    COALESCE(prod.finish_qty, 0) +
                    COALESCE(prod.packing_qty, 0) +
                    COALESCE(prod.ship_qty, 0)
                 '), '>', 0)
                ->orderBy('prod_date', 'asc')
                ->get();    

            $getProd = collect($getProd)->groupBy('ord_clr')
                ->map(function ($q) {
                    $p = $q->first();
                    if ($p->mr_buyer_id != 157) {
                        $uniquePO = $q->unique('po_id');
                        $p->po_no = null;
                        $p->clr_qty     = $uniquePO->sum('clr_qty') ?? 0;
                        $p->cutting_qty = $q->sum('cutting_qty') ?? 0;
                        $p->sewing_qty = $q->sum('sewing_qty') ?? 0;
                        $p->wash_send   = $q->sum('wash_send') ?? 0;
                        $p->wash_qty    = $q->sum('wash_qty') ?? 0;
                        $p->finish_qty  = $q->sum('finish_qty') ?? 0;
                        $p->packing_qty = $q->sum('packing_qty') ?? 0;
                        $p->ship_qty    = $q->sum('ship_qty') ?? 0;
                    }
                    return $p;
                })->values();
            $collection = collect($getProd);
            $summary = [
                'total_cutting'   => $collection->sum('cutting_qty'),
                'total_sewing'    => $collection->sum('sewing_qty'),
                'total_wash_send' => $collection->sum('wash_send'),
                'total_wash'      => $collection->sum('wash_qty'),
                'total_finish'    => $collection->sum('finish_qty'),
                'total_packing'   => $collection->sum('packing_qty'),
                'total_ship'      => $collection->sum('ship_qty'),
            ];
            
            $data['values'] = [
                'data' => $getProd,
                'summary' => $summary,
            ];

            // dd($data);
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function orderClrReport(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'unit_id' => 'nullable|integer',
            'os_orders' => 'nullable|integer',
            'clr' => 'nullable|integer',
            'gsl_clr' => 'nullable|integer'
        ]);

        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $unitId = $request->input('unit_id');
        $osOrder = $request->input('os_orders');
        $clr = $request->input('clr');
        $style = $request->input('style');
        $gsl_clr = $request->input('gsl_clr');

        $query = DB::table('mbm_os.os_order_color as ooc')
            ->select(
                'oo.os_order_code',
                'oo.mr_order_code',
                DB::raw('SUM(oo.order_qty) as order_qty'),
                'oo.style',
                'oo.mr_style',
                'ou.unit_name',
                'ou.shortcode',
                'oo.odd',
                'ooc.clr_id',
                'mmc.clr_code',
                'mmc.clr_name',
                'mmc.clr_addt_name',
                DB::raw('SUM(ooc.clr_qty) as clr_qty')
            )
            ->leftJoin('mbm_os.os_orders as oo', 'oo.id', '=', 'ooc.os_order_id')
            ->leftJoin('mbm_os.os_units as ou', 'ou.id', '=', 'ooc.os_unit_id')
            ->leftJoin('cuttingedgedb.mr_material_color as mmc', 'mmc.clr_id', '=', 'ooc.clr_id')
            ->whereBetween('oo.odd', [$fromDate, $toDate]);

        if (!empty($unitId)) {
            $query->where('ooc.os_unit_id', $unitId);
        }

        if (!empty($osOrder)) {
            $query->where('oo.id', $osOrder);
        }

        if (!empty($clr)){
            $query->where('ooc.clr_id', $clr);
        }

        if (!empty($style)){
            $query->where('oo.style', $style);
        }

        if (!empty($gsl_clr)){
            $query->where('ooc.clr_id', $gsl_clr);
        }

        $data = $query
            ->groupBy('ooc.os_order_id', 'ooc.clr_id')
            ->orderBy('oo.odd', 'asc')
            ->get();

        return response()->json([
            'type' => 'success',
            'values' => ['data' => $data],
        ]);
    }
}
