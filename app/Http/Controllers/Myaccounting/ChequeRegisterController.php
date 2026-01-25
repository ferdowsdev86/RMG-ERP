<?php

namespace App\Http\Controllers\Myaccounting;

use App, DB, DataTables;
use Illuminate\Http\Request;
use App\User;
use \App\Models\PmsModels\Suppliers;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use \App\Models\PmsModels\Accounts\Tag;
use App\Models\BillTracking\BillReceive;
use App\Services\Finance\FinanceService;
use \App\Models\PmsModels\Accounts\Entry;
use \App\Models\PmsModels\SupplierLedgers;
use \App\Models\PmsModels\SupplierPayment;
use \App\Models\PmsModels\Accounts\Company;
use \App\Models\PmsModels\Accounts\Currency;
use \App\Models\PmsModels\Accounts\EntryItem;
use \App\Models\PmsModels\Accounts\EntryType;
use \App\Models\PmsModels\Accounts\CostCentre;
use \App\Models\PmsModels\Accounts\FiscalYear;
use \App\Models\PmsModels\Accounts\BankAccount;
use \App\Models\PmsModels\Accounts\CurrencyType;

use \App\Models\PmsModels\Accounts\ExchangeRate;
use \App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\ChequeBookPage;

use \App\Models\PmsModels\Accounts\ChartOfAccount;
use \App\Models\PmsModels\Accounts\ChequeRegister;
use \App\Models\PmsModels\Accounts\AdvanceCategory;
use \App\Models\PmsModels\Purchase\PurchaseOrderEntry;
use \App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use PDF;
use Rap2hpoutre\FastExcel\FastExcel;
class ChequeRegisterController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }
    public function index()
    {
        $title = 'Cheque Register';
        $data['banks'] = DB::table('pms.bank_accounts as b')
        ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
        ->selectRaw("b.*,u.hr_unit_name,u.hr_unit_short_name,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
        // ->where('b.type',1)
        ->get();
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->where('hr_unit_id','<>',5)->get();
        $data['cheque_approve'] = auth()->user()->canany(['Cheque Approve']) || auth()->user()->hasRole('Super Admin') ? true : false;
        $data['beneficiary'] = User::get(['id', 'name', 'associate_id']);
        $data['cheque_written_users'] = DB::table('users as u')
        ->join('pms.cheque_registers as cr', 'u.id', 'cr.created_by')
        ->select('u.id', 'u.name', 'u.associate_id')
        ->groupBy('cr.created_by')
        ->get();
        return view('accounting.backend.pages.chequeRegister.index', compact('title','data'));
    }

    public function dataTable(Request $request)
    {

        $unit_id = isset($request->unit_id) && is_array($request->unit_id) ? $request->unit_id : (!empty($request->unit_id) ? explode(',',$request->unit_id) : []);
        $bank_id = isset($request->bank_id) && is_array($request->bank_id) ? $request->bank_id : (!empty($request->bank_id) ? explode(',',$request->bank_id) : []);
        $created_by = isset($request->created_by) && is_array($request->created_by) ? $request->created_by : (!empty($request->created_by) ? explode(',',$request->created_by) : []);
        $from_date = isset($request->from_date) && !empty($request->from_date) ?  $request->from_date : '';
        $to_date = isset($request->to_date) && !empty($request->to_date) ?  $request->to_date : '';
        $from_create_date = isset($request->from_create_date) && !empty($request->from_create_date) ?  $request->from_create_date.' 00:00:01' : '';
        $to_create_date = isset($request->to_create_date) && !empty($request->to_create_date) ?  $request->to_create_date.' 23:59:59' : '';
        $query = ChequeRegister::with([
            'bankAccount.unit','subject','cheque_book_page','creator','entry'
        ])
        ->when(auth()->user()->canany(['Cheque Approve']) && !auth()->user()->hasRole('Super Admin'),function($q){
            $q->where('approval_status',0);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('cheque_registers.narration', 'like', "%{$request->search}%")
                ->orWhere('cheque_registers.beneficiary', 'like', "%{$request->search}%")
                ->orWhereHas('cheque_book_page', function ($query) use ($request) {
                    $query->where('page_number', 'like', "%{$request->search}%");
                })
                ->orWhereHas('bankAccount', function ($query) use ($request) {
                    $query->where('name', 'like', "%{$request->search}%")
                    ->orWhere('number', 'like', "%{$request->search}%")
                    ->orwhere('bank_name', 'like', "%{$request->search}%");
                });
                // ->orWhere('cheque_registers.bank_name', 'like', "%{$request->search}%")
                // ->orWhere('cheque_registers.number', 'like', "%{$request->search}%");
            });
        })
        ->when(count($unit_id) > 0,function($q) use ($unit_id){
            $q->whereHas('bankAccount.unit',function($u) use ($unit_id){
                $u->whereIn('unit_id',$unit_id);
            });
        })
        ->when(isset($request->cheque_no) && !empty($request->cheque_no),function($q) use ($request){
            $q->whereHas('cheque_book_page',function($u) use ($request){
                $u->where('page_number','LIKE',"%".$request->cheque_no."%");
            });
        })
        ->when(isset($request->narration) && !empty($request->narration),function($q) use ($request){
            $q->where('narration','LIKE',"%".$request->narration."%");
        })
        ->when(isset($request->cheque_amount) && !empty($request->cheque_amount),function($q) use ($request){
            $q->where('amount', 'LIKE',"%".$request->cheque_amount."%");
        })
        ->when(isset($request->tax_amount) && !empty($request->tax_amount),function($q) use ($request){
            $q->where('tax', 'LIKE',"%".$request->tax_amount."%");
        })
        ->when(isset($request->vat_amount) && !empty($request->vat_amount),function($q) use ($request){
            $q->where('vat', 'LIKE',"%".$request->vat_amount."%");
        })
        ->when(isset($request->journal_code) && !empty($request->journal_code),function($q) use ($request){
            $q->where('json_journal', 'LIKE',"%".$request->journal_code."%");
        })
        ->when(count($created_by) > 0,function($q) use ($created_by){
            $q->whereIn('created_by',$created_by);
        })
        ->when(count($bank_id) > 0,function($q) use ($bank_id){
            $q->whereIn('bank_account_id',$bank_id);
        })
        ->when(isset($request->type) && !empty($request->type),function($q) use ($request){
            $q->where('type',$request->type);
        })
        ->when($from_create_date && $to_create_date,function($q) use ($from_create_date,$to_create_date){
            $q->whereBetween('created_at',[$from_create_date,$to_create_date]);
        })
        ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('cheque_date',[$from_date,$to_date]);
        });

        if(isset($request->excel) && $request->excel == 'download')
        {
            $data = $query->whereHas('cheque_book_page',function($p){
                $p->where('is_damaged','<>',1);
            })->orderBy('cheque_registers.id','asc')->get();
            return $this->excelDownload($data);
        }

        $query = $query->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('cheque_registers.id');
        });

        if(isset($request->pdf) && $request->pdf == 'download')
        {
            $data = $query->whereHas('cheque_book_page',function($p){
                $p->where('is_damaged','<>',1);
            })->get()->map(function($q){
                if($q->cheque_book_page->is_damaged != 1)
                {
                    return (Object)[
                        'id' => $q->id,
                        'cheque_no' => $q->cheque_book_page->page_number,
                        'issue_date' => date('d-M-y',strtotime($q->cheque_date)),
                        'benificiary' => empty($q->beneficiary) && empty($q->subject_id) ? 'Cash' : ($q->beneficiary ? $q->beneficiary : $this->subject_data($q)),
                        'narration' => $q->narration,
                        'cheque_type' => $q->type == 'cash' ? 'Cash' : 'A/C Payee',
                        'tax' =>  $q->tax,
                        'vat' =>  $q->vat,
                        'amount' =>  $q->amount,
                        'prepared_by' => $q->creator->name,
                        'sign_by1' => 'Mr. Mehroz Sir / Mr. Kamran Sir',
                        'sign_by2' => 'Mr. Arif Sir / Sanjida Madam',
                        'bank_id' => $q->bank_account_id,
                        'bank_name' => $q->bankAccount->bank_name,
                        'account_no' => $q->bankAccount->number,
                        'unit_id' => $q->bankAccount->unit_id,
                        'unit_name' => $q->bankAccount->unit->hr_unit_short_name,
                        'unit_bank' => $q->bank_account_id.'_'.$q->bankAccount->unit_id
                    ];
                }
                return null;

            })->filter()->groupBy('unit_bank')->map(function($q){
                $unit_bank = $q->first();
                return (Object)[
                    'unit' => $unit_bank->unit_name,
                    'bank' => $unit_bank->bank_name,
                    'account_no' => $unit_bank->account_no,
                    'cheques' => collect($q)->sortBy('cheque_no'),
                    'total_tax' => collect($q)->sum('tax'),
                    'total_vat' => collect($q)->sum('vat'),
                    'total_amount' => collect($q)->sum('amount'),
                ];
            })->values();
            $filename = 'Cheque-Register-' . date('Y-m-d') . '.pdf';
            $pdf = PDF::loadView('accounting.backend.pages.chequeRegister.pdf', compact('data','from_date','to_date'), [], [
                'format' => 'A4-L',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
            ]);
            return $pdf->download($filename);
        }

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        $query = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    private function excelDownload($data)
    {
        $filename = storage_path('cheque-register.xlsx');
       (new FastExcel($data))->export($filename, function($q){
            return [
                'Unit' => $q->bankAccount->unit->hr_unit_short_name,
                'Bank Name' => $q->bankAccount->bank_name.' (A/C No.: '.$q->bankAccount->number.')',
                'Cheque No' => (int) $q->cheque_book_page->page_number,
                'Issue Date' => $q->cheque_date,
                'Beneficiary' => empty($q->beneficiary) && empty($q->subject_id) ? 'Cash' : ($q->beneficiary ? $q->beneficiary : $this->subject_data($q)),
                'Narration' => $q->narration,
                'Cheque Type' => $q->type == 'cash' ? 'Cash' : 'A/C Payee',
                'TDS Amount' => (float) $q->tax,
                'Vat' => (float) $q->vat,
                'Amount' => (float) $q->amount,
                'Prepared By' => $q->creator->name,
                'Print Status' => $q->cheque_book_page->print_status == 1 ? 'Printed' : 'Pending',
            ];
        });
        return response()->download($filename)->deleteFileAfterSend(true);
    }

    private function subject_data($value)
    {
        $name = '';

            if(str_replace('\\', '-', $value->subject_type) == 'App-Models-Merch-Supplier'){
                $name = $value->subject->sup_name;
            }elseif(str_replace('\\', '-', $value->subject_type) == 'App-Models-Transport-TrSupplier'){
                $name = $value->subject->name;
            }elseif(str_replace('\\', '-', $value->subject_type) == 'App-Models-Commercial-Setup-ShippingCompany'){
                $name = $value->subject->ship_company_name;
            }elseif(str_replace('\\', '-', $value->subject_type) == 'App-Models-Commercial-Setup-ExportForwarder'){
                $name = $value->subject->name;
            }elseif(str_replace('\\', '-', $value->subject_type) == 'App-Models-Commercial-Setup-InsuranceCompanyName'){
                $name = $value->subject->company_name;
            }elseif(str_replace('\\', '-', $value->subject_type) == 'App-Models-Commercial-Setup-CnfAgent'){
                $name = $value->subject->agent_name;
            }elseif(str_replace('\\', '-', $value->subject_type) == 'App-Models-PmsModels-Accounts-BankAccount'){
                $name = $value->subject->bank_name;
            }else{
                $name = $value->subject->name;
            }
        return $name;


    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try{
            $department_id = auth()->user()->employee->as_department_id;
            $bank_account = BankAccount::findOrFail($request->bank_account_id);
            $cost_center = CostCentre::where(['hr_department_id'=>$department_id,'hr_unit_id'=>$bank_account->unit_id])->first();
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            $cash_accounts= ChartOfAccount::whereIn('account_group_id',[221,222])->pluck('id','unit_id')->toArray();
            // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
            // ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
            // ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
            // ->where('cb.bank_account_id',$request->bank_account_id)
            // ->where('cbp.is_damaged','<>',1)
            // ->whereNull('cr.id')
            // ->select('cbp.*')
            // ->orderBy('cbp.id','asc')
            // ->first();

            $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
            ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
            ->where('cb.bank_account_id',$request->bank_account_id)
            ->where('cbp.is_damaged','<>',1)
            ->whereNull('cr.id')
            ->select('cbp.*')
            ->orderBy('cbp.id','asc')
            ->first();

            if($cheque_book_page) {
                $register = ChequeRegister::create([
                    'bank_account_id' => $request->bank_account_id,
                    'entry_id' => null,
                    'supplier_ledger_id' => null,
                    'cheque_date' => $request->cheque_date,
                    'source' => 'bank-payment',
                    'type' => $request->type,
                    'debit_credit' => 'C',
                    'amount' => $request->amount,
                    'vat' => $request->vat,
                    'tax' => $request->tax,
                    'narration' => $request->remarks,
                    'cheque_book_page_id' => $cheque_book_page->id,
                    'beneficiary' => $request->beneficiary ?? NULL,
                    'is_journal' => $request->is_journal
                    // 'subject_id' => $request->beneficiary ? $request->beneficiary : NULL
                ]);

                if ($request->is_journal == 1) {
                    $json_details = [];
                    $json_details[] =  ['key'=> 'CHEQUE TYPE','value'=> 'CASH'];
                    $json_details[] =  ['key'=> 'DATE','value'=> $request->cheque_date];
                    $json_data = (object)[
                        'source_point' => 'CASH CHEQUE REGISTER',
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $register->id,
                        'subject_type' => 'cash_cheque',
                        'unit_id' => $bank_account->unit_id
                    ];

                    $item_data = [];
                    // $default_coa = accountDefaultSettings();
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' => $cash_accounts[$bank_account->unit_id],
                        'debit' => $request->amount,
                        'credit' => 0,
                        'narration' => $request->remarks,
                        'type' => 'cash_cheque',
                        'source' => $register->id
                    ]);
                    array_push($item_data, [
                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                        'chart_of_account_id' =>  $bank_account->chart_of_account_id,
                        'debit' => 0,
                        'credit' => $request->amount,
                        'narration' => $request->remarks,
                        'type' => 'cash_cheque',
                        'source' => $register->id,
                    ]);

                    $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request->cheque_date)), 1, '', 'Cash Cheque', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement

                    $register = ChequeRegister::with(['bankAccount','subject','cheque_book_page'])->find($register->id);
                    ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
                    $register->update(['entry_id'=>$journal['entry']->id]);
                } else {
                    $register = ChequeRegister::with(['bankAccount','subject','cheque_book_page'])->find($register->id);
                }


                $data['value'] = $register;
                if ($register->id) {
                    $data['status'] = 'success';
                    $data['message'] = 'New cash cheque registered and page number is '.$cheque_book_page->page_number;
                } else {
                    $data['message'] = 'Failed to register new cash cheque!';
                }
            } else {
                $data['message'] = 'No cheque book found';
            }
            DB::commit();
        }catch (\Throwable $th){
           DB::rollback();
           $data['message'] =$th->getMessage();
        }
        return response()->json($data);
    }

    public function show($id)
    {
        try {
            $cheque = ChequeRegister::with([
                'bankAccount',
                'entry.exchangeRate.currency',
                'creator','cheque_book_page'
            ])->findOrFail($id);
            // dd($cheque);
            // $amount = ChequeRegister::where([
            //     'bank_account_id' => $cheque->bank_account_id,
            //     'cheque_number' => $cheque->cheque_number,
            // ])->sum('amount');
            $title = 'Cheque #'.$cheque->cheque_book_page->page_number;

            return viewMPDF('accounting.backend.pages.chequeRegister.cheque', [
                'title' => $title,
                'cheque' => $cheque,
                'amount' => $cheque->amount
            ], $title, $title, 'a5', 'L');
        }catch (\Throwable $th){
            return $this->backWithError($th->getMessage());
        }
    }

    public function chequeDateUpdate(Request $request)
    {
        $data['status'] = 'error';
        try {
            $result = ChequeRegister::find($request->id)->update([
                'cheque_date'=>$request->cheque_date,
                'cheque_date_updated_by' => auth()->user()->id,
                'cheque_date_update_datetime' => date('Y-m-d H:i:s')
            ]);
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Date updated';
            }else{
                $data['message'] = 'Failed to update date';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function chequePrintStatusUpdate(Request $request)
    {
        $data['status'] = 'error';
        try {
            $result = ChequeBookPage::find($request->cheque_book_page_id)->update([
                'print_status'=>1,
                'print_by' => auth()->user()->id,
                'print_datetime' => date('Y-m-d H:i:s')
            ]);
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Print status updated';
            }else{
                $data['message'] = 'Failed to update date';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function chequeDamageStatusUpdate(Request $request)
    {
        //dd($request->all());
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $result = ChequeBookPage::find($request->cheque_book_page_id)->update([
                'is_damaged'=>1,
                'damage_reason' => $request->damage_reason,
                'damaged_by' => auth()->user()->id,
                'damaged_at' => date('Y-m-d H:i:s')
            ]);
            if($result)
            {
                if($request->reuse){
                    //dd($request->all());
                    $chequeRegister = ChequeRegister::find($request->id);
                    // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                    // ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                    // ->where('cb.bank_account_id',$chequeRegister->bank_account_id)
                    // ->where(function($q){
                    //     $q->whereNull('cbp.entry_id')
                    //     ->where('cbp.is_damaged','<>',1);
                    // })
                    // ->select('cbp.*')
                    // ->orderBy('cbp.id','asc')
                    // ->first();

                    $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                        ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                        ->leftJoin('pms.cheque_registers as cr','cbp.id','cr.cheque_book_page_id')
                        ->where('cb.bank_account_id',$chequeRegister->bank_account_id)
                        ->where('cbp.is_damaged','<>',1)
                        ->whereNull('cr.id')
                        ->select('cbp.*')
                        ->orderBy('cbp.id','asc')
                        ->first();

                    if($cheque_book_page)
                    {
                        $register = ChequeRegister::create([
                            'bank_account_id' => $chequeRegister->bank_account_id,
                            'entry_id' => $chequeRegister->entry_id,
                            'supplier_ledger_id' => $chequeRegister->supplier_ledger_id,
                            'cheque_date' => $chequeRegister->cheque_date,
                            'source' => $chequeRegister->source,
                            'type' => $chequeRegister->type,
                            'cheque_number' => $cheque_book_page->page_number,
                            'debit_credit' => $chequeRegister->debit_credit,
                            'amount' => $chequeRegister->amount,
                            'narration' => $chequeRegister->narration,
                            'created_by' => auth()->user()->id,
                            'updated_by' => auth()->user()->id,
                            'created_at' => now(),
                            'cheque_book_page_id' => $cheque_book_page->id,
                            'subject_type' => $chequeRegister->subject_type,
                            'subject_id' => $chequeRegister->subject_id,
                            'cheque_date_updated_by' => $chequeRegister->cheque_date_updated_by,
                            'cheque_date_update_datetime' => $chequeRegister->cheque_date_update_datetime,
                            'approval_status' => $chequeRegister->approval_status,
                            'approved_by' => $chequeRegister->approved_by,
                            'approved_date' => $chequeRegister->approved_date,
                            'vat' => $chequeRegister->vat,
                            'tax_pct' => $chequeRegister->tax_pct,
                            'tax' => $chequeRegister->tax,
                            'beneficiary' => $chequeRegister->beneficiary,
                            'cr_id' => $chequeRegister->cr_id,
                            'approver_remarks' => $chequeRegister->approver_remarks,
                            'is_journal' => $chequeRegister->is_journal,
                            'json_journal' => $chequeRegister->json_journal
                        ]);
                        ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$chequeRegister->entry_id]);
                        BillReceive::where(['cheque_register_id'=>$request->id])->update(['cheque_register_id'=>$register->id]);
                    }
                    $data['status'] = 'success';
                    $data['message'] = 'New cheque registered';
                    $data['page_no'] = $cheque_book_page->page_number;
                } else {
                    $data['status'] = 'success';
                    $data['message'] = 'Selected cheque successfully damaged';
                }                
            }else{
                $data['message'] = 'Failed to update date';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function approvalStatusUpdate(Request $request)
    {
        $data['status'] = 'error';
        $result = ChequeRegister::whereIn('id',$request->ids)->update(['approval_status' => $request->status,'approved_by' => auth()->user()->id,'approved_date' => date('Y-m-d'),'approver_remarks'=>$request->comment]);
        if($result)
        {
            $data['status'] = 'success';
            $data['message'] = $request->status == 1 ? 'Approved successfully' : 'Rejected Successfully';
        }else{
            $data['message'] = $request->status == 1 ? 'Failed to approve' : 'Failed to rejected';
        }
        return response()->json($data);
    }
}
