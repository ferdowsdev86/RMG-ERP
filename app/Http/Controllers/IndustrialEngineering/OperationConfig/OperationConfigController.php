<?php

namespace App\Http\Controllers\IndustrialEngineering\OperationConfig;

use Validator;
use Illuminate\Http\Request;
use App\Models\Hr\ProcessGrade;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\MachineInventory\MachineModel;
use App\Models\MachineInventory\MachineLibrary;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\Ie\OperationConfig;
use App\Models\MachineInventory\OperationLibrary;

class OperationConfigController extends Controller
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
         return view('industrial_engineering.operation-config.index');
    }
    public function attributes()
    {   $result['type'] = 'error';
        try {
                $data['machineLibrary'] = [];
                $data['operationList'] = DB::table('mbm_ie.operation_libraries')->select('id','operation_name','operation_type')->orderBy('operation_name','ASC')->get();
                $data['machineList'] = DB::table('mbm_ie.machine_library')->distinct()->orderBy('machine_full_name','ASC')->get();
                $data['operationPartList'] = DB::table('mbm_ie.operation_part_list')->distinct()->orderBy('name','ASC')->get();
                $linId =  DB::table('mbm_ie.skill_matrix_master')->pluck('line_id')->unique();
                $data['lines'] = DB::table('hr_line as l')
                ->join('hr_floor as f', 'l.hr_line_floor_id', 'f.hr_floor_id')
                ->join('hr_unit as u', 'l.hr_line_unit_id', 'u.hr_unit_id')
                ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit")
                ->where('l.hr_line_unit_id', '<>', 5)
                ->whereIn('hr_line_id',$linId)
                ->orderBy('l.hr_line_floor_id')
                ->orderBy('l.hr_line_id')
                ->get()
                ->groupBy('unit');
                // ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit")
                $data['linesList'] = collect($data['lines'])->flatten(1)->toArray();
                $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->get();
                // ->whereNotIn('hr_unit_id', [4,5,8,9,16])
                $data['point'] = DB::table('mbm_ie.operation_libraries as op')
                ->select('op.*', 'pep.*', 'op.id as op_id', 'pep.id as pep_id')
                ->leftJoin('mbm_ie.process_efficiency_point as pep', 'op.operation_type', 'pep.operation_type')
                ->get();
                $data['processGradeList'] = DB::table('process_grades')->select('id', 'grade_name as name')->orderBy('id','ASC')->get();
                $data['pressure_foots'] = DB::table('mbm_ie.pressure_foots')->select('id', 'name')->orderBy('id','ASC')->get();
                $data['folders'] = DB::table('mbm_ie.folders')->select('id', 'name')->orderBy('id','ASC')->get();
                $data['guides'] = DB::table('mbm_ie.guides')->select('id', 'name')->orderBy('id','ASC')->get();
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
                'hu.hr_unit_short_name As unit_name',DB::raw("GROUP_CONCAT(ol.operation_name SEPARATOR ', ') as operation_name")
            ])
            ->leftJoin('mbm_ie.operation_part_list AS opl', 'opl.id', 'oc.part')
            ->leftJoin('mbm_ie.operation_libraries AS ol', 'oc.operation_id', 'ol.id')
            ->leftJoin('hr_unit AS hu', 'hu.hr_unit_id', 'oc.unit_id')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('hu.hr_unit_short_name', 'like', $searchValue)
                        ->orWhere('opl.name', 'like', $searchValue);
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
            })
            ->groupBy('oc.part', 'oc.unit_id');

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


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function partNamestore(Request $request){
        $status = 'error';
        $id = '';
        $validator = Validator::make($request->all(), [
            "name" => 'required'
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {
                $id = DB::table('mbm_ie.operation_part_list')->insertGetId([
                    'type' => 2,'name' => $request->name ?? ''
                ]);
                $newPart = DB::table('mbm_ie.operation_part_list')->where('id', $id)->first();
                $operationPartList = DB::table('mbm_ie.operation_part_list')->distinct()->orderBy('id','DESC')->get();
                $statusCode = 201;
                 DB::commit();
                $status = 'success';
                $message = 'Data saved successfully';
        } catch (\Exception $e) {
            $status = 'error';
            $statusCode = 400;
            $message = $e->getMessage();
        }
        return response()->json(['status' => $status, 'message' => $message, 'id' => $newPart, 'operationPartList' => $operationPartList], $statusCode);

    }
    public function store(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $data = [];
            foreach($request->operationLists as $x => $val)
            {
                $file_path = $process_video = $extension = null;
                if (isset($val['file']) && !empty($val['file']) && $val['file'] != "null") {
                    $file = $val['file'];
                    $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                    $directory = 'assets/files/industrial-engineering/operation-configuration/'.$request['hr_unit_id'].'/'.$request['part'].'/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $file->move(public_path($directory), $filename);
                    $dir = $directory . $filename;
                    $file_path = $dir;
                    $process_video = preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                    $extension = $file->getClientOriginalExtension();
                }
                $operations [] = [
                    'part' => $request['part'],
                    'unit_id' => $request['hr_unit_id'],
                    'main_operation_name' => $request['main_operation_name'] ?? '',
                    'operation_id' => $val['operation_id'] ?? '',
                    'mc' => $val['mc'] ?? '',
                    'smv' => $val['smv'] ?? '',
                    'reference_style_name' => $val['reference_style_name'] ?? '',
                    'process_video' => $process_video,
                    'file_path' => $file_path,
                    'extension' => $extension,
                    'reason_for_updating' => $val['reason_for_updating'] ?? '',
                    'remarks' => $val['remarks'] ?? '',
                    'pf_id' => $val['pf_id'] ?? null,
                    'folder_id' => $val['folder_id'] ?? null,
                    'guide_id' => $val['guide_id'] ?? null,
                    // 'per_rate' => $val['per_rate'] ?? '',
                    'capacity' => $val['capacity'] ?? '',
                    // 'smv_ws_time' => $val['smv_ws_time'] ?? '',
                    // 'avg_cycle_time' => $val['avg_cycle_time'] ?? '',
                    // 'nit_smv' => $val['nit_smv'] ?? '',
                    'created_by' => auth()->user()->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
            }
            if(count($operations) > 0){
                $inserted = DB::table('mbm_ie.operation_configuration')->insert($operations);
                if($inserted)
                {
                    DB::commit();
                    $data['status'] = 'success';
                    $data['message'] = 'Data saved successfully';
                }else{
                    DB::rollback();
                    $data['message'] = 'Failed to save data';
                }
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }
    public function update(Request $request)
    {
        $data['status'] = 'error';
        DB::beginTransaction();
        try {
            $counter = 0;
            foreach($request->operationLists as $x => $val)
            {
                $old_file_path = $val['file_path'];
                $old_process_video = $val['process_video'];
                $old_extension = $val['extension'];
                $file_path = $process_video = $extension = null;
                if (isset($val['file']) && !empty($val['file']) && $val['file'] != "null") {
                    $file = $val['file'];
                    $filename = time() . "-" . preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                    $directory = 'assets/files/industrial-engineering/operation-configuration/'.$request['hr_unit_id'].'/'.$request['part'].'/';
                    if (!is_dir($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    $file->move(public_path($directory), $filename);
                    $dir = $directory . $filename;
                    $file_path = $dir;
                    $process_video = preg_replace('/[^a-zA-Z0-9.]/','-',$file->getClientOriginalName());
                    $extension = $file->getClientOriginalExtension();
                }
                if(isset($val['id']) && !empty($val['id']))
                {
                    if(!empty($file_path) && !empty($val['file_path'])){
                        if(file_exists(public_path($val['file_path']))){
                            unlink(public_path($val['file_path']));
                        }
                    }else{
                         $file_path = $old_file_path;
                         $process_video = $old_process_video;
                         $extension = $old_extension;
                    }
                    $op_config = OperationConfig::findOrFail($val['id']);
                    if($op_config)
                    {
                        $result = $op_config->update([
                            'part' => $request['part'],
                            'unit_id' => $request['hr_unit_id'],
                            'main_operation_name' => $request['main_operation_name'] ?? '',
                            'operation_id' => $val['operation_id'] ?? '',
                            'mc' => $val['mc'] ?? '',
                            'smv' => $val['smv'] ?? '',
                            'reference_style_name' => $val['reference_style_name'] ?? '',
                            'process_video' => $process_video,
                            'file_path' => $file_path,
                            'extension' => $extension,
                            'reason_for_updating' => $val['reason_for_updating'] ?? '',
                            'remarks' => $val['remarks'] ?? '',
                            'pf_id' => $val['pf_id'] ?? null,
                            'folder_id' => $val['folder_id'] ?? null,
                            'guide_id' => $val['guide_id'] ?? null,
                            'capacity' => $val['capacity'] ?? '',
                            'updated_by' => auth()->user()->id
                        ]);
                        if($result)
                        {
                            $counter++;
                        }
                    }
                }else{
                    $op_config = OperationConfig::create([
                        'part' => $request['part'],
                        'unit_id' => $request['hr_unit_id'],
                        'main_operation_name' => $request['main_operation_name'] ?? '',
                        'operation_id' => $val['operation_id'] ?? '',
                        'mc' => $val['mc'] ?? '',
                        'smv' => $val['smv'] ?? '',
                        'reference_style_name' => $val['reference_style_name'] ?? '',
                        'process_video' => $process_video,
                        'file_path' => $file_path,
                        'extension' => $extension,
                        'reason_for_updating' => $val['reason_for_updating'] ?? '',
                        'remarks' => $val['remarks'] ?? '',
                        'pf_id' => $val['pf_id'] ?? '',
                        'pf_id' => $val['pf_id'] ?? null,
                        'folder_id' => $val['folder_id'] ?? null,
                        'guide_id' => $val['guide_id'] ?? null,
                        'created_by' => auth()->user()->id
                    ]);
                    if($op_config)
                    {
                        $counter++;
                    }
                }
            }
            if(count($request->operationLists) == $counter){
                DB::commit();
                $data['status'] = 'success';
                $data['message'] = 'Data saved successfully';
            }else{
                $data['message'] = 'Failed to save data';
            }
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return response()->json($data);
    }

    public function edit_operations($part,$unit_id)
    {
        $data = DB::table('mbm_ie.operation_configuration')
        ->where('part',$part)
        ->where('unit_id',$unit_id)
        ->orderBy('id','asc')
        ->get();
        return response()->json($data);
    }


    public function show($part,$unit_id)
    {
        $data = DB::table('mbm_ie.operation_configuration AS oc')
        ->select([
            'oc.*',
            'opl.name',
            'ol.operation_name',
            'ml.machine_short_name',
            'hu.hr_unit_short_name As unit_name',
            'pf.name as pf_name',
            'f.name as folder_name',
            'g.name as guide_name'
        ])
        ->leftJoin('mbm_ie.operation_part_list AS opl', 'opl.id', 'oc.part')
        ->leftJoin('hr_unit AS hu', 'hu.hr_unit_id', 'oc.unit_id')
        ->leftJoin('mbm_ie.machine_library AS ml', 'ml.id', 'oc.mc')
        ->leftJoin('mbm_ie.operation_libraries AS ol', 'ol.id', 'oc.operation_id')
        ->leftJoin('mbm_ie.pressure_foots AS pf', 'pf.id', 'oc.pf_id')
        ->leftJoin('mbm_ie.folders AS f', 'f.id', 'oc.folder_id')
        ->leftJoin('mbm_ie.folders AS g', 'g.id', 'oc.guide_id')
        ->where('oc.part',$part)
        ->where('oc.unit_id',$unit_id)
        ->get()->GroupBy('opl.id');
        $_data =[];
        $data->map(function ($a) use(&$_data){
            $_data [] = [
                'type' => 2,'name' => $a[0]->name ?? '',
                'operation' => $a,
            ];
            // $a->name = $a[0]->name ?? '';
            // $a->operation = $a;
            return $_data;
        });
        // dd($data);

        return response()->json($_data);
    }



}
