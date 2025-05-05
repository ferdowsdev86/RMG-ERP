<?php

namespace App\Jobs;

use App\User;
use DateTime;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use App\Mail\NptProcessFactoryHeadMail;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\MachineInventory\NptProcess;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class NptProcessFactoryHeadEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function handle()
    {
        $npt_Data = DB::table('mbm_ie.npt_process as np')
        ->join('hr_unit as u','np.unit_id','u.hr_unit_id')
        ->join('hr_line as l','np.line_id','l.hr_line_id')
        ->join('hr_floor as f','l.hr_line_floor_id','f.hr_floor_id')
        ->join('pms.products as p','np.machine_id','p.id')
        ->join('mbm_ie.npt_process_library as npl','np.npl_id','npl.id')
        ->where([['np.status',1],['npl.elc_status',1]])
        ->whereNull('np.factory_head_mail_send_at')
        ->whereRaw("DATE_ADD(np.start_at, INTERVAL npl.factory_head_mail_time MINUTE) <= NOW()")
        ->selectRaw("np.id,np.unit_id,u.hr_unit_short_name,u.hr_unit_name,np.npl_id,npl.process_name,
       CONCAT(l.hr_line_name,' (',f.hr_floor_name,')') as line_name,p.name as machine_name,np.machine_code,
       DATE_FORMAT(np.start_at,'%d-%b-%Y %h:%i %p') as start_at")
        ->get();
        if(!$npt_Data->isEmpty())
        {
            $unitName = [1=>'MBM',2=>'CEIL',3=>'AQL'];
            $unitData = collect($npt_Data)->sortBy('unit_id')->groupBy('unit_id');
            $users = User::with('employee')->permission('NPT Process Email to Factory Head')->get();
            foreach ($unitData as $unitID => $value) {

                if(!$users->isEmpty())
                {
                    NptProcess::whereIn('id',collect($value)->pluck('id')->all())->update(['factory_head_mail_send_at' => date('Y-m-d H:i:s')]);
                    foreach ($users as $user) {
                        $userUnit = $user->unit_permissions;
                        $userUnit = explode(',',$userUnit);
                        if(in_array($unitID,$userUnit))
                        {
                            $subject = $unitName[$unitID].' electrician has not yet arrived for the NPT processes';
                            Mail::to($user->email)->send(new NptProcessFactoryHeadMail($unitID,$value,$subject));
                        }
                    }
                }
            }

        }


    }
}
