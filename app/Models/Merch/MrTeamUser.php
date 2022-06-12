<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Merch\MrTeam;
use Illuminate\Database\Eloquent\Model;

class MrTeamUser extends Model
{
	protected $table = 'mr_team_user';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function team()
    {
        return $this->belongsTo(MrTeam::class,'mr_team_id','id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
