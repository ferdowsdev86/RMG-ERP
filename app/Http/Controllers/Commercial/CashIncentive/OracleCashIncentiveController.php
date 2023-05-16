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
        // $oracleDB = oracle_db();
        // // $invoices = $oracleDB->table('INSENTIVE_MASTER')->take(5)->get();
        // $invoices = $oracleDB->table('EXPORT_CASH_INCENTIVE')->where('fno','CB472')->get();
        // dd($invoices);
        $data['tracking_code'] = date('Y').'-'.date('mds').rand(11,99);
        return view('commercial.cash-incentive.oracle-entry', compact('data'));
    }

    public function invoice_list($file_id,$incentive_type)
    {
        $data['type'] = 'error';
        try {
            $data['invoices'] = [];
            $invoice_list = DB::table('mbmcomm.oracle_cash_incentive_child as oc')
            ->leftJoin('oracle_cash_incentive as om','oc.cash_incentive_master_id','om.id')
            ->leftJoin('cm_file as f','om.file_id','f.id')
            ->select('oc.*')
            ->where('om.file_id',$file_id)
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
            ->orderBy('a.rdt','asc')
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
                "total_rim_value" => $request->total_rim_value,
                "total_rim_value" => $request->total_rim_value,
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
                    $invoices[] = collect($value)->only(['rim_value'])->merge(['cash_incentive_master_id'=>$ci_master->id,'invoice_no'=>$value['invno']])->all();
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
        $ci_master = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name',DB::raw('DATE_FORMAT(cim.created_at,"%d-%m-%Y") as create_date'))
        ->where('cim.id',$id)
        ->first();

        $invoices = DB::table('mbmcomm.cm_cash_incentive_child as cic')
        ->select('cic.id','cic.export_master_id as invoice_id','e.invoice_no','e.total_invoice_value as invoice_value','cic.rim_value','b.b_name as buyer_name',
        's.lc_open_bank_id as bank_id','bn.short_code as bank_name','c.cnt_name','p.port_name','p.incentive_status','s.lc_contract_no','e.bank_bill_no',
        DB::raw('DATE_FORMAT(e.invoice_date,"%d-%m-%Y") as invoice_date'),
        DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'),
        DB::raw('DATE_FORMAT(cic.realise_date,"%d-%m-%Y") as realise_date'),
        DB::raw('DATE_FORMAT(e.ex_factory_date,"%d-%m-%Y") as ex_factory_date'),
        DB::raw("(SELECT DATEDIFF(NOW(),bac.rdt) FROM mbmcomm.cm_bank_advice_child AS bac WHERE bac.file_id=s.file_no_id ORDER BY bac.id ASC LIMIT 1) AS tenor_days")
        )
        ->leftJoin('mbmcomm.export_master as e','cic.export_master_id','e.id')
        ->leftJoin('cm_sales_contract as s','e.cm_sales_contract_id','s.id')
        ->leftJoin('mr_buyer as b','s.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank as bn','s.lc_open_bank_id','bn.id')
        ->leftJoin('mr_country as c','e.country_id','c.cnt_id')
        ->leftJoin('mr_port as p','e.mr_port_id','p.id')
        ->where('cic.cash_incentive_master_id',$id)
        ->get();

        $file_invoices = DB::table('mbmcomm.cm_dad as d')
        ->select('d.invoice_id','e.invoice_no','e.total_invoice_value as invoice_value','d.amount as rim_value','b.b_name as buyer_name',
        's.lc_open_bank_id as bank_id','bn.short_code as bank_name','c.cnt_name','p.port_name','p.incentive_status','s.lc_contract_no','e.bank_bill_no',
        DB::raw('DATE_FORMAT(e.invoice_date,"%d-%m-%Y") as invoice_date'),
        DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'),
        DB::raw('DATE_FORMAT(d.transaction_date,"%d-%m-%Y") as realise_date'),
        DB::raw('DATE_FORMAT(e.ex_factory_date,"%d-%m-%Y") as ex_factory_date'),
        DB::raw("(SELECT DATEDIFF(NOW(),bac.rdt) FROM mbmcomm.cm_bank_advice_child AS bac WHERE bac.file_id=d.file_id ORDER BY bac.id ASC LIMIT 1) AS tenor_days")
        )
        ->leftJoin('mbmcomm.export_master as e','d.invoice_id','e.id')
        ->leftJoin('cm_sales_contract as s','e.cm_sales_contract_id','s.id')
        ->leftJoin('mr_buyer as b','s.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank as bn','s.lc_open_bank_id','bn.id')
        ->leftJoin('mr_country as c','e.country_id','c.cnt_id')
        ->leftJoin('mr_port as p','e.mr_port_id','p.id')
        ->where([['d.file_id',$ci_master->file_id],['d.invoice_type',2],['d.particular','LIKE','%RIM%']])
        ->when($ci_master->incentive_type == 1,function($q){
            $q->where('e.incentive_1',0);
        })
        ->when($ci_master->incentive_type == 4,function($q){
            $q->where('e.incentive_4',0);
        })
        ->whereNotIn('d.invoice_id',collect($invoices)->pluck('invoice_id')->all())
        ->get();
        $data['incentive_master'] = $ci_master;
        $data['invoices'] = collect($invoices)->merge($file_invoices)->sortBy('invoice_id')->values();
        $data['invoice_id'] = collect($invoices)->pluck('invoice_id')->all();

        return view('commercial.cash-incentive.oracle-edit', compact('data'));
    }

    public function update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            // dd($request->all());
            $ci_master = CashIncentiveMaster::findOrFail($request->id)->update([
                "bs_dt" => $request->bs_dt,
                "rcv_amount_bdt" => $request->rcv_amount_bdt,
                "bcr_dt" => $request->bcr_dt,
                "bgcr_dt" => $request->bgcr_dt,
                "apc_dt" => $request->apc_dt,
                "ac_dt" => $request->ac_dt,
                "res_person" => $request->res_person,
                "total_rim_value" => $request->total_rim_value,
                "total_incentive_value" => $request->total_incentive_value,
                "updated_by" => auth()->user()->id
            ]);

            if($ci_master)
            {
                $invoices = [];
                $old_child = CashIncentiveChild::where('cash_incentive_master_id',$request->id)->get();
                $old_details = collect($old_child)->pluck('id')->all();
                $new_details    = collect($request->invoices)->pluck('id')->all();
                $remove_details = array_diff($old_details,$new_details);

                foreach ($request->invoices as $key => $value) {
                    if(isset($value['id']) && !empty($value['id']))
                    {
                        CashIncentiveChild::findOrFail($value['id'])->update([
                            'rim_value' => $value['rim_value'],
                        ]);
                    }else{
                        CashIncentiveChild::create(collect($value)->only(['rim_value'])->merge(['cash_incentive_master_id'=>$ci_master->id,'export_master_id'=>$value['invoice_id']])->all());
                        if($request->incentive_type == 1)
                        {
                            ExportMaster::where('id',$value['invoice_id'])->update(['incentive_1' => 1]);
                        }elseif ($request->incentive_type == 4) {
                            ExportMaster::where('id',$value['invoice_id'])->update(['incentive_4' => 1]);
                        }
                    }

                }
                if(count($remove_details) > 0)
                {
                    $update_export_masters = collect($old_child)->whereIn('id',$remove_details)->pluck('export_master_id')->all();
                    CashIncentiveChild::whereIn('id',$remove_details)->delete();
                    if($request->incentive_type == 1)
                    {
                        ExportMaster::whereIn('id',$update_export_masters)->update(['incentive_1' => 0]);
                    }elseif ($request->incentive_type == 4) {
                        ExportMaster::whereIn('id',$update_export_masters)->update(['incentive_4' => 0]);
                    }
                }

                $data['type'] = 'success';
                $data['message'] = 'File Cash Icentive Data Updated Successfully';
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
        $ci_master = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name',DB::raw('DATE_FORMAT(cim.created_at,"%d-%m-%Y") as create_date'))
        ->where('cim.id',$id)
        ->first();

        $ci_master->invoices = DB::table('mbmcomm.cm_cash_incentive_child as cic')
        ->select('e.invoice_no','cic.rim_value','b.b_name as buyer_name','bn.short_code as bank_name','c.cnt_name','p.port_name',
        DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'),'s.lc_contract_no')
        ->leftJoin('mbmcomm.export_master as e','cic.export_master_id','e.id')
        ->leftJoin('cm_sales_contract as s','e.cm_sales_contract_id','s.id')
        ->leftJoin('mr_buyer as b','s.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank as bn','s.lc_open_bank_id','bn.id')
        ->leftJoin('mr_country as c','e.country_id','c.cnt_id')
        ->leftJoin('mr_port as p','e.mr_port_id','p.id')
        ->where('cic.cash_incentive_master_id',$id)
        ->get();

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
        ->whereIn('pim.contract_id',$ci_master->sales_contract_ids)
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
}
