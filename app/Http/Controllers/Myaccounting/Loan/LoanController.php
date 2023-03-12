<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\LoanType;
use \App\Models\PmsModels\Accounts\Loan;
use \App\Models\PmsModels\Accounts\BankAccount;

use App, DB, DataTables;

class LoanController extends Controller
{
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
                            $actions .= '<a class="btn btn-xs btn-primary mr-1" href="'.url('accounting/loans/'.$loan->id.'/edit').'"><i class="la la-edit"></i></a>
                                    <a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.loans.destroy', $loan->id).'"><i class="la la-trash"></i></a>';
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
        ];

        return view('accounting.backend.pages.loans.loan.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:loans',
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

        DB::beginTransaction();
        try{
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
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        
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
            'code' => 'required|unique:loans,code,'.$id,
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
}
