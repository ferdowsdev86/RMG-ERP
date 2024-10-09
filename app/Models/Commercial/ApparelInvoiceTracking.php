<?php
namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ApparelInvoiceTracking extends Model
{
	protected $table = 'mbmcomm.apparel_invoice_tracking';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
