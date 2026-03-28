<?php

namespace App\Services\ProductionTracking;

use App\Exceptions\UserDisplayableException;
use App\Models\Hr\Floor;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\Operation;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Models\ProductionTracking\Sewing\DailyLineAchivementHistory;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Models\ProductionTracking\Sewing\DailyProductionSize;
use App\Packages\QueryExtra\QueryExtra;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Expr\Cast\Array_;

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

    public function individualProdSave($request) 
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {

        $data = $request['data']; 
        $key = $request['key'];
        $fields = $request['fields'];

        $_data = $data['value'][$key];
        $targetId = $data['id'];
        $pts[] = $targetId;
        $oSCRecords = $this->_getClrPoOrderStyleNoByPoId([$_data['po_id']]);
        $valueData = [
            'pt_daily_line_target_id' => $targetId,
            'hr_unit_id' => $oSCRecords[$_data['po_id']]->hr_unit_id,
            'stl_id' => $oSCRecords[$_data['po_id']]->stl_id,
            'e_stl_no' => (!empty($value['os_order_id']) && (int) $_data['os_order_id'] != 0) ? $oSCRecords[$_data['po_id']]->style : $oSCRecords[$_data['po_id']]->stl_no,
            'order_id' => $oSCRecords[$_data['po_id']]->order_id,
            'e_order_code' => (!empty($_data['os_order_id']) && (int) $_data['os_order_id'] != 0) ? $oSCRecords[$_data['po_id']]->os_order_code : $oSCRecords[$_data['po_id']]->order_code,
            'mr_operation_type_id' => $_data['mr_operation_type_id'],
            'po_id' => $_data['po_id'],
            'e_po_no' => $oSCRecords[$_data['po_id']]->po_no,
            'clr_id' => $oSCRecords[$_data['po_id']]->clr_id,
            'e_clr_name' => $oSCRecords[$_data['po_id']]->clr_name,
            'clr_qty' => (!empty($_data['os_order_id']) && (int) $_data['os_order_id'] != 0) ? $oSCRecords[$_data['po_id']]->po_qty : $_data['clr_qty'],
            'po_status' => $_data['po_status'],
            'prod_qty' => $_data['in_qty'],
            'prev_qty' => isset($_data['prev_qty']) ? $_data['prev_qty'] : 0,
            'status' => 'In',
            'washing_status' => $_data['washing_status'],
            'prod_date' => $data['production_date'],
            'prod_unit_id' => $data['hr_unit_id'],
            'out_status' => $_data['out_status']??0,
            'id' => $_data['id']??null,
            'po_size' => null,
            'line_loading_plan_target' => isset($_data['line_loading_plan_target']) ? $_data['line_loading_plan_target']:null,
            'total_plan_target' => isset($_data['total_plan_target'])  ? $_data['total_plan_target']:0,
            'os_order_id' => (!empty($_data['os_order_id']) && (int) $_data['os_order_id'] != 0) ? $_data['os_order_id'] : null,
            'hr_line_id' => $data['hr_line_id'],
        ];

        $poId = $_data['po_id'];

        if(isset($_data['line_loading_plan_target']) && is_array($_data['line_loading_plan_target']) && count($_data['line_loading_plan_target']) > 0){
            $line_loading_plan_target = $_data['line_loading_plan_target'];
        }

        $dps = DB::table("daily_productions as dp")
            ->select('dp.id', "dp.pt_daily_line_target_id", "pt.hr_line_id", "dp.po_id", "dp.mr_operation_type_id", "dp.status", "dp.prod_qty", 
                DB::raw("CONCAT_WS('-', dp.pt_daily_line_target_id, dp.po_id, dp.mr_operation_type_id, status) as grp_key"), 
                DB::raw("CONCAT_WS('-', dp.prod_unit_id, pt.hr_line_id, dp.po_id, dp.mr_operation_type_id, dp.status) as gkey")
            )
            ->leftJoin("pt_sewing_daily_line_targets as pt", "pt.id", "dp.pt_daily_line_target_id")
            ->whereIn('pt_daily_line_target_id', $pts)
            ->get();

        $dpsFinishProdByLine = $dps->where("mr_operation_type_id", Line::OPR_FINISHING)->groupBy('gkey')->map(function ($_data, $key) {
            return $_data->sum('prod_qty');

            // return $_data;
        });

        $dailyProductions = $dps->groupBy('grp_key');

        $lineTargetIds = collect([$valueData])->pluck('pt_daily_line_target_id')->unique()->toArray();
        $lineByTargets = DB::table("pt_sewing_daily_line_targets as pt")->select("pt.id", "pt.hr_line_id", "l.hr_line_name")
                            ->leftJoin("hr_line as l", "l.hr_line_id", "pt.hr_line_id")
                            ->whereIn("pt.id", $lineTargetIds)->get()->keyBy("id");

        $create = [];
        $update = [];

        foreach ([$valueData] as $key => $val) {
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


            if (in_array((int)$fields['opr_id'], [Line::OPR_SEWING, Line::OPR_FINISHING]) && in_array($fields['status'], ['In', 'Out'])) {

                // 🔹 Base Query
                $baseQuery = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'pt.hr_line_id',
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', (int)$fields['unit_id'])
                    ->where('dp.mr_operation_type_id', (int)$fields['opr_id'])
                    ->where('dp.prod_date', '<=', $fields['production_date'])
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->whereIn('pt.hr_line_id', $lineIds)
                    ->groupBy('pt.hr_line_id', 'dp.po_id', 'dp.clr_id');

                // 🔹 IN Qty
                $totalInQtyTillDate = (clone $baseQuery)
                    ->where('dp.status', 'In')
                    ->get()
                    ->keyBy('grp_key');

                // 🔹 OUT Qty
                $totalOutQtyTillDate = (clone $baseQuery)
                    ->where('dp.status', 'Out')
                    ->get()
                    ->keyBy('grp_key');

                // 🔹 Merge Keys
                $mergeGrnArr = array_unique(array_merge(
                    $totalInQtyTillDate->keys()->toArray(),
                    $totalOutQtyTillDate->keys()->toArray()
                ));

                $errorKeys = [];

                foreach ($mergeGrnArr as $key) {

                    $in = isset($totalInQtyTillDate[$key])
                        ? (int) $totalInQtyTillDate[$key]->total_prod_qty
                        : 0;

                    $out = isset($totalOutQtyTillDate[$key])
                        ? (int) $totalOutQtyTillDate[$key]->total_prod_qty
                        : 0;

                    $prev = $line_wise_po_production_qty[$key]['prev_qty'] ?? 0;
                    $curr = $line_wise_po_production_qty[$key]['prod_qty'] ?? 0;

                    // 🔹 Simulate future state
                    if ($fields['status'] === 'In') {
                        $in = $in - $prev + $curr;
                    } else {
                        $out = $out - $prev + $curr;
                    }

                    // 🔹 Validation
                    if ($out > $in) {
                        $errorKeys[] = $key;
                    }
                }

                // 🔹 Error Handling
                if (!empty($errorKeys)) {

                    $pos = DB::table('mr_purchase_order')
                        ->select('po_id', 'po_no')
                        ->whereIn('po_id', $poIds)
                        ->get()
                        ->keyBy('po_id');

                    $lines = line_by_id();

                    $errorMsgs = [];

                    foreach ($errorKeys as $e) {
                        $parts = explode('-', $e);

                        $lineId = $parts[0];
                        $poId   = $parts[1];

                        $lineName = $lines[$lineId]['hr_line_name'] ?? $lineId;
                        $poNo     = $pos[$poId]->po_no ?? $poId;

                        $errorMsgs[] = "Production Out quantity is greater than In quantity on 'Line-{$lineName}' for 'PO-{$poNo}'";
                    }

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production out quantity is greater than in quantity.',
                        'messages' => $errorMsgs
                    ], 422);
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

            if ((int)$fields['opr_id'] == Line::OPR_FINISHING && $fields['status'] == 'Out') {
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
                    ->where("mr_operation_type_id", Line::OPR_FINISHING)
                    ->whereIn('dp.po_id', $poIds)
                    // ->where('dp.po_id', [41059])
                    ->groupBy('gkey')
                    ->get()->keyBy('gkey');

                foreach ($valueData as $key => $val) {

                    $lineId = $lineByTargets[$val['pt_daily_line_target_id']]->hr_line_id;
                    $lineName = $lineByTargets[$val['pt_daily_line_target_id']]->hr_line_name;

                    $inKey = implode('-', [
                        $val['prod_unit_id'],
                        $lineId,
                        $val['po_id'],
                        Line::OPR_FINISHING,
                        'In'
                    ]);
                    $outKey = implode('-', [
                        $val['prod_unit_id'],
                        $lineId,
                        $val['po_id'],
                        Line::OPR_FINISHING,
                        'Out'
                    ]);
                    

                    $inQty = $dpsFinishProdByLine1[$inKey]->total ?? 0;
                    $outQty = $dpsFinishProdByLine1[$outKey]->total ?? 0;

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
            if ((int)$fields['opr_id'] == Line::OPR_CUTTING) {
                $errs = $this->__checkTotalCurrentOperationIsLowerThanTotalNextProduction($request, [Line::OPR_CUTTING, Line::OPR_SEWING]);

                // dd($errs);
                
            }

            if ((int)$fields['opr_id'] == Line::OPR_SEWING) {
                $errs = $this->__checkTotalCurrentOperationIsLowerThanTotalNextProduction($request, [Line::OPR_CUTTING, Line::OPR_SEWING], ['Out', 'In']);

                // dd($errs);
            }

            // dd('3');

            if ((int)$fields['opr_id'] == Line::OPR_FINISHING && $fields['status'] == 'In') {
                $errs = $this->__checkTotalCurrentOperationIsLowerThanTotalNextProduction(
                    $request, 
                    [[Line::OPR_SEWING, Line::OPR_WASH] , Line::OPR_FINISHING], 
                    ['Out', 'In'], 
                    function ($poIds) use ($valueData) {
                        $washablePos = DB::table('mr_order_operation_n_cost as c')
                                        ->leftJoin('mr_purchase_order as p', 'c.mr_order_entry_order_id', 'p.mr_order_entry_order_id')
                                        ->where('c.mr_operation_opr_id', Line::OPR_WASH)
                                        ->whereIn('p.po_id', $poIds)
                                        ->pluck('p.po_id')
                                        ->unique()
                                        ->toArray();

                        $nonWashablePos = array_diff($poIds, $washablePos);

                        return [
                            'washable' => $washablePos,
                            'non_washable' => $nonWashablePos
                        ];
                    }
                );

                // dd($errs);
            }
            // add protection to reduce production after giving next operation
            if ($fields['opr_id'] == Line::OPR_CUTTING && $fields['status'] == 'Out') {

                DB::enableQueryLog();
                $cutting = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $fields['unit_id'])
                    ->where('dp.mr_operation_type_id', $fields['opr_id']) // CUTTING
                    ->where('dp.prod_date', '<=', $fields['production_date'])
                    ->where('dp.status', 'Out')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                $sewing = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $fields['unit_id'])
                    ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
                    ->where('dp.prod_date', '<=', $fields['production_date'])
                    ->where('dp.status', 'In')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                // dd($cutting, $sewing, DB::getQueryLog());

                $errorMsgs = [];

                // merge all keys (important!)
                $allKeys = array_unique(array_merge(
                    array_keys($cutting->toArray()),
                    array_keys($sewing->toArray())
                ));

                $pos = DB::table('mr_purchase_order')
                    ->select('po_id', 'po_no')
                    ->whereIn('po_id', $poIds)
                    ->get()
                    ->keyBy('po_id');

                foreach ($allKeys as $key) {

                    $cutQty = isset($cutting[$key]) ? (int)$cutting[$key]->total_prod_qty : 0;
                    $sewQty = isset($sewing[$key]) ? (int)$sewing[$key]->total_prod_qty : 0;

                    if ($cutQty < $sewQty) {

                        [$poId, $clrId] = explode('-', $key);

                        $poNo = isset($pos[$poId]) ? $pos[$poId]->po_no : $poId;

                        $errorMsgs[] = "Cutting Out quantity ({$cutQty}) is lower than Sewing In quantity ({$sewQty}) for PO-{$poNo}";
                    }
                }

                if (count($errorMsgs) > 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production out quantity is greater than in quantity.',
                        'messages' => $errorMsgs
                    ], 422);
                }
            }

            if ($fields['opr_id'] == Line::OPR_SEWING && $fields['status'] == 'Out') {
                $sewing = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $fields['unit_id'])
                    ->where('dp.mr_operation_type_id', $fields['opr_id']) // SEWING
                    ->where('dp.prod_date', '<=', $fields['production_date'])
                    ->where('dp.status', 'Out')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                $finishing = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $fields['unit_id'])
                    ->where('dp.mr_operation_type_id', Line::OPR_FINISHING)
                    ->where('dp.prod_date', '<=', $fields['production_date'])
                    ->where('dp.status', 'In')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                $errorMsgs = [];

                // merge all keys (important!)
                $allKeys = array_unique(array_merge(
                    array_keys($sewing->toArray()),
                    array_keys($finishing->toArray())
                ));

                $pos = DB::table('mr_purchase_order')
                    ->select('po_id', 'po_no')
                    ->whereIn('po_id', $poIds)
                    ->get()
                    ->keyBy('po_id');

                foreach ($allKeys as $key) {

                    $sewQty = isset($sewing[$key]) ? (int)$sewing[$key]->total_prod_qty : 0;
                    $finQty = isset($finishing[$key]) ? (int)$finishing[$key]->total_prod_qty : 0;

                    if ($sewQty < $finQty) {

                        [$poId, $clrId] = explode('-', $key);

                        $poNo = isset($pos[$poId]) ? $pos[$poId]->po_no : $poId;

                        $errorMsgs[] = "Sewing Out quantity ({$sewQty}) is lower than Finishing In quantity ({$finQty}) for PO-{$poNo}";
                    }
                }

                if (count($errorMsgs) > 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production out quantity is greater than in quantity.',
                        'messages' => $errorMsgs
                    ], 422);
                }
            }
            // dump('---');
            // dd($errs);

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

        // dd($update, $create);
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
                                // 'prev_qty' => $qtyColum == 'out_qty' && isset($value['prev_qty']) ? $value['prev_qty'] : 0,
                                'prev_qty' => isset($value['prev_qty']) ? $value['prev_qty'] : 0,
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

            $dpsFinishProdByLine = $dps->where("mr_operation_type_id", Line::OPR_FINISHING)->groupBy('gkey')->map(function ($_data, $key) {
                return $_data->sum('prod_qty');

                // return $_data;
            });

            // dd($dpsFinishProdByLine);
            // $onlyFinishIn = $dps->where("mr_operation_type_id", Line::OPR_FINISHING)->where('status', 'In');
            // $onlyFinishInProd = $onlyFinishIn->sum('prod_qty');

            // $onlyFinishOut = $dps->where("mr_operation_type_id", Line::OPR_FINISHING)->where('status', 'Out');
            // $onlyFinishOutProd = $onlyFinishOut->sum('prod_qty');

            $dailyProductions = $dps->groupBy('grp_key');
            // dd($dailyProductions);

            $hourlyProductions = DB::table("hourly_production_outputs as h")
                                    ->select("h.daily_production_id", "prod_qty")
                                    ->whereIn('daily_production_id', $dpIds)
                                    ->get()->groupBy('daily_production_id');
            $washableOrders = [];
            $sewing_wash_production_data = [];
            if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
                $washableOrders = collect(DB::table('mr_order_operation_n_cost')
                ->where('mr_operation_opr_id', Line::OPR_WASH)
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
                                                ->whereIn('p.mr_operation_type_id', [Line::OPR_SEWING, Line::OPR_FINISHING])
                                                ->get()
                                                ->groupBy('group_key');

                $washProductionData = DB::table('daily_productions as p')
                    ->leftJoin('pt_sewing_daily_line_targets as t','p.pt_daily_line_target_id', 't.id')
                    ->select('p.id', 'p.hr_unit_id', 't.hr_line_id', 'p.stl_id', 'p.order_id','p.prod_date',
                    'p.mr_operation_type_id', 'p.po_id', 'p.clr_id', 'p.prod_qty', 'p.status','p.rewash_qty',
                    DB::raw("CONCAT_WS('-',p.prod_unit_id, p.po_id, p.clr_id, p.mr_operation_type_id) as group_key"))
                    ->where([['p.prod_date', '<=', $request['input']['production_date']],['p.prod_unit_id', $request['input']['unit_id']],['p.status','In']])
                    ->whereIn('p.po_id', collect($valueData)->pluck('po_id')->unique()->all())
                    ->whereIn('p.mr_operation_type_id', [Line::OPR_WASH])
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
            // dd($valueData);
            $finish_available_qty = [];
            foreach ($valueData as $key => $val) {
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


            if (in_array((int)$oprId, [Line::OPR_SEWING, Line::OPR_FINISHING]) && in_array($status, ['In', 'Out'])) {

                // 🔹 Base Query
                $baseQuery = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'pt.hr_line_id',
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $request['input']['unit_id'])
                    ->where('dp.mr_operation_type_id', $oprId)
                    ->where('dp.prod_date', '<=', $request['input']['production_date'])
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->whereIn('pt.hr_line_id', $lineIds)
                    ->groupBy('pt.hr_line_id', 'dp.po_id', 'dp.clr_id');

                // 🔹 IN Qty
                $totalInQtyTillDate = (clone $baseQuery)
                    ->where('dp.status', 'In')
                    ->get()
                    ->keyBy('grp_key');

                // 🔹 OUT Qty
                $totalOutQtyTillDate = (clone $baseQuery)
                    ->where('dp.status', 'Out')
                    ->get()
                    ->keyBy('grp_key');

                // 🔹 Merge Keys
                $mergeGrnArr = array_unique(array_merge(
                    $totalInQtyTillDate->keys()->toArray(),
                    $totalOutQtyTillDate->keys()->toArray()
                ));

                $errorKeys = [];

                foreach ($mergeGrnArr as $key) {

                    $in = isset($totalInQtyTillDate[$key])
                        ? (int) $totalInQtyTillDate[$key]->total_prod_qty
                        : 0;

                    $out = isset($totalOutQtyTillDate[$key])
                        ? (int) $totalOutQtyTillDate[$key]->total_prod_qty
                        : 0;

                    $prev = $line_wise_po_production_qty[$key]['prev_qty'] ?? 0;
                    $curr = $line_wise_po_production_qty[$key]['prod_qty'] ?? 0;

                    // 🔹 Simulate future state
                    if ($status === 'In') {
                        $in = $in - $prev + $curr;
                    } else {
                        $out = $out - $prev + $curr;
                    }

                    // 🔹 Validation
                    if ($out > $in) {
                        $errorKeys[] = $key;
                    }
                }

                // 🔹 Error Handling
                if (!empty($errorKeys)) {

                    $pos = DB::table('mr_purchase_order')
                        ->select('po_id', 'po_no')
                        ->whereIn('po_id', $poIds)
                        ->get()
                        ->keyBy('po_id');

                    $lines = line_by_id();

                    $errorMsgs = [];

                    foreach ($errorKeys as $e) {
                        $parts = explode('-', $e);

                        $lineId = $parts[0];
                        $poId   = $parts[1];

                        $lineName = $lines[$lineId]['hr_line_name'] ?? $lineId;
                        $poNo     = $pos[$poId]->po_no ?? $poId;

                        $errorMsgs[] = "Production Out quantity is greater than In quantity on 'Line-{$lineName}' for 'PO-{$poNo}'";
                    }

                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production out quantity is greater than in quantity.',
                        'messages' => $errorMsgs
                    ], 422);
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

            if ((int)$oprId == Line::OPR_FINISHING && $status == 'Out') {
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
                    ->where("mr_operation_type_id", Line::OPR_FINISHING)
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
                        Line::OPR_FINISHING,
                        'In'
                    ]);
                    $outKey = implode('-', [
                        $val['prod_unit_id'],
                        $lineId,
                        $val['po_id'],
                        Line::OPR_FINISHING,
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
            if ((int)$request->input['opr_id'] == Line::OPR_CUTTING) {
                $errs = $this->_checkTotalCurrentOperationIsLowerThanTotalNextProduction($request, [Line::OPR_CUTTING, Line::OPR_SEWING]);

                // dd($errs);
                
            }

            if ((int)$request->input['opr_id'] == Line::OPR_SEWING) {
                $errs = $this->_checkTotalCurrentOperationIsLowerThanTotalNextProduction($request, [Line::OPR_CUTTING, Line::OPR_SEWING], ['Out', 'In']);

                // dd($errs);
            }

            if ((int)$request->input['opr_id'] == Line::OPR_FINISHING && $status == 'In' && $request['input']['unit_id'] != 1) {
                $errs = $this->_checkTotalCurrentOperationIsLowerThanTotalNextProduction(
                    $request, 
                    [[Line::OPR_SEWING, Line::OPR_WASH] , Line::OPR_FINISHING], 
                    ['Out', 'In'], 
                    function ($poIds) use ($valueData) {
                        $washablePos = DB::table('mr_order_operation_n_cost as c')
                                        ->leftJoin('mr_purchase_order as p', 'c.mr_order_entry_order_id', 'p.mr_order_entry_order_id')
                                        ->where('c.mr_operation_opr_id', Line::OPR_WASH)
                                        ->whereIn('p.po_id', $poIds)
                                        ->pluck('p.po_id')
                                        ->unique()
                                        ->toArray();

                        $nonWashablePos = array_diff($poIds, $washablePos);

                        return [
                            'washable' => $washablePos,
                            'non_washable' => $nonWashablePos
                        ];
                    }
                );

                // dd($errs);
            }

            // add protection to reduce production after giving next operation
            if ($oprId == Line::OPR_CUTTING && $status == 'Out') {

                DB::enableQueryLog();
                $cutting = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $request['input']['unit_id'])
                    ->where('dp.mr_operation_type_id', $oprId) // CUTTING
                    ->where('dp.prod_date', '<=', $request['input']['production_date'])
                    ->where('dp.status', 'Out')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');


                $sewing = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $request['input']['unit_id'])
                    ->where('dp.mr_operation_type_id', Line::OPR_SEWING)
                    ->where('dp.prod_date', '<=', $request['input']['production_date'])
                    ->where('dp.status', 'In')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                // dd($cutting, $sewing, DB::getQueryLog());

                $errorMsgs = [];

                // merge all keys (important!)
                $allKeys = array_unique(array_merge(
                    array_keys($cutting->toArray()),
                    array_keys($sewing->toArray())
                ));

                $pos = DB::table('mr_purchase_order')
                    ->select('po_id', 'po_no')
                    ->whereIn('po_id', $poIds)
                    ->get()
                    ->keyBy('po_id');

                foreach ($allKeys as $key) {

                    $cutQty = isset($cutting[$key]) ? (int)$cutting[$key]->total_prod_qty : 0;
                    $sewQty = isset($sewing[$key]) ? (int)$sewing[$key]->total_prod_qty : 0;

                    if ($cutQty < $sewQty) {

                        [$poId, $clrId] = explode('-', $key);

                        $poNo = isset($pos[$poId]) ? $pos[$poId]->po_no : $poId;

                        $errorMsgs[] = "Cutting Out quantity ({$cutQty}) is lower than Sewing In quantity ({$sewQty}) for PO-{$poNo}";
                    }
                }

                if (count($errorMsgs) > 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production out quantity is greater than in quantity.',
                        'messages' => $errorMsgs
                    ], 422);
                }
            }

            if ($oprId == Line::OPR_SEWING && $status == 'Out') {
                $sewing = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $request['input']['unit_id'])
                    ->where('dp.mr_operation_type_id', $oprId) // SEWING
                    ->where('dp.prod_date', '<=', $request['input']['production_date'])
                    ->where('dp.status', 'Out')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                $finishing = DB::table('daily_productions as dp')
                    ->select(
                        DB::raw('SUM(dp.prod_qty) as total_prod_qty'),
                        'dp.po_id',
                        'dp.clr_id',
                        DB::raw("CONCAT_WS('-', dp.po_id, dp.clr_id) as grp_key")
                    )
                    ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                    ->where('dp.prod_unit_id', $request['input']['unit_id'])
                    ->where('dp.mr_operation_type_id', Line::OPR_FINISHING)
                    ->where('dp.prod_date', '<=', $request['input']['production_date'])
                    ->where('dp.status', 'In')
                    ->whereIn('dp.po_id', $poIds)
                    ->whereIn('dp.clr_id', $clrIds)
                    ->groupBy('dp.po_id', 'dp.clr_id')
                    ->get()
                    ->keyBy('grp_key');

                $errorMsgs = [];

                // merge all keys (important!)
                $allKeys = array_unique(array_merge(
                    array_keys($sewing->toArray()),
                    array_keys($finishing->toArray())
                ));

                $pos = DB::table('mr_purchase_order')
                    ->select('po_id', 'po_no')
                    ->whereIn('po_id', $poIds)
                    ->get()
                    ->keyBy('po_id');

                foreach ($allKeys as $key) {

                    $sewQty = isset($sewing[$key]) ? (int)$sewing[$key]->total_prod_qty : 0;
                    $finQty = isset($finishing[$key]) ? (int)$finishing[$key]->total_prod_qty : 0;

                    if ($sewQty < $finQty) {

                        [$poId, $clrId] = explode('-', $key);

                        $poNo = isset($pos[$poId]) ? $pos[$poId]->po_no : $poId;

                        $errorMsgs[] = "Sewing Out quantity ({$sewQty}) is lower than Finishing In quantity ({$finQty}) for PO-{$poNo}";
                    }
                }

                if (count($errorMsgs) > 0) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Production out quantity is greater than in quantity.',
                        'messages' => $errorMsgs
                    ], 422);
                }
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
    // private function _checkTotalCurrentOperationIsLowerThanTotalNextProduction(Request $request, array $operation, array $status = [], ?callable $func = null) 
    // {
    //     if (count($status) == 0) {
    //         $status = ['Out', 'Out'];
    //     }
    //     if (gettype($operation) != 'array' || count($operation) != 2) {
    //         throw new UserDisplayableException("Something went wrong!");
    //     }

    //     $poIds = [];
    //     collect($request->data)->map(function ($_data) use (&$poIds) {
    //         collect($_data)->map(function ($__data) use (&$poIds) {
    //             collect($__data['value'])->pluck('po_id')->unique()->map(function ($poId) use (&$poIds) {
    //                 $poIds[] = $poId;
    //             });
    //         });
    //     });

    //     if (is_callable($func)) {
    //         $po =  $func($poIds);
    //         // dd($po);

    //         if (!empty($po['washable'])) {
    //             $currentProductions = DB::table("daily_productions")
    //                 ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
    //                 // ->where("prod_date", "<=", $request->input['production_date'])
    //                 ->where("prod_unit_id", $request->input['unit_id'])
    //                 ->where("mr_operation_type_id", $operation[0][1])
    //                 ->where("status", $status[0])
    //                 ->whereIn("po_id", $poIds)
    //                 ->groupBy('po_id')
    //                 ->get()->keyBy("po_id");

                
    //             $nextProductions = DB::table("daily_productions")
    //                 ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
    //                 // ->where("prod_date", ">=", $request->input['production_date'])
    //                 ->where("prod_unit_id", $request->input['unit_id'])
    //                 ->where("mr_operation_type_id", $operation[1])
    //                 ->where("status", $status[1])
    //                 ->whereIn("po_id", $poIds)
    //                 ->groupBy('po_id')
    //                 ->get()->keyBy("po_id");

    //             $errBag = [];

    //             foreach ($poIds as $key => $poId) {
    //                 if (isset($currentProductions[$poId]) && !isset($nextProductions[$poId])) { // no sewing yet resulting continue
    //                     continue;
    //                 }

    //                 if (isset($currentProductions[$poId]) && isset($nextProductions[$poId])) { // both cutting and sewing present
    //                     if ((int)$currentProductions[$poId]->total >= (int)$nextProductions[$poId]->total) {
    //                         continue;
    //                     }

    //                     $errBag[] = "PO: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_po_no . "</span> ( Color: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_clr_name . "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->clr_qty . "</span> ) can not be less than total Finishing Qty <span style=\"color: crimson; font-weight: 700;\">" . $nextProductions[$poId]->total . "</span> as total Wash Qty <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->total . "</span>";
    //                 }
    //             }

    //             return $errBag;
    //         }
            
    //         if (!empty($po['non_washable'])) {
    //             $currentProductions = DB::table("daily_productions")
    //                 ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
    //                 // ->where("prod_date", "<=", $request->input['production_date'])
    //                 ->where("prod_unit_id", $request->input['unit_id'])
    //                 ->where("mr_operation_type_id", $operation[0][0])
    //                 ->where("status", $status[0])
    //                 ->whereIn("po_id", $poIds)
    //                 ->groupBy('po_id')
    //                 ->get()->keyBy("po_id");

    //             $nextProductions = DB::table("daily_productions")
    //                 ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
    //                 // ->where("prod_date", ">=", $request->input['production_date'])
    //                 ->where("prod_unit_id", $request->input['unit_id'])
    //                 ->where("mr_operation_type_id", $operation[1])
    //                 ->where("status", $status[1])
    //                 ->whereIn("po_id", $poIds)
    //                 ->groupBy('po_id')
    //                 ->get()->keyBy("po_id");

    //             // dd($currentProductions, $nextProductions);

    //             $errBag = [];

    //             foreach ($poIds as $key => $poId) {
    //                 if (isset($currentProductions[$poId]) && !isset($nextProductions[$poId])) { // no sewing yet resulting continue
    //                     continue;
    //                 }

    //                 if (isset($currentProductions[$poId]) && isset($nextProductions[$poId])) { // both cutting and sewing present
    //                     if ((int)$currentProductions[$poId]->total >= (int)$nextProductions[$poId]->total) {
    //                         continue;
    //                     }

    //                     $errBag[] = "PO: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_po_no . "</span> ( Color: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_clr_name . "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->clr_qty . "</span> ) can not be less than total Finishing Qty <span style=\"color: crimson; font-weight: 700;\">" . $nextProductions[$poId]->total . "</span> as total Sewing Qty <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->total . "</span>";
    //                 }
    //             }

    //             return $errBag;
    //         }
    //     }

    //     if (!is_callable($func)) {
    //         $currentProductions = DB::table("daily_productions")
    //             ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
    //             // ->where("prod_date", "<=", $request->input['production_date'])
    //             ->where("prod_unit_id", $request->input['unit_id'])
    //             ->where("mr_operation_type_id", $operation[0])
    //             ->where("status", $status[0])
    //             ->whereIn("po_id", $poIds)
    //             ->groupBy('po_id')
    //             ->get()->keyBy("po_id");

            
    //         $nextProductions = DB::table("daily_productions")
    //             ->select(DB::raw("SUM(prod_qty) as total"), "po_id", "e_po_no", "e_clr_name", "clr_qty")
    //             // ->where("prod_date", ">=", $request->input['production_date'])
    //             ->where("prod_unit_id", $request->input['unit_id'])
    //             ->where("mr_operation_type_id", $operation[1])
    //             ->where("status", $status[1])
    //             ->whereIn("po_id", $poIds)
    //             ->groupBy('po_id')
    //             ->get()->keyBy("po_id");

    //         $errBag = [];

    //         foreach ($poIds as $key => $poId) {
    //             if (isset($currentProductions[$poId]) && !isset($nextProductions[$poId])) { // no sewing yet resulting continue
    //                 continue;
    //             }

    //             if (isset($currentProductions[$poId]) && isset($nextProductions[$poId])) { // both cutting and sewing present
    //                 if ((int)$currentProductions[$poId]->total >= (int)$nextProductions[$poId]->total) {
    //                     continue;
    //                 }

    //                 $errBag[] = "PO: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_po_no . "</span> ( Color: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->e_clr_name . "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->clr_qty . "</span> ) can not be less than total Sewing Qty <span style=\"color: crimson; font-weight: 700;\">" . $nextProductions[$poId]->total . "</span> as total Cutting Qty <span style=\"color: crimson; font-weight: 700;\">" . $currentProductions[$poId]->total . "</span>";
    //             }
    //         }

    //         return $errBag;
    //     }

        
    // }

    private function _checkTotalCurrentOperationIsLowerThanTotalNextProduction(
        Request $request,
        array $operation,
        array $status = [],
        ?callable $func = null
    ) {
        if (count($status) === 0) {
            $status = ['Out', 'Out'];
        }

        if (!is_array($operation) || count($operation) !== 2) {
            throw new UserDisplayableException("Something went wrong!");
        }

        // ✅ Collect PO IDs
        $poIds = [];
        collect($request->data)->each(function ($_data) use (&$poIds) {
            collect($_data)->each(function ($__data) use (&$poIds) {
                collect($__data['value'])
                    ->pluck('po_id')
                    ->unique()
                    ->each(function ($poId) use (&$poIds) {
                        $poIds[] = $poId;
                    });
            });
        });

        $poIds = array_unique($poIds);

        // ✅ Default grouping (no func)
        $groups = [
            'default' => $poIds
        ];

        // ✅ If callable provided → split groups
        if (is_callable($func)) {
            $result = $func($poIds);

            $groups = [];

            if (!empty($result['washable'])) {
                $groups['washable'] = $result['washable'];
            }

            if (!empty($result['non_washable'])) {
                $groups['non_washable'] = $result['non_washable'];
            }
        }

        $errBag = [];

        foreach ($groups as $type => $groupPoIds) {

            if (empty($groupPoIds)) {
                continue;
            }

            // ✅ Determine current operation
            if ($type === 'washable') {
                $currentOpr = $operation[0][1]; // WASH
                $label = 'Wash';
                $currLabel = 'Finishing';
            } elseif ($type === 'non_washable') {
                $currentOpr = $operation[0][0]; // SEWING
                $label = 'Sewing';
                $currLabel = 'Finishing';
            } else {
                $currentOpr = $operation[0]; // default
                $label = 'Current';
                $currLabel = 'Sewing';
            }

            // ✅ Current Production 
            $currentProductions = DB::table("daily_productions")
                    ->select(
                        DB::raw("SUM(prod_qty) as total"),
                        "po_id",
                        "e_po_no",
                        "e_clr_name",
                        "clr_qty"
                    )
                    ->where("prod_unit_id", $request->input['unit_id'])
                    ->where("mr_operation_type_id", $currentOpr)
                    ->where("status", $status[0])
                    ->whereIn("po_id", $groupPoIds)
                    ->groupBy('po_id')
                    ->get()
                    ->keyBy("po_id");

            if (request()->input['unit_id'] == Unit::CEIL && $type === 'washable') {
                $currentProductions = DB::table("mr_purchase_order as p")
                    ->select(
                        DB::raw("SUM(p.wash_delivery_qty) as total"),
                        "p.po_id",
                        "p.po_no as e_po_no",
                        "c.clr_name as e_clr_name",
                        "p.po_qty as clr_qty"
                    )
                    ->leftJoin("mr_material_color as c", "c.clr_id", "p.clr_id")
                    ->whereIn("p.po_id", $groupPoIds)
                    ->groupBy('p.po_id')
                    ->get()
                    ->keyBy("po_id");
            }

            // ✅ Next Production
            $nextProductions = DB::table("daily_productions")
                ->select(
                    DB::raw("SUM(prod_qty) as total"),
                    "po_id",
                    "e_po_no",
                    "e_clr_name",
                    "clr_qty"
                )
                ->where("prod_unit_id", $request->input['unit_id'])
                ->where("mr_operation_type_id", $operation[1])
                ->where("status", $status[1])
                ->whereIn("po_id", $groupPoIds)
                ->groupBy('po_id')
                ->get()
                ->keyBy("po_id");

            // ✅ Validation loop
            foreach ($groupPoIds as $poId) {

                // Skip if no next production yet
                if (isset($currentProductions[$poId]) && !isset($nextProductions[$poId])) {
                    continue;
                }

                if (isset($currentProductions[$poId]) && isset($nextProductions[$poId])) {

                    $current = (int) $currentProductions[$poId]->total;
                    $next = (int) $nextProductions[$poId]->total;

                    if ($current >= $next) {
                        continue;
                    }

                    $errBag[] =
                        "PO: <span style=\"color: crimson; font-weight: 700;\">"
                        . $currentProductions[$poId]->e_po_no .
                        "</span> ( Color: <span style=\"color: crimson; font-weight: 700;\">"
                        . $currentProductions[$poId]->e_clr_name .
                        "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">"
                        . $currentProductions[$poId]->clr_qty .
                        "</span> ) can not be less than total "
                        . $label . " Qty <span style=\"color: crimson; font-weight: 700;\">"
                        . $current .
                        "</span> against " . $currLabel . " operation Qty <span style=\"color: crimson; font-weight: 700;\">"
                        . $next .
                        "</span>";
                }
            }
        }

        return $errBag;
    }

    private function __checkTotalCurrentOperationIsLowerThanTotalNextProduction(
        Request $request,
        array $operation,
        array $status = [],
        ?callable $func = null
    ) {
        // dd($request,
        // $operation,
        // $status,
        // $func);
        if (count($status) === 0) {
            $status = ['Out', 'Out'];
        }

        if (!is_array($operation) || count($operation) !== 2) {
            throw new UserDisplayableException("Something went wrong!");
        }

        $__data = $request['data'];

        // dd($__data);

        // ✅ Collect PO IDs
        $poIds = [];
        
        collect($__data['value'])
            ->pluck('po_id')
            ->unique()
            ->each(function ($poId) use (&$poIds) {
                $poIds[] = $poId;
            });

        $poIds = array_unique($poIds);

        // ✅ Default grouping (no func)
        $groups = [
            'default' => $poIds
        ];

        // ✅ If callable provided → split groups
        if (is_callable($func)) {
            $result = $func($poIds);

            $groups = [];

            if (!empty($result['washable'])) {
                $groups['washable'] = $result['washable'];
            }

            if (!empty($result['non_washable'])) {
                $groups['non_washable'] = $result['non_washable'];
            }
        }

        $errBag = [];

        foreach ($groups as $type => $groupPoIds) {

            if (empty($groupPoIds)) {
                continue;
            }

            // ✅ Determine current operation
            if ($type === 'washable') {
                $currentOpr = $operation[0][1]; // WASH
                $label = 'Wash';
                $currLabel = 'Finishing';
            } elseif ($type === 'non_washable') {
                $currentOpr = $operation[0][0]; // SEWING
                $label = 'Sewing';
                $currLabel = 'Finishing';
            } else {
                $currentOpr = $operation[0]; // default
                $label = 'Current';
                $currLabel = 'Sewing';
            }

            // ✅ Current Production
            $currentProductions = DB::table("daily_productions")
                ->select(
                    DB::raw("SUM(prod_qty) as total"),
                    "po_id",
                    "e_po_no",
                    "e_clr_name",
                    "clr_qty"
                )
                ->where("prod_unit_id", $request->fields['unit_id'])
                ->where("mr_operation_type_id", $currentOpr)
                ->where("status", $status[0])
                ->whereIn("po_id", $groupPoIds)
                ->groupBy('po_id')
                ->get()
                ->keyBy("po_id");

            if (request()->input['unit_id'] == Unit::CEIL && $type === 'washable') {
                $currentProductions = DB::table("mr_purchase_order as p")
                    ->select(
                        DB::raw("SUM(p.wash_delivery_qty) as total"),
                        "p.po_id",
                        "p.po_no as e_po_no",
                        "c.clr_name as e_clr_name",
                        "p.po_qty as clr_qty"
                    )
                    ->leftJoin("mr_material_color as c", "c.clr_id", "p.clr_id")
                    ->whereIn("p.po_id", $groupPoIds)
                    ->groupBy('p.po_id')
                    ->get()
                    ->keyBy("po_id");
            }

            // ✅ Next Production
            $nextProductions = DB::table("daily_productions")
                ->select(
                    DB::raw("SUM(prod_qty) as total"),
                    "po_id",
                    "e_po_no",
                    "e_clr_name",
                    "clr_qty"
                )
                ->where("prod_unit_id", $request->fields['unit_id'])
                ->where("mr_operation_type_id", $operation[1])
                ->where("status", $status[1])
                ->whereIn("po_id", $groupPoIds)
                ->groupBy('po_id')
                ->get()
                ->keyBy("po_id");

                // dd($currentProductions, $nextProductions);

            // ✅ Validation loop
            foreach ($groupPoIds as $poId) {

                // Skip if no next production yet
                if (isset($currentProductions[$poId]) && !isset($nextProductions[$poId])) {
                    continue;
                }

                if (isset($currentProductions[$poId]) && isset($nextProductions[$poId])) {

                    $current = (int) $currentProductions[$poId]->total;
                    $next = (int) $nextProductions[$poId]->total;

                    if ($current >= $next) {
                        continue;
                    }

                    $errBag[] =
                        "PO: <span style=\"color: crimson; font-weight: 700;\">"
                        . $currentProductions[$poId]->e_po_no .
                        "</span> ( Color: <span style=\"color: crimson; font-weight: 700;\">"
                        . $currentProductions[$poId]->e_clr_name .
                        "</span> | PO Qty: <span style=\"color: crimson; font-weight: 700;\">"
                        . $currentProductions[$poId]->clr_qty .
                        "</span> ) can not be less than total "
                        . $label . " Qty <span style=\"color: crimson; font-weight: 700;\">"
                        . $current .
                        "</span> against " . $currLabel . " operation Qty <span style=\"color: crimson; font-weight: 700;\">"
                        . $next .
                        "</span>";
                }
            }
        }

        return $errBag;
    }
}
