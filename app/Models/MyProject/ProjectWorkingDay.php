<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class ProjectWorkingDay extends Model
{
	protected $table = 'pms.project_working_days';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'project_id',
        'day',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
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
