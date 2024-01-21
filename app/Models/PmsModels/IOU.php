<?php
namespace App\Models\PmsModels;

use App\User;
use App\Models\BaseModel;
use App\Models\Employee;
use App\Models\PmsModels\IOUPO;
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


     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $_iou_code;
    protected $_iou_from_date;
    protected $_iou_to_date;
    protected $_status;
    protected $_iou_approval_status;
    protected $_approval_status;
    protected $_user_id = [];

    //methods to set custom search property value
    public function setIOUCode($iou_code)
    {
        $this->_iou_code = $iou_code;
    }
    public function setUserID($user_id)
    {
        $this->_user_id = $user_id;
    }
    public function setFromDate($iou_from_date)
    {
        $this->_iou_from_date = $iou_from_date;
    }
    public function setToDate($iou_to_date)
    {
        $this->_iou_to_date = $iou_to_date;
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
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->where('reporting_to',auth()->user()->associate_id);
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                $query->where(function($q)  use ($includeUsers){
                    $q->whereIn('created_by',$includeUsers);
                });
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
    private function get_datatable_query_finance()
    {
        $this->column_order = ['id', 'iou_code', 'iou_date',null, 'total_amount','employee','status', 'approval_status', null];

        $query = self::with(['ijo','hod:id,name,associate_id','approver:id,name,associate_id','employee:id,name,associate_id','cost_center'])
        ->where([['iou_approval_status',1],['status',1]]);

        //search query
        if (!empty($this->_iou_code)) {
            $query->where('iou_code', 'like', '%' . $this->_iou_code . '%');
        }
        if (!empty($this->_iou_date)) {
            $query->where('iou_date', $this->_iou_date);
        }

        if (!empty($this->_status)) {
            $query->where('status', $this->_status);
        }
        if (!empty($this->_approved_status)) {
            $query->where('approved_status', $this->_approved_status);
        }
        $query->orderBy('approval_status','asc');

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->order)) {
            $query->orderBy(key($this->order), $this->order[key($this->order)]);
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
        $query = $this->get_datatable_query();
        return $query->get()->count();
    }

    public function count_all_finance()
    {
        return self::toBase()->get()->count();
    }
}
