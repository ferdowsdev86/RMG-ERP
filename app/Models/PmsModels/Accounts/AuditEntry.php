<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use App\Models\Hr\Unit;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\BillTracking\BillReceive;
use App\Models\Currency;
use App\Models\PmsModels\Accounts\Currency as CurrencyPMS;
use App\Models\PmsModels\EmployeeLedger;
class AuditEntry extends Model
{
	protected $table = 'pms.audit_entries';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'code',
        'fiscal_year_id',
        'entry_type_id',
        'tag_id',
        'number',
        'date',
        'time',
        'exchange_rate_id',
        'debit',
        'credit',
        'is_advance',
        'advance_category_id',
        'notes',
        'is_manual',
        'is_reversed',
        'prepared_by',
        'is_reviewed',
        'reviewed_by',
        'is_assessed',
        'assessed_by',
        'is_approved',
        'approved_by',
        'deleted_at',
        'source_point',
        'show_json_data',
        'json_details',
        'subject_id',
        'subject_type',
        'meta',
        'unit_id',
        'random_code',
        'compliance_status'
    ];

    const MD_SIR_COA = 925;

    public static $md_sir_cost_centre = [
        211, 212, 213, 214, 215
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'json_details' => 'array',
        'meta' => 'array'
    ];

    public function currency()
    {
        return $this->belongsTo(CurrencyPMS::class, 'currency_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }

    public function supplierLedger()
    {
        return $this->belongsTo(SupplierLedgers::class, 'id', 'entry_id');
    }

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'entry_id', 'id');
    }

    public function employeeLedger()
    {
        return $this->belongsTo(EmployeeLedger::class, 'id', 'entry_id');
    }

    public function items()
    {
        return $this->hasMany(AuditEntryItem::class, 'entry_id', 'id');
    }

    public function fiscalYear()
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function entryType()
    {
        return $this->belongsTo(EntryType::class);
    }

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }

    public function purchaseOrder()
    {
        return $this->hasOne(\App\Models\PmsModels\Purchase\PurchaseOrderEntry::class);
    }

    public function advanceCategory()
    {
        return $this->hasOne(AdvanceCategory::class, 'id', 'advance_category_id');
    }

    public function exchangeRate()
    {
        return $this->belongsTo(ExchangeRate::class);
    }

    public function chequeBookPageEntry()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChequeBookPageEntry::class, 'entry_id', 'id');
    }

    public function preparedBy(){
        return $this->hasOne(\App\User::class, 'id', 'prepared_by');
    }

    public function updatedBy(){
        return $this->hasOne(\App\User::class, 'id', 'updated_by');
    }

    public function reviewedBy(){
        return $this->hasOne(\App\User::class, 'id', 'reviewed_by');
    }

    public function assessedBy(){
        return $this->hasOne(\App\User::class, 'id', 'assessed_by');
    }

    public function approvedBy(){
        return $this->hasOne(\App\User::class, 'id', 'approved_by');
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
