<?php

namespace App\Models\PmsModels;

use App\User;
use App\Models\MyProject\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\MyProject\ProjectTask;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Session;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;

class Requisition extends Model
{
    protected $table = 'pms.requisitions';
    use SoftDeletes;
    const REFNO=100;
    protected $fillable = [
        'reference_no',
        'requisition_date',
        'author_id',
        'project_id',
        'deliverable_id',
        'project_task_id',
        'hr_unit_id',
        'requisition',
        'status',
        'approved_id',
        'is_send_to_rfp',
        'delivery_status',
        'request_status',
        'is_po_generate',
        'remarks',
        'delivery_note',
        'admin_remark',
        'attachment',
        'approved_by',
        'type',
        'total_amount',
        'parent_id',
        'has_child',
        'dept_status',
        'pmd_user_id',
        'cost_center_id',
    ];

    public static $types = ['Product', 'Service', 'Commercial Service', 'Raw Materials'];

    public function goodsReceiveNotes() : HasManyThrough
    {
        return $this->hasManyThrough(
            GoodsReceivedNote::class,
            PurchaseOrderRequisition::class,
            'requisition_id', // Foreign key on PurchaseOrderRequisition
            'purchase_order_id', // Foreign key on GoodsReceiveNote
            'id', // Local key on Requisition
            'purchase_order_id' // Local key on PurchaseOrder
        );
    }


    public function items()
    {
        return $this->hasMany(RequisitionItem::class, 'requisition_id', 'id');
    }

    public function reference_requisition()
    {
        return $this->belongsTo(Requisition::class, 'parent_id', 'id');
    }

    public function has_child_requisition()
    {
        return $this->hasMany(Requisition::class, 'parent_id', 'id');
    }
    public function relUsersList()
    {
        return $this->belongsTo(User::class, 'author_id', 'id');
    }
    public function requisitionItems()
    {
        return $this->hasMany(RequisitionItem::class, 'requisition_id', 'id');
    }

    public function requisitionTracking()
    {
        return $this->hasMany(RequisitionTracking::class, 'requisition_id', 'id');
    }

    public function relRequisitionDelivery(){
        return $this->hasMany(RequisitionDelivery::class,'requisition_id','id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function projectTask()
    {
        return $this->belongsTo(ProjectTask::class, 'project_task_id', 'id');
    }

    public function requestProposalRequisition()
    {
        return $this->hasMany(RequestProposalRequisitions::class, 'requisition_id', 'id');
    }

    public function requisitionNoteLogs()
    {
        return $this->hasMany(RequisitionNoteLogs::class, 'requisition_id', 'id');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(\App\Models\PmsModels\Purchase\PurchaseOrderRequisition::class);
    }

    public function Unit()
    {
        return $this->belongsTo(\App\Models\Hr\Unit::class, 'hr_unit_id', 'hr_unit_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by', 'id');
    }
    public function assignTo()
    {
        return $this->belongsTo(User::class, 'pmd_user_id', 'id');
    }
    
    public function parentRequisition()
    {
        return $this->belongsTo(Requisition::class, 'parent_id');
        // You can omit the third argument 'id' since it's the default primary key
    }

    public function childRequisitions()
    {
        return $this->hasMany(Requisition::class, 'parent_id');
        // Foreign key on child table is 'parent_id', local key is 'id'
}

     // TODO :: boot
    // boot() function used to insert logged user_id at 'created_by' & 'updated_by'
    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }
}
