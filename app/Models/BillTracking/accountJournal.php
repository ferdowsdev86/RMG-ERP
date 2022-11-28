<?php

namespace App\Models\BillTracking;

use Illuminate\Database\Eloquent\Model;

class accountJournal extends Model
{
	protected $table = 'mbm_bt.bt_acc_journal';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
