<?php

namespace App\Http\Requests\Commercial;

use App\Http\Requests\CustomFormRequest;

class BTBFormRequest extends CustomFormRequest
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
            "lc_status" => 'required',
            "bank_id" => 'required',
            "lc_number" => 'required|unique:mysql_commercial.mbmcomm.btb_master,lc_number',
            "lc_date" => 'required',
            "item" => 'required',
            "mr_supplier" => 'required',
            "lc_currency" => 'required',
            "lc_period" => 'required',
            "from_date_id" => 'required',
            "interest_type" => 'required',
            "lc_type_id" => 'required',
            "supplier_period" => 'required',
            "remarks" => 'nullable',
            "bbk_reference_no" => 'nullable',
            "cancel_amount" => 'nullable|numeric',
            "cancel_date" => 'nullable',
            "close_date" => 'nullable',
            "total_amend_amount" => 'required',
            "lc_open_charge" => 'nullable|numeric',
            "stamp_charge" => 'nullable|numeric',
            "credit_report_charge" => 'nullable|numeric',
            "vat_on_credit_report_charge" => 'nullable|numeric',
            "lc_clause_charge" => 'nullable|numeric',
            "dc_amendment_charge" => 'nullable|numeric',
            "minimum_charge" => 'nullable|numeric',
        ];
        if(request()->id)
        {
            $this->rules['lc_number'] = "required|unique:mysql_commercial.mbmcomm.btb_master,lc_number,".request()->id;
        }
        $this->messages = [
            "file_id.required" => "The file no. is required",
            "lc_status.required" => "The l/c status is requied",
            "bank_id.required" => "The bank name is requierd",
            "lc_number.required" => "The l/c number is required",
            "lc_date.required" => "The l/c date is required",
            "item.required" => "The item is required",
            "mr_supplier.required" => "The supplier is required",
            "lc_currency.required" => "The payment by field value is requied",
            "lc_period.required" => "The period is required",
            "from_date_id.required" => "The from th date is required",
            "interest_type.required" => "The interest is required",
            "lc_type_id.required" => "The l/c type is requried",
            "supplier_period.required" => "The supplier period is required",
            "total.required" => "The total amount is requried",
        ];
        if(request()->has('btb_child'))
        {
            foreach (request()->btb_child as $key => $value) {
                $this->rules["btb_child.$key.pi_id"] = ['required','array'];
                $this->rules["btb_child.$key.amend_no"] = ['required'];
                $this->rules["btb_child.$key.amend_date"] = ['required'];
                $this->rules["btb_child.$key.amend_value"] = ['required'];
                $this->rules["btb_child.$key.amend_reason"] = ['required'];
                $this->rules["btb_child.$key.amount"] = ['required'];
                $this->rules["btb_child.$key.exchange_rate"] = ['nullable'];
                $this->rules["btb_child.$key.credit_report"] = ['required'];
                $this->rules["btb_child.$key.currency_id"] = ['required'];
                $this->rules["btb_child.$key.marine_cover_no"] = ['required'];
                $this->rules["btb_child.$key.marine_cover_date"] = ['required'];
                $this->rules["btb_child.$key.lca_no"] = ['required'];
                $this->rules["btb_child.$key.last_ship_date"] = ['required'];
                $this->rules["btb_child.$key.expiry_date"] = ['required'];

                $this->messages['btb_child.'.$key.'.pi_id.required']          = 'The PI No. is required';
                $this->messages['btb_child.'.$key.'.amend_no.required']          = 'The amendmend no. is required';
                $this->messages['btb_child.'.$key.'.amend_date.required']          = 'The amendmend date is required';
                $this->messages['btb_child.'.$key.'.amend_value.required']          = 'The l/c amount is required';
                $this->messages['btb_child.'.$key.'.amend_reason.required']          = 'The increase/decrease is required';
                $this->messages['btb_child.'.$key.'.amount.required']          = 'The amount is required';
                $this->messages['btb_child.'.$key.'.credit_report.required']          = 'The credit report is required';
                $this->messages['btb_child.'.$key.'.currency_id.required']          = 'The currency is required';
                $this->messages['btb_child.'.$key.'.marine_cover_no.required']          = 'The marine cover no. is required';
                $this->messages['btb_child.'.$key.'.marine_cover_date.required']          = 'The marine cover date is required';
                $this->messages['btb_child.'.$key.'.lca_no.required']          = 'The lca no. is required';
                $this->messages['btb_child.'.$key.'.last_ship_date.required']          = 'The last shipment date is required';
                $this->messages['btb_child.'.$key.'.expiry_date.required']          = 'The expiry date is required';
            }
        }
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
