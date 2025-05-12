<?php

namespace App\Models\Commercial;

use App\Models\Commercial\BillOfEntry;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CmBankAcceptanceImp extends Model
{
    use SoftDeletes;
	protected $table = 'mbmcomm.cm_bank_acceptance_imp';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'dad_lock_status'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bill_entry()
    {
        return belongsTo(BillOfEntry::class, 'cm_imp_data_entry_id','id');
    }
}
