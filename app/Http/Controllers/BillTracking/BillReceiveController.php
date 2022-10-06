<?php

namespace App\Http\Controllers\BillTracking;

use App\Exports\BillReceive\BillReceiveReportExport;
use App\Http\Controllers\Controller;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\BillTrackingTruck;
use App\Models\BillTracking\Setup\BillType;
use App\Models\Merch\Supplier;
use App\Services\Common\CommonService;
use App\User;
use Barryvdh\DomPDF\Facade as PDF;
use DB,Validator,Excel;
use Illuminate\Http\Request;

class BillReceiveController extends Controller
{
    protected $commService;

    public function __construct(CommonService $commService)
    {
        $this->commService = $commService;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null?auth()->user()->employee->as_department_id:'';
        $billType = BillType::select('id', 'bill_type', 'department_id');
        if(!auth()->user()->hasRole('Super Admin') && $departmentId != ''){
            $billType->where('department_id', $departmentId);
        }
        $data['billType'] = $billType->get();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['getUser'] = User::pluck('name', 'id');
        // $data['billReceive'] = BillReceive::with('truck_no','bill_receive_history','supplier')->orderBy('id', 'desc')->get();
        $data['billReceive'] = [];
        return view('bill-tracking.bill_recieve',compact('data'));
    }
    public function list(Request $request)
    {
        
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null?auth()->user()->employee->as_department_id:'';
        $query = BillReceive::with('truck_no','bill_receive_history','supplier', 'bill');
        if(!auth()->user()->hasRole('Super Admin') && $departmentId != ''){
            $query->where('department_id', $departmentId);
        }
        if($request->has('status')){
            $query->whereIn('status', $request->get('status'));
        }
        
        return $this->commService->sortPaginate($query, $request);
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
        $input = json_decode($request->fields);
         
        $data['status'] = false;
        $validator = Validator::make(collect($input)->all(), [
            "invoice" => 'required',
            "bill_receive_type" => 'required',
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
            $billType = BillType::find($input->bill_receive_type);
            
            $billReceive = new BillReceive();
            $billReceive->invoice = $input->invoice;
            $billReceive->bill_receive_type = $input->bill_receive_type;
            $billReceive->department_id = $billType->department_id;
            $billReceive->amount = $input->amount;
            $billReceive->remarks = $input->remarks; 
            $billReceive->commercial_invoice = $input->commercial_invoice;
            $billReceive->supplier_id = $input->supplier_id;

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
            $billReceive->status = 0;
            $billReceive->created_by = auth()->user()->id;
            $billReceive->save();

            $billReceiveHistory =  new  BillReceiveHistory();
            $billReceiveHistory->bill_recieve_id =$billReceive->id;
            $billReceiveHistory->status = 0;
            $billReceiveHistory->receive_status = 0;
            $billReceiveHistory->comment = 'Create New Bill';
            $billReceiveHistory->date = date('Y-m-d');
            $billReceiveHistory->created_by = auth()->user()->id;
            $billReceiveHistory->created_at = date('Y-m-d H:i:s');
            $billReceiveHistory->save();

            
            if(count($input->truck_no) != 0)
            {
                foreach($input->truck_no as $x => $val) 
                {
                    $billTrackingTruck = new BillTrackingTruck();
                    $billTrackingTruck->bill_recieve_id = $billReceive->id;
                    $billTrackingTruck->truck_no = $val->text;
                    $billTrackingTruck->created_by = auth()->user()->id;
                    $billTrackingTruck->save();
                 }
            }

            $data['status'] = true;
            $data['message'] = 'Data Saved Successfully';

          
            $data["value"] = BillReceive::with('truck_no','bill_receive_history','supplier', 'bill')->findOrFail($billReceive->id);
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

    public function statusChange(Request $request, $id)
    {
        $billReceiveHistory =  new  BillReceiveHistory();
        $billReceiveHistory->bill_recieve_id = $id;
        $billReceiveHistory->status = 6;
        $billReceiveHistory->receive_status = 4;
        $billReceiveHistory->comment = 'Send To Approval';
        $billReceiveHistory->date = date('Y-m-d');
        $billReceiveHistory->created_by = auth()->user()->id;
        $billReceiveHistory->created_at = date('Y-m-d H:i:s');
        $billReceiveHistory->save();

        $billReceive = BillReceive::findOrFail($id);
        $billReceive->status = 6;
        $billReceive->save();
        
         $data["value"] = BillReceive::with('truck_no','bill_receive_history','supplier')->findOrFail($id);
         return response()->json($data);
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
        $data['status'] = false;
        $validator = Validator::make(collect($input)->all(), [
            "invoice" => 'required',
            "bill_receive_type" => 'required',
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
            $billType = BillType::find($input->bill_receive_type);
            $billReceive = BillReceive::findOrFail($id);
            $billReceive->invoice = $input->invoice;
            $billReceive->bill_receive_type = $input->bill_receive_type;
            $billReceive->commercial_invoice = $input->commercial_invoice;
            $billReceive->supplier_id = $input->supplier_id;
            $billReceive->amount = $input->amount;
            $billReceive->department_id = $billType->department_id;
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

            if(count($input->truck_no) != 0 && $input->bill_receive_type == 'Truck Invoice' )
            {
                foreach($input->truck_no as $x => $val) 
                 {
                    if(DB::table('bill_tracking_truck')->where([['truck_no',$val->text],['bill_recieve_id',$id]])->exists())
                    {
                     continue;
                    }
                    else
                    {
                        $billTrackingTruck = new BillTrackingTruck();
                        $billTrackingTruck->bill_recieve_id = $billReceive->id;
                        $billTrackingTruck->truck_no = $val->text;
                        $billTrackingTruck->created_by = auth()->user()->id;
                        $billTrackingTruck->save();
                    }
                }
            }

         
           
            $data['status'] = true;
            $data['message'] = 'Data Update Successfully';

       
            $data["value"] = BillReceive::with('truck_no','bill_receive_history','supplier', 'bill')->findOrFail($id);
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


 
    public function downloadFile($type, Request $request)
    {
       
        if($type == 'excel')
         {
            $data['billReceive'] = BillReceive::with('truck_no','bill_receive_history','supplier', 'bill')->orderBy('id', 'desc')->get();
            $filename = 'BillReceiveReport.xlsx';
            return Excel::download(new BillReceiveReportExport($data), $filename);
        }
        if($type == 'pdf')
        {
            $billReceive = BillReceive::with('truck_no','bill_receive_history','supplier', 'bill')->orderBy('id', 'desc')->get();
            $pdf = PDF::loadView('bill-tracking.reports.bill-recieve-report_pdf', compact('billReceive'));
            return $pdf->stream('BillReceiveReport.pdf');
        }
    }
    
}
