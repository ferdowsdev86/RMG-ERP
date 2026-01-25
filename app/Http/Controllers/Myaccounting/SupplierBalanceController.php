<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;

use App,DB;
use Illuminate\Support\Facades\Auth;
use DataTables;

class SupplierBalanceController extends Controller
{

    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */
     public function headerColumns($value='')
     {
        return array(
            ['SL', 'SL'],
            ['code', 'code', 'text-center'],
            ['name', 'name', 'text-center'],
            ['phone', 'phone', 'text-center'],
            ['total_bill', 'total_bill', 'text-right'],
            ['bill_paid', 'bill_paid', 'text-right'],
            ['net_bill', 'net_bill', 'text-right'],
            ['advance_paid', 'advance_paid', 'text-right'],
            ['net_due', 'net_due', 'text-right'],
        );
    }

    public function index()
    {
        $date = request()->has('date') && strtotime(request()->get('date')) > 0 ? date('Y-m-d', strtotime(request()->get('date'))) : date('Y-m-d');
        try {
            if (request()->ajax()) {
                return Datatables::of(
                    Supplier::with([
                        'relQuotations.relPurchaseOrder.relPoAttachment',
                        'relPayments',
                        'supplierLedgers'
                    ])
                    ->when(!datatableOrdering(), function($query){
                        return $query->orderby('sup_code', 'asc');
                    })
                )
                ->addIndexColumn()
                ->addColumn('total_bill', function ($supplier) use($date) {
                    $total_bill = $supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance')->sum('bill_amount');
                    return systemMoneyFormat($total_bill);
                })
                ->addColumn('bill_paid', function ($supplier) use($date) {
                    $bill_paid = 0;
                    if($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance')->count() > 0){
                        foreach($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance') as $key => $payment){
                            $bill_paid += $payment->relSupplierLedgers->sum('debit');
                        }
                    }

                    $advanceCleared = 0;
                    if($supplier->purchaseOrderEntries->where('type', 'advance-clearing')->count() > 0){
                        foreach($supplier->purchaseOrderEntries->where('type', 'advance-clearing') as $key => $ent){
                            $advanceCleared += $ent->entry->debit;
                        }
                    }
                    return systemMoneyFormat($bill_paid+$advanceCleared);
                })
                ->addColumn('net_bill', function ($supplier) use($date) {
                    $total_bill = $supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance')->sum('bill_amount');
                    $bill_paid = 0;
                    if($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance')->count() > 0){
                        foreach($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance') as $key => $payment){
                            $bill_paid += $payment->relSupplierLedgers->sum('debit');
                        }
                    }

                    $advanceCleared = 0;
                    if($supplier->purchaseOrderEntries->where('type', 'advance-clearing')->count() > 0){
                        foreach($supplier->purchaseOrderEntries->where('type', 'advance-clearing') as $key => $ent){
                            $advanceCleared += $ent->entry->debit;
                        }
                    }
                    return systemMoneyFormat($total_bill-($bill_paid+$advanceCleared));
                })
                ->addColumn('advance_paid', function ($supplier) use($date) {
                    $advance_paid = 0;
                    if($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', 'po-advance')->count() > 0){
                        foreach($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', 'po-advance') as $key => $payment){
                            $advance_paid += $payment->relSupplierLedgers->sum('debit');
                        }
                    }

                    $advanceCleared = 0;
                    if($supplier->purchaseOrderEntries->where('type', 'advance-clearing')->count() > 0){
                        foreach($supplier->purchaseOrderEntries->where('type', 'advance-clearing') as $key => $ent){
                            $advanceCleared += $ent->entry->debit;
                        }
                    }
                    return systemMoneyFormat($advance_paid-$advanceCleared);
                })
                ->addColumn('net_due', function ($supplier) use($date) {
                    $total_bill = $supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance')->sum('bill_amount');
                    
                    $bill_paid = 0;
                    if($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance')->count() > 0){
                        foreach($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', '!=', 'po-advance') as $key => $payment){
                            $bill_paid += $payment->relSupplierLedgers->sum('debit');
                        }
                    }

                    $advance_paid = 0;
                    if($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', 'po-advance')->count() > 0){
                        foreach($supplier->relPayments->where('transection_date', '<=', $date.' 23:59:59')->where('bill_type', 'po-advance') as $key => $payment){
                            $advance_paid += $payment->relSupplierLedgers->sum('debit');
                        }
                    }

                    return systemMoneyFormat(($total_bill-$bill_paid)-$advance_paid);
                })
                ->rawColumns([])
                ->make(true);
            }

            $data = [
                'title' => 'Supplier Balances',
                'date' => $date,
                'headerColumns' => $this->headerColumns(),
            ];
            return view('accounting.backend.pages.supplierBalance.index', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
