<?php

namespace App\Http\Controllers\BillTracking;

use App\User;
use Exception;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
use App\Models\Merch\MrSampleCourier;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\PmsModels\HrDepartment;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Services\Finance\FinanceService;
use App\Models\BillTracking\GRIRPassModel;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\BillTracking\ChildAccountHead;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Services\BillTracking\BillTrackingService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\Accounts\Entry;
use App\Notifications\BillReceive\BillSubmissionNotification;

use App\Models\Commercial\MrBuyer;
use App\Models\PmsModels\Suppliers;
use App\Models\Transport\TrVehicle;
use App\Models\Inventory\MrSupplier;
use App\Models\Transport\TrSupplier;
use App\Models\Commercial\Setup\CnfAgent;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\Commercial\InsuranceCompany;
use App\Models\Commercial\Setup\ExportForwarder;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Merch\SubContractSupplier;
use App\Models\PmsModels\FCLCustomer;
use App\Models\PmsModels\Utilities;
use App\Models\PmsModels\OfficeFactoryRentSupplier;
use App\Models\PmsModels\LicenseRenewalSupplier;

class BillApprovalController extends Controller
{

    protected $billTrackingService;
    public function __construct(BillTrackingService $billTrackingService)
    {
        $this->billTrackingService = $billTrackingService;
        ini_set('zlib.output_compression', 1);
    }

    protected const SUPPLIER_TYPE = [
        0 => 'App\User',
        1 => 'App\Models\Merch\Supplier',
        2 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\Suppliers',
        3 => 'App\Models\Merch\Supplier',//'App\Models\Transport\TrSupplier',
        4 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\ShippingCompany',
        5 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\ExportForwarder',
        6 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\InsuranceCompanyName',
        7 => 'App\Models\Transport\TrVehicle',
        8 => 'App\Models\Merch\Supplier',//'App\Models\Commercial\Setup\CnfAgent',
        9 => 'App\Models\Commercial\MrBuyer',
        10 => 'App\Models\Merch\Supplier',//'App\Models\Merch\SubContractSupplier',
        11 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\FCLCustomer',
        12 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\Utilities',
        13 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\OfficeFactoryRentSupplier',
        15 => 'App\Models\Merch\Supplier',//'App\Models\PmsModels\LicenseRenewalSupplier',
    ];

    public function index(Request $request)
    {
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['units'] = Unit::get();
        $data['departments'] = HrDepartment::get();
        $data['seasons'] = BillReceive::whereNotNull('season')->where('season', '!=', '')->select('season')->groupBy('season')->get();
        $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        $data['buyers'] = DB::table('mr_buyer')->selectRaw("b_id,b_name")->get()->keyBy('b_id');
        $data['get_buyers'] = DB::table('mr_buyer')->selectRaw("b_id as id,b_name as name")->orderBy('b_name', 'asc')->get();
        $data['custom_column'] = auth()->user()->employee->as_department_id == 53 || auth()->user()->hasRole('Super Admin') ? true : false;
        $data['search_text'] = $request->search_text;
        $data['req_sc'] = request()->has('sc');
        $data['local_supplier'] = $localSuppliers = DB::table('pms.local_suppliers as ls')
        ->select('ls.id', 'ls.name') // add more columns if needed
        ->whereNull('ls.deleted_at') // if soft delete exists
        ->where('ls.status', 1)
        ->orderBy('ls.name')
        ->get();
        $data['top_management'] = auth()->user()->hasRole('Top Management');

        $sup1 = MrSupplier::where('status', 1)->select('sup_id as id', 'sup_name as name')->selectRaw("'1' AS type")->orderBy('sup_name', 'asc')->get()->toArray();//->toArray();
        // $sup2 = Suppliers::where('status', 'Active')->select('id', 'name')->selectRaw("'2' AS type")->get()->toArray();            
        // $sup3 = TrSupplier::where('status', 1)->select('id', 'name')->selectRaw("'3' AS type")->get()->toArray();
        // $sup4 = ShippingCompany::select('id', 'short_name as name')->selectRaw("'4' AS type")->get()->toArray();
        // $sup5 = ExportForwarder::select('id', 'name')->selectRaw("'5' AS type")->get()->toArray();
        // $sup6 = InsuranceCompany::select('id', 'company_name as name')->selectRaw("'6' AS type")->get()->toArray();
        $sup7 = TrVehicle::select('id', 'vehicle_no as name')->selectRaw("'7' AS type")->get()->toArray();
        // $sup8 = CnfAgent::select('id', 'agent_name as name')->selectRaw("'8' AS type")->get()->toArray();
        $sup9 = MrBuyer::select('b_id as id', 'b_name as name')->selectRaw("'9' AS type")->get()->toArray();
        // $sup10 = SubContractSupplier::select('id', 'sup_name as name')->selectRaw("'10' AS type")->get()->toArray();
        // $sup11 = FCLCustomer::select('id', 'name')->selectRaw("'11' AS type")->get()->toArray();
        // $sup12 = Utilities::select('id', 'name')->selectRaw("'12' AS type")->get()->toArray();
        // $sup13 = OfficeFactoryRentSupplier::select('id', 'name')->selectRaw("'13' AS type")->get()->toArray();
        // $sup15 = LicenseRenewalSupplier::select('id', 'name')->selectRaw("'15' AS type")->get()->toArray();
        // $sups = array_merge($sup1,$sup2,$sup3,$sup4,$sup5,$sup6,$sup7,$sup8+$sup9,$sup10,$sup11,$sup12,$sup13,$sup15);
        $sups = array_merge($sup1, $sup7, $sup9);
        $data['suppliers'] = [];
        foreach($sups as $k => $f){
            $data['suppliers'][] = [
                'id' => $f['id'].'_'.$f['type'],
                'name' => $f['name'],
            ];
        }

        return view('bill-tracking.bill_approval',compact('data'));
    }


    public function dataTable(Request $request)
    {
        // dd($request->all());
        $season = json_decode($request->season);
        $sts = 0;
        if($request->billStatus && $request->billStatus == 'approved'){
            $sts = 1;
        }
        
        $query = MrCommonApproval::with(['subject','creator','subject.vehicle_no', 'subject.local_supplier'])
        ->where('status', $sts)
        ->whereIn('approval_name',['cf_bill','bill_approval','tt_rtgs_bill','tt_bill','sub_contract_bill_approval'])
        ->whereIn('permission',['Cost and Freight Bill Approver','Bill Approval Approver',
        'Cost and Freight Bill Reviewer','TT RTGS Level One','TT RTGS Level Two','TT RTGS Level Three','TT RTGS Level Four','TT Bill Submiitter','TT HOD','TT Next 2 HOD','TT Management Approval','TT Settlement','Courier Document Finance Approve','Sub Contract Bill CEO','Sub Contract Bill DMD','Sub Contract Bill Finance Head','Sub Contract Bill Bill Settle','Bill Approval Top Management','Sub Contract Advance Bill Approver','Cost and Freight Bill Top Management']);
        if(!auth()->user()->hasRole('Super Admin')){
            $query = $query->whereRaw("FIND_IN_SET(?, notified_id)", [auth()->user()->id]);
        }
        $query = $query->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
                    $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                        $u->where('invoice_no','LIKE',"%".$request->search."%");
                    });
                });
            });
        })
        ->when(isset($request->req_sc) && $request->req_sc == "true", function($q){
            $q->where('approval_name', 'sub_contract_bill_approval');
        })
        ->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('invoice_no','LIKE',"%".$request->invoice_no."%");
            });
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
                // $q->whereBetween('created_at',[$request->from_date.' 00:00:01',$request->to_date.' 23:59:59']);
                $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                    $u->whereBetween('bill_of_date',[$request->from_date,$request->to_date]);
                });
        })
        ->when(isset($request->bill_type_id) && !empty($request->bill_type_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('bill_receive_type',$request->bill_type_id);
            });
        })

        ->when(isset($request->unit_id) && !empty($request->unit_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('unit_id',$request->unit_id);
            });
        })
        ->when(isset($request->buyer_id) && !empty($request->buyer_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('buyer_id',$request->buyer_id);
            });
        })
        ->when(isset($request->supplier_id) && !empty($request->supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $supplier = json_decode($request->supplier_id);
                $supplier = explode('_', $supplier->id);
                $u->where('supplier_id',$supplier[0])->where('supplier_type', self::SUPPLIER_TYPE[$supplier[1]]);
            });
        })
        ->when(isset($request->local_supplier_id) && !empty($request->local_supplier_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('local_supplier_id',$request->local_supplier_id);
            });      
        })
        ->when(isset($season) && !empty($season),function($q) use ($season){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($season){
                $u->where('season', $season->season);
            });
        })
        ->when(isset($request->department_id) && !empty($request->department_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('department_id',$request->department_id);
            });
        })
        ->when(isset($request->user_id) && !empty($request->user_id),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('author_id',$request->user_id);
            });
        })
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });
        if(auth()->user()->hasRole('Top Management'))
        {
                if(isset($request->search_text) && !empty($request->search_text) && $request->search_text == 'tt_rtgs')
                {
                    $query = $query->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                        $u->whereIn('tt_rtgs',[2,3]);
                    });
                }else{
                    $query = $query->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                        $u->whereIn('tt_rtgs',[1,2]);
                    });
                }

        }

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

    public function billRecieve(Request $request, $id)
    {
        //dd($request->all());
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);

            if($approval->status == 0)
            {
                $billReceive = BillReceive::with('bill','subject','tr_bill_type','vehicle_no','invoice')->findOrFail($approval->subject_id);
                // dd($billReceive);
                if($billReceive->bill->approval_process_id == 11)
                {
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                    if(auth()->user()->canany(['Cost and Freight Bill Reviewer'])){
                        $approval_status = $request->status == 5 ? 1 : 2;
                        $bill_status = $request->status == 5 ? 1 : 12;
                        $comment = $request->comment ? $request->comment : ($request->status == 5 ? 'Approved By Reviewer And Sent For Supervior Approval' : 'Rejected By Reviewer');
                    }else{
                        $approval_status = $request->status == 5 ? 1 : 2;
                        if($billReceive->status == 51){
                            $bill_status = 52;
                        } elseif($billReceive->status == 52){
                            $bill_status = $billReceive->tt_rtgs == 2 ? 9 : 7;
                        } elseif($billReceive->status == 7){
                            $bill_status = 9;
                        } else {
                            $bill_status = $request->status == 5 ? 5 : 2;
                        }

                        $comment = $request->comment ? $request->comment : ($request->status == 5 ? 'Approved' : 'Rejected');
                    }
                }elseif($billReceive->bill->approval_process_id == 15){
                    $getProcess = MrSampleCourier::getCourierDocumentProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                    $approval_status = $request->status == 5 ? 1 : 2;
                    $bill_status = $request->status == 5 ? 1 : 12;
                    $comment = $request->comment ? $request->comment : ($request->status == 5 ? 'Approved' : 'Rejected');
                }elseif(in_array($billReceive->status,[7,9,51,52]) && $billReceive->bill->approval_process_id == 12){
                    // dd($billReceive->bill->approval_process_id);
                    if($billReceive->tt_rtgs == 1){
                        $getProcess = BillReceive::getBillProcess();
                    } else if($billReceive->tt_rtgs == 2){
                        $getProcess = BillReceive::getTTProcess();
                    } else if($billReceive->tt_rtgs == 3){
                        $getProcess = BillReceive::subContractGetBillProcess();
                    }
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                    // dd($approvalProcess);
                    $approval_status = 1;
                    $comment = $request->comment;
                    $tt_payment_status = "";
                    if($billReceive->status == 51){
                        $bill_status = 52;
                        $comment = $comment ? $comment : 'Approved by CEO';
                    } elseif($billReceive->status == 52){
                        $bill_status = $billReceive->tt_rtgs == 2 ? 9 : 7;
                        $comment = $comment ? $comment : 'Approved by DMD';
                    } elseif($billReceive->tt_rtgs == 2 && $billReceive->status == 9){
                        $bill_status = $tt_payment_status = 16;
                        $comment = $comment ? $comment : 'TT Payment Successfully Settled';
                    } elseif($billReceive->status == 7){
                        $bill_status = 9;
                        $comment = $comment ? $comment : 'Approved by FInance';
                    }

                    $request['status'] = $tt_payment_status ? $tt_payment_status : $billReceive->status;
                    // dd($request['status'], $bill_status, $comment);
                }else{
                    if($billReceive->tt_rtgs == 1)
                    {
                        $getProcess = BillReceive::getBillProcess();
                        $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                        if($request->status == 5)
                        {
                            if(in_array($billReceive->bill_receive_type,[10]))
                            {
                                if(auth()->user()->canany(['Bill Approval Approver']) && auth()->user()->employee->as_department_id != 53)
                                {
                                    $approval_status = 1;
                                    $bill_status =  5;
                                    $comment = $request->comment ? $request->comment : 'Approved';
                                }else{
                                    $approval_status = 1;
                                    $bill_status = 1;
                                    $comment = $request->comment ? $request->comment : 'Approved By Merchandiser';
                                }
                            }else{
                                $approval_status = 1;
                                $bill_status = 5;
                                $comment = $request->comment ? $request->comment : 'Approved';
                            }
                        }else{
                            $approval_status = 2;
                            $bill_status = in_array($billReceive->bill_receive_type,[10,15]) ? 4 : $request->status;
                            $comment = $request->comment ? $request->comment : (in_array($billReceive->bill_receive_type,[10,15]) ? 'Rejected By Merchandiser' : 'Rejected');
                        }
                    }else{
                        $get_dept_id = DB::table('hr_as_basic_info')->where('associate_id', auth()->user()->associate_id)->first();
                        if($billReceive->tt_rtgs == 2){
                            // dd(auth()->user()->canany(['TT HOD']));
                            $getProcess = BillReceive::getTTProcess();
                            $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                            // dd($approvalProcess);
                            //0=Initial,1=Sent to HOD,2=HOD Rejected,3=Sent to Merchant,4=Merchant Rejected,5=Sent to Audit,6=Audit Rejected,7=Sent to Finance,8=Finance Rejected,9=Finance Approved,10=Sent Bill Reveiwer ,11=Bill Reviewer Accept,12=Bill Reviewer Reject,13=Audit Review,14=Finance Reviewer,15=Finance Rejected,16=Complete,51=Sent to CEO,52=Sent to DMD,53=Next to HOD Approval
                            if(auth()->user()->canany(['TT HOD']) && $billReceive->status == 1)//HOD Approve
                            {
                                // dd($request->status);
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 53 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT Next 2 HOD']) && $billReceive->status == 53){//management approve
                                $billStatus = 9;
                                if($get_dept_id && ($get_dept_id->as_department_id == $billReceive->department_id)){
                                    if(!empty($approval['process_details']['max_amount'])){
                                        if($billReceive->amount >= $approval['process_details']['max_amount'] && $billReceive->currency == 1){//USD
                                            $billStatus = 52;
                                        }
                                    }

                                    $approval_status = $request->status == 5 ? 1 : 2;
                                    $bill_status = $request->status == 5 ? $billStatus : 2;
                                    $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                                }

                            }
                            if(auth()->user()->canany(['TT Management Approval']) && $billReceive->status == 52){//management approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 9 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT Settlement']) && in_array($billReceive->status,[9])){//management approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 16 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                        } else {
                            $getProcess = BillReceive::getTtRtgsProcess();
                            $approvalProcess = collect($getProcess->active_process)->keyBy('permission');

                            if(auth()->user()->canany(['TT RTGS Level One']) && $billReceive->status == 1)//HOD Approve
                            {
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 17 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT RTGS Level Two']) && $billReceive->status == 17)//Merchndising Department Head Approve
                            {
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 19 : 18;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT RTGS Level Three']) && $billReceive->status == 19)//Management Approve
                            {
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 21 : 20;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT RTGS Level Four']) && in_array($billReceive->status,[19,21]))//Commercial Head Approve
                            {
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 5 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }    
                        }                        
                    }
                }

                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => $approval_status,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);

                // dd($request->status, $approval->status, $approvalProcessKeys, $billReceive);

                if(in_array($request->status,[1,5,7,51,52]))//1=Sent to HOD,5=Sent to Audit
                {
                    //dd(@$bill_status);
                    if($approval->status == 1){
                        $finalFlag = 0;
                        if($billReceive->status == 1 && $billReceive->amount > 5000){
                            $processKey = 1;
                        } else {
                            $processKey = 5;
                        }
                        if($billReceive->bill_receive_type == 1 && $billReceive->transport_bill_type == 1)
                        {
                            if($billReceive->status == 1 && $billReceive->amount > 5000){
                                $bill_status = 5;
                            } else {
                                $bill_status = 7;
                            }
                            // transport car fuel bill direct sent to finance other wise as
                            if($billReceive->supplier_type == 'App\Models\Transport\TrVehicle' && $billReceive->transport_bill_type == 1) {
                                $bill_status = 7;
                                $processKey = 5;
                            }
                            $billReceive->status =  $bill_status;
                            if($approval['process_details']['stage'] == 1)
                            {
                                $finalFlag = 1;
                            }else if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+4])){
                                $finalFlag = 1;
                            }
                        }else{
                            $billReceive->status =  $bill_status;
                            if($approval['process_details']['stage'] == 1)
                            {
                                $finalFlag = 1;
                            }else if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                                $finalFlag = 1;
                            }
                        }

                        $billReceive->update();

                        $flag = 1;
                        if($finalFlag == 0){
                            $approve_data_exist = false;
                            $notification_data = [];
                            if($billReceive->bill_receive_type == 1 && $billReceive->transport_bill_type == 1)
                            {
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+$processKey];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $users =  User::permission($nextProcess['permission'])->get();
                                $notification_data['url'] = url('/bill-finance');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                            }else{
                                //dd($billReceive->status);
                                if($billReceive->status == 1)
                                {
                                    if(in_array($billReceive->bill_receive_type,[10]) && auth()->user()->employee->as_department_id == 53)
                                    {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        $users =  User::with('employee')->permission($nextProcess['permission'])->whereHas('employee',function($q) use ($billReceive){
                                            $q->where('as_department_id',$billReceive->department_id);
                                        })->get();
                                        $notification_data['url'] = url('/bill-tracking-approval');
                                        $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill submitted for approval. Bill Invoice No. $billReceive->invoice_no";
                                    }else{
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        $users =  User::with('employee')->permission($nextProcess['permission'])->whereHas('employee',function($q) use ($billReceive){
                                            $q->where('as_department_id',$billReceive->department_id);
                                        })->get();
                                        $notification_data['url'] = url('/bill-tracking-approval');
                                        $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill submitted for approval. Bill Invoice No. $billReceive->invoice_no";
                                    }
                                }elseif ($billReceive->status == 5) {
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $users =  User::permission($nextProcess['permission'])->get();
                                    $notification_data['url'] = url('/bill-audit');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                }elseif (in_array($billReceive->status,[7,9,17,19,21,22,51,52,53])) {
                                    if($billReceive->bill_receive_type <> 74 && !empty($approval['process_details']['max_amount']))
                                    {
                                        if($billReceive->amount >= $approval['process_details']['max_amount'] && $billReceive->currency == 1)//1=USD
                                        {
                                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                            $nextProcess = $approvalProcess[$nextPermission];
                                        }else{
                                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                            $nextProcess = $approvalProcess[$nextPermission];
                                        }
                                    }else{
                                        // dd($approvalProcessKeys);
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                    }
                                    // dd($nextProcess['permission']);
                                    $users =  User::permission($nextProcess['permission'])->get();
                                    $notification_data['url'] = url('/bill-tracking-approval'. ($billReceive->status == 51 || $billReceive->status == 52 ? '?sc' : ''));
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";

                                }
                            }
                            if(count($users) == 0){
                                $flag = 0;
                            }
                            if($flag == 0){
                                $data['message'] = 'No approval person found!';
                                return response()->json($data);
                            }
                            // dd(2);
                            $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                            ->where('permission',$nextProcess['permission'])
                            ->where('status',0)
                            ->where('subject_id',$billReceive->id)->exists();

                            if($nextProcess != null && $approve_data_exist)
                            {
                                $approval = array(
                                    'process_id' => $nextProcess['id'],
                                    'approval_name' => $approval->approval_name,
                                    'description' => $approval->description,
                                    'subject_type' => $approval->subject_type,
                                    'subject_id' => $approval->subject_id,
                                    'causer_type' => 'App\User',
                                    'status' => 0,
                                    'position' => $nextPermission,
                                    'stage_status' => $nextProcess['serial'],
                                    'permission' => $nextProcess['permission'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                );

                                $notified_users = [];

                                foreach ($users as $user) {
                                    array_push($notified_users,$user->id);
                                    $user->notify(new BillSubmissionNotification($notification_data));
                                }
                                $approval['notified_id'] = implode(",",$notified_users);
                                MrCommonApproval::insertOrIgnore($approval);
                                BillReceiveHistory::create([
                                    'bill_recieve_id' =>  $billReceive->id,
                                    'status' => 2,
                                    'receive_status' => $bill_status,
                                    'comment' => $comment,
                                    'date' => date('Y-m-d'),
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'notified_id' => $approval['notified_id']
                                ]);
                                
                                if(in_array($billReceive->bill_receive_type, [22, 23])){
                                    // dd($billReceive->bill->bill_type);
                                    //make provision journal for each charge heads
                                    $cq = Entry::where('subject_id', $billReceive->id)->where('subject_type', 'Bill Provision');
                                    if(!$cq->exists()){
                                        $journal = $this->billTrackingService->provision_journal($billReceive);
                                        if($journal['status'] == false){
                                            $data['type'] = 'error';
                                            $data['message'] = $journal['message'];
                                            DB::rollback();
                                            return response()->json($data);
                                        }
                                    }
                                }

                                if(in_array($billReceive->status,[5,7]) && $billReceive->bill->approval_process_id == 12)
                                {
                                    if($billReceive->bill->grir_status == 1)
                                    {
                                        $journal = $this->billTrackingService->grir_journal($billReceive);
                                        if($journal['status'] == false)
                                        {
                                            $data['type'] = 'error';
                                            $data['message'] = $journal['message'];
                                            DB::rollback();
                                            return response()->json($data);
                                        }
                                    }
                                }
                                Cache::forget('typewise_approval_count');
                            }
                        }
                    }
                }else{
                    $billReceive->status =  $request->status;
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' => $bill_status,
                        'comment' => $comment,
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                // dd($billReceive);
                if((int) $billReceive->gsl_unit === 1 && (int) $billReceive->bill_receive_type === 173 && (int) in_array($billReceive->status, [5, 7])){
                    //replace last record in mr common approval table
                    //Bill Approval Settlement
                    $users = User::permission('Bill Approval Settlement')->pluck('id')->implode(',');
                    DB::table('mr_common_approval')
                    ->where('subject_id', $billReceive->id)
                    ->where('approval_name', 'bill_approval')
                    ->whereIn('permission', ['Bill Approval Audit', 'Bill Approval Audit Head'])
                    ->update([
                        'process_id' => 24,
                        'status' => 0,
                        'stage_status' => 7,
                        'permission' => 'Bill Approval Settlement',
                        'notified_id' => $users
                    ]);
                    DB::table('mbm_bt.bill_receive')->where('id', $billReceive->id)->update([
                        'status' => 9
                    ]);
                }
                // dd($billReceive->status);
                if(in_array($billReceive->status,[1,5,7,9,16,17,19,21,22,51,52,53]))
                {
                    $data['type'] = 'success';
                    $data['message'] = "Approved";
                }else{
                    $data['message'] = "Rejected";
                }
            }else{
                $causer = User::find($approval->causer_id);
                $data['message'] = 'Bill already '.($approval->status == 1 ? 'approved by' : 'rejected by').' '.$causer->name.'. Please click refresh button.';
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);
    }

    public function billRecieveBulk(Request $request) {
        try {
            foreach($request->bill_ids as $_id) {
                $this->_billRecieveForApproval($_id, MrCommonApproval::STATUS_TO_APPROVAL);
            }

            return response()->json(['message' => 'Bills has been approved and sent for audit approval.', 'status' => 'success'], 200);
        } catch(Exception $exception) {
            return response()->json(['message' => $exception->getMessage(), 'status' => 'error'], 400);
        }
    }

    /**
     * Summary of _billRecieveForApproval
     * @param mixed $id
     * @param mixed $status
     * @return array|mixed|\Illuminate\Http\JsonResponse
     */
    private function _billRecieveForApproval($id, $status = MrCommonApproval::STATUS_TO_APPROVAL)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);
            if($approval->status == 0) {
                $billReceive = BillReceive::with('bill','subject','tr_bill_type','invoice')->findOrFail($approval->subject_id);

                if($billReceive->bill->approval_process_id == 11) {
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');

                    if(auth()->user()->canany(['Cost and Freight Bill Reviewer'])) {
                        $approval_status = $status == 5 ? 1 : 2;
                        $bill_status = $status == 5 ? 1 : 12;
                        $comment = $status == 5 ? 'Approved By Reviewer And Sent For Supervior Approval' : 'Rejected By Reviewer';
                    } else {
                        $approval_status = $status == 5 ? 1 : 2;
                        $bill_status = $status == 5 ? 5 : 2;
                        $comment = $status == 5 ? 'Approved' : 'Rejected';
                    }
                } elseif($billReceive->bill->approval_process_id == 15) {
                    $getProcess = MrSampleCourier::getCourierDocumentProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                    $approval_status = $status == 5 ? 1 : 2;
                    $bill_status = $status == 5 ? 1 : 12;
                    $comment = $status == 5 ? 'Approved' : 'Rejected';
                } else {
                    if($billReceive->tt_rtgs == 1) {
                        $getProcess = BillReceive::getBillProcess();
                        $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                        if($status == 5) {
                            if(in_array($billReceive->bill_receive_type,[10])) {
                                if(auth()->user()->canany(['Bill Approval Approver']) && auth()->user()->employee->as_department_id != 53) {
                                    $approval_status = 1;
                                    $bill_status =  5;
                                    $comment = 'Approved';
                                } else {
                                    $approval_status = 1;
                                    $bill_status = 1;
                                    $comment = 'Approved By Merchandiser';
                                }
                            } else {
                                $approval_status = 1;
                                $bill_status = 5;
                                $comment = 'Approved';
                            }
                        } else {
                            $approval_status = 2;
                            $bill_status = in_array($billReceive->bill_receive_type,[10,15]) ? 4 : $status;
                            $comment = in_array($billReceive->bill_receive_type,[10,15]) ? 'Rejected By Merchandiser' : 'Rejected';
                        }
                    } else {
                        if($billReceive->tt_rtgs == 2) {
                            if(auth()->user()->canany(['TT Bill Submiitter']) && $billReceive->status == 1)//HOD Approve
                            {
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 17 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT HOD']) && $billReceive->status == 17){//audit approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 19 : 18;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT Audit']) && $billReceive->status == 5){ //audit head approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 21 : 20;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT Audit Head']) && $billReceive->status == 7){//management approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 5 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT Management Approval']) && $billReceive->status == 19){//management approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 5 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                            if(auth()->user()->canany(['TT Settlement']) && in_array($billReceive->status,[19,21])){//management approve
                                $approval_status = $request->status == 5 ? 1 : 2;
                                $bill_status = $request->status == 5 ? 5 : 2;
                                $comment = $request->status == 5 ? ($request->comment ? $request->comment : 'Approved') : 'Rejected';
                            }
                        } else {
                            $getProcess = BillReceive::getTtRtgsProcess();
                            $approvalProcess = collect($getProcess->active_process)->keyBy('permission');

                            if(auth()->user()->canany(['TT RTGS Level One']) && $billReceive->status == 1) {
                                $approval_status = $status == 5 ? 1 : 2;
                                $bill_status = $status == 5 ? 17 : 2;
                                $comment = $status == 5 ? 'Approved' : 'Rejected';
                            }

                            if(auth()->user()->canany(['TT RTGS Level Two']) && $billReceive->status == 17) {
                                $approval_status = $status == 5 ? 1 : 2;
                                $bill_status = $status == 5 ? 19 : 18;
                                $comment = $status == 5 ? 'Approved' : 'Rejected';
                            }

                            if(auth()->user()->canany(['TT RTGS Level Three']) && $billReceive->status == 19) {
                                $approval_status = $status == 5 ? 1 : 2;
                                $bill_status = $status == 5 ? 21 : 20;
                                $comment = $status == 5 ? 'Approved' : 'Rejected';
                            }

                            if(auth()->user()->canany(['TT RTGS Level Four']) && in_array($billReceive->status,[19,21])) {
                                $approval_status = $status == 5 ? 1 : 2;
                                $bill_status = $status == 5 ? 5 : 2;
                                $comment = $status == 5 ? 'Approved' : 'Rejected';
                            }    
                        }
                        
                    }
                }

                $approvalProcessKeys = array_keys($approvalProcess->toArray());

                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => $approval_status,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);


                if(in_array($status,[1,5])) { //1=Sent to HOD,5=Sent to Audit
                    if($approval->status == 1) {
                        $finalFlag = 0;
                        if($billReceive->bill_receive_type == 1 && $billReceive->transport_bill_type == 1) {
                            $billReceive->status =  7;
                            if($approval['process_details']['stage'] == 1) {
                                $finalFlag = 1;
                            } else if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'], $approvalProcessKeys) + 3])) {
                                $finalFlag = 1;
                            }
                        } else {
                            $billReceive->status =  $bill_status;
                            if($approval['process_details']['stage'] == 1) {
                                $finalFlag = 1;
                            } else if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 1])) {
                                $finalFlag = 1;
                            }
                        }

                        $billReceive->update();

                        $flag = 1;
                        if($finalFlag == 0) {
                            $approve_data_exist = false;
                            $notification_data = [];
                            if($billReceive->bill_receive_type == 1 && $billReceive->transport_bill_type == 1) {
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 3];
                                // transport car fuel bill direct sent to finance other wise as
                                if($billReceive->supplier_type == 'App\Models\Transport\TrVehicle' && $billReceive->transport_bill_type == 1) {
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 5];
                                }
                                $nextProcess = $approvalProcess[$nextPermission];
                                $users =  User::permission($nextProcess['permission'])->get();
                                $notification_data['url'] = url('/bill-finance');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";

                            } else {
                                if($billReceive->status == 1) {
                                    if(in_array($billReceive->bill_receive_type,[10]) && auth()->user()->employee->as_department_id == 53) {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        $users =  User::with('employee')->permission($nextProcess['permission'])->whereHas('employee',function($q) use ($billReceive){
                                            $q->where('as_department_id',$billReceive->department_id);
                                        })->get();
                                        $notification_data['url'] = url('/bill-tracking-approval');
                                        $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill submitted for approval. Bill Invoice No. $billReceive->invoice_no";
                                    } else {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 1];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                        $users =  User::with('employee')->permission($nextProcess['permission'])->whereHas('employee',function($q) use ($billReceive){
                                            $q->where('as_department_id',$billReceive->department_id);
                                        })->get();
                                        $notification_data['url'] = url('/bill-tracking-approval');
                                        $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill submitted for approval. Bill Invoice No. $billReceive->invoice_no";
                                    }
                                } elseif ($billReceive->status == 5) {
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 1];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $users =  User::permission($nextProcess['permission'])->get();
                                    $notification_data['url'] = url('/bill-audit');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                } elseif (in_array($billReceive->status,[17,19,21,22])) {
                                    if(!empty($approval['process_details']['max_amount'])) {
                                        if($billReceive->amount >= $approval['process_details']['max_amount'] && $billReceive->currency == 1) { //1=USD
                                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 1];
                                            $nextProcess = $approvalProcess[$nextPermission];
                                        } else {
                                            $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 2];
                                            $nextProcess = $approvalProcess[$nextPermission];
                                        }
                                    } else {
                                        $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys) + 1];
                                        $nextProcess = $approvalProcess[$nextPermission];
                                    }

                                    $users =  User::permission($nextProcess['permission'])->get();
                                    $notification_data['url'] = url('/bill-tracking-approval');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                }
                            }
                            if(count($users) == 0) {
                                $flag = 0;
                            }
                            if($flag == 0) {
                                $data['message'] = 'No approval person found!';
                                return response()->json($data);
                            }

                            $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                                                                ->where('permission',$nextProcess['permission'])
                                                                ->where('status',0)
                                                                ->where('subject_id',$billReceive->id)->exists();

                            if($nextProcess != null && $approve_data_exist) {
                                $approval = array(
                                    'process_id' => $nextProcess['id'],
                                    'approval_name' => $approval->approval_name,
                                    'description' => $approval->description,
                                    'subject_type' => $approval->subject_type,
                                    'subject_id' => $approval->subject_id,
                                    'causer_type' => 'App\User',
                                    'status' => 0,
                                    'position' => $nextPermission,
                                    'stage_status' => $nextProcess['serial'],
                                    'permission' => $nextProcess['permission'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                );
                                $notified_users = [];

                                foreach ($users as $user) {
                                    array_push($notified_users,$user->id);
                                    $user->notify(new BillSubmissionNotification($notification_data));
                                }
                                $approval['notified_id'] = implode(",",$notified_users);

                                MrCommonApproval::insertOrIgnore($approval);
                                BillReceiveHistory::create([
                                    'bill_recieve_id' =>  $billReceive->id,
                                    'status' => 2,
                                    'receive_status' => $bill_status,
                                    'comment' => $comment,
                                    'date' => date('Y-m-d'),
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s'),
                                    'notified_id' => $approval['notified_id']
                                ]);
                                if(in_array($billReceive->status,[5,7]) && $billReceive->bill->approval_process_id == 12) {
                                    if($billReceive->bill->grir_status == 1) {
                                        $journal = $this->billTrackingService->grir_journal($billReceive);
                                        if($journal['status'] == false) {
                                            $data['type'] = 'error';
                                            $data['message'] = $journal['message'];
                                            DB::rollback();
                                            return response()->json($data);
                                        }
                                    }
                                }

                                Cache::forget('typewise_approval_count');
                            }
                        }
                    }
                } else {
                    $billReceive->status =  $status;
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' => $bill_status,
                        'comment' => $comment,
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                if(in_array($billReceive->status,[1,5,7,17,19,21,22])) {
                    $data['type'] = 'success';
                    $data['message'] = "Approved";

                    //make provision journal for each charge heads for C&F Import Bill, C&F Export Bill (Internal)
                    if(in_array($billReceive->bill_receive_type, [22, 23])){                        
                        $cq = Entry::where('subject_id', $billReceive->id)->where('subject_type', 'Bill Provision');
                        if(!$cq->exists()){
                            $journal = $this->billTrackingService->provision_journal($billReceive);
                            if($journal['status'] == false){
                                $data['type'] = 'error';
                                $data['message'] = $journal['message'];
                                DB::rollback();
                                return response()->json($data);
                            }
                        }
                    }
                } else {
                    $data['message'] = "Rejected";
                }
            } else {
                $causer = User::find($approval->causer_id);
                $data['message'] = 'Bill already '.($approval->status == 1 ? 'approved by' : 'rejected by').' '.$causer->name.'. Please click refresh button.';
            }
            
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return $data;
    }
}
