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
}
