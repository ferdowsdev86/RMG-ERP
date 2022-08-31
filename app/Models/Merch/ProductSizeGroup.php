<?php

namespace App\Models\Merch;

use App\Models\Merch\Buyer;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class ProductSizeGroup extends Model
{
	use LogsActivity;
    protected $table= 'mr_product_size_group';
    public $timestamps= true;

    protected static $logName = 'mr_product_size_group';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['b_id','br_id','size_grp_product_type','size_grp_gender','size_grp_name'];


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

    public function buyer(){
    	return $this->belongsTo(Buyer::class, 'b_id', 'b_id');
    }
}
