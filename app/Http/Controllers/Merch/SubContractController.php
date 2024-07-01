<?php
namespace App\Http\Controllers\Merch;

use Illuminate\Http\Request;
use App\Models\Merch\SubContract;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SubContractController extends Controller
{
    public function index()
    {
        if(!auth()->user()->canany(['Sub Contract']))
        {
            return $this->backWithError('You don\'t have permission to access this page');
        }
        $data['units'] = unit_by_id()->values();
        $data['unit_wise_lines'] = DB::table('hr_line')->select('hr_line_id','hr_line_name','hr_line_unit_id')->where('contract_status',1)->get();
        $data['suppliers'] = supplier_by_id();
        return view('merch.sub-contract.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = SubContract::when(isset($request->contract_no) && !empty($request->contract_no),function($q) use ($request){
            $q->where('contract_no','LIKE',"%{$request->contract_no}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereIn('unit_id',$request->unit_id);
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->where('supplier_id',$request->supplier_id);
        })
        ->when(isset($request->cb_id) && !empty($request->cb_id),function($q) use ($request){
            $q->where('cb_id',$request->cb_id);
        })
        ->when(isset($request->status) && !empty($request->status),function($q) use ($request){
            $q->where('status',$request->status);
        })
        ->when(isset($request->from_contract_date) && !empty($request->from_contract_date) && isset($request->to_contract_date) && !empty($request->to_contract_date),function($q) use ($request){
            $q->whereBetween('contract_date',[$request->from_contract_date,$request->to_contract_date]);
        })
        ->when(isset($request->from_expiry_date) && !empty($request->from_expiry_date) && isset($request->to_expiry_date) && !empty($request->to_expiry_date),function($q) use ($request){
            $q->whereBetween('expiry_date',[$request->from_expiry_date,$request->to_expiry_date]);
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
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
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            
            $subContract = SubContract::create(collect($request->all())->except(['id','order_list'])->merge(['created_by' => auth()->user()->id])->all());
            if($subContract)
            {
                $orderList = [];
                foreach ($request->order_list as $key => $value) {
                    $orderList[$value['order_id']] = collect($value)->only(['order_qty','order_cm','value'])->all();
                }
                if(count($orderList) > 0)
                {
                    $subContract->orders()->sync($orderList);
                }
                $data['status'] = 'success';
                $data['message'] = 'Sub contract created successfully';
            }else{
                $data['message'] = 'Failed to create sub contract';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function orderList(Request $request)
    {
        $searchText = $request->search_text;
        $orders = DB::table('mr_order_entry as o')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->join('mr_order_bom_other_costing as bom','o.order_id','bom.mr_order_entry_order_id')
        ->selectRaw("o.order_id,o.order_code,s.stl_id,s.stl_no,b.b_id,b.b_shortname,bom.cm as order_cm,o.order_qty,REPLACE(FORMAT(o.order_qty * bom.cm,2),',','') as value")
        ->where('o.order_code','LIKE',"%{$searchText}%")
        ->get();
        return response()->json($orders);
    }
}
