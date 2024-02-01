<?php
namespace App\Models;

use App\Models\PmsModels\Accounts\Currency as AccountsCurrency;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
	protected $table = 'currencies';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['pms_currency'];

    public function pms_currency()
    {
        return $this->hasOne(AccountsCurrency::class,'mr_currency_id','id');
    }
}
