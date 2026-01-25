<?php
namespace App\Services\Merch;

use App\Models\Inventory\MrOrderBomCostingBooking;
use App\Models\Merch\MrBooking;
use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingFile;
use App\Models\Merch\MrBookingMaster;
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
    private $previousBookingBreakDownData = [];
    private $previousZipperBookingBreakDownData = [];
    private $previousBookingValue = [];
    private $orderLiabilityQty = [];
    private $unit_id = null;
    private $buyer_id = null;
    private $supplier_id = null;
    private $zipper_library_type = null;
    private $thread_library_type = null;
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
            DB::raw("ROUND((c.consumption * IFNULL(c.extra_percent,1)) / 100, 4) as extra_qty"),
            DB::raw("ROUND(((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption, 4) as unit_consumption"),
            DB::raw("ROUND(
                CASE 
                    WHEN i.ref_item = 'thread' AND c.size IS NOT NULL AND c.size > 0
                        THEN (
                            (
                                (c.consumption * IFNULL(c.extra_percent, 1)) / 100
                            ) + c.consumption
                        ) / c.size  * o.order_qty
                    ELSE
                        (
                            (
                                (c.consumption * IFNULL(c.extra_percent, 1)) / 100
                            ) + c.consumption
                        ) * o.order_qty
                END
            ) AS required_qty"),
            DB::raw("ROUND((((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption) * c.precost_unit_price, 4) as total_price"),
            DB::raw("ROUND((CASE 
                WHEN i.ref_item = 'thread' AND c.size IS NOT NULL AND c.size > 0
                    THEN (
                        (
                            (c.consumption * IFNULL(c.extra_percent, 1)) / 100
                        ) + c.consumption
                    ) / c.size  * o.order_qty
                ELSE
                    (
                        (
                            (c.consumption * IFNULL(c.extra_percent, 1)) / 100
                        ) + c.consumption
                    ) * o.order_qty
            END)*c.precost_unit_price, 2) as total_value"),
            DB::raw("null as standard_size"),DB::raw("null as standard_price"),DB::raw("null as increase_price"),
            'c.clr_id','c.size','scat.msubcat_name as sub_category_name','c.zipper_type'
            )
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->join('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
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
            ->whereIn('o.order_type',[1,2,3,5])
            ->whereIn('c.mr_supplier_sup_id', $request->mr_supplier_sup_id)
            ->get();
        return $query;
    }

    public function generateItemBookingData($request){
        $data['status'] = 'success';
        try {
            $this->buyer_id               = $request->buyer_id;
            $this->supplier_id            = $request->supplier_id;
            $this->thread_library_type    = $request->thread_library_type;
            $this->booking_items          = $request->items;

            $this->bookingPOColorData();//Get PO and Size Data
            $this->bookingLibraryData();//Get Lobrary Data
            $this->bookingPreviousData();//Get Order Wise Previous Booking Data
            
            //Set Library Data
            $data['uoms']                   = $this->uoms;
            $data['articles']               = $this->articles;
            $data['shades']                 = $this->shades;
            $data['brands']                 = $this->brands;
            $data['texes']                  = $this->texes;
            $data['tape_colors']            = $this->tape_colors;
            $data['article_measurements']   = $this->article_measurements;
            $data['zipper_booked_data']     = $this->previousZipperBookingBreakDownData;

            $articleIds = collect($this->articles)->pluck('id')->toArray();

            //Set Item Wise Booking Data
            foreach ($this->booking_items as &$item) {
                $groupKey                   = implode('_',[$item['bom_id'],$item['order_id'],$item['bom_type'],$item['mr_cat_item_id']]);
                $item['expand']             = true;
                $item['uom']                = (int)  $this->uoms[$item['costing_uom']]->id ?? '';
                $item['booked_value']       = isset($this->previousBookingValue[$groupKey]) ? $this->previousBookingValue[$groupKey] : 0;
                $item['remaining_value']    = number_format($item['total_value'] - $item['booked_value'],2,'.','');
                $item['mr_article_id']      = !in_array($item['mr_article_id'],$articleIds) ? null : (int) $item['mr_article_id'];
                $item['remarks']            = null;
                $item['booking_data']       = [];
                $item_id = $item['mr_cat_item_id'];
                if(in_array($item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    // $item['uom']  = (int) 8;
                    $booking_data = $this->threadBookingData($item);//Get Thread Booking Data
                    
                }elseif (in_array($item_id,[26,189,586,636])) //26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    $booking_data = $this->zipperBookingData($item);//Get Zipper Booking Data
                }else{
                    $booking_data = $this->otherItemsBookingData($item);//Get Other Item Booking Data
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
                if(count($po_ids) > 0){
                    if($item['group_key'] == 'custom')
                    {
                        $item['color_data']     = collect($item['po_data'])->map(function($clr) {
                                                            return ['clr_id' => $clr->clr_id, 'clr_name' => $clr->color_text,'po_id' => $clr->po_id];
                                                        })->values()->toArray();
                        $item['size_data']      = collect($this->poWiseSizeData)->whereIn('po_id', $po_ids)->map(function($size) {
                                                                return ['size_id' => $size->size_id, 'size_name' => $size->size_name,'po_id' => $size->po_id];
                                                            })->values()->toArray();
                        $item['country_data']   = collect($item['po_data'])->map(function($cnt) {
                                                                return ['cnt_id' => $cnt->cnt_id, 'cnt_name' => $cnt->cnt_name,'po_id' => $cnt->po_id];
                                                            })->values()->toArray();
                    }
                    
                    $item['po_exists']          = true;
                }else{
                    if($item['group_key'] == 'custom')
                    {
                        $item['color_data']     = collect($this->styleWiseColorData[$item['stl_id']] ?? [])->pluck('color_text','clr_id')->map(function($clr_name, $clr_id) {
                                                                return ['clr_id' => $clr_id, 'clr_name' => $clr_name];
                                                            })->values()->toArray();
                        $item['size_data']      = collect($this->styleWiseSizeData[$item['stl_id']] ?? [])->pluck('size_name','size_id')->map(function($size_name, $size_id) {
                                                                return ['size_id' => $size_id, 'size_name' => $size_name];
                                                            })->values()->toArray();
                        $item['country_data']   = [];
                    }
                    $item['po_exists']          = false;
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

    private function bookingPreviousData(){
        $bookingBomIds = collect($this->booking_items)->pluck('bom_id')->unique()->toArray();
        $bookingData = DB::table('mr_booking as mb')
        ->join('mr_booking_masters as bm','mb.mr_booking_id','bm.mr_booking_id')
        ->whereIn('mb.mr_order_bom_costing_booking_id',$bookingBomIds)
        ->selectRaw("bm.id,mb.mr_order_bom_costing_booking_id as bom_id,mb.booking_type as bom_type,mb.order_id,mb.mr_cat_item_id as item_id,mb.booking_value as value,
        CONCAT_WS('_',mb.mr_order_bom_costing_booking_id,mb.order_id,mb.booking_type,mb.mr_cat_item_id) as group_key")
        ->get();

        $piData = DB::table('cm_pi_details as cpd')
            ->join('cm_pi_master as cpm','cpd.pi_id','cpm.id')
            ->whereIn('cpm.booking_master_id',collect($bookingData)->pluck('id')->all())
            ->whereIn('cpd.mr_order_bom_costing_booking_id',collect($bookingData)->pluck('bom_id')->all())
            ->selectRaw("cpm.booking_master_id,cpm.id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id as item_id,cpd.pi_value as value,cpm.ref_pi_id,
            CONCAT_WS('_',cpd.mr_order_bom_costing_booking_id,cpd.order_id,cpd.bom_type,cpd.mr_cat_item_id) as group_key")
            ->get();

        $regularPi        = collect($piData)->whereNull('ref_pi_id');
        $revisionPi       = collect($piData)->whereNotNull('ref_pi_id');
        $regularPi        = collect($regularPi)->whereNotIn('id',collect($revisionPi)->pluck('ref_pi_id')->unique()->all());
        $booking_items    = collect($bookingData)->whereNotIn('id',collect($piData)->pluck('booking_master_id')->unique()->all());
        
        $this->previousBookingValue  =  collect($regularPi)->merge($revisionPi)->merge($booking_items)->groupBy('group_key')->map(function($q){
            return collect($q)->sum('value');
        })->toArray();

        $previouslyBookedbomIds = collect($bookingData)->pluck('bom_id')->unique()->filter()->values();
        $getItemNames = collect($this->booking_items)->pluck('item')->unique()->toArray();

        if ($previouslyBookedbomIds->isNotEmpty()) {
            $this->previousBookingBreakDownData = DB::table('mr_booking as b')
                ->select([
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
                    DB::raw('CONCAT_WS("-", COALESCE(bd.crl_id, 0), COALESCE(bd.shade_id, 0), COALESCE(bd.tex_id, 0)) as clr_shade_tex_id'),
                    DB::raw('CONCAT_WS("-", COALESCE(bd.crl_id, 0), COALESCE(bd.tex_id, 0)) as clr_tex_id'),
                    DB::raw('CONCAT_WS("-", COALESCE(bd.crl_id, 0), COALESCE(bd.size_id, 0)) as clr_size_id'),
                    DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.size_id, 0)) as po_size_id'),
                ])
                ->leftJoin('mr_booking_details as bd', 'b.id', '=', 'bd.booking_id')
                ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                ->get()
                ->groupBy('bom_id');
            if(array_intersect($getItemNames, ['Zipper','Hidden Zipper','Drawcord','Draw Cord'])) {
                $zipperOldBooking = DB::table('mr_booking as b')
                    ->select([
                        'b.mr_order_bom_costing_booking_id as bom_id',
                        DB::raw('bd.booking_qty as booked_qty'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.clr_id, 0),COALESCE(bd.tape_id,0), COALESCE(bd.size_length, 0)) as booking_key'),
                    ])
                    ->join('mr_booking_size_details as bd', 'b.id', '=', 'bd.booking_id')
                    ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                    ->get();
                $zipperNewBooking = DB::table('mr_booking as b')
                    ->select([
                        'b.mr_order_bom_costing_booking_id as bom_id',
                        DB::raw('bd.qty as booked_qty'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.clr_id, 0),COALESCE(bd.tape_id,0), COALESCE(bd.size_length, 0)) as booking_key'),
                    ])
                    ->join('mr_booking_details as bd', 'b.id', '=', 'bd.booking_id')
                    ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                    ->get();
                $this->previousZipperBookingBreakDownData = collect($zipperOldBooking)->merge($zipperNewBooking)->groupBy('bom_id')->map(function($q){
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
            clr.clr_id,clr.clr_name,clr.clr_addt_name,CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,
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
        $this->articles   = DB::table('mr_article')->where('mr_supplier_sup_id',$this->supplier_id)->selectRaw("id,art_name as name")->get();
        if(!empty(array_intersect($itemIds,[26,189,586,636])))
        {
            $this->tape_colors            = DB::table('mr_tape_color')->select('id', 'tape_color as name')->where('supplier_id', $this->supplier_id)->whereNull('deleted_at')->whereNotNull('tape_color')->get();
            $this->article_measurements   = DB::table('mr_zipper_article_size')->select('id', 'standard_size','standard_price','increment_price','mr_article_id')->whereNull('deleted_at')->get()->keyBy('mr_article_id');
        }
        if(!empty(array_intersect($itemIds,[38,167,632])))
        {
            $this->shades   = DB::table('mr_supplier_shades')->select('id', 'shade_name as name')->where('supplier_id', $this->supplier_id)->whereNull('deleted_at')->whereNotNull('shade_name')->get();
            $this->brands   = DB::table('mr_thread_brand')->select('id', 'name')->whereNull('deleted_at')->whereNotNull('name')->get();
            $this->texes    = DB::table('mr_tex_count')->select('id', 'tex_name as name','length','price','dcore_price','tex_type',DB::raw("CONCAT(tex_name,' (',length,'M)') as tex_length"))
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
            $po_clr_data['tape_id']             = null;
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

    private function sizeGroupingData($item, $data){
        $style_reference = $item['stl_product_name'];
        $style_no = $item['stl_no'];
        $size_list = $data->groupBy('size_name', true)->map(function($q,$k) use ($item, $style_reference,$style_no) {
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
                $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('style_reference', $style_reference)->where('size', $size)->first() : '';
                if (!$measurement) {
                    $measurement = $k || $k == '0' ? collect($this->size_measurements)->where('style_reference', $style_no)->where('size', $size)->first() : '';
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
            $size_data->extra_qty = $item['extra_qty'];
            $size_data->unit_price = $item['unit_price'];
            $size_data->total_price = $item['total_price'];
            $size_data->price_variation = number_format($item['unit_price'] - $item['total_price'], 4, '.', '');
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
                } elseif ($size_data->garments_qty > 30 && $size_data->garments_qty <= 100) {
                    $size_data->required_qty = (int)ceil($size_data->garments_qty + 5);
                }else{
                    $size_data->required_qty = (int)ceil($size_data->garments_qty);
                }

                $size_data->booked_qty = 0;
                $size_data->booking_qty = $size_data->required_qty;
                $size_data->booking_max_qty = $size_data->required_qty;
                // if (isset($zipperBookingBreakDown[$bd->id])) {
                //     $groupKeBook = $zipperBookingBreakDown[$bd->id];
                    // dd($groupKeBook);
                //     $sums = [];
                //     if ($bd->library_type == '1') {
                //         // Group and sum by po_clr_size
                //         foreach ($groupKeBook as $item) {
                //             $key = $item->po_clr_size;
                //             $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                //         }
                //         $poClrSizeId = ($sg->po_id ?? 0) . '-' . ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);
                //         if (isset($sums[$poClrSizeId])) {
                //             $sg->booked_qty = $sums[$poClrSizeId];
                //         }

                //     } elseif ($bd->library_type == '2') {
                //         // Group and sum by clr_size_id (composite key)
                //         foreach ($groupKeBook as $item) {
                //             $key = $item->clr_size;
                //             $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                //         }

                //         $clrSizeId = ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);

                //         if (isset($sums[$clrSizeId])) {
                //             $sg->booked_qty = $sums[$clrSizeId];
                //         }
                //     }
                //     // Final quantity calculation
                //     if (!empty($sg->booked_qty) && $sg->booked_qty > 0) {
                //         $sg->booking_max_qty = max(0, $sg->required_qty - $sg->booked_qty);
                //         $sg->booking_qty = max(0, $sg->booking_qty - $sg->booked_qty);
                //     }
                // }
                // $size_data->price_variation = 0;
                $size_data->booking_value = number_format((float)$size_data->booking_qty * $size_data->unit_price, 2, '.', '');
                $size_data->required_value = $size_data->booking_value;
                $size_data->teeth_color = '';
                $size_data->teeth_color_reference = '';
                $size_data->puller_color = '';
                $size_data->puller_color_reference = '';
            }elseif ($item['zipper_type'] == 2) {
                $size_data->required_qty = round($size_data->unit_consumption * $size_data->garments_qty);
                $size_data->booked_qty = 0;
                $size_data->booking_qty = $size_data->required_qty;
                $size_data->required_value = number_format($size_data->required_qty * $size_data->unit_price, 2, '.', '');
                $size_data->booking_value = $size_data->required_value;
            }
            $size_data->percentage          = null;
            $size_data->extra_qty          = null;
            return $size_data;
        })->sortBy('size_name');
        if(in_array($item['zipper_type'], [1, 2]))
        {
            return collect($size_list)->values();
        }else{
            $size_group = collect($size_list)->groupBy('size_length')->map(function ($s) {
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
                $sg->extra_qty = $s[0]->extra_qty;
                $sg->unit_price = $s[0]->unit_price;
                $sg->total_price = $s[0]->total_price;
                $sg->price_variation = number_format($sg->unit_price - $sg->total_price, 4, '.', '');
                $sg->booked_qty = 0;
                $sg->required_qty = round($sg->garments_qty * $sg->unit_consumption);
                $sg->booking_qty = $sg->required_qty;
                $sg->percentage          = null;
                $sg->extra_qty          = null;
                // if (isset($zipperBookingBreakDown[$bd->id])) {
                //     $groupKeBook = $zipperBookingBreakDown[$bd->id];
                //     // dd($groupKeBook);
                //     $sums = [];
                //     if ($bd->library_type == '1') {
                //         // Group and sum by po_clr_size
                //         foreach ($groupKeBook as $item) {
                //             $key = $item->po_clr_size;
                //             $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                //         }
                //         $poClrSizeId = ($sg->po_id ?? 0) . '-' . ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);
                //         if (isset($sums[$poClrSizeId])) {
                //             $sg->booked_qty = $sums[$poClrSizeId];
                //         }

                //     } elseif ($bd->library_type == '2') {
                //         // Group and sum by clr_size_id (composite key)
                //         foreach ($groupKeBook as $item) {
                //             $key = $item->clr_size;
                //             $sums[$key] = ($sums[$key] ?? 0) + ($item->booked_qty ?? 0);
                //         }

                //         $clrSizeId = ($cs->clr_id ?? 0) . '-' . ($sg->size_name ?? 0);

                //         if (isset($sums[$clrSizeId])) {
                //             $sg->booked_qty = $sums[$clrSizeId];
                //         }
                //     }
                //     // Final quantity calculation
                //     if (!empty($sg->booked_qty) && $sg->booked_qty > 0) {
                //         $sg->booking_max_qty = max(0, $sg->req_qty - $sg->booked_qty);
                //         $sg->booking_qty = max(0, $sg->booking_qty - $sg->booked_qty);
                //     }
                // }
                $sg->booking_value = number_format((float)$sg->booking_qty * $sg->unit_price, 2, '.', '');
                $sg->required_value = $sg->booking_value;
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

    private function otherItemsBookingData($item){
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
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $poData);
                        return $data;
                    }

                    $styleData = collect($this->styleWiseColorData[$item['stl_id']] ?? []);
                    if($styleData->isNotEmpty()) {
                        $data['values'] = $this->single_layer_booking_data($data['group_key'],$item, $styleData);
                        return $data;
                    }
                }
            }
            $data['status'] = 'error';
            $data['message'][] = 'No '.(implode(' & ',$group)).' data found for order : ' . $item['order_code'] . ' and item : ' . $item['item'];
            return $data;
        }
        return $data;
    }

    private function default_booking_data($item){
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
        $data['booked_qty']         = isset($this->previousBookingBreakDownData[$item['bom_id']]) ? $this->previousBookingBreakDownData[$item['bom_id']]->sum('booked_qty') : 0;
        $data['booking_qty']        = $data['required_qty'] - $data['booked_qty'];
        $data['booking_value']      = number_format($data['booking_qty'] * $data['unit_price'],2,'.','');
        $data['required_value']     = $data['booking_value'];
        $data['percentage']         = null;
        $data['extra_qty']          = null;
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

    private function single_layer_booking_data($groupKey, $item, $data){
        return $data->groupBy($groupKey)->map(function($grp) use ($groupKey,$item) {
            $grp_data                     = [];
            $grp_info                     = $grp->first();
            $grp_data['po_id']            = $grp_info->po_id ?? null;
            $grp_data['po_no']            = $grp_info->po_no ?? null;
            $grp_data['cnt_id']           = $grp_info->cnt_id ?? null;
            $grp_data['cnt_name']         = $grp_info->cnt_name ?? null;
            $grp_data['clr_id']           = $grp_info->clr_id ?? null;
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
            $grp_data['required_qty']     = round($grp_data['unit_consumption'] * $grp_data['garments_qty']);
            $grp_data['booked_qty']       = 0;
            $grp_data['booking_qty']      = $grp_data['required_qty'] - $grp_data['booked_qty'];
            $grp_data['booking_value']    = round($grp_data['unit_price'] * $grp_data['booking_qty'],2);
            $grp_data['required_value']   = $grp_data['booking_value'];
            $grp_data['expand']           = true;
            $grp_data['percentage']       = null;
            $grp_data['extra_qty']        = null;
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
            $group_data['global_consumption']   = $item['unit_consumption'];
            $item['zipper_type']                = $secondGroupKey == 'size_length' ? 0 : 2;
            $sizes                              = $grp_info->po_id ? collect($sizeData)->whereIn('po_id', $grp->pluck('po_id')->unique()->toArray()) : $sizeData;
            $group_data['sizes']                = $this->sizeGroupingData($item, $sizes);
            $group_data['unit_price']           = $item['unit_price'];
            $group_data['global_price']         = $item['unit_price'];
            $group_data['total_price']          = $item['total_price'];
            $group_data['price_variation']      = number_format($item['unit_price'] - $item['total_price'],4,'.','');
            $group_data['required_qty']         = collect($group_data['sizes'])->sum('required_qty');
            $group_data['booked_qty']           = collect($group_data['sizes'])->sum('booked_qty');
            $group_data['booking_qty']          = collect($group_data['sizes'])->sum('booking_qty');
            $group_data['global_booking_qty']   = $group_data['booking_qty'];
            $group_data['booking_value']        = number_format(collect( $group_data['sizes'])->sum('booking_value'),2,'.','');
            $group_data['required_value']       = $group_data['booking_value'];
            $group_data['expand']               = true;
            $group_data['percentage']           = null;
            $group_data['extra_qty']            = null;
            return $group_data;
        })->values()->toArray();
    }

    //Start :: Store Booking Data
    private function generateBookingNo(){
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
        DB::beginTransaction();
        try {
            $random_code  = $request->random_code;
            if (session()->has('booking_random_code') && session('booking_random_code') === $random_code) {
                $data['message'] = 'Duplicate server request detected.';
                return $data;
            }
            session(['booking_random_code' => $random_code]);
            $booking_form_data = json_decode($request->data);
            // dd($booking_form_data);
            $this->unit_id = $booking_form_data->unit_id;
            $this->buyer_id = $booking_form_data->mr_buyer_b_id;
            $this->zipper_library_type = $booking_form_data->zipper_library_type;
            $this->thread_library_type = $booking_form_data->thread_library_type;
            $userId = auth()->id();
            $folder_name  = 'booking-files/'.date('Y').'/'.date('m').'/';
            $file_names   = [];
            $booking_master_data = MrBookingMaster::create(collect($booking_form_data)->only([
                "category","unit_id","notify_unit_id","mr_buyer_b_id","booking_supplier_id","total_booking_qty",
                "total_booking_value","delivery_date","currency_id","zipper_library_type","thread_library_type"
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

            $bom_ids = collect($booking_form_data->items)->pluck('bom_id')->unique()->toArray();
            $previousBookings = MrBooking::whereIn('mr_order_bom_costing_booking_id',$bom_ids)
            ->selectRaw('mr_order_bom_costing_booking_id, SUM(booking_qty) as booked_qty')
            ->groupBy('mr_order_bom_costing_booking_id')        
            ->pluck('booked_qty','mr_order_bom_costing_booking_id');

            foreach ($booking_form_data->items as $i => $item) {
                //Booking Info
                $booking_info = ['booking_master_id' => $booking_master_data->id, 'mr_booking_id' => $booking_master_data->mr_booking_id] + $this->booking_data($item);
                $booking_data = MrBooking::create($booking_info);
                if(!$booking_data){
                    DB::rollBack();
                    return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                }

                $total_booked_qty = ($previousBookings[$item->bom_id] ?? 0) + $item->total_booking_qty;
                MrOrderBomCostingBooking::where('id',$item->bom_id)->update([
                    'booking_qty' => $total_booked_qty,
                    'booking_status' => $total_booked_qty >= $item->required_qty ? 1 : 2,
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
                    $details_data = MrBookingDetail::insert($details_info);
                    if(!$details_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking details creation failed!';
                    }
                }
                
                //Booking Files Upload
                if ($request->hasFile("files.$i")) {
                    foreach ($request->file("files.$i") as $uploadedFile) {
                        $file_names[] = [
                            'file'       => $this->upload_file($uploadedFile,$folder_name),
                            'bm_id'      => $booking_master_data->id,
                            'b_id'       => $booking_data->id,
                            'created_by' => $userId,
                        ];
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

    private function booking_data($item){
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
            'booking_unit_price' => $item->total_booking_price,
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

    private function storeThreadBookingDetails($item,$booking_master_data,$booking_data,$userId){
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
                                'po_id' => $color->po_id,
                                'clr_id' => $color->clr_id,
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
                                'remarks' => $shade->remarks,
                                'percentage' => $tex->percentage,
                                'extra_qty' => $tex->extra_qty,
                                // 'stock_data' => json_encode($stockData),
                                'stock_booking_qty' => $tex->stock_booking_qty ?? 0,                          
                            ];
                        }
                    }
                }
            }
        }
        return $details_data;
    }

    private function storeZipperBookingDetails($item,$booking_master_data,$booking_data,$userId){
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
                        'po_id' => $color->po_id,
                        'po_no' => $color->po_no,
                        'clr_id' => $color->clr_id,
                        'tape_id' => $color->tape_id,
                        'size_name' => $size->size_name,
                        'garment_qty' => $size->garments_qty,
                        'mr_product_size_name' => $size->mr_product_size_name,
                        'mr_product_size_id' => $size->mr_product_size_id,
                        'mr_product_size_qty' => $size->mr_product_size_qty,
                        'unit_consumption' => $size->unit_consumption,
                        'percentage' => $size->percentage,
                        'extra_qty' => $size->extra_qty,
                        'price' => $size->unit_price,
                        'qty' => $size->booking_qty,
                        'req_qty' => $size->required_qty,
                        'remaining_qty' => $size->required_qty - $size->booking_qty,
                        'booking_status' => $size->required_qty <= $size->booking_qty ? 1 : 2,
                        'req_value' => $size->required_value,
                        'value' => $size->booking_value,
                        'teeth_color' => $size->teeth_color,
                        'puller_color' => $size->puller_color,
                        'teeth_color_reference' => $size->teeth_color_reference,
                        'puller_color_reference' => $size->puller_color_reference,
                        'size_length' => $size->size_length,
                        'po_details' => json_encode([]),
                    ];
                }
                
            }  
        }
        return $details_data;
    }

    private function storeSingleLayerBookingDetails($item,$booking_master_data,$booking_data){
        $details_data = [];
        foreach ($item->booking_data as $data) {
            if($data->booking_qty > 0)
            {
                $details_data[] = [
                    'booking_master_id' => $booking_master_data->id,
                    'booking_id' => $booking_data->id,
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
                    'req_value' => $data->required_value,
                    'percentage' => $data->percentage ?? null,
                    'extra_qty' => $data->extra_qty ?? null,
                    'po_details' => json_encode([]),
                ];
            }
            
        }
        return $details_data;
    }

    private function storeDoubleLayerBookingDetails($item,$booking_master_data,$booking_data){
        $details_data = [];
        foreach ($item->booking_data as $data) {
            foreach ($data->sizes as $size) {
                if($size->booking_qty > 0)
                {
                    $details_data[] = [
                        'booking_master_id' => $booking_master_data->id,
                        'booking_id' => $booking_data->id,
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
                        'req_value' => $size->required_value,
                        'percentage' => $size->percentage ?? null,
                        'extra_qty' => $size->extra_qty ?? null,
                        'po_details' => json_encode([]),
                    ];
                }
                
            }
           
        }
        return $details_data;
    }
     //End :: Store Booking Data

}