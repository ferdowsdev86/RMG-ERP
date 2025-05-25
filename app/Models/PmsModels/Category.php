<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    protected $table = 'pms.categories';
    use SoftDeletes;
    protected $fillable = [
        'code',
        'name',
        'parent_id',
        'type',

        'is_fixed_asset',
        'is_cwip',
        'depreciation_rate',

        'inventory_account_id',
        'cwip_asset_account_id',
        'cogs_account_id',
        'inventory_adjustments_account_id',

        'sales_account_id',
        'depreciation_cost_account_id',
        'depreciation_disposal_account_id',
        'unit_id'
    ];

    public function subCategory()
    {
        return $this->hasMany(\App\Models\PmsModels\Category::class, 'parent_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(\App\Models\PmsModels\Category::class, 'parent_id', 'id');
    }

    public function attributes()
    {
        return $this->hasMany(CategoryAttribute::class,'category_id','id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }

    public function department()
    {
        return $this->belongsToMany(\App\Models\Hr\Department::class, 'pms.categories_department','category_id', 'hr_department_id');
    }

    public function departmentsList()
    {
        return $this->hasMany(CategoryDepartment::class, 'category_id', 'id');
    }

    public function relUser()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function faqs()
    {
        return $this->hasMany(\App\Models\PmsModels\Grn\Faq::class);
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

    public function fixedAssetLocations()
    {
        return $this->hasMany(\App\Models\FixedAssets\FixedAssetLocation::class);
    }

    public function depreciationCostAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'depreciation_cost_account_id');
    }

    public function depreciationDisposalAccount()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\ChartOfAccount::class, 'id', 'depreciation_disposal_account_id');
    }
}
