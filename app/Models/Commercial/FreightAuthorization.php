<?php

namespace App\Models\Commercial;

use App\User;
use Illuminate\Database\Eloquent\Model;

class FreightAuthorization extends Model
{
	protected $table = 'mbmcomm.freight_authorizations';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function merchandiser()
    {
        return $this->belongsTo(User::class, 'merchant_user_id', 'id');
    }
}
