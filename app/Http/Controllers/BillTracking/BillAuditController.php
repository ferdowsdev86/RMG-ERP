<?php

namespace App\Http\Controllers\BillTracking;

use DB;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Services\Finance\FinanceService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\MrSampleCourier;
use App\Models\PmsModels\HrDepartment;
use App\Models\BillTracking\BillReceive;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\BillTracking\GRIRPassModel;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Services\BillTracking\BillTrackingService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Notifications\BillReceive\BillSubmissionNotification;
use Carbon\Carbon;
use Rap2hpoutre\FastExcel\FastExcel;

class BillAuditController extends Controller
{

    protected $billTrackingService;
    protected $financeService;
    public function __construct(BillTrackingService $billTrackingService, FinanceService $financeService)
    {
        $this->billTrackingService = $billTrackingService;
        $this->financeService = $financeService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 1000);
    }
    public function index()
    {
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['units'] = Unit::get();
        $data['departments'] = HrDepartment::get();
        $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        $data['audit_admin'] = auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head']) ?? false;
        $data['audit_user'] = auth()->user()->canany(['Cost and Freight Bill Audit','Bill Approval Audit']) ?? false;
        $data['audit_users'] = User::permission(['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head','Bill Approval Audit Head'])->get();
        return view('bill-tracking.bill_audit',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = MrCommonApproval::with(['subject','creator','approver']);
        // if(auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head']))
        // {
        //     $query->select(DB::raw('MAX(mr_common_approval.id) as id'),
        //     DB::raw('MAX(mr_common_approval.process_id)'),
        //     DB::raw('MAX(mr_common_approval.stage_status)'),
        //     DB::raw('MAX(mr_common_approval.created_at)'),
        //     'mr_common_approval.subject_id', 'mr_common_approval.subject_type', 'mr_common_approval.created_by', 'mr_common_approval.causer_id','mr_common_approval.status')
        //     ->groupBy('mr_common_approval.subject_id')
        //     ->orderBy('mr_common_approval.id', 'asc')
        //     ->whereIn('mr_common_approval.approval_name',['cf_bill','bill_approval'])
        //     ->whereIn('mr_common_approval.permission',['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head','Bill Approval Audit Head']);
        // }else{
            // $query->where('status',0)
            $query->orderBy('status', 'asc')
            ->whereIn('approval_name',['cf_bill','bill_approval','tt_rtgs_bill','courier_document_bill'])
            ->whereIn('permission',['Cost and Freight Bill Audit','Bill Approval Audit','Cost and Freight Bill Audit Head',
            'Bill Approval Audit Head','TT RTGS Audit Head','TT RTGS Audit','Courier Document Audit']);
        // }
        $query->where('notified_id','LIKE',"%".auth()->user()->id."%")
        ->when($request->filled('search'), function ($q) use ($request) {
            $q->where(function ($o) use ($request) {
                $o->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
                    $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                        $u->where('invoice_no','LIKE',"%".$request->search."%");
                    });
                });
            });
        })
        ->when(isset($request->invoice_no) && !empty($request->invoice_no),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('invoice_no','LIKE',"%".$request->invoice_no."%");
            });
        })
        ->when(isset($request->amount) && !empty($request->amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->where('amount',$request->amount);
            });
        })
        ->when(isset($request->from_date) && !empty($request->from_date) && isset($request->to_date) && !empty($request->to_date),function($q) use ($request){
                $q->whereBetween('created_at',[$request->from_date.' 00:00:01',$request->to_date.' 23:59:59']);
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
        ->when(isset($request->causer_id) && !empty($request->causer_id),function($q) use ($request){
            $q->where('causer_id',$request->causer_id);
        })
        ->when(isset($request->min_amount) && !empty($request->min_amount) && isset($request->max_amount) && !empty($request->max_amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereBetween('amount',[$request->min_amount,$request->max_amount]);
            });
        });
        // if(!auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head']))
        // {
            $query->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
                $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
            })
            ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
                $q->orderByDesc('id');
            });
        // }
            // return $query->get();
            if ($request->has('type') && $request->type == 'excel') {
                $exportedFilePath = (new FastExcel($query->get()))->export('audit-list.xlsx', function($row) {
                    return [
                        'Unit' => $row->subject->unit->hr_unit_short_name,
                        'Department' => $row->subject->department->hr_department_name,
                        'Bill Type' => $row->subject->bill->bill_type ?? '',
                        'Invoice No' => $row->subject->invoice_no,
                        'Amount' => $row->subject->amount,
                        'Bill Sent By & Date' => $row->subject->author->name . ', ' . $row->subject->author->associate_id . ', ' . Carbon::parse($row->subject->bill_of_date)->format('d-M-y'),
                        'Approved By & Date' => isset($row->creator->name) ? $row->creator->name . ', ' . $row->creator->associate_id . ', ' . Carbon::parse($row->created_at)->format('d-M-y') : '',
                        'Audited By & Date' => isset($row->approver->name) ? $row->approver->name . ', ' . $row->approver->associate_id . ', ' . Carbon::parse($row->updated_at)->format('d-M-y') : '',
                    ];
                });
            
                $explodedPath = explode('/', $exportedFilePath);
                $fileName = $explodedPath[count($explodedPath) - 1];
            
                return response()->json(['download' => config('app.url') . '/' . $fileName]);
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
        $data['type'] = 'error';
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);
            if($approval->status == 0)
            {
                $billReceive = BillReceive::with('bill','subject','tr_bill_type','invoice')->findOrFail($approval->subject_id);
                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => $request->status == 7 ? 1 : 2,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);
                if($billReceive->bill->approval_process_id == 11){
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }elseif($billReceive->bill->approval_process_id == 15){
                    $getProcess = MrSampleCourier::getCourierDocumentProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }else{
                    $getProcess = BillReceive::getBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $bill_status = $request->status;
                if($approval->status == 1){
                    $finalFlag = 0;
                    if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                        $finalFlag = 1;
                    }
                    $flag = 1;
                    if($finalFlag == 0)
                    {

                        // $approve_data_exist = false;
                        $notification_data = [];
                        if(auth()->user()->canany(['Cost and Freight Bill Audit Head','Bill Approval Audit Head','TT RTGS Audit Head']))
                        {
                            if(in_array($approval['process_details']['permission'],['Cost and Freight Bill Audit','Bill Approval Audit','TT RTGS Audit']))
                            {
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                $nextProcess = $approvalProcess[$nextPermission];
                            }elseif(in_array($approval['process_details']['permission'],['Cost and Freight Bill Audit Head','Bill Approval Audit Head','Courier Document Audit'])){
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
                            }
                            $billReceive->status = 7;
                            $notification_data['url'] = url('/accounting/service-bill-adjustment');
                            $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                            $comment = 'Approved And Sent For Finance Approval';
                        }else{
                            $current_permission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)];
                            $current_process = $approvalProcess[$current_permission];
                            if($current_process->max_amount > 0)
                            {
                                if($billReceive->currency == 1 && $billReceive->amount > 110)//USD
                                {
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $billReceive->status = 13;
                                    $notification_data['url'] = url('/bill-audit');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for audit. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Audit Reviewer Approved And Sent For Audit Head Approval';
                                }elseif($billReceive->amount > $current_process->max_amount){
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $billReceive->status = 13;
                                    $notification_data['url'] = url('/bill-audit');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for audit. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Audit Reviewer Approved And Sent For Audit Head Approval';
                                }else{
                                    $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                    $nextProcess = $approvalProcess[$nextPermission];
                                    $billReceive->status = 7;
                                    $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                    $comment = 'Approved And Sent For Finance Approval';
                                }

                            }else{
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+2];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 7;
                                $notification_data['url'] = url('/accounting/service-bill-adjustment');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Approved And Sent For Finance Approval';
                            }
                        }

                        $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                        ->where('permission',$nextProcess['permission'])
                        ->where('status',0)
                        ->where('subject_id',$billReceive->id)->exists();
                        $billReceive->update();
                        $users =  User::permission($nextProcess['permission'])->get();

                        if($users->isEmpty()){
                            $flag = 0;
                        }
                        if($flag == 0){
                            $data['message'] = 'No approval person found!';
                            return response()->json($data);
                        }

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
                                'comment' => isset($request->comment) ? $request->comment : ($request->status == 7 ? $comment : 'Rejected By Audit'),
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'notified_id' => $approval['notified_id']
                            ]);
                            if($billReceive->status == 7 && $billReceive->bill_receive_type == 13)
                            {
                                BTBChildInsurance::where('bill_rcv_id',$id)->update(['audit_status'=>1]);
                            }

                            if($billReceive->status == 7 && $billReceive->supplier_id)
                            {
                                if(in_array($billReceive->bill_receive_type,[22]))
                                {
                                    if($billReceive->subject->type == 'External')
                                    {
                                        $journal = $this->billTrackingService->payable_create_journal($billReceive);
                                        if($journal['status'] == false)
                                        {
                                            $data['type'] = 'error';
                                            $data['message'] = $journal['message'];
                                            DB::rollback();
                                            return response()->json($data);
                                        }
                                    }
                                }else{
                                    if($billReceive->bill_receive_type == 115){
                                        $mbm_bt = DB::table('mbm_bt.bill_type')->find($billReceive->bill_receive_type);
                                        $courir = DB::table('mbmcomm.setup_shipping_company_name')->find($billReceive->supplier_id);
                                        //payable journal
                                        $json_data = (object)[
                                            'source_point' => 'Courier Bill',
                                            'show_json_data' => 1,
                                            'details' => [
                                                ['key'=> 'Courier','value'=> $courir->short_name],
                                                ['key'=> 'Invoice Number','value'=> $billReceive->invoice_no],
                                                ['key'=> 'Amount','value'=> $billReceive->amount],
                                                ['key'=> 'Date','value'=> $billReceive->bill_of_date]
                                            ],
                                            'subject_id' => $billReceive->id,
                                            'subject_type' => 'courier-document-bill-payable'
                                        ];

                                        $item_data = [];
                                        array_push($item_data, [
                                            'cost_centre_id' => $billReceive->cost_center,
                                            'chart_of_account_id' => $mbm_bt->coa_id, //5020214 - Courier Charge (Export)
                                            'debit' => $billReceive->amount,
                                            'credit' => 0,
                                            'narration' => "Courier Bill Payable :: Courier - ". $courir->short_name,
                                            'type' => 'courier-bill-payable',
                                            'source' => $courir->payable_account_id,
                                        ]);
                                        array_push($item_data, [
                                            'cost_centre_id' => $billReceive->cost_center,
                                            'chart_of_account_id' => $courir->payable_account_id,
                                            'debit' => 0,
                                            'credit' => $billReceive->amount,
                                            'narration' => "Courier Bill :: Courier - ". $courir->short_name,
                                            'type' => 'courier-bill-payable',
                                            'source' => $courir->payable_account_id,
                                        ]);
                        
                                        $this->financeService->saveLedgerEntries(5, date('Y-m-d H:i:s'), 1, '', 'COURIER BILL', $item_data, 135, 0, 0, 0, '', $json_data);
                                    } else {
                                        $journal = $this->billTrackingService->payable_create_journal($billReceive);
                                        if($journal['status'] == false)
                                        {
                                            $data['type'] = 'error';
                                            $data['message'] = $journal['message'];
                                            DB::rollback();
                                            return response()->json($data);
                                        }    
                                    }
                                }
                            }
                            Cache::forget('typewise_approval_count');
                        }

                    }
                }else{
                    $billReceive->status = 6;
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' => 6,
                        'comment' => isset($request->comment) ? $request->comment : 'Rejected By Audit',
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }


                if(in_array($billReceive->status,[7,13]))
                {
                    $data['type'] = 'success';
                    $data['message'] = "Approved";
                }else{
                    $data['message'] = "Rejected";
                    $remove_journal = $this->billTrackingService->remove_previous_journal($billReceive);
                    if($remove_journal['status'] == 'error')
                    {
                        DB::rollback();
                        $data['message'] = $remove_journal['message'];
                        return response()->json($data);
                    }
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




}
