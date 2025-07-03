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
            $data['buyer_list'] = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['color_list'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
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
                // ->leftJoin('mr_purchase_order as po', 'oc.po_id', '=', 'po.po_id')
                ->where('oc.os_unit_id', $request->unit_id)
                ->where('o.order_status', 'Active')
                ->where('oc.status', 1)
                ->select([
                    'o.mr_order_code', 'o.os_order_code', 'o.type', 'o.style', 'o.order_qty',
                    'o.os_unit_id', 'o.id as os_order_id', 'o.mr_order_id',
                    'oc.clr_id', 'oc.po_id', 'oc.clr_qty',
                    'oc.po_no',
                    'oc.id as ord_clr_id',
                    'oc.cutting_qty as total_cutting',
                    'oc.sewing_qty as total_sewing',
                    'oc.wash_qty as total_wash_prod',
                    'oc.wash_send as total_wash_send',
                    'oc.finish_qty as total_finish',
                    'oc.packing_qty as total_packing',
                    'oc.ship_qty as total_ship',
                    DB::raw("CONCAT(oc.os_order_id, '-', oc.clr_id, '-', oc.po_id) as ord_clr")
                ])
                ->get();

            $daily = DB::table('mbm_os.os_daily_productions')
                ->whereDate('prod_date', $request->production_date)
                ->where('os_unit_id', $request->unit_id)
                ->select([
                    'id', 'cutting_qty', 'sewing_qty', 'wash_send',
                    'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty',
                    DB::raw("CONCAT(os_order_id, '-', clr_id, '-', po_id) as ord_clr")
                ])
                ->get()
                ->keyBy('ord_clr');


            $results = $orders->map(function ($item) use ($daily) {
                $prod = $daily[$item->ord_clr] ?? null;
                foreach (['cutting_qty', 'sewing_qty', 'wash_send', 'wash_qty', 'finish_qty', 'packing_qty', 'ship_qty'] as $field) {
                    $item->$field = $prod->$field ?? 0;
                }
                if(empty($prod)){
                    $item->id = null;
                }else {
                    $item->id = $prod->id;
                }
                return $item;
            });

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
        $ordClrKeyBy = collect($resProdData)->keyBy('ord_clr');
        // dd($request->all());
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

            /*foreach ($ordClrIds->chunk(100) as $chunk) {
                $getOrdClr = $getOrdClr->merge(
                    DB::table('mbm_os.os_daily_productions')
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
                        ->whereIn(DB::raw("CONCAT(os_order_id, "-", clr_id, "-", po_id)"), $chunk)
                        ->groupBy('os_order_id', 'clr_id')
                        ->get()
                );
            }*/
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

        $steps = ($value['type'] === 'F2P') 
            ? $baseSteps
            : array_merge([
                ['cutting', 'sewing'],
                ['sewing', 'wash_send'],
                ['wash_send', 'wash']
            ], $baseSteps);
        foreach ($steps as [$from, $to]) {
            $fromQty = $prodData->{'total_' . $from};
            $toQty = $prodData->{'total_' . $to};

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
                // ->leftJoin('mr_purchase_order as po', 'prod.po_id', 'po.po_id')
                ->select(
                    'ord.mr_order_code', 'ord.style', 'ord.order_qty',
                    'prod.id', 'prod.clr_id', 'prod.po_id', 'prod.clr_qty', 'prod.prod_date', 'prod.cutting_qty', 'prod.sewing_qty', 'prod.wash_send', 'prod.wash_qty', 'prod.finish_qty', 'prod.packing_qty', 'prod.ship_qty', 'prod.os_unit_id', 'prod.os_order_id', 'prod.mr_order_id','prod.po_no',
                    DB::raw("CONCAT(prod.os_order_id, '-', prod.clr_id, '-', prod.po_id) as ord_clr")
                )
                ->orderBy('prod_date', 'asc')
                ->get();    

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
            $data['type'] = 'success';
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
