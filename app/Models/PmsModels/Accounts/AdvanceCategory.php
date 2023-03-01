<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvanceCategory extends Model
{
    use SoftDeletes;
	protected $table = 'pms.advance_categories';
    protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'code',
        'name',
        'chart_of_account_id',
        'description',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class);
    }

    public function entries()
    {
        return $this->hasMany(Entry::class, 'advance_category_id', 'id');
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
