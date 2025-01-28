<?php

namespace App\Jobs;

use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use App\Mail\RollLaysheetMonitoring;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class RollLaysheetMonitoringEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public function handle()
    {
        $current_date = date('Y-m-d ');
        $rolls = DB::table('mbm_store_inventory.st_issue_roll as r')
        ->join('mbm_store_inventory.st_issue as s','r.issue_id','s.id')
        ->join('mr_buyer as b','s.buyer_id','b.b_id')
        ->join('hr_unit as u','s.unit_id','u.hr_unit_id')
        ->select('s.issue_no','u.hr_unit_short_name as unit','s.order_no','s.style_no',
        DB::raw("DATE_FORMAT(s.created_at,'%d-%b-%y %h:%i:%s %p') as issue_date"),'r.roll_no','b.b_shortname',
        DB::raw("TIMESTAMPDIFF(HOUR, s.created_at, NOW()) as hours"),DB::raw("
            CONCAT(
                FLOOR(TIMESTAMPDIFF(SECOND, s.created_at, NOW()) / 86400), ' DAYS ',
                MOD(FLOOR(TIMESTAMPDIFF(SECOND, s.created_at, NOW()) / 3600), 24), ' HRS ',
                MOD(FLOOR(TIMESTAMPDIFF(SECOND, s.created_at, NOW()) / 60), 60), ' MIN'
            ) as time_diff
        "))
        ->where([['r.laysheet_status','<>',1],['s.unit_id',1]])
        ->whereRaw('TIMESTAMPDIFF(HOUR, s.created_at, NOW()) >= 72')
        ->where('s.created_at','>=',date('Y-m-d H:i:s',strtotime($current_date.' -5 days')))
        ->get();
        $users = User::with('employee')->permission('Roll Laysheet Not Done Email')->get();
        if(!$users->isEmpty())
        {
            foreach ($users as $user) {
                Mail::to($user->email)->send(new RollLaysheetMonitoring($rolls));
            }
        }

    }
}
