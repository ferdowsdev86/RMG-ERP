<?php

namespace App\Http\Resources\StoreInventory;

use Illuminate\Http\Resources\Json\JsonResource;

class BinCardListResource extends JsonResource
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
            'order_id' => $this->order_id,
            'order' => $this->order,
            'clr_id' => $this->clr_id,
            'color' => $this->color1 . !empty($this->color1) && !empty($this->color2) ? " | " . $this->color2 : "",
            'art_id' => $this->art_id,
            'article' => $this->article,
            'item_id' => $this->item_id,
            'item' => $this->item,
            'unit_id' => $this->unit_id,
            'warehouse_id' => $this->warehouse_id,
            'warehouse' => $this->warehouse,
            'bin_id' => $this->bin_id,
            'bin' => $this->bin,
            'roll_count' => $this->roll_count,
            'yds' => $this->yds,
            'rolls' => $this->rolls
        ];
    }
}
