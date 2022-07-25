<?php

namespace App\Models\Commercial;

use App\Models\Commercial\BillOfEntry;
use Illuminate\Database\Eloquent\Model;

class ImportMaster extends Model
{
	protected $table = 'mbmcomm.import_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bill_entry()
    {
        return $this->hasOne(BillOfEntry::class, 'import_master_id','id');
    }
}
