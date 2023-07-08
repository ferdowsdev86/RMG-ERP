<?php

namespace App\Models\StoreInventory;

use Illuminate\Database\Eloquent\Model;

class StoreDirectStationaryReceive extends Model
{
	protected $table = 'st_dir_stationary_rcv';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    
    /**
    * The attributes that should be cast.
    *
    * @var array
    */
    protected $casts = [
        'additionals' => 'array',
    ];
    
    // public function category()
    // {
    //     return $this->belongsTo(MrMatarialCatagory::class, 'mcat_id', 'mcat_id');
    // }
    
    // public function unit()
    // {
    //     return $this->belongsTo(Unit::class, 'hr_unit_id', 'hr_unit_id');
    // }

    // public function buyer()
    // {
    //     return $this->mr_buyer_id ? $this->belongsTo(MrBuyer::class, 'mr_buyer_id', 'b_id') : null;
    // }

    // public function supplier()
    // {
    //     return $this->mr_supplier_id ? $this->belongsTo(MrSupplier::class, 'mr_supplier_id', 'sup_id') : null;
    // }

    // public function file()
    // {
    //     return $this->cm_file_id ? $this->belongsTo(CFile::class, 'cm_file_id', 'file_no') : null;
    // }

    // public function item()
    // {
    //     return $this->belongsTo(MrCatItem::class, 'mr_item_id', 'id');
    // }

    // public function article()
    // {
    //     return $this->mr_article_id ? $this->belongsTo(MrArticle::class, 'mr_article_id', 'id') : null;
    // }

    // public function style()
    // {
    //     return $this->belongsTo(Style::class, 'mr_style_no', 'stl_no');
    // }

    // public function color()
    // {
    //     return $this->mr_material_color_id ? $this->belongsTo(MaterialColor::class, 'mr_material_color_id', 'clr_id') : null;
    // }
}
