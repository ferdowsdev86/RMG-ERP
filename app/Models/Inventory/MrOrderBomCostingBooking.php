<?php

namespace App\Models\Inventory;

use App\Models\Merch\CmPiDetail;
use App\Models\Inventory\CmPiBom;
use App\Models\Inventory\MrArticle;
use App\Models\Inventory\MrCatItem;
use App\Models\Merch\MrOrderBooking;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Inventory\MrComposition;
use Illuminate\Database\Eloquent\Model;
use App\Models\Inventory\MrConstruction;

class MrOrderBomCostingBooking extends Model
{
    public $with = ['MrCatItem','MrArticle','MrConstruction','MrComposition'];
    protected $table = 'mr_order_bom_costing_booking';
    // public function CmPiBom()
    // {
    //     return $this->hasMany(CmPiBom::class);
    // }
    protected $fillable = [
        'mr_material_category_mcat_id',
        'mr_cat_item_id',
        'mr_style_stl_id',
        'mr_supplier_sup_id',
        'order_id',
        'booking_qty',
        'booking_status'
    ];

    public function MrOrderBooking()
    {
        return $this->hasMany(MrOrderBooking::class);
    }
    public function MrCatItem()
    {
        return $this->belongsTo(MrCatItem::class);
    }
    public function MrArticle()
    {
        return $this->belongsTo(MrArticle::class);
    }
    public function MrConstruction()
    {
        return $this->belongsTo(MrConstruction::class);
    }
    public function MrComposition()
    {
        return $this->belongsTo(MrComposition::class);
    }
    public function MrOrderEntry()
    {
        return $this->belongsTo(MrOrderEntry::class, 'order_id', 'order_id');
    }

    public function pi_details()
    {
        return $this->hasMany(CmPiDetail::class,'mr_order_bom_costing_booking_id','id')->where('bom_type','order_costing');
    }
}
