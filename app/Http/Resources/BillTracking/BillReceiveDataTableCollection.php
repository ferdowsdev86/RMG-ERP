<?php

namespace App\Http\Resources\BillTracking;

use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class BillReceiveDataTableCollection extends QueryBuilderBaseDataTableCollection
{
    /**
     * @param $request
     * @return array
     */
    public function toArray($request): array
    {
        return parent::toArray($request);
    }
}
