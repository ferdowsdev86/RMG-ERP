<?php

namespace App\Http\Controllers\Myaccounting\Loan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\LoanType;
use \App\Models\PmsModels\Accounts\Loan;
use \App\Models\PmsModels\Accounts\BankAccount;

use App, DB, DataTables;

class LoanPaymentController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'],
            ['status', 'status', 'text-center'],
            ['actions', 'actions', 'text-center']
        );
    }

    public function index()
    {
       return back();
    }

    public function create()
    {
       
    }

    public function store(Request $request)
    {
        
    }

    public function show($id)
    {
        
    }

    public function edit($id)
    {
       
    }

    public function update(Request $request, $id)
    {
        
    }

    public function destroy($id)
    {

    }
}
