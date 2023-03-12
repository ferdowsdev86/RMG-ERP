<?php
namespace App\Http\Controllers\Merch\ContractPI;

use Illuminate\Http\Request;
use App\Models\Merch\ContractPI;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\ExportEntryExcel;
use App\Http\Resources\Merchandise\ContractPIResources;

class ContractPIController extends Controller
{
    public function index()
    {
        return view('merch.contract_pi.index');
    }

    public function listDataGet(Request $request)
    {
        $data = DB::table('contract_pi AS a')
            ->select( 'a.*','b.lc_contract_no','cf.file_no')
            ->leftJoin('cm_sales_contract AS b', 'a.cm_sales_contract_id', 'b.id')
            ->leftJoin('cm_file AS cf', 'b.file_no_id', 'cf.id')
            ->when($request->filled('cm_sales_contract_id'), function ($q) use ($request) {
                $q->where('a.cm_sales_contract_id', $request->cm_sales_contract_id);
            })
            ->when($request->filled('file_no_id'), function ($q) use ($request) {
                $q->where('b.file_no_id', $request->file_no_id);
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
                    ->orWhere('a.code', 'like', "%{$request->search}%")
                    ->orWhere('a.lc_code', 'like', "%{$request->search}%");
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

    public function sales_contract_list(string $search_text)
    {
        $sc_list = DB::table('cm_sales_contract as sc')
        ->select('sc.id','sc.lc_contract_no',DB::raw("(SELECT amend.id FROM cm_sales_contract_amend as amend WHERE amend.cm_sales_contract_id = sc.id AND amend.lock_status = 1 ORDER BY id DESC LIMIT 1) as amend_id"))
        ->where('sc.lc_contract_no',"LIKE","%{$search_text}%")
        ->get();
        return response()->json($sc_list);
    }

    public function sales_contract_order_list(int $amend_id)
    {
        $sc_list = DB::table('cm_sales_contract_order as sco')
        ->leftJoin('mr_order_entry as o','sco.mr_order_entry_order_id','o.order_id')
        ->where('sco.cm_sales_contract_amend_id',$amend_id)
        ->select('o.order_id','o.order_code','sco.order_qty','sco.order_fob','sco.contract_fob','sco.contract_value','sco.stl_id')
        ->whereIn('order_type',[1,3])
        ->get();

        $order_ids = DB::table('contract_pi_orders')->whereIn('oder_id',collect($sc_list)->pluck('order_id')->unique()->all())->pluck('order_id');

        $sc_list = collect($sc_list)->whereNotIn('order_id',$order_ids);

        return response()->json($sc_list);
    }
}

?>
