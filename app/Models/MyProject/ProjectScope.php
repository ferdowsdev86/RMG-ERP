<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectScope extends Model
{
    use SoftDeletes;
	protected $table = 'pms.project_scopes';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'project_id',
        'scope',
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
