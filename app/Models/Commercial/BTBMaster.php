<?php

namespace App\Models\Commercial;

use App\Models\Merch\McatItem;
use App\Models\Merch\Supplier;
use App\Models\MconTrading\Supplier as MConSupplier;

use App\Models\Commercial\CmFile;
use App\Models\Commercial\Setup\LcType;
use App\Models\GlobalSetting\Bank;
use App\Models\Commercial\BTBChild;
use App\Models\Commercial\FromDate;
use App\Models\GlobalSetting\Branch;
use App\Models\Commercial\BTBChildPI;
use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\InsuranceCompany;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\Currency;

class BTBMaster extends Model
{
	protected $table = 'mbmcomm.btb_master';
	protected $primaryKey = 'id';
    protected $fillable = [
        'file_id', 'lc_status', 'bank_id', 'lc_number', 'lc_date', 'mr_cat_id', 'mr_supplier_id', 'lc_currency',
        'lc_period', 'from_date_id', 'interest_type', 'lc_type_id', 'supplier_period', 'bbk_reference_no',
        'remarks', 'cancel_amount', 'cancel_date', 'close_date', 'lc_open_charge', 'stamp_charge',
        'credit_report_charge', 'vat_on_credit_report_charge', 'lc_clause_charge', 'dc_amendment_charge',
        'minimum_charge', 'total_amend_amount', 'created_by', 'updated_by','deleted_at','total_ic','total_lc_charge',
        // 'bl_date','airway_bl_date',
        'lc_opening_amount','bank_branch_id','insurance_company','insurance_company_address','insurance_company_id','from_port_id', 'to_port_id','btb_type','erq_status','epz_status','is_dummy'

    ];
    protected $appends = ['interest_text', 'bank_short_code', 'sup_name'];

    public function getInterestTextAttribute()
    {
        if($this->interest_type == 1){
            return 'With Interest';
        }else{
            return 'Without Interest';
        }
    }

    public function btb_child()
    {
        return $this->belongsToMany(CmPiMaster::class,'mbmcomm.btb_child','btb_master_id','cm_pi_master_id','id','id')
        ->withPivot('id', 'amend_no', 'amend_date', 'amend_value', 'amend_reason',
        'amount', 'exchange_rate', 'credit_report', 'currency_id', 'marine_cover_no', 'marine_cover_date',
        'lca_no', 'last_ship_date', 'expiry_date', 'created_by', 'update_by')
        ->withTimestamps();
    }

    public function getBankShortCodeAttribute()
    {
        return $this->bank->short_code;
    }

    public function getSupNameAttribute()
    {
        return @$this->supplier->sup_name;
    }

    public function has_btb_child()
    {
        return $this->hasMany(BTBChild::class,'btb_master_id','id')->orderBy('amend_no','asc');
    }
    public function has_btb_child_insurance()
    {
        return $this->hasMany(BTBChildInsurance::class,'btb_master_id','id')->orderBy('id','asc');
    }
    public function has_btb_child_pi()
    {
        return $this->hasMany(BTBChildPI::class,'btb_master_id','id');
    }

    public function file()
    {
        return $this->belongsTo(CmFile::class,'file_id','id');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','id');
    }
    public function bank_branch()
    {
        return $this->belongsTo(Branch::class,'bank_branch_id','id');
    }
    public function ins_comp()
    {
        return $this->belongsTo(InsuranceCompany::class,'insurance_company_id','id');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'mr_supplier_id','sup_id');
    }
    public function mcon_supplier()
    {
        return $this->belongsTo(MConSupplier::class,'mr_supplier_id','id');
    }
    public function from_date()
    {
        return $this->belongsTo(FromDate::class,'from_date_id','id');
    }
    public function lc_type()
    {
        return $this->belongsTo(LcType::class,'lc_type_id','id');
    }
    public function currency()
    {
        return $this->belongsTo(Currency::class,'lc_currency','id');
    }

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logAttributes = ['file_id', 'lc_status', 'bank_id', 'lc_number', 'lc_date', 'mr_cat_item_id', 'mr_supplier_id', 'lc_currency',
    'lc_period','total_amend_amount'];
    protected static $logName = 'btb_entry';
    protected static $logOnlyDirty = true;

}
