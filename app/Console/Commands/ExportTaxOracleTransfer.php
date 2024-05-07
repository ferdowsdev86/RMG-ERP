<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportTaxOracleTransfer extends Command
{
    protected $signature = 'oracle:bank-tax';

    protected $description = 'Export Bankd Advice Tax Value Transfer To Oracle';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        DB::beginTransaction();
        try {
            $oracleDB = oracle_db();
            $exports = collect(DB::table('mbmcomm.cm_bank_advice_child as ba')
            ->join('mbmcomm.cm_bank_advice_master as bm','ba.cm_bank_advice_master_id','bm.id')
            ->join('mbmcomm.export_master as e','ba.export_master_id','e.id')
            ->leftJoin('cm_sales_contract as s', 'e.cm_sales_contract_id', '=', 's.id')
            ->leftJoin('cm_file as f', 'e.file_id', '=', 'f.id')
            ->leftJoin('bank as b', 's.lc_open_bank_id', '=', 'b.id')
            ->leftJoin('mbmcomm.elc as elc', 'e.elc_id', '=', 'elc.id')
            ->leftJoin('bank as leanb', 'elc.lean_bank_id', '=', 'leanb.id')
            ->leftJoin('hr_unit as unit','f.hr_unit','=','unit.hr_unit_id')
            ->select('ba.id','f.file_no as fno',DB::raw("(CASE WHEN unit.hr_unit_short_name='CEIL' THEN 'CEG' ELSE unit.hr_unit_short_name END) as unit"),
            DB::raw("(CASE WHEN COALESCE(b.short_code,leanb.short_code)='DBL' THEN 'DBM' WHEN COALESCE(b.short_code,leanb.short_code)='HSBC' THEN 'HBC' ELSE COALESCE(b.short_code,leanb.short_code) END) as bnk"),
            DB::raw("CONCAT(CONCAT(CONCAT('TAS-','',bm.bank_bill_no),' ','#INV'),' ',e.invoice_no) as particular"),'ba.rdt as tr_date','ba.tax_at_source as amount',
            DB::raw("null as remarks"),'bm.tax_rate as pct','e.invoice_no as invno')
            ->where('ba.oracle_tax_status',0)
            ->get())->map(function($q){
                $q->t_year = date('Y',strtotime($q->tr_date));
                $q->tax_mon = date('ym',strtotime($q->tr_date));
                // $q->inpudt = date('Y-m-d h:i:s A');
                $q->userid = 'ERP';
                return $q;
            });
            $counter = 0;
            foreach ($exports as $key => $value) {
                $dad =  $oracleDB->table('ERP_tax_at_source')->where('invno',$value->invno)->first();
                if($dad)
                {
                    $result = $oracleDB->table('ERP_tax_at_source')->where('invno',$value->invno)->update(collect($value)->except(['id'])->all());
                }else{
                    $result = $oracleDB->table('ERP_tax_at_source')->insert(collect($value)->except(['id'])->all());
                }
                if($result)
                {
                    $counter++;
                    DB::table('mbmcomm.cm_bank_advice_child')->where('id',$value->id)->update(['oracle_tax_status'=>1]);
                }
            }
            if($counter > 0)
            {
                DB::table('error')->insert([
                    'msg' => 'Export invoice tax payment data transfered to oracle Time '.date('Y-m-d H:i:s').' Total inserted = '.$counter,
                    'history' => json_encode([])
                ]);
            }else{
                DB::table('error')->insert([
                    'msg' => 'No export invoice tax payment data transfered to oracle Time '.date('Y-m-d H:i:s'),
                    'history' => json_encode([])
                ]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $this->error('Export Bank Tax Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
    }
}
