<?php

namespace App\Http\Requests\Finance;

use App\Http\Requests\CustomFormRequest;

class LTLFormRequest extends CustomFormRequest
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
            'bank_id' => 'required', 
            'start_date' => 'required|date|date_format:Y-m-d', 
            'end_date' => 'required|date|date_format:Y-m-d', 
            'principal' => 'required', 
            'interest_rate' => 'required', 
            'interest_amount' => 'required|numeric|min:1',
            'total_number_of_quarter' => 'required|numeric', 
            'only_interest_payable_quarter' => 'required|numeric',
            'grace_period' => 'required',
            'adjustment' => 'required',
        ];


        $this->messages = [
            "unit_id.required" => "The unit is required",
            "bank_id.required" => "The bank account is required"
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
