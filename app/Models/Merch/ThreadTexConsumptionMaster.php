<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\ThreadTexConsumptionChild;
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
}
