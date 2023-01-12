<?php

namespace App\Http\Resources\StoreInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class FabricInspectionResource extends JsonResource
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
            'imp_code' => $this->imp_code,
            'inv_no' => $this->inv_no,
            'sup_name' => $this->sup_name,
            'roll_no' => $this->roll_no,
            'sup_roll_no' => $this->sup_roll_no,
            'clr_id' => $this->clr_id,
            'inv_yds' => $this->inv_yds,
            'lot_no' => $this->lot_no,
            'inv_width' => $this->inv_width,
            'act_width' => $this->act_width,
            'before_wash_length' => $this->before_wash_length,
            'before_wash_width' => $this->before_wash_width,
            'avg_length' => $this->avg_length,
            'avg_width' => $this->avg_width,
            'shrinkage_length' => $this->shrinkage_length,
            'shrinkage_width' => $this->shrinkage_width,
            'shrinkage_group' => $this->shrinkage_group,
            'shade' => $this->shade,
            'b_name' => $this->b_name,
            'stl_no' => $this->stl_no,

        ];
    }
}
