<?php

namespace App\Models\PmsModels\Purchase;

use App\Models\PmsModels\IOU;
use App\Models\PmsModels\IOUPO;
use App\Models\MyProject\Project;
use App\Models\PmsModels\Quotations;
use App\Models\PmsModels\BillingMaster;
use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\SupplierPayment;
use App\Models\PmsModels\PurchaseOrderAmend;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Grn\GoodsReceivedItemStockIn;
use App\Models\PmsModels\LocalSupplier;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;

class PurchaseOrder extends Model
{
    use SoftDeletes;
    const REFNO=100;
    protected $table = 'pms.purchase_orders';
    protected $fillable = [
        'quotation_id',
        'hr_unit_id',
        'reference_no',
        'po_date',
        'total_price',
        'discount_percentage',
        'discount',
        'vat_percentage',
        'vat',
        'gross_price',
        'remarks',
        'is_send',
        'is_closed',
        'closing_remarks',
        'cash_status',
        'cash_note',
        'revise_count',
        'cost_centre_id',
        'is_service',
        'estimate_total_price',
        'estimate_gross_price',
        'iou_id',
        'receiver_id',
        'project_id',
        'fr_id','bill_status','bill_due_amount','send_to_gate_in','type','has_amend',
        'new_payment_terms',
        'is_payment_term_changed',
        'notified_users',
        'new_payment_terms_status',
        'new_payment_terms_request_by',
        'new_payment_terms_requested_at',
        'new_payment_terms_approved_by',
        'new_payment_terms_approved_at',
        'new_payment_terms_id',
        'notified_to'
    ];

    public function relQuotation()
    {
        return $this->belongsTo(Quotations::class, 'quotation_id', 'id');
    }

    public function costCentre()
    {
        return $this->belongsTo(\App\Models\PmsModels\Accounts\CostCentre::class);
    }

    public function relPurchaseOrderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class, 'po_id', 'id');
    }
    public function amends()
    {
        return $this->hasMany(PurchaseOrderAmend::class, 'po_id', 'id')->orderBy('id','asc');
    }
    public function appends()
    {
        return $this->hasMany(PurchaseOrderAppend::class, 'po_id', 'id')->orderBy('append_no','asc');
    }

    public function last_locked_amend()
    {
        return $this->hasOne(PurchaseOrderAmend::class, 'po_id', 'id')->where('lock_status',1)->latest();
    }

    public function relUsersList()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }

    public function relPoAttachment()
    {
        return $this->hasMany(PurchaseOrderAttachment::class, 'purchase_order_id', 'id');
    }

    public function relGoodReceiveNote()
    {
        return $this->hasMany(GoodsReceivedNote::class, 'purchase_order_id', 'id');
    }

    public function relGoodsReceivedItemStockIn()
    {
        return $this->hasMany(GoodsReceivedItemStockIn::class,'purchase_order_id', 'id');
    }

    public function purchaseOrderRequisitions()
    {
        return $this->hasMany(PurchaseOrderRequisition::class,'purchase_order_id', 'id');
    }

    public function relSupplierPayments()
    {
        return $this->hasMany(SupplierPayment::class,'purchase_order_id', 'id');
    }

    public function Unit()
    {
        return $this->belongsTo(\App\Models\Hr\Unit::class, 'hr_unit_id', 'hr_unit_id');
    }



    public function purchaseOrderEntries()
    {
        return $this->hasMany(PurchaseOrderEntry::class,'purchase_order_id', 'id');
    }

    public function assetCostingEntries()
    {
        return $this->hasMany(\App\Models\FixedAssets\AssetCostingEntry::class);
    }

    public function creator()
    {
        return $this->hasOne(\App\User::class, 'id', 'created_by');
    }
    public function receiver()
    {
        return $this->hasOne(\App\User::class, 'id', 'receiver_id');
    }

    public function iou_po()
    {
        return $this->hasOne(IOUPO::class, 'po_id', 'id');
    }

    public function iou()
    {
        return $this->belongsTo(IOU::class, 'iou_id', 'id');
    }
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id', 'id');
    }

    public function bills()
    {
        return $this->hasMany(BillingMaster::class,'po_id','id');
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
}
