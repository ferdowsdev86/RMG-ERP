<?php

namespace App\Models\Commercial;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class OracleCashIncentiveMaster extends Model
{
	protected $table = 'mbmcomm.oracle_cash_incentive_master';
	protected $primaryKey = 'id';
    protected $guarded = [];

    protected $dates = [
        'created_at', 'updated_at'
    ];

    public static function ci_master(int $id)
    {
        return DB::table('mbmcomm.cm_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->select('cim.*','f.file_no','u.hr_unit_name as unit_name','u.hr_unit_address as unit_address')
        ->where('cim.id',$id)
        ->first();
    }

    public static function invoice_list(int $id)
    {
        return DB::table('mbmcomm.cm_cash_incentive_child as cic')
        ->select('e.id as export_id','e.invoice_no',DB::raw('DATE_FORMAT(e.invoice_date,"%d-%b-%y") as invoice_date'),'e.exp_no',
        DB::raw('DATE_FORMAT(e.exp_date,"%d-%b-%y") as exp_date'),
        DB::raw('DATE_FORMAT(e.vessel_sail,"%d-%b-%y") as vessel_sail'),'s.mr_buyer_b_id','e.total_invoice_qty','e.total_invoice_value',
        'cic.rim_value','b.b_name as buyer_name','b.b_shortname','bn.bank_name','bn.short_code as bank_short_code','c.cnt_name',
        'p.port_name','bb.address as bank_address','cr.currency_symbol',
        DB::raw('DATE_FORMAT(e.bank_sub_date,"%d-%m-%Y") as bank_sub_date'),'e.cm_sales_contract_id','s.lc_contract_no',
        DB::raw('DATE_FORMAT(s.contract_issue_date,"%d-%b-%y") as lc_contract_date'),'e.fabric_description')
        ->leftJoin('mbmcomm.export_master as e','cic.export_master_id','e.id')
        ->leftJoin('cm_sales_contract as s','e.cm_sales_contract_id','s.id')
        ->leftJoin('mr_buyer as b','s.mr_buyer_b_id','b.b_id')
        ->leftJoin('bank as bn','s.btb_bank_id','bn.id')
        ->leftJoin('bank_branch as bb','s.buyer_bank_branch_id','bb.id')
        ->leftJoin('mr_country as c','e.country_id','c.cnt_id')
        ->leftJoin('mr_port as p','e.mr_port_id','p.id')
        ->leftJoin('currencies as cr','s.currency_id','cr.id')
        ->where('cic.cash_incentive_master_id',$id)
        ->orderBy('cic.id','asc')
        ->get();
    }
}
