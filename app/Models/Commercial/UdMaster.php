<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\CmFile;
use App\Models\Commercial\BTBMaster;

class UdMaster extends Model
{
    protected $table= "mbmcomm.ud_master";
    protected $primaryKey = 'id';
    protected $fillable = [
        'file_id', 'ud_no', 'ud_date', 'remarks','summary','created_by','updated_by'
    ];
    public $timestamps= true;


    public function file(){
        return $this->belongsTo(CmFile::class,'file_id','id');
    }


}
