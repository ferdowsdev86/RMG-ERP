<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChequeBookPageEntry extends Model
{
    use SoftDeletes;
	protected $table = 'pms.cheque_book_page_entries';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'cheque_book_page_id',
        'entry_id',
        'created_by',
        'updated_by',
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function chequeBookPage()
    {
        return $this->belongsTo(ChequeBookPage::class);
    }

    public function entry()
    {
        return $this->hasOne(\App\Models\PmsModels\Accounts\Entry::class, 'id', 'entry_id');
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
