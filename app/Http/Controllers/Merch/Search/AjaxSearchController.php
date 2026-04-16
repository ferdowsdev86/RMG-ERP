<?php

namespace App\Http\Controllers\Merch\Search;

use App\Models\Merch\Style;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Models\Commercial\MrBuyer;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class AjaxSearchController extends Controller
{
    public function item(Request $request)
    {
        $data = array();
        $input = $request->all();
        $getItems = array();
        if (!empty($input['category'])) {
            $queryData = DB::table('mr_cat_item AS i')
                ->select('i.id', 'i.mcat_id', 'i.item_name', 'i.item_code', 'i.dependent_on')
                ->where('i.mcat_id', $input['category'])
                ->when(!empty($input['keyvalue']), function ($query) use ($input) {
                    return $query->where('i.item_name', 'LIKE', $input['keyvalue'] . '%')->orWhere('i.item_code', 'LIKE', $input['keyvalue'] . '%');
                });


            $getItems = $queryData->limit(10)->get();
            if (count($getItems) > 0) {
                $data['items'] = $getItems;

                $getUom = DB::table('uom')
                    ->select('measurement_name AS id', 'measurement_name AS text')
                    ->get();

                $uomData = DB::table('uom');
                $uomData_sql = $uomData->toSql();

                $itemsId = array_column($getItems->toArray(), 'id');

                $getItemUom = DB::table('mr_cat_item_uom AS iu')
                    ->select('u.measurement_name AS id', 'u.measurement_name AS text', 'iu.mr_cat_item_id')
                    ->whereIn('iu.mr_cat_item_id', $itemsId)
                    ->leftjoin(DB::raw('(' . $uomData_sql . ') AS u'), function ($join) use ($uomData) {
                        $join->on('iu.uom_id', 'u.id')->addBinding($uomData->getBindings());
                    })
                    ->get()
                    ->groupBy('mr_cat_item_id', true)
                    ->toArray();

                foreach ($getItems as $key => $item) {
                    if (isset($getItemUom[$item->id])) {
                        $item->uom = $getItemUom[$item->id];
                    } else {
                        $item->uom = $getUom;
                    }
                }

                $getCatWiseSupplier = DB::table('mr_supplier_item_type')
                    ->where('mcat_id', $input['category'])
                    ->pluck('mr_supplier_sup_id');

                $getSupplier = DB::table('mr_supplier')
                    ->select('sup_id AS id', 'sup_name AS text')
                    ->whereIn('sup_id', $getCatWiseSupplier)
                    ->where('status', 1)
                    ->get();
                $data['supplier'] = $getSupplier;
            } else {
                $val['item_name'] = '';
                $val['item_code'] = 'No Item Found!';
                $data['items'][] = $val;
            }
        }
        return $data;
    }

    public function bomItem(Request $request)
    {
        $data['type'] = 'error';
        try {
            $input = $request->all();
            $input['category'] = explode(',', $input['category']);
            $getItems = array();
            if (count($input['category']) > 0) {
                $queryData = DB::table('mr_cat_item')
                    ->select('id as mr_cat_item_id', 'mcat_id', 'item_name', 'dependent_on', 'ref_item')
                    ->addSelect(DB::raw("'' as item_description"), DB::raw("'' as uom"), DB::raw("'0' as consumption"), DB::raw("'5' as extra_percent"), DB::raw("'0' as precost_unit_price"), DB::raw("'0' as total"))
                    ->whereIn('mcat_id', $input['category'])
                    ->when(!empty($input['keyvalue']), function ($query) use ($input) {
                        return $query->where('item_name', 'LIKE', $input['keyvalue'] . '%')->orWhere('item_code', 'LIKE', $input['keyvalue'] . '%');
                    });


                $getItems = $queryData->limit(10)->get();

                if (count($getItems) > 0) {
                    $getUom = DB::table('uom')
                        ->select('measurement_name AS id', 'measurement_name AS text')
                        ->get();

                    $uomData = DB::table('uom');
                    $uomData_sql = $uomData->toSql();

                    $itemsId = array_column($getItems->toArray(), 'id');

                    $getItemUom = DB::table('mr_cat_item_uom AS iu')
                        ->select('u.measurement_name AS id', 'u.measurement_name AS text', 'iu.mr_cat_item_id')
                        ->whereIn('iu.mr_cat_item_id', $itemsId)
                        ->leftjoin(DB::raw('(' . $uomData_sql . ') AS u'), function ($join) use ($uomData) {
                            $join->on('iu.uom_id', 'u.id')->addBinding($uomData->getBindings());
                        })
                        ->get()
                        ->groupBy('mr_cat_item_id', true)
                        ->toArray();

                    foreach ($getItems as $key => $item) {
                        if (isset($getItemUom[$item->mr_cat_item_id])) {
                            $item->uom = $getItemUom[$item->mr_cat_item_id];
                        } else {
                            $item->uom = $getUom;
                        }
                    }

                    $getCatWiseSupplier = DB::table('mr_supplier_item_type')
                        ->where('mcat_id', $input['category'])
                        ->pluck('mr_supplier_sup_id');

                    $getSupplier = DB::table('mr_supplier')
                        ->select('sup_id AS id', 'sup_name AS text')
                        ->whereIn('sup_id', $getCatWiseSupplier)
                        ->where('status', 1)
                        ->get();
                    $data['supplier'] = $getSupplier;
                }
            }
            
            $data['type'] = 'success';
            $data['value'] = $getItems;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }


    public function quickItemSearch(Request $request)
    {
        $data['type'] = 'error';
        try {
            $input = $request->all();
            $input['category'] = explode(',', $input['category']);
            $getItems = array();
            if (count($input['category']) > 0) {
                $queryData = DB::table('mr_cat_item')
                    ->select('id as mr_cat_item_id', 'mcat_id', 'item_name')
                    ->addSelect(DB::raw("'' as item_description"), DB::raw("'' as uom"), DB::raw("'0' as consumption"), DB::raw("'5' as extra_percent"), DB::raw("'0' as precost_unit_price"), DB::raw("'0' as total"))
                    ->whereIn('mcat_id', $input['category'])
                    ->when(!empty($input['keyvalue']), function ($query) use ($input) {
                        return $query->where('item_name', 'LIKE', $input['keyvalue'] . '%')->orWhere('item_code', 'LIKE', $input['keyvalue'] . '%');
                    });


                $getItems = $queryData->limit(10)->get();
            }
            
            $data['type'] = 'success';
            $data['value'] = $getItems;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function article(Request $request)
    {
        $input = $request->all();
        $getArticle = DB::table('mr_article')
            ->select('id', 'art_name AS text')
            ->where('mr_supplier_sup_id', $input['mr_supplier_sup_id'])
            ->get();

        return $getArticle;
    }

    public function buyerWiseSeason(Request $request)
    {
        $getSeason = DB::table('mr_season')
            ->select('se_id AS id', 'se_name AS text')
            ->where('b_id', $request->b_id)
            ->orderBy('se_id', 'desc')
            ->get();

        return $getSeason;
    }
    public function buyerStlSeason(Request $request)
    {
        return Style::getSeasonStyleBuyerIdWise($request->b_id);
    }

    public function seasonWiseStyle(Request $request)
    {
        $seasonIdYear = explode('-', $request->mr_season_se_id);
        $seasonId = $seasonIdYear[0];
        $year = $seasonIdYear[1];
        $status = 0;
        if (isset($request->stl_type) && $request->stl_type == 'Bulk') {
            $status = 1;
        }
        $query = DB::table('mr_style')
            ->select('stl_id AS id', 'stl_no AS text')
            ->where('mr_buyer_b_id', $request->mr_buyer_b_id)
            ->where('mr_season_se_id', $seasonId)
            ->where('stl_year', $year);
        if (isset($request->stl_type)) {
            $query->where('bom_status', $status);
            $query->where('costing_status', $status);
        }
        $getStyle = $query->orderBy('stl_id', 'desc')->get();

        return $getStyle;
    }

    public function orderNo(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {

            $styleData = DB::table('mr_style');
            $styleSqlData = $styleData->toSql();

            $search = $request->keyword;
            $data = DB::table('mr_order_entry as o')
                ->select(
                    "o.order_id", DB::raw('CONCAT_WS(" - ", order_code, stl_no) AS order_stl'), 'stl.stl_id', 
                    // 'stl.stl_no'
                    DB::raw('CONCAT_WS(" - ", stl_no, s.se_name) AS stl_no')
                )
                ->whereIn('o.mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->join(DB::raw('(' . $styleSqlData . ') AS stl'), function ($join) use ($styleData) {
                    $join->on('stl.stl_id', "o.mr_style_stl_id")->addBinding($styleData->getBindings());
                })
                ->leftJoin('mr_season as s', 'stl.mr_season_se_id', 's.se_id')
                ->where(function ($q) use ($search) {
                    $q->where("o.order_code", "LIKE", "%{$search}%");
                    $q->orWhere("stl.stl_no", "LIKE", "%{$search}%");
                })
                ->groupBy('stl_id')
                ->take(30)
                ->get();
            // dd($data);
        }
        return response()->json($data);
    }

    public function orderSearch(Request $request)
    {
        // dd($request->all());
        $data = [];
        if ($request->has('keyword')) {
            $search = trim($request->keyword);
            $query = DB::table('mr_order_entry')
                ->select("order_id", 'order_code', 'mr_style_stl_id as stl_id')
                ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->where(function ($q) use ($search) {
                    $q->where("order_code", "LIKE", "%{$search}%");
                });
            if(!empty($request->b_id)){
                $query->where('mr_buyer_b_id', $request->b_id);
            }
            $data = $query->take(30)->get()->toArray();
        }
        return response()->json($data);
    }

    public function styleWiseColorInfo(int $stl_id){
        $data['po_colors'] = [];
        $data['stl_colors'] = [];
        $po_color = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_material_color as c','po.clr_id','c.clr_id')
        ->selectRaw("c.clr_id, clr_name as color_name, clr_addt_name, c.article, CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+',''), ' (PO Color)') as clr_name")
        ->where('o.mr_style_stl_id',$stl_id)
        ->whereNotNull('c.clr_name')
        ->groupBy('c.clr_id')
        ->get();

        if(count($po_color) > 0){
            $data['po_colors'] = $po_color;
        } else {
            $data['stl_colors'] = DB::table('mr_style_color as sc')
            ->join('mr_material_color as c','sc.clr_id','c.clr_id')
            ->selectRaw("c.clr_id, clr_name as color_name, clr_addt_name, c.article, CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+',''), ' (Style Color)') as clr_name")
            ->where('sc.stl_id',$stl_id)
            ->whereNotNull('c.clr_name')
            ->groupBy('c.clr_id')
            ->get();
        }

        return response()->json($data);
    }

    public function ordClrBom(Request $request){
        // dd($request->all());
        $order_id = $request->order_id;
        $stl_id = $request->stl_id;
        try {
            $data['po_colors'] = [];
            $data['stl_colors'] = [];
            $po_color = DB::table('mr_purchase_order as po')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mr_material_color as c','po.clr_id','c.clr_id')
                ->selectRaw("c.clr_id, clr_name as color_name, clr_addt_name, c.article, CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+',''), ' (PO Color)') as clr_name")
                ->where('o.order_id',$order_id)
                ->whereNotNull('c.clr_name')
                ->groupBy('c.clr_id')
                ->get();
            if(count($po_color) > 0){
                $data['po_colors'] = $po_color;
            } else {
                $data['stl_colors'] = DB::table('mr_style_color as sc')
                ->join('mr_material_color as c','sc.clr_id','c.clr_id')
                ->selectRaw("c.clr_id, clr_name as color_name, clr_addt_name, c.article, CONCAT_WS(' | ',REPLACE(REPLACE(clr_name, ',', ''),'+',''),REPLACE(REPLACE(clr_addt_name, ',', ''),'+',''), ' (Style Color)') as clr_name")
                ->where('sc.stl_id',$stl_id)
                ->whereNotNull('c.clr_name')
                ->groupBy('c.clr_id')
                ->get();
            }
            $data['order_bom'] = DB::table('mr_order_bom_costing_booking as bom')
                ->select(
                    'bom.order_id', 'bom.id as bom_id', 'bom.mr_cat_item_id as item_id',
                    'i.item_name',
                )
                ->leftJoin('mr_cat_item as i', 'bom.mr_cat_item_id', 'i.id')
                ->where('bom.order_id', $order_id)
                ->where(function ($q) {
                    $q->whereIn('i.ref_item', ['fabric', 'pocketing', 'interlining'])
                        ->orWhere('bom.mr_material_category_mcat_id', 1);
                })
                ->orderBy('i.id', 'asc')
                ->get();
            // dd($data['order_bom']);
            return response()->json([
                'type' => 'success',
                'value' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'type' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    public function orderByrSearch(Request $request)
    {        
        $b_id = isset($request->b_id) ? (int) $request->b_id : '';
        $query = DB::table('mr_order_entry as o')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id');

        if ($b_id) {
            $buyers = in_array($b_id, MrBuyer::$orderShareGroup) ? MrBuyer::$orderShareGroup : [$request->b_id];
            $query->whereIn('o.mr_buyer_b_id',$buyers);
        }

        if (isset($request->not_in_orders) && $request->not_in_orders != null) {
            $ordEx = array_filter(explode(',', $request->not_in_orders));
            if(count($ordEx) > 0){
                $query->whereNotIn('o.order_id', $ordEx);
            }
        }

        $query->where('o.order_code','LIKE',"%{$request->search_text}%");

        if (!empty($request->in_orders)) {
            $query->orWhereIn('o.order_id', $request->in_orders);
        }

        $query->select('o.order_id', 'o.order_status', 'o.order_code', 'order_qty','o.mr_style_stl_id','o.unit_id', 's.stl_no', 'o.prod_unit as previous_prod_unit', 'o.prod_unit', 'o.mr_season_se_id', 'o.order_month', 'o.order_year', DB::raw("CONCAT(o.order_year, '-', LPAD(o.order_month, 2, '0')) as yr_mon"), 's.prd_type_id', DB::raw("'0' as qty"), DB::raw("'0' as liability_qty"), 'o.mr_buyer_b_id', 'o.order_ref_no', 'o.order_delivery_date', 'o.pcd', 'o.res_id', 'o.lsa_status', 'o.order_type', 'o.product_no')
            ->orderBy('o.order_id', 'desc');
        $orders = $query->take(30)->get();
        
        return response()->json($orders);
    }

    public function styleByrSearch(Request $request)
    {
        $query = DB::table('mr_style as s')
            ->join('mr_season as ms','s.mr_season_se_id','ms.se_id')
            ->join('mr_product_type as p','s.prd_type_id','p.prd_type_id');
        if(!empty($request->b_id)){
            $query->where('s.mr_buyer_b_id',$request->b_id);
        }
        if(!empty($request->b_ids)){
            $query->whereIn('s.mr_buyer_b_id',$request->b_ids);
        }
        if(!empty($request->prd_status)){
            $query->where('p.status', $request->prd_status);
        }
        $query->where('s.stl_no','LIKE',"%{$request->search_text}%")
            ->select(DB::raw("CONCAT_WS('-', s.stl_no, ms.se_name) as stl_no"), 's.stl_id as mr_style_stl_id', 's.mr_season_se_id', 's.stl_year', 's.prd_type_id', 's.gmt_id', DB::raw("'0' as qty"), DB::raw("null as lsa_status"), 's.stl_product_name', DB::raw('DATE_ADD(CURDATE(), INTERVAL 21 DAY) AS order_delivery_date'), DB::raw('DATE_ADD(CURDATE(), INTERVAL 21 DAY) AS min_delivery_date'), 's.mr_buyer_b_id', 's.mr_brand_br_id', 'p.status as prd_status');
        if(!empty($request->stl_size_group)){
            $query->leftJoin('mr_stl_size_group as ssg','s.stl_id','ssg.mr_style_stl_id')
                ->addSelect('ssg.mr_product_size_group_id as size_group_id', 's.mr_team_id');
        }
        $query->orderBy('s.stl_id', 'desc');
        $orders = $query->take(30)->get();
        // dd($request->all(), $orders);
        return response()->json($orders);
    }

    public function styleById(Request $request)
    {
        $query = DB::table('mr_style as s')
            ->join('mr_season as ms','s.mr_season_se_id','ms.se_id')
            ->join('mr_product_type as p','s.prd_type_id','p.prd_type_id')
            ->where('s.stl_id', $request->stl_id);
        $query->where('s.stl_no','LIKE',"%{$request->search_text}%")
            ->select(DB::raw("CONCAT_WS('-', s.stl_no, ms.se_name) as stl_no"), 's.stl_id as mr_style_stl_id', 's.mr_season_se_id', 's.stl_year', 's.prd_type_id', 's.gmt_id', DB::raw("'0' as qty"), DB::raw("null as lsa_status"), 's.stl_product_name', DB::raw('DATE_ADD(CURDATE(), INTERVAL 21 DAY) AS order_delivery_date'), DB::raw('DATE_ADD(CURDATE(), INTERVAL 21 DAY) AS min_delivery_date'), 's.mr_buyer_b_id', 's.mr_brand_br_id', 'p.status as prd_status');
        if(isset($request->stl_size_group)){
            $query->leftJoin('mr_stl_size_group as ssg','s.stl_id','ssg.mr_style_stl_id')
                ->addSelect('ssg.mr_product_size_group_id as size_group_id', 's.mr_team_id');
        }
        $orders = $query->first();
        return response()->json($orders);
    }

    public function poNo(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {
            $orderData = DB::table('mr_order_entry');
            $orderSqlData = $orderData->toSql();
            $search = $request->keyword;
            $data = DB::table('mr_purchase_order as o')
                ->select('o.po_id', 'o.po_no')
                ->where('o.sent_commercial', 1)
                ->whereIn('ord.mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->leftJoin(DB::raw('(' . $orderSqlData . ') AS ord'), function ($join) use ($orderData) {
                    $join->on('ord.order_id', "o.mr_order_entry_order_id")->addBinding($orderData->getBindings());
                })
                ->where(function ($q) use ($search) {
                    $q->where("o.po_no", "LIKE", "%{$search}%");
                })
                ->take(20)
                ->get();
        }
        return response()->json($data);
    }

    public function poColorList($order_id=null)
    {

        $po_color = DB::table('mr_purchase_order as po')
            ->join('mr_material_color as mmc','po.clr_id','mmc.clr_id')
            ->where('po.mr_order_entry_order_id',$order_id)
            ->select('po.po_id', 'po.po_no', 'mmc.clr_id', 'mmc.clr_name',DB::raw("CONCAT_WS(' | ',po.po_no,mmc.clr_name,mmc.clr_addt_name) as po_clr"))
            ->orderBy('po.po_no', 'asc')
            ->get();
        return response()->json($po_color);
    }
    public function colorList($order_id=null)
    {

        $colorList = DB::table('mr_purchase_order as po')
            ->join('mr_material_color as mmc','po.clr_id','mmc.clr_id')
            ->where('po.mr_order_entry_order_id',$order_id)
            ->select('mmc.clr_id', 'mmc.clr_name', 'mmc.clr_addt_name',
                DB::raw("CONCAT_WS(' | ',mmc.clr_name,mmc.clr_addt_name) as full_clr_name")
            )
            ->groupBy('mmc.clr_id')
            ->orderBy('po.po_no', 'asc')
            ->get();
        return response()->json($colorList);
    }

    public function groupPoNo(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {
            $orderData = DB::table('mr_order_entry');
            $orderSqlData = $orderData->toSql();
            $search = $request->keyword;
            $data = DB::table('mr_purchase_order as o')
                ->select('o.po_no', 'ord.order_code', 'ord.order_id')
                ->where('o.sent_commercial', 1)
                ->whereIn('ord.mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->leftJoin(DB::raw('(' . $orderSqlData . ') AS ord'), function ($join) use ($orderData) {
                    $join->on('ord.order_id', "o.mr_order_entry_order_id")->addBinding($orderData->getBindings());
                })
                ->where(function ($q) use ($search) {
                    $q->where("o.po_no", "LIKE", "%{$search}%");
                })
                ->groupBy('o.po_no')
                ->take(20)
                ->get();
        }
        return response()->json($data);
    }

    public function stlSearchWithR(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {
            $search = $request->keyword;
            $data = DB::table('mr_style as s')
                ->select('s.stl_id', 's.stl_no', DB::raw('CONCAT_WS(" - ", stl_no, b_name, prd_type_name) AS stl_info'))
                ->leftJoin('mr_buyer as b', 's.mr_buyer_b_id', 'b.b_id')
                ->leftJoin('mr_product_type as p', 's.prd_type_id', 'p.prd_type_id')
                ->whereIn('s.mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->where('s.costing_status', 1)
                ->where(function ($q) use ($search) {
                    $q->where("s.stl_no", "LIKE", "{$search}%");
                    $q->orWhere("p.prd_type_name", "LIKE", "{$search}%");
                    $q->orWhere("b.b_name", "LIKE", "{$search}%");
                })
                ->take(30)
                ->get();
        }
        return response()->json($data);
    }

    public function styleSearch(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {

            $search = $request->keyword;
            $data = DB::table('mr_style')
                ->select('stl_id', 'stl_no')
                ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->where('costing_status', 1)
                ->where(function ($q) use ($search) {
                    $q->orWhere("stl_no", "LIKE", "%{$search}%");
                })
                ->take(30)
                ->get();
        }
        return response()->json($data);
    }

    public function templateSearch(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {

            $search = $request->keyword;
            $data = DB::table('mr_cost_template')
                ->select('id as stl_id', 'name as stl_no')
                // ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->where(function ($q) use ($search) {
                    $q->orWhere("name", "LIKE", "%{$search}%");
                })
                ->take(30)
                ->get();
        }
        return response()->json($data);
    }

    public function bulkOrderNo(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {
            $search = $request->keyword;
            $data = DB::table('mr_order_entry')
                ->select("order_id", 'order_code')
                ->where("order_code", "LIKE", "%{$search}%")
                ->take(30)
                ->get();
        }

        return response()->json($data);
    }
    
    public function singleStlSearch(Request $request)
    {
        $id = $request->keyword;
        $data = Style::getStyleIdWiseStyleInfo($id, ['stl_id', 'stl_no']);
        return response()->json($data);
    }

    public function sampleCourierStyles(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {
            $search = $request->keyword;
            $data = DB::table('mr_style as s')
                ->leftJoin('mr_season as se', 's.mr_season_se_id', 'se.se_id')
                ->select("s.stl_id", 's.stl_no', 's.stl_year', 'se.se_name')
                ->whereIn('s.mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->where("s.stl_no", "LIKE", "%{$search}%")
                ->take(30)
                ->get();
        }

        return response()->json($data);
    }

    public function bulkStyleNo(Request $request)
    {
        $data = [];
        if ($request->has('keyword')) {
            $search = $request->keyword;
            $data = DB::table('mr_style as s')
                ->select("s.stl_id", 's.stl_no', 's.stl_year', 'se.se_name')
                ->leftJoin('mr_season as se', 's.mr_season_se_id', 'se.se_id')
                ->whereIn('s.mr_buyer_b_id', auth()->user()->buyer_permissions())
                ->where("s.stl_no", "LIKE", "%{$search}%")
                ->where('s.bom_status', 1)
                ->where('s.costing_status', 1)
                // ->where('s.stl_smv', '!=', 0)
                ->take(30)
                ->get();
        }

        return response()->json($data);
    }

    public function port(Request $request)
    {
        $getPort = DB::table('cm_port')
            ->select('id AS id', 'port_name AS text')
            ->where('cnt_id', $request->cnt_id)
            ->orderBy('id', 'desc')
            ->get();

        return $getPort;
    }

    public function styleInfo(Request $request)
    {
        // return $request->all();
        $getStyle = Style::getStyleIdWiseStyleInfo($request->stl_id, $request->key);
        if (in_array('mr_brand_br_id', $request->key)) {
            $brand = brand_by_id();
            $getStyle->brand = $brand[$getStyle->mr_brand_br_id]->br_name ?? '';
        }
        return response()->json($getStyle);
    }
}
