<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use App\Exports\DailyProduction\DailyProductionStatusExcel;
use App\Exports\DailyProduction\SewingWIPProjectionReportExcel;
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
use DateInterval;
use DatePeriod;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class SewingWIPReportController extends Controller
{
    private const OPR_TYPE = 2;

    public function index()
    {
        //
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id')
                   ];

          return view('production.sewing-wip-report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }


    public function sewingReport(Request $request)
    {
        $productionDate = $request->production_date;
        $unitId = intval($request->unit_id);
        $action = $request->action;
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
            'h.hr_line_name', 'h.hr_line_id', 'h.serial','h.hr_line_floor_id',
            'o.mr_buyer_b_id as b_id','p.mr_order_entry_order_id as order_id','o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
            'dp.os_order_id','os.os_order_code','os.style','dp.clr_qty',
            'p.po_ex_fty','dp.clr_id','dp.stl_id', 'dp.prod_qty','dp.reject_qty', 'dp.status','sc.is_sewing_close', 'pt.shift',
            DB::raw("CASE WHEN pt.shift = 2 THEN dp.prod_qty ELSE 0 END as night_prod_qty"),
            DB::raw("CASE WHEN pt.shift = 1 THEN dp.prod_qty ELSE 0 END as day_prod_qty"),
            DB::raw("DATE_FORMAT(sc.sewing_close_at,'%Y-%m-%d') as close_date"),
            DB::raw("CONCAT(dp.po_id,'_',p.mr_order_entry_order_id,IFNULL(dp.os_order_id,0)) as po_order_os_order"))
            ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
            ->leftJoin('hr_line as h', 'h.hr_line_id', 'pt.hr_line_id')
             ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'p.mr_order_entry_order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')

            ->leftJoin('po_operation_closes as sc', 'p.po_id', 'sc.po_id')
            ->where('dp.prod_date', '<=', $productionDate)
            ->where('dp.mr_operation_type_id', self::OPR_TYPE)
            ->where('dp.prod_unit_id', $unitId)
            ->where(function ($query) use ($productionDate) {
                $query->whereNull('sc.is_sewing_close') // include rows where no close info
                ->orWhere('sc.is_sewing_close', '<>', 1)
                ->orWhere(function ($q) use ($productionDate) {
                    $q->where('sc.is_sewing_close', '=', 1)
                        ->whereDate('sc.sewing_close_at', '>=', $productionDate);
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
                // $queryProductionData->where('pt.shift', DailyLineTarget::SHIFT_DAY);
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
        // dd($productionData);
        $stlIds = $productionData->pluck('stl_id')->unique()->filter()->all();
        $styles = DB::table('mr_style')->whereIn('stl_id',$stlIds)->pluck('stl_no','stl_id')->toArray();

        $clrIds = $productionData->pluck('clr_id')->unique()->filter()->all();
        $colors = DB::table('mr_material_color')->whereIn('clr_id',$clrIds)->pluck(DB::raw("(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name"),"clr_id")->toArray();

        $floor_wise_data = $productionData->groupBy('hr_line_floor_id')->map(function($f,$floor_id) use ($buyers,$floors,$styles,$colors,$productionDate, $shiftFlag){
            $floor = [
                'id' => $floor_id,
                'name' => $floors[$floor_id] ?? null,
                'lines' => [],
                'total_po_qty' => 0,
                'total_sewing_day_in' => 0,
                'total_sewing_day_out' => 0,
                'total_sewing_in' => 0,
                'total_sewing_out' => 0,
                'total_wip' => 0,
                'total_reject' => 0
            ];
            $lines = $f->groupBy('hr_line_id')->map(function($l,$line_id) use ($buyers,$styles,$colors,$productionDate, $shiftFlag){

                $line = [];
                $line['id'] = $line_id;
                $line['name'] = $l->first()->hr_line_name;
                $line['po_list'] = $l->groupBy('po_order_os_order')->map(function($p) use ($buyers,$styles,$colors,$productionDate, $shiftFlag){

                    $po_data        = $p->first();
                    $day_in         = $p->where('prod_date',$productionDate)->where('status','In')->sum('prod_qty');
                    $day_out        = $p->where('prod_date',$productionDate)->where('status','Out')->sum('prod_qty');
                    $day_night_out  = $p->where('prod_date',$productionDate)->where('status','Out')->sum('night_prod_qty');
                    $total_in       = $p->where('status','In')->sum('prod_qty');
                    $total_out      = $p->where('status','Out')->sum('prod_qty');
                    $total_reject   = $p->where('status','Out')->sum('reject_qty');
                    $wip            = $total_in - ($total_out + $total_reject);
                    if($po_data->is_sewing_close == 1 && $po_data->close_date == $productionDate && $day_in == 0 && $day_out == 0)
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
                $line['total_buyer']            = collect($line['po_list'])->pluck('b_id')->unique()->filter()->count();
                $line['total_style']            = collect($line['po_list'])->pluck('stl_id')->unique()->filter()->count();
                $line['total_order']            = collect($line['po_list'])->pluck('order_id')->unique()->filter()->count();
                $line['total_po']               = collect($line['po_list'])->pluck('id')->unique()->filter()->count();
                $line['total_clr']              = collect($line['po_list'])->pluck('clr_id')->unique()->filter()->count();
                $line['total_po_qty']           = collect($line['po_list'])->sum('po_qty');
                $line['total_sewing_day_in']    = collect($line['po_list'])->sum('day_in');
                $line['total_sewing_day_out']   = collect($line['po_list'])->sum('day_out');
                $line['total_sewing_in']        = collect($line['po_list'])->sum('total_in');
                $line['total_sewing_out']       = collect($line['po_list'])->sum('total_out');
                $line['total_reject']           = collect($line['po_list'])->sum('total_reject');
                $line['total_wip']              = $line['total_sewing_in']-($line['total_sewing_out']+$line['total_reject']);
                $line['expand']                 = false;
                if($line['total_sewing_day_in'] > 0 || $line['total_sewing_day_out'] > 0 || $line['total_wip'] > 0)
                {
                    return $line;
                }
                return null;
            })->filter()->values()->all();
            $floor['lines']                 = $lines;
            $floor['total_po_qty']          = collect($lines)->sum('total_po_qty');
            $floor['total_sewing_day_in']   = collect($lines)->sum('total_sewing_day_in');
            $floor['total_sewing_day_out']  = collect($lines)->sum('total_sewing_day_out');
            $floor['total_sewing_in']       = collect($lines)->sum('total_sewing_in');
            $floor['total_sewing_out']      = collect($lines)->sum('total_sewing_out');
            $floor['total_reject']          = collect($lines)->sum('total_reject');
            $floor['total_wip']             = $floor['total_sewing_in']-($floor['total_sewing_out'] + $floor['total_reject']);
            if($floor['total_sewing_day_in'] > 0 || $floor['total_sewing_day_out'] > 0 || $floor['total_wip'] > 0 ||  $floor['total_reject'] > 0)
            {
                return $floor;
            }
            return null;
        })->filter()->values()->all();
        $data['report_data']            = $floor_wise_data;
        $data['total_po_qty']           = collect($floor_wise_data)->sum('total_po_qty');
        $data['total_sewing_day_in']    = collect($floor_wise_data)->sum('total_sewing_day_in');
        $data['total_sewing_day_out']   = collect($floor_wise_data)->sum('total_sewing_day_out');
        $data['total_sewing_in']        = collect($floor_wise_data)->sum('total_sewing_in');
        $data['total_sewing_out']       = collect($floor_wise_data)->sum('total_sewing_out');
        $data['total_reject']           = collect($floor_wise_data)->sum('total_reject');
        $data['total_wip']              = $data['total_sewing_in']-($data['total_sewing_out']+$data['total_reject']);
        $data['date']                   = date('d-M-Y',strtotime($productionDate));
        $data['unit']                   = DB::table('hr_unit')->where('hr_unit_id',$unitId)->first()->hr_unit_name;
        return response()->json($data);
    }

    public function getDailyProductionDataNew(Request $request)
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

        dd($this->sewingReport($request));
        // $purchase_orders = DB::table('mr_purchase_order')
        // ->where('po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date. ' -7 days')))
        // ->select('po_id','po_ex_fty','po_no')
        // ->get()->keyBy('po_id');
        // $po_ids = collect($purchase_orders)->pluck('po_id')->all();

        $oprId = 2; // sewing id

        // today production
        $todaysProduction = DB::table('daily_productions as dp')
                                ->select('f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 's.stl_no',
                                 'o.order_code', 'p.po_no', 'p.po_qty', 'p.po_ex_fty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty',
                                 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"))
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
                                ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                    $q->where('p.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                });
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
                                    ->select('pt.id as pt_id', 'dp.prod_date', 'f.hr_floor_id', 'f.hr_floor_name',
                                    'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 'b.b_id',
                                     'b.b_shortname', 's.stl_no', 'o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
                                      'p.po_ex_fty','c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty',
                                       'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"), DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id) as group_key_l"))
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
                                    ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                        $q->where('p.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                    });
                                    // ->where('p.po_ex_fty','>=',date('Y-m-d',strtotime($productionDate.' -7 days')));

        if ($floorId != 0) {
            $allTillYesterday = $allTillYesterday->where('pt.hr_floor_id', $floorId);
        }

        $allTillYesterday = $allTillYesterday->orderBy('line_serial')->get();
        // $allTillYesterday = collect($allTillYesterday)->where('new_ex_fty','>=',date('Y-m-d'));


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
        $getPacking = DB::table('mbm_production.pr_challan_child as pc')
        ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
        ->where([['pm.unit_id', $unitId],['pm.challan_type',0]])
        ->whereIn('pc.po_id',collect($allTillYesterday)->pluck('po_id')->all())
        ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
        ->groupBy('pc.po_id')
        ->get()
        ->pluck('ship_qty', 'po_id');

        $getCutting = DB::table('daily_productions')
        ->where([['prod_unit_id', $unitId],['mr_operation_type_id',1],['status','Out']])
        ->whereIn('po_id',collect($allTillYesterday)->pluck('po_id')->all())
        ->selectRaw("po_id,SUM(prod_qty) as cutting_qty")
        ->groupBy('po_id')
        ->get()
        ->pluck('cutting_qty', 'po_id');
        unset($lockPo);

        unset($lockPo);
        $allTillYesterday = $allTillYesterday->groupBy(['hr_floor_id', 'hr_line_id','po_id','clr_id','status']);

        $data = [];

        $allTillYesterday->map(function($floor, $floorKey) use (&$data, $todaysProduction,$getPacking,$getCutting) {
            $floor->map(function($line, $lineKey) use (&$data, $floorKey, $todaysProduction,$getPacking,$getCutting) {
                $line->map(function($po, $poKey) use (&$data, $floorKey, $lineKey, $todaysProduction,$getPacking,$getCutting) {
                    $po->map(function($color, $colorKey) use (&$data, $floorKey, $lineKey, $poKey, $todaysProduction,$getPacking,$getCutting) {
                        $color->map(function($status, $statusKey) use (&$data, $floorKey, $lineKey, $poKey, $colorKey, $todaysProduction,$getPacking,$getCutting) {
                            $total = $status->map(function($dp) {
                                $dp->prod_qty = intval($dp->prod_qty);

                                return $dp;
                            })->sum('prod_qty');

                            $r = count($data);


                            // dd($tolarance);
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
                                'po_ex_fty' => $status->first()->po_ex_fty,
                                'tolarance_date' => $tolarance,
                                'clr' => $status->first()->clr_name,
                                'clr_qty' => $status->first()->po_qty,
                                'group_key' => $status->first()->group_key,
                                'group_key_l' => $status->first()->group_key_l,
                                'in' => 0,
                                'out' => 0,
                                'total_in' => 0,
                                'total_out' => 0,
                                'cutting_qty' => $$getCutting[$po_id] ?? 0,
                                'shipped_qty' => $getPacking[$po_id] ?? 0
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
                    $x['remarks'] = 'Pending Sewing';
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
                if($x['out'] > 0)
                {
                    $o[] = $x;
                }elseif ($x['wip'] > 0) {
                    if($x['wip']/$x['total_in'] * 100 >= 3)
                    {
                        if($x['po_ex_fty'] >= date('Y-m-d',strtotime($productionDate.' -7 days')))
                        {
                            if($x['cutting_qty'] > 0)
                            {
                                if(round($x['shipped_qty']/$x['cutting_qty'] * 100) < 98)
                                {
                                    $o[] = $x;
                                }else{
                                    $o[] = $x;
                                    $x['remarks'] =  'Not Shipped Yet';
                                    $x['remarks_class'] = '';
                                }
                            }else{
                                $o[] = $x;
                            }
                        }
                    }
                }

            } else {
                $x = $v->toArray()[0];
                if (intval($x['total_in']) == 0) {
                    $x['wip'] = 0 - intval($x['total_out']);
                }
                if (intval($x['total_out']) == 0) {
                    $x['wip'] = intval($x['total_in']);
                }

                if ($x['in'] == 0) {
                    $x['remarks'] = 'Sewing pending';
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
                            $x['expected_date'] = date('d-m-y',strtotime($expectedDate));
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
                if($x['out'] > 0)
                {
                    $o[] = $x;
                }elseif ($x['wip'] > 0) {
                    if($x['wip']/$x['total_in'] * 100 >= 3)
                    {
                        if($x['po_ex_fty'] >= date('Y-m-d',strtotime($productionDate.' -7 days')))
                        {
                            if($x['cutting_qty'] > 0)
                            {
                                if(round($x['shipped_qty']/$x['cutting_qty'] * 100) < 98)
                                {
                                    $o[] = $x;
                                }else{
                                    $o[] = $x;
                                    $x['remarks'] =  'Not Shipped Yet';
                                    $x['remarks_class'] = '';
                                }
                            }else{
                                $o[] = $x;
                            }
                        }
                    }

                }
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
            // dd($f->first()->first());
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

        // get and stuffing ref po
        $poIds = collect($d)->pluck('po_id')->unique()->toArray();

        $tree = [];
        if (count($poIds) > 0) {
            $refPos = DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.ref_po_id', 'po.ref_po_no')->whereIn('po.ref_po_id', $poIds)->get()->groupBy('ref_po_id')->map(function ($v, $k) use (&$tree) {
                $tree[$k] = implode(', ', $v->pluck('po_no')->unique()->toArray());
            });
        }

        $d = collect($d)->map(function ($row) use ($tree) {
            $row['ref_pos'] = isset($row['po_id']) && isset($tree[$row['po_id']]) ? $tree[$row['po_id']] : null;

            return $row;
        })->toArray();

        // end of get and stuffing ref po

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

        $data = [
            'type' => 'success',
            'heading' => $heading,
            'value' => $d,
            'by_qr' => $byQr->toArray()
        ];

        if (isset($action) && $action == 'excel') {
            return Excel::download(new SewingWIPReportExcel($d, $heading), 'sewing-wip-report.xlsx');
        }

        return response()->json($data);
    }

    public function getDailyProductionDataProd(Request $request)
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

        $oprId = 2; // sewing id

        // today production
        $todaysProduction = DB::table('daily_productions as dp')
                                ->select('f.hr_floor_name', 'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 's.stl_no',
                                 'o.order_code', 'p.po_no', 'p.po_qty', 'p.po_ex_fty', 'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty',
                                 'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"))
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
                                    ->select('pt.id as pt_id', 'dp.prod_date', 'f.hr_floor_id', 'f.hr_floor_name',
                                    'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 'b.b_id',
                                     'b.b_shortname', 's.stl_no', 'o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
                                      'p.po_ex_fty','c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty',
                                       'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"), DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id) as group_key_l"))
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

        if ($floorId != 0) {
            $allTillYesterday = $allTillYesterday->where('pt.hr_floor_id', $floorId);
        }

        $allTillYesterday = $allTillYesterday->orderBy('line_serial')->get();
        // $allTillYesterday = collect($allTillYesterday)->where('new_ex_fty','>=',date('Y-m-d'));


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


                            // dd($tolarance);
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
                    $x['remarks'] = 'Pending Sewing';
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
                //     if($x['out'] > 0)
                //     {
                //         $o[] = $x;
                //     }elseif ($x['wip'] > 0) {
                //         $o[] = $x;
                //     }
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
                    $x['remarks'] = 'Sewing pending';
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
                //             $x['expected_date'] = date('d-m-y',strtotime($expectedDate));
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
                // if($x['shipped_qty'] > 0)
                // {
                //     if(round($x['shipped_qty']/$x['clr_qty'] * 100) < 98)
                //     {
                //         // $o[] = $x;
                //         if($x['out'] > 0)
                //         {
                //             $o[] = $x;
                //         }elseif ($x['wip'] > 0) {
                //             $o[] = $x;
                //         }
                //     }
                // }else{
                //     // $o[] = $x;
                //     if(empty($x['remarks']))
                //     {
                //         $x['remarks'] =  'Not Shipped Yet';
                //         $x['remarks_class'] = '';
                //     }

                //     if($x['out'] > 0)
                //     {
                //         $o[] = $x;
                //     }elseif ($x['wip'] > 0) {
                //         $o[] = $x;
                //     }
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
            // dd($f->first()->first());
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

        // get and stuffing ref po
        $poIds = collect($d)->pluck('po_id')->unique()->toArray();

        $tree = [];
        if (count($poIds) > 0) {
            $refPos = DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.ref_po_id', 'po.ref_po_no')->whereIn('po.ref_po_id', $poIds)->get()->groupBy('ref_po_id')->map(function ($v, $k) use (&$tree) {
                $tree[$k] = implode(', ', $v->pluck('po_no')->unique()->toArray());
            });
        }

        $d = collect($d)->map(function ($row) use ($tree) {
            $row['ref_pos'] = isset($row['po_id']) && isset($tree[$row['po_id']]) ? $tree[$row['po_id']] : null;

            return $row;
        })->toArray();

        // end of get and stuffing ref po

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

        $data = [
            'type' => 'success',
            'heading' => $heading,
            'value' => $d,
            'by_qr' => $byQr->toArray()
        ];

        if (isset($action) && $action == 'excel') {
            return Excel::download(new SewingWIPReportExcel($d, $heading), 'sewing-wip-report.xlsx');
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
        $oprId = 2; // sewing id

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
                                    ->select('pt.id as pt_id', 'dp.prod_date', 'f.hr_floor_id', 'f.hr_floor_name',
                                    'h.hr_line_name', 'h.hr_line_id', 'h.serial as line_serial', 'b.b_id',
                                     'b.b_shortname', 's.stl_no', 'o.order_code', 'p.po_id', 'p.po_no', 'p.po_qty',
                                      'p.po_ex_fty', DB::raw("DATE_ADD(p.po_ex_fty, INTERVAL 7 DAY) as new_ex_fty"),'c.clr_id', 'c.clr_name', 'c.clr_code', 'dp.prod_qty',
                                       'dp.status', DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id,dp.status) as group_key"), DB::raw("CONCAT_WS('-',dp.stl_id,dp.order_id,dp.po_id,dp.clr_id,pt.hr_line_id) as group_key_l"))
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
        // $allTillYesterday = collect($allTillYesterday)->where('new_ex_fty','>=',date('Y-m-d'));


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


                            // dd($tolarance);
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
                    $x['remarks'] = 'Pending Sewing';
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
                    $x['remarks'] = 'Sewing pending';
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
            // dd($f->first()->first());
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

        $data = [
            'type' => 'success',
            'heading' => $heading,
            'value' => $d,
            'by_qr' => $byQr->toArray()
        ];

        if (isset($action) && $action == 'excel') {
            return Excel::download(new SewingWIPProjectionReportExcel($d, $heading), 'sewing-wip-projection-report.xlsx');
        }

        return response()->json($data);
    }
    public function download()
    {
        return Storage::download('public/production/report/sewing-wip-report.xlsx', 'sewing-wip-report.xlsx', [
            'Content-Type: application/vnd.ms-excel'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getDailyProductionData(Request $request)
    {

        $data['type'] = 'error';
        try {

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();

            $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$request->unit_id)
            ->first()->hr_unit_name;


            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = DB::table('hr_floor')
                ->where('hr_floor_id',$request->floor_id)
                ->first()->hr_floor_name;
            }

            $data['heading'] =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];



            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                ->where('hr_unit_id',$request->unit_id)
                ->where('production_date',$request->production_date)
                ->where('opr_id', 2)
                ->when($request->floor_id, function ($query) use ($request) {
                    $query->where('hr_floor_id',$request->floor_id);
                })
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial']??'';

                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);

            $getProduction = $prodQuery->get();

            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $productionDate = $request->production_date;

            $getDailyProductionAllData = DB::table('daily_productions as p')
                            ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                            ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                            ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                            ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id','t.id')
                            ->leftJoin('mr_material_color as c','p.clr_id','c.clr_id')
                            ->select('p.*','t.hr_line_id','s.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','c.clr_name',
                                DB::raw("SUM(CASE WHEN p.status = 'Out' THEN p.prod_qty ELSE 0 END) as totalOutQty"),
                                DB::raw("SUM(CASE WHEN p.status = 'In' THEN p.prod_qty ELSE 0 END) as totalInQty"),
                                DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,po.po_qty,t.hr_line_id,p.prod_unit_id,p.mr_operation_type_id) as group_key"),
                                DB::raw("'0' as prod_qty"),
                                DB::raw("'0' as in_qty"),
                                DB::raw("'0' as out_qty")
                            )
                            ->where('p.prod_date', '<=', $productionDate)
                            ->groupBy('group_key')
                            ->get();

            $lockPo = DB::table('daily_productions')
                ->select('po_id', 'prod_date', DB::raw("CONCAT_WS('-',po_id, pt_daily_line_target_id) as key_prod"))
                ->where('prod_date', '<=', $productionDate)
                ->where('out_status', 1)
                ->get()
                ->keyBy('key_prod');

            $productionData = $getProduction;

            $detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate, $lockPo) {
                $lockData = $lockPo[$value->po_id.'-'.$value->pt_daily_line_target_id]??'';
                if($lockData != '' && date('Y-m-d', strtotime($lockData->prod_date)) >= date('Y-m-d', strtotime($productionDate)) || $lockData == ''){
                    $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->variation = $value->totalInQty-$value->totalOutQty;
                    if($value->totalInQty != 0 && $value->totalInQty != 0){
                        return $value;
                    }
                }
            })->filter()->values();

            $prodData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData){

                return collect($f)->map(function($l)use($floor, $line,$detailsProData){
                    $l->value = collect($detailsProData)->where('hr_line_id', $l->hr_line_id)->values();
                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    $l->short_qty = collect($l->value)->sum('shortQty')??0;
                    $l->total_in_qty = collect($l->value)->sum('totalInQty')??0;
                    $l->total_out_qty = collect($l->value)->sum('totalOutQty')??0;
                    return $l;
                })->values();
            })->values();
            $data['value'] = $prodData;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }


        return response()->json($data);
    }

    public function sewingWIPReportExcel (Request $request)
    {
        //

        $data['type'] = 'error';
        try {

            $floor = floor_by_id();
            $line = line_by_id();
            $color = material_color_by_id();
            $getSize = size_by_id();

            $unitName = DB::table('hr_unit')
            ->where('hr_unit_id',$request->unit_id)
            ->first()->hr_unit_name;


            if($request->floor_id==null){
                $floorName = 'ALL FlOORS';
            }
            else{
                $floorName = DB::table('hr_floor')
                ->where('hr_floor_id',$request->floor_id)
                ->first()->hr_floor_name;
            }

            $heading =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-Y", strtotime($request->production_date)),'floor_name'=>$floorName];

            $getTarget = DB::table('pt_sewing_daily_line_targets')
                ->select('id','hr_unit_id', 'hr_floor_id', 'hr_line_id', 'production_date', 'hour', 'target_qty')
                ->where('hr_unit_id',$request->unit_id)
                ->where('production_date',$request->production_date)
                ->where('opr_id', 2)
                ->when($request->floor_id, function ($query) use ($request) {
                    $query->where('hr_floor_id',$request->floor_id);
                })
                ->orderBy('id','asc')
                ->get()
                ->keyBy('id');

            $getTarget = collect($getTarget)->map(function($q)use($floor, $line){
                $q->floor_name = $floor[$q->hr_floor_id]['hr_floor_name']??'';
                $q->line_name = $line[$q->hr_line_id]['hr_line_name']??'';
                $q->serial = $line[$q->hr_line_id]['serial']??'';

                return $q;
            });

            $targetId = collect($getTarget)->pluck('id');
            $prodQuery = DB::table('daily_productions as p')
                ->select('p.*', 's.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','t.hr_line_id')
                ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                ->whereIn('p.pt_daily_line_target_id', $targetId)
                ->where('p.mr_operation_type_id', 2);

            $getProduction = $prodQuery->get();

            $getProductionId = collect($getProduction)->unique('pt_daily_line_target_id')->pluck('pt_daily_line_target_id')->all();

            $productionDate = $request->production_date;

            $getDailyProductionAllData = DB::table('daily_productions as p')
                            ->leftJoin('mr_style as s', 'p.stl_id', 's.stl_id')
                            ->leftJoin('mr_order_entry as o', 'p.order_id', 'o.order_id')
                            ->leftJoin('mr_purchase_order as po', 'p.po_id', 'po.po_id')
                            ->leftJoin('mr_buyer as buyer','s.mr_buyer_b_id', 'buyer.b_id')
                            ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id','t.id')
                            ->leftJoin('mr_material_color as c','p.clr_id','c.clr_id')
                            ->select('p.*','t.hr_line_id','s.stl_no', 'o.order_code', 'po.po_no','buyer.b_shortname','t.production_date','c.clr_name',
                                DB::raw("SUM(CASE WHEN p.status = 'Out' THEN p.prod_qty ELSE 0 END) as totalOutQty"),
                                DB::raw("SUM(CASE WHEN p.status = 'In' THEN p.prod_qty ELSE 0 END) as totalInQty"),
                                DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty,t.hr_line_id,p.prod_unit_id,p.mr_operation_type_id) as group_key"),
                                DB::raw("'0' as prod_qty"),
                                DB::raw("'0' as in_qty"),
                                DB::raw("'0' as out_qty")
                            )
                            ->where('p.prod_date', '<=', $productionDate)
                            // ->where('p.out_status', '==', 0)
                            ->groupBy('group_key')
                            ->get();
            $lockPo = DB::table('daily_productions')
                ->select('po_id', 'prod_date', DB::raw("CONCAT_WS('-',po_id, pt_daily_line_target_id) as key_prod"))
                ->where('prod_date', '<=', $productionDate)
                ->where('out_status', 1)
                ->get()
                ->keyBy('key_prod');

            /*$styleNullId = array_diff($targetId->all(), $getProductionId);
            if(count($styleNullId)>0)
            {
              $getTarget = collect($getTarget)->whereNotIn('id', $styleNullId)->all();
            }*/

            $productionData = $getProduction;
            $detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate, $lockPo) {
                $lockData = $lockPo[$value->po_id.'-'.$value->pt_daily_line_target_id]??'';
                if($lockData != '' && date('Y-m-d', strtotime($lockData->prod_date)) >= date('Y-m-d', strtotime($productionDate)) || $lockData == ''){
                    $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                    $value->variation = $value->totalInQty-$value->totalOutQty;
                    if($value->totalInQty != 0 && $value->totalInQty != 0){
                        return $value;
                    }
                }
            })->filter()->values();
            /*$detailsProData =  collect($getDailyProductionAllData)->map(function ($value) use ($productionData,$productionDate) {
                $value->in_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'In')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                $value->out_qty = $productionData->where('hr_line_id',$value->hr_line_id)->where('po_id',$value->po_id)->where('clr_id',$value->clr_id)->where('clr_qty',$value->clr_qty)->where('status', 'Out')->where('production_date', $productionDate)->pluck('prod_qty')->first()??0;
                $value->variation = $value->totalInQty-$value->totalOutQty;
                 return $value;
            })->reject(function ($value) {
                return  ($value->totalInQty == $value->totalOutQty);
            });*/


            $dailyProductionStatusData = collect($getTarget)->sortBy('serial')->groupBy('hr_floor_id', true)->map(function($f, $fk)use($floor, $line,$detailsProData){

                return collect($f)->map(function($l)use($floor, $line,$detailsProData){
                    $l->value = collect($detailsProData)->where('hr_line_id', $l->hr_line_id)->values();
                    $l->floor_name = $floor[$l->hr_floor_id]['hr_floor_name'];
                    $l->line_name = $line[$l->hr_line_id]['hr_line_name'];
                    $l->in_qty = collect($l->value)->sum('in_qty')??0;
                    $l->out_qty = collect($l->value)->sum('out_qty')??0;
                    $l->count = collect($l->value)->sum('out_qty')??0;
                    $l->row_count = count($l->value);
                    $l->variation = collect($l->value)->sum('variation')??0;
                    $l->short_qty = collect($l->value)->sum('shortQty')??0;
                    $l->total_in_qty = collect($l->value)->sum('totalInQty')??0;
                    $l->total_out_qty = collect($l->value)->sum('totalOutQty')??0;
                    return $l;
                })->values();
            })->values();

         $data['type'] = 'success';

         return Excel::download(
            new SewingWIPReportExcel($dailyProductionStatusData,$heading),
            'sewing-wip-report.xlsx'
        );


        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getShipmentStatusDataNew(Request $request){
        $data['type'] = 'error';
        try {


            $unit_id =  $request->unit_id ?? null;
            $from_date =  $request->from_date ?? null;
            $to_date =  $request->to_date ?? null;
            $buyer_id =  $request->buyer_id ?? null;

            $shipmentInfo = DB::table('mbm_production.pr_challan_child as pcc')
                ->select('pcm.mr_buyer_b_id', 'pcc.shift_qty', 'pcc.po_id','pcm.challan_date')
                ->leftJoin('mbm_production.pr_challan_master as pcm', 'pcm.id', '=', 'pcc.pr_challan_master_id')
                ->where('challan_type', 0)
                // ->whereIn('pcc.po_id', $poids)
                ->where('pcm.unit_id', $unit_id)
                ->when($from_date && $to_date, fn($q) => $q->whereBetween('pcm.challan_date', [$from_date, $to_date]))
                ->when($buyer_id, fn($q) => $q->where('pcm.mr_buyer_b_id', $buyer_id))
                ->get();

            $poids = $shipmentInfo->pluck('po_id')->unique();
            $PlanpoInfo = DB::table('mr_purchase_order as po')
                    ->select(
                        'buyer.b_shortname',
                        'po.po_qty',
                        'o.mr_buyer_b_id as b_id',
                        'po.po_id',
                        'o.order_id',
                        'o.sub_contract_status',
                        'po.po_ex_fty'
                    )
                    ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                    ->leftJoin('mr_buyer as buyer', 'o.mr_buyer_b_id', '=', 'buyer.b_id')
                    ->where('o.prod_unit', $unit_id)
                    ->when($from_date && $to_date, fn($q) => $q->whereBetween('po.po_ex_fty', [$from_date, $to_date]))
                    ->when($buyer_id, fn($q) => $q->where('o.mr_buyer_b_id', $buyer_id))
                    ->get();
            $shipmentpoInfo = DB::table('mr_purchase_order as po')
                ->select(
                    'buyer.b_shortname',
                    'po.po_qty',
                    'o.mr_buyer_b_id as b_id',
                    'po.po_id',
                    'o.order_id',
                    'o.sub_contract_status',
                    'po.po_ex_fty'
                )
                ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                ->leftJoin('mr_buyer as buyer', 'o.mr_buyer_b_id', '=', 'buyer.b_id')
                ->where('o.prod_unit', $unit_id)
                ->whereIn('po.po_id', $poids)
                ->when($buyer_id, fn($q) => $q->where('o.mr_buyer_b_id', $buyer_id))
                ->get();

                $poInfo = collect($PlanpoInfo)
                ->merge($shipmentpoInfo)
                ->unique('po_id')
                ->values();


                $allData = $poInfo
                ->groupBy('b_id')
                ->map(function ($group) use ($shipmentInfo, $from_date, $to_date) {
                    $qtys = $group->map(function ($po) use ($shipmentInfo, $from_date, $to_date) {
                        $shift_qty = collect($shipmentInfo)->firstWhere('po_id', $po->po_id)->shift_qty ?? 0;
                        $po->challan_date = collect($shipmentInfo)->firstWhere('po_id', $po->po_id)->challan_date ?? '';
                        if ($po->sub_contract_status == 1) {
                            $po->subShift_qty = $shift_qty;
                            $po->subPo_qty = $po->po_qty;
                            $po->shift_qty = 0;
                            if ($shift_qty > $po->po_qty) {
                                $po->subExcess_qty = $shift_qty - $po->po_qty;
                                $po->subShort_qty = 0;
                            } elseif ($shift_qty < $po->po_qty) {
                                $po->subShort_qty = $po->po_qty - $shift_qty;
                                $po->subExcess_qty = 0;
                            } else {
                                $po->subShort_qty = 0;
                                $po->subExcess_qty = 0;
                            }
                            $po->short_qty = 0;
                            $po->excess_qty = 0;
                        } else {
                            $po->shift_qty = $shift_qty;
                            $po->subShift_qty = 0;
                            $po->subPo_qty = 0;
                            if ($shift_qty > $po->po_qty) {
                                $po->excess_qty = $shift_qty - $po->po_qty;
                                $po->short_qty = 0;
                            } elseif ($shift_qty < $po->po_qty) {
                                $po->short_qty = $po->po_qty - $shift_qty;
                                $po->excess_qty = 0;
                            } else {
                                $po->short_qty = 0;
                                $po->excess_qty = 0;
                            }
                            $po->subShort_qty = 0;
                            $po->subExcess_qty = 0;
                        }
                        return $po;
                    });

                    $b_id = $group->first()->b_id;
                    $b_name = $group->first()->b_shortname;

                    $totalPoQty = $group
                                ->where('sub_contract_status', 0)
                                ->whereBetween('po_ex_fty', [$from_date, $to_date])
                                ->sum('po_qty');
                    $todayTotalPoQty = $qtys->where('sub_contract_status', 0)->where('challan_date', $to_date)->sum('shift_qty');
                    $shipmentQty = $qtys->where('sub_contract_status', 0)->sum('shift_qty');
                    $shortQty = $qtys->where('sub_contract_status', 0)->sum('short_qty');
                    $excessQty = $qtys->where('sub_contract_status', 0)->sum('excess_qty');
                    $waitingShipmentQty = 0;

                    $SubCTotalPoQty = $qtys->where('sub_contract_status', 1)
                    ->whereBetween('po_ex_fty', [$from_date, $to_date])
                    ->sum('subPo_qty');
                    $subTodayTotalPoQty = $qtys->where('sub_contract_status', 1)->where('challan_date', $to_date)->sum('shift_qty');
                    $SubCShipmentQty = $qtys->where('sub_contract_status', 1)->sum('subShift_qty');
                    $SubCShortQty = $qtys->where('sub_contract_status', 1)->sum('subShort_qty');
                    $SubCExcessQty = $qtys->where('sub_contract_status', 1)->sum('subExcess_qty');
                    $SubCWaitingShipmentQty = 0;

                    $subContractData = [
                        'b_shortname' => $b_name,
                        'b_id' => $b_id,
                        'total_po_qty' => $SubCTotalPoQty,
                        'today_shipment_qty' => $subTodayTotalPoQty,
                        'shipment_qty' => $SubCShipmentQty,
                        'waiting_shipment_qty' => $SubCWaitingShipmentQty,
                        'pass_goods_shipment_qty' => $SubCShipmentQty + $SubCWaitingShipmentQty,
                        'short_qty' => $SubCShortQty,
                        'excess_qty' => $SubCExcessQty,
                        'average_qty' => $SubCExcessQty - $SubCShortQty,
                        'balance_qty' => ($SubCShipmentQty + $SubCWaitingShipmentQty) - $SubCTotalPoQty,
                    ];

                    $regularData = [
                        'b_shortname' => $b_name,
                        'b_id' => $b_id,
                        'total_po_qty' => $totalPoQty,
                        'today_shipment_qty' => $todayTotalPoQty,
                        'shipment_qty' => $shipmentQty,
                        'waiting_shipment_qty' => $waitingShipmentQty,
                        'pass_goods_shipment_qty' => $shipmentQty + $waitingShipmentQty,
                        'short_qty' => $shortQty,
                        'excess_qty' => $excessQty,
                        'average_qty' => $excessQty - $shortQty,
                        'balance_qty' => ($shipmentQty + $waitingShipmentQty) - $totalPoQty,
                    ];

                    return [
                        'sub_contract' => $subContractData,
                        'regular' => $regularData,
                    ];
                })
                ->values();

                // $subContractsArray = $allData->pluck('sub_contract')->toArray();
                // $regularsArray = $allData->pluck('regular')->toArray();
                $regularsArray = $allData->pluck('regular')->filter(function ($item) {
                    return collect([
                        $item['total_po_qty'],
                        $item['shipment_qty'],
                        $item['waiting_shipment_qty'],
                        $item['pass_goods_shipment_qty'],
                        $item['short_qty'],
                        $item['excess_qty'],
                        $item['average_qty'],
                        $item['balance_qty'],
                    ])->some(fn($val) => $val != 0);
                })->values()->toArray();

                $subContractsArray = $allData->pluck('sub_contract')->filter(function ($item) {
                    return collect([
                        $item['total_po_qty'],
                        $item['shipment_qty'],
                        $item['waiting_shipment_qty'],
                        $item['pass_goods_shipment_qty'],
                        $item['short_qty'],
                        $item['excess_qty'],
                        $item['average_qty'],
                        $item['balance_qty'],
                    ])->some(fn($val) => $val != 0);
                })->values()->toArray();

                $totalAmount  = [
                    'totalPoQty' =>  $allData->pluck('regular')->sum('total_po_qty'),
                    'totalTodayShipmentQty' =>  $allData->pluck('regular')->sum('today_shipment_qty'),
                    'shipmentQty' =>  $allData->pluck('regular')->sum('shipment_qty'),
                    'waitingShipmentQty' =>  $allData->pluck('regular')->sum('waiting_shipment_qty'),
                    'passGoodsShipmentQty' =>  $allData->pluck('regular')->sum('pass_goods_shipment_qty'),
                    'shortQty' =>  $allData->pluck('regular')->sum('short_qty'),
                    'excessQty' =>  $allData->pluck('regular')->sum('excess_qty'),
                    'averageQty' =>  $allData->pluck('regular')->sum('average_qty'),
                    'balanceQty' =>  $allData->pluck('regular')->sum('balance_qty'),
                ];
                $subCTotalAmount  = [
                    'totalPoQty' =>  $allData->pluck('sub_contract')->sum('total_po_qty'),
                    'totalTodayShipmentQty' =>  $allData->pluck('sub_contract')->sum('today_shipment_qty'),
                    'shipmentQty' =>  $allData->pluck('sub_contract')->sum('shipment_qty'),
                    'waitingShipmentQty' =>  $allData->pluck('sub_contract')->sum('waiting_shipment_qty'),
                    'passGoodsShipmentQty' =>  $allData->pluck('sub_contract')->sum('pass_goods_shipment_qty'),
                    'shortQty' =>  $allData->pluck('sub_contract')->sum('short_qty'),
                    'excessQty' =>  $allData->pluck('sub_contract')->sum('excess_qty'),
                    'averageQty' =>  $allData->pluck('sub_contract')->sum('average_qty'),
                    'balanceQty' =>  $allData->pluck('sub_contract')->sum('balance_qty'),
                ];


            $data['value'] = ['subContract' => $subContractsArray, 'regular' => $regularsArray,
            'regularTotal' => $totalAmount, 'subContractTotal' => $subCTotalAmount];
            $data['reportType'] = 'shipment_status';
            $data['heading'] = "SHIPMENT STATUS OF ". date("d M, Y", strtotime($from_date)). " To ". date("d M, Y", strtotime($to_date));
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function shipmentStatuReportExcel (Request $request){
        $data['type'] = 'error';
        try {
            $data = $this->getShipmentStatusDataNew($request);
            $heading = $data->getData()->heading;
            return Excel::download(
                new SewingWIPReportExcel($data,$heading),
                'shipment-status-reports.xlsx'
            );

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }


    public function getMonthlyShipmentStatusDataNew(Request $request){
        $data['type'] = 'error';
        try {
                $unit_id =  $request->unit_id ?? null;
                $from_date =  $request->from_date ?? null;
                $to_date =  $request->to_date ?? null;
                $buyer_id =  $request->buyer_id ?? null;

                $poInfo = DB::table('mr_purchase_order as po')
                    ->select(
                        'buyer.b_shortname',
                        'po.po_qty',
                        'o.mr_buyer_b_id as b_id',
                        'po.po_id',
                        'o.order_id',
                        'o.sub_contract_status',
                        'po.po_ex_fty'
                    )
                    ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', '=', 'o.order_id')
                    ->leftJoin('mr_buyer as buyer', 'o.mr_buyer_b_id', '=', 'buyer.b_id')
                    ->where('o.prod_unit', $unit_id)
                    ->when($from_date && $to_date, fn($q) => $q->whereBetween('po.po_ex_fty', [$from_date, $to_date]))
                    ->when($buyer_id, fn($q) => $q->where('o.mr_buyer_b_id', $buyer_id))
                    ->get();

                $poids = $poInfo->pluck('po_id')->unique();


                $productionsInfo = DB::table('daily_productions as dp')
                ->select('oe.mr_buyer_b_id', 'dp.status','dp.prod_qty', 'dp.po_id','dp.mr_operation_type_id as prod_type','dp.prod_date')
                ->leftJoin('mr_order_entry as oe', 'oe.order_id', '=', 'dp.order_id')
                // ->where('status','Out')
                ->whereIn('dp.po_id',$poids)
                ->where('dp.prod_unit_id', $unit_id)
                // ->when($from_date && $to_date, fn($q) => $q->whereBetween('dp.prod_date', [$from_date, $to_date]))
                // ->when($buyer_id, fn($q) => $q->where('oe.mr_buyer_b_id', $buyer_id))
                ->get()->toArray();
                // ->groupBy('mr_buyer_b_id');

                // dd($productionsInfo[10]);


            $weeklyRanges = $this->getWeeklyDateRanges($from_date, $to_date);
            $weeklyReportData = [];

            foreach ($weeklyRanges as $key => $week) {
                $weekData = [];
                $poInfo->groupBy('b_id')
                ->map(function ($group) use ($week, $productionsInfo, &$weekData) {
                    $b_id = $group->first()->b_id;
                    $b_name = $group->first()->b_shortname;
                    $ordQty = collect($group)->whereBetween('po_ex_fty', [$week['start'], $week['end']])
                    ->sum('po_qty');

                    $sewingDoneQty = collect($productionsInfo)
                                    ->where('mr_buyer_b_id',$b_id)
                                    ->where('status','Out')
                                    ->where('prod_type',2)
                                    ->whereBetween('prod_date', [$week['start'], $week['end']])
                                    ->sum('prod_qty');
                    // dd($sewingDoneQty);
                    $finishingDone = collect($productionsInfo)->where('mr_buyer_b_id',$b_id)
                                    ->where('status','Out')->where('prod_type',3)
                                    ->whereBetween('prod_date', [$week['start'], $week['end']])
                                    ->sum('prod_qty');
                    $coutingDone = collect($productionsInfo)->where('mr_buyer_b_id',$b_id)->where('status','Out')
                                    ->where('prod_type',1)
                                    ->whereBetween('prod_date', [$week['start'], $week['end']])
                                    ->sum('prod_qty');

                    $sewingBalance = $sewingDoneQty- $ordQty;
                    $finishingBalance = $finishingDone - $ordQty;
                    $washWip = ($coutingDone - $sewingDoneQty);

                    $weekData[] = [
                        'b_id'              => $b_id,
                        'b_name'            => $b_name,
                        'ord_qty'           => $ordQty,
                        'sewing_done_qty'   => $sewingDoneQty,
                        'sewing_balance'    => $sewingBalance,
                        'wash_wip'          => $washWip,
                        'finishing_done'    => $finishingDone,
                        'finishing_balance' => $finishingBalance,
                    ];
                    return $weekData;
                })->values();

                 $totalData = [
                    'ord_qty' => collect($weekData)->sum('ord_qty'),
                    'sewing_done_qty' => collect($weekData)->sum('sewing_done_qty'),
                    'sewing_balance' => collect($weekData)->sum('sewing_balance'),
                    'wash_wip' => collect($weekData)->sum('wash_wip'),
                    'finishing_done' => collect($weekData)->sum('finishing_done'),
                    'finishing_balance' => collect($weekData)->sum('finishing_balance'),
                 ];
                 $weeklyReportData[$key]['name'] = $week['label'];
                 $weeklyReportData[$key]['data'] = $weekData;
                 $weeklyReportData[$key]['total'] = $totalData;
            }
            $weeklyOnlyData = collect($weeklyReportData)->pluck('data')->flatten(1)->toArray();
            $sumaryData = [];
            $poInfo->groupBy('b_id')
                ->map(function ($group) use ($weeklyOnlyData, &$sumaryData) {
                    $b_id = $group->first()->b_id;
                    $b_name = $group->first()->b_shortname;
                    $sumaryData [] = [
                        'b_id'              => $b_id,
                        'b_name'            => $b_name,
                        'ord_qty'           => collect($weeklyOnlyData)->where('b_id',$b_id)->sum('ord_qty'),
                        'sewing_done_qty'   => collect($weeklyOnlyData)->where('b_id',$b_id)->sum('sewing_done_qty'),
                        'sewing_balance'    => collect($weeklyOnlyData)->where('b_id',$b_id)->sum('sewing_balance'),
                        'wash_wip'          => collect($weeklyOnlyData)->where('b_id',$b_id)->sum('wash_wip'),
                        'finishing_done'    => collect($weeklyOnlyData)->where('b_id',$b_id)->sum('finishing_done'),
                        'finishing_balance' => collect($weeklyOnlyData)->where('b_id',$b_id)->sum('finishing_balance'),
                    ];
                    return $sumaryData;
                })->values();
                $totalSumaryData = [
                    'ord_qty' => collect($sumaryData)->sum('ord_qty'),
                    'sewing_done_qty' => collect($sumaryData)->sum('sewing_done_qty'),
                    'sewing_balance' => collect($sumaryData)->sum('sewing_balance'),
                    'wash_wip' => collect($sumaryData)->sum('wash_wip'),
                    'finishing_done' => collect($sumaryData)->sum('finishing_done'),
                    'finishing_balance' => collect($sumaryData)->sum('finishing_balance'),
                 ];

                $data = [
                    'sumaryName' =>  date("jS F", strtotime($from_date)) . " To " . date("jS F", strtotime($to_date)),
                    'sumaryData' => $sumaryData,
                    'totalSumaryData' => $totalSumaryData,
                    'weeklyReportData' => $weeklyReportData
                ];


            $data['reportType'] = 'monthly_shipment_status';
            $data['heading'] = "Finishing Plan of ". date("d M, Y", strtotime($from_date)). " To ". date("d M, Y", strtotime($to_date));
            $data['type'] = 'success';
            // dd($data);
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    function getWeeklyDateRanges($startDate, $endDate) {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        $end->modify('+1 day'); // Include the end date
        $weeks = [];
        $weekStart = null;
        foreach (new DatePeriod($start, new DateInterval('P1D'), $end) as $date) {
            // If it's Monday or first day, start a new week
            if ($weekStart === null) {
                $weekStart = clone $date;
            }
            // If it's Sunday or last date, close the current week
            if ($date->format('w') == 0 || $date->format('Y-m-d') === $endDate) {
                $weekEnd = clone $date;
                $weeks[] = [
                    'label' => 'Up to ' . $weekEnd->format('jS F'),
                    'start' => $weekStart->format('Y-m-d'),
                    'end'   => $weekEnd->format('Y-m-d')
                ];
                $weekStart = null;
            }
        }

        return $weeks;
    }

    public function MonthlyShipmentStatusReportExcel (Request $request){
        $data['type'] = 'error';
        // try {
            $data = $this->getMonthlyShipmentStatusDataNew($request);
            $heading = $data->getData()->heading;
            return Excel::download(
                new SewingWIPReportExcel($data,$heading),
                'monthly-shipment-status-reports.xlsx'
            );

        // } catch (\Throwable $th) {
        //     $data['message'] = $th->getMessage();
        // }
        return response()->json($data);
    }


}
