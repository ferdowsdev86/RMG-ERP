<?php

namespace App\Http\Resources\MachineInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class DayEfficiencyGeneratedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        // dd($this);
        return [
            'mode' => 'generated',
            'unit_id' => $this['unit_id'],
            'unit_name' => $this['unit_name'],
            'production_date' => $this['production_date'],
            'values' => $this['value']->toArray(),
            'summary' => $this['summary'],
        ];
    }
}
