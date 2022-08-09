<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class CmUploadFile extends Model
{
	protected $table = 'mbmcomm.cm_upload_files';
	protected $primaryKey = 'id';
    protected $fillable = [
        'subject_id','subject_type','file','name','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
