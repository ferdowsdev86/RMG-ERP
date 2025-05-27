<?php

namespace App\Models\Commercial\Import;

use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Merch\CmPiMasterTT;

class ImportChild extends Model
{
	protected $table = 'mbmcomm.import_child';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function cm_pi_master_for_buyer(): BelongsTo
    {
        return $this->belongsTo(CmPiMaster::class, 'cm_pi_master_id', 'id')->select(['id', 'mr_buyer_b_id']);
    }

    public function import_child_pi()
    {
        return $this->hasMany(ImportChildPi::class,'import_child_id','id');
    }

    public function cm_pi_master()
    {
        return $this->belongsTo(CmPiMaster::class,'cm_pi_master_id','id');
    }
}
