<?php

namespace App\Models\Merch;

use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\MaterialColorAttach;
use Illuminate\Database\Eloquent\Model;

class MaterialColor extends Model
{
    protected $table= 'mr_material_color';
    protected $primaryKey = 'clr_id';
    protected $guarded = [];
    public $timestamps= false;

    public function attached_files()
    {
    	return $this->hasMany(MaterialColorAttach::class, 'clr_id', 'clr_id');
    }
    public function mrOrderEntry()
    {
    	return $this->hasMany(MrOrderEntry::class, 'mr_style_stl_id', 'clr_id');
    }
}
