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
<<<<<<< HEAD

=======
>>>>>>> a53db7f77491cc8c1136a7ce19fa22355d95b4b4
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
<<<<<<< HEAD
            // DB::connection('oracle')
            // ->table('order_po_info')
            // ->updateOrInsert(
            //     [
            //         'MBM_ORDER' => $po->order_code,
            //         'PO_CODE' => $po->po_code
            //     ],
            //     $poColor
            // );
=======
            
>>>>>>> a53db7f77491cc8c1136a7ce19fa22355d95b4b4
            $getPo = DB::table('mr_purchase_order')
                ->select(DB::raw("CONCAT(po_no,'-',DATE_FORMAT(po_ex_fty, '%Y%m%d')) as PO_CODE"), 'clr_id as COLOR_ID', 'po_qty as QTY')
                ->where('mr_order_entry_order_id', $po->order_id)
                ->where('po_no', $po->po_no)
                ->where('po_ex_fty', $po->po_gdd)
                ->get();

            foreach ($getPo as $key => $value) {
                $colorCode = trim(preg_replace('/([\t\n\r])/', '', $color[$value->COLOR_ID]->clr_name??''));
                $value->COLOR_CODE = $colorCode;
                // $value->COLOR_CODE = $color[$value->COLOR_ID]->clr_name??'';
                $value->INPUTDT = date('Y-m-d');
                $value->MBM_ORDER = $po->order_code;
                $value = (array)$value;
                if(DB::connection('oracle')
                ->table('order_color')
<<<<<<< HEAD
                ->insert($value);
                // ->updateOrInsert(
                //     [
                //         'MBM_ORDER' => $value['MBM_ORDER'],
                //         'PO_CODE' => $value['PO_CODE'],
                //         'COLOR_CODE' => $value['COLOR_CODE'],
                //         'QTY' => $value['QTY'],
                //     ],
                //     $value
                // );
=======
                ->where(
                    [
                        'MBM_ORDER' => $value['MBM_ORDER'],
                        'PO_CODE' => $value['PO_CODE']
                    ])->exists()){
                    DB::connection('oracle')
                    ->table('order_color')
                    ->where(
                        [
                            'MBM_ORDER' => $value['MBM_ORDER'],
                            'PO_CODE' => $value['PO_CODE']
                        ])
                    ->update($value);
                }else{
                    DB::connection('oracle')
                    ->table('order_color')
                    ->insert($value);
                }
                
>>>>>>> a53db7f77491cc8c1136a7ce19fa22355d95b4b4
            }
            return 'success';
        } catch (\Exception $e) {
            $poNo = $po->po_no??'';
            DB::table('error')->insert(['msg'=> 'Oracle auto po Create/Update issue '.$poNo.' '.$e->getMessage()]);
            return 'error';
        }
    }

}
