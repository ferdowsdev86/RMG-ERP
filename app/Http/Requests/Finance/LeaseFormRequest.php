<?php

namespace App\Http\Requests\Finance;

use App\Http\Requests\CustomFormRequest;

class LeaseFormRequest extends CustomFormRequest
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
            'unit_id' => 'required', 
            'reference_code' => 'required', 
            'da_id' => 'required', 
            'cb_id' => 'required', 
            'opening_date' => 'required|date|date_format:Y-m-d', 
            'maturity_date' => 'required|date|date_format:Y-m-d|after:opening_date', 
            'tenor_days' => 'required|numeric', 
            'total_years' => 'required|numeric', 
            'total_installment' => 'required|numeric', 
            'amount' => 'required|numeric|min:1', 
            'interest_rate' => 'required|numeric|min:0', 
            'interest_amount' => 'required|numeric|min:1',
            'total_installment_amount' => 'required|numeric|min:1',
            'remarks'=>'nullable',
        ];

        $this->messages = [
            "unit_id.required" => "The unit is required",
            "da_id.required" => "The asset account is required",
            "cb_id.required" => "The lease bank account is required",
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
