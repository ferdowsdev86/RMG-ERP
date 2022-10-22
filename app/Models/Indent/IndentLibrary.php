<?php

namespace App\Models\Indent;

use Illuminate\Database\Eloquent\Model;

class IndentLibrary extends Model
{
    protected $connection = 'oracle';
	protected $table = 'indent_library';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
