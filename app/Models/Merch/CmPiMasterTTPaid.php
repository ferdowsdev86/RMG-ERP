<?php

namespace App\Models\Merch;
use Illuminate\Database\Eloquent\Model;

class CmPiMasterTTPaid extends Model{
	protected $table = 'cmpm_tt_paid';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

}