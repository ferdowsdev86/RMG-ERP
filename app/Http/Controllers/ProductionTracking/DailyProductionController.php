<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use Illuminate\Http\Request;
use DB;
class DailyProductionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = [
            'units' => collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
            'status' => ['in'=>'In', 'out'=>'Out'],
            'current_date' => now()->format('Y-m-d')
        ];
        return view('production_tracking.daily-production.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $data['type'] = 'success';
        try {
            $floor = floor_by_id();
            $line = line_by_id();

            $getTarget = DB::table('pt_sewing_daily_line_targets as t')
                ->select('t.*')
                ->leftJoin('daily_productions as p', 't.id', 'p.pt_daily_line_target_id')
                ->where(['t.hr_unit_id'=>$request->unit_id, 't.production_date'=>$request->production_date])
                ->where('p.mr_operation_type_id', $request->opr_id)
                ->orderBy('t.id', 'asc')
                ->get();
            // dd($getTarget);
            $targetId = collect($getTarget)->pluck('id');
            $getProduction = DB::table('daily_productions as p')
                ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                // ->where('p.status', $request->status)
                ->get();

            // dd($getProduction, $getTarget);
            $getProduction = collect($getProduction)->groupBy('pt_daily_line_target_id', true);
            $productTarget = collect($getTarget)->map(function($q)use($floor, $line, $getProduction){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name'];
                $q->line_name = $line[$q->hr_line_id]['hr_line_name'];
                $q->productions = $getProduction[$q->id]??[];
                return $q;
            });
            $data['value'] = $productTarget;
            return response()->json($data);
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return response()->json($data);
        }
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
