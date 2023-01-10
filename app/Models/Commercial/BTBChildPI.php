<?php

namespace App\Models\Commercial;

use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;

class BTBChildPI extends Model
{
	protected $table = 'mbmcomm.btb_child_pi';
	protected $primaryKey = 'id';
    protected $fillable = ['btb_master_id','btb_child_id','cm_pi_master_id'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function cm_pi()
    {
        return $this->belongsTo(CmPiMaster::class,'cm_pi_master_id','id');
    }
}
