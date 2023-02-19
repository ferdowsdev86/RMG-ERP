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
use App\Models\ProductionTracking\Sewing\DailyLineAchivementHistory;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use App\Models\ProductionTracking\Sewing\DailyProduction;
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

            $this->model = $this->model->newQuery()->create([
                'hr_unit_id' => $request->unit_id,
                'hr_floor_id' => $request->floor_id,
                'hr_line_id' => $request->line_id,
                'hour' => $request->hour,
                'production_date' => $request->production_date,
                'target_qty' => $request->target_qty,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);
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

            $this->model->update([
                'hr_unit_id' => $request->unit_id,
                'hr_floor_id' => $request->floor_id,
                'hr_line_id' => $request->line_id,
                'hour' => $request->hour,
                'production_date' => $request->production_date,
                'target_qty' => $request->target_qty,
                'updated_by' => auth()->id(),
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Daily line target setup update successful',
            'data' => $this->model
        ]);
    }

    public function dailyLineTargetDependencyData($id): array
    {
        $dailyLineTarget = $this->model->newQuery()->with(['dailyProductions' => function ($dailyProduction) {
            $dailyProduction->where('status', request()->get('status'));
        }])->find($id);

        $orders = OrderEntry::query()
            ->select('order_id', 'order_code', 'mr_style_stl_id')
            ->orderBy('order_id', 'desc')
            ->get();

        $purchaseOrders = PurchaseOrder::query()
            ->select('po_id', 'po_qty', 'po_no', 'mr_order_entry_order_id')
            ->orderBy('po_id', 'desc')
            ->get();

        $colors = MaterialColor::query()
            ->select('clr_id', 'clr_name')
            ->get();


        $targetDetails = $dailyLineTarget->dailyProductions->map(function ($targetDetailsItem) use ($orders, $purchaseOrders, $colors) {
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
            $targetDetails = [];
            $targetDetails['orders'] = array_values($orders->where('mr_style_stl_id', $targetDetailsItem->stl_id)->toArray());
            $targetDetails['purchase_orders'] = array_values($purchaseOrders->where('mr_order_entry_order_id', $targetDetailsItem->order_id)->toArray());
            $po = PurchaseOrder::query()->where('po_id', $targetDetailsItem->po_id)->select('clr_id')->first();
            $targetDetails['colors'] = array_values($colors->where('clr_id', $po->clr_id)->toArray());

            return array_merge($targetDetailsItem->toArray(), $targetDetails);
        });
        return [
            'dailyLineTarget' => $dailyLineTarget,
            'target_details' => $targetDetails
        ];
    }

}
