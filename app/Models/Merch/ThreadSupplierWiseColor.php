<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ThreadSupplierWiseColor extends Model
{
	protected $table = 'thread_supplier_wise_colors';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
