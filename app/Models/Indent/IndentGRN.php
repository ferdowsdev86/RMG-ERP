<?php

namespace App\Models\Indent;

use Illuminate\Database\Eloquent\Model;

class IndentGRN extends Model
{
    protected $connection = 'oracle';
	protected $table = 'indent_grn_n_store_rcv';
	//protected $primaryKey = 'id';
    protected $guarded = [];
    // public $timestamps = false;

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
