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
            foreach (request()->po_data as $key => $value) {
                if($value['checked'] == '1')
                {
                    $this->rules["po_data.$key.carton_qty"] = ['required','numeric','gt:0'];
                    $this->rules["po_data.$key.carton_size"] = ['required'];
                    $this->rules["po_data.$key.comments"] = ['required'];
                    $this->rules["po_data.$key.lc_contract_no"] = ['required'];

                    $this->messages['po_data.'.$key.'.carton_qty.required']          = 'Carton Qty of Order: '.$value['order_no'].' is Required';
                    $this->messages['po_data.'.$key.'.carton_qty.numeric']          = 'Must numeric value';
                    $this->messages['po_data.'.$key.'.carton_qty.gt']          = 'Must greater than 0';
                    $this->messages['po_data.'.$key.'.carton_size.required']          = 'Carton Size of Order: '.$value['order_no'].' is Required';
                    $this->messages['po_data.'.$key.'.comments.required']          = 'Comments of Order: '.$value['order_no'].' is Required';
                    $this->messages['po_data.'.$key.'.lc_contract_no.required']          = 'Salec Contact No of Order: '.$value['order_no'].' is Required';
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
