<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class DataTableCollectionEloquent extends EloquentBaseDataTableCollection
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
        return [
            'data' => $this->dataWithProperties(),
            'links' => [
                'pagination_links' => $this->links()
            ]
        ];
    }

    public function dataWithProperties()
    {
        return $this->collection->map(function ($item) {
            $link_data['actions'] = [
                's' => 's',
                'e' => 'e',
                'd' => 'd'
            ];
            return array_merge($item->toArray(), $link_data);
        });
    }

}
