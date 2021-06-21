<?php

namespace App\Repository\Hr;


use App\Models\Employee;

use DB;

class LeaveRepository 
{
    const SICK_LEAVE    = 10;

    const CASUAL_LEAVE  = 14;

    public function __construct()
    {
        
    }

    public function getLeaveBalance($asId)
    {
        $enjoyed = $this->getEnjoyedLeaveByYear($asId);
        $earned  = $this->getEarnedLeaveBalance($asId);

        $bl = (object)[];

        $bl->sick->total    = self::SICK_LEAVE;
        $bl->casual->total  = self::CASUAL_LEAVE;
        $bl->earned->total  = 
        $bl->sick->enjoyed = self::SICK_LEAVE;
        $bl->sick->total = self::SICK_LEAVE;
        $bl->sick->total = self::SICK_LEAVE;
        $bl->sick->total = self::SICK_LEAVE;
        $bl->sick->total = self::SICK_LEAVE;
        $bl->sick->total = self::SICK_LEAVE;

    }


    public function getEnjoyedLeaveByYear($asId, $year = null)
    {
        $year = ($year == null)?date('Y'):$year;

        return  DB::table('hr_leave')
                ->select(
                    DB::raw("
                        SUM(CASE WHEN leave_type = 'Casual' THEN DATEDIFF(leave_to, leave_from)+1 END) AS casual,
                        SUM(CASE WHEN leave_type = 'Earned' THEN DATEDIFF(leave_to, leave_from)+1 END) AS earned,
                        SUM(CASE WHEN leave_type = 'Sick' THEN DATEDIFF(leave_to, leave_from)+1 END) AS sick,
                        SUM(CASE WHEN leave_type = 'Special' THEN DATEDIFF(leave_to, leave_from)+1 END) AS special,
                        SUM(DATEDIFF(leave_to, leave_from)+1) AS total
                    ")
                )
                ->where('leave_status', '1')
                ->whereYear('leave_from', $year)
                ->where("leave_ass_id", $asId)
                ->first();
    }


    public function getEarnedLeaveBalance($asId)
    {
        return EarnedLeave::where('associate_id', $asId)
                ->where('leave_year', date('Y'))
                ->first();

    }
    
}