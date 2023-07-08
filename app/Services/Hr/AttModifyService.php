<?php

namespace App\Services\Hr;

use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Support\Facades\Schema;
use DB;
use Carbon\Carbon;

class AttModifyService
{
	public function processDataModify($unit, $date)
	{
		$get = $this->attTransfer($unit, $date);
		$modify = $this->dataModify($unit, $date);
        return 'success';
	}

	public function attTransfer($unit, $startDate, $endDate=null)
    {
    	$tableName = get_att_table($unit);
        $table_columns = Schema::getColumnListing($tableName);
        $exclude_columns = ['id'];
        // $select = array_diff($table_columns, (array) $exclude_columns);
        $select = $table_columns;
        $startDate = date('Y-m-d', strtotime($startDate));
        if($endDate==null){
        	$endDate = $startDate;
        }else{
        	$endDate = date('Y-m-d', strtotime($endDate));
        }
        $getTemp = DB::table('hr_att_temp')
        	->select(DB::raw('CONCAT_WS("-", in_date, as_id) AS key_id'), 'id', 'in_date', 'in_time', 'out_time', 'ot_hour', 'hr_shift_code', 'late_status', 'line_id', 'o_time', 'late_start', 'break_minute', 'shift_start', 'shift_end', 'night_flag')
        	->whereBetween('in_date', [$startDate, $endDate])
        	->get()
        	->keyBy('key_id');
        $getAttendance = DB::table($tableName)->select($select)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->whereNotIn('remarks', ['OM', 'DOM', 'BOM'])
            ->get()
            ->toArray();
        $insertAtt = [];
        $updateAtt = [];
        foreach ($getAttendance as $key => $value) {
        	if(isset($getTemp[$value->in_date.'-'.$value->as_id])){
        		$preAtt = $getTemp[$value->in_date.'-'.$value->as_id];
        		if(($value->in_time != $preAtt->in_time) || ($value->out_time != $preAtt->out_time)){
                    $attId = $value->id;
        			unset($value->key_id, $value->id, $value->in_date, $value->created_at, $value->updated_by, $value->created_by, $value->updated_at, $value->as_id);
                    $p = (array)$value;
	                $updateAtt[] = [
	                    'data' => $p,
	                    'keyval' => $attId
	                ];
        		}
        	}else{
                unset($value->id);
        		$insertAtt[] = (array)$value;
        	}
        }
        // dd($insertAtt, $updateAtt);
        // dd(count($getAttendance));
        if(count($insertAtt) > 0){
        	$chunked = array_chunk($insertAtt, 300);
	        foreach ($chunked as $key => $insert) {
	            DB::table('hr_att_temp')->insertOrIgnore($insert);
	        }
        }

        if(count($updateAtt) > 0){
        	$chunked = array_chunk($updateAtt, 100);
	        foreach ($chunked as $key => $update) {
	            if(count($update) > 0){
	                (new QueryExtra)
	                ->table('hr_att_temp')
	                ->whereKey('id')
	                ->bulkup($update);
	            }
	        }
        }
        
        return count($insertAtt).'-'.count($updateAtt);
    }

    public function dataModify($unit, $startDate, $endDate=null)
    {
        $shift_out_limit = 4;
        $startDate = date('Y-m-d', strtotime($startDate));
        if($endDate==null){
        	$endDate = $startDate;
        }else{
        	$endDate = date('Y-m-d', strtotime($endDate));
        }
        $tableName = get_att_table($unit);
        $getAttendance = DB::table($tableName)
            ->select('id', 'as_id', 'in_date', 'in_time', 'out_time', 'hr_shift_code', 'ot_hour', 'remarks')
            ->whereBetween('in_date', [$startDate, $endDate])
            // ->where('ot_hour', '>', 4)
            ->get()
            ->toArray();
        // dd(($getAttendance));
        $getShiftCode = collect($getAttendance)->pluck('hr_shift_code')->unique();
        $getShiftMaster = DB::table('hr_shift')
            ->select('hr_shift_id', 'hr_shift_code', 'hr_shift_start_time', 'hr_shift_end_time', 'hr_shift_break_time', 'hr_shift_night_flag')
            ->whereIn('hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        // dd($getShiftMaster);
        $getShiftHistory = DB::table('hr_shift_history as h')
            ->select('h.hr_shift_id', 'h.hr_shift_code', 'h.hr_shift_start_time', 'h.hr_shift_end_time', 'h.hr_shift_break_time', 's.hr_shift_night_flag')
            ->leftJoin('hr_shift as s', 'h.hr_shift_id', 's.hr_shift_id')
            ->whereIn('h.hr_shift_code', $getShiftCode)
            ->get()
            ->keyBy('hr_shift_code');
        $getShiftData = array_merge($getShiftMaster->toArray(), $getShiftHistory->toArray());
        $extraBreak = DB::table('hr_shift_extra_break')
            ->where('start_date', '>', '2023-03-22')
            ->whereIn('hr_shift_id', array_column($getShiftData, 'hr_shift_id'))
            ->get()
            ->keyBy('hr_shift_id');
        $data = [];
        foreach ($getAttendance as $q) {
            $shift = $getShiftData[$q->hr_shift_code];
            $shiftId = $shift->hr_shift_id;
            $extra_break = $extraBreak[$shiftId]??'';
            $inDate = $q->in_date;
            $outDate = $q->in_date;
            $shift_out = $shift->hr_shift_end_time;
            if($shift->hr_shift_night_flag == '1'){
                $outDate = date('Y-m-d', strtotime('+1 day', strTotime($outDate)));
            }
            $shiftDate = $outDate.' '.$shift_out;
            $outTime = Carbon::parse($shiftDate)->addMinutes($shift->hr_shift_break_time)->format('Y-m-d H:i:s');
            $f_out_time = Carbon::parse($outTime)->addHours($shift_out_limit)->format('Y-m-d H:i:s');
            if($extra_break != '' && $inDate >= $extra_break->start_date && $inDate <= $extra_break->end_date){
                $extra_start = $outDate.' '.$extra_break->hr_break_start_time;
                $extra_end = Carbon::parse($extra_start)->addMinutes($extra_break->hr_shift_break_time)->format('Y-m-d H:i:s');
                if($f_out_time >= $extra_start && $f_out_time <= $extra_end){
                    $f_out_time = Carbon::parse($f_out_time)->addMinutes($extra_break->hr_shift_break_time)->format('Y-m-d H:i:s');
                }
            }
            if($q->out_time > $f_out_time){
                $addMin = Carbon::parse($f_out_time)->subSeconds(rand(0,539))->format('Y-m-d H:i:s');
                $q->o_time = $q->out_time;
                $q->out_time = $addMin;
                if($q->ot_hour > 0){
                    $q->new_ot = 4;
                }else{
                    $q->new_ot = 0;
                }
                if($q->remarks == 'BM'){
                    $q->remarks = 'BOM';
                }elseif($q->remarks == 'DSI'){
                    $q->remarks = 'DOM';
                }else{
                    $q->remarks = 'OM';
                }
                
                $p = [
                    'o_time' => $q->o_time,
                    'out_time' => $q->out_time,
                    'ot_hour' => $q->new_ot,
                    'remarks' => $q->remarks
                ];
                // $data[$q->id] = $p;
                $data[] =
                [
                    'data' => $p,
                    'keyval' => $q->id
                ];
            }
        }
        // dd($data);
        $chunked = array_chunk($data, 100);
        foreach ($chunked as $key => $update) {
            if(count($update) > 0){
                (new QueryExtra)
                ->table($tableName)
                ->whereKey('id')
                ->bulkup($update);
            }
        }
        return count($data);
        return 'success';
        
    }
}