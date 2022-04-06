<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class IssueDetails extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
