<?php

namespace App\Exports\Hr;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ModifyAttDynamicReportExport implements FromCollection, WithHeadings
{
    protected $unit_id;
    protected $start;
    protected $end;
    protected $month;
    protected $year;
    protected $category;

    public function __construct($unit_id, $start, $end, $month, $year, $category)
    {
        $this->unit_id = $unit_id;
        $this->start = $start;
        $this->end = $end;
        $this->month = $month;
        $this->year = $year;
        $this->category = $category;
    }

    public function collection()
    {
        switch ($this->category) {
            case 'attendance':
                return DB::table('hr_att_modification as a')
                    ->select('b.associate_id', 'b.as_name', 'a.in_date', 'a.in_time as in_date_time', 'a.out_time as out_date_time',
                        DB::raw('TIME(a.in_time) as intime'),
                        DB::raw('TIME(a.out_time) as outtime'),
                        DB::raw('TIME(a.shift_start) as shift_start'),
                        DB::raw('TIME(a.shift_end) as shift_end'),
                        // 'a.shift_start', 'a.shift_end', 
                        'a.ot_hour', 'a.late_status', 'a.tiffin_bill', 'a.night_bill', 'a.dinner_bill', 'a.ifter_bill', 'a.modify_flag')
                    ->leftjoin('hr_as_basic_info as b', 'a.as_id', 'b.as_id')
                    ->where('a.unit_id', $this->unit_id)
                    ->whereBetween('a.in_date', [$this->start, $this->end])
                    ->orderBy('a.in_date')
                    ->get();

            case 'salary':
                return DB::table('hr_salary_modification')
                    ->select('as_id', 'month', 'year', 'gross', 'basic', 'present', 'absent', 'holiday', 'leave', 'late_count', 'absent_deduct', 'salary_payable', 'ot_rate', 'ot_hour', 'attendance_bonus', 'incentive_adjust', 'leave_adjust', 'tiffin_adjust', 'dinner_adjust', 'night_adjust', 'iftar_adjust', 'total_payable', 'cash_payable', 'bank_payable', 'tds')
                    ->where('unit_id', $this->unit_id)
                    ->where('month', $this->month)
                    ->where('year', $this->year)
                    ->get();

            case 'second_salary':
                return DB::table('hr_monthly_salary as ms')
                    ->leftJoin('hr_salary_modification as sm', function ($join) {
                        $join->on('ms.as_id', '=', 'sm.as_id')
                             ->on('ms.month', '=', 'sm.month')
                             ->on('ms.year', '=', 'sm.year');
                    })
                    ->select(
                        'ms.as_id',
                        'ms.month',
                        'ms.year',
                        'ms.total_payable',
                        DB::raw('IFNULL(sm.total_payable, 0) as already_pay'),
                        DB::raw('(ms.total_payable - IFNULL(sm.total_payable, 0)) as remain_payable')
                    )
                    ->where('ms.unit_id', $this->unit_id)
                    ->where('ms.month', $this->month)
                    ->where('ms.year', $this->year)
                    ->whereRaw('(ms.total_payable - IFNULL(sm.total_payable, 0)) > 0')
                    ->orderBy('ms.as_id')
                    ->get();

            default:
                return collect([]);
        }
    }

    public function headings(): array
    {
        switch ($this->category) {
            case 'attendance':
                return ['Associate ID', 'Name', 'In Date', 'In Date Time', 'Out Date Time', 'In Time', 'Out Time', 'Shift Start Time', 'Shift End Time', 'OT Hour', "Late Status", "Tiffin Bill", "Night Bill", "Dinner Bill", "Ifter Bill", "Modify Status"];
            case 'salary':
                return ['Associate ID', 'Month', 'Year', 'Gross', 'Basic', 'Total Present', 'Total Absent', 'Total Holiday', 'Total Leave', 'Total Late', 'Absent Deduct', 'Salary Payable', 'OT Rate', 'OT Hour', 'Attendance Bonus', 'Incentive Bonus', 'Leave Adjust', 'Tiffin', 'Dinner', 'Night', 'Iftar', 'Total Payable', 'Cash Payable', 'Bank Payable', 'TDS'];
            case 'second_salary':
                return ['Associate ID', 'Month', 'Year', 'Total Payable', 'Already Payable', 'Remain Payable'];
            default:
                return [];
        }
    }
}
