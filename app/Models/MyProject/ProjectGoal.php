<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectGoal extends Model
{
    use SoftDeletes;
    protected $table = 'pms.project_goals';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'project_id',
        'goal',
        'description',
        'expectation',
        'created_by',
        'updated_by',
    ];

    public function project(){
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function achievements(){
        return $this->hasMany(ProjectGoalAchievement::class, 'project_goal_id', 'id');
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
