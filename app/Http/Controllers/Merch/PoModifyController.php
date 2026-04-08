<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Merch\PurchaseOrder;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\PoSizeQty;
use App\Services\Merch\PoService;
use App\Models\Merch\OrderBomOtherCosting;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\PoBOM;
use App\Models\Merch\OrderOperationNCost;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\MrPoBomOtherCosting;
use App\Notifications\Merch\NotifyWithEmail;
use App\Repository\Merch\PoRepository;
use Spatie\PdfToText\Pdf;
use App\User;
use DB, Validator;

class PoModifyController extends Controller
{
    protected $poService;
    protected $poRepository;

    public function __construct(PoService $poService, PoRepository $poRepository)
    {
        ini_set("zlib.output_compression", 1);
        $this->poService = $poService;
        $this->poRepository = $poRepository;
    }

    public function edit($id)
    {
        try {
            $po = PurchaseOrder::with('files')->findOrFail($id);
            $data['getPorts'] = DB::table("cm_port")
                ->select("port_name", "id")
                ->where("cnt_id", $po->po_delivery_country)
                ->get();
            $data['getCountry'] = collect(country_by_id())->map(function($q){
                return collect($q)->only(['cnt_id', 'cnt_name']);
            })->values();
            $data['clr_list'] = collect(material_color_by_id())->map(function($q){
                return collect($q)->only(['clr_id', 'clr_name']);
            })->values();
            
            $order = OrderEntry::orderInfoWithStyle($po->mr_order_entry_order_id);
            
            if ($order == null || $order->style == null) {
                toastr()->error("Order Not Found!");
                return back();
            }
            $data['order'] = $order;
            $data['po'] = $po;
            $poSizeQty = PoSizeQty::getPoSizeQtyPoIdWise($id, ['id', 'mr_product_size_id', 'qty']);
            
            $data['getSize'] = collect(size_by_id())->map(function($q){
                return collect($q)->only(['id', 'mr_product_pallete_name']);
            })->values();
            
            $data['poSizeQty'] = $poSizeQty;
            $data['totalPoQty'] = collect($poSizeQty)->sum("qty");
            // file upload flag
            $data['upload_flag'] = 0;
            $existBuyer = [68,197];
            if(in_array($order->mr_buyer_b_id, $existBuyer)){
                $data['upload_flag'] = 1;
            }
            $po_plan = 0;
            if($po->ref_po_no != ''){
                $po_plan = 2;
            }
            $poCutting = DB::table('mbm_production.cut_plan_po_size as cpps')
                ->select('cpps.po_id', 'cpps.cpm_id', 'cpms.st_marker_no')
                ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'cpps.cpm_id', 'cpms.cpm_id')
                ->where('cpps.po_id', $id)
                ->exists();
            if($poCutting){
                $po_plan = 1;
            }else{
                $poProduction = DB::table('daily_productions')
                ->where('po_id', $id)
                ->exists();
                if($poProduction){
                    $po_plan = 3;
                }
            }
            $data['po_plan'] = $po_plan;

            return view("merch.po.modify", compact('data'));
        } catch (\Exception $e) {
            $bug = $e->getMessage();
            toastr()->error($bug);
            return back();
        }
    }

    public function modifyManualUpdate(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            $modifyPO = json_decode($request->modify_po);
            $modifyPO->po_no = trim($modifyPO->po_no);
            // dd($modifyPO);
            $getPo = PurchaseOrder::findOrFail($modifyPO->po_id);
            /*if ($getPo->cutting_status == 1) {
                $data['message'] = 'PO ('.$getPo->po_no.') Already Cutting Plan, If you any update contract Cutting Department!';
                return $data;
            }*/
            if ($getPo->sent_commercial == 1) {
                $data['message'] = 'PO ('.$getPo->po_no.') Already sent to commercial, if you change anything please PO back to the commercial side!';
                return $data;
            }

            // Validate PO data
            $checkValidator = $this->poValidation($modifyPO);
            if ($checkValidator['type'] == 'error') {
                return $checkValidator;
            }

            // Check if attached file is missing
            if (($getPo->po_no != $modifyPO->po_no) || ($getPo->po_qty != $modifyPO->po_qty) || ($getPo->selling_fob != $modifyPO->selling_fob)) {
                // if ($request->modify_po_file == null || $request->modify_po_file == 'undefined') {
                //     $data['message'] = 'PO ('.$modifyPO->po_no.') Attached file missing!';
                //     return $data;
                // }
            }
            $splitInfo = [];
            $remainingPo = null;
            // Check split PO
            if(isset($request->remaining_po)){
                $remainingPo = json_decode($request->remaining_po);
            }
            if (($request->po_plan > 0 || isset($remainingPo->po_no)) && $getPo->po_qty > $modifyPO->po_qty) {
                // $remainingPo = json_decode($request->remaining_po);
                $remainingPo->po_no = trim($remainingPo->po_no);
                $checkValidator = $this->poValidation($remainingPo);
                if ($checkValidator['type'] == 'error') {
                    return $checkValidator;
                }

                // Validate total PO qty
                if ($this->isTotalQtyMismatch($getPo, $modifyPO, $remainingPo)) {
                    $data['message'] = 'PO ('.$getPo->po_no.') - Split PO Qty and Previous PO Qty mismatch!';
                    return $data;
                }

                // Check if remaining PO file is missing
                if ($request->remaining_po_file == null || $request->remaining_po_file == 'undefined') {
                    $data['message'] = 'PO ('.$remainingPo->po_no.') Attached file missing!';
                    return $data;
                }
                $splitInfo['po_no'] = $remainingPo->po_no;
            }

            // update po
            $modifyPO->po_no = trim($modifyPO->po_no);
            $updatePoInfo = collect($modifyPO)->only(['po_no', 'ref_po_no', 'po_qty', 'ref_po_qty', 'po_ex_fty', 'po_delivery_country', 'remarks', 'port_id', 'clr_id', 'country_address', 'others', 'season_code', 'selling_fob', 'vendor_code', 'ship_mode', 'inco_term', 'rfid_requirement', 'po_type', 'buyer_contract', 'po_status'])
                ->merge([
                    'order_id' => $modifyPO->mr_order_entry_order_id,
                    'po_plan' => $request->po_plan,
                    'size_group' => json_decode($request->size_group),
                ])
                ->all();
            // dd($getPo, $updatePoInfo);
            $splitPo = $this->updateSplitPo($getPo, $updatePoInfo, 'modify_po_file', $request, $splitInfo);
            if($splitPo['type'] == 'error'){
                DB::rollback();
                return $splitPo;
            }
            
            // insert new PO
            if(isset($splitInfo['po_no'])){
                $remainingPo = collect($remainingPo)->merge([
                    'order_id' => $modifyPO->mr_order_entry_order_id,
                    'size_group' => json_decode($request->remaining_size_group),
                ])
                ->all();
                $newPo = $this->splitNewPo($remainingPo, 'remaining_po_file', $request, $getPo);
                if($newPo['type'] == 'error'){
                    DB::rollback();
                    return $newPo;
                }
            }
            // oracle update
            if(config('app.env') != 'local'){
                $this->poService->poOrcStoreUpdate($getPo->po_id);
                $this->poService->poOrcStore($updatePoInfo['po_no']);
                if($getPo->po_no != $updatePoInfo['po_no'] || $getPo->po_ex_fty != $updatePoInfo['po_ex_fty']){
                    $this->poService->poOrcStore($getPo->po_no, $getPo->order->order_code);
                }

                if(isset($splitInfo['po_no'])){
                    $this->poService->poOrcStoreUpdate($newPo['po_id']);
                    $this->poService->poOrcStore($remainingPo['po_no']);
                }

            }
            // get mail
            if(count($splitPo['mail']) > 0){
                $users = User::whereIn('email',['ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'abu.sayid@aql-bd.com', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'mamun.mia@cuttingedgebd.com', 'cutting.section@aql-bd.com', 'samiul.alim@mbmdhaka.com', 'cutting.section@cuttingedgebd.com', 'cutting@mbmdhaka.com'])->get();
                    
                foreach ($users as $user) {
                    $user->notify(
                        (new NotifyWithEmail($splitPo['mail']))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully PO Update';
            $data['url'] = url("merch/po-order?order_id=$modifyPO->mr_order_entry_order_id");
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function isTotalQtyMismatch($getPo, $modifyPO, $remainingPo)
    {
        $totalQty = $modifyPO->po_qty + $remainingPo->po_qty;
        return $totalQty != $getPo->po_qty;
    }

    public function poValidation($po)
    {
        $data['type'] = 'error';
        try {
            if(!is_array($po)){
                $po = (array)$po;
            }
            $validator = Validator::make($po, [
                'po_no' => 'required',
                'po_qty' => 'required|numeric|gt:0',
                'po_ex_fty' => 'required',
                'po_delivery_country' => 'required',
                'clr_id' => 'required',
                'selling_fob' => 'required',
                'po_type' => 'required',
                'season_code' => 'required',
                'ship_mode' => 'required',
                'inco_term' => 'required',
                'vendor_code' => 'required',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $data['message'] = $message;
                }
            }else{
                $data['type'] = 'success';
            }
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function updateSplitPo($getPo, $input, $fileName, $request, $splitInfo=null)
    {
        $data['type'] = 'error';
        try {
            // PO create
            $checkPo = PurchaseOrder::getPoInfoConditionWise($input);
            
            if ($checkPo != null) {
                if ($checkPo->po_id != $getPo->po_id) {
                    $data["message"] = "PO Already Exists";
                    return $data;
                }
            }

            $getSize = collect(size_by_id())->pluck('mr_product_pallete_name', 'id');
            // size qty check 
            $poSizeNameWiseQty = DB::table('mr_po_size_qty as psq')
                ->select('psq.id', 'psq.mr_product_size_id', 'ps.mr_product_pallete_name', 'psq.qty')
                ->leftJoin('mr_product_size as ps', 'psq.mr_product_size_id', '=', 'ps.id')
                ->where('psq.po_id', $getPo->po_id)
                ->get()
                ->keyBy('mr_product_pallete_name');
            
            $sizeQtyChangeFlag = 0;

            foreach ($input["size_group"] as $size_value) {
                if (is_array($size_value)) {
                    $size_value = (object) $size_value;
                }
                $exSizeName = $getSize[$size_value->mr_product_size_id]??null;

                if($exSizeName == null) {
                    $sizeQtyChangeFlag = 1;
                    break;
                }
                $existingSize = $poSizeNameWiseQty[$exSizeName]??null;
                if($existingSize == null || $size_value->qty == 0) {
                    continue;
                }

                if ($existingSize == null) {
                    $sizeQtyChangeFlag = 1;
                    break;
                } elseif ($existingSize->qty != $size_value->qty) {
                    $sizeQtyChangeFlag = 1;
                    break;
                }
            }
            
            if($getPo->po_qty != $input['po_qty']) {
                $sizeQtyChangeFlag = 1;
            }
            if($getPo->po_no != $input['po_no']) {
                $sizeQtyChangeFlag = 1;
            }
            
            if ($sizeQtyChangeFlag == 1 && $getPo->cutting_status == 1) {
                $data['message'] = 'PO ('.$getPo->po_no.') Already Cutting Plan and this file PO size/qty change, If you any update contract Cutting Department!';
                return $data;
            }

            $mail = [];
            $logActivity = 0;
            if($getPo->po_no != $input['po_no'] || $getPo->po_qty != $input['po_qty'] || $getPo->po_ex_fty != $input['po_ex_fty']){
                $logActivity = 1;
                // check mail eligible or not
                if(isset($input['po_plan']) && $input['po_plan'] != 0){
                    $logActivity = 2;
                    $orderInfo = DB::table('mr_order_entry as o')->select('o.order_code', 'o.mr_buyer_b_id', 'b.b_name', 'o.pcd', 's.stl_no')->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')->where('order_id', $input['order_id'])->first();
                    $poPcdSet = date('Y-m-d', strtotime('+21 days', strtotime($orderInfo->pcd)));
                    if($input['po_ex_fty'] != null && $poPcdSet > $input['po_ex_fty']){
                        $data['message'] = "PO No - ".$input['po_no'].", PO Ex-factory date(".$input['po_ex_fty'].") PCD date (".$orderInfo->pcd.") must be at least 21 days(".$poPcdSet.")";
                        return $data; 
                    }

                    if($getPo->po_qty != $input['po_qty']){
                        $mailHead = 'PO Qty';
                    }else if($getPo->po_ex_fty != $input['po_ex_fty']){
                        $mailHead = 'Ex-Factory';
                    }else if($getPo->po_no != $input['po_no']){
                        $mailHead = 'PO No';
                    }else{
                        $mailHead = 'PO Information';
                    }
                    $mailHeadLine = $mailHead.' Changed Of PO-'.$getPo->po_no.', stl no- '.$orderInfo->stl_no;
                    $mail["subject"] = $mailHeadLine;
                    $body = 'This is to inform you that PO No -'.$getPo->po_no.',<br>Order No -'.$orderInfo->order_code.',<br>Style No -'.$orderInfo->stl_no.'  information updated by '.auth()->user()->name.'('.auth()->user()->associate_id.'). <br> Here are the details:';
                    $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
                    $body .= '<thead><tr><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Factors</th><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Previous Information</th><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Current/Updated Information</th></tr></thead>';
                    $body .= '<tbody><tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO No</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$getPo->po_no.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$input['po_no'].'</td>';
                    $body .= '</tr><tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Ex-Factory</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$getPo->po_ex_fty.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$input['po_ex_fty'].'</td>';
                    $body .= '</tr><tr>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO Qty</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$getPo->po_qty.'</td>';
                    $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$input['po_qty'].'</td>';
                    $body .= '</tr>';
                    if(isset($splitInfo) && isset($splitInfo['po_no'])){
                        $body .= '<tr>';
                        $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Split New PO No</td>';
                        $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">-</td>';
                        $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$splitInfo['po_no'].'</td>';
                        $body .= '</tr>';
                    }
                    $body .= '</tbody></table>';
                    $mail['body'] = $body;
                }
            }
            
            if($logActivity == 2){
                if($getPo->po_no != $input['po_no'] && $getPo->ref_po_no == null){
                    $input['ref_po_no'] = $getPo->po_no;
                    $input['ref_po_id'] = $getPo->po_id;
                }
                if($getPo->po_qty != $input['po_qty'] && $getPo->ref_po_qty == null){
                    $input['ref_po_qty'] = $getPo->po_qty;
                }
            }
            $getPo->update($input);
            
            // change file
            if($request->hasFile($fileName)){
                if ($request->file($fileName)) {
                    $poName = str_replace('/','', $getPo->po_no);
                    $fname = uniqid().'-'.$poName . '-size-color-breakdown.' . pathinfo($request->file($fileName)->getClientOriginalName(), PATHINFO_EXTENSION);
                    $filePath = $this->poService->fileSore($request->file($fileName), $fname);
                    if(DB::table("mr_po_file")->where('po_id', $getPo->po_id)->exists()){
                        DB::table("mr_po_file")->where('po_id', $getPo->po_id)
                        ->update([
                            "file" => $filePath,
                            "updated_by" => auth()->user()->id,
                        ]);
                    }else{
                        DB::table("mr_po_file")
                        ->insert([
                            "po_id" => $getPo->po_id,
                            "file" => $filePath,
                            "created_by" => auth()->user()->id,
                        ]);
                    }
                }
            }
            
            // mr_po_size_qty update, delete & check
            if (isset($input["size_group"])) {
                foreach ($input["size_group"] as $key => $value) {
                    if(is_array($value)){
                        $value = (object)$value;
                    }
                    if ($logActivity == 2 || $value->qty != "" && $value->qty > 0 || $value->qty == '00') {
                        
                        PoSizeQty::updateOrCreate(
                            [
                                "po_id" => $getPo->po_id,
                                "mr_product_size_id" => $value->mr_product_size_id,
                            ],
                            [
                                "qty" => $value->qty,
                            ]
                        );
                    } else {
                        DB::table("mr_po_size_qty")
                            ->where("po_id", $getPo->po_id)
                            ->where("mr_product_size_id", $value->mr_product_size_id)
                            ->delete();
                    }
                }
            }
            $data["type"] = "success";
            $data["message"] = "PO Successfully Update.";
            $data["mail"] = $mail;
        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function splitNewPo($input, $fileName, $request, $splitPo=null)
    {
        $data['type'] = 'error';
        try {
            $getOrd = DB::table('mr_order_entry')
            ->select('order_id', 'mr_buyer_b_id', 'order_qty', 'pcd')
            ->where('order_id', $input['order_id'])
            ->first();
            // PO create
            if((int)$getOrd->mr_buyer_b_id == 49 || (int)$getOrd->mr_buyer_b_id == 68 ){
                $getPo = PurchaseOrder::getPOCheckOrderUniqueWiseExists($input);
            }else{
                $getPo = PurchaseOrder::getPOCheckUniqueWiseExists($input);
            }
            
            if ($getPo == true) {
                $data["message"] = "PO Already Exists";
                return $data;
            }
            // check order qty < po qty
            
            $getOrdPo = DB::table('mr_purchase_order')
                ->where('mr_order_entry_order_id', $input['order_id'])
                ->sum('po_qty')??0;
            $poSum = (int)$getOrdPo + (int)$input['po_qty'];

            if((int)$poSum > (int)$getOrd->order_qty){
                $data['message'] = "Total PO Qty Can't be exists Order Qty! Order Qty - $getOrd->order_qty, Total PO Qty - $poSum";
                return $data;
            }
            // Order BOM other costing
            $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting(
                $input["order_id"]
            );
            // dd($request->all());

            $poPcdSet = date('Y-m-d', strtotime('+21 days', strtotime($getOrd->pcd)));
            if($input['po_ex_fty'] != null && $poPcdSet > $input['po_ex_fty']){
                $data['message'] = "PO No - ".$input['po_no'].", PO Ex-factory date(".$input['po_ex_fty'].") PCD date (".$getOrd->pcd.") must be at least 21 days(".$poPcdSet.")";
                return $data; 
            }
            // PO create
            $input["country_fob"] = $orderOtherCosting->agent_fob;
            $input["selling_fob"] = $input["selling_fob"];
            $input["mr_order_entry_order_id"] = $input["order_id"];
            $input['entry_status'] = 0;
            $input["created_by"] = auth()->user()->id;
            if(isset($splitPo) && isset($splitPo->po_no)){
                $input["ref_po_no"] = $splitPo->ref_po_no != null && $splitPo->ref_po_no != ''?$splitPo->ref_po_no:$splitPo->po_no;
                $input["ref_po_id"] = $splitPo->ref_po_id != null && $splitPo->ref_po_id != ''?$splitPo->ref_po_id:$splitPo->po_id;
            }
            
            $poId = PurchaseOrder::create($input)->po_id;

            // purchase order file
            if ($request->file($fileName)) {
                $poName = str_replace('/','', $input['po_no']);
                $fname = $poName . '-size-color-breakdown.' . pathinfo($request->file($fileName)->getClientOriginalName(), PATHINFO_EXTENSION);
                $filePath = $this->poService->fileSore($request->file($fileName), $fname);
                DB::table("mr_po_file")->insert([
                    "po_id" => $poId,
                    "file" => $filePath,
                    "name" => "size color breakdown",
                ]);
            }
            // mr_po_size_qty create & check
            foreach ($input["size_group"] as $key => $value) {
                if ($value->qty > 0) {
                    DB::table("mr_po_size_qty")->insert([
                        "po_id" => $poId,
                        "mr_product_size_id" => $value->mr_product_size_id,
                        "qty" => $value->qty,
                    ]);
                }
            }
            // Order BOM & Costing info
            $getOrderBOMCosting = OrderBomCostingBooking::getOrderWiseItem(
                $input["order_id"],
                "all"
            )->toArray();

            // PO BOM create
            $poBOMCosting = collect($getOrderBOMCosting)->map(function (
                $q
            ) use ($poId) {
                $data = collect($q)->toArray();
                $data["ord_bom_id"] = $data["id"];
                $data["gmt_qty"] = $data["garments_qty"];
                $data["po_id"] = $poId;
                $data["created_by"] = auth()->user()->id;
                unset($data["id"], $data["stl_bom_id"]);
                return $data;
            });
            PoBOM::insert($poBOMCosting->toArray());

            // Order Special operation
            $getOrderSP = OrderOperationNCost::getOrderIdWiseOperation(
                $input["order_id"],
                2
            )->toArray();
            // PO Special operation create
            $poSP = collect($getOrderSP)->map(function ($q) use (
                $input,
                $poId
            ) {
                $data = collect($q)->toArray();
                $data["po_id"] = $poId;
                $data["clr_id"] = $input["clr_id"];
                $data["created_by"] = auth()->user()->id;
                unset($data["order_op_id"]);
                return $data;
            });
            MrPoOperationNCost::insert($poSP->toArray());

            // PO BOM other costing
            $poOtherCosting = collect($orderOtherCosting)->toArray();
            $poOtherCosting["po_id"] = $poId;
            $poOtherCosting["clr_id"] = $input["clr_id"];
            unset($poOtherCosting["id"]);

            MrPoBomOtherCosting::insert($poOtherCosting);
            // total PO qty
            $data["poqty"] = PurchaseOrder::getPoOrderSumQtyOrderIdWise(
                $input["order_id"]
            );

            $data['type'] = 'success';
            $data['message'] = "PO Successfully Save.";
            $data['po_id'] = $poId;
        } catch (\Exception $e) {
            $data["message"] = $e->getMessage();
        }
        return $data;
    }

    public function modifyAutoUpdate(Request $request)
    {
        $data['type'] = 'error';
        // dd($request->all());
        DB::beginTransaction();
        try {
            $modifyPO = json_decode($request->modify_po);
            $modifyPO->po_no = trim($modifyPO->po_no);

            $getPo = PurchaseOrder::findOrFail($modifyPO->po_id);
            /*if ($getPo->cutting_status == 1) {
                $data['message'] = 'PO ('.$getPo->po_no.') Already Cutting Plan, If you any update contract Cutting Department';
                return $data;
            }*/
            if ($getPo->sent_commercial == 1) {
                $data['message'] = 'PO ('.$getPo->po_no.') Already sent to commercial, if you change anything please PO back to the commercial side!';
                return $data;
            }
            $orderInfo = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'ms.se_name', 'o.mr_buyer_b_id')
                ->where('o.order_id', $getPo->mr_order_entry_order_id)
                ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
                ->leftJoin('mr_season as ms', 's.mr_season_se_id', 'ms.se_id')
                ->first();
            $oldSizeGroup = json_decode($request->size_group);
            $sizeIds = collect($oldSizeGroup)->pluck('mr_product_size_id')->unique();
            $getSizeIds = collect(size_by_id())->whereIn('id', $sizeIds)->pluck('mr_product_pallete_name', 'id');
            $request->size_group = collect($oldSizeGroup)->map(function($q)use($getSizeIds){
                $q->size_name = $getSizeIds[$q->mr_product_size_id];
                return $q;
            });
            $request->order_id = $orderInfo->order_id;
            $request->buyer_id = $orderInfo->mr_buyer_b_id;
            $request->season_code = $orderInfo->se_name;
            // dd($request, $getPo);
            // Split PO
            $getSplitInfo = $this->poModifyFile($request, $request->modify_po_file, 'modify_po_file');
            if($getSplitInfo['type'] == 'error'){
                return $getSplitInfo;
            }
            $splitPdSize = collect($getSplitInfo['value'])->pluck('mr_product_size_id')->unique();
            if(count($sizeIds) > 0){
                if(count($splitPdSize) > 0){
                    $poSizeNon = array_diff($sizeIds->toArray(), $splitPdSize->toArray());
                }else{
                    $poSizeNon = $sizeIds;
                }
                if(count($poSizeNon) > 0){
                    foreach ($poSizeNon as $key => $value) {
                        array_push($getSplitInfo['value'], ['mr_product_size_id'=>$value, 'qty'=>0]);
                    }
                }
            }
            
            // check new po file
            $splitInfo = [];
            if($request->check_split && $request->check_split != 'false'){
                $getNewInfo = $this->poModifyFile($request, $request->modify_new_po_file, 'modify_new_po_file');
                if($getNewInfo['type'] == 'error'){
                    return $getNewInfo;
                }
                $splitInfo['po_no'] = $getNewInfo['summary']['po_no'];
            }

            // update split po
            $updatePoInfo = collect($getSplitInfo['summary'])->merge([
                    'order_id' => $request->order_id,
                    'po_plan' => $request->po_plan,
                    'po_qty' => collect($getSplitInfo['value'])->sum('qty')??0,
                    'size_group' => collect($getSplitInfo['value'])->sortBy('qty'),
                ])
                ->all();
            
            $splitPo = $this->updateSplitPo($getPo, $updatePoInfo, 'modify_po_file', $request, $splitInfo);
            
            if($splitPo['type'] == 'error'){
                DB::rollback();
                return $splitPo;
            }
            // 
            // insert new PO
            if(isset($splitInfo['po_no'])){
                $remainingPo = collect($getNewInfo['summary'])->merge([
                    'order_id' => $request->order_id,
                    'po_plan' => $request->po_plan,
                    'po_qty' => collect($getNewInfo['value'])->sum('qty')??0,
                    'size_group' => collect($getNewInfo['value'])->sortBy('qty'),
                ])
                ->all();
                $newPo = $this->splitNewPo($remainingPo, 'modify_new_po_file', $request, $getPo);
                if($newPo['type'] == 'error'){
                    DB::rollback();
                    return $newPo;
                }
            }
            // oracle update
            if(config('app.env') != 'local'){
                $this->poService->poOrcStoreUpdate($getPo->po_id);
                $this->poService->poOrcStore($updatePoInfo['po_no']);
                if($getPo->po_no != $updatePoInfo['po_no'] || $getPo->po_ex_fty != $updatePoInfo['po_ex_fty']){
                    $this->poService->poOrcStore($getPo->po_no, $getPo->order->order_code);
                }

                if(isset($splitInfo['po_no'])){
                    $this->poService->poOrcStoreUpdate($newPo['po_id']);
                    $this->poService->poOrcStore($remainingPo['po_no']);
                }

            }
            // get mail
            if(count($splitPo['mail']) > 0){
                $users = User::whereIn('email',['ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'abu.sayid@aql-bd.com', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'mamun.mia@cuttingedgebd.com', 'cutting.section@aql-bd.com', 'samiul.alim@mbmdhaka.com', 'cutting.section@cuttingedgebd.com', 'cutting@mbmdhaka.com'])->get();
                    
                foreach ($users as $user) {
                    $user->notify(
                        (new NotifyWithEmail($splitPo['mail']))->delay(
                            now()->addSeconds(2)
                        )
                    );
                }
            }
            
            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully PO Update';
            $data['url'] = url("merch/po-order?order_id=$modifyPO->mr_order_entry_order_id");
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
        }
        return $data;
    }

    public function poModifyFile($request, $file, $fileName)
    {
        $data['type'] = 'error';
        try {
            $extension = $file->getClientOriginalExtension();
            if (!in_array($extension, ['pdf', 'PDF'])) {
                $data['message'] = 'Only PDF file Allowed';
                return $data;
            }

            if($request->buyer_id == 68) {
                $parser = new \Smalot\PdfParser\Parser();
                $pdf = $parser->parseFile($request->file($fileName));
                $pages = $pdf->getPages();
                $fileData = $this->poService->levisSizeBreakDownFormat($pages, $request, 'single', $file, 'updated');
            } elseif($request->buyer_id == 197){
                if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                    $path = 'c:/Program Files/Git/mingw64/bin/pdftotext';
                }else{
                    $path = '/usr/bin/pdftotext';
                }
                $texts = (new Pdf($path))
                    ->setPdf($request->file($fileName))
                    ->text();
                $fileData = $this->poService->centricSizeBreakDownFormatSingle($texts, $request, $file, 'updated');
            } else{
                $data['message'] = 'This buyer PDF not Develop';
                return $data;
            }
            
            if($fileData['type'] == 'error'){
                return $fileData;
            }
            // dd($fileData);
            // 
            $oldSizeGroup = collect($request->size_group)->pluck('mr_product_size_id', 'size_name');
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');

            $size_qty = [];
            foreach ($fileData['value'] as $size => $qty) {
                $sizeId = $oldSizeGroup[$size]??'';
                if($sizeId == ''){
                    $sizeId = $getSize[$size] ?? '';
                }
                $qty = (float) str_replace( array('-', '_', ',', '.'), '', $qty);
                if ($qty > 0) {
                    if ($sizeId == '') {
                        // insert create
                        $sizeId = $this->poRepository->insertProductSize(0, $size);
                        $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
                    }
                    $size_qty[] = (object)[
                        'mr_product_size_id' => $sizeId,
                        'qty' => $qty,
                    ];    
                }
            }
            $fileData['value'] = $size_qty;
            return $fileData;

        } catch (\Exception $e) {
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
