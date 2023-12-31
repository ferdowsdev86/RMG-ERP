<?php

namespace App\Http\Controllers\BillTracking;

use DB;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Commercial\BTBMaster;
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
use App\Notifications\BillReceive\BillSubmissionNotification;


class BillApprovalController extends Controller
{

    protected $billTrackingService;
    public function __construct(BillTrackingService $billTrackingService)
    {
        $this->billTrackingService = $billTrackingService;
        ini_set('zlib.output_compression', 1);
    }

    public function index()
    {
        // dd(collect(ChildAccountHead::get())->pluck('acc_typ')->filter()->unique()->all());

        /*$data['billReceive'] =  BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [1,2,3,6])->orderBy('id', 'desc')->get();*/
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id:'';

        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();

        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();

        $data['billTypeView'] = collect($data['billType'])->pluck("bill_type", "id");
        $data['unitList'] = Unit::get();
        $data['currencies'] = DB::table('currencies')->get();
        $data['billReceive'] = [];
        return view('bill-tracking.bill_approval',compact('data'));
    }

    public function merchantApproval()
    {
        // dd(collect(ChildAccountHead::get())->pluck('acc_typ')->filter()->unique()->all());

        /*$data['billReceive'] =  BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [1,2,3,6])->orderBy('id', 'desc')->get();*/
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id:'';
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['unitList'] = Unit::get();
        $data['currencies'] = DB::table('currencies')->get();
        $data['billTypeView'] = collect($data['billType'])->pluck("bill_type", "id");
        $data['billReceive'] = [];
        return view('bill-tracking.merchant_bill_approval',compact('data'));
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        $input = json_decode($request->fields);

        DB::beginTransaction();
        try {
           $grirPass =  new  GRIRPassModel();
           $grirPass->bill_recieve_id = $id;
           $grirPass->amount = $input->amount;
           $grirPass->previous_amount = $input->previous_amount;
           $grirPass->created_by = auth()->user()->id;
           $grirPass->created_at = date('Y-m-d H:i:s');
           $grirPass->save();

           $billReceive = BillReceive::findOrFail($id);
           $billReceive->amount = $input->amount;
           $billReceive->save();

           if($billReceive->bill_receive_type == 13){
                BTBChildInsurance::whereIn('bill_rcv_id',$id)->update(['sent_finance'=>1]);
           }

           $accountJournal =  new accountJournal();
           $accountJournal->bill_recieve_id = $id;
           $accountJournal->date = date('Y-m-d');
           $accountJournal->head_code = $request->head_code;
           $accountJournal->cost_center = $request->cost_center;
           $accountJournal->remarks = "Send To GR/IR";
           $accountJournal->gr_ir = 0;
           $accountJournal->grir_amount = $input->previous_amount;
           $accountJournal->expense_amount = $input->amount;
           $accountJournal->expense = 1;
           $accountJournal->save();

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

            $data["value"] = BillReceive::with('unit','truck_no','bill_receive_history','supplier','bill','bill_receive_file','transport_name','acc_head','costcenter','invoice','com_invoice')->findOrFail($id);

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
        //

    }

    public function billRecieve(Request $request, $id)
    {
        $data['type'] = 'error';
        DB::beginTransaction();
        try {

            $billReceive = BillReceive::with('bill','subject','submitted_by','tr_bill_type')->findOrFail($id);
            $status = $request->status;
            $billReceive->update(['status'=>$status]);

            // $billReceiveHistory =  new  BillReceiveHistory();
            // $billReceiveHistory->bill_recieve_id = $id;

            // if($request->status==7){
            //     $billReceiveHistory->receive_status = 0;
            //     $billReceiveHistory->status = $request->status;
            //     $billReceiveHistory->comment = $request->comment;
            // }

            // if($request->status==8){
            //     $billReceiveHistory->receive_status = 5;
            //     if(in_array($billReceive->bill_receive_type,[1,13]))
            //     {
            //         $billReceiveHistory->status = 2;
            //         $billReceiveHistory->comment = "Sent To Audit";
            //     }else{
            //         $billReceiveHistory->status = $request->status;
            //         $billReceiveHistory->comment = "Sent To GRIR";
            //     }
            // }

            // $billReceiveHistory->date = date('Y-m-d');
            // $billReceiveHistory->created_by = auth()->user()->id;
            // $billReceiveHistory->created_at = date('Y-m-d H:i:s');
            // $billReceiveHistory->save();

            if($billReceive->status == 5)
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

                $notify_users = User::permission('Bill Audit')->get();
                if(!$notify_users->isEmpty())
                {
                    $notification_data = [];
                    $notification_data['url'] = url('/bill-audit');
                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for audit. Bill tracking code is #$billReceive->code";
                    foreach ($notify_users as $user) {
                        $user->notify(new BillSubmissionNotification($notification_data));
                    }
                }
            }elseif ($billReceive->status == 1) {
                $notify_user = User::where('associate_id',$billReceive->submitted_by->employee->reporting_to)->first();
                if($notify_user)
                {
                    $notification_data = [];
                    $notification_data['url'] = url('/bill-tracking-approval');
                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill submitted for approval. Bill No. is #$billReceive->invoice_no";
                    $notify_user->notify(new BillSubmissionNotification($notification_data));
                }
            }
            $data["value"] = BillReceive::with('unit','truck_no','bill_receive_history','supplier','bill','bill_receive_file','transport_name','acc_head','costcenter','invoice','com_invoice')->findOrFail($id);
            $data['type'] = 'success';
            if(in_array($billReceive->status,[1,5]))
            {
                $data['message'] = "Approved and sent to audit";
            }else{
                $data['message'] = "Rejected";
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);

    }
}
