<?php

namespace App\Models\Merch;
use DB;
use App\Models\ApprovalProcess;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\Merch\MrOrderBomOtherCosting;
use App\Models\Inventory\OrderBomCostingBooking;
use App\Models\Inventory\MrOrderBomCostingBooking;

class OrderEntry extends Model
{
    use LogsActivity;
    protected $table= 'mr_order_entry';
    protected $primaryKey = 'order_id';
    protected $fillable = ['order_code', 'res_id', 'unit_id', 'prod_unit', 'mr_buyer_b_id', 'mr_brand_br_id', 'order_month', 'order_year', 'mr_season_se_id', 'mr_style_stl_id',
    'order_ref_no', 'order_qty', 'order_delivery_date', 'order_status', 'order_entry_source', 'pcd', 'bom_status', 'costing_status', 'created_by', 'updated_by','unit_change_status',
    'changed_unit_id','tna_status','mr_team_id', 'order_type','product_no','lsa_status','bulk_consumption', 'cons_updated_by', 'cons_updated_at', 'mail_status', 'is_tba', 'os_status', 'os_qty', 'review_by', 'approve_by',
    'wash_receive_qty','wash_delivery_qty','wash_reject_qty','wash_send_qty', 'mill', 'high_priority'];
    public $timestamps= false;
    protected static $process = ['module'=>'Merchandising', 'name'=>'Order Unit Change Approval'];
    protected static $costing_process = ['module'=>'Merchandising', 'name'=>'Order Costing Approval'];

    protected static $logAttributes = ['res_id', 'unit_id', 'prod_unit', 'order_month', 'order_year', 'mr_style_stl_id', 'order_qty','order_delivery_date','pcd', 'unit_change_status',
    'changed_unit_id','costing_status','lsa_status','bulk_consumption', 'order_status', 'order_type', 'is_tba', 'os_status', 'os_qty', 'review_by', 'approve_by', 'mill','wash_receive_qty','wash_delivery_qty','wash_reject_qty','wash_send_qty', 'high_priority'];
    protected static $logName = 'order';
    protected static $logOnlyDirty = true;

    protected $casts = [
        'is_tba' => 'boolean',
    ];

    const ORDER_TYPE_SMS = 5;
    const ORDER_TYPE_LIABILITY = 8;

    public static function getResIdWiseOrder($rId)
    {
    	return OrderEntry::where('res_id', $rId)->select(DB::raw("SUM(order_qty) AS sum"))->first();
    }

    public static function orders()
    {
        return OrderEntry::all();
    }

    public static function getOrderIdWiseOrderInfo($id, $selectedField)
    {
        $query = DB::table("mr_order_entry")
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->where("order_id", $id);
        if($selectedField != 'all'){
            $query->select($selectedField);
        }
        return $query->first();
    }

    public  function style()
    {
        return $this->belongsTo('App\Models\Merch\Style', 'mr_style_stl_id', 'stl_id');
    }

    public  function brand()
    {
        return $this->belongsTo('App\Models\Merch\Brand', 'mr_brand_br_id', 'br_id');
    }

    public  function unit()
    {
        return $this->belongsTo('App\Models\Hr\Unit', 'unit_id', 'hr_unit_id');
    }
    public  function changed_unit()
    {
        return $this->belongsTo('App\Models\Hr\Unit', 'changed_unit_id', 'hr_unit_id');
    }

    public  function buyer()
    {
        return $this->belongsTo('App\Models\Merch\Buyer', 'mr_buyer_b_id', 'b_id');
    }

    public  function season()
    {
        return $this->belongsTo('App\Models\Merch\Season', 'mr_season_se_id', 'se_id');
    }


    public  function order_costing()
    {
        return $this->belongsTo('App\Models\Merch\OrderBomOtherCosting', 'order_id', 'mr_order_entry_order_id');
    }

    public static function getCheckOrderExistCode($value)
    {
        return OrderEntry::where('order_code', $value)->exists();
    }

    public static function getCheckLastOrderNumber($code)
    {
        return OrderEntry::select(DB::raw('RIGHT(order_code,3) AS sl' ))->where('order_code', 'LIKE', $code.'%')->orderBy('sl', 'desc')->pluck('sl')->first();
    }

    public static function getCheckOrderExists($value)
    {
        return OrderEntry::where('mr_style_stl_id', $value['mr_style_stl_id'])
        ->where('order_month', $value['order_month'])
        ->where('order_year', $value['order_year'])
        ->where('order_delivery_date', $value['order_delivery_date'])
        ->where('order_qty', $value['order_qty'])
        ->exists();
    }

    public static function getCheckOrderExistsLevis($value)
    {
        return OrderEntry::where('mr_style_stl_id', $value['mr_style_stl_id'])
        ->where('order_month', $value['order_month'])
        ->where('order_year', $value['order_year'])
        ->where('order_delivery_date', $value['order_delivery_date'])
        ->where('order_qty', $value['order_qty'])
        ->where('lsa_status', $value['lsa_status'])
        ->exists();
    }

    public static function getOrderInfoIdWise($orderId)
    {
        return OrderEntry::where('order_id', $orderId)->first();
    }

    public static function orderInfoWithStyle($id)
    {
        return OrderEntry::with(['style'])
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->where("order_id", $id)
            ->first();
    }

    public static function getOrderQtySumResIdWise($resId)
    {
        return DB::table('mr_order_entry')
            ->select('res_id', DB::raw("SUM(order_qty) AS qty"))
            ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
            ->where('res_id', $resId)
            ->first();
    }

    public static function getOrderListWithStyleResIdWise($resId=null)
    {
        $team = login_user_team();
        $query = OrderEntry::with('style')
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // ->whereHas('style')->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if(!$team->isEmpty())
        // {
        //     $query->whereHas('style',function($q) use ($team){
        //         $q->whereIn('mr_team_id',$team)->orWhere('mr_team_id', null);
        //     });
        // }
        // if(!$team->isEmpty())
        // {
        //     $query->whereHas('style',function($q) use ($team){
        //         $q->whereIn('mr_team_id',$team)->orWhereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        //     });
        // }else{
        //     $query->whereHas('style')->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // }
        if($resId != null){
            $query->where('res_id', $resId);
        }
        $data = $query->orderBy('order_id', 'DESC')->get();
        return $data;
    }
    public static function getOrderListDelieryWithStyleResIdWise($resId=null)
    {
        $team = login_user_team();
        $query = OrderEntry::with('style')
        ->whereHas('style')->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if(!$team->isEmpty())
        // {
        //     $query->whereHas('style',function($q) use ($team){
        //         $q->whereIn('mr_team_id',$team)->orWhere('mr_team_id', null);
        //     });
        // }
        if($resId != null){
            $query->where('res_id', $resId);
        }
        $data = $query->whereNoTNull('order_delivery_date')->orderBy('order_delivery_date', 'DESC')->toSQL();
        return $data;
    }

    public static function getReservationWiseOrderQty()
    {
        return DB::table('mr_order_entry')
            ->select('res_id', DB::raw("SUM(order_qty) AS qty"))
            ->groupBy('res_id')
            ->get()
            ->keyBy('res_id', true);
    }

    public static function getProcess()
    {
        $module = OrderEntry::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }
    public static function getCostingProcess()
    {
        $module = OrderEntry::$costing_process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'order_id')->where('approval_name','order_unit');
    }

    public function costing_process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'order_id')->where('approval_name','order_costing');
    }

    public static function approvalHistory($orderId,$type)
    {
        return DB::table('mr_common_approval as mca')
        ->leftJoin('users as u','mca.causer_id','=','u.id')
        ->leftJoin('approval_process_details as apd','mca.process_id','=','apd.id')
        ->select('mca.*','apd.label_name','apd.serial','apd.status as process_status','apd.stage','u.name as user_name')
        ->where([['mca.subject_id',$orderId],['mca.approval_name',$type]])
        ->orderBy('mca.id','asc')
        ->get();
    }

    public function po_list()
    {
        return $this->hasMany(PurchaseOrder::class,'mr_order_entry_order_id','order_id');
    }
    public function bom_costing()
    {
        return $this->hasOne(MrOrderBomOtherCosting::class,'mr_order_entry_order_id','order_id');
    }
    public function bom_costing_booking()
    {
        return $this->hasMany(OrderBomCostingBooking::class,'order_id','order_id');
    }
    public function color_bulk_consumption()
    {
        return $this->belongsToMany(MaterialColor::class,'order_color_consumption','order_id','clr_id','order_id','clr_id')
        ->withPivot(['id','bulk_consumption','created_by','updated_by','created_at','updated_at'])->withTimestamps();
    }


    // public static function getBuyerWiseOrder($buyer)
    // {
    //     $query = self::toBase();
    //     if(is_array($buyer))
    //     {
    //         $query->whereIn('mr_buyer_b_id',$buyer)->orderBy('mr_buyer_b_id','asc')->orderBy('order_id','asc');
    //     }else{
    //         $query->where('mr_buyer_b_id',$buyer)->orderBy('order_id','asc');
    //     }
    //     return $query->pluck('order_code','order_id');
    // }

    // public static function getBrandWiseOrder($brand)
    // {
    //     $query = self::toBase();
    //     if(is_array($brand))
    //     {
    //         $query->whereIn('mr_brand_br_id',$brand)->orderBy('mr_brand_br_id','asc')->orderBy('order_id','asc');
    //     }else{
    //         $query->where('mr_brand_br_id',$brand)->orderBy('order_id','asc');
    //     }
    //     return $query->pluck('order_code','order_id');
    // }

    // public static function getStyleWiseOrder($style)
    // {
    //     $query = self::toBase();
    //     if(is_array($style))
    //     {
    //         $query->whereIn('mr_style_stl_id',$style)->orderBy('mr_style_stl_id','asc')->orderBy('order_id','asc');
    //     }else{
    //         $query->where('mr_style_stl_id',$style)->orderBy('order_id','asc');
    //     }
    //     return $query->pluck('order_code','order_id');
    // }

    // public static function getMonthYearWiseOrder($value)
    // {
    //     $value = explode('-',$value);
    //     $query = self::toBase()->where('year', $value[0]);
    //     if(isset($value[1]))
    //     {
    //         $query->where('month', $value[1]);
    //     }
    //     return $query->orderBy('order_id','asc')->pluck('order_code','order_id');
    // }

    // public static function getDeliveryDateWiseOrder($from_date,$to_date)
    // {
    //     $query = self::toBase()->whereBetween('order_delivery_date', [$from_date,$to_date])
    //             ->orderBy('order_id','asc')
    //             ->pluck('order_code','order_id');
    //     return $query;
    // }

    public static function getDynamicFieldWiseOrderList(array $data)
    {
        $query = self::toBase();
        if(isset($data['unit']))
        {
            if(is_array($data['unit']) && count($data['unit']) > 0)
            {
                $query->whereIn('unit_id',$data['unit'])->orderBy('unit_id','asc');
            }else{
                if(!is_array($data['unit']))
                {
                    $query->when($data['unit'] != '',function($q) use ($data) {
                        $q->where('unit_id',$data['unit']);
                    });
                }
            }
        }
        if(isset($data['buyer']))
        {
            if(is_array($data['buyer']) && count($data['buyer']) > 0)
            {
                $query->whereIn('mr_buyer_b_id',$data['buyer'])->orderBy('mr_buyer_b_id','asc');
            }else{
                if(!is_array($data['buyer']))
                {
                    $query->when($data['buyer'] != '',function($q) use ($data) {
                        $q->where('mr_buyer_b_id',$data['buyer']);
                    });
                }
            }
        }
        if(isset($data['brand']))
        {
            if(is_array($data['brand']) && count($data['brand']) > 0)
            {
                $query->whereIn('mr_brand_br_id',$data['brand'])->orderBy('mr_brand_br_id','asc');
            }else{
                if(!is_array($data['brand']))
                {
                    $query->when($data['brand'] != '',function($q) use ($data) {
                        $q->where('mr_brand_br_id',$data['brand']);
                    });
                }
            }
        }
        if(isset($data['style']))
        {
            if(is_array($data['style']) && count($data['style']) > 0)
            {
                $query->whereIn('mr_style_stl_id',$data['style'])->orderBy('mr_style_stl_id','asc');
            }else{
                if(!is_array($data['style']))
                {
                    $query->when($data['style'] != '',function($q) use ($data) {
                        $q->where('mr_style_stl_id',$data['style']);
                    });
                }
            }
        }
        if(isset($data['month_year']))
        {
            $month_year = explode('-',$data['month_year']);
            $query->where('year', $month_year[0]);
            if(isset($month_year[1]))
            {
                $query->where('month', $month_year[1]);
            }
        }
        if(isset($data['from_delivery_date']) && isset($data['to_delivery_date']))
        {
            $query->whereBetween('order_delivery_date', [$data['from_delivery_date'],$data['to_delivery_date']]);
        }

        return $query->orderBy('order_id','asc')->select('order_id','order_code')->get();
    }
}
