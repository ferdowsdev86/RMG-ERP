<?php

namespace App\Http\Requests\Compliance;


use App\Http\Requests\CustomFormRequest;

class MasterFormRequest extends CustomFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "unit" => "required",
            "item" => "required",
            "renewal_date" => "required",
            "expiry_date" => "required",
            'status'=>"required",
        ];
    }
}
