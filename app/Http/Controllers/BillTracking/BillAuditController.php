<?php

namespace App\Http\Controllers\BillTracking;

use DB;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\GRIRPassModel;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Services\BillTracking\BillTrackingService;
use App\Notifications\BillReceive\BillSubmissionNotification;

class BillAuditController extends Controller
{
    protected $billTrackingService;
    public function __construct(BillTrackingService $billTrackingService)
    {
        $this->billTrackingService = $billTrackingService;
        ini_set('zlib.output_compression', 1);
    }
    public function index()
    {
        // $data['billReceive'] =  BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [1,2,3])->orderBy('id', 'desc')->get();
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id:'';
        $data['billType'] = [];
        $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id','section_type')->get();


        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();

        $data['billTypeView'] = collect($data['billType'])->pluck("bill_type", "id");
        $data['unitList'] = Unit::get();
        $data['currencies'] = DB::table('currencies')->get();
        $data['billReceive'] = [];
        return view('bill-tracking.bill_audit',compact('data'));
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

            $accountJournal =  new accountJournal();
            $accountJournal->bill_recieve_id = $id;
            $accountJournal->date = date('Y-m-d');
            $accountJournal->head_code = $request->head_code;
            $accountJournal->cost_center = $request->cost_center;
            $accountJournal->remarks = "Send To Finance";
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
            $billReceive = BillReceive::with('bill','subject','tr_bill_type','invoice')->findOrFail($id);
            $billReceive->status = $request->status;;
            $billReceive->save();

            if($billReceive->status == 7 && $billReceive->bill_receive_type == 13)
            {
                BTBChildInsurance::where('bill_rcv_id',$id)->update(['audit_status'=>1]);
            }

            // $billReceiveHistory =  new  BillReceiveHistory();
            // $billReceiveHistory->bill_recieve_id = $id;
            // if($request->status==3){
            //     $billReceiveHistory->receive_status = 2;
            //     $billReceiveHistory->status = $request->status;
            //     $billReceiveHistory->comment = "Send To Finance";

            //     $accountJournal =  new accountJournal();
            //     $accountJournal->bill_recieve_id = $id;
            //     $accountJournal->date = date('Y-m-d');
            //     $accountJournal->head_code = $request->head_code;
            //     $accountJournal->cost_center = $request->cost_center;
            //     $accountJournal->remarks = "Send To Audit";
            //     $accountJournal->gr_ir = 1;
            //     $accountJournal->grir_amount = $request->amount;
            //     $accountJournal->expense_amount = $request->amount;
            //     $accountJournal->expense = 0;
            //     $accountJournal->save();

            //     $data['message'] = "Approved and sent to finance";
            // }
            // if($request->status==4){
            //     $billReceiveHistory->receive_status = 0;
            //     $billReceiveHistory->status = $request->status;
            //     $billReceiveHistory->comment = $request->comment;

            //     $data['message'] = "Rejected";
            // }

            // $billReceiveHistory->date = date('Y-m-d');
            // $billReceiveHistory->created_by = auth()->user()->id;
            // $billReceiveHistory->created_at = date('Y-m-d H:i:s');
            // $billReceiveHistory->save();

            if(!in_array($billReceive->bill_receive_type,[22]) && $billReceive->status == 7)
            {
                $journal = $this->billTrackingService->payable_create_journal($billReceive);
                if($journal['status'] == false)
                {
                    $data['type'] = 'error';
                    $data['message'] = $journal['message'];
                    DB::rollback();
                    return response()->json($data);
                }
                $notify_users = User::permission('Bill Settlement')->get();
                if(!$notify_users->isEmpty())
                {
                    $notification_data = [];
                    $notification_data['url'] = url('/bill-finace');
                    $notification_data['title'] = "New ".strtolower($billReceive->bill->bill_type)." bill sent for settlement. Bill tracking code is #$billReceive->code";
                    foreach ($notify_users as $user) {
                        $user->notify(new BillSubmissionNotification($notification_data));
                    }
                }
            }
            $data["value"] = BillReceive::with('unit','truck_no','bill_receive_history','supplier','bill','bill_receive_file','transport_name','acc_head','costcenter','invoice','com_invoice')->findOrFail($id);
            $data['type'] = 'success';
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);

    }




}
