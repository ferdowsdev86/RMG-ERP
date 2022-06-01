<?php

namespace App\Http\Requests\Merch;

use App\Http\Requests\CustomFormRequest;

class TnaTemplateFormRequest extends CustomFormRequest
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
        $rules = [
            'tna_temp_name'   => ['required','unique:mr_tna_template,tna_temp_name'],
            'type'            => ['required'],
            'lead_days'       => ['required','numeric','gt:0'],
            'buyer'           => ['nullable','array'],
        ];

        if(request()->update_id)
        {
            $rules['tna_temp_name'][1] = 'unique:mr_tna_template,tna_temp_name,'.request()->update_id;
        }
        return $rules;
    }

    public function message()
    {
        return [
            'tna_temp_name.requierd' => 'The tna template name field value is requied',
            'tna_temp_name.unique' => 'The tna template name value is already exist. Please try another name',
        ];
    }
}
