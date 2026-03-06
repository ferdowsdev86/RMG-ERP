<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AccessoriesGateInResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $shade_name = $this->shade_name != null ? ', #<b>Shade:</b>' . $this->shade_name : '';
        $tex_name = $this->tex_name != null ? ', #<b>Tex:</b>' . $this->tex_name : '';

        $tape_name = $this->tape_color != null ? ', #<b>Tape:</b>' . $this->tape_color : '';
        $size_name = $this->mr_product_pallete_name != null ? ', #<b>Size:</b>' . $this->mr_product_pallete_name : '';

        $size_length_size = $this->size_length;
        $size_length = $size_length_size != null ? ', #<b>Length:</b>' . $size_length_size : '';
        $thread_brand = $this->brand != null ? ', #<b>Thread Brand:</b>' . $this->shade_brand_name : '';

        $description = $this->clr_name . $size_name . $tape_name . $size_length . $shade_name . $tex_name . $thread_brand;
        $description = str_replace("#", "", $description);
        $description = explode(",", $description);
        return [
            'description'           => $description,
            'buyer'                 => $this->buyer,
            'mr_supplier_id'        => $this->supplier,
            'gi_ids'                => $this->gi_ids,
            'challan_no'            => $this->challan_no,
            'gate_in_code'          => $this->gate_in_code,
            'package'               => $this->package,
            'is_bin'                => (bool) $this->is_bin,
            'order_unit'            => $this->order_unit,
            'clr_name'              => $this->clr_name,
            'clr_addt_name'         => $this->clr_addt_name,
            'uom'                   => $this->measurement_name,
            'item_name'             => $this->item_name,
            'art_name'              => $this->art_name,
            'composition'           => $this->composition,
            'construction'          => $this->construction,
            'order_code'            => $this->order_code,
            'order_month'           => $this->order_month,
            'order_year'            => $this->order_year,
            'order_qty'             => $this->order_qty,
            'pcd'                   => $this->pcd,
            'ex_factory_date'       => $this->ex_factory_date,
            'order_type'            => $this->order_type,
            'gi_order_code'         => $this->gi_order_code,
            'stl_no'                => $this->stl_no,
            'season'                => $this->season,
            'po_no'                 => $this->po_no,
            'pi_no'                 => $this->pi_no,
            'receive_date'          => $this->receive_date,
            'aging'                 => $this->aging,
            'mr_product_pallete_name'=> $this->mr_product_pallete_name,
            'tape_color'            => $this->tape_color,
            'shade_name'            => $this->shade_name,
            'tex_name'              => $this->tex_name,
            'tex_length'            => $this->tex_length,
            'barcode'               => $this->barcode,
            'bin_id'                => $this->bin_id,
            'bin_name'              => $this->name,
            'cnt_name'              => $this->cnt_name,
            'grp_key'               => $this->grp_key,
            'incomplete_stock_qty'  => $this->initial_qty,
            'inventory_qty'         => $this->inv_qty,
            'booking_qty'           => $this->booking_qty,
            'stock_qty'             => $this->stk_qty,
            'leftover_qty'          => $this->leftover_qty,
            'receive'               => $this->receive_qty,
            'store_in_hand'         => $this->rem_qty + $this->initial_qty + $this->leftover_qty,
            'rem_qty'               => $this->rem_qty,
            'report_caregory'       => $this->report_caregory??'fabric',
        ];
    }
}
