<?php

namespace App\Http\Requests\mkt;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
class StyleInfoSampleUpdateRequest extends FormRequest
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
    public function rules(Request $request)
    {
        $rules = [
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
            'feature.*' => 'required|string',
        ];
        isset($request->image) ? $rules['image'] = 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048' : null;
        return $rules;
    }

    /**
     * @param Validator $validator
     */
    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'message' => 'Invalid data send.',
            'details' => $validator->errors()->messages(),
        ], 422);

        throw new HttpResponseException($response);
    }
}
