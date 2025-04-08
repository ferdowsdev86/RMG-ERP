<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Hr\Line;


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
            $data = $this->_orderWiseData($filter);
        }

        if ($request->type == 'po') {
            $data = $this->poWiseData($filter);
        }

        $response = [
            'data' => $data,
            'type' => $filter->type,
            'generated_at' => Carbon::now()->format('d M, Y'),
            'generated_by' => auth()->user()->name,
        ];

        $response['buyer'] = null;
        if (!is_null($filter->buyer_id)) {
            $response['buyer'] = isset(buyer_by_id()[$filter->buyer_id]) ? buyer_by_id()[$filter->buyer_id]->b_shortname : null;
        }

        $response['order'] = null;
        if (!is_null($filter->order_id)) {
            $response['order'] = isset(order_by_id()[$filter->order_id]) ? order_by_id()[$filter->order_id]['order_code'] : null;
        }

        return response()->json($response);
    }

    private function _orderWiseData($filter)
    {
        $orders = DB::table("mr_order_entry as o")
            ->select(
                'o.prod_unit',
                DB::raw("CASE o.prod_unit WHEN 1 THEN 'MBM' WHEN 2 THEN 'CEIL' WHEN 3 THEN 'AQL' END as unit"),
                'o.order_id', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id',
                'o.order_qty', 'o.order_delivery_date', 'o.order_status', 'boc.agent_fob',
                DB::raw("ROUND(o.order_qty * boc.agent_fob, 2) as order_value")
            )
            ->leftJoin('mr_order_bom_other_costing as boc', 'boc.mr_order_entry_order_id', 'o.order_id')
            ->when($filter->unit_id, fn($q) => $q->where('o.prod_unit', $filter->unit_id))
            ->when($filter->buyer_id, fn($q) => $q->where('o.mr_buyer_b_id', $filter->buyer_id))
            ->when($filter->stl_id, fn($q) => $q->where('o.mr_style_stl_id', $filter->stl_id))
            ->when($filter->order_id, fn($q) => $q->where('o.order_id', $filter->order_id))
            ->when($filter->from_date && $filter->to_date, fn($q) => $q->whereBetween('o.order_delivery_date', [$filter->from_date, $filter->to_date]))
            ->where('o.order_qty', '>', 0)
            ->whereIn('o.order_type', [1, 2, 3, 5, 6])
            ->whereNotNull('boc.agent_fob')
            ->get();

        $orderIds = null_clean_array($orders->pluck('order_id')->toArray());
        if (empty($orderIds)) return $orders;

        // Production Data
        $results = collect();

        // Query the production data in chunks and optimize the query
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table("daily_productions as dp")
                ->select(
                    'dp.order_id',
                    'dp.mr_operation_type_id',
                    DB::raw("SUM(dp.prod_qty) as prod_qty")
                )
                ->where("dp.status", "Out")
                ->whereIn("dp.mr_operation_type_id", [LINE::OPR_CUTTING, LINE::OPR_SEWING, LINE::OPR_FINISHING, LINE::OPR_WASH])
                ->whereIn("dp.order_id", $chunk)
                ->groupBy('dp.order_id', 'dp.mr_operation_type_id')  // Group by order_id and operation_type_id
                ->get();

            // Accumulate the results efficiently
            $results = $results->merge($partial);
        }

        // Group the results by 'order_id' and then key by 'mr_operation_type_id' for each order
        $productionData = $results->groupBy('order_id')->map(function ($items) {
            return $items->keyBy('mr_operation_type_id');
        });

        // Shipping Data
        $shippingData = collect();
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table("mr_purchase_order as po")
                ->select('po.mr_order_entry_order_id as order_id', DB::raw("SUM(pcc.shift_qty) as shipping_qty"))
                ->leftJoin("mbm_production.pr_challan_child as pcc", "pcc.po_id", "po.po_id")
                ->leftJoin("mbm_production.pr_challan_master as pcm", "pcm.id", "pcc.pr_challan_master_id")
                ->whereIn("po.mr_order_entry_order_id", $chunk)
                ->when($filter->from_shipment_date, fn($q) => $q->whereDate('pcm.challan_date', $filter->from_shipment_date))
                ->groupBy('po.mr_order_entry_order_id')
                ->get();
            $shippingData = $shippingData->merge($partial);
        }
        $shippingData = $shippingData->keyBy('order_id');


        // Export Data
        $exportData = collect();
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table("mbmcomm.export_child_po_info as ecpi")
                ->select(
                    'ecpi.mr_order_entry_order_id as order_id',
                    DB::raw("SUM(CASE WHEN em.is_hub = 0 THEN ecpi.inv_qty ELSE 0 END) as final_ship_qty"),
                    DB::raw("SUM(CASE WHEN em.is_hub = 1 THEN ecpi.inv_qty - COALESCE(ecpi.transfer_qty, 0) ELSE 0 END) as hub_qty"),
                    DB::raw("ROUND(SUM(ecpi.value), 2) as ship_value")
                )
                ->leftJoin("mbmcomm.export_master as em", "em.id", "ecpi.export_master_id")
                ->whereIn("ecpi.mr_order_entry_order_id", $chunk)
                ->groupBy("ecpi.mr_order_entry_order_id")
                ->get();
            $exportData = $exportData->merge($partial);
        }
        $exportData = $exportData->keyBy("order_id");

        $fabricCost = collect();
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table('mr_order_bom_costing_booking as mb')
                ->leftJoin('mr_order_bom_costing_booking as max_rows', function ($join) {
                    $join->on('mb.order_id', '=', 'max_rows.order_id')
                        ->whereRaw('max_rows.consumption = (
                            SELECT MAX(consumption)
                            FROM mr_order_bom_costing_booking
                            WHERE order_id = mb.order_id
                        )');
                })
                ->select(
                    'mb.order_id',
                    DB::raw("'Fabric' as type"),
                    DB::raw("SUM(ROUND(mb.precost_req_qty, 2)) as total_precost_req_qty"),
                    DB::raw("SUM(ROUND(mb.precost_value, 2)) as total_precost_value")
                )
                ->where('mb.mr_material_category_mcat_id', 1)
                ->whereIn('mb.order_id', $chunk)
                ->groupBy('mb.order_id')
                ->get();
            $fabricCost = $fabricCost->merge($partial);
        }
        $fabricCost = $fabricCost->groupBy('order_id')->map(fn($items) => $items->keyBy('type'));

        $accessoriesCost = collect();
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table('mr_order_bom_costing_booking as mb')
                ->select(
                    'mb.order_id',
                    DB::raw("'Accessories' as type"),
                    DB::raw("SUM(ROUND(mb.precost_req_qty, 2)) as total_precost_req_qty"),
                    DB::raw("SUM(ROUND(mb.precost_value, 2)) as total_precost_value")
                )
                ->where('mb.mr_material_category_mcat_id', '!=', 1)
                ->whereIn('mb.order_id', $chunk)
                ->groupBy('mb.order_id')
                ->get();
            $accessoriesCost = $accessoriesCost->merge($partial);
        }
        $accessoriesCost = $accessoriesCost->groupBy('order_id')->map(fn($items) => $items->keyBy('type'));

        // PI Data
        $piData = collect();
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table("cm_pi_details as pid")
                ->leftJoin("cm_pi_size_details as psd", "psd.cm_pi_details_id", "pid.id")
                ->select(
                    'pid.order_id',
                    DB::raw("CASE WHEN pid.mr_cat_item_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END as type"),
                    DB::raw("
                        SUM(
                            CASE WHEN psd.id IS NOT NULL THEN COALESCE(psd.pi_qty, 0)
                                ELSE COALESCE(pid.pi_qty, 0)
                            END
                        ) as pi_qty
                    "),
                    DB::raw("
                        ROUND(SUM(
                            CASE WHEN psd.id IS NOT NULL THEN COALESCE(psd.pi_value, 0)
                                ELSE COALESCE(pid.pi_value, 0)
                            END
                        ), 2) as pi_value
                    ")
                )
                ->whereIn("pid.order_id", $chunk)
                ->groupBy("pid.order_id", DB::raw("CASE WHEN pid.mr_cat_item_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END"))
                ->get();
            $piData = $piData->merge($partial);
        }
        $piData = $piData->groupBy('order_id')->map(fn($items) => $items->keyBy('type'));

        // Wash Cost
        $washData = collect();
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table("mr_order_operation_n_cost")
                ->select("mr_order_entry_order_id", DB::raw("ROUND(unit_price, 2) as unit_price"))
                ->where("mr_operation_opr_id", LINE::OPR_WASH)
                ->whereIn("mr_order_entry_order_id", $chunk)
                ->get();
            $washData = $washData->merge($partial);
        }
        $washData = $washData->keyBy('mr_order_entry_order_id');

        $styles = style_by_id();
        $buyers = buyer_by_id();

        return $orders->map(function ($order) use ($productionData, $shippingData, $exportData, $fabricCost, $accessoriesCost, $piData, $washData, $styles, $buyers) {
            $order->style = $styles[$order->mr_style_stl_id]['stl_no'] ?? '-';
            $order->buyer = $buyers[$order->mr_buyer_b_id]->b_shortname ?? '-';

            foreach ([LINE::OPR_CUTTING => 'cutting_qty', LINE::OPR_SEWING => 'sewing_qty', LINE::OPR_FINISHING => 'finishing_qty', LINE::OPR_WASH => 'wash_qty'] as $op => $field) {
                $order->$field = $productionData[$order->order_id][$op]->prod_qty ?? 0;
            }

            $order->shipping_qty = $shippingData[$order->order_id]->shipping_qty ?? 0;

            if (isset($exportData[$order->order_id])) {
                $e = $exportData[$order->order_id];
                $order->final_ship_qty = $e->final_ship_qty;
                $order->hub_qty = $e->hub_qty;
                $order->ship_value = $e->ship_value;
            }

            foreach (['Fabric', 'Accessories'] as $type) {
                $orderKey = strtolower($type);
        
                // Dynamically access cost and PI data
                $costData = ${$orderKey . 'Cost'}[$order->order_id][$type] ?? null;
                $piInfo = $piData[$order->order_id][$type] ?? null;
        
                // Set properties with fallback to 0
                $order->{$orderKey . '_precost_qty'} = $costData->total_precost_req_qty ?? 0;
                $order->{$orderKey . '_precost_value'} = $costData->total_precost_value ?? 0;
                $order->{$orderKey . '_pi_qty'} = $piInfo->pi_qty ?? 0;
                $order->{$orderKey . '_pi_value'} = $piInfo->pi_value ?? 0;
            }

            $unitPrice = isset($washData[$order->order_id]) ? (float) $washData[$order->order_id]->unit_price : 0;
            $order->wash_rate = $unitPrice;
            $order->wash_precost_value = round($unitPrice * $order->order_qty, 2);
            $order->wash_actual_value = round($unitPrice * $order->wash_qty, 2);

            $order->vac_precost_value = 0;
            $order->vac_actual_value = 0;

            return $order;
        });
    }

    private function orderWiseData($filter)
    {
        $orders = DB::table("mr_order_entry as o")
            ->select(
                'o.prod_unit',
                DB::raw("CASE o.prod_unit WHEN 1 THEN 'MBM' WHEN 2 THEN 'CEIL' WHEN 3 THEN 'AQL' END as unit"),
                'o.order_id', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id',
                'o.order_qty', 'o.order_delivery_date', 'o.order_status', 'boc.agent_fob',
                DB::raw("ROUND(o.order_qty * boc.agent_fob, 2) as order_value")
            )
            ->leftJoin('mr_order_bom_other_costing as boc', 'boc.mr_order_entry_order_id', 'o.order_id')
            ->when($filter->unit_id, fn($q) => $q->where('o.prod_unit', $filter->unit_id))
            ->when($filter->buyer_id, fn($q) => $q->where('o.mr_buyer_b_id', $filter->buyer_id))
            ->when($filter->stl_id, fn($q) => $q->where('o.mr_style_stl_id', $filter->stl_id))
            ->when($filter->order_id, fn($q) => $q->where('o.order_id', $filter->order_id))
            ->when($filter->from_date && $filter->to_date, fn($q) => $q->whereBetween('o.order_delivery_date', [$filter->from_date, $filter->to_date]))
            ->where('o.order_qty', '>', 0)
            ->whereIn('o.order_type', [1, 2, 3, 5, 6])
            ->whereNotNull('boc.agent_fob')
            ->get();

        $orderIds = null_clean_array($orders->pluck('order_id')->toArray());
        if (empty($orderIds)) return $orders;

        // Production Data
        $results = collect();

        // Query the production data in chunks and optimize the query
        foreach (array_chunk($orderIds, 1000) as $chunk) {
            $partial = DB::table("daily_productions as dp")
                ->select(
                    'dp.order_id',
                    'dp.mr_operation_type_id',
                    DB::raw("SUM(dp.prod_qty) as prod_qty")
                )
                ->where("dp.status", "Out")
                ->whereIn("dp.mr_operation_type_id", [LINE::OPR_CUTTING, LINE::OPR_SEWING, LINE::OPR_FINISHING, LINE::OPR_WASH])
                ->whereIn("dp.order_id", $chunk)
                ->groupBy('dp.order_id', 'dp.mr_operation_type_id')  // Group by order_id and operation_type_id
                ->get();

            // Accumulate the results efficiently
            $results = $results->merge($partial);
        }

        // Group the results by 'order_id' and then key by 'mr_operation_type_id' for each order
        $productionData = $results->groupBy('order_id')->map(function ($items) {
            return $items->keyBy('mr_operation_type_id');
        });

        // Shipping Data
        $shippingData = DB::table("mr_purchase_order as po")
            ->select('po.mr_order_entry_order_id as order_id', DB::raw("SUM(pcc.shift_qty) as shipping_qty"))
            ->leftJoin("mbm_production.pr_challan_child as pcc", "pcc.po_id", "po.po_id")
            ->leftJoin("mbm_production.pr_challan_master as pcm", "pcm.id", "pcc.pr_challan_master_id")
            ->whereIn("po.mr_order_entry_order_id", $orderIds)
            ->when($filter->from_shipment_date, fn($q) => $q->whereDate('pcm.challan_date', $filter->from_shipment_date))
            ->groupBy('po.mr_order_entry_order_id')
            ->get()
            ->keyBy('order_id');

        // Export Data
        $exportData = DB::table("mbmcomm.export_child_po_info as ecpi")
            ->select(
                'ecpi.mr_order_entry_order_id as order_id',
                DB::raw("SUM(CASE WHEN em.is_hub = 0 THEN ecpi.inv_qty ELSE 0 END) as final_ship_qty"),
                DB::raw("SUM(CASE WHEN em.is_hub = 1 THEN ecpi.inv_qty - COALESCE(ecpi.transfer_qty, 0) ELSE 0 END) as hub_qty"),
                DB::raw("ROUND(SUM(ecpi.value), 2) as ship_value")
            )
            ->leftJoin("mbmcomm.export_master as em", "em.id", "ecpi.export_master_id")
            ->whereIn("ecpi.mr_order_entry_order_id", $orderIds)
            ->groupBy("ecpi.mr_order_entry_order_id")
            ->get()
            ->keyBy("order_id");

        $fabricCost = DB::table('mr_order_bom_costing_booking as mb')
            ->leftJoin('mr_order_bom_costing_booking as max_rows', function ($join) {
                $join->on('mb.order_id', '=', 'max_rows.order_id')
                    ->whereRaw('max_rows.consumption = (
                        SELECT MAX(consumption)
                        FROM mr_order_bom_costing_booking
                        WHERE order_id = mb.order_id
                    )');
            })
            ->select(
                'mb.order_id',
                DB::raw("'Fabric' as type"),
                DB::raw("SUM(ROUND(mb.precost_req_qty, 2)) as total_precost_req_qty"),
                DB::raw("SUM(ROUND(mb.precost_value, 2)) as total_precost_value")
            )
            ->where('mb.mr_material_category_mcat_id', 1)
            ->whereIn('mb.order_id', $orderIds)
            ->groupBy('mb.order_id')
            ->get()
            ->groupBy('order_id')
            ->map(fn($items) => $items->keyBy('type'));

        $accessoriesCost = DB::table('mr_order_bom_costing_booking as mb')
            ->select(
                'mb.order_id',
                DB::raw("'Accessories' as type"),
                DB::raw("SUM(ROUND(mb.precost_req_qty, 2)) as total_precost_req_qty"),
                DB::raw("SUM(ROUND(mb.precost_value, 2)) as total_precost_value")
            )
            ->where('mb.mr_material_category_mcat_id', '!=', 1)
            ->whereIn('mb.order_id', $orderIds)
            ->groupBy('mb.order_id')
            ->get()
            ->groupBy('order_id')
            ->map(fn($items) => $items->keyBy('type'));

        // PI Data
        $piData = DB::table("cm_pi_details as pid")
            ->leftJoin("cm_pi_size_details as psd", "psd.cm_pi_details_id", "pid.id")
            ->select(
                'pid.order_id',
                DB::raw("CASE WHEN pid.mr_cat_item_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END as type"),
                DB::raw("
                    SUM(
                        CASE WHEN psd.id IS NOT NULL THEN COALESCE(psd.pi_qty, 0)
                            ELSE COALESCE(pid.pi_qty, 0)
                        END
                    ) as pi_qty
                "),
                DB::raw("
                    ROUND(SUM(
                        CASE WHEN psd.id IS NOT NULL THEN COALESCE(psd.pi_value, 0)
                            ELSE COALESCE(pid.pi_value, 0)
                        END
                    ), 2) as pi_value
                ")
            )
            ->whereIn("pid.order_id", $orderIds)
            ->groupBy("pid.order_id", DB::raw("CASE WHEN pid.mr_cat_item_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END"))
            ->get()
            ->groupBy('order_id')
            ->map(fn($items) => $items->keyBy('type'));

        // Wash Cost
        $washData = DB::table("mr_order_operation_n_cost")
            ->select("mr_order_entry_order_id", DB::raw("ROUND(unit_price, 2) as unit_price"))
            ->where("mr_operation_opr_id", LINE::OPR_WASH)
            ->whereIn("mr_order_entry_order_id", $orderIds)
            ->get()
            ->keyBy('mr_order_entry_order_id');

        $styles = style_by_id();
        $buyers = buyer_by_id();

        return $orders->map(function ($order) use ($productionData, $shippingData, $exportData, $fabricCost, $accessoriesCost, $piData, $washData, $styles, $buyers) {
            $order->style = $styles[$order->mr_style_stl_id]['stl_no'] ?? '-';
            $order->buyer = $buyers[$order->mr_buyer_b_id]->b_shortname ?? '-';

            foreach ([LINE::OPR_CUTTING => 'cutting_qty', LINE::OPR_SEWING => 'sewing_qty', LINE::OPR_FINISHING => 'finishing_qty', LINE::OPR_WASH => 'wash_qty'] as $op => $field) {
                $order->$field = $productionData[$order->order_id][$op]->prod_qty ?? 0;
            }

            $order->shipping_qty = $shippingData[$order->order_id]->shipping_qty ?? 0;

            if (isset($exportData[$order->order_id])) {
                $e = $exportData[$order->order_id];
                $order->final_ship_qty = $e->final_ship_qty;
                $order->hub_qty = $e->hub_qty;
                $order->ship_value = $e->ship_value;
            }

            foreach (['Fabric', 'Accessories'] as $type) {
                $orderKey = strtolower($type);
        
                // Dynamically access cost and PI data
                $costData = ${$orderKey . 'Cost'}[$order->order_id][$type] ?? null;
                $piInfo = $piData[$order->order_id][$type] ?? null;
        
                // Set properties with fallback to 0
                $order->{$orderKey . '_precost_qty'} = $costData->total_precost_req_qty ?? 0;
                $order->{$orderKey . '_precost_value'} = $costData->total_precost_value ?? 0;
                $order->{$orderKey . '_pi_qty'} = $piInfo->pi_qty ?? 0;
                $order->{$orderKey . '_pi_value'} = $piInfo->pi_value ?? 0;
            }

            $unitPrice = isset($washData[$order->order_id]) ? (float) $washData[$order->order_id]->unit_price : 0;
            $order->wash_rate = $unitPrice;
            $order->wash_precost_value = round($unitPrice * $order->order_qty, 2);
            $order->wash_actual_value = round($unitPrice * $order->wash_qty, 2);

            $order->vac_precost_value = 0;
            $order->vac_actual_value = 0;

            return $order;
        });
    }


    private function orderWiseData2($filter)
    {
        $orders = DB::table("mr_order_entry as o")
            ->select('o.prod_unit',
            DB::raw("CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' END as unit"),
            'o.order_id', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id', 'o.order_qty', 'o.order_delivery_date', 'o.order_status', 'boc.agent_fob', DB::raw("o.order_qty * boc.agent_fob as order_value"))
            ->leftJoin('mr_order_bom_other_costing as boc', 'boc.mr_order_entry_order_id', 'o.order_id')
            ->when(!is_null($filter->unit_id), function ($query) use ($filter) {
                $query->where('o.prod_unit', $filter->unit_id);
            })
            ->when(!is_null($filter->buyer_id), function ($query) use ($filter) {
                $query->where('o.mr_buyer_b_id', $filter->buyer_id);
            })
            ->when(!is_null($filter->stl_id), function ($query) use ($filter) {
                $query->where('o.style_stl_id', $filter->stl_id);
            })
            ->when(!is_null($filter->order_id), function ($query) use ($filter) {
                $query->where('o.order_id', $filter->order_id);
            })
            ->when(!is_null($filter->from_date) && !is_null($filter->to_date), function ($query) use ($filter) {
                $query->whereBetween('order_delivery_date', [$filter->from_date, $filter->to_date]);
            })
            // ->where('o.order_id', 13565)
            ->get();

        $orderIds = null_clean_array($orders->pluck('order_id')->toArray());
        // dump($orderIds);

        // $orderIds = [13565];
        $productions = DB::table("mr_purchase_order as po")
            ->select(
                'po.mr_order_entry_order_id as order_id', 
                'po.po_id', 
                DB::raw("SUM(dp.prod_qty) as prod_qty"), 
                DB::raw("pcc.shift_qty as shipping_qty"),
                "dp.mr_operation_type_id",
                DB::raw("CONCAT_WS('-', po.mr_order_entry_order_id, po.po_id) as op_key"),
                "em.is_hub",
                "ecpi.inv_qty",
                "ecpi.transfer_qty",
                DB::raw("SUM(COALESCE(CASE WHEN em.is_hub = 0 THEN ecpi.inv_qty ELSE 0 END, 0)) as final_ship_qty"),
                DB::raw("SUM(COALESCE(CASE WHEN em.is_hub = 1 THEN (ecpi.inv_qty - COALESCE(ecpi.transfer_qty, 0)) ELSE 0 END, 0)) as hub_qty"),
                DB::raw("SUM(ecpi.value) as ship_value"),
            )
            ->leftJoin("daily_productions as dp", "dp.order_id", "po.mr_order_entry_order_id")
            ->leftJoin("mbm_production.pr_challan_child as pcc", "pcc.po_id", "po.po_id")
            ->leftJoin("mbm_production.pr_challan_master as pcm", "pcm.id", "pcc.pr_challan_master_id")
            ->leftJoin("mbmcomm.export_child_po_info as ecpi", "ecpi.mr_order_entry_order_id", "po.mr_order_entry_order_id")
            ->leftJoin("mbmcomm.export_master as em", "em.id", "ecpi.export_master_id")
            ->where("dp.status", "Out")
            ->whereIn("dp.mr_operation_type_id", [1, 2, 3])
            ->whereIn("po.mr_order_entry_order_id", $orderIds)
            ->whereIn("dp.order_id", $orderIds)
            ->when(!is_null($filter->from_shipment_date) && !is_null($filter->from_shipment_date), function ($query) use ($filter) {
                $query->whereBetween('challan_date', [$filter->from_shipment_date, $filter->from_shipment_date]);
            });

        $productions = $productions->groupBy('po.mr_order_entry_order_id', 'dp.mr_operation_type_id')
            ->get()
            ->groupBy('order_id') // Group by order_id
            ->map(function ($items) {
                return $items->keyBy('mr_operation_type_id'); // Then key by mr_operation_type_id
            });

        // dd($productions);

        $styles = style_by_id();
        $buyers = buyer_by_id();
        $orders->map(function ($order) use ($productions, $styles, $buyers) {
            $order->cutting_qty = 0;
            $order->sewing_qty = 0;
            $order->finishing_qty = 0;
            $order->shipping_qty = 0;
            $order->final_ship_qty = 0;
            $order->hub_qty = 0;
            $order->ship_value = 0;

            $order->style = $styles[$order->mr_style_stl_id] ? $styles[$order->mr_style_stl_id]['stl_no'] : '-';
            $order->buyer = $buyers[$order->mr_buyer_b_id] ? $buyers[$order->mr_buyer_b_id]->b_shortname : '-';
            
            if (isset($productions[$order->order_id])) {
                $operationData = $productions[$order->order_id];
                // dd($productions[$order->order_id]);
                $order->cutting_qty = isset($productions[$order->order_id][1]) ? $productions[$order->order_id][1]->prod_qty : 0;
                $order->sewing_qty = isset($productions[$order->order_id][2]) ? $productions[$order->order_id][2]->prod_qty : 0;
                $order->finishing_qty = isset($productions[$order->order_id][3]) ? $productions[$order->order_id][3]->prod_qty : 0;

                $order->shipping_qty = $productions[$order->order_id]->flatten()->unique('po_id')->sum('shipping_qty');

                // Sum final_ship_qty and hub_qty per order_id
                $order->final_ship_qty = $operationData->flatten()->unique('po_id')->sum('final_ship_qty');
                $order->hub_qty = $operationData->flatten()->unique('po_id')->sum('hub_qty');
                $order->ship_value = $operationData->flatten()->unique('po_id')->sum('ship_value');
            }

            return $order;
        });

        return $orders;
    }



    // private function orderWiseData($filter)
    // {
    //     // DB::enableQueryLog();
    //     $orders = DB::table("mr_order_entry as o")
    //         ->select(
    //             'o.prod_unit',
    //             DB::raw("CASE WHEN o.prod_unit = 1 THEN 'MBM' WHEN o.prod_unit = 2 THEN 'CEIL' WHEN o.prod_unit = 3 THEN 'AQL' END as unit"),
    //             'o.order_id', 'o.order_code', 'o.mr_buyer_b_id', 'o.mr_style_stl_id', 
    //             'o.order_qty', 'o.order_delivery_date', 'o.order_status', 'boc.agent_fob', 
    //             DB::raw("ROUND(o.order_qty * boc.agent_fob, 2) as order_value")
    //         )
    //         ->leftJoin('mr_order_bom_other_costing as boc', 'boc.mr_order_entry_order_id', 'o.order_id')
    //         ->when(!empty($filter->unit_id), function($query) use ($filter) {
    //             $query->where('o.prod_unit', $filter->unit_id);
    //         })
    //         ->when(!empty($filter->buyer_id), function($query) use ($filter) { 
    //             $query->where('o.mr_buyer_b_id', $filter->buyer_id); 
    //         })
    //         ->when(!empty($filter->stl_id), function($query) use ($filter) {
    //             $query->where('o.mr_style_stl_id', $filter->stl_id);
    //         })
    //         ->when(!empty($filter->order_id), function($query) use ($filter) {
    //             $query->where('o.order_id', $filter->order_id);
    //         })
    //         ->when(!empty($filter->from_date) && !empty($filter->to_date), function($query) use ($filter) {
    //             $query->whereBetween('o.order_delivery_date', [$filter->from_date, $filter->to_date]);
    //         })
    //         ->where('o.order_qty', '>', 0)
    //         ->whereIn('o.order_type', [1, 2, 3, 5, 6])
    //         ->where('boc.agent_fob', '!=', NULL)
    //         ->get();

    //     $orderIds = null_clean_array($orders->pluck('order_id')->toArray());

    //     if (empty($orderIds)) {
    //         return $orders; // Return early if no order IDs found
    //     }

    //     // Production Data
    //     $productionData = DB::table("mr_purchase_order as po")
    //         ->select(
    //             'po.mr_order_entry_order_id as order_id', 
    //             'po.po_id', 
    //             DB::raw("SUM(dp.prod_qty) as prod_qty"), 
    //             "dp.mr_operation_type_id",
    //             DB::raw("CONCAT_WS('-', po.mr_order_entry_order_id, po.po_id) as op_key")
    //         )
    //         ->leftJoin("daily_productions as dp", "dp.order_id", "po.mr_order_entry_order_id")
    //         ->where("dp.status", "Out")
    //         ->whereIn("dp.mr_operation_type_id", [1, 2, 3, LINE::OPR_WASH])
    //         ->whereIn("po.mr_order_entry_order_id", $orderIds)
    //         ->groupBy('po.mr_order_entry_order_id', 'dp.mr_operation_type_id', 'po.po_id')
    //         ->get()
    //         ->groupBy('order_id')
    //         ->map(function($items) {
    //             return $items->groupBy('mr_operation_type_id')->map(function ($item) {
    //                 return $item->first();
    //             });
    //         });

    //     // shiping Data
    //     $shippingData = DB::table("mr_purchase_order as po")
    //         ->select(
    //             'po.mr_order_entry_order_id as order_id', 
    //             'po.po_id', 
    //             DB::raw("SUM(pcc.shift_qty) as shipping_qty"), // Use MAX to prevent duplication
    //         )
    //         ->leftJoin("mbm_production.pr_challan_child as pcc", "pcc.po_id", "po.po_id")
    //         ->leftJoin("mbm_production.pr_challan_master as pcm", "pcm.id", "pcc.pr_challan_master_id")
    //         ->whereIn("po.mr_order_entry_order_id", $orderIds)
    //         ->when(!empty($filter->from_shipment_date), function($query) use ($filter) {
    //             $query->whereBetween('pcm.challan_date', [$filter->from_shipment_date, $filter->from_shipment_date]);
    //         })
    //         ->groupBy('po.mr_order_entry_order_id')
    //         ->get()->keyBy('order_id');
            
    //     // Export Data
    //     $exportData = DB::table("mr_purchase_order as po")
    //         ->select(
    //             'po.mr_order_entry_order_id as order_id', 
    //             'po.po_id',
    //             DB::raw("SUM(CASE WHEN em.is_hub = 0 THEN ecpi.inv_qty ELSE 0 END) as final_ship_qty"),
    //             DB::raw("SUM(CASE WHEN em.is_hub = 1 THEN (ecpi.inv_qty - COALESCE(ecpi.transfer_qty, 0)) ELSE 0 END) as hub_qty"),
    //             DB::raw("ROUND(SUM(ecpi.value), 2) as ship_value")
    //         )
    //         ->leftJoin("mbmcomm.export_child_po_info as ecpi", "ecpi.mr_order_entry_order_id", "po.mr_order_entry_order_id")
    //         ->leftJoin("mbmcomm.export_master as em", "em.id", "ecpi.export_master_id")
    //         ->whereIn("po.mr_order_entry_order_id", $orderIds)
    //         ->groupBy('po.mr_order_entry_order_id')
    //         ->get()->keyBy('order_id');

    //     // Fabric and Accessories Costing
    //     $subQueryForMaxConsumption = DB::table('mr_order_bom_costing_booking')
    //         ->select('order_id', DB::raw('MAX(consumption) as max_consumption'))
    //         ->whereIn('order_id', $orderIds)
    //         ->groupBy('order_id');

    //     // Perform the main query with the subquery join
    //     $fabricCost = DB::table('mr_order_bom_costing_booking as mb')
    //         ->joinSub($subQueryForMaxConsumption, 'max_rows', function ($join) {
    //             $join->on('mb.order_id', '=', 'max_rows.order_id')
    //                 ->on('mb.consumption', '=', 'max_rows.max_consumption');
    //         })
    //         ->select(
    //             'mb.order_id',
    //             DB::raw("CASE 
    //                         WHEN mb.mr_material_category_mcat_id = 1 THEN 'Fabric' 
    //                         ELSE 'Accessories' 
    //                     END as type"),
    //             DB::raw("SUM(ROUND(mb.precost_req_qty, 2)) as total_precost_req_qty"),
    //             DB::raw("SUM(ROUND(mb.precost_value, 2)) as total_precost_value")
    //         )
    //         ->whereIn('mb.order_id', $orderIds)
    //         ->groupBy('mb.order_id', DB::raw("CASE WHEN mb.mr_material_category_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END"))
    //         ->get()
    //         ->groupBy('order_id');

    //     // Map the grouped data to key by type (Fabric/Accessories)
    //     $fabricCost = $fabricCost->map(function ($costData) {
    //         // Manually access the 'type' value from each item
    //         return $costData->keyBy(function ($item) {
    //             return $item->type;  // Access the 'type' field from the query result
    //         });
    //     });

    //     // PI Data
    //     $piData = DB::table("cm_pi_details as pid")
    //         ->leftJoin("cm_pi_size_details as psd", "psd.cm_pi_details_id", "=", "pid.id")
    //         ->select(
    //             'pid.order_id',
    //             DB::raw("
    //                 CASE 
    //                     WHEN pid.mr_cat_item_mcat_id = 1 THEN 'Fabric'
    //                     ELSE 'Accessories'
    //                 END as type
    //             "),
    //             DB::raw("
    //                 SUM(
    //                     CASE 
    //                         WHEN psd.id IS NOT NULL THEN COALESCE(psd.pi_qty, 0)
    //                         ELSE COALESCE(pid.pi_qty, 0)
    //                     END
    //                 ) as pi_qty
    //             "),
    //             DB::raw("
    //                 ROUND(SUM(
    //                     CASE 
    //                         WHEN psd.id IS NOT NULL THEN COALESCE(psd.pi_value, 0)
    //                         ELSE COALESCE(pid.pi_value, 0)
    //                     END
    //                 ), 2) as pi_value
    //             ")
    //         )
    //         ->whereIn("pid.order_id", $orderIds)
    //         ->groupBy("pid.order_id", DB::raw("CASE WHEN pid.mr_cat_item_mcat_id = 1 THEN 'Fabric' ELSE 'Accessories' END"))
    //         ->get()
    //         ->groupBy('order_id');

    //     // Map the grouped data to key by type
    //     $piData = $piData->map(function($data) {
    //         return $data->keyBy('type');
    //     });

    //     // Wash Data
    //     $washData = DB::table("mr_order_operation_n_cost")
    //         ->select("mr_order_entry_order_id", DB::raw("ROUND(unit_price, 2) as unit_price"))
    //         ->where("mr_operation_opr_id", LINE::OPR_WASH)
    //         ->whereIn("mr_order_entry_order_id", $orderIds)
    //         ->get()
    //         ->keyBy('mr_order_entry_order_id');

    //     $styles = style_by_id();
    //     $buyers = buyer_by_id();

    //     return $orders->map(function ($order) use ($productionData, $shippingData, $exportData, $fabricCost, $piData, $washData, $styles, $buyers) {
    //         $order->cutting_qty = $order->sewing_qty = $order->finishing_qty = 0;
    //         $order->shipping_qty = $order->final_ship_qty = $order->hub_qty = $order->ship_value = 0;

    //         $order->style = isset($styles[$order->mr_style_stl_id]) && $styles[$order->mr_style_stl_id]['stl_no'] ? $styles[$order->mr_style_stl_id]['stl_no'] : '-';
    //         $order->buyer = isset($buyers[$order->mr_buyer_b_id]) && $buyers[$order->mr_buyer_b_id]->b_shortname ? $buyers[$order->mr_buyer_b_id]->b_shortname : '-';

    //         $order->cutting_qty = 0;
    //         $order->sewing_qty = 0;
    //         $order->finishing_qty = 0;
    //         $order->wash_qty = 0;

    //         if (isset($productionData[$order->order_id]) && !is_null($productionData[$order->order_id])) {
    //             $data = $productionData[$order->order_id];
    //             $order->cutting_qty = isset($data[1]) ? $data[1]->prod_qty : 0;
    //             $order->sewing_qty = isset($data[2]) ? $data[2]->prod_qty :  0;
    //             $order->finishing_qty = isset($data[3]) ? $data[3]->prod_qty : 0;
    //             $order->wash_qty = isset($data[LINE::OPR_WASH]) ? $data[LINE::OPR_WASH]->prod_qty : 0;

    //             unset($data);
    //         }

    //         if (isset($shippingData[$order->order_id]) && !is_null($shippingData[$order->order_id])) {
    //             $order->shipping_qty = $shippingData[$order->order_id]->shipping_qty;
    //         }

    //         if (isset($exportData[$order->order_id]) && !is_null($exportData[$order->order_id])) {
    //             $data = $exportData[$order->order_id];
    //             $order->final_ship_qty = $data->final_ship_qty;
    //             $order->hub_qty = $data->hub_qty;
    //             $order->ship_value = $data->ship_value;

    //             unset($data);
    //         }

    //         $order->fabric_precost_qty = 0;
    //         $order->fabric_precost_value = 0;
    //         $order->accessories_precost_qty = 0;
    //         $order->accessories_precost_value = 0;

    //         if (isset($fabricCost[$order->order_id])) {
    //             // dd($fabricCost[$order->order_id]);
    //             $order->fabric_precost_qty = isset($fabricCost[$order->order_id]['Fabric']) ? $fabricCost[$order->order_id]['Fabric']->total_precost_req_qty : 0;
    //             $order->fabric_precost_value = isset($fabricCost[$order->order_id]['Fabric']) ? $fabricCost[$order->order_id]['Fabric']->total_precost_value : 0;
    //             $order->accessories_precost_qty = isset($fabricCost[$order->order_id]['Accessories']) ? $fabricCost[$order->order_id]['Accessories']->total_precost_req_qty : 0;
    //             $order->accessories_precost_value = isset($fabricCost[$order->order_id]['Accessories']) ? $fabricCost[$order->order_id]['Accessories']->total_precost_value : 0;
    //         }

    //         $order->fabric_pi_qty = 0;
    //         $order->fabric_pi_value = 0;
    //         $order->accessories_pi_qty = 0;
    //         $order->accessories_pi_value = 0;

    //         if (isset($piData[$order->order_id])) {
    //             $order->fabric_pi_qty = isset($piData[$order->order_id]['Fabric']) ? $piData[$order->order_id]['Fabric']->pi_qty : 0;
    //             $order->fabric_pi_value = isset($piData[$order->order_id]['Fabric']) ? $piData[$order->order_id]['Fabric']->pi_value : 0;
    //             $order->accessories_pi_qty = isset($piData[$order->order_id]['Accessories']) ? $piData[$order->order_id]['Accessories']->pi_qty : 0;
    //             $order->accessories_pi_value = isset($piData[$order->order_id]['Accessories']) ? $piData[$order->order_id]['Accessories']->pi_value : 0;
    //         }

    //         // value added costing
    //         $order->vac_precost_value = 0;
    //         $order->vac_actual_value = 0;

    //         // wash costing
    //         $order->wash_precost_value = 0;
    //         $order->wash_rate = 0;
    //         $order->wash_actual_value = 0;
            
    //         if (isset($washData[$order->order_id])) {
    //             $order->wash_precost_value = round((float)$washData[$order->order_id]->unit_price * (float)$order->order_qty, 2);
    //             $order->wash_rate = $washData[$order->order_id]->unit_price;
    //             $order->wash_actual_value = round((float)$washData[$order->order_id]->unit_price * (float)$order->wash_qty, 2);
    //         }

    //         return $order;
    //     });
    // }

}
