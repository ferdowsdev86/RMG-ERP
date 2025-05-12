<?php

namespace App\Models\PmsModels;

use App\Models\Inventory\MrCatItem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuotationsItems extends Model
{
    use SoftDeletes;
    protected $table='pms.quotations_items';

    protected $fillable = [
         'quotation_id',
         'product_id',
         'unit_price',
         'qty',
         'sub_total_price',
         'discount',
         'discount_amount',
         'vat_percentage',
         'vat',
         'total_price',
         'is_approved',
         'is_po_generate',
    ];

    public function relQuotation()
    {
        return $this->hasOne(Quotations::class, 'id', 'quotation_id');
    }

    public function relProduct()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
    public function mconTradingItems()
    {
        return $this->belongsTo(\App\Models\MconTrading\Product::class, 'product_id', 'id');
    }
    public function relMaterial()
    {
        return $this->belongsTo(MrCatItem::class, 'product_id', 'id');
    }
}
