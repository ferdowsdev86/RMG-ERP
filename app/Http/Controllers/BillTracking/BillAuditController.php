<?php

namespace App\Http\Controllers\BillTracking;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BillTracking\BillReceive;
use App\Models\BillTracking\BillReceiveHistory;
use App\Models\BillTracking\Setup\BillType;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\BillTracking\GRIRPassModel;
use App\Models\BillTracking\accountJournal;
use DB;

class BillAuditController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $data['billReceive'] =  BillReceive::with('truck_no','bill_receive_history')->whereIn('status', [1,2,3])->orderBy('id', 'desc')->get();
        $departmentId = isset(auth()->user()->employee) && auth()->user()->employee != null ? auth()->user()->employee->as_department_id:'';
        $billType = BillType::select('id', 'bill_type', 'department_id');
        if(!auth()->user()->hasRole('Super Admin') && $departmentId != ''){
            $billType->where('department_id', $departmentId);
        }
        $data['billType'] = $billType->get();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();

        $data['billTypeView'] = $billType->pluck("bill_type", "id");
//        $transportSupplierData = [
//            [
//                "id" => "3274",
//                "name" => "Perfect Transport Ltd",
//                "cod" => "",
//                "supplier" => "Perfect Transport Ltd",
//            ],
//            [
//                "id" => "3275",
//                "name" => "Oriental Transport Ltd",
//                "cod" => "",
//                "supplier" => "Oriental Transport Ltd",
//            ],
//            [
//                "id" => "3276",
//                "name" => "Jony Transport Ltd",
//                "cod" => "",
//                "supplier" => "Jony Transport Ltd",
//            ],
//            [
//                "id" => "3277",
//                "name" => "Sonali Transport Ltd",
//                "cod" => "",
//                "supplier" => "Sonali Transport Ltd",
//            ],
//            [
//                "id" => "3278",
//                "name" => "Shymoli Transport Ltd",
//                "cod" => "",
//                "supplier" => "Shymoli Transport Ltd",
//            ],
//            [
//                "id" => "3279",
//                "name" => "Driver Unnoyon Somiti",
//                "cod" => "",
//                "supplier" => "Driver Unnoyon Somiti",
//            ],
//            [
//                "id" => "3280",
//                "name" => "Arnisha Transport Ltd",
//                "cod" => "",
//                "supplier" => "Arnisha Transport Ltd",
//            ],
//            [
//                "id" => "3281",
//                "name" => "MBM Transport Ltd",
//                "cod" => "",
//                "supplier" => "MBM Transport Ltd",
//            ],
//            [
//                "id" => "3282",
//                "name" => "Arafat Alim Transport Ltd",
//                "cod" => "",
//                "supplier" => "Arafat Alim Transport Ltd",
//            ],
//            [
//                "id" => "3283",
//                "name" => "APL Logistics Ltd",
//                "cod" => "",
//                "supplier" => "APL Logistics Ltd",
//            ],
//        ];
//        $suppliers = DB::connection("oracle")
//            ->table("comp_lb")
//            ->select(
//                "id",
//                "name",
//                "cod",
//                DB::raw("CONCAT(CONCAT(cod, ' | '), name) as supplier")
//            )
//            ->get();
//
//        $collection = collect($suppliers)
//            ->merge($transportSupplierData)
//            ->all();
//
//         $data['transportNameView'] = collect($suppliers)
//         ->merge($transportSupplierData)
//         ->pluck('name', 'id')
//         ->all();
//        $data["transportName"] = $collection;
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
          $billReceiveHistory =  new  BillReceiveHistory();
          $billReceiveHistory->bill_recieve_id = $id;
          if($request->status==3){
            $billReceiveHistory->receive_status = 2;
            $billReceiveHistory->status = $request->status;
            $billReceiveHistory->comment = "Send To Finance";

            $accountJournal =  new accountJournal();
            $accountJournal->bill_recieve_id = $id;
            $accountJournal->date = date('Y-m-d');
            $accountJournal->head_code = $request->head_code;
            $accountJournal->cost_center = $request->cost_center;
            $accountJournal->remarks = "Send To Audit";
            $accountJournal->gr_ir = 1;
            $accountJournal->grir_amount = $request->amount;
            $accountJournal->expense_amount = $request->amount;
            $accountJournal->expense = 0;
            $accountJournal->save();
          }
          if($request->status==4){
            $billReceiveHistory->receive_status = 0;
            $billReceiveHistory->status = $request->status;
            $billReceiveHistory->comment = $request->comment;
          }

          $billReceiveHistory->date = date('Y-m-d');
          $billReceiveHistory->created_by = auth()->user()->id;
          $billReceiveHistory->created_at = date('Y-m-d H:i:s');
          $billReceiveHistory->save();

          $billReceive = BillReceive::findOrFail($id);
          $billReceive->status = $request->status;;
          $billReceive->save();

           $data["value"] = BillReceive::with('unit','truck_no','bill_receive_history','supplier','bill','bill_receive_file','transport_name','acc_head','costcenter','invoice','com_invoice')->findOrFail($id);

           return response()->json($data);

    }




}
