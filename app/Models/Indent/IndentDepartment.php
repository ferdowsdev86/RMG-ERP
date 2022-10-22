<?php

namespace App\Models\Indent;

use Illuminate\Database\Eloquent\Model;

class IndentDepartment extends Model
{
    protected $connection = 'oracle';
	protected $table = 'indent_department';
	//protected $primaryKey = 'id';
    protected $guarded = [];
   // public $timestamps = false;

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
