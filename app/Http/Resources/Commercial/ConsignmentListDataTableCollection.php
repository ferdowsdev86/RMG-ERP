<?php

namespace App\Http\Resources\Commercial;

use App\Http\Resources\BaseDataTableCollection;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ConsignmentListDataTableCollection extends BaseDataTableCollection
{
//    /**
//     * Transform the resource collection into an array.
//     *
//     * @param  \Illuminate\Http\Request  $request
//     * @return array
//     */
//    public function toArray($request)
//    {
//        return [
//            'id' => $this->id,
//            'imp_code' => $this->imp_code,
//            'btb_master_id' => $this->btb_master_id,
//            'transp_doc_no1' => $this->transp_doc_no1,
//            'transp_doc_date' => $this->transp_doc_date,
//            'transp_doc_no2' => $this->transp_doc_no2,
//            'ship_mode_id' => $this->ship_mode_id,
//            'weight' => $this->weight,
//            'cubic_measurement' => $this->cubic_measurement,
//            'country_id' => $this->country_id,
//            'carrier' => $this->carrier,
//            'freight' => $this->freight,
//            'ship_company_id' => $this->ship_company_id,
//            'package' => $this->package,
//            'pkg_uom_id' => $this->pkg_uom_id,
//            'pkg_value' => $this->pkg_value,
//            'pkg_currency_id' => $this->pkg_currency_id,
//            'doc_type' => $this->doc_type,
//            'doc_recv_date' => $this->doc_recv_date,
//            'port_id' => $this->port_id,
//            'vessel_id' => $this->vessel_id,
//            'mother_voyage_vessel_no' => $this->mother_voyage_vessel_no,
//            'arriving_date' => $this->arriving_date,
//            'bill_of_entry_no' => $this->bill_of_entry_no,
//            'bond_no' => $this->bond_no,
//            'bill_of_entry_recv_date' => $this->bill_of_entry_recv_date,
//            'contro_bank_sub_date' => $this->contro_bank_sub_date,
//            'bill_of_entry_date' => $this->bill_of_entry_date,
//            'bond_date' => $this->bond_date,
//            'copy_rcv_date' => $this->copy_rcv_date,
//            'duty_amount_tk' => $this->duty_amount_tk,
//            'fab_value' => $this->fab_value,
//            'passbook_id' => $this->passbook_id,
//            'created_at' => $this->created_at,
//            'created_by' => $this->created_by,
//            'updated_at' => $this->updated_at,
//            'vessel_id_1' => $this->vessel_id_1,
//            'fcl' => $this->fcl,
//            'fab_qty' => $this->fab_qty,
//            'fab_uom_id' => $this->fab_uom_id,
//            'fab_currency_id' => $this->fab_currency_id,
//            'acc_qty' => $this->acc_qty,
//            'acc_uom_id' => $this->acc_uom_id,
//            'acc_value' => $this->acc_value,
//            'acc_currency_id' => $this->acc_currency_id,
//            'vsl_berth' => $this->vsl_berth,
//            'eta_ctg' => $this->eta_ctg,
//            'document_dsp' => $this->document_dsp,
//            'sg_rcv_date' => $this->sg_rcv_date,
//            'original_doc_rcv_date' => $this->original_doc_rcv_date,
//            'bl_sent_to_cnf_date' => $this->bl_sent_to_cnf_date,
//            'sg_rcv_date_from_cnf' => $this->sg_rcv_date_from_cnf,
//            'sg_submit_to_bank_date' => $this->sg_submit_to_bank_date,
//            'shipment_date' => $this->shipment_date,
//            'priority' => $this->priority,
//            'outer_vsl' => $this->outer_vsl,
//            'orig_s_g' => $this->orig_s_g,
//            'sg_date' => $this->sg_date,
//            'bank_sub_date' => $this->bank_sub_date,
//            'sg_no' => $this->sg_no,
//            'doc_sub_date' => $this->doc_sub_date,
//            'epz_id' => $this->epz_id,
//            'container_unstaff_date' => $this->container_unstaff_date,
//            'goods_unstaff_date' => $this->goods_unstaff_date,
//            'noting' => $this->noting,
//            'assessment' => $this->assessment,
//            'examine' => $this->examine,
//            'delivery' => $this->delivery,
//            'factory_arrival' => $this->factory_arrival,
//            'passbook_page_no' => $this->passbook_page_no,
//            'feeder_voyage_vessel_no' => $this->feeder_voyage_vessel_no,
//            'updated_by' => $this->updated_by,
//            'bank_acceptance_status' => $this->bank_acceptance_status,
//            'freight_charge' => $this->freight_charge,
//            'btma_path' => $this->btma_path,
//            'mushok_path' => $this->mushok_path,
//            'bank_guarantee_no' => $this->bank_guarantee_no,
//            'bank_guarantee_date' => $this->bank_guarantee_date,
//            'store_receive_status' => $this->store_receive_status,
//            'inv_no' => $this->inv_no,
//            'inv_date' => $this->inv_date,
//            'cnf_agent_child_id' => $this->cnf_agent_child_id,
//            'btma_no' => $this->btma_no,
//            'mushok_no' => $this->mushok_no,
//            'doc_entry_date' => $this->doc_entry_date,
//            'orig_doc_recv_date' => $this->orig_doc_recv_date,
//            'btma_date' => $this->btma_date,
//            'mushok_date' => $this->mushok_date,
//            'pi_type' => $this->pi_type,
//            'lc_number' => $this->lc_number,
//            'lc_status' => $this->lc_status,
//            'cnt_name' => $this->cnt_name,
//            'port_name' => $this->port_name,
//            'shipping_mode_name' => $this->shipping_mode_name,
//            'shipping_company_name' => $this->shipping_company_name,
//            'file_no' => $this->file_no,
//            'control_bank_sub_date' => $this->control_bank_sub_date,
//            'sup_name' => $this->sup_name,
//        ];
//    }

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
                'view' => [
                    'name' => 'View',
                    'type' => 'url',
                    'url' => '/commercial/import/local_chalan/view/'.$item['id']
                ],
                'edit' => [
                    'name' => 'Edit',
                    'type' => 'url',
                    'url' => '/commercial/import/local_chalan/edit/'.$item['id']
                ],
                'consignment_on_high_seas' => [
                    'name' => 'Consignment on High Seas',
                    'type' => 'url',
                    'url' => '/comm/import/import-data-update/consignment/seas/'.$item['id']
                ],
                'consignment_on_port' => [
                    'name' => 'Consignment on Port',
                    'type' => 'url',
                    'url' => '/comm/import/import-data-update/consignment/port/'.$item['id']
                ],
                'high_seas_port_view' => [
                    'name' => 'High Seas/Port View',
                    'type' => 'url',
                    'url' => '/comm/import/import-data-update/consignment/view/'.$item['id']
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
