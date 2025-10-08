<?php

namespace App\Services\Merch;

use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\MrPoBomCostingBooking;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\Style;
use App\Notifications\Merch\OrderCostingApprovalNotification;
use App\Notifications\Merch\StyleCostingApprovalNotification;
use App\Packages\QueryExtra\QueryExtra;
use App\Repository\Merch\OrderRepository;
use App\User;
use DB, Validator, Image;
use Illuminate\Support\Facades\Cache;

class OrderService
{
	protected $orderRepository;
    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function orderCostingStore($request)
    {
        $data['type'] = 'success';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $order = OrderEntry::findOrFail($input['order_id']);
            // check item 
            /*if($order->costing_status == 0 && isset($request->fabric_bom)){
                foreach ($request->fabric_bom as $key => $value) {
                    if($value['depends_on'] == '0'){
                        if(!isset($value['color']['text']) || $value['color']['text'] == ''){
                            $data['type'] = 'error';
                            $data['message'] = 'Item Name - '.$value['item_name'].' - Color not found, Color is mandatory unless item dependent on none!';
                            return $data;
                        }
                    }
                    if(!isset($value['article']['text']) || $value['article']['text'] == ''){
                        $data['type'] = 'error';
                        $data['message'] = 'Item Name - '.$value['item_name'].' - Article not found, Article is mandatory for fabric category items!';
                        return $data;
                    }
                }
            }*/
            
            if ($order->costing_status == 0) {

                // Validate Fabric BOM
                if (!empty($request->fabric_bom)) {
                    foreach ($request->fabric_bom as $item) {
                        $itemName = $item['item_name'] ?? 'Unknown';

                        // Check color when 'depends_on' is 0
                        if (($item['depends_on'] ?? null) == '0') {
                            $colorText = $item['color']['text'] ?? null;
                            if (empty($colorText)) {
                                return [
                                    'type' => 'error',
                                    'message' => "Item Name - {$itemName} - Color not found. Color is mandatory unless item is dependent on none!",
                                ];
                            }
                        }

                        // Check article
                        $articleText = $item['article']['text'] ?? null;
                        if (empty($articleText)) {
                            return [
                                'type' => 'error',
                                'message' => "Item Name - {$itemName} - Article is required for fabric category items.",
                            ];
                        }
                    }
                }

                // Validate Trims BOM (Thread)
                if (!empty($request->trims_bom)) {
                    foreach ($request->trims_bom as $item) {
                        if (($item['item_name'] ?? '') !== 'Thread') {
                            continue;
                        }

                        $itemName = $item['item_name'];
                        $measurement = $item['unit_of_measurement']['measurement_name'] ?? null;

                        // UOM required
                        if (empty($measurement)) {
                            return [
                                'type' => 'error',
                                'message' => "Item Name - {$itemName} - Unit of Measurement (UOM) is required.",
                            ];
                        }

                        // Check Cone size
                        if ($measurement === 'Cone' && ((int) ($item['size'] ?? 0)) < 1) {
                            return [
                                'type' => 'error',
                                'message' => "Item Name - {$itemName} - Tex/Count length must be greater than 0 when UOM is 'Cone'.",
                            ];
                        }

                        // Check Meter consumption
                        if ($measurement === 'Meter' && ((int) ($item['unit_consumption'] ?? 0)) < 30) {
                            return [
                                'type' => 'error',
                                'message' => "Item Name - {$itemName} - Consumption must be at least 30 when UOM is 'Meter'.",
                            ];
                        }
                    }
                }
            }

            // check sent shipment schedule
            $checkShipment = $this->checkShipmentSchedule($input['order_id'], $request->to_summary['agent_fob']);
            if($checkShipment['type'] == 'error'){
                return $checkShipment;
            }
            // dd($request->all());
            // costing create or update
            $bomCosting = [];
            if(count($request->fabric_bom) > 0 && count($request->trims_bom) > 0){
                $bomCosting = array_merge($request->fabric_bom, $request->trims_bom);
            }else if(count($request->fabric_bom) > 0){
                $bomCosting = $request->fabric_bom;
            }else if(count($request->trims_bom) > 0){
                $bomCosting = $request->trims_bom;
            }

            $this->orderCostingProcess($bomCosting, $order->order_id, $order->mr_style_stl_id);
            // remove costing
            if(isset($input['remove_bom']) && count($input['remove_bom']) > 0){
                $costingIds = array_column($input['remove_bom'], 'id');
                $this->orderRepository->removeSingleCosting($costingIds, $order->order_id);
            }
            // special operation create or update
            $this->orderSpOperationProcess($request->spOper, $order->order_id);
            // other costing create or update
            $otherCosting = [];
            $otherCosting = array_merge($request->summary, $request->commission);
            $otherCosting['net_fob'] = $request->to_summary['net_fob'];
            $otherCosting['buyer_fob'] = $request->to_summary['buyer_fob'];
            $otherCosting['agent_fob'] = $request->to_summary['agent_fob'];
            $otherCosting['updated_by'] = auth()->user()->id;
            unset($otherCosting['fabric_bom'], $otherCosting['trims_bom']);

            $this->orderRepository->orderOtherCostStore($otherCosting, $order->order_id);
            // type approval process
            $this->orderUpdateProcess($order, $request->type);
            $this->poUpdateProcess($order, $request->type);
            DB::commit();
            $data['message'] = "Order Successfully Created";
            return $data;
        } catch (\Exception $e) {
            DB::rollback();
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }

    public function orderCostingProcess($data, $orderId, $stlId)
    {
        if(count($data) > 0){
            $updateCosting = [];
            $insertCosting = [];
            // get style wise costing
            foreach ($data as $key => $value) {
                $value['order_id'] = $orderId;
                $value['mr_material_category_mcat_id'] = $value['mcat_id'];

                // color
                $value['clr_id'] = '';
                if(isset($value['color']) && $value['color'] != null){
                    if(isset($value['color']['id']) && $value['color']['id'] != ''){
                        $value['clr_id'] = $value['color']['id'];
                    }
                }

                // supplier
                $value['mr_supplier_sup_id'] = '';
                if($value['supplier'] != null){
                    if(isset($value['supplier']['id']) && $value['supplier']['id'] != ''){
                        $value['mr_supplier_sup_id'] = $value['supplier']['id'];
                    }
                }

                // article
                $value['mr_article_id'] = '';
                if($value['article'] != null){
                    if(isset($value['article']['id']) && $value['article']['id'] != ''){
                        $value['mr_article_id'] = $value['article']['id'];
                    }
                }

                // uom
                $value['uom'] = '';
                if($value['unit_of_measurement'] != null){
                    if(isset($value['unit_of_measurement']['measurement_name']) && $value['unit_of_measurement']['measurement_name'] != ''){
                        $value['uom'] = $value['unit_of_measurement']['measurement_name'];
                    }
                }

                $value['sl'] = $key+1;
                $value['precost_req_qty'] = $value['required_qty'];
                $value['precost_value'] = $value['total_value'];
                // $value['precost_value'] = $value['total'];
                unset($value['item_name'], $value['mcat_id'], $value['color'], $value['supplier'], $value['article'], $value['unit_of_measurement'], $value['extra_qty'], $value['unit_consumption'], $value['total'], $value['qty'], $value['total_value'], $value['required_qty']);

                if(isset($value['id']) && $value['id'] != null){
                    // update
                    $value['updated_by'] = auth()->user()->id;
                    DB::table('mr_order_bom_costing_booking')->where('id', $value['id'])->update($value);
                    // $updateCosting[] =
                    // [
                    //     'data' => $value,
                    //     'keyval' => $value['id']
                    // ];

                }else{
                    $value['mr_style_stl_id'] = $stlId;
                    if(!isset($value['stl_bom_id'])){
                        $value['stl_bom_id'] = null;
                    }
                    // insert
                    $value['created_by'] = auth()->user()->id;
                    DB::table('mr_order_bom_costing_booking')->insert($value);
                    // $insertCosting[] =$value;
                }
            }

            // if(count($insertCosting) > 0){

            //     $this->orderRepository->bomNcostStore($insertCosting);
            // }

            // if(count($updateCosting) > 0){
            //     (new QueryExtra)
            //     ->table('mr_order_bom_costing_booking')
            //     ->whereKey('id')
            //     ->bulkup($updateCosting);
            // }

        }
    }

    public function orderSpOperationProcess($data, $orderId)
    {
        if(count($data) > 0){
            $updateOpCost = [];
            $insertOpCost = [];

            foreach ($data as $key => $value) {
                $vmes = $value['opr_name'];
                $uom = '';
                if((float)$value['unit_price'] > 0){
                    $uom = isset($value['uom']) && $value['uom'] != '' ? $value['uom'] : $value[$vmes.'_uom'];
                }
                $sp = [
                    'mr_order_entry_order_id' => $orderId,
                    'mr_operation_opr_id' => $value['opr_id']??$value['mr_operation_opr_id'],
                    'opr_type' => $value['opr_type'],
                    'uom' => $uom,
                    'unit_price' => $value['unit_price']
                ];

                if(isset($value['order_op_id'])){
                    // update
                    $updateOpCost[] =
                    [
                        'data' => $sp,
                        'keyval' => $value['order_op_id']
                    ];
                }else{
                    // insert
                    $insertOpCost[] =$sp;
                }
            }

            if(count($insertOpCost) > 0){
                $this->orderRepository->oprNCostStore($insertOpCost);
            }

            if(count($updateOpCost) > 0){
                (new QueryExtra)
                ->table('mr_order_operation_n_cost')
                ->whereKey('order_op_id')
                ->bulkup($updateOpCost);
            }
        }

    }

    public function orderUpdateProcess($order, $type)
    {
        if($order->bom_status == null || $order->bom_status == 0){
            $order->update(['bom_status' => 1]);
            $this->orderRepository->tnaBomStore($order->order_id);
        }
        if(($type == 'approval' && in_array($order->costing_status, [0,3])) || $type == 're-approval'){
            $this->orderProcessForApproval($order);
            $order->update(['review_by' => auth()->user()->id]);
        }
    }

    public function orderProcessForApproval($order)
    {
        $getProcess = OrderEntry::getCostingProcess();
        if($getProcess != null && count($getProcess->active_process) > 0){
            $order->update(['costing_status' => 2]);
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
            /*$users = User::permission($firstStage->permission)->whereHas('user_team',function($q) use ($order){
                $q->where([['mr_team_id',$order->style->mr_team_id],['team_lead',1]]);
            })->get();*/
            $users = User::permission($firstStage->permission)->get();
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
            $order->update(['costing_status' => 1]);
        }
        $this->orderRepository->tnaCostingStore($order->order_id);

    }

    public function removeStlCosting($orderId)
    {
        $this->orderRepository->deleteStlCosting($orderId);
        $this->orderRepository->deleteStlSpOpr($orderId);
        $this->orderRepository->deleteStlOtherCosting($orderId);
    }
    protected function poUpdateProcess($order, $type)
    {
        $po = DB::table('mr_purchase_order')->where('mr_order_entry_order_id', $order->order_id)->get()->keyBy('po_id');

        $mr_po_bom_costing_booking = DB::table('mr_po_bom_costing_booking')->where('order_id', $order->order_id)->get();
        $po_bom_cost_bk = $mr_po_bom_costing_booking->groupBy('po_id');

        $mr_po_bom_costing_booking_ids = $mr_po_bom_costing_booking->where('booking_status', 0)->pluck('id')->toArray();
        $new_mr_po_bom_costing_booking_ids = [];

        $mr_order_bom_costing_booking = DB::table('mr_order_bom_costing_booking')->where('order_id', $order->order_id)->get();


        $mr_order_operation_n_cost_data = DB::table('mr_order_operation_n_cost')->where('mr_order_entry_order_id', $order->order_id)->get();

        $mr_po_operation_n_cost_ids = DB::table('mr_po_operation_n_cost')->where('mr_order_entry_order_id', $order->order_id)->pluck('id')->toArray();
        $new_mr_po_operation_n_cost_ids = [];

        $mr_order_bom_other_costing = DB::table('mr_order_bom_other_costing')->where('mr_order_entry_order_id', $order->order_id)->first();

        foreach ($po as $po_id => $po_data) {
            $po_bom_costing_data = isset($po_bom_cost_bk[$po_id])?$po_bom_cost_bk[$po_id]->keyBy("ord_bom_id") : null;
            foreach ($mr_order_bom_costing_booking as $ord_bom_costing) {
                $po_bom_costing = $po_bom_costing_data[$ord_bom_costing->id] ?? null;
                if (isset($po_bom_costing->booking_status) && $po_bom_costing->booking_status != 0) {
                    continue;
                }
                $po_bom_costing_id = $po_bom_costing->id ?? null;
                $MrPoBomCostingBooking = MrPoBomCostingBooking::updateOrCreate(
                    ['id' => $po_bom_costing_id, "po_id" => $po_data->po_id ?? null, "ord_bom_id" => $ord_bom_costing->id ?? null],
                    [
                        "mr_style_stl_id" => $ord_bom_costing->mr_style_stl_id ?? null,
                        "mr_material_category_mcat_id" => $ord_bom_costing->mr_material_category_mcat_id ?? null,
                        "mr_cat_item_id" => $ord_bom_costing->mr_cat_item_id ?? null,
                        "item_description" => $ord_bom_costing->item_description ?? null,
                        "clr_id" => $ord_bom_costing->clr_id ?? null,
                        "size" => $ord_bom_costing->size ?? null,
                        "mr_supplier_sup_id" => $ord_bom_costing->mr_supplier_sup_id ?? null,
                        "mr_article_id" => $ord_bom_costing->mr_article_id ?? null,
                        "mr_composition_id" => $ord_bom_costing->mr_composition_id ?? null,
                        "mr_construction_id" => $ord_bom_costing->mr_construction_id ?? null,
                        "uom" => $ord_bom_costing->uom ?? null,
                        "consumption" => $ord_bom_costing->consumption ?? null,
                        "extra_percent" => $ord_bom_costing->extra_percent ?? null,
                        "bom_term" => $ord_bom_costing->bom_term ?? null,
                        "precost_fob" => $ord_bom_costing->precost_fob ?? null,
                        "precost_lc" => $ord_bom_costing->precost_lc ?? null,
                        "precost_freight" => $ord_bom_costing->precost_freight ?? null,
                        "precost_req_qty" => $ord_bom_costing->precost_req_qty ?? null,
                        "precost_unit_price" => $ord_bom_costing->precost_unit_price ?? null,
                        "precost_value" => $ord_bom_costing->precost_value ?? null,
                        "order_id" => $ord_bom_costing->order_id ?? null,
                        "booking_qty" => $ord_bom_costing->booking_qty ?? null,
                        "delivery_date" => $ord_bom_costing->delivery_date ?? null,
                        "depends_on" => $ord_bom_costing->depends_on ?? null,
                        "po_no" => $ord_bom_costing->po_no ?? null,
                        "sl" => $ord_bom_costing->sl ?? null,
                        "updated_by" => auth()->user()->id ?? null,
                        "gmt_qty" => $ord_bom_costing->garments_qty ?? null,
                        "thread_brand" => $ord_bom_costing->thread_brand ?? null,
                        "garments_qty" => $ord_bom_costing->garments_qty ?? null,
                        "pertotal" => $ord_bom_costing->pertotal ?? null,
                        "garment_size" => $ord_bom_costing->garment_size ?? null,
                        "tex_count" => $ord_bom_costing->tex_count ?? null,
                        "booking_status" => 0,
                        "greige_booking_status" => 0,
                        "booking_ref_id" =>  null,
                    ]
                );
                $new_mr_po_bom_costing_booking_ids[] = $MrPoBomCostingBooking->id;
            }



            if ($mr_order_operation_n_cost_data != null) {
                foreach ($mr_order_operation_n_cost_data as $mr_order_operation_n_cost) {
                    $MrPoOperationNCost = MrPoOperationNCost::updateOrCreate(
                        ['mr_order_entry_order_id' => $order->order_id, 'mr_operation_opr_id' => $mr_order_operation_n_cost->mr_operation_opr_id ?? null, 'po_id' => $po_id ?? null],
                        [
                            'mr_style_stl_id' => $mr_order_operation_n_cost->mr_style_stl_id ?? null,
                            'opr_type' => $mr_order_operation_n_cost->opr_type ?? null,
                            'uom' => $mr_order_operation_n_cost->uom ?? null,
                            'unit_price' => $mr_order_operation_n_cost->unit_price ?? null,
                            'updated_by' => auth()->user()->id ?? null,
                        ]
                    );
                    $new_mr_po_operation_n_cost_ids[] = $MrPoOperationNCost->id;
                }
            }


            DB::table('mr_po_bom_other_costing')
            ->updateOrInsert(
                ['mr_order_entry_order_id' => $order->order_id, 'po_id' => $po_id ?? null,],
                [
                    'mr_style_stl_id' => $mr_order_bom_other_costing->mr_style_stl_id ?? null,
                    'testing_cost' => $mr_order_bom_other_costing->testing_cost ?? null,
                    'cm' => $mr_order_bom_other_costing->cm ?? null,
                    'commercial_cost' => $mr_order_bom_other_costing->commercial_cost ?? null,
                    'net_fob' => $mr_order_bom_other_costing->net_fob ?? null,
                    'buyer_comission_percent' => $mr_order_bom_other_costing->buyer_comission_percent ?? null,
                    'buyer_fob' => $mr_order_bom_other_costing->buyer_fob ?? null,
                    'agent_comission_percent' => $mr_order_bom_other_costing->agent_comission_percent ?? null,
                    'agent_fob' => $mr_order_bom_other_costing->agent_fob ?? null,

                    'updated_by' => auth()->user()->id ?? null,
                    'tc_cost' => $mr_order_bom_other_costing->tc_cost ?? null,
                    'inspection_cost' => $mr_order_bom_other_costing->inspection_cost ?? null,
                    'freight_cost' => $mr_order_bom_other_costing->freight_cost ?? null,
                    'courier_cost' => $mr_order_bom_other_costing->courier_cost ?? null,
                    'certificate_cost' => $mr_order_bom_other_costing->certificate_cost ?? null,
                    'common_ho_cost' => $mr_order_bom_other_costing->common_ho_cost ?? null,
                ]
            );
            /*DB::table('mr_purchase_order')->where('po_id', $po_id)->update([
                'country_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
            ]);*/


            if (isset($order->mr_buyer_b_id) && in_array((int)$order->mr_buyer_b_id, [49, 56, 156])) {
                // Update selling_fob only for specific buyers where sent_commercial is not 1
                DB::table('mr_purchase_order')
                    ->where('mr_order_entry_order_id', $order->order_id)
                    ->where('sent_commercial', '!=', 1)
                    ->update([
                        'selling_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
                    ]);
            }

            // Update country_fob for all cases
            DB::table('mr_purchase_order')
                ->where('mr_order_entry_order_id', $order->order_id)
                ->update([
                    'country_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
                ]);
        }
        $removed_mr_po_bom_costing_booking_ids = array_diff($mr_po_bom_costing_booking_ids, $new_mr_po_bom_costing_booking_ids);
        DB::table('mr_po_bom_costing_booking')->whereIn('id', $removed_mr_po_bom_costing_booking_ids)->delete();

        $removed_mr_po_operation_n_cost_ids = array_diff($mr_po_operation_n_cost_ids, $new_mr_po_operation_n_cost_ids);
        DB::table('mr_po_operation_n_cost')->whereIn('id', $removed_mr_po_operation_n_cost_ids)->delete();
    }
    // protected function poUpdateProcess($order, $type)
    // {
    //     $po = DB::table('mr_purchase_order')->where('mr_order_entry_order_id', $order->order_id)->get()->last();

    //     if ($po) {
    //         $mr_po_bom_costing_booking = DB::table('mr_po_bom_costing_booking')->where('order_id', $order->order_id)->get();
    //         $mr_po_bom_costing_booking_ids = $mr_po_bom_costing_booking->where('booking_status', 0)->pluck('id')->toArray();
    //         $new_mr_po_bom_costing_booking_ids = [];

    //         $mr_order_bom_costing_booking = DB::table('mr_order_bom_costing_booking')->where('order_id', $order->order_id)->get();
    //         foreach ($mr_order_bom_costing_booking as $ord_bom_costing) {
    //             $po_bom_costing = $mr_po_bom_costing_booking->where('ord_bom_id', $ord_bom_costing->id)->first();
    //             if (isset($po_bom_costing->booking_status) && $po_bom_costing->booking_status != 0) {
    //                 if(isset($po_bom_costing->id)){
    //                     $new_mr_po_bom_costing_booking_ids[] = $po_bom_costing->id ?? null;
    //                 }
    //                 continue;
    //             }
    //             $po_bom_costing_id = $po_bom_costing->id ?? null;
    //             $MrPoBomCostingBooking = MrPoBomCostingBooking::updateOrCreate(
    //                 ['id' => $po_bom_costing_id],
    //                 [
    //                     "mr_style_stl_id" => $ord_bom_costing->mr_style_stl_id ?? null,
    //                     "mr_material_category_mcat_id" => $ord_bom_costing->mr_material_category_mcat_id ?? null,
    //                     "mr_cat_item_id" => $ord_bom_costing->mr_cat_item_id ?? null,
    //                     "item_description" => $ord_bom_costing->item_description ?? null,
    //                     "clr_id" => $ord_bom_costing->clr_id ?? null,
    //                     "size" => $ord_bom_costing->size ?? null,
    //                     "mr_supplier_sup_id" => $ord_bom_costing->mr_supplier_sup_id ?? null,
    //                     "mr_article_id" => $ord_bom_costing->mr_article_id ?? null,
    //                     "mr_composition_id" => $ord_bom_costing->mr_composition_id ?? null,
    //                     "mr_construction_id" => $ord_bom_costing->mr_construction_id ?? null,
    //                     "uom" => $ord_bom_costing->uom ?? null,
    //                     "consumption" => $ord_bom_costing->consumption ?? null,
    //                     "extra_percent" => $ord_bom_costing->extra_percent ?? null,
    //                     "bom_term" => $ord_bom_costing->bom_term ?? null,
    //                     "precost_fob" => $ord_bom_costing->precost_fob ?? null,
    //                     "precost_lc" => $ord_bom_costing->precost_lc ?? null,
    //                     "precost_freight" => $ord_bom_costing->precost_freight ?? null,
    //                     "precost_req_qty" => $ord_bom_costing->precost_req_qty ?? null,
    //                     "precost_unit_price" => $ord_bom_costing->precost_unit_price ?? null,
    //                     "precost_value" => $ord_bom_costing->precost_value ?? null,
    //                     "order_id" => $ord_bom_costing->order_id ?? null,
    //                     "booking_qty" => $ord_bom_costing->booking_qty ?? null,
    //                     "delivery_date" => $ord_bom_costing->delivery_date ?? null,
    //                     "depends_on" => $ord_bom_costing->depends_on ?? null,
    //                     "po_no" => $ord_bom_costing->po_no ?? null,
    //                     "po_id" => $po->po_id ?? null,
    //                     "sl" => $ord_bom_costing->sl ?? null,
    //                     "ord_bom_id" => $ord_bom_costing->id ?? null,
    //                     "updated_by" => auth()->user()->id ?? null,
    //                     "gmt_qty" => $ord_bom_costing->garments_qty ?? null,
    //                     "thread_brand" => $ord_bom_costing->thread_brand ?? null,
    //                     "garments_qty" => $ord_bom_costing->garments_qty ?? null,
    //                     "pertotal" => $ord_bom_costing->pertotal ?? null,
    //                     "garment_size" => $ord_bom_costing->garment_size ?? null,
    //                     "tex_count" => $ord_bom_costing->tex_count ?? null,
    //                     "booking_status" => 0,
    //                     "greige_booking_status" => 0,
    //                     "booking_ref_id" =>  null,
    //                 ]
    //             );
    //             $new_mr_po_bom_costing_booking_ids[] = $MrPoBomCostingBooking->id;
    //         }

    //         $removed_mr_po_bom_costing_booking_ids = array_diff($mr_po_bom_costing_booking_ids, $new_mr_po_bom_costing_booking_ids);
    //         DB::table('mr_po_bom_costing_booking')->whereIn('id', $removed_mr_po_bom_costing_booking_ids)->delete();

    //         $mr_order_operation_n_cost = DB::table('mr_order_operation_n_cost')->where('mr_order_entry_order_id', $order->order_id)->first();
    //         if($mr_order_operation_n_cost != null){
    //             DB::table('mr_po_operation_n_cost')
    //             ->updateOrInsert(
    //                 ['mr_order_entry_order_id' => $order->order_id,],
    //                 [
    //                     'mr_style_stl_id' => $mr_order_operation_n_cost->mr_style_stl_id ?? null,
    //                     'mr_operation_opr_id' => $mr_order_operation_n_cost->mr_operation_opr_id ?? null,
    //                     'opr_type' => $mr_order_operation_n_cost->opr_type ?? null,
    //                     'uom' => $mr_order_operation_n_cost->uom ?? null,
    //                     'unit_price' => $mr_order_operation_n_cost->unit_price ?? null,
    //                     'po_id' => $po->po_id ?? null,
    //                     'updated_by' => auth()->user()->id ?? null,
    //                 ]
    //             );
    //         }

    //         $mr_order_bom_other_costing = DB::table('mr_order_bom_other_costing')->where('mr_order_entry_order_id', $order->order_id)->first();
    //         DB::table('mr_po_bom_other_costing')
    //         ->updateOrInsert(
    //             ['mr_order_entry_order_id' => $order->order_id,],
    //             [
    //                 'mr_style_stl_id' => $mr_order_bom_other_costing->mr_style_stl_id ?? null,
    //                 'testing_cost' => $mr_order_bom_other_costing->testing_cost ?? null,
    //                 'cm' => $mr_order_bom_other_costing->cm ?? null,
    //                 'commercial_cost' => $mr_order_bom_other_costing->commercial_cost ?? null,
    //                 'net_fob' => $mr_order_bom_other_costing->net_fob ?? null,
    //                 'buyer_comission_percent' => $mr_order_bom_other_costing->buyer_comission_percent ?? null,
    //                 'buyer_fob' => $mr_order_bom_other_costing->buyer_fob ?? null,
    //                 'agent_comission_percent' => $mr_order_bom_other_costing->agent_comission_percent ?? null,
    //                 'agent_fob' => $mr_order_bom_other_costing->agent_fob ?? null,
    //                 'po_id' => $po->po_id ?? null,
    //                 'updated_by' => auth()->user()->id ?? null,
    //                 'tc_cost' => $mr_order_bom_other_costing->tc_cost ?? null,
    //                 'inspection_cost' => $mr_order_bom_other_costing->inspection_cost ?? null,
    //                 'freight_cost' => $mr_order_bom_other_costing->freight_cost ?? null,
    //                 'courier_cost' => $mr_order_bom_other_costing->courier_cost ?? null,
    //                 'certificate_cost' => $mr_order_bom_other_costing->certificate_cost ?? null,
    //                 'common_ho_cost' => $mr_order_bom_other_costing->common_ho_cost ?? null,
    //             ]
    //         );

    //         DB::table('mr_purchase_order')->where('mr_order_entry_order_id', $order->order_id)->update([
    //             'country_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
    //         ]);

            
    //         /*if(isset($order->mr_buyer_b_id) && (int)$order->mr_buyer_b_id != 68){
    //             DB::table('mr_purchase_order')->where('mr_order_entry_order_id', $order->order_id)->update([
    //                 'country_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
    //                 'selling_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
    //             ]);
    //         }else{
    //             DB::table('mr_purchase_order')->where('mr_order_entry_order_id', $order->order_id)->update([
    //                 'country_fob' => $mr_order_bom_other_costing->agent_fob ?? 0,
    //             ]);
    //         }*/
            
    //     }
    // }

    public function bomGenerate($ordId)
    {
        $data['order'] = OrderEntry::getOrderIdWiseOrderInfo($ordId, ['order_id', 'order_code', 'unit_id', 'mr_buyer_b_id', 'mr_style_stl_id', 'order_qty', 'order_delivery_date']);
        $data['style'] = Style::getStyleIdWiseStyleInfo($data['order']->mr_style_stl_id, ['stl_no', 'stl_img_link']);
        $data['bom_info'] = $this->ordItemWiseInfo($ordId);
        return $data;
    }

    public function ordItemWiseInfo($id)
    {
        $getSupplier = supplier_by_id();
        $getArticle = article_by_id();
        $getUom = uom_by_id();
        $getColor = material_color_by_id();
        $items = item_by_id();
        $getOrderCosting = OrderBomCostingBooking::getOrderIdWiseOrderBOM($id);
        $getPiInfo = $this->getPiInfo($id);
        $getBookInfo = $this->getBookingInfo($id);
        // dd($getBookInfo);
        $getConsignInfo = $this->getConsignmentInfo($id);
        /*$getTracking = collect($getBookInfo['getBooking'])->map(function($p)use($items, $getBookInfo, $getPiInfo){
            $q = $p;
            $q->item_name = $items[$q->mr_cat_item_id]->item_name??'';
            if($q->item_name == 'Zipper' || $q->item_name == 'Hidden Zipper' || $q->item_name == 'Drawcord'){
                $q->size_details = $getBookInfo['getBookZipper'][$q->id]??[];
            }else{
                $q->size_details = $getBookInfo['getBookDetails'][$q->id]??[];
            }
            if($q->item_name == 'Shell'){
                $q->details = collect($q->details)->map(function($b)use($getPiInfo){
                    dd($b, $getPiInfo);
                });
            }
            // dd($q);
            return $q;
        });
        dd($getTracking);*/
        $getOrderCosting = collect($getOrderCosting)->map(function ($q) use ($items,$getSupplier,$getUom,$getArticle,$getColor, $getBookInfo, $getPiInfo, $getConsignInfo) {
            $supplier = [];
            if ($q->mr_supplier_sup_id != null) {
                $supplier = (object) [];
                $supplier->id = $q->mr_supplier_sup_id;
                $supplier->text = $getSupplier[$q->mr_supplier_sup_id]->sup_name ?? "";
            }
            $article = [];
            if ($q->mr_article_id != null) {
                $article = (object) [];
                $article->id = $q->mr_article_id;
                $article->text = $getArticle[$q->mr_article_id]->art_name ?? "";
            }
            $unitOfMeasuremant = [];
            if ($q->uom != null) {
                $unitOfMeasuremant = (object) [];
                $unitOfMeasuremant->id = collect($getUom)
                    ->where("measurement_name", $q->uom)
                    ->pluck("id")
                    ->first();
                $unitOfMeasuremant->measurement_name = $q->uom;
            }
            $color = [];
            if ($q->clr_id != null) {
                $color = (object) [];
                $color->id = $q->clr_id;
                $color->text = $getColor[$q->clr_id]->clr_name ?? "";
            }
            $q->item_name = $items[$q->mr_cat_item_id]->item_name ?? "";
            $q->supplier = $supplier;
            $q->article = $article;
            $q->color = $color;
            $q->unit_of_measurement = $unitOfMeasuremant;
            $extraQty = ($q->consumption * $q->extra_percent) / 100;
            $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
            $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
            $q->required_qty = number_format((float)$q->unit_consumption * ($q->garments_qty ? $q->garments_qty : 0), 4, '.', '');
            $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
            $q->total_value = number_format((float)$q->precost_unit_price * $q->required_qty, 4, '.', '');
            if($q->item_name == 'Zipper' || $q->item_name == 'Hidden Zipper' || $q->item_name == 'Drawcord'){
                $q->size_details = $getBookInfo['getBookZipper'][$q->id]??[];
            }else{
                $q->size_details = $getBookInfo['getBookDetails'][$q->id]??[];
            }
            if($q->item_name == 'Shell'){
                $q->details = collect($q->details)->map(function($b)use($getPiInfo){
                    dd($b, $getPiInfo);
                });
            }
            $tracking = [];
            $q->tracking = $getBookInfo;
            if($q->item_name == 'Zipper' || $q->item_name == 'Hidden Zipper' || $q->item_name == 'Drawcord'){
                $q->book_info = $q;
            }
            return $q;
        });

        $data["fabrics"] = collect($getOrderCosting)
            ->where("mcat_id", 1)
            ->values();
        $data["trims"] = collect($getOrderCosting)
            ->whereNotIn("mcat_id", [1])
            ->values();
        return $data;
    }

    public function getBookingInfo($id)
    {
        $data["getBooking"] = DB::table("mr_booking as b")
            ->select('b.id', "b.mr_order_bom_costing_booking_id as bom_id","b.mr_cat_item_id","b.order_id","b.booking_qty", 'b.mr_booking_id')
            ->where("b.order_id", $id)
            ->orderBy("b.id", "desc")
            ->get()
            ->keyBy("bom_id");

        $bookDetailsId = collect($data["getBooking"])->pluck('id');

        $data["getBookDetails"] = DB::table("mr_booking_details as b")
            ->select("b.booking_id","b.garment_qty","b.po_id","b.crl_id as clr_id","b.size_id","b.shade_id","b.tex_id","b.unit_consumption", 'b.qty', 'b.country_id', 'b.carton_type_id')
            ->whereIn("b.booking_id", $bookDetailsId)
            ->get()
            ->groupBy('booking_id', true);

        $data["getBookZipper"] = DB::table("mr_booking_size_details as b")
            ->select("b.booking_id","b.qty as garment_qty","b.po_id","b.clr_id", 'b.tape_id', 'b.size_name',"b.size_length","b.unit_consumption", 'b.booking_qty', 'b.booking_value')
            ->whereIn("b.booking_id", $bookDetailsId)
            ->get()
            ->groupBy('booking_id', true);
        return $data;
    }

    public function getPiInfo($id)
    {
        $data["getPi"] = DB::table("cm_pi_details as b")
            ->select('b.id', "b.mr_order_bom_costing_booking_id as bom_id","b.mr_cat_item_id","b.order_id","b.mr_cat_item_id","b.pi_qty","b.booking_id","b.pi_id")
            ->where("b.order_id", $id)
            ->orderBy("b.id", "desc")
            ->get()
            ->keyBy("bom_id");

        $piDetailsId = collect($data["getPi"])->pluck('id');

        $data["getPiDetails"] = DB::table("cm_pi_size_details as b")
            ->select("b.cm_pi_details_id","b.garment_qty","b.po_id","b.clr_id","b.size_id","b.shade_id","b.tex_id","b.pi_unit_consumption", 'b.pi_price', 'b.pi_qty', 'b.pi_value', 'b.country_id', 'b.carton_type_id')
            ->whereIn("b.cm_pi_details_id", $piDetailsId)
            ->get();

        $data["getPiZipper"] = DB::table("cm_pi_zipper_details as b")
            ->select("b.cm_pi_details_id","b.qty as garment_qty","b.po_id","b.clr_id", 'b.tape_id', 'b.size_name',"b.size_length","b.pi_unit_consumption", 'b.pi_price', 'b.pi_qty', 'b.pi_value')
            ->whereIn("b.cm_pi_details_id", $piDetailsId)
            ->get();
        return $data;
    }

    public function getConsignmentInfo($id)
    {
        $data["getConsignment"] = DB::table("mbmcomm.import_child_item_details as b")
            ->select('b.id', "b.cm_pi_details_id as pi_details_id","b.mr_cat_item_id","b.order_id","b.pi_qty","b.cm_pi_master_id as pi_id")
            ->where("b.order_id", $id)
            ->orderBy("b.id", "desc")
            ->get()
            ->keyBy("pi_details_id");

        $data["getConsiDetails"] = DB::table("mbmcomm.import_child_pi as b")
            ->select("b.import_child_item_details_id as item_details_id","b.garment_qty","b.clr_id","b.mr_product_size_id as size_id","b.shade_id","b.tex_id", 'b.pi_qty', 'b.pi_value', 'b.country_id')
            ->where("b.order_id", $id)
            ->get()
            ->keyBy("item_details_id");

        return $data;
    }

    public function getStoreReceiveInfo($id)
    {
        $data["getPi"] = DB::table("mbmcomm.import_child_item_details as b")
            ->select('b.id', "b.cm_pi_details_id as pi_details_id","b.mr_cat_item_id","b.order_id","b.pi_qty","b.cm_pi_master_id as pi_id")
            ->where("b.order_id", $id)
            ->orderBy("b.id", "desc")
            ->get()
            ->keyBy("pi_details_id");

        $data["getPiDetails"] = DB::table("mbmcomm.import_child_pi as b")
            ->select("b.import_child_item_details_id as item_details_id","b.garment_qty","b.clr_id","b.mr_product_size_id as size_id","b.shade_id","b.tex_id", 'b.pi_qty', 'b.pi_value', 'b.country_id')
            ->where("b.order_id", $id)
            ->get()
            ->keyBy("cm_pi_details_id");

        return $data;
    }

    public function checkShipmentSchedule($ordId, $totalFob)
    {
        if(auth()->user()->hasRole('Super Admin')){
            $data['type'] = 'success';
            return $data;
        }
        $data['type'] = 'error';
        try {
            $getPurchase = DB::table('mr_purchase_order')
                ->where('mr_order_entry_order_id', $ordId)
                ->where('sent_commercial', 1)
                ->exists();
            if($getPurchase){
                $getOther = DB::table('mr_order_bom_other_costing')
                    ->select('agent_fob')
                    ->where('mr_order_entry_order_id', $ordId)
                    ->first();
                if(number_format((float)$totalFob, 2) != number_format((float)$getOther->agent_fob, 2)){
                    $data['message'] = "The total FOB cannot be revised, as the shipment schedule has already been sent!";
                    return $data;
                }
            }
            
            $data['type'] = 'success';
            return $data;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
