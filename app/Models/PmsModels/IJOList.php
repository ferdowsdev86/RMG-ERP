<?php
namespace App\Models\PmsModels;

use App\Models\BaseModel;
use App\Models\PmsModels\IOU;
use Illuminate\Support\Facades\DB;
use App\Models\PmsModels\Quotations;
use App\Models\PmsModels\Grn\GoodsReceivedNote;

class IJOList extends BaseModel
{
	protected $table = 'pms.purchase_orders';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public function ijo()
    {
        return $this->belongsTo(IOU::class,'iou_id','id');
    }

    public function quotation()
    {
        return $this->belongsTo(Quotations::class,'quotation_id','id');
    }

    public function relGoodReceiveNote()
    {
        return $this->hasMany(GoodsReceivedNote::class, 'purchase_order_id', 'id');
    }


     /******************************************
     * * * Begin :: Custom Datatable Code * * *
    *******************************************/
    //custom search column property
    protected $order = ['po.id' => 'desc'];
    protected $_reference_no;
    protected $_quotation_no;
    protected $_po_from_date;
    protected $_po_to_date;


    //methods to set custom search property value
    public function setReferenceNo($reference_no)
    {
        $this->_reference_no = $reference_no;
    }
    public function setQuotationNo($quotation_no)
    {
        $this->_quotation_no = $quotation_no;
    }
    public function setIJOFromDate($po_from_date)
    {
        $this->_po_from_date = $po_from_date;
    }
    public function setIJOToDate($po_to_date)
    {
        $this->_po_to_date = $po_to_date;
    }

    private function get_datatable_query()
    {
        $this->column_order = ['po.id', 'po.reference_no', 'po.po_date','s.name', 'q.reference_no','po.total_price','po.vat','po.gross_price', 'iou.iou_code', null];
        $includeUsers = includeUsers();
        // dd(auth()->user()->hasRole('Department-Head'),$includeUsers);
        $query = DB::table($this->table.' as po')
        ->leftJoin('pms.quotations as q','po.quotation_id','q.id')
        ->leftJoin('mr_supplier as s','q.supplier_id','s.sup_id')
        ->leftJoin('pms.iou as iou','po.iou_id','iou.id')
        ->leftJoin('users as u','po.created_by','u.id')
        ->where('q.type','direct-purchase')
        ->where(function($q)  use ($includeUsers){
            // dd(auth()->user()->hasRole('Department-Head'));
            if(!auth()->user()->hasRole('Super Admin')){
                if(auth()->user()->hasRole('Department-Head') || auth()->user()->hasRole('Purchase-Department')){
                    $includeUsers = DB::table('hr_as_basic_info as b')
                    ->join('users as u', 'u.associate_id', 'b.associate_id')
                    ->whereIn('b.reporting_to', [auth()->user()->associate_id])
                    ->pluck('id');
                    $q->where('po.created_by',auth()->user()->id)->orWhereIn('po.created_by',$includeUsers);
                    // dd($q->pluck('po.created_by')->unique()->sort()->implode(', '));
                }elseif (auth()->user()->hasRole('Employee')) {
                    $q->where('po.created_by',auth()->user()->id);
                }
            }
        })
        ->select('po.*','q.reference_no as quotation_no','s.sup_name','s.sup_code','iou.iou_code','u.name','u.associate_id',
    DB::raw("(SELECT COUNT(grn.id) FROM pms.goods_received_notes AS grn WHERE grn.purchase_order_id = po.id) AS count_grn"));

        //search query
        if (!empty($this->_reference_no)) {
            $query->where('po.reference_no', 'like', '%' . $this->_reference_no . '%');
        }
        if (!empty($this->_quotation_no)) {
            $query->where('q.reference_no', 'like', '%' . $this->_quotation_no . '%');
        }
        if (!empty($this->_po_from_date) && !empty($this->_po_to_date)) {
            $query->whereBetween('po.po_date', [$this->_po_from_date.' 00:00:01',$this->_po_to_date.' 23:59:59']);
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
        return  DB::table($this->table.' as po')->join('pms.quotations as q','po.quotation_id','q.id') ->where('q.type','direst-purchase')->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/

}
