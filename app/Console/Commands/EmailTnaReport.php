<?php

namespace App\Console\Commands;

use App\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDF,File;
class EmailTnaReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:order-tna';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email for order tna';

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
        $users = User::permission('Order TNA Receive Email Report')->get();
        if(!$users->isEmpty())
        {
            foreach ($users as $user) {
                $buyer_permissions = explode(",", $user->buyer_permissions);
                $order_tnas = DB::table('mr_order_tna as tna')
                    ->join('mr_order_entry AS o', 'tna.order_id', '=', 'o.order_id')
                    ->join('mr_style AS s', 'o.mr_style_stl_id', '=', 's.stl_id')
                    ->join('mr_buyer AS b', 'o.mr_buyer_b_id', '=', 'b.b_id')
                    ->select('o.order_delivery_date', DB::raw("DATE_FORMAT(o.created_at, '%Y-%m-%d') as start_date"),'o.order_code','tna.*','s.stl_no','s.costing_status','b.b_name','o.tna_status')
                   
                    ->whereIn('o.mr_buyer_b_id', $buyer_permissions)
                    // ->where('o.tna_status','<>',1)
                    ->where(function($q){
                        $q->where('o.tna_status','<>',1)
                        ->orWhere([['o.tna_status',1],['o.order_delivery_date','>=',date('Y-m-d')]]);
                    })
                    ->get();
                if (!$order_tnas->isEmpty()) {
                    $order_tnas = collect($order_tnas)->map(function($order_tna){
                        $libraries = DB::table('mr_tna_template_to_library AS l')
                                    ->select(['l.*','tm.tna_temp_name','tl.tna_lib_action','tl.tna_lib_code','tl.id as tlid','tl.type','ta.id as action_id','ta.action_date','ta.actual_date',
                                    'ta.remarks','ta.status as action_status','ta.late_status','ta.complete_date'])
                                    ->leftJoin('mr_tna_template AS tm', 'tm.id', '=', 'l.mr_tna_template_id')
                                    ->leftJoin('mr_tna_library AS tl', 'tl.id', '=', 'l.mr_tna_library_id')
                                    ->join('mr_order_tna_action as ta', function($join)
                                    {
                                    $join->on('ta.mr_tna_library_id', '=', 'l.mr_tna_library_id');
                                    $join->on('ta.mr_tna_template_id', '=', 'l.mr_tna_template_id');

                                    })
                                    ->where('ta.mr_order_entry_order_id', $order_tna->id)
                                    ->orderBy('tl.id','ASC')
                                    ->get();
                        $order_tna->total_stage = $libraries->count();
                        if(!$libraries->isEmpty()){
                            
                            $libraries = collect($libraries)->map(function($q) use ($order_tna){

                                $libray2=DB::table('mr_tna_template_to_library')
                                                        ->select(['id','offset_day'])
                                                        ->where('mr_tna_template_id', $q->mr_tna_template_id)
                                                        ->where('id','>', $q->id)
                                                        ->get();  

                                $total_lead_days = $order_tna->lead_days+$order_tna->tolerance_days ;
                                $begin_date = date('Y-m-d', strtotime('-'.$total_lead_days.' day', strtotime($order_tna->order_delivery_date)));
                                $offset2=$q->offset_day;
                                
                                foreach($libray2 AS $lib2){
                                    $offset2+=$lib2->offset_day;
                                }
                                
                                $q->offset2 = $offset2;
                                if($q->tna_temp_logic=="OK to Begin"){     
                                    $q->stage_date = date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($begin_date)));                             
                                }

                                if($q->tna_temp_logic=="DCD or FOB"){
                                    $q->stage_date = date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($order_tna->order_delivery_date))); 
                                }
                                $status = '';
                                if($q->action_status == 1)
                                { 
                                    if($q->late_status == 2){
                                        $status = 'danger';
                                    }else{
                                        $status = 'success';
                                    }
                                    
                                }else{
                                    if(!empty($q->actual_date))
                                    {
                                        if($q->action_status == 2)
                                        {
                                            $status = 'danger';
                                        }else{
                                            if(($q->stage_date >= $q->actual_date)){
                                                $status = 'success';
                                            }else{
                                                $status = 'danger';
                                            }
                                        }
                                        
                                    }else{
                                        if(($q->stage_date > date('Y-m-d'))){
                                            $date1=date_create($q->stage_date);
                                            $date2=date_create(date('Y-m-d'));
                                            $diff=date_diff($date1,$date2);
                                            
                                            if($diff->days <= 5)
                                            {
                                                $status = 'warning';
                                            }else{
                                                $status = 'secondary';
                                            }
                                        }else{
                                            $status = 'danger';
                                        }
                                    }
                                }
                                
                                $q->status = $status;
                                return $q;
                            });
                        }

                        $order_tna->libraries = $libraries;
                        return $order_tna;
                    });
                    
                    $data['folder_name'] = date('d-m-Y').'-tna';
                    $data['path'] = public_path('/assets/files/tna/'.date('d-m-Y').'-tna');
                    if(!File::exists($data['path'])) {

                        File::makeDirectory($data['path'], 0777,true);
                    }
                    $data['btn_link'] = url('verify-tna-email-url?email='.$user->email);
                    $data['filename'] = date('Y-m-d').'-'.$user->id.'-tna_report.pdf';
                    PDF::loadView('merch.time_action.pdf.email_report', compact('order_tnas'))->save($data['path'].'/'.$data['filename']);
                    $user->notify((new \App\Notifications\Merch\OrderTnaReportNotification($data))->delay(now()->addSeconds(2)));  
                }
            }
        }
    }
}
