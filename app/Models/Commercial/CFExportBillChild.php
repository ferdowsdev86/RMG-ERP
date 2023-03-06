<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CFExportBillChild extends Model
{
	protected $table = 'mbmcomm.cf_export_bill_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
