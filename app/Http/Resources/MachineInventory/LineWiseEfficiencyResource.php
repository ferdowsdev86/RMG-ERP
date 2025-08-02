<?php

namespace App\Http\Resources\MachineInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class LineWiseEfficiencyResource extends JsonResource
{
    protected $mode;

    public function __construct($resource, $mode = null)
    {
        parent::__construct($resource);
        $this->mode = $mode;
    }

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
            'mode' => $this->mode,
            'unit_name' => $this['unit_name'],
            'production_date' => $this['production_date'],
            'values' => $this['value'],
            'summary' => $this['summary'],
        ];
    }
}
