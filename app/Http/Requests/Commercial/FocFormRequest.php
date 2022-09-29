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
            'file_id'=> 'required',
            'invoice_no'=> 'required',
            'invoice_date'=> 'required',
            'sales_contract_id'=> 'required',
            'ship_mode_id'=> 'required',
            'item_id'=> 'required',
            'unit_id'=> 'required',
            'challan_no'=> 'required',
            'bl_no'=> 'required',
            'hbl_no'=> 'nullable',
            'bl_date'=> 'required',
            'supplier_sup_id'=> 'required',
            'value'=> 'required',
            'currency_id'=> 'required',
            'quantity'=> 'required',
            'uom_id'=> 'required',
            'weight'=> 'required',
            'package'=> 'required',
            'doc_type'=> 'required',
            'doc_date'=> 'nullable|date|date_format:Y-m-d',
            'doc_dispatch_date'=> 'nullable|date|date_format:Y-m-d',
            'berth_date'=> 'nullable|date|date_format:Y-m-d',
            'noting_date'=> 'nullable|date|date_format:Y-m-d',
            'examine_date'=> 'nullable|date|date_format:Y-m-d',
            'assesment_date'=> 'nullable|date|date_format:Y-m-d',
            'delivery_date'=> 'nullable|date|date_format:Y-m-d',
            'fac_arrive_date'=> 'nullable|date|date_format:Y-m-d',
        ];

        $this->messages = [
            "file_id.required" => "The file no. is required",
            "sales_contract_id.required" => "The sales cotract is requied",
            "ship_mode_id.required" => "The ship mode is requierd",
            "item_id.required" => "The item is required",
            "unit_id.required" => "The delivered to is required",
            "item.required" => "The item is required",
            "supplier_sup_id.required" => "The supplier is required",
            "currency_id.required" => "The currency is requied",
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
