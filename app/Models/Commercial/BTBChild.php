<?php

namespace App\Models\Commercial;

use App\Models\Currency;
use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;

class BTBChild extends Model
{
	protected $table = 'mbmcomm.btb_child';
	protected $primaryKey = 'id';
    protected $fillable = [
        'btb_master_id', 'amend_no', 'amend_date', 'amend_value', 'amend_reason','insurance_charge','lc_charge','lc_charge_date','lc_charge_exc_rate',
        'amount', 'exchange_rate', 'credit_report', 'currency_id', 'marine_cover_no', 'marine_cover_date','mc_code',
        'lca_no', 'last_ship_date', 'expiry_date', 'created_by', 'update_by'
    ];
    protected $with = ['currency'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function currency()
    {
        return $this->belongsTo(Currency::class,'currency_id','id');
    }

    public function amend_pi()
    {
        return $this->belongsToMany(CmPiMaster::class,'mbmcomm.btb_child_pi','btb_child_id','cm_pi_master_id','id','id')
        ->withPivot('id', 'btb_master_id', 'btb_child_id', 'cm_pi_master_id','total_pi_qty', 'total_pi_value')
        ->withTimestamps();
    }
    public function amend_insurance()
    {
        return $this->hasMany(BTBChildInsurance::class,'btb_child_id','id');
    }
}
