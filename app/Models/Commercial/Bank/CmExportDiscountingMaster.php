<?php

namespace App\Models\Commercial\Bank;

use App\Models\Commercial\ExportMaster;
use Illuminate\Database\Eloquent\Model;

class CmExportDiscountingMaster extends Model
{
	protected $table = 'mbmcomm.cm_export_discounting_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function invoices()
    {
        return $this->belongsToMany(ExportMaster::class, 'mbmcomm.cm_export_discounting_child','cm_export_discounting_master_id', 'export_master_id','id','id')
        ->withPivot('id', 'discount_value', 'bank_charge', 'prepaid_interest');
    }
}
