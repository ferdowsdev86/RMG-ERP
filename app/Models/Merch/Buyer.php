<?php

namespace App\Models\Merch;

use DB;
use App\Models\BaseModel;
use App\Models\Merch\Brand;
use App\Models\Merch\Style;
use App\Models\Merch\MrTeam;
use App\Models\Merch\Season;
use App\Models\Merch\BuyerAgent;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\SampleType;
use App\Models\Merch\BuyerContact;
use Spatie\Activitylog\Traits\LogsActivity;

class Buyer extends BaseModel
{
    use LogsActivity;

    protected $table= 'mr_buyer';
    public $timestamps= false;
    protected $primaryKey = 'b_id';

    const BUYER_LEVIS = 68;
    const BUYER_CENTRIC = 197;
    const BUYER_LUCKY_BRAND = 206;
    const BUYER_ORBICO = 214;
    const BUYER_LIVERPOOL = 215;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];


    protected static $logName = 'mr_buyer';
    protected static $logOnlyDirty = true;
    protected static $logAttributes = ['b_name','phone','mobile','tin','trade','vat','owner_name','owner_nid','owner_contact', 'opening_balance', 'balance_type'];

    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->created_by = auth()->user()->id;
            $model->updated_by = NULL;
        });
        static::updating(function ($model) {
            $model->updated_by = auth()->user()->id;
        });
    }
    // All Buyer list
    public static function getBuyerList()
    {
    	return Buyer::pluck("b_name", "b_id");
    }

    public function buyer_contacts()
    {
    	return $this->hasMany(BuyerContact::class, 'b_id', 'b_id');
    }

    public static function checkExistBuyer($data)
    {
    	return DB::table("mr_buyer")
    	->where('b_name', $data['march_buyer_name'])
    	->where('b_address', $data['march_buyer_address'])
    	->where('b_country', $data['country'])
    	->first();
    }


    public function agents()
    {
        return $this->hasMany(BuyerAgent::class,'buyer_id','b_id');
    }
    public function teams()
    {
        return $this->hasMany(MrTeam::class,'mr_buyer_id','b_id');
    }

    public function brands()
    {
        return $this->hasMany(Brand::class,'b_id','b_id');
    }

    public function styles()
    {
        return $this->hasMany(Style::class,'mr_buyer_b_id','b_id');
    }

    public function sammples()
    {
        return $this->hasMany(SampleType::class,'b_id','b_id');
    }

    public function seasons()
    {
        return $this->hasMany(Season::class,'b_id','b_id');
    }

    public function orders()
    {
        return $this->hasMany(OrderEntry::class,'mr_buyer_b_id','b_id');
    }

    protected $_buyer_id;
    protected $_stl_no;
    protected $_product;
    protected $_brand;
    protected $_smv;

    protected $_order_code;
    protected $_order_ref_no;
    protected $_order_stl_no;

    public function setBuyerID($buyer_id)
    {
        $this->_buyer_id = $buyer_id;
    }
    public function setStlNo($stl_no)
    {
        $this->_stl_no = $stl_no;
    }
    public function setProduct($product)
    {
        $this->_product = $product;
    }
    public function setBrand($brand)
    {
        $this->_brand = $brand;
    }
    public function setSMV($smv)
    {
        $this->_smv = $smv;
    }
    public function setOrderCode($order_code)
    {
        $this->_order_code = $order_code;
    }
    public function setOrderRefNo($order_ref_no)
    {
        $this->_order_ref_no = $order_ref_no;
    }
    public function setOrderStlNo($order_stl_no)
    {
        $this->_order_stl_no = $order_stl_no;
    }


    /*********************************
     * Start :: Buyer Style Datatable *
    ***********************************/
    protected $style_column_order;
    protected $style_order = ['st.stl_id' => 'desc'];

    private function get_style_datatable_query()
    {
        //Column Sorting 
        $this->style_column_order = ['st.stl_id','','pt.prd_type_name','st.stl_no','s.se_name','br.br_name',
        'st.stl_product_name','st.stl_smv','st_bom.agent_fob','a.agent_name',''];
        
        $query = DB::table('mr_style as st')
        ->leftJoin('mr_brand as br','st.mr_brand_br_id','=','br.br_id')
        ->leftJoin('mr_product_type as pt','st.prd_type_id','=','pt.prd_type_id')
        ->leftJoin('mr_season as s','st.mr_season_se_id','=','s.se_id')
        ->leftJoin('mr_agents as a','st.local_agent','=','a.id')
        ->leftJoin('mr_stl_bom_other_costing as st_bom','st.stl_id','=','st_bom.mr_style_stl_id')
        ->select('st.*','br.br_name','pt.prd_type_name','s.se_name','st_bom.agent_fob','a.agent_name')
        ->where('st.mr_buyer_b_id',$this->_buyer_id);

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->style_column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->style_order)) {
            $query->orderBy(key($this->style_order), $this->style_order[key($this->style_order)]);
        }

        
        //search query
        if (!empty($this->_stl_no)) {
            $query->where('st.stl_no', 'like', '%' . $this->_stl_no . '%');
        }
        if (!empty($this->_product)) {
             $query->where('pt.prd_type_name', 'like', '%' . $this->_product . '%');
        }
        if (!empty($this->_brand)) {
             $query->where('br.br_name', 'like', '%' . $this->_brand . '%');
        }
        if (!empty($this->_smv)) {
             $query->where('st.stl_smv',$this->_smv);
        }

        return $query;
    }

    public function getStyleDatatableList()
    {
        $query = $this->get_style_datatable_query();
        if ($this->lengthVlaue != -1) {
            $query->offset($this->startVlaue)->limit($this->lengthVlaue);
        }
        return $query->get();
    }

    public function style_count_filtered()
    {
        $query = $this->get_style_datatable_query();
        return $query->get()->count();
    }

    public function style_count_all()
    {
        return DB::table('mr_style')->where('mr_buyer_b_id',$this->_buyer_id)->get()->count();
    }
    /******************************************
     * * * End :: Custom Datatable Code * * *
    *******************************************/
   
    /**********************************
     * Start :: Sample Datatable Code *
    ***********************************/
    protected $sample_column_order;
    protected $sample_order = ['sr.buyer' => 'desc'];

    private function get_sample_datatable_query()
    {
        //Column Sorting 
        $this->sample_column_order = ['','sr.hr_unit_id','s.stl_no','sr.sample_type','sr.product_type','sr.garment_type','sr.session',
        'sr.color','sr.size','sr.suppplier','sr.quantity','sr.requisition_date','sr.send_date','sr.test_send_date','sr.test_status'];
        
        $query = DB::table('mr_sample_requisition as sr')
        ->leftJoin('mr_style as s','sr.style','=','s.stl_id')
        ->select('sr.*','s.stl_no')
        ->where('sr.buyer',$this->_buyer_id)
        ->whereNull('sr.deleted_at');

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->sample_column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->sample_order)) {
            $query->orderBy(key($this->sample_order), $this->sample_order[key($this->sample_order)]);
        }
        return $query;
    }

    public function getSampleDatatableList()
    {
        $getSeason = season_by_id();
        $getProductType = product_type_by_id();
        $getUnit = unit_by_id();
        $getGarmentType = garment_type_by_id();
        $getSupplier = supplier_by_id();
        $getSampleType = sample_type_by_id();
        $getArticle = article_by_id();

        $query = $this->get_sample_datatable_query();
        if ($this->lengthVlaue != -1) {
            $query->offset($this->startVlaue)->limit($this->lengthVlaue);
        }
        // dd($query->get());
        $query = collect($query->get())->map(function($q) use ($getSeason,$getProductType,$getUnit,$getGarmentType,$getSupplier,$getSampleType,$getArticle){
            $q->sample_name = isset($getSampleType[$q->sample_type]) ? $getSampleType[$q->sample_type]->sample_name : '';
            $q->prd_type_name = isset($getProductType[$q->product_type]) ? $getProductType[$q->product_type]->prd_type_name : '';
            $q->gmt_name = isset($getGarmentType[$q->garment_type]) ? $getGarmentType[$q->garment_type]->gmt_name : '';
            $q->session = isset($getSeason[$q->season]) ? $getSeason[$q->season]->se_name : '';
            $q->suppplier = isset($getSupplier[$q->supplier]) ? $getSupplier[$q->supplier]->sup_name : '';
            $q->hr_unit_name = isset($getUnit[$q->hr_unit_id]) ? $getUnit[$q->hr_unit_id]['hr_unit_name'] : '';
            $q->artical = isset($getArticle[$q->artical]) ? $getArticle[$q->artical]->art_name : '';
            $q->construction = isset($getArticle[$q->artical]) ? $getArticle[$q->artical]->construction : '';
            $q->composition = isset($getArticle[$q->artical]) ? $getArticle[$q->artical]->composition : '';
            return $q;
        });

        return $query;
    }

    public function sample_count_filtered()
    {
        $query = $this->get_sample_datatable_query();
        return $query->get()->count();
    }

    public function sample_count_all()
    {
        return DB::table('mr_sample_requisition')
        ->where('buyer',$this->_buyer_id)->whereNull('deleted_at')->get()->count();
    }
    /**********************************
     * End :: Sample Datatable Code *
    ***********************************/
   
    /**********************************
     * Start :: Sample Datatable Code *
    ***********************************/
    protected $buyer_order_column_order;
    protected $buyer_order_order = ['o.order_id' => 'desc'];

    private function get_buyer_order_datatable_query()
    {
        //Column Sorting 
        $this->buyer_order_column_order = ['o.order_id','o.order_code','o.order_ref_no','o.unit_id','o.mr_brand_br_id','s.mr_season_se_id','s.stl_no','o.order_qty','o.order_delivery_date',
        'o.order_id','o.unit_change_status'];
        
        $query = DB::table('mr_order_entry as o')
        ->leftJoin('mr_style as s','o.mr_style_stl_id','=','s.stl_id')
        ->select('o.*','s.stl_no','s.stl_year','s.mr_brand_br_id as brand_id','s.mr_season_se_id as season_id')
        ->where('o.mr_buyer_b_id',$this->_buyer_id);

        if (!empty($this->_order_stl_no)) {
            $query->where('s.stl_no', $this->_order_stl_no);
        }
        if (!empty($this->_order_code)) {
            
            $query->where('o.order_code', $this->_order_code);
        }
        if (!empty($this->_order_ref_no)) {
            $query->where('o.order_ref_no', $this->_order_ref_no);
        }

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->buyer_order_column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->buyer_order_order)) {
            $query->orderBy(key($this->buyer_order_order), $this->buyer_order_order[key($this->buyer_order_order)]);
        }
        return $query;
    }

    public function getBuyerOrderDatatableList()
    {
        $getUnit = unit_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();

        $query = $this->get_buyer_order_datatable_query();
        if ($this->lengthVlaue != -1) {
            $query->offset($this->startVlaue)->limit($this->lengthVlaue);
        }
        $orderIds = collect($query->get())->pluck('order_id');
        $orderFOB = DB::table('mr_order_bom_other_costing')
            ->whereIn('mr_order_entry_order_id', $orderIds)
            ->pluck('agent_fob', 'mr_order_entry_order_id');
        // dd($query->get());
        $query = collect($query->get())->map(function($q) use ($getSeason,$getUnit,$getBrand,$orderFOB){
            $backgroundColor='';
            $changeStatus= 'No Change';
            if($q->unit_change_status ==1){
                $backgroundColor = 'bg-warning';
                $changeStatus = 'Approval Process';
            }else if($q->unit_change_status ==2){
                $backgroundColor = 'bg-success';
                $changeStatus = 'Change Approved';
            }else if($q->unit_change_status ==3){
                    $backgroundColor = 'bg-danger';
                    $changeStatus = 'Change Rejected';
            }else{
                    $backgroundColor = 'bg-primary';
            }

            $q->session = (isset($getSeason[$q->season_id]) ? $getSeason[$q->season_id]->se_name : ''). '-' . $q->stl_year ?? '';
            $q->hr_unit_name = isset($getUnit[$q->unit_id]) ? $getUnit[$q->unit_id]['hr_unit_name'] : '';
            $q->brand = isset($getBrand[$q->brand_id]) ? $getBrand[$q->brand_id]->br_name : '';
            $q->fob = isset($orderFOB[$q->order_id]) ? $orderFOB[$q->order_id] : '';
            $q->change_status = '<div class="'.$backgroundColor.' m-0 d-flex justify-content-center" style="padding: 15px 0;cursor:pointer;" onClick="showChangeApprovalHistory('.$q->order_id.')">'.$changeStatus.'</div>';
            return $q;
        });


        return $query;
    }

    public function buyer_order_count_filtered()
    {
        $query = $this->get_buyer_order_datatable_query();
        return $query->get()->count();
    }

    public function buyer_order_count_all()
    {
        return DB::table('mr_order_entry')
        ->where('mr_buyer_b_id',$this->_buyer_id)->get()->count();
    }
    /**********************************
     * End :: Sample Datatable Code *
    ***********************************/
}
