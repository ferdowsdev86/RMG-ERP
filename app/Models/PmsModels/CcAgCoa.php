<?php

namespace App\Models\PmsModels;

use App\Models\PmsModels\Accounts\AccountGroup;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\CostCentre;
use Illuminate\Database\Eloquent\Model;

class CcAgCoa extends Model
{
	protected $table = 'pms.product_cc_ag_coa';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    protected $with = ['cost_center','account_group','coa','product'];

    public function cost_center()
    {
        return $this->belongsTo(CostCentre::class,'cc_id','id');
    }
    public function account_group()
    {
        return $this->belongsTo(AccountGroup::class,'ag_id','id');
    }
    public function coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'coa_id','id');
    }

    public function product()
    {
        return $this->morphTo();
    }
}
