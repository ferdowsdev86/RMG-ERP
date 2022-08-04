<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class LCCharge extends Model
{
	protected $table = 'mbmcomm.lc_charge';
	protected $primaryKey = 'id';
    protected $fillable = [
        "lc_open_charge","stamp_charge","credit_report_charge","vat_on_credit_report_charge",
        "lc_clause_charge","dc_amendment_charge","minimum_charge","created_by","updated_by"
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
