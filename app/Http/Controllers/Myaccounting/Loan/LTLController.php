<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\Exceptions\UserDisplayableException;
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
use App\Models\PmsModels\Accounts\LTLMonthlyInterest;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Illuminate\Http\Resources\Json\JsonResource;

class LTLController extends Controller
{
    protected $ltlService;

    public function __construct(LTLService $ltlService)
    {
        $this->ltlService = $ltlService;
    }

    public function index()
    {
        if(auth()->user()->canany(['LTL'])) {
            $title = "Long Term Loan";
            $data = $this->ltlService->index();

            return view('accounting.backend.pages.loans.ltl.index', compact('title', 'data'));
        } else {
            return $this->backWithError('Unauthorized');
        }
    }

    public function dataTable(Request $request)
    {
        if(auth()->user()->canany(['LTL View'])) {
            return new QueryBuilderBaseDataTableCollection($this->ltlService->dataTable($request));
        }

        return response()->json(['message' => 'You don\'t have permission to view Long Term Loan', 'status' => 'error'], 401);
    }

    public function store(LTLFormRequest $request)
    {
        if(auth()->user()->canany(['LTL Add']))
        {
            return response()->json($this->ltlService->store($request));
        }

        return response()->json(['message' => 'You don\'t have permission to create Long Term Loan', 'status' => 'error'], 401);
    }

    public function show(LTL $ltl)
    {
        if(auth()->user()->canany(['LTL View'])) {
            $ltl->load('installments');

            return response()->json($ltl);
        }

        return response()->json(['message' => 'You don\'t have permission to view Long Term Loan', 'status' => 'error'], 401);
    }

    public function update(LTL $ltl, Request $request)
    {
        if(!auth()->user()->canany(['LTL Edit'])) {
            return response()->json(['message' => 'You don\'t have permission to update Long Term Loan', 'status' => 'error'], 401);
        }

        try {
            DB::beginTransaction();

            foreach($request->all() as $item) {
                $installment = LTLInstallment::find($item['id']);
                $installment->installment_date = $item['installment_date'];
                $installment->interest = $item['interest'];
                $installment->interest_rate = $item['interest_rate'];
                $installment->principal = $item['principal'];
                $installment->outstanding = $item['outstanding'];

                if ($installment->isDirty()) {
                    $installment->is_edited = true;
                    $installment->updated_at = Carbon::now();
                    $installment->updated_by = auth()->user()->id;
                    
                    $installment->save();
                }

                if ($installment->wasChanged('interest')) {
                    $installment->is_interest_edited = true;
                }

                if ($installment->wasChanged('installment_date')) {
                    $installment->is_date_edited = true;
                }

                if ($installment->isDirty()) {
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

    public function activate(LTL $ltl) 
    {
        if(!auth()->user()->canany(['LTL Active'])) {
            return response()->json(['message' => 'You don\'t have permission to activate and create journal for Long Term Loan', 'status' => 'error'], 401);
        }

        DB::beginTransaction();

        try {
            if (!is_null($ltl->journal_master_id)) {
                throw new UserDisplayableException("The long term loan $ltl->code has already been updated.");
            }
            
            // create journal for Long Term Loan
            $journalEntry = $this->ltlService->createLoanJournal($ltl);

            if ($journalEntry['success'] == false) {
                throw new UserDisplayableException('Journal can not be recorded.');
            }

            // if ($journalEntry['success'] == true) {
            $ltl->journal_master_id = $journalEntry['entry']->id;

            $ltl->save();

            DB::commit();

            return response()->json(['message' => "The long term loan '".$ltl->code."' has been activated.", "status" => 'success'], 200);
            // }
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function getProcessPayment()
    {
        if(!auth()->user()->canany(['LTL Payment']))
        {
            return response()->json(['message' => 'You don\'t have permission to process payment for Long Term Loan', 'status' => 'error'], 401);
        }

        $attributes = [];
        // $data['loan_types'] = [];
        // collect(LoanType::$type)->map(function ($t, $k) use (&$data) {
        //     array_push($data['loan_types'], ['name' => $t, 'value' => $k]);
        // });

        $title = "Process Payment";
        $attributes['ltls'] = DB::table('pms.ltl')->select('id as value', 'code as label')->get()->toArray();


        return view('accounting.backend.pages.loans.ltl.process-payment', compact('title', 'attributes'));
    }

    public function getQuarterlyInterests(Request $request)
    {
        if (!$request->has('loan')) {
            throw new UserDisplayableException('Long term loan information required.');
        }

        $ltl = LTL::find($request->loan);

        $ltl->load('installments', 'monthlyInterests', 'monthlyPrincipals');
        // $ltl->load('installments');

        return new JsonResource($ltl);
    }

    public function quarterlyInterestPayment(Request $request)
    {
        DB::beginTransaction();

        try {
            if (!$request->has('installment') || strlen($request->installment) == 0) {
                throw new UserDisplayableException('You need to request with specific quarterly installment.');
            }
    
            if (!$request->has('amount') || strlen($request->amount) == 0) {
                throw new UserDisplayableException('You need to request with specific quarterly installment.');
            }
    
            $installment = LTLInstallment::find($request->installment);
            $installment->load('ltl');
    
            $journalEntry = $this->ltlService->processQuarterlyInterestPayment($installment, $request->amount);
    
            if ($journalEntry['success'] == false) {
                throw new UserDisplayableException('Journal can not be recorded.');
            }
    
            $installment->interest_journal_master_id = $journalEntry['entry']->id;
    
            $installment->save();
    
            // DB::rollBack();
            // return response()->json(['message' => 'Interest installment payment successful!', 'type' => 'success', 'data' => $installment], 200);
            DB::commit();
    
            return response()->json(['message' => 'Interest installment payment successful!', 'type' => 'success', 'data' => $installment], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function earlySettle(Request $request, $id){
        $early_settlement_date = $request->early_settlement_date;
        $excise_duty = $request->excise_duty;
        // dd($request->all());
        DB::beginTransaction();
        try {
            // if (!$early_settlement_date) {
            //     throw new UserDisplayableException('Early Settlement Date is missing.');
            // }

            $ltl = LTL::findOrFail($id);

            if (!is_null($ltl->settlement_journal_master_id)) {
                throw new UserDisplayableException('This loan is already been settled');
            }

            if ($ltl->draws->count() == 0) {
                throw new UserDisplayableException('You can not settle this load as there is no draw amount.');
            }

            if (!$request->has('early_settlement_date') || !$request->early_settlement_date) {
                throw new UserDisplayableException('Settlement date required');
            }

            $loanDrawAmount = $ltl->principal;
            $paidInstallmentAmount = $ltl->installments->where('principal_journal_master_id', '!=', NULL)->sum('principal'); // already paid
            $paidInterestAmount = $ltl->installments->where('interest_journal_master_id', '!=', NULL)->sum('interest');

            $lastInterestProvision = LTLMonthlyInterest::whereLtlId($id)->whereNotNull('journal_master_id')->orderBy('id', 'desc')->first();
            $startDate = Carbon::parse($lastInterestProvision->porvision_date);
            $endDate = Carbon::parse($request->early_settlement_date);

            $outstanding_payable = $ltl->installments->whereNotNull('interest_journal_master_id')->min('outstanding');

            //find difference 
            $dateDifferent = $startDate->diffInDays($endDate);
            //calculation of interest payable
            $interest_payable = $lastInterestProvision->amount / $lastInterestProvision->number_of_days * $dateDifferent;
            //$interest_payable = ($outstanding_payable * ($ltl->interest_rate/100)) / 360 * $dateDifferent;

            $last_instalment_date = Carbon::parse($ltl->installments->where('interest_journal_master_id', '!=', NULL)->max('installment_date'))->addDay()->format('Y-m-d');
            // dd($last_instalment_date);
            $interest_provision = LTLMonthlyInterest::whereLtlId($id)->where('journal_master_id', '!=', NULL)->whereBetween('porvision_date', [$last_instalment_date, $early_settlement_date])->sum('amount');
            // dd($interest_provision);


            $data['interest_payable'] = $interest_payable;
            $data['outstanding_payable'] = $outstanding_payable;
            $data['excise_duty'] = $excise_duty;
            $data['payment_amount'] = $excise_duty + $outstanding_payable + $interest_payable + $interest_provision;
            $data['settlement_date'] = $early_settlement_date;
            $data['interest_provision'] = $interest_provision;//$paidInterestAmount;

            $journalEntry = $this->ltlService->processEarlySettle($ltl, $data);
            //dd($journalEntry);

            $ltl->sattlement_date = $early_settlement_date;
            $ltl->settlement_journal_master_id = $journalEntry['entry']->id;
            $ltl->save();

            DB::commit();

            return response()->json(['message' => 'Early settlement is successful!', 'type' => 'success', 'status' => 200, 'data' => $ltl], 200);
            
            // // calculate interest till endDate
            // $actual_interest_amount = $loanDrawAmount * ($ltl->interest_rate/100) *  $ltl->loan_period;
            //$actual_interest_amount = $ltl->loan_period;
            //$dateDifferent;
            // substract the paidInterestAmount
            //$interest_payable = number_format($actual_interest_amount - $paidInterestAmount, 2);
            //$drawPayable = $loanDrawAmount - $paidInstallmentAmount;
            
            //return $data;

            

            // $remainingPrincipalAmount = $loanDrawAmount - $paidInstallmentAmount;

            // $journalEntry = $this->ltlService->processEarlySettle($loan_info, $balance);

            // $payments = LTLInstallment::where('ltl_id', $id)
            //     ->select(
            //         DB::raw('sum(CASE WHEN interest_journal_master_id THEN interest ELSE 0 END) as interest_paid'), 
            //         DB::raw('sum(CASE WHEN principal_journal_master_id THEN principal ELSE 0 END) as principal_paid')
            //     )
            //     ->first();

            // $loan_info = LTL::find($id);
            // $total_draws = $loan_info->interest_amount + $loan_info->draw_amount;
            // $total_paid = $payments->interest_paid + $payments->principal_paid;
            // $balance = $total_draws - $total_paid;
            
            // $journalEntry = $this->ltlService->processEarlySettle($loan_info, $balance);

            // return $loan_info;
        } catch (Exception $exception) {
            DB::rollBack();
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    public function quarterlyPrincipalPayment(Request $request)
    {
        DB::beginTransaction();

        try {
            if (!$request->has('installment') || strlen($request->installment) == 0) {
                throw new UserDisplayableException('You need to request with specific quarterly installment.');
            }

            if (!$request->has('amount') || strlen($request->installment) == 0) {
                throw new UserDisplayableException('You need to request with specific quarterly installment.');
            }

            $installment = LTLInstallment::find($request->installment);
            $installment->load('ltl');

            $journalEntry = $this->ltlService->processQuarterlyPrincipalPayment($installment, $request->amount);

            if ($journalEntry['success'] == false) {
                throw new UserDisplayableException('Journal can not be recorded.');
            }

            $installment->principal_journal_master_id = $journalEntry['entry']->id;

            $installment->save();

            // DB::rollBack();
            // return response()->json(['message' => 'Principal installment payment successful!', 'type' => 'success', 'data' => $installment], 200);
            DB::commit();

            return response()->json(['message' => 'Principal installment payment successful!', 'type' => 'success', 'data' => $installment], 200);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    // Draw amount functionalities
    public function draws(LTL $ltl)
    {
        if(!auth()->user()->canany(['LTL Draw'])) {
            return response()->json(['message' => 'You don\'t have permission to draw and create journal for Long Term Loan', 'status' => 'error'], 401);
        }

        $ltl->load('draws');

        return new JsonResource($ltl);
    }

    public function createDraw(Request $request, LTL $ltl)
    {
        if(!auth()->user()->canany(['LTL Draw'])) {
            return response()->json(['message' => 'You don\'t have permission to draw and create journal for Long Term Loan', 'status' => 'error'], 401);
        }

        // create journal
        DB::beginTransaction();

        try {
            $lastDrawableDate = Carbon::parse($ltl->start_date)->addDays($ltl->grace_period * 360);
            
            if ($lastDrawableDate->lt(Carbon::now())) {  // if last drawable date is less than current date
                throw new UserDisplayableException('You can not be able to draw amount a the last drawable date is: ' . $lastDrawableDate->format('Y-m-d'));
            }

            $draw = $ltl->draws()->create([
                'draw_date' => $request['draw_date'],
                'draw_amount' => $request['draw_amount'],
            ]);

            if ((float)$ltl->principal < (float)$ltl->draw_amount) {
                throw new UserDisplayableException('You can not be able to draw greater amount than sanction amount.');
            }

            // if (!is_null($ltl->journal_master_id)) {
            //     throw new UserDisplayableException("The long term loan $ltl->code has already been updated.");
            // }
            
            // create journal for Long Term Loan
            // $journalEntry = $this->ltlService->createLoanJournal($ltl);
            $journalEntry = $this->ltlService->createDrawJournal($ltl, $draw);

            if ($journalEntry['success'] == false) {
                throw new UserDisplayableException('Journal can not be recorded.');
            }

            // if ($journalEntry['success'] == true) {
            $draw->journal_master_id = $journalEntry['entry']->id;

            $draw->save();

            DB::commit();

            // return response()->json(['message' => "The long term loan '".$ltl->code."' has been activated.", "status" => 'success'], 200);
            return new JsonResource($draw);
            // }
        } catch (Exception $ex) {
            DB::rollBack();

            return response()->json(['message' => $ex->getMessage(), 'status' => 'error'], 400);
        }

    }
}
