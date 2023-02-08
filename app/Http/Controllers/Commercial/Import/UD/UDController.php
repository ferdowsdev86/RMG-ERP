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
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $cashIncentiveCountry = UdMaster::with(['country'])->orderBy('id', 'desc')->get();
        $data['ud_master'] = UdMaster::with(['file'])->orderBy('id', 'desc')->get();
        $data['file_no'] = CmFile::get();
        // $data['btb_master'] = BTBMaster::get();
        return view('commercial.import.ud.list', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['file_no'] = CmFile::get();
        $data['btb_master'] = BTBMaster::get();
        return view('commercial.import.ud.create', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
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
                        $ud_amend_pi[] = collect($value)->only(['sales_contract_id','btb_master_id','import_master_id',
                        'import_pi_id','cm_pi_master_id','cm_pi_details_id','order_id',
                        'mr_cat_item_mcat_id','mr_cat_item_id','imp_uom_id','garments_qty',
                        'consumption','imp_qty','imp_value','pi_type'])->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                    }
                    if(count($ud_amend_pi) > 0)
                    {
                        $import_master_ids = collect($request->pi_items)->pluck('import_master_id')->unique()->all();
                        $import_pi_ids = collect($request->pi_items)->where('pi_type','0')->pluck('import_pi_id')->unique()->all();
                        $import_manual_pi_ids = collect($request->pi_items)->where('pi_type','1')->pluck('import_pi_id')->unique()->all();
                        UdAmendPI::insert($ud_amend_pi);
                        if(count($import_master_ids) > 0)
                        {
                            DB::table('mbmcomm.import_master')->whereIn('id',$import_master_ids)->update(['ud_status'=>1]);
                        }
                        if(count($import_pi_ids) > 0)
                        {
                            DB::table('mbmcomm.import_child_item_details')->whereIn('id',$import_pi_ids)->update(['ud_status'=>1]);
                        }
                        if(count($import_manual_pi_ids) > 0)
                        {
                            DB::table('mbmcomm.import_child_manual_pi')->whereIn('id',$import_manual_pi_ids)->update(['ud_status'=>1]);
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
                        'uom_name','garments_qty','consumption', 'imp_qty','booking_unit_price', 'imp_value'])
                        ->merge(['ud_master_id'=>$ud_master->id,'ud_amend_id'=>$ud_amend->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                    }

                    if(count($ud_amend_pi) > 0)
                    {
                        $import_foc_ids = collect($request->foc_items)->pluck('import_foc_id')->unique()->all();
                        $import_foc_booking_ids = collect($request->foc_items)->pluck('import_foc_booking_id')->unique()->all();
                        UdAmendFoc::insert($ud_amend_foc);
                        if(count($import_foc_ids) > 0)
                        {
                            DB::table('mbmcomm.import_foc')->whereIn('id',$import_foc_ids)->update(['ud_status'=>1]);
                        }
                        if(count($import_foc_booking_ids) > 0)
                        {
                            DB::table('mbmcomm.import_foc_booking')->whereIn('id',$import_foc_booking_ids)->update(['ud_status'=>1]);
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $data = $this->ud_data($id);
        return view('commercial.import.ud.amend', compact('data'));
    }

    private function ud_data($id)
    {
        $ud_master = DB::table('mbmcomm.ud_master as um')
        ->leftJoin('cm_file as f','um.file_id','f.id')
        ->select('um.*','f.file_no')
        ->where('um.id',$id)
        ->first();

        $ud_amend_pi = collect(DB::table('mbmcomm.ud_amend_pi as uap')
        ->leftJoin('mbmcomm.btb_master as btb','uap.btb_master_id','btb.id')
        ->leftJoin('mbmcomm.import_master as imp','uap.import_master_id','imp.id')
        ->leftJoin('cm_pi_master as pi','uap.cm_pi_master_id','pi.id')
        ->leftJoin('mr_cat_item AS i', 'uap.mr_cat_item_id', 'i.id')
        ->leftJoin('uom AS um', 'uap.imp_uom_id', 'um.id')
        ->select('uap.*','btb.lc_number','imp.transp_doc_no1 as bl_no',
        'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',DB::raw("CASE WHEN uap.mr_cat_item_mcat_id = '1' THEN 'Fabric'
         ELSE 'Accessories' END AS category"))
        ->where('uap.ud_master_id',$id)
        ->get())->groupBy('ud_amend_id');

        $ud_amend_foc = collect(DB::table('mbmcomm.ud_amend_foc as a')
        ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
        ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
        ->select('a.*','b.invoice_no','e.item_name', DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric' ELSE 'Accessories' END AS category"))
        ->where('a.ud_master_id',$id)
        ->get())->groupBy('ud_amend_id');

        $ud_master->amends = collect(DB::table('mbmcomm.ud_amend')->where('ud_master_id',$id)->orderBy('amend_no','asc')->get())->map(function($q) use ($ud_amend_pi,$ud_amend_foc){
            return (object)[
                'id' => $q->id,
                'amend_no' => $q->amend_no,
                'summary' => json_decode($q->summary),
                'pi_items' => isset($ud_amend_pi[$q->id]) ? $ud_amend_pi[$q->id] : [],
                'lc_id' => isset($ud_amend_pi[$q->id]) ? collect($ud_amend_pi[$q->id])->pluck('btb_master_id')->unique()->all() : [],
                'foc_items' => isset($ud_amend_foc[$q->id]) ? $ud_amend_foc[$q->id] : [],
                'foc_id' => isset($ud_amend_foc[$q->id]) ? collect($ud_amend_foc[$q->id])->pluck('import_foc_id')->unique()->all() : [],
            ];
        })->values();

        return $ud_master;

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $ud_childs = UdChild::where('ud_id', $id)->get();
            $ud_foc_items = DB::table('mbmcomm.ud_foc')->where('ud_id', $id)->get();

            DB::table('cm_pi_details')
                ->whereIn('id', $ud_childs->pluck('pi_details_id')->toArray())
                ->update(['cm_ud_status' => 0]);
            DB::table('mbmcomm.import_foc_booking')->whereIn('id', $ud_foc_items->pluck('foc_booking_id')->toArray())->update(['cm_ud_status' => 0]);

            UdChild::where('ud_id', $id)->delete();
            DB::table('mbmcomm.ud_foc')->where('ud_id', $id)->delete();
            UdAmend::where('ud_master_id', $id)->delete();
            UdMaster::where('id', $id)->delete();

            DB::commit();

            $this->logFileWrite("Ud  delete by ", auth()->user()->id);
            $data['type'] = 'success';
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $msg = $e->getMessage();
            return back()
                ->with('error', $msg);
        }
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

    public function udView($id)
    {
        $data = $this->amendmentData($id);
        return view('commercial.import.ud.udView', compact('data'));
    }

    public function amendmentView($id)
    {
        $users = DB::table('mbmcomm.btb_master')
            ->join('mbmcomm.ud_master AS ud', 'mbmcomm.btb_master.id', 'ud.btb_master_id')
            ->join('mr_supplier', 'mbmcomm.btb_master.mr_supplier_id', 'mr_supplier.sup_id')
            ->select(
                'mr_supplier.sup_name',
                'mbmcomm.btb_master.id',
                'mbmcomm.btb_master.lc_date',
                'mbmcomm.btb_master.lc_number',
            )
            ->where('ud.id', $id)
            ->get();

        $data['ud_data'] = $this->amendmentData($id);
        $data['ud_type'] = 'PI';

        return view('commercial.import.ud.amendView', compact('data'));
    }
    public function focView($id)
    {


        $foc_data = DB::table('mbmcomm.ud_child as a')
            ->join('mbmcomm.ud_master AS ud', 'a.ud_id', 'ud.id')
            ->leftJoin('mbmcomm.import_foc as b', 'ud.import_foc_id', 'b.id')
            // ->leftJoin('mr_purchase_order as c','a.po_id','c.po_id')
            ->leftJoin('cm_sales_contract as d', 'b.sales_contract_id', 'd.id')
            ->leftJoin('mr_order_entry as e', 'a.order_id', 'e.order_id')
            ->leftJoin('mr_style as f', 'e.mr_style_stl_id', 'f.stl_id')
            ->leftJoin('mr_supplier as g', 'b.supplier_sup_id', 'g.sup_id')
            ->leftJoin('uom as h', 'b.uom_id', 'h.id')
            ->select(
                'a.*',
                'ud.import_foc_id',
                'b.*',
                'd.lc_contract_no',
                'e.order_code',
                'e.order_id',
                'e.order_delivery_date',
                'f.stl_no',
                'g.sup_name',
                'h.measurement_name',
            )
            ->where('ud_id', $id)
            ->get();



        $data['ud_data'] = $this->amendmentData($id);
        $data['foc_data'] = $foc_data;
        $data['ud_type'] = 'FOC';
        return view('commercial.import.ud.amendView', compact('data'));
    }

    public function piInfo(Request $request)
    {

        $data['type'] = 'error';
        try {
            $file_id = $request->file_id;
            $btb_master_ids = $request->lc;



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

            $consignment_system_pi = DB::table('mbmcomm.import_child_item_details as mpi')
            ->leftJoin('mbmcomm.import_master as im','mpi.import_id','im.id')
            ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
            ->leftJoin('cm_pi_details as cpi', 'mpi.cm_pi_details_id', 'cpi.id')
            ->leftJoin('cm_pi_master as pi', 'mpi.cm_pi_master_id', 'pi.id')
            ->leftJoin('uom AS um', 'mpi.uom', 'um.id')
            ->leftJoin('mr_cat_item AS i', 'mpi.mr_cat_item_id', 'i.id')
            ->where([['im.pi_type','0'],['mpi.ud_status','0']])
            ->whereIn('im.btb_master_id',$btb_master_ids)
            ->orderBy('im.btb_master_id','asc')
            // ->orderBy('pi.pi_no ','asc')
            ->select('im.id as import_master_id','im.btb_master_id','im.transp_doc_no1 as bl_no',
            'im.pi_type','btb.lc_number','mpi.id as import_pi_id','mpi.cm_pi_master_id',
            'mpi.mr_cat_item_id','mpi.qty as imp_qty',
            'mpi.uom as imp_uom_id','mpi.cm_pi_details_id',
            'mpi.order_id','mpi.mr_cat_item_mcat_id','cpi.consumption',
            DB::raw("(SELECT SUM(garment_qty) FROM mbmcomm.import_child_pi WHERE import_child_item_details_id = mpi.id) AS garments_qty"),
            DB::raw("(SELECT REPLACE(FORMAT(SUM(imp_value), 2), ',', '') FROM mbmcomm.import_child_pi WHERE import_child_item_details_id = mpi.id) AS imp_value"),
            'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',DB::raw("CASE WHEN mpi.mr_cat_item_mcat_id = '1' THEN 'Fabric'
             ELSE 'Accessories' END AS category"),DB::raw('true as checked'))
            ->get();
            $consignment_system_pi = collect($consignment_system_pi)->map(function($q) use ($sales_contact_info){
                $q->sales_contract_id = isset($sales_contact_info[$q->order_id]) ? $sales_contact_info[$q->order_id]->cm_sales_contract_id : "";
                return $q;
            });

            $pi_data = $pi_data->merge($consignment_system_pi);

            $consignment_manual_pi = DB::table('mbmcomm.import_child_manual_pi as mpi')
            ->leftJoin('cm_pi_details', function($q) {
                $q->on('cm_pi_details.pi_id', 'mpi.pi_id')
                    ->on('cm_pi_details.mr_cat_item_id','mpi.item_id');
            })
            ->leftJoin('mbmcomm.import_master as im','mpi.import_id','im.id')
            ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
            ->leftJoin('cm_pi_master as pi', 'mpi.pi_id', 'pi.id')
            ->leftJoin('uom AS um', 'mpi.imp_uom', 'um.id')
            ->leftJoin('mr_cat_item AS i', 'mpi.item_id', 'i.id')
            ->where([['im.pi_type','1'],['mpi.ud_status','0']])
            ->whereIn('im.btb_master_id',$btb_master_ids)
            ->orderBy('im.btb_master_id','asc')
            // ->orderBy('cm_pi_details.mr_cat_item_mcat_id','asc')
            ->select('im.id as import_master_id','im.btb_master_id','im.transp_doc_no1 as bl_no','im.pi_type','btb.lc_number',
            'mpi.id as import_pi_id','mpi.pi_id as cm_pi_master_id','mpi.item_id as mr_cat_item_id','mpi.imp_qty',
            'mpi.imp_uom as imp_uom_id','mpi.imp_value','cm_pi_details.id as cm_pi_details_id','cm_pi_details.consumption as consumption',
            'cm_pi_details.order_id','cm_pi_details.mr_cat_item_mcat_id','cm_pi_details.garments_qty',
            'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',DB::raw('null as category'),DB::raw('true as checked'))
            ->get();
            $consignment_manual_pi = collect($consignment_manual_pi)->map(function($q) use ($sales_contact_info){
                if(!empty($q->order_id))
                {
                    $q->sales_contract_id = isset($sales_contact_info[$q->order_id]) ? $sales_contact_info[$q->order_id]->cm_sales_contract_id : "";
                    $q->consumption = $q->consumption ? $q->consumption :  ($q->garments_qty > 0 ? ($q->imp_qty /  $q->garments_qty) : 0);
                    $q->category = $q->mr_cat_item_mcat_id == 1 ? 'Fabric' : 'Accessories';
                    return $q;
                }
                return null;
            })->filter()->values();



            $pi_data = $pi_data->merge($consignment_manual_pi)->sortBy('btb_master_id');

            if($request->has('amend_id'))
            {
                if(!empty($request->amend_id))
                {
                    $ud_amend_pi = DB::table('mbmcomm.ud_amend_pi as uap')
                    ->leftJoin('mbmcomm.btb_master as btb','uap.btb_master_id','btb.id')
                    ->leftJoin('mbmcomm.import_master as imp','uap.import_master_id','imp.id')
                    ->leftJoin('cm_pi_master as pi','uap.cm_pi_master_id','pi.id')
                    ->leftJoin('mr_cat_item AS i', 'uap.mr_cat_item_id', 'i.id')
                    ->leftJoin('uom AS um', 'uap.imp_uom_id', 'um.id')
                    ->select('uap.*','btb.lc_number','imp.transp_doc_no1 as bl_no',
                    'um.measurement_short_name as uom_name','pi.pi_no','i.item_name',
                    DB::raw("CASE WHEN uap.mr_cat_item_mcat_id = '1' THEN 'Fabric'
                    ELSE 'Accessories' END AS category"))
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
            $ud_data = $ud_data->merge(collect($request->foc_data)->map(function($q){
                $q->imp_value = 0;
                return $q;
            }));
        }


        $data = collect($ud_data)->groupBy('category')->map(function($q,$key){
                $cat = new stdClass;
                $cat->category = $key;
                $cat->cat_items = collect($q)->groupBy('item_name')->map(function($i,$ikey){
                    return (object)[
                        'item_name' => $ikey,
                        'item_uoms' => collect($i)->groupBy('uom_name')->map(function($u,$ukey){
                            return (object)[
                                'uom_name' => $ukey,
                                'garments_qty' => collect($u)->sum('garments_qty'),
                                'consumption' => number_format(collect($u)->avg('consumption'),2,'.',''),
                                'imp_qty' => collect($u)->sum('imp_qty'),
                                'imp_value' => number_format(collect($u)->sum('imp_value'),2,'.',''),
                                'rowspan' => collect($u)->count()
                            ];
                        })->values(),
                        'garments_qty' => collect($i)->sum('garments_qty'),
                        'consumption' => number_format(collect($i)->avg('consumption'),2,'.',''),
                        'imp_qty' => collect($i)->sum('imp_qty'),
                        'imp_value' => number_format(collect($i)->sum('imp_value'),2,'.',''),
                        'rowspan' => collect($i)->groupBy('uom_name')->count()
                    ];
                })->values();
                $cat->garments_qty =collect($cat->cat_items)->sum('garments_qty');
                $cat->consumption = number_format(collect($cat->cat_items)->avg('consumption'),2,'.','');
                $cat->imp_qty =collect($cat->cat_items)->sum('imp_qty');
                $cat->imp_value = number_format(collect($cat->cat_items)->sum('imp_value'),2,'.','');
                $cat->rowspan = collect($cat->cat_items)->sum('rowspan');
                return $cat;

        });
        // dd($data);
        return response()->json($data);
    }

    public function piInfoForAmend(Request $request)
    {
        $data = [];
        try {

            $btb_master_id = $request->btb_master_id;
            $amendmentId = $request->last_amand_id;
            $udChildInfo = UdChild::where('ud_amend_id', $amendmentId)->get()->keyBy('pi_details_id');

            $pi_details_ids = collect($udChildInfo)->pluck('pi_details_id')->toArray();

            // dd($udChildInfo,$pi_details_ids);

            $cm_pi_master_id = DB::table('mbmcomm.btb_child_pi')
                ->select('cm_pi_master_id')
                ->whereIn('btb_master_id', $btb_master_id)->pluck('cm_pi_master_id');
            // dd($cm_pi_master_id);
            $pi_data_info = DB::table('cm_pi_details as pid')
                ->leftJoin('mr_material_category as mc', 'pid.mr_cat_item_mcat_id', 'mc.mcat_id')
                ->leftJoin('mr_cat_item as i', 'pid.mr_cat_item_id', '=', 'i.id')
                ->leftJoin('cm_pi_master as pim', 'pid.pi_id', '=', 'pim.id')
                ->leftJoin('mbmcomm.btb_child_pi as btbcpi', 'pim.id', '=', 'btbcpi.cm_pi_master_id')
                ->leftJoin('mbmcomm.btb_master as btbm', 'btbcpi.btb_master_id', '=', 'btbm.id')
                ->leftJoin('uom as m', 'pid.uom', '=', 'm.id')
                ->leftJoin('mr_order_bom_costing_booking as mobcb', 'pid.mr_order_bom_costing_booking_id', '=', 'mobcb.id')
                ->leftJoin('mr_order_entry as moe', 'pid.order_id', '=', 'moe.order_id')
                ->leftJoin('cm_sales_contract_order as csco', 'moe.order_id', '=', 'csco.mr_order_entry_order_id')
                ->leftJoin('mr_supplier as s', 'pim.mr_supplier_sup_id', '=', 's.sup_id')
                ->whereIn('pid.pi_id', $cm_pi_master_id)
                ->where('pid.cm_ud_status', '!=', 1)
                ->where('moe.order_qty', '>', 0)
                ->orderBy('mc.mcat_id')
                ->select(
                    'pim.id as pi_id',
                    'pid.id as pi_details_id',
                    'mobcb.garments_qty as req_garment_qty',
                    'btbcpi.btb_master_id',
                    'pim.pi_no',
                    'pim.pi_category',
                    'pim.pi_date',
                    'pim.pi_last_date',
                    'pid.pi_value as total_pi_value',
                    'pid.pi_qty as total_pi_qty',
                    'pim.mr_supplier_sup_id',
                    's.sup_name',
                    'i.id as item_id',
                    'i.item_name',
                    'pid.order_id',
                    'pid.booking_qty',
                    'mobcb.extra_percent',
                    'mobcb.garments_qty',
                    'moe.order_delivery_date',
                    'moe.order_qty',
                    'moe.order_code',
                    'pid.pi_unit_price',
                    'pid.consumption',
                    'pid.uom',
                    'm.measurement_name',
                    'mc.mcat_name',
                    'mc.mcat_id',
                    'mobcb.precost_req_qty',
                    DB::raw('(mobcb.consumption + ((mobcb.consumption * mobcb.extra_percent)/100)) as unit_consumption'),
                    'csco.cm_sales_contract_id',
                    'btbm.total_amend_amount as btb_current_total_value'
                )

                ->get();

            $pi_data_amend = DB::table('cm_pi_details as pid')
                ->leftJoin('mr_material_category as mc', 'pid.mr_cat_item_mcat_id', 'mc.mcat_id')
                ->leftJoin('mr_cat_item as i', 'pid.mr_cat_item_id', '=', 'i.id')
                ->leftJoin('cm_pi_master as pim', 'pid.pi_id', '=', 'pim.id')
                ->leftJoin('mbmcomm.btb_child_pi as btbcpi', 'pim.id', '=', 'btbcpi.cm_pi_master_id')
                ->leftJoin('mbmcomm.btb_master as btbm', 'btbcpi.btb_master_id', '=', 'btbm.id')
                ->leftJoin('uom as m', 'pid.uom', '=', 'm.id')
                ->leftJoin('mr_order_bom_costing_booking as mobcb', 'pid.mr_order_bom_costing_booking_id', '=', 'mobcb.id')
                ->leftJoin('mr_order_entry as moe', 'pid.order_id', '=', 'moe.order_id')
                ->leftJoin('cm_sales_contract_order as csco', 'moe.order_id', '=', 'csco.mr_order_entry_order_id')
                ->leftJoin('mr_supplier as s', 'pim.mr_supplier_sup_id', '=', 's.sup_id')
                ->whereIn('pid.id', $pi_details_ids)
                // ->where('pid.cm_ud_status', '!=', 1)
                ->where('moe.order_qty', '>', 0)
                ->orderBy('mc.mcat_id')
                ->select(
                    'pim.id as pi_id',
                    'pid.id as pi_details_id',
                    'mobcb.garments_qty as req_garment_qty',
                    'btbcpi.btb_master_id',
                    'pim.pi_no',
                    'pim.pi_category',
                    'pim.pi_date',
                    'pim.pi_last_date',
                    'pid.pi_value as total_pi_value',
                    'pid.pi_qty as total_pi_qty',
                    'pim.mr_supplier_sup_id',
                    's.sup_name',
                    'i.id as item_id',
                    'i.item_name',
                    'pid.order_id',
                    'pid.booking_qty',
                    'mobcb.extra_percent',
                    'mobcb.garments_qty',
                    'moe.order_delivery_date',
                    'moe.order_qty',
                    'moe.order_code',
                    'pid.pi_unit_price',
                    'pid.consumption',
                    'pid.uom',
                    'm.measurement_name',
                    'mc.mcat_name',
                    'mc.mcat_id',
                    'mobcb.precost_req_qty',
                    DB::raw('(mobcb.consumption + ((mobcb.consumption * mobcb.extra_percent)/100)) as unit_consumption'),
                    'csco.cm_sales_contract_id',
                    'btbm.total_amend_amount as btb_current_total_value'
                )

                ->get();

            $pi_data = array_merge($pi_data_amend->toArray(), $pi_data_info->toArray());
            // dd($pi_data_info,$pi_data_amend,$pi_data);

            $data['pi_data'] =  collect($pi_data)->map(function ($q) use ($udChildInfo) {

                $contact_info = SalesContract::where('id', $q->cm_sales_contract_id)->first();
                $sales_amend_info =  SalesContractAmend::where('cm_sales_contract_id', $q->cm_sales_contract_id)->orderBy('id', 'DESC')->first();
                $q->contract_no = $contact_info['lc_contract_no'];
                $q->contact_value = $sales_amend_info['contract_value'];
                // dd($q->pi_details_id);
                $q->ud_child_id = isset($udChildInfo[$q->pi_details_id]['id']) ? $udChildInfo[$q->pi_details_id]->id : null;
                return $q;
            });
            // dd($udChildInfo,$data['pi_data']);

            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }


    public function amendmentForm($id)
    {

        $data = $this->amendmentData($id);

        // dd($data);
        // return response($data);
        return view('commercial.import.ud.amend', compact('data'));
    }

    public function amendmentData($id)
    {

        $data['type'] = 'error';
        try {

            $data['file_no'] = CmFile::get();
            $btb_master_id_data = UdChild::select('btb_master_id')
                ->distinct()
                ->where('ud_id', $id)
                ->where('btb_master_id', '<>', 0)
                ->pluck('btb_master_id')->toArray();

            $data['btb_master_id'] = array_map('intval', $btb_master_id_data);

            $data['btb_lc_no'] = DB::table('mbmcomm.btb_master as b')
                ->join('mr_supplier as s', 'b.mr_supplier_id', 's.sup_id')
                ->select('b.lc_number', 'b.lc_date', 'b.total_amend_amount', 's.sup_name')
                ->whereIn('id', $data['btb_master_id'])
                ->get()->values();

            $ud = UdMaster::where('id', $id)->first();

            $data['ud'] = $ud;

            $data['BTBMaster'] = BTBMaster::where('file_id', $data['ud']->cm_file_id)
                ->get();
            $amend = UdAmend::where('ud_master_id', $id)
                ->get()->keyBy('id');

            $data['amend'] = $amend;
            $ud->last_ud_amend_no = collect($amend)->count() > 0 ? collect($amend)->last()->amend_no : '';
            $data['last_amend_id'] = collect($amend)->last()->id ?? null;

            $data['last_amend_lock_status'] = collect($amend)->last()->lock_status ?? null;


            $data['total_qty'] = collect($amend)->last()->amend_qty ?? null;

            $ud_child = DB::table('mbmcomm.ud_child AS uc')
                ->select([
                    'uc.*', 'pim.id as pi_id', 'pim.pi_no', 'pim.pi_category', 'pim.pi_date', 'pim.pi_last_date', 'pid.pi_value as total_pi_value', 'pid.pi_qty as total_pi_qty',
                    'mobcb.garments_qty as req_garment_qty', 'pim.mr_supplier_sup_id', 's.sup_name', 's.sup_address', 'i.id as item_id', 'i.item_name', 'pid.order_id', 'pid.booking_qty', 'pid.delivery_date', 'pid.pi_unit_price',
                    'pid.uom', 'm.measurement_name', 'mc.mcat_name', 'mc.mcat_id', 'moe.order_delivery_date', 'moe.order_qty', 'pid.consumption',
                ])
                ->leftJoin('cm_pi_details as pid', 'uc.pi_details_id', '=', 'pid.id')
                ->leftJoin('cm_pi_master as pim', 'uc.pi_id', '=', 'pim.id')
                ->leftJoin('mr_order_bom_costing_booking as mobcb', 'pid.mr_order_bom_costing_booking_id', '=', 'mobcb.id')
                ->leftJoin('mr_order_entry as moe', 'pid.order_id', '=', 'moe.order_id')
                ->leftJoin('uom as m', 'pid.uom', '=', 'm.id')
                ->leftJoin('mr_material_category as mc', 'uc.mcat_id', 'mc.mcat_id')
                ->leftJoin('mr_cat_item as i', 'uc.item_id', '=', 'i.id')
                ->leftJoin('mr_supplier as s', 'uc.sup_id', '=', 's.sup_id')
                ->where('uc.ud_id', $id)
                ->orderBy('uc.ud_amend_id', 'ASC')
                ->get()
                ->groupBy('ud_amend_id');



            $data['amendData'] = collect($data['amend'])->map(function ($q, $k) use ($ud_child) {
                $q->details = $ud_child[$q->id] ?? [];
                return $q;
            });
            // $data['prev_order_info'] = collect($ud_child)
            // ->only(['order_id','order_qty']);
            // dd($data['amendData'] );
            $data['prev_order_info'] = DB::table('mbmcomm.ud_child AS uc')->select(
                'uc.order_id',
                'moe.order_qty'
            )->join('mr_order_entry as moe', 'uc.order_id', '=', 'moe.order_id')->distinct()->get();

            $data['invoiceNo'] = DB::table('mbmcomm.import_foc')->where('file_id', $data['ud']->cm_file_id)
                ->get()->toArray();
            $foc_child_info = DB::table('mbmcomm.ud_foc as a')
                ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                ->leftJoin('cm_sales_contract as d', 'b.sales_contract_id', 'd.id')
                ->leftJoin('mr_supplier as g', 'a.mr_supplier_sup_id', 'g.sup_id')
                ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
                ->leftJoin('mr_order_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
                ->leftJoin('mr_order_entry as i', 'a.order_id', 'i.order_id')
                ->select(
                    'a.id',
                    'a.foc_booking_id',
                    'a.order_id',
                    'a.garments_qty',
                    'b.file_id',
                    'b.invoice_no',
                    'a.delivery_date',
                    'a.import_qty',
                    'a.mr_supplier_sup_id',
                    'a.mr_cat_item_id',
                    'a.mr_booking_id',
                    'a.import_foc_id',
                    'a.mr_booking_no',
                    'a.mr_order_bom_costing_booking_id',
                    'a.booking_type',
                    'a.mr_cat_item_mcat_id',
                    'a.mr_material_color_id',
                    'a.size',
                    'a.booking_qty',
                    'a.booking_value',
                    'a.currency',
                    'a.booking_unit_price',
                    'a.art_id',
                    'a.tex_count',
                    'a.description',
                    'b.sales_contract_id',
                    // 'b.supplier_sup_id as mr_supplier_sup_id',
                    'd.lc_contract_no',
                    'g.sup_name',
                    'e.item_name',
                    'h.uom',
                    'a.consumption',
                    'i.order_qty',
                    'i.order_code',

                )
                ->where('a.ud_id', $id)
                ->get();
            $sales_contract = SalesContractAmend::whereIn('cm_sales_contract_id', $foc_child_info->pluck('sales_contract_id')->toArray())->orderBy('id', 'DESC')->get();

            $data['foc_data'] =  collect($foc_child_info)->map(function ($q) use ($sales_contract) {
                $amend_info =  $sales_contract->where('cm_sales_contract_id', $q->sales_contract_id)->first();
                $q->contact_value = $amend_info['contract_value'];
                return $q;
            })->toArray();

            $data['contract_value'] = collect($sales_contract)->sum('contract_value');
            $data['contract_no'] = '';
            $numItems = $foc_child_info->pluck('lc_contract_no')->unique()->count();
            $i = 0;
            foreach ($foc_child_info->pluck('lc_contract_no')->unique() as $key => $contract_no) {
                $data['contract_no'] .= $contract_no;
                if (++$i != $numItems) {
                    $data['contract_no'] .= ', ';
                }
            }
            $data['type'] = 'success';

            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function amendmentStore(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $ud_amends = UdAmend::where('ud_master_id', $request->fields['ud_id'])->get();
            $ud_childs = UdChild::where('ud_id', $request->fields['ud_id'])->get();

            $ud_amends_ids = $ud_amends->pluck('id')->unique()->toArray();
            $ud_childs_ids = $ud_childs->pluck('id')->unique()->toArray();
            $pi_details_ids = $ud_childs->pluck('pi_details_id')->unique()->toArray();

            $new_ud_amends_ids = [];
            $new_ud_childs_ids = [];
            $new_pi_details_ids = [];

            $total_garment_qty = 0;
            // update_previous_amend
            foreach ($request->amendMentData['amendData'] as $amendKey => $amendData) {
                $order_wise_items = $amendData['details'];
                $order_wise_items = collect($order_wise_items)->groupBy('order_id');
                $garment_qty = 0;
                foreach ($order_wise_items as $order_wise_item) {
                    $garment_qty += $order_wise_item->sum('ud_garment_qty') ?? 0;
                }

                $total_garment_qty += $garment_qty;

                $ud_amend = UdAmend::updateOrCreate(
                    ['id' => $amendData['id'] ?? null],
                    [
                        'amend_qty' => $garment_qty ?? null,
                        'updated_by' => auth()->user()->id,
                    ]
                );
                $new_ud_amends_ids[] = $amendData['id'] ?? null;

                foreach ($amendData['details'] as $detail) {
                    $ud_child = UdChild::updateOrCreate(
                        ['id' => $detail['id'] ?? null],
                        [
                            'ud_id' => $request->fields['ud_id'] ?? null,
                            'pi_id' => $detail['pi_id'] ?? null,
                            'ud_consumption' => $detail['ud_consumption'] ?? null,
                            'ud_garment_qty' => $detail['ud_garment_qty'] ?? null,
                            'pi_details_id' => $detail['pi_details_id'] ?? null,
                            'item_qty' => $detail['total_pi_qty'] ?? null,
                            'btb_master_id' => $detail['btb_master_id'] ?? null,
                            'btb_current_total_value' => $detail['btb_current_total_value'] ?? null,
                            'order_id' => $detail['order_id'] ?? null,
                            'item_id' => $detail['item_id'] ?? null,
                            'mcat_id' => $detail['mcat_id'] ?? null,
                            'sup_id' => $detail['mr_supplier_sup_id'] ?? null,
                            'sales_contact_id' => $detail['sales_contact_id'] ?? null,
                            'sales_contact_no' => $detail['sales_contact_no'] ?? null,
                            'contact_value' => $detail['contact_value'] ?? null,
                            'ud_amend_id' => $ud_amend->id,
                            'updated_by' => auth()->user()->id,
                        ]
                    );
                    $new_ud_childs_ids[] = $detail['id'] ?? null;

                    DB::table('cm_pi_details')
                        ->where('id', $detail['pi_details_id'])
                        ->update(['cm_ud_status' => 1]);
                    $new_pi_details_ids[] = $detail['pi_details_id'];
                }
            }

            $removed_ud_amends_ids = array_diff($ud_amends_ids, $new_ud_amends_ids);
            $removed_ud_childs_ids = array_diff($ud_childs_ids, $new_ud_childs_ids);
            $updated_pi_details_ids = array_diff($pi_details_ids, $new_pi_details_ids);

            UdAmend::whereIn('id', $removed_ud_amends_ids)->delete();
            UdChild::whereIn('id', $removed_ud_childs_ids)->delete();
            DB::table('cm_pi_details')
                ->whereIn('id', $updated_pi_details_ids)
                ->update(['cm_ud_status' => 0]);

            // insert_new_amend
            if (!empty($request->fields['items'])) {
                $previous_amend_no = $ud_amends->count() == 0 ? -1 : (int)$ud_amends->max('amend_no');
                $items = $request->fields['items'];
                $order_wise_items = collect($items)->groupBy('order_id');
                $garment_qty = 0;
                foreach ($order_wise_items as $order_wise_item) {
                    $garment_qty += $order_wise_item->sum('req_garment_qty') ?? 0;
                }

                $total_garment_qty += $garment_qty;

                $ud_amend = new UdAmend();
                $ud_amend->amend_no = $previous_amend_no + 1;
                $ud_amend->amend_date = date('Y-m-d');
                $ud_amend->amend_qty = $garment_qty;
                $ud_amend->ud_master_id = $request->fields['ud_id'];
                $ud_amend->created_by = auth()->user()->id;
                $ud_amend->save();

                foreach ($request->fields['items'] as $item) {
                    $ud_child = new UdChild();
                    $ud_child->ud_id = $request->fields['ud_id'] ?? null;
                    $ud_child->pi_id = $item['pi_id'] ?? null;
                    $ud_child->ud_consumption = $item['consumption'] ?? null;
                    $ud_child->ud_garment_qty = $item['req_garment_qty'] ?? null;
                    $ud_child->pi_details_id = $item['pi_details_id'] ?? null;
                    $ud_child->item_qty = $item['total_pi_qty'] ?? null;
                    $ud_child->btb_master_id = $item['btb_master_id'] ?? null;
                    $ud_child->btb_current_total_value = $item['btb_current_total_value'] ?? null;
                    $ud_child->order_id = $item['order_id'] ?? null;
                    $ud_child->item_id = $item['item_id'] ?? null;
                    $ud_child->mcat_id = $item['mcat_id'] ?? null;
                    $ud_child->sup_id = $item['mr_supplier_sup_id'] ?? null;
                    $ud_child->sales_contact_id = $item['cm_sales_contract_id'] ?? null;
                    $ud_child->sales_contact_no = $item['contract_no'] ?? null;
                    $ud_child->contact_value = $item['contact_value'] ?? null;
                    $ud_child->ud_amend_id = $ud_amend->id;
                    $ud_child->created_by = auth()->user()->id;
                    $ud_child->save();

                    DB::table('cm_pi_details')
                        ->where('id', $item['pi_details_id'] ?? null)
                        ->update(['cm_ud_status' => 1]);
                }
            }

            if (!empty($request->amendMentData['foc_data'])) {
                $ud_foc_items = DB::table('mbmcomm.ud_foc')->where('ud_id', $request->fields['ud_id'])->get();

                $ud_foc_ids = $ud_foc_items->pluck('id')->toArray();
                $import_foc_booking_ids = $ud_foc_items->pluck('foc_booking_id')->toArray();

                $new_ud_foc_ids = [];
                $new_import_foc_booking_ids = [];

                foreach ($request->amendMentData['foc_data'] as $foc_data) {
                    DB::table('mbmcomm.ud_foc')->updateOrInsert(
                        ['id' => $foc_data['id'] ?? null],
                        [
                            'ud_id' => $request->fields['ud_id'],
                            'foc_booking_id' => $foc_data['foc_booking_id'] ?? null,
                            'import_foc_id' => $foc_data['import_foc_id'] ?? null,
                            'mr_booking_id' => $foc_data['mr_booking_id'] ?? null,
                            'mr_booking_no' => $foc_data['mr_booking_no'] ?? null,
                            'mr_order_bom_costing_booking_id' => $foc_data['mr_order_bom_costing_booking_id'] ?? null,
                            'booking_type' => $foc_data['booking_type'] ?? null,
                            'mr_cat_item_id' => $foc_data['mr_cat_item_id'] ?? null,
                            'mr_cat_item_mcat_id' => $foc_data['mr_cat_item_mcat_id'] ?? null,
                            'mr_material_color_id' => $foc_data['mr_material_color_id'] ?? null,
                            'size' => $foc_data['size'] ?? null,
                            'garments_qty' => $foc_data['garments_qty'] ?? null,
                            'booking_qty' => $foc_data['booking_qty'] ?? null,
                            'booking_value' => $foc_data['booking_value'] ?? null,
                            'mr_supplier_sup_id' => $foc_data['mr_supplier_sup_id'] ?? null,
                            'delivery_date' => $foc_data['delivery_date'] ?? null,
                            'order_id' => $foc_data['order_id'] ?? null,
                            'currency' => $foc_data['currency'] ?? null,
                            'booking_unit_price' => $foc_data['booking_unit_price'] ?? null,
                            'art_id' => $foc_data['art_id'] ?? null,
                            'tex_count' => $foc_data['tex_count'] ?? null,
                            'description' => $foc_data['description'] ?? null,
                            'consumption' => $foc_data['consumption'] ?? null,
                            'import_qty' => $foc_data['import_qty'] ?? null,
                            'updated_by' => auth()->user()->id,
                        ]
                    );
                    $total_garment_qty += $foc_data['garments_qty'] ?? 0;

                    $new_ud_foc_ids[] = $foc_data['id'] ?? null;
                    $new_import_foc_booking_ids[] = $foc_data['foc_booking_id'] ?? null;

                    DB::table('mbmcomm.import_foc_booking')->where('id', $foc_data['foc_booking_id'])->update(['cm_ud_status' => 1]);
                }

                $removed_ud_foc_ids = array_diff($ud_foc_ids, $new_ud_foc_ids);
                $update_import_foc_booking_ids = array_diff($import_foc_booking_ids, $new_import_foc_booking_ids);

                DB::table('mbmcomm.ud_foc')->whereIn('id', $removed_ud_foc_ids)->delete();
                DB::table('mbmcomm.import_foc_booking')->whereIn('id', $update_import_foc_booking_ids)->update(['cm_ud_status' => 0]);
            }

            UdMaster::where('id', $request->fields['ud_id'])
                ->update([
                    'pi_qty' => $request->fields['pi_qty'],
                    'consumption_avg' => $request->fields['consumption_avg'],
                    'garment_qty' => $total_garment_qty,
                    'updated_by' => auth()->user()->id
                ]);

            DB::commit();

            $this->logFileWrite("Ud Amendment update", $request->fields['ud_id']);
            $data['type'] = 'success';
            $data['message'] = 'Amendment Updated successfully';

            $data['updated_data'] = $this->amendmentData($request->fields['ud_id']);
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $msg = $e->getMessage();
            return back()
                ->with('error', $msg);
        }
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
                    'h.uom as uom_name',
                    'a.booking_consumption as consumption',DB::raw("(REPLACE(FORMAT(SUM(a.import_qty * a.booking_unit_price), 2), ',', '')) AS imp_value"),
                    DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric'
             ELSE 'Accessories' END AS category"),DB::raw('true as checked')
                )
                ->where('a.import_foc_id', $foc_id)
                ->get();
            if($request->has('amend_id'))
            {
                if(!empty($request->amend_id))
                {
                    $ud_amend_foc = DB::table('mbmcomm.ud_amend_foc as a')
                    ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                    ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
                    ->select('a.*','b.invoice_no','e.item_name',
                    DB::raw("CASE WHEN a.mr_cat_item_mcat_id = '1' THEN 'Fabric' ELSE 'Accessories' END AS category"))
                    ->where('a.ud_amend_id',$request->amend_id)
                    ->get();
                }
                $foc_child_info = $foc_child_info->merge($ud_amend_foc);
            }
            $data['foc_child_info'] =  $foc_child_info;

            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function focStore(Request $request)
    {

        // dd($request->all());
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
            $ud = new UdMaster();
            $ud->ud_no = $request->ud_no;
            $ud->ud_date = $request->ud_date;
            $ud->remarks = $request->remarks;
            $ud->import_foc_id = $request->foc_id;
            $ud->cm_file_id = $request->file_id;
            $ud->garment_qty = $request->garment_qty;
            $ud->ud_type = 'FOC';
            $ud->created_by = auth()->user()->id;
            $ud->save();
            $last_id = $ud->id;

            $amendId = UdAmend::insertGetId([
                'amend_no' => 0,
                'amend_date' => date('Y-m-d'),
                'amend_qty' => $request->ud_amend_qty,
                'ud_master_id' => $last_id,
                'created_by' => auth()->user()->id,
            ]);

            if ($ud->save()) {
                if (isset($request->items)) {
                    for ($i = 0; $i < sizeof($request->items); $i++) {
                        DB::table('mbmcomm.ud_child')->insert([
                            'ud_id' => $last_id,
                            'foc_id' => $request->foc_id,
                            'import_foc_booking_id' => $request->items[$i]['id'],
                            'ud_consumption' => $request->items[$i]['consumption'],
                            'ud_garment_qty' => $request->garment_qty,
                            'item_qty' => $request->items[$i]['import_qty'],
                            'item_id' => $request->items[$i]['mr_cat_item_id'],
                            'order_id' => $request->items[$i]['order_id'],
                            'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                            'sales_contact_id' => $request->items[$i]['sales_contract_id'],
                            'sales_contact_no' => $request->items[$i]['lc_contract_no'],
                            'contact_value' => $request->items[$i]['contact_value'],
                            'ud_amend_id' => $amendId,
                            'ud_type' => 2,
                            'created_by' => auth()->user()->id,

                        ]);

                        DB::table('mbmcomm.import_foc_booking')
                            ->where('id', $request->items[$i]['id'])
                            ->update(['cm_ud_status' => 1]);
                    }
                }
            }
            $this->logFileWrite("Foc Saved", $last_id);
            $data['id'] = $last_id;
            $data['ud_master'] = UdMaster::with(['file'])->orderBy('id', 'desc')->get();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Created';
            DB::commit();
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
}
