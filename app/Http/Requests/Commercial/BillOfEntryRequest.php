<?php

namespace App\Http\Requests\Commercial;

use App\Http\Requests\CustomFormRequest;

class BillOfEntryRequest extends CustomFormRequest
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
            'entry_no' => 'required',
            'entry_date' => 'required|date|date_format:Y-m-d',
        ];
    }
}
