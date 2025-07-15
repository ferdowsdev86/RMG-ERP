<?php

namespace App\Http\Controllers\ProductionTracking;

use Excel;
use Carbon\Carbon;
use App\Models\Merch\Buyer;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exports\DailyProduction\CuttingProductionReportExcel;
use App\Models\Hr\Unit;
use App\Models\ProductionTracking\Laysheet;
use Illuminate\Support\Facades\Cache;

class CuttingProductionReportController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1500);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        try {

            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in'=>'In', 'out'=>'Out'],
                'current_date' => date('Y-m-d', strtotime('-1 day')),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                   ];

            $data['html'] = '<div></div>';

          return view('production.cutting-production-report.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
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
        $result['type'] = 'error';
        try {

            $x = time();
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

            $buyers = Cache::remember("buyers", now()->addHours(24), function () {
                return DB::table('mr_buyer')->pluck('b_name', 'b_id')->toArray();
            });

            $productionDate = $request->production_date;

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
            ->leftJoin('pt_sewing_daily_line_targets as pt','dp.pt_daily_line_target_id', 'pt.id')
            ->leftJoin('mr_order_entry as o', 'o.order_id', 'dp.order_id')
            ->leftJoin('mbm_os.os_orders as os', 'dp.os_order_id', 'os.id')
            ->leftJoin('mr_purchase_order as p', 'p.po_id', 'dp.po_id')
            ->when($request->unit_id, function($q) use ($request){
                $q->where('dp.prod_unit_id',$request->unit_id);
            })
            ->when($request->buyer_id, function($q) use ($request){
                if($request->buyer_id == 186)
                {
                    $q->where('os.buyer_id',16)->whereNotNull('dp.os_order_id');
                }else{
                    $q->where('o.mr_buyer_b_id',$request->buyer_id)->whereNull('dp.os_order_id');
                }
            })
            ->when($request->stl_id, function($q) use ($request){
                $q->where('dp.stl_id',$request->stl_id);
            })
            ->when($request->order_id, function($q) use ($request){
                $q->where('dp.order_id',$request->order_id);
            })
            ->when($request->os_order_id, function($q) use ($request){
                $q->where('dp.os_order_id',$request->os_order_id);
            })
            ->when($request->po_no, function($q) use ($request){
                $q->where('po.po_no','LIKE',"%{$request->po_no}%");
            })
            ->when($productionDate, function($q) use ($productionDate){
                $q->where('dp.prod_date', '<=', $productionDate);
            })
            ->when($request->floor_id, function($q) use ($request){
                $q->where('pt.hr_floor_id',$request->floor_id);
            })
            ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
            })
            ->when(count($request->stl_ids) > 0, function($q) use ($request){
                $q->whereIn('dp.stl_id',$request->stl_ids);
            })
            ->where('dp.mr_operation_type_id', 1)
            ->where('dp.status','Out')
            ->where('p.cutting_close_status', false)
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
            ->when($request->unit_id, function($q) use ($request){
                $q->where('dp.prod_unit_id',$request->unit_id);
            })
            ->when($request->buyer_id, function($q) use ($request){
                    if($request->buyer_id == 186)
                {
                    $q->where('os.buyer_id',16)->whereNotNull('dp.os_order_id');
                }else{
                    $q->where('o.mr_buyer_b_id',$request->buyer_id)->whereNull('dp.os_order_id');
                }
            })
            ->when($request->stl_id, function($q) use ($request){
                $q->where('dp.stl_id',$request->stl_id);
            })
            ->when($request->order_id, function($q) use ($request){
                $q->where('dp.order_id',$request->order_id);
            })
            ->when($request->os_order_id, function($q) use ($request){
                $q->where('dp.os_order_id',$request->os_order_id);
            })
            ->when($request->po_no, function($q) use ($request){
                $q->where('po.po_no','LIKE',"%{$request->po_no}%");
            })
            ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
            })
            ->when($productionDate, function($q) use ($productionDate){
                $q->where('dp.prod_date', '<=', $productionDate);
            })
            ->when(count($request->stl_ids) > 0, function($q) use ($request){
                $q->whereIn('dp.stl_id',$request->stl_ids);
            })
            ->where('dp.mr_operation_type_id', 2)
            ->where('dp.status','In')
            ->where('p.cutting_close_status', false)
            ->get();

            $productionData = collect($cuttingProductionData)->merge($sewingInproductionData);

            $clrIds = $productionData->pluck('clr_id')->unique()->filter()->all();
            $colors = DB::table('mr_material_color')->whereIn('clr_id',$clrIds)->pluck(DB::raw("(CASE WHEN clr_addt_name IS NOT NULL THEN CONCAT(clr_name,' (',clr_addt_name,')') ELSE clr_name END) as clr_name"),"clr_id")->toArray();

            $unit_data = [
                'unit_name'=>$unitName,
                'date'=>date("d-M-y", strtotime($productionDate)),
                'floor_name'=>$floorName,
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
            $po_list = collect($productionData)->groupBy('group_key')->map(function($q) use ($buyers,$colors,$productionDate,$plan_pct){
                $po_data        = $q->first();
                $day_cut        = $q->where('prod_date',$productionDate)->where('mr_operation_type_id',1)->sum('prod_qty');
                $total_cut      = $q->where('mr_operation_type_id',1)->sum('prod_qty');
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
            return response()->json($unit_data);
            dd($unit_data);
            // dd($purchase_orders);
            // Cutting Production Query Start
            $dailyProductionReport = DB::table('daily_productions as p')
                                        ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                                        // ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                                        // ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                                        // ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                                        // ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                                        ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                                        ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                                        ->leftJoin('mbm_os.os_orders as os','p.os_order_id', 'os.id')
                                        ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                                        ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                                        ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                                        ->select('p.*',
                                        DB::raw("(CASE WHEN p.os_order_id IS NOT NULL THEN 'GSL' ELSE b.b_shortname END) as b_shortname"),
                                        DB::raw("(CASE WHEN p.os_order_id IS NOT NULL THEN 186 ELSE oe.mr_buyer_b_id END) as mr_buyer_b_id"),
                                        DB::raw("COALESCE(os.style,s.stl_no) as stl_no"),
                                        DB::raw("COALESCE(os.os_order_code,oe.order_code) as order_code"),'mc.clr_name',
                                        // 'op.opr_name',
                                        DB::raw("COALESCE(os.id,p.stl_id) as stl_id"),
                                        DB::raw("COALESCE(p.os_order_id,p.order_id) as order_id"),
                                        'po.po_no','po.po_ex_fty',
                                        DB::raw("CONCAT(REPLACE(p.e_stl_no,' ','-'),'_',p.order_id,'_',IFNULL(p.os_order_id,0),'_',p.po_id) as group_key"))
                                        ->when($request->unit_id, function($q) use ($request){
                                            $q->where('p.prod_unit_id',$request->unit_id);
                                        })
                                        ->when($request->buyer_id, function($q) use ($request){
                                            if($request->buyer_id == 186)
                                            {
                                                $q->where('os.buyer_id',16)->whereNotNull('p.os_order_id');
                                            }else{
                                                $q->where('oe.mr_buyer_b_id',$request->buyer_id)->whereNull('p.os_order_id');
                                            }
                                        })
                                        ->when($request->stl_id, function($q) use ($request){
                                            $q->where('p.stl_id',$request->stl_id);
                                        })
                                        ->when($request->order_id, function($q) use ($request){
                                            $q->where('p.order_id',$request->order_id);
                                        })
                                        ->when($request->os_order_id, function($q) use ($request){
                                            $q->where('p.os_order_id',$request->os_order_id);
                                        })
                                        ->when($request->po_no, function($q) use ($request){
                                            $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                        })
                                        ->when($request->production_date, function($q) use ($request){
                                            $q->where('p.prod_date', '<=', $request->production_date);
                                        })
                                        ->when($request->floor_id, function($q) use ($request){
                                            $q->where('pt.hr_floor_id',$request->floor_id);
                                        })
                                        ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                            $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                        })
                                        // ->whereIn('p.po_id',$po_ids)
                                        ->when(count($request->stl_ids) > 0, function($q) use ($request){
                                            $q->whereIn('p.stl_id',$request->stl_ids);
                                        })
                                        ->where('po.cutting_close_status', false)
                                        ->where('p.mr_operation_type_id',1)
                                        ->where('p.status','Out')
                                        // ->whereIn('p.po_id', [44486, 44487, 44820, 44822, 44823, 44824, 44825, 44826])
                                        // ->where('po.po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date.' -7 days')))
                                        ->groupBy('group_key');
            // End of Cutting Production Report

            // Start of Sewing Procuction Query
            $dailyProductionSewingReport = DB::table('daily_productions as p')
                                                ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                                                // ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                                                // ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                                                // ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                                                // ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                                                ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                                                ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                                                ->leftJoin('mbm_os.os_orders as os','p.os_order_id', 'os.id')
                                                ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                                                ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                                                ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                                                ->select('p.*',DB::raw("(CASE WHEN p.os_order_id IS NOT NULL THEN 'GSL' ELSE b.b_shortname END) as b_shortname"),
                                        DB::raw("(CASE WHEN p.os_order_id IS NOT NULL THEN 186 ELSE oe.mr_buyer_b_id END) as mr_buyer_b_id"),DB::raw("COALESCE(os.style,s.stl_no) as stl_no"),
                                                DB::raw("COALESCE(os.os_order_code,oe.order_code) as order_code"),'mc.clr_name',
                                                DB::raw("COALESCE(os.id,p.stl_id) as stl_id"),
                                                DB::raw("COALESCE(p.os_order_id,p.order_id) as order_id"),
                                                // 'op.opr_name',
                                                'po.po_no','po.po_ex_fty',
                                                DB::raw("CONCAT(REPLACE(p.e_stl_no,' ','-'),'_',p.order_id,'_',IFNULL(p.os_order_id,0),'_',p.po_id) as group_key"))
                                                ->when($request->unit_id, function($q) use ($request){
                                                    $q->where('p.prod_unit_id',$request->unit_id);
                                                })
                                                ->when($request->buyer_id, function($q) use ($request){
                                                     if($request->buyer_id == 186)
                                                    {
                                                        $q->where('os.buyer_id',16)->whereNotNull('p.os_order_id');
                                                    }else{
                                                        $q->where('oe.mr_buyer_b_id',$request->buyer_id)->whereNull('p.os_order_id');
                                                    }
                                                })
                                                ->when($request->stl_id, function($q) use ($request){
                                                    $q->where('p.stl_id',$request->stl_id);
                                                })
                                                ->when($request->order_id, function($q) use ($request){
                                                    $q->where('p.order_id',$request->order_id);
                                                })
                                                ->when($request->os_order_id, function($q) use ($request){
                                                    $q->where('p.os_order_id',$request->os_order_id);
                                                })
                                                ->when($request->po_no, function($q) use ($request){
                                                    $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                                })
                                                ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                                    $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                                })
                                                ->when($request->production_date, function($q) use ($request){
                                                    $q->where('p.prod_date', '<=', $request->production_date);
                                                })
                                                // ->when($request->floor_id, function($q) use ($request){
                                                //     $q->where('pt.hr_floor_id',$request->floor_id);
                                                // })
                                                // ->when(count($po_ids) > 0, function($q) use ($po_ids){
                                                //     $q->whereIn('p.po_id',$po_ids);
                                                // })
                                                ->when(count($request->stl_ids) > 0, function($q) use ($request){
                                                    $q->whereIn('p.stl_id',$request->stl_ids);
                                                })
                                                ->where('po.cutting_close_status', false)
                                                ->where('p.mr_operation_type_id',2)
                                                ->where('p.status','In')
                                                // ->whereIn('p.po_id', [44486, 44487, 44820, 44822, 44823, 44824, 44825, 44826])
                                                ->groupBy('group_key');

            $dailyProductionAllData = DB::table('daily_productions as d')
                                            ->select("d.*", DB::raw("CONCAT_WS('-', hr_unit_id, COALESCE(d.os_order_id,d.stl_id), COALESCE(d.os_order_id,d.order_id), po_id, clr_id, mr_operation_type_id, status) as grp_key"))
                                            ->where('prod_unit_id', $request->unit_id)
                                            ->whereIn('mr_operation_type_id', [1 , 2])
                                            // ->whereIn('d.po_id', [44486, 44487, 44820, 44822, 44823, 44824, 44825, 44826])
                                            // ->when(count($po_ids) > 0, function($q) use ($po_ids){
                                            //     $q->whereIn('d.po_id',$po_ids);
                                            // })
                                            ->get();

            $dailyProductionGrp = $dailyProductionAllData->groupBy('grp_key')->toArray();

            unset($dailyProductionAllData);

            $dataList = collect($dailyProductionReport->get())->merge($dailyProductionSewingReport->get());
            // dd($dataList);
            // dd($dataList->where('prod_date', $request->production_date));

            $allPOs = $dataList->pluck('po_id')->unique()->toArray();

            // $missingPos = [44486, 44487, 44820, 44822, 44823, 44824, 44825, 44826];

            $todaysProduction = DB::table("daily_productions as dp")
                ->select(DB::raw("SUM(dp.prod_qty) as total"), "po.po_id")
                ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
                ->where('dp.prod_date', $request->production_date)
                ->where("po.cutting_close_status", false)
                ->where("dp.prod_unit_id", $request->unit_id)
                ->where("dp.mr_operation_type_id", 2)
                ->where("dp.status", "In")
                ->whereIn("dp.po_id", $allPOs)
                ->groupBy("po_id")
                ->get()->keyBy("po_id");


            $totalCutting = DB::table("daily_productions as dp")
                ->select(DB::raw("SUM(dp.prod_qty) as total"), "po.po_id")
                ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
                ->where('dp.prod_date', '<=', $request->production_date)
                ->where("po.cutting_close_status", false)
                ->where("dp.prod_unit_id", $request->unit_id)
                ->where("dp.mr_operation_type_id", 1)
                ->where("dp.status", "Out")
                ->whereIn("dp.po_id", $allPOs)
                ->groupBy("po_id")
                ->get()->keyBy("po_id");

            $totalSewing = DB::table("daily_productions as dp")
                ->select(DB::raw("SUM(dp.prod_qty) as total"), "po.po_id")
                ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
                ->where('dp.prod_date', '<=', $request->production_date)
                ->where("po.cutting_close_status", false)
                ->where("dp.prod_unit_id", $request->unit_id)
                ->where("dp.mr_operation_type_id", 2)
                ->where("dp.status", "In")
                ->whereIn("dp.po_id", $allPOs)
                ->groupBy("po_id")
                ->get()->keyBy("po_id");




            // dd($totalCutting, $totalSewing);


            $getPacking = DB::table('mbm_production.pr_challan_child as pc')
                ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
                ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
                ->whereIn('pc.po_id',collect($dataList)->pluck('po_id')->all())
                ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
                ->groupBy('pc.po_id')
                ->get()
                ->pluck('ship_qty', 'po_id');

            // get and stuffing ref po
            $poIds = $dataList->pluck('po_id')->unique()->toArray();

            $tree = [];
            if (count($poIds) > 0) {
                $refPos = DB::table('mr_purchase_order as po')->select('po.po_id', 'po.po_no', 'po.ref_po_id', 'po.ref_po_no')->whereIn('po.ref_po_id', $poIds)->get()->groupBy('ref_po_id')->map(function ($v, $k) use (&$tree) {
                    $tree[$k] = implode(', ', $v->pluck('po_no')->unique()->toArray());
                });
            }

            $dataList = $dataList->map(function ($row) use ($tree) {
                $row->ref_pos = isset($row->po_id) && isset($tree[$row->po_id]) ? $tree[$row->po_id] : null;

                return $row;
            });
            // end get and stuffing ref po

            $data = [];
            collect($dataList)->map(function ($dailyProduction) use (&$data, $dailyProductionGrp, $request,$operations,$getPacking, $totalCutting, $totalSewing, $todaysProduction) {

                $key1 = $dailyProduction->hr_unit_id . '-' . $dailyProduction->stl_id . '-' . $dailyProduction->order_id . '-'. $dailyProduction->po_id . '-' . $dailyProduction->clr_id . '-1-Out';
                $dailyProductionQty = isset($dailyProductionGrp[$key1]) ? collect($dailyProductionGrp[$key1]) : collect([]);

                $key2 = $dailyProduction->hr_unit_id . '-' . $dailyProduction->stl_id . '-' . $dailyProduction->order_id . '-'. $dailyProduction->po_id . '-' . $dailyProduction->clr_id . '-2-In';
                $dailyProductionQtySewing = isset($dailyProductionGrp[$key2]) ? collect($dailyProductionGrp[$key2]) : collect([]);

                $created_at = Carbon::parse($dailyProduction->created_at)->format('Y-m-d');
                $dailyProduction->dayOutCutting = $dailyProductionQty->where('prod_date',$request->production_date)->sum('prod_qty') ?? 0;

                $dailyProduction->totalProdQty = isset($totalCutting[$dailyProduction->po_id]) && isset($totalCutting[$dailyProduction->po_id]->total) ? $totalCutting[$dailyProduction->po_id]->total : 0;
                // dd($dailyProduction->po_id);

                // $dailyProduction->totalProdQty = $dailyProductionQty->sum('prod_qty') ?? 0;  // Total Cutting Quantity

                // $dailyProduction->dayInputSewing = $dailyProductionQtySewing->where('prod_date',$request->production_date)->sum('prod_qty') ?? 0;
                $dailyProduction->dayInputSewing = isset($todaysProduction[$dailyProduction->po_id]) && isset($todaysProduction[$dailyProduction->po_id]->total) ? $todaysProduction[$dailyProduction->po_id]->total : 0;
                // dd($dailyProductionQtySewing);
                $dailyProduction->dayInputTotalSewing = isset($totalSewing[$dailyProduction->po_id]) && isset($totalSewing[$dailyProduction->po_id]->total) ? $totalSewing[$dailyProduction->po_id]->total : 0;

                // $dailyProduction->dayInputTotalSewing = $dailyProductionQtySewing->sum('prod_qty') ?? 0;
                $dailyProduction->opr_name = isset($operations[$dailyProduction->mr_operation_type_id]) ? $operations[$dailyProduction->mr_operation_type_id] : null;
                // $dailyProduction->po_no = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_no : null;
                // $dailyProduction->po_ex_fty = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_ex_fty : null;
                $dailyProduction->shipped_qty = isset($getPacking[$dailyProduction->po_id]) ? $getPacking[$dailyProduction->po_id] : 0;
                // if($dailyProduction->shipped_qty > 0)
                // {
                //     return (($dailyProduction->shipped_qty/$dailyProduction->clr_qty) * 100) < 98 ? $dailyProduction : null;
                // }else{
                if (!isset($data[$dailyProduction->po_id])) {
                    $data[$dailyProduction->po_id] = $dailyProduction;
                }

                    // return $dailyProduction;
                // }

            });

            $orderIds = collect($data)->pluck('order_id')->unique()->all();

            $order_cutting_list = DB::table('mbm_production.cut_plan_po_size as ps')
            ->join('mr_purchase_order as po','ps.po_id','po.po_id')
            ->join('mbm_production.laysheet as l','ps.cpm_id','l.cpm_id')
            ->whereIn('po.mr_order_entry_order_id',$orderIds)
            ->whereNotNull('l.part_replace_history')
            ->select('po.mr_order_entry_order_id as order_id','ps.cpm_id','l.id','l.laysheet_date','l.part_replace_history')
            ->groupBy('po.mr_order_entry_order_id','ps.cpm_id','l.id')
            ->get();
            $order_cutting_list = $order_cutting_list->groupBy('order_id')->map(function($q) use ($request){
                $laysheets = collect($q)->where('laysheet_date',$request->production_date);
                $total_replaced_qty = 0;
                if(count($laysheets) > 0)
                {
                    foreach ($laysheets as $lay) {
                        $history = $lay->part_replace_history ? json_decode($lay->part_replace_history,true) : [];
                        $total_replaced_qty += collect($history)->sum('replaced_qty');
                    }
                }
                return $total_replaced_qty > 0 ? $total_replaced_qty : null;
            })->filter();

            $dailyProductionReportData = collect($data)->filter()->values()
                ->groupBy('b_shortname')
                ->map(function ($style) {
                    return $style->groupBy('stl_no')
                        ->map(function ($order) {
                            return $order->groupBy('order_code')
                                ->map(function ($po) {
                                    return $po->groupBy('group_key')
                                        ->map(function ($type) {
                                            return $type->groupBy('clr_name')
                                                ->map(function ($type) {
                                                    return $type->groupBy('opr_name');
                                                });
                                        });
                                });
                        });
                });

            $dailyProductionReportContentView = view('production.report.cutting-production-report', compact('dailyProductionReportData','headerData','order_cutting_list'))->render();

            $result['value'] = $dailyProductionReportContentView;
            $result['type'] = 'success';
        } catch (\Throwable $th) {
            $result['message'] = $th->getMessage();
        }

        return response()->json($result);
    }

    /**
     * Export report into excel
     *
     * @param Request $request
     * @return mixed
     */
    public function excelReport(Request $request)
    {
        $data['type'] = 'error';
        try {

            $x = time();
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

            $headerData =  ['unit_name'=>$unitName, 'production_date'=>date("d-M-y", strtotime($request->production_date)),'floor_name'=>$floorName];


            $operations = DB::table('mr_operation')->pluck('opr_name','opr_id');
            // dd($purchase_orders);
            $dailyProductionReport = DB::table('daily_productions as p')
                                        ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                                        // ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                                        // ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                                        // ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                                        // ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                                        ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                                        ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                                        ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                                        ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                                        ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                                        ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','mc.clr_name',
                                        // 'op.opr_name',
                                        'po.po_no','po.po_ex_fty',
                                        DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
                                        ->when($request->unit_id, function($q) use ($request){
                                            $q->where('p.prod_unit_id',$request->unit_id);
                                        })
                                        ->when($request->buyer_id, function($q) use ($request){
                                            $q->where('oe.mr_buyer_b_id',$request->buyer_id);
                                        })
                                        ->when($request->stl_id, function($q) use ($request){
                                            $q->where('p.stl_id',$request->stl_id);
                                        })
                                        ->when($request->order_id, function($q) use ($request){
                                            $q->where('p.order_id',$request->order_id);
                                        })
                                        ->when($request->po_no, function($q) use ($request){
                                            $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                        })
                                        ->when($request->production_date, function($q) use ($request){
                                            $q->where('pt.production_date',$request->production_date);
                                        })
                                        ->when($request->floor_id, function($q) use ($request){
                                            $q->where('pt.hr_floor_id',$request->floor_id);
                                        })
                                        ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                            $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                        })
                                        // ->whereIn('p.po_id',$po_ids)
                                        ->when(is_array($request->stl_ids) && count($request->stl_ids) > 0, function($q) use ($request){
                                            $q->whereIn('p.stl_id',$request->stl_ids);
                                        })
                                        ->where('p.mr_operation_type_id',1)
                                        ->where('p.status','Out')
                                        // ->where('po.po_ex_fty','>=',date('Y-m-d',strtotime($request->production_date.' -7 days')))
                                        ->groupBy('group_key');

                                        $dailyProductionSewingReport = DB::table('daily_productions as p')
                                                ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                                                // ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                                                // ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                                                // ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                                                // ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                                                ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                                                ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                                                ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                                                ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                                                ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                                                ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','mc.clr_name',
                                                // 'op.opr_name',
                                                'po.po_no','po.po_ex_fty',
                                                DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
                                                ->when($request->unit_id, function($q) use ($request){
                                                    $q->where('p.prod_unit_id',$request->unit_id);
                                                })
                                                ->when($request->buyer_id, function($q) use ($request){
                                                    $q->where('oe.mr_buyer_b_id',$request->buyer_id);
                                                })
                                                ->when($request->stl_id, function($q) use ($request){
                                                    $q->where('p.stl_id',$request->stl_id);
                                                })
                                                ->when($request->order_id, function($q) use ($request){
                                                    $q->where('p.order_id',$request->order_id);
                                                })
                                                ->when($request->po_no, function($q) use ($request){
                                                    $q->where('po.po_no','LIKE',"%{$request->po_no}%");
                                                })
                                                ->when($request->from_delivery_date && $request->to_delivery_date, function($q) use ($request){
                                                    $q->where('po.po_ex_fty',[$request->from_delivery_date,$request->to_delivery_date]);
                                                })
                                                ->when($request->production_date, function($q) use ($request){
                                                    $q->where('pt.production_date',$request->production_date);
                                                })
                                                ->when($request->floor_id, function($q) use ($request){
                                                    $q->where('pt.hr_floor_id',$request->floor_id);
                                                })
                                                // ->when(count($po_ids) > 0, function($q) use ($po_ids){
                                                //     $q->whereIn('p.po_id',$po_ids);
                                                // })
                                                ->when(is_array($request->stl_ids) && count($request->stl_ids) > 0, function($q) use ($request){
                                                    $q->whereIn('p.stl_id',$request->stl_ids);
                                                })

                                                ->where('p.mr_operation_type_id',2)
                                                ->where('p.status','In')
                                                ->groupBy('group_key');

            $dailyProductionAllData = DB::table('daily_productions as d')
                                            ->select("d.*", DB::raw("CONCAT_WS('-', hr_unit_id, stl_id, order_id, po_id, clr_id, mr_operation_type_id, status) as grp_key"))
                                            ->where('prod_unit_id', $request->unit_id)
                                            ->whereIn('mr_operation_type_id', [1 , 2])
                                            // ->when(count($po_ids) > 0, function($q) use ($po_ids){
                                            //     $q->whereIn('d.po_id',$po_ids);
                                            // })
                                            ->get();

            $dailyProductionGrp = $dailyProductionAllData->groupBy('grp_key')->toArray();

            unset($dailyProductionAllData);

            $dataList = collect($dailyProductionReport->get())->merge($dailyProductionSewingReport->get());

            $getPacking = DB::table('mbm_production.pr_challan_child as pc')
            ->join('mbm_production.pr_challan_master as pm','pc.pr_challan_master_id','pm.id')
            ->where([['pm.unit_id', $request->unit_id],['pm.challan_type',0]])
            ->whereIn('pc.po_id',collect($dataList)->pluck('po_id')->all())
            ->selectRaw("pc.po_id,SUM(pc.shift_qty) as ship_qty")
            ->groupBy('pc.po_id')
            ->get()
            ->pluck('ship_qty', 'po_id');

            $dailyProductionReportData = collect($dataList)->map(function ($dailyProduction) use ($dailyProductionGrp, $request,$operations,$getPacking) {

                $key1 = $dailyProduction->hr_unit_id . '-' . $dailyProduction->stl_id . '-' . $dailyProduction->order_id . '-'. $dailyProduction->po_id . '-' . $dailyProduction->clr_id . '-1-Out';
                $dailyProductionQty = isset($dailyProductionGrp[$key1]) ? collect($dailyProductionGrp[$key1]) : collect([]);

                $key2 = $dailyProduction->hr_unit_id . '-' . $dailyProduction->stl_id . '-' . $dailyProduction->order_id . '-'. $dailyProduction->po_id . '-' . $dailyProduction->clr_id . '-2-In';
                $dailyProductionQtySewing = isset($dailyProductionGrp[$key2]) ? collect($dailyProductionGrp[$key2]) : collect([]);

                $created_at = Carbon::parse($dailyProduction->created_at)->format('Y-m-d');

                $dailyProduction->totalProdQty = $dailyProductionQty->sum('prod_qty') ?? 0;

                $dailyProduction->dayInputSewing = $dailyProductionQtySewing->where('prod_date',$request->production_date)->sum('prod_qty') ?? 0;
                $dailyProduction->dayInputTotalSewing = $dailyProductionQtySewing->sum('prod_qty') ?? 0;
                $dailyProduction->opr_name = isset($operations[$dailyProduction->mr_operation_type_id]) ? $operations[$dailyProduction->mr_operation_type_id] : null;
                // $dailyProduction->po_no = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_no : null;
                // $dailyProduction->po_ex_fty = isset($purchase_orders[$dailyProduction->po_id]) ? $purchase_orders[$dailyProduction->po_id]->po_ex_fty : null;
                $dailyProduction->shipped_qty = isset($getPacking[$dailyProduction->po_id]) ? $getPacking[$dailyProduction->po_id] : 0;
                // if($dailyProduction->shipped_qty > 0)
                // {
                //     return (($dailyProduction->shipped_qty/$dailyProduction->clr_qty) * 100) < 98 ? $dailyProduction : null;
                // }else{
                    return $dailyProduction;
                // }

            })->filter()->values()
                ->groupBy('b_shortname')
                ->map(function ($style) {
                    return $style->groupBy('stl_no')
                        ->map(function ($order) {
                            return $order->groupBy('order_code')
                                ->map(function ($po) {
                                    return $po->groupBy('group_key')
                                        ->map(function ($type) {
                                            return $type->groupBy('clr_name')
                                                ->map(function ($type) {
                                                    return $type->groupBy('opr_name');
                                                });
                                        });
                                });
                        });
                });

            return Excel::download(
                new CuttingProductionReportExcel($dailyProductionReportData,$headerData),
                'cutting-production-report.xlsx'
            );



            // $data['value'] = $dailyProductionReportContentView;
            // $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getStylePO(Request $request)
    {
        try {
            $filterData = DB::table('daily_productions')
            ->when($request->unit_id, function($q) use ($request){
                $q->where('prod_unit_id',$request->unit_id);
            })
            ->when($request->production_date, function($q) use ($request){
                $q->where('prod_date',$request->production_date);
            })
            ->whereIn('mr_operation_type_id',[1,2])
            ->get();

            $stl_ids = collect($filterData)->pluck('stl_id')->unique()->filter()->all();
            $po_ids = collect($filterData)->pluck('po_id')->unique()->filter()->all();

            $data['styles'] = DB::table('mr_style')
            ->select("stl_id","stl_no")
            ->orderBy('stl_id', 'desc')
            ->whereIn('stl_id',$stl_ids)
            ->get();

            $data['po_list'] = DB::table('mr_purchase_order as po')
            ->select(
                'po.po_id',
                'po.po_no',
                 DB::raw('CONCAT(po.po_no,"-",po.po_qty,"-",clr.clr_name) AS full_name')
            )
            ->join('mr_material_color as clr', 'po.clr_id', '=', 'clr.clr_id')
            ->whereIn('po.po_id',$po_ids)
            ->whereNotNull('po.po_no')
            ->whereNotNull('po.po_qty')
            ->get();

            return $data;

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }
}
