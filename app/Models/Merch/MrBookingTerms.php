<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrBookingTerms extends Model
{
	protected $table = 'mr_booking_terms';
	protected $primaryKey = 'id';

    protected $dates = [
        'created_at', 'updated_at'
    ];

	protected $fillable = ['term_title','term_details'];

    public static function checkExistTermsTitle($data)
    {
    	return DB::table("mr_buyer")
    	->where('b_name', $data['march_buyer_name'])
    	->where('b_address', $data['march_buyer_address'])
    	->where('b_country', $data['country'])
    	->first();
    }
}
