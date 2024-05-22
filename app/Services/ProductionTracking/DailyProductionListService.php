<?php

namespace App\Services\ProductionTracking;

use Carbon\Carbon;
use App\Models\Hr\Line;
use App\Models\Hr\Floor;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\ProductSize;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\PurchaseOrder;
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

    public function storeProcess($request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        $turnOfSize = false;

        try {
            $oprId = $request['input']['opr_id'];
            $status = $request['input']['status'];
            if ((intval($oprId) == 2 || intval($oprId) == 3) && strtolower($status) == 'out') {
                $turnOfSize = true;
            }
            $create = [];
            $update = [];
            // $delete = [];
            $valueData = [];

            $poSizeData = [];
            $line_loading_plan_target = [];
            $poId = [];
            $qtyColum = 'in_qty';
            if($request['input']['status'] == 'Out') {
                $qtyColum = 'out_qty';
            }

            $pts = []; // pt_sewing_daily_line_targets id
            $dpIds = [];

            foreach ($request['data'] as $key => $floorWise) {
                foreach ($floorWise as $key => $lineWise) {
                    $targetId = $lineWise['id'];

                    $pts[] = $targetId;

                    foreach ($lineWise['value'] as $key => $value) {
                        $dpIds[] = $value['id'];
                        $valueData[] = [
                            'pt_daily_line_target_id' => $targetId,
                            'hr_unit_id' => $value['hr_unit_id'],
                            'stl_id' => $value['stl_id'],
                            'order_id' => $value['order_id'],
                            'mr_operation_type_id' => $value['mr_operation_type_id'],
                            'po_id' => $value['po_id'],
                            'clr_id' => $value['clr_id'],
                            'clr_qty' => $value['clr_qty'],
                            'po_status' => $value['po_status'],
                            'prod_qty' => $value[$qtyColum],
                            'prev_qty' => $qtyColum == 'out_qty' && isset($value['prev_qty']) ? $value['prev_qty'] : 0,
                            'status' => $request['input']['status'],
                            'washing_status' => $value['washing_status'],
                            'prod_date' => $lineWise['production_date'],
                            'prod_unit_id' => $lineWise['hr_unit_id'],
                            'out_status' => $value['out_status']??0,
                            'id' => $value['id']??null,
                            'po_size' => isset($value['po_size']) && !$turnOfSize ? $value['po_size']:null,
                            'line_loading_plan_target' => isset($value['line_loading_plan_target']) ? $value['line_loading_plan_target']:null,
                            'total_plan_target' => isset($value['total_plan_target'])  ? $value['total_plan_target']:0,
                        ];

                        $poId[] = $value['po_id'];
                        // if (!$turnOfSize) {
                        //     if (isset($value['po_size'])) {
                        //         foreach($value['po_size'] as $key => $size) {
                        //             $value['po_size'][$key]['production_id'] = $value['id'];
                        //         }
                        //     }

                        //     $poSizeData[] = $value['po_size'];
                        // }
                        if(isset($value['line_loading_plan_target']) && is_array($value['line_loading_plan_target']) && count($value['line_loading_plan_target']) > 0){
                            $line_loading_plan_target[]=$value['line_loading_plan_target'];
                        }

                        // if($value['in_qty'] == 0 && $value['out_qty'] == 0){
                        //     if($value['id'] != null){
                        //         $delete[] = $value['id'];
                        //     }
                        // }
                        /*elseif($value['id'] == null ){
                            $valueData['created_by'] = auth()->user()->id;
                            $create[] = $valueData;
                        }else{
                            $valueData['updated_by'] = auth()->user()->id;
                            $update[] = [
                                'data' => $valueData,
                                'keyval' => $value['id']
                            ];
                        }*/
                    }
                }
            }


            // $getProduction = DB::table('daily_productions')
            //                     ->select('id', 'status', 'pt_daily_line_target_id', 'po_id')
            //                     ->whereIn('po_id', $poId)
            //                     ->where('status', $request['input']['status'])
            //                     ->get();

            $dailyProductions = DB::table("daily_productions as dp")
                                    ->select('dp.id', DB::raw("CONCAT_WS('-', dp.pt_daily_line_target_id, dp.po_id, dp.mr_operation_type_id, status) as grp_key"))
                                    ->whereIn('pt_daily_line_target_id', $pts)
                                    ->get()->groupBy('grp_key');
            // dd($dailyProductions);

            // dd($dpIds);

            $hourlyProductions = DB::table("hourly_production_outputs as h")
                                    ->select("h.daily_production_id", "prod_qty")
                                    ->whereIn('daily_production_id', $dpIds)
                                    ->get()->groupBy('daily_production_id');

            // dd($hourlyProductions);

            foreach ($valueData as $key => $val) {
                // dd($val);
                //$valD = collect($getProduction)->where('pt_daily_line_target_id', $val['pt_daily_line_target_id'])->where('po_id', $val['po_id'])->where('status', $request['input']['status'])->first()??'';
                $valD = $val['id'];
                unset($val['id']);
                if($valD == null ||$valD == '') {  // first time
                    // $dailyProduction = DailyProduction::where('pt_daily_line_target_id', $val['pt_daily_line_target_id'])
                    //                                     ->where('po_id', $val['po_id'])
                    //                                     ->where('mr_operation_type_id', $val['mr_operation_type_id'])
                    //                                     ->where('status', $val['status']);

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

                    // dd($update);

                    // if ($dailyProduction->exists()) {
                    //     unset($val['po_size']);
                    //     unset($val['line_loading_plan_target']);
                    //     $val['updated_by'] = auth()->user()->id;
                    //     $update[] = [
                    //         'data' => $val,
                    //         'keyval' => $dailyProduction->first()->id
                    //     ];
                    // } else {
                    //     $val['created_by'] = auth()->user()->id;
                    //     $create[] = $val;
                    // }
                    // $val['pt_daily_line_target_id'];
                    // $val['po_id'];
                    // $val['mr_operation_type_id'];
                    // $val['status'];


                } else { // already exists
                    // if operation is sewing or finishing and it is out get all hourly total in case of hours_prod_qty > 0
                    // if ((intval($val['mr_operation_type_id']) == 2 || intval($val['mr_operation_type_id']) == 3) && $val['status'] == 'Out') {

                    //     if (isset($hourlyProductions[$valD])) {
                    //         $val['prod_qty'] = $hourlyProductions[$valD]->sum('prod_qty');
                    //     }
                    //     // $hourlyEntry = DB::table('hourly_production_outputs')->where('daily_production_id', $valD);

                    //     // if ($hourlyEntry->count() > 0) {
                    //     //     $val['prod_qty'] = $hourlyEntry->sum('prod_qty');
                    //     // }
                    // }

                    // DB::table('daily_production_target')->where('production_id', $valD)->delete();
                    // if(isset($val['line_loading_plan_target'])){
                    //     foreach($val['line_loading_plan_target'] as $key3 => $val3)
                    //     {
                    //         DB::table('daily_production_target')
                    //             ->insert([
                    //                 'production_id'=> $valD,
                    //                 'target_id' => $val3['target_id'],
                    //                 'created_by' => auth()->user()->id
                    //             ]);
                    //     }
                    // }
                    unset($val['po_size']);
                    unset($val['line_loading_plan_target']);
                    $val['updated_by'] = auth()->user()->id;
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
                // dd($q);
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

            if (in_array((int)$oprId, [Line::OPR_SEWING, Line::OPR_FINISHING, Line::OPR_WASH]) && $status == 'Out') {
                // total in till date
                $totalInQtyTillDate = DB::table('daily_productions as dp')
                                                ->select(DB::raw('SUM(`prod_qty`) as total_prod_qty'), 'pt.hr_line_id', DB::raw("CONCAT_WS('-', pt.hr_line_id, dp.po_id, dp.clr_id) as grp_key"))
                                                ->join('pt_sewing_daily_line_targets as pt', 'pt.id', 'dp.pt_daily_line_target_id')
                                                ->where('dp.hr_unit_id', $request['input']['unit_id'])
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
                                                ->where('dp.hr_unit_id', $request['input']['unit_id'])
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
                
                // dd($totalInQtyTillDate, $totalOutQtyTillDate, $mergeGrnArr);
                $errorKeys = [];
                foreach($mergeGrnArr as $key) {
                    // dump($key);
                    $out = ((int) isset($totalOutQtyTillDate[$key]) ? $totalOutQtyTillDate[$key]->total_prod_qty : 0) - 
                            (isset($line_wise_po_production_qty[$key]) ? $line_wise_po_production_qty[$key]['prev_qty'] : 0) + 
                            (isset($line_wise_po_production_qty[$key]) ? $line_wise_po_production_qty[$key]['prod_qty'] : 0);

                    $in = ((int) isset($totalInQtyTillDate[$key]) ? (int) $totalInQtyTillDate[$key]->total_prod_qty : 0);
                    if ($out > $in) {
                        // dd(((int) isset($totalOutQtyTillDate[$key]) ? $totalOutQtyTillDate[$key]->total_prod_qty : 0) - $line_wise_po_production_qty[$key]['prev_qty'] + $line_wise_po_production_qty[$key]['prod_qty'], ((int) isset($totalInQtyTillDate[$key]) ? (int) $totalInQtyTillDate[$key]->total_prod_qty : 0), $key);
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
            
            if(count($create) > 0) {
                foreach($create as $key1 => $value) {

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
                            'order_id' => $value['order_id'],
                            'mr_operation_type_id' => $value['mr_operation_type_id'],
                            'po_id' => $value['po_id'],
                            'clr_id' => $value['clr_id'],
                            'clr_qty' => $value['clr_qty'],
                            'prod_qty' => $value['prod_qty'],
                            'status' => $value['status'],
                            'prod_date' => $value['prod_date'],
                            'prod_unit_id' => $value['prod_unit_id'],
                            'po_status' => (int) $value['po_status'],
                            'out_status' => $value['out_status']??0,
                            'washing_status' => $value['washing_status'],
                            'total_plan_target' => $value['total_plan_target'],
                            'created_by' => auth()->user()->id
                        ]
                    );

                    // if (!$turnOfSize) {
                    //     foreach($value['po_size'] as $key2 => $val)
                    //     {
                    //         DailyProductionSize::Create([
                    //             'production_id'=> $dailyProduction->id,
                    //             'po_id'=>$val['po_id'],
                    //             'size_id'=>$val['mr_product_size_id'],
                    //             'po_qty'=>$val['po_qty']==null? 0 :$val['po_qty'],
                    //             'qty'=> (int) $val['output_qty'],
                    //             'created_by' => auth()->user()->id
                    //         ]);
                    //     }
                    // }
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
            } else {
                // foreach($poSizeData as $key1 => $value) {
                //     foreach($value as $key2 => $val) {
                //         DailyProductionSize::updateOrCreate([
                //             'production_id'=> $val['production_id'],
                //             'po_id' => $val['po_id'],
                //             'size_id' =>$val['mr_product_size_id']
                //             ],[
                //             'po_id'=>$val['po_id'],
                //             'size_id'=>$val['mr_product_size_id'],
                //             'po_qty'=>$val['po_qty']==null? 0 :$val['po_qty'],
                //             'qty'=>$val['output_qty'],
                //             // 'line_loading_target_id'=>$val['line_loading_target_id'],
                //             'updated_by' => auth()->user()->id
                //         ]);
                //     }
                // }
            }



            // $y = time();
            // dd($y-$x);

            // foreach($line_loading_plan_target as $key5 => $value5) {

            //     foreach($value5 as $key2 => $val5) {

            //         if(isset($val5['selected_po'])&&$val5['selected_po']==true){
            //             dd($val5);
            //             DB::table('daily_production_target')
            //             ->updateOrInsert([
            //                 'production_id'=> $val5['production_id'],
            //                 'target_id' => $val5['line_loading_target_id'],
            //             ],[
            //                 'updated_by' => auth()->user()->id
            //             ]);
            //         }
            //     }
            // }

            // update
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
            // delete
            // if(count($delete) > 0){
            //     $this->dailyProduction->multi_delete($delete);
            // }
            //DB::rollBack();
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
}
