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
            'cm_imp_data_entry_id' => 'required|array', 
            'bill_ex_rec_date' => 'required', 
            'acceptance_date' => 'required', 
            'negotiation_date' => 'required', 
            'bank_bill_no' => 'required', 
            'discre_date' => 'required', 
            'discre_acp_date' => 'required', 
            'days' => 'required', 
            'due_date' => 'required', 
            'exchange_rate' => 'required', 
            'acceptance_comm' => 'required', 
            'due_provided_by' => 'required',
            'supplier_due_date' => 'required',
            'bank_frd_receive' => 'required',
            'libor_rate_present' => 'required',
            'libor_rate' => 'required',
            'mix_period' => 'required',
            'bill_ex_drawn_by' => 'required'
        ];
    }
}
