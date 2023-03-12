<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class Dependency extends Model
{
	protected $table = 'pms.dependencies';
    protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $fillable = [
        'type',
        'parent_id',
        'child_id',
        'created_by',
        'updated_by',
    ];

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
