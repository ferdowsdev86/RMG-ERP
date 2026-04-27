<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveController extends Controller
{
    public function getPendingLeaves()
    {
    
        try {
            $employee = DB::table('hr_as_basic_info')
                ->where('associate_id', auth()->user()->associate_id)
                ->value('as_id');

            // DEBUG: remove after checking
            if (!$employee) {
                return response()->json([
                    'debug' => true,
                    'problem' => 'associate_id not found in hr_as_basic_info',
                    'auth_user_associate_id' => auth()->user()->associate_id,
                ]);
            }

            $totalPending = DB::table('hr_leave_approval')
                ->where('user_from', $employee)
                ->where('status', 0)
                ->count();

            $queryData = DB::table('hr_leave_approval')
                ->select([
                    'hr_leave_approval.id',
                    'hr_leave_approval.start_date',
                    'hr_leave_approval.end_date',
                    'hr_leave_approval.type',
                    'emp.as_name',
                    'emp.as_pic',
                    'd.hr_designation_name as designation',
                    'dept.hr_department_name as department',
                ])
                ->join(DB::raw('(SELECT * FROM hr_as_basic_info) AS emp'), function ($join) {
                    $join->on('emp.as_id', '=', 'hr_leave_approval.as_id');
                })
                ->leftJoin("hr_designation AS d", "d.hr_designation_id", "emp.as_designation_id")
                ->leftJoin("hr_department AS dept", "dept.hr_department_id", "emp.as_department_id")
                ->where('hr_leave_approval.user_from', $employee)
                ->where('hr_leave_approval.status', 0)
                ->where('emp.as_status', 1)
                ->get();
            foreach ($queryData as $result) {
                $result->approval_name = "employee_leave";
            }
             

            return response()->json([
                'success' => true,
                'debug_employee_as_id' => $employee,
                'debug_total_pending' => $totalPending,
                'data' => $queryData
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }

       
    }



    public function leavesapprove($id)
    {
      try {
        $updated = DB::table('hr_leave_approval')
            ->where('id', $id)
            ->update([
                'status' => 1
            ]);

        $lid = DB::table('hr_leave_approval')
            ->where('id', $id)
            ->pluck('laid')
            ->first();

        DB::table('hr_leave')
            ->where('laid', $lid)
            ->update([
                'leave_status' => 0
            ]);   

        if ($updated) {
            return response()->json([
                'success' => true,
                'message' => 'Leave approved successfully'
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Leave not found or already updated'
            ], 404);
        }

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'error' => $e->getMessage()
        ], 500);
    }
}

public function leavereject($id)
{
    try {
        $updated = DB::table('hr_leave_approval')
            ->where('id', $id)
            ->update([
                'status' => 2
            ]);

            $lid = DB::table('hr_leave_approval')
            ->where('id', $id)
            ->pluck('laid')
            ->first();

        DB::table('hr_leave')
            ->where('laid', $lid)
            ->update([
                'leave_status' => 2
            ]);   

        return response()->json([
            'success' => true,
            'message' => 'Leave rejected successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'error' => $e->getMessage()
        ], 500);
    }
}
}
