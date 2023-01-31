<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CFImportBillChild extends Model
{
	protected $table = 'mbmcomm.cf_import_bill_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
