<?php

namespace App\Http\Requests\DirectInventory;

use App\Http\Requests\DirectInventory\BaseRequest;

class DirectInventoryRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "category" => "required|in:fabrics,accessories",
            "challan_no" => "required",
            "hr_unit_id" => "required|exists:hr_unit,hr_unit_id",
            "mr_buyer_id" => "required|exists:mr_buyer,b_id",
            "mr_supplier_id" => "nullable",
            "cm_file_id" => "nullable",
            "item_name" => "required",
            "mr_item_description" => "nullable",
            "art_name" => "required_if:category,fabrics",
            "mr_style_no" => "required",
            "clr_name" => "nullable",
            "mr_order_no" => "nullable",
            "mr_po_no" => "nullable",
            "width" => "nullable",
            "size" => "nullable",
            "uom" => "required",
            "quantity" => "required",
            "unit_price" => "nullable",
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
            "category.in" => "Category can either be Fabrics or accessories",
            "challan_no.required" => "Please enter a challan no.",
            "hr_unit_id.required" => "Please select an unit",
            "mr_buyer_id.required" => "Please select a buyer",
            "item_name.required" => "Please select an item",
            "mr_style_no.required" => "Please select a style",
            "uom.required" => "Please select an unit of measurement",
            "quantity.required" => "Please mention quantity",
            "unit_price.required" => "Please mention unit price",
            "value.required" => "Please mention value",
            "art_name.required_if" => "Please select article name",
        ];
    }
}
