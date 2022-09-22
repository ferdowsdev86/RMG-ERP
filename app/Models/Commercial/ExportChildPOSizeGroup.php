<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ExportChildPOSizeGroup extends Model
{
	protected $table = 'mbmcomm.export_child_po_size_group';
	protected $primaryKey = 'id';
    protected $fillable = [
        'export_master_id','po_id','export_child_po_id',
        'mr_product_size_id','group_name','created_by','updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
