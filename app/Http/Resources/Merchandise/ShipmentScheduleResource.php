<?php

namespace App\Http\Resources\Merchandise;

use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentScheduleResource extends JsonResource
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
            'unit' => $this->unit,
            'prod_unit' => $this->prod_unit,
            'style' => $this->style,
            'order_no' => $this->order_no,
            'invoice_no' => $this->invoice_no??null,
            'ex_factory_date' => $this->ex_factory_date??null,
            'buyer' => $this->buyer,
            'buyer_id' => $this->b_id,
            'brand' => $this->brand,
            'po_no' => $this->po_no,
            'country' => $this->country,
            'country_address' => $this->country_address,
            'po_qty' => $this->po_qty,
            'color_name' => $this->color_name,
            'color_qty' => $this->color_qty,
            'carton_status' => $this->carton_status,
            'carton_qty' => $this->carton_qty,
            'carton_size' => $this->carton_size,
            'final_inspection_date' => $this->final_inspection_date,
            'po_ex_fty' => $this->po_ex_fty??null,
            'tod' => $this->tod,
            'cm' => $this->cm,
            'fob' => $this->fob,
            'wash' => $this->wash,
            'smv' => $this->smv,
            'unit_price_po' => $this->unit_price_po,
            'ex_fty_date' => $this->ex_fty_date,
            'cnt_name' => $this->cnt_name,
            'article' => $this->article,
            'sup_name' => $this->sup_name,
            'dc_code_plant' => $this->dc_code_plant,
            'ship_priority_flag' => $this->ship_priority_flag,
            'order_month' => $this->order_month,
            'order_year' => $this->order_year,
            'file_no' => $this->file_no,
            'lc_contract_no' => $this->lc_contract_no,
            'vendor_code' => $this->vendor_code,
            'ship_mode' => $this->ship_mode,
            'season_code' => $this->season_code,
            'inco_term' => $this->inco_term,
            'buyer_contract' => $this->buyer_contract,
            'comments' => $this->comments,
            'priority_flag' => $this->priority_flag,
            're_cycle_flag' => $this->re_cycle_flag,
            'request_status' => $this->request_status,
            'po_id' => $this->po_id,
            'sender_name' => $this->sender_name,
            'sent_date' => $this->sent_date,
            'po_type' => $this->po_type,
            'techpack' => $this->techpack,
            'stl_garment_description' => $this->stl_garment_description,
            'hanger_status' => $this->hanger_status,
            'seller' => $this->seller,
            'rfid_requirement' => $this->rfid_requirement,
        ];
    }
}
