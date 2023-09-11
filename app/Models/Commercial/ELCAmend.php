<?php

namespace App\Models\Commercial;

use App\Models\Merch\PurchaseOrder;
use Illuminate\Database\Eloquent\Model;

class ELCAmend extends Model
{
	protected $table = 'mbmcomm.elc_amends';
	protected $primaryKey = 'id';
    protected $fillable = ['elc_id','amend_no','total_qty','total_value','sales_contracts'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function amend_po()
    {
        return $this->belongsToMany(PurchaseOrder::class,'mbmcomm.elc_amend_po','amend_id','po_id','id','po_id')
        ->withPivot('id', 'elc_id',  'elc_po_qty', 'elc_po_price', 'elc_po_value', 'created_at', 'updated_at')
        ->withTimestamps();
    }

    public function has_many_po()
    {
     return $this->hasMany(ELCAmendPO::class,'amene_id','id');
    }
}
