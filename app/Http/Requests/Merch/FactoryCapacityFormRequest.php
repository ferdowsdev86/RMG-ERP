<?php

namespace App\Http\Requests\Merch;

use App\Http\Requests\CustomFormRequest;

class FactoryCapacityFormRequest extends CustomFormRequest
{
    protected $rules = [];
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
        $this->rules['hr_unit_id'] = ['required'];
        $this->rules['month'] = ['required'];
        $this->rules['year'] = ['required'];
        $this->rules['cpm'] = ['required'];
        // $this->rules['working_hour'] = ['required'];
        // $this->rules['working_day'] = ['required'];
        // $this->rules['manpower'] = ['required'];
        // $this->rules['effecienty'] = ['required'];
        // $this->rules['avg_smv'] = ['required'];

        return $this->rules;
    }

    public function messages()
    {
        return [
            'hr_unit_id.required' => 'The unit field value is requierd',
            // 'effecienty.required' => 'The effeciency field value is requierd',
            // 'avg_smv.required' => 'The smv field value is requierd',
        ];
    }
}
