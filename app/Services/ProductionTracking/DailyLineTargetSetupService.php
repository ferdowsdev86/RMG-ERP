<?php

namespace App\Services\ProductionTracking;

use App\Models\Hr\Floor;
use App\Models\Hr\Line;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\Operation;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\Style;
use App\Models\ProductionTracking\Sewing\DailyLineAchivementHistory;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Packages\QueryExtra\QueryExtra;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DailyLineTargetSetupService extends BaseService
{
    public $dailyProduction;

    public function __construct(DailyLineTarget $dailyLineTarget, DailyProduction $dailyProduction)
    {
        $this->model = $dailyLineTarget;
        $this->dailyProduction = $dailyProduction;
    }

    private function parentQuery(): Builder
    {
        return DailyLineTarget::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->with([
            'unit:hr_unit_id,hr_unit_short_name',
            'floor:hr_floor_id,hr_floor_name',
            'line:hr_line_id,hr_line_name',
            'dailyProductions',
            'dailyProductions.style:stl_id,stl_no',
            'dailyProductions.order:order_id,order_code',
            'dailyProductions.purchaseOrder:po_id,po_no',
            'dailyProductions.materialColor:clr_id,clr_name',
        ]);
    }

    public function getListData(): LengthAwarePaginator
    {
        $filter = json_decode(request()->filter);
        
        $query = $this->parentQuery();
        if (request()->filled('search') && request()->get('search') != "" || !empty(array_filter((array)$filter))) {
            $searchKey = request()->get('search');
            $conditionType = request()->filled('search') ? 'orWhereHas' : 'whereHas';
            $query = $query->whereHas('unit', function (Builder $unit_builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
                if ($filter->unit_name != "") $unit_builder->where('hr_unit_short_name', 'LIKE', "%{$filter->unit_name}%");
            })->{$conditionType}('floor', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('hr_floor_name', 'LIKE', "%{$searchKey}%");
                if ($filter->floor != "") $builder->where('hr_floor_name', 'LIKE', "%{$filter->floor}%");
            })->{$conditionType}('line', function (Builder $builder) use ($searchKey, $filter) {
                if (request()->filled('search')) $builder->where('hr_line_name', 'LIKE', "%{$searchKey}%");
                if ($filter->lines != "") $builder->where('hr_line_name', 'LIKE', "%{$filter->lines}%");
            });
            if (request()->filled('search')) {
                $query = $query->orWhere('production_date', $searchKey)
                    ->orWhere('target_qty', $searchKey)
                    ->orWhere('hour', $searchKey);
            }
            if ($filter->production_date) $query = $query->where('production_date', $filter->production_date);
        }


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

    public function store($request): \Illuminate\Http\JsonResponse
    {
        DB::transaction(function () use ($request) {
            $dataValue = [
                'hr_unit_id' => $request->unit_id,
                'hr_floor_id' => $request->floor_id,
                'hr_line_id' => $request->line_id,
                'opr_id' => $request->opr_id,
                'hour' => $request->hour??0,
                'act_hour' => $request->act_hour,
                'act_worker' => $request->act_worker,
                'line_Style_smv' => $request->line_Style_smv??0,
                'production_date' => $request->production_date,
                'target_qty' => $request->target_qty,
                // 'number_worker' => $request->number_worker??0,
                // 'plan_target' => $request->plan_target??0,
                'monthly_target' => $request->monthly_target??0,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ];

            if ((int)$request->line_id == Line::PROTECTED_LINE_ID && !auth()->user()->hasAnyRole(['Super Admin', 'Developer'])) { // only developer can insert and update this roles
                if (isset($dataValue['total_man_hrs'])) unset($dataValue['total_man_hrs']);
                if (isset($dataValue['mo'])) unset($dataValue['mo']);
                if (isset($dataValue['helper'])) unset($dataValue['helper']);
                if (isset($dataValue['iron_man'])) unset($dataValue['iron_man']);
            }

            $this->model = $this->model->newQuery()->create($dataValue);
        });


        return response()->json([
            'success' => true,
            'message' => 'Daily line target setup create successful',
            'data' => $this->model
        ]);
    }

    public function storeStyleInfo($request)
    {

        DB::transaction(function () use ($request) {
            foreach ($request->style_info_details ?? [] as $style_info) {
                $operation = Operation::query()->where('opr_id', $style_info['mr_operation_type_id'])->first();
                $this->dailyProduction->newQuery()->updateOrCreate(
                    ['pt_daily_line_target_id' => $request->pt_daily_line_target_id ?? null,
                        'hr_unit_id' => $request->unit_id,
                        'id' => $style_info['id'] ?? null,
                        'washing_status' => $style_info['washing_status'] ?? null
                    ],
                    [
                        'stl_id' => $style_info['stl_id'],
                        'order_id' => $style_info['order_id'],
                        'po_id' => $style_info['po_id'],
                        'clr_id' => $style_info['clr_id'],
                        'prod_qty' => $style_info['prod_qty'],
                        'clr_qty' => $style_info['clr_qty'],
                        'status' => $operation->opr_name == 'Wash' ? $style_info['washing_status'] == 'Send' ? 'Out' : 'In' : $style_info['status'],
                        'washing_status' => $operation->opr_name == 'Wash' ? $style_info['washing_status'] : null,
                        'mr_operation_type_id' => $style_info['mr_operation_type_id'],
                        'created_by' => auth()->id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        });


        return response()->json([
            'success' => true,
            'message' => 'Daily line target setup style information stored successfully.',
        ]);
    }

    public function update($request, $id): \Illuminate\Http\JsonResponse
    {

        DB::transaction(function () use ($request, $id) {

            $this->model = $this->model->newQuery()->find($id);

            $dataValue = [
                'hr_unit_id' => $request->unit_id,
                'hr_floor_id' => $request->floor_id,
                'opr_id' => $request->opr_id,
                'hr_line_id' => $request->line_id,
                'hour' => $request->hour??0,
                'act_hour' => $request->act_hour,
                'act_worker' => $request->act_worker,
                'line_Style_smv' => $request->line_Style_smv??0,
                'production_date' => $request->production_date,
                'target_qty' => $request->target_qty,
                // 'number_worker' => $request->number_worker??0,
                // 'plan_target' => $request->plan_target??0,
                'monthly_target' => $request->monthly_target??0,
                'updated_by' => auth()->id(),
            ];

            if ((int)$request->line_id == Line::PROTECTED_LINE_ID && !auth()->user()->hasAnyRole(['Super Admin', 'Developer'])) { // only developer can insert and update this roles
                if (isset($dataValue['total_man_hrs'])) unset($dataValue['total_man_hrs']);
                if (isset($dataValue['mo'])) unset($dataValue['mo']);
                if (isset($dataValue['helper'])) unset($dataValue['helper']);
                if (isset($dataValue['iron_man'])) unset($dataValue['iron_man']);
            }

            $this->model->update($dataValue);
        });

        return response()->json([
            'success' => true,
            'message' => 'Daily line target setup update successful',
            'data' => $this->model
        ]);
    }

    public function dailyLineTargetDependencyData($id): array
    {

        $dailyLineTarget = $this->model->newQuery()->where('id', $id);

        $targetDetails = $dailyLineTarget->with(['dailyProductions' => function ($dailyProduction) {
            $dailyProduction->where('status', request()->get('status'))
                ->with('style:stl_id,stl_no', 'order:order_id,order_code', 'purchaseOrder:po_id,po_no', 'materialColor:clr_id,clr_name');
        }])
            ->first()->dailyProductions->map(function ($targetDetailsItem) {
                $operation = Operation::query()->where('opr_id', $targetDetailsItem->mr_operation_type_id)->first();
                $totalProdQty = DailyProduction::where([
                    'hr_unit_id' => $targetDetailsItem->hr_unit_id,
                    'stl_id' => $targetDetailsItem->stl_id,
                    'order_id' => $targetDetailsItem->order_id,
                    'po_id' => $targetDetailsItem->po_id,
                    'clr_id' => $targetDetailsItem->clr_id,
                    'mr_operation_type_id' => $targetDetailsItem->mr_operation_type_id,
                    'status' => request()->get('status'),
                    'washing_status' => $operation->opr_name == 'Wash' ? $targetDetailsItem->washing_status : null,
                ])->sum('prod_qty') ?? 0;

                $targetDetailsItem->totalProdQty = $totalProdQty;
                $targetDetailsItem->prod_qty_duplicate = $targetDetailsItem->prod_qty;
                $targetDetailsItem->remainQty = (int)$targetDetailsItem->clr_qty - (int)$totalProdQty;
                return $targetDetailsItem;
            });
        return [
            'dailyLineTarget' => $dailyLineTarget->first(),
            'target_details' => $targetDetails
        ];
    }

    public function defaultLineTargetSetup()
    {
        try {
            $production_date = date('Y-m-d');
            $opr_id = 2;
            foreach ([1,2] as $key => $unit_id) {
                $lineQuery = DB::table('hr_line as l')
                    ->select('l.hr_line_id', 'l.hr_line_name', 'f.hr_floor_name', 'f.hr_floor_id')
                    ->join('hr_floor as f', 'f.hr_floor_id', 'l.hr_line_floor_id')
                    ->where('l.hr_line_unit_id', $unit_id)
                    ->where('l.opr_id', '<>', NULL)
                    ->Where('l.opr_id', '<>', '');
                $lineResult = $lineQuery->where('l.opr_id', $opr_id)
                        ->get();
                $getLineIds = array_column($lineResult->toArray(), 'hr_line_id');

                // $getLineIds = array_merge($getLineIds, ["630", "631", "632", '633']);
                // dd($getLineIds);

                $getLinePlan = DB::table('line_loading_plan_edge as p')
                    ->select('p.allocated_qty', 'p.manpower', 'p.line', 'p.order_no', 'p.po_no',
                        'p.line_id',
                        // DB::raw("CASE
                        //         WHEN line_id = 632 THEN 461
                        //         WHEN line_id = 633 THEN 461
                        //         WHEN line_id = 630 THEN 451
                        //         WHEN line_id = 631 THEN 451
                        //         ELSE line_id END AS line_id")
                    )
                    ->where('p.unit_id', $unit_id)
                    ->whereIn('p.line_id', $getLineIds)
                    ->orderBy('p.line', 'asc')
                    ->get();
                $getLineTarget = DB::table('line_loading_plan_edge as p')
                    ->select(DB::raw("SUM(t.plan_target) as plan_target"),
                        'p.line_id',
                        // DB::raw("CASE
                        //         WHEN line_id = 632 THEN 461
                        //         WHEN line_id = 633 THEN 461
                        //         WHEN line_id = 630 THEN 451
                        //         WHEN line_id = 631 THEN 451
                        //         ELSE line_id END AS line_id")
                    )
                    ->leftJoin('line_loading_target_edge as t', 'p.id', 't.line_loading_id')
                    ->where('p.unit_id', $unit_id)
                    ->whereIn('p.line_id', $getLineIds)
                    ->where('t.plan_date', $production_date)
                    ->orderBy('p.line', 'asc')
                    ->groupBy('p.line_id')
                    ->get()
                    ->keyBy('line_id');
                
                $lineWisePlan = collect($getLinePlan)->groupBy('line_id', true)->map(function($q, $lk)use($getLineTarget){
                    $p = (object)[];
                    $p->manpower = $q->where('manpower', '>', 0)->pluck('manpower')->first()??0;
                    $p->plan_target = $getLineTarget[$lk]->plan_target??0;
                    $p->allocated_qty = $q->sum('allocated_qty')??0;
                    return $p;
                });

                $dailyLineTarget = DB::table('pt_sewing_daily_line_targets')
                    ->where('hr_unit_id', $unit_id)
                    ->where('opr_id', $opr_id)
                    ->where('production_date', $production_date)
                    ->pluck('id', 'hr_line_id');
                // dd($dailyLineTarget, $lineWisePlan, $lineResult);
                $insert = [];
                foreach ($lineResult as $key => $line) {
                    if(!isset($dailyLineTarget[$line->hr_line_id])){
                        $allocated_qty = $lineWisePlan[$line->hr_line_id]->allocated_qty??0;
                        $plan_target = $lineWisePlan[$line->hr_line_id]->plan_target??0;
                        $floorTarget = 0;
                        if($plan_target > 0){
                            $floorTarget = round(($plan_target * .1)+$plan_target);
                            $floorTarget = ceil($floorTarget * 0.1)/0.1;
                        }
                        $manpower = $lineWisePlan[$line->hr_line_id]->manpower??0;
                        $insert[] = [
                            'hr_unit_id' => $unit_id,
                            'hr_floor_id' => $line->hr_floor_id,
                            'hr_line_id' => $line->hr_line_id,
                            'production_date' => $production_date,
                            'opr_id' => $opr_id,
                            'hour' => 0,
                            'act_hour' => 0,
                            'act_worker' => 0,
                            'number_worker' => $manpower,
                            'target_qty' => 0,
                            'temp_target_qty' => $floorTarget??0,
                            'plan_target' => $plan_target,
                            'allocated_qty' => $allocated_qty,
                            'line_Style_smv' => 0,
                            'monthly_target' => 0
                        ];
                    }
                }
                if($unit_id == 1){
                    $lineId = 334;
                    $floorId = 47;
                }else{
                    $lineId = 628;
                    $floorId = 115;
                }
                if(!isset($dailyLineTarget[$lineId])){
                    $insert[] = [
                        'hr_unit_id' => $unit_id,
                        'hr_floor_id' => $floorId,
                        'hr_line_id' => $lineId,
                        'production_date' => $production_date,
                        'opr_id' => 9,
                        'hour' => 0,
                        'act_hour' => 0,
                        'act_worker' => 0,
                        'number_worker' => 0,
                        'target_qty' => 0,
                        'temp_target_qty' => 0,
                        'plan_target' => 0,
                        'allocated_qty' => 0,
                        'line_Style_smv' => 0,
                        'monthly_target' => 0
                    ];
                }
                // dd($insert);
                // insert
                if(count($insert) > 0){
                    DB::table('pt_sewing_daily_line_targets')->insertOrIgnore($insert);
                }
            }
            $production_date = date('Y-m-d', strtotime('-1 day'));
            $this->updateTargetManPower($production_date, 1);
            
            return 'success';

        } catch (\Exception $e) {
            DB::table('error')->insert(['msg'=> 'auto production target not insert '.date('Y-m-d H:i:s').'-'.$e->getMessage()]);
        }
    }

    public function updateTargetManPower($production_date, $unitId)
    {
        try {
            $opr_id = 2;
            // dd($production_date, $unitId);
            $getAtt = DB::table('hr_att_line_device as a')
                ->select('a.as_id', 'emp.as_unit_id', 'emp.as_floor_id', 'a.in_time', 'a.out_time', 'a.line_id', 'a.designation_id', 'a.in_date')
                ->whereIn('emp.as_department_id',[65, 66])
                ->leftJoin('hr_as_basic_info as emp', 'a.as_id', 'emp.as_id')
                ->where('a.in_date', $production_date)
                ->where('emp.as_unit_id', $unitId)
                ->orderBy('a.as_id', 'asc')
                ->get();
            // dd($getAtt);
            $designation = designation_by_id();
            $asIds = array_column($getAtt->toArray(), 'as_id');
            $attdata = [];
            if(count($asIds) > 0){
                $tableName = get_att_table($unitId);
                $attdata = DB::table($tableName)
                    ->select('as_id', 'in_time', 'out_time', 'break_minute', 'shift_start')
                    ->where('in_date', $production_date)
                    ->whereIn('as_id', $asIds)
                    ->get()
                    ->keyBy('as_id');
            }

            $getAtt = collect($getAtt)->map(function($q)use($designation, $attdata){
                $empAtt = $attdata[$q->as_id]??'';
                
                $q->in_time = $empAtt->in_time??$q->in_time;
                if(!empty($q->out_time) && $empAtt){
                    $addOutTime = Carbon::createFromFormat('Y-m-d H:s:i', $q->out_time)->addMinutes(20);
                    if($addOutTime >= $q->out_time){
                        $q->out_time = $empAtt->out_time;
                    }
                }
                // $q->out_time = $empAtt->out_time??$q->out_time;
                $q->break_minute = $empAtt->break_minute??0;
                $q->designation_name = $designation[$q->designation_id]['hr_designation_name'];
                $q->defult_intime = $q->in_date.' 08:00:00';
                $q->hours = 0;
                if($q->out_time != '' && $q->out_time != null){
                    if($q->out_time > date('Y-m-d H:i:s', strtotime('+ 10 minutes', strtotime($q->in_time)))){
                        // $to = Carbon::createFromFormat('Y-m-d H:s:i', $q->defult_intime);
                        if($empAtt->shift_start > $q->in_time){
                            $to = Carbon::createFromFormat('Y-m-d H:s:i', $empAtt->shift_start);
                        }else{
                            $to = Carbon::createFromFormat('Y-m-d H:s:i', $q->in_time);
                        }
                        $from = Carbon::createFromFormat('Y-m-d H:s:i', $q->out_time)->subMinutes($q->break_minute);
                        // $q->hours = $to->diffInHours($from);
                        $toMinutes = $to->diffInSeconds($from);
                        $minexp  = explode('.', ($toMinutes/3600));
                        $minutes = (isset($minexp[1]) ? $minexp[1] : 0);
                        $hour    = floatval('0.'.$minutes);
                        $q->hours =  number_format($minexp[0]+$hour, 2,'.','');
                    }
                }
                if(date('Y-m-d') > $q->in_date && $q->hours == 0){
                    $q->hours = 8;
                }
                
                if(in_array($q->designation_id, [283,298,329,374,398,400,405,414,425,454,472])){
                    $q->group_name = 'OPERATOR';
                    $q->group_key = 100;
                }elseif(in_array($q->designation_id, [255,271,285,315,355])){
                    $q->group_name = 'IRONMAN';
                    $q->group_key = 99;
                }elseif(in_array($q->designation_id, [201,426,473])){
                    $q->group_name = 'HELPER';
                    $q->group_key = 98;
                }else{
                    $q->group_name = 'OTHERS';
                    $q->group_key = 1;
                }
                $q->group_key = $q->group_key.'-'.$q->as_id;
                return $q;
            })->sortByDesc('group_key');
            if(count($getAtt) == 0){
                return 'no data';
            }

            $getAttLine = collect($getAtt)->whereIn('group_name', ['OPERATOR', 'IRONMAN', 'HELPER'])->groupBy('as_unit_id', true)->map(function($u){
                return $u->groupBy('line_id', true)->map(function($l){
                    // return $l->sum('hours')??0;
                    $manpower = (object)[];
                    $manpower->hours = $l->sum('hours')??0;
                    $manpower->emp = $l->groupBy('group_name', true)->map(function($g){
                        // return $g->sum('hours')??0;
                        return $g->count()??0;
                    });
                    return $manpower;
                });
            });
            $update = [];
            foreach ([1,2] as $key => $unit_id) {
                if(!isset($getAttLine[$unit_id])){
                    continue;
                }
                $dailyLineTarget = DB::table('pt_sewing_daily_line_targets')
                    ->where('hr_unit_id', $unit_id)
                    ->where('opr_id', $opr_id)
                    ->where('production_date', $production_date)
                    ->pluck('id', 'hr_line_id');
                foreach ($dailyLineTarget as $lineId => $ptId) {
                    if(!isset($getAttLine[$unit_id][$lineId])){
                        continue;
                    }
                    $emp = $getAttLine[$unit_id][$lineId]->emp;
                    // dd($emp);
                    $p = [
                        'total_man_hrs' => $getAttLine[$unit_id][$lineId]->hours ?? null,
                        'mo' => $emp['OPERATOR'] ?? null,
                        'helper' => $emp['HELPER'] ?? null,
                        'iron_man' => $emp['IRONMAN'] ?? null,
                    ];
                    $update[] =
                    [
                        'data' => $p,
                        'keyval' => $ptId
                    ];
                }
                // 
                
            }
            // dd($update);
            if(count($update) > 0){
                (new QueryExtra)
                ->table('pt_sewing_daily_line_targets')
                ->whereKey('id')
                ->bulkup($update);
            }
            DB::table('error')->insert(['msg'=> 'auto production day eff insert '.date('Y-m-d H:i:s')]);
            return 'done';
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg'=> 'auto production day eff not insert '.date('Y-m-d H:i:s').'-'.$e->getMessage()]);
            return 'error';
            // return response()->json($e);
        }
    }

}
