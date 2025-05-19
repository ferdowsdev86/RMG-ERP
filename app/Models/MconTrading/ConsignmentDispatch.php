<?php

namespace App\Models\MconTrading;
use Illuminate\Database\Eloquent\Model;
class ConsignmentDispatch extends Model
{
	protected $table = 'mcontrading.consignment_dispatch';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'consignment_id', 'warehouse_id', 'qty', 'uom_id',
        'invoice_no', 'challan_no', 'created_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function challan_items(){
        return $this->hasMany(ChallanDetails::class, 'id', 'item_id');
    }
}
