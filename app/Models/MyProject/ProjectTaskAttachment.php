<?php

namespace App\Models\MyProject;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTaskAttachment extends Model
{
    use SoftDeletes;
	protected $table = 'pms.project_task_attachments';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'project_task_id',
        'title',
        'description',
        'attachment',
        'attachment_info',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function projectTask(){
        return $this->belongsTo(ProjectTask::class);
    }

    public function uploader(){
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function editor(){
        return $this->hasOne(\App\User::class, 'id', 'updated_by');
    }

    // TODO :: boot
    // boot() function used to insert logged user_id at 'created_by' & 'updated_by'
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
