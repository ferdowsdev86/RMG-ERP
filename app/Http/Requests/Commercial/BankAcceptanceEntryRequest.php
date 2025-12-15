<?php

namespace App\Http\Requests\Commercial;

use App\Http\Requests\CustomFormRequest;

class BankAcceptanceEntryRequest extends CustomFormRequest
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
            'btb_master_id' => 'required',
            'value' => 'required|gt:0',
            'bill_ex_rec_date' => 'nullable',
            'acceptance_date' => 'nullable',
            'negotiation_date' => 'nullable',
            'bl_date' => 'nullable',
            'delivery_date' => 'nullable',
            'bank_bill_no' => 'nullable',
            'discre_date' => 'nullable',
            'discre_acp_date' => 'nullable',
            'days' => 'nullable',
            'actual_due_date' => 'nullable',
            'actual_supplier_due_date' => 'nullable',
            'due_date' => 'nullable',
            'supplier_due_date' => 'nullable',
            'exchange_rate' => 'nullable',
            'acceptance_comm' => 'nullable',
            'acceptance_comm_date' => 'nullable',
            'due_provided_by' => 'nullable',
            'bank_frd_receive' => 'nullable',
            'libor_rate_present' => 'nullable',
            'libor_rate' => 'nullable',
            'mix_period' => 'nullable',
            'bill_ex_drawn_by' => 'nullable'
        ];
    }
}
