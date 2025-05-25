<?php

namespace App\Models\Merch;

use App\Models\UOM;
use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Product as PmsProduct;
use App\Models\PmsModels\ProductUnit as PmsUom;
class CmPiMasterTT extends Model
{
	protected $table = 'cm_pi_master_tt_portion';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['pi_master'];

    public function pi_master()
    {
        return $this->belongsTo(CmPiMaster::class,'pi_id','id');
    }

    public function tt_payments()
    {
        return $this->hasMany(CmPiMasterTTPaid::class,'cm_pi_master_tt_portion_id','id');
    }
}
