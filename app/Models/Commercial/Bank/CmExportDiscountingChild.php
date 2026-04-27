<?php

namespace App\Models\Commercial\Bank;

use Illuminate\Database\Eloquent\Model;

class CmExportDiscountingChild extends Model
{
	protected $table = 'mbmcomm.cm_export_discounting_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}
