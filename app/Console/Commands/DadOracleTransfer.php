<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Commercial\CmDad;
use Illuminate\Support\Facades\DB;

class DadOracleTransfer extends Command
{
    protected $signature = 'oracle:dad';

    protected $description = 'Oracle DAD Balance Data Transfer From ERP';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        DB::beginTransaction();
        try {
            $erp_files = collect(DB::select("SELECT f.id,f.file_no as fno,
            (SELECT u.hr_unit_short_name FROM hr_unit as u WHERE f.hr_unit = u.hr_unit_id) as unit,
            (SELECT (CASE WHEN b.b_shortname = 'LEVIS' THEN 'LVI'
                    WHEN b.b_shortname = 'H&M' THEN 'HNM'
                    WHEN b.b_shortname = 'G-STAR' THEN 'GST'
                    WHEN b.b_shortname = 'TOPTEN' THEN 'TEN'
                    WHEN b.b_shortname = 'SANMAR' THEN 'SMR'
                    WHEN b.b_shortname = 'JAAGO' THEN 'JGO'
                    WHEN b.b_shortname = 'Next' THEN 'NXT'
                    ELSE b.b_shortname END) FROM cm_sales_contract as sc INNER JOIN mr_buyer as b ON sc.mr_buyer_b_id = b.b_id WHERE sc.file_no_id = f.id LIMIT 1) as byr,
            (SELECT b.b_id FROM cm_sales_contract as sc INNER JOIN mr_buyer as b ON sc.mr_buyer_b_id = b.b_id WHERE sc.file_no_id = f.id LIMIT 1) as byr_id,
            (SELECT  (CASE WHEN b.short_code = 'DBL' THEN 'DBM' WHEN b.short_code = 'HSBC' THEN 'HBC' WHEN b.short_code='CITI' THEN 'CTB' ELSE b.short_code END)
             FROM cm_sales_contract as sc INNER JOIN bank as b ON sc.lc_open_bank_id = b.id WHERE sc.file_no_id = f.id LIMIT 1) as bank FROM cm_file as f WHERE type=1"))->whereNotNull('bank')->all();
            $files = collect($erp_files)->groupBy('fno')->map(function($q){
                return collect($q)->first();
             });
            $oracleDB = oracle_db();
            $counter = 0;
            $dad_data = DB::table('mbmcomm.cm_dad as d')
            ->select('d.id','f.file_no as fno','d.transaction_date as tr_date','d.particular','d.amount',
            DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC' THEN 'HBC' ELSE b.short_code END) as bnk"),
            DB::raw("(CASE WHEN bu.b_shortname = 'LEVIS' THEN 'LVI'
            WHEN bu.b_shortname = 'H&M' THEN 'HNM'
            WHEN bu.b_shortname = 'G-STAR' THEN 'GST'
            WHEN bu.b_shortname = 'TOPTEN' THEN 'TEN'
            WHEN bu.b_shortname = 'SANMAR' THEN 'SMR'
            WHEN bu.b_shortname = 'JAAGO' THEN 'JGO'
            WHEN bu.b_shortname = 'Next' THEN 'NXT'
            WHEN bu.b_shortname = 'L&F' THEN 'LNF'
            WHEN bu.b_shortname = 'K&F' THEN 'KNF'
            ELSE bu.b_shortname END) as byr")
            )
            ->leftJoin('cm_file as f','d.file_id','f.id')
            ->leftJoin('bank as b','d.bank_id','b.id')
            ->leftJoin('mr_buyer as bu','d.buyer_id','bu.b_id')
            ->where('d.oracle_status',0)
            // ->where('d.invoice_type',2)
            ->orderBy('d.id','asc')
            ->get();


            foreach ($dad_data as $key => $value) {
                if(strpos($value->particular, 'FCY') !== false){
                    $value->amount = str_replace('-','',$value->amount);
                }
                $value->byr = empty($value->byr) ? (isset($files[$value->fno]->byr) ? $files[$value->fno]->byr : '') : $value->byr;
                $data = collect($value)->except(['id'])->merge([
                    'remarks'=>null,
                    "inputdt"=> date('Y-m-d H:i:s'),
                    "userid"=>"ERP",
                    "mile"=>null,
                    "invno"=>null,
                    "transfer"=>"N",
                    "flx1"=>'E',
                ])->all();

                $result = $oracleDB->table('DAD')->insert($data);
                if($result)
                {
                    $counter++;
                    CmDad::find($value->id)->update(['oracle_status'=>1]);
                }
            }
            if($counter > 0)
            {
                DB::table('error')->insert([
                    'msg' => 'DAD data transfered to oracle Time '.date('Y-m-d H:i:s').' Total inserted = '.$counter,
                    'history' => json_encode([])
                ]);
            }else{
                DB::table('error')->insert([
                    'msg' => 'No DAD data transfered to oracle Time '.date('Y-m-d H:i:s'),
                    'history' => json_encode([])
                ]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $this->error('DAD Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
    }
}
