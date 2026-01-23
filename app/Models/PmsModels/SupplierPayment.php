<?php

namespace App\Models\PmsModels;

use App\Models\PmsModels\BillingMaster;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Grn\GoodsReceivedNote;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use App\Models\Merch\SubContractSupplier;
use App\Models\Merch\SubContract;
use App\Models\Merch\Supplier;
class SupplierPayment extends Model
{
    use SoftDeletes;
	protected $table = 'pms.supplier_payments';
	protected $primaryKey = 'id';
    protected $guarded = [];
    // protected $fillable = ['supplier_id',
    //     'purchase_order_id',
    //     'goods_received_note_id',
    //     'transection_date',
    //     'transection_type',
    //     'exchange_rate_id',
    //     'bill_number',
    //     'bill_amount',
    //     'pay_amount',
    //     'pay_date',
    //     'bill_type',
    //     'is_cleared',
    //     'status'
    // ];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function relSupplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'sup_id');
    }

    public function relSubContractSupplier()
    {
        return $this->belongsTo(SubContractSupplier::class, 'supplier_id', 'id');
    }

    public function relSubContract()
    {
        return $this->belongsTo(SubContract::class, 'purchase_order_id', 'id');
    }

    public function relSupplierLedgers()
    {
        return $this->hasMany(SupplierLedgers::class, 'supplier_payment_id', 'id');
    }

    public function relPurchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id', 'id');
    }

    public function relGoodsReceivedNote()
    {
        return $this->belongsTo(GoodsReceivedNote::class, 'goods_received_note_id', 'id');
    }

    public function bill()
    {
        return $this->belongsTo(BillingMaster::class, 'bm_id', 'id');
    }

    public function purchaseOrderAttachment()
    {
        return $this->hasOne(\App\Models\PmsModels\Purchase\PurchaseOrderAttachment::class, 'purchase_order_id', 'purchase_order_id');
    }

    public function exchangeRate(){
        return $this->belongsTo(\App\Models\PmsModels\Accounts\ExchangeRate::class);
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
