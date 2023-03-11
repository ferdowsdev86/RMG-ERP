<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountClass extends Model
{
    use SoftDeletes;
	protected $table = 'pms.account_classes';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'name',
        'desc',
        'is_debit_positive',
        'is_credit_positive',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function accountGroups()
    {
        return $this->hasMany(AccountGroup::class);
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
