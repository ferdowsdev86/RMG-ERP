<?php

namespace App\Models\PmsModels\Purchase;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\RequisitionDelivery;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrderRequisition extends Model
{
    use SoftDeletes;
    protected $table='pms.purchase_order_requisitions';
    protected $fillable = [
        'purchase_order_id',
        'requisition_id',
        'hr_department_id',
    ];

    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class,'id', 'purchase_order_id');
    }

    public function requisition()
    {
        return $this->belongsTo(\App\Models\PmsModels\Requisition::class,'requisition_id','id');
    }

    public function requisitionDelivery()
    {
        return $this->belongsTo(RequisitionDelivery::class,'requisition_id','requisition_id');
    }

    public function department()
    {
        return $this->belongsTo(\App\Models\Hr\Department::class, 'hr_department_id', 'hr_department_id');
    }
}
