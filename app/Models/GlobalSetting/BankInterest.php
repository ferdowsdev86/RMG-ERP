<?php
namespace App\Models\GlobalSetting;

use App\Models\GlobalSetting\Bank;
use Illuminate\Database\Eloquent\Model;

class BankInterest extends Model
{
	protected $table = 'bank_interest';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function bank(){
        return $this->belongsTo(Bank::class,'bank_id','id');
    }
}
