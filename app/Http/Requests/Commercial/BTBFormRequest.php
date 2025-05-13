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
            "epz_status" => 'required',
            "bank_id" => 'required',
            "bank_branch_id" => 'nullable',
            "lc_number" => 'nullable', //|unique:mysql_commercial.mbmcomm.btb_master,lc_number
            "lc_date" => 'nullable',
            "item" => 'required',
            "mr_supplier" => 'required',
            "lc_currency" => 'required',
            "lc_period" => 'required',
            "from_date_id" => 'required',
            "btb_type" => 'required',
            "interest_type" => 'required',
            "lc_type_id" => 'required',
            "supplier_period" => 'required',
            "remarks" => 'nullable',
            "bbk_reference_no" => 'nullable',
            "cancel_amount" => 'nullable',
            "cancel_date" => 'nullable',
            "close_date" => 'nullable',
            "insurance_company_id" => 'nullable',
            "total_amend_amount" => 'required',
            "lc_open_charge" => 'nullable|numeric',
            "stamp_charge" => 'nullable|numeric',
            "credit_report_charge" => 'nullable|numeric',
            "vat_on_credit_report_charge" => 'nullable|numeric',
            "lc_clause_charge" => 'nullable|numeric',
            "dc_amendment_charge" => 'nullable|numeric',
            "minimum_charge" => 'nullable|numeric',
            "from_port_id" => 'nullable',
            "to_port_id" => 'nullable',
            "total_ic" => 'nullable|numeric',
            "total_lc_charge" => 'nullable|numeric',
        ];
        if(request()->lc_status=='Foreign' && request()->epz_status==2)
        {
            $this->rules['insurance_company_id'] = "required";
        }
        if(empty(request()->id))
        {
            if(request()->is_dummy == false)
            {
                $this->rules['lc_number'] = "required";
                $this->rules['lc_date'] = "required";
            }
        }else{
            if(request()->is_dummy == "false")
            {
                $this->rules['lc_number'] = "required";
                $this->rules['lc_date'] = "required";
            }
        }


        // if(request()->id)
        // {
        //     $this->rules['lc_number'] = "required";//|unique:mysql_commercial.mbmcomm.btb_master,lc_number,".request()->id
        // }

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
            "insurance_company_id.required" => "The insurance company is requried",
        ];
        if(request()->has('btb_child'))
        {
            foreach (request()->btb_child as $key => $value) {

                $this->rules["btb_child.$key.pi_id"] = ['required','array'];

                $this->rules["btb_child.$key.pi_id"][0] = 'nullable';

                $this->rules["btb_child.$key.amend_no"] = ['required'];
                $this->rules["btb_child.$key.amend_date"] = ['required'];
                $this->rules["btb_child.$key.insurance_charge"] = ['nullable','numeric'];
                if(empty(request()->id))
                {
                    if(request()->is_dummy == false)
                    {
                        if($value['amend_date'] >= '2025-05-01')
                        {
                            $this->rules["btb_child.$key.lc_charge"] = ['required','numeric','min:1'];
                            $this->rules["btb_child.$key.lc_charge_date"] = ['required','date'];
                            $this->messages['btb_child.'.$key.'.lc_charge.required']          =  'LC charge is required';
                            $this->messages['btb_child.'.$key.'.lc_charge.numeric']          =  'LC charge must be numeric';
                            $this->messages['btb_child.'.$key.'.lc_charge.min']          =  'LC charge must be greater than 0';
                            $this->messages['btb_child.'.$key.'.lc_charge_date.required']          =  'LC charge date is required';
                            $this->messages['btb_child.'.$key.'.lc_charge_date.date']          =  'LC charge date must be a date';
                        }

                    }else{
                        $this->rules["btb_child.$key.lc_charge"] = ['nullable','numeric'];
                        $this->rules["btb_child.$key.lc_charge_date"] = ['nullable'];
                    }
                }else{
                    if(request()->is_dummy == "false")
                    {
                        if($value['amend_date'] >= '2025-05-01')
                        {
                            $this->rules["btb_child.$key.lc_charge"] = ['required','numeric','min:1'];
                            $this->rules["btb_child.$key.lc_charge_date"] = ['required','date'];
                            $this->messages['btb_child.'.$key.'.lc_charge.required']          = 'LC charge is required';
                            $this->messages['btb_child.'.$key.'.lc_charge.numeric']          =  'LC charge must be numeric';
                            $this->messages['btb_child.'.$key.'.lc_charge.min']          =  'LC charge must be greater than 0';
                            $this->messages['btb_child.'.$key.'.lc_charge_date.required']          =  'LC charge date is required';
                            $this->messages['btb_child.'.$key.'.lc_charge_date.date']          =  'LC charge date must be a date';
                        }
                    }else{
                        $this->rules["btb_child.$key.lc_charge"] = ['nullable','numeric'];
                        $this->rules["btb_child.$key.lc_charge_date"] = ['nullable'];
                    }
                }


                $this->rules["btb_child.$key.amend_value"] = ['required'];
                $this->rules["btb_child.$key.amend_reason"] = ['required'];
                $this->rules["btb_child.$key.amount"] = ['required'];
                $this->rules["btb_child.$key.exchange_rate"] = ['nullable'];
                $this->rules["btb_child.$key.credit_report"] = ['required'];
                $this->rules["btb_child.$key.currency_id"] = ['required'];
                $this->rules["btb_child.$key.marine_cover_no"] = ['nullable'];
                $this->rules["btb_child.$key.marine_cover_date"] = ['nullable'];
                $this->rules["btb_child.$key.lca_no"] = ['nullable'];
                $this->rules["btb_child.$key.last_ship_date"] = ['required'];
                $this->rules["btb_child.$key.expiry_date"] = ['required'];

                $this->messages['btb_child.'.$key.'.pi_id.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.amend_no.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.amend_date.required']          = 'Requiredd';
                $this->messages['btb_child.'.$key.'.amend_value.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.amend_reason.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.amount.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.credit_report.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.currency_id.required']          = 'Required';
                // $this->messages['btb_child.'.$key.'.marine_cover_no.required']          = 'Required';
                // $this->messages['btb_child.'.$key.'.marine_cover_date.required']          = 'Required';
                // $this->messages['btb_child.'.$key.'.lca_no.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.last_ship_date.required']          = 'Required';
                $this->messages['btb_child.'.$key.'.expiry_date.required']          = 'Required';
            }
        }
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
