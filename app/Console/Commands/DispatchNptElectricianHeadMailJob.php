<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\NptProcessElectricianHeadEmail;

class DispatchNptElectricianHeadMailJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'npt:dispatch-electrical-head-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto Mail Send To Electrician Head If Electrician Not Arrived';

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
        $npt_Data = DB::table('mbm_ie.npt_process as np')
        ->join('hr_unit as u','np.unit_id','u.hr_unit_id')
        ->join('hr_line as l','np.line_id','l.hr_line_id')
        ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
        ->join('pms.products as p','np.machine_id','p.id')
        ->join('mbm_ie.npt_process_library as npl','np.npl_id','npl.id')
        ->where([['np.status',1],['npl.elc_status',1]])
        ->whereNull('np.elc_head_mail_send_at')
        ->whereRaw("DATE_ADD(np.start_at, INTERVAL npl.elc_head_mail_time MINUTE) <= NOW()")
        ->selectRaw("np.id,np.unit_id,u.hr_unit_short_name,u.hr_unit_name,np.npl_id,npl.process_name,
       CONCAT(l.hr_line_name,' (',f.hr_floor_name,')') as line_name,p.name as machine_name,np.machine_code,
       DATE_FORMAT(np.start_at,'%d-%b-%Y %h:%i %p') as start_at")
        ->get();
        if(!$npt_Data->isEmpty())
        {
            NptProcessElectricianHeadEmail::dispatch($npt_Data);
        }
    }
}
