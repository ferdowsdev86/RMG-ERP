<?php

namespace App\Models\PmsModels;

use App\Models\PmsModels\Purchase\PurchaseOrder;
use Illuminate\Database\Eloquent\Model;
use \App\Models\PmsModels\Rfp\RequestProposal;
use App\Models\Merch\Supplier;
use Auth;

class Quotations extends Model
{
    const REFNO=100;

    protected $table='pms.quotations';

    protected $fillable = [
        'supplier_id',
        'request_proposal_id',
        'reference_no',
        'quotation_date',
        'exchange_rate_id',
        'total_price',
        'discount',
        'vat',
        'tax_percentage',
        'tax',
        'gross_price',
        'status',
        'type',
        'is_approved',
        'is_po_generate',
        'remarks',
        'note',
        'delivery_date',
        'quotation_file',
        'supplier_payment_terms_id',
        'is_service',
        'pm_user_id',
        'pm_approved',
        'tpm_user_id',
        'pm_approved_date',
        'tpm_approved_date',
        'management_remarks',
        'created_by',
        'updated_by'
    ];

    public function relSuppliers()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'sup_id');
        return $this->belongsTo(Suppliers::class, 'supplier_id', 'id');
    }

    public function relSupplierPaymentTerm()
    {
        return $this->belongsTo(SupplierPaymentTerm::class, 'supplier_payment_terms_id', 'id');
    }

    public function paymentTerms()
    {
        return $this->hasMany(SupplierPaymentTerm::class, 'supplier_id', 'supplier_id');
    }

    public function relRequestProposal()
    {
        return $this->belongsTo(RequestProposal::class, 'request_proposal_id', 'id');
    }

    public function exchangeRate()
    {
        return $this->belongsTo(\App\Models\PmsModels\Accounts\ExchangeRate::class);
    }

    public function relQuotationItems(){
        return $this->hasMany(QuotationsItems::class,'quotation_id','id');
    }

    public function relSelfQuotationSupplierByProposalId(){
        return $this->hasMany(Quotations::class,'request_proposal_id','request_proposal_id');
    }

    public function relUsersList()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function relPurchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class, 'quotation_id', 'id');
    }

    public function creator()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function editor()
    {
        return $this->hasOne(\App\User::class, 'id', 'updated_by');
    }
    public function project_manager()
    {
        return $this->hasOne(\App\User::class, 'id', 'pm_user_id');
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
