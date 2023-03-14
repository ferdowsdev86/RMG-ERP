<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountGroup extends Model
{
    use SoftDeletes;
	protected $table = 'pms.account_groups';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $fillable = [
        'parent_id',
        'code',
        'name',

        'group_code_starts_at',
        'group_code_ends_at',
        'coa_code_starts_at',
        'coa_code_ends_at',

        'account_class_id',
        'is_reviewed',
        'is_assessed',
        'is_approved',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function accountClass()
    {
        return $this->belongsTo(AccountClass::class);
    }

    public function parent()
    {
        return $this->hasOne(AccountGroup::class, 'id', 'parent_id');
    }

    public function childrenGroups()
    {
        return $this->hasMany(AccountGroup::class, 'parent_id', 'id')->with('childrenGroups');
    }

    public function chartOfAccounts()
    {
        return $this->hasMany(ChartOfAccount::class);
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
