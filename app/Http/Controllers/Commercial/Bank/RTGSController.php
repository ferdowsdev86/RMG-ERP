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
        $data['banks']        = DB::table('bank')->select('bank_name','id')->get();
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
            $collection = collect($request->all())->only(['from_bank_id','from_bank_ac','to_bank_id','to_bank_ac','rtgs_amount','total_amount','description','date'])->merge([
                'code' => date('ymdi').rand(111,999),'attention'=>json_encode($request->attention)]);
            $collection = empty($request->id) ? $collection->merge(['created_by' => auth()->user()->id]) : $collection->merge(['updated_by' => auth()->user()->id]);

            $rtgs_master = RTGSMaster::updateOrCreate(['id'=>$request->id],$collection->all());

            if($rtgs_master)
            {
                $old_export_master_ids = [];
                if(!empty($request->id))
                {
                    $old_export_master_ids = RTGSChildRefInvoice::where('rtgs_master_id',$request->id)->pluck('export_master_id');
                }
                $new_export_master_ids = [];
                foreach ($request->invoice_list as $key => $value) {
                    $rtgs_refs = RTGSChildRef::updateOrCreate(['id'=>$value['id']],collect($value)->except('invoices')->merge(['rtgs_master_id'=>$rtgs_master->id])->all());
                    $rtgs_child_refs = RTGSChildRef::with('invocies')->findOrFail($rtgs_refs->id);
                    $invoices = [];
                    foreach ($value['invoices'] as $invoice) {
                        $invoices[$invoice['export_master_id']] = [
                            'rtgs_master_id' => $rtgs_master->id,
                            'amount'         => $invoice['amount']
                        ];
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


                $data['type'] = 'success';
                $data['message'] = 'Data saved successfully';

                $data['value'] =  DB::table('mbmcomm.rtgs_master AS a')
                ->join('bank as fb','a.from_bank_id','=','fb.id')
                ->join('bank as tb','a.to_bank_id','=','tb.id')
                ->select('a.*','fb.bank_name as from_bank','tb.bank_name as to_bank')
                ->where('a.id',$rtgs_master->id)
                ->first();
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
            // $rtgs_ref_child = DB::table('')


            // RTGSChildRefInvoice::where('rtgs_master_id',$id)->pluck('export_master_id');
            // $data['invoices'] = DB::table('mbmcomm.export_master as e')
            // ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            // ->leftJoin('cm_file as f', 's.file_no_id', '=', 'f.id')
            // ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
            // ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            // ->select('f.id as file_id','f.file_no', 'byr.b_shortname as buyer','s.lc_contract_no as sc_no',
            // 'e.id as export_master_id','e.invoice_no','e.exp_no', 'e.total_invoice_value as amount')
            // ->where('s.lc_open_bank_id',$rtgs_master->from_bank_id)
            // ->where(function($q) use ($rtgs_ref_child){
            //     $q->where('e.rtgs_status','<>','1')->orWhereIn('e.id',$rtgs_ref_child);
            // })
            // ->orderByDesc('f.file_no')
            // ->orderByDesc('e.id')
            // ->get();

            if($rtgs_master)
            {
                $data['type'] = 'success';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function bank_invoice_list(int $bank_id)
    {
        $invoices = DB::table('mbmcomm.export_master as e')
        ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        ->leftJoin('cm_file as f', 's.file_no_id', '=', 'f.id')
        ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
        ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        ->select('f.id as file_id','f.file_no', 'byr.b_shortname as buyer','s.lc_contract_no as sc_no',
        'e.id as export_master_id','e.invoice_no','e.exp_no', 'e.total_invoice_value as amount')
        ->where([['s.lc_open_bank_id',$bank_id],['e.rtgs_status','<>','1']])
        ->orderByDesc('f.file_no')
        ->orderByDesc('e.id')
        ->get();
        return response()->json($invoices);
    }
}
