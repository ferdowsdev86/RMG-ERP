<?php

namespace App\Http\Controllers\Commercial\Export\CifCpt;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Commercial\Export\CifCptMaster;
use App\Models\Commercial\ExportMaster;
use DB;

class CifCptController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $collection = DB::table('mbmcomm.cif_cpt_master as e')
        ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->orderBy('e.id', 'DESC')
        ->select(
            'e.*',
            'f.file_no',
            'b.bank_name',
        )
        ->get();

        $collection = $collection->map(function ($item, $key) { 

        $invoiceArray = DB::table('mbmcomm.export_master')
        ->where('cif_cpt_master_id', $item->id)
        ->pluck('invoice_no')
        ->unique()
        ->filter()
        ->all();
        
        $item->invoice = implode(",", $invoiceArray);
        return $item;
        });

        $data['files'] = DB::table('cm_file')
            ->select('id', 'file_no',)
            ->where('status', 1)
            ->whereNull('close_date')
            ->orderBy('file_no', 'asc')
            ->get();

         $data['cif_cpt'] = $collection;   
     
    return view('commercial.export.cif_cpt.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $cifCptMaster=CifCptMaster::create([
                'code' => uniqid(),
                'file_id' => $request[0]['file_id'],
                'bank_id' => $request[0]['bank_id'],
                'created_by'=>auth()->user()->id,
                'created_at'=>date('Y-m-d H:i:s'),
             ]);

        foreach($request->all() as $x => $val) 
        {
            $exportMaster = ExportMaster::find($val['id']);
            $exportMaster->cif_cpt_master_id = $cifCptMaster->id;
            $exportMaster->save(); 
        }

        $collection = DB::table('mbmcomm.cif_cpt_master as e')
        ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->orderBy('e.id', 'DESC')
        ->select(
            'e.*',
            'f.file_no',
            'b.bank_name',
        )
        ->where('e.id', $cifCptMaster->id)
        ->first();

        $invoiceArray = DB::table('mbmcomm.export_master')
        ->where('cif_cpt_master_id', $cifCptMaster->id)
        ->pluck('invoice_no')
        ->unique()
        ->filter()
        ->all();

        $collection->invoice = implode(",", $invoiceArray);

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
      //  dd($request->id);
        $input = $request->all();
        $data['status'] = false;

       
        DB::beginTransaction();
        try {

            // $request->id

            $exportMasterArray = DB::table('mbmcomm.export_master')
            ->where('cif_cpt_master_id', $request->id)
            ->pluck('id')
            ->unique()
            ->filter()
            ->all();

            $selectInvoiceArray = collect($request->select_invoice_data)
            ->where('cif_cpt_master_id', $request->id)
            ->pluck('id')
            ->unique()
            ->filter()
            ->all();

            $selectDiffArray = array_diff($exportMasterArray,$selectInvoiceArray);

          foreach($request->select_invoice_data as $x => $val) 
          {
            $exportMaster = ExportMaster::find($val['id']);
            $exportMaster->cif_cpt_master_id = $request->id;
            $exportMaster->save(); 
          }

          foreach($selectDiffArray as $x => $val) 
          {
           $exportMaster = ExportMaster::find($val);
           $exportMaster->cif_cpt_master_id = null;
           $exportMaster->save(); 
         }

        $collection = DB::table('mbmcomm.cif_cpt_master as e')
        ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->orderBy('e.id', 'DESC')
        ->select(
            'e.*',
            'f.file_no',
            'b.bank_name',
        )
        ->where('e.id',$request->id)
        ->first();

        $invoiceArray = DB::table('mbmcomm.export_master')
        ->where('cif_cpt_master_id', $request->id)
        ->pluck('invoice_no')
        ->unique()
        ->filter()
        ->all();

        $collection->invoice = implode(",", $invoiceArray);
      
        $data['status'] = true;
        $data['message'] = 'Data Updated Successfully';
        $data["value"] = $collection;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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

    public function getData(Request $request)
    {
        //
     
        try {
            $file = $request->file;
            $type = $request->type;
            $cifCptMasterId = [$request->masterId,null];
         
            $totalData = DB::table('mbmcomm.export_master as a')
            ->join('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->join('cm_file as fi', 'b.file_no_id', '=', 'fi.id')
            ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
            ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
            ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
           //  ->leftJoin('export_child_container as ecc', 'a.id', '=', 'ecc.export_master_id')
            ->leftJoin('hr_unit as c', 'b.hr_unit_id', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.ud_master as ud','b.file_no_id','=','ud.file_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')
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
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
                'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
                'a.cif_cpt_master_id',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'g.b_name',
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'f.road',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'it.name as incoterm',
                'btb_bnk.bank_name as lc_issue_bank',
                'btb_bnk.id as bank_id',
                'lean_bnk.bank_name as negotiating_bank',
                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'fi.id as file_id',
                'np.address as np_address', 'cr.currency_name', 'cr.currency_symbol', 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code','wa.warehouse_address','a.warehouse_address_id','a.feeder_vessel','a.mother_vessel','a.feeder_mode','a.etd_hub_date','a.ship_mode','a.mother_voyage_no','a.feeder_voyage_no','a.eta_feeder','a.etd_feeder','a.eta_destination_date',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'),'a.size_group_status','a.country_id',
                'ud.ud_no',DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'),'sd.documents_address','a.inspection_charge','a.total_discount_amount','a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date')
            )
            ->where('fi.id', $file)
            ->when($type=='add', function($q){
                $q->whereNull('a.cif_cpt_master_id');
            })
            ->when($type=='edit', function($q) use($cifCptMasterId){
                $q->whereNull('a.cif_cpt_master_id')
                  ->orWhereIn('a.cif_cpt_master_id', $cifCptMasterId);
            })
            ->get();

           

            // ->when($type=='add', function($q) use ($brand){
            //     $q->whereNull('a.cif_cpt_master_id');
            // })

           
         
            $data['value'] = $totalData;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $data;
        }
    }

    public function viewData(Request $request)
    {
        //
    
        try {
            $cifCptMasterId = $request->cifCptMasterId;
         
            $totalData = DB::table('mbmcomm.export_master as a')
            ->join('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->join('cm_file as fi', 'b.file_no_id', '=', 'fi.id')
            ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
            ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
            ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
           //  ->leftJoin('export_child_container as ecc', 'a.id', '=', 'ecc.export_master_id')
            ->leftJoin('hr_unit as c', 'b.hr_unit_id', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.ud_master as ud','b.file_no_id','=','ud.file_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')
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
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
                'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
                'a.bank_bill_no as bill_no',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'a.cif_cpt_master_id',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_short_name',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'g.b_name',
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'f.road',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'it.name as incoterm',
                'btb_bnk.bank_name as lc_issue_bank',
                'btb_bnk.id as bank_id',
                'lean_bnk.bank_name as negotiating_bank',
                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'fi.id as file_id',
                'fi.file_no as file_no',
                'np.address as np_address', 'cr.currency_name', 'cr.currency_symbol', 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code','wa.warehouse_address','a.warehouse_address_id','a.feeder_vessel','a.mother_vessel','a.feeder_mode','a.etd_hub_date','a.ship_mode','a.mother_voyage_no','a.feeder_voyage_no','a.eta_feeder','a.etd_feeder','a.eta_destination_date',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'),'a.size_group_status','a.country_id',
                'ud.ud_no',DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'),'sd.documents_address','a.inspection_charge','a.total_discount_amount','a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date')
            )
            ->where('a.cif_cpt_master_id', $cifCptMasterId)
            ->get();
           
           
            $data['value'] = $totalData;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $e;
        }
    }

    public function cfCertificateData()
    {
        $collection = DB::table('mbmcomm.cif_cpt_master as e')
        ->leftJoin('bank as b', 'e.bank_id', '=', 'b.id')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->orderBy('e.id', 'DESC')
        ->select(
            'e.*',
            'f.file_no',
            'b.bank_name',
        )
        ->get();

        $collection = $collection->map(function ($item, $key) { 

        $invoiceArray = DB::table('mbmcomm.export_master')
        ->where('cif_cpt_master_id', $item->id)
        ->pluck('invoice_no')
        ->unique()
        ->filter()
        ->all();
        
        $item->invoice = implode(",", $invoiceArray);
        return $item;
        });

        $data['files'] = DB::table('cm_file')
            ->select('id', 'file_no',)
            ->where('status', 1)
            ->whereNull('close_date')
            ->orderBy('file_no', 'asc')
            ->get();

         $data['cif_cpt'] = $collection;   
     
    return view('commercial.export.cf_certificate.index', compact('data'));
    }

    public function cfCertificateviewData(Request $request)
    {

        try {
            $cifCptMasterId = $request->cifCptMasterId;
         
            $totalData = DB::table('mbmcomm.export_master as a')
            ->join('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
            ->join('cm_file as fi', 'b.file_no_id', '=', 'fi.id')
            ->leftJoin('currencies as cr', 'b.currency_id', '=', 'cr.id')
            ->leftJoin('bank as btb_bnk', 'b.btb_bank_id', '=', 'btb_bnk.id')
            ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
            ->leftJoin('bank_branch as bbb', 'b.buyer_bank_branch_id', '=', 'bbb.id')
            ->leftJoin('bank_branch as lbb', 'b.lc_bank_branch_id', '=', 'lbb.id')
           //  ->leftJoin('export_child_container as ecc', 'a.id', '=', 'ecc.export_master_id')
            ->leftJoin('hr_unit as c', 'b.hr_unit_id', '=', 'c.hr_unit_id')
            ->leftJoin('mbmcomm.ud_master as ud','b.file_no_id','=','ud.file_id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as e', 'a.shipping_company_id', '=', 'e.id')
            ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', '=', 'g.b_id')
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
            ->select(
                'a.id',
                'a.staffing_date',
                'a.invoice_no', DB::raw('DATE_FORMAT(a.invoice_date,"%d-%m-%Y") as invoice_date'),
                'a.exp_no', DB::raw('DATE_FORMAT(a.exp_date,"%d-%m-%Y") as exp_date'),
                'bbb.branch_name as buyer_bank_branch_name', 'bbb.address as buyer_bank_branch_address',
                'lbb.branch_name as lc_bank_branch_name', 'lbb.address as lc_bank_branch_address',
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
                'a.bank_bill_no as bill_no',
                'a.total_invoice_qty',
                'a.total_invoice_value',
                'a.cif_cpt_master_id',
                'b.lc_contract_no', DB::raw('DATE_FORMAT(b.contract_issue_date,"%d-%m-%Y") as contract_issue_date'), 'b.lc_contract_type',
                'b.hr_unit_id',
                'c.hr_unit_name',
                'c.hr_unit_address',
                'c.hr_unit_short_name',
                'c.hr_unit_logo',
                'c.hr_unit_telephone',
                'e.ship_company_name',
                'g.b_name',
                'b.mr_buyer_b_id',
                'h.cnt_name',
                'f.road',
                'f.city',
                'f.zip',
                'f.address',
                'j.port_name',
                'it.name as incoterm',
                'btb_bnk.bank_name as lc_issue_bank',
                'btb_bnk.id as bank_id',
                'lean_bnk.bank_name as negotiating_bank',
                'np.name as np_name',
                'np.contact_no as np_contact_no',
                'fi.id as file_id',
                'fi.file_no as file_no',
                'np.address as np_address', 'cr.currency_name', 'cr.currency_symbol', 'des.cnt_name as destination',
                'ssm.shipping_mode_name', 'dc.dc_code','wa.warehouse_address','a.warehouse_address_id','a.feeder_vessel','a.mother_vessel','a.feeder_mode','a.etd_hub_date','a.ship_mode','a.mother_voyage_no','a.feeder_voyage_no','a.eta_feeder','a.etd_feeder','a.eta_destination_date',
                DB::raw('DATE_FORMAT(a.vessel_sail,"%d-%m-%Y") as vessel_sail'),'a.size_group_status','a.country_id',
                'ud.ud_no',DB::raw('DATE_FORMAT(ud.ud_date,"%d-%m-%Y") as ud_date'),'sd.documents_address','a.inspection_charge','a.total_discount_amount','a.invoice_value',
                'a.bl_no', DB::raw('DATE_FORMAT(a.bl_date,"%d-%m-%Y") as bl_date'),'a.elc_no',DB::raw('DATE_FORMAT(a.elc_date,"%d-%m-%Y") as elc_date')
            )
            ->where('a.cif_cpt_master_id', $cifCptMasterId)
            ->get();

            $exportMaster = CifCptMaster::find($cifCptMasterId);
            $exportMaster->status= 1;
            $exportMaster->save(); 


           
           
            $data['value'] = $totalData;
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['value'] = [];
            $data['type'] = 'error';
            return $e;
        }
    }
    
}
