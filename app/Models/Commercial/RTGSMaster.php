<?php

namespace App\Models\Commercial;

use App\Models\GlobalSetting\Bank;
use Illuminate\Database\Eloquent\Model;

class RTGSMaster extends Model
{
	protected $table = 'mbmcomm.rtgs_master';
	protected $primaryKey = 'id';
    protected $fillable = [
        'code','from_bank_id','fbb_id','from_bank_ac','to_bank_id','to_bank_ac','rtgs_amount',
        'total_amount','attention','description','date','created_by','updated_by','ref_code'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function from_bank()
    {
        return $this->belongsTo(Bank::class,'from_bank_id','id');
    }
    public function to_bank()
    {
        return $this->belongsTo(Bank::class,'to_bank_id','id');
    }

    public function swift_refs()
    {
        return $this->hasMany(RTGSChildRef::class,'rtgs_master_id','id')->orderBy('id','asc');
    }
    public function swift_refs_invoices()
    {
        return $this->hasMany(RTGSChildRefInvoice::class,'rtgs_master_id','id')->orderBy('id','asc');
    }
}
