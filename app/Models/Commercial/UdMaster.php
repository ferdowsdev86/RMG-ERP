<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\CmFile;
use App\Models\Commercial\BTBMaster;

class UdMaster extends Model
{
    protected $table= "mbmcomm.ud_master";
    public $timestamps= true;


    public function file(){
        return $this->belongsTo(CmFile::class,'cm_file_id','id');
    }

    // public function btb(){
    //     return $this->belongsTo(BTBMaster::class,'cm_file_id','id');
    // }

}
