<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
	protected $table = 'pms.portfolios';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'name',
        'details',
        'start_date',
        'end_date',
        'status_at',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function programs(){
        return $this->hasMany(Program::class, 'portfolio_id', 'id');
    }

    public function projects(){
        return $this->hasMany(Project::class, 'portfolio_id', 'id');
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
