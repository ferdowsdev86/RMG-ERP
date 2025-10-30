<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use App\Exports\DailyProduction\DailyProductionStatusExcel;
use App\Exports\DailyProduction\FinishingWIPProjectionReportExcel;
use App\Exports\DailyProduction\FinishingWIPReportExcel;
use App\Exports\DailyProduction\SewingWIPReportExcel;
use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class FinishingWIPReportController extends Controller
{
    private const OPR_TYPE = 3;
    public function index()
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
            ];

            return view('production.finishing-wip-report.index', compact('data'));
        } catch (\Exception $exception) {
            toastr()->error($exception->getMessage());

            return redirect()->back();
        }
    }

    public function report(Request $request)
    {
        $productionDate = $request->production_date;
        $unitId = intval($request->unit_id);
        $action = $request->action;

        $buyers = Cache::remember("buyers_unit_{$unitId}", now()->addHours(24), function () {
            return DB::table('mr_buyer')->pluck('b_name', 'b_id')->toArray();
        });

        $floors = Cache::remember("floors_unit_{$unitId}", now()->addHours(24), function () use ($unitId) {
            return DB::table('hr_floor')
                ->where('hr_floor_unit_id', $unitId)
                ->pluck('hr_floor_name', 'hr_floor_id')
                ->toArray();
        });

        $ptLine = [];
        if (isset($request->shift) && $request->shift == 2) {
            $ptLine = DB::table('pt_sewing_daily_line_targets')
                ->where([
                    ['shift', '=', DailyLineTarget::SHIFT_NIGHT],
                    ['production_date', '=', $productionDate],
                    ['hr_unit_id', '=', $unitId],
                    ['opr_id', '=', self::OPR_TYPE]
                ])
                ->pluck('hr_line_id')
                ->unique()
                ->toArray();
        }
        $queryProductionData = DB::table('daily_productions as dp')
            ->select('pt.id as pt_id', 'dp.prod_date',
            'h.hr_line_name', 'h.hr_line_id', 'h.serial','h.hr_line_floor_id','dp.clr_qty',
            'o.mr_buyer_b_id as b_id','dp.order_id','o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
            'dp.os_order_id','os.os_order_code','os.style',
            'p.po_ex_fty','dp.clr_id','dp.stl_id', 'dp.prod_qty','dp.reject_qty', 'dp.status','sc.is_finishing_close', 'pt.shift',
            DB::raw("CASE WHEN pt.shift = 2 THEN dp.prod_qty ELSE 0 END as night_prod_qty"),
            DB::raw("CASE WHEN pt.shift = 1 THEN dp.prod_qty ELSE 0 END as day_prod_qty"),
            DB::raw("DATE_FORMAT(sc.finishing_close_at,'%Y-%m-%d') as close_date"),
            DB::raw("CONCAT(p.po_id,'_',dp.order_id,IFNULL(dp.os_order_id,0)) as po_order_os_order"))
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
            ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
            ->leftJoin('po_operation_closes as sc', 'p.po_id', 'sc.po_id')
            ->where('dp.prod_date', '<=', $productionDate)
            ->where('p.po_ex_fty', '>=', $productionDate)
            ->where('dp.mr_operation_type_id', self::OPR_TYPE)
            ->where('dp.prod_unit_id', $unitId)
            ->where(function ($query) use ($productionDate) {
                $query->whereNull('sc.is_finishing_close') // include rows where no close info
                ->orWhere('sc.is_finishing_close', '<>', 1)
                ->orWhere(function ($q) use ($productionDate) {
                    $q->where('sc.is_finishing_close', '=', 1)
                        ->whereDate('sc.finishing_close_at', '>=', $productionDate);
                });
            })
            ->when($request->buyer_id, function($q) use ($request){
                $q->where('o.mr_buyer_b_id',$request->buyer_id);
            })
            ->when($request->stl_id, function($q) use ($request){
                $q->where('dp.stl_id',$request->stl_id);
            })
            ->when($request->order_id, function($q) use ($request){
                $q->where('dp.order_id',$request->order_id);
            })
            ->when($request->po_no, function($q) use ($request){
                $q->where('p.po_no','LIKE',"%{$request->po_no}%");
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id', $request->floor_id);
            })
            ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                $q->whereBetween('p.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
            });
        if (isset($request->shift)) {
            if ($request->shift == 1) {
                // $queryProductionData->where('pt.shift', 1);
                $queryProductionData->where(function ($query) use ($productionDate) {
                    $query->where(function ($q) use ($productionDate) {
                        // Only ProductionDate day shift
                        $q->where('dp.prod_date', '=', $productionDate)
                          ->where('pt.shift', '=', DailyLineTarget::SHIFT_DAY);
                    })->orWhere(function ($q) use ($productionDate) {
                        // All previous production day night shifts
                        $q->where('dp.prod_date', '<', $productionDate);
                    });
                });
            } elseif ($request->shift == 2 && !empty($ptLine)) {
                $queryProductionData->whereIn('pt.hr_line_id', $ptLine);
            }
        }
        $productionData = $queryProductionData->orderBy('h.serial','asc')
            ->get();
        $shiftFlag = $request->shift??null;
        $stlIds = $productionData->pluck('stl_id')->unique()->filter()->all();
        $styles = DB::table('mr_style')->whereIn('stl_id',$stlIds)->pluck('stl_no','stl_id')->toArray();

        $clrIds = $productionData->pluck('clr_id')->unique()->filter()->all();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$clrIds)->pluck(DB::raw("(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name"),"clr_id")->toArray();

        $floor_wise_data = $productionData->groupBy('hr_line_floor_id')->map(function($f,$floor_id) use ($buyers,$floors,$styles,$colors,$productionDate,$shiftFlag){
            $floor = [
                'id' => $floor_id,
                'name' => $floors[$floor_id] ?? null,
                'lines' => [],
                'total_po_qty' => 0,
                'total_finishing_day_in' => 0,
                'total_finishing_day_out' => 0,
                'total_finishing_in' => 0,
                'total_finishing_out' => 0,
                'total_wip' => 0,
                'total_reject' => 0
            ];
            $lines = $f->groupBy('hr_line_id')->map(function($l,$line_id) use ($buyers,$styles,$colors,$productionDate,$shiftFlag){
                $line = [];
                $line['id'] = $line_id;
                $line['name'] = $l->first()->hr_line_name;
                $line['po_list'] = $l->groupBy('po_order_os_order')->map(function($p) use ($buyers,$styles,$colors,$productionDate,$shiftFlag){
                    $po_data        = $p->first();
                    $day_in         = $p->where('prod_date',$productionDate)->where('status','In')->sum('prod_qty');
                    $day_out        = $p->where('prod_date',$productionDate)->where('status','Out')->sum('prod_qty');
                    $day_night_out  = $p->where('prod_date',$productionDate)->where('status','Out')->sum('night_prod_qty');
                    $total_in       = $p->where('status','In')->sum('prod_qty');
                    $total_out      = $p->where('status','Out')->sum('prod_qty');
                    $total_reject   = $p->where('status','Out')->sum('reject_qty');
                    $wip            = $total_in - ($total_out + $total_reject);
                    if($po_data->is_finishing_close == 1 && $po_data->close_date == $productionDate && $day_in == 0 && $day_out == 0)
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
                    $po['day_out']        = $shiftFlag == 2?$day_night_out:$day_out;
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
                $line['total_buyer']              = collect($line['po_list'])->pluck('b_id')->unique()->filter()->count();
                $line['total_style']              = collect($line['po_list'])->pluck('stl_id')->unique()->filter()->count();
                $line['total_order']              = collect($line['po_list'])->pluck('order_id')->unique()->filter()->count();
                $line['total_po']                 = collect($line['po_list'])->pluck('id')->unique()->filter()->count();
                $line['total_clr']                = collect($line['po_list'])->pluck('clr_id')->unique()->filter()->count();
                $line['total_po_qty']             = collect($line['po_list'])->sum('po_qty');
                $line['total_finishing_day_in']   = collect($line['po_list'])->sum('day_in');
                $line['total_finishing_day_out']  = collect($line['po_list'])->sum('day_out');
                $line['total_finishing_in']       = collect($line['po_list'])->sum('total_in');
                $line['total_finishing_out']      = collect($line['po_list'])->sum('total_out');
                $line['total_reject']             = collect($line['po_list'])->sum('total_reject');
                $line['total_wip']                = $line['total_finishing_in']-($line['total_finishing_out']+ $line['total_reject']);
                $line['expand']                   = false;
                if($line['total_finishing_day_in'] > 0 || $line['total_finishing_day_out'] > 0 || $line['total_wip'] > 0)
                {
                    return $line;
                }
                return null;
            })->filter()->values()->all();
            $floor['lines']                     = $lines;
            $floor['total_po_qty']              = collect($lines)->sum('total_po_qty');
            $floor['total_finishing_day_in']    = collect($lines)->sum('total_finishing_day_in');
            $floor['total_finishing_day_out']   = collect($lines)->sum('total_finishing_day_out');
            $floor['total_finishing_in']        = collect($lines)->sum('total_finishing_in');
            $floor['total_finishing_out']       = collect($lines)->sum('total_finishing_out');
            $floor['total_reject']              = collect($lines)->sum('total_reject');
            $floor['total_wip']                 = $floor['total_finishing_in']-($floor['total_finishing_out']+$floor['total_reject']);
             if($floor['total_finishing_day_in'] > 0 || $floor['total_finishing_day_out'] > 0 || $floor['total_wip'] > 0)
            {
                return $floor;
            }
            return null;
        })->filter()->values()->all();
        $data['report_data']              = $floor_wise_data;
        $data['total_po_qty']             = collect($floor_wise_data)->sum('total_po_qty');
        $data['total_finishing_day_in']   = collect($floor_wise_data)->sum('total_finishing_day_in');
        $data['total_finishing_day_out']  = collect($floor_wise_data)->sum('total_finishing_day_out');
        $data['total_finishing_in']       = collect($floor_wise_data)->sum('total_finishing_in');
        $data['total_finishing_out']      = collect($floor_wise_data)->sum('total_finishing_out');
        $data['total_reject']             = collect($floor_wise_data)->sum('total_reject');
        $data['total_wip']                = $data['total_finishing_in']-($data['total_finishing_out']+$data['total_reject']);
        $data['date']                     = date('d-M-Y',strtotime($productionDate));
        $data['unit']                     = DB::table('hr_unit')->where('hr_unit_id',$unitId)->first()->hr_unit_name;

        return response()->json($data);
    }

    // public function report(Request $request)
    // {
    //     // Validation
    //     if (!$request->has('unit_id') || intval($request->unit_id) == 0) {
    //         throw new UserDisplayableException('Unit required.');
    //     }

    //     if (!$request->has('production_date')) {
    //         throw new UserDisplayableException('Production date required.');
    //     }

    //     if ($request->has('floor_id') && $request->floor_id != '' && intval($request->floor_id) == 0) {
    //         throw new UserDisplayableException('Valid floor required.');
    //     }

    //     // Setting input variables
    //     $productionDate = $request->production_date;
    //     $unitId = intval($request->unit_id);
    //     $floorId = intval($request->floor_id);
    //     $action = $request->action;


    //     $oprId = 3; // sewing id

    //     // today production
    //     $todaysProduction = DB::table('daily_productions as dp')
    //                             ->select('f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 's.stl_no', 'o.order_code', 'p.po_no', 'p.po_qty', 'p.po_ex_fty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty', 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"))
    //                             ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
    //                             ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
    //                             ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'pt.hr_floor_id')
    //                             ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
    //                             ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
    //                             ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
    //                             ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
    //                             ->where('prod_date', $productionDate)
    //                             ->where('mr_operation_type_id', $oprId)
    //                             ->where('prod_unit_id', $unitId)
    //                             ->when($request->buyer_id, function($q) use ($request){
    //                                 $q->where('o.mr_buyer_b_id',$request->buyer_id);
    //                             })
    //                             ->when($request->stl_id, function($q) use ($request){
    //                                 $q->where('dp.stl_id',$request->stl_id);
    //                             })
    //                             ->when($request->order_id, function($q) use ($request){
    //                                 $q->where('dp.order_id',$request->order_id);
    //                             })
    //                             ->when($request->po_no, function($q) use ($request){
    //                                 $q->where('po.po_no','LIKE',"%{$request->po_no}%");
    //                             })
    //                             ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
    //                                 $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
    //                             });
    //                             // ->whereIn('dp.po_id',$po_ids);

    //     if ($floorId != 0) {
    //         $todaysProduction = $todaysProduction->where('pt.hr_floor_id', $floorId);
    //     }

    //     $todaysProduction = $todaysProduction->orderBy('line_serial')->get()->groupBy(['group_key']);

    //     $lockPo = DB::table('daily_productions as dp')
    //             ->select('pt.hr_line_id','dp.po_id', 'dp.prod_date', DB::raw("CONCAT_WS('-',dp.po_id, dp.pt_daily_line_target_id) as key_prod"), DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"))
    //             ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
    //             ->where('dp.prod_date', '<',  $productionDate)
    //             ->where('dp.out_status', 1)
    //             // ->whereIn('dp.po_id',$po_ids)
    //             ->get()
    //             ->keyBy('po_line_key');

    //     // All till yesterday
    //     $allTillYesterday = DB::table('daily_productions as dp')
    //                                 ->select('pt.id as pt_id', 'dp.prod_date', 'f.hr_floor_id', 'f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 'b.b_id', 'b.b_shortname', 's.stl_no', 'o.order_code', 'p.po_id', 'p.po_no', 'p.po_ex_fty', 'p.po_qty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty', 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"), DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id) as group_key_l"))
    //                                 ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
    //                                 ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
    //                                 ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'pt.hr_floor_id')
    //                                 ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
    //                                 ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
    //                                 ->leftJoin('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
    //                                 ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
    //                                 ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
    //                                 ->where('prod_date', '<=', $productionDate)
    //                                 ->where('mr_operation_type_id', $oprId)
    //                                 ->where('prod_unit_id', $unitId)
    //                                 ->when($request->buyer_id, function($q) use ($request){
    //                                     $q->where('o.mr_buyer_b_id',$request->buyer_id);
    //                                 })
    //                                 ->when($request->stl_id, function($q) use ($request){
    //                                     $q->where('dp.stl_id',$request->stl_id);
    //                                 })
    //                                 ->when($request->order_id, function($q) use ($request){
    //                                     $q->where('dp.order_id',$request->order_id);
    //                                 })
    //                                 ->when($request->po_no, function($q) use ($request){
    //                                     $q->where('po.po_no','LIKE',"%{$request->po_no}%");
    //                                 })
    //                                 ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
    //                                     $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
    //                                 });
    //                                 // ->where('p.po_ex_fty','>=',date('Y-m-d',strtotime($productionDate.' -7 days')));
    //                                 // ->whereIn('dp.po_id',$po_ids);

    //     if ($floorId != 0) {
    //         $allTillYesterday = $allTillYesterday->where('pt.hr_floor_id', $floorId);
    //     }

    //     $allTillYesterday = $allTillYesterday->orderBy('line_serial')->get();


    //     $allTillYesterday =  collect($allTillYesterday)->filter(function ($value) use ($productionDate, $lockPo) {
    //         if (intval($value->prod_qty) == 0) {
    //             return false;
    //         }

    //         return true;
    //     });

    //     $allTillYesterday = collect($allTillYesterday)->filter(function ($value) use ($lockPo) {
    //         $lockData = $lockPo[$value->po_id . '-' . $value->hr_line_id] ?? '';

    //         if ($lockData == "") {
    //             return true;
    //         }

    //         return false;
    //     });
    //     $getPacking = DB::table('mbm_production.pr_challan_child as pc')
    //     ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
    //     ->where([['pm.unit_id', $unitId],['pm.challan_type',0]])
    //     ->whereIn('pc.po_id',collect($allTillYesterday)->pluck('po_id')->all())
    //     ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
    //     ->groupBy('pc.po_id')
    //     ->get()
    //     ->pluck('ship_qty', 'po_id');
    //     $getCutting = DB::table('daily_productions')

    //     ->where([['prod_unit_id', $unitId],['mr_operation_type_id',1],['status','Out']])
    //     ->whereIn('po_id',collect($allTillYesterday)->pluck('po_id')->all())
    //     ->selectRaw("po_id,SUM(prod_qty) as cutting_qty")
    //     ->groupBy('po_id')
    //     ->get()
    //     ->pluck('cutting_qty', 'po_id');
    //     unset($lockPo);

    //     $allTillYesterday = $allTillYesterday->groupBy(['hr_floor_id', 'hr_line_id','po_id','clr_id','status']);

    //     $data = [];

    //     $allTillYesterday->map(function($floor, $floorKey) use (&$data, $todaysProduction,$getPacking,$getCutting) {
    //         $floor->map(function($line, $lineKey) use (&$data, $floorKey, $todaysProduction,$getPacking,$getCutting) {
    //             $line->map(function($po, $poKey) use (&$data, $floorKey, $lineKey, $todaysProduction,$getPacking,$getCutting) {
    //                 $po->map(function($color, $colorKey) use (&$data, $floorKey, $lineKey, $poKey, $todaysProduction,$getPacking,$getCutting) {
    //                     $color->map(function($status, $statusKey) use (&$data, $floorKey, $lineKey, $poKey, $colorKey, $todaysProduction,$getPacking,$getCutting) {
    //                         $total = $status->map(function($dp) {
    //                             $dp->prod_qty = intval($dp->prod_qty);

    //                             return $dp;
    //                         })->sum('prod_qty');

    //                         $r = count($data);

    //                         $tolarance = date('Y-m-d',strtotime($status->first()->po_ex_fty. ' -3 days'));
    //                         $po_id = $status->first()->po_id;
    //                         $data[$r] = [
    //                             'type' => 'regular',
    //                             'line_serial' => $status->first()->line_serial,
    //                             'floor' => $status->first()->hr_floor_name,
    //                             'floor_id' => $status->first()->hr_floor_id,
    //                             'line' => $status->first()->hr_line_name,
    //                             'line_id' => $status->first()->hr_line_id,
    //                             'buyer' => $status->first()->b_shortname,
    //                             'style' => $status->first()->stl_no,
    //                             'order' => $status->first()->order_code,
    //                             'po_id' => $po_id,
    //                             'po' => $status->first()->po_no,
    //                             'po_ex_fty' => date('d-m-y',strtotime($status->first()->po_ex_fty)),
    //                             'tolarance_date' => $tolarance,
    //                             'clr' => $status->first()->clr_name,
    //                             'clr_qty' => $status->first()->po_qty,
    //                             'group_key' => $status->first()->group_key,
    //                             'group_key_l' => $status->first()->group_key_l,
    //                             'in' => 0,
    //                             'out' => 0,
    //                             'total_in' => 0,
    //                             'total_out' => 0,
    //                             'cutting_qty' => $$getCutting[$po_id] ?? 0,
    //                             'shipped_qty' => $getPacking[$po_id] ?? 0,
    //                         ];

    //                         if (isset($todaysProduction->toArray()[$status->first()->group_key])) {
    //                             $data[$r][strtolower($statusKey)] = intval($todaysProduction->toArray()[$status->first()->group_key][0]->prod_qty);
    //                         }

    //                         $data[$r]['total_'.strtolower($statusKey)] = $total;
    //                     });
    //                 });
    //             });

    //         });
    //     });

    //     unset($allTillYesterday);

    //     $o = [];
    //     collect($data)->groupBy('group_key_l')->map(function($v, $k) use(&$o,$productionDate) {
    //         if (count($v->toArray()) > 1) {
    //             $x = $v->toArray()[0];
    //             if ($x['in'] < $v->toArray()[1]['in']) {
    //                 $x['in'] = $v->toArray()[1]['in'];
    //             }
    //             if ($x['out'] < $v->toArray()[1]['out']) {
    //                 $x['out'] = $v->toArray()[1]['out'];
    //             }
    //             if ($x['total_in'] < $v->toArray()[1]['total_in']) {
    //                 $x['total_in'] = $v->toArray()[1]['total_in'];
    //             }
    //             if ($x['total_out'] < $v->toArray()[1]['total_out']) {
    //                 $x['total_out'] = $v->toArray()[1]['total_out'];
    //             }

    //             $x['wip'] = $x['total_in'] - $x['total_out'];
    //             if ($x['in'] == 0) {
    //                 $x['remarks'] = 'Finishing Pending';
    //                 $x['remarks_class'] = '#ffae75';
    //             }
    //             $x['expected_date'] = null;
    //             $cdate = date('Y-m-d');
    //             if($x['wip'] > 0)
    //             {
    //                 if ($x['tolarance_date'] > $cdate) {
    //                     if ($x['in'] > 0) {
    //                         $days = ceil($x['wip'] / $x['in']);
    //                         $expectedDate =  date('Y-m-d',strtotime($cdate.' +'.$days.' days'));

    //                         if ($expectedDate <= $x['tolarance_date']) {
    //                             $x['remarks'] = '';
    //                             $x['remarks_class'] = '#fff';
    //                         }else{
    //                             $x['remarks'] = 'Projected Shipment Target Miss';
    //                             $x['remarks_class'] = '#ff7e79';
    //                         }
    //                         $x['expected_date'] = date('d-m-y',strtotime($expectedDate));
    //                     }
    //                 }else{
    //                     $x['remarks'] = 'Missed Target';
    //                     $x['remarks_class'] = '#ff7e79';
    //                 }
    //             }else{
    //                 $x['remarks'] = '';
    //                 $x['remarks_class'] = '#fff';
    //             }

    //             if($x['out'] > 0)
    //             {
    //                 $o[] = $x;
    //             }elseif ($x['wip'] > 0) {
    //                 if($x['wip']/$x['total_in'] * 100 >= 3)
    //                 {
    //                     if(date('Y-m-d',strtotime($x['po_ex_fty'])) >= date('Y-m-d',strtotime($productionDate.' -7 days')))
    //                     {
    //                         if($x['cutting_qty'] > 0)
    //                         {
    //                             if(round($x['shipped_qty']/$x['cutting_qty'] * 100) < 98)
    //                             {
    //                                 $o[] = $x;
    //                             }else{
    //                                 $o[] = $x;
    //                                 $x['remarks'] =  'Not Shipped Yet';
    //                                 $x['remarks_class'] = '';
    //                             }
    //                         }
    //                     }
    //                 }

    //             }

    //         } else {
    //             $x = $v->toArray()[0];
    //             if (intval($x['total_in']) == 0) {
    //                 $x['wip'] = 0 - intval($x['total_out']);
    //             }
    //             if (intval($x['total_out']) == 0) {
    //                 $x['wip'] = intval($x['total_in']);
    //             }
    //             if ($x['in'] == 0) {
    //                 $x['remarks'] = 'Finishing Pending';
    //                 $x['remarks_class'] = '#ffae75';
    //             }
    //             $x['expected_date'] = null;
    //             $cdate = date('Y-m-d');
    //             if($x['wip'] > 0)
    //             {
    //                 if ($x['tolarance_date'] > $cdate) {
    //                     if ($x['in'] > 0) {
    //                         $days = ceil($x['wip'] / $x['in']);
    //                         $expectedDate =  date('Y-m-d',strtotime($cdate.' +'.$days.' days'));
    //                         $x['expected_date'] = date('Y-m-d',strtotime($expectedDate));
    //                         if ($x['expected_date'] <= $x['tolarance_date']) {
    //                             $x['remarks'] = '';
    //                             $x['remarks_class'] = '#fff';
    //                         }else{
    //                             $x['remarks'] = 'Projected Shipment Target Miss';
    //                             $x['remarks_class'] = '#ff7e79';
    //                         }
    //                     }
    //                 }else{
    //                     $x['remarks'] = 'Missed Target';
    //                     $x['remarks_class'] = '#ff7e79';
    //                 }
    //             }else{
    //                 $x['remarks'] = '';
    //                 $x['remarks_class'] = '#fff';
    //             }

    //             if($x['out'] > 0)
    //             {
    //                 $o[] = $x;
    //             }elseif ($x['wip'] > 0) {
    //                 if($x['wip']/$x['total_in'] * 100 >= 3)
    //                 {
    //                     if(date('Y-m-d',strtotime($x['po_ex_fty'])) >= date('Y-m-d',strtotime($productionDate.' -7 days')))
    //                     {
    //                         if($x['cutting_qty'] > 0)
    //                         {
    //                             if(round($x['shipped_qty']/$x['cutting_qty'] * 100) < 98)
    //                             {
    //                                 $o[] = $x;
    //                             }else{
    //                                 $o[] = $x;
    //                                 $x['remarks'] =  'Not Shipped Yet';
    //                                 $x['remarks_class'] = '';
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     });

    //     unset($data);

    //     $d = [];
    //     $o = collect($o)->groupBy(['floor_id', 'line_id']);

    //     $o->map(function($f, $fk) use (&$d) {
    //         $floor_in_total = 0;
    //         $floor_out_total = 0;
    //         $floor_total_in_total = 0;
    //         $floor_total_out_total = 0;
    //         $floor_wip_total = 0;
    //         $f->map(function($l, $lk) use (&$d, &$floor_in_total, &$floor_out_total, &$floor_total_in_total, &$floor_total_out_total, &$floor_wip_total) {
    //             $l->map(function ($dp) use (&$d) {
    //                 array_push($d, $dp);
    //             });
    //             $in = $l->sum('in');
    //             $floor_in_total += $in;

    //             $out = $l->sum('out');
    //             $floor_out_total += $out;

    //             $total_in = $l->sum('total_in');
    //             $floor_total_in_total += $total_in;

    //             $total_out = $l->sum('total_out');
    //             $floor_total_out_total += $total_out;

    //             $wip = $l->sum('wip');
    //             $floor_wip_total += $wip;

    //             array_push($d, [
    //                 'type' => 'line_total',
    //                 'line_name' => $l->first()['line'],
    //                 'line_id' => $l->first()['line_id'],
    //                 'in' => $in,
    //                 'out' => $out,
    //                 'total_in' => $total_in,
    //                 'total_out' => $total_out,
    //                 'wip' => $wip,
    //                 'total_buyer' => collect($l)->unique('buyer')->count(),
    //                 'total_style' => collect($l)->unique('style')->count(),
    //                 'total_po' => collect($l)->unique('po_id')->count(),
    //                 'total_clr' => collect($l)->unique('clr')->count(),
    //                 'total_clr_qty' => collect($l)->sum('clr_qty'),
    //             ]);
    //         });
    //         array_push($d, [
    //             'type' => 'floor_total',
    //             'floor_name' => $f->first()->first()['floor'],
    //             'floor_id' => $f->first()->first()['floor_id'],
    //             'in' => $floor_in_total,
    //             'out' => $floor_out_total,
    //             'total_in' => $floor_total_in_total,
    //             'total_out' => $floor_total_out_total,
    //             'wip' => $floor_wip_total
    //         ]);
    //     });

    //     // get and stuffing ref po
    //     $poIds = collect($d)->pluck('po_id')->unique()->toArray();

    //     $tree = [];
    //     if (count($poIds) > 0) {
    //         $refPos = DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.ref_po_id', 'po.ref_po_no')->whereIn('po.ref_po_id', $poIds)->get()->groupBy('ref_po_id')->map(function ($v, $k) use (&$tree) {
    //             $tree[$k] = implode(', ', $v->pluck('po_no')->unique()->toArray());
    //         });
    //     }

    //     $d = collect($d)->map(function ($row) use ($tree) {
    //         $row['ref_pos'] = isset($row['po_id']) && isset($tree[$row['po_id']]) ? $tree[$row['po_id']] : null;

    //         return $row;
    //     })->toArray();
    //     // end of get and stuffing ref po

    //     unset($o);

    //     $onlyFloorTotal = collect($d)->filter(function($a) {
    //         return $a['type'] == 'floor_total';
    //     });
    //     $grand_in = $onlyFloorTotal->sum('in');
    //     $grand_out = $onlyFloorTotal->sum('out');
    //     $grand_in_total = $onlyFloorTotal->sum('total_in');
    //     $grand_out_total = $onlyFloorTotal->sum('total_out');
    //     $grand_wip = $onlyFloorTotal->sum('wip');
    //     // dd($d);

    //     array_push($d, [
    //         'type' => 'grand_total',
    //         'in' => $grand_in,
    //         'out' => $grand_out,
    //         'total_in' => $grand_in_total,
    //         'total_out' => $grand_out_total,
    //         'wip' => $grand_wip
    //     ]);

    //     $unitName = DB::table('hr_unit')
    //         ->where('hr_unit_id',$unitId)
    //         ->first()->hr_unit_name;


    //     if($request->floor_id==null){
    //         $floorName = 'ALL FlOORS';
    //     }
    //     else{
    //         $floorName = DB::table('hr_floor')
    //         ->where('hr_floor_id',$floorId)
    //         ->first()->hr_floor_name;
    //     }

    //     $heading =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];

    //     $byQr = DB::table('production_output_actions as pa')
    //                 ->select('dp.po_id', 'pa.hr_line_id', DB::raw("count(`pa`.`id`) as total"))
    //                 ->join('daily_productions as dp', 'dp.id', 'pa.daily_production_id')
    //                 // ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
    //                 ->join('hr_line as l', 'l.hr_line_id', 'pa.hr_line_id')
    //                 ->where('l.opr_id', $oprId)
    //                 ->where('dp.prod_unit_id', $request->unit_id)
    //                 ->where('dp.status', 'Out')
    //                 ->where('pa.production_date', $request->production_date)->groupBy('dp.po_id')->get();

    //     // dd($byQr);

    //     $data = [
    //         'type' => 'success',
    //         'heading' => $heading,
    //         'value' => $d,
    //         'by_qr' => $byQr->toArray()
    //     ];

    //     if (isset($action) && $action == 'excel') {
    //         return Excel::download(new FinishingWIPReportExcel($d, $heading), 'finishing-wip-report.xlsx');
    //     }

    //     return response()->json($data);
    // }

    public function report2(Request $request)
    {
        // Validation
        if (!$request->has('unit_id') || intval($request->unit_id) == 0) {
            throw new UserDisplayableException('Unit required.');
        }

        if (!$request->has('production_date')) {
            throw new UserDisplayableException('Production date required.');
        }

        if ($request->has('floor_id') && $request->floor_id != '' && intval($request->floor_id) == 0) {
            throw new UserDisplayableException('Valid floor required.');
        }

        // Setting input variables
        $productionDate = $request->production_date;
        $unitId = intval($request->unit_id);
        $floorId = intval($request->floor_id);
        $action = $request->action;
        // $purchase_orders = DB::table('mr_purchase_order')
        // ->where('po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date. ' -7 days')))
        // ->select('po_id','po_ex_fty','po_no')
        // ->get()->keyBy('po_id');
        // $po_ids = collect($purchase_orders)->pluck('po_id')->all();

        $oprId = 3; // sewing id

        // $todaysProductions = DB::table('daily_productions as dp')
        //                         ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
        //                         ->join('hr_line as l', 'l.hr_line_id', 'pt.hr_line_id')
        //                         ->where('l.opr_id', $oprId)
        //                         ->where('dp.prod_date', $productionDate)
        //                         ->where('dp.prod_unit_id', $unitId)
        //                         ->where('dp.mr_operation_type_id', $oprId)
        //                         ->get();
        // dd($todaysProductions);

        // today production
        $todaysProduction = DB::table('daily_productions as dp')
                                ->select('f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 's.stl_no', 'o.order_code', 'p.po_no', 'p.po_qty', 'p.po_ex_fty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty', 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"))
                                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                                ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'pt.hr_floor_id')
                                ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
                                ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
                                ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
                                ->where('prod_date', $productionDate)
                                ->where('mr_operation_type_id', $oprId)
                                ->where('prod_unit_id', $unitId);
                                // ->when($request->buyer_id, function($q) use ($request){
                                //     $q->where('o.mr_buyer_b_id',$request->buyer_id);
                                // })
                                // ->when($request->stl_id, function($q) use ($request){
                                //     $q->where('dp.stl_id',$request->stl_id);
                                // })
                                // ->when($request->order_id, function($q) use ($request){
                                //     $q->where('dp.order_id',$request->order_id);
                                // })
                                // ->when($request->po_no, function($q) use ($request){
                                //     $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                // })
                                // ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                //     $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                // });
                                // ->whereIn('dp.po_id',$po_ids);

        if ($floorId != 0) {
            $todaysProduction = $todaysProduction->where('pt.hr_floor_id', $floorId);
        }

        $todaysProduction = $todaysProduction->orderBy('line_serial')->get()->groupBy(['group_key']);

        $lockPo = DB::table('daily_productions as dp')
                ->select('pt.hr_line_id','dp.po_id', 'dp.prod_date', DB::raw("CONCAT_WS('-',dp.po_id, dp.pt_daily_line_target_id) as key_prod"), DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"))
                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                ->where('dp.prod_date', '<',  $productionDate)
                ->where('dp.out_status', 1)
                // ->whereIn('dp.po_id',$po_ids)
                ->get()
                ->keyBy('po_line_key');

        // All till yesterday
        $allTillYesterday = DB::table('daily_productions as dp')
                                    ->select('pt.id as pt_id', 'dp.prod_date', 'f.hr_floor_id', 'f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 'b.b_id', 'b.b_shortname', 's.stl_no', 'o.order_code', 'p.po_id', 'p.po_no', 'p.po_ex_fty', 'p.po_qty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty', 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"), DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id) as group_key_l"))
                                    ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'pt.hr_floor_id')
                                    ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
                                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
                                    ->leftJoin('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
                                    ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
                                    ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
                                    ->where('prod_date', '<=', $productionDate)
                                    ->where('mr_operation_type_id', $oprId)
                                    ->where('prod_unit_id', $unitId);
                                    // ->when($request->buyer_id, function($q) use ($request){
                                    //     $q->where('o.mr_buyer_b_id',$request->buyer_id);
                                    // })
                                    // ->when($request->stl_id, function($q) use ($request){
                                    //     $q->where('dp.stl_id',$request->stl_id);
                                    // })
                                    // ->when($request->order_id, function($q) use ($request){
                                    //     $q->where('dp.order_id',$request->order_id);
                                    // })
                                    // ->when($request->po_no, function($q) use ($request){
                                    //     $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                    // })
                                    // ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                    //     $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                    // });
                                    // ->where('p.po_ex_fty','>=',date('Y-m-d',strtotime($productionDate.' -7 days')));
                                    // ->whereIn('dp.po_id',$po_ids);

        if ($floorId != 0) {
            $allTillYesterday = $allTillYesterday->where('pt.hr_floor_id', $floorId);
        }

        $allTillYesterday = $allTillYesterday->orderBy('line_serial')->get();


        $allTillYesterday =  collect($allTillYesterday)->filter(function ($value) use ($productionDate, $lockPo) {
            if (intval($value->prod_qty) == 0) {
                return false;
            }

            return true;
        });

        $allTillYesterday = collect($allTillYesterday)->filter(function ($value) use ($lockPo) {
            $lockData = $lockPo[$value->po_id . '-' . $value->hr_line_id] ?? '';

            if ($lockData == "") {
                return true;
            }

            return false;
        });
        // $getPacking = DB::table('mbm_production.pr_challan_child as pc')
        // ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
        // ->where([['pm.unit_id', $unitId],['pm.challan_type',0]])
        // ->whereIn('pc.po_id',collect($allTillYesterday)->pluck('po_id')->all())
        // ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
        // ->groupBy('pc.po_id')
        // ->get()
        // ->pluck('ship_qty', 'po_id');
        // $getCutting = DB::table('daily_productions')

        // ->where([['prod_unit_id', $unitId],['mr_operation_type_id',1],['status','Out']])
        // ->whereIn('po_id',collect($allTillYesterday)->pluck('po_id')->all())
        // ->selectRaw("po_id,SUM(prod_qty) as cutting_qty")
        // ->groupBy('po_id')
        // ->get()
        // ->pluck('cutting_qty', 'po_id');
        unset($lockPo);

        $allTillYesterday = $allTillYesterday->groupBy(['hr_floor_id', 'hr_line_id','po_id','clr_id','status']);

        $data = [];

        $allTillYesterday->map(function($floor, $floorKey) use (&$data, $todaysProduction) {
            $floor->map(function($line, $lineKey) use (&$data, $floorKey, $todaysProduction) {
                $line->map(function($po, $poKey) use (&$data, $floorKey, $lineKey, $todaysProduction) {
                    $po->map(function($color, $colorKey) use (&$data, $floorKey, $lineKey, $poKey, $todaysProduction) {
                        $color->map(function($status, $statusKey) use (&$data, $floorKey, $lineKey, $poKey, $colorKey, $todaysProduction) {
                            $total = $status->map(function($dp) {
                                $dp->prod_qty = intval($dp->prod_qty);

                                return $dp;
                            })->sum('prod_qty');

                            $r = count($data);

                            $tolarance = date('Y-m-d',strtotime($status->first()->po_ex_fty. ' -3 days'));
                            $po_id = $status->first()->po_id;
                            $data[$r] = [
                                'type' => 'regular',
                                'line_serial' => $status->first()->line_serial,
                                'floor' => $status->first()->hr_floor_name,
                                'floor_id' => $status->first()->hr_floor_id,
                                'line' => $status->first()->hr_line_name,
                                'line_id' => $status->first()->hr_line_id,
                                'buyer' => $status->first()->b_shortname,
                                'style' => $status->first()->stl_no,
                                'order' => $status->first()->order_code,
                                'po_id' => $po_id,
                                'po' => $status->first()->po_no,
                                'po_ex_fty' => date('d-m-y',strtotime($status->first()->po_ex_fty)),
                                'tolarance_date' => $tolarance,
                                'clr' => $status->first()->clr_name,
                                'clr_qty' => $status->first()->po_qty,
                                'group_key' => $status->first()->group_key,
                                'group_key_l' => $status->first()->group_key_l,
                                'in' => 0,
                                'out' => 0,
                                'total_in' => 0,
                                'total_out' => 0,
                            ];

                            if (isset($todaysProduction->toArray()[$status->first()->group_key])) {
                                $data[$r][strtolower($statusKey)] = intval($todaysProduction->toArray()[$status->first()->group_key][0]->prod_qty);
                            }

                            $data[$r]['total_'.strtolower($statusKey)] = $total;
                        });
                    });
                });

            });
        });

        unset($allTillYesterday);

        $o = [];
        collect($data)->groupBy('group_key_l')->map(function($v, $k) use(&$o,$productionDate) {
            if (count($v->toArray()) > 1) {
                $x = $v->toArray()[0];
                if ($x['in'] < $v->toArray()[1]['in']) {
                    $x['in'] = $v->toArray()[1]['in'];
                }
                if ($x['out'] < $v->toArray()[1]['out']) {
                    $x['out'] = $v->toArray()[1]['out'];
                }
                if ($x['total_in'] < $v->toArray()[1]['total_in']) {
                    $x['total_in'] = $v->toArray()[1]['total_in'];
                }
                if ($x['total_out'] < $v->toArray()[1]['total_out']) {
                    $x['total_out'] = $v->toArray()[1]['total_out'];
                }

                $x['wip'] = $x['total_in'] - $x['total_out'];
                if ($x['in'] == 0) {
                    $x['remarks'] = 'Finishing Pending';
                    $x['remarks_class'] = '#ffae75';
                }
                $x['expected_date'] = null;
                $cdate = date('Y-m-d');
                // if($x['wip'] > 0)
                // {
                //     if ($x['tolarance_date'] > $cdate) {
                //         if ($x['in'] > 0) {
                //             $days = ceil($x['wip'] / $x['in']);
                //             $expectedDate =  date('Y-m-d',strtotime($cdate.' +'.$days.' days'));

                //             if ($expectedDate <= $x['tolarance_date']) {
                //                 $x['remarks'] = '';
                //                 $x['remarks_class'] = '#fff';
                //             }else{
                //                 $x['remarks'] = 'Projected Shipment Target Miss';
                //                 $x['remarks_class'] = '#ff7e79';
                //             }
                //             $x['expected_date'] = date('d-m-y',strtotime($expectedDate));
                //         }
                //     }else{
                //         $x['remarks'] = 'Missed Target';
                //         $x['remarks_class'] = '#ff7e79';
                //     }
                // }else{
                //     $x['remarks'] = '';
                //     $x['remarks_class'] = '#fff';
                // }
                // if($x['po_ex_fty'] <= date('Y-m-d',strtotime($productionDate.' -7 days')))
                // if($x['shipped_qty'] > 0)
                // {
                //     if(round($x['shipped_qty']/$x['clr_qty'] * 100) < 98)
                //     {
                //         if($x['out'] > 0)
                //         {
                //             $o[] = $x;
                //         }elseif ($x['wip'] > 0) {
                //             $o[] = $x;
                //         }

                //     }
                // }else{

                //     if(empty($x['remarks']))
                //     {
                //         $x['remarks'] =  'Not Shipped Yet';
                //         $x['remarks_class'] = '';
                //     }
                    // if($x['out'] > 0)
                    // {
                    //     $o[] = $x;
                    // }elseif ($x['wip'] > 0) {
                    //     if(date('Y-m-d',strtotime($x['po_ex_fty'])) >= date('Y-m-d',strtotime($productionDate.' -7 days')))
                    //     {
                    //         if($x['cutting_qty'] > 0)
                    //         {
                    //             if(round($x['shipped_qty']/$x['cutting_qty'] * 100) < 98)
                    //             {
                    //                 $o[] = $x;
                    //             }else{
                    //                 $o[] = $x;
                    //                 $x['remarks'] =  'Not Shipped Yet';
                    //                 $x['remarks_class'] = '';
                    //             }
                    //         }


                    //     }

                    // }
                // }
                $o[] = $x;
            } else {
                $x = $v->toArray()[0];
                if (intval($x['total_in']) == 0) {
                    $x['wip'] = 0 - intval($x['total_out']);
                }
                if (intval($x['total_out']) == 0) {
                    $x['wip'] = intval($x['total_in']);
                }
                if ($x['in'] == 0) {
                    $x['remarks'] = 'Finishing Pending';
                    $x['remarks_class'] = '#ffae75';
                }
                $x['expected_date'] = null;
                $cdate = date('Y-m-d');
                // if($x['wip'] > 0)
                // {
                //     if ($x['tolarance_date'] > $cdate) {
                //         if ($x['in'] > 0) {
                //             $days = ceil($x['wip'] / $x['in']);
                //             $expectedDate =  date('Y-m-d',strtotime($cdate.' +'.$days.' days'));
                //             $x['expected_date'] = date('Y-m-d',strtotime($expectedDate));
                //             if ($x['expected_date'] <= $x['tolarance_date']) {
                //                 $x['remarks'] = '';
                //                 $x['remarks_class'] = '#fff';
                //             }else{
                //                 $x['remarks'] = 'Projected Shipment Target Miss';
                //                 $x['remarks_class'] = '#ff7e79';
                //             }
                //         }
                //     }else{
                //         $x['remarks'] = 'Missed Target';
                //         $x['remarks_class'] = '#ff7e79';
                //     }
                // }else{
                //     $x['remarks'] = '';
                //     $x['remarks_class'] = '#fff';
                // }
                // if($x['shipped_qty'] > 0)
                // {
                //     if(round($x['shipped_qty']/$x['clr_qty'] * 100) < 98)
                //     {
                //         if($x['out'] > 0)
                //         {
                //             $o[] = $x;
                //         }elseif ($x['wip'] > 0) {
                //             $o[] = $x;
                //         }
                //     }
                // }else{
                //     if(empty($x['remarks']))
                //     {
                //         $x['remarks'] =  'Not Shipped Yet';
                //         $x['remarks_class'] = '';
                //     }

                    // if($x['out'] > 0)
                    // {
                    //     $o[] = $x;
                    // }elseif ($x['wip'] > 0) {
                    //     if(date('Y-m-d',strtotime($x['po_ex_fty'])) >= date('Y-m-d',strtotime($productionDate.' -7 days')))
                    //     {
                    //         if($x['cutting_qty'] > 0)
                    //         {
                    //             if(round($x['shipped_qty']/$x['cutting_qty'] * 100) < 98)
                    //             {
                    //                 $o[] = $x;
                    //             }else{
                    //                 $o[] = $x;
                    //                 $x['remarks'] =  'Not Shipped Yet';
                    //                 $x['remarks_class'] = '';
                    //             }
                    //         }

                    //     }
                    // }
                // }
                $o[] = $x;
            }
        });

        unset($data);

        $d = [];
        $o = collect($o)->groupBy(['floor_id', 'line_id']);

        $o->map(function($f, $fk) use (&$d) {
            $floor_in_total = 0;
            $floor_out_total = 0;
            $floor_total_in_total = 0;
            $floor_total_out_total = 0;
            $floor_wip_total = 0;
            $f->map(function($l, $lk) use (&$d, &$floor_in_total, &$floor_out_total, &$floor_total_in_total, &$floor_total_out_total, &$floor_wip_total) {
                $l->map(function ($dp) use (&$d) {
                    array_push($d, $dp);
                });
                $in = $l->sum('in');
                $floor_in_total += $in;

                $out = $l->sum('out');
                $floor_out_total += $out;

                $total_in = $l->sum('total_in');
                $floor_total_in_total += $total_in;

                $total_out = $l->sum('total_out');
                $floor_total_out_total += $total_out;

                $wip = $l->sum('wip');
                $floor_wip_total += $wip;

                array_push($d, [
                    'type' => 'line_total',
                    'line_name' => $l->first()['line'],
                    'line_id' => $l->first()['line_id'],
                    'in' => $in,
                    'out' => $out,
                    'total_in' => $total_in,
                    'total_out' => $total_out,
                    'wip' => $wip,
                    'total_buyer' => collect($l)->unique('buyer')->count(),
                    'total_style' => collect($l)->unique('style')->count(),
                    'total_po' => collect($l)->unique('po_id')->count(),
                    'total_clr' => collect($l)->unique('clr')->count(),
                    'total_clr_qty' => collect($l)->sum('clr_qty'),
                ]);
            });
            array_push($d, [
                'type' => 'floor_total',
                'floor_name' => $f->first()->first()['floor'],
                'floor_id' => $f->first()->first()['floor_id'],
                'in' => $floor_in_total,
                'out' => $floor_out_total,
                'total_in' => $floor_total_in_total,
                'total_out' => $floor_total_out_total,
                'wip' => $floor_wip_total
            ]);
        });

        unset($o);

        $onlyFloorTotal = collect($d)->filter(function($a) {
            return $a['type'] == 'floor_total';
        });
        $grand_in = $onlyFloorTotal->sum('in');
        $grand_out = $onlyFloorTotal->sum('out');
        $grand_in_total = $onlyFloorTotal->sum('total_in');
        $grand_out_total = $onlyFloorTotal->sum('total_out');
        $grand_wip = $onlyFloorTotal->sum('wip');
        // dd($d);

        array_push($d, [
            'type' => 'grand_total',
            'in' => $grand_in,
            'out' => $grand_out,
            'total_in' => $grand_in_total,
            'total_out' => $grand_out_total,
            'wip' => $grand_wip
        ]);

        $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$unitId)
            ->first()->hr_unit_name;


        if($request->floor_id==null){
            $floorName = 'ALL FlOORS';
        }
        else{
            $floorName = DB::table('hr_floor')
            ->where('hr_floor_id',$floorId)
            ->first()->hr_floor_name;
        }

        $heading =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];

        $byQr = DB::table('production_output_actions as pa')
                    ->select('dp.po_id', 'pa.hr_line_id', DB::raw("count(`pa`.`id`) as total"))
                    ->join('daily_productions as dp', 'dp.id', 'pa.daily_production_id')
                    // ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->join('hr_line as l', 'l.hr_line_id', 'pa.hr_line_id')
                    ->where('l.opr_id', $oprId)
                    ->where('dp.prod_unit_id', $request->unit_id)
                    ->where('dp.status', 'Out')
                    ->where('pa.production_date', $request->production_date)->groupBy('dp.po_id')->get();

        // dd($byQr);

        $data = [
            'type' => 'success',
            'heading' => $heading,
            'value' => $d,
            'by_qr' => $byQr->toArray()
        ];

        if (isset($action) && $action == 'excel') {
            return Excel::download(new FinishingWIPReportExcel($d, $heading), 'finishing-wip-report.xlsx');
        }

        return response()->json($data);
    }



    public function projectionReport(Request $request)
    {
        // Validation
        if (!$request->has('unit_id') || intval($request->unit_id) == 0) {
            throw new UserDisplayableException('Unit required.');
        }

        if (!$request->has('production_date')) {
            throw new UserDisplayableException('Production date required.');
        }

        if ($request->has('floor_id') && $request->floor_id != '' && intval($request->floor_id) == 0) {
            throw new UserDisplayableException('Valid floor required.');
        }

        // Setting input variables
        $productionDate = $request->production_date;
        $unitId = intval($request->unit_id);
        $floorId = intval($request->floor_id);
        $action = $request->action;
        $purchase_orders = DB::table('mr_purchase_order')
        ->whereRaw("DATE_ADD(po_ex_fty, INTERVAL 7 DAY) >= ?", [date('Y-m-d')])
        ->select('po_id','po_ex_fty','po_no')
        ->get()->keyBy('po_id');
        $po_ids = collect($purchase_orders)->pluck('po_id')->all();
        // variables
        $oprId = 3; // sewing id

        // $todaysProductions = DB::table('daily_productions as dp')
        //                         ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
        //                         ->join('hr_line as l', 'l.hr_line_id', 'pt.hr_line_id')
        //                         ->where('l.opr_id', $oprId)
        //                         ->where('dp.prod_date', $productionDate)
        //                         ->where('dp.prod_unit_id', $unitId)
        //                         ->where('dp.mr_operation_type_id', $oprId)
        //                         ->get();
        // dd($todaysProductions);

        // today production
        $todaysProduction = DB::table('daily_productions as dp')
                                ->select('f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 's.stl_no', 'o.order_code', 'p.po_no', 'p.po_qty', 'p.po_ex_fty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty', 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"))
                                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                                ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'pt.hr_floor_id')
                                ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
                                ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
                                ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
                                ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
                                ->where('prod_date', $productionDate)
                                ->where('mr_operation_type_id', $oprId)
                                ->where('prod_unit_id', $unitId)
                                ->whereIn('dp.po_id',$po_ids);

        if ($floorId != 0) {
            $todaysProduction = $todaysProduction->where('pt.hr_floor_id', $floorId);
        }

        $todaysProduction = $todaysProduction->orderBy('line_serial')->get()->groupBy(['group_key']);

        $lockPo = DB::table('daily_productions as dp')
                ->select('pt.hr_line_id','dp.po_id', 'dp.prod_date', DB::raw("CONCAT_WS('-',dp.po_id, dp.pt_daily_line_target_id) as key_prod"), DB::raw("CONCAT_WS('-',dp.po_id, pt.hr_line_id) as po_line_key"))
                ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                ->where('dp.prod_date', '<',  $productionDate)
                ->where('dp.out_status', 1)
                ->whereIn('dp.po_id',$po_ids)
                ->get()
                ->keyBy('po_line_key');

        // All till yesterday
        $allTillYesterday = DB::table('daily_productions as dp')
                                    ->select('pt.id as pt_id', 'dp.prod_date', 'f.hr_floor_id', 'f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 'b.b_id', 'b.b_shortname', 's.stl_no', 'o.order_code', 'p.po_id', 'p.po_no', 'p.po_ex_fty', 'p.po_qty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty', 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"), DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id) as group_key_l"))
                                    ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                    ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
                                    ->leftJoin('hr_floor as f', 'f.hr_floor_id', 'pt.hr_floor_id')
                                    ->leftJoin('mr_style as s', 's.stl_id', 'dp.stl_id')
                                    ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
                                    ->leftJoin('mr_buyer as b', 'b.b_id', 'o.mr_buyer_b_id')
                                    ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
                                    ->leftJoin('mr_material_color as c', 'c.clr_id', 'dp.clr_id')
                                    ->where('prod_date', '<=', $productionDate)
                                    ->where('mr_operation_type_id', $oprId)
                                    ->where('prod_unit_id', $unitId)
                                    ->whereIn('dp.po_id',$po_ids);

        if ($floorId != 0) {
            $allTillYesterday = $allTillYesterday->where('pt.hr_floor_id', $floorId);
        }

        $allTillYesterday = $allTillYesterday->orderBy('line_serial')->get();


        $allTillYesterday =  collect($allTillYesterday)->filter(function ($value) use ($productionDate, $lockPo) {
            if (intval($value->prod_qty) == 0) {
                return false;
            }

            return true;
        });

        $allTillYesterday = collect($allTillYesterday)->filter(function ($value) use ($lockPo) {
            $lockData = $lockPo[$value->po_id . '-' . $value->hr_line_id] ?? '';

            if ($lockData == "") {
                return true;
            }

            return false;
        });

        unset($lockPo);

        $allTillYesterday = $allTillYesterday->groupBy(['hr_floor_id', 'hr_line_id','po_id','clr_id','status']);

        $data = [];

        $allTillYesterday->map(function($floor, $floorKey) use (&$data, $todaysProduction) {
            $floor->map(function($line, $lineKey) use (&$data, $floorKey, $todaysProduction) {
                $line->map(function($po, $poKey) use (&$data, $floorKey, $lineKey, $todaysProduction) {
                    $po->map(function($color, $colorKey) use (&$data, $floorKey, $lineKey, $poKey, $todaysProduction) {
                        $color->map(function($status, $statusKey) use (&$data, $floorKey, $lineKey, $poKey, $colorKey, $todaysProduction) {
                            $total = $status->map(function($dp) {
                                $dp->prod_qty = intval($dp->prod_qty);

                                return $dp;
                            })->sum('prod_qty');

                            $r = count($data);

                            $tolarance = date('Y-m-d',strtotime($status->first()->po_ex_fty. ' -3 days'));

                            $data[$r] = [
                                'type' => 'regular',
                                'line_serial' => $status->first()->line_serial,
                                'floor' => $status->first()->hr_floor_name,
                                'floor_id' => $status->first()->hr_floor_id,
                                'line' => $status->first()->hr_line_name,
                                'line_id' => $status->first()->hr_line_id,
                                'buyer' => $status->first()->b_shortname,
                                'style' => $status->first()->stl_no,
                                'order' => $status->first()->order_code,
                                'po_id' => $status->first()->po_id,
                                'po' => $status->first()->po_no,
                                'po_ex_fty' => date('d-m-y',strtotime($status->first()->po_ex_fty)),
                                'tolarance_date' => $tolarance,
                                'clr' => $status->first()->clr_name,
                                'clr_qty' => $status->first()->po_qty,
                                'group_key' => $status->first()->group_key,
                                'group_key_l' => $status->first()->group_key_l,
                                'in' => 0,
                                'out' => 0,
                                'total_in' => 0,
                                'total_out' => 0
                            ];

                            if (isset($todaysProduction->toArray()[$status->first()->group_key])) {
                                $data[$r][strtolower($statusKey)] = intval($todaysProduction->toArray()[$status->first()->group_key][0]->prod_qty);
                            }

                            $data[$r]['total_'.strtolower($statusKey)] = $total;
                        });
                    });
                });

            });
        });

        unset($allTillYesterday);

        $o = [];
        collect($data)->groupBy('group_key_l')->map(function($v, $k) use(&$o) {
            if (count($v->toArray()) > 1) {
                $x = $v->toArray()[0];
                if ($x['in'] < $v->toArray()[1]['in']) {
                    $x['in'] = $v->toArray()[1]['in'];
                }
                if ($x['out'] < $v->toArray()[1]['out']) {
                    $x['out'] = $v->toArray()[1]['out'];
                }
                if ($x['total_in'] < $v->toArray()[1]['total_in']) {
                    $x['total_in'] = $v->toArray()[1]['total_in'];
                }
                if ($x['total_out'] < $v->toArray()[1]['total_out']) {
                    $x['total_out'] = $v->toArray()[1]['total_out'];
                }

                $x['wip'] = $x['total_in'] - $x['total_out'];
                if ($x['in'] == 0) {
                    $x['remarks'] = 'Finishing Pending';
                    $x['remarks_class'] = '#ffae75';
                }
                $x['expected_date'] = null;
                $cdate = date('Y-m-d');
                if($x['wip'] > 0)
                {
                    if ($x['tolarance_date'] > $cdate) {
                        if ($x['in'] > 0) {
                            $days = ceil($x['wip'] / $x['in']);
                            $expectedDate =  date('Y-m-d',strtotime($cdate.' +'.$days.' days'));

                            if ($expectedDate <= $x['tolarance_date']) {
                                $x['remarks'] = '';
                                $x['remarks_class'] = '#fff';
                            }else{
                                $x['remarks'] = 'Projected Shipment Target Miss';
                                $x['remarks_class'] = '#ff7e79';
                            }
                            $x['expected_date'] = date('d-m-y',strtotime($expectedDate));
                        }
                    }else{
                        $x['remarks'] = 'Missed Target';
                        $x['remarks_class'] = '#ff7e79';
                    }
                }else{
                    $x['remarks'] = '';
                    $x['remarks_class'] = '#fff';
                }
                $o[] = $x;
            } else {
                $x = $v->toArray()[0];
                if (intval($x['total_in']) == 0) {
                    $x['wip'] = 0 - intval($x['total_out']);
                }
                if (intval($x['total_out']) == 0) {
                    $x['wip'] = intval($x['total_in']);
                }
                if ($x['in'] == 0) {
                    $x['remarks'] = 'Finishing Pending';
                    $x['remarks_class'] = '#ffae75';
                }
                $x['expected_date'] = null;
                $cdate = date('Y-m-d');
                if($x['wip'] > 0)
                {
                    if ($x['tolarance_date'] > $cdate) {
                        if ($x['in'] > 0) {
                            $days = ceil($x['wip'] / $x['in']);
                            $expectedDate =  date('Y-m-d',strtotime($cdate.' +'.$days.' days'));
                            $x['expected_date'] = date('Y-m-d',strtotime($expectedDate));
                            if ($x['expected_date'] <= $x['tolarance_date']) {
                                $x['remarks'] = '';
                                $x['remarks_class'] = '#fff';
                            }else{
                                $x['remarks'] = 'Projected Shipment Target Miss';
                                $x['remarks_class'] = '#ff7e79';
                            }
                        }
                    }else{
                        $x['remarks'] = 'Missed Target';
                        $x['remarks_class'] = '#ff7e79';
                    }
                }else{
                    $x['remarks'] = '';
                    $x['remarks_class'] = '#fff';
                }
                $o[] = $x;
            }
        });

        unset($data);

        $d = [];
        $o = collect($o)->groupBy(['floor_id', 'line_id']);

        $o->map(function($f, $fk) use (&$d) {
            $floor_in_total = 0;
            $floor_out_total = 0;
            $floor_total_in_total = 0;
            $floor_total_out_total = 0;
            $floor_wip_total = 0;
            $f->map(function($l, $lk) use (&$d, &$floor_in_total, &$floor_out_total, &$floor_total_in_total, &$floor_total_out_total, &$floor_wip_total) {
                $l->map(function ($dp) use (&$d) {
                    array_push($d, $dp);
                });
                $in = $l->sum('in');
                $floor_in_total += $in;

                $out = $l->sum('out');
                $floor_out_total += $out;

                $total_in = $l->sum('total_in');
                $floor_total_in_total += $total_in;

                $total_out = $l->sum('total_out');
                $floor_total_out_total += $total_out;

                $wip = $l->sum('wip');
                $floor_wip_total += $wip;

                array_push($d, [
                    'type' => 'line_total',
                    'line_name' => $l->first()['line'],
                    'line_id' => $l->first()['line_id'],
                    'in' => $in,
                    'out' => $out,
                    'total_in' => $total_in,
                    'total_out' => $total_out,
                    'wip' => $wip,
                    'total_buyer' => collect($l)->unique('buyer')->count(),
                    'total_style' => collect($l)->unique('style')->count(),
                    'total_po' => collect($l)->unique('po_id')->count(),
                    'total_clr' => collect($l)->unique('clr')->count(),
                    'total_clr_qty' => collect($l)->sum('clr_qty'),
                ]);
            });
            array_push($d, [
                'type' => 'floor_total',
                'floor_name' => $f->first()->first()['floor'],
                'floor_id' => $f->first()->first()['floor_id'],
                'in' => $floor_in_total,
                'out' => $floor_out_total,
                'total_in' => $floor_total_in_total,
                'total_out' => $floor_total_out_total,
                'wip' => $floor_wip_total
            ]);
        });

        unset($o);

        $onlyFloorTotal = collect($d)->filter(function($a) {
            return $a['type'] == 'floor_total';
        });
        $grand_in = $onlyFloorTotal->sum('in');
        $grand_out = $onlyFloorTotal->sum('out');
        $grand_in_total = $onlyFloorTotal->sum('total_in');
        $grand_out_total = $onlyFloorTotal->sum('total_out');
        $grand_wip = $onlyFloorTotal->sum('wip');
        // dd($d);

        array_push($d, [
            'type' => 'grand_total',
            'in' => $grand_in,
            'out' => $grand_out,
            'total_in' => $grand_in_total,
            'total_out' => $grand_out_total,
            'wip' => $grand_wip
        ]);

        $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$unitId)
            ->first()->hr_unit_name;


        if($request->floor_id==null){
            $floorName = 'ALL FlOORS';
        }
        else{
            $floorName = DB::table('hr_floor')
            ->where('hr_floor_id',$floorId)
            ->first()->hr_floor_name;
        }

        $heading =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];

        $byQr = DB::table('production_output_actions as pa')
                    ->select('dp.po_id', 'pa.hr_line_id', DB::raw("count(`pa`.`id`) as total"))
                    ->join('daily_productions as dp', 'dp.id', 'pa.daily_production_id')
                    // ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->join('hr_line as l', 'l.hr_line_id', 'pa.hr_line_id')
                    ->where('l.opr_id', $oprId)
                    ->where('dp.prod_unit_id', $request->unit_id)
                    ->where('dp.status', 'Out')
                    ->where('pa.production_date', $request->production_date)->groupBy('dp.po_id')->get();

        // dd($byQr);

        $data = [
            'type' => 'success',
            'heading' => $heading,
            'value' => $d,
            'by_qr' => $byQr->toArray()
        ];

        if (isset($action) && $action == 'excel') {
            return Excel::download(new FinishingWIPProjectionReportExcel($d, $heading), 'finishing-wip-projection-report.xlsx');
        }

        return response()->json($data);
    }

    public function download()
    {
        return Storage::download('public/production/report/finishing-wip-report.xlsx', 'finishing-wip-report.xlsx', [
            'Content-Type: application/vnd.ms-excel'
        ]);
    }
}
