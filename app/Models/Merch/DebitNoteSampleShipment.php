<?php

namespace App\Models\Merch;

use App\Models\Merch\DebitNote;
use App\Models\Merch\SampleShipment;
use Illuminate\Database\Eloquent\Model;

class DebitNoteSampleShipment extends Model
{
	protected $table = 'debit_note_sample_shipment';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function debit_note()
    {
        return $this->belongsTo(DebitNote::class,'debit_note_id','id');
    }
    public function sample_shipment()
    {
        return $this->belongsTo(SampleShipment::class,'sample_shipment_id','id');
    }
}
