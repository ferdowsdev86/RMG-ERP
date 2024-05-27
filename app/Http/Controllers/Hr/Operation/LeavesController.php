<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeavesController extends Controller
{
    public function index(Request $request)
    {
        return view('hr.operation.leaves');
    }

    public function list(Request $request)
    {
    	$query = DB::table('hr_leave as l')
        ->select(
            "l.*","f.file","bi.as_name","bi.associate_id","dp.hr_department_name","u.hr_unit_short_name",
            // "ds.hr_designation_name",
            DB::raw("
                CASE
                    WHEN l.leave_status = '0' THEN 'Applied'
                    WHEN l.leave_status = '1' THEN 'Approved'
                    WHEN l.leave_status = '2' THEN 'Declined'
                    WHEN l.leave_status = '3' THEN 'Processing'
                END AS leave_status_name
            ")
        )
        // ->where("l.leave_ass_id", 'LIKE',"%".auth()->user()->employee->associate_id."%")
        ->whereNotIn('l.leave_status',[1,2])
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('bi.as_name', 'like', "%{$request->search}%")
                ->orWhere('bi.associate_id', 'like', "%{$request->search}%")
                ->orWhere('l.leave_type', 'like', "%{$request->search}%")
                ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                ->orWhere('dp.hr_department_name', 'like', "%{$request->search}%");
            });
        })
        ->join('hr_as_basic_info as bi','l.leave_ass_id','bi.associate_id')
        ->join('hr_department as dp','bi.as_department_id','dp.hr_department_id')
        // ->join('hr_designation as ds','bi.as_designation_id','ds.hr_designation_id')
        ->join('hr_unit as u','bi.as_unit_id','u.hr_unit_id')
        ->leftJoin("hr_file as f", "f.subject_id", '=' ,"l.id")
        ->orderBy('l.id', 'desc');

        if ($request->export == 'excel') {
            return $this->exportToExcel($query);
        }

        $perPage = $request->input('per_page', 20);
        $results = $perPage === 'All' ? $query->get() : $query->paginate($perPage);
        return new QueryBuilderBaseDataTableCollection($results);
    }
}
