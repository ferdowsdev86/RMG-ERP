<?php

namespace App\Http\Resources\MachineInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class CpmsResource extends JsonResource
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
            'mode' => $this->mode,
            'id' => $this->id,
            'unit_id' => $this->unit_id,
            'unit' => $this->unit,
            'year_month' => $this->year_month,
            'cpm' => $this->cpm
        ];
    }
}
