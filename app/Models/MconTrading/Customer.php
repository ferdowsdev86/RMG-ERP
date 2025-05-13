<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
	protected $table = 'mcontrading.customers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'name',
        'code',
        'owner_name',
        'email',
        'mobile_no',
        'address'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
