<?php

namespace App\Models\Compliance;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComplianceItemTransaction extends Model
{
    use SoftDeletes;
	protected $table = 'compliance_item_transactions';
	protected $primaryKey = 'id';
    protected $fillable = ['unit','item_id','transaction_item_id','paid_amount','paid_date','created_by','updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function item()
    {
        return $this->belongsTo(ComplianceItemModel::class, 'item_id', 'id');
    }
}
