<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Finance\LeaseService;
use App\Services\Finance\FinanceService;
use App\Http\Requests\Finance\LeaseFormRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class LeaseController extends Controller
{
    protected $leaseService;
    private $financeService;
    public function __construct(LeaseService $leaseService,FinanceService $financeService)
    {
        $this->leaseService = $leaseService;
        $this->financeService = $financeService;
    }

    public function index()
    {
        if(auth()->user()->canany(['Lease']))
        {
            $title = "Lease";
            $data = $this->leaseService->index();
            return view('accounting.backend.pages.loans.lease.index',compact('title','data'));
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->leaseService->dataTable($request));
    }

    public function store(LeaseFormRequest $request)
    {
        if(auth()->user()->canany(['Lease Add']))
        {
            return response()->json($this->leaseService->store($request));
        }
    }

    public function update(LeaseFormRequest $request,int $id)
    {
        if(auth()->user()->canany(['Lease Edit']))
        {
            return response()->json($this->leaseService->update($request));
        }
    }

    public function payment_list()
    {
        if(auth()->user()->canany(['Lease Edit']))
        {
            return response()->json($this->leaseService->payment_list());
        }
    }

    public function payment_update(Request $request)
    {
        if(auth()->user()->canany(['Lease Edit']))
        {
            return response()->json($this->leaseService->payment_update($request));
        }
    }


}
