<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportPaymentDataOracleTransfer extends Command
{

    protected $signature = 'oracle:import-payment';


    protected $description = 'Transfer Import Payment Data To Oracle';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        DB::beginTransaction();
        try {
            $startDateTime = date('Y-m-d 00:00:01');
            $endDateTime = date('Y-m-d 23:59:59');
            $oracleDB = oracle_db();
            $imports = DB::table('mbmcomm.import_master as im')
            ->leftJoin('mbmcomm.btb_master as btb','im.btb_master_id','btb.id')
            ->leftJoin('cm_file as f','btb.file_id','f.id')
            ->leftJoin('bank as b','btb.bank_id','b.id')
            ->leftJoin('mr_supplier as s','btb.mr_supplier_id','s.sup_id')
            ->leftJoin('mbmcomm.cm_bank_acceptance_imp as ba','im.cm_bank_acpt_id','ba.id')
            ->leftJoin('mbmcomm.setup_lc_type as l','btb.lc_type_id','=','l.id')
            ->leftJoin('currencies as c','ba.currency_id','=','c.id')
            ->select('im.id','f.file_no as fno','btb.lc_number as ilc_nbr',
            DB::raw("(CASE WHEN b.short_code='DBL' THEN 'DBM' WHEN b.short_code='HSBC' THEN 'HBC' ELSE b.short_code END) as bnk"),
            'btb.mr_cat_id',
            DB::raw('null as cod'),'s.sup_name as supp_name','s.sup_code as supplier',
            DB::raw("(CASE WHEN btb.lc_status = 'Local' THEN 'L' ELSE 'F' END) as fol"),
            'l.lc_type_name as lc_type',DB::raw("'U' as pay_trm"),DB::raw("CASE WHEN btb.interest_type = '1' THEN 'Y' ELSE 'N' END AS interest"),
            'im.transp_doc_no1 as tdno1','im.transp_doc_date as tdd',DB::raw("REPLACE(FORMAT(im.pkg_value,2),',','') as value"),
            'ba.acceptance_date as acpdt',DB::raw("REPLACE(FORMAT(IFNULL(ba.dad_amount,0),2),',','') as amt_pd"),
            'ba.dad_date as pmtdt',
            'ba.supplier_due_date as duedt',DB::raw("'MCN' as xx"),
            // DB::raw("(CASE WHEN btb.mr_cat_id = '1' THEN 'FAB' WHEN btb.mr_cat_id = '2' THEN 'ACC' btb.mr_cat_id = '1,2' THEN 'FAB_ACC' ELSE 'ACC' END) as xx1"),
            'c.currency_name as currency',DB::raw("IFNULL(ba.interest_amount,0) as dpi"),DB::raw("IFNULL(ba.exchange_rate,0) as exrate"),
            DB::raw("null as mother_vasail_name"),DB::raw("null as voice_number"),DB::raw("'TRUCK' as vsl_m"),'im.cm_bank_acpt_id'
            )
            ->where([['im.bank_acceptance_status','1']])
            ->whereNotNull('ba.dad_date')
            ->whereNotNull('ba.oracle_status','<>',1)
            ->whereBetween('ba.dad_time',[$startDateTime,$endDateTime])
            ->get();

            collect($imports)->map(function($q){
                if($q->mr_cat_id == '1')
                {
                    $q->item = 'FAB';
                    $q->xx1 = 'FAB';
                }elseif ($q->mr_cat_id == '2') {
                    $q->item = 'ACC';
                    $q->xx1 = 'ACC';
                }elseif ($q->mr_cat_id == '2,3') {
                    $q->item = 'ACC';
                    $q->xx1 = 'ACC';
                }else{
                    $q->item = 'FAB_ACC';
                    $q->xx1 = 'FAB_ACC';
                }
                return $q;
            });

            $imports = collect($imports)->groupBy('cm_bank_acpt_id')->map(function($q){
                $data = collect($q)->sortByDesc('tdd')->first();
                $data->tdno1 = implode(', ',collect($q)->pluck('tdno1')->all());
                $data->value = number_format(collect($q)->sum('value'),2,'.','');
                return $data;
            });

            $invoices = [];
            foreach ($imports as $key => $value) {
                DB::table('mbmcomm.cm_bank_acceptance_imp')->where('id',$value->cm_bank_acpt_id)->update(['oracle_status'=> 1]);
                $oracleDB->table('insert_erp_import_recognation')->insert(collect($value)->except(['mr_cat_id','id','cm_bank_acpt_id'])->all());
                $invoices[] = [
                    'ilc_nbr' => $value->ilc_nbr,
                    'tdno1'=>$value->tdno1,
                    'value' => $value->amt_pd
                ];
            }
            if(count($invoices) > 0)
            {
                $message = "Total import invoices = ".count($imports).", inserted = ".count($invoices).", Failed = ".(count($imports) - count($invoices))." Time ".date('Y-m-d H:i:s');
                $history = json_encode($invoices);
                DB::table('error')->insert([
                    'msg' => $message,
                    'history' => $history
                ]);
            }else{
                DB::table('error')->insert([
                    'msg' => 'No import invoice payment data transferred to oracle Time '.date('Y-m-d H:i:s'),
                    'history' => json_encode([])
                ]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $this->error('Import Payment Data Transfer To Oracle Error Occurred: ' . $th->getMessage());
        }
    }
}
