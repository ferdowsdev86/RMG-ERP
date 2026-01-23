<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\PmsModels\SupplierRatings;
use App\Models\PmsModels\SupplierPayment as SupplierPaymentPMS;
use App\Models\PmsModels\SupplierPaymentTerm as SupplierPaymentTermPMS;
use App\Models\PmsModels\SupplierLedgers;
use App\Models\PmsModels\Quotations;
use App\Models\PmsModels\SupplierContactPerson;
use App\Models\PmsModels\SupplierLog;
use App\Models\PmsModels\SupplierAddress as SupplierAddressPMS;
use App\Models\PmsModels\SupplierBankAccount as SupplierBankAccountPMS;
use App\Models\PmsModels\Product;
use DB;

class Supplier extends Model
{
    use LogsActivity;

    protected $table = 'mr_supplier';
    public $timestamps = true;

    protected $primaryKey = 'sup_id';

    protected $guarded = [];

    protected static $logName = 'mr_supplier';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['sup_id', 'cnt_id', 'sup_name', 'sup_code', 'sup_email', 'sup_address', 'sup_type', 'unit_id', 'tenor_day', 'phone', 'mobile', 'email', 'tin', 'trade', 'bin', 'vat', 'website', 'owner_name', 'owner_nid', 'owner_contact', 'others', 'authorization'];
    // protected $appends = ['supplier'];

    public $nameColumn = 'sup_name';
    public function setColumnNames($nameColumn='sup_name')
    {
        $this->nameColumn = $nameColumn;
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public static function checkExistSupplier($data)
    {
        return DB::table('mr_supplier')
            ->where('cnt_id', $data['cnt_id'])
            ->where('sup_name', $data['sup_name'])
            ->where('sup_address', $data['sup_address'])
            ->first();
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'pms.products_supplier', 'supplier_id', 'product_id');
    }

    public function SupplierRatings()
    {
        return $this->hasMany(SupplierRatings::class, 'supplier_id', 'sup_id');
    }

    public function relPayments()
    {
        return $this->hasMany(SupplierPaymentPMS::class, 'supplier_id','sup_id');
    }

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'sup_id')->where('supplier_type', 2);
    }

    public function supplierClosingBalance()
    {
        return $this->hasOne(SupplierLedgers::class, 'supplier_id', 'sup_id')->orderBy('id', 'desc');
    }

    public function relQuotations()
    {
        return $this->hasMany(Quotations::class, 'supplier_id','sup_id');
    }

    public function relPaymentTerms()
    {
        return $this->hasMany(SupplierPaymentTermPMS::class, 'supplier_id','sup_id');
    }

    public function addresses()
    {
        return $this->hasMany(SupplierAddressPMS::class,'mr_supplier_id','sup_id');
    }

    public function bankAccount()
    {
        return $this->hasOne(SupplierBankAccountPMS::class);
    }

    public function contactPersons()
    {
        return $this->hasMany(SupplierContactPerson::class,'supplier_id','sup_id');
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
        return $this->hasMany(\App\Models\PmsModels\SupplierCurrency::class, 'supplier_id', 'sup_id');
    }

    public function purchaseOrderEntries()
    {
        return $this->hasMany(\App\Models\PmsModels\Purchase\PurchaseOrderEntry::class, 'supplier_id', 'sup_id');
    }

    public function assetCostingEntries()
    {
        return $this->hasMany(\App\Models\FixedAssets\AssetCostingEntry::class, 'supplier_id', 'sup_id');
    }

//    public function getSupplierAttribute($value)
//    {
//        return $this->sup_code . ' | ' . $this->sup_name;
//    }


}
