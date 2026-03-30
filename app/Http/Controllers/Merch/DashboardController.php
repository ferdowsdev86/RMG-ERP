<?php

namespace App\Http\Controllers\Merch;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Merch\Carbon;
use App\Models\Commercial\Bank\BankAcceptanceImport;
use App\Models\Inventory\MrOrderEntry;
use App\Models\Merch\MrPurchaseOrder;
use App\Models\Merch\OrderEntry;
use App\Models\Merch\OrderTNA;
use App\Models\Merch\OrderTNAction;
use App\Models\Merch\PurchaseOrder;
use DateTime;
use DB, ACL;
use Dotenv\Result\Success;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        ini_set('zlib.output_compression', 1);
        ini_set('max_execution_time', 800);
    }
    /* public function __construct() {

       $variable2 = "I am Data 2";


       View::share ( 'variable1', $this->variable1 );
       View::share ( 'variable2', $variable2 );
       View::share ( 'variable3', 'I am Data 3' );
       View::share ( 'variable4', ['name'=>'Franky','address'=>'Mars'] );
    }*/

    public function index()
    {

        //    $currentDay = date("24");
        //    $erp_month = date("m");
        //    $oracle_month = date("M");
        //    if($currentDay<=10){
        //     $starDate = date('Y-m-10', strtotime('-30 days'));
        //     $endDate = date("Y-m-10");
        //    }else{
        //     $starDate = date("Y-m-11");
        //     $endDate = date('Y-m-9', strtotime('+30 days'));
        //    }

        //    $monthly_order =DB::table("mr_order_entry as a")
        //   ->select('b.b_name as buyer', DB::raw("round(SUM(a.order_qty)/1000,2) as order_qty"))
        //   ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
        //   ->whereBetween('a.order_delivery_date',[$starDate, $endDate])
        //   ->groupBy(DB::raw("a.mr_buyer_b_id"))
        //   ->get();



        //   $chartData="";
        //   foreach ($monthly_order as $list ){
        //       $chartData.="['".$list->buyer."', ".$list->order_qty."],";
        //   }

        //   $arr['chartData']=rtrim($chartData,",");


        //   $arr['monthly_orders'] =DB::table("mr_order_entry as a")
        //   // ->select('b.b_name as buyer',DB::raw("SUM(a.order_qty) as order_qty ") )
        //   ->select("a.order_month",
        //     \DB::raw('(CASE
        //         WHEN a.order_month = "1" THEN "Jan"
        //         WHEN a.order_month = "2" THEN "Feb"
        //         WHEN a.order_month = "3" THEN "Mar"
        //         WHEN a.order_month = "4" THEN "Apr"
        //         WHEN a.order_month = "5" THEN "May"
        //         WHEN a.order_month = "6" THEN "Jun"
        //         WHEN a.order_month = "7" THEN "Jul"
        //         WHEN a.order_month = "8" THEN "Aug"
        //         WHEN a.order_month = "9" THEN "Sep"
        //         WHEN a.order_month = "10" THEN "Oct"
        //         WHEN a.order_month = "11" THEN "Nov"
        //         WHEN a.order_month = "12" THEN "Dec"
        //         ELSE 0
        //         END) AS order_mon'),
        //     'order_year','a.unit_id as unit',DB::raw("round(SUM(a.order_qty)/1000,2) as order_qty ") )
        //   ->where('a.order_year','>=',date('Y'))
        //   ->where('a.order_month', '>=', date('m'))
        //   ->groupBy(["a.order_month","a.unit_id"])
        //   ->get();

        //   $arr['unitWiseOrder'] = collect($arr['monthly_orders'])->groupBy('unit', true)
        //   ->map(function($q){
        //     return collect($q)->pluck('order_qty', 'order_month');
        //   })
        //   ->toArray();

        //   $capicity =DB::table("unit_capicity as a")
        //    ->whereIn('unit_id',[1,2,3])
        //    ->pluck('prod_capacity','unit_id');

        //    $reservation =DB::table("mr_capacity_reservation as a")
        //    ->select('hr_unit_id',
        //     DB::raw("round(res_quantity/1000,2) as res_quantity"),
        //     DB::raw('CAST(res_month AS INT) AS res_month'))
        //    ->where('res_year','=',date('Y'))
        //    ->where('res_month', '>=', date('m'))
        //    ->whereIn('hr_unit_id',[1,2,3])
        //    ->orderBy('res_month', 'asc')
        //    ->get();


        //    $res = collect($reservation)
        //       ->groupBy('hr_unit_id', true)->map(function($u){
        //         return collect($u)->groupBy('res_month', true)
        //         ->map(function($q){
        //           return collect($q)->sum('res_quantity');
        //         });
        //       })->toArray();


        //   $monthlyOrder = collect($arr['monthly_orders'])
        //   ->groupBy('unit', true)
        //   ->map(function($q) use ($capicity, $res){
        //     return collect($q)->map(function($p) use ($capicity, $res){
        //       if(isset($capicity[$p->unit])){
        //         $p->capicity = $capicity[$p->unit];
        //       }
        //       $resQty = 0;
        //       if(isset($res[$p->unit]) && isset($res[$p->unit][$p->order_month])){
        //         $resQty = $res[$p->unit][$p->order_month]??0;
        //       }
        //       $p->reservation = (string)$resQty;
        //       return $p;
        //     });
        //   })
        //   ->toArray();

        //   $arr['unitWiseMonth'] = collect($monthlyOrder)->map(function($q){
        //     return collect($q)->pluck('order_mon');
        //   })->toArray();

        //   $arr['unitWiseOrder'] = collect($monthlyOrder)->map(function($q){
        //     return collect($q)->pluck('order_qty');
        //   })->toArray();

        //   $arr['unitWiseCapacity'] = collect($monthlyOrder)->map(function($q){
        //     return collect($q)->pluck('capicity');
        //   })->toArray();

        //   $arr['unitWiseReservation'] = collect($monthlyOrder)->map(function($q){
        //     return collect($q)->pluck('reservation');
        //   })->toArray();
        /*$data = ['current_month' => date('Y-m'),
            'current_month_text'=> date('M-Y'),
            'from_date'=> date('Y-m-d'),
            'to_date'=> date('Y-m-t'),
            'month_first_date'=> date('Y-m-01'),
            'units' => collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3,16])->all(),
            'action_perform' => auth()->user()->employee->as_department_id == 53 || auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management')  ? true : false
        ];*/
        // return view('merch.dashboard.index');
        return view('merch.index');
    }

    public function attributes()
    {
        $result['type'] = 'error';
        try {
            $data = ['current_month' => date('Y-m'),
                'current_month_text'=> date('M-Y'),
                'from_date'=> date('Y-m-d'),
                'to_date'=> date('Y-m-t'),
                'month_first_date'=> date('Y-m-01'),
                'units' => collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3,16])->all(),
                'action_perform' => auth()->user()->employee->as_department_id == 53 || auth()->user()->hasRole('Super Admin') || auth()->user()->hasRole('Top Management')  ? true : false,
                'cutting_monitoring_start_date' => date('Y-m-01'),
                'cutting_monitoring_end_date' => date('Y-m-t'),
                'unit_id' => auth()->user()->employee->as_unit_id
            ];
            $result['values'] = $data;
            $result['type'] = 'success';
        } catch (\Exception $e) {
            $result['message'] = $e->getMessage();
        }
        return response()->json($result);
    }

    public function unit_wise_summary_data(Request $request)
    {

        $fromDate = date('Y-m-01');
        $toDate = date('Y-m-t');
        $fromMonYear = date('Y-m', strtotime($fromDate));
        $toMonYear = date('Y-m', strtotime($toDate));
        $units = collect(unit_by_id())->whereIn('hr_unit_id',[1,2,3])->map(function($q){
            return (Object)[
                'unit_id' => $q['hr_unit_id'],
                'unit_name' => $q['hr_unit_short_name']
            ];
        })->keyBy('unit_id');

        //Reservation
        $unit_wise_monthly_reservation = DB::table('mr_capacity_reservation')
        ->select('hr_unit_id', 'b_id', DB::raw("CONCAT_WS('-', res_year, res_month) as month_year"), 'res_quantity', 'res_sah', 'res_sewing_smv')
        ->whereBetween(DB::raw("CONCAT_WS('-', res_year, res_month)"), [$fromMonYear, $toMonYear])
        ->where('res_quantity', '>', 0)->orderBy('hr_unit_id', 'asc')->get()->groupBy('hr_unit_id')->map(function($q){
            return collect($q)->sum('res_quantity');
        })->all();
        //Order Qty
        $unit_wise_monthly_order = collect(DB::table('mr_order_entry as a')
                ->select(DB::raw('(CASE
                    WHEN a.order_month = "1" THEN "Jan"
                    WHEN a.order_month = "2" THEN "Feb"
                    WHEN a.order_month = "3" THEN "Mar"
                    WHEN a.order_month = "4" THEN "Apr"
                    WHEN a.order_month = "5" THEN "May"
                    WHEN a.order_month = "6" THEN "Jun"
                    WHEN a.order_month = "7" THEN "Jul"
                    WHEN a.order_month = "8" THEN "Aug"
                    WHEN a.order_month = "9" THEN "Sep"
                    WHEN a.order_month = "10" THEN "Oct"
                    WHEN a.order_month = "11" THEN "Nov"
                    WHEN a.order_month = "12" THEN "Dec"
                    ELSE 0
                    END) AS order_mon'), 'a.order_year', 'a.unit_id',
                    'a.order_qty')
               ->whereIn('a.unit_id',collect($units)->pluck('unit_id'))
                ->whereBetween(DB::raw("CONCAT_WS('-', a.order_year, a.order_month)"), [$fromMonYear, $toMonYear])
                ->where('a.order_qty', '>', 0)
                ->whereIn('a.order_type', [1,3,5])
                ->orderBy('a.unit_id', 'asc')
                ->get())->groupBy('unit_id')->map(function($q){
                    return collect($q)->sum('order_qty');
                })->all();

        $unit_wise_daily_production_target = collect(DB::table('pt_sewing_daily_line_targets')
        ->select('hr_unit_id','target_qty','opr_id','production_date')
        ->where('opr_id',2)
        ->whereIn('hr_unit_id',collect($units)->pluck('unit_id'))
        ->where('production_date',date('Y-m-d'))
        ->orderBy('hr_unit_id', 'asc')
        ->get())->groupBy('hr_unit_id')->map(function($q){
            return collect($q)->sum('target_qty');
        })->all();
        $unit_wise_daily_production_achieved = collect(DB::table('daily_productions')
        ->select('prod_unit_id','prod_qty','mr_operation_type_id','prod_date')
        ->where([['mr_operation_type_id',2],['status','Out']])
        ->whereIn('prod_unit_id',collect($units)->pluck('unit_id'))
        ->where('prod_date',date('Y-m-d'))
        ->orderBy('prod_unit_id', 'asc')
        ->get())->groupBy('prod_unit_id')->map(function($q){
            return collect($q)->sum('prod_qty');
        })->all();

        $input = [
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'date_type'=>1
        ];
        $received_shipped = $this->receivable_vs_shipped_report($input);

        $units = collect($units)->map(function($q) use ($unit_wise_monthly_reservation,$unit_wise_monthly_order,$unit_wise_daily_production_target,$unit_wise_daily_production_achieved,$received_shipped){
            $q->reservation = isset($unit_wise_monthly_reservation[$q->unit_id]) ? $unit_wise_monthly_reservation[$q->unit_id] : 0;
            $q->order_qty = isset($unit_wise_monthly_order[$q->unit_id]) ? $unit_wise_monthly_order[$q->unit_id] : 0;
            $q->daily_target = isset($unit_wise_daily_production_target[$q->unit_id]) ? $unit_wise_daily_production_target[$q->unit_id] : 0;
            $q->daily_achieved = isset($unit_wise_daily_production_achieved[$q->unit_id]) ? $unit_wise_daily_production_achieved[$q->unit_id] : 0;
            $q->shipped_target_qty = isset($received_shipped['unit_wise'][$q->unit_name]) ? $received_shipped['unit_wise'][$q->unit_name]->target_qty : 0;
            $q->shipped_achieved_qty = isset($received_shipped['unit_wise'][$q->unit_name]) ? $received_shipped['unit_wise'][$q->unit_name]->shipped_qty : 0;
            return $q;
        });

        return response()->json($units);
    }

    public function shipped_target_achieved(Request $request)
    {
        $input = $request->all();
        $result = $this->receivable_vs_shipped_report($input);
        // dd($result);
        return response()->json($result);
    }

    public function receivable_vs_shipped_report($input)
    {
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $unit_name = isset($input['unit_name']) ? $input['unit_name'] : null;
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $from_date = isset($input['from_date']) ? $input['from_date'] : date('Y-m-01');
        $to_date = isset($input['to_date']) ? $input['to_date'] : date('Y-m-t');
        $date_type = isset($input['date_type']) ? $input['date_type'] : 1;
        // dd($unit_id,$unit_name,$from_date,$to_date,$date_type,$buyer_ids);
        $master_data = DB::table('mr_purchase_order as x')
        ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
        // ->leftJoin('hr_unit as hu','o.unit_id','hu.hr_unit_id')
        ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
        ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
        ->leftJoin('mbmcomm.export_child_po_info as epo', 'x.po_id','epo.mr_purchase_order_id')
        ->leftJoin('mbmcomm.export_master as e', 'epo.export_master_id','e.id')
        ->leftJoin('cm_file as file', 'e.file_id', '=', 'file.id')
        ->leftJoin('hr_unit as hu', 'file.hr_unit', '=', 'hu.hr_unit_id')
        ->leftJoin('cm_sales_contract as sc', 'e.cm_sales_contract_id', 'sc.id')
        ->leftJoin('bank as lean_bnk', 'sc.lc_open_bank_id', '=', 'lean_bnk.id')
        ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        ->selectRaw("x.po_id,hu.hr_unit_short_name as unit,(CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN mb.b_shortname = 'H&M' THEN 'HNM'
            WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
            WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN mb.b_shortname = 'Next' THEN 'NXT'
            WHEN mb.b_shortname = 'L&F' THEN 'LNF'
            WHEN mb.b_shortname = 'K&F' THEN 'KNF'
            ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,
            mb.ageing as buyer_ageing,(CASE WHEN mb.b_shortname = 'LEVIS' AND (
            des.cnt_name = 'Turkey'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Pakistan'
            OR des.cnt_name = 'Brazil'
            OR des.cnt_name = 'Egypt'
            OR des.cnt_name = 'Lebanon'
            OR des.cnt_name = 'Monaco'
            OR des.cnt_name = 'China'
            OR des.cnt_name = 'Algeria'
            OR des.cnt_name = 'United Arab Emirates'
            OR des.cnt_name = 'Saudi Arabia'
            OR des.cnt_name = 'Guam'
            OR des.cnt_name = 'Libya'
            OR des.cnt_name = 'Singapore'
            OR des.cnt_name = 'Vietnam'
            OR des.cnt_name = 'Qatar'
            OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
            WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
            OR des.cnt_name = 'Taiwan'
            OR des.cnt_name = 'India'
            OR des.cnt_name = 'Philippines'
            OR des.cnt_name = 'Serbia'
            OR des.cnt_name = 'Peru'
            OR des.cnt_name = 'Korea'
            OR des.cnt_name = 'Canada'
            ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
            ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
            (CASE WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL 90 DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as export_expected_dt,epo.export_master_id,epo.value as export_value,
                e.invoice_no as invno,epo.inv_qty,
                CASE WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='DBL' THEN 'DBM'
                WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='HSBC' THEN 'HBC'
                ELSE COALESCE(lean_bnk.short_code,leanb.short_code) END
                 as bank,(CASE
                 WHEN e.invoice_date IS NOT NULL AND e.ex_factory_date IS NULL THEN 'DM'
                 WHEN e.ex_factory_date IS NOT NULL AND e.vessel_sail IS NULL THEN 'XF'
                 WHEN e.vessel_sail IS NOT NULL AND e.payment_inv_sd_date IS NULL THEN 'XBD'
                 WHEN e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 2 THEN 'SFP'
                 WHEN e.payment_inv_sd_date IS NOT NULL AND e.dad_status = 1 THEN 'RIM'
                 END) as stage
            ")
        ->whereRaw("(CASE WHEN mb.b_shortname = 'LEVIS' AND (
        des.cnt_name = 'Turkey'
        OR des.cnt_name = 'India'
        OR des.cnt_name = 'Pakistan'
        OR des.cnt_name = 'Brazil'
        OR des.cnt_name = 'Egypt'
        OR des.cnt_name = 'Lebanon'
        OR des.cnt_name = 'Monaco'
        OR des.cnt_name = 'China'
        OR des.cnt_name = 'Algeria'
        OR des.cnt_name = 'United Arab Emirates'
        OR des.cnt_name = 'Saudi Arabia'
        OR des.cnt_name = 'Guam'
        OR des.cnt_name = 'Libya'
        OR des.cnt_name = 'Singapore'
        OR des.cnt_name = 'Vietnam'
        OR des.cnt_name = 'Qatar'
        OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL 90 DAY)
        WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
        OR des.cnt_name = 'Taiwan'
        OR des.cnt_name = 'India'
        OR des.cnt_name = 'Philippines'
        OR des.cnt_name = 'Serbia'
        OR des.cnt_name = 'Peru'
        OR des.cnt_name = 'Korea'
        OR des.cnt_name = 'Canada'
        ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL 63 DAY))
        ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",[$from_date,$to_date])
        // ->when($unit_id != '',function($q) use ($unit_id){
        //     $q->where('file.hr_unit',$unit_id);
        // })
        // ->when(count($buyer_ids) > 0,function($q) use ($buyer_ids){
        //     $q->whereIn('o.mr_buyer_b_id',$buyer_ids);
        // })
        ->get();
        if($date_type == 1)
        {
            $master_data = collect($master_data)->groupBy('po_id')->map(function($q){
                $po = (object)[];
                $po = collect($q)->first();
                $po->unit   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('unit')->all()[0] : '';
                $po->bank   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('bank')->all()[0] : '';
                // $po->invno   = implode(',',collect($q)->pluck('invno')->all());
                $po->invoice_list = collect($q)->map(function($inv){
                    return (object)[
                        'inv_no' => $inv->invno,
                        'inv_value' => number_format($inv->export_value,2,'.',''),
                        'inv_qty' => $inv->inv_qty,
                        'inv_exfty' => $inv->export_expected_dt,
                        'stage' => $inv->stage,
                    ];
                })->values();
                $po->export_value = collect($po->invoice_list)->sum('inv_value');
                $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
                $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
                $po->rows = count($po->invoice_list);
                return $po;
            });

        }else{
            $master_data = collect($master_data)->whereBetween('export_expected_dt',[$from_date,$to_date])->groupBy('po_id')->map(function($q){
                $po = (object)[];
                $po = collect($q)->first();
                // $po->export_value = collect($q)->sum('export_value') == 0 ? 0 : number_format(collect($q)->sum('export_value'),2,'.','');
                // $po->inv_qty   = collect($q)->sum('inv_qty');
                // $po->export_expected_dt   = collect($q)->count() > 0 ? collect($q)->sortByDesc('export_expected_dt')->first()->export_expected_dt : null;
                $po->unit   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('unit')->all()[0] : '';
                $po->bank   = collect($q)->where('export_master_id','<>',0)->count() > 0 ? collect($q)->where('export_master_id','<>',0)->pluck('bank')->all()[0] : '';
                // $po->invno   = implode(',',collect($q)->pluck('invno')->all());
                $po->invoice_list = collect($q)->where('export_master_id','<>',0)->map(function($inv){
                    return (object)[
                        'inv_no' => $inv->invno,
                        'inv_value' => number_format($inv->export_value,2,'.',''),
                        'inv_qty' => $inv->inv_qty,
                        'inv_exfty' => $inv->export_expected_dt,
                        'stage' => $inv->stage,
                    ];
                })->values();
                $po->export_value = collect($po->invoice_list)->sum('inv_value');
                $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
                $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
                $po->rows = count($po->invoice_list);
                return $po;
            });
        }


        $not_export = collect($master_data)->whereNull('export_expected_dt')->pluck('po_no')->unique()->filter()->values()->all();
        $expected_po = $this->oraExpectedPo();

        $erp_master_data = collect($master_data)->whereNotNull('export_expected_dt')->values();

        $oracle_master_data =  collect($master_data)->whereNull('export_expected_dt')->map(function($po) use ($expected_po){
            $export = collect($expected_po)->where('br4',$po->po_no);
            // $po->export_value = $export->count() > 0 ? number_format($export->sum('po_value'),2,'.','') : 0;
            // $po->inv_qty   = $export->count() > 0 ? $export->sum('qty') : 0;
            // $po->export_expected_dt   = $export->count() > 0 ? $export->sortByDesc('expected_dt')->first()->expected_dt : null;
            $po->unit   = $export->count() > 0 ? ($export->pluck('unit')->all()[0] == 'CEG' ? 'CEIL' : $export->pluck('unit')->all()[0]) : '';
            $po->bank   = $export->count() > 0 ? $export->pluck('bnk')->all()[0] : '';
            // $po->invno   = $export->count() > 0 ? rtrim(implode(',',$export->pluck('invno')->all()),',') : '';
            $po->invoice_list = $export->count() > 0 ? collect($export)->map(function($inv){

                return (object)[
                    'inv_no' => $inv->invno,
                    'inv_value' => number_format($inv->po_value,2,'.',''),
                    'inv_qty' => $inv->qty,
                    'inv_exfty' => $inv->expected_dt,
                    'stage' => $inv->stage,
                ];
            })->values() : [];
            $po->export_value = collect($po->invoice_list)->sum('inv_value');
            $po->inv_qty   = collect($po->invoice_list)->sum('inv_qty');
            $po->export_expected_dt   = collect($po->invoice_list)->count() > 0 ? collect($po->invoice_list)->sortByDesc('inv_exfty')->first()->inv_exfty : null;
            $po->rows = count($po->invoice_list);
            return $po;
        })->whereNotNull('export_expected_dt')->values();

        if(!empty($unit_name))
        {
            $erp_master_data = collect($erp_master_data)->where('unit',$unit_name);
            $oracle_master_data = collect($oracle_master_data)->where('unit',$unit_name);
        }
        // dd(collect($erp_master_data)->where('unit','MBM')->count(),$oracle_master_data);
        $ms_data = collect($erp_master_data)->merge($oracle_master_data)->values();

        // $ms_data = collect($erp_master_data)->values();
        $data['master_data'] = $ms_data;
        $data['total_qty']   = collect($ms_data)->sum('po_qty');
        $data['total_value'] = number_format(collect($ms_data)->sum('value'),2,'.','');
        $data['shipped_qty']   = collect($ms_data)->sum('inv_qty');
        $data['shipped_value'] = number_format(collect($ms_data)->sum('export_value'),2,'.','');
        $data['run_time']   = date('l, F d Y').' '.date('h:i A');
        $data['unit_wise'] = collect($ms_data)->groupBy('unit')->map(function($q,$unit){
            return (Object)[
                'target_qty' => collect($q)->sum('po_qty'),
                'shipped_qty' => collect($q)->sum('inv_qty')
            ];
        })->all();
        // dd($data['unit_wise']);
        return $data;
    }

    public function oraExpectedPo()
    {
        try {
            $oracleDB = oracle_db();
            return $oracleDB->table('EXPORT123_ERP_INT')
                ->leftJoin('EXPORT01B', function($q) {
                    $q->on('EXPORT01B.fno', 'EXPORT123_ERP_INT.fno')
                    ->on('EXPORT01B.invno','EXPORT123_ERP_INT.invno' )
                    ->on('EXPORT01B.invdt', 'EXPORT123_ERP_INT.invdt');
                })
                ->leftjoin('BYER_PAYMENT_PLAN','EXPORT123_ERP_INT.byr','=','BYER_PAYMENT_PLAN.buyer_name')
                ->select('EXPORT123_ERP_INT.fno','EXPORT123_ERP_INT.unit','EXPORT123_ERP_INT.bnk','EXPORT123_ERP_INT.value','EXPORT123_ERP_INT.ram','EXPORT123_ERP_INT.bsd','EXPORT123_ERP_INT.rdt',
                'EXPORT123_ERP_INT.ex_fty','EXPORT123_ERP_INT.REMRKS','EXPORT123_ERP_INT.byr','EXPORT123_ERP_INT.invno',
                DB::raw("null as stage"),'bsd','rdt',
                DB::raw("CASE
                WHEN EXPORT123_ERP_INT.invdt IS NOT NULL AND EXPORT123_ERP_INT.ex_fty IS NULL THEN 'DM'
                WHEN EXPORT123_ERP_INT.ex_fty IS NOT NULL AND EXPORT123_ERP_INT.vsl_sail IS NULL THEN 'XF'
                WHEN EXPORT123_ERP_INT.vsl_sail IS NOT NULL AND EXPORT123_ERP_INT.bsd IS NULL THEN 'XBD'
                WHEN EXPORT123_ERP_INT.bsd IS NOT NULL AND EXPORT123_ERP_INT.rdt IS NULL THEN 'SFP'
                WHEN EXPORT123_ERP_INT.bsd IS NOT NULL AND EXPORT123_ERP_INT.rdt IS NOT NULL THEN 'RIM'
                END as stage"),
                DB::raw("to_char(EXPORT123_ERP_INT.invdt,'yyyy-mm-dd') AS invdt"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
                DB::raw("to_char(EXPORT123_ERP_INT.vsl_sail + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') as exp_vsl_sail_date"),
                DB::raw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                OR EXPORT123_ERP_INT.dest = 'EGYPT'
                OR EXPORT123_ERP_INT.dest = 'LEBANON'
                OR EXPORT123_ERP_INT.dest = 'MONACO'
                OR EXPORT123_ERP_INT.dest = 'CHINA'
                OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                OR EXPORT123_ERP_INT.dest = 'UAE'
                OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                OR EXPORT123_ERP_INT.dest = 'GUAM'
                OR EXPORT123_ERP_INT.dest = 'LYBIA'
                OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                OR EXPORT123_ERP_INT.dest = 'QATAR'
                OR EXPORT123_ERP_INT.dest = 'IRAQ'
                ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                OR EXPORT123_ERP_INT.dest = 'INDIA'
                OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                OR EXPORT123_ERP_INT.dest = 'SERBIA'
                OR EXPORT123_ERP_INT.dest = 'PERU'
                OR EXPORT123_ERP_INT.dest = 'KOREA'
                OR EXPORT123_ERP_INT.dest = 'CANADA'
                ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END) as expected_dt"),
                DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(EXPORT123_ERP_INT.fno, '_'), EXPORT123_ERP_INT.invno), '_'),to_char(EXPORT123_ERP_INT.invdt,'yyyy_mm_dd')) AS fno_invno_invdt"),
                'EXPORT01B.exqty AS qty','EXPORT01B.upx',DB::raw("EXPORT01B.exqty * EXPORT01B.upx AS po_value"),'EXPORT01B.br4','EXPORT01B.febric_code','EXPORT01B.mbm_order'
                )
                ->whereNotNull('EXPORT123_ERP_INT.ex_fty')
                ->whereNotNull('EXPORT123_ERP_INT.invdt')
                ->where(function($q) use ($not_export){
                    $q->whereIn('EXPORT01B.br4',$not_export)
                    ->orWhereIn('EXPORT01B.febric_code',$not_export);
                })
                ->when($date_type == 2,function($q) use ($from_date,$to_date){
                    $q->whereRaw("(CASE WHEN EXPORT123_ERP_INT.byr = 'LVI' AND (EXPORT123_ERP_INT.dest = 'TURKEY'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PAKISTAN'
                    OR EXPORT123_ERP_INT.dest = 'BRAZIL'
                    OR EXPORT123_ERP_INT.dest = 'EGYPT'
                    OR EXPORT123_ERP_INT.dest = 'LEBANON'
                    OR EXPORT123_ERP_INT.dest = 'MONACO'
                    OR EXPORT123_ERP_INT.dest = 'CHINA'
                    OR EXPORT123_ERP_INT.dest = 'ALGERIA'
                    OR EXPORT123_ERP_INT.dest = 'UAE'
                    OR EXPORT123_ERP_INT.dest = 'SAUDI ARABIA'
                    OR EXPORT123_ERP_INT.dest = 'GUAM'
                    OR EXPORT123_ERP_INT.dest = 'LYBIA'
                    OR EXPORT123_ERP_INT.dest = 'SINGAPORE'
                    OR EXPORT123_ERP_INT.dest = 'VIETNAM'
                    OR EXPORT123_ERP_INT.dest = 'QATAR'
                    OR EXPORT123_ERP_INT.dest = 'IRAQ'
                    ) THEN to_char(EXPORT123_ERP_INT.ex_fty + 90,'yyyy-mm-dd')
                    WHEN EXPORT123_ERP_INT.byr = 'HNM' AND (EXPORT123_ERP_INT.dest = 'CHILE'
                    OR EXPORT123_ERP_INT.dest = 'TAIWAN'
                    OR EXPORT123_ERP_INT.dest = 'INDIA'
                    OR EXPORT123_ERP_INT.dest = 'PHILIPPINE'
                    OR EXPORT123_ERP_INT.dest = 'SERBIA'
                    OR EXPORT123_ERP_INT.dest = 'PERU'
                    OR EXPORT123_ERP_INT.dest = 'KOREA'
                    OR EXPORT123_ERP_INT.dest = 'CANADA'
                    ) THEN to_char(LAST_DAY(EXPORT123_ERP_INT.ex_fty + 63),'yyyy-mm-dd')
                    ELSE to_char(EXPORT123_ERP_INT.ex_fty + 10 + NUMTODSINTERVAL(BYER_PAYMENT_PLAN.ageing,'DAY'),'yyyy-mm-dd') END)  BETWEEN ? AND ?",[$from_date,$to_date]);
                })
                ->get();
        } catch (\Exception $e) {
            return [];
        }
    }

    public function unit_wise_daily_production(Request $request)
    {
        $input = $request->all();
        $unit_id = isset($input['unit_id']) ? $input['unit_id'] : null;
        $buyer_ids = isset($input['buyers']) ? $input['buyers'] : [];
        $today_date = date('Y-m-d');
        if($input['type'] == 1)
        {
            $query = collect(DB::table('pt_sewing_daily_line_targets as ps')
            ->leftJoin('hr_floor as b', 'ps.hr_floor_id', 'b.hr_floor_id')
            ->leftJoin('hr_line as c', 'ps.hr_line_id', 'c.hr_line_id')
            ->select('ps.hr_unit_id','ps.target_qty','ps.opr_id','ps.production_date','b.hr_floor_name', 'c.hr_line_name')
            ->where([['ps.hr_unit_id',$unit_id],['ps.opr_id',2],['ps.production_date',$today_date],['ps.target_qty','>',0]])
            ->orderBy('ps.hr_floor_id', 'asc')
            ->orderBy('ps.hr_line_id', 'asc')
            ->get())->groupBy('hr_floor_name')->map(function($f,$floor_no){
                $floor = (Object)[];
                $floor->floor_no = $floor_no;
                $floor->lines = collect($f)->groupBy('hr_line_name')->map(function($l,$line_no){
                    return (Object)[
                        'line_no' => $line_no,
                        'target_qty' => collect($l)->sum('target_qty')
                    ];
                })->values();
                $floor->total_qty = collect($floor->lines)->sum('target_qty');
                return $floor;
            })->values();

        }else{
            $query = collect(DB::table('daily_productions as dp')
            ->join('pt_sewing_daily_line_targets as ps', 'dp.pt_daily_line_target_id','ps.id')
            ->leftJoin('hr_floor as b', 'ps.hr_floor_id', 'b.hr_floor_id')
            ->leftJoin('hr_line as c', 'ps.hr_line_id', 'c.hr_line_id')
            ->select('dp.prod_unit_id','dp.prod_qty','dp.mr_operation_type_id','dp.prod_date','b.hr_floor_name', 'c.hr_line_name')
            ->where([['dp.prod_unit_id',$unit_id],['dp.mr_operation_type_id',2],['dp.status','Out'],['dp.prod_date',$today_date],['dp.prod_qty','>',0]])
            ->orderBy('ps.hr_floor_id', 'asc')
            ->orderBy('ps.hr_line_id', 'asc')
            ->get())->groupBy('hr_floor_name')->map(function($f,$floor_no){
                $floor = (Object)[];
                $floor->floor_no = $floor_no;
                $floor->lines = collect($f)->groupBy('hr_line_name')->map(function($l,$line_no){
                    return (Object)[
                        'line_no' => $line_no,
                        'prod_qty' => collect($l)->sum('prod_qty')
                    ];
                })->values();
                $floor->total_qty = collect($floor->lines)->sum('prod_qty');
                return $floor;
            })->values();
        }
        $data['master_data'] = $query;
        $data['total_qty']   =collect($query)->sum('total_qty');
        return response()->json($data);

    }

    // public function barChart()
    // {

    //    $monthly_orders =DB::table("mr_order_entry as a")
    //   // ->select('b.b_name as buyer',DB::raw("SUM(a.order_qty) as order_qty ") )
    //   ->select("a.order_month",'order_year','a.unit_id as unit',DB::raw("SUM(a.order_qty) as order_qty ") )
    //   // ->join('mr_buyer as b', 'a.mr_buyer_b_id', '=', 'b.b_id')
    //   // ->orderBy("created_at")
    //   ->where('a.order_year','=',date('Y'))
    //   ->groupBy(DB::raw("a.order_month","order_year","a.unit_id"))
    //   ->get();

    //    $monthly_capicity =DB::table("unit_capicity as a")
    //    ->whereIn('unit_id',[1,2,3])
    //    ->get();

    //   // return Responce::jasn($arr['monthly_order']);

    //   // dd($monthly_order);

    //   // $chartData="";
    //   // foreach ($monthly_order as $list ){
    //   //     $chartData.="['".$list->buyer."', ".$list->order_qty."],";
    //   // }

    //   // $arr['chartData']=rtrim($chartData,",");

    //   return view('merch.dashboard.index',compact('monthly_orders','monthly_capicity'));


    // }

    // public function salary_data($per_id)
    // {
    //     $data = cache_monthly_salary();
    //     $salary_data = [];

        // $now = Carbon::now();
        // retrive last 5 month salary from cache
        // for ($i=0; $i < 5 ; $i++) {
        //     $key = $now->format('Y-m');
        //     if(isset($data[$key])){
        //         $emp = $data[$key];
        //         $salary = collect($emp)->keyBy('as_id')->toArray();
        //         $salary = array_intersect_key($salary,array_flip($per_id));
        //         $collection = collect($salary);
        //         $salary_data['salary'][$key] = round($collection->sum('salary_payable')/100000);
        //         $salary_data['ot'][$key] = round($collection->sum('ot')/100000);
        //         $salary_data['category'][$key] = date('M',strtotime($key));
        //     }

        //     $now = $now->subMonth();
        // }

        // // $salary_data['salary'] = array_reverse($salary_data['salary']);
        // $salary_data['ot'] = array_reverse($salary_data['ot']);
        // $salary_data['category'] = array_reverse($salary_data['category']);

        // return $salary_data;
    // }

    public function order_bom_incomplete(Request $request)
    {

        $starDate = date('Y-m-d');
        $endDate = date('Y-m-d',strtotime("+1 month", strtotime($starDate)));

        $orders = OrderEntry::with(['bom_costing_booking.pi_details','unit'])->whereHas('bom_costing_booking')->whereBetween('pcd',[$starDate,$endDate])
        ->whereIn('unit_id',$request->units)->where('order_qty','>',0)->get();

        $bom_incomplete_orders = [];
        foreach ($orders as $order) {
            $order_data = ['order_id'=>$order->order_id,'unit_id'=>$order->unit_id,'unit_name' => $order->unit->hr_unit_short_name,'status' => 2];//status:: 1 = Complete,2=Incomplete
            if($order->mr_buyer_b_id == 49)
            {
                $bom_costing_fabric = collect($order->bom_costing_booking)->where('mr_material_category_mcat_id',1)->sortByDesc('consumption')->first();
            }else{
                $bom_costing_fabric = collect($order->bom_costing_booking)->where('mr_material_category_mcat_id',1)->whereIn('mr_cat_item_id',[23,227])->first();
            }
            // dd($bom_costing_fabric);
            if(!empty($bom_costing_fabric))
            {
            //     $bom_incomplete_orders[] = $order_data;
            // }else{


                if(collect($bom_costing_fabric->pi_details)->count() > 0)
                {
                    $order_data['status'] = 1;
                    // $bom_incomplete_orders[] = $order_data;
                // }else{
                //     $bom_costing_accessories = collect($order->bom_costing_booking)->where('mr_material_category_mcat_id',2)->whereIn('mr_cat_item_id',[26,167]);
                //     if($bom_costing_accessories->count() > 0)
                //     {
                //         foreach ($bom_costing_accessories as $bom) {
                //             if(collect($bom->pi_details)->count() == 0)
                //             {
                //                 $bom_incomplete_orders[] = $order_data;
                //             }
                //         }

                //     }
                }
            }
            $bom_incomplete_orders[] = $order_data;
        }
        $unit_bom_orders = count($bom_incomplete_orders) > 0 ? collect($bom_incomplete_orders)->groupBy('unit_id')->map(function($q,$unit_id){
            $total_order_ids = collect($q)->pluck('status','order_id')->all();
            $complete_order_ids = collect($q)->where('status',1)->pluck('order_id')->unique()->all();
            $incomplete_order_ids = collect($q)->where('status',2)->pluck('order_id')->unique()->all();
            if(count($total_order_ids) > 0){
                return [
                    'unit_id' => $unit_id,
                    'unit_name' => collect($q)->first()['unit_name'],
                    'total_order_ids' => $total_order_ids,
                    'complete_order_ids' => $complete_order_ids,
                    'incomplete_order_ids' => $incomplete_order_ids,
                ];
            }
            return null;
        })->filter()->sortBy('unit_id')->values()->all() : [];
        return response()->json($unit_bom_orders);
    }

    public function unit_bom_order_list(Request $request)
    {
        $orders = $request->orders;
        $brands = brand_by_id();
        $buyers = buyer_by_id();
        $seasons = season_by_id();
        $productType = product_type_by_id();
        $gmtType = garment_type_by_id();

        $order_list = collect(DB::table('mr_order_entry as a')
        ->select(
            'a.unit_id',
            'a.order_id',
            'a.order_code',
            'a.order_qty',
            'a.mr_buyer_b_id as b_id',
            'a.mr_brand_br_id as brand_id',
            DB::raw("DATE_FORMAT(a.order_delivery_date,'%d-%b-%y') as order_delivery_date"),
            DB::raw("DATE_FORMAT(a.pcd,'%d-%b-%y') as pcd_date"),
            'a.mr_season_se_id',
            'c.stl_no',
            'c.stl_smv as smv',
            // 'bc.cm',
            // 'a.pcd as pcd_date',
            'c.stl_id', 'c.prd_type_id', 'c.gmt_id',
            DB::raw('round((a.order_qty*c.stl_smv)/60) as sah'),'c.gender',
        )
        ->leftJoin('mr_style as c', 'a.mr_style_stl_id', 'c.stl_id')
        // ->leftJoin('mr_order_bom_other_costing as bc', 'a.order_id', '=', 'bc.mr_order_entry_order_id')
        ->whereIn('a.order_id',$orders)
        ->orderBy('a.pcd','asc')
        ->get())->map(function($q) use ($brands,$buyers,$seasons, $productType, $gmtType){
            $q->buyer = isset($buyers[$q->b_id]) ? $buyers[$q->b_id]->b_shortname : null;
            $q->brand = isset($brands[$q->brand_id]) ? $brands[$q->brand_id]->br_name : null;
            $q->season = isset($seasons[$q->mr_season_se_id]) ? $seasons[$q->mr_season_se_id]->se_name : null;
            $q->product_type = isset($productType[$q->prd_type_id]) ? $productType[$q->prd_type_id]->prd_type_name : null;
            $q->garment_type = isset($gmtType[$q->gmt_id]) ? $gmtType[$q->gmt_id]->gmt_name : null;
            return $q;
        })->values()->all();

        return response()->json($order_list);

    }

    public function bomMonitoringDetailsReport(int $order_id)
    {
        $data = [];
        $buyer = buyer_by_id();
        $item = item_by_id();

        $order = DB::table('mr_order_entry as a')
        ->leftJoin('mr_style as b', 'a.mr_style_stl_id', 'b.stl_id')
        ->leftJoin('hr_unit as c', 'a.unit_id', 'c.hr_unit_id')
        // ->leFtJoin('mr_season as d','a.mr_season_se_id' ,'d.se_id')
        ->where('a.order_qty', '>', 0)
        ->select('a.order_id', 'a.order_code', 'a.order_qty', 'a.mr_buyer_b_id', 'a.order_delivery_date','a.pcd', 'b.stl_no', 'c.hr_unit_short_name')
        ->where('a.order_id', $order_id)
        ->get();
        $ordIds = $order->pluck('order_id')->unique()->toArray();
        // Fetching ord_bom_cost_bk data
        $ord_bom_cost_bk = DB::table('mr_order_bom_costing_booking')
            ->select('mr_cat_item_id', 'order_id', 'uom', 'id as bom_cost_bk_id', 'consumption', 'extra_percent', 'garments_qty',
            'precost_req_qty', 'precost_unit_price', 'precost_value', DB::raw('CASE WHEN mr_material_category_mcat_id = "1" THEN
            "Fab" ELSE "Trims" END as main_item'), DB::raw('FORMAT(((consumption / 100) * IFNULL(extra_percent,0)) + consumption, 4)
            as unit_consumption'), 'mr_material_category_mcat_id as cat_id')
            ->whereIn('order_id', $ordIds)
            ->orderBy('mr_material_category_mcat_id', 'asc')
            ->get()
            ->groupBy('order_id');

        // Fetching booking_details data
        $booking_details = DB::table('mr_booking')
            ->select('mr_order_bom_costing_booking_id as bom_cost_bk_id', 'booking_consumption', 'mr_booking_id', 'booking_qty')
            ->whereIn('order_id', $ordIds)
            ->get()
            ->groupBy('bom_cost_bk_id');

        // Fetching pi_details and related data
        $pi_dtl = DB::table('cm_pi_details as cd')
            ->leftJoin('cm_pi_master as cm', 'cd.pi_id', 'cm.id')
            ->select('cd.pi_id', 'cd.mr_order_bom_costing_booking_id as bom_cost_bk_id', 'cd.consumption as pi_consumption', 'cd.pi_qty', 'cd.pi_value', 'cm.btb_status', 'cd.pi_unit_price', 'cd.id as pi_details_id', 'cm.contract_id', 'cm.mr_supplier_sup_id', 'cm.pi_no')
            ->whereIn('cd.order_id', $ordIds)
            ->get();

        // dd($pi_dtl);
        // Extracting relevant IDs for subsequent queries
        $piIds = $pi_dtl->pluck('pi_id')->toArray();
        $contractIds = $pi_dtl->pluck('contract_id')->unique()->toArray();
        $pi_details = $pi_dtl->groupBy('bom_cost_bk_id');
        // Fetching related contract data
        $sales_contract = DB::table('cm_sales_contract as cs')
            ->select('cs.id', 'cs.lc_contract_no', 'cf.file_no')
            ->leftJoin('cm_file as cf', 'cs.file_no_id', 'cf.id')
            ->whereIn('cs.id', $contractIds)
            ->get()
            ->keyBy('id');

        // Fetching consignment data
        $consignment = DB::table('mbmcomm.import_child as ic')
            ->select('ic.cm_pi_master_id', 'bm.lc_number', 'bm.total_amend_amount', 'im.transp_doc_no1 as bl_no')
            ->leftJoin('mbmcomm.import_master as im', 'ic.import_id', 'im.id')
            ->leftJoin('mbmcomm.btb_master as bm', 'im.btb_master_id', 'bm.id')
            ->whereIn('ic.cm_pi_master_id', $piIds)
            ->get()
            ->keyBy('cm_pi_master_id');

        // Fetching consignment item-wise data
        $consingItemWise = DB::table('mbmcomm.import_child_item_details as icid')
            ->select('icid.cm_pi_master_id', 'icid.cm_pi_details_id', DB::raw('SUM(icid.qty) AS qty'), DB::raw('SUM(icid.imp_value) AS value'))
            ->whereIn('icid.cm_pi_master_id', $piIds)
            ->groupBy('cm_pi_details_id')
            ->get()
            ->keyBy('cm_pi_details_id');

        // Fetching st_inventory data
        $st_inventory_records = DB::table('mbm_store_inventory.st_stocks')
            ->select('order_id', 'item_id', DB::raw('SUM(receive_qty) as receive_qty'), DB::raw('SUM(qty) as stock_qty'), DB::raw('SUM(receive_qty-qty) as issue_qty'))
            ->whereIn('order_id', $ordIds)
            ->groupBy('order_id', 'item_id')
            ->get();

        // Transforming the records into a keyed array
        $st_inventory = [];

        foreach ($st_inventory_records as $record) {
            $key = $record->order_id . '-' . $record->item_id;
            $st_inventory[$key] = [
                'order_id' => $record->order_id,
                'item_id' => $record->item_id,
                'receive_qty' => $record->receive_qty,
                'stock_qty' => $record->stock_qty,
                'issue_qty' => $record->issue_qty,
            ];
        }

        // Fetching the fabric inventory data for orders
        $fabInv = DB::table('mbm_store_inventory.st_inspection_fabric as f')
            ->select('f.order_id', 'gid.mr_cat_item_id as item_id', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(CASE WHEN f.act_yds > 0 THEN f.act_yds ELSE f.inv_yds END) as act_yds'), DB::raw('SUM(inv.qty) as bin_qty'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gi_child_id', 'gid.id')
            ->leftJoin('mbm_store_inventory.st_inventory as inv', 'inv.roll', '=', 'f.roll_no')
            // ->whereNull('inv.qty')
            // ->where('inv.inspection_type', 'Fabric')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');

        // Fetching the trims inventory data for orders trimsInv
        $trimsDetails = DB::table('mbm_store_inventory.st_accessories_details as f')
            ->select('f.order_id', 'gid.mr_cat_item_id as item_id', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(CASE WHEN f.qty > 0 THEN f.qty ELSE f.receive_qty END) as act_yds'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', 'gid.id')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        $trimsInv = DB::table('mbm_store_inventory.st_inventory as f')
            ->select('f.order_id', 'f.item_id', 'gid.mr_order_bom_costing_booking_id as obcb_id', DB::raw('SUM(f.qty) as bin_qty'))
            ->leftJoin('mbm_store_inventory.gate_in_details as gid', 'f.gate_in_details_id', 'gid.id')
            ->whereIn('f.order_id', $ordIds)
            ->groupBy('gid.mr_order_bom_costing_booking_id')
            ->get()
            ->keyBy('obcb_id');
        // Fetching buyer, supplier and item data
        $buyer = buyer_by_id();
        $item = item_by_id();
        $supplier = supplier_by_id();
        // Processing each order
        collect($order)->each(function ($q) use ($buyer, $item, $ord_bom_cost_bk, $booking_details, $pi_details, $consignment, $consingItemWise, $st_inventory, $sales_contract, $supplier, $fabInv, $trimsInv, $trimsDetails) {
            // Adding buyer information to the order
            $q->buyer = $buyer[$q->mr_buyer_b_id]->b_shortname ?? null;

            // Adding order BOM cost breakdown
            $q->ord_bom_cost_bk = isset($ord_bom_cost_bk[$q->order_id]) ? $ord_bom_cost_bk[$q->order_id]->groupBy('main_item') : null;

            // Processing each BOM cost breakdown item
            collect($q->ord_bom_cost_bk)->each(function ($z, $key) use ($item, $booking_details, $pi_details, $consignment, $consingItemWise, $st_inventory, $sales_contract, $supplier, $q, $fabInv, $trimsInv, $trimsDetails) {
                collect($z)->each(function ($p) use ($item, $booking_details, $pi_details, $consignment, $consingItemWise, $st_inventory, $sales_contract, $supplier, $q, $fabInv, $trimsInv, $trimsDetails) {
                    // Adding item name to the BOM cost breakdown item
                    $p->item_name = $item[$p->mr_cat_item_id]->item_name ?? null;

                    $p->unit_consumption = number_format($p->unit_consumption, 4, '.', '');
                    $p->pi_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id][0]->pi_id : null;
                    $p->pi_consumption = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->avg('pi_consumption') : null;
                    $p->pi_price = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->avg('pi_unit_price') : null;
                    $p->pi_details_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('pi_details_id')->first():'';
                    $supplier_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('mr_supplier_sup_id')->first():'';
                    $p->pi_no = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('pi_no')->first():'';
                    $p->supplier_no = $supplier_id != ''?$supplier[$supplier_id]->sup_name:'';
                    $contract_id = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->pluck('contract_id')->first():'';
                    if($contract_id != ''){
                        $p->contract_no = $sales_contract[$contract_id]->lc_contract_no??'';
                        $p->file_no = $sales_contract[$contract_id]->file_no??'';
                    }else{
                        $p->contract_no = '';
                        $p->file_no = '';
                    }
                    $p->pi_qty = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->sum('pi_qty') : 0;
                    $p->pi_value = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id]->sum('pi_value') : 0;
                    $p->pi_status = isset($pi_details[$p->bom_cost_bk_id]) ? '1' : '0';

                    $p->booking_consumption = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->avg('booking_consumption') : null;
                    $p->booking_no = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->pluck('mr_booking_id')->first() : null;
                    $p->booking_qty = isset($booking_details[$p->bom_cost_bk_id]) ? $booking_details[$p->bom_cost_bk_id]->sum('booking_qty') : 0;
                    $p->booking_status = isset($booking_details[$p->bom_cost_bk_id]) ? '1': '0';

                    $p->btb_status = isset($pi_details[$p->bom_cost_bk_id]) ? $pi_details[$p->bom_cost_bk_id][0]->btb_status : '0';
                    $p->consignment_status = isset($pi_details[$p->bom_cost_bk_id]) && isset($consignment[$p->pi_id]) ? '1' : '0';
                    $p->consignment_qty = $consingItemWise[$p->pi_details_id]->qty??0;
                    $p->consignment_value = $consingItemWise[$p->pi_details_id]->value??0;
                    $p->lc_no = $consignment[$p->pi_id]->lc_number??'';
                    $p->lc_value = $consignment[$p->pi_id]->total_amend_amount??0;
                    $p->bl_no = $consignment[$p->pi_id]->bl_no??0;


                    if($p->cat_id == 1){
                        $actYds = $fabInv[$p->bom_cost_bk_id]->act_yds??0;
                        $binYds = $fabInv[$p->bom_cost_bk_id]->bin_qty??0;
                    }else{
                        $actYds = $trimsDetails[$p->bom_cost_bk_id]->act_yds??0;
                        $binYds = $trimsInv[$p->bom_cost_bk_id]->bin_qty??0;
                    }
                    // $p->received_status = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) ? '1' : '0';
                    $p->received_status = $actYds > 0 ? '1' : '0';
                    $p->incomplete_qty = $actYds-$binYds;

                    $receiveQty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['receive_qty'])?$st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['receive_qty']:0;
                    $p->received_qty = $receiveQty+$p->incomplete_qty;
                    $p->gate_in_qty = $actYds;
                    $p->stock_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['stock_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['stock_qty']):0;
                    $p->issue_qty = isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]) && isset($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_qty'])?round($st_inventory[$q->order_id.'-'.$p->mr_cat_item_id]['issue_qty']):0;
                    if($p->received_qty > 0 && $p->pi_qty > 0){
                        $p->receive_percentage = number_format(($p->received_qty / $p->pi_qty) * 100, 2, '.', '');
                    }else{
                        $p->receive_percentage = 0;
                    }
                    return $p;
                });
            });

            return $q;
        });

        $data = $order[0];
        // dd($data);
        return response()->json($data);
    }


    public function poShipmentDateFailedList()
    {
        $currentMonthStart            = new DateTime('first day of this month');
        $sixMonthsAgoStart          = new DateTime('first day of -12 months');
        $toDate   = date('Y-m-d');
        $fromDate = $sixMonthsAgoStart->format('Y-m-d');

        $months = [];
        $current_date = $fromDate;
        while (strtotime($current_date) <= strtotime($toDate)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m',strtotime($start_of_month)) == date('Y-m') ? date('Y-m-d') : date('Y-m-t', strtotime($current_date));    // End of the month
            $month_year = date('M-Y',strtotime($start_of_month));
            $month_name = date('F',strtotime($start_of_month));
            $short_name = date('M-y',strtotime($start_of_month));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month_year' => $month_year,
                'month_name' => $month_name,
                'short_name' => $short_name,
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        $order_list = DB::table('mr_order_entry as o')
        ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
        ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->join('hr_unit as u','o.unit_id','u.hr_unit_id')
        ->join('mr_buyer as b', 'o.mr_buyer_b_id','b.b_id')
        ->join('mr_brand as br', 'o.mr_brand_br_id', 'br.br_id')
        ->leftJoin('mr_purchase_order as x','o.order_id','x.mr_order_entry_order_id')
        ->selectRaw("u.hr_unit_short_name as unit,
        o.order_id as id,'order' as subject,
        o.order_code,
        o.lsa_status,
        s.stl_no,
        b.b_shortname as b_name,
        b.b_id,
        br.br_name,
        o.order_qty as qty,
        CASE WHEN o.lsa_status = 'LSA' THEN  REPLACE(FORMAT((boc.agent_fob - (boc.agent_fob * 0.03)),2),',','') ELSE boc.agent_fob END selling_fob,
        REPLACE(FORMAT(o.order_qty * (CASE WHEN o.lsa_status = 'LSA' THEN (boc.agent_fob - (boc.agent_fob * 0.03)) ELSE boc.agent_fob END),2),',','') as value,
        o.order_delivery_date as ex_fty_dt,
        DATE_FORMAT(o.order_delivery_date, '%b-%Y') as month_year,
        b.ageing as buyer_ageing,null as cnt_name,null as clr_name")
        ->whereRaw("(DATE_ADD(o.order_delivery_date, INTERVAL 1 DAY)) BETWEEN ? AND ?",[$fromDate,$toDate])
        ->where([['o.order_qty', '>', 0],['o.sample_courier_document','<>',1],['o.is_closed','<>',1]])
        ->whereIn('o.order_type', [1,2,3,5,7])
        ->whereNull('x.po_id')
        ->get();

        $po_list = DB::table('mr_purchase_order as po')
        ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id') // Corrected table name
        ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->leftJoin('hr_unit as u', 'o.unit_id', 'u.hr_unit_id')
        ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
        ->leftJoin('mr_material_color as cl', 'po.clr_id', 'cl.clr_id')
        ->leftJoin('mr_brand as br', 'o.mr_brand_br_id', 'br.br_id')
        ->join('cm_sales_contract as sc', 'o.sales_contract_id','sc.id')
        ->selectRaw(
            "u.hr_unit_short_name as unit,
            o.order_code,'po' as subject,
            s.stl_no,
            b.b_shortname as b_name,
            b.b_id,
            po.po_id as id,
            po.po_no,
            po.po_qty as qty,po.export_status,po.sample_courier_document,po.is_closed,
            CASE WHEN o.lsa_status = 'LSA' THEN  REPLACE(FORMAT((po.selling_fob - (po.selling_fob * 0.03)),2),',','') ELSE po.selling_fob END selling_fob,
            REPLACE(FORMAT(po.po_qty * (CASE WHEN o.lsa_status = 'LSA' THEN (po.selling_fob - (po.selling_fob * 0.03)) ELSE po.selling_fob END),2),',','') as value,
            po.po_ex_fty as ex_fty_dt,
            DATE_FORMAT( po.po_ex_fty, '%b-%Y') as month_year,
            br.br_name,o.lsa_status,
            c.cnt_name,
            (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(CONCAT(cl.clr_name, ' (',cl.clr_addt_name),')') ELSE cl.clr_name END) as clr_name,null as invoice_no,null as invoice_ex_factory_date"
        )
        ->where([['po.po_qty','>',0],['po.is_closed','<>',1],['po.sample_courier_document','<>',1],['po.close_type','<>',1]])
        ->whereIn('o.order_type',[1,5,7,9,10])
        ->whereRaw("DATE_ADD(po.po_ex_fty,INTERVAL 1 DAY) BETWEEN ? AND ?", [$fromDate, $toDate])
        ->whereNotExists(function($query) {
            $query->select(DB::raw(1))
                ->from('mbmcomm.export_child_po_info as ecpi')
                ->whereColumn('ecpi.mr_purchase_order_id', 'po.po_id')
                ->where('ecpi.export_master_id', '<>',0);
        })
        ->get();
        $po_with_invoice_list = DB::table('mr_purchase_order as po')
        ->join('mbmcomm.export_child_po_info as epo','po.po_id','epo.mr_purchase_order_id')
        ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
        ->leftJoin('mr_order_entry as o', 'po.mr_order_entry_order_id', 'o.order_id') // Corrected table name
        ->leftJoin('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        ->leftJoin('mr_buyer as b', 'o.mr_buyer_b_id', 'b.b_id')
        ->leftJoin('hr_unit as u', 'o.unit_id', 'u.hr_unit_id')
        ->leftJoin('mr_country as c', 'po.po_delivery_country', 'c.cnt_id')
        ->leftJoin('mr_material_color as cl', 'po.clr_id', 'cl.clr_id')
        ->leftJoin('mr_brand as br', 'o.mr_brand_br_id', 'br.br_id')
        ->selectRaw(
            "u.hr_unit_short_name as unit,
            o.order_code,'po' as subject,
            s.stl_no,
            b.b_shortname as b_name,
            b.b_id,
            po.po_id as id,
            po.po_no,
            po.po_qty as qty,po.export_status,po.sample_courier_document,po.is_closed,
            CASE WHEN o.lsa_status = 'LSA' THEN  REPLACE(FORMAT((po.selling_fob - (po.selling_fob * 0.03)),2),',','') ELSE po.selling_fob END selling_fob,
            REPLACE(FORMAT(po.po_qty * (CASE WHEN o.lsa_status = 'LSA' THEN (po.selling_fob - (po.selling_fob * 0.03)) ELSE po.selling_fob END),2),',','') as value,
            po.po_ex_fty as ex_fty_dt,
            DATE_FORMAT( po.po_ex_fty, '%b-%Y') as month_year,
            br.br_name,o.lsa_status,
            c.cnt_name,
            (CASE WHEN cl.clr_addt_name IS NOT NULL THEN CONCAT(CONCAT(cl.clr_name, ' (',cl.clr_addt_name),')') ELSE cl.clr_name END) as clr_name,
            e.invoice_no,e.ex_factory_date as invoice_ex_factory_date"
        )
        ->where([['po.po_qty','>',0],['po.is_closed','<>',1],['po.sample_courier_document','<>',1],['po.close_type','<>',1]])
        ->whereRaw("(epo.inv_qty - IFNULL(epo.transfer_qty,0)) > 0")
        ->whereIn('o.order_type',[1,5,7,9,10])
       ->where(function($q){
            $q->where(function($q2){
                $q2->where('e.is_hub',1)
                ->whereNull('e.hub_ex_factory_date');
            })
            ->orWhere(function($q2){
                $q2->where('e.is_hub','<>',1)
                ->whereNull('e.ex_factory_date');
            });
        })
        ->whereRaw("DATE_ADD(po.po_ex_fty,INTERVAL 1 DAY) BETWEEN ? AND ?", [$fromDate, $toDate])
        ->get();

        $po_list = collect($po_list)->merge($po_with_invoice_list);

        $po_ids = $po_list->pluck('id')->all();

        $challan_po_list = DB::table('mbm_production.pr_challan_child')
        ->whereIn('po_id',$po_ids)
        ->pluck('po_id')
        ->toArray();

        $buyers = array_values(array_unique(array_merge(
            $order_list->pluck('b_name')->unique()->all(),
            $po_list->pluck('b_name')->unique()->all()
        )));
        $order_list = $order_list->groupBy(['b_name','month_year'])->toArray();
        $po_list = $po_list->groupBy(['b_name','month_year'])->toArray();
        $buyer_Data = [];
        foreach ($buyers as $key => $bname) {
            $buyer = [
                'b_name' => $bname,
                'months' => [],
                'total_order' => 0,
                'total_po' => 0,
            ];
            foreach ($months as $m => $month) {
                $buyer['months'][$month['month_year']] = [
                    'order_list' => $order_list[$bname][$month['month_year']] ?? [],
                    'po_list' => $po_list[$bname][$month['month_year']] ?? []
                ];
                $buyer['total_order'] += count($buyer['months'][$month['month_year']]['order_list']);
                $buyer['total_po'] += count($buyer['months'][$month['month_year']]['po_list']);
            }
            if($buyer['total_order'] >0 || $buyer['total_po'] > 0)
            {
                $buyer_Data[] = $buyer;
            }
        }
        $data['buyers'] = $buyer_Data;
        $data['months'] = $months;
        $data['challan_po_list'] = $challan_po_list;
        $data['from_date'] = date('d-M-Y',strtotime($fromDate));
        $data['to_date'] = date('d-M-Y',strtotime($toDate));
        return response()->json($data);
    }

    public function orderPoClosed(Request $request)
    {
        $data['status'] = 'error';
        try {
            $commonData = [
                'is_closed' => 1,
                'closed_by' => auth()->user()->id,
                'closing_date' => date('Y-m-d')
            ];
            if ($request->subject !== 'order') {
                $commonData['close_type'] = 1;
            }
            $table = $request->subject === 'order' ? 'mr_order_entry' : 'mr_purchase_order';
            $idField = $request->subject === 'order' ? 'order_id' : 'po_id';
            $closed = DB::table($table)
                ->where($idField, $request->id)
                ->update($commonData);
            $data = [
                'status' => $closed ? 'success' : 'error',
                'message' => $closed ? 'Closed successfully' : 'Failed to close!'
            ];
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }
    public function orderPoDateUpdate(Request $request)
    {
        $data['status'] = 'error';
        try {
            if($request->subject == 'order')
            {
                 $updated = OrderEntry::findOrFail($request->id)->update(['order_delivery_date' => $request->date]);
            }else{
                 $updated = PurchaseOrder::findOrFail($request->id)->update(['po_ex_fty' => $request->date]);
            }
            // $commonData = [($request->subject === 'order' ? 'order_delivery_date' : 'po_ex_fty') => $request->date];
            // $table = $request->subject === 'order' ? 'mr_order_entry' : 'mr_purchase_order';
            // $idField = $request->subject === 'order' ? 'order_id' : 'po_id';
            // $updated = DB::table($table)
            //     ->where($idField, $request->id)
            //     ->update($commonData);
            $data = [
                'status' => $updated ? 'success' : 'error',
                'message' => $updated ? 'Updated successfully' : 'Failed to update!'
            ];
        } catch (\Throwable $th) {
            $data['message'] = $th->getMessage();
        }
        return response()->json($data);
    }

    public function buyerPaymentOverdue()
    {
        $erp_overdue_po = DB::table('mbmcomm.export_child_po_info as epo')
                ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
                ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
                ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->join('cm_file as f', 'e.file_id', '=', 'f.id')
                ->join('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
                ->join('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
                ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
                ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
                ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
                ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
                ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.id','e.invoice_no as invno',
                'e.invoice_date as invdt','mr_buyer.b_shortname as buyer','mr_buyer.b_id',
                DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),'e.ex_factory_date as exp_fty_date','e.bl_date as bl_date',
                'e.bank_sub_date as bsd','po.po_no','epo.unit_price',
                'epo.inv_qty as qty','epo.value as po_value','o.order_code','st.stl_no','des.cnt_name',
                DB::raw("DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mr_buyer.ageing,0)) DAY) as expected_dt"),

                )
                ->whereNotNull('e.bl_date')
                ->where('e.dad_status',2)
                ->whereIn('e.lc_type',[1,2])
                ->where([['po.is_closed','<>',1],['po.close_type','<>',1],['po.sample_courier_document','<>',1]])
                ->whereRaw("DATE_ADD(e.bl_date, INTERVAL (7+COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mr_buyer.ageing,0)) DAY) BETWEEN ? AND ?",['2023-01-01',date('Y-m-d')])
                ->get();

            $data = $erp_overdue_po->where('b_id','<>',174)->groupBy('b_id')->map(function($q){
                $bdata = $q->first();
                $buyer = (Object)[];
                $buyer->b_name = $bdata->buyer;
                $buyer->invoices = $q->groupBy('invno')->map(function($i){
                    $invData = $i->first();
                    $invoice = (Object)[];
                    $invoice->fno = $invData->fno;
                    $invoice->unit_name= $invData->unit_name;
                    $invoice->id = $invData->id;
                    $invoice->invno = $invData->invno;
                    $invoice->invdt = $invData->invdt;
                    $invoice->b_name = $invData->buyer;
                    $invoice->bnk = $invData->bnk;
                    $invoice->value = $invData->value;
                    $invoice->exp_fty_date = $invData->exp_fty_date;
                    $invoice->bl_date = $invData->bl_date;
                    $invoice->bsd = $invData->bsd;
                    $invoice->cnt_name = $invData->cnt_name;
                    $invoice->expected_dt = $invData->expected_dt;
                    $invoice->po_list = $i->map(function($p){
                        return collect($p)->only(['po_no','unit_price','qty','po_value','order_code','stl_no'])->all();
                    })->values()->all();
                    $startDate = $invoice->expected_dt;
                    $endDate = date('Y-m-d');
                    $date1 = new DateTime($startDate);
                    $date2 = new DateTime($endDate);
                    $invoice->overdue_days  = $date2->diff($date1)->format('%a');
                    return $invoice;

                })->values()->all();
                $buyer->total_value = number_format(collect($buyer->invoices)->sum('value'),2,'.','');
                return $buyer;
            })->sortByDesc('total_value')->values()->all();
        // $erp_overdue_po = DB::table('mbmcomm.export_child_po_info as epo')
        //             ->join('mr_purchase_order as po','epo.mr_purchase_order_id','po.po_id')
        //             ->join('mr_order_entry as o','po.mr_order_entry_order_id','o.order_id')
        //             ->join('mr_style as st','o.mr_style_stl_id','st.stl_id')
        //             ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
        //             ->join('cm_file as f', 'e.file_id', '=', 'f.id')
        //             ->join('hr_unit as h', 'f.hr_unit', '=', 'h.hr_unit_id')
        //             ->join('mr_buyer', 'e.buyer_id', '=', 'mr_buyer.b_id')
        //             ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
        //             ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
        //             ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
        //             ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
        //             ->leftJoin('mr_country as des', 'e.country_id', '=', 'des.cnt_id')

        //             ->select( 'f.file_no as fno','h.hr_unit_short_name as unit_name','e.id','e.invoice_no as invno',
        //             'e.invoice_date as invdt','mr_buyer.b_shortname as buyer','mr_buyer.b_id','e.statement_date',
        //             DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
        //             DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),'e.ex_factory_date as exp_fty_date','e.bl_date as bl_date',
        //             'e.bank_sub_date as bsd','po.po_no','epo.unit_price',
        //             'epo.inv_qty as qty','epo.value as po_value','o.order_code','st.stl_no','des.cnt_name',
        //             DB::raw("(CASE
        //             WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
        //             WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
        //             'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
        //             WHEN mr_buyer.b_shortname = 'H&M' AND  des.cnt_name IN  ('Chile','Taiwan','India','Philippines','Serbia','Peru','Korea','Canada') THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
        //             ELSE DATE_ADD(e.bl_date, INTERVAL (mr_buyer.ageing) DAY) END) as expected_dt"),

        //             )
        //             ->whereNotNull('e.bl_date')
        //             ->where('e.dad_status',2)
        //             ->whereIn('e.lc_type',[1,2])
        //             ->whereRaw("(CASE WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN DATE_ADD(e.bl_date,INTERVAL 7 DAY)
        //             WHEN mr_buyer.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
        //             'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 97 DAY)
        //             WHEN mr_buyer.b_shortname = 'H&M' AND  des.cnt_name IN  ('Chile','Taiwan','India','Philippines','Serbia','Peru','Korea','Canada') THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 70 DAY))
        //             ELSE DATE_ADD(e.bl_date, INTERVAL (7+mr_buyer.ageing) DAY) END) BETWEEN ? AND ?",['2023-01-01',$to_date])
        //             ->get();
        // $data = $erp_overdue_po->groupBy('b_id')->map(function($q){
        //     $bdata = $q->first();
        //     $buyer = (Object)[];
        //     $buyer->b_name = $bdata->buyer;
        //     $buyer->invoices = $q->groupBy('invno')->map(function($i){
        //         $invData = $i->first();
        //         $invoice = (Object)[];
        //         $invoice->fno = $invData->fno;
        //         $invoice->unit_name= $invData->unit_name;
        //         $invoice->id = $invData->id;
        //         $invoice->invno = $invData->invno;
        //         $invoice->invdt = $invData->invdt;
        //         $invoice->b_name = $invData->buyer;
        //         $invoice->bnk = $invData->bnk;
        //         $invoice->value = $invData->value;
        //         $invoice->exp_fty_date = $invData->exp_fty_date;
        //         $invoice->bl_date = $invData->bl_date;
        //         $invoice->bsd = $invData->bsd;
        //         $invoice->cnt_name = $invData->cnt_name;
        //         $invoice->expected_dt = $invData->expected_dt;
        //         $invoice->statement_date = $invData->statement_date;
        //         $invoice->po_list = $i->map(function($p){
        //             return collect($p)->only(['po_no','unit_price','qty','po_value','order_code','stl_no'])->all();
        //         })->values()->all();
        //         $startDate = $invoice->expected_dt;
        //         $endDate = date('Y-m-d');
        //         $date1 = new DateTime($startDate);
        //         $date2 = new DateTime($endDate);
        //         $invoice->overdue_days  = $date2->diff($date1)->format('%a');
        //         return $invoice;

        //     })->values()->all();
        //     $buyer->total_value = collect($buyer->invoices)->sum('value');
        //     return $buyer;
        // })->sortByDesc('total_value')->values()->all();
        return response()->json($data);
    }
    private function getBankPaymentData($conditionType, $from_date, $to_date) {
        $query = DB::table('mbmcomm.cm_bank_acceptance_imp as ba')
            ->join('mbmcomm.btb_master as b', 'ba.btb_master_id', 'b.id')
            ->join('mbmcomm.import_master as m', 'ba.id', 'm.cm_bank_acpt_id')
            ->leftJoin('currencies as c', 'b.lc_currency', 'c.id')
            ->selectRaw("ba.id, b.lc_number as lc_no, ba.value, ba.acceptance_date,ba.days, ba.due_date, ba.supplier_due_date,
                (ba.acceptance_date + INTERVAL COALESCE(ba.days, 0) DAY) as payment_date,DATE_FORMAT((ba.acceptance_date + INTERVAL COALESCE(ba.days, 0) DAY),'%b-%y') as payment_month,
                 ba.dad_date as paid_date,DATE_FORMAT(ba.dad_date,'%b-%y') as paid_month,ba.exchange_rate, ba.days_of_int, ba.interest_rate, ba.interest_amount, ba.dad_amount as paid_amount,ba.value,
                b.file_id, b.bank_id, b.mr_supplier_id, c.currency_name as currency,
                GROUP_CONCAT(m.transp_doc_no1 SEPARATOR ', ') as bl_no")
            ->groupBy('ba.id');
        if ($conditionType == 'payable') {
            $query->whereNotNull('ba.acceptance_date')
                ->whereNull('ba.dad_date')
                ->whereRaw("ba.acceptance_date + INTERVAL COALESCE(ba.days, 0) DAY BETWEEN ? AND ?", [$from_date, $to_date]);
        } elseif ($conditionType == 'paid') {
            $query->whereNotNull('ba.dad_date')
                ->whereBetween("ba.dad_date",[$from_date, $to_date]);
        }
        return $query->get();
    }


    public function receivable_and_payable_monitoring()
    {
        $from_date = date('Y-m-01');
        $current_date = $from_date;
        $to_date = date('Y-m-t',strtotime($from_date. ' +3 months -1 day'));


        $banks     = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $files     = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
        $units     = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $suppliers = DB::table('mr_supplier')->where('status', 1)->pluck('sup_name','sup_id')->toArray();

        $order_data = DB::table('mr_order_entry as o')
            ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
            ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
            ->leftJoin('mr_purchase_order as x','o.order_id','x.mr_order_entry_order_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->selectRaw("o.unit_id, u.hr_unit_short_name as unit, o.mr_style_stl_id as stl_id, s.stl_no, o.order_qty,o.order_qty as actual_po_qty,
                mb.b_id,boc.agent_fob as selling_fob,
                DATE_FORMAT(o.order_delivery_date, '%Y-%m') as po_ex_month,
                mb.b_shortname as buyer,o.order_code,o.order_id,
                REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as value, REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as po_value,
                o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,
                (DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) as expected_dt,
                DATE_FORMAT((DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)),'%b-%y') as expected_month
                ")
            ->whereRaw("(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) BETWEEN ? AND ?",[$from_date,$to_date])
            ->where([['o.order_qty', '>', 0],['o.sample_courier_document','<>',1]])
            ->whereIn('o.order_type', [1,3])
            ->whereNull('x.po_id')
            ->get()->groupBy('expected_month');

        $months = [];
        while (strtotime($current_date) <= strtotime($to_date)) {
            $start_of_month = date('Y-m-01', strtotime($current_date)); // Start of the month
            $end_of_month = date('Y-m-t', strtotime($current_date));    // End of the month
            $month = date('M-y',strtotime($start_of_month));
            $months[] = [
                'start' => $start_of_month,
                'end' => $end_of_month,
                'month' => $month,
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        $bank_payables = collect($this->getBankPaymentData('payable', $from_date, $to_date))->groupBy('bank_id')->map(function($q,$b_id)  use ($banks,$files,$units,$suppliers){
            return  collect($q)->groupBy('payment_month')->map(function($m) use ($banks,$files,$units,$suppliers){
                return [
                    'invoices' => collect($m)->map(function($b) use ($banks,$files,$units,$suppliers){
                        $b->supplier = $suppliers[$b->mr_supplier_id] ?? null;
                        $b->bank = $banks[$b->bank_id] ?? null;
                        $b->file_no = $files[$b->file_id]->file_no ?? null;
                        $b->unit = $units[$files[$b->file_id]->hr_unit] ?? null;
                        return collect($b)->all();
                    })->values()->all(),
                    'total_value' => collect($m)->sum('value'),
                ];
            });
        });


        $without_bank_month_wise_not_yet_ship_stage_data = [];
        $bank_month_wise_not_yet_ship_stage_data = [];
        $bank_month_wise_confirm_stage_data = [];
        foreach ($months as $key => $month) {

            $master_data = DB::table('mr_purchase_order as x')
            ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
            ->leftJoin('mr_style as s','o.mr_style_stl_id','s.stl_id')
            ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
            ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
            ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
            ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
            ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id,s.stl_no, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ex_factory_date,epo.inv_qty,epo.unit_price,
            DATE_FORMAT(x.po_ex_fty, '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,x.sample_courier_document,
            (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,
            mb.b_shortname as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
            REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,x.po_ex_fty,x.export_status,
            (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
            'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
            WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
            WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
            ELSE mb.ageing END) as buyer_ageing,
            (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt,
                (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.ex_factory_date
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as invoice_expected_dt,
                (CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL 90 DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(e.bl_date,INTERVAL 63 DAY))
                ELSE DATE_ADD(e.bl_date, INTERVAL (mb.ageing) DAY) END) as bl_expected_dt
                ")
                ->whereIn('o.order_type', [1,3])
                ->whereRaw("(CASE
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN x.po_ex_fty
                WHEN mb.b_shortname = 'LEVIS' AND (
                des.cnt_name = 'Turkey'
                OR des.cnt_name = 'Pakistan'
                OR des.cnt_name = 'Brazil'
                OR des.cnt_name = 'BRASIL'
                OR des.cnt_name = 'Egypt'
                OR des.cnt_name = 'Lebanon'
                OR des.cnt_name = 'Monaco'
                OR des.cnt_name = 'China'
                OR des.cnt_name = 'Algeria'
                OR des.cnt_name = 'United Arab Emirates'
                OR des.cnt_name = 'Saudi Arabia'
                OR des.cnt_name = 'Guam'
                OR des.cnt_name = 'Libya'
                OR des.cnt_name = 'Singapore'
                OR des.cnt_name = 'Vietnam'
                OR des.cnt_name = 'Qatar'
                OR des.cnt_name = 'Iraq') THEN DATE_ADD(x.po_ex_fty,INTERVAL (10 + 90) DAY)
                WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name <> 'India' THEN DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY)
                WHEN mb.b_shortname = 'H&M' AND (des.cnt_name = 'Chile'
                OR des.cnt_name = 'Taiwan'
                OR des.cnt_name = 'India'
                OR des.cnt_name = 'Philippines'
                OR des.cnt_name = 'Serbia'
                OR des.cnt_name = 'Peru'
                OR des.cnt_name = 'Korea'
                OR des.cnt_name = 'Canada'
                ) THEN LAST_DAY(DATE_ADD(x.po_ex_fty,INTERVAL (10 + 63) DAY))
                ELSE DATE_ADD(x.po_ex_fty, INTERVAL (10 + mb.ageing) DAY) END) BETWEEN ? AND ?",[$month['start'],$month['end']])

            ->orderBy('x.po_ex_fty','asc')
            ->get();

            $orderIds = collect($master_data)->pluck('order_id')->unique()->all();

            $order_sales_contracts = DB::table('cm_sales_contract_order as o')
                ->join('cm_sales_contract_amend as a','o.cm_sales_contract_amend_id','a.id')
                ->join('cm_sales_contract as s','o.cm_sales_contract_id','s.id')
                ->selectRaw("o.mr_order_entry_order_id as order_id,s.file_no_id as file_id,s.lc_open_bank_id as bank_id,s.lc_contract_no")
                ->whereIn('o.mr_order_entry_order_id',$orderIds)
                ->orderByDesc('o.id')
                ->get()->groupBy('order_id')->toArray();

            $data['master_data'] = collect($master_data)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units, $month){
                $po = $q->first();
                $contract_no = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->lc_contract_no : null;
                $file_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->file_id : null;
                $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
                $bank_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->bank_id : null;
                $po_data = (Object)[];
                $po_data->po_id = $po->po_id;
                $po_data->unit_id = $po->unit_id;
                $po_data->po_ex_month = $po->po_ex_month;
                $po_data->stl_id = $po->stl_id;
                $po_data->b_id = $po->b_id;
                $po_data->cnt_id = $po->cnt_id;
                $po_data->buyer = $po->buyer;
                $po_data->order_code = $po->order_code;
                $po_data->stl_no = $po->stl_no;
                $po_data->order_qty = $po->order_qty;
                $po_data->po_no = $po->po_no;
                $po_data->order_id = $po->order_id;
                $po_data->cnt_name = $po->cnt_name;
                $po_data->po_ex_fty = $po->po_ex_fty;
                $po_data->buyer_ageing = $po->buyer_ageing;
                $po_data->sample_courier_document = $po->sample_courier_document;

                $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
                $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : null;
                $po_data->unit = $units[$po_data->unit_id] ?? null;
                $po_data->contract_no = $contract_no;
                $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

                $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
                $po_data->qty = $po->po_qty; // po qty
                $po_data->po_qty = $po->export_master_id != 0 ? $po->inv_qty : 0; // export qty
                $po_data->expected_dt = $po->expected_dt;


                $po_data->total_invoice_qty = $po->total_invoice_qty;
                $po_data->invoice_value = $po->invoice_value;


                // $max_inv_qty = $q->where('export_master_id','<>',0)->max('inv_qty');

                if(collect($q)->where('export_master_id','>',0)->count() > 0 && count($q) > 1)
                {
                    $invoice = collect($q)->where('export_master_id','>',0)->sortByDesc('inv_qty')->first() ?? null;
                    if($invoice)
                    {
                        $po_data->bl_expected_dt = collect($q)->whereBetween('bl_expected_dt',[$month['start'],$month['end']])->first()->bl_expected_dt ?? $invoice->bl_expected_dt;
                        $po_data->invoice_expected_dt = collect($q)->whereBetween('invoice_expected_dt',[$month['start'],$month['end']])->first()->invoice_expected_dt ?? $invoice->invoice_expected_dt;
                        $po_data->selling_fob = $invoice->unit_price;
                        $po_data->po_qty = $q->sum('inv_qty');
                        $po_data->expected_dt = $invoice->expected_dt;
                        $po_data->invoice_ex_fty = collect($q)->whereBetween('invoice_expected_dt',[$month['start'],$month['end']])->first()->ex_factory_date ?? $invoice->ex_factory_date;
                        $po_data->bl_date = collect($q)->whereBetween('bl_expected_dt',[$month['start'],$month['end']])->first()->bl_date ?? $invoice->bl_date;
                        $po_data->rdt = collect($q)->whereBetween('bl_expected_dt',[$month['start'],$month['end']])->first()->rdt ?? $invoice->rdt;
                        $po_data->rim_value = collect($q)->whereBetween('bl_expected_dt',[$month['start'],$month['end']])->first()->rim_value ?? $invoice->rim_value;
                    }
                    $dad_invoice = collect($q)->where('dad_status',1)->count();
                    if($dad_invoice == count($q))
                    {
                        $po_data->status = 'Received';
                        $po_data->sorting_no = 4;
                        $po_data->bg = '#e5ffe5';
                    }else{
                        $po_data->status = 'Partial Received';
                        $po_data->sorting_no = 3;
                        $po_data->bg = '#fffde5';
                    }
                    $po_data->invoice_no = implode(', ',$q->pluck('invoice_no')->all());
                }else{
                    $po_data->bl_expected_dt = $po->bl_expected_dt;
                    $po_data->invoice_expected_dt = $po->invoice_expected_dt;
                    $po_data->invoice_ex_fty = $po->ex_factory_date;
                    $po_data->bl_date = $po->bl_date;
                    $po_data->rdt = $po->rdt;
                    $po_data->rim_value = $po->rim_value;
                    $po_data->invoice_no = $po->invoice_no;
                }
                $po_data->export_status = $q->where('export_master_id','<>',0)->count() > 0 ? 1 : 2;
                if($po_data->export_status == 1)
                {
                    if(empty($po_data->bl_expected_dt) && empty($po_data->invoice_expected_dt))
                    {
                        $po_data->export_status = 2;
                    }
                }

                if($po_data->rdt)
                {
                    $po_data->status = 'Received';
                    $po_data->sorting_no = 4;
                    $po_data->bg = '#e5ffe5';
                }else{
                    $po_data->status = 'Receivable';
                    $po_data->sorting_no = 1;
                    $po_data->bg = '#fff';
                }

                if((float)$po_data->rim_value > 0){
                    $po_data->receivable_status = 'received';
                }else{
                    $po_data->receivable_status = 'not_receive';
                }
                if($po_data->rdt != null && $po_data->rdt != ''){
                    $receiveMon = $po_data->rdt;
                }else if($po_data->bl_expected_dt != null && $po_data->bl_expected_dt != ''){
                    $receiveMon = $po_data->bl_expected_dt;
                }else if($po_data->invoice_expected_dt != null && $po_data->invoice_expected_dt != ''){
                    $receiveMon = $po_data->invoice_expected_dt;
                }else{
                    $receiveMon = $po_data->expected_dt??$po_data->po_ex_fty;
                }
                $po_data->receive_month_sl = strtotime(date('Y-m', strtotime($receiveMon)));
                $po_data->receive_month = date('Y-M', strtotime($receiveMon));
                $po_data->value = number_format($po_data->selling_fob * $po_data->po_qty,2,'.',''); // export value
                $po_data->po_value = number_format($po_data->selling_fob * $po_data->qty,2,'.','');
                $po_data->table_sl = 1;
                $po_data->po_month_status = 'current'; // 0 current month
                if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) > strtotime(date('Y-m-d', strtotime($month['end'])))){
                    $po_data->po_month_status = 'next';  // 2 next month
                    $po_data->table_sl = 3;
                }else if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) < strtotime(date('Y-m-d', strtotime($month['start'])))){
                    $po_data->po_month_status = 'previous';  // 1 previous month
                    $po_data->table_sl = 2;
                }
                $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
                $po_data->short_qty = 0;
                $po_data->short_value = 0;
                $po_data->excess_qty = 0;
                $po_data->excess_value = 0;
                $po_data->ship_status = 'regular';
                $po_data->actual_po_qty = $po_data->qty;
                if($po_data->check_qty > 0){
                    $po_data->short_qty = $po_data->check_qty;
                    $po_data->short_value = number_format($po_data->short_qty*$po_data->selling_fob,2,'.','');
                    $po_data->table_sl = 0;
                }else{
                    $po_data->excess_qty = abs($po_data->check_qty);
                    $po_data->excess_value = number_format($po_data->excess_qty*$po_data->selling_fob,2,'.','');
                    $po_data->table_sl = 0;
                }
                return $po_data;
            })->sortBy('sorting_no')->values();

            $exportPo = collect($data['master_data'])->whereBetween('invoice_expected_dt', [$month['start'],$month['end']]);
            $remainingPoData = collect($data['master_data'])->where('sample_courier_document','<>',1)->where('export_status', 2)->whereBetween('expected_dt',[$month['start'],$month['end']]);
            $invCurrentData = collect($exportPo)->whereNull('bl_expected_dt');
            $blPo = collect($exportPo)->whereBetween('bl_expected_dt', [$month['start'],$month['end']]);
            $blCurrentData = collect($blPo)->whereNull('rdt');

            if(count($invCurrentData) > 0){
                $invCurrentData = collect($invCurrentData)->map(function($q){
                    $q->stage_status = 'Invoice';
                    return $q;
                });

            }
            if(count($blCurrentData) > 0){
                $blCurrentData = collect($blCurrentData)->map(function($q){
                    $q->stage_status = 'BL';
                    return $q;
                });
            }

            $invoiceBlStageData = count($blCurrentData) > 0
                ? array_merge($invCurrentData->toArray(), $blCurrentData->toArray())
                : $invCurrentData->toArray();

            $bank_month_wise_confirm_stage_data[$month['month']] =  collect($invoiceBlStageData)->whereNotNull('bank')->groupBy('bank')->all();

            $notYetShip = collect($remainingPoData)->where('po_month_status', 'current');

            $bank_month_wise_not_yet_ship_stage_data[$month['month']] =  collect($notYetShip)->whereNotNull('bank')->groupBy('bank')->all();

            $without_bank_month_wise_not_yet_ship_stage_data[$month['month']]['po_data'] = [];
            $without_bank_month_wise_not_yet_ship_stage_data[$month['month']]['po_value'] = 0;
            if(collect($notYetShip)->whereNull('bank')->count() > 0)
            {
                $without_bank_month_wise_not_yet_ship_stage_data[$month['month']]['po_data'] = collect($notYetShip)->whereNull('bank')->values()->all();
                $without_bank_month_wise_not_yet_ship_stage_data[$month['month']]['po_value'] = collect($notYetShip)->whereNull('bank')->sum('po_value');
            }

            // dd([
            //     'invoice_bl_value'         => round(collect($invoiceBlStageData)->sum('value')??0),
            // ]);
        }

        $bank_month = collect($banks)->map(function($bank,$bank_id) use ($months,$bank_payables,$bank_month_wise_confirm_stage_data,$bank_month_wise_not_yet_ship_stage_data){
            $bankData = [];
            $bankData['bank'] = $bank;
            $bankData['bank_id'] = $bank_id;
            $bankData['month_data'] = collect($months)->map(function($m) use ($bank,$bank_id,$bank_payables,$bank_month_wise_confirm_stage_data,$bank_month_wise_not_yet_ship_stage_data){
                $m['payable_data'] = isset($bank_payables[$bank_id][$m['month']]) ? $bank_payables[$bank_id][$m['month']]['invoices'] : [];
                $m['total_payable'] = isset($bank_payables[$bank_id][$m['month']]) ? number_format($bank_payables[$bank_id][$m['month']]['total_value'],2,'.','') : 0;
                $m['receivable']['confirm_data'] = isset($bank_month_wise_confirm_stage_data[$m['month']][$bank]) ? $bank_month_wise_confirm_stage_data[$m['month']][$bank] : [];
                $m['receivable']['confirm_total'] = isset($bank_month_wise_confirm_stage_data[$m['month']][$bank]) ? collect($bank_month_wise_confirm_stage_data[$m['month']][$bank])->sum('value') : 0;
                $m['receivable']['not_yet_ship_data'] = isset($bank_month_wise_not_yet_ship_stage_data[$m['month']][$bank]) ? $bank_month_wise_not_yet_ship_stage_data[$m['month']][$bank] : [];
                $m['receivable']['not_yet_ship_total'] = isset($bank_month_wise_not_yet_ship_stage_data[$m['month']][$bank]) ? collect($bank_month_wise_not_yet_ship_stage_data[$m['month']][$bank])->sum('po_value') : 0;
                $m['total_receivable'] =  number_format($m['receivable']['confirm_total'] + $m['receivable']['not_yet_ship_total'],2,'.','');
                return collect($m)->all();
            })->keyBy('month')->all();
            if(collect($bankData['month_data'])->sum('total_payable') > 0 || collect($bankData['month_data'])->sum('total_receivable') > 0)
            {
                return $bankData;
            }
            return null;
        })->filter()->keyBy('bank');

        $data['bank_month'] = $bank_month;
        $data['without_bank_po_data'] = $without_bank_month_wise_not_yet_ship_stage_data;
        $data['order_data'] = $order_data;
        $data['months']     = $months;
        $data['current_month_received'] =  DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.cm_bank_advice_child as a', 'e.id', 'a.export_master_id')
        ->whereBetween("a.rdt", [$from_date, date('Y-m-t',strtotime($from_date))])
        ->whereIn("e.lc_type", [1,2])
        ->sum('a.rim_value');
        return response()->json($data);
    }


    public function current_month_received_and_paid()
    {
        $from_date    = date('Y-m-01');
        $to_date      = date('Y-m-t');
        $buyers       = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $banks        = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $files        = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
        $units        = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $suppliers    = DB::table('mr_supplier')->where('status', 1)->pluck('sup_name','sup_id')->toArray();
        $paid_data    = $this->getBankPaymentData('paid',$from_date, date('Y-m-t',strtotime($from_date)));

        // $received_data = DB::table('mr_purchase_order as x')
        //     ->join('mr_order_entry as o', 'x.mr_order_entry_order_id', 'o.order_id')
        //     ->join('mr_style as s', 'o.mr_style_stl_id', 's.stl_id')
        //     ->join('mr_buyer as mb', 'o.mr_buyer_b_id', 'mb.b_id')
        //     ->join('mr_country as des', 'x.po_delivery_country', 'des.cnt_id')
        //     ->join('mbmcomm.export_child_po_info as epo', 'x.po_id', 'epo.mr_purchase_order_id')
        //     ->join('mbmcomm.export_master as e', 'epo.export_master_id', 'e.id')
        //     ->join('mbmcomm.cm_bank_advice_child as a', 'e.id', 'a.export_master_id')
        //     ->selectRaw("x.po_id,x.po_no,x.po_qty,x.selling_fob,x.po_ex_fty,mb.b_shortname as buyer,s.stl_no, o.order_code,des.cnt_name as country,
        //         e.id as export_id, e.invoice_no,e.invoice_date,e.ex_factory_date,e.bl_date,a.rdt, a.rim_value, a.bank_id,
        //         epo.inv_qty,epo.unit_price,epo.value as inv_value,REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,
        //         (CASE WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
        //         'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN 90
        //         WHEN mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN 63
        //         WHEN mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN 0
        //         ELSE mb.ageing END) as buyer_ageing,
        //         (CASE
        //             WHEN e.bl_date IS NOT NULL AND mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.bl_date

        //             WHEN e.ex_factory_date IS NOT NULL AND e.bl_date IS NULL AND mb.b_shortname = 'LEVIS' AND des.cnt_name = 'India' THEN e.ex_factory_date

        //             WHEN e.bl_date IS NOT NULL AND mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
        //         'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN DATE_ADD(e.bl_date,INTERVAL (10 + 90) DAY)

        //             WHEN e.ex_factory_date IS NOT NULL AND e.bl_date IS NULL AND mb.b_shortname = 'LEVIS' AND des.cnt_name IN ('Turkey','Pakistan','Brazil','BRASIL','Egypt','Lebanon','Monaco','China','Algeria',
        //         'United Arab Emirates', 'Saudi Arabia','Guam','Libya','Singapore','Vietnam', 'Qatar', 'Iraq') THEN DATE_ADD(e.ex_factory_date,INTERVAL (10 + 90) DAY)

        //             WHEN e.bl_date IS NOT NULL AND mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN
        //             LAST_DAY(DATE_ADD(e.bl_date,INTERVAL (10 + 63) DAY))

        //             WHEN e.ex_factory_date IS NOT NULL AND e.bl_date IS NULL AND mb.b_shortname = 'H&M' AND des.cnt_name IN ('Chile', 'Taiwan', 'India', 'Philippines', 'Serbia', 'Peru', 'Korea', 'Canada') THEN
        //             LAST_DAY(DATE_ADD(e.ex_factory_date,INTERVAL (10 + 63) DAY))

        //             WHEN e.bl_date IS NOT NULL AND mb.b_shortname NOT IN ('LEVIS','H&M') THEN DATE_ADD(e.bl_date, INTERVAL (10 + mb.ageing) DAY)
        //             WHEN e.ex_factory_date IS NOT NULL AND e.bl_date IS NULL AND mb.b_shortname NOT IN ('LEVIS','H&M') THEN DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY)
        //             ELSE DATE_ADD(e.ex_factory_date, INTERVAL (10 + mb.ageing) DAY) END) as expected_dt
        //     ")
        //     ->whereBetween("a.rdt", [$from_date, $to_date])
        //     ->whereIn('o.order_type', [1, 3])
        //     ->orderBy('x.po_ex_fty', 'asc')
        //     ->get();

        $received_data = DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.cm_bank_advice_child as a', 'e.id', 'a.export_master_id')
        ->whereBetween("a.rdt", [$from_date, $to_date])
        ->whereIn("e.lc_type", [1,2])
        ->selectRaw("e.id as export_id, e.invoice_no,e.invoice_date,e.elc_no,e.ex_factory_date,e.bl_date,a.rdt, a.rim_value as rim, a.bank_id,e.file_id,
        e.buyer_id,a.rate as exchange_rate,e.total_invoice_value as value")
        ->get();


        $data['received_data'] = collect($received_data)->map(function($q) use ($buyers,$banks,$files,$units)
        {
            $q->buyer = $buyers[$q->buyer_id] ?? null;
            $q->bank = $banks[$q->bank_id] ?? null;
            $q->file_no = $files[$q->file_id]->file_no ?? null;
            $q->unit = $units[$files[$q->file_id]->hr_unit] ?? null;
            return $q;
        })->values();
        $data['paid_data'] = collect($paid_data)->map(function($q) use ($banks,$files,$units,$suppliers){
            $q->supplier = $suppliers[$q->mr_supplier_id] ?? null;
            $q->bank = $banks[$q->bank_id] ?? null;
            $q->file_no = $files[$q->file_id]->file_no ?? null;
            $q->unit = $units[$files[$q->file_id]->hr_unit] ?? null;
            return $q;
        });
        $data['total_received'] = round(collect($received_data)->sum('rim'));
        $data['total_paid'] = round(collect($paid_data)->sum('paid_amount'));
        $data['export_columns'] = [
            "unit","buyer","bank","file_no","invoice_no","invoice_date","elc_no","ex_factory_date","bl_date","value","rim","rdt","exchange_rate"
        ];
        $data['import_columns'] = [
            "unit","bank","file_no","supplier","lc_no","bl_no","acceptance_date","days","supplier_due_date","currency","value","exchange_rate","days_of_int",
            "interest_rate","interest_amount","paid_amount","paid_date"
        ];
        return response()->json($data);
    }

    public function last_six_month_received_and_paid(Request $request)
    {
        $to_date   = date('Y-m-t');
        $from_date = date('Y-m-01', strtotime($to_date . ' -6 months'));

        $buyers       = DB::table('mr_buyer')->pluck('b_name','b_id')->toArray();
        $banks        = DB::table('bank')->where('type',1)->pluck('short_code','id')->toArray();
        $files        = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
        $units        = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();
        $suppliers    = DB::table('mr_supplier')->where('status', 1)->pluck('sup_name','sup_id')->toArray();

        $paid_data    = collect($this->getBankPaymentData('paid',$from_date,$to_date))->map(function($q) use ($banks,$files,$units,$suppliers){
            $q->supplier = $suppliers[$q->mr_supplier_id] ?? null;
            $q->bank = $banks[$q->bank_id] ?? null;
            $q->file_no = $files[$q->file_id]->file_no ?? null;
            $q->unit = $units[$files[$q->file_id]->hr_unit] ?? null;
            return $q;
        })->groupBy('paid_month');

        $received_data = collect(DB::table('mbmcomm.export_master as e')
        ->join('mbmcomm.cm_bank_advice_child as a', 'e.id', 'a.export_master_id')
        ->whereBetween("a.rdt", [$from_date, $to_date])
        ->whereIn("e.lc_type", [1,2])
        ->selectRaw("e.id as export_id, e.invoice_no,e.invoice_date,e.elc_no,e.ex_factory_date,e.bl_date,a.rdt,DATE_FORMAT(a.rdt,'%b-%y') as received_month, a.rim_value as rim, a.bank_id,e.file_id,
        e.buyer_id,a.rate as exchange_rate,e.total_invoice_value as value")
        ->get())->map(function($q)  use ($buyers,$banks,$files,$units){
            $q->buyer = $buyers[$q->buyer_id] ?? null;
            $q->bank = $banks[$q->bank_id] ?? null;
            $q->file_no = $files[$q->file_id]->file_no ?? null;
            $q->unit = $units[$files[$q->file_id]->hr_unit] ?? null;
            return $q;
        })->groupBy('received_month');
        $other_expense = [
            'Dec-23' => 2758850,
            'Jan-24' => 2886481,
            'Feb-24' => 3259685,
            'Mar-24' => 3861567,
            'Apr-24' => 3105922,
            'May-24' => 3605976,
            'Jun-24' => 4219031,
            'Jul-24' => 2473503,
            'Aug-24' => 3772022,
            'Sep-24' => 3017886
        ];
        $months = [];
        $current_date = $from_date;
        while (strtotime($current_date) <= strtotime($to_date)) {
            $month = date('M-y',strtotime($current_date));
            $months[] = [
                'month' => $month,
                // 'paid_data' => isset($paid_data[$month]) ? collect($paid_data[$month])->values()->sortBy('paid_date') : [],
                'total_paid' => isset($paid_data[$month]) ? (int) round(collect($paid_data[$month])->sum('paid_amount') + ($other_expense[$month] ?? 0)) : 0,
                // 'received_data' => isset($received_data[$month]) ? collect($received_data[$month])->values()->sortBy('rdt') : [],
                'total_received' => isset($received_data[$month]) ? (int) round(collect($received_data[$month])->sum('rim')) : 0
            ];
            $current_date = date('Y-m-01', strtotime($current_date . ' +1 month'));
        }

        return response()->json($months);

    }
}
