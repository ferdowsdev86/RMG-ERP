<?php
namespace App\Models\PmsModels;

use App\User;
use App\Models\Hr\Unit;
use App\Models\Employee;
use App\Models\BaseModel;
use App\Models\PmsModels\IOUPO;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Accounts\Currency;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\ChartOfAccount;

class IOU extends BaseModel
{
	protected $table = 'pms.iou';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function ijo()
    {
        return $this->hasMany(IOUPO::class,'iou_id','id')->selectRaw('iou_po.iou_id,COUNT(iou_po.id) as total_ijo')->groupBy('iou_po.iou_id');
    }

    public function po()
    {
        return $this->belongsToMany(PurchaseOrder::class,'pms.iou_po','iou_id','po_id','id','id')
        ->withPivot('id', 'qty', 'amount','aj_status','aj_amount')
        ->withTimestamps();
    }

    public function receiver()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function iou_approver()
    {
        return $this->belongsTo(User::class,'iou_approved_by','id');
    }

    public function employee()
    {
        return $this->belongsTo(User::class,'employee_id','id');
    }

    public function fiscalYear()
    {
        return $this->belongsTo(FiscalYear::class,'fy_id','id');
    }

    public function debit_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'dr_coa_id','id');
    }

    public function credit_coa()
    {
        return $this->belongsTo(ChartOfAccount::class,'cr_coa_id','id');
    }

    public function cost_center()
    {
        return $this->belongsTo(CostCentre::class,'cost_center_id','id');
    }
    public function unit()
    {
        return $this->belongsTo(Unit::class,'hr_unit_id','hr_unit_id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class,'pcr_id','id');
    }

    public function hod()
    {
        return $this->belongsTo(User::class,'iou_approved_by','id');
    }
    public function approver()
    {
        return $this->belongsTo(User::class,'approved_by','id');
    }
    public function paid_by()
    {
        return $this->belongsTo(User::class,'paid_by','id');
    }


     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $_iou_code;
    protected $_iou_from_date;
    protected $_iou_to_date;
    protected $_paid_from_date;
    protected $_paid_to_date;
    protected $_status;
    protected $_iou_approval_status;
    protected $_approval_status;
    protected $_hr_unit_id;
    protected $_cash_refund;
    protected $_department_id;
    protected $_user_id = [];
    protected $_paid_by = [];

    //methods to set custom search property value
    public function setIOUCode($iou_code)
    {
        $this->_iou_code = $iou_code;
    }
    public function setUserID($user_id)
    {
        $this->_user_id = $user_id;
    }
    public function setPaidBy($paid_by)
    {
        $this->_paid_by = $paid_by;
    }
    public function setUnitID($hr_unit_id)
    {
        $this->_hr_unit_id = $hr_unit_id;
    }
    public function setCashRefund($cash_refund)
    {
        $this->_cash_refund = $cash_refund;
    }
    public function setDepartmentID($department_id)
    {
        $this->_department_id = $department_id;
    }
    public function setFromDate($iou_from_date)
    {
        $this->_iou_from_date = $iou_from_date;
    }
    public function setToDate($iou_to_date)
    {
        $this->_iou_to_date = $iou_to_date;
    }
    public function setPaidFromDate($paid_from_date)
    {
        $this->_paid_from_date = $paid_from_date;
    }
    public function setPaidToDate($paid_to_date)
    {
        $this->_paid_to_date = $paid_to_date;
    }
    public function setIOUApprovalStatus($iou_approval_status)
    {
        $this->_iou_approval_status = $iou_approval_status;
    }
    public function setFinaneApprovalStatus($approval_status)
    {
        $this->_approval_status = $approval_status;
    }


    private function get_datatable_query()
    {
        $this->column_order = ['id', 'iou_code', 'iou_date',null, 'total_amount','iou_approval_status','status', 'approval_status', null];

        $query = self::with(['ijo','employee:id,name,associate_id']);

        if(!auth()->user()->hasRole('Super Admin'))
        {
            if(in_array(auth()->user()->id,[215,216]))
            {
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->whereIn('reporting_to',['06D027013E','09C027010E']);
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                $query->where(function($q)  use ($includeUsers){
                    $q->whereIn('created_by',$includeUsers);
                });
            } else if(auth()->user()->hasRole(['Unit IOU Approve'])){
                $includeUsers = User::with('employee')
                ->whereHas('employee',function($q){
                    $q->where('as_unit_id', auth()->user()->employee->as_unit_id);
                })->pluck('id')->toArray();
                array_push($includeUsers, auth()->user()->id);
                $query->where(function($q){
                    $q->where('hr_unit_id', auth()->user()->employee->as_unit_id);
                });
            }else{
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->where('reporting_to',auth()->user()->associate_id);
                    // if(auth()->user()->id == 367){
                    //     $q->orWhere('associate_id', '21E020033C');
                    // }
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                $query->where(function($q)  use ($includeUsers){
                    $q->whereIn('created_by',$includeUsers);
                });
            }
        }

        //search query
        if (!empty($this->_iou_code)) {
            $query->where('iou_code', 'like', '%' . $this->_iou_code . '%');
        }
        if (!empty($this->_iou_from_date) && !empty($this->_iou_to_date)) {
            $query->whereBetween('iou_date', [$this->_iou_from_date,$this->_iou_to_date]);
        }

        if (!empty($this->_user_id) && count($this->_user_id) > 0) {
            $query->whereIn('created_by', $this->_user_id);
        }
        if ($this->_iou_approval_status != '') {
            $query->where('iou_approval_status', $this->_iou_approval_status);
        }
        if ($this->_approval_status != '') {
            $query->where('approval_status', $this->_approval_status);
        }
        $query->orderBy('iou_approval_status','asc');

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->order)) {
            $query->orderBy(key($this->order), $this->order[key($this->order)]);
        }
        return $query;
    }

    public function getDatatableList()
    {
        $query = $this->get_datatable_query();
        if ($this->lengthVlaue != -1) {
            $query->offset($this->startVlaue)->limit($this->lengthVlaue);
        }
        return $query->get();
    }

    public function count_filtered()
    {
        $query = $this->get_datatable_query();
        return $query->get()->count();
    }

    public function count_all()
    {
        return self::toBase()->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/
    protected $forder = ['iou.id' => 'desc'];
    private function get_datatable_query_finance()
    {
        $this->column_order = ['id', 'iou_code', 'iou_date',null, 'total_amount','employee','status', 'approval_status', null];

        $query = DB::table('pms.iou as iou')
        ->join('users as employee','iou.employee_id','employee.id')
        ->join('hr_as_basic_info as employee_info','employee.associate_id','employee_info.associate_id')
        ->join('users as hod','iou.iou_approved_by','hod.id')
        ->leftJoin('users as approver','iou.approved_by','approver.id')
        ->leftJoin('users as paidby','iou.paid_by','paidby.id')
        ->leftJoin('hr_unit as unit','iou.hr_unit_id','unit.hr_unit_id')
        ->selectRaw("iou.id,iou.iou_code, iou.iou_category,iou.finance_sent_dt,employee.name as emp_name,employee.associate_id as emp_associate_id,
        hod.name as hod_name,hod.associate_id as hod_associate_id,employee_info.as_department_id,unit.hr_unit_short_name,unit.hr_unit_name,
        approver.name as approver_name,approver.associate_id as approver_associate_id,
        paidby.name as paidby_name,paidby.associate_id as paidby_associate_id,
        iou.approval_status,iou.approved_date,iou.paid_date,iou.cr_coa_id,iou.total_amount,iou.paid_amount,iou.paid_status,iou.aj_status,iou.total_rcvd_amount
        ")
        ->where([['iou.iou_approval_status',1],['iou.status',1]]);

        // self::with(['ijo','hod:id,name,associate_id','approver:id,name,associate_id','employee:id,name,associate_id','cost_center','unit'])
        // ->where([['iou_approval_status',1],['status',1]]);

        //search query
        if (!empty($this->_iou_code)) {
            $query->where('iou.iou_code', 'like', '%' . $this->_iou_code . '%');
        }
        if (!empty($this->_iou_from_date) && !empty($this->_iou_to_date)) {
            $query->whereBetween('iou.finance_sent_dt', [$this->_iou_from_date.' 00:00:01',$this->_iou_to_date.' 23:59:59']);
        }
        if (!empty($this->_paid_from_date) && !empty($this->_paid_to_date)) {
            $query->whereBetween('iou.paid_date', [$this->_paid_from_date.' 00:00:01',$this->_paid_to_date.' 23:59:59']);
        }

        if (!empty($this->_user_id) && count($this->_user_id) > 0) {
            $query->whereIn('iou.created_by', $this->_user_id);
        }
        if (!empty($this->_paid_by) && count($this->_paid_by) > 0) {
            $query->whereIn('iou.paid_by', $this->_paid_by);
        }
        if (!empty($this->_hr_unit_id)) {
            $query->where('iou.hr_unit_id', $this->_hr_unit_id);
        }
        if(!empty($this->_cash_refund == 'on')){
            $query->where('iou.paid_status', '>', 0)->where('iou.aj_status', 1);
        }
        if (!empty($this->_department_id)) {
            $query->where('employee_info.as_department_id', $this->_department_id);
        }
        $query->orderBy('iou.approval_status','asc');

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->forder)) {
            $query->orderBy(key($this->forder), $this->forder[key($this->forder)]);
        }
        return $query;
    }

    public function getDatatableListFinance()
    {
        $query = $this->get_datatable_query_finance();
        if ($this->lengthVlaue != -1) {
            $query->offset($this->startVlaue)->limit($this->lengthVlaue);
        }
        return $query->get();
    }

    public function count_filtered_finance()
    {
        $query = $this->get_datatable_query_finance();
        return $query->get()->count();
    }

    public function count_all_finance()
    {
        return self::toBase()->where([['iou_approval_status',1],['status',1]])->get()->count();
    }
}
