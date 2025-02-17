<?php

namespace App\Http\Controllers\MachineInventory;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MachineInventory\MachineLibrary;
use App\Models\MachineInventory\MachineModel;
use App\Services\Common\CommonService;
use App\Models\Hr\ProcessGrade;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use DB,Validator;

class ManPowerRequirementsController extends Controller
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
         $data['machineLibrary'] = [];
         $data['pgData'] = ProcessGrade::select('id','grade_name as name','type',
         DB::raw("
             CASE
                 WHEN type = 1 THEN 'Top'
                 ELSE 'Bottom'
             END as type_name")
         )->get()->toArray();
         $data['from_date'] = $data['to_date'] = date('Y-m-d');
         $data['process_grade'] = DB::table('process_grades')->select('id','grade_name as name')->get();
         $data['hr_units'] = DB::table('hr_unit')->select('hr_unit_id','hr_unit_short_name')->whereIn('hr_unit_id', auth()->user()->unit_permissions())->whereNotIn('hr_unit_id', [4,5,8,9,16])->get();
         $data['lines'] = DB::table('hr_line as l')
        ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
        ->join('hr_unit as u','l.hr_line_unit_id','u.hr_unit_id')
        ->selectRaw("l.hr_line_id as line_id,CONCAT(CONCAT(l.hr_line_name,' (',f.hr_floor_name),')')as line_name,u.hr_unit_short_name as unit")
        ->where('l.hr_line_unit_id','<>',5)
        ->where('l.opr_id',2)
        ->orderBy('l.hr_line_floor_id')
        ->orderBy('l.hr_line_id')
        ->get()
        ->groupBy('unit');
         return view('machine_inventory.man_power_requirements',compact('data'));
    }

    public function indexList(Request $request){

        $query = DB::table('mbm_ie.man_power_requirements AS mpr')
            ->select([
                'mpr.*',
                'pg.grade_name',
                'hu.hr_unit_short_name As unit_name'
            ])
            ->leftJoin('process_grades AS pg', 'pg.id', 'mpr.pg_id')
            ->leftJoin('hr_unit AS hu', 'hu.hr_unit_id', 'mpr.unit_id')
            ->when($request->filled('search'), function ($q) use ($request) {
                $searchValue = "%{$request->search}%";
                $q->where(function ($q) use ($searchValue) {
                    $q->where('hu.hr_unit_short_name', 'like', $searchValue)
                        ->orWhere('pg.grade_name', 'like', $searchValue)
                        ->orWhere('mpr.req_qty', 'like', $searchValue);
                });
            })
            ->when($request->filled('filter'), function ($q) use ($request) {
                $filter = json_decode($request->filter, true);
                if ($filter) {
                    foreach ($filter as $name => $value) {
                        $value = trim($value);

                        if (!empty($value)) {
                            switch ($name) {
                                case 'pg_id': // pg id
                                    $q->where('mpr.pg_id', $value);
                                    break;
                                case 'grade_name':
                                    $q->where('pg.grade_name', $value);
                                    break;

                                case 'unit_id':
                                    $q->where('mpr.unit_id', $value);
                                    break;

                                case 'unit_name':
                                    $q->where('hu.hr_unit_short_name', $value);
                                    break;

                                case 'from_date':
                                    if (!empty($filter['from_date'])) {
                                        $q->where('mpr.date', '>=', $filter['from_date']);
                                    }
                                    break;

                                case 'to_date':
                                    if (!empty($filter['to_date'])) {
                                        $q->where('mpr.date', '<=', $filter['to_date']);
                                    }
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
                $q->orderByDesc('mpr.id');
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


    // public function list(Request $request)
    // {
    //     $query = MachineLibrary::with('machine_model');
    //     return $this->commService->sortPaginate($query, $request);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function create()
    // {
    //     //
    // }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {



    $status = 'error';
    $validator = Validator::make($request->all(), [
        "unit_id" => 'required',
        "date" => 'required',
    ]);

    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $data["message"][] = $message;
        }
        return $data;
    }

    DB::beginTransaction();
    try {

        if(count($request->processGradeLists) != 0)
        {   $data = [];
            foreach($request->processGradeLists as $x => $val)
             {
                if(!empty($val['req_qty']) && $val['req_qty'] > 0){
                    $getId = DB::table('mbm_ie.man_power_requirements')
                    ->where('pg_id',$val['id'])
                    ->where('unit_id',$request['unit_id'])
                    ->where('date',date('Y-m-d'))->first();
                    if(!empty($getId)){
                        $updatedata = [
                            'req_qty' => $val['req_qty'],
                            'updated_by' => auth()->user()->id,
                            'updated_at' => date('Y-m-d H:i:s'),
                        ];
                        DB::table('mbm_ie.man_power_requirements')->where('id',$getId->id)
                        ->update($updatedata);
                        $statusCode = 200;
                    }else{
                        $data [] = [
                            'pg_id' => $val['id'],
                            'unit_id' => $request['unit_id'],
                            'date' => $request['date'],
                            'req_qty' => $val['req_qty'],
                            'created_by' => auth()->user()->id,
                            'created_at' => date('Y-m-d H:i:s'),
                        ];
                    }
                }
             }
             if(!empty($data)){
                DB::table('mbm_ie.man_power_requirements')->insert($data);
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
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
