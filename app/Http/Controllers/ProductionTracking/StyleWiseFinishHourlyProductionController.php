<?php

namespace App\Http\Controllers\ProductionTracking;

use Exception;
use Carbon\Carbon;
use App\Models\Hr\Line;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
// use App\Packages\PoClosing\PoClose;
use App\Packages\PoClosing\PoClose;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;
use App\Events\HourlyProductionUpdateEvent;
use App\Exceptions\UserDisplayableException;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Events\HourlyProductionUpdateSpecificHourEvent;
use App\Models\ProductionTracking\ProductionOutputAction;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Services\ProductionTracking\HourlyProductionOutputService;

class StyleWiseFinishHourlyProductionController extends Controller
{
    public $productionService;

    public $hourlyProductionService;

    public function __construct(HourlyProductionOutputService $hourlyProductionOutputService, DailyProductionListService $productionService)
    {
        $this->hourlyProductionService = $hourlyProductionOutputService;
        $this->productionService = $productionService;
    }

    private function _getUnitWiseFloorsNLines($oprId)
    {
        $floorNLines = DB::table("hr_floor as f")
            ->select("l.hr_line_unit_id", "f.hr_floor_name", "f.hr_floor_id", "l.hr_line_id", "l.hr_line_name", "l.serial")
            ->leftJoin("hr_line as l", "l.hr_line_floor_id", "f.hr_floor_id")
            ->whereIn("l.opr_id", [$oprId])
            ->whereIn("l.hr_line_unit_id", [1,2,3])->whereIn("f.hr_floor_unit_id", [1,2,3])->get();

        return $floorNLines
            ->groupBy('hr_line_unit_id')
            ->map(function ($unitScope) {
                // Extract unique floors
                $floors = $unitScope
                    ->unique('hr_floor_id')
                    ->map(fn($item) => [
                        'value' => $item->hr_floor_id,
                        'label' => $item->hr_floor_name
                    ])
                    ->values()->toArray();

                // Extract lines sorted by serial
                $lines = $unitScope
                    ->sortBy('serial')
                    ->map(fn($item) => [
                        'value' => $item->hr_line_id,
                        'label' => $item->hr_line_name
                    ])
                    ->values()->toArray();

                return [
                    'floors' => $floors,
                    'lines' => $lines,
                ];
            });
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        // $floorNLinesByUnit = $this->_getUnitWiseFloorsNLines();

        // dd($this->_getUnitWiseFloorsNLines());
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
            'current_date' => now()->format('Y-m-d'),
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
            'nth_hour' => (int)Carbon::now()->subHours(7)->format('H'),
            'floors_n_lines' => [
                '2' => $this->_getUnitWiseFloorsNLines(2),
                '3' => $this->_getUnitWiseFloorsNLines(3)
            ],
        ];

        return view('production.hourly-production.style-wise', compact('data'));
    }

    public function getPoModifyRecord(Request $req){
        // return $req;
        $qry['data'] = DB::table('daily_productions as dp')
        ->join('mr_style as s', 'dp.stl_id', 's.stl_id')
        ->join('mr_order_entry as o', 'dp.order_id', 'o.order_id')
        ->join('mr_style_color as c', 'dp.clr_id', 'c.clr_id')
        ->join('hr_line as l', 'dp.hr_line_id', 'l.hr_line_id')
        ->join('mr_purchase_order as po', 'po.po_id', 'dp.po_id')
        ->leftJoin('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
        ->where('dp.stl_id', (int) $req->stl_id)
        ->where('dp.order_id', (int) $req->order_id)
        ->where('dp.clr_id', (int) $req->clr_id)
        ->where('dp.hr_line_id', (int) $req->hr_line_id)
        ->where('dp.prod_date', $req->prod_date)
        ->select(
            'dp.*',
            'po.po_no',
            DB::raw("CASE WHEN pt.shift = 1 THEN 'Day' WHEN pt.shift = 2 THEN 'Night' END as shift_name"),
            'pt.shift'
        )
        ->groupBy('dp.id')
        ->get();

        return $qry;
    }

    public function savePoModifyingRecord(Request $req){
        if(count($req->data) > 0){
            foreach($req->data as $ftc){
                $qry = DailyProduction::find($ftc['id']);
                $log = json_decode($qry->log);
                $log[] = [
                    'old_qty' => $qry->prod_qty,
                    'new_qty' => $ftc['prod_qty'],
                    'user' => auth()->user()->name.' ['. auth()->user()->associate_id.']',
                    'time' => now()
                ];
                $qry->prod_qty = $ftc['prod_qty'];
                $qry->log = json_encode($log);
                if(!$qry->save()){
                    return response()->json([
                        'error' => true,
                        'msg' => 'Unable to update id: '.$ftc['id'],
                    ]);
                }
            }
        }

        return response()->json([
            'error' => false,
            'msg' => 'Production Qty successfully updated',
        ]);
    }

    public function getPoClosingRecord(Request $request)
    {
        try {
            $poLists = DB::table("mr_purchase_order as po")
                ->select("s.stl_no", "o.order_code", "po.po_id", "po.po_no", "po.po_qty", "po.po_ex_fty")
                ->leftJoin("mr_order_entry as o", "o.order_id", "po.mr_order_entry_order_id")
                ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
                ->where('o.mr_style_stl_id', $request->stl_id)
                ->where('po.clr_id', $request->clr_id)->get()->keyBy("po_id");

            $po_ids = $poLists->pluck('po_id')->unique()->filter()->toArray();
            $oprId = $request->opr_id;
            $hr_line_id = $request->hr_line_id;
            $daily_prods = DB::table('daily_productions as dp')
            ->join('pt_sewing_daily_line_targets as sdlt', 'sdlt.id', 'dp.pt_daily_line_target_id')
            ->select(
                'dp.po_id',
                'dp.status',
                DB::raw("sum(clr_qty) as total_clr_qty"),
                DB::raw("sum(CASE WHEN dp.status = 'In' THEN prod_qty ELSE 0 END) as total_in_qty"),
                DB::raw("sum(CASE WHEN dp.status = 'Out' THEN prod_qty ELSE 0 END) as total_out_qty"),
                DB::raw("sum(CASE WHEN dp.status = 'Out' THEN reject_qty ELSE 0 END) as total_reject_qty"),
                DB::raw("SUM(CASE WHEN dp.status = 'Out' AND DATE(dp.prod_date) = '$request->prod_date' THEN reject_qty ELSE 0 END) as todays_reject_qty")
            )
            ->whereIn('dp.po_id', $po_ids)
            ->where('dp.mr_operation_type_id',$oprId)
            ->where('sdlt.hr_line_id',$hr_line_id)
            // ->where('dp.mr_operation_type_id', 2)
            ->groupBy('po_id')
            ->get()->map(function($q){
                $q->total_wip = $q->total_in_qty - ($q->total_out_qty+$q->total_reject_qty);
                return $q;
            })
            ->keyBy('po_id');

            $poClose = new PoClose();
            $closingStatus = $poClose->getPoClosingRecords($po_ids, 'po_id');



            $oprName = '';
            switch ($oprId) {
                case 1:
                    $oprName = "cutting";
                    break;
                case 2:
                    $oprName = "sewing";
                    break;
                case 9:
                    $oprName = "washing";
                    break;
                case 3:
                    $oprName = "finishing";
                    break;
                case 4:
                    $oprName = "packing";
                    break;
            }

            $data = [];
            $poLists->map(function($po) use (&$data, $closingStatus, $oprName, $daily_prods) {
                $todays_reject_qty = !empty($daily_prods[$po->po_id]) ? $daily_prods[$po->po_id]->todays_reject_qty : 0;
                
                $data['style_no'] = !isset($data['style_no']) ? $po->stl_no : $data['style_no'];
                $data['order_code'] = !isset($data['order_code']) ? $po->order_code : $data['order_code'];
                $data['groupedByPo'] = $daily_prods;

                if (!isset($data['values'])) {
                    $data['values'] = [];
                }

                $poInfos = collect($po)->only([
                    'po_id', 'po_no', 'po_qty', 'po_ex_fty'
                ])->toArray();

                $closingRecord = isset($closingStatus[$po->po_id]) ? $closingStatus[$po->po_id] : [];
                $closingRecord['is_'.$oprName.'_close'] = isset($closingRecord['is_'.$oprName.'_close']) ? $closingRecord['is_'.$oprName.'_close'] : false;

                if ($closingRecord['is_'.$oprName.'_close'] == "0") {
                    $closingRecord['is_'.$oprName.'_close'] = false;
                }

                if ($closingRecord['is_'.$oprName.'_close'] == "1") {
                    $closingRecord['is_'.$oprName.'_close'] = true;
                }

                $data['values'][] = array_merge($poInfos, ['is_close' => $closingRecord['is_'.$oprName.'_close'], 'reject_qty' => $todays_reject_qty]);
            });

            return response()->json(['data' => $data, 'message' => 'PO closing data fetched successfully!', 'status' => 'success'], 200);
        } catch (Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error']);
        }
    }

    public function savePoClosingRecord(Request $request)
    {
        try {
            $reject_qty = collect($request->values)->where('reject_qty', '>', 0);
            $request->opr_id;
            $wip = DB::table("daily_productions as dp")
                ->select(
                    "dp.po_id",
                    DB::raw("SUM(CASE WHEN dp.status = 'In' THEN dp.prod_qty ELSE 0 END) as total_in"),
                    DB::raw("SUM(CASE WHEN dp.status = 'Out' THEN (dp.prod_qty + dp.reject_qty) ELSE 0 END) as total_out")
                )
                ->where("dp.mr_operation_type_id", $request->opr_id)
                ->whereIn("dp.po_id", $reject_qty->pluck("po_id")->unique()->toArray())
                ->groupBy("dp.po_id")
                ->get()
                ->map(function($q) {
                    $q->wip = $q->total_in - $q->total_out;
                    return $q;
                })
                ->keyBy("po_id");
                // dd($wip);
            $fields = $request->fields;
            $sr = $fields['selected_row'];
            $pt = DB::table('pt_sewing_daily_line_targets')
            ->where('hr_unit_id', $fields['unit_id'])
            ->where('hr_line_id', $request->fields['hr_line_id'])
            ->where('opr_id', $request->opr_id)
            ->where('production_date', $request->prod_date)->first();

            if($pt){
                foreach($reject_qty as $reject_ftc){
                    if (!isset($wip[$reject_ftc['po_id']])) {
                        throw new UserDisplayableException("No WIP found for PO: " . $reject_ftc['po_no'] . "!");
                    }

                    if ((int) $wip[$reject_ftc['po_id']]->wip < (int) $reject_ftc['reject_qty']) {
                        throw new UserDisplayableException("You can not reject " . $reject_ftc['reject_qty'] . " pieces, as the available WIP on PO: " . $reject_ftc['po_no'] . " is " . $wip[$reject_ftc['po_id']]->wip);
                    }

                    $cq = DailyProduction::where('pt_daily_line_target_id', $pt->id)
                            ->where('po_id', $reject_ftc['po_id'])
                            ->where('mr_operation_type_id', $request->opr_id)
                            ->where('status', 'Out')
                            ->where('prod_date', $request->prod_date)
                            ->first();
                    $dp = $cq ? DailyProduction::find($cq->id) : new DailyProduction;
                    if($cq){
                        $dp->reject_qty = $reject_ftc['reject_qty'];
                    } else {
                        $dp->pt_daily_line_target_id = $pt->id;
                        $dp->hr_unit_id = $fields['unit_id'];
                        $dp->stl_id = $fields['stl_id'];
                        $dp->order_id = $fields['order_id'];
                        $dp->mr_operation_type_id = $request->opr_id;
                        $dp->clr_id = $fields['clr_id'];
                        $dp->po_id = $reject_ftc['po_id'];
                        $dp->created_by = auth()->user()->id;
                        $dp->prod_unit_id = $sr['prod_unit_id'];
                        $dp->prod_date = $request->prod_date;
                        $dp->hr_line_id = $fields['hr_line_id'];
                        $dp->clr_qty = $sr['clr_qty'];
                        $dp->e_stl_no = $sr['e_stl_no'];
                        $dp->e_order_code = $sr['e_order_code'];
                        $dp->e_po_no = $reject_ftc['po_no'];
                        $dp->out_status = $sr['out_status'];
                        $dp->e_clr_name = $sr['e_clr_name'];
                        $dp->reject_qty = $reject_ftc['reject_qty'];
                        $dp->status = 'Out';
                    }
                    $dp->save();
                }
            }

            $poClose = new PoClose();
            if ($request->opr_id == 2) {
                $poClose->closeSewing($request->data['values']);
            }
            if ($request->opr_id == 3) {
                $poClose->closeFinishing($request->data['values']);
            }

            return response()->json(['status' => 'success', 'message' => 'Operation successful!'], 200);
        } catch (Exception $exception) {
            return response()->json(['status' => 'error', 'message' => $exception->getMessage()], 400);
        }

    }

    public function completeProduction(Request $request)
    {
        DB::beginTransaction();
        try {
            $date = $request->date;
            $poId = $request->po_id;
            $oprId = $request->opr_id;

            // PoClose::close($request->po_id, $request->opr_id, $request->date);

            $targetId = DB::table('pt_sewing_daily_line_targets')
                        ->where('hr_unit_id', $request->params['unit'])
                        ->where('hr_floor_id', $request->params['po_data']['hr_line_floor_id'])
                        ->where('hr_line_id', $request->params['po_data']['hr_line_id'])
                        ->where('production_date', $request->params['date'])
                        ->where('opr_id', LINE::OPR_FINISHING)
                        ->value('id');
            if (is_null($targetId)) {
                throw new UserDisplayableException("Your are unable to complete the production of po " . $request->params['po_data']['e_po_no'] . " as the system don't have any production on Line: " . $request->params['po_data']['hr_line_name'] . " for " . $request->params['date']);
            }

            // Get the daily production ID for each line_id
            $dailyProdId = DB::table('daily_productions')
                ->where('pt_daily_line_target_id', $targetId)
                ->where('prod_date', $request->params['date'])
                ->where('po_id', $request->params['po_data']['po_id'])
                ->where('mr_operation_type_id', LINE::OPR_FINISHING)
                ->where('status', 'Out')
                // ->where('hr_line_id', $request->line_id)  // Now using hr_line_id to fetch the correct record
                ->value('id');
            // dd($dailyProdId);

            if (is_null($dailyProdId)) {
                throw new UserDisplayableException("Your are unable to complete the production of po " . $request->params['po_data']['e_po_no'] . " as the system don't have any production on Line: " . $request->params['po_data']['hr_line_name'] . " for " . $request->params['date']);
            }

            $status = DB::table('wpi_lock_logs')->insert([
                'daily_production_id' => $dailyProdId,
                'created_status' => 1,
                'created_by' => auth()->user()->id,
                'created_at' => Carbon::now()
            ]);

            if ($status) {
                DB::table('daily_productions')->where('id', $dailyProdId)->update(['out_status' => 1]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'PO closing successful!'
            ], 200);

        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse 
     */
    public function create(Request $request)
    {
        $data['type'] = 'success';
        try {
            // $targets = DB::table("pt_sewing_daily_line_targets")
            //                 ->where(['hr_unit_id'=>$request->unit_id, 'production_date'=>$request->production_date]);
            //                 // ->whereNotIn('hr_line_id', [
            //                 //     // 480
            //                 //     // 471
            //                 // ]);

            // if (request()->floors && count(request()->floors) > 0 && !in_array('all', request()->floors)) {
            //     $targets = $targets->whereIn('hr_floor_id', request()->floors);
            // }

            // $targets = $targets->where('opr_id', $request->opr_id)->get();

            // $lines = $targets->pluck('hr_line_id')->unique()
            // //->filter(function($line) {
            // //     return !in_array($line, [
            // //         480
            // //         // 471
            // //     ]);
            // // })
            // ->toArray();

            // dd($lines);

            // Get All the closed po
            $poIds = DB::table("daily_productions as dp")
                ->select("dp.po_id")
                ->distinct()
                ->where('dp.out_status', 1)->get()->values("po_id")->map(function($item) {
                    return $item->po_id;
                })->toArray();

                // DB::enableQueryLog();

            $currentTargets = null;
            $styleIds = [];
            if (in_array($request->opr_id, [Line::OPR_SEWING, Line::OPR_FINISHING])) {
                $currentTargets = DB::table("pt_sewing_daily_line_targets as pt")
                ->select("pt.id as pt_id", "pt.hr_line_id", "st.style_id", "s.stl_no")
                ->leftJoin("daily_line_style_targets as st", "st.pt_sewing_id", "pt.id")
                ->leftJoin("mr_style as s", "s.stl_id", "st.style_id")
                ->where("st.production_date", $request->production_date)
                ->where('pt.hr_unit_id', $request->unit_id)
                ->where('pt.opr_id', $request->opr_id)->get();//->groupBy("hr_line_id");
                $styleIds = $currentTargets->pluck('style_id')->unique()->filter()->toArray();

            // dd($currentTargets, $styleIds);
            }

            $productions = DB::table("daily_productions as dp")
                ->select(
                    "pt.id as pt_id",
                    "h.hr_line_id",
                    "h.hr_line_name",
                    "h.hr_line_floor_id",
                    "dp.prod_unit_id",
                    "dp.id",
                    "dp.order_id",
                    "dp.stl_id",
                    "dp.clr_id",
                    "dp.po_id",
                    "dp.clr_qty",
                    "dp.prod_qty",
                    "dp.reject_qty",
                    "dp.status",
                    "dp.prod_date",
                    "dp.e_stl_no",
                    "dp.e_order_code",
                    "dp.e_po_no",
                    "dp.out_status",
                    DB::raw("CONCAT_WS('-', h.hr_line_id, dp.stl_id) as ls_key"),
                    DB::raw("CONCAT_WS('-', h.hr_line_id, dp.stl_id, dp.clr_id) as lsc_key"),
                    "dp.os_order_id"
                )
                ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                // ->leftJoin("hr_line as h", "h.hr_line_id", "pt.hr_line_id")
                ->join('hr_line as h', function ($join) {
                    $join->on('h.hr_line_id', '=', 'pt.hr_line_id')
                        ->whereNotIn('h.hr_line_id', [641, 642, 643]);   // << inside join
                })
                ->leftJoin("po_operation_closes as pcls", "pcls.po_id", "dp.po_id")
                ->where("dp.prod_unit_id", (int)$request->unit_id)
                ->where("dp.mr_operation_type_id", (int)$request->opr_id)
                // ->whereNotIn('h.hr_line_id', [641, 642, 643])
                ->when($request->has('floors') && is_array($request->floors) && count($request->floors) > 0, function ($q) use ($request) {
                    $q->whereIn("pt.hr_floor_id", $request->floors);
                })
                ->when(in_array($request->opr_id, [Line::OPR_SEWING, Line::OPR_FINISHING]) && count($styleIds) > 0, function ($query) use ($styleIds) {
                    $query->whereIn('dp.stl_id', $styleIds);
                })
                ->when($request->opr_id == Line::OPR_SEWING, function ($query) {
                    $query->where(function ($sub) {
                        $sub->whereNull('pcls.is_sewing_close')
                            ->orWhere('pcls.is_sewing_close', '!=', true);
                    });
                })
                ->when($request->opr_id == Line::OPR_FINISHING, function ($query) {
                    $query->where(function ($sub) {
                        $sub->whereNull('pcls.is_finishing_close')
                            ->orWhere('pcls.is_finishing_close', '!=', true);
                    });
                })
                // ->whereIn("dp.id", [552639, 552631, 552608, 552589])
                // ->where('dp.os_order_id', '!=', NULL)
                ->orderBy('h.serial', 'ASC')
                ->orderBy('dp.updated_at', 'desc')
                ->get();//->keyBy('po_id');
                // dd($productions);

            if (!is_null($currentTargets) && (int)$request->opr_id == Line::OPR_SEWING) {
                $currentTargets = $currentTargets->groupBy('hr_line_id');

                // dd($productions);
                $productions = $productions->map(function ($data) use ($currentTargets) {
                    if (!isset($currentTargets[$data->hr_line_id])) {
                        return null;
                    }
                    $allowedStyle = collect($currentTargets[$data->hr_line_id])->pluck('style_id')->toArray();

                    return in_array($data->stl_id, $allowedStyle) ? $data : null;

                })->filter()->values();
            }

            // dd($productions);

            $poIds = $productions->pluck('po_id')->unique()->toArray();

            $closedPoIds = DB::table("po_operation_closes")->select('po_id')
                ->when($request->opr_id == Line::OPR_SEWING, function ($query) {
                    $query->where('is_sewing_close', true);
                })->when($request->opr_id == Line::OPR_FINISHING, function ($query) {
                    $query->where('is_finishing_close', true);
                })->whereIn('po_id', $poIds)->get()->pluck('po_id')->toArray();

            if (count($closedPoIds) > 0) {
                $productions = $productions->filter(function ($item) use ($closedPoIds) {
                    return !in_array($item->po_id, $closedPoIds);
                })->values();
            }

            // $currentDatePts = $productions->where('prod_date', $request->production_date)->pluck('pt_id')->unique()->filter()->toArray();


            // Get targeted style
            DB::table("daily_line_style_targets");

            $styleIds = $productions->pluck('stl_id')->unique()->filter()->toArray();
            $styles = DB::table('mr_style')->select('stl_id', 'stl_no')->whereIn('stl_id', $styleIds)->get()->keyBy('stl_id');

            $currentDateProductions = $productions->where("prod_date", $request->production_date)->where("status", "Out");

            // $colorCondition = $request->has('with_color') && $request->with_color == "true" || $request->with_color == true;
            $colorCondition = true;
            $currentProductionByLp = $colorCondition
                                        ? $currentDateProductions->groupBy('lsc_key') // if color wise requested
                                        : $currentDateProductions->groupBy('ls_key'); // if only style wise requested

                                        // dd($currentProductionByLp);

            // dd($productions, $currentDateProductions, $currentProductionByLp);

            $inProductions = $productions->where("status", "In")->groupBy($colorCondition ? 'lsc_key' : 'ls_key')
                ->map(function($lpScope) {
                    $totalIn = $lpScope->sum('prod_qty');
                    if ($totalIn > 0) {
                        // return $lpScope;
                        return [
                            'prod_qty' => $lpScope->sum('prod_qty'),
                            'hr_line_id' => $lpScope->first()->hr_line_id,
                            'hr_line_name' => $lpScope->first()->hr_line_name,
                            'stl_id' => $lpScope->first()->stl_id,
                            'clr_id' => $lpScope->first()->clr_id,
                            // 'po_id' => $lpScope->first()->po_id,
                            // 'po_no' => $lpScope->first()->e_po_no,
                        ];
                    }
                })->filter();

            $outProductions = $productions->where("status", "Out")->groupBy($colorCondition ? 'lsc_key' : 'ls_key')
                ->map(function($lpScope) {
                    return [
                        'prod_qty' => $lpScope->sum('prod_qty'),
                        'hr_line_id' => $lpScope->first()->hr_line_id,
                        'hr_line_name' => $lpScope->first()->hr_line_name,
                        'stl_id' => $lpScope->first()->stl_id,
                        'clr_id' => $lpScope->first()->clr_id,
                        // 'po_id' => $lpScope->first()->po_id,
                        // 'po_no' => $lpScope->first()->e_po_no,
                    ];
                });

            $rejectProductions = $productions->where("status", "Out")->groupBy($colorCondition ? 'lsc_key' : 'ls_key')
                ->map(function($lpScope) {
                    return [
                        'reject_qty' => $lpScope->sum('reject_qty'),
                        'hr_line_id' => $lpScope->first()->hr_line_id,
                        'hr_line_name' => $lpScope->first()->hr_line_name,
                        'stl_id' => $lpScope->first()->stl_id,
                        'clr_id' => $lpScope->first()->clr_id,
                        // 'po_id' => $lpScope->first()->po_id,
                        // 'po_no' => $lpScope->first()->e_po_no,
                    ];
                });

            // dd($inProductions, $outProductions);

            $floors = floor_by_id();
            $lines = line_by_id();
            // $styles = style_by_id();
            $orders = order_by_id();
            // dd($orders);
            $pos = po_by_id();
            $clrs = material_color_by_id();

            $productions = $productions->groupBy($request->grp_by);
            // dd($request->grp_by[0], $productions);
            // dd($request->grp_by);

            if ($request->grp_by[0] == 'hr_line_id') { // line wise response
                $ittr = 0;
                $productions = $productions->map(function ($lineScope, $lineId) use ($lines, $inProductions, $outProductions,$rejectProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs, $colorCondition, &$ittr) {
                    $ittr++;

                    $values = $lineScope->map(function ($stlScope) use ($inProductions, $outProductions,$rejectProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs, $lineId, $colorCondition) {
                            
                            $firstStl = $stlScope->first();
                            // if($firstStl->os_order_id) {
                            //     dd((!is_null($firstStl->os_order_id) && isset($styles[$firstStl->stl_id]) && isset($styles[$firstStl->stl_id]->stl_no)), $firstStl);
                            // }

                            $poString = '';
                            $stlScope->pluck('po_id')->map(function ($poId) use (&$poString, $pos) {
                                $poString .= isset($pos[$poId]) && $pos[$poId]['po_no'] ? $pos[$poId]['po_no'] . ', ' : '';
                            });

                            // $firstPo = $poScope->first();

                            // CHECKING PO IS IN UNDER IN PRODUCTION
                            // line - style - color | line - style
                            $key = $colorCondition ? $lineId.'-'.$firstStl->stl_id.'-'.$firstStl->clr_id : $lineId.'-'.$firstStl->stl_id;

                            if (isset($inProductions[$key])) {
                                if (is_null($firstStl->os_order_id)) {
                                    $firstStl->e_stl_no = $styles[$firstStl->stl_id]->stl_no ?? $firstStl->e_stl_no;
                                    $firstStl->e_order_code = $orders[$firstStl->order_id]->order_code ?? $firstStl->e_order_code;
                                }
                            //     // dd($inProductions[$lineId.'-'.$firstPo->po_id]);
                                // $firstStl->e_stl_no = (!is_null($firstStl->os_order_id) && isset($styles[$firstStl->stl_id]) && isset($styles[$firstStl->stl_id]->stl_no)) ? $firstStl->e_stl_no : $styles[$firstStl->stl_id]->stl_no;
                                // $firstStl->e_order_code = (
                                //                             !is_null($firstStl->os_order_id) && 
                                //                             isset($orders[$firstStl->order_id]) && 
                                //                             isset($orders[$firstStl->order_id]->order_code)
                                //                         ) 
                                //                         ? $firstStl->e_order_code 
                                //                         : $orders[$firstStl->order_id]->order_code;
                                $firstStl->e_po_no = $pos[$firstStl->po_id]->po_no ?? $firstStl->e_po_no;
                                $firstStl->e_clr_name = $clrs[$firstStl->clr_id]->clr_name ?? $firstStl->e_clr_name;
                                $firstStl->search_string = $firstStl->e_stl_no . '|' . $firstStl->e_order_code . '|' . $firstStl->e_po_no . '|' . $firstStl->e_clr_name;
                                $totalIn = $inProductions[$key]['prod_qty'] ?? 0;
                                $totalOut = $outProductions[$key]['prod_qty'] ?? 0;
                                $totalReject = $rejectProductions[$key]['reject_qty'] ?? 0;

                                return [
                                    'background_color' => 'inherit',
                                    'hour_modal_loading' => false,
                                    'values' => $firstStl,
                                    'total_in' => $totalIn,
                                    'total_out' => $totalOut,
                                    'total_reject' => $totalReject,
                                    'wip' => $totalIn - ($totalOut+$totalReject),
                                    'po_list' => rtrim($poString, ', '),
                                    'production' => isset($currentProductionByLp[$key]) ? $currentProductionByLp[$key]->sum('prod_qty') : 0,
                                ];
                            }
                        })->filter()->values();
                    // dd($values);

                    return [
                        'name' => $lines[$lineId]['hr_line_name'] ?? '',
                        'line_id' => $lineId,
                        // 'tab_button_class' => $ittr == 1 ? 'active' : '',
                        // 'tab_content_class' => $ittr == 1 ? 'active show': '',
                        'tab_button_class' => '',
                        'tab_content_class' => '',
                        'values' => $values,
                        'todays_production' => collect($values)->sum('production')
                    ];
                })->filter()->values();
            } else { // floor wise response
                $productions = $productions->map(function ($floorScope, $floorId) use ($floors, $lines, $inProductions, $outProductions,$rejectProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs, $colorCondition) {
                    return [
                        'name' => $floors[$floorId]['hr_floor_name'] ?? '',
                        'values' => $floorScope->map(function ($lineScope, $lineId) use ($lines, $inProductions, $outProductions,$rejectProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs, $colorCondition) {
                            $values = $lineScope->map(function ($stlScope) use ($inProductions, $outProductions,$rejectProductions, $currentProductionByLp, $styles, $orders, $pos, $clrs, $lineId, $colorCondition) {
                                    // dd($stlScope);
                                    $firstStl = $stlScope->first();

                                    $poString = '';
                                    $stlScope->pluck('po_id')->map(function ($poId) use (&$poString, $pos) {
                                        $poString .= isset($pos[$poId]) && $pos[$poId]['po_no'] ? $pos[$poId]['po_no'] . ', ' : '';
                                    });

                                    // $firstPo = $poScope->first();

                                    // CHECKING PO IS IN UNDER IN PRODUCTION
                                    // line - style - color | line - style
                                    $key = $colorCondition ? $lineId.'-'.$firstStl->stl_id.'-'.$firstStl->clr_id : $lineId.'-'.$firstStl->stl_id;

                                    if (isset($inProductions[$key])) {
                                    //     // dd($inProductions[$lineId.'-'.$firstPo->po_id]);
                                        // $firstStl->e_stl_no = $styles[$firstStl->stl_id]->stl_no ?? $firstStl->e_stl_no;
                                        // $firstStl->e_order_code = $orders[$firstStl->order_id]->stl_no ?? $firstStl->e_order_code;
                                        if (is_null($firstStl->os_order_id)) {
                                            $firstStl->e_stl_no = $styles[$firstStl->stl_id]->stl_no ?? $firstStl->e_stl_no;
                                            $firstStl->e_order_code = $orders[$firstStl->order_id]->order_code ?? $firstStl->e_order_code;
                                        }
                                        $firstStl->e_po_no = $pos[$firstStl->po_id]->po_no ?? $firstStl->e_po_no;
                                        $firstStl->e_clr_name = $clrs[$firstStl->clr_id]->clr_name ?? $firstStl->e_clr_name;
                                        $firstStl->search_string = $firstStl->e_stl_no . '|' . $firstStl->e_order_code . '|' . $firstStl->e_po_no . '|' . $firstStl->e_clr_name;
                                        $totalIn = $inProductions[$key]['prod_qty'] ?? 0;
                                        $totalOut = $outProductions[$key]['prod_qty'] ?? 0;
                                        $totalReject = $rejectProductions[$key]['reject_qty'] ?? 0;

                                        return [
                                            'background_color' => 'inherit',
                                            'hour_modal_loading' => false,
                                            'values' => $firstStl,
                                            'total_in' => $totalIn,
                                            'total_out' => $totalOut,
                                            'total_reject' => $totalReject,
                                            'wip' => $totalIn - ($totalOut+$totalReject),
                                            'po_list' => rtrim($poString, ', '),
                                            'production' => isset($currentProductionByLp[$key]) ? $currentProductionByLp[$key]->sum('prod_qty') : 0,
                                        ];
                                    }
                                })->filter()->values();

                            return [
                                'name' => $lines[$lineId]['hr_line_name'] ?? '',
                                'line_id' => $lineId,
                                'values' => $values,
                                'todays_production' => collect($values)->sum('production')
                            ];
                        })->filter()->values(),
                    ];
                })->values();

            }

            // dd($productions->toArray());

            return response()->json($productions->toArray(), 200);
        } catch (Exception $exception) {
            return response()->json([
                'status' => 'error',
                'type' => 'error',
                'message' => $exception->getMessage(),
            ], 400);
        }
    }

    public function getHroulyProductions(Request $request)
    {
        try {
            if (!$request->has('style_data')) {
                throw new UserDisplayableException("Style information required!");
            }
            if (!$request->has('unit')) {
                throw new UserDisplayableException("Production Unit required!");
            }
            if (!$request->has('date')) {
                throw new UserDisplayableException("Production date required!");
            }
            if (!$request->has('opr_id')) {
                throw new UserDisplayableException("Operation required!");
            }

            $styleData = json_decode($request->style_data, true);

            $shiftWisePt = DB::table("pt_sewing_daily_line_targets as t")
                ->select(
                    "t.shift",
                    "t.id as pt_id"
                )
                ->where('t.opr_id', $request->opr_id)
                ->where('t.hr_unit_id', $request->unit)
                ->where('t.production_date', $request->date)
                ->where('t.hr_line_id', $styleData['hr_line_id'])
                ->get()->keyBy('shift');

            $records = DB::table("pt_sewing_daily_line_targets as t")
                // DB::table('daily_productions as dp')
                ->leftJoin("daily_productions as dp", "dp.pt_daily_line_target_id", "t.id")
                ->leftJoin("hourly_production_outputs as h", "h.daily_production_id", "dp.id")
                // ->leftJoin("pt_sewing_daily_line_targets as t", "t.id", "dp.pt_daily_line_target_id")
                ->select(
                    "t.shift",
                    "t.id as pt_id",
                    "dp.id as daily_prod_id",
                    "dp.prod_qty",
                    "h.id as hourly_prod_id",
                    "h.nth_hour",
                    "h.prod_qty as h_prod_qty"
                )
                ->where('t.opr_id', $request->opr_id)
                ->where('t.hr_unit_id', $request->unit)
                ->where('t.production_date', $request->date)
                ->where('t.hr_line_id', $styleData['hr_line_id'])
                ->where("dp.stl_id", $styleData['stl_id'])
                ->where("dp.clr_id", $styleData['clr_id'])
                ->where("dp.mr_operation_type_id", $request->opr_id)
                ->where("dp.status", "Out")
                ->where("dp.prod_unit_id", $request->unit)
                ->where("dp.prod_date", $request->date)
                ->where("h.hr_line_id", $styleData['hr_line_id'])
                ->get();

            if ($records->isEmpty()) {
                // $ptTarget = DailyLineTarget::select("id", "shift")
                //     ->where("hr_line_id", $styleData['hr_line_id'])
                //     ->where("production_date", $request->date)
                //     ->where("hr_unit_id", $request->unit)
                //     ->where("opr_id", $request->opr_id)->get();
                $ptTarget = DB::table("pt_sewing_daily_line_targets as t")
                    ->select("t.id as pt_id", "t.shift")
                    ->where("t.hr_line_id", $styleData['hr_line_id'])
                    ->where("t.production_date", $request->date)
                    ->where("hr_unit_id", $request->unit)
                    ->where("opr_id", $request->opr_id)->get()->keyBy('shift');

                // dd($ptTarget);
                $ptTarget = $ptTarget->map(function ($item) {
                    return [
                        'shift' => $item->shift,
                        'pt_id' => $item->pt_id,
                        'daily_prod_id' => null,
                        'daily_prod_qty' => 0,
                        'hourly_prod_data' => collect(range(1, 18))->map(function ($hour) {
                            return [
                                'nth_hour' => $hour,
                                'prod_qty' => 0,
                                'hourly_prod_id' => null,
                            ];
                        })->toArray(),
                    ];
                });

                return new JsonResource($ptTarget);
            }

            // dd($records->groupBy('shift'));
            $shiftFounds = [];
            $data = $records->groupBy('shift')->map(function ($item, $key) use (&$shiftFounds) {
                $shiftFounds[$key] = $key;

                // dd($item);
                $totalDailyQty = $item->groupBy('daily_prod_id')->sum(function ($group) {
                    return $group->first()->prod_qty;
                });

                $hourlySums = [];
                foreach (range(1, 18) as $i) {
                    $hourlySums[$i] = [
                        'nth_hour' => $i,
                        'prod_qty' => 0,
                        'hourly_prod_id' => null,
                    ];
                }

                foreach ($item as $rec) {
                    if ($rec->nth_hour !== null) {
                        $hour = (int)$rec->nth_hour;
                        $hourlySums[$hour]['prod_qty'] += (int)$rec->h_prod_qty;

                        // Use the first non-null hourly_prod_id just for reference (optional)
                        if ($hourlySums[$hour]['hourly_prod_id'] === null && $rec->hourly_prod_id !== null) {
                            $hourlySums[$hour]['hourly_prod_id'] = $rec->hourly_prod_id;
                        }
                    }
                }

                return [
                    'shift' => $key,
                    'pt_id' => $item->first()->pt_id,
                    'daily_prod_id' => null, // Since this is a sum across multiple daily_prod_id entries
                    'daily_prod_qty' => $totalDailyQty,
                    'hourly_prod_data' => array_values($hourlySums),
                ];
            });

            foreach($shiftWisePt as $shift => $shiftPt) {
                if (!isset($shiftFounds[$shift])) {
                    $data[] = [
                        'shift' => $shift,
                        'pt_id' => $shiftPt->pt_id,
                        'daily_prod_id' => null,
                        'daily_prod_qty' => 0,
                        'hourly_prod_data' => collect(range(1, 18))->map(function ($hour) {
                            return [
                                'nth_hour' => $hour,
                                'prod_qty' => 0,
                                'hourly_prod_id' => null,
                            ];
                        })->toArray(),
                    ];
                }
            }

            return new JsonResource($data);
            // // Sum total daily production qty across all matching entries
            // $totalDailyQty = $records->groupBy('daily_prod_id')->sum(function ($group) {
            //     return $group->first()->prod_qty;
            // });
            // // dd($totalDailyQty);

            // // Group all hourly entries by nth_hour and sum their quantities
            // $hourlySums = [];
            // foreach (range(1, 18) as $i) {
            //     $hourlySums[$i] = [
            //         'nth_hour' => $i,
            //         'prod_qty' => 0,
            //         'hourly_prod_id' => null,
            //     ];
            // }

            // foreach ($records as $rec) {
            //     if ($rec->nth_hour !== null) {
            //         $hour = (int)$rec->nth_hour;
            //         $hourlySums[$hour]['prod_qty'] += (int)$rec->h_prod_qty;

            //         // Use the first non-null hourly_prod_id just for reference (optional)
            //         if ($hourlySums[$hour]['hourly_prod_id'] === null && $rec->hourly_prod_id !== null) {
            //             $hourlySums[$hour]['hourly_prod_id'] = $rec->hourly_prod_id;
            //         }
            //     }
            // }

            // return new JsonResource([
            //     'daily_prod_id' => null, // Since this is a sum across multiple daily_prod_id entries
            //     'daily_prod_qty' => $totalDailyQty,
            //     'hourly_prod_data' => array_values($hourlySums),
            // ]);
        } catch (Exception $exception) {
            return response()->json(['status' => 'error', $exception->getMessage()], 400);
        }
    }

    /**
     * Save hourly production | return total in/ total out/ wip/ todays production | dispatch signal
     *
     * @param \Illuminate\Support\Http\Request $request
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\Routing\ResponseFactory|mixed
     */
    public function saveHroulyProductions(Request $request)
    {
        // dump($request->data);
        // $colorCondition = $request->has('with_color') && $request->with_color == 'true' ? true : false;
        $colorCondition = true;
        $validationRules = [
            'date' => 'required|date',
            'stl_id' => 'required|integer',
            'opr_id' => 'required|integer',
            'line_id' => 'required|integer',
            // 'hourly_prod_data' => 'required|array',
            'data' => 'required|array'
        ];

        if ($colorCondition) {
            $validationRules['clr_id'] = 'required|integer';
        }

        $validated = $request->validate($validationRules);

        $date = $request->date;
        $data = [];

        DB::beginTransaction();
        try {
            collect($request->data)->map(function ($item) use ($date, $request, $colorCondition, &$data) {
                $hourlyData = $item['hourly_prod_data'];
                $totalHourQty = collect($hourlyData)->sum('prod_qty');

                // dd($hourlyData, $totalHourQty);

                $targetId = $item['pt_id'];
                // ❌ Delete previous daily + hourly productions (only Out)
                $oldDailyProdIds = DB::table('daily_productions')
                    ->where([
                        ['pt_daily_line_target_id', $targetId],
                        ['prod_date', $date],
                        ['hr_line_id', $request->line_id],
                        ['prod_unit_id', $request->unit_id],
                        ['stl_id', $request->stl_id],
                        ['mr_operation_type_id', $request->opr_id],
                        ['status', 'Out'],
                    ])
                    ->when($colorCondition, function ($query) use ($request) {
                        $query->where('clr_id', $request->clr_id);
                    })
                    ->pluck('id');

                DB::table('hourly_production_outputs')
                    ->whereIn('daily_production_id', $oldDailyProdIds)
                    ->delete();

                DB::table('daily_productions')
                    ->whereIn('id', $oldDailyProdIds)
                    ->delete();

                // ✅ If total qty is 0, just exit early
                if ($totalHourQty == 0) {

                    // calculate total IN and OUT
                    $totalInOut = DB::table("daily_productions as dp")
                        ->select(DB::raw("CONCAT_WS('-', dp.stl_id, dp.status) as ss_key"), DB::raw("CONCAT_WS('-', dp.stl_id, dp.clr_id, dp.status) as scs_key"), DB::raw("SUM(dp.prod_qty+dp.reject_qty) as total"))
                        ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                        ->where("dp.stl_id", $request->stl_id)
                        ->when($colorCondition, function ($query) use ($request) {
                            $query->where("dp.clr_id", $request->clr_id);
                        })
                        ->where("dp.prod_unit_id", $request->unit_id)
                        ->where("pt.hr_line_id", $request->line_id)
                        ->groupBy($colorCondition ? 'scs_key' : 'ss_key')
                        ->get()->keyBy($colorCondition ? 'scs_key' : 'ss_key');

                    // dd($totalInOut);

                    // Get Todays Productions
                    $todaysProduction = DB::table("daily_productions as dp")
                        ->select(DB::raw("SUM(dp.prod_qty+dp.reject_qty) as total"))
                        ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                        ->where("dp.stl_id", $request->stl_id)
                        ->when($colorCondition, function ($query) use ($request) {
                            $query->where("dp.clr_id", $request->clr_id);
                        })
                        // ->where("dp.clr_id", $request->clr_id)
                        ->where("dp.prod_date", $date)
                        ->where("dp.prod_unit_id", $request->unit_id)
                        ->where("pt.hr_line_id", $request->line_id)
                        ->where("dp.status", "Out")
                        ->value('total');

                    $inKey = $colorCondition ? $request->stl_id . '-' . $request->clr_id . '-In' : $request->stl_id . '-In';

                    $outKey = $colorCondition ? $request->stl_id . '-' . $request->clr_id . '-Out' : $request->stl_id . '-Out';
                    // dd($inKey, $outKey);

                    $data[] = [
                        'total_in' => isset($totalInOut[$inKey]) && isset($totalInOut[$inKey]->total) ? $totalInOut[$inKey]->total : 0,
                        'total_out' => isset($totalInOut[$outKey]) && isset($totalInOut[$outKey]->total) ? $totalInOut[$outKey]->total : 0,
                        'wip' => ($totalInOut[$inKey]->total ?? 0) - ($totalInOut[$outKey]->total ?? 0),
                        'today_prod' => $todaysProduction??0,
                    ];

                    // DB::commit();
                    // return response()->json([
                    //     'type' => 'success',
                    //     'message' => 'Production cleared successfully.',
                    //     'data' => $data
                    // ]);
                }

                // Get All the closed po
                $poIds = DB::table("daily_productions as dp")
                    ->select("dp.po_id")
                    ->where('dp.out_status', 1)->get()->values("po_id")->map(function($item) {
                        return $item->po_id;
                    })->toArray();

                // dump(implode(', ', $poIds));

                // DB::enableQueryLog();
                // 🔄 Get available PO-wise productionable quantity (In - Out)
                $availablePoData = DB::table("daily_productions as dp")
                    ->select(
                        DB::raw("SUM(dp.prod_qty+dp.reject_qty) as total"),
                        DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.status) as lps_key"),
                        "pt.hr_line_id",
                        "dp.po_id",
                        "dp.stl_id",
                        "dp.status",
                        "po.po_ex_fty"
                    )
                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                    ->leftJoin("mr_purchase_order as po", "po.po_id", "dp.po_id")
                    ->leftJoin("po_operation_closes as pcls", "pcls.po_id", "dp.po_id")
                    ->whereNotIn("dp.po_id", $poIds) //closed po
                    ->where([
                        ['pt.hr_line_id', $request->line_id],
                        ['dp.stl_id', $request->stl_id],
                        ['dp.prod_unit_id', $request->unit_id],
                        ['dp.mr_operation_type_id', $request->opr_id]
                    ])
                    ->when($colorCondition, function ($query) use ($request) {
                        $query->where('po.clr_id', $request->clr_id);
                    })
                    ->when($request->opr_id == 2, function ($query) {
                        $query->where(function ($sub) {
                            $sub->whereNull('pcls.is_sewing_close')
                                ->orWhere('pcls.is_sewing_close', '!=', true);
                        });
                    })
                    ->when($request->opr_id == 3, function ($query) {
                        $query->where(function ($sub) {
                            $sub->whereNull('pcls.is_finishing_close')
                                ->orWhere('pcls.is_finishing_close', '!=', true);
                        });
                    })
                    ->groupBy('pt.hr_line_id', 'dp.po_id', 'dp.status', 'dp.stl_id', 'po.po_ex_fty')
                    ->orderBy('po.po_ex_fty')
                    ->get()
                    ->keyBy('lps_key');
                    // dd($availablePoData);
                // dd(DB::getQueryLog());

                if ($availablePoData->count() == 0) {
                    throw new UserDisplayableException("No available PO for production.");
                }

                // 🔎 Build available PO map
                $availablePOs = [];
                foreach ($availablePoData as $key => $po) {
                    if ($po->status === 'In') {
                        $outKey = $request->line_id . '-' . $po->po_id . '-Out';
                        $inQty = $po->total;
                        $outQty = $availablePoData[$outKey]->total ?? 0;
                        $available = $inQty - $outQty;

                        if ($available > 0) {
                            $availablePOs[] = [
                                'po_id' => $po->po_id,
                                'available' => $available,
                                'po_ex_fty' => $po->po_ex_fty,
                            ];
                        }
                    }
                }
                // dd($availablePOs);

                // 🧠 Distribute totalHourQty among POs
                $hourlyQtyLeft = $totalHourQty;
                $insertedDaily = [];

                $avaliablePoIds = collect($availablePOs)->pluck('po_id')->unique()->toArray();
                $clrPoOrderStyle = $this->_getClrPoOrderStyleNoByPoId($avaliablePoIds);
                // dd($clrPoOrderStyle);

                foreach ($availablePOs as &$po) {
                    if ($hourlyQtyLeft <= 0) break;

                    $assignQty = min($hourlyQtyLeft, $po['available']);
                    $hourlyQtyLeft -= $assignQty;
                    // ($request->has('os_order_id') && (int) $request->os_order_id > 0)

                    $insertingData = [
                        'prod_date' => $date,
                        'po_id' => $po['po_id'],
                        'order_id' => $clrPoOrderStyle[$po['po_id']]->order_id,
                        'stl_id' => $clrPoOrderStyle[$po['po_id']]->stl_id,
                        'clr_id' => $clrPoOrderStyle[$po['po_id']]->clr_id,
                        'clr_qty' => $clrPoOrderStyle[$po['po_id']]->po_qty,
                        'hr_unit_id' => $request->unit_id,
                        'e_clr_name' => $clrPoOrderStyle[$po['po_id']]->clr_name,
                        'e_po_no' => $clrPoOrderStyle[$po['po_id']]->po_no,
                        'e_order_code' => ($request->has('os_order_id') && (int) $request->os_order_id > 0) ? $clrPoOrderStyle[$po['po_id']]->os_order_code : $clrPoOrderStyle[$po['po_id']]->order_code,
                        'e_stl_no' => ($request->has('os_order_id') && (int) $request->os_order_id > 0) ? $clrPoOrderStyle[$po['po_id']]->os_stl_no : $clrPoOrderStyle[$po['po_id']]->stl_no,
                        'mr_operation_type_id' => $request->opr_id,
                        'status' => 'Out',
                        'prod_unit_id' => $request->unit_id,
                        'hr_line_id' => $request->line_id,
                        'pt_daily_line_target_id' => $targetId,
                        'prod_qty' => 0, // will update later from hourly
                        'created_by' => auth()->user()->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                        'os_order_id' => ($request->has('os_order_id') && (int) $request->os_order_id > 0) ? $request->os_order_id : null,
                    ];
                    // dd($insertingData);

                    $dailyProdId = DB::table('daily_productions')->insertGetId($insertingData);

                    $insertedDaily[] = [
                        'daily_production_id' => $dailyProdId,
                        'po_id' => $po['po_id'],
                        'available' => $assignQty,
                    ];

                    $po['daily_id'] = $dailyProdId;
                    $po['assigned'] = 0; // track how much filled later
                }

                // ⏱ Assign hourly production outputs
                foreach ($hourlyData as $hour) {
                    $nthHour = $hour['nth_hour'];
                    $qty = (int) $hour['prod_qty'];

                    if ($qty <= 0) continue;

                    foreach ($insertedDaily as &$dp) {
                        if ($qty <= 0 || $dp['available'] <= 0) continue;

                        $assignQty = min($qty, $dp['available']);

                        DB::table('hourly_production_outputs')->insert([
                            'daily_production_id' => $dp['daily_production_id'],
                            'nth_hour' => $nthHour,
                            'hr_line_id' => $request->line_id,
                            'prod_qty' => $assignQty,
                            'production_date' => $date,
                            'created_by' => auth()->user()->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $qty -= $assignQty;
                        $dp['available'] -= $assignQty;
                    }
                }

                // 🔁 Update daily_productions based on inserted hourly totals
                $hourlySums = DB::table('hourly_production_outputs')
                    ->select('daily_production_id', DB::raw('SUM(prod_qty) as total_qty'))
                    ->whereIn('daily_production_id', collect($insertedDaily)->pluck('daily_production_id'))
                    ->groupBy('daily_production_id')
                    ->get();

                foreach ($hourlySums as $row) {
                    DB::table('daily_productions')->where('id', $row->daily_production_id)->update([
                        'prod_qty' => $row->total_qty,
                        'updated_by' => auth()->user()->id,
                        'updated_at' => now(),
                    ]);
                }

                $totalInOut = DB::table("daily_productions as dp")
                        ->select(DB::raw("CONCAT_WS('-', dp.stl_id, dp.status) as ss_key"), DB::raw("CONCAT_WS('-', dp.stl_id, dp.clr_id, dp.status) as scs_key"), DB::raw("SUM(dp.prod_qty) as total"))
                        ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                        ->where("dp.stl_id", $request->stl_id)
                        ->when($colorCondition, function ($query) use ($request) {
                            $query->where("dp.clr_id", $request->clr_id);
                        })
                        ->where("dp.prod_unit_id", $request->unit_id)
                        ->where("pt.hr_line_id", $request->line_id)
                        ->groupBy($colorCondition ? 'scs_key' : 'ss_key')
                        ->get()->keyBy($colorCondition ? 'scs_key' : 'ss_key');

                    // dd($totalInOut);

                // Get Todays Productions
                $todaysProduction = DB::table("daily_productions as dp")
                    ->select(DB::raw("SUM(dp.prod_qty) as total"))
                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                    ->where("dp.stl_id", $request->stl_id)
                    ->when($colorCondition, function ($query) use ($request) {
                        $query->where("dp.clr_id", $request->clr_id);
                    })
                    // ->where("dp.clr_id", $request->clr_id)
                    ->where("dp.prod_date", $date)
                    ->where("dp.prod_unit_id", $request->unit_id)
                    ->where("pt.hr_line_id", $request->line_id)
                    ->where("dp.status", "Out")
                    ->value('total');

                $inKey = $colorCondition ? $request->stl_id . '-' . $request->clr_id . '-In' : $request->stl_id . '-In';

                $outKey = $colorCondition ? $request->stl_id . '-' . $request->clr_id . '-Out' : $request->stl_id . '-Out';

                $data = [
                    'total_in' => isset($totalInOut[$inKey]) && isset($totalInOut[$inKey]->total) ? $totalInOut[$inKey]->total : 0,
                    'total_out' => isset($totalInOut[$outKey]) && isset($totalInOut[$outKey]->total) ? $totalInOut[$outKey]->total : 0,
                    'wip' => ($totalInOut[$inKey]->total ?? 0) - ($totalInOut[$outKey]->total ?? 0),
                    'today_prod' => $todaysProduction,
                ];

                // DB::commit();
                // DB::rollback();
                // Start : Event Firing Area
                collect($insertedDaily)->pluck('daily_production_id')->map(function ($_dpId) use ($request) {
                    // Start: Event Firing Area
                    $hrsData = DB::table('hourly_production_outputs')->select("id")->where('daily_production_id', $_dpId)->get();

                    $hrsData->map(function ($_data) use ($request)  {
                        // $broadcastableData = $this->hourlyProductionService->getBoradcastableDataWithSpecificHour($_data->id);

                        $broadcastableData = collect(DB::table("pt_sewing_daily_line_targets as pt")
                            ->select(
                                "dp.prod_date as production_date",
                                "dp.prod_unit_id",
                                "pt.hr_floor_id",
                                "pt.hr_line_id",
                                "pt.hour as production_hrs",
                                "pt.target_qty",
                                "h.nth_hour",
                                DB::raw("SUM(h.prod_qty) as prod_qty"),
                                DB::raw("SUM(dp.prod_qty) as daily_total")
                            )
                            ->leftJoin("daily_productions as dp", "dp.pt_daily_line_target_id", "pt.id")
                            ->leftJoin("hourly_production_outputs as h", "h.daily_production_id", "dp.id")
                            ->where("dp.prod_unit_id", $request->unit_id)
                            ->where("dp.prod_date", $request->date)
                            ->where("pt.hr_line_id", $request->line_id)
                            ->when($_data->id ?? null, function ($query, $id) {
                                $nthHour = DB::table("hourly_production_outputs")->where("id", $id)->value("nth_hour");
                                if ($nthHour !== null) {
                                    $query->where("h.nth_hour", $nthHour);
                                }
                            })
                            ->groupBy(
                                "dp.prod_date",
                                "dp.prod_unit_id",
                                "pt.hr_floor_id",
                                "pt.hr_line_id",
                                "pt.hour",
                                "pt.target_qty",
                                "h.nth_hour"
                            )
                            ->first())->toArray();

                        Log::debug(print_r($broadcastableData, true));
                        event(new HourlyProductionUpdateSpecificHourEvent($broadcastableData));
                    });
                });
            });
            // Get or create target
            // $targetId = DB::table('pt_sewing_daily_line_targets')->where([
            //     ['hr_unit_id', $request->unit_id],
            //     ['hr_floor_id', $request->floor_id],
            //     ['hr_line_id', $request->line_id],
            //     ['production_date', $date],
            //     ['opr_id', $request->opr_id],
            // ])->value('id');

            // if (!$targetId) {
            //     $targetId = DB::table('pt_sewing_daily_line_targets')->insertGetId([
            //         'hr_unit_id' => $request->unit_id,
            //         'hr_floor_id' => $request->floor_id,
            //         'hr_line_id' => $request->line_id,
            //         'production_date' => $date,
            //         'opr_id' => $request->opr_id,
            //         'hour' => 8,
            //         'target_qty' => 10000,
            //         'created_by' => auth()->user()->id,
            //         'updated_by' => auth()->user()->id,
            //         'created_at' => now(),
            //         'updated_at' => now(),
            //     ]);
            // }

            // $colorCondition = $request->has('with_color') && $request->with_color == "true" || $request->with_color == true;

            
            // End: Event Firing Area
            DB::commit();

            return response()->json([
                'type' => 'success',
                'message' => 'Production data saved successfully.',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'type' => 'error',
                'message' => 'Failed to save production.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function _getClrPoOrderStyleNoByPoId(array $poIds)
    {
        // dd($poIds);
        if (count($poIds) == 0) {
            throw new UserDisplayableException("Valid PO Required!");
        }

        return DB::table("mr_purchase_order as p")
            ->select(
                "oo.id as os_order_id",
                "p.po_id", 
                "p.po_no", 
                "o.unit_id as hr_unit_id", 
                "o.order_id",
                "oo.os_order_code",
                "o.order_code",
                // DB::raw("CASE WHEN oo.os_order_code IS NOT NULL THEN oo.os_order_code ELSE o.order_code END as order_code"),
                // "o.order_code", 
                "s.stl_id", 
                "s.stl_no",
                "oo.style as os_stl_no",
                // DB::raw("CASE WHEN oo.style IS NOT NULL THEN oo.style ELSE s.stl_no END as stl_no"),
                // "s.stl_no", 
                "c.clr_id", 
                "c.clr_name", 
                DB::raw("CASE WHEN ooc.clr_qty IS NOT NULL THEN ooc.clr_qty ELSE p.po_qty END as po_qty")
                // "p.po_qty"
                )
            ->leftJoin("mr_material_color as c", "c.clr_id", "p.clr_id")
            ->leftJoin("mr_order_entry as o", "o.order_id", "p.mr_order_entry_order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "o.mr_style_stl_id")
            ->leftJoin("mbm_os.os_orders as oo", "oo.mr_order_id", "o.order_id")
            ->leftJoin("mbm_os.os_order_color as ooc", function ($j) {
                $j->on('oo.id', '=', 'ooc.os_order_id')
                    ->whereColumn('p.po_id', 'ooc.po_id');
            })
            ->whereIn('p.po_id', $poIds)
            ->get()
            ->keyBy('po_id');
    }

    public function realTimeProduction()
    {
        try {
            $data = [
                'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3,8])->sortByDesc('hr_unit_name')->values(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'status' => ['in' => 'In', 'out' => 'Out'],
                'current_date' => now()->format('Y-m-d'),
                'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
                'floors_n_lines' => [
                    '2' => $this->_getUnitWiseFloorsNLines(2),
                    '3' => $this->_getUnitWiseFloorsNLines(3)
                ]
            ];
            if(isset($request->unit_id)){
                $data['unit_id'] = $request->unit_id??1;
            }

            return view('production.hourly-production-report.finish-productions', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function getHourlyProductionData(Request $request)
    {
        // dd($request->all());
        $statusCode = 200;
        $data['type'] = 'error';

        if (empty($request->floor_id)) {
            $request->floor_id = 'all';
        }

        if ($request->floor_id != 'all') {
            try {
                $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty')
                                                    ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id);
                if($request->floor_id != 'all') {
                    $queryDailyLine->where('hr_floor_id', $request->floor_id);
                }
                $dailyLineTarget = $queryDailyLine->get();

                $data['daily_target'] = $dailyLineTarget->keyBy('hr_line_id')->toArray();

                $prodData = [];

                // dump(collect($dailyLineTarget)->pluck('hr_line_id'));
                $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                // dd($lineId);
                $hourData = DB::table('hourly_production_outputs as h')
                                ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id',
                                        DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"),
                                        DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"), 'h.nth_hour', 'h.prod_qty',
                                        DB::raw("'0' as daily_total")
                                        // 'dp.prod_qty as daily_total'
                                        )
                                // ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                ->join('pt_sewing_daily_line_targets as pt', 'h.hr_line_id', 'pt.hr_line_id')
                                ->where("pt.opr_id", $request->opr_id)
                                ->where("h.production_date", $request->production_date)
                                // ->where("h.hr_line_id", "pt.hr_line_id")
                                ->where("pt.production_date", $request->production_date)
                                // ->where("dp.status", "Out")
                                ->whereIn("h.hr_line_id", $lineId)->get();
                // dd($hourData);
                $main = [];

                $largestNthHour = 0;

                collect($hourData)->groupBy(['hr_line_id', 'nth_hour'])->map(function($lineQ, $lk) use (&$main, &$largestNthHour) {
                    $main[$lk] = [];

                    collect($lineQ)->map(function($hQ, $hk) use (&$main, $lk, &$largestNthHour) {
                        $main[$lk]['hours'][$hk] = $hQ->sum('prod_qty');
                        $main[$lk]['production_hours'] = (int)$hQ->first()->production_hrs;
                        $main[$lk]['target_quantity'] = (int)$hQ->first()->target_qty;
                        $maxNthHrOnThisItr = $hQ->max('nth_hour');
                        if ($largestNthHour < $maxNthHrOnThisItr) {
                            $largestNthHour = $maxNthHrOnThisItr;
                        }

                        return $hQ;
                    });

                    return $lineQ;
                });

                collect($main)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour) {
                    $main[$lineK]['total_production'] = collect($lineQ['hours'])->sum();
                    $main[$lineK]['balance_production'] = $main[$lineK]['target_quantity'] - $main[$lineK]['total_production'];
                    $main[$lineK]['average_target'] = round($main[$lineK]['target_quantity'] / $main[$lineK]['production_hours']);
                    $lastHour = array_key_last($main[$lineK]['hours']); // entryed hours

                    if ($lastHour >= $main[$lineK]['production_hours']) {
                        $main[$lineK]['current_target'] = $main[$lineK]['balance_production'];
                        if ($largestNthHour < $lastHour) {
                            $largestNthHour = $lastHour;
                        }
                    } else {
                        $main[$lineK]['current_target'] = round($main[$lineK]['balance_production']/($main[$lineK]['production_hours'] - $lastHour));

                        if ($largestNthHour < $main[$lineK]['production_hours']) {
                            $largestNthHour = $main[$lineK]['production_hours'];
                        }
                    }
                });

                $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id');

                $data['value'] = $main;
                $data['largest_nth_hour'] = intval($largestNthHour);
                $data['type'] = 'success';

            } catch (\Throwable $e) {
                // dd($e->getMessage());
                Log::debug($e->getMessage());

                $data['message'] = "Something went wrong while generating report. Please try later. Thank you.";
            }
        } else {
            try {

                $queryDailyLine = DailyLineTarget::select('id', 'hr_line_id', 'hour', 'target_qty', 'temp_target_qty', 'hr_floor_id')
                        ->where('production_date', $request->production_date)->where('hr_unit_id', $request->unit_id)
                        ->where('opr_id', $request->opr_id);

                if ($request->floor_id != 'all') {
                    $queryDailyLine->where('hr_floor_id', $request->floor_id);
                }

                $dailyLineTarget = $queryDailyLine->get();

                $data['daily_target'] = $queryDailyLine->get()->keyBy('hr_line_id')->groupBy('hr_floor_id', true);

                // $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                $lineId = collect($dailyLineTarget)->pluck('hr_line_id');
                $hourData = DB::table('hourly_production_outputs as h')
                                ->select('h.production_date', 'pt.hr_unit_id as prod_unit_id', 'pt.hr_floor_id', 'h.hr_line_id',
                                DB::raw("CASE WHEN pt.hour = 0 THEN '10' ELSE pt.hour END as production_hrs"),
                                DB::raw("CASE WHEN pt.target_qty = 0 THEN pt.temp_target_qty ELSE pt.target_qty END as target_qty"),
                                'h.nth_hour', 'h.prod_qty',
                                DB::raw("'0' as daily_total"),
                                'dp.stl_id'
                                // 'dp.prod_qty as daily_total'
                                )
                                ->join('daily_productions as dp', 'dp.id', 'h.daily_production_id')
                                ->join('pt_sewing_daily_line_targets as pt', 'h.hr_line_id', 'pt.hr_line_id')
                                ->where("h.production_date", $request->production_date)
                                ->where("pt.opr_id", $request->opr_id)
                                // ->where("dp.status", "Out")
                                ->where("pt.production_date", $request->production_date)
                                ->whereIn("h.hr_line_id", $lineId)->get();

                $styleIds = $hourData->pluck('stl_id')->unique()->toArray();

                $styleInfos = DB::table("mr_style as s")->select("s.stl_id", "s.stl_no", "s.stl_smv", "s.production_smv", "s.unit_wise_stl_smv", "s.unit_wise_production_smv", "s.ie_unit_id", "s.unit_id", "t.prd_type_name", "b.b_shortname")
                    ->leftJoin("mr_product_type as t", "t.prd_type_id", "s.prd_type_id")
                    ->leftJoin("mr_buyer as b", "b.b_id", "s.mr_buyer_b_id")
                    ->whereIn("stl_id", $styleIds)
                    ->get()->keyBy('stl_id');

                // Calculating Present Man Power
                $attendanceTable = null;
                switch ($request->unit_id) {
                    case 1:
                        $attendanceTable = 'hr_attendance_mbm';
                        break;
                    case 2:
                        $attendanceTable = 'hr_attendance_ceil';
                        break;
                    case 3:
                        $attendanceTable = 'hr_attendance_aql';
                        break;
                    default:
                        $attendanceTable = null;
                }

                // dd($attendanceTable, $lineId->unique()->toArray());

                // DB::enableQueryLog();
                $manPowerByLine = DB::table($attendanceTable . " as a")
                    ->select(DB::raw("COUNT('a.in_date') as mp"), 'a.line_id')
                    ->leftJoin("hr_as_basic_info as i", "i.as_id", "a.as_id")
                    ->whereIn("i.as_designation_id", [283,298,329,374,398,400,405,414,425,454,472, 255,271,285,315,355, 201,426,473])
                    ->whereIn("a.line_id", $lineId->unique()->toArray())
                    ->where("in_date", $request->production_date)
                    ->groupBy('a.line_id')
                    ->get()->keyBy('line_id')->map(function ($item) {
                        return $item->mp;
                    });

                // dd(DB::getQueryLog(), $manPowerByLine);

                $lineIdArr = $lineId->toArray();

                $lineNamesById = $data['lines'] = collect(line_by_id())->pluck('hr_line_name', 'hr_line_id')
                ->map(function ($line, $k) use ($lineIdArr) {
                    // dump($line, $lineIdArr);
                    return in_array($k, $lineIdArr) ? $line : false;
                    // return in_array($line, $lineIdArr);
                })->filter();
                // dd($data['lines']);

                $main = [];
                $largestNthHour = 0;
                collect($hourData)->map(function($hData) use ($styleInfos) {
                    // dd($styleInfos, $hData->stl_id);
                    $hData->style_no = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->stl_no) ? $styleInfos[$hData->stl_id]->stl_no : '';
                    $hData->smv = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->production_smv) && (int)$styleInfos[$hData->stl_id]->production_smv > 0 ? $styleInfos[$hData->stl_id]->production_smv : $styleInfos[$hData->stl_id]->stl_smv;
                    $hData->buyer = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->b_shortname) ? $styleInfos[$hData->stl_id]->b_shortname : '-';
                    $hData->prd_type_name = isset($styleInfos[$hData->stl_id]) && isset($styleInfos[$hData->stl_id]->prd_type_name) ? $styleInfos[$hData->stl_id]->prd_type_name : '-';

                    return $hData;
                })->groupBy(['hr_floor_id', 'hr_line_id','stl_id', 'nth_hour'])->map(function($floorQ, $fk) use (&$main, $largestNthHour, $manPowerByLine, $lineNamesById) {

                    collect($floorQ)->map(function($lineQ, $lk) use (&$main, $fk, &$largestNthHour, $manPowerByLine, $lineNamesById) {

                        collect($lineQ)->map(function($stlQ, $sk) use (&$main, $fk, $lk, &$largestNthHour, $manPowerByLine, $lineNamesById) {
                            // dd($stlQ, $sk);

                            collect($stlQ)->map(function($hQ, $hk) use (&$main, $fk, $lk, $sk, &$largestNthHour, $manPowerByLine, $lineNamesById)  {
                                $main[$fk][$lk][$sk]['buyer'] = $hQ->first()->buyer;
                                $main[$fk][$lk][$sk]['style'] = $hQ->first()->style_no;
                                $main[$fk][$lk][$sk]['prod_type'] = $hQ->first()->prd_type_name;
                                $main[$fk][$lk][$sk]['smv'] = (float)$hQ->first()->smv;
                                $main[$fk][$lk][$sk]['line_id'] = $lk;
                                $main[$fk][$lk][$sk]['line_name'] = $lineNamesById[$lk]??'-';
                                $main[$fk][$lk][$sk]['hours'][$hk] = $hQ->sum('prod_qty');
                                $main[$fk][$lk][$sk]['production_hours'] = (int)$hQ->first()->production_hrs;
                                $main[$fk][$lk][$sk]['target_quantity'] = (int)$hQ->first()->target_qty;
                                $main[$fk][$lk][$sk]['mp'] = (float)$manPowerByLine[$lk];

                                $maxNthHrOnThisItr = $hQ->max('nth_hour');
                                if ($largestNthHour < $maxNthHrOnThisItr) {
                                    $largestNthHour = $maxNthHrOnThisItr;
                                }
                                return $hQ;
                            });

                        });
                        return $lineQ;
                    });
                    return $floorQ;
                });

                collect($main)->map(function($floorQ, $floorK) use (&$main, &$largestNthHour) {
                    collect($floorQ)->map(function($lineQ, $lineK) use (&$main, &$largestNthHour, $floorK) {

                        collect($lineQ)->map(function($stlQ, $sk) use (&$main, &$largestNthHour, $floorK, $lineK) {

                            $main[$floorK][$lineK][$sk]['total_production'] = collect($stlQ['hours'])->sum();
                            $main[$floorK][$lineK][$sk]['balance_production'] = $main[$floorK][$lineK][$sk]['target_quantity'] - $main[$floorK][$lineK][$sk]['total_production'];
                            $main[$floorK][$lineK][$sk]['average_target'] = round($main[$floorK][$lineK][$sk]['target_quantity'] / $main[$floorK][$lineK][$sk]['production_hours']);
                            $lastHour = array_key_last($main[$floorK][$lineK][$sk]['hours']); // entryed hours

                            if ($lastHour >= $main[$floorK][$lineK][$sk]['production_hours']) {
                                $main[$floorK][$lineK][$sk]['current_target'] = $main[$floorK][$lineK][$sk]['balance_production'];

                                if ($largestNthHour < $lastHour) {
                                    $largestNthHour = $lastHour;
                                }
                            } else {
                                $main[$floorK][$lineK][$sk]['current_target'] = round($main[$floorK][$lineK][$sk]['balance_production']/($main[$floorK][$lineK][$sk]['production_hours'] - $lastHour));

                                if ($largestNthHour < $main[$floorK][$lineK][$sk]['production_hours']) {
                                    $largestNthHour = $main[$floorK][$lineK][$sk]['production_hours'];
                                }
                            }
                        });
                    });
                });

                collect($main)->map(function($floorQ, $floorK) use (&$main) {
                    collect($floorQ)->map(function($lineQ, $lineK) use (&$main, $floorK) {
                        collect($lineQ)->map(function($stlQ, $sk) use (&$main, $floorK, $lineK) {
                            collect($stlQ['hours'])->map(function($hrs, $hk) use (&$main, $floorK, $lineK, $sk) {
                                $main[$floorK][$lineK][$sk]['_hours'][$hk]['value'] = $hrs;
                                $main[$floorK][$lineK][$sk]['_hours'][$hk]['class'] = $hrs;
                                if ($main[$floorK][$lineK][$sk]['average_target'] < $hrs) {
                                    $main[$floorK][$lineK][$sk]['_hours'][$hk]['class'] = 'table-success';
                                } else {
                                    $main[$floorK][$lineK][$sk]['_hours'][$hk]['class'] = 'bg-danger text-warning font-weight-bold';
                                }
                            });
                        });
                    });
                });

                $head = [];
                for ($i=0; $i <= $largestNthHour; $i++) {
                    $head[$i] = $i;
                }

                $summary = [];
                $summary['hours'] = collect($main)->map(function($q) use ($head) {
                    return collect($q)->map(function ($_q) use ($head) {
                        $qHour = array_column($_q, 'hours');
                        return collect($head)->map(function($h)use($qHour){
                            return collect($qHour)->sum($h)??0;
                        });
                    });
                });

                $summary['target_qty'] = collect($data['daily_target'])->map(function ($q) {
                    return $q->sum('target_qty');
                });

                $summary['total_target_qty'] = collect($summary['target_qty'])->sum();

                $summary['total_production'] = collect($main)->map(function($q, $k) {
                    return collect($q)->map(function ($_q) {
                        return ['total' => collect($_q)->sum('total_production')];
                    })->sum('total');
                });

                $summary['balance_production'] = collect($main)->map(function($q, $k) {
                    return collect($q)->map(function ($_q) {
                        return ['total' => collect($_q)->sum('balance_production')];
                    })->sum('total');
                    // return collect($q)->sum('balance_production');
                });
                $summary['total_hours'] = collect($head)->map(function($h) use ($summary) {
                    return collect($summary['hours'])->map(function ($hrs) use ($h) {
                        return [$h => $hrs->sum($h)];
                    })->sum($h);
                });
                $summary['total_total_production'] = collect($summary['total_production'])->sum();
                $summary['total_balance_productions'] = collect($summary['balance_production'])->sum();


                $data['summary'] = $summary;
                $data['value'] = $main;
                // dd($main);
                $data['largest_nth_hour'] = intval($largestNthHour);
                $data['type'] = 'success';

            } catch (\Throwable $e) {
                Log::debug($e->getMessage());

                $data['message'] = "Something went worng while generating report. Please try later. Thank you.";
            }

        }
        // dd($data);
        return response()->json($data, $statusCode);
    }

    // public function styleListGet(Request $request)
    // {
    //     DB::table("mr_style as s")
    //         ->select("s.stl_id", "s.stl_no", "")
    //         ->leftJoin("mr_order_entry as o", "o.mr_style_stl_id", "s.stl_id")
    //         ->leftJoin("mr_purchase_order as po", "po.mr_order_entry_order_id", "o.order_id")
    //         ->leftJoin("po_operation_closes as pcls", "pcls.po_id", "dp.po_id")
    //         ->leftJoin("daily_line_style_target as tg", "tg.style_id", "s.stl_id")
    //         ->when($request->opr_id == 2, function ($query) {
    //             $query->where(function ($sub) {
    //                 $sub->whereNull('pcls.is_sewing_close')
    //                     ->orWhere('pcls.is_sewing_close', '!=', true);
    //             });
    //         })
    //         ->when($request->opr_id == 3, function ($query) {
    //             $query->where(function ($sub) {
    //                 $sub->whereNull('pcls.is_finishing_close')
    //                     ->orWhere('pcls.is_finishing_close', '!=', true);
    //             });
    //         });
    // }

    // public function styleListGet(Request $request) {
    // //    po_operation_closes
    //     $poIds = DB::table("mr_purchase_order as po")
    //             ->select("po.po_id")
    //             ->leftJoin("po_operation_closes as pcls", "po.po_id", "pcls.po_id")
    //             ->when($request->opr_id == 2, function ($query) {
    //                 $query->where(function ($sub) {
    //                     $sub->whereNull('pcls.is_sewing_close')
    //                         ->orWhere('pcls.is_sewing_close', '!=', true);
    //                 });
    //             })
    //             ->when($request->opr_id == 3, function ($query) {
    //                 $query->where(function ($sub) {
    //                     $sub->whereNull('pcls.is_finishing_close')
    //                         ->orWhere('pcls.is_finishing_close', '!=', true);
    //                 });
    //             })->distinct()->get()->toArray();

    //     $styles = DB::table("mr_purchase_order as po")
    //         ->select("s.stl_id", "s.stl_no as e_stl_no", "oe.order_code", "po.po_no")
    //         ->whereIn('po_id', $poIds)
    //         ->leftJoin("mr_order_entry as oe", "oe.order_id", "po.mr_order_entry_order_id")
    //         ->leftJoin("mr_style as s", "s.stl_id", "oe.mr_style_stl_id")
    //         ->get();

    //     $target_date = DB::table('pt_sewing_daily_line_targets as tgt')
    //             ->leftJoin("daily_line_style_targets as dlst", "dlst.pt_sewing_id", "tgt.id")
    //             ->select("dlst.*", DB::raw('SUM(dlst.target_qty) as target_qty'), "tgt.hr_line_id", "tgt.hr_floor_id")
    //             ->where('tgt.hr_unit_id', $request->unit_id)
    //             ->where('tgt.production_date', $request->production_date)
    //             ->where("tgt.opr_id", $request->opr_id)
    //             ->whereIn("tgt.hr_floor_id", $request->floors)
    //             ->groupBy('style_id')
    //             ->get()->keyBy('style_id');

    //     $styles->map(function ($q) use ($target_date) {
    //         $q->lines_style_for_target = isset($target_date[$q->stl_id]) ? $target_date[$q->stl_id]->target_qty : 0;
    //         return $q;
    //     });

    //     return response()->json($styles, 200);
    // }

    public function styleListGet(Request $request)
    {
        $poIds = DB::table("mr_purchase_order as po")
            ->select("po.po_id")
            ->leftJoin("po_operation_closes as pcls", "po.po_id", "pcls.po_id")
            ->when($request->opr_id == 2, function ($query) {
                $query->where(function ($sub) {
                    $sub->whereNull('pcls.is_sewing_close')
                        ->whereNull('pcls.is_finishing_close')
                        ->orWhere('pcls.is_finishing_close', '!=', true)
                        ->orWhere('pcls.is_sewing_close', '!=', true);
                });
            })
            ->when($request->opr_id == 3, function ($query) {
                $query->where(function ($sub) {
                    $sub->whereNull('pcls.is_finishing_close')
                        ->orWhere('pcls.is_finishing_close', '!=', true);
                });
            })
            ->pluck("po.po_id");

        if ($poIds->isEmpty()) {
            return response()->json([], 200);
        }

        $styles = DB::table("daily_productions as dp")
            ->select("s.stl_id", "dp.po_id",  DB::raw("CONCAT_WS('-', s.stl_no, se.se_name, s.stl_year) as e_stl_no"))
            ->where('dp.mr_operation_type_id', 1)
            ->whereIn('dp.po_id', $poIds)
            // ->leftJoin("mr_order_entry as oe", "oe.order_id", "po.mr_order_entry_order_id")
            ->leftJoin("mr_style as s", "s.stl_id", "dp.stl_id")
            ->leftJoin("mr_season as se", "s.mr_season_se_id", "se.se_id")
            ->groupBy("s.stl_id")
            ->get();

        // $styles = DB::table("mr_purchase_order as po")
        //         ->select("s.stl_id", "s.stl_no as e_stl_no", "oe.order_code", "po.po_no")
        //         ->whereIn('po.po_id', $poIds)
        //         ->leftJoin("mr_order_entry as oe", "oe.order_id", "po.mr_order_entry_order_id")
        //         ->leftJoin("mr_style as s", "s.stl_id", "oe.mr_style_stl_id")
        //         ->groupBy("s.stl_id")
        //         ->get();

        // DB::enableQueryLog();
        $target_date = DB::table('pt_sewing_daily_line_targets as tgt')
            ->leftJoin("daily_line_style_targets as dlst", "dlst.pt_sewing_id", "tgt.id")
            ->select("dlst.style_id", DB::raw('SUM(dlst.target_qty) as target_qty'), "dlst.stl_no", "tgt.shift")
            ->where('tgt.hr_unit_id', $request->unit_id)
            ->where('tgt.production_date', $request->production_date)
            ->where('tgt.opr_id', $request->opr_id)
            ->whereIn('tgt.hr_floor_id', $request->floors)
            ->where('tgt.hr_line_id', $request->hr_line_id)
            ->where('tgt.shift', array_search($request->shift, DailyLineTarget::$shifts, true))
            ->groupBy('dlst.style_id')
            ->get()
            ->keyBy('style_id');

        // dd(DB::getQueryLog());
        // dump($target_date);

        $styles->map(function ($q) use ($target_date) {
            $q->e_stl_no = $target_date[$q->stl_id]->stl_no ?? $q->e_stl_no;
            $q->lines_style_for_target = $target_date[$q->stl_id]->target_qty ?? 0;

            return $q;
        });
        $stylesAll = collect($styles)->sortByDesc('lines_style_for_target')->values()->toArray();
        return response()->json($stylesAll, 200);
    }

    public function styleSearch(Request $request)
    {
        $search_text = $request->search ?? null;
        $data = [];
        $data = DB::table("mr_order_entry as oe")
            ->select(
                "s.stl_id", 
                DB::raw("CASE WHEN oo.style IS NOT NULL THEN oo.style ELSE s.stl_no END as e_stl_no"),
                // "s.stl_no as e_stl_no", 
                DB::raw("CONCAT_WS('-', CASE WHEN oo.style IS NOT NULL THEN oo.style ELSE s.stl_no END, se.se_name, s.stl_year) as stl_no_name"))
            ->leftJoin("mr_purchase_order as po", "oe.order_id", "po.mr_order_entry_order_id")
            ->leftJoin("mr_style as s", "oe.mr_style_stl_id", "s.stl_id")
            ->leftJoin("mbm_os.os_orders as oo", "oo.mr_order_id", "oe.order_id")
            ->leftJoin("mbm_os.os_order_color as ooc", function ($q) {
                $q->on('oo.id', '=', 'ooc.os_order_id')
                ->whereColumn('po.po_id', 'ooc.po_id');
            })
            ->leftJoin("mr_season as se", "s.mr_season_se_id", "se.se_id")
            ->where(function ($q) use ($search_text) {
                // is search text contains GSLB then perform where search on oo.style column
                if (substr($search_text, 0, 4) === 'GSLB') {
                    $q->where("oo.style", 'LIKE', $search_text);
                } else {
                    $q->where('s.stl_no', 'LIKE', "%{$search_text}%")
                        ->orWhere('s.stl_id', 'LIKE', "%{$search_text}%");
                }
                // else search on s.stl_no
                    
            })
            ->groupBy("s.stl_id")
            ->get();

        // $data = DB::table("mr_style as s")
        //     ->leftJoin("mr_season as se", "s.mr_season_se_id", "se.se_id")
        //     ->select("s.stl_id", "s.stl_no as e_stl_no",
        //         DB::raw("CONCAT_WS('-', s.stl_no, se.se_name, s.stl_year) as stl_no_name"))
        //     ->where(function ($q) use ($search_text) {
        //             $q->where('s.stl_no', 'LIKE', "%{$search_text}%")
        //                 ->orWhere('s.stl_id', 'LIKE', "%{$search_text}%");
        //     })
        //     ->get();

        return response()->json($data, 200);
    }

}
