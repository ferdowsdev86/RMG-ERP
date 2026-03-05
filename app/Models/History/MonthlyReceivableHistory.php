<?php

namespace App\Models\History;

use Illuminate\Database\Eloquent\Model;

class MonthlyReceivableHistory extends Model
{
	protected $table = 'history.monthly_receivable_histories';
	protected $primaryKey = 'id';
    protected $fillable = ['snap_date','from_date','to_date','history','month','year'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $casts = [
        'history' => 'array'
    ];
}
