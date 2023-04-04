<?php

namespace App\Models\Merch;

use App\Models\Merch\Article;
use App\Models\Merch\Composition;
use App\Models\Merch\Construction;
use App\Models\Merch\McatItem;
use App\Models\Merch\OrderBomCostingBooking;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\Model;
use DB;

class OrderBomCostingBooking extends Model
{
	// public $with = ['cat_item', 'article', 'construction', 'composition', 'supplier'];
    protected $table= 'mr_order_bom_costing_booking';
    public $timestamps= false;
    protected $guarded = [];

    public function cat_item()
    {
        return $this->belongsTo(McatItem::class, 'mr_cat_item_id', 'id');
    }
    public function article()
    {
        return $this->belongsTo(Article::class, 'mr_article_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'mr_supplier_sup_id', 'sup_id');
    }

    public static function getOrderBomOrderIdWiseSelectItemIdName($orderId)
    {
    	return OrderBomCostingBooking::where('order_id', $orderId)
    	->get();
    }

    public function category()
	{
	    return $this->belongsTo('App\Models\Merch\MainCategory', 'mr_material_category_mcat_id', 'mcat_id');
	}

	public function item()
	{
	    return $this->belongsTo('App\Models\Merch\McatItem', 'mr_cat_item_id', 'id');
	}

	public function composition()
	{
	    return $this->belongsTo('App\Models\Merch\Composition', 'mr_composition_id', 'id');
	}


	public function construction()
	{
	    return $this->belongsTo('App\Models\Merch\Construction', 'mr_construction_id', 'id');
	}

	  // public function order_bom_placement()
	  // {
	  // 	return $this->hasMany('App\Models\Merch\OrdBomPlacement', ['order_id', 'mr_cat_item_id'], ['order_id', 'item_id']);
	  // }

	public static function getOrderWiseItem($orderId, $selectedField)
    {
        $query = DB::table('mr_order_bom_costing_booking')
        ->where('order_id', $orderId);
        if($selectedField != 'all'){
            $query->select($selectedField);
        }
        return $query->get();
    }

    public static function getOrderIdWiseOrderBOM($ordId)
    {
        return DB::table('mr_order_bom_costing_booking')
			->select('id', 'mr_style_stl_id', 'mr_material_category_mcat_id AS mcat_id', 'mr_cat_item_id', 'item_description', 'clr_id', 'size', 'mr_supplier_sup_id', 'mr_article_id','thread_brand', 'uom', 'consumption', 'bom_term', 'precost_fob', 'precost_lc', 'precost_freight', 'precost_unit_price', 'extra_percent', DB::raw('(consumption/100)*extra_percent AS qty'), DB::raw('((consumption/100)*extra_percent)+consumption AS total'), 'sl', 'depends_on', 'order_id', 'stl_bom_id','garments_qty', 'garment_size', 'tex_count', 'booking_status', 'zipper_type')
			->where('order_id', $ordId)
			->orderBy('sl', 'asc')
			->get();
    }
}
