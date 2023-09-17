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
    
    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->mrr = self::generateMRR($model->hr_unit_id, $model->challan_no);
        });

        static::saving(function ($model) {
            $model->code = self::generateCode($model);
        });
    }
    
    /****************************************
     * **************************************
     * ************ RELATIONSHIP ************
     * **************************************
     ****************************************/
    public function details()
    {
        return $this->belongsTo(StoreDirectMatetialReceiveDetail::class, 'receive_id', 'id');
    }

    /**
     * Receive model and return generated code
     *
     * @param StoreDirectMatetialReceive $model
     * @return string
     */
    public static function generateCode(StoreDirectMatetialReceive $model)
    {
        $code = [];
		$code[] = $model->hr_unit_id;
		$code[] = is_null($model->mr_buyer_id) || $model->mr_buyer_id == '' ? 'na' : $model->mr_buyer_id;
		$code[] = is_null($model->item_name) || $model->item_name == '' ? 'na' : $model->item_name;
		$code[] = is_null($model->mr_style_no) || $model->mr_style_no == '' ? 'na' : $model->mr_style_no;
		$code[] = is_null($model->mr_order_no) || $model->mr_order_no == '' ? 'na' : $model->mr_order_no;
		$code[] = is_null($model->clr_name) || $model->clr_name == '' ? 'na' : $model->clr_name;
		$code[] = is_null($model->size) || $model->size == '' ? 'na' : $model->size;
		$code[] = is_null($model->challan_no) || $model->challan_no == '' ? 'na' : $model->challan_no;
		$code[] = is_null($model->shade) || $model->shade == '' ? 'na' : $model->shade;
		$code[] = is_null($model->mr_po_no) || $model->mr_po_no == '' ? 'na' : $model->mr_po_no;

		return preg_replace('/\s+/', '', implode('|', $code));
    }

    public static function generateMRR($unit_id, $challan_no)
    {
        $row = StoreDirectMatetialReceive::select('mrr')->where('hr_unit_id', $unit_id)
                                    ->where('challan_no', $challan_no)
                                    ->where('mrr', '<>', null)->where('mrr', '<>', '');
    

        if ($row->exists()) {
            return $row->orderBy('id', 'desc')->first()->mrr;
        }

        $row = StoreDirectMatetialReceive::select('mrr')
                                    ->where('hr_unit_id', $unit_id)
                                    ->where('mrr', '<>', null)->where('mrr', '<>', '');
       
        if ($row->exists()) {
            $mrr = $row->orderBy('id', 'desc')->first()->mrr;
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
