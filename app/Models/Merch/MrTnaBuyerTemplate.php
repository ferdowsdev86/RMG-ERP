<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrTnaBuyerTemplate extends Model
{
	protected $table = 'mr_tna_buyer_template';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function setCreatedByAttribute($value)
    {
        $this->attributes['created_by'] = auth()->user()->id;
    }

    public function setupdatedByAttribute($value)
    {
        $this->attributes['updated_by'] = auth()->user()->id;
    }
}
