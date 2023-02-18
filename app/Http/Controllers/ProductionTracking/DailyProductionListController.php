<?php

namespace App\Http\Controllers\ProductionTracking;

use App\Exports\DailyProduction\DailyProductionReportExcel;
use App\Http\Controllers\Controller;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Common\CommonService;
use App\Services\ProductionTracking\DailyProductionListService;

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
            return view('production_tracking.daily-production-list.index');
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
            }
            $dailyProductionReportContentView = view('production_tracking.report.daily-production-report-content', compact('dailyProductionReportData'))->render();
            return view('production_tracking.report.daily-production-list-report-master', compact('dailyProductionReportContentView'));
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
