<?php

namespace App\Http\Controllers\MachineInventory;

use App\Http\Resources\MachineInventory\DayEfficiencyGeneratedResource;
use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Merch\FactoryCapacity;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\Process\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Exceptions\UserDisplayableException;
use Illuminate\Validation\ValidationException;
use App\Models\MachineInventory\DayEfficiencySnap;
use App\Exports\MachineInventory\ExportDayEfficiency;
use App\Http\Resources\MachineInventory\DayEfficiencySnapResource;

class DayEfficiencyController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {
        $data['units'] = unit_by_id();
        $data['auth_user_unit'] = auth()->user()->employee->as_unit_id ?? null;

        return view('machine_inventory/day_efficiency/index', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response|array|\App\Http\Resources\MachineInventory\DayEfficiencySnapResource|\App\Http\Resources\MachineInventory\DayEfficiencyGeneratedResource
     */
    public function edit($id, Request $request)
    {
        $fields = json_decode($request->fields);
        // dd($fields->explicitlyWantsGenerate);

        if (!$fields->explicitlyWantsGenerate) {
            if (DayEfficiencySnap::hasSnapShot((int)$fields->unit_id, Carbon::parse($fields->production_date))) {
                return new DayEfficiencySnapResource(DayEfficiencySnap::getSnapShotWithDetails((int)$fields->unit_id, Carbon::parse($fields->production_date)));
            } else {
                $data2 = $this->_line_target_data_new($fields);

                return new DayEfficiencyGeneratedResource($data2);
            }
        } else {
            $data2 = $this->_line_target_data_new($fields);

            return new DayEfficiencyGeneratedResource($data2);
        }
        
        // $data = $this->line_target_data($fields);

        // $data2 = $this->_line_target_data_new($fields);

        // return ['old_format' => $data, 'new_format' => $data2];
    }

    private function _sewingWips($fields, $line_loading_plan)
    {
        // $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
        // $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
        //     return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
        // })->implode(' ') . ' ELSE 0 END';
        // $smvProdCaseSql = "CASE dp.prod_unit_id $smvProdCase";
        // $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
        //     return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
        // })->implode(' ') . ' ELSE 0 END';
        // $smvStlCaseSql = "CASE dp.prod_unit_id $smvStlCase";

        $productionDate = $fields->production_date;
        $unitId = intval($fields->unit_id);
        // $action = $fields->action;
        // $buyers = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        // $floors = DB::table('hr_floor')->where('hr_floor_unit_id',$unitId)->pluck('hr_floor_name','hr_floor_id')->toArray();

        $buyers = Cache::remember("buyers_unit_{$unitId}", now()->addHours(24), function () {
            return DB::table('mr_buyer')->pluck('b_name', 'b_id')->toArray();
        });

        $floors = Cache::remember("floors_unit_{$unitId}", now()->addHours(24), function () use ($unitId) {
            return DB::table('hr_floor')
                ->where('hr_floor_unit_id', $unitId)
                ->pluck('hr_floor_name', 'hr_floor_id')
                ->toArray();
        });

        $withOutTcNPilot = false;

        $productionData = DB::table('daily_productions as dp')
                                ->select(
                            DB::raw("CONCAT_WS('-', h.hr_line_id, dp.po_id) as lp_key"),

                                // DB::raw("ROUND(AVG($smvProdCaseSql), 2) as production_smv"),
                                // DB::raw("ROUND(AVG($smvStlCaseSql), 2) as stl_smv"),
                                    'pt.id as pt_id', 'dp.prod_date',
                                'h.hr_line_name', 'h.hr_line_id', 'h.serial','h.hr_line_floor_id as hr_floor_id', 'f.hr_floor_name',
                                'o.mr_buyer_b_id as b_id','p.mr_order_entry_order_id as order_id','o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
                                'dp.os_order_id','os.os_order_code','os.style','dp.clr_qty',
                                'p.po_ex_fty','dp.clr_id','dp.stl_id', 'dp.prod_qty','dp.reject_qty', 'dp.status','sc.is_sewing_close',
                                DB::raw("DATE_FORMAT(sc.sewing_close_at,'%Y-%m-%d') as close_date"),
                                DB::raw("CONCAT(dp.po_id,'_',p.mr_order_entry_order_id,IFNULL(dp.os_order_id,0)) as po_order_os_order"), 't.prd_type_name')
                                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                                 ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
                                ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')

                                ->leftJoin('po_operation_closes as sc', 'p.po_id', 'sc.po_id')
                                ->leftJoin('hr_floor as f', 'pt.hr_floor_id', 'f.hr_floor_id')
                                ->leftJoin('mr_style as s', 's.stl_id', '=', 'dp.stl_id')
                                ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
                                ->where('dp.prod_date', '<=', $productionDate)
                                ->where('dp.mr_operation_type_id', LINE::OPR_SEWING)
                                ->where('dp.prod_unit_id', $unitId)
                                ->where(function ($query) use ($productionDate) {
                                    $query->whereNull('sc.is_sewing_close') // include rows where no close info
                                    ->orWhere('sc.is_sewing_close', '<>', 1)
                                    ->orWhere(function ($q) use ($productionDate) {
                                        $q->where('sc.is_sewing_close', '=', 1)
                                            ->whereDate('sc.sewing_close_at', '>=', $productionDate);
                                    });
                                })
                                
                                ->whereNotIn('pt.hr_line_id', [406, 644, 645, 646])
                                // ->whereIn('pt.hr_line_id', [453
                                // // , 457, 460, 465
                                // ])
                                // ->where('p.po_no', 300114541932)
                                // ->where('dp.po_id', 26407)
                                // ->where('pt.hr_line_id', 233)
                                // ->whereIn('dp.po_id', [43225, 43226, 44556, 44557, 44978])
                                // ->whereNotIn('dp.po_id', $poIds)
                                ->orderBy('h.serial','asc')
                                ->get();
                                // dd($productionData->where('po_no', 300114541932));

                                // dd($productionData->count());

        $stlIds = $productionData->pluck('stl_id')->unique()->filter()->all();
        $styles = DB::table('mr_style')->whereIn('stl_id',$stlIds)->pluck('stl_no','stl_id')->toArray();

        $clrIds = $productionData->pluck('clr_id')->unique()->filter()->all();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$clrIds)->pluck(DB::raw("(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name"),"clr_id")->toArray();

        $data = [];
        $floor_wise_data = $productionData->groupBy('hr_line_floor_id')->map(function($f,$floor_id) use (&$data, $buyers,$floors,$styles,$colors,$productionDate){
            
            $lines = $f->groupBy('hr_line_id')->map(function($l,$line_id) use (&$data, $buyers,$styles,$colors,$productionDate){

                $data[] = $l->groupBy('po_order_os_order')->map(function($p) use ($buyers,$styles,$colors,$productionDate){

                    $po_data        = $p->first();
                    $day_in         = $p->where('prod_date',$productionDate)->where('status','In')->sum('prod_qty');
                    $day_out        = $p->where('prod_date',$productionDate)->where('status','Out')->sum('prod_qty');
                    $total_in       = $p->where('status','In')->sum('prod_qty');
                    $total_out      = $p->where('status','Out')->sum('prod_qty');
                    $total_reject   = $p->where('status','Out')->sum('reject_qty');
                    $wip            = $total_in - ($total_out + $total_reject);
                    if($po_data->is_sewing_close == 1 && $po_data->close_date == $productionDate && $day_in == 0 && $day_out == 0)
                    {
                        return null;
                    }

                    $po                   = [];
                    // $po['production_smv'] = $po_data->production_smv;
                    // $po['stl_smv']        = $po_data->stl_smv;
                    $po['_serial']        = 2;
                    $po['lp_key']         = $po_data->lp_key;
                    $po['line_serial']    = $po_data->serial;
                    $po['hr_line_id']     = $po_data->hr_line_id;
                    $po['hr_line_name']   = $po_data->hr_line_name;
                    $po['hr_floor_id']   = $po_data->hr_floor_id;
                    $po['hr_floor_name']   = $po_data->hr_floor_name;
                    // $po['id']             = $po_data->po_id;
                    $po['po_no']          = $po_data->po_no;
                    $po['b_id']           = $po_data->b_id;
                    $po['buyer']         = $buyers[$po_data->b_id] ?? null;
                    $po['stl_id']         = $po_data->stl_id;
                    $po['stl_no']         = $styles[$po_data->stl_id] ?? null;
                    $po['prd_type_name']  = $po_data->prd_type_name;
                    $po['order_id']       = $po_data->order_id;
                    $po['order_code']       = $po_data->order_code;
                    $po['os_order_no']    = $po_data->os_order_code;
                    $po['os_style']       = $po_data->style;
                    $po['clr_id']         = $po_data->clr_id;
                    $po['color_name']       = $colors[$po_data->clr_id] ?? null;
                    // $po['po_qty']         = $po_data->os_order_code ? $po_data->clr_qty : $po_data->po_qty;
                    // $po['po_ex_fty']      = $po_data->po_ex_fty;
                    // $po['day_in']         = $day_in;
                    // $po['day_out']        = $day_out;
                    // $po['total_in']       = $total_in;
                    // $po['total_out']      = $total_out;
                    $po['wip']            = $wip;
                    $po['total_reject']   = $total_reject;
                    if($day_in > 0 || $day_out > 0 || $wip > 0)
                    {
                        return $po;
                    }
                    return null;
                })->filter()->values()->all();
            })->filter()->values()->all();
        })->filter()->values()->all();

        $data = collect($data)->filter(function ($item) {
                            return count($item) > 0;
                        })
                        ->flatten(1);
                        // ->groupBy('line_serial');

        $stlIds = $data->pluck("stl_id")->unique()->toArray();
        $ordIds = $data->pluck("order_id")->unique()->toArray();
        $lineIds = $data->pluck("hr_line_id")->unique()->toArray();

        $lineIds = DB::table("hr_line")
            ->select('hr_line_id')
            ->where('hr_line_unit_id', $fields->unit_id)
            ->where('opr_id', LINE::OPR_SEWING)
            ->get()->pluck('hr_line_id')->toArray();
        // dd($lineIds);
        // dd(in_array(19767, $ordIds));
        $unitId = $fields->unit_id; // Default to 1 if not set

        $pts = DB::table("pt_sewing_daily_line_targets as p")
            ->where('hr_unit_id', $unitId)
            ->where('production_date', $productionDate)
            ->whereIn('hr_line_id', $lineIds)->get()->keyBy('hr_line_id');

        $line_loading_plan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id",
                                                "p.line", 
                                                // "p.order_no", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.order_no SEPARATOR ', ') as orders"),
                                                // "p.style_no", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.style_no SEPARATOR ', ') as styles"),
                                                // "p.po_no", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.po_no SEPARATOR ', ') as pos"),
                                                // "p.color_name", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.color_name SEPARATOR ', ') as colors"),
                                                // DB::raw("AVG(p.manpower) as manpower"), 
                                                DB::raw("AVG(p.plan_eff) as plan_eff"), 
                                                // DB::raw("AVG(p.cm) as cm"), 
                                                "t.plan_date",
                                                // DB::raw("SUM(t.plan_target) as plan_target")
                                                )
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $unitId)
                                ->where("p.plan_month_year", Carbon::parse($productionDate)->format('Y-m'))
                                ->where('t.plan_date', $productionDate)
                                ->whereIn("p.line_id", $lineIds)
                                ->groupBy('line_id')
                                ->get()->keyBy('line_id');


        // dump($pts);

        $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];

        // Build CASE SQL only for the selected unit_id
        $smvProdCaseSql = "COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '{$smvJsonKeys[$unitId]}')) AS DECIMAL(10,2)), 0)";
        $smvStlCaseSql  = "COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '{$smvJsonKeys[$unitId]}')) AS DECIMAL(10,2)), 0)";

        $styles = DB::table('mr_style as s')
            ->select(
                "s.stl_id",
                DB::raw("ROUND($smvProdCaseSql, 2) as production_smv"),
                DB::raw("ROUND($smvStlCaseSql, 2) as stl_smv"),
                't.prd_type_name'
            )
            ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
            ->whereIn("s.stl_id", $stlIds)
            ->get()->keyBy('stl_id');

        // $lineNDateWiseSMVs = null;
        // // Finding line wise style production smv
        // $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
        //     ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
        //     ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
        //     ->whereIn("s.stl_id", $stlIds)
        //     ->where("o.date", "<=", $fields->production_date)
        //     ->where("s.unit_id", $fields->unit_id)
        //     ->get()->groupBy("grp_key")->map(function ($item) {
        //         return $item->keyBy('date');
        //     });

        // dd($styles, $lineNDateWiseSMVs);

        $orders = DB::table("mr_order_entry as o")
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'o.order_id')
            ->select("o.order_id", 'bc.agent_fob', 
                DB::raw("COALESCE(bc.cm, 0) as cm"))
            ->whereIn("o.order_id", $ordIds)->get()->keyBy("order_id");

            // dd($orders[19767]);
        return $data->map(function ($item) use ($styles, $orders, $pts, $line_loading_plan) {
            // dd($pts);
            // dd($styles[$item['stl_id']]);
            // dd($line_loading_plan[$item['hr_line_id']]);
            // dump($line_loading_plan);
            $item['id'] = isset($pts[$item['hr_line_id']]) ? $pts[$item['hr_line_id']]->id : null;
            $item['plan_target_efficiency'] = isset($line_loading_plan[$item['hr_line_id']]) ? (float)$line_loading_plan[$item['hr_line_id']]->plan_eff : 0;
            $item['hour'] = isset($pts[$item['hr_line_id']]) ? $pts[$item['hr_line_id']]->hour : 0;
            $item['number_worker'] = isset($pts[$item['hr_line_id']]) ? $pts[$item['hr_line_id']]->number_worker : 0;
            $item['plan_target'] = isset($pts[$item['hr_line_id']]) ? $pts[$item['hr_line_id']]->plan_target : 0;
            $item['plan_man_w_h'] = $item['number_worker'] * $item['hour'];
            $item['plan_sah'] = $item['plan_target_efficiency'] > 0 ? round(($item['plan_target_efficiency'] / 100) * ($item['number_worker'] * $item['hour']), 2) : 0;
            $item['mo'] = $pts[$item['hr_line_id']] ? $pts[$item['hr_line_id']]->mo : 0;
            $item['helper'] = $pts[$item['hr_line_id']] ? $pts[$item['hr_line_id']]->helper : 0;
            $item['iron_man'] = $pts[$item['hr_line_id']] ? $pts[$item['hr_line_id']]->iron_man : 0;
            $item['total_man_hrs'] = $pts[$item['hr_line_id']] ? $pts[$item['hr_line_id']]->total_man_hrs : 0;

            $item['total_man_power'] = ($item['mo'] + $item['helper'] + $item['iron_man']);
            $item['plan_vs_present_manpower'] = $item['number_worker'] - $item['total_man_power'];
            $item['avg_w_h'] = $item['total_man_power'] > 0 ? $item['total_man_hrs'] / $item['total_man_power'] : 0;
            $item['day_working_hour'] = $item['total_man_power'] > 0 ? $item['total_man_hrs'] / $item['total_man_power'] : 0;
            $item['day_working_hour_centicimal'] = $item['day_working_hour'];
            // DB::raw('(a.number_worker - (a.mo+a.helper+a.iron_man)) as plan_vs_present_manpower'),
                // DB::raw('(a.mo+a.helper+a.iron_man) as total_man_power'),
                // DB::raw("ROUND(a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0), 2) as avg_w_h"),

            $item['production_smv'] = isset($styles[$item['stl_id']]) ? $styles[$item['stl_id']]->production_smv : 0;
            $item['stl_smv'] = isset($styles[$item['stl_id']]) ? $styles[$item['stl_id']]->stl_smv : 0;
            $item['prd_type_name'] = isset($styles[$item['stl_id']]) ? $styles[$item['stl_id']]->prd_type_name : '';
            $item['agent_fob'] = isset($orders[$item['order_id']]) ? $orders[$item['order_id']]->agent_fob : '';
            $item['cm'] = isset($orders[$item['order_id']]) ? $orders[$item['order_id']]->cm : '';

            // dd($item);
            return $item;
        })->groupBy('line_serial');
        // dd($styles, $data);

    }
    private function line_target_data($fields)
    {
        $startOfTheMonth = Carbon::parse($fields->production_date)->startOfMonth()->format('Y-m-d');
        $endOfTheMonth = Carbon::parse($fields->production_date)->endOfMonth()->format('Y-m-d');
        $month = date('m',strtotime($startOfTheMonth));
        $year = date('Y',strtotime($startOfTheMonth));

        // Find cpm
        $cpm = FactoryCapacity::select('cpm')->where('hr_unit_id', $fields->unit_id)->where('month', $month)->where('year', $year)->first()->cpm;

        // $capacity_reservation = DB::table('mr_capacity_reservation')->where([['hr_unit_id',$fields->unit_id],['res_month',$month],['res_year',$year]])->first();
        // $unit_cm = $capacity_reservation && isset($capacity_reservation->cpm) ? $capacity_reservation->cpm : 0;

        $unitMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unit = $unitMap[$fields->unit_id] ?? 'mbm';

        $oprId = 2;

        // Get Planned Line
        $plannedLines = DB::table("line_loading_plan_edge as p")
            ->select('p.line_id')
            ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
            ->where("plan_month_year", $year . '-' . $month)
            ->where("t.plan_date", $fields->production_date)
            ->where("p.unit_id", $fields->unit_id)
            ->get()->pluck("line_id")->unique()->values()->toArray();

        // dd($plannedLines);

        // DB::enableQueryLog();
        $query = DB::table('pt_sewing_daily_line_targets as a')
            ->join('daily_productions as d', 'a.id', 'd.pt_daily_line_target_id')
            ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
            ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
            ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
            ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
            // ->leftJoin('mr_stl_bom_other_costing as g', 'e.stl_id', 'g.mr_style_stl_id')
            ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'h.order_id')
            ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
            ->leftJoin('mr_stl_bom_other_costing as boc', 'e.stl_id', 'boc.mr_style_stl_id')
            ->select(
                'a.*',
                'b.hr_floor_name',
                'c.hr_line_name',
                'e.stl_no',
                'e.mr_buyer_b_id',
                'f.prd_type_name',
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
                // 'g.cm',
                'bc.cm',
                // DB::raw("100 as cm"),
                'h.order_code',
                'd.order_id',
                'd.status as d_p_status',
                'd.prod_qty as d_p_prod_qty',
                'd.po_id',
                'i.po_no',
                'd.clr_id',
                'd.mr_operation_type_id',
                'd.prod_date as d_prod_date',
                'd.stl_id',
                'a.hr_line_id',
                'boc.agent_fob',
                DB::raw("CONCAT_WS('-',a.hr_line_id, a.hr_unit_id) as group_key"),
                'b.serial as floor_serial',
                'c.serial as line_serial'
            )
            // ->where('h.order_code', '23H1LEV590')
            // ->where('d.prod_date', '<=', $fields->production_date)
            ->where('d.mr_operation_type_id', Line::OPR_SEWING)
            ->where('d.prod_qty', '>', '0')
            // ->where('d.prod_unit_id', $fields->unit_id)
            ->where('a.hr_unit_id', $fields->unit_id)
            ->where('a.production_date', $fields->production_date)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
            // ->where('a.hr_line_id', 441)
            // ->where('i.po_id', 44475)
            // ->orderByRaw('CAST(c.hr_line_name AS UNSIGNED) ASC')
            ->orderBy('b.serial', 'ASC')
            ->orderBy('c.serial', 'ASC')
            // ->where('e.stl_id', 1890)
            ->get();

        // dd($query);

        $dayProductionLines = $query->pluck('hr_line_id')->unique()->values()->toArray();

        $lineMissingInProduction = collect(array_diff($plannedLines, $dayProductionLines))->values()->toArray();
        // dump($lineMissingInProduction);
        if (count($lineMissingInProduction) > 0) {
            // Step 1: Get latest production date per line
        
            $lastDates = DB::table('pt_sewing_daily_line_targets as pt')
                            // ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', '=', 'd2.pt_daily_line_target_id')
                            ->select('pt.hr_line_id', DB::raw('MAX(pt.production_date) as last_prod_date'))
                            // ->where('d2.mr_operation_type_id', Line::OPR_SEWING)
                            // ->where('d2.prod_qty', '>', 0)
                            ->whereIn('pt.hr_line_id', $lineMissingInProduction)
                            ->where('pt.production_date', $fields->production_date)
                            ->groupBy('pt.hr_line_id');
                            // $lastDates->get();
                            // dump(DB::getQueryLog());
                            // dd($lastDates->get());

            // Step 2: Main query joining on latest production date per line
            // DB::enableQueryLog();
            $missingLineLastDateProductions = DB::table('pt_sewing_daily_line_targets as a')
                                                    ->leftJoin('daily_productions as d', 'a.id', '=', 'd.pt_daily_line_target_id')
                                                    // ->joinSub($lastDates, 'ld', function ($join) {
                                                    //     $join->on('a.hr_line_id', '=', 'ld.hr_line_id')
                                                    //         ->on('d.prod_date', '=', 'ld.last_prod_date');
                                                    // })
                                                    ->leftJoin('hr_floor as b', 'a.hr_floor_id', 'b.hr_floor_id')
                                                    ->leftJoin('hr_line as c', 'a.hr_line_id', 'c.hr_line_id')
                                                    ->leftJoin('mr_style as e', 'd.stl_id', 'e.stl_id')
                                                    ->leftJoin('mr_product_type as f', 'e.prd_type_id', 'f.prd_type_id')
                                                    ->leftJoin('mr_order_entry as h', 'd.order_id', 'h.order_id')
                                                    ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'h.order_id')
                                                    ->leftJoin('mr_purchase_order as i', 'd.po_id', 'i.po_id')
                                                    ->leftJoin('mr_stl_bom_other_costing as boc', 'e.stl_id', 'boc.mr_style_stl_id')
                                                    ->select(
                                                        'a.*',
                                                        'b.hr_floor_name',
                                                        'c.hr_line_name',
                                                        'e.stl_no',
                                                        'e.mr_buyer_b_id',
                                                        'f.prd_type_name',
                                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_stl_smv, '$.$unit')) as stl_smv"),
                                                        DB::raw("JSON_UNQUOTE(JSON_EXTRACT(e.unit_wise_production_smv, '$.$unit')) as production_smv"),
                                                        'bc.cm',
                                                        'h.order_code',
                                                        'd.order_id',
                                                        'd.status as d_p_status',
                                                        DB::raw("'0' as d_p_prod_qty"),
                                                        'd.po_id',
                                                        'i.po_no',
                                                        'd.clr_id',
                                                        'd.mr_operation_type_id',
                                                        'd.prod_date as d_prod_date',
                                                        'd.stl_id',
                                                        'a.hr_line_id',
                                                        'boc.agent_fob',
                                                        DB::raw("CONCAT_WS('-', a.hr_line_id, a.hr_unit_id) as group_key"),
                                                        'b.serial as floor_serial',
                                                        'c.serial as line_serial'
                                                    )
                                                    ->where('a.hr_unit_id', $fields->unit_id)
                                                    // ->where('a.production_date', $fields->production_date)
                                                    ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])
                                                    // ->where('a.hr_line_id', 441)
                                                    ->whereIn('a.hr_line_id', $lineMissingInProduction) // Only include missing lines
                                                    ->where('a.production_date', $fields->production_date)
                                                    ->orderBy('b.serial')
                                                    ->orderBy('c.serial')
                                                    ->get();
                                                    // dd($missingLineLastDateProductions);

                                                    // dd($missingLineLastDateProductions, $lineMissingInProduction);
                                                        // dump("query count: " . $query->count());
                                                        // dump("missing query count: " . $missingLineLastDateProductions->count());
            // Step 1: Merge both collections

            // dd($missingLineLastDateProductions);
            $query = $query->merge($missingLineLastDateProductions)
                            ->values() // Reindex to [0, 1, 2, ...]
                            ->sort(function ($a, $b) {
                                // First compare floor_serial
                                if ($a->floor_serial === $b->floor_serial) {
                                    return $a->line_serial <=> $b->line_serial;
                                }
                                return $a->floor_serial <=> $b->floor_serial;
                            })
                            ->values(); // Reset index after sort
        }

        // dd($query);
        // dd("final query count: " . $query->count());

        // dd($lineMissingInProduction, $missingLineLastDateProductions, $plannedLines, $dayProductionLines);

        $styleIds = null_clean_array($query->pluck('stl_id')->unique()->toArray());

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->where("o.date", "<=", $fields->production_date)
            ->where("s.unit_id", $fields->unit_id)
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });

        // $cmByStyles = DB::table("mr_order_bom_other_costing as c")
        //     ->select("c.mr_style_stl_id", "c.cm")
        //     ->whereIn("c.mr_style_stl_id", $styleIds)
        //     ->groupBy("c.mr_style_stl_id")
        //     ->get()->keyBy("mr_style_stl_id");

        // DB::enableQueryLog();
        $cpm = DB::table("mbm_ie.ie_unit_cpm")
            ->select("cpm")
            ->where('year_month', Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("unit_id", $fields->unit_id)->first();

        $cpm = !is_null($cpm) ? (float) $cpm->cpm : 0;

        $requestDate = $fields->production_date;

        $lineWiseGrp = $query->groupBy('hr_line_name');

        $avg_production_smv = [];
        $production_smv_total = [];
        $count = [];
        $lineWiseGrp->map(function($lineWise, $key) use (&$avg_production_smv, &$production_smv_total, &$count, $lineNDateWiseSMVs, $requestDate) {
            $style_wise_item = $lineWise->groupBy('stl_id');
            // $avg_production_smv[$key] = 0;
            $production_smv_total[$key] = 0;
            $count[$key] = 0;
            foreach ($style_wise_item as $s_item) {
                $line = $s_item[0]->hr_line_name;
                // dd($s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id, $lineNDateWiseSMVs);
                if (!is_null($lineNDateWiseSMVs)) {
                    if (isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id])) {
                        if (isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$requestDate])) {
                            $production_smv_total[$line] += $lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$requestDate]->smv;
                        }

                        if (!isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id][$requestDate])) {
                            $production_smv_total[$line] += $lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id]->values()->first()->smv;
                        }
                    }

                    if (!isset($lineNDateWiseSMVs[$s_item[0]->stl_id.'-'.$s_item[0]->hr_line_id])) {
                        $production_smv_total[$line] += $s_item[0]->production_smv;
                    }
                } else {
                    $production_smv_total[$line] += $s_item[0]->production_smv;
                }

                $count[$line]++;
            }
            // if ($d['hr_line_name'] == '1') {
            //     dd($production_smv/$style_wise_item->count());
            // }
            // $avg_production_smv[$key] = $production_smv_total[$key] / $count[$key] ?? 0;
        });
        // dd($production_smv_total);
        foreach ($production_smv_total as $line => $production_smv) {
            $avg_production_smv[$line] = $production_smv_total[$line] / $count[$line];
        }
        // dd($production_smv_total, $count, $avg_production_smv);

        // WIP Calculation
        $poIds = $query->pluck('po_id')->unique();
        // DB::enableQueryLog();
        $totalProductionsLineNStatusWise = DB::table('daily_productions as dp')
                ->selectRaw("dp.prod_qty, dp.po_id, dp.status, dp.prod_date, pt.hr_line_id")
                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                ->whereIn('dp.po_id', $poIds)
                // ->where('dp.po_id', 21976)
                ->where('pt.hr_unit_id', $fields->unit_id)
                ->where('dp.mr_operation_type_id', $oprId)
                ->where('pt.production_date', '<=', $fields->production_date)
                // ->where('dp.po_id', 44475)
                // ->groupBy("pt.hr_line_id", "dp.po_id", "dp.status")
                ->get()
                ->groupBy(["hr_line_id", "po_id", "status"]);
        // dd(DB::getQueryLog());
        // dd($totalProductionsLineNStatusWise);

        $totalInNOut = [];
        $totalProductionsLineNStatusWise->map(function ($lines, $lk) use (&$totalInNOut) {
            if (!isset($totalInNOut[$lk])) $totalInNOut[$lk] = [];
            $lines->map(function ($pos, $pk) use (&$totalInNOut, $lk) {
                if (!isset($totalInNOut[$lk][$pk])) $totalInNOut[$lk][$pk] = [];
                $pos->map(function ($statuses, $statusk) use (&$totalInNOut, $lk, $pk) {
                    $totalInNOut[$lk][$pk][$statusk] = $statuses->sum('prod_qty');
                });
            });
        });

        // dd($totalInNOut);

        $wips = [];
        collect($totalInNOut)->map(function ($lines, $lk) use (&$wips) {
            collect($lines)->map(function ($pos, $pk) use (&$wips, $lk) {
                $wip = 0;
                if (isset($pos['In'])) {
                    $wip += $pos['In'];
                }
                if (isset($pos['Out'])) {
                    $wip -= $pos['Out'];
                }
                if (!isset($wips[$lk])) $wips[$lk] = [];
                $wips[$lk][$pk] = $wip;
            });
        });


        // dd($wips);
        // end of wip calculation

        $count_day = DB::table('daily_productions as dp')
            ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
            // ->join('hr_line as l', 'l.hr_line_id', 'pt.hr_line_id')
            ->whereBetween('pt.production_date', [$startOfTheMonth, $endOfTheMonth])
            ->whereBetween('dp.prod_date', [$startOfTheMonth, $endOfTheMonth])
            ->where('dp.mr_operation_type_id', 2)
            ->where('pt.hr_unit_id', $fields->unit_id)
            ->where('dp.prod_unit_id', $fields->unit_id)
            ->whereIn('pt.hr_line_id', $query->pluck('hr_line_id')->unique())
            ->whereIn('dp.stl_id', $query->pluck('stl_id')->unique())
            ->whereIn('dp.order_id', $query->pluck('order_id')->unique())
            ->whereIn('dp.po_id', $query->pluck('po_id')->unique())
            ->whereIn('dp.clr_id', $query->pluck('clr_id')->unique())
            // ->where('dp.po_id', 44475)
            ->where('dp.status', 'Out')
            // ->orderBy('l.hr_line_id', 'ASC')
            ->get();
        // dd($wips);
        $countDay = $count_day->groupBy(['hr_line_id', 'stl_id', 'order_id', 'po_id', 'clr_id']);
        $monthYear = Carbon::parse($fields->production_date)->format('Y-m');
        // $line_loading_plan = DB::table('line_loading_plan_edge')->where('unit_id', $fields->unit_id)->where('plan_month_year', $monthYear)->whereIn('line_id', $query->pluck('hr_line_id')->unique())->get();

        $line_loading_plan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id", "p.line", "p.order_no", "p.style_no", "p.po_no", "p.color_name", "p.manpower", "p.plan_eff", "p.cm", "t.plan_date", "t.plan_target")
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields->unit_id)
                                ->where("p.plan_month_year", $monthYear)
                                ->where('t.plan_date', $fields->production_date)
                                ->whereIn("p.line_id", $query->pluck('hr_line_id')->unique())
                                ->get();

        $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
        $line_loading_plan_l_s = $line_loading_plan->groupBy(['line_id', 'style_no']);

        // dd($line_loading_plan_l_s);
        $buyers = buyer_by_id();
        $color = material_color_by_id();

        $stlWisePlanCm = $line_loading_plan->groupBy('style_no')->map(function ($q) {
            return $q->first()->cm;
        });

        // dump($query->pluck('stl_no')->unique()->toArray());

        $line_target_data = $query->groupBy(['group_key', 'order_id', 'po_id']);

        $expData = [];

        $totalPlanManPower = [];
        $totalPlanTarget = [];
        $totalPlanSah = [];
        $totalPlanManHrs = [];



        $line_target_data = collect($line_target_data)->map(function ($q) use (&$totalPlanManPower, &$totalPlanTarget, &$totalPlanSah, &$totalPlanManHrs, $buyers, $color, $countDay, $line_loading_plan_l_s, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $avg_production_smv, &$expData, $lineNDateWiseSMVs, $requestDate, $stlWisePlanCm) {
            $style_wise_item = $q->groupBy('stl_id');
            $q = collect($q)->map(function ($a) use (&$totalPlanManPower, &$totalPlanTarget, &$totalPlanSah, &$totalPlanManHrs, $buyers, $color, $countDay, $line_loading_plan_l_s, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $style_wise_item, $avg_production_smv, &$expData, $lineNDateWiseSMVs, $requestDate, $stlWisePlanCm) {
                    $as = 0;
                $a = collect($a)->map(function ($r) use (&$totalPlanManPower, &$totalPlanTarget, &$totalPlanSah, &$totalPlanManHrs, $buyers, $color, $countDay, $line_loading_plan_l_s, $line_loading_plan_l_p, $line_loading_plan_l_o, $cpm, $wips, $style_wise_item, $avg_production_smv, &$expData, $as, $lineNDateWiseSMVs, $requestDate, $stlWisePlanCm) {
                    $d = collect($r[0])->except(['d_p_status', 'd_p_prod_qty']);
                    $d['wip'] = (!empty($wips[$d['hr_line_id']]) && !empty($wips[$d['hr_line_id']][$d['po_id']])) 
                                ? $wips[$d['hr_line_id']][$d['po_id']] 
                                : 0;
                    // if ($d['po_id'] == 21976) dd($d['wip']);
                    // dd($d['po_id'], $d['hr_line_id'], $wips[$d['hr_line_id']][$d['po_id']]);
                    $status_wise_out_qty = $r->groupBy('d_p_status');
                    $d['buyer'] = isset($r[0]->mr_buyer_b_id) ? $buyers[$r[0]->mr_buyer_b_id]->b_shortname : null;
                    $d['color_name'] = isset($r[0]->clr_id) ? $color[$r[0]->clr_id]->clr_name : null;
                    $d['man_hrs'] = isset($r[0]->man_hrs) ? unserialize($r[0]->man_hrs) : null;
                    $d['total_man_power'] = $r[0]->mo + $r[0]->helper + $r[0]->iron_man;
                    $calcResMin = collect($d['man_hrs'])->sum('calcResMin')??0;

                    if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                        $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ($d['total_man_hrs'] / $d['total_man_power']) : 0;
                    } else {
                        $d['day_working_hour'] = isset($d['total_man_power']) && $d['total_man_power'] > 0 ? ((collect($d['man_hrs'])->sum('calcResMin') / $d['total_man_power']) / 60) : 0;
                    }
                    $d['day_working_hour_centicimal'] = $d['day_working_hour'];
                    $expData[$r[0]->hr_floor_id][$r[0]->hr_line_name] = $d['day_working_hour'];

                    // DECIMAL to SEXAGESIMAL
                    // $hour_data = explode(".", $d['day_working_hour']) ?? 0;
                    // $d['day_working_hour'] = $hour_data[0] . '.' . (int)ceil(($d['day_working_hour'] - $hour_data[0]) * 60);

                    $d['sewing_start_date'] = isset($r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date) ? $r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date : null;
                    // $d['sewing_end_date'] = isset($r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortBy('d_prod_date')->first()->d_prod_date) ? $r->where('mr_operation_type_id', 2)->where('d_p_status', 'Out')->sortByDesc('d_prod_date')->first()->d_prod_date : null;
                    // $diff = $d['sewing_end_date'] != null && $d['sewing_start_date'] != null ? strtotime($d['sewing_end_date']) - strtotime($d['sewing_start_date']) : null;
                    // $diff =$d['sewing_end_date'] != null && $d['sewing_start_date'] != null ? abs(round($diff / 86400)) + 1 : null;
                    $d['running_days'] = isset($countDay[$r[0]->hr_line_id][$r[0]->stl_id][$r[0]->order_id][$r[0]->po_id][$r[0]->clr_id]) ? $countDay[$r[0]->hr_line_id][$r[0]->stl_id][$r[0]->order_id][$r[0]->po_id][$r[0]->clr_id]->count() : null;
                    $d['out_d_p_prod_qty'] = isset($status_wise_out_qty['Out']) ? $status_wise_out_qty['Out']->sum('d_p_prod_qty') : null;
                    $d['in_d_p_prod_qty'] = isset($status_wise_out_qty['In']) ? $status_wise_out_qty['In']->sum('d_p_prod_qty') : null;

                    // $as +=1;
                    // if($d['order_code'] == '24H1LEV379'){
                    //     dd([ $d, $d['out_d_p_prod_qty'] ]);
                    // }
                    // $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((($d['out_d_p_prod_qty'] * $r[0]->stl_smv) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                    // if ($d['hr_line_name'] == '1') {
                    //     dump("out: " . $d['out_d_p_prod_qty']);
                    //     dump("production_smv: " . $r[0]->production_smv);
                    //     dd("calc mins: " . collect($d['total_man_hrs']));
                    //     // dd($calcResMin, $d['total_man_hrs']);
                    // }
                    // $style_wise_item = $r->groupBy('stl_id');
                    // dd(collect($style_wise_item)->first());
                    $production_smv = 0;
                    $count = 0;
                    foreach (collect($style_wise_item)->first() as $s_item) {
                        // dump($s_item);
                        foreach ($s_item as $item) {
                            // dump($item->first());
                            if (!is_null($lineNDateWiseSMVs)) {
                                if (isset($lineNDateWiseSMVs[$item->first()->stl_id.'-'.$item->first()->hr_line_id])) { // check stl and line grp key exist
                                    if (isset($lineNDateWiseSMVs[$item->first()->stl_id.'-'.$item->first()->hr_line_id][$requestDate])) { // check specific date exists
                                        $production_smv += $lineNDateWiseSMVs[$item->first()->stl_id.'-'.$item->first()->hr_line_id][$requestDate]->smv;
                                    }

                                    if (!isset($lineNDateWiseSMVs[$item->first()->stl_id.'-'.$item->first()->hr_line_id][$requestDate])) {// if not find specific date
                                        $closestDateSMVs = get_closest_previous_value($lineNDateWiseSMVs[$item->first()->stl_id.'-'.$item->first()->hr_line_id], $requestDate);
                                        $production_smv += $closestDateSMVs->smv; // go for closest previous date
                                    }
                                }

                                if (!isset($lineNDateWiseSMVs[$item->first()->stl_id.'-'.$item->first()->hr_line_id])) { // if not found then set fallback smv
                                    $production_smv += $item->first()->production_smv;
                                }
                            } else { // set fallback smv
                                $production_smv += $item->first()->production_smv;
                            }
                            // $production_smv += $item->first()->production_smv;
                            $count++;
                        }
                        // $production_smv += $s_item[0]->production_smv;
                    }
                    $d['avg_production_smv'] = $production_smv / $count ?? 0;

                    // if ($d['hr_line_name'] == '1') {
                    //     dd($d['avg_production_smv']);
                    // }

                    if($calcResMin == 0 && $d['total_man_hrs'] > 0){
                        $d['efficiency_percentage'] = ((((float)$d['out_d_p_prod_qty'] * (float)$avg_production_smv[$d['hr_line_name']]) / 60) / (float)$d['total_man_hrs']) * 100??0;
                    } else {
                        $d['efficiency_percentage'] = (collect($d['man_hrs'])->sum('calcResMin') / 60) != 0 ? ((((float)$d['out_d_p_prod_qty'] * (float)$avg_production_smv[$d['hr_line_name']]) / 60) / (collect($d['man_hrs'])->sum('calcResMin') / 60)) * 100 : 0;
                    }
                    // dd($cpm);

                    // $d['cpm'] = $cpm;
                    // $d['line_cost_as_per_cpm'] = number_format(($d['total_man_hrs'] ?? 0) * 60 * $cpm, 2, '.', '');

                    // dd($d);
                    $d['plan_cm'] = 0;
                    if ($d['plan_cm'] == 0 && isset($stlWisePlanCm[$d['stl_no']])) {
                        $d['plan_cm'] = (float) $stlWisePlanCm[$d['stl_no']];
                    }

                    // $d['line_earn_as_per_plan_cm'] = round((float) $d['out_d_p_prod_qty'] * $d['plan_cm'], 2);
                    // dd($d);
                    // $d['line_cost_as_per_cpm'] =  ($r[0]->production_smv != 0 && $r[0]->production_smv != null && $r[0]->production_smv != '') ? (($r[0]->cm / $r[0]->production_smv) * (collect($d['man_hrs'])->sum('calcResMin') / 60) * 60) : 0;
                    if (isset($r[0]->po_id) && $r[0]->po_id != '') {
                        $line_loading_plan_data = $line_loading_plan_l_p[$r[0]->hr_line_id][$r[0]->po_no] ?? null;
                        if ($line_loading_plan_data == null) {
                            $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                        }
                    } else {
                        $line_loading_plan_data = $line_loading_plan_l_o[$r[0]->hr_line_id][$r[0]->order_code] ?? null;
                    }
                    // dump('--');
                    // dd($line_loading_plan_l_s[$r[0]->hr_line_id][$r[0]->stl_no]->sum('plan_target')??0, $r, $d);
                    // dd($d['production_smv'] ?? 0 * $d['plan_target']??0);
                    // dd($d);
                    /*$d['plan_target'] = (!empty($line_loading_plan_l_s[$r[0]->hr_line_id]) && !empty($line_loading_plan_l_s[$r[0]->hr_line_id][$r[0]->stl_no])) 
                                            ? $line_loading_plan_l_s[$r[0]->hr_line_id][$r[0]->stl_no]->sum('plan_target')
                                            : 0;*/

                    if (!isset($totalPlanTarget[$d['hr_line_id']])) {
                        $totalPlanTarget[$d['hr_line_id']] = [];
                    }
                    if (!isset($totalPlanTarget[$d['hr_line_id']][$r[0]->stl_no])) {
                        $totalPlanTarget[$d['hr_line_id']][$r[0]->stl_no] = $d['plan_target'];
                    }

                    $d['plan_sah_star'] = 0;
                    // dd($d);
                    $_x = ((float)$d['production_smv'] * $d['plan_target']);
                    if (!isset($totalPlanSah[$d['hr_line_id']])) {
                        $totalPlanSah[$d['hr_line_id']] = [];
                    }
                    if (!isset($totalPlanSah[$d['hr_line_id']][$r[0]->stl_no])) {
                        $totalPlanSah[$d['hr_line_id']][$r[0]->stl_no] = $_x;
                    }
                    // $totalPlanSah[$d['hr_line_id']][$r[0]->stl_no] = $_x;
                    // dd($_x, $_x/60);
                    if ($_x > 0) {
                        $d['plan_sah_star'] = $_x / 60;
                    }
                    // dd($d['plan_sah_star']);
                    // dd((float)$d['production_smv'], (int)$d['plan_target'], ((float)$d['production_smv'] ?? 0 * (int)$d['plan_target']), $d['plan_sah_star']);
                    $d['plan_man_hrs'] = $d['number_worker'] * $d['hour'];

                    if (!isset($totalPlanManPower[$d['hr_line_id']])) {
                        $totalPlanManPower[$d['hr_line_id']] = $d['number_worker'];
                    }

                    if (!isset($totalPlanManHrs[$d['hr_line_id']])) {
                        $totalPlanManHrs[$d['hr_line_id']] = $d['plan_man_hrs'];
                    }

                    $d['plan_efficiency_star'] = 0;
                    if ($d['plan_man_hrs'] > 0) {
                        $d['plan_efficiency_star'] = round(($d['plan_sah_star'] / $d['plan_man_hrs']) * 100, 2);
                    }
                    // $d['plan_efficiency_star'] = $d['plan_sah_star'] / ($d['number_worker'] ?? 0 * $d['hour'] ?? 0);
                    $d['plan_target_efficiency'] = isset($line_loading_plan_data) ? $line_loading_plan_data->first()->plan_eff : null;

                    return $d;
                })->values();
                return $a;
            })->values();
            return $q;
        })->values();


        $orderdata = collect($line_target_data)->toArray();
        $arraymarageData  =  array_merge(...array_map('array_values',array_merge(...array_map('array_values', $orderdata))));
        $line_target_data = $line_target_data->map(function ($a) use($arraymarageData, $lineNDateWiseSMVs, $requestDate, $stlWisePlanCm, $cpm) {
            return $a->map(function ($b) use($arraymarageData, $lineNDateWiseSMVs, $requestDate, $stlWisePlanCm, $cpm) {

                return $b->map(function ($c) use ($b, $arraymarageData, $lineNDateWiseSMVs, $requestDate, $stlWisePlanCm, $cpm) {
                    if (!is_null($lineNDateWiseSMVs)) {
                        if (isset($lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']])) {
                            if (isset($lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']][$requestDate])) {
                                $c['stl_no'] .= ' - <span style="color: crimson">' . Str::upper($lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']][$requestDate]->category ?? '') . '</span>';
                                $c['production_smv'] = $lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']][$requestDate]->smv;
                            }

                            if (!isset($lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']][$requestDate])) {
                                $c['stl_no'] .= ' - <span style="color: crimson">' . Str::upper($lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']]->values()->first()->category ?? '') . '</span>';
                                $closestDateSMV = get_closest_previous_value($lineNDateWiseSMVs[$c['stl_id'].'-'.$c['hr_line_id']], $requestDate);
                                $c['production_smv'] = $closestDateSMV->smv;
                            }
                        }
                    }

                    $orderdata = collect($arraymarageData)
                    // ->where('hr_line_id','343')
                    ->where('hr_line_id',$c['hr_line_id'])
                    // ->where('order_code',$c['order_code'])
                    // ->where('order_code','2520SAM013')
                    ->where('out_d_p_prod_qty','!=','')->sortBy('out_d_p_prod_qty')->toArray();
                    //  echo "<pre>";
                    // print_r($orderdata);
                    // exit();
                    $singlItems = 0;
                    if(!empty(count($orderdata) > 0 )){
                        $total_man_hrs  =  collect($orderdata)->first()['total_man_hrs'];
                        $total_out_d_p_prod_qty = collect($orderdata)->sum('out_d_p_prod_qty');
                        if($total_out_d_p_prod_qty > 0){
                            $singlItems = $total_man_hrs/ $total_out_d_p_prod_qty;
                        }else{
                            $singlItems = 0;
                        }
                        $timeCal = 0;
                        $totalItels = (count($orderdata));
                        $sl = 1;
                        foreach ($orderdata as $name => $value) {
                            if($totalItels == $sl){
                                   $orderdata[$name]['manhrs'] = $total_man_hrs-$timeCal;
                                //    echo "<pre>";
                                // print_r([$total_out_d_p_prod_qty,$total_man_hrs, $totalItels, $sl,'last',$orderdata[$name]['manhrs'],$value['out_d_p_prod_qty'],$total_man_hrs,$timeCal, $orderdata[$name]]);
                                   $sl += 1;
                            }else{

                                $man_hrs = intval($singlItems * $value['out_d_p_prod_qty']);
                                $timeCal += $man_hrs;
                                $orderdata[$name]['manhrs'] = $man_hrs;
                                // echo "<pre>";
                            // print_r([$total_out_d_p_prod_qty, $total_man_hrs, $totalItels, $sl,'f',$orderdata[$name]['manhrs'],$value['out_d_p_prod_qty'], $singlItems,$timeCal,$orderdata[$name]]);
                                $sl += 1;

                            }
                        }

                        // array_merge_recursive($orderdata);
                        $c['single_item_man_hrs'] = collect($orderdata)
                        ->where('hr_line_id',$c['hr_line_id'])
                        ->where('order_code',$c['order_code'])
                        ->where('po_id',$c['po_id'])->first()['manhrs'] ?? 0;
                        // dd([$orderdata]);

                    // exit();

                    } else {
                        $c['single_item_man_hrs'] = 0;
                    }

                    // $_x = $c['production_smv'] ?? 0 * $c['plan_target']??0;
                    // $c['plan_sah_star'] = $_x > 0 ? $_x / 60 : 0;

                    // $_y = $c['number_worker'] ?? 0 * $c['hour'] ?? 0;
                    // $c['plan_target_efficiency_star'] = ($c['plan_sah_star'] / $_y) * 100;

                    // dd($c);

                    // Cost Calculation
                    // $c['cm'] = $c['cm']??0;
                    $c['cpm'] = $cpm;

                    // $c['line_cost_as_per_cpm'] = (float) $c['single_item_man_hrs'] * $c['cpm'] * 60;

                    // Earn Calculation
                    // dd($c);

                    // $c['profit_loss'] = round($c['plan_cm'] - $c['line_cost_as_per_cpm'], 2);

                    // dump($c);

                    // dd($c['cpm']);

                    // $c['profit_loss_bg'] = $c['profit_loss'] < 0.0 ? '#ef4f4f' : '#c9f0da';

                    // echo "<pre>";
                    // print_r($c['single_item_man_hrs']);
                    return $c;
                });
            });
        });


        $grandPlanTarget = collect($totalPlanTarget)->map(function ($q) {
            return array_sum($q);
        
        })->sum(); 
        $grandPlanSah = collect($totalPlanSah)->map(function ($q) {
            return array_sum($q);
        
        })->sum() / 60; 
        $grandPlanManHrs = array_sum($totalPlanManHrs);
        $grandPlanManPower = array_sum($totalPlanManPower);
        $grandPlanEfficiency = $grandPlanManHrs > 0 ? ($grandPlanSah / $grandPlanManHrs) * 100 : 0;

        // dd($totalPlanTarget);
        // dd($line_target_data);
        // exit();
        $data['summary'] = [
            'number_worker' => $grandPlanManPower,
            'plan_target' => $grandPlanTarget,
            'plan_sah' => round($grandPlanSah, 2),
            'plan_man_hrs' => $grandPlanManHrs,
            'plan_efficiency' => round($grandPlanEfficiency, 2)
        ];
        $data['value'] = $line_target_data;
        $data['unit_name'] = isset($fields->unit_id) ? unit_by_id()[$fields->unit_id]['hr_unit_short_name'] : null;
        $data['production_date'] = $fields->production_date;
        return $data;
    }

    private function _line_target_data_new($fields)
    {
        $smvJsonKeys = [1 => '$.mbm', 2 => '$.ceil', 3 => '$.aql'];
        $smvProdCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_production_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvProdCaseSql = "CASE d.prod_unit_id $smvProdCase";
        $smvStlCase = collect($smvJsonKeys)->map(function ($key, $unit) {
            return "WHEN $unit THEN COALESCE(CAST(JSON_UNQUOTE(JSON_EXTRACT(s.unit_wise_stl_smv, '$key')) AS DECIMAL(10,2)), 0)";
        })->implode(' ') . ' ELSE 0 END';
        $smvStlCaseSql = "CASE d.prod_unit_id $smvStlCase";
        
        $productionData = DB::table('pt_sewing_daily_line_targets as a')
            ->leftJoin('daily_productions as d', 'd.pt_daily_line_target_id', '=', 'a.id')
            ->leftJoin('mr_style as s', 's.stl_id', '=', 'd.stl_id')
            ->leftJoin('mr_buyer as b', 'b.b_id', 's.mr_buyer_b_id')
            ->leftJoin('hr_line as l', 'a.hr_line_id', 'l.hr_line_id')
            ->leftJoin('hr_floor as f', 'a.hr_floor_id', 'f.hr_floor_id')
            // ->leftJoin('mr_stl_bom_other_costing as boc', 'boc.mr_style_stl_id', 's.stl_id')
            ->leftJoin('mr_order_bom_other_costing as bc', 'bc.mr_order_entry_order_id', 'd.order_id')
            ->leftJoin('mr_product_type as t', 's.prd_type_id', 't.prd_type_id')
            ->select(
                DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id, d.status) as lps_key"),
                DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id) as lp_key"),
                'a.id', // pt_id
                'd.prod_unit_id as hr_unit_id',
                'f.serial as floor_serial',
                'f.hr_floor_id',
                'f.hr_floor_name',
                'a.hr_line_id',
                'l.serial as line_serial',
                'l.hr_line_name',
                'b.b_id as mr_buyer_b_id',
                'b.b_shortname as buyer',
                'bc.agent_fob',
                't.prd_type_name',
                'a.hr_unit_id as prod_unit_id', 
                'a.production_date',
                'd.stl_id',
                'd.e_stl_no as stl_no',
                'd.order_id',
                'd.e_order_code as order_code',
                'd.e_po_no as po_no',
                'd.clr_id',
                'd.e_clr_name as color_name',
                'd.po_id',
                'd.mr_operation_type_id',
                // 'bc.cm',
                DB::raw("COALESCE(bc.cm, 0) as cm"),
                'd.status',
                'd.id as dp_id',
                'a.total_man_hrs', 'a.number_worker', 'a.hour as plan_hour',
                DB::raw("SUM(CASE WHEN d.status = 'In' THEN d.prod_qty ELSE 0 END) as in_d_p_prod_qty"),
                DB::raw("SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) as total_prod_qty"),
                DB::raw("SUM(d.reject_qty) as total_reject"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as production_smv"),
                DB::raw("ROUND(AVG($smvStlCaseSql), 2) as stl_smv"),
                // DB::raw("CASE WHEN d.prod_qty > 0 THEN (SUM(d.prod_qty) * AVG($smvProdCaseSql)) / 60 ELSE 0 END as sah"),
                DB::raw("ROUND(CASE 
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0 
                        THEN 
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvProdCaseSql) ELSE 0 END) 
                            / 60 
                        ELSE 0 
                    END, 2) as sah"),
                    DB::raw("ROUND(CASE 
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0 
                        THEN 
                            SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty * ($smvStlCaseSql) ELSE 0 END) 
                            / 60 
                        ELSE 0 
                    END, 2) as costing_sah"),
                "a.mo",
                "a.helper",
                "a.iron_man",
                DB::raw('(a.number_worker - (a.mo+a.helper+a.iron_man)) as plan_vs_present_manpower'),
                DB::raw('(a.mo+a.helper+a.iron_man) as total_man_power'),
                DB::raw("ROUND(a.total_man_hrs / NULLIF(a.mo+a.helper+a.iron_man, 0), 2) as avg_w_h"),
                // DB::raw("((SUM(d.prod_qty) * ($smvProdCaseSql)) / 60) / NULLIF(a.total_man_hrs, 0) * 100 as efficiency")
                DB::raw('(a.plan_target) as plan_target'),
                DB::raw("ROUND(a.number_worker * COALESCE(a.hour, 0), 2) as plan_man_w_h"),
                // DB::raw("((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG($smvProdCaseSql), 2) as plan_smv"),
                // DB::raw("((plan_target*AVG($smvProdCaseSql))/60) as plan_sah"),
                // DB::raw("AVG((plan_target*($smvProdCaseSql))/60) as plan_sah"),
                DB::raw("ROUND(AVG(CASE WHEN $smvProdCaseSql > 0 THEN (a.plan_target * ($smvProdCaseSql)) / 60 ELSE NULL END), 2) as plan_sah"),
                DB::raw("ROUND((AVG(CASE 
                        WHEN $smvProdCaseSql > 0 
                        THEN (a.plan_target * ($smvProdCaseSql)) / 60 
                        ELSE NULL 
                    END) / NULLIF(a.number_worker * COALESCE(a.hour, 0), 0)
                ) * 100, 2) as plan_efficiency"),

                DB::raw("ROUND((CASE 
                        WHEN SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) > 0 
                        THEN SUM(CASE 
                            WHEN d.status = 'Out' 
                            THEN d.prod_qty * ($smvProdCaseSql) 
                            ELSE 0 
                        END) / 60 
                        ELSE 0 
                    END / NULLIF(a.total_man_hrs, 0)
                ) * 100, 2) as achieved_efficiency"),
                DB::raw("ROUND(SUM(CASE WHEN d.status = 'Out' THEN d.prod_qty ELSE 0 END) * bc.cm, 2) as line_earn_as_per_cm"),
                DB::raw("CONCAT_WS('-', l.hr_line_id, d.po_id) as grp_key")
            )
            ->where('a.opr_id', Line::OPR_SEWING)
            // ->where('d.status', 'Out')
            ->where('a.production_date', $fields->production_date)
            ->where('a.hr_unit_id', $fields->unit_id)
            // ->where('a.production_date', $endDate)
            // ->where('a.hr_line_id', 233) // A02
            // ->where('l.hr_line_name', '1')
            // ->whereIn('a.hr_unit_id', [2])
            ->where('a.hour', '>', 0)
            ->whereNotIn('a.hr_line_id', [406, 644, 645, 646])

            // ->whereIn('a.hr_line_id', [453
            // // , 457, 460, 465
            // ])
            ->where('d.prod_qty', '>', 0)
            // ->where('d.po_id', 43190)
            ->groupBy('a.id', 'a.hr_unit_id', 'a.production_date', 'a.total_man_hrs', 'a.number_worker', 'd.id')
            ->orderBy("f.serial", "ASC")
            ->orderBy("l.serial", "ASC")
            ->get();
            // dd($productionData);
        // dd(collect($productionData)->sum('total_prod_qty'),collect($productionData)->where('status', 'Out')->pluck('total_prod_qty', 'dp_id'));
        $grpKeys = $productionData->pluck('grp_key')->toArray();

        $productionByLine = $productionData->groupBy("hr_line_id")->map(function ($item) {
            return $item->sum('total_prod_qty');
        });//->sum('total_prod_qty');

        $cpm = DB::table("mbm_ie.ie_unit_cpm")
            ->select("cpm")
            ->where('year_month', Carbon::parse($fields->production_date)->format('Y-m'))
            ->where("unit_id", $fields->unit_id)->first();

        $cpm = !is_null($cpm) ? (float) $cpm->cpm : 0;

        $lineWisePOQty = DB::table('daily_productions as d')
            ->join('pt_sewing_daily_line_targets as a', 'a.id', '=', 'd.pt_daily_line_target_id')
            ->select(
                'a.hr_line_id',
                'd.po_id',
                'd.status',
                DB::raw("GROUP_CONCAT(DISTINCT d.id SEPARATOR ', ') as dp_ids"),
                DB::raw("MIN(d.prod_date) as sewing_start_date"),
                DB::raw("COUNT(*) as running_days"),
                DB::raw('SUM(d.prod_qty) as total_qty'),
                DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id, d.status) as grp_k")
            )
            ->where('d.prod_unit_id', $fields->unit_id)
            ->whereIn(DB::raw("CONCAT_WS('-', a.hr_line_id, d.po_id)"), $grpKeys)
            ->where('d.prod_date', '<=',$fields->production_date)
            ->groupBy('a.hr_line_id', 'd.po_id', 'd.status')
            ->orderBy('a.hr_line_id')
            ->orderBy('d.po_id')
            ->get()
            ->keyBy('grp_k');

        // introduce smv check from ie smv database
        $styleIds = null_clean_array($productionData->pluck('stl_id')->unique()->toArray());

        $lineNDateWiseSMVs = null;
        // Finding line wise style production smv
        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select("s.stl_id", "s.category", "s.smv", "o.date", "o.line_id", DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key"))
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->whereIn("s.stl_id", $styleIds)
            ->where("o.date", "<=", $fields->production_date)
            ->where("s.unit_id", $fields->unit_id)
            ->get()->groupBy("grp_key")->map(function ($item) {
                return $item->keyBy('date');
            });

        // dd($lineNDateWiseSMVs);

        $lineIds = DB::table("hr_line")
            ->select('hr_line_id')
            ->where('hr_line_unit_id', $fields->unit_id)
            ->where('opr_id', LINE::OPR_SEWING)
            ->get()->pluck('hr_line_id')->toArray();
        // introducing plan 
        $line_loading_plan = DB::table("line_loading_plan_edge as p")
                                ->select("p.line_id",
                                                "p.line", 
                                                // "p.order_no", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.order_no SEPARATOR ', ') as orders"),
                                                // "p.style_no", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.style_no SEPARATOR ', ') as styles"),
                                                // "p.po_no", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.po_no SEPARATOR ', ') as pos"),
                                                // "p.color_name", 
                                                DB::raw("GROUP_CONCAT(DISTINCT p.color_name SEPARATOR ', ') as colors"),
                                                // DB::raw("AVG(p.manpower) as manpower"), 
                                                DB::raw("AVG(p.plan_eff) as plan_eff"), 
                                                // DB::raw("AVG(p.cm) as cm"), 
                                                "t.plan_date",
                                                DB::raw("SUM(t.plan_target) as plan_target")
                                                )
                                ->leftJoin("line_loading_target_edge as t", "t.line_loading_id", "p.id")
                                ->where("p.unit_id", $fields->unit_id)
                                ->where("p.plan_month_year", Carbon::parse($fields->production_date)->format('Y-m'))
                                ->where('t.plan_date', $fields->production_date)
                                ->whereIn("p.line_id", $lineIds)
                                ->groupBy('line_id')
                                ->get()->keyBy('line_id');



        // $line_loading_plan_l_p = $line_loading_plan->groupBy(['line_id', 'po_no']);
        // $line_loading_plan_l_o = $line_loading_plan->groupBy(['line_id', 'order_no']);
        // $line_loading_plan_l_s = $line_loading_plan->groupBy(['line_id', 'style_no']);
        $costingSah = [];
        $lineSah = [];
        $lineManHrs = [];

        $todaysLineInput = [];
        $productionData->where('status', 'In')->map(function ($item) use (&$todaysLineInput) {
            $key = $item->hr_line_id . '-' . $item->po_id . '-' . $item->status;
            $todaysLineInput[$key] = $item-> in_d_p_prod_qty;
        });
        // dd($todaysLineInput);

        $poIds = null_clean_array($productionData->pluck('po_id')->unique()->toArray());

        $prevData = $this->_sewingWips($fields, $line_loading_plan);

        $productionData = $productionData->where('status', 'Out')->map(function ($item) use ($todaysLineInput, $fields, $lineNDateWiseSMVs, $productionByLine, $cpm, $lineWisePOQty, $line_loading_plan, &$lineSah, &$lineManHrs, &$costingSah) {
            $item->_serial = 1;
            $item->floor_serial = (int)$item->floor_serial;
            $item->line_serial = (int)$item->line_serial;

            if (!isset($lineManHrs[$item->hr_line_id])) {
                $lineManHrs[$item->hr_line_id] = $item->total_man_hrs;
            }

            $item->cm = (float)$item->cm;
            $item->cpm = $cpm;
            $item->single_item_man_hrs = $item->total_prod_qty > 0 ? ($item->total_man_hrs / $productionByLine[$item->hr_line_id]) * $item->total_prod_qty : 0;
            $item->line_cost_as_per_cm = round($item->single_item_man_hrs * $cpm * 60, 2);
            $item->line_earn_as_per_cm = round($item->line_earn_as_per_cm, 2);

            $item->profit_loss = round($item->line_earn_as_per_cm - $item->line_cost_as_per_cm, 2);

            $inKey = $item->hr_line_id . '-' . $item->po_id . '-In';
            $outKey = $item->hr_line_id . '-' . $item->po_id . '-Out';

            $item->sewing_start_date = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->sewing_start_date : '-';
            $item->running_days = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->running_days : '-';

            $item->input = isset($lineWisePOQty[$inKey]) ? $lineWisePOQty[$inKey]->total_qty : 0;
            $item->output = isset($lineWisePOQty[$outKey]) ? $lineWisePOQty[$outKey]->total_qty : 0;
            $item->wip = $item->input - ($item->output + $item->total_reject);

            $item->in_d_p_prod_qty = !empty($todaysLineInput[$item->hr_line_id.'-'.$item->po_id.'-In']) ? $todaysLineInput[$item->hr_line_id.'-'.$item->po_id.'-In'] : 0;
            $item->out_d_p_prod_qty = $item->total_prod_qty;
            // $item->efficiency_percentage = $item->achieved_efficiency;

            $item->hour = $item->plan_hour;
            $item->day_working_hour = $item->total_man_power > 0 ? $item->total_man_hrs / $item->total_man_power : 0;
            $item->day_working_hour_centicimal = $item->day_working_hour;

            $item->d_prod_date = $item->production_date;

            // Plan
            $item->plan_target_efficiency = isset($line_loading_plan[$item->hr_line_id]) ? round($line_loading_plan[$item->hr_line_id]->plan_eff, 2) : 0;
            $item->plan_sah = $item->plan_target_efficiency > 0 ? round(($item->plan_target_efficiency / 100) * ($item->number_worker * $item->hour), 2) : 0;

            if (!isset($costingSah[$item->hr_line_id] )) {
                $costingSah[$item->hr_line_id]  = 0;
            }

            $costingSah[$item->hr_line_id] += ($item->stl_smv * $item->total_prod_qty) > 0 ? ($item->stl_smv * $item->total_prod_qty) / 60 : 0;


            $initialProductionSMV = $item->production_smv;

            if (!is_null($lineNDateWiseSMVs)) {
                if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id])) {
                    if (isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                        $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date]->smv;
                    }

                    if (!isset($lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id][$fields->production_date])) {
                        $item->production_smv = $lineNDateWiseSMVs[$item->stl_id.'-'.$item->hr_line_id]->values()->first()->smv;
                    }
                }
            }

            if ($initialProductionSMV !== $item->production_smv) {
                // calculate sah
                $item->sah = ($item->total_prod_qty * $item->production_smv) / 60;
            }

            if (!isset($lineSah[$item->hr_line_id])) {
                $lineSah[$item->hr_line_id] = 0;
            }
            $lineSah[$item->hr_line_id] += $item->sah;

            // calculate efficiency
            $item->efficiency_percentage = $item->single_item_man_hrs > 0 ? round(($item->sah / $item->single_item_man_hrs) * 100, 2) : 0;
            
            return $item;
        })->map(function ($item) use ($lineSah, $lineManHrs, $costingSah) {
            $item->line_achieve_efficiency = $lineManHrs[$item->hr_line_id] > 0 ? round(($lineSah[$item->hr_line_id] / $lineManHrs[$item->hr_line_id]) * 100, 2) : 0;
            $item->costing_sah = round($costingSah[$item->hr_line_id], 2);

            return collect($item)->toArray();
        })->sortBy(function ($item) {
            return $item['line_serial'];
        })
        ->groupBy('line_serial');

        $unitName = '-';
        switch ($fields->unit_id) {
            case '1': 
                $unitName = 'MBM';
                break;
            case '2': 
                $unitName = 'CEIL';
                break;
            case '3': 
                $unitName = 'AQL';
                break;
        }

        // Summary calculation
        $totalNumberWorker = $productionData->map(function ($item) {
            return $item->avg('number_worker');
        })->sum();
        $totalPlanTarget = $productionData->map(function ($item) {
            return $item->avg('plan_target');
        })->sum();
        $totalPlanSah = $productionData->map(function ($item) {
            return $item->avg('plan_sah');
        })->sum();
        $totalPlanManHrs = $productionData->map(function ($item) {
            return $item->avg('plan_man_w_h');
        })->sum();
        $totalAchieveSah = $productionData->map(function ($item) {
            return $item->sum('sah');
        })->sum();
        $totalProduction = $productionData->map(function ($item) {
            return $item->sum('total_prod_qty');
        })->sum();
        $totalCostingSah = $productionData->map(function ($item) {
            return $item->avg('costing_sah');
        })->sum();

        // $productionData = $productionData->map(function ($item, $key) use($prevData) {
        //     if (isset($prevData[$key])) {
        
        //         $prevData[$key]->map(function ($_item) use (&$item) {
        //             // dd($item);
        //             $keyByLp = $item->keyBy('lp_key');
        //             // dd($keyByLp);

        //             if (!isset($keyByLp[$_item['lp_key']])) {
        //                 $item[] = $_item;
        //             }
        //             if (isset($keyByLp[$_item['lp_key']])) {
        //                 $item[0]['total_reject'] = $keyByLp[$_item['lp_key']]['total_reject'];
        //                 $item[0]['wip'] = $keyByLp[$_item['lp_key']]['wip'];
        //             }
                    
        //         });
        //         return $item;
        //     } else {
        //         return $item;
        //     }
            
        // });

        // $productionData = $productionData->map(function ($item, $key) use ($prevData) {
        //     if (isset($prevData[$key])) {
        //         $keyByLp = $item->keyBy('lp_key');

        //         $prevData[$key]->each(function ($_item) use (&$item, $keyByLp) {
        //             $lp = $_item['lp_key'];

        //             if (!$keyByLp->has($lp)) {
        //                 $item->push($_item);
        //             } else {
        //                 $item = $item->transform(function ($row) use ($lp, $keyByLp) {
        //                     if ($row['lp_key'] === $lp) {
        //                         $row['total_reject'] = $keyByLp[$lp]['total_reject'];
        //                         $row['wip']          = $keyByLp[$lp]['wip'];
        //                     }
        //                     dd($row, $keyByLp[$lp]['total_reject'], $keyByLp[$lp]['wip']);
        //                     return $row;
        //                 });
        //             }
        //         });

        //         return $item;
        //     }

        //     return $item;
        // });

        // $productionData = $productionData->map(function ($item, $key) use ($prevData) {
        //     $item = collect($item); // Ensure it's a collection

        //     if (isset($prevData[$key])) {
        //         $keyByLp = $item->keyBy('lp_key');

        //         $prevData[$key]->each(function ($_item) use (&$item, $keyByLp) {
        //             $lp = $_item['lp_key'];

        //             if (!$keyByLp->has($lp)) {
        //                 $item->push($_item);
        //             } else {
        //                 $index = $item->search(fn ($i) => $i['lp_key'] === $lp);
        //                 if ($index !== false) {
        //                     $row = $item[$index];
        //                     $row['total_reject'] = $keyByLp[$lp]['total_reject'];
        //                     $row['wip']          = $keyByLp[$lp]['wip'];
        //                     $item[$index]        = $row; // replace updated row
        //                 }
        //             }
        //         });
        //     }

        //     return $item;
        // });

        // $productionData = $productionData->map(function ($item, $key) use ($prevData) {
        //     $item = collect($item); // ensure it's a collection

        //     if (isset($prevData[$key])) {
        //         $prevData[$key]->each(function ($_item) use (&$item) {
        //             $keyByLp = $item->keyBy('lp_key');
        //             $lpKey = $_item['lp_key'];

        //             if (!$keyByLp->has($lpKey)) {
        //                 $item->push($_item);
        //             } else {
        //                 // Find index of the matching element
        //                 $index = $item->search(fn ($row) => $row['lp_key'] === $lpKey);
        //                 if ($index !== false) {
        //                     $item->put($index, array_merge(
        //                         $item[$index],
        //                         [
        //                             'total_reject' => $keyByLp[$lpKey]['total_reject'],
        //                             'wip'          => $keyByLp[$lpKey]['wip'],
        //                         ]
        //                     ));
        //                 }
        //             }
        //         });
        //     }

        //     return $item->values(); // reindex
        // });

        // dd($prevData);
        // $productionData = $productionData->map(function ($item, $key) use ($prevData) {
        //     $current = collect($item)->keyBy('lp_key');
        //     $prev    = collect($prevData[$key] ?? [])->keyBy('lp_key');

        //     $data = $current->values()->first();
        //     // some attributes are not in $prev comes from wip record, need to stuffing those records
        //     $prev = $prev->map(function($item) use ($data) {
        //         $item['id'] = $data['id'];
        //         $item['mr_operation_type_id'] = $data['mr_operation_type_id'];
        //         $item['total_man_hrs'] = $data['total_man_hrs'];
        //         $item['number_worker'] = $data['number_worker'];
        //         $item['plan_hour'] = $data['plan_hour'];
        //         $item['in_d_p_prod_qty'] = 0;
        //         $item['total_prod_qty'] = $data['total_prod_qty'];
        //         $item['sah'] = $data['sah'];
        //         $item['costing_sah'] = $data['costing_sah'];
        //         $item['mo'] = $data['mo'];
        //         $item['helper'] = $data['helper'];
        //         $item['iron_man'] = $data['iron_man'];
        //         $item['plan_vs_present_manpower'] = $data['plan_vs_present_manpower'];
        //         $item['total_man_power'] = $data['total_man_power'];
        //         $item['avg_w_h'] = $data['avg_w_h'];
        //         $item['plan_target'] = $data['plan_target'];
        //         $item['plan_man_w_h'] = $data['plan_man_w_h'];
        //         $item['plan_smv'] = $data['plan_smv'];
        //         $item['plan_sah'] = $data['plan_sah'];
        //         $item['plan_efficiency'] = $data['plan_efficiency'];
        //         $item['achieved_efficiency'] = 0;
        //         $item['line_earn_as_per_cm'] = 0;
        //         $item['cpm'] = $data['cpm'];
        //         $item['single_item_man_hrs'] = 0;
        //         $item['line_cost_as_per_cm'] = 0;
        //         $item['profit_loss'] = 0;
        //         $item['sewing_start_date'] = 0;
        //         $item['running_days'] = 0;
        //         $item['input'] = 0;
        //         $item['output'] = 0;
        //         $item['out_d_p_prod_qty'] = 0;
        //         $item['hour'] = $data['hour'];
        //         $item['day_working_hour'] = $data['hour'];
        //         $item['day_working_hour_centicimal'] = $data['hour'];
        //         $item['d_prod_date'] = '';
        //         $item['plan_target_efficiency'] = $data['plan_target_efficiency'];
        //         $item['efficiency_percentage'] = $data['efficiency_percentage'];
        //         $item['line_achieve_efficiency'] = $data['line_achieve_efficiency'];

        //         return $item;
        //     });
        //     // dd($data, $prev);

        //     // Merge & update fields
        //     $merged = $prev->map(function ($p) use ($current) {
        //         return $current->has($p['lp_key'])
        //             ? array_merge($current[$p['lp_key']], [
        //                 'total_reject' => $p['total_reject'],
        //                 'wip'          => $p['wip']
        //             ])
        //             : $p;
        //     })->union($current);

        //     return $merged->values();
        // });

        // $allKeys = collect($productionData)->keys()->merge(collect($prevData)->keys())->unique();

        // $mergedProductionData = $allKeys->mapWithKeys(function ($key) use ($productionData, $prevData, $cpm) {
        //     $current = collect($productionData[$key] ?? [])->keyBy('lp_key');
        //     $prev    = collect($prevData[$key] ?? [])->keyBy('lp_key');

        //     // Pick a prototype row for filling attributes (from current if available, else first prev)
        //     $prototype = $current->first() ?? $prev->first() ?? [];

        //     // Stuff missing attributes into prev
        //     $prev = $prev->map(function ($item) use ($prototype, $cpm) {
        //         foreach ($prototype as $attr => $value) {
        //             if (!isset($item[$attr])) {
        //                 $item[$attr] = $value;
        //             }
        //         }
        //         // Force overwrite for some fields
        //         // $item['day_working_hour']     = 0;
        //         $item['cpm']                 = $cpm;
        //         if ($item['_serial'] == 2) { // AS THERE IS NOT PRODUCTION ON THE GIVEN DATE THE FOLLOWING ARE MARKED AS ZERO
        //             // dd($item['cm']);
        //             $item['cm']                  = (float)$item['cm'];
        //             $item['in_d_p_prod_qty']     = 0;
        //             $item['achieved_efficiency'] = 0;
        //             // $item['line_earn_as_per_cm'] = 0;
        //             // $item['profit_loss']         = 0;
        //             $item['input']               = 0;
        //             $item['output']              = 0;
        //             $item['out_d_p_prod_qty'] = 0;
        //             $item['line_cost_as_per_cm'] = 0;
        //             $item['line_earn_as_per_cm'] = 0;
        //             $item['profit_loss'] = 0;
        //         }
        //         return $item;
        //     });

        //     // Merge current and prev by lp_key
        //     $merged = $prev->map(function ($p) use ($current) {
        //         $p["cm"] = (float)$p["cm"];
        //         // dd((float)$p["cm"]);
        //         return $current->has($p['lp_key'])
        //             ? array_merge($current[$p['lp_key']], [
        //                 'total_reject' => $p['total_reject'] ?? 0,
        //                 'wip'          => $p['wip'] ?? 0,
        //                 'cm'           => (float)$p['cm'] ?? 0
        //             ])
        //             : $p; // Keep prev-only rows
        //     })->union($current); // Add current-only rows

        //     return [$key => $merged->values()];
        // });

        // $productionData = $mergedProductionData;


        $allKeys = $productionData->keys()->union($prevData->keys());
        $allKeys2 = $productionData->keys()
            ->merge($prevData->keys())
            ->unique()
            ->sort()
            ->values();
        // dd($productionData->keys(), $prevData->keys(), $allKeys, $allKeys2);

        $productionData = $allKeys2->mapWithKeys(function ($key) use ($productionData, $prevData, $line_loading_plan) {
            $current = collect($productionData->get($key, []))->keyBy('lp_key');
            $prev    = collect($prevData->get($key, []))->map(function ($item) use ($line_loading_plan) {
                if (isset($line_loading_plan[$item['hr_line_id']])) {
                    $item['plan_target'] = $line_loading_plan[$item['hr_line_id']]->plan_target;
                }
                return $item;
            })->keyBy('lp_key');

            // Pick a prototype row to stuff missing attributes
            $prototype = $current->first() ?? $prev->first() ?? [];

            // Stuff prev items with attributes that only exist on the current (or prototype/defaults)
            $prev = $prev->map(function ($item) use ($prototype) {
                // If you want to keep your explicit list, replace this with the long assignment block you had.
                // array_merge keeps prev's values, prototype fills the missing ones.
                $item = array_merge($prototype, $item);

                // And force the fields you always want to zero-out / override:
                $item['in_d_p_prod_qty']        = 0;
                $item['achieved_efficiency']    = 0;
                $item['line_earn_as_per_cm']    = 0;
                $item['single_item_man_hrs']    = 0;
                $item['line_cost_as_per_cm']    = 0;
                $item['profit_loss']            = 0;
                $item['sewing_start_date']      = 0;
                $item['running_days']           = 0;
                $item['input']                  = 0;
                $item['output']                 = 0;
                $item['out_d_p_prod_qty']       = 0;
                $item['d_prod_date']            = '';
                // ... add the rest of your enforced fields here if needed

                return $item;
            });

            // Merge by lp_key (take current, but override reject/wip from prev)
            $merged = $prev->map(function ($p) use ($current) {
                return $current->has($p['lp_key'])
                    ? array_merge($current[$p['lp_key']], [
                        'total_reject' => $p['total_reject'] ?? 0,
                        'wip'          => $p['wip'] ?? 0,
                    ])
                    : $p; // prev-only rows should stay
            })->union($current); // keep any extra current rows

            return [$key => $merged->values()];
        });

        return [
            'summary' => [
                'number_worker' => $totalNumberWorker,
                'plan_target_from_plan' => $line_loading_plan->sum('plan_target'),
                'plan_target' => $totalPlanTarget,
                'plan_sah' => round($totalPlanSah, 2),
                'costing_sah' => round($totalCostingSah, 2),
                'plan_man_hrs' => $totalPlanManHrs,
                // 'plan_efficiency' => round(($totalPlanSah / $totalPlanManHrs) * 100, 2),
                'plan_efficiency' => round($line_loading_plan->avg('plan_eff'), 2),
                // 'plan_efficiency_c' => round(($totalCostingSah / $totalPlanManHrs) * 100, 2),
                'stl_smv' => $totalProduction > 0 ? round(($totalCostingSah * 60) / $totalProduction, 2) : 0,
                'production_smv' => $totalProduction > 0 ? round(($totalAchieveSah * 60) / $totalProduction, 2): 0,
                // 'costing_sah' => $costingSah,
                // 'line_sah' => collect($lineSah)->toArray(),
                // 'line_man_hrs' => collect($lineManHrs)->toArray(),
            ],
            'value' => $productionData,
            'prev_value' => $prevData, // contains previous wip informations
            'unit_name' => $unitName,
            'unit_id' => $fields->unit_id,
            'production_date' => $fields->production_date,
        ];

        // dd($data);
    }

    public function styleLineDateWiseSmv(Request $request)
    {
        $lineNDateWiseSMVs = null;
        $unitKeyMap = [
            1 => 'mbm',
            2 => 'ceil',
            3 => 'aql'
        ];
        $unitKey = $unitKeyMap[$request->unit_id];

        $lineNDateWiseSMVs = DB::table("mbm_ie.ie_style_smv as s")
            ->select(
                "s.unit_id",
                "s.id as ie_style_smv_id",
                "o.id as ie_style_operation_id",
                DB::raw("'display' as mode"),
                DB::raw("false as croosable"),
                "s.stl_id",
                "stl.stl_no",
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(stl.unit_wise_stl_smv, '$.\"$unitKey\"')) as unit_wise_stl_smv"),
                DB::raw("JSON_UNQUOTE(JSON_EXTRACT(stl.unit_wise_production_smv, '$.\"$unitKey\"')) as unit_wise_production_smv"),
                "s.category",
                "s.smv",
                "o.date",
                "o.line_id",
                "l.hr_line_name",
                DB::raw("CONCAT_WS('-', s.stl_id, o.line_id) as grp_key")
            )
            ->leftJoin("mbm_ie.ie_style_operations as o", "o.ie_style_smv_id", "s.id")
            ->leftJoin("hr_line as l", "l.hr_line_id", "o.line_id")
            ->leftJoin("mr_style as stl", "stl.stl_id", "s.stl_id")
            ->where("s.stl_id", $request->stl_id)
            // ->where("o.date", "<=", $request->production_date)
            ->where("s.unit_id", $request->unit_id)
            ->where("o.line_id", $request->line_id)
            ->get();

        return response()->json($lineNDateWiseSMVs, 200);
    }

    public function saveStyleLineDateWiseSmv(Request $request)
    {
        DB::beginTransaction();
        try {
            if (is_null($request->ie_style_smv_id) && is_null($request->ie_style_operation_id)) {
                // find style combination and save
                $style = DB::table("mbm_ie.ie_style_smv")
                    ->select("id")
                    ->where("category", $request->category)
                    ->where("smv", $request->smv)
                    ->where('unit_id', $request->unit_id)
                    ->where('stl_id', $request->stl_id)
                    ->get()->first();

                $insertedData = null;

                if (is_null($style)) { // create
                    $styleId = DB::table("mbm_ie.ie_style_smv")->insertGetId([
                        'stl_id' => $request->stl_id,
                        'category' => $request->category,
                        'unit_id' => $request->unit_id,
                        'smv' => $request->smv
                    ]);

                    $insertedId = DB::table("mbm_ie.ie_style_operations")->insertGetId([
                        'ie_style_smv_id' => $styleId,
                        'line_id' => $request->line_id,
                        'date' => $request->date
                    ]);

                    $insertedData = DB::table("mbm_ie.ie_style_operations")
                        ->where('id', $insertedId)
                        ->first();
                }

                if (!is_null($style)) {
                    $insertedId = DB::table("mbm_ie.ie_style_operations")->insertGetId([
                        'ie_style_smv_id' => $style->id,
                        'line_id' => $request->line_id,
                        'date' => $request->date
                    ]);

                    $insertedData = DB::table("mbm_ie.ie_style_operations")
                        ->where('id', $insertedId)
                        ->first();
                }

                DB::commit();

                if ($insertedData) {
                    return response()->json(['message' => "SMV saved successfully!", 'status' => "success", "data" => [
                        "ie_style_smv_id" => $insertedData->ie_style_smv_id,
                        "ie_style_operation_id" => $insertedData->id
                    ]], 201);
                }
            }
            if (!is_null($request->ie_style_smv_id) && !is_null($request->ie_style_operation_id)) {
                // find style combination and save
                DB::table("mbm_ie.ie_style_smv")
                    ->where("id", $request->ie_style_smv_id)
                    ->update([
                        'category' => $request->category,
                        'smv' => $request->smv,
                    ]);

                DB::table("mbm_ie.ie_style_operations")
                    ->where("id", $request->ie_style_operation_id)
                    // ->where("ie_style_smv_id", $request->ie_style_smv_id)
                    ->update([
                        'date' => $request->date
                    ]);

                DB::commit();

                return response()->json(['message' => "SMV saved successfully!", 'status' => "success", "data" => [
                    "category" => $request->category,
                    "smv" => $request->smv,
                    "date" => $request->date
                ]], 200);
            }

        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => "error"], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response|array
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $dataValue = [
                'man_hrs' => isset($request->man_hrs) ? serialize($request->man_hrs) : null,
                'total_man_hrs' => $request->total_man_hrs ?? null,
                'mo' => $request->mo ?? null,
                'helper' => $request->helper ?? null,
                'iron_man' => $request->iron_man ?? null,
            ];
            $line = DB::table('pt_sewing_daily_line_targets as pt')->where('id',$request->id)->first()->hr_line_id;
            if ((int)$line == Line::PROTECTED_LINE_ID && !auth()->user()->hasAnyRole(['Super Admin', 'Developer', 'Update PLMH'])) { // only developer can insert and update this roles
                if (isset($dataValue['total_man_hrs'])) unset($dataValue['total_man_hrs']);
                if (isset($dataValue['mo'])) unset($dataValue['mo']);
                if (isset($dataValue['helper'])) unset($dataValue['helper']);
                if (isset($dataValue['iron_man'])) unset($dataValue['iron_man']);
            }
            DB::table('pt_sewing_daily_line_targets')
                ->where('id', $id)
                ->update($dataValue);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Update';

            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return $data;
        }
    }

    public function get_sewing_daily_line_targets($id)
    {
        $data['value'] = DB::table('pt_sewing_daily_line_targets')->select('man_hrs', 'total_man_hrs', 'mo', 'helper', 'iron_man')->where('id', $id)->first();
        $data['value']->man_hrs = isset($data['value']->man_hrs) ? unserialize($data['value']->man_hrs) : null;
        return $data;
    }
    public function day_efficiency_remarks_update(Request $request, $id)
    {

        DB::beginTransaction();
        try {
            DB::table('pt_sewing_daily_line_targets')
                ->where('id', $id)
                ->update([
                    'remarks' => $request->remarks ?? null,
                ]);

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Update';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function day_efficiency_excel_data($unit_id, $production_date)
    {

        $fields['production_date'] = $production_date;
        $fields['unit_id'] = $unit_id;
        $fields = (object)$fields;
        $data = $this->line_target_data($fields);
        $filename = 'Day_efficiency' . $data['unit_name'] . $production_date;
        $filename .= '.xlsx';

        return Excel::download(new ExportDayEfficiency($data), $filename);
    }

    // public function storeDayEfficiency(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'unit_id' => 'required|integer',
    //             'report_date' => 'required|date',
    //             'name' => 'nullable|string',
    //             'details' => 'required|array',
    //             // 'details.*.line_id' => 'required|integer',
    //             // 'details.*.efficiency' => 'required|numeric',
    //         ]);

    //         if ($validator->fails()) {
    //             throw new ValidationException($validator);
    //         }

    //         $exists = DayEfficiencySnap::where('unit_id', $request->unit_id)
    //             ->where('report_date', $request->report_date)
    //             ->exists();

    //         if ($exists) {
    //             // Perform Backup
    //             $this->_performDayEfficiencyBackup($request);
    //         }

    //         $snap = DayEfficiencySnap::create([
    //             'unit_id' => $request->unit_id,
    //             'report_date' => $request->report_date,
    //             'name' => $request->name ?? '',
    //             'serial' => 1
    //         ]);

    //         $snap->details()->createMany($request->details);

    //         DB::commit();

    //         return response()->json($snap->load('details'), 201);
    //     } catch (Exception $exception) {
    //         DB::rollBack();

    //         return response()->json(["status" => "error", "message" => $exception->getMessage()], 400);
    //     }
        
    // }

    // private function _performDayEfficiencyBackup(Request $request)
    // {
    //     $snap = DayEfficiencySnap::with('details')->where('unit_id', $request->unit_id)
    //             ->where('report_date', $request->report_date);

    //     // 1️⃣ Create JSON Backup
    //     $jsonBackup = [
    //         'day_efficiency_snap' => $snap->toArray(),
    //         'day_efficiency_details' => $snap->details->toArray(),
    //     ];
    //     $timestamp = now()->format('Ymd_His');
    //     $jsonFile = "backups/day_efficiency_{$timestamp}.json";
    //     Storage::disk('local')->put($jsonFile, json_encode($jsonBackup, JSON_PRETTY_PRINT));

    //     // 2️⃣ Create SQL Backup using mysqldump
    //     $db = config('database.connections.mysql');
    //     $sqlFile = "backups/day_efficiency_{$timestamp}.sql";
    //     $path = storage_path("app/{$sqlFile}");

    //     $tables = "mbm_ie.day_efficiency_snap mbm_ie.day_efficiency_details";
    //     $whereSnap = "id={$snap->id}";
    //     $whereDetails = "des_id={$snap->id}";

    //     $cmd = "mysqldump -h {$db['host']} -u {$db['username']} -p'{$db['password']}' {$db['database']} {$tables} --no-create-info --skip-extended-insert --where=\"$whereSnap\" --where=\"$whereDetails\" > \"$path\"";

    //     Process::fromShellCommandline($cmd)->run();

    //     // 3️⃣ Delete Records
    //     $snap->details()->delete();
    //     $snap->delete();
    // }

    public function storeDayEfficiency(Request $request)
    {
        DB::beginTransaction();

        try {
            $validator = Validator::make($request->all(), [
                'unit_id' => 'required|integer',
                'report_date' => 'required|date',
                'name' => 'nullable|string',
                'details' => 'required|array',
            ]);

            if ($validator->fails()) {
                throw new ValidationException($validator);
            }

             $lastSerial = DayEfficiencySnap::where('unit_id', $request->unit_id)
                ->where('report_date', $request->report_date)
                ->max('serial') ?? 0;

            $existingSnap = DayEfficiencySnap::where('unit_id', $request->unit_id)
                ->where('report_date', $request->report_date)
                ->first();

            if ($existingSnap) {
                $this->_performDayEfficiencyBackup($existingSnap);
                $existingSnap->details()->delete();
                $existingSnap->delete();
            }

            $newSerial = ($existingSnap->serial ?? 0) + 1;

            $snap = DayEfficiencySnap::create([
                'unit_id' => $request->unit_id,
                'report_date' => $request->report_date,
                'name' => $request->name ?? '',
                '_prev_serial' => $newSerial - 1 < 1 ? null : $newSerial - 1,
                '_next_serial' => null,
                'serial' => $newSerial
            ]);

            $snap->details()->createMany($request->details);

            DB::commit();

            return response()->json($snap->load('details'), 201);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(["status" => "error", "message" => $e->getMessage()], 400);
        }
    }

    private function _performDayEfficiencyBackup(DayEfficiencySnap $snap)
    {
        $snap->load('details');
        $timestamp = now()->format('Ymd_His');

        switch($snap->unit_id) {
            case 1: $unit = 'MBM'; break;
            case 2: $unit = 'CEIL'; break;
            case 3: $unit = 'AQL'; break;
            default: $unit = '0';
        }

        $filePrefix = "day_efficiency_{$snap->report_date}_{$unit}_{$snap->serial}_{$timestamp}";
        $backupPath = storage_path("app/backups");
        if (!File::exists($backupPath)) {
            File::makeDirectory($backupPath, 0755, true);
        }

        // Create Minified JSON File
        $jsonData = [
            'day_efficiency_snap' => $snap->toArray(),
            'day_efficiency_details' => $snap->details->toArray(),
        ];
        $jsonPath = "{$backupPath}/{$filePrefix}.json";
        File::put($jsonPath, json_encode($jsonData)); // Minified

        // Create SQL File
        $sqlLines = [];

        $snapAttrs = array_map(fn($v) => is_null($v) ? 'NULL' : "'" . addslashes($v) . "'", $snap->getAttributes());
        $sqlLines[] = "INSERT INTO `mbm_ie`.`day_efficiency_snap` (`" . implode('`, `', array_keys($snapAttrs)) . "`) VALUES (" . implode(', ', $snapAttrs) . ");";

        foreach ($snap->details as $detail) {
            $detailAttrs = array_map(fn($v) => is_null($v) ? 'NULL' : "'" . addslashes($v) . "'", $detail->getAttributes());
            $sqlLines[] = "INSERT INTO `mbm_ie`.`day_efficiency_details` (`" . implode('`, `', array_keys($detailAttrs)) . "`) VALUES (" . implode(', ', $detailAttrs) . ");";
        }

        $sqlPath = "{$backupPath}/{$filePrefix}.sql";
        File::put($sqlPath, implode("\n", $sqlLines));

        // CSV Backup (Details only for simplicity)
        $csvHeaders = array_keys($snap->details->first()->getAttributes() ?? []);
        $csvContent = implode(',', $csvHeaders) . "\n";

        foreach ($snap->details as $row) {
            $values = array_map(function ($value) {
                $escaped = str_replace('"', '""', $value);
                return '"' . $escaped . '"';
            }, $row->getAttributes());
            $csvContent .= implode(',', $values) . "\n";
        }
        $csvPath = "{$backupPath}/{$filePrefix}.csv";
        File::put($csvPath, $csvContent);

        // Create tar.gz Archive
        $tarPath = "{$backupPath}/{$filePrefix}.tar";
        $gzPath = "{$backupPath}/{$filePrefix}.tar.gz";

        $tar = new \PharData($tarPath);
        $tar->addFile($jsonPath, "{$filePrefix}.json");
        $tar->addFile($sqlPath, "{$filePrefix}.sql");
        $tar->addFile($csvPath, "{$filePrefix}.csv");
        $tar->compress(\Phar::GZ);

        // Cleanup
        unlink($tarPath);
        unlink($jsonPath);
        unlink($sqlPath);
        unlink($csvPath);
    }

    
    public function getDayEfficiencies(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'unit_id' => 'required|integer',
            'report_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $data = DayEfficiencySnap::withCount('details')
            ->where('unit_id', $request->unit_id)
            ->when($request->report_date, function ($query) use ($request) {
                $query->where('report_date', $request->report_date);
            })
            ->get();

        return response()->json($data, 200);
    }

    public function getDayEfficiency(DayEfficiencySnap $dayEfficiencySnap)
    {
        $data = $dayEfficiencySnap->load('details');

        return response()->json($data, 200);
    }

    public function getPreviousBackupFiles()
    {
        $backupFiles = collect(Storage::disk('local')->files('backups'))
            ->filter(fn($file) => str_ends_with($file, '.tar.gz'))
            ->values();

        return response()->json($backupFiles);
    }

    public function downloadBackupFile($filename)
    {
        $path = "backups/{$filename}";

        if (!Storage::disk('local')->exists($path)) {
            abort(404, "Backup file not found.");
        }

        return Storage::disk('local')->download($path);
    }

    public function deleteBackupFile($filename)
    {
        $path = "backups/{$filename}";

        if (!Storage::disk('local')->exists($path)) {
            return response()->json(['status' => 'error', 'message' => 'File not found.'], 404);
        }

        Storage::disk('local')->delete($path);

        return response()->json(['status' => 'success', 'message' => 'File deleted.']);
    }

    public function restoreBackupFile($filename)
    {
        $path = "backups/{$filename}";

        if (!Storage::disk('local')->exists($path)) {
            return response()->json(['status' => 'error', 'message' => 'File not found.'], 404);
        }

        // write functionality to restore specific backup

        return response()->json(['status' => 'success', 'message' => 'File has been restored.']);
    }
    
}
