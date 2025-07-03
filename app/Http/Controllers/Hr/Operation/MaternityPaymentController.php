<?php

namespace App\Http\Controllers\Hr\Operation;

use App\Helpers\Custom;
use App\Helpers\EmployeeHelper;
use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Hr\Absent;
use App\Models\Hr\EmployeeApproval;
use App\Models\Hr\Leave;
use App\Models\Hr\MaternityLeave;
use App\Models\Hr\MaternityMedical;
use App\Models\Hr\MaternityMedicalRecord;
use App\Models\Hr\MaternityNominee;
use App\Models\Hr\MaternityPayment;
use App\Models\Hr\SalaryAdjustDetails;
use App\Models\Hr\SalaryAdjustMaster;
use App\Models\Upazilla;
use App\Notifications\Hr\EmployeeNotification;
use App\Repository\Hr\LeaveRepository;
use App\Repository\Hr\MaternityRepository;
use App\Repository\Hr\PartialSalaryRepository;
use App\User;
use Carbon\Carbon;
use Collective\Html\HtmlFacade;
use DB,Response,DataTables,Validator, Cache;
use Illuminate\Http\Request;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\PmsModels\Accounts\CostCentre;

class MaternityPaymentController extends Controller
{
	protected $maternityRepository;

	protected $leaveRepository;

	protected $partialSalaryRepository;

	public function __construct(MaternityRepository $maternityRepository, LeaveRepository $leaveRepository, PartialSalaryRepository $partialSalaryRepository)
	{
		$this->maternityRepository = $maternityRepository;
		$this->partialSalaryRepository = $partialSalaryRepository;
	}

	public function index()
	{
		return view('hr.operation.maternity.maternity_list');
	}

	public function showForm()
	{

		return view('hr.operation.maternity.maternity_application');
	}

	public function report(Request $request)
	{

		$date = Carbon::now();
		$month = date('Y-m');
		if($request->month){
			$dates  = explode(('-'), $request->month);
			if(isset($dates[1]) ){
				$month = $request->month;
				$date = Carbon::createFromFormat("Y-m", $request->month);
			}else{
				$date = Carbon::now();
			}
		}

		$projected_edd_start = $date->copy()->addMonths(2)->firstOfMonth()->format('Y-m-d');
		$projected_edd_last = $date->copy()->addMonths(2)->lastOfMonth()->format('Y-m-d');

		$projected_leave_first = $date->copy()->firstOfMonth()->format('Y-m-d');
		$projected_leave_last = $date->copy()->lastOfMonth()->format('Y-m-d');

		$appoxleave = DB::table('hr_maternity_leave as l')
						->select(
							'l.*',
							'b.*',
							'p.first_payment'
						)
						->leftJoin('hr_as_basic_info AS b','l.associate_id', 'b.associate_id')
						->leftJoin('hr_maternity_payment AS p','p.hr_maternity_leave_id', 'l.id')
						->where('l.edd', '>=', $projected_edd_start)
						->where('l.edd', '<=', $projected_edd_last)
						->get();

		$appoxbacklist = DB::table('hr_maternity_leave as l')
						->select(
							'l.*',
							'b.*',
							'p.second_payment'
						)
						->leftJoin('hr_as_basic_info AS b','l.associate_id', 'b.associate_id')
						->leftJoin('hr_maternity_payment AS p','p.hr_maternity_leave_id', 'l.id')
						->where('l.leave_to', '>=', $projected_leave_first)
						->where('l.leave_to', '<=', $projected_leave_last)
						->where('l.status', 'Approved')
						->get();

		return view('hr.operation.maternity.maternity_report', compact('appoxleave','month','appoxbacklist'));
	}

	public function listData(Request $request)
	{
		$unit = unit_authorization_by_id()->toArray();
	    $unitIds = array_keys($unit);
	    $canAcc = auth()->user()->can('Maternity Payment');

	    $data = DB::table('hr_maternity_leave as l')
	        ->select([
	            'l.id', 'l.associate_id', 'l.status', 'l.complete_status',
	            'l.leave_from', 'l.doctors_clearence', 'l.applied_date', 'l.edd', 'l.leave_to',
	            'b.as_name', 'b.as_id', 'b.as_unit_id',
	            'm.id as medical',
	        ])
	        ->join('hr_as_basic_info as b', 'l.associate_id', '=', 'b.associate_id')
	        ->leftJoin('hr_maternity_medical as m', 'l.id', '=', 'm.hr_maternity_leave_id')
	        ->whereIn('b.as_unit_id', $unitIds)
	        ->orderByDesc('l.id');

	    return DataTables::of($data)
	        ->filter(function ($query) use ($request) {
	            if ($search = $request->get('search')['value']) {
	                $search = strtolower($search);
	                $query->where(function($q) use ($search) {
	                    $q->whereRaw('LOWER(l.associate_id) like ?', ["%{$search}%"])
	                      ->orWhereRaw('LOWER(b.as_name) like ?', ["%{$search}%"])
	                      ->orWhereRaw('LOWER(CAST(l.status AS CHAR)) like ?', ["%{$search}%"])
	                      ->orWhereRaw('LOWER(CAST(l.applied_date AS CHAR)) like ?', ["%{$search}%"])
	                      ->orWhereRaw('LOWER(CAST(l.leave_from AS CHAR)) like ?', ["%{$search}%"])
	                      ->orWhereRaw('LOWER(CAST(l.edd AS CHAR)) like ?', ["%{$search}%"])
	                      ->orWhereRaw('LOWER(CAST(l.leave_to AS CHAR)) like ?', ["%{$search}%"]);
	                });
	            }
	        })
	        ->addIndexColumn()
	        ->editColumn('associate_id', function ($row) {
	            return '<a href="'.url("hr/recruitment/employee/show/{$row->associate_id}").'" class="employee-att-details">'.$row->associate_id.'</a>';
	        })
	        ->editColumn('status', function ($row) {
	            if ($row->complete_status == 1) {
	                return 'Approved';
	            } elseif ($row->complete_status == 2) {
	                return "<a data-toggle='tooltip'>Rejected</a>";
	            } else {
	                return 'Pending';
	            }
	        })
	        ->addColumn('action', function ($row) use ($canAcc) {
	            $buttons = '<div class="center">';
	            $buttons .= '<a class="btn btn-sm btn-primary" data-toggle="tooltip" title="View" href="' . url('hr/operation/maternity-leave/' . $row->id) . '"><i class="las la-eye"></i></a>';

	            if ($canAcc) {
	                $buttons .= '<a class="btn btn-sm btn-primary" data-toggle="tooltip" title="Medical Process" href="' . url('hr/operation/maternity-medical-process/' . $row->id) . '"><i class="las la-stethoscope"></i></a>';

	                if ($row->status == 'Approved') {
	                    if ($row->complete_status == 0) {
	                        $buttons .= '<a class="btn btn-sm btn-warning text-white" data-toggle="tooltip" title="Pending for approval"><i class="fa fa-ban"></i></a>';
	                    } elseif ($row->complete_status == 2) {
	                        $buttons .= "<a class='btn btn-sm btn-danger reprocess text-white' data-associate='{$row->associate_id}' data-as_id='{$row->as_id}' data-id='{$row->id}' data-name='{$row->as_name}' data-salary-date='{$row->leave_from}' data-toggle='tooltip' title='Re-process for approval'><i class='fa fa-undo'></i></a>";
	                    } else {
	                        $buttons .= '<a class="btn btn-sm btn-danger" href="' . url('hr/operation/maternity-leave/' . $row->id) . '">Pay</a>';
	                        $buttons .= '<a class="btn btn-sm btn-warning" href="#"><i class="las la-file-invoice-dollar"></i></a>';
	                    }
	                } else {
	                    if ($row->doctors_clearence) {
	                        $buttons .= '<a class="btn btn-sm btn-danger" href="' . url('hr/operation/maternity-leave/' . $row->id) . '">Approve</a>';
	                    }
	                }
	            }

	            $buttons .= '</div>';
	            return $buttons;
	        })
	        ->rawColumns(['associate_id', 'status', 'action'])
	        ->make(true);
	}

	public function previewBenefits($id)
	{
		$leave = MaternityLeave::with('payment','employee')->findOrFail($id);
		$employee = get_employee_by_id($leave->associate_id);
		$payment = $leave->payment;
		$salary_history  =  json_decode($payment->salary_history??'');
		$benefits  = json_decode($payment->salary??'');

		return view('hr.operation.maternity.payment_slip', compact('leave','employee','payment','salary_history','benefits'))->render();
	}

	public function leaveApplication(Request $request)
	{
		$validator= Validator::make($request->all(),[
            'associate'=>'required',
    		'applied_date'=>'required'
    	]);
    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput()
    			->with('error', 'Please fillup all required fields!');
    	}
    	else
        {
        	// update leave application
        	if($request->leave_id){
        		if($this->update($request) == 'success'){
        			return back()->with('success', 'Leave Application updated Successfully');
        		}else{
        			return back()->with('error', 'Leave Application not found!');
        		}
        	}

        	// check maternity exist
        	// $check = MaternityLeave::where(['associate_id' => $request->associate, 'status' => '0'])->first();
        	$check = MaternityLeave::where('associate_id', $request->associate)->where('status', '!=', 'Approved')->first();
        	
        	if($check){
        		return back()
    			->withInput()
    			->with('error', 'Already have a pending request !  <a href="'.url('hr/operation/maternity-leave/'.$check->id).'"> View </a>');
        	}
         	DB::beginTransaction();
         	try {
         		$usg_report = '';
         		if($request->hasFile('usg_report')){
	                $file = $request->file('usg_report');
	                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
	                $dir  = '/assets/files/maternity/';
	                $file->move( public_path($dir) , $filename );
	                $usg_report = $dir.$filename;
	            }

         		$application = new MaternityLeave();
         		$application->associate_id = $request->associate;
         		$application->applied_date = $request->applied_date;
         		$application->edd = $request->edd;
         		$application->no_of_son = $request->no_of_son;
         		$application->no_of_daughter = $request->no_of_daughter;
         		$application->last_child_age = $request->last_child_age;
         		$application->husband_name = $request->husband_name;
         		$application->husband_age = $request->husband_age;
         		$application->husband_occupasion = $request->husband_occupasion;
         		$application->usg_report = $usg_report;
         		$application->created_by = auth()->id();
         		$application->save();

         		DB::commit();
         		// log_file_write("Maternity leave application for ".$request->associate_id, $application->id);

            	return redirect('hr/operation/maternity-leave/'.$application->id)->with('success', 'Maternity leave application saved successfully and proceeded to doctor for checkup!');
            }
            catch (\Exception $e) {
            	DB::rollback();
            	$bug = $e->getMessage();
            	return redirect()->back()->with('error',$bug);
          	}

    	}
	}

	public function update($request)
	{
 		$application = MaternityLeave::findOrFail($request->leave_id);
 		$application->applied_date = $request->applied_date;
 		$application->edd = $request->edd;
 		$application->no_of_son = $request->no_of_son;
 		$application->no_of_daughter = $request->no_of_daughter;
 		$application->last_child_age = $request->last_child_age;
 		$application->husband_name = $request->husband_name;
 		$application->husband_age = $request->husband_age;
 		$application->husband_occupasion = $request->husband_occupasion;

		if($request->hasFile('usg_report')){
            $file = $request->file('usg_report');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $dir  = '/assets/files/maternity/';
            $file->move( public_path($dir) , $filename );
            $usg_report = $dir.$filename;

	 		$application->usg_report = $usg_report ;
        }

 		$application->save();

 		log_file_write("Maternity leave application updated for ".$request->associate_id, $application->id);

 		return 'success';

	}

	public function process($id, Request $request)
	{
		if(auth()->user()->hasRole('Buyer Mode')){
            return redirect("hrm/operation/maternity-leave/$id");
        }
		//$this->maternityRepository->set();
		$leave = MaternityLeave::with('medical','medical.record')->findOrFail($id);
		$employee = get_employee_by_id($leave->associate_id);
		$district = District::pluck('dis_name', 'dis_id')->toArray();
		$upzila = Upazilla::pluck('upa_name', 'upa_id')->toArray();
		$tabs = array(
			'initial_checkup' => false,
			'routine_checkup' => false,
			'doctors_clearence' => false,
			'leave_approval' => false,
			'reports' => false,
			'verification' => false,
			'payment' => false,
		);
		$view = '';

		if($leave->medical){
			$tabs['initial_checkup'] = true;
			if(count($leave->medical->record) > 0 ){
				$tabs['routine_checkup'] = true;
				if($leave->doctors_clearence == 1){
					$tabs['doctors_clearence'] = true;
				}
				if($leave->status == 'Approved'){
					$tabs['leave_approval'] = true;
					$tabs['reports'] = true;

					$payment = MaternityPayment::where('hr_maternity_leave_id', $leave->id)->first();
					$salary_history  =  json_decode($payment->salary_history??'');
					$benefits  = json_decode($payment->salary??'');
					
					//process 2nd payment
					$pd = request()->has('pd') ? request()->pd : '';
					$pt = request()->has('pt') ? request()->pt : '';
					if($pt && $pt == 2 && $pd){
						if($payment->bill_receive_id1){
							$first_bill_info = BillReceive::find($payment->bill_receive_id1);
							$billReceive = [
								'code' => 'BL'.date('ymdHis'),
								'invoice_no' => date('ymd'). rand(1000, 9999),
								'bill_receive_type' => 73,
								'department_id' => $first_bill_info->department_id,
								'amount' => $payment->second_payment,
								'remarks' => 'Maternity Leave Payment - 2',
								'currency' => 2,
								'cost_center' => $first_bill_info->cost_center,
								'unit_id' => $first_bill_info->unit_id,
								'supplier_type' => '',
								'supplier_name' => $first_bill_info->supplier_name,
								'bill_of_date' => date('Y-m-d'),
								'created_by' => auth()->user()->id,
								'author_id' => auth()->user()->id,
								'tt_rtgs' => 1,
								'is_draft' => 2
							];

							$result = BillReceive::create($billReceive);
							$payment->bill_receive_id2 = $result->id;
							$payment->save();
							BillReceiveHistory::create([
								'bill_recieve_id' => $result->id,
								'status' => 0,
								'receive_status' => 0,
								'comment' => 'New Bill Created',
								'date' => date('Y-m-d'),
								'created_by' => auth()->user()->id
							]);	

							return redirect('hr/operation/maternity-leave/'.$leave->id);
						}							
					}					

					$view = view('hr.operation.maternity.payment_slip', compact('leave','employee','payment','salary_history','benefits'))->render();
				}

			}
		}

		return view('hr.operation.maternity.leave_process',compact('leave','employee', 'tabs','view', 'district', 'upzila'));

	}

	public function medicalProcess($id, Request $request)
	{

		$leave = MaternityLeave::with('medical','medical.record')->findOrFail($id);

		$employee = get_employee_by_id($leave->associate_id);

		return view('hr.operation.maternity.maternity_doctor',compact('leave','employee'));

	}

	public function storeMedicalBasic(Request $request)
	{
		$validator= Validator::make($request->all(),[
            'hr_maternity_leave_id'=>'required',
    		'blood_group'=>'required',
    		'edd' => 'required'

    	]);
    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput()
    			->with('error', 'Please fillup all required fields!');
    	}
    	else
        {
        	
         	DB::beginTransaction();
         	try {

         		$check = MaternityMedical::where(['hr_maternity_leave_id' => $request->hr_maternity_leave_id])->first();
	        	if($check){
	        		// update data
	        		$check->hr_maternity_leave_id = $request->hr_maternity_leave_id;
	         		$check->blood_group = $request->blood_group;
	         		$check->checkup_date = $request->checkup_date;
	         		$check->lmp = $request->lmp;
	         		$check->edd = $request->edd;
	         		$check->anemia = $request->anemia;
	         		$check->heart = $request->heart;
	         		$check->lungs = $request->lungs;
	         		$check->rash = $request->rash;
	         		$check->others = $request->others;
	         		$check->past_major_diseases = $request->past_major_diseases;
	         		$check->pregnant_complexity = $request->pregnant_complexity;
	         		$check->pregnant_complexity_details = $request->pregnant_complexity_details;
	         		$check->operation = $request->operation;
	         		$check->operation_details = $request->operation_details;
	         		$check->stl_rtl = $request->stl_rtl;
	         		$check->stl_rtl_details = $request->stl_rtl_details;
	         		$check->drug_addiction = $request->drug_addiction;
	         		$check->drug_addiction_details = $request->drug_addiction_details;
	         		$check->alergy = $request->alergy;

	         		$check->save();

	         		DB::commit();
	         		log_file_write("Maternity leave medical information for ".$request->associate_id, $check->id);
	            	return back()
	                    ->with('success', 'Maternity basic checkup updated successfully!');

	        	}else{
	         		$med = new MaternityMedical();;
	         		$med->hr_maternity_leave_id = $request->hr_maternity_leave_id;
	         		$med->blood_group = $request->blood_group;
	         		$med->checkup_date = $request->checkup_date;
	         		$med->lmp = $request->lmp;
	         		$med->edd = $request->edd;
	         		$med->anemia = $request->anemia;
	         		$med->heart = $request->heart;
	         		$med->lungs = $request->lungs;
	         		$med->rash = $request->rash;
	         		$med->others = $request->others;
	         		$med->past_major_diseases = $request->past_major_diseases;
	         		$med->pregnant_complexity = $request->pregnant_complexity;
	         		$med->pregnant_complexity_details = $request->pregnant_complexity_details;
	         		$med->operation = $request->operation;
	         		$med->operation_details = $request->operation_details;
	         		$med->stl_rtl = $request->stl_rtl;
	         		$med->stl_rtl_details = $request->stl_rtl_details;
	         		$med->drug_addiction = $request->drug_addiction;
	         		$med->drug_addiction_details = $request->drug_addiction_details;
	         		$med->alergy = $request->alergy;
	         		$med->created_by = auth()->id();
	         		$med->save();

	         		DB::commit();
	         		log_file_write("Maternity leave medical for ".$request->associate_id, $med->id);
	            	return back()
	                    ->with('success', 'Maternity basic checkup saved successfully! Please fillup first routine checkup!');

	        	}


            }
            catch (\Exception $e) {
            	DB::rollback();
            	$bug = $e->getMessage();
            	return redirect()->back()->with('error',$bug);
          }

    	}
	}

	public function doctorsClearance($id, Request $request)
	{
		$leave = MaternityLeave::with('medical','medical.record')->findOrFail($id);

		$employee = get_employee_by_id($leave->associate_id);

		return view('hr.operation.maternity.doctors_clearence',compact('leave','employee'));
	}

	public function clearenceLetter(Request $request)
	{
		$validator= Validator::make($request->all(),[
            'hr_maternity_leave_id'=>'required',
    		'edd'=>'required',
    		'leave_from_suggestion' => 'required'

    	]);
    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput()
    			->with('error', 'Please fillup all required fields!');
    	}
    	else
        {
        	$leave = MaternityLeave::findOrFail($request->hr_maternity_leave_id);
        	if($leave->doctors_clearence == 1){
        		return redirect('hr/operation/maternity-leave/doctors-clearence/'.$request->hr_maternity_leave_id);
        	}
        	$leave->edd = $request->edd;
        	$leave->leave_from_suggestion = $request->leave_from_suggestion;
        	$leave->doctors_clearence = 1;
        	$leave->status = 'Processing';
        	$leave->save();

        	return redirect('hr/operation/maternity-leave/doctors-clearence/'.$request->hr_maternity_leave_id)->with('success', 'Maternity leave clearance by doctor and proceed to HR!');
        }

	}

	public function storeMedicalRecord(Request $request)
	{
		$validator= Validator::make($request->all(),[
            'hr_maternity_medical_id'=>'required',
    		'checkup_date'=>'required',
    		'weight' => 'required',
    		'bp' => 'required',
    		'next_checkup_date' => 'required'

    	]);
    	if($validator->fails()){
    		return back()
    			->withErrors($validator)
    			->withInput()
    			->with('error', 'Please fillup all required fields!');
    	}
    	else
        {
        	
         	DB::beginTransaction();
         	try {

         		/*$check = MaternityMedicalRecord::findOrFail($request->id)->first();
	        	if($check){
	        		// update data
	         		$//check->save();

	         		DB::commit();
	         		log_file_write("Maternity leave medical record information for ".$request->associate_id, $check->id);
	            	return back()
	                    ->with('success', 'Maternity routine checkup updated successfully!');


	        		DB::commit();
	         		log_file_write("Materny leave medical information application for ".$request->associate_id, $application->id);
	            	return back()
	                    ->with('success', 'Maternity leave application saved succesfully and proceeded to doctor for verification!');
	        	}else{*/
	         		$med = new MaternityMedicalRecord();;
	         		$med->hr_maternity_medical_id = $request->hr_maternity_medical_id;
	         		$med->checkup_date = $request->checkup_date;
	         		$med->weight = $request->weight;
	         		$med->bp = $request->bp;
	         		$med->edema = $request->edema;
	         		$med->jaundice = $request->jaundice;
	         		$med->uterus_height = $request->uterus_height;
	         		$med->baby_position = $request->baby_position;
	         		$med->baby_movement = $request->baby_movement;
	         		$med->baby_heartbeat = $request->baby_heartbeat;
	         		$med->albumine = $request->albumine;
	         		$med->sugar = $request->sugar;
	         		$med->others = $request->others;
	         		$med->next_checkup_date = $request->next_checkup_date;
	         		$med->comments = $request->comments;
	         		$med->created_by = auth()->id();
	         		$med->save();

	         		DB::commit();
	         		log_file_write("Maternity leave medical routine checkup for ".$request->associate_id, $med->id);
	            	return back()
	                    ->with('success', 'Maternity routine checkup saved successfully!');

	        	/*}*/


            }
            catch (\Exception $e) {
            	DB::rollback();
            	$bug = $e->getMessage();
            	return redirect()->back()->with('error',$bug);
          }

    	}
	}	


	public function approve(Request $request)
	{
		$leave = MaternityLeave::with('medical','medical.record')->findOrFail($request->hr_maternity_leave_id);
		//dd($leave);
		$view = '';
		DB::beginTransaction();
		try{
			if($leave->status == 'Processing'){
				$employee = get_employee_by_id($leave->associate_id);				
				$employeeHistory = $this->maternityRepository->getCurrentEmployeeInformationStructure($employee);
				$leave->leave_from = $request->leave_from;
				$leave->leave_to = $request->leave_to;
				$leave->status = 'Approved';
				$leave->unit_id = $employee->as_unit_id;
				$leave->employee_history = json_encode($employeeHistory);
				$leave->save();
				
				if($leave){
					# update employee status
					DB::table('hr_as_basic_info')
		            ->where('associate_id', $leave->associate_id)
		            ->update([
		                 'as_status' => 6,  
		                 'as_status_date' => $request->leave_from 
		            ]);

		            # store leave record
		            Leave::create([
		            	'leave_ass_id' => $leave->associate_id,
		            	'leave_type' => 'Maternity',
		            	'leave_from' => $request->leave_from,
		            	'leave_to' => $request->leave_to,
		            	'leave_applied_date' => $leave->applied_date,
		            	'leave_status' => 1,
		            	'leave_updated_by' => auth()->user()->associate_id
		            ]);

		            
		            # remove absent record
		            Absent::where('associate_id',$leave->associate_id)
		            ->where('date','>=',$request->leave_from)
		            ->where('date','<=',$request->leave_to)
		            ->delete();

					# store nominee information

					$nominee = new MaternityNominee();
					$nominee->hr_maternity_leave_id = $request->hr_maternity_leave_id;
					$nominee->nominee = $request->nominee;
					$nominee->fathers_name = $request->fathers_name;
					$nominee->mobile_no = $request->mobile_no;
					$nominee->pr_house_no = $request->pr_house_no;
					$nominee->pr_road_no = $request->pr_road_no;
					$nominee->pr_village = $request->pr_village;
					$nominee->pr_post = $request->pr_post;
					$nominee->pr_upzila = $request->pr_upzila;
					$nominee->pr_district = $request->pr_district;
					$nominee->per_village = $request->per_village;
					$nominee->per_post = $request->per_post;
					$nominee->per_upzila = $request->per_upzila;
					$nominee->per_district = $request->per_district;
					$nominee->created_by = auth()->id();
					$nominee->save();

					// $leave->status = 'Processing';
					
					
					$salary_date = Carbon::parse($request->leave_from)->subDays(1);
					
					$view = $this->maternityRepository->processMaternityPayment($leave, $employee, $request);

					// check approval process
		            $getProcess = MaternityLeave::getProcess();
		            if($getProcess != null && count($getProcess->active_process) > 0){
		                $firstStage = $getProcess->active_process[0];
		                $approval = [
		                    'as_id' => $employee->as_id,
		                    'process_id' => $firstStage->id,
		                    'approval_name' => 'maternity',
		                    'description' => 'Maternity',
		                    'subject_type' => 'App\Models\Hr\MaternityLeave',
		                    'subject_id' => $leave->id,
		                    'causer_type' => 'App\User',
		                    'causer_id' => auth()->user()->id,
		                    'position' => 1,
		                    'stage_status' => $firstStage->serial,
		                    'permission' => $firstStage->permission,
		                ];

		                EmployeeApproval::insertOrIgnore($approval);
		                $approval['notifiable_type'] = 'maternity';
		                
		                $user = User::findOrFail(auth()->user()->id);
		                $user->notify(new EmployeeNotification($approval));
		                
		            }else{
		                $leave->update(['complete_status' => 1]);
		            }

					$payment = MaternityPayment::where('hr_maternity_leave_id', $request->hr_maternity_leave_id)->first();
					$cost_center = CostCentre::where([
						'hr_unit_id' => $employee->as_unit_id, 
						'hr_department_id' => $employee->as_department_id
					])->first();
					$billReceive = [
						'code' => 'BL'.date('ymdHis'),
						'invoice_no' => date('ymd'). rand(1000, 9999),
						'bill_receive_type' => 73,
						'department_id' => $employee->as_department_id,
						'amount' => $payment->first_payment,
						'remarks' => 'Maternity Leave Payment - 1',
						'currency' => 2,
						'cost_center' => $cost_center ? $cost_center->id : null,
						'unit_id' => $employee->as_unit_id,
						'supplier_type' => '',
						'supplier_name' => $employee->as_name.' - '.$employee->associate_id,
						'bill_of_date' => date('Y-m-d'),
						'created_by' => auth()->user()->id,
						'author_id' => auth()->user()->id,
						'tt_rtgs' => 1,
						'is_draft' => 2
					];

					$result = BillReceive::create($billReceive);
					$payment->bill_receive_id1 = $result->id;
					$payment->save();
					BillReceiveHistory::create([
						'bill_recieve_id' => $result->id,
						'status' => 0,
						'receive_status' => 0,
						'comment' => 'New Bill Created',
						'date' => date('Y-m-d'),
						'created_by' => auth()->user()->id
					]);

		            Cache::forget('maternity_approval_count');
					DB::commit();

					$processPartialSalary   = $this->partialSalaryRepository->process(
	                    $employee, 
	                    $salary_date, 
	                    6
	                );
					if($processPartialSalary->status == 1){
						$salary = $processPartialSalary->salary;
						$view .= view('hr.common.partial_salary_sheet', compact('salary','employee', 'payment'))->render();
					}
				}				
			}
			
			return response(['view' => $view, 'back' => url('hr/operation/maternity-leave', $request->hr_maternity_leave_id)]);
		}catch(\Exception $e){
			DB::rollback();
			// dd($e);
			return response(['view' => $e->getMessage()]);
		}
	}

	public function getMaternityEmployees(Request $request){
		

		$emp_list = DB::table('hr_leave as b')->select([
										'b.leave_ass_id',
										'b.leave_status',
										'c.as_id',
										'c.as_name'
									])
								->leftJoin('hr_as_basic_info as c', 'c.associate_id','=','b.leave_ass_id')
								->where([
											'b.leave_type' => 'Maternity',
											'b.leave_status' => $request->approval_status, 
											'c.as_unit_id' => $request->unit_id 
										])
								->get();

		return Response::json($emp_list);
	}

	public function getMaternityEmployeeDetails(Request $request)
	{

		$emp_details = DB::table('hr_leave as b')->select([
							'b.*',
							'c.as_name',
							'd.hr_unit_name_bn',
							'd.hr_unit_short_name',
							'd.hr_unit_address_bn',
							'e.hr_bn_associate_name',
							'f.hr_department_name',
							'f.hr_department_name_bn',
							'g.hr_section_name',
							'g.hr_section_name_bn',
							'h.hr_subsec_name',
							'h.hr_subsec_name_bn',
							'k.hr_designation_name_bn',
							'j.status as maternity_salary_given_status'
						])
						->leftJoin('hr_as_basic_info as c', 'c.associate_id', 'b.leave_ass_id')
						->leftJoin('hr_unit as d', 'd.hr_unit_id', 'c.as_unit_id')
						->leftJoin('hr_employee_bengali as e', 'e.hr_bn_associate_id', 'b.leave_ass_id')
						->leftJoin('hr_department as f', 'f.hr_department_id', 'c.as_department_id')
						->leftJoin('hr_section as g', 'g.hr_section_id', 'c.as_section_id')
						->leftJoin('hr_subsection as h', 'h.hr_subsec_id', 'c.as_subsection_id')
						->leftJoin('hr_salary_adjust_master as i', 'i.associate_id', 'b.leave_ass_id')
						->leftJoin('hr_salary_adjust_details as j', 'j.salary_adjust_master_id', 'i.id')
						->leftJoin('hr_designation as k', 'k.hr_designation_id', 'c.as_designation_id')
						->where([
									'c.as_id'=>$request->emp_id
								])
						->first();

		// dd($emp_details);exit;

		//maternity payble calculation...
		$month_duration = (int) (date_diff(date_create($emp_details->leave_to), date_create($emp_details->leave_from))->format("%a")/ 30);
		$from_month =(int) date('m', strtotime($emp_details->leave_from));
		$from_Y 	=(int) date('Y', strtotime($emp_details->leave_from));
		$to_month  	=(int) date('m', strtotime($emp_details->leave_to));
		$to_Y  		=(int) date('Y', strtotime($emp_details->leave_to));

		// dd($from_month, $from_Y, $to_month, $to_Y);

		$current_salary = DB::table('hr_benefits')->where('ben_as_id', $emp_details->leave_ass_id)
												  ->select('ben_basic', 'ben_current_salary')
												  ->first();
		$total_payable  = $current_salary->ben_current_salary * $month_duration;
		// dd($total_payable);exit;
		
		$emp_details->month_duration = $month_duration; 
		$emp_details->current_salary = $current_salary->ben_current_salary;
		$emp_details->total_payable  = $total_payable;
		$emp_details->from_month  = $from_month;
		$emp_details->from_Y  = $from_Y;
		$emp_details->to_month  = $to_month;
		$emp_details->to_Y  = $to_Y;
		$emp_details->basic_sal  = $current_salary->ben_basic;

		// dd($emp_details);exit;

		return Response::json($emp_details);

	}

	public function saveMaternityDisburse(Request $request)
	{

		try{
				$m = (int) date('m', strtotime($request->from));
				$y = (int) date('Y', strtotime($request->from));
				$month_diff = (int) $request->duration;
				$_amount    = (float) $request->amount;

				// dd($m,$y,$month_diff,$_amount,$request->emp_ass );exit;

				for($j=0; $j<$month_diff; $j++ ){
				//-----------master data insert
				    $master = new SalaryAdjustMaster();
				    $master->associate_id = $request->emp_ass;
				    if($m > 12){
				        $m=1;
				        $y+=1;
				        $master->month    = $m;
				        $master->year     = $y;
				        $m+=1;
				    }
				    else{
				        $master->month    = $m;
				        $master->year     = $y;
				        $m+=1;
				    }
				    
				    $master->save();


				//-----------details insert
				    $detail = new SalaryAdjustDetails();
				    $detail->salary_adjust_master_id = $master->id;
				    $detail->date                    = date('Y-m-d');
				    $detail->amount                  = $_amount;
				    $detail->type                    = 4;  //4 is for maternity salary...
				    $detail->status                  = 1;  //1 means given
				    $detail->save();
				}   

			 	return Response::json(1);

		}catch(\Exception $e){
			return Response::json(0);
		}
			
        //-----------------------------------------------------------------------------
	}


}