<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
	protected $table = 'pms.categories';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'name',
        'code'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
