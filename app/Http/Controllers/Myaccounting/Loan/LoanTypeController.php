<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\LoanType;

use App, DB, DataTables;

class LoanTypeController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['name', 'name'],
            ['description', 'desc'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {
        try {
            if (request()->ajax()) {
                return Datatables::of(LoanType::query())
                    ->addIndexColumn()
                    ->addColumn('description', function($type){
                        return $type->desc;
                    })
                    ->addColumn('actions', function($type){
                        $actions = '<a class="btn btn-xs btn-primary mr-1" href="'.url('accounting/loan-types/'.$type->id.'/edit').'"><i class="la la-edit"></i></a>
                                    <a class="btn btn-xs btn-danger" onclick="deleteFromCRUD($(this))" data-src="'.route('accounting.loan-types.destroy', $type->id).'"><i class="la la-trash"></i></a>';
                        
                        return $actions;
                    })
                    ->rawColumns(['description', 'actions'])
                    ->make(true);
            }

            return view('accounting.backend.pages.loans.loanType.index', [
                'title' => 'Loan Types',
                'headerColumns' => $this->headerColumns()
            ]);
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
            'name' => 'required|unique:loan_types',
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
            'name' => 'required|unique:loan_types,name,'.$id,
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
