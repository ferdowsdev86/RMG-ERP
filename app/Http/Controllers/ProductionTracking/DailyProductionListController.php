<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exports\DailyProduction\DailyProductionReportExcel;
use App\Exports\DailyProduction\DailyProductionTableExcel;
use App\Http\Controllers\Controller;
use App\Models\Merch\Operation;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;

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
            return view('production_tracking.daily-production-list.index', compact('data'));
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

            if ($request->filled('export_excel')) {
                return Excel::download(
                    new DailyProductionReportExcel($dailyProductionReportData),
                    'daily-production-report.xlsx'
                );
            } elseif ($request->filled('table_excel_export')) {
                return Excel::download(
                    new DailyProductionTableExcel($dailyProductionReportData),
                    'daily-production-table-report.xlsx'
                );
            }
            $dailyProductionReportContentView = view('production_tracking.report.daily-production-report-content', compact('dailyProductionReportData'))->render();
            return view('production_tracking.report.daily-production-list-report-master', compact('dailyProductionReportContentView'));
        } catch (\Exception $exception) {

            return response($exception->getMessage());
        }
    }

    public function getDailyProductionExcelExport(Request $request)
    {
        try {
            $dailyProductionExcelData = $this->services->getDailyProductionExcelData();
            $filterHeader = collect(json_decode(request()->filterHeader))->groupBy('text');
//            return view('production_tracking.report.daily-production-report', compact('dailyProductionExcelData', 'filterHeader'));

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
}
