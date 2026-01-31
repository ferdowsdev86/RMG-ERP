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
            // dd($item);
            $link_data['actions'] = [

                'view' => [
                    'name' => 'View',
                    'type' => 'url',
                    'url' => $item->new_pi == 1 ? '/merch/proforma_invoice/pi_report_new/'.$item->id.'?view_type=commercial_view' : 'view/'.$item->id.'?view_type=commercial_view'
                ],
                'revision' => [
                    'name' => 'Revision',
                    'type' => 'url',
                    'url' => '/commercial/import/pi-revision/'.$item->id
                ],
                'download' => [
                    'name' => 'Download',
                    'type' => 'url',
                    'url' => $item->total_file > 0 ? '/commercial/import/pi/pi_download/'.$item->id : 'javascript::void();'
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
