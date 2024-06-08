<?php

namespace App\Http\Controllers\Pms\Accounts;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\Finance\SupplierPaymentService;

class SupplierPaymentController extends Controller
{
    protected $supplier_payment;
    public function __construct(SupplierPaymentService $supplier_payment)
    {
        $this->supplier_payment = $supplier_payment;
    }

    public function index()
    {
        if(auth()->user()->canany(['Supplier Paymentes'])) {
            $data = $this->supplier_payment->index();
            return view('pms.backend.pages.accounts.supplier-payment-list', compact('data'));
        }else{
            return $this->backWithError('Unauthorized');
        }
    }

    public function billingList(Request $request)
    {
        return response()->json($this->supplier_payment->billingList($request));
    }

    public function store(Request $request)
    {
        return response()->json($this->supplier_payment->store($request));
    }

    public function paymentJournal(Request $request)
    {
        return response()->json($this->supplier_payment->paymentJournal($request));
    }

}
