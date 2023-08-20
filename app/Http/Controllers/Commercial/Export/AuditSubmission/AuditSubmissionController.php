<?php

namespace App\Http\Controllers\Commercial\Export\AuditSubmission;

use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Export\AuditSubmission;
use App\Exports\Commercial\AuditSubmissionExport;
use DB,Excel;
use Illuminate\Http\Request;

class AuditSubmissionController extends Controller
{
    //
    public function index()
    {
        $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no', 'audit_submit_id')
            ->whereNotNull('audit_submit_id')
            ->get()
            ->groupBy('audit_submit_id');

        $data['audit_submission'] = collect(DB::table('mbmcomm.export_audit_submission')
                ->orderByDesc('id')
                ->get())->map(function ($q) use ($exports) {
            $export = isset($exports[$q->id]) ? $exports[$q->id] : "";
            $q->invoice_no = collect($export)->count() > 0 ? implode(', ', collect($export)->pluck('invoice_no')->all()) : "";
            return $q;
        });

        $data['date'] = date('Y-m-d');
        return view('commercial.export.audit_submission.index', compact('data'));
    }

    public function store(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $invoice = collect($request->invoices)->first();
            $audit_submission = AuditSubmission::create([
                'code' => date('ymdHis'),
                'total_expenses' => $request->total_expenses,
                'total_freight_receive' => $request->total_freight_receive,
                'over_freight_receive' => $request->over_freight_receive,
                'per_pcs_expenses' => $request->per_pcs_expenses,
                'date' => $request->date,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            if ($audit_submission) {
                ExportMaster::whereIn('id', collect($request->invoices)->pluck('id')->all())->update(['audit_submit_id' => $audit_submission->id]);
            }

            $exports = DB::table('mbmcomm.export_master')
                ->select('invoice_no', 'audit_submit_id')
                ->where('audit_submit_id', $audit_submission->id)
                ->get();

            $collection = DB::table('mbmcomm.export_audit_submission')
                ->where('id', $audit_submission->id)
                ->first();

            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ', collect($exports)->pluck('invoice_no')->all()) : "";

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function update(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {

            $exportMasterArray = DB::table('mbmcomm.export_master')
                ->where('audit_submit_id', $request->id)
                ->pluck('id')
                ->unique()
                ->filter()
                ->all();

            $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
            $selectDiffArray = array_diff($exportMasterArray, $selectInvoiceArray);

            $invoice = collect($request->invoices)->first();
            $auditSubmission = AuditSubmission::find($request->id)->update([
                'total_expenses' => $request->total_expenses,
                'total_freight_receive' => $request->total_freight_receive,
                'over_freight_receive' => $request->over_freight_receive,
                'per_pcs_expenses' => $request->per_pcs_expenses,
                'date' => $request->date,
                'updated_by' => auth()->user()->id,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($auditSubmission) {
                ExportMaster::whereIn('id', collect($request->invoices)->pluck('id')->all())->update(['audit_submit_id' => $request->id]);
            }
            if ($selectDiffArray) {
                ExportMaster::whereIn('id', $selectDiffArray)->update(['audit_submit_id' => null]);
            }

            $exports = DB::table('mbmcomm.export_master')
                ->select('invoice_no', 'audit_submit_id')
                ->where('audit_submit_id', $request->id)
                ->get();

            $collection = DB::table('mbmcomm.export_audit_submission')
                ->where('id', $request->id)
                ->first();

            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ', collect($exports)->pluck('invoice_no')->all()) : "";

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';
            $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
        ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')

        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
        ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.ud_master as ud', 'b.file_no_id', '=', 'ud.file_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'f.country_id', '=', 'h.cnt_id')
        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
        ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
        ->leftJoin('mbmcomm.setup_inco_term as it', 'a.inco_term_id', '=', 'it.id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
        ->leftJoin('mbmcomm.cm_warehouse_address as wa', 'a.warehouse_address_id', '=', 'wa.id')
        ->leftJoin('mbmcomm.cm_shipping_documents as sd', 'a.cm_shipping_documents_id', '=', 'sd.id')
        ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
        ->leftJoin('users as user', 'a.created_by', '=', 'user.id')
        ->leftJoin('hr_as_basic_info as info', 'user.associate_id', '=', 'info.associate_id')
        ->leftJoin('hr_designation as designation', 'info.as_designation_id', '=', 'designation.hr_designation_id')
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
                DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
                DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
                DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                'a.shipping_bill_no',
                'a.port_of_loading',
                'ed.delivery_address',
                DB::raw('DATE_FORMAT(a.shipping_bill_date,"%d-%m-%Y") as shipping_bill_date'),
                'a.item',
                'a.fabric_description',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.notify_party_contact_id',
                'a.ship_mode_id',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'des.cnt_name as country_name',
                'f.road',
                'g.b_shortname',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'file.file_no as file_no',
                'it.name as incoterm',
                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'e.short_name as shipping_company_name',
                'np.address as np_address', 'cr.currency_name', 'cr.currency_symbol', 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code', 'wa.warehouse_address', 'a.warehouse_address_id', 'a.feeder_amount', 'a.feeder_dollar_amount', 'a.freight_rcv_usd', 'a.feeder_exc_rate', 'a.feeder_vessel', 'a.mother_vessel', 'a.feeder_mode', 'a.etd_hub_date', 'a.ship_mode', 'a.mother_voyage_no', 'a.feeder_voyage_no', 'a.eta_feeder', 'a.etd_feeder', 'a.eta_destination_date',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'), 'a.size_group_status', 'a.country_id',
                'ud.ud_no', DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'), 'sd.documents_address', 'a.inspection_charge', 'a.total_discount_amount', 'a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'), 'a.elc_no', DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'), DB::raw('a.total_invoice_qty*a.freight_rcv_usd as total_freight_rcv')
            )
            ->where('a.audit_submit_id', $id)
            ->get();
        return response()->json($invoices);
    }

    public function view(Request $request,int $id)
    {

        $data = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
        ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')

        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
        ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.ud_master as ud', 'b.file_no_id', '=', 'ud.file_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'f.country_id', '=', 'h.cnt_id')
        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
        ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
        ->leftJoin('mbmcomm.setup_inco_term as it', 'a.inco_term_id', '=', 'it.id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
        ->leftJoin('mbmcomm.cm_warehouse_address as wa', 'a.warehouse_address_id', '=', 'wa.id')
        ->leftJoin('mbmcomm.cm_shipping_documents as sd', 'a.cm_shipping_documents_id', '=', 'sd.id')
        ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
        ->leftJoin('users as user', 'a.created_by', '=', 'user.id')
        ->leftJoin('hr_as_basic_info as info', 'user.associate_id', '=', 'info.associate_id')
        ->leftJoin('hr_designation as designation', 'info.as_designation_id', '=', 'designation.hr_designation_id')
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
                DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
                DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
                DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                'a.shipping_bill_no',
                'a.port_of_loading',
                'ed.delivery_address',
                DB::raw('DATE_FORMAT(a.shipping_bill_date,"%d-%m-%Y") as shipping_bill_date'),
                'a.item',
                'a.fabric_description',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.notify_party_contact_id',
                'a.ship_mode_id',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'e.short_name as shipping_company_name',
                'g.b_shortname',
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'des.cnt_name as country_name',
                'f.road',
                'f.city',
                'f.zip',
                'a.audit_submit_id',
                'f.address',
                'j.port_name',
                'file.file_no as file_no',
                'it.name as incoterm',
                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'np.address as np_address', 'cr.currency_name', 'cr.currency_symbol', 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code', 'wa.warehouse_address', 'a.warehouse_address_id', 'a.feeder_amount', 'a.feeder_dollar_amount', 'a.freight_rcv_usd', 'a.feeder_exc_rate', 'a.feeder_vessel', 'a.mother_vessel', 'a.feeder_mode', 'a.etd_hub_date', 'a.ship_mode', 'a.mother_voyage_no', 'a.feeder_voyage_no', 'a.eta_feeder', 'a.etd_feeder', 'a.eta_destination_date',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'), 'a.size_group_status', 'a.country_id',
                'ud.ud_no', DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'), 'sd.documents_address', 'a.inspection_charge', 'a.total_discount_amount', 'a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'), 'a.elc_no', DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'), DB::raw('a.total_invoice_qty*a.freight_rcv_usd as total_freight_rcv')
            )
            ->where('a.audit_submit_id', $id)
            ->get();

            if ($request['type']=='excel') {
                $filename = 'audit_submission_Report('.date('d-m-y').').xlsx';
                return Excel::download(new AuditSubmissionExport($data), $filename);
            }

        return response()->json($data);
    }

    public function invoice_list(string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
        ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')

        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

        ->leftJoin('cm_file as file', 'a.file_id', '=', 'file.id')
        ->leftJoin('hr_unit as c', 'file.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.ud_master as ud', 'b.file_no_id', '=', 'ud.file_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'f.country_id', '=', 'h.cnt_id')
        ->leftJoin('mr_country as des', 'a.country_id', '=', 'des.cnt_id')
        ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
        ->leftJoin('mbmcomm.setup_inco_term as it', 'a.inco_term_id', '=', 'it.id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('country_dc_code as dc', 'a.country_dccode_id', '=', 'dc.id')
        ->leftJoin('mbmcomm.cm_warehouse_address as wa', 'a.warehouse_address_id', '=', 'wa.id')
        ->leftJoin('mbmcomm.cm_shipping_documents as sd', 'a.cm_shipping_documents_id', '=', 'sd.id')
        ->leftJoin('mbmcomm.cm_export_delivery_address as ed', 'a.delivery_address_id', '=', 'ed.id')
        ->leftJoin('users as user', 'a.created_by', '=', 'user.id')
        ->leftJoin('hr_as_basic_info as info', 'user.associate_id', '=', 'info.associate_id')
        ->leftJoin('hr_designation as designation', 'info.as_designation_id', '=', 'designation.hr_designation_id')
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
                DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as lc_open_bank_id"),
                DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
                DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
                DB::raw("COALESCE(g.b_name,buyer.b_name) as b_name"),
                DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                'a.shipping_bill_no',
                'a.port_of_loading',
                'ed.delivery_address',
                DB::raw('DATE_FORMAT(a.shipping_bill_date,"%d-%m-%Y") as shipping_bill_date'),
                'a.item',
                'a.fabric_description',
                'a.garment_description',
                'a.fcr_no',
                'a.voyage',
                'a.notify_party_contact_id',
                'a.ship_mode_id',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'e.short_name as shipping_company_name',

                'g.b_shortname',
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'des.cnt_name as country_name',
                'f.road',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'file.file_no as file_no',
                'it.name as incoterm',

                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'np.address as np_address', 'cr.currency_name', 'cr.currency_symbol', 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code', 'wa.warehouse_address', 'a.warehouse_address_id', 'a.feeder_amount', 'a.feeder_dollar_amount', 'a.freight_rcv_usd', 'a.feeder_exc_rate', 'a.feeder_vessel', 'a.mother_vessel', 'a.feeder_mode', 'a.etd_hub_date', 'a.ship_mode', 'a.mother_voyage_no', 'a.feeder_voyage_no', 'a.eta_feeder', 'a.etd_feeder', 'a.eta_destination_date',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'), 'a.size_group_status', 'a.country_id',
                'ud.ud_no', DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'), 'sd.documents_address', 'a.inspection_charge', 'a.total_discount_amount', 'a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'), 'a.elc_no', DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date'), DB::raw('a.total_invoice_qty*a.freight_rcv_usd as total_freight_rcv')
            )
            ->where('a.invoice_no', "LIKE", "%{$search_text}%")
            ->whereIn('a.country_id', [38, 142])
            ->whereNull('a.audit_submit_id')
            ->whereNotNull('a.ex_factory_date')
            ->whereIn('a.lc_type',[1,2])//1=Sales Contract,2=ELC
            ->orderBy('a.invoice_no', 'asc')
            ->get();

        return response()->json($invoices);
    }
}
