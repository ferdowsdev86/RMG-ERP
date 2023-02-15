<?php

namespace App\Models\Commercial;

use App\Models\Commercial\CmFile;
use App\Models\Commercial\BTBMaster;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class UdMaster extends Model
{
    use LogsActivity;
    protected $table= "mbmcomm.ud_master";
    protected $primaryKey = 'id';
    protected $fillable = [
        'file_id', 'ud_no', 'ud_date', 'remarks','summary','created_by','updated_by'
    ];
    public $timestamps= true;

    protected static $logAttributes = ['file_id', 'ud_no', 'ud_date', 'remarks','summary'];
    protected static $logName = 'ud';
    protected static $logOnlyDirty = true;

    public function file(){
        return $this->belongsTo(CmFile::class,'file_id','id');
    }

    public function amends(){
        return $this->hasMany(UdAmend::class,'ud_master_id','id');
    }
    public function amend_pi(){
        return $this->hasMany(UdAmendPI::class,'ud_master_id','id');
    }
    public function amend_foc(){
        return $this->hasMany(UdAmendFoc::class,'ud_master_id','id');
    }



}
