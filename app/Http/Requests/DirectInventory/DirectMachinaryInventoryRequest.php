<?php

namespace App\Http\Requests\DirectInventory;

use App\Http\Requests\DirectInventory\BaseRequest;

class DirectMachinaryInventoryRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "category" => "required",
            "challan_no" => "required",
            "receive_date" => "required",
            "grn" => "nullable",
            "hr_unit_id" => "required|exists:hr_unit,hr_unit_id",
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
            "challan_no.required" => "Please enter a challan no.",
            "receive_date.required" => "Please enter a challan no.",
            "hr_unit_id.required" => "Please select an unit",
            "item_name.required" => "Please select an item",
            "uom.required" => "Please select an unit of measurement",
            "quantity.required" => "Please mention quantity",
        ];
    }
}
