<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Hr\Unit;

class PassbookVolume extends Model
{
	protected $table = 'mbmcomm.setup_passbook_volume';
	protected $primaryKey = 'id';
    protected $fillable = ['unit_id','page_no','volume_no'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }
}
