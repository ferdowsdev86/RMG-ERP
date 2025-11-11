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
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\CmPiMasterTT;
use App\Models\Merch\CmPiMasterTTPaid;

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
        $data = [
            'units' => DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->get()->keyBy('hr_unit_id'),
            'currencies' => DB::table('currencies')->select('id','currency_symbol')->get()->keyBy('id'),
        ];
        return view('commercial.import.TT.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = CmErq::with(['subject','supplier','file','bank'])
        ->when(!empty($request->sup_name),function($s) use ($request){
            $s->whereHas('supplier',function($q) use ($request){
                $q->where('sup_name','like' ,'%' . $request->sup_name. '%');
            });
        })
        ->when(!empty($request->file_no),function($s) use ($request){
            $s->whereHas('file',function($q) use ($request){
                $q->where('file_no','like' ,'%' . $request->file_no. '%');
            });
        })
        ->when(!empty($request->unit_id),function($s) use ($request){
            $s->whereHas('file',function($q) use ($request){
                $q->where('hr_unit','like' ,'%' . $request->unit_id. '%');
            });
        })
        ->when(!empty($request->bank_name),function($s) use ($request){
            $s->whereHas('bank',function($q) use ($request){
                $q->where('bank_name','like' ,'%' . $request->bank_name. '%')
                ->orWhere('short_code','like' ,'%' . $request->bank_name. '%');
            });
        })
        ->when(isset($request->tt_no) && !empty($request->tt_no),function($q) use ($request){
            $q->whereHasMorph('subject',
                [
                    BTBMaster::class,
                    CmPiMaster::class
                ],
            function ($query, $type) use($request) {
                if($type == "App\Models\Commercial\BTBMaster")
                {
                    $query->where('lc_number','like' ,'%' . $request->tt_no. '%');
                }elseif ($type == "App\Models\Commercial\CmPiMaster") {
                    $query->where('post_tt_no','like' ,'%' . $request->tt_no. '%');
                }
            });
        })
        ->when(!empty($request->from_date) && !empty($request->to_date),function($s) use ($request){
            $s->whereBetween('transaction_date',[$request->from_date,$request->to_date]);
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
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
            $result = CmErq::updateOrCreate( ['id' => $request->id],
            [
                'bacpt_no' => $request->bacpt_no,
                'transaction_date' => $request->transaction_date,
                'amount' => $request->amount,
                'bank_charge' => $request->bank_charge,
                'particular' => $request->file_no.' '.$request->tt_no.' [TT '.$request->amount.' @ Bank Charge '.$request->bank_charge.']',
                'file_id' => $request->file_id,
                'bank_id' => $request->bank_id,
                'supplier_id' => $request->supplier_id,
                'subject_id' => $request->subject_id,
                'subject_type' => $request->subject_type == 1 ? 'App\Models\Commercial\BTBMaster' : 'App\Models\Commercial\CmPiMaster',
            ]);
            if ($result->wasRecentlyCreated) {
                $result->created_by = auth()->user()->id;
                $result->created_at = now();
            } else {
                $result->updated_by = auth()->user()->id;
            }
            $result->save();
            if($result)
            {
                if($request->subject_type == 1)
                {
                    BTBMaster::findOrFail($request->subject_id)->update(['erq_status'=>1]);
                }else{
                    CmPiMaster::findOrFail($request->subject_id)->update(['erq_status'=>1]);
                }

                // $file_info = $this->financeService->file_info($request->file_id);
                // $cost_center = $this->financeService->cost_center_by_unit_dept($file_info->hr_unit,56);//56=Commercial Department
                // $bank_accounts =  $this->financeService->bank_accounts($request->bank_id);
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

    public function mcon_tt_payment_save(Request $req){
        $req = $req->data;
        // dd($req['tt_number']);
        $qry = new CmPiMasterTTPaid;
        $qry->tt_number = $req['tt_number'];
        $qry->date = $req['tt_date'];
        $qry->pi_id = $req['pi_id'];
        $qry->cm_pi_master_tt_portion_id = $req['cm_pi_master_tt_portion_id'];
        $qry->ref_no = uniqid();
        $qry->usd = $req['usd'];
        $qry->rate = $req['rate'];
        $qry->bdt = $req['bdt'];
        $qry->bank_charge = $req['bank_charge'];
        if($qry->save()){

            $upd = CmPiMasterTT::find($req['cm_pi_master_tt_portion_id']);
            $upd->paid = $upd->paid + $req['bdt'];
            $upd->save();

            return response()->json([
                'error' => false,
                'msg' => 'Payment successfully saved'
            ]);
        }

        return response()->json([
            'error' => true,
            'msg' => 'Unable to save payment data'
        ]);
    }

    public function mcon_tt_payment(Request $req){

        if(request()->has('get_data')){
            $qry = CmPiMasterTT::with(['tt_payments', 'pi_master.file_info.bank','pi_master.supplier'])
            ->when($req->pi_no, function($q) use($req){
                $q->where('ref_no', 'like', '%'.$req->pi_no.'%');
            });
            if ($req->per_page == 'All' && $qry->count() > 0) {
                $per_page = $qry->count();
            } else if ($req->per_page == 'All' && $qry->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $req->per_page;
            }
            $qry = $qry->paginate($per_page);
        
            $arr = [];
            foreach($qry as $ftc){
                $payments = collect($ftc->tt_payments);
                $arr[] = [
                    'id' => $ftc->id,
                    'pi_id' => $ftc->pi_id,
                    'ref_no' => $ftc->ref_no,
                    'value' => $ftc->value,
                    'supplier' => $ftc->pi_master->supplier ? $ftc->pi_master->supplier->name : "",
                    'file_no' => $ftc->pi_master->file_info ? $ftc->pi_master->file_info->file_no : "",
                    'bank_name' => $ftc->pi_master->file_info ? $ftc->pi_master->file_info->bank->bank_name : "",
                    'tt_numbers' => $payments->pluck('tt_number')->implode(', '),
                    'bank_charge' => $payments->sum('bank_charge'),
                    'usd' => $payments->sum('usd'),
                    'bdt' => $payments->sum('bdt'),
                    'due' => $ftc->value - $payments->sum('usd'),
                ];
            }
            
            return $arr;
        }
        
        return view('mcontrading.import.tt-payment');
    }

    public function pi_data(int $id,int $type)
    {
        if($type == 1)
        {
            $data = DB::table('mbmcomm.btb_child_pi as bcp')
            ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
            ->select('cpm.pi_no','bcp.total_pi_qty','bcp.total_pi_value')
            ->where('bcp.btb_master_id',$id)
            ->get();
        }else{
            $data = DB::table('cm_pi_master')
            ->select('pi_no','total_pi_qty','total_pi_value')
            ->where('id',$id)
            ->get();
        }
        return response()->json($data);
    }

    public function btb_lc_list(Request $request)
    {
        $search_text = $request->search;
        if($request->type == 1)
        {
            $data = DB::table('mbmcomm.btb_master as btb')
            ->leftJoin('cm_file as f','btb.file_id','=','f.id')
            ->leftJoin('bank as b','btb.bank_id','=','b.id')
            ->leftJoin('mr_supplier as s','btb.mr_supplier_id','=','s.sup_id')
            ->where('btb.erq_status',0)
            ->where('btb.lc_number','like', "%{$search_text}%")
            ->whereIn('btb.btb_type',[1,2,5])
            ->select('btb.id','btb.lc_number as tt_no','btb.file_id','btb.bank_id','f.file_no','b.short_code as bank','s.sup_id','s.sup_name as supplier','btb.total_amend_amount as value')
            ->orderBy('btb.id','asc')
            ->get();
            if(!$data->isEmpty())
            {
                $btb_pi = DB::table('mbmcomm.btb_child_pi as bcp')
                ->leftJoin('cm_pi_master as cpm','bcp.cm_pi_master_id','cpm.id')
                ->select('bcp.*','cpm.pi_no')
                ->whereIn('bcp.btb_master_id',collect($data)->pluck('id')->all())
                ->get()
                ->groupBy('btb_master_id');

                $data = collect($data)->map(function($q) use ($btb_pi){
                    $q->pi_list = isset($btb_pi[$q->id]) ? $btb_pi[$q->id] : [];
                    return $q;
                });
            }
        }else{
            $data = DB::table('cm_pi_master as pi')
            ->leftJoin('cm_sales_contract as sc','pi.contract_id','sc.id')
            ->leftJoin('cm_file as f','sc.file_no_id','f.id')
            ->leftJoin('bank as b','sc.lc_open_bank_id','b.id')
            ->leftJoin('mr_supplier as s','pi.mr_supplier_sup_id','s.sup_id')
            ->where('pi.erq_status',0)
            ->where('pi.tt_approval_status',1)
            ->where('pi.post_tt_no','like', "%{$search_text}%")
            ->select('pi.id','pi.pi_no','pi.total_pi_qty','pi.post_tt_no as tt_no','sc.file_no_id as file_id','sc.lc_open_bank_id as bank_id','f.file_no','b.short_code as bank','s.sup_id','s.sup_name as supplier','pi.total_pi_value as value')
            ->orderBy('pi.id','asc')
            ->get();
            if(!$data->isEmpty())
            {
                $data = collect($data)->map(function($q){
                    $q->pi_list = [
                        [
                            'pi_no' => $q->pi_no,
                            'total_pi_qty' => $q->total_pi_qty,
                            'total_pi_value' => $q->value
                        ]
                    ];
                    return $q;
                });
            }
        }
        return response()->json($data);
    }
}
