<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class SubStoreRequisitionIssueMaster extends Model
{
	protected $table = 'sub_store_requisition_issue_master';
	protected $primaryKey = 'id';
    protected $guarded = ['created_by', 'updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    
    protected $appends = ['total_iss_qty'];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::creating(function (SubStoreRequisitionIssueMaster $model) {
            $model->created_by = auth()->user()->id;
        });

        static::updating(function (SubStoreRequisitionIssueMaster $model) {
            $model->updated_by = auth()->user()->id;
        });
    }
    
    /********************************************
     *************** Relationships **************
     ********************************************/
    public function details()
    {
        return $this->hasMany(SubStoreRequisitionIssueDetail::class, 'master_id', 'id');
    }

    public function requisition()
    {
        return $this->belongsTo(SubStoreRequisition::class, 'requisition_id', 'id');
    }

    /********************************************
     ***************** Accessors ****************
     ********************************************/
    public function getTotalIssQtyAttribute()
    {
        return $this->details()->sum('total_iss_qty');
    }
}
