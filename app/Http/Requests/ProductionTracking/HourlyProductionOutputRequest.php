<?php

namespace App\Http\Requests\ProductionTracking;

class HourlyProductionOutputRequest extends BaseRequest
{
    public function createRules(): array
    {
        return [
            "daily_production_id" => "required|exists:daily_productions,id",
            "production_date" => "required|date",
            "hr_line_id" => "required|exists:hr_line,hr_line_id",
            "nth_hour" => "required",
            "prod_qty" => "required"
        ];
   }

    public function updateRules(): array
    {
        return $this->createRules();
    }

    public function messages()
    {
        return [
            "daily_production_id.required" => "Please select the daily production id.",
            "production_date.required" => "Please provide the production date",
            "nth_hour.required" => "Please enter the hour value",
            "prod_qty.required" => "Please give output quantity number",
        ];
    }
}
