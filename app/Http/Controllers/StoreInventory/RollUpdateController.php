<?php

namespace App\Http\Controllers\StoreInventory;

use Validator, Excel;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Exceptions\UserDisplayableException;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\StoreInventory\WarehouseInventory;
use App\Exports\StoreInventory\WarehouseInventoryReportExport;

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
            return view("store_inventory.update_store.roll-update");
        }
        
        try {
            if (!request()->has('challan')) {
                throw new UserDisplayableException('Challan no required!');
            }

            $challanNo = request()->challan;          
            
            $rolls = DB::table('mbm_store_inventory.gate_in as gi')
                        ->select('gi.receiver_unit_id', 'gi.id as gate_in_id', 'gi.gate_in_code', 'gi.challan_no', 'gi.mr_supplier_id', 'gi.mr_buyer_b_id', 'gi.package', 'gi.inv_no', 'gi.inv_date', 'gi.delivery', 'gi.total_receive_qty', 'gi.total_roll_qty', 'gi.received_by', 
                        DB::raw("CASE WHEN gi.status = 1 THEN 'Gate In' WHEN gi.status = 2 THEN 'Inventory' ELSE 'Stock' END as status"), 
                        DB::raw("CASE WHEN dig.id != NULL THEN true ELSE false END as is_direct"), 
                        DB::raw("CASE WHEN m.type = 1 THEN 'Fabric' ELSE 'Accessories' END as category"), 
                        'm.uom as uom_id', 
                        DB::raw("CASE WHEN m.gi_type = 0 THEN 'Color Wise' WHEN m.gi_type = 1 THEN 'PI Wise' WHEN m.gi_type = 2 THEN 'Package Wise' END as distribution_type"),
                        'f.sup_roll_no', 'f.shrinkage_group', 'f.shade', 'f.roll_no', 'f.inv_width', 'f.act_width', 'f.lot_no', 'f.inv_yds', 'f.inv_mtr', 'f.act_yds', 'f.before_wash_width', 'f.before_wash_length', 'f.length_1', 'f.length_2', 'f.length_3', 'f.width_1', 'f.width_2', 'f.width_3', 'f.avg_length', 'f.avg_width', 'f.shrinkage_length', 'f.shrinkage_width',
                        DB::raw("CASE WHEN f.inspection_status = 0 THEN 'Not Complete' WHEN f.inspection_status = 1 THEN 'Complete' END as inspection_status"), 'f.clr_id', 'f.total_point', 'f.avg_point', 'f.fabric_length', 'f.inspection_date', 'f.total_first_pt', 'f.total_second_pt', 'f.total_third_pt', 'f.total_fourth_pt', 'f.stl_id', 'f.order_id', 'f.po_id', 'f.cutable_witdh', 'f.roll_no_year_month', 'f.roll_no_unique', 'f.inspection_entry_status', 'f.clr_name', 'f.reference_clr_id', 'f.reference_clr_code', 
                        DB::raw("CASE WHEN barcode_status = 0 THEN 'Not Print' ELSE 'Print' END as barcode"),
                        'f.avg_shrinkage_length', 'f.avg_shrinkage_width', 'f.clr_group_id', 'f.clr_group_name', 'f.clr_group_code', 'f.binable', 'f.after_clr_group_id', 'f.after_clr_group_name', 'f.after_clr_group_code', 'f.art_id')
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
                ->select('pi.pi_no', 'pi.pi_category', 'pid.order_id', 'pid.clr_id', 'pid.art_id')
                ->leftJoin('cm_pi_master as pi', 'pi.id', 'd.pi_id')
                ->leftJoin('cm_pi_details as pid', 'pid.pi_id', 'pi.id')
                ->where('gate_in_id', $gateInId)->get();

            $ordersFromPi = array_unique($piInfos->pluck('order_id')->toArray());
            $colorsFromPi = array_unique($piInfos->pluck('clr_id')->toArray());
            $articlesFromPi = array_unique($piInfos->pluck('art_id')->toArray());

            $suppliers = supplier_by_id();
            $buyers = buyer_by_id();
            $uoms = uom_by_id();
            $colors = material_color_by_id();
            $styles = collect(style_by_id())->keyBy('stl_id');
            $orders = collect(order_by_id())->keyBy('order_id');
           
            $pos = collect(po_by_id())->keyBy('po_id');
            $articles = article_by_id();
            $units = unit_by_id();

            $data['po_from_pi'] = collect($pos)->filter(function ($po) use ($ordersFromPi) {
                return in_array($po['order_id'], $ordersFromPi);
            })->values()->toArray();

            $data['order_from_pi'] = collect($orders)->filter(function ($order) use ($ordersFromPi) {
                return in_array($order['order_id'], $ordersFromPi);
            })->values()->toArray();

            $stylesFromPi = array_unique(collect($data['order_from_pi'])->pluck('stl_id')->toArray());
            $data['style_from_pi']  = collect($styles)->filter(function ($stl) use ($stylesFromPi)  {
                return in_array($stl['stl_id'], $stylesFromPi);
            })->values()->toArray();

            $data['color_from_pi'] = collect($colors)->filter(function ($color) use ($colorsFromPi) {
                return in_array($color->clr_id, $colorsFromPi) ;
            })->values()->toArray();

            $data['article_from_pi'] = collect($articles)->filter(function ($article) use ($articlesFromPi) {
                return in_array($article->id, $articlesFromPi) ;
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

            $data['colors'] = collect($colors)->map(function($color) {
                return [
                    'label' => $color->clr_name . '(' . $color->clr_addt_name . ')',
                    'value' => $color->clr_id
                ];
            })->values()->toArray();
            $data['articles'] = collect($articles)->map(function($art) {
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
                        ->select('gi.receiver_unit_id', 'gi.id as gate_in_id', 'gi.gate_in_code', 'gi.challan_no', 'gi.mr_supplier_id', 'gi.mr_buyer_b_id', 'gi.package', 'gi.inv_no', 'gi.inv_date', 'gi.delivery', 'gi.total_receive_qty', 'gi.total_roll_qty', 'gi.received_by', 
                        DB::raw("CASE WHEN gi.status = 1 THEN 'Gate In' WHEN gi.status = 2 THEN 'Inventory' ELSE 'Stock' END as status"), 
                        DB::raw("CASE WHEN dig.id != NULL THEN true ELSE false END as is_direct"), 
                        DB::raw("CASE WHEN m.type = 1 THEN 'Fabric' ELSE 'Accessories' END as category"), 
                        'm.uom as uom_id', 
                        DB::raw("CASE WHEN m.gi_type = 0 THEN 'Color Wise' WHEN m.gi_type = 1 THEN 'PI Wise' WHEN m.gi_type = 2 THEN 'Package Wise' END as distribution_type"),
                        'f.sup_roll_no', 'f.shrinkage_group', 'f.shade', 'f.roll_no', 'f.inv_width', 'f.act_width', 'f.lot_no', 'f.inv_yds', 'f.inv_mtr', 'f.act_yds', 'f.before_wash_width', 'f.before_wash_length', 'f.length_1', 'f.length_2', 'f.length_3', 'f.width_1', 'f.width_2', 'f.width_3', 'f.avg_length', 'f.avg_width', 'f.shrinkage_length', 'f.shrinkage_width',
                        DB::raw("CASE WHEN f.inspection_status = 0 THEN 'Not Complete' WHEN f.inspection_status = 1 THEN 'Complete' END as inspection_status"), 'f.clr_id', 'f.total_point', 'f.avg_point', 'f.fabric_length', 'f.inspection_date', 'f.total_first_pt', 'f.total_second_pt', 'f.total_third_pt', 'f.total_fourth_pt', 'f.stl_id', 'f.order_id', 'f.po_id', 'f.cutable_witdh', 'f.roll_no_year_month', 'f.roll_no_unique', 'f.inspection_entry_status', 'f.clr_name', 'f.reference_clr_id', 'f.reference_clr_code', 
                        DB::raw("CASE WHEN barcode_status = 0 THEN 'Not Print' ELSE 'Print' END as barcode"),
                        'f.avg_shrinkage_length', 'f.avg_shrinkage_width', 'f.clr_group_id', 'f.clr_group_name', 'f.clr_group_code', 'f.binable', 'f.after_clr_group_id', 'f.after_clr_group_name', 'f.after_clr_group_code', 'f.art_id')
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
        try {
            if (!$request->has('roll_no')) {
                throw new UserDisplayableException('Roll no required!');
            }

            if (strlen($request->roll_no) == 0) {
                throw new UserDisplayableException('Valid roll no required!');
            }

            $rolls = DB::table('mbm_store_inventory.st_inspection_fabric as f')
                        ->select(
                            'g.challan_no', 'g.gate_in_code', 'f.gi_child_id',
                        'f.sup_roll_no', 'f.shrinkage_group', 'f.shade', 'f.roll_no', 'f.inv_width', 'f.act_width', 'f.lot_no', 'f.inv_yds', 'f.inv_mtr', 'f.act_yds', 'f.before_wash_width', 'f.before_wash_length', 'f.length_1', 'f.length_2', 'f.length_3', 'f.width_1', 'f.width_2', 'f.width_3', 'f.avg_length', 'f.avg_width', 'f.shrinkage_length', 'f.shrinkage_width',
                        DB::raw("CASE WHEN f.inspection_status = 0 THEN 'Not Complete' WHEN f.inspection_status = 1 THEN 'Complete' END as inspection_status"), 'f.clr_id', 'f.total_point', 'f.avg_point', 'f.fabric_length', 'f.inspection_date', 'f.total_first_pt', 'f.total_second_pt', 'f.total_third_pt', 'f.total_fourth_pt', 'f.stl_id', 'f.order_id', 'f.po_id', 'f.cutable_witdh', 'f.roll_no_year_month', 'f.roll_no_unique', 'f.inspection_entry_status', 'f.clr_name', 'f.reference_clr_id', 'f.reference_clr_code',
                        'f.avg_shrinkage_length', 'f.avg_shrinkage_width', 'f.binable', 'f.after_clr_group_id', 'f.after_clr_group_name', 'f.after_clr_group_code', 'f.art_id')
                        ->where('f.roll_no', 'LIKE', '%'.$request->roll_no.'%')
                        ->leftJoin('mbm_store_inventory.st_inspection_master as m', 'm.id', 'f.inspection_id')
                        ->leftJoin('mbm_store_inventory.gate_in as g', 'g.id', 'm.gi_id')
                        ->orderBy('f.roll_no', 'DESC')
                        ->get()->keyBy('roll_no');
            
            $rollNos = array_unique($rolls->pluck('roll_no')->toArray());

            if ($rolls->count() == 0) {
                throw new UserDisplayableException('No roll found');
            }

            $colors = material_color_by_id();
            $styles = collect(style_by_id())->keyBy('stl_id');
            $orders = collect(order_by_id())->keyBy('order_id');
            $pos = collect(po_by_id())->keyBy('po_id');
            $articles = article_by_id();

            $rollOnInventories = DB::table('mbm_store_inventory.st_inventory as i')
                                    ->select('i.roll', 'i.qty', 'i.remaining_qty')
                                    ->where('roll', 'LIKE', '%'.$request->roll_no.'%')
                                    ->get()->keyBy('roll_no');

            $rollNoInInventories = array_unique($rollOnInventories->pluck('roll')->toArray());
            $rollNos = array_merge($rollNos, $rollNoInInventories);
            unset($rollNoInInventories);
           
            $data = [];
            $rolls->map(function ($roll) use (&$data, $rollOnInventories, $styles, $orders, $articles, $colors) {

                $data[$roll->roll_no] = collect($roll)->toArray();

                $data[$roll->roll_no]['style'] = !is_null($roll->stl_id) && isset($styles[$roll->stl_id]) ? $styles[$roll->stl_id]['stl_no'] : 'N/a';
                $data[$roll->roll_no]['order'] = !is_null($roll->order_id) && isset($orders[$roll->order_id]) ? $orders[$roll->order_id]['order_code'] : 'N/a';
                $data[$roll->roll_no]['article'] = !is_null($roll->art_id) 
                                                        && isset($articles[$roll->art_id]) 
                                                        ? $articles[$roll->art_id]->art_name : 'N/a';
                $data[$roll->roll_no]['after_color_grp'] = !is_null($roll->after_clr_group_id) && isset($colors[$roll->after_clr_group_id]) ? $colors[$roll->after_clr_group_id]->clr_name . '(' . $colors[$roll->after_clr_group_id]->clr_addt_name . ')' : 'N/a';

                $data[$roll->roll_no]['inv_qty'] = isset($rollOnInventories[$roll->roll_no]) ? $rollOnInventories[$roll->roll_no]->qty : 0;
                $data[$roll->roll_no]['inv_remaining_qty'] = isset($rollOnInventories[$roll->roll_no]) ? $rollOnInventories[$roll->roll_no]->inv_remaining_qty : 0;
            });
            unset($rolls);
            
            $page = $request->has('page') ? $request->page : 1;
            $perPage = 14;
            if ($request->has('per_page')) $perPage = $request->per_page;
            
            $offset = max(0, ($page - 1) * $perPage);
            $resultArray = array_slice($data, $offset, $perPage);
            $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
            $paginator->setPath(url()->current());
            $paginator->appends(['per_page' => $perPage]);

            $data = [
                'data' => extract_paginated_response($paginator->toArray()),
                'prev_request' => $request->all()
            ];

            return response()->json($data); ;
        } catch (\Exception $ex) {
            return response()->json(['status' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }
}
