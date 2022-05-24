<?php

namespace App\Models\Merch;

use App\User;
use App\Models\Merch\OrderTNAction;
use Illuminate\Database\Eloquent\Model;

class TnaActionHistory extends Model
{
	protected $table = 'mr_tna_action_history';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function order_tna_action()
    {
        return $this->belongsTo(OrderTNAction::class,'mr_order_tna_action_id','id');
    }
    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
