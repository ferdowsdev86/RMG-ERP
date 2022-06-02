<?php

namespace App\Models\Store;

use DB;
use App\User;
use App\Models\Hr\Unit;
use App\Models\Hr\Department;
use App\Models\ApprovalProcess;
use App\Models\Store\Requisition;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use App\Models\Store\RequisitionDetails;

class Requisition extends Model
{
	protected $table = 'mbm_store.requisition';
    protected $primaryKey = 'id';
    protected $fillable = ['unit_id','department_id','requisition_no','requisition_date', 'remarks', 'status', 'approve_by', 'delivery_status', 'created_by', 'updated_by'];
    protected $appends = ['request_status','request_delivery_status'];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $process = ['module'=>'Store', 'name'=>'Requisition Approval'];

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
    public function getRequestDeliveryStatusAttribute()
    {
        if($this->delivery_status == 0){
            return 'Pending';
        }elseif($this->delivery_status == 1){
            return 'Complete';
        }elseif($this->delivery_status == 2){
            return 'On Process';
        }else{
            return 'Ready to Deliver';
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
    public static function generateRequisitionNo($length) {

        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $code = '';

        for ($i = 0; $i < $length; $i++) {
            $code .= $characters[rand(0, $charactersLength - 1)];
        }
        if(DB::table('mbm_store.requisition')->where('requisition_no',$code)->exists()){
            self::generateRequisitionNo();
        }else{
            return $code;
        }
    }

    public static function getItemWiseConsumption($value){
        dd($value);
        $result = self::with(['unit', 'department','details'])
        ->whereBetween('requisition_date', [$value['from_date'], $value['to_date']])
        ->orderBy('id', 'desc')
        ->get();
        return $result;
    }

    public static function getMachineWiseConsumption($value){
        $result = self::select('id')
            ->where('requisition_no',$req_no)
            ->first();
        return $result;
    }

    public static function getProcess()
    {
        $module = Requisition::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'stl_id');
    }

    public static function getRequisitionId($req_no){
        $req_id = self::select('id','delivery_status','requisition_no','created_by')
        ->where('requisition_no',$req_no)
        ->where('delivery_status', '!=', 1)
        ->first();
        return $req_id;
    }

}
