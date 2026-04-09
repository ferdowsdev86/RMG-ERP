<?php

namespace App\Models\PmsModels;

use App\User;
use App\Models\BaseModel;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\PmsModels\Accounts\Entry;
class BillingMaster extends BaseModel
{
	protected $table = 'pms.billing_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function purchase_order()
    {
        return $this->belongsTo(PurchaseOrder::class,'po_id','id');
    }
    public function entry()
    {
        return $this->belongsTo(Entry::class,'subject_id','id');
    }
    public function po_amend()
    {
        return $this->belongsTo(PurchaseOrderAmend::class,'po_amend_id','id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class,'created_by','id');
    }
    public function auditor()
    {
        return $this->belongsTo(User::class,'audited_by','id');
    }
    public function auditor_head()
    {
        return $this->belongsTo(User::class,'audit_hod_id','id');
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class,'supplier_id','sup_id');
    }

    public function bill_grn()
    {
        return $this->belongsToMany(GoodsReceivedNote::class,'pms.billing_child','bm_id','grn_id','id','id')
        ->withPivot('id')->withTimestamps();
    }

    public function bill_child()
    {
        return $this->hasMany(BillingChild::class,'bm_id','id');
    }
    public function IjoSupplier()
    {
        return $this->belongsTo(LocalSupplier::class, 'local_supplier_id', 'id');
    }

     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $order = ['id' => 'desc'];
    protected $_bill_no;
    protected $_bill_from_date;
    protected $_bill_to_date;
    protected $_audit_from_date;
    protected $_audit_to_date;
    protected $_po_no;
    protected $_grn_no;
    protected $_challan_no;
    protected $_status;
    protected $_payment_status;
    protected $_verify_status;
    protected $_created_by;
    protected $_audited_by;
    protected $_bill_amount;
    protected $_bill_min_amount;
    protected $_bill_max_amount;
    protected $_supplier_id;
    protected $_ijo_supplier_id;
    protected $_unit_id;
    protected $_audit_excel_download;


    //methods to set custom search property value
    public function setPoNo($po_no)
    {
        $this->_po_no = $po_no;
    }
    public function setGrnNo($grn_no)
    {
        $this->_grn_no = $grn_no;
    }
    public function setChallanNo($challan_no)
    {
        $this->_challan_no = $challan_no;
    }

    public function setBillNo($bill_no)
    {
        $this->_bill_no = $bill_no;
    }
    public function setBillFromDate($bill_from_date)
    {
        $this->_bill_from_date = $bill_from_date;
    }
    public function setBillToDate($bill_to_date)
    {
        $this->_bill_to_date = $bill_to_date;
    }
    public function setAuditFromDate($audit_from_date)
    {
        $this->_audit_from_date = $audit_from_date;
    }
    public function setAuditToDate($audit_to_date)
    {
        $this->_audit_to_date = $audit_to_date;
    }
    public function setStatus($status)
    {
        $this->_status = $status;
    }
    public function setPaymentStatus($payment_status)
    {
        $this->_payment_status = $payment_status;
    }
    public function setVerifyStatus($verify_status)
    {
        $this->_verify_status = $verify_status;
    }
    public function setCreatedBy($created_by)
    {
        $this->_created_by = $created_by;
    }
    public function setAuditedBy($audited_by)
    {
        $this->_audited_by = $audited_by;
    }
    public function setBillAmount($bill_amount)
    {
        $this->_bill_amount = $bill_amount;
    }
    public function setBillMinAmount($bill_min_amount)
    {
        $this->_bill_min_amount = $bill_min_amount;
    }
    public function setBillMaxAmount($bill_max_amount)
    {
        $this->_bill_max_amount = $bill_max_amount;
    }
    public function setSupplierID($supplier_id)
    {
        $this->_supplier_id = $supplier_id;
    }
    public function setIjoSupplierID($local_supplier_id)
    {
        $this->_ijo_supplier_id = $local_supplier_id;
    }
    public function setUnitID($unit_id)
    {
        $this->_unit_id = $unit_id;
    }
    public function setAuditExcelDownload($audit_excel_download)
    {
        $this->_audit_excel_download = $audit_excel_download;
    }

    private function get_datatable_query()
    {
        $this->column_order = ['id',null,null, null];

        $query = self::with(['supplier','purchase_order.Unit','purchase_order.purchaseOrderRequisitions.requisition','creator.employee','auditor','po_amend','entry']);
        if(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Top Management') && !auth()->user()->hasRole('Developer') && !auth()->user()->hasRole('Bill Tracking Finance') && !auth()->user()->hasRole('Bill Tracking Finance Head') && !auth()->user()->can('Bill Approval Finance Reviewer'))
        {
            if(auth()->user()->canany(['Bill Approval Audit','Bill Approval Audit Head'])){
                $query->whereIn('status',['1','2','3','4','5','6','7']);
            }else{
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->where('reporting_to',auth()->user()->associate_id);
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                $query->where(function($q)  use ($includeUsers){
                    $q->whereIn('created_by',$includeUsers);
                });
            }
        }

        //search query
        if (!empty($this->_po_no)) {
            $query->whereHas('purchase_order', function($query){
                return $query->where('reference_no', 'like', '%' . $this->_po_no . '%');
            });
        }        
        if ($this->_verify_status && in_array($this->_verify_status, [0, 1])) {
            $query->whereHas('purchase_order', function($query){
                return $query->whereIn('verify_status', [(int) $this->_verify_status]);
            });
        }
        if (!empty($this->_grn_no)) {
            $query->whereHas('grn', function($query){
                return $query->where('grn_reference_no', 'like', '%' . $this->_grn_no . '%');
            });
        }
        if (!empty($this->_challan_no)) {
            $query->whereHas('grn', function($query){
                return $query->where('challan', 'like', '%' . $this->_challan_no . '%');
            });
        }
        if (!empty($this->_unit_id)) {
            $query->whereHas('purchase_order.Unit', function($query){
                return $query->where('hr_unit_id', 'like', '%' . $this->_unit_id . '%');
            });
        }
        if (!empty($this->_bill_no)) {
            $query->where('bill_no', 'like', '%' . $this->_bill_no . '%');
        }
        if (!empty($this->_bill_from_date) && !empty($this->_bill_to_date)) {
            $query->whereBetween('bill_date', [$this->_bill_from_date,$this->_bill_to_date]);
        }
        if (!empty($this->_audit_from_date) && !empty($this->_audit_to_date)) {
            $query->whereBetween('audit_date', [$this->_audit_from_date,$this->_audit_to_date]);
        }
        if ($this->_status >= 0 && $this->_status !== null) {
            $query->where('status', $this->_status);
        }
        if (!empty($this->_payment_status)) {
            $query->where('payment_status', $this->_payment_status);
        }
        if (!empty($this->_created_by)) {
            $query->where('created_by', $this->_created_by);
        }
        if (!empty($this->_audited_by)) {
            $query->where('audited_by', $this->_audited_by);
        }
        if (!empty($this->_bill_amount)) {
            $query->where('bill_amount', $this->_bill_amount);
        }
        if (!empty($this->_bill_min_amount) && !empty($this->_bill_max_amount)) {
            $query->whereBetween('bill_amount', [$this->_bill_min_amount,$this->_bill_max_amount]);
        }
        if (!empty($this->_supplier_id)) {
            $query->where('supplier_id', $this->_supplier_id);
        }
        if (!empty($this->_ijo_supplier_id)) {
            $query->where('local_supplier_id', $this->_ijo_supplier_id);
        }

        //order by data fetching code
        if(auth()->user()->canany(['Bill Approval Audit','Bill Approval Audit Head'])){
            if($this->_audit_excel_download == 1){
                $query->whereNotNull('audit_date')->orderBy('audit_date','asc');
            }else{
                $query->orderByRaw("FIELD(status, 1, 4)")->orderBy('status');
            }

        }else{
            if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
                $query->orderBy($this->column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
            } else if (isset($this->order)) {
                $query->orderBy(key($this->order), $this->order[key($this->order)]);
            }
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
        $query = DB::table($this->table);
        if(!auth()->user()->hasRole('Super Admin') && !auth()->user()->hasRole('Top Management') && !auth()->user()->hasRole('Developer') && !auth()->user()->hasRole('Bill Tracking Finance') && !auth()->user()->hasRole('Bill Tracking Finance Head') && !auth()->user()->can('Bill Approval Finance Reviewer'))
        {
            if(auth()->user()->canany(['Bill Approval Audit','Bill Approval Audit Head'])){
                $query->whereIn('status',['1','2','4','5','6','7']);
            }else{
                $includeUsers = User::with('employee')->whereHas('employee',function($q){
                    $q->where('reporting_to',auth()->user()->associate_id);
                })->pluck('id')->toArray();
                array_push($includeUsers,auth()->user()->id);
                $query->where(function($q)  use ($includeUsers){
                    $q->whereIn('created_by',$includeUsers);
                });
            }
        }
        return $query->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/

}
