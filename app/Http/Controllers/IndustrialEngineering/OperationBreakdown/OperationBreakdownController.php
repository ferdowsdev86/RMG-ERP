<?php

namespace App\Http\Controllers\IndustrialEngineering\OperationBreakdown;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\MachineInventory\OperationBreakdownChild;
use App\Models\MachineInventory\OperationBreakdownMaster;

class OperationBreakdownController extends Controller
{

    public function index()
    {
         return view('industrial_engineering.operation-breakdown.index');
    }

    public function attributes()
    {   $result['type'] = 'error';
        try {
                $data['operationPartList'] = DB::table('mbm_ie.operation_part_list')->distinct()->orderBy('name','ASC')->get();
                $data['hr_units'] = collect(DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id',[1,2,3])->get())->whereIn('hr_unit_id', auth()->user()->unit_permissions())->values();

                $data['lines'] = DB::table('hr_line as l')
                                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                                ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
                                ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit, u.hr_unit_id ")
                                ->where('l.hr_line_unit_id', '<>', 5)
                                ->where('l.opr_id', 2)
                                ->orderBy('l.hr_line_floor_id')
                                ->orderBy('l.hr_line_id')
                                ->get()
                                ->groupBy('hr_unit_id');
                $data['buyers'] = collect(buyer_by_id())->map(function ($buyer) {
                    return collect($buyer)->only(['b_id', 'b_name']);
                })->values();
                $data['pressure_foots'] = DB::table('mbm_ie.pressure_foots')->select('id', 'name')->orderBy('id','ASC')->get();
                $data['folders'] = DB::table('mbm_ie.folders')->select('id', 'name')->orderBy('id','ASC')->get();
                $data['guides'] = DB::table('mbm_ie.guides')->select('id', 'name')->orderBy('id','ASC')->get();
                // $data['machineList'] = DB::table('mbm_ie.machine_library')->distinct()->orderBy('machine_full_name','ASC')->get();
                $result['values'] = $data;
                $result['type'] = 'success';
            } catch (\Exception $e) {
                $result['message'] = $e->getMessage();
            }
        return response()->json($result);
    }

    public function indexList(Request $request)
    {
        $query = DB::table('mbm_ie.operation_breakdown_master AS obm')
            ->join('hr_unit as u','obm.hr_unit_id','u.hr_unit_id')
            ->join('mr_style as s','obm.style_id','s.stl_id')
            ->leftJoin('mr_season as se','s.mr_season_Se_id','se.se_id')
            ->join('mr_buyer as b','s.mr_buyer_b_id','b.b_id')
            ->join('hr_line as l','obm.line_id','l.hr_line_id')
            ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
            ->selectRaw("obm.*,u.hr_unit_short_name as unit_name,s.stl_no,se.se_name,b.b_name,l.hr_line_name,CONCAT(l.hr_line_name,' (',f.hr_floor_name,')') as line_name")
            ->whereIn('obm.hr_unit_id', auth()->user()->unit_permissions())
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('u.hr_unit_short_name', 'like', $searchValue)
                        ->orWhere('s.stl_no', 'like', $searchValue)
                        ->orWhere('se.se_name', 'like', $searchValue)
                        ->orWhere('b.b_name', 'like', $searchValue)
                        ->orWhere('l.hr_line_name', 'like', $searchValue)
                        ->orWhere('f.hr_floor_name', 'like', $searchValue);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);

                        if (!empty($value)) {
                            switch ($name) {
                                case 'hr_unit_id':
                                    $q->where('obm.hr_unit_id',$value);
                                    break;
                                case 'stl_no':
                                    $q->where('s.stl_no','like', "%{$value}%");
                                    break;
                                case 'b_name':
                                    $q->where('b.b_name','like', "%{$value}%");
                                    break;
                                case 'hr_line_name':
                                    $q->where('l.hr_line_name','like', "%{$value}%");
                                    break;
                                default:
                                    $q->where($name, 'like', "%{$value}%");
                                    break;
                            }
                        }
                    }
                }
            })
            ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) {
                $q->orderByDesc('obm.id');
            });
            if ($request->per_page == 'All' && $query->count() > 0) {
                $per_page = $query->count();
            } else if ($request->per_page == 'All' && $query->count() == 0) {
                $per_page = 1;
            } else {
                $per_page = $request->per_page;
            }
            $results = $query->paginate($per_page);
            return new QueryBuilderBaseDataTableCollection($results);

    }

    public function store(Request $request)
    {
        $data['status'] = 'error';
        $data['message'] = 'Failed';
        DB::beginTransaction();
        try {
            $opr_brk_master = OperationBreakdownMaster::create(collect($request->all())->except(['style_qty','operationLists'])->merge([
                'created_by' => auth()->user()->id
            ])->all());
            if($opr_brk_master)
            {
                $opr_brk_child = [];
                foreach ($request->operationLists as $part) {
                    foreach ($part['operations'] as  $value) {
                        $opr_brk_child[] = collect($value)->except(['sl','operation_name','machine_name','folder_name','guide_name','pf_name','part_name'])->merge(['part_id' => $part['part_id'],'obm_id' => $opr_brk_master->id])->all();
                    }
                }
                $childInserted   = OperationBreakdownChild::insert($opr_brk_child);
                $data['status']  = 'success';
                $data['message'] = 'Data has been saved';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(int $id, Request $request)
    {
        
        $data['status'] = 'error';
        $data['message'] = 'Failed';
        DB::beginTransaction();
        try {
            $opr_brk_master = OperationBreakdownMaster::findOrFail($id)->update(collect($request->all())->except(['id','style_qty','operationLists'])->merge([
                'created_by' => auth()->user()->id
            ])->all());
            if($opr_brk_master)
            {
                foreach ($request->operationLists as $part) {
                    foreach ($part['operations'] as  $value) {
                        if(isset($value['id']) && !empty($value['id']))
                        {
                            OperationBreakdownChild::findOrFail($value['id'])->update(collect($value)->except(['sl','id','operation_name','machine_name','part_name','created_at','updated_at','folder_name','guide_name','pf_name','part_name'])->all());
                        }else{
                            OperationBreakdownChild::create( collect($value)->except(['sl','id','operation_name','machine_name','part_name','created_at','updated_at','folder_name','guide_name','pf_name','part_name'])->merge(['part_id' => $part['part_id'],'obm_id' => $id])->all());
                        }
                    }
                }
                $data['status']  = 'success';
                $data['message'] = 'Data has been updated';
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function show(int $id)
    {
        $sl = 0;
        $operations = DB::table('mbm_ie.operation_breakdown_child as obc')
        ->join('mbm_ie.operation_part_list as opl','obc.part_id','opl.id')
        ->join('mbm_ie.operation_libraries as ol','obc.operation_id','ol.id')
        ->join('mbm_ie.machine_library as ml','obc.mc_id','ml.id')
         ->leftJoin('mbm_ie.pressure_foots AS pf', 'pf.id', 'obc.pf_id')
        ->leftJoin('mbm_ie.folders AS f', 'f.id', 'obc.folder_id')
        ->leftJoin('mbm_ie.folders AS g', 'g.id', 'obc.guide_id')
        ->selectRaw("obc.*,opl.name as part_name,ol.operation_name,ml.machine_short_name as machine_name, pf.name as pf_name,f.name as folder_name, g.name as guide_name")
        ->where('obc.obm_id',$id)
        ->orderBy('obc.id','asc')
        ->get();

        $data['operations'] = $operations->groupBy('part_id')->map(function($q,$part_id) use (&$sl){
            $part = (Object)[];
            $part->part_id = (string) $part_id;
            $part->part_name = $q->first()->part_name;
            $part->operations = $q->sortBy('id')->map(function($o) use (&$sl){
                $sl++;
                $o->sl = $sl;
                return $o;
            })->values();
            return $part;
        })->values();
        $op_machine_data = $operations->whereNotIn('mc_id',[59,60])->groupBy('mc_id')->map(function($m){
            $mc = (Object)[];
            $mc->name = $m->first()->machine_name;
            $mc->total = (int) round($m->sum('op'));
            return $mc;
        })->sortBy('mc_id')->values();
        $hp_machine_data = $operations->whereIn('mc_id',[59,60])->groupBy('mc_id')->map(function($m){
            $mc = (Object)[];
            $mc->name = $m->first()->machine_name;
            $mc->total = (int) round($m->sum('hp'));
            return $mc;
        })->sortBy('mc_id')->values();
        $merged = collect($op_machine_data)->merge($hp_machine_data)->values();
        $chunks = [[], [], []];

        foreach ($merged as $index => $item) {
            $chunks[$index % 3][] = $item;
        }
        
        // Determine max count of any chunk
        $maxCount = max(array_map('count', $chunks));
        
        // Pad each chunk to the same size with a blank item (can be null or a default array)
        foreach ($chunks as &$chunk) {
            while (count($chunk) < $maxCount) {
                $chunk[] = null;
            }
        }
        
        $chunkedData = collect($chunks);

        $data['machine_data'] = [
            'op_machine_total' =>  $op_machine_data->sum('total'),
            'hp_machine_total' =>  $hp_machine_data->sum('total'),
            'summary' => $chunkedData
        ];
        return response()->json($data);
    }

    public function styleQty(int $style_id)
    {
        $data['qty'] = DB::table('mr_order_entry')->where('mr_style_stl_id',$style_id)->sum('order_qty');
        return response()->json($data);
    }
    public function shipmentInfo(int $style_id)
    {
        $style_sewing = DB::table('daily_productions')->where([['stl_id',$style_id],['mr_operation_type_id',2]])->orderBy('prod_date','asc')->first();
        $style_shipment = DB::table('mr_purchase_order as po')
        ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        ->where('o.mr_style_stl_id',$style_id)
        ->orderBy('po.po_ex_fty','asc')
        ->select('po.po_ex_fty')
        ->first();
        $data['shipment_date'] = $style_shipment ? $style_shipment->po_ex_fty : '';
        $data['sewing_date'] = $style_sewing ? $style_sewing->prod_date : '';
        return response()->json($data);
    }

    // public function unitPartOperations(Request $request)
    // {
    //     $sl = 0;

    //     $operations = DB::table('mbm_ie.operation_configuration as oc')
    //     ->join('mbm_ie.operation_part_list as opl','oc.part','opl.id')
    //     ->join('mbm_ie.operation_libraries as ol','oc.operation_id','ol.id')
    //     ->join('mbm_ie.machine_library as ml','oc.mc','ml.id')
    //     ->selectRaw("oc.part as part_id,opl.name as part_name,ol.operation_name,oc.operation_id,oc.mc as mc_id,ml.machine_short_name,oc.smv,oc.capacity")
    //     ->where('unit_id',$request->unit_id)
    //     ->whereIn('part',$request->part_ids)
    //     ->orderByRaw('FIELD(part, ' . implode(',', array_map(fn($id) => "'$id'", $request->part_ids)) . ')')
    //     ->get();
    //     $data['total_smv'] = number_format($operations->sum('smv'),2,'.','');
    //     $data['manual_smv'] = number_format($operations->whereIn('mc_id',[59,60])->sum('smv'),2,'.','');
    //     $data['machine_smv'] = number_format($data['total_smv'] - $data['manual_smv'],2,'.','');
    //     $data['pitch_time'] = $data['total_smv'] > 0 && $request->total_manpower > 0 ? number_format($data['total_smv']/$request->total_manpower,2,'.','') : 0;
    //     $data['operations'] = $operations->groupBy('part_id')->map(function($q,$part_id) use (&$sl,$data){
    //         $part = (Object)[];
    //         $part->part_id = $part_id;
    //         $part->part_name = $q->first()->part_name;
    //         $part->operations = $q->sortBy('operation_id')->map(function($o) use (&$sl,$data){
    //             $sl++;
    //             $op = (Object)[];
    //             $op->sl = $sl;
    //             $op->operation_name = $o->operation_name;
    //             $op->operation_id = $o->operation_id;
    //             $op->machine_name = $o->machine_short_name;
    //             $op->mc_id = $o->mc_id;
    //             $op->smv = $o->smv;
    //             $op->tgt_per_hr = $o->capacity;
    //             $op->tml = $o->smv > 0 && $data['pitch_time'] > 0 ? number_format($o->smv/$data['pitch_time'],2,'.','') : '';
    //             $op->aml = '';
    //             $op->op = '';
    //             $op->hp = '';
    //             $op->pressure_foots = '';
    //             $op->folder = '';
    //             $op->attachemnt_gauge = '';
    //             $op->remarks = '';
    //             return $op;
    //         })->values();
    //         return $part;
    //     })->values();

    //     return response()->json($data);
    // }

    public function unitPartOperations(Request $request)
    {
        $operations = DB::table('mbm_ie.operation_configuration as oc')
        ->join('mbm_ie.operation_part_list as opl','oc.part','opl.id')
        ->join('mbm_ie.operation_libraries as ol','oc.operation_id','ol.id')
        ->join('mbm_ie.machine_library as ml','oc.mc','ml.id')
        ->leftJoin('mbm_ie.pressure_foots AS pf', 'pf.id', 'oc.pf_id')
        ->leftJoin('mbm_ie.folders AS f', 'f.id', 'oc.folder_id')
        ->leftJoin('mbm_ie.folders AS g', 'g.id', 'oc.guide_id')
        ->selectRaw("oc.id as oc_id,oc.part as part_id,opl.name as part_name,ol.operation_name,oc.operation_id,oc.mc as mc_id,
        ml.machine_short_name as machine_name,oc.smv,oc.capacity as tgt_per_hr,oc.pf_id,oc.folder_id,oc.guide_id,
        pf.name as pf_name,f.name as folder_name, g.name as guide_name")
        ->where('unit_id',$request->unit_id)
        ->where('part',$request->part_id)
        ->get();
        return response()->json($operations);
    }
}
