<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class ProgramProjectType extends Model
{
	protected $table = 'pms.program_project_types';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'program_id',
        'project_type_id',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function program(){
        return $this->belongsTo(Program::class);
    }

    public function projectType(){
        return $this->belongsTo(ProjectType::class);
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
