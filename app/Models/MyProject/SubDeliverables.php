<?php

namespace App\Models\MyProject;

use App\Models\Hr\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubDeliverables extends Model
{
    use SoftDeletes;
	protected $table = 'pms.sub_deliverables';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'deliverable_id',
        'name',
        'serial',
        'weightage',
        'budget',
        'status_at',
        'start_at',
        'end_at',
        'is_parallel',
    ];

    public function scopeOrdered($query){
        return $query->orderBy('serial', 'asc');
    }

    public function deliverable()
    {
        return $this->belongsTo(Deliverables::class, 'deliverable_id', 'id');
    }

    public function projectTasks()
    {
        return $this->hasMany(ProjectTask::class, 'sub_deliverable_id', 'id');
    }

    public function departments()
    {
        return $this->morphToMany(Department::class, 'alignable');
    }

    public function users()
    {
        return $this->hasMany(SubDeliverableUser::class, 'sub_deliverable_id', 'id');
    }

    public function dependencies()
    {
        return $this->hasMany(Dependency::class, 'child_id', 'id')->where('type', 'sub-deliverable');
    }

    public function dependents()
    {
        return $this->hasMany(Dependency::class, 'parent_id', 'id')->where('type', 'sub-deliverable');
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
