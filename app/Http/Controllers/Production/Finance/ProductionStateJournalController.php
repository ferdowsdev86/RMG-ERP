<?php

namespace App\Http\Controllers\Production\Finance;

use Illuminate\Http\Request;
use App\Models\Merch\Operation;
use App\Models\Merch\PoSizeQty;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Finance\FinanceService;
use App\Models\ProductionTracking\Sewing\DailyProduction;
use App\Services\Production\ProductionStateFinancialService;
use App\Http\Requests\Production\Finance\ProductionStateJournalFormRequest;
use App\Http\Requests\Production\Finance\GatherProductionFinancialDataFormRequest;
use App\Http\Requests\Production\Finance\GenerateJournalForProductionStateFormRequest;

class ProductionStateJournalController extends Controller
{
    public $productionStateService;
    public $financeService;

    public function __construct(ProductionStateFinancialService $productionStateService, FinanceService $financeService)
    {
        $this->productionStateService = $productionStateService;
        $this->financeService = $financeService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $data = [
            'units' => collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5,9,16])->sortByDesc('hr_unit_name')->values(),
            'operation_types' => Operation::query()->select('opr_id', 'opr_name')->get(),
            'current_date' => now()->format('Y-m-d')
        ];
        //return view('production_tracking.daily-production.index', compact('data'));
        return view('production.finance.index', compact('data'));
    }

    public function gatherProductionFinancialData(ProductionStateJournalFormRequest $request)
    {
        $postedData = $request->validated();

        $statusCode = 200;
        // try {
            return $response = $this->productionStateService->gatherFinancialData($postedData);
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }

            return response()->json($response, $statusCode);
        // } catch (\Exception $exception) {

        //     return response([
        //         "type" => "error",
        //         "message" => "Something went worng while gethering production financial data. Please try later. Thank you."
        //     ], 500);
        // }
    }

    public function generateJournal(GenerateJournalForProductionStateFormRequest $request)
    {
        $postedData = $request->validated();

        // dd($postedData);
        $statusCode = 200;
        // try {
            return $response = $this->productionStateService->generateJournal($postedData, $this->financeService);
            if (isset($response['type']) && $response['type'] == 'error') {
                $statusCode = 400;
            }

            return response()->json($response, $statusCode);
        // } catch (\Exception $exception) {

        //     return response([
        //         "type" => "error",
        //         "message" => "Something went worng while generating journal. Please try later. Thank you."
        //     ], 500);
        // }
    }
   
}
