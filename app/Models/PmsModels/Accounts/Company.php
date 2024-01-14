<?php

namespace App\Models\PmsModels\Accounts;

use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;

	protected $table = 'pms.companies';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'code',
        'name',
        'owner_name',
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

    public function costCentres()
    {
        return $this->hasMany(CostCentre::class);
    }
    public function units()
    {
        return $this->hasMany(Unit::class,'company_id','id')->where('hr_unit_id','<>',5);
    }

    public function fiscalYearClosings(){
        return $this->hasMany(FiscalYearClosing::class, 'company_id', 'id');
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
