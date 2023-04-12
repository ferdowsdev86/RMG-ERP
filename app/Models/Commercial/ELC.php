<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class ELC extends Model
{
	protected $table = 'mbmcomm.elc';
	protected $primaryKey = 'id';
    protected $fillable = [
        'elc_no','elc_date','file_id','buyer_id','buyer_bank_id','buyer_bank_branch_id','lean_bank_id','lean_bank_branch_id',
        'total_qty','total_value','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function has_elc_amend()
    {
        return $this->hasMany(ELCAmend::class,'elc_id','id')->orderBy('id','asc');
    }
}
