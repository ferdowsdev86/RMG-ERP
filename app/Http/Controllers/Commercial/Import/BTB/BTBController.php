<?php
namespace App\Http\Controllers\Commercial\Import\BTB;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\SalesContract;

class BTBController extends Controller
{
    public function index()
    {
        // $file_no = 'GB499';
        // $sales_contract = DB::table('cm_sales_contract_order as o')
        // ->join('mr_order_entry as mo','o.mr_order_entry_order_id','=','mo.order_id')
        // ->join('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        // ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        // ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        // ->join('cm_file as f','sc.file_no_id','=','f.id')
        // ->join('cm_bank as b','sc.btb_bank_id','=','b.id')
        // ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        // ->where('f.file_no',$file_no)
        // ->orderBy('mo.order_id')
        // ->select('mo.order_id','mo.order_code','pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date',
        // 'pim.mr_supplier_sup_id','s.sup_name','sc.btb_bank_id','b.bank_name')
        // ->get();
        // dd($sales_contract);
        
        // SalesContract::with('amend_orders','cm_file')->whereHas('cm_file',function($q) use ($file_no){
        //     $q->where('file_no',$file_no);
        // })->first();
        // dd($sales_contract);
        $data['lc_types'] = DB::table('mbmcomm.setup_lc_type')->select('id','lc_type_name')->where('status','A')->get();
        $data['btb_from_dates'] = DB::table('mbmcomm.setup_btb_from_date')->select('id','name')->where('status','A')->get();
        $data['btb_from_dates'] = DB::table('mbmcomm.setup_btb_from_date')->select('id','name')->where('status','A')->get();
        return view('commercial.import.BTB.index',compact('data'));
    }

    public function file_list(string $search_text)
    {
        $files = DB::table('cm_sales_contract as sc')
        ->join('cm_file as f','sc.file_no_id','=','f.id')
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->select('f.id','f.file_no')
        ->orderBy('f.file_no')
        ->distinct()
        ->get();

        return response()->json($files);
    }
    public function file_information(int $file_id)
    {
        // $pi_data = collect(DB::table('cm_sales_contract_order as o')
        // ->join('mr_order_entry as mo','o.mr_order_entry_order_id','=','mo.order_id')
        // ->join('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        // ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        // ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        // ->join('cm_bank as b','sc.btb_bank_id','=','b.id')
        // ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        // ->where('sc.file_no_id',$file_id)
        // ->orderBy('mo.order_id')
        // ->select('mo.order_id','mo.order_code','pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date',
        // 'pim.mr_supplier_sup_id','s.sup_name','sc.btb_bank_id','b.bank_name')
        // ->get())->groupBy('sup_name');
        $pi_data = collect(DB::table('cm_sales_contract_order as o')
        // ->join('mr_order_entry as mo','o.mr_order_entry_order_id','=','mo.order_id')
        ->join('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->join('cm_bank as b','sc.lc_open_bank_id','=','b.id')
        ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where('sc.file_no_id',$file_id)
        ->orderBy('o.mr_order_entry_order_id')
        ->select(
            //'mo.order_id','mo.order_code',
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date',
        'pim.mr_supplier_sup_id','s.sup_name','sc.lc_open_bank_id','b.bank_name')
        ->get())->groupBy('sup_name');
        // dd(DB::table('cm_sales_contract_order as o')
        // ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        // ->where('sc.file_no_id',$file_id)
        // ->select('o.*')->get());
        dd($pi_data);
        // return response()->json($files);
    }
}
