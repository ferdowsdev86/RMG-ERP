<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SupplierContactPerson extends Model
{
    use SoftDeletes;
	protected $table = 'pms.supplier_contact_persons';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'supplier_id',
        'type',
        'name',
        'designation',
        'mobile',
        'email',
    ];

    public function supplier()
    {
        return $this->belongsTo(Suppliers::class);
    }

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
