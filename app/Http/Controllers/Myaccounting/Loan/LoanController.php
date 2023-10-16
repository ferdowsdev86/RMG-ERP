<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use Carbon\Carbon;
use App, DataTables;

use Illuminate\Http\Request;
use App\Packages\Loan\CreateLoan;
use Illuminate\Pipeline\Pipeline;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Finance\LoanService;
use \App\Models\PmsModels\Accounts\Loan;
use App\Packages\Loan\CalcShortTermLoan;
use App\Packages\Loan\CreateLoanJournal;
use App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\LoanType;
use \App\Models\PmsModels\Accounts\BankAccount;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Packages\Loan\CreateInterestQuarterNMonth;
use App\Packages\Loan\VerifiesInputForShortTermLoan;
use App\Packages\Loan\CreateInstallmentQuarterJournal;
use App\Models\PmsModels\Accounts\LoanInterest;

class LoanController extends Controller
{

    private $_loanService;

    public function __construct(LoanService $loanService)
    {
        $this->_loanService = $loanService;
    }

    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['loan_type', 'loan_type_id'],
            ['bank_account', 'bank_account_id'],
            ['code', 'code', 'text-center'],
            ['name', 'name'],
            ['cycle', 'cycle'],
            ['principal', 'principal', 'text-center'],
            ['interest_rate', 'interest_rate', 'text-center'],
            ['number_of_installments', 'number_of_installments', 'text-center'],
            ['status', 'status', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                return Datatables::of(Loan::query())
                    ->addIndexColumn()
                    ->addColumn('loan_type', function($loan){
                        return $loan->loanType ? $loan->loanType->name : '';
                    })
                    ->addColumn('bank_account', function($loan){
                        return $loan->bankAccount ? $loan->bankAccount->name.' ('.$loan->bankAccount->number.')' : '';
                    })
                    ->editColumn('cycle', function($loan){
                        return ucwords($loan->cycle);
                    })
                    ->editColumn('status', function($loan){
                        return ucwords($loan->status);
                    })
                    ->addColumn('actions', function($loan){
                        $actions = '';
                        if(in_array($loan->status, ['pending', 'denied'])){
                            // $actions .= '<a class="btn btn-xs btn-primary mr-1" href="'.url('accounting/loans/'.$loan->id.'/edit').'"><i class="la la-edit"></i></a>
                            //         <a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.loans.destroy', $loan->id).'"><i class="la la-trash"></i></a><span class="btn btn-xs btn-info" style="margin-left: 5px;" onClick="openViewModal('.$loan->id.')"><i class="la la-eye"></i></span>';
                            $actions .= '<a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.loans.destroy', $loan->id).'"><i class="la la-trash"></i></a><span class="btn btn-xs btn-info" style="margin-left: 5px;" onClick="openViewModal('.$loan->id.')"><i class="la la-eye"></i></span>';
                        }

                        return $actions;
                    })
                    ->rawColumns(['loan_type', 'actions'])
                    ->make(true);
            }

            return view('accounting.backend.pages.loans.loan.index', [
                'title' => 'Loans',
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Loan',
            'loanTypes' => LoanType::all(),
            'bankAccounts' => BankAccount::all(),
            'currencies' => Currency::select('id as value', 'code as label')->get()
        ];

        return view('accounting.backend.pages.loans.loan.create', $data);
    }

    public function store(Request $request)
    {

        $request->validate([
            'code' => 'required|unique:pms.loans',
            'loan_type_id' => 'required',
            'bank_account_id' => 'required',
            'name' => 'required',
            'cycle' => 'required',
            'principal' => 'required',
            'interest_rate' => 'required',
            'number_of_installments' => 'required',
            'installment_amount' => 'required',
            'first_instalment_date' => 'required',
            'interest_calculation_starts_from' => 'required',
        ]);

        if($request->hasfile('attachments')){
            $request->validate([
                'attachments.*' => 'max:10000',
            ]);
        }
        // dd($request->all());
        DB::beginTransaction();
        try{
            if (intval($request->loan_type_id) == 1) {
                $requestFormData = $request->all();
                $pipe = new Pipeline(app());
                return $pipe->send($requestFormData)
                    ->through([
                        VerifiesInputForShortTermLoan::class,
                        CalcShortTermLoan::class,
                        CreateLoan::class,
                        CreateInterestQuarterNMonth::class,
                        CreateLoanJournal::class,
                        // CreateInstallmentQuarterJournal::class
                    ])
                    ->then(function($data) use ($request) {

                        if (isset($data['loan'])) {
                            $attachments = [];
                            if($request->hasfile('attachments')){
                                foreach($request->file('attachments') as $file){
                                    array_push($attachments, $this->fileUpload($file, 'upload/loans'));
                                }
                            }

                            $data['loan']->attachments = json_encode($attachments);
                            $data['loan']->save();
                        }

                        DB::commit();

                        session()->flash('message', "Loan has been saved successfully");
                        session()->flash('alert-type', 'success');
                        return response()->json([
                            'success' => true
                        ]);

                    });
            }elseif (intval($request->loan_type_id) == 3) {
                $result = $this->_loanService->storeLease($request);
                DB::commit();
                if($result)
                {
                    session()->flash('message', "Loan has been saved successfully");
                    session()->flash('alert-type', 'success');
                    return response()->json([
                        'success' => true
                    ]);
                }else{
                    session()->flash('message', "Failed to save!");
                    session()->flash('alert-type', 'error');
                    return response()->json([
                        'success' => false
                    ]);
                }


            }else {
                $loan = Loan::create($request->except(['attachments']));

                $attachments = [];
                if($request->hasfile('attachments')){
                    foreach($request->file('attachments') as $file){
                        array_push($attachments, $this->fileUpload($file, 'upload/loans'));
                    }
                }

                $loan->attachments = json_encode($attachments);
                $loan->save();

                DB::commit();

                session()->flash('message', "Loan has been saved successfully");
                session()->flash('alert-type', 'success');
                return response()->json([
                    'success' => true
                ]);
            }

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
                    ->select('lt.name as loan_type', 'ba.name as benificiary_name', 'ba.number as ac_no', 'ba.bank_name', 'l.code', 'l.name', 'l.cycle', 'l.principal', 'l.interest_rate', 'l.number_of_installments', 'l.installment_amount', 'l.first_instalment_date', 'l.interest_calculation_starts_from', 'l.status', 'l.draw_date', 'l.maturity_date', 'l.satelment_date', 'l.method_actual', 'l.daily_interest_rate', 'l.interest_amount', 'l.currency_id', 'l.purpose', 'c.code as currency')
                    ->join('pms.loan_types as lt', 'lt.id', 'l.loan_type_id')
                    ->join('pms.bank_accounts as ba', 'ba.id', 'l.bank_account_id')
                    ->join('pms.currencies as c', 'c.id', 'l.currency_id')
                    ->where('l.id', $id)
                    ->get()[0];

        $data['loan']->interest_installments = DB::table('pms.fin_stl_interests as fsi')->where('fsi.loan_id', $id)->get()->groupBy('cycle');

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

        return view('accounting.backend.pages.loans.loan.edit', $data);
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

    public function processInterest(Request $request)
    {
        if (!$request->has('month')) {
            throw new \Exception('Month required.');
        }

        DB::beginTransaction();
        $loans = Loan::where('loan_type_id', Loan::TYPE_SHORT_TERM)->get();

        $returnable = [];
        $returnable['loans'] = [];
        foreach ($loans as $loan) {
            $date = Carbon::parse($request->month);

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

                $x = $loan->interests()->create($data);
                if ($x != false && $x instanceof LoanInterest) {
                    $returnable['loans'][] = [
                        'name' => $loan->name,
                        'code' => $loan->code,
                        'installment_no' => $x->installment_no,
                        'interest_amount' => $x->interest_amount,
                        'installment_at' => $x->installment_at,
                        'num_of_days' => $x->num_of_days,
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

                $x = $loan->interests()->create($data);
                if ($x != false && $x instanceof LoanInterest) {
                    $returnable['loans'][] = [
                        'name' => $loan->name,
                        'code' => $loan->code,
                        'installment_no' => $x->installment_no,
                        'interest_amount' => $x->interest_amount,
                        'installment_at' => $x->installment_at,
                        'num_of_days' => $x->num_of_days,
                        'daily_interest_amount' => $loan->daily_interest_rate
                    ];
                }
            }
        }

        DB::commit();

        return response($returnable, 200);
    }
}
