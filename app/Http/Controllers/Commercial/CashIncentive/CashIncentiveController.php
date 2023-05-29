<?php

namespace App\Http\Controllers\Commercial\CashIncentive;

use App\User;
use DateTime,Excel,Str;
use Illuminate\Http\Request;
use App\Models\Commercial\CmFile;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\Commercial\ExportMaster;
use App\Exports\Commercial\IncentiveExport;
use App\Models\Commercial\CashIncentiveChild;
use App\Models\Commercial\CashIncentiveMaster;

class CashIncentiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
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
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name','b.b_shortname');
        return $this->commService->sortPaginate($query, $request);
    }

    public function create()
    {
        $data['tracking_code'] = date('ymdhms').rand(11,99);
        $data['users'] = User::whereIn('id',[215,216])->get();
        return view('commercial.cash-incentive.entry', compact('data'));
    }

    public function invoice_list($file_no,$incentive_type)
    {
        $data['type'] = 'error';
        try {
            $data['invoices'] = [];
            $data['tenor_days'] = 0;
            $already_submitted_invoice_list = CashIncentiveMaster::already_submitted_invoice_list($file_no,$incentive_type);

            $oracle_invoice_list = CashIncentiveMaster::oracle_invoice_list($file_no,$incentive_type,$already_submitted_invoice_list);
            $erp_invoice_list = CashIncentiveMaster::erp_invoice_list($file_no,$incentive_type,$already_submitted_invoice_list);

            $invoices = collect($oracle_invoice_list)->merge($erp_invoice_list)->sortBy('exp_number')->map(function($q){
                $from_date = new DateTime($q->rdt);
                $to_date = new DateTime(date('Y-m-d'));
                $q->tenor_days = $from_date->diff($to_date)->days;
                return $q;
            });

            if(!$invoices->isEmpty())
            {
                $first_invoice = collect($invoices)->sortBy('rdt')->first();
                $from_date     = new DateTime($first_invoice->rdt);
                $to_date       = new DateTime(date('Y-m-d'));
                $data['tenor_days'] = $from_date->diff($to_date)->days;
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
            $code = date('Y').'-ERP'.(CashIncentiveMaster::count()+1);
            if(DB::table('mbmcomm.cm_cash_incentive_master')->where('code',$code)->exists())
            {
                $code = date('Y').'-ERP'.(CashIncentiveMaster::count()+2);
            }

            $buyers = ['LVI'=>'LEVIS',
            'HNM' => 'H&M',
            'GST' => 'G-STAR',
            'TEN' => 'TOPTEN',
            'SMR' => 'SANMAR',
            'JGO' => 'JAAGO',
            'NXT' => 'Next'];
            $buyer_code = isset($buyers[$request->invoices[0]['byr']]) ? $buyers[$request->invoices[0]['byr']] : $request->invoices[0]['byr'];
            $buyer_id = DB::table('mr_buyer')->where('b_shortname',$buyer_code)->value('b_id');

            $buyer_bank_id = $buyer_bank_branch_id = $lean_bank_id = $lean_bank_branch_id = '';
            $sc_data = isset($request->sc_lc_list[0]) ? DB::table('cm_sales_contract')->where('lc_contract_no',$request->sc_lc_list[0]['sc_lc_no'])->first() : '';
            if($sc_data)
            {
                $buyer_bank_id = $sc_data->btb_bank_id;
                $buyer_bank_branch_id = $sc_data->buyer_bank_branch_id;
                $lean_bank_id = $sc_data->lc_open_bank_id;
                $lean_bank_branch_id = $sc_data->lc_bank_branch_id;
            }

            if(empty($buyer_bank_id))
            {
                $elc_data = isset($request->sc_lc_list[0]) ? DB::table('mbmcomm.elc')->where('elc_no',$request->sc_lc_list[0]['sc_lc_no'])->first() : '';
                $buyer_bank_id = $elc_data->buyer_bank_id;
                $buyer_bank_branch_id = $elc_data->buyer_bank_branch_id;
                $lean_bank_id = $elc_data->lean_bank_id;
                $lean_bank_branch_id =  $elc_data->lean_bank_branch_id;
            }

            $ci_master = CashIncentiveMaster::create(collect($request->all())
            ->except(['file_id','file_no','unit_name','invoices','sc_lc_list','certificate'])
            ->merge([
                "code" => $code,
                "file_id" => DB::table('cm_file')->where('file_no',$request->file_no)->value('id'),
                "buyer_id" => $buyer_id,
                "buyer_bank_id" => $buyer_bank_id,
                "buyer_bank_branch_id" => $buyer_bank_branch_id,
                "lean_bank_id" => $lean_bank_id,
                "lean_bank_branch_id" => $lean_bank_branch_id,
                "sc_lc_info" => json_encode($request->sc_lc_list),
                "exp_certificate" => json_encode($request->certificate),
                "created_by" => auth()->user()->id
            ])->all());

            if($ci_master)
            {
                $invoices = [];
                foreach ($request->invoices as $key => $value) {
                    $invoices[] = collect($value)->except(['inv_no','tenor_days','export_number'])->merge(['cash_incentive_master_id'=>$ci_master->id,'created_at'=>date('Y-m-d H:i:s')])->all();
                }
                if(count($invoices) > 0)
                {
                    CashIncentiveChild::insert($invoices);
                }

                $data['type'] = 'success';
                $data['message'] = 'Data Has Been Saved Successfully';
            }else{
                $data['message'] = 'Failed To Save Data!';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function edit(int $id)
    {
        $ci_master = CashIncentiveMaster::ci_master($id);
        $ci_master_invoices = DB::table('mbmcomm.cm_cash_incentive_child as oc')
        ->join('mbmcomm.cm_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
        ->join('cm_file as f','om.file_id','f.id')
        ->leftJoin('hr_unit as c', 'om.unit_id', 'c.hr_unit_id')
        ->select('oc.*', DB::raw("CASE WHEN oc.invoice_source = '2' THEN CONCAT(SUBSTR(f.file_no,3),oc.invoice_no) ELSE REPLACE(oc.invoice_no,'-','_') END as inv_no"),
        DB::raw("CONCAT(CONCAT(SUBSTR(oc.exp_no,1,4),'-',SUBSTR(oc.exp_no,5,6)),'-',SUBSTR(oc.exp_no,11)) as export_number"),
        // DB::raw("SUBSTR(oc.exp_no,5,6) as exp_number")
        )
        ->where('oc.cash_incentive_master_id',$id)
        ->orderBy('oc.exp_number','asc')
        ->get();

        $already_submitted_invoice_list = CashIncentiveMaster::already_submitted_invoice_list($ci_master->file_no,$ci_master->incentive_type);
        $oracle_invoice_list = CashIncentiveMaster::oracle_invoice_list($ci_master->file_no,$ci_master->incentive_type,$already_submitted_invoice_list);
        $erp_invoice_list = CashIncentiveMaster::erp_invoice_list($ci_master->file_no,$ci_master->incentive_type,$already_submitted_invoice_list);
        $invoices = collect($ci_master_invoices)->merge($oracle_invoice_list);
        $data['invoices'] = collect($invoices)->merge($erp_invoice_list)->sortBy('exp_number')->map(function($q){
            $from_date = new DateTime($q->rdt);
            $to_date = new DateTime(date('Y-m-d'));
            $q->tenor_days = $from_date->diff($to_date)->days;
            return $q;
        })->values();

        $first_invoice = collect($invoices)->sortBy('rdt')->first();
        $from_date     = new DateTime($first_invoice->rdt);
        $to_date       = new DateTime(date('Y-m-d'));
        $data['tenor_days'] = $from_date->diff($to_date)->days;

        $data['incentive_master'] = $ci_master;

        $data['invoice_no'] = collect($ci_master_invoices)->pluck('inv_no')->all();
        $data['users'] = User::whereIn('id',[215,216])->get();
        return view('commercial.cash-incentive.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $inputs = $request->all();

            $buyer_bank_id = $buyer_bank_branch_id = $lean_bank_id = $lean_bank_branch_id = '';
            $sc_data = isset($inputs['sc_lc_list'][0]) ? DB::table('cm_sales_contract')->where('lc_contract_no',$inputs['sc_lc_list'][0]['sc_lc_no'])->first() : '';
            if($sc_data)
            {
                $buyer_bank_id = $sc_data->btb_bank_id;
                $buyer_bank_branch_id = $sc_data->buyer_bank_branch_id;
                $lean_bank_id = $sc_data->lc_open_bank_id;
                $lean_bank_branch_id = $sc_data->lc_bank_branch_id;
            }

            if(empty($buyer_bank_id))
            {
                $elc_data = isset($inputs['sc_lc_list'][0]) ? DB::table('mbmcomm.elc')->where('elc_no',$inputs['sc_lc_list'][0]['sc_lc_no'])->first() : '';
                $buyer_bank_id = $elc_data->buyer_bank_id;
                $buyer_bank_branch_id = $elc_data->buyer_bank_branch_id;
                $lean_bank_id = $elc_data->lean_bank_id;
                $lean_bank_branch_id =  $elc_data->lean_bank_branch_id;
            }

            $ci_master = CashIncentiveMaster::findOrFail($inputs['id'])->update(collect($request->all())
            ->except(['file_id','file_no','unit_name','invoices','sc_lc_list','certificate','id','incentive_type','unit_id','code'])
            ->merge([
                "buyer_bank_id" => $buyer_bank_id,
                "buyer_bank_branch_id" => $buyer_bank_branch_id,
                "lean_bank_id" => $lean_bank_id,
                "lean_bank_branch_id" => $lean_bank_branch_id,
                "sc_lc_info" => json_encode($inputs['sc_lc_list']),
                "exp_certificate" => json_encode($inputs['certificate']),
                "updated_by" => auth()->user()->id
            ])->all());

            if($ci_master)
            {
                $old_child = CashIncentiveChild::where('cash_incentive_master_id',$inputs['id'])->get();
                $old_details = collect($old_child)->pluck('invoice_no')->all();
                $new_details    = collect($inputs['invoices'])->pluck('invoice_no')->all();
                $remove_details = array_diff($old_details,$new_details);

                foreach ($inputs['invoices'] as $key => $value) {
                    CashIncentiveChild::updateOrCreate(
                        ['cash_incentive_master_id'=>$inputs['id'],'invoice_no'=>$value['invoice_no']],
                        collect($value)->except(['inv_no','tenor_days','export_number'])->merge(['cash_incentive_master_id'=>$inputs['id']])->all());
                }
                if(count($remove_details) > 0)
                {
                    CashIncentiveChild::where('cash_incentive_master_id',$inputs['id'],)->whereIn('invoice_no',$remove_details)->delete();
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


    public function report_data(int $id)
    {

        $ci_master = CashIncentiveMaster::ci_master($id);

        $invoices = CashIncentiveMaster::invoice_list($id);

        $ci_master->invoices = $invoices;

        $pi_child_list = CashIncentiveMaster::btb_data($ci_master->file_id);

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
                        $pi_child_array[] = $value->name.' : '.$value->qty.' '.($value->uom ?? 'Pcs');
                    }else{
                        if(isset($value->name))
                        {
                            $pi_child_array[] = $value->name.' : '.$value->qty.' '.$value->uom;
                        }else{
                            foreach ($value as $item) {
                                $pi_child_array[] = $item->name.' : '.$item->qty.' '.($item->uom ?? 'Pcs');
                            }
                        }

                    }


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
                $pi_child->supplier_address = in_array($supplier_address,['N/A','NA','n/a','tba','N','NA']) ? '' : $supplier_address;
                return $pi_child;
            })->values();
            return $pi_master;
        });

        $ci_master->local_import_qty = number_format(collect($pi_child_list)->where('lc_status','Local')->sum('pi_qty'),2,'.',',');
        $ci_master->foreign_import_qty = number_format(collect($pi_child_list)->where('lc_status','Foreign')->sum('pi_qty'),2,'.',',');
        $ci_master->local_import_value = number_format(collect($pi_child_list)->where('lc_status','Local')->sum('total_amend_amount'),2,'.',',');
        $ci_master->foreign_import_value = number_format(collect($pi_child_list)->where('lc_status','Foreign')->sum('total_amend_amount'),2,'.',',');
        $ci_master->foreign_import_value = number_format(collect($pi_child_list)->where('lc_status','Foreign')->sum('total_amend_amount'),2,'.',',');

        $ci_master->export_qty = collect($invoices)->sum('invoice_qty');
        $ci_master->total_invoice_value = number_format(collect($invoices)->sum('invoice_value'),2,'.',',');
        $ci_master->total_rim_value = number_format(collect($invoices)->sum('rim_value'),2,'.',',');
        $ci_master->total_fread_value = number_format(collect($invoices)->sum('fread_amount'),2,'.',',');
        $ci_master->total_insurance_value = number_format(collect($invoices)->sum('insurance_amount'),2,'.',',');
        $ci_master->total_net_fob_value = number_format(collect($invoices)->sum('net_fob_value'),2,'.',',');
        $ci_master->total_incentive_value = number_format(collect($invoices)->sum('incentive_value'),2,'.',',');
        $ci_master->garment_description = rtrim(implode(', ',collect($invoices)->pluck('goods_description')->unique()->all()),', ');

        // dd($ci_master);
        return response()->json($ci_master);
    }

    public function download_excel(Request $request)
    {
        $ci_master = CashIncentiveMaster::ci_master($request->id);

        $invoices = CashIncentiveMaster::invoice_list($request->id);

        $result['invoices'] = $invoices;
        $result['type'] = $request->type;

        $type = 1;

        $filename = $ci_master->file_no.'_'.$ci_master->code.'_'.($request->type == 1 ? 'destinations' : 'invoices').'.xlsx';
        return Excel::download(new IncentiveExport($result,$type), $filename);
    }

    public function others_report(Request $request)
    {
        $inputs = $request->all();

        $ci_master = CashIncentiveMaster::ci_master((int) $inputs['id']);

        $ci_master->btb_list = DB::table('mbmcomm.btb_master as e')
        ->leftJoin('mr_supplier as s','e.mr_supplier_id','s.sup_id')
        ->where('e.file_id',$ci_master->file_id)
        ->select('e.lc_number',DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),DB::raw('DATE_FORMAT(e.lc_date,"%m/%d/%Y") as lcdate'),'e.lc_status','e.total_amend_amount',
        's.sup_id','s.sup_name','e.lc_status','e.lc_currency',
        DB::raw("CASE WHEN e.mr_cat_id = '2,3' THEN 'ACC'
        WHEN e.mr_cat_id = '1' THEN 'FAB' WHEN e.mr_cat_id = '2' THEN 'ACC' WHEN e.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"))
        ->orderBy('s.sup_name','asc')
        ->get();

        $ci_master->import_value = number_format(collect($ci_master->btb_list)->sum('total_amend_amount'),2,'.',',');
        $ci_master->invoices = CashIncentiveMaster::invoice_list((int) $inputs['id']);
        $ci_master->total_invoice_value = number_format(collect($ci_master->invoices)->sum('invoice_value'),2,'.',',');
        $ci_master->total_rim_value = number_format(collect($ci_master->invoices)->sum('rim_value'),2,'.',',');
        $ci_master->total_incentive_value = number_format(collect($ci_master->invoices)->sum('incentive_value'),2,'.',',');
        $ci_master->total_rim_value_in_words = 'U.S. DOLLARS '. Str::upper(convert_number_to_words(number_format(collect($ci_master->invoices)->sum('rim_value'),2,'.',''), 'USD')) . ' ONLY.';

        // dd($ci_master->total_rim_value,$ci_master->total_rim_value_in_words);
        if($request->excel == 'download')
        {
            $ci_master->report_type = $inputs['report_type'];
            if($ci_master->report_type == 'BTB')
            {
                $name = 'BTB_CERTIFICATE';
            }elseif ($ci_master->report_type == 'PRC') {
                $name = 'PRC_CERTIFICATE';
            }elseif ($ci_master->report_type == 'MATERIAL') {
                $name = 'MATERIAL_LIST';
            }
            $type = 2;
            $filename = $ci_master->file_no.'_'.$ci_master->code.'_'.$name.'.xlsx';
            $result['data'] = $ci_master;
            return Excel::download(new IncentiveExport($result,$type), $filename);
        }else{
            return response()->json($ci_master);
        }
    }
}
