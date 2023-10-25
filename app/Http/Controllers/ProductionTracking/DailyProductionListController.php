<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exports\DailyProduction\DailyProductionReportExcel;
use App\Exports\DailyProduction\DailyProductionTableExcel;
use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use App\Models\Merch\Buyer;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;
use App\Models\Merch\PoSizeQty;

use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Http\Request;
use Excel;

class DailyProductionListController extends Controller
{
    public $services;
    public $commonService;

    public function __construct(DailyProductionListService $dailyProductionListService, CommonService $commonService)
    {
        $this->services = $dailyProductionListService;
        $this->commonService = $commonService;
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        try {
            $data['operation_types'] = Operation::query()->select('opr_id', 'opr_name')->get();
            $data['units'] = collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->sortByDesc('hr_unit_name')->values();
           // return view('production_tracking.daily-production-list.index', compact('data'));
            return view('production.daily-production-list.index', compact('data'));
        } catch (\Exception $exception) {

            toastr()->error($exception->getMessage());
            return redirect()->back();
        }
    }

    public function getDailyProductionData()
    {
        try {
            return $this->services->getListData();

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDailyProductionReport(Request $request)
    {
        try {
            $dailyProductionReportData = $this->services->getDailyProductionReportData();

            $buyer = Buyer::pluck('b_shortname','b_id');

            if ($request->filled('export_excel')) {
                return Excel::download(
                    new DailyProductionReportExcel($dailyProductionReportData,$buyer),
                    'daily-production-report.xlsx'
                );
            } elseif ($request->filled('table_excel_export')) {
                return Excel::download(
                    new DailyProductionTableExcel($dailyProductionReportData),
                    'daily-production-table-report.xlsx'
                );
            }
            $dailyProductionReportContentView = view('production.report.daily-production-report-content', compact('dailyProductionReportData','buyer'))->render();
            
            return view('production.report.daily-production-list-report-master', compact('dailyProductionReportContentView'));
        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDailyProductionExcelExport(Request $request)
    {
        try {
            $dailyProductionExcelData = $this->services->getDailyProductionExcelData();
            $filterHeader = collect(json_decode(request()->filterHeader))->groupBy('text');
           //return view('production_tracking.report.daily-production-report', compact('dailyProductionExcelData', 'filterHeader'));

            if ($request->type == 'excel') {
                return Excel::download(
                    new DailyProductionTableExcel($dailyProductionExcelData, $filterHeader),
                    'daily-production-table-report.xlsx'
                );
            } elseif ($request->type == 'pdf') {
                $pdf = PDF::loadView('production_tracking.report.daily-production-report', compact('dailyProductionExcelData', 'filterHeader'));
                return $pdf->download('daily-production-table-report' . rand(111, 9999) . '.pdf');
            }

        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            DailyProduction::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => 'Production item delete successful.'
            ]);
        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
    }

    public function getDailyProductionSizeQty(Request $request)
    {
        try {
          $getSize = size_by_id();
          $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($request->po_id);

          $poSizeQty = collect($poSizeQty)->map(function ($q) use ($getSize) {
              $q->size_name =
                  $getSize[$q->mr_product_size_id]->mr_product_pallete_name ??
                  "";
              return $q;
          });

          $data['getSize'] = collect($getSize)->values();
          $data['poSizeKey'] = collect($poSizeQty)->keyBy("mr_product_size_id");
         
         
        } catch (\Exception $exception) {
            return response($exception->getMessage());
        }
        return response()->json($data);
    }

    public function defectIndex()
    {
        $data = [
            'units' => collect(unit_by_id())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereIn('hr_unit_id', [1,2,3])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->whereIn('opr_name', ['Sewing'])->select('opr_id', 'opr_name')->get(),
            'current_date' => date('Y-m-d', strtotime('-1 day')),
            'category' => ['hourly', 'daily'],
            'floors' => collect(floor_by_id())->pluck('hr_floor_name', 'hr_floor_id'),
        ];
        return view('production.defect.index', compact('data'));
    }
    public function defectReport(Request $request)
    {
        dd($request->all());
        try {
            $dailyProductionReport = DB::table('daily_productions as p')
                ->leftJoin('pt_sewing_daily_line_targets as pt','p.pt_daily_line_target_id', 'pt.id')
                ->leftJoin('hr_unit as u','p.prod_unit_id', 'u.hr_unit_id')
                ->leftJoin('hr_line as l','pt.hr_line_id', 'l.hr_line_id')
                ->leftJoin('hr_floor as f','pt.hr_floor_id', 'f.hr_floor_id')
                ->leftJoin('mr_operation as op','p.mr_operation_type_id', 'op.opr_id')
                ->leftJoin('mr_style as s','p.stl_id', 's.stl_id')
                ->leftJoin('mr_order_entry as oe','p.order_id', 'oe.order_id')
                ->leftJoin('mr_purchase_order as po','p.po_id', 'po.po_id')
                ->leftJoin('mr_material_color as mc','p.clr_id', 'mc.clr_id')
                ->leftJoin('mr_buyer as b','oe.mr_buyer_b_id', 'b.b_id')
                ->select('p.*','b.b_shortname','oe.mr_buyer_b_id','s.stl_no','oe.order_code','po.po_no','mc.clr_name','op.opr_name','po.po_ex_fty',DB::raw("CONCAT_WS('-',p.stl_id,p.order_id,p.po_id,p.clr_id,p.clr_qty) as group_key"))
                ->when($request->unit_id, function($q) use ($request){
                    $q->where('p.prod_unit_id',$request->unit_id);
                })
                ->when($request->production_date, function($q) use ($request){
                    $q->where('pt.production_date',$request->production_date);
                })
                ->when($request->floor_id, function($q) use ($request){
                    $q->where('pt.hr_floor_id',$request->floor_id);
                })
                ->when(count($request->po_ids) > 0, function($q) use ($request){
                    $q->whereIn('p.po_id',$request->po_ids);
                })
                ->when(count($request->stl_ids) > 0, function($q) use ($request){
                    $q->whereIn('p.stl_id',$request->stl_ids);
                })
                ->where('p.mr_operation_type_id',1)
                ->where('p.status','Out')
                ->groupBy('group_key');
            dd($dailyProductionReport);
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
