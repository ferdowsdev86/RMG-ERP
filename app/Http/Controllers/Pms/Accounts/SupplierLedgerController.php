<?php

namespace App\Http\Controllers\Pms\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use DB;
use Auth;
use App;
use DataTables;

class SupplierLedgerController extends Controller
{
    /**
     * Set global data table headers.
     *
     * @return headerColumns
     */

    public function headerColumns($value='')
    {
        $rows =  array(
            ['SL', 'SL'],
            ['date', 'date'],
            ['type', 'type'],
            ['payment_details', 'payment_details', 'text-left'],
            ['notes', 'notes', 'text-left'], 
            ['opening_balance', 'opening_balance', 'text-right'],
            ['debit', 'debit', 'text-right'], 
            ['credit', 'credit', 'text-right'],
            ['closing_balance', 'closing_balance', 'text-right']
        );
        return $rows;
    }

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $from_date = request()->has('from_date') && !empty(request()->get('from_date')) ? date("Y-m-d", strtotime(request()->get('from_date'))) : date("Y-m-d", strtotime(date('Y-m-01')));
            $to_date = request()->has('to_date') && !empty(request()->get('to_date')) ? date("Y-m-d", strtotime(request()->get('to_date'))) : date("Y-m-d", strtotime(date('Y-m-t')));
            $supplier_id = request()->has('supplier_id') ? request()->get('supplier_id') : null;
            $selected_supplier = Suppliers::find($supplier_id);

            $suppliers = Suppliers::where('status', 'Active')->has('supplierLedgers')->get(['id', 'name']);

            $ledgers = SupplierLedgers::where('supplier_id', $supplier_id)
            ->whereBetween('date', [$from_date, $to_date]);


            if (request()->ajax()) {
                return Datatables::of($ledgers)
                ->addIndexColumn()
                ->editColumn('date', function($values){
                    return date('d-M-Y', strtotime($values->date));
                })
                ->addColumn('type', function($values){
                    return isset(paymentTypes()[$values->payment_type]) ? paymentTypes()[$values->payment_type]['name'] : '';
                })
                ->filterColumn('type', function ($query, $keyword) {
                    return $query->where('payment_type', 'LIKE', '%'.$keyword.'%');
                })
                
                ->editColumn('opening_balance', function($values){
                    return systemDoubleValue($values->opening_balance, 2);
                })
                ->editColumn('debit', function($values){
                    return systemDoubleValue($values->debit, 2);
                })
                ->editColumn('credit', function($values){
                    return systemDoubleValue($values->credit, 2);
                })
                ->editColumn('closing_balance', function($values){
                    return systemDoubleValue($values->closing_balance, 2);
                })
                ->rawColumns(['date','opening_balance','debit','credit','closing_balance'])
                ->make(true);
            }

            $data = [
                'title' => 'Supplier Ledger',
                'from_date' => $from_date,
                'to_date' => $to_date,
                'supplier_id' => $supplier_id,
                'chooseSuppliers' => $suppliers,
                'selected_supplier' => $selected_supplier,
                'headerColumns' => $this->headerColumns()
            ];

            return view('pms.backend.pages.accounts.supplier-ledger-list', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }
}
