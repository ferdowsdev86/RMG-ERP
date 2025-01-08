<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\Commercial\Bank\CmFile;
class ImportFoc extends Model
{
	protected $table = 'mbmcomm.import_foc';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function foc_child()
    {
        return $this->hasMany(ImportFocChild::class,'foc_import_id','id');
    }

    public function file()
    {
        return $this->belongsTo(CmFile::class,'file_id','id');
    }
}
