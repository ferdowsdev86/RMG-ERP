<?php

namespace App\Http\Resources\StoreInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class AccNonCountableResource extends JsonResource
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
            'id' => $this->id,
            'unit_name' => $this->hr_unit_short_name,
            'acc_code' => $this->acc_code,
            'item_name' => $this->item_name,
            'order_code' => $this->order_code,
            'buyer' => $this->b_shortname,
            'supplier' => $this->sup_name,
            'receive_qty' => $this->receive_qty,
            'checked_qty' => $this->nc_checked_qty,
            'status' => $this->nc_status,
            'result' => $this->nc_inspection_result,
            'result_bg' => $this->nc_inspection_result_bg,
            'total_defect_qty' => $this->nc_defect_qty,
            'total_defect_percentage' => $this->nc_defect_percentage,
            'challan_no' => $this->challan_no,
            'inspection_date' => $this->nc_inspection_date,
            'name' => $this->name,
        ];
    }
}
