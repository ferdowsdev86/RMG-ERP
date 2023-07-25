<?php
namespace App\Models\GlobalSetting;

use Illuminate\Database\Eloquent\Model;

class BankPSF extends Model
{
	protected $table = 'mbmcomm.bank_psf';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $dates = [
        'created_at', 'updated_at'
    ];

}
