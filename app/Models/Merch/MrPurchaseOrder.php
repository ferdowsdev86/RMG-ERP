<?php

namespace App\Models\Merch;

use App\Models\Commercial\MrBuyer;
use App\User;
use App\Models\Hr\Unit;
use App\Models\Inventory\MrOrderEntry;
use Illuminate\Database\Eloquent\Model;

class MrPurchaseOrder extends Model
{
	protected $table = 'mr_purchase_order';
	protected $primaryKey = 'po_id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];



}
