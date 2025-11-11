<?php

namespace App\Models\Commercial;

use App\Models\Merch\Country;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class MrBuyer extends Model
{
    protected $table = "mr_buyer";
    protected $primaryKey = 'b_id';
    protected $guarded = [];

    const JCP = 44;
    const LEVIS = 68;
    const QLC = 167;

    public static $orderShareGroup = [MrBuyer::LEVIS, MrBuyer::QLC];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'b_id')->where('supplier_type', 9);
    }

    public function country_ageing()
    {
       return $this->belongsToMany(
            Country::class,
            'mbmcomm.buyer_country_wise_ageing', // pivot table name
            'buyer_id',  // foreign key on pivot for current model (Buyer)
            'country_id' // foreign key on pivot for related model (Country)
        )->withPivot(['id', 'ageing','created_by','updated_by'])
        ->withTimestamps();
    }

    public $nameColumn = 'b_shortname';
    public function setColumnNames($nameColumn='b_shortname')
    {
        $this->nameColumn = $nameColumn;
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'cnt_id', 'cnt_id');
    }
}
