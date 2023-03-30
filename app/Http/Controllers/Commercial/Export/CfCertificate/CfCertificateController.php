<?php

namespace App\Http\Controllers\Commercial\Export\CfCertificate;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB,Validator;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Export\CfForwarding;


class CfCertificateController extends Controller
{
    //
    public function index()
    {
        $exports = DB::table('mbmcomm.export_master')
        ->select('invoice_no','cf_forwarding_id')
        ->whereNotNull('cf_forwarding_id')
        ->get()
        ->groupBy('cf_forwarding_id');

        $data['cf_certificate'] = collect(DB::table('mbmcomm.cf_forwarding as e')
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

       return view('commercial.export.cf_certificate.index', compact('data'));
    }

    public function store(Request $request)
    {

        $data['status'] = false;
        DB::beginTransaction();
        try {


            $invoice = collect($request->invoices)->first();

            $cf_forwarding = CfForwarding::create([
                'code' => date('ymdHis'),
                'branch_id' => $invoice['branch_id'],
                'bank_id' => $invoice['bank_id'],
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ]);

            if($cf_forwarding)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['cf_forwarding_id'=>$cf_forwarding->id]);
            }

            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','cf_forwarding_id')
            ->where('cf_forwarding_id', $cf_forwarding->id)
            ->get();

            $collection = DB::table('mbmcomm.cf_forwarding as e')
            ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
            ->leftJoin('bank_branch as bb', 'e.branch_id', '=', 'bb.id')
            ->select('e.*', 'bb.branch_name',
           'b.bank_name',)
            ->where('e.id', $cf_forwarding->id)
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
            ->where('cf_forwarding_id', $request->id)
            ->pluck('id')
            ->unique()
            ->filter()
            ->all();

         $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
         $selectDiffArray = array_diff($exportMasterArray,$selectInvoiceArray);

            $invoice = collect($request->invoices)->first();
            $cf_forwarding = CfForwarding::find($request->id)->update([
                'branch_id' => $invoice['branch_id'],
                'bank_id' => $invoice['bank_id'],
                'updated_by'=>auth()->user()->id,
                'updated_at'=>date('Y-m-d H:i:s'),
            ]);
            if($cf_forwarding)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['cf_forwarding_id'=>$request->id]);
            }
            if($selectDiffArray)
            {
                ExportMaster::whereIn('id',$selectDiffArray)->update(['cf_forwarding_id'=>null]);
            }

            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','cf_forwarding_id')
            ->where('cf_forwarding_id',$request->id)
            ->get();

            $collection = DB::table('mbmcomm.cf_forwarding as e')
            ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
            ->leftJoin('bank_branch as bb', 'e.branch_id', '=', 'bb.id')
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
        ->join('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->join('cm_file as fi', 'b.file_no_id', '=', 'fi.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->select(
            'a.id',
            'a.invoice_no',
             DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no',
             DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
            'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
            'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
            'b.mr_buyer_b_id',
            'h.cnt_name',
            'b.lc_bank_branch_id as branch_id',
            'btb_bnk.bank_name as lc_issue_bank',
            'lean_bnk.id as bank_id',
            'lean_bnk.bank_name as negotiating_bank',
            'fi.id as file_id',
            'fi.file_no as file_no',
            'ssm.shipping_mode_name',
            'a.ship_mode',
            'a.eta_destination_date',
            'a.bl_no',
        )
        ->where('a.cf_forwarding_id', $id)
        ->get();
        return response()->json($invoices);
    }

    public function view(int $id)
    {
            $data = DB::table('mbmcomm.export_master as a')
            ->join('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->join('cm_file as fi', 'b.file_no_id', '=', 'fi.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
            ->select(
                'a.id',
                'a.invoice_no',
                 DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no',
                 DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
                'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'b.lc_bank_branch_id as branch_id',
                'btb_bnk.bank_name as lc_issue_bank',
                'lean_bnk.id as bank_id',
                'lean_bnk.bank_name as negotiating_bank',
                'fi.id as file_id',
                'fi.file_no as file_no',
                'ssm.shipping_mode_name',
                'a.ship_mode',
                'a.eta_destination_date',
                'a.bl_no',DB::raw('DATE_FORMAT(a.bl_date,"%d-%b-%Y") as bl_date'),
            )
            ->where('a.cf_forwarding_id', $id)
            ->get();

         return response()->json($data);
    }

    public function invoice_list(string $search_text)
    {
        $invoices = DB::table('mbmcomm.export_master as a')
        ->join('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->join('cm_file as fi', 'b.file_no_id', '=', 'fi.id')
        ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
        ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->select(
            'a.id',
                'a.invoice_no',
                 DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no',
                 DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
                'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'b.lc_bank_branch_id as branch_id',
                'btb_bnk.bank_name as lc_issue_bank',
                'lean_bnk.id as bank_id',
                'lean_bnk.bank_name as negotiating_bank',
                'fi.id as file_id',
                'fi.file_no as file_no',
                'ssm.shipping_mode_name',
                'a.ship_mode',
                'a.eta_destination_date',
                'a.bl_no',
        )
        ->where('a.invoice_no', "LIKE", "%{$search_text}%")
        ->whereNull('a.cf_forwarding_id')
        ->orderBy('a.invoice_no', 'asc')
        ->get();
        return response()->json($invoices);
    }
}
