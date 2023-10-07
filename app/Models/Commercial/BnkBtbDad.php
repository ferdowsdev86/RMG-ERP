<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BnkBtbDad extends Model
{
	protected $table = 'mbmcomm.bnk_btb_dad';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
