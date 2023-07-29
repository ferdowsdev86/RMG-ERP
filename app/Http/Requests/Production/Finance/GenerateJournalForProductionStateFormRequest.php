<?php

namespace App\Http\Requests\Production\Finance;

use Illuminate\Validation\Rule;

class GenerateJournalForProductionStateFormRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "unit_id" => "required|integer|exists:hr_unit,hr_unit_id",
            // "opr_id" => "required|numeric|min:1",
            'operation' => [
                'required',
                Rule::in(['cutting', 'sewing', 'wash', 'finishing', 'packing'])
            ],
            'operation_data' => [
                'required'
            ],
            "production_date" => "required|date_format:Y-m-d",
            // "prod_qty" => "required|numeric|min:1",
            // "cost" => "required"
        ];
   }

    public function updateRules(): array
    {
        return $this->createRules();
    }

    public function messages()
    {
        return [
           "unit_id" => "Please select an unit.",
        //    "opr_id" => "Please select an operation.",
           "production_date" => "Please select a date.",
           "operation" => "Invalid operation",
           "operation_data" => "Invalid operation data"
        //    "prod_qty" => "Production quantity is not mentioned or 0.",
        //    "cost" => "Cost is not mentioned or 0."
        ];
    }
}
