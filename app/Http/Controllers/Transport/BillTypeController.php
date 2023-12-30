<?php

namespace App\Http\Controllers\Transport;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Transport\TransportBillTypeRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Services\Transport\TransportBillTypeService;

class BillTypeController extends Controller
{
    protected $transportBillTypeService;

    public function __construct(TransportBillTypeService $transportBillTypeService)
    {
        $this->transportBillTypeService = $transportBillTypeService;
    }

    public function index()
    {
        if (auth()->user()->canany(['Transport Bill Type'])) {
            $getAllGroupAndLedgers = getAllGroupAndLedgers();
            $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
            return view('transport.bill-type.index',compact('data'));
        }else{
            return redirect('/')->with('Unautorized Access');
        }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->transportBillTypeService->dataTable($request));
    }

    public function store(TransportBillTypeRequest $request)
    {
        return response()->json($this->transportBillTypeService->store($request));
    }
}
