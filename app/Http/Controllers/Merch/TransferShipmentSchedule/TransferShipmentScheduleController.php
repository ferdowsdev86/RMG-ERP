<?php

namespace App\Http\Controllers\Merch\TransferShipmentSchedule;

use App\User;
use DateTime,Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Notifications\Merch\NotifyWithEmail;
use App\Http\Requests\Merch\ExportShipmentScheduleRequest;
use App\Exports\Merch\MerchShipmentScheduleExcel;
use App\Http\Resources\Merchandise\ShipmentScheduleResource;

class TransferShipmentScheduleController extends Controller
{   
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }
    public function index()
    {   
        return view('merch.transfer-shipment-schedule.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data['unitList']       = collect(unit_authorization_by_id())->whereNotIn('hr_unit_id', [4,5,9])->pluck('hr_unit_short_name', 'hr_unit_id');
            $data['buyers']         = collect(buyer_by_id())->map(function ($buyer) {
                                        return collect($buyer)->only(['b_id', 'b_name']);
                                    })->values();
            // $data['brands']         = DB::table('mr_brand')->select('br_id', 'br_name')->get();
            // //$data['styles']         = DB::table('mr_style')->select('stl_id', 'stl_no')->get();

            // $data['styles']  = DB::table('mr_style as s')
            // ->select([
            //     "s.stl_id",
            //     "s.stl_no",
            //     DB::raw('CONCAT(s.stl_no,"-",se.se_name,"-",s.stl_year) AS full_name'),
            // ])
            // ->join('mr_season as se', 'mr_season_se_id', '=', 'se.se_id')
            // ->orderBy('s.stl_id', 'desc')
            // ->get();

            // $data['orders']         = DB::table('mr_order_entry')
            //                             ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
            //                             ->select('order_id','order_code')
            //                             ->get();
            // $data['po_list'] = DB::table('mr_purchase_order')->select('po_id','po_no')->whereNotNull('po_no')->whereNotNull('po_qty')->get();
           
            $data['brands']= [];
            $data['styles']  =[];
            $data['orders']  =[];
            $data['po_list'] =[];
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function report_data(Request $request)
    {
        $data['type'] = 'error';
        try {
            
            if($request->date_type == 'week')
            {
                $year = (int) explode('-W',$request->week)[0];
                $week = (int) explode('-W',$request->week)[1];
                
                $week_dates = $this->getStartAndEndDate($week,$year);
                $from_date = $week_dates['week_start'];
                $to_date = $week_dates['week_end'];
            }else{
                $from_date = $request->from_date;
                $to_date = $request->to_date;
            }
            $buyer_team = login_user_team();
            $teamId = [];
            if(count($buyer_team) > 0){
                $teamId = collect(user_team_permission())->whereIn('mr_team_id', $buyer_team)->pluck('user_id')??[];
            }
            
            $unit =  $request->unit;
            $buyer = $request->buyer;
            $brand = $request->brand;
            $style = $request->style;
            $order = $request->order;
            $po_id = $request->po_no;
            $creater = $request->created_id;
            $poQuery = DB::table('mr_purchase_order as a')
                ->select('a.po_id',
                    'e.hr_unit_short_name as unit',
                    'pu.hr_unit_short_name as prod_unit',
                    'e.hr_unit_id',
                    'b.order_code as order_no',
                    'd.b_shortname as buyer','b.mr_buyer_b_id as b_id',
                    'c.stl_no as style',
                    'a.po_no',
                    'cnt.cnt_name as country',
                    'a.po_qty',
                    'a.request_status',
                    'a.sent_commercial',
                    'mc.clr_name as color_name',
                    'f.br_name as brand',
                    'a.po_qty as color_qty',
                    // 'a.po_ex_fty as final_inspection_date',
                    DB::raw('CASE WHEN b.mr_buyer_b_id = "44" THEN DATE_SUB(a.po_ex_fty, INTERVAL 1 DAY) ELSE a.po_ex_fty END as final_inspection_date'),
                    DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                    // 'b.order_delivery_date as final_inspection_date',
                    // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
                    'a.carton_qty','a.carton_size',
                    'a.po_ex_fty',
                    'g.cm',
                    'g.buyer_fob as fob',
                    'c.stl_smv as smv',
                    'c.stl_id',
                    'c.unit_wise_stl_smv',
                    'wsh.unit_price as wash',
                    'a.carton_qty',
                    'a.carton_size',
                    'a.season_code as season_code',
                    'a.vendor_code as vendor_code',
                    'a.ship_mode as ship_mode',
                    'a.inco_term as inco_term',
                    'a.rfid_requirement',
                    'a.hanger_status',
                    'a.comments',
                    'a.carton_status',
                    'a.priority_flag',
                    'a.re_cycle_flag',
                    'a.created_by',
                    'a.buyer_contract',
                    'a.ship_priority_flag',
                    'b.order_id',
                    DB::raw('DATE_SUB(a.po_ex_fty, INTERVAL 7 DAY) as ex_fty_date'),
                    DB::raw('(CASE 
                    WHEN a.selling_fob < "0" THEN a.country_fob 
                    ELSE a.selling_fob 
                    END) as unit_price_po'),
                    DB::raw('(CASE 
                    WHEN b.order_month = "1" THEN "January"
    				WHEN b.order_month = "2" THEN "February"
    				WHEN b.order_month = "3" THEN "March"
    				WHEN b.order_month = "4" THEN "April"
    				WHEN b.order_month = "5" THEN "May"
    				WHEN b.order_month = "6" THEN "June"
    			    WHEN b.order_month = "7" THEN "July"
    			    WHEN b.order_month = "8" THEN "August"
    			    WHEN b.order_month = "9" THEN "September"
    				WHEN b.order_month = "10" THEN "October"
    				WHEN b.order_month = "11" THEN "November"
    				WHEN b.order_month = "12" THEN "December"
                    ELSE "" 
                    END) as order_month'),
                    'b.order_year',
                    DB::raw('(CASE 
                    WHEN d.b_id = "68" THEN a.others 
                    ELSE "" 
                    END) as dc_code_plant'),
                    DB::raw('false as checked'))
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
                ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
                ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
                ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
                ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
                ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
                ->leftJoin('hr_unit as pu', 'b.prod_unit', '=', 'pu.hr_unit_id')
                ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                    $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                        ->where('wsh.mr_operation_opr_id', 9)
                        ->where('wsh.opr_type', 2);
                })
                // ->whereNotIn('b.order_code',$oracleOrders)
                ->whereNotNull('a.po_no')
                ->whereNotNull('a.po_qty')
                ->where('a.sent_commercial', $request->report_type)
                ->when(count($unit) > 0, function($q) use ($unit){
                    $q->whereIn('b.unit_id',$unit);
                })
                ->when(count($buyer) > 0, function($q) use ($buyer){
                    $q->whereIn('b.mr_buyer_b_id',$buyer);
                })
                ->when(count($brand) > 0, function($q) use ($brand){
                    $q->whereIn('b.mr_brand_br_id',$brand);
                })
                ->when(count($style) > 0, function($q) use ($style){
                    $q->whereIn('b.mr_style_stl_id',$style);
                })
                ->when(count($order) > 0, function($q) use ($order){
                    $q->whereIn('a.mr_order_entry_order_id',$order);
                })
                ->when(count($po_id) > 0, function($q) use ($po_id){
                    $q->whereIn('a.po_id',$po_id);
                })
                ->when(count($creater) > 0, function($q) use ($creater){
                    $q->whereIn('a.created_by',$creater);
                   })
                ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                    $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
                })
                ->whereIn('b.order_type', [1,2,3,5,6,7,9]);
            if(count($teamId) > 0){
                $poQuery->whereIn('a.created_by', $teamId);
            }
            $po_data = $poQuery->orderByDesc('b.mr_style_stl_id')->get();


            $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
               ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
               ->orderBy('a.amend_no', 'desc')
               ->get();
            $sales_contact_amend = collect($sales_contact_amend)
               ->groupBy('cm_sales_contract_id', true)
               ->map(function($q){
                   return $q->pluck('id')->first();
               });
       
            $file_info = DB::table('cm_file')->get()->pluck('file_no','id');
       
             $sales_contact_info = DB::table('cm_sales_contract_order as a')
               ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
               ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
               ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
               ->get();
            $sales_contact_info = collect($sales_contact_info)
               ->groupBy('mr_order_entry_order_id', true)
               ->map(function($q) use($file_info){
                   $p = $q->first();
                   $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
                   return $p;
               });	

            $users = DB::table('users')->pluck('name', 'id');

            $getBom = DB::table('mr_order_bom_costing_booking as mro')
                ->select('mro.order_id', 'ar.art_name','mrs.sup_name','mrc.cnt_name')
                ->leftJoin('mr_cat_item as i', 'mro.mr_cat_item_id', '=', 'i.id')
                ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
                ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
                ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
                ->where('i.ref_item', 'fabric')
                ->orderBy('mro.order_id', 'asc')
                ->distinct('mro.order_id')
                ->get();
            $getBom = collect($getBom)->groupBy('order_id', true)->map(function($q){
                return $q->first();
            });
            $po_data = collect($po_data)->map(function ($q, $key)use($sales_contact_info, $getBom, $users) {

                // $order_bom_costing_booking = DB::table('mr_order_bom_costing_booking as mro')
                // ->select('ar.art_name','mrs.sup_name','mrc.cnt_name')
                // ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
                // ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
                // ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
                // ->where('order_id',$q->order_id)
                // ->where('mr_material_category_mcat_id',1)
                // ->orderBy('order_id', 'asc')
                // ->first();
                $order_bom_costing_booking = $getBom[$q->order_id]??[];

                $q->article = $order_bom_costing_booking->art_name??'';
                $q->sup_name = $order_bom_costing_booking->sup_name??'';
                $q->cnt_name = $order_bom_costing_booking->cnt_name??'';
                $q->comments = $q->comments != null?$q->comments:'Price OK';
                $q->carton_status = isset($q->carton_status) && $q->carton_status != null?$q->carton_status:1;
                $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
                $q->file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
                $q->created_by = $users[$q->created_by]??'';
                return $q;
            });
            
            $data['value'] = $po_data;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function populate_date(Request $request)
    {
        $orderIds = $request->input("order");
        $poNo = $request->input("po_no");
        
        $ftyDates = DB::table("mr_purchase_order")
            ->select(DB::raw('MIN(po_ex_fty) as minDate, MAX(po_ex_fty) as maxDate'))
            ->whereIn("mr_order_entry_order_id", $orderIds)
            ->orWhereIn("po_id", $poNo)
            ->first();

        if ($ftyDates->minDate && $ftyDates->maxDate) {
            return response()->json(["minDate" => $ftyDates->minDate, "maxDate" => $ftyDates->maxDate]);
        } else {
            return response()->json([]);
        }
    }

    
    public function update_status(Request $request)
    {
        $rules = [];
        $messages = [];

        if ($request->has('po_data')) {

            foreach ($request->po_data as $key => $value) {
                if(!empty($value['checked']) && in_array($value['checked'], [1, '1', true, 'true'], true)) {
                    $rules["po_data.$key.carton_qty"] = ['required','numeric','gt:0'];
                    $rules["po_data.$key.carton_size"] = ['required'];
                    $rules["po_data.$key.comments"] = ['required'];
                    $rules["po_data.$key.lc_contract_no"] = ['required'];

                    $messages["po_data.$key.carton_qty.required"] = 'Carton Qty of Order: '.$value['order_no'].' is Required';
                    $messages["po_data.$key.carton_qty.numeric"] = 'Must numeric value';
                    $messages["po_data.$key.carton_qty.gt"] = 'Must greater than 0';

                    $messages["po_data.$key.carton_size.required"] = 'Carton Size of Order: '.$value['order_no'].' is Required';

                    $messages["po_data.$key.comments.required"] = 'Comments of Order: '.$value['order_no'].' is Required';

                    $messages["po_data.$key.lc_contract_no.required"] = 'Sale Contact No of Order: '.$value['order_no'].' is Required';
                }
            }
        }
        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        // dd($request->all());
        $data['status'] = false;
        DB::beginTransaction();
        try {
            $collection = collect($request->po_data)->where('checked','1');
            $input = $request->search_data;
            if($input['date_type'] == 'week')
            {
                $year = (int) explode('-W',$input['week'])[0];
                $week = (int) explode('-W',$input['week'])[1];
                
                $week_dates = $this->getStartAndEndDate($week,$year);
                $from_date = $week_dates['week_start'];
                $to_date = $week_dates['week_end'];
            }else{
                $from_date = $input['from_date'];
                $to_date = $input['to_date'];
            }
            
            if($collection->count() > 0)
            {
                if($request->search_data['report_type'] == 2){
                    foreach ($collection as $value) {
                        PurchaseOrder::findOrFail($value['po_id'])->update([
                            'sent_commercial' => 1,
                            'po_status' => 0,
                            'request_status' => 0,
                            'carton_qty' => $value['carton_qty'],
                            'carton_size' => $value['carton_size'],
                            'carton_status' => $value['carton_status']??1,
                            'comments' => $value['comments'],
                            'priority_flag' => $value['priority_flag'],
                            'sent_date' => date('Y-m-d'),
                            'sent_by' => auth()->user()->id
                        ]);
                    }
                }else if($request->search_data['report_type'] == 1){
                    foreach ($collection as $value) {
                        PurchaseOrder::findOrFail($value['po_id'])->update([
                            'request_status' => 1,
                            'comments' => $request->search_data['reason'],
                            'sent_date' => date('Y-m-d'),
                            'sent_by'   => auth()->user()->id
                        ]);
                    }
                }
                
                DB::commit();
                $buyer_name = '';
                if(isset($input['buyer']) && count($input['buyer']) > 0)
                {
                    $buyers = DB::table('mr_buyer')->whereIn('b_id',$input['buyer'])->get();
                    if(!$buyers->isEmpty())
                    {
                        $buyer_name = rtrim(implode(', ',collect($buyers)->pluck('b_name')->all()),',');
                    }
                }
                // dd($buyer_name);
                if($request->search_data['report_type'] == 1){
                    $data['subject'] = $buyer_name.' Request to return Export Shipment Schedule Date From '.$from_date.' To '. $to_date;
                    $data['body'] = 'This is to inform you that buyer <b>'.$buyer_name.'</b> is requesting to return export shipment schedule PO, from '.$from_date.' to '. $to_date.' sent by '.auth()->user()->name.'.';
                    
                }else{
                    if($buyer_name)
                    {
                        $data['subject'] = $buyer_name.' Export Shipment Schedule Date From '.$from_date.' To '. $to_date;
                        $data['body'] = 'This is to inform you that buyer <b>'.$buyer_name.'</b> new export shipment schedule date from '.$from_date.' to '. $to_date.' sent by '.auth()->user()->name.'.';
                        
                    }else{
                        $data['subject'] = 'Export Shipment Schedule Date From '.$from_date.' To '. $to_date;
                        $data['body'] = 'This is to inform you that new export shipment schedule list date from '.$from_date.' to '. $to_date.' sent by '.auth()->user()->name.'.';
                    }
                }
                

                $data['btn_link'] = url('commercial/export/shipment_schedule');
                
                $users = User::permission('Export Shipment Schedule Notification')->get();
                if(!$users->isEmpty())
                {
                    foreach ($users as $user) {
                        $user->notify((new NotifyWithEmail($data))->delay(now()->addSeconds(2)));
                    }
                }
                $data['status'] = true;
                $data['message'] = 'Selected Data Has Been Sent To Commercial Successfully';
                // DB::commit();
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    protected function getStartAndEndDate($week, $year) {
        $dto = new DateTime();
        $dto->setISODate($year, $week);
        $ret['week_start'] = $dto->format('Y-m-d');
        $dto->modify('+6 days');
        $ret['week_end'] = $dto->format('Y-m-d');
        return $ret;
    }
    public function shipment_schedule_excel(Request $request)
    {
       $data['type'] = 'error';
       try {
           
            if($request->date_type == 'week')
            {
                $year = (int) explode('-W',$request->week)[0];
                $week = (int) explode('-W',$request->week)[1];
                
                $week_dates = $this->getStartAndEndDate($week,$year);
                $from_date = $week_dates['week_start'];
                $to_date = $week_dates['week_end'];
            }else{
                $from_date = $request->from_date;
                $to_date = $request->to_date;
            }

            $unit = $request->has('unit') && !empty($request->unit) ? $request->unit : [];
            $buyer = $request->has('buyer') && !empty($request->buyer) ? $request->buyer : [];
            $brand = $request->has('brand') && !empty($request->brand) ? $request->brand : [];
            $style = $request->has('style') && !empty($request->style) ? $request->style : [];
            $order = $request->has('order') && !empty($request->order) ? $request->order : [];
            $po_id = $request->has('po_id') && !empty($request->po_id) ? $request->po_id : [];
            $creater = $request->has('created_id') && !empty($request->created_id) ? $request->created_id : [];
           
            if(count($po_id) == 0){
                $po_id = $request->has('po_no') && !empty($request->po_no) ? $request->po_no : [];
            }
            $sent_commercial = $request->has('sent_commercial') && !empty($request->sent_commercial) ? (int) $request->sent_commercial : '';

       
           
           $po_data = DB::table('mr_purchase_order as a')
           ->select('a.po_id',
               'e.hr_unit_short_name as unit',
               'pu.hr_unit_short_name as prod_unit',
               'e.hr_unit_id',
               'b.order_code as order_no',
               'd.b_name as buyer','b.mr_buyer_b_id as b_id',
               'c.stl_no as style',
               'a.po_no',
               'cnt.cnt_name as country',
               'a.po_qty',
               'a.country_address',
               'mc.clr_name as color_name',
               'f.br_name as brand',
               'a.po_qty as color_qty',
               'a.po_ex_fty as final_inspection_date',
               DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
               // 'b.order_delivery_date as final_inspection_date',
               // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
               'a.carton_qty','a.carton_size',
               'a.po_ex_fty',
               'g.cm',
               'g.buyer_fob as fob',
               'c.stl_smv as smv',
               'c.stl_id',
               'c.unit_wise_stl_smv',
               'wsh.unit_price as wash',
               'a.carton_status',
               'a.carton_qty',
               'a.carton_size',
               'a.season_code as season_code',
               'a.vendor_code as vendor_code',
               'a.ship_mode as ship_mode',
               'a.inco_term as inco_term',
               'a.rfid_requirement',
               'a.hanger_status',
               'b.order_id',
               'a.comments',
               'a.request_status',
               'a.sent_date',
               'a.po_type',
               'a.priority_flag',
               'a.ship_priority_flag',
               'a.seller',
               'a.re_cycle_flag',
               'a.buyer_contract',
               DB::raw('DATE_SUB(a.po_ex_fty, INTERVAL 7 DAY) as ex_fty_date'),
               DB::raw('(CASE 
               WHEN a.selling_fob < "0" THEN a.country_fob 
               ELSE a.selling_fob 
               END) as unit_price_po'),
               DB::raw('(CASE 
               WHEN b.order_month = "1" THEN "January"
               WHEN b.order_month = "2" THEN "February"
               WHEN b.order_month = "3" THEN "March"
               WHEN b.order_month = "4" THEN "April"
               WHEN b.order_month = "5" THEN "May"
               WHEN b.order_month = "6" THEN "June"
               WHEN b.order_month = "7" THEN "July"
               WHEN b.order_month = "8" THEN "August"
               WHEN b.order_month = "9" THEN "September"
               WHEN b.order_month = "10" THEN "October"
               WHEN b.order_month = "11" THEN "November"
               WHEN b.order_month = "12" THEN "December"
               ELSE "" 
               END) as order_month'),
               'b.order_year','b.lsa_status',
               DB::raw('(CASE 
               WHEN d.b_id = "68" THEN a.others 
               ELSE "" 
               END) as dc_code_plant'),
               DB::raw('false as checked'),
               'u.name as sender_name',
               'c.techpack',
               'c.stl_garment_description')
           ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
           ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
           ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
           ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
           ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
           ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
           ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
           ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
           ->leftJoin('hr_unit as pu', 'b.prod_unit', '=', 'pu.hr_unit_id')
           ->leftJoin('users as u', 'a.sent_by', 'u.id')
           ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
               $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                   ->where('wsh.mr_operation_opr_id', 9)
                   ->where('wsh.opr_type', 2);
           })
           // ->whereNotIn('b.order_code',$oracleOrders)
           ->whereNotNull('a.po_no')
           ->whereNotNull('a.po_qty')
           ->where('a.sent_commercial',$sent_commercial)
           ->when(count($unit) > 0, function($q) use ($unit){
               $q->whereIn('b.unit_id',$unit);
           })
         
           ->when(count($buyer) > 0, function($q) use ($buyer){
               $q->whereIn('b.mr_buyer_b_id',$buyer);
           })
           ->when(count($brand) > 0, function($q) use ($brand){
               $q->whereIn('b.mr_brand_br_id',$brand);
           })
           ->when(count($style) > 0, function($q) use ($style){
               $q->whereIn('b.mr_style_stl_id',$style);
           })
           ->when(count($order) > 0, function($q) use ($order){
               $q->whereIn('a.mr_order_entry_order_id',$order);
           })
           ->when(count($po_id) > 0, function($q) use ($po_id){
               $q->whereIn('a.po_id',$po_id);
           })
           ->when(count($creater) > 0, function($q) use ($creater){
            $q->whereIn('a.created_by',$creater);
           })
           ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
               $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
           })
           ->orderByDesc('a.po_ex_fty')
           ->get();

          $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
          ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
          ->orderBy('a.amend_no', 'desc')
          ->get();
          $sales_contact_amend = collect($sales_contact_amend)
          ->groupBy('cm_sales_contract_id', true)
          ->map(function($q){
              return $q->pluck('id')->first();
          });
  
          $file_info = DB::table('cm_file')->get()->pluck('file_no','id');
  
          $sales_contact_info = DB::table('cm_sales_contract_order as a')
          ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
          ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
          ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
          ->get();
          $sales_contact_info = collect($sales_contact_info)
          ->groupBy('mr_order_entry_order_id', true)
          ->map(function($q) use($file_info){
              $p = $q->first();
              $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
              return $p;
          });	
        
         $po_data = collect($po_data)->map(function ($q, $key)use($sales_contact_info) {

           $order_bom_costing_booking = DB::table('mr_order_bom_costing_booking as mro')
           ->select('ar.art_name','mrs.sup_name','mrc.cnt_name')
           ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
           ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
           ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
           ->where('order_id',$q->order_id)
           ->where('mr_material_category_mcat_id',1)
           ->orderBy('order_id', 'asc')
           ->first();

           $q->article = $order_bom_costing_booking->art_name ?? '';
           $q->sup_name = $order_bom_costing_booking->sup_name ?? '';
           $q->cnt_name = $order_bom_costing_booking->cnt_name ?? '';
            // if($q->lsa_status == 'LSA'){
            //     $q->seller = 'APPAREL';
            // }else{
            //     $q->seller = $q->unit;
            // }
           $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
           $q->file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
           return $q;
       });

       $data['total_po_qty'] = collect($po_data)->sum('po_qty');
       $data['total_cm'] = collect($po_data)->sum('cm');
       $data['total_wash'] = collect($po_data)->sum('wash');
       $data['total_fob'] = collect($po_data)->sum('fob');
       $data['unit'] = count($po_data) > 0 ? rtrim(implode(', ',collect($po_data)->pluck('unit')->unique()->all()),',') : '';

      
        $data['type'] = 'success';
        $data['report'] = ShipmentScheduleResource::collection($po_data);
        $filename = date('ymd').'_Shipment_Schedule_Report.xlsx';
        // dd($data);
        return Excel::download(new MerchShipmentScheduleExcel($data), $filename);
       
         
       } catch (\Throwable $th) {
           $data['message'] = $th->getMessage();
       }
       return response()->json($data);
     
    }
    
    public function sent_commercial()
    {
        $data['unitList']       = collect(unit_authorization_by_id())->pluck('hr_unit_short_name', 'hr_unit_id');
        $data['buyers']         = collect(buyer_by_id())->map(function ($buyer) {
                                    return collect($buyer)->only(['b_id', 'b_name']);
                                })->values();
        $data['brands']         = DB::table('mr_brand')->select('br_id', 'br_name')->get();
       // $data['styles']         = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
       $data['styles']  = DB::table('mr_style as s')
        ->select([
            "s.stl_id",
            "s.stl_no",
            DB::raw('CONCAT(s.stl_no,"-",se.se_name,"-",s.stl_year) AS full_name'),
        ])
        ->join('mr_season as se', 'mr_season_se_id', '=', 'se.se_id')
        ->orderBy('s.stl_id', 'desc')
        ->get();
       $data['orders']         = DB::table('mr_order_entry')
                                    ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                                    ->select('order_id','order_code')
                                    ->get();
        $data['po_list'] = DB::table('mr_purchase_order')->select('po_id','po_no')->whereNotNull('po_no')->whereNotNull('po_qty')->where('sent_commercial',2)->get();
       
        return view('merch.transfer-shipment-schedule.sent-commmercial-index', compact('data'));
    }

    public function sent_commercial_report(Request $request)
    {
        
        $data['type'] = 'error';
        try {
            
            if($request->date_type == 'week')
            {
                $year = (int) explode('-W',$request->week)[0];
                $week = (int) explode('-W',$request->week)[1];
                
                $week_dates = $this->getStartAndEndDate($week,$year);
                $from_date = $week_dates['week_start'];
                $to_date = $week_dates['week_end'];
            }else{
                $from_date = $request->from_date;
                $to_date = $request->to_date;
            }

            $unit =  $request->unit;
            $buyer = $request->buyer;
            $brand = $request->brand;
            $style = $request->style;
            $order = $request->order;
            $po_id = $request->po_no;
            
            $po_data = DB::table('mr_purchase_order as a')
            ->select('a.po_id',
                'e.hr_unit_short_name as unit',
                'b.order_code as order_no',
                'd.b_name as buyer','b.mr_buyer_b_id as b_id',
                'c.stl_no as style',
                'a.po_no',
                'cnt.cnt_name as country',
                'a.po_qty',
                'mc.clr_name as color_name',
                'f.br_name as brand',
                'a.po_qty as color_qty',
                'a.po_ex_fty as final_inspection_date',
                DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                'a.carton_qty','a.carton_size',
                'a.po_ex_fty',
                'g.cm',
                'g.buyer_fob as fob',
                'c.stl_smv as smv',
                'wsh.unit_price as wash',
                'a.carton_qty',
                'a.carton_size',
                'a.comments',
                'a.season_code as season_code',
                'a.vendor_code as vendor_code',
                'a.ship_mode as ship_mode',
                'a.inco_term as inco_term',
                'a.rfid_requirement',
                'b.order_id',
                DB::raw('DATE_SUB(a.po_ex_fty, INTERVAL 7 DAY) as ex_fty_date'),
                DB::raw('(CASE 
                WHEN a.selling_fob < "0" THEN a.country_fob 
                ELSE a.selling_fob 
                END) as unit_price_po'),
                DB::raw('(CASE 
                WHEN b.order_month = "1" THEN "January"
				WHEN b.order_month = "2" THEN "February"
				WHEN b.order_month = "3" THEN "March"
				WHEN b.order_month = "4" THEN "April"
				WHEN b.order_month = "5" THEN "May"
				WHEN b.order_month = "6" THEN "June"
			    WHEN b.order_month = "7" THEN "July"
			    WHEN b.order_month = "8" THEN "August"
			    WHEN b.order_month = "9" THEN "September"
				WHEN b.order_month = "10" THEN "October"
				WHEN b.order_month = "11" THEN "November"
				WHEN b.order_month = "12" THEN "December"
                ELSE "" 
                END) as order_month'),
                'b.order_year',
                DB::raw('(CASE 
                WHEN d.b_id = "68" THEN a.others 
                ELSE "" 
                END) as dc_code_plant'),
                DB::raw('false as checked'))
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
            ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
            ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
            ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
            ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })
          
            ->whereNotNull('a.po_no')
            ->whereNotNull('a.po_qty')
            ->where('a.sent_commercial',1)
            ->when(count($unit) > 0, function($q) use ($unit){
                $q->whereIn('b.unit_id',$unit);
            })
            ->when(count($buyer) > 0, function($q) use ($buyer){
                $q->whereIn('b.mr_buyer_b_id',$buyer);
            })
            ->when(count($brand) > 0, function($q) use ($brand){
                $q->whereIn('b.mr_brand_br_id',$brand);
            })
            ->when(count($style) > 0, function($q) use ($style){
                $q->whereIn('b.mr_style_stl_id',$style);
            })
            ->when(count($order) > 0, function($q) use ($order){
                $q->whereIn('a.mr_order_entry_order_id',$order);
            })
            ->when(count($po_id) > 0, function($q) use ($po_id){
                $q->whereIn('a.po_id',$po_id);
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
            })
            ->orderByDesc('a.po_ex_fty')
            ->get();

            $sales_contact_amend = DB::table('cm_sales_contract_amend as a')
            ->select('a.amend_no', 'a.cm_sales_contract_id', 'a.id')
            ->orderBy('a.amend_no', 'desc')
            ->get();
            $sales_contact_amend = collect($sales_contact_amend)
            ->groupBy('cm_sales_contract_id', true)
            ->map(function($q){
                return $q->pluck('id')->first();
            });
    
            $file_info = DB::table('cm_file')->get()->pluck('file_no','id');
    
            $sales_contact_info = DB::table('cm_sales_contract_order as a')
            ->leftJoin('cm_sales_contract as c','a.cm_sales_contract_id','c.id')
            ->select('a.mr_order_entry_order_id', 'c.lc_contract_no', 'c.file_no_id')
            ->whereIn('a.cm_sales_contract_amend_id', $sales_contact_amend)
            ->get();
            $sales_contact_info = collect($sales_contact_info)
            ->groupBy('mr_order_entry_order_id', true)
            ->map(function($q) use($file_info){
                $p = $q->first();
                $p->file_no =isset($file_info[$p->file_no_id])? $file_info[$p->file_no_id] : '';
                return $p;
            });	
          
            $po_data = collect($po_data)->map(function ($q, $key)use($sales_contact_info) {
 
                $order_bom_costing_booking = DB::table('mr_order_bom_costing_booking as mro')
                    ->select('ar.art_name','mrs.sup_name','mrc.cnt_name')
                    ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
                    ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
                    ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
                    ->where('order_id',$q->order_id)
                    ->where('mr_material_category_mcat_id',1)
                    ->orderBy('order_id', 'asc')
                    ->first();
 
                $q->article = $order_bom_costing_booking->art_name;
                $q->sup_name = $order_bom_costing_booking->sup_name;
                $q->cnt_name = $order_bom_costing_booking->cnt_name;
             
                $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
                $q->file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
                return $q;
            });
    
            $data['value'] = $po_data;
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function buyer_fliter(Request $request)
    {
        
        $data['brands'] = DB::table('mr_brand')
        ->select('br_id', 'br_name')
        ->whereIn('b_id',$request->buyer)
        ->get();
       
        $data['styles'] = DB::table('mr_style as s')
        ->select([
            "s.stl_id",
            "s.stl_no",
            DB::raw('CONCAT(s.stl_no,"-",se.se_name,"-",s.stl_year) AS full_name'),
        ])
        ->join('mr_season as se', 'mr_season_se_id', '=', 'se.se_id')
        ->orderBy('s.stl_id', 'desc')
        ->whereIn('mr_buyer_b_id',$request->buyer)
        ->get();

        $data['po_list'] = DB::table('mr_purchase_order as a')
        ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
        ->select('a.po_id','a.po_no','a.created_by','a.mr_order_entry_order_id')
        ->whereIn('b.mr_buyer_b_id',$request->buyer)
        ->whereNotNull('po_no')
        ->whereNotNull('po_qty')
        ->get();
        
        $data['orders']     = DB::table('mr_order_entry')
                                    ->whereIn('order_id',$data['po_list']->pluck('mr_order_entry_order_id')->unique())
                                    ->select('order_id','order_code')
                                    ->get();

                                   
        

        $data['created_list']=User::whereIn('id',$data['po_list']->pluck('created_by')->unique())->get();
       
        return response()->json($data);
    }
}
