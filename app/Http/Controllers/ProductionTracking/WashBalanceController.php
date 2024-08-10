<?php
namespace App\Http\Controllers\ProductionTracking;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Production\WashBalance;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class WashBalanceController extends Controller
{
    public function index()
    {
        $data['units'] = Unit::select('hr_unit_id','hr_unit_name','hr_unit_short_name')->whereIn('hr_unit_id',[1,2,3,8,17])->get();
        return view('production.wash-balance.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = WashBalance::with(['creator'])
        ->when(isset($request->code) && !empty($request->code),function($q) use ($request){
            $q->where('code','LIKE',"%{$request->contract_no}%");
        })
        ->when(isset($request->wash_unit_id) && !empty($request->wash_unit_id),function($q) use ($request){
            $q->whereIn('wash_unit_id',$request->wash_unit_id);
        })
        ->when(isset($request->factory_unit_id) && !empty($request->factory_unit_id),function($q) use ($request){
            $q->where('factory_unit_id',$request->factory_unit_id);
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
            $q->whereBetween('date',[$request->from_date,$request->to_date]);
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
            // dd($request->all());
            $code = 'WB-'.date('ymdHis').rand(11,99);
            $washBalance = WashBalance::create(collect($request->all())->except(['id','po_list'])->merge(['code'=>$code,'created_by' => auth()->user()->id])->all());
            if($washBalance)
            {
                $poList = [];
                foreach ($request->po_list as $key => $value) {
                    if(!empty($value['send_qty']) || !empty($value['rcvd_qty']))
                    {
                        $poList[$value['po_id']] = collect($value)->only(['send_qty','rcvd_qty'])->all();
                    }
                }
                if(count($poList) > 0)
                {
                    $washBalance->wash_balance_childs()->sync($poList);
                }
                $data['status'] = 'success';
                $data['message'] = 'Data has been saved successfully';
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

    public function update(int $id,Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $washBalance = WashBalance::with('wash_balance_childs')->findOrFail($id);
            $washBalance->update(collect($request->all())->except(['id','po_list','actions','created_by','updated_by','created_at','updated_at','creator'])
            ->merge(['updated_by' => auth()->user()->id])->all());
            if($washBalance)
            {
                $poList = [];
                foreach ($request->po_list as $key => $value) {
                    if($value['send_qty'] > 0 || $value['rcvd_qty'] > 0 )
                    {
                        $poList[$value['po_id']] = collect($value)->only(['send_qty','rcvd_qty'])->all();
                    }
                }
                if(count($poList) > 0)
                {
                    $washBalance->wash_balance_childs()->sync($poList);
                }
                $data['status'] = 'success';
                $data['message'] = 'Data has been updated successfully';
            }else{
                $data['message'] = 'Failed to updated data';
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
        $washBalance = WashBalance::findOrFail($id);
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $poData = DB::table('mbm_production.wash_balance_childs as wbc')
        ->join('mr_purchase_order as po','wbc.po_id','po.po_id')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
        ->join('mr_material_color as mc','po.clr_id','mc.clr_id')
        ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,o.order_code,s.stl_no,o.mr_buyer_b_id as buyer_id,
        o.unit_id,c.cnt_name,mc.clr_name,po.po_qty,CONCAT_WS('-', s.stl_id, o.order_id, po.po_id, mc.clr_id) as grp_key,wbc.send_qty,wbc.rcvd_qty")
        ->where('wbc.wash_balance_id',$id)
        ->get();
        $poIds = collect($poData)->pluck('po_id')->unique()->all();
        $washAllProductionData = DB::table('daily_productions as d')
        ->select('d.stl_id', 'd.order_id', 'd.po_id', 'd.clr_id', 'd.prod_qty','d.rewash_qty','d.status','d.prod_date',
        DB::raw("CONCAT_WS('-', d.stl_id, d.order_id, d.po_id, d.clr_id) as grp_key"))
        ->where([['d.prod_unit_id', $washBalance->wash_unit_id],['d.mr_operation_type_id', 9]])
        ->whereIn('d.po_id',$poIds)
        ->where('d.prod_date','<=',$washBalance->date)
        ->get()
        ->groupBy('grp_key');

        $washBalance->po_list = collect($poData)->map(function($q) use ($units,$buyers,$washAllProductionData,$washBalance){
            $q->unit = $units[$q->unit_id] ?? null;
            $q->buyer = $buyers[$q->buyer_id] ?? null;
            $q->current_rcvd_qty = isset($washAllProductionData[$q->grp_key]) ? collect($washAllProductionData[$q->grp_key])->where('status','In')->where('prod_date','<=',$washBalance->date)->sum('prod_qty') - collect($washAllProductionData[$q->grp_key])->where('status','In')->where('prod_date','<=',$washBalance->date)->sum('rewash_qty') : 0;
            $q->current_send_qty = isset($washAllProductionData[$q->grp_key]) ? collect($washAllProductionData[$q->grp_key])->where('status','Out')->where('prod_date','<=',$washBalance->date)->sum('prod_qty') - collect($washAllProductionData[$q->grp_key])->where('status','Out')->where('prod_date','<=',$washBalance->date)->sum('rewash_qty') : 0;
            return $q;
        });
        return response()->json($washBalance);
    }

    public function poList(Request $request)
    {
        $stl_no = $request->stl_no ?? null;
        $po_no = $request->po_no ?? null;
        $clr_name = $request->clr_name ?? null;
        $from_date = $request->from_date ?? null;
        $to_date = $request->to_date ?? null;
        $date = $request->date;
        $buyers = DB::table('mr_buyer')->pluck('b_shortname','b_id')->toArray();
        $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $poData = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->join('mr_style as s','o.mr_style_stl_id','s.stl_id')
        ->join('mr_country as c','po.po_delivery_country','c.cnt_id')
        ->join('mr_material_color as mc','po.clr_id','mc.clr_id')
        ->selectRaw("po.po_id,po.po_no,po.po_ex_fty,o.order_code,s.stl_no,o.mr_buyer_b_id as buyer_id,
        o.unit_id,c.cnt_name,mc.clr_name,po.po_qty,CONCAT_WS('-', s.stl_id, o.order_id, po.po_id, mc.clr_id) as grp_key")
        ->when($stl_no,function($q) use ($stl_no){
            $q->where('s.stl_no','LIKE',"%{$stl_no}%");
        })
        ->when($po_no,function($q) use ($po_no){
            $q->where('po.po_no','LIKE',"%{$po_no}%");
        })
        ->when($clr_name,function($q) use ($clr_name){
            $q->where('mc.clr_name','LIKE',"%{$clr_name}%");
        })
        ->when($from_date && $to_date,function($q) use ($from_date,$to_date){
            $q->whereBetween('po.po_ex_fty',[$from_date,$to_date]);
        })
        ->get();
        $poIds = collect($poData)->pluck('po_id')->unique()->all();
        $washAllProductionData = DB::table('daily_productions as d')
        ->select('d.stl_id', 'd.order_id', 'd.po_id', 'd.clr_id', 'd.prod_qty','d.rewash_qty','d.status','d.prod_date',
        DB::raw("CONCAT_WS('-', d.stl_id, d.order_id, d.po_id, d.clr_id) as grp_key"))
        ->where([['d.prod_unit_id', $request->wash_unit_id],['d.mr_operation_type_id', 9]])
        ->whereIn('d.po_id',$poIds)
        ->where('d.prod_date','<=',$date)
        ->get()
        ->groupBy('grp_key');

        $data = collect($poData)->map(function($q) use ($units,$buyers,$washAllProductionData,$date){
            $q->unit = $units[$q->unit_id] ?? null;
            $q->buyer = $buyers[$q->buyer_id] ?? null;
            $q->current_rcvd_qty = isset($washAllProductionData[$q->grp_key]) ? collect($washAllProductionData[$q->grp_key])->where('status','In')->where('prod_date','<=',$date)->sum('prod_qty') - collect($washAllProductionData[$q->grp_key])->where('status','In')->where('prod_date','<=',$date)->sum('rewash_qty') : 0;
            $q->current_send_qty = isset($washAllProductionData[$q->grp_key]) ? collect($washAllProductionData[$q->grp_key])->where('status','Out')->where('prod_date','<=',$date)->sum('prod_qty') - collect($washAllProductionData[$q->grp_key])->where('status','Out')->where('prod_date','<=',$date)->sum('rewash_qty') : 0;
            $q->rcvd_qty = '';
            $q->send_qty = '';
            return $q;
        });
        return response()->json($data);
    }
}
