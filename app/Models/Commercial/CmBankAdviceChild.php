<?php

namespace App\Models\Commercial;

use App\Models\Commercial\CmFile;
use App\Models\GlobalSetting\Bank;
use App\Models\Commercial\ExportMaster;
use Illuminate\Database\Eloquent\Model;

class CmBankAdviceChild extends Model
{
	protected $table = 'mbmcomm.cm_bank_advice_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function export_master()
    {
        return $this->belongsTo(ExportMaster::class,'export_master_id','id');
    }
    public function cm_file()
    {
        return $this->belongsTo(CmFile::class,'file_id','id');
    }
    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','id');
    }
}
