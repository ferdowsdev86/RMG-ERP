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
use App\Models\Commercial\CmPiMaster;
use App\Models\Commercial\cmSalesContractOrder;
use App\Models\Commercial\Setup\InsuranceCompanyName;

class BTBController extends Controller
{

    public function index()
    {
        $data['btb_master'] = collect(DB::table('mbmcomm.btb_master as btb')
        ->select('btb.*','f.file_no','b.bank_name','s.sup_name',
        'l.lc_type_name','fd.name as from_date_name',
        DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Interest'
         ELSE 'Without Interest' END AS interest"))
        ->leftJoin('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('bank as b','btb.bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
        ->leftJoin('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
        ->whereNull('btb.deleted_at')
        ->orderByDesc('btb.id')
        ->get())->map(function($q){
            $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$q->mr_cat_id))->pluck('mcat_name');
            if(count($items) > 0)
            {
                $q->item_name = rtrim(implode(',',collect($items)->all()),',');
            }
            return $q;
        });
        // dd(DB::table('mbmcomm.btb_child_pi as a')
        // ->leftJoin('cm_pi_master as b', 'a.cm_pi_master_id','b.id')
        // ->leftJoin('mr_buyer as c', 'b.mr_buyer_b_id','c.b_id')
        // ->whereIn('a.btb_master_id',$data['btb_master']->pluck('id'))->select('c.*')->groupBy('b.mr_buyer_b_id')->get());
        $data['lc_types'] = DB::table('mbmcomm.setup_lc_type')->select('id','lc_type_name')->where('status','A')->get();
        $data['btb_from_dates'] = DB::table('mbmcomm.setup_btb_from_date')->select('id','name')->where('status','A')->get();
        $data['currencies'] = DB::table('currencies')->select('id','currency_name')->where('status',1)->get();
        $data['lc_charge'] = DB::table('mbmcomm.lc_charge')->first();
        $data['insurance_companies'] = InsuranceCompanyName::select('id','company_name')->get();
        $data['port_list'] = DB::table('mr_port as a')->leftJoin('mr_country as b', 'a.cnt_id', 'b.cnt_id')->select(
            DB::raw("CONCAT(a.port_name,'/',b.cnt_name)  AS port_address"),
            'a.id'
        )->get();
        return view('commercial.import.BTB.index',compact('data'));
    }

    public function store(BTBFormRequest $request)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {
            $check_lc_number_exist = BTBMaster::where('lc_number',$request->lc_number)->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This LC Number is already exist!';
            }else{

                $btb_master = BTBMaster::create(collect($request->validated())
                ->except(['id','bank','item','btb_child'])
                ->merge(['mr_cat_id'=>rtrim(implode(',',collect($request->item_id)->keys()->all()),','),'mr_supplier_id'=>$request->mr_supplier_id,
                'lc_opening_amount' => $request->total_amend_amount,
                'created_by'=>auth()->user()->id,'created_at' => date('Y-m-d H:i:s')
                ])
                ->all());
                if($btb_master)
                {
                    $insurance_company = $btb_master->insurance_company_id ? InsuranceCompanyName::findOrFail($btb_master->insurance_company_id) : [];
                    if($request->has('btb_child'))
                    {
                        foreach ($request->btb_child as $key => $value) {
                            $value['mc_code'] = '';
                            if(!empty($value['marine_cover_no']) && $insurance_company)
                            {
                                $value['mc_code'] = $value['amend_no'] == 0 ? $insurance_company->mc_code : $insurance_company->mc_code.'/ADDN';
                            }
                            $btb_child = BTBChild::create(collect($value)->except(['id','pi_id'])
                            ->merge(['btb_master_id' => $btb_master->id,'created_by'=>auth()->user()->id])->all());
                            $btb_child_pi = [];
                            foreach ($value['pi_id'] as $pi) {

                                $btb_child_pi[] = [
                                    'btb_master_id' => $btb_master->id,
                                    'btb_child_id' => $btb_child->id,
                                    'cm_pi_master_id' => $pi['pi_id'],
                                    'total_pi_qty' => $pi['total_pi_qty'],
                                    'total_pi_value' => $pi['total_pi_value'],
                                    'created_at' => date('Y-m-d H:i:s')
                                ];

                            }
                            if(count($btb_child_pi) > 0)
                            {
                                BTBChildPI::insert($btb_child_pi);
                            }

                            $btb_child_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$btb_master->id)->pluck('cm_pi_master_id');
                            if(count($btb_child_pi) > 0)
                            {
                                DB::table('cm_pi_master')->whereIn('id',$btb_child_pi)->update(['btb_status'=>1]);
                            }
                        }
                    }

                    $btb_master_value = DB::table('mbmcomm.btb_master as btb')
                    ->select('btb.*','f.file_no','b.bank_name','s.sup_name',
                    'l.lc_type_name','fd.name as from_date_name',
                    DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Interest'
                    ELSE 'Without Interest' END AS interest"))
                    ->join('cm_file as f','btb.file_id','=','f.id')
                    ->join('bank as b','btb.bank_id','=','b.id')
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
            }
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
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

    public function edit($id)
    {
        $data['status']=false;
        $btb_master = BTBMaster::with('file','bank','supplier','from_date','lc_type','has_btb_child','has_btb_child_pi','bank_branch')->findOrFail($id);
        $item_name = "";
        $items = DB::table('mr_material_category')->whereIn('mcat_id',explode(',',$btb_master->mr_cat_id))->pluck('mcat_name');
        if(count($items) > 0)
        {
            $item_name = rtrim(implode(',',collect($items)->all()),',');
        }
        $btb_master->item_id = explode(',',$btb_master->mr_cat_id);
        $btb_master->item = $item_name;

        $btb_master->btb_child = collect($btb_master->has_btb_child)->map(function($q) use ($btb_master){
            $q->pi_id = collect($btb_master->has_btb_child_pi)->where('btb_child_id',$q->id)->map(function($pi){
                $pi->pi_id = $pi->cm_pi_master_id;
                $pi->pi_no = $pi->cm_pi->pi_no;
                $pi->total_pi_qty = $pi->total_pi_qty ? $pi->total_pi_qty : $pi->cm_pi->total_pi_qty;
                $pi->total_pi_value = $pi->total_pi_value == $pi->cm_pi->total_pi_value ? $pi->total_pi_value : $pi->cm_pi->total_pi_value;
                $pi->checked = true;
                unset($pi->cm_pi_master_id,$pi->created_at,$pi->updated_at,$pi->cm_pi);
                return $pi;
            })->values()->all();
            // dd($q->pi_id);
            // ->pluck('cm_pi_master_id')->all();
            // $q->currency_id = (int) $q->currency_id;
            unset($q->created_by,$q->update_by,$q->created_at,$q->updated_at,$q->currency);
            return $q;
        });
        // dd(collect($btb_master->btb_child));
        if($btb_master)
        {
            $data['status'] = true;
            $data['data'] = $btb_master;
        }
        return response()->json($data);
    }

    public function update(BTBFormRequest $request)
    {
        $data['status']=false;

        DB::beginTransaction();
        try {
            $check_lc_number_exist = BTBMaster::where('lc_number',$request->lc_number)->where('id','<>',$request->id)->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This LC Number is already used!';
            }else{
                // dd($request->all());

                $collection = collect($request->validated())->only(["lc_number","lc_date","lc_status",
                    "lc_currency","lc_period","from_date_id","interest_type","lc_type_id","supplier_period","remarks","bbk_reference_no",
                    "cancel_amount","cancel_date","close_date","total_amend_amount","lc_open_charge","stamp_charge","credit_report_charge",
                    "vat_on_credit_report_charge","lc_clause_charge","dc_amendment_charge","minimum_charge","insurance_company_id","from_port_id", "to_port_id"
                ])->merge(['updated_by'=>auth()->user()->id,'updated_at' => date('Y-m-d H:i:s')])->all();
                $btb_master = BTBMaster::with('has_btb_child')->find($request->id);


                if($btb_master->update($collection))
                {
                    $btb_old_child    = collect($btb_master->has_btb_child)->pluck('id')->all();
                    $btb_new_child    = collect($request->btb_child)->pluck('id')->all();
                    $btb_remove_child = array_diff($btb_old_child,$btb_new_child);
                    $btb_child_old_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$request->id)->pluck('cm_pi_master_id');
                    if(count($btb_child_old_pi) > 0)
                    {
                        DB::table('cm_pi_master')->whereIn('id',$btb_child_old_pi)->update(['btb_status'=>0]);
                    }

                    $insurance_company = $btb_master->insurance_company_id ? InsuranceCompanyName::findOrFail($btb_master->insurance_company_id) : [];
                    if(collect($request->btb_child)->count() > 0)
                    {
                        foreach ($request->btb_child as $key => $value) {
                            $value['mc_code'] = '';
                            if(!empty($value['marine_cover_no']) && $insurance_company)
                            {
                                $value['mc_code'] = $value['amend_no'] == 0 ? $insurance_company->mc_code : $insurance_company->mc_code.'/ADDN';
                            }
                            if(!empty($value['id']))
                            {
                                $amend = BTBChild::with('amend_pi')->find($value['id']);
                                $amend->update(collect($value)->except(['id','pi_id','btb_master_id'])->merge(['updated_by'=>auth()->user()->id])->all());
                            }else{
                                $btb_child = BTBChild::create(collect($value)->except(['id','pi_id'])->merge(['btb_master_id' => $request->id,'created_by'=>auth()->user()->id])->all());
                                $amend = BTBChild::with('amend_pi')->find($btb_child->id);
                            }
                            if(count($value['pi_id']) > 0){
                                $btb_child_pi = [];
                                foreach ($value['pi_id'] as $pi) {
                                    if($pi['checked'] == true){
                                        $btb_child_pi[$pi['pi_id']] = [
                                            'btb_master_id' => $request->id,
                                            'total_pi_qty' => $pi['total_pi_qty'],
                                            'total_pi_value' => $pi['total_pi_value']
                                        ];
                                    }

                                }
                                if(count($btb_child_pi) > 0)
                                {
                                    $amend->amend_pi()->sync($btb_child_pi);
                                }
                            }
                        }
                        $btb_child_pi = DB::table('mbmcomm.btb_child_pi')->where('btb_master_id',$request->id)->pluck('cm_pi_master_id');
                        if(count($btb_child_pi) > 0)
                        {
                            DB::table('cm_pi_master')->whereIn('id',$btb_child_pi)->update(['btb_status'=>1]);
                        }

                    }

                    if(!empty($btb_remove_child) && count($btb_remove_child) > 0)
                    {
                        BTBChildPI::where('btb_master_id',$request->id)->whereIn('btb_child_id',$btb_remove_child)->delete();
                        BTBChild::whereIn('id',$btb_remove_child)->delete();
                    }
                    $data['value'] = DB::table('mbmcomm.btb_master as btb')
                    ->select('btb.*','f.file_no','b.bank_name','s.sup_name',
                    'l.lc_type_name','fd.name as from_date_name',
                    DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Interest'
                    ELSE 'Without Interest' END AS interest"))
                    ->join('cm_file as f','btb.file_id','=','f.id')
                    ->join('bank as b','btb.bank_id','=','b.id')
                    ->join('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
                    ->join('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
                    ->join('mbmcomm.setup_btb_from_date as fd','btb.from_date_id','=','fd.id')
                    ->where('btb.id',$request->id)
                    ->first();

                    $data['status']=true;
                    $data['message'] = 'BTB Entry Data Has Been Updated Successfully';
                    $this->logFileWrite("BTB Entry Data Updated", $request->id);
                    DB::commit();
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed To Update BTB Entry Data!';
                }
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


        $import_master = DB::table('mbmcomm.import_master')->where('btb_master_id',$id)->count();
        if($import_master > 0)
        {
            $data['message']='Failed To Delete Data. This data related with others data.';
        }else{
            DB::beginTransaction();
            try {
                $btb_master = BTBMaster::with('has_btb_child','has_btb_child_pi')->findOrFail($id);
                // if(!$btb_master->has_btb_child_pi->isEmpty())
                // {
                //     $btb_master->has_btb_child_pi()->delete();
                // }
                // if(!$btb_master->has_btb_child->isEmpty())
                // {
                //     $btb_master->has_btb_child()->delete();
                // }

                // $deleted = $btb_master->delete();
                $deleted = $btb_master->update(['deleted_at'=>date('Y-m-d H:i:s')]);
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
        ->join('cm_file as f','sc.file_no_id','=','f.id')
        ->join('bank as b','sc.lc_open_bank_id','=','b.id')
        ->leftJoin('bank_branch as bb','sc.lc_bank_branch_id','=','bb.id')
        ->join('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where([['sc.file_no_id',$file_id],['pim.status',1],['pim.btb_status','<>',1]])
        ->orderBy('o.mr_order_entry_order_id','asc')
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
            'pim.mr_supplier_sup_id','s.sup_name','s.tenor_day','sc.lc_open_bank_id','b.bank_name','i.mcat_id as item_id',
            'i.mcat_name as item_name','pid.order_id','sc.lc_bank_branch_id as bank_branch_id','bb.branch_name',
            'pim.revision_status','pim.pi_revision_value','o.cm_sales_contract_amend_id','o.cm_sales_contract_id','sc.lc_contract_no','f.file_no')
        ->get();

        // $btb_master_pi = collect(DB::table('mbmcomm.btb_child_pi as pi')
        // ->join('mbmcomm.btb_master as m','pi.btb_master_id','m.id')
        // ->where('m.file_id',$file_id)
        // ->whereNull('m.deleted_at')
        // ->pluck('pi.cm_pi_master_id'))->all();
        $pi_data = collect($pi_data)->unique('pi_id');

        $file_data = new stdClass;
        if(!$pi_data->isEmpty())
        {
            $sales_contracts = collect($pi_data)->pluck('cm_sales_contract_id')->unique()->all();

            $sales_contracts_ammends = collect(DB::table('cm_sales_contract_order as o')
            ->leftJoin('cm_sales_contract_amend as sca','o.cm_sales_contract_amend_id','sca.id')
            ->whereIn('o.cm_sales_contract_id',$sales_contracts)
            ->select('o.cm_sales_contract_id','o.mr_order_entry_order_id','sca.amend_no')
            ->orderByDesc('sca.amend_no')->get())
            ->groupBy('cm_sales_contract_id')->map(function($q){
                return collect($q)->groupBy('amend_no')->first()->pluck('mr_order_entry_order_id')->all();
            })->all();

            $pi_data = collect($pi_data)->map(function($q) use ($sales_contracts_ammends){
                $orders = isset($sales_contracts_ammends[$q->cm_sales_contract_id]) ? $sales_contracts_ammends[$q->cm_sales_contract_id] : [];
                if(count($orders) > 0 && in_array($q->order_id,$orders))
                {
                    $q->total_pi_value =  $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value;
                    return $q;
                }
                return null;
            })->filter()->values();

            if($pi_data->count()){
                $file_data->bank_id = collect($pi_data)->first()->lc_open_bank_id;
                $file_data->bank_name = collect($pi_data)->first()->bank_name;
                $file_data->bank_branch_id = collect($pi_data)->first()->bank_branch_id;
                $file_data->branch_name = collect($pi_data)->first()->branch_name;
                $file_data->supplier_list = collect($pi_data)->groupBy('sup_name')->map(function($s,$key) use ($file_id){
                    $supplier = new stdClass;
                    $supplier->supplier_name = $key;
                    $supplier->supplier_id = collect($s)->first()->mr_supplier_sup_id;
                    $supplier->tenor_day = collect($s)->first()->tenor_day;
                    $supplier->lc_no  = date('ymd').rand(11,99).'/'.$file_id.'/'.collect($s)->first()->mr_supplier_sup_id;
                    $supplier->lc_date  = date('Y-m-d');
                    $supplier->item = collect($s)->pluck('item_name','item_id')->all();
                    $supplier->item_name = rtrim(implode(',',$supplier->item),',');
                    $supplier->pi_data = collect($s)->all();
                    $supplier->total_pi_value = number_format(collect($s)->sum('total_pi_value'),2,'.','');
                    $supplier->last_shipment_date = collect($s)->sortByDesc('pi_date')->first()->pi_date;
                    $supplier->expiry_date = date('Y-m-d',strtotime($supplier->last_shipment_date.'+20 days'));
                    return $supplier;
                })->values()->all();
            }else{
                $file_data->bank_id = "";
            }
        }else{
            $file_data->bank_id = "";
        }

        return response()->json($file_data);
    }

    public function file_and_supplier_wise_pi_data(Request $request)
    {
        // dd($request->item_id);
        // if($request->item_id == 1){
        //     $item = ['1'];
        // }else{
        //     $item = ['2','3'];
        // }
        $pi_data = DB::table('cm_sales_contract_order as o')
        ->leftJoin('cm_pi_details as pid','o.mr_order_entry_order_id','=','pid.order_id')
        ->leftJoin('mr_material_category as i','pid.mr_cat_item_mcat_id','=','i.mcat_id')
        ->leftJoin('cm_pi_master as pim','pid.pi_id','=','pim.id')
        ->leftJoin('cm_sales_contract as sc','o.cm_sales_contract_id','=','sc.id')
        ->join('cm_file as f','sc.file_no_id','=','f.id')
        ->leftJoin('bank as b','sc.lc_open_bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','pim.mr_supplier_sup_id','=','s.sup_id')
        ->where([['sc.file_no_id',$request->file_id],['pim.mr_supplier_sup_id',$request->mr_supplier_id],['pim.status',1],['pim.btb_status','<>',1]])
        ->orderBy('o.mr_order_entry_order_id')
        ->select(
            'pim.id as pi_id','pim.pi_no','pim.pi_category','pim.pi_date','pim.pi_last_date','pim.total_pi_value','pim.total_pi_qty',
            'pim.mr_supplier_sup_id','s.sup_name','s.tenor_day','sc.lc_open_bank_id','b.bank_name','i.mcat_id as item_id',
            'i.mcat_name as item_name','pid.order_id','pim.revision_status','pim.pi_revision_value','o.cm_sales_contract_amend_id',
            'o.cm_sales_contract_id','sc.lc_contract_no','f.file_no')
        ->get();



        // $btb_master_pi = collect(DB::table('mbmcomm.btb_child_pi as pi')
        // ->join('mbmcomm.btb_master as m','pi.btb_master_id','m.id')
        // ->where('m.file_id',$request->file_id)->whereNull('m.deleted_at')
        // ->pluck('pi.cm_pi_master_id'))->all();
        // $pi_data = collect($pi_data)->whereNotIn('pi_id',$btb_master_pi)->unique('pi_id');
        // dd($pi_data);
        $pi_data = collect($pi_data)->unique('pi_id');
        $pi = new stdClass;
        if(!$pi_data->isEmpty())
        {
            $sales_contracts = collect($pi_data)->pluck('cm_sales_contract_id')->unique()->all();

            $sales_contracts_ammends = collect(DB::table('cm_sales_contract_order as o')
            ->leftJoin('cm_sales_contract_amend as sca','o.cm_sales_contract_amend_id','sca.id')
            ->whereIn('o.cm_sales_contract_id',$sales_contracts)
            ->select('o.cm_sales_contract_id','o.mr_order_entry_order_id','sca.amend_no')
            ->orderByDesc('sca.amend_no')->get())
            ->groupBy('cm_sales_contract_id')->map(function($q){
                return collect($q)->groupBy('amend_no')->first()->pluck('mr_order_entry_order_id')->all();
            })->all();
            $pi_data = collect($pi_data)->map(function($q) use ($sales_contracts_ammends){
                $orders = isset($sales_contracts_ammends[$q->cm_sales_contract_id]) ? $sales_contracts_ammends[$q->cm_sales_contract_id] : [];
                if(count($orders) > 0 && in_array($q->order_id,$orders))
                {
                    $q->total_pi_value =  $q->revision_status == 1 ?  $q->pi_revision_value :  $q->total_pi_value;
                    return $q;
                }
                return null;
            })->filter()->values();
            if($pi_data->count()){
                $pi->current_date  = date('Y-m-d');
                $pi->pi_data = collect($pi_data)->all();
                $pi->total_pi_value = number_format(collect($pi_data)->sum('total_pi_value'),2,'.','');
                $pi->last_shipment_date = collect($pi_data)->sortByDesc('pi_date')->first()->pi_date;
                $pi->expiry_date = date('Y-m-d',strtotime($pi->last_shipment_date.'+15 days'));
            }else{
                $pi->total_pi_value = '';
                $pi->current_date  = date('Y-m-d');
            }
        }else{
            $pi->total_pi_value = '';
            $pi->current_date  = date('Y-m-d');
        }

        return response()->json($pi);
    }



    public function update_supplier_code()
    {
        try {
            $oracle_suppliers = oracle_db()->table('comp_lb')
            ->select('cod',DB::raw("LOWER(name) as name"))->get();
            if(!$oracle_suppliers->isEmpty())
            {
                $oracle_suppliers = collect($oracle_suppliers)->pluck('cod','name')->all();
                foreach($oracle_suppliers as $name => $code)
                {
                    $supplier = \App\Models\Merch\Supplier::where(DB::raw("LOWER(sup_name)"),$name)->first();
                    if($supplier){
                        $supplier->update(['sup_code'=>$code]);
                    }
                }
            }
            return true;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }

    }
    public function original_doc_collection_from_bank($id)
    {

        $data['status']=false;
        $btb_master = BTBMaster::with('file','bank','supplier')->findOrFail($id);
        $btb_master->unit = $btb_master->file->unit;

        // $btb_master = DB::table('mbmcomm.btb_master as a')
        // ->join('mr_supplier as b','a.mr_supplier_id','b.sup_id')
        // ->where('id',$id)
        // ->select('a.id','a.file_id','a.bank_id','a.lc_number','a.total_amend_amount','a.mr_supplier_id')
        // ->get();
                // dd($btb_master);
                // dd($btb_master->file->unit);
        if($btb_master)
        {
            $data['status'] = true;
            $data['data'] = $btb_master;
        }
        return response()->json($data);

    }

    public function bank_term_conditions($id)
    {
        $btb = DB::table('mbmcomm.btb_master as m')
        ->leftJoin('cm_file as f','m.file_id','f.id')
        ->leftJoin('hr_unit as u','f.hr_unit','u.hr_unit_id')
        ->leftJoin('bank as b','m.bank_id','b.id')
        ->select('m.*','f.file_no','u.hr_unit_name','u.hr_unit_telephone','u.hr_unit_address','u.hr_unit_logo','b.bank_name')
        ->where('m.id',$id)
        ->first();
        $bank_terms_conditions = DB::table('mbmcomm.bank_terms_conditions as tc')
        ->leftJoin('bank as b','tc.bank_id','b.id')
        ->where('bank_id',$btb->bank_id)
        ->select('tc.id','b.bank_name','tc.bank_id','tc.title','tc.description')
        ->get();
        $btb->terms_conditions = $bank_terms_conditions;

        return response()->json($btb);

    }

    public function amendment_letter($id)
    {
        try {
            $data['btb_master'] = DB::table('mbmcomm.btb_master AS b')
            ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('currencies AS h', 'b.lc_currency', 'h.currency_name')
                ->leftJoin('mr_port AS mp', 'b.from_port_id', 'mp.id')
                ->select(
                    'b.*',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    'g.sup_name',
                    'g.sup_code',
                    'g.sup_address',
                    'h.currency_symbol',
                    'mp.port_name'
                )
                ->where('b.id', $id)
                ->first();

            $data['btb_child'] = DB::table('mbmcomm.btb_child')->where('btb_master_id', $id)->get();


            $data['last_amend_btb_child'] = $data['btb_child']->sortByDesc('amend_no')->first() ?? null;
            $data['last_amend_insurance_cover_no'] = '';
            if (isset($data['last_amend_btb_child'])) {
                $marine_cover_date = explode('-', $data['last_amend_btb_child']->marine_cover_date) ?? [];
                $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->mc_code . '-' ?? '';
                $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->marine_cover_no ?? '';
                $data['last_amend_insurance_cover_no'] .= isset($data['last_amend_btb_child']->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
            }
            $data['before_last_amend_btb_child_value'] = (isset($data['last_amend_btb_child']->amend_no) && $data['last_amend_btb_child']->amend_no == '0') ? 0 : abs($data['btb_master']->total_amend_amount - $data['last_amend_btb_child']->amount);


            $data['btb_child_pi'] = DB::table('mbmcomm.btb_child_pi as a')
            ->leftJoin('cm_pi_master as b', 'a.cm_pi_master_id', 'b.id')
                ->leftJoin('mr_buyer as c', 'b.mr_buyer_b_id', 'c.b_id')
                ->select('a.*', 'b.pi_no', 'b.pi_date', 'c.b_shortname')
                ->where('a.btb_child_id', $data['last_amend_btb_child']->id)->get();
            $data['buyer_short_name'] = $data['btb_child_pi']->pluck('b_shortname')->unique()->first() ?? null;

            // if (strtolower($data['import_master']->shipping_mode_name) == 'epz') {
            //     $cm_epz = DB::table('mbmcomm.cm_epz')->where('id', $data['import_master']->epz_id)->first();
            //     $data['import_master']->epz_name = $cm_epz->name ?? null;
            //     $data['import_master']->epz_address = $cm_epz->address ?? null;

            //     $data['import_master']->mother_vessel_name = DB::table('mbmcomm.setup_vessel_name')->where('id', $data['import_master']->vessel_id)->first()->vessel_name ?? null;
            // }

            // $mr_cat_ids = explode(',', $data['import_master']->mr_cat_id);
            // $data['import_master']->fabrics_item = false;
            // $data['import_master']->accessories_item = false;
            // foreach ($mr_cat_ids as $key => $cat_id) {
            //     if ($cat_id == '1') {
            //         $data['import_master']->fabrics_item = true;
            //     } else {
            //         $data['import_master']->accessories_item = true;
            //     }
            // }
            // $data['uom'] = uom_by_id();
            // $data['currency'] = Currency::get()->keyBy('id')->toArray();
            $data['unit'] = unit_by_id()[$data['btb_master']->hr_unit] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function amendment_cancel_letter($id)
    {
        try {
            $data['btb_master'] = DB::table('mbmcomm.btb_master AS b')
            ->leftJoin('bank_branch AS d', 'b.bank_branch_id', 'd.id')
                ->leftJoin('bank AS e', 'd.bank_id', 'e.id')
                ->leftJoin('cm_file AS f', 'b.file_id', 'f.id')
                ->leftJoin('mr_supplier AS g', 'b.mr_supplier_id', 'g.sup_id')
                ->leftJoin('currencies AS h', 'b.lc_currency', 'h.currency_name')
                ->leftJoin('mr_port AS mp', 'b.from_port_id', 'mp.id')
                ->select(
                    'b.*',
                    'd.branch_name',
                    'd.address as bank_address',
                    'e.bank_name',
                    'f.file_no',
                    'f.hr_unit',
                    'g.sup_name',
                    'g.sup_code',
                    'g.sup_address',
                    'h.currency_symbol',
                    'mp.port_name'
                )
                ->where('b.id', $id)
                ->first();

            $data['btb_child'] = DB::table('mbmcomm.btb_child')->where('btb_master_id', $id)->where('amend_reason','Cancel')->get();

            $data['last_amend_btb_child'] = $data['btb_child']->sortByDesc('amend_no')->first() ?? null;
            // $data['last_amend_insurance_cover_no'] = '';
            // if (isset($data['last_amend_btb_child'])) {
            //     $marine_cover_date = explode('-', $data['last_amend_btb_child']->marine_cover_date) ?? [];
            //     $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->mc_code . '-' ?? '';
            //     $data['last_amend_insurance_cover_no'] .= $data['last_amend_btb_child']->marine_cover_no ?? '';
            //     $data['last_amend_insurance_cover_no'] .= isset($data['last_amend_btb_child']->marine_cover_date) ? '/' . $marine_cover_date[1]  . '/' . $marine_cover_date[0]  : '';
            // }
            // $data['before_last_amend_btb_child_value'] = (isset($data['last_amend_btb_child']->amend_no) && $data['last_amend_btb_child']->amend_no == '0') ? 0 : abs($data['btb_master']->total_amend_amount - $data['last_amend_btb_child']->amount);


            $data['btb_child_pi'] = DB::table('mbmcomm.btb_child_pi as a')
            ->leftJoin('cm_pi_master as b', 'a.cm_pi_master_id', 'b.id')
                ->leftJoin('mr_buyer as c', 'b.mr_buyer_b_id', 'c.b_id')
                ->select('a.*', 'b.pi_no', 'b.pi_date', 'c.b_shortname')
                ->where('a.btb_child_id', $data['last_amend_btb_child']->id??null)->get();
            $data['buyer_short_name'] = $data['btb_child_pi']->pluck('b_shortname')->unique()->first() ?? null;

            
            $data['unit'] = unit_by_id()[$data['btb_master']->hr_unit] ?? null;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }



}
