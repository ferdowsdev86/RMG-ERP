<?php

namespace App\Models\GlobalSetting;

use Illuminate\Database\Eloquent\Model;
use App\Models\GlobalSetting\Bank;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use SoftDeletes;
	protected $table = 'bank_branch';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bank()
    {
        return $this->belongsTo(Bank::class,'bank_id','id');
    }
}
