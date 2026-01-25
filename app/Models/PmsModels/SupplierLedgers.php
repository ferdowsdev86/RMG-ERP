<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\BankAccount;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\PmsModels\Accounts\AuditEntry;
use App\Models\PmsModels\Accounts\AuditEntryItem;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Merch\Supplier;
class SupplierLedgers extends Model
{
    use SoftDeletes;
	protected $table = 'pms.supplier_ledgers';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'supplier_id',
        'supplier_payment_id',
        'date',
        'opening_balance',
        'debit',
        'credit',
        'closing_balance',
        'payment_type',
        'payment_details',
        'notes',
        'bank_account_id',
        'supplier_type',
        'entry_id',
        'coa_id',
        'entry_item_id'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
    public function entry()
    {
        return $this->belongsTo(Entry::class,'entry_id','id');
    }

    public function items()
    {
        return $this->belongsTo(EntryItem::class,'entry_id','entry_id');
    }
    public function audit_entry()
    {
        return $this->belongsTo(AuditEntry::class,'entry_id','id');
    }

    public function audit_items()
    {
        return $this->belongsTo(AuditEntryItem::class,'entry_id','entry_id');
    }

    public function coa(){
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }

    public function relSupplierPayment()
    {
        return $this->hasOne(SupplierPayment::class, 'id', 'supplier_payment_id');
    }

    public function relSupplierBankAccounts()
    {
        return $this->belongsTo(BankAccount::class, 'id', 'bank_account_id');
    }

    public function exchangeRate(){
        return $this->belongsTo(\App\Models\PmsModels\Accounts\ExchangeRate::class);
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
