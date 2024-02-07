<?php

namespace App\Http\Controllers\Myaccounting;

use App;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use \App\Models\PmsModels\Accounts\LoanType;

class LoanTypeController extends Controller
{
    public function index()
    {
        $title = 'List of Loan Type';
        try {
            $data = [
                'title' => $title,
                'loanTypes' => LoanType::all(),
            ];
            return view('accounting.backend.pages.loans.loanType.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $data = [
            'title' => 'New Loan Type',
        ];

        return view('accounting.backend.pages.loans.loanType.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:pms.loan_types',
        ]);

        DB::beginTransaction();
        try{
            LoanType::create($request->all());
            DB::commit();
            return $this->backWithSuccess("Loan Type has been created successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function show($id)
    {

    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Loan Type',
            'loanType' => LoanType::findOrFail($id)
        ];

        return view('accounting.backend.pages.loans.loanType.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:pms.loan_types,name,'.$id,
        ]);

        DB::beginTransaction();
        try{
            $type = LoanType::find($id);
            $type->fill($request->all());
            $type->save();

            DB::commit();
            return $this->backWithSuccess("Loan Type has been updated successfully");
        }catch (\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try{
            $delete = LoanType::find($id)->delete();

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => "Loan Type has been Deleted!"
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
