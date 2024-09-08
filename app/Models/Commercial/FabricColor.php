<?php

namespace App\Models\Commercial;

use App\Models\Commercial\ImportMaster;
use Illuminate\Database\Eloquent\Model;

class FabricColor extends Model
{
	protected $table = 'mbmcomm.fabric_colors';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function import_master()
    {
        return $this->belongsTo(ImportMaster::class,'import_master_id','id');
    }

    public function rolls()
    {
        return $this->hasMany(FabricColorRoll::class,'fc_id','id')->orderBy('id','asc');
    }

}
