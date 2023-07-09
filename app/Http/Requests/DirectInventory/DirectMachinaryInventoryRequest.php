<?php

namespace App\Http\Requests\DirectInventory;

use App\Http\Requests\DirectInventory\BaseRequest;

class DirectMachinaryInventoryRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "category" => "required",
            "hr_unit_id" => "nullable|exists:hr_unit,hr_unit_id",
            "item_name" => "required",
            "item_description" => "nullable",
            "model" => "nullable",
            "type" => "nullable",
            "uom" => "required",
            "quantity" => "required",
            "value" => "nullable",
            "additionals" => "nullable"
        ];
   }

    public function updateRules(): array
    {
        return $this->createRules();
    }

    public function messages()
    {
        return [
            "category.required" => "Please select a category.",
            "hr_unit.required" => "Please select an unit",
            "item_name.required" => "Please select an item",
            "uom.required" => "Please select an unit of measurement",
            "quantity.required" => "Please mention quantity",
            "value.required" => "Please mention the value",
        ];
    }
}
