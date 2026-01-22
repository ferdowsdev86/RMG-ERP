<?php

namespace App\Repository\Merch;

use App\Contracts\Merch\PoInterface;
use App\Models\Merch\Country;
use App\Models\Merch\MaterialColor;
use App\Models\Merch\MrPoBomOtherCosting;
use App\Models\Merch\MrPoOperationNCost;
use App\Models\Merch\PoBOM;
use App\Models\Merch\ProductSize;
use App\Models\Merch\PurchaseOrder;
use App\Packages\QueryExtra\QueryExtra;
use App\Notifications\Merch\NotifyWithEmail;
use App\User;
use DB;
use Illuminate\Support\Facades\Cache;

class PoRepository implements PoInterface
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
    }

    /**
     * @return array
     */

    public function poAutoInsert($params, $otherInfo)
    {
        // dd($params, $otherInfo);
        $result['type'] = 'error';
        // check buyer
        $getOrd = DB::table('mr_order_entry')
            ->select('order_id', 'mr_buyer_b_id', 'order_qty', 'pcd', 'order_delivery_date')
            ->where('order_id', $params['summery']['order_id'])
            ->first();
        $poPcdSet = date('Y-m-d', strtotime('+21 days', strtotime($getOrd->pcd)));
        // if($params['summery']['po_ex_fty'] != null && $poPcdSet > $params['summery']['po_ex_fty']){
        //     $result['message'] = "PO No - ".$params['summery']['po_no'].", PO Ex-factory date(".$params['summery']['po_ex_fty'].") PCD date (".$getOrd->pcd.") must be at least 21 days(".$poPcdSet.")";
        //     return $result;
        // }
        $buyerId = $getOrd->mr_buyer_b_id;
        /*if(in_array((int)$buyerId, [68])){
            // check order deliver date > , po-ex-factory
            if(date('Y-m-d', strtotime($getOrd->order_delivery_date)) > date('Y-m-d', strtotime($params['summery']['po_ex_fty']))) {
                $result['message'] = "PO No - ".$params['summery']['po_no'].", PO Ex-factory date(".$params['summery']['po_ex_fty'].") Cannot be less then order deliver date (".$getOrd->order_delivery_date.")";
                return $result;
            }
        }*/

        
        // $getPo = PurchaseOrder::getPOCheckOrderUniqueWiseExists($params['summery']);
        if(in_array((int)$buyerId, [68,197,203])) {
            $getPo = PurchaseOrder::getPOCheckUniqueWise($params['summery']);
        }else{
            $getPo = PurchaseOrder::getPOCheckOrderUniqueWiseExists($params['summery']);
        }
        $orderOtherCosting = $otherInfo['orderOtherCosting'];
        if((int)$buyerId == 51){
            $params['summery']['selling_fob'] = $orderOtherCosting->agent_fob;
        }
        $remark = $params['summery']['remarks']??'';
        // dd($getPo);
        if ($getPo != null) {
            /*if ($getPo->cutting_status == 1) {
                $result['message'] = 'PO ('.$getPo->po_no.') Already Cutting Plan, If you any update contract Cutting Department!';
                return $result;
            }*/
            if(in_array((int)$buyerId, [68, 49, 51, 159, 157, 134, 197, 203])){
                if($getPo->sent_commercial == 1 && $getPo->mr_order_entry_order_id == $params['summery']['order_id']){
                    $result['message'] = "This PO cannot be changed, because the PO has already been sent to Commercial - " . $params['summery']['po_no'] . '-' . $params['summery']['country_address'] . ' - ' . $remark;
                    return $result;
                }
                if($getPo->mr_order_entry_order_id == $params['summery']['order_id']){
                    if(in_array((int)$buyerId, [68,197, 203])) {
                        return $this->poAutoUpdate($getPo, $params);
                    }elseif(in_array((int)$buyerId, [49, 51, 159, 157, 134])){
                        return $this->poAutoSummaryUpdate($getPo, $params);
                    }
                    /*elseif((int)$buyerId == 159){
                        return $this->poAutoSummaryUpdate($getPo, $params);
                    }*/
                }elseif($getPo->po_ex_fty == $params['summery']['po_ex_fty']){
                    $result['message'] = "PO Already Exists - " . $params['summery']['po_no'] . '-' . $params['summery']['country_address'].' - '.$params['summery']['po_ex_fty']. ' - ' . $remark;
                    return $result;
                }
            }else{
               $result['message'] = "PO Already Exists - " . $params['summery']['po_no'] . '-' . $params['summery']['country_address'] . ' - ' . $remark;
                return $result;
            }
        }

        DB::beginTransaction();
        try {
            // PO create
            $orderId = $params['summery']['order_id'];
            // Order BOM other costing
            // $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($orderId);

            // PO create
            $params['summery']['mr_order_entry_order_id'] = $orderId;
            $params['summery']['country_fob'] = $orderOtherCosting->agent_fob;
            if(in_array((int)$buyerId, [68, 159, 157, 134, 197, 203])){
                $params['summery']['selling_fob'] = $params['summery']['selling_fob']??$orderOtherCosting->agent_fob;
            }elseif((int)$buyerId == 44){
                $selling_fob = ($orderOtherCosting->agent_fob)-((6/100)*($orderOtherCosting->agent_fob));
                $params['summery']['selling_fob'] = number_format((float)$selling_fob, 2, '.', '');
            }elseif((int)$buyerId == 49){
                if(isset($params['summery']['selling_fob']) && $params['summery']['selling_fob'] != ''){
                    $selling_fob = $params['summery']['selling_fob']??$orderOtherCosting->agent_fob;
                }else{
                    $selling_fob = $orderOtherCosting->agent_fob;
                }
                $params['summery']['selling_fob'] = number_format((float)$selling_fob, 2, '.', '');
            }else{
                $params['summery']['selling_fob'] = $orderOtherCosting->agent_fob;
            }
            $params['summery']['po_qty'] = 0;
            $params['summery']['created_by'] = auth()->user()->id;
            // dd($params['summery']);
            $poId = PurchaseOrder::create($params['summery'])->po_id;

            // purchase file
            if (isset($params['input']['files']) && count($params['input']['files']) > 0) {
                foreach ($params['input']['files'] as $key => $value) {
                    DB::table('mr_po_file')
                        ->insert([
                            'po_id' => $poId,
                            'file' => $value,
                            'name' => $key,
                        ]);
                }
            }

            // mr_po_size_qty create & check
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');

            $sizeData = [];
            $totalPoQty = 0;
            $sizeIssue = [];
            foreach ($params['value'] as $key => $value) {
                $sizeId = $getSize[$key] ?? '';
                // $value = (float) str_replace(',', '', $value);
                $value = (float) str_replace( array('-', '_', ',', '.'), '', $value);
                if ($value > 0) {
                    if ($sizeId == '') {
                        // insert create
                        $sizeId = $this->insertProductSize(0, $key);
                        $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
                    }
                    $sizeData[] = [
                        'po_id' => $poId,
                        'mr_product_size_id' => $sizeId,
                        'qty' => $value,
                    ];

                    $totalPoQty += $value;
                }
            }
            // check order qty < po qty
            $getOrdPo = DB::table('mr_purchase_order')
            ->where('mr_order_entry_order_id', $params['summery']['order_id'])
            ->sum('po_qty')??0;
            $poSum = (int)$getOrdPo + (int)$totalPoQty;
            if((int)$poSum > (int)$getOrd->order_qty){
                $result['message'] = "Total PO Qty Can't be exists Order Qty! Order Qty - $getOrd->order_qty, Total PO Qty - $poSum";
                DB::rollback();
                return $result;
            }
            if (count($sizeIssue) > 0) {
                $result['message'] = $sizeIssue;
                DB::rollback();
                return $result;
            }

            if (count($sizeData) > 0) {
                $chunk = collect($sizeData)->chunk(15);
                foreach ($chunk as $key => $n) {
                    DB::table('mr_po_size_qty')->insertOrIgnore(collect($n)->toArray());
                }
            }

            // po update
            PurchaseOrder::where('po_id', $poId)->update(['po_qty' => $totalPoQty]);

            // Order BOM & Costing info
            // $getOrderBOMCosting = OrderBomCostingBooking::getOrderWiseItem($orderId, 'all')->toArray();
            $getOrderBOMCosting = $otherInfo['getOrderBOMCosting'];

            // PO BOM create
            $poBOMCosting = collect($getOrderBOMCosting)->map(function ($q) use ($poId) {
                $data = collect($q)->toArray();
                $data['ord_bom_id'] = $data['id'];
                $data['gmt_qty'] = $data['garments_qty'];
                $data['po_id'] = $poId;
                $data['created_by'] = auth()->user()->id;
                unset($data['id'], $data['stl_bom_id']);
                return $data;
            });
            PoBOM::insert($poBOMCosting->toArray());

            // Order Special operation
            // $getOrderSP = OrderOperationNCost::getOrderIdWiseOperation($orderId, 2)->toArray();
            $getOrderSP = $otherInfo['getOrderSP'];
            // PO Special operation create
            $colorId = $params['summery']['clr_id'];
            $poSP = collect($getOrderSP)->map(function ($q) use ($colorId, $poId) {
                $data = collect($q)->toArray();
                $data['po_id'] = $poId;
                $data['clr_id'] = $colorId;
                $data['created_by'] = auth()->user()->id;
                unset($data['order_op_id']);
                return $data;
            });
            MrPoOperationNCost::insert($poSP->toArray());

            // PO BOM other costing
            $poOtherCosting = collect($orderOtherCosting)->toArray();
            $poOtherCosting['po_id'] = $poId;
            $poOtherCosting['clr_id'] = $colorId;
            unset($poOtherCosting['id']);

            MrPoBomOtherCosting::insert($poOtherCosting);
            // total PO qty
            // $data['poqty'] = PurchaseOrder::getPoOrderSumQtyOrderIdWise($orderId);
            // oracle update
            if(config('app.env') != 'local'){
                if(isset($params['summery']['po_no'])){
                    $poData = DB::table('mr_purchase_order as p')
                        ->select('o.order_id','o.order_code', 'p.po_no', DB::raw('sum(p.po_qty) as qty'), DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d')) as po_code"), 'p.po_ex_fty as po_gdd')
                        ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                        ->where('p.po_no', $params['summery']['po_no'])
                        ->groupBy('o.order_code', 'po_code')
                        ->get();
                    foreach ($poData as $key => $p) {
                        $this->poOrcSingleStore($p);
                    }
                }
            }
            DB::commit();

            $result['type'] = 'success';
            $result['stage'] = 1;
            $result['size_issue'] = $sizeIssue;
            $result['message'] = 'Successfully Upload PO - ' . $poId;
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function poAutoUpdate($po, $params)
    {
        $result['type'] = 'error';
        // dd($params);
        DB::beginTransaction();
        try {
            $poId = $po->po_id;

            $poNo = $po->po_no;
            // mr_po_size_qty create & check
            $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
            $poSize = DB::table('mr_po_size_qty as psq')
                ->select('psq.id', 'psq.mr_product_size_id', 'ps.mr_product_pallete_name', 'psq.qty')
                ->leftJoin('mr_product_size as ps', 'psq.mr_product_size_id', 'ps.id')
                ->where('psq.po_id', $po->po_id)
                ->get()
                ->keyBy('mr_product_size_id');
            $poSizeNameWiseQty = collect($poSize)->keyBy('mr_product_pallete_name');
            
            $sizeInsertData = [];
            $totalPoQty = 0;
            $sizeUpdateData = [];
            $sizeUpdateId = [];
            $sizeQtyChangeFlag = 0;
            $params['value'] = array_map(function($value) {
                return str_replace( array('-', '_', ',', '.'), '', $value);
            }, $params['value']);

            foreach ($params['value'] as $key => $value) {
                $existingSize = $poSizeNameWiseQty[$key] ?? null;

                if ($existingSize == null) {
                    $sizeQtyChangeFlag = 1;
                    break;
                } elseif ($existingSize->qty != $value) {
                    $sizeQtyChangeFlag = 1;
                    break;
                }

                $sizeId = $getSize[$key] ?? '';
                // $value = (float) str_replace(',', '', $value);
                $value = (float) str_replace( array('-', '_', ',', '.'), '', $value);
                if ($value > 0) {
                    if ($sizeId == '') {
                        // insert create
                        $sizeId = $this->insertProductSize(0, $key);
                        $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
                    }
                    $sizeInfo = [
                        'po_id' => $poId,
                        'mr_product_size_id' => $sizeId,
                        'qty' => $value,
                    ];
                    if(isset($poSize[$sizeId])){
                        $sizeUpdateId[] = $poSize[$sizeId]->id;
                        $sizeUpdateData[] =
                        [
                            'data' => $sizeInfo,
                            'keyval' => $poSize[$sizeId]->id
                        ];
                    }else{
                        $sizeInsertData[] = $sizeInfo;
                    }
                    $totalPoQty += $value;
                }
            }
            
            if ($sizeQtyChangeFlag == 1 && $po->cutting_status == 1) {
                $result['message'] = 'PO ('.$po->po_no.') Already Cutting Plan and this file PO size/qty change, If you any update contract Cutting Department!';
                DB::rollback();
                return $result;
            }

            // check production
            $checkFlag = 0;
            if($po->po_qty != $totalPoQty || $po->po_no != $params['summery']['po_no']){
                // check po cutting / production
                $poProduction = DB::table('daily_productions')
                    ->where('po_id', $poId)
                    ->exists();
                if($poProduction){
                    $checkFlag = 1;
                    $message = 'This PO '.$po->po_no.' has already completed cutting';
                }
                if($checkFlag == 0){
                    /*$poCutting = DB::table('mbm_production.cut_plan_po_size as cpps')
                        ->select('cpps.po_id', 'cpps.cpm_id', 'cpms.st_marker_no')
                        ->leftJoin('mbm_production.cut_plan_marker_statement as cpms', 'cpps.cpm_id', 'cpms.cpm_id')
                        ->where('cpps.po_id', $poId)
                        ->whereNotNull('cpms.st_total_plies')
                        ->exists();*/
                    if($po->cutting_status == 2){
                        $checkFlag = 1;
                        $message = 'This PO '.$po->po_no.' has already completed cut marker';
                    }
                }
                if($checkFlag == 1){
                    DB::rollback();
                    $result['message'] = $message;
                    return $result;
                }
            }
            if(!isset($params['input']['diff_message']) || $params['input']['diff_message'] == ''){
                // check old po and new po information
                $oldPoSize = collect($poSize)->where('qty', '>', 0)->pluck('qty', 'mr_product_pallete_name');
                $sizeDiff = $this->checkPoSizeDiff($oldPoSize, $params['value']);
                $diffFlag = 0;
                $sizeDiffView = '';
                if(count($sizeDiff) > 0){
                    $diffFlag = 1;
                    $sizeDiffView = view("merch.po.size_diff", compact('sizeDiff'))->render();
                    DB::rollback();
                    $result['message'] = 'Previous PO Size Qty and New Upload PO Size Qty Mismatch, please write a comment if you want to override it and let us know why you want to override it.';
                    $result['diff_table'] = $sizeDiffView;
                    return $result;

                }
            }

            $oldPoSizeId = array_column($poSize->toArray(), 'id');

            $poSizeNon = array_diff($oldPoSizeId, $sizeUpdateId);

            // insert po size
            if (count($sizeInsertData) > 0) {
                $chunk = collect($sizeInsertData)->chunk(15);
                foreach ($chunk as $key => $n) {
                    DB::table('mr_po_size_qty')->insertOrIgnore(collect($n)->toArray());
                }
            }
            // update po size
            if(count($sizeUpdateData) > 0){
                (new QueryExtra)
                ->table('mr_po_size_qty')
                ->whereKey('id')
                ->bulkup($sizeUpdateData);
            }
            // update po size 0
            if(count($poSizeNon)>0){
                DB::table('mr_po_size_qty')
                ->where('po_id', $po->po_id)
                ->whereIn('id', $poSizeNon)
                ->update(['qty'=>0]);
            }

            // po update
            $purchase = PurchaseOrder::findOrFail($poId);
            $purchase->update([
                'po_qty' => $totalPoQty,
                'selling_fob' => $params['summery']['selling_fob']??$po->selling_fob,
                'clr_id' => $params['summery']['clr_id'],
                'po_delivery_country' => $params['summery']['po_delivery_country'],
                'others' => $params['summery']['others'],
                'country_address' => $params['summery']['country_address'],
                'po_ex_fty' => $params['summery']['po_ex_fty'],
                'vendor_code' => $params['summery']['vendor_code']??'',
                'season_code' => $params['summery']['season_code']??'',
                'inco_term' => $params['summery']['inco_term']??'',
                'ship_mode' => $params['summery']['ship_mode']??'',
                'remarks' => $params['summery']['remarks']??'',
                'seller' => $params['summery']['seller']??'',
                'diff_comment' => $params['input']['diff_message']??''
            ]);

            // purchase file update
            if (isset($params['input']['files']) && count($params['input']['files']) > 0) {
                foreach ($params['input']['files'] as $key => $value) {
                    DB::table('mr_po_file')
                    ->updateOrInsert(
                        [
                            'po_id' => $poId
                        ],
                        [
                            'file' => $value,
                            'name' => $key
                        ]);
                }
            }

            // oracle update
            if(config('app.env') != 'local'){
                if(isset($params['summery']['po_no'])){
                    $poData = DB::table('mr_purchase_order as p')
                        ->select('o.order_id','o.order_code', 'p.po_no', DB::raw('sum(p.po_qty) as qty'), DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d')) as po_code"), 'p.po_ex_fty as po_gdd')
                        ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                        ->where('p.po_no', $params['summery']['po_no'])
                        ->groupBy('o.order_code', 'po_code')
                        ->get();
                    foreach ($poData as $key => $p) {
                        $this->poOrcSingleStore($p);
                    }
                }
            }
            //
            // $this->poDeleteMail($poId, $poNo);
            if($po->po_qty != $totalPoQty || $po->po_no != $params['summery']['po_no'] || $po->po_ex_fty != $params['summery']['po_ex_fty']){
                $this->poUpdateMail($po, $params, $totalPoQty);
            }

            DB::commit();

            $result['type'] = 'success';
            $result['stage'] = 1;
            $result['size_issue'] = [];
            $result['message'] = 'Successfully Updated Upload PO - ' . $poId;
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function checkPoSizeDiff($oldPo, $newPo)
    {
        $diff = [];

        foreach ($newPo as $name => $qty) {
            if (!isset($oldPo[$name])) {
                $diff[] = ['type' => 'Added', 'name' => $name, 'from' => '-', 'to' => $qty];
            } elseif ($oldPo[$name] !== $qty) {
                $diff[] = ['type' => 'Changed', 'name' => $name, 'from' => $oldPo[$name], 'to' => $qty];
            }
        }

        foreach ($oldPo as $name => $qty) {
            if (!isset($newPo[$name])) {
                $diff[] = ['type' => 'Removed', 'name' => $name, 'from' => $qty, 'to' => '-'];
            }
        }
        return $diff;
    }

    public function sizeQtyDetails($params)
    {
        $sizeQty = [];
        foreach ($params as $key => $value) {
            $sizeId = $getSize[$key] ?? '';
            // $value = (float) str_replace(',', '', $value);
            $value = (float) str_replace( array('-', '_', ',', '.'), '', $value);
            if ($value > 0) {
                if ($sizeId == '') {
                    // insert create
                    $sizeId = $this->insertProductSize(0, $key);
                    $getSize = collect(size_by_id())->pluck('id', 'mr_product_pallete_name');
                }
                $sizeInfo = [
                    'po_id' => $poId,
                    'mr_product_size_id' => $sizeId,
                    'qty' => $value,
                ];
                if(isset($poSize[$sizeId])){
                    $sizeUpdateId[] = $poSize[$sizeId]->id;
                    $sizeUpdateData[] =
                    [
                        'data' => $sizeInfo,
                        'keyval' => $poSize[$sizeId]->id
                    ];
                }else{
                    $sizeInsertData[] = $sizeInfo;
                }
                $totalPoQty += $value;
            }
        }
        return $sizeQty;
    }

    public function poAutoSummaryUpdate($po, $params)
    {
        // dd($params, $po);
        DB::beginTransaction();
        try {
            $poId = $po->po_id;
            // po update
            $purchase = PurchaseOrder::findOrFail($poId);
            $purchase->update([
                'selling_fob' => $params['summery']['selling_fob']??$po->selling_fob,
                'clr_id' => $params['summery']['clr_id']??$po->clr_id,
                'po_delivery_country' => $params['summery']['po_delivery_country']??$po->po_delivery_country,
                'others' => $params['summery']['others']??$po->others,
                'country_address' => $params['summery']['country_address']??$po->country_address,
                'po_ex_fty' => $params['summery']['po_ex_fty']??$po->po_ex_fty,
                'vendor_code' => $params['summery']['vendor_code']??$po->vendor_code,
                'season_code' => $params['summery']['season_code']??$po->season_code,
                'inco_term' => $params['summery']['inco_term']??$po->inco_term,
                'ship_mode' => $params['summery']['ship_mode']??$po->ship_mode,
                're_cycle_flag' => $params['summery']['re_cycle_flag']??$po->re_cycle_flag,
                'item_description' => $params['summery']['item_description']??'',
                'seller' => $params['summery']['seller']??'',
            ]);

            // purchase file update
            if (isset($params['input']['files']) && count($params['input']['files']) > 0) {
                foreach ($params['input']['files'] as $key => $value) {
                    DB::table('mr_po_file')
                    ->updateOrInsert(
                        [
                            'po_id' => $poId
                        ],
                        [
                            'file' => $value,
                            'name' => $key
                        ]);
                }
            }

            // oracle update
            if(config('app.env') != 'local'){
                if(isset($params['summery']['po_no'])){
                    $poData = DB::table('mr_purchase_order as p')
                        ->select('o.order_id','o.order_code', 'p.po_no', DB::raw('sum(p.po_qty) as qty'), DB::raw("CONCAT(p.po_no,'-',DATE_FORMAT(p.po_ex_fty, '%Y%m%d')) as po_code"), 'p.po_ex_fty as po_gdd')
                        ->leftJoin('mr_order_entry as o', 'p.mr_order_entry_order_id', 'o.order_id')
                        ->where('p.po_no', $params['summery']['po_no'])
                        ->groupBy('o.order_code', 'po_code')
                        ->get();
                    foreach ($poData as $key => $p) {
                        $this->poOrcSingleStore($p);
                    }
                }
            }
            if($po->po_no != $params['summery']['po_no'] || $po->po_ex_fty != $params['summery']['po_ex_fty']){
                $this->poUpdateMail($po, $params, $po->po_qty);
            }
            DB::commit();

            $result['type'] = 'success';
            $result['stage'] = 1;
            $result['size_issue'] = [];
            $result['message'] = 'Successfully Updated Upload PO - ' . $poId;
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'] = $e->getMessage();
            return $result;
        }
    }

    public function insertCountry($name, $code)
    {
        $country = Country::updateOrCreate(['cnt_name' => $name], ['cnt_code' => $code]);
        if (Cache::has('country_by_id')) {
            Cache::forget('country_by_id');
        }
        return $country->cnt_id;
    }

    public function insertColor($name)
    {
        $id = MaterialColor::create(['clr_name' => $name])->clr_id;
        if (Cache::has('material_color_by_id')) {
            Cache::forget('material_color_by_id');
        }
        return $id;
    }

    public function insertColorWithAddt($name, $addt)
    {
        $id = MaterialColor::create(['clr_name' => $name, 'clr_addt_name' =>$addt])->clr_id;
        if (Cache::has('material_color_by_id')) {
            Cache::forget('material_color_by_id');
        }
        return $id;
    }

    public function insertProductSize($group, $key)
    {
        $id = ProductSize::create(['mr_product_size_group_id' => $group, 'mr_product_pallete_name' => $key])->id;
        if (Cache::has('size_by_id')) {
            Cache::forget('size_by_id');
        }
        return $id;
    }

    public function bomNcostStore($bomNcost)
    {
        $chunk = collect($bomNcost)->chunk(20);
        foreach ($chunk as $key => $n) {
            DB::table('mr_po_bom_costing_booking')->insertOrIgnore(collect($n)->toArray());
        }
    }

    public function poOtherCostStore($otherCost, $poId)
    {
        MrPoBomOtherCosting::updateOrCreate(
            [
                "po_id" => $poId
            ],
            $otherCost
        );
    }

    public function removeSingleCosting($id, $poId)
    {
        DB::table('mr_po_bom_costing_booking')
            ->where('po_id', $poId)
            ->whereIn('id', $id)
            ->delete();
    }

    public function orderIdWisePoExists($ordIds)
    {
        return DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id')
            ->whereIn('mr_order_entry_order_id', $ordIds)
            ->groupBy('mr_order_entry_order_id')
            ->pluck('mr_order_entry_order_id')
            ->toArray();
    }

    public function poOrcSingleStore($po)
    {
        try {
            $color = material_color_by_id();
            $poColor = [
                'MBM_ORDER' => $po->order_code,
                'PO_CODE' => $po->po_code,
                'PO_NBR' => $po->po_no,
                'po_gdd' => $po->po_gdd,
                'QTY' => $po->qty,
                'INPUTDT' => date('Y-m-d')
            ];
            // order po insert
            if(DB::connection('oracle')
            ->table('order_po_info')
            ->where(
                [
                    'MBM_ORDER' => $po->order_code,
                    'PO_CODE' => $po->po_code
                ])->exists())
            {
                DB::connection('oracle')
                ->table('order_po_info')
                ->where(
                    [
                        'MBM_ORDER' => $po->order_code,
                        'PO_CODE' => $po->po_code
                    ])
                ->update($poColor);
            }else{
                DB::connection('oracle')
                ->table('order_po_info')
                ->insert($poColor);
            }
            $getPo = DB::table('mr_purchase_order')
                ->select(DB::raw("CONCAT(po_no,'-',DATE_FORMAT(po_ex_fty, '%Y%m%d')) as PO_CODE"), 'clr_id', DB::raw("CONCAT(clr_id,'-',po_id) as COLOR_ID"), 'po_qty as QTY')
                ->where('mr_order_entry_order_id', $po->order_id)
                ->where('po_no', $po->po_no)
                ->where('po_ex_fty', $po->po_gdd)
                ->get();

            /*foreach ($getPo as $key => $value) {
                $colorCode = trim(preg_replace('/([\t\n\r])/', '', $color[$value->clr_id]->clr_name??''));
                $value->COLOR_CODE = $colorCode;
                // $value->COLOR_CODE = $color[$value->COLOR_ID]->clr_name??'';
                $value->INPUTDT = date('Y-m-d');
                $value->MBM_ORDER = $po->order_code;
                $value = (array)$value;
                unset($value['clr_id']);
                if(DB::connection('oracle')
                ->table('order_color')
                ->where(
                    [
                        'MBM_ORDER' => $value['MBM_ORDER'],
                        'PO_CODE' => $value['PO_CODE'],
                        'COLOR_ID' => $value['COLOR_ID']
                    ])->exists()){
                    DB::connection('oracle')
                    ->table('order_color')
                    ->where(
                        [
                            'MBM_ORDER' => $value['MBM_ORDER'],
                            'PO_CODE' => $value['PO_CODE'],
                            'COLOR_ID' => $value['COLOR_ID']
                        ])
                    ->update($value);
                }else{
                    DB::connection('oracle')
                    ->table('order_color')
                    ->insert($value);
                }

            }*/
            return 'success';
        } catch (\Exception $e) {
            $poNo = $po->po_no??'';
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle auto po Create/Update issue '.$poNo.' '.$e->getMessage()]);
            return 'error';
        }
    }

    public function getPoFilePoId($poId)
    {
        return DB::table('mr_po_file')
            ->select('file')
            ->where('po_id', $poId)
            ->where('name', 'size color breakdown')
            ->pluck('file')
            ->first();
    }

    public function poDeleteMail($poId, $poNo)
    {
        $flag = 0;
        $poCutting = DB::table('mbm_production.cut_plan_po_size')
            ->where('po_id', $poId)
            ->exists();
        if($poCutting){
            $flag = 1;
        }else{
            $poProduction = DB::table('daily_productions')
                ->where('po_id', $poId)
                ->exists();
            if($poProduction){
                $flag = 1;
            }
        }
        if($flag == 1){
            $mail["btn_link"] = url('/');
            $mail["subject"] = "PO(".$poNo.") deleted in ERP";
            $mail['body'] = 'This is to inform you that <b>PO('.$poNo.')</b>, deleted by '.auth()->user()->name.'('.auth()->user()->associate_id.')';
            $users = User::whereIn('email',['ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'abu.sayid@aql-bd.com', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'mamun.mia@cuttingedgebd.com', 'cutting.section@aql-bd.com', 'samiul.alim@mbmdhaka.com', 'cutting.section@cuttingedgebd.com', 'cutting@mbmdhaka.com'])->get();

            foreach ($users as $user) {
                $user->notify(
                    (new NotifyWithEmail($mail))->delay(
                        now()->addSeconds(2)
                    )
                );
            }
        }
    }

    public function poUpdateMail($po, $params, $totalPoQty)
    {
        $poId = $po->po_id;
        $flag = 0;
        // $poCutting = DB::table('mbm_production.cut_plan_po_size')
        //     ->where('po_id', $poId)
        //     ->exists();
        if($po->cutting_status != 0){
            $flag = 1;
        }else{
            $poProduction = DB::table('daily_productions')
                ->where('po_id', $poId)
                ->exists();
            if($poProduction){
                $flag = 1;
            }
        }
        if($flag == 1){
            $orderInfo = DB::table('mr_order_entry as o')->select('o.order_code', 'o.mr_buyer_b_id', 'b.b_name', 's.stl_no')->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')->where('order_id', $params['summery']['order_id'])->first();
            // $mail["btn_link"] = url('/');
            // $mail["subject"] = "PO(".$po->po_no.") Information update";
            // $mail['body'] = 'This is to inform you that <b>PO('.$po->po_no.')</b>, PO No/PO qty/PO Ex-factory changed by '.auth()->user()->name.'('.auth()->user()->associate_id.')<br></br>PO NO - '.$po->po_no.' - '.$params['summery']['po_no'].'<br> PO Qty - '.$po->po_qty.' - '.$totalPoQty.'<br> PO Ex-factory - '.$po->po_ex_fty.' - '.$params['summery']['po_ex_fty'];
            if($po->po_qty != $totalPoQty){
                $mailHead = 'PO Qty';
            }else if($po->po_ex_fty != $params['summery']['po_ex_fty']){
                $mailHead = 'Ex-Factory';
            }else if($po->po_no != $params['summery']['po_no']){
                $mailHead = 'PO No';
            }else{
                $mailHead = 'PO Information';
            }
            $mailHeadLine = $mailHead.' Changed Of PO-'.$po->po_no.', stl no- '.$orderInfo->stl_no;
            $mail["subject"] = $mailHeadLine;
            $body = 'This is to inform you that PO No -'.$po->po_no.',<br>Order No -'.$orderInfo->order_code.',<br>Style No -'.$orderInfo->stl_no.' information updated by '.auth()->user()->name.'('.auth()->user()->associate_id.'). <br> Here are the details:';
            $body .= '<table style="width: 100%; border-collapse: collapse; font-size: 12px;">';
            $body .= '<thead><tr><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Factors</th><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Previous Information</th><th style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Current/Updated Information</th></tr></thead>';
            $body .= '<tbody><tr>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO No</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$po->po_no.'</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$params['summery']['po_no'].'</td>';
            $body .= '</tr><tr>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">Ex-Factory</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$po->po_ex_fty.'</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$params['summery']['po_ex_fty'].'</td>';
            $body .= '</tr><tr>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">PO Qty</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$po->po_qty.'</td>';
            $body .= '<td style="border: 1px solid #dddddd; padding: 8px;text-align:center;">'.$totalPoQty.'</td>';
            $body .= '</tr>';
            $body .= '</tbody></table>';
            $mail['body'] = $body;
            $users = User::whereIn('email',['ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'abu.sayid@aql-bd.com', 'ashiqur.rahman@mbm.group', 'zobayear@mbmdhaka.com', 'mamun.mia@cuttingedgebd.com', 'cutting.section@aql-bd.com', 'samiul.alim@mbmdhaka.com', 'cutting.section@cuttingedgebd.com', 'cutting@mbmdhaka.com'])->get();
            // dd($users);
            foreach ($users as $user) {
                $user->notify(
                    (new NotifyWithEmail($mail))->delay(
                        now()->addSeconds(2)
                    )
                );
            }
        }
    }

}
