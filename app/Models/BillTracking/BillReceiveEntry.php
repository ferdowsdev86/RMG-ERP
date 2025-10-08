<?php

namespace App\Models\BillTracking;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\Entry;

class BillReceiveEntry extends Model{
	protected $table = 'mbm_bt.bill_receive_entries';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function br_id(){
        return $this->belongsTo(BillReceive::class, 'bill_receive_id', 'id');
    }

    public function entry_id(){
        return $this->belongsTo(Entry::class, 'entry_id', 'id');
    }
}
