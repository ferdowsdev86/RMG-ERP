<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\Finance\LTLService;
use App\Models\PmsModels\Accounts\LTL;
use App\Http\Requests\Finance\FDRFormRequest;
use App\Http\Requests\Finance\LTLFormRequest;
use App\Models\PmsModels\Accounts\LTLInstallment;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class LTLController extends Controller
{
    protected $ltlService;

    public function __construct(LTLService $ltlService)
    {
        $this->ltlService = $ltlService;
    }

    public function index()
    {
        // if(auth()->user()->canany(['FDR']))
        // {
            $title = "Long Term Loan";
            $data = $this->ltlService->index();

            return view('accounting.backend.pages.loans.ltl.index', compact('title', 'data'));
        // }else{
        //     return $this->backWithError('Unauthorized');
        // }
    }

    public function dataTable(Request $request)
    {
        return new QueryBuilderBaseDataTableCollection($this->ltlService->dataTable($request));
    }

    public function store(LTLFormRequest $request)
    {
        // if(auth()->user()->canany(['FDR Add']))
        // {
            return response()->json($this->ltlService->store($request));
        // }
    }

    public function show(LTL $ltl)
    {
        $ltl->load('installments');

        return response()->json($ltl);   
    }

    public function update(LTL $ltl, Request $request)
    {
        try {
            DB::beginTransaction();

            foreach($request->all() as $item) {
                $installment = LTLInstallment::find($item['id']);
                $installment->installment_date = $item['installment_date'];
                $installment->interest = $item['interest'];
                $installment->principal = $item['principal'];
                $installment->outstanding = $item['outstanding'];

                if ($installment->isDirty()) {
                    $installment->is_edited = true;
                    $installment->updated_at = Carbon::now();
                    $installment->updated_by = auth()->user()->id;
                    // dump('i am dirty: ' . $item['id']);
                    $installment->save();
                }

                if ($installment->wasChanged('interest')) {
                    Log::info("interest changed " . $installment->wasChanged('interest'));
                    $installment->is_interest_edited = true;
                }

                if ($installment->wasChanged('installment_date')) {
                    Log::info("date changed " . $installment->wasChanged('interest'));
                    $installment->is_date_edited = true;
                }

                if ($installment->isDirty()) {
                    Log::info("dirty true");
                    $installment->save();
                }
            }

            $ltl->updated_at = Carbon::now();
            $ltl->updated_by = auth()->user()->id;
            $ltl->save();
            // DB::rollBack();
            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Update operation successful!']);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => 'Update operation failed!']);
        }
    }
}
