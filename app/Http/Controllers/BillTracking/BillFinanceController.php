<?php

namespace App\Http\Controllers\BillTracking;

use DB;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Models\PmsModels\IOU;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Services\BillTracking\BillTrackingService;
use App\Http\Resources\QueryBuilderBaseDataTableCollection;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\HrDepartment;
use App\Notifications\BillReceive\BillSubmissionNotification;

class BillFinanceController extends Controller
{
    protected $billTrackingService;
    public function __construct(BillTrackingService $billTrackingService)
    {
        $this->billTrackingService = $billTrackingService;
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 5000);
    }

    public function index()
    {
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);
        $data['units'] = Unit::get();
        $data['departments'] = HrDepartment::get();
        $data['users'] = User::selectRaw("id,CONCAT(name,' | ',associate_id) as name")->get();
        $data['finance_reviewer'] = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ?? false;
        $data['finance_admin'] = auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance']) ?? false;
        $data['finance_user'] = auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement']) ?? false;
        $data['banks'] = DB::table('pms.bank_accounts as b')
                ->leftJoin('hr_unit as u','b.unit_id','u.hr_unit_id')
                ->selectRaw("b.*,CONCAT(CONCAT(CONCAT(b.bank_name,' (',b.number),') [', u.hr_unit_short_name),']') as bank")
                ->get();
        return view('bill-tracking.bill_finace',compact('data'));
    }

    public function dataTable(Request $request)
    {
        $query = MrCommonApproval::with(['subject','approver','creator'])
        ->whereIn('approval_name',['cf_bill','bill_approval'])
        ->whereIn('permission',['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer','Cost and Freight Bill Finance','Bill Approval Finance','Cost and Freight Bill Settlement','Bill Approval Settlement'])
        ->when(!auth()->user()->hasRole('Super Admin'),function($q){
            $q->where('status',0)->where('notified_id','LIKE',"%".auth()->user()->id."%");
        })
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
        ->when(isset($request->min_amount) && !empty($request->min_amount) && isset($request->max_amount) && !empty($request->max_amount),function($q) use ($request){
            $q->whereHasMorph('subject',[BillReceive::class],function($u) use ($request){
                $u->whereBetween('amount',[$request->min_amount,$request->max_amount]);
            });
        })
        ->orderBy('status','asc')
        ->when($request->filled('orderBy') && $request->filled('orderDir'), function ($q) use ($request) {
            $q->orderBy($request->get('orderBy'), $request->get('orderDir'));
        })
        ->when(!$request->filled('orderBy') && !$request->filled('orderDir'), function ($q) use ($request) {
            $q->orderByDesc('id');
        });

        if ($request->per_page == 'All' && $query->count() > 0) {
            $per_page = $query->count();
        } else if ($request->per_page == 'All' && $query->count() == 0) {
            $per_page = 1;
        } else {
            $per_page = $request->per_page;
        }
        // dd($query->get());
        $query = $query->paginate($per_page);
        return new QueryBuilderBaseDataTableCollection($query);
    }

    public function billRecieve(Request $request, $id)
    {
        $data['type'] = 'error';
        // if(empty($request->payment_method))
        // {
        //     $data['message'] = "Payment method is required";
        //     return response()->json($data);
        // }
        DB::beginTransaction();
        try {
            $approval = MrCommonApproval::with('process_details')->findOrFail($id);
            if($approval->status == 0)
            {
                $billReceive = BillReceive::with(['truck_no','invoice','tr_bill_type','bill','subject','submitted_by'])->findOrFail($approval->subject_id);
                $approval->update([
                    'comment' => $request->comment ?? '',
                    'status' => in_array($request->status,[9,14]) || auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement']) ? 1 : 2,
                    'causer_id' =>  auth()->user()->id,
                    'updated_by' => auth()->user()->id
                ]);
                if($billReceive->bill->approval_process_id == 11){
                    $getProcess = BillReceive::getCFBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }else{
                    $getProcess = BillReceive::getBillProcess();
                    $approvalProcess = collect($getProcess->active_process)->keyBy('permission');
                }
                $approvalProcessKeys = array_keys($approvalProcess->toArray());

                if($approval->status == 1){
                    $finalFlag = 0;
                    if(!auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement']))
                    {
                        if(!isset($approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1])){
                            $finalFlag = 1;
                        }
                    }

                    if($finalFlag == 0)
                    {
                        $approve_data_exist = false;
                        $notification_data = [];
                        if(auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']))
                        {
                            if(auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance']))
                            {
                                $nextPermission = end($approvalProcessKeys);
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 9;
                                $notification_data['url'] = url('/bill-finance');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Fiance Approved And Sent For Settlement';
                            }else{
                                $nextPermission = $approvalProcessKeys[array_search($approval['process_details']['permission'],$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $billReceive->status = 14;
                                $notification_data['url'] = url('/bill-finance');
                                $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for approval. Bill Invoice No. $billReceive->invoice_no";
                                $comment = 'Fiance Reviewed And Sent For Approval';
                            }
                        }elseif(auth()->user()->canany(['Cost and Freight Bill Finance','Bill Approval Finance']))
                        {
                            $nextPermission = end($approvalProcessKeys);
                            $nextProcess = $approvalProcess[$nextPermission];
                            $billReceive->status = 9;
                            $notification_data['url'] = url('/bill-finance');
                            $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill Invoice No. $billReceive->invoice_no";
                            $comment = 'Fiance Approved And Sent For Settlement';
                        }elseif (auth()->user()->canany(['Cost and Freight Bill Settlement','Bill Approval Settlement'])){
                            $billReceive->status = 16;
                            $billReceive->bank_id = $request->bank_id;
                            $billReceive->payment_method = $request->payment_method;
                            $billReceive->iou_id = $request->iou_id;
                            $billReceive->coa_id = $request->coa_id;
                            $billReceive->iou_adjust = $request->iou_adjust;
                            $billReceive->vat_amount = $request->vat_amount;
                            $billReceive->tax_pct = $request->tax_pct;
                            $billReceive->tax_amount = $request->tax_amount;
                            $billReceive->payable_amount = $request->payable_amount > 0 ? $request->payable_amount : 0;
                            $billReceive->receivable_amount = $request->receivable_amount > 0 ? $request->receivable_amount : 0;
                            $billReceive->total_iou_amount = $request->total_iou_amount > 0 ? $request->total_iou_amount : 0;
                            $comment = 'Fiance Settlement Done';
                            $nextProcess = null;
                        }
                        $billReceive->update();
                        if($nextProcess != null)
                        {
                            $approve_data_exist = !MrCommonApproval::where('approval_name',$approval->approval_name)
                            ->where('permission',$nextProcess['permission'])
                            ->where('status',0)
                            ->where('subject_id',$billReceive->id)->exists();
                        }

                        if($nextProcess != null && $approve_data_exist)
                        {
                            $users =  User::permission($nextProcess['permission'])->get();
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
                                'receive_status' => $billReceive->status,
                                'comment' => isset($request->comment) ? $request->comment : (in_array($request->status,[9,14]) ? $comment : 'Rejected By Finance'),
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s'),
                                'notified_id' => $approval['notified_id']
                            ]);
                            Cache::forget('typewise_approval_count');

                        }else{
                            BillReceiveHistory::create([
                                'bill_recieve_id' =>  $billReceive->id,
                                'status' => 2,
                                'receive_status' => 16,
                                'comment' => 'Finance Settlement Done',
                                'date' => date('Y-m-d'),
                                'created_by' => auth()->user()->id,
                                'created_at' => date('Y-m-d H:i:s')
                            ]);
                        }

                    }
                }else{
                    $billReceive->status = auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ? 15 : 8;
                    $billReceive->update();
                    BillReceiveHistory::create([
                        'bill_recieve_id' =>  $billReceive->id,
                        'status' => 2,
                        'receive_status' =>  auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ? 15 : 8,
                        'comment' => isset($request->comment) ? $request->comment : ( auth()->user()->canany(['Cost and Freight Bill Finance Reviewer','Bill Approval Finance Reviewer']) ? 'Rejected By Finance Reviewer' : 'Rejected By Finance Approver'),
                        'date' => date('Y-m-d'),
                        'created_by' => auth()->user()->id,
                        'created_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                if(in_array($billReceive->status,[8,9,14,15,16]))
                {
                    $data['type'] = 'success';
                    $data['message'] = 'Status updated';
                    if($billReceive->status == 16)
                    {
                        if($billReceive->bill_receive_type == 13)
                        {
                            BTBChildInsurance::where('bill_rcv_id',$id)->update(['finance_settlement_status'=>1]);
                        }
                        if($billReceive->bill_receive_type == 1)
                        {
                            // if($billReceive->transport_bill_type == 1)
                            // {
                            //     $journal = $this->billTrackingService->payable_create_journal($billReceive);
                            //     if($journal['status'] == false)
                            //     {
                            //         $data['type'] = 'error';
                            //         $data['message'] = $journal['message'];
                            //         DB::rollback();
                            //         return response()->json($data);
                            //     }
                            // }
                        }
                        $journal = $this->billTrackingService->journal($billReceive,$approval);

                        if($journal['status'] == false)
                        {
                            DB::rollback();
                            $data['type'] = 'error';
                            $data['message'] = $journal['message'];
                            return response()->json($data);
                        }else{
                            $data['entry'] = $journal['entry'];
                        }
                    }elseif (in_array($billReceive->status,[8,15])) {
                        $remove_journal = $this->billTrackingService->remove_previous_journal($billReceive);
                        if($remove_journal['status'] == 'error')
                        {
                            DB::rollback();
                            $data['message'] = $remove_journal['message'];
                            return response()->json($data);
                        }
                    }
                }else{
                    $data['message'] = 'Failed to update!';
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

    protected function processNextSerial($current_serial)
    {
        switch ($current_serial) {
            case 1:
                return 6;
                break;
            case 2:
                return 5;
                break;
            case 3:
                return 4;
                break;
            case 4:
                return 3;
                break;
            case 5:
                return 2;
                break;
            case 6:
                return 1;
                break;
        }
    }

    public function employee_iou_list(int $id)
    {
        $iou_list = IOU::where('created_by',$id)->where([['aj_status','<>',2]])->whereNotNull('paid_by')->get();
        return response()->json($iou_list);
    }

    public function bill_journals(int $id)
    {
        $data['status'] = 'error';
        try {
            $entries = Entry::with(['items.costCentre','items.chartOfAccount.accountGroup','fiscalYear','exchangeRate'])
            ->where('subject_id',$id)
            ->whereIn('subject_type',['Bill Provision','Bill Payable','Bill Settlement'])
            ->orderBy('id','asc')
            ->get();
            if(!$entries->isEmpty())
            {
                $data['status'] = 'success';
                $data['entries'] = $entries;
            }else{
                $data['message'] = 'No Journal Data Found';
            }
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function getCostCenters($unit_id){
        $cost_centers = DB::table('pms.cost_centres')->where("hr_unit_id", $unit_id)->whereNotIn('id', [211, 212, 213, 214, 215])->orderBy('name', 'asc')->get(['id', 'name','account_group_id'])->toArray(); //211, 212, 213, 214, 215 these are aliged for MD Sir cost center which is already coming from Entry::$md_sir_cost_centre
        $md_sir_cost_centers = DB::table('pms.cost_centres')->whereIn('id', Entry::$md_sir_cost_centre)->orderBy('name', 'asc')->get(['id', 'name','account_group_id'])->toArray();
        $rsp['cost_center'] = array_merge($cost_centers, $md_sir_cost_centers);
        $rsp['sub_cost_center'] = DB::table('pms.cost_centres')->where("hr_unit_id", $unit_id)->where('name', '!=', 'COMMON')->orderBy('name', 'asc')->get(['id', 'name','account_group_id']);
        return $rsp;
    }
}
