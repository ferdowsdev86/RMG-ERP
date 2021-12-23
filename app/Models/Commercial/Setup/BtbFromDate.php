<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class BtbFromDate extends Model
{
	protected $table = 'mbmcomm.setup_btb_from_date';
	protected $primaryKey = 'id';
    protected $fillable = ['name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
