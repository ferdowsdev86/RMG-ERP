<?php

namespace App\Http\Controllers\Myaccounting\Support;

use App\Http\Controllers\Controller;
use App\Models\BillTracking\Setup\BillType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;

class ServiceBillMonitoringController extends Controller
{
    public function index()
    {
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['units'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5])->values();
        return view('accounting.backend.pages.supports.bill_monitoring', compact('data'));
    }

    public function report(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        try {
            $getBillQuery = DB::table('mbm_bt.bill_receive as br')
                ->select('br.id', 'br.bill_receive_type', 'br.unit_id', 'br.invoice_no', 'br.amount', 'br.supplier_id', 'br.supplier_type', 'br.status', 'br.bill_of_date', 'br.created_at', 'br.currency', 'br.code', 'br.transport_bill_type',
                    DB::raw('CASE WHEN br.supplier_id IS NULL OR br.supplier_id = 0 THEN "Direct" ELSE "Payable" END as bill_category'),
                )
                ->whereIn('br.status', [7,9,16]);
            
            if(!empty($request->bill_category)){
                if($request->bill_category == 'Supplier Bill'){
                    $getBillQuery->whereNotNull('br.supplier_id')
                        ->where('br.supplier_id', '!=', 0)
                        ->where('br.supplier_type', '!=', "App\Models\Transport\TrVehicle");
                }else{
                    $getBillQuery->where(function ($q){
                        $q->whereNull('br.supplier_id')
                        ->orWhere('br.supplier_id', '=', 0)
                        ->orWhere('br.supplier_type', '=', "App\Models\Transport\TrVehicle");
                    });
                }
            }
            if(!empty($request->bill_type_id)){
                $getBillQuery->where('br.bill_receive_type', $request->bill_type_id);
            }
            if(!empty($request->invoice_ids) && count($request->invoice_ids) > 0){
                $getBillQuery->whereIn('br.id', $request->invoice_ids);
            }
            if(!empty($request->bill_date_from) && !empty($request->bill_date_to)){
                $getBillQuery->whereBetween('bill_of_date', [$request->bill_date_from, $request->bill_date_to]);
            }
            if(!empty($request->bill_entry_date_from) && !empty($request->bill_entry_date_to)){
                $getBillQuery->whereDate('created_at', '>=', $request->bill_entry_date_from)
                    ->whereDate('created_at', '<=', $request->bill_entry_date_to);
            }
            $getBill = $getBillQuery->orderBy('br.bill_receive_type', 'asc')->get();
            
            if(count($getBill) == 0){
                $data['message'] = 'No Bill Found';
                return $data;
            }
            // dd($getBill);
            $getBillIds = collect($getBill)->pluck('id')->unique();
            if(count($getBillIds) > 0){
                $getEntriesData = DB::table('pms.entries as e')
                    ->select('e.id', 'e.number', 'e.debit as entry_amount', 'e.date', 'e.subject_id', 'e.subject_type', 'e.exchange_rate_id', 'ei.cost_centre_id', 'ei.chart_of_account_id', 'ei.debit_credit', 'ei.amount','coa.name', 'coa.code'

                    )
                    ->join('pms.entry_items as ei', 'e.id', 'ei.entry_id')
                    ->leftJoin('pms.chart_of_accounts as coa', 'ei.chart_of_account_id', 'coa.id')
                    ->whereIn('e.subject_id', $getBillIds)
                    ->where('e.debit', '>', 0)
                    ->whereIn('e.subject_type', ['Bill Payable', 'Bill Settlement'])
                    ->get();

                $getEntries = collect($getEntriesData)->groupBy('subject_id', true)
                    ->map(function($s){
                        return collect($s)->groupBy('subject_type', true)
                            ->map(function($st, $key){
                                $entry = collect($st)->first();
                                $ent = (object)[];
                                $ent->journal_count = $st->unique('number')->count();
                                $ent->code = implode(',', array_unique(array_column($st->toArray(), 'number')));
                                $ent->id = $entry->id;
                                $ent->exchange_info = '';
                                $ent->exchange_rate_id = $entry->exchange_rate_id;
                                $ent->subject_id = $entry->subject_id;
                                $ent->date = $entry->date;
                                $ent->amount = $st->unique('number')->sum('entry_amount')??0;
                                $ent->items = collect($st)->sortByDesc('debit_credit')->groupBy('debit_credit', true)->all();
                                return $ent;
                            });
                    });
            }else{
                $getEntries = [];
            }
            // foreign bill
            $rateConveration = [];
            $foreignBill = collect($getBill)->where('currency', '!=', 2)->pluck('id');
            if(count($foreignBill) > 0){
                $getForeignEntry = collect($getEntriesData)->whereIn('subject_id', $foreignBill)->pluck('exchange_rate_id')->unique();
                // dd($getForeignEntry);
                if(count($getForeignEntry) > 0){
                    $rateConveration = DB::table('pms.exchange_rates')
                        ->select('id', 'rates')
                        ->whereIn('id', $getForeignEntry)
                        ->get()
                        ->keyBy('id');
                }
            }
            $currencies = DB::table('pms.currencies')->pluck('code', 'id');
            // dd($currencies);
            // get supplier 
            $getSupIds = collect($getBill)->whereNotNull('supplier_id')->pluck('supplier_id')->unique()->filter()->values();

            if(count($getSupIds) > 0){
                $getSupInfo = DB::table('mbm_transport.tr_suppliers')
                    ->select('id', 'name')
                    ->whereIn('id', $getSupIds)
                    ->pluck('name', 'id');
            }else{
                $getSupInfo = [];
            }

            // bill type for not null
            $getTransportBillTypeIds = collect($getBill)->where('transport_bill_type', '>', 0)->pluck('transport_bill_type')->unique()->filter()->values();
            if(count($getTransportBillTypeIds) > 0){
                $getTransportBill = DB::table('mbm_transport.tr_bill_types as tbt')
                    ->select('tbt.id', 'coa.code', 'coa.name', 'tbt.coa_id')
                    ->leftJoin('pms.chart_of_accounts as coa', 'tbt.coa_id', 'coa.id')
                    ->whereIn('tbt.id', $getTransportBillTypeIds)
                    ->get()
                    ->keyBy('id');
            }else{
                $getTransportBill = [];
            }
            // bill type
            if(!empty($request->bill_type_id)){
                $billType[] = $request->bill_type_id; 
            }else{
                $billType = collect($getBill)->pluck('bill_receive_type')->filter()->unique()->values();
            }
            
            $getBillACHead = DB::table('mbm_bt.bill_type as bt')
                ->select('bt.id', 'bt.bill_type', 'coa.code', 'coa.name', 'bt.coa_id')
                ->leftJoin('pms.chart_of_accounts as coa', 'bt.coa_id', 'coa.id')
                ->whereIn('bt.id', $billType)
                ->get()
                ->keyBy('id');
            
            if((!empty($request->bill_type_id) && $request->bill_type_id != 1) && count($getBillACHead) == 0){
                $data['message'] = 'Accounts Head Not Found';
                return $data;
            }
            $units = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
            // supplier info
            $supplierModal = collect($getBill)->whereNotNull('supplier_type')->where('supplier_id', '>', 0)->where('supplier_type', '!=', "App\Models\Transport\TrVehicle")->groupBy('supplier_type', true)
                ->map(function($s){
                    return array_unique(array_column($s->toArray(), 'supplier_id'));
                });
            // dd($supplierModal);
            $supplierList = [];
            if(count($supplierModal) > 0){
                foreach ($supplierModal as $supKey => $supIds) {
                    if($supKey != ''){
                        $supplierInstance = new $supKey;
                        // Get the primary key
                        $primaryKey = $supplierInstance->getKeyName();
                        $name = $supplierInstance->nameColumn??null;
                        if ($name != '') {
                            $supplierList[$supKey] = $supKey::whereIn($primaryKey, $supIds)->pluck($name, $primaryKey);
                        }
                    }
                    
                }
            }
            
            // prepare data
            collect($getBill)->map(function($q)use($getEntries, $getSupInfo, $getTransportBill, $getBillACHead, $units, $supplierList, $rateConveration, $currencies){
                $payable_journal = '';
                $payment_journal = '';
                $payable_issue = '';
                
                $payment_issue = '';
                $billACHead = $getBillACHead[$q->bill_receive_type]??'';
                $q->ac_head = $billACHead->code.'-'.$billACHead->name;
                $q->bill_name = Str::limit($billACHead->bill_type, 15);
                $q->invoice_no = Str::limit($q->invoice_no, 20);
                $q->code = Str::limit($q->code, 20);
                $q->unit_name = $units[$q->unit_id]??null;
                $q->payable_edit_status = 0;
                $q->payment_edit_status = 0;
                if($q->supplier_type == 'App\Models\Transport\TrVehicle'){
                    $q->supplier_id = null;
                    $q->bill_category = 'Direct';
                }

                $payableAmount = 0;
                $paymentAmount = 0;
                
                // Check if the entry exists
                if (isset($getEntries[$q->id])) {
                    // Bill Payable Amount
                    if (isset($getEntries[$q->id]['Bill Payable'])) {
                        $payableAmount = $getEntries[$q->id]['Bill Payable']->amount ?? 0;
                        // Apply exchange rate if currency is not BDT
                        if ($payableAmount > 0 && $q->currency != 2) {
                            $exchangeData = $this->applyExchangeRate($payableAmount, $getEntries[$q->id]['Bill Payable']->exchange_rate_id, $q->currency, $rateConveration, $currencies);
                            if($exchangeData != null){
                                $payableAmount = $exchangeData['amount'];
                                $getEntries[$q->id]['Bill Payable']->exchange_info = ' ('.$exchangeData['currency'].'-'.$exchangeData['rate'].')';
                            }
                        }
                    }

                    // Bill Settlement Amount
                    if (isset($getEntries[$q->id]['Bill Settlement'])) {
                        $paymentAmount = $getEntries[$q->id]['Bill Settlement']->amount ?? 0;
                        // Apply exchange rate if currency is not BDT
                        if ($paymentAmount > 0 && $q->currency != 2) {
                            $exchangeData = $this->applyExchangeRate($paymentAmount, $getEntries[$q->id]['Bill Settlement']->exchange_rate_id, $q->currency, $rateConveration, $currencies);
                            if($exchangeData != null){
                                $paymentAmount = $exchangeData['amount'];
                                $getEntries[$q->id]['Bill Settlement']->exchange_info = ' ('.$exchangeData['currency'].'-'.$exchangeData['rate'].')';
                            }
                        }
                    }
                }

                $payableAmount = round($payableAmount);
                $paymentAmount = round($paymentAmount);
                if($q->bill_category == 'Direct'){
                    if(isset($getEntries[$q->id]) && isset($getEntries[$q->id]['Bill Payable'])){
                        $payable_journal = $getEntries[$q->id]['Bill Payable'];
                        $payable_issue = 'Wrong Journal';
                    }

                    if(isset($getEntries[$q->id]) && isset($getEntries[$q->id]['Bill Settlement'])){
                        $payment_journal = $getEntries[$q->id]['Bill Settlement'];
                        if($paymentAmount != round($q->amount)){
                            $payment_issue = 'Wrong Journal Amount';
                        }
                        
                    }elseif(in_array($q->status, [16])){
                        $payment_issue = 'Journal Missing';
                    }
                    
                    // payment journal section
                    if(in_array($q->status, [16])){
                        if(!isset($getEntries[$q->id]) && !isset($getEntries[$q->id]['Bill Settlement'])){
                            $payment_issue = 'Journal Missing';
                        }elseif(isset($getEntries[$q->id]['Bill Settlement']) && ($paymentAmount != round($q->amount))){
                            $payment_issue = 'Wrong Journal Amount';
                        }
                    }
                    // payment journal issue
                    if($paymentAmount > 0){
                        if(!isset($getEntries[$q->id]['Bill Settlement']->items['D'])){
                            $payment_issue = 'Debit Journal Missing';
                        }
                        if(!isset($getEntries[$q->id]['Bill Settlement']->items['C'])){
                            $payment_issue = 'Credit Journal Missing';
                        }
                        if($q->transport_bill_type == 0){
                            if(isset($getEntries[$q->id]['Bill Settlement']->items['D']) && array_values($getEntries[$q->id]['Bill Settlement']->items['D']->toArray())[0]->chart_of_account_id != $billACHead->coa_id){
                                $payment_issue = 'Wrong A/C Head';
                            }
                            
                        }else{
                            if(isset($getTransportBill[$q->transport_bill_type])){
                                if(isset($getEntries[$q->id]['Bill Settlement']->items['D']) && array_values($getEntries[$q->id]['Bill Settlement']->items['D']->toArray())[0]->chart_of_account_id != $getTransportBill[$q->transport_bill_type]->coa_id){
                                    $payment_issue = 'Wrong A/C Head';
                                }
                                if(isset($getTransportBill[$q->transport_bill_type]->coa_id)){
                                    $q->ac_head = $getTransportBill[$q->transport_bill_type]->code.'-'.$getTransportBill[$q->transport_bill_type]->name;
                                }
                            }else{
                                $payment_issue = 'A/C Head Missing';
                            }  
                        }
                    }
                    // if(isset($getEntries[$q->id]) && isset($getEntries[$q->id]['Bill Settlement'])){
                    //     if($getEntries[$q->id]['Bill Settlement']->journal_count > 1){
                    //         $payment_issue = 'Duplicate Journal';
                    //     }
                    // }
                }else{
                    
                    if(in_array($q->status, [7,9])){
                        
                        if(!isset($getEntries[$q->id]) && !isset($getEntries[$q->id]['Bill Payable'])){
                            $payable_issue = 'Journal Missing';
                        }elseif($payableAmount != round($q->amount)){
                            $payable_issue = 'Wrong Journal Amount';
                        }
                    }

                    // payable journal issue
                    if($payableAmount > 0){
                        if(!isset($getEntries[$q->id]['Bill Payable']->items['D'])){
                            $payable_issue = 'Debit Journal Missing';
                            
                        }
                        if(!isset($getEntries[$q->id]['Bill Payable']->items['C'])){
                            $payable_issue = 'Credit Journal Missing';
                            
                        }
                        if($q->transport_bill_type == 0){
                            if(isset($getEntries[$q->id]['Bill Payable']->items['D']) && array_values($getEntries[$q->id]['Bill Payable']->items['D']->toArray())[0]->chart_of_account_id != $billACHead->coa_id){
                                $payable_issue = 'Wrong A/C Head';
                                
                            }
                        }else{
                            if(isset($getTransportBill[$q->transport_bill_type])){
                                if(isset($getEntries[$q->id]['Bill Payable']->items['D']) && array_values($getEntries[$q->id]['Bill Payable']->items['D']->toArray())[0]->chart_of_account_id != $getTransportBill[$q->transport_bill_type]->coa_id){
                                    $payable_issue = 'Wrong A/C Head';
                                }
                                
                                if(isset($getTransportBill[$q->transport_bill_type]->coa_id)){
                                    $q->ac_head = $getTransportBill[$q->transport_bill_type]->code.'-'.$getTransportBill[$q->transport_bill_type]->name;
                                }
                            }else{
                                $payable_issue = 'A/C Head Missing';
                            }
                            
                        }
                    }
                    
                    // payment journal section
                    if(in_array($q->status, [16])){
                        
                        if(!isset($getEntries[$q->id]) && !isset($getEntries[$q->id]['Bill Settlement'])){
                            $payment_issue = 'Journal Missing';
                        }elseif(isset($getEntries[$q->id]['Bill Settlement']) && ($paymentAmount != round($q->amount))){
                            $payment_issue = 'Wrong Journal Amount';
                        }
                    }
                    if($paymentAmount > 0 && $payableAmount != $paymentAmount){
                        $payment_issue = 'Wrong Journal Amount';
                    }
                    
                    // payment journal issue
                    if($paymentAmount > 0){
                        if(!isset($getEntries[$q->id]['Bill Settlement']->items['D'])){
                            $payment_issue = 'Debit Journal Missing';
                        }
                        if(!isset($getEntries[$q->id]['Bill Settlement']->items['C'])){
                            $payment_issue = 'Credit Journal Missing';
                        }
                        if($q->transport_bill_type == 0){
                            // 
                        }else{
                            if(!isset($getTransportBill[$q->transport_bill_type])){
                                $payment_issue = 'A/C Head Missing';
                            }
                        }
                    }
                    if(isset($getEntries[$q->id]) && isset($getEntries[$q->id]['Bill Payable'])){
                        $payable_journal = $getEntries[$q->id]['Bill Payable'];
                        if($getEntries[$q->id]['Bill Payable']->journal_count > 1){
                            $payable_issue = 'Duplicate Journal';
                        }
                    }

                    if(isset($getEntries[$q->id]) && isset($getEntries[$q->id]['Bill Settlement'])){
                        $payment_journal = $getEntries[$q->id]['Bill Settlement'];
                        // if($getEntries[$q->id]['Bill Settlement']->journal_count > 1){
                        //     $payment_issue = 'Duplicate Journal';
                        // }
                    }
                }

                $q->payable_journal = $payable_journal;
                $q->payment_journal = $payment_journal;
                $q->payable_issue = $payable_issue;
                $q->payment_issue = $payment_issue;
                $q->sup_name = (int)$q->supplier_id > 0 && isset($supplierList[$q->supplier_type]) && isset($supplierList[$q->supplier_type][$q->supplier_id])?$supplierList[$q->supplier_type][$q->supplier_id]:null;
                $q->sup_name_filter = $q->sup_name == null?'(Blank)':$q->sup_name;
                $q->unit_name_filter = $q->unit_name == null?'(Blank)':$q->unit_name;
                $q->payable_issue_filter = $q->payable_issue == ''?'(Blank)':$q->payable_issue;
                $q->payment_issue_filter = $q->payment_issue == ''?'(Blank)':$q->payment_issue;
                $q->payable_journal_filter = $q->payable_journal == ''?'(Blank)':$q->payable_journal->code;
                $q->payment_journal_filter = $q->payment_journal == ''?'(Blank)':$q->payment_journal->code;
                if($q->bill_receive_type == 1){
                    $q->bill_name = $q->bill_name.' '.((isset($getTransportBill[$q->transport_bill_type]) && isset($getTransportBill[$q->transport_bill_type]->name))?$getTransportBill[$q->transport_bill_type]->name:null);
                }
                if ($payable_issue != '') {
                    if(strpos(strtolower($payable_issue), 'journal missing') === false){
                        $q->payable_edit_status = 1;
                    }
                }
                if ($payment_issue != '') {
                    if(strpos(strtolower($payment_issue), 'journal missing') === false){
                        $q->payment_edit_status = 1;
                    }
                }
                
                return $q;
            });
            
            $result = $this->getBillResultData($getBill);
            $result['billList'] = $getBill->values();
            $result['ac_head_info'] = array_values($getBillACHead->toArray());

            $data['type'] = 'success';
            $data['values'] = $result;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    // Function to handle the exchange rate conversion
    public function applyExchangeRate($amount, $exchangeRateId, $currency, $rateConveration, $currencies)
    {
        if ($exchangeRateId) {
            $exchangeRate = $rateConveration[$exchangeRateId]->rates ?? null;
            if ($exchangeRate) {
                $exchangeRateJson = json_decode($exchangeRate, true);
                $exchangeRateAmount = $exchangeRateJson[$currency]['buying_rate'] ?? 0;
                if ((float)$exchangeRateAmount > 0) {
                    return [
                        'rate' => $exchangeRateAmount,
                        'currency' => $currencies[$currency]??null,
                        'amount' => ($amount / $exchangeRateAmount)
                    ];
                }
            }
        }
        return null;
    }

    public function getBillResultData($getBill)
    {
        $result['bill_summary'] = [
            'total_bill' => collect($getBill)->count(),
            'total_bill_amount' => round(collect($getBill)->sum('amount'))??0
        ];
        $result['invNoList'] = collect($getBill)->sortBy('invoice_no')->pluck('invoice_no')->unique()->values()->toArray();
        $result['codeList'] = collect($getBill)->sortBy('code')->pluck('code')->unique()->values()->toArray();
        $result['unitList'] = collect($getBill)->sortBy('unit_name')->pluck('unit_name_filter')->unique()->values()->toArray();
        $result['billCategoryList'] = collect($getBill)->sortBy('bill_category')->pluck('bill_category')->unique()->values()->toArray();
        $result['acHeadList'] = collect($getBill)->sortBy('ac_head')->pluck('ac_head')->unique()->values()->toArray();
        $result['supList'] = collect($getBill)->sortBy('sup_name')->pluck('sup_name_filter')->unique()->values()->toArray();
        $result['payableIssueList'] = collect($getBill)->sortBy('payable_issue')->pluck('payable_issue_filter')->unique()->values()->toArray();
        $result['paymentIssueList'] = collect($getBill)->sortBy('payment_issue')->pluck('payment_issue_filter')->unique()->values()->toArray();
        $result['payableJournalList'] = collect($getBill)->sortBy('payable_journal')->pluck('payable_journal_filter')->unique()->values()->toArray();
        $result['paymentJournalList'] = collect($getBill)->sortBy('payment_journal')->pluck('payment_journal_filter')->unique()->values()->toArray();
        return $result;
    }

    public function filter(Request $request)
    {
        $data['type'] = 'error';
        try {
            $filter = $request->search;
            $getBill = collect($request->bill_list);
            if(isset($filter['unit_name']) && $filter['unit_name'] != null && count($filter['unit_name']) > 0){
                $getBill = collect($getBill)->whereIn('unit_name_filter', $filter['unit_name']);
            }
            if(isset($filter['invoice_no']) && $filter['invoice_no'] != null && count($filter['invoice_no']) > 0){
                $getBill = collect($getBill)->whereIn('invoice_no', $filter['invoice_no']);
            }
            if(isset($filter['code']) && $filter['code'] != null && count($filter['code']) > 0){
                $getBill = collect($getBill)->whereIn('code', $filter['code']);
            }
            if(isset($filter['bill_category']) && $filter['bill_category'] != null && count($filter['bill_category']) > 0){
                $getBill = collect($getBill)->whereIn('bill_category', $filter['bill_category']);
            }
            if(isset($filter['ac_head']) && $filter['ac_head'] != null && count($filter['ac_head']) > 0){
                $getBill = collect($getBill)->whereIn('ac_head', $filter['ac_head']);
            }
            if(isset($filter['sup_name']) && $filter['sup_name'] != null && count($filter['sup_name']) > 0){
                $getBill = collect($getBill)->whereIn('sup_name_filter', $filter['sup_name']);
            }
            if(isset($filter['payable_issue']) && $filter['payable_issue'] != null && count($filter['payable_issue']) > 0){
                $getBill = collect($getBill)->whereIn('payable_issue_filter', $filter['payable_issue']);
            }
            if(isset($filter['payable_journal']) && $filter['payable_journal'] != null && count($filter['payable_journal']) > 0){
                $getBill = collect($getBill)->whereIn('payable_journal_filter', $filter['payable_journal']);
            }
            if(isset($filter['payment_issue']) && $filter['payment_issue'] != null && count($filter['payment_issue']) > 0){
                $getBill = collect($getBill)->whereIn('payment_issue_filter', $filter['payment_issue']);
            }
            if(isset($filter['payment_journal']) && $filter['payment_journal'] != null && count($filter['payment_journal']) > 0){
                $getBill = collect($getBill)->whereIn('payment_journal_filter', $filter['payment_journal']);
            }

            $result = $this->getBillResultData($getBill);
            $result['billList'] = $getBill->values();
            
            $data['type'] = 'success';
            $data['values'] = $result;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function invSearch(Request $request)
    {
        if(empty($request->search_text)){
            return [];
        }
        $getBillQuery = DB::table('mbm_bt.bill_receive')
            ->select('invoice_no', 'id')
            ->where('invoice_no', 'LIKE', '%'.$request->search_text.'%');
        if(!empty($request->unit_ids) && count($request->unit_ids) > 0){
            $getBillQuery->whereIn('unit_id', $request->unit_ids);
        }
        if(!empty($request->bill_type_id) && $request->bill_type_id != "null" && count($request->bill_type_id) > 0){
            $getBillQuery->whereIn('bill_receive_type', $request->bill_type_id);
        }

        $getBill = $getBillQuery->limit(20)->get();
        return $getBill;
    }

    public function poSearch(Request $request)
    {
        if(empty($request->search_text)){
            return [];
        }
        $getBillQuery = DB::table('pms.purchase_orders')
            ->select('reference_no as po_no', 'id')
            ->where('reference_no', 'LIKE', '%'.$request->search_text.'%');
        if(!empty($request->unit_ids) && count($request->unit_ids) > 0){
            $getBillQuery->whereIn('hr_unit_id', $request->unit_ids);
        }

        $getBill = $getBillQuery->limit(20)->get();
        return $getBill;
    }

    public function supplierSearch(Request $request)
    {
        if(empty($request->search_text)){
            return [];
        }
        $getSupplierQuery = DB::table('mr_supplier')
            ->select('sup_name', 'sup_id')
            ->where('status', 1)
            ->where('sup_name', 'LIKE', '%'.$request->search_text.'%');
        $getSupplier = $getSupplierQuery->limit(20)->get();
        return $getSupplier;
    }
}
