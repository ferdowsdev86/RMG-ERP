<?php

namespace App\Models\Store;
use Illuminate\Database\Eloquent\Model;
use App\Models\Hr\Unit;
use App\Models\Store\Setup\Supplier;

class StoreRecieve extends Model
{
    
	protected $table = 'mbm_store.recieves';
	protected $primaryKey = 'id';
    protected $fillable = ['unit_id','supplier_id','invoice_no','challan_no','grn_no','invoice_date','challan_date','store_date','status'];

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
}
