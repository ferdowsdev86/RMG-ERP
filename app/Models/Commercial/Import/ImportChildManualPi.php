<?php

namespace App\Models\Commercial\Import;

use App\Models\Commercial\CmPiMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportChildManualPi extends Model
{
	protected $table = 'mbmcomm.import_child_manual_pi';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function cm_pi_master_for_buyer(): BelongsTo
    {
        return $this->belongsTo(CmPiMaster::class, 'pi_id', 'id')->select(['id', 'mr_buyer_b_id']);
    }
}
