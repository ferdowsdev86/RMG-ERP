<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\MrBuyerNotifyParty;
use App\Models\Commercial\ExportChildPOInfo;

class ExpportMaster extends Model
{
   protected $table= 'mbmcomm.export_master';

   protected $primaryKey = 'id';

   protected $guarded = [];

   protected $appends = ['notify_parties'];

   public function export_po()
   {
      return $this->hasMany(ExportChildPOInfo::class,'export_master_id','id');
   }

   public function notify_parties()
   {
      return explode(',', $this->notify_party_id);
   }

}