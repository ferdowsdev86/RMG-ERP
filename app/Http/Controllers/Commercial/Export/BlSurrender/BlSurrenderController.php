<?php

namespace App\Http\Controllers\Commercial\Export\BlSurrender;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB,Validator;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Export\BlSurrender;


class BlSurrenderController extends Controller
{
    //
    public function index()
    {
        $exports = DB::table('mbmcomm.export_master')
        ->select('invoice_no','bl_surrender_id')
        ->whereNotNull('bl_surrender_id')
        ->get()
        ->groupBy('bl_surrender_id');

        $data['bl_surrender'] = collect(DB::table('mbmcomm.export_bl_surrender as e')
        ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
        ->leftJoin('bank_branch as bb', 'e.bank_branch_id', '=', 'bb.id')
        ->leftJoin('mr_buyer_notify_parties as np','e.notify_party_id', '=', 'np.id')
        ->leftJoin('mbmcomm.export_forwarder as ef','e.forwarded_id', '=', 'ef.id')
        ->select('e.*', 'bb.branch_name',
        'b.bank_name','ef.name as export_forwarder_name','np.name as notify_party_name')
        ->orderByDesc('e.id')
        ->get())->map(function($q) use ($exports){
            $export = isset($exports[$q->id]) ? $exports[$q->id]  : "";
            $q->invoice_no = collect($export)->count() > 0 ? implode(', ',collect($export)->pluck('invoice_no')->all()) : "";
            return $q;
        });

        $data['export_forwarder'] = ExportForwarder::orderBy('id', 'desc')->get();
        $data['date'] = date('Y-m-d');
       return view('commercial.export.bl_surrender.index', compact('data'));
    }

    public function store(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $invoice = collect($request->invoices)->first();
            $bl_surrender = BlSurrender::create([
                'code' => date('ymdHis'),
                'bank_branch_id' => $invoice['branch_id'],
                'bank_id' => $invoice['bank_id'],
                'forwarded_id'=> $request->export_forwarder_id,
                'type'=> $request->type,
                'date'=> $request->date,
                'unit_id'=> $invoice['hr_unit_id'],
                'notify_party_id'=> $invoice['notify_party_id'],
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
            ]);


            if($bl_surrender)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())
                ->update(['bl_surrender_id'=>$bl_surrender->id,'bl_surrender_date'=>$request->date]);
            }

            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','bl_surrender_id')
            ->where('bl_surrender_id', $bl_surrender->id)
            ->get();

            $collection = DB::table('mbmcomm.export_bl_surrender as e')
            ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
            ->leftJoin('bank_branch as bb', 'e.bank_branch_id', '=', 'bb.id')
            ->leftJoin('mr_buyer_notify_parties as np','e.notify_party_id', '=', 'np.id')
            ->leftJoin('mbmcomm.export_forwarder as ef','e.forwarded_id', '=', 'ef.id')
            ->select('e.*', 'bb.branch_name','b.bank_name','ef.name as export_forwarder_name','np.name as notify_party_name')
            ->where('e.id', $bl_surrender->id)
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
            ->where('bl_surrender_id', $request->id)
            ->pluck('id')
            ->unique()
            ->filter()
            ->all();

         $selectInvoiceArray = collect($request->invoices)->pluck('id')->all();
         $selectDiffArray = array_diff($exportMasterArray,$selectInvoiceArray);

            $invoice = collect($request->invoices)->first();
            $bl_surrender = BlSurrender::find($request->id)->update([
                'bank_branch_id' => $invoice['branch_id'],
                'bank_id' => $invoice['bank_id'],
                'forwarded_id'=> $request->export_forwarder_id,
                'type'=> $request->type,
                'date'=> $request->date,
                'unit_id'=> $invoice['hr_unit_id'],
                'notify_party_id'=> $invoice['notify_party_id'],
                'updated_by'=>auth()->user()->id,
                'updated_at'=>date('Y-m-d H:i:s'),
            ]);
            if($bl_surrender)
            {
                ExportMaster::whereIn('id',collect($request->invoices)->pluck('id')->all())->update(['bl_surrender_id'=>$request->id,'bl_surrender_date'=>$request->date]);
            }
            if($selectDiffArray)
            {
                ExportMaster::whereIn('id',$selectDiffArray)->update(['bl_surrender_id'=>null,'bl_surrender_date'=>null]);
            }

            $exports = DB::table('mbmcomm.export_master')
            ->select('invoice_no','bl_surrender_id')
            ->where('bl_surrender_id',$request->id)
            ->get();

            $collection = DB::table('mbmcomm.export_bl_surrender as e')
            ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
            ->leftJoin('bank_branch as bb', 'e.bank_branch_id', '=', 'bb.id')
            ->leftJoin('mr_buyer_notify_parties as np','e.notify_party_id', '=', 'np.id')
            ->leftJoin('mbmcomm.export_forwarder as ef','e.forwarded_id', '=', 'ef.id')
            ->select('e.*', 'bb.branch_name','b.bank_name','ef.name as export_forwarder_name','np.name as notify_party_name')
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

        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->select(
            'a.id',
            'b.mr_buyer_b_id as buyer_id',
            'a.invoice_no',
            'np.name as notify_party_name',
            'a.notify_party_id',
                DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no',
                DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
            // 'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
            // 'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
            'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
            'c.hr_unit_id',
            'c.hr_unit_name',
            'c.hr_unit_address',
            'c.hr_unit_short_name',
            'c.hr_unit_logo',
            'c.hr_unit_telephone',
            'e.ship_company_name',
            // 'b.mr_buyer_b_id',
            'h.cnt_name',
            // 'b.lc_bank_branch_id as branch_id',
            // 'btb_bnk.bank_name as lc_issue_bank',
            // 'lean_bnk.id as bank_id',
            // 'lean_bnk.bank_name as negotiating_bank',
            'fi.id as file_id',
            'fi.file_no as file_no',
            'ssm.shipping_mode_name',
            'a.ship_mode',
            'a.eta_destination_date',
            'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),
            DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = a.id) export_qty"),
        )
        ->where('a.bl_surrender_id', $id)
        ->get();
        return response()->json($invoices);
    }

    public function view(int $id)
    {
            $data['export_master'] = DB::table('mbmcomm.export_master as a')
            ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')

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
            ->leftJoin('mr_port as j', 'a.mr_port_id', '=', 'j.id')
            ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
            ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
            ->leftJoin('mbmcomm.export_bl_surrender as bl','a.bl_surrender_id', '=', 'bl.id')
            ->leftJoin('mbmcomm.export_forwarder as ef','bl.forwarded_id', '=', 'ef.id')
            ->leftJoin('users as user','bl.created_by', '=', 'user.id')
            ->leftJoin('hr_as_basic_info as info','user.associate_id', '=', 'info.associate_id')
            ->leftJoin('hr_designation as des','info.as_designation_id', '=', 'des.hr_designation_id')

            ->select(
                'a.id',
                'a.invoice_no',
                'b.mr_buyer_b_id as buyer_id',
                'user.name as user_name',
                'des.hr_designation_name as designation_name',
                'np.name as notify_party_name',
                'np.address as notify_party_address',
                'a.notify_party_id',
                    DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no',
                    DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                    DB::raw("COALESCE(bbb.branch_name,buyerbb.branch_name) as buyer_bank_branch_name"),
            DB::raw("COALESCE(IF(bbb.address IS NOT NULL AND bbb.address != '', STRIP_TAGS(bbb.address), bbb.address),
            IF(buyerbb.address IS NOT NULL AND buyerbb.address != '', STRIP_TAGS(buyerbb.address), buyerbb.address)) as buyer_bank_branch_address"),
            // DB::raw("COALESCE(STRIP_TAGS(bbb.address),STRIP_TAGS(buyerbb.address)) as buyer_bank_branch_address"),
            DB::raw("COALESCE(IF(lbb.address IS NOT NULL AND lbb.address != '', STRIP_TAGS(lbb.address), lbb.address),
            IF(leanbb.address IS NOT NULL AND leanbb.address != '', STRIP_TAGS(leanbb.address), leanbb.address)) as lc_bank_branch_name"),
            DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as lc_bank_branch_name"),
            // DB::raw("COALESCE(STRIP_TAGS(lbb.address),STRIP_TAGS(leanbb.address)) as lc_bank_branch_address"),
            DB::raw("COALESCE(IF(lbb.address IS NOT NULL AND lbb.address != '', STRIP_TAGS(lbb.address), lbb.address),
            IF(leanbb.address IS NOT NULL AND leanbb.address != '', STRIP_TAGS(leanbb.address), leanbb.address)) as bank_address"),
            // DB::raw("COALESCE(STRIP_TAGS(lbb.address),STRIP_TAGS(leanbb.address)) as bank_address"),
            DB::raw("COALESCE(b.btb_bank_id,elc.buyer_bank_id) as btb_bank_id"),
            DB::raw("COALESCE(b.lc_open_bank_id,elc.lean_bank_id) as bank_id"),
            DB::raw("COALESCE(btb_bnk.bank_name,buyerb.bank_name) as lc_issue_bank"),
            DB::raw("COALESCE(lean_bnk.bank_name,leanb.bank_name) as negotiating_bank"),
            DB::raw("COALESCE(b.mr_buyer_b_id,elc.buyer_id) as mr_buyer_b_id"),
            DB::raw("COALESCE(b.lc_bank_branch_id,elc.lean_bank_branch_id) as branch_id"),
                // 'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
                // 'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
                'a.ship_mode_id',
                'a.bank_bill_no as bill_no',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'a.cif_cpt_master_id',
                'c.hr_unit_id','j.port_name','a.port_of_loading',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_short_name',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                // 'b.mr_buyer_b_id',
                'h.cnt_name','bl.forwarded_id',
                'ef.name as forwarded_name',
                'ef.address as forwarded_address',
                // 'b.lc_bank_branch_id as branch_id',
                // 'btb_bnk.bank_name as lc_issue_bank',
                // 'lean_bnk.id as bank_id',
                // 'lean_bnk.bank_name as negotiating_bank',
                // 'lbb.address as bank_address',
                'fi.id as file_id',
                'fi.file_no as file_no',
                'ssm.shipping_mode_name',
                'a.ship_mode',
                'a.eta_destination_date','a.feeder_vessel','a.feeder_voyage_no',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),DB::raw('DATE_FORMAT(bl.date,"%d-%b-%y") as submission_date'),
                DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = a.id) export_qty"),
                'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date')
            )
            ->where('a.bl_surrender_id', $id)
            ->groupBy('a.invoice_no')
            ->get();

            $data['containers'] = DB::table('mbmcomm.export_child_container')->whereIn('export_master_id',collect($data['export_master'])->pluck('id')->all())->pluck('container_no')->toArray();

            $data['user'] = DB::table('users as user')
            ->leftJoin('hr_as_basic_info as info','user.associate_id', '=', 'info.associate_id')
            ->leftJoin('hr_designation as des','info.as_designation_id', '=', 'des.hr_designation_id')
            ->where('user.id',auth()->user()->id)
            ->select('user.name as user_name',
                'des.hr_designation_name as designation_name')
            ->first();
         return response()->json($data);
    }

    public function invoice_list(string $search_text)
    {
       // dd($search_text);
        $invoices = DB::table('mbmcomm.export_master as a')
        ->join('cm_file as fi', 'a.file_id', '=', 'fi.id')
        ->leftJoin('hr_unit as c', 'fi.hr_unit', '=', 'c.hr_unit_id')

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

        ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
        ->leftJoin('buyer_addresses as f', 'a.buyer_address_id', '=', 'f.id')
        ->leftJoin('mr_country as h', 'a.country_id', '=', 'h.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'a.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('mr_buyer_notify_parties as np', 'a.notify_party_id', '=', 'np.id')
        ->select(
            'a.id',
            'a.invoice_no',
            'np.name as notify_party_name',
            'a.notify_party_id',
                DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
            'a.exp_no',
                DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),

            // 'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
            // 'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
            // 'b.lc_bank_branch_id as branch_id',
            // 'btb_bnk.bank_name as lc_issue_bank',
            // 'lean_bnk.id as bank_id',
            // 'lean_bnk.bank_name as negotiating_bank',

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

            'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
            'h.cnt_name',

            'fi.id as file_id',
            'fi.file_no as file_no',
            'ssm.shipping_mode_name',
            'a.ship_mode',
            'a.eta_destination_date',
            'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),
            DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = a.id) export_qty"),
            'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date')
        )
        ->where('a.invoice_no', "LIKE", "%{$search_text}%")
        ->whereNull('a.bl_surrender_id')
        ->whereNotNull('a.ex_factory_date')
        ->whereIn('a.lc_type',[1,2])//1=Sales Contract,2=ELC
        ->orderBy('a.invoice_no', 'asc')
        ->get();


        return response()->json($invoices);
    }
}
