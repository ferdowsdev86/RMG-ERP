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
        $clr = $this->clr_name;
        if (isset($this->clr_code) && strlen($this->clr_code)) {
            $clr .= "-" . $this->clr_code;
        }

        if (isset($this->clr_addt_name) && strlen($this->clr_addt_name)) {
            $clr .= " (" . $this->clr_addt_name . ")";
        }

        $array = [
            'id' => $this->id,
            'roll_no' => $this->roll_no,
            'sup_roll_no' => $this->sup_roll_no,
            'inv_width' => $this->inv_width,
            'act_width' => $this->act_width,
            'lot_no' => $this->lot_no,
            'inv_yds' => $this->inv_yds,
            'act_yds' => $this->act_yds,
            'clr_name' => $clr,
            'name' => $this->name,
            'fabric_length' => isset($this->fabric_length) ? $this->fabric_length : '',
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

        if (isset($this->clr_id) && strlen($this->clr_id)) {
            $array['clr_id'] = $this->clr_id;
        }

        return $array;
    }
}
