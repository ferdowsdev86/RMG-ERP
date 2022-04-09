<?php

namespace App\Models\Store;

use Illuminate\Database\Eloquent\Model;

class IssueDetails extends Model
{
	protected $table = 'mbm_store.issue_details';
    protected $primaryKey = 'id';
    protected $fillable = ['item_id','uom_id','rack_id','issue_id','qty','description', 'request_qty','price','stock_qty'];

    protected $dates = [
        'created_at', 'updated_at'
    ];
}
