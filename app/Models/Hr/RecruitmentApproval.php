<?php

namespace App\Models\Hr;

use App\Models\Hr\RecruitmentApproval;
use Illuminate\Database\Eloquent\Model;

class RecruitmentApproval extends Model
{
	protected $table = 'recruitment_approval';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function getWorkerById($workerId)
    {
        return RecruitmentApproval::where('recruit_id', $workerId)->orderBy('stage_status', 'asc')->get();
    }
}
