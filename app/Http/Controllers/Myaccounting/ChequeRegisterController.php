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
                ->get();
                $data['beneficiary'] = User::get(['id', 'name', 'associate_id']);
            return view('accounting.backend.pages.chequeRegister.index', compact('title','data'));
        // }catch (\Throwable $th){
        //     return $this->backWithError($th->getMessage());
        // }
    }

    public function dataTable(Request $request)
    {
        $query = ChequeRegister::with([
            'bankAccount','subject','cheque_book_page'
            // 'supplierLedger.relSupplierPayment',
            // 'supplierLedger.supplier',
        ])
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('cheque_registers.name', 'like', "%{$request->search}%")
                ->orWhere('cheque_registers.bank_name', 'like', "%{$request->search}%")
                ->orWhere('cheque_registers.number', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('cheque_registers.id');
        });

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

            $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
            ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
            ->where('cb.bank_account_id',$request->bank_account_id)
            ->whereNull('cbp.entry_id')
            ->select('cbp.*')
            ->orderBy('cbp.id','asc')
            ->first();

            if($cheque_book_page)
            {
                $json_details = [];

                $register = ChequeRegister::create([
                    'bank_account_id' => $request->bank_account_id,
                    'entry_id' => null,
                    'supplier_ledger_id' => null,
                    'cheque_date' => date('Y-m-d'),
                    'source' => 'bank-payment',
                    'type' => $request->beneficiary ? 'cheque' : 'cash',
                    'debit_credit' => 'C',
                    'amount' => $request->amount,
                    'narration' => $request->remarks,
                    'cheque_book_page_id' => $cheque_book_page->id,
                    'subject_type' => $request->beneficiary ? 'App\User' : NULL,
                    'subject_id' => $request->beneficiary ? $request->beneficiary : NULL
                ]);

                $json_details[] =  ['key'=> 'CHEQUE TYPE','value'=> 'CASH'];
                $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                $json_data = (object)[
                    'source_point' => 'CASH CHEQUE REGISTER',
                    'show_json_data' => 1,
                    'details' => $json_details,
                    'subject_id' => $register->id,
                    'subject_type' => 'cash_cheque',
                ];

                $item_data = [];
                $default_coa = accountDefaultSettings();
                array_push($item_data, [
                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                    'chart_of_account_id' => $default_coa['cash_in_hand_account'],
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

                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Cash Cheque', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
                $register = ChequeRegister::with(['bankAccount','subject','cheque_book_page'])->find($register->id);
                ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
                $register->update(['entry_id'=>$journal['entry']->id]);
                $data['value'] = $register;
                if($register->id)
                {
                    $data['status'] = 'success';
                    $data['message'] = 'New cash cheque registered and page number is '.$cheque_book_page->page_number;
                }else{
                    $data['message'] = 'Failed to register new cash cheque!';
                }
            }else{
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
                $chequeRegister = ChequeRegister::find($request->id);
                $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
                ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
                ->where('cb.bank_account_id',$chequeRegister->bank_account_id)
                ->whereNull('cbp.entry_id')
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
                        'debit_credit' => $chequeRegister->debit_credit,
                        'amount' => $chequeRegister->amount,
                        'narration' => $chequeRegister->narration,
                        'cheque_book_page_id' => $cheque_book_page->id,
                        'subject_type' => $chequeRegister->subject_type,
                        'subject_id' => $chequeRegister->subject_id,
                    ]);
                    ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$chequeRegister->entry_id]);
                    BillReceive::where(['cheque_register_id'=>$request->id])->update(['cheque_register_id'=>$register->id]);
                }
                $data['status'] = 'success';
                $data['message'] = 'New cheque registered';
                $data['page_no'] = $cheque_book_page->page_number;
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
}
