<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class InsuranceCompany extends Model
{
	protected $table = "mbmcomm.setup_insurance_company_name";
    protected $primaryKey = 'id';
    protected $guarded = [];
    public $timestamps = false;
}
