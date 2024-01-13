<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChequeBookPage extends Model
{
    use SoftDeletes;
	protected $table = 'pms.cheque_book_pages';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'cheque_book_id',
        'page_number',
        'is_damaged',
        'damaged_at',
        'damage_reason',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];
    protected $with = ['chequeBook'];
    public function chequeBook()
    {
        return $this->belongsTo(ChequeBook::class);
    }

    public function entries()
    {
        return $this->hasMany(ChequeBookPageEntry::class);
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
