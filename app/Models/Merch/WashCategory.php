<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class WashCategory extends Model
{
    use LogsActivity;
    protected $table= 'mr_wash_category';
    public $timestamps= true;

    protected static $logName = 'mr_wash_category';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['category_name'];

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

    public function mr_wash_type()
    {
    	return $this->hasMany('App\Models\Merch\WashType','mr_wash_category_id','id');
    }
}
