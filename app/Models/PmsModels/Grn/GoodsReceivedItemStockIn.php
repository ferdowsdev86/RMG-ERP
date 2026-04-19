<?php

namespace App\Models\PmsModels\Grn;

use App\Models\BaseModel;
use App\Models\PmsModels\Accounts\EntryItem;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Warehouses;
use App\Models\PmsModels\RequisitionDelivery;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\PmsModels\Grn\GoodsReceivedItem;
use App\Models\PmsModels\Purchase\PurchaseOrder;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use App\Models\PmsModels\Purchase\PurchaseOrderRequisition;

class GoodsReceivedItemStockIn extends BaseModel
{
    use SoftDeletes;
	protected $table = 'pms.goods_received_items_stock_in';
	protected $primaryKey = 'id';
    protected $guarded = [];
    protected $fillable = [
        'purchase_order_id',
        'goods_received_item_id',
        'warehouse_id',
        'fixed_asset_location_id',
        'reference_no',
        'unit_amount',
        'received_qty',
        'remaining_qty',
        'sub_total',
        'discount_percentage',
        'discount',
        'vat_percentage',
        'vat',
        'total_amount',
        'is_grn_complete',
        'is_material',
        'depreciation_status','transport_cost'
    ];
    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function relGoodsReceivedItems()
    {
        return $this->belongsTo(GoodsReceivedItem::class, 'goods_received_item_id', 'id');
    }

    public function relWarehouse()
    {
        return $this->belongsTo(Warehouses::class, 'warehouse_id', 'id');
    }

    public function entry_item()
    {
        return $this->hasOne(EntryItem::class, 'source', 'id')->where('type','grn')->where('debit_credit','D');
    }

    public function fixedAssetLocation()
    {
        return $this->hasOne(\App\Models\FixedAssets\FixedAssetLocation::class, 'id', 'fixed_asset_location_id');
    }

    public function relPurchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'purchase_order_id', 'id');
    }
    public function batches()
    {
        return $this->hasMany(\App\Models\FixedAssets\FixedAssetBatch::class, 'goods_received_items_stock_in_id', 'id');
    }

    public function assetCostingEntries()
    {
        return $this->hasMany(\App\Models\FixedAssets\AssetCostingEntry::class, 'goods_received_items_stock_in_id', 'id');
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
    protected $order = ['id' => 'asc'];
    protected $_from_date;
    protected $_to_date;
    protected $_project_id;

    //methods to set custom search property value
    public function setFromDate($from_date)
    {
        $this->_from_date = $from_date;
    }
    public function setToDate($to_date)
    {
        $this->_to_date = $to_date;
    }
    public function setProjectID($project_id)
    {
        $this->_project_id = $project_id;
    }

    public function requisitionDelivery() : HasManyThrough
    {
        return $this->hasManyThrough(
            RequisitionDelivery::class,
            PurchaseOrderRequisition::class,
            'purchase_order_id', // Foreign key on PurchaseOrderRequisition
            'requisition_id', // Foreign key on GoodsReceiveNote
            'purchase_order_id', // Local key on Requisition
            'requisition_id' // Local key on PurchaseOrder
        );
    }


    private function get_datatable_query()
    {
        $this->column_order = [null,'gris.id','gri.product_id','grn.grn_reference_no','grn.received_date','po.reference_no','p.name','p.is_closed',null,'gris.total_amount'];

        $query = self::with(['relGoodsReceivedItems.relGoodsReceivedNote',
        'relGoodsReceivedItems.relProduct',
        'requisitionDelivery.relDeliveryItems',
        'relPurchaseOrder.project','relPurchaseOrder.relPurchaseOrderItems'])
        ->where([['is_material','<>',1],['depreciation_status','<>',1]])
        ->whereHas('relPurchaseOrder.relPurchaseOrderItems',function($q){
            $q->where('cwip_asset_account_id','>',0);
        });

        // DB::table($this->table.' as gris')
        // ->join('pms.goods_received_items as gri','gris.goods_received_item_id','gri.id')
        // ->join('pms.products as pd','gri.product_id','pd.id')
        // ->join('pms.goods_received_notes as grn','gri.goods_received_note_id','grn.id')
        // ->join('pms.purchase_orders as po','grn.purchase_order_id','po.id')
        // ->leftJoin('pms.projects as p','po.project_id','p.id')
        // ->selectRaw("gris.id,gri.product_id,grn.grn_reference_no,grn.received_date,po.reference_no as po_reference_no,
        // p.name as project_name,p.is_closed,gris.total_amount,grn.id as grn_id,po.id as po_id,gri.product_id,pd.name as product_name")
        // ->where('gris.is_material','<>',1);

        //search query
        if (!empty($this->_from_date) && !empty($this->_to_date)) {
            $from_date = $this->_from_date;
            $to_date = $this->_to_date;
            $query->whereHas('relGoodsReceivedItems.relGoodsReceivedNote',function($q) use ($from_date,$to_date){
                $q->whereBetween('received_date', [$from_date.' 00:00:01',$to_date.' 23:59:59']);
            });

        }

        if (!empty($this->_project_id) && count($this->_project_id) > 0) {
            $project_ids = $this->_project_id;
            $query->whereHas('relPurchaseOrder.project',function($q) use ($project_ids){
                $q->whereIn('project_id', $project_ids);
            });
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
        $query = self::with(['relPurchaseOrder.relPurchaseOrderItems','relGoodsReceivedItems.relGoodsReceivedNote'])
        ->where('is_material','<>',1)
        ->whereHas('relPurchaseOrder.relPurchaseOrderItems',function($q){
            $q->where('cwip_asset_account_id','>',0);
        });
        if (!empty($this->_from_date) && !empty($this->_to_date)) {
            $from_date = $this->_from_date;
            $to_date = $this->_to_date;
            $query->whereHas('relGoodsReceivedItems.relGoodsReceivedNote',function($q) use ($from_date,$to_date){
                $q->whereBetween('received_date', [$from_date.' 00:00:01',$to_date.' 23:59:59']);
            });
        }
        return $query->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/
}
