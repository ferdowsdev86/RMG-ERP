<?php

namespace App\Models\Merch;

use App\User;
use Illuminate\Database\Eloquent\Model;

class PaymentTerm extends Model
{
	protected $table = 'payment_terms';
	protected $primaryKey = 'id';
    protected $fillable = [ 'term', 'percentage', 'days', 'type', 'remarks', 'status', 'created_by', 'updated_by'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function created_by()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function updated_by()
    {
        return $this->belongsTo(User::class,'updated_by','id');
    }
}
