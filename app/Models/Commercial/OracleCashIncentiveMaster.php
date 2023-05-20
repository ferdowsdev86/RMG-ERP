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
        $data = DB::table('mbmcomm.oracle_cash_incentive_master as cim')
        ->leftJoin('cm_file as f','cim.file_id','f.id')
        ->leftJoin('hr_unit as u','cim.unit_id','u.hr_unit_id')
        ->leftJoin('mr_buyer as b','cim.buyer_id','b.b_id')
        ->select('cim.*','f.file_no','u.hr_unit_name as unit_name','u.hr_unit_address as unit_address','b.b_shortname')
        ->where('cim.id',$id)
        ->first();

        $data->buyer_address = DB::table('buyer_addresses')->where('mr_buyer_id',$data->buyer_id)->value('address');

        $sales_contract_ids = explode(',',$data->sales_contracts);
        $data->sales_contract_ids = $sales_contract_ids;

        $sales_contracts = DB::table('cm_sales_contract as sc')
        ->leftJoin('bank as btb_bnk', 'sc.btb_bank_id', '=', 'btb_bnk.id')
        ->leftJoin('bank_branch as bbb', 'sc.buyer_bank_branch_id', '=', 'bbb.id')
        ->select('sc.*','btb_bnk.bank_name','bbb.address as bank_address')
        ->where('sc.file_no_id',$data->file_id)
        ->get();

        $data->sales_contracts = collect($sales_contracts)->map(function($lc){
            $value = DB::table('cm_sales_contract_amend')->where('cm_sales_contract_id',$lc->id)->orderByDesc('id')->first()->contract_value;
            $lc->contract_value = $value;
            $lc->contract_date = date('d-M-Y',strtotime($lc->contract_issue_date));
            $lc->lc_contract_date = date('d-m-Y',strtotime($lc->contract_issue_date));
            $lc->text = $lc->lc_contract_no.' DT '.$lc->lc_contract_date.' FOR US$'.number_format($value,2,'.',',');
            return $lc;
        });
        $data->buyer_bank = isset($data->sales_contracts[0]) ? $data->sales_contracts[0]->bank_name : '';
        $data->buyer_bank_address = isset($data->sales_contracts[0]) ? $data->sales_contracts[0]->bank_address : '';
        $data->sales_contract_text = count($data->sales_contracts) > 2 ? rtrim(implode(', ',collect($data->sales_contracts)->pluck('text')->all()),',') : rtrim(implode(' & ',collect($data->sales_contracts)->pluck('text')->all()),'&');
        $data->sc_code = $data->file_no.'/'.$data->b_shortname.'/'.$data->bank;
        return $data;
    }

    public static function invoice_list(object $data)
    {
        $invoice_list = DB::table('mbmcomm.oracle_cash_incentive_child')
        ->where('cash_incentive_master_id',$data->id)
        ->orderBy('id','asc')
        ->get();

        $oracleDB = oracle_db();

        return collect($oracleDB->table('EXPORT_CASH_INCENTIVE as a')
        ->select('a.*','a.ram as rim_value',DB::raw("to_char(a.invdt,'dd-MON-yyyy') AS invdt"),DB::raw("to_char(a.invdt,'mm/dd/yyyy') AS inv_dt"),
        DB::raw("to_char(a.expdt,'dd-MON-yyyy') AS expdt"),DB::raw("to_char(a.expdt,'mm/dd/yyyy') AS exp_dt"),
        DB::raw("to_char(a.rdt,'dd-MON-yyyy') AS rdt"),
        DB::raw("to_char(a.vsl_sail,'dd-MON-yyyy') AS vsl_sail"),DB::raw("to_char(a.vsl_sail,'mm/dd/yyyy') AS vsl_sail_dt"),
        DB::raw("to_char(a.ex_fty,'dd-MON-yyyy') AS ex_fty"),DB::raw("to_char(a.ex_fty,'mm/dd/yyyy') AS ex_fty_dt"))
        ->where('a.fno',$data->file_no)
        ->whereIn('a.invno',collect($invoice_list)->pluck('invoice_no')->all())
        ->orderBy('a.expno','asc')
        ->get())->map(function($q) use ($data){
            $q->actual_fread_amo = $q->actual_fread_amo ?? 0;
            $q->insurance_charge = $q->insurance_charge ?? 0;
            $q->net_fob = $q->ram - ($q->actual_fread_amo + $q->insurance_charge);
            $q->incentive_value = number_format($q->net_fob * ((int) $data->incentive_type/100),2,'.','');
            return $q;
        });
    }
}
