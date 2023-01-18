<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class StuffingLocation extends Model
{
	protected $table = 'mbmcomm.stuffing_location';
	protected $primaryKey = 'id';
    protected $fillable = ['code','address','created_by','updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
