<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ExportChildPOInfo extends Model
{
   protected $table=  'mbmcomm.export_child_po_info';
    
   protected $primaryKey = 'id';

   protected $guarded = [];
}