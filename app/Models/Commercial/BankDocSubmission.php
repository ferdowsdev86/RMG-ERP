<?php

namespace App\Models\Commercial;

use App\Models\GlobalSetting\Bank;
use Illuminate\Database\Eloquent\Model;

class BankDocSubmission extends Model
{
	protected $table = 'mbmcomm.bank_doc_submission';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function invoices()
    {
        return $this->hasMany(ExportMaster::class,'bank_doc_sub_id','id');
    }
    public function invoice_no()
    {
        return $this->hasMany(ExportMaster::class,'bank_doc_sub_id','id')->select('invoice_no');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','id');
    }
}
