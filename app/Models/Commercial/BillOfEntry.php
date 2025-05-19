<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BillOfEntry extends Model
{
	protected $table = 'mbmcomm.bill_of_entries';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function custom_duty()
    {
        return $this->hasMany(BillOfEntryChemicalDuty::class, 'be_id', 'id');
    }
}
