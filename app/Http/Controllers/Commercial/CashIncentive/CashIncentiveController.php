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

    public function form_gha(int $id)
    {
        $ci_master = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_name as unit_name','u.hr_unit_address as unit_address')
        ->where('cim.id',$id)
        ->first();

        $invoices = DB::table('mbmcomm.cm_cash_incentive_child as cic')
        ->select('e.id as export_id','e.invoice_no',DB::raw('DATE_FORMAT(e.invoice_date,"%d-%b-%y") as invoice_date'),'e.exp_no',DB::raw('DATE_FORMAT(e.exp_date,"%d-%b-%y") as exp_date'),
        DB::raw('DATE_FORMAT(e.vessel_sail,"%d-%b-%y") as vessel_sail'),'s.mr_buyer_b_id','e.total_invoice_qty','e.total_invoice_value',
        'cic.rim_value','b.b_name as buyer_name','b.b_shortname','bn.bank_name','bn.short_code as bank_short_code','c.cnt_name','p.port_name','bb.address as bank_address','cr.currency_symbol',
        DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'),'e.cm_sales_contract_id','s.lc_contract_no',DB::raw('DATE_FORMAT(s.contract_issue_date,"%d-%b-%y") as lc_contract_date'))
        ->leftJoin('mbmcomm.export_master as e','cic.export_master_id','e.id')
        ->leftJoin('cm_sales_contract as s','e.cm_sales_contract_id','s.id')
        ->leftJoin('mr_buyer as b','s.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank as bn','s.btb_bank_id','bn.id')
        ->leftJoin('bank_branch as bb','s.buyer_bank_branch_id','bb.id')
        ->leftJoin('mr_country as c','e.country_id','c.cnt_id')
        ->leftJoin('mr_port as p','e.mr_port_id','p.id')
        ->leftJoin('currencies as cr','s.currency_id','cr.id')
        ->where('cic.cash_incentive_master_id',$id)
        ->orderBy('cic.id','asc')
        ->get();
        $buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',collect($invoices)->first()->mr_buyer_b_id)->orderBy('id','asc')->first();
        $ci_master->buyer_code = collect($invoices)->first()->b_shortname;
        $ci_master->buyer_name = collect($invoices)->first()->buyer_name;
        $ci_master->buyer_address = $buyer_address ? $buyer_address->address : '';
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
        return response()->json($ci_master);
    }
}
