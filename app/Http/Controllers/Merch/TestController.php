<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Models\Merch\Reservation;
use App\Notifications\Merch\StlSmvNotify;
use App\Packages\QueryExtra\QueryExtra;
use App\User;
use DB;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class TestController extends Controller
{
    public function check()
    {
        // return $this->bom_cost();
        // return $this->shrinkageUpdate();
        // return $this->piSalesContractUpdate();
        // return $this->orderPoQtyCheck();
        // $this->check_res_id_and_update();
        // $this->check_mismatched_res_id_with_order();
        // $data = $this->stlSmvIncomplete();
        // dd($data);
        // $data = $this->update_sales_id_in_order_table();
        //  $this->garment_qty_update();
        // dd($data);
        return view("merch.test", compact("data"));
    }

    public function update_bom_id_booking(){
        $booking_info = DB::table('mr_booking')
        ->select('id', 'mr_booking_id','mr_order_bom_costing_booking_id', DB::raw("concat_ws('',order_id,mr_cat_item_id,art_id,mr_material_color_id,size) as order_item"), 'order_id', 'mr_cat_item_id')
        //->where('created_at', '>', '2022-09-01 00:00:00')
        ->where('booking_type','order_costing')
        //->where('mr_cat_item_id', '!=', 167)
        ->get();
        $order_costing = DB::table('mr_order_bom_costing_booking')
            ->select('id', DB::raw("concat_ws('',order_id,mr_cat_item_id,mr_article_id,clr_id,size) as order_item"), 'order_id', 'mr_cat_item_id')
            ->get();
        $order_costing = collect($order_costing)->pluck('id', 'order_item');
        $d = [];
        foreach($booking_info as $i){
            if(isset($order_costing[$i->order_item]) && $order_costing[$i->order_item] != $i->mr_order_bom_costing_booking_id){
                $id = $order_costing[$i->order_item];
                DB::table('mr_booking')->where('id', $i->id)
                ->update(['mr_order_bom_costing_booking_id'=>$id]);
            }
        }
        // dd($d);
    }
    

    public function garment_qty_update(){
        $changed_order = [];
        // $changed_order_2 = [975,1528];

        for($i = 0; $i < sizeof($changed_order);$i++){

            $order_qty = DB::table('mr_order_entry')
            ->select('order_qty')
            ->where('order_id',$changed_order[$i])->first();
            DB::table('mr_order_bom_costing_booking')
            ->where('order_id', $changed_order[$i])
            ->update([
                'garments_qty' => $order_qty->order_qty
            ]);

        }
        // return $order_qty->order_qty;
    }

    public function check_res_id_and_update(){

        $orders = DB::table('mr_order_entry as a')
        ->leftJoin('mr_style as s','a.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_capacity_reservation as r','a.res_id','r.id')
        ->select('a.order_id','a.unit_id','a.order_code','a.order_qty','a.res_id','a.order_month',
        'a.order_year', 'r.res_month', 'r.res_year','a.mr_buyer_b_id','s.prd_type_id','r.prd_type_id as res_prd_id','s.stl_id','s.stl_no',
        DB::raw("CONCAT_WS('-', res_year, res_month) AS resMonthYear"))
        ->where('a.order_qty','>',0)
        ->where('a.order_year','=','2023')
        ->whereColumn('a.order_month', '!=', 'r.res_month')
        ->pluck('order_code');

        dd($orders);





        $miss_match_order_id = DB::table('mr_order_entry')
        ->where('mr_buyer_b_id',51)
        ->pluck('order_id');

        $productType = product_type_by_id();
        
        $orders = DB::table('mr_order_entry as a')
        ->leftJoin('mr_style as s','a.mr_style_stl_id','s.stl_id')
        ->leftJoin('mr_capacity_reservation as r','a.res_id','r.id')
        ->whereIn('order_id', $miss_match_order_id)
        ->select('a.order_id','a.unit_id','a.order_code','a.order_qty','a.res_id','a.order_month',
        'a.order_year', 'r.res_month', 'r.res_year','a.mr_buyer_b_id','s.prd_type_id','r.prd_type_id as res_prd_id','s.stl_id','s.stl_no',
        DB::raw("CONCAT_WS('-', res_year, res_month) AS resMonthYear"))
        ->where('a.order_qty','>',0)
        ->where('a.order_year','=','2023')
        ->get();
        // dd($orders);
        $d = [];
        foreach($orders as $o){
            if(strlen($o->order_month) == 1){
              $o->order_month = '0'.$o->order_month; 
            }
            $orderMonthYear = $o->order_year.'-'.$o->order_month;
            // if($o->resMonthYear != $orderMonthYear || $o->prd_type_id != $o->res_prd_id){
            //     $d[] = $o;
            // }
            if($o->prd_type_id != $o->res_prd_id){
                $d[] = $o;
            }
        }

        // dd($d);
        $d = collect($d)->map(function($q) use($productType){
            $q->prd_name = isset($productType[$q->prd_type_id]->prd_type_name)?$productType[$q->prd_type_id]->prd_type_name:'';
            $q->res_prd_name = isset($productType[$q->res_prd_id]->prd_type_name)?$productType[$q->res_prd_id]->prd_type_name:'';
            return $q;
        });
        // dd($d);
        // for($i = 0;$i<sizeof($d);$i++){
        //     $reservation = Reservation::where([
        //         'hr_unit_id' => $d[$i]->unit_id,
        //         'b_id' => $d[$i]->mr_buyer_b_id,
        //         'res_month' => $d[$i]->order_month,
               
        //         'res_year' => $d[$i]->order_year,
        //         'prd_type_id' => $d[$i]->prd_type_id,
        //     ])->first();
            
        //     if($reservation != null){
                
        //         DB::table('mr_order_entry')
        //       ->where('order_id', $d[$i]->order_id)
        //       ->update(['res_id' => $reservation->id]);
        //     }
            
            
        // }
        return $d;   
    }

    // public function check_mismatched_res_id_with_order(){

    //     $order_info = DB::table('mr_order_entry as mo')
    //     ->select('mo.*','ms.prd_type_id')
    //     ->leftJoin('mr_style as ms','ms.stl_id','mo.mr_style_stl_id')
    //     ->where('mo.mr_buyer_b_id',68)
    //     ->get();

    //     $res_info = DB::table('mr_capacity_reservation')
    //     ->where('b_id',68)
    //     ->get();


    //     $order_info = collect($order_info)->map(function($q) use($res_info){
            
    //         return $q;
    //     });

        
    //     return $d;   
    // }
    
    public function check_res_id_for_order(){

        $activity_data = DB::table('activity_log')
        ->where('log_name','order')
        ->where('description','updated')
        ->where('properties','!=','{"attributes":[],"old":[]}')
        ->get();

        // $properties = collect($data)->pluck('properties');

        foreach($activity_data as $item){
            $properties[] = json_decode($item->properties);
        }

        $order_data = DB::table('mr_order_entry as a')
        ->leftJoin('mr_style as s','a.mr_style_stl_id','s.stl_id')
        ->where('a.order_month',8)
        ->where('a.order_year',2022)
        ->where('a.mr_buyer_b_id',68)
        ->where('a.unit_id',1)
        ->where('s.prd_type_id',9)
        ->select('a.order_id','a.order_code','a.res_id','a.order_month','a.order_year','a.mr_buyer_b_id','s.prd_type_id')
        ->get();
        
        $data = $order_data;
        // dd($data);
        return view("merch.test", compact("data"));
        
    }
    public function bom_cost($value='')
    {
        $d = DB::table('mr_order_bom_costing_booking as c')
            ->select('c.*')
            ->leftJoin('mr_order_entry as o', 'c.order_id', 'o.order_id')
            // ->where('c.precost_req_qty', 0)
            // ->where('c.precost_unit_price', '>', 0)
            // ->where('c.consumption', '>', 0)
            // ->where('o.order_qty', '>', 0)
            ->whereNull('c.garments_qty')
            ->get();
        // dd($d[0]);
        /*$d = DB::table('mr_order_bom_costing_booking')
            ->where('precost_req_qty', 0)
            ->where('precost_value', 0)
            ->where('precost_unit_price', '>', 0)
            ->get();*/
        
        $ordIds = array_column($d->toArray(), 'order_id');
        $ordIds = array_unique($ordIds);
        $order = DB::table('mr_order_entry')
                ->whereIn('order_id', $ordIds)
                ->where('order_qty', '>', 0)
                ->pluck('order_qty', 'order_id');
        $update = [];
        foreach ($d as $key => $q) {
            $orderQty = $order[$q->order_id]??0;
            if($orderQty > 0){
                $pa = [];
                // $pa['id'] = $q->id;
                
                $extraQty = ($q->consumption * $q->extra_percent)/100;
                $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                
                $q->garments_qty = ($q->garments_qty == null || $q->garments_qty == 0) ?$orderQty:$q->garments_qty;
                $pa['precost_req_qty'] = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
                $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                $pa['garments_qty'] = $q->garments_qty;
                $pa['precost_value'] = number_format((float)$q->total * $pa['precost_req_qty'], 4, '.', '');
                // dd($pa);
                $update[] =
                [
                    'data' => $pa,
                    'keyval' => $q->id
                ];
                /*DB::table('mr_order_bom_costing_booking')
                    ->where('id', $q->id)
                    ->update($pa);*/
            }
            
        }
        // dd($update);
        $chunked = array_chunk($update, 300);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table('mr_order_bom_costing_booking')
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);
        return count($d);
    }

    public function totalFobCheckWash($value='')
    {
        $order = DB::table('mr_order_entry')
                ->where('bom_status', 1)
                ->get()
                ->groupBy('mr_style_stl_id', true);
        $styleInfo = DB::table('mr_style')
                    ->select('stl_id', 'stl_no')
                    ->pluck('stl_no', 'stl_id');
        
        $otherCosting = DB::table('mr_stl_bom_other_costing')->get()->keyBy('mr_style_stl_id');

        $operationCost = DB::table('mr_style_operation_n_cost')
                        ->select('mr_style_stl_id', DB::raw('SUM(unit_price) as price'))
                        ->where('opr_type', 2)
                        ->groupBy('mr_style_stl_id')
                        ->pluck('price', 'mr_style_stl_id');
        $getStlCost = DB::table('mr_stl_bom_n_costing')
                        ->get();

        $getStlCost = collect($getStlCost)->map(function($q){
                    $p = (object)[];
                    $p->mr_style_stl_id = $q->mr_style_stl_id;
                    $p->mcat_id = $q->mr_material_category_mcat_id != 1?2:$q->mr_material_category_mcat_id;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    $p->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    return $p;
                });
        $getStlCost = collect($getStlCost)->groupBy('mr_style_stl_id', true)->map(function($q){
            return collect($q)->sum('total');
        });
        $data = [];
        foreach ($otherCosting as $key => $cost) {
            // dd($cost);
            if(isset($order[$cost->mr_style_stl_id]) && isset($styleInfo[$cost->mr_style_stl_id])){
                $checkFob = $cost->net_fob;
                $bomCost = $getStlCost[$cost->mr_style_stl_id]??0;
                $oprCost = $operationCost[$cost->mr_style_stl_id]??0;
                $totalCost = (float)$bomCost + (float)$oprCost + (float)($cost->testing_cost??0) + (float)($cost->cm??0) + (float)($cost->commercial_cost??0);
                $tCost = number_format((float)$totalCost, 2, '.', '');
                $cCost = number_format((float)$checkFob, 2, '.', '');
                if((float)$tCost != (float)$cCost){
                    $stlNo = $styleInfo[$cost->mr_style_stl_id]??'';
                    // $data[$cost->mr_style_stl_id] = $stlNo.' - '.$checkFob.' - '.$totalCost.' cm- '.$oprCost;
                    $data[] = array(
                        'Style Id' => $cost->mr_style_stl_id,
                        'Style Name' => $stlNo,
                        'List Fob' => $checkFob,
                        'Total Fob' => $totalCost,
                        'Operation Cost' => $oprCost
                    );
                }
            }
            
        }
        
        return (new FastExcel(collect($data)))->download('FOB missing.xlsx');
    }

    public function poUpdate($value='')
    {
        $getOrder = DB::table('mr_booking')
            ->pluck('order_id')->toArray();
        $orderIds = array_unique($getOrder);
        DB::table('mr_purchase_order')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->update(['lock_status'=>1]);
        return 'done';
    }

    public function orderPoQtyCheck()
    {
        $order = DB::table('mr_order_entry')
            ->pluck('order_qty', 'order_id');

        $po = DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as qty'))
            ->where('po_ex_fty','>=', '2022-11-01')
            ->groupBy('mr_order_entry_order_id')
            ->get();
        $d = [];
        foreach ($po as $key => $value) {
            if(isset($order[$value->order_id]) && $value->qty > $order[$value->order_id]){
                $d[] = $value->order_id.'-'.$value->qty.'-'.$order[$value->order_id];
            }
        }
        dd($d);
    }

    public function sellingFObUpdate()
    {
        $bId = 44;
        // $orders = DB::table('mr_order_entry as o')
        //     ->select('o.order_id', 'o.mr_buyer_b_id', 'c.agent_fob')
        //     ->where('o.mr_buyer_b_id', $bId)
        //     ->leftJoin('mr_order_bom_other_costing as c', 'c.mr_order_entry_order_id', 'o.order_id')
        //     ->get()
        //     ->keyBy('order_id');
        // dd($orders);

        $purchaseOrder = DB::table('mr_purchase_order as p')
            ->select('p.po_id', 'p.po_no', 'p.selling_fob', 'c.agent_fob')
            ->leftJoin('mr_order_bom_other_costing as c', 'c.mr_order_entry_order_id', 'p.mr_order_entry_order_id')
            ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
            ->where('o.mr_buyer_b_id', $bId)
            // ->where('p.selling_fob', 'c.agent_fob')
            ->get();
        // dd($purchaseOrder);
        foreach ($purchaseOrder as $key => $po) {
            /*if($bId == 44){
                if((float)$po->agent_fob == (float)$po->selling_fob){
                    $po->agent_fob = ($po->agent_fob)-((6/100)*($po->agent_fob));
                    DB::table('mr_purchase_order')
                        ->where('po_id', $po->po_id)
                        ->update(['selling_fob' => $po->agent_fob]);
                }else{
                    continue;
                }
            }*/
            
            if($bId == 44){
                $po->agent_fob = ($po->agent_fob)-((6/100)*($po->agent_fob));
            }
            /*DB::table('mr_purchase_order')
                ->where('po_id', $po->po_id)
                ->update(['selling_fob' => $po->agent_fob]);*/
            // dd($po);
            
        }
        return 'success';
            
    }

    public function piDetails()
    {
        $color = material_color_by_id();
        $supplier = supplier_by_id();
        $item = item_by_id();
        $buyer = buyer_by_id();
        $uom = uom_by_id();
        // dd($item);
        $getPI = DB::table('cm_pi_details as d')
            ->select('d.pi_id', 'm.pi_no', 'm.pi_date', 'm.mr_supplier_sup_id', 'd.order_id', 'd.mr_cat_item_id', 'd.clr_id', 'd.size', 'd.pi_qty', 'd.pi_value', 'bom.uom', 'o.order_code', 'd.garments_qty', 'stl.stl_no', 'o.mr_buyer_b_id')
            ->leftJoin('cm_pi_master as m', 'd.pi_id', 'm.id')
            ->leftJoin('mr_order_bom_costing_booking as bom', 'd.mr_order_bom_costing_booking_id', 'bom.id')
            ->leftJoin('mr_order_entry as o', 'd.order_id', 'o.order_id')
            ->leftJoin('mr_style as stl', 'o.mr_style_stl_id', 'stl.stl_id')
            ->where('d.pi_qty', '>', 0)
            ->whereNotNull('d.mr_cat_item_id')
            ->get();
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
        $sales_contract = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) use ($file_info) {
                $p = $q->first();
                $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
                return $p;
            });

        $data = [];
        foreach ($getPI as $key => $value) {
            $data[] = array(
                'PI NO' => $value->pi_no,
                'Buyer' => $buyer[$value->mr_buyer_b_id]->b_name,
                'Supplier' => $supplier[$value->mr_supplier_sup_id]->sup_name,
                'PI Date' => $value->pi_date,
                'Sales Contract' => isset($sales_contract[$value->order_id]->lc_contract_no) ? $sales_contract[$value->order_id]->lc_contract_no : '',
                'File No' => isset($sales_contract[$value->order_id]->file_no) ? $sales_contract[$value->order_id]->file_no : '',
                'Style No' => $value->stl_no,
                'Order Code' => $value->order_code,
                'Item Name' => $item[$value->mr_cat_item_id]->item_name,
                'UOM' => $value->uom,
                'PI Qty' => $value->pi_qty,
                'PI value' => $value->pi_value,
                'Garments Qty' => $value->garments_qty,
            );
            
        }
        // dd($data);
        return (new FastExcel(collect($data)))->download('PI details.xlsx');
    }

    public function poSizeIssue($value='')
    {
        $product = size_by_id();
        $data = DB::table('mr_po_size_qty')
            ->select('mr_product_size_id')
            ->groupBy('mr_product_size_id')
            ->get();
        $d = [];
        foreach ($data as $key => $value) {
            if(!isset($product[$value->mr_product_size_id])){
               $d[] =  $value->mr_product_size_id;
            }
        }
        dd($d);
    }

    public function orderWiseItem(Request $request)
    {
        $from_date = '';
        $to_date = '';
        if(isset($request->from_date) && isset($request->to_date)){
            $from_date = date('Y-m-d', strtotime($request->from_date));
            $to_date = date('Y-m-d', strtotime($request->to_date));
        }
        $color = material_color_by_id();
        $supplier = supplier_by_id();
        $getItem = item_by_id();
        $unit = unit_by_id();
        $uom = uom_by_id();
        $buyer = buyer_by_id();
        $opr = operation_by_id();
        $queryBom = DB::table('mr_order_bom_costing_booking as bom')
            ->select('stl.stl_no', 'o.order_id', 'o.order_code', 'o.order_qty', 'o.order_year', 'o.order_month', 'o.unit_id', 'o.mr_buyer_b_id', 'bom.mr_cat_item_id', 'bom.item_description', 'bom.uom', 'bom.consumption', 'bom.extra_percent', 'bom.precost_unit_price', 'bom.precost_value', 'bom.mr_material_category_mcat_id')
            ->leftJoin('mr_order_entry as o', 'bom.order_id', 'o.order_id')
            ->leftJoin('mr_style as stl', 'o.mr_style_stl_id', 'stl.stl_id');
        if($from_date != '' && $to_date != ''){
            $queryBom->whereBetween('o.order_delivery_date', [$from_date, $to_date]);
        }
        $getBOM = $queryBom->orderBy('bom.order_id', 'asc')->get();
        // dd($getBOM);
        $otherCosting = DB::table('mr_order_bom_other_costing')
            ->get()
            ->keyBy('mr_order_entry_order_id');
        $spOperations = DB::table('mr_order_operation_n_cost')
            ->where('opr_type', 2)
            ->get()
            ->groupBy('mr_order_entry_order_id', true);
        $getBOM = collect($getBOM)->groupBy('order_id', true)->map(function($q, $key)use($otherCosting, $spOperations){
            $p = (object)[];
            $p->item = $q;
            $p->sp_opr = $spOperations[$key]??[];
            $p->other_cost = $otherCosting[$key]??'';
            return $p;
        });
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
        $sales_contract = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) use ($file_info) {
                $p = $q->first();
                $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
                return $p;
            });

        $data = [];
        // $getDa[4068] = $getBOM[4068];
        foreach ($getBOM as $ordKey => $bom) {
            foreach ($bom->item as $key => $items) {
                $buyerName = $buyer[$items->mr_buyer_b_id]->b_name??'';
                $styleNo = $items->stl_no;
                $orderNo = $items->order_code;
                $orderQty = $items->order_qty;
                $extraQty = ($items->consumption * $items->extra_percent) / 100;
                $unitCom = $items->extra_percent != 0 ? ($items->consumption * $items->extra_percent) / 100 + $items->consumption : 0;
                $thisUnit = $items->precost_unit_price;
                $thisTotal = ($thisUnit + $thisUnit * ($items->extra_percent / 100)) * $items->consumption;
                $fileNo = isset($sales_contract[$ordKey]->file_no) ? $sales_contract[$ordKey]->file_no : '';
                $salesContract = isset($sales_contract[$ordKey]->lc_contract_no) ? $sales_contract[$ordKey]->lc_contract_no : '';
                $itemCategory = $items->mr_material_category_mcat_id;
                $categoryName = 'Fabric';
                if($itemCategory == '1'){
                    $categoryName = 'Fabric';
                }elseif($itemCategory == '2'){
                    $categoryName = 'Sewing Accessories';
                }elseif($itemCategory == '3'){
                    $categoryName = 'Finishing Accessories';
                }
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => $categoryName,
                    'Item Name' => $getItem[$items->mr_cat_item_id]->item_name??'',
                    'UOM' => $items->uom,
                    'Consumption' => $items->consumption,
                    'Extra (%)' => $items->extra_percent,
                    'Extra Qty' => $extraQty,
                    'Unit Consumption' => $unitCom,
                    'Unit Price' => $items->precost_unit_price,
                    'Total Price' => $thisTotal,
                );
            }
            foreach ($bom->sp_opr as $key => $spOpr) {
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => $opr[$spOpr->mr_operation_opr_id]->opr_name,
                    'UOM' => $spOpr->uom,
                    'Consumption' => 1,
                    'Extra (%)' => 0,
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $spOpr->unit_price,
                    'Total Price' => $spOpr->unit_price,
                );
            }
            $data[] = array(
                'File No' => $fileNo,
                'Sales Contract' => $salesContract,
                'Buyer' => $buyerName,
                'Style No' => $styleNo,
                'Order Code' => $orderNo,
                'Order Qty' => $orderQty,
                'Item Category' => '',
                'Item Name' => 'Testing Cost',
                'UOM' => '',
                'Consumption' => '',
                'Extra (%)' => '',
                'Extra Qty' => '',
                'Unit Consumption' => '',
                'Unit Price' => $bom->other_cost->testing_cost??0,
                'Total Price' => $bom->other_cost->testing_cost??0,
            );
            $data[] = array(
                'File No' => $fileNo,
                'Sales Contract' => $salesContract,
                'Buyer' => $buyerName,
                'Style No' => $styleNo,
                'Order Code' => $orderNo,
                'Order Qty' => $orderQty,
                'Item Category' => '',
                'Item Name' => 'CM Cost',
                'UOM' => '',
                'Consumption' => '',
                'Extra (%)' => '',
                'Extra Qty' => '',
                'Unit Consumption' => '',
                'Unit Price' => $bom->other_cost->cm??0,
                'Total Price' => ($bom->other_cost->cm??0),
            );
            $comCost = $bom->other_cost->commercial_cost??0;
            if($comCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'Commercial Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->commercial_cost,
                    'Total Price' => ($bom->other_cost->commercial_cost),
                );
            }
            $insCost = $bom->other_cost->inspection_cost??0;
            if($insCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'Inspection Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->inspection_cost,
                    'Total Price' => ($bom->other_cost->inspection_cost),
                );
            }
            $freCost = $bom->other_cost->freight_cost??0;
            if($freCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'Freight Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->freight_cost,
                    'Total Price' => ($bom->other_cost->freight_cost),
                );
            }
            $couCost = $bom->other_cost->courier_cost??0;
            if($couCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'Courier Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->courier_cost,
                    'Total Price' => ($bom->other_cost->courier_cost),
                );
            }
            $cerCost = $bom->other_cost->certificate_cost??0;
            if($cerCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'Certificate Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->certificate_cost,
                    'Total Price' => ($bom->other_cost->certificate_cost),
                );
            }
            $hoCost = $bom->other_cost->common_ho_cost??0;
            if($hoCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'Common HO Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->common_ho_cost,
                    'Total Price' => ($bom->other_cost->common_ho_cost),
                );
            }
            $tcCost = $bom->other_cost->tc_cost??0;
            if($tcCost > 0){
                $data[] = array(
                    'File No' => $fileNo,
                    'Sales Contract' => $salesContract,
                    'Buyer' => $buyerName,
                    'Style No' => $styleNo,
                    'Order Code' => $orderNo,
                    'Order Qty' => $orderQty,
                    'Item Category' => '',
                    'Item Name' => 'TC Cost',
                    'UOM' => '',
                    'Consumption' => '',
                    'Extra (%)' => '',
                    'Extra Qty' => '',
                    'Unit Consumption' => '',
                    'Unit Price' => $bom->other_cost->tc_cost,
                    'Total Price' => ($bom->other_cost->tc_cost),
                );
            }
            $data[] = array(
                'File No' => $fileNo,
                'Sales Contract' => $salesContract,
                'Buyer' => $buyerName,
                'Style No' => $styleNo,
                'Order Code' => $orderNo,
                'Order Qty' => $orderQty,
                'Item Category' => '',
                'Item Name' => '',
                'UOM' => '',
                'Consumption' => '',
                'Extra (%)' => '',
                'Extra Qty' => '',
                'Unit Consumption' => '',
                'Unit Price' => 'Total FOB',
                'Total Price' => ($bom->other_cost->agent_fob??0),
            );
            /*$data[] = array(
                'File No' =>  '',
                'Sales Contract' => '',
                'Buyer' => $buyerName,
                'Style No' => $styleNo,
                'Order Code' => $orderNo,
                'Order Qty' => $orderQty,
                'Item Name' => 'Buyer Commission',
                'UOM' => '',
                'Consumption' => 1,
                'Extra (%)' => 0,
                'Extra Qty' => '',
                'Unit Consumption' => '',
                'Unit Price' => $value->pi_no,
                'Total Price' => $value->pi_no,
            );
            $data[] = array(
                'File No' =>  '',
                'Sales Contract' => '',
                'Buyer' => $buyerName,
                'Style No' => $styleNo,
                'Order Code' => $orderNo,
                'Order Qty' => $orderQty,
                'Item Name' => 'Agent Commission',
                'UOM' => '',
                'Consumption' => 1,
                'Extra (%)' => 0,
                'Extra Qty' => '',
                'Unit Consumption' => '',
                'Unit Price' => $value->pi_no,
                'Total Price' => $value->pi_no,
            );*/
        }
        // dd($data);
        return (new FastExcel(collect($data)))->download('Order details.xlsx');
        dd($getBOM[4068]);
        dd(collect($getBOM)->where('order_id', 4068));
        dd(collect($getBOM)->where('order_id', 4068), $otherCosting[4068], $spOperations[4068]);
    }

    public function orderExFacWiseMonthCheck($value='')
    {
        $getOrder = DB::table('mr_order_entry')
            ->select('order_id', 'order_code', 'order_year', 'order_month', 'order_delivery_date', 'created_by', 'order_qty', 'created_at', 'pcd')
            ->where('order_year', '>=', 2023)
            ->where('order_month', '>=', 4)
            ->get();
        $getOrder = collect($getOrder)->map(function($q){
            $checkDate = date('Y-m-d', strtotime($q->order_delivery_date));
            $year = date('Y', strtotime($checkDate));
            $month = date('n', strtotime($checkDate));
            $validDate = date('Y-m-11', strtotime($checkDate));
            if($checkDate < $validDate && $year == $q->order_year && $month == $q->order_month){
                return $q;
            }
        })->filter();
        $user = DB::table('users')->pluck('name', 'id');
        $data = [];
        foreach ($getOrder as $key => $value) {
            $data[] = array(
                'Order Code' => $value->order_code,
                'Order Year' => $value->order_year,
                'Order Month' => $value->order_month,
                'Order Ex-factory' => $value->order_delivery_date,
                'PCD Date' => $value->pcd,
                'Order Qty' => $value->order_qty,
                'Created AT' => $value->created_at,
                'Created BY' => $user[$value->created_by]??''
            );
            
        }
        // dd($data);
        return (new FastExcel(collect($data)))->download('Order month mismatch.xlsx');
        dd($getOrder);
    }

    public function piSalesContractUpdate($value='')
    {
        $data = DB::table("cm_pi_master as a")
            ->select([
                "a.id",
                "a.pi_no",
                "a.mr_supplier_sup_id",
                "a.total_pi_qty",
                "a.total_pi_value",
                "a.pi_category",
                "a.pi_date",
                "a.status",
                "a.btb_status",
                'a.created_by',
                'a.block_status',
                'a.approval',
                'a.block_remaining_value',
                'a.contract_id'
            ]);
        $data = $data->whereNull('contract_id')->orderBy("a.id", "DESC")->take(1000)->get();
        
        $order_ids = DB::table("cm_pi_details")
            ->select("order_id", "pi_id")
            ->get();
        $order_ids = collect($order_ids)
            ->groupBy("pi_id", true)
            ->map(function ($q) {
                return collect($q)->first()->order_id;
            });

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
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id', 'c.id as contract_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();
        $sales_contract = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) use ($file_info) {
                $p = $q->first();
                $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
                return $p;
            });
        $update = [];
        foreach ($data as $key => $value) {
            $order_id = $order_ids[$value->id] ?? "";
            $contract_id = isset($sales_contract[$order_id]->contract_id) ? $sales_contract[$order_id]->contract_id : '';
            $p = [
                'contract_id' => $contract_id,
            ];
            $update[] =
            [
                'data' => $p,
                'keyval' => $value->id
            ];
        }
        $chunked = array_chunk($update, 100);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table('cm_pi_master')
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);
        dd($update, $data, $sales_contract);

    }

    public function update_sales_id_in_order_table()
    {
        
        $data = DB::table('mr_order_entry as a');
      
        $data = $data->whereNull('sales_contract_id')->get();

        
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
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id', 'c.id as contract_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();
        $sales_contract = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function ($q) use ($file_info) {
                $p = $q->first();
                $p->file_no = isset($file_info[$p->file_no_id]) ? $file_info[$p->file_no_id] : '';
                return $p;
            });

        $update = [];
        foreach ($data as $key => $value) {

            $contract_id = isset($sales_contract[$value->order_id]->contract_id) ? $sales_contract[$value->order_id]->contract_id : '';
            $p = [
                'sales_contract_id' => $contract_id,
            ];
            $update[] =
            [
                'data' => $p,
                'keyval' => $value->order_id
            ];
        }



        $chunked = array_chunk($update, 100);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table('mr_order_entry')
                ->whereKey('order_id')
                ->bulkup($up);
            }
        }
        return count($update);
        

    }

    public function dailyProductionUpdate()
    {
        $getProduction = DB::table('daily_productions')
            ->where('prod_unit_id', 0)
            ->get();
        // dd($getProduction[0]);
        $prdDate = DB::table('pt_sewing_daily_line_targets')
            ->pluck('hr_unit_id', 'id');

        $update = [];
        foreach ($getProduction as $key => $value) {

            $date = $prdDate[$value->pt_daily_line_target_id]??'';
            if($date != ''){
                $p = [
                    'prod_unit_id' => $date,
                ];
                $update[] =
                [
                    'data' => $p,
                    'keyval' => $value->id
                ];
            }
            
        }
        // dd($update);
        $chunked = array_chunk($update, 500);
        foreach ($chunked as $key => $up) {
            if(count($up) > 0){
                (new QueryExtra)
                ->table('daily_productions')
                ->whereKey('id')
                ->bulkup($up);
            }
        }
        return count($update);

        dd($prdDate, $getProduction);
    }

    public function shrinkageUpdate($value='')
    {
        $data = [];
        foreach ($data as $key => $value) {
            DB::table('mbm_store_inventory.st_shrinkage_group')->insert($value);
        }
        return "HI";
    }

    public function stlSmvIncomplete($value='')
    {
        $getStyle = DB::table('mr_style')
            ->select('stl_id', 'mr_buyer_b_id', 'stl_no', 'ie_unit_id', 'created_by', 'created_at')
            ->where(function($q) {
                $q->where('stl_smv', 0)->orWhereNull('stl_smv');
            })
            ->whereNotNull('ie_unit_id')
            ->get();
        $getUser = DB::table('users')->pluck('name', 'id');
        $getUnit = unit_by_id();
        $getBuyer = buyer_by_id();
        $getStyle = collect($getStyle)->map(function($q)use($getUser, $getUnit, $getBuyer){
            $q->unit_name = $getUnit[$q->ie_unit_id]['hr_unit_short_name']??null;
            $q->buyer_name = $getBuyer[$q->mr_buyer_b_id]->b_shortname??null;
            $q->created_by = $getUser[$q->created_by]??null;
            $q->created_at = date('Y-m-d h:i A');
            return $q;
        });
        if(count($getStyle) > 0){
            // $users = User::whereIn('email',['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com'])->get();
            $users = User::whereIn('email',['ali.zinnah@mbm.group'])->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    // ProcessStlSmv::dispatch($user,$getStyle);
                    $user->notify((new StlSmvNotify($getStyle))->delay(now()->addSeconds(2)));  
                }
            }
        }
        
        dd($getStyle);
    }
}
