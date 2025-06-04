<?php

namespace App\Http\Controllers\Commercial\Export\ExportDocument;

use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Commercial\ExportMaster;
use App\Services\Finance\FinanceService;
use App\Exports\Commercial\BillOfLadingExport;
use App\Exports\Commercial\BillOfLadingDsvExport;
use App\Exports\Commercial\BillOfLadingHellmannExport;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ExportDocumentController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        ini_set('zlib.output_compression', 1);
        $this->financeService = $financeService;
    }

    public function index()
    {
        $data['banks'] = DB::table('bank')->select('id', 'bank_name')->get();
        return view('commercial.export.export_document.index', compact('data'));
    }

    public function beneficiaryAttestation(int $id)
    {
        $exports = DB::table('mbmcomm.export_master as e')
            ->select('e.invoice_no', 'e.invoice_date', 'e.elc_no', 'e.elc_date', 'e.garment_description', 'e.total_invoice_qty', 'b.b_name', 'ba.address', 'c.cnt_name', 'h.hs_code', 'po.po_no', 's.stl_no','p.carton_qty')
            ->leftJoin('mr_buyer as b', 'b.b_id', 'e.buyer_id')
            ->leftJoin('buyer_addresses as ba', 'e.buyer_address_id', 'ba.id')
            ->leftJoin('mr_country as c', 'c.cnt_id', 'ba.country_id')
            ->leftJoin('mbmcomm.export_child_po_info as p', 'p.export_master_id', 'e.id')
            ->leftJoin('mbmcomm.garment_hs_code as h', 'p.hs_code_id', 'h.id')
            ->leftJoin('mr_purchase_order as po', 'p.mr_purchase_order_id', '=', 'po.po_id')
            ->leftJoin('mr_order_entry as oe', 'oe.order_id', 'p.mr_order_entry_order_id')
            ->leftJoin('mr_style as s', 'oe.mr_style_stl_id', 's.stl_id')
            ->where('e.id', $id)->get();

        $exportData = [];
        $exports->map(function($export) use (&$exportData) {
            $exportData['invoice_no'] = $export->invoice_no;
            $exportData['invoice_date'] = $export->invoice_date;
            $exportData['elc_no'] = $export->elc_no;
            $exportData['elc_date'] = $export->elc_date;
            $exportData['garment_description'] = $export->garment_description;
            $exportData['total_invoice_qty'] = $export->total_invoice_qty;
            $exportData['buyer_name'] = $export->b_name;
            $exportData['buyer_address'] = $export->address;
            $exportData['buyer_country'] = $export->cnt_name;
            $exportData['origin_country'] = "Bangladesh";
            if (!isset($exportData['hs_code'])) {
                $exportData['hs_code'] = $export->hs_code;
            } else {
                $exportData['hs_code'] .= ', '.$export->hs_code;
            }
            $exportData['po_no'][] = $export->po_no;
            $exportData['stl_no'][] = $export->stl_no;
            if (!isset($exportData['total_carton_qty'])) {
                $exportData['total_carton_qty'] = intval($export->carton_qty);
            } else {
                $exportData['total_carton_qty'] += intval($export->carton_qty);
            }
        });

        return response()->json($exportData);
    }

    public function menaCoc(int $id)
    {
        $exports = DB::table('mbmcomm.export_master as e')
            ->select('e.invoice_no', 'e.invoice_date', 'po.po_no', 'clr.clr_name', 'u.hr_unit_name', 'hr_unit_address', 'hr_unit_telephone', 'hr_unit_logo')
            ->leftJoin('mbmcomm.export_child_po_info as p', 'p.export_master_id', 'e.id')
            ->leftJoin('mr_purchase_order as po', 'p.mr_purchase_order_id', '=', 'po.po_id')
            ->leftJoin('mr_material_color as clr', 'clr.clr_id', 'po.clr_id')
            ->leftJoin('cm_file as f', 'f.id', 'e.file_id')
            ->leftJoin('hr_unit as u', 'u.hr_unit_id', 'f.hr_unit')
            ->where('e.id', $id)->get();

        $exportData = [];
        $exports->map(function($export) use (&$exportData) {
            $exportData['invoice_no'] = $export->invoice_no;
            $exportData['invoice_date'] = $export->invoice_date;
            $exportData['unit_name'] = $export->hr_unit_name;
            $exportData['unit_address'] = $export->hr_unit_address;
            $exportData['unit_phone'] = $export->hr_unit_telephone;
            $exportData['unit_logo'] = $export->hr_unit_logo;
            $exportData['po_no'][] = $export->po_no;
            $exportData['clr_name'][] = $export->clr_name;
        });

        return response()->json($exportData);
    }

    public function dataTable(Request $request) {
        $query = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->select(
                'e.id','e.invoice_no','e.elc_no',
                'e.feeder_mode','e.shipping_bill_no',
                'e.shipping_discount','e.passbook_vol_no','e.passbook_page_no',
                'e.feeder_amount',
                'e.bl_no',
                'f.file_no',
                'f.id as file_id',
                'byr.b_id',
                'byr.b_name','byr.b_shortname',
                'c.cnt_name',
                DB::raw("DATE_FORMAT(e.cus_noting,'%Y-%m-%d') as cus_noting_dt"),
                DB::raw("DATE_FORMAT(e.assessment_date,'%Y-%m-%d') as assessment_dt"),
                DB::raw("DATE_FORMAT(e.examine_date,'%Y-%m-%d') as examine_dt"),
                DB::raw("DATE_FORMAT(e.exp_release_date,'%Y-%m-%d') as exp_release_dt"),
                DB::raw("DATE_FORMAT(e.ex_factory_date,'%Y-%m-%d') as ex_factory_dt"),
                DB::raw("DATE_FORMAT(e.shipping_bill_date,'%Y-%m-%d') as shipping_bill_dt"),
                DB::raw("DATE_FORMAT(e.lc_receive_date,'%Y-%m-%d') as lc_receive_dt"),
                DB::raw("DATE_FORMAT(e.bl_date,'%Y-%m-%d') as bl_dt"),
                DB::raw("DATE_FORMAT(e.bl_release_date,'%Y-%m-%d') as bl_release_dt"),
                DB::raw("DATE_FORMAT(e.bl_surrender_date,'%Y-%m-%d') as bl_surrender_dt"),
                "e.cus_noting",
                "e.assessment_date",
                "e.examine_date",
                "e.exp_release_date",
                "e.ex_factory_date",
                "e.shipping_bill_date",
                "e.lc_receive_date",
                "e.bl_date",
                "e.bl_release_date",
                "e.bl_surrender_date"
            )
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where(function ($o) use ($request) {
                    $o->where('e.invoice_no', 'like', "%{$request->search}%")
                    ->orWhere('e.shipping_bill_no', 'like', "%{$request->search}%")
                    ->orWhere('e.exp_no', 'like', "%{$request->search}%")
                    ->orWhere('e.elc_no', 'like', "%{$request->search}%")
                    ->orWhere('e.bl_no', 'like', "%{$request->search}%")
                    ->orWhere('f.file_no', 'like', "%{$request->search}%")
                    ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                    ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                    ->orWhere('c.cnt_name', 'like', "%{$request->search}%");
                });
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('e.id');
            });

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

    public function update(Request $request, $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $old_data = DB::table('mbmcomm.export_master')->select('bl_no')->where('id', $id)->first();
            ExportMaster::find($id)
                ->update([
                    // 'cus_noting' => $request->cus_noting,
                    // 'assessment_date' => $request->assessment_date,
                    // 'examine_date' => $request->examine_date,
                    // 'exp_release_date' => $request->exp_release_date,
                    // 'ex_factory_date' => $request->ex_factory_date,
                    // 'feeder_mode' => $request->feeder_mode,
                    // 'shipping_bill_no' => $request->shipping_bill_no,
                    // 'shipping_bill_date' => $request->shipping_bill_date,
                    // 'shipping_discount' => $request->shipping_discount,
                    'passbook_vol_no' => $request->passbook_vol_no,
                    'passbook_page_no' => $request->passbook_page_no,
                    // 'feeder_amount' => $request->feeder_amount,
                    // 'lc_receive_date' => $request->lc_receive_date,
                    // 'bl_no' => $request->bl_no,
                    // 'bl_date' => $request->bl_date,
                    // 'bl_release_date' => $request->bl_release_date,
                    // 'bl_surrender_date' => $request->bl_surrender_date,
                    // 'import_from_epz' => $request->import_from_epz,
                    'updated_by' => auth()->user()->id
                ]);
            $updated_data = DB::table('mbmcomm.export_master')->where('id', $id)->first();

            if (
                // empty($updated_data->cus_noting) &&
                // empty($updated_data->assessment_date) &&
                // empty($updated_data->examine_date) &&
                // empty($updated_data->exp_release_date) &&
                // empty($updated_data->ex_factory_date) &&
                // empty($updated_data->feeder_mode) &&
                // empty($updated_data->shipping_bill_no) &&
                // empty($updated_data->shipping_bill_date) &&
                // empty($updated_data->shipping_discount) &&
                empty($updated_data->passbook_vol_no) &&
                empty($updated_data->passbook_page_no)
                // empty($updated_data->feeder_amount) &&
                // empty($updated_data->lc_receive_date) &&
                // empty($updated_data->bl_no) &&
                // empty($updated_data->bl_date) &&
                // empty($updated_data->bl_release_date) &&
                // empty($updated_data->bl_surrender_date)
            ) {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 0 // incomplete
                    ]);
            } else if (
                // !empty($updated_data->cus_noting) &&
                // !empty($updated_data->assessment_date) &&
                // !empty($updated_data->examine_date) &&
                // !empty($updated_data->exp_release_date) &&
                // !empty($updated_data->ex_factory_date) &&
                // !empty($updated_data->feeder_mode) &&
                // !empty($updated_data->shipping_bill_no) &&
                // !empty($updated_data->shipping_bill_date) &&
                // !empty($updated_data->shipping_discount) &&
                !empty($updated_data->passbook_vol_no) &&
                !empty($updated_data->passbook_page_no)
                // &&
                // !empty($updated_data->feeder_amount) &&
                // !empty($updated_data->lc_receive_date) &&
                // !empty($updated_data->bl_no) &&
                // !empty($updated_data->bl_date) &&
                // !empty($updated_data->bl_release_date) &&
                // !empty($updated_data->bl_surrender_date)
            ) {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 2 // complete
                    ]);
            } else {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 1 //partial complete
                    ]);
            }

            /*if($old_data->bl_no == null || $old_data->bl_no == ''){
                // journal create
                $default_coa = accountDefaultSettings();
                $accountInfo = [];
                $accountInfo['debit_account_id'] = $default_coa['dmc_acc_id'];//Direct materials consumed 292
                $accountInfo['credit_account_id'] = $default_coa['gite_acc_id'];//Goods in transit-Export 288
                $accountInfo['des'] = 'GITE to COGS';
                $this->createChallanJournal($updated_data, $accountInfo, $request);
            }*/
            DB::commit();
            $this->logFileWrite("Export Document Updated", $id);
            $data['value'] = $updated_data;
            $data['type'] = 'success';
            $data['message'] = 'Successfully Updated';
            return response($data);
        } catch (\Exception $e) {
            DB::rollBack();
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function forwarding_data_store(Request $request)
    {
        $data['status'] = 'error';
        try {

            $export = ExportMaster::find($request->id);
            $forwarding_data = collect($request->all())->except('id')->merge(['updated_by' => auth()->user()->id,'updated_at'=>date('Y-m-d H:i:s')])->all();
            if($export->update(['forwarding_data' => json_encode($forwarding_data)]))
            {
                $data['status'] = 'success';
                $data['message'] = 'Saved';
            }else{
                $data['message'] = 'Failed to save';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }

    public function updateBookingNo(Request $request)
    {
        $data['type'] = 'error';
        $updated = DB::table('mbmcomm.export_master')
                    ->where('id', $request->id)
                    ->update(['booking_no' => $request->booking_no]);
        if ($updated) {
            $data['type'] = 'success';
        }
        return response()->json($data);
    }

    public function billOfLading(Request $request, $id)
    {

        $data['type'] = 'error';
        try {
            $data['export'] = DB::table('mbmcomm.export_master as a')

                ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
                ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
                ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')

                ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                ->leftJoin('mr_buyer as g', 'f.mr_buyer_id', '=', 'g.b_id')
                ->leftJoin('bank as m', 'b.lc_open_bank_id', '=', 'm.id')
                ->leftJoin('bank_branch as n', 'b.lc_bank_branch_id', '=', 'n.id')

                ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

                ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
                ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
                ->leftJoin('country_dc_code as k', 'a.country_dccode_id', '=', 'k.id')
                // ->leftJoin('cm_sales_contract as l', 'a.cm_sales_contract_id', '=', 'l.id')

                ->leftJoin('mbmcomm.cm_warehouse_address as o', 'a.warehouse_address_id', '=', 'o.id')
                ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
                ->leftJoin('mbmcomm.stuffing_location as sl', 'a.staffing_location', '=', 'sl.id')
                ->select(
                    'a.id','a.buyer_id','a.country_id',
                    'a.cm_sales_contract_id',
                    'a.invoice_no',
                    'a.invoice_date',
                    'a.exp_no',
                    'a.exp_date',
                    'a.shipping_bill_no',
                    'a.shipping_bill_date',
                    'a.fabric_description',
                    'a.garment_description',
                    'a.fcr_no',
                    'a.voyage',
                    'a.mother_vessel',
                    'a.mother_voyage_no',
                    'a.feeder_vessel',
                    'a.feeder_voyage_no',
                    'a.notify_party_id',
                    'a.notify_party_contact_id',
                    'a.ship_mode_id',
                    'sl.address as staffing_location',
                    'a.feeder_mode',
                    'a.vessel_sail',
                    'ed.delivery_address',
                    'a.bl_no',
                    'a.port_of_loading',
                    'a.forwarder_name',
                    'a.elc_no as lc_contract_no',
                    'a.elc_date as contract_issue_date',
                    'a.lc_type',
                    'c.hr_unit_name',
                    'c.hr_unit_address',
                    'e.ship_company_name',
                    'a.booking_no',
                    // 'g.b_name',
                    // 'g.b_id',
                    'h.cnt_name',
                    'f.road',
                    'f.city',
                    'f.zip',
                    'f.address',
                    'j.port_name',
                    'k.dc_code',
                    // 'm.bank_name',
                    // 'n.address as bank_branch_address',
                    DB::raw("COALESCE(n.branch_name,leanbb.branch_name) as bank_branch_name"),
                    DB::raw("COALESCE(n.address,leanbb.address) as bank_branch_address"),
                    DB::raw("COALESCE(m.bank_name,leanb.bank_name) as bank_name"),
                    DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                    DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as b_id"),
                    'a.warehouse_address_id',
                    'o.warehouse_address',
                )
                ->where('a.id', $id)
                ->first();

            $data['export']->custom_code = DB::table('mr_port')->where('port_name', $data['export']->port_of_loading)->first()->custom_code ?? null;
            $notify_party = DB::table('mr_buyer_notify_parties as a')
                ->leftJoin('mr_buyer as b', 'a.mr_buyer_id', '=', 'b.b_id')
                ->leftJoin('mr_country as c', 'a.country_id', '=', 'c.cnt_id')
                ->select(
                    'a.name',
                    'a.contact_no',
                    'a.address',
                    'b.b_name',
                    'c.cnt_name'
                )
                ->where('id', $data['export']->notify_party_id)
                ->get();
            $data['export']->notify_party = $notify_party;

            $also_notify_id = explode(",", $data['export']->notify_party_contact_id);

            $also_notify_party = DB::table('mr_notify_party_contacts as a')

                ->select(
                    'a.name',
                    'a.contact_no',
                    'a.address',

                )
                ->whereIn('id', $also_notify_id)
                ->get();
            $data['export']->also_notify_party = $also_notify_party;

            $export_po = DB::table('mbmcomm.export_child_po_info as a')
                ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
                ->leftJoin('mbmcomm.garment_hs_code as e', 'a.hs_code_id', '=', 'e.id')
                ->leftJoin('mr_material_color as f', 'd.clr_id', '=', 'f.clr_id')
                ->select(
                    'a.id',
                    'a.carton_qty',
                    'a.po_qty',
                    'a.inv_qty',
                    'a.gross_weight',
                    'a.cbm',
                    'a.fabric_description',
                    'a.garment_description',
                    'c.stl_no as material',
                    'd.po_no',
                    'd.remarks',
                    'd.po_type',
                    'e.hs_code',
                    'd.clr_id',
                    'f.clr_name','a.sl_no',DB::raw("CONCAT_WS(' - ',a.garment_description,a.fabric_description) as description")
                )
                ->where('a.export_master_id', $id)
                ->get();
            collect($export_po)->map(function ($q) {
                $q->remarks = $q->po_type == 'ppk' ? $q->remarks : $q->clr_name;
                return $q;
            });
            $data['export']->po_info = $export_po;
            $hs_code = collect($export_po)
                ->pluck('hs_code')
                ->unique()
                ->toArray();
            if (count($hs_code) > 1) {
                $data['export']->hs_code  = $hs_code = implode(", ", $hs_code);
            } else {
                $data['export']->hs_code  = $hs_code = implode("", $hs_code);
            }

            $po_no = collect($export_po)
                ->pluck('po_no')
                ->unique()
                ->toArray();
            if (count($po_no) > 1) {
                $data['export']->po_no  = $po_no = implode(", ", $po_no);
            } else {
                $data['export']->po_no  = $po_no = implode("", $po_no);
            }

            $export_child_container = DB::table('mbmcomm.export_child_container as a')
                ->select(
                    'a.*'
                )
                ->where('a.export_master_id', $id)
                ->get();
            $data['export']->container_no = implode(',', array_column($export_child_container->all(), 'container_no'));
            $data['export']->container_size = implode(',', array_column($export_child_container->all(), 'size'));
            $data['export']->container_sl = implode(',', array_column($export_child_container->all(), 'container_sl'));


            $garment_description = collect($export_po)->pluck('garment_description')->unique();
            $data['export']->garment_description = $garment_description;

            $fabric_description = collect($export_po)->pluck('fabric_description')->unique();
            $data['export']->fabric_description = $fabric_description;
            $data['export']->description = collect($export_po)->pluck('description')->unique();

            $total_carton = 0;
            $total_po_qty = 0;
            $total_weight = 0;
            $total_cbm = 0;


            for ($i = 0; $i < sizeof($data['export']->po_info); $i++) {
                $total_carton += $data['export']->po_info[$i]->carton_qty;
                $total_po_qty += $data['export']->po_info[$i]->inv_qty;
                $total_weight += $data['export']->po_info[$i]->gross_weight;
                $total_cbm += $data['export']->po_info[$i]->cbm;
            }
            $data['export']->total_carton = $total_carton;
            $data['export']->total_po_qty = $total_po_qty;
            $data['export']->total_weight = $total_weight;
            $data['export']->total_cbm = $total_cbm;
            $data['export']->exp_no = strval($data['export']->exp_no);

            $data['type'] = 'success';
            // $export = $data;
            if ($request->export == 'excel') {
                $filename = 'Bill_of_lading';
                $filename .= '.xlsx';
                // return view('commercial.export.export_document.bill_of_lading_excel', compact('export'));
                return Excel::download(new BillOfLadingExport($data), $filename);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($e);
        }
    }

    public function billOfLadingDsv(Request $request, $id)
    {
        $data['type'] = 'error';
        try {
            $data['export'] = DB::table('mbmcomm.export_master as a')

                ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
                ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
                ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')

                ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                ->leftJoin('mr_buyer as g', 'f.mr_buyer_id', '=', 'g.b_id')
                ->leftJoin('bank as m', 'b.lc_open_bank_id', '=', 'm.id')
                ->leftJoin('bank_branch as n', 'b.lc_bank_branch_id', '=', 'n.id')

                ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

                ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
                ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
                ->leftJoin('country_dc_code as k', 'a.country_dccode_id', '=', 'k.id')
                // ->leftJoin('cm_sales_contract as l', 'a.cm_sales_contract_id', '=', 'l.id')

                ->leftJoin('mbmcomm.cm_warehouse_address as o', 'a.warehouse_address_id', '=', 'o.id')
                ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
                ->leftJoin('mbmcomm.stuffing_location as sl', 'a.staffing_location', '=', 'sl.id')
                ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
                ->leftJoin('mbmcomm.setup_inco_term as itm', 'a.inco_term_id', '=', 'itm.id')
                ->select(
                    'a.id','a.buyer_id','a.country_id',
                    'a.cm_sales_contract_id',
                    'a.total_invoice_value',
                    'a.invoice_no',
                    'a.invoice_date',
                    'a.exp_no',
                    'a.exp_date',
                    'a.shipping_bill_no',
                    'a.shipping_bill_date',
                    'a.fabric_description',
                    'a.garment_description',
                    'a.fcr_no',
                    'a.voyage',
                    'a.mother_vessel',
                    'a.mother_voyage_no',
                    'a.feeder_vessel',
                    'a.feeder_voyage_no',
                    'a.notify_party_id',
                    'a.notify_party_contact_id',
                    'a.ship_mode_id',
                    'sl.address as staffing_location',
                    'a.feeder_mode',
                    'a.vessel_sail',
                    'ed.delivery_address',
                    'a.bl_no',
                    'a.port_of_loading',
                    'a.forwarder_name',
                    'a.elc_no as lc_contract_no',
                    'a.elc_date as contract_issue_date',
                    'a.lc_type',
                    'c.hr_unit_name',
                    'c.hr_unit_address',
                    'e.ship_company_name',
                    // 'g.b_name',
                    // 'g.b_id',
                    'h.cnt_name',
                    'f.road',
                    'f.city',
                    'f.zip',
                    'f.address',
                    'j.port_name',
                    'k.dc_code',
                    // 'm.bank_name',
                    // 'n.address as bank_branch_address',
                    DB::raw("COALESCE(n.branch_name,leanbb.branch_name) as bank_branch_name"),
                    DB::raw("COALESCE(n.address,leanbb.address) as bank_branch_address"),
                    DB::raw("COALESCE(m.bank_name,leanb.bank_name) as bank_name"),
                    DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                    DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as b_id"),
                    'a.warehouse_address_id',
                    'o.warehouse_address',
                    'cr.currency_symbol',
                    'itm.name as incoterm',
                )
                ->where('a.id', $id)
                ->first();
            $data['export']->custom_code = DB::table('mr_port')->where('port_name', $data['export']->port_of_loading)->first()->custom_code ?? null;
            $notify_party = DB::table('mr_buyer_notify_parties as a')
                ->leftJoin('mr_buyer as b', 'a.mr_buyer_id', '=', 'b.b_id')
                ->leftJoin('mr_country as c', 'a.country_id', '=', 'c.cnt_id')
                ->select(
                    'a.name',
                    'a.contact_no',
                    'a.address',
                    'b.b_name',
                    'c.cnt_name'
                )
                ->where('id', $data['export']->notify_party_id)
                ->get();
            $data['export']->notify_party = $notify_party;

            $also_notify_id = explode(",", $data['export']->notify_party_contact_id);

            $also_notify_party = DB::table('mr_notify_party_contacts as a')

                ->select(
                    'a.name',
                    'a.contact_no',
                    'a.address',

                )
                ->whereIn('id', $also_notify_id)
                ->get();
            $data['export']->also_notify_party = $also_notify_party;

            $export_po = DB::table('mbmcomm.export_child_po_info as a')
                ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
                ->leftJoin('mbmcomm.garment_hs_code as e', 'a.hs_code_id', '=', 'e.id')
                ->leftJoin('mr_material_color as f', 'd.clr_id', '=', 'f.clr_id')
                ->select(
                    'a.carton_qty',
                    'a.po_qty',
                    'a.inv_qty',
                    'a.gross_weight',
                    'a.cbm',
                    'a.garment_description',
                    'c.stl_no as material',
                    'd.po_no',
                    'd.remarks',
                    'd.po_type',
                    'e.hs_code',
                    'd.clr_id',
                    'f.clr_name'
                )
                ->where('a.export_master_id', $id)
                ->get();
            collect($export_po)->map(function ($q) {
                $q->remarks = $q->po_type == 'ppk' ? $q->remarks : $q->clr_name;
                return $q;
            });
            $data['export']->po_info = $export_po;
            $hs_code = collect($export_po)
                ->pluck('hs_code')
                ->unique()
                ->toArray();
            if (count($hs_code) > 1) {
                $data['export']->hs_code  = $hs_code = implode(", ", $hs_code);
            } else {
                $data['export']->hs_code  = $hs_code = implode("", $hs_code);
            }

            $po_no = collect($export_po)
                ->pluck('po_no')
                ->unique()
                ->toArray();
            if (count($po_no) > 1) {
                $data['export']->po_no  = $po_no = implode(", ", $po_no);
            } else {
                $data['export']->po_no  = $po_no = implode("", $po_no);
            }

            $export_child_container = DB::table('mbmcomm.export_child_container as a')
                ->select(
                    'a.*'
                )
                ->where('a.export_master_id', $id)
                ->get();
            $data['export']->container_no = implode(',', array_column($export_child_container->all(), 'container_no'));
            $data['export']->container_size = implode(',', array_column($export_child_container->all(), 'size'));
            $data['export']->container_sl = implode(',', array_column($export_child_container->all(), 'container_sl'));


            $garment_description =  implode(', ', collect($export_po)->pluck('garment_description')->unique()->all());
            $data['export']->garment_description = $garment_description;

            $total_carton = 0;
            $total_po_qty = 0;
            $total_weight = 0;
            $total_cbm = 0;


            for ($i = 0; $i < sizeof($data['export']->po_info); $i++) {
                $total_carton += $data['export']->po_info[$i]->carton_qty;
                $total_po_qty += $data['export']->po_info[$i]->inv_qty;
                $total_weight += $data['export']->po_info[$i]->gross_weight;
                $total_cbm += $data['export']->po_info[$i]->cbm;
            }
            $data['export']->total_carton = $total_carton;
            $data['export']->total_po_qty = $total_po_qty;
            $data['export']->total_weight = $total_weight;
            $data['export']->total_cbm = $total_cbm;
            $data['export']->exp_no = strval($data['export']->exp_no);
            $data['export']->style_no = implode(', ', array_column($export_po->toArray(), 'material'));

            $data['type'] = 'success';
            // $export = $data;
            if ($request->export == 'excel') {
                $filename = 'Bill_of_lading';
                $filename .= '.xlsx';
                // return view('commercial.export.export_document.bill_of_lading_excel', compact('export'));
                return Excel::download(new BillOfLadingDsvExport($data), $filename);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function billOfLadingHellmann(Request $request, $id)
    {
        $data['type'] = 'error';
        try {
            $data['export'] = DB::table('mbmcomm.export_master as a')

                ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
                ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
                ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
                ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')

                ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
                ->leftJoin('mr_buyer as g', 'f.mr_buyer_id', '=', 'g.b_id')
                ->leftJoin('bank as m', 'b.lc_open_bank_id', '=', 'm.id')
                ->leftJoin('bank_branch as n', 'b.lc_bank_branch_id', '=', 'n.id')

                ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

                ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
                ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
                ->leftJoin('country_dc_code as k', 'a.country_dccode_id', '=', 'k.id')
                // ->leftJoin('cm_sales_contract as l', 'a.cm_sales_contract_id', '=', 'l.id')

                ->leftJoin('mbmcomm.cm_warehouse_address as o', 'a.warehouse_address_id', '=', 'o.id')
                ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
                ->leftJoin('mbmcomm.stuffing_location as sl', 'a.staffing_location', '=', 'sl.id')
                ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
                ->leftJoin('mbmcomm.setup_inco_term as itm', 'a.inco_term_id', '=', 'itm.id')
                ->select(
                    'a.id','a.buyer_id','a.country_id',
                    'a.cm_sales_contract_id',
                    'a.total_invoice_value',
                    'a.invoice_no',
                    'a.invoice_date',
                    'a.exp_no',
                    'a.exp_date',
                    'a.shipping_bill_no',
                    'a.shipping_bill_date',
                    'a.fabric_description',
                    'a.garment_description',
                    'a.fcr_no',
                    'a.voyage',
                    'a.mother_vessel',
                    'a.mother_voyage_no',
                    'a.feeder_vessel',
                    'a.feeder_voyage_no',
                    'a.notify_party_id',
                    'a.notify_party_contact_id',
                    'a.ship_mode_id',
                    'sl.address as staffing_location',
                    'a.feeder_mode',
                    'a.vessel_sail',
                    'ed.delivery_address',
                    'a.bl_no',
                    'a.port_of_loading',
                    'a.forwarder_name',
                    'a.elc_no as lc_contract_no',
                    'a.elc_date as contract_issue_date',
                    'a.lc_type',
                    'c.hr_unit_name',
                    'c.hr_unit_address',
                    'e.ship_company_name',
                    // 'g.b_name',
                    // 'g.b_id',
                    'h.cnt_name',
                    'f.road',
                    'f.city',
                    'f.zip',
                    'f.address',
                    'j.port_name',
                    'k.dc_code',
                    // 'm.bank_name',
                    // 'n.address as bank_branch_address',
                    DB::raw("COALESCE(n.branch_name,leanbb.branch_name) as bank_branch_name"),
                    DB::raw("COALESCE(n.address,leanbb.address) as bank_branch_address"),
                    DB::raw("COALESCE(m.bank_name,leanb.bank_name) as bank_name"),
                    DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                    DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as b_id"),
                    'a.warehouse_address_id',
                    'o.warehouse_address',
                    'cr.currency_symbol',
                    'itm.name as incoterm',
                )
                ->where('a.id', $id)
                ->first();
            $data['export']->custom_code = DB::table('mr_port')->where('port_name', $data['export']->port_of_loading)->first()->custom_code ?? null;
            $notify_party = DB::table('mr_buyer_notify_parties as a')
                ->leftJoin('mr_buyer as b', 'a.mr_buyer_id', '=', 'b.b_id')
                ->leftJoin('mr_country as c', 'a.country_id', '=', 'c.cnt_id')
                ->select(
                    'a.name',
                    'a.contact_no',
                    'a.address',
                    'b.b_name',
                    'c.cnt_name'
                )
                ->where('id', $data['export']->notify_party_id)
                ->get();
            $data['export']->notify_party = $notify_party;

            $also_notify_id = explode(",", $data['export']->notify_party_contact_id);

            $also_notify_party = DB::table('mr_notify_party_contacts as a')

                ->select(
                    'a.name',
                    'a.contact_no',
                    'a.address',

                )
                ->whereIn('id', $also_notify_id)
                ->get();
            $data['export']->also_notify_party = $also_notify_party;

            $export_po = DB::table('mbmcomm.export_child_po_info as a')
                ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
                ->leftJoin('mbmcomm.garment_hs_code as e', 'a.hs_code_id', '=', 'e.id')
                ->leftJoin('mr_material_color as f', 'd.clr_id', '=', 'f.clr_id')
                ->select(
                    'a.carton_qty',
                    'a.po_qty',
                    'a.inv_qty',
                    'a.gross_weight',
                    'a.cbm',
                    'a.garment_description',
                    'c.stl_no as material',
                    'd.po_no',
                    'd.remarks',
                    'd.po_type',
                    'e.hs_code',
                    'd.clr_id',
                    'f.clr_name'
                )
                ->where('a.export_master_id', $id)
                ->get();
            collect($export_po)->map(function ($q) {
                $q->remarks = $q->po_type == 'ppk' ? $q->remarks : $q->clr_name;
                return $q;
            });
            $data['export']->po_info = $export_po;
            $hs_code = collect($export_po)
                ->pluck('hs_code')
                ->unique()
                ->toArray();
            if (count($hs_code) > 1) {
                $data['export']->hs_code  = $hs_code = implode(", ", $hs_code);
            } else {
                $data['export']->hs_code  = $hs_code = implode("", $hs_code);
            }

            $po_no = collect($export_po)
                ->pluck('po_no')
                ->unique()
                ->toArray();
            if (count($po_no) > 1) {
                $data['export']->po_no  = $po_no = implode(", ", $po_no);
            } else {
                $data['export']->po_no  = $po_no = implode("", $po_no);
            }

            $export_child_container = DB::table('mbmcomm.export_child_container as a')
                ->select(
                    'a.*'
                )
                ->where('a.export_master_id', $id)
                ->get();
            $data['export']->container_no = implode(',', array_column($export_child_container->all(), 'container_no'));
            $data['export']->container_size = implode(',', array_column($export_child_container->all(), 'size'));
            $data['export']->container_sl = implode(',', array_column($export_child_container->all(), 'container_sl'));


            $garment_description =  implode(', ', collect($export_po)->pluck('garment_description')->unique()->all());
            $data['export']->garment_description = $garment_description;

            $total_carton = 0;
            $total_po_qty = 0;
            $total_weight = 0;
            $total_cbm = 0;


            for ($i = 0; $i < sizeof($data['export']->po_info); $i++) {
                $total_carton += $data['export']->po_info[$i]->carton_qty;
                $total_po_qty += $data['export']->po_info[$i]->inv_qty;
                $total_weight += $data['export']->po_info[$i]->gross_weight;
                $total_cbm += $data['export']->po_info[$i]->cbm;
            }
            $data['export']->total_carton = $total_carton;
            $data['export']->total_po_qty = $total_po_qty;
            $data['export']->total_weight = $total_weight;
            $data['export']->total_cbm = $total_cbm;
            $data['export']->exp_no = strval($data['export']->exp_no);
            $data['export']->style_no = implode(', ', array_column($export_po->toArray(), 'material'));

            $data['type'] = 'success';
            // $export = $data;
            if ($request->export == 'excel') {
                $filename = 'Bill-of-lading-'. $data['export']->invoice_no;
                $filename .= '.xlsx';
                // return view('commercial.export.export_document.bill_of_lading_excel', compact('export'));
                return Excel::download(new BillOfLadingHellmannExport($data), $filename);
            }
            return response()->json($data);
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }

    public function verifiedGrossMassDownload($id, Request $request)
    {

        $data = DB::table('mbmcomm.export_master as a')
            ->leftJoin('cm_file as f', 'a.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as c', 'f.hr_unit', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->select(
                // 'a.cm_sales_contract_id',
                'a.invoice_no',
                'a.invoice_date',
                'a.exp_no',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.forwarder_name',
                'a.ship_mode_id',
                'a.mother_vessel',
                'c.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_short_name',
                'c.hr_unit_address',
                'c.hr_unit_telephone',
                'c.hr_unit_logo',
                'e.ship_company_name',
            )
            ->where('a.id', $id)
            ->first();

        $signatureImage = '';
        if ($data->hr_unit_id == 2 || $data->hr_unit_id == 8) {
            $signatureImage = '/assets/commercial/images/signature/ceil_zahead.png';
        } else if ($data->hr_unit_id == 1) {
            $signatureImage = '/assets/commercial/images/signature/mbm_zahead.png';
        } else if ($data->hr_unit_id == 4) {
            $signatureImage = '/assets/commercial/images/signature/mbm_fashion_zahead.png';
        } else if ($data->hr_unit_id == 3) {
            $signatureImage = '/assets/commercial/images/signature/aql_zahead.png';
        } else {
            $signatureImage = '';
        }


        $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->leftJoin('mr_purchase_order as b', 'a.mr_purchase_order_id', 'b.po_id')
            ->leftJoin('mbmcomm.cm_vessel_booking_details as c', 'b.po_id', 'c.po_id')
            ->select(
                'a.carton_qty',
                'a.gross_weight',
                'b.po_no',
                'c.booking_no',
                'a.sl_no',
                'c.line_booking_no',
                'c.line_status',
                'a.sl_no'
            )
            ->where('a.export_master_id', $id)
            ->whereNotNull('b.po_no')
            ->get();

            $export_po_info = [];

            foreach ($export_po as $key=>$value)
             {

               if($value->line_status==1)
               {

                    foreach (json_decode($value->line_booking_no) as $key1=>$value1)
                    {
                        if($value->sl_no == $value1->key)
                        {
                            $export_po_info[] =
                            [
                                'carton_qty' => $value->carton_qty,
                                'gross_weight' =>$value->gross_weight,
                                'po_no' =>$value->po_no,
                                'booking_no' =>$value1->value,
                                'sl_no' =>$value->sl_no
                            ];
                        }

                    }
               }
               else
               {
                    $export_po_info[] =
                    [
                        'carton_qty' => $value->carton_qty,
                        'gross_weight' =>$value->gross_weight,
                        'po_no' =>$value->po_no,
                        'booking_no' =>$value->booking_no,
                        'sl_no' =>$value->sl_no
                    ];
               }
             }


        // dd($export_po_info);

        $currentDate = date('d-M-y');
        $total_cartons = collect($export_po_info)->sum('carton_qty');
        $gross_weight = collect($export_po_info)->sum('gross_weight');

        // return view('commercial.export.export_document.verified_gross_mass',compact('data','total_cartons','gross_weight'));
        //  return PDF::loadView('commercial.export.export_document.verified_gross_mass',compact('data','total_cartons','gross_weight'))->download('vgm.pdf');

        if ($request['type'] == 'apl_vgm') {
            $pdf = PDF::loadView('commercial.export.export_data.vgm-pdf', compact('data', 'export_po_info', 'currentDate', 'signatureImage', 'gross_weight'))->download('apl_vgm.pdf');
        }
        if ($request['type'] == 'vgm') {

            // return view('commercial.export.export_document.verified_gross_mass',compact('data','total_cartons','gross_weight'));
            return PDF::loadView('commercial.export.export_document.verified_gross_mass', compact('data', 'total_cartons', 'gross_weight'))->stream('vgm.pdf');
        }
    }

    public function createChallanJournal($data, $accountInfo, $request)
    {
        // account journal
        $journalInfo = [];
        $buyer = buyer_by_id();
        $systemExchangeRates = $this->financeService->current_exchange_rate('USD');
        $exchangeRateId = $systemExchangeRates->id;
        $exchangeRate = $systemExchangeRates->rate;
        // dd($exchangeRate);
        if($accountInfo['des'] == 'GITE to COGS'){

            $getChildPo = DB::table('mbmcomm.export_child_po_info')->select('id', 'mr_order_entry_order_id', 'inv_qty')->where('export_master_id', $data->id)->get();
            $ordIds = array_column($getChildPo->toArray(), 'mr_order_entry_order_id');
            $washPrice = DB::table('mr_order_operation_n_cost')
                ->whereIn('mr_order_entry_order_id', $ordIds)
                ->where('mr_operation_opr_id', 9)
                ->pluck('unit_price', 'mr_order_entry_order_id');

            $ordBomData = DB::table('mr_order_bom_costing_booking')
                ->select('id', 'order_id', 'issue_price', DB::raw('FORMAT((((consumption / 100) * extra_percent) + consumption) * precost_unit_price, 4) as unit_cost'))
                ->whereIn('order_id', $ordIds)
                ->where('issue_flag', 1)
                ->get();

            $ordWisePrice = collect($ordBomData)->groupBy('order_id', true)
                ->map(function($q, $ordKey)use($washPrice, $exchangeRate){
                    $price = collect($q)->sum('issue_price')??0;
                    // wash cost
                    $washPrice = $washPrice[$ordKey]??0;
                    if($washPrice > 0){
                        $washPrice = number_format($washPrice * $exchangeRate, 3, '.', '');
                        $price += $washPrice;
                    }
                    return $price;
                });

            $totalAmount = 0;
            foreach ($getChildPo as $key => $value) {
                $qty = $value->inv_qty??0;
                $fob = $ordWisePrice[$value->mr_order_entry_order_id]??0;
                $poFob = $fob*$qty;
                $totalAmount += $poFob;
            }
            $journalInfo['price'] = $totalAmount;
        }else{
            $journalInfo['price'] = $data->total_invoice_value;
        }
        // dd($journalInfo);
        $journalInfo['debit_account_id'] = $accountInfo['debit_account_id'];
        $journalInfo['credit_account_id'] = $accountInfo['credit_account_id'];
        $journalInfo['details_id'] = $data->id;
        $journalInfo['name'] = 'Export';
        $journalInfo['des'] = $accountInfo['des'];
        // get unit by file id
        $unit_id = DB::table('cm_file')->where('id', $data->file_id)->pluck('hr_unit')->first();
        if($unit_id == null){
            $data['type'] = 'error';
            $data['message'] = 'This File '.$data->file_id.' id unit not found, Please contract IT team';
            return $data;
        }
        $costCenter = $this->financeService->cost_center_by_unit_dept($unit_id, 56); // 56 = commercial department
        if($costCenter == null){
            $data['type'] = 'error';
            $data['message'] = 'This Unit '.$unit_id.' and Department commercial cost center not found, Please contract Finance/IT team';
            return $data;
        }
        $costCenterId = $costCenter->id;
        $companyId = $costCenter->company_id??0;
        $journalInfo['item_details'] = [
            [
                'key' => 'Buyer',
                'value' => $buyer[$data->buyer_id]->b_name??''
            ],[
                'key' => 'Invoice No',
                'value' => $data->invoice_no??''
            ],[
                'key' => 'Invoice Date',
                'value' => $data->invoice_date??''
            ],[
                'key' => 'ELC No',
                'value' => $data->elc_no??''
            ],[
                'key' => 'ELC Date',
                'value' => $data->elc_date??''
            ],[
                'key' => 'Export No',
                'value' => $data->exp_no??''
            ],[
                'key' => 'Export Date',
                'value' => $data->exp_date??''
            ],[
                'key' => 'Item',
                'value' => $data->item??''
            ],[
                'key' => 'BL No',
                'value' => $data->bl_no??''
            ],[
                'key' => 'BL Date',
                'value' => date('d-M-y',strtotime($data->bl_date))??''
            ]
        ];

        if($accountInfo['des'] == 'GITE to COGS'){
            $total_amount = number_format($journalInfo['price'], 2, '.', '');
        }else{
            $total_amount = number_format($journalInfo['price'] * $exchangeRate, 2, '.', '');
        }
        $json_details = $journalInfo['item_details'];
        $item_data = [];
        $json_data = (object)[
            'source_point' => $journalInfo['des'],
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $data->id,
            'subject_type' => 'mbmcomm.export_master',
        ];
        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $journalInfo['debit_account_id'],
            'debit' => $total_amount,
            'credit' => 0,
            'narration' => '',
            'type' => 'mbmcomm.export_master',
            'source' => $data->id,
        ]);

        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $journalInfo['credit_account_id'],
            'debit' => 0,
            'credit' => $total_amount,
            'narration' => '',
            'type' => 'mbmcomm.export_master',
            'source' => $data->id,
        ]);
        // check already exists or not
        /*$checkJournal = $this->financeService->checkLedgerEntries($data->id, 'mbmcomm.export_master', $journalInfo['des']);
        if($checkJournal == null){
            $result = $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, 0, $json_data);
        }else{
            return 'error';
        }*/
        $result = $this->financeService->saveLedgerEntries(5, ($data->bl_date ? date('Y-m-d H:i:s',strtotime($data->bl_date)) : date('Y-m-d H:i:s')), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data);
        if($accountInfo['des'] == 'GITE to COGS'){
            $default_coa = accountDefaultSettings();
            $accountInfo['debit_account_id'] = $default_coa['tre_acc_id'];
            $accountInfo['credit_account_id'] = $default_coa['re_acc_id'];
            $accountInfo['des'] = 'TRE to RE';
            $this->createChallanJournal($data, $accountInfo, $request);
        }
    }


}
