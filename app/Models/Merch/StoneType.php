<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class StoneType extends Model
{
    use LogsActivity;
    protected $table= 'mr_stone_type';
    public $timestamps= true;

    protected static $logName = 'mr_stone_type';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['stone_name','mr_stone_category_id','process_time','chemical','consumption_rate'];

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

    public function mr_stone_category()
    {
    	return $this->hasOne(StoneCategory::class, 'id', 'mr_stone_category_id');
    }
}
