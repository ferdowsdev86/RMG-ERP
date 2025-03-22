<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class ThreadStyleWiseSupplier extends Model
{
	protected $table = 'thread_style_wise_suppliers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function colors()
    {
        return $this->hasMany(ThreadSupplierWiseColor::class,'tsws_id','id');
    }

    
}
