<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\SoftDeletes;

class MrSizeMeasurement extends Model
{
    use SoftDeletes;
	protected $table = 'mr_size_measurements';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at','deleted_at'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','sup_id');
    }
}
