<?php

namespace App\Models\Merch;

use App\Models\Merch\PoFile;
use DB;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
class PurchaseOrder extends Model
{
    use LogsActivity;
    protected $table= 'mr_purchase_order';
    protected $primaryKey = 'po_id';
    protected $fillable = ['mr_order_entry_order_id', 'po_no', 'ref_po_id', 'ref_po_no', 'po_qty', 'ref_po_qty', 'po_ex_fty', 'po_delivery_country', 'country_fob', 'remarks', 'port_id', 'clr_id', 'status', 'country_address', 'others', 'created_by','sent_commercial','sent_date','sent_by','carton_qty',
     'carton_size','export_qty','export_status', 'season_code', 'selling_fob', 'vendor_code', 'ship_mode', 'inco_term','comments', 'request_status', 'po_status', 'rfid_requirement', 'hanger_status', 'buyer_contract', 'po_type', 'priority_flag','elc_id','elc_status', 'item_description','wash_report_status', 'ship_priority_flag', 'seller', 'diff_comment', 'cutting_close_status', 'carton_status', 'cutting_status', 'label_printing_flag', 'vendor_booking_flag',
     'wash_receive_qty','wash_delivery_qty','wash_reject_qty','reinstone_receive_qty', 'reinstone_delivery_qty', 'reinstone_reject_qty', 'rewash_receive_qty', 'rewash_delivery_qty', 'rewash_reject_qty', 'entry_status'];
    public $timestamps= false;

    protected static $logAttributes = ['mr_order_entry_order_id', 'po_no', 'ref_po_id', 'ref_po_no', 'po_qty', 'ref_po_qty', 'po_ex_fty', 'po_delivery_country', 'country_fob', 'country_address',
     'clr_id', 'others', 'remarks', 'season_code', 'selling_fob', 'vendor_code', 'ship_mode', 'inco_term', 'comments', 'request_status', 'po_status', 'rfid_requirement', 'hanger_status', 
     'buyer_contract', 'po_type', 'export_qty', 'export_status','wash_report_status', 'ship_priority_flag', 'seller', 'diff_comment', 'carton_status', 'cutting_status', 'sent_commercial',
      'label_printing_flag', 'vendor_booking_flag','carton_qty', 'carton_size','wash_receive_qty','wash_delivery_qty','wash_reject_qty','reinstone_receive_qty', 'reinstone_delivery_qty', 
      'reinstone_reject_qty', 'rewash_receive_qty', 'rewash_delivery_qty', 'rewash_reject_qty'];

    protected static $logName = 'po';
    protected static $logOnlyDirty = true;

    public function order()
    {
        return $this->belongsTo(OrderEntry::class,'mr_order_entry_order_id','order_id');
    }
    public function materialColor()
    {
        return $this->belongsTo(MaterialColor::class,'clr_id','clr_id');
    }
    public function files(){
        return $this->hasMany(PoFile::class, 'po_id', 'po_id');
    }

    public static function getPOCheckUniqueWiseExists($value)
    {
    	return DB::table('mr_purchase_order')
    	->where('po_no', $value['po_no'])
    	->where('po_delivery_country', $value['po_delivery_country'])
    	->where('clr_id', $value['clr_id'])
    	// ->where('mr_order_entry_order_id', $value['order_id'])
    	->exists();
    }

    public static function getPOCheckUniqueWise($value)
    {
        return DB::table('mr_purchase_order')
        ->where('po_no', $value['po_no'])
        ->where('po_delivery_country', $value['po_delivery_country'])
        ->where('clr_id', $value['clr_id'])
        // ->where('mr_order_entry_order_id', $value['order_id'])
        ->first();
    }

    public static function getPOCheckOrderUniqueWiseExists($value)
    {
        return DB::table('mr_purchase_order')
        ->where('po_no', $value['po_no'])
        ->where('po_delivery_country', $value['po_delivery_country'])
        ->where('clr_id', $value['clr_id'])
        ->where('mr_order_entry_order_id', $value['order_id'])
        ->first();
    }

    public static function getPoInfoConditionWise($value)
    {
        return DB::table('mr_purchase_order')
        ->where('po_no', $value['po_no'])
        ->where('po_delivery_country', $value['po_delivery_country'])
        ->where('clr_id', $value['clr_id'])
        ->where('mr_order_entry_order_id', $value['order_id'])
        ->first();
    }

    public static function getPoOrderSumQtyOrderIdWise($orderId)
    {
        return DB::table('mr_purchase_order')
        ->where('mr_order_entry_order_id', $orderId)
        ->select(DB::raw("SUM(po_qty) AS sum"))
        ->pluck('sum')
        ->first();
    }

    public static function getPOListOrderIdWise($orderId, $selectedField=null, $orderBy=null)
    {
        $orderBy = $orderBy != null?$orderBy:'asc';
        $query = PurchaseOrder::
            where('mr_order_entry_order_id', $orderId);
            if($selectedField != null){
                $query->select($selectedField);
            }
        return $query->orderBy('po_id', $orderBy)->get();
    }

    public static function orderWisePoQty()
    {
        return DB::table('mr_purchase_order')
            ->select('mr_order_entry_order_id as order_id', DB::raw('SUM(po_qty) as qty'))
            ->groupBy('mr_order_entry_order_id')
            ->pluck('qty', 'order_id');
    }
}
