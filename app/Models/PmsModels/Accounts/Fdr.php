<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class Fdr extends Model
{
	protected $table = 'pms.fdr';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function reference_fdr()
    {
        return $this->belongsTo(Fdr::class,'renewal_ref_id','id');
    }

}
