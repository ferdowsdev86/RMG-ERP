<?php

namespace App\Http\Controllers\Merch\ProformaInvoice;

use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrCommonApproval;
use App\Notifications\Merch\NotifyWithEmail;
use App\Repository\Merch\BookingPiRepository;
use App\Services\Merch\BookingPiService;
use App\User;
use Illuminate\Http\Request;
use Validator, DB, Cache;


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
            $this->processForApproval($cm_pi_master_id);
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

    public function processForApproval($cm_pi_master_id)
    {
        $getProcess = CmPiMaster::getBlockPiProcess();
        $getBuyer = buyer_by_id();
        $pi = CmPiMaster::findOrFail($cm_pi_master_id);
        if($getProcess != null && count($getProcess->active_process) > 0){
            
            $pi->update(['approval' => 0]);
            $firstStage = $getProcess->active_process[0];
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'block_pi',
                'description' => 'Block PI Approval',
                'subject_type' => 'App\Models\Commercial\CmPiMaster',
                'subject_id' => $pi->id,
                'causer_type' => 'App\User',
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];
            // dd(auth()->user()->buyer_permissions(), $approval);
            $buyer = $getBuyer[$pi->mr_buyer_b_id]->b_name??'';
            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'block_pi';
            $mail_notification_data['subject'] = 'Buyer '.$buyer.' Block PI Approval Notification - '.$pi->pi_no;
            $mail_notification_data['body'] = 'This is to inform you that PI No.: <b>"'.$pi->pi_no.'"</b> of the buyer <b>'.$buyer.'</b> is pending for approval process. Please kindly click the below button to complete the approval process.';

            $notified_users = [];

            // dd($mail_notification_data);

            $users = User::permission($firstStage->permission)->get();
            $getUser = [];
            foreach ($users as $user) {
                $byrPer = explode(',', $user->buyer_permissions);
                if(array_intersect(auth()->user()->buyer_permissions(), $byrPer)){
                    $getUser[] = $user;
                }
            }
            if(count($getUser) == 0){
                $users = User::whereIn('email', ['ferdows.alam@mbm.group'])->get();
            }
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    array_push($notified_users,$user->id);
                    $mail_notification_data['btn_link'] = url('merch/approval-section/block_pi');
                    $user->notify((new NotifyWithEmail($mail_notification_data))->delay(now()->addSeconds(2)));
                }
            }
            $approval['notified_id'] = implode(",",$notified_users);
            MrCommonApproval::insertOrIgnore($approval);

            Cache::forget('typewise_approval_count');
        }else{
            $pi->update(['approval' => 1]);
        }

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
            // re approval process
            $this->processForApproval($cm_pi_master_id);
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
    public function getByrContract($id)
    {
        try {
            $data['sales_contract'] = DB::table('cm_sales_contract')->select('id', 'lc_contract_no')->where('mr_buyer_b_id', $id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function get_contract_wise_order($id)
    {
        try {
            $data['order'] = DB::table('mr_order_entry')->select('order_id', 'order_code')->where('sales_contract_id', $id)->get();
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function get_block_pi(Request $request)
    {
        try {
            $query = DB::table('cm_pi_master')
                ->where('block_status', 1)
                ->where('approval', 1)
                ->where('block_remaining_value', '>', 0);
            if(isset($request->buyer_id) && $request->buyer_id != null){
                $query->where('mr_buyer_b_id', $request->buyer_id);
            }
            $data['block_pi'] = $query->get();
            $data['contract_id'] = null;
            // $data['sales_contract'] = DB::table('cm_sales_contract')->where('mr_buyer_b_id', $request->buyer_id)->get();
            // dd($data['sales_contract']);
            $data['sales_contract'] = DB::table('cm_sales_contract_amend as a')
                ->select(DB::raw('max(a.id) as sc_amend_id'), 'a.cm_sales_contract_id as id', 's.lc_contract_no')
                ->leftJoin('cm_sales_contract as s', 'a.cm_sales_contract_id', 's.id')
                ->where('s.mr_buyer_b_id', $request->buyer_id)
                ->where('a.lock_status', 1)
                ->groupBy('cm_sales_contract_id')
                ->orderBy('a.id', 'desc')
                ->get();
            /*$first_order_id = null;
            if(isset($request->booking_id) && $request->booking_id != null){
                $first_order_id = DB::table('mr_booking')->where('mr_booking_id', $request->booking_id)->pluck('order_id')->first();
            }
            
            if(isset($first_order_id) && $first_order_id != null){
                $sales_contract_order = DB::table('mr_order_entry')->where('order_id', $first_order_id)->first();
                // $sales_contract_order = DB::table('cm_sales_contract_order')->whereIn('cm_sales_contract_id', $data['sales_contract']->pluck('id'))->where('mr_order_entry_order_id', $first_order_id)->get();
                $data['contract_id'] = $sales_contract_order->sales_contract_id ?? null;
            }*/
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
