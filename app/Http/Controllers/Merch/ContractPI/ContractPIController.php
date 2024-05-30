<?php
namespace App\Http\Controllers\Merch\ContractPI;

use Illuminate\Http\Request;
use App\Models\Commercial\ELC;
use App\Models\Merch\ContractPI;
use Illuminate\Support\Facades\DB;
use App\Models\Commercial\ELCAmend;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\ExportEntryExcel;
use App\Http\Resources\Merchandise\ContractPIResources;

class ContractPIController extends Controller
{
    public function index()
    {
        $data['buyers'] = DB::table('mr_buyer')->select('b_id','b_shortname')->get();
        return view('merch.contract_pi.index',compact('data'));
    }

    public function getList(Request $request)
    {
        $data = DB::table('contract_pi AS a')
            ->select( 'a.*','e.elc_no','b.lc_contract_no','cf.file_no','c.b_shortname',
            DB::raw("CASE WHEN a.status = 0 THEN 'PENDING' WHEN a.status = 1 THEN 'SENT' ELSE 'RETURNED' END as status_label"),
            DB::raw("CASE WHEN a.lock_status = 0 THEN 'UNLOCKED' ELSE 'LOCKED' END as lock_status_label"))
            ->leftJoin('cm_sales_contract AS b', 'a.cm_sales_contract_id', 'b.id')
            ->leftJoin('mbmcomm.elc AS e', 'a.elc_id', 'e.id')
            ->leftJoin('mr_buyer AS c', 'b.mr_buyer_b_id', 'c.b_id')
            ->leftJoin('cm_file AS cf', 'b.file_no_id', 'cf.id')
            ->when($request->filled('sc_id'), function ($q) use ($request) {
                $q->where('a.cm_sales_contract_id', $request->sc_id);
            })
            ->when($request->filled('file_id'), function ($q) use ($request) {
                $q->where('b.file_no_id', $request->file_id);
            })
            ->when($request->filled('buyer_id'), function ($q) use ($request) {
                $q->where('b.mr_buyer_b_id', $request->buyer_id);
            })
            ->when($request->filled('code'), function ($q) use ($request) {
                $q->where('a.code', 'LIKE',"%{$request->code}%");
            })
            ->when($request->filled('lc_code'), function ($q) use ($request) {
                $q->where('a.lc_code', 'LIKE',"%{$request->lc_code}%");
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('b.lc_contract_no', 'like', "%{$request->search}%")
                    ->orWhere('cf.file_no', 'like', "%{$request->search}%")
                    ->orWhere('c.b_shortname', 'like', "%{$request->search}%")
                    ->orWhere('a.code', 'like', "%{$request->search}%")
                    ->orWhere('e.elc_no', 'like', "%{$request->search}%");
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
            $collection = collect($request->all())->only(["code","cm_sales_contract_id","cm_sales_contract_amend_id","contract_amend_value","lc_value"])->merge(['created_by'=>auth()->user()->id])->all();
            $contract_pi = ContractPI::create($collection);
            if($contract_pi)
            {
                $orders = [];
                foreach ($request->orders as $value) {
                    $orders[$value['order_id']] = collect($value)->except(['stl_no'])->merge(['contract_pi_id'=>$contract_pi->id])->all();
                }
                $contract = ContractPI::with('orders')->findOrFail($contract_pi->id);
                $contract->orders()->sync($orders);
                $data['type'] = 'success';
                $data['message'] = "Data saved successfully";
            }else{
                $data['message'] = "Failed to save data!";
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
            $contract_pi = ContractPI::with('orders')->findOrFail($id);
            $collection = collect($request->all())->only(["code","lc_value"])->merge(['updated_by'=>auth()->user()->id])->all();
            $contract_pi->update($collection);
            if($contract_pi)
            {
                $orders = [];
                foreach ($request->orders as $value) {
                    $orders[$value['order_id']] = collect($value)->except(['stl_no','id'])->merge(['contract_pi_id'=>$id])->all();
                }
                $contract_pi->orders()->sync($orders);
                $data['type'] = 'success';
                $data['message'] = "Data updated successfully";
            }else{
                $data['message'] = "Failed to update data!";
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
        $master = DB::table('contract_pi AS a')
            ->select( 'a.*','e.elc_no','e.elc_date','b.lc_contract_no','cf.file_no','c.b_shortname',DB::raw("CASE WHEN a.status = 0 THEN 'PENDING' ELSE 'SENT' END as status_label"))
            ->leftJoin('cm_sales_contract AS b', 'a.cm_sales_contract_id', 'b.id')
            ->leftJoin('mr_buyer AS c', 'b.mr_buyer_b_id', 'c.b_id')
            ->leftJoin('cm_file AS cf', 'b.file_no_id', 'cf.id')
            ->leftJoin('mbmcomm.elc AS e', 'a.elc_id', 'e.id')
            ->where('a.id',$id)
            ->first();
        $master->orders = DB::table('contract_pi_orders as o')
        ->leftJoin('mr_style as s','o.stl_id','s.stl_id')
        ->select('o.*','s.stl_no')
        ->where('contract_pi_id',$id)
        ->get();

        return response()->json($master);
    }

    public function send_to_commercial(int $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $contract = ContractPI::find($id);
            if($contract->update(['status'=>1,'lock_status' => 1,'updated_by'=>auth()->user()->id]))
            {
                if($contract->elc_id)
                {
                    $contract_pi_orders = (DB::table('contract_pi_orders as cpo')
                    ->join('contract_pi as cp','cpo.contract_pi_id','cp.id')
                    ->where('cp.elc_id',$contract->elc_id)
                    ->select('cp.amend_id','cpo.order_qty','cpo.contract_value')
                    ->get())->groupBy('amend_id')->map(function($q){
                        return (object)[
                            'total_qty' => collect($q)->sum('order_qty'),
                            'total_value' => number_format(collect($q)->sum('contract_value'),2,'.',''),
                        ];
                    });
                    ELC::findOrFail($contract->elc_id)->update(['total_qty'=> (int) collect($contract_pi_orders)->sum('total_qty'),'total_value'=> number_format(collect($contract_pi_orders)->sum('total_value'),2,'.','')]);

                    foreach ($contract_pi_orders as $key => $value) {
                        ELCAmend::findOrFail($key)->update(['total_qty'=> $value->total_qty,'total_value'=> $value->total_value]);
                    }
                }
                $data['type'] = 'success';
                $data['message'] = "Sent successfully";
            }else{
                $data['message'] = "Failed to send!";
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function sales_contract_list(Request $request)
    {
        $search_text = $request->search_text;
        $sc_list = DB::table('cm_sales_contract as sc')
        ->select('sc.id','sc.lc_contract_no',
        DB::raw("(SELECT amend.id FROM cm_sales_contract_amend as amend WHERE amend.cm_sales_contract_id = sc.id AND amend.lock_status = 1 ORDER BY id DESC LIMIT 1) as amend_id"),
        DB::raw("(SELECT amend.contract_value FROM cm_sales_contract_amend as amend WHERE amend.cm_sales_contract_id = sc.id AND amend.lock_status = 1 ORDER BY id DESC LIMIT 1) as contract_amend_value")
        )
        ->where('sc.lc_contract_no',"LIKE","%{$search_text}%")
        ->get();
        return response()->json($sc_list);
    }

    public function file_list(string $search_text)
    {
        $file_list = DB::table('cm_file')
        ->select('id','file_no')
        ->where('file_no',"LIKE","%{$search_text}%")
        ->get();
        return response()->json($file_list);
    }

    public function sales_contract_order_list(int $amend_id)
    {
        // $sc_amend = DB::table('cm_sales_contract_amend')->where('id',$amend_id)->first();
        // $latest_amend = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$sc_amend->cm_sales_contract_id)->orderByDesc('id')->first();

        $sc_list = DB::table('cm_sales_contract_order as sco')
        ->leftJoin('mr_order_entry as o','sco.mr_order_entry_order_id','o.order_id')
        ->where('sco.cm_sales_contract_amend_id',$amend_id)
        ->select('o.order_id','o.order_code', 'o.lsa_status','sco.order_qty','sco.order_fob','sco.contract_fob','sco.contract_value','sco.stl_id','sco.stl_no','sco.destination')
        ->whereIn('sco.order_type',[1,3])
        ->get();

        $order_ids = DB::table('contract_pi_orders')->whereIn('order_id',collect($sc_list)->pluck('order_id')->unique()->all())->pluck('order_id');

        $sc_list = collect($sc_list)->whereNotIn('order_id',$order_ids)->all();

        return response()->json($sc_list);
    }
}

?>
