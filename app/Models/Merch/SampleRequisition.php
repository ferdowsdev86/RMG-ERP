<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SampleRequisition extends Model
{
    use SoftDeletes;
	protected $table = 'mr_sample_requisition';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
