<?php

namespace App\Models\Commercial;

use App\Models\Currency;
use Illuminate\Database\Eloquent\Model;

class BTBChild extends Model
{
	protected $table = 'mbmcomm.btb_child';
	protected $primaryKey = 'id';
    protected $fillable = [
        'btb_master_id', 'cm_pi_master_id', 'amend_no', 'amend_date', 'amend_value', 'amend_reason', 
        'amount', 'exchange_rate', 'credit_report', 'currency_id', 'marine_cover_no', 'marine_cover_date',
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
}
