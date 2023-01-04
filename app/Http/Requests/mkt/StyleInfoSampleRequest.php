<?php

namespace App\Http\Requests\mkt;

use Illuminate\Foundation\Http\FormRequest;

class StyleInfoSampleRequest extends FormRequest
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
            'category' => 'required|string',
            'style_number' => 'required|string',
            'original_style_name' => 'required|string',
            'end_customer' => 'required|string',
            'description' => 'required|string',
            'fabric_description' => 'required|string',
            'fabric_price' => 'required|numeric',
            'mill' => 'required|string',
            'fabric_coo' => 'required|string',
            'sam' => 'required|numeric',
            'cm' => 'required|numeric',
            'min_value' => 'required|numeric',
            'fob' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'feature.*' => 'required|string',
        ];
    }
}
