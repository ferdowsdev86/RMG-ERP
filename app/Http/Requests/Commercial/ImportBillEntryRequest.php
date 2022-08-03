<?php

namespace App\Http\Requests\Commercial;

use App\Http\Requests\CustomFormRequest;

class ImportBillEntryRequest extends CustomFormRequest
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
            "bank" => 'required',
            "payment_date" => ['required','date','date_format:Y-m-d'],
        ];
        $this->messages = [
            "file_id.required" => "The file no. is required",
            "bank.required" => "The bank name is requierd",
        ];
        if(request()->has('dad'))
        {
            foreach (request()->dad as $key => $value) {

                $this->rules["dad.$key.entry_no"] = ['required'];
                $this->rules["dad.$key.lc_number"] = ['required'];
                $this->rules["dad.$key.due_amount"] = ['required'];
                $this->rules["dad.$key.assesment_value"] = ['nullable','numeric','gt:0'];
                $this->rules["dad.$key.miscellaneous_cost"] = ['nullable','numeric','gt:0'];
                $this->rules["dad.$key.cnf_commission"] = ['nullable','numeric','gt:0'];
                $this->rules["dad.$key.vat"] = ['nullable','numeric','gt:0'];
                $this->rules["dad.$key.part_delivery_charge"] = ['nullable','numeric','gt:0'];
                $this->rules["dad.$key.amount"] = ['required','numeric','gt:0'];

                $this->messages['dad.'.$key.'.entry_no.required']          = 'Required';
                $this->messages['dad.'.$key.'.lc_number.required']          = 'Required';
                $this->messages['dad.'.$key.'.due_amount.required']          = 'Required';
                $this->messages['dad.'.$key.'.amount.required']          = 'Required';
                $this->messages['dad.'.$key.'.amount.numeric']          = 'Must Number';
                $this->messages['dad.'.$key.'.amount.gt']          = 'Must > 0';

                $this->messages['dad.'.$key.'.assesment_value.numeric']          = 'Must Number';
                $this->messages['dad.'.$key.'.assesment_value.gt']          = 'Must > 0';

                $this->messages['dad.'.$key.'.miscellaneous_cost.numeric']          = 'Must Number';
                $this->messages['dad.'.$key.'.miscellaneous_cost.gt']          = 'Must > 0';

                $this->messages['dad.'.$key.'.cnf_commission.numeric']          = 'Must Number';
                $this->messages['dad.'.$key.'.cnf_commission.gt']          = 'Must > 0';

                $this->messages['dad.'.$key.'.vat.numeric']          = 'Must Number';
                $this->messages['dad.'.$key.'.vat.gt']          = 'Must > 0';

                $this->messages['dad.'.$key.'.part_delivery_charge.numeric']          = 'Must Number';
                $this->messages['dad.'.$key.'.part_delivery_charge.gt']          = 'Must > 0';

            }
        }
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
