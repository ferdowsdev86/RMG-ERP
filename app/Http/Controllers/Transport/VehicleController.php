<?php

namespace App\Http\Controllers\Transport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Transport\TransportVehicleService;
use App\Services\Transport\TransportSupplierService;
use App\Http\Requests\Transport\TransportVehicleRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class VehicleController extends Controller
{
    protected $transportVehicleService;
    protected $transportSupplierService;

    public function __construct(TransportVehicleService $transportVehicleService, TransportSupplierService $transportSupplierService)
    {
        $this->transportVehicleService = $transportVehicleService;
        $this->transportSupplierService = $transportSupplierService;
    }

    public function index()
    {
        if (auth()->user()->canany(['Transport Vehicle'])) {
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
            $data['suppliers'] = $this->transportSupplierService->supplier_list();
            return view('transport.vehicle.index',compact('data'));
        }else{
            return redirect('/')->with('Unautorized Access');
        }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->transportVehicleService->dataTable($request));
    }

    public function store(TransportVehicleRequest $request)
    {
        return response()->json($this->transportVehicleService->store($request));
    }
}
