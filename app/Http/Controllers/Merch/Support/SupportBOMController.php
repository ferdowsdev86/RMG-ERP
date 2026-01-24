<?php

namespace App\Http\Controllers\Merch\Support;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class SupportBOMController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
            try {

            $data['order_list'] = DB::table('mr_order_entry as oe')
            ->select('oe.order_id','oe.order_code')
            ->leftJoin("mr_order_bom_costing_booking as bcb","oe.order_id","bcb.order_id" )
            ->whereIn('bcb.booking_status',[1,2])
            ->distinct()
            ->orderBy('oe.order_id', 'desc')
            ->get(); 

            return view('merch.support.bom', compact('data'));

            } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
            }

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         

        $data["status"] = false;

        DB::beginTransaction();
        try {
          
            foreach ($request->select_bom as $key => $value)
             {
              
                $checkUpdate=DB::table('mr_order_bom_costing_booking')
                ->where('id', $value['bom_cost_bk_id'])
                ->update
                ([
                    'depends_on' => $value['depends_on'],
                    'booking_status' => $request->booking_status
                ]);
             }
             
            $data["status"] = true;
            $data["message"] = "Data Updated Successfully";
            
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data["message"] = $th->getMessage();
        }
        return response()->json($data);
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

    public function getData(Request $request)
    {
        try {
    
        $data = [];
       
            $buyer = buyer_by_id();
            $item = item_by_id();

            $supplier = DB::table('mr_supplier')
            ->select('sup_id', 'sup_name')
            ->where('status', 1)
            ->orderBy('sup_name', 'asc')
            ->get()
            ->keyBy('sup_id');

          


            $order_query = DB::table('mr_order_entry as a')
            ->leftJoin('mr_style as b', 'a.mr_style_stl_id', 'b.stl_id')
            ->select('a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'b.stl_no');
            if (!empty($request->order_id)) {
                $order_query->whereIn('a.order_id', $request->order_id);
            }
           
            $order = $order_query->get();
            $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking')->select('mr_cat_item_id', 'order_id', 'uom', 'id as bom_cost_bk_id', 'consumption', 'extra_percent', 'garments_qty', 'precost_req_qty', 'precost_unit_price', 'precost_value','depends_on','mr_supplier_sup_id','booking_status')->whereIn('order_id', $order->pluck('order_id'))->whereIn('booking_status',[1,2])->orderBy('mr_material_category_mcat_id', 'asc')->get()->groupBy('order_id');
         //   $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking')->select('mr_cat_item_id', 'order_id', 'uom', 'id as bom_cost_bk_id', 'consumption', 'extra_percent', 'garments_qty', 'precost_req_qty', 'precost_unit_price', 'precost_value','depends_on','mr_supplier_sup_id','booking_status')->whereIn('order_id', $order->pluck('order_id'))->orderBy('mr_material_category_mcat_id', 'asc')->get()->groupBy('order_id');
            $pi_details = DB::table('cm_pi_details')->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'consumption as pi_consumption', 'pi_qty')->whereIn('order_id', $order->pluck('order_id'))->get()->groupBy('bom_cost_bk_id');

            $st_inventory = DB::table('mbm_store_inventory.st_inventory')->select('gate_in_details_id', 'qty')->whereIn('order_id', $order->pluck('order_id'))->get();
            $gate_in_details = DB::table('mbm_store_inventory.gate_in_details as a')->leftJoin('cm_pi_details as b', 'a.cm_pi_details_id', 'b.id')->select('a.id as gate_in_details_id', 'b.mr_order_bom_costing_booking_id as bom_cost_bk_id')->whereIn('a.id', $st_inventory->pluck('gate_in_details_id')->unique())->get()->keyBy('gate_in_details_id');
            collect($st_inventory)->map(function ($q) use($gate_in_details){
                $q->bom_cost_bk_id = $gate_in_details[$q->gate_in_details_id]->bom_cost_bk_id ?? null;
                return $q;
            });
            $st_inventory = $st_inventory->groupBy('bom_cost_bk_id');

            collect($order)->map(function ($q) use ($buyer, $item, $ord_bom_cost_bk, $pi_details, $st_inventory, $supplier) {
                $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;
                $q->ord_bom_cost_bk = $ord_bom_cost_bk[$q->order_id] ?? null;

                collect($q->ord_bom_cost_bk)->map(function ($p) use ($item, $pi_details, $st_inventory, $supplier) {
                    $p->item_name = $item[$p->mr_cat_item_id]->item_name ?? null;
                    $p->supplier_name = $supplier[$p->mr_supplier_sup_id]->sup_name ?? null;
                    $p->pi_consumption = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->avg('pi_consumption') : null;
                    $p->pi_qty = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->sum('pi_qty') : null;
                    $p->received_qty = isset($st_inventory[$p->bom_cost_bk_id])? $st_inventory[$p->bom_cost_bk_id]->sum('qty'): null;
                    $p->remaining_qty = $p->pi_qty - $p->received_qty;
                    return $p;
                });

                return $q;
            });

            $data = $order;

            return response()->json($data);

        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
            }
    }
}
