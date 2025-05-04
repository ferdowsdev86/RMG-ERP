<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
	protected $table = 'mcontrading.suppliers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'name',
        'code',
        'owner_name',
        'email',
        'mobile_no',
        'corporate_address',
        'factory_address'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
