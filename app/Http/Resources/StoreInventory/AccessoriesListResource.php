<?php

namespace App\Http\Resources\StoreInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class AccessoriesListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'po_no' => $this->po_no,
            'id' => $this->id,
            'unit_name' => $this->hr_unit_short_name,
            'acc_code' => $this->acc_code,
            'item_name' => $this->item_name,
            'stl_no' => $this->stl_no,
            'tape_color' => $this->tape_color,
            'shade_name' => $this->shade_name,
            'order_code' => $this->order_code,
            'buyer' => $this->b_shortname,
            'supplier' => $this->sup_name,
            'receive_qty' => $this->receive_qty,
            'checked_qty' => $this->checked_qty,
            'status' => $this->one_pt_five_status,
            'result' => $this->inspection_result,
            'result_bg' => $this->inspection_result_bg,
            'total_point' => $this->total_one_pt_five,
            'challan_no' => $this->challan_no,
            'inspection_date' => $this->inspection_date,
            'name' => $this->name,
            'barcode_status' => $this->barcode_status,
            // 'po_no' => $this->po_no,
            'art_name' => $this->art_name,
            'clr_name' => $this->clr_name,
            'clr_code' => $this->clr_code,
            'clr_addt_name' => $this->clr_addt_name,
        ];
    }
}
