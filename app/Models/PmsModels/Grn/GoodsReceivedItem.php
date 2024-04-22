<?php

namespace App\Models\PmsModels\Grn;

use App\Models\PmsModels\Product;
use App\Models\Inventory\MrCatItem;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\PurchaseReturn;
use App\Models\PmsModels\Grn\ReturnChangeFaq;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsReceivedItem extends Model
{
    use SoftDeletes;
	protected $table = 'pms.goods_received_items';
	protected $primaryKey = 'id';
    protected $fillable = [
        'goods_received_note_id',
        'product_id',
        'unit_amount',
        'qty',
        'sub_total',
        'discount',
        'vat',
        'total_amount',
        'quality_ensure',
        'received_qty',
        'is_material'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];


    public function relGoodsReceivedNote()
    {
        return $this->belongsTo(GoodsReceivedNote::class, 'goods_received_note_id', 'id');
    }

    public function relPurchaseOrderReturns()
    {
        return $this->hasMany(PurchaseReturn::class, 'goods_received_item_id', 'id');
    }

    public function relProduct()
    {
        return $this->hasOne(Product::class, 'id', 'product_id');
    }
    public function relMaterial()
    {
        return $this->hasOne(MrCatItem::class, 'id', 'product_id');
    }

    public function relGoodsReceivedItemStockIn()
    {
        return $this->hasMany(GoodsReceivedItemStockIn::class, 'goods_received_item_id', 'id');
    }

    public function itemStockIn()
    {
        return $this->hasOne(GoodsReceivedItemStockIn::class, 'goods_received_item_id', 'id');
    }

    public function returnChangeFaq()
    {
        return $this->hasMany(ReturnChangeFaq::class, 'goods_received_item_id', 'id');
    }


}
