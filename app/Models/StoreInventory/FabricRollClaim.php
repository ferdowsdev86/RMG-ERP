<?php

namespace App\Models\StoreInventory;

use App\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class FabricRollClaim extends Model
{
    protected $table = 'mbm_store_inventory.fabric_roll_claims';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $hidden = [
        'id', 'fcr_id', 'gi_id', 'action_at', 'action_by', 'source_stage'
    ];

    public $timestamps = false;

    protected $appends = ['source', 'acted_at_formatted', 'acted_by', 'gate_in_code', 'challan_no', 'roll_no'];

    const SOURCE_STAGE_IN_PROCESS = 0;
    const SOURCE_STAGE_INVENTORY = 1;
    const SOURCE_STAGE_STOCK = 2;
    const SOURCE_STAGE_LEFTOVER = 3;

    public static $sourceStages = ['inprocess', 'inventory', 'stock', 'leftover'];

    public function getSourceAttribute()
    {
        return self::$sourceStages[$this->source_stage];
    }

    public function getActedByAttribute()
    {
        return $this->actedBy()->first()->name;
    }

    public function getActedAtFormattedAttribute()
    {
        return Carbon::parse($this->action_at)->format('d F, Y \a\t h:i:s A');
    }

    public function getRollNoAttribute()
    {
        return $this->roll()->first()->roll_no;
    }

    public function getChallanNoAttribute()
    {
        return $this->gateIn()->first()->challan_no;
    }

    public function getGateInCodeAttribute()
    {
        return $this->gateIn()->first()->gate_in_code;
    }

    public function gateIn()
    {
        return $this->belongsTo(GateIn::class, 'gi_id', 'id');
    }

    public function roll()
    {
        return $this->belongsTo(FabricColorRoll::class, 'fcr_id', 'id');
    }

    public function directGateIn()
    {
        return $this->hasOneThrough(
            DirectGateIn::class,
            GateIn::class,
            'id',               // Foreign key on GateIn table
            'gate_in_code',     // Foreign key on DirectGateIn table
            'gi_id',            // Local key on FabricRollClaim table
            'code'              // Local key on GateIn table
        );
    }

    public function actedBy()
    {
        return $this->belongsTo(User::class, 'action_by', 'id');
    }
}
