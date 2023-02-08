<?php

namespace App\Http\Resources\Commercial;

use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ExportEntryResources extends QueryBuilderBaseDataTableCollection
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
                'edit' => [
                    'name' => 'Edit',
                    'type' => 'modal',
                    'url' => ''
                ],
                'weight_list_report' => [
                    'name' => 'Weight List Report',
                    'type' => 'modal',
                    'url' => ''
                ],
                'upload_file' => [
                    'name' => 'Upload File',
                    'type' => 'modal',
                    'url' => ''
                ],
                'lock' => [
                    'name' => 'Lock',
                    'type' => 'modal',
                    'url' => ''
                ],
                'ovs_all_report' => [
                    'name' => 'OVS ALL REPORT',
                    'type' => 'modal',
                    'url' => ''
                ],
                'loding_advice' => [
                    'name' => 'Loding Advice',
                    'type' => 'modal',
                    'url' => ''
                ],
                
            ];
            return array_merge((array)$item, $link_data);
        });
    }


}
