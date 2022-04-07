<?php

namespace App\Models\Store;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hr\Unit;
use App\Models\Store\Setup\Supplier;

class StoreReceive extends Model
{
    
	protected $table = 'mbm_store.receives';
	protected $primaryKey = 'id';
    protected $fillable = ['unit_id','supplier_id','invoice_no','challan_no','grn_no','invoice_date','challan_date','store_date', 'sub_total', 'discount_amount', 'paid_amount', 'due_amount'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function unit(){
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function receiveDetails()
    {
        return $this->hasMany(ReceiveDetails::class, 'invoice_id', 'id');
    }
}
