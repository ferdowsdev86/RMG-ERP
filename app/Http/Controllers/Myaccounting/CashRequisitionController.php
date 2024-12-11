<?php
namespace App\Http\Controllers\Myaccounting;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\ChequeBookPage;
use App\Models\PmsModels\Accounts\ChequeRegister;
use App\Models\PmsModels\Accounts\CashRequisition;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class CashRequisitionController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
    }
    public function index()
    {
        $data['units'] = unit_by_id();
        $data['department_approve'] = auth()->user()->canany(['Cash Requisition Department Approve']);
        // $data['management_approve'] = auth()->user()->canany(['Cash Requisition Management Approve']);
        $data['cash_disburse']      = auth()->user()->canany(['Cash Requisition Disburse']);
        $data['date']      = date('Y-m-d');
        $data['banks'] = DB::table('pms.bank_accounts as b')
        ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
        ->selectRaw("b.*,u.hr_unit_name,u.hr_unit_short_name,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
        ->where('b.type',1)
        ->get();
        return auth()->user()->canany(['Cash Requisition']) ? view('accounting.backend.pages.cash-requisition.index',compact('data')) :  $this->backWithError('Unauthorized');
    }

    public function dataTable(Request $request)
    {
        $unit_id   = isset($request->unit_id) && is_array($request->unit_id) ? $request->unit_id : (!empty($request->unit_id) ? explode(',',$request->unit_id) : []);
        $bank_id   = isset($request->bank_id) && is_array($request->bank_id) ? $request->bank_id : (!empty($request->bank_id) ? explode(',',$request->bank_id) : []);
        $author_id = isset($request->author_id) && is_array($request->author_id) ? $request->author_id : (!empty($request->author_id) ? explode(',',$request->author_id) : []);
        $from_date = isset($request->from_date) && !empty($request->from_date) ?  $request->from_date : '';
        $to_date   = isset($request->to_date) && !empty($request->to_date) ?  $request->to_date : '';

        $query = DB::table('pms.cash_requisition as cr')
        ->join('hr_unit as u','cr.unit_id','u.hr_unit_id')
        ->join('users','cr.author_id','users.id')
        ->leftJoin('pms.bank_accounts as b','cr.bank_account_id','b.id')
        ->leftJoin('users as du','cr.dept_approved_by','du.id')
        ->leftJoin('users as mu','cr.mgt_approved_by','mu.id')
        ->selectRaw("cr.*,u.hr_unit_short_name,users.name as author_name,users.associate_id as author_id,
        du.name as dept_approver,mu.name as management_approver,b.bank_name,b.number")
        ->when(!auth()->user()->hasRole('Super Admin') && auth()->user()->canany(['Cash Requisition Department Approve']),function($q){
            $q->where('cr.status',1);
        })
        // ->when(!auth()->user()->hasRole('Super Admin') && auth()->user()->canany(['Cash Requisition Management Approve']),function($q){
        //     $q->where('cr.status',2);
        // })
        ->when(!auth()->user()->hasRole('Super Admin') && auth()->user()->canany(['Cash Requisition Disburse']),function($q){
            $q->whereIn('cr.status',[0,1,4]);
        })
        ->when(!auth()->user()->hasRole('Super Admin'),function($q){
            $q->where('cr.author_id',auth()->user()->id);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('u.hr_unit_name', 'like', "%{$request->search}%")
                ->orWhere('u.hr_unit_short_name', 'like', "%{$request->search}%")
                ->orWhere('users.name', 'like', "%{$request->search}%")
                ->orWhere('b.bank_name', 'like', "%{$request->search}%");
            });
        })
        ->when(count($unit_id) > 0,function($q) use ($unit_id){
            $q->whereIn('cr.unit_id',$unit_id);
        })
        ->when(count($bank_id) > 0,function($q) use ($bank_id){
            $q->whereIn('cr.bank_account_id',$bank_id);
        })
        ->when(count($author_id) > 0,function($q) use ($author_id){
            $q->whereIn('cr.auhtor_id',$author_id);
        })
        ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('cr.requisition_date',[$from_date,$to_date]);
        })
        // ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
        //     $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        // })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('cr.id');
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

    public function sendToApprove(int $id)
    {
        $data['status'] = 'error';
        try {
            $requisition = CashRequisition::findOrFail($id);
            $history = $requisition->history ? json_decode($requisition->history) : [];
            $history[] = (Object)[
                'name' => auth()->user()->name,
                'status' => 1,
                'message' => 'Sent to finance for  cash requisition approval',
                'date' => date('d-M-y',strtotime($requisition->requisition_date))
            ];
            $requisition->history = json_encode($history);
            $requisition->status = 1;
            if($requisition->update())
            {
                $data['status'] = 'success';
                $data['message'] = "Requisition sent to approve";
            }else{
                $data['message'] = 'Failed to send';
            }
        } catch (\Exception $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function changeStatus(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $total_requsitions = count($request->ids);
            $counter = 0;
            $requisitions = CashRequisition::whereIn('id',$request->ids)->get();
            if(auth()->user()->canany(['Cash Requisition Department Approve'])){
                if(!$requisitions->isEmpty())
                {
                    $users = User::permission('Cash Requisition Management Approve')->get();
                    $notifier_ids = !$users->isEmpty() ? implode(',',collect($users)->pluck('id')->all()) : null;
                    foreach ($requisitions as $requisition) {
                        $history = $requisition->history ? json_decode($requisition->history) : [];
                        $history[] = (Object)[
                            'name' => auth()->user()->name,
                            'status' => 1,
                            'message' => $request->comment ? $request->comment  : 'Approved',
                            'date' => date('d-M-y h:i:s A',)
                        ];
                        $result = $requisition->update([
                            'status' => $request->status == 1 ? 2  : 3,
                            'dept_approved_by' => auth()->user()->id,
                            'dept_remarks' => $request->comment,
                            'history' => json_encode($history),
                            'mgt_notifer_id' => $notifier_ids
                        ]);
                        if($result)
                        {
                            $counter++;
                        }
                    }
                }
            }

            // elseif (auth()->user()->canany(['Cash Requisition Management Approve'])) {
            //     if(!$requisitions->isEmpty())
            //     {
            //         foreach ($requisitions as $requisition) {
            //             $history = $requisition->history ? json_decode($requisition->history) : [];
            //             $history[] = (Object)[
            //                 'name' => auth()->user()->name,
            //                 'status' => 1,
            //                 'message' => $request->comment ? $request->comment  : 'Approved and sent to cash disburse',
            //                 'date' => date('d-M-y h:i:s A',)
            //             ];
            //             $result = $requisition->update([
            //                 'status' => $request->status == 1 ? 4 : 5,
            //                 'dept_approved_by' => auth()->user()->id,
            //                 'dept_remarks' => $request->comment,
            //                 'history' => json_encode($history)
            //             ]);
            //             if($result)
            //             {
            //                 $counter++;
            //             }
            //         }
            //     }
            // }
            if($total_requsitions == $counter)
            {
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = $request->status == 1 ? 'Requisitions approved successfully' : 'Requisitions rejected successfully';
            }else{
                DB::rollBack();
                $data['message'] = $request->status == 1 ? 'Failed to approve requisitions' : 'Failed to reject requisitions';
            }
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        try {
            $notifier_ids = null;
            if($request->type == 2)
            {
                $users = User::permission('Cash Requisition Department Approve')->get();
                $notifier_ids = !$users->isEmpty() ? implode(',',collect($users)->pluck('id')->all()) : null;
            }
            if(!empty($request->id))
            {
                $requisition = CashRequisition::findOrFail($request->id);
                $history     = $requisition->history ? json_decode($requisition->history) : [];
                $history[] = (Object)[
                    'name' => auth()->user()->name,
                    'status' => 1,
                    'message' => $request->type == 2 ? 'Sent to finance for cash requisition approval' : 'Requisition updated',
                    'date' => date('d-M-y h:i:s A')
                ];
                $requisition->update([
                    'history' => json_encode($history),
                    'dept_notifer_id' =>  $notifier_ids,
                    'status' => $request->type == 2 ? 1 : 0,//1=Sent to Finance Department Approval,0=Pending
                ]);
                if($requisition)
                {
                    $data['status'] = 'success';
                    $data['message'] = "Requisition no. $requisition->code  hsa been updated";
                }else{
                    $data['message'] = 'Failed to update requsition';
                }
            }else{
                $units            = unit_by_id();
                $unit_id          = $request->unit_id;
                $author_id        = auth()->user()->id;
                $department_id    = auth()->user()->employee->as_department_id;
                $code             = 'CR-'.$units[$unit_id]['hr_unit_short_name'].'-'.date('ymd').rand(111,999);
                $history          = [];
                $history[] = (Object)[
                    'name' => auth()->user()->name,
                    'status' => 1,
                    'message' => $request->type == 2 ? 'Sent to finance for  cash requisition approval' : 'Requisition created',
                    'date' =>date('d-M-y h:i:s A')
                ];
                $requisition = CashRequisition::create(collect($request->all())->except(['type'])->merge([
                    'author_id' => $author_id,
                    'department_id' => $department_id,
                    'code' => $code,
                    'dept_notifer_id' =>  $notifier_ids,
                    'history' => json_encode($history),
                    'status' => $request->type == 2 ? 1 : 0,//1=Sent to Finance Department Approval,0=Pending
                ])->all());
                if($requisition)
                {
                    $data['status'] = 'success';
                    $data['message'] = "Requisition no. $requisition->code  hsa been created";
                }else{
                    $data['message'] = 'Failed to create requsition';
                }
            }

        } catch (\Exception $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

    public function cashWithdraw(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            // $bank_account = BankAccount::findOrFail($request->bank_account_id);
            $cost_center = CostCentre::where(['hr_department_id'=>$request->department_id,'hr_unit_id'=>$request->unit_id])->first();
            $rate = getExchangeRates(1, date('Y-m-d H:i:s'), date('Y-m-d H:i:s'));
            // $exchangeRateId = isset($rate['rate']->id) ? $rate['rate']->id : false;
            // $cash_accounts= ChartOfAccount::whereIn('account_group_id',[221,222])->pluck('id','unit_id')->toArray();

            // $cheque_book_page = DB::table('pms.cheque_book_pages as cbp')
            // ->join('pms.cheque_books as cb','cbp.cheque_book_id','cb.id')
            // ->where('cb.bank_account_id',$request->bank_account_id)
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
                            ->where('cb.bank_account_id',$request->bank_account_id)
                            ->where('cbp.is_damaged','<>',1)
                            ->whereNull('cr.id')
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
                    'cheque_date' => $request->withdraw_date,
                    'source' => 'bank-payment',
                    'type' => $request->type,
                    'debit_credit' => 'C',
                    'amount' => $request->amount,
                    'vat' => 0,
                    'tax' => 0,
                    'narration' => $request->narration,
                    'cheque_book_page_id' => $cheque_book_page->id,
                    'beneficiary' => $request->beneficiary ?? NULL,
                    'cr_id' => $request->id
                ]);

                // $json_details[] =  ['key'=> 'CHEQUE TYPE','value'=> strtoupper($request->type)];
                // $json_details[] =  ['key'=> 'DATE','value'=> date('d-M-y')];
                // $json_data = (object)[
                //     'source_point' => 'CHEQUE REGISTER',
                //     'show_json_data' => 1,
                //     'details' => $json_details,
                //     'subject_id' => $register->id,
                //     'subject_type' => 'cash_cheque',
                // ];

                // $item_data = [];
                // $default_coa = accountDefaultSettings();
                // array_push($item_data, [
                //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
                //     'chart_of_account_id' => $cash_accounts[$request->unit_id],
                //     'debit' => $request->amount,
                //     'credit' => 0,
                //     'narration' => $request->remarks,
                //     'type' => 'cash_cheque',
                //     'source' => $register->id
                // ]);
                // array_push($item_data, [
                //     'cost_centre_id' => $cost_center ? $cost_center->id : null,
                //     'chart_of_account_id' =>  $bank_account->chart_of_account_id,
                //     'debit' => 0,
                //     'credit' => $request->amount,
                //     'narration' => $request->remarks,
                //     'type' => 'cash_cheque',
                //     'source' => $register->id,
                // ]);

                // $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'Cash Cheque', $item_data,  $exchangeRateId , 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
                // $register = ChequeRegister::with(['bankAccount','subject','cheque_book_page'])->find($register->id);
                // ChequeBookPage::find($cheque_book_page->id)->update(['entry_id'=>$journal['entry']->id]);
                // $register->update(['entry_id'=>$journal['entry']->id]);
                $data['value'] = $register;
                if($register->id)
                {
                    CashRequisition::findOrFail($request->id)->update([
                        'withdraw_date' => $request->withdraw_date,
                        'cheque_register_id' => $register->id,
                        'disburse_by' => auth()->user()->id,
                        'cost_center_id' => $cost_center,
                        'status' => 4
                    ]);
                    $data['status'] = 'success';
                    $data['message'] = 'New cheque registered and page number is '.$cheque_book_page->page_number;
                }else{
                    $data['message'] = 'Failed to register new cheque!';
                }
            }else{
                $data['message'] = 'No cheque book found';
            }

            DB::commit();
        } catch (\Exception $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}
