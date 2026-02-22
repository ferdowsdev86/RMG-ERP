<?php

namespace App\Http\Controllers\Merch;

use App\User;
use DB, Validator;
use Illuminate\Http\Request;
use App\Models\PmsModels\Suppliers;
use App\Models\Merch\Supplier;
use App\Http\Controllers\Controller;
use App\Models\Commercial\CmPiMaster;
use App\Models\Merch\MrCommonApproval;
use App\Models\MconTrading\BookingChild;
use App\Services\Merch\BookingPiService;
use App\Models\MconTrading\BookingMaster;
use App\Repository\Merch\BookingPiRepository;
use App\Notifications\Merch\PITTPaymentApprovalNotification;
use Illuminate\Support\Facades\Cache;

class DirectPiController extends Controller
{
    protected $bookingPiService;
    protected $bookingPiRepository;

    public function __construct(BookingPiService $bookingPiService, BookingPiRepository $bookingPiRepository)
    {
        $this->bookingPiService = $bookingPiService;
        $this->bookingPiRepository = $bookingPiRepository;
        // ini_set('max_execution_time', 120);
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $unit = unit_by_id();
        unset($unit[4], $unit[5]);
        $data['unit'] = $unit->values();

        $data['buyer'] = collect(buyer_by_id())->values();
        $data['supplier'] = collect(supplier_by_id())->where('status', 1)->values();
        $data['uom'] = collect(uom_by_id())->values();
        $data['ship_modes'] = DB::table('mbmcomm.setup_shipping_mode')->get();
        $data['date'] = date('Y-m-d');
        $otherItems = DB::table('mr_cat_item')
            ->select('id as mr_cat_item_id', 'item_name', 'mcat_id as item_cat_id','active_status','stock_uom_id')
            // ->whereIn('mcat_id', [4,5,6])
            ->get()
            ->toArray();

        $mcon_items = DB::table('pms.products')
            ->select('id as mr_cat_item_id', 'name as item_name', 'category_id as item_cat_id')
            ->get()
            ->toArray();
        $chemicalItems = collect($otherItems)->where('item_cat_id', 5)->where('active_status',1)->toArray();
        $data['chemical_items'] = array_values($chemicalItems);
        $data['machine_items'] = collect($otherItems)->where('item_cat_id', 4)->all();
        $data['other_items'] = collect($otherItems)->all();
        $data['mcon_items'] = collect($mcon_items)->all();
        $data['req_u'] = request()->has('u') ? request()->u : '';
        if($data['req_u'] == 'mcon'){
            $data['supplier'] = Supplier::orderBy('sup_name', 'asc')->where('sup_code', 'like', 'MTL-%')->where('status', 1)
            ->select('sup_id', 'sup_name')->get();
        }
        return view('merch.direct_pi.create', compact('data'));
    }

    public function getPeindingList(){
        $qry =  BookingMaster::with(['bookingChild.product'])->where('status', 0)->get();
        return $qry;
    }

    public function bookingSearch(Request $req){
        $query =  BookingMaster::with(['bookingChild.product'])->where('booking_id', $req->terms)->first();
        if($query){

            if($query->bookingChild){
                $arr = [];
                foreach($query->bookingChild as $item){
                    $arr[] = [
                        'name' => $item->product->name,
                        'item_id' => (int) $item->product_id,
                        'category_id' => $item->product ? (int) $item->product->category_id : null,
                        'category_name' => $item->product ? $item->product->category->name : null,
                        'qty' => $item->qty,
                        'uom_id' => $item->product ? (int) $item->product->product_unit_id : null,
                    ];
                }

                return [
                    'type' => 'success',
                    'data' => $arr
                ];
            }

            return [
                'type' => 'error',
                'msg' => 'No record found'
            ];
        }

        return [
            'type' => 'error',
            'msg' => 'No record found'
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $result['type'] = 'error';
        $input = json_decode($request->fields);
        // dd($input);
        $validator = Validator::make(collect($input)->all(), [
            'pi_no' => 'required',
            'ship_mode' => 'required',
            'pi_date' => 'required',
            'pi_category' => 'required',
            'unit_id' => 'required',
            'supplier_id' => 'required'
        ]);

        if($validator->fails()){
            foreach ($validator->errors()->all() as $message){
                $result['message'][] = $message;
            }
            return response($result);
        }
        // dd($input);
        DB::beginTransaction();
        try {
            $buyerId = '';
            foreach ($input->items as $key => $item) {
                if(!is_array($item)){
                    $item = (array)$item;
                }
                if(isset($item['buyer_id']) && $item['buyer_id'] != ''){
                    $buyerId = $item['buyer_id'];
                    break;
                }
            }
            $pi_master_id = DB::table('cm_pi_master')->insertGetId([
                "pi_no" => $input->pi_no,
                "ship_mode" => $input->ship_mode,
                "pi_date" => $input->pi_date,
                "pi_category" => $input->pi_category,
                "remarks" => $input->remarks,
                "total_pi_qty" => $input->total_qty,
                "total_pi_value" => $input->total_value,
                "unit_id" => $input->unit_id,
                "mr_buyer_b_id" => $buyerId,
                "mr_supplier_sup_id" => $input->supplier_id,
                "booking_master_id" => 0,
                "pi_type" => $input->pi_type,
                "tt_foc_type" => isset($input->tt_foc_type) ? $input->tt_foc_type : 0,
                "pi_status" => "Active",
                "hs_code" => collect($input->items)->whereNotNull('hs_code')->pluck('hs_code')->first()??'',
                'created_by'=>auth()->user()->id
            ]);
            // file upload
            if ($request->hasFile("files")) {
                $filePath = $this->bookingPiService->fileProcess($request->file('files'));
                $this->bookingPiRepository->piFileSore($pi_master_id, $filePath, 'PI');
            }
            foreach ($input->items as $key => $item) {
                if(!is_array($item)){
                    $item = (array)$item;
                }
                if(($item['order_id'] != null || $input->pi_type != 1) && $item['qty'] > 0 && $item['item_id'] != null){
                    DB::table('cm_pi_details')->insertGetId([
                        'pi_id'=>$pi_master_id,
                        'hs_code'=>$item['hs_code']??'',
                        'booking_id'=>0,
                        'order_id'=>$item['order_id'],
                        'additional_item'=>$item['additional_item']??'',
                        'description'=>$item['additional_item']??'',
                        'mr_supplier_sup_id'=>$item['supplier_id'],
                        'mr_order_bom_costing_booking_id'=>$item['bom_id'],
                        'mr_cat_item_mcat_id'=>$item['item_cat_id'],
                        'mr_cat_item_id'=>$item['item_id'],
                        'depends_on'=> 0,
                        'clr_id'=>$item['clr_id'],
                        'art_id'=>$item['art_id'],
                        'size'=>$item['size'],
                        'consumption'=> number_format((float)$item['total_consumption'], 2, ".", ""),
                        'bk_consumption'=> number_format((float)$item['total_consumption'], 2, ".", ""),
                        'uom'=>$item['uom_id'],
                        'req_qty'=>$item['qty'],
                        'booking_qty'=>$item['qty'],
                        'pi_qty'=> $item['qty'],
                        'pi_unit_price'=> $item['price'],
                        'bk_unit_price'=> $item['price'],
                        'bk_value'=> $item['value'],
                        'pi_value'=> $item['value'],
                        'garments_qty'=>$item['garments_qty']
                    ]);
                }
            }

            if (!empty($input->tt_foc_type) && $input->tt_foc_type > 0 && !in_array($input->pi_type,[2,3,4,6])) {
                $this->ttApprovalProcess($pi_master_id, $input);
            }
            DB::commit();
            $result['type'] = 'success';
            $result['url'] = url()->previous();
            $result['message'][] = 'Successfully Created!';
            return $result;
        } catch (\Exception $e) {
            DB::rollback();
            $result['message'][] = $e->getMessage();
            return response($result);
        }
    }

    public function ttApprovalProcess($pi_master_id, $input)
    {
        $getProcess = CmPiMaster::getTTProcess();
        $flag = 1;
        if($getProcess != null && count($getProcess->active_process) > 0){
            $firstStage = $getProcess->active_process;
            $users = User::permission($firstStage->permission)->get();
            $userIds = array_column($users->toArray(), 'id');
            // dd($userIds);
            if(count($users) == 0 || in_array(auth()->user()->id, $userIds)){
                if(isset($getProcess->active_process[1])){
                    $firstStage = $getProcess->active_process[1];
                }else{
                    $flag = 0;
                }
            }
            // dd($firstStage);
            if($flag == 0){
                return 'no data found!';
            }
            $approval = [
                'process_id' => $firstStage->id,
                'approval_name' => 'pi_tt_payment',
                'description' => 'PI TT Payment Approval',
                'subject_type' => 'App\Models\Commercial\CmPiMaster',
                'subject_id' => $pi_master_id,
                'causer_type' => 'App\User',
                'position' => 1,
                'stage_status' => $firstStage->serial,
                'permission' => $firstStage->permission,
                'created_by' => auth()->user()->id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $mail_notification_data = $approval;
            $mail_notification_data['notifiable_type'] = 'pi_tt_payment';
            $mail_notification_data['mail_subject'] = $input->pi_no.' TT Payment Approval Notification';
            $mail_notification_data['mail_body'] = 'This is to inform you that PI No.: <b>"'.$input->pi_no.'"</b> is
            pending for TT payment approval process. Please kindly click the below button to complete the approval process.';

            $notified_users = [];

            $users = User::permission($firstStage->permission)->get();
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
            Cache::forget('typewise_approval_count');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function searchOrder(Request $request)
    {
        $data['type'] = 'success';
        $code = $request->code;
        try {
            $uom = collect(uom_by_id())->pluck('id', 'measurement_name');
            $items = collect(item_by_id());
            $poData = DB::table('mr_purchase_order');
            $poSqlData = $poData->toSql();

            $getOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', DB::raw('CONCAT_WS(" - ", order_code, po_no) AS order_po'), 'o.mr_buyer_b_id as buyer_id')
                ->leftJoin(DB::raw('(' . $poSqlData . ') AS po'), function ($join) use ($poData) {
                    $join->on('po.mr_order_entry_order_id', "o.order_id")->addBinding($poData->getBindings());
                })
                ->where(function ($q) use ($code) {
                    $q->where("o.order_code", "LIKE", "%{$code}%");
                    $q->orWhere("po.po_no", "LIKE", "%{$code}%");
                })
                ->take(10)
                ->get();

            $ordId = array_unique(array_column($getOrder->toArray(), 'order_id'));

            $bomItems = DB::table('mr_order_bom_costing_booking')
                ->select('id', 'order_id', 'mr_cat_item_id', 'uom', 'garments_qty', 'depends_on', 'precost_unit_price', 'mr_supplier_sup_id as supplier_id', 'mr_article_id as art_id', DB::raw('((consumption/100)*extra_percent)+consumption AS total_consumption'), 'clr_id', 'size', 'mr_material_category_mcat_id as item_cat_id')
                // ->leftJoin('mr_cat_item as i', 'i.id', 'mr_cat_item_id')
                ->whereIn('order_id', $ordId)
                ->get();
            $bomItems = collect($bomItems)->groupBy('order_id', true)
                ->map(function($q)use($items, $uom){
                    return collect($q)->map(function($p)use($items, $uom){
                        $p->item_name = $items[$p->mr_cat_item_id]->item_name;
                        $p->uom_id = $uom[$p->uom]??'';
                        return $p;
                    });
                });

            $getOrder = collect($getOrder)->map(function($q)use($bomItems){
                $q->bom = collect($bomItems[$q->order_id]??[])->values();
                return $q;
            });

            $data['value'] = $getOrder;
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
    public function searchStlOrder(Request $request)
    {
        $data['type'] = 'success';
        $style = $request->style_no;
        $exFactory = $request->ex_factory;
        try {
            $styleData = DB::table('mr_style');
            $styleSqlData = $styleData->toSql();

            $ordOtherData = DB::table('mr_order_bom_other_costing');
            $ordOtherSqlData = $ordOtherData->toSql();

            $getOrder = DB::table('mr_order_entry as o')
                ->select('o.order_id', 'o.mr_buyer_b_id as buyer_id', 'ord.agent_fob as fob', 'o.order_code', 'o.order_qty', 'o.order_delivery_date')
                ->join(DB::raw('(' . $styleSqlData . ') AS stl'), function ($join) use ($styleData) {
                    $join->on('stl.stl_id', "o.mr_style_stl_id")->addBinding($styleData->getBindings());
                })
                ->leftJoin(DB::raw('(' . $ordOtherSqlData . ') AS ord'), function ($join) use ($ordOtherData) {
                    $join->on('ord.mr_order_entry_order_id', "o.order_id")->addBinding($ordOtherData->getBindings());
                })
                ->where(function ($q) use ($style, $exFactory) {
                    $q->where("stl.stl_no", "LIKE", "%{$style}%");
                    $q->orWhere("stl.stl_product_name", "LIKE", "%{$style}%");
                })
                ->when($exFactory != null, function ($q) use($exFactory){
                   $q->where("o.order_delivery_date", $exFactory);
                })
                ->get();

            $data['value'] = $getOrder;
            return $data;
        } catch (\Exception $e) {
            $data['type'] = 'error';
            $data['message'] = $e->getMessage();
            return $data;
        }
    }
}
