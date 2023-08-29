<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class SubStoreRequisitionIssueMaster extends Model
{
	protected $table = 'sub_store_requisition_issue_master';
	protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];

    protected $appends = ['total_iss_qty'];
    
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
