<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Validator;

class DirectPiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();
        
        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['ship_modes'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');
        return view('merch.direct_pi.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'pi_no' => 'required',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required',
            'unit_id' => 'required',
            'supplier_id' => 'required'
        ]);


        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return response($result);
        }
        DB::beginTransaction();
        try {
            $buyerId = '';
            foreach ($request->items as $key => $item) {
                if($item['buyer_id'] != ''){
                    $buyerId = $item['buyer_id'];
                    break;
                }
            }
            
            $pi_master_id = DB::table('cm_pi_master')->insertGetId([
                "pi_no" => $request->pi_no,
                "ship_mode" => $request->ship_mode,
                "pi_date" => $request->pi_date,
                "pi_category" => $request->pi_category,
                "remarks" => $request->remarks,
                "total_pi_qty" => $request->total_qty,
                "total_pi_value" => $request->total_value,
                "unit_id" => $request->unit_id,
                "mr_buyer_b_id" => $buyerId,
                "mr_supplier_sup_id" => $request->supplier_id,
                "booking_master_id" => 0,
                "pi_type" => 1,
                "status" => 1,
                "pi_status" => "Active",
                'created_by'=>auth()->user()->id
            ]);
            foreach ($request->items as $key => $item) {
                if($item['order_id'] != null && $item['qty'] > 0 && $item['item_id'] != null){
                    DB::table('cm_pi_details')->insertGetId([
                        'pi_id'=>$pi_master_id,
                        'hs_code'=>$item['hs_code']??'',
                        'booking_id'=>0,
                        'order_id'=>$item['order_id'],
                        'additional_item'=>$item['additional_item']??'',
                        'mr_supplier_sup_id'=>$item['supplier_id'],
                        'mr_order_bom_costing_booking_id'=>$item['bom_id'],
                        'mr_cat_item_mcat_id'=>$item['item_cat_id'],
                        'mr_cat_item_id'=>$item['item_id'],
                        'depends_on'=> 0,
                        'clr_id'=>$item['clr_id'],
                        'art_id'=>$item['art_id'],
                        'size'=>$item['size'],
                        'consumption'=> number_format((float)$item['total_consumption'], 2, ".", ""),
                        'bk_consumption'=> number_format((float)$item['total_consumption'], 2, ".", ""),
                        'uom'=>$item['uom_id'],
                        'req_qty'=>$item['qty'],
                        'booking_qty'=>$item['qty'],
                        'pi_qty'=> $item['qty'],
                        'pi_unit_price'=> $item['price'],
                        'bk_unit_price'=> $item['price'],
                        'bk_value'=> $item['value'],
                        'pi_value'=> $item['value'],
                        'garments_qty'=>$item['garments_qty']
                    ]);
                }
            }
            DB::commit();
            $result['type'] = 'success';
            $result['message'][] = 'Successfully Created!';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'][] = $e->getMessage();
            return response($result);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function searchOrder(Request $request)
    {
        $data['type'] = 'success';
        $code = $request->code;
        try {
            $uom = collect(uom_by_id())->pluck('id', 'measurement_name');
            $items = collect(item_by_id());
            $poData = DB::table('mr_purchase_order');
            $poSqlData = $poData->toSql();

            $getOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', DB::raw('CONCAT_WS(" - ", order_code, po_no) AS order_po'), 'o.mr_buyer_b_id as buyer_id')
                ->leftJoin(DB::raw('(' . $poSqlData . ') AS po'), function ($join) use ($poData) {
                    $join->on('po.mr_order_entry_order_id', "o.order_id")->addBinding($poData->getBindings());
                })
                ->where(function ($q) use ($code) {
                    $q->where("o.order_code", "LIKE", "%{$code}%");
                    $q->orWhere("po.po_no", "LIKE", "%{$code}%");
                })
                ->take(10)
                ->get();

            $ordId = array_unique(array_column($getOrder->toArray(), 'order_id'));
            
            $bomItems = DB::table('mr_order_bom_costing_booking')
                ->select('id', 'order_id', 'mr_cat_item_id', 'uom', 'garments_qty', 'depends_on', 'precost_unit_price', 'mr_supplier_sup_id as supplier_id', 'mr_article_id as art_id', DB::raw('((consumption/100)*extra_percent)+consumption AS total_consumption'), 'clr_id', 'size', 'mr_material_category_mcat_id as item_cat_id')
                // ->leftJoin('mr_cat_item as i', 'i.id', 'mr_cat_item_id')
                ->whereIn('order_id', $ordId)
                ->get();
            $bomItems = collect($bomItems)->groupBy('order_id', true)
                ->map(function($q)use($items, $uom){
                    return collect($q)->map(function($p)use($items, $uom){
                        $p->item_name = $items[$p->mr_cat_item_id]->item_name;
                        $p->uom_id = $uom[$p->uom]??'';
                        return $p;
                    });
                });

            $getOrder = collect($getOrder)->map(function($q)use($bomItems){
                $q->bom = collect($bomItems[$q->order_id]??[])->values();
                return $q;
            });
            
            $data['value'] = $getOrder;
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function searchStlOrder(Request $request)
    {
        $data['type'] = 'success';
        $style = $request->style_no;
        $exFactory = $request->ex_factory;
        try {
            $styleData = DB::table('mr_style');
            $styleSqlData = $styleData->toSql();

            $ordOtherData = DB::table('mr_order_bom_other_costing');
            $ordOtherSqlData = $ordOtherData->toSql();

            $getOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.mr_buyer_b_id as buyer_id', 'ord.agent_fob as fob', 'o.order_code', 'o.order_qty', 'o.order_delivery_date')
                ->join(DB::raw('(' . $styleSqlData . ') AS stl'), function ($join) use ($styleData) {
                    $join->on('stl.stl_id', "o.mr_style_stl_id")->addBinding($styleData->getBindings());
                })
                ->leftJoin(DB::raw('(' . $ordOtherSqlData . ') AS ord'), function ($join) use ($ordOtherData) {
                    $join->on('ord.mr_order_entry_order_id', "o.order_id")->addBinding($ordOtherData->getBindings());
                })
                ->where(function ($q) use ($style, $exFactory) {
                    $q->where("stl.stl_no", "LIKE", "%{$style}%");
                    $q->orWhere("stl.stl_product_name", "LIKE", "%{$style}%");
                })
                ->when($exFactory != null, function ($q) use($exFactory){
                   $q->where("o.order_delivery_date", $exFactory);
                })
                ->get();
            
            $data['value'] = $getOrder;
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
