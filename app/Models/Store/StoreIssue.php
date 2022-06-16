<?php

namespace App\Models\Store;
use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\Store\IssueDetails;
use App\User;
use Illuminate\Database\Eloquent\Model;

class StoreIssue extends Model
{
	protected $table = 'mbm_store.issue';
	protected $primaryKey = 'id';
    protected $fillable = ['unit_id','department_id','issue_no','issue_date', 'remarks', 'requisition_id', 'type', 'modal_type', 'created_by', 'updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class,'department_id','hr_department_id');
    }

    public function details()
    {
        return $this->hasMany(IssueDetails::class, 'issue_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
