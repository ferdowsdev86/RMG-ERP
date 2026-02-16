<?php

namespace App\Models\Merch;

use App\Models\Merch\ThreadTexConsumptionChild;
use App\Observers\ThreadTexConsumptionMasterObserver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ThreadTexConsumptionMaster extends Model
{
    use SoftDeletes;

    protected $table = 'thread_tex_consumption_master';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function tex_and_consumptions()
    {
        return $this->hasMany(ThreadTexConsumptionChild::class, 't_t_c_master_id')->orderBy('id', 'asc');
    }

    protected static function booted(): void
    {
        static::observe(ThreadTexConsumptionMasterObserver::class);
    }
}
