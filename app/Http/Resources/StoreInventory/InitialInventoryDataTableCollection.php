<?php

namespace App\Http\Resources\StoreInventory;

use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class InitialInventoryDataTableCollection extends QueryBuilderBaseDataTableCollection
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return parent::toArray($request);
    }

    public function dataWithProperties()
    {
        return collect(collect($this->resource)['data'])->map(function ($item) {
            $link_data['actions'] = [];
            return array_merge((array)$item, $link_data);
        });
    }

}
