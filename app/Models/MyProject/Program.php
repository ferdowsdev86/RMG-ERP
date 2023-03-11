<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
	protected $table = 'pms.programs';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'portfolio_id',
        'name',
        'details',
        'start_date',
        'end_date',
        'budget',
        'weightage',
        'status_at',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function portfolio(){
        return $this->belongsTo(Portfolio::class, 'portfolio_id', 'id');
    }

    public function projects(){
        return $this->hasMany(Project::class, 'program_id', 'id');
    }

    public function projectTypes(){
        return $this->hasMany(ProgramProjectType::class);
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
