<?php

namespace App\Console\Commands;

use App\Jobs\ProcessEmployeeAbsent;
use App\Jobs\ProcessOrderChangeLog;
use App\Notifications\Merch\OrderChangeLogNotify;
use App\Notifications\NotifyWithEmailReport;
use App\User;
use Carbon\Carbon;
use DB;
use Illuminate\Console\Command;

class OrderChangeLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:order-log';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Order Change Activity Log';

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

        // wash absent count for hr
        $u = 8;
        // $tableName = get_att_table($u);
        $tableName= "hr_attendance_cew";
        $absentDate = date('Y-m-d');
        $queue = (new ProcessEmployeeAbsent($tableName, [$absentDate], $u))
        ->delay(Carbon::now()->addSeconds(2));
        dispatch($queue);

        // set mail production report
        $date = date('Y-m-d', strtotime('-' . (date('D', strtotime('-1 day')) === 'Fri' ? 2 : 1) . ' day'));
        
        // dd($date);
        $reportDate = date('d F Y', strtotime($date));

        $mail["subject"] = "Day performance report (Production, Hourly Production, Efficiency, Attendance) for ".$reportDate;

        $body = 'Date: '.$reportDate.'<br><br>';
        $body .= '<strong>Dear Sir,</strong> <br>';
        $body .= 'The system-generated daily performance report is attached for your reference.<br>';
        $body .= 'Please access the report via the following ERP link: ';

        $mail['body'] = $body;
        $mail['btn_link'] = "https://erp.mbm.group/production";
        // dd($mail);
        $userList = ['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'abdullah.mamun@mbmdhaka.com'];
        // $userList = ['ali.zinnah@mbm.group'];
        $users = User::whereIn('email',$userList)->get();
        foreach ($users as $user) {
            $user->notify(
                (new NotifyWithEmailReport($mail))->delay(
                    now()->addSeconds(2)
                )
            );
        }
        // 

        $buyer = DB::table('mr_buyer')->pluck('b_shortname', 'b_id');
        $unit = DB::table('hr_unit')->pluck('hr_unit_short_name', 'hr_unit_id');
        $date = date('Y-m-d', strtotime('-1 day'));
        $data = DB::table('activity_log as a')
            ->select('a.subject_id as order_id', 'a.causer_id as user_id', 'a.properties', 'a.created_at', 'o.order_code', 'o.mr_buyer_b_id', 'o.unit_id', 'o.order_delivery_date')
            ->where('a.log_name', 'order')
            ->where('a.description', '!=', 'created')
            ->where('a.properties', '!=', '{"attributes":[],"old":[]}')
            ->join('mr_order_entry as o', 'o.order_id', 'a.subject_id')
            ->whereDate('a.created_at', $date)
            ->orderBy('a.id', 'asc')
            ->get();
        $getUser = DB::table('users')->pluck('name', 'id');
        $data = collect($data)->map(function($q) use($getUser, $buyer, $unit){
            $attr = json_decode($q->properties);
            $flag = 0;
            foreach ($attr->old as $key => $value) {
                if($key == 'order_qty'){
                    $flag = 1;
                    $q->old_order_qty = $value;
                }
            }
            foreach ($attr->attributes as $key => $value) {
                if($key == 'order_qty'){
                    $q->chanage_order_qty = $value;
                }
            }
            $q->name = $getUser[$q->user_id]??'';
            $q->b_name = $buyer[$q->mr_buyer_b_id] ?? '';
            $q->u_name = $unit[$q->unit_id] ?? '';
            if($flag == 1){
                unset($q->properties);
                return $q;
            }
        })->filter();
        if(count($data) > 0){
            $users = User::whereIn('email',['ali.zinnah@mbm.group', 'ferdows.alam@mbm.group', 'reyad@cuttingedgebd.com', 'sium@cuttingedgebd.com', 'noor.mishuary@mbmdhaka.com', 'planning@aql-bd.com', 'trims@cuttingedgebd.com', 'store.inventory@cuttingedgebd.com'])->get();
            // $users = User::whereIn('email',['ali.zinnah@mbm.group'])->get();
            if(!$users->isEmpty())
            {
                foreach ($users as $user) {
                    ProcessOrderChangeLog::dispatch($user,$data);
                    // $user->notify((new OrderChangeLogNotify($data))->delay(now()->addSeconds(2)));  
                }
            }
        }
    }
}
