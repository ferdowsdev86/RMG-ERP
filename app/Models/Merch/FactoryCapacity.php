<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;

class FactoryCapacity extends Model
{
	protected $table = 'factory_capacity';
	protected $primaryKey = 'id';
    protected $appends = ['month_name'];
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function getMonthNameAttribute()
    {
        $months = [];
        for ($i=0;$i < 12; $i++) { 
            $months[sprintf("%02d", $i+1)] = date('M',strtotime('January +'.$i.' Month'));
        }
        return $months[$this->month];
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class,'hr_unit_id','hr_unit_id');
    }
    public function created_by()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function updated_by()
    {
        return $this->belongsTo(User::class,'updated_by','id');
    }
}
