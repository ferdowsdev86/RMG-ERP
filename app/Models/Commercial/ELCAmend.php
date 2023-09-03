<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ELCAmend extends Model
{
	protected $table = 'mbmcomm.elc_amends';
	protected $primaryKey = 'id';
    protected $fillable = ['elc_id','amend_no','total_qty','total_value','sales_contracts'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
