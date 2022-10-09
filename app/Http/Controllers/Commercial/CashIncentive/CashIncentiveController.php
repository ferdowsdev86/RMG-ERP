<?php

namespace App\Http\Controllers\Commercial\CashIncentive;

use Illuminate\Http\Request;
use App\Models\Commercial\CmFile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\CashIncentiveChild;
use App\Models\Commercial\CashIncentiveMaster;

class CashIncentiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function create()
    {
        $data['tracking_code'] = date('Y').'-'.date('mds').rand(11,99);
        return view('commercial.cash-incentive.entry', compact('data'));
    }

    public function invoice_list($file_id,$incentive_type)
    {
        $data['type'] = 'error';
        try {
            $data['invoices'] = [];
            $invoices = DB::table('mbmcomm.cm_dad as d')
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
            ->where([['d.file_id',$file_id],['d.invoice_type',2],['d.particular','LIKE','%RIM%']])
            ->when($incentive_type == 1,function($q){
                $q->where('e.incentive_1',0);
            })
            ->when($incentive_type == 4,function($q){
                $q->where('e.incentive_4',0);
            })
            ->get();
            // dd($invoices);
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
            $ci_master = CashIncentiveMaster::create([
                "code" => $request->code,
                "incentive_type" => $request->incentive_type,
                "file_id" => $request->file_id,
                "unit_id" => $request->unit_id,
                "bs_dt" => $request->bs_dt,
                "rcv_amount_bdt" => $request->rcv_amount_bdt,
                "bcr_dt" => $request->bcr_dt,
                "bgcr_dt" => $request->bgcr_dt,
                "apc_dt" => $request->apc_dt,
                "ac_dt" => $request->ac_dt,
                "res_person" => $request->res_person,
                "total_rim_value" => $request->total_rim_value,
                "total_incentive_value" => $request->total_incentive_value,
                "created_by" => auth()->user()->id
            ]);

            if($ci_master)
            {
                $invoices = [];
                foreach ($request->invoices as $key => $value) {
                    $invoices[] = collect($value)->only(['rim_value'])->merge(['cash_incentive_master_id'=>$ci_master->id,'export_master_id'=>$value['invoice_id']])->all();
                }
                if(count($invoices) > 0)
                {
                    CashIncentiveChild::insert($invoices);
                    if($request->incentive_type == 1)
                    {
                        ExportMaster::whereIn('id',collect($invoices)->pluck('export_master_id')->all())->update(['incentive_1' => 1]);
                    }elseif ($request->incentive_type == 4) {
                        ExportMaster::whereIn('id',collect($invoices)->pluck('export_master_id')->all())->update(['incentive_4' => 1]);
                    }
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
        return view('commercial.cash-incentive.index');
    }
    public function incentive_percentage_list_data(Request $request)
    {
        $query = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name');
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

        return view('commercial.cash-incentive.edit', compact('data'));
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
    public function form_kha(int $id)
    {
        $ci_master = CashIncentiveMaster::ci_master($id);
        $ci_master->rim_value_total = number_format($ci_master->total_rim_value,2,'.',',');
        $ci_master->incentive_value_total = number_format($ci_master->total_incentive_value,2,'.',',');
        $invoices = CashIncentiveMaster::invoice_list($id);
        $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',collect($invoices)->first()->mr_buyer_b_id)->orderBy('id','asc')->first();
        $ci_master->buyer_code = collect($invoices)->first()->b_shortname;
        $ci_master->buyer_name = collect($invoices)->first()->buyer_name;
        $ci_master->buyer_address = $buyer_address ? str_replace('<br>',' ',$buyer_address->address) : '';
        $ci_master->bank_name = collect($invoices)->first()->bank_name;
        $ci_master->bank_short_code = collect($invoices)->first()->bank_short_code;
        $ci_master->bank_address = collect($invoices)->first()->bank_address;

        $sales_contracts = collect($invoices)->groupBy('cm_sales_contract_id')->map(function($lc,$key){
            $sc = (object)[];
            $sc->sc_id = $key;
            $sc->contract_no = collect($lc)->first()->lc_contract_no;
            $sc->contract_date = collect($lc)->first()->lc_contract_date;
            $sc->currency_symbol = collect($lc)->first()->currency_symbol;
            $sc->value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc->sc_id)->sum('contract_value');
            $sc->text = $sc->contract_no.' DATED '.$sc->contract_date.' FOR '.($sc->currency_symbol ? $sc->currency_symbol : '$').number_format($sc->value,2,'.',',');
            return $sc;
        })->filter()->values()->all();
        $ci_master->currency_symbol = collect($sales_contracts)->first()->currency_symbol;
        $ci_master->sales_contracts = count($sales_contracts) > 2 ? rtrim(implode(', ',collect($sales_contracts)->pluck('text')->all()),',') : rtrim(implode(' & ',collect($sales_contracts)->pluck('text')->all()),'&');
        $ci_master->code = $ci_master->file_no.'/'.$ci_master->buyer_code.'/'.$ci_master->bank_short_code;
        $ci_master->invoice_qty = collect($invoices)->sum('total_invoice_qty');
        $ci_master->total_invoice_value = collect($invoices)->sum('total_invoice_value');
        $ci_master->total_rim_value = collect($invoices)->sum('rim_value');
        $ci_master->invoices = $invoices;

        $po_list = DB::table('mbmcomm.export_child_po_info')
                    ->select('id','mr_purchase_order_id','mr_order_entry_order_id','fabric_description')
                    ->whereIn('export_master_id',collect($invoices)->pluck('export_id')->all())
                    ->orderBy('export_master_id','asc')
                    ->get();
        $ci_master->fabric_description = rtrim(implode(', ',collect($po_list)->pluck('fabric_description')->unique()->all()),',');
        $pi_child_list = DB::table('cm_pi_details as pid')
        ->leftJoin('cm_pi_master as pim','pid.pi_id','pim.id')
        ->leftJoin('mbmcomm.btb_child_pi as impi','pim.id','impi.cm_pi_master_id')
        ->leftJoin('mbmcomm.btb_master as e','impi.btb_master_id','e.id')
        ->leftJoin('mr_supplier as s','pid.mr_supplier_sup_id','s.sup_id')
        ->leftJoin('mr_cat_item as i','pid.mr_cat_item_id','i.id')
        ->leftJoin('mr_cat_item_uom as iu','i.id','iu.mr_cat_item_id')
        ->leftJoin('uom','iu.uom_id','uom.id')
        ->whereIn('pid.order_id',collect($po_list)->pluck('mr_order_entry_order_id')->unique()->all())
        ->select('pid.*','e.lc_number',DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),'i.item_name','uom.measurement_short_name as uom','s.sup_name','e.lc_status','e.lc_currency')
        ->orderBy('e.lc_status','desc')
        ->orderBy('pid.id','asc')
        ->get();

        $supplier_ids = collect($pi_child_list)->pluck('mr_supplier_sup_id')->unique()->all();

        $supplier_addresses = DB::table('mr_supplier_address as sa')
        ->select('sa.*','c.cnt_name')
        ->leftJoin('mr_country as c','sa.country_id','c.cnt_id')
        ->whereIn('mr_supplier_id',$supplier_ids)
        ->get();

        $ci_master->btb_group = collect($pi_child_list)->groupBy('lc_status')->map(function($pim) use ($supplier_addresses){
            $pi_master = (object)[];
            $pi_master = collect($pim)->groupBy('lc_number')->map(function($pic) use ($supplier_addresses){
                $pi_child = (object)[];
                $pi_child_array = [];
                foreach ($pic as $key => $value) {
                    $pi_child_array[] = $value->item_name.' : '.$value->pi_qty.' '.$value->uom;
                }
                $pi_child->items = rtrim(implode(', ',$pi_child_array),',');
                $pi_child->supplier_id = collect($pic)->first()->mr_supplier_sup_id;
                $pi_child->supplier_name = collect($pic)->first()->sup_name;
                $pi_child->lc_number = collect($pic)->first()->lc_number;
                $pi_child->lc_date = collect($pic)->first()->lc_date;
                $pi_child->lc_value = number_format(collect($pic)->sum('pi_value'),2,'.',',');
                $address = collect($supplier_addresses)->where('mr_supplier_id',$pi_child->supplier_id);
                $pi_child->supplier_address = count($address) > 0 ? $address->first()->address : '';
                return $pi_child;
            })->values();
            return $pi_master;
        });

        $ci_master->pi_child_list = $pi_child_list;
        $ci_master->pi_value = collect($pi_child_list)->sum('pi_value');
        $ci_master->total_foreign_lc = count($ci_master->btb_group) > 0 ?  collect($ci_master->btb_group['Foreign'])->count() : 0;
        $ci_master->total_local_lc = count($ci_master->btb_group) > 0 ?  collect($ci_master->btb_group['Local'])->count() : 0;
        // dd($ci_master);
        return response()->json($ci_master);
    }

    //4% form Gha
    public function form_gha(int $id)
    {
        $ci_master = CashIncentiveMaster::ci_master($id);

        $invoices = CashIncentiveMaster::invoice_list($id);
        $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',collect($invoices)->first()->mr_buyer_b_id)->orderBy('id','asc')->first();
        $ci_master->buyer_code = collect($invoices)->first()->b_shortname;
        $ci_master->buyer_name = collect($invoices)->first()->buyer_name;
        $ci_master->buyer_address = $buyer_address ? str_replace('<br>',' ',$buyer_address->address) : '';
        $ci_master->bank_name = collect($invoices)->first()->bank_name;
        $ci_master->bank_short_code = collect($invoices)->first()->bank_short_code;
        $ci_master->bank_address = collect($invoices)->first()->bank_address;

        $sales_contracts = collect($invoices)->groupBy('cm_sales_contract_id')->map(function($lc,$key){
            $sc = (object)[];
            $sc->sc_id = $key;
            $sc->contract_no = collect($lc)->first()->lc_contract_no;
            $sc->contract_date = collect($lc)->first()->lc_contract_date;
            $sc->currency_symbol = collect($lc)->first()->currency_symbol;
            $sc->value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc->sc_id)->sum('contract_value');
            $sc->text = $sc->contract_no.' DATED '.$sc->contract_date.' FOR '.($sc->currency_symbol ? $sc->currency_symbol : '$').number_format($sc->value,2,'.',',');
            return $sc;
        })->filter()->values()->all();
        $ci_master->currency_symbol = collect($sales_contracts)->first()->currency_symbol;
        $ci_master->sales_contracts = count($sales_contracts) > 2 ? rtrim(implode(', ',collect($sales_contracts)->pluck('text')->all()),',') : rtrim(implode(' & ',collect($sales_contracts)->pluck('text')->all()),'&');
        $ci_master->code = $ci_master->file_no.'/'.$ci_master->buyer_code.'/'.$ci_master->bank_short_code;
        $ci_master->invoice_qty = collect($invoices)->sum('total_invoice_qty');
        $ci_master->total_invoice_value = collect($invoices)->sum('total_invoice_value');
        $ci_master->total_rim_value = collect($invoices)->sum('rim_value');
        $ci_master->invoices = $invoices;

        $po_list = DB::table('mbmcomm.export_child_po_info')
                    ->select('id','mr_purchase_order_id','mr_order_entry_order_id','fabric_description')
                    ->whereIn('export_master_id',collect($invoices)->pluck('export_id')->all())
                    ->orderBy('export_master_id','asc')
                    ->get();
        $ci_master->fabric_description = rtrim(implode(', ',collect($po_list)->pluck('fabric_description')->unique()->all()),',');
        $pi_child_list = DB::table('cm_pi_details as pid')
        ->leftJoin('cm_pi_master as pim','pid.pi_id','pim.id')
        ->leftJoin('mbmcomm.btb_child_pi as impi','pim.id','impi.cm_pi_master_id')
        ->leftJoin('mbmcomm.btb_master as e','impi.btb_master_id','e.id')
        ->leftJoin('mr_supplier as s','pid.mr_supplier_sup_id','s.sup_id')
        ->leftJoin('mr_cat_item as i','pid.mr_cat_item_id','i.id')
        ->leftJoin('mr_cat_item_uom as iu','i.id','iu.mr_cat_item_id')
        ->leftJoin('uom','iu.uom_id','uom.id')
        ->whereIn('pid.order_id',collect($po_list)->pluck('mr_order_entry_order_id')->unique()->all())
        ->select('pid.*','i.item_name','uom.measurement_short_name as uom','s.sup_name','e.lc_status')
        ->orderBy('e.lc_status','desc')
        ->orderBy('pid.id','asc')
        ->get();

        $supplier_ids = collect($pi_child_list)->pluck('mr_supplier_sup_id')->unique()->all();

        $supplier_addresses = DB::table('mr_supplier_address as sa')
        ->select('sa.*','c.cnt_name')
        ->leftJoin('mr_country as c','sa.country_id','c.cnt_id')
        ->whereIn('mr_supplier_id',$supplier_ids)
        ->get();

        $ci_master->pi_group = collect($pi_child_list)->groupBy('lc_status')->map(function($pim) use ($supplier_addresses){
            $pi_master = (object)[];
            $pi_master = collect($pim)->groupBy('pi_id')->map(function($pic) use ($supplier_addresses){
                $pi_child = (object)[];
                $pi_child_array = [];
                foreach ($pic as $key => $value) {
                    $pi_child_array[] = $value->item_name.' : '.$value->pi_qty.' '.$value->uom;
                }
                $pi_child->items = $pi_child_array;
                $pi_child->supplier_id = collect($pic)->first()->mr_supplier_sup_id;
                $pi_child->supplier_name = collect($pic)->first()->sup_name;
                $address = collect($supplier_addresses)->where('mr_supplier_id',$pi_child->supplier_id);
                $pi_child->supplier_address = count($address) > 0 ? $address->first()->address : '';
                return $pi_child;
            })->values();
            return $pi_master;
        });
        // dd($ci_master->pi_group);
        $ci_master->pi_child_list = $pi_child_list;
        $ci_master->pi_value = collect($pi_child_list)->sum('pi_value');
        $ci_master->total_foreign_lc = count($ci_master->pi_group) > 0 ?  collect($ci_master->pi_group['Foreign'])->count() : 0;
        $ci_master->total_local_lc = count($ci_master->pi_group) > 0 ?  collect($ci_master->pi_group['Local'])->count() : 0;
        
        return response()->json($ci_master);
    }

    //4% Gha1
    public function form_gha1(int $id)
    {
        $ci_master = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_name as unit_name','u.hr_unit_address as unit_address')
        ->where('cim.id',$id)
        ->first();
        $ci_master->total_rim_value = number_format($ci_master->total_rim_value,2,'.',',');
        return response()->json($ci_master);
    }

    
    //1% Form Kha
    public function form_one_percent_kha(int $id)
    {
        $ci_master = CashIncentiveMaster::ci_master($id);
        $ci_master->rim_value_total = number_format($ci_master->total_rim_value,2,'.',',');
        $ci_master->incentive_value_total = number_format($ci_master->total_incentive_value,2,'.',',');
        $invoices = CashIncentiveMaster::invoice_list($id);
        $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',collect($invoices)->first()->mr_buyer_b_id)->orderBy('id','asc')->first();
        $ci_master->buyer_code = collect($invoices)->first()->b_shortname;
        $ci_master->buyer_name = collect($invoices)->first()->buyer_name;
        $ci_master->buyer_address = $buyer_address ? str_replace('<br>',' ',$buyer_address->address) : '';
        $ci_master->bank_name = collect($invoices)->first()->bank_name;
        $ci_master->bank_short_code = collect($invoices)->first()->bank_short_code;
        $ci_master->bank_address = collect($invoices)->first()->bank_address;

        $sales_contracts = collect($invoices)->groupBy('cm_sales_contract_id')->map(function($lc,$key){
            $sc = (object)[];
            $sc->sc_id = $key;
            $sc->contract_no = collect($lc)->first()->lc_contract_no;
            $sc->contract_date = collect($lc)->first()->lc_contract_date;
            $sc->currency_symbol = collect($lc)->first()->currency_symbol;
            $sc->value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc->sc_id)->sum('contract_value');
            $sc->text = $sc->contract_no.' DATED '.$sc->contract_date.' FOR '.($sc->currency_symbol ? $sc->currency_symbol : '$').number_format($sc->value,2,'.',',');
            return $sc;
        })->filter()->values()->all();
        $ci_master->currency_symbol = collect($sales_contracts)->first()->currency_symbol;
        $ci_master->sales_contracts = count($sales_contracts) > 2 ? rtrim(implode(', ',collect($sales_contracts)->pluck('text')->all()),',') : rtrim(implode(' & ',collect($sales_contracts)->pluck('text')->all()),'&');
        $ci_master->code = $ci_master->file_no.'/'.$ci_master->buyer_code.'/'.$ci_master->bank_short_code;
        $ci_master->invoice_qty = collect($invoices)->sum('total_invoice_qty');
        $ci_master->total_invoice_value = collect($invoices)->sum('total_invoice_value');
        $ci_master->total_rim_value = collect($invoices)->sum('rim_value');
        $ci_master->invoices = $invoices;

        $po_list = DB::table('mbmcomm.export_child_po_info')
                    ->select('id','mr_purchase_order_id','mr_order_entry_order_id','fabric_description')
                    ->whereIn('export_master_id',collect($invoices)->pluck('export_id')->all())
                    ->orderBy('export_master_id','asc')
                    ->get();
        $ci_master->fabric_description = rtrim(implode(', ',collect($po_list)->pluck('fabric_description')->unique()->all()),',');
        $pi_child_list = DB::table('cm_pi_details as pid')
        ->leftJoin('cm_pi_master as pim','pid.pi_id','pim.id')
        ->leftJoin('mbmcomm.btb_child_pi as impi','pim.id','impi.cm_pi_master_id')
        ->leftJoin('mbmcomm.btb_master as e','impi.btb_master_id','e.id')
        ->leftJoin('mr_supplier as s','pid.mr_supplier_sup_id','s.sup_id')
        ->leftJoin('mr_cat_item as i','pid.mr_cat_item_id','i.id')
        ->leftJoin('mr_cat_item_uom as iu','i.id','iu.mr_cat_item_id')
        ->leftJoin('uom','iu.uom_id','uom.id')
        ->whereIn('pid.order_id',collect($po_list)->pluck('mr_order_entry_order_id')->unique()->all())
        ->select('pid.*','e.lc_number',DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),'i.item_name','uom.measurement_short_name as uom','s.sup_name','e.lc_status','e.lc_currency')
        ->orderBy('e.lc_status','desc')
        ->orderBy('pid.id','asc')
        ->get();

        $supplier_ids = collect($pi_child_list)->pluck('mr_supplier_sup_id')->unique()->all();

        $supplier_addresses = DB::table('mr_supplier_address as sa')
        ->select('sa.*','c.cnt_name')
        ->leftJoin('mr_country as c','sa.country_id','c.cnt_id')
        ->whereIn('mr_supplier_id',$supplier_ids)
        ->get();

        $ci_master->btb_group = collect($pi_child_list)->groupBy('lc_status')->map(function($pim) use ($supplier_addresses){
            $pi_master = (object)[];
            $pi_master = collect($pim)->groupBy('lc_number')->map(function($pic) use ($supplier_addresses){
                $pi_child = (object)[];
                $pi_child_array = [];
                foreach ($pic as $key => $value) {
                    $pi_child_array[] = $value->item_name.' : '.$value->pi_qty.' '.$value->uom;
                }
                $pi_child->items = rtrim(implode(', ',$pi_child_array),',');
                $pi_child->supplier_id = collect($pic)->first()->mr_supplier_sup_id;
                $pi_child->supplier_name = collect($pic)->first()->sup_name;
                $pi_child->lc_number = collect($pic)->first()->lc_number;
                $pi_child->lc_date = collect($pic)->first()->lc_date;
                $pi_child->lc_value = number_format(collect($pic)->sum('pi_value'),2,'.',',');
                $address = collect($supplier_addresses)->where('mr_supplier_id',$pi_child->supplier_id);
                $pi_child->supplier_address = count($address) > 0 ? $address->first()->address : '';
                return $pi_child;
            })->values();
            return $pi_master;
        });

        $ci_master->pi_child_list = $pi_child_list;
        $ci_master->pi_value = collect($pi_child_list)->sum('pi_value');
        $ci_master->total_foreign_lc = count($ci_master->btb_group) > 0 ?  collect($ci_master->btb_group['Foreign'])->count() : 0;
        $ci_master->total_local_lc = count($ci_master->btb_group) > 0 ?  collect($ci_master->btb_group['Local'])->count() : 0;
        // dd($ci_master);
        return response()->json($ci_master);
    }
}
