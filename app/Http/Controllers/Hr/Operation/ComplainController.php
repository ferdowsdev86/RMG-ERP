<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Complain;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use ParagonIE\Sodium\Compat;

class ComplainController extends Controller
{
    public function index(Request $request)
    {
    	$units = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_name_bn', 'hr_unit_id');
        $departments = DB::table('hr_department')->where('hr_department_status', '1')->orderBy('hr_department_name', 'asc')->pluck('hr_department_name_bn', 'hr_department_id');
    	$names = DB::table('hr_employee_bengali')->pluck('hr_bn_associate_name','hr_bn_associate_id');
        return view('hr.operation.complain', compact('units','departments','names'));
    }
    
    public function indexTop(Request $request)
    {
    	$units = DB::table('hr_unit')->where('hr_unit_status', '1')
                    ->whereIn('hr_unit_id', auth()->user()->unit_permissions())
                    ->whereNotIn('hr_unit_id', [4,5])
                    ->orderBy('hr_unit_name', 'desc')
                    ->pluck('hr_unit_name_bn', 'hr_unit_id');
        $departments = DB::table('hr_department')->where('hr_department_status', '1')->orderBy('hr_department_name', 'asc')->pluck('hr_department_name_bn', 'hr_department_id');
    	$names = DB::table('hr_employee_bengali')->pluck('hr_bn_associate_name','hr_bn_associate_id');
        return view('hr.operation.complain_top', compact('units','departments','names'));
    }
    
    public function list(Request $request)
    {
    	$query = DB::table('complains as c')
        ->select('habi.associate_id', 'habi.as_name', 'c.id', 'c.emp_name','c.status','c.send_to_management','c.satisfied','hu.hr_unit_short_name', 'c.unit_id','hd.hr_department_name', 'c.department_id','c.complain_type', 'c.complain_reason', 'c.publish_personal_info', 'c.description', 'c.designation','c.created_at','cb.as_name as cb_name','u.associate_id as cb_as_id')
        ->leftJoin('hr_as_basic_info as habi', 'habi.as_id', '=', 'c.as_id')
        ->leftJoin('users as u', 'u.id', '=', 'c.created_by')
        ->leftJoin('hr_as_basic_info as cb', 'cb.associate_id', '=', 'u.associate_id')
        ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'c.unit_id')
        ->leftJoin('hr_department as hd', 'hd.hr_department_id', '=', 'c.department_id')
        // ->where('habi.as_status', 1)
        ->orderBy('c.id', 'desc')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where('habi.as_name', 'like', "%{$request->search}%")
            ->orWhere('habi.associate_id', 'like', "%{$request->search}%");
        });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }
    
    public function listTop(Request $request)
    {
    	$query = DB::table('complains as c')
        ->select('habi.associate_id', 'habi.as_name', 'c.id', 'c.emp_name','c.status','c.send_to_management','c.satisfied','hu.hr_unit_short_name', 'c.unit_id','hd.hr_department_name', 'c.department_id','c.complain_type', 'c.complain_reason', 'c.publish_personal_info', 'c.description', 'c.designation','c.created_at','cb.as_name as cb_name','u.associate_id as cb_as_id')
        ->leftJoin('hr_as_basic_info as habi', 'habi.as_id', '=', 'c.as_id')
        ->leftJoin('users as u', 'u.id', '=', 'c.created_by')
        ->leftJoin('hr_as_basic_info as cb', 'cb.associate_id', '=', 'u.associate_id')
        ->leftJoin('hr_unit as hu', 'hu.hr_unit_id', '=', 'c.unit_id')
        ->leftJoin('hr_department as hd', 'hd.hr_department_id', '=', 'c.department_id')
        ->where('c.send_to_management', 'Yes')
        ->orderBy('c.id', 'desc')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where('habi.as_name', 'like', "%{$request->search}%")
            ->orWhere('habi.associate_id', 'like', "%{$request->search}%");
        });

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }
        
        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }
    
    public function complainSatisfied(Request $request)
    {
        $data = $request->json()->all();        

        $updatedData = [];

        if ($data['status'] == '1') {
            $updatedData['satisfied'] = 'Satisfied';
        } else {
            $updatedData['satisfied'] = 'Not Satisfied';
            // $complain = Complain::find($data['id']);
            $updatedData['send_to_management'] = 'Yes';
            // $typeWiseRange = [
            //     "Working Condition" => 7,
            //     "Workplace Safety" => 4,
            //     "Harassment" => 3,
            //     "Others" => 7
            // ];
    
            // if ($complain && isset($typeWiseRange[$complain->complain_type])) {
            //     $days = $typeWiseRange[$complain->complain_type];
            //     if ($complain->created_at->lt(now()->subDays($days))) {
            //         $updatedData['send_to_management'] = 'Yes';
            //     }
            // }
        }

        $updated = DB::table('complains')->where('id', $data['id'])->update($updatedData);

        if ($updated) {
            return response()->json(["status" => 'success', "message" => 'Complain satisfied updated successfully']);
        } else {
            return response()->json(["status" => 'failed', "message" => 'Failed to update complain status']);
        }
    }

    public function sendTopManagement($complainId) {
        $updated = DB::table('complains')->where('id', $complainId)->update([
            "send_to_management" => 'Yes',
            "sent_by" => 'No',
        ]);
        if ($updated) {
            return response()->json(["status" => 'success', "message" => 'Complain status updated successfully']);
        } else {
            return response()->json(["status" => 'failed', "message" => 'Failed to update complain status']);
        }
    }
}
