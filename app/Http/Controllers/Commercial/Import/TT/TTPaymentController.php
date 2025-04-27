<?php
namespace App\Http\Controllers\Commercial\Import\TT;

use Illuminate\Http\Request;
use App\Models\Commercial\CmErq;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\BTBChildPI;
use App\Services\Finance\FinanceService;
use App\Models\PmsModels\Accounts\AccountGroup;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class TTPaymentController extends Controller
{

    protected $financeService;

    public function __construct(FinanceService $financeService)
    {
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        $data = [];
        return view('commercial.import.TT.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = DB::table('mbmcomm.cm_erq as erq')
        ->select('erq.*','f.file_no','b.short_code','s.sup_name','btb.lc_number','btb.btb_type',DB::raw("DATE_FORMAT(erq.transaction_date,'%d-%b-%y') as dad_date"))
        ->leftJoin('cm_file as f','erq.file_id','=','f.id')
        ->leftJoin('bank as b','erq.bank_id','=','b.id')
        ->leftJoin('mbmcomm.btb_master as btb','erq.btb_master_id','=','btb.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->where('btb.lc_number', 'like', "%{$request->search}%")
                ->orWhere('f.file_no', 'like', "%{$request->search}%")
                ->orWhere('b.short_code', 'like', "%{$request->search}%")
                ->orWhere('s.sup_name', 'like', "%{$request->search}%")
                ->orWhere('erq.amount', 'like', "%{$request->search}%")
                ->orWhere('erq.grand_total', 'like', "%{$request->search}%");
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('erq.id');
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
            $btb = BTBMaster::findOrFail($request->btb_master_id);
            $result = CmErq::updateOrCreate( ['id' => $request->id],
            [
                'bacpt_no' => $request->bacpt_no,
                'transaction_date' => $request->transaction_date,
                'amount' => $request->amount,
                'bank_charge' => $request->bank_charge,
                'grand_total' => $request->grand_total,
                'particular' =>$request->file_no.' '.$btb->lc_number.' [TT '.$request->amount.' @ Bank Charge '.$request->bank_charge.']',
                'file_id' => $request->file_id,
                'bank_id' => $request->bank_id,
                'btb_master_id' => $request->btb_master_id,
                'created_by'=>auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            if($result)
            {
                $btb->update(['erq_status'=>1]);
                $file_info = $this->financeService->file_info($request->file_id);
                $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                $bank_accounts =  $this->financeService->bank_accounts($request->bank_id);
                //1	= CD, 2=ERQ, 3=DAD,4=FCY,5=FDR,6=CD-NONDEG,6=NONE
                // $bank_accounts = !$bank_accounts->isEmpty() ? collect($bank_accounts)->where('unit_id',$file_info->hr_unit)
                // ->sortBy('bat_id')->groupBy('bat_id')->map(function($q){
                //     return collect($q)->first();
                // }) : [];
                // $bank_coa_account = isset($bank_accounts[3]) ? $bank_accounts[3]->chart_of_account_id : null;
                // // $bank_coa_account = coa_info(10208020102);
                // if($bank_coa_account && empty($request->id))
                // {
                //     $exchange_rate = $this->financeService->current_exchange_rate('USD');

                //     $btb_master = DB::table('mbmcomm.btb_master as btb')
                //         ->join('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
                //         ->select('btb.id','btb.lc_number','s.sup_id','s.sup_name','s.sup_code','s.advance_account_id','btb.lc_type_id')
                //         ->where('btb.id',$request->btb_master_id)
                //         ->first();

                //     $total_amount = number_format($request->grand_total * $exchange_rate->buying_rate,2,'.','');
                //     $json_data = (object)[
                //         'source_point' => ($btb->lc_type_id == 9 ? 'RTGS' : 'TT').' ADVANCE',
                //         'show_json_data' => 1,
                //         'details' => [
                //             ['key'=> 'ILC NO.','value'=> $btb_master->lc_number],
                //             ['key'=> 'BANK ACCEPTANCE NO.','value'=> $request->bacpt_no],
                //             ['key'=> 'SUPPLIER','value'=> $btb_master->sup_name.' ['.$btb_master->sup_code.']'],
                //             ['key'=> 'AMOUNT','value'=> $total_amount],
                //             ['key'=> ($btb->lc_type_id == 9 ? 'RTGS' : 'TT'),'value'=> 'YES'],
                //         ],
                //         'subject_id' => $result->id,
                //         'subject_type' => 'tt_rtgs_payment',
                //         'unit_id' => $file_info->hr_unit
                //     ];

                //     $item_data = [];
                //     array_push($item_data, [
                //         'cost_centre_id' => $cost_center ? $cost_center->id : null,
                //         'chart_of_account_id' => $btb_master->advance_account_id,
                //         'debit' => $total_amount,
                //         'credit' => 0,
                //         'narration' => $btb_master->sup_name.' ['.$btb_master->sup_code.'] '.($btb->lc_type_id == 9 ? 'RTGS' : 'TT')." Payment ILC NO :: $btb_master->lc_number and Bank Acceptance No. :: $request->bacpt_no",
                //         'type' => 'tt_rtgs_payment',
                //         'source' => $result->id
                //     ]);
                //     array_push($item_data, [
                //         'cost_centre_id' => $cost_center ? $cost_center->id : null,
                //         'chart_of_account_id' => $bank_coa_account,
                //         'debit' => 0,
                //         'credit' => $total_amount,
                //         'narration' => ($btb->lc_type_id == 9 ? 'RTGS' : 'TT')." Payment ILC NO :: $btb_master->lc_number and Bank Acceptance No. :: $request->bacpt_no",
                //         'type' => 'tt_rtgs_payment',
                //         'source' => $result->id,
                //     ]);

                //     $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', ($btb->lc_type_id == 9 ? 'RTGS' : 'TT'), $item_data, $exchange_rate->id, 0, 0, 0, ($cost_center ? $cost_center->company_id : 0), $json_data);
                //     $supplier_ledger = (object)[
                //         'supplier_id' => $btb_master->sup_id,
                //         'date' => date('Y-m-d'),
                //         'debit' => $total_amount,
                //         'credit' => 0,
                //         'payment_type' => 'bank-transfer',
                //         'payment_details' => ($btb->lc_type_id == 9 ? 'RTGS' : 'TT').' Advance Payment',
                //         'notes' => "Bank Acceptance No :: $request->bacpt_no",
                //         'bank_account_id' => $bank_coa_account,
                //         'supplier_payment_id' => 0,
                //         'exchange_rate_id' =>  $exchange_rate->id,
                //         'supplier_type' => 1
                //     ];

                //     $this->financeService->saveSupplierLedger($supplier_ledger,1);
                // }

                $data['status']='success';
                $data['message'] = "Data has been saved";
            }else{
                $data['message'] = "Failed to save data";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function edit(int $id)
    {
        $data = DB::table('mbmcomm.cm_erq as erq')
        ->select('erq.*','f.file_no','b.short_code as bank','s.sup_name as supplier','btb.lc_number','btb.btb_type')
        ->leftJoin('cm_file as f','erq.file_id','=','f.id')
        ->leftJoin('bank as b','erq.bank_id','=','b.id')
        ->leftJoin('mbmcomm.btb_master as btb','erq.btb_master_id','=','btb.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->where('erq.id',$id)
        ->first();
        $data->pi_list = DB::table('mbmcomm.btb_child_pi as bcp')
        ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
        ->select('bcp.*','cpm.pi_no')
        ->where('bcp.btb_master_id',$data->btb_master_id)
        ->get();
        return response()->json($data);
    }

    public function btb_lc_list(string $search_text)
    {
        $btb = DB::table('mbmcomm.btb_master as btb')
        ->leftJoin('cm_file as f','btb.file_id','=','f.id')
        ->leftJoin('bank as b','btb.bank_id','=','b.id')
        ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
        ->where('btb.erq_status',0)
        ->where('btb.lc_number','like', "%{$search_text}%")
        ->whereIn('btb.btb_type',[1,2,5])
        ->select('btb.id','btb.lc_number','btb.file_id','btb.bank_id','f.file_no','b.short_code as bank','s.sup_name as supplier','btb.total_amend_amount')
        ->orderBy('btb.id','asc')
        ->get();
        if(!$btb->isEmpty())
        {
            $btb_pi = DB::table('mbmcomm.btb_child_pi as bcp')
            ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
            ->select('bcp.*','cpm.pi_no')
            ->whereIn('bcp.btb_master_id',collect($btb)->pluck('id')->all())
            ->get()
            ->groupBy('btb_master_id');

            $btb = collect($btb)->map(function($q) use ($btb_pi){
                $q->pi_list = isset($btb_pi[$q->id]) ? $btb_pi[$q->id] : [];
                return $q;
            });
        }

        return response()->json($btb);

    }
}
