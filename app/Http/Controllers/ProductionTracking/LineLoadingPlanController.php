<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use Validator;
use Illuminate\Http\Request;
use App\Imports\FileImportProcess;
use Illuminate\Support\Facades\DB;
use App\Imports\Merch\PoFileImport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductionPlanImporter;
use App\Packages\QueryExtra\QueryExtra;
use App\Models\ProductionTracking\LineLoadingPlan;
use App\Models\ProductionTracking\LineLoadingHourPlan;
use App\Models\ProductionTracking\LineLoadingPlanEdge;
use App\Models\ProductionTracking\LineLoadingHourPlanEdge;

class LineLoadingPlanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response| \Illuminate\Contracts\View\Factory| \Illuminate\View\View 
     */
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

        $masterTable = $request->has('database') && $request->database == 'weekly' ? 'line_loading_plan_edge' : 'line_loading_plan';
        $slaveTable = $request->has('database') && $request->database == 'weekly' ? 'line_loading_target_edge' : 'line_loading_target';
        // Base query for line loading plan
        $planData = DB::table("$masterTable as p")
            ->select(
                'p.plan_month_year',
                DB::raw("
                    CASE p.unit_id 
                        WHEN 1 THEN 'MBM' 
                        WHEN 2 THEN 'CEIL' 
                        WHEN 3 THEN 'AQL' 
                        ELSE p.unit_id 
                    END as unit
                "),
                't.plan_date',
                't.plan_target',
                'p.line',
                'p.order_no',
                'p.style_no',
                'p.po_no',
                'p.color_name'
            )
            ->leftJoin("$slaveTable as t", 't.line_loading_id', '=', 'p.id')

            // Apply filters using traditional closures
            ->when($request->has('month') && !is_null($request->month), function ($query) use ($request) {
                $query->where('p.plan_month_year', $request->input('month'));
            })
            ->when($request->has('unit') && !is_null($request->unit), function ($query) use ($request) {
                $query->where('p.unit_id', $request->input('unit'));
            })
            ->when($request->has('style') && !is_null($request->style), function ($query) use ($request) {
                $query->where('p.style_no', $request->input('style'));
            })
            ->when($request->has('order') && !is_null($request->order), function ($query) use ($request) {
                $query->where('p.order_no', $request->input('order'));
            })
            ->when($request->has('po') && !is_null($request->po), function ($query) use ($request) {
                $query->where('p.po_no', $request->input('po'));
            })
            ->when($request->has('color') && !is_null($request->color), function ($query) use ($request) {
                $query->where('p.color_name', $request->input('color'));
            });

            $uniqueDates = [];
            $extendedPlan = (object)[]; 

            if ($request->pattern === 'extended') {

                if (!$request->has('month') || is_null($request->month)) {
                    throw new UserDisplayableException("In case of Extended pattern both month and unit information requred.");
                }

                if (!$request->has('unit') || is_null($request->unit)) {
                    throw new UserDisplayableException("In case of Extended pattern both month and unit information requred.");
                }

                $planData = $planData->get();
        
                // Get unique dates as columns
                $uniqueDates = $planData->pluck('plan_date')->unique()->sort()->values() ?? [];
                $uniqueDates = null_clean_array($uniqueDates->toArray());
        
                // Group data by Line and PO
                $groupedData = $planData->groupBy(['line', 'po_no']);
        
                // Prepare extended plan
                $extendedPlan = [];
        
                foreach ($groupedData as $line => $poGroups) {
                    foreach ($poGroups as $po => $records) {
                        $first = $records->first();
        
                        $row = [
                            'line'     => $line,
                            'order_no' => $first->order_no,
                            'style_no' => $first->style_no,
                            'po_no'    => $po,
                            'color'    => $first->color_name,
                        ];
        
                        // Add target for each unique date
                        foreach ($uniqueDates as $date) {
                            $target = $records->firstWhere('plan_date', $date);
                            $row[$date] = $target ? $target->plan_target : 0;
                        }
        
                        $extendedPlan[] = $row;
                    }
                }
        
                if ($request->ajax()) {
                    // return response()->json(['data' => $extendedPlan, 'dates' => $uniqueDates], 200);
                    return view('production.line-loading.partials.extended-plan', compact('extendedPlan', 'uniqueDates'))->render();
                }
            }
        


            if (!$request->has('pattern') || $request->pattern == 'simple') {
                $planData = $planData->paginate(10)
                ->appends($request->query());  // 👈 Keeps filters during pagination
            }
           

        // Check if request is AJAX and return partial view
        if ($request->ajax()) {
            return view('production.line-loading.partials.plan-data', compact('planData'))->render();
        }

        // Default view
        return view('production.line-loading.index', compact('unitList', 'planData', 'extendedPlan', 'uniqueDates'));
    }


    public function upload(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
            'unit' => 'required',
        ]);
        if (isset($validator) && $validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
            }
            return $result;
        }

        DB::beginTransaction();
        try {
            $getLine = collect(line_by_id())->where('hr_line_unit_id', $request->unit)->pluck('hr_line_id','hr_line_name');
            $fileDates = [];
            $values = [];
            $targetHrsDate = [];
            $targetHrs = [];
            $importSheets = Excel::toArray(new ProductionPlanImporter, request()->file('file'));

            foreach ($importSheets as $pkey => $pages) {
                $rowKey = 0;
                $itemFlag = 0;
                $sheetFlag = 0;
                $dates = [];
                if ($pkey == 0) { // contains production quantity plan
                    foreach ($pages as $key => $row) {
                        if($itemFlag == 0) {
                            $row = array_map('trim', $row);
                        }
                        if (!empty(array_intersect(['Line', 'Buyer', 'MBM No.', 'Style', 'Item', 'PO'], $row))) {
                            // dd($row);
                            $rowKey = $key;
                            foreach ($row as $k => $col) {
                                if($col == ''){
                                    $pages[$key][$k] = 'Type';
                                }
                                if(is_numeric($col)){
                                    $UNIX_DATE = (($col - 25569) * 86400);
                                    $date = date("Y-m-d", $UNIX_DATE);
                                    $pages[$key][$k] = $date;
                                    $dates[$k] = $date;
                                }else if(strtotime($col) !== false){
                                    $date = date("Y-m-d", $col);
                                    $dates[$k] = $date;
                                    $pages[$key][$k] = $date;
                                }
                            }
                            $itemFlag = 1;
                            continue;
                        }

                        if($itemFlag == 1) {
                            $sheetHead = $pages[$rowKey];
                            $headFlag = 0;
                            $poKey = array_search('PO', $sheetHead);
                            $poIdKey = array_search('PO code', $sheetHead);
                            $lineKey = array_search('Line', $sheetHead);
                            $byrKey = array_search('Buyer', $sheetHead);
                            $ordKey = array_search('MBM No.', $sheetHead);
                            $stlKey = array_search('Style', $sheetHead);
                            $clrKey = array_search('Color', $sheetHead);
                            $statusKey = array_search('Status', $sheetHead);
                            $pQtyKey = array_search('Plan Qty', $sheetHead);
                            $aQtyKey = array_search('Allocated Qty', $sheetHead);
                            $dateKey = array_search('Input Date', $sheetHead);
                            $sewStartKey = array_search('Sew Start', $sheetHead);
                            $sewEndKey = array_search('Sew End', $sheetHead);
                            $manKey = array_search('Manpower', $sheetHead);
                            $planEffKey = array_search('Plan Eff %', $sheetHead);
                            $cmKey = array_search('CM/Pc', $sheetHead);
                            $totalCmKey = array_search('Total CM', $sheetHead);

                            /*if ($poIdKey == false) {
                                $msg = 'PO code';
                                $headFlag = 1;
                            }*/
                            if ($poKey === false) {
                                $msg = 'PO';
                                $headFlag = 1;
                            }
                            if ($lineKey === false) {
                                $msg = 'Line';
                                $headFlag = 1;
                            }
                            if ($byrKey == false) {
                                $msg = 'Buyer';
                                $headFlag = 1;
                            }
                            if ($ordKey == false) {
                                $msg = 'Order';
                                $headFlag = 1;
                            }
                            if ($stlKey == false) {
                                $msg = 'Style';
                                $headFlag = 1;
                            }
                            if ($clrKey == false) {
                                $msg = 'Color';
                                $headFlag = 1;
                            }
                            if ($pQtyKey == false) {
                                $msg = 'Plan Qty';
                                $headFlag = 1;
                            }
                            if ($aQtyKey == false) {
                                $msg = 'Allocated Qty';
                                $headFlag = 1;
                            }
                            if ($dateKey == false) {
                                $msg = 'Input Date';
                                $headFlag = 1;
                            }
                            if ($statusKey == false) {
                                $msg = 'Status Date';
                                $headFlag = 1;
                            }
                            if ($sewStartKey == false) {
                                $msg = 'Sew Start';
                                $headFlag = 1;
                            }
                            if ($sewEndKey == false) {
                                $msg = 'Sew End';
                                $headFlag = 1;
                            }
                            if ($manKey == false) {
                                $msg = 'Manpower';
                                $headFlag = 1;
                            }
                            if ($planEffKey == false) {
                                $msg = 'Plan Eff %';
                                $headFlag = 1;
                            }
                            if ($headFlag == 1) {
                                $sheetFlag = 1;
                                $sheetErMes = $msg . ' Headline not found!';
                            }
                            if ($cmKey == false) {
                                $sheetFlag = 1;
                                $sheetErMes = $msg . ' CM/Pc not found!';
                            }
                            if ($totalCmKey == false) {
                                $sheetFlag = 1;
                                $sheetErMes = $msg . ' CM Total not found!';
                            }
                            if ($headFlag == 0) {
                                if($row[$stlKey] != '' && $row[$ordKey] != '' && $row[$dateKey] != ''){
                                    $details = [];
                                    foreach ($dates as $pkey => $dData) {
                                        $target = (int)$row[$pkey]??0;
                                        if(is_numeric($target) && $target > 0){
                                            $fileDates[] = $dData;
                                            $details[] = [
                                                'plan_date' => $dData,
                                                'plan_target' => $target,
                                            ];
                                        }
                                    }
                                    $planMonYear = array_values(array_unique($fileDates))[0]??'';
                                    $planMonYear = $planMonYear != ''?date('Y-m', strtotime($planMonYear)):'';
                                    if($planMonYear == ''){
                                        continue;
                                    }
                                    // dd($planMonYear);
                                    // input date
                                    $input_date = $row[$dateKey];
                                    if(is_numeric($input_date)){
                                        $UNIX_DATE = (($input_date - 25569) * 86400);
                                        $inputDate = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $inputDate = date("Y-m-d", strtotime($input_date));
                                    }
                                    // sewing start date
                                    $sew_in = $row[$sewStartKey]??'';
                                    if(is_numeric($sew_in)){
                                        $UNIX_DATE = (($sew_in - 25569) * 86400);
                                        $sewStDate = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $sewStDate = $sew_in != ''?date("Y-m-d", strtotime($sew_in)):'';
                                    }
                                    // sewing end date
                                    $sew_end = $row[$sewEndKey]??'';
                                    if(is_numeric($sew_end)){
                                        $UNIX_DATE = (($sew_end - 25569) * 86400);
                                        $sewEnDate = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $sewEnDate = $sew_end != ''?date("Y-m-d", strtotime($sew_end)):'';
                                    }
                                    // get Line Id 
                                    $lineName = trim(str_replace('Line ', '', $row[$lineKey]));
                                    if($request->unit == 1){
                                        $lineName = explode('+', $lineName)[0];
                                        if(is_numeric($lineName)){
                                            $lineName = (int)$lineName;
                                        }
                                    }
                                    $lineId = $getLine[$lineName]??'';
                                    if($lineId == ''){
                                        $result['message'] = 'This Line('.$lineName.') Not Found In ERP';
                                        return $result;
                                    }
                                    if($planMonYear == '' ){
                                        $result['message'] = 'Month year not found in updated file, please IT Team';
                                        return $result;
                                    }
                                    $poId = $poIdKey !== false?$row[$poIdKey]??'':'';
                                    $values[] = [
                                        'unit_id' => $request->unit,
                                        'line' => $row[$lineKey]??'',
                                        'plan_month_year' => $planMonYear,
                                        'line_id' => $lineId,
                                        'order_no' => $row[$ordKey]??'',
                                        'style_no' => $row[$stlKey]??'',
                                        'po_no' => $row[$poKey]??'',
                                        'po_id' => $poId,
                                        'color_name' => $row[$clrKey]??'',
                                        'status' => $row[$statusKey]??'',
                                        'allocated_qty' => $row[$aQtyKey]??'',
                                        'input_date' => $inputDate,
                                        'manpower' => $row[$manKey]??'',
                                        'cm' => $row[$cmKey]??0,
                                        'total_cm' => $row[$totalCmKey]??0,
                                        'plan_eff' => $row[$planEffKey]??'',
                                        'sew_start' => $sewStDate,
                                        'sew_end' => $sewEnDate,
                                        'details' => $details
                                    ];
                                }
                            }
                        }
                    }
                } // end of first sheet contains production quantity plan
                

                // dd($values);

                if ($pkey == 1) { // contains production hour plan
                    foreach ($pages as $key => $row) {
                        // if($itemFlag == 0){
                        //     $row = array_map('trim', $row);
                        // }

                        if (!empty(array_intersect(['Line', 'Man Power'], $row))) {
                            // dd($row);
                            $rowKey = $key;
                            foreach ($row as $k => $col) {
                                if($col == ''){
                                    $pages[$key][$k] = 'Type';
                                }
                                if(is_numeric($col)){
                                    $UNIX_DATE = (($col - 25569) * 86400);
                                    $date = date("Y-m-d", $UNIX_DATE);
                                    $pages[$key][$k] = $date;
                                    $dates[$k] = $date;
                                }else if(strtotime($col) !== false){
                                    $date = date("Y-m-d", $col);
                                    $dates[$k] = $date;
                                    $pages[$key][$k] = $date;
                                }
                            }
                            $itemFlag = 1;
                            continue;
                        }

                        if($itemFlag == 1) {
                            $sheetHead = $pages[$rowKey];
                            $headFlag = 0;
                            $lineKey = array_search('Line Name', $sheetHead);
                            $manPowerKey = array_search('Man Power', $sheetHead);

                            if ($lineKey === false) {
                                $msg = 'Line Name';
                                $headFlag = 1;
                            }
                            if ($manPowerKey == false) {
                                $msg = 'Man Power';
                                $headFlag = 2;
                            }

                            if ($headFlag == 0) {
                                if($row[$lineKey] != '' && $row[$manPowerKey] != '') {
                                    $details = [];
                                    foreach ($dates as $pkey => $dData) {
                                        $hour = (int)$row[$pkey]??0;
                                        $manPower = (int)$row[$manPowerKey]??0;
                                        if(is_numeric($hour) && $hour > 0) {
                                            $targetHrsDate[] = $dData;
                                            $details[] = [
                                                'plan_date' => $dData,
                                                'target_hour' => $hour,
                                                'working_hour' => $hour * $manPower,
                                                'ot_hour' => $hour - 8 >= 0 ? ($hour - 8) * $manPower : 0
                                            ];
                                        }
                                    }

                                    $planMonYear = array_values(array_unique($targetHrsDate))[0] ?? '';
                                    $planMonYear = $planMonYear != ''?date('Y-m', strtotime($planMonYear)) : '';

                                    // input date
                                    // get Line Id 
                                    $lineName = trim(str_replace('Line ', '', $row[$lineKey]));
                                    if($request->unit == 1){
                                        $lineName = explode('+', $lineName)[0];
                                        if(is_numeric($lineName)) {
                                            $lineName = (int)$lineName;
                                        }
                                    }
                                    $lineId = $getLine[$lineName] ?? '';
                                    if($lineId == '') {
                                        $result['message'] = 'This Line('.$lineName.') Not Found In ERP';
                                        return $result;
                                    }
                                    if($planMonYear == '' ){
                                        $result['message'] = 'Month year not found in updated file, please contact with IT Team';
                                        return $result;
                                    }
                                    
                                    $targetHrs[] = [
                                        'unit_id' => $request->unit,
                                        'line' => $row[$lineKey] ?? '',
                                        'man_power' => $row[$manPowerKey]??0,
                                        'plan_month_year' => $planMonYear,
                                        'line_id' => $lineId,
                                        'details' => $details
                                    ];
                                }
                            }
                        }
                    } 
                } // end of second sheet contains production hour plan
            }
            
            $targetHrs = [];
            if (count($targetHrs) > 0) {
                // dd($targetHrs);
                $targetHrsDetails = array_column($targetHrs, 'details');

                $targetHrsMonthYearDate = array_values(array_unique($targetHrsDate))[0];
                $targetHrsMonthYear = date('Y-m', strtotime($targetHrsMonthYearDate));

                $targetHrsGetDate = array_unique(array_column($targetHrs, 'input_date'));
                $targetHrsToDate = date('Y-m-d');

                $targetHrsGetPrePlan = DB::table('line_loading_hour_plan')->select('id', 'unit_id', 'line_id')->where('unit_id', $request->unit)->where('plan_month_year', $targetHrsMonthYear)->get();
                $targetHrsGetPrePlanIds = array_column($targetHrsGetPrePlan->toArray(), 'id');

                // delete child info 
                DB::table('line_loading_hour_target')->whereIn('line_loading_hour_plan_id', $targetHrsGetPrePlanIds)->delete();
                
                DB::table('line_loading_hour_plan')->where('unit_id', $request->unit)->where('plan_month_year', $targetHrsMonthYear)->delete();

                $detailsHourPlan = [];
                foreach ($targetHrs as $key => $targetHr) {
                    $hourDetails = $targetHr['details'];
                    unset($targetHr['details']);

                    $planHr = LineLoadingHourPlan::create($targetHr);
                    $planHrId = $planHr->id;

                    foreach ($hourDetails as $key => $d) {
                        $d['line_loading_hour_plan_id'] = $planHrId;
                        $detailsHourPlan[] = $d;
                    }
                }

                if (count($detailsHourPlan) > 0) {
                    $getHrPlanIds = array_unique(array_column($detailsHourPlan, 'line_loading_hour_plan_id'));

                    $getHourTargetData = DB::table('line_loading_hour_target')
                                            ->select('id', 'line_loading_hour_plan_id', 'plan_date', 'target_hour')
                                            ->whereIn('line_loading_hour_plan_id', $getHrPlanIds)
                                            ->get()
                                            ->groupBy('line_loading_hour_plan_id', true);

                    $getHourPlanWiseTarget = collect($detailsHourPlan)->groupBy('line_loading_hour_plan_id', true)->toArray();
                    $hrInsert = [];
                    $hrUpdate = [];

                    foreach ($getHourPlanWiseTarget as $key => $value) {
                        $hourPlanTargetDate = array_values(array_column($value, 'plan_date'));
                        $getHourTargetInfo = $getHourTargetData[$key] ?? [];
                        
                        if(count($getHourTargetInfo) > 0) {
                            $hourTargetDate = array_values(array_column($getHourTargetInfo->toArray(), 'plan_date'));
                            
                            $hourTargetDateKey = collect($getHourTargetInfo)->keyBy('plan_date');
                            foreach ($value as $key => $val) {
                                $checkHourTarget = $hourTargetDateKey[$val['plan_date']] ?? '';
                                if($checkHourTarget == '') {
                                    $hrInsert[] = $val;
                                } elseif ($checkHourTarget->plan_target != $val['plan_target']) {
                                    $p = [
                                        'plan_target' => $val['plan_target']
                                    ];
                                    $hrUpdate[] =
                                    [
                                        'data' => $p,
                                        'keyval' => $checkHourTarget->id
                                    ];
                                }
                            }
                            
                        } else {
                            $hrInsert = array_merge($hrInsert, $value);
                        }
                    }

                    if (count($hrInsert) > 0) {
                        $chunkInsert = collect($hrInsert)->chunk(100);
                        foreach ($chunkInsert as $key => $n) {
                            DB::table('line_loading_hour_target')->insertOrIgnore(collect($n)->toArray());
                        }
                    }
                    if(count($hrUpdate) > 0) {
                        $chunkUpdate = array_chunk($hrUpdate, 100);
                        foreach ($chunkUpdate as $key => $u) {
                            if(count($u) > 0){
                                (new QueryExtra)
                                ->table('line_loading_hour_target')
                                ->whereKey('id')
                                ->bulkup($u);
                            }
                        }
                    }
                }

                $hrDates = [date('Y-m-d', strtotime('-2 days')), date('Y-m-d', strtotime('-1 days')), date('Y-m-d')];
                $ptUpdateHr = [];

                foreach ($hrDates as $key => $date) {
                    $monYr = date('Y-m', strtotime($date));
                    $getSewing = DB::table('pt_sewing_daily_line_targets')
                                    ->select('id', 'hr_line_id')
                                    ->where('hr_unit_id', $request->unit)
                                    ->where('production_date', $date)
                                    ->where('opr_id', 2)
                                    ->get();
                    
                    if(count($getSewing) > 0) {
                        $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                        $getLinePlan = DB::table('line_loading_hour_plan as p')
                                            ->select('p.line', 'p.line_id')
                                            ->where('p.unit_id', $request->unit)
                                            ->whereIn('p.line_id', $getLineIds)
                                            ->where('plan_month_year', $monYr)
                                            ->orderBy('p.line', 'asc')
                                            ->get();

                        $getLineTarget = DB::table('line_loading_hour_plan as p')
                                            ->select(DB::raw("SUM(t.target_hour) as target_hour"), 'p.line_id')
                                            ->leftJoin('line_loading_hour_target as t', 'p.id', 't.line_loading_hour_plan_id')
                                            ->where('p.unit_id', $request->unit)
                                            ->whereIn('p.line_id', $getLineIds)
                                            ->where('p.plan_month_year', $monYr)
                                            ->where('t.plan_date', $date)
                                            ->orderBy('p.line', 'asc')
                                            ->groupBy('p.line_id')
                                            ->get()
                                            ->keyBy('line_id');

                        if(count($getLineTarget) == 0) {
                            continue;
                        }
                        
                        $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk) use ($getLineTarget) {
                            $p = (object)[];
                            
                            $p->target_hour = $getLineTarget[$lk]->target_hour ?? 0;

                            return $p;
                        });

                        foreach ($getSewing as $key => $ptSew) {
                            if(isset($lineWisePlan[$ptSew->hr_line_id])) {
                                $targetHour = $lineWisePlan[$ptSew->hr_line_id]->target_hour ?? 0;

                                $p = [
                                    'target_hour' => $targetHour,
                                    'updated_by' => auth()->user()->id ?? '',
                                    'updated_at' => date('Y-m-d H:i:s')
                                ];
                                $ptUpdateHr[] =
                                [
                                    'data' => $p,
                                    'keyval' => $ptSew->id
                                ];
                            }
                        }
                    }
                }
                
                if(count($ptUpdateHr) > 0) {
                    $ptChunkUpdate = array_chunk($ptUpdateHr, 100);
                    foreach ($ptChunkUpdate as $key => $u) {
                        if(count($u) > 0) {
                            foreach($u as $k => $v) {
                                $u[$k]['data']['hour'] = $u[$k]['data']['target_hour'];
                                unset($u[$k]['data']['target_hour']);
                            }
                            
                            (new QueryExtra)
                            ->table('pt_sewing_daily_line_targets')
                            ->whereKey('id')
                            ->bulkup($u);
                        }
                    }
                }

                unset($monYr);
                unset($getSewing);
                unset($getLineIds);
                unset($getLinePlan);
                unset($getLineTarget);
                unset($lineWisePlan);
                unset($targetHour);
                unset($p);
                unset($ptUpdateHr);
                unset($ptChunkUpdate);
            }
            

            ////////////////////////////////////////////////////////////////

            // check size qty
            if (count($values) == 0) {
                $result['message'] = 'Production Target Data not found!';
                return $result;
            }
            $valueDetails = array_column($values, 'details');
            $monthYearDate = array_values(array_unique($fileDates))[0];
            $monthYear = date('Y-m', strtotime($monthYearDate));
            // 
     
            $getDate = array_unique(array_column($values, 'input_date'));
            $toDate = date('Y-m-d');
            // $toDate = date('Y-m-d', strtotime("2023-09-17"));
            $getPrePlan = DB::table('line_loading_plan')->select('id', 'unit_id', 'line_id', 'po_id', 'input_date')->where('unit_id', $request->unit)->where('plan_month_year', $monthYear)->get();
            $getPrePlanIds = array_column($getPrePlan->toArray(), 'id');
            // delete child info 
            DB::table('line_loading_target')->whereIn('line_loading_id', $getPrePlanIds)->delete();
            // DB::table('line_loading_target')->whereIn('line_loading_id', $getPrePlanIds)->where('plan_date', '>=', $toDate)->delete();
            DB::table('line_loading_plan')->where('unit_id', $request->unit)->where('plan_month_year', $monthYear)->delete();
            $details_plan = [];
            // dd($values);
            foreach ($values as $key => $value_plan) {
                $details = $value_plan['details'];
                unset($value_plan['details']);
                /*$planData = collect($value_plan)->except(['unit_id', 'line_id', 'order_no', 'style_no', 'po_no', 'color_name'])->toArray();
                $plan = LineLoadingPlan::firstOrNew(
                    [
                        'unit_id' => $value_plan['unit_id'],
                        'line_id' => $value_plan['line_id'],
                        'order_no' => $value_plan['order_no'],
                        'style_no' => $value_plan['style_no'],
                        'po_no' => $value_plan['po_no'],
                        'color_name' => $value_plan['color_name'],
                    ],
                    $planData
                );
                $plan->save();*/
                $plan = LineLoadingPlan::create($value_plan);
                $id = $plan->id;
                // $details_plan = [];
                // dd($details);
                foreach ($details as $key => $d) {
                    $d['line_loading_id'] = $id;
                    $details_plan[] = $d;
                }
                // DB::table('line_loading_target')->insert($details_plan);
            }
            // dd($details_plan);
            if(count($details_plan) > 0){
                // create, update, delete target
                $getPlanIds = array_unique(array_column($details_plan, 'line_loading_id'));
                
                $getTargetData = DB::table('line_loading_target')
                    ->select('id', 'line_loading_id', 'plan_date', 'plan_target')
                    ->whereIn('line_loading_id', $getPlanIds)
                    ->get()
                    ->groupBy('line_loading_id', true);
                $getPlanWiseTarget = collect($details_plan)->groupBy('line_loading_id', true)->toArray();
                $insert = [];
                $update = [];
                foreach ($getPlanWiseTarget as $key => $value) {
                    $planTargetDate = array_values(array_column($value, 'plan_date'));
                    $getTargetInfo = $getTargetData[$key]??[];
                    // dd($getTargetInfo);
                    if(count($getTargetInfo) > 0){
                        $targetDate = array_values(array_column($getTargetInfo->toArray(), 'plan_date'));
                        // delete part
                        // $deleteDiffDate = array_diff($targetDate, $planTargetDate);
                        // dd($deleteDiffDate);
                        /*if(count($deleteDiffDate) > 0){
                            DB::table('line_loading_target')->where('line_loading_id', $key)->whereIn('plan_date', $deleteDiffDate)->delete();
                        }*/
                        
                        $targetDateKey = collect($getTargetInfo)->keyBy('plan_date');
                        foreach ($value as $key => $val) {
                            $checkTarget = $targetDateKey[$val['plan_date']]??'';
                            if($checkTarget == ''){
                                $insert[] = $val;
                            }elseif($checkTarget->plan_target != $val['plan_target']){
                                $p = [
                                    'plan_target' => $val['plan_target']
                                ];
                                $update[] =
                                [
                                    'data' => $p,
                                    'keyval' => $checkTarget->id
                                ];
                            }
                        }
                        
                    }else{
                        $insert = array_merge($insert, $value);
                    }
                }
                // dd($insert, $update);
                if (count($insert) > 0) {
                    $chunkInsert = collect($insert)->chunk(100);
                    foreach ($chunkInsert as $key => $n) {
                        DB::table('line_loading_target')->insertOrIgnore(collect($n)->toArray());
                    }
                }
                if(count($update) > 0){
                    $chunkUpdate = array_chunk($update, 100);
                    foreach ($chunkUpdate as $key => $u) {
                        if(count($u) > 0){
                            (new QueryExtra)
                            ->table('line_loading_target')
                            ->whereKey('id')
                            ->bulkup($u);
                        }
                    }
                }
            }

            // update last pt sewing daily line target
            $dates = [date('Y-m-d', strtotime('-2 days')), date('Y-m-d', strtotime('-1 days')), date('Y-m-d')];

            // dd($dates);
            $ptUpdate = [];
            foreach ($dates as $key => $date) {
                $monYr = date('Y-m', strtotime($date));
                $getSewing = DB::table('pt_sewing_daily_line_targets')
                    ->select('id', 'hr_line_id')
                    ->where('hr_unit_id', $request->unit)
                    ->where('production_date', $date)
                    ->where('opr_id', 2)
                    ->get();
                   
                if(count($getSewing) > 0){
                    $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                    $getLinePlan = DB::table('line_loading_plan as p')
                        ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                            'p.line_id',
                            // DB::raw("CASE
                            //         WHEN line_id = 632 THEN 461
                            //         WHEN line_id = 633 THEN 461
                            //         WHEN line_id = 630 THEN 451
                            //         WHEN line_id = 631 THEN 451
                            //         ELSE line_id END AS line_id")
                        )
                        ->where('p.unit_id', $request->unit)
                        ->whereIn('p.line_id', $getLineIds)
                        ->where('plan_month_year', $monYr)
                        ->orderBy('p.line', 'asc')
                        ->get();
                    $getLineTarget = DB::table('line_loading_plan as p')
                        ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                            'p.line_id',
                            // DB::raw("CASE
                            //         WHEN line_id = 632 THEN 461
                            //         WHEN line_id = 633 THEN 461
                            //         WHEN line_id = 630 THEN 451
                            //         WHEN line_id = 631 THEN 451
                            //         ELSE line_id END AS line_id")
                        )
                        ->leftJoin('line_loading_target as t', 'p.id', 't.line_loading_id')
                        ->where('p.unit_id', $request->unit)
                        ->whereIn('p.line_id', $getLineIds)
                        ->where('p.plan_month_year', $monYr)
                        ->where('t.plan_date', $date)
                        ->orderBy('p.line', 'asc')
                        ->groupBy('p.line_id')
                        ->get()
                        ->keyBy('line_id');
                    if(count($getLineTarget) == 0){
                        continue;
                    }
                    // dump($getLineTarget);
                    $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                        $p = (object)[];
                        $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                        $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                        $p->allocated_qty = $q->sum('allocated_qty')??0;
                        return $p;
                    });
                    // dd($getSewing, $lineWisePlan);
                    foreach ($getSewing as $key => $ptSew) {
                        if(isset($lineWisePlan[$ptSew->hr_line_id])){
                            $allocated_qty = $lineWisePlan[$ptSew->hr_line_id]->allocated_qty??0;
                            $plan_target = $lineWisePlan[$ptSew->hr_line_id]->plan_target??0;
                            $manpower = $lineWisePlan[$ptSew->hr_line_id]->manpower??0;

                            $p = [
                                'number_worker' => $manpower,
                                'plan_target' => $plan_target,
                                'allocated_qty' => $allocated_qty,
                                'updated_by' => auth()->user()->id ?? '',
                                'updated_at' => date('Y-m-d H:i:s')
                            ];
                            $ptUpdate[] =
                            [
                                'data' => $p,
                                'keyval' => $ptSew->id
                            ];
                        }
                    }
                }
            }
            
            if(count($ptUpdate) > 0) {
                $ptChunkUpdate = array_chunk($ptUpdate, 100);
                foreach ($ptChunkUpdate as $key => $u) {
                    if(count($u) > 0){
                        (new QueryExtra)
                        ->table('pt_sewing_daily_line_targets')
                        ->whereKey('id')
                        ->bulkup($u);
                    }
                }
            }
            // DB::rollback();
            DB::commit();
            $result['type'] = 'success';
            $result['message'] = 'Successfully upload';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }


    public function uploadNew(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
            'unit' => 'required',
        ]);
        if (isset($validator) && $validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
            }
            return $result;
        }

        DB::beginTransaction();
        try {
            $getLine = collect(line_by_id())->where('hr_line_unit_id', $request->unit)->pluck('hr_line_id','hr_line_name');
            $fileDates = [];
            $values = [];
            $targetHrsDate = [];
            $targetHrs = [];
            $importSheets = Excel::toArray(new ProductionPlanImporter, request()->file('file'));

            foreach ($importSheets as $pkey => $pages) {
                $rowKey = 0;
                $itemFlag = 0;
                $sheetFlag = 0;
                $dates = [];
                if ($pkey == 0) { // contains production quantity plan
                    foreach ($pages as $key => $row) {
                        if($itemFlag == 0) {
                            $row = array_map('trim', $row);
                        }
                        if (!empty(array_intersect(['Line', 'Buyer', 'MBM No.', 'Style', 'Item', 'PO'], $row))) {
                            // dd($row);
                            $rowKey = $key;
                            foreach ($row as $k => $col) {
                                if($col == ''){
                                    $pages[$key][$k] = 'Type';
                                }
                                if(is_numeric($col)){
                                    $UNIX_DATE = (($col - 25569) * 86400);
                                    $date = date("Y-m-d", $UNIX_DATE);
                                    $pages[$key][$k] = $date;
                                    $dates[$k] = $date;
                                }else if(strtotime($col) !== false){
                                    $date = date("Y-m-d", $col);
                                    $dates[$k] = $date;
                                    $pages[$key][$k] = $date;
                                }
                            }
                            $itemFlag = 1;
                            continue;
                        }

                        if($itemFlag == 1) {
                            $sheetHead = $pages[$rowKey];
                            $headFlag = 0;
                            $poKey = array_search('PO', $sheetHead);
                            $poIdKey = array_search('PO code', $sheetHead);
                            $lineKey = array_search('Line', $sheetHead);
                            $byrKey = array_search('Buyer', $sheetHead);
                            $ordKey = array_search('MBM No.', $sheetHead);
                            $stlKey = array_search('Style', $sheetHead);
                            $clrKey = array_search('Color', $sheetHead);
                            $statusKey = array_search('Status', $sheetHead);
                            $pQtyKey = array_search('Plan Qty', $sheetHead);
                            $aQtyKey = array_search('Allocated Qty', $sheetHead);
                            $dateKey = array_search('Input Date', $sheetHead);
                            $sewStartKey = array_search('Sew Start', $sheetHead);
                            $sewEndKey = array_search('Sew End', $sheetHead);
                            $manKey = array_search('Manpower', $sheetHead);
                            $planEffKey = array_search('Plan Eff %', $sheetHead);
                            $cmKey = array_search('CM/Pc', $sheetHead);
                            $totalCmKey = array_search('Total CM', $sheetHead);

                            /*if ($poIdKey == false) {
                                $msg = 'PO code';
                                $headFlag = 1;
                            }*/
                            if ($poKey === false) {
                                $msg = 'PO';
                                $headFlag = 1;
                            }
                            if ($lineKey === false) {
                                $msg = 'Line';
                                $headFlag = 1;
                            }
                            if ($byrKey == false) {
                                $msg = 'Buyer';
                                $headFlag = 1;
                            }
                            if ($ordKey == false) {
                                $msg = 'Order';
                                $headFlag = 1;
                            }
                            if ($stlKey == false) {
                                $msg = 'Style';
                                $headFlag = 1;
                            }
                            if ($clrKey == false) {
                                $msg = 'Color';
                                $headFlag = 1;
                            }
                            if ($pQtyKey == false) {
                                $msg = 'Plan Qty';
                                $headFlag = 1;
                            }
                            if ($aQtyKey == false) {
                                $msg = 'Allocated Qty';
                                $headFlag = 1;
                            }
                            if ($dateKey == false) {
                                $msg = 'Input Date';
                                $headFlag = 1;
                            }
                            if ($statusKey == false) {
                                $msg = 'Status Date';
                                $headFlag = 1;
                            }
                            if ($sewStartKey == false) {
                                $msg = 'Sew Start';
                                $headFlag = 1;
                            }
                            if ($sewEndKey == false) {
                                $msg = 'Sew End';
                                $headFlag = 1;
                            }
                            if ($manKey == false) {
                                $msg = 'Manpower';
                                $headFlag = 1;
                            }
                            if ($planEffKey == false) {
                                $msg = 'Plan Eff %';
                                $headFlag = 1;
                            }
                            if ($headFlag == 1) {
                                $sheetFlag = 1;
                                $sheetErMes = $msg . ' Headline not found!';
                            }
                            if ($cmKey == false) {
                                $sheetFlag = 1;
                                $sheetErMes = $msg . ' CM/Pc not found!';
                            }
                            if ($totalCmKey == false) {
                                $sheetFlag = 1;
                                $sheetErMes = $msg . ' CM Total not found!';
                            }
                            if ($headFlag == 0) {
                                if($row[$stlKey] != '' && $row[$ordKey] != '' && $row[$dateKey] != ''){
                                    $details = [];
                                    foreach ($dates as $pkey => $dData) {
                                        $target = (int)$row[$pkey]??0;
                                        if(is_numeric($target) && $target > 0){
                                            $fileDates[] = $dData;
                                            $details[] = [
                                                'plan_date' => $dData,
                                                'plan_target' => $target,
                                            ];
                                        }
                                    }
                                    $planMonYear = array_values(array_unique($fileDates))[0]??'';
                                    $planMonYear = $planMonYear != ''?date('Y-m', strtotime($planMonYear)):'';
                                    if($planMonYear == ''){
                                        continue;
                                    }
                                    // dd($planMonYear);
                                    // input date
                                    $input_date = $row[$dateKey];
                                    if(is_numeric($input_date)){
                                        $UNIX_DATE = (($input_date - 25569) * 86400);
                                        $inputDate = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $inputDate = date("Y-m-d", strtotime($input_date));
                                    }
                                    // sewing start date
                                    $sew_in = $row[$sewStartKey]??'';
                                    if(is_numeric($sew_in)){
                                        $UNIX_DATE = (($sew_in - 25569) * 86400);
                                        $sewStDate = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $sewStDate = $sew_in != ''?date("Y-m-d", strtotime($sew_in)):'';
                                    }
                                    // sewing end date
                                    $sew_end = $row[$sewEndKey]??'';
                                    if(is_numeric($sew_end)){
                                        $UNIX_DATE = (($sew_end - 25569) * 86400);
                                        $sewEnDate = date("Y-m-d", $UNIX_DATE);
                                    }else{
                                        $sewEnDate = $sew_end != ''?date("Y-m-d", strtotime($sew_end)):'';
                                    }
                                    // get Line Id 
                                    $lineName = trim(str_replace('Line ', '', $row[$lineKey]));
                                    if($request->unit == 1){
                                        $lineName = explode('+', $lineName)[0];
                                        if(is_numeric($lineName)){
                                            $lineName = (int)$lineName;
                                        }
                                    }
                                    $lineId = $getLine[$lineName]??'';
                                    if($lineId == ''){
                                        $result['message'] = 'This Line('.$lineName.') Not Found In ERP';
                                        return $result;
                                    }
                                    if($planMonYear == '' ){
                                        $result['message'] = 'Month year not found in updated file, please IT Team';
                                        return $result;
                                    }
                                    $poId = $poIdKey !== false?$row[$poIdKey]??'':'';
                                    $values[] = [
                                        'unit_id' => $request->unit,
                                        'line' => $row[$lineKey]??'',
                                        'plan_month_year' => $planMonYear,
                                        'line_id' => $lineId,
                                        'order_no' => $row[$ordKey]??'',
                                        'style_no' => $row[$stlKey]??'',
                                        'po_no' => $row[$poKey]??'',
                                        'po_id' => $poId,
                                        'color_name' => $row[$clrKey]??'',
                                        'status' => $row[$statusKey]??'',
                                        'allocated_qty' => $row[$aQtyKey]??'',
                                        'input_date' => $inputDate,
                                        'manpower' => $row[$manKey]??'',
                                        'cm' => $row[$cmKey]??0,
                                        'total_cm' => $row[$totalCmKey]??0,
                                        'plan_eff' => $row[$planEffKey]??'',
                                        'sew_start' => $sewStDate,
                                        'sew_end' => $sewEnDate,
                                        'details' => $details
                                    ];
                                }
                            }
                        }
                    }
                } // end of first sheet contains production quantity plan
                

                // dd($values);

                if ($pkey == 1) { // contains production hour plan
                    foreach ($pages as $key => $row) {
                        // if($itemFlag == 0){
                        //     $row = array_map('trim', $row);
                        // }

                        if (!empty(array_intersect(['Line', 'Man Power'], $row))) {
                            // dd($row);
                            $rowKey = $key;
                            foreach ($row as $k => $col) {
                                if($col == ''){
                                    $pages[$key][$k] = 'Type';
                                }
                                if(is_numeric($col)){
                                    $UNIX_DATE = (($col - 25569) * 86400);
                                    $date = date("Y-m-d", $UNIX_DATE);
                                    $pages[$key][$k] = $date;
                                    $dates[$k] = $date;
                                }else if(strtotime($col) !== false){
                                    $date = date("Y-m-d", $col);
                                    $dates[$k] = $date;
                                    $pages[$key][$k] = $date;
                                }
                            }
                            $itemFlag = 1;
                            continue;
                        }

                        if($itemFlag == 1) {
                            $sheetHead = $pages[$rowKey];
                            $headFlag = 0;
                            $lineKey = array_search('Line Name', $sheetHead);
                            $manPowerKey = array_search('Man Power', $sheetHead);

                            if ($lineKey === false) {
                                $msg = 'Line Name';
                                $headFlag = 1;
                            }
                            if ($manPowerKey == false) {
                                $msg = 'Man Power';
                                $headFlag = 2;
                            }

                            if ($headFlag == 0) {
                                if($row[$lineKey] != '' && $row[$manPowerKey] != '') {
                                    $details = [];
                                    foreach ($dates as $pkey => $dData) {
                                        $hour = (int)$row[$pkey]??0;
                                        $manPower = (int)$row[$manPowerKey]??0;
                                        if(is_numeric($hour) && $hour > 0) {
                                            $targetHrsDate[] = $dData;
                                            $details[] = [
                                                'plan_date' => $dData,
                                                'target_hour' => $hour,
                                                'working_hour' => $hour * $manPower,
                                                'ot_hour' => $hour - 8 >= 0 ? ($hour - 8) * $manPower : 0
                                            ];
                                        }
                                    }

                                    $planMonYear = array_values(array_unique($targetHrsDate))[0] ?? '';
                                    $planMonYear = $planMonYear != ''?date('Y-m', strtotime($planMonYear)) : '';

                                    // input date
                                    // get Line Id 
                                    $lineName = trim(str_replace('Line ', '', $row[$lineKey]));
                                    if($request->unit == 1){
                                        $lineName = explode('+', $lineName)[0];
                                        if(is_numeric($lineName)) {
                                            $lineName = (int)$lineName;
                                        }
                                    }
                                    $lineId = $getLine[$lineName] ?? '';
                                    if($lineId == '') {
                                        $result['message'] = 'This Line('.$lineName.') Not Found In ERP';
                                        return $result;
                                    }
                                    if($planMonYear == '' ){
                                        $result['message'] = 'Month year not found in updated file, please contact with IT Team';
                                        return $result;
                                    }
                                    
                                    $targetHrs[] = [
                                        'unit_id' => $request->unit,
                                        'line' => $row[$lineKey] ?? '',
                                        'man_power' => $row[$manPowerKey]??0,
                                        'plan_month_year' => $planMonYear,
                                        'line_id' => $lineId,
                                        'details' => $details
                                    ];
                                }
                            }
                        }
                    } 
                } // end of second sheet contains production hour plan
            }
            $hasMonth = false;
            $targetHrs = [];
            
            if (count($targetHrs) > 0) {

                // dd($targetHrs);
                $targetHrsDetails = array_column($targetHrs, 'details');

                $targetHrsMonthYearDate = array_values(array_unique($targetHrsDate))[0];
                $targetHrsMonthYear = date('Y-m', strtotime($targetHrsMonthYearDate));

                $targetHrsGetDate = array_unique(array_column($targetHrs, 'input_date'));
                $targetHrsToDate = date('Y-m-d');

                $targetHrsGetPrePlan = DB::table('line_loading_hour_plan_edge')->select('id', 'unit_id', 'line_id')->where('unit_id', $request->unit)->where('plan_month_year', $targetHrsMonthYear)->get();
                $targetHrsGetPrePlanIds = array_column($targetHrsGetPrePlan->toArray(), 'id');

                /*
                // FOR EDGE DATA | START
                */
                // delete child info 
                DB::table('line_loading_hour_target_edge')->whereIn('line_loading_hour_plan_id', $targetHrsGetPrePlanIds)->delete();
                
                DB::table('line_loading_hour_plan_edge')->where('unit_id', $request->unit)->where('plan_month_year', $targetHrsMonthYear)->delete();

                $detailsHourPlan = [];
                foreach ($targetHrs as $key => $targetHr) {
                    $hourDetails = $targetHr['details'];
                    unset($targetHr['details']);

                    $planHr = LineLoadingHourPlanEdge::create($targetHr);
                    $planHrId = $planHr->id;

                    foreach ($hourDetails as $key => $d) {
                        $d['line_loading_hour_plan_id'] = $planHrId;
                        $detailsHourPlan[] = $d;
                    }
                }

                if (count($detailsHourPlan) > 0) {
                    $getHrPlanIds = array_unique(array_column($detailsHourPlan, 'line_loading_hour_plan_id'));

                    $getHourTargetData = DB::table('line_loading_hour_target_edge')
                                            ->select('id', 'line_loading_hour_plan_id', 'plan_date', 'target_hour')
                                            ->whereIn('line_loading_hour_plan_id', $getHrPlanIds)
                                            ->get()
                                            ->groupBy('line_loading_hour_plan_id', true);

                    $getHourPlanWiseTarget = collect($detailsHourPlan)->groupBy('line_loading_hour_plan_id', true)->toArray();
                    $hrInsert = [];
                    $hrUpdate = [];

                    foreach ($getHourPlanWiseTarget as $key => $value) {
                        $hourPlanTargetDate = array_values(array_column($value, 'plan_date'));
                        $getHourTargetInfo = $getHourTargetData[$key] ?? [];
                        
                        if(count($getHourTargetInfo) > 0) {
                            $hourTargetDate = array_values(array_column($getHourTargetInfo->toArray(), 'plan_date'));
                            
                            $hourTargetDateKey = collect($getHourTargetInfo)->keyBy('plan_date');
                            foreach ($value as $key => $val) {
                                $checkHourTarget = $hourTargetDateKey[$val['plan_date']] ?? '';
                                if($checkHourTarget == '') {
                                    $hrInsert[] = $val;
                                } elseif ($checkHourTarget->plan_target != $val['plan_target']) {
                                    $p = [
                                        'plan_target' => $val['plan_target']
                                    ];
                                    $hrUpdate[] =
                                    [
                                        'data' => $p,
                                        'keyval' => $checkHourTarget->id
                                    ];
                                }
                            }
                            
                        } else {
                            $hrInsert = array_merge($hrInsert, $value);
                        }
                    }

                    if (count($hrInsert) > 0) {
                        $chunkInsert = collect($hrInsert)->chunk(100);
                        foreach ($chunkInsert as $key => $n) {
                            DB::table('line_loading_hour_target_edge')->insertOrIgnore(collect($n)->toArray());
                        }
                    }
                    if(count($hrUpdate) > 0) {
                        $chunkUpdate = array_chunk($hrUpdate, 100);
                        foreach ($chunkUpdate as $key => $u) {
                            if(count($u) > 0){
                                (new QueryExtra)
                                ->table('line_loading_hour_target_edge')
                                ->whereKey('id')
                                ->bulkup($u);
                            }
                        }
                    }
                }
                /**
                 * END OF EDGE DATA
                 */


                /**
                 * Check monthly data present or not, 
                 * if not then insert line loading plan and line loading target 
                 * and the reflect last two days data into pt sewing
                 */
                $monthlyPlanExists = DB::table('line_loading_hour_plan')->where('unit_id', $request->unit)->where('plan_month_year', $targetHrsMonthYear)->exists();

                $hasMonth = !$monthlyPlanExists;
                if (!$monthlyPlanExists) {
                    // Insert the monthly data
                    $_detailsHourPlan = [];
                    foreach ($targetHrs as $key => $targetHr) {
                        $hourDetails = $targetHr['details'];
                        unset($targetHr['details']);

                        $planHr = LineLoadingHourPlan::create($targetHr);
                        $planHrId = $planHr->id;

                        foreach ($hourDetails as $key => $d) {
                            $d['line_loading_hour_plan_id'] = $planHrId;
                            $_detailsHourPlan[] = $d;
                        }
                    }

                    if (count($_detailsHourPlan) > 0) {
                        $getHrPlanIds = array_unique(array_column($_detailsHourPlan, 'line_loading_hour_plan_id'));

                        $getHourTargetData = DB::table('line_loading_hour_target')
                                                ->select('id', 'line_loading_hour_plan_id', 'plan_date', 'target_hour')
                                                ->whereIn('line_loading_hour_plan_id', $getHrPlanIds)
                                                ->get()
                                                ->groupBy('line_loading_hour_plan_id', true);

                        $getHourPlanWiseTarget = collect($_detailsHourPlan)->groupBy('line_loading_hour_plan_id', true)->toArray();
                        $hrInsert = [];
                        $hrUpdate = [];

                        foreach ($getHourPlanWiseTarget as $key => $value) {
                            $hourPlanTargetDate = array_values(array_column($value, 'plan_date'));
                            $getHourTargetInfo = $getHourTargetData[$key] ?? [];
                            
                            if(count($getHourTargetInfo) > 0) {
                                $hourTargetDate = array_values(array_column($getHourTargetInfo->toArray(), 'plan_date'));
                                
                                $hourTargetDateKey = collect($getHourTargetInfo)->keyBy('plan_date');
                                foreach ($value as $key => $val) {
                                    $checkHourTarget = $hourTargetDateKey[$val['plan_date']] ?? '';
                                    if($checkHourTarget == '') {
                                        $hrInsert[] = $val;
                                    } elseif ($checkHourTarget->plan_target != $val['plan_target']) {
                                        $p = [
                                            'plan_target' => $val['plan_target']
                                        ];
                                        $hrUpdate[] =
                                        [
                                            'data' => $p,
                                            'keyval' => $checkHourTarget->id
                                        ];
                                    }
                                }
                                
                            } else {
                                $hrInsert = array_merge($hrInsert, $value);
                            }
                        }

                        if (count($hrInsert) > 0) {
                            $chunkInsert = collect($hrInsert)->chunk(100);
                            foreach ($chunkInsert as $key => $n) {
                                DB::table('line_loading_hour_target')->insertOrIgnore(collect($n)->toArray());
                            }
                        }
                        if(count($hrUpdate) > 0) {
                            $chunkUpdate = array_chunk($hrUpdate, 100);
                            foreach ($chunkUpdate as $key => $u) {
                                if(count($u) > 0){
                                    (new QueryExtra)
                                    ->table('line_loading_hour_target')
                                    ->whereKey('id')
                                    ->bulkup($u);
                                }
                            }
                        }
                    }

                    // Start of pt sweing data update
                    $hrDates = [date('Y-m-d', strtotime('-2 days')), date('Y-m-d', strtotime('-1 days')), date('Y-m-d')];
                    $ptUpdateHr = [];

                    foreach ($hrDates as $key => $date) {
                        $monYr = date('Y-m', strtotime($date));
                        $getSewing = DB::table('pt_sewing_daily_line_targets')
                                        ->select('id', 'hr_line_id')
                                        ->where('hr_unit_id', $request->unit)
                                        ->where('production_date', $date)
                                        ->where('opr_id', 2)
                                        ->get();
                        
                        if(count($getSewing) > 0) {
                            $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                            $getLinePlan = DB::table('line_loading_hour_plan_edge as p')
                                                ->select('p.line', 'p.line_id')
                                                ->where('p.unit_id', $request->unit)
                                                ->whereIn('p.line_id', $getLineIds)
                                                ->where('plan_month_year', $monYr)
                                                ->orderBy('p.line', 'asc')
                                                ->get();

                            $getLineTarget = DB::table('line_loading_hour_plan_edge as p')
                                                ->select(DB::raw("SUM(t.target_hour) as target_hour"), 'p.line_id')
                                                ->leftJoin('line_loading_hour_target as t', 'p.id', 't.line_loading_hour_plan_id')
                                                ->where('p.unit_id', $request->unit)
                                                ->whereIn('p.line_id', $getLineIds)
                                                ->where('p.plan_month_year', $monYr)
                                                ->where('t.plan_date', $date)
                                                ->orderBy('p.line', 'asc')
                                                ->groupBy('p.line_id')
                                                ->get()
                                                ->keyBy('line_id');

                            if(count($getLineTarget) == 0) {
                                continue;
                            }
                            
                            $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk) use ($getLineTarget) {
                                $p = (object)[];
                                
                                $p->target_hour = $getLineTarget[$lk]->target_hour ?? 0;

                                return $p;
                            });

                            foreach ($getSewing as $key => $ptSew) {
                                if(isset($lineWisePlan[$ptSew->hr_line_id])) {
                                    $targetHour = $lineWisePlan[$ptSew->hr_line_id]->target_hour ?? 0;

                                    $p = [
                                        'target_hour' => $targetHour,
                                        'updated_by' => auth()->user()->id ?? '',
                                        'updated_at' => date('Y-m-d H:i:s')
                                    ];
                                    $ptUpdateHr[] =
                                    [
                                        'data' => $p,
                                        'keyval' => $ptSew->id
                                    ];
                                }
                            }
                        }
                    }
                    
                    if(count($ptUpdateHr) > 0) {
                        $ptChunkUpdate = array_chunk($ptUpdateHr, 100);
                        foreach ($ptChunkUpdate as $key => $u) {
                            if(count($u) > 0) {
                                foreach($u as $k => $v) {
                                    $u[$k]['data']['hour'] = $u[$k]['data']['target_hour'];
                                    unset($u[$k]['data']['target_hour']);
                                }
                                
                                (new QueryExtra)
                                ->table('pt_sewing_daily_line_targets')
                                ->whereKey('id')
                                ->bulkup($u);
                            }
                        }
                    }

                    unset($monYr);
                    unset($getSewing);
                    unset($getLineIds);
                    unset($getLinePlan);
                    unset($getLineTarget);
                    unset($lineWisePlan);
                    unset($targetHour);
                    unset($p);
                    unset($ptUpdateHr);
                    unset($ptChunkUpdate);

                    // End of pt_sweing_data update
                }
                /**
                 * End of monthly data
                 */
            }
            

            ////////////////////////////////////////////////////////////////

            // check size qty
            if (count($values) == 0) {
                $result['message'] = 'Production Target Data not found!';
                return $result;
            }
            $valueDetails = array_column($values, 'details');
            $monthYearDate = array_values(array_unique($fileDates))[0];
            $monthYear = date('Y-m', strtotime($monthYearDate));
            // 
     
            $getDate = array_unique(array_column($values, 'input_date'));
            $toDate = date('Y-m-d');
            // $toDate = date('Y-m-d', strtotime("2023-09-17"));
            $getPrePlan = DB::table('line_loading_plan')->select('id', 'unit_id', 'line_id', 'po_id', 'input_date')->where('unit_id', $request->unit)->where('shift_id', $request->shift)->where('plan_month_year', $monthYear)->get();
            $getPrePlanIds = array_column($getPrePlan->toArray(), 'id');
            // delete child info 
            DB::table('line_loading_target_edge')->whereIn('line_loading_id', $getPrePlanIds)->delete();
            // DB::table('line_loading_target')->whereIn('line_loading_id', $getPrePlanIds)->where('plan_date', '>=', $toDate)->delete();
            DB::table('line_loading_plan_edge')->where('unit_id', $request->unit)->where('shift_id', $request->shift)->where('plan_month_year', $monthYear)->delete();
            $details_plan = [];
            // dd($values);
            foreach ($values as $key => $value_plan) {
                $value_plan['shift_id'] = $request->shift;
                $details = $value_plan['details'];
                unset($value_plan['details']);
                
                $plan = LineLoadingPlanEdge::create($value_plan);
                $id = $plan->id;
                
                foreach ($details as $key => $d) {
                    $d['line_loading_id'] = $id;
                    $details_plan[] = $d;
                }
            }
            
            if(count($details_plan) > 0){
                // create, update, delete target
                $getPlanIds = array_unique(array_column($details_plan, 'line_loading_id'));
                
                $getTargetData = DB::table('line_loading_target_edge')
                    ->select('id', 'line_loading_id', 'plan_date', 'plan_target')
                    ->whereIn('line_loading_id', $getPlanIds)
                    ->get()
                    ->groupBy('line_loading_id', true);
                $getPlanWiseTarget = collect($details_plan)->groupBy('line_loading_id', true)->toArray();
                $insert = [];
                $update = [];
                foreach ($getPlanWiseTarget as $key => $value) {
                    $planTargetDate = array_values(array_column($value, 'plan_date'));
                    $getTargetInfo = $getTargetData[$key]??[];
                    // dd($getTargetInfo);
                    if(count($getTargetInfo) > 0){
                        $targetDate = array_values(array_column($getTargetInfo->toArray(), 'plan_date'));

                        $targetDateKey = collect($getTargetInfo)->keyBy('plan_date');
                        foreach ($value as $key => $val) {
                            $checkTarget = $targetDateKey[$val['plan_date']]??'';
                            if($checkTarget == ''){
                                $insert[] = $val;
                            }elseif($checkTarget->plan_target != $val['plan_target']){
                                $p = [
                                    'plan_target' => $val['plan_target']
                                ];
                                $update[] =
                                [
                                    'data' => $p,
                                    'keyval' => $checkTarget->id
                                ];
                            }
                        }
                        
                    }else{
                        $insert = array_merge($insert, $value);
                    }
                }
                // dd($insert, $update);
                if (count($insert) > 0) {
                    $chunkInsert = collect($insert)->chunk(100);
                    foreach ($chunkInsert as $key => $n) {
                        DB::table('line_loading_target_edge')->insertOrIgnore(collect($n)->toArray());
                    }
                }
                if(count($update) > 0){
                    $chunkUpdate = array_chunk($update, 100);
                    foreach ($chunkUpdate as $key => $u) {
                        if(count($u) > 0){
                            (new QueryExtra)
                            ->table('line_loading_target_edge')
                            ->whereKey('id')
                            ->bulkup($u);
                        }
                    }
                }
            }


            /**
             * Check monthly plan exists or not
             */
            $monthlyPlanDataExists = DB::table('line_loading_plan')->where('unit_id', $request->unit)->where('shift_id', $request->shift)->where('plan_month_year', $monthYear)->exists();

            if (!$monthlyPlanDataExists) {
                $details_plan = [];
                // dd($values);
                foreach ($values as $key => $value_plan) {
                    $value_plan['shift_id'] = $request->shift;
                    $details = $value_plan['details'];
                    unset($value_plan['details']);
                    $plan = LineLoadingPlan::create($value_plan);
                    $id = $plan->id;
                    
                    foreach ($details as $key => $d) {
                        $d['line_loading_id'] = $id;
                        $details_plan[] = $d;
                    }
                }
                
                if(count($details_plan) > 0){
                    // create, update, delete target
                    $getPlanIds = array_unique(array_column($details_plan, 'line_loading_id'));
                    
                    $getTargetData = DB::table('line_loading_target')
                        ->select('id', 'line_loading_id', 'plan_date', 'plan_target')
                        ->whereIn('line_loading_id', $getPlanIds)
                        ->get()
                        ->groupBy('line_loading_id', true);
                    $getPlanWiseTarget = collect($details_plan)->groupBy('line_loading_id', true)->toArray();
                    $insert = [];
                    $update = [];
                    foreach ($getPlanWiseTarget as $key => $value) {
                        $planTargetDate = array_values(array_column($value, 'plan_date'));
                        $getTargetInfo = $getTargetData[$key]??[];
                        // dd($getTargetInfo);
                        if(count($getTargetInfo) > 0){
                            $targetDate = array_values(array_column($getTargetInfo->toArray(), 'plan_date'));
                          
                            $targetDateKey = collect($getTargetInfo)->keyBy('plan_date');
                            foreach ($value as $key => $val) {
                                $checkTarget = $targetDateKey[$val['plan_date']]??'';
                                if($checkTarget == ''){
                                    $insert[] = $val;
                                }elseif($checkTarget->plan_target != $val['plan_target']){
                                    $p = [
                                        'plan_target' => $val['plan_target']
                                    ];
                                    $update[] =
                                    [
                                        'data' => $p,
                                        'keyval' => $checkTarget->id
                                    ];
                                }
                            }
                            
                        }else{
                            $insert = array_merge($insert, $value);
                        }
                    }
                    // dd($insert, $update);
                    if (count($insert) > 0) {
                        $chunkInsert = collect($insert)->chunk(100);
                        foreach ($chunkInsert as $key => $n) {
                            DB::table('line_loading_target')->insertOrIgnore(collect($n)->toArray());
                        }
                    }
                    if(count($update) > 0){
                        $chunkUpdate = array_chunk($update, 100);
                        foreach ($chunkUpdate as $key => $u) {
                            if(count($u) > 0){
                                (new QueryExtra)
                                ->table('line_loading_target')
                                ->whereKey('id')
                                ->bulkup($u);
                            }
                        }
                    }
                }

                // update last pt sewing daily line target
                $dates = [date('Y-m-d', strtotime('-2 days')), date('Y-m-d', strtotime('-1 days')), date('Y-m-d')];

                // dd($dates);
                $ptUpdate = [];
                foreach ($dates as $key => $date) {
                    $monYr = date('Y-m', strtotime($date));
                    $getSewing = DB::table('pt_sewing_daily_line_targets')
                        ->select('id', 'hr_line_id')
                        ->where('hr_unit_id', $request->unit)
                        ->where('production_date', $date)
                        ->where('opr_id', 2)
                        ->where('shift', $request->shift)
                        ->get();
                    
                    if(count($getSewing) > 0){
                        $getLineIds = array_column($getSewing->toArray(), 'hr_line_id');
                        $getLinePlan = DB::table('line_loading_plan as p')
                            ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                                'p.line_id',
                                // DB::raw("CASE
                                //         WHEN line_id = 632 THEN 461
                                //         WHEN line_id = 633 THEN 461
                                //         WHEN line_id = 630 THEN 451
                                //         WHEN line_id = 631 THEN 451
                                //         ELSE line_id END AS line_id")
                            )
                            ->where('p.unit_id', $request->unit)
                            ->whereIn('p.line_id', $getLineIds)
                            ->where('plan_month_year', $monYr)
                            ->where('p.shift_id', $request->shift)
                            ->orderBy('p.line', 'asc')
                            ->get();
                        $getLineTarget = DB::table('line_loading_plan as p')
                            ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                                'p.line_id',
                                // DB::raw("CASE
                                //         WHEN line_id = 632 THEN 461
                                //         WHEN line_id = 633 THEN 461
                                //         WHEN line_id = 630 THEN 451
                                //         WHEN line_id = 631 THEN 451
                                //         ELSE line_id END AS line_id")
                            )
                            ->leftJoin('line_loading_target as t', 'p.id', 't.line_loading_id')
                            ->where('p.unit_id', $request->unit)
                            ->whereIn('p.line_id', $getLineIds)
                            ->where('p.plan_month_year', $monYr)
                            ->where('t.plan_date', $date)
                            ->where('p.shift_id', $request->shift)
                            ->orderBy('p.line', 'asc')
                            ->groupBy('p.line_id')
                            ->get()
                            ->keyBy('line_id');
                        if(count($getLineTarget) == 0){
                            continue;
                        }
                        // dump($getLineTarget);
                        $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                            $p = (object)[];
                            $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                            $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                            $p->allocated_qty = $q->sum('allocated_qty')??0;
                            return $p;
                        });
                        // dd($getSewing, $lineWisePlan);
                        foreach ($getSewing as $key => $ptSew) {
                            if(isset($lineWisePlan[$ptSew->hr_line_id])){
                                $allocated_qty = $lineWisePlan[$ptSew->hr_line_id]->allocated_qty??0;
                                $plan_target = $lineWisePlan[$ptSew->hr_line_id]->plan_target??0;
                                $manpower = $lineWisePlan[$ptSew->hr_line_id]->manpower??0;

                                $p = [
                                    'number_worker' => $manpower,
                                    'plan_target' => $plan_target,
                                    'allocated_qty' => $allocated_qty,
                                    'updated_by' => auth()->user()->id ?? '',
                                    'updated_at' => date('Y-m-d H:i:s')
                                ];
                                $ptUpdate[] =
                                [
                                    'data' => $p,
                                    'keyval' => $ptSew->id
                                ];
                            }
                        }
                    }
                }
                
                if(count($ptUpdate) > 0) {
                    $ptChunkUpdate = array_chunk($ptUpdate, 100);
                    foreach ($ptChunkUpdate as $key => $u) {
                        if(count($u) > 0){
                            (new QueryExtra)
                            ->table('pt_sewing_daily_line_targets')
                            ->whereKey('id')
                            ->bulkup($u);
                        }
                    }
                }
            }
            
            // DB::rollback();
            DB::commit();
            $result['type'] = 'success';
            $result['message'] = $hasMonth ? 'Both monthly and weekly data updated.' : 'Only weekly data updated.';

            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function deletePlan(Request $request)
    {
        DB::beginTransaction();
        try {
            if ((Auth::user()->hasRole('Super Admin') || Auth::user()->hasPermissionTo('Delete Production Plan')) || in_array($request->unit, auth()->user()->unit_permissions()) ) {
                $plans = DB::table("line_loading_plan")->where('unit_id', $request->unit)->where('plan_month_year', $request->month)->get();
                DB::table("line_loading_target")->whereIn('line_loading_id', $plans->pluck('id')->toArray())->delete();
    
                DB::table("line_loading_plan")->where('unit_id', $request->unit)->where('plan_month_year', $request->month)->delete();
    
                $hrs = DB::table("line_loading_hour_plan")->where('unit_id', $request->unit)->where('plan_month_year', $request->month)->get();
                DB::table("line_loading_hour_target")->whereIn('line_loading_hour_plan_id', $hrs->pluck('id')->toArray())->delete();
    
                DB::table("line_loading_hour_plan")->where('unit_id', $request->unit)->where('plan_month_year', $request->month)->delete();

                DB::commit();

                return response()->json(['message' => 'Plan deletion successful!', 'status' => 'success'], 200);
            }

            DB::rollback();

            throw new UserDisplayableException("You don't have permission to delete the plan.");
        } catch (\Exception $exception) {
            DB::rollback();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }
}
