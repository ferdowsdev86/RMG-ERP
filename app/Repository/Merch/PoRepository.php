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
        $result['type'] = 'error';
        // check buyer
        $buyerId = DB::table('mr_order_entry')
            ->where('order_id', $params['summery']['order_id'])
            ->pluck('mr_buyer_b_id')->first();
        if((int)$buyerId == 49){
            $getPo = PurchaseOrder::getPOCheckOrderUniqueWiseExists($params['summery']);
        }else{
            $getPo = PurchaseOrder::getPOCheckUniqueWiseExists($params['summery']);
        }
        $remark = $params['summery']['remarks']??'';
        if ($getPo == true) {
            $result['message'] = "PO Already Exists - " . $params['summery']['po_no'] . '-' . $params['summery']['country_address'] . ' - ' . $remark;
            return $result;
        }
        DB::beginTransaction();
        try {
            // PO create
            $orderId = $params['summery']['order_id'];
            // Order BOM other costing
            // $orderOtherCosting = OrderBomOtherCosting::getOrderIdWiseOrderOtherCosting($orderId);
            $orderOtherCosting = $otherInfo['orderOtherCosting'];

            // PO create
            $params['summery']['mr_order_entry_order_id'] = $orderId;
            $params['summery']['country_fob'] = $orderOtherCosting->agent_fob;
            $params['summery']['po_qty'] = 0;
            $params['summery']['created_by'] = auth()->user()->id;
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

}
