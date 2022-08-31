<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Merch\Buyer;
use App\Models\Merch\MrTeamUser;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class MrTeam extends Model
{
    use LogsActivity;
	protected $table = 'mr_teams';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $appends = ['status_text'];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected static $logName = 'mr_teams';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['team_name','mr_buyer_id','status'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }

    public function getStatusTextAttribute()
    {
        if($this->status == 0){
            return 'In Active';
        }else{
            return 'Active';
        }
    }

    public function buyer()
    {
        return $this->belongsTo(Buyer::class,'mr_buyer_id','b_id');
    }

    public function team_user()
    {
        return $this->belongsToMany(User::class,'mr_team_user','mr_team_id','user_id','id','id')
        ->withPivot('id','serial','team_lead','status')
        ->withTimestamps(); 
    }

    public function users()
    {
        return $this->hasMany(MrTeamUser::class,'mr_team_id','id')
        ->orderBy('id','asc');
    }


    

}
