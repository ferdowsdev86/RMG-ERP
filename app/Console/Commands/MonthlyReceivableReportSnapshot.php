<?php

namespace App\Console\Commands;

use App\Models\History\MonthlyReceivableHistory;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use DateTime;

class MonthlyReceivableReportSnapshot extends Command
{

    protected $signature = 'snapshot:monthly-receivable-report';

    protected $description = 'Monthly Receivable Report Snapshot';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        try {

            $from_date =  date('Y-m-01');
            $to_date = date('Y-m-t');
            $current_date = date('Y-m-d');
            $startDate = $current_date > $from_date && $current_date < $to_date ? date('Y-m-d',strtotime($current_date.' +1 days'))  : $from_date;
            $endDate   = $to_date;
            $sixMonthAgoStartDate = date('Y-m-01',strtotime($startDate .' -6 months'));

            $banks = DB::table('bank')->pluck('short_code','id')->toArray();
            $files = DB::table('cm_file')->select('file_no','id','hr_unit')->get()->keyBy('id');
            $units = DB::table('hr_unit')->pluck('hr_unit_short_name','hr_unit_id')->toArray();

            
            $received_data = DB::table('mr_purchase_order as x')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->join('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.export_master as eh','epo.hub_export_master_id','eh.id')
                ->join('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.ship_mode_id,
                    (CASE WHEN epo.hub_export_master_id IS NOT NULL THEN CONCAT(e.invoice_no,' (',eh.invoice_no,')') ELSE e.invoice_no END) as invoice_no,
                    e.invoice_date,epo.value,e.bl_date,a.rdt, a.rim_value, a.bank_id,e.ex_factory_date,epo.inv_qty,epo.unit_price,
                    DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,
                    (epo.inv_qty*epo.unit_price) as inv_value,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                    REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,
                    COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as bl_expected_dt
                ")
                ->whereRaw("a.rdt BETWEEN ? AND ?",[$from_date,$to_date])
                ->whereIn('o.order_type', [1,5,7,9,10])
                ->where('e.is_hub','<>',1)
                ->orderBy('x.po_ex_fty','asc')
                ->get();


            $po_exfactory_data = collect(DB::table('mr_purchase_order as x')
                ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ex_factory_date,epo.inv_qty,epo.unit_price,e.ship_mode_id,
                    DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
                    (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,e.is_hub,epo.hub_export_master_id,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                    REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as bl_expected_dt
                ")
                ->whereIn('o.order_type', [1,5,7,9,10])
                ->whereRaw("COALESCE(x.ref_ex_fty,x.po_ex_fty) BETWEEN ? AND ?",[$from_date,$to_date])
                ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
                ->orderBy('x.po_ex_fty','asc')
                ->get())->whereBetween('expected_dt',[$from_date,$to_date])->where("is_hub",'<>',1);


            $po_receivable = collect(DB::table('mr_purchase_order as x')
                ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
                ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                    e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
                    e.ex_factory_date,epo.inv_qty,epo.unit_price,x.sample_courier_document,e.is_hub,epo.hub_export_master_id,
                    DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
                    (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                    REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                    COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                    null as bl_expected_dt
                    ")
                    ->whereIn('o.order_type', [1,5,7,9,10])
                    ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
                    ->whereNull('e.bl_date')
                    // ->where('e.dad_status',2)
                    ->whereRaw(" DATE_ADD(COALESCE(e.ex_factory_date,x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) BETWEEN ? AND ?",[$startDate,$endDate])
                ->orderBy('x.po_ex_fty','asc')
                ->get())->where("is_hub",'<>',1);
                    // dd($po_receivable->where('po_no','101181'));
            //For JCP Buyer Before 30th November 2025 Buyer Aging is 90 days
            $invoice_bl_data = collect(DB::table('mr_purchase_order as x')
                ->join('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                ->join('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->join('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                    $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                })
                ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                // ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                    e.dad_status,e.invoice_no,epo.value,e.bl_date,null as rdt, null as rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
                    e.ex_factory_date,epo.inv_qty,epo.unit_price,e.is_hub,epo.hub_export_master_id,
                    DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,x.sample_courier_document,
                    (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                    REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                    COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                    DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                    DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                    DATE_ADD(e.bl_date, INTERVAL (COALESCE((CASE 
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY)as bl_expected_dt
                ")
                    ->whereIn('o.order_type', [1,5,7,9,10])
                    ->whereNotNull('e.bl_date')
                    ->whereIn('e.lc_type',[1,2])
                    ->where('e.dad_status',2)
                    ->whereRaw("DATE_ADD(e.bl_date, INTERVAL COALESCE((CASE
                     WHEN e.buyer_id = 44 AND e.bl_date <= '2025-11-30' THEN 90 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) DAY) BETWEEN ? AND ?",[$from_date,$to_date])
                ->orderBy('x.po_ex_fty','asc')
                ->get())->where("is_hub",'<>',1);


                    // ->where("is_hub",'<>',1)->whereNull('hub_export_master_id');

            $hub_invoice_bl_data = collect(DB::table('mr_purchase_order as x')
                    ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                    ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                    ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                    ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                        $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                    })
                    ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                    ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
                    ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                    ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                        e.dad_status,e.invoice_no,epo.value,e.hub_ex_factory_date as bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
                        e.hub_ex_factory_date as ex_factory_date,epo.inv_qty,epo.unit_price,
                        DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,x.sample_courier_document,
                        (CASE WHEN e.is_hub=1 THEN COALESCE(epo.inv_qty-IFNULL(epo.transfer_qty,0),0) WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'no' as failed_status,
                        (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                        WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                        WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                        WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                        WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                        WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                        WHEN mb.b_shortname = 'Next' THEN 'NXT'
                        WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                        WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                        ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                        REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                        COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                        DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,
                        DATE_ADD(e.hub_ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,
                        DATE_ADD(e.hub_ex_factory_date, INTERVAL (COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as bl_expected_dt
                    ")
                    ->whereIn('o.order_type', [1,5,7,9,10])
                    ->whereIn('e.lc_type',[1,2])
                    ->whereNotNull('e.hub_ex_factory_date')
                    ->where('e.is_hub',1)
                    ->whereNull('epo.hub_export_master_id')
                    ->whereRaw("DATE_ADD(e.hub_ex_factory_date, INTERVAL COALESCE((CASE 
                    WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                    WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                    WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                    ELSE NULL END),ba.ageing,mb.ageing,0) DAY) BETWEEN ? AND ?",[$from_date,$to_date])
                    ->orderBy('x.po_ex_fty','asc')
                    ->get())->where('exp_qty','>',1);

                    $hub_po_ids = $hub_invoice_bl_data->pluck('po_id')->unique()->all();

                    if(count($hub_po_ids) > 0)
                    {
                        // $hub_received_po_ids =  DB::table('mr_purchase_order as x')
                        // ->join('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                        // ->join('mbmcomm.export_master as e','epo.export_master_id','e.id')
                        // ->whereIn('x.po_id',$hub_po_ids)
                        // ->where('e.dad_status',1)
                        // ->pluck('x.po_id')
                        // ->toArray();
                        // if(count($hub_received_po_ids) > 0)
                        // {
                        //    $hub_invoice_bl_data = collect($hub_invoice_bl_data)->whereNotIn('po_id',$hub_received_po_ids);
                        // }
                        $invoice_bl_data = collect($invoice_bl_data)->merge($hub_invoice_bl_data);
                    }

            $po_shipment_failed = collect(DB::table('mr_purchase_order as x')
                    ->leftJoin('mr_order_entry as o','x.mr_order_entry_order_id','o.order_id')
                    ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                    ->leftJoin('mr_country as des', 'x.po_delivery_country','des.cnt_id')
                    ->leftJoin('mbmcomm.buyer_country_wise_ageing as ba',function($join){
                        $join->on('ba.buyer_id','=','o.mr_buyer_b_id')->on('ba.country_id','=','des.cnt_id');
                    })
                    ->leftJoin('mbmcomm.export_child_po_info as epo','x.po_id','epo.mr_purchase_order_id')
                    ->leftJoin('mbmcomm.export_master as e','epo.export_master_id','e.id')
                    ->leftJoin('mbmcomm.cm_bank_advice_child as a','e.id','a.export_master_id')
                    ->selectRaw("e.id as export_id, x.po_id,o.unit_id, o.mr_style_stl_id as stl_id, o.order_qty,mb.b_id,x.po_delivery_country as cnt_id,
                        e.dad_status,e.invoice_no,epo.value,e.bl_date,a.rdt, a.rim_value, e.total_invoice_value as invoice_value, e.total_invoice_qty,e.ship_mode_id,
                        e.ex_factory_date,epo.inv_qty,epo.unit_price,x.sample_courier_document,e.is_hub,
                        DATE_FORMAT(COALESCE(x.ref_ex_fty,x.po_ex_fty), '%Y-%m') as po_ex_month,IFNULL(epo.export_master_id,0) as export_master_id,
                        (CASE WHEN epo.inv_qty IS NOT NULL THEN epo.inv_qty ELSE x.po_qty END) as exp_qty,'yes' as failed_status,
                        (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                        WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                        WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                        WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                        WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                        WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                        WHEN mb.b_shortname = 'Next' THEN 'NXT'
                        WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                        WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                        ELSE mb.b_shortname END) as buyer,o.order_code,x.po_no,x.po_qty,x.selling_fob,x.po_id,o.order_id,
                        REPLACE(FORMAT(x.po_qty * x.selling_fob,2),',','') as value,des.cnt_name,COALESCE(x.ref_ex_fty,x.po_ex_fty) as po_ex_fty,x.export_status,
                        COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0) as buyer_ageing,
                            DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty),INTERVAL (DATEDIFF(CURDATE(),COALESCE(x.ref_ex_fty,x.po_ex_fty)) + COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as expected_dt,

                            DATE_ADD(e.ex_factory_date,INTERVAL (DATEDIFF(CURDATE(),e.ex_factory_date) + COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as invoice_expected_dt,

                        DATE_ADD(COALESCE(x.ref_ex_fty,x.po_ex_fty), INTERVAL (10 + COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_expected_dt,
                            DATE_ADD(e.ex_factory_date, INTERVAL (10 + COALESCE((CASE 
                        WHEN e.ship_mode_id = '1' THEN ba.shipmode_air
                        WHEN e.ship_mode_id = '2' THEN ba.shipmode_sea
                        WHEN e.ship_mode_id = '11' THEN ba.shipmode_sea_air
                        ELSE NULL END),ba.ageing,mb.ageing,0)) DAY) as actual_invoice_expected_dt,epo.id as epo_id,
                        null as bl_expected_dt
                        ")
                        ->whereIn('o.order_type', [1,5,7,9,10])
                        ->where([['x.is_closed','<>',1],['x.close_type','<>',1]])
                        ->whereNull('e.bl_date')
                        ->where('x.po_qty', '>', 0)
                        ->whereRaw("COALESCE(x.ref_ex_fty,x.po_ex_fty) >= ? AND COALESCE(x.ref_ex_fty,x.po_ex_fty) < ?",[$sixMonthAgoStartDate,$current_date])
                        ->orderBy('x.po_ex_fty','asc')
                        ->get())
                        ->map(function($q){
                            if($q->epo_id && !empty($q->ex_factory_date))
                            {
                                return null;
                            }
                            return $q;
                        })
                        ->where('is_hub','<>',1)->filter()->values();
                        // dd($po_shipment_failed->where('po_no','101181'),$sixMonthAgoStartDate,$current_date);
                $order_shipment_failed = DB::table('mr_order_entry as o')
                    ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
                    ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
                    ->leftJoin('mr_purchase_order as x','o.order_id','x.mr_order_entry_order_id')
                    ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                    ->selectRaw("o.unit_id, u.hr_unit_short_name as unit, o.mr_style_stl_id as stl_id, o.order_qty,o.order_qty as actual_po_qty,mb.b_id,boc.agent_fob as selling_fob,
                        DATE_FORMAT(o.order_delivery_date, '%Y-%m') as po_ex_month,o.sample_courier_document,'yes' as failed_status,
                        (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                        WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                        WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                        WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                        WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                        WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                        WHEN mb.b_shortname = 'Next' THEN 'NXT'
                        WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                        WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                        ELSE mb.b_shortname END) as buyer,o.order_code,o.order_id,
                        REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as value, REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as po_value,o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,
                        (DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) as actual_expected_dt,
                    DATE_ADD(o.order_delivery_date,INTERVAL (DATEDIFF(CURDATE(),o.order_delivery_date) + mb.ageing) DAY) as expected_dt")
                    ->whereRaw("o.order_delivery_date >= ? AND o.order_delivery_date < ?",[$sixMonthAgoStartDate,$current_date])
                    ->where([['o.order_qty', '>', 0],['o.sample_courier_document','<>',1]])
                    ->whereIn('o.order_type', [1,5,7,9,10])
                    ->whereNull('x.po_id')
                    ->where('o.is_closed','<>',1)
                    ->get();
            // }
            $master_data = collect($po_receivable)->merge($invoice_bl_data)->merge($po_shipment_failed);
            // $master_data = collect($master_data)->merge($master_invoice_data);
            $order_data = DB::table('mr_order_entry as o')
                ->join('mr_order_bom_other_costing as boc','o.order_id','boc.mr_order_entry_order_id')
                ->leftJoin('hr_unit as u','o.unit_id','u.hr_unit_id')
                ->leftJoin('mr_purchase_order as x','o.order_id','x.mr_order_entry_order_id')
                ->leftJoin('mr_buyer as mb', 'o.mr_buyer_b_id','mb.b_id')
                ->selectRaw("o.unit_id, u.hr_unit_short_name as unit, o.mr_style_stl_id as stl_id, o.order_qty,o.order_qty as actual_po_qty,mb.b_id,boc.agent_fob as selling_fob,
                    DATE_FORMAT(o.order_delivery_date, '%Y-%m') as po_ex_month,o.sample_courier_document,'no' as failed_status,
                    (CASE WHEN mb.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN mb.b_shortname = 'H&M' THEN 'HNM'
                    WHEN mb.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN mb.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN mb.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN mb.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN mb.b_shortname = 'Next' THEN 'NXT'
                    WHEN mb.b_shortname = 'L&F' THEN 'LNF'
                    WHEN mb.b_shortname = 'K&F' THEN 'KNF'
                    ELSE mb.b_shortname END) as buyer,o.order_code,o.order_id,
                    REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as value, REPLACE(FORMAT(o.order_qty * boc.agent_fob,2),',','') as po_value,o.order_delivery_date as po_ex_fty,mb.ageing as buyer_ageing,
                    (DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) as expected_dt")
                ->whereRaw("(DATE_ADD(o.order_delivery_date, INTERVAL (10 + mb.ageing) DAY)) BETWEEN ? AND ?",[$from_date,$to_date])
                ->where([['o.order_qty', '>', 0]])
                ->whereIn('o.order_type', [1,5,7,9,10])
                ->whereNull('x.po_id')
                ->where('o.is_closed','<>',1)
                ->get();



            $order_data = collect($order_data)->merge($order_shipment_failed)->whereBetween('expected_dt',[$from_date,$to_date])->where('po_value','>',0);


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
                DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),'e.ex_factory_date as exp_fty_date','e.bl_date as bl_date','e.statement_date',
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

            $overDueData = $erp_overdue_po->where('b_id','<>',174)->groupBy('b_id')->map(function($q){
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
                    $invoice->statement_date = $invData->statement_date;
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

            $orderIds = collect($master_data)->pluck('order_id');
            $receiveOrderIds = collect($received_data)->pluck('order_id');
            $poExFtyOrderIds = collect($po_exfactory_data)->pluck('order_id');
            $orderDataIds = collect($order_data)->pluck('order_id');


            $orderIds = $orderIds->merge($receiveOrderIds)->merge($poExFtyOrderIds)->merge($orderDataIds)->unique()->all();

            $order_sales_contracts = DB::table('cm_sales_contract_order as o')
                ->join('cm_sales_contract_amend as a','o.cm_sales_contract_amend_id','a.id')
                ->join('cm_sales_contract as s','o.cm_sales_contract_id','s.id')
                ->selectRaw("o.mr_order_entry_order_id as order_id,s.file_no_id as file_id,s.lc_open_bank_id as bank_id,s.lc_contract_no")
                ->whereIn('o.mr_order_entry_order_id',$orderIds)
                ->orderByDesc('o.id')
                ->get()->groupBy('order_id')->toArray();


            $orderHistory = DB::table('activity_log')
                ->select('subject_id', 'properties', 'created_at', 'causer_id')
                ->where('log_name', 'order')
                ->where('description', 'updated')
                ->whereBetween('created_at', [$from_date.' 00:00:01', $to_date.' 23:59:59'])
                ->whereRaw("JSON_EXTRACT(properties, '$.attributes.order_qty') IS NOT NULL")
                ->orderBy('id', 'asc')
                ->get()
                ->keyBy('subject_id');

            $poHistory = DB::table('activity_log')
                ->select('subject_id', 'properties', 'created_at', 'causer_id')
                ->where('log_name', 'po')
                ->where('description', 'updated')
                ->whereBetween('created_at', ["{$from_date} 00:00:01", "{$to_date} 23:59:59"])
                ->whereRaw("JSON_EXTRACT(properties, '$.attributes.po_qty') IS NOT NULL")
                ->orderBy('id', 'asc')
                ->get()
                ->keyBy('subject_id');

            $order_data = collect($order_data)->map(function($q) use ($banks,$files,$order_sales_contracts,$units,$orderHistory){
                $contract_no = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id][0]->lc_contract_no : null;
                $file_id = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id][0]->file_id : null;
                $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
                $bank_id = isset($order_sales_contracts[$q->order_id]) ? $order_sales_contracts[$q->order_id][0]->bank_id : null;
                $q->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
                $q->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : 'No Bank';
                $q->contract_no = $contract_no;
                $q->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;
                $q->changed_status = isset($orderHistory[$q->order_id]) ? 1 : 0;
                $q->old_qty = isset($orderHistory[$q->order_id]) ? (json_decode($orderHistory[$q->order_id]->properties)->old->order_qty ?? 0) : 0;
                $q->change_date = isset($orderHistory[$q->order_id]) ? $orderHistory[$q->order_id]->created_at : null;
                $q->changed_qty = $q->changed_status == 1 ? ($q->order_qty - $q->old_qty) : 0;
                $q->old_value = number_format($q->old_qty * $q->selling_fob,2,'.','');
                $q->changed_value = number_format($q->changed_qty * $q->selling_fob,2,'.','');
                $q->shipment_failed = $q->failed_status == 'yes' ? true  : false;
                return $q;
            });

            $courier_order_data = collect($order_data)->where('sample_courier_document',1);
            $order_data = collect($order_data)->where('sample_courier_document','<>',1);
            $getShipMode = DB::table('mbmcomm.setup_shipping_mode')
                ->pluck('shipping_mode_name', 'id');

            //    dd(collect($master_data)->where('po_no','039365'));
            $data['master_data'] = collect($master_data)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units,
            $from_date, $to_date,$poHistory, $getShipMode){
                if($q->where('failed_status','yes')->count() > 0)
                {
                    $po = $q->where('failed_status','yes')->first();
                }else{
                    $po = $q->first();
                }
                
                // dd($po);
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
                $po_data->order_qty = $po->order_qty;
                $po_data->po_no = $po->po_no;
                $po_data->order_id = $po->order_id;
                $po_data->cnt_name = $po->cnt_name;
                $po_data->po_ex_fty = $po->po_ex_fty;
                $po_data->buyer_ageing = $po->buyer_ageing;
                $po_data->sample_courier_document = $po->sample_courier_document;
                $po_data->shipment_failed = $po->failed_status == 'yes' ? true  : false;
                $po_data->actual_expected_dt = $po->actual_expected_dt ?? null;
                $po_data->actual_invoice_expected_dt = $po->actual_invoice_expected_dt ?? null;

                $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
                $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : 'No Bank';
                $po_data->unit = $units[$po_data->unit_id] ?? null;
                $po_data->contract_no = $contract_no;
                $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

                $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
                $po_data->qty = $po->po_qty; // po qty

                $po_data->changed_status = isset($poHistory[$po->po_id]) ? 1 : 0;
                $po_data->old_qty = isset($poHistory[$po->po_id]) ? (json_decode($poHistory[$po->po_id]->properties)->attributes->po_qty ?? 0) : 0;
                $po_data->change_date = isset($poHistory[$po->po_id]) ? $poHistory[$po->po_id]->created_at : null;
                $po_data->changed_qty = $po_data->changed_status == 1 ? ($po_data->qty - $po_data->old_qty) : 0;
                $po_data->old_value = number_format($po_data->old_qty * $po->selling_fob,2,'.','');
                $po_data->changed_value = number_format($po_data->changed_qty * $po_data->selling_fob,2,'.','');

                $po_data->po_qty = $po->export_master_id != 0 ? $po->inv_qty : 0; // export qty
                $po_data->expected_dt = $po->expected_dt;


                $po_data->total_invoice_qty = $po->total_invoice_qty;
                $po_data->invoice_value = $po->invoice_value;
                $po_data->ship_mode = $getShipMode[$po->ship_mode_id]??null;

                // $max_inv_qty = $q->where('export_master_id','<>',0)->max('inv_qty');

                if(collect($q)->where('export_master_id','>',0)->unique('export_master_id')->count() > 0 && count($q) > 1)
                {
                    // dd(collect($q)->where('export_master_id','>',0)->unique('export_master_id'));
                    $invoice = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->sortByDesc('inv_qty')->first() ?? null;
                    if($invoice)
                    {
                        $po_data->bl_expected_dt = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->first()->bl_expected_dt ?? $invoice->bl_expected_dt;
                        // dd($po_data->bl_expected_dt);
                        $po_data->invoice_expected_dt = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('invoice_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('invoice_expected_dt')->first()->invoice_expected_dt ?? $invoice->invoice_expected_dt;
                        $po_data->selling_fob = $invoice->unit_price;
                        $po_data->po_qty = $q->where('export_master_id','>',0)->unique('export_master_id')->sum('inv_qty');
                        $po_data->expected_dt = $invoice->expected_dt;
                        $po_data->invoice_ex_fty = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('invoice_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('invoice_expected_dt')->first()->ex_factory_date ?? $invoice->ex_factory_date;
                        $po_data->bl_date = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->first()->bl_date ?? $invoice->bl_date;
                        $po_data->rdt = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->first()->rdt ?? $invoice->rdt;
                        $po_data->rim_value = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->whereBetween('bl_expected_dt',[$from_date,$to_date])->whereNull('rdt')->sortBy('bl_expected_dt')->sum('rim_value') ?? $invoice->rim_value;
                    }
                    // dd($po_data);
                    $dad_invoice = collect($q)->where('export_master_id','>',0)->unique('export_master_id')->where('dad_status',1)->count();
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
                    $po_data->invoice_no = implode(', ',$q->pluck('invoice_no')->unique()->all());
                }else{
                    // dd(2);
                    $po_data->bl_expected_dt = $po->bl_expected_dt;
                    $po_data->invoice_expected_dt = $po->invoice_expected_dt;
                    $po_data->invoice_ex_fty = $po->ex_factory_date;
                    $po_data->bl_date = $po->bl_date;
                    $po_data->rdt = $po->rdt;
                    $po_data->rim_value = $po->rim_value;
                    $po_data->invoice_no = $po->invoice_no;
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
                if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) > strtotime(date('Y-m-d', strtotime($to_date)))){
                    $po_data->po_month_status = 'next';  // 2 next month
                    $po_data->table_sl = 3;
                }else if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) < strtotime(date('Y-m-d', strtotime($from_date)))){
                    $po_data->po_month_status = 'previous';  // 1 previous month
                    $po_data->table_sl = 2;
                }
                // $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
                $po_data->check_qty = ($po_data->qty - $po_data->po_qty) > 0 && $po_data->po_qty > 0 ? ($po_data->qty - $po_data->po_qty) : 0;

                // $po_data->check_qty = ($po_data->po_qty > 0 && $po_data->po_month_status == 'current')?(int)$po_data->qty - (int)$po_data->po_qty:0;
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

                $po_data->export_status = $q->where('export_master_id','<>',0)->unique('export_master_id')->count() > 0 ? 1 : 2;
                if($po_data->export_status == 1)
                {
                    if(empty($po_data->bl_expected_dt) && empty($po_data->invoice_expected_dt))
                    {
                        $po_data->export_status = 2;//Not Export
                    }else{
                        if((int)$po_data->qty - (int)$po_data->po_qty > 0)
                        {
                            $po_data->export_status = 3;//Short Qty
                            $po_data->short_qty = (int)$po_data->qty - (int)$po_data->po_qty;
                            $po_data->po_value = number_format($po_data->short_qty*$po_data->selling_fob,2,'.','');
                        }
                    }
                }
                $po_data->duration = $po_data->expected_dt < date('Y-m-d') ? round((strtotime(date('Y-m-d')) - strtotime($po_data->expected_dt)) / (60 * 60 * 24)) : 0;

                return $po_data;
            })->sortBy('sorting_no')->values();
            //  dd(collect($data['master_data'])->where('po_no','4500376096'));
            // dd($data['master_data']);
            // dd($data['master_data']->where('invoice_no','25HUB0024'));

            // dd(collect($data['master_data'])->where('po_no','300104717141'));
            // $data['po_ex_factory_data'] = collect($po_exfactory_data)->whereNotIn('po_id',collect($data['master_data'])->pluck('po_id')->all());

            $poQty= collect($data['master_data'])->sum('qty')??0;

            $exportQty= collect($data['master_data'])->sum('po_qty')??0;

            $noExportQty = collect($data['master_data'])->whereNull('invoice_ex_fty')->sum('qty')??0;

            $remainingPoData = collect($data['master_data'])->where('sample_courier_document','<>',1)->where('export_status',2)->where('qty','>',0)
            ->whereBetween('expected_dt',[$from_date,$to_date])->map(function($q){
                $q->short_qty = ($q->qty - $q->po_qty) > 0 && $q->po_qty > 0 ? ($q->qty - $q->po_qty) : 0;
                if($q->short_qty > 0)
                {
                    $q->po_value = number_format($q->short_qty*$q->selling_fob,2,'.','');
                    $q->qty = $q->short_qty;
                    $q->bg = '#fffacc';
                }

                if($q->export_status == 3 && $q->duration >= 15)
                {
                    return null;
                }
                return $q;
            })->filter()->values();

            $sampleCourierPoData = collect($data['master_data'])->where('sample_courier_document',1)->whereBetween('expected_dt',[$from_date,$to_date]);

            $remainingPoQty = $remainingPoData->sum('qty')??0;
            $remainingPoValue = $remainingPoData->sum('po_value')??0;

            $exportPo = collect($data['master_data'])->whereBetween('invoice_expected_dt', [$from_date,$to_date]);
            // dd(collect($exportPo)->sortBy('po_id')->pluck('po_id'));
            // dd(collect($data['master_data'])->whereIn('po_id', ["32377","31292","32256"]), $exportPo->whereIn('po_id', ["32377","31292","32256"]));
            $excessQty = $exportPo->where('check_qty', '<', 0)->sum('excess_qty');
            $shortQty = $exportPo->where('check_qty', '>', 0)->sum('short_qty');
            $shortValue = $exportPo->where('check_qty', '>', 0)->sum('short_value');
            $shortData = $exportPo->where('check_qty', '>', 0);
            $shortReplaceData = collect($shortData)->map(function($q){
                $q->qty = $q->short_qty;
                $q->ship_status = 'short';
                return $q;
            });
            // dd($data['master_data']);
            // po stage
            $poStageQty = ($shortQty + $remainingPoQty);
            $poStageValue = ($remainingPoValue + $shortValue);

            $poData = count($shortReplaceData) > 0
                ? array_merge($remainingPoData->toArray(), $shortReplaceData->toArray())
                : $remainingPoData->toArray();
            $poDataQty = collect($poData)->sum('qty')??0;

            $poDataValue = ($remainingPoValue+$shortValue)??0;
            $preMonPoData = collect($remainingPoData)->where('po_month_status', 'previous');
            $preMonGroupSummary = collect($preMonPoData)->groupBy('receivable_status', true)
                ->map(function($q, $sk){
                    $p = (object)[];
                    $p->data = collect($q)->sortBy('receive_month_sl')->groupBy('receive_month', true)
                        ->map(function($m, $mk)use($sk){
                            if(in_array($sk, ['received'])){
                                return [
                                    'month' => $mk,
                                    'amount' => round($m->unique('invoice_no')->sum('rim_value'),2)??0,
                                ];
                            }else{
                                return [
                                    'month' => $mk,
                                    'amount' => round($m->sum('po_value'), 2)??0,
                                ];
                            }
                        })->values();
                    $p->count = count($p->data)??1;
                    return $p;
                });

            $preMonthExportedQty = $preMonPoData->sum('qty');
            $nextMonPoData = collect($remainingPoData)->where('po_month_status', 'next');
            $nextMonGroupSummary = collect($nextMonPoData)->groupBy('receivable_status', true)
                ->map(function($q, $sk){
                    $p = (object)[];
                    $p->data = collect($q)->sortBy('receive_month_sl')->groupBy('receive_month', true)
                        ->map(function($m, $mk)use($sk){
                            if(in_array($sk, ['received'])){
                                return [
                                    'month' => $mk,
                                    'amount' => round($m->unique('invoice_no')->sum('rim_value'),2)??0,
                                ];
                            }else{
                                return [
                                    'month' => $mk,
                                    'amount' => round($m->sum('po_value'), 2)??0,
                                ];
                            }
                        })->values();
                    $p->count = count($p->data)+1??1;
                    return $p;
                });

            $nextMonthExportedQty = $nextMonPoData->sum('qty');
            $currentMonPoData = collect($remainingPoData)->where('po_month_status', 'current');

            $currentMonthExportedQty = $currentMonPoData->sum('qty');
            $currentMonthExportedValue = $currentMonPoData->sum('po_value');
            $shipmentOnTimeQty = $currentMonPoData->where("shipment_failed",false)->sum('qty');
            $shipmentOnTimeValue = $currentMonPoData->where("shipment_failed",false)->sum('po_value');
            $shipmentFailedQty = $currentMonPoData->where("shipment_failed",true)->sum('qty');
            $shipmentFailedValue = $currentMonPoData->where("shipment_failed",true)->sum('po_value');

            $exportQty = $exportPo->sum('po_qty');

            $exportValue = $exportPo->sum('value');
            // $invoiceS,tageQty = $exportQty - $excessQty;
            $invCurrentData = collect($exportPo)->whereNull('bl_expected_dt')->where('sample_courier_document','<>',1);

            // $invCurrentData = collect($exportPo)->whereNotBetween('bl_expected_dt', [$from_date,$to_date]);
            $noBlQty = $invCurrentData->sum('po_qty')??0;
            $noBlValue = $invCurrentData->sum('value')??0;
            $invoiceStageQty = $noBlQty - $excessQty;
            // bl
            $blPo = collect($data['master_data'])->whereBetween('bl_expected_dt', [$from_date,$to_date]);
            
            $blQty = $blPo->sum('po_qty');

            $blCurrentData = collect($blPo)->whereNull('rdt')->where('sample_courier_document','<>',1);
            
            // dd($blCurrentData->sortBy('po_id')->map(function($q){
            //     return $q->po_id.'_'.$q->bl_expected_dt.'_'.$q->po_qty;
            // })->all());
            // $blCurrentData = collect($blPo)->whereNotBetween('rdt', [$from_date,$to_date]);

            $blStageQty = $blCurrentData->sum('po_qty')??0;
            $blStageValue = $blCurrentData->sum('value')??0;
            // rdt
            $rdtPo = collect($blPo)->whereBetween('rdt', [$from_date,$to_date]);
            // dd($rdtPo);
            $rdtStageQty = $rdtPo->sum('po_qty');
            // $rdtStageValue = $rdtPo->sum('value');
            $rdtStageValue = $rdtPo->unique('invoice_no')->sum('rim_value');
            $rdtStageData = $rdtPo->unique('invoice_no');
            // dd($rdtStageValue);
            $rdtInvNo = $rdtPo->pluck('invoice_no')->unique();
            $groupReceiveData = collect($received_data)->groupBy('invoice_no')->map(function($q){
                return $q->first();
            });
            // $totalRimValue = $received_data->unique('invoice_no')->sum('rim_value');

            // $recRimValueCurrent = collect($received_data)->whereIn('invoice_no', $rdtInvNo)->unique('invoice_no')->sum('rim_value');
            // $curAdvRimData = collect($received_data)->where('bl_expected_dt', '>=', $from_date)->unique('invoice_no');
            // $recRimNotCurrentData = collect($received_data)->whereNotIn('invoice_no', $rdtInvNo)->unique('invoice_no');

            $totalRimValue = $groupReceiveData->sum('rim_value');
            // dd($totalRimValue);
            $recRimValueCurrent = collect($groupReceiveData)->whereIn('invoice_no', $rdtInvNo)->unique('invoice_no')->sum('rim_value');
            $curAdvRimData = collect($groupReceiveData)->where('bl_expected_dt', '>=', $from_date)->unique('invoice_no');
            $recRimNotCurrentData = collect($groupReceiveData)->whereNotIn('invoice_no', $rdtInvNo)->unique('invoice_no');
            $currentRimValue = $recRimNotCurrentData->whereBetween('bl_expected_dt', [$from_date,$to_date])->sum('rim_value')??0;
            $currentRimData = $recRimNotCurrentData->whereBetween('bl_expected_dt', [$from_date,$to_date]);
            $dueRimValue = $recRimNotCurrentData->where('bl_expected_dt', '<', $from_date)->unique('invoice_no')->sum('rim_value')??0;
            $dueRimData = $recRimNotCurrentData->where('bl_expected_dt', '<', $from_date)->unique('invoice_no');
            // $advanceRimValue = $recRimNotCurrentData->where('bl_expected_dt', '>', $to_date)->sum('rim_value')??0;
            $advanceRimValue = $totalRimValue - ($currentRimValue + $rdtStageValue+$dueRimValue);
            // dd($groupReceiveData, $advanceRimValue, $rdtStageData, $dueRimData);
            // dd($curAdvRimData->sum('rim_value'), $curAdvRimData);
            // $invoiceBlStageData = array_marge($invCurrentData->toArray(), $blCurrentData->toArray());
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
            
            // dd(count($blCurrentData));
            $invoiceBlStageData = count($blCurrentData) > 0
                ? array_merge($invCurrentData->toArray(), $blCurrentData->toArray())
                : $invCurrentData->toArray();
            // dd(collect($invoiceBlStageData)->where('invoice_no','25HUB0024'));
            // dd(collect($invoiceBlStageData)->pluck('po_id'));
            // invoice wise group
            // $exportCurrExpectedData = $rdtPo->groupBy('invoice_no');
            $exportCurrExpectedData = collect($received_data)->groupBy('invoice_no');
            // dd($exportCurrExpectedData->sum('rim_value'), $received_data->unique('invoice_no')->sum('rim_value'));
            // dd($exportCurrExpectedData);
            $totalInvBlCount = count($invoiceBlStageData);
            $exportReceiveData = [];
            $exportSummary = [];
            $serial = 0;
            foreach ($exportCurrExpectedData as $key => $inv) {
                $poInformationData = collect($inv)->first();
                $poDetails = [];
                foreach ($inv as $invkey => $po) {
                    if(!is_array($po)){
                        $po = (array)$po;
                    }

                    $contract_no = isset($order_sales_contracts[$po['order_id']]) ? $order_sales_contracts[$po['order_id']][0]->lc_contract_no : null;
                    $file_id = isset($order_sales_contracts[$po['order_id']]) ? $order_sales_contracts[$po['order_id']][0]->file_id : null;
                    $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
                    $bank_id = isset($order_sales_contracts[$po['order_id']]) ? $order_sales_contracts[$po['order_id']][0]->bank_id : null;
                    $po['file_no'] = $file_id ? ($files[$file_id]->file_no ?? null) : null;
                    $po['bank'] = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : 'No Bank';
                    $po['unit'] = $units[$po['unit_id']] ?? null;
                    $po['contract_no'] = $contract_no;
                    $po['file_unit'] = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

                    $po['selling_fob'] = $po['unit_price'] ?? $po['selling_fob'];
                    $po['qty'] = $po['po_qty']; // po qty
                    $po['po_qty'] = $po['inv_qty'] ?? 0; // export qty
                    $po['value'] = number_format($po['selling_fob'] * $po['po_qty'],2,'.',''); // export value
                    $po['po_value'] = number_format($po['selling_fob'] * $po['qty'],2,'.','');
                    $po['table_sl'] = 1;
                    $po['po_month_status'] = 'current'; // 0 current month
                    if($po['invoice_expected_dt'] != null && strtotime(date('Y-m-d', strtotime($po['invoice_expected_dt']))) > strtotime(date('Y-m-d', strtotime($to_date)))){
                        $po['po_month_status'] = 'next';  // 2 next month
                        $po['table_sl'] = 3;
                    }else if($po['invoice_expected_dt'] != null && strtotime(date('Y-m-d', strtotime($po['invoice_expected_dt']))) < strtotime(date('Y-m-d', strtotime($from_date)))){
                        $po['po_month_status'] = 'previous';  // 1 previous month
                        $po['table_sl'] = 2;
                    }
                    $po['actual_po_qty'] = $po['qty'];
                    $po['ship_mode'] = $getShipMode[$po['ship_mode_id']]??null;
                    $po['serial'] = $totalInvBlCount++;
                    $serial = $po['serial'];
                    $poDetails[] = $po;
                }

                $po_unit = collect($poDetails)->first()['unit'];
                $po_file_unit = collect($poDetails)->first()['file_unit'];
                $po_bank = collect($poDetails)->first()['bank'];
                $exportReceiveData[$key]['po_data'] = $poDetails;
                $exportReceiveData[$key]['bank'] = $po_bank;
                $exportReceiveData[$key]['unit'] = $po_unit;
                $exportReceiveData[$key]['qty'] = collect($poDetails)->sum('inv_qty')??0;
                $exportReceiveData[$key]['no_of_item'] = count($poDetails)??1;
                $exportReceiveData[$key]['value'] = $poInformationData->rim_value;
                $exportReceiveData[$key]['invoice_no'] = $poInformationData->invoice_no;
                // $exportReceiveData[$key]['qty'] = $po->total_invoice_qty??0;
                $exportSummary[] = [
                    'stage_status' => 'Received',
                    'value' => $poInformationData->rim_value,
                    'unit' => $po_unit,
                    'file_unit' => $po_file_unit,
                    'bank' => $po_bank,
                    'qty' => collect($poDetails)->sum('inv_qty')??0,
                ];
            }

            $serial = $bank_idsserial ?? $totalInvBlCount++;

            // dd($exportReceiveData);
            $totalValue = collect($data['master_data'])->sum('value')??0;
            $exportReceiveInvValue = collect($exportReceiveData)->sum('value')??0;
            $exportReceiveInvQty = collect($exportReceiveData)->sum('qty')??0;

            $totalOverDueValue = collect($erp_overdue_po)->unique('id')->where('b_id','<>',174)->sum('value')??0;//174=Jennyfer (JNF)
            $totalOverDueStatementRcvValue = collect($erp_overdue_po)->unique('id')->where('b_id','<>',174)->whereNotNull('statement_date')->sum('value')??0;//174=Jennyfer (JNF)
            $JNFOverDueValue = collect($erp_overdue_po)->unique('id')->where('b_id',174)->sum('value')??0;//174=Jennyfer (JNF)

            // dd($exportReceiveInvQty, $exportReceiveInvValue);
            // Summarize invoice, BL, and received data using helper function
            $invoiceBankSummary = $this->summarizeData($invCurrentData, 'file_unit', 'value');
            $blBankSummary = $this->summarizeData($blCurrentData, 'file_unit', 'value');
            $receivedBankSummary = $this->summarizeData($exportSummary, 'file_unit', 'value');
            $courierPoDataSummary = $this->summarizeData($sampleCourierPoData, 'unit', 'po_value');
            $courierOrderDataSummary = $this->summarizeData($courier_order_data, 'unit', 'po_value');

            // Aggregate unit and bank data in a concise manner
            // $this->populateUnitBankData($sampleCourierPoData);
            $unitBankData = array_merge(
                $this->populateUnitBankData($invoiceBankSummary, collect($invCurrentData)->pluck('file_unit')->unique(), collect($invCurrentData)->pluck('bank')->unique(), 'invoice')->toArray() ?? [],
                $this->populateUnitBankData($blBankSummary, collect($blCurrentData)->pluck('file_unit')->unique(), collect($blCurrentData)->pluck('bank')->unique(), 'bl')->toArray() ?? [],
                $this->populateUnitBankData($receivedBankSummary, collect($exportSummary)->pluck('file_unit')->unique(), collect($exportSummary)->pluck('bank')->unique(), 'received')->toArray() ?? [],
                $this->populateUnitBankData($courierPoDataSummary, collect($sampleCourierPoData)->pluck('unit')->unique(), collect($sampleCourierPoData)->pluck('bank')->unique(), 'sample_courier')->toArray() ?? [],
                $this->populateUnitBankData($courierOrderDataSummary, collect($courier_order_data)->pluck('unit')->unique(), collect($courier_order_data)->pluck('bank')->unique(), 'sample_courier')->toArray() ?? []
            );

            // Group and summarize final data for each unit
            $unitBankData = collect($unitBankData)->groupBy('unit', true)->map(function($unitData, $unitName) {
                $keySummary = collect($unitData)->groupBy('key', true)->map(function($unitBank) {
                        $stageData = collect($unitBank)->groupBy('stage', true)->map->sum('value');
                        return [
                            'unit' => $unitBank->first()['unit'],
                            'bank' => $unitBank->first()['bank'],
                            'data' => $stageData,
                            'total_value' => $stageData->sum() ?? 0
                        ];
                    })->values();
                $summary = (object)[
                    'name' => $unitName,
                    'data' => $keySummary,
                    'summary' => collect($unitData)->groupBy('stage', true)->map->sum('value'),
                    'total' => collect($keySummary)->sum('total_value') ?? 0,
                    'count' => collect($keySummary)->count() ?? 1,
                    'serial' => $unitName == 'MBM' ? 1 : ($unitName == 'CEIL' ? 2 : ($unitName == 'AQL' ? 3 : 4))
                ];

                return $summary;
            })->sortBy('serial');

            // total receivable summary month wise



            $allPOIds = collect($currentMonPoData)->pluck('po_id')
                ->merge(collect($invoiceBlStageData)->pluck('po_id'))
                ->merge(collect($received_data)->pluck('po_id'))
                ->all();

            $poExFtyData = collect($po_exfactory_data)->whereNotIn('po_id',$allPOIds)->groupBy('po_id')->map(function($q) use ($banks,$files,$order_sales_contracts,$units, $from_date, $to_date){
                $po = $q->first();
                $contract_no = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->lc_contract_no : null;
                $file_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->file_id : null;
                $file_unit_id = $file_id && isset($files[$file_id]) ? $files[$file_id]->hr_unit : null;
                $bank_id = isset($order_sales_contracts[$po->order_id]) ? $order_sales_contracts[$po->order_id][0]->bank_id : null;
                $po_data = (Object)[];
                $po_data->po_id = $po->po_id;
                $po_data->unit_id = $po->unit_id;
                $po_data->po_ex_month = $po->po_ex_month;
                $po_data->month = date('M-y',strtotime($po_data->po_ex_month));
                $po_data->stl_id = $po->stl_id;
                $po_data->b_id = $po->b_id;
                $po_data->cnt_id = $po->cnt_id;
                $po_data->buyer = $po->buyer;
                $po_data->order_code = $po->order_code;
                $po_data->order_qty = $po->order_qty;
                $po_data->po_no = $po->po_no;
                $po_data->order_id = $po->order_id;
                $po_data->cnt_name = $po->cnt_name;
                $po_data->po_ex_fty = $po->po_ex_fty;
                $po_data->buyer_ageing = $po->buyer_ageing;

                $po_data->file_no = $file_id ? ($files[$file_id]->file_no ?? null) : null;
                $po_data->bank = $bank_id && isset($banks[$bank_id]) ? $banks[$bank_id] : null;
                $po_data->unit = $units[$po_data->unit_id] ?? null;
                $po_data->contract_no = $contract_no;
                $po_data->file_unit = $file_unit_id ?  ($units[$file_unit_id] ?? null) : null;

                $po_data->selling_fob = $po->unit_price ?? $po->selling_fob;
                $po_data->qty = $po->po_qty; // po qty
                $po_data->po_qty = $po->export_master_id != 0 ? $po->inv_qty : 0; // export qty
                $po_data->expected_dt = $po->expected_dt;
                $po_data->export_status = $q->where('export_master_id','<>',0)->count() > 0 ? 1 : 2;

                $po_data->invoice_value = $po->invoice_value;
                if(collect($q)->where('export_master_id','>',0)->count() > 0 && count($q) > 1)
                {
                    $invoice = collect($q)->where('export_master_id','>',0)->sortByDesc('inv_qty')->first() ?? null;
                    if($invoice)
                    {
                        $po_data->bl_expected_dt = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->bl_expected_dt ?? $invoice->bl_expected_dt;
                        $po_data->invoice_expected_dt = collect($q)->whereBetween('invoice_expected_dt',[$from_date,$to_date])->first()->invoice_expected_dt ?? $invoice->invoice_expected_dt;
                        $po_data->selling_fob = $invoice->unit_price;
                        $po_data->po_qty = $q->sum('inv_qty');
                        $po_data->expected_dt = $invoice->expected_dt;
                        $po_data->invoice_ex_fty = collect($q)->whereBetween('invoice_expected_dt',[$from_date,$to_date])->first()->ex_factory_date ?? $invoice->ex_factory_date;
                        $po_data->bl_date = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->bl_date ?? $invoice->bl_date;
                        $po_data->rdt = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->rdt ?? $invoice->rdt;
                        $po_data->rim_value = collect($q)->whereBetween('bl_expected_dt',[$from_date,$to_date])->first()->rim_value ?? $invoice->rim_value;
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
                if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) > strtotime(date('Y-m-d', strtotime($to_date)))){
                    $po_data->po_month_status = 'next';  // 2 next month
                    $po_data->table_sl = 3;
                }else if($po_data->invoice_expected_dt != null && strtotime(date('Y-m-d', strtotime($po_data->invoice_expected_dt))) < strtotime(date('Y-m-d', strtotime($from_date)))){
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

            $receivableSummary = array_merge(
                $this->summaryExfactoryData($order_data, 'actual_po_qty', 'po_value')->toArray() ?? [],
                $this->summaryExfactoryData(collect($currentMonPoData)->unique('po_id'), 'actual_po_qty', 'po_value')->toArray() ?? [],
                $this->summaryExfactoryData(collect($invoiceBlStageData)->unique('po_id'), 'po_qty', 'po_value')->toArray() ?? [],
                $this->summaryExfactoryData(collect($received_data), 'inv_qty', 'inv_value')->toArray() ?? []
            );

            // dd(collect($data['po_ex_factory_data'])->sortBy('po_id')->pluck('actual_po_qty','po_no')->all());
            // dd(collect($receivableSummary)->sortBy('month')->all());
            $monthWisePoExFtyData = collect($poExFtyData)->groupBy('month');
            $receivableExFactoryData = collect($receivableSummary)->groupBy('month')->map(function ($monthData) use ($monthWisePoExFtyData){
                $month = $monthData->first()->month;
                $poExFtyData = $monthWisePoExFtyData[$month] ?? [];

                return [
                    'month' => $month,
                    'total' => $monthData->sum('total'),   // Sum of all totals for the month
                    'qty' => $monthData->sum('qty'),       // Sum of all quantities for the month
                    'value' => number_format($monthData->sum('value'),2,'.',''),   // Sum of all values for the month
                    'out_qty' => collect($poExFtyData)->sum('qty'),
                    'out_value' => number_format(collect($poExFtyData)->sum('po_value'),2,'.',''),
                    'units' => $monthData->pluck('units')->flatten(1)->groupBy('unit')->map(function ($unitData) use ($poExFtyData){
                        $unit = $unitData->first()->unit;
                        $unitOutData = collect($poExFtyData)->where('unit',$unit);
                        return [
                            'unit' => $unit,
                            'total' => $unitData->sum('total'),  // Sum of totals per unit
                            'qty' => $unitData->sum('qty'),      // Sum of quantities per unit
                            'value' => number_format($unitData->sum('value'),2,'.',''),  // Sum of values per unit
                            'out_qty' => collect($unitOutData)->sum('qty'),
                            'out_value' => number_format(collect($unitOutData)->sum('po_value'),2,'.',''),
                            'buyers' => $unitData->pluck('buyers')->flatten(1)->groupBy('buyer')->map(function ($buyerData) use ($unitOutData){
                                $buyer = $buyerData->first()->buyer;
                                return [
                                    'buyer' => $buyer,
                                    'qty' => $buyerData->sum('qty'),  // Sum of quantities per buyer
                                    'out_qty' => collect($unitOutData)->where('buyer',$buyer)->sum('qty')
                                ];
                            })
                        ];
                    })->keyBy('unit')
                ];
            })->sortBy('month')->keyBy('month');

            // dd($receivableExFactoryData);
            //         $receivableExFactoryData = collect($receivableSummary)->sortBy('year_month')->groupBy('year_month', true)
            //             ->map(function($q, $ym){
            //                 return [
            //                     'year_month' => date('Y-M', strtotime($ym)),
            //                     'qty' => $q->sum('qty'),
            //                     'value' => $q->sum('value'),
            //                 ];
            //             });
            $receivableExFactoryQty = collect($receivableExFactoryData)->sum('qty');
            $receivableExFactoryValue = collect($receivableExFactoryData)->sum('value');
            // dd($receivableExFactoryData);

            $data['receivable_exfactory_summary'] = [
                'data' => $receivableExFactoryData,
                'qty' => $receivableExFactoryQty,
                'value' => $receivableExFactoryValue,
            ];
            $data['po_stage_bank'] = $unitBankData;
            $totalOrderQty = collect($order_data)->sum('order_qty')??0;
            $totalOrderValue = collect($order_data)->sum('value')??0;
            $totalOrderChangedQty = collect($order_data)->sum('changed_qty')??0;
            $totalOrderChangedValue = collect($order_data)->sum('changed_value')??0;

            $data['unit_bank_summary'] = [
                'invoice' => $invoiceBankSummary,
                'bl' => $blBankSummary,
                'po_received' => $receivedBankSummary,
                // 'po' => $poBankSummary,
            ];
            // dd($unitBankData);
            $data['po_confirm_data']['order'] = [
                'data' => collect($order_data),
                'total_qty' => $totalOrderQty,
                'total_value' => round($totalOrderValue),
                'extend_status' => false
            ];
            $data['po_confirm_data']['PO'] = [
                'data' => collect($currentMonPoData)->sortBy('table_sl'),
                'total_qty' => $currentMonthExportedQty,
                'total_value' => round($currentMonthExportedValue),
                'total_short_qty' => collect($currentMonPoData)->sum('short_qty'),
                'total_short_value' => round(collect($currentMonPoData)->where('short_qty','>',0)->sum('po_value')),
                'toatl_not_shipped_qty' => $currentMonthExportedQty - collect($currentMonPoData)->sum('short_qty'),
                'toatl_not_shipped_value' => round(collect($currentMonPoData)->where('short_qty','<=',0)->sum('po_value')),
                'extend_status' => false
            ];

            // dd($currentMonPoData->sum('actual_po_qty'),$currentMonthExportedQty);
            // $data['po_confirm_data']['Confirm'] = [
            //     'data' => collect($exportPo)->sortBy('invoice_no'),
            //     'total_qty' => $exportQty,
            //     'total_value' => $exportValue,
            // ];
            // dd($order_data, $currentMonPoData, $invoiceBlStageData, $exportReceiveData);
            // dd($currentMonPoData);

            $data['details_data'] = [
                // 'total_value' => round($totalValue),
                // 'total_rim_received_value' => round($totalRimValue, 2),
                // 'total_qty' => round($poQty),
                'po_short_data' => $shortData,
                'order_stage_changed_data' => collect($order_data)->where('changed_qty','>',0)->all(),
                'order_stage_data' => collect($order_data)->groupBy('po_ex_month')->map(function($m,$key){
                    $month = (Object)[];
                    $month->month =  date('M-y',strtotime($key));
                    $month->units = collect($m)->groupBy('unit')->map(function($u,$ukey){
                        $unit = (Object)[];
                        $unit->unit = $ukey;
                        $unit->unit_id = collect($u)->first()->unit_id;
                        $unit->orders  = $u;
                        $unit->buyers    = collect($u)->groupBy('buyer')->map(function($b,$bkey){
                            return (Object)['buyer' => $bkey,'qty' => collect($b)->sum('order_qty')];
                        })->values()->sortBy('qty');
                        $unit->total    = collect($u)->count();
                        $unit->qty    = collect($u)->sum('order_qty');
                        $unit->value  = number_format(collect($u)->sum('value'),2,'.','');
                        return $unit;
                    })->values()->sortBy('unit_id');
                    $month->total    = collect($month->units)->sum('total');
                    $month->qty    = collect($month->units)->sum('qty');
                    $month->value  = number_format(collect($month->units)->sum('value'),2,'.','');
                    return $month;
                })->values(),
                // 'order_stage_data' => collect($order_data)->groupBy('unit')->map(function($q,$key){
                //     $unit = (Object)[];
                //     $unit->unit = $key;
                //     $unit->unit_id = collect($q)->first()->unit_id;
                //     $unit->buyers = collect($q)->groupBy('buyer')->map(function($b,$bkey){
                //         $buyer = (Object)[];
                //         $buyer->buyer  = $bkey;
                //         $buyer->buyer_id  = collect($b)->first()->b_id;
                //         $buyer->orders = $b;
                //         $buyer->month_qty = implode(', ',collect($b)->groupBy('po_ex_month')->map(function($m,$moyr){
                //             return date('M-y',strtotime($moyr)).' - '.$m->sum('order_qty');
                //         })->values()->all());
                //         $buyer->total    = collect($b)->count();
                //         $buyer->qty    = collect($b)->sum('order_qty');
                //         $buyer->value  = number_format(collect($b)->sum('value'),2,'.','');
                //         return $buyer;
                //     })->values()->keyBy('buyer_id');
                //     $unit->total    = collect($unit->buyers)->sum('total');
                //     $unit->qty    = collect($unit->buyers)->sum('qty');
                //     $unit->value  = number_format(collect($unit->buyers)->sum('value'),2,'.','');
                //     return $unit;
                // })->values()->keyBy('unit_id'),
                'po_stage_changed_data' => collect($currentMonPoData)->where('changed_qty','>',0)->all(),
                'po_stage_current_data' => collect($currentMonPoData)->groupBy('po_ex_month')->map(function($m,$key){
                    $month = (Object)[];
                    $month->month =  date('M-y',strtotime($key));
                    $month->units = collect($m)->groupBy('unit')->map(function($u,$ukey){
                        $unit = (Object)[];
                        $unit->unit = $ukey;
                        $unit->unit_id = collect($u)->first()->unit_id;
                        $unit->pos  = $u;
                        $unit->buyers    = collect($u)->groupBy('buyer')->map(function($b,$bkey){
                            return (Object)['buyer' => $bkey,'qty' => collect($b)->sum('qty')];
                        })->values()->sortBy('qty');
                        $unit->total    = collect($u)->count();
                        $unit->qty    = collect($u)->sum('qty');
                        $unit->value  = number_format(collect($u)->sum('po_value'),2,'.','');
                        return $unit;
                    })->values()->sortBy('unit_id');
                    $month->total    = collect($month->units)->sum('total');
                    $month->qty    = collect($month->units)->sum('qty');
                    $month->value  = number_format(collect($month->units)->sum('value'),2,'.','');
                    return $month;
                })->values(),
                // 'po_stage_current_data' => collect($currentMonPoData)->groupBy('unit')->map(function($q,$key){
                //     $unit = (Object)[];
                //     $unit->unit = $key;
                //     $unit->unit_id = collect($q)->first()->unit_id;
                //     $unit->buyers = collect($q)->groupBy('buyer')->map(function($b,$bkey){
                //         $buyer = (Object)[];
                //         $buyer->buyer  = $bkey;
                //         $buyer->buyer_id  = collect($b)->first()->b_id;
                //         $buyer->pos = $b;
                //         $buyer->month_qty = implode(', ',collect($b)->groupBy('po_ex_month')->map(function($m,$moyr){
                //             return date('M-y',strtotime($moyr)).' - '.$m->sum('qty');
                //         })->values()->all());
                //         $buyer->total    = collect($b)->count();
                //         $buyer->qty    = collect($b)->sum('qty');
                //         $buyer->value  = number_format(collect($b)->sum('po_value'),2,'.','');
                //         return $buyer;
                //     })->values()->keyBy('buyer_id');
                //     $unit->total    = collect($unit->buyers)->sum('total');
                //     $unit->qty    = collect($unit->buyers)->sum('qty');
                //     $unit->value  = number_format(collect($unit->buyers)->sum('value'),2,'.','');
                //     return $unit;
                // })->values()->keyBy('unit_id'),
                'po_stage_previous_data' => $preMonPoData,
                'po_stage_previous_summary' => $preMonGroupSummary,
                'po_stage_next_data' => $nextMonPoData,
                'po_stage_next_summary' => $nextMonGroupSummary,
                'invoice_stage_data' => $invCurrentData,
                'bl_stage_data' => $blCurrentData,
                'received_stage_data' => $rdtPo,
                'invoice_bl_stage_data' => $invoiceBlStageData,
                'received_rim_stage_data' => $exportReceiveData,
                'sample_courier_po_stage_data' => count($sampleCourierPoData) > 0 ? $sampleCourierPoData->map(function($q) use (&$serial){
                    $q->serial = $serial++;
                    return $q;
                }) : [],
                'sample_courier_order_stage_data' => count($courier_order_data) > 0 ? $courier_order_data->map(function($q) use (&$serial){

                    $q->serial = $serial++;
                    return $q;
                }) : [],
                'overdue_data' => $overDueData,
            ];
            $data['summary'] = [
                'total_value' => round($totalValue),
                'total_rim_received_value' => round($totalRimValue),
                'total_qty' => round($poQty),
                'order_stage_qty' => round($totalOrderQty),
                'order_stage_value' => round($totalOrderValue),
                'order_stage_changed_qty' => round($totalOrderChangedQty),
                'order_stage_changed_value' => round($totalOrderChangedValue),
                'po_stage_changed_qty' => round(collect($currentMonPoData)->where('changed_qty','>',0)->sum('changed_qty')),
                'po_stage_changed_value' => round(collect($currentMonPoData)->where('changed_qty','>',0)->sum('changed_value')),
                'po_stage_qty' => round($poStageQty),
                'po_stage_short_qty' => round($shortQty),
                'po_stage_current_qty' => round($currentMonthExportedQty),
                'po_stage_current_value' => round($currentMonthExportedValue),
                'shipmentOnTimeQty' => round($shipmentOnTimeQty),
                'shipmentOnTimeValue' => round($shipmentOnTimeValue),
                'shipmentFailedQty' => round($shipmentFailedQty),
                'shipmentFailedValue' => round($shipmentFailedValue),
                'po_stage_previous_qty' => round($preMonthExportedQty),
                'po_stage_next_qty' => round($nextMonthExportedQty),
                'po_stage_short_value' => round($shortValue),
                'po_stage_value' => round($poStageValue),
                'po_stage_percent' => ($poStageQty > 0 && $poQty > 0)?round(($poStageQty/$poQty)*100, 2):0,
                'invoice_stage_qty' => round($noBlQty),
                'invoice_stage_without_excess_qty' => round($invoiceStageQty),
                'invoice_stage_excess_qty' => round($excessQty),
                'invoice_stage_value' => round($noBlValue),
                'invoice_stage_percent' => ($invoiceStageQty > 0 && $poQty > 0)?round(($invoiceStageQty/$poQty)*100, 2):0,
                'bl_stage_qty' => round($blStageQty),
                'bl_stage_value' => round($blStageValue),
                'bl_stage_percent' => ($blStageQty > 0 && $poQty > 0)?round(($blStageQty/$poQty)*100, 2):0,
                'received_stage_qty' => round($rdtStageQty),
                'received_stage_value' => round($rdtStageValue),
                'received_stage_percent' => ($rdtStageQty > 0 && $poQty > 0)?round(($rdtStageQty/$poQty)*100, 2):0,
                'courier_stage_po_qty' => $sampleCourierPoData->sum('qty') ?? 0,
                'courier_stage_po_value' => $sampleCourierPoData->sum('po_value') ?? 0,
                'courier_stage_order_qty' => $courier_order_data->sum('order_qty') ?? 0,
                'courier_stage_order_value' => $courier_order_data->sum('po_value') ?? 0,
                'invoice_bl_qty' => round(collect($invoiceBlStageData)->sum('po_qty')??0),
                'invoice_bl_value' => round(collect($invoiceBlStageData)->sum('value')??0),
                'export_receive_value' => round($exportReceiveInvValue),
                'export_receive_qty' => round($exportReceiveInvQty),
                'overdue_value' => round($totalOverDueValue),
                'overdue_statement_rcv_value' => round($totalOverDueStatementRcvValue),
                'jnf_overdue_value' => round($JNFOverDueValue),

                'current_rim_value' => round($currentRimValue),
                'due_rim_value' => round($dueRimValue),
                'advance_rim_value' => round($advanceRimValue),
            ];

            $data['total_qty']   = collect($data['master_data'])->sum('po_qty');
            $data['total_value'] = number_format(collect($data['master_data'])->sum('value'),2,'.','');
            $data['run_time']   = date('d-M-Y h:i A');
            $data['from_date'] = $from_date;
            $data['to_date'] = $to_date;
            if(!MonthlyReceivableHistory::where('snap_date',date('Y-m-d'))->exists())
            {
                $result = MonthlyReceivableHistory::create([
                    'snap_date' => date('Y-m-d'),
                    'from_date' => $from_date,
                    'to_date'   => $to_date,
                    'history'   => $data
                ]);
                if(!$result)
                {
                    DB::table('error')->insert(['msg' => 'Failed to take snapshot of monthly receivable report']);
                }
            }
            
        } catch (\Exception $th) {
            dd($th->getMessage());
            DB::table('error')->insert(['msg' => $th->getMessage()]);
        }
    }

    public function summaryExfactoryData($data, $qty_column, $value_column)
    {
        return collect($data)->groupBy('po_ex_month')->map(function($m,$key) use($qty_column, $value_column) {
                $month = (Object)[];
                $month->month =  date('M-y',strtotime($key));
                $month->units = collect($m)->groupBy('unit')->map(function($u,$ukey) use($qty_column, $value_column) {
                    $unit = (Object)[];
                    $unit->unit = $ukey;
                    $unit->unit_id = collect($u)->first()->unit_id;
                    // $unit->orders  = $u;
                    $unit->buyers    = collect($u)->groupBy('buyer')->map(function($b,$bkey) use($qty_column, $value_column){
                        return (Object)['buyer' => $bkey,'qty' => collect($b)->sum($qty_column)];
                    })->values()->sortBy('qty');
                    $unit->total    = collect($u)->count();
                    $unit->qty    = collect($u)->sum($qty_column);
                    $unit->value  = number_format(collect($u)->sum($value_column),2,'.','');
                    return $unit;
                })->values()->sortBy('unit_id');
                $month->total    = collect($month->units)->sum('total');
                $month->qty    = collect($month->units)->sum('qty');
                $month->value  = number_format(collect($month->units)->sum('value'),2,'.','');
                return $month;
            })->values();
    }

    public function summarizeData($data, $groupByField, $sumField) {
        return collect($data)->groupBy($groupByField, true)->map(function($group) use ($sumField) {
            return (object)[
                'data' => collect($group)->groupBy('bank', true)->map(function($bankGroup, $bank) use ($sumField) {
                    return [
                        'bank' => $bank ?? 'No Bank',
                        'value' => $bankGroup->sum($sumField) ?? 0
                    ];
                }),
                'total' => $group->sum($sumField)
            ];
        });
    }


    public function populateUnitBankData($unitData, $units, $banks, $stage) {
        return collect($units)->flatMap(function($unit) use ($unitData, $banks, $stage) {
            return collect($banks)->map(function($bank) use ($unitData, $unit, $stage) {
                $unitSummary = $unitData[$unit] ?? null;
                if ($unitSummary && isset($unitSummary->data[$bank])) {
                    return [
                        'stage' => $stage,
                        'unit' => $unit,
                        'bank' => $bank ?? 'No Bank',
                        'value' => $unitSummary->data[$bank]['value'],
                        'key' => $unit . '-' . $bank
                    ];
                }
            })->filter();
        })->values();
    }
}
