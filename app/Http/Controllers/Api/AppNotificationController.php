<?php

namespace App\Http\Controllers\Api;

use App\Complain;
use App\Http\Controllers\Controller;
use App\Models\Hr\LeaveApproval;
use Illuminate\Http\Request;
use DB;

class AppNotificationController extends Controller
{
    private function user_by_id($userId){
        $user = DB::table('users')->find($userId);
        return $user->name ?? '';
    }
    
    private function previousCommentsByComplain($complainId, $offset){
        $previousComments = DB::table('complain_comments')->where('complain_id', $complainId)->where('id', '!=', $offset)->orderBy('id', 'DESC')->pluck('description','created_at')->toArray();
        return $previousComments ?? '';
    }

    public function index()
    {   
        $bnNameById = DB::table('hr_employee_bengali as heb')
                        ->select('u.id as user_id', 'heb.hr_bn_associate_name')
                        ->leftJoin('users as u', 'u.associate_id', 'heb.hr_bn_associate_id')
                        ->pluck('hr_bn_associate_name','user_id');
        $habi = DB::table('hr_as_basic_info')->where('associate_id', auth()->user()->associate_id)->first();
        $pending = DB::table('hr_leave_approval')
                            ->select('properties')
                            ->where('user_from', $habi->as_id)
                            ->where('status', 0)
                            ->get()
                            ->pluck('properties');

        $approved = DB::table('notifications')
                            ->select('data', 'id', 'app_read_at')
                            ->where('notifiable_id', auth()->user()->id)
                            ->where('type', 'App\Notifications\HR\LeaveApprovalNotification')
                            ->orderBy('created_at', 'DESC')
                            ->get();                        
        // Process pending notifications
        $pendingNotifications = [];
        foreach ($pending as $pendingItem) {
            $pendingData = json_decode($pendingItem);
            if (is_array($pendingData) && count($pendingData) > 0) {
                foreach ($pendingData as $item) {
                    if (is_object($item) && property_exists($item, 'leave_ass_id') && property_exists($item, 'leave_from') && property_exists($item, 'leave_to')) {
                        $pendingNotifications[] = "New leave application from user '{$item->leave_ass_id}' from date '{$item->leave_from}' to '{$item->leave_to}'";
                    }
                }
            }
        }

        // Process approved notifications
        $approvedNotifications = [];

        foreach ($approved as $row) {
            $approvedData = json_decode($row->data);
        
            if (is_object($approvedData) && property_exists($approvedData, 'data')) {
                $notification = new \stdClass();
                $notification->id = $row->id;
                $notification->read_at = $row->app_read_at;
                $notifiableId = $approvedData->notifiable_id;
                $notification->notifiable_id = $notifiableId;
                $notification->notifiable_type = $approvedData->notifiable_type;
                $notifiableType = $approvedData->notifiable_type;
                $data = $approvedData->data;
                $createdByEn = isset($data->created_by) ? $this->user_by_id($data->created_by) : null;
                $approvedByEn = isset($data->approved_by) ? $this->user_by_id($data->approved_by) : null;
                $declinedByEn = isset($data->declined_by) ? $this->user_by_id($data->declined_by) : null;

                switch ($notifiableType) {
                    case 'complain_comments':
                        $complain = Complain::find($notifiableId);
                        $emp_name = $complain->emp_name ?? '';
                        if (is_object($complain) && isset($complain->id)) {
                            $previousComments = $this->previousCommentsByComplain($complain->id, $data->id) ?? []; 
                        } else {
                            $previousComments = [];
                        }                        
                        $notification->title = $data->description;
                        $notification->title_bn = $data->description;
                        $notification->satisfied = $complain->satisfied ?? '';                        
                        // $notification->title = "$createdByEn comments on your complain about {$emp_name}.";
                        // $notification->title_bn = "{$bnNameById[$data->created_by]} মন্তব্য করেছেন আপনার অভিযোগের উপর {$emp_name} সম্পর্কে।";
                        $data->previousComments = $previousComments;
                        break;

                    case 'complain_comments_create':
                        $complain = Complain::find($notifiableId);
                        $emp_name = $complain->emp_name ?? '';
                        $notification->title = "Dear user, Thank you for reaching out to us. We have received your complain and are working on it. We will soon update you on the progress.";
                        $notification->title_bn = "প্রিয় সহকর্মী, আমাদের সাথে যোগাযোগ করার জন্য আপনাকে ধন্যবাদ। আমরা আপনার অভিযোগটি নিয়ে কাজ করছি। খুব দ্রুত, আমাদের পরবর্তী পদক্ষেপ আপনাকে জানিয়ে দেয়া হবে।";
                        break;
                        
                    case 'complain_comments_approve':
                        $complain = Complain::find($notifiableId);
                        $emp_name = $complain->emp_name ?? '';
                        $notification->title = "Dear User, We have started an investigation on your complaint we will soon update you on the findings and the result of the investigation.";
                        $approvedBy = $data->approved_by ?? '';
                        $notification->title_bn = "প্রিয় সহকর্মী, আমরা আপনার অভিযোগটির উপর ভিত্তি করে একটি তদন্ত শুরু করেছি। খুব শিঘ্রই আপনাকে তদন্তের ফলাফল জানিয়ে দেয়া হবে।";
                        break;

                    case 'complain_comments_decline':
                        $complain = Complain::find($notifiableId);
                        $declinedByEn = isset($complain->declined_by) ? $this->user_by_id($complain->declined_by) : null;
                        $emp_name = $complain->emp_name ?? '';
                        $notification->title = "$declinedByEn declined your complain about {$emp_name}.";
                        $declinedBy = $complain->declined_by ?? '';
                        $notification->title_bn = "{$bnNameById[$declinedBy]}, {$emp_name} সম্পর্কে আপনার অভিযোগ বাতিল করেছেন.";
                        break;

                        case 'leave_approval':
                            $leave = LeaveApproval::find($notifiableId);
                            $createdBy = $data->created_by ?? '';                            
                            $createdByBn = isset($bnNameById[$createdBy]) ? $bnNameById[$createdBy] : '';
                        
                            if ($leave->status == 1) {
                                $notification->title = "$createdByEn approved your leave of {$data->start_date}.";
                                $notification->title_bn = "{$createdByBn} আপনার {$data->start_date} তারিখের ছুটি অনুমোদন করেছেন।";
                            } elseif ($leave->status == 2) {
                                $notification->title = "$createdByEn declined your leave of {$data->start_date}.";
                                $notification->title_bn = "{$createdByBn} আপনার {$data->start_date} তারিখের ছুটি বাতিল করেছেন।";
                            }
                            break;                        

                    default:
                        continue 2; // Skip this iteration if notifiable_type is not recognized
                }

                $notification->body = $data;
                $approvedNotifications[] = $notification;
            }
        }

        return response()->json($approvedNotifications);

    }

    public function read(Request $request)
    {
        $updated = DB::table('notifications')->where('id', $request->id)->update(["app_read_at"=>date('Y-m-d')]);
        if ($updated) {
            return response()->json(["status" => 'success', "message" => 'Notification read successfully']);
        } else {
            return response()->json(["status" => 'failed', "message" => 'Failed to read notification']);
        }
    }

}
