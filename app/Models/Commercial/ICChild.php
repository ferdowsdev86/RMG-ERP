<?php

namespace App\Models\Commercial;

use App\Models\Commercial\BTBMaster;
use Illuminate\Database\Eloquent\Model;

class ICChild extends Model
{
	protected $table = 'mbmcomm.ic_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function btb_master()
    {
        return $this->belongsTo(BTBMaster::class,'btb_master_id','id');
    }
}
