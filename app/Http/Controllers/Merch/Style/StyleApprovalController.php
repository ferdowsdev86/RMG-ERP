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
use App\Models\Merch\MrCommonApproval;

class StyleApprovalController extends Controller
{
    public function index(Request $request)
    {

    }

    public function list(Request $request)
    {
        $input = $request->all();

        $getBuyer = buyer_by_id();
        $getSeason = season_by_id();
        $getBrand = brand_by_id();
        $getProductType = product_type_by_id();
        $getAgents = agents_by_id();

        $styles = DB::table('mr_common_approval as mca')
        ->leftJoin('mr_style as ms','mca.subject_id','=','ms.stl_id')
        ->select('mca.id as mca_id','ms.*')
        ->where('mca.status',0)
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
        // dd($data);
        return view('merch.style.approval_list', $data);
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
}
