<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class SubStoreRequisitionIssueDetail extends Model
{
	protected $table = 'sub_store_requisition_issue_details';
	protected $primaryKey = 'id';
    protected $guarded = ['created_by', 'updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (SubStoreRequisitionIssueDetail $model) {
            $model->created_by = auth()->user()->id;
        });

        static::updating(function (SubStoreRequisitionIssueDetail $model) {
            $model->updated_by = auth()->user()->id;
        });
    }
    
    /********************************************
     *************** Relationships **************
     ********************************************/
    public function master()
    {
        return $this->belongsTo(SubStoreRequisitionIssueMaster::class, 'master_id', 'id');
    }

    public function bomCosting()
    {
        return $this->belongsTo(OrderBomCostingBooking::class, 'mr_order_bom_costing_booking_id', 'id');
    }

    public function issueDetails()
    {
        return $this->belongsToMany(StInventory::class, 'sub_store_requisition_issue_st_inventory_pivot', 'sub_store_requisition_issue_detail_id', 'st_inventory_id')->withPivot('iss_qty', 'created_by', 'created_at');
    }
}
