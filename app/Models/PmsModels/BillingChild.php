<?php

namespace App\Models\PmsModels;

use App\Models\PmsModels\Grn\GoodsReceivedNote;
use Illuminate\Database\Eloquent\Model;

class BillingChild extends Model
{
	protected $table = 'pms.billing_child';
	protected $primaryKey = 'id';
    protected $fillable = ['bm_id','grn_id'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['grn'];

    public function grn()
    {
        return $this->belongsTo(GoodsReceivedNote::class,'grn_id','id');
    }
}
