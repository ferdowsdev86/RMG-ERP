<?php

namespace App\Http\Controllers\Merch\ProformaInvoice;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use Illuminate\Http\Request;
use Validator, DB;


class BlockPiController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;
    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['buyer'] = buyer_by_id();
        $data['unit'] = collect(unit_by_id())->whereNotIn('hr_unit_id', [4,5]);
        $data['supplier'] = collect(supplier_by_id())->where('status', 1);
        $data['item'] = item_by_id();
        // $data['sales_contract'] = DB::table('cm_sales_contract')->get();
        $data['sales_contract'] = [];
        return view('merch.proforma_invoice.block_pi.index', compact('data'));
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
        $inputField = json_decode($request->inputField, true);
        $validator = Validator::make($inputField, [
            'pi_no' => 'required|unique:cm_pi_master,pi_no',
            'unit_id' => 'required',
            'buyer_id' => 'required',
            'supplier_id' => 'required',
            'total_value' => 'required',
            'contract_id' => 'required',
            'order_ids' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        $validator1 = Validator::make($request->all(), [
            'files.*' => 'mimes:csv,txt,xlx,xls,xlsx,pdf,tif,doc,docx'
        ]);
        if ($validator1->fails()) {
            foreach ($validator1->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }
        $d = $this->processForApproval($inputField);
        dd($d);
        DB::beginTransaction();
        try {
            $inputField = (object) $inputField;

            $cm_pi_master_id = DB::table('cm_pi_master')->insertGetId([
                'pi_no' => $inputField->pi_no,
                'unit_id' => $inputField->unit_id,
                'mr_buyer_b_id' => $inputField->buyer_id,
                'mr_supplier_sup_id' => $inputField->supplier_id,
                'booking_sup_id' => $inputField->supplier_id,
                'total_pi_qty' => $inputField->total_qty ?? null,
                'total_pi_value' => $inputField->total_value,
                'block_remaining_value' => $inputField->total_value,
                'contract_id' => $inputField->contract_id,
                'block_status' => 1,
                'created_by' => auth()->user()->id,
            ]);
            if (isset($inputField->order_ids)) {
                $items = item_by_id();
                foreach ($inputField->order_ids as $order_id) {
                    if (isset($inputField->item_ids)) {
                        foreach ($inputField->item_ids as $item_id) {
                            DB::table('cm_pi_details')->insert([
                                'order_id' => $order_id,
                                'mr_supplier_sup_id' => $inputField->supplier_id,
                                'mr_cat_item_mcat_id' => $items[$item_id]->mcat_id ?? null,
                                'mr_cat_item_id' => $item_id,
                                'pi_id' => $cm_pi_master_id,
                            ]);
                        }
                    }
                }
            }

            foreach ($request->files as $files) {
                foreach ($files as $file) {

                    $filePath = $this->bookingPiService->fileProcess($file);
                    $this->bookingPiRepository->piFileSore($cm_pi_master_id, $filePath, 'PI');
                }
            }

            // approval process
            $this->processForApproval($inputField);
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Block PI insert';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function processForApproval($inputField)
    {
        $getProcess = CmPiMaster::getBlockPiProcess();
        dd($getProcess);
        if($getProcess != null && count($getProcess->active_process) > 0){
            $order->update(['approval' => 0]);
            $firstStage = $getProcess->active_process[0];
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'order_costing',
                'description' => 'Order Costing Approval',
                'subject_type' => 'App\Models\Merch\OrderEntry',
                'subject_id' => $order->order_id,
                'causer_type' => 'App\User',
                // 'causer_id' => auth()->user()->id,
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $buyer = (isset($getBuyer[$order->mr_buyer_b_id]) ? $getBuyer[$order->mr_buyer_b_id]->b_name : '');
            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'order_costing';
            $mail_notification_data['mail_subject'] = 'Buyer '.$buyer.' Order Costing Approval Notification - '.$order->order_code;
            $mail_notification_data['mail_body'] = 'This is to inform you that Order No.: <b>"'.$order->order_code.'"</b> of the buyer <b>'.$buyer.'</b> is
             pending for approval process. Please kindly click the below button to complete the approval process.';

            $notified_users = [];

            // dd($mail_notification_data);
            $users = User::permission($firstStage->permission)->whereHas('user_team',function($q) use ($order){
                $q->where([['mr_team_id',$order->style->mr_team_id],['team_lead',1]]);
            })->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                    $mail_notification_data['btn_link'] = url('verify-order-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('order_costing'));
                    $user->notify((new OrderCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }
            $approval['notified_id'] = implode(",",$notified_users);
            MrCommonApproval::insertOrIgnore($approval);

            Cache::forget('typewise_approval_count');
        }else{
            $order->update(['approval' => 1]);
        }
        $this->orderRepository->tnaCostingStore($order->order_id);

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
        $data['buyer'] = buyer_by_id();
        $data['unit'] = unit_by_id();
        $data['supplier'] = supplier_by_id();
        $data['item'] = item_by_id();
        $data['sales_contract'] = DB::table('cm_sales_contract')->get();
        $data['pi'] = DB::table('cm_pi_master')->where('id', $id)->first();
        $data['pi_details'] = DB::table('cm_pi_details')->where('pi_id', $id)->get();
        $data['item_ids'] = $data['pi_details']->pluck('mr_cat_item_id')->unique();
        $data['order_ids'] = $data['pi_details']->pluck('order_id')->unique();
        return view('merch.proforma_invoice.block_pi.edit', compact('data'));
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
        $inputField = json_decode($request->inputField, true);
        $validator = Validator::make($inputField, [
            'pi_no' => 'required|unique:cm_pi_master,pi_no,' . $inputField['id'] . ',id',
            'unit_id' => 'required',
            'buyer_id' => 'required',
            'supplier_id' => 'required',
            'total_value' => 'required',
            'contract_id' => 'required',
            'order_ids' => 'required',
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        $validator1 = Validator::make($request->all(), [
            'files.*' => 'mimes:csv,txt,xlx,xls,xlsx,pdf,tif,doc,docx'
        ]);
        if ($validator1->fails()) {
            foreach ($validator1->errors()->all() as $message) {
                $data['message'][] = $message;
            }
            $data['type'] = 'error';
            return $data;
        }

        DB::beginTransaction();
        try {
            $inputField = (object) $inputField;

            $cm_pi_master_id = $inputField->id;
            $block_child_pi = DB::table('cm_pi_master')->where('block_pi_id', $cm_pi_master_id)->get();
            $total_pi_value = $block_child_pi->sum('total_pi_value') ?? 0;
            DB::table('cm_pi_master')->where('id', $cm_pi_master_id)->update([
                'pi_no' => $inputField->pi_no,
                'unit_id' => $inputField->unit_id,
                'mr_buyer_b_id' => $inputField->buyer_id,
                'mr_supplier_sup_id' => $inputField->supplier_id,
                'booking_sup_id' => $inputField->supplier_id,
                'total_pi_qty' => $inputField->total_qty ?? null,
                'total_pi_value' => $inputField->total_value,
                'block_remaining_value' => $inputField->total_value - $total_pi_value,
                'contract_id' => $inputField->contract_id,
                'block_status' => 1,
                'updated_by' => auth()->user()->id,
            ]);
            DB::table('cm_pi_details')->where('pi_id', $cm_pi_master_id)->delete();
            if (isset($inputField->order_ids)) {
                $items = item_by_id();
                foreach ($inputField->order_ids as $order_id) {
                    if (isset($inputField->item_ids)) {
                        foreach ($inputField->item_ids as $item_id) {
                            DB::table('cm_pi_details')->insert([
                                'order_id' => $order_id,
                                'mr_supplier_sup_id' => $inputField->supplier_id,
                                'mr_cat_item_mcat_id' => $items[$item_id]->mcat_id ?? null,
                                'mr_cat_item_id' => $item_id,
                                'pi_id' => $cm_pi_master_id,
                            ]);
                        }
                    }
                }
            }

            foreach ($request->files as $files) {
                foreach ($files as $file) {

                    $filePath = $this->bookingPiService->fileProcess($file);
                    $this->bookingPiRepository->piFileSore($cm_pi_master_id, $filePath, 'PI');
                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Block PI Update';
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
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
    public function get_contract_wise_order($id)
    {
        try {
            $data['order'] = DB::table('mr_order_entry')->where('sales_contract_id', $id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function get_block_pi()
    {
        try {
            $data['block_pi'] = DB::table('cm_pi_master')->where('block_status', 1)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
