<?php

namespace App\Http\Requests\Merch;

use App\Http\Requests\CustomFormRequest;

class TnaActionUpdateRequest extends CustomFormRequest
{
    protected $rules = [];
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
        $this->rules['status'] = ['required'];

        if(request()->status == 2)
        {
            $this->rules['date_change'] = ['required'];
            $this->rules['comment'] = ['required'];
        }else{
            $this->rules['complete_date'] = ['required'];
            
        }
        if(request()->date_change == 1)
        {
            $this->rules['new_date'] = ['required'];
        }
        return $this->rules;
    }

    public function message()
    {
        return [
            'complete_date.required' => 'The complete date field value is requierd'
        ];
    }
}
