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
            $installment_no = $ex_find = $ex_id = 0;
            foreach($request->all() as $item) {
                $installment = LTLInstallment::find($item['id']);
                if($installment->installment_date != $item['installment_date'] && !$ex_find){
                    $installment_no = $installment->installment_no - 1;
                    $ex_find = 1;
                }
                if($installment->interest_rate != $item['interest_rate'] && !$ex_find){
                    $installment_no = $installment->installment_no - 1;
                    $ex_find = 1;
                }
                if($installment->interest != $item['interest'] && !$ex_find){
                    $installment_no = $installment->installment_no - 1;
                    $ex_find = 1;
                }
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

            $first = LTLInstallment::where('installment_no', $installment_no)->where('ltl_id', $ltl->id)->first();
            $installments = LTLInstallment::where('installment_no', '>', $installment_no)->where('ltl_id', $ltl->id)->get();
            $data['ltl'] = [
                'start_date' => $first->installment_date,
                'id' => $first->ltl_id,
                'interest_rate' => $installments[0]['interest_rate'],
                'interest' => $installments[0]['interest'],
                'installment_no' => $installment_no,
                'payment_frequency' => $ltl->payment_frequency,
                'installment_id' => $installments[0]['id']
            ];

            $rsp = $this->updateMonthlyInterestProvisions($data);
            // DB::rollBack();
            DB::commit();

            return response()->json(['status' => 'success', 'message' => 'Update operation successful!', 'data' => $rsp]);
        } catch (Exception $exception) {
            DB::rollBack();

            return response()->json(['status' => 'error', 'message' => 'Update operation failed!']);
        }
    }

    public function updateMonthlyInterestProvisions($data){
        $ltl = (object) $data['ltl'];
        DB::table("pms.ltl_interest_provisions")->where('ltl_installment_id', '>=', $ltl->installment_id)->delete();
        
        $quarterlyInstallments = DB::table("pms.ltl_installments")->where('ltl_id', $ltl->id)->where('id', '>=', $ltl->installment_id)->get();
        
        $insterestProvisions = [];
        
        $startDate = $ltl->start_date;
        $startDate = date('Y-m-d', strtotime($ltl->start_date.' +1 day'));
        $ltlId = $ltl->id;
        
        $max_provision_no = DB::table("pms.ltl_interest_provisions")->where('ltl_id', $ltlId)->max('provision_no');
        $provisionNo = $max_provision_no + 1;
        
        //return $quarterlyInstallments;
        $quarterlyInstallments->map(function($installment) use ($ltl, &$insterestProvisions, &$startDate, &$provisionNo, $ltlId) {
            $_startDate = $startDate;
            
            $dates = [];
            do {                
                $monthEnd = Carbon::parse($_startDate)->endOfMonth()->gte(Carbon::parse($installment->installment_date)) 
                                 ? Carbon::parse($installment->installment_date) 
                                 : Carbon::parse($_startDate)->endOfMonth();

                $date1 = new \DateTime(date('Y-m-d',strtotime($_startDate)));
                $date2 = new \DateTime(date('Y-m-d',strtotime($monthEnd.' +1 day')));
                $days  = $date2->diff($date1)->format('%a');

                $payment_frequency = ($ltl->payment_frequency == 'monthly' ? 30 : ($ltl->payment_frequency == 'quarterly' ? 90 : 0));

                $perDayInterest = (float)$installment->interest / $payment_frequency;
                $insterestProvisions[] = [
                    'ltl_id' => $ltlId,
                    'provision_no' => $provisionNo,
                    'ltl_installment_id' => $installment->id,
                    'porvision_date' => $monthEnd->format('Y-m-d'),
                    'number_of_days' => $days,
                    'interest_rate' => $ltl->interest_rate,
                    'amount' => $days * $perDayInterest,
                    'journal_master_id' => NULL
                ];

                $dates[] = $monthEnd->format('Y-m-d');
                $_startDate = $monthEnd->addDay()->format('Y-m-d');
                $provisionNo++;
            } while (Carbon::parse($_startDate)->lte(Carbon::parse($installment->installment_date)));
            
            $startDate = Carbon::parse($installment->installment_date)->addDay()->format('Y-m-d');
        });

        DB::table('pms.ltl_interest_provisions')->insert($insterestProvisions);
        // if($ltl->payment_frequency == 'quarterly'){
        //     $qry = DB::table('pms.ltl_interest_provisions')->select('ltl_installment_id as id', DB::raw("sum(amount) as amount"))->where('ltl_installment_id', '>=', $ltl->installment_id)->groupBy('ltl_installment_id')->get();
        //     foreach($qry as $ftc){
        //         DB::table("pms.ltl_installments")->where('id', $ftc->id)->update(['interest' => number_format($ftc->amount, 2, '.', '')]);
        //     }
        // }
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

            $last_instalment_date = Carbon::parse($ltl->installments->where('interest_journal_master_id', '!=', NULL)->max('installment_date'))->format('Y-m-d');

            $lastInterestProvision = LTLMonthlyInterest::whereLtlId($id)->whereNull('journal_master_id')->orderBy('id', 'asc')->first();
            $startDate = Carbon::parse($last_instalment_date);
            $endDate = Carbon::parse($request->early_settlement_date);

            $outstanding_payable = $ltl->installments->whereNotNull('interest_journal_master_id')->min('outstanding');

            //find difference 
            $dateDifferent = $startDate->diffInDays($endDate);
            //calculation of interest payable
            $interest_payable = $lastInterestProvision->amount / $lastInterestProvision->number_of_days * $dateDifferent;
            //dd($lastInterestProvision->amount.' '.$lastInterestProvision->number_of_days.' '.$dateDifferent);
            //$interest_payable = ($outstanding_payable * ($ltl->interest_rate/100)) / 360 * $dateDifferent;

            $last_instalment_date2 = Carbon::parse($ltl->installments->where('interest_journal_master_id', '!=', NULL)->max('installment_date'))->addDay()->format('Y-m-d');
            // dd($last_instalment_date);
            $interest_provision = LTLMonthlyInterest::whereLtlId($id)->where('journal_master_id', '!=', NULL)->whereBetween('porvision_date', [$last_instalment_date2, $early_settlement_date])->sum('amount');
            // dd($interest_provision);


            $data['interest_rate'] = $lastInterestProvision->interest_rate;
            $data['interest_payable'] = $interest_payable;
            $data['outstanding_payable'] = $outstanding_payable;
            $data['excise_duty'] = $excise_duty;            
            $data['settlement_date'] = $early_settlement_date;
            $data['interest_provision'] = $interest_provision;//$paidInterestAmount;
            $data['payment_amount'] = $excise_duty + $outstanding_payable + $interest_payable + $interest_provision;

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
            
            //if ($lastDrawableDate->lt(Carbon::now())) {  // if last drawable date is less than current date
            if ($request['draw_date'] > $lastDrawableDate) {  // if last drawable date is less than current date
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
