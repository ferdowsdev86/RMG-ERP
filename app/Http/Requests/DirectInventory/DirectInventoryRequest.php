<?php

namespace App\Http\Requests\DirectInventory;

use App\Http\Requests\DirectInventory\BaseRequest;

class DirectInventoryRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "category" => "required",
            "hr_unit_id" => "nullable|exists:hr_unit,hr_unit_id",
            "mr_buyer_id" => "nullable|exists:mr_buyer,b_id",
            "mr_supplier_id" => "nullable",
            "cm_file_id" => "nullable",
            "item_name" => "required",
            "mr_item_description" => "nullable",
            "art_name" => "nullable",
            "mr_style_no" => "required",
            "clr_name" => "nullable",
            "mr_order_no" => "nullable",
            "mr_po_no" => "nullable",
            "width" => "nullable",
            "size" => "nullable",
            "uom" => "required",
            "quantity" => "required",
            "unit_price" => "required",
            "value" => "nullable",
            "remarks" => "nullable",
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
            "unit_price.required" => "Please mention unit price",
        ];
    }
}
