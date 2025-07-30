<?php

namespace App\Http\Resources\MachineInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class DayEfficiencySnapResource extends JsonResource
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
            'mode' => 'snapshot',
            'unit_id' => $this->unit_id,
            'unit' => $this->unit,
            'report_date' => $this->report_date,
            'serial' => $this->serial,
            'saved_by' => $this->saved_by,
            'saved_at' => $this->saved_at,
            'details' => $this->details,
        ];
    }
}
