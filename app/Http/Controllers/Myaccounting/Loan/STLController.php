<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\Exceptions\UserDisplayableException;
use Carbon\Carbon;
use DataTables;
use Illuminate\Http\Request;
use App\Packages\Loan\CreateLoan;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\Finance\LoanService;
use \App\Models\PmsModels\Accounts\Loan;
use App\Packages\Loan\CalcShortTermLoan;
use App\Packages\Loan\CreateLoanJournal;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\LoanType;
use \App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\LoanInterest;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Packages\Loan\CreateInterestQuarterNMonth;
use App\Packages\Loan\VerifiesInputForShortTermLoan;
use App\Models\PmsModels\Accounts\LoanPayment;
class STLController extends Controller
{

    private $_loanService;

    private $_financeService;

    public function __construct(LoanService $loanService, FinanceService $financeService)
    {
        $this->_loanService = $loanService;
        $this->_financeService = $financeService;
    }

    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            // ['loan_type', 'loan_type_id'],
            ['bank_account', 'bank_account_id'],
            // ['code', 'code', 'text-center'],
            ['loan_ref', 'name', 'text-center'],
            ['draw_date', 'draw_date', 'text-center'],
            ['maturity_date', 'maturity_date', 'text-center'],
            ['principal', 'principal', 'text-center'],
            ['interest_rate', 'interest_rate', 'text-center'],            
            ['status', 'status', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                return Datatables::of(Loan::query()->type(Loan::TYPE_SHORT_TERM))
                    ->addIndexColumn()
                    // ->addColumn('loan_type', function($loan){
                    //     return $loan->loanType ? $loan->loanType->name : '';
                    // })
                    // ->editColumn('maturity_date', function($loan){
                    //     return $loan->maturity_date;
                    // })
                    ->editColumn('loan_ref', function($loan){
                        return $loan->name;
                    })
                    ->addColumn('bank_account', function($loan){
                        return $loan->bankAccount ? $loan->bankAccount->bank_name.' ('.$loan->bankAccount->number.')' : '';
                    })
                    // ->editColumn('cycle', function($loan){
                    //     return ucwords($loan->cycle);
                    // })
                    ->editColumn('status', function($loan){
                        if($loan->is_sattle == 1){
                            return 'Paid';
                        } else {
                            return 'Due';
                        }
                        // return ucwords($loan->status);
                    })
                    ->addColumn('actions', function($loan){
                        $actions = '';
                        if(in_array($loan->status, ['pending', 'denied'])){
                            $actions .= '<a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.stl.destroy', $loan->id).'"><i class="la la-trash"></i></a>';
                        }

                        $actions .= '<span class="btn btn-xs btn-info" style="margin-left: 5px;" onClick="openViewModal('.$loan->id.')"><i class="la la-eye"></i></span>';

                        return $actions;
                    })
                    ->rawColumns(['loan_type', 'actions'])
                    ->make(true);
            }

            return view('accounting.backend.pages.loans.stl.index', [
                'title' => 'Short Term Loan',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New STL',
            'loanTypes' => LoanType::all(),
            'bankAccounts' => BankAccount::all(),
            'currencies' => Currency::select('id as value', 'code as label')->get()
        ];

        return view('accounting.backend.pages.loans.stl.create', $data);
    }

    public function store(Request $e){
        $e->validate([
            'principal' => 'required',
            'interest_rate' => 'required',
            'draw_date' => 'required',
            'maturity_date' => 'required',
            'bank_account_id' => 'required',
            'name' => 'required',
            // 'cycle' => 'required',
            // 'number_of_installments' => 'required',
            // 'installment_amount' => 'required',
            // 'first_instalment_date' => 'required',
            // 'interest_calculation_starts_from' => 'required',
        ]);

        // dd($e->all());

        // if($request->hasfile('attachments')){
        //     $request->validate([
        //         'attachments.*' => 'max:10000',
        //     ]);
        // }
        // dd($request->all());
        DB::beginTransaction();
        try {
            $q_1 = date('Y-03-31');
            $q_2 = date('Y-06-30');
            $q_3 = date('Y-09-30');
            $q_4 = date('Y-12-31');

            $draw_date = $e->draw_date;
            $maturity_date = $e->maturity_date;

            // if (intval($e->loan_type_id) == 1) {
                $reqData = $e->all();
                $start = Carbon::parse($reqData['draw_date']);
                $end   = Carbon::parse($reqData['maturity_date']);
                $year  = $start->year;

                $schedules = [
                    Carbon::create($year, 3, 31),
                    Carbon::create($year, 6, 30),
                    Carbon::create($year, 9, 30),
                    Carbon::create($year, 12, 31),
                ];

                $dd = [];                
                $method_actual = $start->diffInDays($end, false);
                $calc_starts_from = $reqData['interest_calculation_starts_from'];
                $loan_data = [
                    'loan_type_id' => $reqData['loan_type_id'],
                    'bank_account_id' => $reqData['bank_account_id'],
                    'cycle' => $reqData['cycle'],
                    'name' => $reqData['name'],
                    'principal' => $reqData['principal'],
                    'interest_rate' => $reqData['interest_rate'],
                    'draw_date' => $reqData['draw_date'],
                    'maturity_date' => $reqData['maturity_date'],
                    'satelment_date' => $reqData['satelment_date'],
                    'daily_interest_rate' => $reqData['interest_amount']/$method_actual,
                    'method_actual' => $method_actual,
                    'interest_amount' => $reqData['interest_amount'],
                    'currency_id' => $reqData['currency_id'],
                    'first_instalment_date' => $reqData['first_instalment_date'],
                    'interest_calculation_starts_from' => $calc_starts_from
                ];

                $loan = Loan::create($loan_data);     
                           
                $currentStart = $start->copy();
                foreach ($schedules as $date) {
                    if ($date->between($start, $end)) {
                        $days = $currentStart->diffInDays($date);
                        $dd[] = [
                            'installment_at' => $date->toDateString(),
                            'num_of_days' => $days,
                            'interest_amount' => $days * $reqData['interest_amount']/$method_actual,
                            'loan_id' => $loan->id
                        ];

                        // move start forward
                        $currentStart = $date->copy()->addDay();
                    }
                }

                // 👉 After loop, check remaining period
                if ($currentStart->lte($end)) {
                    $days = $currentStart->diffInDays($end);
                    $dd[] = [
                        'installment_at' => $end->toDateString(),
                        'num_of_days' => $days,
                        'interest_amount' => $days * $reqData['interest_amount']/$method_actual,
                        'loan_id' => $loan->id
                    ];
                }

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'STL Successfully Created'
                ]);
                
                // $loan = [

                // ];

                // $loan = Loan::create($_data);
                // dd($reqData);
                // $pipe = new Pipeline(app());
                // return $pipe->send($reqData)
                //     ->through([
                //         // VerifiesInputForShortTermLoan::class,
                //         CalcShortTermLoan::class,
                //         CreateLoan::class,
                //         CreateInterestQuarterNMonth::class,
                //         // CreateLoanJournal::class,
                //         // CreateInstallmentQuarterJournal::class
                //     ])
                //     ->then(function($data) use ($e) {
                //         Log::debug(print_r($data, true));
                //         if (isset($data['loan'])) {
                //             $attachments = [];
                //             if($e->hasfile('attachments')){
                //                 foreach($e->file('attachments') as $file){
                //                     array_push($attachments, $this->fileUpload($file, 'upload/loans'));
                //                 }
                //             }

                //             $data['loan']->attachments = json_encode($attachments);
                //             $data['loan']->save();
                //         }

                //         DB::commit();

                //         session()->flash('message', "Loan has been saved successfully");
                //         session()->flash('alert-type', 'success');
                //         return response()->json([
                //             'success' => true
                //         ]);

                //     });

        } catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        $data = [];
        $data['loan'] = DB::table('pms.loans as l')
                    ->select('l.id', 'lt.name as loan_type', 'ba.name as benificiary_name', 'ba.number as ac_no', 'ba.bank_name', 'l.code', 'l.name', 'l.cycle', 'l.principal', 'l.interest_rate', 'l.number_of_installments', 'l.installment_amount', 'l.first_instalment_date', 'l.interest_calculation_starts_from', 'l.status', 'l.draw_date', 'l.maturity_date', 'l.satelment_date', 'l.method_actual', 'l.daily_interest_rate', 'l.interest_amount', 'l.currency_id', 'l.purpose', 'c.code as currency', 'l.is_sattle')
                    ->join('pms.loan_types as lt', 'lt.id', 'l.loan_type_id')
                    ->join('pms.bank_accounts as ba', 'ba.id', 'l.bank_account_id')
                    ->join('pms.currencies as c', 'c.id', 'l.currency_id')
                    ->where('l.id', $id)
                    ->get()[0];

        $data['loan']->interest_installments = DB::table('pms.loan_interests as fsi')
                                                    ->where('fsi.loan_id', $id)
                                                    ->get()
                                                    ->map(function($interest) {
                                                        $interest->status_name = LoanInterest::$status[$interest->status];
                                                        
                                                        return $interest;
                                                    })
                                                    ->groupBy('cycle');

                                                    // dd($data);
        return new JsonResource($data);
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Loan',
            'loanTypes' => LoanType::all(),
            'bankAccounts' => BankAccount::all(),
            'loan' => Loan::findOrFail($id)
        ];

        if(!in_array($data['loan']->status, ['pending'])){
            return $this->backWithError("This Loan Cannot be edited!");
        }

        return view('accounting.backend.pages.loans.stl.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:pms.loans,code,'.$id,
            'loan_type_id' => 'required',
            'bank_account_id' => 'required',
            'name' => 'required',
            'cycle' => 'required',
            'principal' => 'required',
            'interest_rate' => 'required',
            'number_of_installments' => 'required_if:loan_type_id,2',
            'installment_amount' => 'required_if:loan_type_id,2',
            'first_instalment_date' => 'required_if:loan_type_id,2',
            'interest_calculation_starts_from' => 'required_if:loan_type_id,2',
        ]);

        if($request->hasfile('attachments')){
            $request->validate([
                'attachments.*' => 'max:10000',
            ]);
        }

        DB::beginTransaction();
        try{
            $loan = Loan::find($id);
            if(!in_array($loan->status, ['pending'])){
                return $this->backWithError("This Loan Cannot be updated!");
            }
            $loan->fill($request->all());
            $loan->save();

            $attachments = json_decode($loan->attachments, true);
            if($request->hasfile('attachments')){
                foreach($request->file('attachments') as $file){
                    array_push($attachments, $this->fileUpload($file, 'upload/loans'));
                }
            }

            $loan->attachments = json_encode($attachments);
            $loan->save();

            DB::commit();
            return $this->backWithSuccess("Loan has been updated successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $loan = Loan::find($id);
            if(!in_array($loan->status, ['pending'])){
                return response()->json([
                    'success' => false,
                    'message' => "This Loan Cannot be deleted!"
                ]);
            }

            Loan::find($id)->delete();

            $attachments = json_decode($loan->attachments, true);
            if(isset($attachments[0])){
                foreach($attachments as $attachment){
                    unlink(asset($attachment));
                }
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Loan has been Deleted!"
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function getLoansByType(Request $request)
    {
        if (!$request->has('type')) {
            throw new UserDisplayableException('Loan Type Required');
        }

        $loans = Loan::select('id', 'name', 'code')->type($request->type)->approved()->get();

        return response()->json($loans);
    }

    public function getQuarterlyInterests(Request $request)
    {
        if (!$request->has('loan')) {
            throw new UserDisplayableException('Please provide a loan.');
        }

        $loan = Loan::with(['interests'])->where('id', $request->loan)->first()->toArray();

        $loan['interests'] = collect($loan['interests'])->groupBy('cycle')->toArray();

        return response()->json($loan);
    }

    public function quarterlyInterestPayment(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->has('interest')) {
                throw new UserDisplayableException("Invalid request");
            }

            $interestWithLoan = LoanInterest::with('loan')->find($request->interest);

            if ($interestWithLoan->loan->is_sattle) {
                throw new UserDisplayableException('This loan is already been settled.');
            }

            $systemGeneratedQuerterlyPaymentAmount = (float)$interestWithLoan->interest_amount;
            $bankPaymentAmount = (float)$request->bankPaymentAmount;

            $interestWithLoan->payment_amount = $bankPaymentAmount;
            $interestWithLoan->save();

            $adjustmentAmount = $bankPaymentAmount - $systemGeneratedQuerterlyPaymentAmount;
            // dd($systemGeneratedQuerterlyPaymentAmount, $bankPaymentAmount, $adjustmentAmount);

            // dd($interestWithLoan->interest_amount);
            $loan = $interestWithLoan->loan;

            $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);
            // dd($loan);

            $bank_loan_account=  DB::table('bank_coa as b')
                                    ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                    ->where('b.bank_id',$bank->bank_id)
                                    ->where('b.unit_id',$bank->unit_id)
                                    ->select('b.*','coa.name','coa.code')
                                    ->first();

            $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

            $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

            $json_data = (object)[
                'source_point' => 'SHORT TERM LOAN INTEREST',
                'show_json_data' => 1,
                'details' => [
                    ['key' => 'INSTALLMENT NO', 'value' => $interestWithLoan->installment_no],
                    ['key' => 'INSTALLMENT TYPE', 'value' => 'Interest Only'],
                    ['key' => 'SYSTEM INTEREST AMOUNT', 'value' => $interestWithLoan->interest_amount],
                    ['key' => 'BANK INTEREST AMOUNT', 'value' => $bankPaymentAmount],
                    ['key' => 'PAYMENT AT', 'value' => $interestWithLoan->installment_at],
                    ['key' => 'NUMBER OF DAYS', 'value' => $interestWithLoan->num_of_days],
                    ['key' => 'FREQUENCY', 'value' => $interestWithLoan->cycle],
                    ['key'=> 'LOAN CODE','value'=> $loan->code],
                    ['key'=> 'LOAN NAME','value'=> $loan->name],
                    ['key'=> 'BANK','value'=> $bank->bank_name],
                    ['key'=> 'PRINCIPAL AMOUNT','value'=> $loan->principal],
                    ['key'=> 'INTEREST RATE','value'=> $loan->interest_rate],
                    // ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                    ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                    ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                    ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                    ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
                ],
                'subject_id' => $interestWithLoan->id,
                'subject_type' => 'loan_interests'
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->stl_interest_payable_acc_id,
                'debit' => $interestWithLoan->interest_amount,
                'credit' => 0,
                'narration' => "STL INTEREST | QUARTERLY INSTALLMENT# " . $interestWithLoan->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                'type' => 'stl interest payment',
                'source' => $interestWithLoan->id,
            ]);
            if ($adjustmentAmount > 0) {
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $bank_loan_account->stl_interest_payable_acc_id,
                    'debit' => abs($adjustmentAmount),
                    'credit' => 0,
                    'narration' => "STL INTEREST | QUARTERLY INSTALLMENT ADJUSTMENT WITH BANK PAYMENT# " . $interestWithLoan->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                    'type' => 'stl interest payment',
                    'source' => $interestWithLoan->id,
                ]);
            }

            if ($adjustmentAmount < 0) {
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $bank_loan_account->stl_interest_payable_acc_id,
                    'debit' => 0,
                    'credit' => abs($adjustmentAmount),
                    'narration' => "STL INTEREST | QUARTERLY INSTALLMENT ADJUSTMENT WITH BANK PAYMENT# " . $interestWithLoan->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                    'type' => 'stl interest payment',
                    'source' => $interestWithLoan->id,
                ]);
            }
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank->chart_of_account_id,
                'debit' => 0,
                'credit' => $bankPaymentAmount,
                'narration' => "STL INTERESET | QUARTERLY INSTALLMENT# " . $interestWithLoan->installment_no . " :: AT $interestWithLoan->installment_at FROM ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'stl interest payment',
                'source' => $interestWithLoan->id
            ]);

            // dd($item_data);

            // $financialService = new FinanceService;
            $this->_financeService->saveLedgerEntries(5, 
                                                date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                                1, 
                                                '', 
                                                "STL :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                                $item_data,
                                                $exchangeRateId, 
                                                0, 
                                                0, 
                                                0, 
                                                $cost_center ? $cost_center->id : null, 
                                                $json_data);

            $loanInterest = LoanInterest::find($request->interest);
            $loanInterest->status = LoanInterest::STATUS_PAID;
            $loanInterest->save();

            DB::commit();
            // DB::rollBack();
            
            return response()->json(['type' => 'success', 'message' => 'Provision payment successful!'], 200);

        } catch (UserDisplayableException $e) {
            DB::rollBack();

            return response()->json(['type' => 'error', 'message' => $e->getMessage()], 400);
        }
    }


    public function paid(Request $request, Loan $loan)
    {
        DB::beginTransaction();
        try {
            if ($loan->is_sattle == '1') {
                throw new UserDisplayableException('The loan has alteady been sattled.');
            }
            $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);
            $bank_loan_account=  DB::table('bank_coa as b')
                                    ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                    ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                    ->select('b.*','coa.name','coa.code')
                                    ->first();

            $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

            $principal = number_format($loan->principal * $exchangeRate,2,'.','');
            $interest_rate = number_format($loan->interest_rate * $exchangeRate,2,'.','');
            // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

            $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

            $json_data = (object)[
                'source_point' => 'SHORT TERM LOAN',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'LOAN CODE','value'=> $loan->code],
                    ['key'=> 'LOAN NAME','value'=> $loan->name],
                    ['key'=> 'BANK','value'=> $bank->bank_name],
                    ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                    ['key'=> 'INTEREST RATE','value'=> $interest_rate],
                    ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                    ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                    ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                    ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                    ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
                ],
                'subject_id' => $loan->id,
                'subject_type' => 'stl'
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->stl_acc_id,
                'debit' => $principal,
                'credit' => 0,
                'narration' => "STL PRINCIPAL PAYMENT :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'stl payment',
                'source' => $loan->id,
            ]);
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank->chart_of_account_id,
                'debit' => 0,
                'credit' => $principal,
                'narration' => "STL PRINCIPAL PAYMENT :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                'type' => 'stl payment',
                'source' => $loan->id
            ]);

            $x = $this->_financeService->saveLedgerEntries(5, 
                                                        date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                                        1, 
                                                        '', 
                                                        "STL PRINCIPAL PAYMENT :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                                        $item_data,
                                                        $exchangeRateId, 
                                                        0, 
                                                        0, 
                                                        0, 
                                                        $cost_center ? $cost_center->id : null, 
                                                        $json_data);

            $loan->is_sattle = true;
            $loan->save();

            DB::commit();

            return response()->json(['type' => 'success', 'message' => 'Loan principal amount payment successful.']);
        } catch (\Exception $ex) {
            DB::rollBack();
            return response()->json(['type' => 'error', 'message' => $ex->getMessage()], 400);
        }
        
    }

    private function _processExciseDutyPayment(Loan $loan, Request $request)
    {
        $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);

        $bank_loan_account=  DB::table('bank_coa as b')
                                ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                ->where('b.bank_id',$bank->bank_id)
                                ->where('b.unit_id',$bank->unit_id)
                                ->select('b.*','coa.name','coa.code')
                                ->first();

        $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

        $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

        $bankCharge = DB::table('pms.chart_of_accounts')
            ->select("name", "code")
            ->where('id', $bank_loan_account->bank_charge_acc)->get()->first();

        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN INTEREST',
            'show_json_data' => 1,
            'details' => [
                ['key' => 'EXCISE DUTY AMOUNT', 'value' => $request->exciseDuty],
                ['key' => 'EXCISE DUTY ACC NAME', 'value' => $bankCharge->name],
                ['key' => 'EXCISE DUTY ACC CODE', 'value' => $bankCharge->code],
                ['key' => 'SETTLEMENT AT', 'value' => $request->settlementDate],
                ['key' => 'LOAN CODE','value'=> $loan->code],
                ['key' => 'LOAN NAME','value'=> $loan->name],
                ['key' => 'BANK','value'=> $bank->bank_name],
                ['key' => 'PRINCIPAL AMOUNT','value'=> $loan->principal],
                ['key' => 'INTEREST RATE','value'=> $loan->interest_rate],
                ['key' => 'DRAW DATE','value'=> $loan->draw_date],
                ['key' => 'MATURITY DATE','value'=> $loan->maturity_date],
                ['key' => 'CURRENCY','value'=> optional($loan->currency)->code],
            ],
            'subject_id' => $loan->id,
            'subject_type' => 'excise duty'
        ];

        $item_data = [];

        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->bank_charge_acc,
            'debit' => $request->exciseDuty,
            'credit' => 0,
            'narration' => "STL SETTLEMENT EXCISE DUTY ON :: $loan->code FROM ".$bankCharge->name." [".$bankCharge->code."]",
            'type' => 'excise duty payment',
            'source' => $loan->id,
        ]);
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => 0,
            'credit' => $request->exciseDuty,
            'narration' => "STL SETTLEMENT EXCISE DUTY ON :: $loan->code FROM ".$bankCharge->name." [".$bankCharge->code."]",
            'type' => 'excise duty payment',
            'source' => $loan->id
        ]);

        $this->_financeService->saveLedgerEntries(5, 
                                            date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                            1, 
                                            '', 
                                            "STL :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                            $item_data,
                                            $exchangeRateId, 
                                            0, 
                                            0, 
                                            0, 
                                            $cost_center ? $cost_center->id : null, 
                                            $json_data);
    }

    private function _processPrincipalAmountPayment(Loan $loan)
    {
        $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);
            $bank_loan_account=  DB::table('bank_coa as b')
                                    ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                    ->where([['b.bank_id',$bank->bank_id],['b.unit_id',$bank->unit_id]])
                                    ->select('b.*','coa.name','coa.code')
                                    ->first();

            $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

            $principal = number_format($loan->principal * $exchangeRate,2,'.','');
            $interest_rate = number_format($loan->interest_rate * $exchangeRate,2,'.','');
            // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

            $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

            $json_data = (object)[
                'source_point' => 'SHORT TERM LOAN',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'LOAN CODE','value'=> $loan->code],
                    ['key'=> 'LOAN NAME','value'=> $loan->name],
                    ['key'=> 'BANK','value'=> $bank->bank_name],
                    ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                    ['key'=> 'INTEREST RATE','value'=> $interest_rate],
                    ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                    ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                    ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                    ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                    ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
                ],
                'subject_id' => $loan->id,
                'subject_type' => 'stl'
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank_loan_account->stl_acc_id,
                'debit' => $principal,
                'credit' => 0,
                'narration' => "STL PRINCIPAL PAYMENT :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
                'type' => 'stl payment',
                'source' => $loan->id,
            ]);
            array_push($item_data, [
                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                'chart_of_account_id' => $bank->chart_of_account_id,
                'debit' => 0,
                'credit' => $principal,
                'narration' => "STL PRINCIPAL PAYMENT :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
                'type' => 'stl payment',
                'source' => $loan->id
            ]);

            $x = $this->_financeService->saveLedgerEntries(5, 
                                                        date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                                        1, 
                                                        '', 
                                                        "STL PRINCIPAL PAYMENT :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                                        $item_data,
                                                        $exchangeRateId, 
                                                        0, 
                                                        0, 
                                                        0, 
                                                        $cost_center ? $cost_center->id : null, 
                                                        $json_data);

            $loan->is_sattle = true;
            $loan->save();
    }

    private function _processQuarterlyPayment(Loan $loan, LoanInterest $interest)
    {
        // payment of new quarterly interest
        $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);

        $bank_loan_account=  DB::table('bank_coa as b')
                                ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                ->where('b.bank_id',$bank->bank_id)
                                ->where('b.unit_id',$bank->unit_id)
                                ->select('b.*','coa.name','coa.code')
                                ->first();

        $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;

        $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);

        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN INTEREST',
            'show_json_data' => 1,
            'details' => [
                ['key' => 'INSTALLMENT NO', 'value' => $interest->installment_no],
                ['key' => 'INSTALLMENT TYPE', 'value' => 'Interest Only'],
                ['key' => 'INTEREST AMOUNT', 'value' => $interest->interest_amount],
                ['key' => 'PAYMENT AT', 'value' => $interest->installment_at],
                ['key' => 'NUMBER OF DAYS', 'value' => $interest->num_of_days],
                ['key' => 'FREQUENCY', 'value' => $interest->cycle],
                ['key'=> 'LOAN CODE','value'=> $loan->code],
                ['key'=> 'LOAN NAME','value'=> $loan->name],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $loan->principal],
                ['key'=> 'INTEREST RATE','value'=> $loan->interest_rate],
                // ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
            ],
            'subject_id' => $interest->id,
            'subject_type' => 'loan_interests'
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->stl_interest_payable_acc_id,
            'debit' => $interest->interest_amount,
            'credit' => 0,
            'narration' => "STL INTEREST | QUARTERLY INSTALLMENT# " . $interest->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'stl interest payment',
            'source' => $interest->id,
        ]);
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => 0,
            'credit' => $interest->interest_amount,
            'narration' => "STL INTERESET | QUARTERLY INSTALLMENT# " . $interest->installment_no . " :: AT $interest->installment_at FROM ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'stl interest payment',
            'source' => $interest->id
        ]);

        $this->_financeService->saveLedgerEntries(5, 
                                            date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                            1, 
                                            '', 
                                            "STL :: Code-$loan->code  @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]", 
                                            $item_data,
                                            $exchangeRateId, 
                                            0, 
                                            0, 
                                            0, 
                                            $cost_center ? $cost_center->id : null, 
                                            $json_data);
    }

    public function partialPayment(Request $e){
        // dd($e->all());
        
        DB::beginTransaction();
        try {
            $qry = new LoanPayment;
            $qry->loan_id = $e->loan_id;
            $qry->payment_date = $e->date;
            $qry->payment_type = 3;
            $qry->amount = $e->amount;
            $qry->current_principal_amount = $e->principal;
            $qry->due_amount = $e->principal - $e->amount;
            $qry->current_daily_interest_amount = $e->daily_interest_rate;
            $qry->current_total_interest_amount = $e->interest_amount;
            if($qry->save()){
                //apply on master table                
                $loan = Loan::find($e->loan_id);
                $due_amount = $loan->principal - $e->amount;
                $daily_interest_old = $loan->daily_interest_rate;
                $loan->principal = $due_amount;
                $loan->daily_interest_rate = ($due_amount * ($loan->interest_rate/100)) / 360;
                $loan->interest_amount = ($due_amount * ($loan->interest_rate/100) / 360) * $loan->method_actual;
                if($loan->save()){
                    //apply on loan interest table
                    $loan_int_prev = LoanInterest::where('loan_id', $e->loan_id)->whereDate('installment_at', '<', $e->date)->orderBy('installment_at', 'desc')->first(['installment_at']);
                    $last_inst_date = $loan_int_prev->installment_at;
                    $days = Carbon::parse($last_inst_date)->diffInDays($e->date);

                    $loan_int_next = LoanInterest::where('loan_id', $e->loan_id)->whereDate('installment_at', '>', $e->date)->orderBy('installment_at', 'asc')->get();
                    foreach($loan_int_next as $k => $loan_int_next_ftc){
                        $number_of_days = $loan_int_next_ftc->num_of_days;
                        if($k == 0){
                            $rem_days = $number_of_days - $days;
                            $interest_amount = $days * $daily_interest_old + $rem_days * $loan->daily_interest_rate;
                        } else {
                            $interest_amount = $loan->daily_interest_rate * $number_of_days;
                        }
                        $loan_int = LoanInterest::find($loan_int_next_ftc->id);
                        $loan_int->interest_amount = $interest_amount;
                        $loan_int->save();
                    }
                    // dd(LoanInterest::where('loan_id', $e->loan_id)->get());
                    DB::commit();
                    return response()->json([
                        'type' => 'success', 
                        'message' => 'Partial Payment Operation Successfully Done'
                    ]);    
                } else {
                    DB::rollback();
                    return response()->json([
                        'type' => 'error', 
                        'message' => 'Unable to save loan data'
                    ], 400);
                }                
            } else {
                DB::rollback();
                return response()->json([
                    'type' => 'error', 
                    'message' => 'Unable to save payment data'
                ], 400);
            }
        } catch (\Exception $ex) {
            DB::rollback();
            return response()->json([
                'type' => 'error', 
                'message' => $ex->getMessage()
            ], 400);
        }
    }

    public function earlySattlement(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->has('loan')) {
                throw new UserDisplayableException("Loan information required.");
            }
    
            if (!$request->has('settlementDate')) {
                throw new UserDisplayableException("Please mention settlement date.");
            }
    
            $loan = Loan::find($request->loan);
    
            if (!$loan->exists()) {
                throw new UserDisplayableException("Loan doesn't exists.");
            }
    
            if ($loan->is_sattle) {
                throw new UserDisplayableException("This loan is already been sattled.");
            }
    
            $settlementDate = $request->settlementDate;
            // dump($loan->maturity_date, Carbon::parse($loan->maturity_date), Carbon::parse($request->settlementDate));
            // dd(Carbon::parse($loan->maturity_date)->lte(Carbon::parse($request->settlementDate)));
            if (Carbon::parse($loan->maturity_date)->lte(Carbon::parse($request->settlementDate))) {
                $settlementDate = $loan->maturity_date;
            }

            $loan->satelment_date = $settlementDate;
            $loan->save();
    
            $loan->load(['interests' => function($query) use ($settlementDate) {
                return $query->quarterly()->where('installment_at', '<=', $settlementDate)->draft();
            }]);
            
            $lastQuarterDate = null;
            $lastPaidInstallmentNo = 0;
            $loan->interests->map(function ($interest) use (&$lastQuarterDate, &$lastPaidInstallmentNo, $loan) {
                $lastQuarterDate = $interest->installment_at;
                $lastPaidInstallmentNo = (int)$interest->installment_no;
    
                // pay the quarter amount
                $this->_processQuarterlyPayment($loan, $interest);
                // log message
                // Log::info("Previous quarterly payment");
            });
            
            $lastPaidQarterlyInterest = LoanInterest::where('loan_id', $loan->id)->where('cycle', 'quarterly')->orderBy('installment_no', 'DESC')->paid()->get()->first();

            if ($lastPaidQarterlyInterest) {
                $lastQuarterDate = $lastPaidQarterlyInterest->installment_at;
                $lastPaidInstallmentNo = (int)$lastPaidQarterlyInterest->installment_no;
            }

    
            // find future quarterly interest and delete
            LoanInterest::where('loan_id', $loan->id)->where('cycle', 'quarterly')->where('installment_no', '>', $lastPaidInstallmentNo)->draft()->delete();
            // Log::info("Delete future draft quaterly payment");

            // monthly interest for the remaining date
            $lastMonthlyInstallment = LoanInterest::where('loan_id', $loan->id)->where('cycle', 'monthly')->orderBy('installment_no', 'desc')->get()->first();
            
            $monthlyInstallmentNo = is_null($lastMonthlyInstallment) ? 1 : (int)$lastMonthlyInstallment->installment_no + 1;

            // dd(Carbon::parse($request->settlementDate)->endOfMonth()->format('Y-m-d'));

            // monthly interest provision

            if (is_null($lastQuarterDate)) {
                $lastQuarterDate = $loan->draw_date;
            }

            // re-calculate last quarter, create new quarter amount and make journal
            $numberOfDays = Carbon::parse($lastQuarterDate)->diffInDays($settlementDate);

            $interestAmount = $numberOfDays * (float)$loan->daily_interest_rate;
            $newMonthlyInstallment = [
                    'cycle' => 'monthly',
                    'installment_at' => $request->settlementDate,
                    'installment_no' => $monthlyInstallmentNo,
                    'num_of_days' => $numberOfDays,
                    'interest_amount' => $interestAmount,
                    'status' => Loan::STATUS_PROVISIONED,
                    'per_day_interest' => $loan->daily_interest_rate
                ];

            $newMonthlyInterest = $loan->interests()->create($newMonthlyInstallment);
            // Log::info('Monthly provision created with the remaining date');

            $this->_processProvisionJournal($newMonthlyInterest);
            // Log::info('Monthly provision journal created with the remaining date');
            $newQuarterlyInterest = [
                'cycle' => 'quarterly',
                'installment_at' => $settlementDate,
                'installment_no' => $lastPaidInstallmentNo + 1,
                'num_of_days' => $numberOfDays,
                'interest_amount' => $interestAmount,
                'payment_amount' => $interestAmount,
                'status' => Loan::STATUS_PAID,
                'per_day_interest' => $loan->daily_interest_rate
            ];

            $newQuarterlyInterest = $loan->interests()->create($newQuarterlyInterest); // create new quarterly interest
            // dd($newQuarterlyInterest);
            // Log::info("new quarterly payment with remaining days");

            // Journal for payment
            $this->_processQuarterlyPayment($loan, $newQuarterlyInterest);
            // Log::info("make journal for new quarterly payment");


            // if last quarter date is same as settlement date no need to make journal

            // update new method actual
            $loan->method_actual_on_early_settlement = Carbon::parse($loan->draw_date)->diffInDays(Carbon::parse($loan->satelment_date));
            $loan->save();
    
            // make journal for principal amount
            $this->_processPrincipalAmountPayment($loan);

            // Log::info("payment principal amount");
    
            $exciseDuty = $request->has('exciseDuty') ? (float) $request->exciseDuty : 0;
    
            if ($exciseDuty) {
                // create journal for excise duty
                $this->_processExciseDutyPayment($loan, $request);

                // Log::info("process excise duty");
            }

            $loan->is_sattle = true;
            $loan->save();
            // Log::info("settled");

            // DB::rollBack();
            DB::commit();

            return response()->json(['type' => 'success', 'message' => 'Early Selltement Successful!']);
        } catch (\Exception $ex) {
            DB::rollback();

            return response()->json(['type' => 'error', 'message' => $ex->getMessage()], 400);
        }
    }

    public function loanSettlementIndex()
    {
        $data = [];
        $data['loan_types'] = [];
        collect(LoanType::$type)->map(function ($t, $k) use (&$data) {
            array_push($data['loan_types'], ['name' => $t, 'value' => $k]);
        });

        $title = 'Loan Sattlement';

        return view('accounting.backend.pages.loans.loan.loan-sattlement-index', compact(['title', 'data']));
    }

      

    public function quarterlyInterestIndex()
    {
        $data = [];
        // $data['loan_types'] = [];
        // collect(LoanType::$type)->map(function ($t, $k) use (&$data) {
        //     array_push($data['loan_types'], ['name' => $t, 'value' => $k]);
        // });

        $data['stls'] = DB::table('pms.loans as l')
        ->join('pms.bank_accounts as ba', 'b.id', 'l.bank_account_id')
        ->select(
            'l.id as value', 
            DB::raw("CONCAT_WS(' | ', b.number, l.name) as label")
        )
        ->type(Loan::TYPE_SHORT_TERM)
        ->get()
        ->toArray();

        $title = 'Process Quarterly Loan Interest';

        return view('accounting.backend.pages.loans.loan.quarterly-process-index', compact(['title', 'data']));
    }

    public function processInterest(Request $request)
    {
        DB::beginTransaction();

        try {
            if (!$request->has('month')) {
                throw new \Exception('Month required.');
            }

            $loans = Loan::where('loan_type_id', Loan::TYPE_SHORT_TERM)->get();

            $returnable = [];
            $returnable['loans'] = [];

            $date = Carbon::parse($request->month);

            foreach ($loans as $loan) {
                if ($loan->is_sattle) {
                    continue;
                }


                $data = [];
                $data['cycle'] = 'monthly';
                // dd($loan->stlInterests->where('cycle', 'quarterly'));
                if ($loan->interests->where('cycle', 'monthly')->count() > 0) {
                    $monthly = $loan->interests->where('cycle', 'monthly')->last();

                    // dd($date->addDays(31)->endOfMonth());
                    $endOfInstallmentDate = $date->endOfMonth();
                    $isMaturityIsLessThanEndOfThisMonth = Carbon::parse($loan->maturity_date)->lte($endOfInstallmentDate);
                    if ($isMaturityIsLessThanEndOfThisMonth) {
                        $endOfInstallmentDate = Carbon::parse($loan->maturity_date);
                    }
                    // dd($endOfInstallmentDate);

                    $alreadyExists = LoanInterest::where('installment_at', $endOfInstallmentDate->format('Y-m-d'))->where('loan_id', $loan->id)->where("cycle", "monthly")->exists();

                    if ($alreadyExists) continue;

                    $data['installment_at'] = $endOfInstallmentDate->format('Y-m-d');
                    $data['installment_no'] = intval($monthly->installment_no) + 1;
                    $data['num_of_days'] = $endOfInstallmentDate->diffInDays(Carbon::parse($monthly->installment_at));
                    $data['interest_amount'] = number_format($data['num_of_days'] * $loan->daily_interest_rate, 2, '.', '');
                    $data['remarks'] = '';
                    $data['status'] = LoanInterest::STATUS_DRAFT;

                    $provision = $loan->interests()->create($data);

                    $this->_processProvisionJournal($provision);

                    if ($provision != false && $provision instanceof LoanInterest) {
                        $returnable['loans'][] = [
                            'name' => $loan->name,
                            'code' => $loan->code,
                            'installment_no' => $provision->installment_no,
                            'interest_amount' => $provision->interest_amount,
                            'installment_at' => $provision->installment_at,
                            'num_of_days' => $provision->num_of_days,
                            'daily_interest_amount' => $loan->daily_interest_rate
                        ];
                    }
                } else {
                    $endOfInstallmentDate = $date->endOfMonth();
                    $isMaturityIsLessThanEndOfThisMonth = Carbon::parse($loan->maturity_date)->lte($endOfInstallmentDate);
                    if ($isMaturityIsLessThanEndOfThisMonth) {
                        $endOfInstallmentDate = Carbon::parse($loan->maturity_date);
                    }

                    $data['installment_at'] = $endOfInstallmentDate->format('Y-m-d');
                    $data['installment_no'] = 1;
                    $data['num_of_days'] = $endOfInstallmentDate->diffInDays(Carbon::parse($loan->draw_date));
                    $data['interest_amount'] = number_format($data['num_of_days'] * $loan->daily_interest_rate, 2, '.', '');
                    $data['remarks'] = '';
                    $data['status'] = LoanInterest::STATUS_DRAFT;

                    $provision = $loan->interests()->create($data);

                    $this->_processProvisionJournal($provision);

                    if ($provision != false && $provision instanceof LoanInterest) {
                        $returnable['loans'][] = [
                            'name' => $loan->name,
                            'code' => $loan->code,
                            'installment_no' => $provision->installment_no,
                            'interest_amount' => $provision->interest_amount,
                            'installment_at' => $provision->installment_at,
                            'num_of_days' => $provision->num_of_days,
                            'daily_interest_amount' => $loan->daily_interest_rate
                        ];
                    }
                }
            }

            DB::commit();

            // dd($this->_getMonthlyInstallments($date));
            $returnable['loans'] = collect($this->_getMonthlyInstallments($date))->map(function ($interest) {
                if ($interest['loan'] == null) {
                    return false;
                }
                // dd($interest['loan']['name'], $interest['loan']['code']);
                $interest['name'] = $interest['loan']['name'];
                $interest['code'] = $interest['loan']['code'];
                $interest['daily_interest_amount'] = $interest['loan']['daily_interest_rate'];
                unset($interest->loan);

                return $interest;
            })->filter()->values();

            return response($returnable, 200);
        } catch (\Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }

    private function _getMonthlyInstallments(Carbon $date) {
        return LoanInterest::with(['loan' => function ($loan) {
            return $loan->where('loan_type_id', Loan::TYPE_SHORT_TERM);
        }])->whereBetween('installment_at', [$date->firstOfMonth(), $date->lastOfMonth()])->where('cycle', 'monthly')->get()->toArray();
    }

    private function _processProvisionJournal(LoanInterest $provision)
    {
        $provision = $provision->load('loan');
        $loan = $provision->loan;

        $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);
        // dd($bank);

        $bank_loan_account=  DB::table('bank_coa as b')
                                ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
                                ->where('b.bank_id',$bank->bank_id)
                                ->where('b.unit_id',$bank->unit_id)
                                ->select('b.*','coa.name','coa.code')
                                ->first();

        $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format($loan->principal * $exchangeRate,2,'.','');
        $interest_rate = number_format($loan->interest_rate * $exchangeRate,2,'.','');
        // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

        $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);


        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN INTEREST',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $loan->code],
                ['key'=> 'LOAN NAME','value'=> $loan->name],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $interest_rate],
                // ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
                ['key'=> 'CYCLE','value'=> $provision->cycle],
                ['key'=> 'INSTALLMENT NO','value'=> $provision->installment_no],
                ['key'=> 'INSTALLMENT AT','value'=> $provision->installment_at],
                ['key'=> 'NUMBER OF DAYS','value'=> $provision->num_of_days],
                ['key'=> 'INTEREST AMOUNT','value'=> $provision->interest_amount],
            ],
            'subject_id' => $provision->id,
            'subject_type' => 'loan_interests'
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->stl_interest_acc_id,
            'debit' => $provision->interest_amount,
            'credit' => 0,
            'narration' => "STL INTERESET | MONTHLY INSTALLMENT# " . $provision->installment_no . " :: AT $provision->installment_at @ ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'stl interest provision',
            'source' => $provision->id,
        ]);
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->stl_interest_payable_acc_id,
            'debit' => 0,
            'credit' => $provision->interest_amount,
            'narration' => "STL INTEREST | MONTHLY INSTALLMENT# " . $provision->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'stl interest provision',
            'source' => $provision->id
        ]);

        $this->_financeService->saveLedgerEntries(5, 
                                                date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                                1, 
                                                '', 
                                                "STL INTERESET | MONTHLY INSTALLMENT# $provision->installment_no :: AT $provision->installment_at", 
                                                $item_data,$exchangeRateId, 
                                                0, 
                                                0, 
                                                0, 
                                                $cost_center ? $cost_center->id : null, $json_data);

        $provision->status = LoanInterest::STATUS_PROVISIONED;
        $provision->save();
    }

    public function processQuarterlyInterest(Request $request)
    {
        DB::beginTransaction();
        try {
            if (!$request->has('id') || intval($request->id) == 0) {
                throw new \Exception('Please request with valid loan interest');
            }

            $interestId = intval($request->id);

            $interest = LoanInterest::findOrFail($interestId);

            if ($interest->status != LoanInterest::STATUS_DRAFT) {
                throw new \Exception('This interest amount has already been processed.');
            }

            $interest = $this->_processQuarterlyProvision($interest);

            DB::commit();

            return response()->json(['type' => 'success', 'interest' => $interest->toArray(), 'message' => 'Installment processed successfully'], 200);
        } catch (\Exception $exception) {
            DB::rollBack();

            return response()->json(['message' => $exception->getMessage()], 400);
        }
    }
    
    /**
     * Process Quarterly Interest for STL
     * DEBIT: Interest Payable STL
     * CREDIT: Bank Account
     *
     * @param LoanInterest $interest
     * @return LoanInterest
     */
    private function _processQuarterlyProvision(LoanInterest $interest): LoanInterest {
        $interest = $interest->load('loan');
        $loan = $interest->loan;

        $bank = BankAccount::with('chartOfAccount')->findOrFail($loan->bank_account_id);

        $bank_loan_account=  DB::table('bank_coa as b')
            ->leftJoin('pms.chart_of_accounts as coa','b.stl_acc_id','coa.id')
            ->where('b.bank_id',$bank->bank_id)
            ->where('b.unit_id',$bank->unit_id)
            ->select('b.*','coa.name','coa.code')
            ->first();

        // dd($bank_loan_account);

        $rate = getExchangeRates($loan->currency_id, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
        $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
        $exchangeRate = isset($rate['rates'][$exchangeRateId]['rate']) ? $rate['rates'][$exchangeRateId]['rate'] : 1;

        $principal = number_format($loan->principal * $exchangeRate,2,'.','');
        $interest_rate = number_format($loan->interest_rate * $exchangeRate,2,'.','');
        // $installment_amount = number_format($loan->installment_amount * $exchangeRate,2,'.','');/

        $cost_center = $this->_financeService->cost_center_by_unit_dept($bank->unit_id, auth()->user()->employee['as_department_id']);


        $json_data = (object)[
            'source_point' => 'SHORT TERM LOAN INTEREST | QUARTERLY',
            'show_json_data' => 1,
            'details' => [
                ['key'=> 'LOAN CODE','value'=> $loan->code],
                ['key'=> 'LOAN NAME','value'=> $loan->name],
                ['key'=> 'BANK','value'=> $bank->bank_name],
                ['key'=> 'PRINCIPAL AMOUNT','value'=> $principal],
                ['key'=> 'INTEREST RATE','value'=> $interest_rate],
                // ['key'=> 'TOTAL INSTALLMENT','value'=> $loan->number_of_installments],
                ['key'=> 'DRAW DATE','value'=> $loan->draw_date],
                ['key'=> 'MATURITY DATE','value'=> $loan->maturity_date],
                ['key'=> 'SETTLEMENT DATE','value'=> $loan->satelment_date],
                ['key'=> 'CURRENCY','value'=> optional($loan->currency)->code],
                ['key'=> 'CYCLE','value'=> $interest->cycle],
                ['key'=> 'INSTALLMENT NO','value'=> $interest->installment_no],
                ['key'=> 'INSTALLMENT AT','value'=> $interest->installment_at],
                ['key'=> 'NUMBER OF DAYS','value'=> $interest->num_of_days],
                ['key'=> 'INTEREST AMOUNT','value'=> $interest->interest_amount],
            ],
            'subject_id' => $interest->id,
            'subject_type' => 'loan_interests'
        ];

        $item_data = [];
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank_loan_account->stl_interest_payable_acc_id,
            'debit' => $interest->interest_amount,
            'credit' => 0,
            'narration' => "STL INTEREST | QUARTERLY INSTALLMENT# " . $interest->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]",
            'type' => 'stl interest payment',
            'source' => $interest->id,
        ]);
        array_push($item_data, [
            'cost_centre_id' => $cost_center ? $cost_center->id : null,
            'chart_of_account_id' => $bank->chart_of_account_id,
            'debit' => 0,
            'credit' => $interest->interest_amount,
            'narration' => "STL INTERESET | QUARTERLY INSTALLMENT# " . $interest->installment_no . " :: AT $interest->installment_at FROM ".$bank->chartOfAccount->name." [".$bank->chartOfAccount->code."]",
            'type' => 'stl interest payment',
            'source' => $interest->id
        ]);

        $this->_financeService->saveLedgerEntries(5, 
                                                date('Y-m-d H:i:s',strtotime($loan->draw_date)), 
                                                1, 
                                                '', 
                                                "STL INTEREST | QUARTERLY INSTALLMENT# " . $interest->installment_no . " :: $loan->code @ ".$bank_loan_account->name." [".$bank_loan_account->code."]", 
                                                $item_data,$exchangeRateId, 
                                                0, 
                                                0, 
                                                0, 
                                                $cost_center ? $cost_center->id : null, $json_data);

        $interest->status = LoanInterest::STATUS_PAID;
        $interest->save();

        return $interest;
    }
}
