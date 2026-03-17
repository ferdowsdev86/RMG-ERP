<?php

namespace App\Http\Requests\Commercial;

use App\Http\Requests\CustomFormRequest;

class FocFormRequest extends CustomFormRequest
{
    protected $rules = [];
    protected $messages = [];

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $this->rules = [
            'booking_id' => 'nullable',
            'mr_foc_id' => 'nullable',
            'invoice_no' => 'required',
            'invoice_date' => 'required',
            'ship_mode_id' => 'required',
            'item_id' => 'required',
            'unit_id' => 'nullable',
            'challan_no' => 'nullable',
            'bl_no' => 'required',
            'hbl_no' => 'nullable',
            'bl_date' => 'required',
            'supplier_sup_id' => 'required',
            'value' => 'required',
            'currency_id' => 'required',
            'quantity' => 'nullable',
            'uom_id' => 'nullable',
            'weight' => 'required',
            'package' => 'required',
            'doc_type' => 'required',
            'doc_date' => 'nullable|date|date_format:Y-m-d',
            'doc_dispatch_date' => 'nullable|date|date_format:Y-m-d',
            'berth_date' => 'nullable|date|date_format:Y-m-d',
            'noting_date' => 'nullable|date|date_format:Y-m-d',
            'examine_date' => 'nullable|date|date_format:Y-m-d',
            'assesment_date' => 'nullable|date|date_format:Y-m-d',
            'delivery_date' => 'nullable|date|date_format:Y-m-d',
            'approximate_delivery_date' => 'nullable|date|date_format:Y-m-d',
            'fac_arrive_date' => 'nullable|date|date_format:Y-m-d',
            'cbm' => 'nullable',
            'country' => 'nullable',
            'ship_co_id' => 'nullable',
            'freight' => 'nullable',
            'mother_voyage_no' => 'nullable',
            'feeder_voyage_no' => 'nullable',
            'package_uom_id' => 'nullable',
            'doc_entry_date' => 'nullable',
            'container_unstuff_date' => 'nullable',
            'goods_unstuff_date' => 'nullable',
            'shipment_date' => 'nullable',
            'feeder_vessel' => 'nullable',
            'mother_vessel' => 'nullable',
            'loading_port' => 'nullable',
            'shipped_by' => 'nullable',
            'doc_recv_date' => 'nullable',
            'outer_vsl' => 'nullable',
            'priority' => 'nullable',
            'bank_sub_date' => 'nullable',
            'eta_ctg' => 'nullable',
            'orig_s_g' => 'nullable',
            'sg_no' => 'nullable',
            'sg_date' => 'nullable',
            'vsl_berth' => 'nullable',
            'epz_id' => 'nullable',
            'cnf_agent_master_id' => 'nullable',
        ];

        $this->messages = [
            "booking_id.required" => "The Tracking no. is required",
            "ship_mode_id.required" => "The ship mode is requierd",
            "item_id.required" => "The item is required",
            "item.required" => "The item is required",
            "supplier_sup_id.required" => "The supplier is required",
            "currency_id.required" => "The currency is requied",
        ];
        $focType = data_get(request()->input('foc_data'), '0.foc_type');

        if (
            request()->has('sales_contract_wise_file') &&
            $focType !== null &&
            $focType != '11'
        ) {
            foreach (request()->sales_contract_wise_file as $key => $value) {
                $this->rules["sales_contract_wise_file.$key.sales_contract_id"] = ['required'];
                $this->rules["sales_contract_wise_file.$key.file_id"] = ['required'];

                $this->messages["sales_contract_wise_file.$key.file_id.required"] = "The file no field is required.";
            }
        }
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
