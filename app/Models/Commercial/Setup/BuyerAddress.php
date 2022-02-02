<?php

namespace App\Models\Commercial\Setup;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merch\Buyer;
use App\Models\Merch\Country;

class BuyerAddress extends Model
{
	protected $table = 'mbmcomm.setup_buyer_address';
	protected $primaryKey = 'id';
    protected $fillable = ['mr_buyer_id','mr_country_id','address'];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function buyer()
    {
        return $this->belongsTo(Buyer::class, 'mr_buyer_id', 'b_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'mr_country_id', 'cnt_id');
    }
}
