<?php

namespace App\Models\Merch;

use App\Models\Commercial\MrBuyer;
use App\User;
use App\Models\Hr\Unit;
use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;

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

    public function orders()
    {
        return $this->belongsToMany(MrOrderEntry::class,'debit_note_orders','debit_note_id','order_id','id','order_id')
        ->withPivot('id','order_qty','order_fob','value')
        ->withTimestamps();
    }

    public function order_list()
    {
        return $this->hasMany(SubContractOrder::class,'debit_note_id','id');
    }

}
