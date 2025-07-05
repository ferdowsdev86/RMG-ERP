<?php

namespace App\Http\Controllers\Commercial\SeasOrPort\Import;

use DB, Validator;
use Illuminate\Http\Request;
use App\Models\Commercial\Port;
use App\Models\Commercial\Agent;
use Yajra\DataTables\DataTables;
use App\Models\Commercial\Vessel;
use App\Http\Controllers\Controller;
use App\Models\Commercial\Setup\Epz;
use App\Models\Commercial\ImportMaster;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\ImportCfCharge;
use App\Models\Commercial\ImportDataEntry;
use App\Models\Commercial\ConsignmentSeaPort;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use Carbon\Carbon;

class ImportDataUpdateController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }
    public function index($id)
    {
        try {
            $data = [];
            $data['epz_list'] = Epz::get();
            $data['import_master'] = DB::table('mbmcomm.import_master as a')
                ->leftJoin('mbmcomm.setup_shipping_mode as b', 'a.ship_mode_id', 'b.id')
                ->select('a.*', 'b.shipping_mode_name')
                ->where('a.id', $id)
                ->first();
            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*', DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"), 's.sup_code', 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
                ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', '=', 'mcons.id')
                ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
                ->where('btb.id', $data['import_master']->btb_master_id)
                ->orderByDesc('btb.id')
                ->first();
            $item_cat_id = explode(',', $data['btb_list']->mr_cat_id);
            $data['fab_item'] = false;
            $data['acc_item'] = false;

            foreach ($item_cat_id as $cat_id) {
                if ($cat_id == '1') {
                    $data['fab_item'] = true;
                } else {
                    $data['acc_item'] = true;
                }
            }
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['uomList'] = DB::table('uom')->get();
            $data['currencyList'] = DB::table('currencies')->get();
            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('id', 'name AS container_name', 'size AS container_size')->where('import_id', $id)->get()->toArray();

            $data['cnf_agent'] = DB::table('mbmcomm.setup_cnf_agent_child as a')
                ->leftJoin('mbmcomm.setup_cnf_agent_master as b', 'a.agent_master_id', 'b.id')
                ->select('a.*', DB::raw("CONCAT(b.agent_name, '-',a.person_name) AS label"), 'b.agent_name')
                ->get();



            // $data['vesselList']= Vessel::select('vessel_name', 'id')->get();
            $data['portList'] = Port::select('port_name', 'id')->get();
            $data['document_type'] = document_type();

            return view('commercial/import/import_data_update/consignment_on_high_seas', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

    public function fileWiseValue($fId)
    {
        $getValues = ImportDataEntry::getValueFileIdWise($fId);
        return view('commercial.xinnah.import.data_update.fileid_wise_value', compact('getValues'));
    }

    public function viewInfo($id)
    {
        try {
            $data = [];
            $data['import_master'] = DB::table('mbmcomm.import_master')->where('id', $id)->first();
            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*', DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"), 's.sup_code', 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
                ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', '=', 'mcons.id')
                ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
                ->where('btb.id', $data['import_master']->btb_master_id)
                ->orderByDesc('btb.id')
                ->first();
            $item_cat_id = explode(',', $data['btb_list']->mr_cat_id);
            $data['fab_item'] = false;
            $data['acc_item'] = false;

            foreach ($item_cat_id as $cat_id) {
                if ($cat_id == '1') {
                    $data['fab_item'] = true;
                } else {
                    $data['acc_item'] = true;
                }
            }
            $data['fab_uom'] = DB::table('uom')
                ->where('id', $data['import_master']->fab_uom_id)
                ->first();

            $data['acc_uom'] = DB::table('uom')
                ->where('id', $data['import_master']->acc_uom_id)
                ->first();

            $data['f_currency'] = DB::table('currencies')
                ->where('id', $data['import_master']->fab_currency_id)
                ->first();

            $data['acc_currency'] = DB::table('currencies')
                ->where('id', $data['import_master']->acc_currency_id)
                ->first();

            $data['portList'] = Port::select('port_name', 'id')
                ->where('id', $data['import_master']->port_id)
                ->first();

            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['uomList'] = DB::table('uom')->get();
            $data['currencyList'] = DB::table('currencies')->pluck('currency_name', 'id');
            $data['import_child_container'] = DB::table('mbmcomm.import_child_container')->select('name AS container_name', 'size AS container_size')->where('import_id', $id)->get()->toArray();
            // $data['vesselList']= Vessel::select('vessel_name', 'id')->get();
            $data['document_type'] = document_type();

            return view('commercial/import/import_data_update/consignment_view', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }

    public function valueWisePackage($vId)
    {
        $getPackages = ImportDataEntry::getPackageValueWise($vId);
        return view('commercial.xinnah.import.data_update.value_wise_package', compact('getPackages'));
    }

    public function ConsignmentSeasPortSearch(Request $request)
    {
        $input = $request->all();
        try {
            $getResult = ImportDataEntry::getConsignmentHighSeasSearchWise($input);

            return view('commercial.xinnah.import.data_update.search_result', compact('getResult'));
        } catch (\Exception $e) {
            return 'error';
        }
    }
    public function checkDataLoad(Request $request)
    {
        $data = $request->all();
        $consignmentSeaPort = ConsignmentSeaPort::checkExistsDB($data);
        $getDataEntry = ImportDataEntry::getIdWise($data['cm_imp_data_entry_id']);
        $getAgent = Agent::get();
        try {
            if ($data['page_type'] == 'seas') {
                $url = 'commercial.xinnah.import.data_update.consignment_sea_entry';
            } elseif ($data['page_type'] == 'port') {
                if ($consignmentSeaPort != null) {
                    $url = 'commercial.xinnah.import.data_update.consignment_port_entry';
                } else {
                    return '<h4 class="text-center">No Sea Data Found! <br> Please entry sea data</h4>';
                }
            } else {
                $url = 'commercial.xinnah.import.data_update.404';
            }
            return view($url, compact('data', 'consignmentSeaPort', 'getAgent', 'getDataEntry'));
        } catch (\Exception $e) {
            return 'error';
        }
    }

    public function saveData(Request $request)
    {



        $validator = Validator::make($request->all(), [
            // 'master_bL' => 'required',
            // 'vsl_berth' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        } else {
            $inp_val = ($request->fab_qty ?? 0) + ($request->acc_qty ?? 0);
            $master_info = DB::table('mbmcomm.import_master AS a')
                ->join('mbmcomm.btb_master as b', 'a.btb_master_id', 'b.id')
                ->where('a.id', $request->import_master_id)->select('b.total_amend_amount', 'a.btb_master_id')->first();

            $totalValue =  (float)$master_info->total_amend_amount ?? 0;

            $totalQtyValue =  (float)DB::table('mbmcomm.btb_child_pi as btb_pi')
                ->join('cm_pi_master as pi', 'btb_pi.cm_pi_master_id', 'pi.id')
                ->where('btb_pi.btb_master_id', $master_info->btb_master_id)
                ->select(
                    DB::raw('SUM(pi.total_pi_qty) as pi_qty')
                )
                ->first()->pi_qty ?? 0;

            $inp_pkg_value = (float)$request->pkg_value;

            if ($inp_val > $totalQtyValue) {
                $data['message'] = 'Quantity exced total Quantity! Total Qty = ' . $totalQtyValue;
                $data['type'] = 'error';
                return $data;
            }
            if ($inp_pkg_value > $totalValue) {
                $data['message'] = 'Consignment Value exced total Value! Total Value = ' . $totalValue;
                $data['type'] = 'error';
                return $data;
            }
        }

        DB::beginTransaction();
        try {
            $import_master_id = $request->import_master_id;
            DB::table('mbmcomm.import_master')->where('id', $import_master_id)->update([

                'fcl' => $request->fcl_lcl,
                'doc_type' => $request->doc_type,

                'transp_doc_no1' => $request->master_bL,
                'transp_doc_no2' => $request->house_bL,
                'weight' => $request->weight,
                'cubic_measurement' => $request->cbm,
                'vsl_berth' => $request->vsl_berth,
                'eta_ctg' => $request->eta_ctg,
                'document_dsp' => $request->document_dsp,
                // 'shipment_date' => $request->shipment_date,
                'priority' => $request->priority,
                'port_id' => $request->loading_port,
                'outer_vsl' => $request->outer_vsl,
                'orig_s_g' => $request->orig_s_g,
                'sg_date' => $request->sg_date,
                'bank_sub_date' => $request->bank_sub_date,
                'sg_no' => $request->sg_no,
                'fab_qty' => $request->fab_qty,
                'fab_uom_id' => $request->f_uom,
                'transp_doc_date' => $request->shipment_date,
                'acc_qty' => $request->acc_qty,
                'acc_uom_id' => $request->acc_uom,
                'pkg_value' => $request->pkg_value,
                'pkg_currency_id' => $request->pkg_currency_id,
                'vessel_id' => $request->mother_vessel,
                'vessel_id_1' => $request->feeder_vessel,
                'cnf_agent_child_id' => $request->cnf_agent_child_id ?? null,
                'epz_id' => $request->epz_id ?? null,
                'orig_doc_recv_date' => $request->orig_doc_recv_date ?? null,
                'doc_recv_date' => $request->doc_recv_date ?? null,
                'comments' => $request->comments ?? null,

            ]);

            $import_child_container_ids = DB::table('mbmcomm.import_child_container')->where('import_id', $import_master_id)->pluck('id');
            $new_import_child_container_ids = [];
            foreach ($request->container as $container) {
                if (isset($container['id'])) {
                    $new_import_child_container_ids[] = $container['id'];
                }
                DB::table('mbmcomm.import_child_container')->updateOrInsert(
                    ['id' => $container['id'] ?? null],
                    [
                        'import_id' => $import_master_id,
                        'name' => $container['container_name'] ?? null,
                        'size' => $container['container_size'] ?? null,
                    ]
                );
            }
            $removed_import_child_item_details_ids = array_diff($import_child_container_ids->toArray(), $new_import_child_container_ids);

            DB::table('mbmcomm.import_child_container')->whereIn('id', $removed_import_child_item_details_ids)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Consignment on High Seas Saved';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function list(Request $request)
    {
        $data = [];
        // $data  = DB::table('mbmcomm.import_master AS a')
        // ->select(
        //     'a.*',
        //     // DB::raw('(IFNULL(a.fab_value,0) + IFNULL(a.acc_value,0)) AS value' ),
        //     'b.lc_number',
        //     'c.cnt_name',
        //     'd.port_name',
        //     'e.shipping_mode_name',
        //     'f.short_name AS shipping_company_name',
        //     'g.file_no AS file',
        //     's.sup_name'
        // )
        // ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        // ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
        // ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        // ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        // ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        // ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        // ->leftJoin('cm_file as g', 'b.file_id', 'g.id')
        // ->orderByDesc('a.id')
        // ->get();

        return view('commercial/import/import_data_update/consignment_list', compact('data'));
    }

    public function listOfSeaData()
    {
        $data = ConsignmentSeaPort::getListOfSeas();
        return DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($data) {
                $action_buttons = "<div class=\"btn-group\">
            <a href=" . url('comm/import/import-data-update/consignment/seas/' . $data->id . '/edit') . " class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
            </a>
            <a onclick=\"deleteData($data->id)\" class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-trash bigger-120\"></i>
            </a> ";
                $action_buttons .= "</div>";

                return $action_buttons;
            })
            ->make(true);
    }

    public function listOfPortData()
    {
        $data = ConsignmentSeaPort::getListOfPort();
        return DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($data) {
                $action_buttons = "<div class=\"btn-group\">
            <a href=" . url('comm/import/import-data-update/consignment/port/' . $data->id . '/edit') . " class=\"btn btn-xs btn-success\" data-toggle=\"tooltip\" title=\"Edit\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
            </a>
            <a onclick=\"deleteData($data->id)\" class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" title=\"Delete\" style=\"height:25px; width:26px;\">
                <i class=\"ace-icon fa fa-trash bigger-120\"></i>
            </a> ";
                $action_buttons .= "</div>";

                return $action_buttons;
            })
            ->make(true);
    }

    public function edit($type, $id)
    {
        // dd($type, $id);exit;

        $consignmentSeaPort = ConsignmentSeaPort::findOrFail($id);
        $data['cm_imp_data_entry_id'] = $consignmentSeaPort->cm_imp_data_entry_id;
        $data['page_type'] = $type;
        $getDataEntry = ImportDataEntry::getIdWise($data['cm_imp_data_entry_id']);
        // dd($getDataEntry);
        //for showing the port name on blade screen
        $port_name = DB::table('cm_port')->where('id', $getDataEntry->cm_port_id)->value('port_name');
        $getDataEntry->port_name = $port_name;

        $getAgent = Agent::get();
        if ($type == 'seas') {
            return view('commercial.xinnah.import.data_update.edit_of_sea', compact('consignmentSeaPort', 'data', 'getAgent', 'getDataEntry'));
        } elseif ($type == 'port') {
            return view('commercial.xinnah.import.data_update.edit_of_port', compact('consignmentSeaPort', 'data', 'getAgent', 'getDataEntry'));
        }
    }
    public function portInfo($id)
    {
        try {
            $data = [];
            $data['epz_list'] = Epz::get();
            $data['import_master'] = DB::table('mbmcomm.import_master as a')
                ->leftJoin('mbmcomm.setup_shipping_mode as b', 'a.ship_mode_id', 'b.id')
                ->select('a.*', 'b.shipping_mode_name')
                ->where('a.id', $id)
                ->first();
            $data['btb_list'] = DB::table('mbmcomm.btb_master as btb')
                ->select('btb.*', DB::raw("CASE WHEN btb.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"), 's.sup_code', 'f.file_no', 'u.hr_unit_short_name', 'b.short_code as bank_short_name')
                ->leftJoin('mr_supplier as s', 'btb.mr_supplier_id', '=', 's.sup_id')
                ->leftJoin('pms.suppliers as mcons', 'btb.mr_supplier_id', '=', 'mcons.id')
                ->join('cm_file as f', 'btb.file_id', '=', 'f.id')
                ->leftJoin('hr_unit as u', 'f.hr_unit', '=', 'u.hr_unit_id')
                ->leftJoin('bank as b', 'btb.bank_id', '=', 'b.id')
                ->where('btb.id', $data['import_master']->btb_master_id)
                ->orderByDesc('btb.id')
                ->first();
            $data['cnf_agent'] = DB::table('mbmcomm.setup_cnf_agent_child as a')
                ->leftJoin('mbmcomm.setup_cnf_agent_master as b', 'a.agent_master_id', 'b.id')
                ->select('a.*', DB::raw("CONCAT(b.agent_name, '-',a.person_name) AS label"), 'b.agent_name')
                ->get();
            $item_cat_id = explode(',', $data['btb_list']->mr_cat_id);
            $data['fab_item'] = false;
            $data['acc_item'] = false;

            foreach ($item_cat_id as $cat_id) {
                if ($cat_id == '1') {
                    $data['fab_item'] = true;
                } else {
                    $data['acc_item'] = true;
                }
            }
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();

            $data['portList'] = Port::select('port_name', 'id')->get();
            $data['document_type'] = document_type();
            $systemPiExist = DB::table('mbmcomm.import_child')->where('import_id', $id)->exists();
            $manualPiExist = DB::table('mbmcomm.import_child_manual_pi')->where('import_id', $id)->exists();
            $data['pi_exist'] = false;
            if ($systemPiExist || $manualPiExist) {
                $data['pi_exist'] = true;
            }
            return view('commercial/import/import_data_update/consignment_on_port', compact('data'));
        } catch (\Exception $e) {
            $msg = $e->getMessage();
            return redirect()->back()->with('error', $msg);
        }
    }
    public function savePortData(Request $request)
    {



        $validator = Validator::make($request->all(), [
            // 'master_bL' => 'required',
            // 'vsl_berth' => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try {
            // $import_master_id = $request->import_master_id;
            if($request->delivery && empty($request->container_unstaff_date))
            {
                $data['type'] = 'error';
                $data['message'] = 'Container unstaff date is required';
                return $data;
            }
            $import_master = ImportMaster::with(['btb_master','import_container'])->find($request->import_master_id);
            $import_master->update([
                'doc_type' => $request->doc_type,
                'vsl_berth' => $request->vsl_berth,
                'eta_ctg' => $request->eta_ctg,
                'document_dsp' => $request->document_dsp,
                'transp_doc_date' => $request->doc_date,
                'sg_no' => $request->sg_no,
                'orig_s_g' => $request->orig_s_g,
                'sg_date' => $request->sg_date,
                'bank_sub_date' => $request->bank_sub_date,
                'container_unstaff_date' => $request->container_unstaff_date,
                'goods_unstaff_date' => $request->goods_unstaff_date,
                'noting' => $request->noting,
                'assessment' => $request->assessment,
                'examine' => $request->examine,
                'delivery' => $request->delivery,
                'packing_status' => $request->delivery ? 2 : null,
                'factory_arrival' => $request->factory_arrival,
                'vessel_id_1' => $request->feeder_vessel,
                'port_id' => $request->loading_port,
                'priority' => $request->priority,
                'epz_id' => $request->epz_id ?? null,
                'inv_no' => $request->inv_no,
                'transp_doc_no1' => $request->transp_doc_no1,
                'orig_doc_recv_date' => $request->orig_doc_recv_date,
                'cnf_agent_child_id' => $request->cnf_agent_child_id ?? null,
                'transp_doc_no2' => $request->house_bL ?? null,
                'comments' => $request->comments ?? null,
            ]);
            // if($import_master->delivery && $import_master->container_unstaff_date && $import_master->provision_status != 1)
            // {
            //    $provision_data =  $this->provision_journal($import_master);

            //    if($provision_data['status'] == 'error')
            //    {
            //         DB::rollback();
            //         $data['type'] = 'error';
            //         $data['message'] = 'Failed update data';
            //         return $data;
            //    }
            // }
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Consignment on Port Saved';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    private function provision_journal($import_master)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $provision_charges = ImportCfCharge::with('bill_type')->where([['type',in_array($import_master->ship_mode_id,[4,5]) ? 'External' : 'Internal'],['sm_id',$import_master->ship_mode_id ],['status',1]])->get();
            $unit_id = DB::table('cm_file')->where('id',$import_master->btb_master->file_id)->value('hr_unit');
            $cost_center = $this->financeService->cost_center_by_unit_dept($unit_id,auth()->user()->employee['as_department_id']);
            $counter = 0;
            $provision_data = [];
            foreach ($provision_charges as $provision) {

                $json_data = $provision->json_data;
                $exchangeRateId = '';
                if($provision->ibct_id == 35)
                {
                    $lc_data = collect($json_data)->where('type','LC/TT')->first();
                    if($import_master->ship_mode_id == 1 && $provision->sm_id == 1)
                    {
                        $total_amount = 0;
                        $tolerance_date = date('Y-m-d',strtotime($import_master->container_unstaff_date.' +'.((int) (collect($lc_data['days'])->first()['start_day'] - 1)).' days'));
                        if($import_master->delivery >= $tolerance_date)
                        {
                            $exchange_rate = collect($lc_data['days'])->first()['currency'] == 'BDT' ?
                            $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate(collect($lc_data['days'])->first()['currency']);
                            $exchangeRateId = $exchange_rate->id;
                            $start_date = $tolerance_date;
                            foreach ($lc_data['days'] as $days) {
                                $end_date = $days['end_day'] == "∞" ? "∞" : date('Y-m-d',strtotime($start_date.' +'.(count(range($days['start_day'], $days['end_day'])) - 1).' days'));
                                $per_days_cost = 0;
                                if($import_master->pkg_uom_id == $days['uom'])
                                {
                                    $per_days_cost = ceil($import_master->package/$days['weight']) * (collect($lc_data['days'])->first()['currency'] == 'BDT' ? $days['amount'] : $days['amount'] * $exchange_rate->buying_rate);
                                }
                                if($per_days_cost > 0)
                                {
                                    if($end_date == "∞")
                                    {
                                        $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($start_date));
                                        $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                        break;
                                    }else{
                                        if($start_date <= $import_master->delivery && $import_master->delivery <= $end_date)
                                        {

                                            $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($start_date));
                                            $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                            break;
                                        }else{
                                            $total_days = Carbon::parse(date('Y-m-d',strtotime($end_date.' +1 days')))->diffInDays(Carbon::parse($start_date));
                                            $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                            $start_date = date('Y-m-d',strtotime($end_date.' +1 days'));
                                        }
                                    }

                                }

                            }
                        }
                    }elseif ($import_master->ship_mode_id == 2 && $provision->sm_id == 2) {
                        $total_amount = 0;

                        $containers = $import_master->import_container;

                        if(count($containers) > 0)
                        {
                            $container_groups = collect($containers)->groupBy('size')->map(function($q){
                                return collect($q)->count();
                            })->all();

                            if($import_master->fcl == 1)
                            {
                                $port_fcl_data = collect($lc_data['containers'])->where('container_type','FCL')->where('ps_type','Port')->first();

                                $port_tolerance_date = date('Y-m-d',strtotime($import_master->container_unstaff_date.' +'.((int) (collect($port_fcl_data['sizes'])->first()['start_day'] - 1)).' days'));

                                if($import_master->delivery >= $port_tolerance_date)
                                {
                                    $port_start_date = $port_tolerance_date;
                                    $exchange_rate = collect($port_fcl_data['sizes'])->first()['currency'] == 'BDT' ?
                                    $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate(collect($port_fcl_data['sizes'])->first()['currency']);
                                    $exchangeRateId = $exchange_rate->id;
                                    $port_fcl_data_size_groups = collect($port_fcl_data['sizes'])->groupBy('size');

                                    foreach ($port_fcl_data_size_groups as $key => $days) {
                                        $total_container = isset($container_groups[$key]) ? $container_groups[$key] : 0;
                                        if($total_container > 0)
                                        {
                                            foreach ($days as $day) {
                                                $end_date = $day['end_day'] == "∞" ? "∞" : date('Y-m-d',strtotime($port_start_date.' +'.(count(range($day['start_day'], $day['end_day'])) - 1).' days'));
                                                $per_days_cost =  $total_container * ($day['currency'] == 'BDT' ? $day['amount'] : $day['amount'] * $exchange_rate->buying_rate);

                                                if($per_days_cost > 0)
                                                {
                                                    if($end_date == "∞")
                                                    {
                                                        $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($port_start_date));
                                                        $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                        break;
                                                    }else{
                                                        if($port_start_date <= $import_master->delivery && $import_master->delivery <= $end_date)
                                                        {
                                                            $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($port_start_date));
                                                            $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                            break;
                                                        }else{
                                                            $total_days = Carbon::parse(date('Y-m-d',strtotime($end_date.' +1 days')))->diffInDays(Carbon::parse($port_start_date));
                                                            $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                            $port_start_date = date('Y-m-d',strtotime($end_date.' +1 days'));
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }

                                }

                                $shipping_fcl_data = collect($lc_data['containers'])->where('container_type','FCL')->where('ps_type','Shipping Line')->first();
                                $shipping_tolerance_date = date('Y-m-d',strtotime($import_master->container_unstaff_date.' +'.((int) (collect($shipping_fcl_data['sizes'])->first()['start_day'] - 1)).' days'));
                                if($import_master->delivery >= $shipping_tolerance_date)
                                {
                                    $shipping_start_date = $shipping_tolerance_date;
                                    $exchange_rate = collect($shipping_fcl_data['sizes'])->first()['currency'] == 'BDT' ?
                                    $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate(collect($shipping_fcl_data['sizes'])->first()['currency']);
                                    $exchangeRateId = $exchange_rate->id;
                                    $shipping_fcl_data_size_groups = collect($shipping_fcl_data['sizes'])->groupBy('size');
                                    foreach ($shipping_fcl_data_size_groups as $key => $days) {
                                        $total_container = isset($container_groups[$key]) ? $container_groups[$key] : 0;
                                        if($total_container > 0)
                                        {
                                            foreach ($days as $day) {
                                                $end_date = $day['end_day'] == "∞" ? "∞" : date('Y-m-d',strtotime($shipping_start_date.' +'.(count(range($day['start_day'], $day['end_day'])) - 1).' days'));
                                                $per_days_cost =  $total_container * ($day['currency'] == 'BDT' ? $day['amount'] : $day['amount'] * $exchange_rate->buying_rate);

                                                if($per_days_cost > 0)
                                                {
                                                    if($end_date == "∞")
                                                    {
                                                        $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($shipping_start_date));
                                                        $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                        break;
                                                    }else{
                                                        if($shipping_start_date <= $import_master->delivery && $import_master->delivery <= $end_date)
                                                        {
                                                            $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($shipping_start_date));
                                                            $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                            break;
                                                        }else{
                                                            $total_days = Carbon::parse(date('Y-m-d',strtotime($end_date.' +1 days')))->diffInDays(Carbon::parse($shipping_start_date));
                                                            $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                            $shipping_start_date = date('Y-m-d',strtotime($end_date.' +1 days'));
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                            }else{
                                $port_lcl_data = collect($lc_data['containers'])->where('container_type','LCL')->where('ps_type','Port')->first();

                                $tolerance_date = date('Y-m-d',strtotime($import_master->container_unstaff_date.' +'.((int) (collect($port_lcl_data['sizes'])->first()['start_day'] - 1)).' days'));

                                if($import_master->delivery >= $tolerance_date)
                                {
                                    $start_date = $tolerance_date;
                                    $exchange_rate = collect($port_lcl_data['sizes'])->first()['currency'] == 'BDT' ?
                                    $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate(collect($port_lcl_data['sizes'])->first()['currency']);
                                    $exchangeRateId = $exchange_rate->id;
                                    $port_lcl_data_size_groups = collect($port_lcl_data['sizes'])->groupBy('size')->first();
                                    $weight_in_ton = number_format($import_master->weight/1000,2,'.','');

                                    foreach ($port_lcl_data_size_groups as $key => $day) {

                                        $end_date = $day['end_day'] == "∞" ? "∞" : date('Y-m-d',strtotime($start_date.' +'.(count(range($day['start_day'], $day['end_day'])) - 1).' days'));
                                        $weight = ceil($weight_in_ton/$day['weight']);
                                        $per_days_cost =  $weight * ($day['currency'] == 'BDT' ? $day['amount'] : $day['amount'] * $exchange_rate->buying_rate);

                                        if($per_days_cost > 0)
                                        {
                                            if($end_date == "∞")
                                            {
                                                $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($start_date));
                                                $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                break;
                                            }else{
                                                if($start_date <= $import_master->delivery && $import_master->delivery <= $end_date)
                                                {
                                                    $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($start_date));
                                                    $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                    break;
                                                }else{
                                                    $total_days = Carbon::parse(date('Y-m-d',strtotime($end_date.' +1 days')))->diffInDays(Carbon::parse($start_date));
                                                    $total_amount += number_format($total_days * $per_days_cost,2,'.','');
                                                    $start_date = date('Y-m-d',strtotime($end_date.' +1 days'));
                                                }
                                            }
                                        }


                                    }
                                }
                            }
                        }

                    }
                }else{
                    if($provision->payment_type == 1)
                    {
                        $lc_data = collect($json_data)->where('type','LC/TT')->first();
                        $exchange_rate = $lc_data['currency'] == 'BDT' ?
                        $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate($lc_data['currency']);
                        $exchangeRateId = $exchange_rate->id;
                        $total_amount = $lc_data['currency'] == 'BDT' ? $lc_data['amount'] : number_format($lc_data['amount'] * $exchange_rate->buying_rate,2,'.','');
                    }elseif ($provision->payment_type == 2 && $import_master->ship_mode_id == 2) {
                        $total_amount = 0;
                        if($provision->ibct_id == 33)
                        {
                            $lc_data = collect($json_data)->where('type','LC/TT')->first();
                            $fcl_data = collect($lc_data['containers'])->where('container_type','FCL')->first();
                            $lcl_data = collect($lc_data['containers'])->where('container_type','LCL')->first();
                            $containers = $import_master->import_container;
                            if(count($containers) > 0)
                            {
                                $container_groups = collect($containers)->groupBy('size')->map(function($q){
                                    return collect($q)->count();
                                })->all();

                                if($import_master->fcl == 1)
                                {
                                    foreach ($fcl_data['sizes'] as $key => $size) {
                                        $exchange_rate = $size['currency'] == 'BDT' ?
                                        $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate($size['currency']);
                                        $exchangeRateId = $exchange_rate->id;
                                        $amount = $size['currency'] == 'BDT' ? $size['amount'] : number_format($size['amount'] * $exchange_rate->buying_rate,2,'.','');
                                        if(isset($container_groups[$size['size']]))
                                        {
                                            $total_amount += number_format($container_groups[$size['size']] * $amount,2,'.','');
                                        }
                                    }
                                }else{//LCL
                                    $exchange_rate = $lcl_data['sizes'][0]['currency'] == 'BDT' ?
                                    $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate($lcl_data['sizes'][0]['currency']);
                                    $exchangeRateId = $exchange_rate->id;
                                    $amount = $lcl_data['sizes'][0]['currency'] == 'BDT' ? $lcl_data['sizes'][0]['amount'] : number_format($lcl_data['sizes'][0]['amount'] * $exchange_rate->buying_rate,2,'.','');
                                    $weight_in_ton = number_format($import_master->weight/1000,2,'.','');
                                    $weight = ceil($weight_in_ton/$lcl_data['sizes'][0]['weight']);
                                    $total_amount += number_format(($weight * $amount),2,'.','');
                                }
                            }
                        }
                    }elseif($provision->payment_type == 4 && in_array($import_master->ship_mode_id,[4,5]) && $provision->ibct_id == 61){
                        $lc_data = collect($json_data)->where('type','LC/TT')->first();
                        $exchange_rate = $this->financeService->current_exchange_rate('USD');
                        $exchangeRateId = $exchange_rate->id;
                        $total_amount = number_format(($import_master->pkg_value * $exchange_rate->buying_rate) * ($lc_data['amount']/100),2,'.','');
                    }else{
                        $lc_data = collect($json_data)->where('type','LC/TT')->first();
                        $weight_in_ton = number_format($import_master->weight/1000,2,'.','');
                        $weight = ceil($weight_in_ton/$lc_data['days'][0]['weight']);
                        $exchange_rate = collect($lc_data['days'])->first()['currency'] == 'BDT' ?
                        $this->financeService->current_exchange_rate('USD') : $this->financeService->current_exchange_rate(collect($lc_data['days'])->first()['currency']);
                        $exchangeRateId = $exchange_rate->id;
                        $per_days_cost =  $weight * ($lc_data['days'][0]['currency'] == 'BDT' ? $lc_data['days'][0]['amount'] : $lc_data['days'][0]['amount'] * $exchange_rate->buying_rate);
                        $total_days = Carbon::parse(date('Y-m-d',strtotime($import_master->delivery.' +1 days')))->diffInDays(Carbon::parse($import_master->container_unstaff_date));
                        $total_amount = number_format($total_days * $per_days_cost,2,'.','');
                    }
                }
                if($total_amount > 0)
                {
                    $total_amount = number_format($total_amount,2,'.','');
                    $default_coa = accountDefaultSettings();
                    if($default_coa['pro_lc_cha_acc_id'] && $provision->bill_type->coa_id)
                    {
                        $json_data = (object)[
                            'source_point' => "GIT ".$provision->bill_type->type_name,
                            'show_json_data' => 1,
                            'details' => [
                                ['key'=> 'SOURCE','value'=> $provision->bill_type->type_name],
                                ['key'=> 'B/L NO.','value'=> $import_master->transp_doc_no1],
                                ['key'=> 'L/C NO.','value'=> $import_master->btb_master->lc_number],
                                ['key'=> 'AMOUNT','value'=> $total_amount],
                                ['key'=> 'GIT','value'=> 'YES'],
                            ],
                            'subject_id' => $import_master->id,
                            'subject_type' => 'git_'.str_replace(' ','_',str_replace('&','n',strtolower($provision->bill_type->type_name))),
                            'unit_id' => $unit_id
                        ];

                        $item_data = [];
                        array_push($item_data, [
                            'cost_centre_id' =>  $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $provision->bill_type->coa_id,
                            'debit' => $total_amount,
                            'credit' => 0,
                            'narration' => "GIT :: [B/L NO.: $import_master->transp_doc_no1] ".$provision->bill_type->type_name,
                            'type' => 'git',
                            'source' => $import_master->id,
                        ]);
                        array_push($item_data, [
                            'cost_centre_id' =>  $cost_center ? $cost_center->id : null,
                            'chart_of_account_id' => $default_coa['pro_lc_cha_acc_id'],
                            'debit' => 0,
                            'credit' => $total_amount,
                            'narration' => "GIT :: [B/L NO.: $import_master->transp_doc_no1] ".$provision->bill_type->type_name,
                            'type' => 'git',
                            'source' => $import_master->id
                        ]);

                        $journal = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($import_master->delivery)), 1, '', 'GIT', $item_data, $exchangeRateId, 0, 0, 0, ( $cost_center ? $cost_center->id : 0), $json_data);
                        if($journal['success'] == true)
                        {
                            $counter++;
                            $provision_data[] = [
                                'ibct_id' => $provision->ibct_id,
                                'name'    => $provision->bill_type->type_name,
                                'coa_id'    => $provision->bill_type->coa_id,
                                'amount'  => $total_amount
                            ];
                        }else{
                            DB::rollback();
                            $data['message'] = 'Failed!';
                            return $data;
                        }
                    }

                }
            }
            if($counter > 0)
            {
                $data['status'] = 'success';
                ImportMaster::find($import_master->id)->update(['provision_status'=>1,'provision_data'=>json_encode($provision_data)]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return $data;
    }

    public function actionWiseDelete(Request $request)
    {
        $input = $request->all();
        try {
            $getData = ConsignmentSeaPort::findOrFail($input['id']);
            $getData->delete();
            $msg = 'Successfull consignment sea port deleted data';
            $this->logFileWrite($msg, $input['id']);
            return redirect()->back()->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something wrong, please try again');
        }
    }

    public function dataTable(Request $request)
    {
        $query =  DB::table('mbmcomm.import_master AS a')
        ->select(
            'a.*',
            'b.lc_number',
            'c.cnt_name',
            'd.port_name',
            'e.shipping_mode_name',
            'f.short_name AS shipping_company_name',
            'g.file_no AS file',
            DB::raw("CASE WHEN b.btb_type = '7' THEN mcons.name ELSE s.sup_name END AS sup_name"),
        )
        ->join('mbmcomm.btb_master AS b', 'a.btb_master_id', 'b.id')
        ->leftJoin('mr_supplier as s', 'b.mr_supplier_id', '=', 's.sup_id')
        ->leftJoin('pms.suppliers as mcons', 'b.mr_supplier_id', '=', 'mcons.id')
        ->leftJoin('mr_country AS c', 'a.country_id', 'c.cnt_id')
        ->leftJoin('mr_port AS d', 'a.port_id', 'd.id')
        ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
        ->leftJoin('mbmcomm.setup_shipping_company_name AS f', 'a.ship_company_id', 'f.id')
        ->leftJoin('cm_file as g', 'b.file_id', 'g.id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('g.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.lc_number', 'like', "%{$request->search}%")
                ->orWhere('a.pkg_value', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                ->orWhere('a.fab_qty', 'like', "%{$request->search}%")
                ->orWhere('a.acc_qty', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                ->orWhere('a.transp_doc_no1', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('a.id');
        })
        ->get();

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $query = $query->paginate($per_page);


        return new QueryBuilderBaseDataTableCollection($query);
    }

}
