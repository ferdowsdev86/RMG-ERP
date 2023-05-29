<?php

namespace App\Http\Controllers\Commercial\Import\UD;

use DB;
use stdClass;
use Validator;
use Illuminate\Http\Request;
use App\Models\Commercial\CmFile;
use App\Models\Commercial\UdAmend;
use App\Models\Commercial\UdChild;
use App\Models\Commercial\UdMaster;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\SalesContract;
use App\Models\Commercial\SalesContractAmend;
use App\Models\Commercial\ImportFocBooking;
use App\Models\Commercial\UdAmendFoc;
use App\Models\Commercial\UdAmendPI;

class UDController extends Controller
{
    public function index()
    {
        $data['ud_master'] = UdMaster::with(['file'])->orderBy('id', 'desc')->get();
        $data['file_no'] = CmFile::get();
        $data['items'] = DB::table('mr_cat_item')->select('id','item_name')->get();
        $data['uoms'] = DB::table('uom')->select('id','measurement_short_name')->get();
        return view('commercial.import.ud.list', compact('data'));
    }

    public function create()
    {
        $data['file_no'] = CmFile::get();
        $data['btb_master'] = BTBMaster::get();
        return view('commercial.import.ud.create', compact('data'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ud_no' => 'required',
            'ud_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['type'] = 'error';
                $data['message'] = $message;
            }
            return response($data);
        }
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $ud_no_exist_check = DB::table('mbmcomm.ud_master')->where('ud_no',$request->ud_no)->when(!empty($request->id),function($q) use ($request){
                $q->where('id','<>',$request->id);
            })->exists();
            if($ud_no_exist_check)
            {
                $data['message'] = "This UD Number already exist!";
                return response()->json($data);
            }

            $ud_master = UdMaster::create(collect($request->all())->only(['file_id','ud_no','ud_date','remarks'])
            ->merge(['created_by'=>auth()->user()->id,'summary'=>json_encode($request->summary)])->all());
            if($ud_master){
                //UD Amend 0
                $ud_amend = UdAmend::create(['ud_master_id'=>$ud_master->id,'amend_no'=>0,'summary' => json_encode($request->summary)]);
                //Sales Contract UD ID Update
                DB::table('cm_sales_contract')->whereIn('id',collect($request->sales_contracts)->pluck('sc_id')->unique()->all())->update(['ud_id'=>$ud_master->id]);
                //UD Amend PI
                if(count($request->pi_items) > 0)
                {
                    $ud_amend_pi = [];
                    foreach ($request->pi_items as $value) {
                        $ud_amend_pi[] = collect($value)->only(['sales_contract_id','btb_master_id','cm_pi_master_id','cm_pi_details_id','order_id',
                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty','amend_no',
                        'consumption','imp_qty','imp_value','pi_type'])->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                    }
                    if(count($ud_amend_pi) > 0)
                    {
                        $cm_pi_details_ids = collect($request->pi_items)->pluck('cm_pi_details_id')->unique()->all();
                        UdAmendPI::insert($ud_amend_pi);
                        if(count($cm_pi_details_ids) > 0)
                        {
                            DB::table('cm_pi_details')->whereIn('id',$cm_pi_details_ids)->update(['ud_status'=>'1']);
                        }
                    }
                }
                //UD Amend Foc
                if(count($request->foc_items) > 0)
                {
                    $ud_amend_foc = [];
                    foreach ($request->foc_items as $value) {
                        $ud_amend_foc[] = collect($value)->only(['sales_contract_id','import_foc_id',
                        'import_foc_booking_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id',
                        'uom_id','garments_qty','consumption', 'imp_qty','booking_unit_price', 'imp_value'])
                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                    }

                    if(count($ud_amend_pi) > 0)
                    {
                        $import_foc_ids = collect($request->foc_items)->pluck('import_foc_id')->unique()->all();
                        $import_foc_booking_ids = collect($request->foc_items)->pluck('import_foc_booking_id')->unique()->all();
                        UdAmendFoc::insert($ud_amend_foc);
                        // if(count($import_foc_ids) > 0)
                        // {
                        //     DB::table('mbmcomm.import_foc')->whereIn('id',$import_foc_ids)->update(['ud_status'=>'1']);
                        // }
                        if(count($import_foc_booking_ids) > 0)
                        {
                            DB::table('mbmcomm.import_foc_booking')->whereIn('id',$import_foc_booking_ids)->update(['ud_status'=>'1']);
                        }
                    }

                }
                $this->logFileWrite("Ud Saved", $ud_master->id);
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            }else{
                $data['message'] = 'Failed To Saved Data!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response($data);
    }

    public function show($id)
    {

        $data = $this->ud_data($id);
        return view('commercial.import.ud.view', compact('data'));
    }

    public function edit($id)
    {
        $data = $this->ud_data($id);
        $items = DB::table('mr_cat_item')->select('id','item_name')->get();
        $uoms = DB::table('uom')->select('id','measurement_short_name')->get();
        return view('commercial.import.ud.amend', compact('data','items','uoms'));
    }

    private function ud_data($id)
    {
        $ud_master = DB::table('mbmcomm.ud_master as um')
        ->leftJoin('cm_file as f','um.file_id','f.id')
        ->select('um.*','f.file_no')
        ->where('um.id',$id)
        ->first();

        $ud_amend_pi = DB::table('mbmcomm.ud_amend_pi as uap')
        ->leftJoin('mr_order_entry as o', 'uap.order_id', 'o.order_id')
        // ->leftJoin('mbmcomm.btb_master as btb','uap.btb_master_id','btb.id')
        ->leftJoin('cm_pi_master as pi','uap.cm_pi_master_id','pi.id')
        ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
        ->leftJoin('mbmcomm.btb_child as bc', 'cpi.btb_child_id', 'bc.id')
        ->leftJoin('mbmcomm.btb_master as btb','cpi.btb_master_id','btb.id')
        ->leftJoin('mr_supplier AS sup', 'pi.mr_supplier_sup_id', 'sup.sup_id')
        ->leftJoin('mr_cat_item AS i', 'uap.mr_cat_item_id', 'i.id')
        ->leftJoin('uom AS um', 'uap.imp_uom_id', 'um.id')
        ->select('uap.*','btb.lc_number','sup.sup_name','btb.total_amend_amount','o.order_code',
        'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',DB::raw("CASE WHEN uap.mr_cat_item_mcat_id = '1' THEN 'Fabric'
         ELSE 'Accessories' END AS category"))
        ->where('uap.ud_master_id',$id)
        ->get();
        $ud_master->btb_lcs = collect($ud_amend_pi)->groupBy('btb_master_id')->map(function($q){
            return (object)[
                'lc_number' => collect($q)->first()->lc_number,
                'lc_value' => number_format(collect($q)->first()->total_amend_amount,2,'.',''),
            ];
        });
        $ud_master->btb_lc_value = collect($ud_master->btb_lcs)->sum('lc_value');
        $ud_amend_pi = collect($ud_amend_pi)->groupBy('ud_amend_id');

        $ud_amend_foc = collect(DB::table('mbmcomm.ud_amend_foc as a')
        ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
        ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
        ->leftJoin('uom AS um', 'a.uom_id', 'um.id')
        ->select('a.*','b.invoice_no','e.item_name','um.measurement_short_name as uom_name', DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric' ELSE 'Accessories' END AS category"))
        ->where('a.ud_master_id',$id)
        ->get())->groupBy('ud_amend_id');

        $ud_master->amends = collect(DB::table('mbmcomm.ud_amend')->where('ud_master_id',$id)->orderBy('amend_no','asc')->get())->map(function($q) use ($ud_amend_pi,$ud_amend_foc){
            return (object)[
                'id' => $q->id,
                'amend_no' => $q->amend_no,
                'summary' => json_decode($q->summary),
                'pi_items' => isset($ud_amend_pi[$q->id]) ? $ud_amend_pi[$q->id] : [],
                'lc_id' => isset($ud_amend_pi[$q->id]) ? collect($ud_amend_pi[$q->id])->pluck('btb_master_id')->unique()->values()->all() : [],
                'foc_items' => isset($ud_amend_foc[$q->id]) ? $ud_amend_foc[$q->id] : [],
                'foc_id' => isset($ud_amend_foc[$q->id]) ? collect($ud_amend_foc[$q->id])->pluck('import_foc_id')->unique()->values()->all() : [],
            ];
        })->values();

        return $ud_master;

    }


    public function update(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'ud_no' => 'required',
            'ud_date' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['type'] = 'error';
                $data['message'] = $message;
            }
            return response($data);
        }
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $ud_no_exist_check = DB::table('mbmcomm.ud_master')->where('ud_no',$request->ud_no)->when(!empty($request->id),function($q) use ($request){
                $q->where('id','<>',$request->id);
            })->exists();
            if($ud_no_exist_check)
            {
                $data['message'] = "This UD Number already exist!";
                return response()->json($data);
            }
            $ud_master = UdMaster::with(['amends','amend_pi','amend_foc'])->findOrFail($request->id);
            if($ud_master)
            {
                $ud_master->update(collect($request->all())->only(['ud_no','ud_date','remarks'])
                ->merge(['updated_by'=>auth()->user()->id,'summary'=>json_encode($request->summary)])->all());

                DB::table('cm_sales_contract')->whereIn('id',collect($request->sales_contracts)->pluck('sc_id')->unique()->all())->update(['ud_id'=>$ud_master->id]);

                //Start :: Remove and Update Status Old Data
                $remove_amend_ids = collect($request->amends)->count() > 0 ? array_diff(collect($ud_master->amends)->pluck('id')->all(),collect($request->amends)->pluck('id')->all()) : [];
                $remove_amend_pi_ids = collect($request->pi_items)->count() > 0 ? array_diff(collect($ud_master->amend_pi)->pluck('id')->all(),collect($request->pi_items)->pluck('id')->all()) : [];
                $remove_amend_foc_ids = collect($request->foc_items)->count() > 0 ? array_diff(collect($ud_master->amend_foc)->pluck('id')->all(),collect($request->foc_items)->pluck('id')->all()) : [];

                $amend_pi_ids = collect($ud_master->amend_pi)->whereIn('id',$remove_amend_pi_ids);
                $pre_import_pi_ids = collect($amend_pi_ids)->pluck('cm_pi_details_id')->unique()->all();

                $amend_foc_ids = collect($ud_master->amend_foc)->whereIn('id',$remove_amend_foc_ids);
                $pre_import_foc_booking_ids = collect($amend_foc_ids)->pluck('import_foc_booking_id')->unique()->all();

                if(count($pre_import_pi_ids) > 0)
                {
                    DB::table('cm_pi_details')->whereIn('id',$pre_import_pi_ids)->update(['ud_status'=>'0']);
                }
                // if(count($pre_import_manual_pi_ids) > 0)
                // {
                //     DB::table('mbmcomm.import_child_manual_pi')->whereIn('id',$pre_import_manual_pi_ids)->update(['ud_status'=>'0']);
                // }
                if(count($pre_import_foc_booking_ids) > 0)
                {
                    DB::table('mbmcomm.import_foc_booking')->whereIn('id',$pre_import_foc_booking_ids)->update(['ud_status'=>'0']);
                }
                if(count($remove_amend_foc_ids) > 0)
                {
                    UdAmendFoc::whereIn('id',$remove_amend_foc_ids)->delete();
                }
                if(count($remove_amend_pi_ids) > 0)
                {
                    UdAmendPI::whereIn('id',$remove_amend_pi_ids)->delete();
                }
                if(count($remove_amend_ids) > 0)
                {
                    UdAmend::whereIn('id',$remove_amend_ids)->delete();
                }
                //End :: Remove and Update Status Old Data

                //Start :: Insert Or Update New Data
                if ($request->has('amends')) {
                    foreach ($request->amends as $amend) {
                        $ud_amend = UdAmend::updateOrCreate(['id'=>$amend['id']],['ud_master_id'=>$ud_master->id,'amend_no'=>$amend['amend_no'],'summary' => json_encode($amend['summary'])]);

                        if(count($amend['pi_items']) > 0)
                        {
                            foreach ($amend['pi_items'] as $value) {

                                if(isset($value['id'])){
                                    UdAmendPI::findOrFail($value['id'])->update(
                                        collect($value)->only(['sales_contract_id','btb_master_id',
                                        'cm_pi_master_id','cm_pi_details_id','order_id','amend_no',
                                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty',
                                        'consumption','imp_qty','imp_value','pi_type'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,
                                        'updated_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                }else{
                                    UdAmendPI::create(
                                        collect($value)->only(['sales_contract_id','btb_master_id',
                                        'cm_pi_master_id','cm_pi_details_id','order_id','amend_no',
                                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty',
                                        'consumption','imp_qty','imp_value','pi_type'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,
                                        'created_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                }
                            }

                            $import_pi_ids = collect($amend['pi_items'])->pluck('cm_pi_details_id')->unique()->all();
                            if(count($import_pi_ids) > 0)
                            {
                                DB::table('cm_pi_details')->whereIn('id',$import_pi_ids)->update(['ud_status'=>'1']);
                            }

                        }

                        if(count($amend['foc_items']) > 0)
                        {
                            foreach ($amend['foc_items'] as $value) {
                                if(isset($value['id'])){
                                    UdAmendFoc::findOrFail($value['id'])->update(
                                        collect($value)->only(['sales_contract_id','import_foc_id',
                                        'import_foc_booking_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id',
                                        'uom_id','garments_qty','consumption', 'imp_qty','booking_unit_price', 'imp_value'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'updated_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                }else{
                                    UdAmendFoc::create(
                                        collect($value)->only(['sales_contract_id','import_foc_id',
                                        'import_foc_booking_id','order_id','mr_cat_item_id','mr_cat_item_mcat_id',
                                        'uom_id','garments_qty','consumption', 'imp_qty','booking_unit_price', 'imp_value'])
                                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all()
                                    );
                                }
                            }
                            $import_foc_booking_ids = collect($amend['foc_items'])->pluck('import_foc_booking_id')->unique()->all();
                            if(count($import_foc_booking_ids) > 0)
                            {
                                DB::table('mbmcomm.import_foc_booking')->whereIn('id',$import_foc_booking_ids)->update(['ud_status'=>'1']);
                            }
                        }
                    }
                }
                //End :: Insert Or Update New Data

                $this->logFileWrite("Ud Updated", $ud_master->id);
                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Updated Successfully';
            }else{
                $data['message'] = 'Failed To Update!';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response($data);
    }

    public function filterLc($file_id)
    {

        $data['type'] = 'error';
        try {

            $data['btbMaster'] = BTBMaster::where('file_id', $file_id)->select('id','lc_number')
                ->get()->toArray();
            $data['invoiceNo'] = DB::table('mbmcomm.import_foc')->where('file_id', $file_id)->select('id','invoice_no')
                ->get()->toArray();

            $sales_contract = SalesContract::with('mr_unit','mr_buyer','latest_amend')->where('file_no_id', $file_id)->get();

            $data['sales_contracts'] = collect([]);
            if(!$sales_contract->isEmpty())
            {
                $data['sales_contracts'] = collect($sales_contract)->map(function($q){
                    return (object)[
                        'unit' => $q->mr_unit->hr_unit_short_name,
                        'buyer' => $q->mr_buyer->b_shortname,
                        'sc_id' => $q->id,
                        'sc_no' => $q->lc_contract_no,
                        'sc_value' => number_format($q->latest_amend->contract_value,2,'.',''),
                    ];
                });
            }

            $data['total_sc_value'] = $data['sales_contracts']->count() > 0 ?  number_format($data['sales_contracts']->sum('sc_value'),2,'.',',') : 0;
            $data['type'] = 'success';

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function piInfo(Request $request)
    {

        $data['type'] = 'error';
        try {
            $file_id = $request->file_id;
            $btb_master_ids = $request->lc;
            // $amend = $request->amend ?? 0;
            $sales_contracts_ammends =  collect(DB::table('cm_sales_contract_amend as a')
            ->leftJoin('cm_sales_contract as sc','a.cm_sales_contract_id','sc.id')
            ->where('sc.file_no_id',$file_id)
            ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
            ->orderBy('a.amend_no', 'desc')
            ->get())->groupBy('cm_sales_contract_id')->map(function($q){
                return collect($q)->first()->id;
            })->values();

            $sales_contact_info = collect(DB::table('cm_sales_contract_order as a')
            ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
            ->select('a.mr_order_entry_order_id as order_id', 'a.cm_sales_contract_id','c.lc_contract_no')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contracts_ammends)
            ->get())->groupBy('order_id')->map(function($q) {
                return $q->first();
            });

            $pi_data = collect([]);
            $pi_data = DB::table('cm_pi_details as mpi')
            ->leftJoin('mr_order_entry as o', 'mpi.order_id', 'o.order_id')
            ->leftJoin('cm_pi_master as pi', 'mpi.pi_id', 'pi.id')
            ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
            ->leftJoin('mbmcomm.btb_child as bc', 'cpi.btb_child_id', 'bc.id')
            ->leftJoin('mbmcomm.btb_master as btb','cpi.btb_master_id','btb.id')
            ->leftJoin('uom AS um', 'mpi.uom', 'um.id')
            ->leftJoin('mr_cat_item AS i', 'mpi.mr_cat_item_id', 'i.id')
            ->leftJoin('mr_supplier AS sup', 'pi.mr_supplier_sup_id', 'sup.sup_id')
            ->where('mpi.ud_status','0')
            // ->where('bc.amend_no',$amend)
            ->whereIn('cpi.btb_master_id',$btb_master_ids)
            ->select('cpi.btb_master_id','btb.lc_number','cpi.cm_pi_master_id','mpi.id as cm_pi_details_id','bc.amend_no',
            'mpi.mr_cat_item_id','mpi.pi_qty as imp_qty',
            'mpi.uom as imp_uom_id','sup.sup_name','mpi.mr_supplier_sup_id',
            'mpi.order_id','o.order_code','mpi.mr_cat_item_mcat_id','mpi.garments_qty',
            DB::raw("REPLACE(FORMAT(mpi.pi_qty/mpi.garments_qty,2),',','') AS consumption"),
            DB::raw("REPLACE(FORMAT(mpi.pi_value, 2), ',', '') AS imp_value"),
            'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',DB::raw("CASE WHEN mpi.mr_cat_item_mcat_id = '1' THEN 'Fabric'
             ELSE 'Accessories' END AS category"))
            ->orderBy('cpi.btb_master_id','asc')
            ->orderBy('o.order_code','asc')
            ->orderBy('bc.amend_no','asc')
            ->get();

            $pi_data = collect($pi_data)->map(function($q) use ($sales_contact_info){
                $q->sales_contract_id = isset($sales_contact_info[$q->order_id]) ? $sales_contact_info[$q->order_id]->cm_sales_contract_id : "";
                // if(!empty($q->sales_contract_id)){
                //     return $q;
                // }
                return $q;
            })->filter()->values();

            if($request->has('amend_id'))
            {
                if(!empty($request->amend_id))
                {
                    $ud_amend_pi = DB::table('mbmcomm.ud_amend_pi as uap')
                    // ->leftJoin('mbmcomm.btb_master as btb','uap.btb_master_id','btb.id')
                    ->leftJoin('mr_order_entry as o', 'uap.order_id', 'o.order_id')
                    ->leftJoin('cm_pi_master as pi','uap.cm_pi_master_id','pi.id')
                    ->leftJoin('mbmcomm.btb_child_pi as cpi', 'pi.id', 'cpi.cm_pi_master_id')
                    ->leftJoin('mbmcomm.btb_child as bc', 'cpi.btb_child_id', 'bc.id')
                    ->leftJoin('mbmcomm.btb_master as btb','cpi.btb_master_id','btb.id')
                    ->leftJoin('mr_supplier AS sup', 'pi.mr_supplier_sup_id', 'sup.sup_id')
                    ->leftJoin('mr_cat_item AS i', 'uap.mr_cat_item_id', 'i.id')
                    ->leftJoin('uom AS um', 'uap.imp_uom_id', 'um.id')
                    ->select('uap.*','btb.lc_number','sup.sup_name',
                    'um.measurement_short_name as uom_name','pi.pi_no','i.item_name','bc.amend_no','o.order_code',
                    DB::raw("CASE WHEN uap.mr_cat_item_mcat_id = '1' THEN 'Fabric'
                    ELSE 'Accessories' END AS category"),DB::raw('true as checked'))
                    ->where('uap.ud_amend_id',$request->amend_id)
                    ->get();
                    $pi_data = $pi_data->merge($ud_amend_pi)->sortBy('btb_master_id');
                }
            }

            if(collect($pi_data)->count() > 0)
            {
                $data['type'] = 'success';
            }
            $data['pi_data'] = $pi_data;

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return response($data);
    }

    public function get_ud_summary(Request $request)
    {
        $ud_data  = collect([]);
        $ud_data  = $ud_data->merge($request->pi_data);
        if(collect($request->foc_data)->count() > 0)
        {
            $foc = collect($request->foc_data)->map(function($q){
                $q['imp_value'] = 0;
                return $q;
            });
            $ud_data = $ud_data->merge($foc);
        }

        $data = collect($ud_data)->groupBy('category')->map(function($q,$key){
            $cat = new stdClass;
            $cat->category = $key;
            if($key === 'Fabric')
            {
                $cat->cat_items = collect($q)->groupBy('uom_name')->map(function($i,$ikey){
                    $uom = (object)[];
                    $uom->uom_name = $ikey;
                    $uom->item_uoms = collect($i)->groupBy('item_name')->map(function($u,$ukey){
                            $item = (object)[];
                            $item->item_name =  $ukey;
                            $item->garments_qty =  number_format(collect($u)->unique('order_code')->sum('garments_qty'),2,'.','');
                            $item->consumption = $item->garments_qty > 0 ?  number_format((collect($u)->sum('imp_qty')/$item->garments_qty),2,'.','') : 0;
                            $item->imp_qty =  number_format(collect($u)->sum('imp_qty'),2,'.','');
                            $item->imp_value =  number_format(collect($u)->sum('imp_value'),2,'.','');
                            $item->rowspan =  collect($u)->count();
                            return $item;
                        })->values();
                    $uom->garments_qty = number_format(collect($i)->unique('order_code')->sum('garments_qty'),2,'.','');
                    $uom->consumption = $uom->garments_qty > 0 ? number_format((collect($i)->sum('imp_qty')/$uom->garments_qty),2,'.','') : 0;
                    $uom->imp_qty = number_format(collect($i)->sum('imp_qty'),2,'.','');
                    $uom->imp_value = number_format(collect($i)->sum('imp_value'),2,'.','');
                    $uom->rowspan = collect($uom->item_uoms)->count();
                    return $uom;
                })->values();
                $cat->garments_qty = number_format(collect($q)->unique('order_code')->sum('garments_qty'),2,'.','');
                $cat->consumption  = $cat->garments_qty > 0 ? number_format((collect($cat->cat_items)->sum('imp_qty')/$cat->garments_qty),2,'.','') : 0;
                $cat->imp_qty      = number_format(collect($cat->cat_items)->sum('imp_qty'),2,'.','');
                $cat->imp_value    = number_format(collect($cat->cat_items)->sum('imp_value'),2,'.','');
                $cat->rowspan      = collect($cat->cat_items)->sum('rowspan');
            }else{
                $cat->cat_items = collect($q)->groupBy('item_name')->map(function($i,$ikey){
                    $item = (object)[];
                    $item->item_name =  $ikey;
                    $item->item_uoms =  collect($i)->groupBy('uom_name')->map(function($u,$ukey){
                        $uom = (object)[];
                        $uom->uom_name =  $ukey;
                        $uom->garments_qty =  number_format(collect($u)->unique('order_code')->sum('garments_qty'),2,'.','');
                        $uom->consumption = $uom->garments_qty > 0 ? number_format((collect($u)->sum('imp_qty')/$uom->garments_qty),2,'.','') : 0;
                        $uom->imp_qty =  number_format(collect($u)->sum('imp_qty'),2,'.','');
                        $uom->imp_value =  number_format(collect($u)->sum('imp_value'),2,'.','');
                        $uom->rowspan =  collect($u)->count();
                        return $uom;
                        })->values();
                        $item->garments_qty =  number_format(collect($item->item_uoms)->sum('garments_qty'),2,'.','');
                        $item->consumption = $item->garments_qty > 0 ? number_format((collect($i)->sum('imp_qty')/$item->garments_qty),2,'.','') : 0;
                        $item->imp_qty =  number_format(collect($i)->sum('imp_qty'),2,'.','');
                        $item->imp_value =  number_format(collect($i)->sum('imp_value'),2,'.','');
                        $item->rowspan =  collect($i)->groupBy('uom_name')->count();
                    return $item;
                })->values();
                $cat->garments_qty = number_format(collect($cat->cat_items)->sum('garments_qty'),2,'.','');
                $cat->consumption = $cat->garments_qty > 0 ? number_format((collect($cat->cat_items)->sum('imp_qty')/$cat->garments_qty),2,'.','') : 0;
                $cat->imp_qty = number_format(collect($cat->cat_items)->sum('imp_qty'),2,'.','');
                $cat->imp_value = number_format(collect($cat->cat_items)->sum('imp_value'),2,'.','');
                $cat->rowspan = collect($cat->cat_items)->sum('rowspan');
            }

            return $cat;

        });
        // dd($data);
        return response()->json($data);
    }

    public function focInfo(Request $request)
    {

        $data['type'] = 'error';
        try {
            $data['foc_data'] = DB::table('mbmcomm.import_foc_booking as a')->where('a.import_foc_id', $request->foc_id)->get();

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function focChildInfo(Request $request)
    {
        $data['type'] = 'error';
        try {
            $foc_id = $request->foc_id;

            $foc_child_info = DB::table('mbmcomm.import_foc_booking as a')
                ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                ->leftJoin('cm_sales_contract as d', 'b.sales_contract_id', 'd.id')
                ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
                ->leftJoin('mr_order_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
                ->select(
                    'a.id as import_foc_booking_id',
                    'a.order_id',
                    'a.qty as garments_qty',
                    'b.invoice_no',
                    'a.import_qty as imp_qty',
                    'a.mr_cat_item_id',
                    'a.import_foc_id',
                    'a.mr_booking_no',
                    'a.mr_order_bom_costing_booking_id',
                    'a.mr_cat_item_mcat_id',
                    'a.booking_unit_price',
                    'b.sales_contract_id',
                    'd.lc_contract_no',
                    'e.item_name',
                    DB::raw("(SELECT measurement_short_name FROM uom WHERE measurement_name = h.uom) AS uom_name"),DB::raw("(SELECT id FROM uom WHERE measurement_name = h.uom) AS uom_id"),
                    'a.booking_consumption as consumption',DB::raw("(REPLACE(FORMAT(SUM(a.import_qty * a.booking_unit_price), 2), ',', '')) AS imp_value"),
                    DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric'
             ELSE 'Accessories' END AS category"),DB::raw('false as checked')
                )
                ->where([['a.import_foc_id', $foc_id],['a.ud_status','0']])
                ->get();

            if($request->has('amend_id'))
            {
                if(!empty($request->amend_id))
                {
                    $ud_amend_foc = DB::table('mbmcomm.ud_amend_foc as a')
                    ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                    ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
                    ->leftJoin('uom AS um', 'a.uom_id', 'um.id')
                    ->select('a.*','b.invoice_no','e.item_name','um.measurement_short_name as uom_name',
                    DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric' ELSE 'Accessories' END AS category"),DB::raw('true as checked'))
                    ->where('a.ud_amend_id',$request->amend_id)
                    ->get();
                    $foc_child_info = collect($foc_child_info)->merge($ud_amend_foc);
                }

            }
            $data['foc_child_info'] =  collect($foc_child_info)->whereNotNull('import_foc_booking_id')->filter()->values();

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }


}
