<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class CifCptMaster extends Model
{
	protected $table = 'mbmcomm.cif_cpt_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
