<?php

namespace App\Repository\Merch;

use App\Models\Merch\MrTnaAction;
use App\Models\Merch\OrderBomOtherCosting;
use DB;
use Illuminate\Support\Collection;

class OrderRepository
{
    public function tnaBomStore($orderId)
    {
        MrTnaAction::where([
            'tna_action_id'=>$orderId,'tna_action_type'=>2,'mr_tna_library_id'=>2
        ])->update([
            'tna_action_date' => date('Y-m-d'),
            'updated_by' => auth()->user()->id,
        ]);
    }

    public function tnaCostingStore($orderId)
    {
        MrTnaAction::where([
            'tna_action_id'=>$orderId,'tna_action_type'=>2,'mr_tna_library_id'=>3 //'tna_action_type'=>2 means order tna,'mr_tna_library_id'=>3 means order costing tna library
        ])->update([
            'tna_action_date' => date('Y-m-d'),
            'updated_by' => auth()->user()->id,
        ]);
    }

    public function bomNcostStore($bomNcost)
    {
        $chunk = collect($bomNcost)->chunk(20);
        foreach ($chunk as $key => $n) {        
            DB::table('mr_order_bom_costing_booking')->insertOrIgnore(collect($n)->toArray());
        }
    }

    public function oprNCostStore($oprNcost)
    {
        DB::table('mr_order_operation_n_cost')->insertOrIgnore($oprNcost);
    }

    public function orderOtherCostStore($otherCost, $orderId)
    {
        OrderBomOtherCosting::updateOrCreate(
            [
                "mr_order_entry_order_id" => $orderId
            ],
            $otherCost
        );
    }

    public function removeSingleCosting($id, $orderId)
    {
        DB::table('mr_order_bom_costing_booking')
            ->where('order_id', $orderId)
            ->whereIn('id', $id)
            ->delete();
    }

    public function styleIdWisePendingOrderId($stlId)
    {
        return DB::table('mr_order_entry')
            ->select('order_id')
            ->where('mr_style_stl_id', $stlId)
            ->where('costing_status', 0)
            ->pluck('order_id')
            ->toArray();
    }

}
