<?php

namespace App\Http\Requests\Production\Finance;

use Illuminate\Validation\Rule;

class ProductionStateJournalFormRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "unit_id" => "required|integer|exists:hr_unit,hr_unit_id",
            // "opr_id" => "required|numeric|min:1",
            "production_date" => "required|date_format:Y-m-d"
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
           "production_date" => "Please select a date."
        ];
    }
}
