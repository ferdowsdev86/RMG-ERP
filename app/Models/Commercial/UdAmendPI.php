<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmendPI extends Model
{
	protected $table = 'mbmcomm.ud_amend_pi';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
