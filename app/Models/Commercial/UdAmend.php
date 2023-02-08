<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmend extends Model
{
    protected $table="mbmcomm.ud_amend";
    protected $primaryKey = 'id';
    protected $fillable = [
        'ud_master_id','amend_no','summary'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
