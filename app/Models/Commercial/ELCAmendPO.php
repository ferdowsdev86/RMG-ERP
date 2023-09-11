<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ELCAmendPO extends Model
{
	protected $table = 'mbmcomm.elc_amend_po';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function po()
    {
        return $this->belongsTo(PurchaseOrder::class,'po_id','id');
    }
}
