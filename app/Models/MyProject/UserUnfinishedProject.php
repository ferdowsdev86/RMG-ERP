<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class UserUnfinishedProject extends Model
{
	protected $table = 'pms.user_unfinished_projects';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'user_id',
        'project',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
