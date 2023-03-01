<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
	protected $table = 'pms.entries';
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
        'is_reviewed',
        'is_assessed',
        'is_approved',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function items()
    {
        return $this->hasMany(EntryItem::class);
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
