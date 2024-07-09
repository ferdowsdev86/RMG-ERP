<?php

namespace App\Models\Merch;

use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;

class DebitNoteOrder extends Model
{
	protected $table = 'debit_note_orders';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function debit_note()
    {
        return $this->belongsTo(DebitNote::class,'debit_note_id','id');
    }
    public function order()
    {
        return $this->belongsTo(MrOrderEntry::class,'order_id','order_id');
    }
}
