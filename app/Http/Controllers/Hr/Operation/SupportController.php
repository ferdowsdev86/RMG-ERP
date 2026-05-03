<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use App\Imports\Merch\PoFileImport;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\BillType;
use App\Repository\Hr\PartialSalaryRepository;
use App\Services\Hr\AttModifyService;
use Carbon\Carbon;
use DB, Validator, Excel;
use Illuminate\Http\Request;
use Rap2hpoutre\FastExcel\FastExcel;

class SupportController extends Controller
{
    protected $partialSalaryRepository;
    protected $attModifyService;

    public function __construct(PartialSalaryRepository $partialSalaryRepository, AttModifyService $attModifyService)
    {
        $this->partialSalaryRepository = $partialSalaryRepository;
        $this->attModifyService = $attModifyService;
    }

    public function index()
    {
        return view('hr.operation.support.index');
    }

    public function typeWise($type)
    {
        $data['type'] = $type;
        if($type == 'tiffin-dinner'){
            $data['units'] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [1,10,3])->sortBy('hr_unit_id')->pluck('hr_unit_name', 'hr_unit_id');
            $data['bill_type'] = collect(bill_type_by_id());
            /*$data['units'] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [1,2,3])->sortBy('hr_unit_id')->values();
            $data['from_date'] = date('Y-m-d');
            $data['to_date'] = date('Y-m-d');
            $data['max_date'] = date('Y-m-d');
            $data['bill_type'] = BillType::get();
            return view('hr.operation.support.tiffin-process', compact('data'));*/
        }elseif($type == 'holiday-roster'){
            $data['units'] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [2,3])->sortBy('hr_unit_id')->pluck('hr_unit_name', 'hr_unit_id');
        }else{
            $data['units'] = collect(unit_authorization_by_id())->sortBy('hr_unit_id')->pluck('hr_unit_name', 'hr_unit_id');
            unset($data['units'][4], $data['units'][5]);
        }
        if(in_array($type, ['rocket-account', 'attendance-excel'])){
            return view('hr.operation.support.report_submit', $data);
        }
        if($type == 'ot-modify'){
            $data['units'] = collect(unit_authorization_by_id())->whereIn('hr_unit_id', [2,8])->sortBy('hr_unit_id')->pluck('hr_unit_name', 'hr_unit_id');
            return view('hr.operation.support.incrementally_index', $data);
        }
        return view('hr.operation.support.report', $data);
    }

    public function process(Request $request)
    {
        $input = $request->all();
        $data = array();
        if($input['type'] == 'maternity-active'){
            $data = $this->getMaternity($input);
        }elseif($input['type'] == 'holiday-roster'){
            $data = $this->getHolidayRoster($input);
        }elseif($input['type'] == 'shift-issue'){
            $data = $this->getShiftIssue($input);
        }elseif($input['type'] == 'lefty-process'){
            $data = $this->getLeftyProcess($input);
        }elseif($input['type'] == 'tiffin-dinner'){
            $data = $this->getTiffinDinnerProcess($input);
        }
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
            if($params['unit'] == null){
                return "Unit fields required!";
            }
            $monthYearEx = explode('-', $params['month_year']);
            $checkL['month'] = $monthYearEx[1];
            $checkL['year'] = $monthYearEx[0];
            $checkL['unit_id'] = $params['unit'];
            $checkLock = monthly_activity_close($checkL);
            $getUnit = collect(unit_by_id());
            $unitName = $getUnit[$params['unit']]['hr_unit_name'];
            if($checkLock == 1){
                return 'Month of '.$params['month_year'].' '.$unitName.' Salary Already Lock!';
            }
            $unit = $params['unit'];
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
                ->whereIn('b.as_unit_id', [$unit])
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
                                
                            }
                        }
                    }
                }
            }
            if(count($ins) > 0){
                $chunk = collect($ins)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('holiday_roaster')->insertOrIgnore(collect($n)->toArray());
                }
                $data['value'] = 'Holiday Roaster Successfully Assign for roaster employee';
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

    public function getShiftIssue($params)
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
            ->select('as_id', 'associate_id', 'as_name', 'as_oracle_code', 'as_department_id', 'as_section_id')
            ->whereIn('as_unit_id', $uniti)
            ->whereNotIn('as_status', [0])
            ->get()
            ->keyBy('as_id');
            $res = [];
            $getat = DB::table($tbm)
                ->select('as_id', 'in_date', 'in_time', 'out_time','shift_start', 'shift_end', 'ot_hour', 'break_minute')
                ->addSelect(DB::raw('TIMESTAMPDIFF(minute, shift_start, in_time) as duration'))
                ->whereBetween('m.in_date', [$fromDate, $endDate])
                ->whereNotNull('m.in_time')
                // ->whereNotNull('m.out_time')
                ->where('m.remarks', '!=', 'DSI')
                ->having('duration', '>', 300)
                ->get();
            foreach ($getat as $att) {
                $emp = $getBasic[$att->as_id]??'';
                if($emp != ''){
                    $res[] = array(
                        'erp_id' => $emp->associate_id,
                        'name' => $emp->as_name,
                        'department' => $department[$emp->as_department_id]['hr_department_name']??'',
                        'section' => $section[$emp->as_section_id]['hr_section_name']??'',
                        'in_date' =>  $att->in_date,
                        'shift_start' => date('H:i:s', strtotime($att->shift_start)),
                        'shift_end' => date('H:i:s', strtotime($att->shift_end)),
                        'break_minute' => $att->break_minute,
                        'in_time' => date('H:i:s', strtotime($att->in_time)),
                        'out_time' => date('H:i:s', strtotime($att->out_time)),
                        'ot' => $att->ot_hour,
                    );
                }
            }

            $data['type'] = 'success';
            if(count($res) == 0){
                $data['message'] = 'No record found!';
                $data['value'] = 'No shift issue found!';
                return $data;
            }else{
                return view('hr.operation.support.shift_issue', compact('res'));
            }
            
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function getLeftyProcess($params)
    {
        if($params['unit'] == null){
            return 'Unit fields required!';
        }
        if($params['month_year'] == null){
            return 'Month Year fields required!';
        }
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            
            $yearMonth = $params['month_year'];
            $startDate = date('Y-m-d', strtotime($yearMonth.'-01'));
            $endDate = date('Y-m-t', strtotime($startDate));
            
            $tb = get_att_table($params['unit']);
            $tbm =  $tb.' AS a';

            $data = DB::table($tbm)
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
            $h = [];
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
                
                //return $dt;
                $sp = clone $this->partialSalaryRepository;
                $pq = $sp->process($v, $dt ,$v->as_status);
                $h[$v->associate_id] = $pq->status.'-'.$dt;
                //dd($pq);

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

                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['value'] = 'Successfully Lefty process done';
            $data['message'] = 'Successfully Lefty process';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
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

    public function getTiffinDinnerProcess($params)
    {
        $data['type'] = 'error';
        if($params['unit'] == null){
            $data['message'] = 'Unit fields required!';
            return $data;
        }elseif(!in_array($params['unit'], [1,10,3])){
            $data['message'] = 'This unit process not completed!';
            return $data;
        }
        if($params['from_date'] == null || $params['to_date'] == null){
            $data['message'] = 'Date Mismatch!';
            return $data;
        }elseif($params['from_date'] > $params['to_date']){
            $data['message'] = 'Date selection wrong!';
            return $data;
        }
        if($params['from_date'] < '2023-04-01'){
            $data['message'] = 'Bill process May 2023 will be selected from next month';
            return $data;
        }
        // check bill
        if(!in_array($params['bill_type'], [1,2,5])){
            $data['message'] = 'Only Tiffin/Dinner allow';
            return $data;
        }
        $fromDate = $params['from_date'];
        $toDate = $params['to_date'];
        $startDate = date('Y-m-d', strtotime($fromDate));
        $endDate = date('Y-m-d', strtotime($toDate));
        $date = date('Y-m-', strtotime($startDate));
        // check salary month close/not
        $lock['month'] = date('m', strtotime($startDate));
        $lock['year'] = date('Y', strtotime($startDate));
        $lock['unit_id'] = $params['unit'];
        $lockActivity = monthly_activity_close($lock);
        if($lockActivity == 1){
            $data['message'] = 'Month of '.$date.' activity close!';
            return $data;
        }
        if($params['unit'] == 1){
            if($params['bill_type'] == 1){
                return $this->setTiffinBillMBM($startDate, $endDate, $date);
            }elseif($params['bill_type'] == 2){
                return $this->setDinnerBillMBM($startDate, $endDate, $date);
            }elseif($params['bill_type'] == 5){
                return $this->setNightBillMBM($startDate, $endDate, $date);
            }else{
                $data['message'] = 'This type of billing process is not yet developed in ERP';
                return $data;
            }
        }elseif($params['unit'] == 10){
            if($params['bill_type'] == 1){
                return $this->setTiffinBillFCLTwo($startDate, $endDate, $date);
            }
            // elseif($params['bill_type'] == 2){
            //     return $this->setDinnerBillFCLTwo($startDate, $endDate, $date);
            // }elseif($params['bill_type'] == 5){
            //     return $this->setNightBillFCLTwo($startDate, $endDate, $date);
            // }
            else{
                $data['message'] = 'This type of billing process is not yet developed in ERP';
                return $data;
            }
        }elseif($params['unit'] == 3){
            // if($params['bill_type'] == 1){
            //     return $this->setTiffinBillAQL($startDate, $endDate, $date);
            // }else
            if($params['bill_type'] == 5){
                return $this->setNightBillAQL($startDate, $endDate, $date);
            }else{
                $data['message'] = 'This type of billing process is not yet developed in ERP';
                return $data;
            }
        }
    }

    public function processBill(Request $request)
    {
        $params = $request->all();
        $data['type'] = 'error';
        if($params['unit'] == null){
            $data['message'] = 'Unit fields required!';
            return $data;
        }
        if($params['in_date'] == null){
            $data['message'] = 'Date Mismatch!';
            return $data;
        }
        if($params['in_date'] < '2023-04-01'){
            $data['message'] = 'Bill process May 2023 will be selected from next month';
            return $data;
        }
        // check bill
        if(!in_array($params['bill_type'], [1,2])){
            $data['message'] = 'Only Tiffin/Dinner allow';
            return $data;
        }
        $in_date = date('Y-m-d', strtotime($params['in_date']));
        $date = date('Y-m-', strtotime($in_date));
        // check salary month close/not
        $lock['month'] = date('m', strtotime($in_date));
        $lock['year'] = date('Y', strtotime($in_date));
        $lock['unit_id'] = $params['unit'];
        $lockActivity = monthly_activity_close($lock);
        if($lockActivity == 1){
            $data['message'] = 'Month of '.$date.' activity close!';
            return $data;
        }
        
        if($params['unit'] == 2){
            if($params['bill_type'] == 1){
                return $this->setTiffinBillMBM($startDate, $endDate, $date);
            }elseif($params['bill_type'] == 2){
                return $this->setDinnerBillMBM($startDate, $endDate, $date);
            }else{
                $data['message'] = 'This type of billing process is not yet developed in ERP';
                return $data;
            }
        }elseif ($params['unit'] == 1) {
            if($params['bill_type'] == 1){
                return $this->setTiffinBillMBM($startDate, $endDate, $date);
            }elseif($params['bill_type'] == 2){
                return $this->setDinnerBillMBM($startDate, $endDate, $date);
            }else{
                $data['message'] = 'This type of billing process is not yet developed in ERP';
                return $data;
            }
        }else{
            $data['message'] = 'This unit billing process is not yet developed in ERP';
            return $data;
        }

        if($params['unit'] == 2){
            /*DB::table("hr_bill AS t")
            ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
            ->leftJoin('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 't.as_id');
            })
            ->where('t.bill_type', $params['bill_type'])
            ->where('b.as_unit_id', $params['unit'])
            ->where('t.bill_date', $in_date)
            ->delete();*/
            $this->setTiffinBillCEIL($in_date, $params['bill_type']);
        }

    }

    public function setTiffinBillMBM($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];
        
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [1])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $day.' 20:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->whereNoTNull('m.shift_end')
            ->whereDate('m.shift_end', $day)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', 3)
            ->where('m.remarks', '!=', 'DSI')
            //->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            //->whereNotIn('b.as_department_id', [53,56])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 1,
                    'amount' => 35,
                    'pay_status' => 0
                ];
            }

        }
        // for staff
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $day.' 20:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->whereNoTNull('m.shift_end')
            ->whereDate('m.shift_end', $day)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', '!=', 3)
            ->where('m.remarks', '!=', 'DSI')
            ->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            ->whereNotIn('b.as_department_id', [53,56,52])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 1,
                    'amount' => 35,
                    'pay_status' => 0
                ];
                
            }

        }
        
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully tiffin bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setDinnerBillMBM($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];
        
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [2])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->whereNotIn('b.as_location', [12,13])
            ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            ->where('m.in_time', '<', $day.' 22:30:00')
            // ->where('m.night_flag', 1)
            ->where('m.remarks', '!=', 'DSI')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // dd($getatt);
            foreach ($getatt as $att) {
                // $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 2,
                    'amount' => 100,
                    'pay_status' => 0
                ];
            }

        }
        
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully Dinner bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setNightBillMBM($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];
        
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [5])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->whereNotIn('b.as_location', [12,13])
            ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('m.night_flag', 0)
            ->where('m.remarks', '!=', 'DSI')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // dd($getatt);
            foreach ($getatt as $att) {
                // $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 5,
                    'amount' => 100,
                    'pay_status' => 0
                ];
            }

        }
        
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully Dinner bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setTiffinBillFCLTwo($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];
        
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [1])
        ->whereIn('b.as_unit_id', [10])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $day.' 21:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->whereNoTNull('m.shift_end')
            ->whereDate('m.shift_end', $day)
            ->where('b.as_unit_id', 10)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', 3)
            ->where('m.remarks', '!=', 'DSI')
            //->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            //->whereNotIn('b.as_department_id', [53,56])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 1,
                    'amount' => 35,
                    'pay_status' => 0
                ];
            }

        }
        // for staff
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $day.' 21:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->whereNoTNull('m.shift_end')
            ->whereDate('m.shift_end', $day)
            ->where('b.as_unit_id', 10)
            ->whereNotIn('b.as_location', [12,13])
            ->where('b.as_emp_type_id', '!=', 3)
            ->where('m.remarks', '!=', 'DSI')
            ->whereNotIn('b.as_subsection_id', [185,108])
            ->whereNotIn('b.as_designation_id', [408,397,218,229,204,211,356,470,407,221,293,375,449,196,454,402,463])
            ->whereNotIn('b.as_department_id', [53,56,52])
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 1,
                    'amount' => 35,
                    'pay_status' => 0
                ];
                
            }

        }
        
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully tiffin bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setDinnerBillFCLTwo($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];
        
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [2])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->whereNotIn('b.as_location', [12,13])
            ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            ->where('m.in_time', '<', $day.' 22:30:00')
            // ->where('m.night_flag', 1)
            ->where('m.remarks', '!=', 'DSI')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // dd($getatt);
            foreach ($getatt as $att) {
                // $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 2,
                    'amount' => 100,
                    'pay_status' => 0
                ];
            }

        }
        
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully Dinner bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setNightBillFCLTwo($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];
        
        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [5])
        ->whereIn('b.as_unit_id', [1,4,5])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_mbm AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->whereNotIn('b.as_location', [12,13])
            ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            ->where('m.in_time', '<', $day.' 11:00:00')
            ->where('m.night_flag', 0)
            ->where('m.remarks', '!=', 'DSI')
            ->get()
            ->keyBy('asdate')
            ->toArray();
            // dd($getatt);
            foreach ($getatt as $att) {
                // $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 5,
                    'amount' => 100,
                    'pay_status' => 0
                ];
            }

        }
        
        // dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully Dinner bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setTiffinBillCEIL($in_date, $bill_type)
    {
        $data = [];
        $insert = [];

        $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($in_date)));
        $getatt = DB::table('hr_attendance_ceil AS m')
            ->select('m.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.associate_id', 'b.as_emp_type_id', 'b.as_designation_id', 'b.as_section_id', DB::raw('TIME(shift_start) AS shift_time'), DB::raw('TIME(in_time) AS intime'), DB::raw('TIME(out_time) AS outtime'))
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $in_date)
            ->whereNoTNull('m.in_time')
            ->whereNoTNull('m.shift_end')
            ->whereDate('m.night_flag', 0)
            ->where('m.shift_start', '<', $in_date.' 09:01:00')
            ->where('b.as_unit_id', 2)
            ->where('b.as_location', 7)
            ->where('m.remarks', '!=', 'DSI')
            ->where('b.as_subsection_id', '!=', 108)
            ->whereNotIn('b.as_department_id', [53,64])
            ->get()->groupBy('shift_time', true);
        foreach ($getatt as $key => $att) {
            
            if($key == '06:00:00'){
                $att = collect($att)->where('outtime','>', '18:59:59');
                foreach ($att as $key1 => $value) {
                    $inDate = $value->in_date;
                    $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($inDate)));
                    $amount = 0;
                    // for 20 tk
                    if(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime(date('Y-m-d H:i:s', strtotime($inDate.' 19:00:00'))) && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime(date('Y-m-d H:i:s', strtotime($inDate.' 20:59:59')))){
                        $amount = 20;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime(date('Y-m-d H:i:s', strtotime($inDate.' 21:00:00'))) && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime(date('Y-m-d H:i:s', strtotime($inDate.' 22:59:59')))){
                        $amount = 30;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($inDate.' 23:00:00') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($addEndDate.' 00:59:59')){
                        $amount = 50;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($addEndDate.' 01:00:00')){
                        $amount = 70;
                    }
                    if($amount > 0){
                        $specialFlag = $this->getCheckSpecialEmp($value);
                        if($specialFlag == 1 && in_array($amount, [20, 30])){
                            $amount = $amount == 20?25:40;
                        }
                        $insert[] = [
                            'as_id' => $value->as_id,
                            'bill_date' => $value->in_date,
                            'bill_type' => 1,
                            'amount' => $amount,
                            'pay_status' => 0
                        ];
                    }
                }
            }elseif($key == '07:00:00'){
                $att = collect($att)->where('outtime','>', '19:59:59');
                foreach ($att as $key1 => $value) {
                    $inDate = $value->in_date;
                    $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($inDate)));
                    $amount = 0;
                    // for 20 tk
                    if(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($inDate.' 20:00:00') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($inDate.' 21:59:59')){
                        $amount = 20;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($inDate.' 22:00:00') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($inDate.' 23:59:59')){
                        $amount = 30;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) > strtotime($inDate.' 23:59:59') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($addEndDate.' 01:59:59')){
                        $amount = 50;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($addEndDate.' 02:00:00')){
                        $amount = 70;
                    }
                    if($amount > 0){
                        $specialFlag = $this->getCheckSpecialEmp($value);
                        if($specialFlag == 1 && in_array($amount, [20, 30])){
                            $amount = $amount == 20?25:40;
                        }
                        $insert[] = [
                            'as_id' => $value->as_id,
                            'bill_date' => $value->in_date,
                            'bill_type' => 1,
                            'amount' => $amount,
                            'pay_status' => 0
                        ];
                    }
                }
            } elseif($key == '08:00:00'){
                $att = collect($att)->where('outtime','>', '20:59:59');
                foreach ($att as $key1 => $value) {
                    $inDate = $value->in_date;
                    $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($inDate)));
                    $amount = 0;
                    // for 20 tk
                    if(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($inDate.' 21:00:00') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($inDate.' 22:59:59')){
                        $amount = 20;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($inDate.' 23:00:00') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($addEndDate.' 00:59:59')){
                        $amount = 30;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($addEndDate.' 01:00:00') && strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) <= strtotime($addEndDate.' 02:59:59')){
                        $amount = 50;
                    }elseif(strtotime(date('Y-m-d H:i:s', strtotime($value->out_time))) >= strtotime($addEndDate.' 03:00:00')){
                        $amount = 70;
                    }
                    if($amount > 0){
                        // dd($value, $amount);
                        $specialFlag = $this->getCheckSpecialEmp($value);
                        if($specialFlag == 1 && in_array($amount, [20, 30])){
                            $amount = $amount == 20?25:40;
                        }
                        $insert[] = [
                            'as_id' => $value->as_id,
                            'bill_date' => $value->in_date,
                            'bill_type' => 1,
                            'amount' => $amount,
                            'pay_status' => 0
                        ];
                        
                    }
                }
            }
        }
        
        dd($insert);
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully tiffin bill process for '.$startDate.' To '.$endDate;
        return $result;
    }

    public function setNightBillAQL($startDate, $endDate, $date)
    {
        $data = [];
        $insert = [];

        $start = date('d', strtotime($startDate));
        $end = date('d', strtotime($endDate));

        $getBill = DB::table("hr_bill AS t")
        ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
        ->leftJoin('hr_as_basic_info AS b', function($q){
            $q->on('b.as_id', 't.as_id');
        })
        ->whereIn('t.bill_type', [5])
        ->whereIn('b.as_unit_id', [3])
        ->where('t.bill_date', '>=', $startDate)
        ->where('t.bill_date', '<=', $endDate)
        ->delete();
        
        for ($i=$start; $i <= $end; $i++) { 
            $day = date('Y-m-d', strtotime($date.$i));
            $addEndDate = date('Y-m-d', strtotime("+1 day", strtotime($day)));
            $getatt = DB::table('hr_attendance_aql AS m')
            ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location')
            ->join('hr_as_basic_info AS b', function($q){
                $q->on('b.as_id', 'm.as_id');
            })
            ->where('m.in_date', $day)
            ->where('m.out_time', '>', $addEndDate.' 00:59:59')
            ->where('m.shift_start', '=', $day.' 08:00:00')
            ->whereIn('b.as_location', [9])
            ->where('b.as_subsection_id', '!=', 108)
            // ->whereIn('m.hr_shift_code', ['THREEG']) // THREEDETHREEDE // THREEDA/U3D-2/THREEG THREEDS/U3D(S)-1
            ->get()
            ->keyBy('asdate')
            ->toArray();
            //return $getatt;
            foreach ($getatt as $att) {
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 5,
                    'amount' => 100,  // 30/45
                    'pay_status' => 0
                ];
                
            }

        }
        
        if(count($insert) > 0){
            $chunk = collect($insert)->chunk(200);
            foreach ($chunk as $key => $n) {        
                DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
            }
        }
        $result['type'] = 'success';
        $result['message'] = 'Successfully Dinner bill process for '.$startDate.' To '.$endDate;
        return $result;
        
    }

    public function getCheckSpecialEmp($value='')
    {
        $flag = 0;
        if(in_array($value->as_section_id, [127,171]) && in_array($value->as_designation_id, [255,256, 271, 272, 302, 315, 355, 371])){
            $flag = 1;
        }elseif(in_array($value->as_section_id, [124,170]) && in_array($value->as_designation_id, [225,354, 432, 436])){
            $flag = 1;
        }
        return $flag;
    }

    public function getRocketProcess($request)
    {
        try {
            $date = date('Y-m-d', strtotime($request->month_year.'-01'));
            $totalDay = date('t', strtotime($date));
            $monthYearEx = explode('-', $request->month_year);
            $checkL['month'] = $monthYearEx[1];
            $checkL['year'] = $monthYearEx[0];
            $checkL['unit_id'] = $request->unit;
            $checkLock = monthly_activity_close($checkL);
            $getUnit = collect(unit_by_id());
            $unitName = $getUnit[$request->unit]['hr_unit_name'];
            if($checkLock == 1){
                return back()->with('success', 'Month of '.$request->month_year.' '.$unitName.' Salary Already Lock!');
            }
            if($request->unit == 1){
                $unit = [1,4,5];
            }else{
                $unit[] = $request->unit;
            }
            $tableName = get_att_table($request->unit);
            $getEmp = DB::table('hr_as_basic_info as b')
                ->select('b.as_id', 'b.associate_id', 'ben.ben_current_salary', 'ben.bank_no')
                ->leftJoin('hr_benefits as ben', 'b.associate_id', 'ben.ben_as_id')
                ->whereIn('b.as_unit_id', $unit)
                ->where('b.as_status', 1)
                ->get()->keyBy('associate_id');
            // dd($getEmp);
            $flag = 0;
            $update = [];
            $msg = 'No Employee found!';
            if ($request->hasFile('file')) {
                $importSheets = Excel::toArray(new PoFileImport, request()->file('file'));
                if(isset($importSheets[0])){
                    foreach ($importSheets[0] as $key => $value) {
                        if(count($value) > 1){
                            $emp = $getEmp[$value[0]]??'';
                            if($emp != ''){
                                $flag = 1;
                                DB::table('hr_benefits')
                                    ->where('ben_as_id', $emp->associate_id)
                                    ->update([
                                        'ben_bank_amount' => $emp->ben_current_salary,
                                        'ben_cash_amount' => 0,
                                        'bank_name' => 'rocket',
                                        'bank_no' => $value[1],
                                    ]);
                                $queue = (new ProcessUnitWiseSalary($tableName, $checkL['month'], $checkL['year'], $emp->as_id, $totalDay))
                                    ->onQueue('salarygenerate')
                                    ->delay(Carbon::now()->addSeconds(2));
                                    dispatch($queue);
                            }
                        }   
                    }
                }else{
                    $msg = 'Attached file data Mismatch!';
                }
            }else{
                $msg = 'No Attached file found!';
            }

            if($flag == 1){
                $msg = 'Successfully rocket account upload,  please wait 10 minutes for preparation.';
            }
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('success', $e->getMessage());
        }
    }

    public function exportAttendanceExcel($request)
    {
        try {
            if($request->unit == null){
                return back()->with('error', 'Unit fields required!');
            }
            if($request->from_date == null || $request->to_date == null){
                return back()->with('error', 'Date Mismatch!');
            }elseif($request->from_date > $request->to_date){
                return back()->with('error', 'Date selection wrong!');
            }
            $tableName = get_att_table($request->unit).' AS a';
            if($request->unit == 1){
                $unitIds = [1,4,5];
            }else{
                $unitIds[] = $request->unit;
            }

            $fromDate = $request->from_date;
            $month = date('m', strtotime($fromDate));
            $year = date('Y', strtotime($fromDate));
            $toDate = $request->to_date;
            $unit = unit_by_id();
            $location = location_by_id();
            $department = department_by_id();
            $section = section_by_id();
            $subSection = subSection_by_id();
            $designation = designation_by_id();
            $line = line_by_id();
            $floor = floor_by_id();
            $empTypes = emp_type_by_id();
            $unitName = $unit[$request->unit]['hr_unit_short_name'];
            $getEmp = DB::table('hr_as_basic_info')
                ->select('as_id', 'as_name', 'associate_id', 'as_unit_id', 'as_location', 'as_department_id', 'as_section_id', 'as_subsection_id', 'as_designation_id', 'as_status', 'as_ot','as_doj', 'as_emp_type_id', 'as_line_id', 'as_floor_id')
                ->whereIn('as_unit_id', $unitIds)
                ->whereIn('as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('as_location', auth()->user()->location_permissions())
                ->whereNotIn('as_status', [0])
                ->get()
                ->keyBy('as_id');

            $checkModifyAtt = DB::table('hr_salary_modify_log as sml')
                ->join('salary_audit as sa', function ($join) {
                    $join->on('sml.unit_id', '=', 'sa.unit_id')
                        ->on('sml.s_month', '=', 'sa.month')
                        ->on('sml.s_year', '=', 'sa.year');
                })
                ->where('sml.unit_id', $request->unit)
                ->where('sml.s_month', $month)
                ->where('sml.s_year', $year)
                ->where('sml.status', 2)
                ->exists();

            if($checkModifyAtt) {
                $tableName = 'hr_att_modification AS a';
            }
            $getAtt = DB::table($tableName)
                ->select('a.*', DB::raw('round((TIMESTAMPDIFF(MINUTE,a.shift_start , a.out_time ) - 30)/60,2) as working_hour'))
                ->whereBetween('in_date', [$fromDate, $toDate])
                ->orderBy('in_date')
                ->get();
            $res = [];
            foreach ($getAtt as $key => $value) {
                $emp = $getEmp[$value->as_id]??'';
                if($emp != ''){
                    $lineId = $emp->as_line_id;
                    $floorId = $emp->as_floor_id;
                    if($value->line_id != null){
                        $lineId = $value->line_id;
                    }
                    if($lineId != ''){
                        $floorId = $line[$lineId]['hr_line_floor_id']??'';
                    }
                    $res[] = [
                        'Associate ID' => $emp->associate_id,
                        'Name' => $emp->as_name,
                        'Unit' => $unit[$emp->as_unit_id]['hr_unit_short_name']??'',
                        'Location' => $location[$emp->as_location]['hr_location_short_name']??'',
                        'Designation' => $designation[$emp->as_designation_id]['hr_designation_name']??'',
                        'Department' => $department[$emp->as_department_id]['hr_department_name']??'',
                        'Section' => $section[$emp->as_section_id]['hr_section_name']??'',
                        'Subsction' => $subSection[$emp->as_subsection_id]['hr_subsec_name']??'',
                        'Floor' => $floor[$floorId]['hr_floor_name']??'',
                        'Line' => $line[$lineId]['hr_line_name']??'',
                        'DOJ' => $emp->as_doj,
                        'Emp Type' => $empTypes[$emp->as_emp_type_id]['hr_emp_type_name']??'',
                        'OT/Non-OT' => $emp->as_ot ==0?'Non-OT':'OT',
                        'Status' => emp_status_name($emp->as_status),
                        'Shift Code' => $value->hr_shift_code,
                        'Shift Start' => $value->shift_start,
                        'Shift End' => $value->shift_end,
                        'Shift Start Time' => date('H:i:s', strtotime($value->shift_start)),
                        'Shift End Time' => date('H:i:s', strtotime($value->shift_end)),
                        'Working Hours' => $value->working_hour,
                        'Break minute' => $value->break_minute,
                        'Late Start' => $value->late_start,
                        'Late Status' => $value->late_status == '1'?'Late':'No Late',
                        'Attendance Date' => $value->in_date,
                        'In Date Time' => $value->in_time,
                        'Out Date Time' => $value->out_time,
                        'In Time' => date('H:i:s', strtotime($value->in_time)),
                        'Out Time' => date('H:i:s', strtotime($value->out_time)),
                        'OT' => $value->ot_hour,
                    ];
                }   
            }
            if(count($res) > 0){
                return (new FastExcel(collect($res)))->download($unitName.' - Attendance Report - '.$fromDate.'To'.$toDate.'.xlsx');
                // return back()->with('success', 'Successfully Export Excel');
            }else{
                return back()->with('error', 'No record found!');
            }
        } catch (\Exception $e) {
            return back()->with('success', $e->getMessage());
        }
    }

    public function processSubmit(Request $request)
    {
        $monthYearEx = explode('-', $request->month_year);
        if($request->type == 'rocket-account'){
            return $this->getRocketProcess($request);
        }elseif($request->type == 'attendance-excel'){
            return $this->exportAttendanceExcel($request);
        }else{
            return back()->with('error', 'Something wrong, please try again');
        }
    }

    public function incremental(Request $request)
    {
        // dd($request->all());
        $data['dates'] = get_dates($request->from_date, $request->to_date);
        $data['input'] = $request->all();
        return view('hr.operation.support.incrementally_process', $data);
    }

    public function incrementalProcess(Request $request)
    {
        $unit = $request->unit;
        $date = $request->getdata;
        return $this->attModifyService->processDataModify($unit, $date);
    }

    public function bill()
    {
        $data['bill_type'] = BillType::all();
        $data['units'] = collect(unit_authorization_by_id())->sortBy('hr_unit_id')->values();
        $data['from_date'] = date('Y-m-d');
        $data['to_date'] = date('Y-m-d');
        $data['max_date'] = date('Y-m-d');
        return view('hr.operation.support.tiffin-process', compact('data'));
    }

    public function billProcess(Request $request)
    {
        if(!isset($request->process['value'])){
            return [
                'type' => 'error',
                'message' => 'Something wrong, please try again!'
            ];
        }
        // dd($request->all());
        if($request->process['value'] == 1){
            return $this->getCheckSalaryLock($request->fields);
        }elseif($request->process['value'] == 2){
            // return [
            //     'type' => 'success',
            //     'message' => 'Done'
            // ];
            return $this->getRemovePreviousBill($request->fields);
        }elseif($request->process['value'] == 3){
            if($request->fields['bill_type'] == 4){
                return $this->billIftar($request->fields, $request->process);
            }

            if($request->fields['unit_id'] == 1){
                if($request->fields['bill_type'] == 1){
                    return $this->mbmBillTiffin($request->fields, $request->process);
                }elseif($request->fields['bill_type'] == 5){
                    return $this->mbmBillNight($request->fields, $request->process);
                }elseif($request->fields['bill_type'] == 2){
                    // return $this->mbmBillDinner($request->fields, $request->process);
                }
            } elseif($request->fields['unit_id'] == 2){
                if($request->fields['bill_type'] == 1){
                    return $this->ceilBillTiffin($request->fields, $request->process);
                }elseif($request->fields['bill_type'] == 5){
                    return $this->ceilBillNight($request->fields, $request->process);
                }elseif($request->fields['bill_type'] == 2){
                    return $this->ceilBillDinner($request->fields, $request->process);
                }
            } elseif($request->fields['unit_id'] == 3){
                if($request->fields['bill_type'] == 1){
                    return $this->aqlBillTiffin($request->fields, $request->process);
                }elseif($request->fields['bill_type'] == 5){
                    return $this->aqlBillNight($request->fields, $request->process);
                }elseif($request->fields['bill_type'] == 2){
                    return $this->aqlBillDinner($request->fields, $request->process);
                }
            } elseif($request->fields['unit_id'] == 10){
                if($request->fields['bill_type'] == 1){
                    return $this->fcl2BillTiffin($request->fields, $request->process);
                }
            }
        }elseif($request->process['value'] == 4){
            if($request->fields['unit_id'] == 2 && $request->fields['bill_type'] == 1){
                return $this->ceilSpecialBillUpdate($request->fields);
            }
        }
        return [
            'type' => 'error',
            'message' => 'No process found!'
        ];
    }

    public function getCheckSalaryLock($request)
    {
        $monthYearEx = explode('-', $request['from_date']);
        $checkL['month'] = $monthYearEx[1];
        $checkL['year'] = $monthYearEx[0];
        $checkL['unit_id'] = $request['unit_id'];
        $checkLock = monthly_activity_close($checkL);
        if($checkLock == 1){
            return [
                'type' => 'error',
                'message' => 'Month of '.date('Y-m', strtotime($request['from_date'])).' Salary Already Lock!'
            ];
        }else{
            return [
                'type' => 'success',
                'message' => 'Done'
            ];
        }
    }

    public function getRemovePreviousBill($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $getBill = DB::table("hr_bill AS t")
                // ->select('t.*', 'b.as_designation_id', 'b.as_location', 'b.as_subsection_id', 'b.as_department_id', 'b.as_unit_id', 'b.associate_id')
                ->leftJoin('hr_as_basic_info AS b', function($q){
                    $q->on('b.as_id', 't.as_id');
                })
                ->where('t.bill_type', $request['bill_type'])
                ->where('b.as_unit_id', $request['unit_id'])
                ->where('t.bill_date', '>=', $request['from_date'])
                ->where('t.bill_date', '<=', $request['to_date'])
                ->delete();
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ceilBillTiffin($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $shiftTime = $process['time'];
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 2;
            $locationId = 7;
            $category = 0;
            if(isset($request['billing_time'])){
                $category = $request['billing_time'];
            }
            if($category == 2){
                // Ramadan General
                $shiftTimeProcessMap = [
                    '06:00:00' => [
                        ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '06:30:00' => [
                        ['out_time_start' => '20:30:00', 'out_time_end' => '22:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '07:00:00' => [
                        ['out_time_start' => '21:30:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '07:30:00' => [
                        ['out_time_start' => '21:30:00', 'out_time_end' => '23:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '22:00:00', 'out_time_end' => '23:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '00:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '09:00:00' => [
                        ['out_time_start' => '23:00:00', 'out_time_end' => '23:59:59', 'amount' => 30, 'day_offset' => 0], // 00:29:59
                        ['out_time_start' => '01:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '11:00:00' => [
                        ['out_time_start' => '01:00:00', 'out_time_end' => '02:59:59', 'amount' => 30, 'day_offset' => 1],
                        ['out_time_start' => '03:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '14:00:00' => [
                        ['out_time_start' => '04:00:00', 'out_time_end' => '05:59:59', 'amount' => 30, 'day_offset' => 1],
                        ['out_time_start' => '06:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                ];
            }elseif($category == 1){
                // in Ramadan
                $shiftTimeProcessMap = [
                    '06:00:00' => [
                        ['out_time_start' => '19:30:00', 'out_time_end' => '21:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '21:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '06:30:00' => [
                        ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '07:00:00' => [
                        ['out_time_start' => '20:30:00', 'out_time_end' => '22:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '07:30:00' => [
                        ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '21:30:00', 'out_time_end' => '23:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '09:00:00' => [
                        ['out_time_start' => '22:30:00', 'out_time_end' => '23:59:59', 'amount' => 30, 'day_offset' => 0], // 00:29:59
                        ['out_time_start' => '00:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '11:00:00' => [
                        ['out_time_start' => '00:30:00', 'out_time_end' => '02:29:59', 'amount' => 30, 'day_offset' => 1],
                        ['out_time_start' => '02:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '14:00:00' => [
                        ['out_time_start' => '03:00:00', 'out_time_end' => '04:59:59', 'amount' => 30, 'day_offset' => 1],
                        ['out_time_start' => '05:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                ];
            }else{
                // regular
                $shiftTimeProcessMap = [
                    '06:00:00' => [
                        ['out_time_start' => '19:00:00', 'out_time_end' => '20:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '21:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '06:30:00' => [
                        ['out_time_start' => '19:30:00', 'out_time_end' => '21:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '21:30:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '07:00:00' => [
                        ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '09:00:00' => [
                        ['out_time_start' => '22:00:00', 'out_time_end' => '23:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '24:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                    '11:00:00' => [
                        ['out_time_start' => '00:00:00', 'out_time_end' => '01:59:59', 'amount' => 30, 'day_offset' => 1],
                        ['out_time_start' => '02:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '14:00:00' => [
                        ['out_time_start' => '03:00:00', 'out_time_end' => '04:59:59', 'amount' => 30, 'day_offset' => 1],
                        ['out_time_start' => '05:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 1],
                    ],
                    '15:00:00' => [
                        ['out_time_start' => '04:00:00', 'out_time_end' => '05:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '06:00:00', 'out_time_end' => null, 'amount' => 40, 'day_offset' => 0],
                    ],
                ];
            }

            // Fetch bills once to avoid repeated queries
            $getBill = DB::table('hr_bill')
                ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
                ->whereBetween('bill_date', [$startDate, $endDate])
                ->where('bill_type', $billType)
                ->get()
                ->keyBy('asdate')
                ->toArray();

            // Fetch attendance data once within the date range
            // Convert shift time to minutes (e.g., "06:00:00" becomes 360 minutes)
            list($hours, $minutes) = explode(':', $shiftTime);
            $shiftTimeInMinutes = $hours * 60 + $minutes;

            $attQuery = DB::table('hr_attendance_ceil AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.night_flag', 0)
                ->where('b.as_unit_id', $unitId)
                ->where('b.as_location', $locationId)
                ->where('m.remarks', '!=', 'DSI')
                ->where('b.as_subsection_id', '!=', 108)
                ->whereNotIn('b.as_department_id', [53, 64])
                ->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL $shiftTimeInMinutes MINUTE)"));
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getQuery = $attQuery->get()
                ->keyBy('asdate')
                ->toArray();

            $insert = [];
            $data = [];
            $shiftTimeProcess = $shiftTimeProcessMap[$shiftTime] ?? [];

            foreach ($shiftTimeProcess as $timeSetting) {
                foreach ($getQuery as $att) {
                    $day = $att->in_date;
                    $dayOffset = $timeSetting['day_offset'] ?? 0;
                    $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                    
                    // Define the out time range based on settings
                    $outStart = $adjustedDate . ' ' . $timeSetting['out_time_start'];
                    $outEnd = $timeSetting['out_time_end'] ? $adjustedDate . ' ' . $timeSetting['out_time_end'] : null;

                    if ($outEnd) {
                        // If $outEnd exists, check if out_time is between $outStart and $outEnd
                        $validOutTime = ($att->out_time >= $outStart && $att->out_time <= $outEnd);
                    } else {
                        // If $outEnd is null, only check if out_time is after $outStart
                        $validOutTime = ($att->out_time >= $outStart);
                    }
                    
                    // Avoid duplicates by checking against `getBill`
                    if ($validOutTime && !isset($getBill[$att->in_date . $att->as_id])) {
                        $data[] = $att;
                        $insert[] = [
                            'as_id' => $att->as_id,
                            'bill_date' => $att->in_date,
                            'bill_type' => $billType,
                            'amount' => $timeSetting['amount'],
                            'pay_status' => 0,
                            'created_by' => auth()->user()->id,
                        ];
                    }
                }
            }
            // dd($insert);
            // Insert all new records in bulk
            if (count($insert) > 0) {
                collect($insert)->chunk(100)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ceilBillNight($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $shiftTime = $process['time'];
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 2;
            $locationId = 7;
            $category = 0;
            if(isset($request['billing_time']) && $request['billing_time'] == 1){
                $category = 1;
            }

            if($category == 1){
                // In Ramadan
                $shiftTimeProcessMap = [
                    '06:00:00' => [
                        ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '06:30:00' => [
                        ['out_time_start' => '00:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '07:00:00' => [
                        ['out_time_start' => '00:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '07:30:00' => [
                        ['out_time_start' => '01:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '01:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '09:00:00' => [
                        ['out_time_start' => '02:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '11:00:00' => [
                        ['out_time_start' => '04:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '14:00:00' => [
                        ['out_time_start' => '07:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                ];
            }else{
                // regular
                $shiftTimeProcessMap = [
                    '06:00:00' => [
                        ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 0],
                    ],
                    '06:30:00' => [
                        ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 0],
                    ],
                    '07:00:00' => [
                        ['out_time_start' => '00:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '01:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '09:00:00' => [
                        ['out_time_start' => '02:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '11:00:00' => [
                        ['out_time_start' => '04:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '14:00:00' => [
                        ['out_time_start' => '07:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '15:00:00' => [
                        ['out_time_start' => '08:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                ];
            }
            

            // Fetch bills once to avoid repeated queries
            $getBill = DB::table('hr_bill')
                ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
                ->whereBetween('bill_date', [$startDate, $endDate])
                ->where('bill_type', $billType)
                ->get()
                ->keyBy('asdate')
                ->toArray();

            // Fetch attendance data once within the date range
            list($hours, $minutes) = explode(':', $shiftTime);
            $shiftTimeInMinutes = $hours * 60 + $minutes;

            $attQuery = DB::table('hr_attendance_ceil AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.night_flag', 0)
                ->where('b.as_unit_id', $unitId)
                ->where('b.as_location', $locationId)
                ->where('m.remarks', '!=', 'DSI')
                ->where('b.as_subsection_id', '!=', 108)
                ->whereNotIn('b.as_department_id', [53, 64])
                ->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL $shiftTimeInMinutes MINUTE)"));
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getQuery = $attQuery->get()
                ->keyBy('asdate')
                ->toArray();

            $insert = [];
            $data = [];
            $shiftTimeProcess = $shiftTimeProcessMap[$shiftTime] ?? [];

            foreach ($shiftTimeProcess as $timeSetting) {
                foreach ($getQuery as $att) {
                    $day = $att->in_date;
                    $dayOffset = $timeSetting['day_offset'] ?? 0;
                    $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                    
                    // Define the out time range based on settings
                    $outStart = $adjustedDate . ' ' . $timeSetting['out_time_start'];
                    $outEnd = $timeSetting['out_time_end'] ? $adjustedDate . ' ' . $timeSetting['out_time_end'] : null;

                    if ($outEnd) {
                        // If $outEnd exists, check if out_time is between $outStart and $outEnd
                        $validOutTime = ($att->out_time >= $outStart && $att->out_time <= $outEnd);
                    } else {
                        // If $outEnd is null, only check if out_time is after $outStart
                        $validOutTime = ($att->out_time >= $outStart);
                    }
                    
                    // Avoid duplicates by checking against `getBill`
                    if ($validOutTime && !isset($getBill[$att->in_date . $att->as_id])) {
                        $data[] = $att;
                        $insert[] = [
                            'as_id' => $att->as_id,
                            'bill_date' => $att->in_date,
                            'bill_type' => $billType,
                            'amount' => $timeSetting['amount'],
                            'pay_status' => 0,
                            'created_by' => auth()->user()->id,
                        ];
                    }
                }
            }
            // dd($data);
            // Insert all new records in bulk
            if (count($insert) > 0) {
                collect($insert)->chunk(100)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ceilBillDinner($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 2;
            $locationId = 7;
            $insert = [];

            // Fetch existing bills once
            $getBill = DB::table('hr_bill')
                ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
                ->whereBetween('bill_date', [$startDate, $endDate])
                ->where('bill_type', $billType)
                ->get()
                ->keyBy('asdate');

            // Fetch attendance data once with conditions for multiple shifts
            $attQuery = DB::table('hr_attendance_ceil AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.night_flag', 1)
                ->where('b.as_unit_id', $unitId)
                ->where('b.as_location', $locationId)
                ->where('m.remarks', '!=', 'DSI')
                ->where('b.as_subsection_id', '!=', 108)
                ->whereNotIn('b.as_department_id', [53, 64])
                ->whereNotIn('b.as_line_id', [465])
                // ->whereNotIn('b.associate_id', ['13K000329A', '16K000333A', '19G102836N', '21B045046I', '21F000611A', '24H127624N', '25B045119I', '25H000958A', '25H075393L'])
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->where('m.shift_start', 'like', '%18:00:00')
                          ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL '26:44:59' HOUR_SECOND)"));
                    })
                    ->orWhere(function ($q) {
                        $q->where('m.shift_start', 'like', '%20:00:00')
                          ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL '28:44:59' HOUR_SECOND)"));
                    })
                    ->orWhere(function ($q) {
                        $q->where('m.shift_start', 'like', '%19:00:00')
                          ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL '27:44:59' HOUR_SECOND)"));
                    });
                });
                if(!empty($request['exclusion'])) {
                    $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
                }
                $getatt = $attQuery->get()->keyBy('asdate');

            // Prepare data for insertion
            $insert = $getatt->reject(function ($att) use ($getBill, $billType) {
                $asdate = $att->in_date . $att->as_id;
                return isset($getBill[$asdate]) && $getBill[$asdate]->bill_type == $billType;
            })->map(function ($att) use ($billType) {
                return [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => $billType,
                    'amount' => 50,
                    'pay_status' => 0,
                    'created_by' => auth()->user()->id,
                ];
            })->values();

            // Insert records in chunks
            if ($insert->isNotEmpty()) {
                $insert->chunk(100)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function ceilSpecialBillUpdate($request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = [2];
            $locationId = [7];

            // Conditions for each unique update query
            $conditions = [
                [
                    'sections' => [124, 170],
                    'designations' => [225, 354, 432, 436],
                    'amount' => 40,
                    'new_amount' => 50,
                ],
                [
                    'sections' => [124, 170],
                    'designations' => [225, 354, 432, 436],
                    'amount' => 30,
                    'new_amount' => 35,
                ],
                [
                    'sections' => [127, 171],
                    'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                    'amount' => 40,
                    'new_amount' => 50,
                ],
                [
                    'sections' => [127, 171],
                    'designations' => [255, 256, 271, 272, 302, 315, 355, 371],
                    'amount' => 30,
                    'new_amount' => 35,
                ],
            ];
            $getBill = [];
            // Loop through each set of conditions and perform an update query
            foreach ($conditions as $condition) {
                $getBill[] = DB::table("hr_bill AS t")
                    ->leftJoin('hr_as_basic_info AS b', 'b.as_id', '=', 't.as_id')
                    ->where('t.bill_type', $billType)
                    ->whereBetween('t.bill_date', [$startDate, $endDate])
                    ->whereIn('b.as_unit_id', $unitId)
                    ->whereIn('b.as_section_id', $condition['sections'])
                    ->whereIn('b.as_designation_id', $condition['designations'])
                    ->whereIn('b.as_location', $locationId)
                    ->where('t.amount', $condition['amount'])
                    ->update(['amount' => $condition['new_amount']]);
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function aqlBillTiffin($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $shiftTime = $process['time'];
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 3;
            $locationId = 9;
            $category = 0;
            if(isset($request['billing_time'])){
                $category = $request['billing_time'];
            }
            if($category == 0){
                // regular
                $shiftTimeProcessMap = [
                    '07:00:00' => [
                        ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ],
                    '09:00:00' => [
                        ['out_time_start' => '22:00:00', 'out_time_end' => '23:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '00:00:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 1],
                    ],
                ];
            }elseif($category == 2){
                // Ramadan General
                $shiftTimeProcessMap = [
                    
                    '06:30:00' => [
                        ['out_time_start' => '19:30:00', 'out_time_end' => '21:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '21:30:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '21:00:00', 'out_time_end' => '22:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:00:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ]
                ];
            }else{
                // Ramadan
                $shiftTimeProcessMap = [
                    '05:30:00' => [
                        ['out_time_start' => '19:00:00', 'out_time_end' => '20:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '21:00:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ],
                    '06:30:00' => [
                        ['out_time_start' => '20:00:00', 'out_time_end' => '21:59:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '22:00:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '21:30:00', 'out_time_end' => '23:29:59', 'amount' => 30, 'day_offset' => 0],
                        ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 45, 'day_offset' => 0],
                    ],
                ];
            }

            // Fetch bills once to avoid repeated queries
            $getBill = DB::table('hr_bill')
                ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
                ->whereBetween('bill_date', [$startDate, $endDate])
                ->where('bill_type', $billType)
                ->get()
                ->keyBy('asdate')
                ->toArray();

            // Fetch attendance data once within the date range
            // Convert shift time to minutes (e.g., "06:00:00" becomes 360 minutes)
            list($hours, $minutes) = explode(':', $shiftTime);
            $shiftTimeInMinutes = $hours * 60 + $minutes;

            $attQuery = DB::table('hr_attendance_aql AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.night_flag', 0)
                ->where('b.as_unit_id', $unitId)
                ->where('b.as_location', $locationId)
                ->where('m.remarks', '!=', 'DSI')
                ->where('b.as_subsection_id', '!=', 108)
                ->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL $shiftTimeInMinutes MINUTE)"));
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getQuery = $attQuery->get()
                ->keyBy('asdate')
                ->toArray();

            $insert = [];
            $data = [];
            $shiftTimeProcess = $shiftTimeProcessMap[$shiftTime] ?? [];

            foreach ($shiftTimeProcess as $timeSetting) {
                foreach ($getQuery as $att) {
                    $day = $att->in_date;
                    $dayOffset = $timeSetting['day_offset'] ?? 0;
                    $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                    
                    // Define the out time range based on settings
                    $outStart = $adjustedDate . ' ' . $timeSetting['out_time_start'];
                    $outEnd = $timeSetting['out_time_end'] ? $adjustedDate . ' ' . $timeSetting['out_time_end'] : null;

                    if ($outEnd) {
                        // If $outEnd exists, check if out_time is between $outStart and $outEnd
                        $validOutTime = ($att->out_time >= $outStart && $att->out_time <= $outEnd);
                    } else {
                        // If $outEnd is null, only check if out_time is after $outStart
                        $validOutTime = ($att->out_time >= $outStart);
                    }
                    
                    // Avoid duplicates by checking against `getBill`
                    if ($validOutTime && !isset($getBill[$att->in_date . $att->as_id])) {
                        $data[] = $att;
                        $insert[] = [
                            'as_id' => $att->as_id,
                            'bill_date' => $att->in_date,
                            'bill_type' => $billType,
                            'amount' => $timeSetting['amount'],
                            'pay_status' => 0,
                            'created_by' => auth()->user()->id,
                        ];
                    }
                }
            }
            // dd($insert);
            // Insert all new records in bulk
            if (count($insert) > 0) {
                collect($insert)->chunk(100)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function aqlBillNight($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $shiftTime = $process['time'];
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 3;
            $locationId = 9;
            $category = 0;
            if(isset($request['billing_time'])){
                $category = $request['billing_time'];
            }
            if($category == 0){
                // regular
                $shiftTimeProcessMap = [
                    '07:00:00' => [
                        ['out_time_start' => '00:00:01', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '01:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ]
                ];
            }elseif($category == 2){
                // Ramadan General
                $shiftTimeProcessMap = [
                    
                    '06:30:00' => [
                        ['out_time_start' => '23:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 0],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '01:00:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ]
                ];
            }else{
                // Ramadan
                $shiftTimeProcessMap = [
                    '06:30:00' => [
                        ['out_time_start' => '00:00:01', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                    '08:00:00' => [
                        ['out_time_start' => '01:30:00', 'out_time_end' => null, 'amount' => 100, 'day_offset' => 1],
                    ],
                ];
            }

            // Fetch bills once to avoid repeated queries
            $getBill = DB::table('hr_bill')
                ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
                ->whereBetween('bill_date', [$startDate, $endDate])
                ->where('bill_type', $billType)
                ->get()
                ->keyBy('asdate')
                ->toArray();

            // Fetch attendance data once within the date range
            list($hours, $minutes) = explode(':', $shiftTime);
            $shiftTimeInMinutes = $hours * 60 + $minutes;

            $attQuery = DB::table('hr_attendance_aql AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.night_flag', 0)
                ->where('b.as_unit_id', $unitId)
                ->where('b.as_location', $locationId)
                ->where('m.remarks', '!=', 'DSI')
                ->where('b.as_subsection_id', '!=', 108)
                ->where('m.shift_start', '=', DB::raw("DATE_ADD(m.in_date, INTERVAL $shiftTimeInMinutes MINUTE)"));
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getQuery = $attQuery->get()
                ->keyBy('asdate')
                ->toArray();

            $insert = [];
            $data = [];
            $shiftTimeProcess = $shiftTimeProcessMap[$shiftTime] ?? [];

            foreach ($shiftTimeProcess as $timeSetting) {
                foreach ($getQuery as $att) {
                    $day = $att->in_date;
                    $dayOffset = $timeSetting['day_offset'] ?? 0;
                    $adjustedDate = date('Y-m-d', strtotime("+$dayOffset days", strtotime($day)));
                    
                    // Define the out time range based on settings
                    $outStart = $adjustedDate . ' ' . $timeSetting['out_time_start'];
                    $outEnd = $timeSetting['out_time_end'] ? $adjustedDate . ' ' . $timeSetting['out_time_end'] : null;

                    if ($outEnd) {
                        // If $outEnd exists, check if out_time is between $outStart and $outEnd
                        $validOutTime = ($att->out_time >= $outStart && $att->out_time <= $outEnd);
                    } else {
                        // If $outEnd is null, only check if out_time is after $outStart
                        $validOutTime = ($att->out_time >= $outStart);
                    }
                    
                    // Avoid duplicates by checking against `getBill`
                    if ($validOutTime && !isset($getBill[$att->in_date . $att->as_id])) {
                        $data[] = $att;
                        $insert[] = [
                            'as_id' => $att->as_id,
                            'bill_date' => $att->in_date,
                            'bill_type' => $billType,
                            'amount' => $timeSetting['amount'],
                            'pay_status' => 0,
                            'created_by' => auth()->user()->id,
                        ];
                    }
                }
            }
            // dd($data);
            // Insert all new records in bulk
            if (count($insert) > 0) {
                collect($insert)->chunk(100)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function aqlBillDinner($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 3;
            $locationId = 9;
            $insert = [];

            // Fetch existing bills once
            $getBill = DB::table('hr_bill')
                ->select(DB::raw("CONCAT(bill_date, as_id) AS asdate"), 'bill_date', 'bill_type')
                ->whereBetween('bill_date', [$startDate, $endDate])
                ->where('bill_type', $billType)
                ->get()
                ->keyBy('asdate');

            // Fetch attendance data once with conditions for multiple shifts
            $attQuery = DB::table('hr_attendance_aql AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'm.shift_start', 'm.shift_end', 'b.as_unit_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.night_flag', 1)
                ->where('b.as_unit_id', $unitId)
                ->where('b.as_location', $locationId)
                ->where('m.remarks', '!=', 'DSI')
                ->where('b.as_subsection_id', '!=', 108)
                ->whereNotIn('b.as_department_id', [53, 64])
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->where('m.shift_start', 'like', '%18:00:00')
                          ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL '26:44:59' HOUR_SECOND)"));
                    })
                    ->orWhere(function ($q) {
                        $q->where('m.shift_start', 'like', '%20:00:00')
                          ->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL '28:44:59' HOUR_SECOND)"));
                    });
                });
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getatt = $attQuery->get()
                ->keyBy('asdate');

            // Prepare data for insertion
            $insert = $getatt->reject(function ($att) use ($getBill, $billType) {
                $asdate = $att->in_date . $att->as_id;
                return isset($getBill[$asdate]) && $getBill[$asdate]->bill_type == $billType;
            })->map(function ($att) use ($billType) {
                return [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => $billType,
                    'amount' => 50,
                    'pay_status' => 0,
                    'created_by' => auth()->user()->id,
                ];
            })->values();

            // Insert records in chunks
            if ($insert->isNotEmpty()) {
                $insert->chunk(100)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function fcl2BillTiffin($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 10;
            $insert = [];
            // Fetch attendance data for all dates in one query
            $attQuery = DB::table('hr_attendance AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 20:59:59')"))
                ->where('m.in_time', '<', DB::raw("CONCAT(m.in_date, ' 11:00:00')"))
                ->whereNotNull('m.shift_end')
                ->whereDate('m.shift_end', DB::raw('m.in_date'))
                ->where('b.as_unit_id', $unitId)
                ->whereNotIn('b.as_location', [12, 13])
                ->where('m.remarks', '!=', 'DSI')
                ->where(function ($query) {
                    // Employees with as_emp_type_id = 3
                    $query->where('b.as_emp_type_id', 3)
                        ->whereNotIn('b.as_designation_id', [408, 397, 218, 229, 204, 211, 356, 470, 407, 221, 293, 375, 449, 196, 454, 402, 463]);

                    // Employees with as_emp_type_id != 3
                    $query->orWhere(function ($q) {
                        $q->where('b.as_emp_type_id', '!=', 3)
                            ->whereNotIn('b.as_subsection_id', [185, 108])
                            ->whereNotIn('b.as_designation_id', [408, 397, 218, 229, 204, 211, 356, 470, 407, 221, 293, 375, 449, 196, 454, 402, 463])
                            ->whereNotIn('b.as_department_id', [53, 56, 52]);
                    });
                });
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getatt = $attQuery->get()
                ->keyBy('asdate');

            // Prepare data for insertion
            foreach ($getatt as $att) {
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => $billType,
                    'amount' => 35,
                    'pay_status' => 0,
                    'created_by' => auth()->user()->id,
                ];
            }

            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(200);
                foreach ($chunk as $key => $n) {        
                    DB::table('hr_bill')->insertOrIgnore(collect($n)->toArray());
                }
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function billIftar($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = $request['unit_id'];
            if($unitId == 1) {
                $unitIds = [1,4,5];
            }else{
                $unitIds = [$unitId];
            }

            $tb = get_att_table($unitId);
            $tbm =  $tb.' AS m';

            $insert = [];
            $attQuery = DB::table($tbm)
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
                ->leftJoin('hr_as_basic_info as b', 'm.as_id', 'b.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate]);
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }

            $getatt = $attQuery->get();
            // dd($getatt);
            foreach ($getatt as $att) {
                $data[] = $att;
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 4,
                    'amount' => 30,
                    'pay_status' => 0
                ];
            }
            
            // Insert records in chunks
            if (!empty($insert)) {
                collect($insert)->chunk(200)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function mbmBillTiffin($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $billType = $request['bill_type'];
            $unitId = 1;
            $unitIds = [1,4,5];
            $insert = [];
            // Fetch attendance data for all dates in one query
            $attQuery = DB::table('hr_attendance_mbm AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_location', 'b.associate_id', 'b.as_emp_type_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate]);
            if(isset($request['billing_time']) && $request['billing_time'] == 1) {
                $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 20:29:59')"));
            } else {
                // $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 20:59:59')"));
                // $attQuery->where('m.out_time', '>', DB::raw("DATE_ADD(m.shift_start, INTERVAL '12:59:59' HOUR_SECOND)"));
                $attQuery->whereRaw("m.out_time > ADDTIME(m.shift_start, '12:59:59')");
            }
            $attQuery->where('m.in_time', '<', DB::raw("CONCAT(m.in_date, ' 11:00:00')"))
                ->whereNotNull('m.shift_end')
                ->whereDate('m.shift_end', DB::raw('m.in_date'))
                ->whereIn('b.as_unit_id', $unitIds)
                ->whereNotIn('b.as_location', [12, 13])
                ->where('m.remarks', '!=', 'DSI')
                ->where(function ($query) {
                    // Employees with as_emp_type_id = 3
                    $query->where('b.as_emp_type_id', 3)
                        ->whereNotIn('b.as_designation_id', [408, 397, 218, 229, 204, 211, 356, 470, 407, 221, 293, 375, 449, 196, 454, 402, 463, 428]);

                    // Employees with as_emp_type_id != 3
                    $query->orWhere(function ($q) {
                        $q->where('b.as_emp_type_id', '!=', 3)
                            ->whereNotIn('b.as_subsection_id', [185, 108])
                            ->whereNotIn('b.as_designation_id', [408, 397, 218, 229, 204, 211, 356, 470, 407, 221, 293, 375, 449, 196, 454, 402, 463])
                            ->whereNotIn('b.as_department_id', [53, 56, 52, 54, 55]);
                    });
                });
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getatt = $attQuery->get()->keyBy('asdate');

            // Prepare data for insertion
            foreach ($getatt as $att) {
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 1,
                    'amount' => 35,
                    'pay_status' => 0,
                    'created_by' => auth()->user()->id,
                ];
            }
            
            // Insert records in chunks
            if (!empty($insert)) {
                collect($insert)->chunk(200)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function mbmBillNight($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $insert = [];

            // Fetch attendance data for all dates in one query
            $attQuery = DB::table('hr_attendance_mbm AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id', 'b.as_ot', 'b.as_designation_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->whereNotIn('b.as_location', [12, 13])
                ->whereNotIn('b.as_subsection_id', [108])
                ->where(function ($query) {
                    $query->where('m.shift_start', 'like', '%20:00:00');
                    $query->orWhere('m.shift_start', 'like', '%19:00:00');
                })
                // ->where('m.shift_start', 'like', '%20:00:00')
                ->where('m.night_flag', 1);
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
            $getatt = $attQuery->get()->keyBy('asdate');
            $stepOne = [198, 264, 511, 458]; // All Junior Officers/Junior Executives- 150 Taka
            $stepTwo = [252, 242, 506, 297, 512, 370, 418, 380, 419]; // All Officers/Senior Officers/Executives/Senior Executives - 200 Taka
            $stepThree = [206, 230]; // All Assistant Managers/Deputy Manager- 250 Taka
            $stepfour = [289, 356]; // All Managers/Senior Managers- 300 Taka
            // Prepare data for insertion
            foreach ($getatt as $att) {
                $amount = 0;
                if($att->as_ot == 1) {
                    $amount = 100;
                } else if(in_array($att->as_designation_id, $stepOne)) {
                    $amount = 150;
                } else if(in_array($att->as_designation_id, $stepTwo)) {
                    $amount = 200;
                } else if(in_array($att->as_designation_id, $stepThree)) {
                    $amount = 250;
                } else if(in_array($att->as_designation_id, $stepfour)) {
                    $amount = 300;
                }
                if($amount > 0) {
                    $insert[] = [
                        'as_id' => $att->as_id,
                        'bill_date' => $att->in_date,
                        'bill_type' => 5,
                        'amount' => $amount,
                        'pay_status' => 0,
                    ];
                }
            }
            // dd($insert);
            // Insert records in chunks
            if (!empty($insert)) {
                collect($insert)->chunk(200)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function mbmBillNightOld($request, $process)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $startDate = date('Y-m-d', strtotime($request['from_date']));
            $endDate = date('Y-m-d', strtotime($request['to_date']));
            $insert = [];

            // Fetch attendance data for all dates in one query
            $attQuery = DB::table('hr_attendance_mbm AS m')
                ->select(DB::raw("CONCAT(m.in_date, m.as_id) AS asdate"), 'm.in_date', 'm.in_time', 'm.out_time', 'm.as_id')
                ->join('hr_as_basic_info AS b', 'b.as_id', '=', 'm.as_id')
                ->whereBetween('m.in_date', [$startDate, $endDate])
                ->whereNotIn('b.as_location', [12, 13]);
            if(isset($request['billing_time']) && $request['billing_time'] == 1) {
                $attQuery->where('m.out_time', '>', DB::raw("CONCAT(m.in_date, ' 23:59:59')"));
            } else {
                $attQuery->where('m.out_time', '>', DB::raw("DATE_ADD(m.in_date, INTERVAL 1 DAY) + INTERVAL '00:59:59' HOUR_SECOND"));
            }
            $attQuery->where('m.in_time', '<', DB::raw("CONCAT(m.in_date, ' 11:00:00')"))
                ->where('m.night_flag', 0)
                ->where('m.remarks', '!=', 'DSI');
            if(!empty($request['exclusion'])) {
                $attQuery->whereNotIn('b.associate_id', $request['exclusion']);
            }
                
            $getatt = $attQuery->get()->keyBy('asdate');
            // Prepare data for insertion
            foreach ($getatt as $att) {
                $insert[] = [
                    'as_id' => $att->as_id,
                    'bill_date' => $att->in_date,
                    'bill_type' => 5,
                    'amount' => 100,
                    'pay_status' => 0,
                ];
            }
            
            // Insert records in chunks
            if (!empty($insert)) {
                collect($insert)->chunk(200)->each(function ($chunk) {
                    DB::table('hr_bill')->insertOrIgnore($chunk->toArray());
                });
            }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Done';
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

}
