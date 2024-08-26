<?php

namespace App\Models\PmsModels\Grn;

use App\Models\BaseModel;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsReceivedNote extends BaseModel
{
    use SoftDeletes;
	protected $table = 'pms.goods_received_notes';
	protected $primaryKey = 'id';

    protected $guarded = [];
    const REFNO=100;
    protected $fillable = [
        'purchase_order_id',
        'reference_no',
        'grn_reference_no',
        'total_price',
        'discount',
        'vat',
        'gross_price',
        'received_status',
        'is_sent_to_accounts',
        'is_supplier_rating',
        'challan',
        'challan_file',
        'received_date',
        'delivery_by',
        'receive_by',
        'note',
        'created_by',
        'updated_by',
        'audit_status',
        'bill_no',
        'bill_date',
        'invoice_file',
        'vat_file','bill_status','grn_by','grn_date','grn_status','transport_cost','po_amend_id'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function relPurchaseOrder()
    {
        return $this->hasOne(\App\Models\PmsModels\Purchase\PurchaseOrder::class, 'id', 'purchase_order_id');
    }

    public function relGoodsReceivedItems()
    {
        return $this->hasMany(GoodsReceivedItem::class, 'goods_received_note_id', 'id');
    }

    public function relPoAttachment()
    {
        return $this->hasOne(\App\Models\PmsModels\Purchase\PurchaseOrderAttachment::class, 'goods_received_note_id', 'id');
    }

    public function billingChallan()
    {
        return $this->hasOne(\App\Models\PmsModels\BillingChalan::class, 'goods_received_note_id', 'id');
    }

    public function relUsersList()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public static function boot(){
        parent::boot();
        static::creating(function($query){
            if(\Auth::check()){
                $query->created_by = @\Auth::user()->id;
            }
        });
        static::updating(function($query){
            if(\Auth::check()){
                $query->updated_by = @\Auth::user()->id;
            }
        });
    }


     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $order = ['id' => 'desc'];
    protected $_reference_no;
    protected $_grn_no;
    protected $_gate_in_no;
    protected $_bill_from_date;
    protected $_bill_to_date;
    protected $_bill_no;
    protected $_audit_status;


    //methods to set custom search property value
    public function setReferenceNo($reference_no)
    {
        $this->_reference_no = $reference_no;
    }
    public function setGrnNo($grn_no)
    {
        $this->_grn_no = $grn_no;
    }
    public function setGateInNo($gate_in_no)
    {
        $this->_gate_in_no = $gate_in_no;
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

    private function get_datatable_query()
    {
        $this->column_order = ['id', 'bill_no','bill_date',null, 'grn_reference_no','reference_no','s.name', 'q.reference_no','po.total_price','po.vat','po.gross_price', 'iou.iou_code', null];

        $query = self::with([
            'relPurchaseOrder',
            'relPurchaseOrder.relQuotation.relSuppliers',
            'relGoodsReceivedItems',
            'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
        ])
        ->whereHas('relPurchaseOrder', function($query){
            return $query->where('is_send', 'yes');
        })
        ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
            return $query->where('is_grn_complete', 'yes');
        })
        ->whereHas('relPurchaseOrder', function($query){
            return $query->where('is_service', 0);
        });

        //search query
        if (!empty($this->_reference_no)) {
            $query->whereHas('relPurchaseOrder', function($query){
                return $query->where('reference_no', 'like', '%' . $this->_reference_no . '%');
            });

        }
        if (!empty($this->_grn_no)) {
            $query->where('grn_reference_no', 'like', '%' . $this->_grn_no . '%');
        }
        if (!empty($this->_gate_in_no)) {
            $query->where('reference_no', 'like', '%' . $this->_gate_in_no . '%');
        }
        if (!empty($this->_bill_no)) {
            $query->where('bill_no', 'like', '%' . $this->_bill_no . '%');
        }
        if (!empty($this->_bill_from_date) && !empty($this->_bill_to_date)) {
            $query->whereBetween('bill_date', [$this->_bill_from_date,$this->_bill_to_date]);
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
        return  self::with([
            'relPurchaseOrder',
            'relPurchaseOrder.relQuotation.relSuppliers',
            'relGoodsReceivedItems',
            'relGoodsReceivedItems.relGoodsReceivedItemStockIn'
        ])
        ->whereHas('relPurchaseOrder', function($query){
            return $query->where('is_send', 'yes');
        })
        ->whereHas('relGoodsReceivedItems.relGoodsReceivedItemStockIn', function($query){
            return $query->where('is_grn_complete', 'yes');
        })
        ->whereHas('relPurchaseOrder', function($query){
            return $query->where('is_service', 0);
        })->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/
}
