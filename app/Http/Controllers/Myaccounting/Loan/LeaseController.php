<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Finance\LeaseService;
use App\Services\Finance\FinanceService;
use App\Http\Requests\Finance\FDRFormRequest;
use App\Http\Requests\Finance\LeaseFormRequest;
use App\Models\PmsModels\Accounts\LoanInterestProvision;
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
            // DB::beginTransaction();
            // try {
            //     $provisions = LoanInterestProvision::with('subject')->where('subject_id',17)->get();
            //     $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));//1=BDT
            //     $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            //     foreach ($provisions as $key => $value) {
            //         $subject = $value->subject;
            //         $creator = User::with('employee')->find($subject->created_by);
            //         $cost_center = $this->financeService->cost_center_by_unit_dept($subject->unit_id,$creator->employee['as_department_id']);
            //         if($value->source == 3)//3=FDR
            //         {
            //             $json_data = (object)[
            //                 'source_point' => 'LEASE PROVISION INTEREST',
            //                 'show_json_data' => 1,
            //                 'details' => [
            //                     ['key'=> 'ERP CODE','value'=> $subject->code],
            //                     ['key'=> 'REFERENCE CODE','value'=> $subject->reference_code],
            //                     ['key'=> 'LEASE AMOUNT','value'=> $subject->amount],
            //                     ['key'=> 'INTEREST AMOUNT','value'=> $value->interest_amount],
            //                     ['key'=> 'INTEREST RATE','value'=> $subject->interest_rate.'%'],
            //                     ['key'=> 'DAYS','value'=> $value->days],
            //                     ['key'=> 'FROM DATE','value'=> date('d-M-Y',strtotime($value->form_date))],
            //                     ['key'=> 'TO DATE','value'=> date('d-M-Y',strtotime($value->to_date))],
            //                     ['key'=> 'CURRENCY','value'=> 'BDT'],
            //                 ],
            //                 'subject_id' => $subject->id,
            //                 'subject_type' => 'provision_interest'
            //             ];

            //         }

            //         $item_data = [];
            //         array_push($item_data, [
            //             'cost_centre_id' => $cost_center ? $cost_center->id : null,
            //             'chart_of_account_id' => $value->debit_acc,
            //             'debit' => $value->interest_amount,
            //             'credit' => 0,
            //             'narration' => "",
            //             'type' => 'provision_interest',
            //             'source' => $value->id,
            //         ]);
            //         array_push($item_data, [
            //             'cost_centre_id' => $cost_center ? $cost_center->id : null,
            //             'chart_of_account_id' => $value->credit_acc,
            //             'debit' => 0,
            //             'credit' => $value->interest_amount,
            //             'narration' => "",
            //             'type' => 'provision_interest',
            //             'source' => $value->id
            //         ]);
            //         $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'PROVISION INTEREST', $item_data, $exchangeRateId, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);

            //         if($journal['success'] == true)
            //         {
            //             LoanInterestProvision::find($value->id)->update(['status'=>1]);
            //         }
            //     }
            // DB::commit();
            // } catch (\Throwable $th) {
            //     DB::rollback();
            // }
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
