<?php

namespace App\Http\Controllers\BillTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveHistory;

class BillAuditController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $data['billReceive'] =  BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [2,3,4,5])->orderBy('id', 'desc')->get();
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
          $billReceiveHistory =  new  BillReceiveHistory();
          $billReceiveHistory->bill_recieve_id = $id;
          $billReceiveHistory->status = $request->status;
          $billReceiveHistory->receive_status = $request->status;
          $billReceiveHistory->comment = $request->comment;
          $billReceiveHistory->date = date('Y-m-d');
          $billReceiveHistory->created_by = auth()->user()->id;
          $billReceiveHistory->created_at = date('Y-m-d H:i:s');
          $billReceiveHistory->save();

          $billReceive = BillReceive::findOrFail($id);
          $billReceive->status = $request->status;;
          $billReceive->save();
          
           $data["value"] = BillReceive::with('truck_no','bill_receive_history')->findOrFail($id);

           return response()->json($data);
         
    }

    public function statusChange(Request $request, $id)
    {

                $billReceiveHistory =  new  BillReceiveHistory();
                $billReceiveHistory->bill_recieve_id = $id;
                $billReceiveHistory->status = 2;
                $billReceiveHistory->receive_status = 2;
                $billReceiveHistory->comment = 'Send To Audit';
                $billReceiveHistory->date = date('Y-m-d');
                $billReceiveHistory->created_by = auth()->user()->id;
                $billReceiveHistory->created_at = date('Y-m-d H:i:s');
                $billReceiveHistory->save();

                $billReceive = BillReceive::findOrFail($id);
                $billReceive->status = 3;
                $billReceive->save();
                
                 $data["value"] = BillReceive::with('truck_no','bill_receive_history')->findOrFail($id);
                 return response()->json($data);
    }
}
