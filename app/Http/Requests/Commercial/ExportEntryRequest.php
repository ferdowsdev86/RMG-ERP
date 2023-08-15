<?php

namespace App\Http\Requests\Commercial;

use App\Http\Requests\CustomFormRequest;

class ExportEntryRequest extends CustomFormRequest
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
            "file_id" => 'required',
            "invoice_no" => 'required',
            "invoice_date" => 'required',
            "ship_mode_id" => 'required',
            "inco_term_id" => 'required',
            "buyer" => 'required',
            "bank" => 'required',
            "country_id" => 'required',
            "elc_no" => 'required',
            "notify_party_id" => 'required',
            "mr_port_id" => 'required',
            "port_of_loading" => 'required',
            "buyer_address_id" => 'required',
        ];
        $this->messages = [
            "file_id.required" => "This is required",
            "ship_mode_id.required" => "This is required",
            "inco_term_id.required" => "This is required",
            "country_id.required" => "This is required",
            "elc_no.required" => "This is required",
            "notify_party_id.required" => "This is required",
            "mr_port_id.required" => "This is required",
        ];
        if(request()->has('po_list'))
        {
            foreach (request()->po_list as $key => $value) {
                $this->rules["po_list.$key.po_no"]          = ['required'];
                $this->rules["po_list.$key.order_no"]       = ['required'];
                $this->rules["po_list.$key.upx"]            = ['required','numeric','gt:0'];
                // $this->rules["po_list.$key.po_qty"]         = ['required','numeric','gt:0'];
                $this->rules["po_list.$key.invoice_qty"]    = ['required','numeric','gt:0'];
                $this->rules["po_list.$key.value"]          = ['required','numeric','gt:0'];

                $this->messages['po_list.'.$key.'.po_no.required']          = 'Required';
                $this->messages['po_list.'.$key.'.order_no.required']       = 'Required';
                $this->messages['po_list.'.$key.'.upx.required']            = 'Required';
                // $this->messages['po_list.'.$key.'.po_qty.required']         = 'Required';
                $this->messages['po_list.'.$key.'.invoice_qty.required']    = 'Required';
                $this->messages['po_list.'.$key.'.value.required']          = 'Required';

                $this->messages['po_list.'.$key.'.upx.numeric']             = 'Must numeric value';
                // $this->messages['po_list.'.$key.'.po_qty.numeric']          = 'Must numeric value';
                $this->messages['po_list.'.$key.'.invoice_qty.numeric']     = 'Must numeric value';
                $this->messages['po_list.'.$key.'.value.numeric']           = 'Must numeric value';

                $this->messages['po_list.'.$key.'.upx.gt']                  = 'Must greater than 0';
                // $this->messages['po_list.'.$key.'.po_qty.gt']               = 'Must greater than 0';
                $this->messages['po_list.'.$key.'.invoice_qty.gt']          = 'Must greater than 0';
                $this->messages['po_list.'.$key.'.value.gt']                = 'Must greater than 0';

            }
        }
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
