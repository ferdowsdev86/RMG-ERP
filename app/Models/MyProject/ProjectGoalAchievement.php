<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectGoalAchievement extends Model
{
    use SoftDeletes;
	protected $table = 'pms.project_goal_achievements';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'project_goal_id',
        'reviewer_id',
        'achievement',
        'ratings',
        'reviews',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function projectGoal(){
        return $this->belongsTo(ProjectGoal::class, 'id', 'project_goal_id');
    }

    public function reviewer(){
        return $this->hasOne(\App\User::class, 'id', 'reviewer_id');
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
