<?php

namespace App\Models\Indent;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Indent extends Model
{
    protected $connection = 'oracle';
	protected $table = 'indent_master';
	//protected $primaryKey = 'indent_no';
    protected $guarded = [];
   
    // protected $dates = [
    //     'created_at', 'updated_at'
    // ];
    public $timestamps = false;
    public function indent_child()
    {
        return $this->hasMany(IndentChild::class,'indent_no','indent_no');
    }



    
}
