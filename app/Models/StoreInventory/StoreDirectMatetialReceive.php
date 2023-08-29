<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StoreDirectMatetialReceive extends Model
{
	protected $table = 'st_dir_material_rcv';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    
    /**
    * The attributes that should be cast.
    *
    * @var array
    */
    protected $casts = [
        'additionals' => 'array',
    ];
    
    /****************************************
     * **************************************
     * ************ RELATIONSHIP ************
     * **************************************
     ****************************************/
    public function details()
    {
        return $this->belongsTo(StoreDirectMatetialReceiveDetail::class, 'receive_id', 'id');
    }
}
