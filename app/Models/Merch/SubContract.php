<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Hr\Unit;
use App\Models\Merch\SubContractSupplier;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\SubContractOrder;
use App\Models\Merch\MrCommonApproval;
use App\Models\ApprovalProcess;
use Illuminate\Database\Eloquent\Model;

class SubContract extends Model
{
	protected $table = 'sub_contracts';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $audit_process = [
        'module'    => 'Merchandising', 
        'name'      => 'Sub Contract'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function supplier()
    {
        return $this->belongsTo(SubContractSupplier::class,'supplier_id','id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }

    public function orders()
    {
        return $this->belongsToMany(MrOrderEntry::class,'sub_contract_orders','sub_contract_id','order_id','id','order_id')
        ->withPivot('id','order_qty','order_cm','value')
        ->withTimestamps();
    }

    public function order_list()
    {
        return $this->hasMany(SubContractOrder::class,'sub_contract_id','id');
    }

    public function setLinesAttribute($value)
    {
        $this->attributes['lines'] = json_encode($value);
    }

    public function getLinesAttribute($value)
    {
        return json_decode($value);
    }

    public static function getAuditProcess(){
        $module = self::$audit_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function audit_process(){
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name', 'sub_contract');
    }
}
