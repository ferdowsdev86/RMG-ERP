<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProcessDetails extends Model
{
	protected $table = '';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
