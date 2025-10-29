<?php
namespace App\Http\Controllers\Production;

use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;

class ProductionReportController extends Controller
{
    private const OPERATION = ['cutting'=>1,'sewing'=>2,'finishing'=>3];
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('pcre.backtrack_limit', 10000000);
        ini_set('max_execution_time', 1500);
    }

    public function index(Request $request)
    {
        $units_ids = collect(array_values(array_filter(explode(',', $request->unit), function ($id) {
            return trim($id) != '8';
        })))->map(function ($q) {
            return intval($q);
        })->values()->toArray();
        $productionDate = $request->report_date;
        $pdf = isset($request->pdf) && $request->pdf == 'download' ? true : false;
        $opr = $request->opr;
        if($opr == 'cutting')
        {
            return $this->cuttingReport($units_ids,$productionDate,$opr,$pdf);
        }
        if(in_array($opr,['sewing','finishing']))
        {
            return $this->sewingOrFinishingReport($units_ids,$productionDate,$opr,$pdf);
        }
    }

    private function cuttingReport(array $unitIds,string $productionDate,string $opr,$pdf)
    {
        $units = DB::table('hr_unit')->wherein('hr_unit_id',$unitIds)->pluck('hr_unit_name', 'hr_unit_id')->toArray();
        $buyers = Cache::remember("buyers", now()->addHours(24), function () {
            return DB::table('mr_buyer')->pluck('b_name', 'b_id')->toArray();
        });

        $cuttingProductionData = DB::table('daily_productions as dp')
            ->select('dp.prod_date','dp.clr_qty',
            'o.mr_buyer_b_id as b_id','dp.order_id','o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
            'dp.os_order_id','os.os_order_code','dp.e_stl_no as stl_no','dp.prod_unit_id',
            'p.po_ex_fty','dp.clr_id','dp.stl_id', 'dp.prod_qty','dp.reject_qty', 'dp.status','dp.mr_operation_type_id',
            DB::raw("CONCAT(p.po_id,'_',dp.order_id,'_',IFNULL(dp.os_order_id,0)) as po_order_os_order"),
            DB::raw("CONCAT(dp.order_id,'_',IFNULL(dp.os_order_id,0)) as order_key"),
            DB::raw("REPLACE(dp.e_stl_no,' ','-') as stl_key"),
              DB::raw("CONCAT(dp.prod_unit_id,'_',REPLACE(dp.e_stl_no,' ','-'),'_',dp.order_id,'_',IFNULL(dp.os_order_id,0),'_',dp.po_id) as group_key")
            )
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
            // ->leftJoin('po_operation_closes as sc', 'p.po_id', 'sc.po_id')
            ->where('dp.prod_date', '<=', $productionDate)
            ->where('dp.mr_operation_type_id', self::OPERATION[$opr])
            ->whereIn('dp.prod_unit_id',$unitIds)
            ->where('dp.status','Out')
            ->where('p.cutting_close_status', false)
            // ->where('p.po_qty','>',0)
            // ->where(function ($query) use ($productionDate,$opr) {
            //     $query->whereNull('sc.is_'.$opr.'_close') // include rows where no close info
            //     ->orWhere('sc.is_'.$opr.'_close', '<>', 1)
            //     ->orWhere(function ($q) use ($productionDate,$opr) {
            //         $q->where('sc.is_'.$opr.'_close', '=', 1)
            //             ->whereDate('sc.'.$opr.'_close_at', '>=', $productionDate);
            //     });
            // })
            ->orderBy('o.mr_buyer_b_id','asc')
            ->orderBy('o.order_id','asc')
            ->get();

        $sewingInproductionData = DB::table('daily_productions as dp')
            ->select('dp.prod_date','dp.clr_qty',
            'o.mr_buyer_b_id as b_id','dp.order_id','o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
            'dp.os_order_id','os.os_order_code','dp.e_stl_no as stl_no','dp.prod_unit_id',
            'p.po_ex_fty','dp.clr_id','dp.stl_id', 'dp.prod_qty','dp.reject_qty', 'dp.status','dp.mr_operation_type_id',
            // 'sc.is_'.$opr.'_close',
            // DB::raw("DATE_FORMAT(sc.".$opr."_close_at,'%Y-%m-%d') as close_date"),
            DB::raw("CONCAT(p.po_id,'_',dp.order_id,'_',IFNULL(dp.os_order_id,0)) as po_order_os_order"),
            DB::raw("CONCAT(dp.order_id,'_',IFNULL(dp.os_order_id,0)) as order_key"),
            DB::raw("REPLACE(dp.e_stl_no,' ','-') as stl_key"),
            DB::raw("CONCAT(dp.prod_unit_id,'_',REPLACE(dp.e_stl_no,' ','-'),'_',dp.order_id,'_',IFNULL(dp.os_order_id,0),'_',dp.po_id) as group_key")
            )
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
            // ->leftJoin('po_operation_closes as sc', 'p.po_id', 'sc.po_id')
            ->whereIn('dp.prod_unit_id',$unitIds)
            ->where('dp.mr_operation_type_id', 2)
            ->where('dp.status','In')
            ->where('p.cutting_close_status', false)
            ->get();

        $productionData = collect($cuttingProductionData)->merge($sewingInproductionData);

        $clrIds = $productionData->pluck('clr_id')->unique()->filter()->all();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$clrIds)->pluck(DB::raw("(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name"),"clr_id")->toArray();

        $productionData = $productionData->groupBy('prod_unit_id');

        $data = [];
        foreach ($units as $unit_id => $unit_name) {
            $unit_data = [
                'unit_id'   => $unit_id,
                'unit_name' => $unit_name,
                'po_list'    => [],
                'po_qty'                 => 0,
                'cut_plan_qty'           => 0,
                'cut_plan_pct'           => 0,
                'day_cut_qty'            => 0,
                'cut_qty'                => 0,
                'balance_cut_qty'        => 0,
                'cut_pct'                => 0,
                'day_sewing_in_qty'      => 0,
                'sewing_in_qty'          => 0,
                'sewing_in_balance_qty'  => 0,
            ];
            $plan_pct                 = 103;
            $po_list = collect($productionData[$unit_id])->groupBy('group_key')->map(function($q) use ($sewingInproductionData,$buyers,$colors,$productionDate,$plan_pct){
                $po_data        = $q->first();
                $day_cut        = $q->where('prod_date',$productionDate)->where('mr_operation_type_id',1)->sum('prod_qty');
                $total_cut      = $q->where('mr_operation_type_id',1)->sum('prod_qty');
                // if($po_data->is_cutting_close == 1 && $po_data->close_date == $productionDate && $day_cut == 0)
                // {
                //     return null;
                // }
                $sewing_in          = $q->where('prod_date',$productionDate)->where('mr_operation_type_id',2)->sum('prod_qty');
                $total_sewing_in    = $q->where('mr_operation_type_id',2)->sum('prod_qty');
                $po                             = [];
                $po['id']                       = $po_data->po_id;
                $po['po_no']                    = $po_data->po_no;
                $po['b_id']                     = $po_data->b_id;
                $po['b_name']                   = $buyers[$po_data->b_id] ?? null;
                $po['stl_no']                   = $po_data->stl_no;
                $po['order_no']                 = $po_data->order_code;
                $po['os_order_no']              = $po_data->os_order_code;
                $po['clr_name']                 = $colors[$po_data->clr_id] ?? null;
                $po['po_qty']                   = $po_data->os_order_code ? $po_data->clr_qty : $po_data->po_qty;
                $po['po_ex_fty']                = $po_data->po_ex_fty;
                $po['cut_plan_qty']             = ceil($po['po_qty'] * ($plan_pct/100));
                $po['cut_plan_pct']             = $plan_pct;
                $po['day_cut_qty']              = $day_cut;
                $po['cut_qty']                  = $total_cut;
                $po['balance_cut_qty']          = $total_cut-$po['cut_plan_qty'];
                $po['cut_pct']                  = $po['po_qty'] > 0 ? number_format(($total_cut/$po['po_qty'])*100,2,'.','') : 0;
                $po['day_sewing_in_qty']        = $sewing_in;
                $po['sewing_in_qty']            = $total_sewing_in;
                $po['sewing_in_balance_qty']    = $total_cut - $total_sewing_in;
                return $po;
            })->filter()->values()->sortBy('b_id')->all();
            $unit_data['po_list'] = $po_list;
            $unit_data['po_qty']                 = collect($po_list)->sum('po_qty');
            $unit_data['cut_plan_qty']           = collect($po_list)->sum('cut_plan_qty');
            $unit_data['cut_plan_pct']           = $plan_pct;
            $unit_data['day_cut_qty']            = collect($po_list)->sum('day_cut_qty');
            $unit_data['cut_qty']                = collect($po_list)->sum('cut_qty');
            $unit_data['balance_cut_qty']        =  $unit_data['cut_qty'] - $unit_data['cut_plan_qty'];
            $unit_data['cut_pct']                = $unit_data['po_qty'] > 0 ? number_format(($unit_data['cut_qty']/$unit_data['po_qty'])*100,2,'.','') : 0;
            $unit_data['day_sewing_in_qty']      = collect($po_list)->sum('day_sewing_in_qty');
            $unit_data['sewing_in_qty']          = collect($po_list)->sum('sewing_in_qty');
            $unit_data['sewing_in_balance_qty']  = $unit_data['cut_qty'] - $unit_data['sewing_in_qty'];
            if($unit_data['day_cut_qty'] > 0 || $unit_data['sewing_in_qty'] > 0)
            {
                $data['report'][] = $unit_data;
            }

        }
        $data['date']  = date('d-M-Y',strtotime($productionDate));
        $data['title'] =  'Daily Cutting Report';
        if($pdf == true)
        {
            ini_set('memory_limit', '1024M');
            $filename = str_replace(' ','-',$data['title']).$data['date']. '.pdf';
            $pdf = PDF::loadView('reports.production-pdf-report.cutting', compact('data'), [], [
                'format' => 'A4-L'
            ]);
            return $pdf->stream($filename);
        }
        return response()->json($data);


    }

    private function sewingOrFinishingReport(array $unitIds,string $productionDate,string $opr, $pdf)
    {
        $units = DB::table('hr_unit')->wherein('hr_unit_id',$unitIds)->pluck('hr_unit_name', 'hr_unit_id')->toArray();
        $buyers = Cache::remember("buyers", now()->addHours(24), function () {
            return DB::table('mr_buyer')->pluck('b_name', 'b_id')->toArray();
        });

        $floors = Cache::remember("floors", now()->addHours(24), function () use ($unitIds) {
            return DB::table('hr_floor')
                ->whereIn('hr_floor_unit_id', $unitIds)
                ->pluck('hr_floor_name', 'hr_floor_id')
                ->toArray();
        });
        
        $ptLine = [];
        if (isset($request->shift) && $request->shift == 2) {
            $ptLine = DB::table('pt_sewing_daily_line_targets')
                ->where([
                    ['shift', '=', DailyLineTarget::SHIFT_NIGHT],
                    ['production_date', '=', $productionDate],
                    ['opr_id', '=', 2]
                ])
                ->whereIn('hr_unit_id', $unitIds)
                ->pluck('hr_line_id')
                ->unique()
                ->toArray();
        }

        $productionData = DB::table('daily_productions as dp')
            ->select('pt.id as pt_id', 'dp.prod_date',
            'h.hr_line_name', 'h.hr_line_id', 'h.serial','h.hr_line_floor_id','dp.clr_qty',
            'o.mr_buyer_b_id as b_id','dp.order_id','o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
            'dp.os_order_id','os.os_order_code','os.style','dp.prod_unit_id',
            'p.po_ex_fty','dp.clr_id','dp.stl_id', 'dp.prod_qty',
            DB::raw("CASE WHEN pt.shift = 2 THEN dp.prod_qty ELSE 0 END as night_prod_qty"),
            DB::raw("CASE WHEN pt.shift = 1 THEN dp.prod_qty ELSE 0 END as day_prod_qty"),
            'dp.reject_qty', 'dp.status','sc.is_'.$opr.'_close',
            DB::raw("DATE_FORMAT(sc.".$opr."_close_at,'%Y-%m-%d') as close_date"),
            DB::raw("CONCAT(dp.po_id,'_',p.mr_order_entry_order_id,IFNULL(dp.os_order_id,0)) as po_order_os_order"))
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
            ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
            ->leftJoin('po_operation_closes as sc', 'p.po_id', 'sc.po_id')
            ->where('dp.prod_date', '<=', $productionDate)
            ->where('dp.mr_operation_type_id', self::OPERATION[$opr])
            ->whereIn('dp.prod_unit_id', $unitIds)
            ->where(function ($query) use ($productionDate,$opr) {
                $query->whereNull('sc.is_'.$opr.'_close') // include rows where no close info
                ->orWhere('sc.is_'.$opr.'_close', '<>', 1)
                ->orWhere(function ($q) use ($productionDate,$opr) {
                    $q->where('sc.is_'.$opr.'_close', '=', 1)
                        ->whereDate('sc.'.$opr.'_close_at', '>=', $productionDate);
                });
            })
            ->when(request()->has('shift') && !empty(request()->shift), function ($q) use ($productionDate) {
                if (request()->shift == 1) {
                    // $queryProductionData->where('pt.shift', DailyLineTarget::SHIFT_DAY);
                    $q->where(function ($query) use ($productionDate) {
                        $query->where(function ($q) use ($productionDate) {
                            // Only ProductionDate day shift
                            $q->where('dp.prod_date', '=', $productionDate)
                            ->where('pt.shift', '=', DailyLineTarget::SHIFT_DAY);
                        })->orWhere(function ($q) use ($productionDate) {
                            // All previous production day night shifts
                            $q->where('dp.prod_date', '<', $productionDate);
                        });
                    });
                } elseif (request()->shift == 2 && !empty($ptLine)) {
                    $q->whereIn('pt.hr_line_id', $ptLine);
                }
            })
            ->orderBy('h.serial','asc')
            ->get();

        $stlIds = $productionData->pluck('stl_id')->unique()->filter()->all();
        $styles = DB::table('mr_style')->whereIn('stl_id',$stlIds)->pluck('stl_no','stl_id')->toArray();

        $clrIds = $productionData->pluck('clr_id')->unique()->filter()->all();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$clrIds)->pluck(DB::raw("(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name"),"clr_id")->toArray();

        $productionData = $productionData->groupBy('prod_unit_id');
        $data = [];
        foreach ($units as $unit_id => $unit_name) {
            $unit_data = [
                'unit_id' => $unit_id,
                'unit_name' => $unit_name,
                'floors' => [],
                'total_po_qty'          => 0,
                'total_day_in'   => 0,
                'total_finishing_day_out'  => 0,
                'total_finishing_in'       => 0,
                'total_finishing_out'      => 0,
                'total_reject'          => 0,
                'total_wip'             => 0
            ];
            $floor_wise_data = collect($productionData[$unit_id])->groupBy('hr_line_floor_id')->map(function($f,$floor_id) use ($buyers,$floors,$styles,$colors,$productionDate,$opr){
                $floor = [
                    'id' => $floor_id,
                    'name' => $floors[$floor_id] ?? null,
                    'lines' => [],
                    'total_po_qty' => 0,
                    'total_day_in' => 0,
                    'total_day_out' => 0,
                    'total_in' => 0,
                    'total_out' => 0,
                    'total_wip' => 0,
                    'total_reject' => 0
                ];
                $lines = $f->groupBy('hr_line_id')->map(function($l,$line_id) use ($buyers,$styles,$colors,$productionDate,$opr){
                    $line = [];
                    $line['id'] = $line_id;
                    $line['name'] = $l->first()->hr_line_name;
                    $line['po_list'] = $l->groupBy('po_order_os_order')->map(function($p) use ($buyers,$styles,$colors,$productionDate,$opr){
                        $po_data        = $p->first();
                        $day_in         = $p->where('prod_date',$productionDate)->where('status','In')->sum('prod_qty');
                        $day_out        = $p->where('prod_date',$productionDate)->where('status','Out')->sum('prod_qty');
                        $day_night_out  = $p->where('prod_date',$productionDate)->where('status','Out')->sum('night_prod_qty');
                        $total_in       = $p->where('status','In')->sum('prod_qty');
                        $total_out      = $p->where('status','Out')->sum('prod_qty');
                        $total_reject   = $p->where('status','Out')->sum('reject_qty');
                        $wip            = $total_in - ($total_out + $total_reject);
                        // if(($opr == 'sewing' ? $po_data->is_sewing_close : $po_data->is_finishing_close) == 1 && $po_data->close_date == $productionDate && $day_in == 0 && $day_out == 0)
                        // {
                        //     return null;
                        // }
                        if(!empty($po_data) && !empty($po_data->is_sewing_close) && $po_data->is_sewing_close == 1 && $po_data->close_date == $productionDate && $day_in == 0 && $day_out == 0)
                        {
                            return null;
                        }
                        $po                   = [];
                        $po['id']             = $po_data->po_id;
                        $po['po_no']          = $po_data->po_no;
                        $po['b_id']           = $po_data->b_id;
                        $po['b_name']         = $buyers[$po_data->b_id] ?? null;
                        $po['stl_id']         = $po_data->stl_id;
                        $po['stl_no']         = $styles[$po_data->stl_id] ?? null;
                        $po['order_id']       = $po_data->order_id;
                        $po['order_no']       = $po_data->order_code;
                        $po['os_order_no']    = $po_data->os_order_code;
                        $po['os_style']       = $po_data->style;
                        $po['clr_id']         = $po_data->clr_id;
                        $po['clr_name']       = $colors[$po_data->clr_id] ?? null;
                        $po['po_qty']         = $po_data->os_order_code ? $po_data->clr_qty : $po_data->po_qty;
                        $po['po_ex_fty']      = $po_data->po_ex_fty;
                        $po['day_in']         = $day_in;
                        $po['day_out']        = $day_out;
                        $po['total_in']       = $total_in;
                        $po['total_out']      = $total_out;
                        $po['wip']            = $wip;
                        $po['total_reject']   = $total_reject;
                        if($day_in > 0 || $day_out > 0 || $wip > 0)
                        {
                            return $po;
                        }
                        return null;
                    })->filter()->values()->all();
                    $line['total_buyer']    = collect($line['po_list'])->pluck('b_id')->unique()->filter()->count();
                    $line['total_style']    = collect($line['po_list'])->pluck('stl_id')->unique()->filter()->count();
                    $line['total_order']    = collect($line['po_list'])->pluck('order_id')->unique()->filter()->count();
                    $line['total_po']       = collect($line['po_list'])->pluck('id')->unique()->filter()->count();
                    $line['total_clr']      = collect($line['po_list'])->pluck('clr_id')->unique()->filter()->count();
                    $line['total_po_qty']   = collect($line['po_list'])->sum('po_qty');
                    $line['total_day_in']   = collect($line['po_list'])->sum('day_in');
                    $line['total_day_out']  = collect($line['po_list'])->sum('day_out');
                    $line['total_in']       = collect($line['po_list'])->sum('total_in');
                    $line['total_out']      = collect($line['po_list'])->sum('total_out');
                    $line['total_reject']   = collect($line['po_list'])->sum('total_reject');
                    $line['total_wip']      = $line['total_in']-($line['total_out']+ $line['total_reject']);
                    $line['expand']         = false;
                    if($line['total_day_in'] > 0 || $line['total_day_out'] > 0 || $line['total_wip'] > 0)
                    {
                        return $line;
                    }
                    return null;
                })->filter()->values()->all();
                $floor['lines']           = $lines;
                $floor['total_po_qty']    = collect($lines)->sum('total_po_qty');
                $floor['total_day_in']    = collect($lines)->sum('total_day_in');
                $floor['total_day_out']   = collect($lines)->sum('total_day_out');
                $floor['total_in']        = collect($lines)->sum('total_in');
                $floor['total_out']       = collect($lines)->sum('total_out');
                $floor['total_reject']    = collect($lines)->sum('total_reject');
                $floor['total_wip']       = $floor['total_in']-($floor['total_out']+$floor['total_reject']);
                if($floor['total_day_in'] > 0 || $floor['total_day_out'] > 0 || $floor['total_wip'] > 0)
                {
                    return $floor;
                }
                return null;
            })->filter()->values()->all();
            $unit_data['floors']          = $floor_wise_data;
            $unit_data['total_po_qty']    = collect($floor_wise_data)->sum('total_po_qty');
            $unit_data['total_day_in']    = collect($floor_wise_data)->sum('total_day_in');
            $unit_data['total_day_out']   = collect($floor_wise_data)->sum('total_day_out');
            $unit_data['total_in']        = collect($floor_wise_data)->sum('total_in');
            $unit_data['total_out']       = collect($floor_wise_data)->sum('total_out');
            $unit_data['total_reject']    = collect($floor_wise_data)->sum('total_reject');
            $unit_data['total_wip']       = $unit_data['total_in']-($unit_data['total_out']+$unit_data['total_reject']);

            $data['report'][] = $unit_data;
        }
        $data['date']  = date('d-M-Y',strtotime($productionDate));
        $data['title'] =  'Daily '.ucfirst($opr).' Line Input Output Status';
        if($pdf == true)
        {
            $filename = str_replace(' ','-',$data['title']).$data['date']. '.pdf';
            $pdf = PDF::loadView('reports.production-pdf-report.sewing_finishing', compact('data'), [], [
                'format' => 'A4-L'
            ]);
            return $pdf->stream($filename);
        }
        return response()->json($data);
    }


}
