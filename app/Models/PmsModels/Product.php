<?php

namespace App\Models\PmsModels;

use App\User;
use App\Models\PmsModels\Brand;
use App\Models\PmsModels\CcAgCoa;
use App\Models\PmsModels\Category;
use App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;
use App\Models\PmsModels\ProductUnit;
use App\Models\PmsModels\ProductModel;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\RequisitionItem;
use App\Models\PmsModels\ProductAttribute;
use App\Models\FixedAssets\AssetCostingEntry;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\FixedAssets\DepreciationMethod;
use App\Models\FixedAssets\FixedAssetBatchItem;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\RequisitionDeliveryItem;
use App\Models\PmsModels\InventoryModels\InventoryDetails;
use App\Models\PmsModels\InventoryModels\InventorySummary;

class Product extends Model
{
    protected $table = 'pms.products';
    use SoftDeletes;
    protected $fillable = [
        'parent_id',

        'category_id',
        'brand_id',
        'product_unit_id',

        'sku',
        'name',
        'unit_price',
        'tax',

        'depreciation_method_id',
        'base_rate',
        'rate_multiplier',
        'depreciation_rate',
        'is_yearly',
        'years',
        'is_onetime',
        'is_service',
        'depreciation_start_date',
        'inventory_account_id',
        'cwip_asset_account_id',
        'cogs_account_id',
        'inventory_adjustments_account_id',
        'sales_account_id',
        'depreciation_cost_account_id',
        'depreciation_disposal_account_id',
        'supplier_check',
        'status',
        'created_by',
        'updated_by','asset_account_id', 'asset_acc_dep_account_id', 'asset_dep_exp_account_id', 'expense_account_id'
    ];

    protected $date = [
        'created_at', 'updated_at', 'deleted_at'
    ];

    public function mainAsset()
    {
        return $this->hasOne(Product::class, 'id', 'parent_id');
    }

    public function subAssets()
    {
        return $this->hasMany(Product::class, 'parent_id', 'id');
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'pms.products_supplier','product_id', 'supplier_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function productUnit()
    {
        return $this->belongsTo(ProductUnit::class, 'product_unit_id', 'id');
    }

    // public function models()
    // {
    //     return $this->hasMany(ProductModel::class);
    // }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class)->orderBy('serial_no', 'asc');
    }

    public function requisitionItem()
    {
        return $this->hasMany(RequisitionItem::class, 'product_id', 'id');
    }

    public function requisitionDeliveryItem()
    {
        return $this->hasMany(RequisitionDeliveryItem::class, 'product_id', 'id');
    }

    public function relInventorySummary()
    {
        return $this->hasOne(InventorySummary::class, 'product_id', 'id');
    }

    public function relInventoryDetails()
    {
        return $this->hasMany(InventoryDetails::class, 'product_id', 'id');
    }

    public function depreciationMethod()
    {
        return $this->belongsTo(\App\Models\FixedAssets\DepreciationMethod::class);
    }

    public function inventoryAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'inventory_account_id');
    }

    public function cogsAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'cogs_account_id');
    }

    public function inventoryAdjustmentsAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'inventory_adjustments_account_id');
    }

    public function salesAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'sales_account_id');
    }

    public function depreciationCostAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'depreciation_cost_account_id');
    }

    public function depreciationDisposalAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'depreciation_disposal_account_id');
    }

    public function creator()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function goodsReceivedItems()
    {
        return $this->hasMany(\App\Models\PmsModels\Grn\GoodsReceivedItem::class, 'product_id', 'id');
    }

    public function assetCostingEntries()
    {
        return $this->hasMany(\App\Models\FixedAssets\AssetCostingEntry::class);
    }

    public function fixedAssetBatchItems()
    {
        return $this->hasMany(\App\Models\FixedAssets\FixedAssetBatchItem::class, 'final_asset_id', 'id');
    }

    public function inventory_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'inventory_account_id','id');
    }

    public function cwip_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'cwip_asset_account_id','id');
    }
    public function expense_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'expense_account_id','id');
    }
    public function asset_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'asset_account_id','id');
    }
    public function asset_acc_dep_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'asset_acc_dep_account_id','id');
    }
    public function asset_dep_exp_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'asset_dep_exp_account_id','id');
    }

    public function cc_ag_coa()
    {
        return $this->hasMany(CcAgCoa::class, 'product_id', 'id');
    }

    public function stock(){
        return $this->belongsTo(InventorySummary::class, 'id', 'product_id');//InventoryDetails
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
