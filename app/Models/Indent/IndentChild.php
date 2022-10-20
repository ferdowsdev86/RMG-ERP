<?php

namespace App\Models\Indent;

use Illuminate\Database\Eloquent\Model;

class IndentChild extends Model
{
    protected $connection = 'oracle';
	protected $table = 'indent_child';
	//protected $primaryKey = 'indent_no';
    protected $guarded = [];

    public $timestamps = false;
    // protected $dates = [
    //     'created_at', 'updated_at'
    // ];
}
