<?php
namespace App\Models\PmsModels;

use App\Models\BaseModel;
use App\Models\PmsModels\IOU;
use App\Models\PmsModels\BillingMaster;
use App\Models\PmsModels\Purchase\PurchaseOrder;

class IOUPO extends BaseModel
{
	protected $table = 'pms.iou_po';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function iou()
    {
        return $this->belongsTo(IOU::class, 'iou_id', 'id');
    }

    public function billingMasters()
    {
        return $this->hasMany(BillingMaster::class, 'po_id', 'po_id')->where('status',2);
    }
}
