<?php

namespace App\Http\Controllers\Commercial\Import\BankAcceptanceEntry;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportMaster;

class BankAcceptanceEntryController extends Controller
{
    public function index(){
        try {
            $data=[];

            return view('commercial/import/bank-acceptance-entry/index', compact('data'));
        } catch (\Exception $e) {
            $msg= $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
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
                     's.sup_name')
                    ->join('mbmcomm.btb_master AS b','a.btb_master_id','b.id')
                    ->join('mr_supplier as s','b.mr_supplier_id','=','s.sup_id')
                    ->join('cm_file as g', 'b.file_id', 'g.id')
                    ->join('mbmcomm.bill_of_entries as bill','a.id','=','bill.import_master_id')
                    ->orderByDesc('a.id')
                    ->where('a.btb_master_id',$q->id)
                    ->get();
                 
                    if(!$import_masters->isEmpty())
                    {
                        $q->bill_entries  = $import_masters;
                        return $q;
                    }
                    return null;
                })->filter();
            }
        }
        return response()->json($data);
    }
}
