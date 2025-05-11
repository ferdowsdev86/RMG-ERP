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
            $data['unit_list'] = collect($data['unit_select_list'])->pluck('unit_name', 'id');
            $data['buyer_list'] = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['color_list'] = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->whereIn('opr_id', [1,2,3,4,5,9])->orderBy('opr_id', 'asc')->get();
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
                    'ord.mr_order_code', 'ord.style', 'ord.order_qty',
                    'prod.id', 'prod.clr_id', 'prod.clr_qty', 'prod.prod_qty', 
                    'ordClr.id as ord_clr_id', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'ordClr.os_unit_id', 'ordClr.os_order_id', 'ordClr.mr_order_id',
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
                ->leftJoin('mbm_os.os_orders as ord', 'ordClr.os_order_id', '=', 'ord.id')
                ->select(
                    'ord.mr_order_code', 'ord.style', 'ord.order_qty',
                    'ordClr.clr_id', 'ordClr.clr_qty', 
                    'ordClr.id as ord_clr_id', 'ordClr.cutting_qty', 'ordClr.sewing_qty', 'ordClr.wash_qty', 'ordClr.finish_qty', 'ordClr.packing_qty', 'ordClr.ship_qty', 'ordClr.os_unit_id', 'ordClr.os_order_id', 'ordClr.mr_order_id',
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

    public function getOprName($oprId)
    {
        $oprData = [
            1 => 'cutting_qty',
            2 => 'sewing_qty',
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
            $getProd = DB::table('mbm_os.os_productions as prod')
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
                ->get();
            $getCreator = collect($getProd)->pluck('created_by')->unique();
            $totalProd = collect($getProd)->sum('prod_qty')??0;
            $totalClrQty = collect($getProd)->unique('ord_clr')->sum('clr_qty')??0;
            // dd($totalClrQty);
            // $getProd = collect($getProd)->groupBy('prod_date', true);
            $getUser = DB::table('users')->whereIn('id', $getCreator)->pluck('name', 'id');
            // dd($getProd);
            $data['values'] = [
                'data' => $getProd,
                'total_qty' => $totalProd,
                'total_clr_qty' => $totalClrQty,
                'users' => $getUser
            ];
            $data['type'] = 'success';
            // dd($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
