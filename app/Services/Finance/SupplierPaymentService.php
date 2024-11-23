<?php
namespace App\Services\Finance;

use App\Models\Merch\Supplier;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Models\PmsModels\BillingMaster;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\BillAdjustment;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;

class SupplierPaymentService
{
    public function index()
    {
        $suppliers = Suppliers::where('status', 'Active')->has('relPayments')->selectRaw("id,CONCAT(name,' | ',code) as name")->get()->toArray();
        //$shipping_supplier = ShippingCompany::select('id', 'ship_company_name as name')->get()->toArray();
        //$SubContractSuppliers = SubContractSupplier::select('id', 'sup_name as name')->get()->toArray();
        $data['suppliers'] = $suppliers; //array_merge($suppliers, $shipping_supplier, $SubContractSuppliers);
        $data['bill_types'] = ['PO Advance','PO Bill']; //,'Airway Bill','Sub Contract Bill'];
        $data['cheque_types'] = ['A/C Payee','Cash'];
        $data['payments_types'] = ['Cash','Cheque','Cash & Cheque'];
        $data['cash_ledgers'] = get_cash_ledgers();
        $data['bank_accounts'] = collect(BankAccount::with([
            'currency','unit','chequeBooks.pages'
        ])
        ->whereHas('chequeBooks.pages')
        ->orderBy('id','desc')
        ->get())->map(function($q){
            $cheque_book_pages = collect($q->chequeBooks)->map(function($c){
                return collect($c->pages)->whereNull('entry_id')->count();
            })->sum();
            return (Object)[
                'id' => $q->id,
                'name' => $q->bank_name.' ('.$q->number.') ['.$q->unit->hr_unit_short_name.'] [Cheque Book Pages: '.$cheque_book_pages.']'
            ];
        })->values();
        return $data;
    }

    public function billingList($request)
    {
        if ($request->bill_type == 'PO Advance') {
            $bill_type = 'po-advance';
        }elseif ($request->bill_type == 'PO Bill') {
            $bill_type = 'po';
        }
        $payment_list = SupplierPayment::with(['relSupplier','relPurchaseOrder.unit','bill'])
        ->where([['payment_status','<>',2],['supplier_id',$request->supplier_id]])
        ->where('bill_type',$bill_type)
        ->orderBy('id','asc')
        ->get();
        $data = [];
        if(!$payment_list->isEmpty())
        {
            $po_advance = [];
            if($bill_type == 'po')
            {
                $po_advance = collect(SupplierPayment::where('supplier_id',$request->supplier_id)
                ->where('bill_type','po-advance')
                ->whereIn('payment_status',[1,2])
                ->whereIn('purchase_order_id',collect($payment_list)->pluck('purchase_order_id')->unique()->filter()->all())
                ->get())->groupBy('purchase_order_id')->map(function($q){
                    return ['paid_amount' => collect($q)->sum('paid_amount'),'balance' => collect($q)->sum('paid_amount')];
                })->all();
            }
            foreach ($payment_list as $key => $item) {
                $bill = (Object)[];
                $bill->id =  $item->id;
                $bill->unit =  $item->relPurchaseOrder->unit->hr_unit_name;
                $bill->po_id =  $item->purchase_order_id;
                $bill->cost_center_id =  $item->relPurchaseOrder->cost_centre_id;
                $bill->po_no =  $item->relPurchaseOrder->reference_no;
                $bill->po_amount =  $item->relPurchaseOrder->gross_price;
                $bill->bill_type =  $item->bill_type == 'po-advance' ? 'PO Advance' : 'PO Bill';
                $bill->bill_id =  $item->bill_type == 'po-advance' ? null : (isset($item->bill) ? $item->bm_id : null);
                $bill->bill_no =  $item->bill_type == 'po-advance' ? $item->relPurchaseOrder->reference_no : (isset($item->bill) ? $item->bill->bill_no : null);
                $bill->bill_date =  $item->bill_type == 'po-advance' ? date('d-M-Y',strtotime($item->pay_date)) : (isset($item->bill) ? date('d-M-Y',strtotime($item->bill->bill_date)) : null);
                $bill->sub_total_amount = $item->sub_total_amount;
                $bill->vat = $item->vat_amount ?? 0;
                $bill->vat_amount = $item->bill_type == 'po-advance' ? $item->vat_paid : ($item->vat_amount ?? 0) - ($item->vat_paid ?? 0);
                $bill->vat_paid = $item->vat_paid ?? 0;
                $bill->tax_pct = null;
                $bill->tax = $item->tax_amount ?? 0;
                $bill->tax_amount = $item->bill_type == 'po-advance' ? $item->tax_amount : ($item->tax_amount ?? 0) - ($item->tax_paid ?? 0);
                $bill->tax_paid = $item->tax_paid ?? 0;
                $bill->bill_amount = $item->total_amount;
                $bill->paid_amount = $item->paid_amount ?? 0;
                $bill->payment_status = $item->payment_status;
                if($item->bill_type == 'po-advance')
                {
                    $bill->amount = $item->sub_total_amount;
                    $bill->advance_amount = 0;
                    $bill->due_amount = $item->total_amount - ($item->paid_amount+$bill->vat_paid+$bill->tax_paid);
                    $bill->payable_amount = $item->sub_total_amount - $item->vat_paid - $item->tax_amount - $item->paid_amount;
                }else{
                    if(isset($po_advance[$item->purchase_order_id]))
                    {
                        $bill->amount = $item->sub_total_amount - ($bill->paid_amount+$po_advance[$item->purchase_order_id]['balance'] + $bill->tax_paid);
                        $bill->advance_amount = $po_advance[$item->purchase_order_id]['paid_amount'];
                        $bill->due_amount = $item->total_amount - ($item->paid_amount + $bill->vat_paid+$bill->tax_paid + $po_advance[$item->purchase_order_id]['balance']);
                        $bill->payable_amount = $bill->sub_total_amount - ($bill->tax_paid+$po_advance[$item->purchase_order_id]['balance']+$bill->paid_amount);
                        $po_advance[$item->purchase_order_id]['balance'] = 0;
                    }else{
                        $bill->amount = $item->sub_total_amount - ($bill->paid_amount + $bill->tax_paid);
                        $bill->advance_amount = 0;
                        $bill->due_amount = $item->total_amount - ($item->paid_amount+$bill->vat_paid+$bill->tax_paid);
                        $bill->payable_amount = $bill->sub_total_amount - ($bill->tax_paid+$bill->paid_amount);
                    }
                }

                $bill->checked = false;
                $data[] = $bill;
            }
        }
        return $data;
    }

    public function store($request)
    {


        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $rate = getExchangeRates(1, date('Y-m-d'), date('H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            if(collect($request->bills)->pluck('unit')->unique()->count() > 1)
            {
                $data['message'] = 'Bill Unit can\'t be different!';
            }else{
                $cash_ledgers = get_cash_ledgers();
                $cash_ledger = $request->cash_ledger;
                if($cash_ledger == ''){
                    foreach($cash_ledgers as $cash_ledger_ftc){
                        $coas = $cash_ledger_ftc->coas;
                        foreach($coas as $coa_ftc){
                            if(auth()->user()->employee->as_unit_id == $coa_ftc->unit_id){
                                $cash_ledger = $coa_ftc->id;
                            }
                        }
                    }
                }

                // $bill_type= collect($request->bills)->pluck('bill_type')->unique()->filter()->values()[0]['bill_type'];
                $bill_type = $request->bill_type;
                $accountDefaultSettings = accountDefaultSettings();
                $supplier = Suppliers::find($request->supplier_id);
                $cost_center_id = collect($request->bills)->first()['cost_center_id'];
                if($request->payment_type == 'Cash'){
                    $credit_account = $cash_ledger; //$accountDefaultSettings['cash_in_hand_account'];
                }elseif($request->payment_type == 'Cheque'){
                    $bankAccount = BankAccount::find($request->bank_account_id);
                    $credit_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
                }elseif ($request->payment_type == 'Cash & Cheque') {
                    $cash_account = $cash_ledger; //$accountDefaultSettings['cash_in_hand_account'];
                    $bankAccount = BankAccount::find($request->bank_account_id);
                    $bank_account = $bankAccount->chart_of_account_id ? $bankAccount->chart_of_account_id : $accountDefaultSettings['bank_account'];
                }

                $json_data = (object)[
                    'source_point' => 'SUPPLIER PAYMENT',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'SUPPLIER','value'=> $supplier->name],
                        ['key'=> 'BILL TYPE','value'=> $bill_type],
                        ['key'=> 'BILL NO.','value'=> implode(', ',collect($request->bills)->pluck('bill_no')->unique()->filter()->all())],
                        ['key'=> 'PO NO.','value'=> implode(', ',collect($request->bills)->pluck('po_no')->unique()->filter()->all())],
                        ['key'=> 'AMOUNT','value'=> 'BDT '.$request->sub_total_amount],
                        ['key'=> 'DATE','value'=> date('d-M-Y h:i:s A')],
                    ],
                    'subject_id' => null,
                    'subject_type' => 'supplier-payment'
                ];

                if($bill_type == 'PO Advance')
                {
                    $debit_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $debit_account,
                        'debit' => $request->sub_total_amount,
                        'credit' => 0,
                        'narration' => 'Supplier Payment :: '. $supplier->name,
                        'type' => 'advance-payment',
                        'source' => null
                    ];
                }
                if($bill_type == 'PO Bill')
                {
                    $debit_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $debit_account,
                        'debit' => $request->sub_total_amount,
                        'credit' => 0,
                        'narration' => 'Supplier Payment :: '. $supplier->name,
                        'type' => 'supplier-payment',
                        'source' => null
                    ];
                }



                if($request->payment_type == 'Cash & Cheque')
                {
                    if($request->cash_amount > 0 && $request->cheque_amount > 0)
                    {
                        $items[] = [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $cash_account,
                                'debit' => 0,
                                'credit' => $request->cash_amount,
                                'narration' => 'Supplier Payment :: '. $supplier->name,
                                'type' => 'supplier-payment',
                                'source' => null
                        ];
                        $items[] = [
                            'cost_centre_id' => $cost_center_id,
                            'chart_of_account_id' => $bank_account,
                            'debit' => 0,
                            'credit' => $request->cheque_amount,
                            'narration' => 'Supplier Payment :: '. $supplier->name,
                            'type' => 'supplier-payment',
                            'source' => null
                        ];
                    }else{
                        DB::rollback();
                        return response()->json([
                            'success' => false,
                            'message' => 'Cash and cheque amount must be greater than 0'
                        ]);
                    }
                }else{
                    $items[] = [
                        'cost_centre_id' => $cost_center_id,
                        'chart_of_account_id' => $credit_account,
                        'debit' => 0,
                        'credit' => $request->sub_total_amount,
                        'narration' => 'Supplier Payment ('. $supplier->name .') :: '.($request->payment_type == 'Cheque' ? 'Bank' : 'Cash').' Credit',
                        'type' => 'supplier-payment',
                        'source' => null
                    ];
                }
                $json_data->details[] = ['key'=> 'PAID AMOUNT','value'=> ($request->sub_total_amount + $request->vat_amount + $request->tax_amount)];
                $json_data->details[] = ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($request->date_time))];

                if(collect($items)->sum('debit') == collect($items)->sum('credit'))
                {
                    $journal = saveLedgerEntries(4, date('Y-m-d',strtotime($request->date_time)), 1, '', 'Supplier Payment', $items,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id),$json_data);
                    // dd($journal['entry']->id);
                    if($journal['success'] == true)
                    {
                        $data['entry'][] = $journal['entry']->id;
                        if($request->vat_amount > 0 || $request->tax_amount > 0)
                        {
                            $vat_tax_json_data = (object)[
                                'source_point' => 'BILL VAT & TAX',
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'SUPPLIER','value'=> $supplier->name],
                                    ['key'=> 'BILL TYPE','value'=> $bill_type],
                                    ['key'=> 'BILL NO.','value'=> implode(', ',collect($request->bills)->filter(function ($bill) {
                                                return $bill['vat_amount'] > 0 || $bill['tax_amount'] > 0;
                                            })->pluck('bill_no')->unique()->filter()->all())],
                                    ['key'=> 'PO NO.','value'=> implode(', ',collect($request->bills)->filter(function ($bill) {
                                            return $bill['vat_amount'] > 0 || $bill['tax_amount'] > 0;
                                        })->pluck('po_no')->unique()->filter()->all())],
                                ],
                                'subject_id' => null,
                                'subject_type' => 'bill_vat_tax'
                            ];

                            $vat_tax_data = [];
                            $vat_tax_data[] = [
                                'cost_centre_id' => $cost_center_id,
                                'chart_of_account_id' => $debit_account,
                                'debit' => $request->vat_amount+$request->tax_amount,
                                'credit' => 0,
                                'narration' => 'Supplier Payment (Tax) :: '. $supplier->name,
                                'type' => 'supplier-payment',
                                'source' => null
                            ];
                            if($request->vat_amount > 0){
                                $vat_tax_data[] = [
                                    'cost_centre_id' => $cost_center_id,
                                    'chart_of_account_id' => $accountDefaultSettings['vat_payable'],
                                    'debit' => 0,
                                    'credit' => $request->vat_amount,
                                    'narration' => 'Supplier Payment (VAT) :: '. $supplier->name,
                                    'type' => 'supplier-payment',
                                    'source' => null
                                ];
                                $vat_tax_json_data->details[] = ['key'=> 'VAT AMOUNT','value'=> 'BDT '.number_format($request->vat_amount,2,'.',',')];
                            }

                            if($request->tax_amount > 0){
                                $vat_tax_data[] = [
                                    'cost_centre_id' =>  $cost_center_id,
                                    'chart_of_account_id' => $accountDefaultSettings['tax_payable'],
                                    'debit' => 0,
                                    'credit' => $request->tax_amount,
                                    'narration' => 'Supplier Payment (Tax) :: '. $supplier->name,
                                    'type' => 'supplier-payment',
                                    'source' => null
                                ];
                                $vat_tax_json_data->details[] = ['key'=> 'TAX AMOUNT','value'=> 'BDT '.number_format($request->tax_amount,2,'.',',')];
                            }
                            // dd($vat_tax_json_data);
                            $vat_journal = saveLedgerEntries(4, date('Y-m-d',strtotime($request->date_time)), 1, '', 'Bill Vat & Tax', $vat_tax_data,  $exchangeRateId, 0, 0, 0, getCostCentreCompany($cost_center_id),$vat_tax_json_data);
                            if($vat_journal['success'] == true)
                            {
                                $data['entry'][] = $vat_journal['entry']->id;
                            }

                        }

                        if(in_array($request->payment_type,['Cheque','Cash & Cheque']))
                        {
                            $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                            ->where('cb.bank_account_id',$request->bank_account_id)
                            ->where(function($q){
                                $q->whereNull('cbp.entry_id')
                                ->where('cbp.is_damaged','<>',1);
                            })
                            ->where('cb.status',1)
                            ->select('cbp.id')
                            ->orderBy('cbp.id','asc')
                            ->first();
                            if($cheque_book_page)
                            {
                                $supplierInfo = Suppliers::find($request->supplier_id);
                                $cheque_register = ChequeRegister::create([
                                    'bank_account_id' => $request->bank_account_id,
                                    'entry_id' =>  $journal['entry']->id,
                                    'supplier_ledger_id' => null,
                                    'cheque_number' => null,
                                    'cheque_date' => $request->date_time ? date('Y-m-d',strtotime($request->date_time)) : date('Y-m-d'),
                                    'source' => 'payment',
                                    'type' => $request->cheque_type == 'Cash' ? 'cash' : 'cheque',
                                    'debit_credit' => 'C',
                                    'amount' => $request->payment_type == 'Cheque' ? $request->sub_total_amount : $request->cheque_amount,
                                    'narration' => $request->notes,
                                    'cheque_book_page_id' => $cheque_book_page->id,
                                    'subject_type' => 'App\Models\PmsModels\Suppliers',
                                    'subject_id' => $request->supplier_id,
                                    'vat'=> $request->vat_amount,
                                    'tax'=> $request->tax_amount,
                                    'beneficiary'=> $request->cheque_type == 'Cash' ? 'CASH' : @$supplierInfo->name,
                                ]);
                                if($cheque_register)
                                {
                                    //ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);

                                    $cbp = ChequeBookPage::find($cheque_book_page->id);
                                    $cbp->entry_id = $journal['entry']->id;
                                    $cbp->save();

                                    @EntryItem::where('chart_of_account_id', $bankAccount->chart_of_account_id)->whereEntryId($journal['entry']->id)->update([
                                        'narration' => 'Supplier Payment ('. $supplier->name .') :: Cheque Number - '. $cbp->page_number
                                    ]);

                                }else{
                                    DB::rollBack();
                                    $data['message'] = 'Failed to register cheque book';
                                    return $data;
                                }
                            }else{
                                DB::rollBack();
                                $data['message'] = 'No cheque book page available for this bank. Please add a new cheque book.';
                                return $data;
                            }
                        }
                        // $supplier_ledgers = [];
                        $bill_list = [];
                        foreach ($request->bills as $key => $bill) {
                            $supplier_bill = SupplierPayment::find($bill['id']);
                            $bill_advance_amount = 0;
                            if($supplier_bill->bill_type == 'po')
                            {
                                $bill_advance_amount = SupplierPayment::where([['bill_type','po-advance'],['purchase_order_id',$supplier_bill->purchase_order_id]])
                                ->whereIn('payment_status',[1,2])->sum('paid_amount');
                            }
                            if($bill['vat_amount'])
                            {
                                $supplier_bill->vat_paid = $bill['vat_amount'];
                            }

                            if($bill['tax_pct'] > 0)
                            {
                                $supplier_bill->tax_pct = $bill['tax_pct'];
                            }
                            if($bill['tax_amount'] > 0)
                            {
                                $supplier_bill->tax_amount = $bill['tax_amount'];
                                $supplier_bill->tax_paid = $bill['tax_amount'];
                            }
                            $paid_amount = ($supplier_bill->paid_amount ?? 0) +  $bill['payable_amount'];
                            $supplier_bill->paid_amount = $paid_amount;
                            $supplier_bill->payment_status = ($paid_amount+$bill_advance_amount) >= ($bill['sub_total_amount'] - ($supplier_bill->tax_paid ?? 0)) ? 2 : 1;
                            $supplier_bill->update();
                            // dd($supplier_bill);
                            if(!empty($bill['bill_id']))
                            {
                                $billing_master = BillingMaster::find($bill['bill_id']);
                                if($billing_master)
                                {
                                    $history = json_decode($billing_master->history);
                                    if($bill['tax_amount'] > 0)
                                    {
                                        $billing_master->tax_amount = $bill['tax_amount'];
                                    }
                                    if($bill['tax_pct'] > 0)
                                    {
                                        $billing_master->tax_pct = $bill['tax_pct'];
                                    }
                                    $billing_master->paid_amount = ($billing_master->paid_amount ?? 0) + $bill['payable_amount'];
                                    $billing_master->payment_status = $billing_master->paid_amount + $bill_advance_amount >= ($billing_master->sub_total_amount - ($billing_master->tax_amount)) ? '2' : '1';
                                    $billing_master->settled_by = auth()->user()->id;
                                    $history[] = (Object)[
                                        'status' => 1,
                                        'name' => auth()->user()->name.' ('.auth()->user()->associate_id.')',
                                        'remarks' => $request->notes ?? '',
                                        'message' => 'Bill '.($billing_master->payment_status == 2 ? 'fully' : 'partially').' adjusted',
                                        'date' => date('d-M-Y h:i:s A',strtotime($request->date_time)),
                                    ];
                                    $billing_master->history = json_encode($history);
                                    if($billing_master->payment_status == 2)
                                    {
                                        $billing_master->paid_amount = $billing_master->sub_total_amount;
                                    }
                                    $billing_master->update();
                                }
                                $bill_list[] = [
                                    'bill_id' => $bill['bill_id'],
                                    'bill_no' => $bill['bill_no'],
                                    'amount' => $bill['bill_amount'],
                                ];
                            }
                            $supplier_ledger = SupplierLedgers::updateOrCreate([
                                'supplier_id' => $request->supplier_id,
                                'supplier_payment_id' => $bill['id'],
                                'debit' => $request->sub_total_amount,
                                'entry_id' => $journal['entry']->id,
                            ],[
                                'supplier_id' => $request->supplier_id,
                                'supplier_payment_id' => $bill['id'],
                                'date' => date('Y-m-d',strtotime($request->date_time)),
                                'exchange_rate_id' => $exchangeRateId,
                                'opening_balance' => 0,
                                'debit' => $request->sub_total_amount,
                                'credit' => 0,
                                'closing_balance' => 0,
                                'payment_type' => strtolower(str_replace(' & ','-',$request->payment_type)),
                                'payment_details' => 'Supplier Payment',
                                'notes' => $request->notes,
                                'bank_account_id' => $request->bank_account_id ?? 0,
                                'supplier_type' => 2,
                                'entry_id' => $journal['entry']->id,
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                            if(!$supplier_ledger)
                            {
                                DB::rollback();
                                $data['message'] = 'Failed to create supplier ledger';
                                return $data;
                            }
                        }

                        if($bill_type == 'PO Bill')
                        {
                            $billingAdjustment = BillAdjustment::create([
                                'code' => date('ymdHis').rand(11,99),
                                'type' => $request->payment_type == 'Cash' ? 3 :( $request->payment_type == 'Cheque' ? 4 : 5),
                                "sub_total_amount" => $request->sub_total_amount,
                                "total_vat_amount" => $request->vat_amount,
                                "total_tax_amount" => $request->tax_amount,
                                "total_bill_amount" => $request->total_amount,
                                "total_iou_amount" => 0,
                                "total_receivable_amount" => 0,
                                "total_payable_amount" => 0,
                                "bills" => json_encode($bill_list),
                                "iou" => json_encode([]),
                                "created_by" => auth()->user()->id,
                            ]);
                            Entry::whereIn('id',$data['entry'])->update(['subject_id' => $billingAdjustment->id]);

                        }

                        DB::commit();

                        $data['status'] = 'success';
                        $data['message'] = 'Data has been saved successfully';
                    }else{
                        DB::rollback();
                        $data['message'] = 'Failed to create journal';
                        return $data;
                    }
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to create bill journal beacuse debit and credit balance mismatch!';
                    return $data;
                }

            }


        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return $data;
    }

    public function paymentJournal($request)
    {
        return Entry::with(['items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
        ->whereIn('id',$request->entry_ids)->get();
    }
}
