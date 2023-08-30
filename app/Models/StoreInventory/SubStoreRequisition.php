<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class SubStoreRequisition extends Model
{
	protected $table = 'sub_store_requisitions';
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
        static::creating(function (SubStoreRequisition $model) {
            $model->created_by = auth()->user()->id;
        });

        static::updating(function (SubStoreRequisition $model) {
            $model->updated_by = auth()->user()->id;
        });
    }
    
    /********************************************
     *************** Relationships **************
     ********************************************/
    public function issueOrder()
    {
        return $this->hasMany(SubStoreRequisitionIssueMaster::class, 'requisition_id', 'id');
    }
}
