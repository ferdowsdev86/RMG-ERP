<?php

namespace App\Http\Controllers\Commercial\Import\BankAcceptanceEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\CmBankAcceptanceImp;
use App\Http\Requests\Commercial\BankAcceptanceEntryRequest;
use App\Http\Requests\Commercial\BankAcceptanceUpdateRequest;
use App\Models\Currency;
use App\User;
use Illuminate\Support\Facades\Auth;
use App\Services\Finance\FinanceService;
class BankAcceptanceEntryController extends Controller
{
    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index(){
        try {

            $imports = collect(DB::table('mbmcomm.import_master as im')
            ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
            ->leftJoin('cm_file as f','btb.file_id','f.id')
            ->select('im.id','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','f.file_no',
            DB::raw("(REPLACE(FORMAT(IFNULL(im.pkg_value,0), 2), ',', '')) AS value"),'im.cm_bank_acpt_id')
            ->whereNotNull('im.cm_bank_acpt_id')
            ->get())->groupBy('cm_bank_acpt_id');
            $data['bank_acceptance'] = collect(DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','f.file_no','b.bank_name',
            's.sup_name','btb.lc_number',DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
            ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->whereNull('acc.deleted_at')
            ->orderByDesc('acc.id')
            ->get())->map(function($q) use ($imports){
                $imports = isset($imports[$q->id]) ? $imports[$q->id]  : "";
                $q->bl_no = collect($imports)->count() > 0 ? implode(', ',collect($imports)->pluck('bl_no')->all()) : "";
                $q->imports = $imports;
                return $q;
            });



            $data['currencyList']= Currency::get();

            return view('commercial/import/bank-acceptance-entry/index', compact('data'));
        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

    public function store(BankAcceptanceEntryRequest $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $bank_acceptance = CmBankAcceptanceImp::create(collect($request->validated())->merge([
                'code' => date('ymdhis'),
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ])->all());

            DB::table('mbmcomm.import_master')->whereIn('id',collect($request->invoice_list)->pluck('id')->all())
            ->update(['cm_bank_acpt_id'=> $bank_acceptance->id,'bank_acceptance_status'=>1]);

            if($bank_acceptance)
            {
                $this->ledger_data($bank_acceptance);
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
                });;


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
                $bank_acceptance->update(collect($request->validated())->merge(['updated_by'=>auth()->user()->id])->all());
                // $result = $this->ledger_data($bank_acceptance);
                // if($result){
                    $data['value'] = $bank_acceptance;
                    $data['status'] = true;
                    $data['message'] = 'Data Has Been Updated';
                // }else{
                //     $data['message'] = 'Failed To Update Data';
                // }

            }else{
                $data['message'] = 'Failed To Update Data';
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
            $deleted = CmBankAcceptanceImp::find($id)->delete();
            if($deleted){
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
        ->where('btb.lc_number',"LIKE","%{$search_text}%")
        ->where('btb.btb_type',0)
        ->whereNull('btb.close_date')
        ->select('btb.id','b.bank_name','btb.lc_number','btb.lc_period','btb.supplier_period')
        ->orderBy('btb.id')
        ->get();

        return response()->json($btb_masters);
    }

    public function lc_invoice_list($btb_master_id)
    {
        $data = DB::table('mbmcomm.import_master AS a')
        ->select('a.id','a.transp_doc_no1 as bl_no','a.transp_doc_date as bl_date',DB::raw("(REPLACE(FORMAT(IFNULL(a.pkg_value,0), 2), ',', '')) AS value"),'g.file_no',
            's.sup_name')
        ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
        ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
        ->join('cm_file as g', 'b.file_id', 'g.id')
        ->orderByDesc('a.id')
        ->where([['a.btb_master_id',$btb_master_id],['a.bank_acceptance_status',0]])
        ->get();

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
            // dd($request->all());
            $cm_bank_acpt = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','f.file_no','b.bank_name','btb.file_id','btb.bank_id','s.sup_id',
            's.sup_name','s.sup_code','s.advance_account_id','btb.lc_number','btb.lc_type_id',DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
            ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->where('acc.id', $request->id)->first();

            $import_master = DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$request->id)->first();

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
            ]);
            DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id', $request->id)->update([
                'dad_date'=>$request->date,
                'exchange_rate'=>$request->exchange_rate,
                'days_of_int'=>$request->days_of_int,
                'interest_rate'=>$request->interest_rate,
                'interest_amount'=>$request->interest_amount,
                'dad_amount'=>$request->dad_amount,
                'currency_id' => $request->currency_id,
                'dad_status'=>1
            ]);
            if(!in_array($cm_bank_acpt->lc_type_id,[2,3])){
                $bank_coa_account = coa_info(102080202);
                $exchange_rate = $this->financeService->current_exchange_rate('USD');

                $total_amount = number_format($request->dad_amount * $exchange_rate->rate,2,'.','');
                $json_data = (object)[
                    'source_point' => 'TT SUPPLIER ADVANCE',
                    'show_json_data' => 1,
                    'details' => [
                        ['key'=> 'B/L NO.','value'=> $import_master->transp_doc_no1],
                        ['key'=> 'SUPPLIER','value'=> $cm_bank_acpt->sup_name.' ['.$cm_bank_acpt->sup_code.']'],
                        ['key'=> 'AMOUNT','value'=> $total_amount],
                        ['key'=> 'SUPPLIER PAYMENT','value'=> 'YES'],
                    ],
                    'subject_id' => $import_master->id,
                    'subject_type' => 'supplier_payment',
                ];

                $item_data = [];
                array_push($item_data, [
                    'cost_centre_id' => 2,
                    'chart_of_account_id' => $cm_bank_acpt->advance_account_id,
                    'debit' => $total_amount,
                    'credit' => 0,
                    'narration' => $cm_bank_acpt->sup_name.' ['.$cm_bank_acpt->sup_code.']',
                    'type' => 'supplier_payment',
                    'source' => $import_master->id
                ]);
                array_push($item_data, [
                    'cost_centre_id' => 2,
                    'chart_of_account_id' => $bank_coa_account->id,
                    'debit' => 0,
                    'credit' => $total_amount,
                    'narration' => "B/L NO :: $import_master->transp_doc_no1",
                    'type' => 'supplier_payment',
                    'source' => $import_master->id,
                ]);

                $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'SP', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);
                $supplier_ledger = (object)[
                    'supplier_id' => $cm_bank_acpt->sup_id,
                    'date' => date('Y-m-d'),
                    'debit' => $total_amount,
                    'credit' => 0,
                    'payment_type' => 'bank-transfer',
                    'payment_details' => 'Supplier Payment - Bank Advise',
                    'notes' =>  "B/L NO :: $import_master->transp_doc_no1",
                    'bank_account_id' => $bank_coa_account->id,
                    'supplier_payment_id' => 0,
                    'exchange_rate_id' =>  $exchange_rate->id
                ];

                $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger);

            }

            $data['type'] = 'success';
            $data['message'] = 'Sucessfully payment bill stored.';
            DB::commit();
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }
        return$data;
    }

    protected function ledger_data($bank_acceptance)
    {
        try {
            $git_coa_account = coa_info(1020105);//1020105= Goods in transit-Import
            $exchange_rate = $this->financeService->current_exchange_rate('USD');

            $btb_master = DB::table('mbmcomm.btb_master as btb')
                ->join('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
                ->select('btb.id','btb.lc_number','s.sup_id','s.sup_name','s.sup_code','s.payable_account_id')
                ->where('btb.id',$bank_acceptance->btb_master_id)
                ->first();

            $import_master = DB::table('mbmcomm.import_master')->where('cm_bank_acpt_id',$bank_acceptance->id)->first();

            $total_amount = number_format($bank_acceptance->value * $exchange_rate->rate,2,'.','');
            $json_data = (object)[
                'source_point' => 'GIT Bank Acceptance',
                'show_json_data' => 1,
                'details' => [
                    ['key'=> 'B/L NO.','value'=> $import_master->transp_doc_no1],
                    ['key'=> 'SUPPLIER','value'=> $btb_master->sup_name.' ['.$btb_master->sup_code.']'],
                    ['key'=> 'L/C NO.','value'=> $btb_master->lc_number],
                    ['key'=> 'AMOUNT','value'=> $total_amount],
                    ['key'=> 'GIT','value'=> 'YES'],
                ],
                'subject_id' => $import_master->id,
                'subject_type' => 'git_bank_acceptane_imp',
            ];

            $item_data = [];
            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $git_coa_account->id,
                'debit' => $total_amount,
                'credit' => 0,
                'narration' => "GIT :: $import_master->transp_doc_no1 Material",
                'type' => 'git',
                'source' => $bank_acceptance->id,
            ]);
            array_push($item_data, [
                'cost_centre_id' => 2,
                'chart_of_account_id' => $btb_master->payable_account_id,
                'debit' => 0,
                'credit' => $total_amount,
                'narration' => "GIT :: ".$btb_master->sup_name.' ['.$btb_master->sup_code.']',
                'type' => 'git',
                'source' => $bank_acceptance->id
            ]);
            $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'GIT', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);
            $supplier_ledger = (object)[
                'supplier_id' => $btb_master->sup_id,
                'date' => date('Y-m-d'),
                'debit' => 0,
                'credit' => $total_amount,
                'payment_type' => 'bank-transfer',
                'payment_details' => 'GIT Supplier Trade Payable',
                'notes' => "GIT :: [B/L NO.:$import_master->transp_doc_no1] Trade Payable",
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' =>  $exchange_rate->id
            ];

            $supplier_ledger_data =  $this->financeService->saveSupplierLedger($supplier_ledger);
            return $supplier_ledger_data ? true : false;

        } catch (\Throwable $th) {
            return false;
        }

    }

}
