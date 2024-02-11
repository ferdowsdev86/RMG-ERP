<?php

namespace App\Models\PmsModels\Purchase;

use App\Models\Inventory\MrCatItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;

class PurchaseOrderItem extends Model
{
    use SoftDeletes;
    protected $table='pms.purchase_order_items';
    protected $fillable = [
        'po_id',
        'product_id',
        'estimate_unit_price',
        'unit_price',
        'qty',
        'estimate_sub_total_price',
        'sub_total_price',
        'discount',
        'vat',
        'estimate_total_price',
        'total_price',
        'coa_type',
        'inventory_account_id',
        'cwip_asset_account_id',
        'replaced_product_id'
    ];

    public function relPurchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id', 'id');
    }

    public function relProduct()
    {
        return $this->belongsTo(\App\Models\PmsModels\Product::class, 'product_id', 'id');
    }

    public function relMaterial()
    {
        return $this->belongsTo(MrCatItem::class, 'product_id', 'id');
    }

    public function relReceiveProduct(){
        return $this->hasMany(GoodsReceivedItem::class,'product_id','product_id');
    }

    public function inventory_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'inventory_account_id','id');
    }

    public function cwip_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'cwip_asset_account_id','id');
    }
}
