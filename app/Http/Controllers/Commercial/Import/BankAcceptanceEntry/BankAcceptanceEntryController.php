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

class BankAcceptanceEntryController extends Controller
{
    public function index(){
        try {
            $data['bank_acceptance'] = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','im.imp_code','im.transp_doc_date','f.file_no','b.bank_name',
            's.sup_name','btb.lc_number',DB::raw('(IFNULL(im.fab_value,0) + IFNULL(im.acc_value,0)) AS value'))
            ->join('mbmcomm.import_master as im','acc.cm_imp_data_entry_id','=','im.id')
            ->join('mbmcomm.btb_master as btb','im.btb_master_id','=','btb.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->whereNull('acc.deleted_at')
            ->get();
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
            // dd($request->validated());
            $bank_acceptance_entry = [];
            if(!empty($request->cm_imp_data_entry_id) && count($request->cm_imp_data_entry_id) > 0)
            {
                foreach ($request->cm_imp_data_entry_id as $import_id) {

                    $bank_acceptance_entry[] = CmBankAcceptanceImp::create(collect($request->all())->except(['btb_id','bank','cm_imp_data_entry_id'])->merge([
                        'cm_imp_data_entry_id'=>$import_id,
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s')
                    ])->all())->id;
                }
            }

            if(count($bank_acceptance_entry))
            {

                $data['value'] = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
                ->select('acc.*','im.imp_code','im.transp_doc_date','f.file_no','b.bank_name',
                's.sup_name','btb.lc_number',DB::raw('(IFNULL(im.fab_value,0) + IFNULL(im.acc_value,0)) AS value'))
                ->join('mbmcomm.import_master as im','acc.cm_imp_data_entry_id','=','im.id')
                ->join('mbmcomm.btb_master as btb','im.btb_master_id','=','btb.id')
                ->join('bank as b','btb.bank_id','=','b.id')
                ->join('cm_file as f','btb.file_id','=','f.id')
                ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
                ->whereNull('acc.deleted_at')
                ->whereIn('acc.id',$bank_acceptance_entry)
                ->get();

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
            // dd($request->all());
            $bank_acceptance = CmBankAcceptanceImp::findOrFail($request->id);
            if($bank_acceptance){
                $bank_acceptance->update(collect($request->validated())->merge(['updated_by'=>auth()->user()->id])->all());
                $data['value'] = $bank_acceptance;
                $data['status'] = true;
                $data['message'] = 'Data Has Been Updated';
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

    public function lc_number_list(Request $request)
    {
        $data = [];
        if($request->search)
        {
            $btb_masters = DB::table('mbmcomm.btb_master as btb')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->where('btb.lc_number',"LIKE","%{$request->search}%")
            ->whereNull('btb.close_date')
            ->select('btb.id','b.bank_name','btb.lc_number','btb.lc_period','btb.supplier_period')
            ->orderBy('btb.id')
            ->get();

            if($btb_masters)
            {
                $data = $btb_masters->map(function($q){
                    $import_masters = DB::table('mbmcomm.import_master AS a')
                    ->select('a.id','a.imp_code','a.transp_doc_date',DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value'),'g.file_no',
                     's.sup_name')
                    ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
                    ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
                    ->join('cm_file as g', 'b.file_id', 'g.id')
                    // ->leftJoin('mbmcomm.cm_bank_acceptance_imp as acc','a.id','=','acc.cm_imp_data_entry_id')
                    ->orderByDesc('a.id')
                    ->where('a.btb_master_id',$q->id)
                    // ->where(function($q){
                    //     $q->where('acc.id')->where('acc.deleted_at','<>','');
                    // })
                    // ->whereNull('acc.id')
                    // ->whereNull('acc.deleted_at')
                    ->get();

                    if(!$import_masters->isEmpty())
                    {
                        $import_masters = collect($import_masters)->map(function($m){
                            if(DB::table('mbmcomm.cm_bank_acceptance_imp')->where('cm_imp_data_entry_id',$m->id)->whereNull('deleted_at')->exists())
                            {
                                return null;
                            }else{
                                return $m;
                            }
                        })->filter();
                        $q->bill_entries  = $import_masters;
                        return $q;
                    }else{
                        $q->bill_entries  = [];
                        return $q;
                    }
                    return null;
                })->filter()->values();
            }
        }
        // dd($data);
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
            $amount = $request->amount <= 0 ? $request->amount : -$request->amount ;

            $cm_bank_acpt = DB::table('mbmcomm.cm_bank_acceptance_imp as a')
            ->leftJoin('mbmcomm.import_master as b','a.cm_imp_data_entry_id', 'b.id')
            ->leftJoin('mbmcomm.btb_master as c','b.btb_master_id', 'c.id')
            ->leftJoin('cm_file as d','c.file_id', 'd.id')
            ->select('a.*','b.imp_code','c.file_id','c.bank_id','d.file_no')
            ->where('a.id', $request->selected_imp_bank_acpt_id)->first();
            $cm_imp_data_entry_id = $cm_bank_acpt->cm_imp_data_entry_id??null;
            DB::table('mbmcomm.cm_dad')
            ->updateOrInsert( ['bank_acceptance_id' => $request->selected_imp_bank_acpt_id, 'import_master_id'=>$cm_imp_data_entry_id],
            [
                'transaction_date' => $request->date,
                'days_of_int' => $request->int_days,
                'amount' => $amount,
                'currency_id' => $request->currency_id,
                'int_rate' => $request->int_rate,
                'ex_rate' =>$request->ex_rate,
                'particular' =>$cm_bank_acpt->file_no.' '.$cm_bank_acpt->bank_bill_no.'[IBPV '.abs($amount+$request->int_rate).'+ Int '.$request->int_rate.' for days '.$request->int_days.' @ '.$request->ex_rate.']',
                'file_id' => $cm_bank_acpt->file_id??null,
                'bank_id' => $cm_bank_acpt->bank_id??null,
                'invoice_id' => $cm_bank_acpt->cm_imp_data_entry_id??null,
                'invoice_type'=>1,
            ]);
            DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id', $request->selected_imp_bank_acpt_id)->update([
                // 'dad_status'=>$request->dad
                'dad_status'=>1
            ]);
            DB::commit(); $data['type'] = 'success';
            $data['message'] = 'Sucessfully payment bill stored.';
            return $data;
        }catch(\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return$data;
        }
    }

}
