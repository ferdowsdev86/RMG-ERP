<?php
namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
class MrPurchaseOrder extends Model
{
	protected $table = 'mr_purchase_order';
	protected $primaryKey = 'po_id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    
    public function mr_order(){
        return $this->belongsTo(OrderEntry::class, 'mr_order_entry_order_id', 'order_id');
    }
}
