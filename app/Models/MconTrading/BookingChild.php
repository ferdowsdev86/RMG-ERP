<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Product;
class BookingChild extends Model
{
	protected $table = 'mcontrading.booking_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'booking_id', 'product_id', 'quantity', 'created_at', 'updated_at'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function product(){
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
