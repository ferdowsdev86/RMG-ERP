<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class GarmentsType extends Model
{
    protected $table = "mr_garment_type";

    public $timestamps = false; 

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
