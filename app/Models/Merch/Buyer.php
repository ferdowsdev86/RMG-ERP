<?php

namespace App\Models\Merch;

use DB;
use App\Models\BaseModel;
use App\Models\Merch\Brand;
use App\Models\Merch\Buyer;
use App\Models\Merch\Style;
use App\Models\Merch\Season;
use App\Models\Merch\BuyerAgent;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\SampleType;
use App\Models\Merch\BuyerContact;

class Buyer extends BaseModel
{
    protected $table= 'mr_buyer';
    public $timestamps= false;
    protected $primaryKey = 'b_id';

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

    public function setBuyerID($buyer_id)
    {
        $this->_buyer_id = $buyer_id;
    }
    public function setStlNo($stl_no)
    {
        $this->_stl_no = $stl_no;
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
        'st.stl_product_name','st.stl_smv','st_bom.agent_fob','a.agent_name'];
        
        $query = DB::table('mr_style as st')
        ->leftJoin('mr_brand as br','st.mr_brand_br_id','=','br.br_id')
        ->leftJoin('mr_product_type as pt','st.prd_type_id','=','pt.prd_type_id')
        ->leftJoin('mr_season as s','st.mr_season_se_id','=','s.se_id')
        ->leftJoin('mr_agents as a','st.local_agent','=','a.id')
        ->leftJoin('mr_stl_bom_other_costing as st_bom','st.stl_id','=','st_bom.mr_style_stl_id')
        ->select('st.*','br.br_name','pt.prd_type_name','s.se_name','st_bom.agent_fob','a.agent_name')
        ->where('st.mr_buyer_b_id',$this->_buyer_id);

        //search query
        if (!empty($this->_stl_no)) {
            $query->where('st.stl_no', 'like', '%' . $this->_stl_no . '%');
        }

        //order by data fetching code
        if (isset($this->orderValue) && isset($this->dirValue)) { //orderValue is the index number of table header and dirValue is asc or desc
            $query->orderBy($this->style_column_order[$this->orderValue], $this->dirValue); //fetch data order by matching column
        } else if (isset($this->style_order)) {
            $query->orderBy(key($this->style_order), $this->style_order[key($this->style_order)]);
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
    protected $sample_order = ['st.stl_id' => 'desc'];

    private function get_sample_datatable_query()
    {
        //Column Sorting 
        $this->sample_column_order = ['st.stl_id','','pt.prd_type_name','st.stl_no','s.se_name','br.br_name',
        'st.stl_product_name','st.stl_smv','st_bom.agent_fob','a.agent_name'];
        
        $query = DB::table('mr_style as st')
        ->leftJoin('mr_brand as br','st.mr_brand_br_id','=','br.br_id')
        ->leftJoin('mr_product_type as pt','st.prd_type_id','=','pt.prd_type_id')
        ->leftJoin('mr_season as s','st.mr_season_se_id','=','s.se_id')
        ->leftJoin('mr_agents as a','st.local_agent','=','a.id')
        ->leftJoin('mr_stl_bom_other_costing as st_bom','st.stl_id','=','st_bom.mr_style_stl_id')
        ->select('st.*','br.br_name','pt.prd_type_name','s.se_name','st_bom.agent_fob','a.agent_name')
        ->where('st.mr_buyer_b_id',$this->_buyer_id);

        //search query
        if (!empty($this->_stl_no)) {
            $query->where('st.stl_no', 'like', '%' . $this->_stl_no . '%');
        }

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
        $query = $this->get_sample_datatable_query();
        if ($this->lengthVlaue != -1) {
            $query->offset($this->startVlaue)->limit($this->lengthVlaue);
        }
        return $query->get();
    }

    public function sample_count_filtered()
    {
        $query = $this->get_sample_datatable_query();
        return $query->get()->count();
    }

    public function sample_count_all()
    {
        return DB::table('mr_style')->where('mr_buyer_b_id',$this->_buyer_id)->get()->count();
    }
    /**********************************
     * End :: Sample Datatable Code *
    ***********************************/
}
