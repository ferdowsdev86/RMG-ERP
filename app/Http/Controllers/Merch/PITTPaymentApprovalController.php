<?php
namespace App\Http\Controllers\Merch;

use DB, Str;
use App\User;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;
use App\Models\Merch\Supplier;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Commercial\CmPiMaster;
use Illuminate\Support\Facades\Cache;
use App\Models\Merch\MrCommonApproval;
use App\Notifications\Merch\PITTPaymentApprovalNotification;

class PITTPaymentApprovalController extends Controller
{
    private $replace_key = [
        "{BOOKING_DATE}",
        "{DELIVERY_DATE}",
        "{BANK_NAME}",
        "{BANK_ADDRESS}",
        "{BANK_BRANCH}",
        "{SWIFT_CODE}",
    ];
    public function index(Request $request)
    {
        $data['buyer'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $data['supplier'] = collect(supplier_by_id())->pluck('sup_name', 'sup_id')->toArray();
        $getProcess = CmPiMaster::getTTProcess();
        $data['layer'] = $getProcess->active_process ?? [];
        return view('merch.pi.approval_list',$data);
    }

    public function process_data(Request $request)
    {
        $getBuyer = buyer_by_id();
        $getSuppler = supplier_by_id();
        $getUnit = unit_by_id();

        $benefitApproval = MrCommonApproval::where('approval_name', 'pi_tt_payment')->get()->groupBy('subject_id');
        $pi = DB::table('mr_common_approval as mca')
        ->leftJoin('cm_pi_master as pi','mca.subject_id','=','pi.id')
        ->leftJoin("approval_process_details AS pd", "mca.process_id", "=", "pd.id")
        ->select('mca.id as mca_id','pd.label_name','pi.*')
        ->where([['mca.status',0],['mca.approval_name','pi_tt_payment']])
        // ->whereIn('ms.mr_team_id', login_user_team())
        ->when($request->buyer != '',function($q) use($request){
            $q->where("pi.mr_buyer_b_id",$request->buyer);
        })
        ->when($request->supplier != '',function($q) use($request){
            $q->where("pi.mr_supplier_sup_id",$request->supplier);
        })
        ->orderBy('mca.id','desc')
        ->get();

        $pi = collect($pi)->map(function($q) use ($getBuyer,$getUnit,$benefitApproval,$getSuppler){
            $q->unit = isset($getUnit[$q->unit_id]) ? $getUnit[$q->unit_id]['hr_unit_short_name'] : '';
            $q->b_name = isset($getBuyer[$q->mr_buyer_b_id]) ? $getBuyer[$q->mr_buyer_b_id]->b_shortname : '';
            $q->supplier = isset($getSuppler[$q->mr_supplier_sup_id]) ? Str::limit($getSuppler[$q->mr_supplier_sup_id]->sup_name, 20) : '';
            $q->pi_date = date('d-M-Y',strtotime($q->pi_date));
            $q->pi_no = Str::limit($q->pi_no, 25);
            if(isset($benefitApproval[$q->id])){
                $q->process = $benefitApproval[$q->id]??[];
                $processData = collect($benefitApproval[$q->id])->where('status',0)->first();
                if($processData != null){
                    $q->process_name = collect($processData)->only('permission')->values()->first();
                    $q->approval_id = collect($processData)->only('id')->values()->first();
                    $q->process_id = collect($processData)->only('process_id')->values()->first();
                }
                return $q;
            }
            return $q;
        })->all();
        $pi = collect($pi)->map(function($q){
            if(isset($q->process) && count($q->process) > 0){
                foreach($q->process as $pp){
                    if(auth()->user()->canany([$pp->permission]) && $pp->status == 0){
                        return json_decode(json_encode((object) $q), FALSE);
                    }
                }
            }
            return null;
        });
        $pi = array_filter($pi->toArray());
        $data['pi_list'] = $pi;
        $data['total_pi_value'] = number_format(collect($pi)->where('tt_payment_type',1)->sum('total_pi_value'),2,'.',',');
        $data['input'] = $request->all();
        // dd($data['styles']);
        return view('merch.pi.approval_process_data', $data)->render();
    }

    public function changeApproveStatus(Request $request)
    {
        if($request->ajax() || (!empty($request->source) && $request->source == 'mobileapp'))
        {
            // dd($request->all());
            DB::beginTransaction();
            try {
                $msg = '';
                $getBuyer = buyer_by_id();
                $getProcess = MrCommonApproval::with('process_details')->findOrFail($request->mca_id);
                
                if (!empty($request->source) && $request->source == 'mobileapp') {
                    $processInfo = CmPiMaster::getTTProcess();
                    $request->approval_process = $processInfo->active_process ?? [];
                    $request->process_name = $getProcess->permission;
                }

                $approvalProcess = collect($request->approval_process)->keyBy('permission');
                $approvalProcessKeys = array_keys($approvalProcess->toArray());
                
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
                    $valueFlag = 0;
                    if($finalFlag == 0){
                        $nextPermission = $approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1];
                        $nextProcess = $approvalProcess[$nextPermission];
                        $getPi = CmPiMaster::findOrFail($getProcess->subject_id);
                        if((float)$getPi->total_pi_value > 5000){
                            $valueFlag = 1;
                        }

                        if($getProcess->process_details->stage == 1 && $nextProcess != null && $valueFlag == 1){
                            $getProcess->process_details->stage = 0;
                        }
                        // dd($getProcess);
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
                                $mail_notification_data['mail_subject'] = $getPi->pi_no.' TT Payment Approval Notification';;
                                $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"'.$getPi->pi_no.'"</b> is
                                pending for TT payment approval process. Please kindly click the below button to complete the approval process.';
                                $notified_users = [];
                                $users = User::permission($nextProcess['permission'])->get();
                                if(!$users->isEmpty())
                                {
                                 foreach ($users as $user) {
                                        array_push($notified_users,$user->id);
                                        $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email='.$user->email.'&&_token='.base64_encode('pi_tt_payment'));
                                        $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));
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
                        CmPiMaster::findOrFail($getProcess->subject_id)->update(['tt_approval_status' => 1]);
                    }
                }else{
                    CmPiMaster::findOrFail($getProcess->subject_id)->update(['tt_approval_status' => 2]);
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
                        $getProcess = MrCommonApproval::with('process_details')->findOrFail($data['id']);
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
                            $valueFlag = 0;
                            if($finalFlag == 0){
                                $nextPermission = $approvalProcessKeys[array_search($request->process_name,$approvalProcessKeys)+1];
                                $nextProcess = $approvalProcess[$nextPermission];
                                $getPi = CmPiMaster::findOrFail($getProcess->subject_id);
                                if((float)$getPi->total_pi_value > 5000){
                                    $valueFlag = 1;
                                }
                                if($getProcess->process_details->stage == 1 && $nextProcess != null && $valueFlag == 1){
                                    $getProcess->process_details->stage = 0;
                                }
                                if($getProcess->process_details->stage == 0)
                                {
                                    $nextPermission = $approvalProcessKeys[array_search($data['process_name'],$approvalProcessKeys)+1];

                                    $nextProcess = $approvalProcess[$nextPermission];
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
                                        $mail_notification_data['mail_subject'] = $getPi->pi_no.' TT Payment Approval Notification';;
                                        $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"'.$getPi->pi_no.'"</b> is
                                        pending for TT payment approval process. Please kindly click the below button to complete the approval process.';
                                        $notified_users = [];
                                        $users = User::permission($nextProcess['permission'])->get();
                                        if(!$users->isEmpty())
                                        {
                                            foreach ($users as $user) {
                                                array_push($notified_users,$user->id);
                                                $mail_notification_data['btn_link'] = url('verify-pi-tt-payment-approval-url?email='.$user->email.'&&_token='.base64_encode('pi_tt_payment'));
                                                $user->notify((new PITTPaymentApprovalNotification($mail_notification_data))->delay(now()->addSeconds(2)));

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
                                CmPiMaster::findOrFail($getProcess->subject_id)->update(['tt_approval_status' => 1]);
                            }
                        }else{
                            CmPiMaster::findOrFail($getProcess->subject_id)->update(['tt_approval_status' => 2]);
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
            if(($request->email == auth()->user()->email) && (base64_decode($request->_token) == 'pi_tt_payment'))
            {
                return redirect('merch/proforma-invoice/tt-payment-approval-list');
            }else{
                return redirect('merchandising');
            }
        }else{
            $user = User::where('email',$request->email)->first();
            if($user)
            {
                if (Auth::loginUsingId($user->id)) {
                    return redirect('merch/proforma-invoice/tt-payment-approval-list');
                }else{
                    return redirect('merchandising');
                }
            }else{
                return redirect('merchandising');
            }
        }
    }

    public function pIReport(Request $request, $pi_id)
    {
        $data = $this->pIReportData($pi_id);

        $view_type = $request["view_type"];

        $pi_details_info = $data["pi_details_info"];



        $pIMaster = $data["piMaster"];
        $pi_no = $pIMaster->first()->pi_no;
        $piDetails = $data["piDetails"];
        $buyer_id = $pIMaster->first()->mr_buyer_b_id;
        // $greige_order_qty = collect($piDetails)
        //     ->unique("order_code")
        //     ->sum("greige_order_qty");

        $greige_order_qty = collect($piDetails)
            ->unique("order_code")
            ->sum("garments_qty");

        $reportType = $data["reportType"];
        // dd($reportType);
        $getTex = thread_tex_by_id();
        $getShade = thread_shade_by_id();
        $color = material_color_by_id();
        $size = size_by_id();
        $brandList = brand_by_id();
        $getSeason = season_by_id();
        $tape_color = tape_color_by_id();
        $article = article_by_id();
        $uom = uom_by_id();
        $carton_type = carton_by_id();
        $getCountry = country_by_id();
        $depends_on = $data["depends_on"];
        $thread_brand = DB::table("mr_thread_brand")
            ->get()
            ->keyBy("id");
        // dd($thread_brand);
        $total_pi_qty_master = $pIMaster->first()->total_pi_qty;

        $mr_pi_ids = collect($piDetails)
            ->pluck("id")
            ->unique();
        $items = collect($piDetails)
            ->pluck("item_name", "mr_cat_item_id")
            ->unique();
        if (sizeof($items) > 1) {
            $item_name = implode(", ", $items->all());
        } else {
            $item_name = $items->first();
        }
        $pi_items_id = $items->keys();

        $order_codes = collect($piDetails)
            ->pluck("order_code", "order_id")
            ->unique();

        $pi_ref_no = implode(", ", $order_codes->all());

        $order_ids = $order_codes->keys();


        $booking_id = collect($piDetails)
            ->pluck("booking_id")
            ->first();

        $mr_booking_info = DB::table("mr_booking")
            ->where("id", $booking_id)
            ->select(
                "mr_booking_id",
                "mr_order_bom_costing_booking_id",
                "booking_type"
            )
            ->first();

        // $booking_no = $mr_booking_info->mr_booking_id;

        $booking_no = isset($mr_booking_info->mr_booking_id)
            ? $mr_booking_info->mr_booking_id
            : '';


        $booking_master_info = DB::table("mr_booking_masters")
            ->where("mr_booking_id", $booking_no)
            ->get();

        $booking_master_zipper_uom = isset(
            $booking_master_info->first()->zipper_uom
        )
            ? $booking_master_info->first()->zipper_uom
            : 0;
        $zipper_uom = "";

        if ($booking_master_zipper_uom != 0) {
            $zipper_uom = $uom[$booking_master_zipper_uom]->measurement_name;
        }
        $pi_uom_id = collect($piDetails)
            ->pluck("pi_uom")
            ->first();

        // $booking_info_all = DB::table('mr_booking')->where('mr_booking_id',$booking_no)->select('*')->get();
        // dd($booking_info_all);

        $po_info = DB::table("mr_purchase_order")
            ->whereIn("mr_order_entry_order_id", $order_ids)
            ->select("po_no")
            ->get()
            ->unique()
            ->values();

        // $po_info = new stdClass();
        $po_no = implode(",", array_column($po_info->all(), "po_no"));

        $order_style = collect($piDetails)
            ->pluck("stl_id")
            ->unique();
        $style_info = DB::table("mr_style")
            ->whereIn("stl_id", $order_style)
            ->select("stl_no", "mr_season_se_id", "stl_year")
            ->get();

        $stl_no = implode(",", array_column($style_info->all(), "stl_no"));

        if (sizeof($style_info) > 1) {
            $season_info = [];
            for ($i = 0; $i < sizeof($style_info); $i++) {
                $season_info[] = isset($style_info[$i]->mr_season_se_id) ?
                    $getSeason[$style_info[$i]->mr_season_se_id]->se_name .
                    "-" .
                    $style_info[$i]->stl_year : null;
            }
            $season = array_unique($season_info);
            $season = implode(",", $season);
        } else {
            $season = isset($style_info->first()->mr_season_se_id) && $style_info->first()->mr_season_se_id != '0' ?
                $getSeason[$style_info->first()->mr_season_se_id]->se_name .
                "-" .
                $style_info->first()->stl_year : null;
        }

        // if($reportType == 'Fabric'){

        //     $pi_date = date('d-M-y',strtotime($pIMaster->first()->created_at));
        //     if($booking_category == 'Assort'){
        //         $greige_date =  !empty($pIMaster->first()->ref_date) ? $pIMaster->first()->ref_date : '';
        //     }else{
        //         $greige_date = $booking_date;
        //         $assort_date =  !empty($pIMaster->first()->ref_date) ? $pIMaster->first()->ref_date : '';
        //     }

        // }

        // dd($booking_date,$greige_date);
        // dd($booking_ref);

        if ($reportType == "Thread") {
            $getDetails = [];
            foreach ($pi_details_info->toArray() as $key => $single_pi_details_info) {
                $query = DB::table("cm_pi_size_details as mbd")
                    ->where("cm_pi_details_id", $single_pi_details_info->id)
                    ->select(
                        "mbd.clr_id",
                        "mbd.size_id",
                        "mbd.shade_id",
                        "mbd.pi_qty",
                        "mbd.garment_qty",
                        "mbd.pi_unit_consumption",
                        "mbd.pi_price",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.tex_id",
                        "mbd.remarks",
                        "mbd.pi_value"
                    );
                $query
                    ->leftJoin(
                        "mr_purchase_order as mpo",
                        "mbd.po_id",
                        "=",
                        "mpo.po_id"
                    )
                    ->addSelect(
                        "mpo.remarks as pc_nine",
                        "mpo.clr_id as pcnine_color_id",
                        "mpo.po_qty as po_garment_qty"
                    );
                $query = $query->get();


                $getDetails[$single_pi_details_info->id] = $query
                    ->groupBy("clr_id")
                    ->map(function ($q, $key) {
                        $colorGroup = new stdClass();
                        $colorGroup->colors = collect($q)
                            ->groupBy("shade_id")
                            ->map(function ($i) {
                                $shadeGroup = new stdClass();
                                $shadeGroup->shades = collect($i);
                                $shadeGroup->shadeRowSpan = collect($i)->count();
                                return $shadeGroup;
                            })
                            ->values()
                            ->all();
                        $colorGroup->colorRowSpan = collect($q)->count();
                        return $colorGroup;
                    })
                    ->values();
            }
        } elseif ($reportType == "Others" || $reportType == "Fabric") {
            $getDetails = $piDetails;
            // dd($getDetails);
        } else {
            if ($reportType == "Zipper" || $reportType == "Hidden Zipper") {
                $getDetails = [];
                foreach ($pi_details_info->toArray() as $key => $single_pi_details_info) {
                    $getItems = DB::table("cm_pi_zipper_details as mbd")
                        ->select("mbd.*", "mpo.remarks as pc_nine")
                        ->leftJoin(
                            "mr_purchase_order as mpo",
                            "mbd.po_id",
                            "=",
                            "mpo.po_id"
                        )
                        ->where("mbd.cm_pi_details_id", $single_pi_details_info->id)
                        ->orderBy("mbd.id", "asc")
                        ->get();
                    $getDetails[$single_pi_details_info->id]['items'] = collect($getItems)
                        ->groupBy("clr_id")
                        ->map(function ($q) {
                            $color = (object)[];
                            $color->clr_id = collect($q)->first()->clr_id;
                            $color->pc_nine = collect($q)->first()->pc_nine;
                            $color->teeth_color = collect($q)->first()->teeth_color;
                            $color->puller_color = collect(
                                $q
                            )->first()->puller_color;
                            $color->tape = collect($q)
                                ->groupBy("tape_id")
                                ->map(function ($t) {
                                    $tape = (object)[];
                                    $tape->tape_id = collect($t)->first()->tape_id;
                                    $tape->sizes = collect($t)->map(function ($s) {
                                        $product_size = explode(
                                            ",",
                                            $s->mr_product_size_name
                                        );
                                        $sizes = [];
                                        if (count($product_size) > 0) {
                                            foreach ($product_size
                                                as $key => $value) {
                                                $size_name = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                )[0];
                                                $check_size = preg_split(
                                                    "/(\/| \?|=|X|x|-)/",
                                                    $value
                                                );
                                                $check_size_integer = end(
                                                    $check_size
                                                );
                                                $sizes[] = !(int)$check_size_integer
                                                    ? $value
                                                    : $check_size_integer;
                                            }
                                        }

                                        $s->mr_product_size_name =
                                            count($sizes) > 0
                                            ? rtrim(implode(", ", $sizes), ",")
                                            : "";

                                        return $s;
                                    });
                                    $tape->rowSpan = count($t);
                                    return $tape;
                                })
                                ->values();
                            $color->rowSpan = count($q);
                            return $color;
                        })
                        ->values();

                    $getDetails[$single_pi_details_info->id]['rowSpan'] = collect($getDetails[$single_pi_details_info->id]['items'])->sum(
                        "rowSpan"
                    );
                }
                $getDetails = collect($getDetails);
            } else {
                $query = DB::table("mr_booking_details as mbd")
                    ->where("mbd.booking_id", $pi_details_info->id)
                    ->select(
                        "mbd.crl_id",
                        "mbd.tape_id",
                        "mbd.size_id",
                        "mbd.size_length",
                        "mbd.shade_id",
                        "mbd.tex_id",
                        "mbd.qty",
                        "mbd.garment_qty",
                        "mbd.unit_consumption",
                        "mbd.price",
                        "mbd.description",
                        "mbd.brand",
                        "mbd.po_id",
                        "mbd.teeth_color",
                        "mbd.puller_color"
                    );
                //                if ($booking_category == "Assort") {
                //                    $query
                //                        ->leftJoin(
                //                            "mr_purchase_order as mpo",
                //                            "mbd.po_id",
                //                            "=",
                //                            "mpo.po_id"
                //                        )
                //                        ->addSelect(
                //                            "mpo.remarks as pc_nine",
                //                            "mpo.clr_id as pcnine_color_id",
                //                            "mpo.po_qty as po_garment_qty"
                //                        );
                //                }
                $getDetails = $query->get();
            }
            if (
                $request->export != "mesaurementPdf" &&
                $request->export != "mesaurementExcel" &&
                $request->export != "pdf" &&
                $reportType != "Zipper" &&
                $reportType != "Hidden Zipper"
            ) {
                $getDetails = collect($getDetails)->chunk(10);
            }
        }
        $styleWash = $data["styleWash"];
        $poNo = $data["poNo"];
        $garment_exfactory_date = $data["garment_exfactory_date"];
        $supplierTerms = $data["supplierTerms"];
        $userName = $data["userName"];
        // $totalBooking = $data['totalBooking'];
        // $totalPrice = $data['totalPrice'];
        $uniqueBooking = $data["uniqueBooking"];
        $orderQty = $data["orderQty"];
        $export = $request->export;

        // dd($reportType,$getDetails,$piDetails);
        $itemArtWise = collect($piDetails)->map(function($q){
            $art_id = $q->art_id == ''?'0':$q->art_id;
            if(isset($q->clr_id)){
                $clr_id = $q->clr_id == ''?'0':$q->clr_id;
            }elseif(isset($q->material_clr_id)){
                $clr_id = $q->material_clr_id == ''?'0':$q->material_clr_id;
            }else{
                $clr_id = '0';
            }
            $q->item_art = $q->mr_cat_item_id.'-'.$art_id.'-'.$clr_id;
            return $q;
        });

        $itemArtWise = collect($piDetails)->groupBy('item_art', true)
            ->map(function($p){
                $r = (object)[];
                $r = clone array_values($p->toArray())[0];
                if(isset($r->price) && $r->price != ''){
                    $r->price = collect($p)->avg('price')??0;
                }else{
                    $r->price = collect($p)->avg('greige_unit_price')??0;
                }
                $r->price = number_format((float)$r->price, 3, '.', '');
                if(isset($r->qty) && $r->qty != ''){
                    $r->qty = collect($p)->sum('qty')??0;
                }else{
                    $r->qty = collect($p)->sum('pi_qty')??0;
                }
                if(isset($r->pi_value) && $r->pi_value != ''){
                    $r->pi_value = collect($p)->sum('pi_value')??0;
                }else{
                    $r->pi_value = collect($p)->sum('greige_pi_value')??0;
                }
                $r->pi_value = number_format((float)$r->pi_value, 2, '.', '');
                return $r;
            });
        $block_pi_info = null;
        if (isset($pIMaster->first()->block_pi_id)) {
            $block_pi_info = DB::table('cm_pi_master')->where('id', $pIMaster->first()->block_pi_id)->first() ?? null;
        }

        $block_child_pi = null;
        if (isset($pIMaster->first()->block_status) && $pIMaster->first()->block_status == 1) {
            $block_child_pi = DB::table('cm_pi_master')->where('block_pi_id', $pIMaster->first()->id)->get() ?? null;
        }
        $pIMasterInformation = view(
            "merch.pi.get_other_pi_master_information",
            compact(
                "pIMaster",
                "styleWash",
                "userName",
                "item_name",
                "buyer_id",
                "pi_id",
                "poNo",
                "pi_ref_no",
                "garment_exfactory_date",
                "season",
                "stl_no",
                "booking_no",
                "greige_order_qty",
                'block_pi_info'
            )
        )->render();
        switch ($reportType) {
            case "Fabric":
                $reportDetails = view(
                    "merch.pi.get_fabric_pi_report",
                    compact(
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "greige_order_qty",
                        "pi_uom_id",
                        "uom",
                        "pIMaster"
                    )
                )->render();
                break;
            case "Zipper":
                $reportDetails = view(
                    "merch.pi.get_pi_zipper_report",
                    compact(
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "tape_color",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "export",
                        "greige_order_qty",
                        "zipper_uom",
                        "pIMaster"
                    )
                )->render();
                break;
            case "Thread":
                $reportDetails = view(
                    "merch.pi.get_pi_thread_report",
                    compact(
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "getTex",
                        "getShade",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "greige_order_qty",
                        "thread_brand",
                        "pIMaster"
                    )
                )->render();
                break;
            default:
                //Others
                // dd($piDetails);
                $reportDetails = view(
                    "merch.pi.get_pi_others_report",
                    compact(
                        "piDetails",
                        "uniqueBooking",
                        "orderQty",
                        "getDetails",
                        "size",
                        "brandList",
                        "getSeason",
                        "color",
                        "buyer_id",
                        "article",
                        "depends_on",
                        "greige_order_qty",
                        "pi_uom_id",
                        "uom",
                        "pIMaster",
                        'carton_type',
                        'itemArtWise'
                    )
                )->render();
        }

        if ($request->export == "pdf") {
            $pdf = PDF::loadView(
                "merch.pi.pi_report_pdf",
                compact(
                    "pIMaster",
                    "pIMasterInformation",
                    "reportDetails",
                    "styleWash",
                    "userName",
                    "reportType",
                    "pi_id",
                    "supplierTerms",
                    'carton_type'
                )
            );
            return $pdf->download("pi-report-" . $pi_no . ".pdf");
        }

        return view(
            "merch.pi.pi_approval_report",
            compact(
                "pIMaster",
                "pIMasterInformation",
                "reportDetails",
                "styleWash",
                "userName",
                "reportType",
                "pi_id",
                "view_type",
                "supplierTerms",
                'carton_type',
                'block_child_pi'
            )
        );
    }

    protected function pIReportData($pi_id)
    {
        $data = [];
        $pIMaster = DB::table("cm_pi_master as a")
            ->select([
                "a.*",
                DB::raw("DATE_FORMAT(a.last_shipment_date,'%d-%b-%y') as last_shipment_date"),
                "b.sup_id",
                "b.sup_name",
                "mscpi.scp_details",
                "c.b_name",
                "d.hr_unit_name",
                "d.hr_unit_address",
                "d.hr_unit_telephone",
                "d.hr_unit_logo",
                "f.lc_contract_no",
                "g.file_no",
            ])
            ->leftJoin("mr_supplier as b", "a.mr_supplier_sup_id", "b.sup_id")
            ->leftJoin(
                "mr_sup_contact_person_info as mscpi",
                "b.sup_id",
                "mscpi.sup_id"
            )
            ->leftJoin("mr_buyer as c", "a.mr_buyer_b_id", "c.b_id")
            ->leftJoin("hr_unit as d", "a.unit_id", "d.hr_unit_id")
            ->leftJoin("cm_sales_contract as f", "a.contract_id", "f.id")
            ->leftJoin("cm_file as g", "f.file_no_id", "g.id")
            ->where("a.id", $pi_id)
            ->get();
        // dd($pIMaster);
        // $booking_category = $bookingMaster->first()->category;
        $pi_details_info = DB::table("cm_pi_details as a")
            ->where("a.pi_id", $pi_id)
            ->get();

        // $booking_type = $pi_details_info->booking_type;
        $pi_cat_id = $pi_details_info->first()->mr_cat_item_mcat_id ?? null;
        $pi_item_id = $pi_details_info->first()->mr_cat_item_id ?? null;
        $reportType = "Others";

        switch (true) {
            case $pi_cat_id == 1:
                $reportType = "Fabric";
                break;
            case $pi_cat_id == 2 && ($pi_item_id == 26 || $pi_item_id == 586 || $pi_item_id == 189):
                //zipper
                $reportType = "Zipper";
                break;
            case $pi_cat_id == 2 && ($pi_item_id == 167 || $pi_item_id == 632):
                //Thread
                $reportType = "Thread";
                break;
            default:
                //Others
                $reportType = "Others";
        }

        $query = DB::table("cm_pi_details as a")
            ->leftJoin("mr_order_entry as b", "a.order_id", "b.order_id")
            ->leftJoin("mr_style as c", "b.mr_style_stl_id", "c.stl_id")
            ->leftJoin("mr_cat_item as f", "a.mr_cat_item_id", "f.id")
            ->where("a.pi_id", $pi_id);


        $query->select([
            "a.id",
            "a.pi_id",
            "a.pi_qty",
            "a.pi_value as greige_pi_value",
            "a.size as greige_size",
            "a.pi_unit_price as greige_unit_price",
            "a.mr_cat_item_id",
            "a.order_id",
            "a.delivery_date",
            "a.art_id",
            "a.hs_code",
            "a.booking_id",
            "a.clr_id as material_clr_id",
            "a.uom as pi_uom",
            "a.description as desc",
            "a.garments_qty",
            "b.order_code",
            "b.order_qty as greige_order_qty",
            "b.mr_season_se_id",
            "b.order_delivery_date",
            "b.product_no",
            "c.stl_id",
            "c.stl_no",
            "c.stl_year",
            "c.mr_brand_br_id",
            "f.item_name","a.garments_qty"
        ]);

        if ($reportType == "Others" || $reportType == "Fabric") {
            $query
                ->leftJoin(
                    "cm_pi_size_details as mbd",
                    "a.id",
                    "mbd.cm_pi_details_id"
                )
                ->addSelect(
                    "mbd.clr_id",
                    "mbd.size_id",
                    "mbd.shade_id",
                    "mbd.tex_id",
                    "mbd.pi_qty as qty",
                    "mbd.pi_price as price",
                    "mbd.pi_value",
                    "mbd.brand",
                    "mbd.po_id",
                    "mbd.carton_type_id"
                );
        }

        // if ($booking_category == 'Assort') {
        //     $query->leftJoin('mr_booking_details as j', 'a.id', 'j.booking_id')
        //     ->addSelect('j.crl_id','j.size_id','j.size_length','j.shade_id','j.tex_id','j.qty','j.unit_consumption','j.price','j.description','j.brand','j.po_id');
        // }

        $piDetails = $query->get();
        //    dd($piDetails);

        //  $garment_exfactory_date = $bookingDetails->first()->order_delivery_date;

        $garment_exfactory_date = $piDetails->first()->order_delivery_date ?? null;

        $styleId = $piDetails->first()->stl_id ?? null;
        $orderId = $piDetails->first()->order_id ?? null;

        $poNo = DB::table("mr_purchase_order as a")
            ->select(["a.po_no"])
            ->where("a.mr_order_entry_order_id", $orderId)
            ->get()
            ->pluck("po_no")
            ->unique()
            ->toArray();

        $poNo = implode(",", $poNo);

        $styleWash = DB::table("mr_stl_wash_type as a")
            ->select(["b.wash_name"])
            ->leftJoin("mr_wash_type as b", "b.id", "a.mr_wash_type_id")
            ->where("a.mr_style_stl_id", $styleId)
            ->get()
            ->pluck("wash_name")
            ->toArray();
        $styleWash = implode(",", $styleWash);

        $supplier_id = $pIMaster->first()->mr_supplier_sup_id;
        if (!empty($pIMaster->first()->mr_supplier_sup_id)) {
            $supplier_id = $pIMaster->first()->mr_supplier_sup_id;
        } else {
            $supplier_id = $pIMaster->first()->mr_supplier_sup_id;
        }
        $delivery_date = isset($piDetails->first()->delivery_date) ?
            date("d-M-y", strtotime($piDetails->first()->delivery_date)) : "";

        $supplier_data = Supplier::findOrFail($supplier_id);
        $supplier_bank = DB::table("supplier_bank_accounts as sb")
            ->select(
                "sb.*",
                "b.bank_name",
                "br.branch_name",
                "br.address",
                "br.swift_code"
            )
            ->join("bank as b", "sb.bank_id", "=", "b.id")
            ->join("bank_branch as br", "sb.bank_branch_id", "=", "br.id")
            ->where("sb.mr_supplier_id", $supplier_id)
            ->first();

        $bank_name = $bank_address = $bank_branch = $swift_code = "";
        $bank_name = $supplier_bank ? $supplier_bank->bank_name : "";
        $bank_address = $supplier_bank ? $supplier_bank->address : "";
        $bank_branch = $supplier_bank ? $supplier_bank->branch_name : "";
        $swift_code = $supplier_bank ? $supplier_bank->swift_code : "";
        $booking_date = $pIMaster->first()->created_at
            ? date("d-M-y", strtotime($pIMaster->first()->created_at))
            : "";
        $replace_key_value = [
            $booking_date,
            $delivery_date,
            $bank_name,
            $bank_address,
            $bank_branch,
            $swift_code,
        ];

        $supplierTerms = $supplier_data
            ? ($supplier_data->terms_conditions
                ? str_replace(
                    $this->replace_key,
                    $replace_key_value,
                    $supplier_data->terms_conditions
                )
                : "")
            : "";
        // dd($supplierTerms);

        $findUser = DB::table("users as a")
            ->select(["a.name"])
            ->where("a.id", $pIMaster->first()->created_by)
            ->get();
        $userName = $findUser->first()->name;

        $uniquePi = array_unique(
            collect($piDetails)
                ->sortBy("order_code")
                ->pluck("order_code")
                ->toArray()
        );
        // dd($piDetails);
        $orderQty = collect($piDetails)
            ->sortBy("order_code")
            ->pluck("greige_order_qty")
            ->toArray();

        $data["piMaster"] = $pIMaster;
        $data["piDetails"] = $piDetails;
        $data["reportType"] = $reportType;
        $data["styleWash"] = $styleWash;
        $data["poNo"] = $poNo;
        $data["supplierTerms"] = $supplierTerms;


        $data["userName"] = $userName;
        $data["garment_exfactory_date"] = $garment_exfactory_date;
        // $data['totalBooking'] = $totalBooking;
        // $data['totalPrice'] = $totalPrice;
        $data["depends_on"] = $pi_details_info->first()->depends_on ?? null;
        $data["pi_details_info"] = in_array($reportType, ["Zipper", "Hidden Zipper", 'Thread', 'D-CORE']) ? $pi_details_info : $pi_details_info->first();

        $data["uniqueBooking"] = $uniquePi;
        $data["orderQty"] = $orderQty;
        return $data;
    }

}
