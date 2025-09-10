<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdatePostCM extends Command
{
    protected $signature = 'update:post-cm';

    protected $description = 'Update POST CM';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $orders = DB::table('mr_order_entry as o')
        ->selectRaw('o.order_id, bom.cm, bom.post_cm, bom.id as bom_id')
        ->join('mbmcomm.export_child_po_info as po', 'o.order_id', '=', 'po.mr_order_entry_order_id')
        ->join('mbmcomm.export_master as e', 'po.export_master_id', '=', 'e.id')
        ->join('mr_order_bom_other_costing as bom', 'o.order_id', '=', 'bom.mr_order_entry_order_id')
        ->where('e.ex_factory_date', '>=', date('Y-01-01'))
        ->where('o.unit_id', '<>', 8)
        ->where('o.order_qty', '>', 0)
        ->where('bom.post_cm', '<=', 0)
        ->where('o.order_status', '<>', 'Completed')
        ->groupBy('o.order_id', 'bom.id')
        ->get();

        if(!$orders->isEmpty())
        {
            DB::beginTransaction();
            try {
                $orderIds = $orders->pluck('order_id')->unique()->toArray();

                $poBomNCosting = DB::table("mr_order_bom_costing_booking as bom")
                        ->whereIn("order_id", $orderIds)
                        ->get()->groupBy('order_id');

                $getPiData = DB::table('cm_pi_details as pd')
                        ->select('pd.id as pi_details_id', 'pd.pi_qty', 'pd.pi_value', 'pd.mr_order_bom_costing_booking_id as bom_id', 'pd.consumption', 'pd.uom', 'pm.pi_no', 'pm.id', 'pm.ref_pi_id')
                        ->leftJoin('cm_pi_master as pm', 'pd.pi_id', 'pm.id')
                        ->whereIn('pd.order_id', $orderIds)
                        ->where('pd.pi_value', '>', 0)
                        ->get();
                $getConePi = collect($getPiData)->where('uom', 8)->pluck('pi_details_id')->unique(); // 8 for cone
                $getConePiDetails = [];
                if(count($getConePi) > 0){
                    $getDetails = DB::table('cm_pi_size_details as psd')
                        ->select('psd.cm_pi_details_id', 'tc.length', 'psd.pi_price', 'pd.mr_order_bom_costing_booking_id as bom_id', 'psd.pi_unit_consumption as consumption', 'psd.pi_qty', DB::raw('psd.pi_price / tc.length as unit_price'), DB::raw('(psd.pi_price / tc.length) * psd.pi_unit_consumption as t_price'))
                        ->leftJoin('cm_pi_details as pd', 'psd.cm_pi_details_id', 'pd.id')
                        ->leftJoin('mr_tex_count as tc', 'psd.tex_id', 'tc.id')
                        ->whereIn('psd.cm_pi_details_id', $getConePi)
                        ->get();

                    $getConePiDetails = collect($getDetails)->groupBy('bom_id', true)
                        ->map(function($q, $bomKey){
                            $p = (object)[];
                            return [
                                'unit_price' => collect($q)->sum('unit_price')??0,
                                'total_price' => collect($q)->sum('t_price')??0,
                            ];
                        });

                }

                $piRefId = collect($getPiData)->pluck('ref_pi_id')->unique()->filter()->values();
                if(count($piRefId) > 0){
                    $getPiData = collect($getPiData)->whereNotIn('id', $piRefId)->all();
                }
                $getPI = collect($getPiData)->groupBy('bom_id', true);

                foreach ($orders as $key => &$order) {
                    $price_diff = [];
                    $orderBomCosting = $poBomNCosting[$order->order_id];
                    foreach ($orderBomCosting as $item) {
                        $q = collect($item)->toArray();
                        $extraQty = ($q['consumption'] * $q['extra_percent'])/100;
                        $unit_consumption = number_format((float)$extraQty + $q['consumption'], 4, '.', '');
                        $q['total_price'] = number_format((float)($unit_consumption * $q['precost_unit_price']), 4, '.', '');
                        $q['pi_consumption'] = isset($getPI[$q['id']])?$getPI[$q['id']]->avg('consumption'):0;
                        $q['pi_unit_price'] = 0;
                        $q['pi_total_price'] = 0;
                        if(isset($getPI[$q['id']])){
                            $piCount = count($getPI[$q['id']]);
                            $totalPrice = 0;
                            foreach ($getPI[$q['id']] as $key => $pi) {
                                $totalPrice += $pi->pi_qty > 0 ? ($pi->pi_value/$pi->pi_qty) : 0;
                            }

                            if($totalPrice > 0){
                                $q['pi_unit_price'] = number_format($totalPrice/$piCount, 4, '.', '');
                                if($q['pi_consumption'] > 0){
                                    $q['pi_total_price'] = number_format($q['pi_unit_price']*$q['pi_consumption'], 4, '.', '')??0;
                                }else{
                                    $q['pi_total_price'] = number_format($q['pi_unit_price'], 4, '.', '')??0;
                                }

                                if((int)collect($getPI[$q['id']])->pluck('uom')->first() == 16){
                                    $q['pi_total_price'] = number_format($q['pi_unit_price']/144, 4, '.', '')??0;
                                }
                                if((int)collect($getPI[$q['id']])->pluck('uom')->first() == 8){
                                    if(isset($getConePiDetails[$q['id']])){
                                        $q['pi_unit_price'] = number_format($getConePiDetails[$q['id']]['unit_price']??0, 4, '.', '')??0;
                                        $q['pi_total_price'] = number_format($getConePiDetails[$q['id']]['total_price']??0, 4, '.', '')??0;
                                    }
                                }
                            }
                        }
                        $q['post_price'] = $q['pi_total_price'];
                        $price_diff[] = round($q['total_price'] - $q['post_price'], 2);
                    }
                    $order->post_cm = $order->cm + array_sum($price_diff);
                    DB::table('mr_order_bom_other_costing')->where('id',$order->bom_id)->update(['post_cm' => $order->post_cm]);
                    DB::table('mr_order_entry')->where('order_id',$order->order_id)->update(['order_status'=> 'Completed']);
                }

                DB::commit();
            } catch (\Throwable $th) {
                DB::rollback();
                $this->error('Update Post CM Error Occurred: ' . $th->getMessage());
            }
        }
    }
}
