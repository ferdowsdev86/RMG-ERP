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
    
    public function mr_order()
    {
        return $this->belongsTo(OrderEntry::class, 'mr_order_entry_order_id', 'order_id');
    }

    public function po_color()
    {
        return $this->belongsTo(MaterialColor::class, 'clr_id', 'clr_id');
    }

    public function meta()
    {
        return $this->hasOne(MrPoMeta::class, 'po_id', 'po_id');
    }
}
