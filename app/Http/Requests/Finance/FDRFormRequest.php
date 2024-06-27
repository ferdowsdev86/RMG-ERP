<?php

namespace App\Http\Requests\Finance;

use App\Http\Requests\CustomFormRequest;

class FDRFormRequest extends CustomFormRequest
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
            'db_id' => 'required',
            'cb_id' => 'required',
            'lb_id' => 'nullable',
            'lien_purpose' => 'nullable',
            'opening_date' => 'required|date|date_format:Y-m-d',
            'maturity_date' => 'required|date|date_format:Y-m-d|after:opening_date',
            'tenor_days' => 'required|numeric',
            'amount' => 'required|numeric|min:1',
            'interest_rate' => 'required|numeric|min:0',
            'interest_amount' => 'required|numeric|min:1',
            'per_day_interest' => 'required|numeric|min:0',
            'owner_type' => 'required',
            'fund_source'=>'nullable',
            'bank_ref_no'=>'nullable',
        ];


        $this->messages = [
            "unit_id.required" => "The unit is required",
            "db_id.required" => "The fdr account is required",
            "cb_id.required" => "The bank account is required",
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
