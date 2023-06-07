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
            ['supplier', 'supplier', 'text-center'],
            ['date', 'date', 'text-center'],
            ['type', 'type', 'text-center'],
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

            $suppliers = Suppliers::where('status', 'Active')->has('supplierLedgers')->get(['id', 'name', 'code']);

            $ledgers = SupplierLedgers::where('supplier_id', $supplier_id)
            ->whereBetween('date', [$from_date, $to_date]);


            if (request()->ajax()) {
                return Datatables::of($ledgers)
                ->addIndexColumn()
                ->addColumn('supplier', function($values){
                    return $values->supplier->name.' ('.$values->supplier->code.')';
                })
                ->filterColumn('supplier', function ($query, $keyword) {
                    return $query->whereHas('supplier', function ($query) use ($keyword) {
                        $query->where('name', 'LIKE', '%' . $keyword . '%')
                              ->orWhere('code', 'LIKE', '%' . $keyword . '%');
                    });
                })
                ->orderColumn('supplier', function ($query, $order) {
                    return pleaseSortMe($query, $order, Suppliers::select('suppliers.name')
                        ->whereColumn('suppliers.id', 'supplier_ledgers.supplier_id')
                        ->take(1)
                    );
                })
                ->editColumn('date', function($values){
                    return date('Y-m-d', strtotime($values->date));
                })
                ->addColumn('type', function($values){
                    return isset(paymentTypes()[$values->payment_type]) ? paymentTypes()[$values->payment_type]['name'] : '';
                })
                ->filterColumn('type', function ($query, $keyword) {
                    return $query->where('payment_type', 'LIKE', '%'.$keyword.'%');
                })
                ->editColumn('opening_balance', function($values){
                    return systemMoneyFormat($values->opening_balance);
                })
                ->editColumn('debit', function($values){
                    return systemMoneyFormat($values->debit);
                })
                ->editColumn('credit', function($values){
                    return systemMoneyFormat($values->credit);
                })
                ->editColumn('closing_balance', function($values){
                    return systemMoneyFormat($values->closing_balance);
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
