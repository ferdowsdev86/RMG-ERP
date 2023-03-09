<?php

namespace App\Models\Commercial\Export;

use Illuminate\Database\Eloquent\Model;

class AuditSubmission extends Model
{
	protected $table = 'mbmcomm.export_audit_submission';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
