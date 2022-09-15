<?php

namespace App\Http\Controllers\BillTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\BillTracking\BillReceive;
use DB,Validator;

class BillReceiveController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
       $data['billReceive'] = BillReceive::orderBy('id', 'desc')->get();
        return view('bill-tracking.bill_recieve',compact('data'));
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
        $input = json_decode($request->fields);
        $data['status'] = false;
        $validator = Validator::make(collect($input)->all(), [
            "invoice" => 'required',
            "bill_recieve_type" => 'required',
            "amount" => 'required',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('bill_receive')->where('invoice',$input->invoice)->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {
            $billReceive = new BillReceive();
            $billReceive->invoice = $input->invoice;
            $billReceive->bill_recieve_type = $input->bill_recieve_type;
            $billReceive->amount = $input->amount;
            $billReceive->remarks = $input->remarks;

            if ($request->hasFile("file1")) {
                $filename = pathinfo(
                    $request->file1->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $extension = $request->file1->getClientOriginalExtension();
                $fileNameToStore = str_replace(' ', '-', $filename).'-'.date('ymdHis').".".$extension;
          
                $request->file1->storeAs(
                    "BillTracking/BillReceive",
                    $fileNameToStore,
                    "public"
                );
                $billReceive->file_path = 'storage/BillTracking/BillReceive/'.$fileNameToStore;
            }
            $billReceive->bill_of_date = date('Y-m-d');
            $billReceive->created_by = auth()->user()->id;
            $billReceive->save();
           
            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = $billReceive;
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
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
        $input = json_decode($request->fields);
        $data['status'] = false;
        $validator = Validator::make(collect($input)->all(), [
            "invoice" => 'required',
            "bill_recieve_type" => 'required',
            "amount" => 'required',
        
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data["message"][] = $message;
            }
            return $data;
        }
        else{
            if(DB::table('bill_receive')->where([['invoice',$input->invoice],['id','<>',$id]])->exists())
            {
                $data["message"] = "This record already used!";
                return $data;
            }
        }

        DB::beginTransaction();
        try {
            $billReceive = BillReceive::findOrFail($id);
            $billReceive->invoice = $input->invoice;
            $billReceive->bill_recieve_type = $input->bill_recieve_type;
            $billReceive->amount = $input->amount;
            $billReceive->remarks = $input->remarks;

            if ($request->hasFile("file1")) {
                $filename = pathinfo(
                    $request->file1->getClientOriginalName(),
                    PATHINFO_FILENAME
                );

                $extension = $request->file1->getClientOriginalExtension();
                $fileNameToStore = str_replace(' ', '-', $filename).'-'.date('ymdHis').".".$extension;
          
                $request->file1->storeAs(
                    "BillTracking/BillReceive",
                    $fileNameToStore,
                    "public"
                );
                $billReceive->file_path = 'storage/BillTracking/BillReceive/'.$fileNameToStore;
            }
            $billReceive->updated_by = auth()->user()->id;
           
            $billReceive->save();
           
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';

          
            $data["value"] = $billReceive;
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
        $billReceive["type"] = "error";
        try {
            $billReceive = BillReceive::findOrFail($id);
            $billReceive->delete();
            $billReceive["type"] = "success";
            $billReceive["message"] = "Successfully Deleted";
            return response($billReceive);
        } catch (\Exception $e) {
            $billReceive["message"] = $e->getMessage();
            return response($billReceive);
        }
    }
}
