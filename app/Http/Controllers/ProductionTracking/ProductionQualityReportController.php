<?php
namespace App\Http\Controllers\ProductionTracking;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class ProductionQualityReportController extends Controller
{
    public function index()
    {
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3])->map(function($q){
                return (Object)[
                    'unit_id' => $q['hr_unit_id'],
                    'unit_name' => $q['hr_unit_short_name']
                ];
            })->keyBy('unit_id'),
            // 'floors' => collect(floor_by_id())->prepend(['hr_floor_id'=>'','hr_floor_unit_id'=>'','hr_floor_name'=>'ALL FLOORS']),
            'lines' => collect(line_by_id())->where('opr_id',2)->prepend([ "hr_line_id" => '',"hr_line_unit_id" => '', "hr_line_floor_id" => '',"hr_line_name" => "ALL LINES"]),
            'current_date' => date('Y-m-d'),
            'from_date' => date('Y-m-01'),
            'to_date' => date('Y-m-t'),
            'styles' => DB::table('pt_prod_defect as pt')
            ->join('daily_productions as dp','pt.daily_production_id','dp.id')
            ->join('mr_style as s','dp.stl_id','s.stl_id')
            ->select('s.stl_id','s.stl_no')
            ->distinct()
            ->get()
        ];

        return view('production.quality-report.index',compact('data'));
    }

    public function reportsData(Request $request)
    {
        $data['status'] = 'error';
        try {
            $unit_id = $request->unit_id;
            if ($request->report_type == 'line_percentage') {
                $stl_id = $request->fg_stl_id;
                $line_id = !empty($request->fg_line_id) ? $request->fg_line_id : '';
                $date = $request->lineCurrentDate ? $request->lineCurrentDate  : date('Y-m-d');
                $result = collect($this->report_query($request->report_type,$unit_id,$stl_id,$line_id,$date,null,null))->groupBy('hr_line_id')->map(function($q){
                    $line = (Object)[];
                    $line->hr_line_name = collect($q)->first()->hr_line_name;

                    $line->total_defect_qty = collect($q)->map(function($d){
                        return count(json_decode($d->defect_point));
                        })->sum();
                    $line->total_inspection_qty = collect($q)->pluck('total_qty')->unique()->filter()->sum() + $line->total_defect_qty;
                    $line->defect_pct = round(($line->total_defect_qty/$line->total_inspection_qty) * 100);
                    return $line;
                })->values();
                // dd($result);

                if(!$result->isEmpty())
                {
                    $data['status'] = 'success';
                    $data['result'] = $result->all();
                }else{
                    $data['message'] = 'No Data Found';
                    $data['result'] = [];
                }

            }elseif($request->report_type == 'daily_deffect_points') {
                $deffects = DB::table('pt_defect')->select('id','name')->where('opr_type',2)->get()->keyBy('id');
                $stl_id = $request->sg_stl_id;
                $line_id = !empty($request->sg_line_id) ? $request->sg_line_id : '';
                $date = $request->deffectCurrentDate ? $request->deffectCurrentDate : date('Y-m-d');
                $result = collect($this->report_query($request->report_type,$unit_id,$stl_id,$line_id,$date,null,null))->map(function($q){
                        $deffectData = json_decode($q->defect_point);
                        $deffects = [];
                        foreach ($deffectData as $item) {
                            $key = explode('-', $item)[0];
                            $deffects[$key] = isset($deffects[$key]) ? $deffects[$key] + 1 : 1;
                        }
                        $q->deffects = $deffects;
                        return $q;
                    });
                // dd($result);
                $max_hour = collect($result)->max('hour');
                $deffect_points = [];
                foreach ($result as $value) {
                    foreach($value->deffects as $deffect_point => $total_deffect)
                    {

                        $deffect_points[$deffect_point]['id'] =  $deffect_point;
                        $deffect_points[$deffect_point]['name'] =  $deffects[$deffect_point]->name;
                        if (!isset($deffect_points[$deffect_point]['value'])) {
                            $deffect_points[$deffect_point]['value'] = $total_deffect;
                        }else{
                            $deffect_points[$deffect_point]['value'] += $total_deffect;
                        }
                        // dd($deffect_point,$total_deffect,$deffect_points);
                        // if (!isset($deffect_points[$deffect_point]['values'])) {
                        //     $deffect_points[$deffect_point]['values'] = [];
                        // }
                        // if (!isset($deffect_points[$deffect_point]['total'])) {
                        //     $deffect_points[$deffect_point]['total'] = 0;
                        // }
                        // for ($i=1; $i <= $max_hour; $i++) {
                        //     if ($i == (int) $value->hour && isset($deffect_points[$deffect_point]['values'][$i - 1])) {
                        //         $deffect_points[$deffect_point]['values'][$i - 1]['qty'] += $total_deffect;
                        //         $deffect_points[$deffect_point]['total'] += $total_deffect;
                        //     } else {
                        //         if(!isset($deffect_points[$deffect_point]['values'][$i - 1]))
                        //         {
                        //             $deffect_points[$deffect_point]['values'][] = [
                        //                 'hour' => $i,
                        //                 'qty' => ($i == (int) $value->hour) ? $total_deffect : 0,
                        //             ];
                        //             $deffect_points[$deffect_point]['total'] += ($i == (int) $value->hour) ? $total_deffect : 0;
                        //         }
                        //     }
                        // }
                    }
                }
                $report_data = collect($deffect_points)->where('value','>',0)->values()->sortByDesc('value');
                if(!$report_data->isEmpty())
                {
                    $data['status'] = 'success';
                    $data['result'] = $report_data->all();
                }else{
                    $data['message'] = 'No Data Found';
                    $data['result'] = [];
                }
            }elseif($request->report_type == 'monthly_defect_points') {
                $stl_id = $request->tg_stl_id;
                $line_id = !empty($request->tg_line_id) ? $request->tg_line_id : '';
                $from_date = $request->deffectFromDate ? $request->deffectFromDate  : date('Y-m-01');
                $to_date = $request->deffectToDate ? $request->deffectToDate  : date('Y-m-t');
                $result = $this->report_query($request->report_type,$unit_id,$stl_id,$line_id,null,$from_date,$to_date);
                $result = collect($result)->groupBy('production_date')->map(function($dt,$key){
                    $date = (Object)[];
                    // $date->date = $key;
                    $lines = collect($dt)->groupBy('hr_line_id')->map(function($q){
                            $line = (Object)[];
                            $line->hr_line_name = collect($q)->first()->hr_line_name;
                            $line->total_defect_qty = collect($q)->map(function($d){
                                return count(json_decode($d->defect_point));
                                })->sum();
                            $line->total_inspection_qty = collect($q)->pluck('total_qty')->unique()->filter()->sum() + $line->total_defect_qty;
                            $line->defect_pct = round(($line->total_defect_qty/$line->total_inspection_qty) * 100);
                            return $line;
                    })->values();
                    $date->total_inspection_qty = collect($lines)->sum('total_inspection_qty');
                    $date->total_defect_qty = collect($lines)->sum('total_defect_qty');
                    $date->defect_pct = round(($date->total_defect_qty/$date->total_inspection_qty) * 100);
                    return $date;
                });

                $start_date = $from_date;
                $end_date   = $to_date;
                $report_data = [];
                while ($start_date <= $end_date) {
                    if (isset($result[$start_date])) {

                        $report_data[] = (object)array_merge([
                            "day" =>date('d',strtotime($start_date)),
                            "date" =>date('d-M-y',strtotime($start_date))
                        ], (array)$result[$start_date]);
                    }else{
                        $report_data[] = (Object)[
                            "day" =>date('d',strtotime($start_date)),
                            "date" =>date('d-M-y',strtotime($start_date)),
                            'total_inspection_qty' => 0,
                            'total_defect_qty' => 0,
                            'defect_pct' => 0,
                        ];
                    }
                    $start_date = date('Y-m-d',strtotime($start_date.' +1 days'));
                }
                if(count($report_data) > 0)
                {
                    $data['status'] = 'success';
                    $data['result'] = $report_data;
                }else{
                    $data['message'] = 'No Data Found';
                    $data['result'] = [];
                }
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    private function report_query($report_type,$unit_id,$stl_id,$line_id=null,$date=null,$from_date=null,$to_date=null)
    {
        return DB::table('pt_prod_defect as p')
        ->join('daily_productions as dp','p.daily_production_id','dp.id')
        ->join('pt_sewing_daily_line_targets as pt','dp.pt_daily_line_target_id', 'pt.id')
        ->join('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
        ->select('p.id', 'p.production_date', 'p.defect_point', 'p.type', 'p.created_at', DB::raw('HOUR(p.created_at)-7 as hour'),
        DB::raw("IFNULL(dp.prod_qty,0)+IFNULL(dp.reject_qty,0) as total_qty"),'pt.hr_line_id','l.hr_line_name')
        ->where([['dp.stl_id', $stl_id],['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id',2],['p.type',1],['dp.status','Out'],['dp.defect_qty', '>', 0]])
        ->when($date,function($q) use ($date){
            $q->where('p.production_date',$date);
        })
        ->when($report_type == 'monthly_defect_points' && $from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('p.production_date',[$from_date,$to_date]);
        })
        ->when($line_id,function($q) use ($line_id){
            $q->where('pt.hr_line_id',$line_id);
        })
        ->get();
    }
}
