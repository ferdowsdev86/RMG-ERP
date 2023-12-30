<?php

namespace App\Http\Requests\Transport;

use Illuminate\Validation\Rule;
use App\Http\Requests\CustomFormRequest;

class TransportBillTypeRequest extends CustomFormRequest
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
            'name' => ['required',Rule::unique('mysql_transport.mbm_transport.tr_bill_types', 'name')->using(function () {
                return 'mysql_transport';
            })],
            'ledger_type' => 'required',
            'coa_id' => 'required',
        ];

        if(request()->id)
        {
            $this->rules['name'][1] = Rule::unique('mysql_transport.mbm_transport.tr_bill_types', 'name')->ignore(request()->id)->using(function () {
                return 'mysql_transport';
            });
        }

        $this->messages = [
            "name.required" => "The bill name is required",
            "name.unique" => "The bill name is already used",
            "coa_id.required" => "The account head is required",
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
