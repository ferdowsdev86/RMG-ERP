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

                $data['value'] = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
                ->select('acc.*','f.file_no','b.bank_name',
                's.sup_name','btb.lc_number',DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
                // ->join('mbmcomm.import_master as im','acc.cm_imp_data_entry_id','=','im.id')
                ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
                ->join('bank as b','btb.bank_id','=','b.id')
                ->join('cm_file as f','btb.file_id','=','f.id')
                ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
                ->whereNull('acc.deleted_at')
                ->where('acc.id',$bank_acceptance->id)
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

    public function lc_list($search_text)
    {
        $btb_masters = DB::table('mbmcomm.btb_master as btb')
        ->join('bank as b','btb.bank_id','=','b.id')
        ->where('btb.lc_number',"LIKE","%{$search_text}%")
        ->whereIn('btb.btb_type',0)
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
            ->select('acc.*','f.file_no','b.bank_name','btb.file_id','btb.bank_id',
            's.sup_name','btb.lc_number',DB::raw("(REPLACE(FORMAT(IFNULL(acc.value,0), 2), ',', '')) AS value"))
            ->join('mbmcomm.btb_master as btb','acc.btb_master_id','=','btb.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->where('acc.id', $request->id)->first();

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

}
