<?php

namespace App\Http\Controllers\Commercial\Import\BankAcceptanceEntry;

use App\User;
use DateTime;
use App\Models\Currency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\GlobalSetting\BankCoa;
use App\Models\Commercial\ImportMaster;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Commercial\CmBankAcceptanceImp;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Http\Requests\Commercial\BankAcceptanceEntryRequest;
use App\Http\Requests\Commercial\BankAcceptanceUpdateRequest;

class BankAcceptanceEntryController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 10000);
    }

    public function attributes()
    {
        $data['btb_types'] =  [
            '0' => 'Regular',
            '1' => 'TT',
            '3' => 'Chemical',
            '4' => 'Machinaries',
            '5' => 'RTGS',
            '6' => 'Others',
            '7' => 'Trading',
        ];
        $data['lc_types']   = DB::table('mbmcomm.setup_lc_type')->select('lc_type_name as name','id')->get()->keyBy('id');
        $data['tenor']      = DB::table('mbmcomm.setup_btb_from_date')->select('name','id')->get()->keyBy('id');
        $data['currencies'] = DB::table('currencies')->select('currency_name as name','currency_symbol as symbol','id')->get()->keyBy('id');
        $data['units']      = DB::table('hr_unit')->select('hr_unit_short_name as name','hr_unit_id as id')->get()->keyBy('id');
        $data['bank_accounts'] = DB::table('pms.bank_accounts')
            ->whereIn('bat_id',[1,2,3,4])
            ->whereNotNull('bank_id')
            ->selectRaw("id,bank_id,bank_name, CONCAT(LEFT(number, 3), REPEAT('X', LENGTH(number) - 6), RIGHT(number, 3)) as account_number,
            CASE WHEN bat_id = 4 THEN 3 ELSE bat_id END as bat_id,unit_id,chart_of_account_id as coa_id,CONCAT_WS('_',bank_id,unit_id) as bank_unit")
            ->get()
            ->groupBy('bank_unit')
            ->toArray();
        return response()->json($data);
    }

    public function index()
    {
        $payment_due_date_approver = auth()->user()->hasRole('Super Admin') || auth()->user()->can('Import Payment Due Date Approve') ? true : false;
        return view('commercial.import.bank-acceptance-entry.index', compact('payment_due_date_approver'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.cm_bank_acceptance_imp as a')
        ->join('mbmcomm.btb_master as btb', 'a.btb_master_id', '=', 'btb.id')
        ->join('mbmcomm.import_master as m', 'm.cm_bank_acpt_id', '=', 'a.id')
        ->join('bank as bnk','btb.bank_id','bnk.id')
        ->join('cm_file as f','btb.file_id','f.id')
        ->join('mr_supplier as sup','btb.mr_supplier_id','sup.sup_id')
        ->leftJoin('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
        ->leftJoin('mbmcomm.setup_lc_type as lt','btb.lc_type_id','=','lt.id')
        ->selectRaw("a.id,a.code,a.btb_master_id,f.file_no,btb.lc_number,btb.btb_type,sup.sup_name,btb.bank_id,bnk.short_code as bank,bnk.bank_name,btb.lc_period,
        f.hr_unit,btb.supplier_period,btb.from_date_id,btb.lc_currency as currency_id,btb.lc_status,btb.lc_type_id,btb.lc_date,a.bank_bill_no,a.bl_date,a.delivery_date,
        a.value,a.acceptance_date,a.due_date,a.supplier_due_date,a.exchange_rate,fd.name as from_date,a.acceptance_comm,a.days_of_int,a.interest_rate,a.dad_status,a.dad_erq,lt.lc_type_name,
        a.interest_amount,a.dad_amount,a.dad_date,a.reimbursement_charge,
        CASE WHEN a.actual_due_date IS NULL THEN a.due_date ELSE a.actual_due_date END as actual_due_date,
        CASE WHEN a.actual_supplier_due_date IS NULL THEN a.supplier_due_date ELSE a.actual_supplier_due_date END as actual_supplier_due_date,
        (CASE WHEN btb.mr_cat_id = '2,3' OR btb.mr_cat_id = '3,2' THEN 'ACC'
         WHEN btb.mr_cat_id = '1' THEN 'FAB'
         WHEN btb.mr_cat_id = '2' THEN 'ACC'
         WHEN btb.mr_cat_id = '3' THEN 'ACC'
         WHEN btb.mr_cat_id = '4' THEN 'MACHINE'
         WHEN btb.mr_cat_id = '5' THEN 'CHEMICAL'
         WHEN btb.mr_cat_id = '6' THEN 'STONE ATTACHMENT'
         ELSE 'FAB & ACC' END) AS item,GROUP_CONCAT(DISTINCT m.transp_doc_no1 SEPARATOR ', ') AS bl_no,a.acceptance_commission_accounts,a.accounts,a.bill_ex_rec_date,
         a.discre_date,a.discre_acp_date,a.negotiation_date,a.days,a.bank_frd_receive,a.libor_rate_present,a.libor_rate,a.due_provided_by,a.mix_period,bill_ex_drawn_by")
        ->groupBy('a.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            $q->where(function ($o) use ($search) {
                $o->where('a.code', 'like', "%{$search}%")
                ->orWhere('a.bank_bill_no', 'like', "%{$search}%")
                ->orWhere('btb.lc_number', 'like', "%{$search}%")
                ->orWhere('m.transp_doc_no1', 'like', "%{$search}%")
                ->orWhere('f.file_no', 'like', "%{$search}%")
                ->orWhere('bnk.short_code', 'like', "%{$search}%")
                ->orWhere('sup.sup_name', 'like', "%{$search}%");
                // only apply numeric cast if input is numeric
                if (is_numeric($search)) {
                    $o->orWhere('a.value', 'like', "%".(float)$search."%");
                }
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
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

    public function store(BankAcceptanceEntryRequest $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $bank_acceptance = CmBankAcceptanceImp::create(collect($request->validated())->merge([
                'code' => date('ymdhis'),
                'acceptance_commission_accounts' => json_encode($request->acceptance_commission_accounts),
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ])->all());

            DB::table('mbmcomm.import_master')->whereIn('id',collect($request->invoice_list)->pluck('id')->all())
            ->update(['cm_bank_acpt_id'=> $bank_acceptance->id,'bank_acceptance_status'=>1]);

            if($bank_acceptance)
            {

                if(!empty($request->acceptance_date) && $bank_acceptance->exchange_rate > 0)
                {
                    $today = date('Y-m-d');
                    $start = date('Y-m-01');
                    $end   = date('Y-m-03');
                    $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                    if($request->acceptance_date >= $lastMonthStart)
                    {
                        if(date('Y-m',strtotime($request->acceptance_date)) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                        {
                            $ledger = $this->ledger_data($bank_acceptance,$request);
                            if($ledger['status'] != true)
                            {
                                DB::rollBack();
                                $data['message'] = $ledger['message'];
                                return response()->json($data);
                            }
                            $loan_ledger = $this->loan_ledger_data($bank_acceptance,$request);

                            if($loan_ledger['status'] != true)
                            {
                                DB::rollBack();
                                $data['message'] = $loan_ledger['message'];
                                return response()->json($data);
                            }
                        }else{
                            DB::rollBack();
                            $data['message'] = "After ".date('Y-m-03')." cannot add previous month data";
                            return response()->json($data);
                        }
                    }else{
                        DB::rollBack();
                        $data['message'] = 'Cannot add old month data';
                        return response()->json($data);
                    }
                }

                $imports = collect(DB::table('mbmcomm.import_master as im')
                ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
                ->leftJoin('cm_file as f','btb.file_id','f.id')
                ->select('im.id','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','f.file_no',
                DB::raw("(REPLACE(FORMAT(IFNULL(im.pkg_value,0), 2), ',', '')) AS value"),'im.cm_bank_acpt_id')
                ->whereNotNull('im.cm_bank_acpt_id')
                ->where('cm_bank_acpt_id',$bank_acceptance->id)
                ->get())->groupBy('cm_bank_acpt_id');

                $data['value'] = collect(DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
                ->select('acc.*','f.file_no','b.bank_name',
                's.sup_name','btb.lc_number',DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
                // ->join('mbmcomm.import_master as im','acc.cm_imp_data_entry_id','=','im.id')
                ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
                ->join('bank as b','btb.bank_id','=','b.id')
                ->join('cm_file as f','btb.file_id','=','f.id')
                ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
                ->whereNull('acc.deleted_at')
                ->where('acc.id',$bank_acceptance->id)
                ->get())->map(function($q) use ($imports){
                    $imports = isset($imports[$q->id]) ? $imports[$q->id]  : "";
                    $q->bl_no = collect($imports)->count() > 0 ? implode(', ',collect($imports)->pluck('bl_no')->all()) : "";
                    $q->imports = $imports;
                    return $q;
                });
                $data['status'] = true;
                $data['message'] = 'Data Has Been Saved';
            }else{
                $data['message'] = 'Failed To Save Data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(BankAcceptanceUpdateRequest $request,$id)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $bank_acceptance = CmBankAcceptanceImp::findOrFail($request->id);

            if($bank_acceptance){

                    // $today = date('Y-m-d');
                    // $start = date('Y-m-01');
                    // $end   = date('Y-m-03');
                    // $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                    // if($request->acceptance_date >= $lastMonthStart)
                    // {
                    //     if(date('Y-m',strtotime($request->acceptance_date)) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                    //     {
                            $bank_acceptance->update(collect($request->validated())
                            ->merge([
                                'updated_by'=>auth()->user()->id,
                                'acceptance_commission_accounts' => json_encode($request->acceptance_commission_accounts),
                                ])->all());
                            if(!empty($request->acceptance_date) && $bank_acceptance->exchange_rate > 0)
                            {
                                $ledger = $this->ledger_data($bank_acceptance,$request);
                                if($ledger['status'] != true)
                                {
                                    DB::rollBack();
                                    $data['message'] = $ledger['message'];
                                    return response()->json($data);
                                }
                                $loan_ledger = $this->loan_ledger_data($bank_acceptance);

                                if($loan_ledger['status'] != true)
                                {
                                    DB::rollBack();
                                    $data['message'] = $loan_ledger['message'];
                                    return response()->json($data);
                                }
                            }
                            $data['value'] = $bank_acceptance;
                            $data['status'] = true;
                            $data['message'] = 'Data Has Been Updated';
                    //     }else{
                    //         DB::rollBack();
                    //         $data['message'] = "After ".date('Y-m-03')." cannot update previous month data";
                    //         return response()->json($data);
                    //     }
                    // }else{
                    //     DB::rollBack();
                    //     $data['message'] = 'Cannot update old month data';
                    //     return response()->json($data);
                    // }
                
            }else{
                $data['message'] = 'Failed To Update Data';
            }
            // dd('ok');
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function unlockPaymentDueDate($id){
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $qry = CmBankAcceptanceImp::find($id);
            $qry->dad_lock_status = 0;
            $qry->dad_unlock_approved_by = auth()->user()->id;
            $qry->dad_unlock_approved_at = now();
            if($qry->update()){
                $data['value'] = $qry;
                $data['status'] = true;
                $data['message'] = 'Payment Due Date has been Unlocked';
            }else{
                $data['message'] = 'Unable to Unlock Payment Due Date';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function destroy($id)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $bank_acceptance = CmBankAcceptanceImp::find($id);

            DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$id)->update(['cm_bank_acpt_id'=>null,'bank_acceptance_status'=>0]);

            if($bank_acceptance->delete()){
                $data['status'] = true;
                $data['message'] = 'Data Has Been Deleted';
            }else{
                $data['message'] = 'Failed To Delete Data';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function lc_list($search_text)
    {
        $btb_masters = DB::table('mbmcomm.btb_master as btb')
        ->join('bank as b','btb.bank_id','=','b.id')
        ->join('cm_file as f','btb.file_id','=','f.id')
        ->join('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
        ->join('mbmcomm.setup_lc_type as lt','btb.lc_type_id','=','lt.id')
        ->where('btb.lc_number',"LIKE","%{$search_text}%")
        ->whereIn('btb.btb_type',[0,3,4,6,7])
        ->whereNull('btb.close_date')
        ->select('btb.id','b.bank_name','f.hr_unit','btb.bank_id','btb.lc_number','btb.lc_period','btb.supplier_period','btb.from_date_id','fd.name as from_date','lt.lc_type_name')
        ->orderBy('btb.id')
        ->get();
        return response()->json($btb_masters);
    }

    public function lc_invoice_list($btb_master_id)
    {
        $from_date_id =  DB::table('mbmcomm.btb_master as btb')->where('id',$btb_master_id)->value('from_date_id');
        $import_data = DB::table('mbmcomm.import_master AS a')
        ->select(
            'a.id',
            'a.transp_doc_no1 as bl_no',
            'a.transp_doc_date as bl_date',
            'a.delivery',
            's.sup_name',
            DB::raw("(REPLACE(FORMAT(IFNULL(a.pkg_value,0), 2), ',', '')) AS value"),
            'g.file_no'
        )
        ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
        ->join('cm_file as g', 'b.file_id', 'g.id')
        ->leftJoin('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
        ->orderByDesc('a.id')
        ->where([['a.btb_master_id',$btb_master_id],['a.bank_acceptance_status',0]])
        ->when($from_date_id == 3,fn($q) => $q->orderBy('a.delivery','asc'))
        ->when($from_date_id != 3,fn($q) => $q->orderBy('a.transp_doc_date','asc'))
        ->get();

        $importIds = $import_data->pluck('id')->toArray();

        $importPi = DB::table('mbmcomm.import_child_pi as icp')
        ->join('mbmcomm.import_child as ic','icp.import_child_id','ic.id')
        ->join('cm_pi_master as pi','icp.cm_pi_master_id','pi.id')
        ->select('icp.cm_pi_master_id','ic.import_id','pi.audit_status','pi.pi_no')
        ->whereIn('ic.import_id',$importIds)
        ->get()->groupBy('import_id')->map(function($q){
            $non_audit_pi = $q->where('audit_status','<>',1);
            return [
                'status' => $non_audit_pi->count() > 0 ? true  : false,
                'message' => $non_audit_pi->count() > 0 ? implode(', ',$non_audit_pi->pluck('pi_no')->unique()->filter()->toArray()) : null
            ];
        });

        $data = collect($import_data)->map(function($q) use ($importPi){
            $q->status = $importPi[$q->id]['status'] ?? false;
            $q->message = $importPi[$q->id]['message'] ?? null;
            return $q;
        });

        return response()->json($data);
    }

    public function get_bill_payment($bnk_acpt_id)
    {
        try{
            $data['value'] = DB::table('mbmcomm.cm_dad')->where('bank_acceptance_id', $bnk_acpt_id)->first();
            $data['dad_status'] = DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id',
            $bnk_acpt_id)->first()->dad_status??null;
            $data['authorize_user_for_edit'] = true;
            if($data['value']){
                $users_permission = User::permission('Bank Acceptance Bill Payment')->get();
                $data['authorize_user_for_edit'] = $users_permission->contains('id', Auth::user()->id);
            }
            $data['type'] ='success';
            $data['message'] = 'Sucessfully payment bill stored';
            return $data;
        }catch(\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return$data;
        }
    }

    public function bill_payment_store(Request $request)
    {
        DB::beginTransaction();
        try{
            $cm_bank_acpt = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','f.file_no','u.hr_unit_short_name','u.hr_unit_id','b.bank_name','btb.file_id','btb.bank_id','s.sup_id',
            's.sup_name','s.sup_code','s.advance_account_id','btb.lc_number','btb.lc_status','l.lc_type_name','s.payable_account_id','c.currency_name',
            'btb.lc_type_id',DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
            ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
            ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('hr_unit as u','f.hr_unit','=','u.hr_unit_id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->leftJoin('currencies as c','btb.lc_currency','=','c.id')
            ->where('acc.id', $request->id)->first();
            if($cm_bank_acpt->dad_status != 1)
            {
                $today = date('Y-m-d');
                $start = date('Y-m-01');
                $end   = date('Y-m-03');
                $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                if($request->date >= $lastMonthStart)
                {
                    if(date('Y-m',strtotime($request->date)) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                    {
                        $import_master = implode(', ',DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$request->id)->pluck('transp_doc_no1')->toArray());

                        $cost_center = $this->financeService->cost_center_by_unit_dept($cm_bank_acpt->hr_unit_id,56);//56=Commercial Department

                        DB::table('mbmcomm.cm_dad')
                        ->updateOrInsert( ['bank_acceptance_id' => $request->id],
                        [
                            'transaction_date' => $request->date,
                            'days_of_int' => $request->days_of_int,
                            'amount' => -$request->dad_amount,
                            'currency_id' => $request->currency_id,
                            'int_rate' => $request->interest_rate,
                            'ex_rate' =>$request->ex_rate,
                            'particular' =>$cm_bank_acpt->file_no.' '.$cm_bank_acpt->lc_number.' [IBPV '.$request->value.' + Int '.($request->interest_amount ?? 0.00).' for days '.$request->days_of_int.' @ '.($request->interest_rate ?? 0).']',
                            'file_id' => $cm_bank_acpt->file_id??null,
                            'bank_id' => $cm_bank_acpt->bank_id??null,
                            'invoice_id' => $request->id,
                            'invoice_type'=>1,
                            'created_at' => date('Y-m-d H:i:s')
                        ]);
                        $currency_name = DB::table('currencies')->where('id',$request->currency_id)->value('currency_name');
                        $exchange_rate = $this->financeService->current_exchange_rate('USD',$request->date);
                        $buyingRate = $exchange_rate->buying_rate;
                        DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id', $request->id)->update([
                            'dad_date'=>$request->date,
                            'days_of_int'=>$request->days_of_int,
                            'interest_rate'=>$request->interest_rate,
                            'interest_amount'=> $currency_name == 'BDT' ? number_format($buyingRate*$request->interest_amount,2,'.','') : $request->interest_amount,
                            'dad_amount'=> $currency_name == 'BDT' ? number_format($buyingRate*$request->dad_amount,2,'.','') : $request->dad_amount,
                            'currency_id' => $request->currency_id,
                            'dad_status'=>1,
                            'dad_erq'=> $request->dad_erq,
                            'reimbursement_charge'=> $request->reimbursement_charge,
                            'updated_at' => date('Y-m-d H:i:s'),
                            'dad_time' => date('Y-m-d H:i:s'),
                            'dad_user_id' =>  auth()->user()->id,
                            'accounts' => json_encode($request->accounts)
                        ]);

                        $bank_coa =  $this->financeService->bank_coa($cm_bank_acpt->bank_id,$cm_bank_acpt->hr_unit_id);
                        $upas_interest_account_id = $bank_coa ? $bank_coa->upas_int_acc_id : null;//UPAS ACCOUNT
                        $upas_interest_payable_account_id = $bank_coa ? $bank_coa->upas_int_payable_acc_id : null;;//UPAS INTEREST ACCOUNT

                        // $bank_accounts =  $this->financeService->bank_accounts($cm_bank_acpt->bank_id);
                        //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=CD-NONDEG,6=NONE
                        // $bank_accounts = !$bank_accounts->isEmpty() ? collect($bank_accounts)->where('unit_id',$cm_bank_acpt->hr_unit_id)->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                        //     return collect($q)->first();
                        // }) : [];
                        // $bank_coa_account = isset($bank_accounts[$request->dad_erq]) ? $bank_accounts[$request->dad_erq]->chart_of_account_id : null;//HSBC
                        $upas_coa_account = $bank_coa ? $bank_coa->upas_acc_id : null;//HSBC UPAS
                        // $upas_expense_coa_account = $bank_coa ? $bank_coa->upas_expense_acc_id : null;//UPAS Expense

                        $default_coa = accountDefaultSettings();


                        $total_amount = number_format($request->dad_amount * ($currency_name == 'BDT' ? 1 : $buyingRate),2,'.','');
                        $interest_amount = number_format($request->interest_amount * ($currency_name == 'BDT' ? 1 : $buyingRate),2,'.','');
                        $acceptance_value = number_format($total_amount - ($interest_amount ?? 0),2,'.','');
                        $paidAmount = number_format($total_amount,2,'.','');
                        // dd($total_amount,$interest_amount,$acceptance_value);
                        $journal_entries = Entry::where('subject_id',$cm_bank_acpt->id)->whereIn('subject_type',['supplier_payment_loan_creation',
                        'interest_charging','git_bank_acceptane_imp'])->get();
                        $supplier_payment_loan_amount = collect($journal_entries)->where('subject_type','supplier_payment_loan_creation')->sum('debit');

                        $json_data = (object)[
                            'source_point' => 'LOAN SETTLEMENT',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'UNIT','value'=> $cm_bank_acpt->hr_unit_short_name],
                                ['key'=> 'BANK','value'=> $cm_bank_acpt->bank_name],
                                ['key'=> 'FILE NO.','value'=> $cm_bank_acpt->file_no],
                                ['key'=> 'L/C NO.','value'=> $cm_bank_acpt->lc_number],
                                ['key'=> 'FOREIGN/LOCAL','value'=> $cm_bank_acpt->lc_status],
                                ['key'=> 'TYPE','value'=> $cm_bank_acpt->lc_type_name],
                                ['key'=> 'B/L NO.','value'=> $import_master],
                                ['key'=> 'DOCUMENT VALUE','value'=> $currency_name.' '.$cm_bank_acpt->value],
                                ['key'=> 'INTEREST RATE (%)','value'=> $request->interest_rate],
                                ['key'=> 'INTEREST VALUE','value'=> $currency_name.' '.$request->interest_amount],
                                // ['key'=>  ($request->dad_erq == 2 ? 'ERQ' : 'DAD').' VALUE','value'=> $cm_bank_acpt->currency_name.' '.$request->dad_amount],

                            ],
                            'subject_id' => $cm_bank_acpt->id,
                            'subject_type' => 'loan_settlement',
                            'unit_id'=>$cm_bank_acpt->hr_unit_id
                        ];

                        $item_data = [];

                        $provision_interest_amount =  number_format(collect($journal_entries)->where('subject_type','interest_charging')->sum('debit'),2,'.','');

                        $totalSum = 0;
                        if($upas_interest_payable_account_id && $provision_interest_amount > 0)
                        {
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $upas_interest_payable_account_id,
                                'debit' => (float) $provision_interest_amount,
                                'credit' => 0,
                                'narration' => "Interest Payable :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master",
                                'type' => 'loan_settlement',
                                'source' => $cm_bank_acpt->id
                            ]);
                            $totalSum += $provision_interest_amount;

                        }
                        if($upas_interest_account_id && $interest_amount > 0)
                        {
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $upas_interest_account_id,
                                'debit' => $interest_amount > $provision_interest_amount ? (float)number_format($interest_amount - $provision_interest_amount,2,'.','') : 0,
                                'credit' => $interest_amount < $provision_interest_amount ? (float)number_format($provision_interest_amount - $interest_amount,2,'.','') : 0,
                                'narration' => "Interest on upas loan :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master",
                                'type' => 'loan_settlement',
                                'source' => $cm_bank_acpt->id
                            ]);
                            $totalSum += $interest_amount > $provision_interest_amount ? number_format($interest_amount - $provision_interest_amount,2,'.','') : 0;
                        }else{
                            if ($provision_interest_amount > 0) {
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $upas_interest_account_id,
                                    'debit' => 0,
                                    'credit' => $provision_interest_amount,
                                    'narration' => "Interest on upas loan :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master",
                                    'type' => 'loan_settlement',
                                    'source' => $cm_bank_acpt->id
                                ]);
                            }
                        }

                        $supplier_paid_amount = 0;
                        $supplier_payable_amount = collect($journal_entries)->where('subject_type','git_bank_acceptane_imp')->sum('credit');
                        $payableRate = number_format($supplier_payable_amount/$cm_bank_acpt->value,2,'.','');
                        $loanRate = 0;

                        if(in_array($cm_bank_acpt->lc_type_id,[2,3,6]))
                        {
                            if($upas_coa_account && $supplier_payment_loan_amount > 0)
                            {
                                $loanRate = number_format($supplier_payment_loan_amount/$cm_bank_acpt->value,2,'.','');
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $upas_coa_account,
                                    'debit' => (float) $supplier_payment_loan_amount,
                                    'credit' => 0,
                                    'narration' => "Settlement Payable :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master",
                                    'type' => 'loan_settlement',
                                    'source' =>$cm_bank_acpt->id
                                ]);
                                $totalSum += $supplier_payment_loan_amount;
                                $supplier_paid_amount = $supplier_payment_loan_amount;
                            }else{
                                if($supplier_payable_amount <= 0)
                                {
                                    $data['message'] = 'Acceptance payable journal missing';
                                    return $data;
                                }
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $cm_bank_acpt->payable_account_id,
                                    'debit' => (float) $supplier_payable_amount,
                                    'credit' => 0,
                                    'narration' => "Settlement Payable :: $cm_bank_acpt->sup_name ($cm_bank_acpt->sup_code) ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.: $import_master Material Value",
                                    'type' => 'loan_settlement',
                                    'source' => $cm_bank_acpt->id
                                ]);
                                $totalSum += $supplier_payable_amount;
                                $supplier_paid_amount = $supplier_payable_amount;
                            }
                        }else{
                            if($supplier_payable_amount <= 0)
                            {
                                $data['message'] = 'Acceptance payable journal missing';
                                return $data;
                            }
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $cm_bank_acpt->payable_account_id,
                                'debit' => (float) $supplier_payable_amount,
                                'credit' => 0,
                                'narration' => "Settlement Payable :: $cm_bank_acpt->sup_name ($cm_bank_acpt->sup_code) ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.: $import_master Material Value",
                                'type' => 'loan_settlement',
                                'source' => $cm_bank_acpt->id
                            ]);
                            $totalSum += $supplier_payable_amount;
                            $supplier_paid_amount = $supplier_payable_amount;
                        }
                        $reimbursement_items = [];
                        if($request->reimbursement_charge > 0)
                        {
                            $json_data->details[] = ['key'=> 'REIMBURSEMENT CHARGE','value'=> 'USD '.$request->reimbursement_charge];
                            
                        }
                        $paidAmount = 0;
                        foreach ($request->accounts as $index => $account) {
                            $bank_paid_amount = number_format($account['dad_amount'] * ($currency_name == 'BDT' ? 1 : $buyingRate),2,'.','');
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $account['coa_id'],
                                'debit' => 0,
                                'credit' => (float) $bank_paid_amount,
                                'narration' => "Settlement Payment :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master",
                                'type' => 'loan_settlement',
                                'source' => $cm_bank_acpt->id,
                            ]);
                            $paidAmount += $bank_paid_amount;
                            $json_data->details[] = ['key'=> ($account['type'] == 1 ? 'CD' : ($account['type'] == 2 ? 'ERQ' : 'DAD')).' VALUE','value'=> $cm_bank_acpt->currency_name.' '.$account['dad_amount']];
                            if($request->reimbursement_charge > 0 && $index == 0)
                            {
                                $reimbursement_amount = number_format($request->reimbursement_charge * ($currency_name == 'BDT' ? 1 : $buyingRate),2,'.','');
                                array_push($reimbursement_items, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $default_coa['bci_acc_id'],
                                    'debit' => (float) $reimbursement_amount,
                                    'credit' => 0,
                                    'narration' => "Reimbursement Charge :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master (".$request->reimbursement_charge." * ".($currency_name == 'BDT' ? 1 : $buyingRate).")",
                                    'type' => 'bank_reimbursement_charge',
                                    'source' => $cm_bank_acpt->id,
                                ]);
                                array_push($reimbursement_items, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $account['coa_id'],
                                    'debit' => 0,
                                    'credit' => (float) $reimbursement_amount,
                                    'narration' => "Reimbursement Charge :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master (".$request->reimbursement_charge." * ".($currency_name == 'BDT' ? 1 : $buyingRate).")",
                                    'type' => 'bank_reimbursement_charge',
                                    'source' => $cm_bank_acpt->id,
                                ]);
                                
                            }
                        
                        }

                        
                        $gain = $loss = 0;
                        if($supplier_payment_loan_amount > 0)
                        {
                            if($supplier_payment_loan_amount > $acceptance_value)
                            {
                                $gain = number_format($supplier_payment_loan_amount - $acceptance_value,2,'.','');
                            }elseif($supplier_payment_loan_amount < $acceptance_value){
                                $loss = number_format($acceptance_value - $supplier_payment_loan_amount ,2,'.','');
                            }
                        }else{
                            $supplier_payable_amount = collect($journal_entries)->where('subject_type','git_bank_acceptane_imp')->sum('credit');
                            if($supplier_payable_amount > $acceptance_value)
                            {
                                $gain = number_format($supplier_payable_amount - $acceptance_value,2,'.','');
                            }elseif($supplier_payable_amount < $acceptance_value){
                                $loss = number_format($acceptance_value - $supplier_payable_amount ,2,'.','');
                            }
                        }

                        if($default_coa['currency_gain_loss_account'] && ($gain > 0 || $loss > 0))
                        {
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $default_coa['currency_gain_loss_account'],
                                'debit' => $loss > 0 ? (float) $loss : 0,
                                'credit' => $gain > 0 ? (float) $gain : 0,
                                'narration' => "Settlement ".($gain > 0 ? 'Gain' : 'Loss')." :: ILC No. $cm_bank_acpt->lc_number ($cm_bank_acpt->lc_type_name) and B/L NO.:: $import_master",
                                'type' => 'loan_settlement',
                                'source' =>$cm_bank_acpt->id,
                            ]);
                        }

                        $json_data->details[] = ['key'=> 'PAYABLE CREATION EXCHANGE RATE','value'=> 'BDT '.$payableRate ];
                        if($loanRate > 0)
                        {
                            $json_data->details[] = ['key'=> 'LOAN CREATION EXCHANGE RATE','value'=> 'BDT '.$loanRate ];
                        }
                        if($currency_name != 'BDT')
                        {
                            $json_data->details[] = ['key'=> 'SETTLEMENT EXCHANGE RATE','value'=> 'BDT '.number_format($buyingRate,2,'.','')];
                        }

                        $json_data->details[] = ['key'=> 'DATE','value'=> date('d-M-y',strtotime($request->date))];

                        if((float) number_format(collect($item_data)->sum('debit'),2,'.','') == (float) number_format(collect($item_data)->sum('credit'),2,'.',''))
                        {
                            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request->date)), 1, '', (in_array($cm_bank_acpt->lc_type_id,[2,3]) ? 'LC Loan Settlement' : 'LC Supplier Payment'), $item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);//LS = Loan Settlement
                            if($journal['success'] == true)
                            {
                                if($cm_bank_acpt->loan_journal_status != 1)
                                {

                                    $supplier_ledger = (object)[
                                        'supplier_id' => $cm_bank_acpt->sup_id,
                                        'date' => $request->date,
                                        'debit' => $supplier_paid_amount,
                                        'credit' => 0,
                                        'payment_type' => 'bank-transfer',
                                        'payment_details' => 'Supplier Payment',
                                        'notes' =>  'Supplier Payment ::'.$cm_bank_acpt->lc_number.' B/L NO :: '. $import_master,
                                        'bank_account_id' => 0,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchange_rate->id,
                                        'supplier_type' => 1,
                                        'entry_id' => $journal['entry']->id
                                    ];
                                    $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,1);

                                    if(count($reimbursement_items) > 0)
                                    {
                                        $reimbursement_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request->date)), 1, '','Reimbursement Charge', $reimbursement_items, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                                        if($reimbursement_journal['success'] == false)
                                        {
                                            DB::rollback();
                                            $data['message'] = 'Failed to create reimbursement charge journal';
                                            return $data;
                                        }
                                    }
                                }
                                DB::commit();
                                $data['type']    = 'success';
                                $data['message'] = 'Sucessfully payment bill stored.';
                            }else{
                                DB::rollback();
                                $data['message'] = 'Failed to create payment journal';
                                return $data;
                            }
                        }else{
                            DB::rollback();
                            $data['message'] = 'Journal debit and credit balance mismatch';
                            return $data;
                        }
                    }else{
                        DB::rollBack();
                        $data['message'] = "After ".date('Y-m-03')." cannot add previous month data";
                        return response()->json($data);
                    }
                }else{
                    DB::rollBack();
                    $data['message'] = 'Cannot add old month data';
                    return response()->json($data);
                }
            }else{
                DB::rollback();
                $data['type'] = 'error';
                $data['message'] = 'Already paid';
            }
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        $data['accounts'] = json_encode($request->accounts);
        return $data;
    }

    protected function ledger_data($bank_acceptance,$data)
    {
        DB::beginTransaction();
        try {

            $accpt_jnl_flag = false;
            $accpt_comm_jnl_flag = false;
            $supplier_ledger_flag = false;
            $default_coa = accountDefaultSettings();
            // $git_coa_account = coa_info(102010101);//102010101= GIT-Material value
            $git_coa_account = $default_coa['git_material_acc_id'];

            $btb_master = DB::table('mbmcomm.btb_master as btb')
                ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
                ->join('mbmcomm.setup_lc_type as lt','btb.lc_type_id','lt.id')
                ->join('currencies as c','btb.lc_currency','c.id')
                ->select('btb.id','btb.lc_number','btb.file_id','s.sup_id','s.sup_name','s.payable_account_id','s.sup_code',
                DB::raw("'1' AS sup_type"),'btb.bank_id','btb.lc_status','lt.lc_type_name','c.currency_name')
                ->where('btb.id',$bank_acceptance->btb_master_id)
                ->first();

            $exchange_rate = $this->financeService->current_exchange_rate('USD',$bank_acceptance->acceptance_date);

            $file_info = $this->financeService->file_info($btb_master->file_id);
            $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
            $bank_coa = BankCoa::where([['bank_id',$btb_master->bank_id],['unit_id',$file_info->hr_unit]])->first();
            $import_master = implode(', ',DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$bank_acceptance->id)->pluck('transp_doc_no1')->toArray());

            $total_amount = number_format($bank_acceptance->value * ($data->exchange_rate ?? $exchange_rate->buying_rate),2,'.','');

            if(isset($data->invoice_list))
            {
                $invoices = collect($data->invoice_list)->map(function($q) use ($data,$exchange_rate){
                    $q['value'] = number_format($q['value'] * ($data->exchange_rate ?? $exchange_rate->buying_rate),2,'.','');
                    return $q;
                })->pluck('value','id')->all();
                foreach ($data->invoice_list as $key => $value) {
                    ImportMaster::find($value['id'])->update([
                        'acceptance_amount' => number_format($value['value'] * ($data->exchange_rate ?? $exchange_rate->buying_rate),2,'.',''),
                        'acceptance_rate'   => ($data->exchange_rate ?? $exchange_rate->buying_rate)
                    ]);
                }
            }else{
                $invoices = collect($data->imports)->map(function($q) use ($data,$exchange_rate){
                    $q['value'] = number_format($q['value'] * ($data->exchange_rate ?? $exchange_rate->buying_rate),2,'.','');
                    return $q;
                })->pluck('value','id')->all();
                foreach ($data->imports as $key => $value) {
                    ImportMaster::find($value['id'])->update([
                        'acceptance_amount' => number_format($value['value'] * ($data->exchange_rate ?? $exchange_rate->buying_rate),2,'.',''),
                        'acceptance_rate'   => ($data->exchange_rate ?? $exchange_rate->buying_rate)
                    ]);
                }
            }
            $today = date('Y-m-d');
            $start = date('Y-m-01');
            $end   = date('Y-m-03');
            $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
            if(!Entry::where(['subject_id' => $bank_acceptance->id,'subject_type' => 'git_bank_acceptane_imp'])->exists())
            {
                
                if($data->acceptance_date >= $lastMonthStart)
                {
                    if(date('Y-m',strtotime($data->acceptance_date)) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                    {
                        $json_data = (object)[
                            'source_point' => 'GIT Bank Acceptance',
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                                ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_master->lc_status)],
                                ['key'=> 'L/C TYPE','value'=> $btb_master->lc_type_name],
                                ['key'=> 'BANK','value'=> $data->bank],
                                ['key'=> 'B/L NO.','value'=> $import_master],
                                ['key'=> 'SUPPLIER','value'=> $btb_master->sup_name.' ['.$btb_master->sup_code.']'],
                                ['key'=> 'AMOUNT','value'=> 'BDT '.$total_amount],
                                ['key'=> 'DATE','value'=> date('d-M-Y',strtotime($bank_acceptance->acceptance_date))],
                                ['key'=> 'EXCHANGE RATE','value'=> ($data->exchange_rate ?? $exchange_rate->buying_rate)],
                                ['key'=> 'L/C CURRENCY','value'=> $btb_master->currency_name],
                            ],
                            'subject_id' => $bank_acceptance->id,
                            'subject_type' => 'git_bank_acceptane_imp',
                            'unit_id'=>$file_info->hr_unit
                        ];

                        $item_data = [];
                        if($git_coa_account && $btb_master->payable_account_id)
                        {
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $git_coa_account,
                                'debit' => $total_amount,
                                'credit' => 0,
                                'narration' => "GIT :: ILC No. $btb_master->lc_number ($btb_master->lc_type_name) and B/L NO.: $import_master",
                                'type' => 'git',
                                'source' => $bank_acceptance->id,
                            ]);
                            array_push($item_data, [
                                'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                'chart_of_account_id' => $btb_master->payable_account_id,
                                'debit' => 0,
                                'credit' => $total_amount,
                                'narration' => "GIT :: .$btb_master->sup_name ($btb_master->sup_code) ILC No. $btb_master->lc_number ($btb_master->lc_type_name) and B/L NO.: $import_master",
                                'type' => 'git',
                                'source' => $bank_acceptance->id
                            ]);

                            $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($bank_acceptance->acceptance_date)), 1, '', 'GIT', $item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data,json_encode($invoices));

                            if($journal['success'] == true)
                            {
                                $accpt_jnl_flag = true;
                                $supplier_ledger = (object)[
                                    'supplier_id' => $btb_master->sup_id,
                                    'date' => $bank_acceptance->acceptance_date,
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'payment_type' => 'bank-transfer',
                                    'payment_details' => 'GIT Supplier Trade Payable',
                                    'notes' => "GIT :: ILC No. $btb_master->lc_number ($btb_master->lc_type_name) and B/L NO.: $import_master Material Value",
                                    'bank_account_id' => 0,
                                    'supplier_payment_id' => 0,
                                    'exchange_rate_id' =>  $exchange_rate->id,
                                    'supplier_type' => $btb_master->sup_type,
                                    'entry_id' => $journal['entry']->id
                                ];
                                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,1);

                                if($supplier_ledger_data)
                                {
                                    $supplier_ledger_flag = true;
                                }
                            }


                        }else{
                            DB::rollBack();
                            return ['status' => false,'message' => 'Supplier payable account missing'];
                        }
                    }else{
                        DB::rollBack();
                        return ['status' => false,'message' =>  "After ".date('Y-m-03')." cannot update previous month data"];
                    }
                }else{
                    DB::rollBack();
                    return ['status' => false,'message' =>  "Cannot update payable old month data"];
                }
            }else{
                $accpt_jnl_flag = true;
                $supplier_ledger_flag = true;
            }

            if(count($data->acceptance_commission_accounts) > 0)
            {
                $old_data = $bank_acceptance->acceptance_commission_accounts ? collect(json_decode($bank_acceptance->acceptance_commission_accounts,true))->keyBy('id') : [];
                $new_data = collect($data->acceptance_commission_accounts)->keyBy('id');

                $removed_data = [];
                $not_changed = [];
                foreach ($old_data as $id => $comm) {
                    $key = number_format($comm['acceptance_comm'],2,'.','') . '_' . $comm['acceptance_comm_date'];
                    if(isset($new_data[$id]))
                    {
                        if($key != (number_format($new_data[$id]['acceptance_comm'],2,'.','').'_'.$new_data[$id]['acceptance_comm_date']))
                        {
                            $removed_data[] = $comm;
                        }else{

                            if(isset($new_data[$id]['entry_id']) && !empty($new_data[$id]['entry_id']))
                            {
                                $not_changed[] = $comm['id'];
                            }

                        }
                    }else{
                        $removed_data[] = $comm;
                    }
                }

                $entryIds = collect($removed_data)->pluck('entry_id')->toArray();
                $entries = Entry::where('subject_id',$bank_acceptance->id)
                ->whereIn('id',$entryIds)
                ->where('date','>=','2025-05-01')->get();

                if(!$entries->isEmpty())
                {
                    foreach ($entries as $entry) {
                        $entry_items = EntryItem::where('entry_id',$entry->id)->get();
                        if(!$entry_items->isEmpty())
                        {
                            $reverse_items  = [];
                            $entry_items = $entry_items->groupBy('chart_of_account_id')->map(function($q,$coa_id){
                                $entry_item_data = $q->first();
                                return (Object)[
                                    'cost_centre_id' => $entry_item_data->cost_centre_id,
                                    'chart_of_account_id' => $entry_item_data->chart_of_account_id,
                                    'narration' => $entry_item_data->narration,
                                    'amount' => abs($q->where('debit_credit','D')->sum('amount') - $q->where('debit_credit','C')->sum('amount')),
                                    'debit_credit' => $entry_item_data->debit_credit,
                                    'source' => $entry_item_data->source,
                                ];
                            })->where('amount','>',0)->all();

                            $reverse_json_data = (object)[
                                'source_point' => $entry->source_point,
                                'show_json_data' => 1,
                                'details' => $entry->json_details,
                                'subject_id' => $entry->subject_id,
                                'subject_type' => 'acceptance_commission_reverse',
                                'is_reversed' => 1,
                                'unit_id' => $entry->unit_id
                            ];
                            foreach ($entry_items as $entry_item) {
                                array_push($reverse_items, [
                                    'cost_centre_id' => $entry_item->cost_centre_id,
                                    'chart_of_account_id' => $entry_item->chart_of_account_id,
                                    'debit' => $entry_item->debit_credit == 'C' ? $entry_item->amount : 0,
                                    'credit' => $entry_item->debit_credit == 'D' ? $entry_item->amount : 0,
                                    'narration' => $entry_item->narration.". Reversed For Update",
                                    'type' => 'acceptance_commission',
                                    'source' => $entry_item->source,
                                ]);
                            }
                            $this->financeService->saveLedgerEntries(5,date('Y-m-d H:i:s',strtotime($entry->date)), 1, '', 'GIT', $reverse_items, $entry->exchange_rate_id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $reverse_json_data);
                        }
                    }
                }
                $accpt_comm_accounts = $data->acceptance_commission_accounts;

                foreach ($accpt_comm_accounts as $key => &$value) {
                    
                            if(!in_array($value['id'],$not_changed))
                            {
                                 if($value['acceptance_comm_date'] >= $lastMonthStart)
                                {
                                    if(date('Y-m',strtotime($value['acceptance_comm_date'])) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                                    {
                                        list($id,$acceptance_comm,$acceptance_comm_date,$coa_id,$type,$status) = [
                                            $value['id'],
                                            $value['acceptance_comm'],
                                            $value['acceptance_comm_date'],
                                            $value['coa_id'],
                                            $value['type'],
                                            $value['status']
                                        ];
                                        if($acceptance_comm_date >= '2025-08-01')
                                        {
                                            $value['entry_id'] = '';
                                            if($acceptance_comm > 0 && $coa_id)
                                            {
                                                $lc_commission_json_data = (object)[
                                                    'source_point' => 'GIT Acceptance Commission',
                                                    'show_json_data' => 1,
                                                    'details' => [
                                                        ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                                                        ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($btb_master->lc_status)],
                                                        ['key'=> 'L/C TYPE','value'=> $btb_master->lc_type_name],
                                                        ['key'=> 'BANK','value'=> $data->bank],
                                                        ['key'=> 'B/L NO.','value'=> $import_master],
                                                        ['key'=> 'SUPPLIER','value'=> $btb_master->sup_name.' ['.$btb_master->sup_code.']'],
                                                        ['key'=> 'ACCEPTANCE AMOUNT','value'=> 'BDT '.$total_amount],
                                                        ['key'=> 'ACCEPTANCE DATE','value'=> date('d-M-Y',strtotime($bank_acceptance->acceptance_date))],
                                                        ['key'=> 'EXCHANGE RATE','value'=> ($data->exchange_rate ?? $exchange_rate->buying_rate)],
                                                        ['key'=> 'L/C CURRENCY','value'=> $btb_master->currency_name],
                                                    ],
                                                    'subject_id' => $bank_acceptance->id,
                                                    'subject_type' => 'acceptance_commission',
                                                    'unit_id'=>$file_info->hr_unit
                                                ];

                                                $lc_item_data = [];
                                                if($default_coa['lc_com_cha_acc_id'] && $coa_id)
                                                {
                                                    array_push($lc_item_data, [
                                                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                                        'chart_of_account_id' => $default_coa['lc_com_cha_acc_id'],
                                                        'debit' => $acceptance_comm,
                                                        'credit' => 0,
                                                        'narration' => "GIT acceptance commission :: ILC No. $btb_master->lc_number ($btb_master->lc_type_name) and B/L NO.: $import_master",
                                                        'type' => 'acceptance_commission',
                                                        'source' => $bank_acceptance->id,
                                                    ]);
                                                    array_push($lc_item_data, [
                                                        'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                                        'chart_of_account_id' => $coa_id,
                                                        'debit' => 0,
                                                        'credit' => $acceptance_comm,
                                                        'narration' => "GIT acceptance commission:: ILC No. $btb_master->lc_number ($btb_master->lc_type_name) and B/L NO.: $import_master",
                                                        'type' => 'acceptance_commission',
                                                        'source' => $bank_acceptance->id
                                                    ]);
                                                    $commission_journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($acceptance_comm_date)), 1, '', 'GIT', $lc_item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $lc_commission_json_data,[]);
                                                    if($commission_journal['success'] == true)
                                                    {
                                                        $value['entry_id'] = $commission_journal['entry']->id;

                                                        $accpt_comm_jnl_flag = true;
                                                    }else{
                                                        $accpt_comm_jnl_flag = false;
                                                    }
                                                }
                                            }
                                        }else{
                                            $accpt_comm_jnl_flag = true;
                                        }
                                    }else{
                                        DB::rollBack();
                                        return ['status' => false,'message' =>  "After ".date('Y-m-03')." cannot update previous month data"];
                                    }
                                }else{
                                    DB::rollBack();
                                    return ['status' => false,'message' =>  "Cannot update old month commission data"];
                                }
                            }else{
                                $accpt_comm_jnl_flag = true;
                            }
                       

                }

                CmBankAcceptanceImp::findOrFail($bank_acceptance->id)->update([
                    'acceptance_commission_accounts' => json_encode($accpt_comm_accounts),
                ]);
            }else{
                $accpt_comm_jnl_flag = true;
            }

            if($accpt_jnl_flag == true && $supplier_ledger_flag == true && $accpt_comm_jnl_flag == true)
            {
                DB::commit();
                return ['status' => true,'message' => 'success'];
            }else{
                DB::rollBack();
                if($accpt_jnl_flag != true)
                {
                    return ['status' => false,'message' => 'Acceptance journal creation failed'];
                }elseif ($accpt_comm_jnl_flag != true) {
                    return ['status' => false,'message' => 'Acceptance commission journal creation failed'];
                }elseif ($supplier_ledger_flag != true) {
                    return ['status' => false,'message' => 'Supplier ledger creation failed'];
                }
            }

        } catch (\Throwable $th) {
            DB::rollBack();
            return ['status' => false,'message' =>  $th->getMessage()];
        }
    }

    protected function loan_ledger_data($bank_acceptance)
    {
        $data['status'] = true;
        $loan = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
        ->select('acc.*',
        DB::raw("'1' AS sup_type"),'s.sup_id','s.sup_name','s.sup_code','s.payable_account_id',
        'btb.lc_number','btb.lc_type_id','btb.company_id','btb.bank_id','btb.file_id',
        DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"),'lt.lc_type_name','c.currency_name','btb.lc_status')
        ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
        ->join('mbmcomm.setup_lc_type as lt','btb.lc_type_id','lt.id')
        ->join('currencies as c','btb.lc_currency','c.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->where('acc.id',$bank_acceptance->id)
        ->first();

        $import_master = implode(', ',DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$bank_acceptance->id)->pluck('transp_doc_no1')->toArray());
        if($loan->lc_type_id == 2)
        {
            DB::beginTransaction();
            try {
                if(!Entry::where(['subject_id' => $bank_acceptance->id,'subject_type' => 'supplier_payment_loan_creation'])->exists())
                {
                    $today = date('Y-m-d');
                    $start = date('Y-m-01');
                    $end   = date('Y-m-03');
                    $lastMonthStart = date('Y-m-01', strtotime('first day of last month'));
                    if($bank_acceptance->acceptance_date >= $lastMonthStart)
                    {
                        if(date('Y-m',strtotime($bank_acceptance->acceptance_date)) == date('Y-m',strtotime($today)) || ($today >= $start && $today <= $end))
                        {
                            $exchange_rate = $this->financeService->current_exchange_rate('USD',$bank_acceptance->acceptance_date);
                            $file_info = $this->financeService->file_info($loan->file_id);
                            $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                            $bank_accounts =  $this->financeService->bank_coa($loan->bank_id,$file_info->hr_unit);
                            $bank_coa_account = $bank_accounts ? $bank_accounts->upas_acc_id : null;//Bank UPAS

                            if($bank_coa_account && $loan->payable_account_id)
                            {
                                DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id',$loan->id)->update(['loan_journal_status'=>1]);
                                $total_amount = number_format($loan->value * ($bank_acceptance->exchange_rate ?? $exchange_rate->buying_rate),2,'.','');
                                $json_data = (object)[
                                    'source_point' => 'SUPPLIER PAYMENT & LOAN CREATION',
                                    'show_json_data' => 1,
                                    'details' => [
                                        ['key'=> 'L/C NO.','value'=> $loan->lc_number],
                                        ['key'=> 'FOREIGN/LOCAL','value'=> strtoupper($loan->lc_status)],
                                        ['key'=> 'L/C TYPE','value'=> $loan->lc_type_name],
                                        ['key'=> 'BANK','value'=> $data->bank],
                                        ['key'=> 'B/L NO.','value'=> $import_master],
                                        ['key'=> 'SUPPLIER','value'=> $loan->sup_name.' ['.$loan->sup_code.']'],
                                        ['key'=> 'AMOUNT','value'=> $total_amount],
                                        ['key'=> 'DATE','value'=> date('d-M-y',strtotime($bank_acceptance->acceptance_date))],
                                        ['key'=> 'EXCHANGE RATE','value'=> ($bank_acceptance->exchange_rate ?? $exchange_rate->buying_rate)],
                                        ['key'=> 'L/C CURRENCY','value'=> $loan->currency_name],
                                    ],
                                    'subject_id' => $bank_acceptance->id,
                                    'subject_type' => 'supplier_payment_loan_creation',
                                    'unit_id'=>$file_info->hr_unit
                                ];

                                $item_data = [];
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $loan->payable_account_id,
                                    'debit' => $total_amount,
                                    'credit' => 0,
                                    'narration' => "Suppier Payment & Loan Creation :: $loan->sup_name ($loan->sup_code) ILC No.$loan->lc_number and B/L No. $import_master",
                                    'type' => 'supplier_payment_loan_creation',
                                    'source' => $bank_acceptance->id
                                ]);
                                array_push($item_data, [
                                    'cost_centre_id' => $cost_center ? $cost_center->id : null,
                                    'chart_of_account_id' => $bank_coa_account,
                                    'debit' => 0,
                                    'credit' => $total_amount,
                                    'narration' => "Suppier Payment & Loan Creation :: ILC No.$loan->lc_number and B/L No. $import_master",
                                    'type' => 'supplier_payment_loan_creation',
                                    'source' => $bank_acceptance->id,
                                ]);

                                $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($bank_acceptance->acceptance_date)), 1, '', 'SPLC', $item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                                if($journal['success'] == true)
                                {
                                    $supplier_ledger = (object)[
                                        'supplier_id' => $loan->sup_id,
                                        'date' => $bank_acceptance->acceptance_date,
                                        'debit' => $total_amount,
                                        'credit' => 0,
                                        'payment_type' => 'bank-transfer',
                                        'payment_details' => 'Supplier Payment & Loan Creation',
                                        'notes' =>  'Supplier Payment & Loan Creation L/C NO.::'.$loan->lc_number.' B/L NO :: '. $import_master,
                                        'bank_account_id' => $bank_coa_account,
                                        'supplier_payment_id' => 0,
                                        'exchange_rate_id' =>  $exchange_rate->id,
                                        'supplier_type' => $loan->sup_type,
                                        'entry_id' => $journal['entry']->id
                                    ];
                                    $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger,1);
                                    if(!$supplier_ledger_data)
                                    {
                                        DB::rollBack();
                                        $data['status'] = false;
                                        $data['message'] = 'Supplier ledger creation failed';
                                    }
                                }else{
                                    DB::rollBack();
                                    $data['status'] = false;
                                    $data['message'] = 'Payment journal creation failed';
                                }
                            }else{
                                $data['status'] = false;
                                $data['message'] = 'Ledger head missing';
                            }
                        }else{
                            DB::rollBack();
                            return ['status' => false,'message' =>  "After ".date('Y-m-03')." cannot update previous month data"];
                        }
                    }else{
                        DB::rollBack();
                        return ['status' => false,'message' =>  "Cannot update old month data"];
                    }
                }else{
                    $data['status'] = true;
                }
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $data['status'] = false;
                $data['message'] = $th->getMessage();
            }
        }
        return $data;

    }

    public function consignments(int $id)
    {
        $imports = DB::table('mbmcomm.import_master')
            ->select('id', 'transp_doc_no1 as bl_no', 'transp_doc_date as bl_date','delivery', DB::raw("(REPLACE(FORMAT(IFNULL(pkg_value,0), 2), ',', '')) AS value"))
            ->where('cm_bank_acpt_id', $id)
            ->get();

        return response()->json($imports);
    }

}
