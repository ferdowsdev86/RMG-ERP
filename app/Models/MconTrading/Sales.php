<?php

namespace App\Models\MconTrading;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
