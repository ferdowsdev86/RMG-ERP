<?php

namespace App\Http\Controllers\MachineInventory;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Common\CommonService;
use App\Models\MachineInventory\SkillMatrixDetail;
use App\Models\MachineInventory\SkillMatrixMaster;
use File;
class SkillMatrixController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    public function index()
    {
        $data['machines'] = DB::table('mbm_ie.machine_library')->select('id','machine_short_name')->get();
        $data['operations'] = DB::table('mbm_ie.operation_list')->select('id','operation_name')->get();
        $data['hr_designation'] = DB::table('hr_designation')->select('hr_designation_id','hr_designation_name')->get();
        $data['current_date'] = date('Y-m-d');
        return view('machine_inventory.skill-matrix.index',compact('data'));
    }

    public function list_data(Request $request)
    {
        $query = DB::table('mbm_ie.skill_matrix_master as sm')
        ->leftJoin('hr_as_basic_info as h','sm.employee_id','h.associate_id')
        ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
        ->leftJoin('hr_as_adv_info as a','sm.employee_id','a.emp_adv_info_as_id')
        ->select('sm.id','sm.employee_id', 'sm.temp_id', 'sm.average_efficiency', 'sm.noom', 'sm.noop', 'sm.line_no', 'sm.last_update_date',
        'h.associate_id','h.as_name','d.hr_designation_name','a.emp_adv_info_work_exp',DB::raw('DATE_FORMAT(h.as_doj,"%d-%b-%Y") as doj'));
        return $this->commService->sortPaginate($query, $request);
    }

    public function employee_list(string $search_text)
    {
        $employees = DB::table('hr_as_basic_info as h')
        ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
        ->leftJoin('hr_as_adv_info as a','h.associate_id','a.emp_adv_info_as_id')
        ->leftJoin('hr_benefits as b','h.associate_id','b.ben_as_id')
        ->select('h.associate_id','h.as_name','b.ben_current_salary',DB::raw('CONCAT(h.associate_id," - ",h.as_name) as employee_name'),'d.hr_designation_name','a.emp_adv_info_work_exp','h.as_doj')
        ->where(function($q) use ($search_text){
            $q->where('h.as_name','LIKE',"%{$search_text}%")
            ->orWhere('h.associate_id','LIKE',"%{$search_text}%");
        })
        ->where('h.as_status',1)
        ->get();
        return response()->json($employees);
    }

    public function store(Request $request)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            if(!DB::table('mbm_ie.skill_matrix_master')->where('employee_id',$request->employee_id)->whereMonth('last_update_date',date('m'))->exists())
            {
                $collection = collect($request->all())->only(['employee_id','noom','noop','line_no','last_update_date',
                'average_efficiency','proposed_increment','proposed_grade_id','proposed_gross_salary'])
                ->merge(['created_by'=>auth()->user()->id])
                ->all();
                $master = SkillMatrixMaster::create($collection);
                if($master)
                {
                    if($request->has('skills') && count($request->skills) > 0)
                    {
                        $skills = [];
                        foreach ($request->skills as $key => $value) {
                            $skills[] = collect($value)->merge(['master_id'=>$master->id,'created_by'=>auth()->user()->id])->all();
                        }
                        if(count($skills) > 0)
                        {
                            SkillMatrixDetail::insert($skills);
                        }
                    }

                    $data['type'] = 'success';
                    $data['message'] = 'Data has been saved successfully';

                }else{
                    $data['message'] = 'Failed to save data!';
                }
            }else{
                $data['message'] = 'This employee skill matrix data already submitted for this month!';
            }
            
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function edit(int $id)
    {
        $data['type'] = 'success';
        try {
            $data['master'] = DB::table('mbm_ie.skill_matrix_master as sm')
            ->leftJoin('hr_as_basic_info as h','sm.employee_id','h.associate_id')
            ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
            ->leftJoin('hr_designation as pd','sm.proposed_grade_id','d.hr_designation_id')
            ->leftJoin('hr_as_adv_info as a','sm.employee_id','a.emp_adv_info_as_id')
            ->leftJoin('hr_benefits as b','h.associate_id','b.ben_as_id')
            ->select('sm.*','h.associate_id','h.as_name','d.hr_designation_name','a.emp_adv_info_work_exp','h.as_doj','b.ben_current_salary')
            ->where('sm.id',$id)
            ->first();

            $data['details'] = DB::table('mbm_ie.skill_matrix_details')->where('master_id',$id)->get();
            $data['type'] = "success";
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function update(Request $request,int $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
    
            $collection = collect($request->all())->only(['employee_id','noom','noop','line_no','last_update_date',
            'average_efficiency','proposed_increment','proposed_grade_id','proposed_gross_salary'])
            ->merge(['updated_by'=>auth()->user()->id])
            ->all();

            $master = SkillMatrixMaster::find($id)->update($collection);
            if($master)
            {
                if($request->has('skills') && count($request->skills) > 0)
                {
                    $old_details = collect(SkillMatrixDetail::where('master_id',$id)->pluck('id'))->all();
                    $new_details    = collect($request->skills)->pluck('id')->all();
                    $remove_details = array_diff($old_details,$new_details);
                    foreach ($request->skills as $key => $value) {
                        $details_collection = collect($value)->except(['id','master_id',"created_by", 
                        "updated_by","created_at","updated_at"])->merge(['master_id'=>$id]);
                        if(isset($value['id']) && !empty($value['id']))
                        {
                            SkillMatrixDetail::findOrFail($value['id'])->update(
                                $details_collection->merge(['updated_by'=>auth()->user()->id])->all()
                            );
                        }else{
                            SkillMatrixDetail::create($details_collection->merge(['created_by'=>auth()->user()->id])->all());
                        }
                    }

                    if(count($remove_details) > 0)
                    {
                        SkillMatrixDetail::whereIn('id',$remove_details)->delete();
                    }

                }

                $data['type'] = 'success';
                $data['message'] = 'Data has been updated successfully';

            }else{
                $data['message'] = 'Failed to update data!';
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
        $master = DB::table('mbm_ie.skill_matrix_master as sm')
        ->leftJoin('hr_as_basic_info as h','sm.employee_id','h.associate_id')
        ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
        ->leftJoin('hr_unit as u','h.as_unit_id','u.hr_unit_id')
        ->leftJoin('hr_designation as pd','sm.proposed_grade_id','d.hr_designation_id')
        ->leftJoin('hr_as_adv_info as a','sm.employee_id','a.emp_adv_info_as_id')
        ->leftJoin('hr_benefits as b','h.associate_id','b.ben_as_id')
        ->select('sm.employee_id', 'sm.temp_id', 'sm.average_efficiency', 'sm.noom', 'sm.noop', 'sm.line_no', DB::raw('DATE_FORMAT(sm.last_update_date,"%d-%b-%Y") as last_update_date'),
        'sm.proposed_increment', 'sm.proposed_gross_salary',
        'h.associate_id','h.as_name','d.hr_designation_name','pd.hr_designation_name as proposed_designation','a.emp_adv_info_work_exp',DB::raw('DATE_FORMAT(h.as_doj,"%d-%b-%Y") as doj'),'b.ben_current_salary','u.hr_unit_name as unit_name')
        ->where('sm.id',$id)
        ->first();

        $master->details = DB::table('mbm_ie.skill_matrix_details as d')
        ->leftJoin('mbm_ie.machine_library as m','d.machine_id','m.id')
        ->leftJoin('mbm_ie.operation_list as o','d.operation_id','o.id')
        ->select('d.*','m.machine_short_name','o.operation_name')
        ->where('d.master_id',$id)
        ->get();

        // dd($master);

        return response()->json($master);
    }

    public function employee_qrcode_scanner()
    {
        return view('machine_inventory.skill-matrix.qrcode-scanner');
    }

    public function show_employee_id_wise_data($employee_id)
    {
        $data['type'] = 'error';
        try {
            $master = DB::table('mbm_ie.skill_matrix_master as sm')
                    ->leftJoin('hr_as_basic_info as h','sm.employee_id','h.associate_id')
                    ->leftJoin('hr_designation as d','h.as_designation_id','d.hr_designation_id')
                    ->leftJoin('hr_unit as u','h.as_unit_id','u.hr_unit_id')
                    ->leftJoin('hr_designation as pd','sm.proposed_grade_id','d.hr_designation_id')
                    ->leftJoin('hr_as_adv_info as a','sm.employee_id','a.emp_adv_info_as_id')
                    ->leftJoin('hr_benefits as b','h.associate_id','b.ben_as_id')
                    ->select('sm.id','sm.employee_id', 'sm.temp_id', 'sm.average_efficiency', 'sm.noom', 'sm.noop', 'sm.line_no',
                     DB::raw('DATE_FORMAT(sm.last_update_date,"%d-%b-%Y") as last_update_date'),
                    'sm.proposed_increment', 'sm.proposed_gross_salary',
                    'h.associate_id','h.as_name','d.hr_designation_name','pd.hr_designation_name as proposed_designation',
                    'a.emp_adv_info_work_exp',DB::raw('DATE_FORMAT(h.as_doj,"%d-%b-%Y") as doj'),'b.ben_current_salary',
                    'u.hr_unit_name as unit_name','h.as_pic','h.as_contact','h.as_gender')
                    ->where('sm.employee_id',$employee_id)
                    ->first();
            if($master)
            {
                if(!File::exists(public_path($master->as_pic))) {
                    $master->as_pic = $master->as_gender == 'Male' ?  '/assets/images/user/01.jpg' : '/assets/images/user/02.jpg';
                }
                // dd($master->as_pic);
                $master->details = DB::table('mbm_ie.skill_matrix_details as d')
                    ->leftJoin('mbm_ie.machine_library as m','d.machine_id','m.id')
                    ->leftJoin('mbm_ie.operation_list as o','d.operation_id','o.id')
                    ->select('d.*','m.machine_short_name','o.operation_name')
                    ->where('d.master_id',$master->id)
                    ->get();
                $data['master'] = $master;
                $data['type'] = 'success';
            }else{
                $data['message'] = "Invalid QR Code!";
            }
            
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }


}
