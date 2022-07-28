<?php

namespace App\Http\Controllers\Commercial\Import\BankAcceptanceEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\CmBankAcceptanceImp;
use App\Http\Requests\Commercial\BankAcceptanceEntryRequest;
use App\Http\Requests\Commercial\BankAcceptanceUpdateRequest;

class BankAcceptanceEntryController extends Controller
{
    public function index(){
        try {
            $data['bank_acceptance'] = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','bill.entry_no','bill.entry_date','bill.assesment_value','f.file_no','b.bank_name',
            's.sup_name','btb.lc_number',DB::raw('(IFNULL(im.fab_value,0) + IFNULL(im.acc_value,0)) AS value'))
            ->join('mbmcomm.bill_of_entries as bill','acc.cm_imp_data_entry_id','=','bill.id')
            ->join('mbmcomm.import_master as im','bill.import_master_id','=','im.id')
            ->join('mbmcomm.btb_master as btb','im.btb_master_id','=','btb.id')
            ->join('bank as b','btb.bank_id','=','b.id')
            ->join('cm_file as f','btb.file_id','=','f.id')
            ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->whereNull('acc.deleted_at')
            ->get();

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
                foreach ($request->cm_imp_data_entry_id as $bill_id) {

                    $bank_acceptance_entry[] = CmBankAcceptanceImp::create(collect($request->all())->except(['btb_id','bank'])->merge([
                        'cm_imp_data_entry_id'=>$bill_id,
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s')
                    ])->all())->id;
                }
            }

            if(count($bank_acceptance_entry))
            {

                $data['value'] = DB::table('mbmcomm.cm_bank_acceptance_imp as acc')
            ->select('acc.*','bill.entry_no','bill.entry_date','bill.assesment_value','f.file_no','b.bank_name',
            's.sup_name','btb.lc_number',DB::raw('(IFNULL(im.fab_value,0) + IFNULL(im.acc_value,0)) AS value'))
            ->join('mbmcomm.bill_of_entries as bill','acc.cm_imp_data_entry_id','=','bill.id')
            ->join('mbmcomm.import_master as im','bill.import_master_id','=','im.id')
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
            ->select('btb.id','b.bank_name','btb.lc_number')
            ->orderBy('btb.id')
            ->get();

            if($btb_masters)
            {
                $data = $btb_masters->map(function($q){
                    $import_masters = DB::table('mbmcomm.import_master AS a')
                    ->select('bill.id','bill.entry_no','bill.entry_date','bill.assesment_value','g.file_no', 
                     's.sup_name','acc.id as accept_id')
                    ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
                    ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
                    ->join('cm_file as g', 'b.file_id', 'g.id')
                    ->join('mbmcomm.bill_of_entries as bill','a.id','=','bill.import_master_id')
                    ->leftJoin('mbmcomm.cm_bank_acceptance_imp as acc','bill.id','=','acc.cm_imp_data_entry_id')
                    ->orderByDesc('a.id')
                    ->where('a.btb_master_id',$q->id)
                    ->whereNull('acc.id')
                    ->get();
                    if(!$import_masters->isEmpty())
                    {
                        $q->bill_entries  = $import_masters;
                        return $q;
                    }
                    return null;
                })->filter()->values();
            }
        }

        return response()->json($data);
    }
}
