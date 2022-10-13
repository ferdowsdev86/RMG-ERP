<?php

namespace App\Http\Controllers\Merch\TimeAction;

use Illuminate\Http\Request;
use App\Models\Merch\OrderTNA;
use App\Models\Merch\OrderEntry;
use Illuminate\Support\Facades\DB;
use App\Models\Merch\OrderTNAction;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Models\Merch\TnaActionHistory;
use App\Http\Requests\Merch\TnaActionUpdateRequest;
use PDF,File;

class TnaReportController extends Controller
{
    
    public function index()
    {
        $data['orders'] = DB::table('mr_order_entry')
        ->where(function($q){
            $q->where('tna_status','<>',1)
            ->orWhere([['tna_status',1],['order_delivery_date','>=',date('Y-m-d')]]);
        })
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->pluck('order_code','order_id');
        return view('merch.time_action.tna_report',$data);
    }

    public function report_one_data(Request $request)
    {
        if($request->ajax())
        {
            try {

                $order_tna = DB::table('mr_order_tna as tna')
                        ->join('mr_order_entry AS o', 'tna.order_id', '=', 'o.order_id')
                        ->join('mr_style AS s', 'o.mr_style_stl_id', '=', 's.stl_id')
                        ->join('mr_buyer AS b', 'o.mr_buyer_b_id', '=', 'b.b_id')
                        ->select('o.order_delivery_date', DB::raw("DATE_FORMAT(o.created_at, '%Y-%m-%d') as start_date"),'o.order_code','o.order_qty','tna.*','s.stl_no','s.costing_status','b.b_name')
                        ->where('tna.order_id',$request->order)
                        ->first();
                
                        // ->when($request->style != '',function($q) use ($request){
                        //     $q->where('o.mr_style_stl_id',$request->style);
                        // })
                        // ->when($request->buyer != '',function($q) use ($request){
                        //     $q->where('o.mr_buyer_b_id',$request->buyer);
                        // })
                        // ->whereIn('o.mr_buyer_b_id', auth()->user()->buyer_permissions())
                        // ->get();
                if ($order_tna) {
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
                                    if(($q->stage_date >= $q->actual_date)){
                                        $status = 'success';
                                    }else{
                                        $status = 'danger';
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
                    $order_tna->libraries = collect($libraries)->chunk(5)->toArray();
                }else{
                    $order_tna =  DB::table('mr_order_entry')->where('order_id',$request->order)->first();
                    $order_tna->libraries = [];
                }

                return view('merch.time_action.tna_report_data',compact('order_tna'))->render();
            } catch (\Throwable $th) {
                return response()->json($th->getMessage());
            }
            
        }
    }

    public function report_two()
    {
        $data['buyers'] = collect(buyer_by_id())->pluck('b_name', 'b_id')->toArray();
        $data['orders'] = DB::table('mr_order_entry')
        ->where(function($q){
            $q->where('tna_status','<>',1)
            ->orWhere([['tna_status',1],['order_delivery_date','>=',date('Y-m-d')]]);
        })
        ->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())
        ->pluck('order_code','order_id');
        $data['styles'] = DB::table('mr_style')->whereIn('mr_buyer_b_id', auth()->user()->buyer_permissions())->pluck('stl_no','stl_id');
        return view('merch.time_action.tna_report_two',$data);
    }

    public function report_two_data(Request $request){
        if($request->ajax())
        {
            try {
                $order_tnas = DB::table('mr_order_tna as tna')
                ->join('mr_order_entry AS o', 'tna.order_id', '=', 'o.order_id')
                ->join('mr_style AS s', 'o.mr_style_stl_id', '=', 's.stl_id')
                ->join('mr_buyer AS b', 'o.mr_buyer_b_id', '=', 'b.b_id')
                ->select('o.order_delivery_date', DB::raw("DATE_FORMAT(o.created_at, '%Y-%m-%d') as start_date"),'o.order_code','tna.*','s.stl_no','s.costing_status','b.b_name','o.tna_status')
                ->when($request->order != '',function($q) use ($request){
                    $q->where('tna.order_id',$request->order);
                })
                ->when($request->style != '',function($q) use ($request){
                    $q->where('o.mr_style_stl_id',$request->style);
                })
                ->when($request->buyer != '',function($q) use ($request){
                    $q->where('o.mr_buyer_b_id',$request->buyer);
                })
                ->whereIn('o.mr_buyer_b_id', auth()->user()->buyer_permissions())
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
                }
                return view('merch.time_action.tna_report_two_data',compact('order_tnas'))->render();
            } catch (\Throwable $th) {
                return response()->json($th->getMessage());
            }
            
        }
    }

    public function update_tna_action_data(TnaActionUpdateRequest $request)
    {
        if($request->ajax())
        {
            DB::beginTransaction();
            try {
                // dd($request->all());
                $tna_action = OrderTNAction::with('order_tna')->findOrFail($request->update_id);
                $order_id = $tna_action->order_tna->order_id;
                $history = [
                    'mr_order_tna_action_id' => $tna_action->id,
                    'user_id' => auth()->user()->id
                ];
                if($request->status == 1) // 1=Complete
                {
                    $tna_action->status = 1; //1=Complete
                    $history['action_status'] = 1; //1=Done
                    if($tna_action->actual_date)
                    {
                        if($tna_action->actual_date >= $request->complete_date)
                        {
                            $tna_action->late_status = 2; //2=Late
                            $history['action_status'] = 3; //3=Late
                        }
                    }else{
                        if($tna_action->action_date <= $request->complete_date)
                        {
                            $tna_action->late_status = 2; //2=Late
                            $history['action_status'] = 3; //3=Late
                        }
                    }
                    $tna_action->complete_date = $request->complete_date;
                    $history['action_date'] = $request->complete_date;
                }else{
                    if($request->date_change == 2)
                    {
                        $tna_action->status = 3; //3=Not Complete
                        $tna_action->late_status = 2;//2=Late
                        $history['action_status'] = 3; //3=Late
                        $history['action_date'] = date('Y-m-d');
                    }else{
                        $tna_action->status = 2; //2=New Date Given
                        $tna_action->late_status = 2;
                        $tna_action->actual_date = $request->new_date;
                        $history['action_status'] = 2; //2=New Date Given
                        $history['action_date'] = $request->new_date;
                    }
                    $tna_action->remarks = $request->comment;
                    $history['comment'] = $request->comment;
                }
                $tna_action->updated_by = auth()->user()->id;
                $tna_action->updated_at = date('Y-m-d H:i:s');
                if($tna_action->update())
                {
                    TnaActionHistory::create($history);
                    $output = ['status'=>'success','msg'=> 'Data saved successfully'];
                }else{
                    $output = ['status'=>'error','msg'=> 'Failed to saved data'];
                }

                //Check All TNA Stage Complete Or Not If All Complete than Update mr_order_entry table tna_status column value 1 else value 2
                $order_tna = OrderTNA::with('tna_actions')->where('order_id',$order_id)->first();
                $actions = collect($order_tna->tna_actions);
                $total_actions = $actions->count();//Count All Stage
                $total_complete = $actions->where('status',1)->count();//Count Complete Stage
                if($total_actions == $total_complete)
                {
                    OrderEntry::where('order_id',$order_id)->update(['tna_status' => 1]);
                }elseif ($total_complete > 1) {
                    OrderEntry::where('order_id',$order_id)->update(['tna_status' => 2]);
                }
                
                DB::commit();
            } catch (\Throwable $th) {
                DB::rollBack();
                $output = ['status'=>'error','msg'=>$th->getMessage()];
            }
            return response()->json($output);
        }
    }

    public function tnaActionHistory(int $id)
    {

        try {
            $data['histories'] = TnaActionHistory::with('order_tna_action','user')->where('mr_order_tna_action_id',$id)->get();
            return view('merch.time_action.tna_action_history',$data)->render();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
            
    }



    public function verify_approval_url(Request $request)
    {
        if(auth()->check())
        {
            if(($request->email == auth()->user()->email))
            {
                return redirect('merch/time_action/report_two');
            }else{
                return redirect('merchandising');
            }
        }else{
            $user = User::where('email',$request->email)->first();
            if($user)
            {
                if (Auth::loginUsingId($user->id)) {
                    return redirect('merch/time_action/report_two');
                }else{
                    return redirect('merchandising');
                }
            }else{
                return redirect('merchandising');
            }
        }
    }




    // public function sendmail(Request $request){
    //     // dd(asset('/storage/'));
    //     $users = \App\User::permission('Order TNA Receive Email Report')->get();
    //     if(!$users->isEmpty())
    //     {
    //         foreach ($users as $user) {
    //             $buyer_permissions = explode(",", $user->buyer_permissions);
    //             $order_tnas = DB::table('mr_order_tna as tna')
    //                 ->join('mr_order_entry AS o', 'tna.order_id', '=', 'o.order_id')
    //                 ->join('mr_style AS s', 'o.mr_style_stl_id', '=', 's.stl_id')
    //                 ->join('mr_buyer AS b', 'o.mr_buyer_b_id', '=', 'b.b_id')
    //                 ->select('o.order_delivery_date', DB::raw("DATE_FORMAT(o.created_at, '%Y-%m-%d') as start_date"),'o.order_code','tna.*','s.stl_no','s.costing_status','b.b_name','o.tna_status')
                   
    //                 ->whereIn('o.mr_buyer_b_id', $buyer_permissions)
    //                 // ->where('o.tna_status','<>',1)
    //                 ->where(function($q){
    //                     $q->where('o.tna_status','<>',1)
    //                     ->orWhere([['o.tna_status',1],['o.order_delivery_date','>=',date('Y-m-d')]]);
    //                 })
    //                 ->get();
    //             if (!$order_tnas->isEmpty()) {
    //                 $order_tnas = collect($order_tnas)->map(function($order_tna){
    //                     $libraries = DB::table('mr_tna_template_to_library AS l')
    //                                 ->select(['l.*','tm.tna_temp_name','tl.tna_lib_action','tl.tna_lib_code','tl.id as tlid','tl.type','ta.id as action_id','ta.action_date','ta.actual_date',
    //                                 'ta.remarks','ta.status as action_status','ta.late_status','ta.complete_date'])
    //                                 ->leftJoin('mr_tna_template AS tm', 'tm.id', '=', 'l.mr_tna_template_id')
    //                                 ->leftJoin('mr_tna_library AS tl', 'tl.id', '=', 'l.mr_tna_library_id')
    //                                 ->join('mr_order_tna_action as ta', function($join)
    //                                 {
    //                                 $join->on('ta.mr_tna_library_id', '=', 'l.mr_tna_library_id');
    //                                 $join->on('ta.mr_tna_template_id', '=', 'l.mr_tna_template_id');

    //                                 })
    //                                 ->where('ta.mr_order_entry_order_id', $order_tna->id)
    //                                 ->orderBy('tl.id','ASC')
    //                                 ->get();
    //                     $order_tna->total_stage = $libraries->count();
    //                     if(!$libraries->isEmpty()){
                            
    //                         $libraries = collect($libraries)->map(function($q) use ($order_tna){

    //                             $libray2=DB::table('mr_tna_template_to_library')
    //                                                     ->select(['id','offset_day'])
    //                                                     ->where('mr_tna_template_id', $q->mr_tna_template_id)
    //                                                     ->where('id','>', $q->id)
    //                                                     ->get();  

    //                             $total_lead_days = $order_tna->lead_days+$order_tna->tolerance_days ;
    //                             $begin_date = date('Y-m-d', strtotime('-'.$total_lead_days.' day', strtotime($order_tna->order_delivery_date)));
    //                             $offset2=$q->offset_day;
                                
    //                             foreach($libray2 AS $lib2){
    //                                 $offset2+=$lib2->offset_day;
    //                             }
                                
    //                             $q->offset2 = $offset2;
    //                             if($q->tna_temp_logic=="OK to Begin"){     
    //                                 $q->stage_date = date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($begin_date)));                             
    //                             }

    //                             if($q->tna_temp_logic=="DCD or FOB"){
    //                                 $q->stage_date = date('Y-m-d', strtotime('-'.$offset2.' day', strtotime($order_tna->order_delivery_date))); 
    //                             }
    //                             $status = '';
    //                             if($q->action_status == 1)
    //                             { 
    //                                 if($q->late_status == 2){
    //                                     $status = 'danger';
    //                                 }else{
    //                                     $status = 'success';
    //                                 }
                                    
    //                             }else{
    //                                 if(!empty($q->actual_date))
    //                                 {
    //                                     if($q->action_status == 2)
    //                                     {
    //                                         $status = 'danger';
    //                                     }else{
    //                                         if(($q->stage_date >= $q->actual_date)){
    //                                             $status = 'success';
    //                                         }else{
    //                                             $status = 'danger';
    //                                         }
    //                                     }
                                        
    //                                 }else{
    //                                     if(($q->stage_date > date('Y-m-d'))){
    //                                         $date1=date_create($q->stage_date);
    //                                         $date2=date_create(date('Y-m-d'));
    //                                         $diff=date_diff($date1,$date2);
                                            
    //                                         if($diff->days <= 5)
    //                                         {
    //                                             $status = 'warning';
    //                                         }else{
    //                                             $status = 'secondary';
    //                                         }
    //                                     }else{
    //                                         $status = 'danger';
    //                                     }
    //                                 }
    //                             }
                                
    //                             $q->status = $status;
    //                             return $q;
    //                         });
    //                     }

    //                     $order_tna->libraries = $libraries;
    //                     return $order_tna;
    //                 });
                    
    //                 $data['folder_name'] = date('d-m-Y').'-tna';
    //                 $data['path'] = public_path('/assets/files/tna/'.date('d-m-Y').'-tna');
    //                 if(!File::exists($data['path'])) {

    //                     File::makeDirectory($data['path'], 0755, true, true);
    //                 }
    //                 $data['btn_link'] = url('verify-tna-email-url?email='.$user->email);
    //                 $data['filename'] = date('Y-m-d').'-'.$user->id.'-tna_report.pdf';
    //                 PDF::loadView('merch.time_action.pdf.email_report', compact('order_tnas'))->save($data['path'].'/'.$data['filename']);
    //                 $user->notify((new \App\Notifications\Merch\OrderTnaReportNotification($data))->delay(now()->addSeconds(2)));
    //                 // ->stream('report.pdf');
                    
    //             }
    //         }
    //     }
    //     dd($users);
    //     $data["email"]= 'mohammad.arman@mbm.group';
    //     $data["client_name"]= 'Mohammad Arman';
    //     $data["subject"]= 'Test Mail With Attachment';
    //     $data["filename"]= 'task.pdf';
    //     $pdf = PDF::loadView('mail.test', $data)->save(public_path('/storage/'.$data['filename']));
    //     $user = auth()->user();
    //     $user->notify((new \App\Notifications\Merch\OrderTnaReportNotification($data))->delay(now()->addSeconds(2)));
    //     // if(File::exists(public_path('/storage/'.$data['filename']))){

    //     //     File::delete(public_path('/storage/'.$data['filename']));

    //     // }
        
    //     dd('ok');
        
 
    //     try{
    //         Mail::send('mail.test', $data, function($message)use($data,$pdf) {
    //         $message->to($data["email"], $data["client_name"])
    //         ->subject($data["subject"])
    //         ->attachData($pdf->output(), "invoice.pdf");
    //         });
    //     }catch(JWTException $exception){
    //         $this->serverstatuscode = "0";
    //         $this->serverstatusdes = $exception->getMessage();
    //     }
    //     if (Mail::failures()) {
    //          $this->statusdesc  =   "Error sending mail";
    //          $this->statuscode  =   "0";
 
    //     }else{
 
    //        $this->statusdesc  =   "Message sent Succesfully";
    //        $this->statuscode  =   "1";
    //     }
    //     return response()->json(compact('this'));
    // }
}
