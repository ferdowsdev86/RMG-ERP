<?php

namespace App\Models\BillTracking;
use App\Models\Hr\Department;
use App\Models\BillTracking\AccountHead;

use App\Models\BillTracking\Setup\BillType;
use App\Models\Merch\Supplier;
use Illuminate\Database\Eloquent\Model;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\Hr\Unit;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\Transport\TrBillType;
use App\User;

class BillReceive extends Model
{
	protected $table = 'mbm_bt.bill_receive';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function subject()
    {
        return $this->morphTo();
    }

    public function supplier()
    {
        return $this->morphTo();
    }

    public function truck_no()
    {
        return $this->hasMany(BillTrackingTruck::class,'bill_recieve_id','id');
    }
    public function bill_receive_file()
    {
        return $this->hasMany(BillReceiveFile::class,'bill_receive_id','id');
    }

    public function bill_receive_history()
    {
        return $this->hasMany(BillReceiveHistory::class,'bill_recieve_id','id');
    }
    public function insurance_list()
    {
        return $this->hasMany(BTBChildInsurance::class,'bill_rcv_id','id');
    }

    // public function supplier()
    // {
    //     return $this->belongsTo(Supplier::class,'supplier_id','sup_id');
    // }
    public function bill()
    {
        return $this->belongsTo(BillType::class,'bill_receive_type','id');
    }
    public function transport_name()
    {
        return $this->belongsTo(TransportName::class,'supplier_id','id');
    }

    public function costcenter()
    {
        return $this->belongsTo(Department::class, 'cost_center', 'hr_department_id');
    }

    public function acc_head()
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }
    public function tr_bill_type()
    {
        return $this->belongsTo(TrBillType::class, 'transport_bill_type', 'id');
    }

    public function invoice()
    {
        return $this->hasMany(BtInvoice::class,'bill_recieve_id','id');
    }
    public function com_invoice()
    {
        return $this->hasMany(BtCommercialInvoice::class,'bill_recieve_id','id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }
    public function submitted_by()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }

}
