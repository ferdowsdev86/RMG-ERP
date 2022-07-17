<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class BTBMaster extends Model
{
	protected $table = 'mbmcomm.btb_master';
	protected $primaryKey = 'id';
    protected $fillable = [
        'file_id', 'lc_status', 'bank_id', 'lc_number', 'lc_date', 'mr_cat_item_id', 'mr_supplier_id', 'lc_currency',
        'lc_period', 'from_date_id', 'interest_type', 'lc_type_id', 'supplier_period', 'bbk_reference_no',
        'remarks', 'cancel_amount', 'cancel_date', 'close_date', 'lc_open_charge', 'stamp_charge', 
        'credit_report_charge', 'vat_on_credit_report_charge', 'lc_clause_charge', 'dc_amendment_charge',
        'minimum_charge', 'total_amend_amount', 'created_by', 'updated_by'

    ];

    public function btb_child()
    {
        return $this->belongsToMany(CmPiMaster::class,'mbmcomm.btb_child','btb_master_id','cm_pi_master_id','id','id')
        ->withPivot('id', 'amend_no', 'amend_date', 'amend_value', 'amend_reason', 
        'amount', 'exchange_rate', 'credit_report', 'currency_id', 'marine_cover_no', 'marine_cover_date',
        'lca_no', 'last_ship_date', 'expiry_date', 'created_by', 'update_by')
        ->withTimestamps(); 
    }

    public function has_btb_child()
    {
        return $this->hasMany(BTBChild::class,'btb_master_id','id');
    }

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logAttributes = ['file_id', 'lc_status', 'bank_id', 'lc_number', 'lc_date', 'mr_cat_item_id', 'mr_supplier_id', 'lc_currency',
    'lc_period','total_amend_amount'];
    protected static $logName = 'btb_entry';
    protected static $logOnlyDirty = true;

}
