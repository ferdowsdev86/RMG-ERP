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

    public function department()
    {
        return $this->hasOne(IndentDepartment::class,'code','department_code');
    }

    public function indent_library()
    {
        return $this->hasOne(IndentLibrary::class,'item_code','item_code');
    }
}
