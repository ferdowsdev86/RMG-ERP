<?php
namespace App\Services\Merch;

use App\Models\Inventory\MrOrderBomCostingBooking;
use App\Models\Merch\MrBooking;
use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingFile;
use App\Models\Merch\MrBookingMaster;
use App\Models\StoreInventory\StAccessoriesDetail;
use App\Models\StoreInventory\StInventory;
use App\Models\StoreInventory\StockBooking;
use App\Packages\QueryExtra\QueryExtra;
use App\Traits\FileUpload;
use Illuminate\Support\Facades\DB;

class NewBookingService
{
    use FileUpload;
    private CONST DEPENDS_ON = [
        '1' => ['clr_name'],
        '2' => ['size_name'],
        '3' => ['clr_name','size_name'],
        '4' => ['cnt_name'],
        '5' => ['po_id','clr_name','size_name'],
        '6' => ['size_length'],
        '7' => ['po_no'],
        '8' => ['po_id'],
        '9' => ['custom'],
        '0' => ['none'],
    ];

    private CONST COLUMN_NAME = [
        'po_id'        => 'PO NO.',
        'po_no'        => 'PO NO.',
        'cnt_id'       => 'Country',
        'cnt_name'     => 'Country',
        'clr_id'       => 'Color',
        'clr_name'     => 'Color',
        'size_id'      => 'Size',
        'size_name'    => 'Size',
        'size_length'  => 'Size Length',
    ];

    private $orderWisePOData = [];
    private $poWiseSizeData = [];
    private $styleWiseColorData = [];
    private $styleWiseSizeData = [];
    private $otherItemsPreviousBookingData = [];
    private $zipperPreviousBookingData = [];
    private $previousBookingValue = [];
    private $orderLiabilityQty = [];
    public $unit_id = null;
    public $buyer_id = null;
    private $supplier_id = null;
    public $zipper_library_type = null;
    public $thread_library_type = null;
    private $booking_master_id = null;
    private $booking_items = [];
    private $size_measurements = [];
    private $articles = [];
    private $clrIds = [];
    private $texes = [];
    private $brands = [];
    private $shades = [];
    private $color_shades_library = [];
    private $style_thread_library = [];
    private $tape_colors = [];
    private $article_measurements = [];
    private $uoms = [];
    private $error_msg = [];
    private $color_wise_po = [];
    private $buyer_items = [];


    public function attributes(){
        $units        = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->selectRaw("hr_unit_id as id,hr_unit_short_name as name")->orderBy("hr_unit_id","asc")->get()->keyBy('id')->toArray();
        $buyers       = DB::table('mr_buyer')->selectRaw("b_id as id,b_name as name")->orderBy("b_name","asc")->get()->keyBy('id')->toArray();
        $suppliers    = DB::table('mr_supplier')->selectRaw("sup_id as id,sup_name as name,sup_type")->orderBy("sup_name","asc")->where('status', 1)->get()->keyBy('id')->toArray();
        $uoms         = DB::table('uom')->selectRaw("id,measurement_name as name,measurement_short_name as short_name")->get()->keyBy('id')->toArray();
        $currencies   = DB::table('currencies')->selectRaw("id,CONCAT(currency_name,' (',currency_symbol,')') as name,currency_symbol")->get()->keyBy('id')->toArray();
        return compact('units','buyers','suppliers','uoms','currencies');
    }

    public function orderWiseItemList($request){
        $query = DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.id as bom_id','c.mr_material_category_mcat_id as mr_cat_item_mcat_id','c.mr_cat_item_id','i.item_name as item','c.mr_supplier_sup_id as sup_id','c.mr_article_id','a.art_name',
            'o.order_id','o.order_code', 'o.order_qty', 'o.costing_status', 'o.mr_season_se_id', 'o.order_delivery_date', 'o.order_type', 'o.sales_contract_id', DB::raw("'order_costing' as bom_type"),
            DB::raw("'order_costing' as booking_type"),'i.ref_item','c.thread_brand','c.clr_id as costing_clr_id','cc.clr_name as costing_clr_name', DB::raw('(CASE
            WHEN o.order_type = "1" THEN "Bulk"
            WHEN o.order_type = "2" THEN "Sample"
            WHEN o.order_type = "3" THEN "Bulk & Sample"
            WHEN o.order_type = "5" THEN "SMS" END) as order_type_data'),'s.stl_id', 's.stl_no','s.stl_product_name', 'sc.lc_contract_no','c.uom as costing_uom','c.consumption','c.extra_percent',
            'o.order_qty as garments_qty','c.precost_req_qty','c.precost_unit_price as unit_price','c.precost_value','c.depends_on','se.se_name','a.composition','a.construction','c.booking_qty as item_booked_qty',
            DB::raw("null as standard_size"),DB::raw("null as standard_price"),DB::raw("null as increase_price"),
            'c.clr_id','c.size','scat.msubcat_name as sub_category_name','c.zipper_type','c.booking_status'
            )
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
            ->join('mr_cat_item as i', 'c.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_material_sub_cat as scat', 'i.mr_material_sub_cat_id', 'scat.msubcat_id')
            ->leftJoin('mr_article as a', 'c.mr_article_id', 'a.id')
            ->leftJoin('mr_season as se', 'o.mr_season_se_id', 'se.se_id')
            ->leftJoin('mr_material_color as cc', 'c.clr_id', 'cc.clr_id')
            ->where('o.mr_buyer_b_id', $request->mr_buyer_b_id)
            ->whereDate('o.order_delivery_date', '>', date('Y-m-d', strtotime('-7 month')))
            ->where('c.booking_status', '<>', 1)//IS NOT FULL
            ->where('c.booking_status', '<>', 4)
            ->where("o.order_qty",">",0)
            // ->where('o.order_id',23036)
            ->whereIn('o.order_type',[1,2,3,5])
            ->whereIn('c.mr_supplier_sup_id', $request->mr_supplier_sup_id)
            ->get();
            
            $orderIds = $query->where('ref_item', 'fabric')->pluck('order_id')->unique()->toArray();
            $ordLiabilityQty = DB::table('mr_order_ref_liability')
                    ->select('order_id', DB::raw('SUM(qty) as liability_qty'))
                    ->whereIn('order_id', $orderIds)
                    ->groupBy('order_id')
                    ->pluck('liability_qty', 'order_id');
            // cad consumption
            $cadConsRows = DB::table('order_color_consumption')
                ->select(
                    'order_id',
                    DB::raw("CASE WHEN clr_id IS NULL THEN 'null' ELSE clr_id END as clr_id"),
                    DB::raw("AVG(bulk_consumption) as bulk_consumption"),
                    DB::raw("CASE WHEN item_id IS NULL THEN '0' ELSE item_id END as item_id"),
                    DB::raw("CONCAT_WS('-', order_id, CASE WHEN item_id IS NULL THEN '0' ELSE item_id END) as ord_item")
                )
                ->whereIn('order_id', $orderIds)
                ->groupBy(
                    'order_id',
                    DB::raw("CASE WHEN clr_id IS NULL THEN 'null' ELSE clr_id END"),
                    DB::raw("CASE WHEN item_id IS NULL THEN '0' ELSE item_id END")
                )
                ->get();
            $ordCadCons = $cadConsRows
                ->groupBy('ord_item')
                ->map(function ($items) {

                    return [
                        'avg_consumption' => $items->avg('bulk_consumption'),

                        'has_null_clr' => $items->contains(function ($item) {
                            return $item->clr_id === 'null';
                        }),

                        'colors' => $items->mapWithKeys(function ($item) {
                            return [
                                $item->clr_id => $item->bulk_consumption
                            ];
                        })
                    ];
                });

            $query = $query->map(function($q) use ($ordLiabilityQty, $ordCadCons){

                $q->liability_qty = 0;
                $ordItemKey = $q->order_id . '-' . $q->mr_cat_item_id;

                // Default cad_consumption
                $q->cad_consumption = 0;
                $q->cad_consumption_clr = [];
                $q->has_cons_null_clr = false;
                if ($ordCadCons->has($ordItemKey)) {
                    $data = $ordCadCons->get($ordItemKey);

                    $q->cad_consumption = $data['avg_consumption'];
                    $q->cad_consumption_clr = $data['colors'];
                    $q->has_cons_null_clr = $data['has_null_clr'];
                }

                if($q->ref_item == 'fabric')
                {
                    $q->liability_qty = isset($ordLiabilityQty[$q->order_id]) && $ordLiabilityQty[$q->order_id] > 0 ? $ordLiabilityQty[$q->order_id] : 0;
                    $q->garments_qty = max($q->garments_qty - $q->liability_qty, 0);
                    // Fallback cad_consumption
                    if ($q->cad_consumption == 0) {
                        $fallbackKey = $q->order_id . '-0';

                        if ($ordCadCons->has($fallbackKey)) {
                            $data = $ordCadCons->get($fallbackKey);

                            $q->cad_consumption = $data['avg_consumption'];
                            $q->cad_consumption_clr = $data['colors'];
                            $q->has_cons_null_clr = $data['has_null_clr'];
                        }
                    }
                }

                $q->extra_qty = number_format(($q->consumption * ($q->extra_percent ?? 0)) / 100,4,'.','');
                $q->unit_consumption = number_format(($q->consumption + $q->extra_qty),4,'.','');
                if($q->ref_item == 'thread' && $q->size != null && $q->size > 0 && $q->costing_uom != 'Meter'){
                    $q->required_qty = round(($q->unit_consumption / $q->size) * $q->garments_qty,2);
                }else{
                    $q->required_qty = round($q->unit_consumption * $q->garments_qty);
                }
                
                $q->total_price = number_format($q->unit_consumption * $q->unit_price,4,'.','');
                $q->total_value = number_format($q->required_qty * $q->unit_price,2,'.','');
                //  dd($q->unit_consumption,$q->liability_qty,$q->garments_qty,$q->order_qty,$q->required_qty,$q->total_value);
                return $q;
            });
  
        return $query;
    }

    public function generateItemBookingData($request){
        // dd($request->all());
        $data['status'] = 'success';
        try {
            $this->buyer_id               = $request->buyer_id;
            $this->supplier_id            = $request->supplier_id;
            $this->thread_library_type    = $request->thread_library_type;
            $this->booking_items          = $request->items;

            $this->bookingPOColorData();//Get PO and Size Data
            $this->bookingLibraryData();//Get Library Data
            $this->bookingPreviousData();//Get Order Wise Previous Booking Data

            // fabric stock
            $getFabArtids = collect($this->booking_items)->where('ref_item', 'fabric')->pluck('mr_article_id')->unique()->values();

            $fabricStock = $this->fabricArticleStockData(collect($request)->only(['unit_id', 'supplier_id']), $getFabArtids);
            
            //Set Library Data
            $data['uoms']                       = $this->uoms;
            $data['articles']                   = $this->articles;
            $data['shades']                     = $this->shades;
            $data['brands']                     = $this->brands;
            $data['texes']                      = $this->texes;
            $data['tape_colors']                = $this->tape_colors;
            $data['article_measurements']       = $this->article_measurements;
            $data['zipper_booked_data']         = $this->zipperPreviousBookingData;
            $data['other_items_booked_data']    = $this->otherItemsPreviousBookingData;
            $data['buyer_items']                = $this->buyer_items;

            foreach ($this->booking_items as &$item) {
                $groupKey                   = implode('_',[$item['bom_id'],$item['order_id'],$item['bom_type'],$item['mr_cat_item_id']]);
                $item['expand']             = true;
                $item['change_status']      = false;
                $item['uom']                = (int)  $this->uoms[$item['costing_uom']]->id ?? '';
                $item['booked_value']       = isset($this->previousBookingValue[$groupKey]) ? round($this->previousBookingValue[$groupKey],2) : 0;
                $item['remaining_value']    = number_format(max($item['total_value'] - $item['booked_value'],0),2,'.','');
                $item['mr_article_id']      =  (int) $item['mr_article_id'] ?? null;
                $item['remarks']            = null;
                $item['booking_data']       = [];
                $item_id = $item['mr_cat_item_id'];
                if(in_array($item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    $booking_data = $this->threadBookingData($item);//Get Thread Booking Data
                }elseif (in_array($item_id,[26,189,586,636])) //26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    $booking_data = $this->zipperBookingData($item);//Get Zipper Booking Data
                }else{
                    $booking_data = $this->otherItemsBookingData($item, $fabricStock);//Get Other Item Booking Data
                }
                if($booking_data['status'] == 'error'){
                    $data['status']   = 'error';
                    $this->error_msg  = array_merge($this->error_msg, $booking_data['message']);
                    $data['message']  = $this->error_msg;
                    return $data;
                }
                $item['booking_data']                     = $booking_data['values'];
                $item['group_key']                        = $booking_data['group_key'];
                $item['layers']                           = $booking_data['layers'] ?? 1;
                $item['columns']                          = $booking_data['columns'] ?? [];
                $item['total_garments_qty']               = collect($item['booking_data'])->sum('garments_qty') ?? 0;
                $item['total_unit_consumption']           = number_format(collect($item['booking_data'])->avg('unit_consumption') ?? 0,4, '.', '');
                $item['total_booking_consumption']        = number_format(collect($item['booking_data'])->avg('unit_consumption') ?? 0,4, '.', '');
                $item['total_booking_required_qty']       = collect($item['booking_data'])->sum('required_qty') ?? 0;
                $item['total_booked_qty']                 = collect($item['booking_data'])->sum('booked_qty') ?? 0;
                $item['total_booking_qty']                = collect($item['booking_data'])->sum('booking_qty') ?? 0;
                $item['total_booking_value']              = number_format(collect($item['booking_data'])->sum('booking_value') ?? 0, 2, '.', '');
                $item['total_required_value']             = $item['total_booking_value'];
                $item['total_unit_price']                 = $item['total_booking_qty'] > 0 ? number_format($item['total_booking_value']/$item['total_booking_qty'],4, '.', '') : 0;
                $item['total_booking_price']              = number_format($item['total_unit_consumption'] * $item['total_unit_price'],4, '.', '');
                $item['total_booking_price_variation']    = number_format($item['total_unit_price'] - $item['total_price'],4,'.','');
                $item['po_data']                          = collect($this->orderWisePOData[$item['order_id']] ?? [])->values()->toArray();
                $po_ids                                   = collect($item['po_data'])->pluck('po_id')->toArray();
                $item['po_exists']                        = count($po_ids) > 0 ? true : false;
                if($item['group_key'] == 'custom')
                {
                    if(count($po_ids) > 0){
                            $item['color_data']     = collect($item['po_data'])->map(function($clr) {
                                                                return ['clr_id' => $clr->clr_id, 'clr_name' => $clr->color_text,'po_id' => $clr->po_id];
                                                            })->values()->toArray();
                            $item['size_data']      = collect($this->poWiseSizeData)->whereIn('po_id', $po_ids)->map(function($size) {
                                                                    return ['size_id' => $size->size_id, 'size_name' => $size->size_name,'po_id' => $size->po_id];
                                                                })->values()->toArray();
                            $item['country_data']   = collect($item['po_data'])->map(function($cnt) {
                                                                    return ['cnt_id' => $cnt->cnt_id, 'cnt_name' => $cnt->cnt_name,'po_id' => $cnt->po_id];
                                                                })->values()->toArray();
                            
                    }else{
                        $item['color_data']     = collect($this->styleWiseColorData[$item['stl_id']] ?? [])->pluck('color_text','clr_id')->map(function($clr_name, $clr_id) {
                                                                return ['clr_id' => $clr_id, 'clr_name' => $clr_name];
                                                            })->values()->toArray();
                        $item['size_data']      = collect($this->styleWiseSizeData[$item['stl_id']] ?? [])->pluck('size_name','size_id')->map(function($size_name, $size_id) {
                                                                return ['size_id' => $size_id, 'size_name' => $size_name];
                                                            })->values()->toArray();
                        $item['country_data']   = [];
                    }
                }
            }
            $data['items'] = collect($this->booking_items)->values()->toArray();
        } catch (\Exception $th) {
            $data['status'] = 'error';
            $this->error_msg[] = $th->getMessage();
            $data['message'] = $this->error_msg;
        }
        return $data;
    }

    public function fabricStockData($request, $artIds)
    {
        if(empty($artIds)) {
            return [];
        }
        $getStock = DB::table('mbm_store_inventory.st_inventory as i')
            ->selectRaw("
                s.stl_no, o.order_code, i.id, i.order_id, i.unit_id, i.clr_id, i.art_id, i.roll,
                CONCAT_WS('-', i.clr_id, i.art_id) as clr_art,
                i.remaining_qty as qty, i.qty as receive_qty
            ")
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'i.gate_in_id', 'gi.id')
            ->leftJoin('mr_order_entry as o', 'i.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_cat_item as item', 'i.item_id', 'item.id')
            ->where('i.unit_id', $request['unit_id'])
            ->where('gi.mr_supplier_id', $request['supplier_id'])
            ->whereIn('i.art_id', $artIds)
            ->whereNotNull('i.roll')
            ->where('i.roll_stage', 2)
            ->where('i.remaining_qty', '>', 0)
            ->where('item.ref_item', 'fabric')
            ->get();
        $getArticles = collect(article_by_id())->pluck('art_name', 'id');
        $getColor = collect(material_color_by_id())->pluck('clr_name', 'clr_id');
        return collect($getStock)->groupBy('clr_art')
            ->map(function($q)use($getArticles, $getColor){
                $artClr = (object)[];
                $artClr->total_yds = collect($q)->sum('qty')??0;
                $artClr->data = collect($q)->groupBy('order_id', true)
                    ->map(function($o, $oKey) use($getArticles, $getColor) {
                        $obj = $o->first();
                        $ord = (object)[];
                        $ord->total_yds = collect($o->sum('qty'))??0;
                        $ord->order_code = $obj->order_code;
                        $ord->order_id = $oKey;
                        $ord->stl_no = $obj->stl_no;
                        $ord->clr_name = $getColor[$obj->clr_id]??null;
                        $ord->art_name = $getArticles[$obj->art_id]??null;
                        $ord->total_yds = collect($o)->sum('qty')??0;
                        $ord->checked = false;
                        $ord->qty_yds = 0;
                        $ord->rolls = collect($o)->map(function($r){
                            return collect($r)->only(['id', 'roll', 'qty', 'checked', 'receive_qty'])->merge(['checked'=>false]);
                        });
                        return $ord;
                    })->values();
                return $artClr;
            });
    }

    public function fabricArticleStockData($request, $artIds)
    {
        if(empty($artIds)) {
            return [];
        }
        $getStock = DB::table('mbm_store_inventory.st_inventory as i')
            ->selectRaw("
                s.stl_no, o.order_code, i.id, i.order_id, i.unit_id, i.clr_id, i.art_id, i.roll,
                CONCAT_WS('-', i.clr_id, i.art_id) as clr_art,
                CONCAT_WS('-', i.order_id, i.clr_id) as ord_clr,
                i.remaining_qty as qty, i.qty as receive_qty,
                (CASE
                    WHEN o.order_type = '1' THEN 'Bulk'
                    WHEN o.order_type = '2' THEN 'Sample'
                    WHEN o.order_type = '3' THEN 'Combine'
                    WHEN o.order_type = '4' THEN 'Chemical'
                    WHEN o.order_type = '5' THEN 'SMS'
                    WHEN o.order_type = '6' THEN 'Sample Courier'
                    WHEN o.order_type = '7' THEN '2nd Quality'
                    WHEN o.order_type = '8' THEN 'Liability'
                    WHEN o.order_type = '9' THEN 'Excess Quantity'
                    WHEN o.order_type = '10' THEN 'Replenishment'
                    WHEN o.order_type = '99' THEN 'Dummy'
                    ELSE 0
                    END) AS order_type
            ")
            ->leftJoin('mbm_store_inventory.gate_in as gi', 'i.gate_in_id', 'gi.id')
            ->leftJoin('mr_order_entry as o', 'i.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_cat_item as item', 'i.item_id', 'item.id')
            ->where('i.unit_id', $request['unit_id'])
            ->where('gi.mr_supplier_id', $request['supplier_id'])
            ->whereIn('i.art_id', $artIds)
            ->whereNotNull('i.roll')
            ->where('i.roll_stage', 2)
            ->where('i.remaining_qty', '>', 0)
            ->where('item.ref_item', 'fabric')
            ->get();
        // dd($getStock);
        $getArticles = collect(article_by_id())->pluck('art_name', 'id');
        $getColor = collect(material_color_by_id());

        $data = collect($getStock)->groupBy('art_id')
            ->map(function($q)use($getArticles, $getColor){
                $artClr = (object)[];
                $artClr->total_yds = collect($q)->sum('qty')??0;
                $artClr->data = collect($q)->groupBy('ord_clr', true)
                    ->map(function($o, $oKey) use($getArticles, $getColor) {
                        $obj = $o->first();
                        $clr = $getColor[$obj->clr_id]??null;
                        $ord = (object)[];
                        $ord->total_yds = collect($o->sum('qty'))??0;
                        $ord->order_code = $obj->order_code;
                        $ord->order_type = $obj->order_type;
                        $ord->order_id = $obj->order_id;
                        $ord->stl_no = $obj->stl_no;
                        $ord->clr_name = ($clr->clr_name??null) . ($clr->clr_addt_name ? ' | ' . $clr->clr_addt_name : '');
                        $ord->clr_addt_name = $clr->clr_addt_name??null;
                        $ord->art_name = $getArticles[$obj->art_id]??null;
                        $ord->total_yds = collect($o)->sum('qty')??0;
                        $ord->checked = false;
                        $ord->qty_yds = 0;
                        $ord->rolls = collect($o)->map(function($r){
                            return collect($r)->only(['id', 'roll', 'receive_qty', 'qty', 'checked'])->merge(['checked'=>false]);
                        });
                        return $ord;
                    })->values();
                return $artClr;
            });

        return $data;
    }

    private function bookingPreviousData(){
        $bookingBomIds = collect($this->booking_items)->pluck('bom_id')->unique()->toArray();
        $bookingData = DB::table('mr_booking as mb')
        ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
        ->whereIn('mb.mr_order_bom_costing_booking_id',$bookingBomIds)
        ->when($this->booking_master_id, function($q){
            $q->where('bm.id','<>',$this->booking_master_id);
        })
        ->selectRaw("bm.id,mb.id as booking_id,mb.mr_order_bom_costing_booking_id as bom_id,mb.booking_type as bom_type,mb.order_id,mb.mr_cat_item_id as item_id,mb.booking_value as value,
        CONCAT_WS('_',mb.mr_order_bom_costing_booking_id,mb.order_id,mb.booking_type,mb.mr_cat_item_id) as group_key")
        ->get();

        $bookingMasterIds = collect($bookingData)->pluck('id')->all();
        $bookingIds = collect($bookingData)->pluck('booking_id')->all();
        $piData = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->where(function($q) use ($bookingMasterIds){
                $q->whereIn('cpm.booking_master_id',$bookingMasterIds)->orWhereIn('cpm.booking_master_ids',$bookingMasterIds);

            })
            ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($bookingData)->pluck('bom_id')->all())
            ->selectRaw("cpm.booking_master_id,cpm.booking_master_ids,cpm.id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id as item_id,cpd.pi_value as value,cpm.ref_pi_id,
            CONCAT_WS('_',cpd.mr_order_bom_costing_booking_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id) as group_key,cpm.cancel_status")
            ->get();
        $bookingMasterIds = [];
        foreach ($piData as $pi) {
            if ($pi->booking_master_ids) {
                // merge exploded array into main array
                $bookingMasterIds = array_merge($bookingMasterIds, explode(',', $pi->booking_master_ids));
            } else {
                $bookingMasterIds[] = $pi->booking_master_id;
            }
        }

        // Remove duplicates if needed
        $bookingMasterIds = array_unique($bookingMasterIds);

        $regularPi        = collect($piData)->whereNull('ref_pi_id');
        $revisionPi       = collect($piData)->whereNotNull('ref_pi_id');
        $cancelPi         = collect($piData)->where('cancel_status',1);
        $regularPi        = collect($regularPi)->whereNotIn('id',collect($revisionPi)->pluck('ref_pi_id')->unique()->all());
        $booking_items    = collect($bookingData)->whereNotIn('id',$bookingMasterIds);

        $this->previousBookingValue  =  collect($regularPi)->merge($booking_items)->groupBy('group_key')->map(function($q){
            return collect($q)->sum('value');
        })->toArray();
        $previouslyBookedbomIds = collect($bookingData)->pluck('bom_id')->unique()->filter()->values();
        $getItemNames = collect($this->booking_items)->pluck('item')->unique()->toArray();

        if ($previouslyBookedbomIds->isNotEmpty()) {
            $this->otherItemsPreviousBookingData = DB::table('mr_booking as b')
                ->select(
                    'bd.id',
                    'b.mr_order_bom_costing_booking_id as bom_id',
                    'b.mr_cat_item_id',
                    'b.depends_on',
                    'bd.po_id',
                    'bd.size_id',
                    'bd.country_id',
                    'bd.size_length',
                    'bd.tex_id',
                    'bd.shade_id',
                    DB::raw('COALESCE(bd.qty, b.booking_qty) as booked_qty'),
                    DB::raw('COALESCE(bd.crl_id, b.mr_material_color_id) as clr_id'),
                    DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0),COALESCE(bd.po_no, 0),COALESCE(bd.country_id, 0), COALESCE(bd.crl_id, b.mr_material_color_id, 0),
                     COALESCE(bd.size_id, 0),COALESCE(bd.size_name, 0)) as booking_key'),
                )
                ->leftJoin('mr_booking_details as bd', 'b.id', '=', 'bd.booking_id')
                ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                ->whereIn('b.id', $bookingIds)
                ->get()
                ->groupBy('bom_id')->map(function($q){
                    return $q->groupBy('booking_key')->map(function($b){
                        return $b->sum('booked_qty');
                    })->toArray();
                }); 
            if(array_intersect($getItemNames, ['Zipper','Hidden Zipper','Drawcord','Draw Cord'])) {
                $zipperOldBooking = DB::table('mr_booking as b')
                    ->select(
                        'b.mr_order_bom_costing_booking_id as bom_id',
                        DB::raw('bd.booking_qty as booked_qty'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.clr_id, 0),COALESCE(bd.tape_id,0), COALESCE(bd.size_length, 0)) as booking_key'),
                    )
                    ->join('mr_booking_size_details as bd', 'b.id', '=', 'bd.booking_id')
                    ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                    ->whereIn('b.id', $bookingIds)
                    ->get();
                $zipperNewBooking = DB::table('mr_booking as b')
                    ->select(
                        'b.mr_order_bom_costing_booking_id as bom_id',
                        DB::raw('bd.qty as booked_qty'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.clr_id, 0),COALESCE(bd.tape_id,0), COALESCE(bd.size_length, 0)) as booking_key'),
                    )
                    ->join('mr_booking_details as bd', 'b.id', '=', 'bd.booking_id')
                    ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                    ->whereIn('b.id', $bookingIds)
                    ->get();
                $this->zipperPreviousBookingData = collect($zipperOldBooking)->merge($zipperNewBooking)->groupBy('bom_id')->map(function($q){
                    return $q->groupBy('booking_key')->map(function($b){
                        return $b->sum('booked_qty');
                    })->toArray();
                }); 
            }
        }
        $mainFabOrderIds = collect($this->booking_items)->whereIn('sub_category_name', ['Main Fabric', 'Shell Fabric'])->pluck('order_id')->unique();

        if(count($mainFabOrderIds) > 0){
            $this->orderLiabilityQty = DB::table('mr_order_ref_liability')
                ->select('order_id', DB::raw('SUM(qty) as liability_qty'))
                ->whereIn('order_id', $mainFabOrderIds)
                ->groupBy('order_id')
                ->pluck('liability_qty', 'order_id');
        }
    }

    private function bookingPOColorData(){
        $orderIds = collect($this->booking_items)->pluck('order_id')->unique();
        $styleIds = collect($this->booking_items)->pluck('stl_id')->unique();

        $purchaseOrder = DB::table('mr_purchase_order as po')
            ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
            ->join('mr_material_color as clr','po.clr_id','clr.clr_id')
            ->selectRaw("po.mr_order_entry_order_id as order_id,po.po_id,po.po_no,cnt.cnt_id,cnt.cnt_name,po.po_qty,po.remarks,
            clr.clr_id,clr.clr_name,clr.clr_addt_name,CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,clr.tape_clr_id,
            CONCAT_WS('_',po.po_no,clr.clr_name)  as po_no_clr_name,
            CONCAT_WS('_',po.po_id,clr.clr_name)  as po_id_clr_name,
            CONCAT_WS('_',clr.clr_name,po.po_no)  as clr_name_po_no,
            CONCAT_WS('_',clr.clr_name,po.po_id)  as clr_name_po_id,
            CONCAT_WS('_',po.po_id,clr.clr_id)  as po_id_clr_id,
            CONCAT_WS('_',po.po_no,clr.clr_id)  as po_no_clr_id,
            CONCAT_WS('_',clr.clr_id,po.po_id)  as clr_id_po_id,
            CONCAT_WS('_',clr.clr_id,po.po_no)  as clr_id_po_no,
            CONCAT_WS('_',po.po_id,cnt.cnt_id)  as po_id_cnt_id,
            CONCAT_WS('_',po.po_no,cnt.cnt_id)  as po_no_cnt_id,
            CONCAT_WS('_',cnt.cnt_name,clr.clr_name)  as cnt_name_clr_name,
            CONCAT_WS('_',clr.clr_name,cnt.cnt_name)  as clr_name_cnt_name,

            CONCAT_WS('_',cnt.cnt_name,po.po_no)  as cnt_name_po_no,
            CONCAT_WS('_',po.po_no,cnt.cnt_name)  as po_no_cnt_name,

            CONCAT_WS('_',cnt.cnt_name,po.po_id)  as cnt_name_po_id,
            CONCAT_WS('_',po.po_id,cnt.cnt_name)  as po_id_cnt_name,
            
            CONCAT_WS('_', po.po_no, cnt.cnt_name, clr.clr_name)  AS po_no_cnt_name_clr_name,
            CONCAT_WS('_', po.po_no, clr.clr_name, cnt.cnt_name)  AS po_no_clr_name_cnt_name,

            CONCAT_WS('_', cnt.cnt_name, po.po_no, clr.clr_name)  AS cnt_name_po_no_clr_name,
            CONCAT_WS('_', cnt.cnt_name, clr.clr_name, po.po_no)  AS cnt_name_clr_name_po_no,

            CONCAT_WS('_', clr.clr_name, po.po_no, cnt.cnt_name)  AS clr_name_po_no_cnt_name,
            CONCAT_WS('_', clr.clr_name, cnt.cnt_name, po.po_no)  AS clr_name_cnt_name_po_no,

            CONCAT_WS('_', po.po_id, cnt.cnt_name, clr.clr_name)  AS po_id_cnt_name_clr_name,
            CONCAT_WS('_', po.po_id, clr.clr_name, cnt.cnt_name)  AS po_id_clr_name_cnt_name,

            CONCAT_WS('_', cnt.cnt_name, po.po_id, clr.clr_name)  AS cnt_name_po_id_clr_name,
            CONCAT_WS('_', cnt.cnt_name, clr.clr_name, po.po_id)  AS cnt_name_clr_name_po_id,

            CONCAT_WS('_', clr.clr_name, po.po_id, cnt.cnt_name)  AS clr_name_po_id_cnt_name,
            CONCAT_WS('_', clr.clr_name, cnt.cnt_name, po.po_id)  AS clr_name_cnt_name_po_id

            ")
            ->whereIn('po.mr_order_entry_order_id', $orderIds)
            ->where('po.po_qty', '>', 0)
            ->get();
        $clrIds = collect($purchaseOrder)->pluck('clr_id')->unique()->toArray();
        $getPoIds = collect($purchaseOrder)->pluck('po_id')->unique()->toArray();
        $this->orderWisePOData = collect($purchaseOrder)->groupBy('order_id', true)->toArray();
        $this->poWiseSizeData = DB::table('mr_po_size_qty as psq')
            ->join('mr_product_size as s','psq.mr_product_size_id','s.id')
            ->select('psq.po_id', 'psq.mr_product_size_id as size_id','s.mr_product_pallete_name as size_name', 'psq.qty as size_qty')
            ->whereIn('psq.po_id', $getPoIds)
            ->where("psq.qty", '>', 0)
            ->get();

        $this->styleWiseColorData = DB::table('mr_style_color as sc')
         ->join('mr_material_color as clr','sc.clr_id','clr.clr_id')
        ->whereIn('sc.stl_id',$styleIds)
        ->selectRaw("sc.stl_id,sc.clr_id,clr.clr_name,clr.clr_addt_name,
        CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,'0' as po_qty,null as po_no,null as po_id,null as cnt_id,null as cnt_name")
        ->get();
       
        $this->clrIds = array_unique(array_merge($clrIds,collect($this->styleWiseColorData)->pluck('clr_id')->unique()->toArray()));

        $this->styleWiseColorData = collect($this->styleWiseColorData)->groupBy('stl_id')->toArray();
        $this->styleWiseSizeData = DB::table('mr_stl_size_group as sg')
        ->join('mr_product_size as s','sg.mr_product_size_group_id','s.mr_product_size_group_id')
        ->whereIn('sg.mr_style_stl_id',$styleIds)
        ->selectRaw("sg.mr_style_stl_id,s.id as size_id,s.mr_product_pallete_name as size_name,'0' as size_qty,null as po_id")
        ->get()
        ->groupBy('mr_style_stl_id')->toArray();
    }

    private function bookingLibraryData(){
        $itemIds          = collect($this->booking_items)->pluck('mr_cat_item_id')->unique()->toArray();
        $this->uoms       = DB::table('uom')->selectRaw("id,measurement_name as name")->get()->keyBy('name')->toArray();
        // $this->articles   = $this->getArticles($this->supplier_id);
        $this->buyer_items = $this->getBuyerItems($this->buyer_id);

        if(!empty(array_intersect($itemIds,[26,189,586,636])))
        {
            $this->tape_colors            = DB::table('mr_tape_color')->select('id', 'tape_color as name')->where('supplier_id', $this->supplier_id)->whereNull('deleted_at')->whereNotNull('tape_color')->get();
            $this->article_measurements   = DB::table('mr_zipper_article_size')->select('id', 'standard_size','standard_price','increment_price','mr_article_id')->whereNull('deleted_at')->get()->keyBy('mr_article_id');
        }
        if(!empty(array_intersect($itemIds,[38,167,632])))
        {
            $this->shades   = DB::table('mr_supplier_shades')->select('id', 'shade_name as name')->where('supplier_id', $this->supplier_id)->whereNull('deleted_at')->whereNotNull('shade_name')->get();
            $this->brands   = DB::table('mr_thread_brand')->select('id', 'name')->whereNull('deleted_at')->whereNotNull('name')->get();
            $this->texes    = DB::table('mr_tex_count')->select('id', 'tex_name as name','length','price','dcore_price','tex_type',DB::raw("CONCAT(tex_name,' (',length,'M)', '[', tex_type,']') as tex_length"))
                                ->where('supplier_id', $this->supplier_id)
                                ->where('b_id', $this->buyer_id)
                                ->whereNull('deleted_at')
                                ->whereNotNull('tex_name')
                                ->get();

             if($this->thread_library_type == 1)
            {
                $this->color_shades_library = DB::table('thread_tex_consumption_master as bd')
                    ->select('bd.id','bd.clr_id', 'bd.shade_id', 'bd.type', 'bd.remarks', 'ss.shade_name',
                    DB::raw("CONCAT_WS('_',bd.clr_id,bd.type) as clr_type"),
                    DB::raw("CONCAT_WS('_',bd.shade_id,bd.remarks) as shade_remarks")
                    )
                    ->leftJoin('mr_supplier_shades as ss', 'bd.shade_id', 'ss.id')
                    ->whereIn('bd.clr_id', $this->clrIds)
                    ->where('ss.supplier_id', $this->supplier_id)
                    ->whereNull('bd.deleted_at')
                    ->orderBy('bd.id', 'asc')
                    ->get();
                $color_shades_texes = [];
                if(!collect($this->color_shades_library)->isEmpty())
                {
                    $color_shades_texes = DB::table('thread_tex_consumption_child')
                    ->select('t_t_c_master_id', 'tex_id', 'consumption as unit_consumption', 'brand_id as brand')
                    ->whereIn('t_t_c_master_id', collect($this->color_shades_library)->pluck('id')->toArray())
                    ->whereNull('deleted_at')
                    ->get()
                    ->groupBy('t_t_c_master_id');
                }
              
                $this->color_shades_library = collect($this->color_shades_library)->map(function($q) use ($color_shades_texes){
                    $q->texes = $color_shades_texes[$q->id] ?? [];
                    return $q;
                })->groupBy('clr_type');//group clr_type is (color id '_' 1=common/2=additional type)
            }elseif($this->thread_library_type == 3){
                $stl_ids = collect($this->booking_items)->pluck('stl_id')->unique()->toArray();
                $this->style_thread_library = DB::table('thread_style_wise_suppliers as tsws')
                    ->join('thread_supplier_wise_colors as tswc','tsws.id','tswc.tsws_id')
                    ->whereIn('tsws.stl_id',$stl_ids)
                    ->where('tsws.supplier_id',$this->supplier_id)
                    ->selectRaw("tsws.stl_id,tsws.supplier_id,tswc.clr_id,tswc.color_data,CONCAT_WS('_',tsws.stl_id,tsws.supplier_id,tswc.clr_id) as group_key")
                    ->get()->groupBy('group_key')->map(function($q){
                        return json_decode($q->first()->color_data);
                    });
            }
        }
    }

    private function threadBookingData($item){
        $data = [
            'status' => 'success',
            'values' => [],
            'message' => [],
            'group_key' => 'clr_name'
        ];
        $color_data = collect($this->orderWisePOData[$item['order_id']] ?? [])->groupBy($data['group_key']);
        if ($color_data->isEmpty()) {
            $color_data = collect($this->styleWiseColorData[$item['stl_id']] ?? [])->groupBy($data['group_key']);
            if ($color_data->isEmpty()) {
                return [
                    'status' => 'error',
                    'values' => [],
                    'message' => ['No color data found for Order No. '.$item['order_code']],
                    'group_key' => $data['group_key']
                ];
            }
        }
        $tex_type = $item['thread_brand'] == 'D-CORE' ? 'D-CORE' : 'Thread';
        $texes = collect($this->texes)->where('tex_type', $tex_type)->values()->keyBy('id');

        // helper to build tex row
        $buildTex = function ($t, $garments_qty) use ($item, $texes) {
            $tex = (object)[];
            $info = $texes[$t->tex_id] ?? null;

            $tex->brand            = (int) ($t->brand ?? ($t->brand_id ?? null));
            $tex->tex_id           = (int)$t->tex_id;
            $tex->length           = $info->length ?? null;
            $tex->unit_consumption = $t->unit_consumption ?? ($t->net_consumption ?? 0);
            $tex->stitch_position  = $t->stitch_position ?? null;
            $bk_qty = ($tex->length > 0) ? ($garments_qty * $tex->unit_consumption) / $tex->length : 0;
            $reqQty = ($bk_qty <= 0) ? 0 : (($bk_qty < 1) ? 1 : round($bk_qty));
            $price = $item['mr_cat_item_id'] == 632 ? ($info->dcore_price ?? 0) : ($info->price ?? 0);
            $tex->percentage        = null;
            $tex->required_qty      = $reqQty;
            $tex->booked_qty        = null;
            $tex->booking_qty       = $reqQty;
            $tex->extra_qty         = null;
            $tex->price             = $price;
            $tex->total_value       = number_format($reqQty * $price, 2, '.', '');
            $tex->stock_data        = [];
            $tex->stock_qty         = 0;
            $tex->stock_booking_qty = 0;
            $tex->remarks           = null;
            return $tex;
        };

        // helper to build shade block
        $buildShadeBlock = function ($shadeList, $garments_qty) use ($buildTex) {
            if (empty($shadeList)) {
                return [(object)[
                    'shade_id' => null,
                    'remarks'  => null,
                    'texes'    => [$this->tex_template()]
                ]];
            }

            return collect($shadeList)->map(function ($s) use ($garments_qty, $buildTex) {
                return (object)[
                    'shade_id' => (int) $s->shade_id,
                    'remarks'  => $s->remarks ?? null,
                    'texes'    => collect($s->texes)->map(
                        fn($t) => $buildTex($t, $garments_qty)
                    )->values()
                ];
            })->values()->toArray();
        };

        $data['values'] = $color_data->map(function ($clr) use ($item, $texes, $buildShadeBlock) {
            $clr_info = $clr->first();
            $garments_qty = $clr->sum('po_qty');
            $po_no = implode(',', $clr->pluck('po_no')->unique()->toArray());
            $clr_data = [
                'po_id'          => $clr_info->po_id,
                'po_no'          => $clr_info->po_no,
                'clr_id'         => $clr_info->clr_id,
                'clr_name'       => $clr_info->clr_name,
                'clr_addt_name'  => $clr_info->clr_addt_name,
                'color_text'     => $clr_info->color_text,
                'po_text'        => $po_no,
                'garments_qty'   => $garments_qty,
                'unit_consumption' => $item['unit_consumption'],
                'unit_price'     => $item['unit_price'],
                'total_price'    => $item['total_price'],
                'checked'        => true,
                'error_msg'      => null
            ];

            $shades = [];
            $additional_shades = [];

            if ($this->thread_library_type == 1) {

                $common = $this->color_shades_library[$clr_info->clr_id.'_1'] ?? [];
                $extra  = $this->color_shades_library[$clr_info->clr_id.'_2'] ?? [];

                $shades = $buildShadeBlock($common, $garments_qty);
                $additional_shades = $buildShadeBlock($extra, $garments_qty);

            } elseif ($this->thread_library_type == 3) {

                $libKey = implode('_', [$item['stl_id'], $this->supplier_id, $clr_info->clr_id]);
                $library = $this->style_thread_library[$libKey] ?? [];
                if(empty($library))
                {
                    $clr_data['error_msg'] = "IE Library data not found!";
                }
                $shades = $buildShadeBlock($library, $garments_qty);
                $additional_shades[] = (object)[
                    'shade_id' => null,
                    'remarks'  => null,
                    'texes'    => [$this->tex_template()]
                ];
            } else {
                $shades[] = (object)[
                    'shade_id' => null,
                    'remarks'  => null,
                    'texes'    => [$this->tex_template()]
                ];
                $additional_shades[] = (object)[
                    'shade_id' => null,
                    'remarks'  => null,
                    'texes'    => [$this->tex_template()]
                ];
            }

            $flatTex = collect($shades)->flatMap(fn($q) => $q->texes);

            $clr_data['shades']          = $shades;
            $clr_data['additional_shades'] = $additional_shades;
            $clr_data['required_qty']    = $flatTex->sum('required_qty');
            $clr_data['booked_qty']      = null;
            $clr_data['booking_qty']     = $clr_data['required_qty'];
            $clr_data['booking_value']   = $flatTex->sum('total_value');
            $clr_data['expand']          = true;
            $clr_data['po_info']         = $clr->pluck('po_no','po_id')->unique()->toArray();
            $clr_data['clr_info']        = $clr->pluck('clr_name','clr_id')->unique()->toArray();

            return (Object) $clr_data;

        })->values();
        return $data;
    }

    private function tex_template(){
        $tex                      = (Object)[];
        $tex->brand               = null;
        $tex->tex_id              = null;
        $tex->length              = null;
        $tex->unit_consumption    = null;
        $tex->stitch_position     = null;
        $tex->percentage          = null;
        $tex->required_qty        = null;
        $tex->booked_qty          = null;
        $tex->booking_qty         = null;
        $tex->extra_qty           = null;
        $tex->price               = null;
        $tex->total_value         = null;
        $tex->stock_data          = [];
        $tex->stock_qty           = 0;
        $tex->stock_booking_qty   = 0;
        $tex->remarks             = null;
        return $tex;
    }

    private function zipperBookingData($item){
        $data = ['status' => 'success', 'values' => [],'message' => [],'group_key' => ''];
        $data['group_key'] = 'clr_name';
        $stl_ids = collect($this->booking_items)->pluck('stl_id')->unique()->toArray();
        $stl_product_name = collect($this->booking_items)->pluck('stl_product_name')->unique()->toArray();
        $this->size_measurements = DB::table('mr_size_measurements')
        ->whereNull('deleted_at')
        ->where(function($q) use ($stl_ids, $stl_product_name) {
            $q->whereIn('style_id', $stl_ids)
              ->orWhereIn('style_reference', $stl_product_name)
              ->orWhere('supplier_id', $this->supplier_id);
        })
        ->orderByDesc('id')
        ->get();

        $poData = collect($this->orderWisePOData[$item['order_id']] ?? []);
        
        if(count($poData) == 0)
        {
            $data['status'] = 'error';
            $data['message'][] = 'No PO Data found for Order No. '.$item['order_code'];
            return $data;
        }
        $poData = $poData->groupBy($data['group_key'])->map(function($clr) use ($item) {
            $po_clr_data                        = [];
            $po_no                              = implode(',',$clr->pluck('po_no')->unique()->toArray());
            $clr_info                           = $clr->first();
            $po_clr_data['po_id']               = $clr_info->po_id;
            $po_clr_data['po_no']               = $clr_info->po_no;
            $po_clr_data['clr_id']              = $clr_info->clr_id;
            $po_clr_data['clr_name']            = $clr_info->clr_name;
            $po_clr_data['clr_addt_name']       = $clr_info->clr_addt_name;
            $po_clr_data['tape_id']             = $this->buyer_id == 68 ? $clr_info->tape_clr_id : null;
            $po_clr_data['color_text']          = $po_no.' | '.$clr_info->color_text;
            $po_clr_data['garments_qty']        = $clr->sum('po_qty');
            $po_clr_data['unit_consumption']    = $item['unit_consumption'];
            $po_clr_data['global_consumption']  = $item['unit_consumption'];
            $sizes                              = collect($this->poWiseSizeData)->whereIn('po_id',collect($clr)->pluck('po_id')->all()) ?? collect([]);
            $po_clr_data['sizes']               = $this->sizeGroupingData($item, $sizes);
            $po_clr_data['unit_price']          = $item['unit_price'];
            $po_clr_data['global_price']        = $item['unit_price'];
            $po_clr_data['total_price']         = $item['total_price'];
            $po_clr_data['price_variation']     = number_format($item['unit_price'] - $item['total_price'], 4, '.', '');
            $po_clr_data['percentage']          = null;
            $po_clr_data['extra_qty']           = null;
            $po_clr_data['required_qty']        = collect( $po_clr_data['sizes'])->sum('required_qty');
            $po_clr_data['booked_qty']          = collect( $po_clr_data['sizes'])->sum('booked_qty');
            $po_clr_data['booking_qty']         = collect( $po_clr_data['sizes'])->sum('booking_qty');
            $po_clr_data['global_booking_qty']  = $po_clr_data['booking_qty'];
            $po_clr_data['booking_value']       = round (collect( $po_clr_data['sizes'])->sum('booking_value'),2);
            $po_clr_data['required_value']      = $po_clr_data['booking_value'];
            $po_clr_data['expand']              = true;
            $po_clr_data['po_info']             = collect($clr)->pluck('po_no','po_id')->unique()->values()->toArray();
            $po_clr_data['clr_info']            = collect($clr)->pluck('clr_name','clr_id')->unique()->values()->toArray();
            return $po_clr_data;
        })->values()->toArray();
        $data['values'] = $poData;
        return $data;
    }

    private function sizeGroupingData($item, $data, $group_data = []){

        $style_reference = $item['stl_product_name'];
        $style_no = $item['stl_no'];
        $size_list = $data->groupBy('size_name', true)->map(function($q,$k) use ($item, $style_reference,$style_no,$group_data) {
            $size_data = (object)[];
            $size_info = $q->first();
            $size_data->size_name = $k;
            $size_data->size_length = null;
            $size_data->length = null;
            $size_data->po_id = $size_info->po_id;
            $size_data->size_id = $size_info->size_id;
            if($item['zipper_type'] == 0)
            {
                $size = preg_split("/(\/| \?|=|X|x|-)/", $k)[0];
                $check_size = preg_split("/(\/| \?|=|X|x|-)/", $k);
                $check_size_integer = end($check_size);

                if (!is_numeric($check_size_integer)) {
                    $size = $k;
                }
            }else{
                $size = $k;
            }
            if($style_reference)
            {
                $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('style_reference',$style_no )->where('size', $size)->first() : '';
                if (!$measurement) {
                    $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('style_reference',$style_reference )->where('size', $size)->first() : '';
                }
                if (!$measurement) {
                    $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('style_id', $item['stl_id'])->where('size', $size)->first() : '';
                }
                if (!$measurement) {
                    $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('supplier_id', $this->supplier_id)->where('size', $size)->first() : '';
                }
                if ($item['item'] == 'Hidden Zipper') {
                    $size_data->size_length = $measurement ? $measurement->additional_measurement : $size;
                    $size_data->length = $measurement ? $measurement->additional_measurement : '';
                } elseif ($item['item'] == 'Drawcord') {
                    $size_data->size_length = $measurement ? $measurement->drawcord_measurement : $size;
                    $size_data->length = $measurement ? $measurement->drawcord_measurement : '';
                } else {
                    $size_data->size_length = $measurement ? $measurement->measurement : $size;
                    $size_data->length = $measurement ? $measurement->measurement : '';
                }
            }else{
                $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('style_id', $item['stl_id'])->where('size', $size)->first() : '';

                if (!$measurement) {
                    $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('supplier_id', $this->supplier_id)->where('size', $size)->first() : '';
                }

                if ($item['item'] == 'Hidden Zipper') {
                    $size_data->size_length = $measurement ? $measurement->additional_measurement : $size;
                    $size_data->length = $measurement ? $measurement->additional_measurement : '';
                } elseif ($item['item'] == 'Drawcord') {
                    $size_data->size_length = $measurement ? $measurement->drawcord_measurement : $size;
                    $size_data->length = $measurement ? $measurement->drawcord_measurement : '';
                } else {
                    $size_data->size_length = $measurement ? $measurement->measurement : $size;
                    $size_data->length = $measurement ? $measurement->measurement : '';
                }
            }

            $size_data->garments_qty = collect($q)->sum('size_qty');
            $size_data->unit_consumption = $item['unit_consumption'];
            $size_data->consumption = $item['consumption'];
            // $size_data->extra_qty = $item['extra_qty'];
            $size_data->unit_price = $item['unit_price'];
            $size_data->total_price = $item['total_price'];
            $size_data->price_variation = number_format($item['unit_price'] - $item['total_price'], 4, '.', '');
            $size_data->extra_qty          = null;
            if($item['zipper_type'] == 1)
            {
                $size_data->mr_product_size_name = $size_data->size_name;
                $size_data->mr_product_size_qty = collect($q)->sum('size_qty');
                $size_data->unit_consumption = $size_data->garments_qty > 100 ? $size_data->unit_consumption : $size_data->consumption;
                $size_data->booked_qty = 0;
                if ($size_data->garments_qty > 100) {
                    $size_data->required_qty = (int)ceil($size_data->garments_qty * $size_data->unit_consumption);
                } elseif ($size_data->garments_qty >= 1 && $size_data->garments_qty <= 30) {
                    $size_data->required_qty = (int)ceil($size_data->garments_qty + 3);
                    $size_data->extra_qty = 3;
                } elseif ($size_data->garments_qty > 30 && $size_data->garments_qty <= 100) {
                    $size_data->required_qty = (int)ceil($size_data->garments_qty + 5);
                    $size_data->extra_qty = 5;
                }else{
                    $size_data->required_qty = (int)ceil($size_data->garments_qty);
                }

                $size_data->booked_qty = 0;
                $size_data->booking_qty = $size_data->required_qty;
                $size_data->booking_max_qty = $size_data->required_qty;
                $size_data->booking_value = number_format((float)$size_data->booking_qty * $size_data->unit_price, 2, '.', '');
                $size_data->required_value = $size_data->booking_value;
                $size_data->teeth_color = '';
                $size_data->teeth_color_reference = '';
                $size_data->puller_color = '';
                $size_data->puller_color_reference = '';
            }elseif ($item['zipper_type'] == 2) {
                $size_data->required_qty = $size_data->unit_consumption * $size_data->garments_qty;
                
                if($item['costing_uom'] === 'Gross'){
                    $size_data->required_qty = round($size_data->required_qty/144, 2);
                }elseif($item['costing_uom'] === 'Dozen'){
                    $size_data->required_qty = round($size_data->required_qty/12, 2);
                }elseif($this->buyer_id === 68 && $item['costing_uom'] === 'Yard'){
                    $size_data->required_qty = floor($size_data->required_qty);
                }else{
                    $size_data->required_qty = round($size_data->required_qty);
                }
                if(isset($this->buyer_items[$item['bom_id']]))
                {
                    foreach ($this->buyer_items[$item['bom_id']] as $el) {
                        $toQty = $el->to_qty !== null ? $el->to_qty : 100000;
                        if ($size_data->required_qty >= $el->form_qty && $size_data->required_qty <= $toQty) {
                            $size_data->required_qty = (float)$size_data->required_qty + (float)$el->extra_qty;
                            $size_data->extra_qty = (float)$el->extra_qty;
                            break;
                        }
                    }
                }
                $size_data->booked_qty = 0;
               
                if(isset($this->otherItemsPreviousBookingData[$item['bom_id']]))
                {
                    $booking_keys = [
                        ($group_data['po_id'] ?? 0),
                        ($item['zipper_type'] == 2 ? 0 : ($group_data['po_no'] ?? 0)),
                        ($group_data['cnt_id'] ?? 0),
                        ($group_data['clr_id'] ?? 0),
                        ($size_data->size_id ?? 0),
                        ($size_data->size_length ?? 0),
                    ];
                    $booking_key = implode('-', $booking_keys);
                    //  dd($this->otherItemsPreviousBookingData,$booking_key);
                    $size_data->booked_qty = $this->otherItemsPreviousBookingData[$item['bom_id']][$booking_key] ?? 0;
                }

                $size_data->booking_qty = max($size_data->required_qty - $size_data->booked_qty,0);
                $size_data->required_value = number_format($size_data->required_qty * $size_data->unit_price, 2, '.', '');
                $size_data->booking_value = number_format($size_data->booking_qty * $size_data->unit_price, 2, '.', '');
            }
            $size_data->percentage          = null;
            
            return $size_data;
        })->sortBy('size_name');

        if(in_array($item['zipper_type'], [1, 2]))
        {
            return collect($size_list)->values();
        }else{
            $size_group = collect($size_list)->groupBy('size_length')->map(function ($s) use ($item) {
                $sg = (object)[];
                $size_name = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name)[0];
                $check_size = preg_split("/(\/| \?|=|X|x|-)/", $s[0]->size_name);
                $check_size_integer = end($check_size);
                if (!is_numeric($check_size_integer)) {
                    $size_name = $s[0]->size_name;
                }
                $sg->size_name = $size_name;
                $sg->size_length = $s[0]->length;
                $sg->po_id = $s[0]->po_id;
                $sg->mr_product_size_name = rtrim(implode(',', collect($s)->pluck('size_name')->all()), ',');
                $sg->mr_product_size_id = rtrim(implode(',', collect($s)->pluck('mr_product_size_id')->all()), ',');
                $sg->mr_product_size_qty = rtrim(implode(',', collect($s)->pluck('qty')->all()), ',');
                $sg->garments_qty = collect($s)->sum('garments_qty');
                $sg->unit_consumption =$s[0]->unit_consumption;
                // $sg->extra_qty = $s[0]->extra_qty;
                $sg->unit_price = $s[0]->unit_price;
                $sg->total_price = $s[0]->total_price;
                $sg->price_variation = number_format($sg->unit_price - $sg->total_price, 4, '.', '');
                $sg->booked_qty = 0;
                $sg->required_qty = round($sg->garments_qty * $sg->unit_consumption);
                $sg->extra_qty          = null;
                if(!in_array($item['mr_cat_item_id'],[26,189,586,636])){
                    if($item['costing_uom'] === 'Gross'){
                        $sg->required_qty = round($sg->required_qty/144, 2);
                    }elseif($item['costing_uom'] === 'Dozen'){
                        $sg->required_qty = round($sg->required_qty/12, 2);
                    }elseif($this->buyer_id === 68 && $item['costing_uom'] === 'Yard'){
                        $sg->required_qty = floor($sg->required_qty);
                    }else{
                        $sg->required_qty = round($sg->required_qty);
                    }
                    if(isset($this->buyer_items[$item['bom_id']]))
                    {
                        foreach ($this->buyer_items[$item['bom_id']] as $el) {
                            $toQty = $el->to_qty !== null ? $el->to_qty : 100000;
                            if ($sg->required_qty >= $el->form_qty && $sg->required_qty <= $toQty) {
                                $sg->required_qty = (float)$sg->required_qty + (float)$el->extra_qty;
                                $sg->extra_qty = (float)$el->extra_qty;
                                break;
                            }
                        }
                    }
                 
                    if(isset($this->otherItemsPreviousBookingData[$item['bom_id']]))
                    {
                        $booking_keys = [
                            ($group_data['po_id'] ?? 0),
                            ($group_data['po_no'] ?? 0),
                            ($group_data['cnt_id'] ?? 0),
                            ($group_data['clr_id'] ?? 0),
                            0,
                            ($sg->size_length ?? 0),
                        ];
                        $booking_key = implode('-', $booking_keys);
                        $sg->booked_qty = $this->otherItemsPreviousBookingData[$item['bom_id']][$booking_key] ?? 0;
                    }
                }
                $sg->booking_qty = max($sg->required_qty - $sg->booked_qty, 0);
                $sg->percentage          = null;
                
                $sg->booking_value = number_format((float)$sg->booking_qty * $sg->unit_price, 2, '.', '');
                $sg->required_value = number_format((float)$sg->required_qty * $sg->unit_price, 2, '.', '');
                $sg->teeth_color = '';
                $sg->teeth_color_reference = '';
                $sg->puller_color = '';
                $sg->puller_color_reference = '';
                return $sg;
            })->filter()->sortBy('size_length')->values();
            return $size_group;
        }
        // dd($size_list);
        // if($item[''])
    }

    private function otherItemsBookingData($item, $fabricStock){
        $data = ['status' => 'success', 'values' => [],'message' => [],'group_key' => '','layers' => 1];
        $dependsOn = explode(',',$item['depends_on']);
        // dd($dependsOn);
        if($dependsOn[0] == '0')
        {
            $data['group_key'] = 'none';
            $data['columns'] = ['clr_name' => 'Color'];
            $data['values'][] = $this->default_booking_data($item);
        }elseif ($dependsOn[0] == 9) {
            $data['group_key'] = 'custom';
            $data['values'][] = $this->custom_booking_data(); 
        }else{

            $group =  [];
            foreach ($dependsOn as $value) {
                if (isset(self::DEPENDS_ON[$value])) {
                    $group = array_merge($group, self::DEPENDS_ON[$value]);
                }
            }
            $data['group_key'] = implode('_',$group);
            $po_data_required_keys = ['po_no','po_id','cnt_name','cnt_id'];
            $poData = collect($this->orderWisePOData[$item['order_id']] ?? []); 
            if (array_intersect($po_data_required_keys, $group)) {
                if($poData->isEmpty()) {
                    $data['status'] = 'error';
                    $data['message'][] = 'No PO data found for order : ' . $item['order_code'] . ' and item : ' . $item['item'];
                    return $data;
                }
            }
        
            if(count($group) > 1)
            {
                if(in_array(end($group),['size_name','size_length']))
                {
                    $first_layer_group_key = implode('_',array_slice($group,0,-1));
                    $second_layer_group_key = end($group);
                    $data['layers'] = 2;
                    $data['columns'] = array_intersect_key(
                        self::COLUMN_NAME,
                        array_flip($group)
                    );
                    if($poData->isNotEmpty()) {
                        $sizeData = collect($this->poWiseSizeData)->whereIn('po_id',collect($poData)->pluck('po_id')->all()) ?? collect([]);
                        $data['values'] = $this->double_layer_booking_data($first_layer_group_key,$second_layer_group_key,$item, $poData,$sizeData);
                        return $data;
                    }
                    $styleData = collect($this->styleWiseColorData[$item['stl_id']] ?? []);
                    if($styleData->isNotEmpty()) {
                        $sizeData = collect($this->styleWiseSizeData[$item['stl_id']] ?? []);
                        $data['values'] = $this->double_layer_booking_data($first_layer_group_key,$second_layer_group_key, $item, $styleData,$sizeData);
                        return $data;
                    }

                }else{
                    $data['columns'] = array_intersect_key(
                        self::COLUMN_NAME,
                        array_flip($group)
                    );
                   if($poData->isNotEmpty()) {
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $poData);
                        return $data;
                    }
                    $styleData = collect($this->styleWiseColorData[$item['stl_id']] ?? []);
                    if($styleData->isNotEmpty()) {
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $styleData);
                        return $data;
                    }
                }
            }else{
                $data['columns'] = array_intersect_key(
                    self::COLUMN_NAME,
                    array_flip($group)
                );
                if (array_intersect(['size_name'], $group)) { //Size Name based grouping
                    if($poData->isNotEmpty()) {
                        $sizeData = collect($this->poWiseSizeData)->whereIn('po_id',collect($poData)->pluck('po_id')->all()) ?? collect([]);
                        
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $sizeData);
                        return $data;
                    }
                    $sizeData = collect($this->styleWiseSizeData[$item['stl_id']] ?? []);
                    if($sizeData->isNotEmpty()) {
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $sizeData);
                        return $data;
                    }
                }elseif (array_intersect(['size_length'], $group)) {//Size Length based grouping
                    $item['zipper_type'] = 0;
                    if($poData->isNotEmpty()) {
                        $sizeData = collect($this->poWiseSizeData)->whereIn('po_id',collect($poData)->pluck('po_id')->all()) ?? collect([]);
                        $data['values'] = $this->sizeGroupingData($item, $sizeData);
                        return $data;
                    }
                    $sizeData = collect($this->styleWiseSizeData[$item['stl_id']] ?? []);
                    if($sizeData->isNotEmpty()) {
                        $data['values'] = $this->sizeGroupingData($item, $sizeData);
                        return $data;
                    }
                }else{ //PO, Color, Country based grouping
                    if($poData->isNotEmpty()) {
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $poData, $fabricStock);
                        return $data;
                    }

                    $styleData = collect($this->styleWiseColorData[$item['stl_id']] ?? []);
                    if($styleData->isNotEmpty()) {
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $styleData, $fabricStock);
                        return $data;
                    }
                }
            }
            $data['status'] = 'error';
            $data['message'][] = 'No '.(implode(' & ',str_ireplace('_',' ',$group))).' data found for order : ' . $item['order_code'] . ' and item : ' . $item['item'];
            return $data;
        }
        return $data;
    }

    private function default_booking_data($item){
        if(isset($item['cad_consumption']) && $item['cad_consumption'] > 0) {
            $item['unit_consumption'] = number_format($item['cad_consumption'], 2,'.','');
        }
        $data                       = [];
        $data['clr_id']             = $item['costing_clr_id'] ?? null;
        $data['clr_name']           = $item['costing_clr_name'] ?? null;
        $data['color_text']         = $item['costing_clr_name'] ?? null;
        $data['garments_qty']       = $item['garments_qty'];
        $data['unit_consumption']   = $item['unit_consumption'];
        $data['unit_price']         = $item['unit_price'];
        $data['total_price']        = $item['total_price'];
        $data['price_variation']    = number_format($item['unit_price'] - $item['total_price'],4,'.','');
        $data['required_qty']       = $item['required_qty'];
        $data['extra_qty']          = null;
        if($item['costing_uom'] === 'Gross'){
                $data['required_qty'] = round($data['required_qty']/144, 2);
            }elseif($item['costing_uom'] === 'Dozen'){
                $data['required_qty'] = round($data['required_qty']/12, 2);
            }elseif($this->buyer_id === 68 && $item['costing_uom'] === 'Yard'){
                $data['required_qty'] = floor($data['required_qty']);
            }else{
                $data['required_qty'] = round($data['required_qty']);
            }
        if(isset($this->buyer_items[$item['bom_id']]))
        {
            foreach ($this->buyer_items[$item['bom_id']] as $el) {
                $toQty = $el->to_qty !== null ? $el->to_qty : 100000;
                if ($data['required_qty'] >= $el->form_qty && $data['required_qty'] <= $toQty) {
                    $data['required_qty'] = (float)$data['required_qty'] + (float)$el->extra_qty;
                    $data['extra_qty'] = (float)$el->extra_qty;
                    break;
                }
            }
        }
       
        $data['booked_qty'] =  0;
        if(isset($this->otherItemsPreviousBookingData[$item['bom_id']]))
        {
            $booking_keys = [
                ($item['po_id'] ?? 0),
                ($item['po_no'] ?? 0),
                ($item['cnt_id'] ?? 0),
                ($item['costing_clr_id'] ?? 0),
                ($item['size_id'] ?? 0),
                ($item['size_length'] ?? 0),
            ];
            $booking_key = implode('-', $booking_keys);
            $data['booked_qty'] = $this->otherItemsPreviousBookingData[$item['bom_id']][$booking_key] ?? 0;
        }

        $data['booking_qty']        = $data['required_qty'] - $data['booked_qty'];
        $data['booking_value']      = number_format($data['booking_qty'] * $data['unit_price'],2,'.','');
        $data['required_value']     = $data['booking_value'];
        $data['percentage']         = null;
  

        return $data;
    }

    private function custom_booking_data(){
        return [
            'po_id' => null,
            'cnt_id' => null,
            'clr_id' => null,
            'size_id' => null,
            'size_length' => null,
            'garments_qty' => null,
            'unit_consumption' => null,
            'unit_price' => null,
            'total_price' => null,
            'price_variation' => null,
            'required_qty' => null,
            'booked_qty' => null,
            'booking_qty' => null,
            'booking_value' => null,
            'required_value' => null,
            'percentage' => null,
            'extra_qty' => null,
        ];
    }

    private function single_layer_booking_data($groupKey, $item, $data, $fabricStock=[]){
        // dd($fabricStock, $groupKey, $item, $data);

        return $data->groupBy($groupKey)->map(function($grp) use ($groupKey,$item, $fabricStock) {
            if (!empty($item['cad_consumption']) && $item['cad_consumption'] > 0) {
                $item['unit_consumption'] = (float) number_format($item['cad_consumption'], 2, '.', '');
                if (!empty($item['cad_consumption_clr']) && !empty($grp_info->clr_id)) {

                    $clrKey = $grp_info->clr_id;
                    if (isset($item['cad_consumption_clr'][$clrKey])) {
                        $item['unit_consumption'] = (float) $item['cad_consumption_clr'][$clrKey];
                    }
                    elseif (
                        !empty($item['has_null_clr']) &&
                        isset($item['cad_consumption_clr']['null'])
                    ) {
                        $item['unit_consumption'] = (float) $item['cad_consumption_clr']['null'];
                    }
                }
            }
            
            $grp_data                     = [];
            $grp_info                     = $grp->first();
            $grp_data['po_id']            = $grp_info->po_id ?? null;
            $grp_data['po_no']            = $grp_info->po_no ?? null;
            $grp_data['cnt_id']           = $grp_info->cnt_id ?? null;
            $grp_data['cnt_name']         = $grp_info->cnt_name ?? null;
            $grp_data['clr_id']           = $grp_info->clr_id ?? null;
            $grp_data['mr_article_id']    = $item['mr_article_id'] ?? null;
            $grp_data['clr_name']         = $grp_info->clr_name ?? null;
            $grp_data['clr_addt_name']    = $grp_info->clr_addt_name ?? null;
            $grp_data['color_text']       = $grp_info->color_text ?? null;
            $grp_data['size_id']          = $grp_info->size_id ?? null;
            $grp_data['size_name']        = $grp_info->size_name ?? null;
            $grp_data['garments_qty']     = $groupKey == 'size_name' ? $grp->sum('size_qty') : $grp->sum('po_qty');
            $grp_data['unit_consumption'] = $item['unit_consumption'];
            $grp_data['unit_price']       = $item['unit_price'];
            $grp_data['total_price']      = $item['total_price'];
            $grp_data['price_variation']  = number_format($grp_data['unit_price'] - $grp_data['total_price'],4,'.','');
            $grp_data['required_qty']     = $grp_data['unit_consumption'] * $grp_data['garments_qty'];
            $grp_data['extra_qty']        = null;
            if($item['costing_uom'] === 'Gross'){
                $grp_data['required_qty'] = round($grp_data['required_qty']/144, 2);
            }elseif($item['costing_uom'] === 'Dozen'){
                $grp_data['required_qty'] = round($grp_data['required_qty']/12, 2);
            }elseif($this->buyer_id === 68 && $item['costing_uom'] === 'Yard'){
                $grp_data['required_qty'] = floor($grp_data['required_qty']);
            }else{
                $grp_data['required_qty'] = round($grp_data['required_qty']);
            }
            if(isset($this->buyer_items[$item['bom_id']]))
            {
                foreach ($this->buyer_items[$item['bom_id']] as $el) {
                    $toQty = $el->to_qty !== null ? $el->to_qty : 100000;
                    if ($grp_data['required_qty'] >= $el->form_qty && $grp_data['required_qty'] <= $toQty) {
                        $grp_data['required_qty'] = (float)$grp_data['required_qty'] + (float)$el->extra_qty;
                        $grp_data['extra_qty'] = (float)$el->extra_qty;
                        break;
                    }
                }
            }
            $grp_data['booked_qty'] =  0;
            if(isset($this->otherItemsPreviousBookingData[$item['bom_id']]))
            {
                $booking_keys = [
                    ($grp_data['po_id'] ?? 0),
                    ($grp_data['po_no'] ?? 0),
                    ($grp_data['cnt_id'] ?? 0),
                    ($grp_data['clr_id'] ?? 0),
                    ($grp_data['size_id'] ?? 0),
                    ($grp_data['size_length'] ?? 0),
                ];
                $booking_key = implode('-', $booking_keys);
                $grp_data['booked_qty'] = $this->otherItemsPreviousBookingData[$item['bom_id']][$booking_key] ?? 0;
            }
            $grp_data['booking_qty']      = max($grp_data['required_qty'] - $grp_data['booked_qty'],0);
            $grp_data['booking_value']    = round($grp_data['unit_price'] * $grp_data['booking_qty'],2);
            $grp_data['required_value']   = $grp_data['booking_value'];
            $grp_data['expand']           = true;
            $grp_data['percentage']       = null;
            // stock
            $clrArt = $grp_data['clr_id'].'-'.$grp_data['mr_article_id'];
            $adjustStock = $fabricStock[$grp_data['mr_article_id']]??[];
            $grp_data['adjustment_qty']   = $adjustStock->total_yds??'-';
            $grp_data['adjustment_yds']   = '-';
            $grp_data['adjustment_stock'] = $adjustStock->data??[];
            return $grp_data;
        })->values()->toArray();
    }

    private function double_layer_booking_data($firstGroupKey,$secondGroupKey,$item, $data, $sizeData){
        return $data->groupBy($firstGroupKey)->map(function($grp) use ($item, $sizeData, $secondGroupKey) {
            $group_data                         = [];
            $grp_info                           = $grp->first();
            $group_data['po_id']                = $grp_info->po_id ?? null;
            $group_data['po_no']                = $grp_info->po_no ?? null;
            $group_data['cnt_id']               = $grp_info->cnt_id ?? null;
            $group_data['cnt_name']             = $grp_info->cnt_name ?? null;
            $group_data['clr_id']               = $grp_info->clr_id ?? null;
            $group_data['clr_name']             = $grp_info->clr_name ?? null;
            $group_data['clr_addt_name']        = $grp_info->clr_addt_name ?? null;
            $group_data['color_text']           = $grp_info->color_text ?? null;
            $group_data['garments_qty']         = $grp->sum('po_qty');
            $group_data['unit_consumption']     = $item['unit_consumption'];
            $group_data['global_consumption']   = null;
            $item['zipper_type']                = $secondGroupKey == 'size_length' ? 0 : 2;
            $sizes                              = $grp_info->po_id ? collect($sizeData)->whereIn('po_id', $grp->pluck('po_id')->unique()->toArray()) : $sizeData;
            $group_data['sizes']                = $this->sizeGroupingData($item, $sizes, $group_data);
            $group_data['unit_price']           = $item['unit_price'];
            $group_data['global_price']         = null;
            $group_data['total_price']          = $item['total_price'];
            $group_data['price_variation']      = number_format($item['unit_price'] - $item['total_price'],4,'.','');
            $group_data['required_qty']         = collect($group_data['sizes'])->sum('required_qty');
            $group_data['booked_qty']           = collect($group_data['sizes'])->sum('booked_qty');
            $group_data['booking_qty']          = collect($group_data['sizes'])->sum('booking_qty');
            $group_data['global_booking_qty']   = null;
            $group_data['booking_value']        = number_format(collect( $group_data['sizes'])->sum('booking_value'),2,'.','');
            $group_data['required_value']       = $group_data['booking_value'];
            $group_data['expand']               = true;
            $group_data['percentage']           = null;
            $group_data['extra_qty']            = collect($group_data['sizes'])->sum('extra_qty');
            return $group_data;
        })->values()->toArray();
    }

    //Start :: Store Booking Data
    public function generateBookingNo(){
        $prefix = $this->unit_id.$this->buyer_id.date('ym');
        $lastInvoice = MrBookingMaster::where('mr_booking_id', 'like', $prefix . '%')
                        ->orderBy('mr_booking_id', 'desc')
                        ->first();
        if (! $lastInvoice) {
            $nextSeq = 1;
        } else {
            $suffix = substr($lastInvoice->mr_booking_id, strlen($prefix));
            $lastSeq = intval($suffix);
            $nextSeq = $lastSeq + 1;
        }
        $seqStr = str_pad((string)$nextSeq, 3, '0', STR_PAD_LEFT);
        $code = $prefix . $seqStr;
        $attempts = 0;
        while (MrBookingMaster::where('mr_booking_id', $code)->exists()) {
            $attempts++;
            if ($attempts > 1000) {
                throw new \RuntimeException('Unable to generate unique booking number after 1000 attempts.');
            }
            $nextSeq++;
            $seqStr = str_pad((string)$nextSeq, 3, '0', STR_PAD_LEFT);
            $code = $prefix . $seqStr;
        }
        return $code;
    }
    
    public function storeData($request){
        $data['status'] = 'error';
        $random_code  = $request->random_code;
        if (session()->has('booking_random_code') && session('booking_random_code') === $random_code) {
            $data['message'] = 'Duplicate server request detected.';
            return $data;
        }
        session(['booking_random_code' => $random_code]);
        $booking_form_data = json_decode($request->data);
        $this->unit_id = $booking_form_data->unit_id;
        $this->buyer_id = $booking_form_data->mr_buyer_b_id;
        $this->zipper_library_type = $booking_form_data->zipper_library_type;
        $this->thread_library_type = $booking_form_data->thread_library_type;
        $userId = auth()->id();
        $folder_name  = 'booking-files/'.date('Y').'/'.date('m').'/';
        $file_names   = [];
        $bom_ids = collect($booking_form_data->items)->pluck('bom_id')->unique()->toArray();

        $temp_files = [];

        foreach ($booking_form_data->items as $i => $item) {
            if ($request->hasFile("files.$i")) {
                foreach ($request->file("files.$i") as $uploadedFile) {
                    $temp_files[$i][] = $this->upload_file($uploadedFile, $folder_name);
                }
            }
        }
        // dd($request->all());
        DB::beginTransaction();
        try {
           
            $booking_master_data = MrBookingMaster::create(collect($booking_form_data)->only([
                "category","unit_id","notify_unit_id","mr_buyer_b_id","booking_supplier_id","total_booking_qty",
                "total_booking_value","delivery_date","currency_id","zipper_library_type","thread_library_type","remarks"
            ])->merge([
                'mr_booking_id'      => $this->generateBookingNo(),
                'mr_supplier_sup_id' => implode(',',$booking_form_data->mr_supplier_sup_id),
                'created_by'         => $userId,
                'new_booking'        => 1,
            ])->toArray());
            if(!$booking_master_data){
                DB::rollBack();
                return $data['message'] = 'Booking creation failed!';
            }
            $previousBookings = MrBooking::whereIn('mr_order_bom_costing_booking_id', $bom_ids)
            ->selectRaw('mr_order_bom_costing_booking_id, SUM(booking_qty) as booked_qty')
            ->groupBy('mr_order_bom_costing_booking_id')
            ->lockForUpdate()
            ->pluck('booked_qty', 'mr_order_bom_costing_booking_id');

            $bomData = MrOrderBomCostingBooking::whereIn('id', $bom_ids)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $all_details_info = [];
            $booking_row = [];
            foreach ($booking_form_data->items as $i => $item) {
                // dd($item);
                //Booking Info
                $booking_info = ['booking_master_id' => $booking_master_data->id, 'mr_booking_id' => $booking_master_data->mr_booking_id] + $this->booking_data($item);
                $booking_data = MrBooking::create($booking_info);
                if(!$booking_data){
                    DB::rollBack();
                    return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                }
                $booking_row[$booking_data->id] = (Object)['order_id' => $item->order_id,'bom_id' => $item->bom_id,'stl_id'=> $item->stl_id];
                $currentBom = $bomData[$item->bom_id];
                $total_booked = ($previousBookings[$item->bom_id] ?? 0) + $item->total_booking_qty;
                $currentBom->update([
                    'booking_qty' => $total_booked,
                    'booking_status' => $total_booked >= $item->required_qty ? 1 : 2,
                ]);
                //Booking Details Info
                $details_info = [];
                if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    $details_info = $this->storeThreadBookingDetails($item,$booking_master_data,$booking_data,$userId);
                }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    $details_info = $this->storeZipperBookingDetails($item,$booking_master_data,$booking_data,$userId);
                }else{
                    $multi_layer_booking = false;
                    $columns = (array) $item->columns;
                    if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                    {
                        $multi_layer_booking = true;
                    }

                    if($multi_layer_booking)
                    {
                        $details_info = $this->storeDoubleLayerBookingDetails($item,$booking_master_data,$booking_data);
                    }else{
                        $details_info = $this->storeSingleLayerBookingDetails($item,$booking_master_data,$booking_data);
                    }
                    
                }
                
                if(count($details_info) > 0){
                    $all_details_info = array_merge($all_details_info, $details_info);
                }
                
                //Booking Files Upload
                // if ($request->hasFile("files.$i")) {
                //     foreach ($request->file("files.$i") as $uploadedFile) {
                //         $file_names[] = [
                //             'file'       => $this->upload_file($uploadedFile,$folder_name),
                //             'bm_id'      => $booking_master_data->id,
                //             'b_id'       => $booking_data->id,
                //             'created_by' => $userId,
                //         ];
                //     }
                // }
                if (!empty($temp_files[$i]) && is_array($temp_files[$i])) {
                    foreach ($temp_files[$i] as $filePath) {
                        $file_names[] = [
                            'file'       => $filePath,
                            'bm_id'      => $booking_master_data->id,
                            'b_id'       => $booking_data->id,
                            'created_by' => $userId,
                        ];
                    }
                }

            }
            $stockRoll = [];
            $stockBookInsert = [];
            // dd($all_details_info);
            if(count($all_details_info) > 0){
                 $stock_rows = array_filter($all_details_info, function ($row) {
                    return isset($row['stock_booking_qty']) && !empty($row['stock_booking_qty']) && $row['stock_booking_qty'] > 0;
                });
                if(count($stock_rows) == 0)
                {
                    $inserted = MrBookingDetail::insert($all_details_info);
                    if (!$inserted) {
                        DB::rollBack();
                        return $data['message'] = 'Booking details creation failed!';
                    }
                }else{
                    foreach ($all_details_info as $detail) {
                        $bookingDetail = MrBookingDetail::create($detail);
                        $stock_booking_qty = (float) $detail['stock_booking_qty'];
                        if($stock_booking_qty <= 0){
                            continue;
                        }

                        if(in_array($item->ref_item, ['fabric', 'pocketing', 'interlining', 'auxiliary fabric'])) {
                            $stockData = json_decode($detail['stock_data'] ?? '[]', true) ?? [];
                            if(!empty($stockData)) {
                                /*$stockRollData = collect($stockData);
                                $rollNo = $stockRollData->pluck('roll')->filter()->unique()->values()->all();
                                $stockRoll = array_merge($stockRoll, $rollNo);*/

                                foreach ($stockData as $key => $inv) {
                                    $stockBookInsert[] = [
                                        'sinv_id' => $inv['id'],
                                        'ref_sinv_id' => $inv['ref_id'],
                                        'order_id' => $booking_row[$detail['booking_id']]->order_id ?? null,
                                        'previous_order_id' => $inv['order_id'],
                                        'bom_id' => $booking_row[$detail['booking_id']]->bom_id ?? null,
                                        'subject_id' => $bookingDetail->id,
                                        'subject_type' => MrBookingDetail::class,
                                        'booking_qty' => $inv['qty'],
                                        'created_by' => auth()->id()
                                    ];
                                }
                            }

                        } else{
                            $shade_id = $detail['shade_id'];
                            $tex_id   = $detail['tex_id'];
                            $brand    = $detail['brand'];
                            $unit_id = $booking_master_data->unit_id;
                            $sup_id  = $booking_master_data->booking_supplier_id;

                            // Find inventory
                            $inventories = StInventory::where([
                                'shade_id' => $shade_id,
                                'tex_id' => $tex_id,
                                'thread_brand' => $brand,
                                'unit_id' => $unit_id,
                                'sup_id' => $sup_id
                            ])->where('stock_qty','>',0)->lockForUpdate()->orderBy('id','asc')->get();

                            $remaining = $stock_booking_qty;

                            $order_id = $booking_row[$detail['booking_id']]->order_id ?? null;
                            $bom_id =  $booking_row[$detail['booking_id']]->bom_id ?? null;
                            $stl_id = $booking_row[$detail['booking_id']]->stl_id ?? null;
                            foreach ($inventories as $inv) {

                                if ($remaining <= 0) {
                                    break;
                                }

                                $available = $inv->stock_qty;

                                if ($available >= $remaining) {

                                    $deduct = $remaining;

                                    $inv->stock_qty = $available - $deduct;
                                    $inv->save();

                                    
                                    $replicaData = $inv->replicate()->toArray();
                                    unset($replicaData['id']);
                                    $replicaData['qty'] = 0;
                                    $replicaData['remaining_qty'] = 0;
                                    $replicaData['stock_qty'] = 0;
                                    $replicaData['booking_qty'] = $deduct;
                                    $replicaData['acc_code'] = (int) $inv->acc_code.'1';
                                    $replicaData['buyer_id'] = $booking_master_data->mr_buyer_b_id;
                                    $replicaData['order_id'] = $order_id;
                                    $replicaData['style_id'] = $stl_id;


                                    $new_inv = StInventory::where('acc_code',$replicaData['acc_code'])->lockForUpdate()->first();
                                    if ($new_inv && ($order_id == $new_inv->order_id)) {
                                        $new_inv->booking_qty = ($new_inv->booking_qty??0)+$deduct; 
                                        $new_inv->update();
                                    } else {
                                        $new_inv = StInventory::create($replicaData);
                                    }

                                    if(!StAccessoriesDetail::where([['barcode',$replicaData['acc_code']],['order_id',$order_id]])->exists())
                                    {
                                        $new_acc_details = StAccessoriesDetail::where('barcode',$inv->acc_code)->first();
                                        $cloneAccData = $new_acc_details->replicate()->toArray();
                                        unset($cloneAccData['id']);
                                        $cloneAccData['qty'] = 0;
                                        $cloneAccData['receive_qty'] = 0;
                                        $cloneAccData['order_id'] = $order_id;
                                        $cloneAccData['gi_order_id'] = $order_id;
                                        $cloneAccData['stl_id'] = $stl_id;
                                        $cloneAccData['barcode'] = (int) $inv->acc_code.'1';
                                        // $cloneAccData['grp_key'] = implode('-',[$order_id,$cloneAccData['shade_id'],$cloneAccData['brand'],$cloneAccData['tex_id']]);
                                        StAccessoriesDetail::create($cloneAccData);
                                    }
                                    

                                    StockBooking::create([
                                        'sinv_id' => $inv->id,
                                        'ref_sinv_id' => $new_inv->id,
                                        'order_id' => $order_id,
                                        'previous_order_id' => $inv->order_id ?? null,
                                        'bom_id' => $bom_id,
                                        'subject_id' => $bookingDetail->id,
                                        'subject_type' => MrBookingDetail::class,
                                        'booking_qty' => $deduct,
                                        'created_by' => auth()->id()
                                    ]);

                                    $remaining = 0;

                                } else {

                                    $deduct = $available;

                                    $inv->stock_qty = 0;
                                    // $inv->booking_qty = ($inv->booking_qty ?? 0) + $deduct;
                                    $inv->save();

                                    $replicaData = $inv->replicate()->toArray();
                                    unset($replicaData['id']);
                                    $replicaData['qty'] = 0;
                                    $replicaData['remaining_qty'] = 0;
                                    $replicaData['stock_qty'] = 0;
                                    $replicaData['booking_qty'] = $deduct;
                                    $replicaData['acc_code'] = (int) $inv->acc_code.'1';
                                    $replicaData['buyer_id'] = $booking_master_data->mr_buyer_b_id;
                                    $replicaData['order_id'] = $order_id;
                                    $replicaData['style_id'] = $stl_id;


                                    $new_inv = StInventory::where('acc_code',$replicaData['acc_code'])->lockForUpdate()->first();
                                    if ($new_inv && ($order_id == $new_inv->order_id)) {
                                        $new_inv->booking_qty = ($new_inv->booking_qty??0)+$deduct; 
                                        $new_inv->update();
                                    } else {
                                        $new_inv = StInventory::create($replicaData);
                                    }

                                    if(!StAccessoriesDetail::where([['barcode',$replicaData['acc_code']],['order_id',$order_id]])->exists())
                                    {
                                        $new_acc_details = StAccessoriesDetail::where('barcode',$inv->acc_code)->first();
                                        $cloneAccData = $new_acc_details->replicate()->toArray();
                                        unset($cloneAccData['id']);
                                        $cloneAccData['qty'] = 0;
                                        $cloneAccData['receive_qty'] = 0;
                                        $cloneAccData['order_id'] = $order_id;
                                        $cloneAccData['gi_order_id'] = $order_id;
                                        $cloneAccData['stl_id'] = $stl_id;
                                        $cloneAccData['barcode'] = (int) $inv->acc_code.'1';
                                        // $cloneAccData['grp_key'] = implode('-',[$order_id,$cloneAccData['shade_id'],$cloneAccData['brand'],$cloneAccData['tex_id']]);
                                        StAccessoriesDetail::create($cloneAccData);
                                    }

                                    StockBooking::create([
                                        'sinv_id' => $inv->id,
                                        'ref_sinv_id' => $new_inv->id,
                                        'order_id' => $order_id,
                                        'previous_order_id' => $inv->order_id ?? null,
                                        'bom_id' => $bom_id,
                                        'subject_id' => $bookingDetail->id,
                                        'subject_type' => MrBookingDetail::class,
                                        'booking_qty' => $deduct,
                                        'created_by' => auth()->id()
                                    ]);

                                    $remaining -= $deduct;
                                }
                            }
                            if($remaining > 0){
                                DB::rollBack();
                                return $data['message'] = 'Insufficient stock available!';
                            }
                        }
                    }
                }
            }

            if(count($file_names) > 0){
                $booking_file = MrBookingFile::insert($file_names);
                if(!$booking_file){
                    return $data['message'] = 'Booking files upload failed!';
                }
            }
            // dd($stockBookInsert);
            // insert booking stock
            if(count($stockBookInsert) > 0) {
                StockBooking::insert($stockBookInsert);
            }
            
            DB::commit();
            session()->forget('booking_random_code');
            $data['status'] = 'success';
            $data['message'] = 'New Booking '.$booking_master_data->mr_booking_id.' created successfully!';
            $data['booking_id'] = $booking_master_data->id;
            $data['url'] = url('merch/order_po_booking');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->forget('booking_random_code');
            $data['message'] = $e->getMessage();
        }
        return $data; 
    }

    public function booking_data($item){
        if(in_array($item->item,['Zipper','Hidden Zipper','Drawcord','Draw Cord']) && $this->zipper_library_type == 2)
        {
           
            $this->color_wise_po = collect($item->booking_data)->groupBy('clr_id')->map(function($q){
                return  collect($q)->first()->po_info;
            })->toArray();
        }

        return [
            'mr_order_bom_costing_booking_id' => $item->bom_id,
            'mr_cat_item_id' => $item->mr_cat_item_id,
            'mr_cat_item_mcat_id' => $item->mr_cat_item_mcat_id,
            'mr_material_color_id' => $item->clr_id,
            'size' => $item->size,
            'qty' => $item->total_garments_qty,
            'req_qty' => $item->total_booking_required_qty,
            'booking_qty' => $item->total_booking_qty,
            'booking_value' => $item->total_booking_value,
            'booking_consumption' => $item->total_booking_consumption,
            'booking_unit_price' => $item->total_unit_price,
            'order_id' => $item->order_id,
            'art_id' => $item->mr_article_id,
            'booking_type' => $item->booking_type,
            'depends_on' => $item->depends_on,
            'uom' => $item->uom,
            'description' => $item->remarks,
            'standard_size' => isset($item->standard_size) ? $item->standard_size : null,
            'standard_price' => isset($item->standard_price) ? $item->standard_price : null,
            'increase_price' => isset($item->increase_price) ? $item->increase_price : null,
            'po_details' => json_encode($this->color_wise_po),
            'group_key' => $item->group_key,
            'po_exists' => $item->po_exists == true ? 1 : 2,
            'thread_brand' => $item->thread_brand,
            'created_by' => auth()->id(),
        ];

    }
    
    public function storeThreadBookingDetails($item,$booking_master_data,$booking_data,$userId){
        $details_data = [];
        foreach ($item->booking_data as $key => $color) {
            if(count($color->shades) == 0 || $color->checked == false){
                continue;
            }
            foreach ($color->shades as $shade) {
                if($shade->shade_id && count($shade->texes) > 0){
                    foreach ($shade->texes as $tex) {
                        if($tex->tex_id && ($tex->booking_qty > 0 ||  $tex->stock_booking_qty > 0))
                        {
                            $details_data[] = [
                                'booking_master_id' => $booking_master_data->id,
                                'booking_id' => $booking_data->id,
                                'art_id' => null,
                                'po_id' => $color->po_id,
                                'po_no' => null,
                                'country_id' => null,
                                'crl_id' => $color->clr_id,
                                'clr_id' => $color->clr_id,
                                'tape_id' => null,
                                'size_id' => null,
                                'size_name' => null,
                                'mr_product_size_name' => null,
                                'size_length' => $tex->length,
                                'shade_id' => $shade->shade_id,
                                'tex_id' => $tex->tex_id,
                                'brand' => $tex->brand,
                                'garment_qty' => $color->garments_qty,
                                'unit_consumption' => $tex->unit_consumption,
                                'req_qty' => $tex->required_qty,
                                'qty' => $tex->booking_qty,
                                'remaining_qty' => $tex->required_qty - $tex->booking_qty,
                                'price' => $tex->price,
                                'value' => $tex->total_value,
                                'req_value' => null,
                                'remarks' => !empty($shade->remarks) ? $shade->remarks : $tex->remarks,
                                'percentage' => $tex->percentage,
                                'extra_qty' => $tex->extra_qty,
                                'stitch_position' => $tex->stitch_position,
                                'stock_booking_qty' => $tex->stock_booking_qty ?? 0, 
                                'stock_data'        => null,
                                'teeth_color' => null,
                                'puller_color' => null,
                                'teeth_color_reference' => null,
                                'puller_color_reference' => null,                     
                            ];
                        }
                    }
                }
            }
        }
        return $details_data;
    }

    public function storeZipperBookingDetails($item,$booking_master_data,$booking_data,$userId){
        $details_data = [];
        foreach ($item->booking_data as $color) {
            if(count($color->sizes) == 0){
                continue;
            }
            foreach ($color->sizes as $size) {
                if($size->booking_qty > 0)
                {
                    $details_data[] = [
                        'booking_master_id' => $booking_master_data->id,
                        'booking_id' => $booking_data->id,
                        'art_id' => null,
                        'po_id' => $booking_master_data->zipper_library_type == 1 ? $color->po_id : null,
                        'po_no' => $color->po_no,
                        'country_id' => null,
                        'crl_id' => $color->clr_id,
                        'clr_id' => $color->clr_id,
                        'tape_id' => $color->tape_id,
                        'size_id' => isset($size->mr_product_size_id) ? $size->mr_product_size_id : null,
                        'size_name' => $size->size_name,
                        'mr_product_size_name' => $size->mr_product_size_name,
                        'size_length' => $size->size_length,
                        'shade_id' => null,
                        'tex_id' => null,
                        'brand' => null,
                        'garment_qty' => $size->garments_qty,
                        'unit_consumption' => $size->unit_consumption,
                        'req_qty' => $size->required_qty,
                        'qty' => $size->booking_qty,
                        'remaining_qty' => $size->required_qty - $size->booking_qty,
                        'price' => $size->unit_price,
                        'value' => $size->booking_value,
                        'req_value' => $size->required_value,
                        'remarks' => null,
                        'percentage' => $size->percentage,
                        'extra_qty' => $size->extra_qty,
                        'stitch_position' => null,
                        'stock_booking_qty' => null,
                        'stock_data'        => null ,        
                        'teeth_color' => $size->teeth_color,
                        'puller_color' => $size->puller_color,
                        'teeth_color_reference' => $size->teeth_color_reference,
                        'puller_color_reference' => $size->puller_color_reference,

                    ];
                }
                
            }  
        }
        return $details_data;
    }

    public function storeSingleLayerBookingDetails($item,$booking_master_data,$booking_data){

        $details_data = [];
        $ordInv = [];
        $checkedRolls = collect($item->booking_data)
            ->flatten(1)
            ->where('adjustment_yds', '>', 0)
            ->pluck('adjustment_stock')
            ->filter() // remove null
            ->flatMap(function ($stocks) {
                return collect($stocks)->flatMap(function ($stock) {
                    return collect(data_get($stock, 'rolls', []));
                });
            })
            ->filter(fn ($roll) => is_object($roll))
            ->where('checked', true)
            ->values();

        /*$checkedRolls = collect($item->booking_data)
            ->where('adjustment_yds', '>', 0)
            ->pluck('adjustment_stock')
            ->flatten(1)
            ->pluck('rolls')
            ->flatten(1)
            ->filter(function ($roll) {

                return isset($roll->checked) && $roll->checked;
                    // && (float)$roll->receive_qty > (float)$roll->qty;
            })
            ->values();*/
        $checkRollNos = $checkedRolls->pluck('roll')->unique()->values();

        $getFabricColor = [];
        $getInventory = [];
        if ($checkRollNos->isNotEmpty()) {
            $getFabricColor = DB::table('mbm_store_inventory.fabric_color_rolls')
                ->whereIn('roll_no', $checkRollNos)
                ->get()
                ->keyBy('roll_no');
            $getInventory = DB::table('mbm_store_inventory.st_inventory')
                ->whereIn('roll', $checkRollNos)
                ->get()
                ->keyBy('roll');
        }

        // $invDelete = [];
        $invUpdate = [];
        // $invInsert = [];
        $fabInsert = [];
        $fabUpdate = [];
        foreach ($item->booking_data as $data) {
            $adjustmentQty = is_numeric($data->adjustment_yds ?? null)
                ? (float) $data->adjustment_yds
                : 0;
            if($data->booking_qty > 0 || $adjustmentQty > 0)
            {
                // check adjustment and stock stock_booking_qty, stock_data
                // mbm_store_inventory.stock_bookings
                $adjustmentInfo = [];

                if ($adjustmentQty > 0 && !empty($data->adjustment_stock)) {
                    foreach ($data->adjustment_stock as $stocks) {
                        foreach ($stocks->rolls as $st_info) {
                            if ($st_info->checked) {
                                // data prepare
                                $fabData = $getFabricColor[$st_info->roll];
                                $invData = $getInventory[$st_info->roll];
                                if((float)$st_info->receive_qty > (float)$st_info->qty) {
                                    $issueYds = round((float)$st_info->receive_qty - (float)$st_info->qty, 2);
                                    $remainingYds = round((float)$st_info->qty, 2);
                                    $newRollNo = $st_info->roll.'01';
                                    // fabric color roll update / insert
                                    
                                    $fabArray = (array) $fabData;
                                    // remove id to allow new insert
                                    unset($fabArray['id']);
                                    $fabInsert[] = array_merge($fabArray, [
                                        'unit_id'          => $booking_master_data['unit_id'],
                                        'roll_no'          => $newRollNo,
                                        'inv_yds'          => $remainingYds,
                                        'act_yds'          => $remainingYds,
                                        'ref_inv_yds'      => $fabData->inv_yds,
                                        'ref_act_yds'      => $fabData->act_yds,
                                        'ref_fcr_id'       => $fabData->id,
                                        'div_yds'          => $issueYds,
                                        'inv_mtr'          => round($remainingYds * 0.9144, 2),
                                        'aw_clr_id'        => $data->clr_id,
                                        'aw_clr_name'      => $data->clr_name,
                                        'aw_clr_addt_name' => $data->clr_addt_name,
                                        'item_id'          => $booking_data['mr_cat_item_id'],
                                        'assign_bom_id'    => $booking_data['mr_order_bom_costing_booking_id'],
                                        'order_id'         => $booking_data['order_id'],
                                        'assign_datetime'  => now(),
                                        'created_at'       => now(),
                                        'updated_at'       => now(),
                                    ]);

                                    $fabUpdate[] = [
                                        'data' => [
                                            'unit_id' => $booking_master_data['unit_id'],
                                            'inv_yds' => $issueYds,
                                            'act_yds' => $issueYds,
                                            'inv_mtr' => round($issueYds * 0.9144, 2)
                                        ],
                                        'keyval' => $fabData->id
                                    ];
                                    // inventory
                                    
                                    $invArray = (array) $invData;
                                    // remove id to allow new insert
                                    unset($invArray['id']);
                                    $invInsert = array_merge($invArray, [
                                        'unit_id'          => $booking_master_data['unit_id'],
                                        'roll'             => $newRollNo,
                                        'clr_id'           => $data->clr_id,
                                        'order_id'         => $booking_data['order_id'],
                                        'item_id'          => $booking_data['mr_cat_item_id'],
                                        'bom_id'           => $booking_data['mr_order_bom_costing_booking_id'],
                                        'qty'              => $remainingYds,
                                        'remaining_qty'    => $remainingYds,
                                        'roll_stage'       => 1,
                                        'issued_qty'       => 0,
                                        'booking_qty'      => $remainingYds,
                                        'laysheet_remaining_qty' => null,
                                        'laysheet_status' => 0,
                                        'created_at'       => now(),
                                        'updated_at'       => now(),
                                    ]);
                                    $refInvId = DB::table('mbm_store_inventory.st_inventory')->insertGetId($invInsert);
                                    $invUpdate[] = [
                                        'data' => [
                                            'unit_id'       => $booking_master_data['unit_id'],
                                            'qty'           => $issueYds,
                                            'remaining_qty' => 0,
                                            'laysheet_remaining_qty' => 0,
                                            'issued_qty'    => $issueYds,
                                            'roll_stage'    => 99,
                                            'updated_at'    => now(),
                                        ],
                                        'keyval' => $invData->id
                                    ];
                                } else {
                                    $fabUpdate[] = [
                                        'data' => [
                                            'unit_id'          => $booking_master_data['unit_id'],
                                            'order_id'         => $booking_data['order_id'],
                                            'item_id'          => $booking_data['mr_cat_item_id'],
                                            'aw_clr_id'        => $data->clr_id,
                                            'aw_clr_name'      => $data->clr_name,
                                            'aw_clr_addt_name' => $data->clr_addt_name,
                                            'assign_bom_id'    => $booking_data['mr_order_bom_costing_booking_id'],
                                            'assign_datetime'  => now(),
                                            'updated_at'       => now(),
                                        ],
                                        'keyval' => $fabData->id
                                    ];

                                    $invUpdate[] = [
                                        'data' => [
                                            'unit_id'     => $booking_master_data['unit_id'],
                                            'order_id'    => $booking_data['order_id'],
                                            'item_id'     => $booking_data['mr_cat_item_id'],
                                            'clr_id'      => $data->clr_id,
                                            'bom_id'      => $booking_data['mr_order_bom_costing_booking_id'],
                                            'booking_qty' => $invData->remaining_qty,
                                            'roll_stage'  => 1,
                                            'updated_at'  => now(),
                                        ],
                                        'keyval' => $invData->id
                                    ];
                                    $refInvId = $invData->id;
                                }

                                $adjustmentInfo[] = collect($st_info)->only(['roll', 'qty', 'order_id', 'receive_qty'])
                                                ->merge([
                                                    'id' => $invData->id,
                                                    'ref_id' => $refInvId,
                                                    'order_id' => $stocks->order_id
                                                ]);

                                $ordInv[] = $st_info->roll;
                            }
                        }
                    }
                }

                $details_data[] = [
                    'booking_master_id' => $booking_master_data->id,
                    'booking_id' => $booking_data->id,
                    'art_id' => $data->mr_article_id ?? null,
                    'po_id' => $data->po_id ?? null,
                    'po_no' => null,
                    'country_id' => $data->cnt_id ?? null,
                    'crl_id' => $data->clr_id ?? null,
                    'clr_id' => $data->clr_id ?? null,
                    'tape_id' => null,
                    'size_id' => $data->size_id ?? null,
                    'size_name' => $data->size_name ?? null,
                    'mr_product_size_name' => null,
                    'size_length' => $data->size_length ?? null,
                    'shade_id' => null,
                    'tex_id' => null,
                    'brand' => null,
                    'garment_qty' => $data->garments_qty,
                    'unit_consumption' => $data->unit_consumption,
                    'req_qty' => $data->required_qty,
                    'qty' => $data->booking_qty,
                    'remaining_qty' => $data->required_qty - $data->booking_qty,
                    'price' => $data->unit_price,
                    'value' => $data->booking_value,
                    'req_value' => $data->required_value,
                    'remarks' => null,
                    'percentage' => $data->percentage ?? null,
                    'extra_qty' => $data->extra_qty ?? null,
                    'stitch_position' => null,
                    'stock_booking_qty' => $adjustmentQty,
                    'stock_data'        => !empty($adjustmentInfo) ? json_encode($adjustmentInfo) : null,
                    'teeth_color' => null,
                    'puller_color' => null,
                    'teeth_color_reference' => null,
                    'puller_color_reference' => null,  
                ];
            }
            
        }

        // insert/update
        if(count($fabInsert) > 0) {
            collect($fabInsert)->chunk(50)->each(function ($chunk) {
                DB::table('mbm_store_inventory.fabric_color_rolls')->insertOrIgnore($chunk->toArray());
            });
        }

        if(count($fabUpdate) > 0) {
            $chunkedFab = array_chunk($fabUpdate, 50);
            foreach ($chunkedFab as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.fabric_color_rolls')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }
        }

        if(count($invUpdate) > 0) {
            $chunkedInv = array_chunk($invUpdate, 50);
            foreach ($chunkedInv as $key => $update) {
                if(count($update) > 0){
                    (new QueryExtra)
                    ->table('mbm_store_inventory.st_inventory')
                    ->whereKey('id')
                    ->bulkup($update);
                }
            }
        }

        return $details_data;
    }

    public function storeDoubleLayerBookingDetails($item,$booking_master_data,$booking_data){
        $details_data = [];
        foreach ($item->booking_data as $data) {
            foreach ($data->sizes as $size) {
                if($size->booking_qty > 0)
                {
                    $size_name = $size->size_name ?? null;
                    $size_length = $size->size_length ?? null;
                    $details_data[] = [
                        'booking_master_id' => $booking_master_data->id,
                        'booking_id' => $booking_data->id,
                        'art_id' => null,
                        'po_id' => $data->po_id ?? null,
                        'po_no' => null,
                        'country_id' => $data->cnt_id ?? null,
                        'crl_id' => $data->clr_id ?? null,
                        'clr_id' => $data->clr_id ?? null,
                        'tape_id' => null,
                        'size_id' => $size->size_id ?? null,
                        'size_name' => $size_name,
                        'mr_product_size_name' => null,
                        'size_length' => $size_name != $size_length ? $size_length : null,
                        'shade_id' => null,
                        'tex_id' => null,
                        'brand' => null,
                        'garment_qty' => $size->garments_qty,
                        'unit_consumption' => $size->unit_consumption,
                        'req_qty' => $size->required_qty,
                        'qty' => $size->booking_qty,
                        'remaining_qty' => $size->required_qty - $size->booking_qty,
                        'price' => $size->unit_price,
                        'value' => $size->booking_value,
                        'req_value' => $size->required_value,
                        'remarks' => null,
                        'percentage' => $size->percentage ?? null,
                        'extra_qty' => $size->extra_qty ?? null,
                        'stitch_position' => null,
                        'stock_booking_qty' => null,
                        'stock_data'        => null,
                        'teeth_color' => null,
                        'puller_color' => null,
                        'teeth_color_reference' => null,
                        'puller_color_reference' => null,        
                    ];
                }
                
            }
           
        }
        return $details_data;
    }
     //End :: Store Booking Data
    
    //Start :: Booking Edit Data
    public function editData(int $booking_master_id)
    {
        $data['status'] = 'success';
        $data['booking_master'] = MrBookingMaster::with('booking_files')->findOrFail($booking_master_id);
        if(!$data['booking_master']){
            $data['status'] = 'error';
            $data['message'] = 'Booking not found!';
        }
        return $data;
    }

    public function editBookingItems($request,int $booking_master_id)
    {
        $data['status'] = 'success';
        try {
            $this->booking_master_id = $booking_master_id;
            $this->buyer_id = $request->buyer_id;
            $this->supplier_id = $request->supplier_id;
            $this->zipper_library_type = $request->zipper_library_type;
            $this->thread_library_type = $request->thread_library_type;
            $this->booking_items = $this->editBooking();
            $booking_size_details = $this->editBookingSizeDetails();
            $this->clrIds = collect($booking_size_details)->pluck('clr_id')->unique()->toArray();
            $this->bookingLibraryData();
            $this->bookingPreviousData();
            $this->bookingPOColorData();
            $data['articles']                   = $this->articles;
            $data['shades']                     = $this->shades;
            $data['brands']                     = $this->brands;
            $data['texes']                      = $this->texes;
            $data['tape_colors']                = $this->tape_colors;
            $data['article_measurements']       = $this->article_measurements;
            $data['zipper_booked_data']         = $this->zipperPreviousBookingData;
            $data['other_items_booked_data']    = $this->otherItemsPreviousBookingData;
        
            foreach ($this->booking_items as &$item) {
                
                $groupKey                 = implode('_',[$item->bom_id,$item->order_id,$item->booking_type,$item->mr_cat_item_id]);
                $item->expand             = true;
                $item->change_status      = false;
                $item->columns            = [];
                $item->layers             = 1;
                $item->uom                = (int) $item->uom;
                $item->mr_article_id      = (int) $item->mr_article_id ?? null;
                $item->booked_value       = isset($this->previousBookingValue[$groupKey]) ? round($this->previousBookingValue[$groupKey],2) : 0;
                $item->remaining_value    = number_format(max($item->total_value - $item->booked_value,0),2,'.','');
                $item->booking_data       = [];
                $item_id = $item->mr_cat_item_id;
                $item->total_booking_price              = number_format($item->total_booking_consumption * $item->unit_price,4, '.', '');
                $item->total_booking_price_variation    = number_format($item->total_unit_price - $item->total_price,4,'.','');
                
                $booking_child = collect($booking_size_details[$item->booking_id] ?? []);
                if(in_array($item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    $firstGroupKey  =  $item->group_key;
                    $secondGroupKey = $item->thread_library_type == 1 ? 'shade_id_remarks' : 'shade_id';
                    $item->booking_data = $this->threadEditData($firstGroupKey,$secondGroupKey,$booking_child,$item);//Get Thread Booking Data
                    $item->layers = 2;
                }elseif (in_array($item_id,[26,189,586,636])) //26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    $firstGroupKey  = $item->zipper_library_type == 2 ? 'clr_name_tape_id' : 'po_id_clr_id_tape_id';
                    $secondGroupKey = 'size_length';
                    $item->booking_data = $this->doubleLayerEditData($firstGroupKey,$secondGroupKey,$booking_child,$item);
                    $item->layers = 2;
                }else{
                    $booking_data         = $this->otherItemsEditData($item,$booking_child);
                    $item->booking_data   = $booking_data['values'];
                    $item->layers         = $booking_data['layers'] ?? 1;
                    $item->columns        = $booking_data['columns'] ?? [];
                }
                $item->total_booked_qty                 = collect($item->booking_data)->sum('booked_qty') ?? 0;
                $item->po_exists = $item->po_exists == 1 ? true : false;
                $item->po_data    = collect($this->orderWisePOData[$item->order_id] ?? [])->values()->toArray();
                $po_ids                                   = collect($item->po_data)->pluck('po_id')->toArray();
                if($item->group_key == 'custom')
                {
                    if($item->po_exists)
                    {
                        $item->color_data     = collect($item->po_data)->map(function($clr) {
                                                            return ['clr_id' => $clr->clr_id, 'clr_name' => $clr->color_text,'po_id' => $clr->po_id];
                                                        })->values()->toArray();
                        $item->size_data      = collect($this->poWiseSizeData)->whereIn('po_id', $po_ids)->map(function($size) {
                                                                return ['size_id' => $size->size_id, 'size_name' => $size->size_name,'po_id' => $size->po_id];
                                                            })->values()->toArray();
                        $item->country_data   = collect($item->po_data)->map(function($cnt) {
                                                                return ['cnt_id' => $cnt->cnt_id, 'cnt_name' => $cnt->cnt_name,'po_id' => $cnt->po_id];
                                                            })->values()->toArray();
                    }else{
                        $item->color_data     = collect($this->styleWiseColorData[$item->stl_id] ?? [])->pluck('color_text','clr_id')->map(function($clr_name, $clr_id) {
                                                                return ['clr_id' => $clr_id, 'clr_name' => $clr_name];
                                                            })->values()->toArray();
                        $item->size_data      = collect($this->styleWiseSizeData[$item->stl_id] ?? [])->pluck('size_name','size_id')->map(function($size_name, $size_id) {
                                                                return ['size_id' => $size_id, 'size_name' => $size_name];
                                                            })->values()->toArray();
                        $item->country_data   = [];
                    }
                }
            
            }
            $data['items'] = collect($this->booking_items)->values()->toArray();
        } catch (\Exception $th) {
            $data['status'] = 'error';
            $this->error_msg[] = $th->getMessage();
            $data['message'] = $this->error_msg;
        }
        return $data;
    }

    private function editBooking()
    {
        $booking = DB::table('mr_booking as mb')
            ->leftJoin('mr_order_bom_costing_booking AS c', 'mb.mr_order_bom_costing_booking_id', 'c.id')
            ->leftJoin('mr_order_entry as o', 'mb.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
            ->leftJoin('mr_cat_item as i', 'mb.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_article as a', 'mb.art_id', 'a.id')
            ->leftJoin('mr_material_sub_cat as scat', 'i.mr_material_sub_cat_id', 'scat.msubcat_id')
            ->where('mb.booking_master_id',$this->booking_master_id)
            ->selectRaw("
                mb.booking_master_id,mb.id as booking_id,mb.mr_order_bom_costing_booking_id as bom_id, mb.booking_type, mb.mr_cat_item_id, mb.mr_cat_item_mcat_id,
                mb.qty as total_garments_qty, mb.req_qty as total_booking_required_qty, mb.booking_qty as total_booking_qty, booking_value as total_booking_value, 
                mb.order_id,o.order_code,o.order_qty, mb.currency as currency_id, mb.booking_unit_price as total_unit_price, 
                mb.art_id as mr_article_id, mb.description as remarks, mb.booking_consumption as total_booking_consumption, 
                mb.depends_on, mb.uom,c.uom as costing_uom, mb.po_details, mb.zipper_library_type, mb.thread_library_type,
                mb.standard_size, mb.standard_price, mb.increase_price, mb.group_key, mb.po_exists,mb.thread_brand,
                i.item_name as item,a.art_name,o.order_delivery_date,o.order_type,o.sales_contract_id,i.ref_item,
                (CASE WHEN o.order_type = '1' THEN 'Bulk' WHEN o.order_type = '2' THEN 'Sample' WHEN o.order_type = '3' THEN 'Bulk & Sample' WHEN o.order_type = '5' THEN 'SMS' 
                END) as order_type_data,s.stl_id, s.stl_no,s.stl_product_name, sc.lc_contract_no,c.consumption,c.extra_percent, c.size,c.zipper_type,
                c.precost_req_qty,c.precost_unit_price as unit_price,c.precost_value,a.composition,a.construction,c.booking_qty as item_booked_qty
            ")
            ->orderBy('mb.id','asc')
            ->get();

        $orderIds = $booking->pluck('order_id')->unique()->toArray();
        $ordLiabilityQty = DB::table('mr_order_ref_liability')
                ->select('order_id', DB::raw('SUM(qty) as liability_qty'))
                ->whereIn('order_id', $orderIds)
                ->groupBy('order_id')
                ->pluck('liability_qty', 'order_id');
        $booking = $booking->map(function($q) use ($ordLiabilityQty){
                $q->liability_qty = 0;
                $q->garments_qty = $q->order_qty;
                if($q->ref_item == 'fabric')
                {
                    $q->liability_qty = isset($ordLiabilityQty[$q->order_id]) && $ordLiabilityQty[$q->order_id] > 0 ? $ordLiabilityQty[$q->order_id] : 0;
                    $q->garments_qty = max($q->garments_qty - $q->liability_qty, 0);
                }
                $q->extra_qty = number_format(($q->consumption * ($q->extra_percent ?? 1)) / 100,4,'.','');
                $q->unit_consumption = number_format(($q->consumption + $q->extra_qty),4,'.','');
                if($q->ref_item == 'thread' && $q->size != null && $q->size > 0){
                    $q->required_qty = round(($q->unit_consumption / $q->size) * $q->garments_qty);
                }else{
                    $q->required_qty = round($q->unit_consumption * $q->garments_qty);
                }
                $q->total_price = number_format($q->unit_consumption * $q->unit_price,4,'.','');
                $q->total_value = number_format($q->required_qty * $q->unit_price,2,'.','');
                return $q;
            });
        return $booking;
    }

    private function editBookingSizeDetails()
    {
        $booking_size_details = DB::table('mr_booking_details as bd')
            ->where('bd.booking_master_id',$this->booking_master_id)
            ->leftJoin('mr_booking as mb','bd.booking_id','mb.id')
            ->leftJoin('mr_order_entry as o', 'mb.order_id', 'o.order_id')
            ->leftJoin('mr_cat_item as i', 'mb.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_purchase_order as po','bd.po_id','po.po_id')
            ->leftJoin('mr_material_color as clr','bd.clr_id','clr.clr_id')
            ->leftJoin('mr_country as cnt','bd.country_id','cnt.cnt_id')
            ->selectRaw("mb.booking_master_id,mb.id as booking_id, bd.id as booking_detail_id,
                bd.clr_id,bd.size_id,clr.clr_name,clr.clr_addt_name,po.po_type,
                CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,bd.stitch_position,
                bd.size_length,bd.shade_id,bd.brand,bd.tex_id,bd.tape_id,bd.po_id,bd.country_id as cnt_id,COALESCE(po.po_no,bd.po_no) as po_no,
                bd.unit_consumption,bd.size_name,cnt.cnt_name,bd.garment_qty as garments_qty,bd.extra_qty,bd.percentage,
                bd.teeth_color_reference,bd.puller_color_reference,bd.teeth_color,bd.puller_color,bd.mr_product_size_name,
                bd.qty as booking_qty,bd.value as booking_value,bd.price as unit_price,bd.remarks,bd.req_qty as required_qty,bd.stock_booking_qty,
                
                CONCAT_WS('_',IFNULL(bd.shade_id,0),bd.remarks) as shade_id_remarks,
                CONCAT_WS('_',po.po_no,clr.clr_name)  as po_no_clr_name,
                CONCAT_WS('_',po.po_id,clr.clr_name)  as po_id_clr_name,
                CONCAT_WS('_',clr.clr_name,po.po_no)  as clr_name_po_no,
                CONCAT_WS('_',clr.clr_name,po.po_id)  as clr_name_po_id,
                CONCAT_WS('_',po.po_id,clr.clr_id)  as po_id_clr_id,
                CONCAT_WS('_',po.po_no,clr.clr_id)  as po_no_clr_id,
                CONCAT_WS('_',clr.clr_id,po.po_id)  as clr_id_po_id,
                CONCAT_WS('_',clr.clr_id,po.po_no)  as clr_id_po_no,
                CONCAT_WS('_',po.po_id,cnt.cnt_id)  as po_id_cnt_id,
                CONCAT_WS('_',po.po_no,cnt.cnt_id)  as po_no_cnt_id,
                CONCAT_WS('_',cnt.cnt_name,clr.clr_name)  as cnt_name_clr_name,
                CONCAT_WS('_',clr.clr_name,cnt.cnt_name)  as clr_name_cnt_name,

                CONCAT_WS('_',cnt.cnt_name,po.po_no)  as cnt_name_po_no,
                CONCAT_WS('_',po.po_no,cnt.cnt_name)  as po_no_cnt_name,

                CONCAT_WS('_',cnt.cnt_name,po.po_id)  as cnt_name_po_id,
                CONCAT_WS('_',po.po_id,cnt.cnt_name)  as po_id_cnt_name,

                CONCAT_WS('_',clr.clr_name,bd.tape_id)  as clr_name_tape_id,
                CONCAT_WS('_',po.po_id,clr.clr_id,bd.tape_id)  as po_id_clr_id_tape_id,
                
                CONCAT_WS('_', po.po_no, cnt.cnt_name, clr.clr_name)  AS po_no_cnt_name_clr_name,
                CONCAT_WS('_', po.po_no, clr.clr_name, cnt.cnt_name)  AS po_no_clr_name_cnt_name,

                CONCAT_WS('_', cnt.cnt_name, po.po_no, clr.clr_name)  AS cnt_name_po_no_clr_name,
                CONCAT_WS('_', cnt.cnt_name, clr.clr_name, po.po_no)  AS cnt_name_clr_name_po_no,

                CONCAT_WS('_', clr.clr_name, po.po_no, cnt.cnt_name)  AS clr_name_po_no_cnt_name,
                CONCAT_WS('_', clr.clr_name, cnt.cnt_name, po.po_no)  AS clr_name_cnt_name_po_no,

                CONCAT_WS('_', po.po_id, cnt.cnt_name, clr.clr_name)  AS po_id_cnt_name_clr_name,
                CONCAT_WS('_', po.po_id, clr.clr_name, cnt.cnt_name)  AS po_id_clr_name_cnt_name,

                CONCAT_WS('_', cnt.cnt_name, po.po_id, clr.clr_name)  AS cnt_name_po_id_clr_name,
                CONCAT_WS('_', cnt.cnt_name, clr.clr_name, po.po_id)  AS cnt_name_clr_name_po_id,

                CONCAT_WS('_', clr.clr_name, po.po_id, cnt.cnt_name)  AS clr_name_po_id_cnt_name,
                CONCAT_WS('_', clr.clr_name, cnt.cnt_name, po.po_id)  AS clr_name_cnt_name_po_id,

                CONCAT_WS('_',IFNULL(po.po_id,0),IFNULL(cnt.cnt_id,0),IFNULL(clr.clr_id,0),IFNULL(bd.size_id,0),IFNULL(bd.size_length,0)) as po_id_cnt_id_clr_id_size_id_size_length
            ")
            ->orderBy('bd.id','asc')
            ->get()
            ->groupBy('booking_id');
        return $booking_size_details;
    }

    private function threadEditData($firstGroupKey,$secondGroupKey,$booking_child,$item)
    {
        return $booking_child->groupBy($firstGroupKey)->map(function($grp) use ($item,$secondGroupKey) {
            $group_data                   = (Object)[];
            $grp_info                     = $grp->first();
            $group_data->po_id            = $grp_info->po_id ?? null;
            $group_data->po_no            = $grp_info->po_no ?? null;
            $group_data->clr_id           = $grp_info->clr_id ?? null;
            $group_data->clr_name         = $grp_info->clr_name ?? null;
            $group_data->clr_addt_name    = $grp_info->clr_addt_name ?? null;
            $group_data->color_text       = $grp_info->color_text ?? null;
            $group_data->shades           = $grp->groupBy($secondGroupKey)->map(function($s){
                $shade_info                   = $s->first();
                $shade_data                   = (object)[];
                $shade_data->shade_id         = (int) $shade_info->shade_id;
                $shade_data->remarks          = $shade_info->remarks;
                $shade_data->texes            = $s->map(function($t){
                    $tex                      = (object)[];
                    $tex->booking_detail_id   = (int) $t->booking_detail_id;
                    $tex->brand               = (int) $t->brand;
                    $tex->tex_id              = (int) $t->tex_id;
                    $tex->length              = $t->size_length;
                    $tex->remarks             = $t->remarks;
                    $tex->percentage          = $t->percentage;
                    $tex->stitch_position     = $t->stitch_position;
                    $tex->extra_qty           = $t->extra_qty;
                    $tex->garments_qty        = $t->garments_qty;
                    $tex->unit_consumption    = $t->unit_consumption;
                    $tex->required_qty        = $t->required_qty;
                    $tex->booked_qty          = 0;
                    $tex->booking_qty         = $t->booking_qty;
                    $tex->total_value         = $t->booking_value;
                    $tex->price               = $t->unit_price;
                    $tex->stock_data          = [];
                    $tex->stock_qty           = 0;
                    $tex->stock_booking_qty   = $t->stock_booking_qty;
                    return $tex;
                })->values();
                return $shade_data;
            })->values();
            $group_data->additional_shades = [];
            $texes = collect($group_data->shades)->flatMap(function($s){
                return $s->texes;
            });
            $group_data->booking_garments_qty       = $texes->pluck('total_garments_qty')->sum();
            $group_data->garments_qty            = $item->total_garments_qty;
            $group_data->unit_consumption   = $item->total_booking_consumption;
            $group_data->global_consumption         = null;
            $group_data->booking_qty                = $texes->sum('booking_qty');
            $group_data->booking_value              = number_format($texes->sum('booking_value'),2,'.','');
            $group_data->total_price                = $item->total_price;
            $group_data->unit_price                 = $item->unit_price;
            $group_data->global_unit_price          = null;
            $group_data->expand                     = true;
            $group_data->checked                     = true;
            return $group_data;
        })->values()->toArray();
    }

    private function singleLayerEditData($group_key,$booking_child,$item)
    {
        return $booking_child->groupBy($group_key)->map(function($q) use ($item){
            $booking_info                             = $q->first();
            $booking_data                             = (Object)[];
            $booking_data->booking_detail_id          = $booking_info->booking_detail_id;
            $booking_data->clr_id                     = $booking_info->clr_id > 0 ? $booking_info->clr_id : null;
            $booking_data->size_id                    = $booking_info->size_id;
            $booking_data->clr_name                   = $booking_info->clr_name;
            $booking_data->clr_addt_name              = $booking_info->clr_addt_name;
            $booking_data->color_text                 = $booking_info->color_text;
            $booking_data->size_name                  = $booking_info->size_name;
            $booking_data->size_length                = $booking_info->size_length;
            $booking_data->po_id                      = $booking_info->po_id;
            $booking_data->cnt_id                     = $booking_info->cnt_id;
            $booking_data->po_no                      = $booking_info->po_no;
            $booking_data->unit_consumption        = $booking_info->unit_consumption;
            $booking_data->garments_qty            = $booking_info->garments_qty;
            $booking_data->required_qty                = $booking_info->required_qty;
            $booking_data->booking_qty                = $booking_info->booking_qty;
            $booking_data->booking_value                   = $booking_info->booking_value;
            $booking_data->total_price                = $item->total_price;
            $booking_data->unit_price                 = $booking_info->unit_price;
            $booking_data->price_variation            = number_format($booking_data->unit_price - $booking_data->total_price,4,'.','');
            $booking_data->remarks                    = $booking_info->remarks;
            $booking_data->percentage                    = $booking_info->percentage;
            $booking_data->extra_qty                    = $booking_info->extra_qty;
            $booking_data->expand                     = true;
             $booking_data->booked_qty =  0;
            if(isset($this->otherItemsPreviousBookingData[$item->bom_id]))
            {
                $booking_keys = [
                    ($booking_data->po_id ?? 0),
                    ($booking_data->po_no ?? 0),
                    ($booking_data->cnt_id ?? 0),
                    ($booking_data->clr_id ?? 0),
                    ($booking_data->size_id ?? 0),
                    ($booking_data->size_length ?? 0),
                ];
                $booking_key = implode('_', $booking_keys);
                $booking_data->booked_qty = $this->otherItemsPreviousBookingData[$item->bom_id][$booking_key] ?? 0;
            }
            return $booking_data;
        })->values();
    }

    private function doubleLayerEditData($firstGroupKey,$secondGroupKey,$booking_child,$item)
    {
        return $booking_child->groupBy($firstGroupKey)->map(function($grp) use ($item,$secondGroupKey) {
            $group_data                   = (Object)[];
            $grp_info                     = $grp->first();
            $group_data->po_id            = $grp_info->po_id ?? null;
            $group_data->po_no            = $item->zipper_library_type == 2 ?  $grp_info->po_no : null;
            $group_data->cnt_id           = $grp_info->cnt_id ?? null;
            $group_data->cnt_name         = $grp_info->cnt_name ?? null;
            $group_data->clr_id           = $grp_info->clr_id ?? null;
            $group_data->clr_name         = $grp_info->clr_name ?? null;
            $group_data->clr_addt_name    = $grp_info->clr_addt_name ?? null;
            $group_data->color_text       = $grp_info->color_text ?? null;
            $group_data->tape_id          = $grp_info->tape_id ?? null;
            $group_data->sizes            = $grp->groupBy($secondGroupKey)->map(function($s) use($group_data,$item){
                $size_info                          = $s->first();
                $size_data                          = (object)[];
                $size_data->booking_detail_id       = $size_info->booking_detail_id;
                $size_data->size_name               = $size_info->size_name;
                $size_data->size_length             = $size_info->size_length;
                $size_data->size_id                 = $size_info->size_id;
                $size_data->mr_product_size_name    = $size_info->mr_product_size_name ?? null;
                $size_data->teeth_color_reference   = $size_info->teeth_color_reference;
                $size_data->puller_color_reference  = $size_info->puller_color_reference;
                $size_data->teeth_color             = $size_info->teeth_color;
                $size_data->puller_color            = $size_info->puller_color;
                $size_data->garments_qty            = $size_info->garments_qty;
                $size_data->unit_consumption        = $size_info->unit_consumption;
                $size_data->required_qty            = $size_info->required_qty;
                $size_data->booking_qty             = $size_info->booking_qty;
                $size_data->booked_qty              = 0;
                if(isset($this->otherItemsPreviousBookingData[$item->bom_id]))
                {
                    $booking_keys = [
                        ($group_data->po_id ?? 0),
                        ($group_data->po_no ?? 0),
                        ($group_data->cnt_id ?? 0),
                        ($group_data->clr_id ?? 0),
                        ($size_data->size_id ?? 0),
                        ($size_data->size_length ?? 0),
                    ];
                    $booking_key = implode('_', $booking_keys);
                    $size_data->booked_qty = $this->otherItemsPreviousBookingData[$item->bom_id][$booking_key] ?? 0;
                }
                $size_data->booking_value   = $size_info->booking_value;
                $size_data->percentage      = $size_info->percentage;
                $size_data->extra_qty       = $size_info->extra_qty;
                $size_data->required_value  = number_format($size_data->required_qty * $item->total_price, 2, '.', '');
                $size_data->total_price     = $item->total_price; 
                $size_data->unit_price      = $size_info->unit_price;
                $size_data->price_variation = number_format($size_data->unit_price - $size_data->total_price,4,'.','');
                return $size_data;
            })->values();
            $sizes = collect($group_data->sizes);
            $group_data->garments_qty       = $sizes->sum('garments_qty');
            $group_data->unit_consumption   = number_format($sizes->avg('unit_consumption'),4,'.','');
            $group_data->global_consumption = null;
            $group_data->required_qty       = $sizes->sum('required_qty');
            $group_data->booking_qty        = $sizes->sum('booking_qty');
            $group_data->required_value     = number_format($sizes->sum('required_value'),2,'.','');
            $group_data->booking_value      = number_format($sizes->sum('booking_value'),2,'.','');
            $group_data->total_price        = $item->total_price;
            $group_data->unit_price         = number_format($sizes->avg('unit_price'),4,'.','');
            $group_data->global_price       = null;
            $group_data->percentage         = null;
            $group_data->price_variation    = number_format($group_data->unit_price - $group_data->total_price,4,'.','');
            $group_data->expand             = true;
            $group_data->extra_qty          = $sizes->sum('extra_qty');
            return $group_data;
        })->values()->toArray();
    }

    private function otherItemsEditData($item,$booking_child)
    {
        $data = ['values' => [],'layers' => 1,'columns' => []];
        $dependsOn = explode(',',$item->depends_on);
        if($item->group_key == 'none')
        {
            $data['columns'] = ['clr_name' => 'Color'];
            $data['values'] = $this->singleLayerEditData('clr_name',$booking_child,$item);
        }elseif ($item->group_key == 'custom') {
            $data['columns'] = [
                [ 'key'=> 'po_id', 'value'=> 'PO No', 'visible'=> $booking_child->where('po_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'cnt_id', 'value'=> 'Country', 'visible'=> $booking_child->where('cnt_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'clr_id', 'value'=> 'Color', 'visible'=> $booking_child->where('clr_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'size_id', 'value'=> 'Size', 'visible'=> $booking_child->where('size_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'size_length', 'value'=> 'Size Length', 'visible'=> $booking_child->filter(fn ($row) => !empty($row->size_length))->count() > 0 ? true : false ]
            ];
            $data['values'] = $this->singleLayerEditData('po_id_cnt_id_clr_id_size_id_size_length',$booking_child,$item);
        }else{
            $group =  [];
            foreach ($dependsOn as $value) {
                if (isset(self::DEPENDS_ON[$value])) {
                    $group = array_merge($group, self::DEPENDS_ON[$value]);
                }
            }
            $data['group_key'] = implode('_',$group);
            if(count($group) > 1 && in_array(end($group),['size_name','size_length']))
            {
                $firstGroupKey = implode('_',array_slice($group,0,-1));
                $secondGroupKey = end($group);
                $data['layers'] = 2;
                $data['columns'] = array_intersect_key(
                    self::COLUMN_NAME,
                    array_flip($group)
                );
                
                $data['values'] = $this->doubleLayerEditData($firstGroupKey,$secondGroupKey,$booking_child,$item);
            }else{
                $data['columns'] = array_intersect_key(
                    self::COLUMN_NAME,
                    array_flip($group)
                );

                $data['values'] = $this->singleLayerEditData(implode('_',array_keys($data['columns'])),$booking_child,$item);
            }
        }
        return $data;
    }

    public function updateData($request,int $id)
    {
        $data['status'] = 'error';
        $booking_form_data = json_decode($request->data);
        $this->unit_id = $booking_form_data->unit_id;
        $this->buyer_id = $booking_form_data->mr_buyer_b_id;
        $this->zipper_library_type = $booking_form_data->zipper_library_type;
        $this->thread_library_type = $booking_form_data->thread_library_type;
        $userId = auth()->id();
        $folder_name  = 'booking-files/'.date('Y').'/'.date('m').'/';
        $file_names   = [];
        $bom_ids = collect($booking_form_data->items)->pluck('bom_id')->unique()->toArray();
        $temp_files = [];
        foreach ($booking_form_data->items as $i => $item) {
            if ($request->hasFile("files.$i")) {
                foreach ($request->file("files.$i") as $uploadedFile) {
                    $temp_files[$i][] = $this->upload_file($uploadedFile, $folder_name);
                }
            }
        }
        $booking_master_data = MrBookingMaster::with('bookings')->findOrFail($id);
        if(!$booking_master_data){
            return $data['message'] = 'Booking master data not found!';
        }
        DB::beginTransaction();
        try {

            $booking_master_data->update(collect($booking_form_data)->only([
                "notify_unit_id","total_booking_qty",
                "total_booking_value","delivery_date","currency_id",
            ])->merge([
                'updated_by' => $userId
            ])->toArray());

           
            $old_booking_ids = collect($booking_master_data->bookings)->pluck('id')->unique()->toArray();
            $new_booking_ids = collect($booking_form_data->items)->pluck('booking_id')->unique()->filter()->toArray();
            $remove_booking_ids = array_diff($old_booking_ids,$new_booking_ids);

            $bomData = MrOrderBomCostingBooking::whereIn('id', $bom_ids)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

            $previousBookingRows = MrBooking::whereIn('mr_order_bom_costing_booking_id', $bom_ids)
                ->whereNotIn('id', $old_booking_ids)
                ->lockForUpdate()
                ->get();

            $previousBookings = $previousBookingRows
                ->groupBy('mr_order_bom_costing_booking_id')
                ->map(fn($g) => $g->sum('booking_qty'));

            $old_booking_files = MrBookingFile::where('bm_id',$id)->lockForUpdate()->get()->groupBy('b_id');
            $remove_files = [];
            $all_details_info = [];
            $remove_details_info = [];
            $booking_row = [];
            foreach ($booking_form_data->items as $i => $item) {
                //Booking Info
                if(isset($item->booking_id) && !empty($item->booking_id))
                {
                    if($item->change_status == true)
                    {
                        $booking_info = $this->booking_update_data($item);
                        $booking_data = MrBooking::findOrFail($item->booking_id);
                        if(!$booking_data){
                            DB::rollBack();
                            return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking data not found!';
                        }
                        $booking_data->update($booking_info);
                        $booking_row[$booking_data->id] = (Object)['order_id' => $item->order_id,'bom_id' => $item->bom_id];
                        $currentBom = $bomData[$item->bom_id];
                        $total_booked = ($previousBookings[$item->bom_id] ?? 0) + $item->total_booking_qty;
                        $currentBom->update([
                            'booking_qty' => $total_booked,
                            'booking_status' => $total_booked >= $item->required_qty ? 1 : 2,
                        ]);
                        //Booking Details Info
                        $details_info = [];
                        if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                        {
                            $details_info = $this->updateThreadBookingDetails($item,$booking_master_data,$booking_data,$userId);
                        }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                        {
                            $details_info = $this->updateZipperBookingDetails($item,$booking_master_data,$booking_data,$userId);
                        }else{
                            $multi_layer_booking = false;
                            $columns = (array) $item->columns;
                            if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                            {
                                $multi_layer_booking = true;
                            }

                            if($multi_layer_booking)
                            {
                                $details_info = $this->updateDoubleLayerBookingDetails($item,$booking_master_data,$booking_data);
                            }else{
                                $details_info = $this->updateSingleLayerBookingDetails($item,$booking_master_data,$booking_data);
                            }
                            
                        }

                        if(count($details_info['update_data']) > 0){
                            foreach ($details_info['update_data'] as $key => $details) {
                                $mrBookingDetails = MrBookingDetail::findOrFail($details['id']);
                                $old_stock_booking_qty = $mrBookingDetails->stock_booking_qty;
                                $mrBookingDetails->update(collect($details)->except(['id'])->all());
                                if(isset($details['stock_booking_qty']))
                                {
                                    if((int) $old_stock_booking_qty != (int) $details['stock_booking_qty'])
                                    {
                                        $stockBookings = StockBooking::where('subject_id',$details['id'])->where('subject_type',MrBookingDetail::class)->get();
                                        if($stockBookings->isNotEmpty())
                                        {
                                            foreach ($stockBookings as $key => $stData) {
                                                $stInventory = StInventory::where('id', $stData->sinv_id)->lockForUpdate()->first();
                                                if (!$stInventory) {
                                                    continue;
                                                }
                                                
                                                $stInventory->stock_qty = $stInventory->stock_qty+$stData->booking_qty;
                                                // $stInventory->booking_qty = max(0,$stInventory->booking_qty-$stData->booking_qty);
                                                $stInventory->save();

                                                $refStInventory = StInventory::where('id', $stData->ref_sinv_id)->lockForUpdate()->first();
                                                if (!$refStInventory) {
                                                    continue;
                                                }
                                                $refStInventory->booking_qty = max(0,$refStInventory->booking_qty-$stData->booking_qty);
                                                $refStInventory->save();

                                                $stData->delete();
                                            }

                                        }

                                        if($mrBookingDetails->stock_booking_qty > 0)
                                            {
                                                $stock_booking_qty = (float) $mrBookingDetails->stock_booking_qty;
                                                if($stock_booking_qty <= 0){
                                                    continue;
                                                }
                                                $shade_id = $mrBookingDetails->shade_id;
                                                $tex_id   = $mrBookingDetails->tex_id;
                                                $brand    = $mrBookingDetails->brand;
                                                $unit_id = $booking_master_data->unit_id;
                                                $sup_id  = $booking_master_data->booking_supplier_id;

                                                // Find inventory
                                                $inventories = StInventory::where([
                                                    'shade_id' => $shade_id,
                                                    'tex_id' => $tex_id,
                                                    'thread_brand' => $brand,
                                                    'unit_id' => $unit_id,
                                                    'sup_id' => $sup_id
                                                ])->where('stock_qty','>',0)->lockForUpdate()->orderBy('id','asc')->get();

                                                $remaining = $stock_booking_qty;

                                                foreach ($inventories as $inv) {

                                                    if ($remaining <= 0) {
                                                        break;
                                                    }

                                                    $available = $inv->stock_qty;

                                                    if ($available >= $remaining) {

                                                        $deduct = $remaining;

                                                        $inv->stock_qty = $available - $deduct;
                                                        // $inv->booking_qty = ($inv->booking_qty ?? 0) + $deduct;
                                                        $inv->save();

                                                         $replicaData = $inv->replicate()->toArray();
                                                        unset($replicaData['id']);
                                                        $replicaData['qty'] = 0;
                                                        $replicaData['remaining_qty'] = 0;
                                                        $replicaData['stock_qty'] = 0;
                                                        $replicaData['booking_qty'] = $deduct;
                                                        $replicaData['acc_code'] = (int) $inv->acc_code.'1';
                                                        $replicaData['buyer_id'] = $booking_master_data->mr_buyer_b_id;
                                                        $replicaData['order_id'] = $item->order_id;
                                                        $replicaData['style_id'] = $item->stl_id;

                                                        $new_inv = StInventory::where('acc_code',$replicaData['acc_code'])->lockForUpdate()->first();
                                                        if ($new_inv && ($item->order_id == $new_inv->order_id)) {
                                                            $new_inv->booking_qty = ($new_inv->booking_qty??0)+$deduct; 
                                                            $new_inv->update();
                                                        } else {
                                                            $new_inv = StInventory::create($replicaData);
                                                        }

                                                        if(!StAccessoriesDetail::where([['barcode',$replicaData['acc_code']],['order_id',$item->order_id]])->exists())
                                                        {
                                                            $new_acc_details = StAccessoriesDetail::where('barcode',$inv->acc_code)->first();
                                                            $cloneAccData = $new_acc_details->replicate()->toArray();
                                                            unset($cloneAccData['id']);
                                                            $cloneAccData['qty'] = 0;
                                                            $cloneAccData['receive_qty'] = 0;
                                                            $cloneAccData['order_id'] = $item->order_id;
                                                            $cloneAccData['gi_order_id'] = $item->order_id;
                                                            $cloneAccData['stl_id'] = $item->stl_id;
                                                            $cloneAccData['barcode'] = (int) $inv->acc_code.'1';
                                                            // $cloneAccData['grp_key'] = implode('-',[$order_id,$cloneAccData['shade_id'],$cloneAccData['brand'],$cloneAccData['tex_id']]);
                                                            StAccessoriesDetail::create($cloneAccData);
                                                        }

                                                        StockBooking::create([
                                                            'sinv_id' => $inv->id,
                                                            'ref_sinv_id' => $new_inv->id,
                                                            'order_id' => $item->order_id ?? null,
                                                            'previous_order_id' => $inv->order_id ?? null,
                                                            'bom_id' => $item->bom_id ?? null,
                                                            'subject_id' => $mrBookingDetails->id,
                                                            'subject_type' => MrBookingDetail::class,
                                                            'booking_qty' => $deduct,
                                                            'created_by' => auth()->id()
                                                        ]);

                                                        $remaining = 0;

                                                    } else {

                                                        $deduct = $available;

                                                        $inv->stock_qty = 0;
                                                        // $inv->booking_qty = ($inv->booking_qty ?? 0) + $deduct;
                                                        $inv->save();

                                                        $replicaData = $inv->replicate()->toArray();
                                                        unset($replicaData['id']);
                                                        $replicaData['qty'] = 0;
                                                        $replicaData['remaining_qty'] = 0;
                                                        $replicaData['stock_qty'] = 0;
                                                        $replicaData['booking_qty'] = $deduct;
                                                        $replicaData['acc_code'] = (int) $inv->acc_code.'1';
                                                        $replicaData['buyer_id'] = $booking_master_data->mr_buyer_b_id;
                                                        $replicaData['order_id'] = $item->order_id;
                                                        $replicaData['style_id'] = $item->stl_id;

                                                        $new_inv = StInventory::where('acc_code',$replicaData['acc_code'])->lockForUpdate()->first();
                                                        if ($new_inv && ($item->order_id == $new_inv->order_id)) {
                                                            $new_inv->booking_qty = ($new_inv->booking_qty??0)+$deduct; 
                                                            $new_inv->update();
                                                        } else {
                                                            $new_inv = StInventory::create($replicaData);
                                                        }

                                                        if(!StAccessoriesDetail::where([['barcode',$replicaData['acc_code']],['order_id',$item->order_id]])->exists())
                                                        {
                                                            $new_acc_details = StAccessoriesDetail::where('barcode',$inv->acc_code)->first();
                                                            $cloneAccData = $new_acc_details->replicate()->toArray();
                                                            unset($cloneAccData['id']);
                                                            $cloneAccData['qty'] = 0;
                                                            $cloneAccData['receive_qty'] = 0;
                                                            $cloneAccData['order_id'] = $item->order_id;
                                                            $cloneAccData['gi_order_id'] = $item->order_id;
                                                            $cloneAccData['stl_id'] = $item->stl_id;
                                                            $cloneAccData['barcode'] = (int) $inv->acc_code.'1';
                                                            // $cloneAccData['grp_key'] = implode('-',[$order_id,$cloneAccData['shade_id'],$cloneAccData['brand'],$cloneAccData['tex_id']]);
                                                            StAccessoriesDetail::create($cloneAccData);
                                                        }


                                                        StockBooking::create([
                                                            'sinv_id' => $inv->id,
                                                             'ref_sinv_id' => $new_inv->id,
                                                            'order_id' => $item->order_id ?? null,
                                                            'previous_order_id' => $inv->order_id ?? null,
                                                            'bom_id' => $item->bom_id ?? null,
                                                            'subject_id' => $mrBookingDetails->id,
                                                            'subject_type' => MrBookingDetail::class,
                                                            'booking_qty' => $deduct,
                                                            'created_by' => auth()->id()
                                                        ]);

                                                        $remaining -= $deduct;
                                                    }
                                                }
                                                if($remaining > 0){
                                                    DB::rollBack();
                                                    return $data['message'] = 'Insufficient stock available!';
                                                }
                                            }
                                    }
                                }
                                
                            }
                        }
                        if(count($details_info['insert_data']) > 0){
                            $all_details_info = array_merge($all_details_info, $details_info['insert_data']);
                        }
                        if(count($details_info['remove_detail_ids']) > 0){
                            $remove_details_info = array_merge($remove_details_info,$details_info['remove_detail_ids']);
                        }
                    }
                    //Booking Files Upload
                    if (!empty($temp_files[$i]) && is_array($temp_files[$i])) {
                        foreach ($temp_files[$i] as $filePath) {
                            $file_names[] = [
                                'file'       => $filePath,
                                'bm_id'      => $booking_master_data->id,
                                'b_id'       => $booking_data->id,
                                'created_by' => $userId,
                            ];
                        }
                        $booking_files = $old_booking_files[$booking_data->id] ?? [];
                        $remove_files = collect($remove_files)->merge($booking_files);
                    }
                }else{
                    $booking_info = ['booking_master_id' => $booking_master_data->id, 'mr_booking_id' => $booking_master_data->mr_booking_id] + $this->booking_data($item);
                    $booking_data = MrBooking::create($booking_info);
                    if(!$booking_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                    }
                    $booking_row[$booking_data->id] = (Object)['order_id' => $item->order_id,'bom_id' => $item->bom_id,'stl_id'=>$item->stl_id];
                    $currentBom = $bomData[$item->bom_id];
                    $total_booked = ($previousBookings[$item->bom_id] ?? 0) + $item->total_booking_qty;
                    $currentBom->update([
                        'booking_qty' => $total_booked,
                        'booking_status' => $total_booked >= $item->required_qty ? 1 : 2,
                    ]);
                    //Booking Details Info
                    $details_info = [];
                    if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                    {
                        $details_info = $this->storeThreadBookingDetails($item,$booking_master_data,$booking_data,$userId);
                    }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                    {
                        $details_info = $this->storeZipperBookingDetails($item,$booking_master_data,$booking_data,$userId);
                    }else{
                        $multi_layer_booking = false;
                        $columns = (array) $item->columns;
                        if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                        {
                            $multi_layer_booking = true;
                        }

                        if($multi_layer_booking)
                        {
                            $details_info = $this->storeDoubleLayerBookingDetails($item,$booking_master_data,$booking_data);
                        }else{
                            $details_info = $this->storeSingleLayerBookingDetails($item,$booking_master_data,$booking_data);
                        }
                        
                    }

                    if(count($details_info) > 0){
                        $all_details_info = array_merge($all_details_info, $details_info);
                    }
                    
                    //Booking Files Upload
                    if (!empty($temp_files[$i]) && is_array($temp_files[$i])) {
                        foreach ($temp_files[$i] as $filePath) {
                            $file_names[] = [
                                'file'       => $filePath,
                                'bm_id'      => $booking_master_data->id,
                                'b_id'       => $booking_data->id,
                                'created_by' => $userId,
                            ];
                        }
                    }
                }
            }
            if(count($file_names) > 0){
               $booking_file = MrBookingFile::insert($file_names);
                if(!$booking_file){
                     DB::rollBack();
                     return $data['message'] = 'Booking files upload failed!';
                }
            }
            if(count($remove_files) > 0)
            {
                foreach ($remove_files as $key => $file_data) {
                    $this->delete_file($file_data->file);
                }
                MrBookingFile::whereIn('id',collect($remove_files)->pluck('id')->toArray())->delete();
            }
            if(count($all_details_info) > 0){
                 $stock_rows = array_filter($all_details_info, function ($row) {
                    return isset($row['stock_booking_qty']) && !empty($row['stock_booking_qty']) && $row['stock_booking_qty'] > 0;
                });
                if(count($stock_rows) == 0)
                {
                    $inserted = MrBookingDetail::insert($all_details_info);
                    if (!$inserted) {
                        DB::rollBack();
                        return $data['message'] = 'Booking details creation failed!';
                    }
                 }else{
                    foreach ($all_details_info as $detail) {

                        $bookingDetail = MrBookingDetail::create($detail);
                        $stock_booking_qty = (float) $detail['stock_booking_qty'];
                        if($stock_booking_qty <= 0){
                            continue;
                        }
                        $shade_id = $detail['shade_id'];
                        $tex_id   = $detail['tex_id'];
                        $brand    = $detail['brand'];
                        $unit_id = $booking_master_data->unit_id;
                        $sup_id  = $booking_master_data->booking_supplier_id;

                        // Find inventory
                        $inventories = StInventory::where([
                            'shade_id' => $shade_id,
                            'tex_id' => $tex_id,
                            'thread_brand' => $brand,
                            'unit_id' => $unit_id,
                            'sup_id' => $sup_id
                        ])->where('stock_qty','>',0)->lockForUpdate()->orderBy('id','asc')->get();

                        $remaining = $stock_booking_qty;

                        $order_id = $booking_row[$detail['booking_id']]->order_id ?? null;
                            $bom_id =  $booking_row[$detail['booking_id']]->bom_id ?? null;
                            $stl_id = $booking_row[$detail['booking_id']]->stl_id ?? null;

                        foreach ($inventories as $inv) {

                            if ($remaining <= 0) {
                                break;
                            }

                            $available = $inv->stock_qty;

                            if ($available >= $remaining) {

                                $deduct = $remaining;

                                $inv->stock_qty = $available - $deduct;
                                // $inv->booking_qty = ($inv->booking_qty ?? 0) + $deduct;
                                $inv->save();

                                 $replicaData = $inv->replicate()->toArray();
                                    unset($replicaData['id']);
                                    $replicaData['qty'] = 0;
                                    $replicaData['remaining_qty'] = 0;
                                    $replicaData['stock_qty'] = 0;
                                    $replicaData['booking_qty'] = $deduct;
                                    $replicaData['acc_code'] = (int) $inv->acc_code.'1';
                                    $replicaData['buyer_id'] = $booking_master_data->mr_buyer_b_id;
                                    $replicaData['order_id'] = $order_id;
                                    $replicaData['style_id'] = $stl_id;


                                    $new_inv = StInventory::where('acc_code',$replicaData['acc_code'])->lockForUpdate()->first();
                                    if ($new_inv && ($order_id == $new_inv->order_id)) {
                                        $new_inv->booking_qty = ($new_inv->booking_qty??0)+$deduct; 
                                        $new_inv->update();
                                    } else {
                                        $new_inv = StInventory::create($replicaData);
                                    }

                                    if(!StAccessoriesDetail::where([['barcode',$replicaData['acc_code']],['order_id',$order_id]])->exists())
                                    {
                                        $new_acc_details = StAccessoriesDetail::where('barcode',$inv->acc_code)->first();
                                        $cloneAccData = $new_acc_details->replicate()->toArray();
                                        unset($cloneAccData['id']);
                                        $cloneAccData['qty'] = 0;
                                        $cloneAccData['receive_qty'] = 0;
                                        $cloneAccData['order_id'] = $order_id;
                                        $cloneAccData['gi_order_id'] = $order_id;
                                        $cloneAccData['stl_id'] = $stl_id;
                                        $cloneAccData['barcode'] = (int) $inv->acc_code.'1';
                                        // $cloneAccData['grp_key'] = implode('-',[$order_id,$cloneAccData['shade_id'],$cloneAccData['brand'],$cloneAccData['tex_id']]);
                                        StAccessoriesDetail::create($cloneAccData);
                                    }

                                StockBooking::create([
                                    'sinv_id' => $inv->id,
                                    'ref_sinv_id' => $new_inv->id,
                                    'order_id' => $order_id,
                                    'previous_order_id' => $inv->order_id ?? null,
                                    'bom_id' => $bom_id,
                                    'subject_id' => $bookingDetail->id,
                                    'subject_type' => MrBookingDetail::class,
                                    'booking_qty' => $deduct,
                                    'created_by' => auth()->id()
                                ]);

                                $remaining = 0;

                            } else {

                                $deduct = $available;

                                $inv->stock_qty = 0;
                                // $inv->booking_qty = ($inv->booking_qty ?? 0) + $deduct;
                                $inv->save();

                                 $replicaData = $inv->replicate()->toArray();
                                    unset($replicaData['id']);
                                    $replicaData['qty'] = 0;
                                    $replicaData['remaining_qty'] = 0;
                                    $replicaData['stock_qty'] = 0;
                                    $replicaData['booking_qty'] = $deduct;
                                    $replicaData['acc_code'] = (int) $inv->acc_code.'1';
                                    $replicaData['buyer_id'] = $booking_master_data->mr_buyer_b_id;
                                    $replicaData['order_id'] = $order_id;
                                    $replicaData['style_id'] = $stl_id;


                                    $new_inv = StInventory::where('acc_code',$replicaData['acc_code'])->lockForUpdate()->first();
                                    if ($new_inv && ($order_id == $new_inv->order_id)) {
                                        $new_inv->booking_qty = ($new_inv->booking_qty??0)+$deduct; 
                                        $new_inv->update();
                                    } else {
                                        $new_inv = StInventory::create($replicaData);
                                    }

                                    if(!StAccessoriesDetail::where([['barcode',$replicaData['acc_code']],['order_id',$order_id]])->exists())
                                    {
                                        $new_acc_details = StAccessoriesDetail::where('barcode',$inv->acc_code)->first();
                                        $cloneAccData = $new_acc_details->replicate()->toArray();
                                        unset($cloneAccData['id']);
                                        $cloneAccData['qty'] = 0;
                                        $cloneAccData['receive_qty'] = 0;
                                        $cloneAccData['order_id'] = $order_id;
                                        $cloneAccData['gi_order_id'] = $order_id;
                                        $cloneAccData['stl_id'] = $stl_id;
                                        $cloneAccData['barcode'] = (int) $inv->acc_code.'1';
                                        // $cloneAccData['grp_key'] = implode('-',[$order_id,$cloneAccData['shade_id'],$cloneAccData['brand'],$cloneAccData['tex_id']]);
                                        StAccessoriesDetail::create($cloneAccData);
                                    }

                                StockBooking::create([
                                    'sinv_id' => $inv->id,
                                    'ref_sinv_id' => $new_inv->id,
                                    'order_id' => $order_id,
                                    'previous_order_id' => $inv->order_id ?? null,
                                    'bom_id' => $bom_id,
                                    'subject_id' => $bookingDetail->id,
                                    'subject_type' => MrBookingDetail::class,
                                    'booking_qty' => $deduct,
                                    'created_by' => auth()->id()
                                ]);

                                $remaining -= $deduct;
                            }
                        }
                        if($remaining > 0){
                            DB::rollBack();
                            return $data['message'] = 'Insufficient stock available!';
                        }
                    }
                }

            }
            if(count($remove_details_info) > 0)
            {
                $remove_details_data = MrBookingDetail::whereIn('id',$remove_details_info)->delete();
                if(!$remove_details_data){
                    DB::rollBack();
                    return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking details remove failed!';
                }
                $stockBookings = StockBooking::whereIn('subject_id',$remove_details_info)->where('subject_type',MrBookingDetail::class)->get();
                if($stockBookings->isNotEmpty())
                {
                    foreach ($stockBookings as $key => $stData) {
                        $stInventory = StInventory::where('id', $stData->sinv_id)->lockForUpdate()->first();
                        if (!$stInventory) {
                            continue;
                        }
                        $stInventory->stock_qty = $stInventory->stock_qty+$stData->booking_qty;
                        $stInventory->save();

                        $refStInventory = StInventory::where('id', $stData->ref_sinv_id)->lockForUpdate()->first();
                        if (!$refStInventory) {
                            continue;
                        }
                        $refStInventory->booking_qty = max(0,$refStInventory->booking_qty-$stData->booking_qty);
                        $refStInventory->save();

                        $stData->delete();
                    }
                }
            }
            if(count($remove_booking_ids) > 0)
            {
                $bookingDetails = MrBookingDetail::whereIn('booking_id',$remove_booking_ids)->get();
                $stockBookings = StockBooking::whereIn('subject_id',$bookingDetails->pluck('id')->toArray())->where('subject_type',MrBookingDetail::class)->get();
                if($stockBookings->isNotEmpty())
                {
                    foreach ($stockBookings as $key => $stData) {
                        $stInventory = StInventory::where('id', $stData->sinv_id)->lockForUpdate()->first();
                        if (!$stInventory) {
                            continue;
                        }
                        $stInventory->stock_qty = $stInventory->stock_qty+$stData->booking_qty;
                        $stInventory->save();

                        $refStInventory = StInventory::where('id', $stData->ref_sinv_id)->lockForUpdate()->first();
                        if (!$refStInventory) {
                            continue;
                        }
                        $refStInventory->booking_qty = max(0,$refStInventory->booking_qty-$stData->booking_qty);
                        $refStInventory->save();

                        $stData->delete();
                    }
                }
                MrBookingDetail::whereIn('booking_id',$remove_booking_ids)->delete();
                $bookings = MrBooking::whereIn('id',$remove_booking_ids)->get();
                foreach ($bookings as $key => $value) {
                    $bom_data = MrOrderBomCostingBooking::findOrFail($value->mr_order_bom_costing_booking_id);
                    if($bom_data->booking_qty > 0)
                    {
                        $bom_data->booking_qty -= max(0,$bom_data->booking_qty - $value->booking_qty);
                        $bom_data->booking_status = $bom_data->booking_qty > 0 ? 2 : 0;
                        $bom_data->save();
                    }
                    $value->delete();
                }
            }
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'Booking '.$booking_master_data->mr_booking_id.' updated successfully!';
            $data['url'] = url('merch/order_po_booking');
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return $data; 
    }

    private function booking_update_data($item){
        return [
            'qty' => $item->total_garments_qty,
            'req_qty' => $item->total_booking_required_qty,
            'booking_qty' => $item->total_booking_qty,
            'booking_value' => $item->total_booking_value,
            'booking_consumption' => $item->total_booking_consumption,
            'booking_unit_price' => $item->total_unit_price,
            'art_id' => $item->mr_article_id,
            'uom' => $item->uom,
            'description' => $item->remarks,
            'standard_size' => isset($item->standard_size) ? $item->standard_size : null,
            'standard_price' => isset($item->standard_price) ? $item->standard_price : null,
            'increase_price' => isset($item->increase_price) ? $item->increase_price : null,
            'updated_by' => auth()->id(),
        ];
    }

    private function updateThreadBookingDetails($item,$booking_master_data,$booking_data,$userId){
        $bookingData['insert_data'] = [];
        $bookingData['update_data'] = [];
        $old_detail_ids = MrBookingDetail::where('booking_id',$booking_data->id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->booking_data as $key => $color) {
            if(count($color->shades) == 0 || $color->checked == false){
                continue;
            }
            foreach ($color->shades as $shade) {
                if($shade->shade_id && count($shade->texes) > 0){
                    foreach ($shade->texes as $tex) {
                        if($tex->tex_id && ($tex->booking_qty > 0 ||  $tex->stock_booking_qty > 0))
                        {
                            if(isset($tex->booking_detail_id) && !empty($tex->booking_detail_id))
                            {
                                $new_detail_ids[] = $tex->booking_detail_id;
                                $bookingData['update_data'][] = [
                                    'id' => $tex->booking_detail_id,
                                    'shade_id' => $shade->shade_id,
                                    'unit_consumption' => $tex->unit_consumption,
                                    'tex_id' => $tex->tex_id,
                                    'brand' => $tex->brand,
                                    'size_length' => $tex->length,
                                    'garment_qty' => $color->garments_qty,
                                    'req_qty' => $tex->required_qty,
                                    'qty' => $tex->booking_qty,
                                    'price' => $tex->price,
                                    'value' => $tex->total_value,
                                    'remarks' => !empty($shade->remarks) ? $shade->remarks : $tex->remarks,
                                    'percentage' => $tex->percentage,
                                    'extra_qty' => $tex->extra_qty,
                                    'stitch_position' => $tex->stitch_position,
                                    // 'stock_data' => json_encode($stockData),
                                    'stock_booking_qty' => $tex->stock_booking_qty ?? 0,     
                                    'updated_by' => $userId                     
                                ];
                            }else{
                                $bookingData['insert_data'][] = [
                                    'booking_master_id' => $booking_master_data->id,
                                    'booking_id' => $booking_data->id,
                                    'art_id' => null,
                                    'po_id' => $color->po_id,
                                    'po_no' => null,
                                    'country_id' => null,
                                    'crl_id' => $color->clr_id,
                                    'clr_id' => $color->clr_id,
                                    'tape_id' => null,
                                    'size_id' => null,
                                    'size_name' => null,
                                    'mr_product_size_name' => null,
                                    'size_length' => $tex->length,
                                    'shade_id' => $shade->shade_id,
                                    'tex_id' => $tex->tex_id,
                                    'brand' => $tex->brand,
                                    'garment_qty' => $color->garments_qty,
                                    'unit_consumption' => $tex->unit_consumption,
                                    'req_qty' => $tex->required_qty,
                                    'qty' => $tex->booking_qty,
                                    'remaining_qty' => $tex->required_qty - $tex->booking_qty,
                                    'price' => $tex->price,
                                    'value' => $tex->total_value,
                                    'req_value' => null,
                                    'remarks' => !empty($shade->remarks) ? $shade->remarks : $tex->remarks,
                                    'percentage' => $tex->percentage,
                                    'extra_qty' => $tex->extra_qty,
                                    'stitch_position' => $tex->stitch_position,
                                    'stock_booking_qty' => $tex->stock_booking_qty ?? 0,  
                                    'stock_data'        => null,
                                    'teeth_color' => null,
                                    'puller_color' => null,
                                    'teeth_color_reference' => null,
                                    'puller_color_reference' => null                 
                                ];
                            }
                            
                        }
                    }
                }
            }
        }
        $bookingData['remove_detail_ids'] = array_diff($old_detail_ids,$new_detail_ids);
        return $bookingData;
    }

    private function updateZipperBookingDetails($item,$booking_master_data,$booking_data,$userId){
        $bookingData['insert_data'] = [];
        $bookingData['update_data'] = [];
        $old_detail_ids = MrBookingDetail::where('booking_id',$booking_data->id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->booking_data as $color) {
            if(count($color->sizes) == 0){
                continue;
            }
            foreach ($color->sizes as $size) {
                if($size->booking_qty > 0)
                {
                    if(isset($size->booking_detail_id) && !empty($size->booking_detail_id))
                    {
                        $new_detail_ids[] = $size->booking_detail_id;
                        $bookingData['update_data'][] = [
                            'id' => $size->booking_detail_id,
                            'tape_id' => $color->tape_id,
                            'size_name' => $size->size_name,
                            'garment_qty' => $size->garments_qty,
                            'mr_product_size_name' => $size->mr_product_size_name,
                            'unit_consumption' => $size->unit_consumption,
                            'percentage' => $size->percentage,
                            'extra_qty' => $size->extra_qty,
                            'price' => $size->unit_price,
                            'qty' => $size->booking_qty,
                            'req_qty' => $size->required_qty,
                            'remaining_qty' => $size->required_qty - $size->booking_qty,
                            'booking_status' => $size->required_qty <= $size->booking_qty ? 1 : 2,
                            'req_value' => $size->required_value ?? null,
                            'value' => $size->booking_value,
                            'teeth_color' => $size->teeth_color,
                            'puller_color' => $size->puller_color,
                            'teeth_color_reference' => $size->teeth_color_reference,
                            'puller_color_reference' => $size->puller_color_reference,
                            'size_length' => $size->size_length,
                            'po_details' => json_encode([]),
                        ];
                    }else{
                        $bookingData['insert_data'][] = [
                            'booking_master_id' => $booking_master_data->id,
                            'booking_id' => $booking_data->id,
                            'art_id' => null,
                            'po_id' => $booking_master_data->zipper_library_type == 1 ? $color->po_id : null,
                            'po_no' => $color->po_no,
                            'country_id' => null,
                            'crl_id' => $color->clr_id,
                            'clr_id' => $color->clr_id,
                            'tape_id' => $color->tape_id,
                            'size_id' => isset($size->mr_product_size_id) ? $size->mr_product_size_id : null,
                            'size_name' => $size->size_name,
                            'mr_product_size_name' => $size->mr_product_size_name,
                            'size_length' => $size->size_length,
                            'shade_id' => null,
                            'tex_id' => null,
                            'brand' => null,
                            'garment_qty' => $size->garments_qty,
                            'unit_consumption' => $size->unit_consumption,
                            'req_qty' => $size->required_qty,
                            'qty' => $size->booking_qty,
                            'remaining_qty' => $size->required_qty - $size->booking_qty,
                            'price' => $size->unit_price,
                            'value' => $size->booking_value,
                            'req_value' => $size->required_value ?? null,
                            'remarks' => null,
                            'percentage' => $size->percentage,
                            'extra_qty' => $size->extra_qty,
                            'stitch_position' => null,
                            'stock_booking_qty' => null,
                            'stock_data'        => null , 
                            'teeth_color' => $size->teeth_color,
                            'puller_color' => $size->puller_color,
                            'teeth_color_reference' => $size->teeth_color_reference,
                            'puller_color_reference' => $size->puller_color_reference
                        ];
                    }
                    
                }
                
            }  
        }
        $bookingData['remove_detail_ids'] = array_diff($old_detail_ids,$new_detail_ids);
        return $bookingData;
    }

    private function updateSingleLayerBookingDetails($item,$booking_master_data,$booking_data){
        $bookingData['insert_data'] = [];
        $bookingData['update_data'] = [];
        $old_detail_ids = MrBookingDetail::where('booking_id',$booking_data->id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->booking_data as $data) {
            $adjustmentQty = is_numeric($data->adjustment_yds ?? null)
                ? (float) $data->adjustment_yds
                : 0;
            if($data->booking_qty > 0 || $adjustmentQty > 0)
            {
                $adjustmentInfo = [];

                if ($adjustmentQty > 0 && !empty($data->adjustment_stock)) {
                    foreach ($data->adjustment_stock as $stocks) {
                        foreach ($stocks as $st_info) {
                            if ($st_info->checked) {
                                $adjustmentInfo[] = [
                                    'roll' => $st_info->roll ?? null,
                                    'qty'  => (float) ($st_info->qty ?? 0),
                                ];
                            }
                        }
                    }
                }
                 if(isset($data->booking_detail_id) && !empty($data->booking_detail_id))
                {
                    $new_detail_ids[] = $data->booking_detail_id;
                    $bookingData['update_data'][] = [
                        'id' => $data->booking_detail_id,
                        'po_id' => $data->po_id ?? null,
                        'country_id' => $data->cnt_id ?? null,
                        'clr_id' => $data->clr_id ?? null,
                        'size_id' => $data->size_id ?? null,
                        'size_length' => $data->size_length ?? null,
                        'size_name' => $data->size_name ?? null,
                        'garment_qty' => $data->garments_qty,
                        'unit_consumption' => $data->unit_consumption,
                        'price' => $data->unit_price,
                        'price_variation' => $data->price_variation,
                        'req_qty' => $data->required_qty,
                        'qty' => $data->booking_qty,
                        'value' => $data->booking_value,
                        'req_value' => $data->required_value ?? null,
                        'percentage' => $data->percentage ?? null,
                        'extra_qty' => $data->extra_qty ?? null,
                        'po_details' => json_encode([]),
                    ];

                }else{
                    $bookingData['insert_data'][] = [
                        'booking_master_id' => $booking_master_data->id,
                        'booking_id' => $booking_data->id,
                        'art_id' => $data->mr_article_id ?? null,
                        'po_id' => $data->po_id ?? null,
                        'po_no' => null,
                        'country_id' => $data->cnt_id ?? null,
                        'crl_id' => $data->clr_id ?? null,
                        'clr_id' => $data->clr_id ?? null,
                        'tape_id' => null,
                        'size_id' => $data->size_id ?? null,
                        'size_name' => $data->size_name ?? null,
                        'mr_product_size_name' => null,
                        'size_length' => $data->size_length ?? null,
                        'shade_id' => null,
                        'tex_id' => null,
                        'brand' => null,
                        'garment_qty' => $data->garments_qty,
                        'unit_consumption' => $data->unit_consumption,
                        'req_qty' => $data->required_qty,
                        'qty' => $data->booking_qty,
                        'remaining_qty' => $data->required_qty - $data->booking_qty,
                        'price' => $data->unit_price,
                        'value' => $data->booking_value,
                        'req_value' => $data->required_value ?? null,
                        'remarks' => null,
                        'percentage' => $data->percentage ?? null,
                        'extra_qty' => $data->extra_qty ?? null,
                        'stock_booking_qty' => $adjustmentQty,
                        'stock_data'        => !empty($adjustmentInfo) ? json_encode($adjustmentInfo) : null,
                        'teeth_color' => null,
                        'puller_color' => null,
                        'teeth_color_reference' => null,
                        'puller_color_reference' => null,  
                    ];
                }
            }
            
        }
        $bookingData['remove_detail_ids'] = array_diff($old_detail_ids,$new_detail_ids);
        return $bookingData;
    }

    private function updateDoubleLayerBookingDetails($item,$booking_master_data,$booking_data){
        $bookingData['insert_data'] = [];
        $bookingData['update_data'] = [];
        $old_detail_ids = MrBookingDetail::where('booking_id',$booking_data->id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->booking_data as $data) {
            foreach ($data->sizes as $size) {
               
                if($size->booking_qty > 0)
                {
                    if(isset($size->booking_detail_id) && !empty($size->booking_detail_id))
                    {
                        $new_detail_ids[] = $size->booking_detail_id;
                        $bookingData['update_data'][] = [
                            'id' => $size->booking_detail_id,
                            'po_id' => $data->po_id ?? null,
                            'country_id' => $data->cnt_id ?? null,
                            'clr_id' => $data->clr_id ?? null,
                            'size_id' => $size->size_id ?? null,
                            'size_name' => $size->size_name ?? null,
                            'size_length' => $size->size_length ?? null,
                            'garment_qty' => $size->garments_qty,
                            'unit_consumption' => $size->unit_consumption,
                            'price' => $size->unit_price,
                            'price_variation' => $size->price_variation,
                            'req_qty' => $size->required_qty,
                            'qty' => $size->booking_qty,
                            'value' => $size->booking_value,
                            'req_value' => $size->required_value ?? null,
                            'percentage' => $size->percentage ?? null,
                            'extra_qty' => $size->extra_qty ?? null,
                            'po_details' => json_encode([]),
                        ];

                    }else{
                        $bookingData['insert_data'][] = [
                            'booking_master_id' => $booking_master_data->id,
                            'booking_id' => $booking_data->id,
                            'art_id' => null,
                            'po_id' => $data->po_id ?? null,
                            'po_no' => null,
                            'country_id' => $data->cnt_id ?? null,
                            'crl_id' => $data->clr_id ?? null,
                            'clr_id' => $data->clr_id ?? null,
                            'tape_id' => null,
                            'size_id' => $size->size_id ?? null,
                            'size_name' => $size->size_name ?? null,
                            'mr_product_size_name' => null,
                            'size_length' => $size->size_length ?? null,
                            'shade_id' => null,
                            'tex_id' => null,
                            'brand' => null,
                            'garment_qty' => $size->garments_qty,
                            'unit_consumption' => $size->unit_consumption,
                            'req_qty' => $size->required_qty,
                            'qty' => $size->booking_qty,
                            'remaining_qty' => $size->required_qty - $size->booking_qty,
                            'price' => $size->unit_price,
                            'value' => $size->booking_value,
                            'req_value' => $size->required_value ?? null,
                            'percentage' => $size->percentage ?? null,
                            'extra_qty' => $size->extra_qty ?? null,
                            'stitch_position' => null,
                            'stock_booking_qty' => null,
                            'stock_data'        => null,
                            'teeth_color' => null,
                            'puller_color' => null,
                            'teeth_color_reference' => null,
                            'puller_color_reference' => null,        
                        ];
                    }
                }
                
            }
           
        }
        $bookingData['remove_detail_ids'] = array_diff($old_detail_ids,$new_detail_ids);
        return $bookingData;
    }
    //End :: Booking Edit Data


    public function getArticles(int $supplier_id)
    {
        return DB::table('mr_article')->where('mr_supplier_sup_id',$supplier_id)->selectRaw("id,art_name as name")->get();
    }
    public function getBuyerItems(int $buyer_id){
        $buyer_items = DB::table('mr_buyer_items')->select('item_id', 'qty_seg')->whereNotNull('qty_seg')->where('buyer_id', $buyer_id)->get();
        return $buyer_items->isEmpty() ? [] : $buyer_items->keyBy('item_id')->map(function($q){
                return json_decode($q->qty_seg);
            })->toArray();
    }

    public function threadStockData($request)
    {
        if($request->unit_id == 1)
        {
            $stockData = DB::table('mbm_store_inventory.st_inventory as ss')
            ->join('mr_supplier_shades as s','ss.shade_id','s.id')
            ->join('mr_tex_count as t','ss.tex_id','t.id')
            ->join('mr_thread_brand as b','ss.thread_brand','b.id')
            ->where([
                'ss.unit_id' => $request->unit_id,
                'ss.sup_id' => $request->booking_supplier_id,
            ])
            ->where('ss.stock_qty','>',0)
            ->where('ss.tex_id','>',0)
            ->selectRaw("ss.shade_id,ss.tex_id,s.shade_name,b.name as brand_name,
            t.tex_name,t.length,t.tex_type,SUM(ss.stock_qty) as stock_qty,'0' as used_qty,
            CONCAT_WS('_',ss.shade_id,ss.tex_id,ss.thread_brand) as stock_key,'Thread' as item_name")
            ->groupBy('ss.shade_id','ss.tex_id','ss.thread_brand')
            ->get()
            ->keyBy('stock_key');
        }else{
            $stockData = [];
        }
        
        return $stockData;
    }
}