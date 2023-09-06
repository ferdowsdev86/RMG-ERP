<?php

namespace App\Http\Requests\ProductionTracking;

class DailyLineTargetSetupRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "unit_id" => "required|integer|exists:hr_unit,hr_unit_id",
            "target_qty" => "required|numeric|min:1",
             "hour" => "required|numeric|min:1",
            "floor_id" => "required|integer|exists:hr_floor,hr_floor_id",
            "line_id" => "required|integer|exists:hr_line,hr_line_id",
            "production_date" => "required|date_format:Y-m-d",
            "act_hour" => "required",
            "act_worker" => "required",
            // "line_Style_smv" => "required",

//            "style_info_details" => "required|array",
//            "style_info_details.*.style_id" => "required|integer|exists:mr_style,stl_id",
//            "style_info_details.*.order_id" => "required|integer|exists:mr_order_entry,order_id",
//            "style_info_details.*.po_id" => "required|integer|exists:mr_purchase_order,po_id",
//            "style_info_details.*.color_id" => "required|integer|exists:mr_material_color,clr_id",
        ];
   }

    public function updateRules(): array
    {
        return $this->createRules();
    }

    public function messages()
    {
        return [
//            "style_info_details.*.style_id.required" => "The Styles field is required.",
//            "style_info_details.*.style_id.integer" => "The Styles must be an integer.",
//            "style_info_details.*.style_id.exists" => "The selected Styles is invalid.",
//
//            "style_info_details.*.order_id.required" => "The Orders field is required.",
//            "style_info_details.*.order_id.integer" => "The Orders must be an integer.",
//            "style_info_details.*.order_id.exists" => "The selected Orders is invalid.",
//
//            "style_info_details.*.po_id.required" => "The PO field is required.",
//            "style_info_details.*.po_id.integer" => "The PO must be an integer.",
//            "style_info_details.*.po_id.exists" => "The selected PO is invalid.",
//
//            "style_info_details.*.color_id.required" => "The Colors field is required.",
//            "style_info_details.*.color_id.integer" => "The Colors must be an integer.",
//            "style_info_details.*.color_id.exists" => "The selected Colors is invalid.",
        ];
    }
}
