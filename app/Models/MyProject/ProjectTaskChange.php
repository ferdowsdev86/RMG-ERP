<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTaskChange extends Model
{
    use SoftDeletes;
	protected $table = 'pms.project_task_changes';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'project_task_id',
        'name',
        'status',
        'initiate_time_line',
        'end_time_line',
        'remarks',
        'weightage',
        'budget',
        'change_status',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function projectTask(){
        return $this->belongsTo(ProjectTask::class);
    }

    public function requester(){
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function approver(){
        return $this->hasOne(\App\User::class, 'id', 'updated_by');
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
            }
        });
        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
            }
        });
    }
}
