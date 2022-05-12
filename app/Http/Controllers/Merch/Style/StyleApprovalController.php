<?php

namespace App\Http\Controllers\Merch\Style;

use App\User;
use Carbon\Carbon;
use App\Models\Merch\Style;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Hr\EmployeeApproval;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\MrCommonApproval;

class StyleApprovalController extends Controller
{
    public function index(Request $request)
    {

    }

    public function list(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $data['productType'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        return view('merch.style.approval_list',$data);
    }

    public function process_data(Request $request)
    {
        // dd($request->all());
        $getBuyer = buyer_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();
        $getProductType = product_type_by_id();
        $getAgents = agents_by_id();

        $styles = DB::table('mr_common_approval as mca')
        ->leftJoin('mr_style as ms','mca.subject_id','=','ms.stl_id')
        ->leftJoin("mr_buyer AS b", "b.b_id", "=", "ms.mr_buyer_b_id")
        ->leftJoin("mr_product_type AS t", "t.prd_type_id", "=", "ms.prd_type_id")
        ->select('mca.id as mca_id','ms.*')
        ->where('mca.status',0)
        ->when($request->buyer != '',function($q) use($request){
            $q->where("ms.mr_buyer_b_id",$request->buyer);
        })
        ->when($request->product_type != '',function($q) use($request){
            $q->where("ms.prd_type_id",$request->product_type);
        })
        ->get();
        $stlIds = collect($styles)->pluck('stl_id');
        $styleFOB = DB::table('mr_stl_bom_other_costing')
            ->whereIn('mr_style_stl_id', $stlIds)
            ->pluck('agent_fob', 'mr_style_stl_id');
        $styleOrder = DB::table('mr_order_entry')
            ->whereIn('mr_style_stl_id', $stlIds)
            ->pluck('order_id', 'mr_style_stl_id');

        $styles = collect($styles)->map(function($q) use ($getBuyer,$getBrand,$getProductType,$getSeason,$styleFOB,$getAgents){
            $q->b_name = $getBuyer[$q->mr_buyer_b_id]->b_name ?? '';
            $q->br_name = $getBrand[$q->mr_brand_br_id]->br_name ?? '';
            $q->prd_type_name = $getProductType[$q->prd_type_id]->prd_type_name ?? '';
            $q->se_name = $getSeason[$q->mr_season_se_id]->se_name . '-' . $q->stl_year ?? '';
            $q->agent_fob = $styleFOB[$q->stl_id] ?? 0;
            $q->agent_name = $getAgents[$q->local_agent]->agent_name ?? '';
            return $q;
        })->all();
        $data['styles'] = $styles;
        $data['input'] = $request->all();
        return view('merch.style.costing-process', $data)->render();
    }

    public function changeStyleApproveStatus(Request $request)
    {
        if($request->ajax())
        {
            $comment = $request->comment ?? '';
            $result = MrCommonApproval::find($request->mca_id)->update(['status'=>$request->status,'comment'=>$comment]);
            if($result)
            {
                $output = ['status'=>'success','msg'=> 'Status changed Successfully'];
            }else{
                $output = ['status'=>'error','msg'=>'Failed to change status!'];
            }
            return response()->json($output);
        }
    }

    public function processBulkApproval(Request $request)
    {
        if($request->ajax())
        {
            $result = MrCommonApproval::whereIn('id',$request->mca_ids)->update(['status'=>$request->status,'comment'=>$request->comment]);
            if($result)
            {
                $output = ['status'=>'success','msg'=> 'All Status changed Successfully'];
            }else{
                $output = ['status'=>'error','msg'=>'Failed to change all status!'];
            }
            return response()->json($output);
        }
    }

    public function verify_approval_url(Request $request)
    {
        if(auth()->check())
        {
            if(($request->email == auth()->user()->email) && (base64_decode($request->_token) == 'style_costing'))
            {
                return redirect('merch/style/style-approval-list');
            }else{
                return redirect('merchandising');
            }
        }else{
            $user = User::where('email',$request->email)->first();
            if($user)
            {
                if (Auth::loginUsingId($user->id)) {
                    return redirect('merch/style/style-approval-list');
                }else{
                    return redirect('merchandising');
                }
            }else{
                return redirect('merchandising');
            }
        }
    }

    public function style_costing_details(int $mca_id)
    {
        $approve_data = MrCommonApproval::find($mca_id);
        $stl_id = $approve_data->subject_id;
        $style = DB::table("mr_style AS s")
        ->select(
            "s.stl_id",
            "s.stl_type",
            "s.stl_no",
            "b.b_name",
            "t.prd_type_name",
            "g.gmt_name",
            "s.stl_product_name",
            "s.stl_description",
            "se.se_name",
            "s.stl_smv",
            "s.stl_img_link",
            "s.stl_addedby",
            "s.stl_added_on",
            "s.updated_by",
            "s.updated_at",
            "s.stl_status",
            "s.techpack"
        )
        ->leftJoin("mr_buyer AS b", "b.b_id", "=", "s.mr_buyer_b_id")
        ->whereIn('b.b_id', auth()->user()->buyer_permissions())
        ->leftJoin("mr_product_type AS t", "t.prd_type_id", "=", "s.prd_type_id")
        ->leftJoin("mr_garment_type AS g", "g.gmt_id", "=", "s.gmt_id")
        ->leftJoin("mr_season AS se", "se.se_id", "=", "s.mr_season_se_id")
        ->where("s.stl_id", $stl_id)
        ->first();

        $text = $style->techpack;
        $exploded = $this->multiexplode(array("/", ".", "¿"), $text);

        if (count($exploded) == 1) {
            $uploaded_techpack = null;
        } else {
            $uploaded_techpack = $exploded[4] . '.' . end($exploded);
        }

        $styleImages = DB::table('mr_style_image')->where('mr_stl_id', $stl_id)->get();


        $styleCatMcatFabs = DB::table("mr_stl_bom_n_costing")
            ->leftJoin('mr_material_category', 'mr_stl_bom_n_costing.mr_material_category_mcat_id', '=', 'mr_material_category.mcat_id')
            ->leftJoin('mr_cat_item', 'mr_stl_bom_n_costing.mr_cat_item_id', '=', 'mr_cat_item.id')
            ->leftJoin('mr_supplier', 'mr_stl_bom_n_costing.mr_supplier_sup_id', '=', 'mr_supplier.sup_id')
            ->leftJoin('mr_article', 'mr_stl_bom_n_costing.mr_article_id', '=', 'mr_article.id')
            ->leftJoin('mr_composition', 'mr_stl_bom_n_costing.mr_composition_id', '=', 'mr_composition.id')
            ->leftJoin('mr_construction', 'mr_stl_bom_n_costing.mr_construction_id', '=', 'mr_construction.id')
            ->leftJoin('mr_material_color', 'mr_stl_bom_n_costing.clr_id', '=', 'mr_material_color.clr_id')
            ->where('mr_stl_bom_n_costing.mr_style_stl_id', $stl_id)
            ->where('mr_stl_bom_n_costing.mr_material_category_mcat_id', 1)
            ->get();

        $styleCatMcatSwings = DB::table("mr_stl_bom_n_costing")
            ->leftJoin('mr_material_category', 'mr_stl_bom_n_costing.mr_material_category_mcat_id', '=', 'mr_material_category.mcat_id')
            ->leftJoin('mr_cat_item', 'mr_stl_bom_n_costing.mr_cat_item_id', '=', 'mr_cat_item.id')
            ->leftJoin('mr_supplier', 'mr_stl_bom_n_costing.mr_supplier_sup_id', '=', 'mr_supplier.sup_id')
            ->leftJoin('mr_article', 'mr_stl_bom_n_costing.mr_article_id', '=', 'mr_article.id')
            ->leftJoin('mr_composition', 'mr_stl_bom_n_costing.mr_composition_id', '=', 'mr_composition.id')
            ->leftJoin('mr_construction', 'mr_stl_bom_n_costing.mr_construction_id', '=', 'mr_construction.id')
            ->leftJoin('mr_material_color', 'mr_stl_bom_n_costing.clr_id', '=', 'mr_material_color.clr_id')
            ->where('mr_stl_bom_n_costing.mr_style_stl_id', $stl_id)
            ->where('mr_stl_bom_n_costing.mr_material_category_mcat_id', 2)
            ->get();

        $styleCatMcatFinishing = DB::table("mr_stl_bom_n_costing")
            ->leftJoin('mr_material_category', 'mr_stl_bom_n_costing.mr_material_category_mcat_id', '=', 'mr_material_category.mcat_id')
            ->leftJoin('mr_cat_item', 'mr_stl_bom_n_costing.mr_cat_item_id', '=', 'mr_cat_item.id')
            ->leftJoin('mr_supplier', 'mr_stl_bom_n_costing.mr_supplier_sup_id', '=', 'mr_supplier.sup_id')
            ->leftJoin('mr_article', 'mr_stl_bom_n_costing.mr_article_id', '=', 'mr_article.id')
            ->leftJoin('mr_composition', 'mr_stl_bom_n_costing.mr_composition_id', '=', 'mr_composition.id')
            ->leftJoin('mr_construction', 'mr_stl_bom_n_costing.mr_construction_id', '=', 'mr_construction.id')
            ->leftJoin('mr_material_color', 'mr_stl_bom_n_costing.clr_id', '=', 'mr_material_color.clr_id')
            ->where('mr_stl_bom_n_costing.mr_style_stl_id', $stl_id)
            ->where('mr_stl_bom_n_costing.mr_material_category_mcat_id', 3)
            ->get();

        $special_operations = DB::table("mr_style_operation_n_cost AS oc")
            ->leftJoin("mr_operation AS o", "oc.mr_operation_opr_id", "=", "o.opr_id")
            ->where("oc.mr_style_stl_id", $stl_id)
            ->where("oc.opr_type", 2)
            ->get();

        $other_cost = BomOtherCosting::where('mr_style_stl_id', $stl_id)->first();
        $styleImages = [];
        return view('merch/style/style-details',compact(
            "style",
            "styleCatMcatFabs",
            "styleCatMcatSwings",
            "styleCatMcatFinishing",
            "other_cost",
            "special_operations",
            'uploaded_techpack',
            'styleImages',
            'approve_data'
        ))->render();
    }

    protected function multiexplode($delimiters, $string)
    {
        $ready = str_replace($delimiters, $delimiters[0], $string);
        $launch = explode($delimiters[0], $ready);
        return $launch;
    }
}
