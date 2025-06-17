<?php

namespace App\Http\Controllers\StoreInventory;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Inventory\MrCatItem;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\StoreInventory\StStocks;
use App\Models\StoreInventory\Setup\Bin;
use App\Models\StoreInventory\StInventory;
use App\Exceptions\UserDisplayableException;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\StoreInventory\StoreInventoryStocks;
use App\Exports\StoreInventory\ErpStore\ErpStockReport;
use App\Exports\StoreInventory\ErpStore\InventoryTransaction;
use App\Exports\StoreInventory\ErpStore\ReceiveIssueTransactionReport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Exports\StoreInventory\ErpStore\GateInToInventory;


use Carbon\Carbon;

class StockController extends Controller
{
    private $_existingStocks = [];

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $uom = uom_by_id();
        $item = item_by_id();

      $getSotck = StoreInventoryStocks::select('item_id', 'order_id', DB::raw("SUM(qty) as qty"), 'item_type')->orderBy('id', 'desc')->groupBy('order_id', 'item_id')->get();
      $getStockInventory = StInventory::query()->where('inspection_type', 'Fabric')->get();

        $getSotck = collect($getSotck)->map(function($q)use($uom,$item, $getStockInventory){

            $q->total_roll = $getStockInventory->where('item_id', $q->item_id)->where('order_id', $q->order_id)->count();
            $q->item_type = $q->item_type;
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->item_name = $item[$q->item_id]->item_name??'';

            $getData = DB::table("mr_order_entry as me")
            ->leftJoin("mr_buyer as mb", "mb.b_id", "me.mr_buyer_b_id")
            ->leftJoin("mr_style as ms", "ms.stl_id", "me.mr_style_stl_id")
            ->where("order_id", $q->order_id)
            ->first();

            $q->b_name = $getData->b_name;
            $q->stl_no = $getData->stl_no;
            $q->order_code = $getData->order_code;



            return $q;
        });
       // dd($getSotck);
        $stock_data['regular'] = $getSotck;

        return view("store_inventory.stock.list", compact("stock_data"));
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
        //
    }
    public function stockQty(Request $request)
    {
        $data['value']  = DB::table('mbm_store_inventory.st_inventory as a')
            ->leftJoin('mbm_store_inventory.st_warehouse as b', 'a.ware_house_id', 'b.id')
            ->leftJoin('mbm_store_inventory.st_bin as c', 'a.bin_id', 'c.id')
            ->leftJoin('mbm_store_inventory.st_inspection_fabric as d', 'a.roll', 'd.roll_no')
            ->leftJoin('mr_material_color as e', 'a.clr_id', 'e.clr_id')
            ->leftJoin('mr_supplier_shades as s_sd', 'a.shade_id', 's_sd.id')
            ->leftJoin('mr_tex_count as m_tex', 'a.tex_id', 'm_tex.id')
            ->leftJoin('mr_product_size as siz', 'a.size_id', 'siz.id')
            ->where('a.order_id',$request->order_id)
            ->where('a.item_id',$request->item_id)
            ->where('a.remaining_qty', '<>', '0')
            ->whereNotNull('a.remaining_qty')
            ->select('a.*', 'b.name as warehouse_name', 'm_tex.tex_name', 's_sd.shade_name', 'c.name as bin_name','e.clr_name', 'd.sup_roll_no', 'siz.mr_product_pallete_name')
            ->get();

        /*if ($request->item_id == '167'){
            $stock = StStocks::query()
                ->with(['shade','tex'])
                ->where(['order_id' => $request->order_id, 'item_id' => $request->item_id,])
                ->whereIn('clr_id', $data['value']->pluck('clr_id'))
                ->get(['shade_id', 'tex_id'])
                ->toArray();

            $data['value'] = $data['value']->map(function ($item, $index) use ($stock){
                return array_merge((array)$item, $stock[$index]);
            });
        }*/

        $data['sum']= $data['value']->sum('remaining_qty');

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

    public function getErpStockItems(Request $request)
    {
        try {
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Please mention Unit.");
            }

            if (!$request->has('type')) {
                throw new UserDisplayableException("Please mention type.");
            }

            // if (!$request->has('category')) {
            //     throw new UserDisplayableException("Please mention category.");
            // }
            DB::enableQueryLog();
            if ($request->has('category')) {
                $items = DB::table("mbm_store_inventory.st_inventory as si")
                            ->select('i.matitem_name as label', 'i.matitem_id as value')
                            ->join('mr_material_item as i', 'i.matitem_id', 'si.item_id')
                            ->where('si.inspection_type', $this->_categoryParser($request->category))
                            ->get()->keyBy('value');

                $items2 = DB::table('mbm_store_inventory.st_issue as si')
                            ->select('i.matitem_name as label', 'i.matitem_id as value')
                            ->join('mbm_store_inventory.st_issue_details as sid', 'sid.issue_id', 'si.id')
                            ->join('mr_material_item as i', 'i.matitem_id', 'sid.item_id');

                if ($request->category != 1) {
                    $items2 = $items2->whereIn('i.mcat_id', MrCatItem::CAT_ACCESSORIES);
                } else {
                    $items2 = $items2->whereIn('i.mcat_id', MrCatItem::CAT_FABRIC);
                }

                $items2 = $items2->get()->keyBy('value');

                // dd($items->toArray(), $items2->toArray());

                // dd($items);

                $_items = [];
                if ($items) {
                    collect($items)->map(function($item) use (&$_items) {
                        if (gettype($item)  == 'array') {
                            $_items[] = [
                                'label' => $item['label'],
                                'value' => $item['value'],
                            ];
                        }

                        if (gettype($item)  == 'object') {
                            $_items[] = [
                                'label' => $item->label,
                                'value' => $item->value,
                            ];
                        }
                    });
                }

                // $_items = array_unique($_items);

                // dd($_items);

                sort($_items);
                if ($request->has('search') && strlen($request->search) > 0) {
                    $_items = collect($_items)->map(function($item) use ($request) {
                        if (strstr($item['label'], $request->search)) {
                            return $item;
                        }
                        return null;
                    })->filter();
                }

                $_items = collect($_items)->take(15)->toArray();
                // dd($_items);

                // dd($_items);
                $returnableItems = [];
                if (count($_items)) {
                    collect($_items)->map(function($item) use (&$returnableItems) {
                        $returnableItems[] = [
                            'label' => $item['label'],
                            'value' => $item['value']
                        ];
                    });
                }

                return response()->json($returnableItems);
            }
        } catch (Exception $e) {
            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    public function getInventoryTransaction()  /// get Inventory Transaction report lists
    {

        try {
            $dateString = date('Y-m-d');
            $dateTime = date_create($dateString);
            $data = [
                'types' => [
                    [ 'label' => 'Raw Material', 'value' => 'material' ],
                    // [ 'label' => 'Machinary', 'value' => 'machinary' ],
                    // [ 'label' => 'Stationary', 'value' => 'stationary' ],
                ],
                'units' => collect(unit_by_id())->whereIn('hr_unit_id',auth()->user()->unit_permissions())->map(function ($u) { return ['label'=>$u['hr_unit_short_name'], 'value' => $u['hr_unit_id']]; })->values()->all(),
                'start_date' => $dateTime->format('Y-m-d'),
                'end_date' => date('Y-m-d'),
                'current_date' => date('Y-m-d')
            ];

            return view('store_inventory.stock.inventory-transaction', compact('data'));
        } catch (Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    /**
     * Summary of _initStockExists
     * @return void
     */
    private function _initStockExists(Request $request)
    {
        $this->_existingStocks = collect(
            DB::select("SELECT CONCAT_WS('-', s.order_id, COALESCE(s.clr_id, 'n/a'), s.item_id) AS grp_key, SUM(s.qty) AS total_qty FROM mbm_store_inventory.st_stocks s WHERE s.unit_id = $request->unit GROUP BY grp_key")
        )->keyBy('grp_key');
    }

    /**
     * Summary of _checkExistsInStock
     * if return >= 0 meaning stock present if -1 meaning not found in stock
     * @param string $key
     * @return int
     */
    private function _checkExistsInStock(string $key)
    {
        return isset($this->_existingStocks[$key]) ? $this->_existingStocks[$key]->total_qty : -1;
    }



    public function postInventoryTransaction(Request $request)  /// get Inventory Transaction report data
    {
        // dd($request->all());
        try {
            if (!$request->has('unit') || is_null($request->unit)) {
                throw new UserDisplayableException("Please provide a Unit.");
            }

            if (!$request->has('type') || $request->type != 'material') {
                throw new UserDisplayableException("Please provide a type and it must be Raw Material ");
            }

            if (!$request->has('start_date') || strlen($request->start_date) == 0) {
                throw new UserDisplayableException("Please provide a Date.");
            }

            $unit = $request->unit;
            $type = $request->type;
            $category = $request->category;
            $item = $request->item;
            $search = $request->has('search') ? $request->search : '';
            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $unit_name = unit_by_id()->toArray()[$unit]['hr_unit_short_name'];

            if ($request->report_type == 1) {
                $startDate = $request->start_date;
                $endDate = $request->start_date;
            }

            if ($request->report_type == 3) {
                // $dateString = '01-06-2023';
                // $dateTime = date_create($dateString);
                // $startDate = $dateTime->format('Y-m-d');
                // $endDate = $request->start_date;
                $startDate = $request->start_date;
                $endDate = $request->start_date;
            }

            $startDate = $startDate . ' 00:00:00';
            $endDate = $endDate . ' 23:59:59';

            $title = (!is_null($category) ? $this->_categoryParser($category) : 'Material') . " ERP Report of " . $unit_name;
            $category = [1, 2, 3];
            if ($request->has('category') && in_array($request->category, [1, 2])) {

                if ($request->category == 2) {
                    $category = MrCatItem::CAT_ACCESSORIES;
                }
                if ($request->category == 1) {
                    $category = MrCatItem::CAT_FABRIC;
                }
            }
            if ($request->has('item')) {
                $items = [$request->item];
            }

            if (!$request->has('item') || is_null($request->item) || $request->item == '') {
                $items = DB::table("mbm_store_inventory.st_stocks as s")->select("s.item_id as id")
                            ->join("mr_cat_item as i", "i.id", "s.item_id")
                            ->distinct()
                            ->whereIn("i.mcat_id", $category)
                            ->orderBy('i.item_name', 'ASC')
                            ->get()->pluck('id')->toArray();
            }
            // dd($category);
            // if($category == 1){

            if($request->report_type == 2){

                $data = [
                    'startDate' => $startDate,
                    'endDate' => $endDate,
                    'unit' => $unit,
                    'request' => $request,
                    'category' => $category,
                    'items' => $items,
                ];
                $info = $this->inventoryTransactionData($data);

                // $startDate1 = '2024-07-01'. ' 00:00:00';
                // $openingFCR = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                //             ->leftJoin('mbm_store_inventory.gate_in as gi','f.gi_id','gi.id')
                //             // ->whereNull('si.roll')
                //             // ->whereBetween('gi.receive_date', [$startDate1, $startDate])
                //             ->where('gi.receive_date', '<', $startDate)
                //             ->when($unit, function ($query, $unit) {
                //                 return $query->where('f.unit_id', $unit);
                //             })
                //             ->select(
                //                 "f.id","f.unit_id","f.art_id","f.roll_type", "o.order_code","c.clr_name","f.roll_no","f.gi_id",
                //                 "s.stl_no as style_no","si.item_id", "i.item_name", "i.item_code",
                //                 "u.hr_unit_short_name as unit",
                //                 "si.uom_id", "um.measurement_short_name as uom",
                //                 "b.b_shortname as buyer","subc.msubcat_name as subcat",
                //                 DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Fabrics' END as category"),
                //                 DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, f.unit_id) as ocu_key"),
                //                 DB::raw("
                //                         CASE
                //                             WHEN f.order_id IS NOT NULL THEN f.order_id
                //                             ELSE gi_order_id
                //                         END
                //                         as order_id
                //                 "),
                //                 DB::raw("sum(o.order_qty) as order_qty"),
                //                 DB::raw("
                //                     SUM(
                //                         CASE
                //                             WHEN ref_act_yds IS NOT NULL THEN ref_act_yds
                //                             ELSE inv_yds
                //                         END
                //                     ) as openingYds
                //                 "),
                //                 DB::raw("
                //                         CASE
                //                             WHEN f.fc_id IS NOT NULL THEN f.fc_id
                //                             ELSE gi_clr_id
                //                         END
                //                     as fc_id
                //                 "),
                //                 DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"),
                //                 DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                //                 )
                //         ->leftJoin("mr_order_entry as o", function ($join) use ($request) {
                //             $join->on('o.order_id', '=', DB::raw('CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END'));
                //         })
                //         ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
                //         ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                //         ->leftJoin('mbm_store_inventory.st_inventory as si', 'f.roll_no', '=', 'si.roll')
                //         ->leftJoin("mr_cat_item as i", "i.id", "si.item_id")
                //         ->leftJoin("mr_material_sub_cat as subc","subc.msubcat_id","i.mr_material_sub_cat_id")
                //         ->leftJoin("uom as um", "um.id", "si.uom_id")
                //         ->leftJoin("hr_unit as u", "u.hr_unit_id", "f.unit_id")
                //         ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                //         ->whereNotNull('f.created_at')
                //         ->where('f.created_at', '>', $startDate1)
                //         ->whereIn('f.roll_type', [1, 3])
                //         // ->where('f.order_id',16549)
                //         ->groupBy('ocu_key')
                //         ->get()->toArray();

                // $opeingRetun  = DB::table('mbm_store_inventory.st_return_details as srd')
                //                 ->leftJoin('mbm_store_inventory.st_return as sr','sr.id','srd.issue_id')
                //                 ->where('srd.created_at', '<', $startDate)
                //                 ->when($unit, function ($query, $unit) {
                //                     return $query->where('sr.unit_id', $unit);
                //                 })
                //                 ->when($category, function ($query, $category) {
                //                     return $query->where('sr.type', $category);
                //                 })
                //                 ->when($items, function ($query, $items) {
                //                     return $query->whereIn('srd.item_id', $items);
                //                 })
                //                 // ->where('srd.order_id',14883) ->where('srd.clr_id',7429)
                //                 ->select("srd.id","sr.unit_id","srd.order_id","srd.clr_id",DB::raw("SUM(srd.stock_qty) as stockQty"),
                //                 DB::raw("SUM(srd.leftover_qty) as leftoverQty"),
                //                 DB::raw("SUM(srd.inventory_qty) as inventoryQty"),
                //                 DB::raw("CONCAT_WS('-', srd.order_id, srd.clr_id, sr.unit_id) as ocu_key"),
                //                 )
                //                 ->groupBy('ocu_key')
                //                 ->get();

                // $opeinIssue = DB::table('mbm_store_inventory.st_issue_details as stid')
                //             ->leftJoin('mbm_store_inventory.st_stocks as sts', 'stid.stock_id', '=', 'sts.id')
                //             ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', '=', 'stid.issue_id')

                //             ->when($unit, function ($query, $unit) {
                //                 return $query->where('sts.unit_id', $unit);
                //             })
                //             ->select("stid.id","sts.unit_id","sts.art_id","stid.order_id","stid.clr_id",DB::raw("SUM(stid.qty) as issueYds"),
                //                 DB::raw("CONCAT_WS('-', stid.order_id, CASE WHEN stid.clr_id > 0 THEN stid.clr_id ELSE 'n/a' END, sts.unit_id) as ocu_key"),
                //             )
                //             ->leftJoin("mr_order_entry as o", "o.order_id", "stid.order_id")
                //             ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                //             ->leftJoin("mr_material_color as c", "c.clr_id", "stid.clr_id")
                //             ->leftJoin("mr_cat_item as i", "i.id", "stid.item_id")
                //             ->where('si.issue_date', '<', $startDate)
                //             ->when($category, function ($query, $category) {
                //                 return $query->where('i.mcat_id', $category);
                //             })
                //             ->when($items, function ($query, $items) {
                //                 return $query->whereIn('i.id', $items);
                //             })
                //             //   ->where('stid.order_id', 11834)
                //             //     ->where('si.clr_id', 4800)
                //             ->groupBy('ocu_key')
                //             ->get();
                //             //   ->keyBy('ocu_key')->toArray();

                // $receivedFCR = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                //             ->leftJoin('mbm_store_inventory.gate_in as gi','f.gi_id','gi.id')
                //             // ->whereNull('si.roll')
                //             ->whereBetween('gi.receive_date', [$startDate, $endDate])
                //             ->when($unit, function ($query, $unit) {
                //                 return $query->where('f.unit_id', $unit);
                //             })
                //             ->select(
                //                 "f.id","f.unit_id","f.art_id","f.roll_type", "o.order_code","c.clr_name","f.roll_no","f.gi_id",
                //                 "s.stl_no as style_no","si.item_id", "i.item_name", "i.item_code",
                //                 "u.hr_unit_short_name as unit",
                //                 "si.uom_id", "um.measurement_short_name as uom",
                //                 "b.b_shortname as buyer","subc.msubcat_name as subcat",
                //                 DB::raw("sum(inv_yds) as inv_yds"),
                //                 DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Fabrics' END as category"),
                //                 DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, f.unit_id) as ocu_key"),
                //                 DB::raw("
                //                         CASE
                //                             WHEN f.order_id IS NOT NULL THEN f.order_id
                //                             ELSE gi_order_id
                //                         END
                //                         as order_id
                //                 "),
                //                 DB::raw("sum(o.order_qty) as order_qty"),
                //                 DB::raw("
                //                     SUM(
                //                         CASE
                //                             WHEN ref_act_yds IS NOT NULL THEN ref_act_yds
                //                             ELSE inv_yds
                //                         END
                //                     ) as receivedYds
                //                 "),
                //                 DB::raw("
                //                         CASE
                //                             WHEN f.fc_id IS NOT NULL THEN f.fc_id
                //                             ELSE gi_clr_id
                //                         END
                //                     as fc_id
                //                 "),
                //                 DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"),
                //                 DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                //                 )
                //         ->leftJoin("mr_order_entry as o", function ($join) use ($request) {
                //             $join->on('o.order_id', '=', DB::raw('CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END'));
                //         })
                //         ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
                //         ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                //         ->leftJoin('mbm_store_inventory.st_inventory as si', 'f.roll_no', '=', 'si.roll')
                //         ->leftJoin("mr_cat_item as i", "i.id", "si.item_id")
                //         ->leftJoin("mr_material_sub_cat as subc","subc.msubcat_id","i.mr_material_sub_cat_id")
                //         ->leftJoin("uom as um", "um.id", "si.uom_id")
                //         ->leftJoin("hr_unit as u", "u.hr_unit_id", "f.unit_id")
                //         ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                //         ->whereNotNull('f.created_at')
                //         ->whereIn('f.roll_type', [1, 3])
                //         ->groupBy('ocu_key')
                //         ->get()->toArray();
                //         // dd(collect($receivedFCR)->sum('inv_yds'));

                // $issue = DB::table('mbm_store_inventory.st_issue_details as stid')
                //         ->leftJoin('mbm_store_inventory.st_stocks as sts', 'stid.stock_id', '=', 'sts.id')
                //         ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', '=', 'stid.issue_id')
                //         ->when($unit, function ($query, $unit) {
                //             return $query->where('sts.unit_id', $unit);
                //         })
                //         ->select("stid.id","sts.unit_id","sts.art_id","stid.order_id","stid.clr_id",DB::raw("SUM(stid.qty) as issueYds"),
                //         DB::raw("CONCAT_WS('-', stid.order_id, CASE WHEN stid.clr_id > 0 THEN stid.clr_id ELSE 'n/a' END, sts.unit_id) as ocu_key"),
                //         DB::raw("sum(o.order_qty) as order_qty")
                //         )
                //         ->leftJoin("mr_order_entry as o", "o.order_id", "stid.order_id")
                //         ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                //         ->leftJoin("mr_material_color as c", "c.clr_id", "stid.clr_id")
                //         ->leftJoin("mr_cat_item as i", "i.id", "stid.item_id")
                //         ->whereBetween('si.issue_date', [$startDate, $endDate])
                //         ->when($category, function ($query, $category) {
                //             return $query->where('i.mcat_id', $category);
                //         })
                //         ->when($items, function ($query, $items) {
                //             return $query->whereIn('i.id', $items);
                //         })
                //         ->groupBy('ocu_key')
                //         ->get();
                // // dd(collect($issue)->sum('issueYds'));

                // $retunData  = DB::table('mbm_store_inventory.st_return_details as srd')
                //         ->leftJoin('mbm_store_inventory.st_return as sr','sr.id','srd.issue_id')
                //         ->whereBetween('srd.created_at', [$startDate, $endDate])
                //         ->when($unit, function ($query, $unit) {
                //             return $query->where('sr.unit_id', $unit);
                //         })
                //         ->when($category, function ($query, $category) {
                //             return $query->where('sr.type', $category);
                //         })
                //         ->when($items, function ($query, $items) {
                //             return $query->whereIn('srd.item_id', $items);
                //         })
                //         // ->where('srd.order_id',14883) ->where('srd.clr_id',7429)
                //         ->select("srd.id","sr.unit_id","srd.order_id","srd.clr_id",DB::raw("SUM(srd.stock_qty) as stockQty"),
                //         DB::raw("SUM(srd.leftover_qty) as leftoverQty"),
                //         DB::raw("SUM(srd.inventory_qty) as inventoryQty"),
                //         DB::raw("CONCAT_WS('-', srd.order_id, srd.clr_id, sr.unit_id) as ocu_key"),
                //         )
                //         ->groupBy('ocu_key')
                //         ->get();

                // $openingFCRKeyBy =  collect($openingFCR)->keyBy('ocu_key')->toArray();
                // $receivedFCRKeyBy =  collect($receivedFCR)->keyBy('ocu_key')->toArray();
                // $openingFCRs = array_keys($openingFCRKeyBy);
                // $receivedFCRs = array_keys($receivedFCRKeyBy);
                // $orKeys = collect(array_merge($openingFCRs, $receivedFCRs))->unique()->values()->toArray();
                // $rollInfos = collect(array_merge($openingFCR, $receivedFCR))->unique('ocu_key')->values()->toArray();
                $issue = $info['issue'];
                $retunData = $info['retunData'];
                $receivedFCR = $info['receivedFCR'];
                $opeingRetun = $info['opeingRetun'];
                $opeinIssue = $info['opeinIssue'];
                $openingFCR = $info['openingFCR'];
                $rollInfos = $info['rollInfos'];
                $orKeys = $info['orKeys'];

            }else{

            $openingFCR = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                            ->leftJoin('mbm_store_inventory.gate_in as gi','f.gi_id','gi.id')
                            // ->whereNull('si.roll')
                            ->where('gi.receive_date', '<', $startDate)
                            ->when($unit, function ($query, $unit) {
                                return $query->where('f.unit_id', $unit);
                            })
                            ->select(
                                "f.id","f.unit_id","f.art_id","f.roll_type", "o.order_code","c.clr_name","f.roll_no","f.gi_id",
                                "s.stl_no as style_no","si.item_id", "i.item_name", "i.item_code",
                                "u.hr_unit_short_name as unit",
                                "si.uom_id", "um.measurement_short_name as uom",
                                "b.b_shortname as buyer","subc.msubcat_name as subcat",
                                DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Fabrics' END as category"),
                                DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, f.unit_id) as ocu_key"),
                                DB::raw("
                                        CASE
                                            WHEN f.order_id IS NOT NULL THEN f.order_id
                                            ELSE gi_order_id
                                        END
                                        as order_id
                                "),
                                DB::raw("sum(o.order_qty) as order_qty"),
                                DB::raw("
                                    SUM(
                                        CASE
                                            WHEN ref_act_yds IS NOT NULL THEN ref_act_yds
                                            ELSE inv_yds
                                        END
                                    ) as openingYds
                                "),
                                DB::raw("
                                        CASE
                                            WHEN f.fc_id IS NOT NULL THEN f.fc_id
                                            ELSE gi_clr_id
                                        END
                                    as fc_id
                                "),
                                DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"),
                                DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                                )
                        ->leftJoin("mr_order_entry as o", function ($join) use ($request) {
                            $join->on('o.order_id', '=', DB::raw('CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END'));
                        })
                        ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
                        ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                        ->leftJoin('mbm_store_inventory.st_inventory as si', 'f.roll_no', '=', 'si.roll')
                        ->leftJoin("mr_cat_item as i", "i.id", "si.item_id")
                        ->leftJoin("mr_material_sub_cat as subc","subc.msubcat_id","i.mr_material_sub_cat_id")
                        ->leftJoin("uom as um", "um.id", "si.uom_id")
                        ->leftJoin("hr_unit as u", "u.hr_unit_id", "f.unit_id")
                        ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                        // ->whereNotNull('f.created_at')
                        ->whereIn('f.roll_type', [1, 3])
                        // ->where('f.order_id',16549)
                        ->groupBy('ocu_key')
                        ->get()->toArray();

                $opeingRetun  = DB::table('mbm_store_inventory.st_return_details as srd')
                                ->leftJoin('mbm_store_inventory.st_return as sr','sr.id','srd.issue_id')
                                ->where('srd.created_at', '<', $startDate)
                                ->when($unit, function ($query, $unit) {
                                    return $query->where('sr.unit_id', $unit);
                                })
                                ->when($category, function ($query, $category) {
                                    return $query->where('sr.type', $category);
                                })
                                ->when($items, function ($query, $items) {
                                    return $query->whereIn('srd.item_id', $items);
                                })
                                // ->where('srd.order_id',14883) ->where('srd.clr_id',7429)
                                ->select("srd.id","sr.unit_id","srd.order_id","srd.clr_id",DB::raw("SUM(srd.stock_qty) as stockQty"),
                                DB::raw("SUM(srd.leftover_qty) as leftoverQty"),
                                DB::raw("SUM(srd.inventory_qty) as inventoryQty"),
                                DB::raw("CONCAT_WS('-', srd.order_id, srd.clr_id, sr.unit_id) as ocu_key"),
                                )
                                ->groupBy('ocu_key')
                                ->get();

                $opeinIssue = DB::table('mbm_store_inventory.st_issue_details as stid')
                                ->leftJoin('mbm_store_inventory.st_stocks as sts', 'stid.stock_id', '=', 'sts.id')
                                ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', '=', 'stid.issue_id')

                                ->when($unit, function ($query, $unit) {
                                    return $query->where('sts.unit_id', $unit);
                                })
                                ->select("stid.id","sts.unit_id","sts.art_id","stid.order_id","stid.clr_id",DB::raw("SUM(stid.qty) as issueYds"),
                                    DB::raw("CONCAT_WS('-', stid.order_id, CASE WHEN stid.clr_id > 0 THEN stid.clr_id ELSE 'n/a' END, sts.unit_id) as ocu_key"),
                                )
                                ->leftJoin("mr_order_entry as o", "o.order_id", "stid.order_id")
                                ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                                ->leftJoin("mr_material_color as c", "c.clr_id", "stid.clr_id")
                                ->leftJoin("mr_cat_item as i", "i.id", "stid.item_id")
                                ->where('si.issue_date', '<', $startDate)
                                ->when($category, function ($query, $category) {
                                    return $query->where('i.mcat_id', $category);
                                })
                                ->when($items, function ($query, $items) {
                                    return $query->whereIn('i.id', $items);
                                })
                                //   ->where('stid.order_id', 11834)
                                //     ->where('si.clr_id', 4800)
                                ->groupBy('ocu_key')
                                ->get();
                                //   ->keyBy('ocu_key')->toArray();

                $receivedFCR = [];
                $issue = [];
                $retunData  = [];

                $openingFCRKeyBy =  collect($openingFCR)->keyBy('ocu_key')->toArray();
                $openingFCRs = array_keys($openingFCRKeyBy);
                $orKeys = collect(array_merge($openingFCRs))->unique()->values()->toArray();
                $rollInfos = collect(array_merge($openingFCR))->unique('ocu_key')->values()->toArray();
            }

            // $opeingStIKeyBy =  collect($opeingStI)->keyBy('ocu_key')->toArray();
            // $receivedStIKeyBy =  collect($receivedStI)->keyBy('ocu_key')->toArray();
            // $opeingStIs = array_keys($opeingStIKeyBy);
            // $receivedStIs = array_keys($receivedStIKeyBy);
            // $allOpeningData = array_merge($openingFCR, $opeingStI);
            // $allReceiveddata = array_merge($receivedFCR, $receivedStI);
            // $allOpeningData = array_merge($openingFCR);
            // $allReceiveddata = array_merge($receivedFCR);
            // dd(collect($openingFCR)->where('order_id', '12006')->where('clr_id', '7173')->sum('openingYds'),
            // collect($opeingStI)->where('order_id', '12006')->where('clr_id', '7173')->sum('openingYds'),
            // collect($opeinIssue)->where('order_id', '12006')->where('clr_id', '7173')->sum('issueYds')
            // );
            // dd(collect($receivedFCR)->where('order_id', '12025')->where('clr_id', '4764')->sum('receivedYds'),
            // collect($receivedStI)->where('order_id', '12025')->where('clr_id', '4764')->sum('receivedYds'),
            // collect($issue)->where('order_id', '12025')->where('clr_id', '4764')->sum('issueYds')
            // );
            // dd(collect($opeingStI)->where('order_id', '11834')->where('clr_id', '4800')->sum('issueYds'));
            // dd(collect($allOpeningData)->where('order_id', '11834')->where('clr_id', '4800')->toArray());
            // $orKeys = collect(array_merge($openingFCRs, $opeingStIs,$receivedFCRs, $receivedStIs))->unique()->values()->toArray();

            $orderId = collect($rollInfos)->pluck('order_id')->toArray();
            $RetunOrderId = collect($retunData)->pluck('order_id')->toArray();
            $allOrderNInds = array_unique(array_merge($orderId, $RetunOrderId));

            $orderList = DB::table('mr_order_entry')->wherein('order_id',$allOrderNInds)->get();

            $data = [];
            $i = 0;
            $totalOpeing = 0;
            $totalReceived = 0;
            $totalIssue = 0;
            $totalClosing = 0;
            $totalRetunQty = 0;

            $uoms = uom_by_id();
            $buyer = buyer_by_id();
            $units = unit_by_id();
            $color = material_color_by_id();
            $items = item_by_id();
            $catagory = item_category_by_id();
            $uoms = uom_by_id();
            // dd($orKeys);
            // $getArray = collect($retunData)
            // // ->whereIn('ocu_key', $orKeys)
            // ->pluck('ocu_key')
            // ->toArray();
            // dd(collect($issue)->whereIn('ocu_key', $getArray)->toArray());
                    // dd($getArray);
            //          dd(
            //     collect($retunData)->sum('stockQty') +
            //     collect($retunData)->sum('leftoverQty')+
            //     collect($retunData)->sum('inventoryQty')
            // );
            // dd(collect($rollInfos)->whereIn('ocu_key', ['19739-19154-1', '19742-19156-1'])->toArray());
            // dd(array_diff($getArray, $orKeys ));
            foreach ($orKeys as $oKey) {
                $rollInfo = collect($rollInfos)->where('ocu_key', $oKey)->first();
                $rollInfoIssue = collect($issue)->where('ocu_key', $oKey)->first();
                $rollInfoRetun = collect($retunData)->where('ocu_key', $oKey)->first();
                if($request->report_type == 2){
                    $openingYds = collect($openingFCR)->where('ocu_key', $oKey)->sum('openingYds');
                    $openingIssYds = collect($opeinIssue)->where('ocu_key', $oKey)->sum('issueYds');
                    $opeingRetunQty = collect($opeingRetun)->where('ocu_key', $oKey)->sum('stockQty')
                                    +collect($opeingRetun)->where('ocu_key', $oKey)->sum('leftoverQty')
                                    +collect($opeingRetun)->where('ocu_key', $oKey)->sum('inventoryQty');

                    $receivedYds = collect($receivedFCR)->where('ocu_key', $oKey)->sum('receivedYds');
                    $retunQty = collect($retunData)->where('ocu_key', $oKey)->sum('stockQty')
                                +collect($retunData)->where('ocu_key', $oKey)->sum('leftoverQty')
                                +collect($retunData)->where('ocu_key', $oKey)->sum('inventoryQty');
                    $issueYds = collect($issue)->where('ocu_key', $oKey)->sum('issueYds');
                    
                }else{
                    $receivedYds = collect($openingFCR)->where('ocu_key', $oKey)->sum('openingYds');
                    $retunQty = collect($opeingRetun)->where('ocu_key', $oKey)->sum('stockQty')
                                +collect($opeingRetun)->where('ocu_key', $oKey)->sum('leftoverQty')
                                +collect($opeingRetun)->where('ocu_key', $oKey)->sum('inventoryQty');
                    $issueYds = collect($opeinIssue)->where('ocu_key', $oKey)->sum('issueYds');
                }

                if(!empty($rollInfo)){
                    $orderQtys = collect($orderList)->where('order_id', $rollInfo->order_id)->sum('order_qty');
                    if($request->report_type == 2){
                        $opening = ((($openingYds+$opeingRetunQty)-$openingIssYds));
                        if(((($opening) + $receivedYds + $retunQty) - $issueYds) < 0){
                            $opening +=  abs(((($opening) + $receivedYds + $retunQty) - $issueYds));
                        }
                        if($opening > 0){
                            $opening = $opening;
                        }else{
                            $opening = 0;
                        }
                    }else{
                        // $opening = ((($receivedYds)-$openingIssYds));
                        // if((($receivedYds + $retunQty) - $issueYds) < 0){
                        //     $receivedYds +=  abs((($receivedYds + $retunQty) - $issueYds));
                        // }
                        // if($opening > 0){
                        //     $receivedYds = $receivedYds;
                        // }else{
                        //     $receivedYds = 0;
                            $opening = 0;
                        // }
                    }

                    if($opening > 0 || $receivedYds > 0){
                       $item_name = $rollInfo->item_name ?? 'Fabric';
                        $itemNames = ['Shell', 'Shell Fabric', 'Fabric'];

                        if (in_array($item_name, $itemNames)) {
                            $item_name = 'Fabric';
                        }


                        $data [] = [
                            'serial' => ++$i,
                            'keys' => $oKey,
                            'unit_id' => $rollInfo->unit_id,
                            'unit' => $rollInfo->unit ?? 'NA',
                            'category' => $rollInfo->category ?? 'NA',
                            'buyer' => $rollInfo->buyer ?? 'NA',
                            'order_id' => $rollInfo->order_id ?? 'NA',
                            'order_code' => $rollInfo->order_code ?? 'NA',
                            'style_no' => $rollInfo->style_no ?? 'NA',
                            'clr_id' => $rollInfo->clr_id ?? 'NA',
                            'color' => $rollInfo->clr_name ?? 'NA',
                            'item_name' =>  $item_name,
                            // 'item_code' => $rollInfo->item_code ?? '011',
                            'subcat' => $rollInfo->subcat ?? "NA",
                            'roll_no' => $rollInfo->roll_no ?? 'NA',
                            'git_in' => $rollInfo->gi_id ?? ' NA',
                            'uom' => isset($uoms[$rollInfo->uom_id]) ? $uoms[$rollInfo->uom_id]->measurement_name : 'Yard',
                            'opening1' => $openingYds  ?? 0,
                            'retun_qty' => number_format($retunQty,2),
                            // 'opening' => number_format(($openingYds-$openingIssYds),2),
                            'opening' => number_format(($opening),2),
                            'openingIs' =>  $openingIssYds ?? 0,
                            'rcv_qty' => number_format($receivedYds,2),
                            'order_qty' => number_format($orderQtys,2),
                            'iss_qty' => number_format($issueYds,2),

                            'closing' => number_format(((($opening) + $receivedYds + $retunQty) - $issueYds),2),
                            // 'closing' => number_format(((($openingYds- $openingIssYds) + $receivedYds) - $issueYds),2),
                        ];
                    }

                        $totalRetunQty += $retunQty;
                        $totalOpeing += ($opening);
                        // ((($openingYds+$opeingRetunQty)-$openingIssYds));
                        // $opening;
                        // ($openingYds-$openingIssYds);
                        $totalReceived += $receivedYds;
                        $totalIssue += $issueYds;
                        $totalClosing +=  ((($opening) + $receivedYds + $retunQty) - $issueYds);
                        //  ((((($openingYds+$opeingRetunQty)-$openingIssYds)) + $receivedYds + $retunQty) - $issueYds);
                        //
                        // ((($openingYds- $openingIssYds) + $receivedYds + $retunQty) - $issueYds);
                    // }
                }else if(!empty($rollInfoIssue)){
                        $rollInfo = $rollInfoIssue;
                        $orderQtys = collect($orderList)->where('order_id', $rollInfo->order_id)->sum('order_qty');
                        $openingYds = collect($openingFCR)->where('ocu_key', $oKey)->sum('openingYds');
                        $openingIssYds = collect($opeinIssue)->where('ocu_key', $oKey)->sum('issueYds');
                        $opeingRetunQty = collect($opeingRetun)->where('ocu_key', $oKey)->sum('stockQty')
                                        +collect($opeingRetun)->where('ocu_key', $oKey)->sum('leftoverQty')
                                        +collect($opeingRetun)->where('ocu_key', $oKey)->sum('inventoryQty');

                        $receivedYds = collect($receivedFCR)->where('ocu_key', $oKey)->sum('receivedYds');
                        $retunQty = collect($retunData)->where('ocu_key', $oKey)->sum('stockQty')
                                    +collect($retunData)->where('ocu_key', $oKey)->sum('leftoverQty')
                                    +collect($retunData)->where('ocu_key', $oKey)->sum('inventoryQty');
                        $issueYds = collect($issue)->where('ocu_key', $oKey)->sum('issueYds');

                        if($request->report_type == 2){
                            $opening = ((($openingYds+$opeingRetunQty)-$openingIssYds));
                            if(((($opening) + $receivedYds + $retunQty) - $issueYds) < 0){
                                $opening +=  abs(((($opening) + $receivedYds + $retunQty) - $issueYds));
                            }
                            if($opening > 0){
                                $opening = $opening;
                            }else{
                                $opening = 0;
                            }
                        }

                        $item_name = isset($items[$rollInfo->item_name]) ? $items[$rollInfo->item_name]->item_name :'Fabric';
                        $itemNames = ['Shell', 'Shell Fabric', 'Fabric'];
                        if (in_array($item_name, $itemNames)) {
                            $item_name = 'Fabric';
                        }

                       

                       $data [] = [
                            'serial' => ++$i,
                            'keys' => $oKey,
                            'unit_id' => $rollInfo->unit_id,
                            'unit' => isset($units[$rollInfo->unit_id]) ? $units[$rollInfo->unit_id]['hr_unit_short_name'] : 'NA',
                            'category' => isset($catagory[$rollInfo->category ?? 1]) ? $catagory[$rollInfo->category ?? 1]->mcat_name :'NA',
                            'buyer' => isset($buyer[$rollInfo->buyer]) ? $buyer[$rollInfo->buyer]->b_shortname : 'NA',
                            'order_id' => $rollInfo->order_id ?? 'NA',
                            'order_code' => collect($orderList)->where('order_id', $rollInfo->order_id)->first()->order_code ?? 'NA',
                            'style_no' => $rollInfo->style_no ?? 'NA',
                            'clr_id' => $rollInfo->clr_id ?? 'NA',
                            'color' => isset($color[$rollInfo->clr_id]) ? $color[$rollInfo->clr_id]->clr_name : 'NA',
                            'item_name' =>  $item_name,
                            'subcat' => $rollInfo->subcat ?? "NA",
                            'roll_no' => $rollInfo->roll_no ?? 'NA',
                            'git_in' => $rollInfo->gi_id ?? 'NA',
                            'uom' => isset($uoms[$rollInfo->uom_id]) ? $uoms[$rollInfo->uom_id]->measurement_name : 'Yard',
                            'opening1' => $openingYds  ?? 0,
                            'retun_qty' => number_format($retunQty,2),
                            'opening' => number_format(($opening),2),
                            'openingIs' =>  $openingIssYds ?? 0,
                            'rcv_qty' => number_format($receivedYds,2),
                            'order_qty' => number_format($orderQtys,2),
                            'iss_qty' => number_format($issueYds,2),
                            'closing' => number_format(((($opening) + $receivedYds + $retunQty) - $issueYds),2),
                        ];

                        $totalRetunQty += $retunQty;
                        $totalOpeing += ($opening);
                        $totalReceived += $receivedYds;
                        $totalIssue += $issueYds;
                        $totalClosing +=  ((($opening) + $receivedYds + $retunQty) - $issueYds);

                        // $totalRetunQty += $retunQty;
                        // $totalOpeing += 0;
                        // $totalReceived += 0;
                        // $totalIssue += $rollInfo->issueYds;
                        // $totalClosing += 0;
                }else if($rollInfoRetun){
                     $rollInfo = $rollInfoRetun;
                        $orderQtys = collect($orderList)->where('order_id', $rollInfo->order_id)->sum('order_qty');
                        $openingYds = collect($openingFCR)->where('ocu_key', $oKey)->sum('openingYds');
                        $openingIssYds = collect($opeinIssue)->where('ocu_key', $oKey)->sum('issueYds');
                        $opeingRetunQty = collect($opeingRetun)->where('ocu_key', $oKey)->sum('stockQty')
                                        +collect($opeingRetun)->where('ocu_key', $oKey)->sum('leftoverQty')
                                        +collect($opeingRetun)->where('ocu_key', $oKey)->sum('inventoryQty');

                        $receivedYds = collect($receivedFCR)->where('ocu_key', $oKey)->sum('receivedYds');
                        $retunQty = collect($retunData)->where('ocu_key', $oKey)->sum('stockQty')
                                    +collect($retunData)->where('ocu_key', $oKey)->sum('leftoverQty')
                                    +collect($retunData)->where('ocu_key', $oKey)->sum('inventoryQty');
                        $issueYds = collect($issue)->where('ocu_key', $oKey)->sum('issueYds');

                        if($request->report_type == 2){
                            $opening = ((($openingYds+$opeingRetunQty)-$openingIssYds));
                            if(((($opening) + $receivedYds + $retunQty) - $issueYds) < 0){
                                $opening +=  abs(((($opening) + $receivedYds + $retunQty) - $issueYds));
                            }
                            if($opening > 0){
                                $opening = $opening;
                            }else{
                                $opening = 0;
                            }
                        }
                        $item_name = isset($items[$rollInfo->item_name]) ? $items[$rollInfo->item_name]->item_name :'Fabric';
                        $itemNames = ['Shell', 'Shell Fabric', 'Fabric'];
                        if (in_array($item_name, $itemNames)) {
                            $item_name = 'Fabric';
                        }
                       

                       $data [] = [
                            'serial' => ++$i,
                            'keys' => $oKey,
                            'unit_id' => $rollInfo->unit_id,
                            'unit' => isset($units[$rollInfo->unit_id]) ? $units[$rollInfo->unit_id]['hr_unit_short_name'] : 'NA',
                            'category' => isset($catagory[$rollInfo->category ?? 1]) ? $catagory[$rollInfo->category ?? 1]->mcat_name :'NA',
                            'buyer' => isset($buyer[$rollInfo->buyer]) ? $buyer[$rollInfo->buyer]->b_shortname : 'NA',
                            'order_id' => $rollInfo->order_id ?? 'NA',
                            'order_code' => collect($orderList)->where('order_id', $rollInfo->order_id)->first()->order_code ?? 'NA',
                            'style_no' => $rollInfo->style_no ?? 'NA',
                            'clr_id' => $rollInfo->clr_id ?? 'NA',
                            'color' => isset($color[$rollInfo->clr_id]) ? $color[$rollInfo->clr_id]->clr_name : 'NA',
                            'item_name' => $item_name,
                            'subcat' => $rollInfo->subcat ?? "NA",
                            'roll_no' => $rollInfo->roll_no ?? 'NA',
                            'git_in' => $rollInfo->gi_id ?? 'Na',
                            'uom' => isset($uoms[$rollInfo->uom_id]) ? $uoms[$rollInfo->uom_id]->measurement_name : 'Yard',
                            'opening1' => $openingYds  ?? 0,
                            'retun_qty' => number_format($retunQty,2),
                            'opening' => number_format(($opening),2),
                            'openingIs' =>  $openingIssYds ?? 0,
                            'rcv_qty' => number_format($receivedYds,2),
                            'order_qty' => number_format($orderQtys,2),
                            'iss_qty' => number_format($issueYds,2),
                            'closing' => number_format(((($opening) + $receivedYds + $retunQty) - $issueYds),2),
                        ];

                        $totalRetunQty += $retunQty;
                        $totalOpeing += ($opening);
                        $totalReceived += $receivedYds;
                        $totalIssue += $issueYds;
                        $totalClosing +=  ((($opening) + $receivedYds + $retunQty) - $issueYds);
                    
                }
                   
            }
            // dd(collect($data)->sum('iss_qty'));
            // $data = collect($data1)->filter(function ($item) {
            //     return !($item['retun_qty'] == 0 && $item['opening'] == 0 && $item['rcv_qty'] == 0 && $item['closing'] == 0 && $item['iss_qty'] == 0);
            // });
            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Unit', 'key' => 'unit', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Buyer', 'key' => 'buyer', ],
                ['name' => 'Order', 'key' => 'order_code', ],
                ['name' => 'Order Qty', 'key' => 'order_qty', ],
                ['name' => 'Style', 'key' => 'style_no', ],
                ['name' => 'Color', 'key' => 'color', ],
                ['name' => 'Sub Category', 'key' => 'subcat'],
                ['name' => 'Item Name', 'key' => 'item_name', ],
                // ['name' => 'Item Code', 'key' => 'item_code', ],
                ['name' => 'UOM', 'key' => 'uom', ],
            ];

            if (in_array($request->report_type, [1,2])) {
                // $columns[] = ['name' => 'Opening', 'key' => 'opening', 'style' => ['align' => 'right'] ];
            }
            if ($request->report_type == 2) {
                $columns[] = ['name' => 'Opening', 'key' => 'opening', 'style' => ['align' => 'right'] ];
            }
            $columns[] = ['name' => 'Receive Qty.', 'key' => 'rcv_qty', 'style' => ['align' => 'right'] ];
            $columns[] = ['name' => 'Issue Qty.', 'key' => 'iss_qty', 'style' => ['align' => 'right'] ];
            $columns[] = ['name' => 'Retun Qty.', 'key' => 'retun_qty', 'style' => ['align' => 'right'] ];
            $columns[] = ['name' => 'Closing Balance', 'key' => 'closing', 'style' => ['align' => 'right'] ];

            if ($request->has('action')) {
                $heading = [];
                return Excel::download(new InventoryTransaction(
                    $data,
                    [
                        'title' => $title,
                        'report_type' => $request->report_type,
                        'type' => $type,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'category' => $category,
                        'item' => $item
                    ]
                ), "erp-$type-report-of-$unit_name-receive-issue-transaction.xlsx");
            }

            $page = $request->has('page') ? $request->page : 1;
            $perPage = 10000000000;
            if ($request->has('per_page')) $perPage = $request->per_page;

            $offset = max(0, ($page - 1) * $perPage);
            $resultArray = array_slice($data, $offset, $perPage);
            $paginator = new LengthAwarePaginator($resultArray, count($data), $perPage, $page);
            $paginator->setPath(url()->current());
            $paginator->appends(['per_page' => $perPage]);

            $data = [
                'data' => extract_paginated_response($paginator->toArray()),
                'columns' => $columns,
                'summery' => [
                    'title' => $title,
                    'totalOpeing' => number_format($totalOpeing,2),
                    'totalReceived' => number_format($totalReceived,2),
                    'totalIssue' => number_format($totalIssue,2),
                    'totalRetunQty' => number_format($totalRetunQty,2),
                    'totalClosing' => number_format($totalClosing,2)
                ],

            ];

            return response()->json($data);
        // }

        } catch (Exception $exception) {
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }

    public function inventoryTransactionData($data){


        $startDate1 = '2024-07-01'. ' 00:00:00';
        $startDate = date('Y-m-d', strtotime($data['startDate'])); 
        $endDate = date('Y-m-d', strtotime($data['endDate'])); 
        $dataGet['openingFCR'] = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                    ->leftJoin('mbm_store_inventory.gate_in as gi','f.gi_id','gi.id')
                    // ->whereNull('si.roll')
                    // ->whereBetween('gi.receive_date', [$startDate1, $startDate])
                    ->where('gi.receive_date', '<', $startDate)
                    ->when($data['unit'], function ($query, $unit) {
                        return $query->where('f.unit_id', $unit);
                    })
                    ->select(
                        "f.id","f.unit_id","f.art_id","f.roll_type", "o.order_code","c.clr_name","f.roll_no","f.gi_id",
                        "s.stl_no as style_no","f.item_id", "i.item_name", "i.item_code","i.mcat_id as category_id",
                        "u.hr_unit_short_name as unit","b.b_id as buyer_id","s.stl_id as style_id",
                        "si.uom_id", "um.measurement_short_name as uom",
                        "b.b_shortname as buyer","subc.msubcat_name as subcat","subc.msubcat_id as sub_category_id",
                        DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Fabrics' END as category"),
                        DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, f.unit_id) as ocu_key"),
                        DB::raw("
                                CASE
                                    WHEN f.order_id IS NOT NULL THEN f.order_id
                                    ELSE gi_order_id
                                END
                                as order_id
                        "),
                        DB::raw("sum(o.order_qty) as order_qty"),
                        DB::raw("
                            SUM(
                                CASE
                                    WHEN ref_act_yds IS NOT NULL THEN ref_act_yds
                                    ELSE inv_yds
                                END
                            ) as openingYds
                        "),
                        DB::raw("
                                CASE
                                    WHEN f.fc_id IS NOT NULL THEN f.fc_id
                                    ELSE gi_clr_id
                                END
                            as fc_id
                        "),
                        DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"),
                        DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                        )
                ->leftJoin("mr_order_entry as o", function ($join){
                    $join->on('o.order_id', '=', DB::raw('CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END'));
                })
                ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
                ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                ->leftJoin('mbm_store_inventory.st_inventory as si', 'f.roll_no', '=', 'si.roll')
                ->leftJoin("mr_cat_item as i", "i.id", "f.item_id")
                ->leftJoin("mr_material_sub_cat as subc","subc.msubcat_id","i.mr_material_sub_cat_id")
                ->leftJoin("uom as um", "um.id", "si.uom_id")
                ->leftJoin("hr_unit as u", "u.hr_unit_id", "f.unit_id")
                ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                ->whereNotNull('f.created_at')
                ->where('f.created_at', '>', $startDate1)
                ->whereIn('f.roll_type', [1, 3])
                // ->whereIn('f.order_id',['19004','19042'])
                ->groupBy('ocu_key')
                ->get()->toArray();

        $dataGet['opeingRetun']  = DB::table('mbm_store_inventory.st_return_details as srd')
                        ->leftJoin('mbm_store_inventory.st_return as sr','sr.id','srd.issue_id')
                        ->whereBetween('sr.issue_date', [$startDate, $endDate])
                        ->when($data['unit'], function ($query, $unit) {
                            return $query->where('sr.unit_id', $unit);
                        })
                        ->when($data['category'], function ($query, $category) {
                            return $query->where('sr.type', 1);
                            // return $query->where('sr.type', $category);
                        })
                        ->when($data['items'], function ($query, $items) {
                            return $query->whereIn('srd.item_id', $items);
                        })
                        // ->where('srd.order_id',14883) ->where('srd.clr_id',7429)
                        ->select("srd.id","sr.unit_id","srd.order_id","srd.clr_id",
                        DB::raw("SUM(srd.stock_qty) as stockQty"),
                        DB::raw("SUM(srd.leftover_qty) as leftoverQty"),
                        DB::raw("SUM(srd.inventory_qty) as inventoryQty"),
                        DB::raw("CONCAT_WS('-', srd.order_id, srd.clr_id, sr.unit_id) as ocu_key"),
                        )
                        ->groupBy('ocu_key')
                        ->get();

        $dataGet['opeinIssue'] = DB::table('mbm_store_inventory.st_issue_details as stid')
                    ->leftJoin('mbm_store_inventory.st_stocks as sts', 'stid.stock_id', '=', 'sts.id')
                    ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', '=', 'stid.issue_id')

                    ->when($data['unit'], function ($query, $unit) {
                        return $query->where('sts.unit_id', $unit);
                    })
                    ->select("stid.id","sts.unit_id","sts.art_id","stid.order_id","stid.clr_id",DB::raw("SUM(stid.qty) as issueYds"),
                        DB::raw("CONCAT_WS('-', stid.order_id, CASE WHEN stid.clr_id > 0 THEN stid.clr_id ELSE 'n/a' END, sts.unit_id) as ocu_key"),
                    )
                    ->leftJoin("mr_order_entry as o", "o.order_id", "stid.order_id")
                    ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                    ->leftJoin("mr_material_color as c", "c.clr_id", "stid.clr_id")
                    ->leftJoin("mr_cat_item as i", "i.id", "stid.item_id")
                    ->where('si.issue_date', '<', $startDate)
                    ->when($data['category'], function ($query, $category) {
                        return $query->where('i.mcat_id', $category);
                    })
                    ->when($data['items'], function ($query, $items) {
                        return $query->whereIn('i.id', $items);
                    })
                    //   ->where('stid.order_id', 11834)
                    //     ->where('si.clr_id', 4800)
                    ->groupBy('ocu_key')
                    ->get();
                    //   ->keyBy('ocu_key')->toArray();

        $dataGet['receivedFCR'] = DB::table('mbm_store_inventory.fabric_color_rolls as f')
                    ->leftJoin('mbm_store_inventory.gate_in as gi','f.gi_id','gi.id')
                    // ->whereNull('si.roll')
                    ->whereBetween('gi.receive_date', [$startDate, $endDate])
                    ->when($data['unit'], function ($query, $unit) {
                        return $query->where('f.unit_id', $unit);
                    })
                    ->select(
                        "f.id","f.unit_id","f.art_id","f.roll_type", "o.order_code","c.clr_name","f.roll_no","f.gi_id",
                        "s.stl_no as style_no","f.item_id", "i.item_name", "i.item_code","i.mcat_id as category_id",
                        "u.hr_unit_short_name as unit","b.b_id as buyer_id","s.stl_id as style_id",
                        "si.uom_id", "um.measurement_short_name as uom",
                        "b.b_shortname as buyer","subc.msubcat_name as subcat","subc.msubcat_id as sub_category_id",
                        DB::raw("sum(inv_yds) as inv_yds"),
                        DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Fabrics' END as category"),
                        DB::raw("CONCAT_WS('-', CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END, CASE WHEN f.aw_clr_id > 0 THEN f.aw_clr_id ELSE 'n/a' END, f.unit_id) as ocu_key"),
                        DB::raw("
                                CASE
                                    WHEN f.order_id IS NOT NULL THEN f.order_id
                                    ELSE gi_order_id
                                END
                                as order_id
                        "),
                        DB::raw("sum(o.order_qty) as order_qty"),
                        DB::raw("
                            SUM(
                                CASE
                                    WHEN ref_act_yds IS NOT NULL THEN ref_act_yds
                                    ELSE inv_yds
                                END
                            ) as receivedYds
                        "),
                        DB::raw("
                                CASE
                                    WHEN f.fc_id IS NOT NULL THEN f.fc_id
                                    ELSE gi_clr_id
                                END
                            as fc_id
                        "),
                        DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"),
                        DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                        )
                ->leftJoin("mr_order_entry as o", function ($join)  {
                    $join->on('o.order_id', '=', DB::raw('CASE WHEN f.order_id IS NOT NULL THEN f.order_id ELSE f.gi_order_id END'));
                })
                ->leftJoin("mr_material_color as c", "c.clr_id", "f.aw_clr_id")
                ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                ->leftJoin('mbm_store_inventory.st_inventory as si', 'f.roll_no', '=', 'si.roll')
                ->leftJoin("mr_cat_item as i", "i.id", "f.item_id")
                ->leftJoin("mr_material_sub_cat as subc","subc.msubcat_id","i.mr_material_sub_cat_id")
                ->leftJoin("uom as um", "um.id", "si.uom_id")
                ->leftJoin("hr_unit as u", "u.hr_unit_id", "f.unit_id")
                ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                ->whereNotNull('f.created_at')
                ->whereIn('f.roll_type', [1, 3])
                // ->whereIn('f.gi_order_id',['19004','19042'])
                ->groupBy('ocu_key')
                ->get()->toArray();
                // dd(collect($receivedFCR)->sum('inv_yds'));
                // dd($dataGet['receivedFCR']);
        $dataGet['issue'] = DB::table('mbm_store_inventory.st_issue_details as stid')
                ->leftJoin('mbm_store_inventory.st_stocks as sts', 'stid.stock_id', '=', 'sts.id')
                ->leftJoin('mbm_store_inventory.st_issue as si', 'si.id', '=', 'stid.issue_id')
                ->when($data['unit'], function ($query, $unit) {
                    return $query->where('si.unit_id', $unit);
                })
                // "sts.art_id",
                ->select("stid.id","si.unit_id","stid.order_id","stid.clr_id",'si.style_no','si.type as category','si.buyer_id as buyer','stid.item_id as item_name','stid.clr_id','stid.uom_id',
                DB::raw("SUM(stid.qty) as issueYds"),
                DB::raw("CONCAT_WS('-', stid.order_id, CASE WHEN stid.clr_id > 0 THEN stid.clr_id ELSE 'n/a' END, si.unit_id) as ocu_key"),
                DB::raw("sum(o.order_qty) as order_qty")
                )
                ->leftJoin("mr_order_entry as o", "o.order_id", "stid.order_id")
                ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                ->leftJoin("mr_material_color as c", "c.clr_id", "stid.clr_id")
                ->leftJoin("mr_cat_item as i", "i.id", "stid.item_id")
                // ->where('si.order_no','25H2LEV1074')
                ->whereBetween('si.issue_date', [$startDate, $endDate])
                ->when($data['category'], function ($query, $category) {
                    return $query->where('i.mcat_id', $category);
                })
                ->when($data['items'], function ($query, $items) {
                    return $query->whereIn('i.id', $items);
                })
                ->groupBy('ocu_key')
                ->get();
        // dd(collect($dataGet['issue']));  
        $dataGet['retunData']  = DB::table('mbm_store_inventory.st_return_details as srd')
                ->leftJoin('mbm_store_inventory.st_return as sr','sr.id','srd.issue_id')
                ->whereBetween('sr.issue_date', [$startDate, $endDate])
                // ->whereBetween('srd.created_at', ['2025-05-01 00:00:00.000000','2025-05-28 09:52:31.000000'])
                // ->where('sr.unit_id', 1)
                ->when($data['unit'], function ($query, $unit) {
                    return $query->where('sr.unit_id', $unit);
                })
                ->when($data['category'], function ($query, $category) {
                    // return $query->where('sr.type', 1);
                     return $query->where('sr.type', $category);
                })
                ->when($data['items'], function ($query, $items) {
                    return $query->whereIn('srd.item_id', $items);
                })
                ->select("srd.id","sr.unit_id","srd.order_id","srd.clr_id","sr.type as category","sr.buyer_id as buyer","srd.item_id as item_name","srd.clr_id","srd.uom_id",
                DB::raw("SUM(srd.stock_qty) as stockQty"),
                DB::raw("SUM(srd.leftover_qty) as leftoverQty"),
                DB::raw("SUM(srd.inventory_qty) as inventoryQty"),
                DB::raw("CONCAT_WS('-', srd.order_id, srd.clr_id, sr.unit_id) as ocu_key"),
                )
                ->groupBy('ocu_key')
                ->get();

    //     dd(
    //     collect($dataGet['retunData'])->sum('stockQty') +
    //     collect($dataGet['retunData'])->sum('leftoverQty')+
    //     collect($dataGet['retunData'])->sum('inventoryQty')
    // );
        $dataGet['openingFCRKeyBy'] =  collect($dataGet['openingFCR'])->keyBy('ocu_key')->toArray();
        $dataGet['receivedFCRKeyBy'] =  collect($dataGet['receivedFCR'])->keyBy('ocu_key')->toArray();
        $dataGet['issueFCRKeyBy'] =  collect($dataGet['issue'])->keyBy('ocu_key')->toArray();
        $dataGet['retunDataKeyBy'] =  collect($dataGet['retunData'])->keyBy('ocu_key')->toArray();
        $dataGet['openingFCRs'] = array_keys($dataGet['openingFCRKeyBy']);
        $dataGet['receivedFCRs'] = array_keys($dataGet['receivedFCRKeyBy']);
        $dataGet['issueFCRs'] = array_keys($dataGet['issueFCRKeyBy']);
        $dataGet['retunDataFCRs'] = array_keys( $dataGet['retunDataKeyBy']);
        $dataGet['orKeys'] = collect(array_merge(
                                    $dataGet['openingFCRs'],
                                    $dataGet['receivedFCRs'],
                                    $dataGet['issueFCRs'],
                                    $dataGet['retunDataFCRs']
                                ))->unique()->values()->toArray();
                                
        // $dataGet['rollInfos'] = collect(array_merge(
        //                         $dataGet['openingFCR'],
        //                         $dataGet['receivedFCR'],
        //                         $dataGet['issueFCRs'],
        //                         $dataGet['retunDataFCRs']
        //                     ))->unique('ocu_key')->values()->toArray();

        // $dataGet['orKeys'] = collect(array_merge($dataGet['openingFCRs'], $dataGet['receivedFCRs'], $dataGet['issue'], $dataGet['retunData']))->unique()->values()->toArray();
        $dataGet['rollInfos'] = collect(array_merge($dataGet['openingFCR'], $dataGet['receivedFCR']))->unique('ocu_key')->values()->toArray();

        return $dataGet;
        // dd($dataGet);
    }

    public function postInventoryTransaction_old(Request $request)  /// get Inventory Transaction report data
    {

        try {
            if (!$request->has('unit') || is_null($request->unit)) {
                throw new UserDisplayableException("Please provide a Unit.");
            }

            if (!$request->has('type') || $request->type != 'material') {
                throw new UserDisplayableException("Please provide a type and it must be Raw Material ");
            }

            if (!$request->has('start_date') || strlen($request->start_date) == 0) {
                throw new UserDisplayableException("Please provide a Date.");
            }



            $unit = $request->unit;
            $type = $request->type;
            $category = $request->category;
            $item = $request->item;
            $search = $request->has('search') ? $request->search : '';
            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $unit_name = unit_by_id()->toArray()[$unit]['hr_unit_short_name'];

            if ($request->report_type == 1) {
                $startDate = $request->start_date;
                $endDate = $request->start_date;
            }

            if ($request->report_type == 3) {
                $dateString = '01-06-2023';
                $dateTime = date_create($dateString);
                $startDate = $dateTime->format('Y-m-d');
                $endDate = $request->start_date;
            }

            $startDate = $startDate . ' 00:00:00';
            $endDate = $endDate . ' 23:59:59';

            $title = (!is_null($category) ? $this->_categoryParser($category) : 'Material') . " ERP Report of " . $unit_name;
            // dd($title);
            // DB::enableQueryLog();
            $category = [1, 2, 3];
            if ($request->has('category') && in_array($request->category, [1, 2])) {

                if ($request->category == 2) {
                    $category = MrCatItem::CAT_ACCESSORIES;
                }
                if ($request->category == 1) {
                    $category = MrCatItem::CAT_FABRIC;
                }
            }
            if ($request->has('item')) {
                $items = [$request->item];
            }

            if (!$request->has('item') || is_null($request->item) || $request->item == '') {
                $items = DB::table("mbm_store_inventory.st_stocks as s")->select("s.item_id as id")
                            ->join("mr_cat_item as i", "i.id", "s.item_id")
                            ->distinct()
                            ->whereIn("i.mcat_id", $category)
                            ->orderBy('i.item_name', 'ASC')
                            ->get()->pluck('id')->toArray();
            }

            $this->_initStockExists($request);


            // dump($this->_existingStocks);


            // Query for opening balance (total received before start date)
            $startDateFormatted = Carbon::parse($startDate)->format('Y-m-d H:i:s');

            // dd($startDateFormatted);
            $openingsQuery = DB::table("mbm_store_inventory.st_inventory as si")
                                ->select("u.hr_unit_short_name as unit", "b.b_shortname as buyer", "si.order_id", "o.order_code", "s.stl_no as style_no", "si.item_id", "i.item_name", "i.item_code",
                                DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                                DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Accessories' END as category"),
                                DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"), "c.clr_name", "si.uom_id", "um.measurement_short_name as uom",
                                DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, si.uom_id, si.item_id) as grp_key"),
                                DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, si.uom_id, si.item_id) as grp_key_p"),
                                DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, si.item_id) as oci_key"),
                                // DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, CASE WHEN si.art_id > 0 THEN si.art_id ELSE 'n/a' END, si.uom_id, si.item_id) as ocaui"),
                                DB::raw("SUM(si.qty) as total_rcv"))
                                ->leftJoin("mr_order_entry as o", "o.order_id", "si.order_id")
                                ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                                ->leftJoin("mr_material_color as c", "c.clr_id", "si.clr_id")
                                ->leftJoin("mr_cat_item as i", "i.id", "si.item_id")
                                ->leftJoin("mbm_store_inventory.st_warehouse as stw", "stw.id", 'si.ware_house_id')
                                ->leftJoin("hr_location as l", "l.hr_location_id", "stw.location_id")
                                ->leftJoin("hr_unit as u", "u.hr_unit_id", "l.hr_location_unit_id")
                                ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                                ->leftJoin("uom as um", "um.id", "si.uom_id")
                                ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "si.gate_in_id")
                                ->where('g.receive_date', '<', $startDateFormatted);
                                // ->get();
                                // dd($openingsQuery);
                                // ->where('si.created_at', '<', $startDateFormatted);
                                // ->whereIn('si.order_id', ['15486', '12639']);
                                // ->whereIn('si.order_id', ['15486', '12639']);
            // dd($openingsQuery->get());
            $receivesQuery = DB::table("mbm_store_inventory.st_inventory as si")
                                ->select("u.hr_unit_short_name as unit", "b.b_shortname as buyer", "si.order_id", "o.order_code", "s.stl_no as style_no", "si.item_id", "i.item_name", "i.item_code",
                                DB::raw("CASE WHEN si.roll_stage = 1 THEN 'Inventory' WHEN si.roll_stage = 2 THEN 'Stock' WHEN si.roll_stage = 3 THEN 'Leftover' END as stage"),
                                DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Accessories' END as category"),
                                DB::raw("CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END as clr_id"), "c.clr_name", "si.uom_id", "um.measurement_short_name as uom", DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, si.uom_id, si.item_id) as grp_key"),
                                DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, si.uom_id, si.item_id) as grp_key_p"),
                                DB::raw("CONCAT_WS('-', si.order_id, CASE WHEN si.clr_id > 0 THEN si.clr_id ELSE 'n/a' END, si.item_id) as oci_key"),
                                DB::raw("SUM(si.qty) as total_rcv"))
                                ->leftJoin("mr_order_entry as o", "o.order_id", "si.order_id")
                                ->leftJoin("mr_style AS s", 's.stl_id', 'o.mr_style_stl_id')
                                ->leftJoin("mr_material_color as c", "c.clr_id", "si.clr_id")
                                ->leftJoin("mr_cat_item as i", "i.id", "si.item_id")
                                ->leftJoin("mbm_store_inventory.st_warehouse as stw", "stw.id", 'si.ware_house_id')
                                ->leftJoin("hr_location as l", "l.hr_location_id", "stw.location_id")
                                ->leftJoin("hr_unit as u", "u.hr_unit_id", "l.hr_location_unit_id")
                                ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                                ->leftJoin("uom as um", "um.id", "si.uom_id")
                                ->leftJoin("mbm_store_inventory.gate_in as g", "g.id", "si.gate_in_id")
                                ->whereBetween('g.receive_date', [$startDate, $endDate]);
                                // ->whereBetween('si.created_at', [$startDate, $endDate]);
                                // ->whereIn('si.order_id', ['15486', '12639']);
                                // ->whereIn('si.order_id', ['15486', '12639']);

            $receivesQuery = $receivesQuery->whereIn('i.mcat_id', $category);
            $openingsQuery = $openingsQuery->whereIn('i.mcat_id', $category);

            $receivesQuery = $receivesQuery->whereIn('i.id', $items);
            $openingsQuery = $openingsQuery->whereIn('i.id', $items);

            $receivesQuery = $receivesQuery->where('u.hr_unit_id', $unit);
            $openingsQuery = $openingsQuery->where('u.hr_unit_id', $unit);


            $receives = $receivesQuery->groupBy('oci_key')->get()->keyBy('oci_key')->toArray();
            $openings = $openingsQuery->groupBy('oci_key')->get()->keyBy('oci_key')->toArray();
            // return $receives;
            $rcvKeys = array_keys($receives);
            $openingKeys = array_keys($openings);

            $issuesQuery = DB::table("mbm_store_inventory.st_issue as si")
                                ->select("u.hr_unit_short_name as unit", "b.b_shortname as buyer", "sid.order_id", "o.order_code", "si.style_no", "sid.item_id", "i.item_name", "i.item_code",
                                DB::raw("CASE WHEN i.mcat_id = 1 THEN 'Fabrics' ELSE 'Accessories' END as category"),
                                DB::raw("CASE WHEN sid.clr_id > 0 THEN sid.clr_id ELSE 'n/a' END as clr_id"), "c.clr_name",
                                "sid.uom_id", "um.measurement_short_name as uom",
                                DB::raw("CONCAT_WS('-', sid.order_id, CASE WHEN sid.clr_id > 0 THEN sid.clr_id ELSE 'n/a' END, sid.uom_id, sid.item_id) as grp_key"),
                                DB::raw("CONCAT_WS('-', sid.order_id, CASE WHEN sid.clr_id > 0 THEN sid.clr_id ELSE 'n/a' END, sid.item_id) as oci_key"),
                                DB::raw("SUM(sid.qty) as total_iss"))
                                ->leftJoin("mbm_store_inventory.st_issue_details as sid", "sid.issue_id", "si.id")
                                ->leftJoin("mr_order_entry as o", "o.order_id", "sid.order_id")
                                ->leftJoin("hr_unit as u", "u.hr_unit_id", "si.unit_id")
                                ->leftJoin("mr_buyer as b", "b.b_id", "o.mr_buyer_b_id")
                                ->leftJoin("mr_material_color as c", "c.clr_id", "sid.clr_id")
                                ->leftJoin("mr_cat_item as i", "i.id", "sid.item_id")
                                ->leftJoin("uom as um", "um.id", "sid.uom_id")
                                ->whereBetween('si.issue_date', [$startDate, $endDate]);
                                // ->whereIn('sid.order_id', ['15486', '12639']);
                                // ->whereIn('sid.order_id', ['10495']);

            $issuesQuery = $issuesQuery->whereIn('i.mcat_id', $category);

            $issuesQuery->whereIn('i.id', $items);

            $issuesQuery = $issuesQuery->where('u.hr_unit_id', $unit);

            $issues = $issuesQuery->groupBy('oci_key')->get()->keyBy('oci_key')->toArray();

            $issueKeys = array_keys($issues);

            $orKeys = array_merge($rcvKeys, $openingKeys);

            $oData = [];
            foreach ($orKeys as $oKey) {
                // $oData[$oKey] = [];
                if (isset($openings[$oKey])) {
                    $oData[$openings[$oKey]->oci_key] = collect($openings[$oKey])->toArray();
                    $oData[$openings[$oKey]->oci_key]['openings_'.$openings[$oKey]->stage] = $openings[$oKey]->total_rcv;
                    // dd($openings[$oKey]);
                }
                if (isset($receives[$oKey])) {
                    $oData[$receives[$oKey]->oci_key] = collect($receives[$oKey])->toArray();
                    $oData[$receives[$oKey]->oci_key]['receives_'.$receives[$oKey]->stage] = $receives[$oKey]->total_rcv;
                    // dd($receives[$oKey]);
                }
                // $data[$oKey]['opening_inv'] = isset($openings[$oKey]) ? $openings[$oKey]->total_rcv : 0;
                // $data[$oKey]['opening_stock'] = isset($openings[$oKey]) ? $openings[$oKey]->total_rcv : 0;
            }
            // dd($rcvKeys, $openingKeys, $orKeys);

            $keys = array_merge($rcvKeys, $issueKeys, $openingKeys);


            $data = [];
            foreach ($keys as $key) {
                // dd($key);
                if ($this->_checkExistsInStock($key) == -1) {
                    continue;
                }
                $data[$key] = [];
                $data[$key]['opening'] = isset($openings[$key]) ? $openings[$key]->total_rcv : 0;
                $data[$key]['rcv_qty'] = isset($receives[$key]) ? $receives[$key]->total_rcv : 0;
                $data[$key]['iss_qty'] = isset($issues[$key]) ? $issues[$key]->total_iss : 0;

                if ($this->_checkExistsInStock($key) <= 0) {
                    $data[$key]['iss_qty'] = $data[$key]['opening'] + $data[$key]['rcv_qty'];
                }

                // buyer
                $data[$key]['buyer'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['buyer'] = $receives[$key]->buyer;
                }
                if (isset($issues[$key])) {
                    $data[$key]['buyer'] = $issues[$key]->buyer;
                }
                if (isset($openings[$key])) {
                    $data[$key]['buyer'] = $openings[$key]->buyer;
                }


                // category
                $data[$key]['category'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['category'] = $receives[$key]->category;
                }
                if (isset($issues[$key])) {
                    $data[$key]['category'] = $issues[$key]->category;
                }
                if (isset($openings[$key])) {
                    $data[$key]['category'] = $openings[$key]->category;
                }

                // item
                $data[$key]['unit'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['unit'] = $receives[$key]->unit;
                }
                if (isset($issues[$key])) {
                    $data[$key]['unit'] = $issues[$key]->unit;
                }
                if (isset($openings[$key])) {
                    $data[$key]['unit'] = $openings[$key]->unit;
                }


                // item
                $data[$key]['item_name'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['item_name'] = $receives[$key]->item_name;
                }
                if (isset($issues[$key])) {
                    $data[$key]['item_name'] = $issues[$key]->item_name;
                }
                if (isset($openings[$key])) {
                    $data[$key]['item_name'] = $openings[$key]->item_name;
                }

                // item
                $data[$key]['item_code'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['item_code'] = $receives[$key]->item_code??'n/a';
                }
                if (isset($issues[$key])) {
                    $data[$key]['item_code'] = $issues[$key]->item_code??'n/a';
                }
                if (isset($openings[$key])) {
                    $data[$key]['item_code'] = $openings[$key]->item_code??'n/a';
                }

                // item
                $data[$key]['uom'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['uom'] = $receives[$key]->uom??'n/a';
                }
                if (isset($issues[$key])) {
                    $data[$key]['uom'] = $issues[$key]->uom??'n/a';
                }
                if (isset($openings[$key])) {
                    $data[$key]['uom'] = $openings[$key]->uom??'n/a';
                }

                // color
                $data[$key]['color'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['color'] = $receives[$key]->clr_name??'n/a';
                }
                if (isset($issues[$key])) {
                    $data[$key]['color'] = $issues[$key]->clr_name??'n/a';
                }
                if (isset($openings[$key])) {
                    $data[$key]['color'] = $openings[$key]->clr_name??'n/a';
                }

                // order
                $data[$key]['order_code'] = '';
                if (isset($receives[$key])) {
                    $data[$key]['order_code'] = $receives[$key]->order_code;
                    $data[$key]['style_no'] = $receives[$key]->style_no;
                }
                if (isset($issues[$key])) {
                    $data[$key]['order_code'] = $issues[$key]->order_code;
                    $data[$key]['style_no'] = $issues[$key]->style_no;
                }
                if (isset($openings[$key])) {
                    $data[$key]['order_code'] = $openings[$key]->order_code;
                    $data[$key]['style_no'] = $openings[$key]->style_no;
                }
            }



            $serial = 1;
            foreach ($data as $key => $item) {
                $data[$key]['serial'] = $serial;
                // $data[$key]['opening'] = $data[$key]['opening'];

                if (($data[$key]['opening'] + $data[$key]['rcv_qty'] ?? 0) - ($data[$key]['iss_qty'] ?? 0) < 0) {
                    $data[$key]['closing'] = number_format(0, 2, '.', ',');
                    $data[$key]['rcv_qty'] = number_format($data[$key]['iss_qty'], 2, '.', ',');
                } else {
                    $data[$key]['closing'] = number_format(($data[$key]['opening'] + $data[$key]['rcv_qty'] ?? 0) - ($data[$key]['iss_qty'] ?? 0), 2, '.', ',');
                    $data[$key]['rcv_qty'] = number_format($data[$key]['rcv_qty'], 2, '.', ',');
                }

                $data[$key]['iss_qty'] = number_format($data[$key]['iss_qty'], 2, '.', ',');
                $data[$key]['opening'] = number_format($data[$key]['opening'], 2, '.', ',');

                $serial++;
            }
            dd($data);

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', ],
                ['name' => 'Unit', 'key' => 'unit', ],
                ['name' => 'Category', 'key' => 'category', ],
                ['name' => 'Buyer', 'key' => 'buyer', ],
                ['name' => 'Order', 'key' => 'order_code', ],
                ['name' => 'Style', 'key' => 'style_no', ],
                ['name' => 'Color', 'key' => 'color', ],
                ['name' => 'Item Name', 'key' => 'item_name', ],
                ['name' => 'Item Code', 'key' => 'item_code', ],
                ['name' => 'UOM', 'key' => 'uom', ],
            ];

            if (in_array($request->report_type, [1,2])) {
                // $columns[] = ['name' => 'Opening', 'key' => 'opening', 'style' => ['align' => 'right'] ];
            }

            $columns[] = ['name' => 'Opening', 'key' => 'opening', 'style' => ['align' => 'right'] ];
            $columns[] = ['name' => 'Receive Qty.', 'key' => 'rcv_qty', 'style' => ['align' => 'right'] ];
            $columns[] = ['name' => 'Issue Qty.', 'key' => 'iss_qty', 'style' => ['align' => 'right'] ];
            $columns[] = ['name' => 'Closing Balance', 'key' => 'closing', 'style' => ['align' => 'right'] ];

            if ($request->has('action')) {
                $heading = [];
                return Excel::download(new InventoryTransaction(
                    $data,
                    [
                        'title' => $title,
                        'report_type' => $request->report_type,
                        'type' => $type,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'category' => $category,
                        'item' => $item
                    ]
                ), "erp-$type-report-of-$unit_name-receive-issue-transaction.xlsx");
            }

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
                'columns' => $columns,
                'summery' => ['title' => $title]
            ];

            return response()->json($data);
        } catch (Exception $exception) {
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }


    /**
     * Category Parser function
     *
     * @param integer $category
     * @return string
     */
    private function _categoryParser(int $category)
    {
        switch ($category) {
            case 1:
                return 'Fabric';
            case 2:
                return 'Accessories';
            default:
                return false;
        }
    }

    public function eprStock()
    {

        try {
            $dateString = '01-06-2023';
            $dateTime = date_create($dateString);
            $data = [
                'types' => [
                    [ 'label' => 'Raw Material', 'value' => 'material' ],
                    // [ 'label' => 'Machinary', 'value' => 'machinary' ],
                    // [ 'label' => 'Stationary', 'value' => 'stationary' ],
                ],
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->whereIn('hr_unit_id',auth()->user()->unit_permissions())->map(function ($u) { return ['label'=>$u['hr_unit_short_name'], 'value' => $u['hr_unit_id']]; })->values()->all(),
                'start_date' => $dateTime->format('Y-m-d'),
                'end_date' => date('Y-m-d'),
                'current_date' => date('Y-m-d')
            ];

            return view('store_inventory.stock.erp-stock', compact('data'));
        } catch (Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function eprInventoryStock(Request $request)
    {

        try {
            if (!$request->has('unit') || is_null($request->unit)) {
                throw new UserDisplayableException("Please provide a Unit.");
            }

            $unit = $request->unit;
            $type = $request->type;
            $category = $request->category;
            $item = $request->item;
            $search = $request->has('search') ? $request->search : '';
            $unit_name = unit_by_id()->toArray()[$unit]['hr_unit_short_name'];

            $title = (!is_null($category) ? $this->_categoryParser($category) : 'Material') . " ERP Report of " . $unit_name;
            // dd($title);
            DB::enableQueryLog();

            $page = $request->has('page') ? $request->page : 1;
            $perPage = 14;
            if ($request->has('per_page')) $perPage = $request->per_page;

            $offset = max(0, ($page - 1) * $perPage);

            // DB::enableQueryLog();
            $query = DB::table("mbm_store_inventory.st_stocks as s")
                        ->select(
                            "hu.hr_unit_short_name as unit",
                            "s.item_id", "i.item_name", "i.item_code", "o.order_code as order", "c.clr_name as color", "a.art_name as article", "sz.mr_product_pallete_name as size", "sd.shade_name as shade", "by.b_shortname as buyer", "tc.tape_color", "s.qty", "s.leftover_qty", "s.stock", "s.garment_qty", "s.thread_brand", "u.measurement_short_name as uom", "s.item_type", "s.acc_type"
                            , DB::raw("CONCAT_WS('-', s.order_id, s.item_id, s.clr_id, s.uom_id) grp_key")
                            )
                        ->leftJoin("mr_cat_item as i", "i.id", "s.item_id")
                        ->leftJoin("mr_order_entry as o", "o.order_id", "s.order_id")
                        ->leftJoin("mr_material_color as c", "c.clr_id", "s.clr_id")
                        ->leftJoin("mr_article as a", "a.id", "s.art_id")
                        ->leftJoin("mr_product_size as sz", "sz.id", "s.size_id")
                        ->leftJoin("mr_supplier_shades as sd", "sd.id", "s.shade_id")
                        // ->leftJoin("mr_supplier as sp", "sp.sup_id", "sd.supplier_id")
                        ->leftJoin("mr_buyer as by", "by.b_id", "o.mr_buyer_b_id")
                        ->leftJoin("mr_tape_color as tc", "tc.id", "s.tape_id")
                        ->leftJoin("mr_tex_count as mtc", "mtc.id", "s.tex_id")
                        ->leftJoin("uom as u", "u.id", "s.uom_id")
                        ->join("hr_unit as hu", "hu.hr_unit_id", "s.unit_id");

                        // ->leftJoin('mbm_store_inventory.st_inventory as sti', function($join) {
                        //     $join->on("sti.order_id", "s.order_id");
                        //     $join->on("sti.item_id", "s.item_id");
                        //     $join->on("sti.clr_id", "s.clr_id");
                        //     $join->on("sti.uom_id", "s.uom_id");
                        // })
                        // ->join("mbm_store_inventory.st_bin as sb", "sb.id", "sti.bin_id")
                        // ->join("mbm_store_inventory.st_warehouse as stw", "stw.id", 'sb.warehouse_id');

            if ($request->has('category') && !is_null($request->category)) {
                $category = [];
                if ($request->category == 1) {
                    $query = $query->whereIn("i.mcat_id", MrCatItem::CAT_FABRIC);
                }
                if ($request->category == 2) {
                    $query = $query->whereIn("i.mcat_id", MrCatItem::CAT_ACCESSORIES);
                }
            }

            if ($request->has('item') && !is_null($request->item)) {
                $query = $query->where("s.item_id", $request->item);
            }

            if ($request->has('unit') && !is_null($request->unit)) {
                $query = $query->where("s.unit_id", $request->unit);
            }

            // searchable searching
            if ($request->has('searchables')) {
                if (isset($request->searchables['itemtype'])) {
                    if (strstr('Fabrics', $request->searchables['itemtype']) !== false) {
                        $query->whereIn('s.item_type', MrCatItem::CAT_FABRIC);
                    }
                    if (strstr('Accessories', $request->searchables['itemtype']) !== false) {
                        $query->whereIn('s.item_type', MrCatItem::CAT_ACCESSORIES);
                    }
                }

                if (isset($request->searchables['buyer'])) {
                    $query->where('by.b_shortname', 'LIKE', '%'.$request->searchables['buyer'].'%');
                }
                if (isset($request->searchables['order'])) {
                    $query->where('o.order_code', 'LIKE', '%'.$request->searchables['order'].'%');
                }
                if (isset($request->searchables['color'])) {
                    $query->where('c.clr_name', 'LIKE', '%'.$request->searchables['color'].'%');
                }
                if (isset($request->searchables['article'])) {
                    $query->where('a.art_name', 'LIKE', '%'.$request->searchables['article'].'%');
                }
                if (isset($request->searchables['item_name'])) {
                    $query->where('i.item_name', 'LIKE', '%'.$request->searchables['item_name'].'%');
                }
                if (isset($request->searchables['item_code'])) {
                    $query->where('i.item_code', 'LIKE', '%'.$request->searchables['item_code'].'%');
                }
                if (isset($request->searchables['size'])) {
                    $query->where('sz.mr_product_pallete_name', 'LIKE', '%'.$request->searchables['size'].'%');
                }
                if (isset($request->searchables['shade'])) {
                    $query->where('sd.shade_name', 'LIKE', '%'.$request->searchables['shade'].'%');
                }
                if (isset($request->searchables['tape_color'])) {
                    $query->where('tc.tape_color', 'LIKE', '%'.$request->searchables['tape_color'].'%');
                }
                if (isset($request->searchables['uom'])) {
                    $query->where('u.measurement_short_name', 'LIKE', '%'.$request->searchables['uom'].'%');
                }
            }

            $count = $query->count();
            if (!$request->has('action')) {
                $query = $query->limit($perPage)->offset($offset);
            }

            $stocks = $query->get();

            // dd(DB::getQueryLog());

            // dd($stocks);

            $uom = uom_by_id();

            $unit = unit_by_id();

            // dd($unit);

            $serial = ($page * $perPage) - $perPage;
            $stocks->map(function($stock) use ($uom, $unit, &$serial) {
                $serial++;
                $stock->serial = $serial;
                // $stock->unit = isset($unit[$stock->unit_id]) ? $unit[$stock->unit_id]['hr_unit_short_name'] : '';

                // $stock->uom = $stock->uom_id != 0 && isset($uom[$stock->uom_id]) ? $uom[$stock->uom_id]->measurement_name : '';

                if ((int)$stock->item_type == 1) {
                    $stock->itemtype = 'Febrics';
                }
                if ((int)$stock->item_type == 2) {
                    $stock->itemtype = 'Accessories';
                }
                if ((int)$stock->acc_type == 1) {
                    $stock->acctype = 'Zipper';
                }
                if ((int)$stock->acc_type == 2) {
                    $stock->acctype = 'Thread';
                }
                if ((int)$stock->acc_type == 3) {
                    $stock->acctype = 'Others';
                }
            });
            // dd(DB::getQueryLog());
            // print("<pre>");
            // print_r($stocks->toArray());die;

            $columns = [
                ['name' => 'Serial', 'key' => 'serial', 'searchable' => null ],
                [
                    'name' => 'Unit',
                    'key' => 'unit',
                    'searchable' => null,
                ],
                [
                    'name' => 'Category',
                    'key' => 'itemtype',
                    'searchable' => [
                        'title' => 'Category',
                        'type' => 'text',
                        // 'type' => 'select',
                        // 'options' => [
                        //     [ 'label' => 'Fabrics', 'value' => 1 ],
                        //     [ 'label' => 'Accessories', 'value' => 2]
                        // ],
                        'key' => 'itemtype',
                        'value' => $request->has('searchables') && isset($request->searchables['itemtype']) ? $request->searchables['itemtype'] : null,
                    ]
                ],
            ];
            // if ($request->has('category') && $request->category == "2") {
            //     $columns[] = [
            //         'name' => 'Additional Category',
            //         'key' => 'acctype',
            //         'searchable' => [
            //             'title' => 'Additional Category',
            //             'type' => 'text',
            //             'key' => 'acctype',
            //             'value' => $request->has('searchables') && isset($request->searchables['acctype']) ? $request->searchables['acctype'] : null
            //         ]
            //     ];
            // }

            $columns = array_merge($columns, [
                [
                    'name' => 'Buyer',
                    'key' => 'buyer',
                    'searchable' => [
                        'title' => 'Buyer',
                        'type' => 'text',
                        'key' => 'buyer',
                        'value' => $request->has('searchables') && isset($request->searchables['buyer']) ? $request->searchables['buyer'] : null
                    ]
                ],
                [
                    'name' => 'Order',
                    'key' => 'order',
                    'searchable' => [
                        'title' => 'Order',
                        'type' => 'text',
                        'key' => 'order',
                        'value' => $request->has('searchables') && isset($request->searchables['order']) ? $request->searchables['order'] : null
                    ]
                ],
                [
                    'name' => 'Color',
                    'key' => 'color',
                    'searchable' => [
                        'title' => 'Color',
                        'type' => 'text',
                        'key' => 'color',
                        'value' => $request->has('searchables') && isset($request->searchables['color']) ? $request->searchables['color'] : null
                    ]
                ],
                [
                    'name' => 'Article',
                    'key' => 'article',
                    'searchable' => [
                        'title' => 'Article',
                        'type' => 'text',
                        'key' => 'article',
                        'value' => $request->has('searchables') && isset($request->searchables['article']) ? $request->searchables['article'] : null
                    ]
                ],
                // ['name' => 'Supplier', 'key' => 'sup_name'],
                [
                    'name' => 'Item Name',
                    'key' => 'item_name',
                    'searchable' => [
                        'title' => 'Item Name',
                        'type' => 'text',
                        'key' => 'item_name',
                        'value' => $request->has('searchables') && isset($request->searchables['item_name']) ? $request->searchables['item_name'] : null
                    ]
                ],
                [
                    'name' => 'Item Code',
                    'key' => 'item_code',
                    'searchable' => [
                        'title' => 'Item Code',
                        'type' => 'text',
                        'key' => 'item_code',
                        'value' => $request->has('searchables') && isset($request->searchables['item_code']) ? $request->searchables['item_code'] : null
                    ]
                ]
            ]);

            if ($request->has('category') && $request->category == "2") {
                $columns = array_merge($columns, [
                    [
                        'name' => 'Size',
                        'key' => 'size',
                        'searchable' => [
                            'title' => 'Size',
                            'type' => 'text',
                            'key' => 'size',
                            'value' => $request->has('searchables') && isset($request->searchables['size']) ? $request->searchables['size'] : null
                        ]
                    ],
                    [
                        'name' => 'Shade',
                        'key' => 'shade',
                        'searchable' => [
                            'title' => 'Shade',
                            'type' => 'text',
                            'key' => 'shade',
                            'value' => $request->has('searchables') && isset($request->searchables['shade']) ? $request->searchables['shade'] : null
                        ]
                    ],
                    [
                        'name' => 'Tape Color',
                        'key' => 'tape_color',
                        'searchable' => [
                            'title' => 'Tape Color',
                            'type' => 'text',
                            'key' => 'tape_color',
                            'value' => $request->has('searchables') && isset($request->searchables['tape_color']) ? $request->searchables['tape_color'] : null
                        ]
                    ]
                ]);
            }

            $columns = array_merge($columns, [
                [
                    'name' => 'UOM',
                    'key' => 'uom',
                    'searchable' => [
                        'title' => 'UOM',
                        'type' => 'text',
                        'key' => 'uom',
                        'value' => $request->has('searchables') && isset($request->searchables['uom']) ? $request->searchables['uom'] : null
                    ]
                ],
                ['name' => 'Quantity', 'key' => 'qty', 'searchable' => null ]
            ]);

            if ($request->has('action')) {
                $heading = [];
                // dd($category);
                $stocks = $stocks->map(function($stock) {
                    // dd($stock);
                    return collect($stock)->toArray();
                });

                return Excel::download(new ErpStockReport(
                    $stocks->toArray(),
                    [
                        'title' => $title,
                        'category' => $category??'',
                        'item' => $item
                    ]
                ), "erp-stock-report-of-$unit_name.xlsx");
            }

            $paginator = new LengthAwarePaginator($stocks->toArray(), $count, $perPage, $page);
            $paginator->setPath(url()->current());
            $paginator->appends(['per_page' => $perPage]);

            $data = [
                'data' => extract_paginated_response($paginator->toArray()),
                'columns' => $columns,
                'summery' => ['title' => $title]
            ];

            return response()->json($data);
        } catch (Exception $exception) {
            return response()->json(['type' => 'error', 'message' => $exception->getMessage()], 400);
        }
    }


    public function erpStockItems(Request $request)
    {
        try {
            // if (!$request->has('category')) {
            //     throw new UserDisplayableException("Please mention category.");
            // }

            $category = [];
            if ($request->has('category') && strlen($request->category) > 0) {
                if ($request->category == 1) {
                    $category = MrCatItem::CAT_FABRIC;
                }
                if ($request->category == 2) {
                    $category = MrCatItem::CAT_ACCESSORIES;
                }
            }

            $items = DB::table("mbm_store_inventory.st_stocks as s")->select("s.item_id as value", "i.item_name", "i.item_code")
                        ->join("mr_cat_item as i", "i.id", "s.item_id")
                        ->distinct()
                        ->when($request->has('category') && strlen($request->category), function($q) use ($category) {
                            $q->whereIn("i.mcat_id", $category);
                        })
                        ->when(isset($request->search) && strlen($request->search) != '', function($q) use ($request) {
                            $q->where('i.item_name', 'LIKE', '%'.$request->search.'%');
                        })
                        ->orderBy('s.updated_at', 'DESC')
                        ->get();

            $items->map(function($item) {
                $item->label = $item->item_code != '' ? $item->item_name . " (" . $item->item_code . ")" : $item->item_name;
            });

            return response()->json($items->toArray(), 200);

        } catch (Exception $exception) {
            return response()->json(['type' => 'success', 'message' => $exception->getMessage()]);
        }
    }

    public function getStockBookingTransaction(Request $request){
        // , compact("stock_data")
        $units = [];
        unit_by_id()->map(function ($unit) use (&$units) {
            if (in_array($unit['hr_unit_id'], [1, 2, 3])) {
                $units[] = [
                    'label' => $unit['hr_unit_short_name'],
                    'value' => $unit['hr_unit_id'],
                ];
            }
        });

        $data = [
            'units' => $units,
            'categories' => [
                [
                    'label' => 'Fabric',
                    'value' => 1,
                ],
                [
                    'label' => 'Accessories',
                    'value' => 2,
                ]
            ],
            'inventory_modify' => auth()->user()->can('Store Inventory Modify'),
        ];
        $data['request'] = $request->all();

        return view("store_inventory.reports.stock_booking", compact('data'));
    }

    public function getStockBookingTransactionData(Request $request){
        // dd($request->search);
        $styles = style_by_id();
        $orders = order_by_id();
        $pos = po_by_id();
        $articles = article_by_id();
        $items = item_by_id();
        $pis = pi_by_id();
        $tapes = tape_color_by_id();
        $shades = thread_shade_by_id();
        $texs = thread_tex_by_id();
        $sizes = size_by_id();
        $buyers = buyer_by_id();
        $suppliers = supplier_by_id();
        $units = unit_by_id();
        $colors = material_color_by_id();
        $uoms = uom_by_id();
        $brand =  thread_brand_by_id();
        // dd($request->all());

        $query =  DB::table('mbm_store_inventory.stock_bookings as sb')
                ->leftjoin('mr_order_entry as oe', 'oe.order_id', 'sb.order_id')
                ->leftjoin('mbm_store_inventory.st_stocks as ss', 'sb.st_stock_id', 'ss.id')
                ->leftjoin('users', 'users.id', 'sb.created_by')
                ->select('sb.*','ss.item_id','ss.clr_id','ss.size_id','ss.tape_id','ss.shade_id','ss.tex_id',
                'ss.thread_brand as brand_id','ss.uom_id','ss.size_length','oe.order_code','oe.mr_buyer_b_id',
                'oe.order_qty','oe.unit_id','oe.mr_style_stl_id','ss.art_id','ss.item_id','ss.uom_id','users.name as created_by',
                DB::raw("DATE_FORMAT(sb.created_at, '%d %M, %Y') as created_at"),
                DB::raw("
                        CASE
                            WHEN sb.delivery_status = 0 THEN 'Pending'
                            WHEN sb.delivery_status = 1 THEN 'Partial'
                            WHEN sb.delivery_status = 2 THEN 'Complete'
                            ELSE 'N/A'
                        END
                        as delivery_status
                    ")
                )
                ->where('oe.unit_id', $request->unit)
                ->where('ss.item_type', $request->category)
                ->when($request->filled('search'), function ($q) use ($request, $buyers, $units, $styles, $articles, $items,
                $suppliers, $colors, $sizes, $tapes, $shades, $texs, $brand) {
                    if (is_string($request->search)) {
                        $filter = json_decode($request->search, true);
                        // dd($filter);
                        if ($filter) {
                            foreach ($filter as $name => $value) {
                                $value = trim($value);
                                if (!empty($value) && $value !=="") {
                                    switch ($name) {
                                        case 'buyer':
                                            $id1 = collect($buyers)->filter(function ($buyer) use ($value) {
                                                return stripos($buyer->b_name, $value) !== false || stripos($buyer->b_shortname, $value) !== false;
                                            })->first();
                                            if(!empty($id1)){
                                                $q->where('oe.mr_buyer_b_id',  $id1->b_id);
                                            }
                                            break;
                                        case 'unit':
                                            $id2 = collect($units)->filter(function ($unit) use ($value) {
                                                return stripos($unit['hr_unit_name'], $value) !== false || stripos($unit['hr_unit_short_name'], $value) !== false;
                                            })->first();
                                            if(!empty($id2)){
                                                $q->where('oe.unit_id', $id2['hr_unit_id']);
                                            }
                                            break;

                                        case 'order_code':
                                            $q->where('oe.order_code', $value);
                                            break;

                                        case 'style':
                                            $id3 = collect($styles)->filter(function ($style) use ($value) {
                                                return stripos($style['stl_no'], $value) !== false || stripos($style['stl_id'], $value) !== false;
                                            })->first();

                                            if(!empty($id3)){
                                                $q->where('oe.mr_style_stl_id',  $id3['stl_id']);
                                            }
                                            break;

                                        case 'order_qty':
                                            $q->where('oe.order_qty', $value);
                                            break;

                                        case 'article':
                                            $id4 = collect($articles)->Where('art_name', 'like', "%{$value}%")
                                            ->first();
                                            if(!empty($id4)){
                                                $q->where('ss.art_id',  $id4->id);
                                            }
                                            break;

                                        case 'item_name':
                                            $id5 = collect($items)->Where('item_name', 'like', "%{$value}%")
                                            ->first();
                                            if(!empty($id5)){
                                                $q->where('ss.item_id',  $id5->id);
                                            }
                                            break;

                                        case 'subject_id':
                                            $q->where('sb.subject_id', $value);
                                            break;

                                        case 'booking_type':
                                            $q->where('sb.booking_type', $value);
                                            break;

                                        case 'supplier':
                                            $id11 = collect($suppliers)->filter(function ($supplier) use ($value) {
                                                return stripos($supplier->sup_name, $value) !== false || stripos($supplier->sup_code, $value) !== false;
                                            })->first();

                                            if(!empty($id11)){
                                                $bid = DB::table('mr_booking_masters as bm')
                                                ->leftJoin('mr_booking as b', 'b.mr_booking_id', '=', 'bm.mr_booking_id')
                                                ->select('bm.mr_booking_id','b.id')
                                                ->where('bm.mr_supplier_sup_id',$id11->sup_id)->get()->pluck('id');
                                                // ->take(20)
                                                if(!empty($bid)){
                                                    $idd = DB::table('mr_booking_details as bd')
                                                    ->whereIn('bd.booking_id',$bid)->get()->pluck('id');
                                                    if(!empty($idd)){
                                                    $q->whereIn('sb.subject_id',  $idd);
                                                    }else{
                                                        $bsdid = DB::table('mr_booking_size_details as bsd')
                                                        ->whereIn('bsd.booking_id',$bid)->get()->pluck('id');
                                                        if(!empty($idd)){
                                                            $q->whereIn('sb.subject_id',  $bsdid);
                                                        }else{
                                                            $q->whereIn('sb.subject_id',  $bid);
                                                        }
                                                    }
                                                }
                                            }

                                            break;
                                        case 'booking_id':
                                            $bid = DB::table('mr_booking_masters as bm')
                                            ->leftJoin('mr_booking as b', 'b.mr_booking_id', '=', 'bm.mr_booking_id')
                                            ->select('b.id')
                                            ->where('bm.mr_booking_id',$value)->get()->pluck('id');

                                            if(!empty($bid)){
                                                $idd = DB::table('mr_booking_details as bd')
                                                ->select('bd.id')
                                                ->whereIn('bd.booking_id',$bid)->get()->pluck('id');

                                                if(!empty($idd)){
                                                $q->whereIn('sb.subject_id',  $idd);
                                                }else{
                                                    $bsdid = DB::table('mr_booking_size_details as bsd')
                                                    ->whereIn('bsd.booking_id',$bid)->get()->pluck('id');
                                                    if(!empty($idd)){
                                                        $q->whereIn('sb.subject_id',  $bsdid);
                                                    }else{
                                                        $q->whereIn('sb.subject_id',  $bid);
                                                    }
                                                }
                                            }
                                            break;

                                        case 'description':
                                                $descriptions = explode(",", $value);
                                                $filterData = array_map('trim', $descriptions);
                                                $clr_name_id = [];
                                                $size_name_id = [];
                                                $size_length_size = [];  // $q->size_length_size = $q->size_length;
                                                $tape_name_id  = [];
                                                $shade_name_id = [];
                                                $tex_name_id = [];
                                                $thread_brand_id = [];

                                                foreach ($filterData as $filter) {

                                                    $clr = collect($colors)->filter(function ($color) use ($filter) {
                                                        return stripos($color->clr_name, $filter) !== false || stripos($color->clr_addt_name, $filter) !== false;
                                                    })->first();

                                                    $size = collect($sizes)->filter(function ($size) use ($filter) {
                                                        return stripos($size->mr_product_pallete_name, $filter) !== false;
                                                    })->first();
                                                    $tape = collect($tapes)->filter(function ($tape) use ($filter) {
                                                        return stripos($tape->tape_color, $filter) !== false;
                                                    })->first();
                                                    $shade = collect($shades)->filter(function ($shade) use ($filter) {
                                                        return stripos($shade->shade_name, $filter) !== false;
                                                    })->first();
                                                    $texName = collect($texs)->filter(function ($tex) use ($filter) {
                                                        return stripos($tex->tex_name, $filter) !== false;
                                                    })->first();
                                                    $brand = collect($brand)->filter(function ($brands) use ($filter) {
                                                        return stripos($brands->name, $filter) !== false;
                                                    })->first();

                                                    if(!empty($clr)){
                                                        $clr_name_id [] = $clr->clr_id;
                                                    }else if(!empty($size)){
                                                        $size_name_id [] = $size->id;
                                                    }else if(!empty($tape)){
                                                        $tape_name_id [] = $tape->id;
                                                    }else if(!empty($shade)){
                                                        $shade_name_id [] = $shade->id;
                                                    }else if(!empty($texName)){
                                                        $tex_name_id [] = $texName->id;
                                                    }else if(!empty($brand)){
                                                        $thread_brand_id [] = $brand->id;
                                                    }else{
                                                        $size_length_size [] = $filter;
                                                    }

                                                }

                                                if(!empty($clr_name_id)){
                                                    $q->whereIn('ss.clr_id', $clr_name_id);
                                                }
                                                if(!empty($size_name_id)){
                                                    $q->WhereIn('ss.size_id', $size_name_id);
                                                }
                                                if(!empty($tape_name_id)){
                                                    $q->WhereIn('ss.size_id', $tape_name_id);
                                                }if(!empty($shade_name_id)){
                                                    $q->WhereIn('ss.shade_id', $shade_name_id);
                                                }if(!empty($tex_name_id)){
                                                    $q->WhereIn('ss.tex_id', $tex_name_id);
                                                }if(!empty($size_length_size)){
                                                    $q->WhereIn('ss.size_length', $size_length_size);
                                                }
                                                if(!empty($thread_brand_id)){
                                                    $q->WhereIn('ss.thread_brand', $thread_brand_id);
                                                }

                                            break;

                                        case 'created_by':
                                            $q->where('users.name', $value);
                                            break;

                                        default:
                                            $q->where($name, 'like', "%{$value}%");
                                            break;
                                    }
                                }
                            }
                        }
                    }
                })

                ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                    $q->orderBy($request->orderBy, $request->orderDir);
                }, function ($q) {
                    $q->orderBy('sb.id', 'desc');
                });

                if ($request->filled('per_page') && $request->per_page === 'All') {
                    $results = $query->get();
                } else {
                    $perPage = $request->per_page ?? 15;
                    $results = $query->paginate($perPage);
                };

                $subjectId = collect($results->items())->pluck('subject_id');

                $mrBooking = DB::table('mr_booking as b')
                ->leftjoin('mr_booking_masters as bm', 'bm.mr_booking_id', 'b.mr_booking_id')
                ->select('b.id', 'bm.mr_booking_id', 'bm.mr_supplier_sup_id' )
                ->whereIn('b.id', $subjectId)
                ->get();

                $mrBookingDetails =DB::table('mr_booking_details as bd')
                ->leftjoin('mr_booking as b', 'b.id', 'bd.booking_id')
                ->leftjoin('mr_booking_masters as bm', 'bm.mr_booking_id', 'b.mr_booking_id')
                ->select('bd.id', 'bm.mr_booking_id', 'bm.mr_supplier_sup_id' )
                ->whereIn('bd.id', $subjectId)
                ->get();



                $mrBookingSizeDetails = DB::table('mr_booking_size_details as bsd')
                ->leftjoin('mr_booking as b', 'b.id', 'bsd.booking_id')
                ->leftjoin('mr_booking_masters as bm', 'bm.mr_booking_id', 'b.mr_booking_id')
                ->select('bsd.id', 'bm.mr_booking_id', 'bm.mr_supplier_sup_id' )
                ->whereIn('bsd.id', $subjectId)
                ->get();

                $results->getCollection()->transform(function ($q) use ($mrBooking, $mrBookingDetails, $mrBookingSizeDetails, $styles, $articles, $items, $tapes, $shades, $texs, $sizes, $buyers, $suppliers, $units, $colors, $uoms, $brand) {

                    $clr_name = '';
                    if($q->clr_id != null && $q->clr_id != ''){
                        $clr = $colors[$q->clr_id]->clr_name??'';
                        $clrAdd = $colors[$q->clr_id]->clr_addt_name??'';
                        $clr_name = '#<b>Color:</b>'.$clr.' | '.$clrAdd;
                    }
                    $q->clr_name_id = $colors[$q->clr_id]->clr_name??'';
                    $q->clr_name = $clr_name;
                    $size_name ='';
                    if($q->size_id != null && $q->size_id != '' && !empty($sizes[$q->size_id])){
                        $size_name = $q->size_id !=null?', #<b>Size:</b>'.$sizes[$q->size_id]->mr_product_pallete_name:'';
                        $q->size_name_id = $sizes[$q->size_id]->mr_product_pallete_name ?? '';
                    }
                    $q->size_name = $size_name;
                    $q->size_name_id = $sizes[$q->size_id]->mr_product_pallete_name ?? '';
                    // $d->size_name = $d->size_id !=null?', #<b>Size:</b>'.$sizes[$d->size_id]->mr_product_pallete_name:'';
                    // $d->size_name_id = $sizes[$d->size_id]->mr_product_pallete_name ?? '';

                    $q->tape_name = $q->tape_id !=null?', #<b>Tape:</b>'.$tapes[$q->tape_id]->tape_color:'';
                    $q->tape_name_id = $q->tape_id !=null? $tapes[$q->tape_id]->tape_color:'';

                    $q->size_length_size = $q->size_length;
                    $q->size_length = $q->size_length !=null?', #<b>Length:</b>'.$q->size_length:'';

                    $q->shade_name = $q->shade_id !=null?', #<b>Shade:</b>'.$shades[$q->shade_id]->shade_name:'';
                    $q->shade_name_id = $q->shade_id !=null? $shades[$q->shade_id]->shade_name:'';

                    $q->tex_name = $q->tex_id !=null?', #<b>Tex:</b>'.$texs[$q->tex_id]->tex_name:'';
                    $q->tex_name_id = $q->tex_id !=null? $texs[$q->tex_id]->tex_name:'';

                    $q->thread_brand = $q->brand_id !=null?', #<b>Thread Brand:</b>'.$brand[$q->brand_id]->name:'';
                    $q->thread_brand_id = $q->brand_id !=null? $brand[$q->brand_id]->name:'';

                    $q->description = $q->clr_name.$q->size_name.$q->tape_name.$q->size_length.$q->shade_name.$q->tex_name.$q->thread_brand;
                    $q->description = str_replace("#", "", $q->description);
                    $q->description = explode(",", $q->description);
                    $q->buyer = isset($buyers[$q->mr_buyer_b_id]) ? $buyers[$q->mr_buyer_b_id]->b_shortname : 'n/a';
                    $q->unit = isset($units[$q->unit_id])? $units[$q->unit_id]['hr_unit_short_name'] : 'n/a';
                    $q->stl_no = isset($styles[$q->mr_style_stl_id]) ? $styles[$q->mr_style_stl_id]['stl_no'] : 'n/a';
                    $q->item_name = isset($items[$q->item_id]) ? $items[$q->item_id]->item_name : 'n/a';
                    $q->art_name = isset($articles[$q->art_id]) ? $articles[$q->art_id]->art_name : 'n/a';
                    $q->uom = isset($uoms[$q->uom_id]) ? $uoms[$q->uom_id]->measurement_short_name : 'n/a';
                    $q->json_data = json_decode($q->json_data, true);
                    // $mr_booking_id = '';
                    // $mr_supplier_sup_id = '';
                    // dd($mrBookingDetails);
                    $idget = '';
                    if($q->subject_type === 'App\Models\Merch\MrBookingDetail'){
                        $idget = collect($mrBookingDetails)->where('id',$q->subject_id)->first();

                    }else if($q->subject_type === 'App\Models\Merch\MrBookingSizeDetails'){
                        $idget = collect($mrBookingSizeDetails)->where('id',$q->subject_id)->first();

                    }else if($q->subject_type === 'App\Models\Merch\MrBooking'){
                        $idget = collect($mrBooking)->where('id',$q->subject_id)->first();
                    }
                    if(!empty($idget)){
                        $q->mr_booking_id = $idget->mr_booking_id ?? 'n/a';
                        $q->mr_supplier_sup_id = isset($suppliers[$idget->mr_supplier_sup_id]) ? $suppliers[$idget->mr_supplier_sup_id]->sup_name : 'n/a';
                    }else{
                        $q->mr_booking_id = 'n/a';
                        $q->mr_supplier_sup_id = 'n/a';
                    }



                    return $q;
                });

                if ($request->has('action')) {
                    $data = $results->toArray();
                    // $request->merge(['has_summary' => 'StockBookingTransaction']);
                    return Excel::download(new GateInToInventory(
                        $data,
                        [
                            'title' => "Stock Booking Reports",
                            'prev_request' => $request->all(),
                        ]
                    ), "stock-booking-transaction.xlsx");
                }

        return new QueryBuilderBaseDataTableCollection($results);


    }
}
