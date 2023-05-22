<?php

namespace App\Http\Controllers\Commercial\CashIncentive;

use DateTime,Excel;
use Illuminate\Http\Request;
use App\Models\Commercial\CmFile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\Commercial\ExportMaster;
use App\Exports\Commercial\IncentiveExport;
use App\Models\Commercial\CashIncentiveChild;
use App\Models\Commercial\CashIncentiveMaster;
use App\Models\Commercial\OracleCashIncentiveChild;
use App\Models\Commercial\OracleCashIncentiveMaster;

class OracleCashIncentiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function create()
    {
        $data['tracking_code'] = date('Y').'-'.date('mds').rand(11,99);
        return view('commercial.cash-incentive.oracle-entry', compact('data'));
    }

    public function invoice_list($file_id,$incentive_type)
    {
        $data['type'] = 'error';
        try {
            $data['invoices'] = [];
            $invoice_list = DB::table('mbmcomm.oracle_cash_incentive_child as oc')
            ->join('mbmcomm.oracle_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
            ->join('cm_file as f','om.file_id','f.id')
            ->select('oc.*','om.incentive_type','f.file_no','om.code')
            ->where('f.file_no',$file_id)
            ->when($incentive_type,function($q) use ($incentive_type){
                $q->where('om.incentive_type',$incentive_type);
            })
            ->orderBy('oc.id','asc')
            ->get();

            $oracleDB = oracle_db();
            $invoices = $oracleDB->table('EXPORT_CASH_INCENTIVE as a')
            ->select('a.*','a.ram as rim_value','a.invno',DB::raw("CONCAT(SUBSTR(a.fno,3),a.invno) as inv_no"),DB::raw("to_char(a.invdt,'yyyy-mm-dd') AS invdt"),DB::raw("to_char(a.expdt,'yyyy-mm-dd') AS expdt"),
            DB::raw("to_char(a.rdt,'yyyy-mm-dd') AS rdt"),DB::raw("to_char(a.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),DB::raw("to_char(a.ex_fty,'yyyy-mm-dd') AS ex_fty"),
            DB::raw("null as incentive_value"),DB::raw("null as net_fob_value"))
            ->where('a.fno',$file_id)
            ->whereNotNull('a.ram')
            ->when($incentive_type == 4,function($q){
                $q->where('a.pct',4);
            })
            ->when(count($invoice_list) > 0,function($q) use ($invoice_list){
                $q->whereNotIn('a.invno',collect($invoice_list)->pluck('invoice_no')->all());
            })
            ->orderBy('a.expno','asc')
            ->get();

            $first_invoice = $oracleDB->table('EXPORT_CASH_INCENTIVE')->where('fno',$file_id)
            ->whereNotNull('ram')->orderBy('rdt','asc')->first();
            $from_date = new DateTime($first_invoice->rdt);
            $to_date = new DateTime(date('Y-m-d'));

            $data['tenor_days'] = $from_date->diff($to_date)->days;

            if(!$invoices->isEmpty())
            {
                $data['invoices'] = $invoices;
                $data['type'] = 'success';
                $data['message'] = "Data Found";
            }else{
                $data['message'] = "No New Invoice Data Available!";
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }


        return response()->json($data);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $buyers = ['LVI'=>'LEVIS',
            'HNM' => 'H&M',
            'GST' => 'G-STAR',
            'TEN' => 'TOPTEN',
            'SMR' => 'SANMAR',
            'JGO' => 'JAAGO',
            'NXT' => 'Next'];
            $buyer_code = isset($buyers[$request->invoices[0]['byr']]) ? $buyers[$request->invoices[0]['byr']] : $request->invoices[0]['byr'];
            $buyer_id = DB::table('mr_buyer')->where('b_shortname',$buyer_code)->value('b_id');

            $salesContracts = collect($request->invoices)->pluck('elcno')->unique()->all();
            $sales_contracts = [];
            foreach ($salesContracts as $key => $value) {
                $sales_contracts[] = DB::table('cm_sales_contract')->where('lc_contract_no',$value)->value('id');
            }


            $ci_master = OracleCashIncentiveMaster::create([
                "code" => $request->code,
                "incentive_type" => $request->incentive_type,
                "file_id" => DB::table('cm_file')->where('file_no',$request->file_no)->value('id'),
                "unit_id" => $request->unit_id,
                "buyer_id" => $buyer_id,
                "bank" => $request->invoices[0]['bnk'],
                "sales_contracts" => implode(',',collect($sales_contracts)->filter()->values()->all()),
                "bs_dt" => $request->bs_dt,
                "rcv_amount_bdt" => $request->rcv_amount_bdt,
                "bcr_dt" => $request->bcr_dt,
                "bgcr_dt" => $request->bgcr_dt,
                "apc_dt" => $request->apc_dt,
                "ac_dt" => $request->ac_dt,
                "res_person" => $request->res_person,
                "total_rim_value" => $request->total_rim_value,
                "total_incentive_value" => $request->total_incentive_value,
                "total_fread_amount" => $request->total_fread_value,
                "total_insurance_amount" => $request->total_insurance_value,
                "total_net_fob_amount" => $request->total_net_fob_value,
                "created_by" => auth()->user()->id
            ]);
            if($ci_master)
            {
                $invoices = [];
                foreach ($request->invoices as $key => $value) {
                    $invoices[] = collect($value)->only(['rim_value','rdt','vsl_sail','ex_fty'])->merge(['cash_incentive_master_id'=>$ci_master->id,'invoice_no'=>$value['invno'],'created_at'=>date('Y-m-d H:i:s')])->all();
                }
                if(count($invoices) > 0)
                {
                    OracleCashIncentiveChild::insert($invoices);
                }

                $data['type'] = 'success';
                $data['message'] = 'File Cash Icentive Applied Successfully';
            }else{
                $data['message'] = 'Failed to apply. Try Again!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function incentive_percentage_list()
    {
        return view('commercial.cash-incentive.oracle-index');
    }
    public function incentive_percentage_list_data(Request $request)
    {
        $query = DB::table('mbmcomm.oracle_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name','b.b_shortname');
        return $this->commService->sortPaginate($query, $request);
    }

    public function edit(int $id)
    {
        $ci_master = DB::table('mbmcomm.oracle_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name')
        ->where('cim.id',$id)
        ->first();

        $ci_master_invoices = DB::table('mbmcomm.oracle_cash_incentive_child as oc')
        ->leftJoin('mbmcomm.oracle_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
        ->leftJoin('cm_file as f','om.file_id','f.id')
        ->select('oc.*')
        ->where('oc.cash_incentive_master_id',$id)
        ->orderBy('oc.id','asc')
        ->get();

        $all_invoice_list = DB::table('mbmcomm.oracle_cash_incentive_child as oc')
            ->leftJoin('mbmcomm.oracle_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
            ->leftJoin('cm_file as f','om.file_id','f.id')
            ->select('oc.*')
            ->where('f.file_no',$ci_master->file_no)
            ->where('om.incentive_type',$ci_master->incentive_type)
            ->whereNotIn('oc.id',collect($ci_master_invoices)->pluck('id')->all())
            ->orderBy('oc.id','asc')
            ->get();
        $oracleDB = oracle_db();
        $invoices = $oracleDB->table('EXPORT_CASH_INCENTIVE as a')
        ->select('a.*','a.ram as rim_value','a.invno',DB::raw("CONCAT(SUBSTR(a.fno,3),a.invno) as inv_no"),DB::raw("to_char(a.invdt,'yyyy-mm-dd') AS invdt"),DB::raw("to_char(a.expdt,'yyyy-mm-dd') AS expdt"),
        DB::raw("to_char(a.rdt,'yyyy-mm-dd') AS rdt"),DB::raw("to_char(a.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),DB::raw("to_char(a.ex_fty,'yyyy-mm-dd') AS ex_fty"),
        DB::raw("null as incentive_value"),DB::raw("null as net_fob_value"))
        ->where('a.fno',$ci_master->file_no)
        ->whereNotNull('a.ram')
        ->when((int) $ci_master->incentive_type == 4,function($q){
            $q->where('a.pct',4);
        })
        ->when(count($all_invoice_list) > 0,function($q) use ($all_invoice_list){
            $q->whereNotIn('a.invno',collect($all_invoice_list)->pluck('invoice_no')->all());
        })
        ->orderBy('a.expno','asc')
        ->get();

        $data['invoices'] = [];

        if(count($invoices) > 0)
        {
            $data['invoices'] = collect($invoices)->map(function($q) use ($ci_master_invoices){
                $invoice = collect($ci_master_invoices)->where('invoice_no',$q->invno);
                $q->rim_value = collect($invoice)->count() > 0 ? $invoice->first()->rim_value : $q->rim_value;
                $q->rdt = collect($invoice)->count() > 0 ? $invoice->first()->rdt : $q->rdt;
                $q->ex_fty = collect($invoice)->count() > 0 ? $invoice->first()->ex_fty : $q->ex_fty;
                $q->vsl_sail = collect($invoice)->count() > 0 ? $invoice->first()->vsl_sail : $q->vsl_sail;
                return $q;
            });
        }

        $first_invoice = $oracleDB->table('EXPORT_CASH_INCENTIVE')->where('fno',$ci_master->file_no)
        ->whereNotNull('ram')->orderBy('rdt','asc')->first();
        $from_date = new DateTime($first_invoice->rdt);
        $to_date = new DateTime(date('Y-m-d'));

        $data['tenor_days'] = $from_date->diff($to_date)->days;

        $data['incentive_master'] = $ci_master;

        $data['invoice_no'] = collect($ci_master_invoices)->pluck('invoice_no')->all();

        return view('commercial.cash-incentive.oracle-edit', compact('data'));
    }

    public function update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $inputs = $request->all();
            $salesContracts = collect($inputs['invoices'])->pluck('elcno')->unique()->all();
            $sales_contracts = [];
            foreach ($salesContracts as $key => $value) {
                $sales_contracts[] = DB::table('cm_sales_contract')->where('lc_contract_no',$value)->value('id');
            }

            $ci_master = OracleCashIncentiveMaster::findOrFail($inputs['id'])->update([
                "sales_contracts" => implode(',',collect($sales_contracts)->filter()->values()->all()),
                "bs_dt" => $inputs['bs_dt'],
                "rcv_amount_bdt" => $inputs['rcv_amount_bdt'],
                "bcr_dt" => $inputs['bcr_dt'],
                "bgcr_dt" => $inputs['bgcr_dt'],
                "apc_dt" => $inputs['apc_dt'],
                "ac_dt" => $inputs['ac_dt'],
                "res_person" => $inputs['res_person'],
                "total_rim_value" => $inputs['total_rim_value'],
                "total_incentive_value" => $inputs['total_incentive_value'],
                "total_fread_amount" => $inputs['total_fread_value'],
                "total_insurance_amount" => $inputs['total_insurance_value'],
                "total_net_fob_amount" => $inputs['total_net_fob_value'],
                "updated_by" => auth()->user()->id
            ]);

            if($ci_master)
            {
                $invoices = [];
                $old_child = OracleCashIncentiveChild::where('cash_incentive_master_id',$inputs['id'])->get();
                $old_details = collect($old_child)->pluck('invoice_no')->all();
                $new_details    = collect($inputs['invoices'])->pluck('invno')->all();
                $remove_details = array_diff($old_details,$new_details);

                foreach ($inputs['invoices'] as $key => $value) {
                    OracleCashIncentiveChild::updateOrCreate(
                        ['cash_incentive_master_id'=>$inputs['id'],'invoice_no'=>$value['invno']],
                        collect($value)->only(['rim_value','rdt','vsl_sail','ex_fty'])->all());
                }
                if(count($remove_details) > 0)
                {
                    OracleCashIncentiveChild::where('cash_incentive_master_id',$inputs['id'],)->whereIn('invoice_no',$remove_details)->delete();
                }

                $data['type'] = 'success';
                $data['message'] = 'Data Updated Successfully';
            }else{
                $data['message'] = 'Failed to update. Try Again!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function show(int $id)
    {
        $ci_master = DB::table('mbmcomm.oracle_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name','b.b_shortname')
        ->where('cim.id',$id)
        ->first();

        $ci_master_invoices = DB::table('mbmcomm.oracle_cash_incentive_child as oc')
        ->leftJoin('mbmcomm.oracle_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
        ->leftJoin('cm_file as f','om.file_id','f.id')
        ->select('oc.*')
        ->where('oc.cash_incentive_master_id',$id)
        ->orderBy('oc.id','asc')
        ->get();

        $oracleDB = oracle_db();
        $invoices = $oracleDB->table('EXPORT_CASH_INCENTIVE as a')
        ->select('a.*','a.ram as rim_value','a.invno',DB::raw("CONCAT(SUBSTR(a.fno,3),a.invno) as inv_no"),DB::raw("to_char(a.invdt,'yyyy-mm-dd') AS invdt"),DB::raw("to_char(a.expdt,'yyyy-mm-dd') AS expdt"),
        DB::raw("to_char(a.rdt,'yyyy-mm-dd') AS rdt"),DB::raw("to_char(a.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),DB::raw("to_char(a.ex_fty,'yyyy-mm-dd') AS ex_fty"),
        DB::raw("null as incentive_value"),DB::raw("null as net_fob_value"))
        ->where('a.fno',$ci_master->file_no)
        ->whereNotNull('a.ram')
        ->when((int) $ci_master->incentive_type == 4,function($q){
            $q->where('a.pct',4);
        })
        ->when(count($ci_master_invoices) > 0,function($q) use ($ci_master_invoices){
            $q->whereIn('a.invno',collect($ci_master_invoices)->pluck('invoice_no')->all());
        })
        ->orderBy('a.expno','asc')
        ->get();

        $data['invoices'] = [];

        if(count($invoices) > 0)
        {
            $ci_master->invoices = collect($invoices)->map(function($q) use ($ci_master_invoices){
                $invoice = collect($ci_master_invoices)->where('invoice_no',$q->invno);
                $q->rim_value = collect($invoice)->count() > 0 ? $invoice->first()->rim_value : $q->rim_value;
                $q->rdt = collect($invoice)->count() > 0 ? $invoice->first()->rdt : $q->rdt;
                $q->ex_fty = collect($invoice)->count() > 0 ? $invoice->first()->ex_fty : $q->ex_fty;
                $q->vsl_sail = collect($invoice)->count() > 0 ? $invoice->first()->vsl_sail : $q->vsl_sail;
                return $q;
            });
        }
        return response()->json($ci_master);
    }

    //4% Form Kha
    public function report_data(int $id)
    {
        $ci_master = OracleCashIncentiveMaster::ci_master($id);

        $invoices = OracleCashIncentiveMaster::invoice_list($ci_master);

        $ci_master->invoices = $invoices;

        $pi_child_list = DB::table('cm_pi_details as pid')
        ->leftJoin('cm_pi_master as pim','pid.pi_id','pim.id')
        ->join('mbmcomm.btb_child_pi as impi','pim.id','impi.cm_pi_master_id')
        ->join('mbmcomm.btb_master as e','impi.btb_master_id','e.id')
        ->leftJoin('mr_supplier as s','e.mr_supplier_id','s.sup_id')
        ->leftJoin('mr_cat_item as i','pid.mr_cat_item_id','i.id')
        ->leftJoin('mr_cat_item_uom as iu','i.id','iu.mr_cat_item_id')
        ->leftJoin('uom','iu.uom_id','uom.id')
        ->where('e.file_id',$ci_master->file_id)
        ->where('impi.status','<>',1)
        // ->whereIn('pim.contract_id',$ci_master->sales_contract_ids)
        ->select('pid.*','e.lc_number',DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),'e.lc_status','e.total_amend_amount',
        'i.item_name','uom.measurement_name as uom','s.sup_id','s.sup_name','e.lc_status','e.lc_currency',
        DB::raw("CASE WHEN e.mr_cat_id = '2,3' THEN 'ACC'
        WHEN e.mr_cat_id = '1' THEN 'FAB' WHEN e.mr_cat_id = '2' THEN 'ACC' WHEN e.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"))
        ->orderBy('e.lc_status','desc')
        ->orderBy('e.id','asc')
        ->get();


        $supplier_ids = collect($pi_child_list)->pluck('sup_id')->unique()->all();

        $supplier_addresses = DB::table('mr_supplier_address as sa')
        ->select('sa.*','c.cnt_name')
        ->leftJoin('mr_country as c','sa.country_id','c.cnt_id')
        ->whereIn('mr_supplier_id',$supplier_ids)
        ->orderBy('id','asc')
        ->get();

        $ci_master->btb_group = collect($pi_child_list)->groupBy('lc_status')->map(function($pim) use ($supplier_addresses){
            $pi_master = (object)[];
            $pi_master = collect($pim)->groupBy('lc_number')->map(function($pic) use ($supplier_addresses){
                $pi_child = (object)[];
                $pi_child_array = [];

                $items = collect($pic)->groupBy('mr_cat_item_mcat_id')->map(function($q,$key){
                    if($key == 1)
                    {
                            return (object)[
                                'name' => 'Fab',
                                'qty'  => collect($q)->sum('pi_qty'),
                                'uom' => 'Y/M'
                            ];
                    }else{
                        return collect($q)->groupBy('item_name')->map(function($u){
                            return (object)[
                                'name' => collect($u)->first()->item_name,
                                'qty'  => collect($u)->sum('pi_qty'),
                                'uom' => collect($u)->first()->uom
                            ];
                        })->values();
                    }
                })->values();

                foreach ($items as $key => $value) {

                    if(collect($pic)->first()->mr_cat_item_mcat_id == 1)
                    {
                        $pi_child_array[] = $value->name.' : '.$value->qty.' '.$value->uom;
                    }else{
                        foreach ($value as $item) {
                            $pi_child_array[] = $item->name.' : '.$item->qty.' '.$item->uom;
                        }
                    }
                    // dd($value);

                }

                $pi_child->items = implode(', ',$pi_child_array);
                $pi_child->item_type = collect($pic)->first()->item;
                $pi_child->supplier_id = collect($pic)->first()->sup_id;
                $pi_child->supplier_name = collect($pic)->first()->sup_name;
                $pi_child->lc_number = collect($pic)->first()->lc_number;
                $pi_child->lc_date = collect($pic)->first()->lc_date;
                $pi_child->lc_value = number_format(collect($pic)->first()->total_amend_amount,2,'.','');
                $address = collect($supplier_addresses)->where('mr_supplier_id',$pi_child->supplier_id);
                $supplier_address = count($address) > 0 ? $address->first()->address : '';
                $pi_child->supplier_address = in_array($supplier_address,['N/A','NA','n/a','tba']) ? '' : $supplier_address;
                return $pi_child;
            })->values();
            return $pi_master;
        });


        $ci_master->local_import_qty = number_format(collect($pi_child_list)->where('lc_status','Local')->sum('pi_qty'),2,'.',',');
        $ci_master->foreign_import_qty = number_format(collect($pi_child_list)->where('lc_status','Foreign')->sum('pi_qty'),2,'.',',');
        $ci_master->local_import_value = number_format(collect($pi_child_list)->where('lc_status','Local')->sum('total_amend_amount'),2,'.',',');
        $ci_master->foreign_import_value = number_format(collect($pi_child_list)->where('lc_status','Foreign')->sum('total_amend_amount'),2,'.',',');

        $ci_master->foreign_import_value = number_format(collect($pi_child_list)->where('lc_status','Foreign')->sum('total_amend_amount'),2,'.',',');

        $ci_master->export_qty = collect($invoices)->sum('qty_pcs');
        $ci_master->total_invoice_value = number_format(collect($invoices)->sum('value'),2,'.',',');
        $ci_master->total_rim_value = number_format(collect($invoices)->sum('ram'),2,'.',',');
        $ci_master->total_fread_value = number_format(collect($invoices)->sum('actual_fread_amo'),2,'.',',');
        $ci_master->total_insurance_value = number_format(collect($invoices)->sum('insurance_charge'),2,'.',',');
        $ci_master->total_net_fob_value = number_format(collect($invoices)->sum('net_fob'),2,'.',',');
        $ci_master->total_incentive_value = number_format(collect($invoices)->sum('incentive_value'),2,'.',',');

        $ci_master->garment_description = rtrim(implode(', ',collect($invoices)->pluck('gdes')->unique()->all()),', ');
        // $ci_master->total_foreign_lc = count($pi_child_list) > 0 ?  collect($pi_child_list)->where('lc_status','Foreign')->count() : 0;
        // $ci_master->total_local_lc = count($pi_child_list) > 0 ?  collect($pi_child_list)->where('lc_status','Local')->count() : 0;
        // dd($ci_master);
        return response()->json($ci_master);
    }

    public function download_excel(Request $request)
    {
        $data = DB::table('mbmcomm.oracle_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->select('cim.*','f.file_no','u.hr_unit_name as unit_name','u.hr_unit_address as unit_address','b.b_shortname')
        ->where('cim.id',$request->id)
        ->first();

        $invoices = OracleCashIncentiveMaster::invoice_list($data);

        $result['invoices'] = $invoices;
        $result['type'] = $request->type;

        $filename = $data->file_no.'-'.($request->type == 1 ? 'destinations' : 'invoices').'.xlsx';
        return Excel::download(new IncentiveExport($result), $filename);
    }

    public function others_report(Request $request)
    {
        $inputs = $request->all();

        $ci_master = OracleCashIncentiveMaster::ci_master((int) $inputs['id']);

        $ci_master->btb_list = DB::table('mbmcomm.btb_master as e')
        ->leftJoin('mr_supplier as s','e.mr_supplier_id','s.sup_id')
        ->where('e.file_id',$ci_master->file_id)
        ->select('e.lc_number',DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),'e.lc_status','e.total_amend_amount',
        's.sup_id','s.sup_name','e.lc_status','e.lc_currency',
        DB::raw("CASE WHEN e.mr_cat_id = '2,3' THEN 'ACC'
        WHEN e.mr_cat_id = '1' THEN 'FAB' WHEN e.mr_cat_id = '2' THEN 'ACC' WHEN e.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"))
        ->orderBy('e.id','asc')
        ->get();

        $ci_master->import_value = number_format(collect($ci_master->btb_list)->sum('total_amend_amount'),2,'.',',');

        $ci_master_invoices = DB::table('mbmcomm.oracle_cash_incentive_child as oc')
        ->leftJoin('mbmcomm.oracle_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
        ->leftJoin('cm_file as f','om.file_id','f.id')
        ->select('oc.*')
        ->where('oc.cash_incentive_master_id',$inputs['id'])
        ->orderBy('oc.id','asc')
        ->get();

        $oracleDB = oracle_db();
        $invoices = $oracleDB->table('EXPORT_CASH_INCENTIVE as a')
        ->select('a.*','a.ram as rim_value','a.invno',DB::raw("CONCAT(SUBSTR(a.fno,3),a.invno) as inv_no"),DB::raw("to_char(a.invdt,'yyyy-mm-dd') AS invdt"),DB::raw("to_char(a.expdt,'yyyy-mm-dd') AS expdt"),
        DB::raw("to_char(a.rdt,'yyyy-mm-dd') AS rdt"),DB::raw("to_char(a.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),DB::raw("to_char(a.ex_fty,'yyyy-mm-dd') AS ex_fty"),
        DB::raw("null as incentive_value"),DB::raw("null as net_fob_value"))
        ->where('a.fno',$ci_master->file_no)
        ->whereIn('a.invno',collect($ci_master_invoices)->pluck('invoice_no')->all())
        ->orderBy('a.expno','asc')
        ->get();


        if(count($invoices) > 0)
        {
            $ci_master->invoices = collect($invoices)->map(function($q) use ($ci_master_invoices){
                $invoice = collect($ci_master_invoices)->where('invoice_no',$q->invno);
                $q->rim_value = collect($invoice)->count() > 0 ? $invoice->first()->rim_value : $q->rim_value;
                $q->rdt = collect($invoice)->count() > 0 ? $invoice->first()->rdt : $q->rdt;
                $q->ex_fty = collect($invoice)->count() > 0 ? $invoice->first()->ex_fty : $q->ex_fty;
                $q->vsl_sail = collect($invoice)->count() > 0 ? $invoice->first()->vsl_sail : $q->vsl_sail;
                $q->rcv_dt = collect($invoice)->count() > 0 ? date('d-M-y',strtotime($invoice->first()->rdt)) : date('d-M-y',strtotime($q->rdt));
                return $q;
            });
            $ci_master->total_invoice_value = number_format(collect($ci_master->invoices)->sum('value'),2,'.',',');
            $ci_master->total_rim_value = number_format(collect($ci_master->invoices)->sum('rim_value'),2,'.',',');
            $ci_master->total_rim_value_in_words = 'U.S. DOLLARS '. convert_number_to_words(number_format(collect($ci_master->invoices)->sum('rim_value'),2,'.',''), 'USD') . ' ONLY';
        }
        $ci_master->report_type = $request->report_type;


        if($request->excel == 'download')
        {

        }else{
            return response()->json($ci_master);
        }
    }
}
