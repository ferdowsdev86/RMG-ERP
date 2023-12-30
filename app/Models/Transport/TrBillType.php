<?php

namespace App\Models\Transport;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\ChartOfAccount;

class TrBillType extends Model
{
	protected $table = 'mbm_transport.tr_bill_types';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function acc_head()
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }
}
