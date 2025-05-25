<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Product;
class BillOfEntryChemicalDuty extends Model
{
	protected $table = 'mbmcomm.bill_of_entry_chemical_duties';
	protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;

    public function mcon_item(){
        return $this->hasOne(Product::class, 'id','item_id');
    }

    public function chemical_duty(){
        return $this->hasMany(ChemicalDuty::class, 'becd_id','id');
    }
}
