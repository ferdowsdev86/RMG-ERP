<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportPaymentDataOracleTransfer extends Command
{

    protected $signature = 'oracle:export-payment';

    protected $description = 'Transfer Export Bank Advice Data To Oracle Server';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        DB::beginTransaction();
        try {
            // $startDateTime = date('Y-m-d 00:00:01');
            $dateTime = date('Y-m-d 23:59:59');
            $oracleDB = oracle_db();

            $exports = DB::table('mbmcomm.export_master as e')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('hr_unit as unit','f.hr_unit','=','unit.hr_unit_id')
            ->leftJoin('mr_country as c', 'e.country_id', '=', 'c.cnt_id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('mr_buyer as byr', 's.mr_buyer_b_id', '=', 'byr.b_id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', 'elc.id')
            ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', 'buyer.b_id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
            ->leftJoin('mbmcomm.setup_shipping_mode as ssm', 'e.ship_mode_id', '=', 'ssm.id')
            ->leftJoin('mbmcomm.setup_shipping_company_name as sc', 'e.shipping_company_id', '=', 'sc.id')
            ->leftJoin('mbmcomm.setup_export_hub_name as h', 'e.hub_id', '=', 'h.id')
            ->leftJoin('mbmcomm.cm_bank_advice_child as ba', 'e.id', '=', 'ba.export_master_id')
            ->select('e.id',
            'f.file_no as fno','e.invoice_no as invno','e.invoice_date as invdt','e.exp_no as expno','e.exp_date as expdt',
            DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM'
            WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC'
            WHEN COALESCE(b.short_code,leanb.short_code)='CTA' THEN 'CTB'
             ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
            DB::raw("(CASE WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
            WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
            WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
            WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
            WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
            WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
            WHEN COALESCE(byr.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
             ELSE COALESCE(byr.b_shortname,buyer.b_shortname) END) as byr"),
            'unit.hr_unit_short_name as unit', 'e.elc_no as elcno',DB::raw("null as qy"),DB::raw("'NQ' as qcat"),
            'e.item','e.garment_description as gdes','e.fabric_description as fbdes',
            DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = e.id) pkg"),
            'ssm.shipping_mode_name as smode',DB::raw("(REPLACE(FORMAT(e.total_invoice_value,2),',','')) as value"),
            'c.cnt_name as dest',DB::raw("(SELECT SUM(carton_qty) FROM mbmcomm.export_child_po_info AS exp_child WHERE exp_child.export_master_id = e.id) qty"),
            'e.total_invoice_qty as qty_pcs','e.ex_factory_date as ex_fty','e.vessel_sail as vsl_sail',
            'e.staffing_date as stfg','e.mother_vessel as vsl1',
            'e.eta_feeder as eta_bd',
            'e.etd_feeder as etd_bd',
            'sc.ship_company_name as sco1','e.bl_no as tdn1','e.bl_date as td1dt',
            'e.forwarder_name as sco2','h.hub_name as hub','e.feeder_vessel as vsl2',
            'e.etd_hub_date as etd_hub',
            'e.eta_destination_date as eta_dest',
            DB::raw("null as doc2consol"),
            DB::raw("null as tdrdt"),
            'e.bank_sub_date as bsd',
            DB::raw("null as icrd"),DB::raw("null as ds_la"),DB::raw("null as la_rd"),
            DB::raw("null as vrd"),DB::raw("null as visano"),DB::raw("null as shp_dt"),DB::raw("null as shpline"),
            'e.cus_noting as cus_noting',
            'e.vessel_berth as vsl_berth',
            'e.shipping_bill_no as ship_bill_no',
            'e.shipping_bill_date as ship_bill_dt',
            DB::raw("null as pb_pg_no"),DB::raw("null as pb_vl_no"),DB::raw("null as cnf_bill_rcv_dt"),DB::raw("null as negcoldt"),
           'e.doc_sub_buyer_date as doc_sub_2_byr','e.examine_date as ex_dt','e.bank_bill_no as billno','e.courier_no as dhlno_bnk',
           'e.courier_date as dhldt_bnk','e.description_date as discrpdt','ba.rdt','ba.rim_value as ram',
           'ba.rate as exrate','ba.fc_amount as fcamt','ba.cd_amount as cdamt','e.statement_date as st_dt',
           DB::raw("null as epz"),'e.feeder_mode as freight_typ','e.fcr_no',
           'e.fcr_date','ba.fcc_charge as fcc_charge_usd',
            )
            ->whereNotNull('e.ex_factory_date')
            ->whereNotNull('ba.rim_value')
            ->whereNotNull('ba.rdt')
            ->where('ba.created_at','<=',$dateTime)
            ->where('e.oracle_status','<>',1)
            ->orderBy('e.id','asc')
            ->get();
            if(!$exports->isEmpty())
            {
                $exp_po = DB::table('mbmcomm.export_child_po_info as a')
                ->join('mr_order_entry as b', 'a.mr_order_entry_order_id', '=', 'b.order_id')
                ->join('mr_style as c', 'b.mr_style_stl_id', '=', 'c.stl_id')
                ->join('mr_purchase_order as d', 'a.mr_purchase_order_id', '=', 'd.po_id')
                ->leftJoin('mr_material_color as m','d.clr_id','=','m.clr_id')
                ->select(
                    'a.id', 'a.mr_purchase_order_id as po_id', 'd.po_no', 'b.order_code', 'c.stl_no','a.cat_no',
                    'a.inv_qty', 'a.unit_price', 'a.cbm', 'a.gross_weight', 'a.net_weight','a.net_net_weight',
                    'a.carton_qty', 'a.value', 'd.carton_size', 'a.hs_code_id','a.fabric_description',
                    'a.garment_description','m.clr_name as pc9','d.buyer_contract','a.lot_no','a.export_master_id','d.po_qty','d.selling_fob',DB::raw("(d.po_qty * d.selling_fob) as po_value")
                )
                ->whereIn('a.export_master_id',collect($exports)->pluck('id')->all())
                ->get()->groupBy('export_master_id');

                $exports = collect($exports)->map(function($p) use ($exp_po){
                    $p->po_list = isset($exp_po[$p->id]) ?  $exp_po[$p->id] : [];
                    $p->hs_code = "";
                    $p->weight = 0;
                    $p->cbm = 0;
                    $p->f_td1dt = 'Y';
                    if(count($p->po_list) > 0)
                    {
                        $hs_codes = collect(DB::table('mbmcomm.garment_hs_code')->whereIn('id', collect($p->po_list)->pluck('hs_code_id')->unique()->all())->get())->pluck('hs_code')->all();
                        $p->hs_code = rtrim(implode(', ', $hs_codes), ',');
                        $p->weight = number_format(collect($p->po_list)->sum('net_weight'),2,'.','');
                        $p->cbm = number_format(collect($p->po_list)->sum('cbm'),2,'.','');
                    }
                    $p->smode = substr(str_replace(['/Ship', 'Land/'], ['', ''], $p->smode),0,1);
                    $p->inputdt = date('Y-m-d');
                    $p->userid = 'E';
                    return $p;
                });
                $invoices = [];
                foreach ($exports as $key => $value) {
                    DB::table('mbmcomm.export_master')->where('id',$value->id)->update(['oracle_status' =>  1]);
                    $oracleDB->table('insert_erp_export_recognation')->insert(collect($value)->except(['id','po_list'])->all());
                    $invoices[] = $value->invno;
                }
                if(count($invoices) > 0)
                {
                    $message = "Total invoices = ".count($exports).", inserted = ".count($invoices).", Failed = ".(count($exports) - count($invoices))." Time ".date('Y-m-d H:i:s');
                    $history = json_encode($invoices);
                    DB::table('error')->insert([
                        'msg' => $message,
                        'history' => $history
                    ]);
                }else{
                    DB::table('error')->insert([
                        'msg' => 'No export invoice payment data transfer to oracle Time '.date('Y-m-d H:i:s'),
                        'history' => json_encode([])
                    ]);
                }
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $this->error('Export Payment Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
    }
}
