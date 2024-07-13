<?php
namespace App\Http\Controllers\Merch;

use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\SubContract;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Inventory\MrOrderEntry;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Merch\DebitNote;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Merch\SampleShipment;

class SampleShipmentController extends Controller
{
    public function index()
    {
        if(!auth()->user()->canany(['Sample Shipment']))
        {
            return $this->backWithError('You don\'t have permission to access this page');
        }
        $data['units']  = unit_by_id()->values();
        $data['buyers'] = buyer_by_id();
        return view('merch.sample-shipment.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = SampleShipment::when(isset($request->ss_no) && !empty($request->ss_no),function($q) use ($request){
            $q->where('ss_no','LIKE',"%{$request->ss_no}%");
        })
        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereIn('unit_id',$request->unit_id);
        })
        ->when(isset($request->buyer_id) && !empty($request->buyer_id),function($q) use ($request){
            $q->where('buyer_id',$request->buyer_id);
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
            $q->whereBetween('sample_date',[$request->from_date,$request->to_date]);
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

            $sampleShipment = SampleShipment::create(collect($request->all())->except(['id','order_list'])->merge(['created_by' => auth()->user()->id])->all());
            if($sampleShipment)
            {
                $orderList = [];
                if($request->type == 1)
                {
                    foreach ($request->order_list as $key => $value) {
                        $orderList[$value['po_id']] = collect($value)->only(['qty','fob','value','order_id'])->all();
                    }
                    if(count($orderList) > 0)
                    {
                        $sampleShipment->pos()->sync($orderList);
                        MrPurchaseOrder::whereIn('po_id',collect($request->order_list)->pluck('po_id')->all())->update(['ss_status' => 1]);
                    }
                }else{
                    foreach ($request->order_list as $key => $value) {
                        $orderList[$value['order_id']] = collect($value)->only(['qty','fob','value'])->all();
                    }
                    if(count($orderList) > 0)
                    {
                        $sampleShipment->orders()->sync($orderList);
                        MrOrderEntry::whereIn('order_id',collect($request->order_list)->pluck('order_id')->all())->update(['ss_status' => 1]);
                    }
                }

                $data['status'] = 'success';
                $data['message'] = 'Data has been save successfully';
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

    public function show(int $id)
    {
        $data = SampleShipment::findOrFail($id);
        if($data->type == 1)
        {
            $data->order_list = DB::table('sample_shipment_orders as so')
            ->join('mr_order_entry as o','so.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
            ->join('mr_purchase_order as po','so.po_id','po.po_id')
            ->join('mr_material_color as c','po.clr_id','c.clr_id')
            ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
            ->selectRaw("so.id,po.po_id,po.po_no,o.order_id,o.order_code,s.stl_id,s.stl_no,so.fob,so.qty,so.value,
            po.po_ex_fty as delivery_date,cnt.cnt_name,CONCAT_WS(' | ',c.clr_name,c.clr_code) as clr_name")
            ->where('so.sample_shipment_id',$id)
            ->get();
        }else{
            $data->order_list = DB::table('sample_shipment_orders as so')
            ->join('mr_order_entry as o','so.order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
            ->join('mr_order_bom_other_costing as bom','o.order_id','bom.mr_order_entry_order_id')
            ->selectRaw("so.id,o.order_id,o.order_code,s.stl_id,s.stl_no,so.fob,so.qty,so.value,o.order_delivery_date as delivery_date")
            ->where('so.sample_shipment_id',$id)
            ->get();
        }

        return response()->json($data);
    }

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $sampleShipment = SampleShipment::with('orders','pos')->find($id);
            $sampleShipment->update(collect($request->all())->except(['id','order_list','actions','created_by','updated_by','created_at','updated_at'])
            ->merge(['updated_by' => auth()->user()->id])->all());
            if($sampleShipment)
            {
                $orderList = [];
                if($request->type == 1)
                {
                    $oldOrders = collect($sampleShipment->pos)->pluck('po_id')->all();
                    $newOrders = collect($request->order_list)->pluck('po_id')->all();
                    $removedOrders = array_diff($oldOrders,$newOrders);
                    foreach ($request->order_list as $key => $value) {
                        $orderList[$value['po_id']] = collect($value)->only(['qty','fob','value','order_id'])->all();
                    }
                    if(count($orderList) > 0)
                    {
                        $sampleShipment->pos()->sync($orderList);
                        MrPurchaseOrder::whereIn('po_id',$newOrders)->update(['ss_status' => 1]);
                        if(count($removedOrders) > 0)
                        {
                            MrPurchaseOrder::whereIn('po_id',$removedOrders)->update(['ss_status' => 0]);
                        }
                    }
                }else{
                    $oldOrders = collect($sampleShipment->orders)->pluck('order_id')->all();
                    $newOrders = collect($request->order_list)->pluck('order_id')->all();
                    $removedOrders = array_diff($oldOrders,$newOrders);

                    foreach ($request->order_list as $key => $value) {
                        $orderList[$value['order_id']] = collect($value)->only(['order_qty','order_fob','value'])->all();
                    }
                    if(count($orderList) > 0)
                    {
                        $sampleShipment->orders()->sync($orderList);
                        MrOrderEntry::whereIn('order_id',$newOrders)->update(['ss_status' => 1]);
                        if(count($removedOrders) > 0)
                        {
                            MrOrderEntry::whereIn('order_id',$removedOrders)->update(['ss_status' => 0]);
                        }
                    }
                }


                $data['status'] = 'success';
                $data['message'] = 'Data has been updated successfully';
            }else{
                $data['message'] = 'Failed to update data';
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
        if($request->type == 1)
        {
            $data = DB::table('mr_purchase_order as po')
            ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
            ->join('mr_material_color as c','po.clr_id','c.clr_id')
            ->join('mr_country as cnt','po.po_delivery_country','cnt.cnt_id')
            ->selectRaw("po.po_id,po.po_no,o.order_id,o.order_code,s.stl_id,s.stl_no,po.po_ex_fty as delivery_date,
            cnt.cnt_name,CONCAT_WS(' | ',c.clr_name,c.clr_code) as clr_name,po.po_qty as qty,po.selling_fob as fob,REPLACE(FORMAT(po.selling_fob*po.po_qty,2),',','') as value")
            ->where([['o.mr_buyer_b_id',$request->b_id],['o.unit_id',$request->unit_id],['po.is_closed','<>',1],['po.ss_status','<>',1]])
            ->when($request->stl_no,function($q) use ($request){
                $q->where('s.stl_no','LIKE',"%".$request->stl_no."%");
            })
            ->when($request->order_code,function($q) use ($request){
                $q->where('o.order_code','LIKE',"%".$request->order_code."%");
            })
            ->when($request->po_no,function($q) use ($request){
                $q->where('po.po_no','LIKE',"%".$request->po_no."%");
            })
            ->when($request->from_date && $request->to_date,function($q) use ($request){
                $q->where('po.po_ex_fty',[$request->from_date,$request->to_date]);
            })
            ->get();
        }else{
            $data = DB::table('mr_order_entry as o')
            ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->join('mr_buyer as b','o.mr_buyer_b_id','b.b_id')
            ->join('mr_order_bom_other_costing as bom','o.order_id','bom.mr_order_entry_order_id')
            ->selectRaw("o.order_id,o.order_code,s.stl_id,s.stl_no,b.b_id,b.b_shortname,
            bom.agent_fob as fob,o.order_qty as qty,o.order_delivery_date,
            REPLACE(FORMAT(bom.agent_fob*o.order_qty,2),',','') as value")
            ->where([['o.mr_buyer_b_id',$request->b_id],['o.unit_id',$request->unit_id],['o.order_type',2]])
            ->when($request->stl_no,function($q) use ($request){
                $q->where('s.stl_no','LIKE',"%".$request->stl_no."%");
            })
            ->when($request->order_code,function($q) use ($request){
                $q->where('o.order_code','LIKE',"%".$request->order_code."%");
            })
            ->when($request->from_date && $request->to_date,function($q) use ($request){
                $q->where('o.order_delivery_date',[$request->from_date,$request->to_date]);
            })
            ->where([['o.ss_status','<>',1],['o.order_qty','>',0],['bom.agent_fob','>',0]])
            ->get();
        }

        return response()->json($data);
    }


}
