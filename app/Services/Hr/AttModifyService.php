<?php

namespace App\Services\Hr;

use Illuminate\Support\Facades\Schema;
use DB;

class AttModifyService
{
	public function processDataModify($unit, $date)
	{
		$get = $this->attTransfer($unit, $date);
		dd($get);
	}

	public function attTransfer($unit, $startDate, $endDate=null)
    {
    	$tableName = get_att_table($unit);
        $table_columns = Schema::getColumnListing($tableName);
        $exclude_columns = ['id'];
        $select = array_diff($table_columns, (array) $exclude_columns);
        $startDate = date('Y-m-d', strtotime($startDate));
        if($endDate==null){
        	$endDate = $startDate;
        }else{
        	$endDate = date('Y-m-d', strtotime($endDate));
        }
        $getTemp = DB::table('hr_att_temp')
        	->select(DB::raw('CONCAT_WS("-", in_date, as_id) AS key_id'), 'id')
        	->whereBetween('in_date', [$startDate, $endDate])
        	->get();
        $getAttendance = DB::table($tableName)->select($select)
            ->whereBetween('in_date', [$startDate, $endDate])
            ->whereNotIn('remarks', ['OM', 'DOM', 'BOM'])
            ->get()
            ->toArray();
        dd($getAttendance);
        // dd(count($getAttendance));
        $chunked = array_chunk($getAttendance, 300);
        foreach ($chunked as $key => $insert) {
            DB::table('hr_att_temp')->insertOrIgnore($insert);
        }
        return count($getAttendance);
    }
}