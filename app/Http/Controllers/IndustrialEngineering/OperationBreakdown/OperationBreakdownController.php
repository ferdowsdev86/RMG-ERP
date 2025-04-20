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
                $data['machineLibrary'] = [];
                $data['operationList'] = DB::table('mbm_ie.operation_list')->distinct()->orderBy('operation_name','ASC')->get();
                $data['machineList'] = DB::table('mbm_ie.machine_library')->distinct()->orderBy('machine_full_name','ASC')->get();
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
                $data['styles'] = DB::table('mr_style')->select('stl_id', 'stl_no')->get();


                $partList = DB::table('mbm_ie.operation_configuration AS oc')
                ->select([
                    'oc.*',
                    'opl.name',
                    'ol.operation_name',
                    'ml.machine_short_name',
                    'hu.hr_unit_short_name As unit_name',
                    'hu.hr_unit_id As unit_id'
                ])
                ->leftJoin('mbm_ie.operation_part_list AS opl', 'opl.id', 'oc.part')
                ->leftJoin('hr_unit AS hu', 'hu.hr_unit_id', 'oc.unit_id')
                ->leftJoin('mbm_ie.machine_library AS ml', 'ml.id', 'oc.mc')
                ->leftJoin('mbm_ie.operation_list AS ol', 'ol.id', 'oc.operation_id')
                // ->where('oc.part',$part)
                ->get()
                // ->GroupBy('opl.id');
                ->GroupBy('unit_id');

                $_data =[];
                $partList->map(function ($b) use(&$_data){
                    $_data1 = [];
                    $parts = $b->GroupBy('part')->map(function ($a) use(&$_data1){
                            $_data1 = [
                                'name' => $a[0]->name ?? '',
                                'p_id' => $a[0]->part ?? '',
                                'operation' => $a,
                            ];
                            return $_data1;
                        });
                    $_data [] = [
                        'unit_id' => $b[0]->unit_id ?? '',
                        'parts' => $parts,
                    ];
                    return $_data;
                });
                $data['PartLists'] = collect($_data)->keyBy('unit_id')->all();
                // dd($data['PartLists'][1]['parts'][30]);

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
                    'name' => $request->name ?? ''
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

        // dd($request->all());
        $status = 'error';
        $validator = Validator::make($request->all(), [
            "hr_unit_id" => 'required',
            "part" => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }

        DB::beginTransaction();
        try {

            if(count($request->operationLists) != 0)
            {   $data = [];
                foreach($request->operationLists as $x => $val)
                {
                    // if(!empty($val['req_qty']) && $val['req_qty'] > 0){
                    //     $getId = DB::table('mbm_ie.man_power_requirements')
                    //     ->where('pg_id',$val['id'])
                    //     ->where('unit_id',$request['unit_id'])
                    //     ->where('date',date('Y-m-d'))->first();
                    //     if(!empty($getId)){
                    //         $updatedata = [
                    //             'req_qty' => $val['req_qty'],
                    //             'updated_by' => auth()->user()->id,
                    //             'updated_at' => date('Y-m-d H:i:s'),
                    //         ];
                    //         DB::table('mbm_ie.man_power_requirements')->where('id',$getId->id)
                    //         ->update($updatedata);
                    //         $statusCode = 200;
                    //     }else{
                            $data [] = [
                                'part' => $request['part'],
                                'unit_id' => $request['hr_unit_id'],
                                'main_operation_name' => $request['main_operation_name'] ?? '',
                                'code' => '0',
                                'operation_id' => $val['operation_id'] ?? '',
                                'mc' => $val['mc'] ?? '',
                                'smv' => $val['smv'] ?? '',
                                'reference_style_name' => $val['reference_style_name'] ?? '',
                                'process_video' => $val['process_video'] ?? '',
                                'reason_for_updating' => $val['reason_for_updating'] ?? '',
                                'remarks' => $val['remarks'] ?? '',
                                'per_rate' => $val['per_rate'] ?? '',
                                'capacity' => $val['capacity'] ?? '',
                                'smv_ws_time' => $val['smv_ws_time'] ?? '',
                                'avg_cycle_time' => $val['avg_cycle_time'] ?? '',
                                'nit_smv' => $val['nit_smv'] ?? '',
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                            ];
                        // }
                    // }
                }
                if(!empty($data)){
                    DB::table('mbm_ie.operation_configuration')->insert($data);
                    $statusCode = 201;
                }
            }

            DB::commit();
            $status = 'success';
            $message = 'Data saved successfully';
        } catch (\Exception $e) {
            $status = 'error';
            $statusCode = 400;
            $message = $e->getMessage();
        }
        return response()->json(['status' => $status, 'message' => $message], $statusCode);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($part)
    {
        $data = DB::table('mbm_ie.operation_configuration AS oc')
        ->select([
            'oc.*',
            'opl.name',
            'ol.operation_name',
            'ml.machine_short_name',
            'hu.hr_unit_short_name As unit_name'
        ])
        ->leftJoin('mbm_ie.operation_part_list AS opl', 'opl.id', 'oc.part')
        ->leftJoin('hr_unit AS hu', 'hu.hr_unit_id', 'oc.unit_id')
        ->leftJoin('mbm_ie.machine_library AS ml', 'ml.id', 'oc.mc')
        ->leftJoin('mbm_ie.operation_list AS ol', 'ol.id', 'oc.operation_id')
        ->where('oc.part',$part)
        ->get()->GroupBy('opl.id');
        $_data =[];
        $data->map(function ($a) use(&$_data){
            $_data [] = [
                'name' => $a[0]->name ?? '',
                'operation' => $a,
            ];
            // $a->name = $a[0]->name ?? '';
            // $a->operation = $a;
            return $_data;
        });
        // dd($data);

        return response()->json($_data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        dd($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

     //
     $input = $request->all();
     $data['status'] = false;
     $validator = Validator::make(collect($input)->all(), [
        "machine_full_name" => 'required',
        "machine_short_name" => 'required',
        "brand_name" => 'required',
     ]);

     if ($validator->fails()) {
         foreach ($validator->errors()->all() as $message) {
             $data["message"][] = $message;
         }
         return $data;
     }


     DB::beginTransaction();
     try {

         $machineLibrary = MachineLibrary::findOrFail($id);
         $machineLibrary->machine_full_name = $input['machine_full_name'];
         $machineLibrary->machine_short_name = $input['machine_short_name'];
         $machineLibrary->brand_name = $input['brand_name'];
         $machineLibrary->updated_by = auth()->user()->id;
         $machineLibrary->save();

         if(count($input['machine_model']) != 0 )
         {

            $inputArray = array_column($input['machine_model'],'model_name');
            $databaseArray = array_column(collect(DB::table('mbm_ie.machine_model')->where('machine_id',$id)->get())->all(),'model_name');
            $diffArray =array_diff($databaseArray,$inputArray);
            foreach($input['machine_model'] as $x => $val)
              {

                 if(DB::table('mbm_ie.machine_model')->where([['model_name',$val['model_name']],['machine_id',$id]])->exists())
                 {
                  continue;
                 }
                 else
                 {
                    $machineModel = new MachineModel();
                    $machineModel->machine_id = $id;
                    $machineModel->model_name = $val['model_name'];
                    $machineModel->created_by = auth()->user()->id;
                    $machineModel->save();
                 }
             }
         }
            foreach($diffArray as $x => $val)
             {
                DB::table('mbm_ie.machine_model')->where('machine_id', $id)->where('model_name', $val)->delete();
             }

         $data['status'] = true;
         $data['message'] = 'Data Update Successfully';
         $data["value"] = MachineLibrary::with('machine_model')->findOrFail($id);
         DB::commit();
     } catch (\Throwable $th) {
         DB::rollback();
         $data['message'] = $th->getMessage();
     }
     return response()->json($data);



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data["type"] = "error";
        try {
            $machineLibrary = MachineLibrary::findOrFail($id);
            $machineLibrary->delete();
            DB::table('mbm_ie.machine_model')->where('machine_id', $id)->delete();
            $data["type"] = "success";
            $data["message"] = "Successfully Deleted";
            return response($data);
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
            return response($data);
        }
    }
}
