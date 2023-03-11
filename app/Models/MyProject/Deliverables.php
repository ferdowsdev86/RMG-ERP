<?php

namespace App\Models\MyProject;

use App\Models\Hr\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deliverables extends Model
{
    use SoftDeletes;
	protected $table = 'pms.deliverables';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'project_id',
        'name',
        'serial',
        'weightage',
        'status_at',
        'start_at',
        'end_at',
        'is_parallel',
        'budget',
        'is_closed'
    ];

    public function scopeOrdered($query){
        return $query->orderBy('serial', 'asc');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function subDeliverables()
    {
        return $this->hasMany(SubDeliverables::class, 'deliverable_id', 'id');
    }

    public function dependencies()
    {
        return $this->hasMany(Dependency::class, 'child_id', 'id')->where('type', 'deliverable');
    }

    public function dependents()
    {
        return $this->hasMany(Dependency::class, 'parent_id', 'id')->where('type', 'deliverable');
    }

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
