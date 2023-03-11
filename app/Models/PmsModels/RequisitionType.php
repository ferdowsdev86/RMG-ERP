<?php

namespace App\Models\PmsModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequisitionType extends Model
{
    protected $table = 'pms.requisition_types';

    use SoftDeletes;
    protected $fillable = ['name'];

    public function requisitionItem()
    {
        return $this->hasMany(RequisitionItem::class, 'type_id', 'id');
    }
}
