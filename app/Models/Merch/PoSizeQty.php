<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use DB;

class PoSizeQty extends Model
{
	protected $table = 'mr_po_size_qty';
	protected $primaryKey = 'id';
    protected $guarded = [];

    public static function getPoSizeQtyPoIdWise($poId, $select=null)
    {
    	$query = DB::table('mr_po_size_qty')
    	->where('po_id', $poId);
        if($select != null){
            $query->select($select);
        }
    	return $query->get();
    }

    public static function deletePoSizeQtyByPoId($poId)
    {
        return DB::table('mr_po_size_qty')
        ->where('po_id', $poId)
        ->delete();
    }
}
