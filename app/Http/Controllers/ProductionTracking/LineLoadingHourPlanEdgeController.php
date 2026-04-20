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
use App\Exports\ArraySheetExport;
use App\Exports\MultiArraySheetsExport;

class LineLoadingHourPlanEdgeController extends Controller
{
    public function index(Request $request)
    {
        // dd($request->all());
        $request->merge([
            'month' => $request->input('month', now()->format('Y-m')),
            'unit'  => $request->input('unit', 1),
            'shift' => $request->input('shift', 'day'), // default day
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
                llhp.night_man_power,
                llhp.opr_id,
                hl.serial,
                JSON_ARRAYAGG(
                    JSON_OBJECT(
                        'date', llht.plan_date,
                        'hour_target', llht.target_hour,
                        'efficiency', llht.plan_efficiency,
                        'night_hour_target', llht.night_target_hour,
                        'night_efficiency', llht.night_plan_efficiency
                    )
                ) AS details
            FROM line_loading_hour_plan_edge AS llhp
            LEFT JOIN hr_line AS hl 
                ON hl.hr_line_id = llhp.line_id
            LEFT JOIN line_loading_hour_target_edge AS llht 
                ON llht.line_loading_hour_plan_id = llhp.id
            WHERE llhp.unit_id = ? 
            AND llhp.plan_month_year = ?
            GROUP BY 
                llhp.id, llhp.unit_id, llhp.line_id, llhp.line, 
                llhp.plan_month_year, llhp.created_at, llhp.updated_at, 
                llhp.man_power, llhp.opr_id, llhp.night_man_power, hl.serial

            ORDER BY hl.serial ASC
        ", [$request->unit, $request->month]);
            
        if ($request->ajax()) {
            return view('production.line-loading.partials.hour-plan-edge-data', [
                'planData' => $planData,
                'shift'    => $request->shift
            ])->render();
        }

        return view('production.line-loading.hour-plan-edge', [
            'unitList' => $unitList,
            'planData' => $planData,
            'shift'    => $request->shift
        ]);
    }

    // public function uploadNew(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'file' => 'required|mimes:xlsx,xls',
    //         'unit' => 'required',
    //         'type' => 'required',
    //     ]);

    //     if ($validator->fails()) {
    //         return ['type' => 'error', 'message' => $validator->errors()->first()];
    //     }

    //     DB::beginTransaction();
    //     // dd($request->all());
    //     try {
    //         $importSheets = Excel::toArray(new ProductionPlanImporter, $request->file('file'));
    //         $sheet = $importSheets[0];
    //         $sheet1 = $importSheets[1];

    //         dd($sheet1);

    //         $startCol = $request->type === 'hour' ? 4 : 3;
    //         $fileDates = [];

    //         // Parse header row for dates
    //         foreach ($sheet[0] as $colIndex => $colValue) {
    //             if ($colIndex < $startCol) continue;

    //             if (is_numeric($colValue)) {
    //                 $UNIX_DATE = ($colValue - 25569) * 86400;
    //                 $date      = gmdate("Y-m-d", $UNIX_DATE);
    //             } elseif (strtotime($colValue) !== false) {
    //                 $date = date("Y-m-d", strtotime($colValue));
    //             } else {
    //                 continue;
    //             }

    //             $fileDates[$colIndex] = $date;
    //         }

    //         // Today cutoff (yesterday, except Friday → go back 2 days)
    //         $today = date('Y-m-d', strtotime('-1 day'));
    //         if (date('D', strtotime('-1 day')) == 'Fri') {
    //             $today = date('Y-m-d', strtotime('-2 day'));
    //         }

    //         $monYr     = array_values($fileDates)[0] ?? null;
    //         $currMonYr = $monYr ? date('Y-m', strtotime($monYr)) : date('Y-m');

    //         // If first time inserting for this month → start from 1st of month
    //         $queryExistsPlan = DB::table('line_loading_hour_plan_edge')
    //             ->where('unit_id', $request->unit)
    //             ->where('plan_month_year', $currMonYr);
    //         if($request->type == 'hour') {
    //             $queryExistsPlan->where('hour_status', 1);
    //         } else {
    //             $queryExistsPlan->where('eff_status', 1);
    //         }
    //         $checkExistsPlan = $queryExistsPlan->exists();
    //         // dd($checkExistsPlan);
    //         if (!$checkExistsPlan && $monYr) {
    //             $today = date('Y-m-d', strtotime($monYr . '-01'));
    //         }
    //         // dd($today, $sheet);
    //         // Process rows
    //         foreach (array_slice($sheet, 1) as $row) {
    //             if (empty($row[0])) continue;

    //             $lineName = trim($row[0]);
    //             $lineId   = $row[1] ?? null;
    //             $oprId    = $row[2] ?? null;
    //             $manpower = $request->type === 'hour' ? ($row[3] ?? null) : null;

    //             $details = [];
    //             foreach ($row as $colIndex => $value) {
    //                 if ($colIndex < $startCol) continue;

    //                 $date = $fileDates[$colIndex] ?? null;
    //                 if (!$date || $value === null || $value === '') continue;

    //                 $details[] = $request->type === 'hour'
    //                     ? ['plan_date' => $date, 'target_hour' => $value]
    //                     : ['plan_date' => $date, 'plan_efficiency' => $value];
    //             }

    //             if (empty($details)) continue;

    //             $firstDate = $details[0]['plan_date'];
    //             $planMonthYear = Carbon::parse($firstDate)->format('Y-m');
    //             // Create or update master plan
    //             $plan = LineLoadingHourPlanEdge::firstOrCreate(
    //                 [
    //                     'unit_id'         => $request->unit,
    //                     'line_id'         => $lineId,
    //                     'line'            => $lineName,
    //                     'plan_month_year' => $planMonthYear,
    //                 ]
    //             );

    //             // Update logic
    //             $updateData = ['opr_id' => $oprId];

    //             // Only update man_power if file is type 'hour' and manpower is provided
    //             if ($request->type === 'hour') {
    //                 $updateData['man_power'] = $manpower;
    //                 $updateData['hour_status'] = 1;
    //             } else {
    //                 $updateData['eff_status'] = 1;
    //             }

    //             // Perform the update
    //             $plan->update($updateData);

    //             // Process details (child rows)
    //             foreach ($details as $detail) {
    //                 if ($detail['plan_date'] < $today) continue;

    //                 $where = [
    //                     'line_loading_hour_plan_id' => $plan->id,
    //                     'plan_date'=> $detail['plan_date'],
    //                 ];

    //                 if ($request->type == 'hour') {
    //                     $targetHour  = $detail['target_hour'];
    //                     $otHour      = $targetHour > 8 ? ($targetHour - 8) * $manpower : 0;
    //                     $workingHour = $manpower * $targetHour;

    //                     $update = [
    //                         'target_hour'  => $targetHour,
    //                         'ot_hour'      => $otHour,
    //                         'working_hour' => $workingHour,
    //                     ];
    //                 } else {
    //                     $update = [
    //                         'plan_efficiency' => $detail['plan_efficiency'],
    //                     ];
    //                 }

    //                 LineLoadingHourTargetEdge::updateOrCreate($where, $update);
    //             }
    //         }

    //         DB::commit();
    //         return response()->json([
    //             'type'    => 'success',
    //             'message' => 'Data imported and updated successfully',
    //         ]);

    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         throw new \App\Exceptions\UserDisplayableException($e->getMessage());
    //     }
    // }

    private function processSheet(array $sheet, Request $request, string $shiftType = 'day')
    {
        if (empty($sheet)) return;

        // dd($sheet);

        $startCol = $request->type === 'hour' ? 4 : 3;
        $fileDates = [];

        // Parse header row for dates
        foreach ($sheet[0] as $colIndex => $colValue) {
            if ($colIndex < $startCol) continue;

            if (is_numeric($colValue)) {
                $UNIX_DATE = ($colValue - 25569) * 86400;
                $date      = gmdate("Y-m-d", $UNIX_DATE);
            } elseif (strtotime($colValue) !== false) {
                $date = date("Y-m-d", strtotime($colValue));
            } else {
                continue;
            }

            $fileDates[$colIndex] = $date;
        }

        // Today cutoff
        $today = date('Y-m-d', strtotime('-1 day'));
        if (date('D', strtotime('-1 day')) == 'Fri') {
            $today = date('Y-m-d', strtotime('-2 day'));
        }

        $monYr     = array_values($fileDates)[0] ?? null;
        $currMonYr = $monYr ? date('Y-m', strtotime($monYr)) : date('Y-m');

        // Check existing plan
        $queryExistsPlan = DB::table('line_loading_hour_plan_edge')
            ->where('unit_id', $request->unit)
            ->where('plan_month_year', $currMonYr);
        if($request->type == 'hour') {
            if($shiftType == 'day') {
                $queryExistsPlan->where('hour_status', 1);
            }else{
                $queryExistsPlan->where('hour_night_status', 1);
            }
        } else {
            if($shiftType == 'day') {
                $queryExistsPlan->where('eff_status', 1);
            }else{
                $queryExistsPlan->where('eff_night_status', 1);
            }
        }
        $checkExistsPlan = $queryExistsPlan->exists();

        if (!$checkExistsPlan && $monYr) {
            $today = date('Y-m-d', strtotime($monYr . '-01'));
        }

        // Process rows
        foreach (array_slice($sheet, 1) as $row) {
            if (empty($row[0])) continue;

            $lineName = trim($row[0]);
            $lineId   = $row[1] ?? null;
            $oprId    = $row[2] ?? null;
            $manpower = $request->type === 'hour' ? ($row[3] ?? null) : null;

            $details = [];
            foreach ($row as $colIndex => $value) {
                if ($colIndex < $startCol) continue;

                $date = $fileDates[$colIndex] ?? null;
                if (!$date || $value === null || $value === '') continue;

                // $details[] = $request->type === 'hour'
                //     ? ['plan_date' => $date, 'target_hour' => $value]
                //     : ['plan_date' => $date, 'plan_efficiency' => $value];

                if ($request->type == "hour") {
                    if ($shiftType == "day") {
                        $details[] = [
                            'plan_date' => $date,
                            'target_hour' => $value,
                        ];
                    } else {
                        $details[] = [
                            'plan_date' => $date,
                            'night_target_hour' => $value,
                        ];
                    }
                } else {
                    $details[] = [
                        'plan_date' => $date,
                        'plan_efficiency' => $value,
                    ];
                }

            }

            // dd($details);

            if (empty($details)) continue;

            $firstDate = $details[0]['plan_date'];
            $planMonthYear = Carbon::parse($firstDate)->format('Y-m');

            // Create or update master plan
            $plan = LineLoadingHourPlanEdge::firstOrCreate(
                [
                    'unit_id'         => $request->unit,
                    'line_id'         => $lineId,
                    'line'            => $lineName,
                    'plan_month_year' => $planMonthYear,
                ]
            );

            // Update master
            $updateData = ['opr_id' => $oprId];
            if ($request->type === 'hour') {
                if($shiftType === 'day') {
                    $updateData['man_power'] = $manpower;
                    $updateData['hour_status'] = 1;
                }else {
                    $updateData['night_man_power'] = $manpower;
                    $updateData['hour_night_status'] = 1;
                }
                
            } else {
                if($shiftType === 'day') {
                    $updateData['eff_status'] = 1;
                }else {
                    $updateData['eff_night_status'] = 1;
                }
            }
            $plan->update($updateData);

            // Insert/update details
            foreach ($details as $detail) {
                if ($detail['plan_date'] < $today) continue;

                $where = [
                    'line_loading_hour_plan_id' => $plan->id,
                    'plan_date' => $detail['plan_date'],
                ];

                if ($request->type == 'hour') {
                    // Map to day or night fields
                    if ($shiftType === 'day') {
                        $targetHour  = $detail['target_hour'];
                        $otHour      = $targetHour > 8 ? ($targetHour - 8) * $manpower : 0;
                        $workingHour = $manpower * $targetHour;

                        $update = [
                            'target_hour'  => $targetHour,
                            'ot_hour'      => $otHour,
                            'working_hour' => $workingHour,
                        ];
                    } else { // night
                        $nightTargetHour  = $detail['night_target_hour'];
                        $nightOtHour      = $nightTargetHour > 8 ? ($nightTargetHour - 8) * $manpower : 0;
                        $nightWorkingHour = $manpower * $nightTargetHour;

                        $update = [
                            'night_target_hour'  => $nightTargetHour,
                            'night_ot_hour'      => $nightOtHour,
                            'night_working_hour' => $nightWorkingHour,
                        ];
                    }
                } else {
                    // efficiency
                    if ($shiftType === 'day') {
                        $update = [
                            'plan_efficiency' => $detail['plan_efficiency'],
                        ];
                    } else {
                        $update = [
                            'night_plan_efficiency' => $detail['plan_efficiency'],
                        ];
                    }
                }

                LineLoadingHourTargetEdge::updateOrCreate($where, $update);
            }
        }
    }

    public function uploadNew(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
            'unit' => 'required',
            'type' => 'required',
        ]);

        if ($validator->fails()) {
            return ['type' => 'error', 'message' => $validator->errors()->first()];
        }

        DB::beginTransaction();

        try {
            $importSheets = Excel::toArray(new ProductionPlanImporter, $request->file('file'));
            $sheetDay   = $importSheets[0] ?? [];
            $sheetNight = $importSheets[1] ?? [];

            // process both sheets
            $this->processSheet($sheetDay, $request, 'day');
            $this->processSheet($sheetNight, $request, 'night');
            

            DB::commit();

            return response()->json([
                'type'    => 'success',
                'message' => 'Day & Night data imported and updated successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            throw new \App\Exceptions\UserDisplayableException($e->getMessage());
        }
    }

    private function generateData(Request $request, $unit, $month, $type)
    {
        // dd($request->all());

        $header = [
            'line'      => 'line',
            'line_id'   => 'line_id',
            'opr_id'    => 'opr_id',
            'man_power' => 'man_power'
        ];

        if ($request->type === "efficiency") {
            $header = [
                'line'      => 'line',
                'line_id'   => 'line_id',
                'opr_id'    => 'opr_id',
            ];
        }
        
        $startDate   = date("Y-m-01", strtotime($month)); // first day of month
        $daysInMonth = date("t", strtotime($month));     // total days in month

        // Build query based on type
        // $planDataTable = DB::SELECT("SELECT * FROM `line_loading_hour_plan_edge` WHERE `unit_id` = $request->unit AND `plan_month_year` =  '2025-07'");

        $planDataTable = DB::table('line_loading_hour_plan_edge as p')
            ->join('hr_line as l', 'l.hr_line_id', '=', 'p.line_id')
            ->where('p.unit_id', $request->unit)
            ->where('p.plan_month_year', '2025-07')
            ->select(
                'p.*',
                'l.serial'
            )
            ->orderBy('l.serial', 'asc')
            ->get();

        // dd($request->type);

        if ($request->type === "efficiency") {
            // dd("hi");
            // $planDataTable = DB::SELECT("SELECT * FROM `line_loading_hour_plan_edge` WHERE `unit_id` = $request->unit AND `plan_month_year` =  '2025-07' AND `opr_id` = 2");

            $planDataTable = DB::table('line_loading_hour_plan_edge as p')
                ->join('hr_line as l', 'l.hr_line_id', '=', 'p.line_id')
                ->where('p.unit_id', $request->unit)
                ->where('p.plan_month_year', '2025-07')
                ->where('p.opr_id', 2)
                ->select(
                    'p.*',
                    'l.serial'
                )
                ->orderBy('l.serial', 'asc')
                ->get();
        }

        // Add days to header
        for ($i = 0; $i < $daysInMonth; $i++) {
            $dayColumn = date("j-M", strtotime("+$i days", strtotime($startDate)));
            $header[$dayColumn] = $dayColumn;
        }

        // Sample rows
        $lines = [];

        foreach ($planDataTable as $rowData) {
            $row = [
                'line'    => $rowData->line,
                'line_id' => $rowData->line_id,
                'opr_id'  => $rowData->opr_id
            ];
            $lines[] = $row;
        }

        // dd($lines);

        return [
            $header,
            ...$lines,
        ];

    }

    // public function downloadPlanTemplate(Request $request)
    // {
    //     // dd($request->all());
    //     $validator = Validator::make($request->all(), [
    //         'unit' => 'required',
    //         'month' => 'required|date_format:Y-m',
    //         'type' => 'required',
    //     ]);
        
    //     if ($validator->fails()) {
    //         return ['type' => 'error', 'message' => $validator->errors()->first()];
    //     }
    //     $unit  = $request->unit;
    //     $month = $request->month;
    //     $type = $request->type;

    //     switch ($unit) {
    //         case 1:
    //             $unitName = 'MBM';
    //             break;
    //         case 2:
    //             $unitName = 'CEIL';
    //             break;
    //         case 3:
    //             $unitName = 'AQL';
    //             break;
    //     }

    //     $fileName = "{$unitName}_Line_Loading_{$type}_Plan_Edge_" . date('F_Y', strtotime($month)) . ".xlsx";
    //     // dd($fileName);
    //     $data = $this->generateData($request, $unit, $month, $type);

    //     // dd($data);

    //     return (new FastExcel(collect($data)))->withoutHeaders()->download($fileName);
    // }

    public function downloadPlanTemplate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit'  => 'required',
            'month' => 'required|date_format:Y-m',
            'type'  => 'required',
        ]);

        if ($validator->fails()) {
            return ['type' => 'error', 'message' => $validator->errors()->first()];
        }

        $unit  = $request->unit;
        $month = $request->month;
        $type  = $request->type;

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

        // Generate data (same call for both cases)
        $data = $this->generateData($request, $unit, $month, $type);

        // Build filename dynamically
        $planType = $type === 'hour' ? 'Hour' : 'Efficiency';
        $fileName = "{$unitName}_Line_Loading_{$planType}_Plan_Edge_" . date('F_Y', strtotime($month)) . ".xlsx";

        // Two-sheet workbook: Day & Night
        return Excel::download(
            new MultiArraySheetsExport([
                'Day'   => $data,
                'Night' => $data,
            ]),
            $fileName
        );
    }
}