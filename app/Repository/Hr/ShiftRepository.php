<?php

namespace App\Repository\Hr;

use App\Models\Employee;
use App\Models\Hr\Shift;
use DB;

class ShiftRepository 
{
	public function __construct()
	{

	}


	public function getTodayShift()
	{
		
	}

	public function store($request)
	{
		
		foreach($request->hr_shift_unit_id as $key => $unit)
        {
        	DB::beginTransaction();
        	try{
	            $shift = $this->storeShift($request, $unit);

	            if($shift->id){

	                // entry bill
	                $this->attachBill($request->bill_type, $shift->id);
	                
	                // enter extra rules
	                if(isset($request->break_rule) && count($request->break_rule) > 0){
	                    $break_rule = [];
	                    foreach($request->break_rule as $k => $br){
	                        $break_rule[$k] = [
	                            'hr_shift_id' => $shift->id,
	                            'days' => isset($br['days'])?$br['days']:null,
	                            'designations' => isset($br['designations'])?$br['designations']:null,
	                            'break_time' => isset($br['break_time'])?$br['break_time']:null,
	                            'break_time_start' => isset($br['break_start'])?$br['break_start']:null,
	                            'start_date' => isset($br['start_date'])?$br['start_date']:null,
	                            'end_date' => isset($br['end_date'])?$br['start_date']:null
	                        ];
	                    }
	                    DB::table('hr_shift_custom_break')->insert($break_rule);
	                    
	                }

	                // enter extra break

	            }
				DB::commit();
			}catch(\Exception $e){
				DB::rollback();
			}
        }

		
	}


	public function storeShift($request, $unit)
	{
		$shift = new Shift(); 
        $shift->hr_shift_unit_id  = $unit;
        $shift->hr_shift_name     = $request->hr_shift_name;
        $shift->hr_shift_name_bn  = $request->hr_shift_name_bn??null;
        $shift->hr_shift_code     = $this->generateShiftCode($unit, $request->hr_shift_name);
        $shift->hr_shift_start_time = $request->hr_shift_start_time;
        $shift->hr_shift_end_time = $request->hr_shift_end_time;
        $shift->hr_shift_break_time = $request->hr_shift_break_time;
        $shift->hr_shift_break_start = $request->hr_default_break_start;
        $shift->hr_shift_default = $request->hr_shift_default??0;
        $shift->ot_status = $request->ot_status??0;
        $shift->ot_shift = $request->ot_shift??null;
        $shift->created_by = auth()->id();
        $shift->save();

        return $shift;

	}

	public function attachBill($bills, $shift_id)
	{
		if(isset($bills) && count($bills) > 0){
            $bill = [];
            foreach($bills as $k => $bl){
                $bill[$k]['hr_shift_id'] = $shift_id;
                $bill[$k]['hr_bill_type_id'] = $bl;
            }
            DB::table('hr_shift_bills')->insert($bill);
        }

	}

	protected function generateShiftCode($unit, $name)
	{
		$words = preg_split("/\s+/", $name);
        $acronym = '';
        foreach ($words as $w) {
            $acronym .= $w[0];
        }
        return 'U'.$unit.$acronym;
	}
}