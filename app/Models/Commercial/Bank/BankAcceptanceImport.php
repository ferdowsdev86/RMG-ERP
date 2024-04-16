<?php

namespace App\Models\Commercial\Bank;

use App\Models\Commercial\BTBMaster;
use App\Models\Commercial\ImportMaster;
use Illuminate\Database\Eloquent\Model;

class BankAcceptanceImport extends Model
{
	protected $table = "mbmcomm.cm_bank_acceptance_imp";

    public $timestamps = false;

    public function import_masters(){
        return $this->hasMany(ImportMaster::class,'cm_bank_acpt_id','id');
    }
    public function btb_master(){
        return $this->belongsTo(BTBMaster::class,'btb_master_id','id');
    }

}
