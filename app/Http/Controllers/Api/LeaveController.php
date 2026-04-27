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
                ->where('hr_leave_approval.status', 0)
                ->where('emp.as_status', 1)
                ->get();
               
            foreach ($queryData as $result) {
                $result->approval_name = "employee_leave";
            }

            return response()->json([
                'success' => true,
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
            'message' => 'Something went wrong',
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

        return response()->json([
            'success' => true,
            'message' => 'Leave rejected successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error',
            'error' => $e->getMessage()
        ], 500);
    }
}
}
