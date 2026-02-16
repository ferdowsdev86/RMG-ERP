<?php

namespace App\Models\Merch;

use App\Models\Merch\MainCategory;
use App\Models\Merch\OrderBomCostingBooking;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\Merch\MrMaterialSubCategory;
use App\Models\Merch\ColorAttribute;
use App\Models\Merch\SizeAttribute;
use DB;

class McatItem extends Model 
{
	use LogsActivity;
	// public $with = ['item_placement', 'mr_material_category'];
    protected $table= 'mr_cat_item';
    protected $guarded = [];  
    public $timestamps= true;

	protected static $logName = 'mr_cat_item';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['mcat_id','item_name','item_code','dependent_on','mr_material_sub_cat_id','description','tab_index','debit_account'];

	const ITEM_FABRIC = 23;
	const ITEM_POCKETING = 24;
	const ITEM_INTERLINING = 58;

	protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public function item_placement()
	{
		return $this->belongsTo('App\Models\Merch\ItemPlacement', 'item_id', 'id');
	}	

	public function size_attr(){
		return $this->belongsTo(SizeAttribute::class, 'size_attribute_id', 'id');
	}

	public function color_attr(){
		return $this->belongsTo(ColorAttribute::class, 'color_attribute_id', 'id');
	}
		
	public function inventoryAccount()
	{
		return $this->belongsTo(ChartOfAccount::class, 'inventory_account_id', 'id');
	}

	public function CWIPAccount()
	{
		return $this->belongsTo(ChartOfAccount::class, 'cwip_asset_account_id', 'id');
	}

	public function expenseAccount()
	{
		return $this->belongsTo(ChartOfAccount::class, 'expense_account_id', 'id');
	}

	public function assetAccount()
	{
		return $this->belongsTo(ChartOfAccount::class, 'asset_account_id', 'id');
	}

	public function assetAccDepAccount()
	{
		return $this->belongsTo(ChartOfAccount::class, 'asset_acc_dep_account_id', 'id');
	}

	public function assetDepExpAccount()
	{
		return $this->belongsTo(ChartOfAccount::class, 'asset_dep_exp_account_id', 'id');
	}

	public function OrderBomCostingBooking()
	{
		return $this->hasMany(OrderBomCostingBooking::class);
	}

	public function mr_material_category()
	{
		return $this->hasOne(MainCategory::class, 'mcat_id', 'mcat_id');
	}

	public function mr_material_sub_category()
	{
		return $this->hasOne(MrMaterialSubCategory::class, 'msubcat_id', 'mr_material_sub_cat_id');
	}	

	public static function checkExistItem($data)
	{
		return McatItem::
		where('mcat_id', $data['mcat_id'])
		->where('item_name', $data['item_name'])
		// ->where('item_code', $data['item_code'])
		->first();
	}

	public static function getItemListItemIdsWise($ids)
	{
		return DB::table('mr_cat_item AS i')
            ->select('i.id','i.item_name','i.item_code', 'i.dependent_on')
            ->whereIn('i.id', $ids)
            ->get();
	}
}
