<?php

namespace App\Models\PmsModels;

use App\User;
use App\Models\BaseModel;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Purchase\PurchaseOrderItem;

class PurchaseOrderAmend extends BaseModel
{
	protected $table = 'pms.purchase_order_amends';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];
    public function po()
    {
        return $this->belongsTo(PurchaseOrder::class,'po_id','id');
    }
    public function products()
    {
        return $this->hasMany(PurchaseOrderItem::class,'po_amend_id','id');
    }
    public function setHistoryAttribute($value)
    {
        $this->attributes['history'] = json_encode($value);
    }

    public function getHistoryAttribute($value)
    {
        return json_decode($value);
    }
    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function hod()
    {
        return $this->belongsTo(User::class,'hod_approved_by','id');
    }
    public function management()
    {
        return $this->belongsTo(User::class,'mngmt_approved_by','id');
    }

     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $order = ['id' => 'desc'];
    protected $_po_no;
    protected $_amend_no;
    protected $_from_amend_date;
    protected $_to_amend_date;


    //methods to set custom search property value
    public function setPoNo($po_no)
    {
        $this->_po_no = $po_no;
    }
    public function setGrnNo($amend_no)
    {
        $this->_amend_no = $amend_no;
    }
    public function setChallanNo($from_amend_date)
    {
        $this->_from_amend_date = $from_amend_date;
    }

    public function setBillNo($to_amend_date)
    {
        $this->_to_amend_date = $to_amend_date;
    }

    private function get_datatable_query()
    {
        $this->column_order = [null,null,null, null,null,null,null,null,null];

        $query = self::with(['po.unit','po.relQuotation.relSuppliers','po.project','creator','hod','management']);
        if(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend Management Approve'))
        {
            $query->where('approval_status',4)->where('mngmt_notifier','like', '%' . auth()->user()->id. '%');
        }elseif(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend HOD Approve'))
        {
            $query->where('approval_status',1)->where('hod_notifier','like', '%' . auth()->user()->id. '%');
        }
        //search query
        if (!empty($this->_po_no)) {
            $query->whereHas('po', function($query){
                return $query->where('reference_no', 'like', '%' . $this->_po_no . '%');
            });
        }
        if (!empty($this->_amend_no)) {
            $query->whereHas('amend', function($query){
                return $query->where('amend_no', 'like', '%' . $this->_amend_no . '%');
            });
        }

        if (!empty($this->_from_amend_date) && !empty($this->_to_amend_date)) {
            $query->whereBetween('amend_date', [$this->_from_amend_date,$this->_to_amend_date]);
        }


        // if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
        //     $query->orderBy($this->column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        // } else if (isset($this->order)) {
        //     $query->orderBy(key($this->order), $this->order[key($this->order)]);
        // }
        if(!auth()->user()->hasRole('Super Admin') && auth()->user()->can(['PO Amend Management Approve']))
        {
            $query->orderBy("approval_status","asc");
        }elseif(!auth()->user()->hasRole('Super Admin') && auth()->user()->can(['PO Amend HOD Approve']))
        {
            $query->orderBy('approval_status',"asc");
        }else{
            $query->orderByDesc('id');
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
        $query = self::toBase();
        if(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend Management Approve'))
        {
            $query->where('approval_status',4);
        }elseif(!auth()->user()->hasRole('Super Admin') && auth()->user()->can('PO Amend HOD Approve'))
        {
            $query->where('approval_status',1);
        }
        return $query->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/
}
