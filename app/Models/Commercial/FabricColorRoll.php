<?php

namespace App\Models\Commercial;

use App\Models\Commercial\FabricColor;
use App\Models\Commercial\ImportMaster;
use Illuminate\Database\Eloquent\Model;

class FabricColorRoll extends Model
{
	protected $table = 'mbmcomm.fabric_color_rolls';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function import_master()
    {
        return $this->belongsTo(ImportMaster::class,'import_master_id','id');
    }

    public function fabric_color()
    {
        return $this->belongsTo(FabricColor::class,'fc_id','id');
    }
}
