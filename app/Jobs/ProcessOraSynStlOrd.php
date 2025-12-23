<?php

namespace App\Jobs;

use App\Services\Merch\StyleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use DB;
use App\Models\Hr\Unit;

class ProcessOraSynStlOrd implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public $timeout=500;
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(StyleService $styleService)
    {
        $styleService->styleOrcSyn();
        $styleService->styleOrcSynUpdate();
        // $this->orderDataSyn();
        $this->orderDataSynUpdate();
        $this->orderDataSynDelete();
    }

    public function orderDataSyn()
    {
        $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        try {
            $oracleDB = oracle_db();
            $getOrcOrder = $oracleDB
                    ->table('mbm_order')
                    ->select('erp_id')
                    ->whereNotNull('erp_id')
                    ->pluck('erp_id');

            $getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'pcd as PCD', 'res_id as RES_ID')
                ->whereNotIn('order_id', $getOrcOrder)
                ->whereIn('order_type', [1,3])
                ->get();
            
            
            foreach ($getOrder as $key => $order) {
                if (!isset($getOrcOrder[$order->ERP_ID])) {
                    $stlId = $order->stl_id;
                    $getOrcSty = $oracleDB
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
                            $erp_data = $oracleDB
                                ->table('mbm_order')->insert($order);
                        }
                    }
                }
            }
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Create auto issue '.$e->getMessage()]);
            return 'error';
        }
    }

    public function orderDataSynUpdate()
    {
        $unit = Unit::orderBy('hr_unit_name','DESC')->get()->keyBy('hr_unit_id')->toArray();
        try {
            $oracleDB = oracle_db();
            $getOrder = DB::table('mr_order_entry')
                ->select('order_id as ERP_ID', 'mr_style_stl_id as stl_id', 'order_delivery_date as GDD', 'order_qty as QTY', 'order_code as MBM_ORDER', 'order_month as MON', 'order_year as YR', 'unit_id as COMPANY', 'prod_unit as COMPANY_PROD', 'pcd as PCD', 'res_id as RES_ID')
                ->where('order_year', '>', 2022)
                ->whereIn('order_type', [1,3])
                ->where('is_tba', '!=', 1)
                ->get();

            $getOrcOrder = $oracleDB
                    ->table('mbm_order')
                    // ->select('erp_id')
                    ->whereNotNull('erp_id')
                    ->get()
                    ->keyBy('erp_id');

            $getSty = $oracleDB
                    ->table('style_information')
                    ->whereNotNull('erp_id')
                    ->get()
                    ->keyBy('erp_id');
            // dd($getSty);
            if(count($getOrder) > 0){
                $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->whereIn('stl_id', array_unique(array_column($getOrder->toArray(), 'stl_id')))->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
                // $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
            }else{
                $getStl = DB::table('mr_style')->select('stl_smv', 'stl_id')->where('stl_smv', '>', 0)->pluck('stl_smv', 'stl_id');
            }
            $update = [];
            $insert = [];
            foreach ($getOrder as $key => $order) {
                // $order->MBM_ORDER = preg_replace('/[^A-Za-z0-9&\.\/-]/', '', $order->MBM_ORDER);
                $order->MBM_ORDER = preg_replace('/[^A-Za-z0-9&.\/()-]+/', '', $order->MBM_ORDER);
                $stlId = $order->stl_id;
                $getOrcSty = $getSty[$stlId]??null;
                $getErpSty = $getStl[$stlId]??null;
                if ($getOrcSty != null && $getErpSty != null) {
                    $order->MON = date('M', strtotime('2022-' . $order->MON . '-01'));
                    $order->YR = date('y', strtotime($order->YR . '-01-01'));
                    $order->COMPANY = $unit[$order->COMPANY]['hr_unit_short_name'];
                    $order->COMPANY_PROD = $unit[$order->COMPANY_PROD]['hr_unit_short_name']??$order->COMPANY;
                    $order->BYR = $getOrcSty->byr;
                    $order->BR1 = $getOrcSty->byr_style;
                    $order->GDES = $getOrcSty->stl_dsc;
                    $order->INPUTDT = date("Y-m-d");
                    $order->AUTO_CODE = $getOrcSty->auto_code;
                    unset($order->stl_id);
                
                    if (!isset($getOrcOrder[$order->ERP_ID])) {
                        $insert[] = (array) $order;
                    }elseif(isset($getOrcOrder[$order->ERP_ID])){
                        $oraOrd = $getOrcOrder[$order->ERP_ID];
                        
                        if($order->BYR != $oraOrd->byr || $order->BR1 != $oraOrd->br1 || $order->QTY != $oraOrd->qty || $order->MBM_ORDER != $oraOrd->mbm_order || $order->MON != $oraOrd->mon || $order->YR != $oraOrd->yr || $order->COMPANY != $oraOrd->company || $order->COMPANY_PROD != $oraOrd->company_prod || $order->AUTO_CODE != $oraOrd->auto_code || date('Y-m-d', strtotime($order->PCD)) != date('Y-m-d', strtotime($oraOrd->pcd)) || date('Y-m-d', strtotime($order->GDD)) != date('Y-m-d', strtotime($oraOrd->gdd))){
                            $update[] = $order;
                        }
                    }
                }
            }
            // dd($insert);
            if(count($insert) > 0){
                $chunk = collect($insert)->chunk(50);
                foreach ($chunk as $key => $n) {        
                    $oracleDB->table('mbm_order')->insert(collect($n)->toArray());
                }
            }
            $getUpdate = collect($update)->take(20);
            // dd($getUpdate);
            foreach ($getUpdate as $key => $value) {
                $value = (array) $value;
                $oracleDB
                ->table('mbm_order')
                ->where('erp_id', $value['ERP_ID'])
                ->update($value);
            }
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Update auto issue  '.$e->getMessage()]);
            return 'error';
        }
    }

    public function orderDataSynDelete()
    {
        try {
            $oracleDB = oracle_db();
            $getOrder = DB::table('mr_order_entry')
                ->select('order_id')
                ->where(function($query) {
                    $query->where('order_year', '>', 2022)
                        ->whereNotIn('order_type', [1, 3]);
                })
                ->orWhere('is_tba', 1)
                ->pluck('order_id');

            $getOrcOrder = $oracleDB
                    ->table('mbm_order')
                    ->select('mbm_order')
                    ->whereIn('erp_id', $getOrder)
                    ->pluck('mbm_order');
            if(count($getOrcOrder) > 0){
                $deleteOrder = json_encode($getOrcOrder);
                $getOrcOrder = $oracleDB
                    ->table('mbm_order')
                    ->whereIn('erp_id', $getOrder)
                    ->delete();
                    
                DB::table('error_ora_syn')->insert(['msg'=> 'sample order delete '.$deleteOrder]);
            }
            return "success";
        } catch (\Exception $e) {
            DB::table('error_ora_syn')->insert(['msg'=> 'Oracle order Update auto issue  '.$e->getMessage()]);
            return 'error';
        }
    }
}
