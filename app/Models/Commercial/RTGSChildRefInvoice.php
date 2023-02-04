<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class RTGSChildRefInvoice extends Model
{
	protected $table = 'mbmcomm.rtgs_child_ref_invoice';
	protected $primaryKey = 'id';
    protected $fillable = ['rtgs_master_id','rtgs_child_ref_id','export_master_id','amount'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
