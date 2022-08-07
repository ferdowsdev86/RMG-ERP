<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\ExportChildPOInfo;

class ExpportMaster extends Model
{
   protected $table= 'mbmcomm.export_master';

   protected $primaryKey = 'id';

   protected $guarded = [];

   public function export_po()
   {
      return $this->hasMany(ExportChildPOInfo::class,'export_master_id','id');
   }

}