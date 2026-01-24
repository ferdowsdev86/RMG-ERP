<?php

namespace App\Models\Commercial;

use App\User;
use App\Models\ApprovalProcess;
use App\Models\Commercial\CmPiBom;
use App\Models\Hr\Unit;
use App\Models\Merch\CmPiDetail;
use App\Models\Merch\CmPiDetailCash;
use App\Models\Merch\CmPiMasterTT;
use App\Models\Merch\CmPiMasterLC;
use App\Models\Merch\MrFile;
use App\Models\Merch\Supplier as MrSupplier;
use App\Models\Commercial\CmFile;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\PmsModels\Suppliers as Supplier;
class CmPiMaster extends Model
{
    use LogsActivity;
    protected $table= "cm_pi_master";
    public $timestamps= false;

    protected static $block_process = ['module'=>'Merchandising', 'name'=>'Block PI Approval'];
    protected static $tt_process = ['module'=>'Merchandising', 'name'=>'PI TT Payment Approval'];
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    protected static $logAttributes = ['pi_no', 'total_pi_qty', 'total_pi_value', 'mr_supplier_sup_id', 'pi_date', 'ship_mode', 'status', 'contract_id', 'sc_amend_id'];
    protected static $logName = 'PI';
    protected static $logOnlyDirty = true;


    public function mr_files(){
    	return $this->hasMany(MrFile::class, 'subject_id','id');
    }

    public function pi_master_bom(){
    	return $this->hasMany(CmPiBom::class, 'cm_pi_master_id','id');
    }

    public function hr_unit(){
        return $this->belongsTo(Unit::class,'unit_id','hr_unit_id');
    }

    public function supplier(){
        return $this->belongsTo(MrSupplier::class,'mr_supplier_sup_id','sup_id');
    }

    public function created_by(){
        return $this->belongsTo(User::class,'created_by','id');
    }

    public function audited_by(){
        return $this->belongsTo(User::class,'audited_by','id');
    }

    public static function getBlockPiProcess()
    {
        $module = CmPiMaster::$block_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function pi_details()
    {
        return $this->hasMany(CmPiDetail::class, 'pi_id', 'id');
    }

    public function pi_details_tt()
    {
        return $this->hasMany(CmPiDetailCash::class, 'pi_id', 'id');
    }

    public function block_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','block_pi');
    }

    public static function getTTProcess()
    {
        $module = CmPiMaster::$tt_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function tt_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name','pi_tt_payment');
    }

    public function tt_portion(){
        return $this->belongsTo(CmPiMasterTT::class,'id','pi_id');
    }

    public function lc_portion(){
        return $this->belongsTo(CmPiMasterLC::class,'id','pi_id');
    }

    public function file_info(){
        return $this->belongsTo(CmFile::class,'file_id','id');
    }

    public function sales_contract(){
        return $this->belongsTo(SalesContract::class,'contract_id','id');
    }

    // public function cm_pi_master_tt()
    // {
    //     return $this->hasMany(CmPiMasterTT::class,'pid','id');
    // }
}
