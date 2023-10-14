<?php

namespace App\Http\Controllers\Merch\Style;

use App\Http\Controllers\Controller;
use App\Imports\FileImportProcess;
use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Validator, Excel, DB;

class StyleImportController extends Controller
{
    public function import(Request $request)
    {
        $result['type'] = 'error';
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls',
        ]);
        if (isset($validator) && $validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $result['message'] = $message;
            }
            return $result;
        }
        // dd($request->all());
        try {
            $values = [];
            $importSheets = Excel::toArray(new FileImportProcess, request()->file('file'));
            // dd($importSheets[0]);
            foreach ($importSheets as $pkey => $pages) {
                $data = $this->partWiseRow($pages);
                // make style
                $style_info = $this->makeStyleStructure($data['styleInfo']);

                dd($style_info);





                $rowKey = 0;
                $itemFlag = 0;
                $sheetFlag = 0;
                $dates = [];
                foreach ($pages as $key => $row) {
                    if($itemFlag == 0){
                        $row = array_map('trim', $row);
                    }
                    if (!empty(array_intersect(['Line', 'Buyer', 'MBM No.', 'Style', 'Item', 'PO'], $row))) {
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
                    if($itemFlag == 1){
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

                        /*if ($poIdKey == false) {
                            $msg = 'PO code';
                            $headFlag = 1;
                        }*/
                        if ($poKey == false) {
                            $msg = 'PO';
                            $headFlag = 1;
                        }
                        if ($lineKey == false) {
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
                        if ($headFlag == 0) {
                            if($row[$stlKey] != '' && $row[$ordKey] != '' && $row[$dateKey] != ''){
                                $details = [];
                                foreach ($dates as $pkey => $dData) {
                                    $target = (int)$row[$pkey]??0;
                                    if(is_numeric($target) && $target > 0){
                                        $details[] = [
                                            'plan_date' => $dData,
                                            'plan_target' => $target,
                                        ];
                                    }
                                }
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
                                $lineId = $getLine[$lineName]??'';
                                if($lineId == ''){
                                    $result['message'] = 'This Line('.$lineName.') Not Found In ERP';
                                    return $result;
                                }
                                $values[] = [
                                    'unit_id' => $request->unit,
                                    'line' => $row[$lineKey]??'',
                                    'line_id' => $lineId,
                                    'order_no' => $row[$ordKey]??'',
                                    'style_no' => $row[$stlKey]??'',
                                    'po_no' => $row[$poKey]??'',
                                    'po_id' => $row[$poIdKey]??'',
                                    'color_name' => $row[$clrKey]??'',
                                    'status' => $row[$statusKey]??'',
                                    'allocated_qty' => $row[$aQtyKey]??'',
                                    'input_date' => $inputDate,
                                    'manpower' => $row[$manKey]??'',
                                    'plan_eff' => $row[$planEffKey]??'',
                                    'sew_start' => $sewStDate,
                                    'sew_end' => $sewEnDate,
                                    'details' => $details
                                ];
                            }
                        }
                    }
                }
            }
            if ($sheetFlag == 1) {
                $result['message'] = $sheetErMes;
                return $result;
            }

            // check size qty
            if (count($values) == 0) {
                $result['message'] = 'Data not found!';
                return $result;
            }
            
            // 
            DB::beginTransaction();
            $getDate = array_unique(array_column($values, 'input_date'));
            $toDate = date('Y-m-d');
            // $toDate = date('Y-m-d', strtotime("2023-09-17"));
            $getPrePlan = DB::table('line_loading_plan')->select('id', 'unit_id', 'line_id', 'po_id', 'input_date')->where('unit_id', $request->unit)->get();
            $getPrePlanIds = array_column($getPrePlan->toArray(), 'id');
            // delete child info 
            DB::table('line_loading_target')->whereIn('line_loading_id', $getPrePlanIds)->delete();
            // DB::table('line_loading_target')->whereIn('line_loading_id', $getPrePlanIds)->where('plan_date', '>=', $toDate)->delete();
            DB::table('line_loading_plan')->where('unit_id', $request->unit)->delete();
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
            $dates = [date('Y-m-d', strtotime('-1 days')), date('Y-m-d')];
            // dd($dates);
            $ptUpdate = [];
            foreach ($dates as $key => $date) {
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
                        ->where('t.plan_date', $date)
                        ->orderBy('p.line', 'asc')
                        ->groupBy('p.line_id')
                        ->get()
                        ->keyBy('line_id');
                    
                    $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                        $p = (object)[];
                        $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                        $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                        $p->allocated_qty = $q->sum('allocated_qty')??0;
                        return $p;
                    });
                    foreach ($getSewing as $key => $ptSew) {
                        if(isset($lineWisePlan[$ptSew->hr_line_id])){
                            $allocated_qty = $lineWisePlan[$ptSew->hr_line_id]->allocated_qty??0;
                            $plan_target = $lineWisePlan[$ptSew->hr_line_id]->plan_target??0;
                            $manpower = $lineWisePlan[$ptSew->hr_line_id]->manpower??0;

                            $p = [
                                'number_worker' => $manpower,
                                'plan_target' => $plan_target,
                                'allocated_qty' => $allocated_qty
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

            if(count($ptUpdate) > 0){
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

            DB::commit();
            $result['type'] = 'success';
            $result['message'] = 'Successfully upload';
            return $result;
        } catch (\Exception $e) {
            dd($e->getMessage());
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function partWiseRow($pages)
    {
        $partFlag = 0;
        $styleInfo = [];
        $fabricInfo = [];
        $trimInfo = [];
        $otherInfo = [];
        $summaryInfo = [];
        $firstKey = 'PRODUCT DEVELOPER';
        foreach ($pages as $key => $row) {
            // if(in_array())
            $row = array_map(function($val) { return str_replace("\n", ' ', $val); }, $row);
            $row = array_map('trim', $row);
            $filterRow = array_values(array_filter($row));
            if(count($filterRow) > 0){
                if($partFlag == 0){
                    array_push($styleInfo, $filterRow);
                }elseif($partFlag == 1){
                    array_push($fabricInfo, $row);
                }elseif($partFlag == 2){
                    array_push($trimInfo, $row);
                }elseif($partFlag == 3){
                    array_push($otherInfo, $row);
                }elseif($partFlag == 4){
                    array_push($summaryInfo, $row);
                }
            }
            
            if (!empty(array_intersect(['PRODUCT DEVELOPER'], $row))) {
                $partFlag = 1;
            }
            if (!empty(array_intersect(['TOTAL MATERIAL COST'], $row))) {
                $partFlag = 2;
            }
            if (!empty(array_intersect(['TOTAL L&P COST'], $row))) {
                $partFlag = 3;
            }
            if (!empty(array_intersect(['TOTAL OTHERS COST'], $row))) {
                $partFlag = 4;
            }
            if (!empty(array_intersect(['TOTAL QUOTED FOB'], $row))) {
                $partFlag = 5;
            }
        }

        return [
            'styleInfo' =>$styleInfo,
            'fabricInfo' =>$fabricInfo,
            'trimInfo' =>$trimInfo,
            'otherInfo' =>$otherInfo,
            'summaryInfo' =>$summaryInfo,
        ];
    }

    public function makeStyleStructure($styleInfo)
    {
        $style = [];

        foreach ($styleInfo as $key => $stl) {
            $seasonKey = array_search('SEASON / DEVELOPMENT STAGE', $stl);
            if ($seasonKey !== false) {
                $seasonName = $stl[$seasonKey+1]??'';
                $style['season_name'] = trim(str_replace('SMS', '', $seasonName));
            }
            $vendorKey = array_search('VENDOR', $stl);
            if ($vendorKey !== false) {
                $style['stl_garment_description'] = $stl[$vendorKey+1]??'';
            }
            $dateKey = array_search('DATE', $stl);
            if ($dateKey !== false) {
                $date = $stl[$dateKey+1]??'';
                if($date != ''){
                    $style['stl_year'] = Carbon::createFromFormat('d/m/Y', $date)->format('Y');
                }
            }
            $stl2Key = array_search('STYLE NAME', $stl);
            if ($stl2Key !== false) {
                $style['stl_description'] = $stl[$stl2Key+1]??'';
            }
            $cooKey = array_search('COO', $stl);
            if ($cooKey !== false) {
                $style['product_type'] = $stl[$cooKey+1]??'';
            }
            $conPersonKey = array_search('CONTACT PERSON', $stl);
            if ($conPersonKey !== false) {
                $style['garment_type'] = $stl[$conPersonKey+1]??'';
            }
            $genderKey = array_search('GENDER', $stl);
            if ($genderKey !== false) {
                $style['gender'] = $stl[$genderKey+1]??'';
            }
            $washKey = array_search('WASH', $stl);
            if ($washKey !== false) {
                $style['wash_name'] = $stl[$washKey+1]??'';
                $style['wash_flag'] = strpos($style['wash_name'], 'No wash') !== false?0:1;
            }
            $stlKey = array_search('SFC', $stl);
            if ($stlKey !== false) {
                $stl_data = $stl[$stlKey+1]??'';
                $style['stl_data'] = $stl_data != ''?explode(',', $stl_data):[];
                
                // dd($sltName);
            }
        }
        $style_info = [];
        // dd($style, $styleInfo);
        $sltNameMulti = $style['stl_data'];
        if(count($sltNameMulti) > 0){
            unset($style['stl_data']);
            $slt1st = explode("-", $sltNameMulti[0]);
            $style['stlPreFix'] = $slt1st[0].'-'.$slt1st[1];
            
            $style['stl_no'] = $sltNameMulti[0];
            $style_info[] = $style;
            if(count($sltNameMulti) > 0){
                for ($i=1; $i < count($sltNameMulti); $i++) { 
                    // $sltNameMulti[$i] = $style['stlPreFix'].'-'.$sltNameMulti[$i];
                    $style['stl_no'] = $style['stlPreFix'].'-'.$sltNameMulti[$i];
                    $style_info[] = $style;
                }
            }
        }
        return $style_info;
    }
}
