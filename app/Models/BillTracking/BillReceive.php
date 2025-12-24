<?php

namespace App\Models\BillTracking;
use App\User;
use App\Models\Hr\Unit;

use App\Models\Currency;
use App\Models\Hr\Department;
use App\Models\Merch\Supplier;
use App\Models\Merch\SubContractSupplier;
use App\Models\ApprovalProcess;
use App\Models\Transport\TrBillType;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use App\Models\BillTracking\AccountHead;
use App\Models\BillTracking\Setup\BillType;
use App\Models\BillTracking\Setup\ServiceSupportBillType;
use App\Models\Commercial\BTBChildInsurance;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\BillTracking\Setup\TransportName;
use App\Models\PmsModels\Accounts\ChartOfAccount;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\PmsModels\Accounts\EntryItem;
use App\Models\Merch\SubContractInvoice;
use App\Models\Merch\MrSampleCourierChildBill;
use App\Models\Transport\TrVehicle;
use App\Models\PmsModels\LocalSupplier;

class BillReceive extends Model
{
	protected $table = 'mbm_bt.bill_receive';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    const FREIGHT_BILL_MODE_NONE = 0;
    const FREIGHT_BILL_MODE_OCEAN = 1;
    const FREIGHT_BILL_MODE_AIR = 2;
    const FREIGHT_BILL_MODE_OCEAN_AIR = 3;
    const BILL_TYPE_FREIGHT_CHARGE_EXPROT = 9;
    const BILL_TYPE_FREIGHT_CHARGE_IMPORT = 10;

    protected static $cf_bill_process = ['module'=>'Bill-Tracking', 'name'=>'Cost and Freight Bill'];
    protected static $bill_process = ['module'=>'Bill-Tracking', 'name'=>'Bill Approval'];
    protected static $sub_contract_bill_process = ['module'=>'Merchandising', 'name'=>'Sub Contract Bill'];
    protected static $tt_rtgs_process = ['module'=>'Bill-Tracking', 'name'=>'TT RTGS'];
    protected static $tt_process = ['module'=>'Bill-Tracking', 'name'=>'TT'];

    protected $with = ['bill','tr_bill_type','ss_bill_type','unit','supplier', 'bill_receive_file', 'invoice', 'com_invoice','insurance_list','costcenter','department','currencyData','submitted_by','author'];

    public static $status = [
        0 => 'Initial', 
        1 => 'Sent to HOD', 
        2 => 'HOD Rejected', 
        3 => 'Sent to Merchant', 
        4 => 'Merchant Rejected', 
        5 => 'Sent to Audit', 
        6 => 'Audit Rejected', 
        7 => 'Sent to Finance', 
        8 => 'Finance Rejected', 
        9 => 'Finance Approved', 
        10 => 'Sent Bill Reveiwer', 
        11 => 'Bill Reviewer Accept', 
        12 => 'Bill Reviewer Reject', 
        13 => 'Audit Review', 
        14 => 'Finance Reviewer',
        15 => 'Finance Rejected', 
        16 => 'Complete', 
        16 => 'Complete', 
        51 => 'Sent to CEO', 
        52 => 'Sent to DMD',
        53 => 'Sent to Management',
    ];

    public static $freightModes = [
        'None', 'Ocean', 'Air', 'Ocean/ Air',
    ];

    public static $grp_user = [
        212, 501, 511, 538
    ];

    const STATUS_AUDIT_APPROVED = 7;
    const STATUS_SENT_TO_FINANCE = 7;
    const STATUS_AUDIT_REJECTED = 6;

    public static function getStatusNameByKey($key)
    {
        return isset(self::$status[$key]) ? self::$status[$key] : null;
    }

    public static function getFreightModeByKey($key)
    {
        return isset(self::$freightModes[$key]) ? self::$freightModes[$key] : null;
    }

    public function subject()
    {
        return $this->morphTo();
    }

    public function supplier()
    {
        return $this->morphTo();
    }

    public function vehicle_no()
    {
        return $this->belongsTo(TrVehicle::class,'vehicle_id','id');
    }
    public function local_supplier()
    {
        return $this->belongsTo(LocalSupplier::class,'local_supplier_id','id');
    }

    public function truck_no()
    {
        return $this->hasMany(BillTrackingTruck::class,'bill_recieve_id','id');
    }

    public function subContractInv()
    {
        return $this->hasMany(SubContractInvoice::class, 'invoice_no','invoice_no');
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

    public function sample_courier_bills()
    {
        return $this->hasMany(MrSampleCourierChildBill::class, 'bill_receive_id', 'id');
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

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'hr_department_id');
    }
    public function costcenter()
    {
        return $this->belongsTo(CostCentre::class, 'cost_center', 'id');
    }

    public function acc_head()
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id');
    }
    public function tr_bill_type()
    {
        return $this->belongsTo(TrBillType::class, 'transport_bill_type', 'id');
    }
    public function ss_bill_type()
    {
        return $this->belongsTo(ServiceSupportBillType::class, 'service_support_bill_type', 'id');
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
    public function currencyData()
    {
        return $this->belongsTo(Currency::class,'currency','id');
    }
    public function submitted_by()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function author()
    {
        return $this->belongsTo(User::class,'author_id','id');
    }
    public function entries()
    {
        return $this->hasMany(Entry::class,'subject_id','id')->whereIn('subject_type',['Bill Provision','Bill Payable','Bill Settlement']);
    }

    public function items()
    {
        return $this->hasMany(EntryItem::class,'source','id')->whereIn('type', ['Bill Provision','Bill Payable','Bill Settlement'])->where('debit_credit', 'D');
    }

    public static function getCFBillProcess()
    {
        $module = self::$cf_bill_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function cf_bill_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','cf_bill');
    }

    public static function getBillProcess()
    {
        $module = self::$bill_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function bill_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','bill_approval');
    }

    public static function subContractGetBillProcess()
    {
        $module = self::$sub_contract_bill_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function sub_contract_bill_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','sub_contract_bill_approval');
    }

    public static function getTtRtgsProcess()
    {
        $module = self::$tt_rtgs_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function tt_rtgs_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','tt_rtgs_bill');
    }

    public static function getTTProcess()
    {
        $module = self::$tt_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function tt_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','tt_bill');
    }

}
