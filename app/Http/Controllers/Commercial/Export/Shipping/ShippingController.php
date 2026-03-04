<?php

namespace App\Http\Controllers\Commercial\Export\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Commercial\Bank\CmFile;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\Export\StuffingLocation;
use App\Models\Commercial\ExportChildPOInfo;
use App\Models\Commercial\FreightAuthorization;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\PmsModels\Accounts\Entry;
use App\Services\Finance\FinanceService;
use DB;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        ini_set('zlib.output_compression', 1);
        $this->financeService = $financeService;
    }
    public function index()
    {

        $data['permission'] = auth()->user()->hasRole('C&F Admin');
        $data['ex_fty_unlock'] = auth()->user()->hasRole('Super Admin') ? true : false;
        $data['vessel_sail_unlock'] = auth()->user()->hasRole('Super Admin') ? true : false;
        $data['files']= DB::table('cm_file')->where('status',1)->get();
        $data['buyers']= DB::table('mr_buyer')->get();
        $data['country']= DB::table('mr_country')->get();


        return view('commercial.export.shipping.index', compact('data'));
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

    public function get_vessel_sail_date_approval_list(Request $request){
        $qry = DB::table('mbmcomm.export_master')->where(function($q){
            $q->whereNull('vessel_sail_approve_status')->orWhere('vessel_sail_approve_status', '');
        })->where(function($q){
            $q->where('vessel_sail', '!=', '')->whereNotNull('vessel_sail');
        })->where('dad_status', '<>', 1)->update([
            'vessel_sail_approve_status' => 'pending'
        ]);
        //get(['vessel_sail_approve_status', 'vessel_sail', 'dad_status']);


        $data['permission'] = auth()->user()->hasRole('C&F Admin');
        $data['ex_fty_unlock'] = auth()->user()->hasRole('Super Admin') || auth()->user()->canany(['Unlock Ex Factory Date']) ? true : false;
        $data['files']= DB::table('cm_file')->where('status',1)->get();
        $data['buyers']= DB::table('mr_buyer')->get();
        $data['country']= DB::table('mr_country')->get();
        $data['vessel_sail_date_approval_permission']= auth()->user()->canany(['Vessel Sail Date Approve']);
        return view('commercial.export.shipping.vessel-sail-date-pending', compact('data'));
    }

    public function vessel_sail_date_approval_list_dataTable(Request $request){
        $query = DB::table('mbmcomm.export_master as e')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->join('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
        ->leftJoin('mbmcomm.export_forwarder as ef', 'e.forwarder_id', '=', 'ef.id')
        ->select('e.id','e.invoice_no','e.ex_factory_date','e.vessel_sail', 'e.bl_date_approve_status',
        DB::raw("DATE_ADD(e.vessel_sail, INTERVAL 4 DAY) as vsl_sail_tolerance_dt"),
        DB::raw("COALESCE(ef.name,e.forwarder_name) as forwarder_name"),
        'e.forwarder_id','e.vessel_berth','e.feeder_vessel',
        'feeder_voyage_no','e.mother_vessel','e.mother_voyage_no','e.bl_no','e.bl_date','e.feeder_mode',
        'bl_release_date','e.doc_sub_buyer_date','e.eta_feeder','e.payment_inv_sd_date','e.bl_surrender_date',
        'f.file_no','byr.b_shortname as b_name','c.cnt_name','e.mbl_no','e.mbl_date', 'e.certificate_origin_date',
        'ssm.shipping_mode_name as shipping_mode','sc.ship_company_name as shipping_company','e.ex_fty_dt_status','e.ship_mode_id','vessel_sail_approve_status')
        ->whereNotIn('e.finance_approve_status', [1, 2])
        ->when($request->filled('file_no'), function ($q) use ($request) {
            $q->where('f.file_no', $request->file_no);
        })
        ->when($request->filled('b_name'), function ($q) use ($request) {
            $q->where('byr.b_shortname',$request->b_name);
        })
        ->when($request->filled('invoice_no'), function ($q) use ($request) {
            $q->where('e.invoice_no', $request->invoice_no);
        })
        ->when($request->filled('cnt_name'), function ($q) use ($request) {
            $q->where('c.cnt_name', $request->cnt_name);
        })
        ->when($request->filled('ex_factory_date_from') && $request->filled('ex_factory_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.ex_factory_date', [$request->ex_factory_date_from, $request->ex_factory_date_to]);
        })
        ->when($request->filled('vessel_sail_from') && $request->filled('vessel_sail_to'), function ($q) use ($request) {
            $q->whereBetween('e.vessel_sail', [$request->vessel_sail_from, $request->vessel_sail_to]);
        })
        ->when($request->filled('doc_sub_buyer_date_from') && $request->filled('doc_sub_buyer_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.doc_sub_buyer_date', [$request->doc_sub_buyer_date_from, $request->doc_sub_buyer_date_to]);
        })
        ->when($request->filled('bl_date_from') && $request->filled('bl_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.bl_date', [$request->bl_date_from, $request->bl_date_to]);
        })
        ->when($request->filled('eta_feeder_date_from') && $request->filled('eta_feeder_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.eta_feeder', [$request->eta_feeder_date_from, $request->eta_feeder_date_to]);
        })
        ->when($request->filled('bl_surrender_date_from') && $request->filled('bl_surrender_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.bl_surrender_date', [$request->bl_surrender_date_from, $request->bl_surrender_date_to]);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('e.invoice_no', 'like', "%{$request->search}%")
                ->orWhere('e.exp_no', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                ->orWhere('e.ex_factory_date', 'like', "%{$request->search}%")
                ->orWhere('e.bl_no', 'like', "%{$request->search}%")
                ->orWhere('e.mbl_no', 'like', "%{$request->search}%")
                ->orWhereRaw("COALESCE(ef.name,e.forwarder_name) LIKE ?",["%$request->search%"])
                ->orWhere('sc.ship_company_name', 'like', "%{$request->search}%")
                ->orWhere('e.vessel_sail', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_vessel', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_voyage_no', 'like', "%{$request->search}%")
                ->orWhere('e.mother_vessel', 'like', "%{$request->search}%")
                ->orWhere('ssm.shipping_mode_name', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_mode', 'like', "%{$request->search}%")
                ->orWhere('e.mother_voyage_no', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('e.id');
        });

        $query = $query->where('e.vessel_sail_approve_status', 'pending')
        ->where('e.vessel_sail', '!=', '')->whereNotNull('e.vessel_sail');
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

     public function get_vessel_sail_finance_approval_list(Request $request){
        if(auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer'))
        {
             $data['vessel_sail_date_approval_permission']= true;
        }else{
             $data['vessel_sail_date_approval_permission']= auth()->user()->canany(['Vessel Sail Approval List']);
        }
        if($data['vessel_sail_date_approval_permission'])
        {
            return view('commercial.export.shipping.finance-approval');
        }
        return redirect()->back();
    }

    public function vessel_sail_finance_approval_list_dataTable(){
        $query = DB::table('mbmcomm.export_master as e')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->join('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
        ->join('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->select('e.id','e.invoice_no','e.ex_factory_date','e.vessel_sail','h.hr_unit_short_name as unit_name',
        'f.file_no','byr.b_name','c.cnt_name','e.elc_no','e.finance_approve_status','e.vessel_sail as finance_vessel_sail')
        ->where('e.finance_approve_status', 1)
        ->whereNotNull('e.vessel_sail')
        ->get();
        return response()->json($query);
    }

    public function vessel_sail_finance_approve(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $invoices = $request->invoices;
            foreach($invoices as $inv)
            {

                $expm = ExportMaster::where('id',$inv['id'])->lockForUpdate()->first();
                if($expm->finance_approve_status != 2)
                {
                    $expm->vessel_sail_approve_status = 'approved';
                    $expm->finance_vessel_sail = $inv['finance_vessel_sail'];
                    $expm->finance_vessel_sail_approver = auth()->user()->id;
                    $expm->finance_vessel_sail_approved_at = now();
                    $expm->finance_approve_status = 2;
                    $expm->save();

                    $jcq = Entry::whereSubjectId($expm->id)->whereSubjectType('export_receivable')->where('unit_id','<>',21)->exists();
                    if(!$jcq){
                        $default_coa = accountDefaultSettings();
                        $accountInfo = [];
                        $accountInfo['debit_account_id'] = $default_coa['dmc_acc_id'];//Direct materials consumed 292
                        $accountInfo['credit_account_id'] = $default_coa['gite_acc_id'];//Goods in transit-Export 288
                        $accountInfo['des'] = 'GITE to COGS';
                        $journal = $this->createChallanJournal($expm, $accountInfo);
                        if($journal['status'] == 'error'){
                            DB::rollback();
                            $data['type'] = 'error';
                            $data['message'] = $journal['message'];
                            return $data;
                        }
                    }
                }
            }
            $data['status'] = 'success';
            $data['message'] = 'Approved';
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);

    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.export_master as e')
        ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        ->join('mr_buyer as byr', 'e.buyer_id', '=', 'byr.b_id')
        ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
        ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
        ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
        ->leftJoin('mbmcomm.export_forwarder as ef', 'e.forwarder_id', '=', 'ef.id')
        ->select('e.id','e.invoice_no','e.ex_factory_date','e.vessel_sail',DB::raw("DATE_ADD(e.vessel_sail, INTERVAL 4 DAY) as vsl_sail_tolerance_dt"),
        DB::raw("COALESCE(ef.name,e.forwarder_name) as forwarder_name"),'e.forwarder_id','e.vessel_berth','e.feeder_vessel',
        'feeder_voyage_no','e.mother_vessel','e.mother_voyage_no','e.bl_no','e.bl_date','e.feeder_mode',
        'bl_release_date','e.doc_sub_buyer_date','e.eta_feeder','e.payment_inv_sd_date','e.bl_surrender_date',
        'f.file_no','byr.b_shortname as b_name','c.cnt_name','e.mbl_no','e.mbl_date','e.certificate_origin_date',
        'ssm.shipping_mode_name as shipping_mode','sc.ship_company_name as shipping_company','e.ex_fty_dt_status','e.ship_mode_id','vessel_sail_lock_status','vessel_sail_approve_status')
        ->when($request->filled('file_no'), function ($q) use ($request) {
            $q->where('f.file_no', $request->file_no);
        })
        ->when($request->filled('b_name'), function ($q) use ($request) {
            $q->where('byr.b_shortname',$request->b_name);
        })
        ->when($request->filled('invoice_no'), function ($q) use ($request) {
            $q->where('e.invoice_no', $request->invoice_no);
        })
        ->when($request->filled('cnt_name'), function ($q) use ($request) {
            $q->where('c.cnt_name', $request->cnt_name);
        })
        ->when($request->filled('ex_factory_date_from') && $request->filled('ex_factory_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.ex_factory_date', [$request->ex_factory_date_from, $request->ex_factory_date_to]);
        })
        ->when($request->filled('vessel_sail_from') && $request->filled('vessel_sail_to'), function ($q) use ($request) {
            $q->whereBetween('e.vessel_sail', [$request->vessel_sail_from, $request->vessel_sail_to]);
        })
        ->when($request->filled('doc_sub_buyer_date_from') && $request->filled('doc_sub_buyer_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.doc_sub_buyer_date', [$request->doc_sub_buyer_date_from, $request->doc_sub_buyer_date_to]);
        })
        ->when($request->filled('bl_date_from') && $request->filled('bl_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.bl_date', [$request->bl_date_from, $request->bl_date_to]);
        })
        ->when($request->filled('eta_feeder_date_from') && $request->filled('eta_feeder_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.eta_feeder', [$request->eta_feeder_date_from, $request->eta_feeder_date_to]);
        })
        ->when($request->filled('bl_surrender_date_from') && $request->filled('bl_surrender_date_to'), function ($q) use ($request) {
            $q->whereBetween('e.bl_surrender_date', [$request->bl_surrender_date_from, $request->bl_surrender_date_to]);
        })
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('e.invoice_no', 'like', "%{$request->search}%")
                ->orWhere('e.exp_no', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('byr.b_name', 'like', "%{$request->search}%")
                ->orWhere('byr.b_shortname', 'like', "%{$request->search}%")
                ->orWhere('c.cnt_name', 'like', "%{$request->search}%")
                ->orWhere('e.ex_factory_date', 'like', "%{$request->search}%")
                ->orWhere('e.bl_no', 'like', "%{$request->search}%")
                ->orWhere('e.mbl_no', 'like', "%{$request->search}%")
                ->orWhereRaw("COALESCE(ef.name,e.forwarder_name) LIKE ?",["%$request->search%"])
                ->orWhere('sc.ship_company_name', 'like', "%{$request->search}%")
                ->orWhere('e.vessel_sail', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_vessel', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_voyage_no', 'like', "%{$request->search}%")
                ->orWhere('e.mother_vessel', 'like', "%{$request->search}%")
                ->orWhere('ssm.shipping_mode_name', 'like', "%{$request->search}%")
                ->orWhere('e.feeder_mode', 'like', "%{$request->search}%")
                ->orWhere('e.mother_voyage_no', 'like', "%{$request->search}%");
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

    public function edit($id)
    {
        try {
            $data = [];
            $data['value'] = DB::table('mbmcomm.export_master')
                ->where('id', $id)
                ->first();
            $data['vsl_sail_edit'] = $data['value']->vessel_sail ? (date('Y-m-d') <= date('Y-m-d',strtotime($data['value']->vessel_sail . ' + 4 days')) ? false : true) : false;
            $data['vsl_sail_dt'] = $data['value']->vessel_sail ? date('Y-m-d',strtotime($data['value']->vessel_sail . ' + 4 days')) : '';
            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')->get();
            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')->get();
            $data['type'] = 'success';
            $data['hub'] = DB::table('mbmcomm.setup_export_hub_name')->get();
            $data['container'] = DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->select('container_no as container_number', 'size as container_size', 'container_sl', 'qty as container_qty')->get();
            $data['stuffing_location'] = StuffingLocation::get();
            $data['export_forwarder']= ExportForwarder::select('id','name')->get();
            $po_list = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
            ->join('mr_purchase_order as po', 'a.mr_purchase_order_id', '=', 'po.po_id')
            ->join('mr_material_color as cl', 'po.clr_id', '=', 'cl.clr_id')
            ->join('mr_country as c', 'po.po_delivery_country', '=', 'c.cnt_id')
            ->selectRaw("a.id, o.order_code, s.stl_no, po.po_no, c.cnt_name, CONCAT_WS(' | ',cl.clr_name,cl.clr_addt_name) as clr_name,a.inv_qty,a.net_weight,a.net_net_weight,a.gross_weight,a.cbm")
            ->where('a.export_master_id', $id)
            ->get();
            $data['weight_record_status'] = 0;
            $data['po_list'] = $po_list;
            if($po_list->sum('net_weight') > 0){
                $data['weight_record_status'] = 1;
                $data['po_list'] = [];
            }
            return $data;
        } catch (\Exception $e) {
            $data['message'][] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }


    public function view($id)
    {
        try {
            $data = [];
            $data['value'] = DB::table('mbmcomm.export_master')
                ->where('id', $id)
                ->first();

            $data['vesselList'] = DB::table('mbmcomm.setup_vessel_name')
                ->get();

            $data['feederVessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['value']->feeder_vessel)
                ->first();

            $data['motherVessel'] = DB::table('mbmcomm.setup_vessel_name')
                ->where('id', $data['value']->mother_vessel)
                ->first();

            $data['shipping_company'] = DB::table('mbmcomm.setup_shipping_company_name')
                ->where('id', $data['value']->shipping_company_id)
                ->first();

            $data['type'] = 'success';
            $data['hub'] = DB::table('mbmcomm.setup_export_hub_name')
                ->where('id', $data['value']->hub_id)
                ->first();
            $data['container'] = DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->select('container_no as container_number', 'size as container_size', 'container_sl', 'qty as container_qty')->get();
            return $data;
        } catch (\Exception $e) {
            $data['message'][] = $e->getMessage();
            $data['type'] = 'error';
            return $data;
        }
    }

    private function _generateNewGsInvoiceNo($exFactoryDate)
    {
        // Extract the year prefix from ex_factory_date (last two digits of the year)
        $yearPrefix = date('y', strtotime($exFactoryDate));

        // Find the latest invoice for the same year prefix
        $lastInvoice = ExportMaster::whereNotNull('gs_invoice_no')
            ->where('gs_invoice_no', 'LIKE', "{$yearPrefix}GS%")
            ->orderBy('gs_invoice_no', 'desc')
            ->first();

        if ($lastInvoice) {
            // Extract the numeric part and increment
            $lastNumber = (int) substr($lastInvoice->gs_invoice_no, 4);
            $newNumber = $lastNumber + 1;
        } else {
            // If no previous invoice for this year, start from 0001
            $newNumber = 1;
        }

        // Format as 25GS0001, 26GS0001, etc.
        return sprintf('%sGS%04d', $yearPrefix, $newNumber);
    }

    public function approve_multi_vessel_sail_date(Request $e){
        DB::beginTransaction();
        try {
            $export_masters = ExportMaster::whereIn('id', $e->ids)->get();
            foreach($export_masters as $export_master_info){
                $expm = ExportMaster::find($export_master_info->id);
                $expm->vessel_sail_approve_status = 'approved';
                $expm->vessel_sail_approved_by = auth()->user()->id;
                $expm->vessel_sail_approved_at = now();
                $expm->save();

                $jcq = Entry::whereSubjectId($expm->id)->whereSubjectType('export_receivable')->where('unit_id','<>',21)->exists();
                if(!$jcq){
                    $default_coa = accountDefaultSettings();
                    $accountInfo = [];
                    $accountInfo['debit_account_id'] = $default_coa['dmc_acc_id'];//Direct materials consumed 292
                    $accountInfo['credit_account_id'] = $default_coa['gite_acc_id'];//Goods in transit-Export 288
                    $accountInfo['des'] = 'GITE to COGS';
                    $journal = $this->createChallanJournal($expm, $accountInfo);
                    if($journal['status'] == 'error'){
                        DB::rollback();
                        $data['type'] = 'error';
                        $data['message'] = $journal['message'];
                        return $data;
                    }
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Vessel Sail Date has been approved.';
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }

        return $data;
    }

    public function approve_vessel_sail_date($id){
        DB::beginTransaction();
        try {
            $expm = ExportMaster::find($id);
            if($expm->vessel_sail == null){
                $data['type'] = 'error';
                $data['message'] = 'Ship on board (Vessel Sail) is missing, please check date is already available or not!';
                return $data;
            }

            $expm->vessel_sail_approve_status = 'approved';
            $expm->vessel_sail_approved_by = auth()->user()->id;
            $expm->vessel_sail_approved_at = now();
            $expm->save();

            $jcq = Entry::whereSubjectId($expm->id)->whereSubjectType('export_receivable')->where('unit_id','<>',21)->exists();
            if(!$jcq){
                $default_coa = accountDefaultSettings();
                $accountInfo = [];
                $accountInfo['debit_account_id'] = $default_coa['dmc_acc_id'];//Direct materials consumed 292
                $accountInfo['credit_account_id'] = $default_coa['gite_acc_id'];//Goods in transit-Export 288
                $accountInfo['des'] = 'GITE to COGS';
                $journal = $this->createChallanJournal($expm, $accountInfo);
                // dd($journal);
                if($journal['status'] == 'error'){
                    DB::rollback();
                    $data['type'] = 'error';
                    $data['message'] = $journal['message'];
                    return $data;
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Vessel Sail Date has been approved.';
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }

        return $data;
    }

    public function update(Request $request, $id)
    {
        if($request->bl_no){
            $cq = ExportMaster::where('id', '<>', $id)->where('bl_no', $request->bl_no);
            if($cq->exists()){
                $data['type'] = 'error';
                $data['message'] = $request->bl_no.' already exists!';
                return $data;
            }
        }

        if(!empty($request->shipping_bill_no) && empty($request->shipping_bill_date))
        {
            $data['type'] = 'error';
            $data['message'] = 'Shipping bill date is required!';
            return $data;
        }
        if(!empty($request->bl_no) && empty($request->bl_date))
        {
            $data['type'] = 'error';
            $data['message'] = 'Bl date is required!';
            return $data;
        }
        DB::beginTransaction();
        try {
            $journalFlag = 0;
            $export_master = ExportMaster::find($id);
            $vessel_sail_approve_status = null;

            // if($request->vessel_sail == null){
            //     $data['type'] = 'error';
            //     $data['message'] = 'Vessel Sail is required!';
            //     return $data;
            // }

           

            // $ex_fty_dt_status = 0;
            // if($export_master->ex_factory_date || $request->ex_factory_date)
            // {
            //     $ex_fty_dt_status  = 1;
            // }
            $vessel_sail = $request->vessel_sail;
            $finance_vessel_sail = $request->vessel_sail;
            $finance_approve_status = $export_master->finance_approve_status == 2 ? 2 : ($export_master->finance_approve_status == 1 ? 1 : 0);
            $vessel_sail_approve_status = 'pending';
            $tolerance_date =  date('Y-m-03');
            $today = date('Y-m-d');
            if($export_master->vessel_sail_approve_status == 'approved' && !empty($export_master->vessel_sail))//Check vessel sail approve status is approved and vessel sail date is not empty then assign old vessel sail date in variable to avoid change
            {
                $vessel_sail = $export_master->vessel_sail;
                $finance_vessel_sail = $export_master->finance_vessel_sail ? $export_master->finance_vessel_sail : $export_master->vessel_sail;
                $vessel_sail_approve_status = 'approved';
            }else{
                if($export_master->vessel_sail && empty($request->vessel_sail))
                {
                    $vesselMonth = date('Y-m', strtotime($export_master->vessel_sail));
                    $previousMonth = date('Y-m', strtotime('first day of last month'));

                    if ($vesselMonth === $previousMonth && $today > $tolerance_date) {
                        $data['type'] = 'error';
                        $data['message'] = "You cannot change the vessel sail date as it's previous month data. To change it contact with IT team.";
                        return $data;
                    }
                }
                if(!empty($request->vessel_sail) && !empty($export_master->vessel_sail) && ($export_master->vessel_sail != $request->vessel_sail))
                {
                    $vesselMonth = date('Y-m', strtotime($export_master->vessel_sail));
                    $previousMonth = date('Y-m', strtotime('first day of last month'));

                    if ($vesselMonth === $previousMonth && $today > $tolerance_date) {
                        $vessel_sail = $request->vessel_sail;
                        $finance_vessel_sail = null;
                        $finance_approve_status = 1;
                    }
                }

                if(empty($export_master->vessel_sail) && !empty($request->vessel_sail))
                {
                    $vesselMonth = date('Y-m', strtotime($request->vessel_sail));
                    $previousMonth = date('Y-m', strtotime('first day of last month'));

                    if ($vesselMonth === $previousMonth && $today > $tolerance_date) {
                        $vessel_sail = $request->vessel_sail;
                        $finance_vessel_sail = null;
                        $finance_approve_status = 1;
                    }
                }
            }

            $export_master->fill([
                'shipping_company_id' => $request->shipping_co,
                'voyage' => $request->voyage,
                'staffing_date' => $request->staffing_dt,
                'staffing_location' => $request->staffing_location,
                'vessel_berth' => $request->vsl_berth,
                'mother_vessel' => $request->mother_vessel,
                'feeder_vessel' => $request->feeder_vessel,
                'vessel_sail' => $vessel_sail,
                'vessel_sail_approve_status' => $vessel_sail_approve_status,
                'finance_vessel_sail' => $finance_vessel_sail,
                'finance_approve_status' => $finance_approve_status,
                'forwarder_id' => $request->forwarder_id,
                'hub_id' => $request->hub,
                'etd_hub_date' => $request->etd_hub,
                'eta_destination_date' => $request->eta_dest,
                'fcr_no' => $request->fcr_no,
                'fcr_date' => $request->fcr_date,
                'cus_noting' => $request->cus_noting,
                'assessment_date' => $request->assessment_date,
                'examine_date' => $request->examine_date,
                'exp_release_date' => $request->exp_release_date,
                'ex_factory_date' => $request->ex_factory_date,
                // 'ex_fty_dt_status' => $ex_fty_dt_status,
                'ex_factory_entry_date_time' => $export_master->ex_factory_date ? ($export_master->ex_factory_entry_date_time ?? date('Y-m-d H:i:s',strtotime($export_master->ex_factory_date))) :  ($request->ex_factory_date ? date('Y-m-d H:i:s') : null),
                'feeder_mode' => $request->feeder_mode,
                'shipping_bill_no' => $request->shipping_bill_no,
                'shipping_bill_date' => $request->shipping_bill_date,
                'shipping_discount' => $request->shipping_discount,
                'passbook_vol_no' => $request->passbook_vol_no,
                'passbook_page_no' => $request->passbook_page_no,
                'feeder_amount' => $request->feeder_amount,
                'feeder_exc_rate' => $request->feeder_exc_rate,
                'feeder_dollar_amount' => $request->feeder_dollar_amount,
                'lc_receive_date' => $request->lc_receive_date,
                'insurance_charge' => $request->insurance_charge,
                'insurance_exc_rate' => $request->insurance_exc_rate,
                'insurance_dollar_amount' => $request->insurance_dollar_amount,
                'doc_sub_buyer_date' => $request->doc_sub_buyer_date,
                'payment_inv_sd_date' => $request->payment_inv_sd_date,
                'fr_dt' => $request->fr_dt,
                'insurance_no' => $request->insurance_no,
                'bl_no' => $request->bl_no,
                'bl_date' => $request->bl_date,
                'bl_release_date' => $request->bl_release_date,
                'bl_surrender_date' => $request->bl_surrender_date,
                'import_from_epz' => $request->import_from_epz,
                'updated_by' => auth()->user()->id,
                'eta_feeder' => $request->eta_feeder,
                'feeder_voyage_no' => $request->feeder_voyage_no,
                'mother_voyage_no' => $request->mother_voyage_no,
                'freight_rcv_usd' => $request->freight_rcv_usd,
                'mbl_no' => $request->mbl_no,
                'mbl_date' => $request->mbl_date,
                'certificate_origin_date' => $request->certificate_origin_date,
                'vessel_sail_approve_status' => $vessel_sail_approve_status,
                // 'etd_feeder' => $request->etd_feeder,
            ]);

            if ($export_master->isDirty()) {
                // Check the initial ex fty date is null and new ex fty date is assigned only then create a new gs invoice and and fill the data
                if (is_null($export_master->getOriginal('ex_factory_date')) && !is_null($export_master->getDirty()['ex_factory_date'])) {
                    $export_master->gs_invoice_no = $this->_generateNewGsInvoiceNo($export_master->getDirty()['ex_factory_date']);
                }

                $export_master->save();
            }

            DB::table('mbmcomm.export_child_container')->where('export_master_id', $id)->delete();
            $export_child_container = [];
            foreach ($request->container as $container) {
                $export_child_container[] = [
                    'export_master_id' => $id,
                    'container_no' => $container['container_number'] ?? null,
                    'size' => $container['container_size'] ?? null,
                    'container_sl' => $container['container_sl'] ?? null,
                    // 'qty' => $container['container_qty']??null,

                ];
            }
            DB::table('mbmcomm.export_child_container')->insert($export_child_container);

            $updated_data = DB::table('mbmcomm.export_master')->where('id', $id)->first();
            if (isset($updated_data->ex_factory_date)) {
                $export_child_po_info_data = DB::table('mbmcomm.export_child_po_info')->where('export_master_id', $id)->get();
                 DB::table('mbmcomm.export_child_po_info')->where('export_master_id', $id)->update([
                    'lock_status' => 1,
                ]);
                DB::table('mbm_production.pr_po_packing')->whereIn('export_child_po_info_id', $export_child_po_info_data->pluck('id'))->update([
                    'lock_status' => 1,
                ]);
            }
            if (
                empty($updated_data->cus_noting) &&
                empty($updated_data->assessment_date) &&
                empty($updated_data->examine_date) &&
                empty($updated_data->exp_release_date) &&
                empty($updated_data->ex_factory_date) &&
                empty($updated_data->feeder_mode) &&
                empty($updated_data->shipping_bill_no) &&
                empty($updated_data->shipping_bill_date) &&
                empty($updated_data->shipping_discount) &&
                empty($updated_data->passbook_vol_no) &&
                empty($updated_data->passbook_page_no) &&
                empty($updated_data->feeder_amount) &&
                empty($updated_data->lc_receive_date) &&
                empty($updated_data->bl_no) &&
                empty($updated_data->bl_date) &&
                empty($updated_data->bl_release_date) &&
                empty($updated_data->bl_surrender_date)
            ) {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 0, // incomplete
                    ]);
            } else if (
                !empty($updated_data->cus_noting) &&
                !empty($updated_data->assessment_date) &&
                !empty($updated_data->examine_date) &&
                !empty($updated_data->exp_release_date) &&
                !empty($updated_data->ex_factory_date) &&
                !empty($updated_data->feeder_mode) &&
                !empty($updated_data->shipping_bill_no) &&
                !empty($updated_data->shipping_bill_date) &&
                !empty($updated_data->shipping_discount) &&
                !empty($updated_data->passbook_vol_no) &&
                !empty($updated_data->passbook_page_no) &&
                !empty($updated_data->feeder_amount) &&
                !empty($updated_data->lc_receive_date) &&
                !empty($updated_data->bl_no) &&
                !empty($updated_data->bl_date) &&
                !empty($updated_data->bl_release_date) &&
                !empty($updated_data->bl_surrender_date)
            ) {

                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 2, // complete
                    ]);
            } else {
                DB::table('mbmcomm.export_master')
                    ->where('id', $id)
                    ->update([
                        'doc_info_status' => 1, //partial complete
                    ]);
            }

            // if($journalFlag == 1){
            //     $default_coa = accountDefaultSettings();
            //     $accountInfo = [];
            //     $accountInfo['debit_account_id'] = $default_coa['dmc_acc_id'];//Direct materials consumed 292
            //     $accountInfo['credit_account_id'] = $default_coa['gite_acc_id'];//Goods in transit-Export 288
            //     $accountInfo['des'] = 'GITE to COGS';
            //     $journal = $this->createChallanJournal($export_master, $accountInfo);
            //     if($journal['status'] == 'error')
            //     {
            //         DB::rollback();
            //         $data['type'] = 'error';
            //         $data['message'] = $journal['message'];
            //         return $data;
            //     }
            // }

            if($request->weight_record_status != 1 && count($request->po_list) > 0)
            {
                foreach ($request->po_list as $exp_po) {
                    ExportChildPOInfo::findOrFail($exp_po['id'])->update([
                        'net_weight' => $exp_po['net_weight'],
                        'net_net_weight' => $exp_po['net_net_weight'],
                        'gross_weight' => $exp_po['gross_weight'],
                        'cbm' => $exp_po['cbm'],
                    ]);
                }

            }

            DB::commit();
            $this->logFileWrite("Export Shipping Info Updated", $id);
            $data['type'] = 'success';
            $data['message'] = 'Successfully Shipping info Saved';

        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
        }

        return $data;
    }

    public function unlock_ex_fty_date(int $id)
    {
        $data['status'] = 'error';
        try {
            $unlocked = ExportMaster::find($id)->update(['ex_fty_dt_status'=>0]);
            if($unlocked)
            {
                $data['status'] = 'success';
                $data['message'] = 'Unlocked successfully';
            }else{
                $data['message'] = 'Failed to unlock!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function unlock_vessel_sail_date(int $id)
    {
        $data['status'] = 'error';
        try {
            $unlocked = ExportMaster::find($id)->update(['vessel_sail_lock_status'=>0]);
            if($unlocked)
            {
                $data['status'] = 'success';
                $data['message'] = 'Unlocked successfully';
            }else{
                $data['message'] = 'Failed to unlock!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function createChallanJournal($data, $accountInfo)
    {
        // dd($data);
        // account journal
        $journalInfo = [];
        $buyer = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $file = CmFile::findOrFail($data->file_id);
        $invoiceBank = DB::table('mbmcomm.export_master as a')
        ->leftJoin('cm_sales_contract as b', 'a.cm_sales_contract_id', '=', 'b.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('bank as ref_lean_bnk', 'b.ref_lien_bank_id', '=', 'ref_lean_bnk.id')
        ->leftJoin('mbmcomm.elc as elc', 'a.elc_id', '=', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->selectRaw("COALESCE(lean_bnk.short_code,leanb.short_code) as bank,ref_lean_bnk.short_code as apparel_bank,a.lsa_status,a.total_actual_invoice_value")
        ->where('a.id',$data->id)
        ->first();

        $vessel_sail = $data->finance_approve_status == 2 ? $data->finance_vessel_sail : $data->vessel_sail;
        if(!$vessel_sail)
        {
            return [
                'status' => 'error',
                'message' => 'Vessel sail date is missing'
            ];
        }
        
        $systemExchangeRates = $this->financeService->current_exchange_rate('USD', ( $vessel_sail ?  $vessel_sail : ""));
        $exchangeRateId = $systemExchangeRates->id;
        $exchangeRate = $systemExchangeRates->tt_clean_rate;

        // if($accountInfo['des'] == 'GITE to COGS'){

        //     $getChildPo = DB::table('mbmcomm.export_child_po_info')->select('id', 'mr_order_entry_order_id', 'inv_qty')->where('export_master_id', $data->id)->get();
        //     $ordIds = array_column($getChildPo->toArray(), 'mr_order_entry_order_id');
        //     $washPrice = DB::table('mr_order_operation_n_cost')
        //         ->whereIn('mr_order_entry_order_id', $ordIds)
        //         ->where('mr_operation_opr_id', 9)
        //         ->pluck('unit_price', 'mr_order_entry_order_id');

        //     $ordBomData = DB::table('mr_order_bom_costing_booking')
        //         ->select('id', 'order_id', 'issue_price', DB::raw('FORMAT((((consumption / 100) * extra_percent) + consumption) * precost_unit_price, 4) as unit_cost'))
        //         ->whereIn('order_id', $ordIds)
        //         ->where('issue_flag', 1)
        //         ->get();

        //     $ordWisePrice = collect($ordBomData)->groupBy('order_id', true)
        //         ->map(function($q, $ordKey)use($washPrice, $exchangeRate){
        //             $price = collect($q)->sum('issue_price')??0;
        //             // wash cost
        //             $washPrice = $washPrice[$ordKey]??0;
        //             if($washPrice > 0){
        //                 $washPrice = number_format($washPrice * $exchangeRate, 3, '.', '');
        //                 $price += $washPrice;
        //             }
        //             return $price;
        //         });

        //     $totalAmount = 0;
        //     foreach ($getChildPo as $key => $value) {
        //         $qty = $value->inv_qty??0;
        //         $fob = $ordWisePrice[$value->mr_order_entry_order_id]??0;
        //         $poFob = $fob*$qty;
        //         $totalAmount += $poFob;
        //     }
        //     $journalInfo['price'] = $totalAmount;
        // }else{
        //     $journalInfo['price'] = $data->total_invoice_value;
        // }

        $journalInfo['debit_account_id'] = $accountInfo['debit_account_id'];
        $journalInfo['credit_account_id'] = $accountInfo['credit_account_id'];
        $journalInfo['details_id'] = $data->id;
        $journalInfo['name'] = 'TRE to RE';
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
        $total_amount = number_format($data->total_invoice_value * $exchangeRate, 2, '.', '');
        $journalInfo['item_details'] = [
            [
                'key' => 'Bank',
                'value' =>  $invoiceBank->bank
            ],
            [
                'key' => 'File No.',
                'value' => $file->file_no
            ],
            [
                'key' => 'Buyer',
                'value' => $buyer[$data->buyer_id] ??''
            ],
            [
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
                'key' => 'Ship On Board (Vessel Sail) Date',
                'value' => date('d-M-y',strtotime( $vessel_sail))??''
            ]
        ];

        $json_details = $journalInfo['item_details'];
        $default_coa = accountDefaultSettings();
        $journalInfo['debit_account_id'] = $default_coa['tre_acc_id'];
        $journalInfo['credit_account_id'] = $default_coa['re_acc_id'];
        $journalInfo['des'] = 'TRE to RE';
        $item_data = [];
        $json_data = (object)[
            'source_point' => $journalInfo['des'],
            'show_json_data' => 1,
            'details' => $json_details,
            'subject_id' => $data->id,
            'subject_type' => 'export_receivable',
            'unit_id' => $unit_id
        ];
        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $journalInfo['debit_account_id'],
            'debit' => $total_amount,
            'credit' => 0,
            'narration' => "Goods sold to ".($buyer[$data->buyer_id] ?? null).", $".$data->total_invoice_value."@$exchangeRate Fno: $file->file_no, Invno# $data->invoice_no, Bank: $invoiceBank->bank",
            'type' => 'export_receivable',
            'source' => $data->id,
            'supplier_id' => $data->buyer_id,
            'supplier_type' => 9
        ]);

        array_push($item_data, [
            'cost_centre_id' => $costCenterId,
            'chart_of_account_id' => $journalInfo['credit_account_id'],
            'debit' => 0,
            'credit' => $total_amount,
            'narration' => "Goods sold to ".($buyer[$data->buyer_id] ?? null).", $".$data->total_invoice_value."@$exchangeRate Fno: $file->file_no, Invno# $data->invoice_no, Bank: $invoiceBank->bank",
            'type' => 'export_receivable',
            'source' => $data->id,
            'supplier_id' => $data->buyer_id,
            'supplier_type' => 9
        ]);

        $result = $this->financeService->saveLedgerEntries(5, ( $vessel_sail ? date('Y-m-d H:i:s',strtotime( $vessel_sail)) : date('Y-m-d H:i:s')), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data);

        if($result['success'] == true){
            $buyer_ledger = (object)[
                'supplier_id' => $data->buyer_id,
                'date' =>  $vessel_sail,
                'debit' => $total_amount,
                'credit' => 0,
                'payment_type' => 'bank-transfer',
                'payment_details' => 'Trade Receivable',
                'notes' => "Invoice No. $data->invoice_no",
                'bank_account_id' => 0,
                'supplier_payment_id' => 0,
                'exchange_rate_id' =>  $exchangeRateId,
                'supplier_type'=> 9,
                'entry_id' => $result['entry']->id
            ];
            if($data->buyer_id ==  68 && $invoiceBank->lsa_status == 1)
            {
                if(!Entry::whereSubjectId($data->id)->whereSubjectType('export_receivable')->where('unit_id',21)->exists())
                {
                    $costCenter = $this->financeService->cost_center_by_unit_dept(21, 56);
                    $costCenterId = $costCenter->id;
                    $companyId = $costCenter->company_id??0;
                    foreach ($journalInfo['item_details'] as &$detail) {
                        if ($detail['key'] === 'Bank') {
                            $detail['value'] = $invoiceBank->apparel_bank;
                            break;
                        }
                    }

                    unset($detail);
                    $json_details = $journalInfo['item_details'];
                    $json_data = (object)[
                        'source_point' => $journalInfo['des'],
                        'show_json_data' => 1,
                        'details' => $json_details,
                        'subject_id' => $data->id,
                        'subject_type' => 'export_receivable',
                        'unit_id' => 21
                    ];
                    $narration =  "Goods sold to ".($buyer[$data->buyer_id] ?? null).", $".$data->total_invoice_value."@$exchangeRate Fno: $file->file_no, Invno# $data->invoice_no, Bank: $invoiceBank->apparel_bank";
                    $total_actual_amount = number_format($invoiceBank->total_actual_invoice_value * $exchangeRate, 2, '.', '');
                    $item_data[0]['debit'] = $total_actual_amount;
                    $item_data[0]['narration'] = $narration;
                    $item_data[1]['credit'] = $total_actual_amount;
                    $item_data[1]['narration'] = $narration;
                    $apparelJournal = $this->financeService->saveLedgerEntries(5, ( $vessel_sail ? date('Y-m-d H:i:s',strtotime( $vessel_sail)) : date('Y-m-d H:i:s')), 1, '', $journalInfo['name'], $item_data, $exchangeRateId, 0, 0, 0, $companyId, $json_data);
                    if($apparelJournal['success'] == true){
                        $apparel_buyer_ledger = (object)[
                            'supplier_id' => $data->buyer_id,
                            'date' =>  $vessel_sail,
                            'debit' => $total_actual_amount,
                            'credit' => 0,
                            'payment_type' => 'bank-transfer',
                            'payment_details' => 'Trade Receivable',
                            'notes' => "Invoice No. $data->invoice_no",
                            'bank_account_id' => 0,
                            'supplier_payment_id' => 0,
                            'exchange_rate_id' =>  $exchangeRateId,
                            'supplier_type'=> 9,
                            'entry_id' => $apparelJournal['entry']->id
                        ];
                        $apparel_buyer_ledger_data =  $this->financeService->saveSupplierLedger($apparel_buyer_ledger,9);

                        if(!$apparel_buyer_ledger_data)
                        {
                            return [
                                'status' => 'error',
                                'message' => 'Failed to insert buyer ledger data for apparel'
                            ];
                        }else{
                            return [
                                'status' => 'success',
                                'message' => 'Success',
                            ];
                        }
                    }else{
                        return [
                            'status' => 'error',
                            'message' => 'Failed to create journal for apparel'
                        ];
                    }
                }
            }
            $buyer_ledger_data =  $this->financeService->saveSupplierLedger($buyer_ledger,9);
            if(!$buyer_ledger_data)
            {
                return [
                    'status' => 'error',
                    'message' => 'Failed to insert buyer ledger data'
                ];
            }else{
                return [
                    'status' => 'success',
                    'message' => 'Success',
                ];
            }
        }else{
            return [
                'status' => 'error',
                'message' => 'Failed to create journal'
            ];
        }


        // if($accountInfo['des'] == 'GITE to COGS'){
        //     $default_coa = accountDefaultSettings();
        //     $accountInfo['debit_account_id'] = $default_coa['tre_acc_id'];
        //     $accountInfo['credit_account_id'] = $default_coa['re_acc_id'];
        //     $accountInfo['des'] = 'TRE to RE';
        //     $this->createChallanJournal($data, $accountInfo);
        // }
    }

    public function air_freight_authorization_data($id)
    {
        $data = [];
        $autorization = FreightAuthorization::with('merchandiser')->where('export_master_id', $id)->first();
        if(!$autorization)
        {
            $export = DB::table('mbmcomm.export_master as e')
                ->join('mr_buyer as b','e.buyer_id','b.b_id')
                ->selectRaw("e.id,e.invoice_no, b.b_name, e.feeder_dollar_amount, e.item, e.total_invoice_value, e.total_invoice_qty, e.ex_factory_date")
                ->where('e.id', $id)
                ->first();
            $export_po = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as o', 'a.mr_order_entry_order_id', '=', 'o.order_id')
            ->join('mr_style as s', 'o.mr_style_stl_id', '=', 's.stl_id')
            ->join('mr_purchase_order as p', 'a.mr_purchase_order_id', '=', 'p.po_id')
            ->where('a.export_master_id', $id)
            ->selectRaw("p.po_id,p.po_no,s.stl_no,o.order_code,a.gross_weight,p.po_ex_fty")
            ->orderBy('p.po_ex_fty','asc')
            ->get();
            $export->stl_no = implode(', ',$export_po->pluck('stl_no')->unique()->filter()->toArray());
            $export->order_code = implode(', ',$export_po->pluck('order_code')->unique()->filter()->toArray());
            $export->po_no = implode(', ',$export_po->pluck('po_no')->unique()->filter()->toArray());
            $export->shipment_date = $export_po->first()->po_ex_fty;
            $export->gross_weight = number_format($export_po->sum('gross_weight'),2,'.','');
            $export->per_kg_freight_charge = $export->gross_weight > 0 ? number_format(($export->feeder_dollar_amount??0)/$export->gross_weight,2,'.','') : 0;
            $export->merchant_user_id = null;
            $export->send_date = date('Y-m-d');
            $export->order_confirmation_date = null;
            $export->fabric_booking_date = null;
            $export->fabric_delivery_date = null;
            $export->file_handover_date = null;
            $export->status = 0;//not send
        }else{
            $export = json_decode($autorization->freight_data);
            $export->status = 1;//send
            $export->merchandiser = optional($autorization->merchandiser)->name;//send
            $export->send_date = $autorization->send_date;//send
        }
        return response()->json($export);
    }

    public function merchant_user_list(Request $request)
    {
        $users = DB::table('hr_as_basic_info as h')
        ->join('users as u','h.associate_id','u.associate_id')
        ->selectRaw("u.id,CONCAT_WS(' | ',h.as_name,h.associate_id) as name")
        ->where('h.as_name','like',"%$request->search_text%")
        ->where([['h.as_status',1],['h.as_department_id',53]])
        ->get();
        return response()->json($users);
    }

    public function store_air_freight_authorization(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $result = FreightAuthorization::create([
                'export_master_id' => $request->id,
                'merchant_user_id' => $request->merchant_user_id,
                'send_date' => $request->send_date,
                'freight_data' => json_encode($request->all()),
                'created_by' => auth()->user()->id,
            ]);
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Authorization form send to merchandiser successfully';
            }else{
                $data['message'] = 'Failed to send authorization form';
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function fcrData(int $id)
    {
        $export_master = DB::table('mbmcomm.export_master as e')
        ->leftJoin('mbmcomm.stuffing_location as sl','e.staffing_location','sl.id')
        ->leftJoin('cm_file as f','e.file_id','f.id')
        ->leftJoin('hr_unit as h','f.hr_unit','h.hr_unit_id')
        ->selectRaw("e.invoice_no,DATE_FORMAT(e.invoice_date,'%d-%m-%Y') as invoice_date,e.exp_no,
        DATE_FORMAT(e.exp_date,'%d-%m-%Y') as exp_date,e.elc_no,DATE_FORMAT(e.elc_date,'%d-%m-%Y') as elc_date,sl.address as stuffing_location,sl.code as stuffing_location_code,
        e.shipping_bill_no,DATE_FORMAT(e.shipping_bill_date,'%d-%m-%Y') as shipping_bill_date,e.buyer_id,h.hr_unit_name,h.hr_unit_address")
        ->where('e.id',$id)
        ->first();
        if($export_master->buyer_id == 44){
           
        }else{

        }
        $garment_hs_codes = DB::table('mbmcomm.garment_hs_code')->select('id', 'hs_code','product_code')->orderBy('id','asc')->get();
        $exp_po = DB::table('mbmcomm.export_child_po_info as a')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
            ->leftJoin('mr_material_color as m', 'd.clr_id', '=', 'm.clr_id')
            ->select(
                'd.po_no',
                'b.order_code',
                'c.stl_no',
                'a.inv_qty',
                'a.carton_qty',
                'a.hs_code_id',
                'a.fabric_description',
                'a.garment_description','d.buyer_contract','a.cat_no',
                DB::raw("(CASE WHEN d.po_type= 'regular' THEN m.clr_name ELSE d.remarks END) as pc9")
            )
            ->where('a.export_master_id', $id)
            ->orderBy('a.id', 'asc')
            ->get()->map(function($q) use ($garment_hs_codes,$export_master){
                $hs_code_ids = $q->hs_code_id ? explode(',',$q->hs_code_id) : [];
                if($export_master->buyer_id == 44)
                {
                    $hs_codes = collect($garment_hs_codes)->whereIn('id', $hs_code_ids)->pluck('product_code','hs_code')->unique()->filter()->all();
                }else{
                    $hs_codes = collect($garment_hs_codes)->whereIn('id', $hs_code_ids)->pluck('hs_code')->unique()->filter()->all();
                }
                
                $q->hs_code = $hs_codes;
                $q->fabric_description = preg_replace('/\s+/', ' ', trim($q->fabric_description));
                $q->garment_description = preg_replace('/\s+/', ' ', trim($q->garment_description));
                return $q;
            });
        if($export_master->buyer_id == 44)
        {
            $export_master->hs_code = collect($exp_po)
            ->reduce(function($carry, $q) {
                if (!empty($q->hs_code) && is_array($q->hs_code)) {
                    foreach ($q->hs_code as $k => $v) {
                        if ($v === null || $v === '') continue;
                        if (!isset($carry[$k])) {        // keep first occurrence
                            $carry[$k] = $v;
                        }
                        // if you want to overwrite with later values, use:
                        // $carry[$k] = $v;
                    }
                }
                return $carry;
            }, []);

        }else{
            $export_master->hs_code =  implode(', ',collect($exp_po)->flatMap(fn($q) => $q->hs_code)->unique()->filter()->toArray());
        }
        
        $export_master->po_no = implode(', ',$exp_po->pluck('po_no')->unique()->filter()->toArray());
        $export_master->cat_no = implode(', ',$exp_po->pluck('cat_no')->unique()->filter()->toArray());
        $export_master->stl_no = implode(', ',$exp_po->pluck('pc9')->unique()->filter()->toArray());
        $export_master->fabric_description = implode(', ',$exp_po->pluck('fabric_description')->unique()->filter()->toArray());
        $export_master->garment_description = implode(', ',$exp_po->pluck('garment_description')->unique()->filter()->toArray());
        $export_master->total_invoice_qty = $exp_po->sum('inv_qty');
        $export_master->total_ctn = $exp_po->sum('carton_qty');
        $export_master->buyer_contract = $exp_po->first()->buyer_contract ?? null;
        return response()->json($export_master);
    }
}
