<?php

use App\User;
use Carbon\Carbon;
use App\Models\Hr\Area;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\UserLog;
use App\Models\District;
use App\Models\Employee;
use App\Models\Hr\Floor;
use App\Models\Hr\Leave;
use App\Models\Hr\Shift;
use App\Models\Upazilla;
use App\Models\Hr\EmpType;
use App\Models\Hr\Section;
use App\Models\Hr\BillType;
use App\Models\Hr\Location;
use App\Models\Merch\Style;
use Illuminate\Support\Str;
use App\Models\Hr\BonusType;
use App\Models\Hr\Assessment;
use App\Models\Hr\Department;
use App\Models\Hr\Subsection;
use App\Models\Hr\Designation;
use App\Models\Hr\EarnedLeave;
use App\Models\Hr\SalaryAudit;
use App\Models\Hr\LeaveApproval;
use App\Models\Merch\OrderEntry;
use App\Models\Hr\MaternityLeave;
use App\Models\Hr\HrMonthlySalary;
use Illuminate\Support\Facades\DB;
use App\Models\Hr\EarnLeaveProcess;
use Illuminate\Support\Facades\Log;
use App\Models\Hr\WorkerRecruitment;
use App\Models\Hr\HrAllGivenBenefits;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\Commercial\SalesContractAmend;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Resources\EloquentBaseDataTableCollection;
use App\Models\PmsModels\Accounts\CostCentre;

if(!function_exists('check_permission')){

    function check_permission($permission)
    {
        $perm = false;
        if(auth()->user()->can($permission) || auth()->user()->hasRole('Super Admin')){
            $perm = true;
        }

        return $perm;
    }
}

if(!function_exists('get_att_table')){

	function get_att_table($unit = null)
	{
		$tableName = "";
        // all mbm unit 145
        if($unit== 1 || $unit == 4 || $unit ==5 || $unit ==145){
            $tableName= "hr_attendance_mbm";
        }
        else if($unit==2){
            $tableName= "hr_attendance_ceil";
        }
        else if($unit==3){
            $tableName= "hr_attendance_aql";
        }
        else if($unit==8){
            $tableName= "hr_attendance_cew";
        }else {
            $tableName= "hr_attendance";
        }

        return $tableName;
	}
}

if(!function_exists('get_att_model')){

    function get_att_model($unit = null)
    {
        $modelName = "";
        // all mbm unit 145
        if($unit== 1 || $unit == 4 || $unit ==5 || $unit ==145){
            $modelName= "\App\Models\Hr\AttMBM";
        }
        else if($unit==2){
            $modelName= "\App\Models\Hr\AttCEIL";
        }
        else if($unit==3){
            $modelName= "\App\Models\Hr\AttAQL";
        }
        else if($unit==8){
            $modelName= "\App\Models\Hr\AttCEW";
        }else {
            $modelName= "\App\Models\Hr\Attendace";
        }

        return $modelName;
    }
}

if(!function_exists('sselected')){
    function sselected($value1, $value2)
    {
        if($value1 == $value2) {
            return "selected='selected'";
        }
        return '';
    }
}

if(!function_exists('salary_lock_date')){
    function salary_lock_date()
    {
        return  Cache::remember('salary_lock_date', 100000000, function () {
            return DB::table('hr_system_setting')->first()->salary_lock;
        });

    }
}

/*
 * Get maximum salary from benefits table
 */

if(!function_exists('get_salary_max')){
    function get_salary_max()
    {
        return  Cache::remember('salary_max', 100000000, function () {
            return DB::table('hr_benefits')->max('ben_current_salary');
        });

    }
}

/*
 * Get minimum salary from benefits table
 */

if(!function_exists('get_salary_min')){
    function get_salary_min()
    {
        return  Cache::remember('salary_min', 100000000, function () {
            return DB::table('hr_benefits')->min('ben_current_salary');
        });

    }
}



if(!function_exists('maritial_bangla')){
    function maritial_bangla($info)
    {
        if($info == 'Married'){
            $status = 'বিবাহিত';
        }else if($info == 'Unmarried'){
            $status = 'অবিবাহিত';
        }else{
            $status = '';
        }
        return $status;
    }
}

if(!function_exists('religion_bangla')){
    function religion_bangla($info)
    {
        if($info == 'Islam'){
            $status = 'ইসলাম';
        }else if($info == 'Hinduism'){
            $status = 'হিন্দু';
        }else if($info == 'Christians'){
            $status = 'খ্রিস্টান';
        }else if($info == 'Buddhists'){
            $status = 'বৌদ্ধ';
        }else{
            $status = '';
        }
        return $status;
    }
}

if(!function_exists('monthly_activity_close')){
    function monthly_activity_close($data){
        $flag = 1; // lock
        $salaryStatus = SalaryAudit::checkSalaryAuditStatus($data);
        if($salaryStatus == null){
            $flag = 0; // unlock
        }else{
            if($salaryStatus->hr_audit == null){
                $flag = 0; // unlock
            }
        }

        return $flag;
    }
}

if(!function_exists('number_to_time')){
    function number_to_time($number)
    {
        $number = round($number,1);
        $hour = explode(".", $number);
        if(isset($hour[1])){
            return $hour[0].':'.round($hour[1]*6);
        }else
            return $hour[0];
    }
}

if(!function_exists('eng_to_bn')){
    function eng_to_bn($value)
    {
        $en = array('0','1','2','3','4','5','6','7','8','9', 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December',',');
        $bn = array('০', '১', '২', '৩',  '৪', '৫', '৬', '৭', '৮', '৯', 'জানুয়ারী', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর',',');

        return str_replace($en, $bn, $value);
    }
}

if(!function_exists('num_to_bn_month')){
    function num_to_bn_month($value)
    {

        $month = array('','জানুয়ারী', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর');

        return $month[(int) $value];
    }
}

if(!function_exists('date_to_bn_month')){
    function date_to_bn_month($date)
    {
        $n_month = date('n', strtotime($date));
        $n_year = eng_to_bn(date('Y', strtotime($date)));

        $month = array('','জানুয়ারী', 'ফেব্রুয়ারি', 'মার্চ', 'এপ্রিল', 'মে', 'জুন', 'জুলাই', 'আগস্ট', 'সেপ্টেম্বর', 'অক্টোবর', 'নভেম্বর', 'ডিসেম্বর');

        return $month[$n_month].', '.$n_year;
    }
}

if(!function_exists('bn_money')){
    function bn_money($value)
    {
        return preg_replace("/(\d+?)(?=(\d\d)+(\d)(?!\d))(\.\d+)?/i", "$1,", $value);
    }
}

if(!function_exists('num_to_word')){
    function num_to_word($num)
    {
        $num = str_replace(array(',', ' '), '' , trim($num));
        if(! $num) {
            return false;
        }
        $num = (int) $num;
        $words = array();
        $list1 = array('', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven',
            'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
        );
        $list2 = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety', 'hundred');
        $list3 = array('', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion', 'sextillion', 'septillion',
            'octillion', 'nonillion', 'decillion', 'undecillion', 'duodecillion', 'tredecillion', 'quattuordecillion',
            'quindecillion', 'sexdecillion', 'septendecillion', 'octodecillion', 'novemdecillion', 'vigintillion'
        );
        $num_length = strlen($num);
        $levels = (int) (($num_length + 2) / 3);
        $max_length = $levels * 3;
        $num = substr('00' . $num, -$max_length);
        $num_levels = str_split($num, 3);
        for ($i = 0; $i < count($num_levels); $i++) {
            $levels--;
            $hundreds = (int) ($num_levels[$i] / 100);
            $hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' hundred' . ' ' : '');
            $tens = (int) ($num_levels[$i] % 100);
            $singles = '';
            if ( $tens < 20 ) {
                $tens = ($tens ? ' ' . $list1[$tens] . ' ' : '' );
            } else {
                $tens = (int)($tens / 10);
                $tens = ' ' . $list2[$tens] . ' ';
                $singles = (int) ($num_levels[$i] % 10);
                $singles = ' ' . $list1[$singles] . ' ';
            }
            $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_levels[$i] ) ) ? ' ' . $list3[$levels] . ' ' : '' );
        } //end for loop
        $commas = count($words);
        if ($commas > 1) {
            $commas = $commas - 1;
        }
        return implode(' ', $words);
    }
}




if(!function_exists('number_to_time_format')){
    function number_to_time_format($number)
    {
        $number = round($number,1);
        $hour = explode(".", $number);
        if(isset($hour[1])){
            $hour[1] = round($hour[1]*6);
        }else{
            $hour[1] = '00';
        }
        return $hour[0].':'.$hour[1];
    }
}


if(!function_exists('log_file_write')){

    function log_file_write($message, $event_id)
    {
        $log_message = date("Y-m-d H:i:s")." \"".auth()->user()->associate_id."\" ".$message." ".$event_id.PHP_EOL;
        $log_message .= file_get_contents("assets/log.txt");
        file_put_contents("assets/log.txt", $log_message);

        // store user log
        $logs = UserLog::where('log_as_id', auth()->user()->associate_id)->orderBy('updated_at','ASC')->get();

        if(count($logs)<3){
            $user_log= new UserLog();
        }else{
            $user_log = $logs->first();
            $user_log->id = $logs->first()->id;
        }
            $user_log->log_as_id = auth()->user()->associate_id;
            $user_log->log_message = $message;
            $user_log->log_table = '';
            $user_log->log_row_no = $event_id;
            $user_log->save();
    }
}

if(!function_exists('emp_remain_leave_check')){
    function emp_remain_leave_check($request)
    {
        $statement = [];
        $statement['stat'] = "false";
        $associate_id = $request->associate_id;
        if(auth()->user()->associate_id == $associate_id){
            $hello = 'You have';
        }else{
            $hello = 'This employee has';
        }

        $member_join_date = DB::table('hr_as_basic_info')->where('associate_id', $associate_id)->first();
        $member_join_year = date('Y', strtotime($member_join_date->as_doj));
        $member_join_month = date('m', strtotime($member_join_date->as_doj));


        if($request->leave_type== "Earned"){
            $statement['stat'] = "true";
            /*$earned = DB::table('hr_earned_leave')
                        ->select(DB::raw('sum(earned - enjoyed) as l'))
                        ->where('associate_id', $associate_id)
                        ->groupBy('associate_id')->first()->l??0;
            //dd($earned, $request->sel_days);
            $avail = (int) ($earned/2);
            if($avail >= $request->sel_days){
                $statement['stat'] = "true";
            }else{
                $statement['stat'] = "false";
                if($earned >0){
                    $statement['msg'] = $hello.' only '.$earned.' day(s) of Earned Leave and you can take only '.$avail. ' day(s)' ;
                }else{
                    $statement['msg'] = $hello.' no earned leave';
                }
            }*/
        }



        if($request->leave_type== "Casual"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual
                    ")
                )
                ->where("leave_ass_id", $associate_id)
                ->where("leave_status", "1")
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();

            if ($member_join_year == Carbon::now()->year){
                $casual = ceil((10/12)*(12-($member_join_month-1)))-$leaves->casual;
            } else{
                $casual = 10-$leaves->casual;
            }

            if($request->sel_days <= $casual){
                $statement['stat'] = "true";
            }else{
                $statement['msg'] = $hello.' '.$casual.' day(s) of Casual Leave';
            }
        }
        // Sick Leave Restriction
        if($request->leave_type== "Sick"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick
                    ")
                )
                ->where("leave_ass_id", $associate_id)
                ->where("leave_status", "1")
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();

            if ($member_join_year == Carbon::now()->year){
                $sick = ceil((14/12)*(12-($member_join_month-1)))-$leaves->sick;
            } else{
                $sick = 14-$leaves->sick;
            }
            if($request->sel_days <= $sick){
                $statement['stat'] = "true";
            }else{
                if ($member_join_year == Carbon::now()->year){
                    $sick = ceil((14/12)*(12-($member_join_month-1)))-$leaves->sick;
                    $statement['msg'] = $hello.' '.$sick.' day(s) of Sick('.ceil((14/12)*(12-($member_join_month-1))).') Leave';
                } else{
                    $statement['msg'] = $hello.' '.$sick.' day(s) of Sick(14) Leave';
                }
            }
        }
        // Maternity Leave Restriction
        if($request->leave_type== "Maternity"){
            $leaves = DB::table("hr_leave")
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Maternity' THEN DATEDIFF(leave_to, leave_from)+1 END) AS maternity
                    ")
                )
                ->where("leave_ass_id", $request->associate_id)
                ->where("leave_status", 1)
                ->where(function ($q){
                    $q->where(DB::raw("YEAR(leave_from)"), '=', date("Y"));
                })
                ->first();
            $remain = 112-($leaves->maternity??0);
            //dd($request->sel_days);
            if($leaves == null || ($leaves != null && $request->sel_days< $remain) ) {
                $statement['stat'] = "true";
            }else if (($leaves != null && $request->sel_days > $remain)){
                $statement['msg'] = $hello.' only '.$remain.' day(s) remain';
            }else{
                $statement['msg'] = $hello.' already taken Maternity Leave';
            }
        }
        if($request->leave_type == "Special"){
            $statement['stat'] = "true";
        }

        if($statement['stat'] == 'true'){
            $from_date = new \DateTime($request->from_date);
            $to_date = new \DateTime($request->to_date);
            $to_date->modify("+1 day");
            $interval = DateInterval::createFromDateString('1 day');
            $period = new DatePeriod($from_date, $interval, $to_date);
            //dd($period );
            $statement['msg'] = $hello.' already taken/applied for leave at <br>';
            foreach ($period as $dt) {
                $leave = Leave::where('leave_from','<=', $dt->format("Y-m-d"))
                            ->where('leave_to','>=', $dt->format("Y-m-d"))
                            ->where('leave_ass_id', $request->associate_id)
                            ->when($request, function($query) use ($request) {
                                if(isset($request->leave_id)){
                                    $query->where('id', '!=', $request->leave_id);
                                }
                            })
                            ->first();
                if($leave){
                    if($leave->leave_status == 1){
                        $status = '<span style="color:#00b300;">Approved</span>';
                    }else if($leave->leave_status == 0){
                        $status = 'Applied';
                    }else{
                        $status = '';
                    }
                    $statement['stat'] = "false";
                    $statement['msg'] .= $dt->format("Y-m-d").' <span style="color:#000;">--- '.$leave->leave_type.'---</span> '.$status.'<br>';
                }
            }
        }

        return $statement;
    }
}

if(!function_exists('get_unit_name_by_id')){
    function get_unit_name_by_id($id)
    {
        $unit_name = '';
        if(is_numeric($id)) {
            $unit = unit_by_id();
            $unit_name = $unit[$id]->hr_unit_short_name??'';

        }

        return $unit_name;
    }
}

if(!function_exists('emp_status_name')){
    function emp_status_name($status)
    {
        $name = '';
        if($status == 1) {
            $name = 'active';
        } else if($status == 2) {
            $name = 'resign';
        } else if($status == 3) {
            $name = 'terminate';
        } else if($status == 4) {
            $name = 'suspend';
        } else if($status == 5) {
            $name = 'left';
        } else if($status == 6) {
            $name = 'maternity';
        } else if($status == 25){
            $name = 'Left & Resign';
        } else if($status == 7){
            $name = 'Death';
        }
        return $name;
    }
}

if(!function_exists('num_to_time')){
    function num_to_time($number){
        $number = round($number,1);
        $hour = explode(".", $number);
        if(isset($hour[1])){
            return $hour[0].':'.round($hour[1]*6);
        }else
            return $hour[0];
    }
}

if(!function_exists('emp_profile_picture')){
    function emp_profile_picture($employee)
    {
        if($employee == null){
            return '/assets/images/user/09.jpg';
        }
        $default = ($employee->as_gender == 'Female'?'/assets/images/user/1.jpg':'/assets/images/user/09.jpg');

        if($employee->as_pic != null && file_exists(public_path($employee->as_pic))){
            $image = $employee->as_pic;
        }else{
            $image = $default;
        }
        return $image;
    }
}

if(!function_exists('get_employee_by_id'))
{
    function get_employee_by_id($associate_id = null)
    {
        $emp = Employee::select(
                'hr_as_basic_info.*',
                'u.hr_unit_id',
                'u.hr_unit_name',
                'u.hr_unit_short_name',
                'u.hr_unit_name_bn',
                'u.hr_unit_address',
                'u.hr_unit_address_bn',
                'f.hr_floor_name',
                'f.hr_floor_name_bn',
                'l.hr_line_name',
                'l.hr_line_name_bn',
                'dp.hr_department_name',
                'dp.hr_department_name_bn',
                'dg.hr_designation_name',
                'dg.hr_designation_name_bn',
                'dg.hr_designation_grade',
                'a.*',
                'be.*',
                'm.*',
                'e.hr_emp_type_name',
                'ar.hr_area_name',
                'se.hr_section_name',
                'se.hr_section_name_bn',
                'sb.hr_subsec_name',
                'sb.hr_subsec_name_bn',
                'bn.*',
                # unit/floor/line/shif
                DB::raw("
                    CONCAT_WS('. ',
                        CONCAT('Unit: ', u.hr_unit_short_name),
                        CONCAT('Floor: ', f.hr_floor_name),
                        CONCAT('Line: ', l.hr_line_name)
                    ) AS unit_floor_line
                "),
                # permanent district & upazilla
                "per_dist.dis_name AS permanent_district",
                "per_dist.dis_name_bn AS permanent_district_bn",
                "per_upz.upa_name AS permanent_upazilla",
                "per_upz.upa_name_bn AS permanent_upazilla_bn",
                # present district & upazilla
                "pres_dist.dis_name AS present_district",
                "pres_dist.dis_name_bn AS present_district_bn",
                "pres_upz.upa_name AS present_upazilla",
                "pres_upz.upa_name_bn AS present_upazilla_bn"
            )
            ->leftJoin('hr_area AS ar', 'ar.hr_area_id', '=', 'hr_as_basic_info.as_area_id')
            ->leftJoin('hr_section AS se', 'se.hr_section_id', '=', 'hr_as_basic_info.as_section_id')
            ->leftJoin('hr_subsection AS sb', 'sb.hr_subsec_id', '=', 'hr_as_basic_info.as_subsection_id')
            ->leftJoin('hr_emp_type AS e', 'e.emp_type_id', '=', 'hr_as_basic_info.as_emp_type_id')
            ->leftJoin('hr_unit AS u', 'u.hr_unit_id', '=', 'hr_as_basic_info.as_unit_id')
            ->leftJoin('hr_floor AS f', 'f.hr_floor_id', '=', 'hr_as_basic_info.as_floor_id')
            ->leftJoin('hr_line AS l', 'l.hr_line_id', '=', 'hr_as_basic_info.as_line_id')
            ->leftJoin('hr_department AS dp', 'dp.hr_department_id', '=', 'hr_as_basic_info.as_department_id')
            ->leftJoin('hr_designation AS dg', 'dg.hr_designation_id', '=', 'hr_as_basic_info.as_designation_id')
            ->leftJoin("hr_as_adv_info AS a", "a.emp_adv_info_as_id", "=", "hr_as_basic_info.associate_id")
            ->leftJoin('hr_benefits AS be',function ($leftJoin) {
                $leftJoin->on('be.ben_as_id', '=' , 'hr_as_basic_info.associate_id') ;
                $leftJoin->where('be.ben_status', '=', '1') ;
            })
            ->leftJoin('hr_med_info AS m', 'm.med_as_id', '=', 'hr_as_basic_info.associate_id')

            #permanent district & upazilla
            ->leftJoin('hr_dist AS per_dist', 'per_dist.dis_id', '=', 'a.emp_adv_info_per_dist')
            ->leftJoin('hr_upazilla AS per_upz', 'per_upz.upa_id', '=', 'a.emp_adv_info_per_upz')
            #present district & upazilla
            ->leftJoin('hr_dist AS pres_dist', 'pres_dist.dis_id', '=', 'a.emp_adv_info_pres_dist')
            ->leftJoin('hr_upazilla AS pres_upz', 'pres_upz.upa_id', '=', 'a.emp_adv_info_pres_upz')
            ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'hr_as_basic_info.associate_id')
            ->where("hr_as_basic_info.associate_id", $associate_id)
            ->whereIn('hr_as_basic_info.as_unit_id', auth()->user()->unit_permissions())
            ->first();

        if($emp){
            $emp->as_pic = emp_profile_picture($emp);
        }

        return $emp;
    }
}

if(!function_exists('get_complete_user_info')){
    function get_complete_user_info($associate_id = null)
    {
        $info= DB::table('hr_as_basic_info AS b')
            ->select(
                'b.*',
                'a.*',
                'be.*',
                'm.*',
                'bn.*'
            )
            ->leftJoin("hr_as_adv_info AS a", "a.emp_adv_info_as_id", "=", "b.associate_id")
            ->leftJoin('hr_benefits AS be',function ($leftJoin) {
                $leftJoin->on('be.ben_as_id', '=' , 'b.associate_id') ;
                $leftJoin->where('be.ben_status', '=', '1') ;
            })
            ->leftJoin('hr_med_info AS m', 'm.med_as_id', '=', 'b.associate_id')
            ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', '=', 'b.associate_id')
            ->where("b.associate_id", $associate_id)
            ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
            ->first();

            $infocount=0; $totalinfo=0;
            foreach ($info as $key =>$infovalue)
            {
                if($infovalue!=null){ $infocount++;}
                $totalinfo++;
            }
            $per_complete=round((($infocount/$totalinfo)*100), 2);
        return $per_complete;
    }
}

if(!function_exists('get_earned_leave')){
    function get_earned_leave($leaves, $as_id, $associate_id, $unit_id)
    {
        $table = get_att_table($unit_id).' AS a';
        $leavesForEarned = collect($leaves)->sortBy('year');


        $earnedLeaves = [];
        if(count($leavesForEarned)>0){
            $remainEarned = 0;
            foreach($leavesForEarned AS $yearlyLeave){

                $attendance = DB::table($table)
                                ->where('a.as_id',$as_id)
                                ->whereYear('a.in_time', $yearlyLeave->year)
                                ->count();

                $earnedTotal = intval($attendance/18)+$remainEarned;


                $enjoyed = DB::table("hr_leave")
                            ->select(
                                DB::raw("
                                    SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS enjoyed
                                ")
                            )
                            ->where("leave_ass_id", $associate_id)
                            ->where("leave_status", "1")
                            ->where(DB::raw("YEAR(leave_from)"), '=', $yearlyLeave->year)
                            ->value("enjoyed");

                $remainEarned = $earnedTotal-$enjoyed;

                $earnedLeaves[$yearlyLeave->year]['remain'] = $remainEarned;
                $earnedLeaves[$yearlyLeave->year]['enjoyed'] = $enjoyed;
                $earnedLeaves[$yearlyLeave->year]['earned'] = $earnedTotal;

            }
        }else{
            $yearAtt = DB::table($table)
                        ->select(DB::raw('count(as_id) as att'))
                        ->where('a.as_id',$as_id)
                        ->groupBy(DB::raw('Year(in_time)'))
                        ->first();
            //dd($yearAtt);
            $earnedTotal = 0;
            if($yearAtt!= null){
                foreach ($yearAtt as $key => $att) {
                    $earnedTotal += intval($att/18);
                }

            }
            $earnedLeaves[date('Y')]['remain'] = $earnedTotal;
            $earnedLeaves[date('Y')]['enjoyed'] = 0;
            $earnedLeaves[date('Y')]['earned'] = $earnedTotal;
        }
        return $earnedLeaves;

    }
}


/*-------------------------------------
 * Cache methods
 *------------------------------------*/
if(!function_exists('employee_count')){
    function employee_count()
    {

        return DB::table('hr_as_basic_info')->select(
                DB::raw("
                  COUNT(CASE WHEN as_gender = 'Male' THEN as_id END) AS males,
                  COUNT(CASE WHEN as_gender = 'Female' THEN as_id END) AS females,
                  COUNT(CASE WHEN as_ot = '0' THEN as_id END) AS non_ot,
                  COUNT(CASE WHEN as_ot = '1' THEN as_id END) AS ot,
                  COUNT(CASE WHEN as_status != '1' THEN as_id END) AS inactive,
                  COUNT(CASE WHEN as_status = '1' THEN as_id END) AS active,
                  COUNT(CASE WHEN as_doj = CURDATE() THEN as_id END) AS todays_join,
                  COUNT(*) AS total
                ")
            )
            ->where('as_status',1)
            ->whereIn('as_unit_id', auth()->user()->unit_permissions())
            ->whereIn('as_location', auth()->user()->location_permissions())
            ->first();
    }
}

if(!function_exists('cache_att_all')){
    function cache_att_all()
    {
        Cache::put('att_mbm', cache_att_mbm(), 1000000);
        Cache::put('att_aql', cache_att_aql(), 1000000);
        Cache::put('att_ceil', cache_att_ceil(), 1000000);
        // Cache::put('att_mbm2', cache_att_mbm2(), 1000000);
        // Cache::put('att_mfw', cache_att_mfw(), 1000000);
        // Cache::put('att_mfw', cache_att_cew(), 1000000);
    }
}


if(!function_exists('cache_today_att')){
    function cache_today_att()
    {

        $today = date("Y-m-d");
        $data = [];

        $mbm = DB::table('hr_attendance_mbm AS a')
                ->where('a.in_date', $today)
                ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'a.as_id')
                ->pluck('b.associate_id','b.associate_id')->toArray();

        $ceil =  DB::table('hr_attendance_ceil AS a')
                ->where('a.in_date', $today)
                ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'a.as_id')
                ->pluck('b.associate_id','b.associate_id')->toArray();

        $aql = DB::table('hr_attendance_aql AS a')
                ->where('a.in_date', $today)
                ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'a.as_id')
                ->pluck('b.associate_id','b.associate_id')->toArray();

        $cew = DB::table('hr_attendance_cew AS a')
                ->where('a.in_date', $today)
                ->leftJoin('hr_as_basic_info AS b', 'b.as_id', 'a.as_id')
                ->pluck('b.associate_id','b.associate_id')->toArray();

        $data['present']  = array_merge($mbm,$ceil,$aql,$cew);



        $data['leave'] = DB::table('hr_leave')
                 ->where('leave_from', '<=', $today)
                 ->where('leave_to',   '>=', $today)
                 ->where('leave_status', '=', 1)
                 ->pluck('leave_ass_id','leave_ass_id')->toArray();

        $data['absent'] = DB::table('hr_absent')
                       ->where('date',$today)
                       ->pluck('associate_id','associate_id')->toArray();

        $data['holiday'] = DB::table('holiday_roaster')
                           ->where('date',$today)
                           ->where('remarks','Holiday')
                           ->pluck('as_id','as_id')->toArray();
        return [
            'date' => $today,
            'data' => $data
        ];

    }
}


if(!function_exists('cache_daily_operation')){
    function cache_daily_operation($unit = null)
    {

        Cache::put('today_att', cache_today_att($unit), 1000000);
        cache_att_all();
        Cache::put('monthly_ot', cache_monthly_ot(), 1000000);
        Cache::put('monthly_salary', cache_monthly_salary(), 1000000);
    }
}

if(!function_exists('cache_att_all_mbm')){
    function cache_att_all_mbm()
    {
        return DB::table('hr_attendance_mbm as m')
        ->select('m.as_id', 'm.in_date')
        // ->whereMonth('m.in_date',date('m'))
        // ->whereYear('m.in_date',date('Y'))
        ->whereBetween('m.in_date', [date('Y-m-01'), date('Y-m-t')])
        ->get()
        ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_att_mbm')){
    function cache_att_mbm()
    {
        return DB::table('hr_attendance_mbm as m')
        ->select('b.as_id', 'm.in_date')
        // ->whereMonth('m.in_date',date('m'))
        // ->whereYear('m.in_date',date('Y'))
        ->whereBetween('m.in_date', [date('Y-m-01'), date('Y-m-t')])
        ->leftJoin('hr_as_basic_info as b','b.as_id','m.as_id')
        ->where('b.as_unit_id', 1)
        ->get()
        ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_att_mbm2')){
    function cache_att_mbm2()
    {
        return DB::table('hr_attendance_mbm as m')
        ->select('b.as_id', 'm.in_date')
        // ->whereMonth('m.in_date',date('m'))
        // ->whereYear('m.in_date',date('Y'))
        ->whereBetween('m.in_date', [date('Y-m-01'), date('Y-m-t')])
        ->leftJoin('hr_as_basic_info as b','b.as_id','m.as_id')
        ->where('b.as_unit_id', 5)
        ->get()
        ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_att_mfw')){
    function cache_att_mfw()
    {
        return DB::table('hr_attendance_mbm as m')
        ->select('b.as_id', 'm.in_date')
        // ->whereMonth('m.in_date',date('m'))
        // ->whereYear('m.in_date',date('Y'))
        ->whereBetween('m.in_date', [date('Y-m-01'), date('Y-m-t')])
        ->leftJoin('hr_as_basic_info as b','b.as_id','m.as_id')
        ->where('b.as_unit_id', 4)
        ->get()
        ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_att_aql')){
    function cache_att_aql()
    {
        return DB::table('hr_attendance_aql')
            ->select('as_id', 'in_date')
            // ->whereMonth('in_date',date('m'))
            // ->whereYear('in_date',date('Y'))
            ->whereBetween('in_date', [date('Y-m-01'), date('Y-m-t')])
            ->get()
            ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_att_ceil')){
    function cache_att_ceil()
    {
        return DB::table('hr_attendance_ceil')
            ->select('as_id', 'in_date')
            // ->whereMonth('in_date',date('m'))
            // ->whereYear('in_date',date('Y'))
            ->whereBetween('in_date', [date('Y-m-01'), date('Y-m-t')])
            ->get()
            ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_att_cew')){
    function cache_att_cew()
    {
        return DB::table('hr_attendance_cew')
            ->select('as_id', 'in_date')
            // ->whereMonth('in_date',date('m'))
            // ->whereYear('in_date',date('Y'))
            ->whereBetween('in_date', [date('Y-m-01'), date('Y-m-t')])
            ->get()
            ->groupBy('in_date')->toArray();
    }
}

if(!function_exists('cache_monthly_ot_salary')){
    function cache_monthly_ot_salary()
    {
        return Cache::remember('monthly_ot', 10000, function  (){

            return DB::table('hr_monthly_salary')->selectRaw(
                'as_id, salary_payable, (ot_hour*ot_rate) as ot, ot_hour, CONCAT(year,"-",month) as ym'
            )
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('- 5 months')), date('Y-m')])
            ->get()
            ->groupBy('ym')
            ->toArray();
        });
    }
}

if(!function_exists('cache_monthly_ot')){
    function cache_monthly_ot()
    {
        return Cache::remember('monthly_ot', 10000, function  (){

            return DB::table('hr_monthly_salary')->selectRaw(
                'as_id, ot_hour, CONCAT(year,"-",month) as ym'
            )
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('- 5 months')), date('Y-m')])
            ->get()
            ->groupBy('ym')
            ->toArray();
        });
    }
}

if(!function_exists('cache_monthly_salary')){
    function cache_monthly_salary()
    {
        return Cache::remember('monthly_salary', 10000, function  (){

            return DB::table('hr_monthly_salary')->selectRaw(
                'as_id, salary_payable, (ot_hour*ot_rate) as ot, CONCAT(year,"-",month) as ym'
            )
            ->whereBetween(DB::raw("CONCAT_WS('-', year, month)"), [date('Y-m', strtotime('- 5 months')), date('Y-m')])
            ->get()
            ->groupBy('ym')
            ->toArray();
        });
    }
}


if(!function_exists('unit_wise_today_att')){
    function unit_wise_today_att()
    {
        Cache::put('today_att', cache_today_att(), 10000);
    }

}
if(!function_exists('location_by_id')){
    function location_by_id()
    {
        $location_permissions = auth()->user()->location_permissions();
        $data = Cache::remember('location', Carbon::now()->addHour(23), function () {
            return Location::orderBy('hr_location_name','DESC')->get()->keyBy('hr_location_id')->toArray();
        });

        return collect($data)
                ->filter(function($q) use ($location_permissions){
                    return in_array($q['hr_location_id'], $location_permissions);
                })
                ->values()
                ->keyBy('hr_location_id');

    }
}

if(!function_exists('designation_by_id')){
    function designation_by_id()
    {
       return  Cache::remember('designation', 10000000, function () {
            $designation = Designation::select('hr_designation.hr_designation_id', 'hr_designation.hr_designation_emp_type', 'hr_designation.hr_designation_name', 'hr_designation.hr_designation_name_bn', 'hr_designation.designation_short_name', 'hr_designation.hr_designation_status', 'hr_designation.grade_id', 'hr_designation.hr_designation_grade', DB::raw('(CASE
                            WHEN g.grade_sequence != "" THEN g.grade_sequence
                            ELSE "0"
                            END) AS grade_sequence'))
                ->leftJoin('hr_grade AS g', 'hr_designation.grade_id', 'g.id')
                ->get()
                ->keyBy('hr_designation_id')
                ->toArray();
            return collect($designation)->sortByDesc('grade_sequence')->toArray();
        });

    }
}

// if(!function_exists('designation_by_id')){
//     function designation_by_id()
//     {
//        return  Cache::remember('designation', 10000000, function () {
//             return Designation::get()->keyBy('hr_designation_id')->toArray();
//         });

//     }
// }

if(!function_exists('designation_grade_by_id')){
    function designation_grade_by_id()
    {
        return  Cache::remember('grade_by_id', Carbon::now()->addHour(12), function () {
            return DB::table('hr_grade')->orderBy('grade_sequence', 'asc')->get()->keyBy('id')->toArray();
        });

    }
}

if(!function_exists('shortdesignation_by_id')){
    function shortdesignation_by_id()
    {
       return  Cache::remember('shortdesignation', 10000000, function () {
            $ds = Designation::pluck('hr_designation_name','hr_designation_id')->toArray();
            return collect($ds)->map(function($item){
                $ai = explode(" ", $item);
                $txt = '';
                if(count($ai) > 1)
                    foreach ($ai as $key => $val) {
                        if(ctype_alpha(substr($val,0,1)))
                            $txt .= substr($val,0,1);
                        else
                            $txt .= substr($val,1,2);
                    }
                else
                    $txt = substr($ai[0],0,3);

                return $txt;
            });
        });

    }
}

if(!function_exists('shift_by_code')){
    function shift_by_code()
    {
       return  Cache::remember('shift_code', 10000000, function () {
            return Shift::get()->keyBy('hr_shift_code')->toArray();
        });

    }
}

if(!function_exists('cost_center_by_id')){
    function cost_center_by_id(){
        return Cache::remember('cost_center', 10000000, function () {
            return CostCentre::select(
                'name', 
                'id',
                'hr_unit_id', 
                'hr_department_id',
            )
            ->orderBy('name', 'asc')
            ->get();
        });
    }
}

if(!function_exists('unit_by_id')){
    function unit_by_id(){
        $unit_permissions = auth()->user()->unit_permissions();
        $data = Cache::remember('unit', Carbon::now()->addHour(12), function () {
            return Unit::orderBy('hr_unit_name','asc')->get()->keyBy('hr_unit_id')->toArray();
        });

        return collect($data)
                ->filter(function($q) use ($unit_permissions){
                    return in_array($q['hr_unit_id'], $unit_permissions);
                })
                ->values()
                ->keyBy('hr_unit_id');

    }
}

if(!function_exists('unit_list')){
    function unit_list()
    {
       return  Cache::remember('unit_list', Carbon::now()->addHour(12), function () {
            return Unit::select('hr_unit_name', 'hr_unit_id')->where('hr_unit_status', '1')
            ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->orderBy('hr_unit_name', 'desc')
            ->pluck('hr_unit_name', 'hr_unit_id');
        });

    }
}

if(!function_exists('permitted_unit_short')){
    function permitted_unit_short()
    {
        $unit = unit_by_id();
        $auth_unit = auth()->user()->unit_permissions();
        $untiList = [];
        foreach($auth_unit as $key => $u) {
            $untiList[$u] = $unit[$u]['hr_unit_short_name']??'';
        }

        return $untiList;

    }
}

if(!function_exists('permitted_units')){
    function permitted_units()
    {
       $units =  Cache::remember('permitted_units', Carbon::now()->addHour(12), function () {
            return Unit::where('hr_unit_status', '1')
            ->orderBy('hr_unit_name', 'desc')
            ->pluck('hr_unit_short_name', 'hr_unit_id');
        });
        $permit = auth()->user()->unit_permissions();
        $uname = '';
        foreach ($permit as $key => $u) {
              $uname .= ' '.($units[$u]??'').',';
              if($key == 2)
                $uname .= '<br>';
        }

        return $uname;
    }
}



if(!function_exists('line_by_id')){
    function line_by_id()
    {
       return  Cache::remember('line', 10000000, function () {
            return Line::get()->keyBy('hr_line_id')->toArray();
        });

    }
}

if(!function_exists('floor_by_id')){
    function floor_by_id()
    {
       return  Cache::remember('floor', 10000000, function () {
            return Floor::get()->keyBy('hr_floor_id')->toArray();
        });

    }
}

if(!function_exists('department_by_id')){
    function department_by_id()
    {
       return  Cache::remember('department', 10000000, function () {
            return Department::get()->keyBy('hr_department_id')->toArray();
        });

    }
}

if(!function_exists('section_by_id')){
    function section_by_id()
    {
       return  Cache::remember('section', 10000000, function () {
            return Section::get()->keyBy('hr_section_id')->toArray();
        });

    }
}
if(!function_exists('subSection_by_id')){
    function subSection_by_id()
    {
       return  Cache::remember('subSection', 10000000, function () {
            return Subsection::get()->keyBy('hr_subsec_id')->toArray();
        });

    }
}

if(!function_exists('area_by_id')){
    function area_by_id()
    {
       return  Cache::remember('area', 10000000, function () {
            return Area::get()->keyBy('hr_area_id')->toArray();
        });

    }
}

if(!function_exists('salary_breakdown')){
    function salary_breakdown()
    {
       return  Cache::rememberForever('salary_breakdown', function () {
            return DB::table('hr_salary_structure')->select('basic', 'food', 'medical', 'transport', DB::raw('food+medical+transport as other_benefit'))->where('status', 1)->first();
        });

    }
}

if(!function_exists('district_by_id')){
    function district_by_id()
    {

       return  Cache::rememberForever('district_by_id', function () {
            return District::pluck('dis_name', 'dis_id')->toArray();
        });

    }
}

if(!function_exists('district_info_by_id')){
    function district_info_by_id()
    {

       return  Cache::rememberForever('district_info_by_id', function () {
            return District::get()->keyBy('dis_id')->toArray();
        });

    }
}

if(!function_exists('upzila_info_by_id')){
    function upzila_info_by_id()
    {
       return  Cache::rememberForever('upzila_info_by_id', function () {
            return Upazilla::get()->keyBy('upa_id')->toArray();
        });

    }
}

if(!function_exists('upzila_by_id')){
    function upzila_by_id()
    {
       return  Cache::rememberForever('upzila_by_id', function () {
            return Upazilla::pluck('upa_name', 'upa_id')->toArray();
        });

    }
}

if(!function_exists('bonus_type_by_id')){
    function bonus_type_by_id()
    {
       return  Cache::remember('bonus_type_by_id', Carbon::now()->addHour(12), function () {
            return BonusType::get()->keyBy('id')->toArray();
        });

    }
}

// ot format calculation
function numberToTimeClockFormat($number){
    // $number = round($number,1);
    $hour = explode(".", $number);

    if(isset($hour[1])){
        $hour[1] = '0.'.$hour[1];
        $hour[1] = ($hour[1]*60);
        $hour[1] = sprintf("%02d", round($hour[1]));
        // return $hour[1];
    }else{
        $hour[1] = '00';
    }

    if(empty($hour[0])){
        $hour[0] = 0;
    }
    if($hour[1] == 60){
        return ($hour[0]+1).':'.'00';
    }
    return $hour[0].':'.$hour[1];
}
// min to hour
if(!function_exists('min_to_ot')){
    function min_to_ot()
    {
       return  Cache::rememberForever('min_to_ot', function () {
           $range = range(0, 60);
           $min = [];
           foreach ($range as $k => $v) {
               $min[$k] = round($v/60, 3);
           }
           return $min;
        });
    }
}

// all dates between two dates
function displayBetweenTwoDates($date1, $date2, $format = 'Y-m-d' ) {
    $dates = array();
    $current = strtotime($date1);
    $date2 = strtotime($date2);
    $stepVal = '+1 day';
    while( $current <= $date2 ) {
        $dates[] = date($format, $current);
        $current = strtotime($stepVal, $current);
    }
    return $dates;
}

function numberToMonth($val)
{
    return date("F", mktime(0, 0, 0, $val, 10));
}

function monthly_navbar($yearMonth){
    $date = Carbon::parse($yearMonth);
    $now = Carbon::now();
    if($date->diffInMonths($now) <= 6 ){
        $max = Carbon::now();
    }else{
        $max = $date->addMonths(6);
    }
    $months = [];
    $months[date('Y-m')] = 'Current';
    for ($i=1; $i <= 9 ; $i++) {
        $months[$max->format('Y-m')] = $max->format('M, y');
        $max = $max->subMonth(1);
    }
    return $months;
}

if(!function_exists('bill_type_by_id')){
    function bill_type_by_id()
    {
        //return ['1'=>'Tiffin','2'=>'Dinner', '3'=>'Lunch', '4'=>'Iftar'];
        return  Cache::remember('bill_type_by_id', Carbon::now()->addHour(12), function () {
            return BillType::pluck('name', 'id');
        });
    }
}

if(!function_exists('emp_type_by_id')){
    function emp_type_by_id()
    {
        return  Cache::remember('emp_type_by_id', Carbon::now()->addHour(24), function () {
            return EmpType::get()->keyBy('emp_type_id')->toArray();
        });
    }
}


if(!function_exists('cached_shift_code')){
    function cached_shift_code()
    {
        //return ['1'=>'Tiffin','2'=>'Dinner', '3'=>'Lunch', '4'=>'Iftar'];
        return  Cache::remember('cached_shift_code', Carbon::now()->addHour(12), function () {
            $code = DB::table('hr_shift')->pluck('hr_shift_name','hr_shift_code');
            $history = DB::table('hr_shift_history as h')
                ->leftJoin('hr_shift as s','s.hr_shift_id','h.hr_shift_id')
                ->pluck('s.hr_shift_name','h.hr_shift_code');

            return $code->merge($history);
        });
    }
}

if(!function_exists('attendance_table')){
    function attendance_table()
    {
        return [
            '1'=>'hr_attendance_mbm',
            '2'=>'hr_attendance_ceil',
            '3'=>'hr_attendance_aql',
            '4'=>'hr_attendance_mbm',
            '5'=>'hr_attendance_mbm',
            '8'=>'hr_attendance_cew',
            '9'=>'hr_attendance'
        ];
    }
}

if(!function_exists('typewise_approval_count')){
    function typewise_approval_count()
    {
        // return  Cache::remember('typewise_approval_count', Carbon::now()->addHour(12), function () {
            $benefits = HrAllGivenBenefits::with('process')->select('id', 'status', 'benefit_on')->where('status', 0)->get();
            $assessUnitData = collect($benefits)->map(function($q){
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                            return json_decode(json_encode((object) $q), FALSE);
                        }
                    }
                }
                return null;
            });
            $assessUnitData = array_filter($assessUnitData->toArray());
            return collect($assessUnitData)
                ->groupBy('benefit_on', true)
                ->map(function($q){
                    return $q->count();
                });
        // });
    }
}

if(!function_exists('maternity_approval_count')){
    function maternity_approval_count()
    {
        // return  Cache::remember('maternity_approval_count', Carbon::now()->addHour(12), function () {
            $queryData = MaternityLeave::with('process')->select('id', 'complete_status')
                ->where('complete_status', 0)->get();
            $maternityData = collect($queryData)->map(function($q){
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                            return json_decode(json_encode((object) $q), FALSE);
                        }
                    }
                }
                return null;
            });
            $maternityData = array_filter($maternityData->toArray());
            return count($maternityData);
        // });
    }
}

if(!function_exists('leave_approval_count')){
    function leave_approval_count()
    {
        // return  Cache::remember('leave_approval_count', Carbon::now()->addHour(12), function () {
            $asId = auth()->user()->employee->as_id;
            return LeaveApproval::where('user_from', $asId)->where('status', 0)->count();
        // });
    }
}

if(!function_exists('recruit_approval_count')){
    function recruit_approval_count()
    {
        // return  Cache::remember('recruit_approval_count', Carbon::now()->addHour(12), function () {
            $recruitData = WorkerRecruitment::with('process')
                ->select('worker_id', 'process_status')
                ->where('process_status', 1)
                ->whereIn('worker_unit_id', auth()->user()->unit_permissions())
                ->whereIn('location_id', auth()->user()->location_permissions())
                ->get();
            $recruitData = collect($recruitData)->map(function($q){
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                            return json_decode(json_encode((object) $q), FALSE);
                        }
                    }
                }
                return null;
            });
            $recruitData = array_filter($recruitData->toArray());

            return count($recruitData);
        // });
    }
}

if(!function_exists('assessment_approval_count')){
    function assessment_approval_count()
    {
        // return  Cache::remember('assessment_approval_count', Carbon::now()->addHour(12), function () {
            $assessmentData = Assessment::with('process')
                ->select('id', 'status')
                ->where('status', 0)
                ->get();
            $assessmentData = collect($assessmentData)->map(function($q){
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                            return json_decode(json_encode((object) $q), FALSE);
                        }
                    }
                }
                return null;
            });
            $assessmentData = array_filter($assessmentData->toArray());
            return count($assessmentData);
        // });
    }
}

if(!function_exists('earnleave_approval_count')){
    function earnleave_approval_count()
    {
        $elData = EarnLeaveProcess::with('process')
            ->select('id', 'status')
            ->whereIn('unit_id', auth()->user()->unit_permissions())
            ->where('status', 0)
            ->get();
        $elData = collect($elData)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $elData = array_filter($elData->toArray());
        return count($elData);

    }
}

if(!function_exists('unit_authorization_check')){
    function unit_authorization_check($unit)
    {
        // get Location
        $getLocation = collect(location_by_id())->where('hr_location_unit_id', $unit)->pluck('hr_location_id')->all();

        if(count(array_intersect(auth()->user()->location_permissions(), $getLocation)) > 0){
            return 'yes';
        }
        return 'no';
    }
}

if(!function_exists('unit_authorization_by_id')){
    function unit_authorization_by_id()
    {
        return collect(unit_by_id())->filter(function($q, $key){
            $checkUnit = unit_authorization_check($q['hr_unit_id']);
            if($checkUnit == 'no'){
                unset($key);
            }else{
                return $q;
            }

        });
    }
}

if(!function_exists('bank_routing')){
    function bank_routing()
    {
       return  Cache::remember('bank_routing', Carbon::now()->addHour(12), function () {
            return DB::table('bank_branch')->get()->keyBy('branch_code')->toArray();
        });

    }
}

if(!function_exists('module_name')){
    function module_name()
    {
        return DB::table('permissions')->pluck('module', 'module')->unique()->toArray();
        // return [
        //     'HR'=>'HR',
        //     'Merchandising'=>'Merchandising',
        //     'Store'=>'Store',
        //     'Store-Inventory'=>'Store Inventory',
        //     'Bill-Tracking' => 'Bill Tracking',
        //     'PMS' => 'PMS',
        // ];
    }
}

if(!function_exists('merchandise_approval_notification')){
    function merchandise_approval_notification()
    {
        $team = login_user_team();
        $buyer_permission = auth()->user()->buyer_permissions();
        $notification = new \stdClass;
        $notification->style_costing_approval = [];
        $notification->order_costing_approval = [];
        $notification->order_unit_approval    = [];
        $notification->sales_contract_amendment_approval    = [];
        $getBuyer = buyer_by_id();
        $styleData = Style::with('process')
        ->whereHas('process')
        ->select('stl_id', 'costing_status','stl_no','mr_buyer_b_id')
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if(!$team->isEmpty())
        // {
        //     $styleData->whereIn('mr_team_id',$team);
        // }else{
        //     $styleData->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // }
        $styleData = $styleData->where('costing_status', 2)->get();

        if(!$styleData->isEmpty())
        {
            $notification->style_costing_approval = collect($styleData)->map(function($q) use($getBuyer){
                $q->buyer = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission])){
                            return json_decode(json_encode((object) process_details($pp,$q)), FALSE);
                        }
                    }
                }
                return null;
            })->sortByDesc('notification_date')->filter()->all();
        }

        $orderCostingData = OrderEntry::with('costing_process','style')
        ->whereHas('costing_process',function($q){
            $q->where('approval_name','order_costing');
        })
        ->whereHas('style',function($q) use ($team,$buyer_permission){
            $q->whereIn('mr_buyer_b_id', $buyer_permission);
            // if(!$team->isEmpty())
            // {
            //     $q->whereIn('mr_team_id',$team);
            // }else{
            //     $q->whereIn('mr_buyer_b_id', $buyer_permission);
            // }
        })
        ->where('costing_status', 2)
        ->select('order_id',  'costing_status', 'unit_change_status','order_code','mr_buyer_b_id')
        ->get();

        if(!$orderCostingData->isEmpty())
        {
            $notification->order_costing_approval = collect($orderCostingData)->map(function($q) use($getBuyer){
                $q->buyer = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
                if(count($q->costing_process) > 0){
                    foreach($q->costing_process as $pp){
                        if(auth()->user()->canany([$pp->permission])){
                            return json_decode(json_encode((object) process_details($pp,$q)), FALSE);
                        }
                    }
                }
                return null;
            })->sortByDesc('notification_date')->filter()->all();
        }

        $orderUnitData = OrderEntry::with('process','style')
        ->whereHas('process',function($q){
            $q->where('approval_name','order_unit');
        })
        ->whereHas('style',function($q) use ($team,$buyer_permission){
            $q->whereIn('mr_buyer_b_id', $buyer_permission);
            // if(!$team->isEmpty())
            // {
            //     $q->whereIn('mr_team_id',$team);
            // }else{
            //     $q->whereIn('mr_buyer_b_id', $buyer_permission);
            // }
        })->where('unit_change_status', 1)
        ->select('order_id',  'costing_status', 'unit_change_status','order_code','mr_buyer_b_id')
        ->get();

        if(!$orderUnitData->isEmpty())
        {
            $notification->order_unit_approval = collect($orderUnitData)->map(function($q) use($getBuyer){
                $q->buyer = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission])){
                            return json_decode(json_encode((object) process_details($pp,$q)), FALSE);
                        }
                    }
                }
                return null;
            })->sortByDesc('notification_date')->filter()->all();
        }


        $salesContractAmendmentData = SalesContractAmend::with(['process','getContract'])
        ->whereHas('process')
        ->whereHas('getContract', function ($query) {
            return $query->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        });
        // ->select('stl_id', 'costing_status','stl_no','mr_buyer_b_id')
        $salesContractAmendmentData = $salesContractAmendmentData->where('lock_status', 4)->get();


        if(!$salesContractAmendmentData->isEmpty())
        {
            $notification->sales_contract_amendment_approval = collect($salesContractAmendmentData)->map(function($q) use($getBuyer){
                $q->buyer = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
                if(count($q->process) > 0){
                    foreach($q->process as $pp){
                        if(auth()->user()->canany([$pp->permission])){
                            return json_decode(json_encode((object) process_details($pp,$q)), FALSE);
                        }
                    }
                }
                return null;
            })->sortByDesc('notification_date')->filter()->all();
        }

        $notification->total_notification = count($notification->style_costing_approval) + count($notification->order_costing_approval) + count($notification->order_unit_approval);
        return $notification;
    }
}
if(!function_exists('process_details')){
    function process_details($approval_process,$q)
    {
        $process_details = MrCommonApproval::with('process_details','creator','modifier','approver')->find($approval_process->id);
        $q->has_process = $approval_process;
        $q->process_details = $process_details ? $process_details->process_details : null;
        $q->sender = $process_details ? $process_details->creator : null;
        $q->approver = $process_details ? $process_details->approver : null;
        $q->modifier = $process_details ? $process_details->modifier : null;
        $q->notification_date = $approval_process->created_at;
        return $q;
    }
}

if (!function_exists('data_for_datatable')){

    function data_for_datatable($data, $actions)
    {
        if ($data instanceof LengthAwarePaginator){

            return new EloquentBaseDataTableCollection($data, $actions);

        }else{
            return [
                'data'  => $data,
                'links' => (object)[],
                'meta'  => (object)[]
            ];
        }
    }
}

function oracle_db_response(){
    $response['type'] = 'error';
    $flag = 0;
    try {
        if(DB::connection('oracle')->getPdo()){
            dd(DB::connection()->getDatabaseName());
            $flag = 1;
            $response['table'] = DB::connection('oracle');
        }elseif(DB::connection('oracle_radio')->getPdo()){
            $flag = 1;
            $response['table'] = DB::connection('oracle_radio');
        }else{
            $response['message'] = "Sorry for the inconvenience! Oracle connectivity issues, Please contact the IT team";
        }
    } catch (\Exception $e) {
        try {
            if(DB::connection('oracle_radio')->getPdo()){
                $flag = 1;
                $response['table'] = DB::connection('oracle_radio');
            }
        } catch (\Exception $e) {
            $response['message'] = "Sorry for the inconvenience! Oracle connectivity issues, Please contact the IT team";
        }
    }
    if($flag == 1){
        $response['type'] = 'success';
    }
    return $response;
}

function oracle_db(){
    try {
        if(DB::connection('oracle')->getPdo()){
            return DB::connection('oracle');
        }else{
            return DB::connection('oracle_radio');
        }
    } catch (\Exception $e) {
        try {
            if(DB::connection('oracle_radio')->getPdo()){
                return DB::connection('oracle_radio');
            }
        } catch (\Exception $e) {
            $msg = "Sorry for the inconvenience! Oracle connectivity issues, Please contact the IT team";
            dd($msg);
        }
        $msg = "Sorry for the inconvenience! Oracle connectivity issues, Please contact the IT team";
        dd($msg);
    }
}

function employee_benefit_calculate($benefit)
{
    $benefit->bank_percent = 100 - number_format((float)($benefit->gross-$benefit->bank)/$benefit->gross*100, 2, ".", ",");
    if(in_array($benefit->designation, ['DEPUTY MANAGING DIRECTOR', 'CHIEF EXECUTIVE OFFICER', 'VICE PRESIDENT', 'CHIEF OPERATING OFFICER'])){
        return $benefit;
    }elseif(in_array($benefit->designation, ['SENIOR GENERAL MANAGER', 'GENERAL MANAGER'])){
        $bank_percent = 65; // 65%
    }elseif(in_array($benefit->designation, ['DEPUTY GENERAL MANAGER', 'ASSISTANT GENERAL MANAGER', 'SENIOR MANAGER'])){
        $bank_percent = 60; // 60%
    }elseif(in_array($benefit->designation, ['MANAGER', 'DEPUTY MANAGER', 'FACTORY MANAGER'])){
        $bank_percent = 58; // 58%
    }elseif(in_array($benefit->designation, ['ASSISTANT MANAGER'])){
        $bank_percent = 55; // 55%
    }else{
        $bank_percent = 80; // 80%
    }
    // return $benefit;
    if($benefit->bank_percent < $bank_percent){
        $benefit->ben_bank_amount =  ceil($benefit->gross * ($bank_percent/100));
        $benefit->after_percent = $bank_percent;
    }else{
        $benefit->after_percent = $benefit->bank_percent;
        $benefit->ben_bank_amount =  $benefit->bank;
    }

    $benefit->ben_cash_amount =  $benefit->gross - $benefit->ben_bank_amount;
    // TDS calculate
    $convenience = 2500;
    $gross = $benefit->ben_bank_amount - $convenience; // remove convenience
    $basic = ($gross/1.6); // 1.6 as per law
    $house = $basic*.5; // 50% as per law
    $medical = $basic*.1; // 10% as per law
    $remainHouse = 0;
    $remainMedical = 0;
    // dd($basic);
    if($house > 25000){
        $remainHouse = $house - 25000;
        $house = 25000; // maximum policy break
    }
    if($medical > 10000){
        $remainMedical = $medical - 10000;
        $medical = 10000; // maximum policy break
    }
    $basic = $basic + $remainHouse + $remainMedical;
    // calculate 2 bonus per year
    // $getBonusCal = $benefit->ben_basic;
    $bonus = $benefit->ben_basic * ($benefit->after_percent/100);
    $getBonusCal = $bonus * 2;

    $yearlyIncome = ($basic * 12 + $getBonusCal); // 12 month or 1 year income
    $benefit->yearly_bonus = $getBonusCal;
    $benefit->yearly_basic = $basic * 12;
    $benefit->yearly_income = $yearlyIncome;

    $investment = $yearlyIncome * .20; // 20% as per policy
    $rebate = $investment * .15; // 15% as per policy
    $benefit->investment = $investment;
    $benefit->rebate = $rebate;
    $totalIncome = $yearlyIncome;
    // 7 step process
    $firstStep = 300000;
    $totalValAmount = 0;
    if($totalIncome > $firstStep){
        $totalIncome = $totalIncome - $firstStep;
        $totalValAmount = $firstStep * .0; // 0%
    }else{
        $benefit->tds = 0;
        return $benefit;
    }

    $secStep = 100000;
    /*if($totalIncome > $secStep){
        $totalIncome = $totalIncome - $secStep;
    }else{
        $secStep = $totalIncome;
        $totalIncome = 0;
    }
    $setpVal = $secStep * .05; // 5%
    $totalValAmount += $setpVal;
    if($totalIncome == 0){
        $tds = ($totalValAmount-$rebate)/12;
        $benefit->tds = $tds>0?$tds:0;
        return $benefit;
    }*/
    $percent = .05;
    $getCalculate = taxCalculate($totalIncome, $secStep, $percent, $totalValAmount, $rebate, $benefit);
    if($getCalculate['flag'] == 0){
        $benefit->tds = $getCalculate['tds'];
        $benefit->totalTaxBeforeInvs = $getCalculate['totalTaxBeforeInvs']??0;
        return $benefit;
    }

    $thirdStep = 300000;
    $percent = .1;
    $totalIncome = $getCalculate['totalIncome'];
    $totalValAmount = $getCalculate['totalValAmount'];
    $getCalculate = taxCalculate($totalIncome, $thirdStep, $percent, $totalValAmount, $rebate, $benefit);
    // dd($totalIncome, $thirdStep, $percent, $totalValAmount, $rebate, $getCalculate);
    if($getCalculate['flag'] == 0){
        $benefit->tds = $getCalculate['tds'];
        $benefit->totalTaxBeforeInvs = $getCalculate['totalTaxBeforeInvs']??0;
        return $benefit;
    }

    $fourStep = 400000;
    $percent = .15;
    $totalIncome = $getCalculate['totalIncome'];
    $totalValAmount = $getCalculate['totalValAmount'];
    $getCalculate = taxCalculate($totalIncome, $fourStep, $percent, $totalValAmount, $rebate, $benefit);

    if($getCalculate['flag'] == 0){
        $benefit->tds = $getCalculate['tds'];
        $benefit->totalTaxBeforeInvs = $getCalculate['totalTaxBeforeInvs']??0;
        return $benefit;
    }

    $fiveStep = 500000;
    $percent = .20;
    $totalIncome = $getCalculate['totalIncome'];
    $totalValAmount = $getCalculate['totalValAmount'];
    $getCalculate = taxCalculate($totalIncome, $fiveStep, $percent, $totalValAmount, $rebate, $benefit);

    if($getCalculate['flag'] == 0){
        $benefit->tds = $getCalculate['tds'];
        $benefit->totalTaxBeforeInvs = $getCalculate['totalTaxBeforeInvs']??0;
        return $benefit;
    }

    $sixStep = 500000;
    $percent = .25;
    $totalIncome = $getCalculate['totalIncome'];
    $totalValAmount = $getCalculate['totalValAmount'];

    $setpVal = $totalIncome * $percent; // 5%
    $totalValAmount += $setpVal;
    $tds = ($totalValAmount-$rebate)/12;
    $benefit->tds = $tds>0?$tds:0;
    $benefit->totalTaxBeforeInvs = $totalValAmount;
    return $benefit;
}

function taxCalculate($totalIncome, $step, $percent, $totalValAmount, $rebate, $emp)
{
    $data = [];
    if($totalIncome > $step){
        $totalIncome = $totalIncome - $step;
    }else{
        $step = $totalIncome;
        $totalIncome = 0;
    }
    $setpVal = $step * $percent;
    $totalValAmount += $setpVal;
    if($totalIncome == 0){
        $totalTex = ($totalValAmount-$rebate);
        if($totalTex > 0){
            $tds = ($totalTex/12);
        }elseif($totalValAmount > 1000){
            $tds = 417;
            $totalValAmount = 5000;
        }else{
            $tds = 0;
        }
        // $tds = $totalTex > 0?($totalTex/12):0;
        $data['flag'] = 0;
        $data['tds'] = $tds;
        $data['totalTaxBeforeInvs'] = $totalValAmount;
        return $data;
    }
    $data['flag'] = 1;
    $data['totalIncome'] = $totalIncome;
    $data['totalValAmount'] = $totalValAmount;
    return $data;
}

function get_dates($from_date, $to_date)
{
    $dates = [];
    $fromDate = strtotime($from_date);
    $endDate = strtotime($to_date);
    // 86400 sec = 24 hrs = 60*60*24 = 1 day
    for ($currentDate = $fromDate; $currentDate <= $endDate; $currentDate += (86400)) {
        $dates[] = date('Y-m-d', $currentDate);
    }
    return $dates;
}

function audio_player($message)
{
    $message = htmlspecialchars($message);
    $message = rawurlencode($message);
    $message = file_get_contents('https://translate.google.com/translate_tts?ie=UTF-&&client=gtx&q='.$message.'&tl=en-US');
    $result = "<audio controls='controls' autoplay><source src='data:audio/mpeg;base64,".base64_encode($message)."'></audio>";
    return $result;
}

if(!function_exists('get_production_operation_ids_for_journal')) {
    function get_production_operation_ids_for_journal()
    {
        return Cache::remember('get_production_operation_ids_for_journal', config('cache.ttl.db_query_primary'), function () {
            return DB::table('mr_operation')->select('opr_id')->whereIn('opr_name', ['Cutting', 'Sewing', 'Finishing', 'Wash'])->get()->pluck('opr_id');
        });
    }
}

if(!function_exists('get_production_opr_without_ids_for_journal')) {
    function get_production_opr_without_ids_for_journal()
    {
        return Cache::remember('get_production_opr_without_ids_for_journal', config('cache.ttl.db_query_primary'), function () {
            return DB::table('mr_operation')->select('opr_id')->whereIn('opr_name', ['Sewing', 'Finishing', 'Wash'])->get()->pluck('opr_id');
        });
    }
}

if (!function_exists('get_packing_operation_id')) {
    function get_packing_operation_id()
    {
        return Cache::remember('get_packing_operation_id', config('cache.ttl.db_query_primary'), function() {
            return DB::table('mr_operation')->select('opr_id')->where('opr_name', 'Packing')->get()->pluck('opr_id');
        });
    }
}


if (!function_exists('get_operation_id_by_name')) {
    function get_operation_id_by_name($name)
    {
        return Cache::remember('get_operation_id_by_name_'.$name, config('cache.ttl.db_query_primary'), function() use ($name) {
            return DB::table('mr_operation')->select('opr_id')->where('opr_name', $name)->first()->opr_id;
        });
    }
}

if (!function_exists('get_ship_mode_id_by_name')) {
    function get_ship_mode_id_by_name(string $name): int
    {
        return Cache::remember('get_ship_mode_id_by_name_'.$name, config('cache.ttl.db_query_primary'), function() use ($name) {
            return DB::table('mbmcomm.setup_shipping_mode')->select('id')->where('shipping_mode_name', $name)->first()->id;
        });
    }
}

if (!function_exists('get_available_banks')) {
    function get_available_banks(): array
    {
        return [
            'Citi NA',
            'HSBC',
            'Dhaka Bank',
            'Sonali Bank (Ctg)',
            'Sonali Bank (Dhk)',
            'NRBC',
            'Southeast Bank Ltd.',
            'AB Bank',
            'SCB',
            'MTB'
        ];
    }
}

if (!function_exists('get_country_name_by_id')) {
    function get_country_name_by_id($id)
    {
        return Cache::remember('get_country_name_by_id_'.$id, config('cache.ttl.db_query_primary'), function() use ($id) {
            return DB::table('mr_country')
                ->select('cnt_name')
                ->where('cnt_id', $id)
                ->first()->cnt_name;
        });
    }
}

if (!function_exists('get_buyer_name_by_id')) {
    function get_buyer_name_by_id($id)
    {
        return Cache::remember('get_buyer_name_by_id_'.$id, config('cache.ttl.db_query_primary'), function() use ($id) {
            return DB::table('mr_buyer')
                ->select('b_shortname')
                ->where('b_id', $id)
                ->first()->b_shortname;
        });
    }
}

if (!function_exists('get_item_cat_name_by_id')) {
    function get_item_cat_name_by_id($id)
    {
        return Cache::remember('get_item_cat_name_by_id_'.$id, config('cache.ttl.db_query_primary'), function() use ($id) {
            return DB::table('mr_material_category')
                ->select('mcat_name')
                ->where('mcat_id', $id)
                ->first()->mcat_name;
        });
    }
}

if (!function_exists('get_currency_name_by_id')) {
    function get_currency_name_by_id($id)
    {
        if (intval($id) == 0) return null;
        return Cache::remember('get_currency_name_by_id_'.$id, config('cache.ttl.db_query_primary'), function() use ($id) {
            return DB::table('currencies')
                ->select('currency_name')
                ->where('id', $id)
                ->first()->currency_name;
        });
    }
}

if (!function_exists('error_logger')) {
    /**
     * Log error and return a referance number
     *
     * @param \Exception $e
     * @return string
     */
    function error_logger($e)
    {
        $ref = Str::random(6).'-'.Str::random(4);
        Log::error(print_r(['message' => $e->getMessage(), 'reference' => $ref], true));

        return $ref;
    }
}
if (!function_exists('number_format_eng_short')) {
    function number_format_eng_short( $n, $precision = 1 ) {
        // if ($n < 900) {
        //     // 0 - 900
        //     $n_format = number_format($n, $precision);
        //     $suffix = '';
        // } else if ($n < 900000) {
        //     // 0.9k-850k
        //     $n_format = number_format($n / 1000, $precision);
        //     $suffix = 'K';
        // } else
        if ($n < 900000000) {
            // 0.9m-850m
            $n_format = number_format($n / 1000000, $precision);
            $suffix = 'Million';
        } else if ($n < 900000000000) {
            // 0.9b-850b
            $n_format = number_format($n / 1000000000, $precision);
            $suffix = 'Billion';
        } else {
            // 0.9t+
            $n_format = number_format($n / 1000000000000, $precision);
            $suffix = 'Trillion';
        }

      // Remove unecessary zeroes after decimal. "1.0" -> "1"; "1.00" -> "1"
      // Intentionally does not affect partials, eg "1.50" -> "1.50"
        if ( $precision > 0 ) {
            $dotzero = '.' . str_repeat( '0', $precision );
            $n_format = str_replace( $dotzero, '', $n_format );
        }

        return $n_format .' '. $suffix;
    }
}

if (!function_exists('number_format_bng_short')) {
    function number_format_bng_short( $n, $precision = 1) {

        if ($n < 900) {
            // 0 - 900
            $n_format = number_format($n, $precision);
            $suffix = '';
        } else if ($n < 90000) {
            // 0.9k-850k
            $n_format = number_format($n / 1000, $precision);
            $suffix = 'Thousand';
        } else if ($n < 9000000) {
            // 0.9k-850k
            $n_format = number_format($n / 100000, $precision);
            $suffix = 'Lakh';
        } else{
            // 0.9m-850m
            $n_format = number_format($n / 10000000, $precision);
            $suffix = 'Crore';
        }

      // Remove unecessary zeroes after decimal. "1.0" -> "1"; "1.00" -> "1"
      // Intentionally does not affect partials, eg "1.50" -> "1.50"
        if ( $precision > 0 ) {
            $dotzero = '.' . str_repeat( '0', $precision );
            $n_format = str_replace( $dotzero, '', $n_format );
        }

        return $n_format .' '. $suffix;
    }
}
if (!function_exists('number_format_digit')) {
    function number_format_digit($n) {
        $suffix = 'th';
        if ($n == 1) $suffix = 'st';
        if ($n == 2) $suffix = 'nd';
        if ($n == 3) $suffix = 'rd';
        if ($n > 3) $suffix = 'th';
        return $n.$suffix;
    }
}

if (!function_exists('action_button')) {

    function action_button($action){
        return '<div class="btn-group">
                    <a type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" title="Action" @click.prevent="closeAction">
                        <i class="las la-cog icon-action action-icon-group"></i>
                    </a>
                    <div class="dropdown-menu dropdown-button-menu">
                    ' . $action . '
                    </div>
                </div>';
    }
}

if (!function_exists('extract_paginated_response')) {
    function extract_paginated_response($array) {
        return [
            'data' => $array['data'],
            'links' => [
                'first' => $array['first_page_url'],
                'last' => $array['last_page_url'],
                'prev' => $array['prev_page_url'],
                'next' => $array['next_page_url'],
            ],
            'meta' => [
                'current_page' => $array['current_page'],
                'from' => $array['from'],
                'last_page' => $array['last_page'],
                'path' => $array['path'],
                'per_page' => $array['per_page'],
                'to' => $array['to'],
                'total' => $array['total'],
            ]
        ];
        // $data = $array['data'];
        // $links = [
        //     'first' => $array['first_page_url'],
        //     'last' => $array['last_page_url'],
        //     'prev' => $array['prev_page_url'],
        //     'next' => $array['next_page_url'],
        // ];
        // $meta = [
        //     'current_page' => $array['current_page'],
        //     'from' => $array['from'],
        //     'last_page' => $array['last_page'],
        //     'path' => $array['path'],
        //     'per_page' => $array['per_page'],
        //     'to' => $array['to'],
        //     'total' => $array['total'],
        // ];
    }
}

if(!function_exists('unit_4_select')) {
    function unit_4_select() {
        $unit_permissions = auth()->user()->unit_permissions();
        $data = Cache::remember('unit_4_select', Carbon::now()->addHour(12), function() {
            return Unit::select('hr_unit_id AS value', 'hr_unit_short_name as label')->where('hr_unit_status', 1)->orderBy('hr_unit_name','DESC')->get()->keyBy('value')->toArray();
        });

        return collect($data)
                ->filter(function($q) use ($unit_permissions) {
                    return in_array($q['value'], $unit_permissions);
                })
                ->values()
                ->keyBy('value');
    }
}

if(!function_exists('buyer_4_select')) {
    function buyer_4_select() {
        $buyer_permissions = auth()->user()->buyer_permissions();
        $data = Cache::remember('buyer_4_select', Carbon::now()->addHour(12), function() {
            return DB::table('mr_buyer')->select('b_id AS value', 'b_shortname AS label')->get()->keyBy('value')->toArray();
        });
        return collect($data)
                ->filter(function($q) use ($buyer_permissions){
                    return in_array($q->value, $buyer_permissions);
                })
                ->values()
                ->keyBy('value');

    }
}

if(!function_exists('country_4_select')) {
    function country_4_select()
    {
       return  Cache::remember('country_4_select', Carbon::now()->addHour(12), function () {
            return DB::table('mr_country')->select('cnt_id AS value', 'cnt_name AS label')->get()->keyBy('value')->toArray();
        });

    }
}

if(!function_exists('shipping_mode_4_select')) {
    function shipping_mode_4_select()
    {
       return  Cache::remember('shipping_mode_4_select', Carbon::now()->addHour(12), function () {
            return DB::table('mbmcomm.setup_shipping_mode')->select('id AS value', 'shipping_mode_name AS label')->get()->keyBy('value')->toArray();
        });

    }
}

if(!function_exists('uom_4_select')) {
    function uom_4_select()
    {
       return  Cache::remember('uom_4_select', Carbon::now()->addHour(12), function () {
            return DB::table('uom')->select('id AS value', 'measurement_short_name AS label')->get()->keyBy('value')->toArray();
        });

    }
}

if(!function_exists('get_unit_shortname_by_id')){
    function get_unit_shortname_by_id($id)
    {
        $unit_name = '';
        if(is_numeric($id)) {
            $units = unit_4_select();
            $unit_name = $units[$id]['label']??'';
        }

        return $unit_name;
    }
}

if (!function_exists('flush_user_permissions')) {
    /**
     * Flush given user permissions
     * 
     * @param App\User $user
     * @return void
     */
    function flush_user_permissions(User $user) {
        Cache::forget('my-permissions.'.$user->id);

        cache()->remember('my-permissions.'.$user->id, config('cache.ttl.day'), function () use ($user) {
            return $user->getAllPermissions()->map(function ($permission) {
                return $permission->name;
            });
        });
    }
}

if (!function_exists('flush_user_roles')) {
    /**
     * Flush given user roles
     * 
     * @param App\User $user
     * @return void
     */
    function flush_user_roles(User $user) {
        Cache::forget('my-roles.'.$user->id);

        cache()->remember('my-roles.'.$user->id, config('cache.ttl.day'), function () use ($user) {
            return $user->getRoleNames();
        });
    }
}


if(!function_exists('order_by_id')){
    function order_by_id()
    {
        $unit_permissions = auth()->user()->unit_permissions();
        $data = Cache::remember('orders', config('cache.ttl.day'), function () {
            return DB::table('mr_order_entry as o')->select('o.order_id', 'o.order_code', 'o.prod_unit', 'o.mr_buyer_b_id', 'o.pcd', 'o.order_qty', DB::raw("DATE_FORMAT(o.order_delivery_date, '%d-%m-%y') as ex_factory_date"), "mr_style_stl_id as stl_id")->get()->keyBy('order_id')->map(function($a) {
                return collect($a)->toArray();
            })->toArray();
        });

        return collect($data)
                ->filter(function($q) use ($unit_permissions) {
                    return in_array($q['prod_unit'], $unit_permissions);
                })
                ->values()->toArray();

    }
}

if(!function_exists('po_by_id')){
    function po_by_id()
    {
        return Cache::remember('pos', config('cache.ttl.day'), function () {
            return DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.po_ex_fty', 'po.mr_order_entry_order_id as order_id')->get()->keyBy('po_id')->map(function($a) {
                return collect($a)->toArray();
            })->toArray();
        });
    }
}

/**
 * @return array
 */
if(!function_exists('style_by_id')){
    function style_by_id()
    {
        return Cache::remember('styles', config('cache.ttl.day'), function () {
            return DB::table('mr_style as s')->select('s.stl_id', 's.stl_no')->get()->keyBy('stl_id')->map(function($a) {
                return collect($a)->toArray();
            })->toArray();
        });
    }
}

if(!function_exists('pi_by_id')){
    function pi_by_id()
    {
        return Cache::remember('pis', config('cache.ttl.day'), function () {
            return DB::table('cm_pi_master as p')->select('p.id', 'p.pi_no')->get()->keyBy('id')->map(function($a) {
                return collect($a)->toArray();
            })->toArray();
        });
    }
}

/**
 * Strip Out NULL Element From Array
 *
 * @author MBM Group
 * @date 2024-12-18
 * @purpose Strip out null elements from array
 */
// if (!function_exists('null_clean_array')) {
//     function null_clean_array(array $array) {
//         $nullStrKey = array_search('null', $array);
//         if ($nullStrKey !== false) {
//             unset($array[$nullStrKey]);
//         }
        
//         $nullKey = array_search(null, $array);
//         if ($nullKey !== false) {
//             unset($array[$nullKey]);
//         }

//         return collect($array)->values()->toArray();
//     }
// }

if (!function_exists('null_clean_array')) {
    function null_clean_array(array $array) {
        // Remove all null and 'null' values
        $cleaned = array_filter($array, function($value) {
            return !is_null($value) && $value !== 'null';
        });

        // Reindex array keys and return
        return array_values($cleaned);
    }
}

/**
 * Get Closest Key
 *
 * @author MBM Group
 * @date 2025-06-23
 * @purpose To get the closest key element, which is smaller than intended date, 
 * this function can be used to closest small key too
 */
if (!function_exists('get_closest_previous_value')) {
    function get_closest_previous_value($data, $searchDate)
    {
        $result = null;

        foreach ($data as $date => $value) {
            if ($date <= $searchDate) {
                $result = $value;
            } else {
                break;
            }
        }

        return $result;
    }
}

/**
 * Safely Division
 *
 * @author MBM Group
 * @date 2025-09-10
 * @purpose To get the closest key element, which is smaller than intended date, 
 * this function can be use to skip division by 0 error
 */
if (!function_exists('safely_division')) {
    function safely_division($operandOne, $operandTwo) 
    {
        // Convert both operands to float to ensure proper division
        $operandOne = (float) $operandOne;
        $operandTwo = (float) $operandTwo;

        // Prevent division by zero (or near zero to be extra safe)
        return $operandTwo != 0.0 ? $operandOne / $operandTwo : 0.0;
    }
}

if (!function_exists('rdd')) {
    function rdd($data)
    {
        if (!empty(request()->debug)) {
            dd($data);
        }
    }
}

if (!function_exists('rdump')) {
    function rdump($data)
    {
        if (!empty(request()->debug)) {
            dump($data);
        }
    }
}

if (!function_exists('collect_glue')) {
    function collect_glue($collection, $key, $separator = ', ')
    {
        // Ensure we have a collection
        if (!$collection instanceof \Illuminate\Support\Collection) {
            $collection = collect($collection);
        }

        // Case 1: Single key → pluck and join unique values
        if (is_string($key)) {
            return $collection
                ->pluck($key)
                ->filter() // removes null/empty
                ->unique()
                ->implode($separator);
        }

        // Case 2: Array of two keys → combine as "value1 - value2"
        if (is_array($key) && count($key) === 2) {
            [$key1, $key2] = $key;

            return $collection
                ->map(function ($item) use ($key1, $key2) {
                    $val1 = trim(data_get($item, $key1) ?? '');
                    $val2 = trim(data_get($item, $key2) ?? '');

                    // Skip if both are empty
                    if ($val1 === '' && $val2 === '') {
                        return null;
                    }

                    // Combine with " - " (or customizable later)
                    return $val1 . ' - ' . $val2;
                })
                ->filter() // remove nulls
                ->unique()
                ->implode($separator);
        }

        // Fallback
        return '';
    }
}
