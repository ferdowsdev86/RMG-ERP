<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StoreInventoryRequisitionDetails extends Model
{
	protected $table = 'mbm_store_inventory.st_requisition_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function checkRequisitionDetails($value, $reqId)
    {
        $query = StoreInventoryRequisitionDetails::where('requisition_id', $reqId)
            ->where('item_id', $value['item_id']);
        if($value['clr_id'] != null){
            $query->where('clr_id', $value['clr_id']);
        }
        if($value['size_id'] != null){
            $query->where('size_id', $value['size_id']);
        }
        if($value['shade_id'] != null){
            $query->where('shade_id', $value['shade_id']);
        }
        if($value['brand_id'] != null){
            $query->where('brand_id', $value['brand_id']);
        }
        if($value['tex_id'] != null){
            $query->where('tex_id', $value['tex_id']);
        }
        if($value['tape_id'] != null){
            $query->where('tape_id', $value['tape_id']);
        }
        if($value['size_length'] != null){
            $query->where('size_length', $value['size_length']);
        }
        $req = $query->first();
        return $req;
    }
}
