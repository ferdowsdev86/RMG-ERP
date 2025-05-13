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

    protected $npt_Data;
    public function __construct($npt_Data)
    {
        $this->npt_Data = $npt_Data;
    }


    public function handle()
    {
            $unitName = [1=>'MBM',2=>'CEIL',3=>'AQL'];
            $unitData = collect($this->npt_Data)->sortBy('unit_id')->groupBy('unit_id');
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
