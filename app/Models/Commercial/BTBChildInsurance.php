<?php

namespace App\Models\Commercial;

use App\Models\Commercial\BTBChild;
use App\Models\Commercial\BTBMaster;
use Illuminate\Database\Eloquent\Model;

class BTBChildInsurance extends Model
{
	protected $table = 'mbmcomm.btb_child_insurance';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['btb_master','btb_child'];

    public function btb_child()
    {
        return $this->belongsTo(BTBChild::class,'btb_child_id','id');
    }
    public function btb_master()
    {
        return $this->belongsTo(BTBMaster::class,'btb_master_id','id');
    }

}
