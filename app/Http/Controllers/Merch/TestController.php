<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use Rap2hpoutre\FastExcel\FastExcel;

class TestController extends Controller
{
    public function check()
    {
        return $this->bom_cost();
    }

    public function bom_cost($value='')
    {
        $d = DB::table('mr_order_bom_costing_booking')
            ->where('precost_req_qty', 0)
            ->where('precost_value', 0)
            ->where('precost_unit_price', '>', 0)
            ->get();
        
        $ordIds = array_column($d->toArray(), 'order_id');
        $ordIds = array_unique($ordIds);
        $order = DB::table('mr_order_entry')
                ->whereIn('order_id', $ordIds)
                ->where('order_qty', '>', 0)
                ->pluck('order_qty', 'order_id');
        
        foreach ($d as $key => $q) {
            $orderQty = $order[$q->order_id]??0;
            if($orderQty > 0){
                $pa = [];
                // $pa['id'] = $q->id;
                
                $extraQty = ($q->consumption * $q->extra_percent)/100;
                $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                
                $q->garments_qty = ($q->garments_qty == null || $q->garments_qty == 0) ?$orderQty:$q->garments_qty;
                $pa['precost_req_qty'] = number_format((float)$q->unit_consumption * $q->garments_qty, 4, '.', '');
                $q->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                $pa['garments_qty'] = $q->garments_qty;
                $pa['precost_value'] = number_format((float)$q->total * $pa['precost_req_qty'], 4, '.', '');

                DB::table('mr_order_bom_costing_booking')
                    ->where('id', $q->id)
                    ->update($pa);
            }
            
        }
    }

    public function totalFobCheckWash($value='')
    {
        $order = DB::table('mr_order_entry')
                ->where('bom_status', 1)
                ->get()
                ->groupBy('mr_style_stl_id', true);
        $styleInfo = DB::table('mr_style')
                    ->select('stl_id', 'stl_no')
                    ->pluck('stl_no', 'stl_id');
        
        $otherCosting = DB::table('mr_stl_bom_other_costing')->get()->keyBy('mr_style_stl_id');

        $operationCost = DB::table('mr_style_operation_n_cost')
                        ->select('mr_style_stl_id', DB::raw('SUM(unit_price) as price'))
                        ->where('opr_type', 2)
                        ->groupBy('mr_style_stl_id')
                        ->pluck('price', 'mr_style_stl_id');
        $getStlCost = DB::table('mr_stl_bom_n_costing')
                        ->get();

        $getStlCost = collect($getStlCost)->map(function($q){
                    $p = (object)[];
                    $p->mr_style_stl_id = $q->mr_style_stl_id;
                    $p->mcat_id = $q->mr_material_category_mcat_id != 1?2:$q->mr_material_category_mcat_id;
                    $extraQty = ($q->consumption * $q->extra_percent)/100;
                    $q->extra_qty = number_format((float)$extraQty, 4, '.', '');
                    $q->unit_consumption = number_format((float)$q->extra_qty + $q->consumption, 4, '.', '');
                    $p->total = number_format((float)($q->unit_consumption * $q->precost_unit_price), 4, '.', '');
                    return $p;
                });
        $getStlCost = collect($getStlCost)->groupBy('mr_style_stl_id', true)->map(function($q){
            return collect($q)->sum('total');
        });
        $data = [];
        foreach ($otherCosting as $key => $cost) {
            // dd($cost);
            if(isset($order[$cost->mr_style_stl_id]) && isset($styleInfo[$cost->mr_style_stl_id])){
                $checkFob = $cost->net_fob;
                $bomCost = $getStlCost[$cost->mr_style_stl_id]??0;
                $oprCost = $operationCost[$cost->mr_style_stl_id]??0;
                $totalCost = (float)$bomCost + (float)$oprCost + (float)($cost->testing_cost??0) + (float)($cost->cm??0) + (float)($cost->commercial_cost??0);
                $tCost = number_format((float)$totalCost, 2, '.', '');
                $cCost = number_format((float)$checkFob, 2, '.', '');
                if((float)$tCost != (float)$cCost){
                    $stlNo = $styleInfo[$cost->mr_style_stl_id]??'';
                    // $data[$cost->mr_style_stl_id] = $stlNo.' - '.$checkFob.' - '.$totalCost.' cm- '.$oprCost;
                    $data[] = array(
                        'Style Id' => $cost->mr_style_stl_id,
                        'Style Name' => $stlNo,
                        'List Fob' => $checkFob,
                        'Total Fob' => $totalCost,
                        'Operation Cost' => $oprCost
                    );
                }
            }
            
        }
        
        return (new FastExcel(collect($data)))->download('FOB missing.xlsx');
    }
}
