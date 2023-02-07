<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BudgetForcastingDetail extends Model
{
	protected $table = 'mbmcomm.budget_forcasting_details';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
