<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FiscalYear extends Model
{
    use SoftDeletes;

	protected $table = 'pms.fiscal_years';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'title',
        'start',
        'end',
        'closed',
        'created_by',
        'updated_by',
        'deleted_at',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function entries()
    {
        return $this->hasMany(Entry::class);
    }

    public function fromFiscalYearClosing(){
        return $this->hasOne(FiscalYearClosing::class, 'from_fiscal_year_id', 'id');
    }

    public function toFiscalYearClosing(){
        return $this->hasOne(FiscalYearClosing::class, 'to_fiscal_year_id', 'id');
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(\Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(\Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }
}
