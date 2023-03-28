<?php

namespace App\Models\Commercial;

use App\Models\Hr\Unit;
use App\Models\Commercial\CmPiBom;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class CmPiMaster extends Model
{
    use LogsActivity;
	// public $with = ['pi_master_bom'];
    protected $table= "cm_pi_master";
    public $timestamps= false;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    protected static $logAttributes = ['id', 'pi_no', 'total_pi_qty', 'total_pi_value'];
    protected static $logName = 'PI';
    protected static $logOnlyDirty = true;

    public function pi_master_bom(){
    	return $this->hasMany(CmPiBom::class, 'cm_pi_master_id','id');
    }

    public function hr_unit(){
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    
}
