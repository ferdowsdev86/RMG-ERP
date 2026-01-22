<?php

namespace App\Models\PmsModels\Purchase;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Merch\Supplier;
class PurchaseOrderEntry extends Model
{
    use SoftDeletes;
    protected $table='pms.purchase_order_entries';
    protected $fillable = [
        'purchase_order_id',
        'type',
        'remarks',
        'entry_id',
    ];

    public function supplier()
    {
        return $this->hasOne(Supplier::class, 'sup_id', 'supplier_id');
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class,'purchase_order_id', 'id');
    }

    public function entry()
    {
        return $this->belongsTo(\App\Models\PmsModels\Accounts\Entry::class);
    }
}
