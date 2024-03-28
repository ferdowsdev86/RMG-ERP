<?php
namespace App\Models\PmsModels;

use App\User;
use App\Models\BaseModel;
use App\Models\PmsModels\IOUPO;
use App\Models\PmsModels\Accounts\Currency;
use App\Models\PmsModels\Accounts\CostCentre;
use App\Models\PmsModels\Accounts\FiscalYear;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\ChartOfAccount;

class IOUAdjustment extends BaseModel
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

    public function iouPos()
    {
        return $this->hasMany(IOUPO::class, 'iou_id');
    }

    public function billingMasters()
    {
        return $this->iouPos()->with('billingMasters');
    }

    public function getAllBillsAttribute()
    {
        return $this->iouPos->flatMap(function ($iouPo) {
            return $iouPo->billingMasters->isEmpty() ? null : $iouPo->billingMasters;
        })->filter();
    }

    public function receiver()
    {
        return $this->belongsTo(User::class,'created_by','id');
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

    public function approver()
    {
        return $this->belongsTo(User::class,'approved_by','id');
    }


     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $_iou_code;
    protected $_iou_date;
    protected $_status;
    protected $_approved_status;

    //methods to set custom search property value
    public function setIOUCode($iou_code)
    {
        $this->_iou_code = $iou_code;
    }
    public function setIOUDate($iou_date)
    {
        $this->_iou_date = $iou_date;
    }
    public function setStatus($status)
    {
        $this->_status = $status;
    }

    public function setApprovedStatus($approved_status)
    {
        $this->_approved_status = $approved_status;
    }


    private function get_datatable_query()
    {
        $this->column_order = ['id', 'iou_code', 'iou_date',null, 'total_amount','status', 'approval_status', null];

        $query = self::whereHas('iouPos.billingMasters')->with(['iouPos.billingMasters','approver:id,name,associate_id','receiver:id,name,associate_id'])
        ->where([['approval_status','1'],['aj_status','<>',2],['is_service','<>',1]]);

        //search query
        if (!empty($this->_iou_code)) {
            $query->where('iou_code', 'like', '%' . $this->_iou_code . '%');
        }
        if (!empty($this->_iou_date)) {
            $query->where('iou_date', $this->_iou_date);
        }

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
        return self::whereHas('iouPos.billingMasters')
        ->where([['approval_status','1'],['aj_status','<>',2],['is_service','<>',1]])
        ->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/
}
