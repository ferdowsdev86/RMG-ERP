<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanType extends Model
{
    use SoftDeletes;

    protected $connection = 'pms';

	protected $table = 'pms.loan_types';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'name',
        'desc',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static $type = [
        1 => 'Short Term Loan',
        2 => 'Long Term Loan',
        3 => 'Lease'
    ];

    const TYPE_STL = 1;
    const TYPE_LTL = 2;
    const TYPE_LEASE = 3;

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(auth()->check()){
                $query->created_by = auth()->user()->id;
            }
        });
        static::updating(function($query){
            if(auth()->check()){
                $query->updated_by = auth()->user()->id;
            }
        });
    }
}
