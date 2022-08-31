<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class GarmentsType extends Model
{
    use LogsActivity;
    protected $table = "mr_garment_type";
    public $timestamps = true; 

    protected static $logName = 'mr_garment_type';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['gmt_id','prd_id','gmt_name','gmt_remarks'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = null;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public static function getProductTypeWiseGarmentTypeList($product_type)
    {
        $query = self::toBase()->select('gmt_id','gmt_name');
        if(isset($product_type)){
            if(is_array($product_type) && count($product_type) > 0)
            {
                $query->whereIn('prd_id',$product_type)->orderBy('prd_id','asc');
            }else{
                if(!is_array($product_type))
                {
                    $query->when($product_type != '',function($q) use ($product_type) {
                        $q->where('prd_id',$product_type);
                    });
                }
                
            }
        }
        return $query->orderBy('gmt_id','asc')->get();
    }
}
