<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmendFoc extends Model
{
	protected $table = 'mbmcomm.ud_amend_foc';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
