<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;

class BankDocSubmission extends Model
{
	protected $table = 'mbmcomm.bank_doc_submission';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
