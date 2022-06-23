<?php

namespace App\Console\Commands;

use App\User;
use stdClass;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendFundPositionReport;

class FundPositionReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:fund-position-report';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $elc_files = collect(DB::connection('oracle')->table('ELC')->whereNull('closedt')->select('fno','bbbnk as bank',DB::raw("SUBSTR(fno, 1, 1) AS unit"))->distinct()->orderBy('fno','asc')->get())->unique();
        $elcFiles = [];
        if(!$elc_files->isEmpty()){
            foreach ($elc_files as $file) {

                if($file->unit == 'G')
                {
                    $file->unit_name = 'MBM';
                }elseif ($file->unit == 'C') {
                    $file->unit_name = 'CEIL';
                }elseif ($file->unit == 'A') {
                    $file->unit_name = 'AQL';
                }else{
                    $file->unit_name = 'HO';
                }
                $btb_amount = DB::connection('oracle')->table('BTB_CHILD')->where('fno',$file->fno)->sum('amount');
                $import_amount = collect(
                    DB::connection('oracle')
                    ->select(
                        DB::raw("SELECT DISTINCT  a.FNO, a.BYR, a.ILC_NBR, a.BNK,
                        a.SUPPLIER, a.ITEM, SUM(a.FAB_QTY) FAB_QTY, SUM(a.PKG)PKG, a.CCS6, 
                        a.ACPDT,a.DUEDT,A.COD, a.NEGO_DT, a.DISCRP_INI_P, to_char(a.DUEDT,'Mon') AS DUE_MONTH,
                        a.DISCRP_INI_D,a.DISCRP_ACP_D, SUM(a.VALUE) VALUE, a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, 
                        b.name, SUBSTR(a.fno, 1, 1) AS unit
                        FROM IMPORT a, comp_lb b, ELC_F_MAIN c
                        WHERE a.supplier=b.cod(+) AND a.fno=c.fno(+)  AND 
                        a.PMTDT IS NULL AND 
                        a.CCS6 IS NOT NULL  AND 
                        a.ILC_NBR<>'FOC' AND 
                        a.ITEM<>'MCH' AND 
                        (a.FNO>'GA905' OR a.FNO LIKE 'FA%' OR a.FNO LIKE 'AA%' OR a.FNO LIKE 'CA%') 
                        AND c.f_closedt IS NULL
                        AND a.FNO = '$file->fno'
                        GROUP BY a.FNO, a.BYR, a.ILC_NBR,a.BNK, a.SUPPLIER, a.ITEM, a.CCS6, a.ACPDT, a.DUEDT,A.COD,NEGO_DT,a.DISCRP_INI_P, 
                        a.DISCRP_INI_D, a.DISCRP_ACP_D,  a.S_MODE, a.TDD, a.PMTDT, a.TDNO1, b.name
                        ORDER BY ILC_NBR, CCS6"))
                )->sum('value');
                $export_receive =  collect(DB::connection('oracle')->table('EXPORT')
                    ->where('fno',$file->fno)
                    ->get())->sum('value');
                $bank_balance = DB::connection('oracle')->table('DAD')->where(['bnk' => $file->bank,'fno' => $file->fno])->sum('amount');
                $file->btb_amount = $btb_amount ?? 0;
                $file->import_amount = $import_amount ?? 0;
                $file->due_amount = ($btb_amount ?? 0) - ($import_amount ?? 0);
                $file->export_receive = $export_receive ?? 0;
                $file->bank_balance = $bank_balance ?? 0;
                $elcFiles[] = $file;
            }
            $data['report_data'] = collect($elcFiles)->groupBy('bank',true)->map(function($q,$key){
                
                $bank = new stdClass;
                $bank->name = $key;
                $bank->units = collect($q)->groupBy('unit_name')->map(function($u){
                    $unit = new stdClass;
                    $unit->unit_name = collect($u)->first()->unit_name;
                    $unit->files = collect($u)->all();
                    $unit->unit_total_due = collect($u)->sum('due_amount');
                    $unit->unit_total_receive = collect($u)->sum('export_receive');
                    $unit->unit_total_balance = collect($u)->sum('bank_balance');
                    return $unit;
                    
                })->filter()->all();
                $bank->bank_total_due = collect($q)->sum('due_amount');
                $bank->bank_total_receive = collect($q)->sum('export_receive');
                $bank->bank_total_balance = collect($q)->sum('bank_balance');
                return $bank;
            })->filter()->all();

            $users = User::permission('Fund Position Details Report')->get();
            if(!$users->isEmpty()){
                foreach($users as $user){
                    SendFundPositionReport::dispatch($user,$data);
                }
            }
            
            

        }
        
    }
}
