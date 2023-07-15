<?php

namespace App\Http\Controllers\Merch\Style;

use App\Http\Controllers\Controller;
use App\Models\Hr\EmployeeApproval;
use App\Models\Hr\HrAllGivenBenefits;
use App\Models\Merch\BomOtherCosting;
use App\Models\Merch\MrCommonApproval;
use App\Models\Merch\Style;
use App\Notifications\Merch\StyleCostingApprovalNotification;
use App\Services\Merch\StyleService;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StyleApprovalController extends Controller
{
    protected $styleService;

    public function __construct(StyleService $styleService)
    {
        ini_set("zlib.output_compression", 1);
        $this->styleService = $styleService;
    }
    public function index(Request $request)
    {

    }

    public function list(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $data['productType'] = collect(product_type_by_id())->pluck('prd_type_name', 'prd_type_id');
        $getProcess = Style::getProcess();
        $data['layer'] = $getProcess->active_process ?? [];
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
        $benefitApproval = MrCommonApproval::where('approval_name', 'style_costing')->get()->groupBy('subject_id', true);
        $styles = DB::table('mr_common_approval as mca')
        ->leftJoin('mr_style as ms','mca.subject_id','=','ms.stl_id')
        ->leftJoin("mr_buyer AS b", "b.b_id", "=", "ms.mr_buyer_b_id")
        ->leftJoin("mr_product_type AS t", "t.prd_type_id", "=", "ms.prd_type_id")
        ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
        ->select('mca.id as mca_id','pd.label_name','ms.*')
        ->where([['mca.status',0],['mca.approval_name','style_costing']])
        ->whereIn('ms.mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->when($request->buyer != '',function($q) use($request){
            $q->where("ms.mr_buyer_b_id",$request->buyer);
        })
        ->when($request->product_type != '',function($q) use($request){
            $q->where("ms.prd_type_id",$request->product_type);
        })
        ->orderBy('mca.id','desc')
        ->get();
        $stlIds = collect($styles)->pluck('stl_id');
        $styleOtherCost = DB::table('mr_stl_bom_other_costing')
            ->select('agent_fob','cm','mr_style_stl_id')
            ->whereIn('mr_style_stl_id', $stlIds)
            ->get();
        $styleOtherCost = $styleOtherCost->keyBy('mr_style_stl_id');  

        $specialOperations = DB::table("mr_style_operation_n_cost AS oc")
            ->leftJoin("mr_operation AS o", "oc.mr_operation_opr_id", "=", "o.opr_id")
            ->whereIn("oc.mr_style_stl_id", $stlIds)
            ->where("oc.opr_type", 2)
            ->where("o.opr_id", 9)
            ->get();
        $specialOperations = $specialOperations->keyBy('mr_style_stl_id');
        
        $styleOrder = DB::table('mr_order_entry')
            ->whereIn('mr_style_stl_id', $stlIds)
            ->pluck('order_id', 'mr_style_stl_id');
        $styles = collect($styles)->map(function($q) use ($getBuyer,$getBrand,$getProductType,$getSeason,$getAgents,$benefitApproval,$styleOtherCost,$specialOperations){
            
            $q->b_name = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_name : '';
            $q->br_name = isset($getBrand[$q->mr_brand_br_id]) ?  $getBrand[$q->mr_brand_br_id]->br_name : '';
            $q->prd_type_name = isset($getProductType[$q->prd_type_id]) ?  $getProductType[$q->prd_type_id]->prd_type_name : '';
            $q->se_name = isset($getSeason[$q->mr_season_se_id]) ?  $getSeason[$q->mr_season_se_id]->se_name . '-' . $q->stl_year : '';
            $q->agent_fob = isset($styleOtherCost[$q->stl_id]->agent_fob) ? $styleOtherCost[$q->stl_id]->agent_fob : 0;
            $q->cm = isset($styleOtherCost[$q->stl_id]->cm) ? $styleOtherCost[$q->stl_id]->cm : 0;
            $q->wash_cm = isset($specialOperations[$q->stl_id]->unit_price) ? $specialOperations[$q->stl_id]->unit_price : 0;
            $q->cpm = 0;
            $q->cpm_label = 'bg-default';
            $q->cpm_color = 'text-blue';
            if($q->cm > 0 && $q->stl_smv > 0){
                $q->cpm = number_format((float)$q->cm/$q->stl_smv,2,'.', '');
            }
            if($q->cpm < .04){
               $q->cpm_label = 'bg-warning';
               $q->cpm_color = 'text-white'; 
            }
            $q->agent_name = isset($getAgents[$q->local_agent]) ?  $getAgents[$q->local_agent]->agent_name : '';
            if(isset($benefitApproval[$q->stl_id])){
                $q->process = $benefitApproval[$q->stl_id]??[];
                $processData = collect($benefitApproval[$q->stl_id])->where('status',0)->first();
                if($processData != null){
                    $q->process_name = collect($processData)->only('permission')->values()->first();
                    $q->approval_id = collect($processData)->only('id')->values()->first();
                    $q->process_id = collect($processData)->only('process_id')->values()->first();
                }
                return $q;
            }
            return $q;
        })->all();

        $styles = collect($styles)->map(function($q){
            if(count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $styles = array_filter($styles->toArray());
        $data['styles'] = $styles;
        $data['input'] = $request->all();
        // dd($data['styles']);
        return view('merch.style.costing-process', $data)->render();
    }

    public function changeStyleApproveStatus(Request $request)
    {
        if($request->ajax())
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $msg = '';
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $getProcess = MrCommonApproval::with('process_details', 'subject')->findOrFail($request->mca_id);
                $pendingProcess = $approvalProcess[$request->process_name];
                $getProcess->comment = $request->comment ?? '';
                $getProcess->status = $request->status;
                $getProcess->causer_id =  auth()->user()->id;
                $getProcess->updated_by = auth()->user()->id;
                $result = $getProcess->update();
                if($getProcess->status == 1){
                    $finalFlag = 0;
                    if(!isset($approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1])){
                        $finalFlag = 1;
                    }
                    if($finalFlag == 0){
                        $nextPermission = $approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1];
                        $nextProcess = $approvalProcess[$nextPermission];
                        $cpmFlag = 0;
                        $stlId = $getProcess->subject_id;
                        $smv = $getProcess->subject['stl_smv'];
                        $stlCm = DB::table('mr_stl_bom_other_costing')
                            ->where('mr_style_stl_id', $stlId)
                            ->pluck('cm')
                            ->first()??0;
                        if($stlCm > 0 && $smv > 0){
                            $cpm = number_format((float)$stlCm/$smv,2,'.', '');
                            if($cpm < .04){
                                $cpmFlag = 1;
                            }
                        }else{
                            $cpmFlag = 1;
                        }
                        if($getProcess->process_details->stage == 1 && $nextProcess != null && $cpmFlag == 1){
                            $getProcess->process_details->stage = 0;
                        }
                        if($getProcess->process_details->stage == 0)
                        {
                            if($nextProcess != null){
                                $approval = array(
                                    'process_id' => $nextProcess['id'],
                                    'approval_name' => $getProcess->approval_name,
                                    'description' => $getProcess->description,
                                    'subject_type' => $getProcess->subject_type,
                                    'subject_id' => $getProcess->subject_id,
                                    'causer_type' => 'App\User',
                                    'status' => 0,
                                    'position' => $nextPermission,
                                    'stage_status' => $nextProcess['serial'],
                                    'permission' => $nextProcess['permission'],
                                    'created_by' => auth()->user()->id,
                                    'created_at' => date('Y-m-d H:i:s')
                                );
                                $mail_notification_data = $approval;
                                $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                $getStyle = Style::where('stl_id',$getProcess->subject_id)->first();
                                $mail_notification_data['style_no'] = $getStyle->stl_no;
                                $mail_notification_data['buyer'] = isset($getBuyer[$getStyle->mr_buyer_b_id]) ? $getBuyer[$getStyle->mr_buyer_b_id]->b_name : '';
                                $notified_users = [];
                                /*$users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getStyle){
                                    $q->where('mr_team_id',$getStyle->mr_team_id);
                                })->get();*/
                                $users = User::permission($nextProcess['permission'])->get();
                                if(!$users->isEmpty())
                                {
                                    foreach ($users as $user) {
                                        $buyer_permissions = explode(",", $user->buyer_permissions);
                                        if(in_array($getStyle->mr_buyer_b_id,$buyer_permissions))
                                        {
                                            array_push($notified_users,$user->id);
                                            $mail_notification_data['btn_link'] = url('verify-style-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('style_costing'));
                                            $user->notify((new StyleCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                        }
                                    }
                                }
                                $approval['notified_id'] = implode(",",$notified_users);
                                MrCommonApproval::insertOrIgnore($approval);
                            }else{
                                $finalFlag = 1;
                            }
                        }else{
                            $finalFlag = 1;
                        }
                    }
                    
                    if($finalFlag == 1){
                        Style::where('stl_id', $getProcess->subject_id)->update(['costing_status' => 1]);
                        $this->styleService->styleWiseOrderCostingUpdate($getProcess->subject_id);
                    }
                }else{
                    Style::where('stl_id', $getProcess->subject_id)->update(['costing_status' => 3]);
                    $msg = 'Rejected Successfully';
                }
                if($result)
                {
                    $output = ['status'=>'success','msg'=> $msg ? $msg : 'Approved Successfully'];
                }else{
                    $output = ['status'=>'error','msg'=>'Failed to change status!'];
                }
                Cache::forget('typewise_approval_count');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status'=>'error','msg'=> $th->getMessage()];
            }

            return response()->json($output);
        }
    }

    public function processBulkApproval(Request $request)
    {
        if($request->ajax())
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $msg = '';
                $getBuyer = buyer_by_id();
                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                $inserted = 0;
                if(!empty($request->data) && count($request->data) > 0)
                {
                    foreach ($request->data as $data)
                    {
                        $getProcess = MrCommonApproval::with('process_details', 'subject')->findOrFail($data['id']);
                        $pendingProcess = $approvalProcess[$data['process_name']];
                        $getProcess->comment = $request->comment ?? '';
                        $getProcess->status = $request->status;
                        $getProcess->causer_id =  auth()->user()->id;
                        $getProcess->updated_by = auth()->user()->id;
                        $result = $getProcess->update();
                        if($getProcess->status == 1){
                            $finalFlag = 0;
                            if(!isset($approvalProcessKeys[array_search($data['process_name'],$approvalProcessKeys)+1])){
                                $finalFlag = 1;
                            }
                            if($finalFlag == 0){
                                $nextPermission = $approvalProcessKeys[array_search($data['process_name'],$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $cpmFlag = 0;
                                $stlId = $getProcess->subject_id;
                                $smv = $getProcess->subject['stl_smv'];
                                $stlCm = DB::table('mr_stl_bom_other_costing')
                                    ->where('mr_style_stl_id', $stlId)
                                    ->pluck('cm')
                                    ->first()??0;
                                if($stlCm > 0 && $smv > 0){
                                    $cpm = number_format((float)$stlCm/$smv,2,'.', '');
                                    if($cpm < .04){
                                        $cpmFlag = 1;
                                    }
                                }else{
                                    $cpmFlag = 1;
                                }

                                if($getProcess->process_details->stage == 1 && $nextProcess != null && $cpmFlag == 1){
                                    $getProcess->process_details->stage = 0;
                                }
                                if($getProcess->process_details->stage == 0)
                                {
                                    if($nextProcess != null){
                                        $approval = array(
                                            'process_id' => $nextProcess['id'],
                                            'approval_name' => $getProcess->approval_name,
                                            'description' => $getProcess->description,
                                            'subject_type' => $getProcess->subject_type,
                                            'subject_id' => $getProcess->subject_id,
                                            'causer_type' => 'App\User',
                                            'status' => 0,
                                            'position' => $nextPermission,
                                            'stage_status' => $nextProcess['serial'],
                                            'permission' => $nextProcess['permission'],
                                            'created_by' => auth()->user()->id,
                                            'created_at' => date('Y-m-d H:i:s')
                                        );
                                        $mail_notification_data = $approval;
                                        $mail_notification_data['notifiable_type'] = $getProcess->approval_name;
                                        $getStyle = Style::where('stl_id',$getProcess->subject_id)->first();
                                        $mail_notification_data['style_no'] = $getStyle->stl_no;
                                        $mail_notification_data['buyer'] = isset($getBuyer[$getStyle->mr_buyer_b_id]) ? $getBuyer[$getStyle->mr_buyer_b_id]->b_name : '';
                                        $notified_users = [];
                                        /*$users = User::permission($nextProcess['permission'])->whereHas('user_team',function($q) use ($getStyle){
                                            $q->where('mr_team_id',$getStyle->mr_team_id);
                                        })->get();*/
                                        $users = User::permission($nextProcess['permission'])->get();
                                        if(!$users->isEmpty())
                                        {
                                            foreach ($users as $user) {
                                                $buyer_permissions = explode(",", $user->buyer_permissions);
                                                if(in_array($getStyle->mr_buyer_b_id,$buyer_permissions))
                                                {
                                                    array_push($notified_users,$user->id);
                                                    $mail_notification_data['btn_link'] = url('verify-style-costing-approval-url?email='.$user->email.'&&_token='.base64_encode('style_costing'));
                                                    $user->notify((new StyleCostingApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
                                                }
                                            }
                                        }
                                        $approval['notified_id'] = implode(",",$notified_users);
                                        MrCommonApproval::insertOrIgnore($approval);
                                    }else{
                                        $finalFlag = 1;
                                    }
                                }else{
                                    $finalFlag = 1;
                                }
                            }
                            if($finalFlag == 1){
                                Style::where('stl_id', $getProcess->subject_id)->update(['costing_status' => 1]);
                                $this->styleService->styleWiseOrderCostingUpdate($getProcess->subject_id);
                            }
                        }else{
                            Style::where('stl_id', $getProcess->subject_id)->update(['costing_status' => 3]);
                            $msg = 'All Selected Rejected Successfully';
                        }
                        $result ? $inserted++ : '';

                    }
                }

                if($inserted > 0)
                {
                    $output = ['status'=>'success','msg'=> $msg ? $msg : 'All Selected Approved Successfully'];
                }else{
                    $output = ['status'=>'error','msg'=>'Failed to change all status!'];
                }
                Cache::forget('typewise_approval_count');
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status'=>'error','msg'=> $th->getMessage()];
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
        // ->whereIn('b.b_id', auth()->user()->buyer_permissions())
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
