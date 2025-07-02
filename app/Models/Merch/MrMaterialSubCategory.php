<?php

namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;

class MrMaterialSubCategory extends Model
{
    protected $table= 'mr_material_sub_cat';
    public $timestamps= false;

    public function items(){
    	return $this->hasMany(McatItem::class,'mr_material_sub_cat_id','msubcat_id');
    }
}