<?php
namespace App\Http\Controllers\Production\Reports;

use App\Models\Hr\Unit;
use App\Http\Controllers\Controller;

class ManagementReportBuilderController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }
    public function index()
    {
        $data = [
            'units' => Unit::where('hr_unit_id','<>',5)->select('hr_unit_id','hr_unit_short_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),

        ];

        return view('production.management.index', compact('data'));
    }
}
