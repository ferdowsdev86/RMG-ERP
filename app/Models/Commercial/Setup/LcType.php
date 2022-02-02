<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;

class LcType extends Model
{
	protected $table = 'mbmcomm.setup_lc_type';
	protected $primaryKey = 'id';
    protected $fillable = ['lc_type_name'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
