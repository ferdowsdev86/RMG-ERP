<?php

namespace App\Http\Resources\MachineInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class SkillMatrixResource extends JsonResource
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
            'unit' => $this->unit,
            'employee_id' => $this->employee_id,
            'name' => $this->name,
            'designation' => $this->designation,
            'contact' => $this->contact,
            'section' => $this->section,
            'sub_section' => $this->sub_section,
            'doj' => $this->doj,
            'avg_efficiency' => $this->average_efficiency,
            'noom' => $this->noom,
            'noop' => $this->noop,
            'line_no' => $this->line_no,
            'last_update' => $this->last_update_date,
        ];
    }
}
