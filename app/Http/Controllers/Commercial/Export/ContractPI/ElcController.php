<?php
namespace App\Http\Controllers\Commercial\Export\ContractPI;

use Illuminate\Http\Request;
use App\Models\Commercial\ELC;
use App\Models\Merch\ContractPI;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\ELCAmend;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\ExportEntryExcel;
use App\Http\Resources\Merchandise\ContractPIResources;

class ElcController extends Controller
{
    public function index()
    {
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_shortname')->get();
        $data['banks'] = DB::table('bank')->where('status',1)->select('bank_name', 'id')->get();
        return view('commercial.export.elc.index',compact('data'));
    }

    public function getList(Request $request)
    {
        $data = DB::table('mbmcomm.elc AS a')
            ->select( 'a.*','f.file_no','b.b_shortname','bb.bank_name as buyer_bank','lb.bank_name as lean_bank')
            ->leftJoin('mr_buyer AS b', 'a.buyer_id', 'b.b_id')
            ->leftJoin('cm_file AS f', 'a.file_id', 'f.id')
            ->leftJoin('bank AS bb', 'a.buyer_bank_id', 'bb.id')
            ->leftJoin('bank AS lb', 'a.lean_bank_id', 'lb.id')
            ->when($request->filled('elc_no'), function ($q) use ($request) {
                $q->where('a.elc_no', $request->sc_id);
            })
            ->when($request->filled('file_id'), function ($q) use ($request) {
                $q->where('a.file_id', $request->file_id);
            })
            ->when($request->filled('buyer_id'), function ($q) use ($request) {
                $q->where('a.buyer_id', $request->buyer_id);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('a.elc_no', 'like', "%{$request->search}%")
                    ->orWhere('f.file_no', 'like', "%{$request->search}%")
                    ->orWhere('b.b_shortname', 'like', "%{$request->search}%")
                    ->orWhere('b.b_name', 'like', "%{$request->search}%");
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('a.id');
            });

        if(in_array($request['type'],['csv','excel','pdf','print']))
        {
            $data = $data->get();
            if($request['type'] == 'csv')
            {
                // return Excel::download(new ExportEntryExcel($data, $columns), 'export-entry-list.csv');
            }
            if($request['type'] == 'excel')
            {
                // return Excel::download(new ExportEntryExcel($data, $columns), 'export-entry-list.xlsx');
            }
            if($request['type'] == 'pdf')
            {
                // $pdf = PDF::loadView('commercial.export.export_data.export_entry_list_pdf', compact('data', 'columns'));
                // return $pdf->download('export_entry.pdf');
            }
            if($request['type'] == 'print')
            {
                // return view('commercial.export.export_data.export_entry_list_print', compact('data', 'columns'));
            }
        }


        if ($request->per_page == 'All' && $data->count() > 0) {
            $per_page = $data->count();
        } else if ($request->per_page == 'All' && $data->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }

        $data = $data->paginate($per_page);

        return new ContractPIResources($data, []);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $check_lc_number_exist = ELC::where('elc_no',$request->elc_no)->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This ELC No, is already exist!';
            }else{
                $collection = collect($request->all())->only(["file_id","buyer_id","buyer_bank_id","buyer_bank_branch_id","lean_bank_id","lean_bank_branch_id","elc_no","elc_date"])->merge([
                    'total_qty' => collect($request->amends)->sum('total_qty'),
                    'total_value' => number_format(collect($request->amends)->sum('total_value'),2,'.',''),
                    'created_by'=>auth()->user()->id
                ])->all();
                $elc = ELC::create($collection);
                if($elc)
                {
                    if(count($request->amends) > 0)
                    {
                        foreach ($request->amends as $value) {
                            $amend = ELCAmend::create(collect($value)->only(['amend_no','total_qty','total_value'])->merge(['elc_id'=>$elc->id])->all());
                            DB::table('contract_pi')->whereIn('id',collect($value['items'])->pluck('id')->all())->update(['elc_id'=>$elc->id,'amend_id'=>$amend->id]);
                        }
                    }
                    $data['type'] = 'success';
                    $data['message'] = "Data saved successfully";
                }else{
                    $data['message'] = "Failed to save data!";
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request,int $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $check_lc_number_exist = ELC::where([['elc_no',$request->elc_no],['id','<>',$id]])->count();
            if($check_lc_number_exist > 0)
            {
                $data['message'] = 'This ELC No, is already exist!';
            }else{
                $collection = collect($request->all())->only(["file_id","buyer_id","buyer_bank_id","buyer_bank_branch_id","lean_bank_id","lean_bank_branch_id","elc_no","elc_date"])->merge([
                    'total_qty' => collect($request->amends)->sum('total_qty'),
                    'total_value' => number_format(collect($request->amends)->sum('total_value'),2,'.',''),
                    'updated_by'=>auth()->user()->id
                ])->all();
                $elc = ELC::with('has_elc_amend')->find($id);
                if($elc->update($collection))
                {
                    $elc_old_child    = collect($elc->has_elc_amend)->pluck('id')->all();
                    $elc_new_child    = collect($request->amends)->pluck('id')->filter()->all();
                    $elc_remove_child = array_diff($elc_old_child,$elc_new_child);
                    if(count($request->amends) > 0)
                    {

                        foreach ($request->amends as $value) {
                            if(isset($value['id']) && !empty($value['id']))
                            {
                                $amend = ELCAmend::find($value['id']);
                                $amend->update(collect($value)->only(['amend_no','total_qty','total_value'])->merge(['elc_id'=>$id])->all());
                            }else{
                                $amend = ELCAmend::create(collect($value)->only(['amend_no','total_qty','total_value'])->merge(['elc_id'=>$id])->all());
                            }
                            DB::table('contract_pi')->whereIn('id',collect($value['items'])->pluck('id')->all())->update(['elc_id'=>$id,'amend_id'=>$amend->id]);
                        }

                    }
                    if(count($elc_remove_child) > 0)
                    {
                        DB::table('contract_pi')->where('elc_id',$id)->whereIn('amend_id',$elc_remove_child)->update(['elc_id'=>null,'amend_id'=>null]);
                        ELCAmend::whereIn('id',$elc_remove_child)->delete();
                    }
                    $data['type'] = 'success';
                    $data['message'] = "Data saved successfully";
                }else{
                    $data['message'] = "Failed to save data!";
                }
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

        $master = DB::table('mbmcomm.elc AS a')
        ->select( 'a.*','f.file_no','b.b_shortname','bb.bank_name as buyer_bank','lb.bank_name as lean_bank')
        ->leftJoin('mr_buyer AS b', 'a.buyer_id', 'b.b_id')
        ->leftJoin('cm_file AS f', 'a.file_id', 'f.id')
        ->leftJoin('bank AS bb', 'a.buyer_bank_id', 'bb.id')
        ->leftJoin('bank AS lb', 'a.lean_bank_id', 'lb.id')
        ->where('a.id',$id)
        ->first();


        $contracts = DB::table('contract_pi as cpi')
        ->leftJoin('cm_sales_contract as sc','cpi.cm_sales_contract_id','sc.id')
        ->select('cpi.id','cpi.code','cpi.lock_status','sc.lc_contract_no as sc_no','sc.mr_buyer_b_id as buyer_id',
        DB::raw("(SELECT SUM(order_qty) FROM contract_pi_orders as amend WHERE amend.contract_pi_id = cpi.id) as qty"),
        DB::raw("(SELECT REPLACE(FORMAT(SUM(contract_value),2),',','') FROM contract_pi_orders as amend WHERE amend.contract_pi_id = cpi.id) as value"),'cpi.amend_id',DB::raw("true as checked"))
        ->where('cpi.elc_id',$id)
        ->orderBy('cpi.id','asc')
        ->get()->groupBy('amend_id');
        $master->amends = collect(DB::table('mbmcomm.elc_amends')->select('id','amend_no','total_qty','total_value')->where('elc_id',$id)->get())->map(function($q) use ($contracts){
            $q->items = isset($contracts[$q->id]) ? $contracts[$q->id] : [];
            return $q;
        });

        return response()->json($master);
    }

    public function contract_pi_list(int $file_id,Request $request)
    {
        
        $elc_id = isset($request->elc_id) ? $request->elc_id : ''; 
        $amend_id = isset($request->amend_id) ? $request->amend_id : ''; 
        $sc_list =  DB::table('contract_pi as cpi')
        ->leftJoin('cm_sales_contract as sc','cpi.cm_sales_contract_id','sc.id')
        ->select('cpi.id','cpi.code','sc.lc_contract_no as sc_no','sc.mr_buyer_b_id as buyer_id',
        DB::raw("(SELECT SUM(order_qty) FROM contract_pi_orders as amend WHERE amend.contract_pi_id = cpi.id) as qty"),
        DB::raw("(SELECT REPLACE(FORMAT(SUM(contract_value),2),',','') FROM contract_pi_orders as amend WHERE amend.contract_pi_id = cpi.id) as value"),DB::raw("false as checked"),'cpi.lock_status')
        ->where('sc.file_no_id',"LIKE",$file_id)
        ->whereNull('elc_id')->where('cpi.status',1)
        ->orderBy('cpi.id','asc')
        ->get();
        $data = (object)[];
        $data->buyer_id = collect($sc_list)->count() > 0 ? collect($sc_list)->first()->buyer_id : '';
        if($elc_id && $amend_id){
            $amend_sc_list =  DB::table('contract_pi as cpi')
            ->leftJoin('cm_sales_contract as sc','cpi.cm_sales_contract_id','sc.id')
            ->select('cpi.id','cpi.code','sc.lc_contract_no as sc_no','sc.mr_buyer_b_id as buyer_id',
            DB::raw("(SELECT SUM(order_qty) FROM contract_pi_orders as amend WHERE amend.contract_pi_id = cpi.id) as qty"),
            DB::raw("(SELECT REPLACE(FORMAT(SUM(contract_value),2),',','') FROM contract_pi_orders as amend WHERE amend.contract_pi_id = cpi.id) as value"),DB::raw("false as checked"),'cpi.lock_status')
            ->where([['cpi.elc_id',$elc_id],['cpi.amend_id',$amend_id]])
            ->orderBy('cpi.id','asc')
            ->get();
            $sc_list = collect($sc_list)->merge($amend_sc_list);
        }
        $data->items = $sc_list;
        return response()->json($data);
    }

    public function file_list(string $search_text)
    {
        $file_list = DB::table('cm_file')
        ->select('id','file_no')
        ->where('file_no',"LIKE","%{$search_text}%")
        ->get();
        return response()->json($file_list);
    }


    public function lock_unlock_contract_pi(Request $request)
    {
        $data['status'] = 'error';
        try {
            $result = DB::table('contract_pi')->where('id',$request->id)->update(['lock_status' => 0,'status'=>2,'return_by'=>auth()->user()->id,'updated_at'=>date('Y-m-d H:i:s')]);
            if($result)
            {
                $data['status'] = 'success';
                $data['message'] = 'Unlocked successfully';
            }else{
                $data['message'] = 'Failed to unlock!';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
}

?>
