<?php

namespace App\Models\Commercial;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
class CashIncentiveMaster extends Model
{
	protected $table = 'mbmcomm.cm_cash_incentive_master';
	protected $primaryKey = 'id';
	protected const VESSEL_SAIL_DATE = '2024-02-01';
	protected const VESSEL_SAIL_DATE2 = '2024-07-01';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function ci_master(int $id)
    {
        $data = DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->leftJoin('bank as bnk','cim.lean_bank_id','bnk.id')
        ->leftJoin('bank as bbnk','cim.buyer_bank_id','bbnk.id')
        ->leftJoin('bank_branch as bb','cim.buyer_bank_branch_id','bb.id')
        ->leftJoin('bank_branch as lb','cim.lean_bank_branch_id','lb.id')
        ->leftJoin('users as usr','cim.bank_authorizer','usr.id')
        ->select('cim.*','f.file_no','u.hr_unit_name as unit_name','u.hr_unit_name_bn as unit_name_bn','u.hr_unit_address as unit_address','u.hr_unit_logo','u.hr_unit_telephone','b.b_name',
        'bnk.bank_name as lean_bank',
        'bbnk.bank_name as buyer_bank',
        'lb.address as lean_bank_address',
        'bb.address as buyer_bank_address',
        DB::raw("(CASE WHEN bnk.short_code='DBL' THEN 'DBM' WHEN bnk.short_code='HSBC' THEN 'HBC' ELSE bnk.short_code END) as short_code"),
        DB::raw("(CASE WHEN bbnk.short_code='DBL' THEN 'DBM' WHEN bbnk.short_code='HSBC' THEN 'HBC' ELSE bbnk.short_code END) as byr_bank_short_code"),
        DB::raw("(CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
        WHEN b.b_shortname = 'H&M' THEN 'HNM'
        WHEN b.b_shortname = 'G-STAR' THEN 'GST'
        WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
        WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
        WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
        WHEN b.b_shortname = 'Next' THEN 'NXT'
         ELSE b.b_shortname END) as b_shortname"),
         'usr.name as bank_authorizer_name','usr.associate_id'
        )
        ->where('cim.id',$id)
        ->first();
        $data->bank_authorizer_designation = $data->associate_id ? DB::table('hr_as_basic_info as i')->join('hr_designation as d','i.as_designation_id','d.hr_designation_id')->where('associate_id',$data->associate_id)->value('hr_designation_name') : '';
        $data->buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',$data->buyer_id)->value('address');

        $sales_contracts = json_decode($data->sc_lc_info);
        $data->sc_lc_info = $sales_contracts;
        $data->exp_certificate = json_decode($data->exp_certificate);

        $data->sales_contracts = collect($sales_contracts)->map(function($lc){
            $lc->contract_value = $lc->sc_lc_value;
            $lc->contract_date = date('d-M-Y',strtotime($lc->sc_lc_date));
            $lc->lc_contract_date = date('d-m-Y',strtotime($lc->sc_lc_date));
            $lc->text = $lc->sc_lc_no.' DT '.$lc->lc_contract_date.' FOR US$'.number_format($lc->contract_value,2,'.',',');
            return $lc;
        });
        $data->sales_contracts_value = number_format(collect($data->sales_contracts)->sum('contract_value'),2,'.',',');
        $data->sales_contract_text = count($data->sales_contracts) > 2 ? rtrim(implode(', ',collect($data->sales_contracts)->pluck('text')->all()),',') : rtrim(implode(' & ',collect($data->sales_contracts)->pluck('text')->all()),'&');
        $data->sc_code = count(collect($sales_contracts)->pluck('reference_code')->filter()->values()->all()) > 0 ? collect($sales_contracts)->pluck('reference_code')->filter()->values()->all()[0] : "";
        $data->erp_code = $data->code;
        return $data;
    }


    public static function already_submitted_invoice_list($file_no,$incentive_type)
    {
        return DB::table('mbmcomm.cm_cash_incentive_child as oc')
            ->join('mbmcomm.cm_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
            ->join('cm_file as f','om.file_id','f.id')
            ->select('oc.invoice_no','oc.invoice_source','om.incentive_type','f.file_no')
            ->where('f.file_no',$file_no)
            ->when($incentive_type,function($q) use ($incentive_type){
                if(in_array($incentive_type,[0.3,0.5,1]))
                {
                    $q->whereIn('om.incentive_type',[0.3,0.5,1]);
                }else{
                    $q->whereIn('om.incentive_type',[2,3,4]);
                }

            })
            ->orderBy('oc.id','asc')
            ->get();
    }
    public static function opposite_incentive_submitted_invoice_list($file_no,$incentive_type)
    {
        return DB::table('mbmcomm.cm_cash_incentive_child as oc')
            ->join('mbmcomm.cm_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
            ->join('cm_file as f','om.file_id','f.id')
            ->select('oc.invoice_no','oc.invoice_source','om.incentive_type','f.file_no',
            'oc.vsl_sail','oc.rim_value','oc.rdt','oc.fread_amount','oc.insurance_amount')
            ->where('f.file_no',$file_no)
            ->when($incentive_type,function($q) use ($incentive_type){
                $q->where('om.incentive_type',$incentive_type);
            })
            ->orderBy('oc.id','asc')
            ->get();
    }



    public static function invoice_list($id)
    {
        return DB::table('mbmcomm.cm_cash_incentive_child as oc')
            ->join('mbmcomm.cm_cash_incentive_master as om','oc.cash_incentive_master_id','om.id')
            ->join('cm_file as f','om.file_id','f.id')
            ->leftJoin('hr_unit as c', 'om.unit_id', 'c.hr_unit_id')
            ->select('oc.*','om.incentive_type','f.file_no','om.unit_id',
            'c.hr_unit_short_name as unit',
            DB::raw("CASE WHEN oc.invoice_source = '2' THEN CONCAT(SUBSTR(f.file_no,3),oc.invoice_no) ELSE REPLACE(oc.invoice_no,'-','_') END as inv_no"),
            DB::raw("DATE_FORMAT(oc.invoice_date,'%d-%b-%y') as invdt"),
            "oc.invoice_date as inv_dt",
            DB::raw("DATE_FORMAT(oc.exp_date,'%d-%b-%y') as expdt"),
            "oc.exp_date as exp_dt",
            "oc.vsl_sail",
            DB::raw("DATE_FORMAT(oc.vsl_sail,'%d-%b-%y') as vslsail"),
            DB::raw("DATE_FORMAT(oc.vsl_sail,'%d/%m/%Y') as vsl_sail_dt"),
            "oc.rdt",
            DB::raw("DATE_FORMAT(oc.rdt,'%d-%b-%y') as rcvdt"),
            "oc.ship_bill_no",
            DB::raw("DATE_FORMAT(oc.ship_bill_date,'%d-%b-%y') as ship_bill_date"),
            DB::raw("DATE_FORMAT(DATE_ADD(oc.rdt, INTERVAL 1 MONTH),'%b-%y') as report_month"),
            DB::raw("CONCAT(CONCAT(SUBSTR(oc.exp_no,1,4),'-',SUBSTR(oc.exp_no,5,6)),'-',SUBSTR(oc.exp_no,11)) as export_number"),
            )
            ->where('oc.cash_incentive_master_id',$id)
            ->orderBy('oc.exp_number','asc')
            ->get();
    }

    public static function erp_invoice_list($file_no,$incentive_type,$already_submitted_invoice_list = null)
    {
        return DB::table("mbmcomm.cm_bank_advice_child as bac")
        ->join('mbmcomm.export_master as em','bac.export_master_id','em.id')
        ->join('cm_file as f', 'em.file_id', 'f.id')
        ->join('hr_unit as c', 'f.hr_unit', 'c.hr_unit_id')
        ->leftJoin('cm_sales_contract as b', 'em.cm_sales_contract_id', 'b.id')
        ->leftJoin('bank as lean_bnk', 'b.lc_open_bank_id', 'lean_bnk.id')
        ->leftJoin('mr_buyer as g', 'b.mr_buyer_b_id', 'g.b_id')
        ->leftJoin('mbmcomm.elc as elc', 'em.elc_id', 'elc.id')
        ->leftJoin('mr_buyer as buyer', 'elc.buyer_id', 'buyer.b_id')
        ->leftJoin('bank as leanb', 'elc.lean_bank_id', 'leanb.id')
        ->join('mr_country as des', 'em.country_id', 'des.cnt_id')
        ->select('em.invoice_no','em.invoice_date','em.exp_no','em.exp_date','em.elc_no','em.total_invoice_qty as invoice_qty','em.total_invoice_value as invoice_value',
        'des.cnt_name as country','em.vessel_sail as vsl_sail','bac.rim_value','bac.rdt','em.feeder_dollar_amount as fread_amount','em.insurance_dollar_amount as insurance_amount',
        DB::raw("null as net_fob_value"),DB::raw("null as incentive_value"),'em.garment_description as goods_description','em.fabric_description as fabric_description',
        DB::raw("REPLACE(em.invoice_no,'-','_') as inv_no"),DB::raw("'1' AS invoice_source"),'em.shipping_bill_no as ship_bill_no','em.shipping_bill_date as ship_bill_date',
        DB::raw("(CASE WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(lean_bnk.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(lean_bnk.short_code,leanb.short_code) END) as bnk"),
            DB::raw("(CASE WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'LEVIS' THEN 'LVI'
            WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'H&M' THEN 'HNM'
            WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'G-STAR' THEN 'GST'
            WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'TOPTEN' THEN 'TEN'
            WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'SANMAR' THEN 'SMR'
            WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'JAAGO' THEN 'JGO'
            WHEN COALESCE(g.b_shortname,buyer.b_shortname) = 'Next' THEN 'NXT'
             ELSE COALESCE(g.b_shortname,buyer.b_shortname) END) as byr"),'em.bank_bill_no as bill_no',
             DB::raw("CONCAT(CONCAT(SUBSTR(em.exp_no,1,4),'-',SUBSTR(em.exp_no,5,6)),'-',SUBSTR(em.exp_no,11)) as export_number"),
             DB::raw("SUBSTR(em.exp_no,5,6) as exp_number")
             )
        ->where('f.file_no',$file_no)
        ->whereNotNull('bac.rim_value')
        ->when(in_array($incentive_type,[2,3,4]),function($q){
            $q->where('des.incentive_type',4);
        })
        ->when(in_array($incentive_type,[0.5,3]),function($q){
            $q->where('em.vessel_sail','>=',self::VESSEL_SAIL_DATE);
        })
        ->when(in_array($incentive_type,[0.3,2]),function($q){
            $q->where('em.vessel_sail','>=',self::VESSEL_SAIL_DATE2);
        })
        ->when(collect($already_submitted_invoice_list)->where('invoice_source',1)->count() > 0,function($q) use ($already_submitted_invoice_list){
            $q->whereNotIn('em.invoice_no',collect($already_submitted_invoice_list)->where('invoice_source',1)->pluck('invoice_no')->all());
        })
        ->orderBy('em.exp_no','asc')
        ->get();
    }

    public static function oracle_invoice_list($file_no,$incentive_type,$already_submitted_invoice_list = null)
    {
        $oracleDB = oracle_db();
        return  $oracleDB->table('EXPORT_CASH_INCENTIVE as a')
        ->select('a.invno as invoice_no',DB::raw("to_char(a.invdt,'yyyy-mm-dd') AS invoice_date"),'a.expno as exp_no',DB::raw("to_char(a.expdt,'yyyy-mm-dd') AS exp_date"),
        'a.elcno as elc_no','a.qty_pcs as invoice_qty','a.value as invoice_value','a.dest as country',DB::raw("to_char(a.vsl_sail,'yyyy-mm-dd') AS vsl_sail"),
        'a.ram as rim_value',DB::raw("to_char(a.rdt,'yyyy-mm-dd') AS rdt"),'a.actual_fread_amo as fread_amount','a.insurance_charge as insurance_amount',
        DB::raw("null as net_fob_value"),DB::raw("null as incentive_value"),'a.gdes as goods_description','a.fbdes as fabric_description',
        DB::raw("CONCAT(SUBSTR(a.fno,3),a.invno) as inv_no"),DB::raw("'2' AS invoice_source"),'a.byr','a.bnk','a.billno as bill_no',
        DB::raw("CONCAT(CONCAT(CONCAT(CONCAT(SUBSTR(a.expno,1,4),'-'),SUBSTR(a.expno,5,6)),'-'),SUBSTR(a.expno,11)) as export_number"),
        DB::raw("SUBSTR(a.expno,5,6) as exp_number"),'a.ship_bill_no',DB::raw("to_char(a.ship_bill_dt,'yyyy-mm-dd') AS ship_bill_date"))
        ->where('a.fno',$file_no)
        ->whereNotNull('a.ram')
        ->when(in_array($incentive_type,[2,3,4]),function($q){
            $q->where('a.pct',4);
        })
        ->when(in_array($incentive_type,[0.5,3]),function($q){
            $q->where('a.vsl_sail','>=',self::VESSEL_SAIL_DATE);
        })
        ->when(in_array($incentive_type,[0.3,0.5,3]),function($q){
            $q->where('a.vsl_sail','>=',self::VESSEL_SAIL_DATE2);
        })
        ->when(collect($already_submitted_invoice_list)->where('invoice_source',2)->count() > 0,function($q) use ($already_submitted_invoice_list){
            $q->whereNotIn('a.invno',collect($already_submitted_invoice_list)->where('invoice_source',2)->pluck('invoice_no')->all());
        })
        ->orderBy('a.expno','asc')
        ->get();
    }

    public static function btb_data(int $file_id)
    {
        return DB::table('cm_pi_details as pid')
        ->leftJoin('cm_pi_master as pim','pid.pi_id','pim.id')
        ->join('mbmcomm.btb_child_pi as impi','pim.id','impi.cm_pi_master_id')
        ->join('mbmcomm.btb_master as e','impi.btb_master_id','e.id')
        ->leftJoin('mr_supplier as s','e.mr_supplier_id','s.sup_id')
        ->leftJoin('mr_cat_item as i','pid.mr_cat_item_id','i.id')
        ->leftJoin('mr_cat_item_uom as iu','i.id','iu.mr_cat_item_id')
        ->leftJoin('uom','iu.uom_id','uom.id')
        ->where('e.file_id',$file_id)
        ->where('impi.status','<>',1)
        ->select('pid.*','e.lc_number',DB::raw('DATE_FORMAT(e.lc_date,"%d-%b-%y") as lc_date'),'e.lc_status','e.total_amend_amount',
        'i.item_name','uom.measurement_name as uom','s.sup_id','s.sup_name','e.lc_status','e.lc_currency', 'impi.btb_master_id',
        DB::raw("CASE WHEN e.mr_cat_id = '2,3' THEN 'ACC'
        WHEN e.mr_cat_id = '1' THEN 'FAB' WHEN e.mr_cat_id = '2' THEN 'ACC' WHEN e.mr_cat_id = '3' THEN 'ACC' ELSE 'FAB & ACC' END AS item"))
        ->orderBy('e.lc_status','desc')
        ->orderBy('e.id','asc')
        ->get();
    }
}
