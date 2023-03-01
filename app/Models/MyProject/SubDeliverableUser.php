<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class SubDeliverableUser extends Model
{
	protected $table = 'pms.sub_deliverable_users';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'sub_deliverable_id',
        'user_id',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subDeliverable(){
        return $this->belongsTo(SubDeliverables::class, 'id', 'sub_deliverable_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
