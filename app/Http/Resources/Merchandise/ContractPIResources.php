<?php

namespace App\Http\Resources\Merchandise;

use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ContractPIResources extends QueryBuilderBaseDataTableCollection
{
    public function __construct($resource, $actions)
    {
        parent::__construct($resource, $actions);
    }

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
            $link_data['actions'] = [

                'edit' => [
                    'name' => 'Edit',
                    'type' => 'modal',
                    'url' => ''
                ],
                'view' => [
                    'name' => 'View',
                    'type' => 'modal',
                    'url' => ''
                ],
                'send_to_commercial' => [
                    'name' => 'Send To Commercial',
                    'type' => 'modal',
                    'url' => ''
                ],

            ];
            return array_merge((array)$item, $link_data);
        });
    }


}
