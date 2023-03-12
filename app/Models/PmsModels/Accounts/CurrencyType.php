<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class CurrencyType extends Model
{
	protected $table = 'pms.currency_types';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'name',
        'desc',
        'created_by',
        'updated_by',
        'deleted_at',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function currencies()
    {
        return $this->hasMany(Currency::class);
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
            }
        });
        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
            }
        });
    }
}
