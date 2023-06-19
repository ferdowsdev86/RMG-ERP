<?php

namespace App\Models\Commercial;

use App\Models\Commercial\ICChild;
use App\Models\Commercial\BTBMaster;
use Illuminate\Database\Eloquent\Model;

class ICMaster extends Model
{
	protected $table = 'mbmcomm.ic_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function btb()
    {
        return $this->belongsTo(BTBMaster::class,'btb_master_id','id');
    }

}
