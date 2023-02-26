<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hr\Unit;
use App\Services\Merch\StyleService;
use DB;
use Illuminate\Http\Request;

class OracleDataSynController extends Controller
{
    protected $styleService;

    public function __construct(StyleService $styleService)
    {
        ini_set("zlib.output_compression", 1);
        $this->styleService = $styleService;
    }


    public function stlOrd()
    {
        $this->styleService->styleOrcSyn();
        $this->orderDataSyn();
    }

    public function orderDataSyn()
    {
        $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        try {

            /*$getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'pcd as PCD', 'res_id as RES_ID')
                ->get();*/

            $getOrcOrder = DB::connection('oracle')
                    ->table('mbm_order')
                    ->select('erp_id')
                    ->whereNotNull('erp_id')
                    ->pluck('erp_id');

            $getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'pcd as PCD', 'res_id as RES_ID')
                ->whereNotIn('order_id', $getOrcOrder)
                ->get();
            
            $oracleDB = oracle_db();
            foreach ($getOrder as $key => $order) {
                if (!isset($getOrcOrder[$order->ERP_ID])) {
                    $stlId = $order->stl_id;
                    $getOrcSty = DB::connection('oracle')
                        ->table('style_information')
                        ->where('ERP_ID', $stlId)
                        ->first();

                    if ($getOrcSty != null) {
                        $order->MON = date('M', strtotime('2022-' . $order->MON . '-01'));
                        $order->YR = date('y', strtotime($order->YR . '-01-01'));
                        $order->COMPANY = $unit[$order->COMPANY]['hr_unit_short_name'];
                        $order->BYR = $getOrcSty->byr;
                        $order->BR1 = $getOrcSty->byr_style;
                        $order->GDES = $getOrcSty->stl_dsc;
                        $order->INPUTDT = date("Y-m-d");
                        $order->AUTO_CODE = $getOrcSty->auto_code;
                        unset($order->stl_id);
                        $order = (array)$order;
                        if ($oracleDB
                            ->table('mbm_order')
                            ->where('ERP_ID', $order['ERP_ID'])->exists()
                        ) {
                            $erp_data = $oracleDB
                                ->table('mbm_order')
                                ->where('ERP_ID', $order['ERP_ID'])->update($order);
                        } else {
                            $erp_data = DB::connection('oracle')
                                ->table('mbm_order')->insert($order);
                        }
                    }
                }
            }
            return "success";
        } catch (\Exception $e) {
            DB::table('error')->insert(['msg'=> 'Oracle order Create auto issue '.$orderId.' '.$e->getMessage()]);
            return 'error';
        }
    }
}
