<?php
namespace App\Http\Controllers\Commercial\Import\BTB;

use stdClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\BTBChild;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\BTBChildPI;
use App\Models\Commercial\SalesContract;
use App\Http\Requests\Commercial\BTBFormRequest;

class BTBController extends Controller
{
    public function index()
    {
        $data['btb_master'] = collect(DB::table('mbmcomm.btb_master as btb')
        ->select('btb.*','f.file_no','b.bank_name','s.sup_name',
        'l.lc_type_name','fd.name as from_date_name',
        DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Interest'
         ELSE 'Without Interest' END AS interest"))
        ->join('cm_file as f','btb.file_id','=','f.id')
        ->join('cm_bank as b','btb.bank_id','=','b.id')
        // ->join('mr_cat_item as i','btb.mr_cat_item_id','=','i.id')
        ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->join('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
        ->join('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
        ->orderByDesc('btb.id')
        ->get())->map(function($q){
            $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$q->mr_cat_id))->pluck('mcat_name');
            if(count($items) > 0)
            {
                $q->item_name = rtrim(implode(',',collect($items)->all()),',');
            }
            return $q;
        });

        $data['lc_types'] = DB::table('mbmcomm.setup_lc_type')->select('id','lc_type_name')->where('status','A')->get();
        $data['btb_from_dates'] = DB::table('mbmcomm.setup_btb_from_date')->select('id','name')->where('status','A')->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->where('status',1)->get();
        $data['lc_charge'] = DB::table('mbmcomm.lc_charge')->first();
        return view('commercial.import.BTB.index',compact('data'));
    }

    public function store(BTBFormRequest $request)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {
            // dd($request->all());
            $btb_master = BTBMaster::create(collect($request->validated())
            ->except(['id','bank','item','btb_child'])
            ->merge(['mr_cat_id'=>rtrim(implode(',',collect($request->item_id)->keys()->all()),','),'mr_supplier_id'=>$request->mr_supplier_id,'created_by'=>auth()->user()->id,'created_at' => date('Y-m-d H:i:s')])
            ->all());
            if($btb_master)
            {
                if($request->has('btb_child'))
                {
                   
                    
                    foreach ($request->btb_child as $key => $value) {
                        $btb_child = BTBChild::create(collect($value)->except(['id','pi_id'])->merge(['btb_master_id' => $btb_master->id,'created_by'=>auth()->user()->id])->all());
                        $btb_child_pi = [];
                        foreach ($value['pi_id'] as $pi_id) {
                            $btb_child_pi[] = [
                                'btb_master_id' => $btb_master->id,
                                'btb_child_id' => $btb_child->id,
                                'cm_pi_master_id' =>$pi_id,
                                'created_at' => date('Y-m-d H:i:s')
                            ];
                        }
                        if(count($btb_child_pi) > 0)
                        {
                            BTBChildPI::insert($btb_child_pi);
                        }
                    }
                    // if(count($btb_child) > 0)
                    // {
                    //     $btb_master->btb_child()->sync($btb_child);
                    // }
                }
                
                $btb_master_value = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*','f.file_no','b.bank_name','s.sup_name',
                'l.lc_type_name','fd.name as from_date_name',
                DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Interest'
                 ELSE 'Without Interest' END AS interest"))
                ->join('cm_file as f','btb.file_id','=','f.id')
                ->join('cm_bank as b','btb.bank_id','=','b.id')
                ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
                ->join('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
                ->join('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
                ->where('btb.id',$btb_master->id)
                ->first();

                $item_name = "";
                $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$btb_master_value->mr_cat_id))->pluck('mcat_name');
                if(count($items) > 0)
                {
                    $item_name = rtrim(implode(',',collect($items)->all()),',');
                }
                $data['value'] = collect($btb_master_value)->merge(['item_name'=>$item_name]);
                $data['status']=true;
                $data['message'] = 'BTB Entry Data Has Been Saved Successfully';
                $this->logFileWrite("BTB Entry Data Saved", $btb_master->id);
                DB::commit();
            }else{
                DB::rollback();
                $data['message'] = 'Failed To Save BTB Entry Data!';
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function destroy(int $id)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {
            $btb_master = BTBMaster::with('btb_child')->findOrFail($id);
            if(!$btb_master->btb_child->isEmpty())
            {
                $btb_master->btb_child()->detach();
            }

            $deleted = $btb_master->delete();
            if($deleted)
            {
                $data['status']  = true;
                $data['message'] = 'Data Has Been Deleted Successfully';
            }else{
                $data['message']='Failed To Delete Data';
            }
            $this->logFileWrite("BTB Entry Data Deleted", $id);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
        ->join('mr_material_category as i','pid.mr_cat_item_mcat_id','=','i.mcat_id')
        ->join('cm_pi_master as pim','pid.pi_id','=','pim.id')
        ->join('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->join('cm_bank as b','sc.lc_open_bank_id','=','b.id')
        ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where('sc.file_no_id',$file_id)
        ->orderBy('o.mr_order_entry_order_id')
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
            'pim.mr_supplier_sup_id','s.sup_name','s.tenor_day','sc.lc_open_bank_id','b.bank_name','i.mcat_id as item_id','i.mcat_name as item_name','pid.order_id')
        ->get();
        // dd($pi_data);
        $btb_master_pi = collect(DB::table('mbmcomm.btb_child_pi as pi')
        ->join('mbmcomm.btb_master as m','pi.btb_master_id','m.id')
        ->where('m.file_id',$file_id)
        ->pluck('pi.cm_pi_master_id'))->all();
        $pi_data = collect($pi_data)->whereNotIn('pi_id',$btb_master_pi)->unique('pi_id');
        $file_data = new stdClass;
        if(!$pi_data->isEmpty())
        {
            $file_data->bank_id = collect($pi_data)->first()->lc_open_bank_id;
            $file_data->bank_name = collect($pi_data)->first()->bank_name;
            $file_data->supplier_list = collect($pi_data)->groupBy('sup_name')->map(function($s,$key) use ($file_id){
                $supplier = new stdClass;
                $supplier->supplier_name = $key;
                $supplier->supplier_id = collect($s)->first()->mr_supplier_sup_id;
                $supplier->tenor_day = collect($s)->first()->tenor_day;
                $supplier->lc_no  = date('ymd').rand(11,99).'/'.$file_id.'/'.collect($s)->first()->mr_supplier_sup_id;
                $supplier->lc_date  = date('Y-m-d');
                $supplier->item = collect($s)->pluck('item_name','item_id')->all();
                $supplier->item_name = rtrim(implode(',',$supplier->item),',');
                $supplier->pi_id = collect($s)->pluck('pi_id')->all();
                $supplier->total_pi_value = collect($s)->sum('total_pi_value');
                $supplier->last_shipment_date = collect($s)->sortByDesc('pi_date')->first()->pi_date;
                $supplier->expiry_date = date('Y-m-d',strtotime($supplier->last_shipment_date.'+20 days'));

                return $supplier;
            })->values()->all();
        }else{
            $file_data->bank_id = "";
        }
        

        // dd($file_data);
        return response()->json($file_data);
    }

    public function show($id)
    {
        $data['status']=false;
        $btb_master = BTBMaster::with('file','bank','supplier','from_date','lc_type','has_btb_child')->findOrFail($id);
        $item_name = "";
        $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$btb_master->mr_cat_id))->pluck('mcat_name');
        if(count($items) > 0)
        {
            $item_name = rtrim(implode(',',collect($items)->all()),',');
        }
        $btb_master->item = $item_name;
 
        if($btb_master)
        {
            $data['status'] = true;
            $data['data'] = $btb_master;
        }
        return response()->json($data);
    }

    
}
