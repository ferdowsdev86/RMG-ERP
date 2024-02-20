<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Finance\FDRService;
use App\Http\Requests\Finance\FDRFormRequest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class FDRController extends Controller
{
    protected $fdrService;
    public function __construct(FDRService $fdrService)
    {
        $this->fdrService = $fdrService;
    }

    public function index()
    {
        if(auth()->user()->canany(['FDR']))
        {
            $title = "FDR";
            $data = $this->fdrService->index();
            return view('accounting.backend.pages.loans.fdr.index',compact('title','data'));
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->fdrService->dataTable($request));
    }

    public function store(FDRFormRequest $request)
    {
        if(auth()->user()->canany(['FDR Add']))
        {
            return response()->json($this->fdrService->store($request));
        }
    }

    public function fdrRenew(Request $request)
    {
        if(auth()->user()->canany(['FDR Edit']))
        {
            return response()->json($this->fdrService->fdr_renew($request));
        }
    }
    public function fdrEncash(Request $request)
    {
        if(auth()->user()->canany(['FDR Edit']))
        {
            return response()->json($this->fdrService->fdr_encash($request));
        }
    }
}
