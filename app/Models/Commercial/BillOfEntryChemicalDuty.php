<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BillOfEntryChemicalDuty extends Model
{
	protected $table = 'mbmcomm.bill_of_entry_chemical_duties';
	protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;
}
