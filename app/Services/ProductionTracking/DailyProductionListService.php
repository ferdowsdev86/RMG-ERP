<?php

namespace App\Services\ProductionTracking;

use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Floor;
use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\ProductSize;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\PurchaseOrder;
use PhpParser\Node\Expr\Cast\Array_;
use App\Packages\QueryExtra\QueryExtra;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Validator;
use App\Exceptions\UserDisplayableException;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\ProductionTracking\Sewing\DailyProductionSize;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use App\Models\ProductionTracking\Sewing\DailyLineAchivementHistory;

class DailyProductionListService extends BaseService
{
    public $dailyProduction;

    public function __construct(DailyProduction $dailyProduction)
    {
        $this->dailyProduction = $dailyProduction;
    }

    private function parentQuery(): Builder
    {
        $filter = json_decode(request()->filter);
        $query = DailyProduction::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->with([
            'unit:hr_unit_id,hr_unit_short_name',
            'dailyLineTarget.floor:hr_floor_id,hr_floor_name',
            'dailyLineTarget.line:hr_line_id,hr_line_name',
            'operationType:opr_id,opr_name',
            'style:stl_id,stl_no',
            'order:order_id,order_code,mr_buyer_b_id',
            'purchaseOrder:po_id,po_no,po_qty',
            'materialColor:clr_id,clr_name'
        ]);

        if (request()->filled('search') && request()->get('search') != "" || !empty(array_filter((array)$filter))) {
            $searchKey = request()->get('search');
            $conditionType = request()->filled('search') ? 'orWhereHas' : 'whereHas';
            $query = $query->whereHas('unit', function (Builder $unit_builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
                if ($filter->unit_name != "") $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$filter->unit_name}%");
            })->{$conditionType}('dailyLineTarget.floor', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('hr_floor_name', 'LIKE', "%{$searchKey}%");
                if ($filter->floor != "") $builder->where('hr_floor_name', 'LIKE', "%{$filter->floor}%");
            })->{$conditionType}('dailyLineTarget.line', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('hr_line_name', 'LIKE', "%{$searchKey}%");
                if ($filter->lines != "") $builder->where('hr_line_name', 'LIKE', "%{$filter->lines}%");
            })->{$conditionType}('style', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('stl_no', 'LIKE', "%{$searchKey}%");
                if ($filter->style != "") $builder->where('stl_no', 'LIKE', "%{$filter->style}%");
            })->{$conditionType}('order', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('order_code', 'LIKE', "%{$searchKey}%");
                if ($filter->order != "") $builder->where('order_code', 'LIKE', "%{$filter->order}%");
            })->{$conditionType}('purchaseOrder', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('po_no', 'LIKE', "%{$searchKey}%");
                if ($filter->po != "") $builder->where('po_no', 'LIKE', "%{$filter->po}%");
            })->{$conditionType}('materialColor', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('clr_name', 'LIKE', "%{$searchKey}%");
                if ($filter->color != "") $builder->where('clr_name', 'LIKE', "%{$filter->color}%");
            })->{$conditionType}('operationType', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('opr_name', 'LIKE', "%{$searchKey}%");
                if ($filter->operation_type != "") $builder->where('opr_name', 'LIKE', "%{$filter->operation_type}%");
                if ($filter->mr_operation_type_id != "") $builder->where('opr_id', $filter->mr_operation_type_id);
            })->{$conditionType}('dailyLineTarget', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('production_date', $searchKey);
                if ($filter->production_date != "") $builder->where('production_date', $filter->production_date);
                if ($filter->from_production_date != "" && $filter->to_production_date != "") $builder->whereBetween('production_date', [$filter->from_production_date, $filter->to_production_date]);
            });
            if (request()->filled('search')) {
                $query = $query
                    ->orWhere('status', 'LIKE', "%{$searchKey}%")
                    ->orWhere('prod_qty', $searchKey);
            }
            if ($filter->status) $query = $query->where('status', 'LIKE', "%{$filter->status}%");
            if ($filter->prod_qty) $query = $query->where('prod_qty', $filter->prod_qty);
        }
        return $query;
    }


    public function getListData(): LengthAwarePaginator
    {
        $query = $this->parentQuery();

        $query = $query->when(request()->filled('sortBy'), function (Builder $builder) {
            $sortEx = explode('.', request()->get('sortBy'));
            if (count($sortEx) > 1) {
                $sortBy = $sortEx[1];
            } else {
                $sortBy = $sortEx[0];
            }
            if (request()->get('sortDesc') === 'true') {
                if ($sortBy == 'hr_unit_short_name') {
                    $builder->orderBy('hr_unit.hr_unit_short_name', 'desc');
                } elseif ($sortBy == 'hr_floor_name') {
                    $builder->orderBy('hr_floor.hr_floor_name', 'desc');
                } elseif ($sortBy == 'hr_line_name') {
                    $builder->orderBy('hr_line.hr_line_name', 'desc');
                } elseif ($sortBy == 'target_qty') {
                    $builder->orderBy('target_qty', 'desc');
                }
            } else {
                if ($sortBy == 'hr_unit_short_name') {
                    $builder->orderBy('hr_unit.hr_unit_short_name', 'asc');
                } elseif ($sortBy == 'hr_floor_name') {
                    $builder->orderBy('hr_floor.hr_floor_name', 'asc');
                } elseif ($sortBy == 'hr_line_name') {
                    $builder->orderBy('hr_line.hr_line_name', 'asc');
                } elseif ($sortBy == 'production_date') {
                    $builder->orderBy('production_date', 'asc');
                } elseif ($sortBy == 'target_qty') {
                    $builder->orderBy('target_qty', 'asc');
                }
            }
        })
            ->when(!request()->filled('sortBy'), function (Builder $builder) {
                $builder->orderBy('id', 'desc');
            });

        if (request()->filled('itemsPerPage')) {
            $itemsPerPage = request()->get('itemsPerPage');
            if ($itemsPerPage == -1) {
                $itemsPerPage = $query->count();
            }
        }
        return $query->paginate($itemsPerPage);
    }

    public function getDailyProductionReportData()
    {
        $dailyProductionReport = $this->parentQuery();
        $operation = Operation::pluck('opr_name','opr_id');
        // dd($dailyProductionReport->pluck('po_id'));
        $dailyProductionAllData = DB::table('daily_productions')
        ->whereIn('po_id', $dailyProductionReport->pluck('po_id'))
        // ->where('prod_unit_id', $dailyProductionReport->first()->hr_unit_id)
        ->get();
        $dailyProductionAllData = $dailyProductionAllData->groupBy(['hr_unit_id','stl_id','order_id','po_id','clr_id','mr_operation_type_id','status','washing_status']);

            return $dailyProductionReport->get()->map(function ($dailyProduction) use ($operation, $dailyProductionAllData) {
            $operation = $operation[$dailyProduction->mr_operation_type_id];
            // $dailyProductionQty = collect($dailyProductionAllData)
            // ->where('hr_unit_id',$dailyProduction->hr_unit_id)
            // ->where('stl_id',$dailyProduction->stl_id)
            // ->where('order_id',$dailyProduction->order_id)
            // ->where('po_id',$dailyProduction->po_id)
            // ->where('clr_id',$dailyProduction->clr_id)
            // ->where('mr_operation_type_id',$dailyProduction->mr_operation_type_id)
            // ->where('status',$dailyProduction->status)
            // ->where('washing_status',$operation == 'Wash' ? $dailyProduction->washing_status : null);
            $dailyProductionQty = $dailyProductionAllData[$dailyProduction->hr_unit_id][$dailyProduction->stl_id][$dailyProduction->order_id][$dailyProduction->po_id][$dailyProduction->clr_id][$dailyProduction->mr_operation_type_id][$dailyProduction->status][$operation == 'Wash' ? $dailyProduction->washing_status : null];


            $created_at = Carbon::parse($dailyProduction->created_at)->format('Y-m-d');
            $dailyProduction->totalDayProdQty = $dailyProductionQty->whereBetween('created_at', [$created_at . " 00:00:00", $created_at . " 23:59:59"])->sum('prod_qty') ?? 0;
            $dailyProduction->totalProdQty = $dailyProductionQty->sum('prod_qty') ?? 0;

            return $dailyProduction;
        })
            ->groupBy('order.mr_buyer_b_id')
            ->map(function ($style) {
                return $style->groupBy('style.stl_no')
                    ->map(function ($order) {
                        return $order->groupBy('order.order_code')
                            ->map(function ($po) {
                                return $po->groupBy('purchaseOrder.po_no')
                                    ->map(function ($type) {
                                        return $type->groupBy('materialColor.clr_name')
                                            ->map(function ($type) {
                                                return $type->groupBy('operationType.opr_name');
                                            });
                                    });
                            });
                    });
            });

    }

    public function getDailyProductionExcelData()
    {
        return $this->parentQuery()->get();

    }

    private function _getClrPoOrderStyleNoByPoId(array $poIds)
    {
        // dd($poIds);
        if (count($poIds) == 0) {
            throw new UserDisplayableException("Valid PO Required!");
        }

        return DB::table("mr_purchase_order as p")
            ->select(
                "p.po_id", 
                "p.po_no", 
                "o.unit_id as hr_unit_id", 
                "o.order_id", 
                // DB::raw("CASE WHEN oo.os_order_code IS NOT NULL THEN oo.os_order_code ELSE o.order_code END as order_code"),
                "oo.os_order_code",
                "o.order_code", 
                "s.stl_id", 
                // DB::raw("CASE WHEN oo.style IS NOT NULL THEN oo.style ELSE s.stl_no END as stl_no"),
                "oo.style",
                "s.stl_no", 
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

    public function storeProcess($request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        $turnOfSize = false;

        try {

            if (empty($request["input"])) {
                throw new UserDisplayableException("Invalid request!");
            }

            if (empty($request["input"]["opr_id"])) {
                throw new UserDisplayableException("Please provide operation!");
            }

            if (empty($request["input"]["status"])) {
                throw new UserDisplayableException("Please provide operation type!");
            }

            if ((int) $request["input"]["opr_id"] == 1 && $request["input"]["status"] == 'In') {
                throw new UserDisplayableException("Operation now allowed!");
            }

            // if (in_array((int) $request["input"]["opr_id"], [2, 3]) && $request["input"]["status"] == 'Out') {
            //     throw new UserDisplayableException("Operation now allowed!");
            // }

            $oprId = $request['input']['opr_id'];
            $status = $request['input']['status'];

            $create = [];
            $update = [];
            // $delete = [];
            $valueData = [];

            $line_loading_plan_target = [];
            $poId = [];
            $qtyColum = 'in_qty';
            if($request['input']['status'] == 'Out') {
                $qtyColum = 'out_qty';
            }

            $pts = []; // pt_sewing_daily_line_targets id
            $dpIds = [];

            $ignoreLines = [];
            if (!auth()->user()->hasPermissionTo('Special Production Entry', 'web')) {
                $ignoreLines[] = 480;
                // $ignoreLines[] = 471;
                $ignoreLines[] = 431;
                $ignoreLines[] = 430;
                $ignoreLines[] = 369;
            }

            $poLists = [];

            foreach ($request['data'] as $key => $floorWise) {
                foreach ($floorWise as $key => $lineWise) {
                    foreach ($lineWise['value'] as $key => $value) {
                        $poLists[] = $value['po_id'];
                    }
                }
            }

            $oSCRecords = $this->_getClrPoOrderStyleNoByPoId($poLists);

            // dd($oSCRecords);

            foreach ($request['data'] as $key => $floorWise) {
                foreach ($floorWise as $key => $lineWise) {
                    $targetId = $lineWise['id'];

                    $pts[] = $targetId;

                    foreach ($lineWise['value'] as $key => $value) {
                        // $poLists[] = $value['po_id'];

                        $dpIds[] = $value['id'];
                        if (!isset($value['hr_line_id']) || !in_array($value['hr_line_id'], $ignoreLines)) {

                            $valueData[] = [
                                'pt_daily_line_target_id' => $targetId,
                                'hr_unit_id' => $oSCRecords[$value['po_id']]->hr_unit_id,
                                // 'stl_id' => $value['stl_id'],
                                // 'e_stl_no' => $value['stl_no'],
                                // 'order_id' => $value['order_id'],
                                // 'e_order_code' => $value['order_code'],
                                // 'e_po_no' => $value['po_no'],
                                // 'clr_id' => $value['clr_id'],
                                // 'e_clr_name' => $value['clr_name'],
                                // 'clr_qty' => $value['clr_qty'],
                                'stl_id' => $oSCRecords[$value['po_id']]->stl_id,
                                // 'e_stl_no' => empty($value["is_os"]) && (int) $value["is_os"] == 0 ? $oSCRecords[$value['po_id']]->stl_no : $value['stl_no'],
                                'e_stl_no' => (!empty($value['os_order_id']) && (int) $value['os_order_id'] != 0) ? $oSCRecords[$value['po_id']]->style : $oSCRecords[$value['po_id']]->stl_no,
                                'order_id' => $oSCRecords[$value['po_id']]->order_id,
                                // 'e_order_code' => !isset($value["is_os"]) && (int) $value["is_os"] != 1 ? $oSCRecords[$value['po_id']]->order_code : $value['order_code'],
                                'e_order_code' => (!empty($value['os_order_id']) && (int) $value['os_order_id'] != 0) ? $oSCRecords[$value['po_id']]->os_order_code : $oSCRecords[$value['po_id']]->order_code,
                                'mr_operation_type_id' => $value['mr_operation_type_id'],
                                'po_id' => $value['po_id'],
                                'e_po_no' => $oSCRecords[$value['po_id']]->po_no,
                                'clr_id' => $oSCRecords[$value['po_id']]->clr_id,
                                'e_clr_name' => $oSCRecords[$value['po_id']]->clr_name,
                                'clr_qty' => (!empty($value['os_order_id']) && (int) $value['os_order_id'] != 0) ? $oSCRecords[$value['po_id']]->po_qty : $value['clr_qty'],
                                'po_status' => $value['po_status'],
                                'prod_qty' => $value[$qtyColum],
                                'prev_qty' => $qtyColum == 'out_qty' && isset($value['prev_qty']) ? $value['prev_qty'] : 0,
                                'status' => $request['input']['status'],
                                'washing_status' => $value['washing_status'],
                                'prod_date' => $lineWise['production_date'],
                                'prod_unit_id' => $lineWise['hr_unit_id'],
                                'out_status' => $value['out_status']??0,
                                'id' => $value['id']??null,
                                'po_size' => null,
                                'line_loading_plan_target' => isset($value['line_loading_plan_target']) ? $value['line_loading_plan_target']:null,
                                'total_plan_target' => isset($value['total_plan_target'])  ? $value['total_plan_target']:0,
                                'os_order_id' => (!empty($value['os_order_id']) && (int) $value['os_order_id'] != 0) ? $value['os_order_id'] : null,
                                'hr_line_id' => $lineWise['hr_line_id'],
                            ];

                            $poId[] = $value['po_id'];

                            if(isset($value['line_loading_plan_target']) && is_array($value['line_loading_plan_target']) && count($value['line_loading_plan_target']) > 0){
                                $line_loading_plan_target[]=$value['line_loading_plan_target'];
                            }
                        }
                    }
                }
            }

            $dps = DB::table("daily_productions as dp")
                ->select('dp.id', "dp.pt_daily_line_target_id", "pt.hr_line_id", "dp.po_id", "dp.mr_operation_type_id", "dp.status", "dp.prod_qty", 
                    DB::raw("CONCAT_WS('-', dp.pt_daily_line_target_id, dp.po_id, dp.mr_operation_type_id, status) as grp_key"), 
                    DB::raw("CONCAT_WS('-', dp.prod_unit_id, pt.hr_line_id, dp.po_id, dp.mr_operation_type_id, dp.status) as gkey")
                )
                ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                ->whereIn('pt_daily_line_target_id', $pts)
                ->get();

            $dpsFinishProdByLine = $dps->where("mr_operation_type_id", LINE::OPR_FINISHING)->groupBy('gkey')->map(function ($_data, $key) {
                return $_data->sum('prod_qty');

                // return $_data;
            });

            // dd($dpsFinishProdByLine);
            // $onlyFinishIn = $dps->where("mr_operation_type_id", LINE::OPR_FINISHING)->where('status', 'In');
            // $onlyFinishInProd = $onlyFinishIn->sum('prod_qty');

            // $onlyFinishOut = $dps->where("mr_operation_type_id", LINE::OPR_FINISHING)->where('status', 'Out');
            // $onlyFinishOutProd = $onlyFinishOut->sum('prod_qty');

            $dailyProductions = $dps->groupBy('grp_key');
            // dd($dailyProductions);

            $hourlyProductions = DB::table("hourly_production_outputs as h")
                                    ->select("h.daily_production_id", "prod_qty")
                                    ->whereIn('daily_production_id', $dpIds)
                                    ->get()->groupBy('daily_production_id');
            $washableOrders = [];
            $sewing_wash_production_data = [];
            if ((int)$oprId == LINE::OPR_FINISHING && $status == 'Out') {
                $washableOrders = collect(DB::table('mr_order_operation_n_cost')
                ->where('mr_operation_opr_id', LINE::OPR_WASH)
                ->whereIn('mr_order_entry_order_id',collect($valueData)->pluck('order_id')->unique()->all())
                ->pluck('mr_order_entry_order_id')
                ->toArray())->unique()->all();

                $sewing_wash_production_data = DB::table('daily_productions as p')
                                                ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                                                ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id','p.prod_date',
                                                 'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status','p.rewash_qty',
                                                  DB::raw("CONCAT_WS('-',p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                                                ->where([['p.prod_date', '<=', $request['input']['production_date']],['p.prod_unit_id', $request['input']['unit_id']],['p.status','Out']])
                                                ->whereIn('p.po_id', collect($valueData)->pluck('po_id')->unique()->all())
                                                ->whereIn('p.mr_operation_type_id', [LINE::OPR_SEWING, LINE::OPR_FINISHING])
                                                ->get()
                                                ->groupBy('group_key');

                $washProductionData = DB::table('daily_productions as p')
                    ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                    ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id','p.prod_date',
                    'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status','p.rewash_qty',
                    DB::raw("CONCAT_WS('-',p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                    ->where([['p.prod_date', '<=', $request['input']['production_date']],['p.prod_unit_id', $request['input']['unit_id']],['p.status','In']])
                    ->whereIn('p.po_id', collect($valueData)->pluck('po_id')->unique()->all())
                    ->whereIn('p.mr_operation_type_id', [LINE::OPR_WASH])
                    ->get()
                    ->groupBy('group_key');
                
                $sewing_wash_production_data = collect($sewing_wash_production_data->toArray()+$washProductionData->toArray());
                // dd($sewing_wash_production_data);
            }

            $lineTargetIds = collect($valueData)->pluck('pt_daily_line_target_id')->unique()->toArray();
            $lineByTargets = DB::table("pt_sewing_daily_line_targets as pt")->select("pt.id", "pt.hr_line_id", "l.hr_line_name")
                                ->leftJoin("hr_line as l", "l.hr_line_id", "pt.hr_line_id")
                                ->whereIn("pt.id", $lineTargetIds)->get()->keyBy("id");

            // dd($lineByTargets);
            // dump($dpsFinishProdByLine);
            $finish_available_qty = [];
            foreach ($valueData as $key => $val) {
                
                // if ((int)$oprId == LINE::OPR_FINISHING && $status == 'Out') {
                    // $lineId = $lineByTargets[$val['pt_daily_line_target_id']]->hr_line_id;

                    // $inKey = implode('-', [
                    //     $val['hr_unit_id'],
                    //     $lineId,
                    //     $val['po_id'],
                    //     LINE::OPR_FINISHING,
                    //     'In'
                    // ]);
                    // $outKey = implode('-', [
                    //     $val['hr_unit_id'],
                    //     $lineId,
                    //     $val['po_id'],
                    //     LINE::OPR_FINISHING,
                    //     'Out'
                    // ]);
                    // // dd($lineId, $val, $inKey, $outKey, $dpsFinishProdByLine[$inKey]??0, $dpsFinishProdByLine[$outKey]??0);

                    // if ($dpsFinishProdByLine[$inKey]??0 < $dpsFinishProdByLine[$outKey]??0) {
                    //     $data['type'] = 'error';
                    //     $data['message'] = $val['e_po_no'] . " has in qty " . $dpsFinishProdByLine[$inKey] ?? 0 . " which is less than the production quantity " . $dpsFinishProdByLine[$outKey] ?? 0;

                    //     return response()->json($data);
                    // }

                    // $fkey = $val['prod_unit_id'].'-'.$val['po_id'].'-'.$val['clr_id'].'-3';
                    // if(isset($finish_available_qty[$fkey])) {
                    //     dd($finish_available_qty[$fkey]);

                    //     if($finish_available_qty[$fkey] >= $val['prod_qty'])
                    //     {
                    //         $finish_available_qty[$fkey] = $finish_available_qty[$fkey] - $val['prod_qty'];
                    //     } else {
                    //         DB::rollback();
                    //         $data['type'] = 'error';
                    //         $data['message'] = $val['e_po_no']." available qty ".$finish_available_qty[$fkey].' which is less then your given finishing qty '.$val['prod_qty'];
                    //         return response()->json($data);
                    //     }
                    // } else {
                    //     // if(in_array($val['order_id'],$washableOrders)) {
                    //     //     $gkey = $val['prod_unit_id'].'-'.$val['po_id'].'-'.$val['clr_id'].'-9';
                    //     //     $in_qty = isset($sewing_wash_production_data[$gkey]) ? (collect($sewing_wash_production_data[$gkey])->sum('prod_qty') - collect($sewing_wash_production_data[$gkey])->sum('rewash_qty')) : 0;
                    //     // } else {
                    //     //     $gkey = $val['prod_unit_id'].'-'.$val['po_id'].'-'.$val['clr_id'].'-2';
                    //     //     $in_qty = isset($sewing_wash_production_data[$gkey]) ? collect($sewing_wash_production_data[$gkey])->sum('prod_qty') : 0;
                    //     // }

                    //     // dump($dpsForFinish);
                    //     $in_qty = isset($dpsForFinish[$val['prod_unit_id'].'-'.$val['po_id'].'-'.'3'.'-In']) ? $dpsForFinish[$val['prod_unit_id'].'-'.$val['po_id'].'-'.'3'.'-In']->sum('prod_qty') : 0;
                    //     $out_qty = isset($dpsForFinish[$val['prod_unit_id'].'-'.$val['po_id'].'-'.'3'.'-Out']) ? $dpsForFinish[$val['prod_unit_id'].'-'.$val['po_id'].'-'.'3'.'-Out']->sum('prod_qty') : 0;

                    //     // $in_qty = $onlyFinishInProd;
                    //     // dd()

                    //     // $totalFinishQty =  isset($sewing_wash_production_data[$fkey]) ? collect($sewing_wash_production_data[$fkey])->where('prod_date','<',$request['input']['production_date'])->sum('prod_qty') : 0;
                    //     // dd($in_qty,$totalFinishQty,collect($sewing_wash_production_data[$fkey])->where('prod_date','<',$request['input']['production_date']));
                    //     $available_qty = $in_qty - $out_qty > 0 ? $in_qty - $out_qty : 0;
                    //     // $available_qty = $in_qty - $totalFinishQty > 0 ? ($in_qty - $totalFinishQty) : 0;
                    //     // if ($request->opr_id != Line::OPR_FINISHING) {
                    //         if($available_qty >= $val['prod_qty']) {
                    //             $finish_available_qty[$fkey] = $available_qty - $val['prod_qty'];
                    //         } else {
                    //             DB::rollback();
                    //             $data['type'] = 'error';
                    //             $data['message'] = $val['e_po_no']." available qty ".$available_qty.' which is less then your given finishing qty '.$val['prod_qty'];
                    //             return response()->json($data);
                    //         }
                    //     // }
                        
                    // }
                // }
                $valD = $val['id'];
                unset($val['id']);
                if($valD == null ||$valD == '') {  // first time
                    $key = $val['pt_daily_line_target_id'] . '-' . $val['po_id'] . '-' . $val['mr_operation_type_id'] . '-' . $val['status'];
                    if (isset($dailyProductions[$key])) {
                        unset($val['po_size']);
                        unset($val['line_loading_plan_target']);
                        $val['updated_by'] = auth()->user()->id;
                        $update[] = [
                            'data' => $val,
                            'keyval' => $dailyProductions[$key]->first()->id
                        ];
                    } else {
                        $val['created_by'] = auth()->user()->id;
                        $create[] = $val;
                    }
                } else { // already exists
                    unset($val['po_size']);
                    unset($val['line_loading_plan_target']);
                    $val['updated_by'] = auth()->user()->id;
                    if (empty($val['os_order_id']) || $val['os_order_id'] == 0) {
                        $val['os_order_id'] = null;
                        unset($val['os_order_id']);
                    }
                    // dump($val);
                    $update[] = [
                        'data' => $val,
                        'keyval' => $valD
                    ];
                }
            }

            $ptIds = [];
            collect($create)->map(function($u) use (&$ptIds) {
                $ptIds[] = $u['pt_daily_line_target_id'];
            });
            collect($update)->map(function($u) use (&$ptIds) {
                $ptIds[] = $u['data']['pt_daily_line_target_id'];
            });

            $ptIds = array_unique($ptIds);

            $lineByPt = DB::table("pt_sewing_daily_line_targets")
                            ->select("id", "hr_line_id")->whereIn("id", $ptIds)->get()->keyBy('id');

            $lineIds = $lineByPt->pluck('hr_line_id');

            $lineByPt = $lineByPt->toArray();

            $line_wise_po_production_qty_create = collect($create)->map(function($q) use (&$lineByPt) {
                return [
                    'line_id' => $lineByPt[$q['pt_daily_line_target_id']],
                    'pt_daily_line_target_id' => $q['pt_daily_line_target_id'],
                    'po_id' => $q['po_id'],
                    'clr_id' => $q['clr_id'],
                    'prod_qty' => $q['prod_qty'],
                    'prev_qty' => $q['prev_qty'] ?? 0,
                    'dp_id' => $q['keyval']??null,
                    'grp_key' => $lineByPt[$q['pt_daily_line_target_id']]->hr_line_id
                                    . '-' .
                                    $q['po_id']
                                    . '-' . $q['clr_id']
                ];
            })->keyBy('grp_key');

            $line_wise_po_production_qty = collect($update)->map(function($q) use (&$lineByPt) {
                return [
                    'line_id' => $lineByPt[$q['data']['pt_daily_line_target_id']],
                    'pt_daily_line_target_id' => $q['data']['pt_daily_line_target_id'],
                    'po_id' => $q['data']['po_id'],
                    'clr_id' => $q['data']['clr_id'],
                    'prod_qty' => $q['data']['prod_qty'],
                    'prev_qty' => $q['data']['prev_qty'] ?? 0,
                    'dp_id' => $q['keyval'],
                    'grp_key' => $lineByPt[$q['data']['pt_daily_line_target_id']]->hr_line_id
                                    . '-' .
                                    $q['data']['po_id']
                                    . '-' . $q['data']['clr_id']
                ];
            })->keyBy('grp_key');

            $line_wise_po_production_qty = collect(array_merge($line_wise_po_production_qty_create->toArray(), $line_wise_po_production_qty->toArray()));

            $poIds = $line_wise_po_production_qty->pluck('po_id')->toArray();
            $clrIds = $line_wise_po_production_qty->pluck('clr_id')->toArray();

            // if (($oprId == Line::OPR_FINISHING) && $status == 'Out') {
            //     dd($poIds);
            // }

            if (in_array((int)$oprId, [Line::OPR_SEWING, Line::OPR_WASH]) && $status == 'Out') {
                // total in till date
                // DB::enableQueryLog();
                $totalInQtyTillDate = DB::table('daily_productions as dp')
                                                ->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'), 'pt.hr_line_id', DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.clr_id) as grp_key"))
                                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                                ->where('dp.prod_unit_id', $request['input']['unit_id'])
                                                ->where('dp.mr_operation_type_id', $oprId)
                                                ->where('dp.status', 'In')
                                                ->where('dp.prod_unit_id', $request['input']['unit_id'])
                                                ->where('dp.prod_date', '<=', $request['input']['production_date'])
                                                ->whereIn('dp.po_id', $poIds)
                                                ->whereIn('dp.clr_id', $clrIds)
                                                ->whereIn('pt.hr_line_id', $lineIds)
                                                ->groupBy('grp_key')->get()->keyBy('grp_key');

                $inGrpArr = array_keys($totalInQtyTillDate->toArray());

                $totalOutQtyTillDate = DB::table('daily_productions as dp')
                                                ->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'), 'pt.hr_line_id', DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.clr_id) as grp_key"))
                                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                                ->where('dp.prod_unit_id', $request['input']['unit_id'])
                                                ->where('dp.mr_operation_type_id', $oprId)
                                                ->where('dp.status', 'Out')
                                                ->where('dp.prod_unit_id', $request['input']['unit_id'])
                                                ->where('dp.prod_date', '<=', $request['input']['production_date'])
                                                ->whereIn('dp.po_id', $poIds)
                                                ->whereIn('dp.clr_id', $clrIds)
                                                ->whereIn('pt.hr_line_id', $lineIds)
                                                ->groupBy('grp_key')->get()->keyBy('grp_key');

                $outGrpArr = array_keys($totalOutQtyTillDate->toArray());
                $mergeGrnArr = array_unique(array_merge($inGrpArr,$outGrpArr));

                $errorKeys = [];
                foreach($mergeGrnArr as $key) {
                    $out = ((int) isset($totalOutQtyTillDate[$key]) ? $totalOutQtyTillDate[$key]->total_prod_qty : 0) -
                            (isset($line_wise_po_production_qty[$key]) ? $line_wise_po_production_qty[$key]['prev_qty'] : 0) +
                            (isset($line_wise_po_production_qty[$key]) ? $line_wise_po_production_qty[$key]['prod_qty'] : 0);

                    $in = ((int) isset($totalInQtyTillDate[$key]) ? (int) $totalInQtyTillDate[$key]->total_prod_qty : 0);
                    if ($out > $in) {
                        $errorKeys[] = $key;
                    }
                }

                $pos = DB::table('mr_purchase_order')->select('po_id', 'po_no')->whereIn('po_id', $poIds)->get()->keyBy('po_id');

                $lines = line_by_id();

                $errorMsgs = [];
                if (count($errorKeys) > 0) {
                    $errorKeys = collect($errorKeys)->map(function($e) use (&$errorMsgs, $lines, $pos) {
                        $explodedErrorKeys = explode('-', $e);

                        $errorMsgs[] = "Production Out quantity is greater than In quantity on 'Line-" . $lines[$explodedErrorKeys[0]]['hr_line_name'] . "' for 'PO-" . $pos[$explodedErrorKeys[1]]->po_no . "'";
                    });

                    return response()->json(['status' => 'error', 'messge' => 'Production out quantity is greater than in quantity.', 'messages' => $errorMsgs], 422);
                }
            }

            // CREATE
            if(count($create) > 0) {
                foreach($create as $key1 => $value) {

                    // dump($value);

                    $dailyProduction = DailyProduction::updateOrCreate(
                        [
                            'pt_daily_line_target_id' => $value['pt_daily_line_target_id'],
                            'mr_operation_type_id' => $value['mr_operation_type_id'],
                            'po_id' => $value['po_id'],
                            // 'clr_id' => $value['clr_id'],
                            // 'clr_qty' => $value['clr_qty'],
                            // 'prod_qty' => $value['prod_qty'],
                            'status' => $value['status'],
                            // 'prod_date' => $value['prod_date'],
                        ],
                        [
                            'pt_daily_line_target_id' => $value['pt_daily_line_target_id'],
                            'hr_unit_id' => $value['hr_unit_id'],
                            'stl_id' => $value['stl_id'],
                            'e_stl_no' => $value['e_stl_no'],
                            'order_id' => $value['order_id'],
                            'e_order_code' => $value['e_order_code'],
                            'mr_operation_type_id' => $value['mr_operation_type_id'],
                            'po_id' => $value['po_id'],
                            'e_po_no' => $value['e_po_no'],
                            'clr_id' => $value['clr_id'],
                            'e_clr_name' => $value['e_clr_name'],
                            'clr_qty' => $value['clr_qty'],
                            'prod_qty' => $value['prod_qty'],
                            'status' => $value['status'],
                            'prod_date' => $value['prod_date'],
                            'prod_unit_id' => $value['prod_unit_id'],
                            'po_status' => (int) $value['po_status'],
                            'out_status' => $value['out_status']??0,
                            'washing_status' => $value['washing_status'],
                            'total_plan_target' => $value['total_plan_target'],
                            'created_by' => auth()->user()->id,
                            'hr_line_id' => (int) $value['hr_line_id'],
                            'os_order_id' => (!empty($value['os_order_id']) && (int) $value['os_order_id'] != 0) ? (int) $value['os_order_id'] : null,
                        ]
                    );

                    DB::table('daily_production_target')->where('production_id', $dailyProduction->id)->delete();
                    if(isset($value['line_loading_plan_target'])){
                        foreach($value['line_loading_plan_target'] as $key3 => $val3)
                        {
                            DB::table('daily_production_target')
                                ->insert([
                                    'production_id'=> $dailyProduction->id,
                                    'target_id' => $val3['target_id'],
                                    'created_by' => auth()->user()->id
                                ]);
                        }
                    }
                }
            }
            // die('---');

            // UPDATE
            if (count($update) > 0) {
                // dd($update);
                $update = collect($update)->map(function ($u) {
                    unset($u['data']['prev_qty']);

                    return $u;
                })->toArray();

                (new QueryExtra)
                ->table('daily_productions')
                ->whereKey('id')
                ->bulkup($update);
            }

            $errs = [];

            if ((int)$oprId == LINE::OPR_FINISHING && $status == 'Out') {
                $poIds = collect($valueData)->pluck('po_id')->unique()->toArray();
                // dd($poIds);

                $dpsFinishProdByLine1 = DB::table("daily_productions as dp")
                    ->select('dp.id', "dp.pt_daily_line_target_id", "pt.hr_line_id", "dp.po_id", "dp.mr_operation_type_id", "dp.status", "dp.prod_qty", 
                        // DB::raw("CONCAT_WS('-', dp.pt_daily_line_target_id, dp.po_id, dp.mr_operation_type_id, status) as grp_key"), 
                        DB::raw("SUM(dp.prod_qty) as total"),
                        DB::raw("CONCAT_WS('-', dp.prod_unit_id, pt.hr_line_id, dp.po_id, dp.mr_operation_type_id, dp.status) as gkey")
                    )
                    ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
                    // ->whereIn('pt_daily_line_target_id', $pts)
                    ->where("mr_operation_type_id", LINE::OPR_FINISHING)
                    ->whereIn('dp.po_id', $poIds)
                    // ->where('dp.po_id', [41059])
                    ->groupBy('gkey')
                    ->get()->keyBy('gkey');

                // dump($dpsFinishProdByLine1);

                // $dps1 = DB::table("daily_productions as dp")
                //     ->select(
                //         "dp.prod_unit_id",
                //         "dp.po_id",
                //         "dp.mr_operation_type_id",
                //         "dp.status",
                //         DB::raw("SUM(dp.prod_qty) as total")
                //     )
                //     ->where("dp.mr_operation_type_id", 3)
                //     ->where("dp.po_id", 39167)
                //     ->groupBy(
                //         "dp.prod_unit_id",
                //         "dp.po_id",
                //         "dp.mr_operation_type_id",
                //         "dp.status"
                //     )
                //     ->get();


                // dd($dps1);

                // $dpsFinishProdByLine1 = $dps1->groupBy('gkey')->map(function ($_data, $key) {
                //     return $_data->sum('prod_qty');

                //     // return $_data;
                // });

                // dump($dpsFinishProdByLine1);

                // dd(count($valueData));
                // $errors = [];
                foreach ($valueData as $key => $val) {

                    $lineId = $lineByTargets[$val['pt_daily_line_target_id']]->hr_line_id;
                    $lineName = $lineByTargets[$val['pt_daily_line_target_id']]->hr_line_name;

                    $inKey = implode('-', [
                        $val['prod_unit_id'],
                        $lineId,
                        $val['po_id'],
                        LINE::OPR_FINISHING,
                        'In'
                    ]);
                    $outKey = implode('-', [
                        $val['prod_unit_id'],
                        $lineId,
                        $val['po_id'],
                        LINE::OPR_FINISHING,
                        'Out'
                    ]);
                    
                    // dump($lineId, $val, $inKey, $outKey, $dpsFinishProdByLine1[$inKey]??0, $dpsFinishProdByLine1[$outKey]??0);

                    $inQty = $dpsFinishProdByLine1[$inKey]->total ?? 0;
                    $outQty = $dpsFinishProdByLine1[$outKey]->total ?? 0;

                    // if ($val['po_id'] == 39167) {
                        // dd((int)$inQty, (int)$outQty, (int)$val['prod_qty'], $val);
                        // $outputable = (int)$inQty - ((int)$outQty - (int)$val['prod_qty']);
                    // }

                    // if ($val['po_id'] == 41059) {
                    //     dd($inKey, $outKey);
                    // }
                   
                    // print($outQty.'-'.$val['prev_qty'].'-'.$val['prod_qty'].'<br />');

                    if ($inQty < $outQty) {
                        $data['type'] = 'error';
                        $wip = ((int)$inQty - ((int)$outQty - (int)$val['prod_qty']));
                        if ($wip > 0) {
                            $errs[] = "On line <span style=\"color: crimson; font-weight: 700;\">" . $lineName . "</span> PO: <span style=\"color: crimson; font-weight: 700;\">" . $val['e_po_no'] . "</span> (Color: <span style=\"color: crimson; font-weight: 700;\">" . $val['e_clr_name'] . "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">" . $val['clr_qty'] . "</span>) has WIP <span style=\"color: crimson; font-weight: 700;\">" . ((int)$inQty - ((int)$outQty - (int)$val['prod_qty'])) . "</span> which is less than the PRODUCTION QTY. <span style=\"color: crimson; font-weight: 700;\">" . $val['prod_qty'] . ".</span>";
                        } else {
                            $errs[] = "On line <span style=\"color: crimson; font-weight: 700;\">" . $lineName . "</span> PO: <span style=\"color: crimson; font-weight: 700;\">" . $val['e_po_no'] . "</span> (Color: <span style=\"color: crimson; font-weight: 700;\">" . $val['e_clr_name'] . "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">" . $val['clr_qty'] . "</span>) has FINISHING IN QTY. <span style=\"color: crimson; font-weight: 700;\">" . (int)$inQty . "</span> which is less than the PRODUCTION QTY <span style=\"color: crimson; font-weight: 700;\">" . $val['prod_qty'] . ".</span>";
                        }
                        
                    }
                }
            }

            // Data protection
            if ((int)$request->input['opr_id'] == LINE::OPR_CUTTING) {
                $errs = $this->_checkTotalCurrentOperationIsLowerThanTotalNextProduction($request, [LINE::OPR_CUTTING, LINE::OPR_SEWING]);

                // dd($errs);
                
            }

            if ((int)$request->input['opr_id'] == LINE::OPR_SEWING) {
                $errs = $this->_checkTotalCurrentOperationIsLowerThanTotalNextProduction($request, [LINE::OPR_CUTTING, LINE::OPR_SEWING], ['Out', 'In']);

                // dd($errs);
            }

            if (count($errs) > 0) {
                DB::rollBack();

                $data['type'] = 'error';
                $data['message'] = 'Production Count Error. Please See the Error Bag.';
                $data['data'] = $errs;

                return response()->json($data, 400);
            }

            DB::commit();
            
            $data['message'] = 'Successfully save';

            return response()->json($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();

            return response()->json($data);
        }
    }

    /**
    * Check if the total cutting prodution date with and before is greater than total sewing with and after date
    *
    * @param Request $request
    * @return mixed
    */
    private function _checkTotalCurrentOperationIsLowerThanTotalNextProduction(Request $request, array $operation, array $status = []) 
    {
        if (count($status) == 0) {
            $status = ['Out', 'Out'];
        }
        if (gettype($operation) != 'array' || count($operation) != 2) {
            throw new UserDisplayableException("Something went wrong!");
        }
        $poIds = [];
        collect($request->data)->map(function ($_data) use (&$poIds) {
            collect($_data)->map(function ($__data) use (&$poIds) {
                collect($__data['value'])->pluck('po_id')->unique()->map(function ($poId) use (&$poIds) {
                    $poIds[] = $poId;
                });
            });
        });

        $currentProductions = DB::table("daily_productions")
            ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
            // ->where("prod_date", "<=", $request->input['production_date'])
            ->where("prod_unit_id", $request->input['unit_id'])
            ->where("mr_operation_type_id", $operation[0])
            ->where("status", $status[0])
            ->whereIn("po_id", $poIds)
            ->groupBy('po_id')
            ->get()->keyBy("po_id");

        
        $nextProductions = DB::table("daily_productions")
            ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
            // ->where("prod_date", ">=", $request->input['production_date'])
            ->where("prod_unit_id", $request->input['unit_id'])
            ->where("mr_operation_type_id", $operation[1])
            ->where("status", $status[1])
            ->whereIn("po_id", $poIds)
            ->groupBy('po_id')
            ->get()->keyBy("po_id");

        $errBag = [];

        foreach ($poIds as $key => $poId) {
            if (isset($currentProductions[$poId]) && !isset($nextProductions[$poId])) { // no sewing yet resulting continue
                continue;
            }

            if (isset($currentProductions[$poId]) && isset($nextProductions[$poId])) { // both cutting and sewing present
                if ((int)$currentProductions[$poId]->total >= (int)$nextProductions[$poId]->total) {
                    continue;
                }

                $errBag[] = "PO: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_po_no . "</span> ( Color: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_clr_name . "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->clr_qty . "</span> ) can not be less than total Sewing Qty <span style=\"color: crimson; font-weight: 700;\">" . $nextProductions[$poId]->total . "</span> as total Cutting Qty <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->total . "</span>";
                // dd ($currentProductions[$poId], $nextProductions[$poId]);

                // throw new UserDisplayableException("PO: " . $currentProductions[$poId]->e_po_no . " ( Color: " . $currentProductions[$poId]->e_clr_name . " ) can not be less than total Sewing Qty " . $nextProductions[$poId]->total . " as total Cutting Qty " . $currentProductions[$poId]->total);
            }
        }

        return $errBag;
    }
}
