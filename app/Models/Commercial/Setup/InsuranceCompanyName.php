<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class InsuranceCompanyName extends Model
{
	protected $table = 'mbmcomm.setup_insurance_company_name';
	protected $primaryKey = 'id';
    protected $fillable = ['company_name','short_code','address','mc_code','email','branch_name', 'rate','created_by','updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
