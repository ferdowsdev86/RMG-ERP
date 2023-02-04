<?php

namespace App\Http\Resources\Commercial;

use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ConsignmentListDataTableCollectionEloquent extends QueryBuilderBaseDataTableCollection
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
                    'type' => 'url',
                    'url' => '/commercial/import/local_chalan/view/'.$item->id
                ],
                'edit' => [
                    'name' => 'Edit',
                    'type' => 'url',
                    'url' => '/commercial/import/local_chalan/edit/'.$item->id
                ],
                'consignment_on_high_seas' => [
                    'name' => 'Consignment on High Seas',
                    'type' => 'url',
                    'url' => '/comm/import/import-data-update/consignment/seas/'.$item->id
                ],
                'consignment_on_port' => [
                    'name' => 'Consignment on Port',
                    'type' => 'url',
                    'url' => '/comm/import/import-data-update/consignment/port/'.$item->id
                ],
                'high_seas_port_view' => [
                    'name' => 'High Seas/Port View',
                    'type' => 'url',
                    'url' => '/comm/import/import-data-update/consignment/view/'.$item->id
                ],
                'original_document' => [
                    'name' => 'Original Document',
                    'type' => 'modal',
                    'url' => ''
                ],
                'ltr' => [
                    'name' => 'LTR',
                    'type' => 'modal',
                    'url' => ''
                ],
                'c_and_f_forwarding_document' => [
                    'name' => 'C & F Forwarding Document',
                    'type' => 'modal',
                    'url' => ''
                ],
                'freight_certificate' => [
                    'name' => 'Freight Certificate',
                    'type' => 'modal',
                    'url' => ''
                ],
                'shipping_grantee' => [
                    'name' => 'Shipping Guarantee',
                    'type' => 'modal',
                    'url' => ''
                ],
                'indemnity_bonds' => [
                    'name' => 'Indemnity Bonds',
                    'type' => 'modal',
                    'url' => ''
                ],
                'submission_of_bank_guarantee' => [
                    'name' => 'Submission of Bank Guarantee',
                    'type' => 'modal',
                    'url' => ''
                ],
                'indemnity_for_shipping_guarantee' => [
                    'name' => 'Indemnity for Shipping Guarantee',
                    'type' => 'modal',
                    'url' => ''
                ],
                'inspection_certificate' => [
                    'name' => 'Inspection Certificate',
                    'type' => 'modal',
                    'url' => ''
                ],
                'freight_charges_certificate' => [
                    'name' => 'Freight Charges Certificate',
                    'type' => 'modal',
                    'url' => ''
                ],
                'assesment_purpose' => [
                    'name' => 'Assessment Purpose',
                    'type' => 'modal',
                    'url' => ''
                ],
            ];
            return array_merge((array)$item, $link_data);
        });
    }


}
