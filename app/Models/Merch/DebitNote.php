<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Hr\Unit;
use App\Models\Commercial\MrBuyer;
use App\Models\GlobalSetting\Bank;
use App\Models\Merch\SampleShipment;
use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\DebitNoteSampleShipment;

class DebitNote extends Model
{
	protected $table = 'debit_notes';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function buyer()
    {
        return $this->belongsTo(MrBuyer::class,'buyer_id','b_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class,'lien_bank_id','id');
    }

    public function sample_shipments()
    {
        return $this->belongsToMany(SampleShipment::class,'debit_note_sample_shipment','debit_note_id','sample_shipment_id','id','id')
        ->withPivot('id')
        ->withTimestamps();
    }

    public function sample_shipment_list()
    {
        return $this->hasMany(DebitNoteSampleShipment::class,'debit_note_id','id');
    }

}
