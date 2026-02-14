<?php

namespace App\Http\Controllers\StoreInventory;

use Carbon\Carbon;
use TableActivityLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\StoreInventory\FabricColorRoll;

class WashColorAssignController extends Controller
{
    public function index()
    {
        return view("store_inventory.wash_color.assign");
    }

    public function roll(Request $request)
    {
        $unit_id = $request->unit_id;
        $challans = $request->challans;

        $data = [];
        $result = [];
        $data['type'] = 'error';
        try {
            $challanList = collect($challans)->map(function ($value) {
                $challan = (array)json_decode($value);
                return [
                    'challan_no' => $challan['challan_no'],
                    'direct_status' => $challan['direct_status'],
                    'mr_supplier_id' => $challan['mr_supplier_id'],
                    'b_id' => $challan['b_id'],
                    'shrinkage_sheet' => $challan['shrinkage_sheet'],
                    'import_master_id' => $challan['import_master_id'],
                    'gi_id' => explode(',', $challan['gi_id']),
                ];
            })->all();
            $gate_info = [];
            foreach ($challanList as $key => $challan) {
                foreach ($challan['gi_id'] as $key => $value) {
                    $gate_info[$value] = [
                        'sup_id' => $challan['mr_supplier_id'],
                        'challan_no' => $challan['challan_no']
                    ];
                }
            }

            $buyers = collect($challanList)->pluck('b_id')->unique();
            if (count($buyers) > 1) {
                $data['message'] = 'There is multiple buyer exists';
                return $data;
            }
            $b_id = $buyers->first();
            $shrinkage_sheet = collect($challanList)->pluck('shrinkage_sheet')->first();

            // Separate direct and consignment gate-ins
            $giInIds = collect($challanList)->pluck('gi_id')->flatten()->unique()->all();
            $dirGateIn = collect($challanList)->where('direct_status', 1)->pluck('gi_id')->flatten()->unique()->all();
            $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select('fcr.id as fab_id', 'fcr.unit_id', 'fcr.gi_id as gate_in_id', 'fcr.gi_details_id', 'fcr.inspection_result_id as inspection_id', 'fcr.sup_roll_no', 'fcr.roll_no', 'fcr.remarks', 'fcr.aw_clr_id', 'fcr.aw_clr_name', 'fcr.aw_clr_addt_name', 'fcr.inv_yds', 'fcr.inv_width', 'fcr.cutable_width', 'fcr.act_width', 'fcr.stl_id', 'fcr.order_id', 'fcr.po_id', 'fcr.art_id', 'fcr.lot_no', 'fcr.source_point', 'fcr.bom_id', 'fcr.gi_order_id', 'fcr.gi_pi_id', 'fcr.gi_booking_id', 'fcr.group_name',
                    DB::raw("CONCAT(aw_clr_name, '-', IFNULL (aw_clr_addt_name, '')) as color_name"),
                    'fcr.wash_challan_id',
                    'fcr.is_headcut as head_cut_status',
                )
                ->whereIn('fcr.gi_id', $giInIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE])
                ->groupBy('fcr.roll_no')
                ->orderBy('fcr.roll_no', 'ASC')
                ->get();

            $ordIds = collect($rolls)->pluck('gi_order_id')->filter()->unique()->values();
            $piIds = collect($rolls)->pluck('gi_pi_id')->filter()->unique()->values();
            $bookingIds = collect($rolls)->pluck('gi_booking_id')->filter()->unique()->values();
            $getBomIds = collect($rolls)->pluck('bom_id')->filter()->unique()->values();
            // dd($ordIds, $piIds, $bookingIds, $getBomIds);

            $getBooking = [];
            // get booking info
            if(count($bookingIds) > 0) {
                /*$getBooking = DB::table('mr_booking_masters as bm')
                    ->selectRaw("
                        bm.id as pi_id, b.mr_cat_item_id as item_id, b.order_id, b.mr_order_bom_costing_booking_id as bom_id,
                        b.mr_booking_id as pi_no, b.art_id,
                        COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id,
                        COALESCE(bd.unit_consumption, b.booking_consumption) as consumption,
                        COALESCE(bd.garment_qty, b.qty) as garments_qty,
                        COALESCE(bd.qty, b.booking_qty) as pi_qty,
                        CONCAT(bm.id, '-', b.order_id, '-', b.mr_cat_item_id, '-', COALESCE(bd.crl_id, b.mr_material_color_id)) as pi_key,
                        'booking' as source_point
                    ")
                    ->leftJoin('mr_booking as b', 'bm.mr_booking_id', 'b.mr_booking_id')
                    ->leftJoin('mr_booking_details as bd', 'b.id', 'bd.booking_id')
                    ->whereIn('bm.id', $bookingIds)
                    ->whereIn('b.order_id', $ordIds)
                    ->whereIn('b.mr_order_bom_costing_booking_id', $getBomIds)
                    ->get()
                    ->toArray();*/
                $getBooking = DB::table('mr_booking as b')
                    ->selectRaw("
                        b.booking_master_id as pi_id, b.mr_cat_item_id as item_id, b.order_id, b.mr_order_bom_costing_booking_id as bom_id,
                        b.mr_booking_id as pi_no, b.art_id,
                        COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id,
                        COALESCE(bd.unit_consumption, b.booking_consumption) as consumption,
                        COALESCE(bd.garment_qty, b.qty) as garments_qty,
                        COALESCE(bd.qty, b.booking_qty) as pi_qty,
                        CONCAT(b.booking_master_id, '-', b.order_id, '-', b.mr_cat_item_id, '-', COALESCE(bd.crl_id, b.mr_material_color_id)) as pi_key,
                        'booking' as source_point
                    ")
                    ->leftJoin('mr_booking_details as bd', 'b.id', 'bd.booking_id')
                    ->whereIn('b.booking_master_id', $bookingIds)
                    ->whereIn('b.order_id', $ordIds)
                    ->whereIn('b.mr_order_bom_costing_booking_id', $getBomIds)
                    ->get()
                    ->toArray();
            }

            $getPi = [];
            // get pi info
            if(count($piIds) > 0) {
                $getPi = DB::table('cm_pi_master as p')
                    ->select(
                        'p.id as pi_id',
                        'p.pi_no',
                        'pd.order_id',
                        // 'pd.consumption',
                        'pd.mr_cat_item_id as item_id', 'pd.art_id','pd.mr_order_bom_costing_booking_id as bom_id',
                        DB::raw('COALESCE(psd.clr_id, pd.clr_id) as clr_id'),
                        DB::raw('COALESCE(psd.garment_qty, pd.garments_qty) as garments_qty'),
                        DB::raw('COALESCE(psd.pi_unit_consumption, pd.consumption) as consumption'),
                        DB::raw('COALESCE(psd.pi_qty, pd.pi_qty) as pi_qty'),
                        DB::raw("CONCAT(p.id, '-', pd.order_id, '-', pd.mr_cat_item_id, '-', COALESCE(psd.clr_id, pd.clr_id)) as pi_key"),
                        DB::raw("'pi' as source_point")
                    )
                    ->leftJoin('cm_pi_details as pd', 'p.id', '=', 'pd.pi_id')
                    ->leftJoin('cm_pi_size_details as psd', 'pd.id', '=', 'psd.cm_pi_details_id')
                    ->whereIn('p.id', $piIds)
                    ->whereIn('pd.order_id', $ordIds)
                    ->whereIn('pd.mr_order_bom_costing_booking_id', $getBomIds)
                    ->get()
                    ->toArray();
            }
            $pi = array_merge($getBooking, $getPi);
            
            $getColor = material_color_by_id();
            
            $orderKeyList = collect($pi)->groupBy('order_id')
                ->map(function($q){
                    return $q->first();
                });

            // Retrieve orders
            $getOrder = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_delivery_date as delivery_date', 'o.order_qty')
                ->get()
                ->keyBy('order_id');

            $piInfo = collect($pi)->map(function ($q) use ($getColor, $getOrder) {
                $q->order_no = $getOrder[$q->order_id]->order_code ?? null;
                $q->delivery_date = $getOrder[$q->order_id]->delivery_date ?? null;
                $q->stl_no = $getOrder[$q->order_id]->stl_no ?? null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name ?? null;
                $q->addt_clr_name = $getColor[$q->clr_id]->clr_addt_name ?? null;
                return $q;
            });

            $getPO = DB::table('mr_purchase_order as p')
                ->select(
                    'p.mr_order_entry_order_id',
                    'p.clr_id',
                    DB::raw('SUM(p.po_qty) as clr_qty'),
                    DB::raw("GROUP_CONCAT(DISTINCT p.po_no) as po_no"),
                    DB::raw('MAX(p.po_ex_fty) as delivery_date')
                )
                ->whereIn('p.mr_order_entry_order_id', $ordIds)
                ->groupBy('p.mr_order_entry_order_id', 'p.clr_id')
                ->get()
                ->groupBy('mr_order_entry_order_id');

            $piKeyBy = collect($piInfo)->pluck('pi_no', 'pi_id');
            // dd($piKeyBy);
            $poColorData = [];
            // dd($getPO);
            foreach ($getOrder as $key => $ord) {
                $po = $getPO[$ord->order_id] ?? [];
                foreach ($po as $item) {
                    $pi = $orderKeyList[$ord->order_id]->pi_id ?? null;
                    $poColorData[] = [
                        'order_code' => $ord->order_code,
                        'order_id' => $ord->order_id,
                        'order_qty' => $ord->order_qty,
                        'po_no' => $item->po_no ?? '',
                        'clr_id' => $item->clr_id?? '',
                        'delivery_date' => $item->delivery_date ?? null,
                        'qty' => $item->clr_qty ?? $item->qty,
                        'clr_name' => isset($item->clr_id) && $item->clr_id != ''?($getColor[$item->clr_id]->clr_name ?? null):null,
                        'consumption' => $orderKeyList[$ord->order_id]->consumption ?? 0,
                        'addt_clr_name' => isset($item->clr_id) && $item->clr_id != ''?($getColor[$item->clr_id]->clr_addt_name ?? null):null,
                        'po_id' => $pi != null ? $piKeyBy[$pi] : null,
                    ];
                }
            }
            // dd($poColorData);
            // Retrieve order IDs and related data
            $getOrdIds = $rolls->pluck('order_id')->unique();
            $getArticle = article_by_id();

            // Map rolls with additional data
            $poColorDataKey = collect($poColorData)->groupBy('order_id', true)->map(function ($q) {
                $p = (object)[];
                $p->total = $q->sum('qty');
                $p->order_qty = $q->first()['order_qty'];
                $p->color = $q->groupBy('clr_name', true)->map(function ($c) {
                    return $c->sum('qty');
                })->all();
                return $p;
            })->all();
            // dd($poColorDataKey, $getOrder);
            $rolls = $rolls->map(function ($roll) use ($getOrder, $getArticle, $b_id, $poColorDataKey, $gate_info) {

                $roll->sup_id = $gate_info[$roll->gate_in_id] ? $gate_info[$roll->gate_in_id]['sup_id'] : null;
                $roll->b_id = $b_id;
                $roll->challan_no = $gate_info[$roll->gate_in_id] ? $gate_info[$roll->gate_in_id]['challan_no'] : null;;
                $roll->art_name = $getArticle[$roll->art_id]->art_name ?? '';
                $roll->art_name_filter = $getArticle[$roll->art_id]->art_name ?? '(Blank)';
                if (isset($getOrder[$roll->order_id])) {
                    $roll->stl_id = $getOrder[$roll->order_id]->stl_id ?? null;
                    $roll->stl_no = $getOrder[$roll->order_id]->stl_no ?? null;
                    $roll->order_no = $getOrder[$roll->order_id]->order_code ?? null;
                    $roll->order_filter = $getOrder[$roll->order_id]->order_code ?? '(Blank)';
                } else {
                    $roll->stl_id = '';
                    $roll->stl_no = '';
                    $roll->order_no = '';
                    $roll->order_filter = '(Blank)';
                }
                $roll->head_cut_status = $roll->head_cut_status == 1?'Yes':'No';
                $roll->color_filter = $roll->aw_clr_name ?? '(Blank)';
                $roll->act_width_filter = $roll->act_width ?? '(Blank)';
                $roll->inv_width_filter = $roll->inv_width ?? '(Blank)';
                $roll->cutable_width_filter = $roll->cutable_width ?? '(Blank)';

                $order = $poColorDataKey[$roll->order_id] ?? '';

                $roll->clr_code = $roll->aw_clr_name;
                $roll->garment_qty = $order->order_qty ?? 0;
                $roll->clr_qty = $roll->garment_qty;
                $roll->clr_id = $roll->aw_clr_id;
                if ($order != '' && isset($order->color[$roll->aw_clr_name])) {
                    // $po = $order->color[$roll->aw_clr_name]??'';
                    $roll->clr_qty = $order->color[$roll->aw_clr_name] ?? $roll->garment_qty;
                }

                $roll->checked = false;
                return $roll;
            });

            // dd(collect($rolls)->groupBy('aw_clr_id'));
            $rollSummary = collect($rolls)->groupBy('aw_clr_id')->map(function ($q, $clr_id) {
                $p = (object)[];
                $p->clr_id = $clr_id;
                $p->clr_name = collect($q)->first()->color_name;
                $p->clr_qty = collect($q)->first()->garment_qty;
                $p->clr_code = collect($q)->first()->aw_clr_name . (collect($q)->first()->aw_clr_addt_name ? ' (' . collect($q)->first()->aw_clr_addt_name . ')' : '');
                $p->total_yds = number_format($q->sum('inv_yds'), 2, '.', '') ?? 0;
                $p->total_roll = $q->count() ?? 0;
                $p->roll_ids = $q->pluck('fab_id')->all();
                $p->wash_challan_status = $q->whereNotNull('wash_challan_id')->count() > 0 ? 1 : 2;
                return $p;
            })->values();

            $result['roll_summary'] = $rollSummary;
            $result['colorData'] = collect($poColorData)->keyBy('clr_name')->values()->toArray();
            // $result['orderData'] = collect($orderInfo)->keyBy('order_id')->values()->toArray();
            $result['orderList'] = collect($rolls)->pluck('order_filter')->unique()->values()->toArray();
            $result['colorList'] = collect($rolls)->pluck('color_filter')->unique()->values()->toArray();
            $result['actWidthList'] = collect($rolls)->pluck('act_width_filter')->unique()->values()->toArray();
            $result['invWidthList'] = collect($rolls)->pluck('inv_width_filter')->unique()->values()->toArray();
            $result['cutableWidthList'] = collect($rolls)->pluck('cutable_width_filter')->unique()->values()->toArray();
            $result['rollList'] = collect($rolls)->pluck('roll_no')->unique()->values()->toArray();
            $result['supRollList'] = collect($rolls)->pluck('sup_roll_no')->unique()->values()->toArray();
            $result['headCutStatusList'] = collect($rolls)->pluck('head_cut_status')->unique()->values()->toArray();
            $result['rolls'] = $rolls;

            $data['type'] = 'success';
            $data['values'] = $result;
            // dd($poColorData);
            $data['po_color_allocation'] = collect($poColorData)->groupBy('clr_name', true)->map(function ($q) {
                $p = (object)[];
                $addtClr = $q->first()['addt_clr_name'] != null ? ' (' . $q->first()['addt_clr_name'] . ')' : null;
                $p->qty = $q->sum('qty') ?? 0;
                $p->clr_name = $q->first()['clr_name'] . $addtClr;
                $p->order_code = implode(', ', $q->pluck('order_code')->unique()->toArray());
                $p->order_qty = $q->first()['order_qty'];
                $p->consumption = $q->first()['consumption'];
                $p->po_id = implode($q->pluck('po_id')->unique()->toArray());
                return $p;
            })->all();
            $data['pi_info'] = $piInfo;

            $warehouseNBin = Cache::rememberForever('warehouseNBin',  function () {
                return DB::table("mbm_store_inventory.st_warehouse as w")
                    ->select("w.unit_id", "w.name as warehouse_name", "w.id as warehouse_id", "b.name as bin_name", "b.id as bin_id")
                    ->leftJoin("mbm_store_inventory.st_bin as b", "b.warehouse_id", "w.id")
                    ->get();
            });
            $warehouseNBin = $warehouseNBin->whereIn("unit_id", auth()->user()->unit_permissions());

            $warehouses = [];

            collect($warehouseNBin)->map(function ($item) use (&$warehouses) {
                $warehouses[$item->warehouse_id] = [
                    'label' => $item->warehouse_name,
                    'value' => $item->warehouse_id
                ];
                return $item;
            });
            
            $bins = [];
            $warehouseNBin->map(function ($item) use (&$bins) {
                if (!is_null($item->bin_id)) {
                    if (!isset($bins[$item->warehouse_id])) {
                        $bins[$item->warehouse_id] = [];
                    }
                    $bins[$item->warehouse_id][] = [
                        'label' => $item->bin_name,
                        'value' => $item->bin_id
                    ];

                    return $item;
                }
                
            });

            $warehouses = collect($warehouses)->values()->toArray();

            $data['warehouse_n_bins'] = [
                'warehouses' => $warehouses,
                'bins' => $bins,
            ];
            
            return response()->json($data, 200);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function rollOld(Request $request)
    {
        $unit_id = $request->unit_id;
        $challans = $request->challans;

        $data = [];
        $result = [];
        $data['type'] = 'error';
        try {
            $challanList = collect($challans)->map(function ($value) {
                $challan = (array)json_decode($value);
                return [
                    'challan_no' => $challan['challan_no'],
                    'direct_status' => $challan['direct_status'],
                    'mr_supplier_id' => $challan['mr_supplier_id'],
                    'b_id' => $challan['b_id'],
                    'shrinkage_sheet' => $challan['shrinkage_sheet'],
                    'import_master_id' => $challan['import_master_id'],
                    'gi_id' => explode(',', $challan['gi_id']),
                ];
            })->all();
            $gate_info = [];
            foreach ($challanList as $key => $challan) {
                foreach ($challan['gi_id'] as $key => $value) {
                    $gate_info[$value] = [
                        'sup_id' => $challan['mr_supplier_id'],
                        'challan_no' => $challan['challan_no']
                    ];
                }
            }

            $buyers = collect($challanList)->pluck('b_id')->unique();
            if (count($buyers) > 1) {
                $data['message'] = 'There is multiple buyer exists';
                return $data;
            }
            $b_id = $buyers->first();
            $shrinkage_sheet = collect($challanList)->pluck('shrinkage_sheet')->first();

            // Separate direct and consignment gate-ins
            $giInIds = collect($challanList)->pluck('gi_id')->flatten()->unique()->all();
            $dirGateIn = collect($challanList)->where('direct_status', 1)->pluck('gi_id')->flatten()->unique()->all();
            // $consignmentGateIn = collect($challanList)->where('direct_status', 0)->pluck('gi_id')->flatten()->unique()->all();
            $importMasterIds = collect($challanList)->where('direct_status', 0)->pluck('import_master_id')->unique()->all();

            $orderInfo = [];
            if (!empty($dirGateIn)) {
                $dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                    ->leftJoin('cm_pi_details as cpd', 'dgic.pi_id', 'cpd.pi_id')
                    ->whereIn('dgic.gate_in_id', $dirGateIn)
                    ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty', 'cpd.clr_id', 'cpd.consumption', 'cpd.mr_cat_item_id as item_id', 'cpd.pi_id')
                    ->groupBy('cpd.id')
                    ->get()
                    ->toArray();
                $orderInfo = array_merge($orderInfo, $dirGateInOrderInfo);
            }

            // Fetch order information for consignment gate-ins
            if (!empty($importMasterIds)) {
                $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                    ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                    ->whereIn('ic.import_id', $importMasterIds)
                    ->select('pi.cm_pi_details_id', 'pi.order_id', 'pi.garment_qty as qty', 'pi.clr_id', 'pi.consumption', 'pi.mr_cat_item_id as item_id', 'pi.cm_pi_master_id as pi_id')
                    ->groupBy('pi.cm_pi_details_id')
                    ->get()
                    ->toArray();
                $orderInfo = array_merge($orderInfo, $consignmentOrderInfo);
            }

            // Extract order IDs
            $ordIds = collect($orderInfo)->pluck('order_id')->values();
            // get ref
            $orderRef = DB::table('mr_order_ref_liability')
                ->select('order_id', 'qty', 'meta_data')
                ->whereIn('master_order_id', $ordIds)
                ->where('qty', '<', 0)
                ->get();
            $orderRefWiseQty = collect($orderRef)->groupBy('order_id', true)->map(function ($q, $oid) {
                return $q->sum('qty') ?? 0;
            });
            // dd($orderRefWiseQty);
            $orderKeyList = collect($orderInfo)->keyBy('order_id', true);
            $refOrd = [];
            foreach ($orderRef as $key => $refOrder) {
                $metaData = (array)json_decode($refOrder->meta_data);
                $getOrd = $orderKeyList[$refOrder->order_id] ?? '';

                foreach ($metaData as &$item) {
                    $item->cm_pi_details_id = $getOrd->cm_pi_details_id ?? '';
                    $item->consumption = $getOrd->consumption ?? 0;
                    $item->item_id = $getOrd->item_id ?? 0;
                }
                $refOrd = array_merge($refOrd, $metaData);
            }
            if (count($refOrd) > 0) {
                $orderInfo = array_merge($orderInfo, $refOrd);
                $ordIds = collect($orderInfo)->pluck('order_id')->values();
                $orderKeyList = collect($orderInfo)->keyBy('order_id', true);
            }
            $getColor = material_color_by_id();
            $piIds = collect($orderInfo)->pluck('pi_id')->unique()->values();
            $pi = DB::table('cm_pi_master as p')
                ->select(
                    'p.id as pi_id',
                    'p.pi_no',
                    'pd.order_id',
                    // 'pd.consumption',
                    'pd.mr_cat_item_id as item_id',
                    DB::raw('COALESCE(psd.clr_id, pd.clr_id) as clr_id'),
                    DB::raw('COALESCE(psd.garment_qty, pd.garments_qty) as garments_qty'),
                    DB::raw('COALESCE(psd.pi_unit_consumption, pd.consumption) as consumption'),
                    DB::raw('COALESCE(psd.pi_qty, pd.pi_qty) as pi_qty'),
                    DB::raw("CONCAT(p.id, '-', pd.order_id, '-', pd.mr_cat_item_id, '-', COALESCE(psd.clr_id, pd.clr_id)) as pi_key")
                )
                ->leftJoin('cm_pi_details as pd', 'p.id', '=', 'pd.pi_id')
                ->leftJoin('cm_pi_size_details as psd', 'pd.id', '=', 'psd.cm_pi_details_id')
                ->whereIn('p.id', $piIds)
                ->whereIn('pd.order_id', $ordIds)
                ->get();

            // Retrieve orders
            $getOrder = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_delivery_date as delivery_date', 'o.order_qty')
                ->get()
                ->keyBy('order_id');

            $piInfo = collect($pi)->map(function ($q) use ($getColor, $getOrder) {
                $q->order_no = $getOrder[$q->order_id]->order_code ?? null;
                $q->delivery_date = $getOrder[$q->order_id]->delivery_date ?? null;
                $q->stl_no = $getOrder[$q->order_id]->stl_no ?? null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name ?? null;
                $q->addt_clr_name = $getColor[$q->clr_id]->clr_addt_name ?? null;
                return $q;
            });

            $getPO = DB::table('mr_purchase_order as p')
                ->select(
                    'p.mr_order_entry_order_id',
                    'p.clr_id',
                    DB::raw('SUM(p.po_qty) as clr_qty'),
                    DB::raw("GROUP_CONCAT(DISTINCT p.po_no) as po_no"),
                    DB::raw('MAX(p.po_ex_fty) as delivery_date')
                )
                ->whereIn('p.mr_order_entry_order_id', $ordIds)
                ->groupBy('p.mr_order_entry_order_id', 'p.clr_id')
                ->get()
                ->groupBy('mr_order_entry_order_id');

            $piKeyBy = collect($piInfo)->pluck('pi_no', 'pi_id');
            // dd($piKeyBy);
            $poColorData = [];
            $orderGroupList = collect($orderKeyList)->groupBy('order_id', true);
            // dd($getPO, $orderGroupList, $orderInfo, $getOrder);
            foreach ($getOrder as $key => $ord) {
                $po = $getPO[$ord->order_id] ?? '';
                if ($po == '') {
                    $po = $orderGroupList[$ord->order_id] ?? [];
                }

                foreach ($po as $item) {
                    $pi = $orderKeyList[$ord->order_id]->pi_id ?? null;
                    $poColorData[] = [
                        'order_code' => $ord->order_code,
                        'order_id' => $ord->order_id,
                        'order_qty' => $ord->order_qty,
                        'po_no' => $item->po_no ?? '',
                        'clr_id' => $item->clr_id?? '',
                        'delivery_date' => $item->delivery_date ?? null,
                        'qty' => $item->clr_qty ?? $item->qty,
                        'consumption' => $orderKeyList[$ord->order_id]->consumption ?? 0,
                        'clr_name' => isset($item->clr_id) && $item->clr_id != ''?($getColor[$item->clr_id]->clr_name ?? null):null,
                        'addt_clr_name' => isset($item->clr_id) && $item->clr_id != ''?($getColor[$item->clr_id]->clr_addt_name ?? null):null,
                        'po_id' => $pi != null ? $piKeyBy[$pi] : null,
                    ];
                }
            }

            // Remove trailing commas from $giInIds and retrieve rolls

            $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as fcr')
                ->select(
                    'fcr.id as fab_id',
                    'fcr.unit_id',
                    'fcr.gi_id as gate_in_id',
                    'fcr.gi_details_id',
                    'fcr.inspection_result_id as inspection_id',
                    'fcr.sup_roll_no',
                    'fcr.roll_no',
                    'fcr.remarks',
                    'fcr.aw_clr_id',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_addt_name',
                    'fcr.inv_yds',
                    'fcr.inv_width',
                    'fcr.cutable_width',
                    'fcr.act_width',
                    'fcr.stl_id',
                    'fcr.order_id',
                    'fcr.po_id',
                    'fcr.art_id',
                    'fcr.lot_no',
                    'fcr.group_name',
                    DB::raw("CONCAT(aw_clr_name, '-', IFNULL (aw_clr_addt_name, '')) as color_name"),
                    'fcr.wash_challan_id',
                    'fcr.is_headcut as head_cut_status',
                )
                ->whereIn('fcr.gi_id', $giInIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE])
                ->groupBy('fcr.roll_no')
                ->orderBy('fcr.roll_no', 'ASC')
                ->get();

            // Retrieve order IDs and related data
            $getOrdIds = $rolls->pluck('order_id')->unique();
            $getArticle = article_by_id();
            // dd($poColorData);
            // Map rolls with additional data
            $poColorDataKey = collect($poColorData)->groupBy('order_id', true)->map(function ($q) {
                $p = (object)[];
                $p->total = $q->sum('qty');
                $p->order_qty = $q->first()['order_qty'];
                $p->color = $q->groupBy('clr_name', true)->map(function ($c) {
                    return $c->sum('qty');
                })->all();
                return $p;
            })->all();
            // dd($rolls);
            $rolls = $rolls->map(function ($roll) use ($getOrder, $getArticle, $b_id, $poColorDataKey, $gate_info) {

                $roll->sup_id = $gate_info[$roll->gate_in_id] ? $gate_info[$roll->gate_in_id]['sup_id'] : null;
                $roll->b_id = $b_id;
                $roll->challan_no = $gate_info[$roll->gate_in_id] ? $gate_info[$roll->gate_in_id]['challan_no'] : null;;
                $roll->art_name = $getArticle[$roll->art_id]->art_name ?? '';
                $roll->art_name_filter = $getArticle[$roll->art_id]->art_name ?? '(Blank)';
                if (isset($getOrder[$roll->order_id])) {
                    $roll->stl_id = $getOrder[$roll->order_id]->stl_id ?? null;
                    $roll->stl_no = $getOrder[$roll->order_id]->stl_no ?? null;
                    $roll->order_no = $getOrder[$roll->order_id]->order_code ?? null;
                    $roll->order_filter = $getOrder[$roll->order_id]->order_code ?? '(Blank)';
                } else {
                    $roll->stl_id = '';
                    $roll->stl_no = '';
                    $roll->order_no = '';
                    $roll->order_filter = '(Blank)';
                }
                $roll->head_cut_status = $roll->head_cut_status == 1?'Yes':'No';
                $roll->color_filter = $roll->aw_clr_name ?? '(Blank)';
                $roll->act_width_filter = $roll->act_width ?? '(Blank)';
                $roll->inv_width_filter = $roll->inv_width ?? '(Blank)';
                $roll->cutable_width_filter = $roll->cutable_width ?? '(Blank)';

                $order = $poColorDataKey[$roll->order_id] ?? '';

                $roll->clr_code = $roll->aw_clr_name;
                $roll->garment_qty = $order->order_qty ?? 0;
                $roll->clr_qty = $roll->garment_qty;
                $roll->clr_id = $roll->aw_clr_id;
                if ($order != '' && isset($order->color[$roll->aw_clr_name])) {
                    // $po = $order->color[$roll->aw_clr_name]??'';
                    $roll->clr_qty = $order->color[$roll->aw_clr_name] ?? $roll->garment_qty;
                }

                $roll->checked = false;
                return $roll;
            });

            // dd(collect($rolls)->groupBy('aw_clr_id'));
            $rollSummary = collect($rolls)->groupBy('aw_clr_id')->map(function ($q, $clr_id) {
                $p = (object)[];
                $p->clr_id = $clr_id;
                $p->clr_name = collect($q)->first()->color_name;
                $p->clr_qty = collect($q)->first()->garment_qty;
                $p->clr_code = collect($q)->first()->aw_clr_name . (collect($q)->first()->aw_clr_addt_name ? ' (' . collect($q)->first()->aw_clr_addt_name . ')' : '');
                $p->total_yds = number_format($q->sum('inv_yds'), 2, '.', '') ?? 0;
                $p->total_roll = $q->count() ?? 0;
                $p->roll_ids = $q->pluck('fab_id')->all();
                $p->wash_challan_status = $q->whereNotNull('wash_challan_id')->count() > 0 ? 1 : 2;
                return $p;
            })->values();

            $result['roll_summary'] = $rollSummary;
            $result['colorData'] = collect($poColorData)->keyBy('clr_name')->values()->toArray();
            // $result['orderData'] = collect($orderInfo)->keyBy('order_id')->values()->toArray();
            $result['orderList'] = collect($rolls)->pluck('order_filter')->unique()->values()->toArray();
            $result['colorList'] = collect($rolls)->pluck('color_filter')->unique()->values()->toArray();
            $result['actWidthList'] = collect($rolls)->pluck('act_width_filter')->unique()->values()->toArray();
            $result['invWidthList'] = collect($rolls)->pluck('inv_width_filter')->unique()->values()->toArray();
            $result['cutableWidthList'] = collect($rolls)->pluck('cutable_width_filter')->unique()->values()->toArray();
            $result['rollList'] = collect($rolls)->pluck('roll_no')->unique()->values()->toArray();
            $result['supRollList'] = collect($rolls)->pluck('sup_roll_no')->unique()->values()->toArray();
            $result['headCutStatusList'] = collect($rolls)->pluck('head_cut_status')->unique()->values()->toArray();
            $result['rolls'] = $rolls;

            $data['type'] = 'success';
            $data['values'] = $result;

            $data['po_color_allocation'] = collect($poColorData)->groupBy('clr_name', true)->map(function ($q) {
                $p = (object)[];
                $addtClr = $q->first()['addt_clr_name'] != null ? ' (' . $q->first()['addt_clr_name'] . ')' : null;
                $p->qty = $q->sum('qty') ?? 0;
                $p->clr_name = $q->first()['clr_name'] . $addtClr;
                $p->order_code = implode(', ', $q->pluck('order_code')->unique()->toArray());
                $p->order_qty = $q->first()['order_qty'];
                $p->consumption = $q->first()['consumption'];
                $p->po_id = implode($q->pluck('po_id')->unique()->toArray());
                return $p;
            })->all();
            $data['pi_info'] = $piInfo;

            $warehouseNBin = Cache::rememberForever('warehouseNBin',  function () {
                return DB::table("mbm_store_inventory.st_warehouse as w")
                    ->select("w.unit_id", "w.name as warehouse_name", "w.id as warehouse_id", "b.name as bin_name", "b.id as bin_id")
                    ->leftJoin("mbm_store_inventory.st_bin as b", "b.warehouse_id", "w.id")
                    ->get();
            });
            $warehouseNBin = $warehouseNBin->whereIn("unit_id", auth()->user()->unit_permissions());

            $warehouses = [];

            collect($warehouseNBin)->map(function ($item) use (&$warehouses) {
                $warehouses[$item->warehouse_id] = [
                    'label' => $item->warehouse_name,
                    'value' => $item->warehouse_id
                ];
                return $item;
            });
            
            $bins = [];
            $warehouseNBin->map(function ($item) use (&$bins) {
                if (!is_null($item->bin_id)) {
                    if (!isset($bins[$item->warehouse_id])) {
                        $bins[$item->warehouse_id] = [];
                    }
                    $bins[$item->warehouse_id][] = [
                        'label' => $item->bin_name,
                        'value' => $item->bin_id
                    ];

                    return $item;
                }
                
            });

            $warehouses = collect($warehouses)->values()->toArray();

            $data['warehouse_n_bins'] = [
                'warehouses' => $warehouses,
                'bins' => $bins,
            ];
            
            return response()->json($data, 200);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }
    }

    public function rollFilter(Request $request)
    {
        $data['type'] = 'error';
        try {
            // dd($request->all());
            $filter = $request->search;
            $selectedRolls = $request->selected_rolls;

            $flag = 0;
            $rolls = collect($request->rolls);

            if (isset($filter['colors']) && $filter['colors'] != null && count($filter['colors']) > 0) {
                $rolls = collect($rolls)->whereIn('color_filter', $filter['colors']);
            }

            $result['roll_summary'] = collect($rolls)->groupBy('aw_clr_id')->map(function ($q) {
                $p = (object)[];
                $p->clr_name = collect($q)->first()['color_name'];
                $p->clr_qty = collect($q)->first()['garment_qty'];
                $p->clr_code = collect($q)->first()['clr_code'];
                $p->total_yds = $q->sum('inv_yds') ?? 0;
                $p->total_roll = $q->count() ?? 0;
                return $p;
            })->values();

            if (isset($filter['rolls']) && $filter['rolls'] != null && count($filter['rolls']) > 0) {
                $rolls = collect($rolls)->whereIn('roll_no', $filter['rolls']);
                $flag = 1;
            }
            if (isset($filter['sup_rolls']) && $filter['sup_rolls'] != null && count($filter['sup_rolls']) > 0) {
                $rolls = collect($rolls)->whereIn('sup_roll_no', $filter['sup_rolls']);
                $flag = 1;
            }
            if (isset($filter['act_widths']) && $filter['act_widths'] != null && count($filter['act_widths']) > 0) {
                $rolls = collect($rolls)->whereIn('act_width_filter', $filter['act_widths']);
                $flag = 1;
            }
            if (isset($filter['inv_widths']) && $filter['inv_widths'] != null && count($filter['inv_widths']) > 0) {
                $rolls = collect($rolls)->whereIn('inv_width_filter', $filter['inv_widths']);
                $flag = 1;
            }
            if (isset($filter['cutable_widths']) && $filter['cutable_widths'] != null && count($filter['cutable_widths']) > 0) {
                $rolls = collect($rolls)->whereIn('cutable_width_filter', $filter['cutable_widths']);
                $flag = 1;
            }
            if (isset($filter['head_cut_status']) && $filter['head_cut_status'] != null && count($filter['head_cut_status']) > 0) {
                $rolls = collect($rolls)->whereIn('head_cut_status', $filter['head_cut_status']);
                $flag = 1;
            }

            $rolls = collect($rolls)->map(function ($q) use ($selectedRolls) {
                if (in_array($q['roll_no'], $selectedRolls)) {
                    $q['checked'] = true;
                } else {
                    $q['checked'] = false;
                }
                return $q;
            });

            $result['rolls'] = $rolls->values()->all();
            $result['colorList'] = collect($result['rolls'])->pluck('color_filter')->unique()->values()->toArray();
            $result['actWidthList'] = collect($result['rolls'])->pluck('act_width_filter')->unique()->values()->toArray();
            $result['invWidthList'] = collect($result['rolls'])->pluck('inv_width_filter')->unique()->values()->toArray();
            $result['cutableWidthList'] = collect($result['rolls'])->pluck('cutable_width_filter')->unique()->values()->toArray();
            $result['rollList'] = collect($result['rolls'])->pluck('roll_no')->unique()->values()->toArray();
            $result['supRollList'] = collect($result['rolls'])->pluck('sup_roll_no')->unique()->values()->toArray();
            $result['headCutStatusList'] = collect($result['rolls'])->pluck('head_cut_status')->unique()->values()->toArray();

            $data['type'] = 'success';
            $data['values'] = $result;
            return response()->json($data, 200);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response()->json($data, 400);
        }
    }
    public function update(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        $input = $request->fields;
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids);
            $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();
            if (count($getRolls) == 0) {
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }

            $getInv = DB::table('mbm_store_inventory.st_inventory')
                ->whereIn('roll', $getRolls)
                ->pluck('roll')
                ->toArray();
            if(count($getInv) > 0) {
                $data['message'] = 'These selected rolls already passed QC Check: ' . implode(', ', $getInv);
                return response()->json($data);
            }

            $getFab = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->whereIn('roll_no', $getRolls)
                ->where('unit_id', $input['unit_id'])
                ->pluck('id', 'roll_no');
            // dd($getInv, $getFab);
            $updateFab = [];
            $getColor = material_color_by_id();
            $clr = $getColor[$input['clr_id']] ?? '';

            /*if ($clr == '') {
                $data['message'] = 'Selected color not found!, please contract with IT/Data entry';
                return response()->json($data);
            }*/
            /*if ($input['clr_id'] != null && $input['clr_id'] != '') {
                foreach ($requestRolls as $key => $roll) {
                    $p = [];
                    $p['aw_clr_id'] = $input['clr_id'];
                    $p['aw_clr_name'] = $clr->clr_name;
                    $p['aw_clr_addt_name'] = $clr->clr_addt_name ?? null;
                    $p['bin_id'] = $request->fields['bin_id'];
                    $p['checked'] = true;
                    $p['checked_by'] = auth()->user()->id;
                    $p['checked_at'] = Carbon::now();
                    $fabId = $getFab[$roll['roll_no']] ?? '';
                    // update/create fabric
                    if ($fabId != '') {
                        $updateFab[] = [
                            'data' => $p,
                            'keyval' => $fabId,
                        ];
                    }
                }
            }*/
            foreach ($requestRolls as $key => $roll) {
                $p = [];
                if ($input['clr_id'] != null && $input['clr_id'] != '') {
                    $p['aw_clr_id'] = $input['clr_id'];
                    $p['aw_clr_name'] = $clr->clr_name;
                    $p['aw_clr_addt_name'] = $clr->clr_addt_name ?? null;
                }
                if ($input['bin_id'] != null && $input['bin_id'] != '') {
                    $p['bin_id'] = $request->fields['bin_id'];
                }
                $p['is_headcut'] = true;
                $p['headcut_date'] = Carbon::now();
                $p['checked'] = true;
                $p['checked_by'] = auth()->user()->id;
                $p['checked_at'] = Carbon::now();
                $fabId = $getFab[$roll['roll_no']] ?? '';
                // update/create fabric
                if ($fabId != '') {
                    $updateFab[] = [
                        'data' => $p,
                        'keyval' => $fabId,
                    ];
                }
            }

            // dd($updateFab);
            
            // INITIAL ROLL INFOS
            $initialRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('roll_no', $getRolls)->get()->keyBy('roll_no');

            // update inspection fabric
            $chunkedFab = array_chunk($updateFab, 50);
            foreach ($chunkedFab as $key => $update) {
                if (count($update) > 0) {
                    (new QueryExtra)
                        ->table('mbm_store_inventory.fabric_color_rolls')
                        ->whereKey('id')
                        ->bulkup($update);
                }
            }

            // MUTATE ROLL INFOS
            $mutateRollInfos = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn('roll_no', $getRolls)->get()->keyBy('roll_no');

            // LOG STOCK CHANGE
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutateRollInfos, $initialRollInfos, 'roll_no', ['description' => 'Change color by Wash Color Assign/Head Cut operation']);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully updated!';
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
}
