<?php

namespace App\Http\Controllers\Commercial\Export\CifCpt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Export\CifCptMaster;
use App\Models\Commercial\ExportMaster;
use DB;

class CifCptController extends Controller
{
    public function index()
    {

        $exports = DB::table('mbmcomm.export_master')
        ->select('invoice_no','cif_cpt_master_id')
        ->whereNotNull('cif_cpt_master_id')
        ->get()
        ->groupBy('cif_cpt_master_id');


        $data['cifCptCertificate'] = collect(DB::table('mbmcomm.cif_cpt_master as e')
        ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
        ->leftJoin('bank_branch as bb', 'e.branch_id', '=', 'bb.id')
        ->select('e.*', 'bb.branch_name',
        'b.bank_name',)
        ->orderByDesc('e.id')
        ->get())->map(function($q) use ($exports){
            $export = isset($exports[$q->id]) ? $exports[$q->id]  : "";
            $q->invoice_no = collect($export)->count() > 0 ? implode(', ',collect($export)->pluck('invoice_no')->all()) : "";
            return $q;
        });

        return view('commercial.export.cif_cpt.index', compact('data'));
    }

    public function store(Request $request)
    {

        $data['status'] = false;
        DB::beginTransaction();
        try {

            $invoice = collect($request->invoices)->first();

            $cifCptMaster = CifCptMaster::create([
                'code' => date('ymdHis'),
                'branch_id' => $invoice['branch_id'],
                'bank_id' => $invoice['bank_id'],
                'type' => $request->type,
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ]);

            if($cifCptMaster)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['cif_cpt_master_id'=>$cifCptMaster->id]);
            }

            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','cif_cpt_master_id')
            ->where('cif_cpt_master_id', $cifCptMaster->id)
            ->get();

            $collection = DB::table('mbmcomm.cif_cpt_master as e')
            ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
            ->join('bank_branch as bb', 'e.branch_id', '=', 'bb.id')
            ->select('e.*', 'bb.branch_name','b.bank_name',)
            ->where('e.id', $cifCptMaster->id)
            ->first();

            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ',collect($exports)->pluck('invoice_no')->all()) : "";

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
            ->where('cif_cpt_master_id', $request->id)
            ->pluck('id')
            ->unique()
            ->filter()
            ->all();

         $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
         $selectDiffArray = array_diff($exportMasterArray,$selectInvoiceArray);

            $invoice = collect($request->invoices)->first();
            $cifCptMaster = CifCptMaster::find($request->id)->update([
                'branch_id' => $invoice['branch_id'],
                'bank_id' => $invoice['bank_id'],
                'type' => $request->type,
                'updated_by'=>auth()->user()->id,
                'updated_at'=>date('Y-m-d H:i:s'),
            ]);
            if($cifCptMaster)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['cif_cpt_master_id'=>$request->id]);
            }
            if($selectDiffArray)
            {
                ExportMaster::whereIn('id',$selectDiffArray)->update(['cif_cpt_master_id'=>null]);
            }

            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','cif_cpt_master_id')
            ->where('cif_cpt_master_id',$request->id)
            ->get();

            $collection = DB::table('mbmcomm.cif_cpt_master as e')
            ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
            ->join('bank_branch as bb', 'e.branch_id', '=', 'bb.id')
            ->select('e.*', 'bb.branch_name',
            'b.bank_name',)
            ->where('e.id', $request->id)
            ->first();
            $collection->invoice_no = collect($exports)->count() > 0 ? implode(', ',collect($exports)->pluck('invoice_no')->all()) : "";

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
        ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')
        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')

        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')

        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

        ->select(
            'a.id',
            'a.invoice_no',
             DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no',
             DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
             DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
             DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
             DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
             DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
             DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
             DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as bank_id"),
             DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
             DB::raw("COALESCE(lean_bnk.short_code,leanb.short_code) as negotiating_bank"),
             DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
             DB::raw("COALESCE(b.lc_bank_branch_id,elc.lean_bank_branch_id) as branch_id"),
            'a.ship_mode_id',
            'a.bank_bill_no as bill_no',
            'a.total_invoice_qty',
            'a.total_invoice_value',
            'a.cif_cpt_master_id',
            'c.hr_unit_id',
            'c.hr_unit_name',
            'c.hr_unit_address',
            'c.hr_unit_short_name',
            'c.hr_unit_logo',
            'c.hr_unit_telephone',
            'e.ship_company_name',
            'h.cnt_name',
            'fi.id as file_id',
            'fi.file_no as file_no',
            'ssm.shipping_mode_name',
            'a.ship_mode',
            'a.eta_destination_date',
            'a.bl_no',
            'e.ship_company_name as forwarder_name','e.license_no',DB::raw("DATE_FORMAT(bl_date,'%d-%b-%y') as bl_date"),
                'a.feeder_dollar_amount as freight_charge_usd','a.feeder_amount as freight_charge_bdt'
        )
        ->where('a.cif_cpt_master_id', $id)
        ->get();
        return response()->json($invoices);
    }

    public function view(int $id)
    {
            $data = DB::table('mbmcomm.export_master as a')
            ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')
            ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
            ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.cif_cpt_master as cm','a.cif_cpt_master_id', '=', 'cm.id')
            ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
            ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
            ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
            ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
            ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')
            ->leftJoin('mbmcomm.export_forwarder as ef', 'a.forwarder_id', '=', 'ef.id')
            ->select(
                'a.id',
                'a.invoice_no',
                 DB::raw('DATE_FORMAT(a.invoice_date,"%d-%b-%y") as invoice_date'),
                'a.exp_no',
                 DB::raw('DATE_FORMAT(a.exp_date,"%d-%b-%y") as exp_date'),
                 DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
                 DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
                 DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
                 DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
                 DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
                 DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as bank_id"),
                 DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
                 DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
                 DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
                 DB::raw("COALESCE(b.lc_bank_branch_id,elc.lean_bank_branch_id) as branch_id"),
                'a.ship_mode_id',
                'a.bank_bill_no as bill_no',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'a.cif_cpt_master_id',
                'c.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_short_name',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'h.cnt_name',
                'fi.id as file_id',
                'fi.file_no as file_no',
                'ssm.shipping_mode_name',
                'a.ship_mode',
                'cm.type',
                'a.eta_destination_date',
                DB::raw("COALESCE(ef.name,a.forwarder_name) as forwarder_name"),
                'ef.license_no','e.ship_company_name',
                'a.mbl_no',DB::raw("DATE_FORMAT(mbl_date,'%d-%b-%y') as mbl_date"),
                'a.bl_no',DB::raw("DATE_FORMAT(bl_date,'%d-%b-%y') as bl_date"),
                'a.feeder_dollar_amount as freight_charge_usd','a.feeder_amount as freight_charge_bdt'
            )
            ->where('a.cif_cpt_master_id', $id)
            ->get();

         return response()->json($data);
    }

    public function invoice_list(string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
        ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')
        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')

        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')

        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->leftJoin('bank as buyerb', 'elc.buyer_bank_id', '=', 'buyerb.id')
        ->leftJoin('bank_branch as buyerbb', 'elc.buyer_bank_branch_id', '=', 'buyerbb.id')
        ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

        ->select(
            'a.id',
            'a.invoice_no',
             DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no',
             DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
             DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
             DB::raw("COALESCE(bbb.address,buyerbb.address) as buyer_bank_branch_address"),
             DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
             DB::raw("COALESCE(lbb.address,leanbb.address) as lc_bank_branch_address"),
             DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
             DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as bank_id"),
             DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
             DB::raw("COALESCE(lean_bnk.short_code,leanb.short_code) as negotiating_bank"),
             DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
             DB::raw("COALESCE(b.lc_bank_branch_id,elc.lean_bank_branch_id) as branch_id"),
            'a.ship_mode_id',
            'a.bank_bill_no as bill_no',
            'a.total_invoice_qty',
            'a.total_invoice_value',
            'a.cif_cpt_master_id',
            'c.hr_unit_id',
            'c.hr_unit_name',
            'c.hr_unit_address',
            'c.hr_unit_short_name',
            'c.hr_unit_logo',
            'c.hr_unit_telephone',
            'e.ship_company_name',
            'h.cnt_name',
            'fi.id as file_id',
            'fi.file_no as file_no',
            'ssm.shipping_mode_name',
            'a.ship_mode',
            'a.eta_destination_date',
            'a.bl_no',
            'e.ship_company_name as forwarder_name','e.license_no',DB::raw("DATE_FORMAT(bl_date,'%d-%b-%y') as bl_date"),
                'a.feeder_dollar_amount as freight_charge_usd','a.feeder_amount as freight_charge_bdt'
        )
        ->where('a.invoice_no', "LIKE", "%{$search_text}%")
        ->whereNull('a.cif_cpt_master_id')
        ->whereNotNull('a.ex_factory_date')
        ->whereIn('a.lc_type',[1,2])//1=Sales Contract,2=ELC
        ->orderBy('a.invoice_no', 'asc')
        ->get();
        return response()->json($invoices);
    }

}
