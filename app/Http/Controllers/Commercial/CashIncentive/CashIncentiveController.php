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
        $files = CmFile::with('unit:hr_unit_id,hr_unit_short_name','sales_contracts:id,lc_contract_no,contract_issue_date','export_dad_amount')->whereNull('close_date')->orderBy('id','asc')->get();
        $data['files'] = [];
        if(!$files->isEmpty())
        {
            $data['files'] = collect($files)->map(function($q){
                $file = (object)[];
                $file->file_id = $q->id;
                $file->file_no = $q->file_no;
                $file->unit_id = $q->unit->hr_unit_id;
                $file->unit_name = $q->unit->hr_unit_short_name;
                $file->received_amount = number_format($q->export_dad_amount->sum('amount'),2,'.','');
                return $file;

            });
        }
        $data['tracking_code'] = 'CI'.date('ymds').rand(11,99);
        return view('commercial.cash-incentive.entry', compact('data'));
    }

    public function invoice_list($file_id,$incentive_type)
    {
        $data['type'] = 'error';
        try {
            $data['invoices'] = [];
            $invoices = DB::table('mbmcomm.cm_dad as d')
            ->select('d.invoice_id','e.invoice_no','d.amount as rim_value','b.b_name as buyer_name','s.lc_open_bank_id as bank_id','bn.bank_name','c.cnt_name','p.port_name','p.incentive_status',
            DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'))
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
                "bank_id" => $request->bank_id,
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
        ->leftJoin('bank as b','cim.bank_id','b.id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name','b.short_code as bank_name');
        return $this->commService->sortPaginate($query, $request);
    }

    public function show(int $id)
    {
        $ci_master = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->leftJoin('bank as b','cim.bank_id','b.id')
        ->select('cim.*','f.file_no','u.hr_unit_short_name as unit_name','b.short_code as bank_name',DB::raw('DATE_FORMAT(cim.created_at,"%d-%m-%Y") as create_date'))
        ->where('cim.id',$id)
        ->first();

        $ci_master->invoices = DB::table('mbmcomm.cm_cash_incentive_child as cic')
        ->select('e.invoice_no','cic.rim_value','b.b_name as buyer_name','bn.bank_name','c.cnt_name','p.port_name',
        DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'))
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
}
