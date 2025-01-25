<?php
namespace App\Models\PmsModels;
use Illuminate\Database\Eloquent\Model;

class CoaOb extends Model{
    protected $table = 'pms.coa_opening_balances';
    protected $fillable = [
        'coa_id',
        'balance_type',
        'unit_id',
        'amount',
        'created_by'
    ];

    protected $date = [
        'created_at', 'updated_at'
    ];
}