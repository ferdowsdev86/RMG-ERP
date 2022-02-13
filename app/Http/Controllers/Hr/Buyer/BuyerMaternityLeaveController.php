<?php

namespace App\Http\Controllers\Hr\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Hr\MaternityLeave;
use App\Models\Hr\MaternityPayment;
use Illuminate\Http\Request;
use DB;

class BuyerMaternityLeaveController extends Controller
{
    public function index()
    {
        return 'hi';
    }

    public function process($id)
    {
        $leave = MaternityLeave::with('medical','medical.record')->findOrFail($id);
        $employee = get_employee_by_id($leave->associate_id);
        
        $tabs = array(
            'initial_checkup' => false,
            'routine_checkup' => false,
            'doctors_clearence' => false,
            'leave_approval' => false,
            'reports' => false,
            'verification' => false,
            'payment' => false,
        );
        $view = '';

        if($leave->medical){
            $tabs['initial_checkup'] = true;
            if(count($leave->medical->record) > 0 ){
                $tabs['routine_checkup'] = true;
                if($leave->doctors_clearence == 1){
                    $tabs['doctors_clearence'] = true;
                }
                if($leave->status == 'Approved'){
                    $tabs['leave_approval'] = true;
                    $tabs['reports'] = true;

                    $payment = MaternityPayment::where('hr_maternity_leave_id', $leave->id)->first();
                    // dd($payment);
                    $salary_history  =  json_decode($payment->salary_history??'');
                    $salaryMonthAr = $salary_history->salary;
                    $monthMin = min(array_keys((array)$salaryMonthAr));
                    $monthMax = max(array_keys((array)$salaryMonthAr));
                    // get salary
                    $buyer = DB::table('hr_buyer_template')->where('table_alias', auth()->user()->name)->first();
                    $salarytable = 'hr_buyer_salary_'.$buyer->table_alias;
                    // dd($salary_history);
                    $oldSalary = (array)$salary_history->salary;
                    $getSalary = DB::table($salarytable)
                        ->select('month', 'year', DB::raw("CONCAT(year,'-',month) as month_year"), 'present', 'absent', 'leave', 'ot_hour', 'ot_rate', 'attendance_bonus', 'salary_payable', 'total_payable')
                        ->where('as_id', $employee->as_id)
                        ->whereBetween(DB::raw("CONCAT(year,'-',month)"), [date('Y-m', strtotime($monthMin)), date('Y-m', strtotime($monthMax))])
                        ->get();
                    $getSalary = collect($getSalary)->map(function($q)use($oldSalary){
                        $sal = $oldSalary[$q->month_year]??'';
                        if($sal != ''){
                            $q->as_id = $sal->as_id;
                            $ot = ((float)($q->ot_rate) * $q->ot_hour);
                            $q->ot_payment = number_format((float)$ot, 2, '.', '');
                            $q->others = $sal->others;
                            $q->eid_bonus = $sal->eid_bonus;
                            return $q;
                        }
                    })->all();
                    $getSalary = collect($getSalary)->groupBy('month_year', true)->map(function($q){
                        return collect($q)->first();
                    });

                    // total sum
                    $getTotal = collect($getSalary);
                    $sum = (object)[];
                    $sum->present = $getTotal->sum('present');
                    $sum->absent = $getTotal->sum('absent');
                    $sum->leave = $getTotal->sum('leave');
                    $sum->salary_payable = $getTotal->sum('salary_payable');
                    $sum->attendance_bonus = $getTotal->sum('attendance_bonus');
                    $sum->ot_payment = $getTotal->sum('ot_payment');
                    $sum->others = $getTotal->sum('others');
                    $sum->eid_bonus = $getTotal->sum('eid_bonus');
                    $sum->total_amount = $getTotal->sum('total_payable');

                    $salary_history = (object)[];
                    $salary_history->salary = $getSalary;
                    $salary_history->total = $sum;

                    $benefits  = json_decode($payment->salary??'');

                    $view = view('hr.operation.maternity.payment_slip', compact('leave','employee','payment','salary_history','benefits'))->render();
                }

            }
        }

        return view('hr.operation.maternity.leave_process',compact('leave','employee', 'tabs','view'));
    }
}
