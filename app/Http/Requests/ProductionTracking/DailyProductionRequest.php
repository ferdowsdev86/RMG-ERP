<?php

namespace App\Http\Requests\ProductionTracking;

class DailyProductionRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "style_info_details" => "required|array",
            "style_info_details.*.mr_operation_type_id" => "required",
            "style_info_details.*.status" => "required",
            "style_info_details.*.prod_qty" => "required",
            "style_info_details.*.stl_id" => "required|integer|exists:mr_style,stl_id",
            "style_info_details.*.order_id" => "required|integer|exists:mr_order_entry,order_id",
            "style_info_details.*.po_id" => "required|integer|exists:mr_purchase_order,po_id",
            "style_info_details.*.clr_id" => "required|integer|exists:mr_material_color,clr_id",
        ];
   }

    public function updateRules(): array
    {
        return $this->createRules();
    }

    public function messages()
    {
        return [
            "style_info_details.*.stl_id.required" => "The Styles field is required.",
            "style_info_details.*.stl_id.integer" => "The Styles must be an integer.",
            "style_info_details.*.stl_id.exists" => "The selected Styles is invalid.",

            "style_info_details.*.order_id.required" => "The Orders field is required.",
            "style_info_details.*.order_id.integer" => "The Orders must be an integer.",
            "style_info_details.*.order_id.exists" => "The selected Orders is invalid.",

            "style_info_details.*.po_id.required" => "The PO field is required.",
            "style_info_details.*.po_id.integer" => "The PO must be an integer.",
            "style_info_details.*.po_id.exists" => "The selected PO is invalid.",

            "style_info_details.*.clr_id.required" => "The Colors field is required.",
            "style_info_details.*.clr_id.integer" => "The Colors must be an integer.",
            "style_info_details.*.clr_id.exists" => "The selected Colors is invalid.",

            "style_info_details.*.mr_operation_type_id.required" => "The Operation type is required",
            "style_info_details.*.status.required" => "The status is required",
            "style_info_details.*.prod_qty.required" => "The prod_qty is required",
        ];
    }
}
