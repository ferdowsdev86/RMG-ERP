<?php

namespace App\Repository\Hr;


use App\Models\Employee;
use App\Models\Hr\EarnedLeave;
use DB;

class LeaveRepository 
{
    const SICK_LEAVE    = 14;

    const CASUAL_LEAVE  = 10;

    protected $leaveBalanceStructure = [
        'sick' => [
            'total' => self::SICK_LEAVE,
            'enjoyed' => 0,
        ],
        'casual' => [
            'total' => self::CASUAL_LEAVE,
            'enjoyed' => 0,
        ],
        'earned' => [
            'total' => 0,
            'enjoyed' => 0,
        ],
    ];

    public function __construct()
    {
        
    }

    

    public function store($request)
    {

    }


    public function leaveEligibleDays($asId, $date)
    {

    }

    /**
     * Get present date of a single Employee
     *
     * @param  string  $asId 
     * @param  string  $type 
     * @param  int     $day 
     * @return array
     */

    public function verifyLeaveBalance($asId, $type, $day = 0)
    {
        $balance  = $this->getLeaveBalance($asId);
        $availNow = $balance->{$type}->total - $balance->{$type}->enjoyed;

        if($day > $availNow){
            return [
                'success' => true,
                'message' => 'This employee has only '.$availNow.' day(s) of '.ucwords($type).' leave'  
            ];
        }

        return [
            'success' => false
        ];
    }


    public function getLeaveBalance($asId, $as_doj = null)
    {


        $enjoyed = $this->getEnjoyedLeaveByYear($asId);
        $earned  = $this->getEarnedLeaveBalance($asId);

        // convert array to object
        $bl = json_decode(json_encode($this->leaveBalanceStructure));

        // if a employee joined current year ovverride default amount
        if($as_doj){
            if($as_doj > date('Y-01-01') ){
                $month = date('m', strtotime($as_doj));
                $bl->sick->total    = ceil((self::SICK_LEAVE/12)*(12-($month-1)));
                $bl->casual->total  = ceil((self::CASUAL_LEAVE/12)*(12-($month-1)));
            }
        }

        if($enjoyed){
            $bl->sick->enjoyed    = $enjoyed->sick;
            $bl->casual->enjoyed  = $enjoyed->casual;
            $bl->special          = $enjoyed->special;
        }

        if($earned){
            $bl->earned->total   = $earned->first()->total; 
            $bl->earned->enjoyed = $earned->first()->enjoyed; 
        }

        return $bl;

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
        $asId = is_array($asId)?$asId:[$asId];

        return EarnedLeave::whereIn('associate_id', $asId)
                ->where('leave_year', date('Y'))
                ->get();
    }

    
}