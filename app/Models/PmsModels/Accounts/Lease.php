<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
	protected $table = 'pms.lease';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function setInterestInfoAttribute($value)
    {
        $this->attributes['interest_info'] = json_encode($value);
    }

    public function getInterestInfoAttribute($value)
    {
        return json_decode($value, true);
    }

    public function installments()
    {
        return $this->hasMany(LeaseInstallment::class,'lease_id','id');
    }
}
