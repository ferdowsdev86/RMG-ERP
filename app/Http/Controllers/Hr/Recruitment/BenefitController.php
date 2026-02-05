<?php

namespace App\Http\Controllers\Hr\Recruitment;

use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessUnitWiseSalary;
use App\Models\Employee;
use App\Models\Hr\Benefits;
use App\Models\Hr\Designation;
use App\Models\Hr\EmpType;
use App\Models\Hr\FixedSalary;
use App\Models\Hr\HolidayRoaster;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Hr\Increment;
use App\Models\Hr\IncrementType;
use App\Models\Hr\OtherBenefitAssign;
use App\Models\Hr\OtherBenefits;
use App\Models\Hr\Promotion;
use App\Models\Hr\SalaryAdjustDetails;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Hr\SalaryStructure;
use App\Models\Hr\Unit;
use App\Models\Hr\YearlyHolyDay;
use App\Repository\Hr\AttDataProcessRepository;
use App\Imports\HR\addMFSAccountImport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Validator,DB,DataTables,ACL,Auth,Excel;
class BenefitController extends Controller
{
    protected $attDataProcessRepository;

    public function __construct(AttDataProcessRepository $attDataProcessRepository)
    {
        ini_set('zlib.output_compression', 1);
        $this->attDataProcessRepository = $attDataProcessRepository;
    }

    public function benefits(Request $request)
    {
        
        $id=$request->associate_id;
        $structure= DB::table('hr_salary_structure')->where('status', 1)->select(['hr_salary_structure.*'])->first();


        return view('hr/recruitment/benefits', compact('structure','id'));
    }

    public function benefitStore(Request $request)
    {
        $validator= Validator::make($request->all(), [
            'ben_joining_salary'  => 'required',
            'salary_type'         => 'required',
            'ben_basic'           => 'required',
            'ben_house_rent'      => 'required',
            'ben_medical'         => 'required',
            'ben_transport'       => 'required',
            'ben_food'            => 'required'
        ]);

        $validator->sometimes('ben_cash_amount', 'required', function($request) {
            return $request->salary_type == 'Cash';
        });
        $validator->sometimes('ben_bank_amount', 'required', function($request) {
            return $request->salary_type == 'Bank';
        });

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                toastr()->error($message);
            }
            return back()->withInput();
        }

        $input = $request->all();
        DB::beginTransaction();
        try {
            $getBenefit = [
                'ben_current_salary' => $request->ben_joining_salary,
                'ben_cash_amount' => $request->ben_cash_amount??0,
                'bank_name' => $request->bank_name??null,
                'bank_no' => $request->bank_no??null,
                'ben_bank_amount' => $request->ben_bank_amount??0,
                'ben_tds_amount' => $request->ben_tds_amount??0,
                'ben_basic' => $request->ben_basic,
                'ben_house_rent' => $request->ben_house_rent,
                'ben_medical' => $request->ben_medical,
                'ben_transport' => $request->ben_transport,
                'ben_food' => $request->ben_food,
                'ben_status' => 1
            ];
            if($request->ben_id != null){
                $getBenefit['updated_by'] = auth()->user()->id;
                $benefits = Benefits::findOrFail($request->ben_id);
                $benefits->update($getBenefit);
            }else{
                $getBenefit['ben_as_id'] = $request->ben_as_id;
                $getBenefit['ben_joining_salary'] = $request->ben_joining_salary;
                $getBenefit['created_by'] = auth()->user()->id;
                Benefits::create($getBenefit);
            }

            // process salary
            $emp = DB::table('hr_as_basic_info')->where('associate_id',$request->ben_as_id)->first();
            $tableName = get_att_table($emp->as_unit_id);

            $queue = (new ProcessUnitWiseSalary($tableName, date('m'), date('Y'), $emp->as_id, date('d')))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);

            // update previous month also
            $yearMonth = date("Y-m-d", strtotime("-1 months"));
            $lock['month'] = date('m', strtotime($yearMonth));
            $lock['year'] = date('Y', strtotime($yearMonth));
            $lock['unit_id'] = $emp->as_unit_id;
            $lockActivity = monthly_activity_close($lock);
            
            if($lockActivity == 0){
                $queue = (new ProcessUnitWiseSalary($tableName, $lock['month'], $lock['year'] , $emp->as_id, date('t', strtotime($yearMonth))))
                    ->onQueue('salarygenerate')
                    ->delay(Carbon::now()->addSeconds(2));
                    dispatch($queue);
            }

            DB::commit();
            toastr()->success('Employee benefits updated successfully.');
            return redirect('hr/payroll/employee-benefit?associate_id='.$request->ben_as_id)
                    ->withInput();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

 
    public function benefitList()
    {
        
        $unitList= Unit::whereIn('hr_unit_id', auth()->user()->unit_permissions())
            ->pluck('hr_unit_name', 'hr_unit_id');

        return view('hr/payroll/benefit_list', compact('unitList'));
    }

    public function benefitListData()
    {
        
        $data = DB::table('hr_benefits AS b')
                //->where('b.ben_status',1)
                ->select(
                    'b.ben_id',
                    'b.ben_as_id',
                    'b.ben_joining_salary',
                    'b.ben_current_salary',
                    'b.ben_basic',
                    'b.ben_house_rent',
                    'b.ben_cash_amount',
                    'b.ben_bank_amount',
                    'b.ben_tds_amount',
                    'b.bank_name',
                    'b.bank_no',
                    'a.as_name',
                    'a.as_oracle_code',
                    'a.as_ot',
                    'a.as_unit_id',
                    'u.hr_unit_name AS unit_name'
                )
                ->leftJoin('hr_as_basic_info as a', 'a.associate_id', '=', 'b.ben_as_id')
                ->leftJoin('hr_unit AS u', 'u.hr_unit_id', 'a.as_unit_id')
                ->whereIn('a.as_unit_id', auth()->user()->unit_permissions())
                ->whereIn('a.as_location', auth()->user()->location_permissions())
                ->whereNotIn('a.as_id', auth()->user()->management_permissions())
                ->where('a.as_status',1)
                ->orderBy('b.ben_id', 'desc')
                ->get();

            $perm = false;
            if(auth()->user()->canany(['Assign Benifit']) || auth()->user()->hasRole('Super Admin') ){
                $perm = true;
            }
            $routing = bank_routing();
            return DataTables::of($data)

            ->addColumn('payment_method', function($data){
                if($data->ben_bank_amount == 0 && $data->ben_cash_amount > 0){
                    $method = "Cash";
                }elseif($data->ben_bank_amount > 0 && $data->ben_cash_amount == 0){
                    $method = $data->bank_name;
                }else{
                    $method = $data->bank_name." & Cash";
                }
                return $method;
            })
            ->addColumn('bank_no', function ($data){
                if($data->ben_bank_amount == 0 && $data->ben_cash_amount > 0){
                    $no = "";
                }else{
                    $no = $data->bank_no;
                }
                return $no;
            })
            ->addColumn('routing_number', function ($data) use ($routing){
                if($data->ben_bank_amount == 0 && $data->ben_cash_amount > 0){
                    $no = "";
                }else{
                    $branchCode = substr($data->bank_no,0,3);
                    $no = $routing[$branchCode]->routing_no??'';
                }
                return $no;
            })
            ->addColumn('as_ot', function ($data){
                return $data->as_ot;
            })
            ->addColumn('action', function ($data) use ($perm) {
                if($perm){

                    return "<div class=\"btn-group\">
                        <a href=".url('hr/payroll/benefit/'.$data->ben_as_id)." class=\"btn btn-sm btn-success\" data-toggle=\"tooltip\" title=\"View\">
                            <i class=\"ace-icon fa fa-eye bigger-120\"></i>
                        </a> 
                        <a href=".url('hr/payroll/employee-benefit?associate_id='.$data->ben_as_id)." class=\"btn btn-sm btn-primary\" data-toggle=\"tooltip\" title=\"Edit\">
                            <i class=\"ace-icon fa fa-pencil bigger-120\"></i>
                        </a>
                    </div>";
                }else{
                    return '';
                }
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    public function benefitEdit($id)
    {

        $get_as_id = Employee::where('associate_id', $id)->first(['as_id']);
        $m_restriction =  auth()->user()->permitted_associate()->toArray(); //dd($m_restriction);
        $as_id=$get_as_id->as_id;

        // check if  id is restricted
        if (in_array($as_id, $m_restriction)) {

            return redirect()->to('hr/payroll/benefit_list')->with('error', 'You do not have permission!');
        }

        // check if  id is not restricted
        else  {

            $benefits= DB::table('hr_benefits AS b')
                ->where('b.ben_as_id','=', $id)
                ->where('b.ben_status','=','1')
                ->select(
                    'b.*'
                )
                ->first();
                
            $fixedSalary= DB::table('hr_fixed_emp_salary AS f')
                ->where('f.as_id','=', $id)
                ->select(
                    'f.*'
                )
                ->first();
                $structure= DB::table('hr_salary_structure')
                                ->where('status', 1)
                                ->select([
                                    'hr_salary_structure.*'
                                ])
                                ->first();
                // dd($structure);
                if(!empty($structure)){
                    $benefits->ben_medical= $structure->medical;
                    $benefits->ben_food= $structure->food;
                    $benefits->ben_transport= $structure->transport;

                    $basic=($benefits->ben_current_salary-($structure->medical+$structure->transport+$structure->food))/$structure->basic;
                    $benefits->ben_basic= number_format($basic, 3, '.', '');

                    $current = ($benefits->ben_current_salary-($structure->medical+$structure->transport+$structure->food))-$basic;
                    $benefits->ben_house_rent =number_format($current, 3, '.', '');
                }
            //Extra benefit item list
            $other_bnf_items= OtherBenefits::get();
            //associates existing Extra benefits
            $other_bnf_list= OtherBenefitAssign::where('associate_id', $id)->orderBy('item_id', "ASC")->pluck('item_id');
            $other_bnf_data= DB::table('hr_other_benefit_assign as b')
                                ->select([
                                    'b.*',
                                    'c.*'
                                ])
                                ->leftJoin('hr_other_benefit_item as c', 'b.item_id','=','c.id')
                                ->where('associate_id', $id)
                                ->get();


            //this code will add an extra column CHK to check whether one item is
            //selected for that user or not, if selected then we will show the checkbox as
            //checked
            foreach ($other_bnf_items as $obi) {
                $chk=false;
                for($i=0; $i<sizeof($other_bnf_list); $i++) {
                    if($obi->id == $other_bnf_list[$i]){
                        $chk=true;
                        break;
                    }
                }
                if($chk){
                    $obi->chk=1;
                }
                else{
                    $obi->chk=0;
                }
            }
            //end chk code
            // dd($other_bnf_items, $other_bnf_list, $other_bnf_data);
            return view('hr/payroll/benefit_edit',compact('benefits', 'structure', 'other_bnf_items','fixedSalary', 'other_bnf_data'));
        }
    }


    public function benefitUpdate(Request $request)
    {
        $user= Auth::user()->associate_id;
        $validator= Validator::make($request->all(), [
            'ben_id'                  => 'required|max:11',
            'ben_as_id'               => 'required|max:10|min:10|alpha_num',
            'ben_current_salary'      => 'required',
            'ben_cash_amount'         => 'required',
            'ben_bank_amount'         => 'required',
            'ben_basic'               => 'required',
            'ben_house_rent'          => 'required',
            'ben_medical'             => 'required',
            'ben_transport'           => 'required',
            'ben_food'                => 'required'
        ]);

        if($validator->fails())
        {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fillup all required fileds!.');
        }
        else
        {
            DB::table('hr_benefits')
            ->where('ben_as_id', $request->ben_as_id)
            ->update([
                'ben_as_id'          => $request->ben_as_id ,
                'ben_current_salary' => $request->ben_current_salary,
                'ben_cash_amount'    => $request->ben_cash_amount,
                'ben_bank_amount'    => $request->ben_bank_amount,
                'ben_basic'          => $request->ben_basic,
                'ben_house_rent'     => $request->ben_house_rent,
                'ben_medical'        => $request->ben_medical,
                'ben_transport'      => $request->ben_transport,
                'ben_food'           => $request->ben_food,
                'ben_status'         => 1 ,
                'updated_by'         => auth()->user()->id,
                'ben_updated_at'     => date('Y-m-d H:i:s')
            ]);

            // Full Salary Amount Update if Fixed checked
            if($request->fixed_check){


                    $check=FixedSalary::where('as_id',$request->ben_as_id)->exists();

                    // If Fixed Salary already exists then update
                    if($check){
                            DB::table('hr_fixed_emp_salary')
                               ->where('as_id', $request->ben_as_id)
                               ->update([

                                'joining_salary'    => $request->ben_joining_salary_fixed,
                                'fixed_amount'      => $request->ben_joining_salary_fixed,
                                'cash_amount'       => $request->ben_cash_amount_fixed,
                                'bank_amount'      => $request->ben_bank_amount_fixed,
                                'basic'             => $request->ben_basic_fixed,
                                'house_rent'        => $request->ben_house_rent_fixed,
                                'medical'           => $request->ben_medical_fixed,
                                'transport'         => $request->ben_transport_fixed,
                                'food'              => $request->ben_food_fixed,
                                'status'            => 1,
                                'updated_by'        => $user,
                                'updated_at'        => NOW()
                            ]);
                               $id=DB::table('hr_fixed_emp_salary')->where('as_id', $request->ben_as_id)->value('id');
                               log_file_write("Fixed Salary Updated", $id );

                            }
                    // If  Fixed Salary  Not exists then insert
                    else{

                            $fixSalary= new FixedSalary();
                            $fixSalary->as_id               = $request->ben_as_id ;
                            $fixSalary->joining_salary      = $request->ben_joining_salary_fixed ;
                            $fixSalary->fixed_amount        = $request->ben_joining_salary_fixed ;
                            $fixSalary->cash_amount         = $request->ben_cash_amount_fixed ;
                            $fixSalary->bank_amount         = $request->ben_bank_amount_fixed ;
                            $fixSalary->basic               = $request->ben_basic_fixed ;
                            $fixSalary->house_rent          = $request->ben_house_rent_fixed ;
                            $fixSalary->medical             = $request->ben_medical_fixed ;
                            $fixSalary->transport           = $request->ben_transport_fixed ;
                            $fixSalary->food                = $request->ben_food_fixed;
                            $fixSalary->status              = 1 ;
                            $fixSalary->created_by          = $user;
                            $fixSalary->created_at          = date('Y-m-d H:i:s');
                            $fixSalary->save();

                            log_file_write("Fixed Salary Saved", $fixSalary->id);
                    }

            }

            $id = DB::table('hr_benefits')->where('ben_as_id', $request->ben_as_id)->value('ben_id');
            log_file_write("Benefits Entry Updated", $id);

            return back()
                ->with('success', 'Benefit Updated Successfully!');
        }
    }
    // Other Benefit Store
    public function otherBenefitStore(Request $request){
        $user= Auth::user()->associate_id;

        //delete if other benefits exists
        OtherBenefitAssign::where('associate_id', $request->other_associate_id)->delete();

        if($request->has('item_id')){
            for($i=0; $i<sizeof($request->item_id); $i++){
                $data= new OtherBenefitAssign();
                $data->item_id = $request->item_id[$i];
                $data->item_description = $request->item_description[$i];
                $data->item_amount = $request->item_amount[$i];
                $data->associate_id = $request->other_associate_id;
                $data->updated_by = $user;
                $data->save();

                $id = $data->id;
                log_file_write("Other Benefits Entry Saved", $id);
            }

            return back()
                    ->with('success', 'Other Benefit saved Successfully!!');
        }
        else{
            return back()
            ->withInput()
            ->with('error', "save unsuccessfull!!!");
        }

    }

    public function getBenefitByID(Request $request)
    {
        $result['employee'] = get_employee_by_id($request->id);
        $result['benefit']= DB::table('hr_benefits')
                    ->where('ben_as_id', $request->id)
                    ->select('hr_benefits.*')
                    ->orderBy('ben_id', 'DESC')
                    ->first();

        if($result['benefit']){
            $result['flag']= true;
        }
        else{
            $result['flag']= false;
        }
        $top_management_salary = config('base.top_management_salary');
        if(in_array($request->id, $top_management_salary)){
            if(!auth()->user()->can('Management Salary Access')){
                toastr()->error($request->id.' information view restricted!');
                $result['flag']= false;
                $result['benefit'] = [];
            }
        }

        return response()->json($result);
    }

    # Associate Unit by Floor List
    public function getAssociates(Request $request)
    {
        // $date = date("Y-m-d", strtotime("$request->date"));
        $date = date("Y-m-d");
        // dd($date);

        // employee type wise data
        $employees = [];
        // if (!empty($request->emp_type) && !empty($request->unit) && !empty($request->date))
        if (!empty($request->emp_type) && !empty($request->unit) )
        {
            $employees = DB::table('hr_benefits AS b')
                            ->leftJoin('hr_as_basic_info AS a', 'b.ben_as_id', 'a.associate_id')
                            ->whereDate('a.as_doj', "<=", $date)
                            ->where('a.as_emp_type_id', $request->emp_type)
                            ->where('a.as_unit_id', $request->unit)
                            ->get();
        }
        else if (!empty($request->unit))
        {
            $employees = DB::table('hr_benefits AS b')
                            ->leftJoin('hr_as_basic_info AS a', 'b.ben_as_id', 'a.associate_id')
                            ->whereDate('a.as_doj', "<=", $date)
                            ->where('a.as_unit_id', $request->unit)
                            ->get();
        }
        // else if (!empty($request->date))
        // {
        //     $employees = DB::table('hr_benefits AS b')
        //                     ->whereDate('a.as_doj', "<=", $date)
        //                     ->leftJoin('hr_as_basic_info AS a', 'b.ben_as_id', 'a.associate_id')
        //                     ->get();
        // }

        // show user id
        $data['filter'] = "<input type=\"text\" id=\"AssociateSearch\" placeholder=\"Search an Associate\" autocomplete=\"off\" class=\"form-control\"/>";

        $data['result'] = "";
        $data['total'] = 0;
        foreach($employees as $employee)
        {
            $data['total'] += 1;
            $data['result'].= "<tr class='add'>
                                <td style=\"text-align: center;\"><input name=\"associate_id[]\" type=\"checkbox\" style=\"zoom: 1.5;\" value=\"$employee->associate_id\"></td>
                                <td><span class=\"lbl\">$employee->associate_id</span></td>
                                <td>$employee->as_name </td>
                               </tr>";
        }
        //dd($data);
        return $data;
    }

    //Arear salary give
    public function arearSalaryGive($associate_id){
        //Area Salary ----
        $arrear_data = DB::table('hr_salary_adjust_master as b')->where('b.associate_id', $associate_id)
                ->select([
                    'b.month',
                    'b.associate_id',
                    'b.year',
                    'c.amount',
                    'c.status',
                    'd.as_name',
                    'd.as_contact',
                    'e.hr_unit_name',
                    'e.hr_unit_name_bn',
                    'f.hr_department_name',
                    'f.hr_department_name_bn',
                    'g.hr_designation_name',
                    'g.hr_designation_name_bn',
                    'h.hr_bn_associate_name',
                ])
                ->leftJoin('hr_salary_adjust_details as c', 'c.salary_adjust_master_id', 'b.id')
                ->leftJoin('hr_as_basic_info as d','d.associate_id', 'b.associate_id')
                ->leftJoin('hr_unit as e','e.hr_unit_id', 'd.as_unit_id')
                ->leftJoin('hr_department as f','f.hr_department_id', 'd.as_department_id')
                ->leftJoin('hr_designation as g','g.hr_designation_id', 'd.as_designation_id')
                ->leftJoin('hr_employee_bengali as h','h.hr_bn_associate_id', 'd.associate_id')
                ->get();
        // dd($arrear_data);
                return view('hr/payroll/arear_salary_disburse', compact('arrear_data'));
    }

    //ajax call to update disbursement of arear salary
    public function arearSalarySave(Request $request){
        // dd($request->all());
        // $ids = SalaryAdjustMaster::where('associate_id',$request->ass_id)->pluck('id')->toArray();
        $ids = DB::table('hr_salary_adjust_master as b')
                                ->where(['b.associate_id'=>$request->ass_id, 'c.status' => 0])
                                ->leftJoin('hr_salary_adjust_details as c', 'c.salary_adjust_master_id', 'b.id')
                                ->pluck('b.id')->toArray();
        // dd($ids);
        //update status
        $lim = $request->not_given_months-$request->no_of_month;
        for($i=0; $i<$lim; $i++) {
            array_pop($ids);
        }
        // dd($ids);
        SalaryAdjustDetails::whereIn('salary_adjust_master_id', $ids)->update([
                                            'status'=>'1'
                                        ]);
        return back()->with('success', "Voucher Upadated");

    }

    public function promotion()
    {
        // ACL::check(["permission" => "hr_payroll_benefit_list"]);
        #-----------------------------------------------------------#
        $designationList = Designation::where('hr_designation_status', 1)->pluck("hr_designation_name", "hr_designation_id");
        
        return view('hr/payroll/promotion', compact('designationList'));
    }

    public function promotionList()
    {
        return view('hr/payroll/promotion_list');
    }

    public function promotionListData(Request $request)
    {
        if(isset($request->year)){
            $year = $request->year;
        }else{
            $year = date('Y');
        }
        $designation = designation_by_id();
        $department = department_by_id();
        $section = section_by_id();
        $unit = unit_by_id();
        $data = DB::table('hr_promotion AS inc')
                    ->select([
                        'inc.*',
                        'b.as_name',
                        'b.as_gender',
                        'b.as_doj',
                        'b.as_section_id',
                        'b.as_department_id',
                        'b.as_unit_id',
                        'b.as_location',
                        'b.as_emp_type_id',
                        'bn.hr_bn_associate_name',
                    ])
                    ->leftJoin('hr_as_basic_info AS b', 'b.associate_id', 'inc.associate_id')
                    ->leftJoin('hr_employee_bengali AS bn', 'bn.hr_bn_associate_id', 'b.associate_id')
                    ->whereIn('b.as_unit_id', auth()->user()->unit_permissions())
                    ->whereIn('b.as_location', auth()->user()->location_permissions())
                    ->whereYear('inc.effective_date', $year)
                    ->orderBy('inc.effective_date','desc')
                    ->get();

        $perm = check_permission('Manage Promotion');

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('as_unit_id', function($data) use ($unit){
                return $unit[$data->as_unit_id]?$unit[$data->as_unit_id]['hr_unit_short_name']:'';
            })
            ->editColumn('previous_designation_id', function ($data) use ($designation) {
                return $designation[$data->previous_designation_id]['hr_designation_name']??'';
            })
            ->editColumn('current_designation_id', function ($data) use ($designation) {
                return $designation[$data->current_designation_id]['hr_designation_name']??'';
            })
            ->addColumn('month', function ($data) {
                return date('F', strtotime($data->effective_date));
            })
            ->addColumn('action', function ($data) use ($perm, $designation,$section,$department, $unit) {
                if($perm){

                    if($data->as_emp_type_id == 3){

                        $letter = array(
                            'name' => $data->hr_bn_associate_name,
                            'prev_desg' => $designation[$data->previous_designation_id]['hr_designation_name_bn']??'',
                            'curr_desg' => $designation[$data->current_designation_id]['hr_designation_name_bn']??'',
                            'section' => $section[$data->as_section_id]['hr_section_name_bn']??'',
                            'effective_date' => eng_to_bn($data->effective_date),
                            'associate_id' => $data->associate_id,
                            'unit_name' => $unit[$data->as_unit_id]['hr_unit_name_bn']??''
                        );
                        if(in_array($data->as_unit_id, [2])){
                            $letter['name_head'] = 'উপ-মহাব্যবস্থাপক ';
                        }elseif(in_array($data->as_unit_id, [3])){
                            $letter['name_head'] = 'সহঃ মহাব্যবস্থাপক ';
                        }else{
                            $letter['name_head'] = 'ব্যবস্থাপক ';
                        }
                    }else{
                        $letter = array(
                            'name' => $data->as_name,
                            'prev_desg' => $designation[$data->previous_designation_id]['hr_designation_name']??'',
                            'curr_desg' => $designation[$data->current_designation_id]['hr_designation_name']??'',
                            'department' => $department[$data->as_department_id]['hr_department_name']??'',
                            'effective_date' => $data->effective_date,
                            'associate_id' => $data->associate_id,
                            'title' => ($data->as_gender == 'Male' ? 'Mr. ': 'Mrs. ').$data->as_name,
                            'doj' => $data->as_doj,
                            'unit_name' => $unit[$data->as_unit_id]['hr_unit_name']??''
                        );
                        if(in_array($data->as_unit_id, [1,2,4,5]) && $data->as_location != 12){
                            $letter['name_head'] = 'DEPUTY GENERAL MANAGER - HRD & M';
                        }else{
                            $letter['name_head'] = 'Assistant General Manager - HR';
                        }
                    }

                    $output = "<div class=\"btn-group\">
                        <a type=\"button\" href=".url('hr/payroll/promotion_edit/'.$data->id)." class=\"btn btn-xs btn-primary\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Edit\"><i class=\"fa fa-pencil\"></i></a> &nbsp;";
                    if($data->as_emp_type_id == 3){
                        $output .="<button type=\"button\" onclick='printLetter1(".json_encode($letter).")' class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Print\"><i class=\"fa fa-print\"></i></a></button"; 
                    }else{
                        $output .="<button type=\"button\" onclick='printEnLetter1(".json_encode($letter).")' class=\"btn btn-xs btn-danger\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Print\"><i class=\"fa fa-print\"></i></a></button"; 
                    }
                    $output .= "</div>";
                    return $output;
                }else{
                    return '';
                }
            })
            ->rawColumns(['action','month'])
            ->make(true);  
                             
    }

    public function storePromotion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'associate_id'           => 'required',
            'previous_designation_id' => 'required',
            'previous_designation'   => 'required',
            'current_designation_id' => 'required|max:11',
            'effective_date'         => 'required|date',
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                toastr()->error($message);
            }
            return back()->withInput();
        }
        $input = $request->all();

        DB::beginTransaction();
        unset($input['_token']);
        try {
            $check = Promotion::where('associate_id', $request->associate_id)->where('status', 0)->first();
            if($check){
                return back()->withInput()->with('error', 'This employee has already a pending request! <a href="'.url('hr/payroll/promotion_edit/'.$check->id).'">View</a>');
            }

            if($request->effective_date <= date('Y-m-d')){
                $input['status'] = 1;  
            }

            Promotion::create($input);

            if($input['status'] == 1){
                $emp = Employee::where("associate_id", $request->associate_id)->first();
                $emp->as_designation_id = $request->current_designation_id;
                $emp->save();

                // update salary sheet also
                $month = date('m', strtotime($request->effective_date));
                $year = date('Y', strtotime($request->effective_date));
                $t = date('t', strtotime($request->effective_date));

                $tableName = get_att_table($emp->as_unit_id);
              
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $emp->as_id, $t))
                        ->onQueue('salarygenerate')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);
            }

            DB::commit();
            toastr()->success('Promotion data stored! Employee will get promoted on the effective date!');
            return back();
        } catch (\Exception $e) {
            DB::rollback();
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }
    //Promotion Edit
    public function promotionEdit($id)
    {
        $designationList = Designation::where('hr_designation_status', 1)->pluck("hr_designation_name", "hr_designation_id");

        $promotion= DB::table('hr_promotion AS p')
                        ->select(
                            'p.*',
                            'b.as_name',
                            'b.as_gender',
                            'b.as_doj',
                            'b.as_pic',
                            'b.as_section_id',
                            'b.as_department_id',
                            'b.as_designation_id',
                            's.hr_section_name'
                        )
                        ->where('p.id', $id)
                        ->leftJoin('hr_as_basic_info as b','p.associate_id', 'b.associate_id')
                        ->leftJoin("hr_section AS s", "s.hr_section_id", "=", "b.as_section_id")
                        ->first();
        $designation = designation_by_id();
        $history = Promotion::where('associate_id', $promotion->associate_id)
                            ->orderBy('effective_date', 'DESC')->get();

        $isLatest = 1;

        

        if(count($history)>0){
            if($history->first()->id != $promotion->id){
                $isLatest = 0; 
            }
            $historyview = "";

            foreach ($history as $key => $h) {
                if($h->status == 0){
                    $historyview .= '<div class="promotions"> <i class="text-danger las la-exclamation-circle"></i>  ';
                }else{
                    $historyview .= '<div> <i class="text-success las la-check-circle"></i>  ';
                }
                $historyview .= $designation[$h->current_designation_id]['hr_designation_name']. '- <span style="font-size:11px;">'.date('d M, Y', strtotime($h->effective_date)).'</span></div>';
            }
            $last = $history->last();
            $historyview .= '<div> <i class="text-success las la-check-circle"></i> '.$designation[$h->previous_designation_id]['hr_designation_name']. '- <span class="badge bg-primary">Joined ('.date('d M, Y', strtotime($promotion->as_doj)).')</span></div>';
        }else{
            $historyview = "<span class='text-danger'>No record found!</span>";
        }

        return view('hr/payroll/promotion_edit', compact('promotion', 'designationList','historyview', 'designation','isLatest'));
    }

    public function updatePromotion(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'promotion_id'           => 'required',
            'associate_id'           => 'required',
            'previous_designation_id' => 'required|max:11',
            'current_designation_id' => 'required|max:11',
            'effective_date'         => 'required|date'
        ]);

        if ($validator->fails())
        {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fill-up all required fields!.');
        }
        else
        {
            $input = $request->all();
            $promotion = Promotion::findOrFail($request->promotion_id);
            $promotion->update($input);

            if($promotion->status == 1){
                $emp = Employee::where("associate_id", $request->associate_id)->first();
                $emp->as_designation_id = $request->current_designation_id;
                $emp->save();

                // update salary sheet also

                $month = date('m', strtotime($request->effective_date));
                $year = date('Y', strtotime($request->effective_date));
                $t = date('t', strtotime($request->effective_date));

                $tableName = get_att_table($emp->as_unit_id);
              
                $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $emp->as_id, $t))
                            ->onQueue('salarygenerate')
                            ->delay(Carbon::now()->addSeconds(2));
                            dispatch($queue);
            }

            return back()
                    ->with('success', 'Promotion updated Successfully!');
        }
    }


    //corn jobs
    public function promotionJobs()
    {
        $records = Promotion::where("status", 0)
                  ->where("effective_date", "<=", date("Y-m-d"))
                  ->get();

        foreach ($records as $item){

            $emp = Employee::where("associate_id", $request->associate_id)->first();
            $emp->as_designation_id = $request->current_designation_id;
            $emp->save();

            // update salary sheet also

            $month = date('m', strtotime($request->effective_date));
            $year = date('Y', strtotime($request->effective_date));
            $t = date('t', strtotime($request->effective_date));

            $tableName = get_att_table($emp->as_unit_id);
          
            $queue = (new ProcessUnitWiseSalary($tableName, $month, $year, $emp->as_id, $t))
                        ->onQueue('salarygenerate')
                        ->delay(Carbon::now()->addSeconds(2));
                        dispatch($queue);

            // update promotion 
            Promotion::where("id", $item->id)->update([
                'status' => 1
            ]);
        }
    }


    # Search Associate ID returns NAME & ID
    public function searchPromotedAssociate(Request $request)
    {
        $data = [];
        if($request->has('keyword'))
        {
            $search = $request->keyword;
            $data = DB::table("hr_benefits AS ben")
                ->select("b.associate_id", DB::raw('CONCAT_WS(" - ", b.associate_id, b.as_name) AS associate_name'))
                ->leftJoin("hr_as_basic_info AS b", "b.associate_id", "=", "ben.ben_as_id")
                ->where("b.associate_id", "LIKE" , "%{$request->keyword}%" )
                ->orWhere('b.as_name', "LIKE" , "%{$request->keyword}%" )
                ->get();
        }
        return response()->json($data);
    }

    # Search Associate Promotion Info
    public function promotedAssociateInfo(Request $request)
    {
        if($request->has('associate_id'))
        {

            $info = DB::table("hr_as_basic_info AS b")
                    ->select("b.associate_id", "b.as_doj", "b.as_designation_id", "d.hr_designation_name",'b.as_name','b.as_pic', 'd.hr_designation_position','b.as_gender','b.as_emp_type_id','s.hr_section_name')
                    ->leftJoin("hr_designation AS d", "d.hr_designation_id", "=", "b.as_designation_id")
                    ->leftJoin("hr_section AS s", "s.hr_section_id", "=", "b.as_section_id")
                    ->where("b.associate_id",  $request->associate_id)
                    ->first();

            if($info)
            {
                $date = $info->as_doj;
                $data['as_name'] = $info->as_name;
                $data['as_pic'] = emp_profile_picture($info);
                $data['previous_designation'] = $info->hr_designation_name;
                $data['section'] = $info->hr_section_name;
                $data['previous_designation_id'] = $info->as_designation_id;

                //update designations
                $designations = Designation::where('hr_designation_emp_type', $info->as_emp_type_id)
                ->where('hr_designation_status', 1)
                ->orderBy('hr_designation_position', 'ASC')
                ->get();

                $designation = designation_by_id();

                $history = Promotion::where('associate_id', $request->associate_id)
                            ->orderBy('effective_date', 'DESC')->get();

                if(count($history)>0){
                    $data['history'] = "";

                    foreach ($history as $key => $h) {
                        if($h->status == 0){
                            $data['history'] .= '<div class="promotions"> <i class="text-danger las la-exclamation-circle"></i>  ';
                        }else{
                            $data['history'] .= '<div> <i class="text-success las la-check-circle"></i>  ';
                        }
                        $data['history'] .= $designation[$h->current_designation_id]['hr_designation_name']. '- <span style="font-size:11px;">'.date('d M, Y', strtotime($h->effective_date)).'</span></div>';
                    }
                    $last = $history->last();
                    if($last && isset($designation[$last->previous_designation_id])){

                        $data['history'] .= '<div> <i class="text-success las la-check-circle"></i> '.$designation[$last->previous_designation_id]['hr_designation_name']. '- <span class="badge bg-primary">Joined ('.date('d M, Y', strtotime($date)).')</span></div>';
                    }
                }else{
                    $data['history'] = "<span class='text-danger'>No record found!</span>";
                }

                $data['designation'] = "<option value=''>Select Promoted Designation</option>";
                foreach ($designations as $value)
                {
                    $data['designation'] .= "<option value='$value->hr_designation_id'>$value->hr_designation_name</option>";
                }

                $data['status'] = true;
            }
            else
            {
                $data['status'] = false;
                $data['error'] = "Requested Associate's ID $request->associate_id don't have available data!";
            }
        }
        else
        {
            $data['status'] = false;
            $data['error'] = "No Associate Found!";
        }
        return response()->json($data);
    }

    # show associate benefit
    public function showAssociateBenefit(Request $request)
    {
        $info = DB::table("hr_as_basic_info AS b")
            ->select("b.associate_id", "b.as_name", "b.as_pic","b.as_gender", "d.hr_designation_name", "dpt.hr_department_name", "u.hr_unit_name")
            ->where('b.associate_id', $request->associate_id)
            ->leftJoin("hr_designation AS d", "d.hr_designation_id", "b.as_designation_id")
            ->leftJoin("hr_department AS dpt", "dpt.hr_department_id", "b.as_department_id")
            ->leftJoin("hr_unit AS u", "u.hr_unit_id", "b.as_unit_id")
            ->first();

        $benefit = Benefits::where('ben_as_id', $request->associate_id)
            ->first();

        $promotions = DB::table("hr_promotion AS p")
            ->select(
                "d1.hr_designation_name AS previous_designation",
                "d2.hr_designation_name AS current_designation",
                "p.eligible_date",
                "p.effective_date"
            )
            ->leftJoin("hr_designation AS d1", "d1.hr_designation_id", "=", "p.previous_designation_id")
            ->leftJoin("hr_designation AS d2", "d2.hr_designation_id", "=", "p.current_designation_id")
            ->where('p.associate_id', $request->associate_id)
            ->orderBy('p.effective_date', "DESC")
            ->get();
        $increments = Increment::where('associate_id', $request->associate_id)->orderBy('effective_date', 'DESC')->get();

        return view('hr/payroll/benefit', compact('info', 'benefit', 'promotions', 'increments'));
    }

    public function empRollback(Request $request)
    {
        $input = $request->all();
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $getEmployee = Employee::getEmployeeAssIdWiseSelectedField($input['associate_id'], ['as_name','as_id', 'as_unit_id', 'associate_id', 'shift_roaster_status']);
            if($getEmployee == null){
                $data['msg'] = 'Employee Not Found!';
                return $data;
            }

            // employee active
            Employee::where('associate_id', $getEmployee->associate_id)->update([
                'as_status' => 1,
                'as_status_date' => null
            ]);
            // given benefit delete
            $givenBenefit = HrAllGivenBenefits::where('associate_id', $getEmployee->associate_id)->delete();

            // attendance roll back
            $dates = displayBetweenTwoDates(date('Y-m').'-1', date('Y-m-d'));
            $year = date('Y');
            $month = date('m');
            if(count($dates) > 0){
              foreach ($dates as $key => $date) {
                $checkHolidayFlag = 0;
                // check holiday individual
                $getHoliday = HolidayRoaster::getHolidayYearMonthAsIdDateWise($year, $month, $getEmployee->associate_id, $date);
                if($getHoliday != null && $getHoliday->remarks == 'Holiday'){
                    $checkHolidayFlag = 1;
                }else if($getHoliday == null){
                    if($getEmployee->shift_roaster_status == 0){
                        $getYearlyHoliday = YearlyHolyDay::getCheckUnitDayWiseHoliday($getEmployee->as_unit_id, $date);
                        
                        if($getYearlyHoliday != null && $getYearlyHoliday->hr_yhp_open_status == 0){
                            $checkHolidayFlag = 1;
                            
                        }
                    }
                }

                if($checkHolidayFlag == 0){
                    $history = $this->attDataProcessRepository->attendanceReCallHistory($getEmployee->as_id, $date);
                    $getStatus = EmployeeHelper::employeeDayStatusCheckActionAbsent($getEmployee->associate_id, $date);
                }
              }
            }
            log_file_write($getEmployee->as_name ." - rollback to active: ", $getEmployee->as_id);
            DB::commit();
            return 'success';
        } catch (\Exception $e) {
            DB::rollback();
            $data['msg'] = $e->getMessage();
            return $data;
        }
    }

    public function excelDataUpload(Request $request)
    {
        return "controller access";
       
        DB::beginTransaction();
        try {
		    if ($request->hasFile('excelDataFile')) {
                $extension =pathinfo($request->file("excelDataFile")->getClientOriginalName(), PATHINFO_EXTENSION);
                if($extension!='xlsx' && $extension!='xls')
                {
                    $data["message"] = "Only .xls or .xlsx file supported!";
                    return $data;
                }
              
               }
               if ($extension=='xlsx' || $extension=='xls')
               { 
                $MFS = Excel::toArray(new addMFSAccountImport, request()->file('excelDataFile'));

                    foreach ($MFS[0] as $x =>$getData) {
                        if(DB::table('')->where('account_no',$getData[0])->where('associate_id',$getData[1])->exists())
                        {
                            $data["message"] = "This record already used!";
                            continue;
                        }
                        elseif($x==0)
                        {
                         continue;
                        }
                        else{
                           //SAVE
                        }
                        } 
			            }
                else
                {
                   //file not find
                }
              
              return 'Excel upload successfully';
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
               
                return response($data);
            }
            return response()->json($data);

        }

}
