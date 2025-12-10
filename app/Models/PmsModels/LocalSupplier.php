<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LocalSupplier extends Model
{
    protected $table = 'pms.local_suppliers';
    protected $id = 'id';
    use SoftDeletes;
    protected $fillable = [
        'name',
        'contact_person',
        'contact_no',
        'category',
        'teritory',
        'address',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    protected $dates = [
        'created_at', 'updated_at', 'deleted_at'
    ];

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