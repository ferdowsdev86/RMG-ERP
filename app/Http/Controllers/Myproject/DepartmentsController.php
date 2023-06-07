<?php

namespace App\Http\Controllers\Myproject;

use App\Http\Controllers\Controller;
use App\Models\Hr\Department;
use App\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

use DB, DataTables;

class DepartmentsController extends Controller
{
    public function headerColumns($value = '')
    {
        return array(
            ['SL', 'SL'],
            ['department_name', 'department_name', 'text-left'],
            ['department_name_bn', 'department_name_bn', 'text-left'],
            ['department_code', 'department_code', 'text-center'],
            ['department_min_range', 'department_min_range', 'text-center'],
            ['department_max_range', 'department_max_range', 'text-center'],
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                return DataTables::of(Department::query())
                    ->addIndexColumn()
                    ->addColumn('department_name', function ($department) {
                        return $department->hr_department_name;
                    })
                    ->filterColumn('department_name', function ($query, $keyword) {
                        $query->where('hr_department_name', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('department_name', function ($query, $order) {
                        return $query->orderBy('hr_department_name', $order);
                    })
                    ->addColumn('department_name_bn', function ($department) {
                        return $department->hr_department_name_bn;
                    })
                    ->filterColumn('department_name_bn', function ($query, $keyword) {
                        $query->where('hr_department_name_bn', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('department_name_bn', function ($query, $order) {
                        return $query->orderBy('hr_department_name_bn', $order);
                    })
                    ->addColumn('department_code', function ($department) {
                        return $department->hr_department_code;
                    })
                    ->filterColumn('department_code', function ($query, $keyword) {
                        $query->where('hr_department_code', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('department_code', function ($query, $order) {
                        return $query->orderBy('hr_department_code', $order);
                    })
                    ->addColumn('department_min_range', function ($department) {
                        return systemMoneyFormat($department->hr_department_min_range);
                    })
                    ->filterColumn('department_min_range', function ($query, $keyword) {
                        $query->where('hr_department_min_range', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('department_min_range', function ($query, $order) {
                        return $query->orderBy('hr_department_min_range', $order);
                    })
                    ->addColumn('department_max_range', function ($department) {
                        return systemMoneyFormat($department->hr_department_max_range);
                    })
                    ->filterColumn('department_max_range', function ($query, $keyword) {
                        $query->where('hr_department_max_range', 'LIKE', '%' . $keyword . '%');
                    })
                    ->orderColumn('department_max_range', function ($query, $order) {
                        return $query->orderBy('hr_department_max_range', $order);
                    })
                    ->rawColumns([])
                    ->toJson();
            }

            return view('my_project.backend.pages.departments.index', [
                'title' => 'Departments',
                'headerColumns' => $this->headerColumns()
            ]);
        } catch (\Throwable $th) {
            return $this->backWithError($th->getMessage());
        }
    }
}