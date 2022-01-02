<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class LcPaymentType extends Model
{
	protected $table = 'mbmcomm.setup_lc_payment_type';
	protected $primaryKey = 'id';
    protected $fillable = ['type_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
