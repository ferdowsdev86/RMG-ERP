<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class WashType extends Model
{
    use LogsActivity;
    protected $table= 'mr_wash_type';
    public $timestamps= true;

    protected static $logName = 'mr_wash_type';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['wash_name','mr_wash_category_id','process_time','chemical','consumption_rate'];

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

    public function mr_wash_category()
    {
    	return $this->hasOne('App\Models\Merch\WashCategory', 'id', 'mr_wash_category_id');
    }
}
