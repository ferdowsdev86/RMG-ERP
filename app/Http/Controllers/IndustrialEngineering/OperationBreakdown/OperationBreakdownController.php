<?php

namespace App\Http\Controllers\IndustrialEngineering\OperationBreakdown;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MachineInventory\MachineLibrary;
use App\Models\MachineInventory\MachineModel;
use App\Services\Common\CommonService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB,Validator;

class OperationBreakdownController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return view('industrial_engineering.operation-breakdown.index');
    }
    public function attributes()
    {   $result['type'] = 'error';
        try {
                $data['operationPartList'] = DB::table('mbm_ie.operation_part_list')->distinct()->orderBy('name','ASC')->get();
                $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->get();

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

                $result['values'] = $data;
                $result['type'] = 'success';
            } catch (\Exception $e) {
                $result['message'] = $e->getMessage();
            }
        return response()->json($result);
    }

    public function indexList(Request $request){

        $query = DB::table('mbm_ie.operation_configuration AS oc')
            ->select([
                'oc.*',
                'opl.name',
                'hu.hr_unit_short_name As unit_name'
            ])
            ->leftJoin('mbm_ie.operation_part_list AS opl', 'opl.id', 'oc.part')
            ->leftJoin('hr_unit AS hu', 'hu.hr_unit_id', 'oc.unit_id')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('hu.hr_unit_short_name', 'like', $searchValue)
                        ->orWhere('opl.name', 'like', $searchValue)
                        ->orWhere('opl.id', 'like', $searchValue);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);

                        if (!empty($value)) {
                            switch ($name) {
                                case 'name':
                                    $q->where('opl.name','like', "%{$value}%");
                                    break;
                                case 'unit_name':
                                    $q->where('hu.hr_unit_short_name','like', "%{$value}%");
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
                $q->orderByDesc('oc.id');
            })->groupBy('oc.part', 'oc.unit_id');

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

    public function styleQty(int $style_id)
    {
        $data['qty'] = DB::table('mr_order_entry')->where('mr_style_stl_id',$style_id)->sum('order_qty');
        return response()->json($data);
    }

    public function unitPartOperations(Request $request)
    {
        $sl = 0;

        $operations = DB::table('mbm_ie.operation_configuration as oc')
        ->join('mbm_ie.operation_part_list as opl','oc.part','opl.id')
        ->join('mbm_ie.operation_libraries as ol','oc.operation_id','ol.id')
        ->join('mbm_ie.machine_library as ml','oc.mc','ml.id')
        ->selectRaw("oc.part as part_id,opl.name as part_name,ol.name as operation_name,oc.operation_id,oc.mc as mc_id,ml.machine_short_name,oc.smv,oc.capacity")
        ->where('unit_id',$request->unit_id)
        ->whereIn('part',$request->part_ids)
        ->orderByRaw('FIELD(part, ' . implode(',', array_map(fn($id) => "'$id'", $request->part_ids)) . ')')
        ->get();
        $data['total_smv'] = number_format($operations->sum('smv'),2,'.','');
        $data['pitch_time'] = $data['total_smv'] > 0 && $request->total_manpower > 0 ? number_format($data['total_smv']/$request->total_manpower,2,'.','') : 0;
        $data['operations'] = $operations->groupBy('part_id')->map(function($q,$part_id) use (&$sl,$data){
            $part = (Object)[];
            $part->part_id = $part_id;
            $part->part_name = $q->first()->part_name;
            $part->operations = $q->sortBy('operation_id')->map(function($o) use (&$sl,$data){
                $sl++;
                $op = (Object)[];
                $op->sl = $sl;
                $op->operation_name = $o->operation_name;
                $op->operation_id = $o->operation_id;
                $op->machine_name = $o->machine_short_name;
                $op->mc_id = $o->mc_id;
                $op->smv = $o->smv;
                $op->tgt_per_hr = $o->capacity;
                $op->tml = $o->smv > 0 && $data['pitch_time'] > 0 ? number_format($o->smv/$data['pitch_time'],2,'.','') : '';
                $op->aml = '';
                $op->op = '';
                $op->hp = '';
                $op->pressure_foots = '';
                $op->folder = '';
                $op->attachemnt_gauge = '';
                $op->remarks = '';
                return $op;
            })->values();
            return $part;
        })->values();

        return response()->json($data);
    }

}
