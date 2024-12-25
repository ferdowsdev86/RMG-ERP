<?php
namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class MonthlyDollarRate extends Model
{

    protected $table = 'pms.monthly_dollar_rates';

    protected $primaryKey = 'id';

    protected $guarded = [];
}
