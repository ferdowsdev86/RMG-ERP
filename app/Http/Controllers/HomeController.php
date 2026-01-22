<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hr\Leave;
use Illuminate\Support\Facades\Artisan;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // $att = $this->userAtt();
        $associate_id = auth()->user()->associate_id;
        if(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('audit-only')){
            return redirect(url('audit'));
        }
        $leaves = array();
        if($associate_id){
            $leaves= Leave::select('leave_status', 'leave_type', 'leave_from', 'leave_to')
                ->where('leave_ass_id', $associate_id)
                ->whereYear('leave_to', date('Y'))
                ->orderBy('id', 'DESC')
                ->get();

        }
        $announcements = [];
        /*$habi = DB::table('hr_as_basic_info')->where('associate_id', auth()->user()->associate_id)->first();
        if($habi != null){
            $announcements = DB::table('announcements as a')
                    ->orderBy('a.id', 'desc')
                    ->where([['status', 'Active'], ['unit_id', $habi->as_unit_id]])
                    ->orwhere([['status', 'Active'], ['unit_id', null]])
                    ->pluck('title')
                    ->toArray();
        }else{
            $announcements = [];
        }*/

        if(in_array(auth()->user()->id, [41,190,485])){
            $display_log_ora = DB::table('error_ora_syn')
                ->select('msg', 'created_at')
                ->whereDate('created_at', '>=', date('Y-m-d', strtotime('-1 day')))
                ->whereDate('created_at', '<=', date('Y-m-d'))
                ->get();
            $display_log = DB::table('error')
                ->select('msg', 'created_at')
                ->whereDate('created_at', '>=', date('Y-m-d', strtotime('-1 day')))
                ->whereDate('created_at', '<=', date('Y-m-d'))
                ->get();
            $display_log = collect($display_log_ora)->merge($display_log)->sortByDesc('created_at');
        }else{
            $display_log = [];
        }
        $user = auth()->user()->load('employee.designation', 'logs', 'roles', 'permissions');
        // dd($user);
        return view('user.index', compact('leaves','announcements', 'display_log', 'user'));
    }


    public function userAtt()
    {
        $user = auth()->user();
        if($user->employee){
            
            $table = get_att_table($user->employee['as_unit_id']);
            $as_id = $user->employee['as_id'];


            $present  = DB::table($table)
                        ->whereMonth('in_date', date('m'))
                        ->whereYear('in_date',date('Y'))
                        ->where('as_id', $as_id)
                        ->count();

            $late  = DB::table($table)
                        ->whereMonth('in_date', date('m'))
                        ->whereYear('in_date',date('Y'))
                        ->where('as_id', $as_id)
                        ->where('late_status', 1)
                        ->count();
          
            /*----------------Leave------------------*/
            $leave = DB::table('hr_leave')
                     ->where('leave_status', '=', 1)
                     ->count();

            $absent = DB::table('hr_absent')
                       ->whereMonth('date', date('m'))
                       ->where('associate_id', $user->associate_id)
                       ->count();
        }

        $chartdata=[
            'present' => $present??0,
            'late' => $late??0,
            'leave' => $leave??0,
            'absent' => $absent??0
        ];

        return $chartdata;
    }
    
    public function login()
    {
        return view('login');
    }


    public function clear()
    {
        try {
            Artisan::call('optimize:clear');
            toastr()->success("Clear Cache Successfully");
            return back();
        } catch (\Exception $e) {
            // Log::error('Cache clear failed: ' . $e->getMessage());
            toastr()->error($e->getMessage());
            return back();
        }

        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        Artisan::call('optimize:clear');
        /*Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('config:cache');
        Artisan::call('view:clear');*/

       return "Cleared!";
        /*$exitCode = Artisan::call('config:clear');
        $exitCode = Artisan::call('cache:clear');
        $exitCode = Artisan::call('route:clear');
        $exitCode = Artisan::call('config:cache');
        // $exitCode = Artisan::call('route:cache');
        // $exitCode = Artisan::call('clear-compiled');
        // $exitCode = Artisan::call('optimize');
        return 'DONE';*/
    }

    public function outside($value='')
    {
        $data = DB::table('hr_as_basic_info as b')
            ->select('b.associate_id', 'b.as_name', 'u.hr_unit_short_name', 'l.hr_location_short_name',
                \DB::raw('(CASE
                    WHEN b.as_location = "12" THEN "100"
                    WHEN b.as_location = "6" THEN "98"
                    WHEN b.as_location = "7" THEN "99"
                    WHEN b.as_location = "9" THEN "96"
                    WHEN b.as_location = "11" THEN "97"
                    WHEN b.as_location = "15" THEN "95"
                    WHEN b.as_location = "18" THEN "94"
                    ELSE 0
                    END) AS sl')
            )
            ->whereIn('b.associate_id', ['20F025017D', '15H025007D', '22J000760A', '22L000781A', '22K000773A', '15K999902Q', '22G010096B', '22B000705A', '22D000709A', '19E000134A', '22D025025D'])
            ->leftJoin('hr_unit as u', 'b.as_unit_id', 'u.hr_unit_id')
            ->leftJoin('hr_location as l', 'b.as_location', 'l.hr_location_id')
            ->leftJoin('hr_benefits as hb', 'hb.ben_as_id', 'b.associate_id')
            ->orderBy('hb.ben_current_salary', 'desc')
            // ->orderBy('as_doj', 'asc')
            ->get();
        $data  = collect($data)->sortByDesc('sl');
        // dd($data);
        return view('hr/recruitment/testidcard', compact('data'));
    }

    public function idCardSearch(Request $request)
    {
        $input = $request->all();
        if (!is_array($request->associate_id) || sizeof($request->associate_id) == 0)
            return response()->json(['idcard'=>'<div class="alert alert-danger">Please Select Associate ID</div>', 'printbutton'=>'']);

        // dd($request->all());
        $employees = [];
        $employees = DB::table('hr_as_basic_info AS b')
            ->select(
                'b.as_id',
                'b.as_location',
                'b.associate_id',
                'b.as_oracle_code',
                'b.as_emp_type_id',
                'b.temp_id',
                'b.as_pic',
                'b.as_gender',
                'b.as_unit_id',
                'u.hr_unit_name',
                'u.hr_unit_name_bn',
                'u.hr_unit_logo',
                'u.hr_unit_authorized_signature',
                'u.hr_unit_address_bn',
                'u.hr_unit_address',
                'u.hr_unit_telephone',
                'u.hr_unit_email',
                'u.hr_unit_emergency_contract',
                'b.as_name',
                'b.as_contact',
                'b.as_level',
                'bn.*',
                'b.as_doj',
                'd.hr_department_name',
                'd.hr_department_name_bn',
                'hl.hr_line_name',
                'hl.hr_line_name_bn',
                'dg.hr_designation_name',
                'dg.hr_designation_name_bn',
                'hg.grade_name',
                's.hr_section_name_bn',
                's.hr_section_name',
                'm.med_blood_group',
                'ad.emp_adv_info_per_upz',
                'ad.emp_adv_info_per_dist',
                'ad.emp_adv_info_nid',
                'ad.emp_adv_info_emg_con_num'
            )
            ->leftJoin('hr_employee_bengali AS bn','bn.hr_bn_associate_id', 'b.associate_id')
            ->leftJoin('hr_as_adv_info AS ad','ad.emp_adv_info_as_id', 'b.associate_id')
            ->leftJoin('hr_unit AS u','u.hr_unit_id', 'b.as_unit_id')
            ->leftJoin('hr_department AS d','d.hr_department_id', 'b.as_department_id')
            ->leftJoin('hr_designation AS dg','dg.hr_designation_id', 'b.as_designation_id')
            ->leftJoin('hr_grade AS hg','dg.grade_id', 'hg.id')
            ->leftJoin('hr_section AS s','s.hr_section_id', 'b.as_section_id')
            ->leftJoin('hr_line AS hl','hl.hr_line_id', 'b.as_line_id')
            ->leftJoin('hr_med_info AS m','m.med_as_id', 'b.associate_id')
            ->whereIn('b.associate_id', $request->associate_id)
            ->get();

        $type = $request->type??'en';
        $districts = DB::table('hr_dist')->pluck('dis_name_bn','dis_id');
        $upzillas = DB::table('hr_upazilla')->pluck('upa_name_bn','upa_id');
        // dd($employees);
        $data['idcard'] = view('hr.common.idcard_view', compact('employees','type','districts','upzillas', 'input'))->render();
       
        
        $data['printbutton'] = "";
        if (strlen($data['idcard'])>1)
        {
            $data['printbutton'] .= "<button onclick=\"printDiv('idCardPrint')\" type=\"button\" class=\"btn btn-success btn-xs\"><i class=\"fa fa-print\"></i> Print</button>";
        }

        return response()->json($data);
    }
}
