<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ImportBillCategoryType extends Model
{
	protected $table = 'mbmcomm.import_bill_category_types';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
