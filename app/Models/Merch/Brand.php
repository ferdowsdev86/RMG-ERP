<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table= 'mr_brand';
    public $timestamps= false;
    protected $primaryKey = 'br_id';
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public static function getBuyerWiseBrand($buyer)
    {
        $query = self::toBase()->select('br_id','br_name');
        if(isset($buyer)){
            if(is_array($buyer) && count($buyer) > 0)
            {
                $query->whereIn('b_id',$buyer)->orderBy('b_id','asc');
            }else{
                if(!is_array($buyer))
                {
                    $query->when($buyer != '',function($q) use ($buyer) {
                        $q->where('b_id',$buyer);
                    });
                }
                
            }
        }
        return $query->orderBy('br_id','asc')->get();
    }
}
