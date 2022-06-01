<?php

namespace App\Models\Store;

use App\Models\Hr\Department;
use App\Models\Hr\Unit;
use App\Models\Store\RequisitionDetails;
use App\User;
use Illuminate\Database\Eloquent\Model;
use DB;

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

        $unit = unit_authorization_by_id();
        $uom = uom_by_id();
        $item = store_item_by_id();
        $department = department_by_id();
        $result = self::with(['details'])
            ->whereBetween('requisition_date', [$value['from_date'], $value['to_date']])
            ->orderBy('id', 'desc')
            ->get();
            dd($uom,$result);
        $result->unit_name = $unit[$result->unit_id]['hr_unit_short_name']??'';
        $result->department_name = $department[$result->department_id]['hr_department_name']??'';
        $details = collect($result->details)->map(function($q) use ($uom,$item){
            $q->uom_name = $uom[$q->uom_id]->measurement_name??'';
            $q->item_name = $item[$q->item_id]->item_name??'';
            return $q;
        });
        dd($result);
        return $result;
    }

    public static function getMachineWiseConsumption($value){
        $result = self::select('id')
            ->where('requisition_no',$req_no)
            ->first();
        return $result;
    }
}
