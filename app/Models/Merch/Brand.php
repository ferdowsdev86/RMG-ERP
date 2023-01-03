<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Merch\Buyer;

class Brand extends Model
{
    use SoftDeletes,LogsActivity;
    protected $table= 'mr_brand';
    public $timestamps= true;
    protected $primaryKey = 'br_id';
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    protected static $logName = 'mr_brand';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['br_id','b_id','br_name','br_shortname','br_country'];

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

    public function buyer()
    {
        return $this->belongsTo(Buyer::class,'b_id','b_id');
    }
}
