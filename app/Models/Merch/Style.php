<?php

namespace App\Models\Merch;

use DB;
//use App\Models\Merch\Style;
use App\Models\Merch\Season;
use App\Models\ApprovalProcess;
use App\Models\Merch\StyleImage;
use App\Models\Merch\MrCommonApproval;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Models\ProductionTracking\BundlePart;
use App\Models\ProductionTracking\BundleCutPart;

class Style extends Model
{
    use LogsActivity;
    protected $table= 'mr_style';
    protected $primaryKey = 'stl_id';
    public $timestamps= false;
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
    // public $rules = [
    //
    //         "stl_no" => "required|max:30|unique:mr_style,mr_buyer_b_id,prd_type_id,mr_season_se_id",
    //      ];

    protected static $process = ['module'=>'Merchandising', 'name'=>'Style Costing Approval'];

    protected static $logAttributes = ['mr_buyer_b_id', 'stl_no', 'prd_type_id', 'gmt_id','mr_season_se_id', 'stl_smv','mr_brand_br_id','stl_year','stl_garment_description', 'costing_status', 'unit_wise_production_smv', 'unit_wise_stl_smv', 'costing_consumption'];
    protected static $logName = 'style';
    protected static $logOnlyDirty = true;

    public static function checkStyleNoTextWise($data)
    {
        if($data['type'] == 'edit'){
            return Style::select('stl_no','mr_season_se_id','stl_year')
            ->where('stl_no', '=',$data['stl_no'])
            ->where('mr_season_se_id', '=',$data['season'])
            ->where('stl_year','=', $data['year'])
            ->where('stl_id', '!=',$data['style_id'])
            ->first();
        }else{
            return Style::select('stl_no','mr_season_se_id','stl_year')
            ->where('stl_no', $data['stl_no'])
            ->where('mr_season_se_id', $data['season'])
            ->where('stl_year', $data['year'])
            ->first();

        }

    }
    // public static function checkStyleNoTextWise($stl_no)
    // {
    // 	return Style::select('stl_no')->where('stl_no', $stl_no)->first();
    // }

    public function style_image()
    {
    	return $this->hasMany(StyleImage::class, 'mr_stl_id', 'stl_id');
    }

    public function order()
    {
        return $this->hasMany('App\Models\Merch\OrderEntry', 'stl_id', 'mr_style_stl_id');
    }

    public static function getStyleInfo($selectedField)
    {
        $query = DB::table("mr_style")
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if(!login_user_team()->isEmpty())
        // {
        //     $query->where(function ($q) {
        //         $q->whereIn('mr_team_id',login_user_team())
        //             ->orWhere('mr_team_id', null);
        //     });
        // }
        if($selectedField != 'all'){
            $query->select($selectedField);
        }
        return $query->orderBy('stl_id', 'desc')->get();
    }

    public static function getStyleIdWiseStyleInfo($id, $selectedField)
    {
        $query = DB::table("mr_style")
        ->where("stl_id", $id)
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions());
        // if(!login_user_team()->isEmpty())
        // {
        //     $query->where(function ($q) {
        //         $q->whereIn('mr_team_id',login_user_team())
        //             ->orWhere('mr_team_id', null);
        //     });
        // }
        if($selectedField != 'all'){
            $query->select($selectedField);
        }
        return $query->first();
    }

    public static function getStyleIdWiseStyleSelectedInfo($id, $selectedField)
    {
        $query = DB::table("mr_style")
        ->where("stl_id", $id);
        if($selectedField != 'all'){
            $query->select($selectedField);
        }
        return $query->first();
    }

    public static function getSeasonStyleBuyerIdWise($buyerid)
    {
        $season = DB::table('mr_season');
        $season_sql = $season->toSql();

        $getSeason = DB::table('mr_style AS stl')
        ->select(DB::raw('CONCAT_WS("-", se_id, stl_year) AS id'), DB::raw('CONCAT_WS("-", se_name, stl_year) AS text'))
        ->leftjoin(DB::raw('(' . $season_sql. ') AS s'), function($join) use ($season) {
            $join->on('stl.mr_season_se_id','s.se_id')->addBinding($season->getBindings());
        })
        ->where('s.b_id', $buyerid)
        ->orderBy('text', 'desc')
        ->groupBy('text')
        ->get();

        return $getSeason;
    }
    public static function getProcess()
    {
        $module = Style::$process;
        return ApprovalProcess::getApprovalProcessByNameModule($module);

    }

    public function process()
    {
        return $this->hasMany(MrCommonApproval::class, 'subject_id', 'stl_id');
    }


    // public static function getBuyerWiseStyle($buyer)
    // {
    //     $query = self::toBase();
    //     if(is_array($buyer))
    //     {
    //         $query->whereIn('mr_buyer_b_id',$buyer)->orderBy('mr_buyer_b_id','asc');
    //     }else{
    //         $query->where('mr_buyer_b_id',$buyer);
    //     }
    //     return $query->orderBy('stl_id','asc')->pluck('stl_no','stl_id');
    // }

    // public static function getBrandWiseStyle($brand)
    // {
    //     $query = self::toBase();
    //     if(is_array($brand))
    //     {
    //         $query->whereIn('mr_brand_br_id',$brand)->orderBy('mr_brand_br_id','asc');
    //     }else{
    //         $query->where('mr_brand_br_id',$brand);
    //     }
    //     return $query->orderBy('stl_id','asc')->pluck('stl_no','stl_id');
    // }

    public static function getDynamicFieldWiseStyleList(array $data)
    {
        $query = self::toBase()->select('stl_id','stl_no');

        if(isset($data['buyer']))
        {
            if(is_array($data['buyer']) && count($data['buyer']) > 0)
            {
                $query->whereIn('mr_buyer_b_id',$data['buyer'])->orderBy('mr_buyer_b_id','asc');
            }else{
                if(!is_array($data['buyer'])){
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
        if(isset($data['product_type']))
        {
            if(is_array($data['product_type']) && count($data['product_type']) > 0)
            {
                $query->whereIn('prd_type_id',$data['product_type'])->orderBy('prd_type_id','asc');
            }else{
                if(!is_array($data['product_type'])){
                    $query->when($data['product_type'] != '',function($q) use ($data) {
                        $q->where('prd_type_id',$data['product_type']);
                    });
                }
            }
        }
        if(isset($data['gmt_type']))
        {
            if(is_array($data['gmt_type']) && count($data['gmt_type']) > 0)
            {
                $query->whereIn('gmt_id',$data['gmt_type'])->orderBy('gmt_id','asc');
            }else{
                if(!is_array($data['gmt_type']))
                {
                    $query->when($data['gmt_type'] != '',function($q) use ($data) {
                        $q->where('gmt_id',$data['gmt_type']);
                    });
                }
            }
        }
        if(isset($data['year']))
        {
            $query->when($data['year'] != '',function($q) use ($data) {
                $q->where('stl_year',$data['year']);
            });
        }
        return $query->orderBy('stl_id','asc')->get();
    }

    public function bundle_parts()
    {
        return $this->hasMany(BundlePart::class,'stl_id','stl_id');
    }
    public function season()
    {
        return $this->belongsTo(Season::class,'mr_season_se_id','se_id');
    }
}
