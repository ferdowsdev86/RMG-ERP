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
use App\Models\ProductionTracking\LineLoadingHourPlanEdge;
use App\Models\ProductionTracking\LineLoadingHourTargetEdge;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;

class LineLoadingHourPlanEdgeController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all());
        $request->merge([
            'month' => $request->input('month', now()->format('Y-m')),
            'unit'  => $request->input('unit', 1),
        ]);

        // dd($request->all());

        // Get unit list
        $unitList = collect(unit_authorization_by_id())
            ->whereIn('hr_unit_id', [1, 2, 3])
            ->pluck('hr_unit_short_name', 'hr_unit_id');
        
        // $planData = DB::SELECT("SELECT * FROM `line_loading_hour_plan` WHERE `unit_id` = $request->unit AND `plan_month_year` =  '{$request->month}'");

        $planData = DB::select("
            SELECT 
                llhp.id,
                llhp.unit_id,
                llhp.line_id,
                llhp.line,
                llhp.plan_month_year,
                llhp.created_at,
                llhp.updated_at,
                llhp.man_power,
                llhp.opr_id,
                JSON_ARRAYAGG(
                    JSON_OBJECT(
                        'date', llht.plan_date,
                        'hour_target', llht.target_hour
                    )
                ) AS details
            FROM line_loading_hour_plan_edge AS llhp
            LEFT JOIN line_loading_hour_target_edge AS llht 
                ON llht.line_loading_hour_plan_id = llhp.id
            WHERE llhp.unit_id = ? 
            AND llhp.plan_month_year = ?
            GROUP BY 
                llhp.id, llhp.unit_id, llhp.line_id, llhp.line, 
                llhp.plan_month_year, llhp.created_at, llhp.updated_at, 
                llhp.man_power, llhp.opr_id
        ", [$request->unit, $request->month]);


        // dd($planData);
            
        if ($request->ajax()) {
            return view('production.line-loading.partials.hour-plan-edge-data', compact('planData'))->render();
        }

        return view('production.line-loading.hour-plan-edge', compact('unitList', 'planData'));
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
            
            $today = date('Y-m-d', strtotime('-1 day')); // Today's date minus 1 day
            if(date('D', strtotime('-1 day')) == 'Fri') {
                $today = date('Y-m-d', strtotime('-2 day')); // Today's date minus 2 day
            }

            $currMonYr = date('Y-m');
            $monYr = array_values($fileDates)[0];
            if($monYr) {
                $monYrEx = explode('-', $monYr);
                if(count($monYrEx) > 1){
                    $currMonYr = date('Y-m', strtotime($monYr));
                }
            }

            $checkExistsPlan = DB::table('line_loading_hour_plan_edge')
                ->where('unit_id', $request->unit)
                ->where('plan_month_year', $currMonYr)
                ->exists();

            if (!$checkExistsPlan) {
                $today = date('Y-m-d', strtotime($monYr.'-01'));
            }
            // dd($today);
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
                $plan = LineLoadingHourPlanEdge::where([
                    'unit_id' => $request->unit,
                    'line_id' => $lineId,
                    'line'    => $lineName,
                    'plan_month_year' => $planMonthYear,
                ])->first();

                // If not exists, create plan
                if (!$plan) {
                    $plan = LineLoadingHourPlanEdge::create([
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
                    // Skip if date is before today
                    if ($detail['plan_date'] < $today) {
                        continue;
                    }

                    $targetHour = $detail['target_hour'];
                    $otHour = $targetHour > 8 ? ($targetHour - 8) * $manpower : 0;
                    $workingHour = $manpower * $targetHour;

                    LineLoadingHourTargetEdge::updateOrCreate(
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

    private function generateData(Request $request, $unit, $month)
    {
        $header = ['line' => 'line', 'line_id' => 'line_id', 'opr_id' => 'opr_id', 'man_power'=>'man_power'];

        $startDate = date("Y-m-01", strtotime($month)); // first day of month
        $daysInMonth = date("t", strtotime($month));    // total days in month

        $planDataTable = DB::SELECT("SELECT * FROM `line_loading_hour_plan_edge` WHERE `unit_id` = $request->unit AND `plan_month_year` =  '2025-07'");

        // dd($planDataTable);

        for ($i = 0; $i < $daysInMonth; $i++) {
            $dayColumn = date("j-M", strtotime("+$i days", strtotime($startDate)));
            $header[$dayColumn] = $dayColumn;
        }

        // Sample rows
        $lines = [];

        foreach ($planDataTable as $rowData) {
            $row = [
                'line'      => $rowData->line,
                'line_id'   => $rowData->line_id,
                'opr_id'    => $rowData->opr_id
            ];

            $lines[] = $row;
        }

        // dd($lines);

        return [
            $header,
            ...$lines,
        ];
    }

    public function downloadPlanTemplate(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'unit'  => 'required',
            'month' => 'required|date_format:Y-m',
        ]);

        $unit  = $request->unit;
        $month = $request->month;

        switch ($unit) {
            case 1:
                $unitName = 'MBM';
                break;
            case 2:
                $unitName = 'CEIL';
                break;
            case 3:
                $unitName = 'AQL';
                break;
        }

        $fileName = "{$unitName}_Line_Loading_Hour_Plan_Edge_" . date('F_Y', strtotime($month)) . ".xlsx";
        // dd($fileName);
        $data = $this->generateData($request, $unit, $month);

        // dd($data);

        return (new FastExcel(collect($data)))->withoutHeaders()->download($fileName);
    }
}