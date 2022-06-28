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
        $file_no = 'GB499';
        $sales_contract = DB::table('cm_sales_contract_order as o')
        ->join('mr_order_entry as mo','o.mr_order_entry_order_id','=','mo.order_id')
        ->join('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        // ->join('cm_file as f','sc.file_no_id','=','f.id')
        // ->where('f.file_no',$file_no)
        ->orderBy('mo.order_id')
        ->select('mo.order_id','mo.order_code','pim.id as pi_id','pim.pi_no','pim.mr_supplier_sup_id')
        ->get();
        dd($sales_contract);
        
        SalesContract::with('amend_orders','cm_file')->whereHas('cm_file',function($q) use ($file_no){
            $q->where('file_no',$file_no);
        })->first();
        dd($sales_contract);
        $data['data'] = [];
        return view('commercial.import.BTB.index',$data);
    }

    public function file_information($file_no)
    {

    }
}
