<?php

namespace App\Http\Controllers\StoreInventory;

use App\User;
use DB,Validator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\StoreInventory\StoreInventoryRequisition;
use App\Models\StoreInventory\StoreInventoryRequisitionDetails;
use App\Notifications\StoreInventory\InvRequisitionApprovalNotification;

class RequisitionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
     
        return view("store_inventory.requisition_list");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $data['buyerList'] = DB::table("mr_buyer") ->select(
            "b_id",
            "b_shortname",
         
        )->get();
        $data['uomList'] = DB::table("uom") ->select(
            "id",
            "measurement_name",
            "measurement_short_name",
         
        )->get();

      
        return view("store_inventory.requisition_create", compact('data'));
    }

    public function filterData(Request $request)
    {
        //
        $data=[];
        if($request->stage == 1 && $request->buyer){
            $data['styleList'] = DB::table("mr_buyer as mb")
            ->leftJoin(
                "mr_style as ms",
                "mb.b_id",
                "ms.mr_buyer_b_id"
            )
            ->select(
                "ms.stl_id",
                "ms.stl_product_name",
                "mb.b_id"
             
            )->where('b_id',$request->buyer)
            ->whereNotNull('stl_product_name')
            ->get();

            $data['poList'] = DB::table("mr_purchase_order as po")
            ->leftJoin(
                "mr_order_entry as me",
                "po.mr_order_entry_order_id",
                "me.order_id"
            )
            ->leftJoin(
                "mr_order_entry as me",
                "po.mr_order_entry_order_id",
                "me.order_id"
            )
            ->select(
                "me.order_id",
                "po.po_no",
                "po.po_id"
             
            )
            //->where('order_id',$request->order)
            ->whereNotNull('po_no')
            ->get();
           
        }
        if($request->stage == 2 && $request->style){
            $data['orderList'] = DB::table("mr_order_entry as me")
            ->leftJoin(
                "mr_style as ms",
                "me.mr_style_stl_id",
                "ms.stl_id"
            )
            ->select(
                "ms.stl_id",
                "me.order_id",
                "me.order_code"
             
            )
           ->where('stl_id',$request->style)
            ->whereNotNull('order_code')
            ->get();
           
        }
        if($request->stage == 3 && $request->order){
            $data['poList'] = DB::table("mr_purchase_order as po")
            ->leftJoin(
                "mr_order_entry as me",
                "po.mr_order_entry_order_id",
                "me.order_id"
            )
            ->select(
                "me.order_id",
                "po.po_no",
                "po.po_id"
             
            )
            //->where('order_id',$request->order)
            ->whereNotNull('po_no')
            ->get();
           
        }
        if($request->stage == 4 && $request->po_id){
            $data['itemList'] = DB::table("mr_booking as b")
            ->leftJoin(
                "mr_purchase_order as po",
                "po.mr_order_entry_order_id",
                "b.order_id"
            )
            ->leftJoin(
                "mr_cat_item as item",
                "b.mr_cat_item_id",
                "item.id"
            )
          
            ->select(
                "item.id",
                "item_name",
                "po.po_no",
                "po.po_id",
                "b.order_id"
            )
            ->where('po_id',$request->po_id)
            ->whereNotNull('po_id')
            ->groupBy('item_name')
            ->havingRaw('COUNT(*) > 1')
            ->get();
        }
        if($request->stage == 5 && $request->search){
            $data['poList'] = DB::table("mr_purchase_order")
            ->select(
                "po_no",
                "po_id",
               )
             ->where('po_no', 'like', '%'.$request->search.'%')
            ->whereNotNull('po_id')
            ->groupBy('po_no')
            ->havingRaw('COUNT(*) > 1')
            ->get();
        }

       

        return response()->json($data);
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
         $data['type'] = 'error';
       
         $validator = Validator::make($request->all(), [
             "po_id" => "required",
         ]);
 
         if ($validator->fails()) {
             foreach ($validator->errors()->all() as $message) {
                 $data["message"][] = $message;
             }
             return $data;
         }
         $requisition_no = StoreInventoryRequisition::generateRequisitionNo(10);
         if(DB::table('mbm_store_inventory.st_requisition')->where([['requisition_no',$requisition_no],['po_id',$request->po_id]])->exists())
         {
             $data["message"] = "This record already used!";
             return $data;
         }
 
         DB::beginTransaction();
         try {
               
             $requisition = new StoreInventoryRequisition();
             $requisition->po_id = $request->po_id;
             $requisition->requisition_no = $requisition_no;
             $requisition->requisition_date = date('Y-m-d H:i:s');
             $requisition->remarks = $request->remarks;
             $requisition->status = 1;
             $requisition->delivery_status = 1;
             $requisition->created_by = auth()->user()->id;
            
             if($requisition->save()){
               
                foreach($request->item_list as $x => $val) 
                {
                    $requisitionDetails = new StoreInventoryRequisitionDetails();
                    $requisitionDetails->requisition_id = $requisition->id;
                    $requisitionDetails->item_id = $val['item_id'];
                    $requisitionDetails->qty = $val['qty'];
                    // $requisitionDetails->receive_qty = $val['receive_qty'];
                    $requisitionDetails->created_by = auth()->user()->id;
                    $requisitionDetails->save();
                
                }

                $getProcess = StoreInventoryRequisition::getProcess();
                // dd($getProcess);
                if($getProcess != null && count($getProcess->active_process) > 0){
                    $firstStage = $getProcess->active_process[0];
                    $mail_notification_data['subject'] = 'Requisition Approval Notification - '.$requisition_no;
                    $mail_notification_data['notifiable_type'] = 'requisition_approval';
                    $mail_notification_data['requisition_no'] = $requisition_no;
                    $mail_notification_data['btn_link'] = url('store_inventory/requisition-approval-list');
                    $mail_notification_data['email_body'] = 'This is to inform you that a new Requisition <b>"'.$requisition_no.'"</b> is pending for approval process. Please kindly click the below button to complete the approval process.';
                    $users = User::permission($firstStage->permission)->get();

                    if(!$users->isEmpty())
                    {
                        foreach ($users as $user) {
                            $user->notify((new InvRequisitionApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                        }
                    }
                }
                $data['url'] = url("store_inventory/requisition");
               
                $data['message'] = 'Data Saved Successfully';
             }else{
                $data['message'] = 'Failed to save data';
             }
             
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
   
}
