<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmend extends Model
{
    protected $table="mbmcomm.ud_amend";
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function amendPi()
    {
        return $this->hasMany(UdAmendPI::class, 'ud_amend_id', 'id');
    }
}
