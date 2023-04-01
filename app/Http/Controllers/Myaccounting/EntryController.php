<?php

namespace App\Http\Controllers\Myaccounting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\CostCentre;
use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\Tag;
use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Suppliers;
use \App\Models\PmsModels\Purchase\PurchaseOrder;
use \App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use \App\Models\PmsModels\SupplierPayment;
use \App\Models\PmsModels\SupplierLedgers;
use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\AdvanceCategory;
use \App\Models\PmsModels\Purchase\PurchaseOrderEntry;

use \App\Models\PmsModels\Accounts\CurrencyType;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\ExchangeRate;

use App, DB, DataTables;
use Illuminate\Support\Facades\Auth;

class EntryController extends Controller
{
    public function headerColumns($value='')
    {
        return array(
            ['SL', 'SL'], 
            ['date', 'date', 'text-center'],
            ['receipt', 'receipt', 'text-center'],
            ['debit_ledger', 'debit_ledger', 'text-center'], 
            ['credit_ledger', 'credit_ledger', 'text-center'], 
            ['source', 'source', 'text-center'],
            ['currency', 'currency', 'text-center'], 
            ['debit', 'debit', 'text-right'],
            ['credit', 'credit', 'text-right'],
            ['options', 'options', 'text-center','width:15%']
        );
    }

    public function index()
    {
        try {

            $title = 'Entries';
            $entries = Entry::with([
                'purchaseOrder',
                'exchangeRate.currency',
                'items.chartOfAccount','entryType'
            ])
            ->when(!datatableOrdering(), function($query){
                return $query->orderby('id', 'desc');
            });

            if (request()->ajax()) {
                return DataTables::of($entries)
                ->addIndexColumn()
                ->addColumn('receipt', function($entry){
                    return  $entry->number;
                })
                ->filterColumn('receipt', function ($query, $keyword) {
                    return $query->where('number', 'LIKE', '%'.$keyword.'%');
                })
                ->orderColumn('receipt', function ($query, $order) {
                    return $query->orderby('number', $order);
                })
                ->addColumn('debit_ledger', function($entry){
                    return  '<a class="text-primary" onclick="getShortDetails($(this))" data-id="'.($entry->id).'" data-entry-type="'.($entry->entryType->name).'" data-code="'.($entry->code).'">
                                <p style="width: 150px;white-space: normal">'.implode(', ', array_unique($entry->items->where('debit_credit', 'D')->pluck('chartOfAccount.code')->toArray())).'</p>
                            </a>';
                })
                ->filterColumn('debit_ledger', function ($query, $keyword) {
                    return $query->whereHas('items.chartOfAccount', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    })
                    ->whereHas('items', function ($query) use($keyword) {
                        $query->where('debit_credit', 'D');
                    });
                })
                ->orderColumn('debit_ledger', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryItem::select('chart_of_accounts.code')
                        ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'entry_items.chart_of_account_id')
                        ->whereColumn('entry_items.entry_id', 'entries.id')
                        ->take(1)
                    );
                })
                ->addColumn('credit_ledger', function($entry){
                    return  '<a class="text-primary" onclick="getShortDetails($(this))" data-id="'.($entry->id).'" data-entry-type="'.($entry->entryType->name).'" data-code="'.($entry->code).'">
                                <p style="width: 150px;white-space: normal">'.implode(', ', array_unique($entry->items->where('debit_credit', 'C')->pluck('chartOfAccount.code')->toArray())).'</p>
                            </a>';
                })
                ->filterColumn('credit_ledger', function ($query, $keyword) {
                    return $query->whereHas('items.chartOfAccount', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    })
                    ->whereHas('items', function ($query) use($keyword) {
                        $query->where('debit_credit', 'C');
                    });
                })
                ->orderColumn('credit_ledger', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryItem::select('chart_of_accounts.code')
                        ->join('chart_of_accounts', 'chart_of_accounts.id', '=', 'entry_items.chart_of_account_id')
                        ->whereColumn('entry_items.entry_id', 'entries.id')
                        ->take(1)
                    );
                })
                ->addColumn('type', function($entry){
                    return $entry->entryType->name;
                })
                ->filterColumn('type', function ($query, $keyword) {
                    return $query->whereHas('entryType', function ($query) use($keyword) {
                        $query->where('name', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('type', function ($query, $order) {
                    return pleaseSortMe($query, $order, EntryType::select('entry_types.name')
                        ->whereColumn('entry_types.id', 'entries.entry_type_id')
                        ->take(1)
                    );
                })
                ->addColumn('source', function($entry){
                    return $entry->purchaseOrder ? ucwords(str_replace('-', ' ', $entry->purchaseOrder->type)) : $entry->notes;
                })
                ->filterColumn('source', function ($query, $keyword) {
                    return $query->where(function($query) use($keyword){
                        return $query->where(function($query) use($keyword){
                            return $query->whereHas('purchaseOrder', function ($query) use($keyword) {
                                $query->where('type', 'LIKE', '%'.$keyword.'%');
                            });
                        })
                        ->orWhere(function($query) use($keyword){
                            return $query->where('notes', 'LIKE', '%'.$keyword.'%');
                        });
                    });
                })
                ->orderColumn('source', function ($query, $order) {
                    return pleaseSortMe($query, $order, PurchaseOrderEntry::select('purchase_order_entries.type')
                        ->whereColumn('purchase_order_entries.entry_id', 'entries.id')->take(1)
                    );
                })
                ->addColumn('currency', function($entry){
                    return $entry->exchangeRate ? $entry->exchangeRate->currency->code : '';
                })
                ->filterColumn('currency', function ($query, $keyword) {
                    return $query->whereHas('exchangeRate.currency', function ($query) use($keyword) {
                        $query->where('code', 'LIKE', '%'.$keyword.'%');
                    });
                })
                ->orderColumn('currency', function ($query, $order) {
                    return pleaseSortMe($query, $order, ExchangeRate::select('currencies.code')
                        ->join('currencies', 'currencies.id', '=', 'exchange_rates.currency_id')
                        ->whereColumn('exchange_rates.id', 'entries.exchange_rate_id')
                        ->take(1)
                    );
                })
                ->addColumn('options', function($entry){
                    $actions = view('accounting.backend.pages.approval-stage',[
                        'object' => $entry
                    ])->render();

                    $actions .= view('accounting.backend.pages.approval',[
                        'object' => $entry,
                        'table' => 'entries'
                    ])->render();

                    if(auth()->user()->hasPermissionTo('entry-view')){
                        $actions .= '<a class="btn btn-xs btn-primary mt-1 mb-1" target="_blank" href="'.url('accounting/entries/'.$entry->id).'"><i class="lar la-eye"></i>&nbsp;Transactions</a>';
                    }

                    return $actions;
                })
                ->rawColumns(['debit_ledger', 'credit_ledger', 'options'])
                ->make(true);
            }

            return view('accounting.backend.pages.entries.index', [
                'title' => $title,
                'entryTypes' => EntryType::all(),
                'headerColumns' => $this->headerColumns()
            ]);
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function create()
    {
        $entryType = EntryType::where('label', request()->get('type'))->first();
        if(!isset($entryType->id)){
            return redirect('accounting/entries');
        }

        $purchaseOrders = [];
        if(request()->get('type') == "payment"){
            $purchaseOrders = PurchaseOrder::where('is_closed', 0)->get();
        }

        $accountDefaultSettings = accountDefaultSettings();
        $data = [
            'title' => 'New '.$entryType->name.' Entry',
            'suppliers' => Suppliers::has('relQuotations.relPurchaseOrder')
            ->where([
                'approved_by' => 'management-approved',
                'status' => 'Active'
            ])->get(),
            'accountDefaultSettings' => $accountDefaultSettings,
            'systemCurrency' => systemCurrency($accountDefaultSettings['currency_id'], $accountDefaultSettings),
            'entryType' => $entryType,
            'tags' => Tag::all(),
            'fiscalYear' => FiscalYear::where('closed', 0)->first(),
            'currencyTypes' => CurrencyType::with(['currencies'])->get(),
            'costCentres' => getCostCentres(),
            'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers()),
            'code' => entryUniqueCode(strlen($entryType->prefix)+12,$entryType->prefix.'-'.date('ymd').'-','pms.entries','code'),
            'purchaseOrders' => $purchaseOrders,
            'suppliers' => Suppliers::whereHas('relQuotations.relPurchaseOrder', function($query) use($purchaseOrders){
                return $query->whereIn('id', isset($purchaseOrders[0]) ? $purchaseOrders->pluck('id')->toArray() : []);
            })->get(),
            'advanceCategories' => AdvanceCategory::all()
        ];

        return view('accounting.backend.pages.entries.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:entries',
            'number' => 'required|unique:entries',
            'cost_centre_id' => 'required',
            'cost_centre_id.*' => 'required',
            'chart_of_account_id' => 'required',
            'chart_of_account_id.*' => 'required',
            // 'form_type' => 'required',
        ]);

        if(isset($request->form_type) && $request->form_type == 'with_po'){
            $request->validate([
                'supplier_id' => 'required',
                'purchase_order_id' => 'required',
                'is_advance' => 'required'
            ]);

            if($request->is_advance == 1){
                $request->validate([
                    'advance_category_id' => 'required',
                ]);
            }else{
               $due_amount = $this->getDueAmount($request->purchase_order_id);
               if($due_amount < $this->amount($request)['debit']){
                    return response()->json([
                        'success' => false,
                        'message' => "Total Transaction Amount cannot be greater than Due Amount of ".$due_amount 
                    ]);
               } 
            }
        }

        if($this->amount($request)['debit'] <= 0 || $this->amount($request)['credit'] <= 0){
            return response()->json([
                'success' => false,
                'message' => "Please add some Debit or Credit amount"
            ]);
        }

        if($this->amount($request)['debit'] != $this->amount($request)['credit']){
            return response()->json([
                'success' => false,
                'message' => "Debit & Credit amount must be same"
            ]);
        }

        DB::beginTransaction();
        try{
            $items = [];
            if(isset($request->chart_of_account_id[0])){
                foreach($request->chart_of_account_id as $key => $chart_of_account_id){
                    array_push($items, [
                        'cost_centre_id' => $request->cost_centre_id[$key],
                        'chart_of_account_id' => $request->chart_of_account_id[$key],
                        'debit' => $request->debit[$key],
                        'credit' => $request->credit[$key],
                        'amount' => ($request->debit[$key] > 0 ? $request->debit[$key] : $request->credit[$key]),
                        'debit_credit' => ($request->debit[$key] > 0 ? 'D' : 'C'),
                        // 'narration' => $request->narration[$key],
                    ]);
                }
            }

            $entryType = EntryType::where('label', request()->get('type'))->first();
            $entry = saveLedgerEntries($entryType->id, $request->date.' '.$request->time, 1, $request->number, $request->notes, $items, getExchangeRates($request->currency_id, $request->date, $request->time)['rate']->id, $request->is_advance, $request->advance_category_id);

            if(isset($entry['success']) && $entry['success']){
                if(isset($request->form_type) && $request->form_type == 'with_po'){
                    $payment = SupplierPayment::create([
                        'supplier_id' => $request->supplier_id,
                        'purchase_order_id' => $request->purchase_order_id,
                        'transection_date' => $request->date,
                        'transection_type' => 'purchase',
                        'bill_amount' => 0,
                        'pay_amount' => $this->amount($request)['debit'],
                        'pay_date' => $request->date,
                        'bill_type' => ($request->is_advance == 1 ? 'po-advance' : 'po'),
                        'status' => 'pending' 
                    ]);

                    $paymentInfo = $this->checkPaymentType($request);
                    saveSupplierLedger($request->supplier_id, $request->date, $this->amount($request)['debit'], 0, $paymentInfo['payment_type'], $request->notes, $request->notes, $paymentInfo['bank_account_id'], $payment->id);
                    savePOEntry($entry, $request->purchase_order_id, ($request->is_advance == 1 ? 'advance' : 'supplier-payment'));
                }
                
                DB::commit();
                session()->flash('alert-type', 'success');
                session()->flash('message', $entry['message']);
                return response()->json([
                    'success' => true,
                ]);
            }else{
                DB::rollback();
                return response()->json([
                    'success' => false,
                    'message' => $entry['message']
                ]);
            }
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function checkPaymentType($request)
    {
        $chart_of_account_id = 0;
        foreach($request->credit as $key => $credit){
            if($credit > 0){
                $chart_of_account_id = $request->chart_of_account_id[$key];
            }
        }

        $payment_type = 'cash';
        $bankAccount = BankAccount::where('chart_of_account_id', $chart_of_account_id)->first();
        if($chart_of_account_id > 0 && isset($bankAccount->id)){
            $payment_type = 'cheque';
        }

        return [
            'payment_type' => $payment_type,
            'bank_account_id' => isset($bankAccount->id) ? $bankAccount->id : 0,
        ];
    }

    public function show($id)
    {
        if(request()->has('get-purchase-orders')){
            $orders = PurchaseOrder::when($id > 0, function($query) use($id){
                return $query->whereHas('relQuotation', function($query) use($id){
                    return $query->where('supplier_id', $id);
                });
            })->get();
            $accountDefaultSettings = accountDefaultSettings();
            $purchaseOrders = '<option value="" data-debit-account="'.$accountDefaultSettings['supplier_advance_account'].'" data-credit-account="'.$accountDefaultSettings['supplier_advance_account'].'" data-gross-amount="'.systemDoubleValue(0, 2).'" data-paid-amount="'.systemDoubleValue(0, 2).'" data-due-amount="'.systemDoubleValue(0, 2).'" data-supplier-id="">Choose Purchase order</option>';
            if(isset($orders[0])){
                foreach($orders as $key => $order){
                    $supplier = $order->relQuotation->relSuppliers;
                    $advance_account = (isset($supplier->advance_account_id) && $supplier->advance_account_id > 0 ? $supplier->advance_account_id : $accountDefaultSettings['supplier_advance_account']);
                    $payable_account = (isset($supplier->payable_account_id) && $supplier->payable_account_id > 0 ? $supplier->payable_account_id : $accountDefaultSettings['supplier_payable_account']);
                    $credit_account = $accountDefaultSettings['cash_in_hand_account'];
                    
                    $purchaseOrders .= '<option value="'.$order->id.'" data-advance-account="'.$advance_account.'" data-payable-account="'.$payable_account.'" data-credit-account="'.$credit_account.'" data-gross-amount="'.systemDoubleValue($order->gross_price, 2).'" data-paid-amount="'.systemDoubleValue(0, 2).'" data-due-amount="'.systemDoubleValue(0, 2).'" data-supplier-id="'.$order->relQuotation->supplier_id.'">'.$order->reference_no.'&nbsp;|&nbsp;'.date('Y-m-d', strtotime($order->po_date)).'</option>';
                }
            }
            
            return response()->json([
                'orders' => $purchaseOrders
            ]);
        }

        $entry = Entry::with([
            'entryType',
            'exchangeRate.currency',
            'fiscalYear',
            'items.chartOfAccount.accountGroup',
            'items.costCentre.company',
        ])->findOrFail($id);
        $systemCurrency = systemCurrency();
        $data = [
            'title' => $entry->entryType->name.' Entry #'.$entry->code,
            'entry' => $entry,
            'currency' => $entry->exchangeRate->currency->code,
            'systemCurrency' => $systemCurrency,
            'same' => ($entry->exchangeRate->currency_id == $systemCurrency->id ? true : false),
            'exchangeRate' => exchangeRate($entry->exchangeRate, $systemCurrency->id),
        ];

        if(request()->has('short-details')){
            return view('accounting.backend.pages.entries.short-details', $data);
        }

        if(request()->has('print')){
            return viewMPDF('accounting.backend.pages.entries.entry-pdf-print', $data, $data['title'], $data['title']);
        }

        if(request()->has('pdf')){
            return downloadMPDF('accounting.backend.pages.entries.entry-pdf-print', $data, $data['title'], $data['title']);
        }

        return view('accounting.backend.pages.entries.entry', $data);
    }

    public function edit($id)
    {
        $entry = Entry::findOrFail($id);
        $data = [
            'title' => 'Edit '.$entry->entryType->name.' Entry #'.$entry->code,
            'tags' => Tag::all(),
            'fiscalYear' => FiscalYear::where('closed', 0)->first(),
            'chartOfAccountsOptions' => chartOfAccountsOptions([], 0, 0, getAllGroupAndLedgers()),
            'entry' => $entry,
            'costCentres' => getCostCentres()
        ];

        return view('accounting.backend.pages.entries.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:entries,code,'.$id,
            'number' => 'required|unique:entries,number,'.$id,
            'cost_centre_id' => 'required',
            'cost_centre_id.*' => 'required',
            'chart_of_account_id' => 'required',
            'chart_of_account_id.*' => 'required',
        ]);

        if($this->amount($request)['debit'] <= 0 || $this->amount($request)['credit'] <= 0){
            return response()->json([
                'success' => false,
                'message' => "Please add some Debit or Credit amount"
            ]);
        }

        if($this->amount($request)['debit'] != $this->amount($request)['credit']){
            return response()->json([
                'success' => false,
                'message' => "Debit & Credit amount must be same"
            ]);
        }

        DB::beginTransaction();
        try{
            $entry = Entry::find($id);
            $entry->tag_id = 1;
            $entry->number = $request->number;
            $entry->date = $request->date;
            $entry->debit = $this->amount($request)['debit'];
            $entry->credit = $this->amount($request)['credit'];
            $entry->notes = $request->notes;
            $entry->save();
            reviewStatus($entry);

            if(isset($request->chart_of_account_id[0])){
                EntryItem::where('entry_id', $id)->delete();
                foreach($request->chart_of_account_id as $key => $chart_of_account_id){
                    $account = ChartOfAccount::find($chart_of_account_id);
                    EntryItem::create([
                        'entry_id' => $entry->id,
                        'cost_centre_id' => $request->cost_centre_id[$key],
                        'chart_of_account_id' => $request->chart_of_account_id[$key],
                        'amount' => ($request->debit[$key] > 0 ? $request->debit[$key] : $request->credit[$key]),
                        'debit_credit' => ($request->debit[$key] > 0 ? 'D' : 'C'),
                        // 'narration' => $request->narration[$key],
                    ]);
                }
            }
            
            DB::commit();
            session()->flash('alert-type', 'success');
            session()->flash('message', 'Entry has been updated successfully');
            return response()->json([
                'success' => true,
            ]);
        }catch (\Throwable $th){
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function destroy($id)
    {
        try{
            Entry::find($id)->delete();
            return response()->json([
                'success' => true,
                'message' => "Entry has been Deleted!"
            ]);
        }catch (\Throwable $th){
            return response()->json([
                'success' => false,
                'message' => $th->getMessage()
            ]);
        }
    }

    public function amount($request)
    {
        return [
            'debit' => array_sum($request->debit),
            'credit' => array_sum($request->credit),
        ];
    }

    public function getDueAmount($purchase_order_id)
    {
        $purchaseOrder = PurchaseOrder::find($purchase_order_id);
        $paid = SupplierLedgers::whereHas('relSupplierPayment', function($query) use($purchase_order_id){
            return $query->where('purchase_order_id', $purchase_order_id);
        })->sum('debit');
        return systemDoubleValue($purchaseOrder->gross_price-$paid, 2);
    }
}
