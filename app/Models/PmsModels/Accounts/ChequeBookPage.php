<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Accounts\ChequeRegister;

class ChequeBookPage extends Model
{
    use SoftDeletes;
	protected $table = 'pms.cheque_book_pages';
	protected $primaryKey = 'id';
    protected $guarded = [];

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

    public function chequeRegister()
    {
        return $this->hasMany(ChequeRegister::class,'cheque_book_page_id','id');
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
