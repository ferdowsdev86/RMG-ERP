<?php

namespace App\Models\Merch;

use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;

class CmPiDetail extends Model
{
	protected $table = 'cm_pi_details';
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
}
