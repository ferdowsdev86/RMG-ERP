<?php

namespace App\Http\Controllers\BillTracking;

use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\BillType;
use App\Models\BillTracking\Setup\TransportName;
use Illuminate\Http\Request;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\ChildAccountHead;


class BillApprovalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        /*$data['billReceive'] =  BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [1,2,3,6])->orderBy('id', 'desc')->get();*/
        $billType = BillType::select('id', 'bill_type', 'department_id');
        if(!auth()->user()->hasRole('Super Admin') && $departmentId != ''){
            $billType->where('department_id', $departmentId);
        }
        $data['billType'] = $billType->pluck("bill_type", "id");
        $data['transportName'] = TransportName::pluck("transport_name", "id");
        $data['billReceive'] = [];
        return view('bill-tracking.bill_approval',compact('data'));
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

        //dd($request);
        $billReceiveHistory =  new  BillReceiveHistory();
        $billReceiveHistory->bill_recieve_id = $id;
        if($request->status==2){
            $billReceiveHistory->receive_status = 5;
            $billReceiveHistory->status = 8;
            $billReceiveHistory->comment = "Send To GRIR";
        }
        if($request->status==9){
         
            $billReceiveHistory->receive_status = 0;
            $billReceiveHistory->status = $request->status;
            $billReceiveHistory->comment = $request->comment;
        }
         
        $billReceiveHistory->date = date('Y-m-d');
        $billReceiveHistory->created_by = auth()->user()->id;
        $billReceiveHistory->created_at = date('Y-m-d H:i:s');
        $billReceiveHistory->save();
        $billReceive = BillReceive::findOrFail($id);
        $billReceive->status = 8;
        $billReceive->save();
          
        $data["value"] = BillReceive::with('truck_no','bill_receive_history')->findOrFail($id);

        return response()->json($data);
         
    }
}
