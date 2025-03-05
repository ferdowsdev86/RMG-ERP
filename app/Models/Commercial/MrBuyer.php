<?php

namespace App\Models\Commercial;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierLedgers;

class MrBuyer extends Model
{
    protected $table = "mr_buyer";
    protected $primaryKey = 'b_id';

    const JCP = 44;
    const LEVIS = 68;
    const QLC = 167;

    public static $orderShareGroup = [MrBuyer::LEVIS, MrBuyer::QLC];

    public function supplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_id', 'b_id')->where('supplier_type', 9);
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
