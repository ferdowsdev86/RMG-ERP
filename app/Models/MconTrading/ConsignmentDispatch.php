<?php

namespace App\Models\MconTrading;

use App\Models\Commercial\ImportMaster;
use Illuminate\Database\Eloquent\Model;
use App\User;
use App\Models\PmsModels\Warehouses as Warehouse;
use App\Models\Commercial\Import\ImportChild;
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

    public function import_master(){
        return $this->belongsTo(ImportMaster::class, 'consignment_id', 'id');
    }

    public function challan_items(){
        return $this->hasMany(ChallanItems::class, 'challan_id', 'id');
    }

    public function import_child()
    {
        return $this->hasMany(ImportChild::class, 'import_id', 'consignment_id');
    }

    public function warehouse(){
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'id');
    }

    public function gate_in_by(){
        return $this->belongsTo(User::class, 'gate_in_by', 'id');
    }

    public function quality_ensure_by(){
        return $this->belongsTo(User::class, 'quality_ensure_by', 'id');
    }

    public function grn_by(){
        return $this->belongsTo(User::class, 'grn_by', 'id');
    }
}
