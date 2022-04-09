<?php

namespace App\Models\Store;

use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\Store\RequisitionDetails;
use App\User;
use Illuminate\Database\Eloquent\Model;

class Requisition extends Model
{
	protected $table = 'mbm_store.requisition';
    protected $primaryKey = 'id';
    protected $fillable = ['unit_id','department_id','requisition_no','requisition_date', 'remarks', 'status', 'approve_by', 'delivery_status', 'created_by', 'updated_by'];
    protected $appends = ['request_status'];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function getRequestStatusAttribute()
    {
        if($this->status == 0){
            return 'Pending';
        }elseif($this->status == 1){
            return 'Approved';
        }else{
            return 'Rejected';
        }
    }

    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class,'department_id','hr_department_id');
    }

    public function details()
    {
        return $this->hasMany(RequisitionDetails::class, 'requisition_id', 'id');
    }

    public function approve()
    {
        return $this->belongsTo(User::class, 'approve_by', 'id');
    }
}
