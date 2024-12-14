<?php
namespace App\Models\PmsModels;

use App\Models\PmsModels\Accounts\Entry;
use Awobaz\Compoships\Database\Eloquent\Model;

class EmployeeLedger extends Model
{
	protected $table = 'pms.employee_ledgers';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subject(){
        return $this->morphTo();
    }

    public function entry() 
    {
        return $this->belongsTo(Entry::class);
    }
}
