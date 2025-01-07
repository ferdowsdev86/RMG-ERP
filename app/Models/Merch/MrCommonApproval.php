<?php

namespace App\Models\Merch;

use App\User;
use App\Models\ApprovalProcessDetails;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class MrCommonApproval extends Model
{
	protected $table = 'mr_common_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    CONST STATUS_TO_APPROVAL = 5;


    const STATUS_APPROVED = 1;

    public function process_details()
    {
        return $this->belongsTo(ApprovalProcessDetails::class,'process_id','id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function modifier()
    {
        return $this->belongsTo(User::class,'updated_by','id');
    }
    public function approver()
    {
        return $this->belongsTo(User::class,'causer_id','id');
    }

    /**
     * Get the model that the child belongs to.
     */
    public function subject(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'subject_type', 'subject_id');
    }

}
