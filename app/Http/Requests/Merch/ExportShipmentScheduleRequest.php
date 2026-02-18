<?php

namespace App\Http\Requests\Merch;

use App\Http\Requests\CustomFormRequest;

class ExportShipmentScheduleRequest extends CustomFormRequest
{

    protected $rules = [];
    protected $messages = [];

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if(request()->has('po_data'))
        {
            $checkedData = collect(request()->po_data)->where('checked', '1')->all();
            foreach (request()->po_data as $key => $value) {
                if(!empty($value['checked']) && in_array($value['checked'], [1, '1', true, 'true'], true))
                {
                    // $this->rules["po_data.$key.carton_qty"] = ['required','numeric','gt:0'];
                    // $this->rules["po_data.$key.carton_size"] = ['required'];
                    $this->rules["po_data.$key.comments"] = ['required'];
                    // $this->rules["po_data.$key.lc_contract_no"] = ['required'];

                    $this->messages['po_data.'.$key.'.carton_qty.required']          = 'Carton Qty of Order: '.$value['order_no'].' is Required';
                    $this->messages['po_data.'.$key.'.carton_qty.numeric']          = 'Must numeric value';
                    $this->messages['po_data.'.$key.'.carton_qty.gt']          = 'Must greater than 0';
                    $this->messages['po_data.'.$key.'.carton_size.required']          = 'Carton Size of Order: '.$value['order_no'].' is Required';
                    $this->messages['po_data.'.$key.'.comments.required']          = 'Comments of Order: '.$value['order_no'].' is Required';
                    $this->messages['po_data.'.$key.'.lc_contract_no.required']          = 'Sale Contact No of Order: '.$value['order_no'].' is Required';
                }
            }
        }
        return $this->rules;
    }

    public function messages()
    {
        return $this->messages;
    }
}
