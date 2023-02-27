<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class ExportShippingDocument extends Model
{
	protected $table = 'mbmcomm.export_shipping_documents';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
