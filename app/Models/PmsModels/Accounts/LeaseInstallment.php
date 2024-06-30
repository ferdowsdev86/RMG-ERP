<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\Lease;

class LeaseInstallment extends Model
{
	protected $table = 'pms.lease_installments';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function lease()
    {
        return $this->belongsTo(Lease::class,'lease_id','id');
    }
}
