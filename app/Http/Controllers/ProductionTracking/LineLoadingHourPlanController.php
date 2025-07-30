<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use Validator;
use Illuminate\Http\Request;
use App\Imports\FileImportProcess;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Imports\ProductionPlanImporter;
use Maatwebsite\Excel\Facades\Excel;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\ProductionTracking\LineLoadingHourPlan;
use App\Models\ProductionTracking\LineLoadingHourTarget;
use Carbon\Carbon;

class LineLoadingHourPlanController extends Controller
{
    public function index(Request $request)
    {
        $request->merge([
            'month' => $request->input('month', now()->format('Y-m')),
            'unit'  => $request->input('unit', 1),  // Default unit ID, change as needed
            'pattern' => $request->input('pattern', 'extended'),
            'database' => $request->input('database', 'monthly'),
        ]);

        // Get unit list
        $unitList = collect(unit_authorization_by_id())
            ->whereIn('hr_unit_id', [1, 2, 3])
            ->pluck('hr_unit_short_name', 'hr_unit_id');

        return view('production.line-loading.hour-plan', compact('unitList'));
    }

    public function uploadNew(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
            'unit' => 'required',
        ]);

        if ($validator->fails()) {
            $result['message'] = $validator->errors()->first();
            return $result;
        }

        DB::beginTransaction();

        try {
            $fileDates = [];
            $importSheets = Excel::toArray(new ProductionPlanImporter, $request->file('file'));
            $sheet = $importSheets[0];

            // Parse header to extract dates
            foreach ($sheet[0] as $colIndex => $colValue) {
                if ($colIndex < 4) continue;

                if (is_numeric($colValue)) {
                    $UNIX_DATE = ($colValue - 25569) * 86400;
                    $date = gmdate("Y-m-d", $UNIX_DATE);
                } elseif (strtotime($colValue) !== false) {
                    $date = date("Y-m-d", strtotime($colValue));
                } else {
                    continue;
                }

                $fileDates[$colIndex] = $date;
            }

            // Process data rows
            foreach (array_slice($sheet, 1) as $row) {
                if (empty($row[0])) continue;

                $lineName = trim($row[0]);
                $lineId   = $row[1] ?? null;
                $oprId    = $row[2] ?? null;
                $manpower = $row[3] ?? 0;

                $details = [];
                foreach ($row as $colIndex => $value) {
                    if ($colIndex < 4) continue;
                    $date = $fileDates[$colIndex] ?? null;
                    if (!$date || $value === null || $value === '') continue;

                    $details[] = [
                        'plan_date'   => $date,
                        'target_hour' => $value,
                    ];
                }

                if (empty($details)) continue;

                $firstDate = $details[0]['plan_date'];
                $planMonthYear = Carbon::parse($firstDate)->format('Y-m');

                // Check for existing plan
                $plan = LineLoadingHourPlan::where([
                    'unit_id' => $request->unit,
                    'line_id' => $lineId,
                    'line'    => $lineName,
                    'plan_month_year' => $planMonthYear,
                ])->first();

                // If not exists, create plan
                if (!$plan) {
                    $plan = LineLoadingHourPlan::create([
                        'unit_id' => $request->unit,
                        'line_id' => $lineId,
                        'line'    => $lineName,
                        'plan_month_year' => $planMonthYear,
                        'man_power' => $manpower,
                        'opr_id' => $oprId,
                    ]);
                }

                // Create or update target hour entries
                foreach ($details as $detail) {
                    $targetHour = $detail['target_hour'];
                    $otHour = $targetHour > 8 ? ($targetHour - 8) * $manpower : 0;
                    $workingHour = $manpower * $targetHour;

                    LineLoadingHourTarget::updateOrCreate(
                        [
                            'line_loading_hour_plan_id' => $plan->id,
                            'plan_date' => $detail['plan_date'],
                        ],
                        [
                            'target_hour' => $targetHour,
                            'ot_hour' => $otHour,
                            'working_hour' => $workingHour,
                        ]
                    );
                }
            }

            DB::commit();
            return response()->json([
                'type' => 'success',
                'message' => 'Data imported and updated successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            throw new \App\Exceptions\UserDisplayableException($e->getMessage());
        }
    }
}