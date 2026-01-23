<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Merch\Supplier;
class SupplierAddress extends Model
{
    use SoftDeletes;
	protected $table = 'pms.supplier_addresses';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'supplier_id',
        'type',
        'road',
        'village',
        'city',
        'country',
        'zip',
        'address',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
