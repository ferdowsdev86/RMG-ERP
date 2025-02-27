<?php
namespace App\Http\Controllers\Commercial\Export\PO;

use DB;
use ZipArchive;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Auth;
use App\User;
use App\Notifications\Commercial\PoReturn;

class POController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 500);
    }
    public function index()
    {
        $data['unit_list']       = DB::table('hr_unit')->get();
        $data['buyers']         = collect(buyer_by_id())->map(function ($buyer) {
                                    return collect($buyer)->only(['b_id', 'b_name']);
                                })->values();
        $data['brands']         = DB::table('mr_brand')->select('br_id', 'br_name')->get();
        $data['styles']         = DB::table('mr_style')->select('stl_id', 'stl_no')->get();
        $data['orders']         = DB::table('mr_order_entry')
                                    ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
                                    ->select('order_id','order_code')
                                    ->get();
        $data['po_list'] = DB::table('mr_purchase_order')->select('po_id','po_no')->get();
        return view('commercial.export.po.index', compact('data'));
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

            $unit =  $request->unit;
            $buyer = $request->buyer;
            $brand = $request->brand;
            $style = $request->style;
            $order = $request->order;
            $po_id = $request->po_no;
            $from_date = $request->from_date;
            $to_date = $request->to_date;
            $po_data = DB::table('mr_purchase_order as a')
            ->select('a.po_id',
                // 'e.hr_unit_short_name as unit',
                'b.order_code as order_no',
                // 'd.b_name as buyer',
                'b.mr_buyer_b_id as b_id',
                'b.unit_id',
                'b.prod_unit',
                'b.mr_brand_br_id as brand_id',
                'c.stl_no as style',
                'a.po_no',
                'cnt.cnt_name as country',
                'a.po_qty',
                'mc.clr_name as color_name',
                // 'f.br_name as brand',
                'a.po_qty as color_qty',
                'a.po_ex_fty as final_inspection_date',
                DB::raw('DATE_ADD(a.po_ex_fty, INTERVAL 1 DAY) as tod'),
                // 'b.order_delivery_date as final_inspection_date',
                // DB::raw('DATE_ADD(b.order_delivery_date, INTERVAL 1 DAY) as tod'),
                'a.po_ex_fty',
                'a.selling_fob',
                'a.rfid_requirement',
                'a.hanger_status',
                'a.carton_qty',
                'a.carton_size',
                'a.season_code',
                'a.vendor_code',
                'a.ship_mode',
                'a.inco_term',
                'a.comments',
                'a.priority_flag',
                'a.re_cycle_flag',
                'a.request_status',
                'a.ship_priority_flag',
                'a.seller',
                'b.lsa_status',
                'g.cm',
                'g.buyer_fob as fob',
                'c.stl_smv as smv',
                'wsh.unit_price as wash',
                'a.po_status','a.mr_order_entry_order_id as order_id',
                DB::raw('DATE_SUB(a.po_ex_fty, INTERVAL 7 DAY) as ex_fty_date'),
                DB::raw('(CASE
                WHEN a.selling_fob < "0" THEN a.country_fob
                ELSE a.selling_fob
                END) as unit_price_po'),'b.order_month',
                // DB::raw('(CASE
                // WHEN b.order_month = "1" THEN "January"
                // WHEN b.order_month = "2" THEN "February"
                // WHEN b.order_month = "3" THEN "March"
                // WHEN b.order_month = "4" THEN "April"
                // WHEN b.order_month = "5" THEN "May"
                // WHEN b.order_month = "6" THEN "June"
                // WHEN b.order_month = "7" THEN "July"
                // WHEN b.order_month = "8" THEN "August"
                // WHEN b.order_month = "9" THEN "September"
                // WHEN b.order_month = "10" THEN "October"
                // WHEN b.order_month = "11" THEN "November"
                // WHEN b.order_month = "12" THEN "December"
                // ELSE ""
                // END) as order_month'),
                'b.order_year',
                DB::raw('(CASE
                WHEN b.mr_buyer_b_id = "68" THEN a.others
                ELSE ""
                END) as dc_code_plant'),'e.invoice_no','e.ex_factory_date'
                // DB::raw("(SELECT e.invoice_no FROM mbmcomm.export_child_po_info as ecp INNER JOIN mbmcomm.export_master as e
                // ON ecp.export_master_id = e.id WHERE ecp.mr_purchase_order_id = a.po_id AND ecp.export_master_id IS NOT NULL ORDER BY ecp.id DESC LIMIT 1) as invoice_no"),
                // DB::raw("(SELECT e.elc_no FROM mbmcomm.export_child_po_info as ecp INNER JOIN mbmcomm.export_master as e
                // ON ecp.export_master_id = e.id WHERE ecp.mr_purchase_order_id = a.po_id AND ecp.export_master_id IS NOT NULL ORDER BY ecp.id DESC LIMIT 1) as elc_no")
            )
            ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->leftJoin('mr_country as cnt', 'a.po_delivery_country', 'cnt.cnt_id')
            ->leftJoin('mr_material_color as mc', 'a.clr_id','=','mc.clr_id')
            ->leftJoin('mr_style as c', 'b.mr_style_stl_id', 'c.stl_id')
            ->leftJoin('mr_stl_bom_other_costing as g', 'c.stl_id', 'g.mr_style_stl_id')
            ->leftJoin('mbmcomm.export_child_po_info as ecp', function($join) {
                $join->on('a.po_id', '=', 'ecp.mr_purchase_order_id')
                     ->where('ecp.export_master_id', '!=', 0);
            })
            ->leftJoin('mbmcomm.export_master as e', 'ecp.export_master_id', 'e.id')
            // ->leftJoin('mr_buyer as d', 'b.mr_buyer_b_id', '=', 'd.b_id')
            // ->leftJoin('mr_brand as f', 'b.mr_brand_br_id', '=', 'f.br_id')
            // ->leftJoin('hr_unit as e', 'b.unit_id', '=', 'e.hr_unit_id')
            ->leftJoin('mr_order_operation_n_cost as wsh', function ($join) {
                $join->on('b.order_id', '=', 'wsh.mr_order_entry_order_id')
                    ->where('wsh.mr_operation_opr_id', 9)
                    ->where('wsh.opr_type', 2);
            })
            // ->whereNotIn('b.order_code',$oracleOrders)
            // ->whereNotNull('a.po_no')
            // ->whereNotNull('a.po_qty')
            ->where('a.sent_commercial',1)
            ->when($request->request_status != '', function($q) use ($request){
                $q->where('a.request_status',$request->request_status);
            })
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
            $data['value'] = collect($po_data)->map(function ($q) use ($sales_contact_info,$units,$buyers,$brands,$months){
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
                $q->article = $order_bom_costing_booking->art_name;
                $q->sup_name = $order_bom_costing_booking->sup_name;
                $q->cnt_name = $order_bom_costing_booking->cnt_name;
                $erp_file_no = isset($sales_contact_info[$q->order_id]->file_no) ? $sales_contact_info[$q->order_id]->file_no : '';
                $q->sales_contract_no = isset($sales_contact_info[$q->order_id]->lc_contract_no) ? $sales_contact_info[$q->order_id]->lc_contract_no : '';
                $q->file_no = !empty($erp_file_no)  ? $erp_file_no : '';
                $q->file_exists = false;
                if(DB::table('mr_po_file')->where('po_id',$q->po_id)->exists()){
                    $q->file_exists = true;
                }
                // if($q->lsa_status == 'LSA'){
                //     $q->seller = 'APPAREL';
                // }else{
                //     $q->seller = $q->unit;
                // }
                return $q;
            });
            $data['type'] = 'success';
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function download_po($id){
        $poFiles=DB::table('mr_po_file')->where('po_id',$id)->get();

        $fileName = 'assets/files/po/po_'.$id.'.zip';
        File::delete(public_path($fileName));
        $zip      = new ZipArchive;
        if ($zip->open(public_path($fileName), ZipArchive::CREATE) === TRUE) {
            foreach($poFiles as $key=>$poFile){
                $filepath = public_path($poFile->file);
                if(File::exists($filepath)){
                    $zip->addFile($filepath, ($key+1).'-'.last(explode("/",$filepath)));
                }
            }
            $zip->close();
        }
        if(File::exists(public_path($fileName))){
            return response()->download(public_path($fileName));
        }

        return response()->json(['messages'=>'No File Found!']);
    }
    public function returnToMerch(Request $request)
    {
        DB::beginTransaction();
        try {
            $user = Auth::user();
            DB::table('mbmcomm.return_history')->insert([
                'master_id' => $request->selected_po_id,
                'type' => 'po',
                'comment' => $request->comment,
                'returned_by' => $user->id,
            ]);
            DB::table('mr_purchase_order')->where('po_id', $request->selected_po_id)->update(['po_status' => 2, 'sent_commercial' => 2, 'comments' => null]);

            $userName = $user->name;
            // Notification
            $mr_purchase_order = DB::table('mr_purchase_order as a')
            ->leftJoin('mr_order_entry as b', 'a.mr_order_entry_order_id', 'b.order_id')
            ->where('a.po_id', $request->selected_po_id)
                ->select('a.*', 'b.mr_buyer_b_id')
                ->first();
            $mr_buyer_b_id = $mr_purchase_order->mr_buyer_b_id ?? null;
            if ($mr_buyer_b_id) {
                // $users = User::permission('Receiver for Return PO')->get();
                // $users = collect($users)->map(function($q) use ($mr_buyer_b_id){
                //     $buyerData = explode(',', $q->buyer_permissions);
                //     if(in_array($mr_buyer_b_id,$buyerData)){
                //         return $q;
                //     }
                //     return null;
                // })->filter();
                $user = User::where('id', $mr_purchase_order->sent_by)->first();
                if ($user) {
                    $notification_data = [];
                    $notification_data['url'] = url('/merch/po-profile/' . $request->selected_po_id);
                    $notification_data['title'] = 'PO-' . $mr_purchase_order->po_no . ' return from Commercial ' . $userName . ' for this reason- ' . $request->comment;

                    $user->notify((new PoReturn($notification_data))->delay(now()->addSeconds(2)));
                }
                // if(count($users)!=0){
                //     foreach ($users as $user) {
                //         $notification_data = [];
                //         $notification_data['url'] = url('/merch/po-profile/'.$request->selected_po_id);
                //         $notification_data['title'] = 'PO return from Commercial '.$userName.' for this reason- '.$request->comment;

                //         $user->notify((new PoReturn($notification_data))->delay(now()->addSeconds(2)));
                //     }
                // }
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
}
