<?php

namespace App\Http\Controllers\Commercial\Bank;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\ExportMaster;
use App\Models\Commercial\RTGSChildRef;
use App\Models\Commercial\RTGSChildRefInvoice;
use App\Models\Commercial\RTGSMaster;
use App\Services\Common\CommonService;

class RTGSController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }

    public function index()
    {
        $data['banks']         = DB::table('bank')->select('bank_name','id')->where('status',1)->get();
        $data['bank_branches'] = DB::table('bank_branch')->select('id','bank_id','branch_name')->where('status',1)->get()->groupBy('bank_id');
        $data['current_date'] = date('Y-m-d');
        return view('commercial.bank.rtgs', compact('data'));
    }

    public function list(Request $request) {
        $query = DB::table('mbmcomm.rtgs_master AS a')
        ->join('bank as fb','a.from_bank_id','=','fb.id')
        ->join('bank as tb','a.to_bank_id','=','tb.id')
        ->select('a.*','fb.bank_name as from_bank','tb.bank_name as to_bank')->orderBy('a.id', 'DESC');
        return $this->commService->sortPaginate($query, $request);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $buyer = collect($request->invoice_list)->first()['invoices'][0]['buyer'];
            $collection = collect($request->all())->only(['from_bank_id','fbb_id','from_bank_ac','to_bank_id','to_bank_ac','rtgs_amount','total_amount','description','date'])->merge([
                'code' => date('ymdi').rand(111,999),'attention'=>json_encode($request->attention)]);
            $collection = empty($request->id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge(['updated_by' => auth()->user()->id]);

            $rtgs_master = RTGSMaster::updateOrCreate(['id'=>$request->id],$collection->all());

            if($rtgs_master)
            {
                $old_export_master_ids = [];
                if(!empty($request->id))
                {
                    $old_export_master_ids = RTGSChildRefInvoice::where('rtgs_master_id',$request->id)->pluck('export_master_id')->all();
                }
                $new_export_master_ids = [];
                $files = [];
                foreach ($request->invoice_list as $key => $value) {
                    $rtgs_refs = RTGSChildRef::updateOrCreate(['id'=>$value['id']],collect($value)->except('invoices')->merge(['rtgs_master_id'=>$rtgs_master->id])->all());
                    $rtgs_child_refs = RTGSChildRef::with('invocies')->findOrFail($rtgs_refs->id);
                    $invoices = [];
                    foreach ($value['invoices'] as $invoice) {
                        $invoices[$invoice['export_master_id']] = [
                            'rtgs_master_id' => $rtgs_master->id,
                            'amount'         => $invoice['amount']
                        ];
                        $files[] = $invoice['file_no'];
                        $new_export_master_ids[] = $invoice['export_master_id'];
                    }
                    if(count($invoices) > 0)
                    {
                        $rtgs_child_refs->invocies()->sync($invoices);
                    }
                }
                if(count($new_export_master_ids) > 0)
                {
                    ExportMaster::whereIn('id',$new_export_master_ids)->update(['rtgs_status'=>'1']);
                }

                if(count($old_export_master_ids) > 0 && count($new_export_master_ids) > 0)
                {
                    $change_export_masters_status = array_diff($old_export_master_ids,$new_export_master_ids);
                    ExportMaster::whereIn('id',$change_export_masters_status)->update(['rtgs_status'=>'0']);
                }
                RTGSMaster::find($rtgs_master->id)->update(['ref_code' => implode(',',collect($files)->unique()->all()).'/'.$buyer.'/'.DB::table('bank')->where('id',$request->from_bank_id)->value('short_code')]);

                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';
                if(!empty($request->id)){
                    $data['value'] =  DB::table('mbmcomm.rtgs_master AS a')
                    ->join('bank as fb','a.from_bank_id','=','fb.id')
                    ->join('bank as tb','a.to_bank_id','=','tb.id')
                    ->select('a.*','fb.bank_name as from_bank','tb.bank_name as to_bank')
                    ->where('a.id',$rtgs_master->id)
                    ->first();
                }
            }else{
                $data['message'] = 'Failed to save data';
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
        $data['type'] = 'error';
        try {
            $rtgs_master =  DB::table('mbmcomm.rtgs_master AS a')
                    ->join('bank as fb','a.from_bank_id','=','fb.id')
                    ->join('bank as tb','a.to_bank_id','=','tb.id')
                    ->select('a.*','fb.bank_name as from_bank','tb.bank_name as to_bank')
                    ->where('a.id',$id)
                    ->first();

            if($rtgs_master)
            {
                $rtgs_ref_child = DB::table('mbmcomm.rtgs_child_ref_invoice as i')
                ->leftJoin('mbmcomm.rtgs_child_ref as ref','i.rtgs_child_ref_id','ref.id')
                ->leftJoin('mbmcomm.export_master as e','i.export_master_id','e.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->select('f.id as file_id','f.file_no', DB::raw("COALESCE(byr.b_shortname,buyer.b_shortname) as buyer"),'s.lc_contract_no as sc_no',
                'e.id as export_master_id','e.invoice_no','e.exp_no', 'e.total_invoice_value as amount','ref.id','ref.swift_ref','ref.total_amount')
                ->where('i.rtgs_master_id',$id)
                ->get();
                $rtgs_export_ids = collect($rtgs_ref_child)->pluck('export_master_id')->all();
                $data['invoices'] = DB::table('mbmcomm.export_master as e')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->select('f.id as file_id','f.file_no', DB::raw("COALESCE(byr.b_shortname,buyer.b_shortname) as buyer"),'s.lc_contract_no as sc_no',
                'e.id as export_master_id','e.invoice_no','e.exp_no', 'e.total_invoice_value as amount')
                ->where('s.lc_open_bank_id',$rtgs_master->to_bank_id)
                ->where(function($q) use ($rtgs_export_ids){
                    $q->where('e.rtgs_status','<>','1')->orWhereIn('e.id',$rtgs_export_ids);
                })
                ->orderByDesc('f.file_no')
                ->orderByDesc('e.id')
                ->get();

                $data['rtgs_ref'] = collect($rtgs_ref_child)->groupBy('swift_ref')->map(function($q){
                    return (object)[
                        'id' => collect($q)->first()->id,
                        'swift_ref' => collect($q)->first()->swift_ref,
                        'invoices'  => collect($q)->map(function($e){
                            return collect($e)->except(['id','swift_ref','total_amount']);
                        }),
                        'total_amount' => collect($q)->first()->total_amount,
                    ];
                })->values();

                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $data['type'] = 'error';
        try {
            $rtgs_master =  DB::table('mbmcomm.rtgs_master AS a')
                    ->join('bank as fb','a.from_bank_id','=','fb.id')
                    ->join('bank as tb','a.to_bank_id','=','tb.id')
                    ->leftJoin('bank_branch as bb','a.fbb_id','=','bb.id')
                    ->select('a.*','fb.bank_name as from_bank','tb.bank_name as to_bank','bb.branch_name','bb.address')
                    ->where('a.id',$id)
                    ->first();
            $rtgs_master->date = date('d-M-Y',strtotime($rtgs_master->date));
            if($rtgs_master)
            {
                $rtgs_ref_child = DB::table('mbmcomm.rtgs_child_ref_invoice as i')
                ->leftJoin('mbmcomm.rtgs_child_ref as ref','i.rtgs_child_ref_id','ref.id')
                ->leftJoin('mbmcomm.export_master as e','i.export_master_id','e.id')
                ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('bank_branch as lbb', 's.lc_bank_branch_id', '=', 'lbb.id')

                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('bank_branch as leanbb', 'elc.lean_bank_branch_id', '=', 'leanbb.id')

                ->select('f.id as file_id','f.file_no','f.hr_unit as hr_unit_id', DB::raw("COALESCE(byr.b_shortname,buyer.b_shortname) as buyer"),'e.elc_no as sc_no',
                'e.id as export_master_id','e.invoice_no','e.exp_no', 'e.total_invoice_value as amount','ref.id','ref.swift_ref','ref.total_amount',
                DB::raw("COALESCE(lbb.branch_name,leanbb.branch_name) as branch_name"),
                DB::raw("COALESCE(lbb.address,leanbb.address) as bank_branch_address"))
                ->where('i.rtgs_master_id',$id)
                ->get();

                $rtgs_master->bank_branch = $rtgs_master->branch_name;
                $rtgs_master->bank_branch_address = $rtgs_master->address;
                $rtgs_master->rtgs_ref = collect($rtgs_ref_child)->groupBy('swift_ref')->map(function($q){
                    return (object)[
                        'swift_ref' => collect($q)->first()->swift_ref,
                        'invoices'  => collect($q)->map(function($e){
                            $exp =  collect($e)->except(['id','swift_ref','total_amount','hr_unit_id','branch_name','bank_branch_address'])->all();
                            $exp['amount'] = number_format($exp['amount'],2,'.',',');
                            return $exp;
                        })->values()->all(),
                        'total_amount' => number_format(collect($q)->first()->total_amount,2,'.',','),
                        'total_row' => collect($q)->count()
                    ];
                })->values();
                $tt_amount = "";
                foreach (collect($rtgs_master->rtgs_ref)->pluck('total_amount')->all() as $value) {
                    $tt_amount .= '$ '.$value.' + ';
                }
                $rtgs_master->total_amount = number_format($rtgs_master->total_amount,2,'.',',');
                $rtgs_master->tt_amount = collect($rtgs_master->rtgs_ref)->pluck('total_amount')->count() > 1 ? ' US $ '.$rtgs_master->total_amount.' (TT AMOUNT '.rtrim($tt_amount,' + ').')' : 'TT US $ '.$rtgs_master->total_amount;
                $rtgs_master->total_child = collect($rtgs_ref_child)->count();
                $rtgs_master->unit = unit_by_id()[collect($rtgs_ref_child)->first()->hr_unit_id] ?? null;
                $data['master_data'] = $rtgs_master;
                $data['type'] = 'success';
            }else{
                $data['message'] = 'No Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function bank_invoice_list(int $bank_id)
    {
        $invoices = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')

        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')

        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', '=', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')

        ->select('f.id as file_id','f.file_no',DB::raw("COALESCE(byr.b_shortname,buyer.b_shortname) as buyer"), 'e.elc_no as sc_no',
        'e.id as export_master_id','e.invoice_no','e.exp_no', 'e.total_invoice_value as amount')
        ->where('e.rtgs_status','<>','1')
        ->whereRaw("COALESCE(s.lc_open_bank_id,elc.lean_bank_id) = ?",[$bank_id])
        ->whereIn('e.lc_type',[1,2])//1=Sales Contract,2=ELC
        ->orderByDesc('f.file_no')
        ->orderByDesc('e.id')
        ->get();
        return response()->json($invoices);
    }
}
