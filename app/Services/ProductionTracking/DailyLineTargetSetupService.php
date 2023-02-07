<?php

namespace App\Services\ProductionTracking;

use App\Models\Hr\Floor;
use App\Models\Hr\Line;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Models\ProductionTracking\Sewing\DailyLineAchivementHistory;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DailyLineTargetSetupService extends BaseService
{
    public $dailyLineTargetDetails;

    public function __construct(DailyLineTarget $dailyLineTarget, DailyLineTargetDetails $dailyLineTargetDetails)
    {
        $this->model = $dailyLineTarget;
        $this->dailyLineTargetDetails = $dailyLineTargetDetails;
    }

    private function parentQuery(): Builder
    {
        return DailyLineTarget::query()->with([
            'unit:hr_unit_id,hr_unit_short_name',
            'floor:hr_floor_id,hr_floor_name',
            'line:hr_line_id,hr_line_name',
            'dailyLineTargetDetails.style:stl_id,stl_no',
            'dailyLineTargetDetails.order:order_id,order_code',
            'dailyLineTargetDetails.purchaseOrder:po_id,po_no',
            'dailyLineTargetDetails.materialColor:clr_id,clr_name',
        ])
            ->join('hr_unit', 'pt_sewing_daily_line_targets.hr_unit_id', '=', 'hr_unit.hr_unit_id')
            ->join('hr_floor', 'pt_sewing_daily_line_targets.hr_floor_id', '=', 'hr_floor.hr_floor_id')
            ->join('hr_line', 'pt_sewing_daily_line_targets.hr_line_id', '=', 'hr_line.hr_line_id');
    }

    public function getListData(): LengthAwarePaginator
    {
        $query = $this->parentQuery()
            ->when(request()->filled('search') && request()->get('search') != "", function (Builder $builder) {
                $searchKey = request()->get('search');
                $builder->where(function (Builder $builder) use ($searchKey) {
                    $builder->whereHas('unit', function (Builder $builder) use ($searchKey) {
                        $builder->where('hr_unit_short_name', 'LIKE', "%{$searchKey}%");
                    })->orWhereHas('floor', function (Builder $builder) use ($searchKey) {
                        $builder->where('hr_floor_name', 'LIKE', "%{$searchKey}%");
                    })->orWhereHas('line', function (Builder $builder) use ($searchKey) {
                        $builder->where('hr_line_name', 'LIKE', "%{$searchKey}%");
                    })->orWhereHas('dailyLineTargetDetails.style', function (Builder $builder) use ($searchKey) {
                        $builder->where('stl_no', 'LIKE', "%{$searchKey}%");
                    })->orWhereHas('dailyLineTargetDetails.order', function (Builder $builder) use ($searchKey) {
                        $builder->where('order_code', 'LIKE', "%{$searchKey}%");
                    })->orWhereHas('dailyLineTargetDetails.purchaseOrder', function (Builder $builder) use ($searchKey) {
                        $builder->where('po_no', 'LIKE', "%{$searchKey}%");
                    })->orWhereHas('dailyLineTargetDetails.materialColor', function (Builder $builder) use ($searchKey) {
                        $builder->where('clr_name', 'LIKE', "%{$searchKey}%");
                    })->orWhere('target_qty', 'LIKE', "%{$searchKey}%")
                        ->orWhere('production_date', 'LIKE', "%{$searchKey}%");
                });
            })
            ->when(request()->filled('sortBy'), function (Builder $builder) {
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

            $style_details = [];
            foreach ($request->style_info_details ?? [] as $style_info) {
                $style_details[] = [
                    'pt_daily_line_target_id' => $this->model->id,
                    'stl_id' => $style_info['style_id'],
                    'order_id' => $style_info['order_id'],
                    'po_id' => $style_info['po_id'],
                    'clr_id' => $style_info['color_id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $this->dailyLineTargetDetails->newQuery()->insert($style_details);

        });


        return response()->json([
            'success' => true,
            'message' => 'Daily line target setup create successful',
            'data' => $this->model
        ]);
    }

    public function update($request, $id): \Illuminate\Http\JsonResponse
    {

        DB::transaction(function () use ($request, $id){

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

            foreach ($request->style_info_details ?? [] as $style_info) {
                $this->dailyLineTargetDetails->newQuery()->updateOrCreate([
                    'pt_daily_line_target_id' => $this->model->id,
                ], [
                    'stl_id' => $style_info['style_id'],
                    'order_id' => $style_info['order_id'],
                    'po_id' => $style_info['po_id'],
                    'clr_id' => $style_info['color_id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Daily line target setup update successful',
            'data' => $this->model
        ]);
    }

    public function dailyLineTargetDependencyData($id): array
    {
        $dailyLineTarget = $this->model->newQuery()->with('dailyLineTargetDetails')->find($id);

        $floors = Floor::query()
            ->where('hr_floor_unit_id', $dailyLineTarget->hr_unit_id)
            ->select('hr_floor_id', 'hr_floor_name')
            ->get();

        $lines = Line::query()
            ->where('hr_line_floor_id', $dailyLineTarget->hr_floor_id)
            ->select('hr_line_id', 'hr_line_name')
            ->get();

        $orders = OrderEntry::query()
            ->select('order_id', 'order_code', 'mr_style_stl_id')
            ->orderBy('order_id', 'desc')
            ->get();

        $purchaseOrders = PurchaseOrder::query()
            ->select('po_id', 'po_no', 'mr_order_entry_order_id')
            ->orderBy('po_id', 'desc')
            ->get();


        $colors = MaterialColor::query()
            ->select('clr_id', 'clr_name')
            ->get();

        $targetDetails = $dailyLineTarget->dailyLineTargetDetails->map(function ($targetDetailsItem) use ($orders, $purchaseOrders, $colors){
            $targetDetails = [];
            $targetDetails['orders'] = array_values($orders->where('mr_style_stl_id', $targetDetailsItem->stl_id)->toArray());
            $targetDetails['purchase_orders'] = array_values($purchaseOrders->where('mr_order_entry_order_id', $targetDetailsItem->order_id)->toArray());
            $po = PurchaseOrder::query()->where('po_id', $targetDetailsItem->po_id)->select('clr_id')->first();
            $targetDetails['colors'] = array_values($colors->where('clr_id', $po->clr_id)->toArray());

            return array_merge($targetDetailsItem->toArray(), $targetDetails);
        });

        return [
            'floors' => $floors,
            'lines' => $lines,
            'target_details' => $targetDetails
        ];
    }

    public function updateAchievement($request, $id): \Illuminate\Http\JsonResponse
    {
        $validate = Validator::make($request->all(), [
            'achieve_qty' => 'required|integer'
        ], [
            'achieve_qty.required' => 'The achieve quantity field is required.',
            'achieve_qty.integer' => 'The achieve quantity must be integer.',
        ]);

        if ($validate->fails()) {
            $response = response()->json([
                'success' => false,
                'message' => 'Invalid data send',
                'errors' => $validate->errors()->messages(),
            ], 422);
        } else {
            DB::transaction(function () use ($request, $id) {

                DailyLineTarget::query()
                    ->where('id', $id)
                    ->update([
                        'achieve_qty' => $request->achieve_qty,
                    ]);

                DailyLineAchivementHistory::query()->create([
                    "pt_daily_line_target_id" => $id,
                    "achievement_qty" => $request->achieve_qty,
                    "created_time" => now(),
                    "created_by" => auth()->id(),
                ]);

            });

            $response = response()->json([
                'success' => true,
                'message' => 'Achievement added successful',
                'data' => [],
            ], 200);

        }

        return $response;
    }

    public function dailyLineTargetHistory($id)
    {
        return DailyLineAchivementHistory::query()
            ->with('dailyLineTarget', 'createdBy')
            ->where('pt_daily_line_target_id', $id)
            ->orderByDesc('id')
            ->get();

    }
}
