<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class IncoTerm extends Model
{
	protected $table = 'mbmcomm.setup_inco_term';
	protected $primaryKey = 'id';
    protected $fillable = ['name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
