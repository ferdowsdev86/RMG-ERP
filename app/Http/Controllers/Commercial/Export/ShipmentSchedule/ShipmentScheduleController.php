<?php

namespace App\Http\Controllers\Commercial\Export\ShipmentSchedule;

use DateTime;
use stdClass;
use DB, Excel, Auth;
use App\User;
use Illuminate\Http\Request;
use App\Models\Merch\PurchaseOrder;
use App\Http\Controllers\Controller;
use App\Exports\Commercial\CommercialShipmentScheduleExport;
use App\Http\Resources\Merchandise\ShipmentScheduleResource;
use App\Notifications\Commercial\ShipmentSchedulePoReturn;
use Illuminate\Support\Facades\Mail;
use App\Mail\ShipmentSchedulePoReturnMail;
use Illuminate\Support\Facades\File;
use ZipArchive;

class ShipmentScheduleController extends Controller
{
    public function index(){

        $data['units']       = DB::table('hr_unit')->get();
        $data['buyers']         = collect(buyer_by_id())->map(function ($buyer) {
                                    return collect($buyer)->only(['b_id', 'b_name']);
                                })->values();
        $data['brands']         = DB::table('mr_brand')->select('br_id', 'br_name')->get();
        // $data['styles']         = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        // $data['orders']         = DB::table('mr_order_entry')
        //                             ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
        //                             ->select('order_id','order_code')
        //                             ->get();
        // $data['po_list'] = DB::table('mr_purchase_order')->select('po_id', 'po_no', 'sent_by')->whereNotNull('po_no')->whereNotNull('po_qty')->where('sent_commercial',1)->get();
        $data['sender_list']=DB::table('users as u')
        ->join('hr_as_basic_info as hr', 'u.associate_id', 'hr.associate_id')
        ->where('hr.as_department_id',53)
        ->select('u.id', 'u.name')
        ->get();
        $data['country_list'] = country_by_id();
        return view('commercial.export.shipment_schedule.index', compact('data'));
    }

    public function report_data(Request $request)
    {

        $data['type'] = 'error';
        try {
            $units = unit_by_id();
            $buyers = buyer_by_id();
            $brands = brand_by_id();
            $months = [
                '1' => 'January',
                '2' => 'February',
                '3' => 'March',
                '4' => 'April',
                '5' => 'May',
                '6' => 'June',
                '7' => 'July',
                '8' => 'August',
                '9' => 'September',
                '10' => 'Ocotober',
                '11' => 'November',
                '12' => 'December',
            ];
            $limit = 15;
            if($request->has('limit') && !empty($request->limit))
            {
                $limit = $request->limit == "All" ? -1 : $request->limit;
            }
            $from_date = $to_date = "";
            if($request->date_type == 'week')
            {
                if($request->has('week')){
                    if(!empty($request->week))
                    {
                        $year = (int) explode('-W',$request->week)[0];
                        $week = (int) explode('-W',$request->week)[1];
                        $week_dates = $this->getStartAndEndDate($week,$year);
                        $from_date = $week_dates['week_start'];
                        $to_date = $week_dates['week_end'];
                    }
                }

            }else{
                if($request->has('from_date') && $request->has('to_date'))
                {
                    if(!empty($request->from_date) && !empty($request->to_date))
                    {
                        $from_date = $request->from_date;
                        $to_date = $request->to_date;
                    }
                }
            }

            $unit = $request->has('unit') && !empty($request->unit) ? $request->unit : [];
            $buyer = $request->has('buyer') && !empty($request->buyer) ? $request->buyer : [];
            $brand = $request->has('brand') && !empty($request->brand) ? $request->brand : [];
            $style = $request->has('style') && !empty($request->style) ? $request->style : [];
            $order = $request->has('order') && !empty($request->order) ? $request->order : [];
            $po_id = $request->has('po_id') && !empty($request->po_id) ? $request->po_id : [];
            $sender_ids = $request->has('sender_ids') && !empty($request->sender_ids) ? $request->sender_ids : [];
            $country_ids = $request->has('country_ids') && !empty($request->country_ids) ? $request->country_ids : [];
            $sent_date = $request->has('sent_date') && $request->sent_date!=''? $request->sent_date : null;
            $comments = $request->has('comments') && !empty($request->comments) ? $request->comments : [];
            $ctnQtyStatus = $request->has('carton_status') && !empty($request->carton_status) ? $request->carton_status : [];
            // dd($request->all());
            // dd($unit, $buyer,$brand,$style,$order,$po_id);
            // dd(PurchaseOrder::where('sent_commercial',1)->paginate(15));
            $po_data = DB::table('mr_purchase_order as a')
            ->select('a.po_id',
                'a.sent_date',
                'a.po_type',
                // 'e.hr_unit_short_name as unit',
                'b.order_code as order_no',
                // 'd.b_name as buyer',
                'b.unit_id',
                'b.prod_unit',
                'b.mr_buyer_b_id as b_id',
                'b.mr_brand_br_id as brand_id',
                'c.stl_no as style',
                'a.po_no',
                'a.request_status',
                'b.order_year',
                'b.order_id',
                'a.carton_qty',
                'a.carton_status',
                'a.carton_size',
                'a.comments',
                'cnt.cnt_name as country',
                'a.po_qty','a.country_address',
                'mc.clr_name as color_name',
                // 'f.br_name as brand',
                'a.po_qty as color_qty',
                'a.season_code as season_code',
                'a.vendor_code as vendor_code',
                'a.ship_mode as ship_mode',
                'a.rfid_requirement',
                'a.ship_priority_flag',
                'a.seller',
                'a.hanger_status',
                'a.buyer_contract',
                'a.inco_term as inco_term',
                'a.po_ex_fty as final_inspection_date','c.stl_garment_description',
                DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                DB::raw('DATE_SUB(a.po_ex_fty, INTERVAL 7 DAY) as ex_fty_date'),
                DB::raw('(CASE
                WHEN a.selling_fob < "0" THEN a.country_fob
                ELSE a.selling_fob
                END) as unit_price_po'),
                DB::raw('(CASE
                WHEN b.mr_buyer_b_id = "68" THEN a.others
                ELSE ""
                END) as dc_code_plant'),
                'a.po_ex_fty','a.carton_qty','a.carton_size','a.priority_flag','a.re_cycle_flag',
                'g.cm',
                'g.buyer_fob as fob',
                'c.stl_smv as smv',
                'c.techpack as techpack',
                'u.name as sender_name','b.order_month','e.invoice_no','e.ex_factory_date',
                'wsh.unit_price as wash','elc.elc_no', 'b.lsa_status')
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
            ->leftJoin('contract_pi_orders as cpo', 'a.mr_order_entry_order_id', '=', 'cpo.order_id')
            ->leftJoin('contract_pi as cpi', 'cpo.contract_pi_id', '=', 'cpi.id')
            ->leftJoin('mbmcomm.elc as elc', 'cpi.elc_id', '=', 'elc.id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', '=', 'cnt.cnt_id')
            ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', '=', 'g.mr_style_stl_id')
            ->leftJoin('mbmcomm.export_child_po_info as ecp', function($join) {
                $join->on('a.po_id', '=', 'ecp.mr_purchase_order_id')
                     ->where('ecp.export_master_id', '!=', 0);
            })
            ->leftJoin('mbmcomm.export_master as e', 'ecp.export_master_id', 'e.id')
            ->leftJoin('users as u', 'a.sent_by', '=', 'u.id')
            ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })
            ->when(true, function($q) use ($request){
                $request->request_status==2?$q->where('a.sent_commercial',2):$q->where('a.sent_commercial',1);
            })
            ->when($request->request_status != '', function($q) use ($request){
                $request->request_status==2?$q->where('a.po_status',2):$q->where('a.request_status',$request->request_status);
            })
            ->when(count($unit) > 0, function($q) use ($unit){
                $q->whereIn('b.prod_unit',$unit);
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
            ->when(count($country_ids) > 0, function($q) use ($country_ids){
                $q->whereIn('a.po_delivery_country',$country_ids);
            })
            ->when(count($sender_ids) > 0, function($q) use ($sender_ids){
                $q->whereIn('a.sent_by',$sender_ids);
            })
            ->when($from_date && $to_date, function($q) use ($from_date,$to_date){
                $q->whereBetween('a.po_ex_fty',[$from_date,$to_date]);
            })
            ->when($sent_date, function($q) use ($sent_date){
                $q->where('a.sent_date',$sent_date);
            })
            ->when($comments, function($q) use ($comments){
                $q->where('a.comments',$comments);
            })
            ->when($ctnQtyStatus, function($q) use ($ctnQtyStatus){
                $q->where('a.carton_status',$ctnQtyStatus);
            })
            ->orderByDesc('a.po_ex_fty')
            ->orderByDesc('a.po_id');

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

            // if($limit == -1 || $request->excel == 'download')
            // {
            $po_data = $po_data->get();

            $po_data = collect($po_data)->map(function ($q, $key)use($sales_contact_info,$units,$buyers,$brands,$months) {

                    $order_bom_costing_booking = DB::table('mr_order_bom_costing_booking as mro')
                    ->select('ar.art_name','mrs.sup_name','mrc.cnt_name')
                    ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
                    ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
                    ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
                    ->where('order_id',$q->order_id)
                    ->where('mr_material_category_mcat_id',1)
                    ->orderBy('order_id', 'asc')
                    ->first();
                    $q->order_month = $months[$q->order_month];
                    $q->unit = isset($units[$q->unit_id]) ? $units[$q->unit_id]['hr_unit_short_name'] : null;
                    $q->prod_unit = isset($units[$q->prod_unit]) ? $units[$q->prod_unit]['hr_unit_short_name'] : null;
                    $q->buyer = isset($buyers[$q->b_id]) ? $buyers[$q->b_id]->b_name : null;
                    $q->brand = isset($brands[$q->brand_id]) ? $brands[$q->brand_id]->br_name : null;
                    $q->article = $order_bom_costing_booking ? $order_bom_costing_booking->art_name : null;
                    $q->sup_name = $order_bom_costing_booking ? $order_bom_costing_booking->sup_name : null;
                    $q->cnt_name = $order_bom_costing_booking ? $order_bom_costing_booking->cnt_name : null;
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
            // }
            // else{
            //    $po_data = $po_data->paginate($limit);
            //    $po_data->getCollection()->transform(function ($q, $key)use($sales_contact_info) {
            //     $order_bom_costing_booking = DB::table('mr_order_bom_costing_booking as mro')
            //     ->select('ar.art_name','mrs.sup_name','mrc.cnt_name')
            //     ->leftJoin('mr_article as ar', 'mro.mr_article_id', '=', 'ar.id')
            //     ->leftJoin('mr_supplier as mrs', 'mrs.sup_id', '=', 'ar.mr_supplier_sup_id')
            //     ->leftJoin('mr_country as mrc', 'mrs.cnt_id', '=', 'mrc.cnt_id')
            //     ->where('order_id',$q->order_id)
            //     ->where('mr_material_category_mcat_id',1)
            //     ->orderBy('order_id', 'asc')
            //     ->first();

            //     $q->article = $order_bom_costing_booking->art_name;
            //     $q->sup_name = $order_bom_costing_booking->sup_name;
            //     $q->cnt_name = $order_bom_costing_booking->cnt_name;

            //     $q->lc_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
            //     $q->file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
            //     return $q;
            // });


            //     $poData = tap($po_data,function($q){
            //         $collection = $q->getCollection();
            //         $q->total_po_qty =  collect($collection)->sum('po_qty');
            //         $q->total_cm =  collect($collection)->sum('cm');
            //         $q->total_wash =  collect($collection)->sum('wash');
            //         $q->total_fob =  collect($collection)->sum('fob');
            //         $q->total_fob =  collect($collection)->sum('fob');
            //         $q->unit = count($collection) > 0 ? rtrim(implode(', ',collect($collection)->pluck('unit')->unique()->all()),',') : '';
            //         return $q;
            //     });



            //     $data['total_po_qty'] = $poData->total_po_qty;
            //     $data['total_cm'] = $poData->total_cm;
            //     $data['total_wash'] = $poData->total_wash;
            //     $data['total_fob'] = $poData->total_fob;
            //     $data['unit'] = $poData->unit;
            // }

            
            if ($request->has('excel') && $request->excel == 'download') {
                $data['type'] = 'success';
                $data['report'] = ShipmentScheduleResource::collection($po_data);
                $filename = date('ymd').'_Shipment_Schedule_Report.xlsx';
                return Excel::download(new CommercialShipmentScheduleExport($data), $filename);
            }
            return ShipmentScheduleResource::collection($po_data);

        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
            return response()->json($data);
        }

    }

    protected function getStartAndEndDate($week, $year) {
        $dto = new DateTime();
        $dto->setISODate($year, $week);
        $ret['week_start'] = $dto->format('Y-m-d');
        $dto->modify('+6 days');
        $ret['week_end'] = $dto->format('Y-m-d');
        return $ret;
    }

    public function returnToMerch(Request $request)
    {
        DB::beginTransaction();
        try {

            $user = Auth::user();
            $userName = $user->name;
            $history = [];
            foreach($request->po_id as $x => $val)
            {
                $history[] = [
                    'master_id' => $val,
                    'type' => 'po',
                    'comment' => $request->comment,
                    'returned_by' => $user->id,
                ];
            }

            DB::table('mbmcomm.return_history')->insert($history);

            DB::table('mr_purchase_order')->whereIn('po_id', $request->po_id)->update(['po_status' => 2, 'sent_commercial' => 2, 'comments' => null]);

            // Notification
            $mr_purchase_order = DB::table('mr_purchase_order as a')
            ->leftJoin('mr_order_entry as o', 'a.mr_order_entry_order_id', 'o.order_id')
            ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
            ->leftJoin('users as u', 'a.created_by', 'u.id')
            ->leftJoin('mr_style as st', 'o.mr_style_stl_id', 'st.stl_id')
            ->leftJoin('mr_brand as br','st.mr_brand_br_id', 'br.br_id')
            ->whereIn('a.po_id', $request->po_id)
            ->select('a.*', 'o.order_code','o.mr_buyer_b_id','b.b_name','u.name as created_name','br.br_name')
            ->get();

            $sent_by = count($mr_purchase_order) > 0 ? collect($mr_purchase_order)->pluck('sent_by')->unique()->all() : [];

            $user_wise_po = count($mr_purchase_order) > 0 ? collect($mr_purchase_order)->groupBy('sent_by') : [];

            $users = User::whereIn('id', $sent_by)->get();

            if (!$users->isEmpty() && count($user_wise_po) > 0) {

                foreach ($users as $user) {
                    $notification_data = [];

                    $notification_data['po_list'] = isset($user_wise_po[$user->id]) ? $user_wise_po[$user->id] : [];
                    $notification_data['comment'] = $request->comment;
                    if(count($notification_data['po_list']) > 0)
                    {
                        foreach ($notification_data['po_list'] as $po) {
                            $notification_data['url'] = url('/merch/po-profile/' . $po->po_id);
                            $notification_data['title'] = 'PO NO. <b>"'.$po->po_no.'"</b> return from commercial by ' . $userName . '. The reason is <b>"'. $request->comment.'"</b>';
                            $user->notify((new ShipmentSchedulePoReturn($notification_data))->delay(now()->addSeconds(2)));
                        }
                    }

                    Mail::to($user->email)
                    ->send(new ShipmentSchedulePoReturnMail($notification_data));

                }
            }

            DB::commit();
            $data['type'] = 'success';
            $data['message'] = 'Successfully Return to Merchandiser';

            return response($data);
        } catch (\Exception $e) {
            DB::rollback();
            $data['message'] = $e->getMessage();
            return response($data);
        }
    }
    public function po_download(Request $request)
    {
        $poFiles=DB::table('mr_po_file')->whereIn('po_id',$request->all())->get();

        $fileName = 'assets/files/po/po.zip';
        File::delete(public_path($fileName));
        $zip      = new ZipArchive;
        if ($zip->open(public_path($fileName), ZipArchive::CREATE) === TRUE) {
          foreach ($poFiles as $key => $piFile) {
            $filepath = public_path($piFile->file);
            if (File::exists($filepath)) {
              $zip->addFile($filepath, ($key + 1) . '-' . last(explode("/", $filepath)));
            }
          }
          $zip->close();
        }
        if (File::exists(public_path($fileName))) {
        //   return response()->download(public_path($fileName));
            return File::get(public_path($fileName));
        }
        // toastr()->error('File not Found');
        // return back();
    }
}
