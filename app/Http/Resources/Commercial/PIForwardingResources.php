<?php
namespace App\Http\Resources\Commercial;

use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class PIForwardingResources extends QueryBuilderBaseDataTableCollection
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

                'view' => [
                    'name' => 'View',
                    'type' => 'modal',
                    'url' => ''
                ],
                'revision' => [
                    'name' => 'Revision',
                    'type' => 'modal',
                    'url' => ''
                ],
                'download' => [
                    'name' => 'Download',
                    'type' => 'modal',
                    'url' => ''
                ],
                'return' => [
                    'name' => 'Return',
                    'type' => 'modal',
                    'url' => ''
                ],

            ];
            return array_merge((array)$item, $link_data);
        });
    }


}
