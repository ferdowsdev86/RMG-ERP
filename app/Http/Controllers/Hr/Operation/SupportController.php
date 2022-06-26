<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Repository\Hr\PartialSalaryRepository;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    protected $partialSalaryRepository;

    public function __construct(PartialSalaryRepository $partialSalaryRepository)
    {
        $this->partialSalaryRepository = $partialSalaryRepository;
    }

    public function index()
    {
        return view('hr.operation.support.index');
    }

    public function typeWise($type)
    {
        $data['type'] = $type;
        $data['units'] = collect(unit_by_id())->sortBy('hr_unit_id')->pluck('hr_unit_name', 'hr_unit_id');
        unset($data['units'][4], $data['units'][5]);
        return view('hr.operation.support.report', $data);
    }

    public function process(Request $request)
    {
        $input = $request->all();
        $data = array();
        if($input['type'] == 'attendance'){
            $data = $this->getAttendance($input);
        }elseif($input['type'] == 'maternity-active'){
            $data = $this->getMaternity($input);
        }elseif($input['type'] == 'holiday-roster'){
            $data = $this->getHolidayRoster($input);
        }elseif($input['type'] == 'shift-issue'){
            $data = $this->getShiftAssign($input);
        }elseif($input['type'] == 'lefty-process'){
            $data = $this->getLeftyProcess($input);
        }
        return $data;
    }

    public function getAttendance($params)
    {
        $tableName = get_att_table($params['unit']).' AS a';
        if($params['unit'] == 1){
            $unit = [1,4,5];
        }else{
            $unit = [$params['unit']];
        }

        $fromDate = $params['from_date'];
        $toDate = $params['to_date'];
        $unit = unit_by_id();
        $location = location_by_id();
        $department = department_by_id();
        $section = section_by_id();
        $subSection = subSection_by_id();
        $designation = designation_by_id();
        $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_name', 'associate_id', 'as_unit_id', 'as_location', 'as_department_id', 'as_section_id', 'as_subsection_id', 'as_designation_id', 'as_status', 'as_ot','as_doj', 'as_emp_type')
                ->whereIn('as_unit_id', $unit)
                ->whereNotIn('as_status', [0])
                ->get()
                ->keyBy('as_id');

        $getAtt = DB::table($tableName)
                ->select()
                ->whereBetween('in_date', [$fromDate, $toDate])
                ->orderBy('in_date')
                ->get();
        // $data = collect($getAtt)->map(function($q)use($getEmp, $unit, $location, $department, $section, $subSection, $designation){
        //     $q->
        // });


        $data = DB::select("SELECT b.associate_id as 'Associate ID', b.as_name as 'Name', b.as_oracle_code as 'Oracle ID',
            u.hr_unit_short_name as 'Unit',
            loc.hr_location_name as 'Location',
            d.hr_designation_name as 'Designation',
            dp.hr_department_name as 'Department',
            s.hr_section_name as 'Section',
            sb.hr_subsec_name as 'Subsction', 
            f.hr_floor_name as 'Floor',l.hr_line_name AS 'Line',
            b.as_doj AS 'DOJ', 
            et.hr_emp_type_name AS 'Type',
            CASE when as_ot = 0 THEN 'Non OT' when as_ot = 1 THEN 'OT' END AS 'OT',
            CASE when as_status = 1 THEN 'Active' when as_status = 2 THEN 'Resign' when as_status = 5 THEN 'Left' when as_status = 6 THEN 'Maternity' END AS 'Status',
            sft.hr_shift_name as 'Shift Name',
            sft.hr_shift_start_time as 'Shift Start',
            sft.hr_shift_end_time AS 'Shift End',
            sft.hr_shift_break_time AS 'Shift Break',
            a.in_date AS 'Date', a.in_time AS 'In Time', a.out_time as 'Out Time', a.ot_hour as 'OT'
            from $tableName 
            left join hr_as_basic_info as b on a.as_id = b.as_id 
            left join hr_location as loc on b.as_location = loc.hr_location_id
            left join hr_unit as u on b.as_unit_id = u.hr_unit_id
            left join hr_department as dp on b.as_department_id = dp.hr_department_id
            left join hr_designation as d on b.as_designation_id = d.hr_designation_id
            left join hr_section as s on b.as_section_id = s.hr_section_id
            left join hr_emp_type et  on et.emp_type_id  = b.as_emp_type_id 
            left join hr_subsection as sb on b.as_subsection_id = sb.hr_subsec_id
            left join hr_floor as f on b.as_floor_id = f.hr_floor_id
            left join hr_line as l on b.as_line_id = l.hr_line_id
            left join hr_shift as sft on a.hr_shift_code = sft.hr_shift_code
            where a.in_date >= $fromDate and a.in_date <= $toDate and b.as_unit_id in (1,4,5) AND a.remarks != 'DSI'");
        return $data;
    }

    public function getMaternity($params)
    {
        $data['type'] = 'error';
        try {
            $fromDate = $params['from_date'];
            $toDate = $params['to_date'];
            
            $leaveEnd = DB::table('hr_maternity_leave')
                ->select('associate_id', 'leave_to')
                ->where('leave_to','>=',$fromDate)
                ->where('leave_to','<=',$toDate)
                ->get();
            $data['value'] = '';
            foreach($leaveEnd as $k => $lv){
                $date = Carbon::parse($lv->leave_to)->addDay()->toDateString();
                $u = DB::table('hr_as_basic_info')
                ->where('associate_id', $lv->associate_id)
                ->where('as_status', 6)
                ->update([
                    'as_status' => 1,
                    'as_status_date' => $date
                ]);
                if($u == 1){
                    $data['value'] .= '<p>'.$lv->associate_id.' Successfully Active On - '.$date.' </p>';
                }
            }
            if($data['value'] == ''){
                $data['value'] = 'No Maternity Employee Found';
            }
            $data['type'] = 'success';
            $data['message'] = 'Successfully Maternity Active';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function getHolidayRoster($params)
    {
        $data['type'] = 'error';
        try {
            $data['value'] = '';
            
            $fromDate = date('Y-m-d', strtotime($params['month_year'].'-01'));
            $year = date('Y', strtotime($fromDate));
            $month = date('m', strtotime($fromDate));
            $yearMonth = date('Y/m', strtotime($fromDate));

            $dayCount = date('t', strtotime($fromDate));
            $date_by_day = [];
            for ($i = 1; $i <= $dayCount; $i++) {
                $date = $yearMonth.'/'.$i;
                $date = date('Y-m-d', strtotime($date));
                $day = date('D', strtotime($date));
                $date_by_day[$day][] = $date;
            }
            
            $holiday = DB::table('hr_roaster_holiday as r')
                ->select('r.*','b.associate_id')
                ->where('b.shift_roaster_status', 1)
                ->leftJoin('hr_as_basic_info as b','b.as_id','r.as_id')
                ->get();

            $holidays = collect($holiday)
                            ->groupBy('day');
           
            $exists = DB::table('holiday_roaster')
                ->select(
                    DB::raw("CONCAT(date,as_id) AS pp"),
                    'remarks'
                )
                ->where('month', $month)
                ->where('year', $year)
                ->get()
                ->keyBy('pp');
            
            $ins = [];
            foreach ($holidays as $key => $emp) {
                foreach ($emp as $k1 => $h) {
                    if(isset($date_by_day[$key])){ 
                        
                        foreach ($date_by_day[$key] as $k => $v) {
                            
                            if(!isset($exists[$v.$h->associate_id])){

                                $ins[] = array(
                                    'year'  => $year,
                                    'month' => $month,
                                    'as_id' => $h->associate_id,
                                    'date'  =>  $v,
                                    'remarks'   => 'Holiday',
                                    'status' => 1
                                );
                                
                                // $data['value'] .= '<p>'.$h->associate_id.' Successfully Holiday On - '.$v.' </p>';
                            }
                        }
                        // if(date('d') > 1){
                        //     DB::table('hr_absent')->where('associate_id',$h->associate_id)->whereIn('date', $date_by_day[$key])->delete();
                        // }
                    }
                }
            }
            if(count($ins) > 0){
                $chunk = collect($ins)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('holiday_roaster')->insertOrIgnore(collect($n)->toArray());
                }
            }else{
                $data['value'] = 'No Holiday Employee Found';
            }
            
            $data['type'] = 'success';
            $data['message'] = 'Successfully Holiday Active';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function getShiftAssign($params)
    {
        $data['type'] = 'error';
        try {
            $fromDate = date('Y-m-d', strtotime($params['month_year'].'-01'));
            $endDate = date('Y-m-t', strtotime($fromDate));
            $end = date('t', strtotime($fromDate));

            $section = section_by_id();
            $department = department_by_id();
            $d = [];
            
            $aunit = $params['unit'];
            
            if($aunit == 1){
                $uniti = [1,4,5];
            }else{
                $uniti = [$aunit];
            }
            
            $tb = get_att_table($aunit);
            $tbm =  $tb.' AS m';
            
            $getBasic = DB::table('hr_as_basic_info')
            ->whereIn('as_unit_id', $uniti)
            ->where('as_status', 1)
            ->pluck('as_id');

            $getat = [];
            for($i=1; $i<=$end; $i++) {
                $getData = DB::table($tbm)
                ->select('ba.associate_id', 'ba.as_oracle_code', 'ba.as_department_id', 'ba.as_section_id', 'ba.as_name','m.*', 'b.hr_shift_end_time', 'b.hr_shift_start_time', 'b.hr_shift_break_time')
                ->where('m.in_date', $params['month_year'].'-'.$i)
                ->whereIn('m.as_id', $getBasic)
                ->leftJoin('hr_shift AS b', function($q){
                    $q->on('b.hr_shift_code', 'm.hr_shift_code');
                })
                ->leftJoin('hr_as_basic_info AS ba', function($q){
                    $q->on('ba.as_id', 'm.as_id');
                })
                ->whereNotNull('m.out_time')
                ->whereNotNull('m.in_time')
                ->where('m.remarks', '!=', 'DSI')
                // ->where('m.ot_hour', 0)
                ->get();

                
                foreach ($getData as $data) {
                    
                    $punchIn = $data->in_time;
                    $shiftIntime = date('Y-m-d', strtotime($punchIn)).' '.$data->hr_shift_start_time;
                    $otDiff = (strtotime($punchIn)) - (strtotime($shiftIntime));
                    if($otDiff > 18000){
                        $getat[$data->as_id.' '.$data->in_date] = $data;
                    }
                }
               
            }

            foreach ($getat as $att) {
                
                $d[] = array(
                    'Oracle Id' => $att->as_oracle_code,
                    'Associate Id' => $att->associate_id,
                    'Name' => $att->as_name,
                    'Department' => $department[$att->as_department_id]['hr_department_name']??'',
                    'Section' => $section[$att->as_section_id]['hr_section_name']??'',
                    'Date' =>  date('m/d/Y', strtotime($att->in_date)),
                    'In Time' => date('H:i:s', strtotime($att->in_time)),
                    'Out Time' => date('H:i:s', strtotime($att->out_time)),
                );
            }


            if($data['value'] == ''){
                $data['value'] = 'No Maternity Employee Found';
            }
            $data['type'] = 'success';
            $data['message'] = 'Successfully Maternity Active';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function getLeftyProcess($params)
    {
        $data['type'] = 'error';
        try {
            $yearMonth = $params['month_year'];
            $startDate = date('Y-m-d', strtotime($yearMonth.'-01'));
            $endDate = date('Y-m-t', strtotime($startDate));
            $tableName = get_att_table($params['unit']).' AS a';

            $benefits = DB::table('hr_benefits')
                ->select('ben_as_id')
                
                ->get()->keyBy('ben_as_id');

            $query = DB::table('hr_as_basic_info')
                ->select();
                if($params['unit'] == 1){
                    $query->whereIn('as_unit_id', [1,4,5]);
                }else{
                    $query->where('as_unit_id', $params['unit']);
                }
                $query->whereBetween('as_status_date', [$startDate, $endDate])
                ->whereIn('as_status', [2,5]);


            
            $data = DB::table($tableName)
                ->select('b.associate_id', DB::raw('max(in_date) as in_date'))
                ->leftJoin('hr_as_basic_info as b','b.as_id','a.as_id')
                ->where('in_date', '>=', $startDate)
                ->where('in_date', '<=', $endDate)
                ->whereIn('b.as_status',[2,5])
                ->where('b.as_status_date', '<=', $endDate)
                ->groupBy('a.as_id')
                ->pluck('in_date','associate_id');
            
            $leave = DB::table('hr_leave')
                ->select('leave_ass_id', DB::raw('max(leave_to) as in_date'))
                ->where('leave_to','>=', $startDate)
                ->whereIn('leave_ass_id', collect($data)->keys()->toArray())
                ->groupBy('leave_ass_id')
                ->pluck('in_date', 'leave_ass_id');
            
            $datas = Employee::whereIn('associate_id', collect($data)->keys()->toArray())
                ->leftJoin('hr_benefits as ben', 'hr_as_basic_info.associate_id','ben.ben_as_id')
                ->get();
                
                
            $ids = collect($datas)->pluck('associate_id');

            $ben = DB::table('hr_all_given_benefits')
                ->whereIn('associate_id',$ids)
                ->groupBy('associate_id')
                ->get()
                ->keyBy('associate_id');

            $data['value'] = '';
            foreach ($datas as $key => $v) {
                $dt = $data[$v->associate_id];
                if(isset($leave[$v->associate_id])){
                    if($leave[$v->associate_id] >  $dt ){
                        $dt = $leave[$v->associate_id];
                    }
                }
                // check holiday
                $dt = $this->isHoliday($v->associate_id, $dt);
                
                if($v->shift_roaster_status == 0){
                    $dt = $this->isGlobalHoliday($v->as_unit_id, $dt);
                }
                
                $sp = clone $this->partialSalaryRepository;
                $pq = $sp->process($v, $dt ,$v->as_status);
                $h[$v->associate_id] = $pq->status.'-'.$dt;
                
                if(isset($ben[$v->associate_id])){
                    $ldt = $ben[$v->associate_id]->status_date??$dt;

                    if($dt >=  $ldt || $v->as_status == 2){
                        $ldt = Carbon::parse($dt)->addDay()->toDateString();
                    }
                    DB::table('hr_as_basic_info')
                        ->where('as_id', $v->as_id)
                        ->update(['as_status_date' => $ldt]);

                   
                    DB::table('hr_all_given_benefits')
                        ->where('associate_id', $v->associate_id)
                        ->update(
                            [
                                'status_date' => $ldt,
                                'salary_date' => $dt 
                            ]
                        );
                    $data['value'] .= '<p>'.$v->associate_id.' - Last date of salary On - '.$dt.' </p>';

                }
            }
            
            if($data['value'] == ''){
                $data['value'] = 'No Lefty Employee Found';
            }
            $data['type'] = 'success';
            $data['message'] = 'Successfully Lefty process';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function isHoliday($associateId, $date){
        $ndate = Carbon::parse($date)->addDay()->toDateString(); 
        $dt = DB::table('holiday_roaster')
          ->where('date', $ndate)
          ->where('as_id', $associateId)
          ->whereIn('remarks', ['Holiday', 'OT'])
          ->first();
          
        if($dt){
            return $this->isHoliday($associateId, $ndate);
        }else{
            return $date;
        }
    }
    
    public function isGlobalHoliday($unit, $date){
        $ndate = Carbon::parse($date)->addDay()->toDateString(); 
        $dt = DB::table('hr_yearly_holiday_planner')
          ->where('hr_yhp_dates_of_holidays', $ndate)
          ->where('hr_yhp_unit', $unit)
          ->whereIn('hr_yhp_open_status', [0,2])
          ->first();
          
        if($dt){
            return $this->isGlobalHoliday($unit, $ndate);
        }else{
            return $date;
        }
    }
}
