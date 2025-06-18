<?php

namespace App\Http\Requests\Transport;

use Illuminate\Validation\Rule;
use App\Http\Requests\CustomFormRequest;

class TransportVehicleRequest extends CustomFormRequest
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
            'driver_name' => 'nullable',
            'driver_mobile_no' => 'nullable',
            'vehicle_no' => ['required',Rule::unique('mysql_transport.mbm_transport.tr_vehicles', 'vehicle_no')->using(function () {
                return 'mysql_transport';
            })],
            'type' => 'required',
            'supplier_id' => 'required',
            'payable_account_id' => 'required',
            'vehicle_type' => 'required',
            'fuel_type' => 'required',
            'used_by' => 'nullable',
            'unit_id' => 'nullable',
            'location_id' => 'nullable',
            'rent_amount' => 'nullable'
        ];

        if(request()->id)
        {
            $this->rules['vehicle_no'][1] = Rule::unique('mysql_transport.mbm_transport.tr_vehicles', 'vehicle_no')->ignore(request()->id)->using(function () {
                return 'mysql_transport';
            });
        }
        $this->messages = [
            "type.required" => "The vehicle type is required",
            "supplier_id.required" => "The supplier is required",
            "payable_account_id.required" => "The payable account is required",
        ];
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
