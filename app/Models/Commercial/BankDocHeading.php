<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BankDocHeading extends Model
{
	protected $table = 'mbmcomm.bank_doc_headings';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
