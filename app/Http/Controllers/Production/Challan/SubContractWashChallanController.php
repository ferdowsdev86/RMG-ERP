<?php
namespace App\Http\Controllers\Production\Challan;

use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\Merch\SubContract;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Production\SubContractWash;
use App\Models\Production\SubContractWashPo;
use App\Models\Production\SubContractFactory;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;

class SubContractWashChallanController extends Controller
{
    public function index()
    {
        $data['units'] = Unit::select('hr_unit_id','hr_unit_name','hr_unit_short_name','hr_unit_address','hr_unit_logo','hr_unit_telephone')->whereIn('hr_unit_id',[8,17])->get();
        return view('production.sub-contract-wash.index',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = SubContractWash::with(['creator'])
        ->when(isset($request->code) && !empty($request->code),function($q) use ($request){
            $q->where('code','LIKE',"%{$request->code}%");
        })
        ->when(isset($request->wash_unit_id) && !empty($request->wash_unit_id),function($q) use ($request){
            $q->whereIn('wash_unit_id',$request->wash_unit_id);
        })
        ->when(isset($request->scf_id) && !empty($request->scf_id),function($q) use ($request){
            $q->where('scf_id',$request->scf_id);
        })
        ->when(isset($request->type) && !empty($request->type),function($q) use ($request){
            $q->where('type',$request->type);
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

            $code = ($request->type == 2 ? 'WR-' : 'WS-').date('ym').'0001';
            $lastCode = SubContractWash::where('code','LIKE',($request->type == 2 ? 'WR-' : 'WS-').date('ym')."%")->orderByDesc('id')->value('code');
            if($lastCode)
            {
                $prefix = ($request->type == 2 ? 'WR-' : 'WS-').date('ym');
                $codeExplode = explode($prefix,$lastCode);
                $code = $prefix.(str_pad($codeExplode[1]+1, (5-strlen((int) $codeExplode[1]+1)), "0", STR_PAD_LEFT));
            }
            if($request->scf_id)
            {
                $scf_id = $request->scf_id;
            }else{
                $scf_id = SubContractFactory::create(['name' => $request->factory_name,'address'=>$request->address,'created_by' => auth()->user()->id])->id;
            }
            $subContract = SubContractWash::create(collect($request->all())->except(['id','po_list','factory_name','scf_id','address'])
            ->merge(['code'=>$code,'scf_id' => $scf_id,'created_by' => auth()->user()->id])->all());
            if($subContract)
            {
                $dateTime = date('Y-m-d H:i:s');
                $keysToRemove = ['rcvd_qty','sent_qty','alert_qty','gkey'];
                $poList = collect($request->po_list)->where('qty','>',0)->map(function($q) use ($subContract,$dateTime,$keysToRemove){
                    $q['sub_contract_wash_id'] = $subContract->id;
                    $q['created_at'] = $dateTime;
                    $q = array_diff_key($q, array_flip($keysToRemove));
                    return $q;
                })->all();
                if(count($poList) > 0)
                {
                    SubContractWashPo::insert($poList);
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
            if($request->scf_id)
            {
                $scf_id = $request->scf_id;
            }else{
                $scf_id = SubContractFactory::create(['name' => $request->factory_name,'address'=>$request->address,'created_by' => auth()->user()->id])->id;
            }
            $subContract = SubContractWash::find($id)->update(collect($request->all())
            ->except(['id','po_list','factory_name','scf_id','address','code',
            'actions','created_by','updated_by','created_at','updated_at','creator'])
            ->merge(['scf_id' => $scf_id,'updated_by' => auth()->user()->id])->all());
            if($subContract)
            {
                $dateTime = date('Y-m-d H:i:s');
                $keysToRemove = ['rcvd_qty','sent_qty','alert_qty','gkey','updated_at','created_at','id'];
                $poList = collect($request->po_list)->where('qty','>',0)->map(function($q) use ($id,$dateTime,$keysToRemove){
                    $q['sub_contract_wash_id'] = $id;
                    $q['created_at'] = $dateTime;
                    $q = array_diff_key($q, array_flip($keysToRemove));
                    return $q;
                })->all();
                if(count($poList) > 0)
                {
                    SubContractWashPo::where('sub_contract_wash_id',$id)->delete();
                    SubContractWashPo::insert($poList);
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

    public function show(int $id)
    {
        $subContractWash = SubContractWash::with(['po_list','creator'])->findOrFail($id);
        if($subContractWash->type == 1)
        {
            $poData = collect(DB::table('mbm_production.sub_contract_wash_po as scwp')
            ->join('mbm_production.sub_contract_washes as scw','scwp.sub_contract_wash_id','scw.id')
            ->selectRaw("scw.type,scwp.buyer,scwp.item,scwp.style,scwp.color,scwp.wash_category,scwp.qty,CONCAT_WS('_',scwp.buyer,scwp.style,scwp.color) as gkey")
            ->where([['scw.wash_unit_id',$subContractWash->wash_unit_id],['scw.scf_id',$subContractWash->scf_id],['scw.id','<>',$id]])
            ->get())->groupBy('gkey')->map(function($q,$gkey){
                $data = $q->first();
                $rcvd_qty = $q->where('type',2)->sum('qty');
                $sent_qty = $q->where('type',1)->sum('qty');
                $qty = ($rcvd_qty ?? 0) - ($sent_qty ?? 0);
                return (Object)[
                    'rcvd_qty' => $rcvd_qty,
                    'sent_qty' => $sent_qty,
                    'alert_qty' => $qty,
                    'gkey' => $gkey
                ];
            })->keyBy('gkey');
            // dd($poData);
            $subContractWash->po_list = collect($subContractWash->po_list)->map(function($q) use ($poData){
                $gkey = $q->buyer.'_'.$q->style.'_'.$q->color;
                $q->rcvd_qty = $poData[$gkey]->rcvd_qty;
                $q->sent_qty = $poData[$gkey]->sent_qty;
                $q->alert_qty = $poData[$gkey]->alert_qty;
                $q->gkey = $gkey;
                unset($q->created_at);
                unset($q->updated_at);
                return $q;
            })->values();
        }

        return response()->json($subContractWash);
    }

    public function poList(Request $request)
    {
        $data = collect(DB::table('mbm_production.sub_contract_wash_po as scwp')
        ->join('mbm_production.sub_contract_washes as scw','scwp.sub_contract_wash_id','scw.id')
        ->selectRaw("scw.type,scwp.buyer,scwp.item,scwp.style,scwp.color,scwp.wash_category,scwp.qty,CONCAT_WS('_',scwp.buyer,scwp.style,scwp.color) as gkey")
        ->where([['scw.wash_unit_id',$request->wash_unit_id],['scw.scf_id',$request->scf_id]])
        ->get())->groupBy('gkey')->map(function($q,$gkey){
            $data = $q->first();
            $rcvd_qty = $q->where('type',2)->sum('qty');
            $sent_qty = $q->where('type',1)->sum('qty');
            $qty = ($rcvd_qty ?? 0) - ($sent_qty ?? 0);
            return (Object)[
                'buyer' => $data->buyer,
                'item' => $data->item,
                'style' => $data->style,
                'color' => $data->color,
                'wash_category' => $data->wash_category,
                'rcvd_qty' => $rcvd_qty,
                'sent_qty' => $sent_qty,
                'qty' => $qty,
                'alert_qty' => $qty,
                'gkey' => $gkey
            ];
        })->where('qty','>',0)->values();
        return response()->json($data);
    }

    public function factories()
    {
        $factories = SubContractFactory::select('id','name','address')->get();
        return response()->json($factories);
    }
}
