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
        $data['ud_master'] = UdMaster::with(['file', 'btb'])->orderBy('id', 'desc')->get();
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
            $ud->cm_file_id = $request->file_no;
            $ud->ud_type = 'PI';
            $ud->garment_qty = $request->garment_qty;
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
                            'pi_id' => $request->items[$i]['pi_id'],
                            'ud_consumption' => $request->items[$i]['consumption'],
                            'ud_garment_qty' => $request->items[$i]['req_garment_qty'],
                            'pi_details_id' => $request->items[$i]['pi_details_id'],
                            'item_qty' => $request->items[$i]['total_pi_qty'],
                            'pi_value' => $request->items[$i]['total_pi_value'],
                            'btb_master_id' => $request->items[$i]['btb_master_id'],
                            'btb_current_total_value' => $request->items[$i]['btb_current_total_value'],
                            'order_id' => $request->items[$i]['order_id'],
                            'item_id' => $request->items[$i]['item_id'],
                            'mcat_id' => $request->items[$i]['mcat_id'],
                            'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                            'sales_contact_id' => $request->items[$i]['cm_sales_contract_id'],
                            'sales_contact_no' => $request->items[$i]['contract_no'],
                            'contact_value' => $request->items[$i]['contact_value'],
                            'ud_amend_id' => $amendId,
                            'ud_type' => 1,
                            'created_by' => auth()->user()->id,

                        ]);

                        DB::table('cm_pi_details')
                            ->where('id', $request->items[$i]['pi_details_id'])
                            ->update(['cm_ud_status' => 1]);
                    }
                }
            }
            $this->logFileWrite("Ud Saved", $last_id);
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
        //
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
        //
    }

    public function filterLc($file_id)
    {

        $data['type'] = 'error';
        try {
            $data = BTBMaster::where('file_id', $file_id)
                ->get();
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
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
        $btb_master_id = $request->all();
        // dd($btb_master_id);
        $data['type'] = 'error';
        try {

            $cm_pi_master_id = DB::table('mbmcomm.btb_child_pi')
                ->select('cm_pi_master_id')
                ->whereIn('btb_master_id', $btb_master_id)->pluck('cm_pi_master_id');
            // dd($cm_pi_master_id);
            $pi_data = DB::table('cm_pi_details as pid')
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

            $data['pi_data'] =  collect($pi_data)->map(function ($q) {

                $contact_info = SalesContract::where('id', $q->cm_sales_contract_id)->first();
                $amend_info =  SalesContractAmend::where('cm_sales_contract_id', $q->cm_sales_contract_id)->orderBy('id', 'DESC')->first();
                $q->contract_no = $contact_info['lc_contract_no'];
                $q->contact_value = $amend_info['contract_value'];
                return $q;
            });

            $data['type'] = 'success';


            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }


    public function piInfoForAmend(Request $request)
    {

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

        return response()->json($data);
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
        // dd($id);

        $data['type'] = 'error';
        try {

            $data['file_no'] = CmFile::get();
            // dd($data['file_no']);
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
            // dd($data['btb_lc_no']);
            $ud = UdMaster::where('id', $id)->first();

            $data['ud'] = $ud;

            $data['BTBMaster'] = BTBMaster::where('file_id', $data['ud']->cm_file_id)
                ->get();
            $amend = UdAmend::where('ud_master_id', $id)
                ->get()->keyBy('id');
            $data['amend'] = $amend;
            $ud->last_ud_amend_no = collect($amend)->count() > 0 ? collect($amend)->last()->amend_no : '';
            $data['last_amend_id'] = collect($amend)->last()->id;
            $data['last_amend_lock_status'] = collect($amend)->last()->lock_status;



            $data['total_qty'] = collect($amend)->last()->amend_qty;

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
            $data['type'] = 'success';

            // dd($data['amendData']);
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
            if (isset($request->isAmend) && $request->isAmend == true) {

                UdMaster::where('id', $request->ud_id)
                    ->update([
                        'garment_qty' => $request->garment_qty,
                        'updated_by' => auth()->user()->id
                    ]);
                $previous_amend_no = UdAmend::where('ud_master_id', $request->ud_id)
                    ->value(DB::raw('max(amend_no)'));

                $items = $request->items;
                $order_wise_items = collect($items)->groupBy('order_id');
                $garment_qty = 0;
                foreach ($order_wise_items as $order_wise_item) {
                    $garment_qty += $order_wise_item->avg('req_garment_qty') ?? 0;
                }

                $amend = new UdAmend();
                $amend->amend_no = $previous_amend_no + 1;
                $amend->amend_date = date('Y-m-d');
                $amend->amend_qty = $garment_qty;
                $amend->ud_master_id = $request->ud_id;
                $amend->created_by = auth()->user()->id;
                $amend->save();
                $last_id = $amend->id;
                if ($amend->save()) {
                    if (isset($request->items)) {
                        for ($i = 0; $i < sizeof($request->items); $i++) {
                            DB::table('mbmcomm.ud_child')->insert([
                                'ud_id' => $request->ud_id,
                                'pi_id' => $request->items[$i]['pi_id'],
                                'ud_consumption' => $request->items[$i]['consumption'],
                                'ud_garment_qty' => $request->items[$i]['req_garment_qty'],
                                'pi_details_id' => $request->items[$i]['pi_details_id'],
                                'item_qty' => $request->items[$i]['total_pi_qty'],
                                'btb_master_id' => $request->items[$i]['btb_master_id'],
                                'btb_current_total_value' => $request->items[$i]['btb_current_total_value'],
                                'order_id' => $request->items[$i]['order_id'],
                                'item_id' => $request->items[$i]['item_id'],
                                'mcat_id' => $request->items[$i]['mcat_id'],
                                'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                                'sales_contact_id' => $request->items[$i]['cm_sales_contract_id'],
                                'sales_contact_no' => $request->items[$i]['contract_no'],
                                'contact_value' => $request->items[$i]['contact_value'],
                                'ud_amend_id' => $last_id,
                                'created_by' => auth()->user()->id,

                            ]);

                            DB::table('cm_pi_details')
                                ->where('id', $request->items[$i]['pi_details_id'])
                                ->update(['cm_ud_status' => 1]);
                        }
                    }
                }

                $this->logFileWrite("Ud Amendment Saved", $last_id);
                $data['type'] = 'success';
                $data['message'] = 'Amendment Created'; //log entry

            } else {
                UdMaster::where('id', $request->ud_id)
                    ->update([
                        'garment_qty' => $request->garment_qty,
                        'updated_by' => auth()->user()->id
                    ]);
                $amend = UdAmend::findOrFail($request->ud_amend_id);
                // dd($request->all(),$amend);
                $prev_amend_qty = $amend->amend_qty;
                $amend->amend_qty = $prev_amend_qty + $request->ud_amend_qty;
                $amend->updated_by = auth()->user()->id;
                $amend->save();

                $new_ud_child_pi_id = collect($request->items)->pluck('ud_child_id')->filter();

                $ud_child_pi_id = UdChild::where('ud_amend_id', $request->ud_amend_id)->get()->pluck('id', 'pi_details_id');

                $deleted_id = array_diff($ud_child_pi_id->toArray(), $new_ud_child_pi_id->toArray());
                $deleted_id_keys = collect($deleted_id)->keys();
                UdChild::destroy($deleted_id);

                for ($i = 0; $i < sizeof($deleted_id_keys); $i++) {

                    DB::table('cm_pi_details')->where([
                        'id' => $deleted_id_keys[$i],
                    ])->update([
                        'cm_ud_status' => 0,
                    ]);
                }


                if ($amend->save()) {

                    // dd('hi');
                    // dd($request->items);

                    if (isset($request->items)) {

                        for ($i = 0; $i < sizeof($request->items); $i++) {


                            UdChild::updateOrCreate(
                                [
                                    'id' => $request->items[$i]['ud_child_id'],
                                ],

                                [
                                    'ud_id' => $request->ud_id,
                                    'pi_id' => $request->items[$i]['pi_id'],
                                    'ud_consumption' => $request->items[$i]['consumption'],
                                    'ud_garment_qty' => $request->items[$i]['req_garment_qty'],
                                    'pi_details_id' => $request->items[$i]['pi_details_id'],
                                    'item_qty' => $request->items[$i]['total_pi_qty'],
                                    'btb_master_id' => $request->items[$i]['btb_master_id'],
                                    'btb_current_total_value' => $request->items[$i]['btb_current_total_value'],
                                    'order_id' => $request->items[$i]['order_id'],
                                    'item_id' => $request->items[$i]['item_id'],
                                    'mcat_id' => $request->items[$i]['mcat_id'],
                                    'sup_id' => $request->items[$i]['mr_supplier_sup_id'],
                                    'sales_contact_id' => $request->items[$i]['cm_sales_contract_id'],
                                    'sales_contact_no' => $request->items[$i]['contract_no'],
                                    'contact_value' => $request->items[$i]['contact_value'],
                                    'ud_amend_id' => $request->ud_amend_id,

                                ]
                            );

                            DB::table('cm_pi_details')
                                ->where('id', $request->items[$i]['pi_details_id'])
                                ->update(['cm_ud_status' => 1]);
                        }
                    }
                }

                $this->logFileWrite("Ud Amendment Updated", $request->ud_amend_id);
                $data['type'] = 'success';
                $data['message'] = 'Ud Amendment Updated';
            }
            // dd('6766');

            $data['updated_data'] = $this->amendmentData($request->ud_id);
            DB::commit();
            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $msg = $e->getMessage();
            return back()
                ->with('error', $msg);
        }
    }

    public function focInfo()
    {

        $data['type'] = 'error';
        try {
            $data['foc_info'] = DB::table('mbmcomm.import_foc')
                ->get();

            $data['item_info'] = collect(item_by_id())->values();
            $data['uom'] = collect(uom_by_id())->values();


            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function focChildInfo($foc_id)
    {



        $data['type'] = 'error';
        try {
            $foc_child_info = DB::table('mbmcomm.import_foc_booking as a')
                ->leftJoin('mbmcomm.import_foc as b', 'a.import_foc_id', 'b.id')
                ->leftJoin('cm_sales_contract as d', 'b.sales_contract_id', 'd.id')
                ->leftJoin('mr_supplier as g', 'b.supplier_sup_id', 'g.sup_id')
                ->leftJoin('mr_cat_item as e', 'a.mr_cat_item_id', 'e.id')
                ->leftJoin('mr_order_bom_costing_booking as h', 'a.mr_order_bom_costing_booking_id', 'h.id')
                ->leftJoin('mr_order_entry as i', 'a.order_id', 'i.order_id')
                ->select(
                    'a.id',
                    'a.order_id',
                    'a.qty as garments_qty',
                    'b.file_id',
                    'b.invoice_no',
                    'a.delivery_date',
                    'a.import_qty',
                    // 'a.mr_supplier_sup_id',
                    'a.mr_cat_item_id',
                    'b.sales_contract_id',
                    'b.supplier_sup_id as mr_supplier_sup_id',
                    'd.lc_contract_no',
                    'g.sup_name',
                    'e.item_name',
                    'h.uom',
                    'h.consumption',
                    'i.order_qty',
                    'i.order_code',

                )
                ->where('a.import_foc_id', $foc_id)
                ->get();

            $data['foc_child_info'] =  collect($foc_child_info)->map(function ($q) {
                $amend_info =  SalesContractAmend::where('cm_sales_contract_id', $q->sales_contract_id)->orderBy('id', 'DESC')->first();
                $q->contact_value = $amend_info['contract_value'];
                return $q;
            });





            // $data['foc_child_info'] = DB::table('mbmcomm.import_foc as b')
            // ->leftJoin('cm_sales_contract as d','b.sales_contract_id','d.id')
            // ->leftJoin('mr_supplier as g','b.supplier_sup_id','g.sup_id')
            // ->leftJoin('uom as h','b.uom_id','h.id')
            // ->select(
            //     'b.id',
            //     'b.delivery_date',
            //     'b.quantity',
            //     'b.value',
            //     'b.uom_id',
            //     'b.supplier_sup_id',
            //     'b.sales_contract_id',
            //     'b.file_id',
            //     'd.lc_contract_no',
            //     'g.sup_name',
            //     'h.measurement_name',

            // )
            // ->where('b.id',$foc_id)
            // ->get();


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
