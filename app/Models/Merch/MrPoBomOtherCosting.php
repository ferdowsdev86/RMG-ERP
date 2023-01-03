<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use DB;
use Spatie\Activitylog\Traits\LogsActivity;

class MrPoBomOtherCosting extends Model
{
   use LogsActivity;

   protected $table  = 'mr_po_bom_other_costing';
   public $timestamps= false;
   protected $guarded = [];

   protected static $logAttributes = ['testing_cost', 'cm', 'commercial_cost', 'net_fob', 'buyer_comission_percent', 'buyer_fob', 'agent_comission_percent', 'agent_fob', 'po_id', 'clr_id', 'tc_cost', 'inspection_cost', 'freight_cost', 'courier_cost', 'certificate_cost', 'common_ho_cost'];

    protected static $logName = 'po-cost';
    protected static $logOnlyDirty = true;

   public static function storeData($datas, $poId, $clrId){
      foreach ($datas as $data) {
            // $exists = MrPoBomOtherCosting::where(['po_id'=>$poId, 'clr_id'=>$clrId])->exists();
            // if(!$exists){
                  //Insert

            		$row = new MrPoBomOtherCosting();
            		$row->mr_style_stl_id 	= $data->mr_style_stl_id;
            		$row->testing_cost 		= $data->testing_cost;
            		$row->cm 				= $data->cm;
            		$row->commercial_cost 	= $data->commercial_cost;
            		$row->net_fob 			= $data->net_fob;
            		$row->buyer_comission_percent = $data->buyer_comission_percent;
            		$row->buyer_fob 		= $data->buyer_fob;
            		$row->agent_comission_percent = $data->agent_comission_percent;
            		$row->agent_fob 		= $data->agent_fob;
            		$row->mr_order_entry_order_id = $data->mr_order_entry_order_id;
            		$row->po_id 			= $poId;
                  $row->clr_id         = $clrId;
         		   $row->save();
            // }
      }

   	return 1;
   }

   public static function deleteRowPOWise($po_id){
      MrPoBomOtherCosting::where('po_id', $po_id)->delete();
   }

   public static function getOpIdWisePoOtherCosting($poId)
    {
      return DB::table('mr_po_bom_other_costing')
         ->where('po_id', $poId)
         ->first();
    }
}
