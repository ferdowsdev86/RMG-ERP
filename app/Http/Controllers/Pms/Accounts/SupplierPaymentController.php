<?php

namespace App\Http\Controllers\Pms\Accounts;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderAttachment;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\CurrencyType;
use App\Models\PmsModels\Accounts\Currency;
use DB;
use Auth;
use App;
use DataTables;

class SupplierPaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            $supplier_id = request()->has('supplier_id') ? request()->get('supplier_id') : null;
            $bill_type = request()->has('bill_type') ? request()->get('bill_type') : null;
            $currency_id = request()->has('currency_id') ? request()->get('currency_id') : null;

            $suppliers = Suppliers::where('status', 'Active')->has('relPayments')->get(['id', 'name']);
            $currencyTypes = CurrencyType::with(['currencies'])->get();

            $purchaseOrder = PurchaseOrder::with([
                'Unit',
                'relQuotation',
                'relQuotation.relSuppliers',
                'relQuotation.exchangeRate.currency',
                'relSupplierPayments.relSupplierLedgers',
                'purchaseOrderEntries.entry',
                'relGoodReceiveNote.billingChallan.relPurchaseOrderAttachment'
            ])
            ->where('is_send','yes')
            ->whereHas('relQuotation.exchangeRate',function ($query) use($currency_id){
                $query->where('currency_id', $currency_id);
            })
            ->whereHas('relSupplierPayments',function ($query){
                $query->whereRaw('purchase_orders.id=supplier_payments.purchase_order_id');
            })
            ->when(!empty($supplier_id), function($query) use($supplier_id){
                return $query->whereHas('relQuotation', function($query) use($supplier_id){
                    return $query->where('supplier_id', $supplier_id);
                });
            })
            ->when(!empty($bill_type), function($query) use($bill_type){
                return $query->whereHas('relSupplierPayments', function($query) use($bill_type){
                    return $query->where('bill_type', $bill_type);
                });
            })
            ->paginate(100);

            $poPaymentDetails = [];
            $paymentDetails = [];
            if($purchaseOrder->count() > 0){
                foreach($purchaseOrder as $key => $po){
                    $payments = $po->relSupplierPayments->where('status', 'audited')
                    ->when(!empty($bill_type), function($query) use($bill_type) {
                        return $query->where('bill_type', $bill_type);
                    });
                    $count = 0;
                    $totalPaid = 0;
                    $advancePaid = 0;
                    if($payments->count() > 0){
                        foreach($payments as $key => $payment){
                            $paidAmount = $payment->relSupplierLedgers->sum('debit');
                            $totalPaid += $paidAmount;

                            $billAmount = ($payment->bill_type == "po-advance" ? $payment->pay_amount : $payment->bill_amount);

                            if($billAmount-$paidAmount > 0){
                                $count++;
                            }

                            if($payment->bill_type == "po-advance" && $payment->status == "audited"){
                                $advancePaid += $paidAmount;
                            }

                            $grnAmount = 0;
                            if($po->relGoodReceiveNote->count() > 0){
                                foreach($po->relGoodReceiveNote as $key => $grn){
                                    if(isset($grn->billingChallan->relPurchaseOrderAttachment->purchase_order_id) && $grn->billingChallan->relPurchaseOrderAttachment->purchase_order_id == $po->id && $grn->billingChallan->relPurchaseOrderAttachment->goods_received_note_id == $payment->goods_received_note_id && $grn->billingChallan->relPurchaseOrderAttachment->bill_type == $payment->bill_type){
                                        $grnAmount += $grn->gross_price;
                                    }
                                }
                            }

                            $paymentDetails[$payment->id] = [
                                'grn-amount' => $grnAmount,
                                'paid-amount' => $paidAmount,
                                'bill-amount' => ($payment->bill_type == "po-advance" ? $payment->pay_amount : $payment->bill_amount),
                                'readonly' => ($payment->bill_type == "po-advance" ? true : false),
                            ];
                        }
                    }

                    if($count > 0 && $payments->count() > 0 && ($po->gross_price-$totalPaid) > 0){
                        array_push($poPaymentDetails, [
                            'purchase_order' => $po,
                            'payments' => $payments,
                            'count' => $count,
                            'total-paid' => $totalPaid,
                            'advance-paid' => $advancePaid,
                            'po-due' => $po->gross_price-$totalPaid,
                            'advance-cleared' => $po->purchaseOrderEntries->where('type', 'advance-clearing')->sum('debit'),
                        ]);
                    }
                }
            }

            $data = [
                'title' => 'Supplier Payments',
                'supplier_id' => $supplier_id,
                'bill_type' => $bill_type,
                'suppliers' => $suppliers,
                'currencyTypes' => $currencyTypes,
                'currency' => Currency::find($currency_id),
                'purchaseOrder' => $purchaseOrder,
                'poPaymentDetails' => $poPaymentDetails,
                'paymentDetails' => $paymentDetails,
            ];

            return view('pms.backend.pages.accounts.supplier-payment-list', $data);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function billingListHeaderColumns($value='')
    {
        return array(
            ['SL', 'SL', 'text-center'],
            ['PO_date', 'PO_date', 'text-center'],
            ['supplier', 'supplier', 'text-center'],
            ['reference', 'reference', 'text-center'],
            ['PO_qty', 'PO_qty', 'text-right'],
            ['currency', 'currency', 'text-center'],
            ['PO_amount', 'PO_amount', 'text-right'],
            ['GRN_qty', 'GRN_qty', 'text-right'],
            ['GRN_amount', 'GRN_amount', 'text-right'],
            ['bill_amount', 'bill_amount', 'text-right'],
            ['paid_amount', 'paid_amount', 'text-right'],
            ['receive_status', 'receive_status', 'text-center'],
            ['invoice', 'invoice', 'text-center'],
            ['vat', 'vat', 'text-center'],
            ['options', 'options', 'text-center'],
        );
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function billingList()
    {
        try{
            $purchaseOrders = PurchaseOrder::with([
                'relPurchaseOrderItems',
                'relGoodReceiveNote.relGoodsReceivedItems',
                'relPoAttachment',
                'relQuotation.relSuppliers',
                'relQuotation.exchangeRate.currency',
                'relGoodsReceivedItemStockIn',
                'relSupplierPayments'
            ])
            ->where('is_send','yes')
            ->whereHas('relGoodReceiveNote',function ($query){
                $query->whereRaw('purchase_orders.id=goods_received_notes.purchase_order_id');
            })
            ->has('relPoAttachment');
            // ->whereHas('relPoAttachment',function ($query){
            //     $query->where('status','approved');
            // });

            if (request()->ajax()) {
                return DataTables::of($purchaseOrders)
                    ->addIndexColumn()
                    ->addColumn('PO_date', function($po){
                        return isset($po->po_date) ? date('Y-m-d', strtotime($po->po_date)) : '';
                    })
                    ->filterColumn('PO_date', function ($query, $keyword) {
                        return $query->where('po_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('supplier', function($po){
                        return isset($po->relQuotation->relSuppliers->name)?$po->relQuotation->relSuppliers->name.' ('.$po->relQuotation->relSuppliers->code.')':'';
                    })
                    ->filterColumn('supplier', function ($query, $keyword) {
                        return $query->whereHas('relQuotation.relSuppliers', function($query) use($keyword){
                            return $query->where(function($query) use($keyword){
                                return $query->where('name', 'LIKE', '%'.$keyword.'%')
                                             ->orWhere('code', 'LIKE', '%'.$keyword.'%');
                            });
                        });
                    })
                    ->addColumn('reference', function($po){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show',$po->id).'">'.$po->reference_no.'</a>';
                    })
                    ->filterColumn('reference', function ($query, $keyword) {
                        return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('PO_qty', function($po){
                        return $po->relPurchaseOrderItems->sum('qty');
                    })
                    ->addColumn('currency', function($po){
                        return $po->relQuotation->exchangeRate->currency->name;
                    })
                    ->filterColumn('currency', function ($query, $keyword) {
                        return $query->whereHas('relQuotation.exchangeRate.currency', function($query) use($keyword){
                            return $query->where(function($query) use($keyword){
                                return $query->where('name', 'LIKE', '%'.$keyword.'%');
                            });
                        });
                    })
                    ->addColumn('PO_amount', function($po){
                        return systemMoneyFormat($po->gross_price);
                    })
                    ->filterColumn('PO_amount', function ($query, $keyword) {
                        return $query->where('gross_price', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('GRN_qty', function($po){
                        if (isset($po->relGoodReceiveNote[0])){
                            $po->relGoodReceiveNote->each(function ($item,$i){
                                $item['grn_qty'] = $item->relGoodsReceivedItems->sum('qty');
                            });
                            return $po->relGoodReceiveNote->sum('grn_qty');
                        }
                    })
                    ->addColumn('GRN_amount', function($po){
                        if(isset($po->relGoodsReceivedItemStockIn[0])){
                            return systemMoneyFormat($po->relGoodsReceivedItemStockIn->where('is_grn_complete', 'yes')->sum('total_amount'));
                        }
                    })
                    ->addColumn('bill_amount', function($po){
                        $bill_amount = $po->relPoAttachment->sum('bill_amount');
                        if($bill_amount > 0){
                            return systemMoneyFormat($bill_amount);
                        }else{
                            return 'Not Updated Yet';
                        }
                    })
                    ->addColumn('paid_amount', function($po){
                        return systemMoneyFormat($po->relSupplierPayments->sum('pay_amount'));
                    })
                    ->addColumn('receive_status', function($po){
                        $total_grn_qty = 0;
                        if (isset($po->relGoodReceiveNote[0])){
                            $po->relGoodReceiveNote->each(function ($item,$i){
                                $item['grn_qty']= $item->relGoodsReceivedItems->sum('qty');
                            });
                            $total_grn_qty = $po->relGoodReceiveNote->sum('grn_qty');
                        }
                        if($po->relPurchaseOrderItems->sum('qty') == $total_grn_qty){
                            return '<button class="btn btn-success btn-xs">Full Received</button>';
                        }else{
                            return '<button class="btn btn-warning btn-xs">Partial Received</button>';
                        }
                    })
                    ->addColumn('invoice', function($po){
                        $invoice = $po->relPoAttachment->where('bill_type','po');
                        if(isset($invoice[0]->invoice_file)){
                            return '<a href="'.asset($invoice[0]->invoice_file).'" target="__blank" class="btn btn-success btn-xs">
                                <i class="las la-eye">Invoice</i>
                            </a>';
                        }
                    })
                    ->addColumn('vat', function($po){
                        $vat = $po->relPoAttachment->where('bill_type','po');
                        if(isset($vat[0]->vat_challan_file)){
                            return '<a href="'.asset($vat[0]->vat_challan_file).'" target="__blank" class="btn btn-success btn-xs">
                                <i class="las la-eye">Vat</i>
                            </a>';
                        }
                    })
                    ->addColumn('options', function($po){
                        return view('pms.backend.pages.accounts.billing-list-options', [
                            'po' => $po
                        ])->render();
                    })
                    ->rawColumns(['reference', 'receive_status', 'invoice', 'vat', 'status', 'options'])
                    ->toJson();
            }

            return view('pms.backend.pages.accounts.billing-list', [
                'title' => "Billing List",
                'headerColumns' => $this->billingListHeaderColumns()
            ]);
        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }

    public function advanceBillingList()
    {
        try{
            $purchaseOrders = PurchaseOrder::with([
                'relPurchaseOrderItems',
                'relGoodReceiveNote.relGoodsReceivedItems',
                'relPoAttachment',
                'relQuotation.relSupplierPaymentTerm',
                'relQuotation.relSuppliers',
                'relQuotation.exchangeRate.currency',
                'relGoodsReceivedItemStockIn',
                'relSupplierPayments'
            ])
            // ->where('is_send','yes')
            // ->whereHas('relGoodReceiveNote',function ($query){
            //     $query->whereRaw('purchase_orders.id=goods_received_notes.purchase_order_id');
            // })
            ->whereHas('relQuotation.relSupplierPaymentTerm',function ($query){
                $query->where('payment_term_id',1);
            })
            ->has('relPoAttachment');
            // ->whereHas('relPoAttachment',function ($query){
            //     $query->where('status','approved');
            // });

            if (request()->ajax()) {
                return DataTables::of($purchaseOrders)
                    ->addIndexColumn()
                    ->addColumn('PO_date', function($po){
                        return isset($po->po_date) ? date('Y-m-d', strtotime($po->po_date)) : '';
                    })
                    ->filterColumn('PO_date', function ($query, $keyword) {
                        return $query->where('po_date', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('supplier', function($po){
                        return isset($po->relQuotation->relSuppliers->name)?$po->relQuotation->relSuppliers->name.' ('.$po->relQuotation->relSuppliers->code.')':'';
                    })
                    ->filterColumn('supplier', function ($query, $keyword) {
                        return $query->whereHas('relQuotation.relSuppliers', function($query) use($keyword){
                            return $query->where(function($query) use($keyword){
                                return $query->where('name', 'LIKE', '%'.$keyword.'%')
                                             ->orWhere('code', 'LIKE', '%'.$keyword.'%');
                            });
                        });
                    })
                    ->addColumn('reference', function($po){
                        return '<a href="javascript:void(0)" class="btn btn-link" onclick="purchaseOrderDetails($(this))" data-src="'.route('pms.purchase.order-list.show',$po->id).'">'.$po->reference_no.'</a>';
                    })
                    ->filterColumn('reference', function ($query, $keyword) {
                        return $query->where('reference_no', 'LIKE', '%'.$keyword.'%');
                    })
                    ->addColumn('PO_qty', function($po){
                        return $po->relPurchaseOrderItems->sum('qty');
                    })
                    ->addColumn('currency', function($po){
                        return $po->relQuotation->exchangeRate->currency->name;
                    })
                    ->filterColumn('currency', function ($query, $keyword) {
                        return $query->whereHas('relQuotation.exchangeRate.currency', function($query) use($keyword){
                            return $query->where(function($query) use($keyword){
                                return $query->where('name', 'LIKE', '%'.$keyword.'%');
                            });
                        });
                    })
                    ->addColumn('PO_amount', function($po){
                        return systemMoneyFormat($po->gross_price);
                    })
                    ->filterColumn('PO_amount', function ($query, $keyword) {
                        return $query->where('gross_price', 'LIKE', '%'.$keyword.'%');
                    })
                    // ->addColumn('GRN_qty', function($po){
                    //     if (isset($po->relGoodReceiveNote[0])){
                    //         $po->relGoodReceiveNote->each(function ($item,$i){
                    //             $item['grn_qty'] = $item->relGoodsReceivedItems->sum('qty');
                    //         });
                    //         return $po->relGoodReceiveNote->sum('grn_qty');
                    //     }
                    // })
                    // ->addColumn('GRN_amount', function($po){
                    //     if(isset($po->relGoodsReceivedItemStockIn[0])){
                    //         return systemMoneyFormat($po->relGoodsReceivedItemStockIn->where('is_grn_complete', 'yes')->sum('total_amount'));
                    //     }
                    // })
                    ->addColumn('advance_percentage', function($po){
                        return $po->relQuotation->relSupplierPaymentTerm->payment_percent.'%';
                    })
                    ->addColumn('bill_amount', function($po){
                        $bill_amount = $po->relPoAttachment->sum('bill_amount');
                        $percentage = $po->relQuotation->relSupplierPaymentTerm->payment_percent;
                        $bill_amount = $bill_amount * ($percentage > 0 ? $percentage/100 : 0);
                        if($bill_amount > 0){
                            return systemMoneyFormat($bill_amount);
                        }else{
                            return 'Not Updated Yet';
                        }
                    })
                    // ->addColumn('paid_amount', function($po){
                    //     return systemMoneyFormat($po->relSupplierPayments->sum('pay_amount'));
                    // })
                    ->addColumn('receive_status', function($po){
                        $total_grn_qty = 0;
                        if (isset($po->relGoodReceiveNote[0])){
                            $po->relGoodReceiveNote->each(function ($item,$i){
                                $item['grn_qty']= $item->relGoodsReceivedItems->sum('qty');
                            });
                            $total_grn_qty = $po->relGoodReceiveNote->sum('grn_qty');
                        }
                        if($po->relPurchaseOrderItems->sum('qty') == $total_grn_qty){
                            return '<button class="btn btn-success btn-xs">Full Received</button>';
                        }else{
                            return '<button class="btn btn-warning btn-xs">Partial Received</button>';
                        }
                    })
                    ->addColumn('invoice', function($po){
                        $invoice = $po->relPoAttachment->where('bill_type','po');
                        if(isset($invoice[0]->invoice_file)){
                            return '<a href="'.asset($invoice[0]->invoice_file).'" target="__blank" class="btn btn-success btn-xs">
                                <i class="las la-eye">Invoice</i>
                            </a>';
                        }
                    })
                    ->addColumn('vat', function($po){
                        $vat = $po->relPoAttachment->where('bill_type','po');
                        if(isset($vat[0]->vat_challan_file)){
                            return '<a href="'.asset($vat[0]->vat_challan_file).'" target="__blank" class="btn btn-success btn-xs">
                                <i class="las la-eye">Vat</i>
                            </a>';
                        }
                    })
                    ->addColumn('options', function($po){
                        return view('pms.backend.pages.accounts.billing-list-options', [
                            'po' => $po
                        ])->render();
                    })
                    ->rawColumns(['reference', 'receive_status', 'invoice', 'vat', 'status', 'options'])
                    ->toJson();
            }

            return view('pms.backend.pages.accounts.advance-billing-list', [
                'title' => "Billing List",
                'headerColumns' => [
                    ['SL', 'SL', 'text-center'],
                    ['PO_date', 'PO_date', 'text-center'],
                    ['supplier', 'supplier', 'text-center'],
                    ['reference', 'reference', 'text-center'],
                    ['PO_qty', 'PO_qty', 'text-right'],
                    ['currency', 'currency', 'text-center'],
                    ['PO_amount', 'PO_amount', 'text-right'],
                    // ['GRN_qty', 'GRN_qty', 'text-right'],
                    // ['GRN_amount', 'GRN_amount', 'text-right'],
                    ['advance_percentage', 'advance_percentage', 'text-right'],
                    ['bill_amount', 'bill_amount', 'text-right'],
                    ['receive_status', 'receive_status', 'text-center'],
                    ['invoice', 'invoice', 'text-center'],
                    ['vat', 'vat', 'text-center'],
                    ['options', 'options', 'text-center'],
                ]
            ]);
        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }

    public function poInvoiceList($id)
    {
        try{

            $title="Purchase Order Wise Challan List";

            $purchaseOrder = PurchaseOrder::findOrFail($id);
            $currency = $purchaseOrder->relQuotation->exchangeRate->currency->code;

            return view('pms.backend.pages.accounts.po-invoice-list',compact('title','purchaseOrder', 'currency'));
        }catch(\Throwable $th){
            return $this->backWithWarning($th->getMessage());
        }
    }

    /**
     * Display the specified resource.Purchase order wise ledger generate
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    // public function ledgerPOWiseGenerate(Request $request)
    // {
    //     $payments= SupplierPayment::where([
    //         'purchase_order_id' => $request->id,
    //         'status' => 'audited',
    //         ['bill_amount', '>', 0]
    //     ])->get();

    //     DB::beginTransaction();
    //     try{
    //         if(isset($payments[0])){
    //             foreach($payments as $key => $payment){
    //                 $supplierOpeningBalance = supplierOpeningBalance($payment->supplier_id);

    //                 SupplierLedgers::updateOrCreate([
    //                     'supplier_payment_id' => $payment->id
    //                 ], [
    //                     'date' => date('Y-m-d'),
    //                     'opening_balance' => $supplierOpeningBalance['balance'],
    //                     'debit' => $payment->bill_amount,
    //                     'credit' =>  $payment->pay_amount,
    //                     'closing_balance' => ($supplierOpeningBalance['balance']+$payment->bill_amount)-$payment->pay_amount
    //                 ]);

    //                 $payment->status = 'approved';
    //                 $payment->save();
    //             }

    //             DB::commit();
    //             return response()->json([
    //                 'success' => true,
    //                 'new_text' => "Ledger Generated",
    //                 'message' => "Ledger Generate Successfully"
    //             ]);
    //         }

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Data not found!'
    //         ]);
    //     }catch(\Throwable $th){
    //         DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => $th->getMessage()
    //         ]);
    //     }
    // }

    // public function ledgerGenerate(Request $request)
    // {
    //     $supplier_payment= SupplierPayment::findOrFail($request->id);
    //     DB::beginTransaction();
    //     try{

    //         if (isset($supplier_payment->id)) {
    //             $supplierOpeningBalance = supplierOpeningBalance($supplier_payment->supplier_id);

    //             SupplierLedgers::create([
    //                 'supplier_payment_id' => $supplier_payment->id,
    //                 'date' => date('Y-m-d'),
    //                 'opening_balance' => $supplierOpeningBalance['balance'],
    //                 'debit' => $supplier_payment->bill_amount,
    //                 'credit' =>  $supplier_payment->pay_amount,
    //                 'closing_balance' => ($supplierOpeningBalance['balance']+$supplier_payment->bill_amount)-$supplier_payment->pay_amount
    //             ]);

    //             $supplier_payment->status = 'approved';
    //             $supplier_payment->save();

    //               DB::commit();

    //             return response()->json([
    //                 'success' => true,
    //                 'new_text' => "Ledger Generated",
    //                 'message' => "Ledger Generate Successfully"
    //             ]);
    //         }

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Data not found!'
    //         ]);


    //     }catch(\Throwable $th){
    //          DB::rollback();
    //         return response()->json([
    //             'success' => false,
    //             'message' => $th->getMessage()
    //         ]);
    //     }
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'payment_id' => 'required',
            'payment_id.*' => 'required',
            'pay_amount' => 'required',
            'pay_amount.*' => 'required',
        ]);

        DB::beginTransaction();
        try{
            $purchase_order_id = [];
            $amounts = [];
            $payments = SupplierPayment::whereIn('id', $request->payment_id)->get();
            if(isset($payments[0])){
                foreach($payments as $key => $payment){
                    if(isset($request->pay_amount[$payment->id])){

                        $paid_amount = DB::table('pms.supplier_ledgers')->where('supplier_payment_id', $payment->id)->sum('debit')+DB::table('pms.supplier_ledgers')->where('supplier_payment_id', $payment->id)->sum('credit');
                        $bill_amount = ($payment->bill_type == "po-advance" ? $payment->pay_amount : $payment->bill_amount);
                        $due_amount = $bill_amount-$paid_amount;
                        $pay_amount = $request->pay_amount[$payment->id]-(isset($request->clearing_amounts[$payment->id]) ? $request->clearing_amounts[$payment->id] : 0);

//                        Supplier Payment
                        // return [
                        //     'clear' => isset($request->clearing_amounts[$payment->id]) ? $request->clearing_amounts[$payment->id] : 0,
                        //     'paid_amount' => $paid_amount,
                        //     'bill_amount' => $bill_amount,
                        //     'due_amount' => $due_amount,
                        //     'pay_amount' => $pay_amount,
                        // ];

                        if($pay_amount <= $due_amount){
                            $payment->pay_amount = $paid_amount+$pay_amount;
                            $payment->save();

                            saveSupplierLedger($payment->supplier_id, date('Y-m-d', strtotime($payment->transection_date)), $pay_amount, 0, $request->payment_type, $request->payment_details, 'Supplier Payment :: '.ucwords($payment->bill_type), ($request->payment_type == 'cash' ? 0 : $request->bank_account_id), $payment->id);

                            if($payment->bill_type == "po-advance"){
                                $this->processAdvancePayment($payment, $pay_amount, $request->payment_type, $request->bank_account_id, $request->chart_of_account_id);
                            }else{
                                $this->processPOPayment($payment, $pay_amount, $request->payment_type, $request->bank_account_id, $request->chart_of_account_id, isset($request->advance_clearings[$payment->id]) ? $request->advance_clearings[$payment->id] : 0, isset($request->clearing_amounts[$payment->id]) ? $request->clearing_amounts[$payment->id] : 0);
                            }
                        }
                    }
                }
            }

            DB::commit();
            return $this->backWithSuccess('Payment has been proessed Successfully.');
        }catch(\Throwable $th){
            DB::rollback();
            return $this->backWithError($th->getMessage());
        }
    }

    public function processAdvancePayment($payment, $pay_amount, $payment_type, $bank_account_id, $chart_of_account_id)
    {
        $debit_account = (isset($payment->relSupplier->advance_account_id) && $payment->relSupplier->advance_account_id > 0 ? $payment->relSupplier->advance_account_id : accountDefaultSettings()['supplier_advance_account']);
        $credit_account = $chart_of_account_id;
        if($payment_type == 'cash'){
            $credit_account = accountDefaultSettings()['cash_in_hand_account'];
        }elseif($payment_type == 'cheque'){
            $bankAccount = BankAccount::find($bank_account_id);
            if(isset($bankAccount->chart_of_account_id) && $bankAccount->chart_of_account_id > 0){
                $credit_account = $bankAccount->chart_of_account_id;
            }else{
                $credit_account = accountDefaultSettings()['bank_account'];
            }
        }

        $items = array([
            'cost_centre_id' => 2,
            'chart_of_account_id' => $debit_account,
            'debit' => $pay_amount,
            'credit' => 0,
            'narration' => 'Supplier Advance Payment :: Advance Debit',
        ],[
            'cost_centre_id' => 2,
            'chart_of_account_id' => $credit_account,
            'debit' => 0,
            'credit' => $pay_amount,
            'narration' => 'Supplier Advance Payment :: '.ucwords(str_replace('-', ' ', $payment_type)).' Credit',
        ]);
        $entry = saveLedgerEntries(4, date('Y-m-d H:i:s'), 1, '', 'Supplier Advance', $items, $payment->relPurchaseOrder->relQuotation->exchange_rate_id);
        savePOEntry($entry, $payment->purchase_order_id, 'advance');
    }

    public function processPOPayment($payment, $pay_amount, $payment_type, $bank_account_id, $chart_of_account_id, $advance_clearings = 0, $clearing_amounts = 0)
    {
        // $poAdvance = poAdvance($payment->purchase_order_id);
        // $advancePaid = Entry::whereHas('purchaseOrder', function($query) use($payment){
        //     return $query->where([
        //         'purchase_order_id' => $payment->purchase_order_id,
        //         'type' => 'advance',
        //     ]);
        // })->sum('debit');
        // $advanceForClearing = 0;
        // if($advancePaid > 0){
        //     $cleared = Entry::whereHas('purchaseOrder', function($query) use($payment){
        //         return $query->where([
        //             'purchase_order_id' => $payment->purchase_order_id,
        //             'type' => 'advance-clearing',
        //         ]);
        //     })->sum('debit');
        //     $yetToClearing = $advancePaid-$cleared;

        //     $pay_percentage = ($pay_amount > 0 ? ($pay_amount*100/$poAdvance['gross_price']) : 0);
        //     $advanceForClearing = ($pay_percentage > 0 ? ($poAdvance['advance']*($pay_percentage/100)) : 0);
        //     $advanceForClearing = ($yetToClearing >= $advanceForClearing ? $advanceForClearing : 0);
        //     if($advanceForClearing > 0){
        //         $debit_account = (isset($payment->relSupplier->payable_account_id) && $payment->relSupplier->payable_account_id > 0 ? $payment->relSupplier->payable_account_id : accountDefaultSettings()['supplier_payable_account']);
        //         $credit_account = (isset($payment->relSupplier->advance_account_id) && $payment->relSupplier->advance_account_id > 0 ? $payment->relSupplier->advance_account_id : accountDefaultSettings()['supplier_advance_account']);

        //         $items = array([
        //             'cost_centre_id' => 2,
        //             'chart_of_account_id' => $debit_account,
        //             'debit' => $advanceForClearing,
        //             'credit' => 0,
        //             'narration' => 'Advance Clearing :: Payable Debit',
        //         ],[
        //             'cost_centre_id' => 2,
        //             'chart_of_account_id' => $credit_account,
        //             'debit' => 0,
        //             'credit' => $advanceForClearing,
        //             'narration' => 'Advance Clearing :: Advance Credit',
        //         ]);
        //         $entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Advance Clearing', $items, 3);
        //         savePOEntry($entry, $payment->purchase_order_id, 'advance-clearing');
        //     }
        // }

        if($advance_clearings == 1 && $clearing_amounts > 0){
            $poAdvance = poAdvance($payment->purchase_order_id);
            $advancePaid = Entry::whereHas('purchaseOrder', function($query) use($payment){
                return $query->where([
                    'purchase_order_id' => $payment->purchase_order_id,
                    'type' => 'advance',
                ]);
            })->sum('debit');
            if($advancePaid > 0){
                $debit_account = (isset($payment->relSupplier->payable_account_id) && $payment->relSupplier->payable_account_id > 0 ? $payment->relSupplier->payable_account_id : accountDefaultSettings()['supplier_payable_account']);
                $credit_account = (isset($payment->relSupplier->advance_account_id) && $payment->relSupplier->advance_account_id > 0 ? $payment->relSupplier->advance_account_id : accountDefaultSettings()['supplier_advance_account']);

                $items = array([
                    'cost_centre_id' => 2,
                    'chart_of_account_id' => $debit_account,
                    'debit' => $clearing_amounts,
                    'credit' => 0,
                    'narration' => 'Advance Clearing :: Payable Debit',
                ],[
                    'cost_centre_id' => 2,
                    'chart_of_account_id' => $credit_account,
                    'debit' => 0,
                    'credit' => $clearing_amounts,
                    'narration' => 'Advance Clearing :: Advance Credit',
                ]);
                $entry = saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Advance Clearing', $items,  $payment->relPurchaseOrder->relQuotation->exchange_rate_id);
                savePOEntry($entry, $payment->purchase_order_id, 'advance-clearing');
            }
        }

        $debit_account = (isset($payment->relSupplier->payable_account_id) && $payment->relSupplier->payable_account_id > 0 ? $payment->relSupplier->payable_account_id : accountDefaultSettings()['supplier_payable_account']);
        $credit_account = $chart_of_account_id;
        if($payment_type == 'cash'){
            $credit_account = accountDefaultSettings()['cash_in_hand_account'];
        }elseif($payment_type == 'cheque'){
            $bankAccount = BankAccount::find($bank_account_id);
            if(isset($bankAccount->chart_of_account_id) && $bankAccount->chart_of_account_id > 0){
                $credit_account = $bankAccount->chart_of_account_id;
            }else{
                $credit_account = accountDefaultSettings()['bank_account'];
            }
        }

        $items = array([
            'cost_centre_id' => 2,
            'chart_of_account_id' => $debit_account,
            'debit' => $pay_amount-($advance_clearings == 1 ? $clearing_amounts : 0),
            'credit' => 0,
            'narration' => 'Supplier Payment :: Payable Debit',
        ],[
            'cost_centre_id' => 2,
            'chart_of_account_id' => $credit_account,
            'debit' => 0,
            'credit' => $pay_amount-($advance_clearings == 1 ? $clearing_amounts : 0),
            'narration' => 'Supplier Payment :: '.ucwords(str_replace('-', ' ', $payment_type)).' Credit',
        ]);
        $entry = saveLedgerEntries(4, date('Y-m-d H:i:s'), 1, '', 'Supplier Payment', $items,  $payment->relPurchaseOrder->relQuotation->exchange_rate_id);
        savePOEntry($entry, $payment->purchase_order_id, 'supplier-payment');
    }
}
