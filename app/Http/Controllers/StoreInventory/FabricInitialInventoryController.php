<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\HeadCut;
use App\Exports\StoreInventory\HeadCutGateInWise;
use App\Exports\StoreInventory\HeadCutGateInWiseMBMFormat;
use App\Exports\StoreInventory\InitialInventoryExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Http\Resources\StoreInventory\InitialInventoryDataTableCollection;
use App\Models\Commercial\CmPiMaster;
use App\Models\Commercial\ImportCfCharge;
use App\Models\Merch\CmPiDetail;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\ExchangeRate;
use App\Models\StoreInventory\AccessoriesInspectionSummary;
use App\Models\StoreInventory\FabricColor;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\GateIn;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\GateInGrn;
use App\Models\StoreInventory\InspectionFabric;
use App\Models\StoreInventory\InspectionFabricDraft;
use App\Models\StoreInventory\InspectionMaster;
use App\Models\StoreInventory\InspectionMasterDraft;
use App\Models\StoreInventory\InspectionResult;
use App\Models\StoreInventory\Setup\Warehouse;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\StStocks;
use App\Packages\Pagination\Paginator;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\Common\CommonService;
use App\Services\Finance\FinanceService;
use App\Services\StoreInventory\HeadCut as HeadcutService;
use App\Services\StoreInventory\RollReceiveService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Rap2hpoutre\FastExcel\FastExcel;

use function GuzzleHttp\Promise\all;

class FabricInitialInventoryController extends Controller
{
    protected $commService;
    protected $financeService;

    public function __construct(CommonService $commService, FinanceService $financeService)
    {
        $this->commService = $commService;
        $this->financeService = $financeService;
    }

    public function index()
    {
        return view('store_inventory/fabric_initial_inventory');
    }
    public function fabAttributes()
    {
        $result['type'] = 'error';
        try {
            $data['supplier'] = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');
            $data['uom'] = collect(uom_by_id())->pluck('measurement_short_name', 'id');

            $data['packing_draft_status'] = auth()->user()->can('Packing Draft');
            $data["units"] = collect(unit_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
            $data["warehouse"] = collect(warehouse_by_id())->groupBy('unit_id');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    // public function setWarehosueToGateIn1(GateIn $gateIn, Request $request) 
    // {
    //     try {
    //         if (empty($request->warehouse_id)) {
    //             throw new UserDisplayableException("Warehouse required!");
    //         }

    //         if (!is_null($gateIn->import_master_id)) { // commercial
    //             $gateIn->warehouse_id = $request->warehouse_id;

    //             $gateIn->save();

    //             DB::table("mbm_store_inventory.fabric_color_rolls as f")->where("f.gi_id", $gateIn->id)->update(['warehouse_id' => $request->warehouse_id]);

    //             return response()->json(['status' => 'success', 'message' => "Warehouse setting successful!"]);
    //         } else { // local
    //             if ($gateIn->packing_status != 2) { // not saved
    //                 $gateIn->warehouse_id = $request->warehouse_id;

    //                 $gateIn->save();

    //                 DB::table("mbm_store_inventory.fabric_color_rolls as f")->where("f.gi_id", $gateIn->id)->update(['warehouse_id' => $request->warehouse_id]);

    //                 return response()->json(['status' => 'success', 'message' => "Warehouse setting successful!"]);
    //             } else { // saved
    //                 if (is_null($gateIn->warehouse_id)) { // if warehouse null allow
    //                     $gateIn->warehouse_id = $request->warehouse_id;

    //                     $gateIn->save();

    //                     DB::table("mbm_store_inventory.fabric_color_rolls as f")->where("f.gi_id", $gateIn->id)->update(['warehouse_id' => $request->warehouse_id]);

    //                     return response()->json(['status' => 'success', 'message' => "Warehouse setting successful!"]);
    //                 } else {
    //                     throw new UserDisplayableException("The local challan has already been saved! Please draft them before setting warehouse.");
    //                 }
    //             }
    //         }
    //     } catch (Exception $exception) {
    //         return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
    //     }
    // }

    public function setWarehosueToGateIn(GateIn $gateIn, Request $request)
    {
        DB::beginTransaction();
        try {
            if (empty($request->warehouse_id)) {
                throw new UserDisplayableException("Warehouse required!");
            }

            $warehouseId = (int) $request->warehouse_id;

            $warehouse = Warehouse::find($warehouseId);

            if (!$warehouse) {
                throw new UserDisplayableException("Warehouse required!");
            }

            // 🔹 If local + not saved OR warehouse not set → allow
            // $this->applyWarehouse($gateIn, $warehouse);
            if (!in_array($warehouse->unit_id, auth()->user()->unit_permissions())) {
                throw new UserDisplayableException("Unit permission required!");
            }

            $gateIn->warehouse_id = $warehouse->id;
            $gateIn->save();

            DB::table("mbm_store_inventory.fabric_color_rolls")
                ->where("gi_id", $gateIn->id)
                ->where("unit_id", $warehouse->unit_id)
                ->where("warehouse_id", NULL)
                ->update(['warehouse_id' => $warehouse->id]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Warehouse setting successful!"
            ]);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage()
            ], 400);
        }
    }

    private function applyWarehouse(GateIn $gateIn, Warehouse $warehouse)
    {
        if (!in_array($warehouse->unit_id, auth()->user()->unit_permissions())) {
            throw new UserDisplayableException("Unit permission required!");
        }

        // dump($gateIn->warehouse_id);
        $gateIn->warehouse_id = $warehouse->id;
        $gateIn->save();
        // dump($gateIn->warehouse_id);

        // dd(DB::table("mbm_store_inventory.fabric_color_rolls")
        //     ->where("gi_id", $gateIn->id)
        //     ->where("unit_id", $warehouse->unit_id)
        //     ->where("warehouse_id", NULL)->get());

        DB::table("mbm_store_inventory.fabric_color_rolls")
            ->where("gi_id", $gateIn->id)
            ->where("unit_id", $warehouse->unit_id)
            ->where("warehouse_id", NULL)
            ->update(['warehouse_id' => $warehouse->id]);
    }

    function list(Request $request)
    {
        // dd($request->all());
        // DB::enableQueryLog();
        $query = DB::table('mbm_store_inventory.gate_in AS gi')
            ->select(
                DB::raw("CASE WHEN receiver_unit_id = 1 THEN 'MBM' WHEN receiver_unit_id = 2 THEN 'CEIL' WHEN receiver_unit_id = 3 THEN 'AQL' ELSE '-' END as unit"),
                DB::raw("CASE WHEN ref_gi_id IS NOT NULL THEN 'Transfered' ELSE '-' END as transfered"),
                'im.id',
                'gi.id as gate_in_id',
                'gi.mr_cat_id',
                'gi.gate_in_code',
                'gi.challan_no',
                'gi.pkg_uom_id',
                'gi.mr_supplier_id',
                'gi.inv_no',
                'gi.d_gate_in_master_id',
                'im.transp_doc_date',
                'gi.package',
                'im.fab_value',
                'im.transp_doc_no1',
                'im.btb_master_id',
                'gi.import_master_id',
                'gi.status as gate_in_status',
                'gi.grn_status',
                'gi.packing_status',
                'gi.bin_status',
                'gi.receive_date',
                'gi.color_source',
                'gi.id as gi_id',
                'gi.mr_buyer_b_id',
                'b.b_name',
                'b.b_shortname',
                'gi.receiver_unit_id',
                'gi.warehouse_id',
                'w.name as warehouse',
                // === NEW: Aggregated warehouse from rolls, fallback to gate_in warehouse ===
                DB::raw("
                    COALESCE(
                        (
                            SELECT GROUP_CONCAT(DISTINCT COALESCE(w2.name, 'Unknown') ORDER BY w2.name SEPARATOR ', ')
                            FROM mbm_store_inventory.fabric_color_rolls AS fcr
                            LEFT JOIN mbm_store_inventory.st_warehouse AS w2 ON w2.id = fcr.warehouse_id
                            WHERE fcr.gi_id = gi.id
                            AND fcr.warehouse_id IS NOT NULL
                            GROUP BY fcr.gi_id
                        ),
                        w.name
                    ) AS warehouse
                ")
            )
            ->leftJoin('mbmcomm.import_master AS im', 'im.id', 'gi.import_master_id')
            ->leftJoin('mr_buyer as b', 'gi.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mbm_store_inventory.st_warehouse as w', 'w.id', 'gi.warehouse_id')
            ->where('gi.status', '>', 0)
            ->where('gi.mr_cat_id', 1)
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('gi.gate_in_code', 'like', "%{$request->search}%")
                        ->orWhere('gi.challan_no', 'like', "%{$request->search}%")
                        ->orWhere('gi.inv_no', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                // dd($filter);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);
                        if (!empty($value)) {
                            switch ($name) {
                                case 'mr_supplier_id':
                                    $supplierList = collect(supplier_by_id())->pluck('sup_name', 'sup_id');
                                    $filteredSupplierIds = $supplierList->filter(function ($shortname) use ($value) {
                                        return stripos($shortname, $value) !== false;
                                    })->keys()->toArray();
                                    $q->whereIn('gi.mr_supplier_id', $filteredSupplierIds);
                                    break;
                                case 'package':
                                    $q->where('gi.package', '=', $value);
                                    break;
                                case 'inv_no':
                                    $q->where('gi.inv_no', 'like', "%$value%");
                                    break;
                                case 'unit':
                                    $q->where('gi.receiver_unit_id', 'like', "%$value%");
                                    break;
                                case 'packing_status':
                                    $q->where('gi.packing_status', $value);
                                    break;
                                case 'bin_status':
                                    $q->where('gi.bin_status', $value);
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->orderBy('gi.id', 'DESC');
        // dd(DB::getQueryLog());

        $gateInIds = $query->pluck('gate_in_id');

        $rollCounts = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->select('gi_id', DB::raw('COUNT(*) as roll_count'))
            ->whereIn('gi_id', $gateInIds->toArray())
            ->groupBy('gi_id')
            ->get()->keyBy('gi_id')->map(function ($count) {
                return collect($count)->toArray();
            })->toArray();

        $filename = 'Initial-Inventory-List.xlsx';
        $uom = collect(uom_by_id())->pluck('measurement_short_name', 'id');
        $supplier = collect(supplier_by_id())->where('status', 1)->pluck('sup_name', 'sup_id');

        if ($request->export == 'excel') {
            $exportedFilePath = (new FastExcel($query->get()))->export($filename, function ($row) use ($uom, $supplier, $received_by_gate_in_id) {
                return [
                    'Invoice No' => $row->inv_no,
                    'Gate In No' => $row->gate_in_code,
                    'Challan No' => $row->challan_no,
                    'PKG QTY' => $row->package,
                    'PKG UOM' => $uom[$row->pkg_uom_id] ?? "",
                    'Value' => $row->fab_value,
                    'BL No' => $row->transp_doc_no1,
                    'BL Date' => $row->transp_doc_date,
                    'Supplier' => $supplier[$row->mr_supplier_id] ?? "",
                    // 'Received Qty' => $received_by_gate_in_id[$row->gate_in_id] ?? "",
                ];
            });
            $explodedPath = explode('/', $exportedFilePath);
            $fileName = $explodedPath[count($explodedPath) - 1];

            return response()->json(['download' => config('app.url') . '/' . $fileName]);
        } elseif ($request->export == 'print') {
            $columns = json_decode(request()->get('columns'), true);
            foreach ($columns as $key => $column) {
                if (isset($column['key']) && $column['key'] == 'po_status') {
                    unset($columns[$key]);
                    break;
                }
            }
            $data = $query->get();
            $output = view('common.dataTablePrint', compact('data', 'columns', 'uom', 'supplier', 'received_by_gate_in_id'))->render();

            return response()->json(['html' => $output]);
        }

        $paginator = new Paginator();
        $data = $paginator->paginateWithCallback($request, $query, url()->current(), function ($items) use ($rollCounts) {
            return $items->map(function ($item) use ($rollCounts) {
                $item->roll_count = isset($rollCounts[$item->gate_in_id]) ? $rollCounts[$item->gate_in_id]['roll_count'] : 0;

                return $item;
            });
        });

        $data = $paginator->extract_paginated_response($data->toArray());

        return JsonResource::collection($data);
    }

    public function package_roll_list(int $id)
    {
        $rolls = DB::table('mbm_store_inventory.fabric_color_rolls as f')
            ->selectRaw("f.id, f.gi_id, f.fc_id, f.roll_no, f.sup_roll_no, f.cutable_width, f.inv_width, f.act_width, f.inv_yds, f.inv_mtr, f.lot_no, f.art_id, f.order_id, f.gi_order_id, f.gi_booking_id, f.source_point, f.shrinkage_group, f.shade, CASE WHEN f.roll_type = 1 THEN 'Regular' WHEN f.roll_type = 2 THEN 'Claimed' WHEN f.roll_type = 3 THEN 'Replace' WHEN f.roll_type = 4 THEN 'Delete' END as roll_type_name, CASE WHEN roll_type = 1 THEN 'badge-success' WHEN roll_type = 2 THEN 'badge border border-danger text-danger' WHEN roll_type = 3 THEN 'badge-info' WHEN f.roll_type = 4 THEN 'badge-danger' END as roll_type_badge_color, f.roll_type, f.bin_id, b.name as bin_name, f.warehouse_id, w.name as warehouse_name")
            ->leftJoin("mbm_store_inventory.st_bin as b", "b.id", "f.bin_id")
            ->leftJoin("mbm_store_inventory.st_warehouse as w", "w.id", "f.warehouse_id")
            ->where('f.gi_id', $id)
            ->whereIn('f.unit_id', auth()->user()->unit_permissions())
            // ->whereIn('roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE])
            ->orderBy('f.roll_type', 'asc')
            ->orderBy('f.id', 'asc')
            ->get()->groupBy('fc_id');

        $colors = collect(DB::table('mbm_store_inventory.fabric_colors')
            ->selectRaw("id,pm_clr_id as clr_id,pm_clr_name as clr_name,pm_clr_addt_name as clr_addt_name,
        CONCAT_WS(' | ',pm_clr_name,pm_clr_addt_name) as clr_combine_name,art_id,null as width,total_roll,order_color, dispo_no")
            // ->whereIn('gi_id', $id)
            ->whereIn('id', array_keys(collect($rolls)->all()))
            ->orderBy('id', 'asc')
            ->get())->map(function ($q) use ($rolls) {
            $firstRoll = collect($rolls->first()->first());
            // dd($firstRoll);
            $q->bin_id = $firstRoll['bin_id'];
            $q->bin_name = $firstRoll['bin_name'];
            $q->warehouse_id = $firstRoll['warehouse_id'];
            $q->warehouse_name = $firstRoll['warehouse_name'];
            $q->rolls = isset($rolls[$q->id]) ?  collect($rolls[$q->id])->values()->all() : [];
            $q->claimed_roll_count = collect($q->rolls)->where('roll_type', FabricColorRoll::FABRIC_CLAIMED)->count();
            $q->deleted_roll_count = collect($q->rolls)->where('roll_type', FabricColorRoll::FABRIC_DELETE)->count();
            $filtered = array_filter($q->rolls, function ($item) {
                return !is_null($item->order_id) || !is_null($item->shrinkage_group) || !is_null($item->shade);
            });
            $q->deletable = count($filtered) > 0 ? false : true;
            $pi_colors = $q->order_color ? json_decode($q->order_color) : [];
            $q->pi_colors = collect($pi_colors)->map(function($q){
                // dd($q->clr_id,collect($q->orders)->sortBy('pi_id')->pluck('pi_id')->unique()->filter()->toArray(),collect($q->orders)->sortBy('order_id')->pluck('order_id')->toArray());
                $q->grp_key = implode('_',array_merge([$q->clr_id],collect($q->orders)->sortBy('pi_id')->pluck('pi_id')->unique()->filter()->toArray(),collect($q->orders)->sortBy('order_id')->pluck('order_id')->toArray()));
                return $q;
            });
            // dd($q->pi_colors);
            unset($q->order_color);
            return $q;
        })->values()->all();

        return response()->json($colors);
    }

    public function gate_in_data($id)
    {
        $gate_in_data = DB::table('mbm_store_inventory.gate_in as gi')
            ->leftJoin('mbmcomm.import_master as im', 'gi.import_master_id', 'im.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as sm', 'im.ship_mode_id', 'sm.id')
            ->leftJoin('mr_buyer as b', 'gi.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_supplier as s', 'gi.mr_supplier_id', 's.sup_id')
            ->leftJoin('hr_unit as h', 'gi.unit_id', 'h.hr_unit_id')
            ->leftJoin('uom as fu', 'im.fab_uom_id', 'fu.id')
            ->select(
                'gi.*',
                'im.inv_no',
                'im.transp_doc_no1',
                'sm.shipping_mode_name',
                'im.pkg_value',
                'b.b_shortname',
                's.sup_name',
                'h.hr_unit_short_name',
                'im.fab_uom_id',
                'im.acc_uom_id',
                // 'im.pkg_uom_id',
                'fu.measurement_short_name as fabric_uom',
                DB::raw("CASE WHEN ref_gi_id > 0 THEN true ELSE false END as is_transfered")
            )
            ->where('gi.id', $id)
            ->first();
        // dd($gate_in_data);
        $gate_in_data->color_source = (int) ($gate_in_data->color_source ?? 1);

        $piType = DB::table("mbm_store_inventory.direct_gate_in_master as m")
                ->select(DB::raw("CASE WHEN c.pi_type = 1 THEN 'Replenishment' WHEN c.pi_type = 2 THEN 'Sample' END as pi_type"))
                ->leftJoin("mbm_store_inventory.direct_gate_in_child as c", "c.d_gate_in_master_id", "m.id")
                ->where("challan_no", $gate_in_data->challan_no)->first();
        if (!is_null($piType)) {
            $gate_in_data->pi_type_label = $piType->pi_type;
        } else {
            $gate_in_data->pi_type_label = null;
        }

        // dd($gate_in_data);

        return response()->json($gate_in_data);
    }

    public function color_list(Request $request)
    {
        $gateIn = GateIn::find($request->id);
        $gateInId = $request->id;
        //dd($gateIn);
        if ($gateIn->import_master_id) {
            // dd($gateIn->import_master_id);
            $orders = DB::table('mbmcomm.import_child_pi as icp')
                ->leftJoin('cm_pi_master as pi', 'icp.cm_pi_master_id', 'pi.id')
                ->leftJoin('cm_pi_details as pid', 'pid.id', 'icp.cm_pi_details_id')
                ->leftJoin('mr_article as a', 'a.id', 'pid.art_id')
                ->leftJoin('mbmcomm.import_child as ic', 'icp.import_child_id', 'ic.id')
                ->leftJoin('mr_order_entry as o', 'icp.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_material_color as c', 'icp.clr_id', 'c.clr_id')
                ->leftJoin('mr_cat_item as item', 'pid.mr_cat_item_id', 'item.id')
                ->where('ic.import_id',  $gateIn->import_master_id)
                ->where('icp.mr_cat_item_mcat_id', 1)
                ->select(
                    'icp.id',
                    'ic.import_id',
                    'icp.cm_pi_details_id as details_id',
                    'icp.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'ic.cm_pi_master_id as pi_id',
                    'icp.clr_id',
                    'icp.qty',
                    'icp.pi_qty',
                    'pi.pi_no',
                    'pi.pi_no as ref_no',
                    's.stl_no',
                    'icp.garment_qty',
                    'pid.mr_cat_item_id as item_id',
                    'item.item_name',
                    'icp.consumption','pid.mr_order_bom_costing_booking_id as bom_id',
                    DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,icp.clr_id,IFNULL(pid.art_id,0)) as order_color"),
                    DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,icp.clr_id,IFNULL(pid.art_id,0),pid.mr_order_bom_costing_booking_id) as bom_order_color"),
                    DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,pid.mr_order_bom_costing_booking_id) as order_pi"),
                    DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name"),
                    'a.art_name',
                    DB::raw("CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name"),
                    DB::raw("CASE WHEN pid.uom = 3 THEN ROUND(icp.qty * 1.09361, 2) WHEN pid.uom = 6 THEN icp.qty WHEN pid.uom = 11 THEN ROUND(((icp.qty * 1000)/pid.gsm) * (1/(COALESCE(pid.cw, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds"),
                    'pid.uom', 'pid.cw', 'pid.gsm',
                    DB::raw("ROUND(COALESCE(pid.cw, 0) * 0.0254, 2) as cw_mtr, 0 as cw_edit_mode, 0 as gsm_edit_mode"),
                    DB::raw("'pi' as source_point"),
                )
                ->get();

            // dd($orders);

        } else {
            
            $orders = DB::table('mbm_store_inventory.direct_gate_in_child as dgi')

                /* =========================
                   PI joins (default case)
                   ========================= */
                ->leftJoin('cm_pi_master as pi', function ($join) {
                    $join->on('pi.id', '=', 'dgi.pi_id')
                         ->where(function ($q) {
                             $q->whereNull('dgi.source_point')
                               ->orWhere('dgi.source_point', '=', 'pi');
                         });
                })

                ->leftJoin('cm_pi_details as pd', function ($join) {
                    $join->on('pd.pi_id', '=', 'pi.id')
                         ->where(function ($q) {
                             $q->whereNull('dgi.source_point')
                               ->orWhere('dgi.source_point', '=', 'pi');
                         });
                })

                ->leftJoin('cm_pi_size_details as pdz', function ($join) {
                    $join->on('pdz.cm_pi_details_id', '=', 'pd.id')
                         ->where(function ($q) {
                             $q->whereNull('dgi.source_point')
                               ->orWhere('dgi.source_point', '=', 'pi');
                         });
                })

                /* =========================
                   BOOKING joins
                   ========================= */
                /*->leftJoin('mr_booking_masters as bm', function ($join) {
                    $join->on('bm.id', '=', 'dgi.booking_id')
                         ->where('dgi.source_point', '=', 'booking');
                })*/

                ->leftJoin('mr_booking as bd', function ($join) {
                    $join->on('bd.booking_master_id', '=', 'dgi.booking_id')
                         ->where('dgi.source_point', '=', 'booking');
                })

                ->leftJoin('mr_booking_details as bdz', function ($join) {
                    $join->on('bdz.booking_id', '=', 'bd.id')
                         ->where('dgi.source_point', '=', 'booking');
                })

                /* =========================
                   COMMON joins
                   ========================= */
                ->leftJoin('mr_order_entry as o', function ($join) {
                    $join->on('o.order_id', '=', DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.order_id
                            ELSE pd.order_id
                        END
                    "));
                })
                ->leftJoin('mr_article as a', function ($join) {
                    $join->on('a.id', '=', DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.art_id
                            ELSE pd.art_id
                        END
                    "));
                })

                ->leftJoin('mr_cat_item as item', function ($join) {
                    $join->on('item.id', '=', DB::raw("
                        CASE WHEN dgi.source_point = 'booking'
                            THEN bd.mr_cat_item_id
                            ELSE pd.mr_cat_item_id END
                    "));
                })

                ->leftJoin('mr_material_color as c', function ($join) {
                    $join->on('c.clr_id', '=', DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking'
                                THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, pd.clr_id)
                        END
                    "));
                })

                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')

                ->where('dgi.gate_in_id', $request->id)
                ->where(DB::raw("
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN bd.mr_cat_item_mcat_id
                        ELSE pd.mr_cat_item_mcat_id
                    END
                "), 1)

                ->selectRaw("
                    dgi.booking_id,
                    dgi.pi_id,
                    dgi.source_point,
                    item.item_name,
                    item.id as item_id,
                    /* identity */
                    CASE WHEN dgi.source_point = 'booking' THEN bd.id ELSE pd.id END as id,
                    a.art_name,
                    pi.id as pi_id,

                    /* order */
                    CASE WHEN dgi.source_point = 'booking' THEN bd.order_id ELSE pd.order_id END as order_id,
                    o.order_code,
                    o.order_qty,
                    o.order_delivery_date,

                    /* color */
                    CASE WHEN dgi.source_point = 'booking'
                        THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                        ELSE COALESCE(pdz.clr_id, pd.clr_id)
                    END as clr_id,

                    /* qty */
                    CASE WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.qty, bd.booking_qty) ELSE COALESCE(pdz.pi_qty, pd.pi_qty) END as pi_qty,
                    CASE WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.qty, bd.booking_qty) ELSE COALESCE(pdz.pi_qty, pd.pi_qty) END as qty,

                    /* ref */
                    CASE WHEN dgi.source_point = 'booking' THEN bd.mr_booking_id ELSE pi.pi_no END as pi_no,
                    s.stl_no,
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN bd.mr_booking_id
                        ELSE pi.pi_no
                    END as ref_no,
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN bd.booking_master_id
                        ELSE pi.id
                    END as ref_id,

                    /* keys */
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN bd.id
                        ELSE pd.id
                    END as details_id,
                    CONCAT_WS('_',
                        CASE WHEN dgi.source_point = 'booking' THEN bd.booking_master_id ELSE pi.id END,
                        CASE WHEN dgi.source_point = 'booking' THEN bd.order_id ELSE pd.order_id END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, pd.clr_id)
                        END,
                        IFNULL(a.id,0)
                    ) as order_color,
                    CONCAT_WS('_',
                        CASE WHEN dgi.source_point = 'booking' THEN bd.booking_master_id ELSE pi.id END,
                        CASE WHEN dgi.source_point = 'booking' THEN bd.order_id ELSE pd.order_id END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, pd.clr_id)
                        END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN bd.mr_order_bom_costing_booking_id
                            ELSE pd.mr_order_bom_costing_booking_id
                        END,
                        IFNULL(a.id,0)
                    ) as bom_order_color,
                    CONCAT_WS('_',
                        CASE WHEN dgi.source_point = 'booking' THEN bd.booking_master_id ELSE pi.id END,
                        CASE WHEN dgi.source_point = 'booking' THEN bd.order_id ELSE pd.order_id END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, pd.clr_id)
                        END
                    ) as ord_clr,
                    CONCAT_WS('_',
                        CASE WHEN dgi.source_point = 'booking' THEN bd.booking_master_id ELSE pi.id END,
                        CASE WHEN dgi.source_point = 'booking' THEN bd.order_id ELSE pd.order_id END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, pd.clr_id)
                        END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN bd.mr_order_bom_costing_booking_id
                            ELSE pd.mr_order_bom_costing_booking_id
                        END
                    ) as bom_ord_clr,

                    CONCAT_WS('_',
                        CASE WHEN dgi.source_point = 'booking' THEN bd.booking_master_id ELSE pi.id END,
                        CASE WHEN dgi.source_point = 'booking' THEN bd.order_id ELSE pd.order_id END,
                        CASE WHEN dgi.source_point = 'booking'
                            THEN bd.mr_order_bom_costing_booking_id
                            ELSE pd.mr_order_bom_costing_booking_id
                        END
                    ) as order_pi,

                    /* bom */
                    CASE WHEN dgi.source_point = 'booking'
                        THEN bd.mr_order_bom_costing_booking_id
                        ELSE pd.mr_order_bom_costing_booking_id
                    END as bom_id,

                    /* garment */
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.garment_qty, bd.qty)
                        ELSE COALESCE(pdz.garment_qty, pd.garments_qty)
                    END as garment_qty,

                    CASE 
                        WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.unit_consumption, bd.booking_consumption)
                        ELSE COALESCE(pdz.pi_unit_consumption, pd.consumption)
                    END as consumption,

                    /* color name */
                    CASE WHEN c.clr_id = 0 OR c.clr_id IS NULL THEN 'NO COLOR'
                        ELSE CONCAT_WS(' | ',
                            REPLACE(REPLACE(c.clr_name, ',', ''), '+',''),
                            REPLACE(REPLACE(c.clr_addt_name, ',', ''), '+','')
                        )
                    END as clr_combine_name,

                    /* uom */
                    CASE 
                        WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 3 THEN 'Mtr'
                        WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 6 THEN 'Yds'
                        WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 11 THEN 'Kg'
                    END as uom_name,
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN bd.uom
                        ELSE pd.uom
                    END as uom,

                    /* conversion */
                    CASE 
                        WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 3
                            THEN ROUND((CASE WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.qty, bd.booking_qty) ELSE COALESCE(pdz.pi_qty, pd.pi_qty) END) * 1.09361, 2)
                        WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 6
                            THEN (CASE WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.qty, bd.booking_qty) ELSE COALESCE(pdz.pi_qty, pd.pi_qty) END)
                        WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 11
                            THEN ROUND(((COALESCE(pdz.pi_qty, pd.pi_qty) * 1000)/pd.gsm) * (1/(COALESCE(pd.cw,0)*0.0254)) * 1.196, 2)
                    END as pi_qty_in_yds,

                    pd.cw,
                    pd.gsm,
                    ROUND(COALESCE(pd.cw,0) * 0.0254, 2) as cw_mtr,
                    0 as gsm_edit_mode,
                    0 as cw_edit_mode
                ")
                ->get();

        }
        // dd($orders);

        // dd(collect($orders)->pluck('order_id')->unique()->toArray());

        $piIds      = $orders->whereNotNull('pi_id')->pluck('pi_id')->unique()->toArray();
        $bookingIds = $orders->whereNotNull('booking_id')->pluck('booking_id')->unique()->toArray();
        $orderIds   = $orders->pluck('order_id')->unique()->toArray();
        $detailIds  = $orders->pluck('details_id')->unique()->toArray();

        if ($request->color_source == 2) {
            $colors = collect(unique_material_color_by_id())
                ->filter(fn($c) => !empty($c->clr_name))
                ->unique('clr_name')
                ->values();
        } else {
            if (empty($orderIds)) {
                $colors = [];
            } else {
                $colors = DB::table('mr_purchase_order as po')
                    ->join('mr_material_color as c', 'po.clr_id', 'c.clr_id')
                    ->whereIn('po.mr_order_entry_order_id', $orderIds)
                    ->select(
                        'c.clr_id',
                        DB::raw("REPLACE(REPLACE(c.clr_name, ',', ''),'+','') as clr_name"),
                        DB::raw("REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','') as clr_addt_name"),
                        DB::raw("CONCAT_WS(' | ',
                            REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),
                            REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')
                        ) as clr_combine_name")
                    )
                    ->distinct()
                    ->get()
                    ->keyBy('clr_id');

                $colors = $colors->values();
            }
        }

        $data['colors'] = $colors;

        $pi_wise_order_color = collect([]);

        // dd($pi_clr_order);
        $order_store_received = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('gi_order_id', $orderIds)
            ->whereNotIn('gi_id', [$gateInId])
            ->selectRaw("
                COALESCE(gi_pi_id, gi_booking_id) as ref_id,
                gi_order_id,
                gi_clr_id,
                SUM(inv_yds) as qty,
                CONCAT_WS('_',
                    COALESCE(gi_pi_id, gi_booking_id),
                    gi_order_id,
                    gi_clr_id
                ) as order_color,
                CONCAT_WS('_',
                    COALESCE(gi_pi_id, gi_booking_id),
                    gi_order_id,
                    gi_clr_id,
                    bom_id
                ) as bom_order_color
            ")
            ->groupBy('ref_id', 'gi_order_id', 'gi_clr_id')
            ->get()
            ->keyBy('bom_order_color');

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
        // dd($warehouses);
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

        // dd($warehouses, $bins);
        $warehouses = collect($warehouses)->values()->toArray();
        $data['attributes'] = [
            'warehouses' => $warehouses,
            'bins' => $bins,
        ];

        // dd(empty($gateIn->import_master_id));
        if (empty($gateIn->import_master_id)) { // Direct Gate in
            $data['pi_clr_order'] = collect($orders)->groupBy('clr_id')->map(function ($q) use ($order_store_received) {
                $clr = (object)[];
                $clr->clr_id = $q->first()->clr_id;
                $clr->clr_name = $q->first()->clr_combine_name;
                $clr->orders = $q->groupBy('order_pi')->map(function ($o) use ($order_store_received) {
                    $piOrder = $o->first();
                    $order = (object)[];
                    $order->source_point = $piOrder->source_point;
                    $order->pi_id = $piOrder->source_point != 'booking'?$piOrder->pi_id:null;
                    $order->booking_id = $piOrder->source_point == 'booking'?$piOrder->booking_id:null;
                    $order->pi_no = $piOrder->pi_no;
                    $order->stl_no = $piOrder->stl_no;
                    $order->order_id = $piOrder->order_id;
                    $order->order_code = $piOrder->order_code;
                    $order->bom_id = $piOrder->bom_id;
                    // $order->garment_qty = $piOrder->garment_qty;
                    // $order->consumption = $piOrder->consumption;
                    $order->item_id = $piOrder->item_id;
                    $order->item_name = $piOrder->item_name;
                    $order->pi_qty = $piOrder->pi_qty;
                    $order->import_qty = $piOrder->pi_qty;
                    $order->received_qty = isset($order_store_received[$piOrder->bom_ord_clr]) ? $order_store_received[$piOrder->bom_ord_clr]->qty : 0;
                    $order->remaining_qty = $order->pi_qty - $order->received_qty > 0 ? ($order->pi_qty - $order->received_qty) : 0;
                    $order->uom_name = $piOrder->uom_name;
                    $order->pi_qty_in_yds = $piOrder->pi_qty_in_yds;
                    $order->cw = $piOrder->cw;
                    $order->gsm = $piOrder->gsm;

                    return $order;
                })->sortBy('order_id');
                $clr->import_qty = collect($clr->orders)->sum('import_qty');
                $clr->received_qty = collect($clr->orders)->sum('received_qty');
                $clr->remaining_qty = collect($clr->orders)->sum('remaining_qty');
                $clr->pi_qty_in_yds = collect($clr->orders)->sum('pi_qty_in_yds');
                $clr->uom_name = collect($clr->orders)->first()->uom_name;
                $clr->grp_key = implode('_',array_merge([$clr->clr_id],collect($clr->orders)->sortBy('pi_id')->pluck('pi_id')->unique()->filter()->toArray(),$clr->orders->pluck('order_id')->toArray()));
                return $clr;
            })->values();
            // dd($data['pi_clr_order']);
            $data['pi_info'] = collect($orders)
                ->groupBy('bom_order_color')
                ->map(function ($rows) {
                    $r = $rows->first();
                    $r->pi_qty = collect($rows)->sum('qty');
                    $r->cw_mtr = $r->cw ? round($r->cw * 0.0254, 2) : null;
                    $r->pi_qty_in_yds = $r->uom == 3
                            ? round($r->qty * 1.09361, 2)
                            : ($r->uom == 6
                                ? $r->qty
                                : ($r->uom == 12 && $r->gsm && $r->cw
                                    ? round((($r->qty * 1000) / $r->gsm) * (1 / ($r->cw * 0.0254)) * 1.196, 2)
                                    : null
                                )
                            );
                    return $r;
                })
                ->values();
            // dd($data['pi_info'],$data['pi_clr_order']);
        } else {
            $getItemIds = collect($orders)->pluck('item_id')->unique();
            $getItem = collect(item_by_id())->whereIn('id', $getItemIds)->pluck('item_name', 'id');               
            $pi_wise_order_color = collect($pi_wise_order_color)->merge($orders);
            
            $data['pi_info'] = collect($pi_wise_order_color)->groupBy('bom_order_color')->map(function ($q) {
                $data = $q->first();
                $data->pi_qty = $q->sum('pi_qty');
                $data->qty = $q->sum('qty');
                $data->pi_qty_in_yds = $q->sum('pi_qty_in_yds');
                return $data;
            })->values();
            // dd($data['pi_info']);
            $data['pi_clr_order']  = collect($pi_wise_order_color)->groupBy('clr_id')->map(function ($q) use ($order_store_received, $getItem) {
                $clr = (object)[];
                $clr->clr_id = $q->first()->clr_id;
                $clr->clr_name = $q->first()->clr_combine_name;
                $clr->orders = $q->groupBy('order_pi')->map(function ($o) use ($order_store_received, $getItem) {
                    $piOrder = $o->first();
                    $order = (object)[];
                    $order->pi_id = $piOrder->pi_id;
                    $order->booking_id = null;
                    $order->source_point = 'pi';
                    $order->pi_no = $piOrder->pi_no;
                    $order->stl_no = $piOrder->stl_no;
                    $order->order_id = $piOrder->order_id;
                    $order->order_code = $piOrder->order_code;
                    $order->bom_id = $piOrder->bom_id;
                    $order->item_id = $piOrder->item_id;
                    $order->item_name = $getItem[$piOrder->item_id]??null;
                    $order->pi_qty = $piOrder->pi_qty;
                    $order->import_qty = $piOrder->qty;
                    $order->received_qty = isset($order_store_received[$piOrder->pi_id . '_' . $piOrder->order_id . '_' . $piOrder->clr_id]) ? $order_store_received[$piOrder->pi_id . '_' . $piOrder->order_id . '_' . $piOrder->clr_id]->qty : 0;
                    $order->remaining_qty = $order->pi_qty - $order->received_qty > 0 ? ($order->pi_qty - $order->received_qty) : 0;
                    $order->pi_qty_in_yds = $piOrder->pi_qty_in_yds;
                    return $order;
                })->sortBy('order_id');
                $clr->import_qty = collect($clr->orders)->sum('import_qty');
                $clr->received_qty = collect($clr->orders)->sum('received_qty');
                $clr->pi_qty_in_yds = collect($clr->orders)->sum('pi_qty_in_yds');
                $clr->remaining_qty = collect($clr->orders)->sum('remaining_qty');
                $clr->grp_key = implode('_',array_merge([$clr->clr_id],collect($clr->orders)->sortBy('pi_id')->pluck('pi_id')->unique()->filter()->toArray(),$clr->orders->pluck('order_id')->toArray()));
                return $clr;
            })->values();
        }
        // dd($data['pi_info']);
        return response()->json($data);
    }

    public function color_listOld(Request $request)
    {
        $gateIn = GateIn::find($request->id);
        // dd($gateIn);
        if ($gateIn->import_master_id) {
            // dd($gateIn->import_master_id);
            $orders = DB::table('mbmcomm.import_child_pi as icp')
                ->leftJoin('cm_pi_master as pi', 'icp.cm_pi_master_id', 'pi.id')
                ->leftJoin('cm_pi_details as pid', 'pid.id', 'icp.cm_pi_details_id')
                ->leftJoin('mr_article as a', 'a.id', 'pid.art_id')
                ->leftJoin('mbmcomm.import_child as ic', 'icp.import_child_id', 'ic.id')
                ->leftJoin('mr_order_entry as o', 'icp.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_material_color as c', 'icp.clr_id', 'c.clr_id')
                ->where('ic.import_id',  $gateIn->import_master_id)
                ->where('icp.mr_cat_item_mcat_id', 1)
                ->select(
                    'icp.id',
                    'ic.import_id',
                    'icp.cm_pi_details_id as details_id',
                    'icp.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'ic.cm_pi_master_id as pi_id',
                    'icp.clr_id',
                    'icp.qty',
                    'icp.pi_qty',
                    'pi.pi_no',
                    's.stl_no',
                    'icp.garment_qty',
                    'icp.consumption','pid.mr_order_bom_costing_booking_id as bom_id',
                    DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,icp.clr_id,IFNULL(pid.art_id,0)) as order_color"),
                    DB::raw("CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id) as order_pi"),
                    DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name"),
                    'a.art_name',
                    DB::raw("CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name"),
                    DB::raw("CASE WHEN pid.uom = 3 THEN ROUND(icp.qty * 1.09361, 2) WHEN pid.uom = 6 THEN icp.qty WHEN pid.uom = 11 THEN ROUND(((icp.qty * 1000)/pid.gsm) * (1/(COALESCE(pid.cw, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds"),
                    'pid.uom', 'pid.cw', 'pid.gsm',
                    DB::raw("ROUND(COALESCE(pid.cw, 0) * 0.0254, 2) as cw_mtr, 0 as cw_edit_mode, 0 as gsm_edit_mode")
                )
                ->get();

            // dd($orders);

        } else {
            /*$orders = DB::table('mbm_store_inventory.direct_gate_in_child as dgi')
                ->leftJoin('cm_pi_master as pi', 'dgi.pi_id', 'pi.id')
                ->leftJoin('cm_pi_details as pd', 'pi.id', 'pd.pi_id')
                ->leftJoin('mr_order_entry as o', 'pd.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->where('dgi.gate_in_id', $request->id)
                ->where('pd.mr_cat_item_mcat_id', 1)
                ->select(
                    DB::raw("null as import_id"),
                    'pd.id as details_id',
                    'pd.order_id',
                    'o.order_code',
                    'o.order_qty',
                    'dgi.pi_id',
                    'pd.clr_id',
                    'pd.pi_qty as qty',
                    // 'pd.uom',
                    'pd.pi_qty',
                    'pi.pi_no',
                    's.stl_no','pd.mr_order_bom_costing_booking_id as bom_id',
                    DB::raw("CONCAT_WS('_',dgi.pi_id,pd.order_id,pd.clr_id) as order_color"),
                    DB::raw("CONCAT_WS('_',dgi.pi_id,pd.order_id) as order_pi"),
                    DB::raw("CASE WHEN pd.uom = 3 THEN 'Mtr' WHEN pd.uom = 6 THEN 'Yds' WHEN pd.uom = 12 THEN 'Kg' END as uom_name"),
                    DB::raw("CASE WHEN pd.uom = 3 THEN ROUND(pd.pi_qty * 1.09361, 2) WHEN pd.uom = 6 THEN pd.pi_qty WHEN pd.uom = 11 THEN ROUND(((pd.pi_qty * 1000)/pd.gsm) * (1/(COALESCE(pd.cw, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds"),
                    "pd.uom", "pd.cw", "pd.gsm",
                    DB::raw("ROUND(COALESCE(pd.cw, 0) * 0.0254, 2) as cw_mtr, 0 as cw_edit_mode, 0 as gsm_edit_mode")
                )->get();*/
            $orders = DB::table('mbm_store_inventory.direct_gate_in_child as dgi')

                /* =========================
                   PI joins (default case)
                   ========================= */
                ->leftJoin('cm_pi_master as pi', function ($join) {
                    $join->on('pi.id', '=', 'dgi.pi_id')
                         ->where(function ($q) {
                             $q->whereNull('dgi.source_point')
                               ->orWhere('dgi.source_point', '=', 'pi');
                         });
                })

                ->leftJoin('cm_pi_details as pd', function ($join) {
                    $join->on('pd.pi_id', '=', 'pi.id')
                         ->where(function ($q) {
                             $q->whereNull('dgi.source_point')
                               ->orWhere('dgi.source_point', '=', 'pi');
                         });
                })

                ->leftJoin('cm_pi_size_details as pdz', function ($join) {
                    $join->on('pdz.cm_pi_details_id', '=', 'pd.id')
                         ->where(function ($q) {
                             $q->whereNull('dgi.source_point')
                               ->orWhere('dgi.source_point', '=', 'pi');
                         });
                })

                /* =========================
                   BOOKING joins
                   ========================= */
                // ->leftJoin('mr_booking_masters as bm', function ($join) {
                //     $join->on('bm.id', '=', 'dgi.booking_id')
                //          ->where('dgi.source_point', '=', 'booking');
                // })

                ->leftJoin('mr_booking as bd', function ($join) {
                    $join->on('bd.booking_master_id', '=', 'dgi.booking_id')
                         ->where('dgi.source_point', '=', 'booking');
                })

                ->leftJoin('mr_booking_details as bdz', function ($join) {
                    $join->on('bdz.booking_id', '=', 'bd.id')
                         ->where('dgi.source_point', '=', 'booking');
                })

                /* =========================
                   COMMON joins
                   ========================= */
                ->leftJoin('mr_order_entry as o', function ($join) {
                    $join->on('o.order_id', '=', DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.order_id
                            ELSE pd.order_id
                        END
                    "));
                })

                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')

                ->where('dgi.gate_in_id', $request->id)
                ->where(DB::raw("
                    CASE 
                        WHEN dgi.source_point = 'booking' THEN bd.mr_cat_item_mcat_id
                        ELSE pd.mr_cat_item_mcat_id
                    END
                "), '1')

                ->select([
                    'dgi.booking_id',
                    'dgi.pi_id',
                    'dgi.source_point',
                    DB::raw("NULL as import_id"),
                    'pd.mr_cat_item_mcat_id as p_cat',
                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.mr_order_bom_costing_booking_id
                            ELSE pd.mr_order_bom_costing_booking_id
                        END as bom_id
                    "),
                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.id
                            ELSE pd.id
                        END as details_id
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.order_id
                            ELSE pd.order_id
                        END as order_id
                    "),

                    'o.order_code',
                    'o.order_qty',

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bm.id
                            ELSE pi.id
                        END as ref_id
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, pd.clr_id)
                        END as clr_id
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.art_id, bd.art_id)
                            ELSE COALESCE(pdz.art_id, pd.art_id)
                        END as art_id
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.qty
                            ELSE pd.pi_qty
                        END as qty
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bm.mr_booking_id
                            ELSE pi.pi_no
                        END as ref_no
                    "),

                    's.stl_no',
                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.mr_order_bom_costing_booking_id
                            ELSE pd.mr_order_bom_costing_booking_id
                        END as bom_id
                    "),

                    DB::raw("
                        CONCAT_WS(
                            '_',
                            dgi.id,
                            CASE 
                                WHEN dgi.source_point = 'booking' THEN bd.order_id
                                ELSE pd.order_id
                            END,
                            CASE 
                            WHEN dgi.source_point = 'booking' THEN COALESCE(bdz.crl_id, bd.mr_material_color_id)
                                ELSE COALESCE(pdz.clr_id, pd.clr_id)
                            END
                        ) as order_color
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN bd.uom
                            ELSE pd.uom
                        END as uom
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN NULL
                            ELSE pd.cw
                        END as cw
                    "),

                    DB::raw("
                        CASE 
                            WHEN dgi.source_point = 'booking' THEN NULL
                            ELSE pd.gsm
                        END as gsm
                    "),

                    DB::raw("
                        CASE 
                            WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 3 THEN 'Mtr'
                            WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 6 THEN 'Yds'
                            WHEN (CASE WHEN dgi.source_point = 'booking' THEN bd.uom ELSE pd.uom END) = 12 THEN 'Kg'
                        END as uom_name
                    "),
                ])
                ->get();

        }
        // dd($orders);

        // dd(collect($orders)->pluck('order_id')->unique()->toArray());

        $piIds = collect($orders)->pluck('pi_id')->unique()->toArray();
        $bookingIds = collect($orders)->pluck('booking_id')->unique()->toArray();
        $orderIds = collect($orders)->pluck('order_id')->unique()->toArray();
        $detailIds = collect($orders)->pluck('details_id')->unique()->toArray();

        if ($request->color_source == 2) {
            $color_by_id = unique_material_color_by_id();
            $colors = collect($color_by_id)->filter(function ($q) {
                return !empty($q->clr_name);
            })->unique('clr_name')->all();
        } else {
            if (count($orderIds) > 0) {
                $colors = DB::table('mr_purchase_order as po')
                    ->join('mr_material_color as c', 'po.clr_id', 'c.clr_id')
                    ->whereIn('po.mr_order_entry_order_id', $orderIds)
                    ->select(
                        'c.clr_id',
                        'po.mr_order_entry_order_id as order_id',
                        DB::raw("REPLACE(REPLACE(c.clr_name, ',', ''),'+','') as clr_name"),
                        DB::raw("REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','') as clr_addt_name"),
                        DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name")
                    )
                    ->distinct()
                    ->get()
                    ->keyBy('clr_id')
                    ->toArray();

                $orderMissing = array_diff($orderIds, collect($colors)->pluck('order_id')->unique()->all());

                if (count($orderMissing) > 0) {
                    $styleIds = DB::table('mr_order_entry')->whereIn('order_id', $orderMissing)->distinct()->pluck('mr_style_stl_id')->toArray();
                    $style_colors = DB::table('mr_style_color as sc')
                        ->join('mr_material_color as c', 'sc.clr_id', 'c.clr_id')
                        ->whereIn('sc.stl_id', $styleIds)
                        ->select(
                            'c.clr_id',
                            DB::raw("REPLACE(REPLACE(c.clr_name, ',', ''),'+','') as clr_name"),
                            DB::raw("REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','') as clr_addt_name"),
                            DB::raw("CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) as clr_combine_name")
                        )
                        ->distinct()
                        ->get()
                        ->keyBy('clr_id')
                        ->toArray();

                    $colors = collect($colors)->merge($style_colors)->unique('clr_combine_name');
                }
            } else {
                $colors = [];
            }
        }
        $data['colors'] = $colors;

        // $import_order_colors = collect($orders)->whereNotNull('import_id')->groupBy('order_color')->map(function($q){
        //     return collect($q)->sum('qty');
        // });

        $pi_wise_order_color = collect([]);


        // dd($pi_clr_order);

        /*$order_store_received = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('gi_order_id', $orderIds)
            ->whereIn('gi_pi_id', $piIds)
            ->selectRaw("gi_pi_id,gi_order_id,gi_clr_id,SUM(inv_yds) as qty,CONCAT_WS('_',gi_pi_id,gi_order_id,gi_clr_id) as order_color")
            ->groupBy('gi_pi_id', 'gi_order_id', 'gi_clr_id')
            ->get()
            ->keyBy('order_color');*/
        $order_store_received = DB::table('mbm_store_inventory.fabric_color_rolls')
            ->whereIn('gi_order_id', $orderIds)
            ->selectRaw("
                COALESCE(gi_pi_id, gi_booking_id) as ref_id,
                gi_order_id,
                gi_clr_id,
                SUM(inv_yds) as qty,
                CONCAT_WS('_',
                    COALESCE(gi_pi_id, gi_booking_id),
                    gi_order_id,
                    gi_clr_id
                ) as order_color
            ")
            ->groupBy('ref_id', 'gi_order_id', 'gi_clr_id')
            ->get()
            ->keyBy('order_color');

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
        // dd($warehouses);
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

        // dd($warehouses, $bins);
        $warehouses = collect($warehouses)->values()->toArray();
        $data['attributes'] = [
            'warehouses' => $warehouses,
            'bins' => $bins,
        ];

            // dd(empty($gateIn->import_master_id));
        if (empty($gateIn->import_master_id)) { // Direct Gate in
            $pi_clr_order = DB::table('cm_pi_details as pid')
                ->join('cm_pi_master as pi', 'pid.pi_id', 'pi.id')
                ->leftJoin('mr_article as a', 'a.id', 'pid.art_id')
                ->leftJoin('mr_material_color as c', 'pid.clr_id', 'c.clr_id')
                ->leftJoin('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->selectRaw("pid.id, a.art_name,pid.pi_id,pid.order_id,o.order_code,o.order_qty,pid.clr_id,pid.pi_qty,pid.pi_qty as qty,o.order_delivery_date,pi.pi_no,s.stl_no,
                                    CONCAT_WS('_',pid.pi_id,pid.order_id,pid.clr_id,IFNULL(pid.art_id,0)) as order_color,
                                    CONCAT_WS('_',pid.pi_id,pid.order_id) as order_pi,pid.mr_order_bom_costing_booking_id as bom_id,
                                    pid.garments_qty as garment_qty,pid.consumption,
                                    CASE WHEN pid.clr_id = 0 THEN 'NO COLOR' ELSE CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) END
                                    as clr_combine_name,
                                    CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name,
                                    CASE WHEN pid.uom = 3 THEN ROUND(pid.pi_qty * 1.09361, 2) WHEN pid.uom = 6 THEN pid.pi_qty WHEN pid.uom = 11 THEN ROUND(((pid.pi_qty * 1000)/pid.gsm) * (1/(COALESCE(pid.cw, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds,
                                        pid.cw,
                                        pid.gsm,
                                        ROUND(COALESCE(pid.cw, 0) * 0.0254, 2) as cw_mtr,
                                        0 as gsm_edit_mode, 0 as cw_edit_mode")
                // ->whereIn('pid.order_id',$orderIds)
                // ->whereIn('pid.pi_id',$piIds)
                ->whereIn('pid.id', $detailIds)
                ->where('pid.mr_cat_item_mcat_id', 1)
                ->get();

            $pi_size_clr_order = DB::table('cm_pi_details as pid')
                ->join('cm_pi_master as pi', 'pid.pi_id', 'pi.id')
                ->leftJoin('mr_article as a', 'a.id', 'pid.art_id')
                ->leftJoin('cm_pi_size_details as cs', 'pid.id', 'cs.cm_pi_details_id')
                ->leftJoin('mr_material_color as c', 'cs.clr_id', 'c.clr_id')
                ->leftJoin('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->selectRaw("pid.id, a.art_name,pid.order_id,o.order_code,o.order_qty,cs.clr_id,cs.pi_qty,cs.pi_qty as qty,o.order_delivery_date,pid.pi_id,pi.pi_no,s.stl_no,
                                        CONCAT_WS('_',pid.pi_id,pid.order_id,cs.clr_id,IFNULL(pid.art_id,0)) as order_color,
                                        CONCAT_WS('_',pid.pi_id,pid.order_id) as order_pi,pid.mr_order_bom_costing_booking_id as bom_id,
                                        cs.garment_qty,cs.pi_unit_consumption as consumption,
                                        CASE WHEN cs.clr_id = 0 THEN 'NO COLOR' ELSE CONCAT_WS(' | ',REPLACE(REPLACE(c.clr_name, ',', ''),'+',''),REPLACE(REPLACE(c.clr_addt_name, ',', ''),'+','')) END
                                        as clr_combine_name,
                                        CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name,
                                    CASE WHEN pid.uom = 3 THEN ROUND(pid.pi_qty * 1.09361, 2) WHEN pid.uom = 6 THEN pid.pi_qty WHEN pid.uom = 11 THEN ROUND(((pid.pi_qty * 1000)/pid.gsm) * (1/(COALESCE(pid.cw, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds,
                                        pid.cw,
                                        pid.gsm,
                                        ROUND(COALESCE(pid.cw, 0) * 0.0254, 2) as cw_mtr,
                                        0 as gsm_edit_mode, 0 as cw_edit_mode")
                // ->whereIn('pid.order_id',$orderIds),
                // ->whereIn('pid.pi_id',$piIds)
                ->whereIn('pid.id', $detailIds)
                ->where('pid.mr_cat_item_mcat_id', 1)
                ->get()->groupBy('id');


            if (count($pi_size_clr_order) > 0) {
                foreach ($pi_clr_order as $pi_order) {
                    if ($pi_order->clr_id == 0) {
                        if (isset($pi_size_clr_order[$pi_order->id])) {
                            foreach ($pi_size_clr_order[$pi_order->id] as $size_clr) {
                                $pi_wise_order_color = collect($pi_wise_order_color)->merge([$size_clr]);
                            }
                        }
                    } else {
                        $pi_wise_order_color = collect($pi_wise_order_color)->merge([$pi_order]);
                    }
                }
            }

            $data['pi_info'] = collect($pi_wise_order_color)->groupBy('order_color')->map(function ($q) {
                return $q->first();
            })->values();

            $data['pi_clr_order']  = collect($pi_wise_order_color)->groupBy('clr_id')->map(function ($q) use ($order_store_received) {
                // dd($q);
                $clr = (object)[];
                $clr->clr_id = $q->first()->clr_id;
                $clr->clr_name = $q->first()->clr_combine_name;
                $clr->orders = $q->groupBy('order_pi')->map(function ($o) use ($order_store_received) {
                    $piOrder = $o->first();
                    $order = (object)[];
                    $order->pi_id = $piOrder->pi_id;
                    $order->pi_no = $piOrder->pi_no;
                    $order->stl_no = $piOrder->stl_no;
                    $order->order_id = $piOrder->order_id;
                    $order->order_code = $piOrder->order_code;
                    $order->bom_id = $piOrder->bom_id;
                    $order->pi_qty = $piOrder->pi_qty;
                    $order->import_qty = $piOrder->pi_qty;
                    $order->received_qty = isset($order_store_received[$piOrder->pi_id . '_' . $piOrder->order_id . '_' . $piOrder->clr_id]) ? $order_store_received[$piOrder->pi_id . '_' . $piOrder->order_id . '_' . $piOrder->clr_id]->qty : 0;
                    $order->remaining_qty = $order->pi_qty - $order->received_qty > 0 ? ($order->pi_qty - $order->received_qty) : 0;
                    $order->uom_name = $piOrder->uom_name;
                    $order->pi_qty_in_yds = $piOrder->pi_qty_in_yds;
                    $order->cw = $piOrder->cw;
                    $order->gsm = $piOrder->gsm;

                    return $order;
                });
                $clr->import_qty = collect($clr->orders)->sum('import_qty');
                $clr->received_qty = collect($clr->orders)->sum('received_qty');
                $clr->remaining_qty = collect($clr->orders)->sum('remaining_qty');
                $clr->pi_qty_in_yds = collect($clr->orders)->sum('pi_qty_in_yds');
                $clr->uom_name = collect($clr->orders)->first()->uom_name;

                return $clr;
            })->values();
            // dd($data['pi_info'],$data['pi_clr_order']);
        } else {
                                    
            $pi_wise_order_color = collect($pi_wise_order_color)->merge($orders);
            
            $data['pi_info'] = collect($pi_wise_order_color)->groupBy('order_color')->map(function ($q) {
                $data = $q->first();
                $data->pi_qty = $q->sum('pi_qty');
                $data->qty = $q->sum('qty');
                $data->pi_qty_in_yds = $q->sum('pi_qty_in_yds');
                return $data;
            })->values();
            // dd($data['pi_info']);
            $data['pi_clr_order']  = collect($pi_wise_order_color)->groupBy('clr_id')->map(function ($q) use ($order_store_received) {
                $clr = (object)[];
                $clr->clr_id = $q->first()->clr_id;
                $clr->clr_name = $q->first()->clr_combine_name;
                $clr->orders = $q->groupBy('order_pi')->map(function ($o) use ($order_store_received) {
                    $piOrder = $o->first();
                    $order = (object)[];
                    $order->pi_id = $piOrder->pi_id;
                    $order->pi_no = $piOrder->pi_no;
                    $order->stl_no = $piOrder->stl_no;
                    $order->order_id = $piOrder->order_id;
                    $order->order_code = $piOrder->order_code;
                    $order->bom_id = $piOrder->bom_id;
                    $order->pi_qty = $piOrder->pi_qty;
                    $order->import_qty = $piOrder->qty;
                    $order->received_qty = isset($order_store_received[$piOrder->pi_id . '_' . $piOrder->order_id . '_' . $piOrder->clr_id]) ? $order_store_received[$piOrder->pi_id . '_' . $piOrder->order_id . '_' . $piOrder->clr_id]->qty : 0;
                    $order->remaining_qty = $order->pi_qty - $order->received_qty > 0 ? ($order->pi_qty - $order->received_qty) : 0;
                    return $order;
                });
                $clr->import_qty = collect($clr->orders)->sum('import_qty');
                $clr->received_qty = collect($clr->orders)->sum('received_qty');
                $clr->remaining_qty = collect($clr->orders)->sum('remaining_qty');
                return $clr;
            })->values();
        }

        return response()->json($data);
    }

    public function updateGsmOnPi(Request $request)
    {
        try {
            DB::beginTransaction();

            if (!auth()->user()->canAny(['Store GSM Update'])) {
                throw new UserDisplayableException("You don't have permission to change the gsm");
            }

            DB::table("cm_pi_details")->where("id", $request->pi_details_id)->update(["gsm" => $request->gsm]);

            DB::commit();

            return response()->json(['message' => 'GSM update successful', 'status' => 'success'], 200);
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function updateCwOnPi(Request $request)
    {
        try {
            DB::beginTransaction();

            if (!auth()->user()->canAny(['Store CW Update'])) {
                throw new UserDisplayableException("You don't have permission to change the CW");
            }

            DB::table("cm_pi_details")->where("id", $request->pi_details_id)->update(["cw" => $request->cw]);

            DB::commit();

            return response()->json(['message' => 'CW update successful', 'status' => 'success'], 200);
        } catch (Exception $ex) {
            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function packingDataStore(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $total_color        = count($request->colors);
            $count_color        = 0;
            $gateIn             = GateIn::find($request->gi_id);
            
            $old_colors         = FabricColor::where('gi_id', $request->gi_id)->pluck('id')->toArray();
            $color_old_rolls    = FabricColorRoll::where('gi_id', $request->gi_id)->pluck('id')->toArray();
            $maxRollNo          = FabricColorRoll::where('gi_id', $request->gi_id)->max('roll_no')??0;
            $new_colors         = collect($request->colors)->pluck('id')->filter()->all();
            $removed_colors     = array_diff($old_colors, $new_colors);
            $user_id            = auth()->user()->id;
            $color_new_rolls    = [];
            $color_keys = [];
            $supplier_rolls = [];
            $createdBy = auth()->user()->id;

            $fallBackItemId = null;
            
            $inspection_result_data = collect($request->colors)->map(function ($clr) {
                return (object)[
                    'gkey' => $clr['clr_id'] . '_' . $clr['art_id'],
                    'clr_id' => $clr['clr_id'],
                    'art_id' => $clr['art_id'],
                ];
            })->groupBy('gkey')->map(function ($q) {
                return $q->first();
            });


            $inspection_result = [];
            foreach ($inspection_result_data as $value) {
                $inspectionData = InspectionResult::updateOrCreate([
                    'gi_id' => $request->gi_id,
                    'unit_id' => $gateIn->receiver_unit_id,
                    'clr_id' => $value->clr_id,
                    'art_id' => $value->art_id
                ], [
                    'gi_id' => $request->gi_id,
                    'unit_id' => $gateIn->receiver_unit_id,
                    'clr_id' => $value->clr_id,
                    'art_id' => $value->art_id,
                    'created_by' => $createdBy,
                    'updated_by' => $createdBy,
                ]);
                if ($inspectionData) {
                    $inspection_result[$inspectionData->unit_id][$value->clr_id . '_' . $value->art_id] = $inspectionData->id;
                }
            }

            $colors = collect($request->colors)->all();

            // dd($request->pi_colors);
            $rollId = [];
            $piWiseItem = [];
            $unitId = (int) ($gateIn->receiver_unit_id ?: $gateIn->unit_id ?: auth()->user()->employee->as_unit_id ?? 0);

            $rollMonthYear = date('ym');
            $rollYear = date('y');
            $last5GateInId = $unitId.str_pad(substr($request->gi_id, -5), 5, 00, STR_PAD_LEFT);
            $rollStart = 1;
            if(count($color_old_rolls) > 0) {
                $lastRollNoPrefix = $rollYear .$last5GateInId;
                if($maxRollNo > 0) {
                    $rollStartExp = explode($last5GateInId, $maxRollNo);
                    if(isset($rollStartExp[1])){
                        $rollStart = (int)$rollStartExp[1]+1;
                    }
                }
            }
            $insertRoll = [];
            $updateRoll = [];
            $currentRollIds = [];

            $dataSets = [];
            $date = $gateIn->receive_date;
            $time = Carbon::parse($gateIn->created_at)->format('H:i:s');

            foreach ($colors as $key => $value) {

                $rolls = collect($value['rolls'] ?? []);

                $colorRollsId = $rolls->whereNotNull('id')->pluck('id')->unique()->values()->toArray();
                if (!empty($colorRollsId)) {
                    $currentRollIds = array_merge($currentRollIds, $colorRollsId);
                }
                // auto-bin condition
                $shouldStore = true;
                $color = false;

                if ($request->filled('auto_bin')) {
                    $shouldStore = $rolls
                        ->whereNull('id')
                        ->where('inv_yds', '>', 0)
                        ->isNotEmpty();
                }
                // dd($shouldStore);
                if ($shouldStore) {

                    $totRoll = $rolls->count();
                    $totInvYds = $rolls->sum('inv_yds');
                    $totInvMtr = $rolls->sum('inv_mtr');

                    $color = FabricColor::updateOrCreate(
                        [
                            // 'id' => $value['id']
                            'gi_id'            => $request->gi_id,
                            'art_id'           => $value['art_id'],
                            'pm_clr_id'        => $value['clr_id'],
                        ],
                        [
                            'pm_clr_name'      => $value['clr_name'],
                            'pm_clr_addt_name' => $value['clr_addt_name'],
                            'pm_clr_code'      => $key,
                            'total_roll'       => $totRoll,
                            'total_inv_yds'    => $totInvYds,
                            'total_inv_mtr'    => $totInvMtr,
                            'order_color'      => json_encode($value['pi_colors']),
                            'updated_by'       => $user_id,
                            'created_by'       => $user_id,
                        ]
                    );
                }

                if ($color) {
                    $rolls = collect($value['rolls'])->where('inv_yds', '>', 0)->values();
                    $piColorDetails = collect($value['pi_colors']);
                //    dd($value['clr_name'],$piColorDetails);
                    $orderDataInfo = [];
                    foreach ($piColorDetails as $key => $piClr) {
                        $orderDataInfo[] = array_values($piClr['orders']);
                    }
                  
                    $orderDataInfo = collect($orderDataInfo)->flatten(1);
                    $piDataInfo = collect($request->pi_color_data)
                        ->pluck('orders')
                        ->flatten(1)
                        ->values()
                        ->keyBy('order_id')
                        ->all();

                        // dd($piDataInfo );
                    // dd($orderDataInfo,$piDataInfo);
                    $orderDataInfo = $orderDataInfo->transform(function ($q) use ($piDataInfo){
                        $pi_Data = collect($piDataInfo)->where('order_id',$q['order_id'])->where('pi_id',$q['pi_id'])->first() ?? [];
                        $q['fabric_qty'] = $q['pi_qty_in_yds'] ?? $q['import_qty'] ?? $q['pi_qty'];
                        if(!isset($q['source_point']))
                        {
                            $q['source_point'] = $pi_Data['source_point'] ?? null;
                        }
                        if(!isset($q['item_id']))
                        {
                            $q['item_id'] = $pi_Data['item_id'] ?? null;
                        }
                        if(!isset($q['booking_id']))
                        {
                            $q['booking_id'] = $pi_Data['booking_id'] ?? null;
                        }
                        if(!isset($q['bom_id']))
                        {
                            $q['bom_id'] = $pi_Data['bom_id'] ?? null;
                        }
                        return $q;
                    })->toArray();
                    $currentIndex = array_key_first($orderDataInfo);
                    $lastIndex = array_key_last($orderDataInfo);
                //   dd($orderDataInfo);
                    $supplier_rolls = [];
                    $ordInfo = null;
                    foreach ($rolls as $rollKey => $roll) {
                        // dd($roll);
                       if(in_array($roll['sup_roll_no'].'_'.$roll['inv_yds'],$supplier_rolls))
                        {
                            continue;
                        }
                         if($lastIndex >= $currentIndex && $orderDataInfo[$currentIndex]['fabric_qty'] < $roll['inv_yds'])
                        {
                            $currentIndex++;
                        }
                        if(isset($orderDataInfo[$currentIndex]))
                        {
                            if($orderDataInfo[$currentIndex]['fabric_qty'] >= $roll['inv_yds'])
                            {
                                $orderDataInfo[$currentIndex]['fabric_qty'] -= $roll['inv_yds'];
                                $ordInfo = [
                                    'pi_id' => $orderDataInfo[$currentIndex]['pi_id'],
                                    'booking_id' => isset($orderDataInfo[$currentIndex]['booking_id']) ? $orderDataInfo[$currentIndex]['booking_id'] : null,
                                    'source_point' => isset($orderDataInfo[$currentIndex]['source_point']) ? $orderDataInfo[$currentIndex]['source_point'] : 'pi',
                                    'item_id' => isset($orderDataInfo[$currentIndex]['item_id']) ? $orderDataInfo[$currentIndex]['item_id'] : '',
                                    'order_id' => $orderDataInfo[$currentIndex]['order_id'],
                                    'bom_id' => $orderDataInfo[$currentIndex]['bom_id']
                                ];
                            }
                        }

                        if($ordInfo == null && isset($orderDataInfo[$lastIndex])) {
                            $ordInfo = [
                                'pi_id' => $orderDataInfo[$lastIndex]['pi_id'],
                                'booking_id' => isset($orderDataInfo[$lastIndex]['booking_id']) ? $orderDataInfo[$lastIndex]['booking_id'] : null,
                                'source_point' => isset($orderDataInfo[$lastIndex]['source_point']) ? $orderDataInfo[$lastIndex]['source_point'] : 'pi',
                                'item_id' => isset($orderDataInfo[$lastIndex]['item_id']) ? $orderDataInfo[$lastIndex]['item_id'] : '',
                                'order_id' => $orderDataInfo[$lastIndex]['order_id'],
                                'bom_id' => $orderDataInfo[$lastIndex]['bom_id']
                            ];
                        }

                        
                        // dd($ordInfo);
                        if(!empty($roll['id'])) {
                            $updateData = null;
                            if (empty($roll['order_id']) && empty($roll['shrinkage_group']) && empty($roll['shade'])) {
                                $bomId = $ordInfo['bom_id']??null;
                                $itemId = $ordInfo['item_id']??null;
                                if($bomId == null) {
                                    if(isset($piDataInfo[$ordInfo['order_id']])) {
                                       $bomId = $piDataInfo[$ordInfo['order_id']]['bom_id']??null;
                                    }
                                }
                                if($itemId == null) {
                                    if(isset($piDataInfo[$ordInfo['order_id']])) {
                                       $itemId = $piDataInfo[$ordInfo['order_id']]['item_id']??null;
                                    }
                                }
                                $updateData = [
                                    'art_id' => $color->art_id,
                                    'inspection_result_id' => $inspection_result[$gateIn->receiver_unit_id][$color->pm_clr_id . '_' . $color->art_id],
                                    'aw_clr_id' => $color->pm_clr_id,
                                    'aw_clr_name' => $color->pm_clr_name,
                                    'aw_clr_addt_name' => $color->pm_clr_addt_name,
                                    'aw_clr_code' => $color->pm_clr_code,
                                    'gi_pi_id' => $ordInfo['pi_id']??null,
                                    'gi_booking_id' => $ordInfo['booking_id']??null,
                                    'source_point' => $ordInfo['source_point']??'pi',
                                    'gi_order_id' => $ordInfo['order_id'],
                                    'gi_clr_id' => $color->pm_clr_id,
                                    'bom_id' => $bomId,
                                    'item_id' => $itemId,
                                    'warehouse_id' => $gateIn->warehouse_id,
                                ];

                                if ($request->has('bin_id') && (int)$request->bin_id > 0) {
                                    $updateData['bin_id'] = $request->bin_id;
                                    $updateData['checked'] = true;
                                    $updateData['checked_by'] = auth()->user()->id;
                                    $updateData['checked_at'] = Carbon::now();
                                }

                                $updateData = collect($roll)->only(['cutable_width', 'inv_mtr', 'inv_width', 'inv_yds', 'lot_no', 'sup_roll_no', 'warehouse_id', 'bin_id', 'roll_type', 'shrinkage_group', 'shade'])->merge($updateData)->all();

                            } else if((empty($roll['order_id']) && empty($roll['gi_order_id'])) || empty($roll['item_id']) || ($roll['item_id'] != $ordInfo['item_id'])) {
                                $updateData['art_id'] = $color->art_id;
                                $updateData['gi_pi_id'] = $ordInfo['pi_id'];
                                $updateData['gi_booking_id'] = $ordInfo['booking_id'];
                                $updateData['source_point'] = $ordInfo['source_point'];
                                $updateData['gi_order_id'] = $ordInfo['order_id'];
                                $updateData['gi_clr_id'] = $color->pm_clr_id;
                                $updateData['bom_id'] = $ordInfo['bom_id'];
                                $updateData['item_id'] = $ordInfo['item_id'];
                                $updateData = collect($roll)->only(['cutable_width', 'inv_mtr', 'inv_width', 'inv_yds', 'lot_no', 'sup_roll_no', 'inspection_result_id', 'aw_clr_id', 'aw_clr_name', 'aw_clr_addt_name', 'aw_clr_code', 'warehouse_id', 'bin_id', 'roll_type', 'shrinkage_group', 'shade'])->merge($updateData)->all();
                            }

                            if (is_null($roll['warehouse_id'])) {
                                $updateData['warehouse_id'] = $gateIn->warehouse_id;
                            }
                            if($updateData != null) {
                                $updateData['updated_at'] = now();
                                $updateRoll[] =
                                [
                                    'data' => $updateData,
                                    'keyval' => $roll['id']
                                ];
                            }
                        } else {
                            // dd($roll);
                            

                            // insert
                            $newRollNo = $rollYear .$last5GateInId. str_pad($rollStart, 3, 00, STR_PAD_LEFT);

                            $dataSets[] = [
                                'unit_id' => $gateIn->receiver_unit_id,
                                'roll_no' => $newRollNo,
                                'date' => $date,
                                'time' => $time,
                            ];
                            // dd($newRollNo, $rollStart, $rollYear, $last5GateInId);
                            $_data = [
                                'gi_id' => $gateIn->id,
                                'unit_id' => $gateIn->receiver_unit_id,
                                'fc_id' => $color->id,
                                'roll_no' => $newRollNo,
                                'roll_no_year_month' => $rollMonthYear,
                                'roll_no_unique' => $last5GateInId,
                                'created_by' => $createdBy,
                                'art_id' => $color->art_id,
                                'inspection_result_id' => $inspection_result[$gateIn->receiver_unit_id][$color->pm_clr_id . '_' . $color->art_id],
                                'aw_clr_id' => $color->pm_clr_id,
                                'aw_clr_name' => $color->pm_clr_name,
                                'aw_clr_addt_name' => $color->pm_clr_addt_name,
                                'aw_clr_code' => $color->pm_clr_code,
                                'gi_pi_id' => $ordInfo['pi_id'],
                                'gi_booking_id' => $ordInfo['booking_id'],
                                'source_point' => $ordInfo['source_point'],
                                'gi_order_id' => $ordInfo['order_id'],
                                'gi_clr_id' => $color->pm_clr_id,
                                'bom_id' => $ordInfo['bom_id'],
                                'item_id' => $ordInfo['item_id'],
                                'created_at' => Carbon::now(),
                                'warehouse_id' => $gateIn->warehouse_id,
                            ];

                            if ($request->has('bin_id') && (int)$request->bin_id > 0) {
                                $_data['bin_id'] = $request->bin_id;
                                $_data['checked'] = true;
                                $_data['checked_by'] = auth()->user()->id;
                                $_data['checked_at'] = Carbon::now();
                            }

                            $rollData = collect($roll)->only(['cutable_width', 'inv_mtr', 'inv_width', 'inv_yds', 'lot_no', 'sup_roll_no'])->merge($_data)->all();
                            $insertRoll[] = $rollData;
                            $rollStart++;
                        }
                        
                    }
                }
            }
            
            if ($dataSets > 0) {
                (new RollReceiveService())->bulkInitialCreate($dataSets);
            }
            
            // dd($insertRoll, collect($updateRoll)->groupBy(function ($item) {
            //     return $item['data']['gi_order_id'];
            // })
            // ->map(function ($items) {
            //     // dd($items);
            //     return [
            //         'gi_order_id' => $items->first()['data']['gi_order_id'],
            //         'total_inv_yds' => $items->sum(function ($item) {
            //             return (float) $item['data']['inv_yds'];
            //         })
            //     ];
            // }));
            // if(count($color_old_rolls) > 0) {
            //     $rollIdsDiff = array_values(array_diff($color_old_rolls, $currentRollIds));
            //     if(count($rollIdsDiff) > 0) {
            //         DB::table('mbm_store_inventory.fabric_color_rolls')
            //             ->whereIn('id', $rollIdsDiff)
            //             ->delete();
            //     }
            // }
            
            // insert
            if(count($insertRoll) > 0){
                $chunk = collect($insertRoll)->chunk(50);
                foreach ($chunk as $key => $n) {        
                    DB::table('mbm_store_inventory.fabric_color_rolls')->insertOrIgnore(collect($n)->toArray());
                }
            }

            // update
            if(count($updateRoll) > 0){
                $chunkedUpdate = array_chunk($updateRoll, 50);
                foreach ($chunkedUpdate as $key => $update) {
                    if(count($update) > 0){
                        (new QueryExtra)
                        ->table('mbm_store_inventory.fabric_color_rolls')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
            }

            if($gateIn->pi_type == 1 && $request->type == 1) {
                $rollId = DB::table('mbm_store_inventory.fabric_color_rolls')
                    ->where('gi_id', $gateIn->id)
                    ->pluck('roll_no')
                    ->unique();
                if(!empty($rollId)) {
                    $FOCGatInDataStore = $this->FOCGatInDataStore($request,  $gateIn, $rollId);
                    if($FOCGatInDataStore['type'] == 'error'){
                        DB::rollback();
                        $data['message'] = $FOCGatInDataStore['message'];
                        return response()->json($data);
                    }
                }
            }

            $gateIn->update(['package' => $request->package, 'pkg_uom_id' => $request->pkg_uom_id, 'packing_status' => ($request->type == 2 ? 1 : 2), 'color_source' => $request->color_source]);

            DB::commit();
            $data['status']  = 'success';
            $data['message'] = $request->type == 2 ? 'Color rolls data drafted' : 'Color rolls data saved';
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            // dd($data);
        }
        return response()->json($data);
    }

    public function packingDataStoreOld(Request $request)
    {
        // dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $total_color        = count($request->colors);
            $count_color        = 0;
            $gateIn             = GateIn::find($request->gi_id);
            
            $itemId = null;
            if (is_null($gateIn->import_master_id)) {
                $itemId = (int) DB::table("mbm_store_inventory.direct_gate_in_master as dg")
                    ->select("c.mr_cat_item_id")
                    ->leftJoin("mbm_store_inventory.direct_gate_in_child as dgc", "dgc.d_gate_in_master_id", "dg.id")
                    ->leftJoin("cm_pi_master as p", "p.id", "dgc.pi_id")
                    ->leftJoin("cm_pi_details as c", "c.pi_id", "p.id")
                    ->where("dg.gate_in_code", $gateIn->gate_in_code)->pluck("mr_cat_item_id")->first();
            } else {
                $itemId = (int) DB::table("mbmcomm.import_child as c")
                    ->select("cp.mr_cat_item_id")
                    ->leftJoin("mbmcomm.import_child_pi as cp", "cp.import_child_id", "c.id")
                    ->where("import_id", $gateIn->import_master_id)->pluck("mr_cat_item_id")->first();
            }

            $old_colors         = FabricColor::where('gi_id', $request->gi_id)->pluck('id')->toArray();
            $color_old_rolls    = FabricColorRoll::where('gi_id', $request->gi_id)->pluck('id')->toArray();
            $new_colors         = collect($request->colors)->pluck('id')->filter()->all();
            $removed_colors     = array_diff($old_colors, $new_colors);
            $user_id            = auth()->user()->id;
            $color_new_rolls    = [];
            $color_keys = [];
            $supplier_rolls = [];
            $createdBy = auth()->user()->id;

            $fallBackItemId = null;
            // if (auth()->user()->can('Save as Fabric on Initial Inventory [if not fabric]')) {
            //     $fallBackItemId = 23;
            // }
            // dd($request->all());
            // if($gateIn->pi_type == 1){
            //     $this->FOCGatInDataStore($request,  $gateIn);
            // }else{
                // dd(collect($request->colors)->pluck('clr_id'));
                $inspection_result_data = collect($request->colors)->map(function ($clr) {
                    return (object)[
                        'gkey' => $clr['clr_id'] . '_' . $clr['art_id'],
                        'clr_id' => $clr['clr_id'],
                        'art_id' => $clr['art_id'],
                    ];
                })->groupBy('gkey')->map(function ($q) {
                    return $q->first();
                });


                $inspection_result = [];
                foreach ($inspection_result_data as $value) {
                    $inspectionData = InspectionResult::updateOrCreate([
                        'gi_id' => $request->gi_id,
                        'unit_id' => $gateIn->receiver_unit_id,
                        'clr_id' => $value->clr_id,
                        'art_id' => $value->art_id
                    ], [
                        'gi_id' => $request->gi_id,
                        'unit_id' => $gateIn->receiver_unit_id,
                        'clr_id' => $value->clr_id,
                        'art_id' => $value->art_id,
                        'created_by' => $createdBy,
                        'updated_by' => $createdBy,
                    ]);
                    if ($inspectionData) {
                        $inspection_result[$inspectionData->unit_id][$value->clr_id . '_' . $value->art_id] = $inspectionData->id;
                    }
                }
                $colors = collect($request->colors)->all();//->where('deletable', true)->all();
                // dd($colors);
                $total_color = count($colors);
                $dataTest = [];
                $rollId = [];
                $piWiseItem = [];
                foreach ($colors as $key => $value) {
                    if(isset($request->auto_bin)){
                        if(collect($value['rolls'])->where('id', null)->where('inv_yds', '>', 0)){
                            $color = FabricColor::updateOrCreate(['id' => $value['id']], [
                                'gi_id' => $request->gi_id,
                                'art_id' => $value['art_id'],
                                'pm_clr_id' => $value['clr_id'],
                                'pm_clr_name' => $value['clr_name'],
                                'pm_clr_addt_name' => $value['clr_addt_name'],
                                'pm_clr_code' => $key,
                                'total_roll' => count($value['rolls']),
                                'total_inv_yds' => collect($value['rolls'])->sum('inv_yds'),
                                'total_inv_mtr' => collect($value['rolls'])->sum('inv_mtr'),
                                'created_by' => $user_id,
                                'updated_by' => $user_id,
                                'order_color' => json_encode($value['pi_colors'])
                            ]);
                        }
                    } else {
                        $color = FabricColor::updateOrCreate(['id' => $value['id']], [
                            'gi_id' => $request->gi_id,
                            'art_id' => $value['art_id'],
                            'pm_clr_id' => $value['clr_id'],
                            'pm_clr_name' => $value['clr_name'],
                            'pm_clr_addt_name' => $value['clr_addt_name'],
                            'pm_clr_code' => $key,
                            'total_roll' => count($value['rolls']),
                            'total_inv_yds' => collect($value['rolls'])->sum('inv_yds'),
                            'total_inv_mtr' => collect($value['rolls'])->sum('inv_mtr'),
                            'created_by' => $user_id,
                            'updated_by' => $user_id,
                            'order_color' => json_encode($value['pi_colors'])
                        ]);    
                    }

                    if ($color) {
                       
                        if ($request->type == 1) {
                            $color_pi_clr = $color->order_color ? json_decode($color->order_color) : [];
                            $pi_wise_order_color = collect([]);
                            if ($gateIn->import_master_id) {
                                $orders = DB::table('mbmcomm.import_child_pi as icp')
                                    ->join('cm_pi_master as pi', 'icp.cm_pi_master_id', 'pi.id')
                                    ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                                    ->leftJoin('mbmcomm.import_child as ic', 'icp.import_child_id', 'ic.id')
                                    ->leftJoin('mr_order_entry as o', 'icp.order_id', 'o.order_id')
                                    ->where('ic.import_id',  $gateIn->import_master_id)
                                    ->where('icp.mr_cat_item_mcat_id', 1)
                                    ->selectRaw("icp.order_id,o.order_code,o.order_delivery_date,ic.cm_pi_master_id as pi_id,icp.clr_id,icp.qty as import_qty,icp.pi_qty,icp.consumption as pi_consumption,
                                    CONCAT_WS('_',ic.cm_pi_master_id,icp.order_id,icp.clr_id) as order_color,pid.mr_order_bom_costing_booking_id as bom_id,
                                    pid.uom,
                                    CASE WHEN pid.uom = 3 THEN 'Mtr' WHEN pid.uom = 6 THEN 'Yds' WHEN pid.uom = 11 THEN 'Kg' END as uom_name,
                                    CASE WHEN pid.uom = 3 THEN ROUND(icp.qty * 1.09361, 2) WHEN pid.uom = 6 THEN icp.qty WHEN pid.uom = 11 THEN ROUND(((icp.qty * 1000)/pid.gsm) * (1/(COALESCE(pid.size, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds,
                                        pid.size,
                                        pid.gsm,
                                        ROUND(COALESCE(pid.size, 0) * 0.0254, 2) as cw_mtr, pid.mr_cat_item_id as item_id")
                                    // ->groupBy('icp.order_id','icp.clr_id')
                                    ->orderBy('o.order_delivery_date', 'asc')
                                    // ->orderByRaw('SUM(icp.qty) asc')
                                    ->get();
                                $pi_wise_order_color = collect($pi_wise_order_color)->merge($orders);
                            } else {
                                $orders = DB::table('mbm_store_inventory.direct_gate_in_child as dgi')
                                    ->leftJoin('cm_pi_master as pi', 'dgi.pi_id', 'pi.id')
                                    ->leftJoin('cm_pi_details as pd', 'pi.id', 'pd.pi_id')
                                    ->leftJoin('mr_order_entry as o', 'pd.order_id', 'o.order_id')
                                    ->where('dgi.gate_in_id', $request->gi_id)
                                    ->where('pd.mr_cat_item_mcat_id', 1)
                                    ->selectRaw("pd.id,pd.order_id,o.order_code,dgi.pi_id,pd.clr_id,o.order_delivery_date,pd.pi_qty as import_qty,pd.pi_qty,pd.consumption as pi_consumption,
                                        CONCAT_WS('_',dgi.pi_id,pd.order_id,pd.clr_id) as order_color,pd.mr_order_bom_costing_booking_id as bom_id,
                                        CASE WHEN pd.uom = 3 THEN 'Mtr' WHEN pd.uom = 6 THEN 'Yds' WHEN pd.uom = 11 THEN 'Kg' END as uom_name,
                                        CASE WHEN pd.uom = 3 THEN ROUND(pd.pi_qty * 1.09361, 2) WHEN pd.uom = 6 THEN pd.pi_qty WHEN pd.uom = 11 THEN ROUND(((pd.pi_qty * 1000)/pd.gsm) * (1/(COALESCE(pd.size, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds,
                                        pd.size,
                                        pd.gsm,
                                        ROUND(COALESCE(pd.size, 0) * 0.0254, 2) as cw_mtr, pd.mr_cat_item_id as item_id")
                                    // ->groupBy('pd.order_id','pd.clr_id')
                                    ->orderBy('o.order_delivery_date', 'asc')
                                    // ->orderByRaw('SUM(pd.pi_qty) asc')
                                    ->get();
                       

                                if (collect($orders)->where('clr_id', 0)->count() > 0) {
                                    $pi_size_clr_order =  DB::table('mbm_store_inventory.direct_gate_in_child as dgi')
                                        ->leftJoin('cm_pi_master as pi', 'dgi.pi_id', 'pi.id')
                                        ->leftJoin('cm_pi_details as pd', 'pi.id', 'pd.pi_id')
                                        ->leftJoin('cm_pi_size_details as cs', 'pd.id', 'cs.cm_pi_details_id')
                                        ->leftJoin('mr_order_entry as o', 'pd.order_id', 'o.order_id')
                                        ->where('dgi.gate_in_id', $request->gi_id)
                                        ->where('pd.mr_cat_item_mcat_id', 1)
                                        ->selectRaw("pd.id,dgi.pi_id,pd.order_id,o.order_code,o.order_delivery_date,cs.clr_id,cs.pi_qty as import_qty,cs.pi_qty,cs.pi_unit_consumption as pi_consumption,CONCAT_WS('_',dgi.pi_id,pd.order_id,cs.clr_id) as order_color,
                                        CASE WHEN pd.uom = 3 THEN 'Mtr' WHEN pd.uom = 6 THEN 'Yds' WHEN pd.uom = 11 THEN 'Kg' END as uom_name,pd.mr_order_bom_costing_booking_id as bom_id,
                                        CASE WHEN pd.uom = 3 THEN ROUND(pd.pi_qty * 1.09361, 2) WHEN pd.uom = 6 THEN pd.pi_qty WHEN pd.uom = 11 THEN ROUND(((pd.pi_qty * 1000)/pd.gsm) * (1/(COALESCE(pd.size, 0) * 0.0254)) * 1.196, 2) END as pi_qty_in_yds,
                                        pd.size,
                                        pd.gsm,
                                        ROUND(COALESCE(pd.size, 0) * 0.0254, 2) as cw_mtr, pd.mr_cat_item_id as item_id")
                                        // ->groupBy('pd.order_id','cs.clr_id')
                                        ->get()->groupBy('id');

                                    // dd($pi_size_clr_order);

                                    if (count($pi_size_clr_order) > 0) {
                                        foreach ($orders as $pi_order) {
                                            if ($pi_order->clr_id == 0) {
                                                if (isset($pi_size_clr_order[$pi_order->id])) {
                                                    foreach ($pi_size_clr_order[$pi_order->id] as $size_clr) {
                                                        $pi_wise_order_color = collect($pi_wise_order_color)->merge([$size_clr]);
                                                    }
                                                }
                                            } else {
                                                $pi_wise_order_color = collect($pi_wise_order_color)->merge([$pi_order]);
                                            }
                                        }
                                    }
                                } else {
                                    $pi_wise_order_color = collect($pi_wise_order_color)->merge($orders);
                                }
                            }

                            // dd($pi_wise_order_color);
                            $order_store_received = DB::table('mbm_store_inventory.fabric_color_rolls')
                                ->whereIn('gi_order_id', collect($pi_wise_order_color)->pluck('order_id')->unique()->all())
                                ->whereIn('gi_pi_id', collect($pi_wise_order_color)->pluck('pi_id')->unique()->all())
                                ->whereIn('roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_REPLACE])
                                ->selectRaw("gi_pi_id,gi_order_id,gi_clr_id,SUM(inv_yds) as received_qty,CONCAT_WS('_',gi_pi_id,gi_order_id,gi_clr_id) as order_color")
                                ->groupBy('gi_pi_id', 'gi_order_id', 'gi_clr_id')
                                ->get()
                                ->keyBy('order_color');
                            $ordIds = collect($pi_wise_order_color)->pluck('order_id')->unique()->all();
                            $orderRef = DB::table('mr_order_ref_liability')
                                ->select('order_id', 'qty', 'meta_data', 'master_order_id')
                                ->whereIn('master_order_id', $ordIds)
                                ->whereIn('order_id', $ordIds)
                                ->get()
                                ->groupBy('order_id');
                            // dd($pi_wise_order_color, $orderRef);
                            // $piId = null;
                            $orderData = collect($pi_wise_order_color)->groupBy('order_color')->map(function ($q) use ($order_store_received,$orderRef, &$piId) {
                                $oc = collect($q)->first();
                                $piQty = collect($q)->sum('pi_qty');
                                $addOrd = [];
                                if(count($orderRef) > 0 && isset($orderRef[$oc->order_id])){
                                    $ordData = $orderRef[$oc->order_id];
                                    foreach ($ordData as $ordkey => $mulOrd) {
                                        $metaData = json_decode($mulOrd->meta_data);
                                        $clrData = collect($metaData)->where('clr_id', $oc->clr_id)->all();
                                        if(count($clrData) > 0){
                                            foreach ($clrData as $key => $value) {
                                                $addPiQty = (int)($value->clr_qty*collect($q)->avg('pi_consumption'))??0;
                                                $addOrd[] = (object)[
                                                    'order_code' => $value->order_code,
                                                    'order_id' => $value->order_id,
                                                    'clr_id' => $value->clr_id,
                                                    'bom_id' => $oc->bom_id,
                                                    'pi_qty' => $addPiQty,
                                                    'import_qty' => $addPiQty,
                                                ];

                                                $piQty -= $addPiQty;
                                            }
                                        }
                                    }
                                }
                                // dd($q);

                                $ord_clr = (object)[];
                                // $piId =
                                $ord_clr->pi_id = $oc->pi_id;
                                $ord_clr->order_id = $oc->order_id;
                                $ord_clr->bom_id = $oc->bom_id;
                                $ord_clr->clr_id = $oc->clr_id;
                                $ord_clr->order_color = $oc->order_color;
                                $ord_clr->delivery_date = $oc->order_delivery_date;
                                $ord_clr->pi_qty = $piQty;// collect($q)->sum('pi_qty');
                                $ord_clr->import_qty = $piQty;// collect($q)->sum('import_qty');
                                $ord_clr->received_qty = isset($order_store_received[$ord_clr->order_color]) ? $order_store_received[$ord_clr->order_color]->received_qty : 0;
                                $ord_clr->remaining_qty = 0;
                                $ord_clr->pi_qty_in_yds = $q->sum('pi_qty_in_yds');
                                if($ord_clr->pi_qty > 0)
                                {
                                    $ord_clr->remaining_qty = $ord_clr->pi_qty - $ord_clr->received_qty;
                                }elseif($ord_clr->pi_qty_in_yds > 0)
                                {
                                    $ord_clr->remaining_qty = $ord_clr->pi_qty_in_yds - $ord_clr->received_qty;
                                }
                                
                                $ord_clr->item_id = $oc->item_id;
                                $data_ord = [];
                                $data_ord[] = collect($ord_clr)->all();
                                if(count($addOrd) > 0){
                                    foreach ($addOrd as $key => $ord) {
                                        $add_ord_clr = (object)[];
                                        $add_ord_clr->pi_id = $oc->pi_id;
                                        $add_ord_clr->order_id = $ord->order_id;
                                        $add_ord_clr->bom_id = $ord->bom_id;
                                        $add_ord_clr->clr_id = $ord->clr_id;
                                        $add_ord_clr->order_color = $oc->order_color;
                                        $add_ord_clr->delivery_date = $oc->order_delivery_date;
                                        $add_ord_clr->pi_qty = $ord->pi_qty;
                                        $add_ord_clr->import_qty = $ord->import_qty;
                                        $add_ord_clr->received_qty = 0;
                                        $add_ord_clr->remaining_qty = $add_ord_clr->pi_qty - $add_ord_clr->received_qty;
                                        $data_ord[] = collect($add_ord_clr)->all();
                                    }
                                }
                             
                                return collect($data_ord)->all();
                                // return collect($ord_clr)->all();
                            })->flatten(1)
                                ->where('remaining_qty', '>', 0)
                                ->whereIn('clr_id', collect($color_pi_clr)->pluck('clr_id')->unique()->all())
                                ->values()
                                ->sortBy('remaining_qty')
                                ->sortBy('delivery_date')
                                ->all();
                          
                            if(is_array($orderData)){
                                $orderData = array_values($orderData);
                            }
                            if(count($pi_wise_order_color) > 0) {
                                $fallBackItemId = collect($pi_wise_order_color)->pluck('item_id')->first()??$fallBackItemId;
                                $piWiseItem = collect($pi_wise_order_color)->pluck('item_id', 'pi_id');
                            }

                            // $clrOrderData = isset($orderData[])
                            if (collect($orderData)->sum('remaining_qty') > 0) {
                                // $piInfo = DB::table('cm_pi_details')->select('uom', 'gsm')->where('pi_id', $piId)->first();
                                // if ($piInfo->uom == 3) { // Meter
                                //     if (((collect($orderData)->sum('remaining_qty')+100) * 1.09361) < collect($value['rolls'])->sum('inv_yds')) {
                                //         $data['status'] = 'error';
                                //         $data['message'] = $value['clr_name']." total challan receivable qty ".collect($orderData)->sum('remaining_qty') * 1.09361." is less then total roll qty ".collect($value['rolls'])->sum('inv_yds');

                                //         return response()->json($data);
                                //     }
                                // } else if ($piInfo->uom == 11) { // KG
                                //     $gsm = request()->gsm??$piInfo->gsm;
                                //     $mtr = collect($value['rolls'])->sum('inv_width') * 1.09361;

                                //     (collect($orderData)->sum('remaining_qty') * 1000) / ($gsm * $mtr);
                                // } else {
                                // dd(collect($orderData)->sum('pi_qty_in_yds'), collect($orderData)->sum('remaining_qty'), collect($value['rolls'])->sum('inv_yds'));
                                // if (!auth()->user()->hasAnyRole(['Store Pro User', 'Super Admin'])) {
                                    // if ((collect($orderData)->sum('remaining_qty') + 100) < collect($value['rolls'])->sum('inv_yds')) {
                                    if ((collect($orderData)->sum('pi_qty_in_yds') + 100) < collect($value['rolls'])->sum('inv_yds')) {
                                        $data['status'] = 'error';
                                        $data['message'] = $value['clr_name'] . " total challan receivable qty " . collect($orderData)->sum('pi_qty_in_yds') . " yds which is less then total roll qty " . collect($value['rolls'])->sum('inv_yds') . " yds";
                                        return response()->json($data);
                                    }
                                // }

                                // }


                            }
                            $currentIndex = array_key_first($orderData);
                            $lastIndex = array_key_last($orderData);
                            // dd($currentIndex,$lastIndex,$orderData);
                        }
                        
                        $supplier_rolls[$color->id] = [];
                        $color_keys[] = $key;
                        $count_color++;
                        $color_new_rolls = array_merge($color_new_rolls,  collect($value['rolls'])->pluck('id')->filter()->all());
                        $chunk = collect($value['rolls'])->chunk(50);
                        // dd($chunk);
                        $rollId = [];
                        foreach ($chunk as $n) {
                            foreach (collect($n)->toArray() as $rollInfo) {

                                if (!in_array($rollInfo['sup_roll_no'] . '_' . $rollInfo['inv_yds'], $supplier_rolls[$color->id])) {
                                    $item_name = $gi_pi_id = $gi_order_id = $gi_clr_id = $bom_id = null;
                                    $item_name = $itemId;
                                    // dd($item_name);
                                    if ($request->type == 1) {
                                        // dd($lastIndex >= $currentIndex, (float)$orderData[$currentIndex]['remaining_qty'] < (float)$rollInfo['inv_yds']);
                                        // dump($currentIndex);
                                        // if ($currentIndex - 1 <= count($orderData))
                                        if (isset($orderData[$currentIndex])) {
                                            if ($lastIndex >= $currentIndex && (float)$orderData[$currentIndex]['remaining_qty'] < (float)$rollInfo['inv_yds']) {
                                                $currentIndex++;
                                            }
                                            if (isset($orderData[$currentIndex])) {
                                                if ($orderData[$currentIndex]['remaining_qty'] >= $rollInfo['inv_yds']) {
                                                    $orderData[$currentIndex]['remaining_qty'] -= $rollInfo['inv_yds'];
                                                    $gi_pi_id =  $orderData[$currentIndex]['pi_id'];
                                                    $gi_order_id =  $orderData[$currentIndex]['order_id'];
                                                    $gi_clr_id =  $orderData[$currentIndex]['clr_id'];
                                                    $item_name = $orderData[$currentIndex]['item_id']??null;
                                                    $bom_id = $orderData[$currentIndex]['bom_id']??null;
                                                }
                                            }
                                            if ($gi_order_id === null && isset($orderData[$lastIndex])) {
                                                $gi_pi_id = $orderData[$lastIndex]['pi_id'];
                                                $gi_order_id = $orderData[$lastIndex]['order_id'];
                                                $gi_clr_id = $orderData[$lastIndex]['clr_id'];
                                                $item_name = $orderData[$lastIndex]['item_id']??null;
                                                $bom_id = $orderData[$lastIndex]['bom_id']??null;
                                            }
                                        } else {
                                            if ($gi_order_id === null && isset($orderData[$lastIndex])) {
                                                $gi_pi_id = $orderData[$lastIndex]['pi_id'];
                                                $gi_order_id = $orderData[$lastIndex]['order_id'];
                                                $gi_clr_id = $orderData[$lastIndex]['clr_id'];
                                                $item_name = $orderData[$lastIndex]['item_id']??null;
                                                $bom_id = $orderData[$lastIndex]['bom_id']??null;
                                            }
                                        }
                                        if($item_name == null) {
                                            if(isset($piWiseItem[$gi_pi_id])) {
                                                $item_name = $piWiseItem[$gi_pi_id];
                                                $fallBackItemId = $item_name;
                                            } else{
                                                $item_name = $fallBackItemId;
                                            }
                                        }
                                    }
                                    // dd($rollInfo, $gi_order_id, $item_name, $fallBackItemId);
                                    // dd($gi_pi_id,$gi_order_id,$gi_clr_id);
                                    if (isset($rollInfo['id']) && !empty($rollInfo['id'])) {
                                        $roll = FabricColorRoll::findOrFail($rollInfo['id']);
                                        // dd($roll);
                                        $_itemId = $item_name??$fallBackItemId;
                                        $rollId [] = $roll;
                                        if (empty($roll->order_id) && empty($roll->shrinkage_group) && empty($roll->shade)) {
                                            // dump(collect($rollInfo)->only(['cutable_width', 'inv_mtr', 'inv_width', 'inv_yds', 'lot_no', 'sup_roll_no']), [
                                            //     'art_id' => $value['art_id'],
                                            //     'aw_clr_id' =>  $color->pm_clr_id,
                                            //     'aw_clr_name' => $color->pm_clr_name,
                                            //     'aw_clr_addt_name' => $color->pm_clr_addt_name,
                                            //     'aw_clr_code' => $color->pm_clr_code,
                                            //     'inspection_result_id' => $inspection_result[$gateIn->receiver_unit_id][$color->pm_clr_id . '_' . $color->art_id],
                                            //     'gi_pi_id' => $gi_pi_id,
                                            //     'gi_order_id' => $gi_order_id,
                                            //     'gi_clr_id' => $gi_clr_id,
                                            //     'item_id' => $item_name,
                                            // ]);

                                            $_data = [
                                                'art_id' => $value['art_id'],
                                                'aw_clr_id' =>  $color->pm_clr_id,
                                                'aw_clr_name' => $color->pm_clr_name,
                                                'aw_clr_addt_name' => $color->pm_clr_addt_name,
                                                'aw_clr_code' => $color->pm_clr_code,
                                                'inspection_result_id' => $inspection_result[$gateIn->receiver_unit_id][$color->pm_clr_id . '_' . $color->art_id],
                                                'gi_pi_id' => $gi_pi_id,
                                                'gi_order_id' => $gi_order_id,
                                                'gi_clr_id' => $gi_clr_id,
                                                'bom_id' => $bom_id,
                                                'item_id' => $item_name??$fallBackItemId,
                                            ];

                                            if ($request->has('bin_id') && (int)$request->bin_id > 0) {
                                                $_data['bin_id'] = $request->bin_id;
                                                $_data['checked'] = true;
                                                $_data['checked_by'] = auth()->user()->id;
                                                $_data['checked_at'] = Carbon::now();
                                            }

                                            $roll->update(collect($rollInfo)->only(['cutable_width', 'inv_mtr', 'inv_width', 'inv_yds', 'lot_no', 'sup_roll_no'])->merge($_data)->all());
                                        } else if(empty($roll->order_id) && empty($roll->gi_order_id)) {
                                            $_data = [
                                                'gi_pi_id' => $gi_pi_id,
                                                'gi_order_id' => $gi_order_id,
                                                'gi_clr_id' => $gi_clr_id,
                                                'bom_id' => $bom_id,
                                                'item_id' => $item_name??$fallBackItemId
                                            ];
                                            $roll->update(collect($_data)->all());
                                        } else if($roll->item_id != $_itemId) {
                                            $_data = [
                                                'gi_pi_id' => $gi_pi_id,
                                                'bom_id' => $bom_id,
                                                'item_id' => $item_name??$fallBackItemId
                                            ];
                                            $roll->update(collect($_data)->all());
                                        }

                                        if (is_null($roll->warehouse_id)) { // saving warehouse id as gate in if warehouse id is null on roll
                                            $roll->warehouse_id = $gateIn->warehouse_id;

                                            $roll->save();
                                        }
                                    } else {
                                        // dd('else');
                                        $rollMonthYear = date('ym');
                                        $maxUniqueNumber = (int)(FabricColorRoll::query()
                                            ->where('roll_no_year_month', $rollMonthYear)
                                            ->max('roll_no_unique')) + 1;

                                        $newRollNo = $rollMonthYear . str_pad($maxUniqueNumber, 7, 00, STR_PAD_LEFT);
                                        $_data = [
                                            'gi_id' => $gateIn->id,
                                            'unit_id' => $gateIn->receiver_unit_id,
                                            'fc_id' => $color->id,
                                            'roll_no' => $newRollNo,
                                            'roll_no_year_month' => $rollMonthYear,
                                            'roll_no_unique' => $maxUniqueNumber,
                                            'created_by' => $createdBy,
                                            'art_id' => $color->art_id,
                                            'inspection_result_id' => $inspection_result[$gateIn->receiver_unit_id][$color->pm_clr_id . '_' . $color->art_id],
                                            'aw_clr_id' => $color->pm_clr_id,
                                            'aw_clr_name' => $color->pm_clr_name,
                                            'aw_clr_addt_name' => $color->pm_clr_addt_name,
                                            'aw_clr_code' => $color->pm_clr_code,
                                            'gi_pi_id' => $gi_pi_id,
                                            'gi_order_id' => $gi_order_id,
                                            'gi_clr_id' => $gi_clr_id,
                                            'bom_id' => $bom_id,
                                            'item_id' => $item_name??$fallBackItemId,
                                            'created_at' => Carbon::now(),
                                            'warehouse_id' => $gateIn->warehouse_id,
                                        ];

                                        if ($request->has('bin_id') && (int)$request->bin_id > 0) {
                                            $_data['bin_id'] = $request->bin_id;
                                            $_data['checked'] = true;
                                            $_data['checked_by'] = auth()->user()->id;
                                            $_data['checked_at'] = Carbon::now();
                                        }

                                        $rollData = collect($rollInfo)->only(['cutable_width', 'inv_mtr', 'inv_width', 'inv_yds', 'lot_no', 'sup_roll_no'])->merge($_data)->all();
                                        $dataTest[] = $rollData;
                                        $roll = FabricColorRoll::create($rollData);
                                        $rollId [] = $roll;
                                    }
                                    if ($roll) {
                                        $supplier_rolls[$color->id][] = $roll->sup_roll_no . '_' . $roll->inv_yds;
                                    }
                                }
                            }
                        }
                    }
                }

                // }
                // dd($gateIn->pi_type == 1);
                // dd($rollId);
                if($gateIn->pi_type == 1 && $request->type == 1) {   /// this block only for Used FOC
                    $FOCGatInDataStore = $this->FOCGatInDataStore($request,  $gateIn, $rollId);
                    if($FOCGatInDataStore['type'] == 'error'){
                        DB::rollback();
                        $data['message'] = $FOCGatInDataStore['message'];
                        return response()->json($data);
                    }
                }
                // dd($dataTest);
                if ($count_color == $total_color) {
                    // $color_removed_rolls = array_diff($color_old_rolls,$color_new_rolls);
                    // if(count($color_removed_rolls) > 0)
                    // {
                    //     FabricColorRoll::where('gi_id',$gateIn->id)->whereIn('id',$color_removed_rolls)->delete();
                    // }
                    // if(count($removed_colors) > 0)
                    // {
                    //     FabricColor::where('gi_id',$gateIn->id)->whereIn('id',$removed_colors)->delete();
                    // }
                    // if(count($inspection_result) > 0)
                    // {
                    //     InspectionResult::where('gi_id',$gateIn->id)->whereNotIn('id',call_user_func_array('array_merge', array_values(array_map('array_values', $inspection_result))))->delete();
                    // }
                    $gateIn->update(['package' => $request->package, 'pkg_uom_id' => $request->pkg_uom_id, 'packing_status' => ($request->type == 2 ? 1 : 2), 'color_source' => $request->color_source]);

                    DB::commit();
                    $data['status']  = 'success';
                    $data['message'] = $request->type == 2 ? 'Color rolls data drafted' : 'Color rolls data saved';
                } else {
                    DB::rollback();
                    $data['message'] =  $request->type == 2 ? 'Failed to draft' : 'Failed to save';
                }


        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function FOCGatInDataStore(Request $request, $gateIn = null, $rollId = null)  /// this block only for Used FOC
    {
        $rolls = [];
        // dd($request->colors);
        foreach($request->colors as $color) {
            foreach ($color['rolls'] as $roll) {
                $rolls[] = $roll['roll_no'];
            }
        }
        
        $data['type'] = 'error';
        $input = $request->all();
        $ware_houses = DB::table('mbm_store_inventory.st_warehouse')->select('id', 'name')->get()->keyBy('unit_id');
        $bins = DB::table('mbm_store_inventory.st_bin')->select('name', 'id','warehouse_id')->get()->keyBy('warehouse_id');
        // $rollId = collect($rollId)->pluck('id');
        $rollInfo = FabricColorRoll::whereIn('roll_no',$rolls)->get();
        // dd($rollInfo);

        $gateIn = DB::table('mbm_store_inventory.gate_in')->where('id',collect($rollInfo)->first()['gi_id'])->first();

        $request['ware_house_id'] = isset($ware_houses[$gateIn->unit_id]) ? $ware_houses[$gateIn->unit_id]->id : 1;
        $request['bin_id'] = isset($bins[$request->ware_house_id]) ? $bins[$request->ware_house_id]->id : 1;
        $request['unit_id'] = $gateIn->unit_id ?? 1;


        DB::beginTransaction();
        try {
            if($gateIn->pi_type == 1 && $request->auto_bin){
                $stInvData = [];
                $invInsert = [];
                $invUpdate = [];
                $stockInsertUpdate = [];
                $stockUpdate = [];

                $selectItem = $this->processSelectItems($rollInfo);
                $prev_stock_qty = 0;
                $getPiIds = collect($selectItem)->pluck('gi_pi_id')->unique();
                $piInfo = DB::table('cm_pi_details')
                    ->select('id', 'consumption', 'pi_qty', 'pi_value')
                    ->whereIn('id',$getPiIds)
                    ->get()->keyBy('id');

                $rolls = [];
                if($gateIn->mr_cat_id == '1'){
                    foreach ($selectItem as $key => $row) {
                        $rolls[] = $row['roll_no'];

                        $pi_details_info = $piInfo[$row['gi_pi_id']]??(object)[];
                        $pi_consumption= isset($pi_details_info->consumption) ? $pi_details_info->consumption : 0;
                        $pi_qty = $pi_details_info->pi_qty??0;
                        $pi_value = $pi_details_info->pi_value??0;
                        $unitPrice = 0;
                        if($pi_qty > 0 && $pi_value > 0){
                            $unitPrice = number_format((float)$pi_value/$pi_qty, 2, '.', '');
                        }

                            $prev_stock_qty = 0;
                            // $current_st_inventory['qty']??0;
                            // dd($row);
                            $p = [
                                'inspection_id' => $row['inspection_result_id'],
                                'roll' => $row['roll_no'],
                                'item_inspection_id' => $row['id'],
                                'ware_house_id' => $request->ware_house_id,
                                'bin_id' => $request->bin_id,
                                'gate_in_id' => $row['gi_id'],
                                'gate_in_details_id' => $row['gi_details_id'],
                                'pi_details_id' => $row['cm_pi_details_id'],
                                'unit_price' => $unitPrice,
                                'clr_id' => $row['aw_clr_id'],
                                'art_id' => $row['art_id']??null,
                                'sup_id' => $gateIn->mr_supplier_id,
                                'style_id' => $row['stl_id'],
                                'buyer_id' => $gateIn->mr_buyer_b_id,
                                'challan_no' => $gateIn->challan_no, //
                                'order_id' => $row['gi_order_id'] ?? $row['order_id'],
                                'item_id' => $row['item_id'],
                                'uom_id' => $row['uom_id'],
                                'qty' => $row['inv_yds'],
                                'roll_stage' => 1,
                                'stock_qty' => $prev_stock_qty,
                                'remaining_qty' => $row['inv_yds'],
                                'inspection_type' => 'Fabric',
                                'created_by' => auth()->user()->id,
                                'unit_id' => $request->unit_id,
                                'is_shade_approve' => true,
                            ];

                            // dd(DB::table("mbm_store_inventory.st_inventory as s")->where("roll", $p['roll'])->exists());
                            if (!DB::table("mbm_store_inventory.st_inventory as s")->where("roll", $p['roll'])->exists()) {
                                $invInsert[] = $p;
                            }

                            // dd($p);
                            $groupKey = "";
                            if($row['order_id'] && $row['item_id'] && $row['aw_clr_id'] && $row['art_id']){
                                $groupKey = $row['order_id'].'-';
                            } else if($row['gi_order_id'] && $row['item_id'] && $row['aw_clr_id'] && $row['art_id']){
                                $groupKey = $row['gi_order_id'].'-';
                            } else {
                                $groupKey = $request->unit_id.'-';
                            }

                            $groupKey .= $row['item_id'].'-'.$row['aw_clr_id'].'-'.$row['art_id'];

                            $p['groupKey'] = $groupKey;
                            //$request->unit_id.'-'.$row['gi_order_id'] ?? $row['order_id'].'-'.$row['item_id'].'-'.$row['aw_clr_id'].'-'.$row['art_id'];
                            $p['pi_consumption'] = $pi_consumption;
                            $p['garment_qty'] = $row['garments_qty'];
                            $p['order_qty'] = $row['item_order_qty'] ?? 0;
                            $p['bom_id'] = $row['bom_id'] ?? 0;
                            $stInvData[] = $p;


                    }

                    // dd($invInsert);
                    // stock update
                    // dd($stInvData);
                    if(count($stInvData) > 0){
                        $clrWiseStock = collect($stInvData)->groupBy('groupKey', true);
                        // dd($clrWiseStock);
                        $ordId = collect($selectItem)->pluck('order_id')->first();
                        $itemId = collect($selectItem)->pluck('item_id')->first();
                        // $stQuery = StStocks::where('order_id', $ordId)
                        //     ->select('id', 'qty', 'receive_qty', 'garment_qty', 'order_qty',DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 'bom_id', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as unit_item_clr"))
                        //     ->where('item_id', $itemId)
                        //     ->get();
                        $stQuery = StStocks::where('order_id', $ordId)
                            ->select(
                                'id', 
                                'qty', 
                                'receive_qty', 
                                'garment_qty', 
                                'order_qty',
                                DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 
                                'bom_id', 
                                DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), 
                                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as unit_item_clr"))
                            ->where('item_id', $itemId)
                            ->get();

                        // $stItemClr = $stQuery->keyBy(function ($item) {
                        //     return $item->unit_item_clr;
                        // });
                        // dd($clrWiseStock, $stItemClr);
                        $stBomId = $stQuery->groupBy('unit_bom_id', true);

                        // dd($stBomId);
                        $stItemClr = $stQuery->groupBy('unit_item_clr', true);
                        foreach ($clrWiseStock as $key => $value) {
                            $p = $value->first();

                            $st = [];
                            $st['order_id']     = $p['order_id'];
                            $st['item_id']      = $p['item_id'];
                            $st['clr_id']       = $p['clr_id'];
                            $st['art_id']       = $p['art_id']??null;
                            $st['garment_qty']  = $p['garment_qty'];
                            $st['order_qty']    = $p['order_qty'];
                            $st['bom_id']       = $p['bom_id'];
                            $st['pi_consumption'] = $p['pi_consumption'];
                            $st['uom_id']       = $p['uom_id'];
                            $st['bin_id']       = $p['bin_id'];
                            $st['unit_id']      = $p['unit_id'];
                            $st['item_type']    = 1;
                            $st['created_by']   = auth()->user()->id;
                            $st['qty']          = $value->sum('qty')??0;
                            $st['receive_qty']  = $value->sum('qty')??0;
                            // dd($st);

                            // if(isset($stItemClr[$key])){
                            //     $preStock = $stItemClr[$key]->first();
                            //     $stockUpdate[] =
                            //     [
                            //         'data' =>
                            //         [
                            //             'garment_qty' => $st['garment_qty'] > $preStock->garment_qty?$st['garment_qty']:$preStock->garment_qty,
                            //             'order_qty' => $preStock->order_qty == 0 ? $st['order_qty']:$preStock->order_qty,
                            //             'qty' => $preStock->qty+$st['qty'],
                            //             'receive_qty' => $preStock->receive_qty+$st['qty'],
                            //             'bin_id' => $st['bin_id'],
                            //             'bom_id' => $st['bom_id'],
                            //             'unit_id' => $st['unit_id'],
                            //             'updated_by' => auth()->user()->id
                            //         ],
                            //         'keyval' => $preStock->id
                            //     ];
                            // }else{
                                $stockInsertUpdate[] = $st;
                            // }
                        }
                    }
                }
                
                // dd($selectItem);

                // UPDATE fabric_color_rolls
                // SET order_id = gi_order_id
                // WHERE roll_no IN (?, ?, ?)
                // AND order_id IS NULL;
                // DB::enableQueryLog();
                DB::table("mbm_store_inventory.fabric_color_rolls as f")
                    ->whereIn("f.roll_no", $rolls)
                    ->whereNull("f.order_id")
                    ->update(['order_id' => DB::raw('gi_order_id')]);
                // dd(DB::getQueryLog());
                // dd("insert", $stockInsertUpdate, "Update", $stockUpdate);
                // inventory insert
                if(count($invInsert) > 0){
                    $chunk = collect($invInsert)->chunk(70);
                    foreach ($chunk as $key => $n) {
                        // dd($n);
                        DB::table('mbm_store_inventory.st_inventory')->insertOrIgnore(collect($n)->toArray());
                    }
                }
                // inventory update
                if(count($invUpdate) > 0){
                    $chunked = array_chunk($invUpdate, 100);
                    foreach ($chunked as $key => $update) {
                        (new QueryExtra)
                        ->table('mbm_store_inventory.st_inventory')
                        ->whereKey('id')
                        ->bulkup($update);
                    }
                }
                // stock insert or update
                // dd($stockInsertUpdate);
                if(count($stockInsertUpdate) > 0){
                    $chunk = collect($stockInsertUpdate)->chunk(70);
                    foreach ($chunk as $key => $group) {
                        foreach ($group as $n) {
                            $check_data = [
                                'order_id'  => $n['order_id'],
                                'item_id'   => $n['item_id'],
                                'clr_id'    => $n['clr_id'],
                                'art_id'    => $n['art_id'],
                            ];
                            $log = [];
                            $cq_qry = StStocks::where($check_data)->first();
                            if($cq_qry){
                                $log = json_decode($cq_qry->log);
                                $log[] = [
                                    'garment_qty'       => $n['garment_qty'],
                                    'order_qty'         => $n['order_qty'],
                                    'qty'               => $n['qty'],
                                    'receive_qty'       => $n['qty'],
                                ];
                            }
                            $other_data = [
                                'bom_id'            => $n['bom_id'],
                                'pi_consumption'    => $n['pi_consumption'],
                                'uom_id'            => $n['uom_id']??6,
                                'bin_id'            => $n['bin_id'],
                                'unit_id'           => $n['unit_id'],
                                'item_type'         => 1,
                                'garment_qty'       => $n['garment_qty'],
                                'order_qty'         => $n['order_qty'],
                                'qty'               => $n['qty'],
                                'receive_qty'       => $n['qty'],
                                'created_by'        => auth()->user()->id,
                                'updated_by'        => $cq_qry ? auth()->user()->id : NULL,
                                'log'               => json_encode($log)
                            ];
                            $rslt = StStocks::updateOrCreate($check_data, $other_data);
                            if(!$rslt){
                                DB::rollback();
                                $data["message"] = 'Unable to create or update ST Stocks';
                                return $data;
                            }
                        }
                        // DB::table('mbm_store_inventory.st_stocks')->insertOrIgnore(collect($n)->toArray());
                    }
                }

                // stock update
                // if(count($stockUpdate) > 0){
                //     $chunked = array_chunk($stockUpdate, 100);
                //     foreach ($chunked as $key => $update) {
                //         (new QueryExtra)
                //         ->table('mbm_store_inventory.st_stocks')
                //         ->whereKey('id')
                //         ->bulkup($update);
                //     }
                // }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Stock Successfully updated';
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
        }
        return $data;
    }


    public function processSelectItems($selectItem)  /// this block only for Used FOC
    {
        $getPiIds = null_clean_array(collect($selectItem)->pluck('gi_pi_id')->unique()->toArray());

        $item = null_clean_array(collect($selectItem)->pluck('item_id')->unique()->toArray())[0];
        
        $getPi = DB::table('cm_pi_details')
            ->select('id as pi_details_id','mr_cat_item_id','mr_order_bom_costing_booking_id', 'pi_qty', 'pi_value', 'pi_id','uom','mr_supplier_sup_id','foc_item_id','garments_qty')
            ->whereIn('pi_id', $getPiIds)
            ->get()
            ->keyBy('pi_id');

        foreach ($selectItem as $key => $row) {
            $selectItem[$key]['cm_pi_details_id'] = !empty($getPi[$row->gi_pi_id]) ? $getPi[$row->gi_pi_id]->pi_details_id : null;
            $selectItem[$key]['uom_id'] = !empty($getPi[$row->gi_pi_id]) ? $getPi[$row->gi_pi_id]->uom : null;
            $selectItem[$key]['garments_qty'] = !empty($getPi[$row->gi_pi_id]) ? $getPi[$row->gi_pi_id]->garments_qty : null;
            $selectItem[$key]['item_id'] = !empty($getPi[$row->gi_pi_id]) ? $getPi[$row->gi_pi_id]->mr_cat_item_id : $item;
            $selectItem[$key]['sup_id'] = !empty($getPi[$row->gi_pi_id]) ? $getPi[$row->gi_pi_id]->mr_supplier_sup_id : null;
            $selectItem[$key]['bom_id'] = !empty($getPi[$row->gi_pi_id]) ? $getPi[$row->gi_pi_id]->mr_order_bom_costing_booking_id : null;
        }

        return $selectItem;
    }


    public function head_cut_roll_data_update(Request $request)
    {
        $headcutService = new HeadcutService();
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $counter = 0;
            $colors = $request->all();

            $rollId = [];
            foreach ($colors as $key => $color) {
                $rolls = collect($color['rolls'])->chunk(100);
                foreach ($rolls as $roll) {
                    foreach (collect($roll)->toArray() as $rollInfo) {
                        $result = false; // inintially result is false
                        $rollId [] = $rollInfo;
                        // $result = FabricColorRoll::findOrFail($rollInfo['id'])
                        //     ->update(collect($rollInfo)->only(["cutable_width", "sup_roll_no", "inv_width", "act_width", "inv_yds", "inv_mtr", "lot_no"])->all());

                        $roll = FabricColorRoll::findOrFail($rollInfo['id']);
                        $roll->cutable_width = $rollInfo['cutable_width'];
                        $roll->sup_roll_no = $rollInfo['sup_roll_no'];
                        $roll->inv_width = $rollInfo['inv_width'];
                        $roll->act_width = $rollInfo['act_width'];
                        $roll->inv_yds = $rollInfo['inv_yds'];
                        $roll->inv_mtr = $rollInfo['inv_mtr'];
                        $roll->lot_no = $rollInfo['lot_no'];

                        if ($roll->isDirty()) {
                            if ($roll->isDirty('act_width')) { // Headcut 
                                // $headcutService->
                                $roll->is_headcut = true;
                                $roll->headcut_date = Carbon::now();
                                // an virtual column will be populated based on headcut_date named time_slot
                                $roll->headcut_by = auth()->user()->id;
                                $roll->headcut_table = $headcutService->getTableId();
                            }

                            $result = $roll->save();
                        }
                        
                        if ($result) {
                            $counter++;
                        }
                    }
                }
            }
            // if($gateIn->pi_type == 1){
                // $this->FOCGatInDataStore($request,  $colors, $rollId);
            // }
            if ($counter > 0) {
                $data['status'] = 'success';
                $data['message'] = 'Data Has Been Updated Successfully';
            } else {
                $data['message'] = 'Failed To Update!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }


    public function export_head_cut($gi_id, $clr_id)
    {
        $units = unit_by_id();

        $rolls_data = DB::table('mbm_store_inventory.fabric_color_rolls as sti')
            ->join('mbm_store_inventory.fabric_colors as im', 'sti.fc_id', 'im.id')
            ->join('mbm_store_inventory.gate_in as gi', 'im.gi_id', 'gi.id')
            ->leftJoin('mbmcomm.import_master as imp', 'gi.import_master_id', 'imp.id')
            ->leftJoin('mbmcomm.btb_master as btb', 'imp.btb_master_id', 'btb.id')
            ->leftJoin('cm_file as fl', 'btb.file_id', 'fl.id')
            ->leftJoin('mr_supplier as sup', 'btb.mr_supplier_id', 'sup.sup_id')
            ->leftJoin('mr_style as s', 'sti.stl_id', 's.stl_id')
            ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', 'byr.b_id')
            ->where('sti.gi_id', $gi_id)
            ->where('im.id', $clr_id)
            ->whereIn('sti.unit_id', auth()->user()->unit_permissions())
            ->select(
                'sti.*',
                'im.gi_id',
                'fl.file_no',
                'byr.b_name',
                'sup.sup_name',
                'gi.inv_no',
                'gi.package',
                'gi.receive_date',
                's.stl_no',
                DB::raw("CASE WHEN im.pm_clr_addt_name IS NOT NULL THEN CONCAT(im.pm_clr_name, ' (', im.pm_clr_addt_name, ')') ELSE im.pm_clr_name END as clr_group_name")
            )
            ->orderBy('sti.id', 'asc')->get()->map(function ($roll) use ($units) {
                $roll->unit = $units[$roll->unit_id]['hr_unit_short_name'];

                return $roll;
            });

        $filename = $rolls_data->first()->package . '-pkg-' . $rolls_data->first()->clr_group_name . '-roll-' . $rolls_data->count();
        $filename .= '.xlsx';

        return Excel::download(new HeadCut($rolls_data), $filename);
    }

    public function export_head_cut_with_gate_in_code($gateInCode)
    {
        try {
            $units = unit_by_id();
            // dd($gateInCode, auth()->user()->unit_permissions());

            $rolls_data = DB::table('mbm_store_inventory.fabric_color_rolls as sti')
                ->join('mbm_store_inventory.fabric_colors as im', 'sti.fc_id', 'im.id')
                ->join('mbm_store_inventory.gate_in as gi', 'im.gi_id', 'gi.id')
                ->leftJoin('mbmcomm.import_master as imp', 'gi.import_master_id', 'imp.id')
                ->leftJoin('mbmcomm.btb_master as btb', 'imp.btb_master_id', 'btb.id')
                ->leftJoin('cm_file as fl', 'btb.file_id', 'fl.id')
                ->leftJoin('mr_supplier as sup', 'gi.mr_supplier_id', 'sup.sup_id')
                ->leftJoin('mr_style as s', 'sti.stl_id', 's.stl_id')
                ->leftJoin('mr_article as art', 'art.id', 'sti.art_id')
                ->leftJoin('cm_pi_master as pi', 'sti.gi_pi_id', 'pi.id')
                ->leftJoin('mr_buyer as byr', 'pi.mr_buyer_b_id', 'byr.b_id')
                ->leftJoin('mbm_store_inventory.st_bin as b', 'b.id', 'sti.bin_id')
                ->leftJoin('mbm_store_inventory.st_warehouse as w', 'w.id', 'b.warehouse_id')
                ->where('gi.gate_in_code', $gateInCode)
                ->whereIn('sti.unit_id', auth()->user()->unit_permissions())
                // ->where('im.id', $clr_id)
                ->select(
                    'sti.*',
                    'im.gi_id',
                    'fl.file_no',
                    'byr.b_name',
                    'sup.sup_name',
                    'gi.mr_supplier_id',
                    'gi.inv_no',
                    'gi.package',
                    'gi.challan_no',
                    'gi.receive_date',
                    's.stl_no',
                    'art.art_name',
                    DB::raw("CASE WHEN im.pm_clr_addt_name IS NOT NULL THEN CONCAT(im.pm_clr_name, ' (', im.pm_clr_addt_name, ')') ELSE im.pm_clr_name END as clr_group_name"),
                    'b.name as bin',
                    'w.name as warehouse'
                )
                ->orderBy('sti.id', 'asc')->get()->map(function ($roll) use ($units) {
                    $roll->unit = $units[$roll->unit_id]['hr_unit_short_name'];
                    $roll->unit_full_name = $units[$roll->unit_id]['hr_unit_name'];

                    return $roll;
                })->groupBy('aw_clr_code');

            if ($rolls_data->count() == 0) {
                throw new UserDisplayableException('Roll Not found');
            }

            $filename = $rolls_data->first()->first()->package . '-pkg-' . preg_replace('/[\/\\\\&$@#,.]/', '', $rolls_data->first()->first()->challan_no) . '-head-cut';
            $filename .= '.xlsx';
            $unitName = optional(optional($rolls_data->first())->first())->unit_full_name;
            // dd($unitName);

            // $unitName = $rolls_data->first()->first()->unit_full_name;?
            // dd($rolls_data[0][0]);
            if (request()->has('format') && (int)request()->format == 1) {
                return Excel::download(new HeadCutGateInWiseMBMFormat($rolls_data, $unitName), $filename);
            }

            // dd($rolls_data);
            return Excel::download(new HeadCutGateInWise($rolls_data), $filename);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
            // throw new UserDisplayableException($e->getMessage());
        }
        
    }

    public function packingDraft(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            // $checkBin = DB::table('mbm_store_inventory.st_inventory')
            //     ->where('gate_in_id', $request->id)
            //     ->exists();
            // if($checkBin){
            //     $data['message'] = 'This challan already bin';
            //     return $data;
            // }
            $gi_update =  DB::table('mbm_store_inventory.gate_in')
                ->where('id', $request->id)
                ->update(['packing_status' => 1]);
            // $roll_update = FabricColorRoll::whereIn('id', $request->rolls)->update(['gi_order_id' => null, 'gi_clr_id' => null]);
            if ($gi_update) {
                DB::commit();
                $data['type'] = 'success';
                $data['message'] = 'Successfully updated';
            } else {
                DB::rollBack();
                $data['message'] = 'Failed';
            }
        } catch (Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function fabric_grn(int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $created_by = auth()->user()->id;
            $created_at = date('Y-m-d H:i:s');
            $default_coa = accountDefaultSettings();
            $gateIn = DB::table('mbm_store_inventory.gate_in as g')
            ->join('mr_supplier as s','g.mr_supplier_id','s.sup_id')
            ->selectRaw("g.id,g.challan_no,g.receiver_unit_id as unit_id,g.import_master_id,g.receive_date,g.package,g.pkg_uom_id, s.sup_name")
            ->where('g.id',$id)
            ->where('g.grn_status','<>',1)
            ->first();

            if(!$gateIn)
            {
                $data['message'] = 'Challan not found';
                return response()->json($data);
            }

            $cost_center = $this->financeService->cost_center_by_unit_dept($gateIn->unit_id,62);//62=Store Department
            $item_data = [];
            $gate_in_grn_data = [];
            $exchangeRateId = null;
            if($gateIn->import_master_id)
            {
                $import_data = DB::table('mbmcomm.import_master as m')
                ->leftJoin('mbmcomm.btb_master as b','m.btb_master_id','b.id')
                ->leftJoin('mbmcomm.cm_bank_acceptance_imp as i','m.cm_bank_acpt_id','i.id')
                ->where('m.id',$gateIn->import_master_id)
                ->selectRaw("m.id,m.transp_doc_no1 as bl_no,b.lc_number,m.delivery,m.transp_doc_date as bl_date,m.acceptance_amount,i.acceptance_comm,m.btb_master_id,m.cm_bank_acpt_id")
                ->first();
                //Fetch Exchange Rate Data From Acceptance Journal
                $acceptanceJournal = Entry::with('exchangeRate')->where('subject_id',$import_data->cm_bank_acpt_id)->where('subject_type','git_bank_acceptane_imp')->orderBy('id')->first();
                $exchangeRateId   = $acceptanceJournal->exchange_rate_id;
                $exchangeRate = collect(json_decode($acceptanceJournal->exchangeRate->rates))->all()[2]->selling_rate;

                //Fetch PI Item Wise Data
                $import_child_pi = DB::table('mbmcomm.import_child as ic')
                ->join('mbmcomm.import_child_pi as icp','icp.import_child_id','ic.id')
                ->join('mr_cat_item as mci','icp.mr_cat_item_id','mci.id')
                ->join('cm_pi_details as cpd','icp.cm_pi_details_id','cpd.id')
                ->where('ic.import_id',$gateIn->import_master_id)
                ->where('icp.qty','>',0)
                ->select('icp.imp_value','icp.qty','icp.cm_pi_details_id','icp.mr_cat_item_id','cpd.order_id','cpd.mr_order_bom_costing_booking_id','cpd.bom_type',
                'icp.cm_pi_master_id','icp.mr_cat_item_mcat_id','mci.inventory_account_id','cpd.consumption',DB::raw("(CASE
                WHEN icp.mr_cat_item_mcat_id = 1 THEN 'cutting'
                WHEN icp.mr_cat_item_mcat_id = 2 THEN 'sewing'
                WHEN icp.mr_cat_item_mcat_id = 3 THEN 'finishing'
                WHEN icp.mr_cat_item_mcat_id = 4 THEN 'machine'
                WHEN icp.mr_cat_item_mcat_id = 5 THEN 'chemical'
                WHEN icp.mr_cat_item_mcat_id = 6 THEN 'stone' END) as issue_opr
                  "))
                ->get();

                //Item Inventory Chart Of Account
                $inventory_acc_ids = $import_child_pi->pluck('inventory_account_id')->unique()->all();
                $inventory_coa = DB::table('pms.chart_of_accounts')->where('id',$inventory_acc_ids)->pluck('name','id')->toArray();

                //Fetch LC Charge Data
                $pi_ids = $import_child_pi->pluck('cm_pi_master_id')->unique()->all();
                $lc_charges = DB::table('mbmcomm.btb_child_pi as bcp')
                ->join('mbmcomm.btb_child as bc','bcp.btb_child_id','bc.id')
                ->whereIn('bcp.cm_pi_master_id',$pi_ids)
                ->where('bcp.btb_master_id',$import_data->btb_master_id)
                ->groupBy('bcp.btb_child_id')
                ->pluck('lc_charge','bcp.btb_child_id')
                ->toArray();

                $total_insurance_charge = DB::table('mbmcomm.btb_child_insurance')->whereIn('btb_child_id',array_keys($lc_charges))->sum('insurance_charge');//Total Insurance Charges For The Consignment
                $total_lc_charge = array_sum(array_values($lc_charges));//Total LC Charges For The Consignment
                $consignment_amount = $import_data->acceptance_amount??0;
                $acceptance_commission = $import_data->acceptance_comm??0;

                $items = $this->fabric_category_and_pi_details_wise_data($import_child_pi);

                $debitSum = $creditSum=0;
                foreach ($items as $item) {
                    foreach ($item->pi_items as $pi_item) {
                        $pi_item_value = number_format($pi_item->value * $exchangeRate,2,'.','');
                        list($pi_lc_charge,$pi_insurance_charge,$pi_accpt_commission)  = [0,0,0];
                        if($consignment_amount > 0)
                        {

                            $pi_lc_charge = number_format(($total_lc_charge/$consignment_amount) * $pi_item_value,2,'.','');
                            $pi_insurance_charge = number_format(($total_insurance_charge/$consignment_amount) * $pi_item_value,2,'.','');
                            $pi_accpt_commission = number_format(($acceptance_commission/$consignment_amount) * $pi_item_value,2,'.','');
                        }

                        $pi_item_total_amount = number_format($pi_item_value + $pi_lc_charge + $pi_insurance_charge + $pi_accpt_commission,2,'.','');
                        $per_unit_price = number_format($pi_item_total_amount/$pi_item->qty,3,'.','');
                        $gate_in_grn_data[] = collect($pi_item)->merge([
                            'gi_id' => $id,
                            'amount_bdt' => $pi_item_total_amount,
                            'charges' => json_encode(compact('pi_item_value','pi_lc_charge','pi_insurance_charge','pi_accpt_commission')),
                            'consignment_value' => $consignment_amount,
                            'unit_price' => number_format($pi_item_total_amount/$pi_item->qty,3,'.',''),
                            'exc_rate' => $exchangeRate,
                            'consumption' => $pi_item->consumption,
                            'created_by' => $created_by,
                            'created_at' => $created_at,
                            ])->all();
                    }

                    $product_value = number_format($item->value * $exchangeRate,2,'.','');

                    $json_details = [];
                    $json_details[] = ['key'=> 'CHALLAN NO.','value'=> $gateIn->challan_no];
                    $json_details[] = ['key'=> 'B/L NO.','value'=> $import_data->bl_no];
                    $json_details[] = ['key'=> 'L/C NO.','value'=> $import_data->lc_number];
                    $provision_charge_items = [];

                    if($product_value > 0)
                    {
                        $json_details[] = ['key'=> 'PRODUCT VALUE','value'=> 'BDT '.$product_value];
                        array_push($provision_charge_items, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['git_material_acc_id'],
                            'debit' => 0,
                            'credit' => $product_value,
                            'narration' => "GRN :: GIT Material Value Credit",
                            'type' => 'store_grn',
                            'source' => $import_data->id
                        ]);
                        $creditSum += $product_value;
                    }
                    $total_bank_charge = ($total_lc_charge ?? 0) + ($acceptance_commission ?? 0);
                    if($total_bank_charge > 0)
                    {
                        $json_details[] = ['key'=> 'L/C CHARGE','value'=> 'BDT '.$total_lc_charge ?? 0];
                        $json_details[] = ['key'=> 'ACCEPTANCE COMMISSION','value'=> 'BDT '.$acceptance_commission ?? 0];
                        array_push($provision_charge_items, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['lc_com_cha_acc_id'],
                            'debit' => 0,
                            'credit' => $total_bank_charge,
                            'narration' => "GRN :: L/C Commission & Charges Credit",
                            'type' => 'store_grn',
                            'source' => $import_data->id
                        ]);
                        $creditSum += $total_bank_charge;
                    }
                    if($total_insurance_charge > 0)
                    {
                        $json_details[] = ['key'=> 'INSURANCE CHARGE','value'=> 'BDT '.$total_insurance_charge];
                        array_push($provision_charge_items, [
                            'cost_centre_id' => $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['git_ins_pre_acc_id'],
                            'debit' => 0,
                            'credit' => $total_insurance_charge,
                            'narration' => "GRN :: Insurance Premium (Import) Credit",
                            'type' => 'store_grn',
                            'source' => $import_data->id
                        ]);
                        $creditSum += $total_insurance_charge;
                    }


                    $total_amount =  $product_value + $total_bank_charge + $total_insurance_charge;

                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $item->inventory_account_id,
                        'debit' => $total_amount,
                        'credit' => 0,
                        'narration' => 'GRN :: Inventory Debit',
                        'type' => 'store_grn',
                        'source' => $import_data->id
                    ]);
                    $debitSum += $total_amount;

                    $item_data = array_merge($item_data,$provision_charge_items);

                    $json_details[] =  ['key'=> 'TOTAL AMOUNT','value'=> $total_amount];
                    $json_details[] =  ['key'=> 'GRN','value'=> 'YES'];

                    $json_data = (object)[
                        'source_point' => 'GRN AT STORE',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $id,
                        'subject_type' => 'grn_at_store',
                    ];
                }

                if(number_format($debitSum,2,'.','') != number_format($creditSum,2,'.',''))
                {
                    $data['message'] = 'Journal debit and credit mismatch';
                    return response()->json($data);
                }


            }else{
                $exchange_rate    = $this->financeService->current_exchange_rate('USD',$gateIn->receive_date);
                $exchangeRateId = $exchange_rate->id;
                $exchangeRate = $exchange_rate->selling_rate;
                $pi_ids = DB::table('mbm_store_inventory.direct_gate_in_child')->where('gate_in_id',$id)->distinct()->pluck('pi_id')->toArray();
                $pi_details = DB::table('cm_pi_details as cpd')
                 ->join('mr_cat_item as mci','cpd.mr_cat_item_id','mci.id')
                ->whereIn('cpd.pi_id',$pi_ids)
                ->selectRaw("SUM(cpd.pi_value) as imp_value,SUM(cpd.pi_qty) as qty,cpd.mr_cat_item_id,cpd.order_id,cpd.id as cm_pi_details_id,cpd.pi_id as cm_pi_master_id,
                cpd.mr_order_bom_costing_booking_id,cpd.bom_type,cpd.mr_cat_item_mcat_id,mci.inventory_account_id,cpd.consumption,(CASE
                WHEN cpd.mr_cat_item_mcat_id = 1 THEN 'cutting'
                WHEN cpd.mr_cat_item_mcat_id = 2 THEN 'sewing'
                WHEN cpd.mr_cat_item_mcat_id = 3 THEN 'finishing'
                WHEN cpd.mr_cat_item_mcat_id = 4 THEN 'machine'
                WHEN cpd.mr_cat_item_mcat_id = 5 THEN 'chemical'
                WHEN cpd.mr_cat_item_mcat_id = 6 THEN 'stone' END) as issue_opr")
                ->groupBy('cpd.mr_cat_item_id','cpd.mr_order_bom_costing_booking_id')
                ->get();

                $inventory_acc_ids = $pi_details->pluck('inventory_account_id')->unique()->all();
                $inventory_coa = DB::table('pms.chart_of_accounts')->where('id',$inventory_acc_ids)->pluck('name','id')->toArray();

                $items = $this->fabric_category_and_pi_details_wise_data($pi_details);

                foreach ($items as $item) {
                    $product_value = number_format($item->value * $exchangeRate,2,'.','');
                    foreach ($item->pi_items as $pi_item) {

                        $pi_item_value = number_format($pi_item->value * $exchangeRate,2,'.','');

                        list($pi_lc_charge,$pi_insurance_charge,$pi_accpt_commission)  = [0,0,0];

                        $pi_item_total_amount = number_format($pi_item_value + $pi_lc_charge + $pi_insurance_charge + $pi_accpt_commission,2,'.','');
                        $per_unit_price = number_format($pi_item_total_amount/$pi_item->qty,3,'.','');
                        $gate_in_grn_data[] = collect($pi_item)->merge([
                            'gi_id' => $id,
                            'amount_bdt' => $pi_item_total_amount,
                            'charges' => json_encode(compact('pi_item_value','pi_lc_charge','pi_insurance_charge','pi_accpt_commission')),
                            'consignment_value' => $product_value,
                            'unit_price' => number_format($pi_item_total_amount/$pi_item->qty,3,'.',''),
                            'exc_rate' => $exchangeRate,
                            'consumption' => $pi_item->consumption,
                            'created_by' => $created_by,
                            'created_at' => $created_at,
                            ])->all();
                    }

                    $json_details = [];
                    $json_details[] = ['key'=> 'CHALLAN NO.','value'=> $gateIn->challan_no];
                    $provision_charge_items = [];

                    if($product_value == 0)
                    {
                        $data['message'] = 'Journal debit and credit mismatch';
                        return response()->json($data);
                    }
                    $json_details[] = ['key'=> 'PRODUCT VALUE','value'=> 'BDT '.$product_value];
                    array_push($provision_charge_items, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $default_coa['git_material_acc_id'],
                        'debit' => 0,
                        'credit' => $product_value,
                        'narration' => "GRN :: GIT Material Value Credit",
                        'type' => 'store_grn',
                        'source' => $id
                    ]);
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $item->inventory_account_id,
                        'debit' => $product_value,
                        'credit' => 0,
                        'narration' => 'GRN :: Inventory Debit',
                        'type' => 'store_grn',
                        'source' => $id
                    ]);

                    $item_data = array_merge($item_data,$provision_charge_items);

                    $json_details[] =  ['key'=> 'TOTAL AMOUNT','value'=> $product_value];
                    $json_details[] =  ['key'=> 'GRN','value'=> 'YES'];

                    $json_data = (object)[
                        'source_point' => 'GRN AT STORE',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $id,
                        'subject_type' => 'grn_at_store',
                    ];

                }

            }

            if(count($gate_in_grn_data) == 0)
            {
                $data['message'] = "GRN item data can't be empty";
                return response()->json($data);
            }

            GateInGrn::insert($gate_in_grn_data);
            $result = $this->financeService->saveLedgerEntries(5, date($gateIn->receive_date,strtotime('Y-m-d H:i:s')), 1, '', 'GRN AT STORE', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
            if($result['success'] == true)
            {
                DB::table('mbm_store_inventory.gate_in')->where('id',$id)->update(['grn_status'=>1]);
                $bom_data = DB::table('mbm_store_inventory.gate_in_grn')->where('gi_id',$id)->selectRaw("(SUM(amount_bdt/qty) * IFNULL(consumption,0)) as price,mr_order_bom_costing_booking_id,issue_opr")->groupBy('mr_order_bom_costing_booking_id')->get();
                foreach ($bom_data as $bom) {
                    DB::table('mr_order_bom_costing_booking')->where('id',$bom->mr_order_bom_costing_booking_id)->update(['issue_price' => $bom->price,'issue_opr' => $bom->issue_opr]);
                }
                $data['status'] = 'success';
                $data['message'] = 'GRN Data Saved Successfully';
            }else{
                $data['message'] = $result['message'];
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    private function fabric_category_and_pi_details_wise_data($data)
    {
        return collect($data)->groupBy('mr_cat_item_mcat_id')->map(function($q){
                    $item = collect($q)->first();
                    return (object)[
                        'cm_pi_master_id' => $item->cm_pi_master_id,
                        'cm_pi_details_id' => $item->cm_pi_details_id,
                        'mr_cat_item_mcat_id' => $item->mr_cat_item_mcat_id,
                        'inventory_account_id' => $item->inventory_account_id,
                        'value' => number_format(collect($q)->sum('imp_value'),2,'.',''),
                        'pi_items' => collect($q)->groupBy('cm_pi_details_id')->map(function($p){
                            $pitem = collect($p)->first();
                            return (object)[
                                'cm_pi_master_id' => $pitem->cm_pi_master_id,
                                'cm_pi_details_id' => $pitem->cm_pi_details_id,
                                'mr_cat_item_mcat_id' => $pitem->mr_cat_item_mcat_id,
                                'inventory_account_id' => $pitem->inventory_account_id,
                                'mr_cat_item_id'       => $pitem->mr_cat_item_id,
                                "order_id"=> $pitem->order_id,
                                "mr_order_bom_costing_booking_id"=>$pitem->mr_order_bom_costing_booking_id,
                                "bom_type"=> $pitem->bom_type,
                                'qty' => collect($p)->sum('qty'),
                                'value' => number_format(collect($p)->sum('imp_value'),2,'.',''),
                                'consumption' => $pitem->consumption,
                                'issue_opr' => $pitem->issue_opr,
                            ];
                        })->values()
                    ];
                })->values();
    }

    /**
     * Save bin no in roll
     *
     * @param \Illuminate\Http\Request $request
     * @throws \App\Exceptions\UserDisplayableException
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\Response
     */
    public function saveBinToRolls(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->rolls || !is_array($request->rolls)) {
                throw new UserDisplayableException("Please select at least one roll.");
            }

            if (
                !$request->fields ||
                !is_array($request->fields) ||
                !isset($request->fields['warehouse_id']) ||
                (int)$request->fields['warehouse_id'] === 0
            ) {
                throw new UserDisplayableException("Please select a Warehouse and/or bin.");
            }

            DB::table("mbm_store_inventory.fabric_color_rolls")
                ->whereIn('roll_no', $request->rolls)
                ->update([
                    'bin_id' => $request->fields['bin_id'],
                    'warehouse_id' => $request->fields['warehouse_id']
                ]);

            DB::commit();

            return response(['status' => 'success', 'message' => 'Bin has been successfully assigned!'], 200);
        } catch (Exception $exception) {
            DB::rollBack();
            return response(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    /**
     * Save dispo no
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\StoreInventory\FabricColor $fc
     * @throws \App\Exceptions\UserDisplayableException
     * @return mixed|\Illuminate\Http\JsonResponse
     */
    public function setDispoNo(Request $request, FabricColor $fc)
    {
        DB::beginTransaction();
        try {
            if (empty($request->dispo_no)) {
                throw new UserDisplayableException("Dispo no is required.");
            }

            $fc->dispo_no = $request->dispo_no;

            if ($fc->isDirty('dispo_no')) {
                $fc->save();
                DB::commit();

                return response()->json(['status' => 'success', 'message' => 'Dispo no saved successfully!'], 200);
            }

            return response()->json(['status' => 'error', 'message' => 'Dispo no either empty or not changed.'], 400);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }


}
