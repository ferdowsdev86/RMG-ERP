<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class OrderReconciliationReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }

    public function index()
    {
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management'))
        {
            $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get()->toArray();
            array_unshift($units, (object) ["hr_unit_id" => -1, "hr_unit_name" => "All", "hr_unit_short_name" => "All"]);
            $default_unit_id = -1;
        }else{
            $units = collect(DB::table('hr_unit')->whereIn('hr_unit_id',auth()->user()->unit_permissions())->select('hr_unit_id','hr_unit_name','hr_unit_short_name')->orderBy('hr_unit_id','asc')->get())->whereIn('hr_unit_id',[1,2,3])->toArray();
            $default_unit_id = count($units) > 0 ? collect($units)->first()->hr_unit_id : null;
        }
        $buyers = buyer_by_id();
        return view('general_setting.order-reconciliation-report', compact('units','default_unit_id','buyers'));
    }

    public function dashboardData(Request $request)
    {
        // dd($request->all());
        $filter = (Object)[];
        $filter->unit_id = $request->unit_id ?? null;
        $filter->buyer_id = $request->buyer_id ?? null;
        $filter->stl_id = $request->stl_id ?? null;
        $filter->order_id = $request->order_id ?? null;
        $filter->po_id = $request->po_id ?? [];
        $filter->from_date = $request->from_date ?? null;
        $filter->to_date = $request->to_date ?? null;
        $filter->from_shipment_date = $request->from_shipment_date ?? null;
        $filter->to_shipment_date = $request->to_shipment_date ?? null;
        $filter->type = $request->type;

        // dd($request->type == 'order');

        if ($request->type == 'order') {
            $data = $this->orderWiseData($filter);
        }

        if ($request->type == 'po') {
            $data = $this->poWiseData($filter);
        }


        return response()->json($data);
    }

    // private function orderWiseData($filter)
    // {
    //     $orders = DB::table("mr_order_entry as o")
    //         ->select('o.prod_unit',
    //         DB::raw("CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' END as unit"),
    //         'o.order_id', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id', 'o.order_qty', 'o.order_delivery_date', 'o.order_status', 'boc.agent_fob', DB::raw("o.order_qty * boc.agent_fob as order_value"))
    //         ->leftJoin('mr_order_bom_other_costing as boc', 'boc.mr_order_entry_order_id', 'o.order_id')
    //         ->when(!is_null($filter->unit_id), function ($query) use ($filter) {
    //             $query->where('o.prod_unit', $filter->unit_id);
    //         })
    //         ->when(!is_null($filter->buyer_id), function ($query) use ($filter) {
    //             $query->where('o.mr_buyer_b_id', $filter->buyer_id);
    //         })
    //         ->when(!is_null($filter->stl_id), function ($query) use ($filter) {
    //             $query->where('o.style_stl_id', $filter->stl_id);
    //         })
    //         ->when(!is_null($filter->order_id), function ($query) use ($filter) {
    //             $query->where('o.order_id', $filter->order_id);
    //         })
    //         ->when(!is_null($filter->from_date) && !is_null($filter->to_date), function ($query) use ($filter) {
    //             $query->whereBetween('order_delivery_date', [$filter->from_date, $filter->to_date]);
    //         })
    //         // ->where('o.order_id', 13565)
    //         ->get();

    //     $orderIds = null_clean_array($orders->pluck('order_id')->toArray());
    //     // dump($orderIds);

    //     // $orderIds = [13565];
    //     $productions = DB::table("mr_purchase_order as po")
    //         ->select(
    //             'po.mr_order_entry_order_id as order_id', 
    //             'po.po_id', 
    //             DB::raw("SUM(dp.prod_qty) as prod_qty"), 
    //             DB::raw("pcc.shift_qty as shipping_qty"),
    //             "dp.mr_operation_type_id",
    //             DB::raw("CONCAT_WS('-', po.mr_order_entry_order_id, po.po_id) as op_key"),
    //             "em.is_hub",
    //             "ecpi.inv_qty",
    //             "ecpi.transfer_qty",
    //             DB::raw("SUM(COALESCE(CASE WHEN em.is_hub = 0 THEN ecpi.inv_qty ELSE 0 END, 0)) as final_ship_qty"),
    //             DB::raw("SUM(COALESCE(CASE WHEN em.is_hub = 1 THEN (ecpi.inv_qty - COALESCE(ecpi.transfer_qty, 0)) ELSE 0 END, 0)) as hub_qty"),
    //             DB::raw("SUM(ecpi.value) as ship_value"),
    //         )
    //         ->leftJoin("daily_productions as dp", "dp.order_id", "po.mr_order_entry_order_id")
    //         ->leftJoin("mbm_production.pr_challan_child as pcc", "pcc.po_id", "po.po_id")
    //         ->leftJoin("mbm_production.pr_challan_master as pcm", "pcm.id", "pcc.pr_challan_master_id")
    //         ->leftJoin("mbmcomm.export_child_po_info as ecpi", "ecpi.mr_order_entry_order_id", "po.mr_order_entry_order_id")
    //         ->leftJoin("mbmcomm.export_master as em", "em.id", "ecpi.export_master_id")
    //         ->where("dp.status", "Out")
    //         ->whereIn("dp.mr_operation_type_id", [1, 2, 3])
    //         ->whereIn("po.mr_order_entry_order_id", $orderIds)
    //         ->whereIn("dp.order_id", $orderIds)
    //         ->when(!is_null($filter->from_shipment_date) && !is_null($filter->from_shipment_date), function ($query) use ($filter) {
    //             $query->whereBetween('challan_date', [$filter->from_shipment_date, $filter->from_shipment_date]);
    //         });

    //     $productions = $productions->groupBy('po.mr_order_entry_order_id', 'dp.mr_operation_type_id')
    //         ->get()
    //         ->groupBy('order_id') // Group by order_id
    //         ->map(function ($items) {
    //             return $items->keyBy('mr_operation_type_id'); // Then key by mr_operation_type_id
    //         });

    //     // dd($productions);

    //     $styles = style_by_id();
    //     $buyers = buyer_by_id();
    //     $orders->map(function ($order) use ($productions, $styles, $buyers) {
    //         $order->cutting_qty = 0;
    //         $order->sewing_qty = 0;
    //         $order->finishing_qty = 0;
    //         $order->shipping_qty = 0;
    //         $order->final_ship_qty = 0;
    //         $order->hub_qty = 0;
    //         $order->ship_value = 0;

    //         $order->style = $styles[$order->mr_style_stl_id] ? $styles[$order->mr_style_stl_id]['stl_no'] : '-';
    //         $order->buyer = $buyers[$order->mr_buyer_b_id] ? $buyers[$order->mr_buyer_b_id]->b_shortname : '-';
            
    //         if (isset($productions[$order->order_id])) {
    //             $operationData = $productions[$order->order_id];
    //             // dd($productions[$order->order_id]);
    //             $order->cutting_qty = isset($productions[$order->order_id][1]) ? $productions[$order->order_id][1]->prod_qty : 0;
    //             $order->sewing_qty = isset($productions[$order->order_id][2]) ? $productions[$order->order_id][2]->prod_qty : 0;
    //             $order->finishing_qty = isset($productions[$order->order_id][3]) ? $productions[$order->order_id][3]->prod_qty : 0;

    //             $order->shipping_qty = $productions[$order->order_id]->flatten()->unique('po_id')->sum('shipping_qty');

    //             // Sum final_ship_qty and hub_qty per order_id
    //             $order->final_ship_qty = $operationData->flatten()->unique('po_id')->sum('final_ship_qty');
    //             $order->hub_qty = $operationData->flatten()->unique('po_id')->sum('hub_qty');
    //             $order->ship_value = $operationData->flatten()->unique('po_id')->sum('ship_value');
    //         }

    //         return $order;
    //     });

    //     return $orders;
    // }



    private function orderWiseData($filter)
    {
        DB::enableQueryLog();
        $orders = DB::table("mr_order_entry as o")
            ->select(
                'o.prod_unit',
                DB::raw("CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' END as unit"),
                'o.order_id', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id', 
                'o.order_qty', 'o.order_delivery_date', 'o.order_status', 'boc.agent_fob', 
                DB::raw("ROUND(o.order_qty * boc.agent_fob, 2) as order_value")
            )
            ->leftJoin('mr_order_bom_other_costing as boc', 'boc.mr_order_entry_order_id', 'o.order_id')
            ->when(!empty($filter->unit_id), function($query) use ($filter) {
                $query->where('o.prod_unit', $filter->unit_id);
            })
            ->when(!empty($filter->buyer_id), function($query) use ($filter) { 
                $query->where('o.mr_buyer_b_id', $filter->buyer_id); 
            })
            ->when(!empty($filter->stl_id), function($query) use ($filter) {
                $query->where('o.mr_style_stl_id', $filter->stl_id);
            })
            ->when(!empty($filter->order_id), function($query) use ($filter) {
                $query->where('o.order_id', $filter->order_id);
            })
            ->when(!empty($filter->from_date) && !empty($filter->to_date), function($query) use ($filter) {
                $query->whereBetween('o.order_delivery_date', [$filter->from_date, $filter->to_date]);
            })
            ->where('o.order_qty', '>', 0)
            ->whereIn('o.order_type', [1, 2, 3, 5, 6])
            ->where('boc.agent_fob', '!=', NULL)
            ->get();

        $orderIds = null_clean_array($orders->pluck('order_id')->toArray());

        if (empty($orderIds)) {
            return $orders; // Return early if no order IDs found
        }

        $productionData = DB::table("mr_purchase_order as po")
            ->select(
                'po.mr_order_entry_order_id as order_id', 
                'po.po_id', 
                DB::raw("SUM(dp.prod_qty) as prod_qty"), 
                "dp.mr_operation_type_id",
                DB::raw("CONCAT_WS('-', po.mr_order_entry_order_id, po.po_id) as op_key")
            )
            ->leftJoin("daily_productions as dp", "dp.order_id", "po.mr_order_entry_order_id")
            ->where("dp.status", "Out")
            ->whereIn("dp.mr_operation_type_id", [1, 2, 3])
            ->whereIn("po.mr_order_entry_order_id", $orderIds)
            ->groupBy('po.mr_order_entry_order_id', 'dp.mr_operation_type_id', 'po.po_id')
            ->get()
            ->groupBy('order_id')
            ->map(function($items) {
                return $items->groupBy('mr_operation_type_id')->map(function ($item) {
                    return $item->first();
                });
            });

        $shippingData = DB::table("mr_purchase_order as po")
            ->select(
                'po.mr_order_entry_order_id as order_id', 
                'po.po_id', 
                DB::raw("SUM(pcc.shift_qty) as shipping_qty"), // Use MAX to prevent duplication
            )
            ->leftJoin("mbm_production.pr_challan_child as pcc", "pcc.po_id", "po.po_id")
            ->leftJoin("mbm_production.pr_challan_master as pcm", "pcm.id", "pcc.pr_challan_master_id")
            ->whereIn("po.mr_order_entry_order_id", $orderIds)
            ->when(!empty($filter->from_shipment_date), function($query) use ($filter) {
                $query->whereBetween('pcm.challan_date', [$filter->from_shipment_date, $filter->from_shipment_date]);
            })
            ->groupBy('po.mr_order_entry_order_id')
            ->get()->keyBy('order_id');
            
        $exportData = DB::table("mr_purchase_order as po")
            ->select(
                'po.mr_order_entry_order_id as order_id', 
                'po.po_id',
                DB::raw("SUM(CASE WHEN em.is_hub = 0 THEN ecpi.inv_qty ELSE 0 END) as final_ship_qty"),
                DB::raw("SUM(CASE WHEN em.is_hub = 1 THEN (ecpi.inv_qty - COALESCE(ecpi.transfer_qty, 0)) ELSE 0 END) as hub_qty"),
                DB::raw("ROUND(SUM(ecpi.value), 2) as ship_value")
            )
            ->leftJoin("mbmcomm.export_child_po_info as ecpi", "ecpi.mr_order_entry_order_id", "po.mr_order_entry_order_id")
            ->leftJoin("mbmcomm.export_master as em", "em.id", "ecpi.export_master_id")
            ->whereIn("po.mr_order_entry_order_id", $orderIds)
            ->groupBy('po.mr_order_entry_order_id')
            ->get()->keyBy('order_id');

        $styles = style_by_id();
        $buyers = buyer_by_id();

        return $orders->map(function ($order) use ($productionData, $shippingData, $exportData, $styles, $buyers) {
            $order->cutting_qty = $order->sewing_qty = $order->finishing_qty = 0;
            $order->shipping_qty = $order->final_ship_qty = $order->hub_qty = $order->ship_value = 0;

            $order->style = isset($styles[$order->mr_style_stl_id]) && $styles[$order->mr_style_stl_id]['stl_no'] ? $styles[$order->mr_style_stl_id]['stl_no'] : '-';
            $order->buyer = isset($buyers[$order->mr_buyer_b_id]) && $buyers[$order->mr_buyer_b_id]->b_shortname ? $buyers[$order->mr_buyer_b_id]->b_shortname : '-';

            if (isset($productionData[$order->order_id]) && !is_null($productionData[$order->order_id])) {
                $data = $productionData[$order->order_id];
                $order->cutting_qty = isset($data[1]) ? $data[1]->prod_qty : 0;
                $order->sewing_qty = isset($data[2]) ? $data[2]->prod_qty :  0;
                $order->finishing_qty = isset($data[3]) ? $data[3]->prod_qty : 0;

                unset($data);
            }

            if (isset($shippingData[$order->order_id]) && !is_null($shippingData[$order->order_id])) {
                $order->shipping_qty = $shippingData[$order->order_id]->shipping_qty;
            }

            if (isset($exportData[$order->order_id]) && !is_null($exportData[$order->order_id])) {
                $data = $exportData[$order->order_id];
                $order->final_ship_qty = $data->final_ship_qty;
                $order->hub_qty = $data->hub_qty;
                $order->ship_value = $data->ship_value;

                unset($data);
            }

            return $order;
        });
    }

}
