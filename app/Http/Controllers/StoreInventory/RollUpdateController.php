<?php

namespace App\Http\Controllers\StoreInventory;

use App\Exceptions\UserDisplayableException;
use App\Exports\StoreInventory\ExportExcelForShadeShrinkageAttachmentMail;
use App\Exports\StoreInventory\ExportFabricInspectionCutMultiNew;
use App\Exports\StoreInventory\RollExcel;
use App\Exports\StoreInventory\WarehouseInventoryReportExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Mail\ShadeShrinkageReportMail;
use App\Models\StoreInventory\FabricColorRoll;
use App\Models\StoreInventory\FabricWashShrinkage;
use App\Models\StoreInventory\GateInDetails;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\WarehouseInventory;
use App\Packages\QueryExtra\QueryExtra;
use App\Services\Common\CommonService;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Validator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use TableActivityLog;

class RollUpdateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\Factory| \Illuminate\View\View
     */
    public function index()
    {
        if (!request()->wantsJson()) { // normal web response
            // return view("store_inventory.update_store.roll-update");
            return view("store_inventory.index");
        }

        try {
            if (!request()->has('challan')) {
                throw new UserDisplayableException('Challan no required!');
            }

            $challanNo = trim(request()->challan);

            $rolls = DB::table('mbm_store_inventory.gate_in as gi')
                ->select(
                    'gi.receiver_unit_id',
                    'gi.id as gate_in_id',
                    'gi.gate_in_code',
                    'gi.challan_no',
                    'gi.mr_supplier_id',
                    'gi.mr_buyer_b_id',
                    'gi.package',
                    'gi.inv_no',
                    'gi.inv_date',
                    'gi.delivery',
                    'gi.total_receive_qty',
                    'gi.total_roll_qty',
                    'gi.received_by',
                    DB::raw("CASE WHEN gi.status = 1 THEN 'Gate In' WHEN gi.status = 2 THEN 'Inventory' ELSE 'Stock' END as status"),
                    DB::raw("CASE WHEN dig.id != NULL THEN true ELSE false END as is_direct"),
                    DB::raw("CASE WHEN m.type = 1 THEN 'Fabric' ELSE 'Accessories' END as category"),
                    'm.uom as uom_id',
                    DB::raw("CASE WHEN m.gi_type = 0 THEN 'Color Wise' WHEN m.gi_type = 1 THEN 'PI Wise' WHEN m.gi_type = 2 THEN 'Package Wise' END as distribution_type"),
                    'f.sup_roll_no',
                    'f.shrinkage_group',
                    'f.shade',
                    'f.roll_no',
                    'f.inv_width',
                    'f.act_width',
                    'f.lot_no',
                    'f.inv_yds',
                    'f.inv_mtr',
                    'f.act_yds',
                    'f.before_wash_width',
                    'f.before_wash_length',
                    'f.length_1',
                    'f.length_2',
                    'f.length_3',
                    'f.width_1',
                    'f.width_2',
                    'f.width_3',
                    'f.avg_length',
                    'f.avg_width',
                    'f.shrinkage_length',
                    'f.shrinkage_width',
                    DB::raw("CASE WHEN f.inspection_status = 0 THEN 'Not Complete' WHEN f.inspection_status = 1 THEN 'Complete' END as inspection_status"),
                    'f.clr_id',
                    'f.total_point',
                    'f.avg_point',
                    'f.fabric_length',
                    'f.inspection_date',
                    'f.total_first_pt',
                    'f.total_second_pt',
                    'f.total_third_pt',
                    'f.total_fourth_pt',
                    'f.stl_id',
                    'f.order_id',
                    'f.po_id',
                    'f.cutable_witdh',
                    'f.roll_no_year_month',
                    'f.roll_no_unique',
                    'f.inspection_entry_status',
                    'f.clr_name',
                    'f.reference_clr_id',
                    'f.reference_clr_code',
                    DB::raw("CASE WHEN barcode_status = 0 THEN 'Not Print' ELSE 'Print' END as barcode"),
                    'f.avg_shrinkage_length',
                    'f.avg_shrinkage_width',
                    'f.clr_group_id',
                    'f.clr_group_name',
                    'f.clr_group_code',
                    'f.binable',
                    'f.after_clr_group_id',
                    'f.after_clr_group_name',
                    'f.after_clr_group_code',
                    'f.art_id'
                )
                ->leftJoin('mbm_store_inventory.direct_gate_in_master as dig', 'dig.gate_in_code', 'gi.gate_in_code')
                ->leftJoin('mbm_store_inventory.st_inspection_master as m', 'm.gi_id', 'gi.id')
                ->leftJoin('mbm_store_inventory.st_inspection_fabric as f', 'f.inspection_id', 'm.id')
                ->where('gi.challan_no', $challanNo)
                ->orWhere('gi.inv_no', $challanNo)
                ->orderBy('gi.receiver_unit_id', 'ASC')
                ->orderBy('f.roll_no', 'ASC')
                ->get();

            $rollNos = array_unique($rolls->pluck('roll_no')->toArray());

            $rollOnInventory = DB::table('mbm_store_inventory.st_inventory as i')->select('i.roll')->where('roll', $rollNos)->get()->toArray();

            $gateInId = $rolls->first()->gate_in_id;

            $piInfos = DB::table('mbm_store_inventory.gate_in_details as d')
                ->select('pid.order_id', 'pid.clr_id', 'pid.art_id')
                // ->leftJoin('cm_pi_master as pi', 'pi.id', 'd.pi_id')
                ->leftJoin('cm_pi_details as pid', 'pid.id', 'd.cm_pi_details_id')
                ->where('gate_in_id', $gateInId)->get();

            $ordersFromPi = array_unique($piInfos->pluck('order_id')->toArray());
            $colorsFromPi = array_unique($piInfos->pluck('clr_id')->toArray());
            $articlesFromPi = array_unique($piInfos->pluck('art_id')->toArray());

            $suppliers = supplier_by_id();
            $buyers = buyer_by_id();
            $uoms = uom_by_id();
            $colors = material_color_by_id();
            // $styles = collect(style_by_id())->keyBy('stl_id');
            $orders = collect(order_by_id())->keyBy('order_id');

            // $pos = collect(po_by_id())->keyBy('po_id');
            $articles = article_by_id();
            $units = unit_by_id();

            $data['po_from_pi'] = collect($pos)->filter(function ($po) use ($ordersFromPi) {
                return in_array($po['order_id'], $ordersFromPi);
            })->values()->toArray();

            $data['order_from_pi'] = collect($orders)->filter(function ($order) use ($ordersFromPi) {
                return in_array($order['order_id'], $ordersFromPi);
            })->values()->toArray();

            $stylesFromPi = array_unique(collect($data['order_from_pi'])->pluck('stl_id')->toArray());
            $data['style_from_pi']  = collect($styles)->filter(function ($stl) use ($stylesFromPi) {
                return in_array($stl['stl_id'], $stylesFromPi);
            })->values()->toArray();

            $data['color_from_pi'] = collect($colors)->filter(function ($color) use ($colorsFromPi) {
                return in_array($color->clr_id, $colorsFromPi);
            })->values()->toArray();

            $data['article_from_pi'] = collect($articles)->filter(function ($article) use ($articlesFromPi) {
                return in_array($article->id, $articlesFromPi);
            })->values()->toArray();

            $rolls = $rolls->map(function ($roll) use ($suppliers, $buyers, $uoms, $colors, $styles, $orders, $pos, $articles, $rollOnInventory, $units) {
                $roll->supplier = isset($suppliers[$roll->mr_supplier_id]) ? $suppliers[$roll->mr_supplier_id]->sup_name : 'N/a';

                $roll->buyer = isset($buyers[$roll->mr_buyer_b_id]) ? $buyers[$roll->mr_buyer_b_id]->b_shortname : 'N/a';

                $roll->uom = isset($uoms[$roll->uom_id]) ? $uoms[$roll->uom_id]->measurement_short_name : 'N/a';

                $roll->style = isset($styles[$roll->stl_id]) ? $styles[$roll->stl_id]['stl_no'] : 'N/a';

                $roll->order = isset($orders[$roll->order_id]) ? $orders[$roll->order_id]['order_code'] : 'N/a';

                $roll->po = isset($pos[$roll->po_id]) ? $pos[$roll->po_id]['po_no'] : 'N/a';

                $roll->article = isset($articles[$roll->art_id]) ? $articles[$roll->art_id]->art_name : 'N/a';

                $roll->color = isset($colors[$roll->clr_id]) ? $colors[$roll->clr_id]->clr_name . '(' . $colors[$roll->clr_id]->clr_addt_name . ')' : 'N/a';

                $roll->referance_color = isset($colors[$roll->reference_clr_id]) ? $colors[$roll->reference_clr_id]->clr_name . '(' . $colors[$roll->reference_clr_id]->clr_addt_name . ')' : 'N/a';

                $roll->color_grp = isset($colors[$roll->clr_group_id]) ? $colors[$roll->clr_group_id]->clr_name . '(' . $colors[$roll->clr_group_id]->clr_addt_name . ')' : 'N/a';

                $roll->after_color_grp = isset($colors[$roll->after_clr_group_id]) ? $colors[$roll->after_clr_group_id]->clr_name . '(' . $colors[$roll->after_clr_group_id]->clr_addt_name . ')' : 'N/a';

                $roll->checked = false;
                $roll->disabled = in_array($roll->roll_no, $rollOnInventory);
                $roll->unit = isset($units[$roll->receiver_unit_id]) ? $units[$roll->receiver_unit_id]['hr_unit_short_name'] : 'N/a';

                return $roll;
            });

            $data['colors'] = collect($colors)->map(function ($color) {
                return [
                    'label' => $color->clr_name . '(' . $color->clr_addt_name . ')',
                    'value' => $color->clr_id
                ];
            })->values()->toArray();
            $data['articles'] = collect($articles)->map(function ($art) {
                return [
                    'label' => $art->art_name,
                    'value' => $art->id
                ];
            })->values()->toArray();

            $data['rolls'] = $rolls;

            return response()->json($data, 200);
        } catch (\Exception $ex) {
            return response()->json(['type' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data["unitList"] = DB::table("hr_unit")
                ->select("hr_unit_id", "hr_unit_short_name")
                ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                ->whereIn('hr_unit_id', [1, 2, 3,16])
                ->get();
            $unitIds = array_column($data["unitList"]->toArray(), 'hr_unit_id');

            $data['unit_id'] = '';
            if (in_array(1, $unitIds)) {
                $data['unit_id'] = '1';
            } elseif (in_array(2, $unitIds)) {
                $data['unit_id'] = '2';
            } elseif (in_array(3, $unitIds)) {
                $data['unit_id'] = '3';
            } elseif (in_array(8, $unitIds)) {
                $data['unit_id'] = '8';
            }
            $data['order_extend_status'] = auth()->user()->can('Order Extend');
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // $challan_no = $request->challan_no;
            $stl_id = $request->has('stl_id') ? $request->stl_id : null;
            $order_id = $request->has('order_id') ? $request->order_id : null;
            $po_id = $request->has('po_id') ? $request->po_id : null;
            $art_id = $request->has('art_id') ? $request->art_id : null;
            $clr_id = $request->has('clr_id') ? $request->clr_id : null;

            $color = DB::table('mr_material_color')->where('clr_id', $clr_id)->first();

            $rollNos = collect($request->rolls)->pluck('roll_no')->toArray();

            $data = [];
            if ($stl_id) $data['stl_id'] = $stl_id;
            if ($order_id) $data['order_id'] = $order_id;
            if ($po_id) $data['po_id'] = $po_id;
            if ($art_id) $data['art_id'] = $art_id;
            if ($clr_id) $data['after_clr_group_id'] = $clr_id;
            if ($clr_id) $data['after_clr_group_name'] = $color->clr_name;
            // dd($data);

            // $data = [
            //     'order_id' => $order_id,
            //     'po_id' => $po_id,
            //     'art_id' => $art_id,
            //     'after_clr_group_id' => $clr_id,
            //     'after_clr_group_name' => $color->clr_addt_name
            // ];
            // dd($data);
            if (count($data) == 0) {
                throw new UserDisplayableException('Request need any of the following parameter: style, order, po, article and/ or color');
            }

            // dd($rollNos);
            DB::table('mbm_store_inventory.st_inspection_fabric')->whereIn('roll_no', $rollNos)->update($data);

            // DB::update("UPDATE `mbm_store_inventory.st_inspection_fabric` SET order_id = ?, po_id = ?, art_id = ?, after_clr_group_id = ?, after_clr_group_name = ? WHERE roll_no IN ($rollNos)", [$order_id, $po_id, $art_id,$clr_id, $color->clr_addt_name]);

            $rolls = DB::table('mbm_store_inventory.gate_in as gi')
                ->select(
                    'gi.receiver_unit_id',
                    'gi.id as gate_in_id',
                    'gi.gate_in_code',
                    'gi.challan_no',
                    'gi.mr_supplier_id',
                    'gi.mr_buyer_b_id',
                    'gi.package',
                    'gi.inv_no',
                    'gi.inv_date',
                    'gi.delivery',
                    'gi.total_receive_qty',
                    'gi.total_roll_qty',
                    'gi.received_by',
                    DB::raw("CASE WHEN gi.status = 1 THEN 'Gate In' WHEN gi.status = 2 THEN 'Inventory' ELSE 'Stock' END as status"),
                    DB::raw("CASE WHEN dig.id != NULL THEN true ELSE false END as is_direct"),
                    DB::raw("CASE WHEN m.type = 1 THEN 'Fabric' ELSE 'Accessories' END as category"),
                    'm.uom as uom_id',
                    DB::raw("CASE WHEN m.gi_type = 0 THEN 'Color Wise' WHEN m.gi_type = 1 THEN 'PI Wise' WHEN m.gi_type = 2 THEN 'Package Wise' END as distribution_type"),
                    'f.sup_roll_no',
                    'f.shrinkage_group',
                    'f.shade',
                    'f.roll_no',
                    'f.inv_width',
                    'f.act_width',
                    'f.lot_no',
                    'f.inv_yds',
                    'f.inv_mtr',
                    'f.act_yds',
                    'f.before_wash_width',
                    'f.before_wash_length',
                    'f.length_1',
                    'f.length_2',
                    'f.length_3',
                    'f.width_1',
                    'f.width_2',
                    'f.width_3',
                    'f.avg_length',
                    'f.avg_width',
                    'f.shrinkage_length',
                    'f.shrinkage_width',
                    DB::raw("CASE WHEN f.inspection_status = 0 THEN 'Not Complete' WHEN f.inspection_status = 1 THEN 'Complete' END as inspection_status"),
                    'f.clr_id',
                    'f.total_point',
                    'f.avg_point',
                    'f.fabric_length',
                    'f.inspection_date',
                    'f.total_first_pt',
                    'f.total_second_pt',
                    'f.total_third_pt',
                    'f.total_fourth_pt',
                    'f.stl_id',
                    'f.order_id',
                    'f.po_id',
                    'f.cutable_witdh',
                    'f.roll_no_year_month',
                    'f.roll_no_unique',
                    'f.inspection_entry_status',
                    'f.clr_name',
                    'f.reference_clr_id',
                    'f.reference_clr_code',
                    DB::raw("CASE WHEN barcode_status = 0 THEN 'Not Print' ELSE 'Print' END as barcode"),
                    'f.avg_shrinkage_length',
                    'f.avg_shrinkage_width',
                    'f.clr_group_id',
                    'f.clr_group_name',
                    'f.clr_group_code',
                    'f.binable',
                    'f.after_clr_group_id',
                    'f.after_clr_group_name',
                    'f.after_clr_group_code',
                    'f.art_id'
                )
                ->leftJoin('mbm_store_inventory.direct_gate_in_master as dig', 'dig.gate_in_code', 'gi.gate_in_code')
                ->leftJoin('mbm_store_inventory.st_inspection_master as m', 'm.gi_id', 'gi.id')
                ->leftJoin('mbm_store_inventory.st_inspection_fabric as f', 'f.inspection_id', 'm.id')
                ->whereIn('f.roll_no', $rollNos)
                ->orderBy('gi.receiver_unit_id', 'ASC')
                ->orderBy('f.roll_no', 'ASC')
                ->get();

            $suppliers = supplier_by_id();
            $buyers = buyer_by_id();
            $uoms = uom_by_id();
            $colors = material_color_by_id();
            $styles = collect(style_by_id())->keyBy('stl_id');
            $orders = collect(order_by_id())->keyBy('order_id');
            // $orders = collect($orders)->keyBy('order_id');
            // dd($orders);
            $pos = collect(po_by_id())->keyBy('po_id');
            $articles = article_by_id();
            $units = unit_by_id();

            $rollOnInventory = DB::table('mbm_store_inventory.st_inventory as i')->select('i.roll')->where('roll', $rollNos)->get()->toArray();

            $rolls = $rolls->map(function ($roll) use ($suppliers, $buyers, $uoms, $colors, $styles, $orders, $pos, $articles, $rollOnInventory, $units) {
                $roll->supplier = isset($suppliers[$roll->mr_supplier_id]) ? $suppliers[$roll->mr_supplier_id]->sup_name : 'N/a';

                $roll->buyer = isset($buyers[$roll->mr_buyer_b_id]) ? $buyers[$roll->mr_buyer_b_id]->b_shortname : 'N/a';

                $roll->uom = isset($uoms[$roll->uom_id]) ? $uoms[$roll->uom_id]->measurement_short_name : 'N/a';

                $roll->style = isset($styles[$roll->stl_id]) ? $styles[$roll->stl_id]['stl_no'] : 'N/a';

                $roll->order = isset($orders[$roll->order_id]) ? $orders[$roll->order_id]['order_code'] : 'N/a';

                $roll->po = isset($pos[$roll->po_id]) ? $pos[$roll->po_id]['po_no'] : 'N/a';

                $roll->article = isset($articles[$roll->art_id]) ? $articles[$roll->art_id]->art_name : 'N/a';

                $roll->color = isset($colors[$roll->clr_id]) ? $colors[$roll->clr_id]->clr_name . '(' . $colors[$roll->clr_id]->clr_addt_name . ')' : 'N/a';

                $roll->referance_color = isset($colors[$roll->reference_clr_id]) ? $colors[$roll->reference_clr_id]->clr_name . '(' . $colors[$roll->reference_clr_id]->clr_addt_name . ')' : 'N/a';

                $roll->color_grp = isset($colors[$roll->clr_group_id]) ? $colors[$roll->clr_group_id]->clr_name . '(' . $colors[$roll->clr_group_id]->clr_addt_name . ')' : 'N/a';

                $roll->after_color_grp = isset($colors[$roll->after_clr_group_id]) ? $colors[$roll->after_clr_group_id]->clr_name . '(' . $colors[$roll->after_clr_group_id]->clr_addt_name . ')' : 'N/a';

                $roll->checked = false;
                $roll->disabled = in_array($roll->roll_no, $rollOnInventory);
                $roll->unit = isset($units[$roll->receiver_unit_id]) ? $units[$roll->receiver_unit_id]['hr_unit_short_name'] : 'N/a';

                return $roll;
            });

            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Roll has been updated', 'rolls' => $rolls], 200);
        } catch (\Exception $ex) {
            DB::rollBack();

            return  response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    public function rollDetails(Request $request)
    {
        // dd($request->all());
        try {
            if (strlen($request->roll_no) == 0 && strlen($request->sup_roll_no) == 0 && strlen($request->package) == 0) {
                throw new UserDisplayableException('Valid roll no/sup roll no/package required!');
            }
            if ($request->roll_no == 'null' && $request->sup_roll_no == 'null' && $request->package == 'null') {
                throw new UserDisplayableException('Valid roll no/sup roll no/package required!');
            }
            $perPage = 30;
            $page = $request->has('page') ? $request->page : 1;
            
            if ($request->has('per_page')) $perPage = $request->per_page;
            $rollQuery = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select(
                    // DB::raw("CASE WHEN f.checked = 0 THEN false WHEN f.checked = 1 THEN true END as checked"),
                    'f.bin_id',
                    'f.checked',
                    'f.checked_by',
                    'f.checked_at',
                    'f.unit_id',
                    'g.challan_no',
                    'g.gate_in_code',
                    'g.package',
                    'f.gi_child_id',
                    'f.sup_roll_no',
                    'f.shrinkage_group',
                    'f.shade',
                    'f.roll_no',
                    'f.inv_width',
                    'f.act_width',
                    'f.cutable_width',
                    'f.lot_no',
                    'f.inv_yds',
                    'f.inv_mtr',
                    'f.act_yds',
                    'f.wash_shrinkage_status',
                    'f.aw_clr_id',
                    'f.gi_clr_id',
                    'f.total_point',
                    'f.avg_point',
                    'f.fabric_length',
                    'f.fp_date',
                    'f.total_first_pt',
                    'f.total_second_pt',
                    'f.total_third_pt',
                    'f.total_fourth_pt',
                    'f.stl_id',
                    'f.order_id',
                    'f.gi_order_id',
                    'f.po_id',
                    'f.cutable_width',
                    'f.roll_no_year_month',
                    'f.roll_no_unique',
                    'f.aw_clr_name',
                    'f.aw_clr_code',
                    'f.avg_shrinkage_length',
                    'f.avg_shrinkage_width',
                    'f.binable',
                    'f.art_id',
                    'f.roll_type',
                    DB::raw("CASE WHEN f.roll_type = 1 THEN 'Regular' WHEN f.roll_type = 2 THEN 'Claimed' WHEN f.roll_type = 3 THEN 'Replaced' WHEN f.roll_type = 4 THEN 'Deleted' END as roll_type_name")
                )
                ->when(isset($request->roll_no) && !is_null($request->roll_no) && $request->roll_no != "null", function ($query) use ($request) {
                    $query->where('f.roll_no', 'LIKE', '%' . $request->roll_no . '%');
                })
                ->when(isset($request->sup_roll_no) && !is_null($request->sup_roll_no) && $request->sup_roll_no != "null", function ($query) use ($request) {
                    // $query->where('f.sup_roll_no', $request->sup_roll_no);
                    $query->where('f.sup_roll_no', 'LIKE', '%' . $request->sup_roll_no . '%');
                })
                ->when(isset($request->package) && !is_null($request->package) && $request->package != "null", function ($query) use ($request) {
                    $query->where('g.package', $request->package);
                })
                ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'f.gi_id')
                ->orderBy('f.roll_no', 'DESC');
            $rolls = $rollQuery->paginate($perPage);
            // $rolls = $rollQuery->get();
            $rollNos = collect($rolls->items())->pluck('roll_no')->toArray();

            if (count($rollNos) == 0) {
                throw new UserDisplayableException('No roll found');
            }

            $layInfos = null;

            $rollInfos = DB::table("mbm_store_inventory.st_inventory as i")
                ->select(
                    // 'u.hr_unit_short_name as unit', 
                    'i.qty', 'i.remaining_qty', 'i.laysheet_remaining_qty', 'i.issued_qty',
                    'i.unit_id','roll', DB::raw("CASE WHEN roll_stage = 1 THEN 'Inventory' WHEN (roll_stage = 99 AND remaining_qty > 0) THEN 'Partial Issue' WHEN roll_stage = 2 THEN 'Stock' WHEN roll_stage = 3 THEN 'Leftover'WHEN roll_stage = 99 THEN 'Issued' END as roll_stage"))
                // ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'i.unit_id')
                ->whereIn("roll", $rollNos)
                ->get()->keyBy('roll');

            $layQuery = DB::table('mbm_production.laysheet_rolls as lr')
                ->select(
                    'lr.roll_no', 'ls.laysheet_date', 'cpm.marker_no', 'cpm.cut_no', 'lr.lay', 'lr.used_qty'
                )
                ->join('mbm_production.laysheet as ls', 'lr.ls_id', '=', 'ls.id')
                ->join('mbm_production.cut_plan_marker as cpm', 'ls.cp_marker_id', '=', 'cpm.id')
                ->whereIn('lr.roll_no', $rollNos);

            $layInfos = $layQuery->orderBy('lr.roll_no')
                ->orderBy('ls.laysheet_date')
                ->orderBy('cpm.marker_no')
                ->orderBy('cpm.cut_no')
                ->get()
                ->groupBy('roll_no');

            $colors = material_color_by_id();
            $styles = collect(style_by_id())->keyBy('stl_id');
            $orders = collect(order_by_id())->keyBy('order_id');
            $pos = collect(po_by_id())->keyBy('po_id');
            $articles = article_by_id();
            $units = DB::table('hr_unit')->select('hr_unit_short_name', 'hr_unit_id')->pluck('hr_unit_short_name', 'hr_unit_id');
            
            // requisition
            $requisitionData = DB::table('mbm_store_inventory.st_requisition_details as rd')
                ->select(
                    'r.issue_qty as req_issue_qty',
                    'r.requisition_no',
                    'r.requisition_date',
                    'r.created_by as req_user_id',
                    DB::raw("
                        CASE 
                            WHEN r.requisition_type = 1 THEN 'Initial'
                            WHEN r.requisition_type = 2 THEN 'Bulk'
                            WHEN r.requisition_type = 3 THEN 'Size Side'
                            WHEN r.requisition_type = 4 THEN 'FTL'
                            WHEN r.requisition_type = 5 THEN 'Sample'
                            ELSE 'Unknown'
                        END as requisition_type
                    "),
                    'r.requisition_qty',
                    'rd.qty_seg'
                )
                ->leftJoin('mbm_store_inventory.st_requisition as r', 'rd.requisition_id', '=', 'r.id')
                ->where(function ($query) use ($rollNos) {
                    foreach ($rollNos as $rollNo) {
                        $query->orWhere('rd.qty_seg', 'LIKE', '%' . $rollNo . '%');
                    }
                })
                ->get()
                ->mapWithKeys(function ($item) use ($request) {
                    $qtySeg = json_decode($item->qty_seg, true); // Decode the JSON
                    $roll = null;
                    $returnable = [];
                    foreach ($qtySeg as $key => $value) {
                        if (isset($value['roll'])) {
                            $returnable[$value['roll']] = $item;
                            // $roll = $value['roll'];
                            // break;
                        }
                    }
                    return $returnable;
                    // if ($roll) {
                    //     return [$roll => $item];
                    // }
                    // return [];
                });
                
            // Issue
            $issueData = DB::table('mbm_store_inventory.st_issue_roll as ir')
                ->select(
                    'ir.roll_no',
                    'i.issue_no',
                    'i.issue_date',
                    'i.issue_qty',
                    // 'r.issue_qty as req_issue_qty',
                    'i.created_by as issuer_id',
                    // 'r.requisition_no',
                    // 'r.requisition_date',
                    // 'r.created_by as req_user_id',
                    // DB::raw("
                    //     CASE 
                    //         WHEN r.requisition_type = 1 THEN 'Initial'
                    //         WHEN r.requisition_type = 2 THEN 'Bulk'
                    //         WHEN r.requisition_type = 3 THEN 'Size Side'
                    //         WHEN r.requisition_type = 4 THEN 'FTL'
                    //         ELSE 'Unknown'
                    //     END as requisition_type
                    // "),
                    // 'r.requisition_qty'
                )
                ->leftJoin('mbm_store_inventory.st_issue as i', 'i.id', '=', 'ir.issue_id')
                // ->leftJoin('mbm_store_inventory.st_requisition as r', 'i.requisition_id', '=', 'r.id')
                ->whereIn('ir.roll_no', $rollNos)
                ->get()
                ->keyBy('roll_no');

            // Collect unique user IDs from issuer and requisitioner
            $issuerIds = $issueData->pluck('issuer_id')->unique();
            $reqUserIds = $requisitionData->pluck('req_user_id')->unique();

            // Merge and de duplicate all user IDs
            $allUserIds = $issuerIds->merge($reqUserIds)->unique()->values()->toArray();
            $users = [];
            if(count($allUserIds) > 0){
                $users = DB::table('users')->whereIn('id', $allUserIds)->select('name', 'id')->pluck('name', 'id');
            }
            // dd($users);
            $warehouseNBin = Cache::rememberForever('warehouseNBin',  function () {
                return DB::table("mbm_store_inventory.st_warehouse as w")
                    ->select("w.unit_id", "w.name as warehouse_name", "w.id as warehouse_id", "b.name as bin_name", "b.id as bin_id")
                    ->leftJoin("mbm_store_inventory.st_bin as b", "b.warehouse_id", "w.id")
                    ->get();
            });
            $warehouseNBin = $warehouseNBin->whereIn("unit_id", auth()->user()->unit_permissions());
            
            $binKeyName = $warehouseNBin->pluck('bin_name', 'bin_id');
            $rolls->getCollection()->transform(function ($q) use ($issueData, $requisitionData, $styles, $orders, $articles, $colors, $layInfos, $rollInfos, $binKeyName, $units, $users) {

                $q->checked = (int)$q->checked == 0 ? false : true;
                $q->checked_from_server = (int)$q->checked == 0 ? false : true;

                $q->bin_name = $binKeyName[$q->bin_id]??null;
                $q->is_bin = isset($rollInfos[$q->roll_no]);
                if(isset($rollInfos[$q->roll_no]) && isset($rollInfos[$q->roll_no]->unit_id)){
                    $unitId = $rollInfos[$q->roll_no]->unit_id;
                } else {
                    $unitId = $q->unit_id;
                }
                $q->unit = $units[$unitId]??null;

                $q->style = !is_null($q->stl_id) && isset($styles[$q->stl_id]) ? $styles[$q->stl_id]['stl_no'] : 'N/a';
                $q->order = !is_null($q->order_id) && isset($orders[$q->order_id]) ? $orders[$q->order_id]['order_code'] : 'N/a';
                $q->gi_order = !is_null($q->gi_order_id) && isset($orders[$q->gi_order_id]) ? $orders[$q->gi_order_id]['order_code'] : 'N/a';
                $q->article = !is_null($q->art_id)
                    && isset($articles[$q->art_id])
                    ? $articles[$q->art_id]->art_name : 'N/a';
                $q->after_color_grp = !is_null($q->aw_clr_id) && isset($colors[$q->aw_clr_id]) ? $colors[$q->aw_clr_id]->clr_name . '(' . $colors[$q->aw_clr_id]->clr_addt_name . ')' : 'N/a';
                $q->gi_color = !is_null($q->gi_clr_id) && isset($colors[$q->gi_clr_id]) ? $colors[$q->gi_clr_id]->clr_name . '(' . $colors[$q->gi_clr_id]->clr_addt_name . ')' : 'N/a';

                $q->supplier_roll = isset($q->sup_roll_no) ? $q->sup_roll_no : '-';
                $q->shade = isset($q->shade) ? $q->shade : '';
                $q->shrinkage_group = isset($q->shrinkage_group) ? $q->shrinkage_group : '';
                $q->cutable_width = isset($q->cutable_width) ? $q->cutable_width : '';

                $q->inv_qty = isset($rollInfos[$q->roll_no]) ? $rollInfos[$q->roll_no]->qty : 0;
                $q->inv_remaining_qty = isset($rollInfos[$q->roll_no]) ? $rollInfos[$q->roll_no]->remaining_qty : 0;
                $q->laysheet_remaining_qty = isset($rollInfos[$q->roll_no]) ? $rollInfos[$q->roll_no]->laysheet_remaining_qty : 0;
                // issue requisition
                $issue = $issueData[$q->roll_no]??false;
                $requisition = $requisitionData[$q->roll_no]??false;
                $q->requisition_no = $requisition && isset($requisition->requisition_no) ? $requisition->requisition_no : '-';
                $q->requisition_date = $requisition && isset($requisition->requisition_date) ? $requisition->requisition_date : '-';
                $q->requisition_type = $requisition && isset($requisition->requisition_type) ? $requisition->requisition_type : '-';
                $q->requisition_qty = $requisition && isset($requisition->requisition_qty) ? $requisition->requisition_qty : 0;
                $q->requisition_by = $requisition && isset($requisition->req_user_id) ? ($users[$requisition->req_user_id]??'-') : '-';
                $q->r_issue_qty = $requisition && isset($requisition->req_issue_qty) ? $requisition->req_issue_qty : 0;
                
                $q->issue_no = $issue && isset($issue->issue_no) ? $issue->issue_no : '-';
                $q->issue_date = $issue && isset($issue->issue_date) ? $issue->issue_date : '-';
                $q->i_issue_qty = $issue && isset($issue->issue_qty) ? $issue->issue_qty : 0;
                $q->issue_by = $issue && isset($issue->issuer_id) ? ($users[$issue->issuer_id]??'-') : '-';
                $q->lay_infos = !is_null($layInfos) && isset($layInfos[$q->roll_no]) ? $layInfos[$q->roll_no] : [];
                $q->roll_stage = !is_null($rollInfos) && isset($rollInfos[$q->roll_no]) ? $rollInfos[$q->roll_no]->roll_stage : '';
                $q->issued_qty = !is_null($rollInfos) && isset($rollInfos[$q->roll_no]) ? $rollInfos[$q->roll_no]->issued_qty : '';
                return $q;
            });

            // dd($rolls);
            unset($layInfos);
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

            $data = [
                'attributes' => [
                    'warehouses' => $warehouses,
                    'bins' => $bins,
                ],
                'data' => new QueryBuilderBaseDataTableCollection($rolls),
                'prev_request' => $request->all()
            ];

            return response()->json($data);
        } catch (\Exception $ex) {
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    public function saveCheckedRolls(Request $request) 
    {
        DB::beginTransaction();
        try {
            // dd($request->all());
            $operationId = Str::uuid();
            if (!$request->has('rolls')) {
                throw new UserDisplayableException("Please at least one roll!");
            }

            if (!$request->has('fields')) {
                throw new UserDisplayableException("Please select warehouse and bin");
            }

            if (!isset($request->fields['bin']) && !isset($request->fields['bin']['value'])) {
                throw new UserDisplayableException("Please select a bin");
            }
            $checkedRolls = $request->rolls;
            // get Initial rolls
            $initialRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn("roll_no", $checkedRolls)->get();

            DB::table("mbm_store_inventory.fabric_color_rolls as f")->whereIn("roll_no", $request->rolls)->where('f.checked', false)->update([
                    'checked' => true,
                    'checked_at' => Carbon::now(),
                    'checked_by' => auth()->user()->id,
                    'bin_id' => $request->fields['bin']['value'],
                ]);

            // get mutate rolls
            $mutateRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->whereIn("roll_no", $checkedRolls)->get();

            // create log
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Check Or Uncheck', 'Roll', $mutateRolls, $initialRolls, 'roll_no', ['description' => 'Operation by checked unchecked from roll details']);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Roll Checked Successful!',
                'impacted_rolls' => $checkedRolls
            ], 200);
        } catch (Exception $exception) {
            DB::rollBack();
            
            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage()
            ], 400);
        }
    }

    public function saveUncheckedRolls(Request $request)
    {
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            if (!$request->has('roll')) {
                throw new UserDisplayableException("Roll required");
            }

            // get Initial rolls
            $initialRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->where("roll_no", $request->roll)->get();

            DB::table("mbm_store_inventory.fabric_color_rolls as f")->where("roll_no", $request->roll)->where('f.checked', true)->update([
                    'checked' => false,
                    'checked_at' => Carbon::now(),
                    'checked_by' => auth()->user()->id,
                    'bin_id' => null,
                ]);

            // get mutate rolls
            $mutateRolls = DB::table("mbm_store_inventory.fabric_color_rolls")->where("roll_no", $request->roll)->get();

            // create log
            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Check Or Uncheck', 'Roll', $mutateRolls, $initialRolls, 'roll_no', ['description' => 'Operation by checked unchecked from roll details']);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Roll Unchecked Successful!'
            ], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage()
            ], 400);
        }
    }

    public function challanSearch(Request $request)
    {
        // dd($request->all());
        $query = DB::table('mbm_store_inventory.gate_in as gi')
            ->leftJoin('mbm_store_inventory.fabric_color_rolls as fcr', 'fcr.gi_id', 'gi.id');
        if (isset($request->unit_id)) {
            $query->where('fcr.unit_id', $request->unit_id);
        }
        $seachText = trim($request->search_text);
        $query->where(function ($q) use ($seachText) {
            $q->where('gi.challan_no', 'LIKE', "%{$seachText}%")
                ->orWhere('gi.inv_no', 'LIKE', "%{$seachText}%");
        })
            ->select('gi.id as gi_id', 'gi.challan_no', 'gi.inv_no', 'gi.package', 'gi.mr_supplier_id', 'gi.total_receive_qty', 'gi.total_roll_qty', DB::raw("CONCAT(CONCAT(CONCAT(gi.challan_no, 'package#', IFNULL (gi.package, '0')), '-', CASE WHEN gi.direct_status = 1 THEN 'Dir' ELSE 'Con' END), '-sup-', IFNULL (mr_supplier_id, '')) as challan_key"), 'gi.shrinkage_sheet', 'gi.mr_buyer_b_id as b_id', 'gi.direct_status', 'gi.import_master_id')
            ->orderBy('gi.id', 'desc');
        $challans = $query->groupBy('gi.id')->take(20)->get();

        $challans = collect($challans)->groupBy('challan_key', true)
            ->map(function ($q) {
                $p = $q->first();
                $giIds = collect($q)->pluck('gi_id')->unique()->toArray();
                $p->gi_id = implode(',', $giIds);
                return $p;
            })->values();
        return response()->json($challans);
        /*$challanIds = collect($challans)->pluck('gi_id')->unique();
        if(count($challanIds) > 0){
            $piInfos = DB::table('mbm_store_inventory.gate_in_details as d')
                ->select('d.gate_in_id', 'pid.order_id', 'o.order_code', 'o.order_qty')
                ->leftJoin('cm_pi_details as pid', 'pid.id', 'd.cm_pi_details_id')
                ->leftJoin('mr_order_entry as o', 'pid.order_id', 'o.order_id')
                ->whereIn('gate_in_id', $challanIds)->groupBy('pid.order_id')->get()->groupBy('gate_in_id', true);
            
            $challans = collect($challans)->map(function($q)use($piInfos){
                $q->order_list = $piInfos[$q->gi_id]??[];
                return $q;
            });
            // dd($challans);
            $challans = collect($challans)->groupBy('challan_key', true)
                ->map(function($q){
                    // dd($q);
                    $p = $q->first();
                    $giIds = collect($q)->pluck('gi_id')->unique()->toArray();
                    $p->gi_id = implode(',', $giIds);
                    // $order_list = array_column($q->toArray(), 'order_list');
                    // $orderData = [];
                    // foreach ($order_list as $key => $orders) {
                    //     if(count($orders) > 0){
                    //         $orderData = array_merge($orderData, $orders->toArray());
                    //     }
                    // }
                    // $p->order_list = collect($orderData)->keyBy('order_id')->toArray();
                    $p->order_list = [];
                    return $p;
                })->values();

        }
        return response()->json($challans);*/
    }

    public function challanRolls(Request $request)
    {
        $data['type'] = 'error';
        $unit_id = $request->unit_id;
        $challans = $request->challans;
        if ($challans == null) {
            $data['message'] = 'No challan selected, please make sure it';
            return $data;
        }
        $data = [];
        $result = [];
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
            $consignmentGateIn = collect($challanList)->where('direct_status', 0)->pluck('gi_id')->flatten()->unique()->all();
            $importMasterIds = collect($challanList)->where('direct_status', 0)->pluck('import_master_id')->unique()->all();

            $orderInfo = [];
            if (!empty($dirGateIn)) {
                /*$dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                    ->leftJoin('cm_pi_details as cpd', 'dgic.pi_id', 'cpd.pi_id')
                    ->whereIn('dgic.gate_in_id', $dirGateIn)
                    ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty', 'cpd.clr_id', 'cpd.consumption', 'cpd.mr_cat_item_id as item_id', 'cpd.pi_id')
                    ->groupBy('cpd.id')
                    ->get()
                    ->toArray();*/
                $dirGateInOrderInfo = DB::table('mbm_store_inventory.direct_gate_in_child as dgic')
                    /* =========================
                       PI DETAILS (default / null)
                       ========================= */
                    ->leftJoin('cm_pi_details as cpd', function ($join) {
                        $join->on('cpd.pi_id', '=', 'dgic.pi_id')
                             ->where(function ($q) {
                                 $q->whereNull('dgic.source_point')
                                   ->orWhere('dgic.source_point', 'pi');
                             });
                    })
                    ->leftJoin('cm_pi_size_details as pdz', function ($join) {
                        $join->on('pdz.cm_pi_details_id', '=', 'cpd.id')
                             ->where(function ($q) {
                                 $q->whereNull('dgic.source_point')
                                   ->orWhere('dgic.source_point', '=', 'pi');
                             });
                    })

                    /* =========================
                       BOOKING DETAILS
                       ========================= */
                    ->leftJoin('mr_booking as bd', function ($join) {
                        $join->on('bd.booking_master_id', '=', 'dgic.booking_id')
                             ->where('dgic.source_point', 'booking');
                    })

                    ->leftJoin('mr_booking_details as bdd', function ($join) {
                        $join->on('bdd.booking_id', '=', 'bd.id')
                            ->where('dgic.source_point', 'booking');
                    })

                    ->whereIn('dgic.gate_in_id', $dirGateIn)
                    ->select('cpd.id as cm_pi_details_id', 'cpd.order_id', 'cpd.garments_qty as qty', 'cpd.clr_id', 'cpd.consumption', 'cpd.pi_id')
                    ->selectRaw("
                        cpd.id as cm_pi_details_id,
                        bd.id as booking_details_id,
                        dgic.pi_id as pi_id,
                        dgic.booking_id as booking_id,
                        /* unified identity */
                        CASE
                            WHEN dgic.source_point = 'booking' THEN bdd.id
                            ELSE cpd.id
                        END as details_id,

                        /* order */
                        CASE
                            WHEN dgic.source_point = 'booking' THEN bd.order_id
                            ELSE cpd.order_id
                        END as order_id,

                        /* qty */
                        CASE 
                            WHEN dgic.source_point = 'booking' THEN COALESCE(bdd.garment_qty, bd.qty)
                            ELSE COALESCE(pdz.garment_qty, cpd.garments_qty)
                        END as garment_qty,
                        CASE 
                            WHEN dgic.source_point = 'booking' THEN COALESCE(bdd.garment_qty, bd.qty)
                            ELSE COALESCE(pdz.garment_qty, cpd.garments_qty)
                        END as qty,

                        /* color */
                        CASE 
                            WHEN dgic.source_point = 'booking' THEN COALESCE(bdd.crl_id, bd.mr_material_color_id)
                            ELSE COALESCE(pdz.clr_id, cpd.clr_id)
                        END as clr_id,

                        /* consumption */
                        CASE 
                            WHEN dgic.source_point = 'booking' THEN COALESCE(bdd.unit_consumption, bd.booking_consumption)
                            ELSE COALESCE(pdz.pi_unit_consumption, cpd.consumption)
                        END as consumption,

                        /* item */
                        CASE
                            WHEN dgic.source_point = 'booking' THEN bd.mr_cat_item_id
                            ELSE cpd.mr_cat_item_id
                        END as item_id,

                        /* reference */
                        CASE
                            WHEN dgic.source_point = 'booking' THEN dgic.booking_id
                            ELSE dgic.pi_id
                        END as ref_id,

                        dgic.source_point
                    ")

                    ->groupBy('details_id')
                    ->get()
                    ->toArray();

                $orderInfo = array_merge($orderInfo, $dirGateInOrderInfo);
            }
            // dd($dirGateInOrderInfo);
            // Fetch order information for consignment gate-ins
            // dd($importMasterIds);
            if (!empty($importMasterIds)) {
                $consignmentOrderInfo = DB::table('mbmcomm.import_child as ic')
                    ->leftJoin('mbmcomm.import_child_pi as pi', 'ic.id', 'pi.import_child_id')
                    ->whereIn('ic.import_id', $importMasterIds)
                    ->select('pi.cm_pi_details_id', 'pi.order_id', 'pi.garment_qty as qty', 'pi.clr_id', 'pi.consumption', 'pi.mr_cat_item_id as item_id', 'pi.cm_pi_master_id as pi_id', DB::raw("NULL as booking_details_id"))
                    ->groupBy('pi.cm_pi_details_id')
                    ->get()
                    ->toArray();
                $orderInfo = array_merge($orderInfo, $consignmentOrderInfo);
            }
 
            // roll files
            $query = DB::table('mbm_store_inventory.cca_shade_shrinkage_files as f')
                ->select('f.name as file_name', 'r.roll_no')
                ->leftJoin('mbm_store_inventory.cca_shade_shrinkage_rolls as r', 'f.id', '=', 'r.cca_shade_shrinkage_file_id')
                ->where('f.unit_id', $request->unit_id);

            if (count($giInIds) > 0) {
                $bindings = array_map(function ($id) {
                    return json_encode([$id]);
                }, $giInIds);
                $rawQuery = implode(' OR ', array_fill(0, count($giInIds), 'JSON_CONTAINS(f.challans, ?)'));
                $query->whereRaw($rawQuery, $bindings);
            }

            $rollFiles = $query->get();
            $rollWiseFiles = collect($rollFiles)->groupBy('roll_no', true);

            // Extract order IDs
            $ordIds = collect($orderInfo)->pluck('order_id')->values();
            // get ref
            $orderRef = DB::table('mr_order_ref_liability')
                ->select('order_id', 'qty', 'meta_data', 'master_order_id')
                ->whereIn('master_order_id', $ordIds)
                // ->where('qty', '<', 0)
                ->get();

            $orderRefWiseQty = collect($orderRef)->groupBy('order_id', true)->map(function ($q, $oid) {
                return $q->sum('qty') ?? 0;
            });
            // dd($orderRef);
            $orderKeyList = collect($orderInfo)->keyBy('order_id');
            $refOrd = [];
            foreach ($orderRef as $key => $refOrder) {
                $metaData = (array)json_decode($refOrder->meta_data);
                $getOrd = $orderKeyList[$refOrder->master_order_id] ?? '';

                foreach ($metaData as &$item) {
                    $item->cm_pi_details_id = $getOrd->cm_pi_details_id ?? '';
                    $item->booking_details_id = $getOrd->booking_details_id ?? '';
                    $item->consumption = $getOrd->consumption ?? 0;
                    $item->item_id = $getOrd->item_id ?? 0;
                }
                $refOrd = array_merge($refOrd, $metaData);
            }
            if (count($refOrd) > 0) {
                $orderInfo = array_merge($orderInfo, $refOrd);
                $ordIds = collect($orderInfo)->pluck('order_id')->values();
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
                    'fcr.shrinkage_group',
                    'fcr.shade',
                    'fcr.remarks',
                    'fcr.aw_clr_id',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_addt_name',
                    'fcr.inv_width',
                    'fcr.inv_yds',
                    'fcr.stl_id',
                    'fcr.order_id',
                    'fcr.po_id',
                    'fcr.art_id',
                    'fcr.lot_no',
                    'fcr.group_name',
                    'fcr.act_width',
                    'fcr.relaxation_status',
                    'fcr.gi_order_id',
                    'fcr.gi_clr_id',
                    'fcr.act_yds',
                    'fcr.inv_mtr',
                    'fcr.item_id',
                    'fcr.avg_shrinkage_length',
                    'fcr.avg_shrinkage_width',
                    'fcr.wash_type',
                    DB::raw("CONCAT(aw_clr_name, '-', IFNULL (aw_clr_addt_name, '')) as color_name"),
                    'inv.id as inv_id',
                    'inv.bin_id',
                    'inv.is_shade_approve',
                    'fcr.source_point', 'fcr.bom_id', 'fcr.assign_bom_id', 'fcr.gi_pi_id', 'fcr.gi_booking_id'
                )
                ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "fcr.roll_no")
                ->whereIn('fcr.gi_id', $giInIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])
                ->groupBy('fcr.roll_no')
                ->orderBy('fcr.roll_no', 'ASC')
                ->get();

            // dd($rolls);
            $getRollOrdIds = collect($rolls)->whereNotNull('order_id')->pluck('order_id')->unique()->values()->toArray();
            $ordIds = isset($ordIds) ? $ordIds->toArray() : [];
            if (!empty($getRollOrdIds)) {
                $ordIds = array_unique(array_merge($ordIds, $getRollOrdIds));
            }

            $getGiDetails = collect($rolls)->pluck('gi_details_id')->unique()->values();
            $getGiChildPi = [];
            if (count($getGiDetails) > 0) {
                $getGiChildPi = DB::table('mbm_store_inventory.gate_in_details')
                    ->select('id', 'cm_pi_details_id', 'mr_cat_item_id', 'garment_qty', 'booking_details_id')
                    ->whereIn('id', $getGiDetails)
                    ->get()
                    ->keyBy('id');
            }

            // Group rolls by order ID and color
            $rollOrdClr = $rolls->groupBy('order_id')->map(function ($items) {
                return $items->pluck('aw_clr_id', 'aw_clr_name')->unique();
            });
            $getColor = material_color_by_id();
            // Retrieve purchase orders
            $getPO = DB::table('mr_purchase_order as p')
                ->select('p.mr_order_entry_order_id', 'p.clr_id', 'c.clr_name', 'c.clr_addt_name', DB::raw('SUM(p.po_qty) as clr_qty'))
                ->leftJoin('mr_material_color as c', 'p.clr_id', '=', 'c.clr_id')
                ->whereIn('mr_order_entry_order_id', $ordIds)
                ->groupBy('mr_order_entry_order_id', 'clr_name')
                ->get()
                ->groupBy('mr_order_entry_order_id');

            // Prepare order data
            $getOrder = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_qty', 'o.order_delivery_date', 's.mr_season_se_id as se_id')
                ->get()
                ->keyBy('order_id');
            $data['order_list'] = collect($getOrder)->values();
            // dd($data['order_list']);
            $getPiIds = collect($rolls)->pluck('gi_pi_id')->filter()->unique()->values();
            $bookingIds = collect($rolls)->pluck('gi_booking_id')->filter()->unique()->values();
            $getBomIds = collect($rolls)->pluck('bom_id')->filter()->unique()->values();
            $piIds = collect($orderInfo)->pluck('pi_id')->unique()->values();
            $itemIds = collect($orderInfo)->pluck('item_id')->unique()->values();
            $stlIds = collect($getOrder)->pluck('stl_id')->unique()->values();
            $stlColors = DB::table('mr_style_color')
                ->select('stl_id', 'clr_id')
                ->whereIn('stl_id', $stlIds)
                ->get()
                ->groupBy('stl_id', true);
            // dd($getPiIds, $bookingIds, $itemIds);
            $getPi = [];
            $getBooking = [];

            if(count($getPiIds) > 0) {
                $getPi = DB::table('cm_pi_master as p')
                    ->select(
                        'p.id as pi_id',
                        'p.pi_no',
                        'pd.order_id',
                        // 'pd.consumption',
                        'pd.mr_cat_item_id as item_id',
                        'i.item_name',
                        DB::raw('COALESCE(psd.clr_id, pd.clr_id) as clr_id'),
                        DB::raw('COALESCE(psd.pi_qty, pd.pi_qty) as pi_qty'),
                        DB::raw('COALESCE(psd.pi_unit_consumption, pd.consumption) as consumption'),
                        DB::raw('COALESCE(psd.garment_qty, pd.garments_qty) as garments_qty'),
                        DB::raw("CONCAT(p.id, '-', pd.order_id, '-', pd.mr_cat_item_id, '-', COALESCE(psd.clr_id, pd.clr_id)) as pi_key"),
                        DB::raw("NULL as booking_id"),
                        DB::raw("'booking' as source_point"),
                    )
                    ->leftJoin('cm_pi_details as pd', 'p.id', '=', 'pd.pi_id')
                    ->leftJoin('cm_pi_size_details as psd', 'pd.id', '=', 'psd.cm_pi_details_id')
                    ->leftJoin('mr_cat_item as i', 'pd.mr_cat_item_id', '=', 'i.id')
                    // ->whereIn('p.id', $piIds)
                    ->whereIn('pd.mr_cat_item_id', $itemIds)
                    ->whereIn('pd.order_id', $ordIds)
                    ->get()
                    ->toArray();
      
            }

            if(count($bookingIds) > 0) {
                $getBooking = DB::table('mr_booking as b')
                    ->selectRaw("
                        NULL as pi_id,
                        'booking' as source_point,
                        b.booking_master_id as booking_id, b.mr_cat_item_id as item_id, b.order_id, i.item_name, b.mr_order_bom_costing_booking_id as bom_id,
                        b.mr_booking_id as pi_no, b.art_id,
                        COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id,
                        COALESCE(bd.unit_consumption, b.booking_consumption) as consumption,
                        COALESCE(bd.garment_qty, b.qty) as garments_qty,
                        COALESCE(bd.qty, b.booking_qty) as pi_qty,
                        CONCAT(b.booking_master_id, '-', b.order_id, '-', b.mr_cat_item_id, '-', COALESCE(bd.crl_id, b.mr_material_color_id)) as pi_key,
                        'booking' as source_point
                    ")
                    ->leftJoin('mr_booking_details as bd', 'b.id', 'bd.booking_id')
                    ->leftJoin('mr_cat_item as i', 'b.mr_cat_item_id', '=', 'i.id')
                    ->whereIn('b.booking_master_id', $bookingIds)
                    ->whereIn('b.order_id', $ordIds)
                    ->whereIn('b.mr_order_bom_costing_booking_id', $getBomIds)
                    ->get()
                    ->toArray();
            }
            // dd($getBooking, $getPi);
            $pi = array_merge($getBooking, $getPi);
            // dd($pi);
            // get stock data
            $getStock = DB::table('mbm_store_inventory.st_stocks')
                ->select('order_id', 'clr_id', DB::raw('SUM(receive_qty) as stock_qty'))
                ->whereIn('order_id', $ordIds)
                ->where('unit_id', $request->unit_id)
                ->whereIn('item_id', $itemIds)
                ->groupBy('order_id', 'clr_id')
                ->get();
            $ordStock = $getStock->reduce(function ($carry, $item) {
                $carry[$item->order_id][$item->clr_id] = $carry[$item->order_id][$item->clr_id] ?? 0;
                $carry[$item->order_id][$item->clr_id] += $item->stock_qty;
                return $carry;
            }, []);
            
            $orderWisePi = collect($pi)->groupBy('order_id', true);
            // get bom/item
            /*$getBom = DB::table('mr_order_bom_costing_booking as bom')
                ->select(
                    'bom.precost_unit_price as price',
                    'bom.order_id', 'bom.id as bom_id', 'bom.mr_cat_item_id as item_id',
                    'i.item_name',
                    // DB::raw("CONCAT_WS('-', i.item_name, i.ref_item) as item_name")
                )
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                ->whereIn('bom.order_id', $ordIds)
                ->whereIn('i.ref_item', ['fabric', 'pocketing', 'interlining'])
                // ->where('bom.precost_unit_price', '>', 0)
                // ->where('bom.mr_material_category_mcat_id', 1)
                ->orderBy('i.id', 'asc')
                ->get()
                ->groupBy('order_id')
                ->map(function($q){
                    return collect($q)->orderByDesc('price')->unique('item_id');
                });*/
            $getBom = DB::table('mr_order_bom_costing_booking as bom')
                ->select(
                    'bom.precost_unit_price as price',
                    'bom.order_id',
                    'bom.id as bom_id',
                    'bom.mr_cat_item_id as item_id',
                    'i.item_name',
                )
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', '=', 'i.id')
                ->whereIn('bom.order_id', $ordIds)
                ->where(function ($q) {
                    $q->whereIn('i.ref_item', ['fabric', 'pocketing', 'interlining'])
                        ->orWhere('bom.mr_material_category_mcat_id', 1);
                })
                ->orderBy('i.id', 'asc')
                ->get()
                ->groupBy('order_id')
                ->map(function ($q) {
                    return $q
                        ->sortByDesc('price')
                        ->unique('item_id')
                        ->values();
                });

            $orderPoData = collect($getOrder)->map(function ($order) use ($getPO, $orderWisePi, $getColor, $pi, $stlColors, $ordStock, $getBom) {
                $poData = $getPO[$order->order_id] ?? '';
                $ordPiData = $orderWisePi->get($order->order_id, collect());
                $piData = collect($ordPiData)->whereNotIn('clr_id', [0,'']);
                $orderStock = $ordStock[$order->order_id]??collect([]);
                if ($poData == '') {
                    $order->clr_data = collect($piData)->groupBy('clr_id', true)
                        ->map(function ($c) use ($getColor, $orderStock) {
                            $clr = (object)[];
                            $clr->clr_id = $c->first()->clr_id;
                            $clr->clr_name = $getColor[$clr->clr_id]->clr_name ?? null;
                            $clr->clr_addt_name = $getColor[$clr->clr_id]->clr_addt_name ?? null;
                            $clr->color = $clr->clr_name;
                            $clr->clr_name = $clr->clr_name . ' - ' . $clr->clr_addt_name;
                            $clr->clr_qty = $c->sum('garments_qty') ?? 0;
                            $clr->consumption = $c->where('consumption', '>', 0)->avg('consumption') ?? 0;
                            $clr->receive_qty = $orderStock[$clr->clr_id]??0;
                            return $clr;
                        })->values();
                } else {
                    $clrPidata = collect($piData)->pluck('consumption', 'clr_id');
                    $clrFirstCon = collect($piData)->max('consumption') ?? collect($pi)->max('consumption');
                    $order->clr_data = collect($poData)->groupBy('clr_name', true)
                        ->map(function ($c) use ($clrPidata, $clrFirstCon, $orderStock) {
                            $clr = (object)[];
                            $clr->clr_id = $c->first()->clr_id;
                            $clr->clr_name = $c->first()->clr_name;
                            $clr->clr_addt_name = $c->first()->clr_addt_name;
                            $clr->color = $clr->clr_name;
                            $clr->clr_name = $clr->clr_name . ' - ' . $clr->clr_addt_name;
                            $clr->clr_qty = $c->sum('clr_qty') ?? 0;
                            $clr->consumption = $clrPidata[$clr->clr_id] ?? $clrFirstCon;
                            $clr->receive_qty = $orderStock[$clr->clr_id]??0;
                            return $clr;
                        })->values();
                }
                $alClr = collect($order->clr_data)->pluck('clr_id')->unique()->values();
                $stlClrData = $stlColors[$order->stl_id]??null;
                if(count($alClr) > 0 && $stlClrData != null){
                    $stlClrData = collect($stlClrData)->whereNotIn('clr_id', $alClr);
                }
                $order->stl_clr_info = [];
                if($stlClrData != null){
                    // $order->clr_data = collect($stlClrData)->groupBy('clr_id', true)
                    $styleClrData = collect($stlClrData)->groupBy('clr_id', true)
                        ->map(function ($c) use ($getColor, $order, $pi, $ordPiData) {
                            $clr = (object)[];
                            $clr->clr_id = $c->first()->clr_id;
                            $clr->clr_name = $getColor[$clr->clr_id]->clr_name ?? null;
                            $clr->clr_addt_name = $getColor[$clr->clr_id]->clr_addt_name ?? null;
                            $clr->color = $clr->clr_name;
                            $clr->clr_name = $clr->clr_name . ' - ' . $clr->clr_addt_name;
                            $clr->clr_qty = count($order->clr_data) > 0?0:($order->order_qty ?? 0);
                            $clr->consumption = collect($ordPiData)->max('consumption') ?? collect($pi)->max('consumption');
                            return $clr;
                        })->values();
                    // if(count($order->clr_data) > 0 && count($styleClrData) > 0){
                    //     $order->clr_data = collect($order->clr_data)->merge($styleClrData);
                    // }elseif(count($order->clr_data) == 0 && count($styleClrData) > 0){
                    //     $order->clr_data = $styleClrData;
                    // }

                    $order->stl_clr_info = collect($styleClrData)->map(function ($q) {
                        $p = (object)[];
                        $p->clr_id = $q->clr_id;
                        $p->clr_name = $q->clr_name;
                        return $p;
                    })->values()->all();
                }

                $order->clr_info = collect($order->clr_data)->map(function ($q) {
                    $p = (object)[];
                    $p->clr_id = $q->clr_id;
                    $p->clr_name = $q->clr_name;
                    return $p;
                })->values()->all();
                $order->consumption = $piData->avg('consumption') ?? collect($pi)->max('consumption');
                $order->clr_count = count($order->clr_info) + 1 ?? 1;
                $order->clr_qty = $order->clr_data->sum('clr_qty') ?? 0;
                // item bom
                $order->bom_info = $getBom[$order->order_id]??[];
                return $order;
            })->keyBy('order_id');
            // Retrieve order IDs and related data
            $getOrdIds = null_clean_array($rolls->pluck('order_id')->unique()->toArray());
            // dd($getOrdIds);
            $getArticle = article_by_id();
            $piInfo = collect($pi);
            if(count($getPiIds) > 0) {
                $piInfo->whereIn('pi_id', $piIds);
            }
            if(count($bookingIds) > 0) {
                $piInfo->whereIn('booking_id', $piIds);
            }

            $piInfo->map(function ($q) use ($getColor, $getOrder) {
                $q->order_no = $getOrder[$q->order_id]->order_code ?? null;
                $q->stl_no = $getOrder[$q->order_id]->stl_no ?? null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name ?? null;
                $q->addt_clr_name = $getColor[$q->clr_id]->clr_addt_name ?? null;
                return $q;
            });
            // dd($piInfo);
            $stInventory = [];
            if (count($getOrdIds) > 0) {
                $stInventory = DB::table('mbm_store_inventory.st_inventory as si')
                    ->select('si.id as inv_id', 'si.roll', 'bin_id', 'is_shade_approve')
                    ->whereIn('si.order_id', $getOrdIds)
                    ->whereNotNull('si.roll')
                    ->get()
                    ->keyBy('roll');
            }
            // dd($stInventory);

            $orderInfo = collect($orderInfo)->map(function ($q) use ($getOrder) {
                if (!isset($q->order_code)) {
                    $q->order_code = $getOrder[$q->order_id]->order_code ?? '';
                    $q->stl_no = $getOrder[$q->order_id]->stl_no ?? '';
                    $q->stl_id = $getOrder[$q->order_id]->stl_id ?? '';
                }
                $q->qty = $getOrder[$q->order_id]->order_qty ?? $q->qty;
                return $q;
            });

            // Map rolls with additional data
            // dd($orderPoData);

            $rolls = $rolls->map(function ($roll) use ($stInventory, $getOrder, $getArticle, $b_id, $orderPoData, $getGiChildPi, $gate_info, $rollWiseFiles) {
                // $roll->is_shade_approve = $stInventory[$roll->roll_no]->is_shade_approve ?? null;
                $roll->shade_approve = null;
                if ($roll->is_shade_approve == 1) {
                    $roll->shade_approve = 'Yes';
                }
                if ($roll->is_shade_approve == 0) {
                    $roll->shade_approve = 'No';
                }
                $roll->is_bin = !is_null($roll->inv_id) ? 'Yes' : 'No';
                $roll->inv_id = $roll->inv_id;
                $roll->sup_id = $gate_info[$roll->gate_in_id] ? $gate_info[$roll->gate_in_id]['sup_id'] : null;
                $roll->act_yds = (float)$roll->act_yds > 0 ? $roll->act_yds : $roll->inv_yds;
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
                $addColorName = $roll->aw_clr_addt_name != null ? ' (' . $roll->aw_clr_addt_name . ')' : null;
                $roll->group_name = ($roll->group_name == '' || $roll->group_name == null) ? null : $roll->group_name;
                $roll->group_filter = $roll->group_name ?? '(Blank)';
                $roll->shade = ($roll->shade == '' || $roll->shade == null) ? null : $roll->shade;
                $roll->shade_filter = $roll->shade ?? '(Blank)';
                $roll->shrinkage_group = ($roll->shrinkage_group == '' || $roll->shrinkage_group == null) ? null : $roll->shrinkage_group;
                $roll->shrinkage_filter = $roll->shrinkage_group ?? '(Blank)';

                $roll->remarks = ($roll->remarks == '' || $roll->remarks == null) ? null : $roll->remarks;
                $roll->remarks_filter = $roll->remarks ?? '(Blank)';
                $roll->aw_clr_name = ($roll->aw_clr_name == '' || $roll->aw_clr_name == null) ? null : $roll->aw_clr_name;
                $roll->color_filter = $roll->aw_clr_name ?? '(Blank)';
                $roll->full_color = $roll->color_filter . $addColorName;
                $roll->clr_art_id = $roll->aw_clr_id . '-' . $roll->art_id;
                $roll->act_width = ($roll->act_width == '' || $roll->act_width == null) ? null : $roll->act_width;
                $roll->width_filter = $roll->act_width ?? '(Blank)';
                $roll->relaxation = '';
                if ($roll->relaxation_status == 1) {
                    $roll->relaxation = 'requested for relaxation';
                } elseif ($roll->relaxation_status == 2) {
                    $roll->relaxation = 'issued for relaxation';
                }

                $order = $orderPoData->get($roll->order_id, '');
                $roll->clr_code = $roll->aw_clr_name;
                $roll->garment_qty = $order->order_qty ?? 0;
                $roll->clr_qty = $roll->garment_qty;
                $roll->clr_id = $roll->aw_clr_id;
                if ($order && isset($order->po_data[$roll->aw_clr_id])) {
                    $po = $order->po_data[$roll->aw_clr_id];
                    $roll->clr_qty = $po->clr_qty ?? $roll->garment_qty;
                    $roll->clr_code = $po->clr_name ?? $roll->aw_clr_name;
                }
                if ($roll->gi_details_id != null) {
                    $roll->cm_pi_details_id = $getGiChildPi[$roll->gi_details_id]->cm_pi_details_id ?? null;
                    if($roll->item_id == null) {
                        $roll->item_id = $getGiChildPi[$roll->gi_details_id]->mr_cat_item_id ?? null;
                    }
                    $roll->garment_qty = $getGiChildPi[$roll->gi_details_id]->garment_qty ?? $roll->garment_qty;
                    $roll->order_qty = $getGiChildPi[$roll->gi_details_id]->garment_qty ?? $roll->garment_qty;
                    $roll->clr_qty = $getGiChildPi[$roll->gi_details_id]->garment_qty ?? $roll->garment_qty;
                }
                // 
                $roll->gi_order_id = $roll->gi_order_id != null ? $roll->gi_order_id : $roll->order_id;
                $roll->gi_clr_id = $roll->gi_clr_id != null ? $roll->gi_clr_id : $roll->aw_clr_id;
                $roll->gi_ord_clr = $roll->gi_order_id . '-' . $roll->gi_clr_id;
                $roll->checked = false;
                $roll->mail_checked = false;
                // files
                if (isset($rollWiseFiles[$roll->roll_no])) {
                    $roll->file_name = implode(', ', array_column($rollWiseFiles[$roll->roll_no]->toArray(), 'file_name'));
                    $roll->file_filter_name = array_unique(array_column($rollWiseFiles[$roll->roll_no]->toArray(), 'file_name'));
                } else {
                    $roll->file_name = '';
                    $roll->file_filter_name = ['(Blank)'];
                }
                return $roll;
            });
            // dd($rolls);
            $shrinkage_sheet = $rolls->first()->wash_type;

            $shrinkage_group_id = collect($rolls)->pluck('shrinkage_group')->unique()->values()->toArray();
            if (count($shrinkage_group_id) > 0) {
                $shrinkageSheetQuery = DB::table('mbm_store_inventory.st_shrinkage_group')
                    ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($b_id == '68' && $shrinkage_sheet == '1') {
                    $shrinkageSheetQuery->where('buyer_id', $b_id);
                } else {
                    $shrinkageSheetQuery->where('buyer_id', 0);
                }
                $shrinkageSheetQuery->where('stage', 'one');
                $shrinkageSheet = $shrinkageSheetQuery->get()->keyBy('group');
            } else {
                $shrinkageSheet = collect([]);
            }

            if ($shrinkageSheet->count() > 0) {
                $shrinkageSheet = $shrinkageSheet->sortKeys();
            }
            
            // pi order allocation
            $piOrdAllow = collect($rolls)->groupBy('gi_ord_clr', true)
                ->map(function ($q) use ($getOrder, $getColor) {
                    $p = (object)[];
                    $ord = $q->first();
                    $clrName = $getColor[$ord->gi_clr_id]->clr_name ?? null;
                    $clrAddName = $getColor[$ord->gi_clr_id]->clr_addt_name ?? null;
                    $p->order_id = $ord->gi_order_id;
                    $p->clr_id = $ord->gi_clr_id;
                    $p->order_code = $getOrder[$ord->gi_order_id]->order_code ?? null;
                    $p->order_qty = $getOrder[$ord->gi_order_id]->order_qty ?? 0;
                    $p->stl_no = $getOrder[$ord->gi_order_id]->stl_no ?? null;
                    $p->clr_name = $clrName . ' ' . $clrAddName;
                    $p->roll = $q->count() ?? 0;
                    $p->yds = $q->sum('act_yds') ?? 0;
                    return $p;
                });

            // dd($orderInfo);
            $rollSummary = collect($rolls)->groupBy('order_id')->map(function ($q) {
                $p = (object)[];
                $p->order_no = collect($q)->first()->order_no;
                $p->clr_qty = collect($q)->first()->garment_qty;
                $p->clr_code = $q->pluck('clr_code')->unique()->implode(', ');
                $p->shades = $q->sortBy('shade_filter')->pluck('shade_filter')->unique()->implode(', ');
                $p->shrinkages = $q->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->implode(', ');
                $p->total_yds = round($q->sum('act_yds'), 2) ?? 0;
                $p->total_roll = $q->count() ?? 0;
                $p->total_approval_yds = round($q->where('is_bin', 'Yes')->sum('act_yds'), 2) ?? 0;
                $p->total_approval_roll = $q->where('is_bin', 'Yes')->count() ?? 0;
                return $p;
            })->values();
            $result['roll_summary'] = $rollSummary;
            $result['shadeList'] = collect($rolls)->sortBy('shade_filter')->pluck('shade_filter')->unique()->values()->toArray() ?? [];

            $result['groupList'] = collect($rolls)->pluck('group_filter')->unique()->values()->toArray() ?? [];
            $result['shrinkageList'] = collect($rolls)->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->values()->toArray() ?? [];
            $result['orderData'] = collect($orderInfo)->keyBy('order_id')->values()->toArray();
            $result['orderList'] = collect($rolls)->pluck('order_filter')->unique()->values()->toArray();

            $result['widthList'] = collect($rolls)->sortBy('width_filter')->pluck('width_filter')->unique()->values()->toArray();
            // $result['widthList'] = collect($rolls)->groupBy('width_filter', true)->map(function($clr, $ck){
            //     $c = (object)[];
            //     $c->label = $ck;
            //     $c->value = $ck;
            //     return $c;
            // })->values();
            $result['remarksList'] = collect($rolls)->pluck('remarks_filter')->unique()->values()->toArray();
            $fileData = $rolls->pluck('file_filter_name');
            $result['filesList'] = $fileData->flatten()->unique()->values()->toArray();
            $result['approvalList'] = collect($rolls)->pluck('is_bin')->unique()->values()->toArray();
             $result['shadeApprovalList'] = collect($rolls)->pluck('shade_approve')->unique()->values()->toArray();
            $result['rollList'] = collect($rolls)->pluck('roll_no')->unique()->values()->toArray();
            $result['rolls'] = $rolls;
            $result['articleList'] = collect($rolls)->pluck('art_name_filter')->unique()->values()->toArray();
            // $result['colorList'] = collect($rolls)->pluck('color_filter')->unique()->values()->toArray();
            $result['colorList'] = collect($rolls)->groupBy('color_filter', true)->map(function ($clr, $ck) {
                $c = (object)[];
                $c->label = $clr->first()->full_color;
                $c->value = $ck;
                $c->clr_id = $clr->first()->aw_clr_id;
                return $c;
            })->values();
            $result['clrArtList'] = collect($rolls)->groupBy('clr_art_id', true)->map(function ($clr_art, $ck) {
                $c = (object)[];
                $c->label = $clr_art->first()->art_name != null ? $clr_art->first()->full_color . '#Art-' . $clr_art->first()->art_name : $clr_art->first()->full_color;
                $c->value = $ck;
                $c->clr_id = $clr_art->first()->aw_clr_id;
                $c->art_id = $clr_art->first()->art_id;
                return $c;
            })->values();

            $result['shrinkageWiseRoll'] = collect($rolls)->sortBy('shrinkage_filter')->groupBy('shrinkage_filter', true)
                ->map(function ($q) {
                    $p = (object)[];
                    $p->qty = round($q->sum('act_yds'), 2);
                    $p->count = $q->count();
                    return $p;
                });
            // dd($piInfo);
            $data['type'] = 'success';
            $data['values'] = $result;
            $data['shrinkage_sheet'] = $shrinkageSheet;
            $data['pi_info'] = $piInfo;
            $data['order_clr_info'] = $orderPoData;
            $data['pi_order_clr_info'] = $piOrdAllow;
            // dd($data['order_clr_info']);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function challanRollsOld(Request $request)
    {
        $data['type'] = 'error';
        $unit_id = $request->unit_id;
        $challans = $request->challans;
        if ($challans == null) {
            $data['message'] = 'No challan selected, please make sure it';
            return $data;
        }
        $data = [];
        $result = [];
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
            $consignmentGateIn = collect($challanList)->where('direct_status', 0)->pluck('gi_id')->flatten()->unique()->all();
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
            // roll files
            $query = DB::table('mbm_store_inventory.cca_shade_shrinkage_files as f')
                ->select('f.name as file_name', 'r.roll_no')
                ->leftJoin('mbm_store_inventory.cca_shade_shrinkage_rolls as r', 'f.id', '=', 'r.cca_shade_shrinkage_file_id')
                ->where('f.unit_id', $request->unit_id);

            if (count($giInIds) > 0) {
                $bindings = array_map(function ($id) {
                    return json_encode([$id]);
                }, $giInIds);
                $rawQuery = implode(' OR ', array_fill(0, count($giInIds), 'JSON_CONTAINS(f.challans, ?)'));
                $query->whereRaw($rawQuery, $bindings);
            }

            $rollFiles = $query->get();
            $rollWiseFiles = collect($rollFiles)->groupBy('roll_no', true);

            // Extract order IDs
            $ordIds = collect($orderInfo)->pluck('order_id')->values();
            // get ref
            $orderRef = DB::table('mr_order_ref_liability')
                ->select('order_id', 'qty', 'meta_data', 'master_order_id')
                ->whereIn('master_order_id', $ordIds)
                // ->where('qty', '<', 0)
                ->get();

            $orderRefWiseQty = collect($orderRef)->groupBy('order_id', true)->map(function ($q, $oid) {
                return $q->sum('qty') ?? 0;
            });
            // dd($orderRef);
            $orderKeyList = collect($orderInfo)->keyBy('order_id');
            $refOrd = [];
            foreach ($orderRef as $key => $refOrder) {
                $metaData = (array)json_decode($refOrder->meta_data);
                $getOrd = $orderKeyList[$refOrder->master_order_id] ?? '';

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
                    'fcr.shrinkage_group',
                    'fcr.shade',
                    'fcr.remarks',
                    'fcr.aw_clr_id',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_addt_name',
                    'fcr.inv_width',
                    'fcr.inv_yds',
                    'fcr.stl_id',
                    'fcr.order_id',
                    'fcr.po_id',
                    'fcr.art_id',
                    'fcr.lot_no',
                    'fcr.group_name',
                    'fcr.act_width',
                    'fcr.relaxation_status',
                    'fcr.gi_order_id',
                    'fcr.gi_clr_id',
                    'fcr.act_yds',
                    'fcr.inv_mtr',
                    'fcr.item_id',
                    'fcr.avg_shrinkage_length',
                    'fcr.avg_shrinkage_width',
                    'fcr.wash_type',
                    DB::raw("CONCAT(aw_clr_name, '-', IFNULL (aw_clr_addt_name, '')) as color_name"),
                    'inv.id as inv_id',
                    'inv.bin_id',
                    'inv.is_shade_approve'
                )
                ->leftJoin("mbm_store_inventory.st_inventory as inv", "inv.roll", "fcr.roll_no")
                ->whereIn('fcr.gi_id', $giInIds)
                ->where('fcr.unit_id', $request->unit_id)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE])
                ->groupBy('fcr.roll_no')
                ->orderBy('fcr.roll_no', 'ASC')
                ->get();

            $getRollOrdIds = collect($rolls)->whereNotNull('order_id')->pluck('order_id')->unique()->values()->toArray();
            $ordIds = isset($ordIds) ? $ordIds->toArray() : [];
            if (!empty($getRollOrdIds)) {
                $ordIds = array_unique(array_merge($ordIds, $getRollOrdIds));
            }

            $getGiDetails = collect($rolls)->pluck('gi_details_id')->unique()->values();
            $getGiChildPi = [];
            if (count($getGiDetails) > 0) {
                $getGiChildPi = DB::table('mbm_store_inventory.gate_in_details')
                    ->select('id', 'cm_pi_details_id', 'mr_cat_item_id', 'garment_qty')
                    ->whereIn('id', $getGiDetails)
                    ->get()
                    ->keyBy('id');
            }

            // Group rolls by order ID and color
            $rollOrdClr = $rolls->groupBy('order_id')->map(function ($items) {
                return $items->pluck('aw_clr_id', 'aw_clr_name')->unique();
            });
            $getColor = material_color_by_id();
            // Retrieve purchase orders
            $getPO = DB::table('mr_purchase_order as p')
                ->select('p.mr_order_entry_order_id', 'p.clr_id', 'c.clr_name', 'c.clr_addt_name', DB::raw('SUM(p.po_qty) as clr_qty'))
                ->leftJoin('mr_material_color as c', 'p.clr_id', '=', 'c.clr_id')
                ->whereIn('mr_order_entry_order_id', $ordIds)
                ->groupBy('mr_order_entry_order_id', 'clr_name')
                ->get()
                ->groupBy('mr_order_entry_order_id');

            // Prepare order data
            $getOrder = DB::table('mr_order_entry as o')
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->whereIn('o.order_id', $ordIds)
                ->select('o.order_code', 'o.order_id', 'o.mr_style_stl_id as stl_id', 's.stl_no', 'o.order_qty', 'o.order_delivery_date', 's.mr_season_se_id as se_id')
                ->get()
                ->keyBy('order_id');

            $piIds = collect($orderInfo)->pluck('pi_id')->unique()->values();
            $itemIds = collect($orderInfo)->pluck('item_id')->unique()->values();
            $stlIds = collect($getOrder)->pluck('stl_id')->unique()->values();
            $stlColors = DB::table('mr_style_color')
                ->select('stl_id', 'clr_id')
                ->whereIn('stl_id', $stlIds)
                ->get()
                ->groupBy('stl_id', true);

            $pi = DB::table('cm_pi_master as p')
                ->select(
                    'p.id as pi_id',
                    'p.pi_no',
                    'pd.order_id',
                    // 'pd.consumption',
                    'pd.mr_cat_item_id as item_id',
                    DB::raw('COALESCE(psd.clr_id, pd.clr_id) as clr_id'),
                    DB::raw('COALESCE(psd.pi_qty, pd.pi_qty) as pi_qty'),
                    DB::raw('COALESCE(psd.pi_unit_consumption, pd.consumption) as consumption'),
                    DB::raw('COALESCE(psd.garment_qty, pd.garments_qty) as garments_qty'),
                    DB::raw("CONCAT(p.id, '-', pd.order_id, '-', pd.mr_cat_item_id, '-', COALESCE(psd.clr_id, pd.clr_id)) as pi_key")
                )
                ->leftJoin('cm_pi_details as pd', 'p.id', '=', 'pd.pi_id')
                ->leftJoin('cm_pi_size_details as psd', 'pd.id', '=', 'psd.cm_pi_details_id')
                // ->whereIn('p.id', $piIds)
                ->whereIn('pd.mr_cat_item_id', $itemIds)
                ->whereIn('pd.order_id', $ordIds)
                ->get();
            // get stock data
            $getStock = DB::table('mbm_store_inventory.st_stocks')
                ->select('order_id', 'clr_id', DB::raw('SUM(receive_qty) as stock_qty'))
                ->whereIn('order_id', $ordIds)
                ->where('unit_id', $request->unit_id)
                ->whereIn('item_id', $itemIds)
                ->groupBy('order_id', 'clr_id')
                ->get();
            $ordStock = $getStock->reduce(function ($carry, $item) {
                $carry[$item->order_id][$item->clr_id] = $carry[$item->order_id][$item->clr_id] ?? 0;
                $carry[$item->order_id][$item->clr_id] += $item->stock_qty;
                return $carry;
            }, []);
            
            $orderWisePi = collect($pi)->groupBy('order_id', true);
            $orderPoData = collect($getOrder)->map(function ($order) use ($getPO, $orderWisePi, $getColor, $pi, $stlColors, $ordStock) {
                $poData = $getPO[$order->order_id] ?? '';
                $ordPiData = $orderWisePi->get($order->order_id, collect());
                $piData = collect($ordPiData)->whereNotIn('clr_id', [0,'']);
                $orderStock = $ordStock[$order->order_id]??collect([]);
                if ($poData == '') {
                    $order->clr_data = collect($piData)->groupBy('clr_id', true)
                        ->map(function ($c) use ($getColor, $orderStock) {
                            $clr = (object)[];
                            $clr->clr_id = $c->first()->clr_id;
                            $clr->clr_name = $getColor[$clr->clr_id]->clr_name ?? null;
                            $clr->clr_addt_name = $getColor[$clr->clr_id]->clr_addt_name ?? null;
                            $clr->color = $clr->clr_name;
                            $clr->clr_name = $clr->clr_name . ' - ' . $clr->clr_addt_name;
                            $clr->clr_qty = $c->sum('garments_qty') ?? 0;
                            $clr->consumption = $c->where('consumption', '>', 0)->avg('consumption') ?? 0;
                            $clr->receive_qty = $orderStock[$clr->clr_id]??0;
                            return $clr;
                        })->values();
                } else {
                    $clrPidata = collect($piData)->pluck('consumption', 'clr_id');
                    $clrFirstCon = collect($piData)->max('consumption') ?? collect($pi)->max('consumption');
                    $order->clr_data = collect($poData)->groupBy('clr_name', true)
                        ->map(function ($c) use ($clrPidata, $clrFirstCon, $orderStock) {
                            $clr = (object)[];
                            $clr->clr_id = $c->first()->clr_id;
                            $clr->clr_name = $c->first()->clr_name;
                            $clr->clr_addt_name = $c->first()->clr_addt_name;
                            $clr->color = $clr->clr_name;
                            $clr->clr_name = $clr->clr_name . ' - ' . $clr->clr_addt_name;
                            $clr->clr_qty = $c->sum('clr_qty') ?? 0;
                            $clr->consumption = $clrPidata[$clr->clr_id] ?? $clrFirstCon;
                            $clr->receive_qty = $orderStock[$clr->clr_id]??0;
                            return $clr;
                        })->values();
                }
                $alClr = collect($order->clr_data)->pluck('clr_id')->unique()->values();
                $stlClrData = $stlColors[$order->stl_id]??null;
                if(count($alClr) > 0 && $stlClrData != null){
                    $stlClrData = collect($stlClrData)->whereNotIn('clr_id', $alClr);
                }
                $order->stl_clr_info = [];
                if($stlClrData != null){
                    // $order->clr_data = collect($stlClrData)->groupBy('clr_id', true)
                    $styleClrData = collect($stlClrData)->groupBy('clr_id', true)
                        ->map(function ($c) use ($getColor, $order, $pi, $ordPiData) {
                            $clr = (object)[];
                            $clr->clr_id = $c->first()->clr_id;
                            $clr->clr_name = $getColor[$clr->clr_id]->clr_name ?? null;
                            $clr->clr_addt_name = $getColor[$clr->clr_id]->clr_addt_name ?? null;
                            $clr->color = $clr->clr_name;
                            $clr->clr_name = $clr->clr_name . ' - ' . $clr->clr_addt_name;
                            $clr->clr_qty = count($order->clr_data) > 0?0:($order->order_qty ?? 0);
                            $clr->consumption = collect($ordPiData)->max('consumption') ?? collect($pi)->max('consumption');
                            return $clr;
                        })->values();
                    // if(count($order->clr_data) > 0 && count($styleClrData) > 0){
                    //     $order->clr_data = collect($order->clr_data)->merge($styleClrData);
                    // }elseif(count($order->clr_data) == 0 && count($styleClrData) > 0){
                    //     $order->clr_data = $styleClrData;
                    // }

                    $order->stl_clr_info = collect($styleClrData)->map(function ($q) {
                        $p = (object)[];
                        $p->clr_id = $q->clr_id;
                        $p->clr_name = $q->clr_name;
                        return $p;
                    })->values()->all();
                }

                $order->clr_info = collect($order->clr_data)->map(function ($q) {
                    $p = (object)[];
                    $p->clr_id = $q->clr_id;
                    $p->clr_name = $q->clr_name;
                    return $p;
                })->values()->all();
                $order->consumption = $piData->avg('consumption') ?? collect($pi)->max('consumption');
                $order->clr_count = count($order->clr_info) + 1 ?? 1;
                $order->clr_qty = $order->clr_data->sum('clr_qty') ?? 0;
                return $order;
            })->keyBy('order_id');
            // dd($orderPoData);
            // Retrieve order IDs and related data
            $getOrdIds = null_clean_array($rolls->pluck('order_id')->unique()->toArray());
            // dd($getOrdIds);
            $getArticle = article_by_id();
            $piInfo = collect($pi)->whereIn('pi_id', $piIds)->map(function ($q) use ($getColor, $getOrder) {
                $q->order_no = $getOrder[$q->order_id]->order_code ?? null;
                $q->stl_no = $getOrder[$q->order_id]->stl_no ?? null;
                $q->clr_name = $getColor[$q->clr_id]->clr_name ?? null;
                $q->addt_clr_name = $getColor[$q->clr_id]->clr_addt_name ?? null;
                return $q;
            });

            $stInventory = [];
            if (count($getOrdIds) > 0) {
                $stInventory = DB::table('mbm_store_inventory.st_inventory as si')
                    ->select('si.id as inv_id', 'si.roll', 'bin_id', 'is_shade_approve')
                    ->whereIn('si.order_id', $getOrdIds)
                    ->whereNotNull('si.roll')
                    ->get()
                    ->keyBy('roll');
            }
            // dd($stInventory);

            $orderInfo = collect($orderInfo)->map(function ($q) use ($getOrder) {
                if (!isset($q->order_code)) {
                    $q->order_code = $getOrder[$q->order_id]->order_code ?? '';
                    $q->stl_no = $getOrder[$q->order_id]->stl_no ?? '';
                    $q->stl_id = $getOrder[$q->order_id]->stl_id ?? '';
                }
                $q->qty = $getOrder[$q->order_id]->order_qty ?? $q->qty;
                return $q;
            });

            // Map rolls with additional data
            // dd($orderPoData);

            $rolls = $rolls->map(function ($roll) use ($stInventory, $getOrder, $getArticle, $b_id, $orderPoData, $getGiChildPi, $gate_info, $rollWiseFiles) {
                // $roll->is_shade_approve = $stInventory[$roll->roll_no]->is_shade_approve ?? null;
                $roll->shade_approve = null;
                if ($roll->is_shade_approve == 1) {
                    $roll->shade_approve = 'Yes';
                }
                if ($roll->is_shade_approve == 0) {
                    $roll->shade_approve = 'No';
                }
                $roll->is_bin = !is_null($roll->inv_id) ? 'Yes' : 'No';
                $roll->inv_id = $roll->inv_id;
                $roll->sup_id = $gate_info[$roll->gate_in_id] ? $gate_info[$roll->gate_in_id]['sup_id'] : null;
                $roll->act_yds = (float)$roll->act_yds > 0 ? $roll->act_yds : $roll->inv_yds;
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
                $addColorName = $roll->aw_clr_addt_name != null ? ' (' . $roll->aw_clr_addt_name . ')' : null;
                $roll->group_name = ($roll->group_name == '' || $roll->group_name == null) ? null : $roll->group_name;
                $roll->group_filter = $roll->group_name ?? '(Blank)';
                $roll->shade = ($roll->shade == '' || $roll->shade == null) ? null : $roll->shade;
                $roll->shade_filter = $roll->shade ?? '(Blank)';
                $roll->shrinkage_group = ($roll->shrinkage_group == '' || $roll->shrinkage_group == null) ? null : $roll->shrinkage_group;
                $roll->shrinkage_filter = $roll->shrinkage_group ?? '(Blank)';

                $roll->remarks = ($roll->remarks == '' || $roll->remarks == null) ? null : $roll->remarks;
                $roll->remarks_filter = $roll->remarks ?? '(Blank)';
                $roll->aw_clr_name = ($roll->aw_clr_name == '' || $roll->aw_clr_name == null) ? null : $roll->aw_clr_name;
                $roll->color_filter = $roll->aw_clr_name ?? '(Blank)';
                $roll->full_color = $roll->color_filter . $addColorName;
                $roll->clr_art_id = $roll->aw_clr_id . '-' . $roll->art_id;
                $roll->act_width = ($roll->act_width == '' || $roll->act_width == null) ? null : $roll->act_width;
                $roll->width_filter = $roll->act_width ?? '(Blank)';
                $roll->relaxation = '';
                if ($roll->relaxation_status == 1) {
                    $roll->relaxation = 'requested for relaxation';
                } elseif ($roll->relaxation_status == 2) {
                    $roll->relaxation = 'issued for relaxation';
                }

                $order = $orderPoData->get($roll->order_id, '');
                $roll->clr_code = $roll->aw_clr_name;
                $roll->garment_qty = $order->order_qty ?? 0;
                $roll->clr_qty = $roll->garment_qty;
                $roll->clr_id = $roll->aw_clr_id;
                if ($order && isset($order->po_data[$roll->aw_clr_id])) {
                    $po = $order->po_data[$roll->aw_clr_id];
                    $roll->clr_qty = $po->clr_qty ?? $roll->garment_qty;
                    $roll->clr_code = $po->clr_name ?? $roll->aw_clr_name;
                }
                if ($roll->gi_details_id != null) {
                    $roll->cm_pi_details_id = $getGiChildPi[$roll->gi_details_id]->cm_pi_details_id ?? null;
                    $roll->item_id = $getGiChildPi[$roll->gi_details_id]->mr_cat_item_id ?? null;
                    $roll->garment_qty = $getGiChildPi[$roll->gi_details_id]->garment_qty ?? $roll->garment_qty;
                    $roll->order_qty = $getGiChildPi[$roll->gi_details_id]->garment_qty ?? $roll->garment_qty;
                    $roll->clr_qty = $getGiChildPi[$roll->gi_details_id]->garment_qty ?? $roll->garment_qty;
                }
                // 
                $roll->gi_order_id = $roll->gi_order_id != null ? $roll->gi_order_id : $roll->order_id;
                $roll->gi_clr_id = $roll->gi_clr_id != null ? $roll->gi_clr_id : $roll->aw_clr_id;
                $roll->gi_ord_clr = $roll->gi_order_id . '-' . $roll->gi_clr_id;
                $roll->checked = false;
                $roll->mail_checked = false;
                // files
                if (isset($rollWiseFiles[$roll->roll_no])) {
                    $roll->file_name = implode(', ', array_column($rollWiseFiles[$roll->roll_no]->toArray(), 'file_name'));
                    $roll->file_filter_name = array_unique(array_column($rollWiseFiles[$roll->roll_no]->toArray(), 'file_name'));
                } else {
                    $roll->file_name = '';
                    $roll->file_filter_name = ['(Blank)'];
                }
                return $roll;
            });
            
            $shrinkage_sheet = $rolls->first()->wash_type;

            $shrinkage_group_id = collect($rolls)->pluck('shrinkage_group')->unique()->values()->toArray();
            if (count($shrinkage_group_id) > 0) {
                $shrinkageSheetQuery = DB::table('mbm_store_inventory.st_shrinkage_group')
                    ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($b_id == '68' && $shrinkage_sheet == '1') {
                    $shrinkageSheetQuery->where('buyer_id', $b_id);
                } else {
                    $shrinkageSheetQuery->where('buyer_id', 0);
                }
                $shrinkageSheetQuery->where('stage', 'one');
                $shrinkageSheet = $shrinkageSheetQuery->get()->keyBy('group');
            } else {
                $shrinkageSheet = collect([]);
            }

            if ($shrinkageSheet->count() > 0) {
                $shrinkageSheet = $shrinkageSheet->sortKeys();
            }
            
            // pi order allocation
            $piOrdAllow = collect($rolls)->groupBy('gi_ord_clr', true)
                ->map(function ($q) use ($getOrder, $getColor) {
                    $p = (object)[];
                    $ord = $q->first();
                    $clrName = $getColor[$ord->gi_clr_id]->clr_name ?? null;
                    $clrAddName = $getColor[$ord->gi_clr_id]->clr_addt_name ?? null;
                    $p->order_id = $ord->gi_order_id;
                    $p->clr_id = $ord->gi_clr_id;
                    $p->order_code = $getOrder[$ord->gi_order_id]->order_code ?? null;
                    $p->order_qty = $getOrder[$ord->gi_order_id]->order_qty ?? 0;
                    $p->stl_no = $getOrder[$ord->gi_order_id]->stl_no ?? null;
                    $p->clr_name = $clrName . ' ' . $clrAddName;
                    $p->roll = $q->count() ?? 0;
                    $p->yds = $q->sum('act_yds') ?? 0;
                    return $p;
                });

            // dd($orderInfo);
            $rollSummary = collect($rolls)->groupBy('order_id')->map(function ($q) {
                $p = (object)[];
                $p->order_no = collect($q)->first()->order_no;
                $p->clr_qty = collect($q)->first()->garment_qty;
                $p->clr_code = $q->pluck('clr_code')->unique()->implode(', ');
                $p->shades = $q->sortBy('shade_filter')->pluck('shade_filter')->unique()->implode(', ');
                $p->shrinkages = $q->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->implode(', ');
                $p->total_yds = round($q->sum('act_yds'), 2) ?? 0;
                $p->total_roll = $q->count() ?? 0;
                $p->total_approval_yds = round($q->where('is_bin', 'Yes')->sum('act_yds'), 2) ?? 0;
                $p->total_approval_roll = $q->where('is_bin', 'Yes')->count() ?? 0;
                return $p;
            })->values();
            $result['roll_summary'] = $rollSummary;
            $result['shadeList'] = collect($rolls)->sortBy('shade_filter')->pluck('shade_filter')->unique()->values()->toArray() ?? [];

            $result['groupList'] = collect($rolls)->pluck('group_filter')->unique()->values()->toArray() ?? [];
            $result['shrinkageList'] = collect($rolls)->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->values()->toArray() ?? [];
            $result['orderData'] = collect($orderInfo)->keyBy('order_id')->values()->toArray();
            $result['orderList'] = collect($rolls)->pluck('order_filter')->unique()->values()->toArray();

            $result['widthList'] = collect($rolls)->sortBy('width_filter')->pluck('width_filter')->unique()->values()->toArray();
            // $result['widthList'] = collect($rolls)->groupBy('width_filter', true)->map(function($clr, $ck){
            //     $c = (object)[];
            //     $c->label = $ck;
            //     $c->value = $ck;
            //     return $c;
            // })->values();
            $result['remarksList'] = collect($rolls)->pluck('remarks_filter')->unique()->values()->toArray();
            $fileData = $rolls->pluck('file_filter_name');
            $result['filesList'] = $fileData->flatten()->unique()->values()->toArray();
            $result['approvalList'] = collect($rolls)->pluck('is_bin')->unique()->values()->toArray();
             $result['shadeApprovalList'] = collect($rolls)->pluck('shade_approve')->unique()->values()->toArray();
            $result['rollList'] = collect($rolls)->pluck('roll_no')->unique()->values()->toArray();
            $result['rolls'] = $rolls;
            $result['articleList'] = collect($rolls)->pluck('art_name_filter')->unique()->values()->toArray();
            // $result['colorList'] = collect($rolls)->pluck('color_filter')->unique()->values()->toArray();
            $result['colorList'] = collect($rolls)->groupBy('color_filter', true)->map(function ($clr, $ck) {
                $c = (object)[];
                $c->label = $clr->first()->full_color;
                $c->value = $ck;
                $c->clr_id = $clr->first()->aw_clr_id;
                return $c;
            })->values();
            $result['clrArtList'] = collect($rolls)->groupBy('clr_art_id', true)->map(function ($clr_art, $ck) {
                $c = (object)[];
                $c->label = $clr_art->first()->art_name != null ? $clr_art->first()->full_color . '#Art-' . $clr_art->first()->art_name : $clr_art->first()->full_color;
                $c->value = $ck;
                $c->clr_id = $clr_art->first()->aw_clr_id;
                $c->art_id = $clr_art->first()->art_id;
                return $c;
            })->values();

            $result['shrinkageWiseRoll'] = collect($rolls)->sortBy('shrinkage_filter')->groupBy('shrinkage_filter', true)
                ->map(function ($q) {
                    $p = (object)[];
                    $p->qty = round($q->sum('act_yds'), 2);
                    $p->count = $q->count();
                    return $p;
                });
            // dd($result['shrinkageWiseRoll']);
            $data['type'] = 'success';
            $data['values'] = $result;
            $data['shrinkage_sheet'] = $shrinkageSheet;
            $data['pi_info'] = $piInfo;
            $data['order_clr_info'] = $orderPoData;
            $data['pi_order_clr_info'] = $piOrdAllow;
            // dd($data['order_clr_info']);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function filterRolls(Request $request)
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
            if (isset($filter['clr_art']) && $filter['clr_art'] != null && count($filter['clr_art']) > 0) {
                $rolls = collect($rolls)->whereIn('clr_art_id', $filter['clr_art']);
            }
            if (isset($filter['child_colors']) && $filter['child_colors'] != null && count($filter['child_colors']) > 0) {
                $rolls = collect($rolls)->whereIn('color_filter', $filter['child_colors']);
            }
            if (isset($filter['orders']) && $filter['orders'] != null && count($filter['orders']) > 0) {
                $rolls = collect($rolls)->whereIn('order_filter', $filter['orders']);
            }
            if (isset($filter['articles']) && $filter['articles'] != null && count($filter['articles']) > 0) {
                $rolls = collect($rolls)->whereIn('art_name_filter', $filter['articles']);
            }
            /*$result['shrinkageWiseRoll'] = collect($rolls)->sortBy('shrinkage_filter')->groupBy('shrinkage_filter', true)
                ->map(function($q){
                    return $q->count();
                });*/
            
            $result['shrinkageWiseRoll'] = collect($rolls)->sortBy('shrinkage_filter')->groupBy('shrinkage_filter', true)
                ->map(function ($q) {
                    $p = (object)[];
                    $p->qty = round($q->sum('act_yds'), 2);
                    $p->count = $q->count();
                    return $p;
                });
            $result['roll_summary'] = collect($rolls)->groupBy('order_id')->map(function ($q) {
                $p = (object)[];
                $p->order_no = is_array(collect($q)->first()) ? collect($q)->first()['order_no'] : collect($q)->first()->order_no;

                $clrQty = collect($q)->groupBy('clr_id')->map(function ($c) {
                    return ['qty' => is_array($c->first()) ? $c->first()['clr_qty'] : $c->first()->clr_qty];
                });
                $p->clr_qty = collect($clrQty)->sum('qty') ?? 0;
                $p->clr_code = $q->pluck('clr_code')->unique()->implode(',');
                $p->shades = $q->sortBy('shade_filter')->pluck('shade_filter')->unique()->implode(',');
                $p->shrinkages = $q->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->implode(',');
                $p->total_yds = round($q->sum('act_yds'), 2) ?? 0;
                $p->total_roll = $q->count() ?? 0;
                $p->total_approval_yds = round($q->where('is_bin', 'Yes')->sum('act_yds'), 2) ?? 0;
                $p->total_approval_roll = $q->where('is_bin', 'Yes')->count() ?? 0;
                return $p;
            })->values();
            if (isset($filter['approved']) && $filter['approved'] != null && count($filter['approved']) > 0) {
                $rolls = collect($rolls)->whereIn('is_bin', $filter['approved']);
                $flag = 1;
            }
            if (isset($filter['shade_approve']) && $filter['shade_approve'] != null && count($filter['shade_approve']) > 0) {
                $rolls = collect($rolls)->whereIn('shade_approve', $filter['shade_approve']);
                $flag = 1;
            }
            if (isset($filter['rolls']) && $filter['rolls'] != null && count($filter['rolls']) > 0) {
                $rolls = collect($rolls)->whereIn('roll_no', $filter['rolls']);
                $flag = 1;
            }
            if (isset($filter['shrinkages']) && $filter['shrinkages'] != null && count($filter['shrinkages']) > 0) {
                $rolls = collect($rolls)->whereIn('shrinkage_filter', $filter['shrinkages']);
                $flag = 1;
            }
            if (isset($filter['groups']) && $filter['groups'] != null && count($filter['groups']) > 0) {
                $rolls = collect($rolls)->whereIn('group_filter', $filter['groups']);
                $flag = 1;
            }
            if (isset($filter['widths']) && $filter['widths'] != null && count($filter['widths']) > 0) {
                $rolls = collect($rolls)->whereIn('width_filter', $filter['widths']);
                $flag = 1;
            }
            if (isset($filter['shades']) && $filter['shades'] != null && count($filter['shades']) > 0) {
                $rolls = collect($rolls)->whereIn('shade_filter', $filter['shades']);
                $flag = 1;
            }
            if (isset($filter['remarks']) && $filter['remarks'] != null && count($filter['remarks']) > 0) {
                $rolls = collect($rolls)->whereIn('remarks_filter', $filter['remarks']);
                $flag = 1;
            }
            if (isset($filter['files']) && $filter['files'] != null && count($filter['files']) > 0) {
                $rolls = $rolls->filter(function ($roll) use ($filter) {
                    return array_intersect($roll['file_filter_name'], $filter['files']);
                });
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
            $result['shadeList'] = collect($result['rolls'])->sortBy('shade_filter')->pluck('shade_filter')->unique()->values()->toArray() ?? [];
            $result['widthList'] = collect($result['rolls'])->sortBy('width_filter')->pluck('width_filter')->unique()->values()->toArray() ?? [];
            // $result['widthList'] = collect($result['rolls'])->groupBy('width_filter', true)->map(function($clr, $ck){
            //     $c = (object)[];
            //     $c->label = $ck;
            //     $c->value = $ck;
            //     return $c;
            // })->values();
            $result['groupList'] = collect($result['rolls'])->pluck('group_filter')->unique()->values()->toArray() ?? [];
            $result['shrinkageList'] = collect($result['rolls'])->sortBy('shrinkage_filter')->pluck('shrinkage_filter')->unique()->values()->toArray() ?? [];
            $result['orderData'] = collect($request->order_list);
            $result['orderList'] = collect($result['rolls'])->pluck('order_filter')->unique()->values()->toArray();
            /*if($flag == 1){
                $result['orderList'] = collect($rolls)->pluck('order_no')->unique()->values()->toArray();
            }else{
                $result['orderList'] = collect($request->order_list)->pluck('order_code')->values()->toArray();
            }*/
            // $result['colorList'] = collect($result['rolls'])->pluck('after_clr_group_name')->unique()->values()->toArray();
            $result['colorList'] = collect($result['rolls'])->groupBy('color_filter', true)->map(function ($clr, $ck) {
                $c = (object)[];
                $c->label = $clr->first()['full_color'] ?? $ck;
                $c->value = $ck;
                return $c;
            })->values();

            $result['articleList'] = collect($result['rolls'])->pluck('art_name_filter')->unique()->values()->toArray();
            $result['remarksList'] = collect($result['rolls'])->pluck('remarks_filter')->unique()->values()->toArray();
            $fileData = collect($result['rolls'])->pluck('file_filter_name');
            $result['filesList'] = $fileData->flatten()->unique()->values()->toArray();
            $result['approvalList'] = collect($result['rolls'])->pluck('is_bin')->unique()->values()->toArray();
             $result['shadeApprovalList'] = collect($result['rolls'])->pluck('shade_approve')->unique()->values()->toArray();
            $result['rollList'] = collect($result['rolls'])->pluck('roll_no')->unique()->values()->toArray();

            $data['type'] = 'success';
            $data['values'] = $result;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function updateRolls(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'fields.bom_id'          => 'required',
                'fields.item_id'         => 'required',
                'selected_roll_ids'      => 'required|array|min:1',
            ],
            [
                'fields.bom_id.required'     => 'Item not found',
                'fields.item_id.required'    => 'Item not found',
                'selected_roll_ids.required' => 'No roll selected',
                'selected_roll_ids.min'      => 'No roll select!',
            ]
        );

        if ($validator->fails()) {
            return [
                'type'    => 'error',
                'message' => $validator->errors()->first(),
            ];
        }
        // dd($request->all());
        $data['type'] = 'error';
        $input = $request->fields;
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $orderData = collect($request->order_data)->keyBy('order_id');
            $piData = collect($request->pi_info)->keyBy('order_id');
            $requestRolls = collect($request->rolls)->whereIn('roll_no', $request->selected_roll_ids)->where('is_bin', 'No');
            $getRolls = collect($requestRolls)->pluck('roll_no')->unique()->values();

            if (count($getRolls) == 0) {
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }
            $initialData = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->select('*')
                ->whereIn('roll_no', $requestRolls->pluck('roll_no')->unique()->toArray())
                ->get()
                ->keyBy('id');

            $initialDataForTracker = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('i.*', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id) as order_id"), 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
                ->leftJoin('mbm_store_inventory.st_inventory as i', 'f.roll_no', 'i.roll')
                ->leftJoin('mr_order_entry as o', 'o.order_id', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id)"))
                ->whereIn('f.roll_no', $requestRolls->pluck('roll_no')->unique()->toArray())
                ->get();
            // dd($piData[$input['order_id']]??null, $orderData[$input['order_id']]??null, $orderData);
            if ($input['order_id'] != null && $input['order_id'] != '') {
                $ordInfo = $orderData[$input['order_id']]??null;
                $piInfo = $piData[$input['order_id']]??null;
                $piIds = null;
                $bookingIds = null;
                if ($ordInfo == null) {
                    if($piInfo == null) {
                        $data['message'] = "Something is wrong, contact the IT team!";
                        return $data;
                    }
                    
                }

                if(!empty($ordInfo['cm_pi_details_id'])) {
                    $piIds = $orderData[$input['order_id']]['cm_pi_details_id'];
                    $getPiInfo = DB::table('cm_pi_details as pd')
                        ->leftJoin('cm_pi_size_details as psd', 'pd.id', 'psd.cm_pi_details_id')
                        ->select(
                            'pd.id as cm_pi_details_id', 
                            'pd.uom as pi_uom_id', 'pd.mr_cat_item_id', 'pd.order_id', 'pd.art_id', 'pd.size as cutable_witdh', 'pd.pi_id', 'pd.mr_order_bom_costing_booking_id', DB::raw("'order_costing' as bom_type"),
                            DB::raw("COALESCE(psd.pi_price, pd.pi_unit_price) as pi_unit_price"),
                            DB::raw("COALESCE(psd.clr_id, pd.clr_id) as clr_id"),
                            DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as import_child_pi_qty"),
                            DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as receive_qty"),
                            DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as act_qty"),
                            DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as pi_qty"),
                            DB::raw("COALESCE(psd.garment_qty, pd.garments_qty) as garment_qty"),
                            DB::raw("COALESCE(psd.pi_unit_consumption, pd.consumption) as consumption"),
                        )
                        ->where('pd.id', $piIds)
                        ->first();

                }elseif(!empty($ordInfo['booking_details_id'])) {
                    $bookingIds = $orderData[$input['order_id']]['booking_details_id'];
                    $getPiInfo = DB::table('mr_booking as pd')
                        ->leftJoin('mr_booking_details as psd', 'pd.id', 'psd.booking_id')
                        ->select(
                            'pd.id as booking_details_id', 
                            'pd.uom as pi_uom_id', 'pd.mr_cat_item_id', 'pd.order_id', 'pd.art_id', 'pd.size as cutable_witdh', 'pd.mr_order_bom_costing_booking_id', DB::raw("'order_costing' as bom_type"),
                            DB::raw("COALESCE(psd.price, pd.booking_unit_price) as pi_unit_price"),
                            DB::raw("COALESCE(psd.crl_id, pd.mr_material_color_id) as clr_id"),
                            DB::raw("COALESCE(psd.qty, pd.booking_qty) as import_child_pi_qty"),
                            DB::raw("COALESCE(psd.qty, pd.booking_qty) as receive_qty"),
                            DB::raw("COALESCE(psd.qty, pd.booking_qty) as act_qty"),
                            DB::raw("COALESCE(psd.qty, pd.booking_qty) as pi_qty"),
                            DB::raw("COALESCE(psd.garment_qty, pd.qty) as garment_qty"),
                            DB::raw("COALESCE(psd.unit_consumption, pd.booking_consumption) as consumption"),
                        )
                        ->where('pd.id', $bookingIds)
                        ->first();
                }else {
                    if(!empty($piInfo['pi_id'])) {
                        
                        $getPiInfo = DB::table('cm_pi_details as pd')
                            ->leftJoin('cm_pi_master as pm', 'pd.pi_id', 'pm.id')
                            ->leftJoin('cm_pi_size_details as psd', 'pd.id', 'psd.cm_pi_details_id')
                            ->select(
                                'pd.id as cm_pi_details_id', 
                                'pd.uom as pi_uom_id', 'pd.mr_cat_item_id', 'pd.order_id', 'pd.art_id', 'pd.size as cutable_witdh', 'pd.pi_id', 'pd.mr_order_bom_costing_booking_id', DB::raw("'order_costing' as bom_type"),
                                DB::raw("COALESCE(psd.pi_price, pd.pi_unit_price) as pi_unit_price"),
                                DB::raw("COALESCE(psd.clr_id, pd.clr_id) as clr_id"),
                                DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as import_child_pi_qty"),
                                DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as receive_qty"),
                                DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as act_qty"),
                                DB::raw("COALESCE(psd.pi_qty, pd.pi_qty) as pi_qty"),
                                DB::raw("COALESCE(psd.garment_qty, pd.garments_qty) as garment_qty"),
                                DB::raw("COALESCE(psd.pi_unit_consumption, pd.consumption) as consumption"),
                            )
                            ->where('pm.id', $piInfo['pi_id'])
                            ->where('pd.mr_cat_item_id', $piInfo['item_id'])
                            ->first();
                        $piIds = $getPiInfo->cm_pi_details_id??null;

                    }elseif(!empty($piInfo['booking_id'])) {
                        
                        $getPiInfo = DB::table('mr_booking as pd')
                            ->leftJoin('mr_booking_details as psd', 'pd.id', 'psd.booking_id')
                            ->select(
                                'pd.id as booking_details_id', 
                                'pd.uom as pi_uom_id', 'pd.mr_cat_item_id', 'pd.order_id', 'pd.art_id', 'pd.size as cutable_witdh', 'pd.mr_order_bom_costing_booking_id', DB::raw("'order_costing' as bom_type"),
                                DB::raw("COALESCE(psd.price, pd.booking_unit_price) as pi_unit_price"),
                                DB::raw("COALESCE(psd.crl_id, pd.mr_material_color_id) as clr_id"),
                                DB::raw("COALESCE(psd.qty, pd.booking_qty) as import_child_pi_qty"),
                                DB::raw("COALESCE(psd.qty, pd.booking_qty) as receive_qty"),
                                DB::raw("COALESCE(psd.qty, pd.booking_qty) as act_qty"),
                                DB::raw("COALESCE(psd.qty, pd.booking_qty) as pi_qty"),
                                DB::raw("COALESCE(psd.garment_qty, pd.qty) as garment_qty"),
                                DB::raw("COALESCE(psd.unit_consumption, pd.booking_consumption) as consumption"),
                            )
                            ->where('pd.booking_master_id', $piInfo['booking_id'])
                            ->where('pd.mr_cat_item_id', $piInfo['item_id'])
                            ->first();
                        $bookingIds = $getPiInfo->booking_details_id??null;
                    }else{
                        $data['message'] = "Something is wrong, contact the IT team!";
                        return $data;
                    }
                    
                }

                $getPiInfo->stl_id = $ordInfo['stl_id']??null;
                
                /*$getEmptyGiChild = collect($requestRolls)->whereNull('gi_details_id')->orWhere('gi_details_id', 0)->pluck('gate_in_id')->unique()->values();*/
                $getEmptyGiChild = collect($requestRolls)
                    ->filter(function ($item) {
                        return empty($item['gi_details_id']);
                    })
                    ->pluck('gate_in_id')
                    ->unique()
                    ->values();
                // dd($getEmptyGiChild);
                $giChildData = [];

                if (count($getEmptyGiChild) > 0) {
                    foreach ($getEmptyGiChild as $key => $gi) {
                        $giChildData[] = GateInDetails::updateOrCreate(
                            [
                                'gate_in_id' => $gi,
                                'cm_pi_details_id' => $piIds,
                                'booking_details_id' => $bookingIds,
                                'clr_id' => $getPiInfo->clr_id
                            ],
                            (array)$getPiInfo
                        );
                    }

                    $giChildDataKey = collect($giChildData)->map(function ($q) {
                        $refId = $q->cm_pi_details_id??$q->booking_details_id;
                        $q->gi_key = $q->gate_in_id . '-' . $refId;
                        return $q;
                    })->pluck('id', 'gi_key');
                }
            }

            // dd($requestRolls, $getEmptyGiChild);
            // check gate in child

            $getInv = DB::table('mbm_store_inventory.st_inventory')
                ->whereIn('roll', $getRolls)
                ->pluck('id', 'roll');
            $getFab = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->select('id', 'roll_no', 'gi_order_id')
                ->whereIn('roll_no', $getRolls)
                ->get()
                ->keyBy('roll_no');

            $updateFab = [];
            $updateInv = [];
            $getClr = material_color_by_id();
            $aw_clr_id = null;
            if ($input['clr_id'] != null && $input['clr_id'] != '') {
                $aw_clr_id = $input['clr_id'];
            }else if($input['stl_clr_id'] != null && $input['stl_clr_id'] != '') {
                $aw_clr_id = $input['stl_clr_id'];
            }
            if($aw_clr_id != null){
                $aw_clr_name = $getClr[$aw_clr_id]->clr_name ?? null;
                $aw_clr_addt_name = $getClr[$aw_clr_id]->clr_addt_name ?? null;
            }

            foreach ($requestRolls as $key => $roll) {
                $fabRoll = $getFab[$roll['roll_no']] ?? null;
                $fabId = $fabRoll->id??'';
                $p = [];

                if ($input['remarks'] != null && $input['remarks'] != '') {
                    $p['remarks'] = $input['remarks'];
                }
                if ($input['shade'] != null && $input['shade'] != '') {
                    $p['shade'] = $input['shade'];
                }
                if ($input['group'] != null && $input['group'] != '') {
                    $p['group_name'] = $input['group'];
                }
                if ($input['shrinkage_group'] != null && $input['shrinkage_group'] != '') {
                    $p['shrinkage_group'] = $input['shrinkage_group'];
                }
                if ($input['order_id'] != null && $input['order_id'] != '') {
                    $p['order_id'] = $input['order_id'];
                    $giOrdId = $fabRoll->gi_order_id??0;

                    if($p['order_id'] != $giOrdId) {
                        $p['assign_datetime'] = now();
                    }else{
                        $p['assign_datetime'] = null;
                    }
                    $gKey = $roll['gate_in_id'] . '-' . ($piIds??$bookingIds);
                    // $p['gi_details_id'] = $giChildDataKey[$gKey] ?? null;
                    $p['assign_bom_id'] = $input['bom_id'];
                    $p['item_id'] = $input['item_id'];
                }
                if ($aw_clr_id != null) {
                    $p['aw_clr_id'] = $aw_clr_id;
                    $p['aw_clr_name'] = $aw_clr_name;
                    $p['aw_clr_addt_name'] = preg_replace("/[\'\",!@#$%^&*()]/", " ", $aw_clr_addt_name);
                }

                
                // update/create inventory
                // $invId = $getInv[$roll['roll_no']] ?? '';
                // if (isset($p['order_id']) && $invId != '') {
                //     $updateInv[] = [
                //         'data' => [
                //             'order_id' => $p['order_id']
                //         ],
                //         'keyval' => $invId,
                //     ];
                // }
                // if (isset($p['item_id'])) {
                //     unset($p['item_id']);
                // }
                $p['act_width'] = $roll['act_width'];
                // check in details
                $gInDId = $giChildDataKey[$gKey] ?? null;
                
                /*if(!isset($roll['gi_details_id']) || ($gInDId != null && (isset($roll['gi_details_id']) && $gInDId != $roll['gi_details_id']) || (empty($p['gi_details_id']) && $gInDId != null))) {
                    $p['gi_details_id'] = $gInDId;
                    $roll['gi_details_id'] = $gInDId;
                }else {
                    $p['gi_details_id'] = $roll['gi_details_id'];
                }*/
                if (
                    !isset($roll['gi_details_id']) ||
                    ($gInDId !== null && (
                        $gInDId != ($roll['gi_details_id'] ?? null) ||
                        empty($p['gi_details_id'])
                    ))
                ) {
                    $p['gi_details_id'] = $gInDId;
                    $roll['gi_details_id'] = $gInDId;
                } else {
                    $p['gi_details_id'] = $roll['gi_details_id'];
                }

                
                // $p['before_wash_width'] = $roll['before_wash_width'];
                // update/create fabric
                if ($fabId != '') {
                    $updateFab[] = [
                        'data' => $p,
                        'keyval' => $fabId,
                    ];
                }
            }

            // dd($updateFab);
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
            // update inspection inventory
            // $chunkedInv = array_chunk($updateInv, 50);
            // foreach ($chunkedInv as $key => $update) {
            //     if(count($update) > 0){
            //         (new QueryExtra)
            //         ->table('mbm_store_inventory.st_inventory')
            //         ->whereKey('id')
            //         ->bulkup($update);
            //     }
            // }

            $mutatedData = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->select('*')
                ->whereIn('roll_no', $request->selected_roll_ids)
                ->get()
                ->keyBy('id');

            $mutatedDataTracker = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                ->select('i.*', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id) as order_id"), 'f.aw_clr_id', 'f.is_liability', 'f.roll_type', 'f.roll_no', 'f.inv_yds', 'f.shade', 'f.shrinkage_group', 'o.mr_buyer_b_id')
                ->leftJoin('mbm_store_inventory.st_inventory as i', 'f.roll_no', 'i.roll')
                ->leftJoin('mr_order_entry as o', 'o.order_id', DB::raw("COALESCE(i.order_id, f.order_id, f.gi_order_id)"))
                ->whereIn('f.roll_no', $requestRolls->pluck('roll_no')->unique()->toArray())
                ->get();

                            // dd($initialDataForTracker->toArray(), $mutatedDataTracker->toArray());
            \RollTracker::orderChange($operationId, $initialDataForTracker->toArray(), $mutatedDataTracker->toArray());

            TableActivityLog::createLog($operationId, FabricColorRoll::class, 'Roll', 'Roll', $mutatedData, $initialData, 'roll_no', ['description' => 'Order/Color changed from Roll Distribution']);

            // DB::rollback();
            DB::commit();

            $data['type'] = 'success';
            $data['message'] = 'Successfully updated!';

            return response()->json($data, 200);
        } catch (\Exception $e) {
            DB::rollback();

            $data['message'] = $e->getMessage();

            return response()->json($data, 400);
        }

    }

    public function approvedRolls(Request $request)
    {
        // dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $operationId = Str::uuid();
            $stInvData = [];
            $invInsert = [];
            $invUpdate = [];
            $stockInsert = [];
            $stockUpdate = [];
            $rolls = $request->rolls;
            $orderClrList = $request->order_clr_data;
            $rolls = collect($rolls)->whereIn('roll_no', $request->selected_roll_ids);
            if (count($rolls) == 0) {
                $data['message'] = 'No roll select!';
                return response()->json($data);
            }

            $checkOrderNull = collect($rolls)->whereNull('order_id');
            if (count($checkOrderNull) > 0) {
                $data['message'] = 'Some of the rolls you selected have not been order!';
                return response()->json($data);
            }
            
            $input = $request->fields;
            $ordIds = collect($rolls)->pluck('order_id')->unique();

            $rollsArray = collect($rolls)->pluck('roll_no')->unique()->toArray();
            // Initial Rolls
            $initialRolls = DB::table("mbm_store_inventory.st_inventory")
                ->select("*")
                ->whereIn('roll', $rollsArray)
                ->get()
                ->keyBy('id');

            // Initial stock checking
            $stQuery = StStocks::whereIn('order_id', $ordIds)
                ->select('id', 'qty', 'receive_qty', 'garment_qty', 'order_qty', DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 'bom_id', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', bom_id, IFNULL (art_id, '')) as unit_item_clr"))
                //->whereIn('item_id', $itemIds)
                ->get();

            $stockIds = $stQuery->pluck('id')->toArray();
            $initialStocks = DB::table('mbm_store_inventory.st_stocks')
                    ->select("*")
                    ->whereIn('id', $stockIds)
                    ->get()
                    ->keyBy('id');

            $wareHouse = DB::table('mbm_store_inventory.st_warehouse as w')
                ->select('w.id as w_id', 'b.id as b_id')
                ->where('unit_id', $input['unit_id'])
                ->leftJoin('mbm_store_inventory.st_bin as b', 'w.id', 'b.warehouse_id')
                ->orderBy('w.id', 'asc')
                ->first();

            if ($wareHouse == null) {
                $data['message'] = 'Unit WareHouse setup Not Found, please warehouse create first!';
                return $data;
            }

            $prev_stock_qty = 0;
            $getPiIds = collect($rolls)->pluck('cm_pi_details_id')->unique();
            $gateDetailsIds = collect($rolls)->pluck('gi_details_id')->unique();
            $gateDetails = DB::table('mbm_store_inventory.gate_in_details as gid')
                ->leftJoin('mbm_store_inventory.gate_in as gi', 'gid.gate_in_id', 'gi.id')
                ->whereIn('gid.id', $gateDetailsIds)
                ->select('gid.id', 'gid.booking_details_id', 'gid.pi_qty', 'gid.consumption', 'gid.garment_qty', 'gid.cm_pi_details_id', 'gid.pi_unit_price', 'gi.mr_supplier_id', 'gid.pi_uom_id as uom', 'gi.mr_buyer_b_id')
                ->get()
                ->keyBy('id');
            // dd($gateDetails);
            /*$piInfo = DB::table('cm_pi_details')
                ->select('id', 'consumption', 'pi_qty', 'pi_value', 'mr_order_bom_costing_booking_id as bom_id', 'mr_supplier_sup_id')
                ->whereIn('id', $getPiIds)
                ->get()->keyBy('id');*/

            foreach ($rolls as $key => $row) {
                // dd($row);
                if (empty($row['item_id']) || $row['item_id'] == 0) {
                    return response()->json([
                        'type'    => 'error',
                        'message' => $row['roll_no'].' roll you selected have no item!',
                    ]);
                }
                if ((empty($row['item_id']) || $row['item_id'] == 0) || (empty($row['assign_bom_id']) || $row['assign_bom_id'] == 0)) {
                    return response()->json([
                        'type'    => 'error',
                        'message' => $row['roll_no'].' roll you selected have no item!',
                    ]);
                }
                
                $pi_details_info = $gateDetails[$row['gi_details_id']]??null;
                if($pi_details_info == null) {
                    return response()->json([
                        'type'    => 'error',
                        'message' => $row['roll_no'].' PI information not found, please this roll update again!',
                    ]);
                }
                $pi_consumption = $pi_details_info->consumption;
                $pi_details_id = $pi_details_info->cm_pi_details_id??null;
                $booking_details_id = $pi_details_info->booking_details_id??null;
                $pi_qty = $pi_details_info->pi_qty ?? 0;
                $sup_id = $pi_details_info->mr_supplier_id ?? null;
                $buyer_id = $pi_details_info->mr_buyer_b_id ?? null;
                $unitPrice = $pi_details_info->pi_unit_price??0;
                $row['garment_qty'] = $pi_details_info->garment_qty;
                $row['uom'] = $pi_details_info->uom??6;
                $qmtQty = $pi_details_info->garment_qty;
                $bomId = $row['assign_bom_id']??$row['bom_id'];
                $rowOrd = $orderClrList[$row['order_id']] ?? '';
                if ($rowOrd != '') {
                    $row['garment_qty'] = $rowOrd['order_qty'];
                    $rowOrd = collect($rowOrd['clr_data'])->keyBy('clr_id');
                    $rowOrdClr = $rowOrd[$row['aw_clr_id']] ?? '';
                    if ($rowOrdClr != '') {
                        $qmtQty = $rowOrdClr['clr_qty'] ?? $row['garment_qty'];
                        
                    }
                }

                if ($row['inv_id'] != null) {
                    $stId = $row['inv_id'];
                    $invUpdate[] = [
                        'data' => [
                            'is_shade_approve' => $request->shade_approval,
                            'ware_house_id' => $wareHouse->w_id,
                            'bin_id' => $wareHouse->b_id,
                            'pi_details_id' => $pi_details_id,
                            'booking_details_id' => $booking_details_id,
                            'bom_id' => $bomId,
                            'item_id' => $row['item_id'],
                            'unit_price' => $unitPrice,
                            'updated_by' => auth()->user()->id
                        ],
                        'keyval' => $stId
                    ];
                } else {
                    // check already approve
                    $checkInv = DB::table('mbm_store_inventory.st_inventory')
                        ->where('roll', $row['roll_no'])
                        ->exists();
                    if($checkInv) {
                        DB::rollback();
                        $data['message'] = $row['roll_no'].' this roll already approved, please reload the page and try again';
                        return response()->json($data);
                    }
                    $p = [
                        'is_shade_approve' => $request->shade_approval,
                        'inspection_id' => $row['inspection_id'],
                        'roll' => $row['roll_no'],
                        'item_inspection_id' => $row['fab_id'],
                        'ware_house_id' => $wareHouse->w_id,
                        'bin_id' => $wareHouse->b_id,
                        'gate_in_id' => $row['gate_in_id'],
                        'gate_in_details_id' => $row['gi_details_id'],
                        'pi_details_id' => $pi_details_id,
                        'booking_details_id' => $booking_details_id,
                        'unit_price' => $unitPrice,
                        'clr_id' => $row['aw_clr_id'],
                        'art_id' => $row['art_id'] ?? null,
                        'sup_id' => $sup_id,
                        'style_id' => $row['stl_id'],
                        'buyer_id' => $buyer_id,
                        'challan_no' => $row['challan_no'], //
                        'order_id' => $row['order_id'],
                        'item_id' => $row['item_id'],
                        'bom_id' => $bomId,
                        'uom_id' => $row['uom'],
                        'qty' => $row['act_yds'],
                        'roll_stage' => 1,
                        'stock_qty' => 0,
                        'remaining_qty' => $row['act_yds'],
                        'inspection_type' => 'Fabric',
                        'unit_id' => $input['unit_id'],
                        'created_by' => auth()->user()->id
                    ];
                    $invInsert[] = $p;

                    $p['groupKey'] = $input['unit_id'] . '-' . $row['order_id'] . '-' . $row['item_id'] . '-' . $row['clr_id'] . '-' . $bomId . '-' . $row['art_id'];
                    $p['pi_consumption'] = $pi_consumption;
                    $p['garment_qty'] = $row['garment_qty']; // group qty
                    $p['order_qty'] = $qmtQty > 0 ? $qmtQty : $row['clr_qty'];
                    $p['bom_id'] = $bomId;
                    // $p['unit_id'] = $input['unit_id'];
                    $stInvData[] = $p;
                }
            }
            // stock update
            // dd($stInvData, $invInsert, $invUpdate);
            // $initialStocks = collect([]);
            if (count($stInvData) > 0) {
                $clrWiseStock = collect($stInvData)->groupBy('groupKey', true);
                $ordIds = collect($stInvData)->pluck('order_id')->unique();
                $itemIds = collect($stInvData)->pluck('item_id')->unique();
                $stQuery = StStocks::whereIn('order_id', $ordIds)
                    ->select('id', 'qty', 'receive_qty', 'garment_qty', 'order_qty', DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 'bom_id', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', bom_id, IFNULL (art_id, '')) as unit_item_clr"))
                    //->whereIn('item_id', $itemIds)
                    ->get();
                // $stockIds = $stQuery->pluck('id')->toArray();
                // $initialStocks = DB::table('mbm_store_inventory.st_stocks')
                //     ->select("*")
                //     ->whereIn('id', $stockIds)
                //     ->get()
                //     ->keyBy('id');
                // dd($ordIds, $itemIds, $clrWiseStock, $stQuery);
                $stBomId = $stQuery->groupBy('unit_bom_id', true);
                // dd($stBomId);
                $stItemClr = $stQuery->groupBy('unit_item_clr', true);

                foreach ($clrWiseStock as $key => $value) {
                    $p = $value->first();
                    $st = [];
                    $st['order_id'] = $p['order_id'];
                    $st['item_id'] = $p['item_id'];
                    $st['clr_id'] = $p['clr_id'];
                    $st['art_id'] = $p['art_id'] ?? null;
                    $st['garment_qty'] = $p['garment_qty'];
                    $st['order_qty'] = $p['order_qty'];
                    $st['bom_id'] = $p['bom_id'];
                    $st['pi_consumption'] = $p['pi_consumption'];
                    $st['uom_id'] = $p['uom_id'];
                    $st['bin_id'] = $p['bin_id'];
                    $st['unit_id'] = $p['unit_id'];
                    $st['item_type'] = 1;
                    $st['created_by'] = auth()->user()->id;
                    $st['qty'] = $value->sum('qty') ?? 0;
                    $st['receive_qty'] = $value->sum('qty') ?? 0;
                    if (isset($stItemClr[$key])) {
                        $preStock = $stItemClr[$key]->first();
                        $stockUpdate[] = [
                            'data' => [
                                'garment_qty' => $st['garment_qty'] > $preStock->garment_qty ? $st['garment_qty'] : $preStock->garment_qty,
                                'order_qty' => $preStock->order_qty == 0 ? $st['order_qty'] : $preStock->order_qty,
                                'qty' => $preStock->qty + $st['qty'],
                                'receive_qty' => $preStock->receive_qty + $st['qty'],
                                'bin_id' => $st['bin_id'],
                                'bom_id' => $st['bom_id'],
                                'unit_id' => $st['unit_id'],
                                'updated_by' => auth()->user()->id
                            ],
                            'keyval' => $preStock->id
                        ];
                    } else {
                        $stockInsert[] = $st;
                    }
                }
            }
            // dd($invInsert, $invUpdate, $stockInsert, $stockUpdate);
            // inventory insert
            if (count($invInsert) > 0) {
                $chunk = collect($invInsert)->chunk(70);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_inventory')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // inventory update
            if (count($invUpdate) > 0) {
                $chunked = array_chunk($invUpdate, 100);
                foreach ($chunked as $key => $update) {
                    (new QueryExtra)
                        ->table('mbm_store_inventory.st_inventory')
                        ->whereKey('id')
                        ->bulkup($update);
                }
            }

            // Initial Rolls
            $mutateRolls = DB::table("mbm_store_inventory.st_inventory")
                ->select("*")
                ->whereIn('roll', $rollsArray)
                ->get()
                ->keyBy('id');

            TableActivityLog::createLog($operationId, StInventory::class, 'Inventory', 'Roll', $mutateRolls, $initialRolls, 'roll', ['description' => 'Inventory by Roll Distribution']);

            // stock insert
            if (count($stockInsert) > 0) {
                $chunk = collect($stockInsert)->chunk(70);
                foreach ($chunk as $key => $n) {
                    DB::table('mbm_store_inventory.st_stocks')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // stock update
            if (count($stockUpdate) > 0) {
                $chunked = array_chunk($stockUpdate, 100);
                foreach ($chunked as $key => $update) {
                    (new QueryExtra)
                        ->table('mbm_store_inventory.st_stocks')
                        ->whereKey('id')
                        ->bulkup($update);
                }
            }

            // Mutate stock checking
            $stQuery = StStocks::whereIn('order_id', $ordIds)
                    ->select('id', 'qty', 'receive_qty', 'garment_qty', 'order_qty', DB::raw("CONCAT(unit_id, '-', bom_id) as unit_bom_id"), 'bom_id', DB::raw("CONCAT(CONCAT(CONCAT(order_id, '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as item_clr"), DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(unit_id, '-', order_id), '-', item_id), '-', clr_id), '-', IFNULL (art_id, '')) as unit_item_clr"))
                    //->whereIn('item_id', $itemIds)
                    ->get();
            $stockIds = $stQuery->pluck('id')->toArray();
            $mutateStocks = DB::table('mbm_store_inventory.st_stocks')
                    ->select("*")
                    ->whereIn('id', $stockIds)
                    ->get()
                    ->keyBy('id');

            TableActivityLog::createLog($operationId, StStocks::class, 'Stock', 'Roll', $mutateStocks, $initialStocks, 'id', ['description' => 'Stock updated by Roll Distribution']);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully update stock';
        } catch (\Exception $e) {
            DB::rollback();
            $data["message"] = $e->getMessage();
        }

        return $data;
    }

    public function rollsExcel(Request $request)
    {
        if ($request->has('download')) {
            $exploded = explode('/', $request->download);
            $fileName = $exploded[count($exploded) - 1];

            return Storage::download($request->download, $fileName, ['Content-Type' => 'application/octet-stream', 'Content-Disposition' => 'attachment; filename="' . $fileName . '"']);
        }

        if (!$request->has('rolls')) {
            throw new UserDisplayableException('There is no rolls within your specified filteration. Thank You!');
        }

        $query = DB::table('mbm_store_inventory.fabric_color_rolls AS f')
            ->select(
                'f.*',
                // 'f.inv_yds * 0.9144 as inv_mtr',
                'o.order_code',
                'f.order_id',
                'f.gi_order_id',
                'g.inv_no',
                's.sup_name',
                'b.b_name',
                'g.package',
                'st.stl_no',
                'o.mr_style_stl_id as stl_id',
                'g.challan_no',
                'f.aw_clr_name',
                'f.aw_clr_code',
                'f.aw_clr_name as ref_clr_name',
                'f.aw_clr_id',
                'f.aw_clr_id as ref_clr_id',
                'f.gi_id',
                // 'pim.pi_no',
                'art.composition',
                'art.art_name',
                'g.shrinkage_sheet',
                'g.mr_buyer_b_id',
                'f.unit_id',
                'f.wash_type',
                DB::raw("COALESCE(bn.name, '-') as bin_name")
            )
            // ->leftJoin('mbm_store_inventory.st_inspection_master AS inm', 'f.inspection_id', 'inm.id')
            // ->leftJoin('mbm_store_inventory.gate_in_details AS gid', 'f.gi_child_id', 'gid.id')
            // ->leftJoin('cm_pi_master AS pim', 'pim.id', 'gid.pi_id')
            ->leftJoin('mbm_store_inventory.gate_in AS g', 'f.gi_id', 'g.id')
            ->leftJoin("mbm_store_inventory.st_bin as bn", "bn.id", "f.bin_id")
            // ->leftJoin('mbmcomm.import_master AS im', 'gid.import_master_id', 'im.id')
            ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
            ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'f.order_id')
            ->leftJoin('mr_style AS st', 'o.mr_style_stl_id', 'st.stl_id')
            // ->leftJoin('mr_style AS st', 'o.mr_style_stl_id', 'st.stl_id')
            // ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            ->leftJoin('mr_material_color AS clr', 'f.aw_clr_id', 'clr.clr_id')
            ->leftJoin('mr_article AS art', 'f.art_id', 'art.id')
            ->whereIn('f.roll_no', $request->rolls)
            ->whereIn('f.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

        $data['inspection_data'] = $query->get();
        // dd($data);

        if (count(null_clean_array($data['inspection_data']->pluck('wash_type')->unique()->toArray())) > 1) {
            throw new UserDisplayableException('This shrinkage sheet contains multiple Shrinkage Sheet data. It is allowed only either all cotton or bi stretch. Please contact with Shade Shrinkage Team. Thank you!');
        }

        $unitId = $data['inspection_data']->pluck('unit_id')->unique()->first();

        $data['challan_nos'] = implode(', ', $data['inspection_data']->pluck('challan_no')->unique()->toArray());
        $data['packages'] = implode(' Rolls, ', $data['inspection_data']->pluck('package')->unique()->toArray());

        // dd($data['inspection_data']);

        $filename = '';
        $afterColorGrpIds = $data['inspection_data']->pluck('aw_clr_id')->unique()->toArray();

        $gateIns = $data['inspection_data']->pluck('gi_id')->unique()->toArray();
        $clrNames = null_clean_array($data['inspection_data']->pluck('aw_clr_name')->unique()->toArray());
        $clrIds = $data['inspection_data']->pluck('referance_clr_id')->unique()->toArray();
        $clrCodes = $data['inspection_data']->pluck('aw_clr_code')->unique()->toArray();
        $styles = $data['inspection_data']->pluck('stl_id')->unique()->toArray();
        $arts = null_clean_array($data['inspection_data']->pluck('art_id')->unique()->toArray());
        // $stylesFromCache = style_by_id();
        $styleNames = [];

        $styles = null_clean_array($styles);
        if ($data['inspection_data']->first()->mr_buyer_b_id != 68 && isset($styles[0])) {
            $filename .= DB::table("mr_style")->select('stl_no')->where('stl_id', $styles[0])->first()->stl_no;
        } else {
            $filename .= $data['inspection_data']->first()->aw_clr_name;
        }
            // if (isset($styles[0])) {
            //     $filename .= 'Stl-' . DB::table("mr_style")->select('stl_no')->where('stl_id', $styles[0])->first()->stl_no;
            // }
            // $nullStlKey = array_search(null, $styles);
            // // dd($nullStlKey >= 0);
            // if ($nullStlKey >= 0) {
            //     unset($styles[$nullStlKey]);
            // }
            // if (count($styles) > 0) {
            //     collect($styles)->map(function ($stlId) use ($stylesFromCache, &$styleNames) {
            //         dd($stylesFromCache[$stlId]);
            //         $styleNames[] = Str::slug($stylesFromCache[$stlId]['stl_no']);
            //     })->toArray();
            // }

            // unset($stylesFromCache);
            // $filename .= implode('-', $styleNames);
            // $filename .= '-' . $data['inspection_data']->first()->package;
            // $filename .= implode('-', $clrNames);

            // $filename .= $styleNames[0];
        ;

        $filename .= '-PKG-' . implode('&', $data['inspection_data']->pluck('package')->unique()->toArray()) . '-ROLL-';
        $filename .= $data['inspection_data']->first()->aw_clr_addt_name;
        $filename .= '-' . DB::table("mr_article")->select('art_name')->where('id', $data['inspection_data']->first()->art_id)->first()->art_name;

        $filename = str_replace('--','-',str_replace('/', '', $filename));
        // dd($filename);
        // dd($filename);
        // $articleFromCache = article_by_id();
        // $articleNames = [];
        // $data['inspection_data']->pluck('art_id')->unique()->map(function ($a) use ($articleFromCache, &$articleNames) {
        //     $articleNames[] = str_replace('/', '-', $articleFromCache[$a]->art_name);
        // });
        // unset($articleFromCache);

        // $filename .= implode('-', $styleNames);
        // $filename .= '-' . $data['inspection_data']->first()->package;
        // $filename .= implode('-', $clrNames);

        // $filename .= $clrNames[0];

        $orderList = array_unique($data['inspection_data']->pluck('order_code')->toArray());

        $orderIdList = array_unique($data['inspection_data']->pluck('order_id')->toArray());
        $data['orders'] = implode(', ', $orderList);

        $color = material_color_by_id();
        $clrArray = [];

        collect($afterColorGrpIds)->map(function ($clr) use ($color, &$clrArray) {
            if (isset($color[$clr]) && !is_null($color[$clr]->clr_name)) {
                $clrArray[] = $color[$clr]->clr_name;
            }
        });
        $data['imploded_crls'] = implode(', ', $clrArray);

        $stls = style_by_id();
        $stlArray = [];

        collect($afterColorGrpIds)->map(function ($s) use ($stls, &$stlArray) {
            if (isset($stls[$s]) && !is_null($stls[$s]['stl_no'])) {
                $stlArray[] = $stls[$s]['stl_no'];
            }
        });
        $data['imploded_stls'] = implode(', ', $stlArray);

        $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

        $maxCreatedAt = $st_inspection_fabric_child->max('created_at');

        // Format the date
        $data['measurement_date'] = Carbon::parse($maxCreatedAt)->format('d F, Y');

        collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $color) {
            $child = $st_inspection_fabric_child->where('fcr_id', $q->id)->sortBy('serial');
            if ($child->count() == 0) {
                $wash = [];
                array_push($wash, [
                    'id' => null,
                    'before_wash_length' => '50',
                    'length_1' => null,
                    'length_2' => null,
                    'length_3' => null,
                    'before_wash_width' => '50',
                    'width_1' => null,
                    'width_2' => null,
                    'width_3' => null,
                    'avg_length' => null,
                    'avg_width' => null,
                    'shrinkage_length' => null,
                    'shrinkage_width' => null,
                ]);

                $q->wash_data = collect($wash);
            } else {
                $q->wash_data = $child->values();
            }

            $q->color_addt_name = isset($color[$q->aw_clr_id]) && isset($color[$q->aw_clr_id]->clr_addt_name) ? $color[$q->aw_clr_id]->clr_addt_name : '';

            return $q;
        });

        $no_of_wash = $data['inspection_data'][0]->wash_data->count();
        $shrinkage_sheet = null;
        $buyer_id = null;
        if (isset($data['inspection_data'][0])) {
            $shrinkage_sheet = $data['inspection_data'][0]->wash_type;
            $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
        }

        $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

        if (count($shrinkage_group_id) > 0) {
            $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                ->whereIn('group', $shrinkage_group_id);

            if ($buyer_id == '68' && $shrinkage_sheet == '1') {
                $data_shrinkage_group->where('buyer_id', $buyer_id);
            } else {
                $data_shrinkage_group->where('buyer_id', 0);
            }
            if ($no_of_wash == 1) {
                $data_shrinkage_group->where('stage', 'one');
            } else {
                $data_shrinkage_group->where('stage', 'many');
            }
            $data_shrinkage_group = $data_shrinkage_group->get()->keyBy('group');

            $inspection_data_all = $data['inspection_data'];

            $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                $data = $value[0];
                $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                $data_sg = $data_shrinkage_group[$data->shrinkage_group] ?? '';
                if ($data_sg != '') {
                    $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                } else {
                    $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                }

                return $value->shrinkage_string;
            });
        } else {
            $data['shrinkageGroupData'] = collect([]);
        }

        if ($data['shrinkageGroupData']->count() > 0) {
            $data['shrinkageGroupData'] = $data['shrinkageGroupData']->sortKeys();
        }

        $_ss = [];
        $data['shrinkageGroupData']->map(function ($ss) use (&$_ss) {
            $_ss[] = $ss;
        });
        $data['shrinkageGroupData'] = collect($_ss);
        // dd(count($data['shrinkageGroupData']->toArray()) > 10);

        // if(count($data['shrinkageGroupData']->toArray()) > 10) {

        //     $lastSS = count($data['shrinkageGroupData']);

        //     for ($i = 11; $i <= $lastSS; $i++) {
        //     dump($i);
        //         echo "<tr><td colspan=\"11\"></td><td colspan=\"3\">".isset($data['shrinkageGroupData'][$i]) ? $data['shrinkageGroupData'][$i] : ''."</td><td colspan=\"5\"></td></tr>";
        //     }
        // }
        // dd('----');



        // dd($data['shrinkageGroupData']);

        $gate_id_details = DB::table('mbm_store_inventory.gate_in_details as gid')
            ->leftJoin('cm_pi_details as cpd', 'gid.cm_pi_details_id', 'cpd.id')
            ->leftJoin('cm_pi_master as cpm', 'cpd.pi_id', 'cpm.id')
            ->leftJoin('mr_order_entry as o', 'gid.order_id', 'o.order_id')
            ->leftJoin('mr_style AS gst', 'gid.stl_id', 'gst.stl_id')
            ->leftJoin('mr_article as art', 'gid.art_id', 'art.id')
            ->whereIn('gid.gate_in_id', $gateIns)
            ->select('gid.id', 'cpm.pi_no', 'gid.order_id', 'o.order_code', 'gid.stl_id', 'gst.stl_no', DB::raw("CONCAT(gst.stl_no,' | ',o.order_code) as style_order"), 'art.art_name')
            ->get()->keyBy('id');

        $order_list = collect($gate_id_details)->unique('order_id')->keyBy('order_id');
        $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

        collect($po_list)->map(function ($q) use ($color) {
            $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
            return $q;
        })->values()->all();

        $po_list = $po_list->keyBy('po_id');
        $data['invoice_no'] = collect($data['inspection_data'])->first()->inv_no;
        $data['clr_name'] = collect($data['inspection_data'])->first()->ref_clr_name;

        collect($data['inspection_data'])->map(function ($q) use ($order_list, $po_list, $gate_id_details, $color) {
            $q->style_order = $order_list[$q->order_id]->style_order ?? null;
            $q->po_no = $po_list[$q->po_id]->po_no ?? null;
            $q->pi_no = null;
            $q->after_clr_name = $color[$q->aw_clr_id]->clr_name ?? null;
            return $q;
        });

        $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function ($x) {
            return collect($x);
        });

        $data['gate']->shrinkage_sheet = implode(',', $data['gate']->pluck('shrinkage_sheet')->unique()->map(function ($x) {
            if ($x == '0') {
                return 'All Cotton & Spandex';
            }

            if ($x == '1') {
                return 'Bi-stretch';
            }
        })->toArray());

        $receiverUnitId = $data['inspection_data']->first()->unit_id;
        $unit_data = unit_by_id()[$receiverUnitId == 16 ? 2 : $receiverUnitId] ?? null;
        if (is_null($unit_data)) {
            throw new UserDisplayableException("You do not have the unit permission to download this Shade Shrinkage Report. Challan: " . $data['gate']->challan_no . " and Color: " . $request->ref_clr_name);
        }
        $data['gate']->packages = implode(', ', $data['gate']->pluck('package')->unique()->toArray());
        $data['gate']->challan_no = implode(', ', $data['gate']->pluck('challan_no')->unique()->toArray());
        $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
        $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
        $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
        $data['gate']->current_date = date('d-M-y');
        $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
        $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;
        $data['gate']->composition = $data['inspection_data']->first()->composition ?? null;
        $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
        $data['gate']->color = $request->ref_clr_name ?? null;
        $data['exp_type'] = $request->type;
        // dd($data['gate'],$data['gate']->first(), $data['gate']->first()['package']);
        // $filename = 'Ins_PKG_' . $data['gate']->first()['package'] . '_' . str_replace('/', '-', $data['gate']->color);

        DB::enableQueryLog();
        $data['additional_info'] = DB::table('mbm_store_inventory.st_inspection_fabric_additional_info')->whereIn('gate_in_id', $gateIns)->whereIn('reference_clr_id', $clrIds)->whereIn('stl_id', $styles)->first();

        $artIds = null_clean_array($data['inspection_data']->pluck('art_id')->unique()->toArray());
        $constructions = '';
        $compositions = '';
        if (count($artIds) > 0) {
            $articles = DB::table("mr_article")->select('construction', 'composition')->whereIn('id', $artIds)->get();
            $constructions = implode(', ', $articles->pluck('construction')->unique()->toArray());
            $compositions = implode(', ', $articles->pluck('composition')->unique()->toArray());
        }

        $data['gate']->composition = $compositions;
        $data['gate']->construction = $constructions;

        $orderIdList = $data['inspection_data']->pluck('order_id')->unique()->values()->toArray();

        $orderIdList = null_clean_array($orderIdList);
        if (count($orderIdList) == 0) {
            $orderIdList = $data['inspection_data']->pluck('gi_order_id')->unique()->values()->toArray();

            $orderIdList = null_clean_array($orderIdList);
        }
        // dd($orderIdList);

        // $orderIdList = collect($request->order_clr_info)->pluck('order_id')->unique()->toArray();
        // $orderFromDB = DB::table('mr_order_entry')->select('order_id', 'order_delivery_date')->whereIN('order_id', $orderIdList)->get()->keyBy('order_id')->toArray();
        // dd($orderFromDB);
        $clrs = $data['inspection_data']->pluck('aw_clr_id')->unique()->values()->toArray();
        $data['clr_name'] = implode(', ', $data['inspection_data']->pluck('aw_clr_addt_name')->unique()->values()->toArray());
        // dd($request->all());
        $poData = [];
        $order_clr_info = $request->order_clr_info;
        $seasons = [];
        $data['pc9_color'] = [];
        $data['orders'] = [];
        // dd($orderIdList);
        collect($orderIdList)->map(function ($orderId) use ($order_clr_info, $clrs, &$poData, &$seasons, &$data) {
            collect($clrs)->map(function ($clr) use ($order_clr_info, $orderId, &$poData, &$seasons, &$data) {
                $clrInfo = collect($order_clr_info[$orderId]['clr_data'])->keyBy('clr_id');
                if (isset($order_clr_info[$orderId]['se_id'])) {
                    $seasons[] = $order_clr_info[$orderId]['se_id'];
                }

                if (isset($clrInfo[$clr])) {
                    if (isset($order_clr_info[$orderId])) {
                        $data['pc9_color'][] = $clrInfo[$clr]['color'] ?? $clrInfo[$clr]['clr_name'];
                        $poData[] = [
                            'order_code' => $order_clr_info[$orderId]['order_code'],
                            'clr_name' => $clrInfo[$clr]['color'] ?? $clrInfo[$clr]['clr_name'],
                            'clr_qty' => $clrInfo[$clr]['clr_qty'] ?? 0,
                            'order_qty' => $order_clr_info[$orderId]['order_qty'] ?? 0,
                            'ex_fty_date' => $order_clr_info[$orderId]['order_delivery_date'] ?? null,
                        ];
                    }
                } else {
                    $poData[] = [
                        'order_code' => $order_clr_info[$orderId]['order_code'],
                        'clr_name' => '-',
                        'clr_qty' => $order_clr_info[$orderId]['order_qty'] ?? 0,
                        'order_qty' => $order_clr_info[$orderId]['order_qty'] ?? 0,
                        'ex_fty_date' => $order_clr_info[$orderId]['order_delivery_date'] ?? null,
                    ];
                }

                $data['orders'][] = $order_clr_info[$orderId]['order_code'];
            });
        });

        // dd($poData);

        $data['orders'] = implode(', ', null_clean_array(array_unique($data['orders'])));

        $data['pc9_color'] = count($data['pc9_color']) > 0 ? implode(', ', $data['pc9_color']) : '';
        // dd($poData);

        $data['season'] = null;
        if (isset($seasons[0])) {
            $data['season'] = season_by_id()[$seasons[0]]->se_name ?? null;
        }

        // collect($request->order_clr_info)->map(function ($order) use (&$poData, $orderFromDB) {
        //     collect($order['clr_data'])->map(function ($clr) use ($order, &$poData, $orderFromDB) {
        //         $poData[] = [
        //             'order_code' => $order['order_code'],
        //             'clr_name' => $clr['clr_name'],
        //             'clr_qty' => $clr['clr_qty'],
        //             'order_qty' => $order['order_qty'],
        //             'ex_fty_date' => isset($orderFromDB[$order['order_id']]) ? $orderFromDB[$order['order_id']]->order_delivery_date: '',
        //         ];
        //     });
        // });
        // dd($poData);
        // $orderData = collect($request->order_data)->map(function ($order) use (&$poData, $orderFromDB) {
        //     $data = json_decode($order, true);
        //     dd($data);
        //     collect($data)->map(function($d) use (&$poData, $orderFromDB) {
        //         collect($d['po_data'])->map(function ($x, $k) use (&$poData, $d, $orderFromDB) {
        //             $poData[] = [
        //                 'order_code' => $d['order_code'],
        //                 'clr_name' => $x['clr_name'],
        //                 'clr_qty' => $x['clr_qty'],
        //                 'order_qty' => $d['qty'],
        //                 'ex_fty_date' => isset($orderFromDB[$d['order_id']]) ? $orderFromDB[$d['order_id']]->order_delivery_date : '',
        //             ];
        //         });
        //     });
        // });


        $data['po_data'] = $poData;

        $gateInId = $data['inspection_data'][0]->gi_id;
        $colorId = $data['inspection_data'][0]->aw_clr_id;
        $articleId = $data['inspection_data'][0]->art_id;

        $data['additional_info'] = DB::table("mbm_store_inventory.st_inspection_fabric_additional_info")
            ->select('gate_in_id', 'ref_clr_name', 'reference_clr_id', 'reference_clr_code', 'stl_id', 'garments_qty', 'group_qty', 'ex_factory_dt', 'season', 'pc9_or_style', 'wash_detail', 'fabric_content', 'fabric_stretchability', 'fabric_weight', 'measurement_complete_dt')
            ->where('gate_in_id', $gateInId)
            ->where('reference_clr_id', $colorId)
            ->where('art_id', $articleId)
            ->get()->first();

        $filename = preg_replace('/[^a-zA-Z0-9\-_\.]/', '', $filename);
        $filename .= '.xlsx';
        // $filename = Str::random(9) . Str::random(11) .'.xlsx';

        $path = Str::random(40);

        if ($unitId == 1) {
            Excel::store(new RollExcel($data), $path . '/' . $filename);
        }

        if ($unitId == 2 || $unitId == 16) {
            $data['inspection_data_grouped'] = $data['inspection_data']->groupBy([
                'shrinkage_group',
                'package',
                'stl_no',
                'order_code',
                'aw_clr_name',
                'shade',
                'inv_width',
            ]);

        
            $data['inspection_data_grouped'] = $data['inspection_data_grouped']->map(function ($packages) {
                $packages = $packages->map(function ($styles) {
                    $styles = $styles->map(function ($orders) {
                        $orders = $orders->map(function ($colors) {
                            $colors = $colors->map(function ($shades) {
                                $shade = $shades->map(function ($widths) {
                                    $widths = $widths->map(function ($items) {
                                        return ['rowspan' => $items->count(), 'details' => $items];
                                    });
                                    return [
                                        'rowspan' => $widths->sum('rowspan'),
                                        'details'    => $widths->values(), // keep the collection for Blade loop
                                    ];
                                });
                                return [
                                    'rowspan' => $shade->sum('rowspan'),
                                    'details' => $shade->values(),
                                ];
                            });

                            return [
                                'rowspan' => $colors->sum('rowspan'),
                                'details' => $colors->values(),
                            ];
                        });

                        return [
                            'rowspan' => $orders->sum('rowspan'),
                            'details' => $orders->values(),
                        ];
                    });

                    return [
                        'rowspan' => $styles->sum('rowspan'),
                        'details' => $styles->values(),
                    ];
                });

                return [
                    'rowspan' => $packages->sum('rowspan'),
                    'details' => $packages->values(),
                ];
            });

            Excel::store(new ExportFabricInspectionCutMultiNew($data), $path . '/' . $filename);
        }

        return response()->json(['message' => 'File Generated!', 'download' => url()->current() . '?download=' . $path . '/' . $filename]);
        // return Excel::download(new RollExcel($data), $filename);
    }

    // public function dispatchEmailRollInfo(Request $request)
    // {
    //     dd($request->all());
    // }

    public function dispatchEmailRollInfo(Request $request, $saveStatus = false)
    {
        // dd($request->all());
        $data['type'] = 'error';
        // try {
            $gateIns = $request->challan_id;
            $clrIds = $request->color_id;
            $articles = $request->article_id;
            $unit = $request->unit_id;

            $referenceClrIds = $clrIds;

            $query = DB::table('mbm_store_inventory.fabric_color_rolls AS fcr')
                ->select(
                    'fcr.*',
                    DB::raw("COALESCE(fcr.order_id, fcr.gi_order_id) as order_id"),
                    DB::raw("COALESCE((CASE WHEN fcr.stl_id = '0' THEN NULL ELSE fcr.stl_id END),fcr.stl_id) as stl_id"),
                    'im.imp_code',
                    'im.inv_no',
                    'g.inv_no',
                    's.sup_name',
                    'b.b_name',
                    'g.package',
                    'st.stl_no',
                    'g.challan_no',
                    'clr.clr_name',
                    'fcr.aw_clr_name',
                    'fcr.aw_clr_id',
                    'fcr.gi_id',
                    'art.composition',
                    'art.art_name',
                    'g.shrinkage_sheet',
                    'g.mr_buyer_b_id',
                    DB::raw("COALESCE(b.name, '-') as bin_name"),
                    'g.id as gi_id',
                    'se.se_name'
                )
                ->leftJoin('mbm_store_inventory.gate_in AS g', 'fcr.gi_id', 'g.id')
                ->leftJoin("mbm_store_inventory.st_bin as b", "b.id", "fcr.bin_id")
                ->leftJoin('mbmcomm.import_master AS im', 'g.import_master_id', 'im.id')
                ->leftJoin('mr_supplier AS s', 'g.mr_supplier_id', 's.sup_id')
                ->leftJoin('mr_buyer AS b', 'g.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_material_color AS clr', 'fcr.aw_clr_id', 'clr.clr_id')
                ->leftJoin('mr_article AS art', 'fcr.art_id', 'art.id')
                ->leftJoin('mr_order_entry as o', 'o.order_id', 'fcr.order_id')
                ->leftJoin('mr_style AS st', 'o.mr_style_stl_id', 'st.stl_id')
                ->leftJoin('mr_season AS se', 'st.mr_season_se_id', 'se.se_id')
                ->whereIn('fcr.roll_no', $request->selected_roll_ids)
                ->whereIn('fcr.roll_type', [FabricColorRoll::FABRIC_REGULAR, FabricColorRoll::FABRIC_CLAIMED, FabricColorRoll::FABRIC_REPLACE]);

            // if (!isset($request->rolls) && (!is_null($referenceClrIds) && count($referenceClrIds) > 0)) {
            //     $query = $query->whereIn('fcr.aw_clr_id', $referenceClrIds);
            // }

            // if (isset($request->rolls)) {
            //     $query = $query->whereIn('fcr.roll_no', $request->rolls);
            // }

            // if (count($gateIns) > 0) {
            //     $query = $query->whereIn('g.id', $gateIns);
            // }

            // if (!isset($request->rolls) && (!is_null($articles) && count($articles) > 0)) {
            //     $query = $query->whereIn('fcr.art_id', $articles);
            // }

            // if (isset($request->order_id)) {
            //     $query = $query->whereIn('fcr.order_id', $request->order_id);
            // }

            $data['inspection_data'] = $query->orderBy('roll_no', 'asc')
                                            ->orderBy('shrinkage_group', 'asc')
                                            ->orderBy('shade', 'asc')
                                            ->get();
                                            
            $gateIns = $data['inspection_data']->pluck('gi_id')->unique()->values()->toArray();
            $clrIds = $data['inspection_data']->pluck('aw_clr_id')->unique()->values()->toArray();
            $articles = $data['inspection_data']->pluck('art_id')->unique()->values()->toArray();
            $unit = $data['inspection_data']->pluck('unit_id')->unique()->values()->toArray();

            $referenceClrIds = $clrIds;

            // dd($data['inspection_data']);

            if (count(null_clean_array($data['inspection_data']->pluck('wash_type')->unique()->toArray())) > 1) {
                throw new UserDisplayableException('This shrinkage sheet contains multiple Shrinkage Sheet data. It is allowed only either all cotton or bi stretch. Please save on one type and try again. Thank you!');
            }

            if ($request->has('with_use_n_use_balance') && $request->with_use_n_use_balance === 'true') {
                $rolls = $data['inspection_data']->pluck('roll_no')->unique()->toArray();
                $laySheetRolls = DB::table('mbm_production.laysheet_rolls')
                    ->select('used_qty', 'remaining_qty', 'roll_no')
                    ->whereIn('roll_no', $rolls)->get()->keyBy('roll_no');

                $data['inspection_data'] = $data['inspection_data']->map(function($d) use ($laySheetRolls) {
                    $d->used = isset($laySheetRolls[$d->roll_no]) ? $laySheetRolls[$d->roll_no]->used_qty : 0;
                    $d->use_balance = isset($laySheetRolls[$d->roll_no]) ? $laySheetRolls[$d->roll_no]->remaining_qty : 0;

                    return $d;
                });
            }

            $orderIds = null_clean_array($data['inspection_data']->pluck('order_id')->unique()->toArray());

            // dd($orderIds);

            $orders = [];
            if (count($orderIds) > 0) {
                $orders = DB::table("mr_order_entry as o")
                    ->select('o.order_id', 'o.order_code', 'o.unit_id', 'o.order_month', 'o.order_year', DB::raw("DATE_FORMAT(o.order_delivery_date, '%d-%m-%y') as ex_factory_date"), 'o.order_qty', DB::raw("DATE_FORMAT(o.pcd, '%d-%m-%y') as pcd"), 's.stl_no')
                    ->leftJoin('mr_style as s', 's.stl_id', 'o.mr_style_stl_id')
                    ->whereIn('o.order_id', $orderIds)
                    ->get()->keyBy('order_id')->toArray();
            }

            $data['inspection_data'] = $data['inspection_data']->map(function ($_data) use ($orders) {
                $key = $_data->order_id;

                $_data->order_code = !is_null($key) && isset($orders[$key]) ? $orders[$key]->order_code : null;
                $_data->stl_no = !is_null($key) && isset($orders[$key]) ? $orders[$key]->stl_no : $_data->stl_no;

                return $_data;
            });
            $artIds = null_clean_array($data['inspection_data']->pluck('art_id')->unique()->toArray());
            $constructions = '';
            $compositions = '';
            if (count($artIds) > 0) {
                $articles = DB::table("mr_article")->select('construction', 'composition')->whereIn('id', $artIds)->get();
                $constructions = implode(', ', $articles->pluck('construction')->unique()->toArray());
                $compositions = implode(', ', $articles->pluck('composition')->unique()->toArray());
            }

            $data['orders'] = implode(', ', array_unique($data['inspection_data']->pluck('order_code')->toArray()));

            $color = material_color_by_id();

            $st_inspection_fabric_child = DB::table('mbm_store_inventory.fabric_wash_shrinkages')->whereIn('fcr_id', $data['inspection_data']->pluck('id'))->get();

            $maxCreatedAt = $st_inspection_fabric_child->max('created_at');

            // Format the date
            $data['measurement_date'] = $request->has('measurement_date') && !empty($request->measurement_date) ? Carbon::parse($request->measurement_date)->format('d F, Y') : Carbon::parse($maxCreatedAt)->format('d F, Y');
            
            collect($data['inspection_data'])->map(function ($q) use ($st_inspection_fabric_child, $color) {
                $child = $st_inspection_fabric_child->where('fcr_id', $q->id)->sortBy('serial');
                if ($child->count() == 0) {
                    $wash = [];
                    array_push($wash, [
                        'id' => null,
                        'before_wash_length' => '50',
                        'length_1' => null,
                        'length_2' => null,
                        'length_3' => null,
                        'before_wash_width' => '50',
                        'width_1' => null,
                        'width_2' => null,
                        'width_3' => null,
                        'avg_length' => null,
                        'avg_width' => null,
                        'shrinkage_length' => null,
                        'shrinkage_width' => null,
                    ]);

                    $q->wash_data = collect($wash);
                } else {
                    $q->wash_data = $child->values();
                }

                return $q;
            });

            $no_of_wash = 0;
            $data['inspection_data']->map(function ($data) use (&$no_of_wash) {
                if ($data->wash_data->count() > $no_of_wash) {
                    $no_of_wash = $data->wash_data->count();
                }
            });

            $shrinkage_sheet = null;
            $buyer_id = null;
            if (isset($data['inspection_data'][0])) {
                $shrinkage_sheet = $data['inspection_data'][0]->wash_type;
                $buyer_id = $data['inspection_data'][0]->mr_buyer_b_id;
            }

            $shrinkage_group_id =  collect($data['inspection_data'])->unique('shrinkage_group')->whereNotNull('shrinkage_group')->pluck('shrinkage_group');

            if (count($shrinkage_group_id) > 0) {
                $data_shrinkage_group = DB::table('mbm_store_inventory.st_shrinkage_group')
                    ->select('min_length_percentage', 'max_length_percentage', 'min_width_percentage', 'max_width_percentage', 'group')
                    ->whereIn('group', $shrinkage_group_id);

                if ($no_of_wash == 1) {
                    $data_shrinkage_group->where('stage', 'one');
                } else {
                    $data_shrinkage_group->where('stage', 'many');
                }

                if ($buyer_id == '68' && $shrinkage_sheet == '1') {
                    $data_shrinkage_group->where('buyer_id', $buyer_id);
                } else {
                    $data_shrinkage_group->where('buyer_id', 0);
                }
                $data_shrinkage_group = $data_shrinkage_group->orderBy('group', 'ASC')->get()->keyBy('group');

                $inspection_data_all = $data['inspection_data'];

                $data['shrinkageGroupData'] = collect($data['inspection_data']->unique('shrinkage_group')->whereNotNull('shrinkage_group')->groupBy(['shrinkage_group']))->map(function ($value, $key) use ($data_shrinkage_group, $inspection_data_all) {

                    $data = $value[0];
                    $countAllData = collect($inspection_data_all)->where('shrinkage_group', $key)->count();

                    $data_sg = $data_shrinkage_group[$data->shrinkage_group] ?? '';
                    if ($data_sg != '') {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . $data_sg->min_length_percentage . ' to ' . $data_sg->max_length_percentage . ' %, ' . 'W= ' . $data_sg->min_width_percentage . ' to ' . $data_sg->max_width_percentage . ' %= ' . $countAllData . ' rl ';
                    } else {
                        $value->shrinkage_string = 'SG# ' . $key . ' : L= ' . '' . ' to ' . '' . ' %, ' . 'W= ' . '' . ' to ' . '' . ' %= ' . $countAllData . ' rl ';
                    }

                    return $value->shrinkage_string;
                });
            } else {
                $data['shrinkageGroupData'] = collect([]);
            }


            if ($data['shrinkageGroupData']->count() > 0) {
                $data['shrinkageGroupData'] = $data['shrinkageGroupData']->sortKeys();
            }

            $color = material_color_by_id();

            $po_list = DB::table('mr_purchase_order')->whereIn('po_id', collect($data['inspection_data'])->pluck('po_id')->unique()->all())->select('po_id', 'po_no', 'clr_id')->get();

            collect($po_list)->map(function ($q) use ($color) {
                $q->po_no = $q->po_no . ' | ' . $color[$q->clr_id]->clr_name ?? null;
                return $q;
            })->values()->all();

            $po_list = $po_list->keyBy('po_id');
            $data['invoice_no'] = collect($data['inspection_data'])->first() ? collect($data['inspection_data'])->first()->inv_no : '';
            $data['clr_name'] = collect($data['inspection_data'])->first() ? collect($data['inspection_data'])->first()->aw_clr_name : '';

            $data['gate'] = DB::table('mbm_store_inventory.gate_in')->whereIn('id', $gateIns)->get()->map(function ($x) {
                return collect($x);
            });

            if (count($data['inspection_data']) == 0) {
                throw new UserDisplayableException("No record found!");
            }

            $receiverUnitId = $data['inspection_data'][0]->unit_id;

            if ($receiverUnitId == 16) {
                $receiverUnitId = 2;
            }

            $unit_data = unit_by_id()[$receiverUnitId] ?? null;

            $data['gate']->shrinkage_sheet = implode(',', $data['gate']->pluck('shrinkage_sheet')->unique()->map(function ($x) {
                if ($x == '0') {
                    return 'All Cotton & Spandex';
                }

                if ($x == '1') {
                    return 'Bi-stretch';
                }
            })->toArray());

            $data['gate']->packages = implode(', ', $data['gate']->pluck('package')->unique()->toArray());
            $data['gate']->challan_no = implode(', ', $data['gate']->pluck('challan_no')->unique()->toArray());
            // dd($data['gate']->packages, $data['gate']->challan_no);
            $data['gate']->unit_name = $unit_data['hr_unit_name'] ?? null;
            $data['gate']->hr_unit_logo = $unit_data['hr_unit_logo'] ?? null;
            $data['gate']->pkg_uom_name = uom_by_id()[$data['gate']->first()['pkg_uom_id']]->measurement_name ?? null;
            $data['gate']->current_date = date('d-M-y');
            $data['gate']->buyer_name = buyer_by_id()[$data['gate']->first()['mr_buyer_b_id']]->b_shortname ?? null;
            $data['gate']->supplier_name = supplier_by_id()[$data['gate']->first()['mr_supplier_id']]->sup_name ?? null;

            $data['gate']->art_name = $data['inspection_data']->first()->art_name ?? null;
            $data['gate']->color = implode(', ', null_clean_array($data['inspection_data']->pluck('aw_clr_addt_name')->unique()->toArray()));
            $data['exp_type'] = $request->type;

            $gateInIds = collect($request->challan_id)->values()->toArray();
            $colorIds = collect($request->color_id)->values()->toArray();
            $articleIds = collect($request->article_id)->values()->toArray();

            $data['additional_info'] = DB::table("mbm_store_inventory.st_inspection_fabric_additional_info")
                ->select('gate_in_id', 'ref_clr_name', 'reference_clr_id', 'reference_clr_code', 'stl_id', 'garments_qty', 'group_qty', 'ex_factory_dt', 'season', 'pc9_or_style', 'wash_detail', 'fabric_content', 'fabric_stretchability', 'fabric_weight', 'measurement_complete_dt')
                ->whereIn('gate_in_id', $gateInIds)
                ->whereIn('reference_clr_id', $colorIds)
                ->whereIn('art_id', $articleIds)
                ->get()->first();

            if (is_null($data['additional_info'])) {
                $data['additional_info'] = (object)[];
                $data['additional_info']->pc9_or_style = implode(', ', null_clean_array($data['inspection_data']->pluck('aw_clr_name')->unique()->toArray()));
            }

            $data['gate']->composition = $compositions;
            $data['gate']->construction = $constructions;

            if ($saveStatus) {
                return $data;
            }

            // dd($data['inspection_data']->pluck('unit_id')->unique()->values()->toArray()[0]);
            if (in_array($data['inspection_data']->pluck('unit_id')->unique()->values()->toArray()[0], [2, 16])) { // CEIL MAIN
                $data['inspection_data1'] = $data['inspection_data']->groupBy(['shrinkage_group', 'shade']);

                $data['inspection_data_grouped'] = $data['inspection_data']->groupBy([
                    'shrinkage_group',
                    'package',
                    'stl_no',
                    'order_code',
                    'aw_clr_name',
                    'shade',
                    'inv_width',
                ]);

                $data['inspection_data_grouped'] = $data['inspection_data_grouped']->map(function ($packages) {
                    $packages = $packages->map(function ($styles) {
                        $styles = $styles->map(function ($orders) {
                            $orders = $orders->map(function ($colors) {
                                $colors = $colors->map(function ($shades) {
                                    $shade = $shades->map(function ($widths) {
                                        $widths = $widths->map(function ($items) {
                                            return ['rowspan' => $items->count(), 'details' => $items];
                                        });
                                        return [
                                            'rowspan' => $widths->sum('rowspan'),
                                            'details'    => $widths->values(), // keep the collection for Blade loop
                                        ];
                                    });
                                    return [
                                        'rowspan' => $shade->sum('rowspan'),
                                        'details' => $shade->values(),
                                    ];
                                });

                                return [
                                    'rowspan' => $colors->sum('rowspan'),
                                    'details' => $colors->values(),
                                ];
                            });

                            return [
                                'rowspan' => $orders->sum('rowspan'),
                                'details' => $orders->values(),
                            ];
                        });

                        return [
                            'rowspan' => $styles->sum('rowspan'),
                            'details' => $styles->values(),
                        ];
                    });

                    return [
                        'rowspan' => $packages->sum('rowspan'),
                        'details' => $packages->values(),
                    ];
                });
                // dd($data['inspection_data_grouped']);

                // dd([
                //     'unit_id' => $request->unit_id,
                //     'gi_id' => $data['inspection_data']->first()->gi_id,
                //     'order_id' => $data['inspection_data']->first()->order_id,
                //     'clr_id' => $data['inspection_data']->first()->aw_clr_id,
                //     'art_id' => $data['inspection_data']->first()->art_id,
                //     'dispatch_by' => auth()->user()->id,
                //     'dispatch_at' => Carbon::now(),
                //     'status' => 1,
                //     'rolls' => implode(',', $data['inspection_data']->pluck('roll_no')->toArray()),
                // ]);

                $dispatchId = DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")->insertGetId([
                    'unit_id' => $data['inspection_data']->pluck('unit_id')->unique()->values()->toArray()[0],
                    'gi_id' => $data['inspection_data']->first()->gi_id,
                    'order_id' => $data['inspection_data']->first()->order_id,
                    'clr_id' => $data['inspection_data']->first()->aw_clr_id,
                    'art_id' => $data['inspection_data']->first()->art_id,
                    'dispatch_by' => auth()->user()->id,
                    'dispatch_at' => Carbon::now(),
                    'status' => 1,
                    'rolls' => implode(',', $data['inspection_data']->pluck('roll_no')->toArray()),
                    'measurement_date' => $request->measurement_date,
                    'is_wash' => (bool) $request->is_wash
                ]);

                $buyer = $data['gate']->buyer_name;
                $order = $data['orders'];
                $brand = DB::table("mr_order_entry as o")
                            ->select("br.br_name")
                            ->leftJoin("mr_brand as br", "br.br_id", "o.mr_brand_br_id")
                            ->where('o.order_code', $order)
                            ->first();
                $brand = $brand->br_name ?? null;
                $styles = $data['inspection_data']->pluck('stl_no')->unique()->sort()->implode(', ');
                $color = $data['clr_name'];
                $supplier = $data['gate']->supplier_name;
                $package = $data['gate']->packages;
                $rollCount = $data['inspection_data']->count();
                $subject = "Shade and shrinkage report for Buyer: $buyer ($brand), Style: $styles, Color: $color, Fabric Supplier: $supplier. Consignment: $package, Roll: $rollCount";

                $data['addt_color'] = collect($data['inspection_data'])->first()->aw_clr_addt_name;
                $addtColor = !empty($data['addt_color']) ? "({$data['addt_color']})" : "";

                // if ($data['inspection_data']->first()->b_name === 'G-STAR') {
                    $data['clr_name'] .= $addtColor ? " {$addtColor}" : "";
                // }

                // dd(collect($data['inspection_data'])->first());

                $filename = "Style: $styles, Color: $color {$addtColor}, Pkg: $package, Roll: $rollCount.xlsx";

                $excelData = Excel::raw(new ExportExcelForShadeShrinkageAttachmentMail($data), ExcelFormat::XLSX);
                $data['is_wash'] = (bool) $request->is_wash;

                $recipients = DB::table('mbm_store_inventory.shade_shrinkage_recepients')
                                ->where('unit_id', 2)
                                ->where('status', 1)
                                ->get();

                $tos = $recipients->where('type', 1)->pluck('email')->values()->toArray();
                $ccs = $recipients->where('type', 2)->pluck('email')->values()->toArray();
                $bccs = $recipients->where('type', 3)->pluck('email')->values()->toArray();

                try {
                    Mail::to($tos)                // Multiple emails in To:
                        ->cc($ccs ?? [])
                        ->bcc($bccs ?? [])
                        ->send(new ShadeShrinkageReportMail($excelData, $filename, $subject, $data));

                    DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")->where('id', $dispatchId)->update(['status' => 2]);
                } catch (Exception $exception) {
                    DB::table("mbm_store_inventory.shade_shrinkage_email_dispatch")->where('id', $dispatchId)->update(['status' => 3]);

                    return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
                }
                
                return response()->json(['status' => 'success', 'message' => 'Email has been dispatched!'], 200);
            }
        // } catch (Exception $e) {
        //     unset($data);

        //     $data['status'] = 'error';
        //     $data['message'] = $e->getMessage();

        //     return abort(403, $e->getMessage());
        // }
    }
}
