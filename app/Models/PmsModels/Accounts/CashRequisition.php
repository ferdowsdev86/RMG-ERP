<?php

namespace App\Models\PmsModels\Accounts;

use Illuminate\Database\Eloquent\Model;

class CashRequisition extends Model
{
	protected $table = 'pms.cash_requisition';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];


    // public function bankAccount()
    // {
    //     return $this->belongsTo(BankAccount::class);
    // }
    // public function cheque_book_page()
    // {
    //     return $this->belongsTo(ChequeBookPage::class,'cheque_book_page_id','id');
    // }

    // public function entry()
    // {
    //     return $this->belongsTo(Entry::class);
    // }

    // public function supplierLedger()
    // {
    //     return $this->hasOne(\App\Models\PmsModels\SupplierLedgers::class, 'id', 'supplier_ledger_id');
    // }

    // public function cheques()
    // {
    //     return $this->hasMany(ChequeRegister::class, 'cheque_number', 'cheque_number');
    // }

    // public function creator()
    // {
    //     return $this->hasOne(\App\User::class, 'id', 'created_by');
    // }

    // public function editor()
    // {
    //     return $this->hasOne(\App\User::class, 'id', 'updated_by');
    // }

    
}
