<?php

namespace App\Models\Hr;

use App\Models\Hr\AssessmentApproval;
use Illuminate\Database\Eloquent\Model;

class AssessmentApproval extends Model
{
	protected $table = 'hr_assessment_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
