<?php
namespace App\Http\Controllers\Commercial\Import\BTB;

use stdClass;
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
        ->where('f.status',1)
        ->select('f.id','f.file_no')
        ->orderBy('f.file_no')
        ->distinct()
        ->get();

        return response()->json($files);
    }
    public function file_information(int $file_id)
    {

        $pi_data = DB::table('cm_sales_contract_order as o')
        ->join('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        ->join('mr_cat_item as i','pid.mr_cat_item_id','=','i.id')
        ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->join('cm_bank as b','sc.lc_open_bank_id','=','b.id')
        ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where('sc.file_no_id',$file_id)
        ->orderBy('o.mr_order_entry_order_id')
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
        'pim.mr_supplier_sup_id','s.sup_name','s.tenor_day','sc.lc_open_bank_id','b.bank_name','i.id as item_id','i.item_name','pid.order_id')
        ->get();
        
        $file_data = new stdClass;
        $file_data->bank_id = collect($pi_data)->first()->lc_open_bank_id;
        $file_data->bank_name = collect($pi_data)->first()->bank_name;
        $file_data->item_id = collect($pi_data)->first()->item_id;
        $file_data->item_name = collect($pi_data)->first()->item_name;
        $file_data->item_list = collect($pi_data)->groupBy('item_name')->map(function($i) use ($file_id){
            $item = new stdClass;
            $item->item_id = collect($i)->first()->item_id;
            $item->item_name = collect($i)->first()->item_name;
            $item->supplier_list = collect($i)->groupBy('sup_name')->map(function($q,$key) use ($file_id){
                $supplier = new stdClass;
                $supplier->supplier_name = $key;
                $supplier->supplier_id = collect($q)->first()->mr_supplier_sup_id;
                $supplier->tenor_day = collect($q)->first()->tenor_day;
                $supplier->lc_no  = date('Ymd').$file_id.collect($q)->first()->mr_supplier_sup_id;
                $supplier->lc_date  = date('Y-m-d');
                $supplier->pi_list = collect($q)->map(function($p){
                    $pi = new stdClass;
                    $pi->pi_id = $p->pi_id;
                    $pi->pi_no = $p->pi_no;
                    $pi->pi_date = $p->pi_date;
                    $pi->pi_value = $p->total_pi_value;
                    $pi->pi_qty = $p->total_pi_qty;
                    $pi->order_id = $p->order_id;
                    return $pi;
                })->values()->all();
                return $supplier;
            })->values()->all();
            return $item;
        })->values()->all();
        // dd($file_data);
        // ->groupBy('sup_name')->map(function($q,$key) use ($file_id){
        //     $supplier = new stdClass;
        //     $supplier->mr_supplier = $key;
        //     $supplier->mr_supplier_id = collect($q)->first()->mr_supplier_sup_id;
        //     $supplier->bank = collect($q)->first()->bank_name;
        //     $supplier->bank_id = collect($q)->first()->lc_open_bank_id;
        //     $supplier->lc_status = collect($q)->first()->pi_category;
        //     $supplier->lc_no  = date('Ymd').$file_id.collect($q)->first()->mr_supplier_sup_id;
        //     $supplier->lc_date  = date('Y-m-d');
        //     $supplier->pi_list = collect($q)->map(function($p){
        //         $pi = new stdClass;
        //         $pi->pi_id = $p->pi_id;
        //         $pi->pi_no = $p->pi_no;
        //         $pi->pi_date = $p->pi_date;
        //         $pi->pi_last_date = $p->pi_last_date;
        //         $pi->pi_value = $p->total_pi_value;
        //         $pi->pi_qty = $p->total_pi_qty;
        //         $pi->item_id = $p->item_id;
        //         $pi->item_name = $p->item_name;
        //         $pi->order_id = $p->order_id;
        //         return $pi;
        //     });
        //     $supplier->items = collect($q)->groupBy('item_name')->map(function($i){
        //         $item = new stdClass;
        //         $item->item_id = collect($i)->first()->item_id;
        //         $item->item_name = collect($i)->first()->item_name;
        //         $item->pi
        //         return $item;
        //     });
        //     return $supplier;
        // });
        // dd($pi_data);
        return response()->json($file_data);
    }
}
