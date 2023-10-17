<?php

namespace App\Models\Merch;

use App\Models\Merch\MainCategory;
use App\Models\Merch\OrderBomCostingBooking;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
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

	public function OrderBomCostingBooking()
	{
		return $this->hasMany(OrderBomCostingBooking::class);
	}

	public function mr_material_category()
	{
		return $this->hasOne(MainCategory::class, 'mcat_id', 'mcat_id');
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
