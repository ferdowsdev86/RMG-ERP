<?php

namespace App\Models\MyProject;

use App\Models\Hr\Department;
use App\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTask extends Model
{
    use SoftDeletes;
	protected $table = 'pms.project_tasks';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'parent_id',
        'sub_deliverable_id',
        'name',
        'serial',
        'status',
        'hour',
        'initiate_time_line',
        'end_time_line',
        'remarks',
        'weightage',
        'budget',
        'user_id',
        'is_parallel',
    ];

    public function scopeOrdered($query){
        return $query->orderBy('serial', 'asc');
    }

    public function subTasks()
    {
        return $this->hasMany(ProjectTask::class, 'parent_id', 'id');
    }

    public function parentTask()
    {
        return $this->hasOne(ProjectTask::class, 'id', 'parent_id');
    }

    public function subDeliverable()
    {
        return $this->belongsTo(SubDeliverables::class, 'sub_deliverable_id', 'id');
    }

    public function departments()
    {
        return $this->morphToMany(Department::class, 'alignable');
    }

    public function attachments()
    {
        return $this->hasMany(ProjectTaskAttachment::class);
    }

    public function changes()
    {
        return $this->hasMany(ProjectTaskChange::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function requisitions()
    {
        return $this->hasMany(\App\Models\PmsModels\Requisition::class, 'project_task_id', 'id');
    }

    public function dependencies()
    {
        return $this->hasMany(Dependency::class, 'child_id', 'id')->where('type', 'task');
    }

    public function dependents()
    {
        return $this->hasMany(Dependency::class, 'parent_id', 'id')->where('type', 'task');
    }

    // TODO :: boot
    // boot() function used to insert logged user_id at 'created_by' & 'updated_by'
    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }
}
