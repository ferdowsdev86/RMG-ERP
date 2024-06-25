<?php

namespace App\Models\PmsModels\Accounts;

use Carbon\Carbon;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\LTLMonthlyPrincipal;

class LTLDraw extends Model
{
	protected $table = 'pms.ltl_draws';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'ltl_id',
        'draw_date',
        'draw_amount',
        'journal_master_id'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];


    /**
     * ***********************************
     *************************************
     ************* ACCESSOR **************
     *************************************
     * ***********************************
     */

    /**
     * ***********************************
     *************************************
     *************** SCOPE ***************
     *************************************
     * ***********************************
     */

    /**
     * ***********************************
     *************************************
     *********** RELATIONSHIP ************
     *************************************
     * ***********************************
     */

    public function loan()
    {
        return $this->belongsTo(LTL::class, 'ltl_id', 'id');
    }

    /**
     * ***********************************
     *************************************
     *************** BOOT ****************
     *************************************
     * ***********************************
     */
    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
                $query->created_at = Carbon::now();
            }
        });

        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
                $query->updated_at = Carbon::now();
            }
        });
    }
}
