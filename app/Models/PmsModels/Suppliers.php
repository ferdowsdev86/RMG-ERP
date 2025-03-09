<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Suppliers extends Model
{
    protected $table = 'pms.suppliers';
    use SoftDeletes;
    CONST ACTIVE='Active';
    CONST INACTIVE='Inactive';
    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'mobile_no',
        'tin',
        'trade',
        'bin',
        'vat',
        'website',
        'owner_name',
        'owner_nid',
        'owner_photo',
        'owner_email',
        'owner_contact_no',
        'auth_person_letter',

        'payable_account_id',
        'payable_purchase_id',
        'payable_discount_id',
        'advance_account_id',

        'term_condition',
        'deletable',
        'status',
        'fcl',
        'approved_by',
        'created_by',
        'updated_by'
    ];

    public $nameColumn = 'name';
    public function setColumnNames($nameColumn='name')
    {
        $this->nameColumn = $nameColumn;
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'pms.products_supplier', 'supplier_id', 'product_id');
    }

    public function SupplierRatings()
    {
        return $this->hasMany(SupplierRatings::class, 'supplier_id', 'id');
    }


    public function relPayments()
    {
        return $this->hasMany(SupplierPayment::class, 'supplier_id','id');
    }

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'id')->where('supplier_type', 2);
    }

    public function supplierClosingBalance()
    {
        return $this->hasOne(SupplierLedgers::class, 'supplier_id', 'id')->orderBy('id', 'desc');
    }

    public function relQuotations()
    {
        return $this->hasMany(Quotations::class, 'supplier_id','id');
    }

    public function relPaymentTerms()
    {
        return $this->hasMany(SupplierPaymentTerm::class, 'supplier_id','id');
    }

    public function addresses()
    {
        return $this->hasMany(SupplierAddress::class,'supplier_id','id');
    }

    public function bankAccount()
    {
        return $this->hasOne(SupplierBankAccount::class);
    }

    public function contactPersons()
    {
        return $this->hasMany(SupplierContactPerson::class,'supplier_id','id');
    }

    public function logs(){
        return $this->hasMany(SupplierLog::class);
    }

    public function payableAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'payable_account_id');
    }

    public function payableAccountProject()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'payable_account_id_project');
    }

    public function payablePurchaseAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'payable_purchase_id');
    }

    public function payableDiscountAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'payable_discount_id');
    }

    public function advanceAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'advance_account_id');
    }
    public function advanceAccountProject()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'advance_account_id_project');
    }

    public function currencies()
    {
        return $this->belongsToMany(\App\Models\PmsModels\Accounts\Currency::class, 'pms.supplier_currencies', 'supplier_id', 'currency_id');
    }

    public function suppleierCurrencies()
    {
        return $this->hasMany(SupplierCurrency::class, 'supplier_id', 'id');
    }

    public function purchaseOrderEntries()
    {
        return $this->hasMany(\App\Models\PmsModels\Purchase\PurchaseOrderEntry::class, 'supplier_id', 'id');
    }

    public function assetCostingEntries()
    {
        return $this->hasMany(\App\Models\FixedAssets\AssetCostingEntry::class, 'supplier_id', 'id');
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
