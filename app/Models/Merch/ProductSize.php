<?php

namespace App\Models\Merch;

use App\Models\Merch\ProductSize;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use DB;

class ProductSize extends Model
{
    use SoftDeletes, LogsActivity;
    protected $table= 'mr_product_size';
    protected $fillable = ['mr_product_size_group_id', 'mr_product_pallete_name', 'mr_product_size_serial'];
    public $timestamps= true;

    protected static $logName = 'mr_product_size';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['mr_product_size_group_id','mr_product_pallete_name','mr_product_size_serial'];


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

    public static function getPalleteNameSizeGroupIdWise($sizeGroupId, $value)
    {
    	return ProductSize::select('mr_product_pallete_name')->where('mr_product_size_group_id', $sizeGroupId)
    	 ->where('mr_product_pallete_name', 'LIKE', '%'. $value .'%')
    	->get();
    }

	public static function getProductSizeGroupIdWiseInfo($sizeId)
    {
    	return DB::table('mr_product_size')
            ->select('mr_product_size.*', DB::raw("'0' as value"))
            ->where('mr_product_size_group_id', $sizeId)
            ->orderBy('mr_product_size_serial', 'asc')
            ->get();
    }    
}
