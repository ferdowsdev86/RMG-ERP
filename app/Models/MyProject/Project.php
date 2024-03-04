<?php

namespace App\Models\MyProject;

use App\Models\Hr\Department;
use App\Models\PmsModels\Requisition;
use App\User;
use App\Models\Hr\Unit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Project extends Model
{
    use SoftDeletes;
	protected $table = 'pms.projects';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'portfolio_id',
        'program_id',
        'sponsor_id',
        'indent_no',
        'name',
        'work_location',
        'project_objective',
        'details',
        'items_dimension',
        'type',
        'status',
        'approved_by',
        'sponsors',
        'terms',
        'status_at',
        'risk',
        'initial_start_date',
        'initial_end_date',
        'start_date',
        'end_date',
        'requisition_tolerance',
        'days_tolerance',
        'initial_budget',
        'budget',
        'department_id',
        'assign_to',
        'is_paused',
        'is_closed',
        'close_acknowledges',
        'unit_id',
        'project_weightage',
        'short_name'
    ];

    public function portfolio(){
        return $this->hasOne(Portfolio::class, 'id', 'portfolio_id');
    }

    public function program(){
        return $this->hasOne(Program::class, 'id', 'program_id');
    }

    public function sponsor(){
        return $this->hasOne(\App\User::class, 'id', 'sponsor_id');
    }

    public function scopes(){
        return $this->hasMany(ProjectScope::class);
    }

    public function boards(){
        return $this->hasMany(ProjectBoard::class);
    }

    public function goals(){
        return $this->hasMany(ProjectGoal::class);
    }

    public function projectObjective()
    {
        return $this->belongsTo(ProjectObjective::class);
    }

    public function projectType()
    {
        return $this->hasOne(ProjectType::class, 'id', 'type');
    }

    public function deliverables()
    {
        return $this->hasMany(Deliverables::class, 'project_id', 'id');
    }

    public function departments()
    {
        return $this->morphToMany(Department::class, 'alignable', 'pms.alignables');
    }

    public function leadDepartments()
    {
        return $this->belongsTo(Department::class, "department_id");
    }

    public function weeklyStatus()
    {
        return $this->hasMany(WeeklyStatus::class,'project_id', 'id');
    }

    public function requisition()
    {
        return $this->hasMany(Requisition::class,'project_id', 'id');
    }

    public function assignUser()
    {
        return $this->belongsTo(User::class, "assign_to", "id");
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, "unit_id", "hr_unit_id");
    }

    public function workingDays()
    {
        return $this->hasMany(ProjectWorkingDay::class, "project_id", "id");
    }

    public function holidays()
    {
        return $this->hasMany(ProjectHoliday::class, "project_id", "id");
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
