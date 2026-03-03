<?php
namespace App\Services\Merch;

use App\Models\Commercial\CmPiMaster;
use App\Models\Inventory\MrCatItem;
use App\Models\Inventory\MrOrderBomCostingBooking;
use App\Models\Merch\CmPiDetail;
use App\Models\Merch\CmPiSizeDetail;
use App\Models\Merch\CmPiZipperDetail;
use App\Models\Merch\MrBooking;
use App\Models\Merch\MrBookingDetail;
use App\Models\Merch\MrBookingMaster;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\MrFile;
use App\Notifications\Merch\PITTPaymentApprovalNotification;
use App\Services\Merch\NewBookingService;
use App\Traits\FileUpload;
use App\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class NewPIService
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

    private $bookingMasterIDs = [];
    private $orderWisePOData = [];
    private $poWiseSizeData = [];
    private $styleWiseColorData = [];
    private $styleWiseSizeData = [];
    private $previousBookingBreakDownData = [];
    private $previousZipperBookingBreakDownData = [];
    private $previousBookingValue = [];
    private $orderLiabilityQty = [];
    private $unit_id = null;
    private $notify_unit_id = null;
    private $buyer_id = null;
    private $supplier_id = null;
    private $currency_id = null;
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
    private $pi_master_id = null;

    protected $newBookingService;
    public function __construct(NewBookingService $newBookingService)
    {
        $this->newBookingService = $newBookingService;
    }

    public function attributes(){
        $units        = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->selectRaw("hr_unit_id as id,hr_unit_short_name as name")->orderBy("hr_unit_id","asc")->get()->keyBy('id')->toArray();
        $buyers       = DB::table('mr_buyer')->selectRaw("b_id as id,b_name as name")->orderBy("b_name","asc")->get()->keyBy('id')->toArray();
        $suppliers    = DB::table('mr_supplier')->selectRaw("sup_id as id,sup_name as name,sup_type")->orderBy("sup_name","asc")->where('status', 1)->get()->keyBy('id')->toArray();
        $uoms         = DB::table('uom')->selectRaw("id,measurement_name as name,measurement_short_name as short_name")->get()->keyBy('id')->toArray();
        $currencies   = DB::table('currencies')->selectRaw("id,CONCAT(currency_name,' (',currency_symbol,')') as name,currency_symbol")->get()->keyBy('id')->toArray();
        $shipping_modes = DB::table('mbmcomm.setup_shipping_mode')->select('id','shipping_mode_name as name')->get()->keyBy('id');
        return compact('units','buyers','suppliers','uoms','currencies','shipping_modes');
    }
    //Start :: PI Create
    private function bookingData(array $mr_booking_id)
    {
        $data['status'] = 'success';
        $bookingMaster = DB::table('mr_booking_masters as bm')
            ->join('mr_booking as b','b.booking_master_id','bm.id')
            // ->join('mr_order_bom_costing_booking AS bom', 'b.mr_order_bom_costing_booking_id', 'bon.id')
            ->join('mr_order_entry as o', 'b.order_id', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
            ->join('mr_cat_item as i', 'b.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_material_sub_cat as scat', 'i.mr_material_sub_cat_id', 'scat.msubcat_id')
            ->leftJoin('mr_article as a', 'b.art_id', 'a.id')
            ->leftJoin('mr_season as se', 'o.mr_season_se_id', 'se.se_id')
            ->whereIn('bm.mr_booking_id',$mr_booking_id)
            ->where('bm.new_booking',1)
            ->where('bm.status','<>',1)
            ->selectRaw("bm.id as booking_master_id,bm.mr_booking_id,bm.unit_id,bm.mr_buyer_b_id,bm.booking_supplier_id,bm.notify_unit_id,b.id as booking_id,
            bm.thread_library_type,bm.zipper_library_type,bm.currency_id,b.mr_order_bom_costing_booking_id as bom_id,b.mr_cat_item_id,i.ref_item,
            b.mr_cat_item_mcat_id,i.item_name as item,b.art_id as mr_article_id,a.art_name,o.order_id,o.order_code, o.order_qty,
             o.costing_status, o.mr_season_se_id, o.order_delivery_date, o.order_type, o.sales_contract_id,b.booking_type,
             b.mr_material_color_id as clr_id,s.stl_id, s.stl_no,s.stl_product_name,sc.lc_contract_no,b.qty as booking_garments_qty,b.qty as pi_garments_qty,
             (b.booking_qty-IFNULL(b.pi_qty,0)) as booking_qty,(b.booking_qty-IFNULL(b.pi_qty,0)) as pi_qty,
             (b.booking_value-IFNULL(b.pi_value,0)) as booking_value,(b.booking_value-IFNULL(b.pi_value,0)) as pi_value,
             b.booking_unit_price as total_price,b.booking_unit_price as unit_price,b.uom,
             b.booking_consumption as booking_unit_consumption,b.booking_consumption as pi_unit_consumption,b.depends_on,se.se_name,b.group_key,b.standard_size,b.standard_price,
             b.increase_price,b.thread_brand,b.po_exists,CONCAT_WS('_',b.mr_order_bom_costing_booking_id,b.group_key) as bom_group_key")
            ->get();
        if($bookingMaster->isEmpty())
        {
            $this->error_msg  = array_merge($this->error_msg,['No booking data found.']);
            $data['status'] = 'error';
            return $data;
        }
        $this->unit_id        = $bookingMaster->pluck('unit_id')->unique()->filter()->toArray();
        $this->notify_unit_id = $bookingMaster->pluck('notify_unit_id')->unique()->filter()->toArray();
        $this->buyer_id       = $bookingMaster->pluck('mr_buyer_b_id')->unique()->filter()->toArray();
        $this->supplier_id    = $bookingMaster->pluck('booking_supplier_id')->unique()->filter()->toArray();
        $this->currency_id    = $bookingMaster->pluck('currency_id')->unique()->filter()->toArray();
        $data['booking_data'] = $bookingMaster;
        return $data;
    }

    private function bookingChildData()
    {
        $booking_child  = DB::table('mr_booking_details as bd')
                        ->whereIn('bd.booking_master_id',$this->bookingMasterIDs)
                        ->leftJoin('mr_purchase_order as po','bd.po_id','po.po_id')
                        ->leftJoin('mr_material_color as clr','bd.clr_id','clr.clr_id')
                        ->leftJoin('mr_country as cnt','bd.country_id','cnt.cnt_id')
                        ->leftJoin('mr_tape_color as tc','bd.tape_id','tc.id')
                        ->leftJoin('mr_supplier_shades as s','bd.shade_id','s.id')
                        ->leftJoin('mr_thread_brand as b','bd.brand','b.id')
                        ->leftJoin('mr_tex_count as t','bd.tex_id','t.id')
                        ->selectRaw("bd.id,bd.booking_master_id,bd.booking_id,bd.clr_id,bd.size_id,clr.clr_name,clr.clr_addt_name,
                        CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,tc.tape_color,s.shade_name,b.name as brand_name,CONCAT(t.tex_name,' (',t.length,'M)') as tex_name,t.length,
                        bd.size_length,bd.shade_id,bd.brand,bd.tex_id,bd.tape_id,bd.po_id,bd.country_id as cnt_id,bd.po_no as zipper_po_no,po.po_no,
                        bd.unit_consumption,bd.size_name,cnt.cnt_name,bd.garment_qty as booking_garments_qty,bd.garment_qty as pi_garments_qty,
                        bd.teeth_color_reference,bd.puller_color_reference,bd.teeth_color,bd.puller_color,bd.mr_product_size_name,
                        (bd.qty-IFNULL(bd.pi_qty,0)) as booking_qty,(bd.qty-IFNULL(bd.pi_qty,0)) as pi_qty,bd.stitch_position,
                        (bd.value-IFNULL(bd.pi_value,0)) as booking_value,(bd.value-IFNULL(bd.pi_value,0)) as pi_value,
                        bd.price as total_price,bd.price as unit_price,bd.remarks,
                        CONCAT_WS('_',IFNULL(bd.tex_id,0),bd.unit_consumption,IFNULL(bd.remarks,0),bd.price) as tex_id_unit_consumption,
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
                        ->get();
        return $booking_child;
    }

    public function generateItemPIData($request)
    {
        $data['status'] = 'error';
        try {

            $mr_booking_id = $request->mr_booking_id ?? [];
            if(count($mr_booking_id) === 0)
            {
                $this->error_msg  = array_merge($this->error_msg,['Please enter booking no to generate PI.']);
                $data['message']  = $this->error_msg;
                return $data;
            }

            $booking_data = $this->bookingData($mr_booking_id);
            if($booking_data == 'error')
            {
                $data['message']  = $this->error_msg;
                return $data;
            }
            $bookingData = $booking_data['booking_data'];
            $this->bookingMasterIDs = $bookingData->pluck('booking_master_id')->toArray();
            $orderIDs = $bookingData->pluck('order_id')->unique()->filter()->toArray();
            $data['sales_contracts'] = DB::table('cm_sales_contract_amend as a')
                    ->join('cm_sales_contract as s','a.cm_sales_contract_id','s.id')
                    ->select(DB::raw('max(a.id) as sc_amend_id'), 's.id',DB::raw("COALESCE(s.ref_contract_no,s.lc_contract_no) as lc_contract_no"))
                    ->where('a.lock_status', 1)
                    ->where('s.mr_buyer_b_id',$this->buyer_id)
                    // ->whereNull('s.close_date')
                    ->groupBy('a.cm_sales_contract_id')
                    ->orderBy('a.id', 'desc')
                    ->get()
                    ->keyBy('id');

            $bookingData = collect($bookingData)->groupBy('bom_group_key')->map(function($q){
                $booking_info                         = $q->first();
                $booking_info->booking_master_id      = $q->pluck('booking_master_id')->toArray();
                $booking_info->mr_booking_id          = $q->pluck('mr_booking_id')->toArray();
                $booking_info->booking_id             = $q->pluck('booking_id')->toArray();
                $booking_info->booking_garments_qty   = 0;
                $booking_info->pi_garments_qty        = 0;
                $booking_info->booking_qty            = $q->sum('booking_qty');
                $booking_info->pi_qty                 = $booking_info->booking_qty;
                $booking_info->booking_value          = number_format($q->sum('booking_value'),2,'.','');
                $booking_info->pi_value               = $booking_info->booking_value;
                $booking_info->total_price            = $booking_info->booking_qty > 0 ? number_format($booking_info->booking_value/$booking_info->booking_qty,4,'.','') : 0;
                $booking_info->unit_price             = $booking_info->total_price;
                $booking_info->booking_consumption    = 0;
                $booking_info->pi_consumption         = 0;
                $booking_info->uom         = $booking_info->uom ? (int) $booking_info->uom : null;
                $booking_info->expand      = true;
                return $booking_info;
            })->values();
            $data['default_contract_id'] = $bookingData->sortByDesc('booking_value')->first()->sales_contract_id ?? null;
            if(count($this->unit_id) == 1 && count($this->buyer_id) == 1 && count($this->supplier_id) == 1)
            {
                $bookingChildData = $this->bookingChildData();
                foreach ($bookingData as $key => &$item) {
                    $item->change_status  = false;
                    $item->expand  = true;
                    $item->hs_code = null;
                    $item->pi_data = [];
                    $item->columns = [];
                    $item_id = $item->mr_cat_item_id;
                    $booking_child = $bookingChildData->whereIn('booking_id',$item->booking_id)->values() ?? [];
                    if(in_array($item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                    {
                        $firstGroupKey  =  'clr_name';
                        $secondGroupKey = $item->thread_library_type == 1 ? 'shade_id_remarks' : 'shade_id';
                        $pi_data = $this->threadPICreateData($firstGroupKey,$secondGroupKey,$booking_child,$item);//Get Thread Booking Data
                        $item->pi_data  = $pi_data['values'];
                        $item->layers = 2;
                    }elseif (in_array($item_id,[26,189,586,636])) //26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                    {
                        $firstGroupKey  = $item->zipper_library_type == 2 ? 'clr_name_tape_id' : 'po_id_clr_id_tape_id';
                        $secondGroupKey = 'size_length';
                        $item->pi_data = $this->doubleLayerPiCreateData($firstGroupKey,$secondGroupKey,$booking_child,$item);
                        $item->layers = 2;
                    }else{
                        $pi_data = $this->otherItemsPICreateData($item,$booking_child);
                        $item->pi_data                      = $pi_data['values'];
                        $item->layers                       = $pi_data['layers'] ?? 1;
                        $item->columns                      = $pi_data['columns'] ?? [];
                    }

                    $item->booking_garments_qty       = collect($item->pi_data)->sum('booking_garments_qty') ?? 0;
                    $item->pi_garments_qty            = $item->booking_garments_qty;
                    $item->booking_unit_consumption   = number_format(collect($item->pi_data)->avg('booking_unit_consumption') ?? 0,4, '.', '');
                    $item->pi_unit_consumption        = $item->booking_unit_consumption;
                    $item->booking_qty                = collect($item->pi_data)->sum('booking_qty') ?? 0;
                    $item->pi_qty                     = $item->booking_qty;
                    $item->booking_value              = number_format(collect($item->pi_data)->sum('booking_value') ?? 0, 2, '.', '');
                    $item->pi_value                   = $item->booking_value;
                    $item->unit_price                 = $item->pi_qty > 0 ? number_format($item->pi_value/$item->pi_qty,4,'.','') : 0;
                    $item->total_price                = $item->unit_price;
                    $item->price_variation            = number_format($item->unit_price - $item->total_price,4,'.','');
                    $item->hs_code                    = null;
                }
                $data['items']            = $bookingData;
                $data['unit_id']          = $this->unit_id[0] ?? null;
                $data['notify_unit_id']   = $this->notify_unit_id[0] ?? null;
                $data['buyer_id']         = $this->buyer_id[0] ?? null;
                $data['supplier_id']      = $this->supplier_id[0] ?? null;
                $data['currency_id']      = $this->currency_id[0] ?? null;
                $data['status']           = 'success';
            }else{
                $this->error_msg  = array_merge($this->error_msg,['Unit, Buyer and Supplier must be same.']);
                $data['message']  = $this->error_msg;
                return $data;
            }
                
        } catch (\Exception $th) {
            $this->error_msg  = array_merge($this->error_msg,[$th->getMessage()]);
            $data['message']  = $this->error_msg;
        }
        return $data;
    }

    private function threadPICreateData($firstGroupKey,$secondGroupKey,$booking_child,$item)
    {

        $data = [
            'status' => 'success',
            'values' => [],
            'message' => [],
            'group_key' => $firstGroupKey
        ];

        $data['values'] = $booking_child->groupBy($firstGroupKey)->map(function($grp) use ($item,$secondGroupKey) {
                    $group_data                                   = (Object)[];
                    $grp_info                                     = $grp->first();
                    $group_data->po_id                            = $grp_info->po_id ?? null;
                    $group_data->po_no                            = $grp_info->po_no ?? null;
                    $group_data->clr_id                           = $grp_info->clr_id ?? null;
                    $group_data->clr_name                         = $grp_info->clr_name ?? null;
                    $group_data->clr_addt_name                    = $grp_info->clr_addt_name ?? null;
                    $group_data->color_text                       = $grp_info->color_text ?? null;
                    $group_data->shades                           = $grp->groupBy($secondGroupKey)->map(function($s){
                        $shade_info                               = $s->first();
                        $shade_data                               = (object)[];
                        $shade_data->shade_name                   = $shade_info->shade_name;
                        $shade_data->shade_id                     = $shade_info->shade_id;
                        $shade_data->remarks                      = $shade_info->remarks;
                        $shade_data->texes                        = $s->groupBy('tex_id_unit_consumption')->map(function($t){
                            $tex_info                             = $t->first();
                            $tex_data                             = (object)[];
                            $tex_data->brand_name                 = $tex_info->brand_name;
                            $tex_data->brand                      = $tex_info->brand;
                            $tex_data->tex_name                   = $tex_info->tex_name;
                            $tex_data->tex_id                     = $tex_info->tex_id;
                            $tex_data->length                     = $tex_info->length;
                            $tex_data->remarks                    = $tex_info->remarks;
                            $tex_data->stitch_position                    = $tex_info->stitch_position;
                            $tex_data->booking_garments_qty       = $t->pluck('booking_garments_qty')->unique()->filter()->sum();
                            $tex_data->pi_garments_qty            = $tex_data->booking_garments_qty;
                            $tex_data->booking_unit_consumption   = number_format($t->avg('unit_consumption'),4,'.','');
                            $tex_data->pi_unit_consumption        = $tex_data->booking_unit_consumption;
                            $tex_data->booking_qty                = $t->sum('booking_qty');
                            $tex_data->pi_qty                     = $tex_data->booking_qty;
                            $tex_data->booking_value              = number_format($t->sum('booking_value'),2,'.','');
                            $tex_data->pi_value                   = $tex_data->booking_value;
                            $tex_data->total_price                = $tex_data->pi_qty > 0 ? number_format($tex_data->pi_value/$tex_data->pi_qty,4,'.','') : 0;
                            $tex_data->unit_price                 = $tex_data->total_price;
                            $tex_data->price_variation            = number_format($tex_data->unit_price - $tex_data->total_price,4,'.','');
                            return $tex_data;
                        })->values();
                        return $shade_data;
                    })->values();
                    $texes = collect($group_data->shades)->flatMap(function($s){
                        return $s->texes;
                    });
                    $group_data->booking_garments_qty       = $texes->pluck('booking_garments_qty')->unique()->filter()->sum();
                    $group_data->pi_garments_qty            = $group_data->booking_garments_qty;
                    $group_data->booking_unit_consumption   = number_format($texes->avg('booking_unit_consumption'),4,'.','');
                    $group_data->pi_unit_consumption        = $group_data->booking_unit_consumption;
                    $group_data->global_consumption         = $group_data->booking_unit_consumption;
                    $group_data->booking_qty                = $texes->sum('booking_qty');
                    $group_data->pi_qty                     = $texes->sum('pi_qty');
                    $group_data->global_pi_qty              = $group_data->booking_qty;
                    $group_data->booking_value              = number_format($texes->sum('booking_value'),2,'.','');
                    $group_data->pi_value                   = number_format($texes->sum('pi_value'),2,'.','');
                    $group_data->total_price                = $group_data->pi_qty > 0 ? number_format($group_data->pi_value/$group_data->pi_qty,4,'.','') : 0;
                    $group_data->unit_price                 = $group_data->total_price;
                    $group_data->global_unit_price          = $group_data->total_price;
                    $group_data->price_variation            = number_format($group_data->unit_price - $group_data->total_price,4,'.','');
                    $group_data->expand                     = true;
                    $group_data->checked                     = true;
                    return $group_data;
                })->values()->toArray();

        return $data;
    }

    private function otherItemsPICreateData($item,$booking_child)
    {
        $data = ['values' => [],'layers' => 1,'columns' => []];
        $dependsOn = explode(',',$item->depends_on);
        if($item->group_key == 'none')
        {
            $data['columns'] = ['clr_name' => 'Color'];
            $data['values'] = $this->singleLayerPICreateData('clr_name',$booking_child);
        }elseif ($item->group_key == 'custom') {
            $data['columns'] = [
                [ 'key'=> 'po_id', 'value'=> 'PO No', 'visible'=> $booking_child->where('po_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'cnt_id', 'value'=> 'Country', 'visible'=> $booking_child->where('cnt_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'clr_id', 'value'=> 'Color', 'visible'=> $booking_child->where('clr_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'size_id', 'value'=> 'Size', 'visible'=> $booking_child->where('size_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'size_length', 'value'=> 'Size Length', 'visible'=> $booking_child->filter(fn ($row) => !empty($row->size_length))->count() > 0 ? true : false ]
            ];
            $data['values'] = $this->singleLayerPICreateData('po_id_cnt_id_clr_id_size_id_size_length',$booking_child);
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
                
                $data['values'] = $this->doubleLayerPiCreateData($firstGroupKey,$secondGroupKey,$booking_child,$item);
            }else{
                $data['columns'] = array_intersect_key(
                    self::COLUMN_NAME,
                    array_flip($group)
                );

                $data['values'] = $this->singleLayerPICreateData(implode('_',array_keys($data['columns'])),$booking_child);
            }
        }
        return $data;
    }

    private function singleLayerPICreateData($group_key,$booking_child)
    {
        return $booking_child->groupBy($group_key)->map(function($q){
            $booking_info                             = $q->first();
            $booking_data                             = (Object)[];
            $booking_data->booking_master_id          = $q->pluck('booking_master_id')->unique()->toArray();
            $booking_data->booking_id                 = $q->pluck('booking_id')->unique()->toArray();
            $booking_data->booking_details_id         = $q->pluck('id')->unique()->toArray();
            $booking_data->clr_id                     = $booking_info->clr_id > 0 ? $booking_info->clr_id : null;
            $booking_data->size_id                    = $booking_info->size_id;
            $booking_data->clr_name                   = $booking_info->clr_name;
            $booking_data->clr_addt_name              = $booking_info->clr_addt_name;
            $booking_data->color_text                 = $booking_info->color_text;
            $booking_data->size_name                  = $booking_info->size_name;
            $booking_data->size_length                = $booking_info->size_length;
            $booking_data->shade_id                   = $booking_info->shade_id;
            $booking_data->brand                      = $booking_info->brand;
            $booking_data->tex_id                     = $booking_info->tex_id;
            $booking_data->tape_id                    = $booking_info->tape_id;
            $booking_data->po_id                      = $booking_info->po_id;
            $booking_data->cnt_id                     = $booking_info->cnt_id;
            $booking_data->po_no                      = $booking_info->po_no;
            $booking_data->booking_unit_consumption   = number_format($q->avg('unit_consumption'),4,'.','');
            $booking_data->pi_unit_consumption        = $booking_data->booking_unit_consumption;
            $booking_data->size_name                  = $booking_info->size_name;
            $booking_data->cnt_name                   = $booking_info->cnt_name;
            $booking_data->booking_garments_qty       = $q->pluck('booking_garments_qty')->unique()->filter()->sum();
            $booking_data->pi_garments_qty            = $booking_data->booking_garments_qty;
            $booking_data->booking_qty                = $q->sum('booking_qty');
            $booking_data->pi_qty                     = $booking_data->booking_qty;
            $booking_data->booking_value              = number_format($q->sum('booking_value'),2,'.','');
            $booking_data->pi_value                   = $booking_data->booking_value;
            $booking_data->total_price                = $booking_data->pi_qty > 0 ? number_format($booking_data->pi_value/$booking_data->pi_qty,4,'.','') : 0;
            $booking_data->unit_price                 = $booking_data->total_price;
            $booking_data->price_variation            = number_format($booking_data->unit_price - $booking_data->total_price,4,'.','');
            $booking_data->remarks                    = $booking_info->remarks;
            $booking_data->expand                     = true;
            return $booking_data;
        })->values();
    }

    private function doubleLayerPiCreateData($firstGroupKey,$secondGroupKey,$booking_child,$item)
    {
        return  $booking_child->groupBy($firstGroupKey)->map(function($grp) use ($item,$secondGroupKey) {
                    $group_data                             = (Object)[];
                    $grp_info                               = $grp->first();
                    $group_data->po_id                      = $grp_info->po_id ?? null;
                    $group_data->po_no                      = $item->zipper_library_type == 2 ?  ($grp_info->zipper_po_no ?? null) : ($grp_info->po_no ?? null);
                    $group_data->cnt_id                     = $grp_info->cnt_id ?? null;
                    $group_data->cnt_name                   = $grp_info->cnt_name ?? null;
                    $group_data->clr_id                     = $grp_info->clr_id ?? null;
                    $group_data->clr_name                   = $grp_info->clr_name ?? null;
                    $group_data->clr_addt_name              = $grp_info->clr_addt_name ?? null;
                    $group_data->color_text                 = $grp_info->color_text ?? null;
                    $group_data->tape_id                    = $grp_info->tape_id ?? null;
                    $group_data->tape_color                    = $grp_info->tape_color ?? null;
                   
                    $group_data->sizes                      = $grp->groupBy($secondGroupKey)->map(function($s){
                        $size_info                              = $s->first();
                        $size_data                              = (object)[];
                        $size_data->size_name                   = $size_info->size_name;
                        $size_data->size_length                 = $size_info->size_length;
                        $size_data->size_id                     = $size_info->size_id;
                        $size_data->mr_product_size_name        = $size_info->mr_product_size_name ?? null;
                        $size_data->teeth_color_reference       = $size_info->teeth_color_reference;
                        $size_data->puller_color_reference      = $size_info->puller_color_reference;
                        $size_data->teeth_color                 = $size_info->teeth_color;
                        $size_data->puller_color                = $size_info->puller_color;
                        $size_data->booking_garments_qty        = $s->pluck('booking_garments_qty')->unique()->filter()->sum();
                        $size_data->pi_garments_qty             = $size_data->booking_garments_qty;
                        $size_data->booking_unit_consumption    = number_format($s->avg('unit_consumption'),4,'.','');
                        $size_data->pi_unit_consumption         = $size_data->booking_unit_consumption;
                        $size_data->booking_qty                 = $s->sum('booking_qty');
                        $size_data->pi_qty                      = $size_data->booking_qty;
                        $size_data->booking_value               = number_format($s->sum('booking_value'),2,'.','');
                        $size_data->pi_value                    = $size_data->booking_value;
                        $size_data->total_price                 = $size_data->pi_qty > 0 ? number_format($size_data->pi_value/$size_data->pi_qty,4,'.','') : 0;
                        $size_data->unit_price                  = $size_data->total_price;
                        $size_data->price_variation             = number_format($size_data->unit_price - $size_data->total_price,4,'.','');
                        
                        return $size_data;
                    })->values();
                    $group_data->booking_garments_qty       = collect($group_data->sizes)->sum('booking_garments_qty');
                    $group_data->pi_garments_qty            = $group_data->booking_garments_qty;
                    $group_data->booking_unit_consumption   = number_format(collect($group_data->sizes)->avg('booking_unit_consumption'),4,'.','');
                    $group_data->pi_unit_consumption        = $group_data->booking_unit_consumption;
                    $group_data->global_consumption         = null;
                    $group_data->booking_qty                = collect($group_data->sizes)->sum('booking_qty');
                    $group_data->pi_qty                     = collect($group_data->sizes)->sum('pi_qty');
                    $group_data->global_pi_qty              = null;
                    $group_data->booking_value              = number_format(collect($group_data->sizes)->sum('booking_value'),2,'.','');
                    $group_data->pi_value                   = number_format(collect($group_data->sizes)->sum('pi_value'),2,'.','');
                    $group_data->total_price                = $group_data->pi_qty > 0 ? number_format($group_data->pi_value/$group_data->pi_qty,4,'.','') : 0;
                    $group_data->unit_price                 = $group_data->total_price;
                    $group_data->global_unit_price          = null;
                    $group_data->price_variation            = number_format($group_data->unit_price - $group_data->total_price,4,'.','');
                    $group_data->expand                     = true;
                    return $group_data;
                })->values()->toArray();
    }
    //End :: PI Create

    //Start :: PI Store 
    public function storeData($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $form_data = json_decode($request->data);
            // dd($form_data);
            $file_names = [];
            $folder_name  = 'pi-files/'.date('Y').'/'.date('m').'/';
            $userId = auth()->user()->id;

            $bookingMasterIDs = collect($form_data->items)->pluck('booking_master_id')->flatten()->unique()->toArray();
            $pi_master_data = CmPiMaster::create(collect($form_data)->only([
                'pi_no', 'mr_supplier_sup_id', 'pi_date', 'pi_category', 'pi_last_date', 'ship_mode', 
                'total_pi_value', 'total_pi_qty', 'mr_buyer_b_id', 'unit_id',  'pi_type', 'last_shipment_date', 
                'contract_id', 'sc_amend_id',  'tt_foc_type', 'tt_payment_type', 'notify_unit_id', 'freight_charge',"currency_id"
            ])->merge([
                'created_by'    => $userId,
                'new_pi'        => 1,
                'pi_status'     => 'Active',
                'freight_charge'     => $form_data->freight_charge > 0 ? $form_data->freight_charge : 0,
                'booking_no'    => implode(',',collect($form_data->items)->pluck('mr_booking_id')->flatten()->unique()->values()->all()),
                "zipper_library_type" => collect($form_data->items)->first()->zipper_library_type,
                "thread_library_type" => collect($form_data->items)->first()->thread_library_type,
                'booking_master_ids'    => implode(',',$bookingMasterIDs)
            ])->toArray());

            $bom_ids = collect($form_data->items)->pluck('bom_id')->unique()->toArray();
            $previousPIDetails = CmPiDetail::whereIn('mr_order_bom_costing_booking_id',$bom_ids)
            ->selectRaw('mr_order_bom_costing_booking_id, SUM(pi_qty) as pi_qty')
            ->groupBy('mr_order_bom_costing_booking_id')        
            ->pluck('pi_qty','mr_order_bom_costing_booking_id');

            foreach ($form_data->items as $i => $item) {
                $pi_details_info = $this->store_pi_detail_data($item,$pi_master_data);
                $pi_details_data = CmPiDetail::create($pi_details_info);
                if(!$pi_details_data){
                    DB::rollBack();
                    return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                }

                $total_pi_qty = ($previousPIDetails[$item->bom_id] ?? 0) + $item->pi_qty;
                $bomData = MrOrderBomCostingBooking::where('id',$item->bom_id)->first();
                if($bomData)
                {
                    $bomData->pi_qty = $total_pi_qty;
                    $bomData->pi_status = $total_pi_qty >=$bomData->booking_qty ? 1 : 2;
                    $bomData->update();
                }
                
                //Booking Details Info
                $details_info = [];
                if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    $details_info = $this->storeThreadPIDetails($item,$pi_master_data,$pi_details_data);
                }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    $details_info = $this->storeDoubleLayerPIDetails($item,$pi_master_data,$pi_details_data);
                }else{
                    $multi_layer_booking = false;
                    $columns = (array) $item->columns;
                    if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                    {
                        $multi_layer_booking = true;
                    }

                    if($multi_layer_booking)
                    {
                        $details_info = $this->storeDoubleLayerPIDetails($item,$pi_master_data,$pi_details_data);
                    }else{
                        $details_info = $this->storeSingleLayerPIDetails($item,$pi_master_data,$pi_details_data);
                    }
                    
                }

                if(count($details_info) > 0){
                    $details_data = CmPiSizeDetail::insert($details_info);
                    if(!$details_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking details creation failed!';
                    }
                }
            }

            if(!$pi_master_data){
                DB::rollBack();
                return $data['message'] = 'PI creation failed!';
            }

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $file_names[] = [
                        'file'       => $this->upload_file($file,$folder_name),
                        'subject_id'      => $pi_master_data->id,
                        'subject_type'      => 'PI',
                        'path'      => 'storage',
                    ];
                }
            }
            if(count($file_names) > 0){
               $pi_file = MrFile::insert($file_names);
                if(!$pi_file){
                    DB::rollBack();
                    return $data['message'] = 'PI files upload failed!';
                }
            }

            if(count($bookingMasterIDs) > 0){
                MrBookingMaster::whereIn('id',$bookingMasterIDs)
                ->update(['status' => 1]);
            }
            if($form_data->tt_foc_type > 0)
            {
                $approval = $this->ttApprovalProcess($pi_master_data);
                if(!$approval)
                {
                    return ['message' => 'Failed to send for approval', 'status' => 'error'];
                }
            }
            // dd('ok');
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'New PI '.$pi_master_data->pi_no.' created successfully!';
            $data['pi_id'] = $pi_master_data->id;
            $data['url'] = url('merch/proforma_invoice');
        } catch (\Exception $e) {
            DB::rollBack();
            // session()->forget('pi_random_code');
            $data['message'] = $e->getMessage();
        }
        return $data; 
    }

    private function ttApprovalProcess($pi_master)
    {
        $getProcess = CmPiMaster::getTTProcess();
        $flag = 1;
        $approval_id = false;
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process[0];
            $users = User::permission($firstStage->permission)->get();
            $userIds = array_column($users->toArray(), 'id');
            // dd($userIds);
            if(count($users) == 0 || in_array(auth()->user()->id, $userIds)){
                if(isset($getProcess->active_process[1])){
                    $firstStage = $getProcess->active_process[1];
                }else{
                    $flag = 0;
                }
            }
            // dd($firstStage);
            if($flag == 0){
                return 'no data found!';
            }
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'pi_tt_payment',
                'description' => 'PI TT Payment Approval',
                'subject_type' => 'App\Models\Commercial\CmPiMaster',
                'subject_id' => $pi_master->id,
                'causer_type' => 'App\User',
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
            $mail_notification_data['mail_subject'] = $pi_master->pi_no.' TT Payment Approval Notification';
            $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"'.$pi_master->pi_no.'"</b> is
            pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

            $notified_users = [];

            $users = User::permission($firstStage->permission)->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                    $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email='.$user->email.'&&_token='.base64_encode('pi_tt_payment'));
                    $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }
            $approval['notified_id'] = implode(",",$notified_users);
            if(!MrCommonApproval::where([['subject_id', $pi_master->id],['approval_name', 'pi_tt_payment'],['status','0']])->exists())
            {
                $approval_data = MrCommonApproval::create($approval);
                $approval_id = $approval_data  ? true : false;
                Cache::forget('typewise_approval_count');

            }else{
                $approval_id = true;
            }
        }
        return $approval_id;
    }



    private function store_pi_detail_data($item,$pi_master_data)
    {
        return [
            'order_id' => $item->order_id, 
            'mr_supplier_sup_id' => $pi_master_data->mr_supplier_sup_id, 
            'mr_order_bom_costing_booking_id' => $item->bom_id, 
            'mr_cat_item_mcat_id' => $item->mr_cat_item_mcat_id, 
            'mr_cat_item_id' => $item->mr_cat_item_id, 
            'clr_id' => $item->clr_id ?? null, 
            'art_id' => $item->mr_article_id, 
            'size' => null, 
            'bk_consumption' => $item->booking_unit_consumption, 
            'consumption' => $item->pi_unit_consumption, 
            'uom' => $item->uom, 
            'req_qty' => null, 
            'booking_qty' => $item->booking_qty, 
            'pi_qty' => $item->pi_qty, 
            'booking_ids' => implode(',',$item->booking_id), 
            'booking_master_ids' => implode(',',$item->booking_master_id), 
            'pi_id' => $pi_master_data->id, 
            'bk_unit_price' => $item->total_price, 
            'pi_unit_price' => $item->unit_price,
            'bk_value' => $item->booking_value, 
            'pi_value' => $item->pi_value, 
            'hs_code' => $item->hs_code, 
            'depends_on' => $item->depends_on, 
            'booking_garments_qty' => $item->booking_garments_qty, 
            'garments_qty' => $item->pi_garments_qty, 
            "zipper_library_type" => $item->zipper_library_type,
            "thread_library_type" => $item->thread_library_type,
            "group_key" => $item->group_key,
            'po_details' => json_encode([])
        ];
    }

    private function storeThreadPIDetails($item,$pi_master_data,$pi_details_data)
    {
        $details_data = [];
        foreach ($item->pi_data as $data) {
            if(count($data->shades) == 0 || $data->checked == false){
                continue;
            }
            foreach ($data->shades as $shade) {
                if($shade->shade_id && count($shade->texes) > 0){
                    foreach ($shade->texes as $tex) {
                        if($tex->tex_id && $tex->pi_qty > 0)
                        {
                            $details_data[] = [
                                'cm_pi_master_id' => $pi_master_data->id,
                                'cm_pi_details_id' => $pi_details_data->id,
                                'garment_qty' => $data->pi_garments_qty,
                                'booking_garments_qty' => $data->booking_garments_qty,
                                'po_id' => $data->po_id,
                                'po_no' => $data->po_no,
                                'clr_id' => $data->clr_id,
                                'shade_id' => $shade->shade_id,
                                'tex_id' => $tex->tex_id,
                                'brand' => $tex->brand,
                                'size_length' => $tex->length,
                                'bk_unit_consumption' => $tex->booking_unit_consumption,
                                'pi_unit_consumption' => $tex->pi_unit_consumption,
                                'bk_unit_price' => $tex->total_price,
                                'pi_price' => $tex->unit_price,
                                'bk_qty' => $tex->booking_qty,
                                'pi_qty' => $tex->pi_qty,
                                'bk_value' => $tex->booking_value,
                                'pi_value' => $tex->pi_value,
                                'remarks' => $item->thread_library_type == 1 ? $shade->remarks : $tex->remarks,                          
                            ];
                        }
                    }
                }
            }
        }
        return $details_data;
    }

    private function storeSingleLayerPIDetails($item,$pi_master_data,$pi_details_data)
    {
         $details_data = [];
        foreach ($item->pi_data as $data) {
            if($data->pi_qty > 0)
            {
                $details_data[] = [
                    'cm_pi_master_id' => $pi_master_data->id,
                    'cm_pi_details_id' => $pi_details_data->id,
                    'garment_qty' => $data->pi_garments_qty,
                    'booking_garments_qty' => $data->booking_garments_qty,
                    'po_id' => $data->po_id,
                    'po_no' => $data->po_no,
                    'country_id' => $data->cnt_id,
                    'clr_id' => $data->clr_id,
                    'size_id' => $data->size_id,
                    'size_name' => $data->size_name,
                    'size_length' => $data->size_length,
                    'bk_unit_consumption' => $data->booking_unit_consumption,
                    'pi_unit_consumption' => $data->pi_unit_consumption,
                    'bk_unit_price' => $data->total_price,
                    'pi_price' => $data->unit_price,
                    'bk_qty' => $data->booking_qty,
                    'pi_qty' => $data->pi_qty,
                    'bk_value' => $data->booking_value,
                    'pi_value' => $data->pi_value,
                    'po_details' => json_encode([])
                ];
            }
            
        }
        return $details_data;
    }

    private function storeDoubleLayerPIDetails($item,$pi_master_data,$pi_details_data)
    {
        $details_data = [];
        foreach ($item->pi_data as $data) {
            if(count($data->sizes) == 0){
                continue;
            }
            foreach ($data->sizes as $size) {
                if($size->pi_qty > 0)
                {
                    $details_data[] = [
                        'cm_pi_master_id' => $pi_master_data->id,
                        'cm_pi_details_id' => $pi_details_data->id,
                        'booking_garments_qty' => $size->booking_garments_qty,
                        'garment_qty' => $size->pi_garments_qty,
                        'po_id' => $data->po_id,
                        'po_no' => $data->po_no,
                        'country_id' => $data->cnt_id,
                        'clr_id' => $data->clr_id,
                        'tape_id' => $data->tape_id,
                        'size_id' => $size->size_id,
                        'size_name' => $size->size_name,
                        'size_length' => $size->size_length,
                        'mr_product_size_name' => $size->mr_product_size_name ?? null,
                        'shade_id' => null,
                        'brand' => null,
                        'tex_id' => null,
                        'bk_unit_consumption' => $size->booking_unit_consumption,
                        'pi_unit_consumption' => $size->pi_unit_consumption,
                        'bk_unit_price' => $size->total_price,
                        'pi_price' => $size->unit_price,
                        'bk_qty' => $size->booking_qty,
                        'pi_qty' => $size->pi_qty,
                        'bk_value' => $size->booking_value,
                        'pi_value' => $size->pi_value,
                        'remarks' => null,
                        'stitch_position' => null,
                        'teeth_color' => $size->teeth_color,
                        'puller_color' =>$size->puller_color,
                        'teeth_color_reference' => $size->teeth_color_reference,
                        'puller_color_reference' => $size->puller_color_reference,
                        'po_details'  => json_encode([])
                        
                    ];
                }
                
            }  
        }
        return $details_data;
    }
    //End :: PI Store

    //Start :: PI Edit
    public function editData(int $id)
    {
        $data['status'] = 'success';
        $data['pi_master'] = CmPiMaster::with('mr_files')->findOrFail($id);
        if(!$data['pi_master']){
            $data['status'] = 'error';
            $data['message'] = 'PI not found!';
        }
        return $data;
    }

    public function editPiItems(int $id)
    {
        $data['status'] = 'error';
        try {
            $this->pi_master_id         = $id;
            $pi_details                 = $this->editPiDetails();
            
            $pi_size_details            = $this->editPiSizeDetails();
            $data['sales_contracts']    = DB::table('cm_sales_contract_amend as a')
                    ->join('cm_sales_contract as s','a.cm_sales_contract_id','s.id')
                    ->select(DB::raw('max(a.id) as sc_amend_id'), 's.id',DB::raw("COALESCE(s.ref_contract_no,s.lc_contract_no) as lc_contract_no"))
                    ->where('a.lock_status', 1)
                    ->where('s.mr_buyer_b_id',$pi_details->first()->mr_buyer_b_id)
                    // ->whereNull('s.close_date')
                    ->groupBy('a.cm_sales_contract_id')
                    ->orderBy('a.id', 'desc')
                    ->get()
                    ->keyBy('id');
            foreach ($pi_details as $key => &$item) {
                $item->change_status  = false;
                $item->expand  = true;
                $item->pi_data = [];
                $item->columns = [];
                $item_id = $item->mr_cat_item_id;
                $pi_child = collect($pi_size_details[$item->cm_pi_details_id] ?? []);
                if(in_array($item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    $firstGroupKey  =  'clr_name';
                    $secondGroupKey = $item->thread_library_type == 1 ? 'shade_id_remarks' : 'shade_id';
                    $item->pi_data  = $this->threadPIEditData($firstGroupKey,$secondGroupKey,$pi_child,$item);//Get Thread Booking Data
                    $item->layers = 2;
                }elseif (in_array($item_id,[26,189,586,636])) //26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    $firstGroupKey  = $item->zipper_library_type == 2 ? 'clr_name_tape_id' : 'po_id_clr_id_tape_id';
                    $secondGroupKey = 'size_length';
                    $item->pi_data = $this->doubleLayerPiEditData($firstGroupKey,$secondGroupKey,$pi_child,$item);
                    $item->layers = 2;
                }else{
                    $pi_data = $this->otherItemsPIEditData($item,$pi_child);
                    $item->pi_data                      = $pi_data['values'];
                    $item->layers                       = $pi_data['layers'] ?? 1;
                    $item->columns                      = $pi_data['columns'] ?? [];
                }
            }
            $data['items']  = $pi_details;
            $data['status'] = 'succcess';
        }catch (\Exception $th) {
            $this->error_msg[] = $th->getMessage();
            $data['message'] = $this->error_msg;
        }
        return $data;
    }

    private function editPiDetails()
    {
        return DB::table('cm_pi_master as pi')
            ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
            ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
            ->join('mr_order_entry as o', 'cpd.order_id', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->leftJoin('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
            ->leftJoin('mr_article as a', 'cpd.art_id', 'a.id')
            ->leftJoin('uom as u','cpd.uom','u.id')
            ->where('pi.id',$this->pi_master_id)
            ->selectRaw("
                pi.id as cm_pi_master_id,cpd.id as cm_pi_details_id,pi.mr_buyer_b_id,
                cpd.mr_order_bom_costing_booking_id as bom_id,cpd.mr_cat_item_id,i.ref_item,s.stl_no,
                cpd.mr_cat_item_mcat_id,i.item_name as item,cpd.art_id as mr_article_id,a.art_name,cpd.order_id,o.order_code,
                cpd.garments_qty as pi_garments_qty,cpd.booking_garments_qty,cpd.booking_qty,cpd.pi_qty,cpd.bk_unit_price as total_price,
                cpd.pi_unit_price as unit_price,cpd.bk_value as booking_value,cpd.pi_value,cpd.depends_on,
                cpd.hs_code,cpd.zipper_library_type,cpd.thread_library_type,cpd.group_key,cpd.uom,u.measurement_name as uom_name,sc.lc_contract_no,
                cpd.booking_master_ids,pi.booking_no,cpd.booking_ids,cpd.booking_qty,cpd.pi_qty,cpd.bk_consumption as booking_unit_consumption,cpd.consumption as pi_unit_consumption
            ")
            ->orderBy('cpd.mr_cat_item_id','asc')
            ->get()->map(function($item){
                $item->booking_master_ids = explode(',',$item->booking_master_ids);
                $item->mr_booking_id = explode(',',$item->booking_no);
                $item->booking_ids = explode(',',$item->booking_ids);
                return $item;
            });
    }

    private function editPiSizeDetails()
    {
         return DB::table('cm_pi_size_details as cpsd')
            ->leftJoin('mr_purchase_order as po','cpsd.po_id','po.po_id')
            ->leftJoin('mr_material_color as clr','cpsd.clr_id','clr.clr_id')
            ->leftJoin('mr_country as cnt','cpsd.country_id','cnt.cnt_id')
            ->leftJoin('mr_tape_color as tc','cpsd.tape_id','tc.id')
            ->leftJoin('mr_supplier_shades as s','cpsd.shade_id','s.id')
            ->leftJoin('mr_thread_brand as b','cpsd.brand','b.id')
            ->leftJoin('mr_tex_count as t','cpsd.tex_id','t.id')
            ->where('cpsd.cm_pi_master_id',$this->pi_master_id)
            ->selectRaw("
                cpsd.cm_pi_master_id,cpsd.cm_pi_details_id,cpsd.id as cm_pi_size_details_id,
                cpsd.clr_id,cpsd.size_id,clr.clr_name,clr.clr_addt_name,cpsd.garment_qty as pi_garments_qty,cpsd.booking_garments_qty,
                CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,tc.tape_color,s.shade_name,b.name as brand_name,CONCAT(t.tex_name,' (',t.length,'M)') as tex_name,
                cpsd.size_length,cpsd.shade_id,cpsd.brand,cpsd.tex_id,cpsd.tape_id,cpsd.po_id,cpsd.country_id as cnt_id,COALESCE(cpsd.po_no,po.po_no) as po_no,
                cpsd.pi_unit_consumption,cpsd.bk_unit_consumption as booking_unit_consumption,cpsd.size_name,cnt.cnt_name,cpsd.mr_product_size_name,
                cpsd.pi_qty,cpsd.pi_price as unit_price,cpsd.pi_value,cpsd.bk_qty as booking_qty,cpsd.bk_unit_price as total_price,cpsd.bk_value as booking_value,cpsd.remarks,cpsd.stitch_position,
                cpsd.teeth_color,cpsd.puller_color,cpsd.teeth_color_reference,cpsd.puller_color_reference,
                CONCAT_WS('_',IFNULL(cpsd.shade_id,0),cpsd.remarks) as shade_id_remarks,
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

                CONCAT_WS('_',clr.clr_name,cpsd.tape_id)  as clr_name_tape_id,
                CONCAT_WS('_',po.po_id,clr.clr_id,cpsd.tape_id)  as po_id_clr_id_tape_id,
                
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

                CONCAT_WS('_',IFNULL(po.po_id,0),IFNULL(cnt.cnt_id,0),IFNULL(clr.clr_id,0),IFNULL(cpsd.size_id,0),IFNULL(cpsd.size_length,0)) as po_id_cnt_id_clr_id_size_id_size_length
            ")
            ->orderBy('cpsd.id','asc')
            ->get()
            ->groupBy('cm_pi_details_id');
    }

    private function threadPIEditData($firstGroupKey,$secondGroupKey,$pi_child,$item)
    {
        return $pi_child->groupBy($firstGroupKey)->map(function($grp) use ($item,$secondGroupKey) {
            $group_data                                   = (Object)[];
            $grp_info                                     = $grp->first();
            $group_data->po_id                            = $grp_info->po_id ?? null;
            $group_data->po_no                            = $grp_info->po_no ?? null;
            $group_data->clr_id                           = $grp_info->clr_id ?? null;
            $group_data->clr_name                         = $grp_info->clr_name ?? null;
            $group_data->clr_addt_name                    = $grp_info->clr_addt_name ?? null;
            $group_data->color_text                       = $grp_info->color_text ?? null;
            $group_data->shades                           = $grp->groupBy($secondGroupKey)->map(function($s){
                $shade_info                               = $s->first();
                $shade_data                               = (object)[];
                $shade_data->shade_name                   = $shade_info->shade_name;
                $shade_data->shade_id                     = $shade_info->shade_id;
                $shade_data->remarks                      = $shade_info->remarks;
                $shade_data->texes                        = $s->map(function($t){
                    $tex_data                             = (object)[];
                    $tex_data->cm_pi_size_details_id      = $t->cm_pi_size_details_id;
                    $tex_data->brand_name                 = $t->brand_name;
                    $tex_data->brand                      = $t->brand;
                    $tex_data->tex_name                   = $t->tex_name;
                    $tex_data->tex_id                     = $t->tex_id;
                    $tex_data->length                     = $t->size_length;
                    $tex_data->remarks                    = $t->remarks;
                    $tex_data->stitch_position            = $t->stitch_position;
                    $tex_data->booking_garments_qty       = $t->booking_garments_qty;
                    $tex_data->pi_garments_qty            = $t->pi_garments_qty;
                    $tex_data->booking_unit_consumption   = number_format($t->booking_unit_consumption,4,'.','');
                    $tex_data->pi_unit_consumption        = number_format($t->pi_unit_consumption,4,'.','');
                    $tex_data->booking_qty                = $t->booking_qty;
                    $tex_data->pi_qty                     = $t->pi_qty;
                    $tex_data->booking_value              = number_format($t->booking_value,2,'.','');
                    $tex_data->pi_value                   = number_format($t->pi_value,2,'.','');
                    $tex_data->total_price                = number_format($t->total_price,4,'.','');
                    $tex_data->unit_price                 = number_format($t->unit_price,4,'.','');
                    $tex_data->price_variation            = number_format($tex_data->unit_price - $tex_data->total_price,4,'.','');
                    return $tex_data;
                })->values();
                return $shade_data;
            })->values();
            $texes = collect($group_data->shades)->flatMap(function($s){
                return $s->texes;
            });
            $group_data->booking_garments_qty       = $texes->sum('booking_garments_qty');
            $group_data->pi_garments_qty            = $texes->sum('pi_garments_qty');
            $group_data->booking_unit_consumption   = number_format($texes->avg('booking_unit_consumption'),4,'.','');
            $group_data->pi_unit_consumption        = number_format($texes->avg('pi_unit_consumption'),4,'.','');
            $group_data->global_consumption         = null;
            $group_data->booking_qty                = $texes->sum('booking_qty');
            $group_data->pi_qty                     = $texes->sum('pi_qty');
            $group_data->global_pi_qty              = null;
            $group_data->booking_value              = number_format($texes->sum('booking_value'),2,'.','');
            $group_data->pi_value                   = number_format($texes->sum('pi_value'),2,'.','');
            $group_data->total_price                = $group_data->booking_qty > 0 ? number_format($group_data->booking_value/$group_data->booking_qty,4,'.','') : 0;
            $group_data->unit_price                 = $group_data->pi_qty > 0 ? number_format($group_data->pi_value/$group_data->pi_qty,4,'.','') : 0;
            $group_data->global_unit_price          = null;
            $group_data->price_variation            = number_format($group_data->unit_price - $group_data->total_price,4,'.','');
            $group_data->expand                     = true;
            $group_data->checked                    = true;
            return $group_data;
        })->values()->toArray();
    }

    private function otherItemsPIEditData($item,$pi_child)
    {
        $data = ['values' => [],'layers' => 1,'columns' => []];
        $dependsOn = explode(',',$item->depends_on);
        if($item->group_key == 'none')
        {
            $data['columns'] = ['clr_name' => 'Color'];
            $data['values'] = $this->singleLayerPIEditData('clr_name',$pi_child);
        }elseif ($item->group_key == 'custom') {
            $data['columns'] = [
                [ 'key'=> 'po_id', 'value'=> 'PO No', 'visible'=> $pi_child->where('po_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'cnt_id', 'value'=> 'Country', 'visible'=> $pi_child->where('cnt_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'clr_id', 'value'=> 'Color', 'visible'=> $pi_child->where('clr_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'size_id', 'value'=> 'Size', 'visible'=> $pi_child->where('size_id','>',0)->count() > 0 ? true : false ],
                [ 'key'=> 'size_length', 'value'=> 'Size Length', 'visible'=> $pi_child->filter(fn ($row) => !empty($row->size_length))->count() > 0 ? true : false ]
            ];
            $data['values'] = $this->singleLayerPIEditData('po_id_cnt_id_clr_id_size_id_size_length',$pi_child);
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
                
                $data['values'] = $this->doubleLayerPiEditData($firstGroupKey,$secondGroupKey,$pi_child,$item);
            }else{
                $data['columns'] = array_intersect_key(
                    self::COLUMN_NAME,
                    array_flip($group)
                );

                $data['values'] = $this->singleLayerPIEditData(implode('_',array_keys($data['columns'])),$pi_child);
            }
        }
        return $data;
    }

    private function singleLayerPIEditData($group_key,$pi_child)
    {
        return $pi_child->groupBy($group_key)->map(function($q){
            $pi_info                             = $q->first();
            $pi_data                             = (Object)[];
            $pi_data->cm_pi_size_details_id      = $pi_info->cm_pi_size_details_id;
            $pi_data->clr_id                     = $pi_info->clr_id > 0 ? $pi_info->clr_id : null;
            $pi_data->size_id                    = $pi_info->size_id;
            $pi_data->clr_name                   = $pi_info->clr_name;
            $pi_data->clr_addt_name              = $pi_info->clr_addt_name;
            $pi_data->color_text                 = $pi_info->color_text;
            $pi_data->size_name                  = $pi_info->size_name;
            $pi_data->size_length                = $pi_info->size_length;
            $pi_data->shade_id                   = $pi_info->shade_id;
            $pi_data->brand                      = $pi_info->brand;
            $pi_data->tex_id                     = $pi_info->tex_id;
            $pi_data->tape_id                    = $pi_info->tape_id;
            $pi_data->po_id                      = $pi_info->po_id;
            $pi_data->cnt_id                     = $pi_info->cnt_id;
            $pi_data->po_no                      = $pi_info->po_no;
            $pi_data->cnt_name                   = $pi_info->cnt_name;
            $pi_data->booking_unit_consumption   = number_format($pi_info->booking_unit_consumption,4,'.','');
            $pi_data->pi_unit_consumption        = number_format($pi_info->pi_unit_consumption,4,'.','');
            $pi_data->booking_garments_qty       = $pi_info->booking_garments_qty;
            $pi_data->pi_garments_qty            = $pi_info->pi_garments_qty;
            $pi_data->booking_qty                = $pi_info->booking_qty;
            $pi_data->pi_qty                     = $pi_info->pi_qty;
            $pi_data->booking_value              = number_format($pi_info->booking_value,2,'.','');
            $pi_data->pi_value                   = number_format($pi_info->pi_value,2,'.','');
            $pi_data->total_price                = number_format($pi_info->total_price,4,'.','');
            $pi_data->unit_price                 = number_format($pi_info->unit_price,4,'.','');
            $pi_data->price_variation            = number_format($pi_data->unit_price - $pi_data->total_price,4,'.','');
            $pi_data->remarks                    = $pi_info->remarks;
            $pi_data->expand                     = true;
            return $pi_data;
        })->values();
    }

    private function doubleLayerPiEditData($firstGroupKey,$secondGroupKey,$pi_child,$item)
    {
        return  $pi_child->groupBy($firstGroupKey)->map(function($grp) use ($item,$secondGroupKey) {
                    $group_data                             = (Object)[];
                    $grp_info                               = $grp->first();
                    $group_data->po_id                      = $grp_info->po_id ?? null;
                    $group_data->po_no                      = $item->zipper_library_type == 2 ? $grp_info->po_no : null;
                    $group_data->cnt_id                     = $grp_info->cnt_id ?? null;
                    $group_data->cnt_name                   = $grp_info->cnt_name ?? null;
                    $group_data->clr_id                     = $grp_info->clr_id ?? null;
                    $group_data->clr_name                   = $grp_info->clr_name ?? null;
                    $group_data->clr_addt_name              = $grp_info->clr_addt_name ?? null;
                    $group_data->color_text                 = $grp_info->color_text ?? null;
                    $group_data->tape_id                    = $grp_info->tape_id ?? null;
                    $group_data->tape_color                 = $grp_info->tape_color ?? null;
                    $group_data->sizes                      = $grp->map(function($s){
                        $size_data                              = (object)[];
                        $size_data->cm_pi_size_details_id                   = $s->cm_pi_size_details_id;
                        $size_data->size_name                   = $s->size_name;
                        $size_data->size_length                 = $s->size_length;
                        $size_data->size_id                     = $s->size_id;
                        $size_data->mr_product_size_name        = $s->mr_product_size_name ?? null;
                        $size_data->teeth_color_reference       = $s->teeth_color_reference;
                        $size_data->puller_color_reference      = $s->puller_color_reference;
                        $size_data->teeth_color                 = $s->teeth_color;
                        $size_data->puller_color                = $s->puller_color;
                        $size_data->booking_garments_qty        = $s->booking_garments_qty;
                        $size_data->pi_garments_qty             = $s->pi_garments_qty;
                        $size_data->booking_unit_consumption    = number_format($s->booking_unit_consumption,4,'.','');
                        $size_data->pi_unit_consumption         = number_format($s->pi_unit_consumption,4,'.','');
                        $size_data->booking_qty                 = $s->booking_qty;
                        $size_data->pi_qty                      = $s->pi_qty;
                        $size_data->booking_value               = number_format($s->booking_value,2,'.','');
                        $size_data->pi_value                    = number_format($s->pi_value,2,'.','');
                        $size_data->total_price                 = number_format($s->total_price,4,'.','');
                        $size_data->unit_price                  = number_format($s->unit_price,4,'.','');
                        $size_data->price_variation             = number_format($size_data->unit_price - $size_data->total_price,4,'.','');
                        
                        return $size_data;
                    })->values();
                    $sizes = collect($group_data->sizes);
                    $group_data->booking_garments_qty       = $sizes->sum('booking_garments_qty');
                    $group_data->pi_garments_qty            = $sizes->sum('pi_garments_qty');
                    $group_data->booking_unit_consumption   = number_format($sizes->avg('booking_unit_consumption'),4,'.','');
                    $group_data->pi_unit_consumption        = number_format($sizes->avg('pi_unit_consumption'),4,'.','');
                    $group_data->global_consumption         = null;
                    $group_data->booking_qty                = $sizes->sum('booking_qty');
                    $group_data->pi_qty                     = $sizes->sum('pi_qty');
                    $group_data->global_pi_qty              = null;
                    $group_data->booking_value              = number_format($sizes->sum('booking_value'),2,'.','');
                    $group_data->pi_value                   = number_format($sizes->sum('pi_value'),2,'.','');
                    $group_data->total_price                = $group_data->booking_qty > 0 ? number_format($group_data->booking_value/$group_data->booking_qty,4,'.','') : 0;
                    $group_data->unit_price                 = $group_data->pi_qty > 0 ? number_format($group_data->pi_value/$group_data->pi_qty,4,'.','') : 0;
                    $group_data->global_unit_price          = null;
                    $group_data->price_variation            = number_format($group_data->unit_price - $group_data->total_price,4,'.','');
                    $group_data->expand                     = true;
                    return $group_data;
                })->values()->toArray();
    }
    //End :: PI Edit

    //Start :: PI Update
    public function updateData($request,int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $form_data        = json_decode($request->data);
            $file_names       = [];
            $folder_name      = 'pi-files/'.date('Y').'/'.date('m').'/';
            $userId           = auth()->user()->id;
            $pi_master_data   = CmPiMaster::with(['pi_details','mr_files'])->findOrFail($id);
            if(!$pi_master_data){
                DB::rollBack();
                return $data['message'] = 'PI master data not found!';
            }
            $old_tt_foc_type = $pi_master_data->tt_foc_type;
            $pi_master_data->update(collect($form_data)->only([
                'pi_no', 'pi_date', 'pi_category', 'pi_last_date', 'ship_mode', 
                'total_pi_value', 'total_pi_qty',  'unit_id',  'pi_type', 'last_shipment_date', 
                'contract_id', 'sc_amend_id',  'tt_foc_type', 'tt_payment_type', 'notify_unit_id', "currency_id"
            ])->merge([
                'updated_by'    => $userId,
                'freight_charge'        => $form_data->freight_charge > 0 ? $form_data->freight_charge : 0,
            ])->toArray());

            $bom_ids              = collect($form_data->items)->pluck('bom_id')->unique()->toArray();
            $old_pi_detail_ids    = collect($pi_master_data->pi_details)->pluck('id')->unique()->toArray();
            $new_pi_detail_ids    = collect($form_data->items)->pluck('cm_pi_details_id')->unique()->filter()->toArray();
            $remove_pi_detail_ids = array_diff($old_pi_detail_ids,$new_pi_detail_ids);
            
            $previousPIDetails = CmPiDetail::whereIn('mr_order_bom_costing_booking_id',$bom_ids)
                ->selectRaw('mr_order_bom_costing_booking_id, SUM(pi_qty) as pi_qty')
                ->whereNotIn('id',$old_pi_detail_ids)
                ->groupBy('mr_order_bom_costing_booking_id')        
                ->pluck('pi_qty','mr_order_bom_costing_booking_id');

            foreach ($form_data->items as $i => $item) {
                if(isset($item->booking_id) && !empty($item->booking_id))
                {
                    if($item->change_status == false)
                    {
                        continue;
                    }

                    $pi_details_info = [
                        'consumption'   => $item->pi_unit_consumption, 
                        'pi_qty'        => $item->pi_qty, 
                        'pi_unit_price' => $item->unit_price,
                        'pi_value'      => $item->pi_value, 
                        'hs_code'       => $item->hs_code, 
                        'garments_qty'  => $item->pi_garments_qty, 
                    ];
                    $pi_details_data = CmPiDetail::findOrFail($item->cm_pi_details_id);
                    if(!$pi_details_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking update failed!';
                    }
                    $pi_details_data->update($pi_details_info);
                    $total_pi_qty = ($previousPIDetails[$item->bom_id] ?? 0) + $item->pi_qty;
                    $bomData      = MrOrderBomCostingBooking::where('id',$item->bom_id)->first();
                    if($bomData)
                    {
                        $bomData->pi_qty = $total_pi_qty;
                        $bomData->pi_status = $total_pi_qty >=$bomData->booking_qty ? 1 : 2;
                        $bomData->update();
                    }
                    
                    //Booking Details Info
                    $details_info = [];
                    if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                    {
                        $details_info = $this->updateThreadPIDetails($item);
                    }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                    {
                        $details_info = $this->updateDoubleLayerPIDetails($item);
                    }else{
                        $multi_layer_booking = false;
                        $columns = (array) $item->columns;
                        if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                        {
                            $multi_layer_booking = true;
                        }

                        if($multi_layer_booking)
                        {
                            $details_info = $this->updateDoubleLayerPIDetails($item);
                        }else{
                            $details_info = $this->updateSingleLayerPIDetails($item);
                        }
                    }
                   
                    if(!$details_info){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking details update failed!';
                    }
                }
            }

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $file_names[] = [
                        'file'          => $this->upload_file($file,$folder_name),
                        'subject_id'    => $pi_master_data->id,
                        'subject_type'  => 'PI',
                        'path'      => 'storage',
                    ];
                }
            }
            if(count($file_names) > 0){
                if($pi_master_data->mr_files->isNotEmpty())
                {
                    foreach ($pi_master_data->mr_files as $key => $file_data) {
                        $this->delete_file($file_data->file);
                    }
                    $pi_master_data->mr_files()->delete();
                }

               $pi_file = MrFile::insert($file_names);
                if(!$pi_file){
                    DB::rollBack();
                    return $data['message'] = 'PI files upload failed!';
                }
            }

            if(count($remove_pi_detail_ids ) > 0){
                CmPiSizeDetail::whereIn('cm_pi_details_id',$remove_pi_detail_ids)->delete();
                $bookings = MrBooking::whereIn('id',$remove_pi_detail_ids)->get();
                foreach ($bookings as $key => $value) {
                    $bom_data = MrOrderBomCostingBooking::findOrFail($value->mr_order_bom_costing_booking_id);
                    if($bom_data->pi_qty > 0)
                    {
                        $bom_data->pi_qty -= max(0,$bom_data->pi_qty - $value->pi_qty);
                        $bom_data->pi_status = $bom_data->pi_qty > 0 ? 2 : 0;
                        $bom_data->save();
                    }
                    $value->delete();
                }
            }

            if($form_data->tt_foc_type > 0 && $old_tt_foc_type == 0)
            {
                $approval = $this->ttApprovalProcess($pi_master_data);
                if(!$approval)
                {
                    return ['message' => 'Failed to send for approval', 'status' => 'error'];
                }
            }
            // dd('ok');
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'PI '.$pi_master_data->pi_no.' updated successfully!';
            $data['booking_id'] = $pi_master_data->id;
            $data['url'] = url('merch/proforma_invoice');
        } catch (\Exception $e) {
            DB::rollBack();
            // session()->forget('pi_random_code');
            $data['message'] = $e->getMessage();
        }
        return $data; 
    }

    private function updateThreadPIDetails($item)
    {
        $count = 0;
        $old_detail_ids = CmPiSizeDetail::where('cm_pi_details_id',$item->cm_pi_details_id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->pi_data as $data) {
            if(count($data->shades) == 0 || $data->checked == false){
                continue;
            }
            foreach ($data->shades as $shade) {
                if($shade->shade_id && count($shade->texes) > 0){
                    foreach ($shade->texes as $tex) {
                        if($tex->tex_id && $tex->pi_qty > 0)
                        {
                            if(isset($tex->cm_pi_size_details_id) && !empty($tex->cm_pi_size_details_id))
                            {
                                $new_detail_ids[] = $tex->cm_pi_size_details_id;
                                $updated = CmPiSizeDetail::findOrFail($tex->cm_pi_size_details_id)->update([
                                    'garment_qty' => $data->pi_garments_qty,
                                    'shade_id' => $shade->shade_id,
                                    'tex_id' => $tex->tex_id,
                                    'brand' => $tex->brand,
                                    'size_length' => $tex->length,
                                    'pi_unit_consumption' => $tex->pi_unit_consumption,
                                    'pi_price' => $tex->unit_price,
                                    'pi_qty' => $tex->pi_qty,
                                    'pi_value' => $tex->pi_value,
                                    'remarks' => $item->thread_library_type == 1 ? $shade->remarks : $tex->remarks,      
                                ]);
                                if($updated)
                                {
                                    $count++;
                                }
                            }
                        }
                    }
                }
            }
        }
        $remove_detail_ids = array_diff($old_detail_ids,$new_detail_ids);
        if(count($remove_detail_ids) > 0)
        {
            CmPiSizeDetail::whereIn('id',$remove_detail_ids)->delete();
        }
        return $count > 0 ? true : false;
    }

    private function updateSingleLayerPIDetails($item)
    {
        $count = 0;
        $old_detail_ids = CmPiSizeDetail::where('cm_pi_details_id',$item->cm_pi_details_id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->pi_data as $data) {
            if($data->pi_qty > 0)
            {
                if(isset($data->cm_pi_size_details_id) && !empty($data->cm_pi_size_details_id))
                {
                    $new_detail_ids[] = $data->cm_pi_size_details_id;
                    $updated = CmPiSizeDetail::findOrFail($data->cm_pi_size_details_id)->update([
                        'garment_qty' => $data->pi_garments_qty,
                        'pi_unit_consumption' => $data->pi_unit_consumption,
                        'pi_price' => $data->unit_price,
                        'pi_qty' => $data->pi_qty,
                        'pi_value' => $data->pi_value,
                    ]);
                    if($updated)
                    {
                        $count++;
                    }
                }

            }
            
        }
        $remove_detail_ids = array_diff($old_detail_ids,$new_detail_ids);
        if(count($remove_detail_ids) > 0)
        {
            CmPiSizeDetail::whereIn('id',$remove_detail_ids)->delete();
        }
        return $count > 0 ? true : false;
    }

    private function updateDoubleLayerPIDetails($item)
    {
        $count = 0;
        $old_detail_ids = CmPiSizeDetail::where('cm_pi_details_id',$item->cm_pi_details_id)->pluck("id")->toArray();
        $new_detail_ids = [];
        foreach ($item->pi_data as $data) {
            if(count($data->sizes) == 0){
                continue;
            }
            foreach ($data->sizes as $size) {
                if($size->pi_qty > 0)
                {
                    if(isset($size->cm_pi_size_details_id) && !empty($size->cm_pi_size_details_id))
                    {
                        $new_detail_ids[] = $size->cm_pi_size_details_id;
                        $updated = CmPiSizeDetail::findOrFail($data->cm_pi_size_details_id)->update([
                             'pi_unit_consumption' => $size->pi_unit_consumption,
                            'pi_price' => $size->unit_price,
                            'pi_qty' => $size->pi_qty,
                            'pi_value' => $size->pi_value,
                            'teeth_color' => $size->teeth_color,
                            'puller_color' =>$size->puller_color,
                            'teeth_color_reference' => $size->teeth_color_reference,
                            'puller_color_reference' => $size->puller_color_reference,
                        ]);
                        if($updated)
                        {
                            $count++;
                        }
                    }
                }
                
            }  
        }
       $remove_detail_ids = array_diff($old_detail_ids,$new_detail_ids);
        if(count($remove_detail_ids) > 0)
        {
            CmPiSizeDetail::whereIn('id',$remove_detail_ids)->delete();
        }
        return $count > 0 ? true : false;
    }
    //End :: PI Update

    //Start :: Revise PI
    public function createRevisePI($request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $form_data = json_decode($request->data);
            $userId = auth()->id();
            $file_names = [];
            $folder_name  = 'pi-files/'.date('Y').'/'.date('m').'/';
            $new_pi_items = collect($form_data->items)->filter(function($item){
                return isset($item->cm_pi_details_id) ? $item : null;
            })->filter()->values()->keyBy('bom_id');

            $ref_pi_data = CmPiMaster::findOrFail($form_data->ref_pi_id);
            $pi_master_data = CmPiMaster::create(collect($form_data)->only([
                'pi_no', 'mr_supplier_sup_id', 'pi_date', 'pi_category', 'pi_last_date', 'ship_mode', 
                'total_pi_value', 'total_pi_qty', 'mr_buyer_b_id', 'unit_id',  'pi_type', 'last_shipment_date', 
                'contract_id', 'sc_amend_id',  'tt_foc_type', 'tt_payment_type', 'notify_unit_id', 'freight_charge',"currency_id"
            ])->merge([
                'created_by'    => $userId,
                'new_pi'        => 1,
                'pi_status'     => 'Active',
                'ref_pi_id'     => $ref_pi_data->id,
                'ref_pi_value'     => $ref_pi_data->total_pi_value,
                'freight_charge'     => $form_data->freight_charge > 0 ? $form_data->freight_charge : 0,
                'booking_no'    => $ref_pi_data->booking_no,
                "zipper_library_type" => collect($form_data->items)->first()->zipper_library_type,
                "thread_library_type" => collect($form_data->items)->first()->thread_library_type,
                'booking_master_ids'    => $ref_pi_data->booking_master_ids
            ])->toArray());

            $previousPIDetails = CmPiDetail::whereIn('mr_order_bom_costing_booking_id',array_keys($new_pi_items->toArray()))
            ->selectRaw('mr_order_bom_costing_booking_id, SUM(pi_qty) as pi_qty')
            ->groupBy('mr_order_bom_costing_booking_id')        
            ->pluck('pi_qty','mr_order_bom_costing_booking_id');

            $old_pi_qty = CmPiDetail::whereIn('id',$new_pi_items->pluck('cm_pi_details_id')->unique()->toArray())->pluck('pi_qty','id')->toArray();
            foreach ($new_pi_items as $item) {
                $old_details_data = CmPiDetail::findOrFail($item->cm_pi_details_id);
                if($item->ref_item == 'fabric' && ($old_details_data->garments_qty > $item->pi_garments_qty))
                {
                    $order_data = DB::table('mr_order_entry as o')
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->where('o.order_id',$item->order_id)
                    ->selectRaw("o.order_id,o.order_code,s.stl_no,s.stl_id,o.order_qty as qty")
                    ->get();

                    DB::table('mr_order_ref_liability')->insert([
                         'order_id' =>  $item->order_id,
                         'master_order_id'=>  $item->order_id,
                         'qty' =>  -($old_details_data->garments_qty - $item->pi_garments_qty),
                         'meta_data' => json_encode($order_data),
                         'created_by' => auth()->user()->id
                    ]);
                }
                $pi_details_info = $this->store_revise_pi_detail_data($item,$pi_master_data);
                $pi_details_data = CmPiDetail::create($pi_details_info);
              
                if(!$pi_details_data){
                    DB::rollBack();
                    return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                }
              
                $total_pi_qty = (($previousPIDetails[$item->bom_id] ?? 0) - $old_pi_qty[$item->cm_pi_details_id])  + $item->pi_qty;
                $bomData = MrOrderBomCostingBooking::where('id',$item->bom_id)->first();
                if($bomData)
                {
                    $bomData->pi_qty = $total_pi_qty;
                    $bomData->pi_status = $total_pi_qty >=$bomData->booking_qty ? 1 : 2;
                    $bomData->update();
                }
                
                //Booking Details Info
                $details_info = [];
                if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                {
                    $details_info = $this->storeThreadPIDetails($item,$pi_master_data,$pi_details_data);
                }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                {
                    
                    $details_info = $this->storeDoubleLayerPIDetails($item,$pi_master_data,$pi_details_data);
                }else{
                    $multi_layer_booking = false;
                    $columns = (array) $item->columns;
                    if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                    {
                        $multi_layer_booking = true;
                    }

                    if($multi_layer_booking)
                    {
                        $details_info = $this->storeDoubleLayerPIDetails($item,$pi_master_data,$pi_details_data);
                    }else{
                        $details_info = $this->storeSingleLayerPIDetails($item,$pi_master_data,$pi_details_data);
                    }
                    
                }

                if(count($details_info) > 0){
                    $details_data = CmPiSizeDetail::insert($details_info);
                    if(!$details_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking details creation failed!';
                    }
                }
            }

            $new_booking_items = collect($form_data->items)->filter(function($item){
                return !isset($item->cm_pi_details_id) ? $item : null;
            })->filter()->values()->keyBy('bom_id');

            $booking_no = null;
            $booking_id = null;
            if($new_booking_items->isNotEmpty())
            {
                $this->newBookingService->unit_id = $form_data->unit_id;
                $this->newBookingService->buyer_id = $form_data->mr_buyer_b_id;
                $this->newBookingService->zipper_library_type = $form_data->zipper_library_type;
                $this->newBookingService->thread_library_type = $form_data->thread_library_type;
               
                $booking_master_data = MrBookingMaster::create(collect($form_data)->only([
                    "unit_id","notify_unit_id","mr_buyer_b_id","currency_id","zipper_library_type","thread_library_type"
                ])->merge([
                    "category" => 'Assort',
                    'mr_booking_id'      => $this->newBookingService->generateBookingNo(),
                    'booking_supplier_id' => $form_data->mr_supplier_sup_id,
                    'mr_supplier_sup_id' => $form_data->mr_supplier_sup_id,
                    'total_booking_qty' => $new_booking_items->sum('total_booking_qty'),
                    'total_booking_value' => round($new_booking_items->sum('total_booking_value'),2),
                    'created_by'         => $userId,
                    'new_booking'        => 1,
                    'status'        => 1,
                ])->toArray());
                if(!$booking_master_data){
                    DB::rollBack();
                    return $data['message'] = 'Booking creation failed!';
                }
                $booking_no = $booking_master_data->mr_booking_id;
                $booking_id = $booking_master_data->id;
                $previousBookings = MrBooking::whereIn('mr_order_bom_costing_booking_id',array_keys($new_booking_items->toArray()))
                ->selectRaw('mr_order_bom_costing_booking_id, SUM(booking_qty) as booked_qty')
                ->groupBy('mr_order_bom_costing_booking_id')        
                ->pluck('booked_qty','mr_order_bom_costing_booking_id');

                $previousPIDetails = CmPiDetail::whereIn('mr_order_bom_costing_booking_id',array_keys($new_booking_items->toArray()))
                ->selectRaw('mr_order_bom_costing_booking_id, SUM(pi_qty) as pi_qty')
                ->groupBy('mr_order_bom_costing_booking_id')        
                ->pluck('pi_qty','mr_order_bom_costing_booking_id');

                foreach ($new_booking_items as $i => $item) {
                    // dd($item);
                    //Booking Info
                    $booking_info = ['booking_master_id' => $booking_master_data->id, 'mr_booking_id' => $booking_master_data->mr_booking_id] + $this->newBookingService->booking_data($item);
   
                    $booking_data = MrBooking::create($booking_info);
                    if(!$booking_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                    }
                    //Pi Details Info
                    $pi_details_info = $this->booking_data_to_pi_details_for_revise($item,$pi_master_data, $booking_data);
                    $pi_details_data = CmPiDetail::create($pi_details_info);
                    if(!$pi_details_data){
                        DB::rollBack();
                        return $data['message'] ='Order No. '.$item->order_code.' item '.$item->item.' booking creation failed!';
                    }
                   
                    $total_booked_qty = ($previousBookings[$item->bom_id] ?? 0) + $item->total_booking_qty;
                    $total_pi_qty = ($previousPIDetails[$item->bom_id] ?? 0) + $item->total_booking_qty;
                    MrOrderBomCostingBooking::where('id',$item->bom_id)->update([
                        'booking_qty' => $total_booked_qty,
                        'booking_status' => $total_booked_qty >= $item->required_qty ? 1 : 2,
                        'pi_qty' => $total_pi_qty,
                        'pi_status' => $total_pi_qty >= $bomData->booking_qty ? 1 : 2
                    ]);
                    //Booking Details Info
                    $details_info = [];
                    if(in_array($item->mr_cat_item_id,[38,167,632]))//38=Sewing Thread,167=Thread,632=D-CORE
                    {
                        $details_info = $this->newBookingService->storeThreadBookingDetails($item,$booking_master_data,$booking_data,$userId);
                    }elseif(in_array($item->mr_cat_item_id,[26,189,586,636]))//26=Zipper,189=Drawcord,586=Hidden Zipper,636=Draw Cord
                    {
                        $details_info = $this->newBookingService->storeZipperBookingDetails($item,$booking_master_data,$booking_data,$userId);
                    }else{
                        $multi_layer_booking = false;
                        $columns = (array) $item->columns;
                        if(count($columns) > 1 && in_array(array_key_last($columns),['size_id','size_name','size_length']))
                        {
                            $multi_layer_booking = true;
                        }

                        if($multi_layer_booking)
                        {
                            $details_info = $this->newBookingService->storeDoubleLayerBookingDetails($item,$booking_master_data,$booking_data);
                        }else{
                            $details_info = $this->newBookingService->storeSingleLayerBookingDetails($item,$booking_master_data,$booking_data);
                        }
                        
                    }
                 
                    if(count($details_info) > 0){
                        $details_data = MrBookingDetail::insert($details_info);
                        
                        $pi_size_details = array_map(function ($item) use ($pi_master_data,$pi_details_data){
                            return [
                                'cm_pi_master_id'            => $pi_master_data->id,
                                'cm_pi_details_id'           => $pi_details_data->id,
                                'garment_qty'                => $item['garment_qty'] ?? null,
                                'po_id'                      => $item['po_id'] ?? null,
                                'clr_id'                     => $item['clr_id'] ?? null,
                                'size_id'                    => $item['size_id'] ?? null,
                                'size_name'                  => $item['size_name'] ?? null,
                                'mr_product_size_name'       => $item['mr_product_size_name'] ?? null,
                                'tape_id'                    => $item['tape_id'] ?? null,
                                'size_length'                => $item['size_length'] ?? null,
                                'teeth_color'                => $item['teeth_color'] ?? null,
                                'puller_color'               => $item['puller_color'] ?? null,
                                'teeth_color_reference'      => $item['teeth_color_reference'] ?? null,
                                'puller_color_reference'     => $item['puller_color_reference'] ?? null,
                                'po_details'                 => json_encode([]),
                                'po_no'                      => $item['po_no'] ?? null,
                                'booking_garments_qty'       => $item['garment_qty'] ?? null,
                                'shade_id'                   => $item['shade_id'] ?? null,
                                'brand'                      => $item['brand'] ?? null,
                                'tex_id'                     => $item['tex_id'] ?? null,
                                'bk_unit_consumption'        => $item['unit_consumption'] ?? null,
                                'pi_unit_consumption'        => $item['unit_consumption'] ?? null,
                                'bk_unit_price'              => $item['price'] ?? null,
                                'pi_price'                   => $item['price'] ?? null,
                                'bk_qty'                     => $item['qty'] ?? null,
                                'pi_qty'                     => $item['qty'] ?? null,
                                'bk_value'                   => $item['value'] ?? null,
                                'pi_value'                   => $item['value'] ?? null,
                                'description'                => $item['description'] ?? null,
                                'remarks'                    => $item['remarks'] ?? null,
                                'country_id'                 => $item['country_id'] ?? null,
                                'percentage'                 => $item['percentage'] ?? null,
                                'extra_qty'                  => $item['extra_qty'] ?? null,
                                'stitch_position'            => $item['stitch_position'] ?? null,
                                'booking_req_qty'            => $item['req_qty'] ?? null,
                                'created_at'                 => now(),
                            ];
                        }, $details_info);

                        CmPiSizeDetail::insert($pi_size_details);

                    }
                    

                }
            }
      
            if(!$pi_master_data){
                DB::rollBack();
                return $data['message'] = 'PI creation failed!';
            }

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $file_names[] = [
                        'file'       => $this->upload_file($file,$folder_name),
                        'subject_id'      => $pi_master_data->id,
                        'subject_type'      => 'PI',
                        'path'      => 'storage',
                    ];
                }
            }
            if(count($file_names) > 0){
               $pi_file = MrFile::insert($file_names);
                if(!$pi_file){
                    DB::rollBack();
                    return $data['message'] = 'PI files upload failed!';
                }
            }

            $pi_master_data->booking_no = implode(',',array_merge(explode(',',$pi_master_data->booking_no),[$booking_no]));
            $pi_master_data->booking_master_ids = implode(',',array_merge(explode(',',$pi_master_data->booking_master_ids),[$booking_id]));
            $pi_master_data->save();
            DB::commit();
            $data['status'] = 'success';
            $data['message'] = 'Revise PI '.$pi_master_data->pi_no.' created successfully!';
            $data['pi_id'] = $pi_master_data->id;
            $data['url'] = url('merch/proforma_invoice');
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    private function store_revise_pi_detail_data($item,$pi_master_data)
    {
        return [
            'order_id' => $item->order_id, 
            'mr_supplier_sup_id' => $pi_master_data->mr_supplier_sup_id, 
            'mr_order_bom_costing_booking_id' => $item->bom_id, 
            'mr_cat_item_mcat_id' => $item->mr_cat_item_mcat_id, 
            'mr_cat_item_id' => $item->mr_cat_item_id, 
            'clr_id' => $item->clr_id ?? null, 
            'art_id' => $item->mr_article_id, 
            'size' => null, 
            'bk_consumption' => $item->booking_unit_consumption, 
            'consumption' => $item->pi_unit_consumption, 
            'uom' => $item->uom, 
            'req_qty' => null, 
            'booking_qty' => $item->booking_qty, 
            'pi_qty' => $item->pi_qty, 
            'booking_ids' => is_array($item->booking_ids) && count($item->booking_ids) > 0 ? implode(',',$item->booking_ids) : $item->booking_ids,
            'booking_master_ids' => is_array($item->booking_master_ids) && count($item->booking_master_ids) > 0 ? implode(',',$item->booking_master_ids) : $item->booking_master_ids,
            'pi_id' => $pi_master_data->id, 
            'bk_unit_price' => $item->total_price, 
            'pi_unit_price' => $item->unit_price,
            'bk_value' => $item->booking_value, 
            'pi_value' => $item->pi_value, 
            'hs_code' => $item->hs_code, 
            'depends_on' => $item->depends_on, 
            'booking_garments_qty' => $item->booking_garments_qty, 
            'garments_qty' => $item->pi_garments_qty, 
            "zipper_library_type" => $item->zipper_library_type,
            "thread_library_type" => $item->thread_library_type,
            "group_key" => $item->group_key,
            'po_details' => json_encode([])
        ];
    }

    private function booking_data_to_pi_details_for_revise($item,$pi_master_data, $booking_info)
    {
        return [
            'pi_id' => $pi_master_data->id,
            'order_id' => $item->order_id, 
            'mr_supplier_sup_id' => $pi_master_data->mr_supplier_sup_id, 
            'mr_order_bom_costing_booking_id' => $item->bom_id, 
            'mr_cat_item_mcat_id' => $item->mr_cat_item_mcat_id, 
            'mr_cat_item_id' => $item->mr_cat_item_id, 
            'clr_id' => $item->clr_id ?? null, 
            'art_id' => $item->mr_article_id, 
            'size' => null, 
            'bk_consumption' => $item->total_booking_consumption, 
            'consumption' => $item->total_booking_consumption, 
            'uom' => $item->uom, 
            'req_qty' => null, 
            'booking_qty' => $item->total_booking_qty, 
            'pi_qty' => $item->total_booking_qty, 
            'booking_ids' => $booking_info->id, 
            'booking_master_ids' => $booking_info->booking_master_id, 
            'bk_unit_price' => $item->total_booking_price, 
            'pi_unit_price' => $item->total_booking_price,
            'bk_value' => $item->total_booking_value, 
            'pi_value' => $item->total_booking_value, 
            'hs_code' => $item->hs_code ?? null, 
            'depends_on' => $item->depends_on, 
            'booking_garments_qty' => $item->total_garments_qty, 
            'garments_qty' => $item->total_garments_qty, 
            "zipper_library_type" => $this->newBookingService->zipper_library_type,
            "thread_library_type" => $this->newBookingService->thread_library_type,
            "group_key" => $item->group_key,
            'po_details' => json_encode([])
        ];
    }
    //End :: Revise PI

    //Start :: PI Cancel

    public function cancelPiItems(int $id)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            
            $oldMaster = CmPiMaster::findOrFail($id);

            $newMaster = $oldMaster->replicate();
            $newMaster->pi_no = $oldMaster->pi_no.'-CANCEL';
            $newMaster->ref_pi_id = $oldMaster->id;
            $newMaster->ref_pi_value = $oldMaster->total_pi_value;
            $newMaster->cancel_status = 1;
            $newMaster->btb_status = 0;
            $newMaster->created_by = auth()->user()->id;
            $newMaster->created_at = now();
            $newMaster->updated_at = now();
            $newMaster->save();

            $detailIdMap = [];

            $oldDetails = CmPiDetail::where('pi_id', $oldMaster->id)->get();

            foreach ($oldDetails as $detail) {
                $newDetail = $detail->replicate();
                $newDetail->pi_id = $newMaster->id;
                $newDetail->created_at = now();
                $newDetail->updated_at = now();
                $newDetail->save();
                $detailIdMap[$detail->id] = $newDetail->id;
                $item = MrCatItem::findOrFail($detail->mr_cat_item_id);
                if($item->ref_item == 'fabric')
                {
                    $order_data = DB::table('mr_order_entry as o')
                    ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
                    ->where('o.order_id',$detail->order_id)
                    ->selectRaw("o.order_id,o.order_code,s.stl_no,s.stl_id,o.order_qty as qty")
                    ->get();

                    DB::table('mr_order_ref_liability')->insert([
                         'order_id' =>  $detail->order_id,
                         'master_order_id'=>  $detail->order_id,
                         'qty' =>  -$detail->garments_qty,
                         'meta_data' => json_encode($order_data),
                         'created_by' => auth()->user()->id
                    ]);
                }
            }

            $oldSizes = CmPiSizeDetail::where('cm_pi_master_id', $oldMaster->id)->get();

            if($oldSizes->isNotEmpty())
            {
                foreach ($oldSizes as $size) {
                    $newSize = $size->replicate();
                    $newSize->cm_pi_master_id = $newMaster->id;
                    $newSize->cm_pi_details_id = $detailIdMap[$size->cm_pi_details_id];
                    $newSize->created_at = now();
                    $newSize->updated_at = now();
                    $newSize->save();
                }
            }
            
            $oldZippers = CmPiZipperDetail::where('cm_pi_master_id', $oldMaster->id)->get();

            if($oldZippers->isNotEmpty())
            {
                foreach ($oldZippers as $zipper) {
                    $newZipper = $zipper->replicate();
                    $newZipper->cm_pi_master_id = $newMaster->id;
                    $newZipper->cm_pi_details_id = $detailIdMap[$zipper->cm_pi_details_id];
                    $newZipper->created_at = now();
                    $newZipper->updated_at = now();
                    $newZipper->save();
                }
            }
            DB::commit();
            if($newMaster)
            {
                $data['status'] = 'success';
                $data['message'] = 'Cancel PI '.$newMaster->pi_no.' created successfully!';
            }else{
                $data['message'] = "Failed to create cancel PI";
            }
            
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }
    //End :: PI Cancel

}