<?php

namespace App\Http\Controllers\Hr\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Hr\BillAnnounceRequest;
use App\Models\Hr\BillSettings;
use App\Models\Hr\BillSpecialSettings;
use App\Models\Hr\BillType;
use App\Models\Hr\Designation;
use App\Models\Hr\Unit;
use App\Repository\Hr\BillAnnounceRepository;
use Validator, DB;

class EmployeeAllocationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {   
        //$employee = Employee::with('designation', 'unit', 'department', 'section', 'floor', 'line', 'location')->get()->take(10);
        //dd();
        $units = DB::table('hr_unit')->whereIn('hr_unit_id',[1,2,3,8])->get();
        return view('hr.setup.employee-allocation.index',compact('units'));
    }

    public function getLine(Request $request)
    {
        $unitId     = $request->unit_id;

        $query = DB::table('hr_line')->select('hr_line_id as id', 'hr_line_name as name');

        if ($unitId) {
            $query->where('hr_line_unit_id', $unitId);
        }

        $lines = $query->get();

        return response()->json($lines);
    }

    public function getTrades(Request $request)
    {
        $unitId     = $request->unit_id;

        $query = DB::table('hr_trade')->select('id', 'name')->where('status', 1);

        if ($unitId) {
            $query->where('unit_id', $unitId);
        }

        $trades = $query->orderBy('serial', 'asc')->get();
        

        return response()->json($trades);
    }

    public function getEmployees(Request $request)
    {
        $unitId   = $request->unit_id;
        $lineId   = $request->line_id;
        $dates    = explode(',', $request->dates); 
        $tableName = get_att_table($unitId);

        $employees = DB::table("{$tableName} as att")
            ->join('hr_as_basic_info as emp', 'emp.as_id', '=', 'att.as_id')
            ->select(
                'emp.trade_id',
                'att.in_date as date',
                DB::raw('COUNT(emp.as_id) as total_employees'),
                DB::raw("JSON_ARRAYAGG(JSON_OBJECT('id', emp.as_id, 'name', emp.as_name)) as employees")
            )
            ->whereNotNull('emp.trade_id')
            ->where('emp.as_unit_id', $unitId)
            ->where('att.line_id', $lineId)
            ->whereIn('att.in_date', $dates)
            ->groupBy('emp.trade_id', 'att.in_date')
            ->orderBy('att.in_date')
            ->get();


        $efficiencyData = DB::table('mbm_ie.day_efficiency_snap as snap')
            ->join('mbm_ie.day_efficiency_details as details', function($join) {
                $join->on('snap.id', '=', 'details.des_id');
            })
            ->select(
                'snap.report_date',
                'details.line_id',
                DB::raw('SUM(details.efficiency) as total_efficiency'),
                DB::raw('AVG(details.efficiency) as avg_efficiency'),
                DB::raw('GROUP_CONCAT(DISTINCT details.style_no ORDER BY details.style_no ASC SEPARATOR ",") as style_nos'),
                DB::raw('GROUP_CONCAT(DISTINCT details.buyer ORDER BY details.buyer ASC SEPARATOR ",") as buyers')
            )
            ->where('snap.unit_id', $unitId)    
            ->where('details.line_id', $lineId)
            ->whereIn('snap.report_date', $dates)   // filter by selected dates
            ->groupBy('snap.report_date', 'details.line_id')
            ->orderBy('snap.report_date')
            ->orderBy('details.line_id')
            ->get();


        $sumAvg = $efficiencyData->sum(function($item) {
            return (float) $item->avg_efficiency;
        });

        $length = $efficiencyData->count();

        $rate = $length > 0 ? $sumAvg / $length : 0;

        return response()->json(['employees'=> $employees, 'efficiencyData' => $efficiencyData, 'rate' => $rate ]);
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
