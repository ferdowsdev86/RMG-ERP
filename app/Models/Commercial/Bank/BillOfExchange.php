<?php

namespace App\Models\Commercial\Bank;

use App\Models\Commercial\ExportMaster;
use Illuminate\Database\Eloquent\Model;

class BillOfExchange extends Model
{
	protected $table = 'mbmcomm.bill_of_exchanges';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function invoices()
    {
        return $this->hasMany(ExportMaster::class, 'boe_id', 'id');
    }
}
