<?php
namespace App\Models\Commercial;
use Illuminate\Database\Eloquent\Model;
class ApparelPaymentRelease extends Model
{
	protected $table = 'mbmcomm.apparel_payment_release';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
