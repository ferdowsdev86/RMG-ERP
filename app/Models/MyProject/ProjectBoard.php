<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectBoard extends Model
{
    use SoftDeletes;
	protected $table = 'pms.project_boards';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'project_id',
        'member_id',
        'is_approved',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function project(){
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function member(){
        return $this->hasOne(\App\User::class, 'id', 'member_id');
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
