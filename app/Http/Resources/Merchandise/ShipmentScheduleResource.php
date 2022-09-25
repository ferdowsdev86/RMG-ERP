<?php

namespace App\Http\Resources\Merchandise;

use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentScheduleResource extends JsonResource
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
            'unit' => $this->unit,
            'style' => $this->style,
            'order_no' => $this->order_no,
            'buyer' => $this->buyer,
            'buyer_id' => $this->b_id,
            'brand' => $this->brand,
            'po_no' => $this->po_no,
            'country' => $this->country,
            'country_address' => $this->country_address,
            'po_qty' => $this->po_qty,
            'color_name' => $this->color_name,
            'color_qty' => $this->color_qty,
            'carton_qty' => $this->carton_qty,
            'carton_size' => $this->carton_size,
            'final_inspection_date' => $this->final_inspection_date,
            'po_ex_fty' => $this->po_ex_fty,
            'tod' => $this->tod,
            'cm' => $this->cm,
            'fob' => $this->fob,
            'wash' => $this->wash,
            'smv' => $this->smv,
        ];
    }
}
