<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ImportFocBooking extends Model
{
	protected $table = 'mbmcomm.import_foc_booking';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
