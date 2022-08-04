<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    protected $table=  'cm_port';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function country()
    {
        return $this->belongsTo(Country::class,'cnt_id','cnt_id');
    }
}
