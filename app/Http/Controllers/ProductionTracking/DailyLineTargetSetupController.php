<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductionTracking\DailyLineTargetSetupRequest;
use App\Http\Requests\ProductionTracking\DailyProductionRequest;
use App\Models\Hr\Floor;
use App\Models\Hr\Line;
use App\Models\Hr\Unit;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\Operation;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PoSizeQty;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\Style;
use App\Models\ProductionTracking\Sewing\DailyLineTarget;
use App\Models\ProductionTracking\Sewing\DailyLineTargetDetails;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyLineTargetSetupService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class DailyLineTargetSetupController extends Controller
{
    public $services;
    public $commonService;

    public function __construct(DailyLineTargetSetupService $dailyLineTargetSetupService, CommonService $commonService)
    {
        $this->services = $dailyLineTargetSetupService;
        $this->commonService = $commonService;
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        try {
            $data = [
                'hr_units' => Unit::query()->whereIn('hr_unit_id', explode(",", auth()->user()->unit_permissions))->select('hr_unit_id', 'hr_unit_short_name')->orderBy('hr_unit_name', 'desc')->whereNotIn('hr_unit_id', [4,5,9,16])->get(),
                'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
                'operationtypes' => Operation::pluck('opr_name','opr_id'),
                'daily_line_targets' => [],
                'attributes' => [
                    'current_date' => now()->format('Y-m-d')
                ]
            ];
          
          //  return view('production_tracking.daily-line-target-setup.index', compact('data'));
           return view('production.daily-line-target-setup.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function dailyLineTargetSetupList()
    {
        try {
            return $this->services->getListData();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Builder|Collection|Response
     */
    public function floors(Request $request)
    {
        try {
            return Floor::query()
                ->where('hr_floor_unit_id', $request->unit_id)
                ->select('hr_floor_id', 'hr_floor_name')
                ->get();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDateWiseFloors(Request $request)
    {
        try {
           
           $operation = (int) $request->operation;
           $floorFiltter = DB::table('pt_sewing_daily_line_targets')
            ->where('hr_unit_id', $request->unit_id)
            ->where('production_date', $request->production_date)
            ->where('opr_id', $operation)
            ->pluck('hr_floor_id')
            ->unique()
            ->filter()
            ->all();

           return Floor::query()
            ->where('hr_floor_unit_id', $request->unit_id)
            ->whereIn('hr_floor_id', $floorFiltter)
            ->select('hr_floor_id', 'hr_floor_name')
            ->get();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

  

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Builder|Collection|Response
     */
    public function floorLines(Request $request)
    {
        try {
            return Line::query()
                ->where('hr_line_floor_id', $request->floor_id)
                ->select('hr_line_id', 'hr_line_name')
                ->get();

        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }

    }



    public function getPoQtyColorWise(Request $request)
    {
        try {
            $po = PurchaseOrder::query()
                ->where('po_id', $request->po_id)
                ->where('clr_id', $request->clr_id)
                ->select('clr_id', 'po_qty')
                ->first();

            $operation = Operation::query()->where('opr_id', $request->mr_operation_type_id)->first();

            $totalProdQty = DailyProduction::where([
                'hr_unit_id' => $request->unit_id,
                'stl_id' => $request->stl_id,
                'order_id' => $request->order_id,
                'po_id' => $request->po_id,
                'clr_id' => $request->clr_id,
                'mr_operation_type_id' => $request->mr_operation_type_id,
                'status' => $request->status,
                'washing_status' => $operation->opr_name == 'Wash' ? $request->washing_status : null,
            ])->sum('prod_qty') ?? 0;

            return [
                'clr_qty' => $po ? (int)$po->po_qty : 0,
                'totalProdQty' => (int)$totalProdQty,
            ];

        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     */
    public function store(DailyLineTargetSetupRequest $request)
    {
        try {
            return $this->services->store($request);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function storeStyle(DailyProductionRequest $request)
    {
        try {
            return $this->services->storeStyleInfo($request);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     */
    public function show($id)
    {
        try {
            return $this->services->dailyLineTargetDependencyData($id);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     */
    public function update(DailyLineTargetSetupRequest $request, $id)
    {
        try {

            return $this->services->update($request, $id);

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     */
    public function destroy($id)
    {
        try {
            $dailyLinetarget = DailyLineTarget::query()->find($id);
            if ($dailyLinetarget) {
                $dailyLinetarget->dailyProductions()->delete();
                $dailyLinetarget->delete();
                return \response()->json([
                    'success' => true,
                    'message' => 'Daily Line target setup delete successful.'
                ]);
            } else {
                return \response()->json([
                    'success' => true,
                    'message' => 'Daily Line target not found.'
                ]);
            }

        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

    public function getStyles($id)
    {
        try {

            $poWiseStyleIds = MrOrderEntry::query()->where('unit_id', $id)->select('order_id', 'mr_style_stl_id')
                ->whereHas('purchaseOrder', function ($po) {
                    $po->where('po_ex_fty', '>=', now()->format('Y-m-d'));
                })->get()->pluck('mr_style_stl_id');
            return Style::query()->whereIn('stl_id', $poWiseStyleIds)->select('stl_id', 'stl_no')->orderBy('stl_id', 'desc')->get();
        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }

    }

    public function styleWiseColorInfo(Request $request, $id)
    {
        try {

            $mrOrderEntry = MrOrderEntry::query()->where('unit_id', $id);
            if ($request->filled('stl_id')) {
                $mrOrderEntry = $mrOrderEntry->where('mr_style_stl_id', (string)$request->stl_id);
            }
            if ($request->filled('from_date') && $request->filled('to_date')) {
                $mrOrderEntry = $mrOrderEntry->whereHas('purchaseOrder', function ($po) {
                    $po->whereBetween('po_ex_fty', [request('from_date'), request('to_date')]);
                });
            } else {
                $mrOrderEntry = $mrOrderEntry->whereHas('purchaseOrder', function ($po) {
                    $po->where('po_ex_fty', '>=', now()->format('Y-m-d'));
                });
            }

            return $mrOrderEntry->with('style:stl_id,stl_no', 'purchaseOrder:po_id,po_no,po_qty,clr_id,mr_order_entry_order_id', 'purchaseOrder.materialColor:clr_id,clr_name')
                ->select('order_id', 'order_code', 'mr_style_stl_id')
                ->get();

        } catch (\Exception $exception) {
            return \response([
                'success' => false,
                'message' => $exception->getMessage()
            ]);
        }
    }

}
