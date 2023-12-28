<?php

namespace App\Jobs;

use App\Models\Hr\Leave;
use App\Packages\QueryExtra\QueryExtra;
use DB;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessEarnLeave implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 500;
    public $input;
    public $data;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($input, $data)
    {
        $this->input = $input;
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $year = $this->input['year'];
        $unit_id = $this->input['unit_id'];
        $process_id = $this->input['elProcessId'];
        $asIds = collect($this->data)->pluck('associate');

        $getEarn = DB::table('hr_earned_leave')
            ->select('id', 'associate_id', 'carried', 'earned', 'enjoyed', 'paid')
            ->where('leave_year', $year)
            ->whereIn('associate_id', $asIds)
            ->get()
            ->keyBy('associate_id');
        $currentEnjoy = [];
        if($year < date('Y')){
            $currentEnjoy = Leave::select(
                'leave_ass_id',
                DB::raw("
                    YEAR(leave_from) AS year,
                    SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned
                ")
            )
            ->where('leave_status', '1')
            ->whereYear('leave_from', date('Y'))
            ->groupBy('year', 'leave_ass_id')
            ->pluck('earned','leave_ass_id')
            ->toArray();
            $currentEnjoy = array_filter($currentEnjoy);
        }
        $currentYear = date('Y', strtotime('+1 Year', strtotime($year.'-01-01')));
        $getCurrentEarn = DB::table('hr_earned_leave')
            ->where('leave_year', $currentYear)
            ->whereIn('associate_id', $asIds)
            ->pluck('id', 'associate_id');

        $elPayment = DB::table('hr_el_payment')
            ->select('id','associate_id', 'year')
            ->where('process_id', $process_id)
            ->where('unit_id', $unit_id)
            ->where('year', $year)
            ->whereIn('associate_id', $asIds)
            ->get()
            ->keyBy('associate_id');

        $getEmployee = DB::table('hr_as_basic_info')
            ->select('as_id', 'associate_id', 'as_ot', 'shift_roaster_status', 'as_designation_id', 'as_unit_id', 'as_subsection_id', 'as_location', 'as_status')
            ->whereIn('associate_id', $asIds)
            ->get()
            ->keyBy('associate_id');
        $getBenefit = DB::table('hr_benefits')
            ->select('ben_as_id', 'ben_current_salary', 'ben_basic', 'ben_house_rent', 'ben_medical', 'ben_transport', 'ben_food', 'bank_name', 'ben_cash_amount', 'ben_bank_amount', 'bank_no')
            ->whereIn('ben_as_id', $asIds)
            ->get()
            ->keyBy('ben_as_id');
        $getEmployee = collect($getEmployee)->map(function($q) use ($getBenefit){
            $ben = $getBenefit[$q->associate_id]??'';
            $q->gross = $getBenefit[$q->associate_id]->ben_current_salary??0;
            $q->basic = $getBenefit[$q->associate_id]->ben_basic??0;
            $q->house = $getBenefit[$q->associate_id]->ben_house_rent??0;
            $q->medical = $getBenefit[$q->associate_id]->ben_medical??0;
            $q->transport = $getBenefit[$q->associate_id]->ben_transport??0;
            $q->food = $getBenefit[$q->associate_id]->ben_food??0;
            $q->bank_name = $getBenefit[$q->associate_id]->bank_name??'';
            $q->cash_amount = $getBenefit[$q->associate_id]->ben_cash_amount??0;
            $q->bank_amount = $getBenefit[$q->associate_id]->ben_bank_amount??0;
            $q->bank_no = $getBenefit[$q->associate_id]->bank_no??null;
            return $q;
        });

        $insert = [];
        $update = [];
        $currentUpdate = [];
        foreach ($this->data as $key => $v) {
            try {
                $earn = $getEarn[$v['associate']]??'';
                $elP = $elPayment[$v['associate']]??'';
                $emp = $getEmployee[$v['associate']]??'';

                if($earn != '' && $emp != ''){

                    $carried = $earn->carried - $earn->paid;
                    $earnL = $earn->earned;
                    $curEnjoy = $currentEnjoy[$v['associate']]??0;
                    $enjoy = ($earn->enjoyed + $curEnjoy);

                    if($v['status'] == 1){
                        $tableName = get_att_table($v['as_unit_id']);
                        // $endDate = date('Y-m-d', strtotime('-1 month', strtotime($v['month_year'].'-01')));
                        $endDate = date('Y-m-t', strtotime($v['month_year'].'-01'));
                        $currentYear = date('Y', strtotime($endDate));
                        $startDate = date('Y-m-d', strtotime($currentYear.'-01-01'));
                        $earnL = DB::table($tableName)
                            ->select(DB::raw('count(*) as present'))
                            ->whereBetween('in_date', [$startDate, $endDate])
                            ->where('as_id', $emp->as_id)
                            ->pluck('present')
                            ->first()??0;
                        if($earnL > 0){
                            $earnL = $earnL/18;
                        }
                    }

                    $totalDay = ($carried + $earnL) - $enjoy;
                    if($totalDay < 0){
                        continue; // 
                    }
                    
                    $stamp = 10;
                    $bankName = 'cash';
                    $payStatus = 1;
                    $bankNo = null;
                    if($emp->bank_amount > 0){
                        $stamp = 0;
                        $payStatus = 2;
                        $bankName = $emp->bank_name;
                        $bankNo = $emp->bank_no;
                    }
                    
                    if($v['status'] == 1){
                        $perDayGross = $v['gross']/30;
                        $gross = $v['gross'];
                        $basic = $v['basic'];
                        $house = $v['house'];
                        $medical = $v['medical'];
                        $transport = $v['transport'];
                        $food = $v['food'];
                        $designation = $v['designation_id'];
                        $payFlag = 1;
                    }else{
                        $totalDay = $totalDay/2;
                        $perDayGross = $emp->gross/30;
                        $gross = $emp->gross;
                        $basic = $emp->basic;
                        $house = $emp->house;
                        $medical = $emp->medical;
                        $transport = $emp->transport;
                        $food = $emp->food;
                        $designation = $emp->as_designation_id;
                        $payFlag = 0;
                    }
                    

                    $totalPayable = ($perDayGross * $totalDay) - $stamp;
                    $totalPayable = ceil($totalPayable);

                    if($payStatus == 2){
                        $totalCashPayable = 0;
                        $totalBankPayable = $totalPayable;
                    }else{
                        $totalCashPayable = $totalPayable;
                        $totalBankPayable = 0;
                    }
                    $gradeId = collect(designation_by_id())[$designation]['grade_id']??0;
                    $paymentData = [
                        'associate_id' => $emp->associate_id,
                        'year' => $year,
                        'process_id' => $process_id,
                        'ot_status' => $emp->as_ot,
                        'gross' => $gross,
                        'basic' => $basic,
                        'house' => $house,
                        'medical' => $medical,
                        'transport' => $transport,
                        'food' => $food,
                        'previous_earn' => $carried,
                        'current_earn' => $earnL,
                        'enjoy' => $enjoy,
                        'pay_status' => $payStatus,
                        'pay_type' => $bankName,
                        'bank_no' => $bankNo,
                        'emp_status' => $emp->as_status,
                        'total_day' => $totalDay,
                        'total_payable' => $totalPayable,
                        'cash_payable' => $totalCashPayable,
                        'bank_payable' => $totalBankPayable,
                        'stamp' => $stamp,
                        'unit_id' => $emp->as_unit_id,
                        'designation_id' => $designation,
                        'grade_id' => $gradeId,
                        'sub_section_id' => $emp->as_subsection_id,
                        'location_id' => $emp->as_location,
                        'payment_flag' => $payFlag
                    ];

                    if($elP != ''){
                        // update
                        $update[] = [
                            'data' => $paymentData,
                            'keyval' => $elP->id
                        ];
                    }else{
                        // insert
                        $insert[] = $paymentData;
                    }
                    $currentEarn = $getCurrentEarn[$v['associate']]??'';
                    if($currentEarn != ''){
                       $currentUpdate[] = [
                            'data' => ['paid' => $totalDay],
                            'keyval' => $currentEarn
                        ]; 
                    }
                    
                }else{
                    DB::table('error')->insert(['msg' => $v['associate'].' earn leave/emp not found - '.$year]);
                }
            } catch (\Exception $e) {
                DB::table('error')->insert(['msg' => $v['associate'].' earn leave - '.$e->getMessage()]);
            }
        }

        // insert
        if(count($insert) > 0){
            $chunkIns = collect($insert)->chunk(10);
            foreach ($chunkIns as $key => $n) {        
                DB::table('hr_el_payment')->insertOrIgnore(collect($n)->toArray());
            }
        }
        // update
        if(count($update) > 0){
            $chunkUpd = collect($update)->chunk(10);
            foreach ($chunkUpd as $key => $n) {      
                (new QueryExtra)
                ->table('hr_el_payment')
                ->whereKey('id')
                ->bulkup(collect($n)->toArray());
            }
            
        }

        // update current year paid leave
        if(count($currentUpdate) > 0){
            (new QueryExtra)
                ->table('hr_earned_leave')
                ->whereKey('id')
                ->bulkup($currentUpdate);
        }

        return 'success';
    }
}
