<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table= 'mr_country';
    protected $primaryKey = 'cnt_id';
    protected $fillable = ['cnt_name', 'cnt_cash_incentive', 'cnt_code'];
    public $timestamps= false;
}
