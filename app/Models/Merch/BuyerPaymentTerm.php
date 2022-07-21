<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class BuyerPaymentTerm extends Model
{
	protected $table = 'buyer_payment_terms';
	protected $primaryKey = 'id';
    protected $fillable = [
        'mr_buyer_id','payment_term_id','payment_percent','day_duration','type','created_by','updated_by'
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
