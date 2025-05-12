<?php

namespace App\Models\Commercial;

use App\Models\Commercial\CmFile;
use App\Models\GlobalSetting\Bank;
use App\Models\Inventory\MrSupplier;
use Illuminate\Database\Eloquent\Model;

class CmErq extends Model
{
	protected $table = 'mbmcomm.cm_erq';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function file()
    {
        return $this->belongsTo(CmFile::class,'file_id','id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','id');
    }

    public function supplier()
    {
        return $this->belongsTo(MrSupplier::class,'supplier_id','sup_id');
    }
}
