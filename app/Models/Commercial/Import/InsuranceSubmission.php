<?php

namespace App\Models\Commercial\Import;

use Illuminate\Database\Eloquent\Model;

class InsuranceSubmission extends Model
{
	protected $table = 'mbmcomm.import_insurance_submission';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
