<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CostCentre extends Model
{   
    use SoftDeletes;

	protected $table = 'cost_centres';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'company_id',
        'hr_unit_id',
        'hr_department_id',
        'code',
        'name',
        'phone',
        'email',
        'address',
        'logo',
        'banner',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function unit()
    {
        return $this->belongsTo('App\Models\Hr\Unit', 'hr_unit_id', 'hr_unit_id');
    }
    
    public function department()
    {
        return $this->hasOne('App\Models\Hr\Department', 'hr_department_id', 'hr_department_id');
    }


    public function entryItems()
    {
        return $this->hasMany(EntryItem::class);
    }

    public function users()
    {
        return $this->hasMany(\App\User::class);
    }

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
