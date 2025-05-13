<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;
use App\Models\UOM;

class BookingMaster extends Model
{
	protected $table = 'mcontrading.booking_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'booking_id', 'unit_id', 'supplier_id', 'remarks', 'total_booking_qty', 'created_by', 'created_at', 'updated_at'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function supplier(){
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
    public function product()
    {
        return $this->hasMany(BookingChild::class, 'booking_id', 'id');
    }

    public function productUnit()
    {
        return $this->belongsTo(UOM::class, 'product_unit_id', 'id');
    }
    public function category(){
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function bookingChild(){
        return $this->hasMany(BookingChild::class, 'booking_id', 'id');
    }
}
