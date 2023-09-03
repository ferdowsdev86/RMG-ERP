<?php

namespace App\Models\StoreInventory;

use App\Models\Hr\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class StoreDirectMatetialReceive extends Model
{
	protected $table = 'st_dir_material_rcv';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    
    /**
    * The attributes that should be cast.
    *
    * @var array
    */
    protected $casts = [
        'additionals' => 'array',
    ];
    
    /****************************************
     * **************************************
     * ************ RELATIONSHIP ************
     * **************************************
     ****************************************/
    public function details()
    {
        return $this->belongsTo(StoreDirectMatetialReceiveDetail::class, 'receive_id', 'id');
    }

    public static function generateMRR($unit_id, $challan_no)
    {
        $row = StoreDirectMatetialReceive::select('mrr')->where('hr_unit_id', $unit_id)
                                    ->where('challan_no', $challan_no)
                                    ->where('mrr', '<>', null)->where('mrr', '<>', '');
    

        if ($row->exists()) {
            return $row->orderBy('created_at', 'desc')->first()->mrr;
        }

        $row = StoreDirectMatetialReceive::select('mrr')
                                    ->where('hr_unit_id', $unit_id)
                                    ->where('mrr', '<>', null)->where('mrr', '<>', '');
       
        if ($row->exists()) {
            $mrr = $row->orderBy('created_at', 'desc')->first()->mrr;
            if ($mrr != "") {
                $explodedMrr = explode('-', $mrr);
                $explodedMrr[1] = intval($explodedMrr[1]) + 1;

                $explodedMrr[1] = sprintf('%05d', $explodedMrr[1]);
                return implode('-', $explodedMrr);
            }   
        }
        
        $prefix = Unit::select('hr_unit_short_name')->where('hr_unit_id', $unit_id)->first()->hr_unit_short_name;
        
        return $prefix. '-' . sprintf('%05d', 1);
    }
}
