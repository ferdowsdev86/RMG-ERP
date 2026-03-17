<?php

namespace App\Http\Controllers\Commercial\Import\Foc;

use Illuminate\Http\Request;
use App\Models\Merch\Country;
use App\Models\Commercial\Port;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportFoc;
use Illuminate\Support\Facades\File;
use App\Models\Commercial\ImportFocChild;
use App\Models\Commercial\ImportFocBooking;
use App\Http\Requests\Commercial\FocFormRequest;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\ImportMaster;
use App\Models\Commercial\Setup\ShippingCompany;


class FocController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response|\Illuminate\View\View|\Illuminate\Contracts\View\Factory
     */
    public function index()
    {

        $data['foc_list'] = DB::table('mbmcomm.import_foc AS a')
            ->select(
                'a.*',
                'c.currency_name',
                'f.file_no',
                'h.hr_unit_short_name',
                'sc.lc_contract_no',
                'e.shipping_mode_name',
                'foc.foc_no'
                // , 'c.mcat_name as item_name'
            )
            ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
            ->leftJoin('cm_sales_contract as sc', 'a.sales_contract_id', '=', 'sc.id')
            ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
            ->leftJoin('mr_supplier as s', 'a.supplier_sup_id', '=', 's.sup_id')
            // ->leftJoin('mr_material_category AS c', 'a.item_id', 'c.mcat_id')
            ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
            ->leftJoin('mr_foc AS foc', 'a.mr_foc_id', 'foc.id')
            ->leftJoin('currencies as c', 'c.id', 'a.currency_id')
            ->orderByDesc('a.id')
            ->get();
        // $data['items'] = DB::table('mr_material_category')->select('mcat_id as id', 'mcat_name as item_name')->get();
        $data['items'] = [1 => ['id' => '1', 'item_name' => 'Fabric'], 2 => ['id' => '2', 'item_name' => 'Accessories'], 3 => ['id' => '3', 'item_name' => 'Fabric & Accessories']];
        $data['units'] = DB::table('hr_unit')->select('hr_unit_id as id', 'hr_unit_short_name as unit_name')->get();
        $data['suppliers'] = DB::table('mr_supplier')->select('sup_id', 'sup_name')->where('status', 1)->orderBy('sup_name', 'asc')->get();
        $data['currencies'] = DB::table('currencies')->select('id', 'currency_name')->get();
        $data['shipping_modes'] = DB::table("mbmcomm.setup_shipping_mode")->select('id', 'shipping_mode_name')->get();
        $data['uoms'] = DB::table("uom")->select('id', 'measurement_short_name as uom_name')->get();
        $data['current_date'] = date('Y-m-d');
        $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
        $data['countryList'] = Country::select('cnt_name', 'cnt_id')->get();
        $data['portList'] = [];
        $data['shipping_company'] = ShippingCompany::get();
        // Port::with('country')->get();
        // collect($data['portList'])->map(function ($q) {
        //     $q->port_name = $q->port_name . '-' . $q->country->cnt_name;
        //     return $q;
        // });

        $data['files'] = DB::table('cm_file')
            ->select('id', 'file_no',)
            ->where('status', 1)
            ->whereNull('close_date')
            ->orderBy('file_no', 'asc')
            ->get();

        $data['editId'] = request()->get('editId') ?? 0;
        $data['epzs'] = DB::table('mbmcomm.cm_epz')->select('id','name')->get();
        $data['cnf_agents'] = DB::table('mbmcomm.setup_cnf_agent_master')->select('id','agent_name as name')->get();
        return view('commercial/import/foc/index', compact('data'));
    }

    public function CountryWisePortData(Request $request)
    {
        try {
            $portList = Port::with('country')->where('cnt_id', $request->cnt_id)->get();
            collect($portList)->map(function ($q) {
                $q->port_name = $q->port_name . '-' . $q->country->cnt_name;
                return $q;
            });
            // $portList = DB::table('mr_port')->where('cnt_id', $request->cnt_id)->select('port_name', 'id')->get();
            // $data['port_list'] = DB::table('mr_port')->where('cnt_id', $request->cnt_id)->select('port_name', 'id')->first();

            $data['value'] = $portList;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function file_list(string $search_text)
    {
        $files = DB::table('cm_file as f')
            ->select('f.id', 'f.file_no', 'f.hr_unit as unit_id', 'u.hr_unit_short_name as unit_name')
            ->leftJoin('hr_unit as u', 'f.hr_unit', 'u.hr_unit_id')
            ->where('f.file_no', "LIKE", "%{$search_text}%")
            ->where('status', 1)
            ->whereNull('f.close_date')
            ->orderBy('f.file_no', 'asc')
            ->get();

        // DB::table('cm_file')
        // ->where('file_no',"LIKE","%{$search_text}%")
        // ->where('status',1)
        // ->select('id','file_no')
        // ->orderBy('file_no','asc')
        // ->get();

        return response()->json($files);
    }
    public function booking_list(string $search_text)
    {
        $booking = DB::table('mr_booking_masters')
            ->select('id', 'mr_booking_id')
            ->where('mr_booking_id', "LIKE", "%{$search_text}%")
            ->where('tracking_status', 1)
            ->orderBy('mr_booking_id', 'asc')
            ->get();
        return response()->json($booking);
    }
    public function get_foc_items(string $search_text)
    {
        $foc = DB::table('mr_foc')
            ->select('id', 'foc_no')
            ->where('foc_no', "LIKE", "%{$search_text}%")
            ->orderBy('id', 'asc')
            ->get();
        return response()->json($foc);
    }
    public function edit_file_wise_sales_contract_list(int $foc_id)
    {
        // $data = json_decode($this->file_wise_sales_contract_list($booking_id)->getContent());
        // $salseContractId = collect($data->sc_list)->first()->id ?? null;
        $import_foc_data = DB::table('mbmcomm.import_foc')->where('id', $foc_id)->first();

        $booking_id = $import_foc_data->booking_id;
        $booking_data = $this->get_booking_list($booking_id) ?? null;
        $booking_list = $booking_data['value'] ?? null;
        $contract_ids = explode(',', $import_foc_data->sales_contract_id);
        $file_ids = explode(',', $import_foc_data->file_id);
        $sales_contract_wise_file = DB::table('cm_sales_contract as a')
            ->leftJoin('bank as bnk', 'a.lc_open_bank_id', '=', 'bnk.id')
            ->whereIn('a.id', $contract_ids)
            ->select('a.id as sales_contract_id',  'a.lc_contract_no as contract_no', 'bnk.bank_name')
            ->distinct()
            ->get();
        $data["sales_contract_wise_file"] = [];
        foreach ($contract_ids as $c_key => $c_id) {
            $data["sales_contract_wise_file"][] = [
                'sales_contract_id' => $c_id,
                'file_id' => $file_ids[$c_key] ?? null,
                'contract_no' => $sales_contract_wise_file->where('sales_contract_id', $c_id)->first()->contract_no ?? null,
                'bank_name' => $sales_contract_wise_file->where('sales_contract_id', $c_id)->first()->bank_name ?? null,
            ];
        }
        $import_foc_booking = DB::table('mbmcomm.import_foc_booking')->where('import_foc_id', $foc_id)->get();
        $import_foc_booking_details = DB::table('mbmcomm.import_foc_booking_details')->where('import_foc_id', $foc_id)->get();
        $import_foc_booking_size_details = DB::table('mbmcomm.import_foc_booking_size_details')->where('import_foc_id', $foc_id)->get();

        collect($booking_list)->map(function ($q) use ($import_foc_booking, $import_foc_booking_details, $import_foc_booking_size_details) {
            $imp_booking = $import_foc_booking->where('mr_booking_id', $q->id)->first();
            $q->import_foc_booking_id = null;
            if ($imp_booking) {
                $q->checked = true;
                $q->import_foc_booking_id = $imp_booking->id;
                $q->import_qty = $imp_booking->import_qty;
            }

            if (isset($q->fab_detail)) {
                $q->fab_detail = collect($q->fab_detail)->map(function ($r) use ($import_foc_booking_details) {
                    $imp_booking_details = $import_foc_booking_details->where('mr_booking_details_id', $r->id)->first();
                    $r->import_foc_booking_details_id = null;
                    if ($imp_booking_details) {
                        $r->checked = true;
                        $r->import_foc_booking_details_id = $imp_booking_details->id;
                        $r->import_qty = $imp_booking_details->import_qty;
                    }
                    return $r;
                });
            }


            if (isset($q->zip_detail)) {
                $q->zip_detail = collect($q->zip_detail)->map(function ($z) use ($import_foc_booking_size_details) {
                    $imp_booking_size_details = $import_foc_booking_size_details->where('mr_booking_size_details_id', $z->id)->first();
                    $z->import_foc_booking_size_details_id = null;
                    if ($imp_booking_size_details) {
                        $z->checked = true;
                        $z->import_foc_booking_size_details_id = $imp_booking_size_details->id;
                        $z->import_qty = $imp_booking_size_details->import_qty;
                    }
                    return $z;
                });
            }
            return $q;
        });
        $data['port_list'] = [];
        if (isset($import_foc_data->country)) {
            $data['port_list'] = Port::with('country')->where('cnt_id', $import_foc_data->country)->get();
            collect($data['port_list'])->map(function ($q) {
                $q->port_name = $q->port_name . '-' . $q->country->cnt_name;
                return $q;
            });
        }
        $data["container"] = DB::table('mbmcomm.import_foc_container')->where('import_foc_id', $foc_id)->select('id', 'name as container_name', 'size as container_size')->get();
        $data['files'] = DB::table('cm_file')
            ->select('id', 'file_no',)
            ->whereIn('id', $file_ids)
            ->orderBy('file_no', 'asc')
            ->get();
        $data['type'] = 'success';
        $data['booking_list'] = $booking_list;
        $data['booking'] = DB::table('mr_booking_masters')
            ->select('id', 'mr_booking_id')
            ->where('id', $booking_id)
            ->get();

        $item = item_by_id();
        $uom = uom_by_id();
        $article = article_by_id();
        $color = material_color_by_id();
        $foc_data = DB::table('mr_foc_item as a')->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')->leftJoin('mr_foc as mf', 'a.mr_foc_id', 'mf.id')->select('a.*', 'b.stl_no', 'mf.foc_type')->orderBy('a.style_id', 'ASC')->where('a.mr_foc_id', $import_foc_data->mr_foc_id)->get();
        $com_foc_data = DB::table('mbmcomm.import_foc_item')->where('import_foc_id', $foc_id)->get();
        collect($foc_data)->map(function ($q) use ($com_foc_data, $item, $uom, $article, $color) {
            $com_foc = $com_foc_data->where('mr_foc_item_id', $q->id)->first();
            $q->item_name = $item[$q->item_id]->item_name ?? null;
            $q->uom_name = $uom[$q->uom_id]->measurement_short_name ?? null;
            $q->article_name = $article[$q->article_id]->art_name ?? null;
            $q->color_name = $color[$q->color_id]->clr_name ?? null;
            if ($com_foc) {
                $q->check = true;
                $q->import_foc_item_id = $com_foc->id;
            } else {
                $q->check = false;
                $q->import_foc_item_id = null;
            }
            return $q;
        });
        $data['foc_data'] = $foc_data;
        $data['foc_items'] = DB::table('mr_foc')
            ->select('id', 'foc_no')
            ->where('id', $import_foc_data->mr_foc_id)
            ->orderBy('id', 'asc')
            ->get();

        return response()->json($data);
    }
    public function view(int $foc_id){
        $import_foc_data = DB::table('mbmcomm.import_foc')->where('id', $foc_id)->first();

        $data['import_foc'] = DB::table('mbmcomm.import_foc as fc')
            ->leftJoin('cm_file AS f', 'fc.file_id', 'f.id')
            ->leftJoin('cm_sales_contract AS sc', 'fc.sales_contract_id', 'sc.id')
            ->leftJoin('bank AS b', 'sc.lc_open_bank_id', 'b.id')
            ->leftJoin('hr_unit AS u', 'fc.unit_id', 'u.hr_unit_id')
            ->leftJoin('mr_supplier AS s', 'fc.supplier_sup_id', 's.sup_id')
            ->leftJoin('currencies AS c', 'fc.currency_id', 'c.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'fc.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as ssc', 'fc.ship_co_id', 'ssc.id')
            ->join('mr_material_category as i', 'fc.item_id', '=', 'i.mcat_id')
            ->leftJoin('mbmcomm.setup_vessel_name as fvn','fc.feeder_vessel','fvn.id')
            ->leftJoin('mbmcomm.setup_vessel_name as mvn','fc.mother_vessel','mvn.id')
            ->select(
                'f.file_no',
                'fc.file_id',
                'fc.invoice_no',
                'fc.container_unstuff_date',
                'fc.eta_ctg',
                'fc.freight',
                'fc.feeder_voyage_no',
                DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),
                'fc.value',
                'fc.cbm',
                'u.hr_unit_name',
                'u.hr_unit_logo',
                'u.hr_unit_address',
                'u.hr_unit_telephone',
                's.sup_name',
                'c.currency_name',
                'c.currency_symbol',
                'ssm.shipping_mode_name as ship_mode',
                'i.mcat_id as mcat_id',
                'fc.challan_no',
                'fc.bl_no',
                'fc.hbl_no',
                'fc.weight',
                'fc.value',
                'fc.quantity',
                'fc.package',
                'fc.doc_type',
                'fc.booking_id',
                'sc.lc_contract_no',
                'fc.mother_voyage_no',
                'ssc.short_name as ship_co',
                'fvn.vessel_name as feeder_vessel_name',
                'mvn.vessel_name as mother_vessel_name',
                DB::raw('DATE_FORMAT(sc.contract_issue_date,"%d-%m-%Y") as contract_issue_date'),
                DB::raw('DATE_FORMAT(fc.invoice_date,"%d-%m-%Y") as invoice_date'),
                DB::raw('DATE_FORMAT(fc.bl_date,"%d-%m-%Y") as bl_date'),
                DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),
                DB::raw('DATE_FORMAT(fc.doc_dispatch_date,"%d-%m-%Y") as doc_dispatch_date'),
                DB::raw('DATE_FORMAT(fc.berth_date,"%d-%m-%Y") as berth_date'),
                DB::raw('DATE_FORMAT(fc.examine_date,"%d-%m-%Y") as examine_date'),
                DB::raw('DATE_FORMAT(fc.delivery_date,"%d-%m-%Y") as delivery_date'),
                DB::raw('DATE_FORMAT(fc.noting_date,"%d-%m-%Y") as noting_date'),
                DB::raw('DATE_FORMAT(fc.assesment_date,"%d-%m-%Y") as assesment_date'),
                DB::raw('DATE_FORMAT(fc.fac_arrive_date,"%d-%m-%Y") as fac_arrive_date'),
            )
            ->where('fc.id', $foc_id)
            ->first();

        $booking_id = $import_foc_data->booking_id;
        $booking_data = $this->get_booking_list($booking_id) ?? null;
        $booking_list = $booking_data['value'] ?? null;
        $contract_ids = explode(',', $import_foc_data->sales_contract_id);
        $file_ids = explode(',', $import_foc_data->file_id);
        $sales_contract_wise_file = DB::table('cm_sales_contract as a')
            ->leftJoin('bank as bnk', 'a.lc_open_bank_id', '=', 'bnk.id')
            ->whereIn('a.id', $contract_ids)
            ->select('a.id as sales_contract_id',  'a.lc_contract_no as contract_no', 'bnk.short_code')
            ->distinct()
            ->get();
        $data["sales_contract_wise_file"] = [];
        foreach ($contract_ids as $c_key => $c_id) {
            $data["sales_contract_wise_file"][] = [
                'sales_contract_id' => $c_id,
                'file_id' => $file_ids[$c_key] ?? null,
                'contract_no' => $sales_contract_wise_file->where('sales_contract_id', $c_id)->first()->contract_no ?? null,
                'short_code' => $sales_contract_wise_file->where('sales_contract_id', $c_id)->first()->short_code ?? null,
            ];
        }
        $import_foc_booking = DB::table('mbmcomm.import_foc_booking')->where('import_foc_id', $foc_id)->get();
        $import_foc_booking_details = DB::table('mbmcomm.import_foc_booking_details')->where('import_foc_id', $foc_id)->get();
        $import_foc_booking_size_details = DB::table('mbmcomm.import_foc_booking_size_details')->where('import_foc_id', $foc_id)->get();

        collect($booking_list)->map(function ($q) use ($import_foc_booking, $import_foc_booking_details, $import_foc_booking_size_details) {
            $imp_booking = $import_foc_booking->where('mr_booking_id', $q->id)->first();
            $q->import_foc_booking_id = null;
            if ($imp_booking) {
                $q->checked = true;
                $q->import_foc_booking_id = $imp_booking->id;
                $q->import_qty = $imp_booking->import_qty;
            }

            if (isset($q->fab_detail)) {
                $q->fab_detail = collect($q->fab_detail)->map(function ($r) use ($import_foc_booking_details) {
                    $imp_booking_details = $import_foc_booking_details->where('mr_booking_details_id', $r->id)->first();
                    $r->import_foc_booking_details_id = null;
                    if ($imp_booking_details) {
                        $r->checked = true;
                        $r->import_foc_booking_details_id = $imp_booking_details->id;
                        $r->import_qty = $imp_booking_details->import_qty;
                    }
                    return $r;
                });
            }


            if (isset($q->zip_detail)) {
                $q->zip_detail = collect($q->zip_detail)->map(function ($z) use ($import_foc_booking_size_details) {
                    $imp_booking_size_details = $import_foc_booking_size_details->where('mr_booking_size_details_id', $z->id)->first();
                    $z->import_foc_booking_size_details_id = null;
                    if ($imp_booking_size_details) {
                        $z->checked = true;
                        $z->import_foc_booking_size_details_id = $imp_booking_size_details->id;
                        $z->import_qty = $imp_booking_size_details->import_qty;
                    }
                    return $z;
                });
            }
            return $q;
        });
        $data['port_list'] = [];
        if (isset($import_foc_data->country)) {
            $data['port_list'] = Port::with('country')->where('cnt_id', $import_foc_data->country)->get();
            collect($data['port_list'])->map(function ($q) {
                $q->port_name = $q->port_name . '-' . $q->country->cnt_name;
                return $q;
            });
        }
        $data["container"] = DB::table('mbmcomm.import_foc_container')->where('import_foc_id', $foc_id)->select('id', 'name as container_name', 'size as container_size')->get();
        $data['files'] = DB::table('cm_file')
            ->select('id', 'file_no',)
            ->whereIn('id', $file_ids)
            ->orderBy('file_no', 'asc')
            ->get();
        $data['type'] = 'success';
        $data['booking_list'] = $booking_list;
        $data['booking'] = DB::table('mr_booking_masters')
            ->select('id', 'mr_booking_id')
            ->where('id', $booking_id)
            ->get();

        $item = item_by_id();
        $uom = uom_by_id();
        $article = article_by_id();
        $color = material_color_by_id();
        $foc_data = DB::table('mr_foc_item as a')->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')->select('a.*', 'b.stl_no')->orderBy('a.style_id', 'ASC')->where('a.mr_foc_id', $import_foc_data->mr_foc_id)->get();
        $com_foc_data = DB::table('mbmcomm.import_foc_item')->where('import_foc_id', $foc_id)->get();
        collect($foc_data)->map(function ($q) use ($com_foc_data, $item, $uom, $article, $color) {
            $com_foc = $com_foc_data->where('mr_foc_item_id', $q->id)->first();
            $q->item_name = $item[$q->item_id]->item_name ?? null;
            $q->uom_name = $uom[$q->uom_id]->measurement_short_name ?? null;
            $q->article_name = $article[$q->article_id]->art_name ?? null;
            $q->color_name = $color[$q->color_id]->clr_name ?? null;
            if ($com_foc) {
                $q->check = true;
                $q->import_foc_item_id = $com_foc->id;
            } else {
                $q->check = false;
                $q->import_foc_item_id = null;
            }
            return $q;
        });
        $data['foc_data'] = $foc_data;
        $data['foc_items'] = DB::table('mr_foc')
            ->select('id', 'foc_no')
            ->where('id', $import_foc_data->mr_foc_id)
            ->orderBy('id', 'asc')
            ->get();
        return view('commercial/import/foc/view', compact('data'));
    }

    public function file_wise_sales_contract_list(int $file_id)
    {
        $sales_contracts = DB::table('cm_sales_contract')
            ->where('file_no_id', $file_id)
            ->select('id', 'lc_contract_no')
            ->get();
        $data = (object)[];
        $data->invoice_no = date('ymdHi') . rand(11, 99);
        $data->invoice_date = date('Y-m-d');
        $data->sc_list = $sales_contracts;
        return response()->json($data);
    }

    public function store(FocFormRequest $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            if (ImportFoc::where('invoice_no', $request->validated()['invoice_no'])->exists()) {
                $data['errors'] = ['invoice_no' => ["This invoice number has already been used!"]];
                $data['type'] = 'error';
                return $data;
            }
            $sales_contract_ids = '';
            $file_ids = '';
            if (isset($request->validated()['sales_contract_wise_file'])) {
                $numItems = count($request->validated()['sales_contract_wise_file']);
                $i = 0;
                foreach ($request->validated()['sales_contract_wise_file'] as $value) {
                    $sales_contract_ids .= $value['sales_contract_id'] ?? '';
                    $file_ids .= $value['file_id'] ?? '';
                    if (++$i != $numItems) {
                        $sales_contract_ids .=  ',';
                        $file_ids .= ', ';
                    }
                }
            }

            $collection = collect($request->validated())->merge(['created_by' => auth()->user()->id, 'created_at' => date('Y-m-d H:i:s'), 'sales_contract_id' => $sales_contract_ids, 'file_id' => $file_ids])->all();
            if ($collection['item_id'] == "3") {
                $collection['item_id'] = "1,2";
            }
            unset($collection['sales_contract_wise_file']);
            $import_foc = ImportFoc::create($collection);
            if ($import_foc) {
                foreach ($request->booking_data as $booking_data) {
                    if ($booking_data['checked'] == null || $booking_data['checked'] == false) {
                        continue;
                    }
                    $import_foc_booking_id = DB::table('mbmcomm.import_foc_booking')->insertGetId([
                        'import_foc_id' => $import_foc->id,
                        'mr_booking_id' => $booking_data['id'] ?? null,
                        'mr_booking_no' => $booking_data['mr_booking_id'] ?? null,
                        'mr_order_bom_costing_booking_id' => $booking_data['mr_order_bom_costing_booking_id'] ?? null,
                        'booking_type' => $booking_data['booking_type'] ?? null,
                        'mr_cat_item_id' => $booking_data['mr_cat_item_id'] ?? null,
                        'mr_cat_item_mcat_id' => $booking_data['mr_cat_item_mcat_id'] ?? null,
                        'mr_material_color_id' => $booking_data['mr_material_color_id'] ?? null,
                        'size' => $booking_data['size'] ?? null,
                        'qty' => $booking_data['qty'] ?? null,
                        'booking_qty' => $booking_data['booking_qty'] ?? null,
                        'booking_value' => $booking_data['booking_value'] ?? null,
                        'mr_supplier_sup_id' => $booking_data['mr_supplier_sup_id'] ?? null,
                        'delivery_date' => $booking_data['delivery_date'] ?? null,
                        'order_id' => $booking_data['order_id'] ?? null,
                        'currency' => $booking_data['currency'] ?? null,
                        'booking_unit_price' => $booking_data['booking_unit_price'] ?? null,
                        'art_id' => $booking_data['art_id'] ?? null,
                        'tex_count' => $booking_data['tex_count'] ?? null,
                        'description' => $booking_data['description'] ?? null,
                        'booking_consumption' => $booking_data['booking_consumption'] ?? null,
                        'depends_on' => $booking_data['depends_on'] ?? null,
                        'import_qty' => $booking_data['import_qty'] ?? null,
                    ]);
                    if (isset($booking_data['fab_detail'])) {
                        foreach ($booking_data['fab_detail'] as $fab_detail) {
                            if ($fab_detail['checked'] == null || $fab_detail['checked'] == false) {
                                continue;
                            }
                            DB::table('mbmcomm.import_foc_booking_details')->insert([
                                'import_foc_id' => $import_foc->id,
                                'import_foc_booking_id' => $import_foc_booking_id,
                                'mr_booking_id' => $fab_detail['booking_id'] ?? null,
                                'mr_booking_details_id' => $fab_detail['id'] ?? null,
                                'crl_id' => $fab_detail['crl_id'] ?? null,
                                'size_id' => $fab_detail['size_id'] ?? null,
                                'shade_id' => $fab_detail['shade_id'] ?? null,
                                'size_length' => $fab_detail['size_length'] ?? null,
                                'tex_id' => $fab_detail['tex_id'] ?? null,
                                'qty' => $fab_detail['qty'] ?? null,
                                'unit_consumption' => $fab_detail['unit_consumption'] ?? null,
                                'brand' => $fab_detail['brand'] ?? null,
                                'po_id' => $fab_detail['po_id'] ?? null,
                                'price' => $fab_detail['price'] ?? null,
                                'description' => $fab_detail['description'] ?? null,
                                'tape_id' => $fab_detail['tape_id'] ?? null,
                                'garment_qty' => $fab_detail['garment_qty'] ?? null,
                                'teeth_color' => $fab_detail['teeth_color'] ?? null,
                                'puller_color' => $fab_detail['puller_color'] ?? null,
                                'remarks' => $fab_detail['remarks'] ?? null,
                                'import_qty' => $fab_detail['import_qty'] ?? null,
                            ]);
                        }
                    }
                    if (isset($booking_data['zip_detail'])) {
                        foreach ($booking_data['zip_detail'] as $zip_detail) {
                            if ($zip_detail['checked'] == null || $zip_detail['checked'] == false) {
                                continue;
                            }
                            DB::table('mbmcomm.import_foc_booking_size_details')->insert([
                                'import_foc_id' => $import_foc->id,
                                'import_foc_booking_id' => $import_foc_booking_id,
                                'mr_booking_id' => $zip_detail['booking_id'] ?? null,
                                'mr_booking_size_details_id' => $zip_detail['id'] ?? null,
                                'size_name' => $zip_detail['size_name'] ?? null,
                                'qty' => $zip_detail['qty'] ?? null,
                                'po_id' => $zip_detail['po_id'] ?? null,
                                'clr_id' => $zip_detail['clr_id'] ?? null,
                                'tape_id' => $zip_detail['tape_id'] ?? null,
                                'size_length' => $zip_detail['size_length'] ?? null,
                                'mr_product_size_name' => $zip_detail['mr_product_size_name'] ?? null,
                                'mr_product_size_id' => $zip_detail['mr_product_size_id'] ?? null,
                                'mr_product_size_qty' => $zip_detail['mr_product_size_qty'] ?? null,
                                'unit_consumption' => $zip_detail['unit_consumption'] ?? null,
                                'extra_qty' => $zip_detail['extra_qty'] ?? null,
                                'booking_price' => $zip_detail['booking_price'] ?? null,
                                'price_variation' => $zip_detail['price_variation'] ?? null,
                                'booking_qty' => $zip_detail['booking_qty'] ?? null,
                                'booking_max_qty' => $zip_detail['booking_max_qty'] ?? null,
                                'total_booking_price' => $zip_detail['total_booking_price'] ?? null,
                                'req_value' => $zip_detail['req_value'] ?? null,
                                'booking_value' => $zip_detail['booking_value'] ?? null,
                                'teeth_color' => $zip_detail['teeth_color'] ?? null,
                                'puller_color' => $zip_detail['puller_color'] ?? null,
                                'description' => $zip_detail['description'] ?? null,
                                'teeth_color_reference' => $zip_detail['teeth_color_reference'] ?? null,
                                'puller_color_reference' => $zip_detail['puller_color_reference'] ?? null,
                                'booking_status' => $zip_detail['booking_status'] ?? null,
                                'remaining_qty' => $zip_detail['remaining_qty'] ?? null,
                                'import_qty' => $zip_detail['import_qty'] ?? null,
                            ]);
                        }
                    }
                }
                foreach ($request->foc_data as $foc_data) {
                    if ($foc_data['check'] == null || $foc_data['check'] == false) {
                        continue;
                    }
                    DB::table('mbmcomm.import_foc_item')->insert([
                        'import_foc_id' => $import_foc->id,
                        'mr_foc_item_id' => $foc_data['id'] ?? null,
                        'mr_foc_id' => $foc_data['mr_foc_id'] ?? null,
                        'item_id' => $foc_data['item_id'] ?? null,
                        'article_id' => $foc_data['article_id'] ?? null,
                        'color_id' => $foc_data['color_id'] ?? null,
                        'description' => $foc_data['description'] ?? null,
                        'unit_price' => $foc_data['unit_price'] ?? null,
                        'garments_qty' => $foc_data['garments_qty'] ?? null,
                        'qty' => $foc_data['qty'] ?? null,
                        'uom_id' => $foc_data['uom_id'] ?? null,
                        'value' => number_format($foc_data['value'], 2, '.', ',') ?? null,
                        'style_id' => $foc_data['style_id'] ?? null,
                    ]);
                }
                foreach ($request->container as $container) {
                    DB::table('mbmcomm.import_foc_container')->insert([
                        'import_foc_id' => $import_foc->id,
                        'name' => $container['container_name'] ?? null,
                        'size' => $container['container_size'] ?? null,
                    ]);
                }

                $data['value'] = DB::table('mbmcomm.import_foc AS a')
                    ->select('a.*', 'f.file_no', 'h.hr_unit_short_name', 'sc.lc_contract_no', 'e.shipping_mode_name', 'c.mcat_name as item_name')
                    ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
                    ->leftJoin('cm_sales_contract as sc', 'a.sales_contract_id', '=', 'sc.id')
                    ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
                    ->leftJoin('mr_supplier as s', 'a.supplier_sup_id', '=', 's.sup_id')
                    ->leftJoin('mr_material_category AS c', 'a.item_id', 'c.mcat_id')
                    ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
                    ->where('a.id', $import_foc->id)
                    ->first();
                $data['type'] = 'success';
                $data['message'] = 'Data has been saved successfully';
            } else {
                $data['message'] = 'Failed to save data';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function update(FocFormRequest $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            if (ImportFoc::where('id', '!=', $request->id)->where('invoice_no', $request->validated()['invoice_no'])->exists()) {
                $data['errors'] = ['invoice_no' => ["This invoice number has already been used!"]];
                $data['type'] = 'error';
                return $data;
            }
            $sales_contract_ids = '';
            $file_ids = '';
            if (isset($request->validated()['sales_contract_wise_file'])) {
                $numItems = count($request->validated()['sales_contract_wise_file']);
                $i = 0;
                foreach ($request->validated()['sales_contract_wise_file'] as $value) {
                    $sales_contract_ids .= $value['sales_contract_id'] ?? '';
                    $file_ids .= $value['file_id'] ?? '';
                    if (++$i != $numItems) {
                        $sales_contract_ids .=  ',';
                        $file_ids .= ', ';
                    }
                }
            }

            $collection = collect($request->validated())->merge(['updated_by' => auth()->user()->id, 'updated_at' => date('Y-m-d H:i:s'), 'sales_contract_id' => $sales_contract_ids, 'file_id' => $file_ids])->all();
            if ($collection['item_id'] == "3") {
                $collection['item_id'] = "1,2";
            }
            unset($collection['sales_contract_wise_file']);
            $import_foc = ImportFoc::findOrFail($request->id)->update($collection);
            if ($import_foc) {
                $import_foc_booking_ids = DB::table('mbmcomm.import_foc_booking')->where('import_foc_id', $request->id)->pluck('id');
                $import_foc_booking_details_ids = DB::table('mbmcomm.import_foc_booking_details')->where('import_foc_id', $request->id)->pluck('id');
                $import_foc_booking_size_details_ids = DB::table('mbmcomm.import_foc_booking_size_details')->where('import_foc_id', $request->id)->pluck('id');

                $new_import_foc_booking_ids = [];
                $new_import_foc_booking_details_ids = [];
                $new_import_foc_booking_size_details_ids = [];

                foreach ($request->booking_data as $booking_data) {
                    if ($booking_data['checked'] == null || $booking_data['checked'] == false) {
                        continue;
                    }
                    $import_foc_booking = ImportFocBooking::updateOrCreate(
                        ['id' => $booking_data['import_foc_booking_id']],
                        [
                            'import_foc_id' => $request->id,
                            'mr_booking_id' => $booking_data['id'] ?? null,
                            'mr_booking_no' => $booking_data['mr_booking_id'] ?? null,
                            'mr_order_bom_costing_booking_id' => $booking_data['mr_order_bom_costing_booking_id'] ?? null,
                            'booking_type' => $booking_data['booking_type'] ?? null,
                            'mr_cat_item_id' => $booking_data['mr_cat_item_id'] ?? null,
                            'mr_cat_item_mcat_id' => $booking_data['mr_cat_item_mcat_id'] ?? null,
                            'mr_material_color_id' => $booking_data['mr_material_color_id'] ?? null,
                            'size' => $booking_data['size'] ?? null,
                            'qty' => $booking_data['qty'] ?? null,
                            'booking_qty' => $booking_data['booking_qty'] ?? null,
                            'booking_value' => $booking_data['booking_value'] ?? null,
                            'mr_supplier_sup_id' => $booking_data['mr_supplier_sup_id'] ?? null,
                            'delivery_date' => $booking_data['delivery_date'] ?? null,
                            'order_id' => $booking_data['order_id'] ?? null,
                            'currency' => $booking_data['currency'] ?? null,
                            'booking_unit_price' => $booking_data['booking_unit_price'] ?? null,
                            'art_id' => $booking_data['art_id'] ?? null,
                            'tex_count' => $booking_data['tex_count'] ?? null,
                            'description' => $booking_data['description'] ?? null,
                            'booking_consumption' => $booking_data['booking_consumption'] ?? null,
                            'depends_on' => $booking_data['depends_on'] ?? null,
                            'import_qty' => $booking_data['import_qty'] ?? null,
                        ]
                    );
                    $new_import_foc_booking_ids[] = $import_foc_booking->id;

                    if (isset($booking_data['fab_detail'])) {
                        foreach ($booking_data['fab_detail'] as $fab_detail) {
                            if ($fab_detail['checked'] == null || $fab_detail['checked'] == false) {
                                continue;
                            }
                            DB::table('mbmcomm.import_foc_booking_details')->updateOrInsert(
                                ['id' => $fab_detail['import_foc_booking_details_id']],
                                [
                                    'import_foc_id' => $request->id,
                                    'import_foc_booking_id' => $import_foc_booking->id,
                                    'mr_booking_id' => $fab_detail['booking_id'] ?? null,
                                    'mr_booking_details_id' => $fab_detail['id'] ?? null,
                                    'crl_id' => $fab_detail['crl_id'] ?? null,
                                    'size_id' => $fab_detail['size_id'] ?? null,
                                    'shade_id' => $fab_detail['shade_id'] ?? null,
                                    'size_length' => $fab_detail['size_length'] ?? null,
                                    'tex_id' => $fab_detail['tex_id'] ?? null,
                                    'qty' => $fab_detail['qty'] ?? null,
                                    'unit_consumption' => $fab_detail['unit_consumption'] ?? null,
                                    'brand' => $fab_detail['brand'] ?? null,
                                    'po_id' => $fab_detail['po_id'] ?? null,
                                    'price' => $fab_detail['price'] ?? null,
                                    'description' => $fab_detail['description'] ?? null,
                                    'tape_id' => $fab_detail['tape_id'] ?? null,
                                    'garment_qty' => $fab_detail['garment_qty'] ?? null,
                                    'teeth_color' => $fab_detail['teeth_color'] ?? null,
                                    'puller_color' => $fab_detail['puller_color'] ?? null,
                                    'remarks' => $fab_detail['remarks'] ?? null,
                                    'import_qty' => $fab_detail['import_qty'] ?? null,
                                ]
                            );
                            if (isset($fab_detail['import_foc_booking_details_id'])) {
                                $new_import_foc_booking_details_ids[] = $fab_detail['import_foc_booking_details_id'];
                            }
                        }
                    }

                    if (isset($booking_data['zip_detail'])) {
                        foreach ($booking_data['zip_detail'] as $zip_detail) {
                            if ($zip_detail['checked'] == null || $zip_detail['checked'] == false) {
                                continue;
                            }
                            DB::table('mbmcomm.import_foc_booking_size_details')->updateOrInsert(
                                ['id' => $zip_detail['import_foc_booking_size_details_id']],
                                [
                                    'import_foc_id' => $request->id,
                                    'import_foc_booking_id' => $import_foc_booking->id,
                                    'mr_booking_id' => $zip_detail['booking_id'] ?? null,
                                    'mr_booking_size_details_id' => $zip_detail['id'] ?? null,
                                    'size_name' => $zip_detail['size_name'] ?? null,
                                    'qty' => $zip_detail['qty'] ?? null,
                                    'po_id' => $zip_detail['po_id'] ?? null,
                                    'clr_id' => $zip_detail['clr_id'] ?? null,
                                    'tape_id' => $zip_detail['tape_id'] ?? null,
                                    'size_length' => $zip_detail['size_length'] ?? null,
                                    'mr_product_size_name' => $zip_detail['mr_product_size_name'] ?? null,
                                    'mr_product_size_id' => $zip_detail['mr_product_size_id'] ?? null,
                                    'mr_product_size_qty' => $zip_detail['mr_product_size_qty'] ?? null,
                                    'unit_consumption' => $zip_detail['unit_consumption'] ?? null,
                                    'extra_qty' => $zip_detail['extra_qty'] ?? null,
                                    'booking_price' => $zip_detail['booking_price'] ?? null,
                                    'price_variation' => $zip_detail['price_variation'] ?? null,
                                    'booking_qty' => $zip_detail['booking_qty'] ?? null,
                                    'booking_max_qty' => $zip_detail['booking_max_qty'] ?? null,
                                    'total_booking_price' => $zip_detail['total_booking_price'] ?? null,
                                    'req_value' => $zip_detail['req_value'] ?? null,
                                    'booking_value' => $zip_detail['booking_value'] ?? null,
                                    'teeth_color' => $zip_detail['teeth_color'] ?? null,
                                    'puller_color' => $zip_detail['puller_color'] ?? null,
                                    'description' => $zip_detail['description'] ?? null,
                                    'teeth_color_reference' => $zip_detail['teeth_color_reference'] ?? null,
                                    'puller_color_reference' => $zip_detail['puller_color_reference'] ?? null,
                                    'booking_status' => $zip_detail['booking_status'] ?? null,
                                    'remaining_qty' => $zip_detail['remaining_qty'] ?? null,
                                    'import_qty' => $zip_detail['import_qty'] ?? null,

                                ]
                            );
                            if (isset($zip_detail['import_foc_booking_size_details_id'])) {
                                $new_import_foc_booking_size_details_ids[] = $zip_detail['import_foc_booking_size_details_id'];
                            }
                        }
                    }
                }

                $removed_import_foc_booking_ids = array_diff($import_foc_booking_ids->toArray(), $new_import_foc_booking_ids);
                $removed_import_foc_booking_details_ids = array_diff($import_foc_booking_details_ids->toArray(), $new_import_foc_booking_details_ids);
                $removed_import_foc_booking_size_details_ids = array_diff($import_foc_booking_size_details_ids->toArray(), $new_import_foc_booking_size_details_ids);

                DB::table('mbmcomm.import_foc_booking')->whereIn('id', $removed_import_foc_booking_ids)->delete();
                DB::table('mbmcomm.import_foc_booking_details')->whereIn('id', $removed_import_foc_booking_details_ids)->delete();
                DB::table('mbmcomm.import_foc_booking_size_details')->whereIn('id', $removed_import_foc_booking_size_details_ids)->delete();

                $import_foc_item_ids = DB::table('mbmcomm.import_foc_item')->where('import_foc_id', $request->id)->pluck('id');
                $new_import_foc_item_ids = [];

                foreach ($request->foc_data as $foc_data) {
                    if ($foc_data['check'] == null || $foc_data['check'] == false) {
                        continue;
                    }
                    if (isset($foc_data['import_foc_item_id'])) {
                        $new_import_foc_item_ids[] = $foc_data['import_foc_item_id'];
                    }
                    DB::table('mbmcomm.import_foc_item')->updateOrInsert(
                        ['id' => $foc_data['import_foc_item_id']],
                        [
                            'import_foc_id' => $request->id,
                            'mr_foc_item_id' => $foc_data['id'] ?? null,
                            'mr_foc_id' => $foc_data['mr_foc_id'] ?? null,
                            'item_id' => $foc_data['item_id'] ?? null,
                            'article_id' => $foc_data['article_id'] ?? null,
                            'color_id' => $foc_data['color_id'] ?? null,
                            'description' => $foc_data['description'] ?? null,
                            'garments_qty' => $foc_data['garments_qty'] ?? null,
                            'unit_price' => $foc_data['unit_price'] ?? null,
                            'qty' => $foc_data['qty'] ?? null,
                            'uom_id' => $foc_data['uom_id'] ?? null,
                            'value' => number_format($foc_data['value'], 2, '.', ',') ?? null,
                            'style_id' => $foc_data['style_id'] ?? null,
                        ]
                    );
                }
                $removed_import_foc_item_ids = array_diff($import_foc_item_ids->toArray(), $new_import_foc_item_ids);
                DB::table('mbmcomm.import_foc_item')->whereIn('id', $removed_import_foc_item_ids)->delete();


                $import_foc_container_ids = DB::table('mbmcomm.import_foc_container')->where('import_foc_id', $request->id)->pluck('id');
                $new_import_foc_container_ids = [];
                foreach ($request->container as $container) {
                    if (isset($container['id'])) {
                        $new_import_foc_container_ids[] = $container['id'];
                    }
                    DB::table('mbmcomm.import_foc_container')->updateOrInsert(
                        ['id' => $container['id'] ?? null],
                        [
                            'import_foc_id' => $request->id,
                            'name' => $container['container_name'] ?? null,
                            'size' => $container['container_size'] ?? null,
                        ]
                    );
                }
                $removed_import_foc_container_ids = array_diff($import_foc_container_ids->toArray(), $new_import_foc_container_ids);
                DB::table('mbmcomm.import_foc_container')->whereIn('id', $removed_import_foc_container_ids)->delete();
                $data['value'] = DB::table('mbmcomm.import_foc AS a')
                    ->select('a.*', 'f.file_no', 'h.hr_unit_short_name', 'sc.lc_contract_no', 'e.shipping_mode_name', 'c.mcat_name as item_name')
                    ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
                    ->leftJoin('cm_sales_contract as sc', 'a.sales_contract_id', '=', 'sc.id')
                    ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
                    ->leftJoin('mr_supplier as s', 'a.supplier_sup_id', '=', 's.sup_id')
                    ->leftJoin('mr_material_category AS c', 'a.item_id', 'c.mcat_id')
                    ->leftJoin('mbmcomm.setup_shipping_mode AS e', 'a.ship_mode_id', 'e.id')
                    ->where('a.id', $request->id)
                    ->first();
                $data['type'] = 'success';
                $data['message'] = 'Data has been updated successfully';
            } else {
                $data['message'] = 'Failed to update data';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function foc_certificate(int $id)
    {

        $import_foc = DB::table('mbmcomm.import_foc as fc')
            ->leftJoin('cm_sales_contract AS sc', 'fc.sales_contract_id', 'sc.id')
            ->leftJoin('bank_branch AS bb', 'sc.lc_bank_branch_id', 'bb.id')
            ->leftJoin('bank AS b', 'sc.lc_open_bank_id', 'b.id')
            ->leftJoin('cm_file AS f', 'fc.file_id', 'f.id')
            ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
            ->leftJoin('mr_buyer AS br', 'sc.mr_buyer_b_id', 'br.b_id')
            ->select('f.file_no', 'b.bank_name', 'b.short_code', 'bb.branch_name', 'bb.address', 'br.b_shortname', 'h.hr_unit_name', 'h.hr_unit_short_name', 'h.hr_unit_logo', 'h.hr_unit_address', 'h.hr_unit_telephone')
            ->where('fc.id', $id)
            ->first();

        $import_foc->current_date = date('F d,Y');
        $import_foc->code = $import_foc->file_no . '/' . date('y');

        return response()->json($import_foc);
    }
    public function foc_ud_certificate(int $id)
    {
        $import_foc = DB::table('mbmcomm.import_foc as fc')
            ->leftJoin('cm_sales_contract AS sc', 'fc.sales_contract_id', 'sc.id')
            ->leftJoin('bank AS b', 'sc.lc_open_bank_id', 'b.id')
            ->leftJoin('cm_file AS f', 'fc.file_id', 'f.id')
            ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
            ->leftJoin('mr_supplier AS s', 'fc.supplier_sup_id', 's.sup_id')
            ->leftJoin('currencies AS c', 'fc.currency_id', 'c.id')
            ->select(
                'fc.file_id',
                'fc.invoice_no',
                DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),
                'fc.value',
                'h.hr_unit_name',
                'h.hr_unit_logo',
                'h.hr_unit_address',
                'h.hr_unit_telephone',
                's.sup_name',
                'c.currency_name',
                'c.currency_symbol',
                'b.bank_name'
            )
            ->where('fc.id', $id)
            ->first();
        $import_foc->value = number_format($import_foc->value, 2, '.', ',');
        $file_sales_contract = DB::table('cm_sales_contract')->where('file_no_id', $import_foc->file_id)->get();
        $import_foc->current_date = date('F d,Y');
        $sc_no_date = [];
        $sc_no_date_value = [];
        if (!$file_sales_contract->isEmpty()) {
            foreach ($file_sales_contract as $sc) {
                $sc_no_date[] = $sc->lc_contract_no . ' dated ' . date('d-m-Y', strtotime($sc->contract_issue_date));
                $sc_value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id', $sc->id)->orderByDesc('amend_no')->first();
                $sc_value = $sc_value ? $sc_value->contract_value : '';
                $sc_no_date_value[] = $sc->lc_contract_no . ' dated ' . date('d-m-Y', strtotime($sc->contract_issue_date)) . ', for ' . $import_foc->currency_symbol . number_format($sc_value, 2, '.', ',');
            }
        }
        $import_foc->sc_no_date = count($sc_no_date) > 0 ? (count($sc_no_date) > 2 ? rtrim(implode(', ', $sc_no_date), ', ') : rtrim(implode(' & ', $sc_no_date), ' & ')) : "";
        $import_foc->sc_no_date_value = count($sc_no_date_value) > 0 ? (count($sc_no_date_value) > 2 ? rtrim(implode(', ', $sc_no_date_value), ', ') : rtrim(implode(' & ', $sc_no_date_value), ' & ')) : "";

        return response()->json($import_foc);
    }
    public function foc_bgmea_certificate(int $id)
    {
        $import_foc = DB::table('mbmcomm.import_foc as fc')
            ->leftJoin('cm_sales_contract AS sc', 'fc.sales_contract_id', 'sc.id')
            ->leftJoin('bank AS b', 'sc.lc_open_bank_id', 'b.id')
            ->leftJoin('cm_file AS f', 'fc.file_id', 'f.id')
            ->leftJoin('hr_unit AS h', 'f.hr_unit', 'h.hr_unit_id')
            ->leftJoin('mr_supplier AS s', 'fc.supplier_sup_id', 's.sup_id')
            ->leftJoin('currencies AS c', 'fc.currency_id', 'c.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'fc.ship_mode_id', '=', 'ssm.id')
            ->select(
                'fc.file_id',
                'f.file_no',
                'fc.invoice_no',
                'fc.bl_no',
                'fc.hbl_no',
                'fc.bl_date',
                'fc.invoice_date',
                'fc.weight',
                DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),
                'fc.value',
                'fc.item_id',
                'fc.quantity',
                'fc.uom_id',
                'h.hr_unit_id',
                'h.hr_unit_name',
                'h.hr_unit_short_name',
                'h.hr_unit_logo',
                'h.hr_unit_address',
                'h.hr_unit_telephone',
                's.sup_name',
                'c.currency_name',
                'c.currency_bangla_name',
                'c.currency_symbol',
                'b.bank_name',
                'ssm.shipping_mode_name'
            )
            ->where('fc.id', $id)
            ->first();
        $uom = uom_by_id();
        $import_foc->quantity_uom = $uom[$import_foc->uom_id]->measurement_name ?? null;
        $import_foc->value = number_format($import_foc->value, 2, '.', ',');
        $file_sales_contract = DB::table('cm_sales_contract')->where('file_no_id', $import_foc->file_id)->get();
        $import_foc->current_date = date('d-m-Y');
        $sc_no_date = [];
        $sc_no_date_value = [];
        $total_value = [];
        if (!$file_sales_contract->isEmpty()) {
            foreach ($file_sales_contract as $sc) {
                $sc_no_date[] = $sc->lc_contract_no . ' dated ' . date('d-m-Y', strtotime($sc->contract_issue_date));
                $sc_value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id', $sc->id)->orderByDesc('amend_no')->first();
                $sc_value = $sc_value ? $sc_value->contract_value : '';
                $sc_no_date_value[] = $sc->lc_contract_no . ' dated ' . date('d-m-Y', strtotime($sc->contract_issue_date)) . ', for ' . $import_foc->currency_symbol . number_format($sc_value, 2, '.', ',');
                $total_value[] = $sc_value;
            }
        }
        $import_foc->sc_no_date = count($sc_no_date) > 0 ? (count($sc_no_date) > 2 ? rtrim(implode(', ', $sc_no_date), ', ') : rtrim(implode(' & ', $sc_no_date), ' & ')) : "";
        $import_foc->sc_no_date_value = count($sc_no_date_value) > 0 ? (count($sc_no_date_value) > 2 ? rtrim(implode(', ', $sc_no_date_value), ', ') : rtrim(implode(' & ', $sc_no_date_value), ' & ')) : "";
        $import_foc->code = $import_foc->file_no . '/' . date('Y');
        $import_foc->total_value = number_format(array_sum($total_value), 2, '.', ',');

        $import_foc->item_type = 'acc';
        if ($import_foc->item_id == "1,2" || $import_foc->item_id == "2,1") {
            $import_foc->item_type = 'fab_and_acc';
        } else if ($import_foc->item_id == "1") {
            $import_foc->item_type = 'fab';
        }
        $last_year = date('Y') - 1;
        $start_date = $last_year . '-01-01';
        $end_date = $last_year . '-12-31';
        $foc_data = ImportFoc::with('file')->whereHas('file',function($q) use ($import_foc){
            $q->where('hr_unit', $import_foc->hr_unit_id);
        })->whereBetween('bl_date', [$start_date,$end_date])->selectRaw('bl_date,value,currency_id,quantity,uom_id')->get();
        $foc_total_usd = $foc_data->where('currency_id', 1)->sum('value');
        $foc_total_meter = $foc_data->where('uom_id', 3)->sum('quantity');
        $foc_total_yd = $foc_data->where('uom_id', 6)->sum('quantity');
        $foc_total_meter += ($foc_total_yd * 0.9144);

        $import_master_data = ImportMaster::with('btb_master.file')->whereHas('btb_master.file',function($q) use ($import_foc){
            $q->where('hr_unit', $import_foc->hr_unit_id);
        })->whereBetween('transp_doc_date', [$start_date,$end_date])
        ->selectRaw('pkg_value as value,pkg_currency_id as currency_id,fab_qty as quantity,fab_uom_id as uom_id,transp_doc_date')->get();
        $import_master_total_usd = $import_master_data->where('currency_id', 1)->sum('value');
        $import_master_total_meter = $import_master_data->where('uom_id', 3)->sum('quantity');

        $import_master_total_yd = $import_master_data->where('uom_id', 6)->sum('quantity');
        $import_master_total_meter += ($import_master_total_yd * 0.9144);
        $import_foc->total_import_usd = $this->convertToBengaliNumber($this->formatCurrency($foc_total_usd + $import_master_total_usd));
        $import_foc->total_import_fabric_meter = $this->convertToBengaliNumber($this->formatCurrency($foc_total_meter + $import_master_total_meter));

        $export_data = ExportMaster::with('file')->whereHas('file',function($q) use ($import_foc){
            $q->where('hr_unit', $import_foc->hr_unit_id);
        })->whereBetween('vessel_sail', [$start_date,$end_date])->select('total_invoice_qty','total_invoice_value')->get();
        $import_foc->total_export_dzn = $this->convertToBengaliNumber($this->formatCurrency($export_data->sum('total_invoice_qty')/12));
        $import_foc->total_export_usd = $this->convertToBengaliNumber($this->formatCurrency($export_data->sum('total_invoice_value')));
        $import_foc->last_year = $this->convertToBengaliNumber($last_year);
        // dd($import_foc->total_import_usd,$import_foc->total_import_fabric_meter,$import_foc->total_export_dzn,$import_foc->total_export_usd);
        return response()->json($import_foc);
    }

    private function convertToBengaliNumber($number) {
        // Arrays for English and Bengali digits
        $englishDigits = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', '.',','];
        $bengaliDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯', '.',','];

        // Replace English digits with Bengali digits
        return str_replace($englishDigits, $bengaliDigits, $number);
    }



    private function formatCurrency($number) {
        $number = number_format((float)$number, 2, '.', '');

        $number_parts = explode('.', $number);
        $integer_part = $number_parts[0];
        $decimal_part = isset($number_parts[1]) ? '.' . $number_parts[1] : '';

        // Apply Indian number formatting
        $last_three = substr($integer_part, -3);
        $other_numbers = substr($integer_part, 0, -3);
        if ($other_numbers != '') {
            $formatted_number = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $other_numbers) . ',' . $last_three;
        } else {
            $formatted_number = $last_three;
        }

        return $formatted_number . $decimal_part;
    }

    public function getFiles($id)
    {

        try {
            $foc_file = DB::table('mbmcomm.foc_file')->where('foc_id', $id)->get();

            collect($foc_file)->map(function ($q, $k) {
                $filename = explode('-', $q->path);
                $q->filename = $filename[array_key_last($filename)];
                return $q;
            });

            $data['value'] = $foc_file->chunk(3);
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }
    public function uploadFiles(Request $request)
    {
        DB::beginTransaction();
        try {
            $foc_id = $request->foc_id;
            foreach ($request->files as $files) {
                $foc_file = [];
                foreach ($files as $file) {
                    $filename = time() . "-" . $file->getClientOriginalName();

                    $directory = 'assets/files/commercial/import/foc/' . date("Y") . '/' . date("m") . '/' . date("d") . '/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $directory = '/' . $directory;
                    $file->move(public_path($directory), $filename);

                    $dir = $directory . $filename;

                    $foc_file[] = [
                        'foc_id' => $foc_id,
                        'path' => $dir,
                    ];
                }
                DB::table('mbmcomm.foc_file')->insert($foc_file);
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File Uploaded';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function downloadFiles($id)
    {

        $fileName = DB::table('mbmcomm.foc_file')->where('id', $id)->first()->path ?? '';

        if (File::exists(public_path($fileName))) {
            return response()->download(public_path($fileName));
        }
        toastr()->error('File not Found');
        return back();
    }
    public function deleteFile($id)
    {
        DB::beginTransaction();
        try {
            $foc_file = DB::table('mbmcomm.foc_file')->where('id', $id)->first();
            if (File::exists(public_path($foc_file->path))) {
                File::delete(public_path($foc_file->path));
            }

            DB::table('mbmcomm.foc_file')->where('id', $id)->delete();

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Sucessfully File delete';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    // public function foc_ud_certificate_bank(int $id)
    // {
    //     $import_foc = DB::table('mbmcomm.import_foc as fc')
    //         ->leftJoin('cm_sales_contract AS sc', 'fc.sales_contract_id', 'sc.id')
    //         ->leftJoin('bank AS b', 'sc.lc_open_bank_id', 'b.id')
    //         ->leftJoin('hr_unit AS u', 'fc.unit_id', 'u.hr_unit_id')
    //         ->leftJoin('mr_supplier AS s', 'fc.supplier_sup_id', 's.sup_id')
    //         ->leftJoin('currencies AS c', 'fc.currency_id', 'c.id')
    //         ->select(
    //             'fc.file_id',
    //             'fc.invoice_no',
    //             DB::raw('DATE_FORMAT(fc.doc_date,"%d-%m-%Y") as doc_date'),
    //             'fc.value',
    //             'u.hr_unit_name',
    //             'u.hr_unit_logo',
    //             'u.hr_unit_address',
    //             'u.hr_unit_telephone',
    //             's.sup_name',
    //             'c.currency_name',
    //             'c.currency_symbol',
    //             'b.bank_name'
    //         )
    //         ->where('fc.id', $id)
    //         ->first();
    //     $import_foc->value = number_format($import_foc->value, 2, '.', ',');
    //     $file_sales_contract = DB::table('cm_sales_contract')->where('file_no_id', $import_foc->file_id)->get();
    //     $import_foc->current_date = date('F d,Y');
    //     $sc_no_date = [];
    //     $sc_no_date_value = [];
    //     if (!$file_sales_contract->isEmpty()) {
    //         foreach ($file_sales_contract as $sc) {
    //             $sc_no_date[] = $sc->lc_contract_no . ' dated ' . date('d-m-Y', strtotime($sc->contract_issue_date));
    //             $sc_value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id', $sc->id)->sum('contract_value');
    //             $sc_no_date_value[] = $sc->lc_contract_no . ' dated ' . date('d-m-Y', strtotime($sc->contract_issue_date)) . ', for ' . $import_foc->currency_symbol . number_format($sc_value, 2, '.', ',');
    //         }
    //     }
    //     $import_foc->sc_no_date = count($sc_no_date) > 0 ? (count($sc_no_date) > 2 ? rtrim(implode(', ', $sc_no_date), ', ') : rtrim(implode(' & ', $sc_no_date), ' & ')) : "";
    //     $import_foc->sc_no_date_value = count($sc_no_date_value) > 0 ? (count($sc_no_date_value) > 2 ? rtrim(implode(', ', $sc_no_date_value), ', ') : rtrim(implode(' & ', $sc_no_date_value), ' & ')) : "";

    //     return response()->json($import_foc);
    // }

    public function get_booking_list($booking_id)
    {
        try {
            $mr_booking_masters = DB::table('mr_booking_masters')->where('tracking_status', 1)->where('id', $booking_id)->first();
            $mr_booking = DB::table('mr_booking as a')
                ->leftJoin('mr_cat_item as b', 'a.mr_cat_item_id', 'b.id')
                ->leftJoin('mr_material_color as c', 'a.mr_material_color_id', 'c.clr_id')
                ->leftJoin('mr_article as d', 'a.art_id', 'd.id')
                ->leftJoin('mr_order_entry as e', 'a.order_id', 'e.order_id')
                ->select(DB::raw('@checked := null AS checked'), 'a.*', 'b.item_name', 'c.clr_name', 'd.composition', 'd.construction', 'e.order_code as order_no', DB::raw('@import_qty := null AS import_qty'))
                ->where('a.mr_booking_id', $mr_booking_masters->mr_booking_id)
                ->where('a.tracking_status', 1)
                ->get();
            $bookingIds = $mr_booking->pluck('id');
            $orderIds = $mr_booking->pluck('order_id');

            $mr_booking_details = DB::table('mr_booking_details as a')
                ->leftJoin('mr_material_color as b', 'a.crl_id', 'b.clr_id')
                ->leftJoin('mr_supplier_shades as c', 'a.shade_id', 'c.id')
                ->leftJoin('mr_tex_count as d', 'a.tex_id', 'd.id')
                ->leftJoin('mr_product_size as e', 'a.size_id', 'e.id')
                ->select(DB::raw('@checked := null AS checked'), 'a.*', 'b.clr_name', 'c.shade_name', 'd.tex_name', DB::raw('@import_qty := null AS import_qty'), 'e.mr_product_pallete_name')
                ->whereIn('a.booking_id', $bookingIds)
                ->get();

            $mr_booking_size_details = DB::table('mr_booking_size_details as a')
                ->leftJoin('mr_material_color as b', 'a.clr_id', 'b.clr_id')
                ->leftJoin('mr_tape_color as c', 'a.tape_id', 'c.id')
                ->select(DB::raw('@checked := null AS checked'), 'a.*', 'b.clr_name', 'c.tape_color', DB::raw('@import_qty := null AS import_qty'))
                ->whereIn('a.booking_id', $bookingIds)
                ->get();

            $mr_booking = $mr_booking->map(function ($q) use ($mr_booking_details, $mr_booking_size_details) {
                $booking_detail = $mr_booking_details->where('booking_id', $q->id);
                $booking_size_details = $mr_booking_size_details->where('booking_id', $q->id);
                $p = null;
                if ($booking_detail->count() == 0 && $booking_size_details->count() == 0) {
                    $q->depends_on = 0;
                    $p = $q;
                } elseif ($q->mr_cat_item_mcat_id == '1' || $q->item_name == 'Thread') {
                    $q->depends_on = 1;
                    $q->fab_detail = $booking_detail;
                    $p = $q;
                } elseif ($booking_detail->count() > 0) {
                    $q->depends_on = 3;
                    $q->fab_detail = $booking_detail;
                    $p = $q;
                } elseif ($booking_size_details->count() > 0) {
                    $q->depends_on = 4;
                    $q->zip_detail = $booking_size_details;
                    $p = $q;
                }
                return $p;
            })->filter()->values();

            $data['sales_contract_wise_file'] = DB::table('cm_sales_contract_order as a')
                ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', 'b.id')
                ->leftJoin('bank as bnk', 'b.lc_open_bank_id', '=', 'bnk.id')
                ->whereIn('a.mr_order_entry_order_id', $orderIds)
                ->where('b.buyer_status', 1)
                ->select('a.cm_sales_contract_id as sales_contract_id', 'b.file_no_id as file_id', 'b.lc_contract_no as contract_no', 'bnk.bank_name')
                ->distinct()
                ->get();

            $data['type'] = 'success';
            $data['value'] = $mr_booking;
            $data['message'] = 'Successfully booking data found';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function get_foc_list($foc_id)
    {
        try {
            $mr_foc = DB::table('mr_foc')->where('id', $foc_id)->first();
            $item = item_by_id();
            $uom = uom_by_id();
            $article = article_by_id();
            $color = material_color_by_id();
            $mr_foc_item = DB::table('mr_foc_item as a')
                ->leftJoin('mr_style as b', 'a.style_id', 'b.stl_id')
                ->select('a.*', 'b.stl_no')->orderBy('a.style_id', 'ASC')
                // ->select(DB::raw('@checked := null AS checked'), 'a.*', 'b.item_name', 'c.clr_name', 'd.composition', 'd.construction', 'e.order_code as order_no', DB::raw('@import_qty := null AS import_qty'))
                ->where('a.mr_foc_id', $foc_id)
                ->get();
            collect($mr_foc_item)->map(function ($q) use ($item, $uom, $article, $color) {
                $q->check = false;
                $q->item_name = $item[$q->item_id]->item_name ?? null;
                $q->uom_name = $uom[$q->uom_id]->measurement_short_name ?? null;
                $q->article_name = $article[$q->article_id]->art_name ?? null;
                $q->color_name = $color[$q->color_id]->clr_name ?? null;
                return $q;
            });

            $data['sales_contract_wise_file'] = DB::table('cm_sales_contract as a')
                ->leftJoin('bank as bnk', 'a.lc_open_bank_id', '=', 'bnk.id')
                ->where('a.id', $mr_foc->cm_sales_contract_id)
                ->select('a.id as sales_contract_id', 'a.file_no_id as file_id', 'a.lc_contract_no as contract_no', 'bnk.bank_name')
                ->distinct()
                ->get();
            $data['type'] = 'success';
            $data['value'] = $mr_foc_item;
            $data['foc'] = $mr_foc;
            $data['message'] = 'Successfully booking data found';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
