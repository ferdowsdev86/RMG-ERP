<?php
namespace App\Services\Merch;

use Illuminate\Support\Facades\DB;

class NewBookingService
{
    private CONST DEPENDS_ON = [
        '1' => ['clr_name'],
        '2' => ['size_name'],
        '3' => ['clr_name','size_name'],
        '4' => ['cnt_id'],
        '5' => ['po_id','clr_name','size_name'],
        '6' => ['waist'],
        '7' => ['po_no'],
    ];

    private CONST COLUMN_SEQUENCE = ['po_id','po_no','cnt_id','clr_name','size_name','waist'];

    private $orderWisePOData = [];
    private $poWiseSizeData = [];
    private $styleWiseColorData = [];
    private $styleWiseSizeData = [];
    private $previousBookingBreakDownData = [];
    private $previousZipperBookingBreakDownData = [];
    private $previousBookingValue = [];
    private $orderLiabilityQty = [];
    private $buyer_id = null;
    private $supplier_id = null;
    private $thread_library_type = null;
    private $booking_items = [];
    private $size_measurements = [];
    private $articles = [];
    private $texes = [];
    private $brands = [];
    private $shades = [];
    private $uoms = [];
    private $error_msg = [];


    public function attributes()
    {
        $units        = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3])->selectRaw("hr_unit_id as id,hr_unit_short_name as name")->orderBy("hr_unit_id","asc")->get()->keyBy('id')->toArray();
        $buyers       = DB::table('mr_buyer')->selectRaw("b_id as id,b_name as name")->orderBy("b_name","asc")->get()->keyBy('id')->toArray();
        $suppliers    = DB::table('mr_supplier')->selectRaw("sup_id as id,sup_name as name,sup_type")->orderBy("sup_name","asc")->get()->keyBy('id')->toArray();
        $uoms         = DB::table('uom')->selectRaw("id,measurement_name as name")->get()->keyBy('id')->toArray();
        return compact('units','buyers','suppliers','uoms');
    }

    public function orderWiseItemList($request)
    {
        $query = DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.id as bom_id','c.mr_material_category_mcat_id as mr_cat_item_mcat_id','c.mr_cat_item_id','i.item_name as item','c.mr_supplier_sup_id as sup_id','c.mr_article_id','a.art_name',
            'o.order_id','o.order_code', 'o.order_qty', 'o.costing_status', 'o.mr_season_se_id', 'o.order_delivery_date', 'o.order_type', 'o.sales_contract_id', DB::raw("'order_costing' as bom_type"),
            DB::raw("'order_costing' as booking_type"), DB::raw('(CASE
            WHEN o.order_type = "1" THEN "Bulk"
            WHEN o.order_type = "2" THEN "Sample"
            WHEN o.order_type = "3" THEN "Bulk & Sample"
            WHEN o.order_type = "5" THEN "SMS" END) as order_type_data'),'s.stl_id', 's.stl_no','s.stl_product_name', 'sc.lc_contract_no','c.uom as costing_uom','c.consumption','c.extra_percent',
            'o.order_qty as garments_qty','c.precost_req_qty','c.precost_unit_price as unit_price','c.precost_value','c.depends_on','se.se_name','a.composition','a.construction',
           DB::raw("ROUND((c.consumption * IFNULL(c.extra_percent,1)) / 100, 4) as extra_qty"),
        DB::raw("ROUND(((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption, 4) as unit_consumption"),
        DB::raw("ROUND((((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption) * o.order_qty) as required_qty"),
        DB::raw("ROUND((((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption) * c.precost_unit_price, 4) as total_price"),
        DB::raw("ROUND(((((c.consumption * IFNULL(c.extra_percent,1)) / 100) + c.consumption) * o.order_qty)*c.precost_unit_price, 2) as total_value"),
        'c.clr_id','c.size','scat.msubcat_name as sub_category_name','c.zipper_type'
            )
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->join('cm_sales_contract as sc', 'o.sales_contract_id', 'sc.id')
            ->join('mr_cat_item as i', 'c.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_material_sub_cat as scat', 'i.mr_material_sub_cat_id', 'scat.msubcat_id')
            ->leftJoin('mr_article as a', 'c.mr_article_id', 'a.id')
            ->leftJoin('mr_season as se', 'o.mr_season_se_id', 'se.se_id')
            ->where('o.mr_buyer_b_id', $request->mr_buyer_b_id)
            ->whereDate('o.order_delivery_date', '>', date('Y-m-d', strtotime('-7 month')))
            ->where('c.booking_status', '<>', 1)
            ->where('c.booking_status', '<>', 4)
            ->where("o.order_qty",">",0)
            ->whereIn('o.order_type',[1,2,3,5])
            ->whereIn('c.mr_supplier_sup_id', $request->mr_supplier_sup_id)
            ->get();
        return $query;
    }

    public function generateItemBookingData($request)
    {
        $data['status'] = 'success';
        try {
            $this->buyer_id = $request->buyer_id;
            $this->supplier_id = $request->supplier_id;
            $this->thread_library_type = $request->thread_library_type;
            $this->booking_items = $request->items;
            $this->uoms = DB::table('uom')->selectRaw("id,measurement_name as name")->get()->keyBy('name')->toArray();
            $this->bookingPreviousData();
            $this->bookingPOColorData();
            $this->bookingLibraryData();
            foreach ($this->booking_items as &$item) {
                $groupKey = implode('_',[$item['bom_id'],$item['order_id'],$item['bom_type'],$item['mr_cat_item_id']]);
                $item['expand'] = true;
                $item['uom'] = $this->uoms[$item['costing_uom']]->id ?? '';
                $item['booked_value'] = isset($this->previousBookingValue[$groupKey]) ? $this->previousBookingValue[$groupKey] : 0;
                $item['remaining_value'] =  $item['total_value'] - $item['booked_value'];
                $item['remarks'] =  null;
                $item['booking_data'] = [];
                if(in_array($item['mr_cat_item_id'],[38,167,632]))
                {
                    $item['booking_data'] = $this->threadBookingData($item);
                }elseif (in_array($item['mr_cat_item_id'],[26,189,586,636])) {
                    $item['booking_data'] = $this->zipperBookingData($item);
                }else{
                    $booking_data = $this->otherItemsBookingData($item);
                    if($booking_data['status'] == 'error'){
                        $data['status'] = 'error';
                        $this->error_msg = array_merge($this->error_msg, $booking_data['message']);
                        $data['message'] = $this->error_msg;
                    }
                    $item['booking_data'] = $booking_data['values'] ?? [];
                    $item['group_key'] = $booking_data['group_key'] ?? '';
                    $item['po_data'] = $this->orderWisePOData[$item['order_id']] ?? [];
                }
                
                $item['total_garments_qty'] = collect($item['booking_data'])->sum('garments_qty') ?? 0;
                $item['total_unit_consumption'] = round(collect($item['booking_data'])->avg('unit_consumption') ?? 0,4);
                $item['total_unit_price'] = collect($item['booking_data'])->avg('unit_price') ?? 0;
                $item['total_booking_price'] = round($item['total_unit_consumption'] * $item['total_unit_price'],4);
                $item['total_booking_price_variation'] = round($item['total_price'] - $item['total_booking_price'],4);
                $item['total_booking_required_qty'] = collect($item['booking_data'])->sum('required_qty') ?? 0;
                $item['total_booked_qty'] = collect($item['booking_data'])->sum('booked_qty') ?? 0;
                $item['total_booking_qty'] = collect($item['booking_data'])->sum('booking_qty') ?? 0;
                $item['total_booking_value'] = number_format(collect($item['booking_data'])->sum('booking_value') ?? 0, 2, '.', '');

            }
        
            $data['items'] = collect($this->booking_items)->values()->toArray();
            // dd($data['items']);
            $data['articles'] = $this->articles;
        } catch (\Exception $th) {
            $data['status'] = 'error';
            $this->error_msg[] = $th->getMessage();
            $data['message'] = $this->error_msg;
        }
        return $data;
    }

    public function storeData($request)
    {
        
    }

    private function bookingPreviousData()
    {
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
                $this->previousZipperBookingBreakDownData = DB::table('mr_booking as b')
                    ->select([
                        'b.mr_order_bom_costing_booking_id as bom_id',
                        'b.mr_cat_item_id',
                        'b.depends_on',
                        'bd.po_id',
                        'bd.tape_id',
                        'bd.clr_id',
                        'bd.size_length',
                        'bd.size_name',
                        DB::raw('COALESCE(bd.booking_qty, b.booking_qty) as booked_qty'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.clr_id, 0), COALESCE(bd.size_name, 0)) as clr_size'),
                        DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.clr_id, 0), COALESCE(bd.size_name, 0)) as po_clr_size'),
                        // DB::raw('CONCAT_WS("-", COALESCE(bd.tape_id, 0), COALESCE(bd.size_length, 0)) as tape_size'),
                        // DB::raw('CONCAT_WS("-", COALESCE(bd.po_id, 0), COALESCE(bd.tape_id, 0), COALESCE(bd.size_length, 0)) as po_tape_size'),
                    ])
                    ->leftJoin('mr_booking_size_details as bd', 'b.id', '=', 'bd.booking_id')
                    ->whereIn('b.mr_order_bom_costing_booking_id', $previouslyBookedbomIds)
                    ->get()
                    ->groupBy('bom_id');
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

    private function bookingPOColorData()
    {
        $orderIds = collect($this->booking_items)->pluck('order_id')->unique();
        $styleIds = collect($this->booking_items)->pluck('stl_id')->unique();

        $purchaseOrder = DB::table('mr_purchase_order as po')
            ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
            ->join('mr_material_color as clr','po.clr_id','clr.clr_id')
            ->selectRaw("po.mr_order_entry_order_id as order_id,po.po_id,po.po_no,cnt.cnt_id,cnt.cnt_name,po.po_qty,po.remarks,
            clr.clr_id,clr.clr_name,clr.clr_addt_name,CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,
            CONCAT_WS('_',po.po_no,clr.clr_name)  as po_no_clr_name,
            CONCAT_WS('_',po.po_id,clr.clr_name)  as po_id_clr_name,
            CONCAT_WS('_',po.po_no,clr.clr_id)  as po_no_clr_id,
            CONCAT_WS('_',po.po_no,cnt.cnt_id)  as po_no_cnt_id,
            CONCAT_WS('_',cnt.cnt_id,clr.clr_name)  as cnt_id_clr_name,
            CONCAT_WS('_',po.po_no,cnt.cnt_id,clr.clr_name)  as po_no_cnt_id_clr_name")
            ->whereIn('po.mr_order_entry_order_id', $orderIds)
            ->get();

        $getPoIds = collect($purchaseOrder)->pluck('po_id')->unique();
        $this->orderWisePOData = collect($purchaseOrder)->groupBy('order_id', true)->toArray();
        $this->poWiseSizeData = DB::table('mr_po_size_qty as psq')
            ->join('mr_product_size as s','psq.mr_product_size_id','s.id')
            ->select('psq.po_id', 'psq.mr_product_size_id as size_id','s.mr_product_pallete_name as size_name', 'psq.qty as size_qty')
            ->whereIn('psq.po_id', $getPoIds)
            ->get();
        $this->styleWiseColorData = DB::table('mr_style_color as sc')
         ->join('mr_material_color as clr','sc.clr_id','clr.clr_id')
        ->whereIn('sc.stl_id',$styleIds)
        ->selectRaw("sc.stl_id,sc.clr_id,clr.clr_name,clr.clr_addt_name,
        CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,'0' as po_qty,null as po_no,null as po_id")
        ->get()
        ->groupBy('stl_id')
        ->toArray();
        $this->styleWiseSizeData = DB::table('mr_stl_size_group as sg')
        ->join('mr_product_size as s','sg.mr_product_size_group_id','s.mr_product_size_group_id')
        ->whereIn('sg.mr_style_stl_id',$styleIds)
        ->selectRaw("sg.mr_style_stl_id,s.id as size_id,s.mr_product_pallete_name as size_name,'0' as size_qty,null as po_id")
        ->get()
        ->groupBy('mr_style_stl_id')->toArray();
    }

    private function bookingLibraryData()
    {
        $this->articles = DB::table('mr_article')->where('mr_supplier_sup_id',$this->supplier_id)->selectRaw("id,art_name as name")->get();
    }

    private function threadBookingData()
    {
        
    }

    private function zipperBookingData($item)
    {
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

        $poData = collect($this->orderWisePOData[$item['order_id']] ?? [])->groupBy('po_no_clr_id');
        $data['group_key'] = 'po_no_clr_id';
        $poData = $poData->groupBy($data['group_key'])->map(function($clr) use ($item) {
            $po_clr_data = [];
            $clr_info = $clr->first();
            $po_clr_data['po_id'] = $clr_info->po_id;
            $po_clr_data['po_no'] = $clr_info->po_no;
            $po_clr_data['clr_id'] = $clr_info->clr_id;
            $po_clr_data['clr_name'] = $clr_info->clr_name;
            $po_clr_data['clr_addt_name'] = $clr_info->clr_addt_name;
            $po_clr_data['color_text'] = $clr_info->po_no.' | '.$clr_info->color_text;
            $po_clr_data['garments_qty'] = $clr->sum('po_qty');
            $po_clr_data['unit_consumption'] = $item['unit_consumption'];
            $sizes = collect($this->poWiseSizeData)->whereIn('po_id',collect($clr)->pluck('po_id')->all()) ?? collect([]);
            $po_clr_data['sizes'] = $this->zipperSizeGroupingData($item, $sizes);

            $po_clr_data['unit_price'] = $item['unit_price'];
            $po_clr_data['total_price'] = $item['total_price'];
            $po_clr_data['price_variation'] = 0;
            $po_clr_data['required_qty'] = collect( $po_clr_data['sizes'])->sum('required_qty');
            $po_clr_data['booked_qty'] =  collect( $po_clr_data['sizes'])->sum('booked_qty');
            $po_clr_data['booking_qty'] = collect( $po_clr_data['sizes'])->sum('booking_qty');
            $po_clr_data['booking_value'] = round (collect( $po_clr_data['sizes'])->sum('booking_value'),2);
            $po_clr_data['expand'] = true;
            $po_clr_data['po_info'] = collect($clr)->pluck('po_no','po_id')->unique()->values()->toArray();
            $po_clr_data['clr_info'] = collect($clr)->pluck('clr_name','clr_id')->unique()->values()->toArray();
            return $po_clr_data;
        })->values()->toArray();
    }

    private function zipperSizeGroupingData($item, $data)
    {
        $style_reference = $item['stl_product_name'];
        $size_list = $data->groupBy('size_name', true)->map(function($q,$k) use ($item, $style_reference) {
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

            $size_data->garments_qty = collect($q)->sum('qty');
            $size_data->unit_consumption = $item['unit_consumption'];
            $size_data->extra_qty = $item['extra_qty'];
            $size_data->unit_price = $item['unit_price'];
            $size_data->total_price = $item['total_price'];
            $size_data->variation_unit_price = 0;
            return $size_data;
        })->sortBy('size_length');

        if($item[''])
    }

    private function otherItemsBookingData($item)
    {
        $data = ['status' => 'success', 'values' => [],'message' => [],'group_key' => ''];
        $dependsOn = explode(',',$item['depends_on']);
        sort($dependsOn);

        if($dependsOn[0] == '0')
        {
            $data['values'][0]['garments_qty'] = $item['garments_qty'];
            $data['values'][0]['unit_consumption'] = $item['unit_consumption'];
            $data['values'][0]['unit_price'] = $item['unit_price'];
            $data['values'][0]['total_price'] = $item['total_price'];
            $data['values'][0]['price_variation'] = 0;
            $data['values'][0]['required_qty'] = $item['required_qty'];
            $data['values'][0]['booked_qty'] =  isset($this->previousBookingBreakDownData[$item['bom_id']]) ? $this->previousBookingBreakDownData[$item['bom_id']]->sum('booked_qty') : 0;
            $data['values'][0]['booking_qty'] = $data['values'][0]['required_qty'] - $data['values'][0]['booked_qty'];
            $data['values'][0]['booking_value'] = number_format($data['values'][0]['booking_qty'] * $data['values'][0]['unit_price'],2,'.','');
        }elseif ($dependsOn[0] == 8) {
            # code...
        }else{
            $group =  [];
            foreach ($dependsOn as $value) {
                $dependsOnKey = self::DEPENDS_ON[$value];
                $group = array_unique(array_merge($group, $dependsOnKey));
            }
            $order = array_flip(self::COLUMN_SEQUENCE);
            usort($group, function ($a, $b) use ($order) {
                return ($order[$a] ?? PHP_INT_MAX) <=> ($order[$b] ?? PHP_INT_MAX);
            });

            $groupKey = implode('_',$group);
            if($groupKey == 'clr_name')
            {
                $data['group_key'] = $groupKey;
                $poData = collect($this->orderWisePOData[$item['order_id']] ?? []); 
                if($poData->isEmpty()) {
                    $styleData = collect($this->styleWiseColorData[$item['stl_id']] ?? []);
                    if($styleData->isNotEmpty()) {
                        $data['values'] = $this->clr_name_booking_data($item, $styleData);
                        return $data;
                    }
                    $data['status'] = 'error';
                    $data['message'][] = 'No color data found for order : ' . $item['order_code'] . ' and item : ' . $item['item'];
                    return $data;
                }
                $data['values'] = $this->clr_name_booking_data($item, $poData);
                
            }
            if($groupKey == 'clr_name_size_name')
            {
                $data['group_key'] = $groupKey;
                $poData = collect($this->orderWisePOData[$item['order_id']] ?? []); 
                if($poData->isEmpty()) {
                    $styleData = collect($this->styleWiseColorData[$item['stl_id']] ?? []);
                    if($styleData->isNotEmpty()) {
                        $data['values'] = $this->clr_name_size_name_booking_data($item, $styleData);
                        return $data;
                    }
                    $data['status'] = 'error';
                    $data['message'][] = 'No PO data found for order : ' . $item['order_code'] . ' and item : ' . $item['item'];
                    return $data;
                }
                $data['values'] = $this->clr_name_size_name_booking_data($item, $poData);
                
            }
            if(in_array($groupKey, ['po_id_clr_name_size_name','po_no_clr_name_size_name']))
            {
                $data['group_key'] = $groupKey;
                $poData = collect($this->orderWisePOData[$item['order_id']] ?? []); 
                if($poData->isEmpty()) {
                    $data['status'] = 'error';
                    $data['message'][] = 'No PO data found for order : ' . $item['order_code'] . ' and item : ' . $item['item'];
                    return $data;
                }
                $firstGroupKey = $groupKey == 'po_id_clr_name_size_name' ? 'po_id_clr_name' : 'po_no_clr_name';
                $data['values'] = $this->po_clr_name_size_name_booking_data($item, $poData, $firstGroupKey);
               
            }
            
            // $sizeData = collect($this->poWiseSizeData)->whereIn('po_id',collect($poData)->pluck('po_id')->all())->groupBy('po_id');


        }
        return $data;
    }

    private function po_booking_data($item, $poData)
    {
        return [];
    }

    private function clr_name_booking_data($item, $data)
    {
        return $data->groupBy('clr_name')->map(function($clr) use ($item) {
            $clr_data = [];
            $clr_info = $clr->first();
            $clr_data['clr_id'] = $clr_info->clr_id;
            $clr_data['clr_name'] = $clr_info->clr_name;
            $clr_data['clr_addt_name'] = $clr_info->clr_addt_name;
            $clr_data['color_text'] = $clr_info->color_text;
            $clr_data['garments_qty'] = $clr->sum('po_qty');
            $clr_data['unit_consumption'] = $item['unit_consumption'];
            $clr_data['unit_price'] = $item['unit_price'];
            $clr_data['total_price'] = $item['total_price'];
            $clr_data['price_variation'] = 0;
            $clr_data['required_qty'] = round($clr_data['unit_consumption'] * $clr_data['garments_qty']);
            $clr_data['booked_qty'] = 0;
            $clr_data['booking_qty'] = $clr_data['required_qty'] - $clr_data['booked_qty'];
            $clr_data['booking_value'] = round($clr_data['unit_price'] * $clr_data['booking_qty'],2);
            $clr_data['expand'] = true;
            $clr_data['po_info'] = collect($clr)->pluck('po_no','po_id')->unique()->values()->toArray();
            return $clr_data;
        })->values()->toArray();
    }

    private function clr_name_size_name_booking_data($item, $data)
    {
        // dd( collect($this->styleWiseSizeData[$item['stl_id']] ?? [])->groupBy('size_name'));
        return $data->groupBy('clr_name')->map(function($clr) use ($item) {
            $clr_data = [];
            $clr_info = $clr->first();
            $clr_data['clr_id'] = $clr_info->clr_id;
            $clr_data['clr_name'] = $clr_info->clr_name;
            $clr_data['clr_addt_name'] = $clr_info->clr_addt_name;
            $clr_data['color_text'] = $clr_info->color_text;
            $clr_data['garments_qty'] = $clr->sum('po_qty');
            $clr_data['unit_consumption'] = $item['unit_consumption'];
            // $sizes = collect($this->poWiseSizeData)->whereIn('po_id',collect($clr)->pluck('po_id')->all() ?? []) ?? collect($this->styleWiseSizeData[$item['stl_id']] ?? []);
            $poSizes = collect($this->poWiseSizeData)
                ->whereIn('po_id', collect($clr)->pluck('po_id')->all() ?? []);

            $sizes = $poSizes->isNotEmpty()
                ? $poSizes
                : collect($this->styleWiseSizeData[$item['stl_id']] ?? []);

            $clr_data['sizes'] = $sizes->count() ? $sizes->groupBy('size_name')->map(function($size) use ($item) {
                $size_data = [];
                $size_info = $size->first();
                $size_data['size_id'] = $size_info->size_id;
                $size_data['size_name'] = $size_info->size_name;
                $size_data['size_po_id'] = $size->pluck('po_id')->unique()->toArray();
                $size_data['garments_qty'] = $size->sum('size_qty');
                $size_data['unit_consumption'] = $item['unit_consumption'];
                $size_data['unit_price'] = $item['unit_price'];
                $size_data['total_price'] = $item['total_price'];
                $size_data['price_variation'] = 0;
                $size_data['required_qty'] = round($size_data['unit_consumption'] * $size_data['garments_qty']);
                $size_data['booked_qty'] = 0;
                $size_data['booking_qty'] = $size_data['required_qty'] - $size_data['booked_qty'];
                $size_data['booking_value'] = round($size_data['unit_price'] * $size_data['booking_qty'],2);
                return $size_data;
            })->sortBy('size_name')->values()->toArray() : [];
            $clr_data['unit_price'] = $item['unit_price'];
            $clr_data['total_price'] = $item['total_price'];
            $clr_data['price_variation'] = 0;
            $clr_data['required_qty'] = collect( $clr_data['sizes'])->sum('required_qty');
            $clr_data['booked_qty'] =  collect( $clr_data['sizes'])->sum('booked_qty');
            $clr_data['booking_qty'] = collect( $clr_data['sizes'])->sum('booking_qty');
            $clr_data['booking_value'] = round (collect( $clr_data['sizes'])->sum('booking_value'),2);
            $clr_data['expand'] = true;
            $clr_data['po_info'] = collect($clr)->pluck('po_no','po_id')->unique()->values()->toArray();
            return $clr_data;
        })->values()->toArray();
    }

    private function po_clr_name_size_name_booking_data($item, $poData, $firstGroupKey)
    {
        return $poData->groupBy($firstGroupKey)->map(function($clr) use ($item) {
            $po_clr_data = [];
            $clr_info = $clr->first();
            $po_clr_data['po_id'] = $clr_info->po_id;
            $po_clr_data['po_no'] = $clr_info->po_no;
            $po_clr_data['clr_id'] = $clr_info->clr_id;
            $po_clr_data['clr_name'] = $clr_info->clr_name;
            $po_clr_data['clr_addt_name'] = $clr_info->clr_addt_name;
            $po_clr_data['color_text'] = $clr_info->po_no.' | '.$clr_info->color_text;
            $po_clr_data['garments_qty'] = $clr->sum('po_qty');
            $po_clr_data['unit_consumption'] = $item['unit_consumption'];
            $po_clr_data['sizes'] = collect($this->poWiseSizeData)->whereIn('po_id',collect($clr)->pluck('po_id')->all())->groupBy('size_name')->map(function($size) use ($item) {
                $size_data = [];
                $size_info = $size->first();
                $size_data['size_id'] = $size_info->size_id;
                $size_data['size_name'] = $size_info->size_name;
                $size_data['size_po_id'] = $size->pluck('po_id')->unique()->toArray();
                $size_data['garments_qty'] = $size->sum('size_qty');
                $size_data['unit_consumption'] = $item['unit_consumption'];
                $size_data['unit_price'] = $item['unit_price'];
                $size_data['total_price'] = $item['total_price'];
                $size_data['price_variation'] = 0;
                $size_data['required_qty'] = round($size_data['unit_consumption'] * $size_data['garments_qty']);
                $size_data['booked_qty'] = 0;
                $size_data['booking_qty'] = $size_data['required_qty'] - $size_data['booked_qty'];
                $size_data['booking_value'] = round($size_data['unit_price'] * $size_data['booking_qty'],2);
                return $size_data;
            })->sortBy('size_name')->values()->toArray();
            $po_clr_data['unit_price'] = $item['unit_price'];
            $po_clr_data['total_price'] = $item['total_price'];
            $po_clr_data['price_variation'] = 0;
            $po_clr_data['required_qty'] = collect( $po_clr_data['sizes'])->sum('required_qty');
            $po_clr_data['booked_qty'] =  collect( $po_clr_data['sizes'])->sum('booked_qty');
            $po_clr_data['booking_qty'] = collect( $po_clr_data['sizes'])->sum('booking_qty');
            $po_clr_data['booking_value'] = round (collect( $po_clr_data['sizes'])->sum('booking_value'),2);
            $po_clr_data['expand'] = true;
            $po_clr_data['po_info'] = collect($clr)->pluck('po_no','po_id')->unique()->values()->toArray();
            $po_clr_data['clr_info'] = collect($clr)->pluck('clr_name','clr_id')->unique()->values()->toArray();
            return $po_clr_data;
        })->values()->toArray();
    }




}