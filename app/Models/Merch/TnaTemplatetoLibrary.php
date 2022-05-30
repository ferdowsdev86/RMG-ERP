<?php

namespace App\Models\Merch;

use App\Models\Merch\TnaLibrary;
use App\Models\Merch\TnaTemplate;
use Illuminate\Database\Eloquent\Model;

class TnaTemplatetoLibrary extends Model
{
    protected $table= 'mr_tna_template_to_library';
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function template()
    {
        return $this->belongsTo(TnaTemplate::class,'mr_tna_template_id','id');
    }
    public function library()
    {
        return $this->belongsTo(TnaLibrary::class,'mr_tna_library_id','id');
    }
}
