<?php
namespace App\Models\Merch;

use Illuminate\Database\Eloquent\Model;
use App\Models\PmsModels\Accounts\Entry;
use App\Models\Merch\MrCommonApproval;
use App\Models\ApprovalProcess;
use App\Models\Commercial\MrBuyer;
use App\Models\Commercial\Setup\ShippingCompany;
use App\Models\Hr\Unit;
use App\User;
use App\Models\GlobalSetting\Bank;
use App\Models\GlobalSetting\Branch;
use App\Models\Inventory\MrSupplier;

class MrSampleCourier extends Model
{
	protected $table = 'mr_sample_courier';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 
        'updated_at',
    ];

    public $nameColumn = 'receiver_id';
    public function setColumnNames($nameColumn='receiver_id')
    {
        $this->nameColumn = $nameColumn;
    }

    protected static $courier_document_process = [
        'module'    => 'Merchandising', 
        'name'      => 'Courier Document'
    ];

    public function subject(){
        return $this->morphTo();
    }

    public function submitted_by(){
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function unit(){
        return $this->belongsTo(Unit::class, 'unit_id', 'hr_unit_id');
    }

    public function shipper(){
        return $this->belongsTo(Unit::class, 'shipper_id', 'hr_unit_id');
    }

    public function receiver(){
        return $this->belongsTo(MrBuyer::class, 'receiver_id', 'b_id');
    }

    public function destination(){
        return $this->belongsTo(Country::class, 'destination_id', 'cnt_id');
    }

    public function author(){
        return $this->belongsTo(User::class, 'author_id', 'id');
    }

    public function buyer_bank(){
        return $this->belongsTo(Bank::class, 'buyer_bank_id', 'id');
    }

    public function payment_receive_bank(){
        return $this->belongsTo(Bank::class, 'payment_receive_bank_id', 'id');
    }

    public function buyer_branch(){
        return $this->belongsTo(Branch::class, 'buyer_bank_branch_id', 'id');
    }

    public function payment_receive_branch(){
        return $this->belongsTo(Branch::class, 'payment_receive_bank_branch_id', 'id');
    }

    public function courier(){
        return $this->belongsTo(MrSupplier::class, 'courier_company_id', 'sup_id');
    }

    public function mr_prc_orders(){
        return $this->hasMany(MrPurchaseOrder::class, 'mr_sample_courier_id', 'id');
    }

    public function child_bills(){
        return $this->hasMany(MrSampleCourierChildBill::class, 'mr_sample_courier_id', 'id');
    }

    public function entries(){
        return $this->hasMany(Entry::class,'subject_id', 'id')->whereIn('subject_type', [
            'Courier Document Bill Payable',
            'Courier Document Bill Settlement'
        ]);
    }

    public static function getCourierDocumentProcess(){
        $module = self::$courier_document_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);
    }

    public function courier_document_process(){
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'id')->where('approval_name', 'sample_courier');
    }

    public function carts()
    {
        return $this->hasMany(MrSampleCourierCarts::class, 'mr_sample_courier_id', 'id');
    }

    /**
     * Accessor for order_json_data with "checked" flag
     */
    public function getOrderJsonDataAttribute($value)
    {
        $orders = !is_array($value) ? json_decode($value, true) : [];

        // Collect all order_ids from child carts
        $cartPOs = $this->carts()
            ->pluck('order_json_data')
            ->map(function ($json) {
                return json_decode($json, true) ?: [];
            })
            ->flatten(1)
            ->pluck('po_id')
            ->toArray();

        // Add / remove checked flag
        $orders = array_map(function ($order) use ($cartPOs) {
            if (in_array($order['po_id'], $cartPOs)) {
                // If order exists in carts → remove checked
                unset($order['checked']);
            } else {
                // Otherwise → explicitly false
                $order['checked'] = false;
            }
            return $order;
        }, $orders);

        return json_encode($orders);
    }

}
