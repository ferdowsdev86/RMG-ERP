<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;



class SupplierContact extends Model
{
    protected $fillable = [
        'sup_id'
    ];
    protected $table= 'mr_sup_contact_person_info';
    public $timestamps= false;
}
