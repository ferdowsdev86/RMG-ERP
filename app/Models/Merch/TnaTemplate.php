<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class TnaTemplate extends Model
{
    protected $table= 'mr_tna_template';

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $guarded = [];

    public function buyer_template()
    {
        return $this->belongsToMany(Buyer::class,'mr_tna_buyer_template','mr_tna_template_id','mr_buyer_b_id','id','b_id')
        ->withPivot('id')
        ->withTimestamps(); 
    }
    public function template_library()
    {
        return $this->belongsToMany(TnaLibrary::class,'mr_tna_template_to_library','mr_tna_template_id','mr_tna_library_id','id','id')
        ->withPivot('id','offset_day')
        ->withTimestamps(); 
    }
}
