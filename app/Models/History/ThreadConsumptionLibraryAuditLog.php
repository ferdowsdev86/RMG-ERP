<?php

namespace App\Models\History;

use Illuminate\Database\Eloquent\Model;

class ThreadConsumptionLibraryAuditLog extends Model
{
	protected $table = 'history.thread_consumption_library_audit_logs';
	protected $primaryKey = 'id';
    protected $fillable = [
        'table_name',
        'record_id',
        'action',
        'old_values',
        'new_values',
        'user_id'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
