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
        $data = $this->coll
        return [
            'id' => $this->id ?? null,
            'unit' => $this->unit ?? null,
            'employee_id' => $this->employee_id ?? null,
            'name' => $this->name ?? null,
            'designation' => $this->designation ?? null,
            'contact' => $this->contact ?? null,
            'section' => $this->section ?? null,
            'sub_section' => $this->sub_section ?? null,
            'doj' => $this->doj ?? null,
            'avg_efficiency' => $this->average_efficiency ?? null,
            'noom' => $this->noom ?? null,
            'noop' => $this->noop ?? null,
            'line_no' => $this->line_no ?? null,
            'last_update' => $this->last_update_date ?? null,
        ];
    }
}
