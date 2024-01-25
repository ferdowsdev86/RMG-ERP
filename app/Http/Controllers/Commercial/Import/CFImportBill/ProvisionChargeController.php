<?php

namespace App\Http\Controllers\Commercial\Import\CFImportBill;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ImportMaster;
use App\Services\Finance\FinanceService;
use App\Models\Commercial\ImportCfCharge;
use App\Models\Commercial\ImportBillCategoryType;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class ProvisionChargeController extends Controller
{
    protected $financeService;
    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        // $data['types'] = ImportCfCharge::$costs;

        $data['types'] = DB::table('mbmcomm.import_bill_category_types as ibct')
        ->join('pms.chart_of_accounts as coa','ibct.coa_id','coa.id')
        ->select('ibct.id as import_bill_category_type_id','ibct.type_name as name','ibct.coa_id',DB::raw("null as amount"))
        ->where('ibct.provision_status',1)
        ->whereNotIn('ibct.id',[62,64])//62=Duty Amount,64=Terminal handling Except This Import External Charges
        ->get();
        $data['date'] = date('Y-m-d');
        return view('commercial.import.provision-charge.index', compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = ImportCfCharge::join('cm_file as f','import_cf_charges.file_id','f.id')
        ->join('mbmcomm.import_master as im','import_cf_charges.import_master_id','im.id')
        ->select('import_cf_charges.*','f.file_no','im.transp_doc_no1 as bl_no','im.package','im.pkg_value')

        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('im.transp_doc_no1', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('import_cf_charges.id');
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

    public function store(Request $request)
    {
        $data['status']='error';
        DB::beginTransaction();
        try {
            if($request->id)
            {
                $result = ImportCfCharge::find($request->id);

                $result->update(
                collect($request->all())->only(['file_id','import_master_id','bill_types','bill_date','grand_total'])->merge([
                    'updated_by'=> auth()->user()->id
                ])->all());
            }else{
                $result = ImportCfCharge::create(
                collect($request->all())->only(['file_id','import_master_id','bill_types','bill_date','grand_total'])->merge([
                    'bill_no' => date('ymdHis'),
                    'created_by'=> auth()->user()->id
                ])->all());

            }

            if($result)
            {
                $import_master = ImportMaster::with('btb_master')->find($request->import_master_id);
                $import_master->update(['cf_charge_status'=>'1']);
                if(empty($request->id))
                {
                    //3010305=Provision for LC Related charges
                    $default_coa = accountDefaultSettings();
                    $provision_lc_charge_coa_id = $default_coa['pro_lc_cha_acc_id'];
                    $exchange_rate = $this->financeService->current_exchange_rate('USD');
                    foreach ($result->bill_types as $key => $value) {
                        if($value['amount'] > 0){
                            $total_amount = number_format($value['amount'],2,'.','');
                            $json_data = (object)[
                                'source_point' => "GIT ".$value['name'],
                                'show_json_data' => 1,
                                'details' => [
                                    ['key'=> 'SOURCE','value'=> $value['name']],
                                    ['key'=> 'B/L NO.','value'=> $import_master->transp_doc_no1],
                                    ['key'=> 'L/C NO.','value'=> $import_master->btb_master->lc_number],
                                    ['key'=> 'AMOUNT','value'=> $total_amount],
                                    ['key'=> 'DATE','value'=> date('d-M-y',strtotime($request->bill_date))],
                                    ['key'=> 'GIT','value'=> 'YES'],
                                ],
                                'subject_id' => $import_master->id,
                                'subject_type' => 'git_'.str_replace(' ','_',str_replace('&','n',strtolower($value['name']))),
                            ];

                            $item_data = [];
                            array_push($item_data, [
                                'cost_centre_id' => 2,
                                'chart_of_account_id' => $value['coa_id'],
                                'debit' => $total_amount,
                                'credit' => 0,
                                'narration' => "GIT :: [B/L NO.: $import_master->transp_doc_no1] ".$value['name'],
                                'type' => 'git',
                                'source' => $result->id,
                            ]);
                            array_push($item_data, [
                                'cost_centre_id' => 2,
                                'chart_of_account_id' => $provision_lc_charge_coa_id,
                                'debit' => 0,
                                'credit' => $total_amount,
                                'narration' => "GIT :: [B/L NO.: $import_master->transp_doc_no1] ".$value['name'],
                                'type' => 'git',
                                'source' => $result->id
                            ]);
                            $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s',strtotime($request->bill_date)), 1, '', 'GIT', $item_data, $exchange_rate->id, 0, 0, 0, 0, $json_data);
                        }
                    }
                }
                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function file_list(string $search_text)
    {
        $imports = DB::table('mbmcomm.import_master as im')
        ->join('mbmcomm.btb_master as b','im.btb_master_id','=','b.id')
        ->join('cm_file as f','b.file_id','=','f.id')
        ->select('im.id as import_master_id','b.file_id','f.file_no','im.transp_doc_no1 as bl_no','im.transp_doc_date as bl_date','im.package','im.pkg_value')
        ->where('f.file_no',"LIKE","%{$search_text}%")
        ->where('im.cf_charge_status','0')
        ->whereNotNull('im.transp_doc_no1')
        ->orderBy('f.file_no','asc')
        ->orderBy('im.id')
        ->get();

        $data = collect([]);
        if(!$imports->isEmpty())
        {
            $data = collect($imports)->groupBy('file_no')->map(function($q){
                return (object)[
                    'file_id'=> collect($q)->first()->file_id,
                    'file_no'=> collect($q)->first()->file_no,
                    'consignments' => $q
                ];
            })->values()->all();
        }
        return response()->json($data);
    }

}
