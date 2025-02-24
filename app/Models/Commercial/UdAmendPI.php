<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class UdAmendPI extends Model
{
	protected $table = 'mbmcomm.ud_amend_pi';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function btbMaster()
    {
        return $this->belongsTo(BTBMaster::class, 'btb_master_id', 'id');
    }

    public function salesContract()
    {
        return $this->belongsTo(SalesContract::class, 'sales_contract_id', 'id');
    }
}
