<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BankAdviseMonitoringReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:bank-advise-monitoring-report';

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
        $imports = DB::connection('oracle')
        ->select(
                DB::raw("SELECT DISTINCT  FNO, BYR, ILC_NBR, 
                        a.SUPPLIER, ITEM, SUM(FAB_QTY) FAB_QTY, SUM(PKG)PKG, CCS6, NNDDT,
                        ACPDT,DUEDT,A.COD, NEGO_DT, DISCRP_INI_P, 
                        DISCRP_INI_D,DISCRP_ACP_D, SUM(VALUE) VALUE, S_MODE, TDD, PMTDT, TDNO1, b.name
                        FROM IMPORT a, comp_lb b
                        WHERE a.supplier=b.cod(+)  and PMTDT IS NULL AND  CCS6 IS NOT NULL AND NNDDT IS NOT NULL AND ILC_NBR<>'FOC' AND ITEM<>'MCH' AND (FNO>'GA905' OR FNO LIKE 'FA%' OR FNO LIKE 'AA%' OR FNO LIKE 'CA%')
                        GROUP BY FNO, BYR, ILC_NBR, SUPPLIER, ITEM, CCS6, NNDDT,ACPDT, DUEDT,A.COD,NEGO_DT,DISCRP_INI_P, DISCRP_INI_D, DISCRP_ACP_D,  S_MODE, TDD, PMTDT, TDNO1, b.name
                        ORDER BY ILC_NBR, CCS6"));

        $imports = collect($imports)->groupBy('fno',true);
        $imports = $imports->map(function ($imports) {
            $sales_contracts = DB::connection('oracle')->table("ELC_numdt")->where('fno',collect($imports)->first()->fno)->get();
            $import = new stdClass;
            $import->fno = collect($imports)->first()->fno;
            $import->total_value = $imports->sum('value');
            $items = array_values(collect($imports)->map(function($item){

                $start_date = date('Y-m-d',strtotime($item->nnddt));
                $end_date = date('Y-m-d',strtotime('+20 days',strtotime($start_date)));
                if($start_date >= $item->acpdt  && $item->acpdt <= $end_date)
                {
                    return $item;
                }elseif($start_date >= $item->duedt  && $item->duedt <= $end_date){
                    return $item;
                }
                return null;
            })->filter()->all());
            if(collect($items)->count() > 0)
            {
                $import->items =  $items;
                $imports = $import;
                return $imports;
            }
            return null; 
           
        })->filter();
        
    }
}
