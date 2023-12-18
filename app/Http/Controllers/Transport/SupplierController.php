<?php

namespace App\Http\Controllers\Transport;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Transport\TransportSupplierService;
use App\Http\Requests\Transport\TransportSupplierRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SupplierController extends Controller
{
    protected $transportSupplierService;

    public function __construct(TransportSupplierService $transportSupplierService)
    {
        $this->transportSupplierService = $transportSupplierService;
    }

    public function index()
    {
        if (auth()->user()->canany(['Transport Supplier'])) {
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
            return view('transport.supplier.index',compact('data'));
        }else{
            return redirect('/')->with('Unautorized Access');
        }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->transportSupplierService->dataTable($request));
    }

    public function store(TransportSupplierRequest $request)
    {
        return response()->json($this->transportSupplierService->store($request));
    }
}
