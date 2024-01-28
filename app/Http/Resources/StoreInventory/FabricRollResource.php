<?php

namespace App\Http\Resources\StoreInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class FabricRollResource extends JsonResource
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
            'roll_no' => $this->roll_no,
            'sup_roll_no' => $this->sup_roll_no,
            'inv_width' => $this->inv_width,
            'act_width' => $this->act_width,
            'lot_no' => $this->lot_no,
            'inv_yds' => $this->inv_yds,
            'act_yds' => $this->act_yds,
            'clr_name' => $this->clr_name,
            'name' => $this->name,
            'inspection_status_label' => $this->inspection_status_label,
            'inspection_status' => $this->inspection_status,
            'result_label' => $this->result,
            'result_bg' => $this->result_bg,
            'total_point' => $this->total_point,
            'avg_point' => $this->avg_point,
            'challan_no' => $this->challan_no,
            'inspection_date' => $this->inspection_date,
            // 'is_passed' => $this->is_passed
        ];
    }
}
