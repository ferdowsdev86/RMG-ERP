<?php
namespace App\Http\Controllers\Merch;

use Illuminate\Http\Request;
use App\Models\Merch\SubContract;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Inventory\MrOrderEntry;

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

        ->when(isset($request->type) && !empty($request->type),function($q) use ($request){
            $q->where('type',$request->type);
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
                    MrOrderEntry::whereIn('order_id',collect($request->order_list)->pluck('order_id')->all())->update(['sub_contract_status' => 1]);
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

    public function show(int $id)
    {
        $subContract = SubContract::findOrFail($id);
        $subContract->order_list = DB::table('sub_contract_orders as so')
        ->join('mr_order_entry as o','so.order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->join('mr_order_bom_other_costing as bom','o.order_id','bom.mr_order_entry_order_id')
        ->selectRaw("o.order_id,o.order_code,s.stl_id,s.stl_no,b.b_id,b.b_shortname,so.order_cm,so.order_qty,so.value")
        ->where('so.sub_contract_id',$id)
        ->get();
        return response()->json($subContract);
    }

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $subContract = SubContract::with('orders')->find($id);
            $subContract->update(collect($request->all())->except(['id','order_list','actions','created_by','updated_by','created_at','updated_at'])->merge(['updated_by' => auth()->user()->id])->all());
            if($subContract)
            {
                $oldOrders = collect($subContract->orders)->pluck('order_id')->all();
                $newOrders = collect($request->order_list)->pluck('order_id')->all();
                $removedOrders = array_diff($oldOrders,$newOrders);
                $orderList = [];
                foreach ($request->order_list as $key => $value) {
                    $orderList[$value['order_id']] = collect($value)->only(['order_qty','order_cm','value'])->all();
                }
                if(count($orderList) > 0)
                {
                    $subContract->orders()->sync($orderList);
                    MrOrderEntry::whereIn('order_id',$newOrders)->update(['sub_contract_status' => 1]);
                    if(count($removedOrders) > 0)
                    {
                        MrOrderEntry::whereIn('order_id',$removedOrders)->update(['sub_contract_status' => 0]);
                    }
                }
                $data['status'] = 'success';
                $data['message'] = 'Sub contract updated successfully';
            }else{
                $data['message'] = 'Failed to update sub contract';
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
        $orders = DB::table('mr_order_entry as o')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
        ->selectRaw("o.order_id,o.order_code,s.stl_id,s.stl_no,b.b_id,b.b_shortname,
        null as order_cm,o.order_qty,o.order_delivery_date,
        null as value")
        ->when($request->stl_no,function($q) use ($request){
            $q->where('s.stl_no','LIKE',"%".$request->stl_no."%");
        })
        ->when($request->order_code,function($q) use ($request){
            $q->where('o.order_code','LIKE',"%".$request->order_code."%");
        })
        ->when($request->from_date && $request->to_date,function($q) use ($request){
            $q->where('o.order_delivery_date',[$request->from_date,$request->to_date]);
        })
        ->where([['o.sub_contract_status','<>',1],['o.order_qty','>',0]])
        ->get();
        return response()->json($orders);
    }
}
