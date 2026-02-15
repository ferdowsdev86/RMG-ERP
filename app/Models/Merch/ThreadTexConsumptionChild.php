<?php

namespace App\Models\Merch;

use App\Observers\ThreadTexConsumptionChildObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThreadTexConsumptionChild extends Model
{
    use SoftDeletes;

    protected $table = 'thread_tex_consumption_child';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $appends = array('thread_brand_id');

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function getThreadBrandIdAttribute()
    {
        return (int)$this->brand_id;
    }

    protected static function booted(): void
    {
        static::observe(ThreadTexConsumptionChildObserver::class);
    }

}
