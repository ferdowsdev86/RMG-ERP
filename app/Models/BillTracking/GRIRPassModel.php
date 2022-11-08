<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class GRIRPassModel extends Model
{
	protected $table ='bt_grir_pass';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
