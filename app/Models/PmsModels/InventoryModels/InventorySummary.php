<?php

namespace App\Models\PmsModels\InventoryModels;

//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Warehouses as Warehouse;
class InventorySummary extends Model
{
    //use HasFactory;

    protected $table = 'pms.inventory_summaries';
    protected $fillable = [
        'category_id',
        'product_id',
        'unit_price',
        'qty',
        'buffer_inventory',
        'total_price',
        'status',
        'is_material'
    ];

    //relation between category and inventory summaries.
    public function relCategory()
    {
        return $this->belongsTo(\App\Models\PmsModels\Category::class, 'category_id', 'id');
    }

    //relation between product and inventory summaries.
    public function relProduct()
    {
        return $this->belongsTo(\App\Models\PmsModels\Product::class, 'product_id', 'id');
    }

    public function mconItem(){
        return $this->belongsTo(\App\Models\PmsModels\Product::class, 'product_id', 'id');
    }

    public function warehouse(){
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }

    //define static boot/register for created_by & updated_by
    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(\Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(\Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }

}
