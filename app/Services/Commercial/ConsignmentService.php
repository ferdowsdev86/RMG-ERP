<?php
namespace App\Services\Commercial;

use Illuminate\Support\Facades\DB;

class ConsignmentService{

    public function piData($request)
    {
        $data['status'] = 'error';
        try {
            $pi_id = $request->pi_id;
            $btb_id = $request->btb_id;
            $btb_pi = DB::table('mbmcomm.btb_child_pi as bcp')
            ->leftJoin('cm_pi_master as pi','bcp.cm_pi_master_id','pi.id')
            ->where('bcp.cm_pi_master_id',$pi_id)
            ->where('bcp.btb_master_id',$btb_id)
            ->where('bcp.status','<>',1)
            ->selectRaw("pi.id,pi.new_pi,pi.freight_charge")
            ->orderByDesc('bcp.id')
            ->first();

            if(!$btb_pi)
            {
                $data['message'] = 'No PI Data Found';
                return $data;
            }
            $data['pi_data'] = [];
            $data['freight_charge'] = $btb_pi->freight_charge;
            $data['columns'] = [];
            $pi_data = $btb_pi->new_pi == 1 ? $this->new_pi_data($pi_id) : $this->old_pi_data($pi_id);
            if($pi_data)
            {
                $data['columns'] = [
                    ['name' => 'PO No.','key' => 'po_no','visible' => $pi_data->whereNotNull('po_no')->count() > 0 ? true : false],
                    ['name' => 'Country','key' => 'cnt_name','visible' => $pi_data->whereNotNull('cnt_name')->count() > 0 ? true : false],
                    ['name' => 'Color','key' => 'color_text','visible' => $pi_data->whereNotNull('color_text')->count() > 0 ? true : false],
                    ['name' => 'Tape Color','key' => 'tape_color','visible' => $pi_data->whereNotNull('tape_color')->count() > 0 ? true : false],
                    ['name' => 'Size','key' => 'size_name','visible' => $pi_data->whereNotNull('size_name')->count() > 0 ? true : false],
                    ['name' => 'Measurement (Inch)','key' => 'size_length','visible' => $pi_data->whereNotNull('size_length')->count() > 0 ? true : false],
                    ['name' => 'Shade','key' => 'shade_name','visible' => $pi_data->whereNotNull('shade_name')->count() > 0 ? true : false],
                    ['name' => 'Brand','key' => 'brand_name','visible' => $pi_data->whereNotNull('brand_name')->count() > 0 ? true : false],
                    ['name' => 'Tex','key' => 'tex_name','visible' => $pi_data->whereNotNull('tex_name')->count() > 0 ? true : false],
                ];
                $data['pi_data'] = $pi_data->groupBy('cm_pi_details_id')
                ->map(function($q){
                    $item_info                          = $q->first();
                    $item                               = (object)[];
                    $item->cm_pi_master_id              = $item_info->cm_pi_master_id;
                    $item->cm_pi_details_id             = $item_info->cm_pi_details_id;
                    $item->bom_id                       = $item_info->bom_id;
                    $item->mr_cat_item_id               = $item_info->mr_cat_item_id;
                    $item->mr_cat_item_mcat_id          = $item_info->mr_cat_item_mcat_id;
                    $item->art_id                       = $item_info->art_id;
                    $item->art_name                     = $item_info->art_name;
                    $item->construction                 = $item_info->construction;
                    $item->order_id                     = $item_info->order_id;
                    $item->item_name                    = $item_info->item;
                    $item->ref_item                     = $item_info->ref_item;
                    $item->uom                          = $item_info->uom;
                    $item->uom_name                     = $item_info->uom_name;
                    $item->depends_on                   = $item_info->depends_on;
                    $item->pi_qty                       = number_format($q->sum('pi_qty'),2,'.','');
                    $item->pi_value                     = number_format($q->sum('pi_value'),2,'.','');
                    $item->prev_imp_qty                 = number_format($q->sum('prev_imp_qty'),2,'.','');//Previous Import Qty
                    $item->prev_imp_value               = number_format($q->sum('prev_imp_value'),2,'.','');//Previous Import Value
                    $item->imp_qty                      = number_format($item->pi_qty - $item->prev_imp_qty,2,'.','');//Remaining Import Qty
                    $item->imp_value                    = number_format($item->pi_value - $item->prev_imp_value,2,'.','');//Remaining Import Value
                    $item->details                      = $q->map(function($q){
                        $q->checked                     = true;
                        return $q;
                    })->values();
                    $item->expand                       = true;
                    $item->checked                      = true;
                    return $item->imp_qty > 0 ? $item   : null;
                })->filter()->values();

                $data['status'] = 'success';
            }
        } catch (\Throwable $th) {
           $data['message'] = $th->getMessage();
        }
        return $data;
        
    }

    private function new_pi_data($pi_id)
    {
        return DB::table('cm_pi_master as pi')
            ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
            ->leftJoin('cm_pi_size_details as cpsd','cpsd.cm_pi_details_id','cpd.id')
            ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_article as a', 'cpd.art_id', 'a.id')
            ->leftJoin('mr_purchase_order as po','cpsd.po_id','po.po_id')
            ->leftJoin('mr_material_color as clr','cpsd.clr_id','clr.clr_id')
            ->leftJoin('mr_country as cnt','cpsd.country_id','cnt.cnt_id')
            ->leftJoin('mr_tape_color as tc','cpsd.tape_id','tc.id')
            ->leftJoin('mr_supplier_shades as s','cpsd.shade_id','s.id')
            ->leftJoin('mr_thread_brand as b','cpsd.brand','b.id')
            ->leftJoin('mr_tex_count as t','cpsd.tex_id','t.id')
            ->leftJoin('uom as u','cpd.uom','u.id')
            ->where('pi.id',$pi_id)
            ->selectRaw("
            pi.id as cm_pi_master_id,cpd.id as cm_pi_details_id,cpsd.id as cm_pi_size_details_id,
            pi.mr_buyer_b_id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.mr_cat_item_id,i.ref_item,
            cpd.mr_cat_item_mcat_id,i.item_name as item,cpd.art_id,a.art_name,cpd.order_id,a.construction,
            cpsd.clr_id,cpsd.size_id,clr.clr_name,clr.clr_addt_name,cpd.depends_on,cpsd.garment_qty,
            CONCAT(clr.clr_name,IFNULL(CONCAT(' | ', clr.clr_addt_name), '')) as color_text,tc.tape_color,s.shade_name,b.name as brand_name,CONCAT(t.tex_name,' (',t.length,'M)') as tex_name,
            cpsd.size_length,cpsd.shade_id,cpsd.brand,cpsd.tex_id,cpsd.tape_id,cpsd.po_id,cpsd.country_id as cnt_id,cpsd.po_no as zipper_po_no,po.po_no,
            cpsd.pi_unit_consumption,cpsd.size_name,cnt.cnt_name,cpsd.size_length,cpsd.mr_product_size_name,
            cpsd.pi_qty,cpsd.pi_price,cpsd.pi_value,cpsd.import_qty as prev_imp_qty,cpsd.import_value as prev_imp_value,
            cpd.uom,u.measurement_name as uom_name,(cpsd.pi_qty - IFNULL(cpsd.import_qty,0)) as imp_qty,(cpsd.pi_value - IFNULL(cpsd.import_value,0)) as imp_value,cpsd.pi_price as imp_price
            ")
            ->orderBy('cpd.mr_cat_item_id','asc')
            ->get();
    }

    private function old_pi_data($pi_id)
    {
        $data = DB::table('cm_pi_master as pi')
                ->join('cm_pi_details as cpd','cpd.pi_id','pi.id')
                ->leftJoin('cm_pi_size_details as cpsd','cpsd.cm_pi_details_id','cpd.id')
                ->leftJoin('cm_pi_zipper_details as cpzd','cpzd.cm_pi_details_id','cpd.id')
                ->join('mr_cat_item as i', 'cpd.mr_cat_item_id', 'i.id')
                ->leftJoin('mr_article as a', 'cpd.art_id', 'a.id')
                ->leftJoin('mr_purchase_order as po','cpsd.po_id','po.po_id')
                ->leftJoin('mr_country as cnt','cpsd.country_id','cnt.cnt_id')
                ->leftJoin('mr_tape_color as tc','cpzd.tape_id','tc.id')
                ->leftJoin('mr_supplier_shades as s','cpsd.shade_id','s.id')
                ->leftJoin('mr_thread_brand as b','cpsd.brand','b.id')
                ->leftJoin('mr_tex_count as t','cpsd.tex_id','t.id')
                ->leftJoin('uom as u','cpd.uom','u.id')
                ->where('pi.id',$pi_id)
                ->selectRaw("
                    pi.id as cm_pi_master_id,cpd.id as cm_pi_details_id,cpsd.id as cm_pi_size_details_id,
                    pi.mr_buyer_b_id,cpd.mr_order_bom_costing_booking_id as bom_id,cpd.mr_cat_item_id,i.ref_item,
                    cpd.mr_cat_item_mcat_id,i.item_name as item,cpd.art_id,a.art_name,cpd.order_id,a.construction,
                    CASE WHEN cpsd.clr_id > 0 THEN cpsd.clr_id WHEN cpzd.clr_id THEN cpzd.clr_id ELSE cpd.clr_id END as clr_id,
                    cpsd.size_id,cpd.depends_on,COALESCE(cpzd.qty,cpsd.garment_qty,cpd.garments_qty) as garment_qty,
                    tc.tape_color,s.shade_name,b.name as brand_name,CONCAT(t.tex_name,' (',t.length,'M)') as tex_name,
                    cpzd.size_length,cpsd.shade_id,cpsd.brand,cpsd.tex_id,cpzd.tape_id,
                    COALESCE(cpzd.po_id,cpsd.po_id) as po_id,cpsd.country_id as cnt_id,cpsd.po_no as zipper_po_no,po.po_no,
                    COALESCE(cpzd.pi_unit_consumption,cpsd.pi_unit_consumption,cpd.consumption) as pi_unit_consumption,cpsd.size_name,cnt.cnt_name,cpzd.mr_product_size_name,
                    COALESCE(cpzd.pi_qty,cpsd.pi_qty,cpd.pi_qty) as pi_qty,COALESCE(cpzd.pi_price,cpsd.pi_price,cpd.pi_unit_price) as pi_price,
                    COALESCE(cpzd.pi_value,cpsd.pi_value,cpd.pi_value) as pi_value,COALESCE(cpzd.import_qty,cpsd.import_qty) as prev_imp_qty,
                    COALESCE(cpzd.import_value,cpsd.import_value) as prev_imp_value,
                    cpd.uom,u.measurement_name as uom_name,(COALESCE(cpzd.pi_qty,cpsd.pi_qty,cpd.pi_qty) - IFNULL(cpsd.import_qty,0)) as imp_qty,
                    (COALESCE(cpzd.pi_value,cpsd.pi_value,cpd.pi_value) - IFNULL(cpsd.import_value,0)) as imp_value,COALESCE(cpzd.pi_price,cpsd.pi_price,cpd.pi_unit_price) as imp_price
                ")
                ->orderBy('cpd.mr_cat_item_id','asc')
                ->get();
        $clr_ids = $data->pluck('clr_id')->unique()->toArray();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$clr_ids)->selectRaw("clr_id,clr_name,clr_addt_name, CONCAT(clr_name,IFNULL(CONCAT(' | ', clr_addt_name), '')) as color_text")->get()->keyBy('clr_id');
        $data = $data->map(function($q) use($colors){
            $q->clr_name = $colors[$q->clr_id]->clr_name ?? null;
            $q->clr_addt_name = $colors[$q->clr_id]->clr_addt_name ?? null;
            $q->color_text = $colors[$q->clr_id]->color_text ?? null;
            $q->pi_price = round($q->pi_price,4);
            $q->imp_price = round($q->imp_price,4);
            return $q;
        })->values();
        return $data;
    }

    


}