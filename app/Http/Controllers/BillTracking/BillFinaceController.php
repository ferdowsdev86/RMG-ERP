<?php

namespace App\Http\Controllers\BillTracking;

use DB;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\accountJournal;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\TransportName;
use App\Services\BillTracking\BillTrackingService;

class BillFinaceController extends Controller
{
    protected $billTrackingService;
    public function __construct(BillTrackingService $billTrackingService)
    {
        $this->billTrackingService = $billTrackingService;
    }

    public function index()
    {
        // $data['billReceive'] = BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [1,3])->orderBy('id', 'desc')->get();
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id:'';
        $data['billType'] = [];
        if (auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Developer')) {
            $data['billType'] = BillType::select('id', 'bill_type', 'supplier_type','coa_id')->get();
        } else {
            $data['billType'] = BillType::with('many_departments')->where(function($q){
                $q->whereHas('many_departments', function ($query){
                    $query->where('department_id', auth()->user()->employee->as_department_id);
                });
            })->select('id', 'bill_type', 'supplier_type','coa_id')->get();
        }
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $getAllGroupAndLedgers = getAllGroupAndLedgers();
        $data['chart_of_accounts'] = chartOfAccountsWithGroup([], 0, $getAllGroupAndLedgers, []);

        $data['billTypeView'] = collect($data['billType'])->pluck("bill_type", "id");

        $data['department'] = collect(department_by_id())->values();
        $data['accountHead'] = AccountHead::get();
        $data['billReceive'] = [];
        return view('bill-tracking.bill_finace',compact('data'));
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
        //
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
        $data['status'] = 'error';
        DB::beginTransaction();
        try {

            $billReceive = BillReceive::with(['truck_no','invoice'])->findOrFail($id);
            $billReceive->status = $request->status;
            $billReceive->coa_id = $request->coa_id;
            $billReceive->payment_method = $request->payment_method;
            $billReceive->iou_id = $request->iou_id;
            $billReceive->save();


            $billReceiveHistory =  new  BillReceiveHistory();
            $billReceiveHistory->bill_recieve_id = $id;
            if($request->status==1){
                $billReceiveHistory->receive_status = 2;
                $billReceiveHistory->status =1;
                $billReceiveHistory->comment = "Paid";

                $accountJournal =  new accountJournal();
                $accountJournal->bill_recieve_id = $id;
                $accountJournal->date = date('Y-m-d');
                $accountJournal->head_code = $request->head_code;
                $accountJournal->cost_center = $request->cost_center;
                $accountJournal->remarks = "Complete";
                $accountJournal->gr_ir = 1;
                $accountJournal->grir_amount = $request->amount;
                $accountJournal->expense_amount = $request->amount;
                $accountJournal->expense = 0;
                $accountJournal->save();
            }
            if($request->status==5){
                $billReceiveHistory->receive_status = 0;
                $billReceiveHistory->status = $request->status;
                $billReceiveHistory->comment = $request->comment;
            }

            $billReceiveHistory->date = date('Y-m-d');
            $billReceiveHistory->created_by = auth()->user()->id;
            $billReceiveHistory->created_at = date('Y-m-d H:i:s');
            $billReceiveHistory->save();
            if(in_array($billReceive->status,[1,5]))
            {

                $data['status'] = 'success';
                $data['message'] = 'Status updated';
                if($billReceive->status == 1)
                {
                    if($billReceive->bill_receive_type == 13)
                    {
                        BTBChildInsurance::where('bill_rcv_id',$id)->update(['finance_settlement_status'=>1]);
                    }
                    $journal = $this->billTrackingService->journal($billReceive);

                    if($journal['status'] == false)
                    {
                        DB::rollback();
                        $data['status'] = 'error';
                        $data['message'] = 'Failed to update!';
                    }
                }

            }else{
                $data['message'] = 'Failed to update!';
            }
            $data["value"] = BillReceive::with('unit','truck_no','bill_receive_history','supplier','bill','bill_receive_file','transport_name','acc_head','costcenter','invoice','com_invoice')->findOrFail($id);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }

        return response()->json($data);

    }

}
