<?php

namespace App\Http\Requests\Transport;

use Illuminate\Validation\Rule;
use App\Http\Requests\CustomFormRequest;

class TransportSupplierRequest extends CustomFormRequest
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
            'name' => 'required',
            'mobile' => ['required',Rule::unique('mysql_transport.mbm_transport.tr_suppliers', 'mobile')->using(function () {
                return 'mysql_transport';
            })],
            'phone' => ['nullable',Rule::unique('mysql_transport.mbm_transport.tr_suppliers', 'phone')->using(function () {
                return 'mysql_transport';
            })],
            'email' => ['nullable','email',Rule::unique('mysql_transport.mbm_transport.tr_suppliers', 'email')->using(function () {
                return 'mysql_transport';
            })],
            'address' => 'nullable',
            'tin_no' => 'nullable',
            'trade_no' => 'nullable',
            'owner_name' => 'nullable',
            'owner_mobile' => 'nullable',
            'owner_nid' => 'nullable',
            'payable_account_id' => 'required'
        ];

        if(request()->id)
        {
            $this->rules['mobile'][1] = Rule::unique('mysql_transport.mbm_transport.tr_suppliers', 'mobile')->ignore(request()->id)->using(function () {
                return 'mysql_transport';
            });
            $this->rules['phone'][1] = Rule::unique('mysql_transport.mbm_transport.tr_suppliers', 'phone')->ignore(request()->id)->using(function () {
                return 'mysql_transport';
            });
            $this->rules['email'][2] = Rule::unique('mysql_transport.mbm_transport.tr_suppliers', 'email')->ignore(request()->id)->using(function () {
                return 'mysql_transport';
            });
        }

        $this->messages = [
            "name.required" => "The name is required",
            "mobile.required" => "The mobile no is required",
            "payable_account_id.required" => "The payable account is required",
            "mobile.unique" => "The mobile no is already used",
            "phone.unique" => "The phone no is already used",
            "email.unique" => "The email no is already used",
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
