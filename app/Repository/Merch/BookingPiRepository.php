<?php

namespace App\Repository\Merch;

use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrBookingMaster;
use DB;
use Illuminate\Support\Collection;

class BookingPiRepository
{

    public function bookingIdWiseMasterInfo($id)
    {
        return DB::table('mr_booking_masters AS b')
            ->where('b.mr_booking_id', $id)
            ->where('b.status', 0)
            ->first();
    }

    public function bookingIdWiseDetailsInfo($id)
    {
        $mr_bookings = DB::table('mr_booking AS b')
            ->where('b.mr_booking_id', $id)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();
        $booking_data = collect([]);
        if (!$mr_bookings->isEmpty()) {

            $mr_bookings = collect($mr_bookings)->groupBy('booking_type')->map(function ($q) {
                return $q->pluck('mr_order_bom_costing_booking_id')->all();
            });
            $po_costing = collect([]);
            $order_costing = collect([]);
            if (isset($mr_bookings['order_costing'])) {
                $order_costing = DB::table('mr_booking AS b')
                    ->select('b.*', 'o.order_code', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent')
                    ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
                    ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
                    ->where('b.mr_booking_id', $id)
                    ->whereIn('b.mr_order_bom_costing_booking_id', $mr_bookings['order_costing'])
                    ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                    ->get();
            }
            if (isset($mr_bookings['po_costing'])) {
                $po_costing = DB::table('mr_booking AS b')
                    ->select('b.*', 'o.order_code', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption', 'c.extra_percent')
                    ->leftJoin('mr_po_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
                    ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
                    ->where('b.mr_booking_id', $id)
                    ->whereIn('b.mr_order_bom_costing_booking_id', $mr_bookings['po_costing'])
                    ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                    ->get();
            }

            $booking_data = $po_costing->merge($order_costing);
        }

        return $booking_data;
    }

    public function getBookingInfoFilter($value)
    {

        return DB::table('mr_booking_masters AS b')
            ->where('unit_id', $value['unit_id'])
            ->where('mr_buyer_b_id', $value['buyer_id'])
            ->where('mr_supplier_sup_id', $value['supplier_id'])
            ->where('status', 0)
            ->get()
            ->toArray();
    }

    public function bookingMultiIdsWiseDetailsInfo($ids)
    {
        $mr_bookings = DB::table('mr_booking AS b')
            ->whereIn('b.mr_booking_id', $ids)
            ->orderBy('b.mr_cat_item_mcat_id', 'asc')
            ->get();

        $booking_data = collect([]);
        if (!$mr_bookings->isEmpty()) {
            foreach ($mr_bookings as $key => $value) {
                $costing = collect([]);
                if ($value->booking_type == 'order_costing') {
                    $costing = DB::table('mr_booking AS b')
                        ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption',
                            'c.extra_percent', 'o.order_code', 'o.mr_season_se_id')
                        ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
                        ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
                        ->where('b.mr_booking_id', $value->mr_booking_id)
                        ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                        ->first();
                }
                if ($value->booking_type == 'po_costing') {
                    $costing = DB::table('mr_booking AS b')
                        ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption',
                            'c.extra_percent', 'o.order_code', 'o.mr_season_se_id')
                        ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
                        ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
                        ->where('b.mr_booking_id', $value->mr_booking_id)
                        ->orderBy('b.mr_cat_item_mcat_id', 'asc')
                        ->first();
                }

                $booking_data[] = $costing;
            }

        }

        return $booking_data;

        // return DB::table('mr_booking AS b')
        //     ->select('b.*', 'c.uom', 'c.tex_count AS texcount', 'c.precost_unit_price', 'c.item_description', 'c.consumption',
        //      'c.extra_percent', 'o.order_code', 'o.mr_season_se_id')
        //     ->leftJoin('mr_order_bom_costing_booking as c', 'b.mr_order_bom_costing_booking_id', 'c.id')
        //     ->leftJoin('mr_order_entry as o', 'b.order_id', 'o.order_id')
        //     ->whereIn('b.mr_booking_id', $ids)
        //     ->orderBy('b.mr_cat_item_mcat_id', 'asc')
        //     ->get();

    }

    public function bookingMultiIdsWisePiDetailsInfo($bookIds)
    {
        return DB::table('cm_pi_details')
            ->whereIn('booking_id', $bookIds)
            ->get();
    }

    public function bookingIdWisePiDetailsInfo($bookId)
    {
        return DB::table('cm_pi_details')
            ->where('booking_id', $bookId)
            ->get();
    }

    public function zipperBookingDetails($bookingId)
    {
        return DB::table('mr_booking_size_details as mbd')
            ->select('mbd.*', 'mpo.remarks as pc_nine', 'tc.tape_color', 'mc.clr_name')
            ->leftJoin('mr_purchase_order as mpo', 'mbd.po_id', '=', 'mpo.po_id')
            ->leftJoin('mr_tape_color as tc', 'mbd.tape_id', '=', 'tc.id')
            ->leftJoin('mr_material_color as mc', 'mbd.clr_id', '=', 'mc.clr_id')
            ->where('mbd.booking_id', $bookingId)
            ->orderBy('mbd.id', 'asc')
            ->get();
    }

    public function storePiMaster($value)
    {
        if(isset($value['pi_no'])){
            $value['pi_no'] = trim($value['pi_no']);
        }
        $id = CmPiMaster::insertGetId($value);
        return $id;
    }

    public function piFileSore($id, $file, $type)
    {
        DB::table('mr_file')
            ->insert([
                'subject_id' => $id,
                'subject_type' => $type,
                'file' => $file,
            ]);
    }

    public function storeBookingMaster($value)
    {

        $id = MrBookingMaster::insertGetId($value);
        return $id;
    }

    public function getOrderCostingByBookingId($bookingId)
    {
        return DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.mr_season_se_id', DB::raw("'order_costing' as booking_type"), 's.stl_no')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where('c.booking_status', '<>', 1)
            ->where('c.booking_ref_id', $bookingId)
            ->orderBy('c.mr_material_category_mcat_id', 'asc')
            ->get();
    }

    public function getOrderCostingList($input)
    {
        $query = DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.mr_season_se_id', 'o.order_delivery_date', 'o.order_type',
            DB::raw("'order_costing' as booking_type"), 's.stl_no', 's.stl_product_name', DB::raw('(CASE
            WHEN o.order_type = "1" THEN "Bulk"
            WHEN o.order_type = "2" THEN "Sample"
            ELSE ""
            END) as order_type_data'), 'c.order_id as order_id')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            // ->leftJoin('cm_sales_contract_order as csco', 'o.order_id', '=', 'csco.mr_order_entry_order_id')
            // ->leftJoin('cm_sales_contract as csc', 'csco.cm_sales_contract_id', '=', 'csc.id')
            //->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->where('c.mr_supplier_sup_id', $input['supplier_id'])
            ->where('c.booking_status', '<>', 1)
            ->where('c.greige_booking_status', '<>', 1)
            ->whereNotIn('c.depends_on', [2, 3]);
        if ($input['buyer_id'] != '68') {
            $query->where('o.unit_id', $input['unit_id']);
        }

        $items = $query->orderBy('c.mr_material_category_mcat_id', 'asc')->get();

        $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
            ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
            ->orderBy('a.amend_no', 'desc')
            ->get();
        $sales_contact_amend = collect($sales_contact_amend)
            ->groupBy('cm_sales_contract_id', true)
            ->map(function ($q) {
                return $q->pluck('id')->first();
            });

        $file_info = DB::table('cm_file')->get()->pluck('file_no', 'id');

        $sales_contact_info = DB::table('cm_sales_contract_order as a')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();

        $sales_contact_info = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) {
                $p = $q->first();
                return $p;
            });
        $items = collect($items)->map(function ($q, $key) use ($sales_contact_info) {
            $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            return $q;
        });

        return $items;
    }

    public function getOrderList($input)
    {
        $po_wise_orders = DB::table('mr_po_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.mr_season_se_id', DB::raw("'po_costing' as booking_type"), 's.stl_no', 's.stl_product_name')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->where('c.mr_supplier_sup_id', $input['supplier_id'])
            ->where('c.booking_status', '<>', 1)
            ->groupBy('c.order_id', 'c.mr_material_category_mcat_id', 'c.mr_article_id')
            ->orderBy('c.mr_material_category_mcat_id', 'asc')
            ->get();


        $order_ids = collect($po_wise_orders)->pluck('order_id')->all();

        $orders = DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.mr_season_se_id', DB::raw("'order_costing' as booking_type"), 's.stl_no', 's.stl_product_name')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->where('c.mr_supplier_sup_id', $input['supplier_id'])
            ->where('c.booking_status', '<>', 1)
            ->where('c.mr_material_category_mcat_id', 1)
            ->whereNotIn('c.order_id', $order_ids)
            ->orderBy('c.mr_material_category_mcat_id', 'asc')
            ->get();

        $items = collect($po_wise_orders)->merge($orders)->sortBy('mr_material_category_mcat_id');

        return $po_wise_orders;
    }

    public function getOrderPoCostingList($input)
    {
        $queryOrders = DB::table('mr_order_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.order_qty', 'o.costing_status', 'o.mill', 'o.mr_season_se_id', 'o.order_delivery_date', 'o.order_type', 'o.sales_contract_id', DB::raw("'order_costing' as booking_type"), DB::raw('(CASE
            WHEN o.order_type = "1" THEN "Bulk"
            WHEN o.order_type = "2" THEN "Sample"
            ELSE ""
            END) as order_type_data'), 's.stl_no', 's.stl_product_name', 'c.order_id as order_id')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            //->leftJoin('cm_sales_contract_order as csco', 'o.order_id', '=', 'csco.mr_order_entry_order_id')
            //->leftJoin('cm_sales_contract as csc', 'csco.cm_sales_contract_id', '=', 'csc.id')
            // ->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->whereDate('o.order_delivery_date', '>', date('Y-m-d', strtotime('-7 month')))
            ->where('c.booking_status', '<>', 1)
            ->where('c.booking_status', '<>', 4);
        // if($input['buyer_id'] != '68'){
        //     $queryOrders->where('o.unit_id', $input['unit_id']);
        // }
        if (is_array($input['supplier_id'])) {
            $queryOrders->whereIn('c.mr_supplier_sup_id', $input['supplier_id']);
        } else {
            $queryOrders->where('c.mr_supplier_sup_id', $input['supplier_id']);
        }

        $orders = $queryOrders->orderBy('c.mr_material_category_mcat_id', 'asc')->get();

       // dd($orders->toArray());

        $queryPo = DB::table('mr_po_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.order_qty', 'o.costing_status', 'o.mill', 'o.mr_season_se_id', 'o.sales_contract_id', DB::raw("'po_costing' as booking_type"), 's.stl_no', 's.stl_product_name')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            //->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->where('c.booking_status', '<>', 1)
            ->where('c.booking_status', '<>', 4)
            ->whereNull('c.ord_bom_id');
        // if($input['buyer_id'] != '68'){
        //     $queryPo->where('o.unit_id', $input['unit_id']);
        // }
        if (is_array($input['supplier_id'])) {
            $queryPo->whereIn('c.mr_supplier_sup_id', $input['supplier_id']);
        } else {
            $queryPo->where('c.mr_supplier_sup_id', $input['supplier_id']);
        }

        $po_wise_orders = $queryPo->groupBy('c.order_id', 'c.mr_material_category_mcat_id', 'c.mr_article_id')
            ->orderBy('c.mr_material_category_mcat_id', 'asc')->get();

        $items = collect($orders)->merge($po_wise_orders)->sortBy('mr_material_category_mcat_id');
        /*$sales_contact_amend = DB::table('cm_sales_contract_amend as a')
            ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
            ->orderBy('a.amend_no', 'desc')
            ->get();
        $sales_contact_amend = collect($sales_contact_amend)
            ->groupBy('cm_sales_contract_id', true)
            ->map(function ($q) {
                return $q->pluck('id')->first();
            });

        $file_info = DB::table('cm_file')->get()->pluck('file_no', 'id');

        $sales_contact_info = DB::table('cm_sales_contract_order as a')
            ->leftJoin('cm_sales_contract as c', 'a.cm_sales_contract_id', 'c.id')
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();

        $sales_contact_info = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) {
                $p = $q->first();
                return $p;
            });
        $items = collect($items)->map(function ($q, $key) use ($sales_contact_info) {
            $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            return $q;
        });*/
        $scIds = [];
        if(count($items) > 0){
            $scIds = array_unique(array_filter(array_column($items->toArray(), 'sales_contract_id')));
        }
        // dd($scIds);
        $salesContract = [];
        $getScAmend = [];
        $scOrdList = [];
        if(count($scIds) > 0){
            $salesContract = DB::table('cm_sales_contract')
                ->select('id', 'lc_contract_no')
                ->whereIn('id', $scIds)
                ->pluck('lc_contract_no', 'id');
            $getScAmend = DB::table('cm_sales_contract_amend as a')
                ->select(DB::raw('max(id) as id'), 'a.cm_sales_contract_id')
                ->whereIn('a.cm_sales_contract_id', $scIds)
                ->where('a.lock_status', 1)
                ->groupBy('cm_sales_contract_id')
                ->orderBy('a.id', 'desc')
                ->pluck('id', 'cm_sales_contract_id');
            if(count($getScAmend) > 0){
                $scOrdList = DB::table('cm_sales_contract_order as a')
                    ->select('a.cm_sales_contract_id', DB::raw("CONCAT_WS('-', mr_order_entry_order_id, cm_sales_contract_amend_id) as ord_contract"))
                    ->whereIn('a.cm_sales_contract_amend_id', $getScAmend)
                    ->pluck('cm_sales_contract_id', 'ord_contract');
            }
            
        }
        // dd($salesContract, $getScAmend, $scOrdList);
        $items = collect($items)->map(function ($q, $key) use ($salesContract, $getScAmend, $scOrdList) {
            $q->sc_amend_id = '';
            $q->lc_contract_no = $salesContract[$q->sales_contract_id]??'';
            if($q->sales_contract_id != null && $q->sales_contract_id != ''){
                $q->sc_amend_id = $getScAmend[$q->sales_contract_id]??'';
                if($q->sc_amend_id != ''){
                    $q->sales_contract_id = $scOrdList[$q->order_id.'-'.$q->sc_amend_id]??'';
                }else{
                    $q->sales_contract_id = '';
                }
            }
            
            return $q;
        });
        return $items;
    }

    public function getPoWiseOrderList($input) //Arman
    {
        $po_wise_orders = DB::table('mr_po_bom_costing_booking AS c')
            ->select('c.*', 'o.order_code', 'o.mr_season_se_id', DB::raw("'po_costing' as booking_type"), 's.stl_no')
            ->join('mr_order_entry as o', 'c.order_id', 'o.order_id')
            ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
            ->where('o.unit_id', $input['unit_id'])
            ->where('o.mr_buyer_b_id', $input['buyer_id'])
            ->where('c.mr_supplier_sup_id', $input['supplier_id'])
            ->where('c.booking_status', '<>', 1)
            ->where('c.precost_req_qty', '>', 0)
            ->groupBy('c.order_id', 'c.mr_material_category_mcat_id', 'c.mr_article_id')
            ->orderBy('c.mr_material_category_mcat_id', 'asc')
            ->get();
        // dd($po_wise_orders);
        return $po_wise_orders;
    }

    public function getPiMasterById($id, $selectedField='')
    {
        $query = DB::table('cm_pi_master')
        ->where('id', $id);
        if($selectedField != ''){
            $query->select($selectedField);
        }
        return $query->first();
    }

    public function getPiDetailsByPiId($id, $selectedField=[])
    {
        $query = DB::table('cm_pi_details')
        ->where('pi_id', $id);
        if(count($selectedField) > 0){
            $query->select($selectedField);
        }
        return $query->get();
    }

    public function getZipperDetailsByPiId($id, $selectedField=[])
    {
        $query = DB::table('cm_pi_zipper_details')
        ->where('cm_pi_master_id', $id);
        if(count($selectedField) > 0){
            $query->select($selectedField);
        }
        return $query->get();
    }

    public function getSizeDetailsByPiId($id, $selectedField=[])
    {
        $query = DB::table('cm_pi_size_details')
        ->where('cm_pi_master_id', $id);
        if(count($selectedField) > 0){
            $query->select($selectedField);
        }
        return $query->get();
    }

    public function scIdByLockAmendId($scId)
    {
        return DB::table('cm_sales_contract_amend as a')
                ->select(DB::raw('max(id) as id'), 'a.cm_sales_contract_id')
                ->where('a.cm_sales_contract_id', $scId)
                ->where('a.lock_status', 1)
                ->groupBy('cm_sales_contract_id')
                ->orderBy('a.id', 'desc')
                ->first()->id;
    }
}
